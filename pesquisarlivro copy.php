<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Livros</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #74ebd5, #ACB6E5);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        form {
            background-color: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 15px 25px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
        }

        label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="number"]:focus {
            border-color: #0077cc;
            box-shadow: 0 0 5px rgba(0, 119, 204, 0.4);
            outline: none;
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #0077cc;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #005fa3;
        }

        .message {
            margin-top: 20px;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            display: none;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>

    <form method="POST" action="">
        <label for="titulo">Título:</label>
        <input type="text" name="titulo" placeholder="Digite o Título" required>

        <label for="autor">Nome do Autor:</label>
        <input type="text" name="autor" placeholder="Digite o nome do Autor" required>

        <label for="paginas">Quantidade de Páginas:</label>
        <input type="number" name="paginas" placeholder="Digite quantidade de páginas" required>

        <input type="submit" name="cadastrar" value="Cadastrar">

        <div class="message success" id="successMessage">Livro cadastrado com sucesso!</div>
        <div class="message error" id="errorMessage">Erro ao cadastrar o livro. Tente novamente.</div>
    </form>

    <script>
        // Mostra mensagem por alguns segundos
        function showMessage(type) {
            const success = document.getElementById("successMessage");
            const error = document.getElementById("errorMessage");

            if (type === "success") {
                success.style.display = "block";
                error.style.display = "none";
            } else if (type === "error") {
                error.style.display = "block";
                success.style.display = "none";
            }

            setTimeout(() => {
                success.style.display = "none";
                error.style.display = "none";
            }, 4000);
        }
    </script>

    <?php
    include('conexao.php');

    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['cadastrar'])) {
        $titulo = $_POST['titulo'];
        $autor = $_POST['autor'];
        $paginas = $_POST['paginas'];

        if (!empty($titulo) && !empty($autor) && !empty($paginas)) {
            $stmt = $conn->prepare("INSERT INTO livro (titulo, autor, paginas) VALUES (?, ?, ?)");
            $stmt->bind_param("ssi", $titulo, $autor, $paginas);

            if ($stmt->execute()) {
                echo "<script>showMessage('success');</script>";
            } else {
                echo "<script>showMessage('error');</script>";
            }

            $stmt->close();
        } else {
            echo "<script>showMessage('error');</script>";
        }

        $conn->close();
    }
    ?>

</body>
</html>
