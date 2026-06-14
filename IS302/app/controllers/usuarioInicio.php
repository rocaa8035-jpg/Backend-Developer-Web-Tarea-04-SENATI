<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: " . RUTA_BASE . "usuario/ingresar");
    exit();
}

require_once("views/head.php");
require_once("views/usuario/inicio.php");
require_once("views/foot.php");
?>