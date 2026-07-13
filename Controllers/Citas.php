<?php 
class Citas extends Controller{
	
	public function __construct(){
		session_start();
		if (empty($_SESSION["activo"]) && strpos($_SERVER['REQUEST_URI'], 'guardarSolicitud') === false) {
			header("location: ".base_url);
            die();
		}
		parent::__construct();
	}

	public function index()
	{
        $id_paciente = null;
        if ($_SESSION['rol'] == 'Paciente') {
            $data['paciente_logeado'] = $this->model->getPacientePorUsuarioId($_SESSION['id_usuario']);
            if (!empty($data['paciente_logeado'])) {
                $id_paciente = $data['paciente_logeado']['id'];
            }
        }
        $data['pacientes'] = $this->model->getPacientes();
        $data['odontologos'] = $this->model->getOdontologos();
        $data['stats'] = $this->model->getCitasStats($id_paciente);
		$this->views->getView($this, "index", $data);
	}

    public function listar()
    {
        if ($_SESSION['rol'] == 'Paciente') {
            $pac = $this->model->getPacientePorUsuarioId($_SESSION['id_usuario']);
            $data = $this->model->getCitasPaciente($pac['id']);
        } else {
            $data = $this->model->getCitas();
        }

        for ($i = 0; $i < count($data); $i++) {
            $data[$i]['paciente'] = $data[$i]['paciente_nombres'] . ' ' . $data[$i]['paciente_apellidos'];
            $data[$i]['odontologo'] = $data[$i]['odontologo_nombres'] . ' ' . $data[$i]['odontologo_apellidos'];
            
            $badgeColor = 'bg-label-primary';
            if ($data[$i]['estado'] == 'Confirmada') $badgeColor = 'bg-label-success';
            if ($data[$i]['estado'] == 'Cancelada') $badgeColor = 'bg-label-danger';
            if ($data[$i]['estado'] == 'Realizada') $badgeColor = 'bg-label-info';

            $data[$i]['estado_badge'] = '<span class="badge ' . $badgeColor . '">' . $data[$i]['estado'] . '</span>';
            
            $data[$i]['acciones'] = '
                <div class="d-inline-block">
                    <a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" data-bs-boundary="viewport" data-bs-flip="false">
                        <i class="text-primary ti ti-dots-vertical"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end m-0">
                        <li><a class="dropdown-item" href="javascript:;" onclick="btnEditarCita('.$data[$i]['id'].');"><i class="ti ti-pencil me-1 text-primary"></i> Editar</a></li>
                        <li><a class="dropdown-item" href="javascript:;" onclick="cambiarEstado('.$data[$i]['id'].', \'Confirmada\');"><i class="ti ti-check me-1 text-success"></i> Confirmar</a></li>
                        <li><a class="dropdown-item" href="javascript:;" onclick="cambiarEstado('.$data[$i]['id'].', \'Cancelada\');"><i class="ti ti-x me-1 text-danger"></i> Cancelar</a></li>
                        <li><a class="dropdown-item" href="javascript:;" onclick="cambiarEstado('.$data[$i]['id'].', \'Realizada\');"><i class="ti ti-check-double me-1 text-info"></i> Realizada</a></li>
                    </ul>
                </div>
            ';
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }
	
    public function registrar(){
        try {
            $this->model->execute("ALTER TABLE citas ADD COLUMN creado_por VARCHAR(150) DEFAULT 'Administrador'");
        } catch (Throwable $e) {}
        try {
            $this->model->execute("ALTER TABLE citas ADD COLUMN atencion VARCHAR(50) DEFAULT 'Pendiente'");
        } catch (Throwable $e) {}
        try {
            $this->model->execute("ALTER TABLE citas ADD COLUMN fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP");
        } catch (Throwable $e) {}

        $id_paciente = $_POST['id_paciente'] ?? '';
        $id_odontologo = $_POST['id_odontologo'] ?? '';
        $fecha = $_POST['fecha'] ?? '';
        $hora = $_POST['hora'] ?? '';
        $motivo = $_POST['motivo'] ?? '';
        $estado = $_POST['estado'] ?? 'Pendiente';
        $creado_por = $_SESSION['nombre'] . ' ' . $_SESSION['apellidos'] . ' (' . $_SESSION['rol'] . ')';
        $id = $_POST['id'] ?? '';

        if (empty($id_paciente) || empty($id_odontologo) || empty($fecha) || empty($hora)) {
            $msg = "Los campos Paciente, Odontólogo, Fecha y Hora son obligatorios";
        } else {
            if ($id == "") {
                if ($_SESSION['rol'] == 'Paciente') {
                    $existePendiente = $this->model->verificarCitaPendiente($id_paciente);
                    if (!empty($existePendiente)) {
                        echo json_encode("Ya tienes una cita pendiente de atención. No puedes registrar otra hasta que seas atendido.", JSON_UNESCAPED_UNICODE);
                        die();
                    }
                }
                $data = $this->model->registrarCita($id_paciente, $id_odontologo, $fecha, $hora, $motivo, $estado, $creado_por);
                if ($data == "ok") {
                    $msg = "si";
                } else {
                    $msg = "Error al registrar la cita";
                }
            } else {
                $data = $this->model->modificarCita($id_paciente, $id_odontologo, $fecha, $hora, $motivo, $estado, $id);
                if ($data == "modificado") {
                    $msg = "modificado";
                } else {
                    $msg = "Error al modificar la cita";
                }
            }
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }

	public function editar(int $id)
	{
		$data=$this->model->editarCita($id);
		echo json_encode($data,JSON_UNESCAPED_UNICODE);
		die();
	}

	public function cambiar_estado(int $id){
        $estado = $_POST['estado'] ?? '';
        if(empty($estado)) {
            $msg = "Estado no válido";
        } else {
            $data=$this->model->accionCita($estado,$id);
            if ($data==1) {
                $msg="ok";
            }else{
                $msg="Error al cambiar estado";
            }
        }
		echo json_encode($msg, JSON_UNESCAPED_UNICODE);
		die();
	}
    public function guardarSolicitud() {
        $dni = $_POST['dni'] ?? '';
        $nombres = $_POST['nombres'] ?? '';
        $apellidos = $_POST['apellidos'] ?? '';
        $telefono = $_POST['telefono'] ?? '';
        $correo = $_POST['correo'] ?? '';

        if (empty($dni) || empty($nombres) || empty($apellidos) || empty($correo)) {
            $msg = "DNI, Nombres, Apellidos y Correo son requeridos.";
        } else {
            $data = $this->model->registrarSolicitudAcceso($dni, $nombres, $apellidos, $telefono, $correo);
            if ($data == "ok") {
                $msg = "ok";
            } elseif ($data == "existe") {
                $msg = "Ya existe una solicitud pendiente o registrada para este DNI.";
            } else {
                $msg = "Error al registrar la solicitud.";
            }
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }

	public function listarEventos() {
        try {
            $this->model->execute("ALTER TABLE citas ADD COLUMN creado_por VARCHAR(150) DEFAULT 'Administrador'");
            $this->model->execute("ALTER TABLE citas ADD COLUMN atencion VARCHAR(50) DEFAULT 'Pendiente'");
            $this->model->execute("ALTER TABLE citas ADD COLUMN fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP");
            
            // Proveer fecha de nacimiento por defecto para pruebas si está vacía
            $this->model->execute("UPDATE pacientes SET fecha_nacimiento = '1984-01-20' WHERE fecha_nacimiento IS NULL OR fecha_nacimiento = '0000-00-00' OR fecha_nacimiento = ''");
        } catch (Throwable $e) {}

        $data = $this->model->getCitas();
        $id_paciente_logeado = 0;
        if ($_SESSION['rol'] == 'Paciente') {
            $pac = $this->model->getPacientePorUsuarioId($_SESSION['id_usuario']);
            if (!empty($pac)) {
                $id_paciente_logeado = $pac['id'];
            }
        }

		$eventos = [];
		foreach ($data as $row) {
            $es_mia = false;
            if ($_SESSION['rol'] == 'Paciente' && $id_paciente_logeado == $row['id_paciente']) {
                $es_mia = true;
            }

            if ($_SESSION['rol'] == 'Paciente' && !$es_mia) {
                $eventos[] = [
                    'id' => $row['id'],
                    'title' => 'Ocupado',
                    'start' => $row['fecha'] . 'T' . $row['hora'],
                    'display' => 'block',
                    'color' => '#ff9f43', // Naranja
                    'backgroundColor' => '#ff9f43',
                    'borderColor' => '#ff9f43',
                    'textColor' => '#ffffff',
                    'extendedProps' => [
                        'es_ajena' => true
                    ]
                ];
                continue;
            }

            $paciente = $row['paciente_nombres'] . ' ' . $row['paciente_apellidos'];
            $odontologo = $row['odontologo_nombres'] . ' ' . $row['odontologo_apellidos'];
            
            $edad = "No registrado";
            if (!empty($row['fecha_nacimiento'])) {
                $fecha_nac = new DateTime($row['fecha_nacimiento']);
                $hoy = new DateTime();
                $diff = $hoy->diff($fecha_nac);
                $edad = $diff->y . " años, " . $diff->m . " meses y " . $diff->d . " días";
            }

            $color = '#004b93'; // Azul Presidente por defecto
            if (isset($row['creado_por']) && strpos($row['creado_por'], 'Paciente') !== false) {
                $color = '#00CFE8'; // Celeste (Paciente)
            }
            
            if (isset($row['atencion'])) {
                if ($row['atencion'] == 'Atendido') {
                    $color = '#28c76f'; // Verde
                } else if ($row['atencion'] == 'No Atendido') {
                    $color = '#ea5455'; // Rojo
                }
            }
            $borderColor = $color;

			$eventos[] = [
				'id' => $row['id'],
				'title' => 'Cita: ' . $row['paciente_nombres'],
				'start' => $row['fecha'] . 'T' . $row['hora'],
                'display' => 'block',
                'color' => $color,
                'backgroundColor' => $color,
                'borderColor' => $borderColor,
                'textColor' => '#ffffff',
				'extendedProps' => [
					'paciente' => $paciente,
					'odontologo' => $odontologo,
					'fecha' => $row['fecha'],
					'hora' => $row['hora'],
					'edad' => $edad,
					'estado' => $row['estado'],
					'atencion' => $row['atencion'] ?? 'Pendiente',
					'motivo' => $row['motivo'],
                    'creado_por' => $row['creado_por'] ?? 'No registrado'
				],
				'color' => $color
			];
		}
		echo json_encode($eventos, JSON_UNESCAPED_UNICODE);
		die();
	}

	public function guardarAtencion() {
		$id = $_POST['id'] ?? '';
		$atencion = $_POST['atencion'] ?? 'Pendiente';
        
        if (empty($id)) {
            $msg = "ID de cita requerido";
        } else {
            $data = $this->model->actualizarAtencion($id, $atencion);
            if ($data == "ok") {
                $msg = "ok";
            } else {
                $msg = "Error al guardar atención";
            }
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
	}

	public function obtenerHorasOcupadas() {
		$fecha = $_GET['fecha'] ?? '';
		$id_odontologo = $_GET['id_odontologo'] ?? '';
        $id_cita = $_GET['id_cita'] ?? ''; 
        
		if (empty($fecha)) {
			echo json_encode(['disponibles' => [], 'ocupadas' => []]);
			die();
		}
        
        // Obtener nombre del día de la semana para la fecha
        $diasSemana = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
        $dia_index = date('w', strtotime($fecha));
        $nombre_dia = $diasSemana[$dia_index];

        $disponibles = [];
        if (!empty($id_odontologo)) {
            $horarios = $this->model->getHorariosPorDia($id_odontologo, $nombre_dia);
            foreach ($horarios as $h) {
                $disponibles[] = substr($h['hora_inicio'], 0, 5);
            }
        }
		
		$data = $this->model->getHorasOcupadas($fecha, $id_odontologo, $id_cita);
		$ocupadas = [];
		foreach ($data as $row) {
            $ocupadas[] = substr($row['hora'], 0, 5); // '08:00:00' -> '08:00'
		}
        
		echo json_encode(['disponibles' => $disponibles, 'ocupadas' => $ocupadas], JSON_UNESCAPED_UNICODE);
		die();
	}

	public function getAppointmentTrend()
	{
		$id_paciente = null;
		if ($_SESSION['rol'] == 'Paciente') {
			$pac = $this->model->getPacientePorUsuarioId($_SESSION['id_usuario']);
			if (!empty($pac)) {
				$id_paciente = $pac['id'];
			}
		}
		
		$data = $this->model->getAppointmentTrend($id_paciente);
		
		$totalArray = array_fill(0, 12, 0);
		$atendidasArray = array_fill(0, 12, 0);
		
		foreach ($data['total'] as $row) {
			$mes = (int)$row['mes'];
			if ($mes >= 1 && $mes <= 12) {
				$totalArray[$mes - 1] = (int)$row['total'];
			}
		}
		
		foreach ($data['atendidas'] as $row) {
			$mes = (int)$row['mes'];
			if ($mes >= 1 && $mes <= 12) {
				$atendidasArray[$mes - 1] = (int)$row['total'];
			}
		}
		
		echo json_encode([
			'total' => $totalArray,
			'atendidas' => $atendidasArray
		], JSON_UNESCAPED_UNICODE);
		die();
	}
}
?>
