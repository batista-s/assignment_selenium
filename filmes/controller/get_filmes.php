<?php
require_once "../controller/filmes.class.php";
header('Content-Type: application/json');

$filmesController = new Filmes();
$filmes = $filmesController->getAll();

echo json_encode($filmes);
?>
