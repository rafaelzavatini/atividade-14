<?php
require __DIR__ . '/includes/config.php';
$pdo = get_pdo();

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$msg = isset($_GET['msg']) ? $_GET['msg'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';

$stmt = $pdo->prepare("SELECT * FROM produtos WHERE nome LIKE :q ORDER BY nome");
$search = "%$q%";
$stmt->execute(['q' => $search]);
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php
// Garantir que $msg, $error, $q e $produtos estejam definidos antes do HTML
$msg = isset($msg) ? $msg : '';
$error = isset($error) ? $error : '';
$q = isset($q) ? $q : '';
$produtos = isset($produtos) && is_array($produtos) ? $produtos : [];
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Farmácia Vila Boa - Materiais / Insumos</title>
    <style>
        body{font-family:Arial,Helvetica,sans-serif;margin:20px}
        table{border-collapse:collapse;width:100%}
        th,td{border:1px solid #ddd;padding:8px;text-align:left}
        th{background:#f4f4f4}
        .msg{padding:10px;background:#e7f9e7;border:1px solid #b6e6b6;margin-bottom:10px}
        .err{padding:10px;background:#fde7e7;border:1px solid #f0b6b6;margin-bottom:10px}
        form.inline{display:inline}
        .actions a, .actions form{margin-right:6px}
    </style>
</head>
<body>
    <h1>Farmácia Vila Boa — Materiais / Insumos</h1>
    <?php if ($msg): ?><div class="msg"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
    <?php if ($error): ?><div class="err"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <p><a href="form.php">+ Novo insumo</a></p>
    <form method="get" action="produtos.php" style="margin-bottom:12px">
        <input type="search" name="q" placeholder="Buscar por nome" value="<?php echo htmlspecialchars($q); ?>">
        <button type="submit">Buscar</button>
        <?php if ($q !== ''): ?> <a href="produtos.php">limpar</a><?php endif; ?>
    </form>
    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Quantidade</th>
                <th>Preço (R$)</th>
                <th>Validade</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($produtos) === 0): ?>
                <tr><td colspan="6">Nenhum insumo encontrado.</td></tr>
            <?php else: ?>
                <?php foreach ($produtos as $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['nome']); ?></td>
                        <td><?php echo htmlspecialchars($item['descricao']); ?></td>
                        <td><?php echo (int)$item['quantidade']; ?></td>
                        <td><?php echo number_format((float)$item['preco'], 2, ',', '.'); ?></td>
                        <td><?php echo htmlspecialchars($item['validade']); ?></td>
                        <td class="actions">
                            <a href="form.php?id=<?php echo (int)$item['id']; ?>">Editar</a>
                            <form class="inline" method="post" action="delete.php" onsubmit="return confirm('Confirma exclusão deste insumo?');">
                                <input type="hidden" name="id" value="<?php echo (int)$item['id']; ?>">
                                <button type="submit">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>