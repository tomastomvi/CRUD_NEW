<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$id = $_GET['id'] ?? 0;
if (!$id) {
    header('Location: index.php');
    exit;
}

// Buscar dados do funcionário
$funcStmt = $pdo->prepare("SELECT * FROM funcionarios WHERE id = ?");
$funcStmt->execute([$id]);
$func = $funcStmt->fetch();

if (!$func) {
    header('Location: index.php?msg=' . urlencode('Funcionário não encontrado') . '&type=error');
    exit;
}

// Buscar todos os projetos
$projetos = $pdo->query("SELECT * FROM projetos ORDER BY nome")->fetchAll();

// Buscar projetos já alocados para este funcionário
$alocStmt = $pdo->prepare("SELECT projeto_id FROM funcionario_projeto WHERE funcionario_id = ?");
$alocStmt->execute([$id]);
$projetosAlocados = $alocStmt->fetchAll(PDO::FETCH_COLUMN);

$erros = [];
$nome = $func['nome'];
$email = $func['email'];
$cargo = $func['cargo'];
$data_contratacao = $func['data_contratacao'];
$projetosSelecionados = $projetosAlocados;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = cleanInput($_POST['nome'] ?? '');
    $email = cleanInput($_POST['email'] ?? '');
    $cargo = cleanInput($_POST['cargo'] ?? '');
    $data_contratacao = $_POST['data_contratacao'] ?? '';
    $projetosSelecionados = $_POST['projetos'] ?? [];

    // Validações
    if (empty($nome)) $erros['nome'] = 'Nome é obrigatório.';
    if (empty($email)) $erros['email'] = 'Email é obrigatório.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erros['email'] = 'Email inválido.';
    else {
        // Verificar se email já existe para outro funcionário
        $check = $pdo->prepare("SELECT id FROM funcionarios WHERE email = ? AND id != ?");
        $check->execute([$email, $id]);
        if ($check->fetch()) $erros['email'] = 'Email já cadastrado para outro funcionário.';
    }

    if (empty($erros)) {
        try {
            $pdo->beginTransaction();

            // Atualizar funcionário
            $stmt = $pdo->prepare("UPDATE funcionarios SET nome = ?, email = ?, cargo = ?, data_contratacao = ? WHERE id = ?");
            $stmt->execute([$nome, $email, $cargo, $data_contratacao ?: null, $id]);

            // Atualizar alocações: remover todas e inserir as novas
            $pdo->prepare("DELETE FROM funcionario_projeto WHERE funcionario_id = ?")->execute([$id]);

            if (!empty($projetosSelecionados)) {
                $insertAloc = $pdo->prepare("INSERT INTO funcionario_projeto (funcionario_id, projeto_id) VALUES (?, ?)");
                foreach ($projetosSelecionados as $projId) {
                    $insertAloc->execute([$id, $projId]);
                }
            }

            $pdo->commit();
            header('Location: index.php?msg=' . urlencode('Funcionário atualizado com sucesso!') . '&type=success');
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $erros['geral'] = 'Erro ao atualizar: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Editar Funcionário</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>
    <div class="container">
        <h1>Editar Funcionário</h1>
        <a href="index.php" class="btn">Voltar</a>

        <?php if (!empty($erros['geral'])) echo showMessage($erros['geral'], 'error'); ?>

        <form method="post">
            <div class="form-group">
                <label for="nome">Nome *</label>
                <input type="text" id="nome" name="nome" class="form-control" value="<?= htmlspecialchars($nome) ?>">
                <?php if (isset($erros['nome'])): ?><small style="color:red;"><?= $erros['nome'] ?></small><?php endif; ?>
            </div>
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($email) ?>">
                <?php if (isset($erros['email'])): ?><small style="color:red;"><?= $erros['email'] ?></small><?php endif; ?>
            </div>
            <div class="form-group">
                <label for="cargo">Cargo</label>
                <input type="text" id="cargo" name="cargo" class="form-control" value="<?= htmlspecialchars($cargo) ?>">
            </div>
            <div class="form-group">
                <label for="data_contratacao">Data de Contratação</label>
                <input type="date" id="data_contratacao" name="data_contratacao" class="form-control" value="<?= $data_contratacao ?>">
            </div>
            <div class="form-group">
                <label>Projetos alocados</label>
                <div class="checkbox-group">
                    <?php foreach ($projetos as $proj): ?>
                        <div class="checkbox-item">
                            <input type="checkbox" name="projetos[]" value="<?= $proj['id'] ?>" 
                                <?= in_array($proj['id'], $projetosSelecionados) ? 'checked' : '' ?>>
                            <?= htmlspecialchars($proj['nome']) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="form-group">
                <button type="submit" class="btn">Atualizar</button>
            </div>
        </form>
    </div>
</body>
</html>