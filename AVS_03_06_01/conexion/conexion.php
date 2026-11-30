<?php
// conexion/conexion.php
// Conexion a la base de datos bd_awmixto con PDO.
// Se usa root sin contrasena, como viene XAMPP por defecto.
class Conexion {
    private $host = "localhost";
    private $db = "bd_awmixto";
    private $usuario = "root";
    private $clave = "";
    private $pdo;

    public function conectar() {
        try {
            $this->pdo = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db . ";charset=utf8",
                $this->usuario,
                $this->clave
            );
            // Que los errores de la base se muestren como excepciones.
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->pdo;
        } catch (PDOException $e) {
            die("No se pudo conectar a la base de datos: " . $e->getMessage());
        }
    }
}
