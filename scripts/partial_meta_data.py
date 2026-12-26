# -*- coding: utf-8 -*-
MEOW = " | MEOWMATRIX"

def L(seg_pl, lead_pl, title_pl, seg_nl, lead_nl, title_nl, seg_sv, lead_sv, title_sv, key):
    return {
        key: {
            "pl": {"title": title_pl, "lead": lead_pl, "meta_title": title_pl + MEOW},
            "nl": {"title": title_nl, "lead": lead_nl, "meta_title": title_nl + MEOW},
            "sv": {"title": title_sv, "lead": lead_sv, "meta_title": title_sv + MEOW},
        }
    }


META = {}
META.update(
    {
        "crm-service-10": {
            "pl": {
                "title": "Strony korporacyjne",
                "lead": "Rozwój stron korporacyjnych dla europejskich organizacji, które potrzebują klarowności, szybkości i modelu treści utrzymywanego przez własny zespół — wokół wielosekcyjnej narracji firmowej.",
                "meta_title": "Strony korporacyjne" + MEOW,
            },
            "nl": {
                "title": "Corporate website-ontwikkeling",
                "lead": "Corporate websites voor Europese organisaties die helderheid, snelheid en een contentmodel nodig hebben dat hun team zelf onderhoudt — rond meerdelige bedrijfsverhalen.",
                "meta_title": "Corporate website-ontwikkeling" + MEOW,
            },
            "sv": {
                "title": "Utveckling av företagswebbplatser",
                "lead": "Företagswebbplatser för europeiska organisationer som behöver tydlighet, hastighet och en innehållsmodell teamet kan underhålla — kring flerdelade företagsberättelser.",
                "meta_title": "Utveckling av företagswebbplatser" + MEOW,
            },
        },
        "crm-service-17": {
            "pl": {
                "title": "Strony firmowe",
                "lead": "Strony firmowe dla europejskich organizacji, które potrzebują przejrzystości, wydajności i CMS, którym zarządza własny zespół — wokół jasnej historii firmy.",
                "meta_title": "Strony firmowe" + MEOW,
            },
            "nl": {
                "title": "Bedrijfswebsite-ontwikkeling",
                "lead": "Bedrijfswebsites voor Europese organisaties die helderheid, snelheid en een beheersbaar contentmodel nodig hebben — rond een duidelijk bedrijfsverhaal.",
                "meta_title": "Bedrijfswebsite-ontwikkeling" + MEOW,
            },
            "sv": {
                "title": "Utveckling av företagswebbplatser",
                "lead": "Företagswebbplatser för europeiska organisationer som behöver tydlighet, prestanda och ett innehållsmodell teamet kan driva — kring en tydlig företagsberättelse.",
                "meta_title": "Utveckling av företagswebbplatser" + MEOW,
            },
        },
        "crm-service-44": {
            "pl": {
                "title": "Strona korporacyjna",
                "lead": "Strona korporacyjna dla organizacji w Europie — klarowna obecność marki i nawigacja, która skaluje się wraz z publikacjami działów.",
                "meta_title": "Strona korporacyjna" + MEOW,
            },
            "nl": {
                "title": "Corporate website",
                "lead": "Corporate website voor Europese organisaties — merkgedreven aanwezigheid en navigatie die meeschalen wanneer afdelingen publiceren.",
                "meta_title": "Corporate website" + MEOW,
            },
            "sv": {
                "title": "Företagswebbplats",
                "lead": "Företagswebbplats för europeiska organisationer — varumärkesdriven närvaro och navigation som skalar när avdelningar publicerar.",
                "meta_title": "Företagswebbplats" + MEOW,
            },
        },
        "crm-service-45": {
            "pl": {
                "title": "Landing page",
                "lead": "Landing page dla organizacji w Europie — strona jednej oferty uzupełniająca główny serwis, z jasną strukturą i szybkim ładowaniem.",
                "meta_title": "Landing page" + MEOW,
            },
            "nl": {
                "title": "Landingspagina",
                "lead": "Landingspagina voor Europese organisaties — gerichte single-offer pagina’s naast uw hoofdsite, helder en snel.",
                "meta_title": "Landingspagina" + MEOW,
            },
            "sv": {
                "title": "Landningssida",
                "lead": "Landningssida för europeiska organisationer — fokuserade enstaka-erbjudande-sidor bredvid huvudwebbplatsen, tydliga och snabba.",
                "meta_title": "Landningssida" + MEOW,
            },
        },
        "crm-service-46": {
            "pl": {
                "title": "Sklepy internetowe",
                "lead": "Sklepy internetowe w szerszym programie strony — gdy e-commerce jest jednym z kanałów sprzedaży, nie jedynym produktem cyfrowym.",
                "meta_title": "Sklepy internetowe" + MEOW,
            },
            "nl": {
                "title": "E-commerce webshops",
                "lead": "Webshops binnen een breder websiteprogramma — wanneer commerce één kanaal is naast andere digitale touchpoints.",
                "meta_title": "E-commerce webshops" + MEOW,
            },
            "sv": {
                "title": "Webbshoppar",
                "lead": "Webbshoppar inom ett bredare webbplatsprogram — när e-handel är en kanal bland flera, inte hela den digitala produkten.",
                "meta_title": "Webbshoppar" + MEOW,
            },
        },
        "crm-service-47": {
            "pl": {
                "title": "Aplikacje webowe",
                "lead": "Aplikacje webowe — uwierzytelnione narzędzia i interfejsy produktowe wykraczające poza klasyczne strony informacyjne.",
                "meta_title": "Aplikacje webowe" + MEOW,
            },
            "nl": {
                "title": "Webapplicaties",
                "lead": "Webapplicaties — geauthenticeerde tools en product-UI’s die verder gaan dan brochurepagina’s.",
                "meta_title": "Webapplicaties" + MEOW,
            },
            "sv": {
                "title": "Webbapplikationer",
                "lead": "Webbapplikationer — autentiserade verktyg och produktgränssnitt bortom traditionella informationsidor.",
                "meta_title": "Webbapplikationer" + MEOW,
            },
        },
        "crm-service-48": {
            "pl": {
                "title": "Portale i usługi online",
                "lead": "Portale i usługi online — centra usług, panele i samoobsługa klienta w jednym spójnym środowisku.",
                "meta_title": "Portale i usługi online" + MEOW,
            },
            "nl": {
                "title": "Portalen en onlinediensten",
                "lead": "Portalen en onlinediensten — servicehubs, dashboards en klant-selfservice in één coherent platform.",
                "meta_title": "Portalen en onlinediensten" + MEOW,
            },
            "sv": {
                "title": "Portaler och onlinetjänster",
                "lead": "Portaler och onlinetjänster — servicehubbar, paneler och kundsjälvbetjäning i en sammanhängande upplevelse.",
                "meta_title": "Portaler och onlinetjänster" + MEOW,
            },
        },
        "crm-service-71": {
            "pl": {
                "title": "Programowanie Laravel",
                "lead": "Laravel dla europejskich zespołów produktowych i marketingowych — utrzymywalny kod, przewidywalna dostawa i interfejsy, które użytkownicy kończą.",
                "meta_title": "Programowanie Laravel" + MEOW,
            },
            "nl": {
                "title": "Laravel-ontwikkeling",
                "lead": "Laravel voor Europese product- en marketingteams — onderhoudbare code, duidelijke delivery en interfaces die gebruikers afmaken.",
                "meta_title": "Laravel-ontwikkeling" + MEOW,
            },
            "sv": {
                "title": "Laravel-utveckling",
                "lead": "Laravel för europeiska produkt- och marknadsteam — underhållbar kod, tydlig leverans och gränssnitt användare faktiskt fullföljer.",
                "meta_title": "Laravel-utveckling" + MEOW,
            },
        },
        "crm-service-72": {
            "pl": {
                "title": "Programowanie Node.js",
                "lead": "Node.js dla zespołów w Europie — API, funkcje czasu rzeczywistego i kod, który partnerzy wewnętrzni mogą rozwijać po wdrożeniu.",
                "meta_title": "Programowanie Node.js" + MEOW,
            },
            "nl": {
                "title": "Node.js-ontwikkeling",
                "lead": "Node.js voor Europese teams — API’s, real-time features en code die interne partners na livegang kunnen doorontwikkelen.",
                "meta_title": "Node.js-ontwikkeling" + MEOW,
            },
            "sv": {
                "title": "Node.js-utveckling",
                "lead": "Node.js för europeiska team — API:er, realtidsfunktioner och kod som interna partners kan bygga vidare på efter lansering.",
                "meta_title": "Node.js-utveckling" + MEOW,
            },
        },
        "crm-service-73": {
            "pl": {
                "title": "Programowanie Vue.js",
                "lead": "Vue.js dla produktów i kampanii w Europie — SPA, stan aplikacji i komponenty dopasowane do długiego cyklu życia serwisu.",
                "meta_title": "Programowanie Vue.js" + MEOW,
            },
            "nl": {
                "title": "Vue.js-ontwikkeling",
                "lead": "Vue.js voor Europese producten en campagnes — SPA’s, state management en componenten voor een lange levensduur.",
                "meta_title": "Vue.js-ontwikkeling" + MEOW,
            },
            "sv": {
                "title": "Vue.js-utveckling",
                "lead": "Vue.js för europeiska produkter och kampanjer — SPA, tillståndshantering och komponenter för lång livscykel.",
                "meta_title": "Vue.js-utveckling" + MEOW,
            },
        },
        "crm-service-74": {
            "pl": {
                "title": "Programowanie React",
                "lead": "React dla europejskich zespołów cyfrowych — architektura komponentów, hooki i UI gotowe pod design system.",
                "meta_title": "Programowanie React" + MEOW,
            },
            "nl": {
                "title": "React-ontwikkeling",
                "lead": "React voor Europese digitale teams — componentarchitectuur, hooks en UI die aansluit op uw design system.",
                "meta_title": "React-ontwikkeling" + MEOW,
            },
            "sv": {
                "title": "React-utveckling",
                "lead": "React för europeiska digitala team — komponentarkitektur, hooks och UI som passar ert design system.",
                "meta_title": "React-utveckling" + MEOW,
            },
        },
        "crm-service-75": {
            "pl": {
                "title": "Programowanie Next.js i Nuxt.js",
                "lead": "Next.js i Nuxt.js — SSR/SSG, routing i pobieranie danych pod SEO i wydajność na rynkach europejskich.",
                "meta_title": "Programowanie Next.js i Nuxt.js" + MEOW,
            },
            "nl": {
                "title": "Next.js- en Nuxt.js-ontwikkeling",
                "lead": "Next.js en Nuxt.js — SSR/SSG, routing en data fetching voor SEO en performance op Europese markten.",
                "meta_title": "Next.js- en Nuxt.js-ontwikkeling" + MEOW,
            },
            "sv": {
                "title": "Next.js- och Nuxt.js-utveckling",
                "lead": "Next.js och Nuxt.js — SSR/SSG, routing och datahämtning för SEO och prestanda på europeiska marknader.",
                "meta_title": "Next.js- och Nuxt.js-utveckling" + MEOW,
            },
        },
        "crm-service-76": {
            "pl": {
                "title": "Interfejsy z Tailwind CSS",
                "lead": "Tailwind CSS — utility-first UI, tokeny designu i responsywne layouty pod utrzymywalne produkty cyfrowe.",
                "meta_title": "Interfejsy z Tailwind CSS" + MEOW,
            },
            "nl": {
                "title": "Interfaces met Tailwind CSS",
                "lead": "Tailwind CSS — utility-first UI, design tokens en responsieve layouts voor onderhoudbare digitale producten.",
                "meta_title": "Interfaces met Tailwind CSS" + MEOW,
            },
            "sv": {
                "title": "Gränssnitt med Tailwind CSS",
                "lead": "Tailwind CSS — utility-first UI, designtokens och responsiva layouter för underhållbara digitala produkter.",
                "meta_title": "Gränssnitt med Tailwind CSS" + MEOW,
            },
        },
        "crm-service-77": {
            "pl": {
                "title": "Narzędzia LESS i SCSS",
                "lead": "LESS i SCSS — design system w arkuszach stylów, zmienne, mixiny i porządek w pipeline buildów.",
                "meta_title": "Narzędzia LESS i SCSS" + MEOW,
            },
            "nl": {
                "title": "LESS- en SCSS-tooling",
                "lead": "LESS en SCSS — design systems in stylesheets, variabelen, mixins en hygiëne in de build pipeline.",
                "meta_title": "LESS- en SCSS-tooling" + MEOW,
            },
            "sv": {
                "title": "LESS- och SCSS-verktyg",
                "lead": "LESS och SCSS — design system i stylesheets, variabler, mixins och ordning i build-pipelinen.",
                "meta_title": "LESS- och SCSS-verktyg" + MEOW,
            },
        },
        "crm-service-19": {
            "pl": {
                "title": "Strony WordPress",
                "lead": "WordPress z przemyślaną strukturą — szybka redakcja bez kruchości niekontrolowanych wtyczek.",
                "meta_title": "Strony WordPress" + MEOW,
            },
            "nl": {
                "title": "WordPress-website-ontwikkeling",
                "lead": "WordPress met structuur en terughoudendheid — snelle redactie zonder de fragiliteit van ongecontroleerde plugin-stapels.",
                "meta_title": "WordPress-website-ontwikkeling" + MEOW,
            },
            "sv": {
                "title": "WordPress-webbplatsutveckling",
                "lead": "WordPress med struktur och återhållsamhet — snabbt redaktionellt arbete utan skörhet från okontrollerade plugin-högar.",
                "meta_title": "WordPress-webbplatsutveckling" + MEOW,
            },
        },
    }
)

