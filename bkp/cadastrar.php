<?php
include('conexao.php');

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

?>