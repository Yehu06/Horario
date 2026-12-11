<?php
require_once 'Modelos/configdb.php';

class asignatura extends conexion
{
    public function listar()
    {
        $mostrar = "SELECT * FROM asignatura";
        return $this->conx->query($mostrar);
    }

    public function añadir($nombre, $codigo)
    {
        $añadir = "INSERT INTO asignatura (nombre, codigo) VALUES ('$nombre', '$codigo')";
        return $this->conx->query($añadir);
    }

    public function modificar($id, $nombre, $codigo)
    {
        $modificar = "UPDATE asignatura SET nombre = '$nombre', codigo = '$codigo' WHERE idasignatura = $id";
        return $this->conx->query($modificar);
    }

    public function eliminar($id)
    {
        $eliminar = "DELETE FROM asignatura WHERE idasignatura = $id";
        return $this->conx->query($eliminar);
    }

    public function cogerId($id)
    {
        $mostrar = "SELECT * FROM asignatura WHERE idasignatura = $id";
        $resultado = $this->conx->query($mostrar);
        return $resultado->fetch_array();
    }
}