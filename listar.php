<?php

require_once "conexao.php";

$sql = "SELECT * FROM veiculos ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$veiculos = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Veículos cadastrados</title>
</head>

<body>

    <h1>Veículos cadastrados</h1>

    <a href="cadastrar.php">
        <button>Cadastrar novo veículo</button>
    </a>

    <br><br>

    <?php if (count($veiculos) > 0): ?>

        <table border="1" cellpadding="8">

            <tr>
                <th>ID</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Ano</th>
                <th>Preço</th>
                <th>Categoria</th>
                <th>Quilometragem</th>
                <th>Status</th>
                <th>Data de cadastro</th>
                <th>Ações</th>
            </tr>

            <?php foreach ($veiculos as $veiculo): ?>

                <tr>

                    <td>
                        <?= htmlspecialchars($veiculo["id"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($veiculo["marca"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($veiculo["modelo"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($veiculo["ano"]) ?>
                    </td>

                    <td>
                        R$ <?= number_format($veiculo["preco"], 2, ",", ".") ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($veiculo["categoria"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($veiculo["quilometragem"]) ?> km
                    </td>

                    <td>
                        <?= htmlspecialchars($veiculo["status"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($veiculo["data_cadastro"]) ?>
                    </td>

                    <td>
                        <a href="editar.php?id=<?= $veiculo["id"] ?>">
                            Editar
                        </a>

                        |

                        <a href="excluir.php?id=<?= $veiculo["id"] ?>"
   onclick="return confirm('Tem certeza que deseja excluir este veículo?')">
    Excluir
</a>
                    </td>

                </tr>

            <?php endforeach; ?>

        </table>

    <?php else: ?>

        <p>Nenhum veículo cadastrado.</p>

    <?php endif; ?>

    <br>

    <a href="index.php">Voltar para o início</a>

</body>

</html>