<?php
class HorariosModel extends Query {
    private $id, $id_usuario, $dia, $hora_inicio, $hora_fin, $estado;
    
    public function __construct() {
        parent::__construct();
    }
    
    public function getUsuarios() {
        // Obtenemos solo usuarios activos que no sean pacientes
        $sql = "SELECT id_usuario as id, CONCAT(nombres, ' ', apellidos) as nombre FROM usuarios WHERE activo = 1 AND rol != 6";
        return $this->selectAll($sql);
    }

    public function getHorarios() {
        $sql = "SELECT h.id, u.nombres, u.apellidos, h.dia, h.hora_inicio, h.hora_fin, h.estado, h.id_usuario 
                FROM horarios h 
                INNER JOIN usuarios u ON h.id_usuario = u.id_usuario";
        return $this->selectAll($sql);
    }
    
    public function getHorariosPorDia($id_usuario, $dia) {
        $sql = "SELECT hora_inicio, hora_fin FROM horarios WHERE id_usuario = ? AND dia = ? AND estado = 1";
        $datos = array($id_usuario, $dia);
        return $this->selectAll($sql, $datos);
    }
    
    public function eliminarHorariosDia($id_usuario, $dia) {
        $sql = "DELETE FROM horarios WHERE id_usuario = ? AND dia = ?";
        $datos = array($id_usuario, $dia);
        $this->save($sql, $datos);
        return true;
    }
    
    public function registrarHorario($id_usuario, $dia, $hora_inicio, $hora_fin) {
        $this->id_usuario = $id_usuario;
        $this->dia = $dia;
        $this->hora_inicio = $hora_inicio;
        $this->hora_fin = $hora_fin;
        
        $sql = "INSERT INTO horarios (id_usuario, dia, hora_inicio, hora_fin) VALUES (?,?,?,?)";
        $datos = array($this->id_usuario, $this->dia, $this->hora_inicio, $this->hora_fin);
        $data = $this->save($sql, $datos);
        if ($data == 1) {
            $res = "ok";
        } else {
            $res = "error";
        }
        return $res;
    }
    
    public function modificarHorario($id, $id_usuario, $dia, $hora_inicio, $hora_fin) {
        $this->id = $id;
        $this->id_usuario = $id_usuario;
        $this->dia = $dia;
        $this->hora_inicio = $hora_inicio;
        $this->hora_fin = $hora_fin;
        
        $sql = "UPDATE horarios SET id_usuario = ?, dia = ?, hora_inicio = ?, hora_fin = ? WHERE id = ?";
        $datos = array($this->id_usuario, $this->dia, $this->hora_inicio, $this->hora_fin, $this->id);
        $data = $this->save($sql, $datos);
        if ($data == 1) {
            $res = "modificado";
        } else {
            $res = "error";
        }
        return $res;
    }
    
    public function getMedicoPorId($id) {
        $sql = "SELECT u.id_usuario AS id, u.nombres, u.apellidos, u.documento AS dni, u.celular, u.correo, r.descripcion AS rol_nombre, u.foto AS fotousuario 
                FROM usuarios u 
                INNER JOIN rol r ON u.rol = r.id_rol 
                WHERE u.id_usuario = ? AND u.activo = 1";
        return $this->select($sql, [$id]);
    }

    public function editarHorario($id) {
        $sql = "SELECT * FROM horarios WHERE id = $id";
        return $this->select($sql);
    }
    
    public function accionHorario($estado, $id) {
        $this->id = $id;
        $this->estado = $estado;
        $sql = "UPDATE horarios SET estado = ? WHERE id = ?";
        $datos = array($this->estado, $this->id);
        $data = $this->save($sql, $datos);
        return $data;
    }
}
?>
