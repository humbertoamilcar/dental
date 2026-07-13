<?php
class Dashboard extends Controller
{

	public function __construct()
	{
		session_start();
		if (empty($_SESSION['activo'])) {
			header("location: " . base_url);
			exit();
		}
		parent::__construct();
	}

	public function index()
	{
		if ($_SESSION['rol'] == 'Paciente') {
			$data['estadisticas_paciente'] = $this->model->getEstadisticasPaciente($_SESSION['id_usuario']);
			$data['odontologos'] = $this->model->getOdontologos();
			$data['paciente_logeado'] = $this->model->getDatosPaciente($_SESSION['id_usuario']);
		} else {
			$is_restricted = ($_SESSION['rol'] === 'ODONTOLOGO' || $_SESSION['rol'] === 'OPERADOR');
			$id_odontologo = $is_restricted ? $_SESSION['id_usuario'] : null;

			$data['usuarios'] = $this->model->getDatos('usuarios', $id_odontologo);
			$data['pacientes'] = $this->model->getDatos('pacientes', $id_odontologo);
			$data['clientes'] = $data['pacientes'];
			$data['odontologos'] = $this->model->getDatos('odontologos', $id_odontologo);
			$data['citas'] = $this->model->getCitas($id_odontologo);
			$data['monto'] = $this->model->getMonto($id_odontologo);
			$data['ingresos'] = $this->model->getDatos('ingresos', $id_odontologo);
			$data['ranking_ingresos'] = $this->model->getRankingIngresos($id_odontologo);
			$data['products'] = [];
			$data['usuario'] = [];
			$data['ingresos_hoy'] = $this->model->getIngresosHoy($id_odontologo);
			$data['atenciones'] = $this->model->getTotalAtenciones($id_odontologo);
		}

		$this->views->getView($this, "index", $data);

	}

