
<?php
require_once '../../Modelos/configdb.php';

class horario extends conexion
{
    public function listar()
    {
        $mostrar="SELECT * FROM horario";
        return $this->conx->query($mostrar);
    }

    public function anadir($idclases,$idasignatura,$idprofesor,$dia,$hora)
    {
        $anadir="INSERT INTO horario(idclases,idasignatura,idprofesor,dia,hora) VALUES ($idclases,$idasignatura,$idprofesor,'$dia',$hora)";
        return $this->conx->query($anadir);
    }

    public function cogerClase($id)
    {
        $mostrar="SELECT * FROM clases WHERE idclases=$id";
        $resultado=$this->conx->query($mostrar);
        return $resultado->fetch_array();
    }

    public function listarAsignaturasClase($id)
    {
        $mostrar="SELECT asignatura.idasignatura AS idasignatura,asignatura.nombre,asignatura.codigo FROM asignatura INNER JOIN asignatura_clases ON asignatura.idasignatura=asignatura_clases.idasignatura WHERE asignatura_clases.idclases=$id";
        return $this->conx->query($mostrar);
    }

    public function listarProfesoresClase($id)
    {
        $mostrar="SELECT profesores.idprofesor AS idprofesor,profesores.nombre,profesores.correo,profesores.codigo FROM profesores INNER JOIN clases_profesores ON profesores.idprofesor=clases_profesores.idprofesor WHERE clases_profesores.idclases=$id";
        return $this->conx->query($mostrar);
    }

    public function iniciarTransaccion()
    {
        return $this->conx->begin_transaction();
    }

    public function confirmarTransaccion()
    {
        return $this->conx->commit();
    }

    public function cancelarTransaccion()
    {
        return $this->conx->rollback();
    }
}
?>
