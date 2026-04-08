<?php

//conectando com o banco de dados
$string_de_conexao = "sqlite:banco_blog.db";

$conn = new \PDO($string_de_conexao);

$sql_dados_blog = "
SELECT nome, autor, email_adm 
FROM blog
";

$sql_dados_post = "
SELECT titulo, autor, texto
from posts
order by id desc
";

//Rodamos a consulta
//result_set cointem as linhas das respostas
$result_set = $conn->query($sql_dados_blog);
$result_set_posts = $conn->query($sql_dados_post);

//recuperamos 1 linha do result set
//toda vez que roda o fetch, ele pega a próxima linha do result set
$uma_linha = $result_set->fetch(\PDO::FETCH_ASSOC);


//$uma_linha é um array associativo, onde as chaves são os nomes das colunas do banco de dados e valores são os valores correspondentes
$blog_nome = $uma_linha["nome"]; //acessamos os resultados
$blog_autor = $uma_linha["autor"]; // e atribuimos a variáveis
$blog_email_adm = $uma_linha["email_adm"]; // que a view precisa exibir

?>
