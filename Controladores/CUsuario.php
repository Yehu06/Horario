
<?php
require_once 'Modelos/usuario.php';

class CUsuario
{
    public $vista;

    public function login()
    {
        $nombre=$_POST['usuario'];
        $contrasena=$_POST['contrasena'];

        $u=new usuario();

        $fila=$u->comprobar($nombre,$contrasena);

        if($fila)
        {
            $_SESSION['usuario']=$nombre;
            $this->vista='../../index.html';
        }
        else
        {
            $this->vista='errorLogin.php';
        }
    }

    public function cerrarSesion()
    {
        session_destroy();

        $this->vista='login.php';
    }
}
?>
