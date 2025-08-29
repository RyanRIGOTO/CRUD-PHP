<?php
include('conexao.php');

if (!isset($_GET['id'])) {
    echo "ID não fornecido.";
    exit;
}

$id = $_GET['id'];
$mensagem = "";

// Se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $paginas = $_POST['paginas'];

    $stmt = $conn->prepare("UPDATE livro SET titulo=?, autor=?, paginas=? WHERE codlivro=?");
    $stmt->bind_param("ssii", $titulo, $autor, $paginas, $id);

    if ($stmt->execute()) {
        $mensagem = "Livro atualizado com sucesso!";
    } else {
        $mensagem = "Erro ao atualizar o livro.";
    }
}

// Buscar dados do livro
$stmt = $conn->prepare("SELECT * FROM livro WHERE codlivro=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Livro não encontrado.";
    exit;
}

$livro = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Livro</title>
    <style>
        body {
            background: linear-gradient(135deg, #74ebd5, #ACB6E5);
            font-family: sans-serif;
            padding: 40px;
            display: flex;
            justify-content: center;
        }

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
        }

        h2 {
            margin-top: 0;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        button {
            background-color: #0077cc;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .msg {
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 8px;
            background-color: #e6ffe6;
            color: #006600;
        }
    </style>
</head>
<body>
<div class="form-container">
    <h2>Editar Livro</h2>

    <?php if (!empty($mensagem)) echo "<div class='msg'>$mensagem</div>"; ?>

    <form method="POST">
        <label>Título:</label>
        <input type="text" name="titulo" value="<?= htmlspecialchars($livro['titulo']) ?>" required>

        <label>Autor:</label>
        <input type="text" name="autor" value="<?= htmlspecialchars($livro['autor']) ?>" required>

        <label>Páginas:</label>
        <input type="number" name="paginas" value="<?= $livro['paginas'] ?>" required>

        <button type="submit">Salvar Alterações</button>
    </form>
</div>
</body>
</html>
