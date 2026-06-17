<?php
// Define um valor padrao para evitar aviso de variavel indefinida.
$mensagem = "Configuracao nao carregada.";


// Usa caminho absoluto para funcionar em qualquer diretório atual de execucao.
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head> <meta charset="UTF-8">
<title>Home - Salão</title>
 <style>
body { font-family: Arial,
sans-serif;
text-align: center;
margin-top: 50px;
background-color: #f9f9f9; }
.status { display: inline-block;
padding: 15px 30px;
background-color: #e0f2f1;
color: #00796b;
border: 1px solid #b2dfdb;
border-radius: 5px; font-size: 20px; }
</style>
</head>
<body>
<?php
// Marca automaticamente o item de menu correspondente à página atual.
$currentPath = '/' . basename($_SERVER['PHP_SELF']);
?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var current = '<?php echo $currentPath; ?>';
    document.querySelectorAll('a.nav-link').forEach(function(link) {
        var href = link.getAttribute('href') || '';
        if (href === current || href === current.substring(1)) {
            link.classList.add('active');
            var item = link.closest('.nav-item');
            if (item) item.classList.add('active');
        }
    });
});
</script>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="#">Salão</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Alternar navegação">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="clientes.php">Clientes</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Espaçamento antes do conteúdo -->
    <div class="container mt-4"></div>

    <!-- Bootstrap 5 JS bundle (inclui Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<div class="status"> <?php echo $mensagem ?? "Mensagem indisponivel."; ?> </div>
</body>
</html>
<?php
// Define um valor padrao para evitar aviso de variavel indefinida.
$mensagem = "Configuracao nao carregada.";


// Usa caminho absoluto para funcionar em qualquer diretório atual de execucao.
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head> <meta charset="UTF-8">
<title>Home - Salão</title>
 <style>
body { font-family: Arial,
sans-serif;
text-align: center;
margin-top: 50px;
background-color: #f9f9f9; }
.status { display: inline-block;
padding: 15px 30px;
background-color: #e0f2f1;
color: #00796b;
border: 1px solid #b2dfdb;
border-radius: 5px; font-size: 20px; }
</style>
</head>
<body>
<?php
// Marca automaticamente o item de menu correspondente à página atual.
$currentPath = '/' . basename($_SERVER['PHP_SELF']);
?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var current = '<?php echo $currentPath; ?>';
    document.querySelectorAll('a.nav-link').forEach(function(link) {
        var href = link.getAttribute('href') || '';
        if (href === current || href === current.substring(1)) {
            link.classList.add('active');
            var item = link.closest('.nav-item');
            if (item) item.classList.add('active');
        }
    });
});
</script>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="#">Salão</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Alternar navegação">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="clientes.php">Clientes</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Espaçamento antes do conteúdo -->
    <div class="container mt-4"></div>

    <!-- Bootstrap 5 JS bundle (inclui Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<div class="status"> <?php echo $mensagem ?? "Mensagem indisponivel."; ?> </div>
</body>
</html>
