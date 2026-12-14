<h1>Saisie d'une panne</h1>

<?php if ($succes): ?>
    <p style="color:green">Panne enregistrée.</p>
<?php endif; ?>
<?php if ($erreur): ?>
    <p style="color:red"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form method="post" action="/pannes/nouvelle">
    <label>Moto :
        <select name="moto_id" required>
            <option value="">-- choisir --</option>
            <?php foreach ($motos as $m): ?>
                <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['immatriculation']) ?></option>
            <?php endforeach; ?>
        </select>
    </label><br>

    <label>Début de panne : <input type="date" name="date_debut" required></label><br>
    <label>Fin de panne : <input type="date" name="date_fin" required></label><br>

    <button type="submit">Enregistrer</button>
</form>

<h2>Pannes enregistrées</h2>
<table border="1" cellpadding="5">
    <tr><th>Moto</th><th>Début</th><th>Fin</th></tr>
    <?php foreach ($pannes as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['immatriculation']) ?></td>
            <td><?= $p['date_debut'] ?></td>
            <td><?= $p['date_fin'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>