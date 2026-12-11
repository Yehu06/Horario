
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar asignatura</title>
    <link rel="stylesheet" href="/Proyecto/formulario.css">
</head>
<body>

    <div class="contenedor">

        <h1>Modificar asignatura</h1>

        <?php
        if ($objC->fila)
        {
        ?>

            <form action="/Proyecto/index.php?c=CAsignatura&m=modificar" method="POST">

                <input type="hidden" name="id" value="<?php echo $objC->fila['idasignatura']; ?>">

                <label>Nombre:</label>
                <input type="text" name="nombre" value="<?php echo $objC->fila['nombre']; ?>" required>

                <label>Código:</label>
                <input type="text" name="codigo" value="<?php echo $objC->fila['codigo']; ?>" maxlength="6" required>

                <input type="submit" value="Guardar cambios">

            </form>

        <?php
        }
        else
        {
            echo "<p>La asignatura no existe.</p>";
        }
        ?>

        <a href="/Proyecto/index.php?c=CAsignatura&m=listar">Volver</a>

    </div>

</body>
</html>
