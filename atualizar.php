<?php

require_once "conexao.php";
require_once "funcoes.php";

$id = $_POST["id"] ?? "";
$marca = trim($_POST["marca"] ?? "");
$modelo = trim($_POST["modelo"] ?? "");
$ano = $_POST["ano"] ?? "";
$preco = $_POST["preco"] ?? "";
$categoria = $_POST["categoria"] ?? "";
$quilometragem = $_POST["quilometragem"] ?? "";
$status = $_POST["status"] ?? "";


if (!is_numeric($id)) {
    die("ID inválido.");
}


if (
    empty($marca) ||
    empty($modelo) ||
    empty($ano) ||
    empty($preco) ||
    empty($categoria) ||
    $quilometragem === "" ||
    empty($status)
) {
    die("Todos os campos são obrigatórios.");
}

if(!validarCategoria($categoria)){
    die("Categoria invalida.");
}

if(!validarStatus($status)){
    die("Status invalido.");
}

if(!validarAno($ano)){
    die("Ano invalido.");
}

if(!validarPreco($preco)){
    die("Preço invalido.");
}

if(!validarQuilometragem($quilometragem)){
    die("Quilometragem invalida.");
}

$sql = "UPDATE veiculos SET
        marca = ?,
        modelo = ?,
        ano = ?,
        preco = ?,
        categoria = ?,
        quilometragem = ?,
        status = ?
        WHERE id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    $marca,
    $modelo,
    $ano,
    $preco,
    $categoria,
    $quilometragem,
    $status,
    $id
]);

echo "Veículo atualizado com sucesso!";

echo "<br><br>";

echo '<a href="listar.php">Voltar para a lista de veículos</a>';