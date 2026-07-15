<?php
require_once 'db.php';

// Handle Create
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $descricao = htmlspecialchars($_POST['descricao'] ?? '');
    $valor = htmlspecialchars($_POST['valor'] ?? '');
    $data = htmlspecialchars($_POST['data'] ?? '');

    $stmt = $pdo->prepare("INSERT INTO expenses (descricao, valor, data) VALUES (?, ?, ?)");
    $stmt->execute([$descricao, $valor, $data]);
    header('Location: index.php');
    exit;
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM expenses WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: index.php');
    exit;
}

// Fetch Items
$stmt = $pdo->query("SELECT * FROM expenses ORDER BY created_at DESC");
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle Edit
$editItem = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM expenses WHERE id = ?");
    $stmt->execute([$editId]);
    $editItem = $stmt->fetch();
}

// Handle Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $id = (int)$_POST['id'];
    $descricao = htmlspecialchars($_POST['descricao'] ?? '');
    $valor = htmlspecialchars($_POST['valor'] ?? '');
    $data = htmlspecialchars($_POST['data'] ?? '');

    $stmt = $pdo->prepare("UPDATE expenses SET descricao = ?, valor = ?, data = ? WHERE id = ?");
    $stmt->execute([$descricao, $valor, $data, $id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controle de Despesas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>
<body>
    <div class="background">
        <div class="blob1"></div>
        <div class="blob2"></div>
    </div>

    <div class="container">
        <header>
            <h1><i class="ph-fill ph-currency-dollar"></i> Controle de Despesas</h1>
            <p>Suas finanças em dia</p>
        </header>

        <section class="form-section glass">
            <?php if ($editItem): ?>
                <h2>Editar Registro</h2>
                <form action="index.php" method="POST">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?= $editItem['id'] ?>">
                    <div class="input-group">
                        <label for="descricao">Descrição</label>
                        <input type="text" id="descricao" name="descricao" value="<?= htmlspecialchars($editItem['descricao']) ?>"  required>
                    </div>
                    <div class="input-group">
                        <label for="valor">Valor (R$)</label>
                        <input type="number" id="valor" name="valor" value="<?= htmlspecialchars($editItem['valor']) ?>" step="0.01" required>
                    </div>
                    <div class="input-group">
                        <label for="data">Data</label>
                        <input type="date" id="data" name="data" value="<?= htmlspecialchars($editItem['data']) ?>"  required>
                    </div>
                    <div class="form-actions">
                        <a href="index.php" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                    </div>
                </form>
            <?php else: ?>
                <h2>Novo Registro</h2>
                <form action="index.php" method="POST">
                    <input type="hidden" name="action" value="create">
                    <div class="input-group">
                        <label for="descricao">Descrição</label>
                        <input type="text" id="descricao" name="descricao" placeholder="Supermercado"  required>
                    </div>
                    <div class="input-group">
                        <label for="valor">Valor (R$)</label>
                        <input type="number" id="valor" name="valor" placeholder="0.00" step="0.01" required>
                    </div>
                    <div class="input-group">
                        <label for="data">Data</label>
                        <input type="date" id="data" name="data" placeholder=""  required>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="ph ph-plus"></i> Adicionar</button>
                </form>
            <?php endif; ?>
        </section>

        <section class="items-section">
            <?php if (empty($items)): ?>
                <div class="empty-state glass">
                    <i class="ph ph-currency-dollar"></i>
                    <p>Nenhum registro encontrado.</p>
                </div>
            <?php else: ?>
                <div class="item-list">
                    <?php foreach ($items as $item): ?>
                        <div class="item-card glass">
                            <div class="item-content">
                                <h3><?= htmlspecialchars($item['descricao']) ?></h3>
                                <p class="item-details">
                                    <span><strong>Valor (R$):</strong> <?= htmlspecialchars($item['valor']) ?></span><br>
                                    <span><strong>Data:</strong> <?= htmlspecialchars($item['data']) ?></span><br>
                                </p>
                            </div>
                            <div class="item-actions">
                                <a href="index.php?edit=<?= $item['id'] ?>" class="btn-icon" title="Editar">
                                    <i class="ph ph-pencil-simple"></i>
                                </a>
                                <a href="index.php?delete=<?= $item['id'] ?>" class="btn-icon delete" title="Excluir" onclick="return confirm('Tem certeza que deseja excluir?');">
                                    <i class="ph ph-trash"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</body>
</html>