<?php
include("conexao.php");

$sql = "SELECT * FROM filmes";
$sql2 = "SELECT * FROM categorias";
$stmt = $pdo->prepare($sql);
$result = $stmt->execute();

$stmt2 = $pdo->prepare($sql2);
$result2 = $stmt2->execute();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <!-- Google fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">
    <!-- Google fonts -->

    <link rel="stylesheet" href="../read.css">

</head>

<body>
    <h2>Lista de Filmes</h2>

    <table border="1" cellpadding="10">

        <tr>
            <th>ID</th>
            <th>Titulo</th>
            <th>Diretor</th>
            <th>Duração minutos</th>
            <th>Ano lançamento</th>
            <th>Ações</th>
        </tr>


        <?php
        $linhas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($linhas as $row) { ?>

            <tr>

                <td><?php echo $row['id_filmes']; ?></td>
                <td><?php echo $row['titulo']; ?></td>
                <td><?php echo $row['diretor']; ?></td>
                <td><?php echo $row['duracao_minutos']; ?></td>
                <td><?php echo $row['ano_lancamento']; ?></td>

                <td>

                    <a href="edit.php?id=<?php echo $row['id_filmes']; ?>">
                        Editar
                    </a>

                    |

                    <a href="delete.php?id=<?php echo $row['id_filmes']; ?>">
                        Excluir
                    </a>

                </td>

            </tr>

        <?php } ?>

    </table>

    <table border="1" cellpadding="10">

        <tr>
            <th>ID</th>
            <th>Categoria</th>
            <th>Faixa Etaria</th>
            <th>Ações</th>
        </tr>


        <?php 
            $linhas = $stmt2->fetchAll();
            foreach ($linhas as $row2): ?>
                <tr>
                    <td><?php echo $row2['id_categoria']; ?></td>
                    <td><?php echo $row2['nome_categoria']; ?></td>
                    <td><?php echo $row2['faixa_etaria']; ?></td>

                    <td>
                        <a href="edit.php?id=<?php echo $row2['id_categoria']; ?>">
                            Editar
                        </a>
                        |
                        <a href="delete.php?id=<?php echo $row2['id_categoria']; ?>">
                            Excluir
                        </a>
                    </td>
                </tr>
        <?php endforeach; ?>

    </table>
</body>

</html>