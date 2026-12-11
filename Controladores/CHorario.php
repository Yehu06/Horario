
<?php
require_once '../../Modelos/horario.php';

class controladorHorario
{
    public $vista;
    public $clase;
    public $listaAsignaturas;
    public $listaProfesores;

    public function crear()
    {
        $id=$_GET['id'];

        $h=new horario();

        $this->clase=$h->cogerClase($id);
        $this->listaAsignaturas=$this->convertirArray($h->listarAsignaturasClase($id));
        $this->listaProfesores=$this->convertirArray($h->listarProfesoresClase($id));

        $this->vista='horario.php';

        /*-1 Creamos el objeto del modelo  y llamamos a la funcion que coge el id de la clase y el resultado lo guardamos en $clase
          -2  LLamamos a la funcion del controlador de convertirArray
          -3 Cmabiamos el atributo de vista por la que vamos a querer ahcer el include en el proceso y devulevo los datos que neceistara esa vista*/
    }

    private function convertirArray($datos)
    {
        $lista=array();

        while($fila=$datos->fetch_array())
        {
            $lista[]=$fila;
        }

        return $lista;

        /*Esto es un metodo que lo que hace es meter todo en un mismo arrat en este caso el de asignaturas/profesores ya que fetch array solo devuelve
        una fila (podriamos utilizar fetch_all(MYSQLI_ASSOC) para que t devuelva un array de arrays asociativos ) */
    }

    public function añadir()
    {
        $idclases=$_POST['idclases'];
        $asignaturas=$_POST['asignatura'];
        $profesores=$_POST['profesor'];

        $resultado=$this->guardarHorario($idclases,$asignaturas,$profesores);

        $this->vista='resultadoHorario.php';

        return $resultado;

        /*-1 Recogemos los datos del formulario
          -2 Llamamos a una funcion del controlador que es guardar horario y ponemos el atributo vista con la que trabajaremos

          -Aqui cada cosa guardara algo distinto, idclases solo guarda el id, asignaturas guarda un array con las asignaturas seleccionadas cada dia y hora
          y profesores lo mismo pero con idprofesore
          */
    }

    private function guardarHorario($idclases,$asignaturas,$profesores)
    {
        $h=new horario();

        if(!$h->iniciarTransaccion())
        {
            return false;
        }

        $resultado=$this->recorrerHorario($h,$idclases,$asignaturas,$profesores);

        if($resultado)
        {
            return $h->confirmarTransaccion();
        }
        else
        {
            $h->cancelarTransaccion();
            return false;
        }

        /* 1-Recibimos los datos que le hemos mandado desde añadir
            2-Creamos el modelo e iniciamos la tranaccion (si no la inicioamos devolvemso false)
            3-Llamamos a la funcion del controlador que se encargara de hacer lso inserts y esta nos devuleve o true o false
                Si es true confirmamos la transaccion y si no la cancelamos (hacemos rollback) */
    }

    private function recorrerHorario($h,$idclases,$asignaturas,$profesores)
    {
        $dias=array('lunes','martes','miercoles','jueves','viernes');
        $guardados=0;

        foreach($dias as $dia)
        {
            for($hora=1;$hora<=6;$hora++)
            {
                $idasignatura='';
                $idprofesor='';

                if(isset($asignaturas[$dia][$hora]))
                {
                    $idasignatura=$asignaturas[$dia][$hora];
                }

                if(isset($profesores[$dia][$hora]))
                {
                    $idprofesor=$profesores[$dia][$hora];
                }

                if($idasignatura!='' || $idprofesor!='')
                {
                    if($idasignatura=='' || $idprofesor=='')
                    {
                        return false;
                    }
                    else
                    {
                        if(!$h->anadir($idclases,$idasignatura,$idprofesor,$dia,$hora))
                        {
                            return false;
                        }

                        $guardados++;
                    }
                }
            }
        }

        return $guardados>0;
    }

    /*La funcion recibe el objeto horario con la transaccion inciiada, el id de la clasey  las asignaturas/profesores seleccionadas en el formulario
        1-Creamos un array con lso dias de la samana (guardados es un contador de casillas insertadas correctamnete)
        2-Recorremos lso dias con el for each y dentro hacemos un bucle para las hroas para que sea por ejemplo (lunes 1hora, lunes 2hora y asi)
        3-Obtenemos las asignaturas y los profesores y comprobamso que exista un valor de asignatura/profesor en ese dia y hora
        4-Comprobamos si al menos alguno de lso dos cmapos esten rellenados (si no hay ni uno esa hora quda libre)
        5-Luego llamamos a la fucnion de añadir del modelo y decimos que si no devuleve nada retorna false y si funciona aumentamos el conatdor
         y finalmente hacemos u nreturn de los guardados, si hay al menos un gaurdado retornamos true y si no false (asi evitamos que un horario vacio compeltamente se guarde)
    */
}
?>