# Landing verticals (50–70)
_LANDING = [
    (
        "crm-service-50",
        "Landing page dla gabinetów stomatologicznych",
        "Strony docelowe dla gabinetów stomatologicznych zamieniające zainteresowanie w rezerwację wizyty — jasna oferta, szybkie ładowanie i dowody zaufania przed kontaktem.",
        "Landingspagina voor tandartspraktijken",
        "Landingspagina’s voor tandartspraktijken die interesse omzetten in afspraken — helder aanbod, snelle laadtijd en vertrouwen vóór het contact.",
        "Landningssida för tandvårdskliniker",
        "Landningssidor för tandvårdskliniker som gör intresse till bokade besök — tydligt erbjudande, snabb laddning och förtroende före kontakt.",
    ),
    (
        "crm-service-51",
        "Landing page dla warsztatów samochodowych",
        "Strony docelowe dla warsztatów zamieniające zainteresowanie w rezerwację usługi — przejrzysta oferta, szybkość i argumenty budujące zaufanie kierowców.",
        "Landingspagina voor autoservice",
        "Landingspagina’s voor autoservice die interesse omzetten in werkplaatsafspraken — helder aanbod, snelheid en vertrouwen voor bestuurders.",
        "Landningssida för bilverkstad",
        "Landningssidor för bilverkstäder som gör intresse till bokade tjänster — tydligt erbjudande, snabbhet och förtroende för förare.",
    ),
    (
        "crm-service-52",
        "Landing page dla usług hydraulicznych",
        "Strony docelowe dla hydraulików — jasna oferta interwencji, szybkie ładowanie i dowody jakości przed zgłoszeniem.",
        "Landingspagina voor loodgietersdiensten",
        "Landingspagina’s voor loodgieters die interesse omzetten in spoedoproepen — helder aanbod, snelheid en vertrouwen vóór contact.",
        "Landningssida för VVS-tjänster",
        "Landningssidor för VVS som gör intresse till akuta utryckningar — tydligt erbjudande, snabb laddning och förtroende före samtal.",
    ),
    (
        "crm-service-53",
        "Landing page dla firm sprzątających",
        "Strony docelowe dla firm sprzątających — konwersja na plany abonamentowe z czytelną ofertą i szybkim ładowaniem.",
        "Landingspagina voor schoonmaakbedrijven",
        "Landingspagina’s voor schoonmaakbedrijven die interesse omzetten in terugkerende contracten — helder aanbod en snelle pagina’s.",
        "Landningssida för städföretag",
        "Landningssidor för städföretag som gör intresse till återkommande abonnemang — tydligt erbjudande och snabba sidor.",
    ),
    (
        "crm-service-54",
        "Landing page dla klinik kosmetologii",
        "Strony docelowe dla klinik kosmetologii — menu zabiegów, szybkie ładowanie i elementy budujące zaufanie przed wizytą.",
        "Landingspagina voor cosmetologie",
        "Landingspagina’s voor cosmetologieklinieken die interesse omzetten in behandelmenu’s — helder aanbod en vertrouwen vóór de afspraak.",
        "Landningssida för skönhetskliniker",
        "Landningssidor för skönhetskliniker som gör intresse till behandlingsmenyer — tydligt erbjudande och förtroende före besök.",
    ),
    (
        "crm-service-55",
        "Landing page dla szpitali i klinik",
        "Strony docelowe dla szpitali i klinik — przejrzyste ścieżki do oddziałów i rejestracji bez marketingu zastępującego medycynę.",
        "Landingspagina voor ziekenhuizen",
        "Landingspagina’s voor ziekenhuizen en klinieken — duidelijke routes naar afdelingen en afspraken zonder medische claims.",
        "Landningssida för sjukhus och kliniker",
        "Landningssidor för sjukhus och kliniker — tydliga vägar till avdelningar och bokning utan påhittade medicinska löften.",
    ),
    (
        "crm-service-56",
        "Landing page dla klinik weterynaryjnych",
        "Strony docelowe dla weterynarzy — rezerwacja dla właścicieli zwierząt, szybkość i zaufanie przed wizytą.",
        "Landingspagina voor dierenklinieken",
        "Landingspagina’s voor dierenklinieken die interesse omzetten in afspraken voor huisdierbezitters — snel en betrouwbaar.",
        "Landningssida för veterinärkliniker",
        "Landningssidor för veterinärkliniker som gör intresse till bokning för djurägare — snabbt och förtroendeingivande.",
    ),
    (
        "crm-service-57",
        "Landing page dla firm budowlanych",
        "Strony docelowe dla firm budowlanych — galerie realizacji, wyceny i argumenty jakości przed pierwszym kontaktem.",
        "Landingspagina voor bouwbedrijven",
        "Landingspagina’s voor bouwbedrijven — projectgalerijen, offerteaanvragen en vertrouwen vóór het eerste gesprek.",
        "Landningssida för byggföretag",
        "Landningssidor för byggföretag — projektgallerier, offertförfrågningar och förtroende före första samtalet.",
    ),
    (
        "crm-service-58",
        "Landing page dla sklepów wędkarskich",
        "Strony docelowe dla sklepów z akcesoriami wędkarskimi — kolekcje sezonowe, poradniki i szybka ścieżka do zakupu.",
        "Landingspagina voor hengelsportwinkels",
        "Landingspagina’s voor hengelsportwinkels — seizoenscollecties, gear-gidsen en een snelle kooproute.",
        "Landningssida för fiskebutiker",
        "Landningssidor för fiskebutiker — säsongskollektioner, guider och snabb köpväg.",
    ),
    (
        "crm-service-59",
        "Landing page dla sklepów AGD",
        "Strony docelowe dla sprzedawców AGD — wyróżnione kategorie, obietnice dostawy i promocje bez chaosu w CTA.",
        "Landingspagina voor witgoedwinkels",
        "Landingspagina’s voor witgoedretailers — categorie-highlights, leverbeloftes en acties met een heldere CTA.",
        "Landningssida för vitvarubutiker",
        "Landningssidor för vitvaruhandlare — kategorihöjdpunkter, leveranslöften och kampanjer med tydlig CTA.",
    ),
    (
        "crm-service-60",
        "Landing page dla sklepów z artykułami domowymi",
        "Strony docelowe dla domowych marek — historie kolekcji, prezenty sezonowe i ścieżka do koszyka.",
        "Landingspagina voor woningwinkels",
        "Landingspagina’s voor woonwinkels — collectieverhalen, seizoenscadeaus en een duwtje richting checkout.",
        "Landningssida för heminredningsbutiker",
        "Landningssidor för heminredningsbutiker — kollektionsberättelser, säsongs gåvor och väg till kassan.",
    ),
    (
        "crm-service-61",
        "Landing page dla marek odzieżowych",
        "Strony docelowe dla odzieży — lookbooki, poradniki rozmiarów i kampanie kolekcji z mocnym CTA.",
        "Landingspagina voor kledingmerken",
        "Landingspagina’s voor kledingmerken — lookbooks, maatadvies en collectiecampagnes met sterke CTA’s.",
        "Landningssida för klädmärken",
        "Landningssidor för klädmärken — lookbooks, storleksguider och kollektionskampanjer med tydlig CTA.",
    ),
    (
        "crm-service-62",
        "Landing page dla sklepów z zabawkami",
        "Strony docelowe dla sklepów z zabawkami — filtry wieku, pomocnik prezentowy i komunikaty bezpieczeństwa.",
        "Landingspagina voor speelgoedwinkels",
        "Landingspagina’s voor speelgoedwinkels — leeftijdsfilters, cadeauzoekers en veiligheidsboodschappen.",
        "Landningssida för leksaksbutiker",
        "Landningssidor för leksaksbutiker — åldersfilter, presenthjälp och säkerhetsbudskap.",
    ),
    (
        "crm-service-63",
        "Landing page dla sklepów RTV",
        "Strony docelowe dla elektroniki — porównania specyfikacji, pakiety i szybka ścieżka zakupowa.",
        "Landingspagina voor elektronicawinkels",
        "Landingspagina’s voor elektronicaretailers — specs vergelijken, bundels en snelle kooppaden.",
        "Landningssida för elektronikbutiker",
        "Landningssidor för elektronikhandlare — specjämförelser, paket och snabba köpvägar.",
    ),
    (
        "crm-service-64",
        "Landing page dla sklepów z ubraniami dziecięcymi",
        "Strony docelowe dla odzieży dziecięcej — przewodniki rozmiarów, sezony i UX przyjazny rodzicom.",
        "Landingspagina voor kinderkledingwinkels",
        "Landingspagina’s voor kinderkleding — maatgidsen, seizoensdrops en ouder-vriendelijke UX.",
        "Landningssida för barnklädesbutiker",
        "Landningssidor för barnkläder — storleksguider, säsongssläpp och föräldravänlig UX.",
    ),
    (
        "crm-service-65",
        "Landing page dla sklepów z pościelą",
        "Strony docelowe dla pościeli i tekstyliów — historie materiałów, zestawy i porady pielęgnacji.",
        "Landingspagina voor beddengoedwinkels",
        "Landingspagina’s voor beddengoed — materiaalverhalen, set builders en verzorgingsgidsen.",
        "Landningssida för sängklädesbutiker",
        "Landningssidor för sängkläder — materialberättelser, set-byggare och skötselguider.",
    ),
    (
        "crm-service-66",
        "Landing page dla sklepów z napojami",
        "Strony docelowe dla napojów — opowieść o asortymencie, zestawy prezentowe i komunikacja dostaw lokalnych.",
        "Landingspagina voor drankwinkels",
        "Landingspagina’s voor drankretailers — assortimentsverhalen, geschenksets en lokale levering.",
        "Landningssida för dryckesbutiker",
        "Landningssidor för dryckeshandlare — sortimentsberättelser, presentpaket och lokal leverans.",
    ),
    (
        "crm-service-67",
        "Landing page dla sklepów zoologicznych",
        "Strony docelowe dla sklepów zoologicznych — ścieżki wg gatunku, subskrypcje i porady pielęgnacji.",
        "Landingspagina voor dierenwinkels",
        "Landingspagina’s voor dierenwinkels — journeys per diersoort, abonnementen en verzorgingscontent.",
        "Landningssida för djuraffärer",
        "Landningssidor för djuraffärer — resor per djurtyp, abonnemang och skötselråd.",
    ),
    (
        "crm-service-68",
        "Landing page dla sklepów meblowych",
        "Strony docelowe dla mebli — inspiracje pokojowe, lekkie konfiguratory i terminy dostaw.",
        "Landingspagina voor meubelwinkels",
        "Landingspagina’s voor meubelwinkels — kamerinspiratie, lichte configurators en levertijden.",
        "Landningssida för möbelbutiker",
        "Landningssidor för möbelbutiker — rumsinspiration, enkla konfiguratorer och leveranstider.",
    ),
    (
        "crm-service-69",
        "Landing page dla drogerii i pielęgnacji",
        "Strony docelowe dla pielęgnacji osobistej — rutyny, składniki i zestawy z naciskiem na zaufanie.",
        "Landingspagina voor personal care",
        "Landingspagina’s voor personal care — routine builders, ingrediëntverhalen en bundels met vertrouwen.",
        "Landningssida för personvårdsbutiker",
        "Landningssidor för personvård — rutinbyggare, ingrediensberättelser och paket med förtroende.",
    ),
    (
        "crm-service-70",
        "Landing page dla sklepów z zastawą stołową",
        "Strony docelowe dla zastawy i kuchni — kompletowanie zestawów, okazje prezentowe i przewodniki materiałów.",
        "Landingspagina voor servieswinkels",
        "Landingspagina’s voor servies & keuken — set samenstellen, cadeau-momenten en materiaalgidsen.",
        "Landningssida för dukningsbutiker",
        "Landningssidor för dukning och kök — sätta samman set, presenttillfällen och materialguider.",
    ),
]
for key, t_pl, l_pl, t_nl, l_nl, t_sv, l_sv in _LANDING:
    META[key] = {
        "pl": {"title": t_pl, "lead": l_pl, "meta_title": t_pl + MEOW},
        "nl": {"title": t_nl, "lead": l_nl, "meta_title": t_nl + MEOW},
        "sv": {"title": t_sv, "lead": l_sv, "meta_title": t_sv + MEOW},
    }

