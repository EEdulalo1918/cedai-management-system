<?php
class ServiciosModel {
    /*@var PDO */
    private $con;
    private $uploadPath;

    public function __construct($con) {
        $this->con = $con; // PDO
    }

//obtenemos todo los servicios
    public function getAllServicios() {
        $sql = "SELECT `idServicio`, `nomServicio`, `descServicio` FROM `servicios` ORDER BY `idServicio` ASC";
        $stmt = $this->con->query($sql);
        return $stmt->fetchAll(); // array<assoc>
    }

    //obtener recuerdo por el id 
    public function getServicios($id) {
        $stmt = $this->con->prepare("SELECT `idServicio`, `nomServicio`, `descServicio` FROM `servicios` WHERE `idServicio` = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(); // assoc|false
    }

    //para agregrar un nuevo recuerdo
    public function insertServicios($nomServicio, $descServicio) {
        $stmt = $this->con->prepare("INSERT INTO `servicios` (`nomServicio`, `descServicio`) VALUES (?, ?)");
        return $stmt->execute([$nomServicio, $descServicio]);
    }

    //actualizar el recuerdo
    public function updateServicios($id, $nomServicio, $descServicio) {
        
            $stmt = $this->con->prepare("UPDATE `servicios` SET `nomServicio`=?, `descServicio`=? WHERE `idServicio`=?");
            return $stmt->execute([$nomServicio, $descServicio,$id]);
    }

    //eliminar recuerdo
    public function deleteServicios($id) {
        $stmt = $this->con->prepare("DELETE FROM `servicios` WHERE `idServicio`=?");
        return $stmt->execute([$id]);
    }


}
?>