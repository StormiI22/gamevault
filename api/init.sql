CREATE TABLE IF NOT EXISTS jeux (
  id     INT AUTO_INCREMENT PRIMARY KEY,
  nom    VARCHAR(255) NOT NULL,
  genre  VARCHAR(100),
  note   INT,
  annee  INT
);

INSERT INTO jeux (nom, genre, note, annee) VALUES
  ('The Legend of Zelda: TotK', 'Action-Aventure', 10, 2023),
  ("Baldur's Gate 3",           'RPG',             10, 2023),
  ('FIFA 25',                   'Sport',            6, 2024);

CREATE TABLE IF NOT EXISTS utilisateurs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100)
);

INSERT INTO utilisateurs (nom) VALUES ('Alice'), ('Bob');

ALTER TABLE jeux ADD COLUMN proprietaire_id INT DEFAULT 1;

UPDATE jeux SET proprietaire_id = 1 WHERE id IN (1,2);
UPDATE jeux SET proprietaire_id = 2 WHERE id = 3;