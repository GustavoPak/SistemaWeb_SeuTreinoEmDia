
USE seutreinoemdia;

-- ==============================
-- CADASTRO E AUTENTICACAO
-- ==============================

-- Cadastrar usuario
INSERT INTO usuario (nome, email, senha)
VALUES (?, ?, ?);

-- Verificar se o email ja esta cadastrado
SELECT id FROM usuario
WHERE email = ?;

-- Buscar usuario para realizar login
SELECT id, nome, email, senha
FROM usuario
WHERE email = ?;

-- ==============================
-- CRUD DE EXERCICIOS
-- ==============================

-- CREATE: Cadastrar exercicio
INSERT INTO exercicio
(usuario_id, dia_treino, nome_exercicio, series, repeticoes, carga_kg)
VALUES (?, ?, ?, ?, ?, ?);

-- READ: Listar todos os exercicios do usuario
SELECT * FROM exercicio
WHERE usuario_id = ?
ORDER BY dia_treino, id;

-- READ: Listar exercicios por treino
SELECT * FROM exercicio
WHERE usuario_id = ? AND dia_treino = ?
ORDER BY id;

-- READ: Buscar exercicio para edicao
SELECT * FROM exercicio
WHERE id = ? AND usuario_id = ?;

-- UPDATE: Editar exercicio
UPDATE exercicio
SET dia_treino = ?,
    nome_exercicio = ?,
    series = ?,
    repeticoes = ?,
    carga_kg = ?
WHERE id = ? AND usuario_id = ?;

-- DELETE: Excluir exercicio
DELETE FROM exercicio
WHERE id = ? AND usuario_id = ?;
