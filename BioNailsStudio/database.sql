CREATE DATABASE IF NOT EXISTS bionails_php CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bionails_php;

DROP TABLE IF EXISTS leads;
DROP TABLE IF EXISTS courses;
DROP TABLE IF EXISTS admins;

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admins (name, email, password_hash) VALUES
('Administrator','admin@bionails.local','$2y$12$5WQDfo6jOWCu7LURWiidPuX0BQ8Z6Jt2A8TcZI0cb44CEb/sn2uSW');

CREATE TABLE courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  badge VARCHAR(80),
  audience VARCHAR(150),
  duration VARCHAR(100),
  format VARCHAR(100),
  features TEXT,
  old_price VARCHAR(50),
  price VARCHAR(50) NOT NULL,
  link VARCHAR(255) DEFAULT '#ghid',
  sort_order INT DEFAULT 0
);

INSERT INTO courses (title, badge, audience, duration, format, features, old_price, price, link, sort_order) VALUES
('Online','Cel mai popular','Înveți de oriunde','Acces permanent','Video + PDF','Înveți în ritmul tău|Acces nelimitat|Suport pe WhatsApp','350 €','249 €','#ghid',1),
('Fizic 4 zile','Cel mai complet','Vrei profesie completă','4 zile (8h/zi)','Practică intensivă','Toate tehnicile avansate|Materiale premium incluse|Certificat + portofoliu','800 €','650 €','#ghid',2),
('Fizic 2 zile','Upgrade rapid','Deja ai bază','2 zile (8h/zi)','Upgrade tehnică','Tehnici avansate|Corectare greșeli|Design și artă','500 €','400 €','#ghid',3),
('Manicure for Myself','Pentru tine','Uz personal','1 zi (6h)','Simplificat & Fun','Bazele manichiurii|Îngrijire acasă|Fără experiență necesară','','150 €','#ghid',4);

CREATE TABLE leads (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(40),
  source VARCHAR(50) DEFAULT 'contact',
  course VARCHAR(150) NULL,
  created_at DATETIME NOT NULL
);
