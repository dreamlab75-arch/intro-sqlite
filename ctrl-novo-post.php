<?php
//1. Receber dados do forms
$titulo = $_POST["posts_titulo"];
$autor = $_POST["posts_autor"];
$texto = $_POST["posts_texto"];

//2. Montar instrução SQL (INSERT)
$sql = "insert into posts (titulo, autor, texto)
values (:titulo, :autor, :texto);";

//3. Conectar com o banco de dados
$pdo = new PDO("sqlite:banco_blog.db");

//4. Prepared Statemnent
//pre-compilamos o sql antes de enviar ao banco
$stmt = $pdo->prepare($sql);

//5. Passamos os valores antes de executar o comando

$stmt->bindValue(':titulo', $titulo);
$stmt->bindValue(':autor', $autor);
$stmt->bindValue(':texto', $texto);

//6. Executar o comando

$stmt->execute(); #aqui o insert é enviado ao banco

//7. Pegamos o valor do id do post que acabamos de inserir

$id = $pdo->lastInsertId();
?>

<?php
require "index.php"
?>