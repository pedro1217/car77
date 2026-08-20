<?php
require_once "conexao.php";
require_once "funcoes.php";

$marca = trim($_POST['marca'] ?? "");
$modelo =  trim($_POST['modelo'] ?? "");
$ano = trim($_POST['ano'] ?? "");
$preco = trim($_POST['preco'] ?? "");
$categoria = trim($_POST['categoria'] ?? "");
$quilometragem = trim($_POST['quilometragem'] ?? "");
$status = trim($_POST['status'] ?? "");

if (
    empty($marca) ||
    empty($modelo) ||
    empty($ano) ||
    empty($preco) ||
    empty($categoria) ||
    $quilometragem === "" ||
    empty($status)
) {
    die("Todos os campos são obrigatorios.");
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

$data_cadastro = date("Y-m-d");

$sql = "INSERT INTO veiculos(marca, modelo, ano, preco, categoria, quilometragem, status, data_cadastro)
       VALUES(?, ?, ?, ?, ?, ?, ?, ?)";

$stm = $pdo->prepare($sql);
$stm->execute([
    $marca,
    $modelo,
    $ano,
    $preco,
    $categoria,
    $quilometragem,
    $status,
    $data_cadastro
]);

echo "Veiculo cadastrado com Sucesso!";
echo "<br><br>";
echo '<a href="index.php">Voltar para o inicio</a>';
echo "<br>";
echo '<a href="cadastrar.php">Cadastrar outro veiculo</a>';
