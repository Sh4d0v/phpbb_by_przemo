<div align="center">
  <img src="docs/images/logo.png" alt="Logo phpBB by Przemo" width="420">
  <h1>phpBB modified by Przemo</h1>
</div>

Polska modyfikacja forum **phpBB 2**, znana jako *phpBB by Przemo*. Projekt rozszerzał phpBB 2 o rozbudowany zestaw funkcji administracyjnych i użytkowych. Ta kopia repozytorium zawiera wersję **1.13.1**.

Projekt 1.13.1 wspiera **Plague Studio** ([plagues.pl](https://plagues.pl)).

## Pobieranie 1.13.1

- [Pobierz najnowsze wydanie](https://github.com/Sh4d0v/phpbb_by_przemo/releases/latest) — archiwum źródeł i lista zmian.
- [Pobierz gałąź 1.13.1 jako ZIP](https://github.com/Sh4d0v/phpbb_by_przemo/archive/refs/heads/1.13.1.zip).
- [Przeglądaj pliki gałęzi 1.13.1](https://github.com/Sh4d0v/phpbb_by_przemo/tree/1.13.1).

> Demo projektu działa na PHP 8.5; właściciel potwierdza, że wszystkie funkcje działają bez błędów. Przed wdrożeniem przeczytaj [audyt bezpieczeństwa](SECURITY_AND_COMPATIBILITY_AUDIT.md) i sprawdź zgodność konkretnej konfiguracji bazy danych.

## Co zawiera

- klasyczny silnik phpBB 2 z modyfikacjami Przema;
- rozbudowany Panel Administracyjny i funkcje, które można konfigurować;
- instalator w `install.php`;
- narzędzia aktualizacji bazy w `scripts/`;
- dodatkową dokumentację i materiały projektu w [`docs/`](docs/).

## Wymagania 1.13.1

- **PHP 8.5.x** oraz włączone rozszerzenie **`mysqli`** — instalator 1.13.1 sprawdza i używa MySQLi.
- **Serwer MySQL lub kompatybilny MariaDB** dostępny przez MySQLi. Konto bazy musi mieć uprawnienia do tworzenia i modyfikowania tabel. Instalator nie deklaruje minimalnego numeru wersji serwera bazy.

## Demo

Widok strony głównej forum w jasnym motywie.

![Strona główna phpBB by Przemo w jasnym motywie](docs/images/forum-demo-light.png)

Lista tematów forum w ciemnym motywie.

![Lista tematów phpBB by Przemo w ciemnym motywie](docs/images/forum-demo-dark.png)

Statystyki forum w ciemnym motywie.

![Statystyki phpBB by Przemo w ciemnym motywie](docs/images/statistics-demo-dark.png)

Kontrola Systemu dla wersji 1.13.1: PHP 8.5.13, MySQL 8.4.11-11 i baza SQL 1.13.1. CheckFiles weryfikuje pliki aplikacji, języków, szablonów i wymaganych zasobów; pomija dokumentację, obrazy demonstracyjne oraz generowany cache.

![CheckFiles phpBB by Przemo 1.13.1](docs/images/checkfiles-demo-php85.png)

Ustawienia SSL w Panelu Administracyjnym w ciemnym motywie.

![Ustawienia SSL w Panelu Administracyjnym phpBB by Przemo](docs/images/admin-demo-dark.png)

### Widoki mobilne

Poniższe zrzuty pokazują forum 1.13.1 na telefonie: listę użytkowników, wyszukiwarkę, stronę główną w jasnym motywie oraz formularz logowania w ciemnym motywie.

| Lista użytkowników | Wyszukiwarka |
| --- | --- |
| <img src="docs/images/mobile-members-light.png" alt="Lista użytkowników na telefonie w jasnym motywie" width="260"> | <img src="docs/images/mobile-search-light.png" alt="Wyszukiwarka na telefonie w jasnym motywie" width="260"> |

| Strona główna forum | Formularz logowania |
| --- | --- |
| <img src="docs/images/mobile-forum-light.png" alt="Strona główna forum na telefonie w jasnym motywie" width="260"> | <img src="docs/images/mobile-login-dark.png" alt="Formularz logowania na telefonie w ciemnym motywie" width="260"> |

## Instalacja

1. Przygotuj serwer WWW z PHP 8.5.x i rozszerzeniem `mysqli`, a także dostępną bazą MySQL lub kompatybilną MariaDB.
2. Utwórz bazę danych i konto z uprawnieniami do tworzenia oraz modyfikowania tabel.
3. Wgraj pliki forum do katalogu docelowego.
4. Otwórz `https://twoja-domena.example/forum/install.php` (dostosuj adres i ścieżkę) i wypełnij formularz. Podaj host, nazwę bazy, użytkownika, hasło, prefiks tabel oraz dane administratora.
5. Jeśli instalator nie może zapisać `config.php`, pobierz wygenerowany plik i umieść go ręcznie w katalogu głównym forum.
6. Po zakończeniu instalacji usuń lub zablokuj dostęp do instalatora i sprawdź uprawnienia plików oraz katalogów.

Szczegółową procedurę opisuje [Wiki: Instalacja](https://github.com/Sh4d0v/phpbb_by_przemo/wiki/Instalacja).

## Najważniejsze zmiany 1.13.1

- Dodano responsywny styl subSilver oparty na Bootstrapie, jasny i ciemny motyw oraz poprawki mobilnych widoków forum, profili, formularzy, wiadomości prywatnych i list zgłoszeń. Wybór motywu jest zapamiętywany między stronami.
- Przebudowano logowanie, rejestrację i kontakt z administracją; dodano zadanie rachunkowe CAPTCHA do rejestracji i formularza kontaktowego.
- Dodano nowe BBCode, wzmianki użytkowników `@`, ostrzeżenia o przejściu na zewnętrzny URL, formularz kontaktowy wysyłający prywatną wiadomość do administracji oraz mapę XML dla wyszukiwarek.
- Rozszerzono masową korespondencję o filtr ostatniego logowania i rezygnację z subskrypcji. Wypisani użytkownicy są pomijani, a lista rezygnacji jest dostępna w Panelu Administracyjnym.
- Ulepszono wyszukiwarkę, statystyki, profile, listy użytkowników i grup, widok tematów oraz obsługę emoji; ograniczono długość nazw użytkowników do 25 znaków.
- Dodano ustawienia cookies, SSL i favicony w Panelu Administracyjnym, pulpit z kafelkami, przyciski z opisami, oraz nowe ikony SVG. CheckFiles sprawdza 1007 plików aplikacji i pomija dokumentację, grafiki demonstracyjne oraz cache.
- Poprawiono kompatybilność z PHP 8.5, działanie panelu administracyjnego, instalatora i aktualizatora oraz obsługę polskich i angielskich tłumaczeń.

Pełną listę zawiera [Patch 1.13.1 w Wiki](https://github.com/Sh4d0v/phpbb_by_przemo/wiki/Patch-1.13.1). Zobacz także [raport audytu](SECURITY_AND_COMPATIBILITY_AUDIT.md), który opisuje pozostałe ryzyka.

## Aktualizacja i migracja

Przed każdą operacją wykonaj kopię plików i bazy danych. Aktualizator `scripts/update.php` przygotowuje bazę Przema 1.12.9 do wydania 1.13.1; następnie wgraj pliki 1.13.1 i zachowaj istniejący `config.php`. Szczegóły oraz ważne uwagi o zachowaniu danych są w [Wiki: Aktualizacja i migracja](https://github.com/Sh4d0v/phpbb_by_przemo/wiki/Aktualizacja-i-migracja).

## Dokumentacja

- [Wiki projektu](https://github.com/Sh4d0v/phpbb_by_przemo/wiki)
- [Audyt bezpieczeństwa i zgodności](SECURITY_AND_COMPATIBILITY_AUDIT.md)
- [Autorzy](docs/AUTHORS)
- [Licencja GNU GPL v2](docs/COPYING)

## Licencja i autorstwo

Plik [`docs/COPYING`](docs/COPYING) zawiera GNU General Public License w wersji 2. [`docs/AUTHORS`](docs/AUTHORS) wskazuje autorstwo modyfikacji Przema i odsyła do oryginalnej listy autorów phpBB. Zachowaj istniejące informacje o prawach autorskich i licencji przy dalszym rozpowszechnianiu.

To repozytorium jest archiwum kodu; nie należy z niego wyciągać wniosków o bieżącym wsparciu, poprawkach bezpieczeństwa ani oficjalnym statusie projektu.

