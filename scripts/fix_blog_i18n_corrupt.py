#!/usr/bin/env python3
"""Fix known corrupt rows in blog-posts PL/SV."""
from __future__ import annotations

import json
import re
from pathlib import Path

PATHS = [
    Path("/workspace/laravel/database/seeders/data/i18n"),
    Path("/workspace/wt-i18n-demos/laravel/database/seeders/data/i18n"),
]

CRM_47_PL = {
    "title": "Dlaczego własna strona internetowa jest niezbędna dla biznesu w czasach kryzysu",
    "excerpt": "W dzisiejszym środowisku wiele firm stoi przed niespotykanymi wyzwaniami na niestabilnych rynkach. Przedsiębiorcy często zastanawiają się, czy inwestowanie w infrastrukturę cyfrową ma sens, gdy sytuacja pozostaje niepewna.",
    "meta_title": "Dlaczego strona internetowa nadal ma znaczenie dla biznesu w kryzysie | MeowMatrix",
    "meta_description": "Dlaczego własna strona jest kluczowa w burzliwych czasach: niezależność od platform społecznościowych, przeniesienie operacji do sieci i utrzymanie zaufania klientów.",
    "content": """<p>W dzisiejszym środowisku wiele firm stoi przed niespotykanymi wyzwaniami, a rynki pozostają zmienne. Przedsiębiorcy często zastanawiają się, czy inwestowanie w infrastrukturę cyfrową ma sens, gdy sytuacja wydaje się niestabilna. Praktyka pokazuje, że własna platforma internetowa nie straciła na znaczeniu — stała się głównym narzędziem przetrwania, utrzymania bazy klientów i dostosowania się do nowej rzeczywistości gospodarczej. Jeśli planujesz wejść online lub przenieść działalność do sieci, decyzja o <a target="_blank" rel="noopener noreferrer" href="https://meowmatrix.eu/services/website-development/development-korporativnogo-saitu">zleceniu strony korporacyjnej</a> to strategicznie rozsądny krok w celu ochrony Twojej pozycji.</p><p>Media społecznościowe i komunikatory są wygodne do szybkiego kontaktu, ale w pełni zależą od algorytmów platform, blokad i nagłych zmian regulaminów. Własna strona pozostaje jedynym niezależnym aktywem, który w całości należy do firmy, jest chroniony przed ryzykami zewnętrznymi i buduje wizerunek przez całą dobę.</p><h2>Niezależność od mediów społecznościowych i algorytmów</h2><p>Wielu przedsiębiorców na początku ograniczało sprzedaż do Instagrama lub Facebooka. Doświadczenie ostatnich lat pokazało, jak ryzykowne jest to podejście. Konta mogą zostać zablokowane z powodu zgłoszeń konkurencji, zasięg spada, a zasady monetyzacji zmieniają się co miesiąc. Zalety własnej witryny nad platformami zewnętrznymi:</p><ol><li><p>Pełna niezależność od algorytmów rankingowych i ograniczeń nakładanych przez administratorów sieci społecznościowych.</p><ul><li><p>Ochrona przed nagłym zablokowaniem strony firmowej z powodu zgłoszeń lub zmian polityki.</p></li><li><p>Stabilny ruch organiczny z wyszukiwarek bez konieczności codziennego kupowania reklam.</p></li></ul></li><li><p>Pełna kontrola nad cyfrowymi zasobami firmy.</p><ul><li><p>Przechowywanie kompletnej bazy klientów, historii zamówień i kontaktów na własnych, zabezpieczonych serwerach.</p></li><li><p>Posiadanie unikalnej domeny, która buduje reputację marki przez dziesięciolecia.</p></li></ul></li><li><p>Bezpieczeństwo i ciągłość procesów biznesowych.</p><ul><li><p>Ochrona przed awariami technicznymi, przestojami serwerów osób trzecich lub odejściem platformy z rynku.</p></li><li><p>Swoboda konfiguracji wyglądu, funkcjonalności i zasad interakcji z użytkownikami.</p></li></ul></li></ol><p>Gdy procesy sprzedaży się stabilizują, profesjonalne <a target="_blank" rel="noopener noreferrer" href="https://meowmatrix.eu/services/ecommerce-development">tworzenie sklepu internetowego</a> pozwala przenieść cały przepływ handlowy na własną platformę, gdzie kupujący mogą składać zamówienia bezpiecznie o każdej porze, niezależnie od innych kanałów.</p><h2>Dostosowanie firmy do nowej rzeczywistości i przejście do sieci</h2><p>Warunki kryzysowe zmusiły tysiące firm do zmiany geografii, zamknięcia sklepów stacjonarnych lub skierowania działalności na nowe rynki — w tym eksport do Europy i innych regionów. Pośród trudności logistycznych i problemów z zasilaniem strona hostowana w chmurze staje się stabilnym mostem między sprzedawcą a kupującym.</p><table><thead><tr><th><p>Strategia biznesowa w kryzysie</p></th><th><p>Jak pomaga strona internetowa</p></th></tr></thead><tbody><tr><td><p>Przeniesienie firmy</p><p>do innego regionu</p></td><td><p>Szybka aktualizacja kontaktów i informowanie klientów o nowych lokalizacjach magazynów i godzinach otwarcia</p></td></tr><tr><td><p>Wejście na rynki</p><p>międzynarodowe (eksport)</p></td><td><p>Prezentacja produktów, przyjmowanie płatności w walutach obcych przez międzynarodowe bramki</p></td></tr><tr><td><p>Ograniczenie kosztów</p><p>najmu biura</p></td><td><p>Automatyzacja przyjmowania zamówień bez utrzymywania fizycznego punktu sprzedaży</p></td></tr></tbody></table><p>Jeśli firma musi szybko sprawdzić popyt, uruchomić inicjatywę charytatywną lub wprowadzić nowy produkt, <a target="_blank" rel="noopener noreferrer" href="https://meowmatrix.eu/services/custom-landing-pages">niestandardowa strona docelowa na jednej podstronie</a> może zostać uruchomiona w kilka dni i zacząć przyciągać pierwszych klientów z płatnego wyszukiwania.</p><p>Własna strona w trudnych czasach to nie tylko wizytówka — to cyfrowe schronienie, które pomaga utrzymać działanie operacji w niemal każych okolicznościach.</p><h2>Utrzymanie zaufania klientów i inwestowanie w przyszłość</h2><p>Gdy niepewność jest wysoka, konsumenci znacznie uważniej wybierają, komu powierzyć swoje pieniądze. Profesjonalna, nowoczesna i bezpieczna strona sygnalizuje, że firma jest aktywna, się rozwija i dotrzymuje zobowiązań wobec klientów.</p><p>Inwestycje w infrastrukturę cyfrową to dziś inwestycja w ożywienie gospodarcze. Każda działająca strona płaci podatki, tworzy miejsca pracy i wspiera szerszą stabilność. Firmy, które regularnie aktualizują zasoby internetowe i rozszerzają funkcjonalność, mają znacznie większe szanse na przywództwo, gdy warunki się normalizują. Jeśli Twoja firma potrzebuje głębokiej automatyzacji procesów wewnętrznych, scalenia oddziałów lub jednego ekosystemu dla partnerów, warto <a target="_blank" rel="noopener noreferrer" href="https://meowmatrix.eu/services/web-portal-development/korporativni-portali">zlecić portal korporacyjny</a>, który przenosi ochronę i efektywność zarządzania na wyższy poziom.</p>""",
}


