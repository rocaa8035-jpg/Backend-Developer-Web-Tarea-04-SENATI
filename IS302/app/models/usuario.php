<?php
require_once("conexion.php");

class Usuario {
    public $id;
    public $usuario;
    public $clave;
    public $nombres;
    public $apellidos;
    public $email;

    // Verificar credenciales (Login)
    public function verificarCredenciales($usuario, $clave) {
        $cnx = Conexion::getConexionMySQL();
        $snt = $cnx->prepare("SELECT * FROM usuarios WHERE usuario = :usuario");
        $snt->bindValue(":usuario", $usuario);
        $snt->execute();
        $fila = $snt->fetch(PDO::FETCH_ASSOC);

        if ($fila && password_verify($clave, $fila['clave'])) {
            $this->id = $fila['id_usuario'];
            $this->usuario = $fila['usuario'];
            $this->nombres = $fila['nombres'];
            $this->apellidos = $fila['apellidos'];
            $this->email = $fila['email'];
            return $this;
        }
        return null;
    }

    // Verificar si un nombre de usuario ya existe
    public function existeUsuario($usuario) {
        $cnx = Conexion::getConexionMySQL();
        $snt = $cnx->prepare("SELECT COUNT(*) FROM usuarios WHERE usuario = :usuario");
        $snt->bindValue(":usuario", $usuario);
        $snt->execute();
        return $snt->fetchColumn() > 0;
    }

    // Registrar nuevo usuario
    public function registrar($usuario, $clave, $nombres, $apellidos, $email) {
        $cnx = Conexion::getConexionMySQL();
        $snt = $cnx->prepare("INSERT INTO usuarios (usuario, clave, nombres, apellidos, email) VALUES (:usuario, :clave, :nombres, :apellidos, :email)");
        
        // Encriptamos la clave por seguridad
        $claveHash = password_hash($clave, PASSWORD_BCRYPT);

        $snt->bindValue(":usuario", $usuario);
        $snt->bindValue(":clave", $claveHash);
        $snt->bindValue(":nombres", $nombres);
        $snt->bindValue(":apellidos", $apellidos);
        $snt->bindValue(":email", $email);
        return $snt->execute();
    }

    // Actualizar clave
    public function actualizarClave($id, $nuevaClave) {
        $cnx = Conexion::getConexionMySQL();
        $snt = $cnx->prepare("UPDATE usuarios SET clave = :clave WHERE id_usuario = :id");
        $claveHash = password_hash($nuevaClave, PASSWORD_BCRYPT);
        $snt->bindValue(":clave", $claveHash);
        $snt->bindValue(":id", $id);
        return $snt->execute();
    }
}
?>