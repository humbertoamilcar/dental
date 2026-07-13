<?php 
class CitasModel extends Query{
	private $id_paciente, $id_odontologo, $fecha, $hora, $motivo, $estado, $id;
	public function __construct()
	{
		parent::__construct();
        try {
            $this->execute("ALTER TABLE citas MODIFY COLUMN estado VARCHAR(50) DEFAULT 'Pendiente'");
            $this->execute("ALTER TABLE citas ADD COLUMN atencion VARCHAR(50) DEFAULT 'Pendiente'");
            $this->execute("ALTER TABLE citas ADD COLUMN creado_por VARCHAR(150) DEFAULT 'Administrador'");
            $this->execute("ALTER TABLE citas ADD COLUMN fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP");
        } catch (Throwable $e) {}
	}

	public function getCitas()
	{
		$sql="SELECT c.*, p.nombres AS paciente_nombres, p.apellidos AS paciente_apellidos, p.fecha_nacimiento, u.nombres AS odontologo_nombres, u.apellidos AS odontologo_apellidos 
              FROM citas c
              INNER JOIN pacientes p ON c.id_paciente = p.id
              INNER JOIN usuarios u ON c.id_odontologo = u.id_usuario";
		$data=$this->selectAll($sql);
		return $data;
	}

    public function getPacientes()
    {
        $sql = "SELECT id, nombres, apellidos, dni FROM pacientes WHERE estado = 1";
        return $this->selectAll($sql);
    }

    public function getOdontologos()
    {
        $sql = "SELECT u.id_usuario AS id, u.nombres, u.apellidos, r.descripcion AS rol_nombre 
                FROM usuarios u 
                INNER JOIN rol r ON u.rol = r.id_rol 
                WHERE r.descripcion IN ('ODONTOLOGO', 'ADMINISTRADOR', 'OPERADOR') 
                AND u.activo = 1";
        return $this->selectAll($sql);
    }

	public function registrarCita(int $id_paciente, int $id_odontologo, string $fecha, string $hora, string $motivo, string $estado, string $creado_por)
	{
		$this->id_paciente=$id_paciente;
		$this->id_odontologo=$id_odontologo;
		$this->fecha=$fecha;
		$this->hora=$hora;
        $this->motivo=$motivo;
		$this->estado=$estado;
		
        $sql="INSERT INTO citas(id_paciente, id_odontologo, fecha, hora, motivo, estado, creado_por, fecha_registro) VALUES(?,?,?,?,?,?,?,?)";
        $datos=array($this->id_paciente, $this->id_odontologo, $this->fecha, $this->hora, $this->motivo, $this->estado, $creado_por, date("Y-m-d H:i:s"));
        $data=$this->save($sql, $datos);
        if ($data==1) {
            $res="ok";
        }else{
            $res="error";
        }
		
		return $res;
	}

	public function modificarCita(int $id_paciente, int $id_odontologo, string $fecha, string $hora, string $motivo, string $estado, int $id)
	{
		$this->id_paciente=$id_paciente;
		$this->id_odontologo=$id_odontologo;
		$this->fecha=$fecha;
		$this->hora=$hora;
        $this->motivo=$motivo;
		$this->estado=$estado;
		$this->id=$id;
		
        $sql="UPDATE citas SET id_paciente=?, id_odontologo=?, fecha=?, hora=?, motivo=?, estado=? WHERE id=?";
        $datos=array($this->id_paciente, $this->id_odontologo, $this->fecha, $this->hora, $this->motivo, $this->estado, $this->id);
        $data=$this->save($sql, $datos);
        if ($data==1) {
            $res="modificado";
        }else{
            $res="error";
        }
		
		return $res;
	}

	public function editarCita(int $id)
	{
		$sql="SELECT * FROM citas WHERE id=$id";
		$data=$this->select($sql);
		return $data;
	}

