.open chinook.db
.mode column
.output valor-unitario.txt
select name, composer, unitprice
from tracks
order by name ASC,
    composer ASC;
