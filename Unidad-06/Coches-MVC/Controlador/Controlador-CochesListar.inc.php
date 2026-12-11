<?php
// Incluimos la biblioteca de funciones
require_once("Coches-MVC/Modelo/Modelo-Coches.inc.php");

if(isset($_GET["mostrar"])) 
    $mostrar = $_GET["mostrar"];
else 
    $mostrar = 10;

$totalPaginas = ceil(contarRegistros() / $mostrar);

if(isset($_GET["pag"]) && $_GET["pag"]>1) 
    $pag = $_GET["pag"];
else 
    $pag = 1;

$offset = ($pag - 1) * $mostrar;

$tupla = consultar($offset,$mostrar);

// Incluir la vista
include_once("Coches-MVC/Vista/Vista-CochesListar.php");
?>