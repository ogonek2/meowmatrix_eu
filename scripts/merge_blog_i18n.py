#!/usr/bin/env python3
"""Merge per-post blog translations into blog-posts-{pl,nl,sv}.json (export order)."""
from __future__ import annotations

import json
import sys
from pathlib import Path

ROOTS = [
    Path("/workspace/wt-i18n-demos"),
    Path("/workspace"),
]
EXPORT = Path(
    "/workspace/wt-i18n-content/laravel/database/seeders/data/i18n/blog-posts-en-export.json"
)
LANGS = ("pl", "nl", "sv")
PARTS_NAME = "blog-parts"
OUT_NAME = "blog-posts-{lang}.json"
UNCHANGED_KEYS = [
    "source_key",
    "slug",
    "author",
    "is_featured",
    "published_at",
    "category_slug",
    "tags",
    "is_active",
    "sort_order",
    "image_url",
    "og_image_url",
    "image",
]
TRANS_FIELDS = ["title", "excerpt", "meta_title", "meta_description", "content"]


def category_slug_from_meta(meta: dict) -> str | None:
    if meta.get("category_slug"):
        return meta["category_slug"]
    name = meta.get("category_name")
    if not name:
        return None
    return name.lower().replace(" & ", "-").replace(" ", "-").replace("--", "-")


def load_meta(root: Path) -> dict:
    seed = root / "laravel/database/seeders/data/blog-posts-en.json"
    raw = json.loads(seed.read_text(encoding="utf-8"))
    rows = raw["data"] if isinstance(raw, dict) and "data" in raw else raw
    return {p["source_key"]: p for p in rows}


def find_part(roots: list[Path], lang: str, source_key: str) -> dict | None:
    for root in roots:
        path = (
            root
            / "laravel/database/seeders/data/i18n"
            / PARTS_NAME
            / lang
            / f"{source_key}.json"
        )
        if path.is_file():
            return json.loads(path.read_text(encoding="utf-8"))
    return None


def merge_existing_out(roots: list[Path], lang: str) -> dict[str, dict]:
    """Load records already present in blog-posts-{lang}.json from any root."""
    merged: dict[str, dict] = {}
    for root in roots:
        path = root / "laravel/database/seeders/data/i18n" / OUT_NAME.format(lang=lang)
        if not path.is_file():
            continue
        for rec in json.loads(path.read_text(encoding="utf-8")):
            sk = rec.get("source_key")
            if sk and sk not in merged:
                merged[sk] = rec
    return merged


def build_record(en: dict, meta: dict, trans: dict) -> dict:
    rec: dict = {}
    for k in UNCHANGED_KEYS:
        if k in meta:
            rec[k] = meta[k]
    if "category_slug" not in rec:
        cs = category_slug_from_meta(meta)
        if cs:
            rec["category_slug"] = cs
    rec["source_key"] = en["source_key"]
    rec["slug"] = en["slug"]
    rec.setdefault("author", meta.get("author", "MEOWMATRIX Team"))
    for f in TRANS_FIELDS:
        rec[f] = trans[f]
    return rec


def main() -> None:
    posts = json.loads(EXPORT.read_text(encoding="utf-8"))
    meta_by_root = {str(r): load_meta(r) for r in ROOTS}

    any_missing = False
    for lang in LANGS:
        existing = merge_existing_out(ROOTS, lang)
        out_records: list[dict] = []
        missing: list[str] = []
        for en in posts:
            sk = en["source_key"]
            if sk in existing and all(existing[sk].get(f) for f in TRANS_FIELDS):
                out_records.append(existing[sk])
                continue
            part = find_part(ROOTS, lang, sk)
            if part and all(part.get(f) for f in TRANS_FIELDS):
                meta = (
                    meta_by_root[str(ROOTS[0])].get(sk)
                    or meta_by_root[str(ROOTS[1])].get(sk, {})
                )
                out_records.append(build_record(en, meta, part))
                continue
            missing.append(sk)
            print(f"Missing {lang} {sk}", file=sys.stderr)

        if missing or len(out_records) != len(posts):
            any_missing = True
            print(
                f"{lang}: {len(missing)} missing; have {len(out_records)}/{len(posts)}",
                file=sys.stderr,
            )
            continue

        for root in ROOTS:
            out_path = root / "laravel/database/seeders/data/i18n" / OUT_NAME.format(lang=lang)
            out_path.parent.mkdir(parents=True, exist_ok=True)
            out_path.write_text(
                json.dumps(out_records, ensure_ascii=False, indent=2) + "\n",
                encoding="utf-8",
            )
            print(f"Wrote {out_path} ({len(out_records)} records)")

    if any_missing:
        sys.exit(1)


if __name__ == "__main__":
    main()