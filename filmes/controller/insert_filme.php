<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once "../_config/connection.class.php";
require_once "../controller/filmes.class.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titulo = $_POST['titulo'] ?? '';
    $diretor = $_POST['diretor'] ?? '';
    $ano_lancamento = $_POST['ano_lancamento'] ?? '';
    $genero = $_POST['genero'] ?? '';

    $f = new Filmes();

    if($f->create($titulo,$diretor,$ano_lancamento,$genero)){
        echo "Filme criado!<br>";
    }else{
        echo "Erro ao inserir!<br>";
    }
} else {
    echo "Método inválido.";
}
?>
