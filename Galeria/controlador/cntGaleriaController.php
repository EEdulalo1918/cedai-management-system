<?php
declare(strict_types=1);
error_reporting(E_ALL);
ini_set('display_errors', '0'); // evitar que warnings rompan el JSON

include('../../conexion.php');
include('../modelos/modGaleriaModel.php');

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }

$con = fncConexcion(); // conexión a la base por PDO
$model = new GaleriaModel($con);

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
    /*
    if ($file['size'] > 5 * 1024 * 1024) {
        throw new Exception('El archivo es demasiado grande. Máximo 5MB');
    }*/
    
    // Validar que sea una imagen real
    $check = getimagesize($file['tmp_name']);
    if ($check === false) {
        throw new Exception('El archivo no es una imagen válida');
    }
    
    // Generar nombre único manteniendo la extensión original
    $nombreBase = pathinfo($file['name'], PATHINFO_FILENAME);
    // Limpiar el nombre base para evitar caracteres especiales
    //$nombreBase = preg_replace('/[^a-zA-Z0-9_-]/', '_', $nombreBase);
    $nombreArchivo = $nombreBase . '.' . $tipoArchivo;
    $rutaCompleta = $uploadPath . $nombreArchivo;
    
    if (move_uploaded_file($file['tmp_name'], $rutaCompleta)) {
        return $nombreArchivo; // retornamos el nombre del archivo
    } else {
        throw new Exception('Error al subir el archivo. Verifique los permisos del directorio.');
    }
}

try {
    switch ($action) {
        case 'list':
            $rows = $model->getAllGaleria();
            echo json_encode(['success' => true, 'data' => $rows], JSON_UNESCAPED_UNICODE);
            break;

        case 'get':
            $id = intval($_GET['idGaleria'] ?? 0);
            $row = $model->getGaleria($id);
            if ($row) {
                echo json_encode(['success' => true, 'data' => $row], JSON_UNESCAPED_UNICODE);
            } else {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'No encontrado']);
            }
            break;

        case 'create':
            $nomImg = $_POST['nomImg'] ?? '';
            
            // nombre del archivo como nomImg
            if (isset($_FILES['imagenGaleria']) && $_FILES['imagenGaleria']['error'] === UPLOAD_ERR_OK) {
                $nomImg = subirImagen($_FILES['imagenGaleria'], $model->getUploadPath());
            }
            
            if (empty($nomImg)) {
                throw new Exception('El nombre de la foto es requerido');
            }
            
            $data = [
                'nomImg' => $nomImg,
            ];
            $ok = $model->createGaleria($data);
            echo json_encode(['success' => $ok, 'message' => $ok ? 'Creado exitosamente' : 'Error al crear']);
            break;

        case 'update':
            $id = intval($_POST['idGaleria'] ?? 0);
            $nomImg = $_POST['nomImg'] ?? '';

            // Si se subió una nueva imagen, usar el nombre del archivo como nomImg
            if (isset($_FILES['imagenGaleria']) && $_FILES['imagenGaleria']['error'] === UPLOAD_ERR_OK) {
                // Eliminar la imagen anterior si existe
                $fotoAnterior = $model->getGaleria($id);
                if ($fotoAnterior && $fotoAnterior['nomImg']) {
                    $rutaAnterior = $model->getUploadPath() . $fotoAnterior['nomImg'];
                    if (file_exists($rutaAnterior)) {
                        unlink($rutaAnterior);
                    }
                }

                $nomImg = subirImagen($_FILES['imagenGaleria'], $model->getUploadPath());
            }

            // Si no se subió nueva imagen y no hay nombre de foto, obtener el actual
            if (empty($nomImg)) {
                $fotoActual = $model->getGaleria($id);
                $nomImg = $fotoActual['nomImg'] ?? '';
            }

            if (empty($nomImg)) {
                throw new Exception('El nombre de la foto es requerido');
            }

            $data = [
                'nomImg' => $nomImg,
            ];
            $ok = $model->updateGaleria($id, $data);
            echo json_encode(['success' => $ok, 'message' => $ok ? 'Actualizado exitosamente' : 'Error al actualizar']);
         break;

        case 'delete':
            $id = intval($_POST['idGaleria'] ?? $_GET['idGaleria'] ?? 0);
            $ok = $model->deleteGaleria($id);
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