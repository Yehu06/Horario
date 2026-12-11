
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar asignatura</title>
</head>
<body>

    <h1>Eliminar asignatura</h1>

    <?php
    if($objC->fila)
    {
    ?>

        <p>¿Estás seguro de que quieres eliminar la asignatura
        <strong><?php echo $objC->fila['nombre']; ?></strong>?</p>

        <form method="POST" action="/Proyecto/index.php?c=CAsignatura&m=gestionarEliminar">

            <input type="hidden" name="id" value="<?php echo $objC->fila['idasignatura']; ?>">

            <input type="submit" name="confirmar" value="Sí, eliminar">

        </form>

    <?php
    }
    else
    {
        echo "<p>La asignatura no existe.</p>";
    }
    ?>

    <a href="/Proyecto/index.php?c=CAsignatura&m=listar">Cancelar y volver</a>

</body>
</html>
