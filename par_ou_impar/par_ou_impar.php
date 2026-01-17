<?php
    $resultado = "";
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $numero= (int) $_POST["numero"];

    if ($numero % 2 == 0) {
    $resultado = "O número $numero é PAR.";

    } else {
    $resultado = "O número $numero é ÍMPAR.";
    }
    }
?>
<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">

        <title>Exemplo Condicional</title>
        
         <link rel="stylesheet" href="estilo.css">

    </head>
    <body>
        <div class="container">

            <h2>Verifique se o número é Par ou Împar</h2>
            <form method="post">
            <label>Digite um número:</label><br>
            <input type="number" name="numero" required><br><br>
            <button type="submit">Verificar</button>
            </form>
            <p><strong><?php echo $resultado; ?></strong></p>

        </div>
    </body>