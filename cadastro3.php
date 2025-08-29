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
            flex-direction: column;
            min-height: 100vh;
            padding: 40px 20px;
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

        .lista-livros {
            background-color: white;
            margin-top: 30px;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px;
        }

        .lista-livros h3 {
            margin-top: 0;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            text-align: left;
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        th {
            background-color: #0077cc;
            color: white;
        }
        th, td {
    text-align: left;
    padding: 10px;
    border-bottom: 1px solid #ddd;
    font-size: 12px; /* Adicionado para diminuir 4pt do padrão (~16px) */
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

    <div class="lista-livros">
        <h3>Últimos Livros Cadastrados</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Páginas</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include('conexao.php');

                // Cadastro de livro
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
                }

                // Lista dos últimos 5 livros
                $sql = "SELECT * FROM livro ORDER BY codlivro DESC LIMIT 5";
                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['codlivro'] . "</td>";
                        echo "<td>" . htmlspecialchars($row['titulo']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['autor']) . "</td>";
                        echo "<td>" . $row['paginas'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>Nenhum livro cadastrado ainda.</td></tr>";
                }

                $conn->close();
                ?>
            </tbody>
        </table>
    </div>

    <script>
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

</body>
</html>
