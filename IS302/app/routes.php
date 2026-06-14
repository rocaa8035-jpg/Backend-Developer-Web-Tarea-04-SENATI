<?php

//Crear una constante global con la ruta absoluta
define("RUTA_BASE", "/is302/app/");

//Leer el valor de la variable 'ruta' enviado por la URL
$ruta = $_GET['ruta'];

//Dividiendo la ruta en Modelo / Accion y creando un array
$ruta = explode("/", $ruta);

//Definiendo el modelo y la accion. Y valores predeterminados
$modelo = strlen($ruta[0])>0?$ruta[0]:"usuario";
$accion = isset($ruta[1])?$ruta[1]:"ingresar";

//Generando la ruta del controlador
$controlador = "controllers/" . $modelo . $accion . ".php";

//Generando la ruta del controlador predeterminado
$controlador_default = "controllers/usuarioIngresar.php";

//Verificar la existencia del Archivo
if(file_exists($controlador))
{
	//Cargar el controlador
	require_once($controlador);
}
else
{
	//Cargar el controlador predeterminado
	require_once($controlador_default);
}

?>