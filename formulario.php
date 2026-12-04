<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Formulario de registro</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f2f4f8; margin: 0; padding: 2rem; }
    form { max-width: 420px; margin: auto; background: #fff; padding: 1.5rem 2rem;
           border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.1); }
    h1 { font-size: 1.4rem; margin-top: 0; }
    label { display: block; margin-top: 1rem; font-weight: bold; }
    input, textarea { width: 100%; padding: .5rem; margin-top: .3rem;
                      border: 1px solid #bbb; border-radius: 6px; box-sizing: border-box; }
    button { margin-top: 1.5rem; width: 100%; padding: .7rem; border: 0;
             background: #2d6cdf; color: #fff; font-size: 1rem; border-radius: 6px; cursor: pointer; }
    button:hover { background: #1f55b8; }
  </style>
</head>
<body>
  <form action="recibe_formulario.php" method="POST">
    <h1>Formulario de registro</h1>

    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" maxlength="80" required>

    <label for="apellido">Apellido</label>
    <input type="text" id="apellido" name="apellido" maxlength="80" required>

    <label for="correo">Correo electrónico</label>
    <input type="email" id="correo" name="correo" maxlength="120" required>

    <label for="telefono">Teléfono</label>
    <input type="tel" id="telefono" name="telefono" maxlength="20">

    <label for="mensaje">Mensaje</label>
    <textarea id="mensaje" name="mensaje" rows="4"></textarea>

    <button type="submit">Enviar</button>
  </form>
</body>
</html>
