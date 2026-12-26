#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""Build partial services i18n JSON: title, lead, meta_title, meta_description (all 78)."""
from __future__ import annotations

import copy
import json
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
EN_PATH = Path("/workspace/wt-i18n-content/laravel/database/seeders/data/i18n/services-en-export.json")
OUT_DIR = ROOT / "laravel/database/seeders/data/i18n"

MEOW = " | MEOWMATRIX"


def trunc_meta(text: str, max_len: int = 155) -> str:
    if len(text) <= max_len:
        return text
    return text[: max_len - 1].rstrip() + "…"


def lead_p(lead: str) -> str:
    return f"<p>{lead}</p>"


# Per source_key: pl / nl / sv → title, lead, meta_title (meta_description defaults to trunc_meta(lead))
META: dict[str, dict[str, dict[str, str]]] = {
    "crm-service-86": {
        "pl": {
            "title": "Usługi online dla szpitali",
            "lead": "Cyfrowe usługi dla szpitali i klinik, które potrzebują przejrzystych ścieżek pacjenta, procesów rejestracji i informacji o oddziałach — bez nachalnych obietnic medycznych.",
            "meta_title": "Usługi online dla szpitali" + MEOW,
        },
        "nl": {
            "title": "Online diensten voor ziekenhuizen",
            "lead": "Digitale diensten voor ziekenhuizen en klinieken die duidelijkere patiëntreizen, afspraakflows en afdelingsinformatie nodig hebben — zonder verzonnen medische claims.",
            "meta_title": "Online diensten voor ziekenhuizen" + MEOW,
        },
        "sv": {
            "title": "Onlinetjänster för sjukhus",
            "lead": "Digitala tjänster för sjukhus och kliniker som behöver tydligare patientresor, bokningsflöden och avdelningsinformation — utan påhittade medicinska löften.",
            "meta_title": "Onlinetjänster för sjukhus" + MEOW,
        },
    },
    "crm-service-78": {
        "pl": {
            "title": "Kompleksowa obecność cyfrowa",
            "lead": "Skoordynowana strona, system marki i plan wdrożenia, dzięki którym europejska publiczność od pierwszego dnia widzi spójną obecność cyfrową.",
            "meta_title": "Kompleksowa obecność cyfrowa" + MEOW,
        },
        "nl": {
            "title": "Sleutelklare digitale aanwezigheid",
            "lead": "Een afgestemde website, merksysteem en lanceringsplan zodat uw Europese doelgroep vanaf dag één één coherent digitaal gezicht ziet.",
            "meta_title": "Sleutelklare digitale aanwezigheid" + MEOW,
        },
        "sv": {
            "title": "Nyckelfärdig digital närvaro",
            "lead": "En samordnad webbplats, varumärkessystem och lanseringsplan så att er europeiska målgrupp möter en sammanhängande digital närvaro från dag ett.",
            "meta_title": "Nyckelfärdig digital närvaro" + MEOW,
        },
    },
    "crm-service-9": {
        "pl": {
            "title": "Tworzenie stron internetowych",
            "lead": "Strony na miarę dla europejskich firm, które potrzebują czegoś więcej niż gotowego motywu: przejrzystej architektury informacji, wydajnego front-endu i workflow CMS, którym zespół sam zarządza.",
            "meta_title": "Tworzenie stron internetowych" + MEOW,
        },
        "nl": {
            "title": "Websiteontwikkeling",
            "lead": "Maatwerkwebsites voor Europese bedrijven die meer nodig hebben dan een thema: heldere informatiearchitectuur, performante front-ends en CMS-workflows die uw team zelf beheert.",
            "meta_title": "Websiteontwikkeling" + MEOW,
        },
        "sv": {
            "title": "Webbplatsutveckling",
            "lead": "Skräddarsydda webbplatser för europeiska företag som behöver mer än ett tema: tydlig informationsarkitektur, snabba front ends och CMS-arbetsflöden som ert team kan äga.",
            "meta_title": "Webbplatsutveckling" + MEOW,
        },
    },
    "crm-service-49": {
        "pl": {
            "title": "Landing page na zamówienie",
            "lead": "Strony docelowe nastawione na konwersję — kampanie, usługi i premiery produktów z jasną strukturą, szybkością i mierzalnymi kolejnymi krokami.",
            "meta_title": "Landing page na zamówienie" + MEOW,
        },
        "nl": {
            "title": "Maatwerk landingspagina’s",
            "lead": "Conversiegerichte landingspagina’s voor campagnes, diensten en productlanceringen — helder opgebouwd, snel en met meetbare vervolgstappen.",
            "meta_title": "Maatwerk landingspagina’s" + MEOW,
        },
        "sv": {
            "title": "Skräddarsydda landningssidor",
            "lead": "Konverteringsfokuserade landningssidor för kampanjer, tjänster och produktlanseringar — tydlig struktur, snabb laddning och mätbara nästa steg.",
            "meta_title": "Skräddarsydda landningssidor" + MEOW,
        },
    },
    "crm-service-11": {
        "pl": {
            "title": "Tworzenie sklepów internetowych",
            "lead": "E-commerce dla marek, które potrzebują katalogu, checkoutu i operacji dopasowanych do europejskich rynków — nie szablonów, które łamią się pod realnymi regułami.",
            "meta_title": "Tworzenie sklepów internetowych" + MEOW,
        },
        "nl": {
            "title": "E-commerce ontwikkeling",
            "lead": "E-commerce voor merken die catalogi, checkout en operaties nodig hebben die passen bij Europese markten — geen standaardtemplates die breken onder echte regels.",
            "meta_title": "E-commerce ontwikkeling" + MEOW,
        },
        "sv": {
            "title": "E-handelsutveckling",
            "lead": "E-handel för varumärken som behöver katalog, kassa och drift anpassad till europeiska marknader — inte lådade mallar som kraschar under verkliga regler.",
            "meta_title": "E-handelsutveckling" + MEOW,
        },
    },
    "crm-service-15": {
        "pl": {
            "title": "Tworzenie portali internetowych",
            "lead": "Portale łączące użytkowników, treści i usługi w jednym uwierzytelnionym doświadczeniu — z rolami, integracjami i fazowym rozwojem.",
            "meta_title": "Tworzenie portali internetowych" + MEOW,
        },
        "nl": {
            "title": "Webportaalontwikkeling",
            "lead": "Webportalen die gebruikers, content en diensten samenbrengen in één geauthenticeerde ervaring — gebouwd voor rollen, integraties en gefaseerde groei.",
            "meta_title": "Webportaalontwikkeling" + MEOW,
        },
        "sv": {
            "title": "Utveckling av webbportaler",
            "lead": "Webbportaler som samlar användare, innehåll och tjänster i en autentiserad upplevelse — byggda för roller, integrationer och stegvis tillväxt.",
            "meta_title": "Utveckling av webbportaler" + MEOW,
        },
    },
    "crm-service-18": {
        "pl": {
            "title": "Tworzenie systemów CMS",
            "lead": "CMS, w którym redakcja bezpiecznie publikuje strony: ustrukturyzowana treść, uprawnienia i front-end, który pozostaje szybki wraz ze wzrostem serwisu.",
            "meta_title": "Tworzenie systemów CMS" + MEOW,
        },
        "nl": {
            "title": "CMS-ontwikkeling",
            "lead": "CMS-ontwikkeling zodat redacteuren veilig pagina’s kunnen publiceren: gestructureerde content, rechten en front-ends die snel blijven als de site groeit.",
            "meta_title": "CMS-ontwikkeling" + MEOW,
        },
        "sv": {
            "title": "CMS-utveckling",
            "lead": "CMS-utveckling så att redaktörer kan publicera sidor säkert: strukturerat innehåll, behörigheter och front ends som förblir snabba när webbplatsen växer.",
            "meta_title": "CMS-utveckling" + MEOW,
        },
    },
    "crm-service-79": {
        "pl": {
            "title": "Płatna reklama w social media",
            "lead": "Kampanie social media wsparte landingami i pomiarem, które wiążą budżet reklamowy z wynikami — kreacja i konwersja w jednym układzie.",
            "meta_title": "Płatna reklama w social media" + MEOW,
        },
        "nl": {
            "title": "Betaalde social advertising",
            "lead": "Betaalde social campagnes ondersteund door landings en tracking die advertentiebudget verantwoordelijk maken — creatie en conversie samen.",
            "meta_title": "Betaalde social advertising" + MEOW,
        },
        "sv": {
            "title": "Betald social annonsering",
            "lead": "Betald social och kampanjer med landningssidor och spårning som gör annonsbudgeten ansvarstagande — kreativt och konvertering i samma upplägg.",
            "meta_title": "Betald social annonsering" + MEOW,
        },
    },
    "crm-service-80": {
        "pl": {
            "title": "Google Shopping",
            "lead": "Przygotowanie do Google Shopping: feedy produktowe, jakość landingów i architektura sklepu, która wspiera reklamy produktowe bez walki z katalogiem.",
            "meta_title": "Google Shopping" + MEOW,
        },
        "nl": {
            "title": "Google Shopping",
            "lead": "Google Shopping-gereedheid: productfeeds, landingkwaliteit en storefrontstructuur die shopping ads laat converteren zonder strijd met uw catalogus.",
            "meta_title": "Google Shopping" + MEOW,
        },
        "sv": {
            "title": "Google Shopping",
            "lead": "Google Shopping-redo: produktflöden, landningskvalitet och butiksstruktur som hjälper shoppingannonser att konvertera utan att kämpa mot er katalog.",
            "meta_title": "Google Shopping" + MEOW,
        },
    },
    "crm-service-81": {
        "pl": {
            "title": "SEO i wzrost organiczny",
            "lead": "Techniczne i contentowe SEO dla europejskich serwisów: indeksowalna architektura, wydajność i wzorce redakcyjne, które budują ruch organiczny.",
            "meta_title": "SEO i wzrost organiczny" + MEOW,
        },
        "nl": {
            "title": "SEO & organisch groeien",
            "lead": "Technische en content-SEO voor Europese sites: crawlbare architectuur, performance en redactionele patronen die organisch groeien versterken.",
            "meta_title": "SEO & organisch groeien" + MEOW,
        },
        "sv": {
            "title": "SEO och organisk tillväxt",
            "lead": "Teknisk och innehålls-SEO för europeiska webbplatser: crawlbar arkitektur, prestanda och redaktionella mönster som bygger organisk tillväxt.",
            "meta_title": "SEO och organisk tillväxt" + MEOW,
        },
    },
    "crm-service-82": {
        "pl": {
            "title": "Branding",
            "lead": "Systemy marki dla produktów cyfrowych i stron — tożsamość wizualna, komunikacja i fundamenty UI, z których realnie korzystają strona i kampanie.",
            "meta_title": "Branding" + MEOW,
        },
        "nl": {
            "title": "Branding",
            "lead": "Merk systemen voor digitale producten en sites — visuele identiteit, messaging en UI-fundamenten die uw website en campagnes echt kunnen gebruiken.",
            "meta_title": "Branding" + MEOW,
        },
        "sv": {
            "title": "Varumärkesbyggande",
            "lead": "Varumärkessystem för digitala produkter och webbplatser — visuell identitet, budskap och UI-grund som webbplats och kampanjer faktiskt kan använda.",
            "meta_title": "Varumärkesbyggande" + MEOW,
        },
    },
    "crm-service-83": {
        "pl": {
            "title": "Content marketing",
            "lead": "Systemy content marketingu: mapy tematów, szablony i workflow publikacji, które informują europejską publiczność bez wypalenia zespołu.",
            "meta_title": "Content marketing" + MEOW,
        },
        "nl": {
            "title": "Contentmarketing",
            "lead": "Contentmarketing systemen: topic maps, templates en publicatieworkflows die Europese doelgroepen informeren zonder het team uit te putten.",
            "meta_title": "Contentmarketing" + MEOW,
        },
        "sv": {
            "title": "Innehållsmarknadsföring",
            "lead": "System för innehållsmarknadsföring: ämneskartor, mallar och publiceringsflöden som håller europeiska målgrupper informerade utan att bränna ut teamet.",
            "meta_title": "Innehållsmarknadsföring" + MEOW,
        },
    },
    "crm-service-84": {
        "pl": {
            "title": "Promocja na Prom.ua",
            "lead": "Wsparcie promocji na Prom.ua dla marek sprzedających na rynku CIS i równolegle budujących kanały w UE — ogłoszenia, struktura i higiena kampanii.",
            "meta_title": "Promocja na Prom.ua" + MEOW,
        },
        "nl": {
            "title": "Promotie op Prom.ua",
            "lead": "Promotieondersteuning op Prom.ua voor merken die nog op de CIS-marktplaats verkopen én Europese kanalen opbouwen — listings, structuur en campagnehygiëne.",
            "meta_title": "Promotie op Prom.ua" + MEOW,
        },
        "sv": {
            "title": "Marknadsföring på Prom.ua",
            "lead": "Stöd för marknadsföring på Prom.ua för varumärken som fortfarande säljer på CIS-marknadsplatsen och samtidigt bygger europeiska kanaler — annonser, struktur och kampanjhygien.",
            "meta_title": "Marknadsföring på Prom.ua" + MEOW,
        },
    },
    "crm-service-85": {
        "pl": {
            "title": "ASO — optymalizacja sklepów z aplikacjami",
            "lead": "App Store Optimization: metadane, kreacje i obecność w sklepie dopasowane do tego, jak użytkownicy naprawdę wyszukują i oceniają aplikacje.",
            "meta_title": "ASO — optymalizacja sklepów z aplikacjami" + MEOW,
        },
        "nl": {
            "title": "ASO — app store-optimalisatie",
            "lead": "App Store-optimalisatie zodat listingmetadata, creatives en store-aanwezigheid aansluiten bij hoe mensen apps zoeken en beoordelen.",
            "meta_title": "ASO — app store-optimalisatie" + MEOW,
        },
        "sv": {
            "title": "ASO — app store-optimering",
            "lead": "App Store-optimering så att listningsmetadata, kreativ material och närvaro i butiken matchar hur användare faktiskt söker och bedömer appar.",
            "meta_title": "ASO — app store-optimering" + MEOW,
        },
    },
}

