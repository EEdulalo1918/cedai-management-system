<?php
class AvisosModel {
    /*@var PDO */
    private $con;
    private $uploadPath;

    public function __construct($con) {
        $this->con = $con; // PDO
        $this->uploadPath = __DIR__ . '/../assets/img/';
        if (!file_exists($this->uploadPath)) {
            mkdir($this->uploadPath, 0777, true);
        }
    }
//obtenemos todo los aviso
    public function getAllAvisos() {
        $sql = "SELECT `idAviso`, `titulo`, `descAviso`, `fechaHora`, `img`, `estado` FROM `aviso` ORDER BY `idAviso` ASC";
        $stmt = $this->con->query($sql);
        return $stmt->fetchAll(); // array<assoc>
    }

    //obtener recuerdo por el id 
    public function getAvisos($id) {
        $stmt = $this->con->prepare("SELECT `idAviso`, `titulo`, `descAviso`, `fechaHora`, `img`, `estado` FROM `aviso` WHERE `idAviso` = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(); // assoc|false
    }

    //para agregrar un nuevo recuerdo
    public function insertAvisos($titulo, $descAviso,$fechaHora, $img = null, $estado) {
        $stmt = $this->con->prepare("INSERT INTO `aviso` (`titulo`, `descAviso`, `fechaHora`, `img`, `estado`) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$titulo, $descAviso, $fechaHora, $img, $estado]);
    }

    //actualizar el recuerdo
    public function updateAvisos($id, $titulo, $descAviso,$fechaHora, $img = null, $estado) {
        if ($img !== null) {
            $stmt = $this->con->prepare("UPDATE `aviso` SET `titulo`=?, `descAviso`=?, `fechaHora`=? ,`img`=?, `estado`=? WHERE `idAviso`=?");
            return $stmt->execute([$titulo, $descAviso,$fechaHora, $img, $estado, $id]);
        } else {
            $stmt = $this->con->prepare("UPDATE `aviso` SET `titulo`=?, `descAviso`=?, `fechaHora`=?, `estado`=? WHERE `idAviso`=?");
            return $stmt->execute([$titulo, $descAviso,$fechaHora, $estado, $id]);
        }
    }

    //eliminar recuerdo
    public function deleteAvisos($id) {
        // eliminar imagen física si existe
        $anterior = $this->getImagenNombre($id);
        if ($anterior && !empty($anterior['img'])) {
            $ruta = $this->uploadPath . basename($anterior['img']);
            if (is_file($ruta)) { @unlink($ruta); }
        }
        $stmt = $this->con->prepare("DELETE FROM `aviso` WHERE `idAviso`=?");
        return $stmt->execute([$id]);
    }

    //obtener el titulo de la imagen para el CRUD
    public function getImagenNombre($id) {
        $stmt = $this->con->prepare("SELECT `img` FROM `aviso` WHERE `idAviso`=?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    //guardar imagen
    public function guardarImagen($file) {
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Error al subir la imagen.');
        }
        // Validar tipo
        $allowed = ['image/gif'  => 'gif','image/jpeg' => 'jpeg','image/png' => 'png','image/jpg' => 'jpg'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!array_key_exists($mime, $allowed)) {
        throw new Exception('Formato de imagen no permitido.');
        }

        // Generar titulo único y mover a la carpeta 
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $nuevoNombre = uniqid('EJ_', true) . '.' . strtolower($ext);
        $destino = $this->uploadPath . $nuevoNombre;
        if (!move_uploaded_file($file['tmp_name'], $destino)) {
            throw new Exception('No se pudo mover la imagen.');
        }
        return $nuevoNombre;
    }

    public function eliminarImagen($titulo) {
        if (!$titulo) return false;
        $ruta = $this->uploadPath . basename($titulo);
        if (is_file($ruta)) { return @unlink($ruta); }
        return true;
    }


}
?>