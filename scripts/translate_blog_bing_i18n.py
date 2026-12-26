#!/usr/bin/env python3
"""Translate all 53 blog posts (EN export) to PL/NL/SV via Bing; preserve HTML and hrefs."""
from __future__ import annotations

import json
import re
import sys
import time
from pathlib import Path

import translators as ts

ROOT = Path(__file__).resolve().parents[1]
EXPORT = Path("/workspace/laravel/database/seeders/data/i18n/blog-posts-en-export.json")
EN_SEED = ROOT / "laravel/database/seeders/data/blog-posts-en.json"
OUT_DIRS = [
    ROOT / "laravel/database/seeders/data/i18n",
    Path("/workspace/laravel/database/seeders/data/i18n"),
]
PROGRESS = Path("/tmp/blog_bing_i18n_progress.json")
def partial_path(lang: str) -> Path:
    return OUT_DIRS[0] / f"_blog_bing_i18n_partial_{lang}.json"

LANGS = ("pl", "nl", "sv")
TRANSLATE_FIELDS = ("title", "excerpt", "meta_title", "meta_description", "content")
KEEP = (
    "source_key",
    "slug",
    "author",
    "is_featured",
    "published_at",
    "category_slug",
    "tags",
    "markets",
    "is_active",
    "sort_order",
    "image_url",
    "og_image_url",
    "image",
)

# Brand, stack, and payment terms — restore after translation.
_PROTECT_TERMS = [
    "MEOWMATRIX",
    "meowmatrix.eu",
    "meowmatrix.b-cdn.net",
    "Laravel",
    "Vue.js",
    "React",
    "Next.js",
    "Nuxt.js",
    "Node.js",
    "WordPress",
    "OpenCart",
    "Symfony",
    "Tailwind CSS",
    "Filament",
    "Google",
    "Google Analytics",
    "GA4",
    "Nielsen Norman Group",
    "BLIK",
    "iDEAL",
    "Wero",
    "Swish",
    "Klarna",
    "Stripe",
    "PayPal",
    "Allegro",
    "GDPR",
    "SEO",
    "UX",
    "UI",
    "CTA",
    "API",
    "CRM",
    "ERP",
    "CDN",
    "MVC",
    "PHP",
    "B2B",
    "B2C",
    "MVP",
    "AIDA",
    "HTTPS",
    "Core Web Vitals",
    "Doctor Eleks",
    "Black Friday",
    "Meta",
    "TikTok",
]

_SLEEP = 0.22
_MAX_CHUNK = 1200


def load_progress() -> dict[str, list[str]]:
    if PROGRESS.exists():
        return json.loads(PROGRESS.read_text(encoding="utf-8"))
    return {lang: [] for lang in LANGS}


def save_progress(prog: dict[str, list[str]]) -> None:
    PROGRESS.write_text(json.dumps(prog, ensure_ascii=False, indent=2), encoding="utf-8")


def protect(text: str) -> tuple[str, list[tuple[str, str]]]:
    reps: list[tuple[str, str]] = []
    out = text
    # href and src URLs
    for m in re.finditer(r'((?:href|src)=["\'])([^"\']+)(["\'])', out):
        token = f"⟦U{len(reps)}⟧"
        reps.append((token, m.group(0)))
        out = out.replace(m.group(0), token, 1)
    for i, term in enumerate(_PROTECT_TERMS):
        if term not in out:
            continue
        token = f"⟦P{i}⟧"
        reps.append((token, term))
        out = out.replace(term, token)
    return out, reps


def unprotect(text: str, reps: list[tuple[str, str]]) -> str:
    out = text
    for token, original in reps:
        out = out.replace(token, original)
    return out


def bing_translate(text: str, to: str, retries: int = 5) -> str:
    if not text or not text.strip():
        return text
    last_err: Exception | None = None
    for attempt in range(retries):
        try:
            time.sleep(_SLEEP)
            return ts.translate_text(
                text,
                from_language="en",
                to_language=to,
                translator="bing",
            )
        except Exception as e:
            last_err = e
            time.sleep(2 ** attempt)
    raise RuntimeError(f"translate failed after {retries} tries: {last_err}")


def translate_plain(text: str, to: str) -> str:
    text, reps = protect(text)
    if len(text) <= _MAX_CHUNK:
        out = bing_translate(text, to)
        return unprotect(out, reps)
    sentences = re.split(r"(?<=[.!?])\s+|\n", text)
    parts: list[str] = []
    buf = ""
    for sent in sentences:
        if not sent:
            continue
        candidate = f"{buf} {sent}".strip() if buf else sent
        if len(candidate) > _MAX_CHUNK and buf:
            parts.append(bing_translate(buf, to))
            buf = sent
        else:
            buf = candidate
    if buf:
        parts.append(bing_translate(buf, to))
    return unprotect(" ".join(parts), reps)


def _translate_html_block(block: str, to: str) -> str:
    tags: list[str] = []

    def stash_tag(match: re.Match[str]) -> str:
        tags.append(match.group(0))
        return f"⟦T{len(tags) - 1}⟧"

    stripped = re.sub(r"<[^>]+>", stash_tag, block)
    translated = translate_plain(stripped, to)
    for i, tag in enumerate(tags):
        translated = translated.replace(f"⟦T{i}⟧", tag)
    return translated


