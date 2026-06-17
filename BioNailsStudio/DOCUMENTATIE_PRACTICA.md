# Documentație practică — BioNails

## Scopul aplicației
BioNails este un site de prezentare pentru cursuri de manichiură Dip Powder. Scopul site-ului este de a prezenta oferta de cursuri, beneficiile, trainerul, testimoniale și de a colecta cereri de înscriere.

## Tehnologii utilizate
- HTML5
- CSS3
- Bootstrap 5
- JavaScript Bootstrap
- PHP
- MySQL
- XAMPP

## Funcționalități
- Navigare logică pe secțiuni
- Design responsiv pentru desktop, tabletă și mobil
- Formular de contact/înscriere
- Formular pentru descărcare ghid
- Conectare la baza de date MySQL
- Salvare cereri în tabelul `leads`
- Autentificare administrator
- Panou admin
- CRUD pentru cursuri
- Vizualizare și ștergere cereri

## Baza de date
Baza de date se numește `bionails_php` și conține tabelele:
- `admins` — utilizatorii admin
- `courses` — cursurile afișate pe site
- `leads` — cererile trimise prin formulare

## Securitate de bază
- Parola admin este stocată cu `password_hash`
- Login-ul verifică parola cu `password_verify`
- Panoul admin este protejat prin sesiune PHP
- Datele afișate sunt protejate cu `htmlspecialchars`
- Formularele au validare basică pentru email și telefon

## Elemente UI/UX
- Hero vizual cu imagine dominantă
- Carduri pentru cursuri
- Secțiune beneficii
- Secțiune despre trainer
- Testimoniale
- FAQ interactiv prin accordion Bootstrap
- CTA pentru ghid gratuit

## Concluzie
Aplicația respectă cerințele unei aplicații web PHP + MySQL: are scop clar, design responsiv, formulare funcționale, autentificare admin, conectare la bază de date și CRUD pentru administrarea cursurilor.
