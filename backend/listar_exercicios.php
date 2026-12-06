<?php

require_once "autenticacao.php";
require_once "conexao.php";

$dia_treino = $_GET["dia_treino"] ?? "A";

if (!in_array($dia_treino, ["A", "B", "C"])) {
    $dia_treino = "A";
}

$sql = "SELECT * FROM exercicios
        WHERE usuario_id = ? AND dia_treino = ?
        ORDER BY id";

$stmt = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($stmt, "is",
    $usuario_id,
    $dia_treino
);

mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

?>