
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alta horario</title>
    <link rel="stylesheet" href="../../horario.css">
</head>
<body>

<form action="../../Procesos/ProcesosHorario/PGuardarHorario.php" method="POST">

    <div class="cabecera">
        <h1>Alta horario</h1>

        <div class="clase">
            <label>Clase</label>
            <input type="text" value="<?php echo $controlador->clase['nombre']; ?>" disabled>
            <input type="hidden" name="idclases" value="<?php echo $controlador->clase['idclases']; ?>">
        </div>
    </div>

    <div class="horario">
        <h2>Horario semanal</h2>

        <table>
            <thead>
                <tr>
                    <th></th>
                    <th>Lunes</th>
                    <th>Martes</th>
                    <th>Miércoles</th>
                    <th>Jueves</th>
                    <th>Viernes</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $dias=array('lunes','martes','miercoles','jueves','viernes');

                for($hora=1;$hora<=6;$hora++)
                {
                    if($hora==4)
                    {
                        echo '<tr class="recreo">';
                        echo '<th>Recreo</th>';
                        echo '<td colspan="5">11:00 - 11:30</td>';
                        echo '</tr>';
                    }

                    echo '<tr>';
                    echo '<th>'.$hora.'ª hora</th>';

                    foreach($dias as $dia)
                    {
                        echo '<td>';

                        echo '<select name="asignatura['.$dia.']['.$hora.']">';
                        echo '<option value="">— Asignatura —</option>';

                        foreach($controlador->listaAsignaturas as $fila)
                        {
                            echo '<option value="'.$fila['idasignatura'].'">'.$fila['nombre'].'</option>';
                        }

                        echo '</select>';

                        echo '<select name="profesor['.$dia.']['.$hora.']">';
                        echo '<option value="">— Profesor —</option>';

                        foreach($controlador->listaProfesores as $fila)
                        {
                            echo '<option value="'.$fila['idprofesor'].'">'.$fila['nombre'].'</option>';
                        }

                        echo '</select>';

                        echo '</td>';
                    }

                    echo '</tr>';
                }
                ?>
            </tbody>
        </table>
    </div>

    <div class="botones">
        <a href="/Proyecto/Procesos/ProcesosHorario/PlistarClases.php" class="boton Cancelar">Cancelar</a>
        <button type="submit" class="boton Guardar">Guardar horario</button>
    </div>

</form>

</body>
</html>

<?php
/*Aqui generamos los datos del formulario dinamicamente con lso datos que tenemso en el proceso de horario
1-Guardamos un input con el nombre de la clase y su id(que esta hidden)
2- Tenemso dos bucles uno para los dias de la semana (fila) y otro para las horas(columnas) ((Si llega a la hora 4 que es recrreo ponemso una celda que ponga recreo ))
3-Para cargar las asignaturas recorremos el array de asignaturas del controlador (el avlue sera el id asignatura que es l oqeu se manda) y con los profesores lo mismo

4-El priemr name lo que hace es pasar la posicion en el arrya asignaturas del elemnto que hemos seleccionado para que luego podamos coger el idasignatura en el controlador (no envia la psoiion si no dice como debe colocarse en el array) */
?>
