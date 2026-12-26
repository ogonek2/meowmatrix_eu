#!/usr/bin/env python3
"""Generate Laravel UI lang JSON and markets.php (baseline phrase keys + expanded coverage)."""
from __future__ import annotations

import json
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
LANG = ROOT / "lang"
BASELINE = Path("/workspace/wt-locale-routing/laravel/lang")


def php_export(data: dict) -> str:
    lines = ["<?php", "", "return ["]
    for market, fields in data.items():
        lines.append(f"    '{market}' => [")
        for key, val in fields.items():
            escaped = val.replace("\\", "\\\\").replace("'", "\\'")
            lines.append(f"        '{key}' => '{escaped}',")
        lines.append("    ],")
    lines.append("];")
    lines.append("")
    return "\n".join(lines)


def load_json(path: Path) -> dict[str, str]:
    if path.is_file():
        return json.loads(path.read_text(encoding="utf-8"))
    return {}


# English phrase keys (values = English). Merged on top of routing baseline.
EN_EXTRA: dict[str, str] = {
    "English": "English",
    "Polski": "Polski",
    "Nederlands": "Nederlands",
    "Svenska": "Svenska",
    "Country site": "Country site",
    "Switch country site": "Switch country site",
    "MEOWMATRIX home": "MEOWMATRIX home",
    "Close": "Close",
    "Back": "Back",
    "Page not found": "Page not found",
    "That URL is not part of meowmatrix.eu. Try the homepage or services catalogue.":
        "That URL is not part of meowmatrix.eu. Try the homepage or services catalogue.",
    "Cookies": "Cookies",
    "Necessary cookies keep the site running. Analytics load only if you accept.":
        "Necessary cookies keep the site running. Analytics load only if you accept.",
    "Cookie consent": "Cookie consent",
    "Explore": "Explore",
    "Legal & network": "Legal & network",
    "Project brief": "Project brief",
    "Ukrainian product studio working with clients across Europe. Strategy, design and engineering in one orbit.":
        "Ukrainian product studio working with clients across Europe. Strategy, design and engineering in one orbit.",
    "Currently viewing the :label site (:currency context).":
        "Currently viewing the :label site (:currency context).",
    "Crafted in Ukraine for Europe.": "Crafted in Ukraine for Europe.",
    "Laravel · Vue · React · Next · Nuxt": "Laravel · Vue · React · Next · Nuxt",
    "Name": "Name",
    "Phone": "Phone",
    "Your name": "Your name",
    "Email": "Email",
    "Message": "Message",
    "(optional)": "(optional)",
    "you@company.com": "you@company.com",
    "What should we help with?": "What should we help with?",
    "Send": "Send",
    "Preferred messenger": "Preferred messenger",
    "How should we contact you": "How should we contact you",
    "Telegram": "Telegram",
    "WhatsApp": "WhatsApp",
    "Viber": "Viber",
    "By sending, you agree to our privacy policy.":
        "By sending, you agree to our privacy policy.",
    "By sending, you agree to our privacy policy. We contact you only via the phone and messenger you choose.":
        "By sending, you agree to our privacy policy. We contact you only via the phone and messenger you choose.",
    "Get a quick callback": "Get a quick callback",
    "Leave your name and phone — we will reach you on Telegram, WhatsApp or Viber.":
        "Leave your name and phone — we will reach you on Telegram, WhatsApp or Viber.",
    "Thanks — we will contact you on your chosen messenger.":
        "Thanks — we will contact you on your chosen messenger.",
    "Thanks — we will reply shortly.": "Thanks — we will reply shortly.",
    "Thanks — we've saved your brief and will follow up soon.":
        "Thanks — we've saved your brief and will follow up soon.",
    "Saved. We will get back to you soon.": "Saved. We will get back to you soon.",
    "Something went wrong. Please try again.": "Something went wrong. Please try again.",
    "Unable to send right now.": "Unable to send right now.",
    "This field is required.": "This field is required.",
    "Email is required.": "Email is required.",
    "Enter a valid email address.": "Enter a valid email address.",
    "Please confirm this before sending.": "Please confirm this before sending.",
    "Please fix the highlighted fields before continuing.":
        "Please fix the highlighted fields before continuing.",
    "Project intake": "Project intake",
    "Answer a few short steps — we use this to prepare a clear technical specification. You can go back anytime; your answers stay filled in.":
        "Answer a few short steps — we use this to prepare a clear technical specification. You can go back anytime; your answers stay filled in.",
    "Contact": "Contact",
    "Project": "Project",
    "Scope": "Scope",
    "Plan": "Plan",
    "About you": "About you",
    "Your project": "Your project",
    "Scope & design": "Scope & design",
    "Budget & timing": "Budget & timing",
    "Review & send": "Review & send",
    "Next": "Next",
    "Submit brief": "Submit brief",
    "Work email": "Work email",
    "Your name *": "Your name",
    "I agree to the privacy policy": "I agree to the privacy policy",
    "Optional marketing emails": "Optional marketing emails",
    "This is a fictional demo / concept case for illustration. Brand names are invented. Any metrics are scenario figures, not achieved client results.":
        "This is a fictional demo / concept case for illustration. Brand names are invented. Any metrics are scenario figures, not achieved client results.",
    "Real client projects plus clearly labelled demo / concept cases. Demo metrics are illustrative scenario figures only.":
        "Real client projects plus clearly labelled demo / concept cases. Demo metrics are illustrative scenario figures only.",
    "Case studies": "Case studies",
    "Portfolio": "Portfolio",
    "Frequently asked questions": "Frequently asked questions",
    "Privacy Policy": "Privacy Policy",
    "Terms of Service": "Terms of Service",
    "Cookie Policy": "Cookie Policy",
    "Last updated: December 2026": "Last updated: December 2026",
    "Controller": "Controller",
    "What we collect": "What we collect",
    "Purposes and legal bases": "Purposes and legal bases",
    "Recipients": "Recipients",
    "International transfers": "International transfers",
    "Retention": "Retention",
    "Your rights": "Your rights",
    "No professional advice warranty": "No professional advice warranty",
    "Acceptable use": "Acceptable use",
    "Intellectual property": "Intellectual property",
    "Liability": "Liability",
    "Necessary cookies": "Necessary cookies",
    "Optional analytics": "Optional analytics",
    "Managing preferences": "Managing preferences",
    "Trusted by teams building in Europe": "Trusted by teams building in Europe",
    "Industries": "Industries",
    "What we build": "What we build",
    "All services": "All services",
    "Selected work": "Selected work",
    "All cases": "All cases",
    "Latest insights": "Latest insights",
    "All articles": "All articles",
    "Meet the team": "Meet the team",
    "Common questions": "Common questions",
    "All FAQ": "All FAQ",
    "View": "View",
    "Discuss this service": "Discuss this service",
    "Start a brief": "Start a brief",
    "Page not found | MEOWMATRIX": "Page not found | MEOWMATRIX",
    "The page you requested does not exist.": "The page you requested does not exist.",
    "pages.privacy.title": "Privacy Policy",
    "pages.terms.title": "Terms of Service",
    "pages.cookies.title": "Cookie Policy",
    "pages.how_we_work.title": "How we work: stack, automation, and clarity",
}

