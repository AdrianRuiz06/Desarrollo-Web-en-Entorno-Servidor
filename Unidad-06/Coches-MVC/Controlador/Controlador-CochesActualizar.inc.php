<?php
// Incluimos la biblioteca de funciones
require_once("Coches-MVC/Modelo/Modelo-Coches.inc.php");

if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["formActualizarCoche"]))
{
    if(isset($_POST["id"]) && !empty($_POST["id"]))
    {
        $id = $_POST["id"];
    }
    else
    {
        $errorId = true;
    }

    if(isset($_POST["coche"]) && !empty($_POST["coche"]))
    {
        $coche = $_POST["coche"];
    }
    else
    {
        $errorCoche = true;
    }

    // Si todos los datos son correctos...
    if(!isset($errorId) && !isset($errorCoche))
    {
        if(actualizarCoche($id, $coche) > 0)
        {
            header("Location:index.php?opcion=consultar");
            exit();
        }
        else
        {
            $errorNoExiste = true;
        }
    }
}

// Incluir la vista
include_once("Coches-MVC/Vista/Vista-CochesActualizar.php");
?>