    public function historialAtenciones() {
        if ($_SESSION['rol'] == 'Paciente') {
            echo json_encode([]);
            die();
        }
        $data = $this->model->getHistorialAtenciones();
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function registrarIngresoCaja() {
        if (isset($_POST['monto']) && isset($_POST['descripcion']) && isset($_POST['fecha'])) {
            $monto = floatval($_POST['monto']);
            $descripcion = trim($_POST['descripcion']);
            $fecha = $_POST['fecha'];
            $tipo = isset($_POST['tipo']) ? $_POST['tipo'] : 'Ingreso';

            if ($monto <= 0 || empty($descripcion) || empty($fecha)) {
                echo json_encode(["status" => false, "msg" => "Todos los campos son obligatorios y el monto debe ser mayor a 0."], JSON_UNESCAPED_UNICODE);
                die();
            }

            $res = $this->model->registrarIngresoCaja($monto, $descripcion, $fecha, $tipo);
            if ($res == 1) {
                echo json_encode(["status" => true, "msg" => "Movimiento registrado correctamente."], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode(["status" => false, "msg" => "Error al registrar el ingreso."], JSON_UNESCAPED_UNICODE);
            }
        } else {
            echo json_encode(["status" => false, "msg" => "Datos incompletos."], JSON_UNESCAPED_UNICODE);
        }
        die();
    }

    public function getIngresosCajaPorFecha() {
        if (isset($_GET['fecha'])) {
            $fecha = $_GET['fecha'];
            $data = $this->model->getIngresosCajaPorFecha($fecha);
            
            $total = 0;
            if (!empty($data)) {
                foreach ($data as $ing) {
                    $total += floatval($ing['monto']);
                }
            }

            echo json_encode(["status" => true, "data" => $data, "total" => $total], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode(["status" => false, "msg" => "Fecha no proporcionada."], JSON_UNESCAPED_UNICODE);
        }
        die();
    }

    public function generarPDFCajaChica() {
        if (!isset($_GET['fecha'])) {
            die("Fecha no proporcionada.");
        }
        $fecha = $_GET['fecha'];
        $data = $this->model->getIngresosCajaPorFecha($fecha);

        require('Libraries/fpdf/fpdf.php');
        require('Libraries/empresa_pdf_helper.php');
        
        $pdf = new FPDF('P', 'mm', 'A4');
        $pdf->AddPage();
        $pdf->SetMargins(15, 15, 15);

        // Encabezado con logo y datos de empresa
        renderEncabezadoEmpresa($pdf, 180, false);
        $pdf->Ln(3);

        $pdf->SetFont('Arial', 'B', 13);
        $pdf->Cell(0, 8, pdf_utf8_decode("REPORTE DE CAJA CHICA"), 0, 1, 'C');
        $pdf->SetFont('Arial', '', 11);
        $pdf->Cell(0, 7, pdf_utf8_decode("Fecha del Reporte: " . $fecha), 0, 1, 'C');
        $pdf->Ln(4);
        
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->SetFillColor(230, 230, 230);
        $pdf->Cell(25, 8, "Hora", 1, 0, 'C', true);
        $pdf->Cell(40, 8, "Tipo", 1, 0, 'C', true);
        $pdf->Cell(85, 8, pdf_utf8_decode("Descripción / Concepto"), 1, 0, 'L', true);
        $pdf->Cell(30, 8, "Monto", 1, 1, 'R', true);
        
        $pdf->SetFont('Arial', '', 10);
        $ingresos_totales = 0;
        $egresos_totales = 0;
        
        if (!empty($data)) {
            foreach ($data as $mov) {
                $esGasto = $mov['tipo'] === 'Gasto';
                $monto = floatval($mov['monto']);
                
                if ($esGasto) {
                    $egresos_totales += $monto;
                    $tipo_str = "Egreso";
                    $monto_str = "- S/ " . number_format($monto, 2);
                } else {
                    $ingresos_totales += $monto;
                    $tipo_str = "Ingreso";
                    $monto_str = "+ S/ " . number_format($monto, 2);
                }
                
                $pdf->Cell(25, 7, $mov['hora'], 1, 0, 'C');
                $pdf->Cell(40, 7, pdf_utf8_decode($tipo_str), 1, 0, 'C');
                $pdf->Cell(85, 7, pdf_utf8_decode($mov['descripcion']), 1, 0, 'L');
                $pdf->Cell(30, 7, $monto_str, 1, 1, 'R');
            }
        } else {
            $pdf->Cell(180, 8, pdf_utf8_decode("No hay movimientos registrados."), 1, 1, 'C');
        }
        
        $pdf->Ln(5);
        
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(120, 7, "", 0, 0);
        $pdf->Cell(30, 7, "Total Ingresos:", 0, 0, 'L');
        $pdf->SetFont('Arial', '', 11);
        $pdf->Cell(30, 7, "S/ " . number_format($ingresos_totales, 2), 0, 1, 'R');
        
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(120, 7, "", 0, 0);
        $pdf->Cell(30, 7, "Total Egresos:", 0, 0, 'L');
        $pdf->SetFont('Arial', '', 11);
        $pdf->Cell(30, 7, "S/ " . number_format($egresos_totales, 2), 0, 1, 'R');
        
        $pdf->Ln(2);
        $pdf->Cell(120, 0, "", 0, 0);
        $pdf->Cell(60, 0, "", 'T', 1);
        $pdf->Ln(2);
        
        $balance = $ingresos_totales - $egresos_totales;
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(120, 7, "", 0, 0);
        $pdf->Cell(30, 7, "Balance Neto:", 0, 0, 'L');
        $pdf->Cell(30, 7, "S/ " . number_format($balance, 2), 0, 1, 'R');
        
        $pdf->Output("I", "Reporte_Caja_Chica_" . $fecha . ".pdf");
        die();
    }

	function getCitas()
	{
		$data = $this->model->getCitas();
		echo json_encode($data, JSON_UNESCAPED_UNICODE);
		die();
	}

	function reporteVendidos()
	{
		$data = $this->model->getStockVendidos();
		echo json_encode($data, JSON_UNESCAPED_UNICODE);
		die();
	}

	function getAtencionesSemana()
	{
		$is_restricted = ($_SESSION['rol'] === 'ODONTOLOGO' || $_SESSION['rol'] === 'OPERADOR');
		$id_odontologo = $is_restricted ? $_SESSION['id_usuario'] : null;
		$data = $this->model->getAtencionesSemana($id_odontologo);
		$semana = array_fill(0, 7, 0); // Lunes a Domingo
		$total = 0;
		foreach ($data as $row) {
			// DAYOFWEEK: 1=Dom, 2=Lun, ..., 7=Sab
			// Queremos: 0=Lun, ..., 6=Dom
			$dia = (int)$row['dia_semana'];
			$index = ($dia + 5) % 7; 
			$semana[$index] = (int)$row['total'];
			$total += (int)$row['total'];
		}
		echo json_encode(['series' => $semana, 'total' => $total], JSON_UNESCAPED_UNICODE);
		die();
	}

	function getCusuarios()
	{
		$data = $this->model->getCusuarios();
		echo json_encode($data, JSON_UNESCAPED_UNICODE);
		die();

	}

	function getLproductos()
	{
		$data = $this->model->getLproductos();
		echo json_encode($data, JSON_UNESCAPED_UNICODE);
		die();

	}

	function getTopUsuario()
	{
		try {
			$is_restricted = ($_SESSION['rol'] === 'ODONTOLOGO' || $_SESSION['rol'] === 'OPERADOR');
			$id_odontologo = $is_restricted ? $_SESSION['id_usuario'] : null;
			$data = $this->model->getTopUsuario($id_odontologo);
			if (!is_array($data)) {
				$data = [];
			}
			// Calcular el máximo de ingresos para normalizar porcentaje
			$maxIngresos = 1;
			foreach ($data as $row) {
				if ((int)$row['ingresos'] > $maxIngresos) {
					$maxIngresos = (int)$row['ingresos'];
				}
			}
			$hoy = new DateTime();
			foreach ($data as &$row) {
				// Porcentaje relativo al usuario con más ingresos
				$pct = ($maxIngresos > 0) ? round((int)$row['ingresos'] * 100 / $maxIngresos) : 0;
				$row['status'] = $pct;
				$row['number'] = $row['ingresos'] . ' accesos';

				// Tiempo transcurrido desde el registro
				$time = '—';
				if (!empty($row['creado_en'])) {
					try {
						$registro = new DateTime($row['creado_en']);
						$diff = $hoy->diff($registro);
						$partes = [];
						$partes[] = $diff->y . ' año' . ($diff->y !== 1 ? 's' : '');
						if ($diff->m > 0) $partes[] = $diff->m . ' mes' . ($diff->m > 1 ? 'es' : '');
						if ($diff->d > 0) $partes[] = $diff->d . ' día' . ($diff->d > 1 ? 's' : '');
						$time = implode(', ', $partes);
					} catch (Exception $ex) {
						$time = '—';
					}
				}
				$row['time'] = $time;
			}
			unset($row);
			echo json_encode($data, JSON_UNESCAPED_UNICODE);
		} catch (Throwable $e) {
			echo json_encode([], JSON_UNESCAPED_UNICODE);
		}
		die();
	}

	public function listarCitas() {
        try {
            if (method_exists($this->model, 'execute')) {
                $this->model->execute("ALTER TABLE citas ADD COLUMN creado_por VARCHAR(150) DEFAULT 'Administrador'");
                $this->model->execute("ALTER TABLE citas ADD COLUMN atencion VARCHAR(50) DEFAULT 'Pendiente'");
                $this->model->execute("ALTER TABLE citas ADD COLUMN fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP");
                
                // Proveer fecha de nacimiento por defecto para pruebas si está vacía
                $this->model->execute("UPDATE pacientes SET fecha_nacimiento = '1984-01-20' WHERE fecha_nacimiento IS NULL OR fecha_nacimiento = '0000-00-00' OR fecha_nacimiento = ''");
            }
        } catch (Throwable $e) {}

		$is_restricted = ($_SESSION['rol'] === 'ODONTOLOGO' || $_SESSION['rol'] === 'OPERADOR');
		$id_odontologo = $is_restricted ? $_SESSION['id_usuario'] : null;
		$data = $this->model->getEventosCitas($id_odontologo);
		$eventos = [];
		$eventos = [];
		foreach ($data as $row) {
            $hora_formato = date("H:i", strtotime($row['hora']));
            $es_mia = false;
            if ($_SESSION['rol'] == 'Paciente' && $_SESSION['id_usuario'] == $row['id_paciente']) {
                $es_mia = true;
            }

            if ($_SESSION['rol'] == 'Paciente' && !$es_mia) {
                // Para el paciente, si no es su cita, solo ve "Ocupado" naranja
                $eventos[] = [
                    'id' => $row['id'],
                    'title' => 'Ocupado',
                    'start' => $row['fecha'] . 'T' . $row['hora'],
                    'display' => 'block',
                    'color' => '#ff9f43', // Warning / Naranja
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

            $color = '#004b93'; // Morado (Administrador) por defecto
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
                    'creado_por' => $row['creado_por'] ?? 'No registrado',
                    'es_ajena' => false
				]
			];
		}
		echo json_encode($eventos, JSON_UNESCAPED_UNICODE);
		die();
	}

	public function listarIngresos() {
		$is_restricted = ($_SESSION['rol'] === 'ODONTOLOGO' || $_SESSION['rol'] === 'OPERADOR');
		$id_odontologo = $is_restricted ? $_SESSION['id_usuario'] : null;
		$data = $this->model->getRankingIngresos($id_odontologo);
		$json_data = [];
		$id = 1;
		foreach ($data as $row) {
			$json_data[] = [
				"" => "",
				"id" => $id,
				"course name" => $row['nombres'] . ' ' . $row['apellidos'],
				"time" => date("H:i:s"),
				"progress" => $row['ingresos'],
				"status" => $row['ingresos'],
				"user" => $row['nombres'] . ' ' . $row['apellidos'],
				"image" => "default.png",
				"number" => $row['ingresos'] . '/100',
				"user_number" => (int)$row['ingresos'],
				"note" => (int)$row['ingresos'],
				"view" => (int)$row['ingresos'],
				"logo" => "fundamentals",
				"course" => "Acceso de " . $row['rol']
			];
			$id++;
		}
		echo json_encode(["data" => $json_data], JSON_UNESCAPED_UNICODE);
		die();
	}

    public function historialPagos() {
        if ($_SESSION['rol'] != 'Paciente') {
            echo json_encode([]);
            die();
        }
        $id_paciente = $_SESSION['id_usuario'];
        $data = $this->model->getHistorialPagosPaciente($id_paciente);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function historialTratamientos() {
        if ($_SESSION['rol'] != 'Paciente') {
            echo json_encode([]);
            die();
        }
        $id_paciente = $_SESSION['id_usuario'];
        $sql = "SELECT datos_json FROM odontogramas WHERE id_paciente = $id_paciente ORDER BY id DESC LIMIT 1";
        $odonto = $this->model->select($sql);
        
        $tratamientos = [];
        if (!empty($odonto)) {
            $datos = json_decode($odonto['datos_json'], true);
            if (is_array($datos)) {
                $tratamientos = $datos;
            }
        }
        echo json_encode($tratamientos, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function getMisDatos() {
        if ($_SESSION['rol'] != 'Paciente') {
            echo json_encode(['status' => false, 'msg' => 'No autorizado']);
            die();
        }
        $id_paciente = $_SESSION['id_usuario'];
        $paciente = $this->model->getDatosPaciente($id_paciente);
        
        if ($paciente) {
            echo json_encode(['status' => true, 'paciente' => $paciente], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode(['status' => false, 'msg' => 'No se encontraron datos']);
        }
        die();
    }

    public function actualizarMisDatos() {
        if ($_SESSION['rol'] != 'Paciente') {
            echo json_encode(['status' => false, 'msg' => 'No autorizado']);
            die();
        }

        $id_paciente = $_SESSION['id_usuario'];
        $telefono = $_POST['telefono'] ?? '';
        $direccion = $_POST['direccion'] ?? '';
        
        // Obtener el paciente actual para no perder su foto si no sube una nueva
        $pacienteActual = $this->model->getDatosPaciente($id_paciente);
        $foto = $pacienteActual['foto'] ?? 'default.png';

        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == UPLOAD_ERR_OK) {
            $tmp_name = $_FILES['foto']['tmp_name'];
            $name = time() . '-' . $_FILES['foto']['name'];
            $destino = 'Assets/img/pacientes/' . $name;
            
            // Create directory if it doesn't exist
            if (!is_dir('Assets/img/pacientes')) {
                mkdir('Assets/img/pacientes', 0777, true);
            }

            if (move_uploaded_file($tmp_name, $destino)) {
                $foto = $name;
            }
        }

        $res = $this->model->actualizarPerfilPaciente($id_paciente, $telefono, $direccion, $foto);
        
        if ($res == 1) {
            echo json_encode(['status' => true, 'msg' => 'Datos actualizados correctamente'], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode(['status' => false, 'msg' => 'No se pudo actualizar o no hubo cambios'], JSON_UNESCAPED_UNICODE);
        }
        die();
    }

    public function getFlujoCaja()
    {
        if ($_SESSION['rol'] == 'Paciente') {
            echo json_encode([]);
            die();
        }
		$is_restricted = ($_SESSION['rol'] === 'ODONTOLOGO' || $_SESSION['rol'] === 'OPERADOR');
		$id_odontologo = $is_restricted ? $_SESSION['id_usuario'] : null;
        $data = $this->model->getFlujoCajaAnual($id_odontologo);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function getServiciosDemandados()
    {
        if ($_SESSION['rol'] == 'Paciente') {
            echo json_encode([]);
            die();
        }
		$is_restricted = ($_SESSION['rol'] === 'ODONTOLOGO' || $_SESSION['rol'] === 'OPERADOR');
		$id_odontologo = $is_restricted ? $_SESSION['id_usuario'] : null;
        $data = $this->model->getServiciosDemandados($id_odontologo);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }
}
?>