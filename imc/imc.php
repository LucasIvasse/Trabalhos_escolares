<!DOCTYPE html>
    <html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Calculadora IMC</title>

        <link rel="stylesheet" href="estilo.css">
    </head>
    <body>
    <div class="container">
    <h2>Calculadora de IMC</h2>

    <form method="post">
        Peso (em kg):
        <input type="number" name="peso" step="0.1" required>
        <br><br>

        Altura (em metros):
        <input type="number" name="altura" step="0.01" required>
        <br><br>

        <button type="submit">Calcular</button>
    </form>

    <div class="resultado">
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $peso = floatval($_POST["peso"]);
        $altura = floatval($_POST["altura"]);

        if ($altura <= 0) {
            echo "<p>Altura inválida</p>";
        } else {
            $imc = $peso / ($altura * $altura);
            echo "<p>Seu IMC é: " . number_format($imc, 2, ',', '.') . "</p>";

            if ($imc < 18.5) {
                echo "<p>Classificação: Abaixo do peso</p>";
            } elseif ($imc < 24.9) {
                echo "<p>Classificação: Peso normal</p>";
            } else {
                echo "<p>Classificação: Acima do peso</p>";
            }
        }
    }
    ?>
    </div>
    </div>
    </body>
</html>
