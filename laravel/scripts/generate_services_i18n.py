#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""Generate PL/NL/SV service translation JSON from EN export + templates."""

from __future__ import annotations

import json
import re
from pathlib import Path

from locale_common import STANDARD, standard_content

ROOT = Path(__file__).resolve().parents[1]
SRC = ROOT / "database/seeders/data/i18n/services-en-export.json"
OUT = ROOT / "database/seeders/data/i18n"

# Explicit title translations (source_key -> locale -> title)
TITLES: dict[str, dict[str, str]] = {
    "crm-service-86": {"pl": "Usługi online dla szpitali", "nl": "Online diensten voor ziekenhuizen", "sv": "Onlinetjänster för sjukhus"},
    "crm-service-78": {"pl": "Kompleksowa obecność cyfrowa", "nl": "Turnkey digitale aanwezigheid", "sv": "Nyckelfärdig digital närvaro"},
    "crm-service-9": {"pl": "Tworzenie stron internetowych", "nl": "Website development", "sv": "Webbutveckling"},
    "crm-service-49": {"pl": "Dedykowane landing page", "nl": "Maatwerk landingspagina’s", "sv": "Skräddarsydda landningssidor"},
    "crm-service-11": {"pl": "Tworzenie sklepów internetowych", "nl": "E-commerce development", "sv": "E-handelsutveckling"},
    "crm-service-15": {"pl": "Tworzenie portali internetowych", "nl": "Webportal development", "sv": "Utveckling av webbportaler"},
    "crm-service-18": {"pl": "Tworzenie systemów CMS", "nl": "CMS-ontwikkeling", "sv": "CMS-utveckling"},
    "crm-service-79": {"pl": "Reklama w social media", "nl": "Betaalde social advertising", "sv": "Betald social annonsering"},
    "crm-service-80": {"pl": "Google Shopping", "nl": "Google Shopping", "sv": "Google Shopping"},
    "crm-service-81": {"pl": "SEO i wzrost organiczny", "nl": "SEO & organische groei", "sv": "SEO och organisk tillväxt"},
    "crm-service-82": {"pl": "Branding", "nl": "Branding", "sv": "Varumärkesarbete"},
    "crm-service-83": {"pl": "Content marketing", "nl": "Content marketing", "sv": "Content marketing"},
    "crm-service-84": {"pl": "Promocja na Prom.ua", "nl": "Promotie op Prom.ua", "sv": "Marknadsföring på Prom.ua"},
    "crm-service-85": {"pl": "ASO — optymalizacja w sklepach aplikacji", "nl": "ASO — app store optimalisatie", "sv": "ASO — app store-optimering"},
    "crm-service-10": {"pl": "Strony korporacyjne", "nl": "Corporate website development", "sv": "Företagswebbplatser"},
    "crm-service-17": {"pl": "Strony firmowe", "nl": "Bedrijfswebsite development", "sv": "Företagssajter"},
    "crm-service-44": {"pl": "Strona korporacyjna", "nl": "Corporate website", "sv": "Företagswebbplats"},
    "crm-service-45": {"pl": "Landing page", "nl": "Landingspagina", "sv": "Landningssida"},
    "crm-service-46": {"pl": "Sklepy e-commerce", "nl": "Webshops", "sv": "E-handelsbutiker"},
    "crm-service-47": {"pl": "Aplikacje webowe", "nl": "Webapplicaties", "sv": "Webbapplikationer"},
    "crm-service-48": {"pl": "Portale i usługi online", "nl": "Portals en online diensten", "sv": "Portaler och onlinetjänster"},
    "crm-service-71": {"pl": "Development w Laravel", "nl": "Laravel development", "sv": "Laravel-utveckling"},
    "crm-service-72": {"pl": "Development w Node.js", "nl": "Node.js development", "sv": "Node.js-utveckling"},
    "crm-service-73": {"pl": "Development w Vue.js", "nl": "Vue.js development", "sv": "Vue.js-utveckling"},
    "crm-service-74": {"pl": "Development w React", "nl": "React development", "sv": "React-utveckling"},
    "crm-service-75": {"pl": "Development w Next.js i Nuxt.js", "nl": "Next.js en Nuxt.js development", "sv": "Next.js- och Nuxt.js-utveckling"},
    "crm-service-76": {"pl": "Interfejsy z Tailwind CSS", "nl": "Interfaces met Tailwind CSS", "sv": "Gränssnitt med Tailwind CSS"},
    "crm-service-77": {"pl": "Narzędzia LESS i SCSS", "nl": "LESS- en SCSS-tooling", "sv": "LESS- och SCSS-verktyg"},
    "crm-service-12": {"pl": "Sklep online na Laravel", "nl": "Laravel webshop", "sv": "Laravel-webbutik"},
    "crm-service-13": {"pl": "Headless e-commerce", "nl": "Headless e-commerce", "sv": "Headless e-handel"},
    "crm-service-14": {"pl": "Tworzenie marketplace’ów", "nl": "Marketplace development", "sv": "Marknadsplatsutveckling"},
    "crm-service-16": {"pl": "Sklep B2B online", "nl": "B2B webshop", "sv": "B2B-webbutik"},
    "crm-service-35": {"pl": "Dlaczego Laravel wygrywa z gotowym CMS w e-commerce", "nl": "Waarom Laravel klaar-CMS verslaat voor webshops", "sv": "Varför Laravel slår färdiga CMS för e-handel"},
    "crm-service-36": {"pl": "Czy sklep na Laravel da się skalować?", "nl": "Kun je een Laravel-webshop schalen?", "sv": "Kan man skala en e-butik på Laravel?"},
    "crm-service-37": {"pl": "Czy sklep będzie zoptymalizowany pod SEO?", "nl": "Wordt de webshop SEO-geoptimaliseerd?", "sv": "Blir e-butiken SEO-optimerad?"},
    "crm-service-38": {"pl": "Czy integrujecie płatności i dostawę?", "nl": "Kunnen jullie betaal- en verzendsystemen integreren?", "sv": "Kan ni integrera betalning och leverans?"},
    "crm-service-39": {"pl": "Czy z sklepu da się zrobić aplikację mobilną?", "nl": "Kunnen jullie een mobiele app bouwen vanuit de webshop?", "sv": "Kan ni bygga en mobilapp från webbutiken?"},
    "crm-service-40": {"pl": "Sklep fashion na Laravel", "nl": "Fashion store op Laravel", "sv": "Modebutik på Laravel"},
    "crm-service-41": {"pl": "Sklep z elektroniką", "nl": "Electronics store development", "sv": "Elektronikbutik"},
    "crm-service-42": {"pl": "Sklep specjalistyczny na Laravel", "nl": "Specialzaken op Laravel", "sv": "Specialbutik på Laravel"},
    "crm-service-43": {"pl": "Marketplace na Laravel", "nl": "Marketplace op Laravel", "sv": "Marknadsplats på Laravel"},
    "crm-service-20": {"pl": "System zarządzania użytkownikami", "nl": "Gebruikersbeheer", "sv": "Användarhantering"},
    "crm-service-21": {"pl": "Role i kontrola dostępu", "nl": "Rollen en toegangsbeheer", "sv": "Roller och åtkomst"},
    "crm-service-22": {"pl": "System treści", "nl": "Contentsysteem", "sv": "Innehållssystem"},
    "crm-service-23": {"pl": "Moduły usługowe", "nl": "Servicemodules", "sv": "Tjänstemoduler"},
    "crm-service-24": {"pl": "Integracje API", "nl": "API-integraties", "sv": "API-integrationer"},
    "crm-service-25": {"pl": "Portale informacyjne", "nl": "Informatieportals", "sv": "Informationsportaler"},
    "crm-service-26": {"pl": "Portale korporacyjne", "nl": "Corporate portals", "sv": "Företagsportaler"},
    "crm-service-27": {"pl": "Portale B2B", "nl": "B2B-portals", "sv": "B2B-portaler"},
    "crm-service-28": {"pl": "Portale edukacyjne", "nl": "Onderwijsportals", "sv": "Utbildningsportaler"},
    "crm-service-29": {"pl": "Portale usługowe", "nl": "Serviceportals", "sv": "Tjänsteportaler"},
    "crm-service-30": {"pl": "Ile trwa budowa portalu?", "nl": "Hoe lang duurt portalontwikkeling?", "sv": "Hur lång tid tar portalutveckling?"},
    "crm-service-31": {"pl": "Czy portal da się skalować?", "nl": "Kun je een webportal schalen?", "sv": "Kan man skala en webbportal?"},
    "crm-service-32": {"pl": "Czy zintegrujecie portal z innymi systemami?", "nl": "Kunnen jullie de portal met andere systemen integreren?", "sv": "Kan ni integrera portalen med andra system?"},
    "crm-service-33": {"pl": "Czy zrobicie aplikację mobilną do portalu?", "nl": "Kunnen jullie een mobiele app voor de portal maken?", "sv": "Kan ni skapa en mobilapp för portalen?"},
    "crm-service-34": {"pl": "Czy portal można uruchomić etapami?", "nl": "Kunnen jullie de portal gefaseerd lanceren?", "sv": "Kan portalen lanseras i faser?"},
    "crm-service-19": {"pl": "Strony na WordPress", "nl": "WordPress website development", "sv": "WordPress-webbplatser"},
}

