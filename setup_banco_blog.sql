.open banco_blog.db
.mode column

drop table blog;
drop table posts;

create table blog(
    id integer not null primary key,
    nome text,
    autor text,
    email_adm text
);

insert into blog (nome, autor, email_adm)
values ('Blog TI 26', 'prof.', 'prof@senacrs.com.br');

create table posts(
    id integer not null primary key,
    titulo text,
    autor text,
    texto text
);

insert into posts (titulo, autor, texto)
values ('Primeiro Post', 'prof.', 'Bem Vindo ao Blog TI 26');
insert into posts (titulo, autor, texto)
values ('Segundo Post', 'prof.', 'Texto do Segundo Post');