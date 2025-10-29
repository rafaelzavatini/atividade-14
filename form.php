<?php

require __DIR__ . '/includes/config.php';
$mysqli = get_mysqli();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$nome = $descricao = $preco = $quantidade = $validade = '';
$msg = $error = '';

if ($id) {
    $stmt = $mysqli->prepare("SELECT * FROM produtos WHERE id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $nome = $row['nome'];
        $descricao = $row['descricao'];
        $preco = $row['preco'];
        $quantidade = $row['quantidade'];
        $validade = $row['validade'];
    }
    $stmt->close();
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title><?php echo $id ? 'Editar' : 'Novo'; ?> Insumo</title>
    <style>
        body{font-family:Arial,Helvetica,sans-serif;margin:20px;}
        form{max-width:400px;margin:auto;}
        label{display:block;margin-top:10px;}
        input,textarea{width:100%;padding:8px;}
        button{margin-top:12px;}
        .msg{padding:10px;background:#e7f9e7;border:1px solid #b6e6b6;margin-bottom:10px;}
        .err{padding:10px;background:#fde7e7;border:1px solid #f0b6b6;margin-bottom:10px;}
    </style>
</head>
<body>
    <h2><?php echo $id ? 'Editar' : 'Novo'; ?> Insumo</h2>
    <form method="post" action="save.php">
        <?php if ($msg): ?><div class="msg"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
        <?php if ($error): ?><div class="err"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        <input type="hidden" name="id" value="<?php echo (int)$id; ?>">
        <label>Nome:<input type="text" name="nome" required value="<?php echo htmlspecialchars($nome); ?>"></label>
        <label>Descrição:<textarea name="descricao"><?php echo htmlspecialchars($descricao); ?></textarea></label>
        <label>Quantidade:<input type="number" name="quantidade" min="0" required value="<?php echo htmlspecialchars($quantidade); ?>"></label>
        <label>Preço (R$):<input type="number" name="preco" min="0" step="0.01" required value="<?php echo htmlspecialchars($preco); ?>"></label>
        <label>Validade:<input type="date" name="validade" value="<?php echo htmlspecialchars($validade); ?>"></label>
        <button type="submit"><?php echo $id ? 'Salvar' : 'Cadastrar'; ?></button>
        <a href="index.php">Voltar</a>
    </form>
</body>
</html>