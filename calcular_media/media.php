<!DOCTYPE html>
    <html lang="pt-BR">
    <head>
      <meta charset="UTF-8">
      <title>Verificador de Aprovação</title>

      <link rel="stylesheet" href="estilo.css">
    </head>

    <body>
      <div class="container">
      <h2>Verificador de Aprovação</h2>
      <form method="post">
        Nota 1: <input type="number" name="nota1" step="0.1" required><br><br>
        Nota 2: <input type="number" name="nota2" step="0.1" required><br><br>
        <button type="submit">Verificar</button>
      </form>

      <div class="resultado">
      <?php
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nota1 = $_POST['nota1'];
        $nota2 = $_POST['nota2'];
        $media = ($nota1 + $nota2) / 2;
        echo "<h3>Resultado:</h3>";
        echo "Média: " . number_format($media, 1) . "<br>";

        if ($media >= 7) {
          echo "<strong>Status:</strong> Aprovado";
        } elseif ($media >= 5) {
          echo "<strong>Status:</strong> Recuperação";
        } else {
          echo "<strong>Status:</strong> Reprovado";
        }
      }
      ?>
      </div>
      </div>
    </body>
</html>