<?php
// Incluimos la biblioteca de funciones
require_once("Coches-MVC/Modelo/Modelo-Coches.inc.php");

if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["formInsertarCoche"]))
{
    if(isset($_POST["coche"]) && !empty($_POST["coche"]))
    {
        $coche = $_POST["coche"];
    }
    else
    {
        $errorCoche = true;
    }

    // Si todos los datos son correctos...
    if(!isset($errorCoche))
    {
        insertarCoche($coche);
        header("Location:index.php?opcion=consultar");
        exit();
    }
}

// Incluir la vista
include_once("Coches-MVC/Vista/Vista-CochesInsertar.php");
?>