PL_EXTRA: dict[str, str] = {
    "English": "English",
    "Polski": "Polski",
    "Nederlands": "Nederlands",
    "Svenska": "Svenska",
    "Country site": "Strona kraju",
    "Switch country site": "Zmień stronę kraju",
    "MEOWMATRIX home": "Strona główna MEOWMATRIX",
    "Close": "Zamknij",
    "Back": "Wstecz",
    "Page not found": "Nie znaleziono strony",
    "That URL is not part of meowmatrix.eu. Try the homepage or services catalogue.":
        "Ten adres nie należy do meowmatrix.eu. Spróbuj strony głównej lub katalogu usług.",
    "Cookies": "Pliki cookie",
    "Necessary cookies keep the site running. Analytics load only if you accept.":
        "Niezbędne pliki cookie utrzymują działanie strony. Analityka ładuje się tylko po akceptacji.",
    "Cookie consent": "Zgoda na pliki cookie",
    "Explore": "Odkrywaj",
    "Legal & network": "Prawne i sieć",
    "Project brief": "Brief projektu",
    "Ukrainian product studio working with clients across Europe. Strategy, design and engineering in one orbit.":
        "Ukraińskie studio produktowe współpracujące z klientami w całej Europie. Strategia, design i inżynieria w jednym zespole.",
    "Currently viewing the :label site (:currency context).":
        "Przeglądasz wersję dla :label (kontekst waluty: :currency).",
    "Crafted in Ukraine for Europe.": "Tworzone na Ukrainie dla Europy.",
    "Name": "Imię i nazwisko",
    "Phone": "Telefon",
    "Your name": "Twoje imię",
    "Email": "E-mail",
    "Message": "Wiadomość",
    "(optional)": "(opcjonalnie)",
    "What should we help with?": "W czym możemy pomóc?",
    "Send": "Wyślij",
    "Preferred messenger": "Preferowany komunikator",
    "How should we contact you": "Jak mamy się z Tobą skontaktować",
    "By sending, you agree to our privacy policy.":
        "Wysyłając formularz, akceptujesz politykę prywatności.",
    "By sending, you agree to our privacy policy. We contact you only via the phone and messenger you choose.":
        "Wysyłając formularz, akceptujesz politykę prywatności. Kontaktujemy się tylko pod wskazany numer i przez wybrany komunikator.",
    "Get a quick callback": "Szybki kontakt zwrotny",
    "Leave your name and phone — we will reach you on Telegram, WhatsApp or Viber.":
        "Zostaw imię i telefon — skontaktujemy się przez Telegram, WhatsApp lub Viber.",
    "Thanks — we will contact you on your chosen messenger.":
        "Dziękujemy — skontaktujemy się przez wybrany komunikator.",
    "Thanks — we will reply shortly.": "Dziękujemy — wkrótce odpowiemy.",
    "Thanks — we've saved your brief and will follow up soon.":
        "Dziękujemy — zapisaliśmy brief i wkrótce się odezwiemy.",
    "Saved. We will get back to you soon.": "Zapisano. Wkrótce się odezwiemy.",
    "Something went wrong. Please try again.": "Coś poszło nie tak. Spróbuj ponownie.",
    "Unable to send right now.": "Nie udało się wysłać. Spróbuj za chwilę.",
    "This field is required.": "To pole jest wymagane.",
    "Email is required.": "Adres e-mail jest wymagany.",
    "Enter a valid email address.": "Podaj prawidłowy adres e-mail.",
    "Please confirm this before sending.": "Zaznacz to pole przed wysłaniem.",
    "Please fix the highlighted fields before continuing.":
        "Popraw zaznaczone pola, zanim przejdziesz dalej.",
    "Project intake": "Przyjęcie projektu",
    "Answer a few short steps — we use this to prepare a clear technical specification. You can go back anytime; your answers stay filled in.":
        "Odpowiedz na kilka krótkich kroków — na tej podstawie przygotujemy czytelną specyfikację techniczną. Możesz wracać; odpowiedzi pozostają zapisane.",
    "Contact": "Kontakt",
    "Project": "Projekt",
    "Scope": "Zakres",
    "Plan": "Plan",
    "About you": "O Tobie",
    "Your project": "Twój projekt",
    "Scope & design": "Zakres i design",
    "Budget & timing": "Budżet i harmonogram",
    "Review & send": "Podsumowanie i wysyłka",
    "Next": "Dalej",
    "Submit brief": "Wyślij brief",
    "Work email": "Służbowy e-mail",
    "Your name *": "Twoje imię i nazwisko",
    "I agree to the privacy policy": "Akceptuję politykę prywatności",
    "Optional marketing emails": "Opcjonalne e-maile marketingowe",
    "This is a fictional demo / concept case for illustration. Brand names are invented. Any metrics are scenario figures, not achieved client results.":
        "To fikcyjne demo / koncept ilustracyjny. Nazwy marek są wymyślone. Wszelkie metryki to scenariusze, nie wyniki klientów.",
    "Real client projects plus clearly labelled demo / concept cases. Demo metrics are illustrative scenario figures only.":
        "Prawdziwe projekty klientów oraz wyraźnie oznaczone demo / koncepty. Metryki w demo to wyłącznie ilustracyjne scenariusze.",
    "Case studies": "Studia przypadków",
    "Portfolio": "Portfolio",
    "Frequently asked questions": "Najczęściej zadawane pytania",
    "Privacy Policy": "Polityka prywatności",
    "Terms of Service": "Regulamin",
    "Cookie Policy": "Polityka plików cookie",
    "Last updated: December 2026": "Ostatnia aktualizacja: grudzień 2026",
    "Controller": "Administrator danych",
    "What we collect": "Jakie dane zbieramy",
    "Purposes and legal bases": "Cele i podstawy prawne",
    "Recipients": "Odbiorcy",
    "International transfers": "Transfery międzynarodowe",
    "Retention": "Okres przechowywania",
    "Your rights": "Twoje prawa",
    "No professional advice warranty": "Brak gwarancji porady zawodowej",
    "Acceptable use": "Dozwolone użytkowanie",
    "Intellectual property": "Własność intelektualna",
    "Liability": "Odpowiedzialność",
    "Necessary cookies": "Niezbędne pliki cookie",
    "Optional analytics": "Opcjonalna analityka",
    "Managing preferences": "Zarządzanie preferencjami",
    "Trusted by teams building in Europe": "Zaufali nam zespoły budujące w Europie",
    "Industries": "Branże",
    "What we build": "Co tworzymy",
    "All services": "Wszystkie usługi",
    "Selected work": "Wybrane projekty",
    "All cases": "Wszystkie realizacje",
    "Latest insights": "Najnowsze artykuły",
    "All articles": "Wszystkie artykuły",
    "Meet the team": "Poznaj zespół",
    "Common questions": "Najczęstsze pytania",
    "All FAQ": "Całe FAQ",
    "View": "Zobacz",
    "Discuss this service": "Porozmawiajmy o tej usłudze",
    "Start a brief": "Rozpocznij brief",
    "Page not found | MEOWMATRIX": "Nie znaleziono strony | MEOWMATRIX",
    "The page you requested does not exist.": "Żądana strona nie istnieje.",
    "pages.privacy.title": "Polityka prywatności",
    "pages.terms.title": "Regulamin",
    "pages.cookies.title": "Polityka plików cookie",
    "pages.how_we_work.title": "Jak pracujemy: stack, automatyzacja i przejrzystość",
}

