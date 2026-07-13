<?php
class ServiciosModel extends Query {
    public function __construct() {
        parent::__construct();
    }

    public function getServicios() {
        $sql = "SELECT id, servicio, monto, descripcion, estado FROM servicios ORDER BY id ASC";
        return $this->selectAll($sql);
    }

    public function getServicio(int $id) {
        $sql = "SELECT id, servicio, monto, descripcion, estado FROM servicios WHERE id = ?";
        return $this->select($sql, [$id]);
    }

    public function registrarServicio(string $servicio, float $monto, string $descripcion) {
        $sql = "INSERT INTO servicios (servicio, monto, descripcion) VALUES (?, ?, ?)";
        $data = $this->save($sql, [$servicio, $monto, $descripcion]);
        return ($data == 1) ? "ok" : "error";
    }

    public function modificarServicio(int $id, string $servicio, float $monto, string $descripcion) {
        $sql = "UPDATE servicios SET servicio = ?, monto = ?, descripcion = ? WHERE id = ?";
        $data = $this->save($sql, [$servicio, $monto, $descripcion, $id]);
        return ($data == 1) ? "modificado" : "error";
    }

    public function eliminarServicio(int $id) {
        $sql = "UPDATE servicios SET estado = 0 WHERE id = ?";
        $data = $this->save($sql, [$id]);
        return ($data == 1) ? 1 : 0;
    }

    public function accionServicio(int $estado, int $id) {
        $sql = "UPDATE servicios SET estado = ? WHERE id = ?";
        $data = $this->save($sql, [$estado, $id]);
        return ($data == 1) ? 1 : 0;
    }
}
?>
