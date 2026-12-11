<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio de sesión</title>
    <link rel="stylesheet" href="/Proyecto/formulario.css">
</head>
<body>

    <div class="contenedor">

        <h1>Iniciar sesión</h1>

        <form method="POST" action="/Proyecto/index.php?c=CUsuario&m=login">

            <label>Usuario:</label>
            <input type="text" name="usuario" required>

            <label>Contraseña:</label>
            <input type="password" name="contrasena" required>

            <input type="submit" value="Entrar">

        </form>

        <?php
        if(isset($_GET['error']))
        {
            echo '<p>Usuario o contraseña incorrectos</p>';
        }
        ?>

    </div>

</body>
</html>