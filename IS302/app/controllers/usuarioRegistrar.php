<?php
switch($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        $error = "";
        require_once("views/usuario/registrar.php");
        break;
    case 'POST':
        $txtUsuario = $_POST['txtUsuario'] ?? '';
        $txtClave = $_POST['txtClave'] ?? '';
        $txtRepitaClave = $_POST['txtRepitaClave'] ?? '';
        $txtNombres = $_POST['txtNombres'] ?? '';
        $txtApellidos = $_POST['txtApellidos'] ?? '';
        $txtEmail = $_POST['txtEmail'] ?? '';

        require_once("models/usuario.php");
        $objUsuario = new Usuario();

        if ($txtClave !== $txtRepitaClave) {
            $error = "Las claves no coinciden.";
            require_once("views/usuario/registrar.php");
        } elseif ($objUsuario->existeUsuario($txtUsuario)) {
            $error = "El usuario ya se encuentra registrado.";
            require_once("views/usuario/registrar.php");
        } else {
            $objUsuario->registrar($txtUsuario, $txtClave, $txtNombres, $txtApellidos, $txtEmail);
            header("Location: " . RUTA_BASE . "usuario/ingresar");
        }
        break;
}
?>