
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de clases</title>
    <link rel="stylesheet" href="../../formulario.css">
</head>
<body>

    <?php
    $conHorario=$resultado[0];
    $sinHorario=$resultado[1];
    ?>

    <h1>Horarios</h1>

    <div class="contenedor">
        <h2>Clases con horario</h2>

        <?php
        if ($conHorario->num_rows>0)
        {
            while ($fila=$conHorario->fetch_array())
            {
                echo '<div class="tarjeta">';
                echo '<p class="nombre">' .($fila["nombre"]) . '</p>';
                echo '<a href="PHorario.php?id='.$fila["idclases"].'&accion=modificar" class="boton modificar">Modificar</a>';
                echo '<a href="../ProcesosHorario/PBorrarHorario.php?id='.$fila["idclases"].'" class="boton borrar">Eliminar horario</a>';
                echo '</div>';
            }
        }
        else
        {
            echo '<p>No hay clases con horario</p>';
        }
        ?>
    </div>

    <div class="contenedor">
        <h2>Clases sin horario</h2>

        <?php
        if ($sinHorario->num_rows>0)
        {
            while ($fila=$sinHorario->fetch_array())
            {
                echo '<div class="tarjeta">';
                echo '<p class="nombre">' .($fila["nombre"]). '</p>';
                echo '<a href="PHorario.php?id='.$fila['idclases'].'" class="boton anadir">Crear horario</a>';
                echo '</div>';
            }
        }
        else
        {
            echo '<p>No hay clases sin horario</p>';
        }
        ?>
    </div>

    <div class="botones">
        <a href="/Proyecto/Procesos/ProcesosHorario/PlistarClases.php" class="volver">Volver</a>
    </div>

</body>
</html>
