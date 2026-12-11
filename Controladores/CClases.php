<?php
require_once '../../Modelos/clase.php';

class controladorClases
{
    public $vista;

    public function listar()
    {
        $c=new clases();

        $conHorario=$c->listarConHorario();
        $sinHorario=$c->listarSinHorario();

        $this->vista='listarClases.php';

        return array($conHorario,$sinHorario);
    }
}
?>