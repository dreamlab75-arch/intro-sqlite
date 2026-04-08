<?php
$id_post = $_GET["id"];

$string_de_conexao = "sqlite:banco_blog.db";

$conn = new \PDO($string_de_conexao);

$sql_dados_post = "
SELECT id, titulo, autor, texto
from posts
where id = $id_post;
";

//Rodamos a consulta
//result_set cointem as linhas das respostas
$result_set_posts = $conn->query($sql_dados_post);

$um_post = $uma_linha = $result_set_posts->fetch(\PDO::FETCH_ASSOC);
    $titulo = $um_post["titulo"];
    $autor = $um_post["autor"];
    $texto = $um_post["texto"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.simplecss.org/simple.min.css">
</head>
<body>
    <h1>Editar post</h1>
    <form action="ctrl-atualizar-post.php" method="post"> 
        <label>Titulo:</label>
        <input name="posts_titulo" value="<?=$titulo?>">
        <label>Autor:</label>
        <input name="posts_autor" value="<?=$autor?>">
        <label>Texto:</label>
        <textarea name="posts_texto"><?=$texto?></textarea>
        <input type="hidden" name="id_post" value="<?=$id_post?>">
        <input type="submit" value="Atualizar">
    </form>
</body>
</html>