NL_EXTRA: dict[str, str] = {
    "English": "English",
    "Polski": "Polski",
    "Nederlands": "Nederlands",
    "Svenska": "Svenska",
    "Country site": "Landensite",
    "Switch country site": "Van landensite wisselen",
    "Close": "Sluiten",
    "Back": "Terug",
    "Page not found": "Pagina niet gevonden",
    "That URL is not part of meowmatrix.eu. Try the homepage or services catalogue.":
        "Die URL hoort niet bij meowmatrix.eu. Probeer de homepage of het dienstenoverzicht.",
    "Cookies": "Cookies",
    "Necessary cookies keep the site running. Analytics load only if you accept.":
        "Noodzakelijke cookies houden de site draaiend. Analytics laden alleen als u accepteert.",
    "Cookie consent": "Cookie-toestemming",
    "Explore": "Verkennen",
    "Legal & network": "Juridisch & netwerk",
    "Project brief": "Projectbrief",
    "Ukrainian product studio working with clients across Europe. Strategy, design and engineering in one orbit.":
        "Oekraïense productstudio dat met klanten in heel Europa werkt. Strategie, design en engineering in één team.",
    "Currently viewing the :label site (:currency context).":
        "U bekijkt de site voor :label (context: :currency).",
    "Crafted in Ukraine for Europe.": "Gemaakt in Oekraïne voor Europa.",
    "Name": "Naam",
    "Phone": "Telefoon",
    "Your name": "Uw naam",
    "Email": "E-mail",
    "Message": "Bericht",
    "(optional)": "(optioneel)",
    "What should we help with?": "Waar kunnen we mee helpen?",
    "Send": "Versturen",
    "Preferred messenger": "Voorkeurs-messenger",
    "How should we contact you": "Hoe mogen we contact opnemen",
    "By sending, you agree to our privacy policy.":
        "Door te versturen gaat u akkoord met ons privacybeleid.",
    "By sending, you agree to our privacy policy. We contact you only via the phone and messenger you choose.":
        "Door te versturen gaat u akkoord met ons privacybeleid. We nemen alleen contact op via het gekozen nummer en messenger.",
    "Get a quick callback": "Snel teruggebeld worden",
    "Leave your name and phone — we will reach you on Telegram, WhatsApp or Viber.":
        "Laat uw naam en telefoon achter — we bereiken u via Telegram, WhatsApp of Viber.",
    "Thanks — we will contact you on your chosen messenger.":
        "Bedankt — we nemen contact op via uw gekozen messenger.",
    "Thanks — we will reply shortly.": "Bedankt — we reageren spoedig.",
    "Thanks — we've saved your brief and will follow up soon.":
        "Bedankt — we hebben uw brief opgeslagen en nemen snel contact op.",
    "Saved. We will get back to you soon.": "Opgeslagen. We nemen snel contact op.",
    "Something went wrong. Please try again.": "Er ging iets mis. Probeer het opnieuw.",
    "Unable to send right now.": "Verzenden lukt nu niet.",
    "This field is required.": "Dit veld is verplicht.",
    "Email is required.": "E-mail is verplicht.",
    "Enter a valid email address.": "Voer een geldig e-mailadres in.",
    "Please confirm this before sending.": "Bevestig dit voordat u verstuurt.",
    "Please fix the highlighted fields before continuing.":
        "Corrigeer de gemarkeerde velden voordat u verdergaat.",
    "Project intake": "Projectintake",
    "Contact": "Contact",
    "Project": "Project",
    "Scope": "Scope",
    "Plan": "Planning",
    "About you": "Over u",
    "Your project": "Uw project",
    "Scope & design": "Scope & design",
    "Budget & timing": "Budget & planning",
    "Review & send": "Controleren & versturen",
    "Next": "Volgende",
    "Submit brief": "Brief versturen",
    "Work email": "Zakelijk e-mailadres",
    "I agree to the privacy policy": "Ik ga akkoord met het privacybeleid",
    "Optional marketing emails": "Optionele marketingmails",
    "This is a fictional demo / concept case for illustration. Brand names are invented. Any metrics are scenario figures, not achieved client results.":
        "Dit is een fictieve demo-/conceptcase ter illustratie. Merknamen zijn verzonnen. Cijfers zijn scenarioschattingen, geen behaalde klantresultaten.",
    "Real client projects plus clearly labelled demo / concept cases. Demo metrics are illustrative scenario figures only.":
        "Echte klantprojecten plus duidelijk gelabelde demo-/conceptcases. Demometrics zijn illustratieve scenariocijfers.",
    "Case studies": "Case studies",
    "Frequently asked questions": "Veelgestelde vragen",
    "Privacy Policy": "Privacybeleid",
    "Terms of Service": "Algemene voorwaarden",
    "Cookie Policy": "Cookiebeleid",
    "Last updated: December 2026": "Laatst bijgewerkt: december 2026",
    "Controller": "Verwerkingsverantwoordelijke",
    "What we collect": "Welke gegevens we verzamelen",
    "Purposes and legal bases": "Doelen en rechtsgronden",
    "Recipients": "Ontvangers",
    "International transfers": "Internationale doorgifte",
    "Retention": "Bewaartermijn",
    "Your rights": "Uw rechten",
    "No professional advice warranty": "Geen garantie op professioneel advies",
    "Acceptable use": "Toegestaan gebruik",
    "Intellectual property": "Intellectueel eigendom",
    "Liability": "Aansprakelijkheid",
    "Necessary cookies": "Noodzakelijke cookies",
    "Optional analytics": "Optionele analytics",
    "Managing preferences": "Voorkeuren beheren",
    "Trusted by teams building in Europe": "Vertrouwd door teams die in Europa bouwen",
    "What we build": "Wat we bouwen",
    "All services": "Alle diensten",
    "Selected work": "Geselecteerd werk",
    "All cases": "Alle cases",
    "Latest insights": "Laatste inzichten",
    "All articles": "Alle artikelen",
    "Meet the team": "Ontmoet het team",
    "Common questions": "Veelvoorkomende vragen",
    "All FAQ": "Alle FAQ",
    "View": "Bekijken",
    "Discuss this service": "Bespreek deze dienst",
    "Start a brief": "Start een brief",
    "Page not found | MEOWMATRIX": "Pagina niet gevonden | MEOWMATRIX",
    "The page you requested does not exist.": "De opgevraagde pagina bestaat niet.",
    "pages.privacy.title": "Privacybeleid",
    "pages.terms.title": "Algemene voorwaarden",
    "pages.cookies.title": "Cookiebeleid",
    "pages.how_we_work.title": "Zo werken we: stack, automatisering en helderheid",
    "Terms of service": "Algemene voorwaarden",
}

