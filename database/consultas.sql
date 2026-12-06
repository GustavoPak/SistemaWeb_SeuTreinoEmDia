
USE seutreinoemdia;

-- ==============================
-- CADASTRO E AUTENTICACAO
-- ==============================

-- Cadastrar usuario
INSERT INTO usuarios (nome, email, senha)
VALUES (?, ?, ?);

-- Verificar se o email ja esta cadastrado
SELECT id FROM usuarios
WHERE email = ?;

-- Buscar usuario para realizar login
SELECT id, nome, email, senha
FROM usuarios
WHERE email = ?;

-- ==============================
-- CRUD DE EXERCICIOS
-- ==============================

-- CREATE: Cadastrar exercicio
INSERT INTO exercicios
(usuario_id, dia_treino, nome_exercicio, series, repeticoes, carga_kg)
VALUES (?, ?, ?, ?, ?, ?);

-- READ: Listar todos os exercicios do usuario
SELECT * FROM exercicios
WHERE usuario_id = ?
ORDER BY dia_treino, id;

-- READ: Listar exercicios por treino
SELECT * FROM exercicios
WHERE usuario_id = ? AND dia_treino = ?
ORDER BY id;

-- READ: Buscar exercicio para edicao
SELECT * FROM exercicios
WHERE id = ? AND usuario_id = ?;

-- UPDATE: Editar exercicio
UPDATE exercicios
SET dia_treino = ?,
    nome_exercicio = ?,
    series = ?,
    repeticoes = ?,
    carga_kg = ?
WHERE id = ? AND usuario_id = ?;

-- DELETE: Excluir exercicio
DELETE FROM exercicios
WHERE id = ? AND usuario_id = ?;
