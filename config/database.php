<?php
class DataBase{
    private string $host = "localhost";
    private string $dbname = "tienda";
    private string $user = "root";
    private string $pass = "";
    private ?PDO $conexion = null;

    public function conectar () :PDO{
        if ($this->conexion === null) {
            try {
                $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
                $this->conexion = new PDO ($dsn,$this->user,$this->pass);
                $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(["error" => "Error de conexión: " . $e->getMessage()]);
                exit;
            }            
        }
        return $this->conexion;
    }
}