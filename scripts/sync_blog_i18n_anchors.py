#!/usr/bin/env python3
"""Ensure every EN <a href> exists in PL/NL/SV by wrapping matching translated phrases."""
from __future__ import annotations

import json
import re
import time
from pathlib import Path

import translators as ts

EN_EXPORT = Path("/workspace/laravel/database/seeders/data/i18n/blog-posts-en-export.json")
OUT_DIRS = [
    Path("/workspace/wt-i18n-demos/laravel/database/seeders/data/i18n"),
    Path("/workspace/laravel/database/seeders/data/i18n"),
]
LANGS = ("pl", "nl", "sv")


def strip_tags(s: str) -> str:
    return re.sub(r"\s+", " ", re.sub(r"<[^>]+>", " ", s)).strip()


def en_anchor_list(html: str) -> list[tuple[str, str, str]]:
    out: list[tuple[str, str, str]] = []
    for m in re.finditer(r"(<a\b[^>]*>)(.*?)(</a>)", html, flags=re.S | re.I):
        open_tag = m.group(1)
        inner = strip_tags(m.group(2))
        href_m = re.search(r'href=(["\'])([^"\']+)\1', open_tag)
        if href_m and inner:
            out.append((href_m.group(2), open_tag, inner))
    return out


def tr_phrase(inner_en: str, lang: str) -> str:
    time.sleep(0.25)
    try:
        return ts.translate_text(inner_en, from_language="en", to_language=lang, translator="bing")
    except Exception:
        return inner_en


def sync_content(en_html: str, tr_html: str, lang: str) -> str:
    for href, open_tag, inner_en in en_anchor_list(en_html):
        if href in tr_html:
            continue
        candidates = [inner_en]
        tr_guess = tr_phrase(inner_en, lang)
        if tr_guess and tr_guess not in candidates:
            candidates.append(tr_guess)
        wrapped = False
        for phrase in candidates:
            if len(phrase) < 8 or phrase not in tr_html:
                continue
            if f'href="{href}"' in tr_html:
                wrapped = True
                break
            new_tag = f"{open_tag}{phrase}</a>"
            tr_html = tr_html.replace(phrase, new_tag, 1)
            wrapped = href in tr_html
            if wrapped:
                break
        if not wrapped:
            new_tag = f'{open_tag}{tr_guess or inner_en}</a>'
            tr_html += " " + new_tag
    return tr_html


def main() -> None:
    en_by = {p["source_key"]: p["content"] for p in json.loads(EN_EXPORT.read_text(encoding="utf-8"))}
    changed = 0
    for lang in LANGS:
        path = OUT_DIRS[0] / f"blog-posts-{lang}.json"
        rows = json.loads(path.read_text(encoding="utf-8"))
        for row in rows:
            en = en_by[row["source_key"]]
            new = sync_content(en, row["content"], lang)
            if new != row["content"]:
                row["content"] = new
                changed += 1
        data = json.dumps(rows, ensure_ascii=False, indent=2) + "\n"
        for d in OUT_DIRS:
            (d / path.name).write_text(data, encoding="utf-8")
    print("Updated rows:", changed)


if __name__ == "__main__":
    main()