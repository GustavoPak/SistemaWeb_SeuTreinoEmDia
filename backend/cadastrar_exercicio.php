<?php

require_once "autenticacao.php";
require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $dia_treino = $_POST["dia_treino"];
    $nome_exercicio = trim($_POST["nome_exercicio"]);
    $series = (int) $_POST["series"];
    $repeticoes = (int) $_POST["repeticoes"];
    $carga_kg = (float) $_POST["carga_kg"];

    if (!in_array($dia_treino, ["A", "B", "C"]) ||
        empty($nome_exercicio) || $series <= 0 ||
        $repeticoes <= 0 || $carga_kg < 0) {

        die("Dados inválidos.");
    }

    $sql = "INSERT INTO exercicios 
            (usuario_id, dia_treino, nome_exercicio, series, repeticoes, carga_kg)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param($stmt, "issiid",
        $usuario_id,
        $dia_treino,
        $nome_exercicio,
        $series,
        $repeticoes,
        $carga_kg
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: ../frontend/treinos.php");
        exit;
    } else {
        echo "Erro ao cadastrar exercício.";
    }
}
?>