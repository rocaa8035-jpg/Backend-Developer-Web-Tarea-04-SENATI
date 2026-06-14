<h2>Modificar Clave</h2> 

<?php if(!empty($error)): ?>
    <p style="color:red;"><?php echo $error; ?></p>
<?php endif; ?>

<form method="post" action="<?php echo RUTA_BASE; ?>usuario/miusuario">
    <table border="0">
        <tr>
            <td>Usuario:</td>
            <td><input type="text" value="<?php echo $_SESSION['usuario_name']; ?>" disabled></td>
        </tr>
        <tr>
            <td>Nueva clave:</td>
            <td><input type="password" name="txtClave" required></td>
        </tr>
        <tr>
            <td>Repita Clave:</td>
            <td><input type="password" name="txtRepitaClave" required></td>
        </tr>
        <tr>
            <td><a href="<?php echo RUTA_BASE; ?>usuario/inicio">Cancelar</a></td> 
            <td align="right"><input type="submit" value="Guardar"></td>
        </tr>
    </table>
</form>