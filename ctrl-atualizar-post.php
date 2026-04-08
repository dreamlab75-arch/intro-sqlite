<?php
//1. Receber dados do forms
$titulo = $_POST["posts_titulo"];
$autor = $_POST["posts_autor"];
$texto = $_POST["posts_texto"];
$id = $_POST["id_post"];

//2. Montar instrução SQL (INSERT)
$sql = "update posts 
set titulo=:titulo, autor=:autor, texto=:texto
where id=:id;";

//3. Conectar com o banco de dados
$pdo = new PDO("sqlite:banco_blog.db");

//4. Prepared Statemnent
//pre-compilamos o sql antes de enviar ao banco
$stmt = $pdo->prepare($sql);

//5. Passamos os valores antes de executar o comando

$stmt->bindValue(':titulo', $titulo);
$stmt->bindValue(':autor', $autor);
$stmt->bindValue(':texto', $texto);
$stmt->bindValue(':id', $id);

//6. Executar o comando

$stmt->execute(); #aqui o update é enviado ao banco

?>

<?php
require "listagem-posts.php"
?>