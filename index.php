<?php
session_start();

if(!isset($_GET['c']) || !isset($_GET['m']))
{
    include 'Vistas/VistasUsuario/login.php';
}
else
{
    $controlador=$_GET['c'];
    $metodo=$_GET['m'];

    if(!isset($_SESSION['usuario']) && $controlador!='CUsuario')
    {
        include 'Vistas/VistasUsuario/login.php';
    }
    else
    {
        require_once 'Controladores/'.$controlador.'.php';

        $objC=new $controlador();

        $resultado=$objC->$metodo();

        if($controlador=='CUsuario')
        {
            include 'Vistas/VistasUsuario/'.$objC->vista;
        }
        else if($controlador=='CClases' || $controlador=='CHorario')
        {
            include 'Vistas/VistasHorario/'.$objC->vista;
        }
        else
        {
            include 'Vistas/VistasAsignaturas/'.$objC->vista;
        }
    }
}

?>