SV_EXTRA: dict[str, str] = {
    "English": "English",
    "Polski": "Polski",
    "Nederlands": "Nederlands",
    "Svenska": "Svenska",
    "Country site": "Landssida",
    "Switch country site": "Byt landssida",
    "Close": "Stäng",
    "Back": "Tillbaka",
    "Page not found": "Sidan hittades inte",
    "That URL is not part of meowmatrix.eu. Try the homepage or services catalogue.":
        "Den URL:en ingår inte i meowmatrix.eu. Prova startsidan eller tjänstekatalogen.",
    "Cookies": "Cookies",
    "Necessary cookies keep the site running. Analytics load only if you accept.":
        "Nödvändiga cookies håller webbplatsen igång. Analys laddas bara om du accepterar.",
    "Cookie consent": "Samtycke till cookies",
    "Explore": "Utforska",
    "Legal & network": "Juridik & nätverk",
    "Project brief": "Projektbrief",
    "Ukrainian product studio working with clients across Europe. Strategy, design and engineering in one orbit.":
        "Ukrainsk produktstudio som arbetar med kunder i hela Europa. Strategi, design och teknik i ett team.",
    "Currently viewing the :label site (:currency context).":
        "Du visar webbplatsen för :label (:currency-kontext).",
    "Crafted in Ukraine for Europe.": "Skapad i Ukraina för Europa.",
    "Name": "Namn",
    "Phone": "Telefon",
    "Your name": "Ditt namn",
    "Email": "E-post",
    "Message": "Meddelande",
    "(optional)": "(valfritt)",
    "What should we help with?": "Vad kan vi hjälpa till med?",
    "Send": "Skicka",
    "Preferred messenger": "Föredragen messenger",
    "How should we contact you": "Hur ska vi kontakta dig",
    "By sending, you agree to our privacy policy.":
        "Genom att skicka godkänner du vår integritetspolicy.",
    "By sending, you agree to our privacy policy. We contact you only via the phone and messenger you choose.":
        "Genom att skicka godkänner du vår integritetspolicy. Vi kontaktar dig bara via valt nummer och messenger.",
    "Get a quick callback": "Snabb återkoppling",
    "Leave your name and phone — we will reach you on Telegram, WhatsApp or Viber.":
        "Lämna namn och telefon — vi når dig via Telegram, WhatsApp eller Viber.",
    "Thanks — we will contact you on your chosen messenger.":
        "Tack — vi kontaktar dig via vald messenger.",
    "Thanks — we will reply shortly.": "Tack — vi svarar inom kort.",
    "Thanks — we've saved your brief and will follow up soon.":
        "Tack — vi har sparat din brief och följer upp snart.",
    "Saved. We will get back to you soon.": "Sparat. Vi återkommer snart.",
    "Something went wrong. Please try again.": "Något gick fel. Försök igen.",
    "Unable to send right now.": "Det gick inte att skicka just nu.",
    "This field is required.": "Det här fältet är obligatoriskt.",
    "Email is required.": "E-post krävs.",
    "Enter a valid email address.": "Ange en giltig e-postadress.",
    "Please confirm this before sending.": "Bekräfta detta innan du skickar.",
    "Please fix the highlighted fields before continuing.":
        "Åtgärda markerade fält innan du fortsätter.",
    "Project intake": "Projektintag",
    "Contact": "Kontakt",
    "Project": "Projekt",
    "Scope": "Omfattning",
    "Plan": "Plan",
    "About you": "Om dig",
    "Your project": "Ditt projekt",
    "Scope & design": "Omfattning & design",
    "Budget & timing": "Budget & tidplan",
    "Review & send": "Granska & skicka",
    "Next": "Nästa",
    "Submit brief": "Skicka brief",
    "Work email": "Jobbmejl",
    "I agree to the privacy policy": "Jag godkänner integritetspolicyn",
    "Optional marketing emails": "Valfria marknadsföringsutskick",
    "This is a fictional demo / concept case for illustration. Brand names are invented. Any metrics are scenario figures, not achieved client results.":
        "Detta är ett fiktivt demo-/konceptcase för illustration. Varumärken är påhittade. Siffror är scenariosiffror, inte uppnådda kundresultat.",
    "Real client projects plus clearly labelled demo / concept cases. Demo metrics are illustrative scenario figures only.":
        "Riktiga kundprojekt plus tydligt märkta demo-/konceptcase. Demosiffror är illustrativa scenariosiffror.",
    "Case studies": "Fallstudier",
    "Frequently asked questions": "Vanliga frågor",
    "Privacy Policy": "Integritetspolicy",
    "Terms of Service": "Användarvillkor",
    "Cookie Policy": "Cookiepolicy",
    "Last updated: December 2026": "Senast uppdaterad: december 2026",
    "Controller": "Personuppgiftsansvarig",
    "What we collect": "Vilka uppgifter vi samlar in",
    "Purposes and legal bases": "Ändamål och rättsliga grunder",
    "Recipients": "Mottagare",
    "International transfers": "Internationella överföringar",
    "Retention": "Lagringstid",
    "Your rights": "Dina rättigheter",
    "No professional advice warranty": "Ingen garanti för professionell rådgivning",
    "Acceptable use": "Tillåten användning",
    "Intellectual property": "Immateriella rättigheter",
    "Liability": "Ansvar",
    "Necessary cookies": "Nödvändiga cookies",
    "Optional analytics": "Valfri analys",
    "Managing preferences": "Hantera inställningar",
    "Trusted by teams building in Europe": "Förtroende från team som bygger i Europa",
    "What we build": "Det vi bygger",
    "All services": "Alla tjänster",
    "Selected work": "Utvalt arbete",
    "All cases": "Alla case",
    "Latest insights": "Senaste insikterna",
    "All articles": "Alla artiklar",
    "Meet the team": "Träffa teamet",
    "Common questions": "Vanliga frågor",
    "All FAQ": "Alla FAQ",
    "View": "Visa",
    "Discuss this service": "Diskutera den här tjänsten",
    "Start a brief": "Starta en brief",
    "Page not found | MEOWMATRIX": "Sidan hittades inte | MEOWMATRIX",
    "The page you requested does not exist.": "Sidan du begärde finns inte.",
    "pages.privacy.title": "Integritetspolicy",
    "pages.terms.title": "Användarvillkor",
    "pages.cookies.title": "Cookiepolicy",
    "pages.how_we_work.title": "Så jobbar vi: stack, automatisering och tydlighet",
}

