select FirstName || ' ' || LastName AS Nome, customerId, Country
from customers
where FirstName like 'A%';
