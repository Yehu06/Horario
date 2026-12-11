<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asignaturas</title>
    <link rel="stylesheet" href="/Proyecto//formulario.css">
</head>
<body>

<div class="contenedor">

    <h1>Asignaturas</h1>

    <a href="/Proyecto/Vistas/VistasAsignaturas/anadirAsignatura.php" class="boton">
        Añadir asignatura
    </a>
    <br><br>
    <?php

    if ($resultado->num_rows>0)
    {
        while ($fila=$resultado->fetch_array())
        {
            echo '<div class="tarjeta">';

            echo '<div>';
            echo '<strong>' .($fila["nombre"]) . '</strong>';
            echo '<p>Código: '.($fila["codigo"]).'</p>';
            echo '</div>';
            echo '<a class="boton-mod" href="/Proyecto/index.php?c=CAsignatura&m=cogerId&id='.$fila["idasignatura"].'">Modificar</a>';
            echo '<a class="boton-del" href="/Proyecto/index.php?c=CAsignatura&m=gestionarEliminar&id='.$fila["idasignatura"].'">Eliminar</a>';
            echo '</div>';
        }
    }
    else
    {
        echo '<p>No hay asignaturas</p>';
    }

    echo 'Usuario: ' . $_SESSION['usuario'];   

    ?>

</div>

<div class="botones">
    <a href="/Proyecto/index.html" class="boton">Volver al inicio</a>

    <a href="/Proyecto/index.php?c=CUsuario&m=cerrarSesion" class="boton">Cerrar sesión</a>
</div>

</body>
</html>