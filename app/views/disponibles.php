<?php ob_start(); ?>

<h1>Motos disponibles</h1>

<form action="/disponibles" method="get">
    <p>
        Date :
        <input type="date" name="date" value="<?= htmlspecialchars($date) ?>" required>
    </p>

    <button type="submit">Rechercher</button>
</form>

<?php if ($date !== ''): ?>

    <h3>Motos disponibles le <?= htmlspecialchars($date) ?></h3>

    <table>
        <tr>
            <th>#</th>
            <th>Immatriculation</th>
        </tr>

        <?php foreach ($motos as $m): ?>
            <tr>
                <td><?= $m['id'] ?></td>
                <td><?= htmlspecialchars($m['immatriculation']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

<?php endif; ?>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>

