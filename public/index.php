<?php
echo"hello world!";
// Front controller : on inclut tout le nécessaire d’un seul coup
require_once __DIR__ . '/../app/require.php';

// On lance le routeur / coeur de l’appli
$core = new Core();
$core->run();