def fix_sv_35(content: str) -> str:
    content = content.replace("⟦", "")
    content = re.sub(r"T\d+-", "", content)
    content = content.replace(".<p> Efterlevnad", ".<p>Efterlevnad")
    return content


def apply(rows: list[dict], lang: str) -> bool:
    changed = False
    for row in rows:
        if lang == "pl" and row["source_key"] == "crm-blog-47":
            row.update(CRM_47_PL)
            changed = True
        if lang == "pl" and row["source_key"] == "crm-blog-27":
            row["content"] = row["content"].replace(
                'href="https://meowmatrix.eu/services">API⟧ są',
                'href="https://meowmatrix.eu/services">usługi integracji API</a> są',
            )
            if "API⟧" in row["content"]:
                changed = True
        if lang == "sv" and row["source_key"] == "crm-blog-35":
            fixed = fix_sv_35(row["content"])
            if fixed != row["content"]:
                row["content"] = fixed
                changed = True
        if lang == "pl" and row["source_key"] == "crm-blog-10":
            phrase = "gdy pracujesz z profesjonalistami przy swojej stronie"
            tag = '<a target="_blank" rel="noopener noreferrer" href="https://meowmatrix.eu/">' + phrase + "</a>"
            if phrase in row["content"] and 'href="https://meowmatrix.eu/"' not in row["content"]:
                row["content"] = row["content"].replace(phrase, tag, 1)
                changed = True
    return changed


def main() -> None:
    for lang in ("pl", "sv"):
        for base in PATHS:
            path = base / f"blog-posts-{lang}.json"
            if not path.exists():
                continue
            rows = json.loads(path.read_text(encoding="utf-8"))
            if apply(rows, lang):
                path.write_text(json.dumps(rows, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")
                print("Updated", path)


if __name__ == "__main__":
    main()