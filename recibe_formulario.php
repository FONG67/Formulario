<?php
require_once 'conexion.php';

$mensajeEstado = '';
$exito = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recepción de datos mediante $_POST
    $nombre   = trim($_POST['nombre']   ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $correo   = trim($_POST['correo']   ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $mensaje  = trim($_POST['mensaje']  ?? '');

    // Validación básica
    if ($nombre === '' || $apellido === '' || $correo === '') {
        $mensajeEstado = 'Nombre, apellido y correo son obligatorios.';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensajeEstado = 'El correo electrónico no es válido.';
    } else {
        try {
            // Consulta preparada: evita inyección SQL
            $sql = 'INSERT INTO usuarios (nombre, apellido, correo, telefono, mensaje)
                    VALUES (:nombre, :apellido, :correo, :telefono, :mensaje)';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nombre'   => $nombre,
                ':apellido' => $apellido,
                ':correo'   => $correo,
                ':telefono' => $telefono !== '' ? $telefono : null,
                ':mensaje'  => $mensaje  !== '' ? $mensaje  : null,
            ]);
            $exito = true;
            $mensajeEstado = 'Datos guardados correctamente.';
        } catch (PDOException $e) {
            $mensajeEstado = 'No se pudo guardar la información.';
        }
    }
} else {
    $mensajeEstado = 'Acceso no válido. Usa el formulario.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Resultado</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f2f4f8; padding: 2rem; }
    .caja { max-width: 420px; margin: auto; background: #fff; padding: 1.5rem 2rem;
            border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.1); }
    .ok { color: #1a7f37; } .error { color: #c62828; }
  </style>
</head>
<body>
  <div class="caja">
    <h1 class="<?= $exito ? 'ok' : 'error' ?>"><?= htmlspecialchars($mensajeEstado) ?></h1>
    <?php if ($exito): ?>
      <p><strong>Nombre:</strong> <?= htmlspecialchars($nombre . ' ' . $apellido) ?></p>
      <p><strong>Correo:</strong> <?= htmlspecialchars($correo) ?></p>
    <?php endif; ?>
    <p><a href="formulario.php">&larr; Volver al formulario</a></p>
  </div>
</body>
</html>
