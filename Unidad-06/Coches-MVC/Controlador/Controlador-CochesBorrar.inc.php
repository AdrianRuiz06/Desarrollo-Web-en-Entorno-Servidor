<?php
// Incluimos la biblioteca de funciones
require_once("Coches-MVC/Modelo/Modelo-Coches.inc.php");

$mensaje = "";

if(isset($_POST["enviar"]))
{
    if(isset($_POST["id"]) && !empty($_POST["id"]))
    {
        $id = $_POST["id"];

        if(borrarCoche($id) > 0)
            $mensaje = "Coche $id eliminado correctamente";
        else
            $mensaje = "No se ha eliminado nada: el ID $id no existe";
    }
    else
        $mensaje = "Debes indicar el ID del coche";
}

// Incluir la vista
include_once("Coches-MVC/Vista/Vista-CochesBorrar.php");
?>