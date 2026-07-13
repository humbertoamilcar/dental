<?php 
class Odontogramas extends Controller{
    public function __construct() {
        session_start();
        if (empty($_SESSION["activo"])) {
            header("location: ".base_url);
        }
        parent::__construct();
    }

    public function index() {
        $data['pacientes'] = $this->model->getPacientes();
        $data['servicios'] = $this->model->getServicios();
        $data['servicios_activos'] = array_values(array_filter($data['servicios'], fn($s) => $s['estado'] == 1));
        $data['productos'] = $this->model->getProductosActivos();
        $this->views->getView($this, "index", $data);
    }

    public function info_paciente($id) {
        $pac = $this->model->getPacienteInfo((int)$id);
        if (empty($pac)) {
            echo json_encode(null);
            die();
        }
        // Calcular edad
        $edad = 'No registrada';
        if (!empty($pac['fecha_nacimiento']) && $pac['fecha_nacimiento'] !== '0000-00-00') {
            $fn  = new DateTime($pac['fecha_nacimiento']);
            $hoy = new DateTime();
            $diff = $hoy->diff($fn);
            $edad = $diff->y . ' años, ' . $diff->m . ' meses y ' . $diff->d . ' días';
        }
        $pac['edad_calculada'] = $edad;
        echo json_encode($pac, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function obtener($id_paciente) {
        $data = $this->model->getOdontograma($id_paciente);
        $proforma = $this->model->getProforma((int)$id_paciente);
        $tiene_proforma = !empty($proforma);
        $monto_proforma = $tiene_proforma ? (float)$proforma['monto_total'] : 0.0;
        echo json_encode([
            'odontograma' => $data,
            'tiene_proforma' => $tiene_proforma,
            'monto_proforma' => $monto_proforma
        ], JSON_UNESCAPED_UNICODE);
        die();
    }

    public function guardar() {
        $id_paciente = $_POST['id_paciente'] ?? '';
        $datos_json = $_POST['datos_json'] ?? '';
        
        if(empty($id_paciente) || empty($datos_json)) {
            $msg = "Paciente y datos obligatorios";
        } else {
            $res = $this->model->guardarOdontograma($id_paciente, $datos_json);
            $msg = ($res == "ok") ? "ok" : "Error al guardar odontograma";
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }
    public function obtener_pagos($id_paciente) {
        $data = $this->model->getPagosPaciente($id_paciente);
        if (empty($data['total_pagado'])) {
            $data['total_pagado'] = 0;
        }
        echo json_encode(['pagado' => $data['total_pagado']], JSON_UNESCAPED_UNICODE);
        die();
    }

    public function guardar_proforma() {
        $id_paciente = $_POST['id_paciente'] ?? '';
        $monto_total = $_POST['monto_total'] ?? '';

        if (empty($id_paciente) || empty($monto_total)) {
            $msg = "Datos obligatorios faltantes";
        } else {
            $res = $this->model->guardarProforma($id_paciente, $monto_total);
            $msg = ($res == "ok") ? "ok" : "Error al registrar proforma";
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }

    /* ===== RAYOS X ===== */
    public function listar_rayosx($id_paciente) {
        $data = $this->model->getRayosX((int)$id_paciente);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function subir_rayosx() {
        $id_paciente = $_POST['id_paciente'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';

        if (empty($id_paciente) || empty($_FILES['imagen'])) {
            echo json_encode("Error: datos incompletos");
            die();
        }

        $ext = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        $permitidos = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($ext, $permitidos)) {
            echo json_encode("Error: formato no permitido");
            die();
        }
        if ($_FILES['imagen']['size'] > 10 * 1024 * 1024) {
            echo json_encode("Error: imagen demasiado grande");
            die();
        }

        $dir = "Assets/img/rayosx/";
        if (!is_dir($dir)) { mkdir($dir, 0755, true); }

        $nombre = "rx_{$id_paciente}_" . time() . "." . $ext;
        $ruta = $dir . $nombre;

        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta)) {
            $res = $this->model->guardarRayoX((int)$id_paciente, $nombre, $ruta, $descripcion);
            echo json_encode($res == "ok" ? "ok" : "Error al guardar en BD");
        } else {
            echo json_encode("Error al mover archivo");
        }
        die();
    }

    public function eliminar_rayosx() {
        $id = $_POST['id'] ?? '';
        if (empty($id)) {
            echo json_encode("Error: id requerido");
            die();
        }
        $res = $this->model->eliminarRayoX((int)$id);
        echo json_encode($res == "ok" ? "ok" : "Error al eliminar");
        die();
    }

    public function imprimir_proforma($id_paciente) {
        $paciente = $this->model->getPacienteInfo((int)$id_paciente);
        $odontograma = $this->model->getOdontograma((int)$id_paciente);
        $serviciosBD = $this->model->getServicios();

        if (empty($paciente) || empty($odontograma)) {
            echo "No se encontró información o proforma para este paciente.";
            die();
        }

        // Mapear servicios por ID para búsqueda rápida
        $servicios = [];
        foreach ($serviciosBD as $s) {
            $servicios[$s['id']] = $s;
        }

        // Parsear JSON
        $datos_json = json_decode($odontograma['datos_json'], true);
        $conteo = [];
        if (is_array($datos_json)) {
            foreach ($datos_json as $diente) {
                $estado = $diente['estado'] ?? 0;
                if (!isset($conteo[$estado])) {
                    $conteo[$estado] = 0;
                }
                $conteo[$estado]++;
            }
        }

        require('Libraries/fpdf/fpdf.php');
        require('Libraries/empresa_pdf_helper.php');

        $pdf = new FPDF('P', 'mm', array(80, 270));
        $pdf->AddPage();
        $pdf->SetAutoPageBreak(true, 5);
        $pdf->SetMargins(5, 5, 5);

        // Encabezado con logo y datos de empresa
        renderEncabezadoEmpresa($pdf, 70, true);
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(70, 5, pdf_utf8_decode("PROFORMA DE SERVICIOS"), 0, 1, 'C');
        $pdf->Ln(2);
        $pdf->Cell(70, 0, "", 'T', 1);
        $pdf->Ln(2);

        // Datos del Paciente
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(20, 5, "Paciente: ", 0, 0, 'L');
        $pdf->SetFont('Arial', '', 9);
        $pdf->MultiCell(50, 5, pdf_utf8_decode($paciente['nombres'] . ' ' . $paciente['apellidos']), 0, 'L');
        
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(20, 5, "DNI: ", 0, 0, 'L');
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(50, 5, $paciente['dni'], 0, 1, 'L');
        
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(20, 5, "Fecha: ", 0, 0, 'L');
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(50, 5, date('Y-m-d'), 0, 1, 'L');

        $pdf->Ln(2);
        $pdf->Cell(70, 0, "", 'T', 1);
        $pdf->Ln(2);

        // Cabecera de tabla
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(30, 5, "SERVICIO", 0, 0, 'L');
        $pdf->Cell(15, 5, "CANT", 0, 0, 'C');
        $pdf->Cell(25, 5, "SUBTOTAL", 0, 1, 'R');
        $pdf->Cell(70, 0, "", 'T', 1);
        $pdf->Ln(1);

        $pdf->SetFont('Arial', '', 9);
        $total = 0;
        foreach ($servicios as $id_srv => $srv) {
            if (!empty($conteo[$id_srv])) {
                $cant = $conteo[$id_srv];
                $precio = $srv['monto'];
                $sub = $cant * $precio;
                $total += $sub;

                $y = $pdf->GetY();
                $pdf->MultiCell(30, 5, pdf_utf8_decode($srv['servicio']), 0, 'L');
                $pdf->SetXY(35, $y);
                $pdf->Cell(15, 5, $cant, 0, 0, 'C');
                $pdf->Cell(25, 5, "S/ " . number_format($sub, 2), 0, 1, 'R');
            }
        }

        $pdf->Ln(2);
        $pdf->Cell(70, 0, "", 'T', 1);
        $pdf->Ln(2);

        // Total
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(45, 6, "TOTAL PROFORMA:", 0, 0, 'L');
        $pdf->Cell(25, 6, "S/ " . number_format($total, 2), 0, 1, 'R');

        $pdf->Ln(6);
        $pdf->SetFont('Arial', 'I', 8);
        $pdf->MultiCell(70, 4, pdf_utf8_decode("Este documento es una proforma y no representa un comprobante de pago válido."), 0, 'C');

        $pdf->Output('I', 'Proforma_Paciente_'.$id_paciente.'.pdf');
    }
}
?>
