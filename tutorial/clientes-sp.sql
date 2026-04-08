.open chinook.db
.mode column
.output clientes-sp.txt

select Firstname, Lastname, City
from customers
where City = 'São Paulo'