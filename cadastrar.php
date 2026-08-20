
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Veículo</title>
</head>

<body>

    <h1>Cadastrar Veículo</h1>

    <form action="salvar.php" method="POST">

        <label>Marca:</label><br>
        <input type="text" name="marca" required>

        <br><br>

        <label>Modelo:</label><br>
        <input type="text" name="modelo" required>

        <br><br>

        <label>Ano:</label><br>
        <input type="number" name="ano" min="1900" required>

        <br><br>

        <label>Preço:</label><br>
        <input type="number" name="preco" step="0.01" min="0.01" required>

        <br><br>

        <label>Categoria:</label><br>
        <select name="categoria" required>
            <option value="">Selecione</option>
            <option value="Sedan">Sedan</option>
            <option value="SUV">SUV</option>
            <option value="Hatch">Hatch</option>
            <option value="Pickup">Pickup</option>
        </select>

        <br><br>

        <label>Quilometragem:</label><br>
        <input type="number" name="quilometragem" min="0" required>

        <br><br>

        <label>Status:</label><br>
        <select name="status" required>
            <option value="">Selecione</option>
            <option value="Disponível">Disponível</option>
            <option value="Vendido">Vendido</option>
            <option value="Reservado">Reservado</option>
        </select>

        <br><br>

        <button type="submit">Cadastrar Veículo</button>

    </form>

    <br>

    <a href="index.php">Voltar</a>

</body>
</html>