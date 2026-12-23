-- Base de données de la bibliothèque
CREATE DATABASE IF NOT EXISTS bibliotheque CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bibliotheque;
SET NAMES utf8mb4;

CREATE TABLE livres (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    titre  VARCHAR(150) NOT NULL,
    auteur VARCHAR(100) NOT NULL,
    annee  SMALLINT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE adherents (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    nom   VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Un emprunt relie un livre et un adhérent.
-- date_retour vaut NULL tant que le livre n'est pas rendu.
CREATE TABLE emprunts (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    livre_id     INT NOT NULL,
    adherent_id  INT NOT NULL,
    date_emprunt DATE NOT NULL,
    date_retour  DATE NULL,
    FOREIGN KEY (livre_id) REFERENCES livres(id),
    FOREIGN KEY (adherent_id) REFERENCES adherents(id)
) ENGINE=InnoDB;

-- Données d'exemple
INSERT INTO livres (titre, auteur, annee) VALUES
    ('Le Petit Prince', 'Antoine de Saint-Exupéry', 1943),
    ('L''Étranger', 'Albert Camus', 1942),
    ('La Boîte à merveilles', 'Ahmed Sefrioui', 1954);

INSERT INTO adherents (nom, email) VALUES
    ('Adhérent Exemple', 'exemple@example.com');
