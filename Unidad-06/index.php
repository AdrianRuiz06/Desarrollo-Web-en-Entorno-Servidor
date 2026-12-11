<?php
/*
TODAS LAS PETICIONES DEL USUARIO


*/

// Recibimos las peticiones de los usuarios recogiendo las variables get
// cp,`rpbamos el valor de la variable get "opcion" y, en funcion
// de su valor, redirigimos o cargamos el controlador.
if ($_SERVER["REQUEST_METHOD"] === "GET" || $_SERVER["REQUEST_METHOD"] === "POST")
{
    if(isset($_GET["opcion"]))
    {
        switch ($_GET["opcion"])
        {
            case "insertar":
                include_once("Coches-MVC/Controlador/Controlador-CochesInsertar.inc.php");
                break;
            case "modificar":
                include_once("Coches-MVC/Controlador/Controlador-CochesActualizar.inc.php");
                break;
            case "borrar":
                include_once("Coches-MVC/Controlador/Controlador-CochesBorrar.inc.php");
                break;
            case "consultar":    
                include_once("Coches-MVC/Controlador/Controlador-CochesListar.inc.php");
                break;
            default:
                echo "Opcion no valida";
        }
    }
    else
    {
       include_once("Coches-MVC/Controlador/Controlador-CochesListar.inc.php");
    }
    
}

?>