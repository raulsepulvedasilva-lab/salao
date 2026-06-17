<?php
// clientes.php
// GitHub Copilot

// --- CONFIGURAÇÃO DO BANCO (ajuste conforme necessário) ---
$dsn = 'mysql:host=localhost;dbname=salao;charset=utf8mb4';
$dbUser = 'root';
$dbPass = 'escola';

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (Exception $e) {
    die("Erro ao conectar ao banco: " . htmlspecialchars($e->getMessage()));
}

// --- CRIAR A TABELA SE NÃO EXISTIR ---
$pdo->exec("
    CREATE TABLE IF NOT EXISTS clients (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(150) NOT NULL,
        email VARCHAR(150),
        phone VARCHAR(50),
        active TINYINT(1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

// --- TRATAMENTO DE AÇÕES (create, update, toggle, delete) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');

        if ($name !== '') {
            $stmt = $pdo->prepare("INSERT INTO clients (name, email, phone) VALUES (:name, :email, :phone)");
            $stmt->execute([':name' => $name, ':email' => $email, ':phone' => $phone]);
        }
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }

    if ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');

        if ($id > 0 && $name !== '') {
            $stmt = $pdo->prepare("UPDATE clients SET name = :name, email = :email, phone = :phone WHERE id = :id");
            $stmt->execute([':name' => $name, ':email' => $email, ':phone' => $phone, ':id' => $id]);
        }
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }

    if ($action === 'toggle') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE clients SET active = 1 - active WHERE id = :id");
            $stmt->execute([':id' => $id]);
        }
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare("DELETE FROM clients WHERE id = :id");
            $stmt->execute([':id' => $id]);
        }
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}

// --- BUSCAR CLIENTES ---
$stmt = $pdo->query("SELECT * FROM clients ORDER BY created_at DESC");
$clients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Clientes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Clientes</h1>
        <!-- Botão que abre o modal de criar -->
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#clientModal" id="btnNew">
            Adicionar Cliente
        </button>
    </div>

    <!-- Tabela de clientes -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nome</th>
                            <th>Email</th>
                            <th>Telefone</th>
                            <th>Ativo</th>
                            <th style="width: 240px;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($clients) === 0): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4">Nenhum cliente cadastrado.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($clients as $c): ?>
                                <tr>
                                    <td><?= htmlspecialchars($c['id']) ?></td>
                                    <td><?= htmlspecialchars($c['name']) ?></td>
                                    <td><?= htmlspecialchars($c['email']) ?></td>
                                    <td><?= htmlspecialchars($c['phone']) ?></td>
                                    <td>
                                        <?php if ($c['active']): ?>
                                            <span class="badge bg-success">Ativo</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Inativo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <!-- Alterar (toggle active) -->
                                        <form method="post" class="d-inline">
                                            <input type="hidden" name="action" value="toggle">
                                            <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                            <button class="btn btn-sm btn-outline-info" title="Alterar status">
                                                Alterar
                                            </button>
                                        </form>

                                        <!-- Editar (abre modal preenchido) -->
                                        <button
                                            class="btn btn-sm btn-outline-primary btn-edit"
                                            data-id="<?= (int)$c['id'] ?>"
                                            data-name="<?= htmlspecialchars($c['name'], ENT_QUOTES) ?>"
                                            data-email="<?= htmlspecialchars($c['email'], ENT_QUOTES) ?>"
                                            data-phone="<?= htmlspecialchars($c['phone'], ENT_QUOTES) ?>"
                                            title="Editar">
                                            Editar
                                        </button>

                                        <!-- Deletar -->
                                        <form method="post" class="d-inline" onsubmit="return confirm('Deseja realmente deletar este cliente?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                            <button class="btn btn-sm btn-outline-danger" title="Deletar">
                                                Deletar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal (usado para criar e editar) -->
<div class="modal fade" id="clientModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" method="post" id="clientForm">
            <div class="modal-header">
                <h5 class="modal-title" id="clientModalTitle">Novo Cliente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="action" id="formAction" value="create">
                <input type="hidden" name="id" id="clientId" value="0">

                <div class="mb-3">
                    <label class="form-label">Nome</label>
                    <input type="text" name="name" id="clientName" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" id="clientEmail" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Telefone</label>
                    <input type="text" name="phone" id="clientPhone" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                <button type="submit" class="btn btn-primary" id="saveBtn">Salvar</button>
            </div>
        </form>
    </div>
</div>

<!-- Bootstrap 5 JS (requires Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Script para abrir modal no modo "Novo" ou "Editar"
(function() {
    var clientModal = new bootstrap.Modal(document.getElementById('clientModal'));
    var btnNew = document.getElementById('btnNew');
    var formAction = document.getElementById('formAction');
    var clientId = document.getElementById('clientId');
    var clientName = document.getElementById('clientName');
    var clientEmail = document.getElementById('clientEmail');
    var clientPhone = document.getElementById('clientPhone');
    var clientModalTitle = document.getElementById('clientModalTitle');

    // Abrir modal para novo
    btnNew.addEventListener('click', function() {
        formAction.value = 'create';
        clientId.value = '0';
        clientName.value = '';
        clientEmail.value = '';
        clientPhone.value = '';
        clientModalTitle.textContent = 'Novo Cliente';
    });

    // Botões editar
    Array.from(document.getElementsByClassName('btn-edit')).forEach(function(btn) {
        btn.addEventListener('click', function() {
            var id = this.getAttribute('data-id');
            var name = this.getAttribute('data-name');
            var email = this.getAttribute('data-email');
            var phone = this.getAttribute('data-phone');

            formAction.value = 'update';
            clientId.value = id;
            clientName.value = name;
            clientEmail.value = email;
            clientPhone.value = phone;
            clientModalTitle.textContent = 'Editar Cliente';
            clientModal.show();
        });
    });
})();
</script>
</body>
</html>