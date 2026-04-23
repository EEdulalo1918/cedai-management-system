<?php
class FotosServicioModel {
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

    // Obtener todas las fotos del servicio con información del servicio
    public function getAllFotosServicio() {
        $sql = "SELECT 
                    fs.`idFoto`, 
                    fs.`nomFoto`, 
                    fs.`idservicio`,
                    s.`nomServicio`,
                    s.`descServicio`
                FROM `fotosservicio` fs
                LEFT JOIN `servicios` s ON fs.`idservicio` = s.`idServicio`
                ORDER BY fs.`idFoto` ASC";
        $stmt = $this->con->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener foto servicio por id con información del servicio
    public function getFotoServicio($id) {
        $stmt = $this->con->prepare("SELECT 
                    fs.`idFoto`, 
                    fs.`nomFoto`, 
                    fs.`idservicio`,
                    s.`nomServicio`,
                    s.`descServicio`
                FROM `fotosservicio` fs
                LEFT JOIN `servicios` s ON fs.`idservicio` = s.`idServicio`
                WHERE fs.`idFoto` = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Obtener todos los servicios para el dropdown o el menu desplegable 
    public function getAllServicios() {
        $sql = "SELECT `idServicio`, `nomServicio`, `descServicio` FROM `servicios` ORDER BY `nomServicio` ASC";
        $stmt = $this->con->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Crear nueva foto servicio
    public function createFotoServicio($data) {
        $stmt = $this->con->prepare("INSERT INTO `fotosservicio` (`nomFoto`, `idservicio`) VALUES (?, ?)");
        return $stmt->execute([$data['nomFoto'], $data['idservicio']]);
    }

    // Actualizar foto servicio
    public function updateFotoServicio($id, $data) {
        $stmt = $this->con->prepare("UPDATE `fotosservicio` SET `nomFoto` = ?, `idservicio` = ? WHERE `idFoto` = ?");
        return $stmt->execute([$data['nomFoto'], $data['idservicio'], $id]);
    }

    // Eliminar foto servicio
    public function deleteFotoServicio($id) {
        // Primero obtenemos el nombre de la foto para eliminarla del servidor
        $foto = $this->getFotoServicio($id);
        if ($foto && $foto['nomFoto']) {
            $rutaArchivo = $this->uploadPath . $foto['nomFoto'];
            if (file_exists($rutaArchivo)) {
                unlink($rutaArchivo);
            }
        }
        
        $stmt = $this->con->prepare("DELETE FROM `fotosservicio` WHERE `idFoto` = ?");
        return $stmt->execute([$id]);
    }

    // Método para obtener la ruta de upload
    public function getUploadPath() {
        return $this->uploadPath;
    }
}
?>