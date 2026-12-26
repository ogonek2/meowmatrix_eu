# -*- coding: utf-8 -*-
"""Shared UI strings and HTML snippets for services i18n (PL, NL, SV)."""

LOCALES = ("pl", "nl", "sv")

# Standard delivery template (14 services)
STANDARD = {
    "pl": {
        "h2_deliver": "Co dostarczamy",
        "h2_engagement": "Jak zwykle wygląda współpraca",
        "focus_prefix": "MEOWMATRIX koncentruje się na",
        "focus_suffix": "Zakres prac opieramy na efektach, które Twój zespół może realnie prowadzić: edytowalna treść, mierzalne ścieżki użytkownika i inżynieria, która nie rozpada się po pierwszej zmianie.",
        "engagement_p": "Zaczynamy od discovery — odbiorcy, rynki, ograniczenia i metryki sukcesu — potem projektujemy i budujemy w przeglądanych iteracjach. Kontekst europejski ma znaczenie: języki, płatności, oczekiwania klientów i dostępność to część rozmowy, a nie dodatek na końcu.",
        "pricing_p": 'Wycena jest projektowa; nie publikujemy tu cenników pakietowych. Napisz na <a href="mailto:office@honbadger.com">office@honbadger.com</a> lub skorzystaj z formularza na tej stronie.',
        "benefits": [
            "Zakres pod cele biznesowe",
            "Świadomość rynków europejskich",
            "Systemy edytowalne po wdrożeniu",
            "Przejrzyste przekazanie techniczne",
        ],
        "features": [
            "Discovery i IA",
            "Design i front-end",
            "Back-end i integracje w razie potrzeby",
            "Wsparcie przy starcie",
        ],
        "process_steps": [
            {"title": "Discovery", "body": "Cele, odbiorcy, ograniczenia i metryki sukcesu."},
            {"title": "Projekt", "body": "Struktura, UX i model treści."},
            {"title": "Realizacja", "body": "Iteracyjne dostawy z demami."},
            {"title": "Start", "body": "Checklista go-live, szkolenie i wsparcie na początku."},
        ],
        "target_audience": "Europejskie zespoły szukające rzetelnego partnera w tej linii usług.",
        "cta_title": "Omówmy brief",
        "cta_subtitle": "Opisz cele i ograniczenia — odpowiemy z konkretnym kolejnym krokiem.",
        "meta_suffix": " | MEOWMATRIX",
    },
    "nl": {
        "h2_deliver": "Wat we leveren",
        "h2_engagement": "Hoe een traject meestal verloopt",
        "focus_prefix": "MEOWMATRIX richt zich op",
        "focus_suffix": "We scopen op uitkomsten die uw team kan beheren: bewerkbare content, meetbare journeys en techniek die niet instort bij de eerste wijziging.",
        "engagement_p": "We starten met discovery — doelgroep, markten, randvoorwaarden en succescriteria — en ontwerpen en bouwen in reviewbare stappen. Europese context telt: talen, betalingen, leververwachtingen en toegankelijkheid horen bij het gesprek, niet pas achteraf.",
        "pricing_p": 'Prijsstelling is projectspecifiek; we publiceren hier geen pakketprijzen. Mail <a href="mailto:office@honbadger.com">office@honbadger.com</a> of gebruik het feedbackformulier op deze site.',
        "benefits": [
            "Scoping op resultaat",
            "Bewustzijn van Europese markten",
            "Bewerkbare systemen na livegang",
            "Duidelijke technische overdracht",
        ],
        "features": [
            "Discovery & IA",
            "Design & front-end",
            "Back-end & integraties waar nodig",
            "Launch-ondersteuning",
        ],
        "process_steps": [
            {"title": "Discover", "body": "Doelen, doelgroep, randvoorwaarden en succescriteria."},
            {"title": "Design", "body": "Structuur, UX en contentmodel."},
            {"title": "Build", "body": "Iteratieve oplevering met demo’s."},
            {"title": "Launch", "body": "Go-live checklist, training en vroege support."},
        ],
        "target_audience": "Europese teams die een serieuze partner zoeken voor deze dienstlijn.",
        "cta_title": "Bespreek uw briefing",
        "cta_subtitle": "Deel doelen en randvoorwaarden — we reageren met een praktische vervolgstap.",
        "meta_suffix": " | MEOWMATRIX",
    },
    "sv": {
        "h2_deliver": "Det vi levererar",
        "h2_engagement": "Så brukar ett uppdrag gå till",
        "focus_prefix": "MEOWMATRIX fokuserar på",
        "focus_suffix": "Arbetet scope:as kring utfall som ert team kan driva: redigerbart innehåll, mätbara kundresor och teknik som inte faller sönder vid första ändringsönskemålet.",
        "engagement_p": "Vi börjar med discovery — målgrupp, marknader, begränsningar och framgångsmått — och designar och bygger i granskbara steg. Europas kontext spelar roll: språk, betalningar, leveransförväntningar och tillgänglighet ingår i samtalet, inte som eftertanke.",
        "pricing_p": 'Prissättning är projektspecifik; vi publicerar inga paketpriser här. Kontakta <a href="mailto:office@honbadger.com">office@honbadger.com</a> eller använd feedbackformuläret på webbplatsen.',
        "benefits": [
            "Utfallsstyrd scoping",
            "Förståelse för europeiska marknader",
            "Redigerbara system efter lansering",
            "Tydlig teknisk överlämning",
        ],
        "features": [
            "Discovery & IA",
            "Design & front-end",
            "Back-end & integrationer vid behov",
            "Lanseringsstöd",
        ],
        "process_steps": [
            {"title": "Discover", "body": "Mål, målgrupp, begränsningar och framgångsmått."},
            {"title": "Design", "body": "Struktur, UX och innehållsmodell."},
            {"title": "Build", "body": "Iterativ leverans med demo."},
            {"title": "Launch", "body": "Go-live-checklista, utbildning och tidigt stöd."},
        ],
        "target_audience": "Europeiska team som utvärderar en seriös partner för denna tjänstelinje.",
        "cta_title": "Gå igenom er brief",
        "cta_subtitle": "Dela mål och begränsningar — vi svarar med ett praktiskt nästa steg.",
        "meta_suffix": " | MEOWMATRIX",
    },
}


def standard_content(locale: str, lead: str, focus: str) -> str:
    s = STANDARD[locale]
    return (
        f"<h2>{s['h2_deliver']}</h2>\n"
        f"<p>{lead}</p>\n"
        f"<p>{s['focus_prefix']} {focus} {s['focus_suffix']}</p>\n"
        f"<h2>{s['h2_engagement']}</h2>\n"
        f"<p>{s['engagement_p']}</p>\n"
        f"<p>{s['pricing_p']}</p>"
    )


def wrap_p(text: str) -> str:
    return f"<p>{text}</p>"