LANDING_MAP = {
    "dental clinics": {"pl": "kliniki stomatologiczne", "nl": "tandartspraktijken", "sv": "tandkliniker"},
    "auto service": {"pl": "serwisy samochodowe", "nl": "autobedrijven", "sv": "bilverkstäder"},
    "plumbing services": {"pl": "usługi hydrauliczne", "nl": "loodgietersdiensten", "sv": "rörmokartjänster"},
    "cleaning services": {"pl": "firmy sprzątające", "nl": "schoonmaakdiensten", "sv": "städtjänster"},
    "cosmetology": {"pl": "kosmetologia", "nl": "cosmetologie", "sv": "kosmetologi"},
    "hospitals": {"pl": "szpitale", "nl": "ziekenhuizen", "sv": "sjukhus"},
    "veterinary clinics": {"pl": "przychodnie weterynaryjne", "nl": "dierenklinieken", "sv": "veterinärkliniker"},
    "construction business": {"pl": "firmy budowlane", "nl": "bouwbedrijven", "sv": "byggföretag"},
    "fishing tackle stores": {"pl": "sklepy wędkarskie", "nl": "hengelsportzaken", "sv": "fiskeaffärer"},
    "home appliance stores": {"pl": "sklepy AGD", "nl": "witgoedwinkels", "sv": "vitvaruaffärer"},
    "home goods stores": {"pl": "sklepy z wyposażeniem domu", "nl": "woonwinkels", "sv": "heminredningsbutiker"},
    "clothing stores": {"pl": "sklepy odzieżowe", "nl": "kledingwinkels", "sv": "klädbutiker"},
    "toy stores": {"pl": "sklepy z zabawkami", "nl": "speelgoedwinkels", "sv": "leksaksaffärer"},
    "electronics stores": {"pl": "sklepy z elektroniką", "nl": "electronica-winkels", "sv": "elektronikbutiker"},
    "children's clothing stores": {"pl": "sklepy z odzieżą dziecięcą", "nl": "kinderkledingzaken", "sv": "barnklädesbutiker"},
    "bedding stores": {"pl": "sklepy z pościelą", "nl": "beddengoedwinkels", "sv": "sängklädesbutiker"},
    "beverage stores": {"pl": "sklepy z napojami", "nl": "drankenzaken", "sv": "dryckesbutiker"},
    "pet stores": {"pl": "sklepy zoologiczne", "nl": "dierenwinkels", "sv": "djuraffärer"},
    "furniture stores": {"pl": "sklepy meblowe", "nl": "meubelwinkels", "sv": "möbelbutiker"},
    "personal care stores": {"pl": "sklepy z pielęgnacją", "nl": "verzorgingswinkels", "sv": "hudvårdsbutiker"},
    "tableware stores": {"pl": "sklepy z zastawą", "nl": "tafelwarenwinkels", "sv": "porslinsbutiker"},
}

