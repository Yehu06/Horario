<?php
require_once 'conexion.php';

class profesores extends conexion
{
    public function listar()
    {
        $mostrar = "SELECT * FROM profesores";
        return $this->conx->query($mostrar);
    }

}