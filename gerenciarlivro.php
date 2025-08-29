<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesquisar Livros</title>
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

        .container {
            background-color: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 15px 25px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 700px;
        }

        h2 {
            margin-top: 0;
            text-align: center;
            color: #333;
        }

        form {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        input[type="text"] {
            flex: 1;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus {
            border-color: #0077cc;
            box-shadow: 0 0 5px rgba(0, 119, 204, 0.4);
            outline: none;
        }

        button {
            padding: 10px 20px;
            background-color: #0077cc;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #005fa3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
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

        .no-results {
            text-align: center;
            color: #666;
            padding: 10px;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .action-icon {
            text-decoration: none;
            font-size: 16px;
            padding: 6px 8px;
            border-radius: 5px;
            color: white;
            display: inline-block;
        }

        .edit {
            background-color: #28a745;
        }

        .edit:hover {
            background-color: #1e7e34;
        }

        .delete {
            background-color: #dc3545;
        }

        .delete:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Pesquisar Livros</h2>

    <form method="GET" action="">
        <input type="text" name="busca" placeholder="Digite o título ou autor" value="<?php echo isset($_GET['busca']) ? htmlspecialchars($_GET['busca']) : ''; ?>">
        <button type="submit">Buscar</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Páginas</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include('conexao.php');

            if (isset($_GET['busca']) && !empty(trim($_GET['busca']))) {
                $busca = "%" . $_GET['busca'] . "%";
                $stmt = $conn->prepare("SELECT * FROM livro WHERE titulo LIKE ? OR autor LIKE ? ORDER BY codlivro DESC");
                $stmt->bind_param("ss", $busca, $busca);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['codlivro'] . "</td>";
                        echo "<td>" . htmlspecialchars($row['titulo']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['autor']) . "</td>";
                        echo "<td>" . $row['paginas'] . "</td>";
                        echo "<td class='actions'>
                                <a href='editar.php?id=" . $row['codlivro'] . "' class='action-icon edit'>✏️</a>
                                <a href='excluir.php?id=" . $row['codlivro'] . "' class='action-icon delete' onclick=\"return confirm('Tem certeza que deseja excluir este livro?')\">🗑️</a>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' class='no-results'>Nenhum resultado encontrado.</td></tr>";
                }

                $stmt->close();
            } else {
                echo "<tr><td colspan='5' class='no-results'>Digite algo para pesquisar.</td></tr>";
            }

            $conn->close();
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
