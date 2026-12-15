<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Livraison moto</title>
<style>
body{font-family:system-ui,sans-serif;max-width:900px;margin:2rem auto;padding:0 1rem;color:#222}
table{width:100%;border-collapse:collapse}th,td{padding:.5rem;border-bottom:1px solid #ddd;text-align:left}
th{background:#222E76;color:#fff}a{color:#222E76}dt{font-weight:bold;margin-top:.8rem}
nav a{margin-right:.8rem}
</style>
</head>
<body>
<?php if (!empty($_SESSION['user'])): ?>
<p style="text-align:right">Connecté : <?= htmlspecialchars($_SESSION['user']) ?> — <a href="/logout">Déconnexion</a></p>
<nav>
  <a href="/">Tournées</a><a href="/motos">Motos</a><a href="/pannes">Pannes</a>
  <a href="/journalier">Liste par jour</a><a href="/benefices">Bénéfices</a><a href="/rentables">Plus rentables</a>
  <a href="/disponibles">Disponibles</a><a href="/taux_pannes">Taux pannes</a>
  <a href="/salaires">Salaires</a><a href="/taux">Pourcentages</a>
</nav>
<?php endif; ?>
<?= $content ?></body>
</html>
