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
