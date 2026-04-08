.open chinook.db

.mode column
.output relatorio.txt

select name, composer, unitprice
from tracks;