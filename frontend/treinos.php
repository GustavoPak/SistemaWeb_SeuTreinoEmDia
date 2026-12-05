<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Minha ficha | Diário de Treinos</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <main class="container py-4 py-md-5">
        <p class="text-primary fw-semibold mb-1">Diário de Treinos</p>
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <h1 class="mb-0">Minha ficha de treinos</h1>
            <div class="d-flex flex-wrap gap-2">
                <a href="cadastrar_exercicio.php" class="btn btn-primary">Cadastrar exercício</a>
                <form action="../backend/logout.php" method="post">
                    <button type="submit" class="btn btn-outline-secondary">Sair</button>
                </form>
            </div>
        </div>

        <div class="nav nav-pills gap-1 mb-3" role="tablist" aria-label="Treinos">
            <button class="nav-link active" id="aba-A" type="button" role="tab"
                    data-bs-toggle="pill" data-bs-target="#treino-A"
                    aria-controls="treino-A" aria-selected="true">Treino A</button>
            <button class="nav-link" id="aba-B" type="button" role="tab"
                    data-bs-toggle="pill" data-bs-target="#treino-B"
                    aria-controls="treino-B" aria-selected="false">Treino B</button>
            <button class="nav-link" id="aba-C" type="button" role="tab"
                    data-bs-toggle="pill" data-bs-target="#treino-C"
                    aria-controls="treino-C" aria-selected="false">Treino C</button>
        </div>

        <!-- Exercícios de exemplo para testar a interface antes da integração. -->
        <div class="tab-content bg-white border rounded p-3 p-md-4">
            <section class="tab-pane show active" id="treino-A" role="tabpanel" aria-labelledby="aba-A" tabindex="0">
                <h2 class="h4 mb-3">Treino A</h2>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0" aria-label="Exercícios do treino A">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Exercício</th>
                                <th scope="col">Séries</th>
                                <th scope="col">Repetições</th>
                                <th scope="col">Carga</th>
                                <th scope="col">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">Supino reto</th>
                                <td>3</td>
                                <td>10</td>
                                <td><span class="badge bg-primary">20 kg</span></td>
                                <td>
                                    <a href="editar_exercicio.php?id=1" class="btn btn-sm btn-outline-primary" aria-label="Editar Supino reto">Editar</a>
                                    <form action="../backend/excluir_exercicio.php" method="post" class="d-inline"
                                          onsubmit="return confirm('Excluir Supino reto da sua ficha?')">
                                        <input type="hidden" name="id" value="1">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Excluir Supino reto">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">Tríceps na polia</th>
                                <td>3</td>
                                <td>12</td>
                                <td><span class="badge bg-primary">15 kg</span></td>
                                <td>
                                    <a href="editar_exercicio.php?id=2" class="btn btn-sm btn-outline-primary" aria-label="Editar Tríceps na polia">Editar</a>
                                    <form action="../backend/excluir_exercicio.php" method="post" class="d-inline"
                                          onsubmit="return confirm('Excluir Tríceps na polia da sua ficha?')">
                                        <input type="hidden" name="id" value="2">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Excluir Tríceps na polia">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
            <section class="tab-pane" id="treino-B" role="tabpanel" aria-labelledby="aba-B" tabindex="0">
                <h2 class="h4 mb-3">Treino B</h2>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0" aria-label="Exercícios do treino B">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Exercício</th>
                                <th scope="col">Séries</th>
                                <th scope="col">Repetições</th>
                                <th scope="col">Carga</th>
                                <th scope="col">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">Remada baixa</th>
                                <td>3</td>
                                <td>12</td>
                                <td><span class="badge bg-primary">25 kg</span></td>
                                <td>
                                    <a href="editar_exercicio.php?id=3" class="btn btn-sm btn-outline-primary" aria-label="Editar Remada baixa">Editar</a>
                                    <form action="../backend/excluir_exercicio.php" method="post" class="d-inline"
                                          onsubmit="return confirm('Excluir Remada baixa da sua ficha?')">
                                        <input type="hidden" name="id" value="3">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Excluir Remada baixa">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">Rosca direta</th>
                                <td>3</td>
                                <td>10</td>
                                <td><span class="badge bg-primary">10 kg</span></td>
                                <td>
                                    <a href="editar_exercicio.php?id=4" class="btn btn-sm btn-outline-primary" aria-label="Editar Rosca direta">Editar</a>
                                    <form action="../backend/excluir_exercicio.php" method="post" class="d-inline"
                                          onsubmit="return confirm('Excluir Rosca direta da sua ficha?')">
                                        <input type="hidden" name="id" value="4">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Excluir Rosca direta">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
            <section class="tab-pane" id="treino-C" role="tabpanel" aria-labelledby="aba-C" tabindex="0">
                <h2 class="h4 mb-3">Treino C</h2>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0" aria-label="Exercícios do treino C">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Exercício</th>
                                <th scope="col">Séries</th>
                                <th scope="col">Repetições</th>
                                <th scope="col">Carga</th>
                                <th scope="col">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">Agachamento</th>
                                <td>3</td>
                                <td>10</td>
                                <td><span class="badge bg-primary">20 kg</span></td>
                                <td>
                                    <a href="editar_exercicio.php?id=5" class="btn btn-sm btn-outline-primary" aria-label="Editar Agachamento">Editar</a>
                                    <form action="../backend/excluir_exercicio.php" method="post" class="d-inline"
                                          onsubmit="return confirm('Excluir Agachamento da sua ficha?')">
                                        <input type="hidden" name="id" value="5">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Excluir Agachamento">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">Cadeira extensora</th>
                                <td>3</td>
                                <td>12</td>
                                <td><span class="badge bg-primary">22,5 kg</span></td>
                                <td>
                                    <a href="editar_exercicio.php?id=6" class="btn btn-sm btn-outline-primary" aria-label="Editar Cadeira extensora">Editar</a>
                                    <form action="../backend/excluir_exercicio.php" method="post" class="d-inline"
                                          onsubmit="return confirm('Excluir Cadeira extensora da sua ficha?')">
                                        <input type="hidden" name="id" value="6">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Excluir Cadeira extensora">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
