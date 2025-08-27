<?php
$resultado = "";
$base_texto = "";

if (isset($_POST['envio'])) {
    $numero = $_POST['numero']; // número ingresado en decimal
    $base = $_POST['base']; // 2, 8, 16

    if ($base == '2') {
        $resultado = base_convert($numero, 10, 2);
        $base_texto = "Binario";
    } elseif ($base == '8') {
        $resultado = base_convert($numero, 10, 8);
        $base_texto = "Octal";
    } elseif ($base == '16') {
        $resultado = strtoupper(base_convert($numero, 10, 16));
        $base_texto = "Hexadecimal";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Resultado</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f0f0f0;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
    }
    .caja {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      text-align: center;
      width: 300px;
    }
    h2 {
      margin-bottom: 15px;
      color: #333;
    }
    p {
      margin: 8px 0;
      color: #444;
    }
    .resultado {
      font-size: 1.3em;
      font-weight: bold;
      color: #0066cc;
    }
    a {
      display: inline-block;
      margin-top: 15px;
      text-decoration: none;
      color: #fff;
      background: #0066cc;
      padding: 8px 15px;
      border-radius: 6px;
    }
    a:hover {
      background: #004999;
    }
  </style>
</head>
<body>
  <div class="caja">
    <h2>Resultado</h2>
    <?php if ($resultado != ""): ?>
      <p><strong>Número original:</strong> <?= htmlspecialchars($numero) ?></p>
      <p><strong>Convertido a <?= $base_texto ?>:</strong></p>
      <p class="resultado"><?= $resultado ?></p>
    <?php else: ?>
      <p>No se recibió ningún número.</p>
    <?php endif; ?>
    <a href="index.php">Volver</a>
  </div>
</body>
</html>
