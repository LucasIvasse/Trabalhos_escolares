<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Simulador de Login</title>
    
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <h1>Simulador de login</h1>

        <form method="post" action="paginaimpressao.php">
            <label>Usuário:
                <input type="text" name="usuario" required>
            </label>
            <br><br>

            <label>Senha:
                <input type="password" name="senha" required>
            </label>
            <br><br>

            <label>Email:
                <input type="text" name="email" required>
            </label>
            <br><br>

            <label>Data de nascimento:
                <input type="date" name="nasceu" required>
            </label>
            <br><br>

            <button type="submit">Entrar</button>    
        </form>

        <br><br>

        <a href="pagina1.php" target="_blank" class="botao">voltar</a>
    </div>
</body>
</html>
