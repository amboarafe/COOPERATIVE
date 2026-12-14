CREATE TABLE moto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    immatriculation VARCHAR(20) NOT NULL UNIQUE,
    versement_minimum DECIMAL(12,2) NOT NULL
);

CREATE TABLE livreur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
);

CREATE TABLE depot (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
);

CREATE TABLE zone (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
);

CREATE TABLE trajet (
    id INT AUTO_INCREMENT PRIMARY KEY,
    depot_id INT NOT NULL,
    zone_id INT NOT NULL,
    distance_km DECIMAL(6,2) NOT NULL,
    UNIQUE (depot_id, zone_id),
    FOREIGN KEY (depot_id) REFERENCES depot(id),
    FOREIGN KEY (zone_id) REFERENCES zone(id)
);

CREATE TABLE tournee (
    id INT AUTO_INCREMENT PRIMARY KEY,
    moto_id INT NOT NULL,
    livreur_id INT NOT NULL,
    trajet_id INT NOT NULL,
    date_debut DATETIME NOT NULL,
    date_fin DATETIME NOT NULL,
    recette DECIMAL(12,2) NOT NULL,
    carburant DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (moto_id) REFERENCES moto(id),
    FOREIGN KEY (livreur_id) REFERENCES livreur(id),
    FOREIGN KEY (trajet_id) REFERENCES trajet(id),
    CHECK (date_fin > date_debut)
);

CREATE TABLE panne (
    id INT AUTO_INCREMENT PRIMARY KEY,
    moto_id INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    FOREIGN KEY (moto_id) REFERENCES moto(id),
    CHECK (date_fin >= date_debut)
);

CREATE TABLE parametre_salaire (
    id INT AUTO_INCREMENT PRIMARY KEY,
    taux_haut DECIMAL(5,2) NOT NULL,   -- 25
    taux_bas DECIMAL(5,2) NOT NULL,    -- 8
    date_effet DATE NOT NULL
);

INSERT INTO moto (immatriculation, versement_minimum) VALUES
('1234 TAA', 40000), ('5678 TAB', 35000), ('9012 TAC', 45000), ('3456 TAD', 30000);

INSERT INTO livreur (nom) VALUES ('Rakoto'), ('Rabe'), ('Andry'), ('Faly');

INSERT INTO depot (nom) VALUES ('Depot Tana'), ('Depot Ankorondrano');
INSERT INTO zone (nom) VALUES ('Analakely'), ('Ivandry'), ('Itaosy'), ('Ambohijatovo');

INSERT INTO trajet (depot_id, zone_id, distance_km) VALUES
(1,1,4.5), (1,2,9), (1,3,12), (1,4,3),
(2,1,6), (2,2,5), (2,3,15), (2,4,7);

INSERT INTO parametre_salaire (taux_haut, taux_bas, date_effet) VALUES (25, 8, '2026-01-01');