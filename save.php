<?php

require __DIR__ . '/includes/config.php';
$mysqli = get_mysqli();

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$nome = trim($_POST['nome'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$quantidade = isset($_POST['quantidade']) ? (int)$_POST['quantidade'] : 0;
$preco = isset($_POST['preco']) ? (float)$_POST['preco'] : 0;
$validade = $_POST['validade'] ?? null;

if ($nome === '' || $quantidade < 0 || $preco < 0) {
    header('Location: form.php?error=Preencha todos os campos corretamente.');
    exit;
}

if ($id) {
    $stmt = $mysqli->prepare("UPDATE produtos SET nome=?, descricao=?, quantidade=?, preco=?, validade=? WHERE id=?");
    $stmt->bind_param('ssidsi', $nome, $descricao, $quantidade, $preco, $validade, $id);
    $stmt->execute();
    $stmt->close();
    header('Location: index.php?msg=Insumo atualizado com sucesso!');
} else {
    $stmt = $mysqli->prepare("INSERT INTO produtos (nome, descricao, quantidade, preco, validade) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param('ssids', $nome, $descricao, $quantidade, $preco, $validade);
    $stmt->execute();
    $stmt->close();
    header('Location: index.php?msg=Insumo cadastrado com sucesso!');
}
exit;