# E-commerce products & FAQ
_META_ECOM = {
    "crm-service-12": (
        "Sklep internetowy na Laravel",
        "Sklep internetowy na Laravel dopasowany do sposobu sprzedaży — katalog, checkout i operacje pod oczekiwania europejskich klientów.",
        "Laravel webshop",
        "Laravel webshop afgestemd op hoe u verkoopt — catalogus, checkout en operaties die passen bij Europese kopers.",
        "Webbshop i Laravel",
        "Webbshop i Laravel anpassad till hur ni säljer — katalog, kassa och drift för europeiska köpare.",
    ),
    "crm-service-13": (
        "Headless e-commerce",
        "Headless e-commerce — commerce oparte na API z front-endem wybranym pod cele UX i rynki europejskie.",
        "Headless e-commerce",
        "Headless e-commerce — API-first commerce met een front-end gekozen voor uw UX-doelen en Europese markten.",
        "Headless e-handel",
        "Headless e-handel — API-first commerce med front end utvald för era UX-mål och europeiska marknader.",
    ),
    "crm-service-14": (
        "Marketplace — rozwój platformy",
        "Rozwój marketplace — katalogi wielu sprzedawców, prowizje i narzędzia dla sellerów pod regulacje UE.",
        "Marketplace-ontwikkeling",
        "Marketplace-ontwikkeling — multi-vendor catalogi, commissies en seller tooling voor EU-markten.",
        "Marknadsplatsutveckling",
        "Marknadsplatsutveckling — flersäljar-kataloger, provisioner och säljverktyg för EU-marknader.",
    ),
    "crm-service-16": (
        "Sklep internetowy B2B",
        "Sklep B2B — ceny konta, wyceny i zakupy na poziomie firmy z checkoutem pod europejski B2B.",
        "B2B webshop",
        "B2B webshop — accountprijzen, offerteflows en zakop op bedrijfsniveau voor Europees B2B.",
        "B2B webbshop",
        "B2B webbshop — kontopriser, offertflöden och inköp på företagsnivå för europeiskt B2B.",
    ),
    "crm-service-35": (
        "Dlaczego Laravel zamiast gotowego CMS do sklepu?",
        "Gotowe CMS-y szybko startują, lecz niestandardowe ceny, B2B i marketplace często uderzają w limit wtyczek — Laravel daje elastyczny rdzeń aplikacji.",
        "Waarom Laravel boven kant-en-klaar CMS voor webshops?",
        "Kant-en-klare CMS-en starten snel, maar custom pricing, B2B en marketplace logica raken plugin-muren — Laravel biedt een onderhoudbare kern.",
        "Varför Laravel framför färdigt CMS för webbshop?",
        "Färdiga CMS startar snabbt men custom pricing, B2B och marketplace-logik når plugin-väggar — Laravel ger en underhållbar kärna.",
    ),
    "crm-service-36": (
        "Czy sklep na Laravel się skaluje?",
        "Tak — kolejki zamówień, cache katalogu, serwery horyzontalne i indeksy pod wzrost sezonowy bez przepisywania systemu.",
        "Kunt u een Laravel webshop schalen?",
        "Ja — queues, gecachte catalog reads, horizontale servers en indexen voor seizoenspieken zonder rewrite.",
        "Kan en Laravel webbshop skalas?",
        "Ja — köade orderflöden, cachad katalog, horisontell skalning och index för säsongstoppar utan omskrivning.",
    ),
    "crm-service-37": (
        "Czy sklep będzie zoptymalizowany pod SEO?",
        "SEO wbudowujemy w architekturę sklepu: URL-e, drzewa kategorii, dane strukturalne, wydajność i pola meta dla merchandiserów.",
        "Wordt de webshop SEO-geoptimaliseerd?",
        "SEO zit in de architectuur: schone URL’s, categoriebomen, structured data, performance en bewerkbare meta voor merchandisers.",
        "Blir webbshoppen SEO-optimerad?",
        "SEO ingår i arkitekturen: rena URL:er, kategoriträd, strukturerad data, prestanda och redigerbar meta för merchandisers.",
    ),
    "crm-service-38": (
        "Integracja płatności i dostaw?",
        "Tak — bramki kart, lokalne metody płatności i kurierzy lub paczkomaty na Waszych rynkach, spójnie z checkoutem i operacjami.",
        "Integratie van betaling en bezorging?",
        "Ja — card gateways, lokale betaalmethoden en carriers/lockers op uw markten, afgestemd op checkout en operatie.",
        "Integration av betalning och leverans?",
        "Ja — kortgateways, lokala betalmetoder och transportörer på era marknader, i linje med kassa och drift.",
    ),
    "crm-service-39": (
        "Aplikacja mobilna na bazie sklepu?",
        "Przy czystym API lub warstwie headless można zbudować aplikację korzystającą z katalogu, koszyka i kont — doradzamy, kiedy ma to sens.",
        "Mobiele app vanuit de webshop?",
        "Met een heldere API of headless laag kunnen apps catalogus, winkelwagen en account hergebruiken — we adviseren wanneer dat loont.",
        "Mobilapp från webbshoppen?",
        "Med tydligt API eller headless kan appar återanvända katalog, varukorg och konto — vi råder när det är värt det.",
    ),
    "crm-service-40": (
        "Sklep modowy na Laravel",
        "Sklep modowy — warianty, lookbooki i merchandising sezonowy na Laravel pod europejską sprzedaż detaliczną.",
        "Modewebshop op Laravel",
        "Modewebshop — varianten, lookbooks en seizoensmerchandising op Laravel voor Europese retail.",
        "Modebutik i Laravel",
        "Modebutik — varianter, lookbooks och säsongsmerchandising i Laravel för europeisk detaljhandel.",
    ),
    "crm-service-41": (
        "Sklep z elektroniką",
        "Sklep z elektroniką — specyfikacje, porównania i strony produktów wymagające mocnego wsparcia po zakupie.",
        "Elektronicawebshop",
        "Elektronicawebshop — specs, vergelijkingen en productpagina’s met zware support-behoefte na aankoop.",
        "Elektronikwebbshop",
        "Elektronikwebbshop — specifikationer, jämförelser och produktsidor med tydligt supportfokus.",
    ),
    "crm-service-42": (
        "Sklep specjalistyczny na Laravel",
        "Sklep niszowy — złożone atrybuty i prowadzony zakup dla katalogów specjalistycznych na Laravel.",
        "Speciaalzaak op Laravel",
        "Niche webshop — complexe attributen en begeleid kopen voor specialistische catalogi op Laravel.",
        "Specialbutik i Laravel",
        "Nischwebbshop — komplexa attribut och guidad köpning för specialistkataloger i Laravel.",
    ),
    "crm-service-43": (
        "Marketplace na Laravel",
        "Marketplace na Laravel — rdzeń dla sprzedawców i kupujących z checkoutem i operacjami pod UE.",
        "Marketplace op Laravel",
        "Marketplace op Laravel — kern voor verkopers en kopers met checkout en operaties voor de EU.",
        "Marknadsplats i Laravel",
        "Marknadsplats i Laravel — kärna för säljare och köpare med kassa och drift för EU.",
    ),
}
for key, vals in _META_ECOM.items():
    t_pl, l_pl, t_nl, l_nl, t_sv, l_sv = vals
    META[key] = {
        "pl": {"title": t_pl, "lead": l_pl, "meta_title": t_pl + MEOW},
        "nl": {"title": t_nl, "lead": l_nl, "meta_title": t_nl + MEOW},
        "sv": {"title": t_sv, "lead": l_sv, "meta_title": t_sv + MEOW},
    }

