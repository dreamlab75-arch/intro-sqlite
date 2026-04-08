.open chinook.db
.mode column
.output faixas-album.txt

select name, milliseconds, albumid
from tracks
order by albumid ASC, milliseconds ASC;