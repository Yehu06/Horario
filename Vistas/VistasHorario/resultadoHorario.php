<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado horario</title>
    <link rel="stylesheet" href="../../horario.css">
</head>
<body>

<?php
if($resultado)
{
    echo '<h2>Horario guardado correctamente</h2>';
}
else
{
    echo '<h2>Error al guardar el horario</h2>';
}
?>

<a href="/Proyecto/Procesos/ProcesosHorario/PlistarClases.php">Volver al listado de clases</a>
</body>
</html>