MARKETS_EN = {
    "eu": {
        "home_eyebrow": "European web & product studio",
        "home_lede": "Strategy, design and development in one orbit. A Ukrainian team working with European product teams to ship websites, platforms and launch materials that convert and age well.",
        "home_title": "Web Development Agency in Europe | MEOWMATRIX",
        "home_description": "Ukrainian product studio working with European teams on e-commerce, web platforms, and growth-ready applications with Laravel, Vue, React, Next.js, and Nuxt.",
    },
    "pl": {
        "home_eyebrow": "Web studio for the Polish market",
        "home_lede": "We design and build stores and product sites for brands selling in Poland — with BLIK checkout, parcel lockers, and room to grow beside Allegro.",
        "home_title": "Web Development for Poland | MEOWMATRIX",
        "home_description": "E-commerce, portals and marketing sites for Poland: BLIK, parcel lockers, Allegro-aware storefronts, and clear English collaboration with a Ukrainian product studio.",
    },
    "nl": {
        "home_eyebrow": "Web studio for the Dutch market",
        "home_lede": "We build sites and stores for Dutch teams and foundations — iDEAL-ready checkout, clear multilingual pages, and accessibility treated as part of the craft.",
        "home_title": "Web Development for the Netherlands | MEOWMATRIX",
        "home_description": "E-commerce, donation platforms and product sites for Dutch and EU audiences — iDEAL and Wero-aware checkout, multilingual UX, Laravel delivery.",
    },
    "ie": {
        "home_eyebrow": "Web studio for Irish businesses",
        "home_lede": "We partner with Irish companies selling at home and into the UK and EU — practical checkout, clear delivery options, and storefronts your team can keep updating.",
        "home_title": "Web Development for Ireland | MEOWMATRIX",
        "home_description": "Custom websites and e-commerce for Irish teams selling in Ireland, the UK and the EU — English collaboration with a Ukrainian product studio.",
    },
    "se": {
        "home_eyebrow": "Web studio for the Swedish market",
        "home_lede": "We build commerce and B2B portals for companies selling in Sweden and across the Nordics — Swish and invoice checkout, sensible delivery choice, SEK-aware operations.",
        "home_title": "Web Development for Sweden | MEOWMATRIX",
        "home_description": "E-commerce and B2B portals for Swedish and Nordic markets — Swish, invoice payments, delivery options, Laravel delivery.",
    },
}

