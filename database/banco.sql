create database if not exists seutreinoemdia;
use seutreinoemdia;

create table usuarios (
	id int auto_increment primary key,
    nome varchar(100) not null,
    email varchar(100) not null unique,
    senha varchar(255) not null
);

create table exercicios (
	id int auto_increment primary key,
    usuario_id int not null,
    dia_treino enum("A", "B", "C") not null,
    nome_exercicio varchar(100) not null,
    series int not null,
    repeticoes int not null,
    carga_kg decimal(6,2) not null,
    foreign key (usuario_id) references usuarios(id)
);
