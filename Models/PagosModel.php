<?php 
class PagosModel extends Query{
	private $id_paciente, $id_cita, $monto, $metodo_pago, $fecha_pago, $estado, $id;
	public function __construct()
	{
		parent::__construct();
	}

	public function getPagos()
	{
		$sql="SELECT p.*, pac.nombres, pac.apellidos, pac.dni, pac.foto, c.fecha as fecha_cita, c.motivo 
              FROM pagos p
              INNER JOIN pacientes pac ON p.id_paciente = pac.id
              LEFT JOIN citas c ON p.id_cita = c.id";
		$data=$this->selectAll($sql);
		return $data;
	}

	public function getPagosPorFecha(string $fecha)
	{
		$sql="SELECT p.*, pac.nombres, pac.apellidos, pac.dni, pac.foto, c.fecha as fecha_cita, c.motivo 
              FROM pagos p
              INNER JOIN pacientes pac ON p.id_paciente = pac.id
              LEFT JOIN citas c ON p.id_cita = c.id
              WHERE DATE(p.fecha_pago) = ?";
		return $this->selectAll($sql, array($fecha));
	}

    public function getPacientes()
    {
        $sql = "SELECT id, nombres, apellidos, dni FROM pacientes WHERE estado = 1";
        return $this->selectAll($sql);
    }

    public function getCitas()
    {
        $sql = "SELECT id, id_paciente, fecha, motivo FROM citas WHERE estado != 'Cancelada'";
        return $this->selectAll($sql);
    }

	public function registrarPago(int $id_paciente, $id_cita, float $monto, string $metodo_pago, string $fecha_pago, string $estado, string $tipo_documento, string $num_documento)
	{
		$this->id_paciente=$id_paciente;
		$this->id_cita= empty($id_cita) ? null : $id_cita;
		$this->monto=$monto;
		$this->metodo_pago=$metodo_pago;
        $this->fecha_pago=$fecha_pago;
		$this->estado=$estado;
		
        $sql="INSERT INTO pagos(id_paciente, id_cita, monto, metodo_pago, fecha_pago, estado, tipo_documento, num_documento) VALUES(?,?,?,?,?,?,?,?)";
        $datos=array($this->id_paciente, $this->id_cita, $this->monto, $this->metodo_pago, $this->fecha_pago, $this->estado, $tipo_documento, $num_documento);
        $data=$this->save($sql, $datos);
        if ($data==1) {
            $res = $this->select("SELECT id FROM pagos ORDER BY id DESC LIMIT 1");
            return $res ? (int)$res['id'] : 0;
        }else{
            return 0;
        }
	}

	public function modificarPago(int $id_paciente, $id_cita, float $monto, string $metodo_pago, string $fecha_pago, string $estado, string $tipo_documento, string $num_documento, int $id)
	{
		$this->id_paciente=$id_paciente;
		$this->id_cita= empty($id_cita) ? null : $id_cita;
		$this->monto=$monto;
		$this->metodo_pago=$metodo_pago;
        $this->fecha_pago=$fecha_pago;
		$this->estado=$estado;
		$this->id=$id;
		
        $sql="UPDATE pagos SET id_paciente=?, id_cita=?, monto=?, metodo_pago=?, fecha_pago=?, estado=?, tipo_documento=?, num_documento=? WHERE id=?";
        $datos=array($this->id_paciente, $this->id_cita, $this->monto, $this->metodo_pago, $this->fecha_pago, $this->estado, $tipo_documento, $num_documento, $this->id);
        $data=$this->save($sql, $datos);
        if ($data==1) {
            $res="modificado";
        }else{
            $res="error";
        }
		
		return $res;
	}

	public function editarPago(int $id)
	{
		$sql="SELECT p.*, pac.nombres, pac.apellidos, pac.dni, pac.direccion 
              FROM pagos p
              INNER JOIN pacientes pac ON p.id_paciente = pac.id 
              WHERE p.id=$id";
		$data=$this->select($sql);
		return $data;
	}

	public function accionPago(string $estado, int $id)
	{
		$this->id=$id;
		$this->estado=$estado;
		$sql="UPDATE pagos SET estado=? WHERE id=?";
		$datos=array($this->estado, $this->id);
		$data=$this->save($sql,$datos);
		return $data;
	}

    public function getUltimoPago(int $id_paciente) {
        $sql = "SELECT id FROM pagos WHERE id_paciente=$id_paciente ORDER BY id DESC LIMIT 1";
        return $this->select($sql);
    }

    public function getProductosActivos() {
        $sql = "SELECT id, codigo, nombre, precio_venta, stock_actual FROM productos WHERE estado = 1 AND stock_actual > 0";
        return $this->selectAll($sql);
    }

    public function getServiciosActivos() {
        $sql = "SELECT id, servicio, monto FROM servicios WHERE estado = 1 ORDER BY servicio ASC";
        return $this->selectAll($sql);
    }

