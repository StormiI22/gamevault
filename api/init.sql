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
