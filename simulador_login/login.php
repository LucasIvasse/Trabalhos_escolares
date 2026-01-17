<?php 
    $resultado = "";
    if ($_SERVER["REQUEST_METHOD"]=== "POST"){
        $usuario = $_POST["senha"] ?? "";
        $senha = $_POST["senha"] ?? "";

        if ($usuario === "admin" && $senha === "1234") {
            $resultado = "Login bem-sucedido! Bem vindo, $usuario";

        } elseif($usuario=== "admin") {
            $resultado = "Usuário correto, mas senha incorreta";
        }
        else {
            $resultado = "Usuário não encontrado";
        }
    }
?>
<!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <title>Document</title>

        <link rel="stylesheet" href="estilo.css">
    </head>
    <body>
        <div class="container">
            <h1> Simulador de login </h1>
            <form method = "post" action = "">
                <label> Usuário:
                    <input type = "text" name = "usuário" required>
                </label><br><br>
                <label> Senha:
                    <input type = "password" name= "senha" required>
                </label><br><br>
                <button type="submit">Entrar</button>   
     
        </div>
    </body>
</html>