.open 'banco_de_dados.db'

drop table usuarios;

create table if not exists usuarios(
    id int,
    nome text,
    email text
);

pragma table_info('usuarios');

insert into usuarios (id, nome, email) values (1, 'Amanda', 'manda@gamil.com');
insert into usuarios (id, nome, email) values (2, 'Bianca', 'bibs@gamil.com');
insert into usuarios (id, nome, email) values (3, 'Cláudia', 'cacau@gamil.com');
insert into usuarios (id, nome, email) values (4, 'Daniela', 'dani@gamil.com');

select * from usuarios;

