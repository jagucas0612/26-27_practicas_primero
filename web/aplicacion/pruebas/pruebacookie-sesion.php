<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");
require_once (RUTABASE."/scripts/librerias/funcionesVarias.php");

//controlador

$barra = [
    [
        "TEXTO" => "inicio",
        "LINK" => "/index.php",
    ],
    [
        "TEXTO" => "prue cookies y sesiones"
    ],
];


//dibuja la plantilla de la vista
inicioCabecera("Mi aplicacion");
cabecera();
finCabecera();
inicioCuerpo("Prueba de cookies", $barra);
cuerpo();  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera()
{
?>
    <!-- esto va en el head -->

<?php



}

//vista
function cuerpo()
{
?>
    <br><br>

<?php


}

