<?php
$id_post = $_GET["id"];

$string_de_conexao = "sqlite:banco_blog.db";

$pdo = new \PDO($string_de_conexao);

$sql = "
Delete from posts where id = :id_post
";

$stmt = $pdo->prepare($sql);

//Passamos os valores antes de enviar para o banco
$stmt->bindValue(':id_post', $id_post);


//Apagamos o resigtro do banco
$stmt->execute(); #Aqui o delete é enviado ao banco

require "listagem-posts.php";
?>