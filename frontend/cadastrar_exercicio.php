<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastrar exercício | Diário de Treinos</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <main class="container py-4 py-md-5">
        <div class="col-md-9 col-lg-7 mx-auto">
            <p class="text-primary fw-semibold mb-1">Diário de Treinos</p>
            <h1 class="mb-4">Cadastrar exercício</h1>

            <form action="../backend/cadastrar_exercicio.php" method="post" class="bg-white border rounded p-3 p-md-4">
                <div class="mb-3">
                    <label for="dia_treino" class="form-label">Treino</label>
                    <select id="dia_treino" name="dia_treino" class="form-select" required>
                        <option value="">Selecione o treino</option>
                        <option value="A">Treino A</option>
                        <option value="B">Treino B</option>
                        <option value="C">Treino C</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="nome_exercicio" class="form-label">Nome do exercício</label>
                    <input type="text" id="nome_exercicio" name="nome_exercicio" class="form-control" required>
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-sm-4">
                        <label for="series" class="form-label">Séries</label>
                        <input type="number" id="series" name="series" min="1" step="1" class="form-control" required>
                    </div>
                    <div class="col-sm-4">
                        <label for="repeticoes" class="form-label">Repetições</label>
                        <input type="number" id="repeticoes" name="repeticoes" min="1" step="1" class="form-control" required>
                    </div>
                    <div class="col-sm-4">
                        <label for="carga_kg" class="form-label">Carga (kg)</label>
                        <input type="number" id="carga_kg" name="carga_kg" min="0" step="any" class="form-control" required>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary">Cadastrar exercício</button>
                    <a href="treinos.php" class="btn btn-outline-secondary">Voltar à ficha</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