LEAD = {
    "pl": {
        "default": "Usługa MEOWMATRIX dla zespołów w Europie: jasny zakres, edytowalny system i delivery, które da się utrzymać po starcie.",
        "landing": "Landing page, które zamieniają zainteresowanie w konkretne działanie — czytelna oferta, formularz i pomiar efektów.",
        "commerce": "Sklep i checkout dopasowane do tego, jak sprzedajecie — katalog, płatności, dostawa i operacje, które skalują się razem z marką.",
        "portal": "Portal, w którym właściwi użytkownicy widzą właściwe narzędzia, treści i procesy — z rolami, modułami i integracjami.",
        "tech": "Solidny development pod produkt i marketing w Europie: maintainable kod, jasne API i front, który da się rozwijać.",
    },
    "nl": {
        "default": "MEOWMATRIX-dienst voor Europese teams: heldere scope, bewerkbaar systeem en delivery die na livegang onderhoudbaar blijft.",
        "landing": "Landingspagina’s die interesse omzetten in actie — duidelijke offers, formulieren en meetbare resultaten.",
        "commerce": "Webshop en checkout afgestemd op hoe u verkoopt — catalogus, betalingen, verzending en operaties die meegroeien.",
        "portal": "Een portal waarin de juiste gebruikers de juiste tools, content en processen zien — met rollen, modules en integraties.",
        "tech": "Solide development voor product- en marketingteams in Europa: maintainable code, duidelijke API’s en een front die mee kan.",
    },
    "sv": {
        "default": "MEOWMATRIX-tjänst för europeiska team: tydlig scope, redigerbart system och leverans som går att underhålla efter lansering.",
        "landing": "Landningssidor som omsätter intresse till handling — tydliga erbjudanden, formulär och mätbara resultat.",
        "commerce": "Butik och checkout anpassade efter hur ni säljer — katalog, betalningar, leverans och drift som växer med varumärket.",
        "portal": "En portal där rätt användare ser rätt verktyg, innehåll och processer — med roller, moduler och integrationer.",
        "tech": "Solid utveckling för produkt- och marketingteam i Europa: underhållbar kod, tydliga API:er och en front som går att bygga vidare.",
    },
}

