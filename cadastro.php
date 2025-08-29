<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Livros</title>
</head>
<body>
    <form method="POST" action="">
        
        
        <label for="titulo">Título:</label><br>
        <input type="text" name="titulo" placeholder="Digite o Título"><br><br>

        <label for="autor">Nome do Autor:</label><br>
        <input type="text" name="autor" placeholder="Digite o nome do Autor"><br><br>

        <label for="paginas">Quantidade de Páginas:</label><br>
        <input type="number" name="paginas" placeholder="Digite quantidade de páginas"><br><br>

        <input type="submit" value="Cadastrar">
    </form>

    <?php
    include('conexao.php');
    
if ($_SERVER["REQUEST_METHOD"]==="POST"){

    $titulo= $_POST['titulo'];
    $autor = $_POST['autor'];
    $paginas = $_POST['paginas'];
    
    //echo
    //echo $titulo;
    //echo $autor;
    
        $sql = "INSERT INTO livros (titulo, autor, paginas)
        VALUES ('$titulo', '$autor', '$paginas')";
    
    
    
        if (mysqli_query($conn, $sql)){
            echo"Livro cadastrado com sucesso!";
            header("Refresh:3, url=cadastro.html");
        }
    }
    ?>

</body>
</html>