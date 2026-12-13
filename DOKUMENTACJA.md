# AutoSklep: dokumentacja projektu na zaliczenie półrocza

**Klasa:** II technikum  
**Autor:** ................................................  
**Przedmiot:** .............................................  
**Data:** ..................................................

## 1. Temat i cel projektu

AutoSklep to prosta aplikacja internetowa do prowadzenia listy samochodów. Użytkownik może utworzyć konto, zalogować się, a potem dodawać samochody, przeglądać listę, wyszukiwać modele, poprawiać dane i usuwać wybrane pozycje. Po wylogowaniu nie można korzystać z panelu bez ponownego zalogowania.

## 2. Dlaczego wybrałem ten temat?

Przykładowy komis samochodowy musi wiedzieć, jakie pojazdy ma w ofercie. Zamiast zapisywać informacje na kartkach, może przechowywać je w jednej bazie danych. Aplikacja pomaga zachować porządek.

## 3. Wykorzystane narzędzia

- **HTML:** tworzy pola, przyciski i tabelę na stronie.
- **CSS:** odpowiada za kolory, odstępy i wygląd na telefonie.
- **JavaScript:** obsługuje formularz, wyszukiwanie i odświeżanie listy bez przeładowania strony.
- **PHP:** odbiera dane, sprawdza logowanie i komunikuje się z bazą.
- **MySQL:** przechowuje użytkowników, marki i samochody.
- **XAMPP:** uruchamia lokalny serwer Apache i bazę MySQL.
- **phpMyAdmin:** pozwala wczytać plik SQL i zobaczyć tabele.

## 4. Jak działa aplikacja?

1. Użytkownik otwiera stronę logowania.
2. Jeżeli nie ma konta, przechodzi do rejestracji i podaje login oraz hasło.
3. Przy logowaniu program sprawdza, czy dane są poprawne.
4. Po poprawnym logowaniu otwiera się panel AutoSklep.
5. W panelu można dodać, zmienić, wyszukać lub usunąć samochód.
6. Po kliknięciu „Wyloguj” użytkownik wraca do ekranu logowania.

**Przykład:** Jan zakłada konto `jan123`, loguje się i dodaje Toyotę Corollę. Samochód pojawia się na liście. Jan zmienia cenę, a później może wyszukać auto po nazwie „Toyota”.

## 5. Logowanie a uwierzytelnianie

**Logowanie** oznacza wpisanie loginu i hasła. **Uwierzytelnianie** oznacza sprawdzenie, czy podane dane należą do istniejącego konta. To jak pokazanie legitymacji przy wejściu do szkoły: samo podanie nazwiska nie wystarczy, trzeba jeszcze potwierdzić tożsamość.

Hasło nie jest zapisywane w bazie jako zwykły tekst. PHP zapisuje jego bezpiecznie przekształconą postać (`password_hash`), a przy logowaniu sprawdza je przez `password_verify`. Po zalogowaniu sesja PHP zapamiętuje użytkownika. Plik `auth.php` nie pozwala wejść do panelu osobie niezalogowanej. Także plik API sprawdza sesję, aby nie można było ominąć logowania przez bezpośrednie żądanie.

## 6. Baza danych

Baza nazywa się `autosklep` i zawiera trzy tabele:

**`marki`**: `id` (numer marki), `nazwa` (np. Toyota).

**`samochody`**: `id` (numer samochodu), `marka_id` (numer marki), `model`, `rok`, `cena`, `przebieg`, `paliwo`, `opis`.

**`uzytkownicy`**: `id` (numer użytkownika), `login`, `haslo` (zapisany skrót hasła).

Każdy samochód ma przypisaną markę. W tym celu pole `marka_id` wskazuje rekord z tabeli `marki`. W projekcie **nie użyto typów `ENUM` ani `TIMESTAMP`**. Paliwo zapisano jako zwykły tekst `VARCHAR(30)`.

## 7. Opis najważniejszych plików

| Plik | Zadanie |
|---|---|
| `index.php` | Główny panel z formularzem i tabelą samochodów. |
| `login.php` | Ekran logowania i sprawdzanie hasła. |
| `register.php` | Zakładanie konta. |
| `logout.php` | Wylogowanie. |
| `auth.php` | Kontrola, czy użytkownik jest zalogowany. |
| `config.php` | Połączenie z bazą danych. |
| `api/samochody.php` | Pobieranie i zapisywanie danych samochodów. |
| `assets/app.js` | Obsługa przycisków i wyszukiwania. |
| `assets/style.css` | Wygląd strony. |
| `sql/schema.sql` | Utworzenie tabel i przykładowych danych. |

