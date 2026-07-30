<?php
require_once __DIR__ . '/../config/database.php';
class WatchList {
    private PDO $conexion;

    public function __construct(){
        $db = new DataBase();
        $this->conexion = $db->conectar();
    }

    public function obtenerTodos():array{
        $qery = "SELECT * FROM watchlist";
        $stmt = $this->conexion->query($qery);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function crear (array $datos) : int {
         $qery = "INSERT INTO watchlist (cripto_id,nombre,precio_compra,notas) VALUES (?,?,?,?)";
         $stmt = $this->conexion->prepare($qery);
         $stmt->execute([
            $datos["cripto_id"],
            $datos["nombre"],
            $datos["precio_compra"],
            $datos["notas"] ?? null
         ]);
         $ultimoId = (int)$this->conexion->lastInsertId();
         return $ultimoId;
    }

    public function eliminar(int $id):bool {
        $qery = "DELETE FROM watchlist WHERE id = ?";
        $stmt = $this->conexion->prepare($qery);
        $stmt->execute([$id]);
        if ($stmt->rowCount()>0) {
            return true;
        }else{
            return false;
        }
    }


}

$objeto = new WatchList();
/*$datos = [
    "cripto_id" => "etherium",
    "nombre" => "Etherium",
    "precio_compra" => 150000,
    "notas" => "precio un poco razonable se le puede sacar provecho"
];*/

//$objeto->crear($datos);
    
$objeto->eliminar(2);