def translate_html(html: str, to: str) -> str:
    if not html:
        return html
    # Block-level chunks keep tag placeholders small enough for Bing.
    blocks = re.split(r"(</(?:p|h[1-6]|li|td|th|blockquote|figcaption)>)", html)
    merged: list[str] = []
    for i, piece in enumerate(blocks):
        if piece.startswith("</") and merged:
            merged[-1] += piece
        else:
            merged.append(piece)
    blocks = [b for b in merged if b]
    if len(blocks) <= 1 and len(html) > _MAX_CHUNK:
        blocks = [html[i : i + _MAX_CHUNK] for i in range(0, len(html), _MAX_CHUNK)]
    out: list[str] = []
    for block in blocks:
        if not block:
            continue
        if block.startswith("<") and "⟦T" not in block and len(re.sub(r"<[^>]+>", "", block)) < 20:
            out.append(block)
            continue
        try:
            out.append(_translate_html_block(block, to))
        except RuntimeError:
            # Fallback: per text segment between tags.
            segments = re.split(r"(<[^>]+>)", block)
            buf = ""
            for seg in segments:
                if seg.startswith("<") and seg.endswith(">"):
                    if buf:
                        out.append(translate_plain(buf, to))
                        buf = ""
                    out.append(seg)
                else:
                    buf += seg
                    if len(buf) >= _MAX_CHUNK:
                        out.append(translate_plain(buf, to))
                        buf = ""
            if buf:
                out.append(translate_plain(buf, to))
    return "".join(out)


def category_slug_from_meta(meta: dict) -> str | None:
    if meta.get("category_slug"):
        return meta["category_slug"]
    name = meta.get("category_name")
    if not name:
        return None
    return name.lower().replace(" & ", "-").replace(" ", "-").replace("--", "-")


def load_meta_by_key() -> dict:
    raw = json.loads(EN_SEED.read_text(encoding="utf-8"))
    rows = raw["data"] if isinstance(raw, dict) and "data" in raw else raw
    return {p["source_key"]: p for p in rows}


def build_record(en_export: dict, meta: dict, lang: str) -> dict:
    rec: dict = {"markets": ["eu"]}
    for k in KEEP:
        if k in meta and k != "markets":
            rec[k] = meta[k]
    cs = category_slug_from_meta(meta)
    if cs:
        rec["category_slug"] = cs
    rec["source_key"] = en_export["source_key"]
    rec["slug"] = en_export["slug"]
    rec.setdefault("author", meta.get("author", "MEOWMATRIX Team"))
    rec.setdefault("is_active", meta.get("is_active", True))
    for field in TRANSLATE_FIELDS:
        src = en_export.get(field) or ""
        if field == "content":
            rec[field] = translate_html(src, lang)
        else:
            rec[field] = translate_plain(src, lang)
    return rec


def write_locale(lang: str, records: list[dict]) -> None:
    payload = json.dumps(records, ensure_ascii=False, indent=2) + "\n"
    for d in OUT_DIRS:
        d.mkdir(parents=True, exist_ok=True)
        (d / f"blog-posts-{lang}.json").write_text(payload, encoding="utf-8")


def main() -> None:
    langs: tuple[str, ...] = LANGS
    if len(sys.argv) > 1:
        langs = tuple(a for a in sys.argv[1:] if a in LANGS)
        if not langs:
            raise SystemExit(f"Usage: {sys.argv[0]} [pl|nl|sv ...]")

    posts = json.loads(EXPORT.read_text(encoding="utf-8"))
    if len(posts) != 53:
        print(f"Expected 53 posts, got {len(posts)}", file=sys.stderr)
    meta_by_key = load_meta_by_key()
    prog = load_progress()
    for lang in langs:
        ppath = partial_path(lang)
        partial: dict[str, dict] = {}
        if ppath.exists():
            partial = json.loads(ppath.read_text(encoding="utf-8"))

        for i, post in enumerate(posts, 1):
            sk = post["source_key"]
            if sk in partial:
                continue
            print(f"[{lang}] ({i}/53) {sk}", flush=True)
            rec = build_record(post, meta_by_key.get(sk, {}), lang)
            partial[sk] = rec
            ppath.write_text(json.dumps(partial, ensure_ascii=False), encoding="utf-8")
            prog.setdefault(lang, [])
            if sk not in prog[lang]:
                prog[lang].append(sk)
            save_progress(prog)
            ordered = [partial[p["source_key"]] for p in posts if p["source_key"] in partial]
            if ordered:
                write_locale(lang, ordered)

        ordered = [partial[p["source_key"]] for p in posts]
        write_locale(lang, ordered)
        print(f"Wrote blog-posts-{lang}.json ({len(ordered)} posts)", flush=True)

        if ppath.exists() and len(partial) == 53:
            ppath.unlink(missing_ok=True)


if __name__ == "__main__":
    main()