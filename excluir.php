<?php

require_once "conexao.php";

$id = $_POST["id"] ?? "";

if (!is_numeric($id)) {
    die("ID inválido.");
}

$sql = "DELETE FROM veiculos WHERE id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

header("Location: listar.php");
exit;

