<?php
// Dados de exemplo até a integração com o banco.
$exercicios = [
    1 => ['dia_treino' => 'A', 'nome_exercicio' => 'Supino reto', 'series' => 3, 'repeticoes' => 10, 'carga_kg' => 20],
    2 => ['dia_treino' => 'A', 'nome_exercicio' => 'Tríceps na polia', 'series' => 3, 'repeticoes' => 12, 'carga_kg' => 15],
    3 => ['dia_treino' => 'B', 'nome_exercicio' => 'Remada baixa', 'series' => 3, 'repeticoes' => 12, 'carga_kg' => 25],
    4 => ['dia_treino' => 'B', 'nome_exercicio' => 'Rosca direta', 'series' => 3, 'repeticoes' => 10, 'carga_kg' => 10],
    5 => ['dia_treino' => 'C', 'nome_exercicio' => 'Agachamento', 'series' => 3, 'repeticoes' => 10, 'carga_kg' => 20],
    6 => ['dia_treino' => 'C', 'nome_exercicio' => 'Cadeira extensora', 'series' => 3, 'repeticoes' => 12, 'carga_kg' => 22.5],
];
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$exercicio = $exercicios[$id] ?? null;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar exercício | Diário de Treinos</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <main class="container py-4 py-md-5">
        <div class="col-md-9 col-lg-7 mx-auto">
            <p class="text-primary fw-semibold mb-1">Diário de Treinos</p>
            <h1 class="mb-4">Editar exercício</h1>

            <?php if ($exercicio === null): ?>
                <p>Exercício não encontrado.</p>
                <a href="treinos.php">Voltar à ficha</a>
            <?php else: ?>
            <form action="../backend/editar_exercicio.php" method="post" class="bg-white border rounded p-3 p-md-4">
                <input type="hidden" name="id" value="<?= $id ?>">
                <div class="mb-3">
                    <label for="dia_treino" class="form-label">Treino</label>
                    <select id="dia_treino" name="dia_treino" class="form-select" required>
                        <option value="A" <?= $exercicio['dia_treino'] === 'A' ? 'selected' : '' ?>>Treino A</option>
                        <option value="B" <?= $exercicio['dia_treino'] === 'B' ? 'selected' : '' ?>>Treino B</option>
                        <option value="C" <?= $exercicio['dia_treino'] === 'C' ? 'selected' : '' ?>>Treino C</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="nome_exercicio" class="form-label">Nome do exercício</label>
                    <input type="text" id="nome_exercicio" name="nome_exercicio" value="<?= htmlspecialchars($exercicio['nome_exercicio'], ENT_QUOTES, 'UTF-8') ?>" class="form-control" required>
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-sm-4">
                        <label for="series" class="form-label">Séries</label>
                        <input type="number" id="series" name="series" value="<?= $exercicio['series'] ?>" min="1" step="1" class="form-control" required>
                    </div>
                    <div class="col-sm-4">
                        <label for="repeticoes" class="form-label">Repetições</label>
                        <input type="number" id="repeticoes" name="repeticoes" value="<?= $exercicio['repeticoes'] ?>" min="1" step="1" class="form-control" required>
                    </div>
                    <div class="col-sm-4">
                        <label for="carga_kg" class="form-label">Carga (kg)</label>
                        <input type="number" id="carga_kg" name="carga_kg" value="<?= $exercicio['carga_kg'] ?>" min="0" step="any" class="form-control" required>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary">Salvar alterações</button>
                    <a href="treinos.php" class="btn btn-outline-secondary">Voltar à ficha</a>
                </div>
            </form>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
