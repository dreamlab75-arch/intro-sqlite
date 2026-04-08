<?php
require "index_model.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$blog_nome?></title>
    <link rel="stylesheet" href="https://cdn.simplecss.org/simple.min.css">
</head>
<body>
    <header>
        <h1><?=$blog_nome?></h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="novo_post.html">Novo Post</a>
        </nav>
    </header>

    <main>
        <section>
            <h2>Posts</h2>
<?php

while($linha_posts = $result_set_posts->fetch(\PDO::FETCH_ASSOC)){
    $posts_titulo = $linha_posts["titulo"];
    $posts_autor = $linha_posts["autor"];
    $posts_texto = $linha_posts["texto"];

    $template_article = "<article>
                <p>$posts_titulo</p>
                <p>Autor: $posts_autor</p>
                <p>$posts_texto</p>
            </article>";

            echo $template_article;
}
?>
            

        </section>
    </main>

    <footer>
        <?=$blog_nome?> - <?=$blog_autor?> - <?=$blog_email_adm?>
    </footer>
    
</body>
</html>