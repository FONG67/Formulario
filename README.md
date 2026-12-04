# Formulario PHP + MySQL

Práctica: enviar un formulario por POST a un script PHP, recibirlo con `$_POST` e insertarlo en una tabla de una base de datos.

## Archivos
- `formulario.php`: formulario HTML (método POST).
- `recibe_formulario.php`: recibe `$_POST`, valida e inserta con PDO (consulta preparada).
- `conexion.php`: conexión a la base de datos (MySQL o SQLite).
- `database.sql`: crea la base `practica_php` y la tabla `usuarios` (solo para MySQL).

## Ejecutar en Mac con Laravel Herd
1. Instala **Laravel Herd** (herd.laravel.com) y ábrelo una vez.
2. Copia esta carpeta dentro de `~/Herd`.
3. Abre `http://proyecto-formulario-php.test/formulario.php`
   (el nombre antes de `.test` es el nombre de la carpeta).

### Base de datos: opción A, MySQL con DBngin
1. Instala **DBngin** (dbngin.com), crea un servidor MySQL y pulsa Start.
2. Con TablePlus o DBeaver, conéctate (host `127.0.0.1`, usuario `root`, contraseña vacía) y ejecuta `database.sql`.
3. En `conexion.php` deja `$driver = 'mysql';`.

### Base de datos: opción B, SQLite (sin instalar nada)
En `conexion.php` cambia a `$driver = 'sqlite';`. La tabla se crea sola al enviar el primer formulario.

## En Windows con Laragon
Copia la carpeta a `C:\laragon\www`, importa `database.sql` y abre `http://localhost/proyecto-formulario-php/formulario.php`.
