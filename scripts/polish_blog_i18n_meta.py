#!/usr/bin/env python3
"""Light post-process: sentence-case titles/meta; fix spacing around protected tokens."""
from __future__ import annotations

import json
import re
from pathlib import Path

OUT_DIRS = [
    Path("/workspace/wt-i18n-demos/laravel/database/seeders/data/i18n"),
    Path("/workspace/laravel/database/seeders/data/i18n"),
]
LANGS = ("pl", "nl", "sv")
META_FIELDS = ("title", "meta_title")


def sentence_case(s: str, lang: str) -> str:
    if not s or lang not in LANGS:
        return s
    # Preserve trailing brand suffix after |
    main, sep, tail = s.partition("|")
    words = main.strip().split()
    if len(words) <= 1:
        return s
    # If already mostly lowercase, skip.
    caps = sum(1 for w in words if w[:1].isupper() and len(w) > 3)
    if caps < len(words) * 0.4:
        return s
    fixed = main.strip()
    fixed = fixed[0].upper() + fixed[1:].lower() if fixed else fixed
    # Restore acronyms
    for acr in ("UX", "UI", "SEO", "CTA", "API", "CRM", "B2B", "B2C", "PHP", "GDPR", "GA4", "HTTPS"):
        fixed = re.sub(rf"\b{acr.lower()}\b", acr, fixed, flags=re.I)
        fixed = re.sub(rf"\b{acr.title()}\b", acr, fixed)
    if sep:
        return f"{fixed} |{tail}"
    return fixed


def fix_content_spacing(html: str) -> str:
    html = re.sub(r"\s+</", "</", html)
    html = re.sub(r">\s{2,}", "> ", html)
    html = re.sub(r"⟦[PT]\d+⟧", "", html)  # stray placeholders
    return html


def polish_file(path: Path) -> None:
    rows = json.loads(path.read_text(encoding="utf-8"))
    lang = path.stem.split("-")[-1]
    for row in rows:
        for f in META_FIELDS:
            if f in row and row[f]:
                row[f] = sentence_case(row[f], lang)
        if row.get("content"):
            row["content"] = fix_content_spacing(row["content"])
    payload = json.dumps(rows, ensure_ascii=False, indent=2) + "\n"
    path.write_text(payload, encoding="utf-8")
    for d in OUT_DIRS:
        if d != path.parent:
            (d / path.name).write_text(payload, encoding="utf-8")


def main() -> None:
    for lang in LANGS:
        path = OUT_DIRS[0] / f"blog-posts-{lang}.json"
        if path.exists():
            polish_file(path)
            print(f"Polished {path}")


if __name__ == "__main__":
    main()