# Structura proiectului

Proiect optimizat fără schimbarea logicii, funcționalităților sau designului.

## Fișiere principale

- `index.php` — pagina principală publică.
- `style.css` — toate stilurile site-ului, inclusiv media queries grupate la final.
- `submit_lead.php` — procesarea formularului de înscriere/contact.
- `page.php` — pagini simple precum privacy/terms.
- `database.sql` — structura bazei de date.

## Foldere

- `assets/` — imagini, video, PDF și fișiere statice.
- `assets/js/main.js` — interacțiunile JavaScript extrase din `index.php`.
- `includes/` — configurare, date și funcții PHP comune.
- `admin/` — panoul de administrare.

## Optimizări făcute

- arhiva a fost curățată de fișiere metadata generate de macOS;
- fișierele goale nefolosite au fost eliminate;
- JavaScript-ul inline din `index.php` a fost mutat în `assets/js/main.js`;
- au fost adăugate fix-uri sigure pentru overflow orizontal;
- parallax-ul este blocat pe mobil pentru a evita banda albă din dreapta;
- PHP-ul a fost verificat cu `php -l`.

## Ce nu a fost schimbat

- logica PHP;
- baza de date;
- textele și conținutul;
- designul vizual;
- funcționalitatea formularelor;
- panoul admin.
