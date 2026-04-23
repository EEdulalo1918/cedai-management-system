<?php
declare(strict_types=1);
error_reporting(E_ALL);
ini_set('display_errors', '0'); // evitar que warnings rompan el JSON

include('../../conexion.php');
include('../modelos/modServiciosModel.php');

header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }

$con = fncConexcion(); // conexión a la base por PDO
$model = new ServiciosModel($con);

$action = $_GET['action'] ?? $_POST['action'] ?? null;

try {
    switch ($action) {
        case 'list':
            $rows = $model->getAllServicios();
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => true, 'data' => $rows], JSON_UNESCAPED_UNICODE);
            break;

        case 'get':
            $id = intval($_GET['idServicio'] ?? 0);
            $row = $model->getServicios($id);
            header('Content-Type: application/json; charset=utf-8');
            if ($row) {
                echo json_encode(['success' => true, 'data' => $row], JSON_UNESCAPED_UNICODE);
            } else {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'No encontrado']);
            }
            break;

        case 'insert':
            $NombreServico = $_POST['txtNombreSvc'] ?? '';
            $descripcion = $_POST['atxtDescripcion'] ?? '';

            $ok = $model->insertServicios($NombreServico, $descripcion);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => $ok, 'message' => $ok ? 'Insertado' : 'No se pudo insertar'], JSON_UNESCAPED_UNICODE);
            break;

        case 'update':
            $id = intval($_POST['idServicio'] ?? 0);
            $NombreServico = $_POST['txtNombreSvc'] ?? '';
            $descripcion = $_POST['atxtDescripcion'] ?? '';

            $ok = $model->updateServicios($id,$NombreServico, $descripcion);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => $ok, 'message' => $ok ? 'Actualizado' : 'No se pudo actualizar'], JSON_UNESCAPED_UNICODE);
            break;

        case 'delete':
            $id = intval($_POST['idServicio'] ?? $_GET['idServicio'] ?? 0);
            $ok = $model->deleteServicios($id);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => $ok], JSON_UNESCAPED_UNICODE);
            break;

        default:
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'Acción no válida'], JSON_UNESCAPED_UNICODE);
    }
} catch (Throwable $e) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'message' => 'Error en el servidor', 'error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
?>