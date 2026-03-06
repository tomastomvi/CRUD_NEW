<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Paginação
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 5;
$offset = ($page - 1) * $limit;

$totalStmt = $pdo->query("SELECT COUNT(*) FROM projetos");
$total = $totalStmt->fetchColumn();
$totalPages = ceil($total / $limit);

$stmt = $pdo->prepare("SELECT * FROM projetos ORDER BY id DESC LIMIT :limit OFFSET :offset");
$stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
$stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$projetos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Projetos</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>
    <div class="container">
        <h1>Projetos</h1>
        <div class="text-right mb-3">
            <a href="create.php" class="btn">Novo Projeto</a>
            <a href="../funcionarios/index.php" class="btn">Gerenciar Funcionários</a>
            <a href="../index.php" class="btn">Início</a>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <?php echo showMessage(urldecode($_GET['msg']), $_GET['type'] ?? 'success'); ?>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Data Início</th>
                    <th>Data Fim</th>
                    <th>Funcionários Alocados</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($projetos as $proj): ?>
                    <?php
                    // Buscar funcionários alocados no projeto
                    $funcStmt = $pdo->prepare("
                        SELECT f.nome FROM funcionarios f
                        JOIN funcionario_projeto fp ON fp.funcionario_id = f.id
                        WHERE fp.projeto_id = ?
                    ");
                    $funcStmt->execute([$proj['id']]);
                    $funcs = $funcStmt->fetchAll(PDO::FETCH_COLUMN);
                    ?>
                    <tr>
                        <td><?= $proj['id'] ?></td>
                        <td><?= htmlspecialchars($proj['nome']) ?></td>
                        <td><?= nl2br(htmlspecialchars($proj['descricao'])) ?></td>
                        <td><?= formatDate($proj['data_inicio']) ?></td>
                        <td><?= $proj['data_fim'] ? formatDate($proj['data_fim']) : 'Em andamento' ?></td>
                        <td>
                            <?php if (count($funcs) > 0): ?>
                                <ul style="margin:0; padding-left:20px;">
                                    <?php foreach ($funcs as $func): ?>
                                        <li><?= htmlspecialchars($func) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <em>Nenhum funcionário</em>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="edit.php?id=<?= $proj['id'] ?>" class="btn btn-warning">Editar</a>
                            <a href="delete.php?id=<?= $proj['id'] ?>" class="btn btn-danger" onclick="return confirm('Tem certeza?')">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($projetos)): ?>
                    <tr><td colspan="7">Nenhum projeto cadastrado.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Paginação -->
        <?php if ($totalPages > 1): ?>
            <ul class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="<?= ($i == $page) ? 'active' : '' ?>">
                        <?php if ($i == $page): ?>
                            <span><?= $i ?></span>
                        <?php else: ?>
                            <a href="?page=<?= $i ?>"><?= $i ?></a>
                        <?php endif; ?>
                    </li>
                <?php endfor; ?>
            </ul>
        <?php endif; ?>
    </div>
</body>
</html>