# Extend via exec of data file generated below in same repo
_DATA_FILE = Path(__file__).with_name("partial_meta_data.py")
if _DATA_FILE.exists():
    _ns: dict = {}
    exec(_DATA_FILE.read_text(encoding="utf-8"), _ns)
    META.update(_ns.get("META", {}))


def build_locale(en_items: list, locale: str) -> list:
    out = []
    missing = []
    for item in en_items:
        key = item["source_key"]
        row = copy.deepcopy(item)
        tr = META.get(key, {}).get(locale)
        if not tr:
            missing.append(key)
            continue
        row["title"] = tr["title"]
        row["lead"] = tr["lead"]
        row["meta_title"] = tr["meta_title"]
        row["meta_description"] = tr.get("meta_description") or trunc_meta(tr["lead"])
        row["description"] = lead_p(tr["lead"])
        out.append(row)
    if missing:
        raise SystemExit(f"Missing {locale} meta for: {missing}")
    return out


def main() -> None:
    en = json.loads(EN_PATH.read_text(encoding="utf-8"))
    assert len(en) == 78
    OUT_DIR.mkdir(parents=True, exist_ok=True)
    for loc in ("pl", "nl", "sv"):
        data = build_locale(en, loc)
        path = OUT_DIR / f"services-{loc}.json"
        path.write_text(json.dumps(data, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")
        print(f"wrote {path} ({len(data)} services)")


if __name__ == "__main__":
    main()