## 8. Instrukcja uruchomienia w XAMPP

1. Rozpakuj projekt do folderu `C:\xampp\htdocs\autosklep` (tak, aby w nim znajdował się plik `index.php`).
2. Włącz **Apache** i **MySQL** w programie XAMPP.
3. W przeglądarce otwórz `http://localhost/phpmyadmin`.
4. Wybierz zakładkę **SQL** i wklej zawartość `sql/schema.sql`, a następnie uruchom zapytania. Możesz też użyć opcji importowania pliku.
5. Jeśli Twoja baza ma inne hasło niż domyślne ustawienia XAMPP, popraw `config.php`.
6. Otwórz `http://localhost/autosklep/register.php`.
7. Utwórz konto (login co najmniej 3 znaki, hasło co najmniej 8 znaków).
8. Zaloguj się na `http://localhost/autosklep/login.php`.
9. Sprawdź dodawanie, edycję, wyszukiwanie i usuwanie samochodów.
10. Kliknij „Wyloguj” i sprawdź, czy wejście na `index.php` przenosi do logowania.

**Uwaga:** jeżeli wcześniej utworzono bazę `autosklep`, najpierw zrób jej kopię. Plik `schema.sql` służy do nowej instalacji i nie jest migracją istniejącej bazy.

## 9. Instrukcja obsługi

**Rejestracja:** kliknij „Utwórz konto”, wpisz login i hasło, następnie zatwierdź.  
**Logowanie:** wpisz dane utworzonego konta i kliknij „Zaloguj”.  
**Dodawanie:** wybierz markę, wpisz model, rok, cenę, przebieg, paliwo i ewentualny opis. Kliknij „Dodaj samochód”.  
**Edycja:** kliknij „Edytuj” przy wybranym samochodzie, zmień dane i zapisz.  
**Wyszukiwanie:** wpisz fragment marki lub modelu w wyszukiwarce.  
**Usuwanie:** kliknij „Usuń” i potwierdź decyzję.  
**Wylogowanie:** kliknij „Wyloguj” w górnej części strony.

## 10. Przykładowe testy do samodzielnego wykonania

W kolumnie „Wynik” wpisz **OK** dopiero po rzeczywistym sprawdzeniu działania aplikacji.

| Test | Oczekiwany rezultat | Wynik |
|---|---|---|
| Rejestracja nowego konta | Powstaje konto i można przejść do logowania. | ........ |
| Logowanie poprawnym hasłem | Otwiera się panel samochodów. | ........ |
| Logowanie błędnym hasłem | Pojawia się komunikat o błędzie. | ........ |
| Wejście do panelu bez logowania | Przekierowanie do logowania. | ........ |
| Dodanie samochodu | Nowy samochód pojawia się w tabeli. | ........ |
| Edycja ceny | Nowa cena pozostaje po odświeżeniu. | ........ |
| Wyszukiwanie modelu | Wyświetlają się pasujące samochody. | ........ |
| Usunięcie samochodu | Wybrany rekord znika z listy. | ........ |
| Wylogowanie | Panel przestaje być dostępny bez logowania. | ........ |

## 11. Co sprawiło trudność?

*Do uzupełnienia przez autora własnymi słowami.* Przykłady zagadnień: połączenie PHP z bazą, sprawdzanie hasła, wyświetlanie komunikatów błędów, aktualizowanie tabeli po zapisaniu danych.

## 12. Wnioski

Projekt pokazuje, jak połączyć stronę internetową z bazą danych i jak udostępnić panel tylko zalogowanym użytkownikom. Dzięki niemu można przećwiczyć formularze, podstawowe operacje na rekordach oraz działanie logowania.

## 13. Ograniczenia projektu

Projekt przygotowano do nauki i uruchamiania lokalnie w XAMPP. Nie jest gotowym systemem internetowym do publicznego udostępniania. Nie ma odzyskiwania hasła, ograniczenia liczby prób logowania ani panelu administratora. Każda zarejestrowana osoba ma dostęp do tej samej listy samochodów. Do prawdziwego komisu należałoby dodatkowo zadbać o zabezpieczenie rejestracji i konfigurację serwera.

## 14. Miejsce na zrzuty ekranu

Do dokumentacji warto dodać własne zrzuty: (1) ekran rejestracji, (2) ekran logowania, (3) lista samochodów, (4) formularz edycji, (5) widok tabel w phpMyAdmin. Zrzuty wykonaj po uruchomieniu projektu, aby przedstawiały faktyczny wynik pracy.
