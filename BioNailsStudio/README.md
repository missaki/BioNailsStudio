# BioNails PHP + MySQL pentru XAMPP

Această versiune păstrează structura vizuală și compoziția proiectului inițial React, dar este refăcută pentru cerința obligatorie: HTML/CSS/Bootstrap + PHP + MySQL + XAMPP.

## Instalare

1. Copiază folderul `BioNails-PHP-XAMPP-preserve` în:
   `C:\xampp\htdocs\`

2. Pornește în XAMPP:
   - Apache
   - MySQL

3. Intră în phpMyAdmin:
   `http://localhost/phpmyadmin`

4. Importă fișierul:
   `database.sql`

5. Deschide site-ul:
   `http://localhost/BioNails-PHP-XAMPP-preserve/`

## Admin

Adresă:
`http://localhost/BioNails-PHP-XAMPP-preserve/admin/login.php`

Date login:
- Email: `admin@bionails.local`
- Parolă: `admin123`

## Funcționalități

- Site de prezentare Bio Nails Studio
- Design responsiv cu Bootstrap + CSS personalizat
- Formular de înscriere conectat la MySQL
- Formular de descărcare ghid conectat la MySQL
- Autentificare admin
- CRUD complet pentru cursuri
- Vizualizare și ștergere cereri/înscrieri
- Paginile: confidențialitate, termeni, ANPC

## Structură

- `index.php` — pagina principală
- `style.css` — designul site-ului
- `submit_lead.php` — salvarea formularelor
- `database.sql` — baza de date
- `admin/` — panou administrare
- `includes/` — conexiune DB, date, funcții
- `assets/` — imaginile și video din proiectul inițial
