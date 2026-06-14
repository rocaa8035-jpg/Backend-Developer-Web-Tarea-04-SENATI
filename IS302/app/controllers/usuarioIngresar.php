<?php
session_start();
switch($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        metodoGET();
        break;
    case 'POST':
        metodoPOST();
        break;
}

function metodoGET() {
    $error = "";
    require_once("views/usuario/ingresar.php");
}

function metodoPOST() {
    $txtUsuario = $_POST['txtUsuario'] ?? '';
    $txtClave = $_POST['txtClave'] ?? '';

    require_once("models/usuario.php");
    $objUsuario = new Usuario();
    $userLogueado = $objUsuario->verificarCredenciales($txtUsuario, $txtClave);

    if ($userLogueado) {
        $_SESSION['usuario_id'] = $userLogueado->id;
        $_SESSION['usuario_name'] = $userLogueado->usuario;
        
        header("Location: " . RUTA_BASE . "usuario/inicio");
    } else {
        $error = "Usuario o clave incorrectos.";
        require_once("views/usuario/ingresar.php");
    }
}
?>