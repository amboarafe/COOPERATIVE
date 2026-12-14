<?php
// Crée la base SQLite et les données de test : php database/init.php
$pdo = new PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

foreach (['tournees', 'trajets', 'zones', 'depots', 'livreurs', 'motos'] as $table) {
    $pdo->exec("DROP TABLE IF EXISTS $table");
}
$pdo->exec('PRAGMA foreign_keys = ON');

// ---------- Tables ----------
$pdo->exec('CREATE TABLE motos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    immatriculation TEXT NOT NULL UNIQUE
)');
$pdo->exec('CREATE TABLE livreurs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
)');
$pdo->exec('CREATE TABLE depots (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
)');
$pdo->exec('CREATE TABLE zones (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
)');
$pdo->exec('CREATE TABLE trajets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    depot_id INTEGER NOT NULL REFERENCES depots(id),
    zone_id  INTEGER NOT NULL REFERENCES zones(id),
    distance_km REAL NOT NULL CHECK (distance_km > 0),
    UNIQUE (depot_id, zone_id)
)');
$pdo->exec('CREATE TABLE tournees (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    moto_id    INTEGER NOT NULL REFERENCES motos(id),
    livreur_id INTEGER NOT NULL REFERENCES livreurs(id),
    trajet_id  INTEGER NOT NULL REFERENCES trajets(id),
    debut TEXT NOT NULL,
    fin   TEXT NOT NULL,
    recette   REAL NOT NULL CHECK (recette >= 0),
    carburant REAL NOT NULL CHECK (carburant >= 0),
    CHECK (fin > debut)
)');
$pdo->exec('CREATE INDEX idx_tournees_debut ON tournees(debut)');

$ins = function (string $sql, array $rows) use ($pdo) {
    $st = $pdo->prepare($sql);
    foreach ($rows as $row) { $st->execute($row); }
};

$ins('INSERT INTO motos(immatriculation) VALUES (?)',
    [['1234 TAA'], ['5678 TBB'], ['9012 TCC'], ['3456 TDD']]);

$ins('INSERT INTO livreurs(nom) VALUES (?)',
    [['Rakoto'], ['Rabe'], ['Andry'], ['Fara']]);

$ins('INSERT INTO depots(nom) VALUES (?)',
    [['Dépôt Isotry'], ['Dépôt Ankorondrano']]);

$ins('INSERT INTO zones(nom) VALUES (?)',
    [['Analakely'], ['Ivandry'], ['Ambohijatovo'], ['Ankadifotsy']]);

// (depot, zone, distance aller + retour en km)
$ins('INSERT INTO trajets(depot_id, zone_id, distance_km) VALUES (?,?,?)', [
    [1,1,8], [1,2,22], [1,3,12], [1,4,14],
    [2,1,10], [2,2,9], [2,3,15], [2,4,11],
]);

// (moto, livreur, trajet, début, fin, recette, carburant)
$ins('INSERT INTO tournees(moto_id,livreur_id,trajet_id,debut,fin,recette,carburant) VALUES (?,?,?,?,?,?,?)', [
    // 2026-12-01
    [1,1,1,'2026-12-01 08:00','2026-12-01 09:30', 45000, 8000],
    [1,1,2,'2026-12-01 10:00','2026-12-01 12:30', 90000,20000],
    [2,2,3,'2026-12-01 08:30','2026-12-01 10:15', 50000,10000],
    [3,3,5,'2026-12-01 09:00','2026-12-01 10:45', 40000, 9000],
    // 2026-12-02
    [2,1,4,'2026-12-02 08:00','2026-12-02 09:50', 55000,12000],
    [1,2,2,'2026-12-02 08:15','2026-12-02 11:00',100000,20000],
    [3,3,6,'2026-12-02 11:00','2026-12-02 12:20', 38000, 7000],
    [3,3,7,'2026-12-02 14:00','2026-12-02 16:00', 60000,13000],
    // 2026-12-03
    [1,4,1,'2026-12-03 08:00','2026-12-03 09:40', 42000, 8000],
    [4,1,8,'2026-12-03 09:00','2026-12-03 10:40', 52000,10000],
    [4,1,5,'2026-12-03 13:00','2026-12-03 14:30', 48000, 9000],
    [2,2,2,'2026-12-03 08:30','2026-12-03 11:15', 95000,21000],
    // 2026-12-04
    [1,3,3,'2026-12-04 08:00','2026-12-04 09:45', 47000,10000],
    [3,4,6,'2026-12-04 09:00','2026-12-04 10:20', 36000, 7000],
    [4,2,7,'2026-12-04 10:00','2026-12-04 12:00', 62000,14000],
]);

echo "Base créée : database/app.sqlite\n";