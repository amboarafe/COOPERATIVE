<?php
class PanneController
{
    public static function formulaire(): void
    {
        $model = new PanneModel(Flight::db());
        Flight::render('panne/form', [
            'motos'   => $model->toutesLesMotos(),
            'pannes'  => $model->lister(),
            'erreur'  => $_GET['erreur'] ?? null,
            'succes'  => isset($_GET['ok']),
        ]);
    }

    public static function enregistrer(): void
    {
        $model  = new PanneModel(Flight::db());
        $motoId = (int) ($_POST['moto_id'] ?? 0);
        $debut  = $_POST['date_debut'] ?? '';
        $fin    = $_POST['date_fin'] ?? '';

        $erreur = null;
        $d1 = DateTime::createFromFormat('Y-m-d', $debut);
        $d2 = DateTime::createFromFormat('Y-m-d', $fin);

        if (!$model->motoExiste($motoId)) {
            $erreur = 'Moto invalide.';
        } elseif (!$d1 || !$d2) {
            $erreur = 'Dates invalides.';
        } elseif ($d2 < $d1) {
            $erreur = 'La date de fin doit être postérieure ou égale à la date de début.';
        } elseif ($model->chevauche($motoId, $debut, $fin)) {
            $erreur = 'Cette moto a déjà une panne sur tout ou partie de cette période.';
        }

        if ($erreur) {
            Flight::redirect('/pannes/nouvelle?erreur=' . urlencode($erreur));
            return;
        }

        $model->creer($motoId, $debut, $fin);
        Flight::redirect('/pannes/nouvelle?ok=1');
    }
}