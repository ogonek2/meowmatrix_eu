#!/usr/bin/env python3
"""Offline Argos EN→PL/NL/SV blog parts under blog-parts/{lang}/{source_key}.json."""
from __future__ import annotations

import json
import re
import sys
from pathlib import Path

import argostranslate.translate

EXPORT = Path(
    "/workspace/wt-i18n-content/laravel/database/seeders/data/i18n/blog-posts-en-export.json"
)
ROOTS = [Path("/workspace/wt-i18n-demos"), Path("/workspace")]
LANGS = ("pl", "nl", "sv")
FIELDS = ["title", "excerpt", "meta_title", "meta_description", "content"]

def translate_plain(text: str, to: str) -> str:
    if not text or not text.strip():
        return text
    max_len = 4500
    if len(text) <= max_len:
        return argostranslate.translate.translate(text, "en", to)
    chunks = re.split(r"\n\n+", text)
    out_chunks: list[str] = []
    buf = ""
    for ch in chunks:
        piece = (buf + "\n\n" + ch).strip() if buf else ch
        if len(piece) > max_len and buf:
            out_chunks.append(argostranslate.translate.translate(buf, "en", to))
            buf = ch
        else:
            buf = piece
    if buf:
        out_chunks.append(argostranslate.translate.translate(buf, "en", to))
    return "\n\n".join(out_chunks)


_TAG_PH = "[[[TAG{idx}]]]"


def translate_html(html: str, to: str) -> str:
    if not html:
        return html
    tags: list[str] = []

    def stash_tag(match: re.Match[str]) -> str:
        tags.append(match.group(0))
        return _TAG_PH.format(idx=len(tags) - 1)

    skeleton = re.sub(r"<[^>]+>", stash_tag, html)
    translated = translate_plain(skeleton, to)
    for idx, tag in enumerate(tags):
        translated = translated.replace(_TAG_PH.format(idx=idx), tag)
    return translated


def part_path(root: Path, lang: str, source_key: str) -> Path:
    return (
        root
        / "laravel/database/seeders/data/i18n/blog-parts"
        / lang
        / f"{source_key}.json"
    )


def part_exists(source_key: str, lang: str) -> bool:
    for root in ROOTS:
        p = part_path(root, lang, source_key)
        if p.is_file():
            try:
                data = json.loads(p.read_text(encoding="utf-8"))
                if all(data.get(f) for f in FIELDS):
                    return True
            except json.JSONDecodeError:
                pass
    return False


def write_part(lang: str, source_key: str, data: dict) -> None:
    for root in ROOTS:
        dest = part_path(root, lang, source_key)
        dest.parent.mkdir(parents=True, exist_ok=True)
        dest.write_text(json.dumps(data, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")


def missing_keys_for_lang(posts: list[dict], lang: str) -> list[str]:
    return [p["source_key"] for p in posts if not part_exists(p["source_key"], lang)]


def main() -> None:
    langs: tuple[str, ...] = LANGS
    argv = [a for a in sys.argv[1:] if a not in ("--shard",)]
    shard: tuple[int, int] | None = None
    if "--shard" in sys.argv:
        i = sys.argv.index("--shard")
        shard = (int(sys.argv[i + 1]), int(sys.argv[i + 2]))
    if argv:
        langs = tuple(a for a in argv if a in LANGS)
        if not langs:
            raise SystemExit(f"Usage: {sys.argv[0]} [pl|nl|sv ...] [--shard N M]")
    posts = json.loads(EXPORT.read_text(encoding="utf-8"))
    by_key = {p["source_key"]: p for p in posts}

    for lang in langs:
        missing = missing_keys_for_lang(posts, lang)
        missing.sort(key=lambda k: len(by_key[k].get("content") or ""))
        if shard:
            n, m = shard
            missing = [k for j, k in enumerate(missing) if j % n == m]
        print(f"[{lang}] {len(missing)} posts to translate", flush=True)
        for i, sk in enumerate(missing, 1):
            post = by_key[sk]
            print(f"[{lang}] ({i}/{len(missing)}) {sk}", flush=True)
            rec = {"source_key": sk}
            for f in FIELDS:
                src = post.get(f) or ""
                rec[f] = (
                    translate_html(src, lang) if f == "content" else translate_plain(src, lang)
                )
            write_part(lang, sk, rec)
            print(f"  saved {sk}", flush=True)
    print("All requested parts complete.", flush=True)


if __name__ == "__main__":
    main()