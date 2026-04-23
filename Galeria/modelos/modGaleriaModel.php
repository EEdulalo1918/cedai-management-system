<?php
class GaleriaModel {
    private $con;
    private $uploadPath;
    
    public function __construct($con) {
        $this->con = $con; // PDO
        $this->uploadPath = __DIR__ . '/../assets/img/';
        
        // Crear directorio si no existe
        if (!file_exists($this->uploadPath)) {
            mkdir($this->uploadPath, 0777, true);
        }
    }

    // Obtener todas las fotos del servicio
    public function getAllGaleria() {
        $sql = "SELECT `idGaleria`, `nomImg` FROM `galeria` ORDER BY `idGaleria` ASC";
        $stmt = $this->con->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener foto servicio por id
    public function getGaleria($id) {
        $stmt = $this->con->prepare("SELECT `idGaleria`, `nomImg` FROM `galeria` WHERE `idGaleria` = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Crear nueva foto servicio
    public function createGaleria($data) {
        $stmt = $this->con->prepare("INSERT INTO `galeria` (`nomImg`) VALUES (?)");
        return $stmt->execute([$data['nomImg']]);
    }

    // Actualizar foto servicio
    public function updateGaleria($id, $data) {
        $stmt = $this->con->prepare("UPDATE `galeria` SET `nomImg` = ? WHERE `idGaleria` = ?");
        return $stmt->execute([$data['nomImg'], $id]);
    }

    // Eliminar foto servicio
    public function deleteGaleria($id) {
        // Primero obtenemos el nombre de la foto para eliminarla del servidor
        $foto = $this->getGaleria($id);
        if ($foto && $foto['nomImg']) {
            $rutaArchivo = $this->uploadPath . $foto['nomImg'];
            if (file_exists($rutaArchivo)) {
                unlink($rutaArchivo);
            }
        }
        
        $stmt = $this->con->prepare("DELETE FROM `galeria` WHERE `idGaleria` = ?");
        return $stmt->execute([$id]);
    }

    // Método para obtener la ruta de upload (opcional, útil para el controlador)
    public function getUploadPath() {
        return $this->uploadPath;
    }
}
?>