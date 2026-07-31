<?php
header("Content-Type: application/json");
require_once __DIR__ . '/models/WatchList.php';
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, X-API-KEY");


if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$watchList = new WatchList();

$metodo = $_SERVER['REQUEST_METHOD'];

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$segmentos = explode('/', trim($uri, '/'));

$indice = array_search('watchlist',$segmentos);
$id = $segmentos[$indice +1] ?? null;

function responderExito(int $codigo, mixed $datos){
    http_response_code($codigo);
    echo json_encode($datos);
}
function responderError(int $codigo, string $mensaje){
    http_response_code($codigo);
    echo json_encode(["error"=>$mensaje]);
    exit;
}

switch ($metodo) {
    case 'GET':
        if ($id) {
            $resultado = $watchList->buscarPorId((int)$id);
            if ($resultado) {
                responderExito(200,$resultado);
            }else{
                responderError(404,"cripto no encontrada");
            }
        }else{
            $resultado = $watchList->obtenerTodos();
            responderExito(200,$resultado);
        }       
        break;
    case 'POST':
        $json = file_get_contents("php://input");
        $datos = json_decode($json,true);
        if (!isset($datos["cripto_id"]) || !isset($datos["nombre"]) || !isset($datos["precio_compra"])) {
            responderError(400,"todos lo campos deben estar completos!!");           
        }else{
            $nuevoId = $watchList->crear($datos);
            $resultado =  $watchList->buscarPorId($nuevoId);
            responderExito(201,$resultado);
        }
        break;
    case 'DELETE':
        if ($id) {
            $eliminado = $watchList->eliminar((int)$id);
            if ($eliminado) {               
                responderExito(200,["mensaje" => "Eliminado correctamente"]);
            }else{
                responderError(404,"cripto no encontrada, no se elimino!");
            }
        }else{
            responderError(400,"debes especificar un id para eliminar");
        }
        break;
    default:
        break;
}