	public function accionCita(string $estado, int $id)
	{
		$this->id=$id;
		$this->estado=$estado;
		$sql="UPDATE citas SET estado=? WHERE id=?";
		$datos=array($this->estado, $this->id);
		$data=$this->save($sql,$datos);
		return $data;
	}
	public function registrarSolicitudAcceso(string $dni, string $nombres, string $apellidos, string $telefono, string $correo)
	{
		$verificar = "SELECT * FROM solicitudes_acceso WHERE dni = '$dni'";
		$existe = $this->select($verificar);
		if (empty($existe)) {
			$sql = "INSERT INTO solicitudes_acceso(dni, nombres, apellidos, telefono, correo) VALUES(?,?,?,?,?)";
			$datos = array($dni, $nombres, $apellidos, $telefono, $correo);
			$data = $this->save($sql, $datos);
			if ($data == 1) {
				$res = "ok";
			} else {
				$res = "error";
			}
		} else {
			$res = "existe";
		}
		return $res;
	}
	public function getPacientePorUsuarioId(int $id_usuario)
	{
		$sql = "SELECT * FROM pacientes WHERE id = $id_usuario";
		return $this->select($sql);
	}
	public function getCitasPaciente(int $id_paciente)
	{
		$sql="SELECT c.*, p.nombres AS paciente_nombres, p.apellidos AS paciente_apellidos, p.fecha_nacimiento, u.nombres AS odontologo_nombres, u.apellidos AS odontologo_apellidos 
			  FROM citas c
			  INNER JOIN pacientes p ON c.id_paciente = p.id
			  INNER JOIN usuarios u ON c.id_odontologo = u.id_usuario
			  WHERE c.id_paciente = $id_paciente";
		return $this->selectAll($sql);
	}

	public function actualizarAtencion(int $id, string $atencion)
	{
		$sql = "UPDATE citas SET atencion = ? WHERE id = ?";
		$data = $this->save($sql, [$atencion, $id]);
		if ($data == 1) {
			return "ok";
		} else {
			return "error";
		}
	}

	public function getHorasOcupadas(string $fecha, string $id_odontologo, string $id_cita)
	{
        $sql = "SELECT hora FROM citas WHERE fecha = ? AND estado != 'Cancelada'";
        $params = [$fecha];
        
        if (!empty($id_odontologo)) {
            $sql .= " AND id_odontologo = ?";
            $params[] = $id_odontologo;
        }
        
        if (!empty($id_cita)) {
            $sql .= " AND id != ?";
            $params[] = $id_cita;
        }

        return $this->selectAll($sql, $params);
	}
    
    public function getHorariosPorDia($id_usuario, $dia) {
        $sql = "SELECT hora_inicio, hora_fin FROM horarios WHERE id_usuario = ? AND dia = ? AND estado = 1";
        $params = [$id_usuario, $dia];
        return $this->selectAll($sql, $params);
    }

    public function verificarCitaPendiente(int $id_paciente) {
        $sql = "SELECT * FROM citas WHERE id_paciente = $id_paciente AND atencion = 'Pendiente' AND estado != 'Cancelada'";
        return $this->select($sql);
    }

	public function getCitasStats(int $id_paciente = null)
	{
		$where = " WHERE estado != 'Cancelada'";
		if ($id_paciente !== null) {
			$where .= " AND id_paciente = $id_paciente";
		}
		
		$total = $this->select("SELECT COUNT(*) as total FROM citas $where")['total'] ?? 0;
		
		$atendidasWhere = $where . " AND atencion = 'Atendido'";
		$atendidas = $this->select("SELECT COUNT(*) as total FROM citas $atendidasWhere")['total'] ?? 0;
		
		$noAtendidasWhere = $where . " AND atencion = 'No Atendido'";
		$no_atendidas = $this->select("SELECT COUNT(*) as total FROM citas $noAtendidasWhere")['total'] ?? 0;
		
		$pendientesWhere = $where . " AND atencion = 'Pendiente'";
		$pendientes = $this->select("SELECT COUNT(*) as total FROM citas $pendientesWhere")['total'] ?? 0;
		
		return [
			'total' => $total,
			'atendidas' => $atendidas,
			'no_atendidas' => $no_atendidas,
			'pendientes' => $pendientes
		];
	}

	public function getAppointmentTrend(int $id_paciente = null)
	{
		$anio = date("Y");
		$whereTotal = "WHERE YEAR(fecha) = $anio AND estado != 'Cancelada'";
		$whereAtendidas = "WHERE YEAR(fecha) = $anio AND atencion = 'Atendido'";
		
		if ($id_paciente !== null) {
			$whereTotal .= " AND id_paciente = $id_paciente";
			$whereAtendidas .= " AND id_paciente = $id_paciente";
		}
		
		$sqlTotal = "SELECT MONTH(fecha) as mes, COUNT(*) as total FROM citas $whereTotal GROUP BY MONTH(fecha)";
		$sqlAtendidas = "SELECT MONTH(fecha) as mes, COUNT(*) as total FROM citas $whereAtendidas GROUP BY MONTH(fecha)";
		
		return [
			'total' => $this->selectAll($sqlTotal),
			'atendidas' => $this->selectAll($sqlAtendidas)
		];
	}
}
?>
