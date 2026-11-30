create database blog;

use blog;

create table usuario(
	codigo int not null auto_increment primary key,
    nome varchar(250) not null,
    telefone varchar(250) not null,
    email varchar(250) not null,
    senha varchar(100) not null,
    CPF bigint not null
)engine = InnoDB;