# Portal modules 20-29
_PORTAL_MOD = {
    "crm-service-20": (
        "System zarządzania użytkownikami",
        "Zarządzanie użytkownikami w portalu — właściwe osoby, właściwe narzędzia i treści bez labiryntu uprawnień.",
        "Gebruikersbeheersysteem",
        "Gebruikersbeheer voor portalen — de juiste mensen zien de juiste tools en content zonder doolhof.",
        "Användarhanteringssystem",
        "Användarhantering i portaler — rätt personer ser rätt verktyg och innehåll utan labyrint.",
    ),
    "crm-service-21": (
        "Role i kontrola dostępu",
        "Role i dostęp w portalach — macierze uprawnień i zmiany audytowalne dla operacji.",
        "Rollen en toegangsbeheer",
        "Rollen en toegang in portalen — permissiematrices en auditbare wijzigingen voor operations.",
        "Roller och åtkomstkontroll",
        "Roller och åtkomst i portaler — behörighetsmatriser och spårbara ändringar för drift.",
    ),
    "crm-service-22": (
        "System treści w portalu",
        "System treści — strony i media w portalu z workflow redakcyjnym i polami gotowymi pod wiele języków.",
        "Content systeem",
        "Content in portalen — gestructureerde pagina’s en media met redactionele workflows en meertalige velden.",
        "Innehållssystem",
        "Innehåll i portaler — strukturerade sidor och media med redaktionsflöden och flerspråkiga fält.",
    ),
    "crm-service-23": (
        "Moduły usługowe",
        "Moduły usług — rezerwacje, zgłoszenia lub katalogi jako spójna część portalu.",
        "Servicemodules",
        "Servicemodules — boekingen, tickets of catalogi als coherent onderdeel van het portaal.",
        "Tjänstemoduler",
        "Tjänstemoduler — bokningar, ärenden eller kataloger som sammanhängande del av portalen.",
    ),
    "crm-service-24": (
        "Integracje API",
        "Integracje API — ERP, CRM, płatności i wewnętrzne systemy z jasnymi kontraktami i retry.",
        "API-integraties",
        "API-integraties — ERP, CRM, betalingen en interne API’s met duidelijke contracten en retries.",
        "API-integrationer",
        "API-integrationer — ERP, CRM, betalningar och interna API:er med tydliga kontrakt och retries.",
    ),
    "crm-service-25": (
        "Portale informacyjne",
        "Portale informacyjne — przeszukiwalne bazy wiedzy i huby tematyczne dla użytkowników.",
        "Informatieportalen",
        "Informatieportalen — doorzoekbare kennisbanken en topic hubs voor gebruikers.",
        "Informationsportaler",
        "Informationsportaler — sökbara kunskapsbaser och ämnesnav för användare.",
    ),
    "crm-service-26": (
        "Portale korporacyjne",
        "Portale korporacyjne — wewnętrzne wiadomości, dokumenty i samoobsługa pracownicza.",
        "Corporate portalen",
        "Corporate portalen — intern nieuws, documenten en employee self-service.",
        "Företagsportaler",
        "Företagsportaler — interna nyheter, dokument och medarbetarsjälvbetjäning.",
    ),
    "crm-service-27": (
        "Portale B2B",
        "Portale B2B — ceny kont, historia zamówień i onboarding partnerów.",
        "B2B-portalen",
        "B2B-portalen — accountprijzen, orderhistorie en partner onboarding.",
        "B2B-portaler",
        "B2B-portaler — kontopriser, orderhistorik och partner-onboarding.",
    ),
    "crm-service-28": (
        "Portale edukacyjne",
        "Portale edukacyjne — kursy, zasoby i narzędzia dla instruktorów oraz postępów uczniów.",
        "Onderwijsportalen",
        "Onderwijsportalen — cursussen, bronnen en tools voor instructeurs en voortgang.",
        "Utbildningsportaler",
        "Utbildningsportaler — kurser, resurser och verktyg för lärare och lärandeframsteg.",
    ),
    "crm-service-29": (
        "Portale serwisowe",
        "Portale serwisowe — przyjmowanie zgłoszeń, statusy i powiadomienia dla klientów.",
        "Serviceportalen",
        "Serviceportalen — intake, status en klantnotificaties.",
        "Serviceportaler",
        "Serviceportaler — ärendeinlämning, status och kundnotiser.",
    ),
}
for key, vals in _PORTAL_MOD.items():
    t_pl, l_pl, t_nl, l_nl, t_sv, l_sv = vals
    META[key] = {
        "pl": {"title": t_pl, "lead": l_pl, "meta_title": t_pl + MEOW},
        "nl": {"title": t_nl, "lead": l_nl, "meta_title": t_nl + MEOW},
        "sv": {"title": t_sv, "lead": l_sv, "meta_title": t_sv + MEOW},
    }

