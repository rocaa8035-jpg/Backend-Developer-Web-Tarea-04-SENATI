<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de usuario</title>
</head>
<body>
    <h2>Registro de usuario</h2>

    <?php if(!empty($error)): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="post" action="<?php echo RUTA_BASE; ?>usuario/registrar">
        <table border="0">
            <tr>
                <td>Usuario:</td>
                <td><input type="text" name="txtUsuario" required></td>
                <td>Nombres:</td>
                <td><input type="text" name="txtNombres" required></td>
            </tr>
            <tr>
                <td>Nueva clave:</td>
                <td><input type="password" name="txtClave" required></td>
                <td>Apellidos:</td>
                <td><input type="text" name="txtApellidos" required></td>
            </tr>
            <tr>
                <td>Repita Clave:</td>
                <td><input type="password" name="txtRepitaClave" required></td>
                <td>e-mail:</td>
                <td><input type="email" name="txtEmail" required></td>
            </tr>
            <tr>
                <td><a href="<?php echo RUTA_BASE; ?>usuario/ingresar">Cancelar</a></td>
                <td colspan="3" align="right"><input type="submit" value="Registrar"></td>
            </tr>
        </table>
    </form>
</body>
</html>