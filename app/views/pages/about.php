VUE (views/pages/about.php)

<?php require __DIR__ . '/../partials/nav.php'; ?>

<h1><?= htmlspecialchars($data['title'] ?? 'À propos') ?></h1>
<p>Mini‐framework MVC en PHP – Partie 1</p>
