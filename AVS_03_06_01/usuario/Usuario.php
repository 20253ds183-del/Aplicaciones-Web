<?php
// usuario/Usuario.php
// Modelo de la tabla usuarios: busca al usuario por su clave
// y actualiza su foto de perfil. Todo con sentencias preparadas.
require_once __DIR__ . "/../conexion/conexion.php";

class Usuario {
    private $pdo;

    public function __construct() {
        $conexion = new Conexion();
        $this->pdo = $conexion->conectar();
    }

    // Busca un usuario por su clave (nombre de usuario).
    // Devuelve la fila con sus datos y su perfil, o false si no existe.
    public function buscarPorClave($clave) {
        $sql = "SELECT u.id_u, u.clave_u, u.correo_u, u.contra_u,
                       u.perfil_id, u.foto_u, p.descripcion AS perfil
                FROM usuarios u
                INNER JOIN perfil p ON u.perfil_id = p.id_perfil
                WHERE u.clave_u = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array($clave));
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Busca un usuario por su id, para mostrar su foto en el menu.
    public function buscarPorId($id) {
        $sql = "SELECT id_u, clave_u, correo_u, perfil_id, foto_u
                FROM usuarios WHERE id_u = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array($id));
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Guarda el nombre del archivo de la foto de perfil.
    public function actualizarFoto($id, $foto) {
        $sql = "UPDATE usuarios SET foto_u = ? WHERE id_u = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(array($foto, $id));
    }
}
