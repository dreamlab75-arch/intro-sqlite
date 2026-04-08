<?php
//conectando com o banco de dados
$string_de_conexao = "sqlite:banco_blog.db";

$conn = new \PDO($string_de_conexao);

$sql_dados_post = "
SELECT id, titulo, autor
from posts
order by id desc
";

//Rodamos a consulta
//result_set cointem as linhas das respostas
$result_set_posts = $conn->query($sql_dados_post);

//Exibimos a listagem
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="https://cdn.simplecss.org/simple.css">
</head>
<body>
    <h1>Listagem de Posts</h1>
    <table>
        <thead>
            <th>Autor</th>
            <th>Título</th>
            <th>Comando</th>
        </thead>

        <tbody>
            <!--Gerado automaticamente pelo PHP-->
            <?php
            #Lemos uma linha do result set, e enquanto tiver linha, continuamos lendo
            while($um_post = $uma_linha = $result_set_posts->fetch(\PDO::FETCH_ASSOC)){
                $titulo = $um_post["titulo"];
                $autor = $um_post["autor"];
                $id = $um_post["id"];
            $linha_com_post = "<tr>
                <td>$autor</td>
                <td>$titulo</td>
                <td><a href='ctrl-apagar-post.php?id=$id'>X</a>
                <a href='ctrl-editar-post.php?id=$id'>V</a>
                </td>
            </tr>
            ";

            echo $linha_com_post;
        }
            ?>
        </tbody>
    </table>
    
</body>
</html>