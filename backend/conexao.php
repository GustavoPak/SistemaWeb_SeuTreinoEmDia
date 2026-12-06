<?php

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "seutreinoemdia";

$conexao = mysqli_connect($servidor, $usuario, $senha, $banco);

if (!$conexao) {
    die("Erro ao conectar com o banco de dados.");
}

mysqli_set_charset($conexao, "utf8mb4");

?>