MARKETS_PL = {
    "eu": {
        "home_eyebrow": "Europejskie studio web i produktowe",
        "home_lede": "Strategia, design i development w jednym zespole. Ukraiński team współpracujący z europejskimi zespołami produktowymi — strony, platformy i materiały startowe, które konwertują i dobrze się starzeją.",
        "home_title": "Agencja web development w Europie | MEOWMATRIX",
        "home_description": "Ukraińskie studio produktowe dla europejskich zespołów: e-commerce, platformy web i aplikacje gotowe na wzrost — Laravel, Vue, React, Next.js i Nuxt.",
    },
    "pl": {
        "home_eyebrow": "Studio web dla rynku polskiego",
        "home_lede": "Projektujemy i budujemy sklepy oraz serwisy produktowe dla marek sprzedających w Polsce — checkout z BLIK, paczkomaty i przestrzeń na rozwój obok Allegro.",
        "home_title": "Web development dla Polski | MEOWMATRIX",
        "home_description": "E-commerce, portale i strony marketingowe dla Polski: BLIK, paczkomaty, sklepy świadome Allegro i przejrzysta współpraca z ukraińskim studiem produktowym.",
    },
    "nl": {
        "home_eyebrow": "Studio web dla rynku holenderskiego",
        "home_lede": "Budujemy strony i sklepy dla holenderskich zespołów i fundacji — checkout z iDEAL, czytelne wersje wielojęzyczne i dostępność jako standard jakości.",
        "home_title": "Web development dla Holandii | MEOWMATRIX",
        "home_description": "E-commerce, platformy darowizn i strony produktowe dla odbiorców z NL i UE — iDEAL, świadomość Wero, wielojęzyczne UX, dostawa w Laravelu.",
    },
    "ie": {
        "home_eyebrow": "Studio web dla firm z Irlandii",
        "home_lede": "Współpracujemy z irlandzkimi firmami sprzedającymi lokalnie oraz w UK i UE — praktyczny checkout, jasne opcje dostawy i sklepy, które Twój zespół może sam aktualizować.",
        "home_title": "Web development dla Irlandii | MEOWMATRIX",
        "home_description": "Strony i e-commerce dla irlandzkich zespołów sprzedających w Irlandii, UK i UE — współpraca po angielsku z ukraińskim studiem produktowym.",
    },
    "se": {
        "home_eyebrow": "Studio web dla rynku szwedzkiego",
        "home_lede": "Budujemy commerce i portale B2B dla firm sprzedających w Szwecji i w całych Nordach — Swish i faktura, sensowny wybór dostawy, operacje w SEK.",
        "home_title": "Web development dla Szwecji | MEOWMATRIX",
        "home_description": "E-commerce i portale B2B dla Szwecji i regionu nordyckiego — Swish, płatności fakturowe, opcje dostawy, realizacja w Laravelu.",
    },
}

