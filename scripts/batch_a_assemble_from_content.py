#!/usr/bin/env python3
"""Merge batch_a_meta.json + batch_a_content/{lang}/*.html → blog-parts (demos + laravel)."""
from __future__ import annotations

import json
from pathlib import Path

META = Path(__file__).resolve().parent / "batch_a_meta.json"
CONTENT_DIR = Path(__file__).resolve().parent / "batch_a_content"
ROOTS = [
    Path("/workspace/wt-i18n-demos/laravel/database/seeders/data/i18n/blog-parts"),
    Path("/workspace/laravel/database/seeders/data/i18n/blog-parts"),
]
KEYS = [
    "crm-blog-7",
    "crm-blog-8",
    "crm-blog-9",
    "crm-blog-12",
    "crm-blog-10",
    "crm-blog-11",
    "crm-blog-21",
    "crm-blog-24",
    "crm-blog-13",
    "crm-blog-40",
    "crm-blog-27",
    "crm-blog-41",
    "crm-blog-39",
    "crm-blog-32",
]
LANGS = ("pl", "nl", "sv")


def main() -> None:
    meta = json.loads(META.read_text(encoding="utf-8"))
    done: dict[str, list[str]] = {lang: [] for lang in LANGS}
    missing: list[str] = []
    for lang in LANGS:
        for key in KEYS:
            html_path = CONTENT_DIR / lang / f"{key}.html"
            if not html_path.is_file():
                missing.append(f"{lang}/{key}")
                continue
            if key not in meta.get(lang, {}):
                missing.append(f"meta/{lang}/{key}")
                continue
            part = {
                "source_key": key,
                **meta[lang][key],
                "content": html_path.read_text(encoding="utf-8").strip(),
            }
            for root in ROOTS:
                dest = root / lang / f"{key}.json"
                dest.parent.mkdir(parents=True, exist_ok=True)
                dest.write_text(
                    json.dumps(part, ensure_ascii=False, indent=2) + "\n",
                    encoding="utf-8",
                )
            done[lang].append(key)
    print(json.dumps({"done": done, "missing": missing, "counts": {l: len(done[l]) for l in LANGS}}, indent=2))


if __name__ == "__main__":
    main()