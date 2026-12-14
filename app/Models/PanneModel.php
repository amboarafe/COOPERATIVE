<?php
class PanneModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function toutesLesMotos(): array
    {
        return $this->db->query('SELECT id, immatriculation FROM moto ORDER BY immatriculation')
                        ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function motoExiste(int $id): bool
    {
        $st = $this->db->prepare('SELECT COUNT(*) FROM moto WHERE id = :id');
        $st->execute([':id' => $id]);
        return $st->fetchColumn() > 0;
    }

    // une autre panne de la même moto chevauche-t-elle la période ?
    public function chevauche(int $motoId, string $debut, string $fin): bool
    {
        $st = $this->db->prepare(
            'SELECT COUNT(*) FROM panne
             WHERE moto_id = :moto AND date_debut <= :fin AND date_fin >= :debut'
        );
        $st->execute([':moto' => $motoId, ':debut' => $debut, ':fin' => $fin]);
        return $st->fetchColumn() > 0;
    }

    public function creer(int $motoId, string $debut, string $fin): void
    {
        $st = $this->db->prepare(
            'INSERT INTO panne (moto_id, date_debut, date_fin) VALUES (:moto, :debut, :fin)'
        );
        $st->execute([':moto' => $motoId, ':debut' => $debut, ':fin' => $fin]);
    }

    public function lister(): array
    {
        return $this->db->query(
            'SELECT p.id, m.immatriculation, p.date_debut, p.date_fin
             FROM panne p JOIN moto m ON m.id = p.moto_id
             ORDER BY p.date_debut DESC'
        )->fetchAll(PDO::FETCH_ASSOC);
    }
}