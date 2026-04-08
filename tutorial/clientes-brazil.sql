select distinct customers.FirstName, customers.LastName, BillingCountry
from invoices
join customers on invoices.CustomerId = customers.customerId
where BillingCountry = 'Brazil';
