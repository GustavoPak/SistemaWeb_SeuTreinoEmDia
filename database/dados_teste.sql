
USE seutreinoemdia;


INSERT INTO usuarios (nome, email, senha)
VALUES
('Carlos Silva', 'carlos@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.'),
('Pedro Santos', 'pedro@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.');


SET @carlos = (SELECT id FROM usuarios WHERE email = 'carlos@email.com');
SET @pedro = (SELECT id FROM usuarios WHERE email = 'pedro@email.com');


INSERT INTO exercicios
(usuario_id, dia_treino, nome_exercicio, series, repeticoes, carga_kg)
VALUES
(@carlos, 'A', 'Supino reto', 3, 12, 30.00),
(@carlos, 'A', 'Supino inclinado', 3, 10, 25.00),
(@carlos, 'A', 'Triceps pulley', 3, 12, 20.00),

(@carlos, 'B', 'Puxada frontal', 3, 12, 35.00),
(@carlos, 'B', 'Remada baixa', 3, 10, 30.00),
(@carlos, 'B', 'Rosca direta', 3, 12, 15.00),

(@carlos, 'C', 'Agachamento', 4, 10, 40.00),
(@carlos, 'C', 'Leg press', 3, 12, 80.00),
(@carlos, 'C', 'Cadeira extensora', 3, 12, 30.00);


INSERT INTO exercicios
(usuario_id, dia_treino, nome_exercicio, series, repeticoes, carga_kg)
VALUES
(@pedro, 'A', 'Supino reto', 4, 10, 45.00),
(@pedro, 'A', 'Crucifixo', 3, 12, 15.00),

(@pedro, 'B', 'Remada baixa', 4, 10, 40.00),
(@pedro, 'B', 'Rosca alternada', 3, 12, 12.50),

(@pedro, 'C', 'Agachamento', 4, 12, 60.00),
(@pedro, 'C', 'Leg press', 4, 10, 100.00);
