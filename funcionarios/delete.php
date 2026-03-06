<?php
require_once '../includes/config.php';

$id = $_GET['id'] ?? 0;

if ($id) {
    // A exclusão em cascata (ON DELETE CASCADE) remove automaticamente as alocações
    $stmt = $pdo->prepare("DELETE FROM funcionarios WHERE id = ?");
    if ($stmt->execute([$id])) {
        header('Location: index.php?msg=' . urlencode('Funcionário excluído com sucesso!') . '&type=success');
    } else {
        header('Location: index.php?msg=' . urlencode('Erro ao excluir funcionário') . '&type=error');
    }
} else {
    header('Location: index.php');
}
exit;