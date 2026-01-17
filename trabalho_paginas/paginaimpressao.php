<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $_SESSION['usuario'] = $_POST['usuario'];
    $_SESSION['senha'] = $_POST['senha'];
    $_SESSION['email'] = $_POST['email'];
    $_SESSION['nasceu'] = $_POST['nasceu'];

    $dados_usuario = $_SESSION['usuario'];
    $dados_senha = $_SESSION['senha'];
    $dados_email = $_SESSION['email'];
    $dados_nascimento = $_SESSION['nasceu'];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página de impressão</title>

    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <h1>Relatório de Impressão</h1>

        <p><strong>Nome:</strong> <?= $dados_usuario ?></p>
        <p><strong>Curso:</strong> <?= $dados_senha ?></p>
        <p><strong>Data:</strong> <?= $dados_email ?></p>
        <p><strong>Data:</strong> <?= $dados_nascimento ?></p>

        <button class="btn-print" onclick="window.print()">imprimir</button>

        <p class="voltar">
             <a href="pagina1.php" class="botao">Voltar à página principal</a>
        </p> 
    </div>
</body>
</html>
