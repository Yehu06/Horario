
<?php
require_once '../../Modelos/configdb.php';

class clases extends conexion
{
    public function listarConHorario()
    {
        $mostrar="SELECT DISTINCT clases.idclases,clases.nombre FROM clases INNER JOIN horario ON clases.idclases=horario.idclases";
        return $this->conx->query($mostrar);
    }

    public function listarSinHorario()
    {
        $mostrar="SELECT clases.idclases AS idclases,clases.nombre FROM clases LEFT JOIN horario ON clases.idclases=horario.idclases WHERE horario.idclases IS NULL";
        return $this->conx->query($mostrar);
    }
}

