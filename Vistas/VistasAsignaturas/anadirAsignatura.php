<!DOCTYPE html>
<html lang="es">

    <meta charset="UTF-8">
    <title>Añadir asignatura</title>
    <link rel="stylesheet" href="/Proyecto/formulario.css">
<body>

<div class="contenedor">

    <h1>Añadir asignatura</h1>

    <form method="POST" action="/Proyecto/index.php?c=CAsignatura&m=añadir">
        
        <label>Nombre:</label>
        <input type="text" name="nombre" required>

        <label>Código:</label>
        <input type="text" name="codigo" maxlength="6" required>

        <input type="submit" value="Guardar">

    </form>

</div>

</body>
</html>