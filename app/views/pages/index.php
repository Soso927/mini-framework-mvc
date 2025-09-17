<?php
// Dump des données pour debug
// var_dump($data);
// echo '<br><br>';
?>

<h1><?= htmlspecialchars($data['title']) ?></h1>
<p>Bienvenue, <?= htmlspecialchars($data['name']) ?> !</p>

<ul>
  <?php foreach ($data['users'] as $user): ?>
    <!-- On utilise la propriété user_name, -->
    <li><?= htmlspecialchars($user->user_name) ?></li>
  <?php endforeach; ?>
</ul>
