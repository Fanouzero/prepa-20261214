<?php ob_start(); ?>

<h1>Tournées</h1>

<form action="/tournee/ajouter" method="post">
    <h3>Ajouter une tournée</h3>

    <p>
        Début :
        <input type="datetime-local" name="date_debut" required>
    </p>

    <p>
        Fin :
        <input type="datetime-local" name="date_fin" required>
    </p>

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
        Livreur :
        <select name="id_livreur" required>
            <?php foreach ($livreurs as $l): ?>
                <option value="<?= $l['id'] ?>">
                    <?= htmlspecialchars($l['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>

    <p>
        Trajet :
        <select name="trajet" required>
            <?php foreach ($trajets as $t): ?>
                <option value="<?= $t['id_depot'] ?>-<?= $t['id_zone'] ?>">
                    <?= htmlspecialchars($t['depot']) ?>
                    →
                    <?= htmlspecialchars($t['zone']) ?>
                    (<?= $t['km'] ?> km)
                </option>
            <?php endforeach; ?>
        </select>    </p>

    <p>
        Recette :
        <input type="number" step="any" name="recette" required>
    </p>

    <p>
        Carburant :
        <input type="number" step="any" name="carburant" required>
    </p>

    <button type="submit">Ajouter</button>
</form>

<h3>Liste des tournées</h3>

<table>
    <tr>
        <th>#</th>
        <th>Début</th>
        <th>Fin</th>
        <th>Moto</th>
        <th>Livreur</th>
        <th>Trajet</th>
        <th>Km</th>
        <th>Recette</th>
        <th>Carburant</th>
    </tr>

    <?php foreach ($tournees as $t): ?>
        <tr>
            <td><?= $t['id'] ?></td>
            <td><?= htmlspecialchars($t['date_debut']) ?></td>
            <td><?= htmlspecialchars($t['date_fin']) ?></td>
            <td><?= htmlspecialchars($t['immatriculation']) ?></td>
            <td><?= htmlspecialchars($t['livreur']) ?></td>
            <td>
                <?= htmlspecialchars($t['depot']) ?>
                →
                <?= htmlspecialchars($t['zone']) ?>
            </td>
            <td><?= $t['km'] ?></td>
            <td><?= number_format($t['recette'], 0, ',', ' ') ?></td>
            <td><?= number_format($t['carburant'], 0, ',', ' ') ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>

