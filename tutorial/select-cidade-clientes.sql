.open chinook.db
.mode column
.output cidade-clientes.txt
select distinct city as 'Cidades dos Clientes'
from customers
order by city ASC;