MARKETS_NL = {
    "eu": {
        "home_eyebrow": "Europees web- & productstudio",
        "home_lede": "Strategie, design en development in één team. Een Oekraïens team dat met Europese productteams websites, platformen en launchmateriaal levert dat converteert en tijdloos blijft.",
        "home_title": "Webdevelopmentbureau in Europa | MEOWMATRIX",
        "home_description": "Oekraïense productstudio voor Europese teams: e-commerce, webplatformen en groeigerichte applicaties met Laravel, Vue, React, Next.js en Nuxt.",
    },
    "pl": {
        "home_eyebrow": "Webstudio voor de Poolse markt",
        "home_lede": "We ontwerpen en bouwen winkels en productsites voor merken die in Polen verkopen — met BLIK-checkout, pakketkluizen en ruimte naast Allegro.",
        "home_title": "Webdevelopment voor Polen | MEOWMATRIX",
        "home_description": "E-commerce, portalen en marketing sites voor Polen: BLIK, pakketkluizen, Allegro-bewuste storefronts en heldere samenwerking met een Oekraïense productstudio.",
    },
    "nl": {
        "home_eyebrow": "Webstudio voor de Nederlandse markt",
        "home_lede": "We bouwen sites en shops voor Nederlandse teams en stichtingen — iDEAL-ready checkout, duidelijke meertalige pagina's en toegankelijkheid als onderdeel van het vak.",
        "home_title": "Webdevelopment voor Nederland | MEOWMATRIX",
        "home_description": "E-commerce, donatieplatformen en productsites voor NL en EU — iDEAL en Wero-bewuste checkout, meertalige UX, Laravel-delivery.",
    },
    "ie": {
        "home_eyebrow": "Webstudio voor Ierse bedrijven",
        "home_lede": "We werken met Ierse bedrijven die thuis en in het VK en de EU verkopen — praktische checkout, heldere leveropties en storefronts die uw team kan bijhouden.",
        "home_title": "Webdevelopment voor Ierland | MEOWMATRIX",
        "home_description": "Maatwerkwebsites en e-commerce voor Ierse teams in Ierland, het VK en de EU — samenwerking in het Engels met een Oekraïense productstudio.",
    },
    "se": {
        "home_eyebrow": "Webstudio voor de Zweedse markt",
        "home_lede": "We bouwen commerce en B2B-portalen voor bedrijven in Zweden en de Nordics — Swish en factuur, slimme leverkeuze, SEK-bewuste operatie.",
        "home_title": "Webdevelopment voor Zweden | MEOWMATRIX",
        "home_description": "E-commerce en B2B-portalen voor Zweden en de Nordics — Swish, factuurbetalingen, leveropties, Laravel-delivery.",
    },
}

