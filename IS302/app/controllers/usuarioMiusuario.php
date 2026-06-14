<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: " . RUTA_BASE . "usuario/ingresar");
    exit();
}

switch($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        $error = "";
        require_once("views/head.php");
        require_once("views/usuario/miusuario.php");
        require_once("views/foot.php");
        break;
    case 'POST':
        $txtClave = $_POST['txtClave'] ?? '';
        $txtRepitaClave = $_POST['txtRepitaClave'] ?? '';

        if ($txtClave !== $txtRepitaClave) {
            $error = "Las claves no coinciden.";
            require_once("views/head.php");
            require_once("views/usuario/miusuario.php");
            require_once("views/foot.php");
        } else {
            require_once("models/usuario.php");
            $objUsuario = new Usuario();
            $objUsuario->actualizarClave($_SESSION['usuario_id'], $txtClave);
            
            header("Location: " . RUTA_BASE . "usuario/inicio");
        }
        break;
}
?>