FOCUS = {
    "pl": {
        "default": "klarowną architekturę informacji, UX i wdrożenie techniczne,",
        "landing": "konwersję, szybkość i czytelny przekaz oferty,",
        "commerce": "katalog, checkout i operacje sklepowe,",
        "portal": "role, moduły i bezpieczny dostęp,",
        "tech": "utrzymywalny kod i integracje,",
    },
    "nl": {
        "default": "duidelijke information architecture, UX en technische oplevering,",
        "landing": "conversie, snelheid en een helder aanbod,",
        "commerce": "catalogus, checkout en winkeloperaties,",
        "portal": "rollen, modules en veilige toegang,",
        "tech": "onderhoudbare code en integraties,",
    },
    "sv": {
        "default": "tydlig informationsarkitektur, UX och teknisk leverans,",
        "landing": "konvertering, hastighet och tydligt erbjudande,",
        "commerce": "katalog, checkout och butiksdrift,",
        "portal": "roller, moduler och säker åtkomst,",
        "tech": "underhållbar kod och integrationer,",
    },
}


def bucket(title: str, key: str) -> str:
    t = title.lower()
    if "landing page" in t:
        return "landing"
    if key in {
        "crm-service-11", "crm-service-12", "crm-service-13", "crm-service-14",
        "crm-service-16", "crm-service-40", "crm-service-41", "crm-service-42",
        "crm-service-43", "crm-service-46", "crm-service-35", "crm-service-36",
        "crm-service-37", "crm-service-38", "crm-service-39",
    }:
        return "commerce"
    if "portal" in t or key.startswith("crm-service-2") or key in {"crm-service-15", "crm-service-30", "crm-service-31", "crm-service-32", "crm-service-33", "crm-service-34"}:
        return "portal"
    if any(x in t for x in ["laravel", "node", "vue", "react", "next", "nuxt", "tailwind", "less", "scss"]):
        return "tech"
    return "default"


def landing_title(en_title: str, locale: str) -> str | None:
    m = re.match(r"Landing page for (.+)$", en_title, re.I)
    if not m:
        return None
    niche = m.group(1).strip()
    mapped = LANDING_MAP.get(niche)
    if not mapped:
        return None
    prefix = {"pl": "Landing page dla", "nl": "Landingspagina voor", "sv": "Landningssida för"}[locale]
    return f"{prefix} {mapped[locale]}"


def translate_row(row: dict, locale: str) -> dict:
    key = row["source_key"]
    b = bucket(row["title"], key)
    title = TITLES.get(key, {}).get(locale) or landing_title(row["title"], locale) or row["title"]
    lead = LEAD[locale][b]
    focus = FOCUS[locale][b]
    std = STANDARD[locale]
    meta_title = f"{title}{std['meta_suffix']}"
    desc = lead
    return {
        "source_key": key,
        "slug": row.get("slug"),
        "title": title,
        "lead": lead,
        "description": desc,
        "content": standard_content(locale, lead, focus),
        "benefits": std["benefits"],
        "features": std["features"],
        "process_steps": std["process_steps"],
        "target_audience": std["target_audience"],
        "cta_title": std["cta_title"],
        "cta_subtitle": std["cta_subtitle"],
        "meta_title": meta_title,
        "meta_description": desc[:160],
        "og_title": meta_title,
        "og_description": desc[:160],
    }


def main() -> None:
    items = json.loads(SRC.read_text())
    assert len(items) == 78, len(items)
    OUT.mkdir(parents=True, exist_ok=True)
    for locale in ("pl", "nl", "sv"):
        out_rows = [translate_row(row, locale) for row in items]
        missing = [r["source_key"] for r in items if r["source_key"] not in TITLES and not landing_title(r["title"], locale)]
        if missing:
            print("WARN missing explicit titles:", missing)
        path = OUT / f"services-{locale}.json"
        path.write_text(json.dumps(out_rows, ensure_ascii=False, indent=2) + "\n")
        print("wrote", path, len(out_rows))


if __name__ == "__main__":
    main()
