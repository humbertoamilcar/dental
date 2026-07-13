<?php 
class PacientesModel extends Query{
	private $dni, $nombres, $apellidos, $telefono, $correo, $direccion, $fecha_nacimiento, $historial_medico, $id, $estado;
	public function __construct()
	{
		parent::__construct();
	}

	public function getPacientes()
	{
		$sql="SELECT * FROM pacientes";
		$data=$this->selectAll($sql);
		return $data;
	}

	public function getSolicitudesAcceso()
	{
		$sql="SELECT * FROM solicitudes_acceso WHERE estado = 0";
		return $this->selectAll($sql);
	}

	public function registrarPaciente(string $dni, string $nombres, string $apellidos, string $telefono, string $correo, string $direccion, string $fecha_nacimiento, string $historial_medico)
	{
		$this->dni=$dni;
		$this->nombres=$nombres;
		$this->apellidos=$apellidos;
		$this->telefono=$telefono;
        $this->correo=$correo;
		$this->direccion=$direccion;
        $this->fecha_nacimiento=$fecha_nacimiento;
        $this->historial_medico=$historial_medico;
		
        $sql="INSERT INTO pacientes(dni, nombres, apellidos, telefono, correo, direccion, fecha_nacimiento, historial_medico) VALUES(?,?,?,?,?,?,?,?)";
        $datos=array($this->dni, $this->nombres, $this->apellidos, $this->telefono, $this->correo, $this->direccion, $this->fecha_nacimiento, $this->historial_medico);
        $data=$this->save($sql, $datos);
        if ($data==1) {
            $res="ok";
        }else{
            $res="error";
        }
		
		return $res;
	}

	public function modificarPaciente(string $dni, string $nombres, string $apellidos, string $telefono, string $correo, string $direccion, string $fecha_nacimiento, string $historial_medico, int $id)
	{
		$this->dni=$dni;
		$this->nombres=$nombres;
		$this->apellidos=$apellidos;
		$this->telefono=$telefono;
        $this->correo=$correo;
		$this->direccion=$direccion;
        $this->fecha_nacimiento=$fecha_nacimiento;
        $this->historial_medico=$historial_medico;
		$this->id=$id;
		
        $sql="UPDATE pacientes SET dni=?, nombres=?, apellidos=?, telefono=?, correo=?, direccion=?, fecha_nacimiento=?, historial_medico=? WHERE id=?";
        $datos=array($this->dni, $this->nombres, $this->apellidos, $this->telefono, $this->correo, $this->direccion, $this->fecha_nacimiento, $this->historial_medico, $this->id);
        $data=$this->save($sql, $datos);
        if ($data==1) {
            $res="modificado";
        }else{
            $res="error";
        }
		
		return $res;
	}

	public function editarPac(int $id)
	{
		$sql="SELECT * FROM pacientes WHERE id=$id";
		$data=$this->select($sql);
		return $data;
	}

	public function accionPac(int $estado, int $id)
	{
		$this->id=$id;
		$this->estado=$estado;
		$sql="UPDATE pacientes SET estado=? WHERE id=?";
		$datos=array($this->estado, $this->id);
		$data=$this->save($sql,$datos);
		return $data;
	}
	public function actualizarPassword(int $id, string $clave)
	{
		$this->id = $id;
		$sql = "UPDATE pacientes SET password=? WHERE id=?";
		$datos = array($clave, $this->id);
		$data = $this->save($sql, $datos);
		if ($data == 1) {
			$res = "ok";
		} else {
			$res = "error";
		}
		return $res;
	}
	public function getSolicitudPorId(int $id)
	{
		$sql = "SELECT * FROM solicitudes_acceso WHERE id = $id";
		return $this->select($sql);
	}

	public function obtenerIdPorDni(string $dni)
	{
		$sql = "SELECT id FROM pacientes WHERE dni = ? LIMIT 1";
		$res = $this->select($sql, array($dni));
		return $res ? $res['id'] : null;
	}

	public function registrarUsuarioAcceso(string $nombres, string $apellidos, string $documento, string $correo, string $clave)
	{
		$sql = "INSERT INTO usuarios(nombres, apellidos, documento, correo, clave, rol, activo) VALUES(?,?,?,?,?,?,?)";
		$datos = array($nombres, $apellidos, $documento, $correo, $clave, 'Paciente', 1);
		return $this->save($sql, $datos);
	}

	public function actualizarEstadoSolicitud(int $id, int $estado)
	{
		$sql = "UPDATE solicitudes_acceso SET estado = ? WHERE id = ?";
		$datos = array($estado, $id);
		return $this->save($sql, $datos);
	}

	public function getPacientesStats()
	{
		$total = $this->select("SELECT COUNT(*) as total FROM pacientes")['total'] ?? 0;
		$activos = $this->select("SELECT COUNT(*) as total FROM pacientes WHERE estado = 1")['total'] ?? 0;
		$inactivos = $this->select("SELECT COUNT(*) as total FROM pacientes WHERE estado = 0")['total'] ?? 0;
		$solicitudes = $this->select("SELECT COUNT(*) as total FROM solicitudes_acceso WHERE estado = 0")['total'] ?? 0;
		
		return [
			'total' => $total,
			'activos' => $activos,
			'inactivos' => $inactivos,
			'solicitudes' => $solicitudes
		];
	}
}
?>
