create database blog;

use blog;

create table usuario(
	codigo int not null auto_increment primary key,
    nome varchar(250) not null,
    telefone varchar(250) not null,
    email varchar(250) not null,
    senha varchar(100) not null
)engine = InnoDB;

create table compra(
	codigo int not null auto_increment primary key,
    email varchar(250) not null,
    pagamento varchar(200) not null,
    nomeCompleto varchar(250) not null,
    CPF bigint not null,
    numeroCartao int not null,
    validade datetime not null,
    CVV int not null
)engine = InnoDB;

alter table usuario drop column email;

select * from usuario;

select * from compra;

DELETE FROM compra
WHERE codigo = 3;


select * from usuario where codigo = 1;

alter table usuario modify senha varchar(255) not null;