_PORTAL_FAQ = {
    "crm-service-30": (
        "Jak długo trwa rozwój portalu?",
        "Czas zależy od modułów i integracji — MVP z auth i kluczowym workflow często startuje fazowo; większe portale rosną po pierwszym wdrożeniu.",
        "Hoe lang duurt webportaalontwikkeling?",
        "Doorlooptijd hangt af van modules en integraties — een MVP met auth en kernworkflow gaat vaak gefaseerd live.",
        "Hur lång tid tar portaalutveckling?",
        "Tiden beror på moduler och integrationer — MVP med auth och kärnflöde går ofta live i faser.",
    ),
    "crm-service-31": (
        "Czy portal da się skalować?",
        "Tak — role, moduły i dostęp do danych projektujemy pod wzrost; kolejki, cache i modularność ułatwiają dokładanie działów.",
        "Kunt u een webportaal schalen?",
        "Ja — rollen, modules en data-access voor groei; queues, cache en modulariteit voor nieuwe afdelingen.",
        "Kan en webbportal skalas?",
        "Ja — roller, moduler och dataåtkomst för tillväxt; köer, cache och modularitet för nya avdelningar.",
    ),
    "crm-service-32": (
        "Integracja portalu z innymi systemami?",
        "Tak — CRM, ERP, identity, płatności i wewnętrzne API z jasnym właścicielem danych i obsługą błędów.",
        "Kunt u het portaal integreren met andere systemen?",
        "Ja — CRM, ERP, identity, betalingen en interne API’s met duidelijk data ownership en foutafhandeling.",
        "Kan portalen integreras med andra system?",
        "Ja — CRM, ERP, identitet, betalningar och interna API:er med tydligt dataägarskap och felhantering.",
    ),
    "crm-service-33": (
        "Aplikacja mobilna do portalu?",
        "Gdy pola lub klienci potrzebują push lub offline, rozszerzamy portal przez API — wiele projektów zaczyna od responsywnego web.",
        "Mobiele app voor het portaal?",
        "Als teams push of offline nodig hebben, breiden we het portaal via API uit — veel starten met responsive web.",
        "Mobilapp till portalen?",
        "När fält eller kunder behöver push eller offline utökar vi portalen via API — många börjar med responsiv webb.",
    ),
    "crm-service-34": (
        "Wdrożenie portalu etapami?",
        "Fazowy start to nasz standard: auth i treść bazowa, potem moduły usług i integracje — każda faza daje mierzalną wartość.",
        "Portaal gefaseerd lanceren?",
        "Gefaseerde livegang is standaard: auth en kerncontent eerst, daarna modules en integraties — elke fase levert meetbare waarde.",
        "Fasad portal-lansering?",
        "Fasad lansering är standard: auth och kärninnehåll först, sedan moduler och integrationer — varje fas ger mätbart värde.",
    ),
}
for key, vals in _PORTAL_FAQ.items():
    t_pl, l_pl, t_nl, l_nl, t_sv, l_sv = vals
    META[key] = {
        "pl": {"title": t_pl, "lead": l_pl, "meta_title": t_pl + MEOW},
        "nl": {"title": t_nl, "lead": l_nl, "meta_title": t_nl + MEOW},
        "sv": {"title": t_sv, "lead": l_sv, "meta_title": t_sv + MEOW},
    }