MARKETS_SV = {
    "eu": {
        "home_eyebrow": "Europeiskt webb- och produktstudio",
        "home_lede": "Strategi, design och utveckling i ett team. Ett ukrainskt team som samarbetar med europeiska produktteam för att leverera webbplatser, plattformar och launchmaterial som konverterar och åldras väl.",
        "home_title": "Webbutvecklingsbyrå i Europa | MEOWMATRIX",
        "home_description": "Ukrainsk produktstudio för europeiska team: e-handel, webbplattformar och tillväxtredo applikationer med Laravel, Vue, React, Next.js och Nuxt.",
    },
    "pl": {
        "home_eyebrow": "Webbstudio för den polska marknaden",
        "home_lede": "Vi designar och bygger butiker och produktsajter för varumärken som säljer i Polen — med BLIK-kassa, paketskåp och utrymme att växa bredvid Allegro.",
        "home_title": "Webbutveckling för Polen | MEOWMATRIX",
        "home_description": "E-handel, portaler och marknadsföringssajter för Polen: BLIK, paketskåp, Allegro-medvetna storefronts och tydligt samarbete med en ukrainsk produktstudio.",
    },
    "nl": {
        "home_eyebrow": "Webbstudio för den nederländska marknaden",
        "home_lede": "Vi bygger sajter och butiker för nederländska team och stiftelser — iDEAL-redo kassa, tydliga flerspråkiga sidor och tillgänglighet som en del av hantverket.",
        "home_title": "Webbutveckling för Nederländerna | MEOWMATRIX",
        "home_description": "E-handel, donationsplattformar och produktsajter för NL och EU — iDEAL och Wero-medveten kassa, flerspråkig UX, Laravel-leverans.",
    },
    "ie": {
        "home_eyebrow": "Webbstudio för irländska företag",
        "home_lede": "Vi samarbetar med irländska bolag som säljer hemma och till UK och EU — praktisk kassa, tydliga leveransval och storefronts som ert team kan underhålla.",
        "home_title": "Webbutveckling för Irland | MEOWMATRIX",
        "home_description": "Skräddarsydda webbplatser och e-handel för irländska team i Irland, UK och EU — samarbete på engelska med en ukrainsk produktstudio.",
    },
    "se": {
        "home_eyebrow": "Webbstudio för den svenska marknaden",
        "home_lede": "Vi bygger handel och B2B-portaler för företag i Sverige och Norden — Swish och faktura, smart leveransval, SEK-medveten drift.",
        "home_title": "Webbutveckling för Sverige | MEOWMATRIX",
        "home_description": "E-handel och B2B-portaler för Sverige och Norden — Swish, fakturabetalningar, leveransalternativ, Laravel-leverans.",
    },
}


def merge_locale(baseline: dict[str, str], extra: dict[str, str], en: dict[str, str]) -> dict[str, str]:
    out = dict(en)
    out.update(baseline)
    out.update(extra)
    # Ensure every EN key exists in target
    for k, v in en.items():
        if k not in out:
            out[k] = v
    return dict(sorted(out.items()))


def write_json(path: Path, data: dict) -> None:
    path.write_text(json.dumps(data, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")


def main() -> None:
    base_en = load_json(BASELINE / "en.json")
    base_pl = load_json(BASELINE / "pl.json")
    base_nl = load_json(BASELINE / "nl.json")
    base_sv = load_json(BASELINE / "sv.json")

    en = merge_locale(base_en, EN_EXTRA, {**base_en, **EN_EXTRA})
    pl = merge_locale(base_pl, PL_EXTRA, en)
    nl = merge_locale(base_nl, NL_EXTRA, en)
    sv = merge_locale(base_sv, SV_EXTRA, en)

    # pl/nl/sv: translate any remaining English-only values from baseline merge
    for loc, data, extra in [("pl", pl, PL_EXTRA), ("nl", nl, NL_EXTRA), ("sv", sv, SV_EXTRA)]:
        for k in en:
            if k not in data:
                data[k] = extra.get(k, en[k])
        write_json(LANG / f"{loc}.json", dict(sorted(data.items())))

    write_json(LANG / "en.json", en)

    (LANG / "en" / "markets.php").write_text(php_export(MARKETS_EN), encoding="utf-8")
    (LANG / "pl" / "markets.php").write_text(php_export(MARKETS_PL), encoding="utf-8")
    (LANG / "nl" / "markets.php").write_text(php_export(MARKETS_NL), encoding="utf-8")
    (LANG / "sv" / "markets.php").write_text(php_export(MARKETS_SV), encoding="utf-8")

    for loc in ("en", "pl", "nl", "sv"):
        n = len(json.loads((LANG / f"{loc}.json").read_text()))
        print(f"{loc}.json: {n} keys")


if __name__ == "__main__":
    main()