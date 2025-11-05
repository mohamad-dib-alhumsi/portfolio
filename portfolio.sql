-- portfolio.sql
-- Database: portfolio_db
DROP DATABASE IF EXISTS portfolio_db;
CREATE DATABASE portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio_db;

-- profiel tabel (één rij)
CREATE TABLE profile (
  id INT PRIMARY KEY AUTO_INCREMENT,
  full_name VARCHAR(200),
  title VARCHAR(100),
  short_bio TEXT,
  long_bio TEXT,
  email VARCHAR(200),
  location VARCHAR(100),
  cv_path VARCHAR(255),
  photo_path VARCHAR(255),
  color_scheme VARCHAR(50),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO profile (full_name, title, short_bio, long_bio, email, location, cv_path, photo_path, color_scheme)
VALUES (
 'Mohamad Alhomsi',
 'Webdeveloper',
 'Gedreven webdeveloper, werkt goed in teams en levert kwaliteit. Gericht op praktische oplossingen en leren.',
 'Ik ben Mohamad (Mo). Ik werk hard, leer snel en werk graag in teams. Mijn ervaring omvat webontwikkeling met PHP, JavaScript en Python. Ik bouw toepassingen met backend en frontend logica en testautomatisering tijdens stages.',
 'modialhumsi999@gmail.com',
 'Onbekend',
 'files/CV_Mohamad_Alhomsi.pdf',
 'files/profile.jpg',
 'auto'
);

-- projecten
CREATE TABLE projects (
  id INT PRIMARY KEY AUTO_INCREMENT,
  title VARCHAR(200),
  short_desc TEXT,
  long_desc TEXT,
  tech TEXT,
  link VARCHAR(255),
  image_path VARCHAR(255),
  project_date DATE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO projects (title, short_desc, long_desc, tech, link, image_path, project_date) VALUES
('CriptoMania', 
 'Website voor API-connectie van crypto coins met CRUD, wallet functionaliteit en coin-overzicht.',
 'CriptoMania is een project waar gebruikers coins kunnen bekijken, coins kiezen en in een persoonlijke wallet kunnen zetten. Er is een admin CRUD voor coins en gebruikers kunnen hun wallet beheren. Backend is PHP + MySQL; frontend gebruikt JavaScript voor live fetches van API data.', 
 'PHP, JavaScript, MySQL', 
 '', 
 'files/criptomania.jpg', 
 '2025-09-20'),

('Coffiemachine-tester',
 'Testapplicatie voor het testen van motherboard/firmware van dure koffiemachines; firmware pushen mogelijk.',
 'Ontwikkeld tijdens stage: applicatie om hardware te testen, logs te verzamelen en firmware te pushen. De applicatie werd gebruikt door het bedrijf; aanvankelijk geschreven in Python met GUI/web hooks.', 
 'Python, JavaScript, JSON', 
 '', 
 'files/coffeemachine.jpg', 
 '2024-09-27'),

('TestLamp',
 'Testapplicatie voor lampen (hardware testing).',
 'Applicatie voor testen en uitlezen van lamp-data en filters. Gebruikt JSON voor configuratie en opslag.', 
 'Python, JavaScript, JSON', 
 '', 
 'files/testlamp.jpg', 
 '2024-10-24'),

('GymAdminProject',
 'Website voor gym (zoals BasicFit) — mijn taak: admin gedeelte (eindopdracht).',
 'Eindproject: volledige website voor een gym; ik verzorgde het adminpanel voor ledenbeheer, lessen en rapportages.', 
 'PHP, JavaScript, MySQL', 
 '', 
 'files/gymadmin.jpg', 
 '2024-05-25');

-- vaardigheden
CREATE TABLE skills (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100),
  level VARCHAR(50), -- beginner / intermediate / advanced
  sort_order INT DEFAULT 0
);

INSERT INTO skills (name, level, sort_order) VALUES
('PHP', 'intermediate', 1),
('Python', 'intermediate', 2),
('JavaScript', 'intermediate', 3),
('HTML/CSS', 'intermediate', 4),
('MySQL', 'intermediate', 5),
('JSON', 'beginner', 6);

-- contact messages (via contact formulier)
CREATE TABLE contact_messages (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(200),
  email VARCHAR(200),
  message TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- admin users (eenvoudig)
CREATE TABLE admins (
  id INT PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR(100) UNIQUE,
  password_hash VARCHAR(255)
);

-- default admin: username admin / password: Secret123!
INSERT INTO admins (username, password_hash) VALUES
('admin', SHA2('Secret123!', 256));

-- sample content done
