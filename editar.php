<?php

require_once "conexao.php";

$id = $_GET["id"] ?? "";

if (!is_numeric($id)) {
    die("ID inválido.");
}

// Buscar o veículo
$sql = "SELECT * FROM veiculos WHERE id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$veiculo = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$veiculo) {
    die("Veículo não encontrado.");
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Editar Veículo</title>
</head>

<body>

    <h1>Editar Veículo</h1>

    <form action="atualizar.php" method="POST">

        
        <input type="hidden" name="id"
               value="<?= htmlspecialchars($veiculo["id"]) ?>">

        <label>Marca:</label><br>
        <input type="text" name="marca"
               value="<?= htmlspecialchars($veiculo["marca"]) ?>"
               required>

        <br><br>

        <label>Modelo:</label><br>
        <input type="text" name="modelo"
               value="<?= htmlspecialchars($veiculo["modelo"]) ?>"
               required>

        <br><br>

        <label>Ano:</label><br>
        <input type="number" name="ano"
               value="<?= htmlspecialchars($veiculo["ano"]) ?>"
               required>

        <br><br>

        <label>Preço:</label><br>
        <input type="number" name="preco"
               step="0.01"
               value="<?= htmlspecialchars($veiculo["preco"]) ?>"
               required>

        <br><br>

        <label>Categoria:</label><br>
        <select name="categoria" required>

            <option value="Sedan"
                <?= $veiculo["categoria"] == "Sedan" ? "selected" : "" ?>>
                Sedan
            </option>

            <option value="SUV"
                <?= $veiculo["categoria"] == "SUV" ? "selected" : "" ?>>
                SUV
            </option>

            <option value="Hatch"
                <?= $veiculo["categoria"] == "Hatch" ? "selected" : "" ?>>
                Hatch
            </option>

            <option value="Pickup"
                <?= $veiculo["categoria"] == "Pickup" ? "selected" : "" ?>>
                Pickup
            </option>

        </select>

        <br><br>

        <label>Quilometragem:</label><br>
        <input type="number" name="quilometragem"
               min="0"
               value="<?= htmlspecialchars($veiculo["quilometragem"]) ?>"
               required>

        <br><br>

        <label>Status:</label><br>
        <select name="status" required>

            <option value="Disponível"
                <?= $veiculo["status"] == "Disponível" ? "selected" : "" ?>>
                Disponível
            </option>

            <option value="Vendido"
                <?= $veiculo["status"] == "Vendido" ? "selected" : "" ?>>
                Vendido
            </option>

            <option value="Reservado"
                <?= $veiculo["status"] == "Reservado" ? "selected" : "" ?>>
                Reservado
            </option>

        </select>

        <br><br>

        <button type="submit">
            Atualizar Veículo
        </button>

    </form>

    <br>

    <a href="listar.php">Voltar para a lista</a>

</body>

</html>