    public function registrarPagoServicio(int $id_pago, int $id_servicio, int $cantidad, float $precio_unitario, float $subtotal) {
        $sql = "INSERT INTO pago_servicios (id_pago, id_servicio, cantidad, precio_unitario, subtotal) VALUES (?,?,?,?,?)";
        return $this->save($sql, array($id_pago, $id_servicio, $cantidad, $precio_unitario, $subtotal));
    }

    public function getServiciosPorPago(int $id_pago) {
        $sql = "SELECT ps.*, s.servicio AS nombre 
                FROM pago_servicios ps 
                INNER JOIN servicios s ON ps.id_servicio = s.id 
                WHERE ps.id_pago = $id_pago";
        return $this->selectAll($sql);
    }

    public function registrarPagoProducto(int $id_pago, int $id_producto, int $cantidad, float $precio_unitario, float $subtotal) {
        $sql = "INSERT INTO pago_productos (id_pago, id_producto, cantidad, precio_unitario, subtotal) VALUES (?,?,?,?,?)";
        return $this->save($sql, array($id_pago, $id_producto, $cantidad, $precio_unitario, $subtotal));
    }

    public function registrarKardexSalida($id_producto, $cantidad, $precio_unitario, $tipo_documento, $numero_documento, $id_pago, $descripcion) {
        $prod = $this->select("SELECT stock_actual, nombre FROM productos WHERE id = $id_producto");
        if (!$prod) return false;
        
        $stock_anterior = (int)$prod['stock_actual'];
        $stock_nuevo = $stock_anterior - $cantidad;
        
        $sql = "INSERT INTO kardex (id_producto, tipo_movimiento, cantidad, precio_unitario, tipo_documento, numero_documento, id_pago, fecha, stock_anterior, stock_nuevo, descripcion) VALUES (?, 'Salida', ?, ?, ?, ?, ?, NOW(), ?, ?, ?)";
        $datos = array($id_producto, $cantidad, $precio_unitario, $tipo_documento, $numero_documento, $id_pago, $stock_anterior, $stock_nuevo, $descripcion);
        $resKardex = $this->save($sql, $datos);
        
        if ($resKardex == 1) {
            $sqlProd = "UPDATE productos SET stock_actual = ? WHERE id = ?";
            $this->save($sqlProd, array($stock_nuevo, $id_producto));
            return true;
        }
        return false;
    }

    public function registrarKardexEntrada($id_producto, $cantidad, $precio_unitario, $tipo_documento, $numero_documento, $id_pago, $descripcion) {
        $prod = $this->select("SELECT stock_actual, nombre FROM productos WHERE id = $id_producto");
        if (!$prod) return false;
        
        $stock_anterior = (int)$prod['stock_actual'];
        $stock_nuevo = $stock_anterior + $cantidad;
        
        $sql = "INSERT INTO kardex (id_producto, tipo_movimiento, cantidad, precio_unitario, tipo_documento, numero_documento, id_pago, fecha, stock_anterior, stock_nuevo, descripcion) VALUES (?, 'Entrada', ?, ?, ?, ?, ?, NOW(), ?, ?, ?)";
        $datos = array($id_producto, $cantidad, $precio_unitario, $tipo_documento, $numero_documento, $id_pago, $stock_anterior, $stock_nuevo, $descripcion);
        $resKardex = $this->save($sql, $datos);
        
        if ($resKardex == 1) {
            $sqlProd = "UPDATE productos SET stock_actual = ? WHERE id = ?";
            $this->save($sqlProd, array($stock_nuevo, $id_producto));
            return true;
        }
        return false;
    }

    public function getProductosPorPago(int $id_pago) {
        $sql = "SELECT pp.*, p.nombre, p.codigo 
                FROM pago_productos pp 
                INNER JOIN productos p ON pp.id_producto = p.id 
                WHERE pp.id_pago = $id_pago";
        return $this->selectAll($sql);
    }

    public function getUltimoNumDocumento(string $tipo_documento) {
        $sql = "SELECT num_documento FROM pagos WHERE tipo_documento = ? ORDER BY id DESC LIMIT 1";
        return $this->select($sql, [$tipo_documento]);
    }

    public function getPagosRango(string $desde, string $hasta) {
        $sql = "SELECT p.*, pac.nombres, pac.apellidos, pac.dni, c.fecha as fecha_cita, c.motivo 
                FROM pagos p
                INNER JOIN pacientes pac ON p.id_paciente = pac.id
                LEFT JOIN citas c ON p.id_cita = c.id
                WHERE DATE(p.fecha_pago) BETWEEN ? AND ?
                ORDER BY p.fecha_pago ASC";
        return $this->selectAll($sql, array($desde, $hasta));
    }
}
?>
