<?php
session_start();
session_destroy();
header("Location: " . RUTA_BASE . "usuario/ingresar");
?>