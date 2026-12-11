<?php
// Incluimos la biblioteca de funciones
require_once("Coches-MVC/Modelo/Modelo-Coches.inc.php");

$mensaje = "";

if(isset($_POST["enviar"]))
{
    if(isset($_POST["id"]) && !empty($_POST["id"]) && isset($_POST["coche"]) && !empty($_POST["coche"]))
    {
        $id = $_POST["id"];
        $coche = $_POST["coche"];

        if(actualizarCoche($id, $coche) > 0)
            $mensaje = "Coche $id modificado correctamente";
        else
            $mensaje = "No se ha modificado nada: el ID no existe o el nombre es el mismo";
    }
    else
        $mensaje = "Debes indicar el ID y el nuevo nombre";
}

// Incluir la vista
include_once("Coches-MVC/Vista/Vista-CochesModificar.php");
?>