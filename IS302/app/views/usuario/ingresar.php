<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acceso a la Aplicacion</title>
</head>
<body>
    <h2>Acceso a la Aplicacion</h2>
    
    <?php if(!empty($error)): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="post" action="<?php echo RUTA_BASE; ?>usuario/ingresar">
        <label>Usuario:</label><br>
        <input type="text" name="txtUsuario" required><br><br>
        
        <label>Clave:</label><br>
        <input type="password" name="txtClave" required><br><br>
        
        <input type="submit" value="Ingresar">
        <br><br>
        <a href="<?php echo RUTA_BASE; ?>usuario/registrar">Registrar nuevo usuario</a> 
    </form>
</body>
</html>