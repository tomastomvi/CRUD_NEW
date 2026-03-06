<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Paginação
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 5;
$offset = ($page - 1) * $limit;

// Total de funcionários
$totalStmt = $pdo->query("SELECT COUNT(*) FROM funcionarios");
$total = $totalStmt->fetchColumn();
$totalPages = ceil($total / $limit);

// Buscar funcionários com paginação
$stmt = $pdo->prepare("SELECT * FROM funcionarios ORDER BY id DESC LIMIT :limit OFFSET :offset");
$stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
$stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$funcionarios = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Funcionários</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>
    <div class="container">
        <h1>Funcionários</h1>
        <div class="text-right mb-3">
            <a href="create.php" class="btn">Novo Funcionário</a>
            <a href="../projetos/index.php" class="btn">Gerenciar Projetos</a>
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
                    <th>Email</th>
                    <th>Cargo</th>
                    <th>Data Contratação</th>
                    <th>Projetos Alocados</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($funcionarios as $func): ?>
                    <?php
                    // Buscar projetos do funcionário
                    $projStmt = $pdo->prepare("
                        SELECT p.nome FROM projetos p
                        JOIN funcionario_projeto fp ON fp.projeto_id = p.id
                        WHERE fp.funcionario_id = ?
                    ");
                    $projStmt->execute([$func['id']]);
                    $projetos = $projStmt->fetchAll(PDO::FETCH_COLUMN);
                    ?>
                    <tr>
                        <td><?= $func['id'] ?></td>
                        <td><?= htmlspecialchars($func['nome']) ?></td>
                        <td><?= htmlspecialchars($func['email']) ?></td>
                        <td><?= htmlspecialchars($func['cargo']) ?></td>
                        <td><?= formatDate($func['data_contratacao']) ?></td>
                        <td>
                            <?php if (count($projetos) > 0): ?>
                                <ul style="margin:0; padding-left:20px;">
                                    <?php foreach ($projetos as $proj): ?>
                                        <li><?= htmlspecialchars($proj) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <em>Nenhum projeto</em>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="edit.php?id=<?= $func['id'] ?>" class="btn btn-warning">Editar</a>
                            <a href="delete.php?id=<?= $func['id'] ?>" class="btn btn-danger" onclick="return confirm('Tem certeza?')">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($funcionarios)): ?>
                    <tr><td colspan="7">Nenhum funcionário cadastrado.</td></tr>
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