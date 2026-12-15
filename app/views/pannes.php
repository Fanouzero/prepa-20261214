<?php ob_start(); ?>

<h1>Pannes</h1>

<form action="/pannes/ajouter" method="post">
    <h3>Noter une panne</h3>

    <p>
        Moto :
        <select name="id_moto" required>
            <?php foreach ($motos as $m): ?>
                <option value="<?= $m['id'] ?>">
                    <?= htmlspecialchars($m['immatriculation']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>

    <p>
        Du :
        <input type="date" name="date_debut" required>
    </p>

    <p>
        Au :
        <input type="date" name="date_fin" required>
    </p>

    <button type="submit">Ajouter</button>
</form>

<h3>Liste des pannes</h3>

<table>
    <tr>
        <th>#</th>
        <th>Moto</th>
        <th>Du</th>
        <th>Au</th>
    </tr>

    <?php foreach ($pannes as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= htmlspecialchars($p['immatriculation']) ?></td>
            <td><?= htmlspecialchars($p['date_debut']) ?></td>
            <td><?= htmlspecialchars($p['date_fin']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>

