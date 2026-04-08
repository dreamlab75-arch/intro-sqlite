.open chinook.db
.output faixas-album.txt
select TrackId, name, tracks.AlbumId
from Tracks
join albums on tracks.AlbumId = albums.AlbumId
limit 500;