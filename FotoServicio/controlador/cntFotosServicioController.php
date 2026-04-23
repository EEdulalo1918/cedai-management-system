<?php
declare(strict_types=1);
error_reporting(E_ALL);
ini_set('display_errors', '0');

include('../../conexion.php');
include('../modelos/modFotosServicioModel.php');

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }

$con = fncConexcion();
$model = new FotosServicioModel($con);

$action = $_GET['action'] ?? $_POST['action'] ?? null;

// Función para subir imagen y obtener nombre del archivo
function subirImagen($file, $uploadPath) {
    // Validar que sea una imagen
    $tipoArchivo = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $tiposPermitidos = ['jpg', 'jpeg', 'png', 'gif'];
    
    if (!in_array($tipoArchivo, $tiposPermitidos)) {
        throw new Exception('Solo se permiten archivos JPG, JPEG, PNG y GIF');
    }
    
    // Validar tamaño (máximo 5MB)
    if ($file['size'] > 5 * 1024 * 1024) {
        throw new Exception('El archivo es demasiado grande. Máximo 5MB');
    }
    
    // Validar que sea una imagen real
    $check = getimagesize($file['tmp_name']);
    if ($check === false) {
        throw new Exception('El archivo no es una imagen válida');
    }
    
    // Generar nombre único manteniendo la extensión original
    $nombreBase = pathinfo($file['name'], PATHINFO_FILENAME);
    $nombreBase = preg_replace('/[^a-zA-Z0-9_-]/', '_', $nombreBase);
    //$nombreArchivo = $nombreBase . '_' . uniqid() . '.' . $tipoArchivo;
    $nombreArchivo = $nombreBase . '.' . $tipoArchivo;
    $rutaCompleta = $uploadPath . $nombreArchivo;
    
    if (move_uploaded_file($file['tmp_name'], $rutaCompleta)) {
        return $nombreArchivo;
    } else {
        throw new Exception('Error al subir el archivo. Verifique los permisos del directorio.');
    }
}

try {
    switch ($action) {
        case 'list':
            $rows = $model->getAllFotosServicio();
            echo json_encode(['success' => true, 'data' => $rows], JSON_UNESCAPED_UNICODE);
            break;

        case 'get':
            $id = intval($_GET['idFoto'] ?? 0);
            $row = $model->getFotoServicio($id);
            if ($row) {
                echo json_encode(['success' => true, 'data' => $row], JSON_UNESCAPED_UNICODE);
            } else {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'No encontrado']);
            }
            break;

        case 'getServicios':
            // Nuevo endpoint para obtener la lista de servicios
            $servicios = $model->getAllServicios();
            echo json_encode(['success' => true, 'data' => $servicios], JSON_UNESCAPED_UNICODE);
            break;

        case 'create':
            $idservicio = intval($_POST['idservicio'] ?? 0);
            
            if ($idservicio <= 0) {
                throw new Exception('Seleccione un servicio válido');
            }
            
            $nomFoto = '';
            
            if (isset($_FILES['imagenFoto']) && $_FILES['imagenFoto']['error'] === UPLOAD_ERR_OK) {
                $nomFoto = subirImagen($_FILES['imagenFoto'], $model->getUploadPath());
            }
            
            if (empty($nomFoto)) {
                throw new Exception('Error al subir la imagen');
            }
            
            $data = [
                'nomFoto' => $nomFoto,
                'idservicio' => $idservicio
            ];
            $ok = $model->createFotoServicio($data);
            echo json_encode(['success' => $ok, 'message' => $ok ? 'Creado exitosamente' : 'Error al crear']);
            break;

        case 'update':
            $id = intval($_POST['idFoto'] ?? 0);
            $idservicio = intval($_POST['idservicio'] ?? 0);
            
            if ($idservicio <= 0) {
                echo json_encode(['success' => false, 'message' => 'Seleccione un servicio válido']);
                break;
            }
            
            $nomFoto = $_POST['nomFoto'] ?? '';
            
            if (isset($_FILES['imagenFoto']) && $_FILES['imagenFoto']['error'] === UPLOAD_ERR_OK) {
                // Eliminar la imagen anterior si existe
                $fotoAnterior = $model->getFotoServicio($id);
                if ($fotoAnterior && $fotoAnterior['nomFoto']) {
                    $rutaAnterior = $model->getUploadPath() . $fotoAnterior['nomFoto'];
                    if (file_exists($rutaAnterior)) {
                        unlink($rutaAnterior);
                    }
                }
                
                $nomFoto = subirImagen($_FILES['imagenFoto'], $model->getUploadPath());
            }
            
            if (empty($nomFoto)) {
                $fotoActual = $model->getFotoServicio($id);
                $nomFoto = $fotoActual['nomFoto'] ?? '';
            }
            
            if (empty($nomFoto)) {
                throw new Exception('El nombre de la foto es requerido');
            }
            
            $data = [
                'nomFoto' => $nomFoto,
                'idservicio' => $idservicio
            ];
            $ok = $model->updateFotoServicio($id, $data);
            echo json_encode(['success' => $ok, 'message' => $ok ? 'Actualizado exitosamente' : 'Error al actualizar']);
            break;

        case 'delete':
            $id = intval($_POST['idFoto'] ?? $_GET['idFoto'] ?? 0);
            $ok = $model->deleteFotoServicio($id);
            echo json_encode(['success' => $ok, 'message' => $ok ? 'Eliminado exitosamente' : 'Error al eliminar']);
            break;

        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Acción no válida'], JSON_UNESCAPED_UNICODE);
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'message' => 'Error en el servidor', 
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>