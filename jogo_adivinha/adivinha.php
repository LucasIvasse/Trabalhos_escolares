<?php
    session_start();
    if (!isset($_SESSION['numeroSecreto'])) {
    $_SESSION['numeroSecreto'] = rand(1, 10);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Jogo de adivinhação</title>

        <link rel="stylesheet" href="estilo.css">
    </head>

    <body>
        <div class="container">
        <h2> Jogo de adivinhação</h2>
        <p> Tente adivinhar o número que estou pensando (enter 1 e 10) </p>
        <form method="post">
            Seu palpite: <input type="number" name="palpite" min="1" max="10" required><br><br>
            <button type="submit">Enviar</button>
        </form>
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $palpite = $_POST['palpite'];
            $numeroSecreto = $_SESSION['numeroSecreto'];
            if ($palpite == $numeroSecreto) {
                echo "<strong> 🎉 Você acertou! </strong><br>";
                echo "O número era: $numeroSecreto<br>";
                $_SESSION['numeroSecreto'] = rand(1, 10);
                echo "<em>Um novo número sorteado, tente novamente! </em>";
            } elseif ($palpite < $numeroSecreto) {
                echo "O número é MAIOR que $palpite.";
            } else {
                echo "O número é MENOR que $palpite.";
            }
            }

        ?>
        </div>
    </body>
</html>