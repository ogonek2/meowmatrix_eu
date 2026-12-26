#!/usr/bin/env python3
"""Assemble batch-1-en.json from meta, HTML content, and source batch."""
from __future__ import annotations

import json
import re
from pathlib import Path

ROOT = Path(__file__).resolve().parent
SOURCE = ROOT / "batch-1.json"
META = ROOT / "batch-1-en-meta.json"
CONTENT_DIR = ROOT / "batch-1-en-content"
OUTPUT = ROOT / "batch-1-en.json"

CYRILLIC = re.compile(r"[\u0400-\u04FF]")

KEEP_FIELDS = (
    "author",
    "is_featured",
    "is_active",
    "published_at",
    "sort_order",
    "image_url",
    "og_image_url",
    "image",
    "category_name",
)


def rewrite_links(html: str) -> str:
    html = html.replace("https://meowmatrix.digital/", "https://meowmatrix.eu/")
    html = re.sub(
        r'href="https://meowmatrix\.eu/service[^"]*"',
        'href="https://meowmatrix.eu/services"',
        html,
        flags=re.IGNORECASE,
    )
    html = html.replace("/portfolio", "/cases")
    html = re.sub(
        r"<a\b[^>]*href=\"[^\"]*\.pdf[^\"]*\"[^>]*>(.*?)</a>",
        r"\1",
        html,
        flags=re.IGNORECASE | re.DOTALL,
    )
    return html


def clean_html(html: str) -> str:
    html = re.sub(r"<h1(\s[^>]*)?>", r"<h2\1>", html, flags=re.IGNORECASE)
    html = re.sub(r"</h1>", "</h2>", html, flags=re.IGNORECASE)
    html = re.sub(r'\s+data-[a-zA-Z0-9_-]+="[^"]*"', "", html)
    html = re.sub(r'\s+_ngcontent-[a-zA-Z0-9_-]+=""', "", html)
    html = re.sub(r"<u>(.*?)</u>", r"\1", html, flags=re.DOTALL)
    html = re.sub(r"<p>\s*<br\s*/?>\s*</p>", "", html, flags=re.IGNORECASE)
    return html.strip()


def main() -> None:
    sources = {row["source_key"]: row for row in json.loads(SOURCE.read_text(encoding="utf-8"))}
    meta = json.loads(META.read_text(encoding="utf-8"))
    out: list[dict] = []

    for key in sources:
        if key not in meta:
            raise SystemExit(f"Missing meta for {key}")
        content_path = CONTENT_DIR / f"{key}.html"
        if not content_path.is_file():
            raise SystemExit(f"Missing content file {content_path}")
        m = meta[key]
        src = sources[key]
        content = clean_html(rewrite_links(content_path.read_text(encoding="utf-8")))
        item = {
            "source_key": key,
            "source_id": src["source_id"],
            "slug": m["slug"],
            "title": m["title"],
            "excerpt": m["excerpt"],
            "content": content,
            "meta_title": m["meta_title"],
            "meta_description": m["meta_description"],
            "category_name": src["category_name"],
            "tags": m["tags"],
        }
        for f in KEEP_FIELDS:
            item[f] = src[f]
        out.append(item)

    OUTPUT.write_text(json.dumps(out, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")

    text = OUTPUT.read_text(encoding="utf-8")
    cyr = CYRILLIC.findall(text)
    print(f"Wrote {len(out)} posts to {OUTPUT}")
    if cyr:
        print(f"Cyrillic characters found: {len(cyr)}")
        raise SystemExit(1)
    print("Cyrillic check: OK (none found)")


if __name__ == "__main__":
    main()