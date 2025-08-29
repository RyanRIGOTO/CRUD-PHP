<?php
include('conexao.php');

if (!isset($_GET['id'])) {
    echo "ID não fornecido.";
    exit;
}

$id = $_GET['id'];

// Deleta o livro
$stmt = $conn->prepare("DELETE FROM livro WHERE codlivro=?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: pesquisalivro.php?msg=excluido");
    exit;
} else {
    echo "Erro ao excluir o livro.";
}
?>
