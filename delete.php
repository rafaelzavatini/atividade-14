<?php

require __DIR__ . '/includes/config.php';
$mysqli = get_mysqli();

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($id) {
    $stmt = $mysqli->prepare("DELETE FROM produtos WHERE id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    header('Location: index.php?msg=Insumo excluído com sucesso!');
} else {
    header('Location: index.php?error=ID inválido.');
}
exit;