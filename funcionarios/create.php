<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$projetos = $pdo->query("SELECT * FROM projetos ORDER BY nome")->fetchAll();

$erros = [];
$nome = $email = $cargo = $data_contratacao = '';
$projetosSelecionados = [];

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
        // Verificar se email já existe
        $check = $pdo->prepare("SELECT id FROM funcionarios WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) $erros['email'] = 'Email já cadastrado.';
    }

    if (empty($erros)) {
        try {
            $pdo->beginTransaction();

            // Inserir funcionário
            $stmt = $pdo->prepare("INSERT INTO funcionarios (nome, email, cargo, data_contratacao) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nome, $email, $cargo, $data_contratacao ?: null]);
            $funcId = $pdo->lastInsertId();

            // Inserir alocações em projetos
            if (!empty($projetosSelecionados)) {
                $insertAloc = $pdo->prepare("INSERT INTO funcionario_projeto (funcionario_id, projeto_id) VALUES (?, ?)");
                foreach ($projetosSelecionados as $projId) {
                    $insertAloc->execute([$funcId, $projId]);
                }
            }

            $pdo->commit();
            header('Location: index.php?msg=' . urlencode('Funcionário cadastrado com sucesso!') . '&type=success');
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $erros['geral'] = 'Erro ao cadastrar: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Novo Funcionário</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>
    <div class="container">
        <h1>Novo Funcionário</h1>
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
                <label>Projetos (alocar este funcionário)</label>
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
                <button type="submit" class="btn">Salvar</button>
            </div>
        </form>
    </div>
</body>
</html>