<?php 
class OdontogramasModel extends Query{
    public function __construct() {
        parent::__construct();
        // Crear tabla rayos_x si no existe
        try {
            $this->execute("CREATE TABLE IF NOT EXISTS rayos_x (
                id INT AUTO_INCREMENT PRIMARY KEY,
                id_paciente INT NOT NULL,
                nombre_archivo VARCHAR(255) NOT NULL,
                ruta VARCHAR(500) NOT NULL,
                descripcion VARCHAR(255) DEFAULT '',
                fecha_subida DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (id_paciente) REFERENCES pacientes(id) ON DELETE CASCADE
            )");
        } catch (Throwable $e) {}
    }

    public function getPacientes() {
        $sql = "SELECT id, dni, nombres, apellidos, fecha_nacimiento FROM pacientes WHERE estado=1";
        return $this->selectAll($sql);
    }

    public function getServicios() {
        $sql = "SELECT * FROM servicios ORDER BY id ASC";
        return $this->selectAll($sql);
    }

    public function getProductosActivos() {
        $sql = "SELECT id, codigo, nombre, precio_venta, stock_actual FROM productos WHERE estado = 1 AND stock_actual > 0";
        return $this->selectAll($sql);
    }

    public function getPacienteInfo(int $id) {
        $sql = "SELECT id, dni, nombres, apellidos, fecha_nacimiento, historial_medico, telefono, correo FROM pacientes WHERE id=?";
        return $this->select($sql, [$id]);
    }

    public function getOdontograma(int $id_paciente) {
        $sql = "SELECT * FROM odontogramas WHERE id_paciente=$id_paciente ORDER BY id DESC LIMIT 1";
        return $this->select($sql);
    }

    public function guardarOdontograma(int $id_paciente, string $datos_json) {
        $existe = $this->select("SELECT id FROM odontogramas WHERE id_paciente=$id_paciente");
        if(empty($existe)) {
            $sql = "INSERT INTO odontogramas(id_paciente, datos_json) VALUES(?,?)";
            $data = $this->save($sql, [$id_paciente, $datos_json]);
        } else {
            $sql = "UPDATE odontogramas SET datos_json=? WHERE id_paciente=?";
            $data = $this->save($sql, [$datos_json, $id_paciente]);
        }
        return ($data == 1) ? "ok" : "error";
    }
    public function getPagosPaciente(int $id_paciente) {
        $sql = "SELECT SUM(monto) AS total_pagado FROM pagos WHERE id_paciente=$id_paciente AND estado != 'Anulado'";
        return $this->select($sql);
    }

    public function guardarProforma(int $id_paciente, float $monto_total) {
        $existe = $this->select("SELECT id FROM proformas WHERE id_paciente=$id_paciente");
        if(empty($existe)) {
            $sql = "INSERT INTO proformas(id_paciente, monto_total) VALUES(?,?)";
            $data = $this->save($sql, [$id_paciente, $monto_total]);
        } else {
            $sql = "UPDATE proformas SET monto_total=? WHERE id_paciente=?";
            $data = $this->save($sql, [$monto_total, $id_paciente]);
        }
        return ($data == 1) ? "ok" : "error";
    }

    public function tieneProforma(int $id_paciente) {
        $existe = $this->select("SELECT id FROM proformas WHERE id_paciente=$id_paciente");
        return !empty($existe);
    }

    public function getProforma(int $id_paciente) {
        return $this->select("SELECT monto_total FROM proformas WHERE id_paciente=?", [$id_paciente]);
    }

    /* ===== RAYOS X ===== */
    public function getRayosX(int $id_paciente) {
        $sql = "SELECT * FROM rayos_x WHERE id_paciente=? ORDER BY fecha_subida DESC";
        return $this->selectAll($sql, [$id_paciente]);
    }

    public function guardarRayoX(int $id_paciente, string $nombre_archivo, string $ruta, string $descripcion = '') {
        $sql = "INSERT INTO rayos_x(id_paciente, nombre_archivo, ruta, descripcion) VALUES(?,?,?,?)";
        $data = $this->save($sql, [$id_paciente, $nombre_archivo, $ruta, $descripcion]);
        return ($data == 1) ? "ok" : "error";
    }

    public function eliminarRayoX(int $id) {
        $reg = $this->select("SELECT ruta FROM rayos_x WHERE id=?", [$id]);
        if (!empty($reg)) {
            $ruta_absoluta = __DIR__ . '/../' . $reg['ruta'];
            if (file_exists($ruta_absoluta)) {
                unlink($ruta_absoluta);
            }
        }
        $sql = "DELETE FROM rayos_x WHERE id=?";
        $data = $this->save($sql, [$id]);
        return ($data == 1) ? "ok" : "error";
    }
}
?>
