<?php
require_once '../includes/config.php';

$id = $_GET['id'] ?? 0;

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM projetos WHERE id = ?");
    if ($stmt->execute([$id])) {
        header('Location: index.php?msg=' . urlencode('Projeto excluído com sucesso!') . '&type=success');
    } else {
        header('Location: index.php?msg=' . urlencode('Erro ao excluir projeto') . '&type=error');
    }
} else {
    header('Location: index.php');
}
exit;