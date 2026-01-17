<!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Calculadora </title>

        <link rel="stylesheet" href="estilo.css">
    </head>

    <body>
        <div class="container">
        <h1>Calculadora</h1>
        <form method="post" action="">
            <label for="num1">Primeiro número:</label>
            <input type="number" name="num1" id="num1" required><br><br>

            <label for="num2">Segundo número:</label>
            <input type="number" name="num2" id="num2" required><br><br>

            <input type="submit" value="Calcular">    <button class="btn-print" onclick="window.print()">imprimir</button>
        </form>

        <div class="resultado">
        <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {

                $num1 = filter_input(INPUT_POST, 'num1', FILTER_VALIDATE_FLOAT);
                $num2 = filter_input(INPUT_POST, 'num2', FILTER_VALIDATE_FLOAT);

                if ($num1 === false || $num2 === false) {
                    echo "<p style='color:red;'>Por favor, insira números válidos.</p>";
                } else {
                    $soma = $num1 + $num2;
                    $subtracao = $num1 - $num2;
                    $multiplicacao = $num1 * $num2;
                    if ($num2 != 0) {
                        $divisao = $num1 / $num2;
                    } else {
                        $divisao = "Não é possível dividir por zero!";
                    }

                    echo "<h2>Resultados:</h2>";
                    echo "Soma: $num1 + $num2 = $soma<br>";
                    echo "Subtração: $num1 - $num2 = $subtracao<br>";
                    echo "Multiplicação: $num1 x $num2 = $multiplicacao<br>";
                    echo "Divisão: $num1 / $num2 = $divisao<br>";
                }
            }
        ?>

        </div>
        </div>
    </body>
</html>
