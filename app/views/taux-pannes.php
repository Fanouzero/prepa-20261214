<?php ob_start(); ?>

<h1>Taux de pannes par mois et par moto</h1>

<table>
    <tr>
        <th>Mois</th>
        <th>Moto</th>
        <th>Jours de panne</th>
        <th>Taux de pannes</th>
    </tr>

    <?php foreach ($taux as $t): ?>
        <tr>
            <td><?= htmlspecialchars($t['mois']) ?></td>
            <td><?= htmlspecialchars($t['immatriculation']) ?></td>
            <td><?= $t['jours'] ?></td>
            <td><?= number_format($t['taux'], 2, ',', ' ') ?> %</td>
        </tr>
    <?php endforeach; ?>
</table>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>

