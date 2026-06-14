<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Aplicacion SENATI</title>
    <style>
        .navbar { background-color: #f1f1f1; padding: 10px; display: flex; justify-content: space-between; border-bottom: 1px solid #ccc; }
        .navbar a { text-decoration: none; color: black; margin-right: 15px; padding: 5px 10px; border: 1px solid #ccc; background: white;}
        .navbar a:hover { background-color: #ddd; }
        .user-info { font-weight: bold; }
    </style>
</head>
<body>
    <div class="navbar">
        <div>
            <a href="<?php echo RUTA_BASE; ?>usuario/inicio">Inicio</a> 
            <a href="#">Servicios</a>
            <a href="#">Centro de Ayuda</a> 
            <a href="<?php echo RUTA_BASE; ?>usuario/miusuario">Mi Usuario</a>
        </div>
        <div class="user-info">
            Usuario: <span><?php echo $_SESSION['usuario_name'] ?? 'Invitado'; ?></span> | 
            <a href="<?php echo RUTA_BASE; ?>usuario/salir" style="border:none; background:none; color:blue; padding:0;">Cerrar sesión</a> 
        </div>
    </div>
    <hr>