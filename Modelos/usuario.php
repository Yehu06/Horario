<?php
require_once 'Modelos/configdb.php';

class usuario extends conexion
{
    public function comprobar($nombre,$contrasena)
    {
        $consulta="SELECT * FROM usuarios WHERE usuario='$nombre' AND contrasena='$contrasena'";
        $resultado=$this->conx->query($consulta);
        return $resultado->fetch_array();
    }
}
?>