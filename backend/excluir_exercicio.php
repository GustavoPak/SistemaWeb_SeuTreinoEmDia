<?php

require_once "autenticacao.php";
require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = (int) $_POST["id"];

    if ($id <= 0) {
        die("ID inválido.");
    }

    $sql = "DELETE FROM exercicios
            WHERE id = ? AND usuario_id = ?";

    $stmt = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param($stmt, "ii",
        $id,
        $usuario_id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: ../frontend/treinos.php");
        exit;
    } else {
        echo "Erro ao excluir exercício.";
    }
}
?>