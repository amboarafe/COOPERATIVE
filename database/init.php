<?php
// Crée la base SQLite et quelques données : php database/init.php
$pdo = new PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('DROP TABLE IF EXISTS etudiant');
$pdo->exec('CREATE TABLE contact (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL,
    telephone TEXT,
    email TEXT
)');
$st = $pdo->prepare('INSERT INTO contact (nom, prenom,telephone, email) VALUES (?,?,?,?)');
foreach ([
    ['Rakoto', 'Andry','0341447717' ,'andry@example.mg'],
    ['Rabe', 'Mialy','0348112654', 'mialy@example.mg'],
    ['Randria', 'Tiana','0341445547', 'tiana@example.mg'],
    ['Razafy', 'Hery','0341447771', 'hery@example.mg'],
] as $row) { $st->execute($row); }
echo "Base créée : database/app.sqlite\n";
