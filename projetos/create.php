<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$erros = [];
$nome = $descricao = $data_inicio = $data_fim = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = cleanInput($_POST['nome'] ?? '');
    $descricao = cleanInput($_POST['descricao'] ?? '');
    $data_inicio = $_POST['data_inicio'] ?? '';
    $data_fim = $_POST['data_fim'] ?? '';

    if (empty($nome)) $erros['nome'] = 'Nome é obrigatório.';

    if (empty($erros)) {
        $stmt = $pdo->prepare("INSERT INTO projetos (nome, descricao, data_inicio, data_fim) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$nome, $descricao, $data_inicio ?: null, $data_fim ?: null])) {
            header('Location: index.php?msg=' . urlencode('Projeto cadastrado com sucesso!') . '&type=success');
            exit;
        } else {
            $erros['geral'] = 'Erro ao cadastrar projeto.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Novo Projeto</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>
    <div class="container">
        <h1>Novo Projeto</h1>
        <a href="index.php" class="btn">Voltar</a>

        <?php if (!empty($erros['geral'])) echo showMessage($erros['geral'], 'error'); ?>

        <form method="post">
            <div class="form-group">
                <label for="nome">Nome *</label>
                <input type="text" id="nome" name="nome" class="form-control" value="<?= htmlspecialchars($nome) ?>">
                <?php if (isset($erros['nome'])): ?><small style="color:red;"><?= $erros['nome'] ?></small><?php endif; ?>
            </div>
            <div class="form-group">
                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao" class="form-control" rows="3"><?= htmlspecialchars($descricao) ?></textarea>
            </div>
            <div class="form-group">
                <label for="data_inicio">Data de Início</label>
                <input type="date" id="data_inicio" name="data_inicio" class="form-control" value="<?= $data_inicio ?>">
            </div>
            <div class="form-group">
                <label for="data_fim">Data de Término</label>
                <input type="date" id="data_fim" name="data_fim" class="form-control" value="<?= $data_fim ?>">
            </div>
            <div class="form-group">
                <button type="submit" class="btn">Salvar</button>
            </div>
        </form>
    </div>
</body>
</html>