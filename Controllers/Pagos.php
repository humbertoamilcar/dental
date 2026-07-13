<?php 
class Pagos extends Controller{
	
	public function __construct(){
		session_start();
		// Permitir acceso público a la verificación de ticket y reporte sin requerir sesión activa
		$isVerificar = false;
		if (isset($_GET['url'])) {
			$urlParts = explode('/', trim($_GET['url'], '/'));
			if (isset($urlParts[1])) {
				$action = strtolower($urlParts[1]);
				if ($action === 'verificar' || $action === 'reporte') {
					$isVerificar = true;
				}
			}
		}
		if (!$isVerificar && empty($_SESSION["activo"])) {
			header("location: ".base_url);
			exit();
		}
		parent::__construct();
	}

	public function index()
	{
        $data['pacientes'] = $this->model->getPacientes();
        $data['citas'] = $this->model->getCitas();
        $data['productos'] = $this->model->getProductosActivos();
        $data['servicios'] = $this->model->getServiciosActivos();
		$this->views->getView($this, "index", $data);
	}

    public function listar()
    {
        $fecha = $_GET['fecha'] ?? date('Y-m-d');
        if ($fecha === 'todos') {
            $data = $this->model->getPagos();
        } else {
            $data = $this->model->getPagosPorFecha($fecha);
        }

        for ($i = 0; $i < count($data); $i++) {
            $data[$i]['paciente'] = $data[$i]['nombres'] . ' ' . $data[$i]['apellidos'];
            $data[$i]['cita_info'] = $data[$i]['id_cita'] ? "Cita: " . $data[$i]['fecha_cita'] : "General";
            $data[$i]['monto_formateado'] = "S/ " . number_format($data[$i]['monto'], 2);
            
            $badgeColor = 'bg-label-success';
            if ($data[$i]['estado'] == 'Pendiente') $badgeColor = 'bg-label-warning';
            if ($data[$i]['estado'] == 'Anulado') $badgeColor = 'bg-label-danger';

            $data[$i]['estado_badge'] = '<span class="badge ' . $badgeColor . '">' . $data[$i]['estado'] . '</span>';
            
            $data[$i]['acciones'] = '
                <div class="d-inline-block">
                    <a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" data-bs-boundary="viewport" data-bs-flip="false">
                        <i class="text-primary ti ti-dots-vertical"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end m-0">
                        <li><a class="dropdown-item" href="javascript:;" onclick="btnEditarPago('.$data[$i]['id'].');"><i class="ti ti-pencil me-1 text-primary"></i> Editar</a></li>
                        <li><a class="dropdown-item" href="javascript:;" onclick="cambiarEstado('.$data[$i]['id'].', \'Anulado\');"><i class="ti ti-x me-1 text-danger"></i> Anular</a></li>
                        <li><a class="dropdown-item" href="' . base_url . 'Pagos/ticket/' . $data[$i]['id'] . '" target="_blank"><i class="ti ti-printer me-1 text-info"></i> Imprimir Ticket</a></li>
                    </ul>
                </div>
            ';
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function getProductos()
    {
        $data = $this->model->getProductosActivos();
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function registrar(){
        $id_paciente = $_POST['id_paciente'] ?? '';
        $id_cita = $_POST['id_cita'] ?? '';
        $monto = $_POST['monto'] ?? '';
        $metodo_pago = $_POST['metodo_pago'] ?? 'Efectivo';
        $fecha_pago = $_POST['fecha_pago'] ?? date('Y-m-d H:i:s');
        $estado = $_POST['estado'] ?? 'Completado';
        $tipo_documento = $_POST['tipo_documento'] ?? 'Ticket';
        $num_documento = $_POST['num_documento'] ?? '';
        
        // Decodificar los productos seleccionados para el cobro
        $productos_json = $_POST['productos_seleccionados'] ?? '[]';
        $productos = json_decode($productos_json, true);
        
        $id = $_POST['id'] ?? '';

        if (empty($id_paciente) || empty($monto) || empty($fecha_pago)) {
            $msg = "Los campos Paciente, Monto y Fecha son obligatorios";
        } else {
            if ($id == "") {
                // Registrar el Pago en la base de datos y obtener su ID asignado
                $pago_id = $this->model->registrarPago($id_paciente, $id_cita, (float)$monto, $metodo_pago, $fecha_pago, $estado, $tipo_documento, $num_documento);
                if ($pago_id > 0) {
                    // Si se seleccionaron productos, registrarlos y actualizar inventario/Kardex
                    if (!empty($productos) && is_array($productos)) {
                        foreach ($productos as $item) {
                            $id_producto = (int)$item['id'];
                            $cantidad = (int)$item['cantidad'];
                            $precio_unitario = (float)$item['precio'];
                            $subtotal = $cantidad * $precio_unitario;

                            // 1. Guardar en el detalle pago_productos
                            $this->model->registrarPagoProducto($pago_id, $id_producto, $cantidad, $precio_unitario, $subtotal);

                            // 2. Registrar salida en Kardex y actualizar stock
                            $descKardex = "Salida por Cobro de Paciente (" . $tipo_documento . " Nro. " . $num_documento . ")";
                            $this->model->registrarKardexSalida($id_producto, $cantidad, $precio_unitario, $tipo_documento, $num_documento, $pago_id, $descKardex);
                        }
                    }
                    // Si se seleccionaron servicios, registrarlos en pago_servicios
                    $servicios_json = $_POST['servicios_seleccionados'] ?? '[]';
                    $servicios = json_decode($servicios_json, true);
                    if (!empty($servicios) && is_array($servicios)) {
                        foreach ($servicios as $svc) {
                            $id_servicio = (int)$svc['id'];
                            $cantidad_svc = (int)$svc['cantidad'];
                            $precio_svc = (float)$svc['precio'];
                            $subtotal_svc = $cantidad_svc * $precio_svc;
                            $this->model->registrarPagoServicio($pago_id, $id_servicio, $cantidad_svc, $precio_svc, $subtotal_svc);
                        }
                    }
                    $msg = "si";
                } else {
                    $msg = "Error al registrar el pago";
                }
            } else {
                $data = $this->model->modificarPago($id_paciente, $id_cita, (float)$monto, $metodo_pago, $fecha_pago, $estado, $tipo_documento, $num_documento, $id);
                if ($data == "modificado") {
                    $msg = "modificado";
                } else {
                    $msg = "Error al modificar el pago";
                }
            }
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }

	public function editar(int $id)
	{
		$data=$this->model->editarPago($id);
		echo json_encode($data,JSON_UNESCAPED_UNICODE);
		die();
	}

	public function cambiar_estado(int $id){
        $estado = $_POST['estado'] ?? '';
        if(empty($estado)) {
            $msg = "Estado no válido";
        } else {
            $pago = $this->model->editarPago($id);
            if (empty($pago)) {
                $msg = "Pago no encontrado";
            } else {
                if ($estado === 'Anulado') {
                    if ($pago['estado'] === 'Anulado') {
                        $msg = "El cobro ya se encuentra anulado.";
                    } else {
                        $data = $this->model->accionPago('Anulado', $id);
                        if ($data == 1) {
                            // Obtener los productos de este pago para revertir stock
                            $productos = $this->model->getProductosPorPago($id);
                            if (!empty($productos) && is_array($productos)) {
                                foreach ($productos as $item) {
                                    $id_producto = (int)$item['id_producto'];
                                    $cantidad = (int)$item['cantidad'];
                                    $precio_unitario = (float)$item['precio_unitario'];
                                    $tipo_doc = $pago['tipo_documento'] ?? 'Ticket';
                                    $num_doc = !empty($pago['num_documento']) ? $pago['num_documento'] : str_pad($pago['id'], 6, '0', STR_PAD_LEFT);
                                    $descKardex = "Entrada por Reversión/Anulación de Cobro ID #" . $id . " (" . $tipo_doc . " Nro. " . $num_doc . ")";
                                    $this->model->registrarKardexEntrada($id_producto, $cantidad, $precio_unitario, $tipo_doc, $num_doc, $id, $descKardex);
                                }
                            }
                            $msg = "ok";
                        } else {
                            $msg = "Error al anular el pago";
                        }
                    }
                } else {
                    $data = $this->model->accionPago($estado, $id);
                    if ($data == 1) {
                        $msg = "ok";
                    } else {
                        $msg = "Error al cambiar estado";
                    }
                }
            }
        }
		echo json_encode($msg, JSON_UNESCAPED_UNICODE);
		die();
	}

    public function ultimo_pago($id_paciente) {
        $data = $this->model->getUltimoPago($id_paciente);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function ticket($id) {
        $pago = $this->model->editarPago($id);
        if (empty($pago)) {
            echo "Pago no encontrado";
            die();
        }

        require('Libraries/fpdf/fpdf.php');
        require('Libraries/empresa_pdf_helper.php');

        $pdf = new FPDF('P', 'mm', array(80, 230));
        $pdf->AddPage();
        $pdf->SetAutoPageBreak(true, 5);
        $pdf->SetMargins(5, 5, 5);

        // Encabezado con logo y datos de empresa
        renderEncabezadoEmpresa($pdf, 70, true);

        $pdf->Ln(2);
        $pdf->Line(0, $pdf->GetY(), 80, $pdf->GetY());
        $pdf->Ln(2);
                $pdf->SetFont('Arial', 'B', 9);
        $documentoLabel = strtoupper($pago['tipo_documento'] ?? 'TICKET');
        $documentoNumero = !empty($pago['num_documento']) ? $pago['num_documento'] : str_pad($pago['id'], 6, '0', STR_PAD_LEFT);
        $pdf->Cell(70, 5, pdf_utf8_decode($documentoLabel . " Nro. " . $documentoNumero), 0, 1, 'C');
        
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(35, 4, "Fecha: " . $pago['fecha_pago'], 0, 0, 'L');
        $pdf->Cell(35, 4, "Metodo: " . pdf_utf8_decode($pago['metodo_pago']), 0, 1, 'R');
        $pdf->Cell(70, 4, "Paciente: " . pdf_utf8_decode($pago['nombres'] . ' ' . $pago['apellidos']), 0, 1, 'L');
        $pdf->Cell(70, 4, "DNI/RUC: " . $pago['dni'], 0, 1, 'L');
        
        $pdf->Ln(2);
        $pdf->Line(0, $pdf->GetY(), 80, $pdf->GetY());
        $pdf->Ln(2);
        
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell(10, 4, "CANT", 0, 0, 'C');
        $pdf->Cell(32, 4, "DESCRIPCION", 0, 0, 'L');
        $pdf->Cell(14, 4, "PRECIO", 0, 0, 'R');
        $pdf->Cell(14, 4, "IMPORTE", 0, 1, 'R');
        
        $pdf->Ln(2);
        $pdf->Line(0, $pdf->GetY(), 80, $pdf->GetY());
        $pdf->Ln(2);
        
        $pdf->SetFont('Arial', '', 8);
        
        // Obtener servicios registrados en este pago
        $detalles_svc = $this->model->getServiciosPorPago($pago['id']);
        // Obtener productos vendidos en este pago
        $detalles_prod = $this->model->getProductosPorPago($pago['id']);
        
        $total_svc = 0.00;
        foreach ($detalles_svc as $dsv) $total_svc += (float)$dsv['subtotal'];
        $total_prod = 0.00;
        foreach ($detalles_prod as $dp) $total_prod += (float)$dp['subtotal'];
        
        // Monto libre (cobro sin servicio ni producto detallado)
        $monto_libre = (float)$pago['monto'] - $total_svc - $total_prod;
        
        // 1. Mostrar línea de monto libre si existe (cobro general)
        if ($monto_libre > 0.005) {
            $pdf->Cell(10, 5, "1", 0, 0, 'C');
            $pdf->Cell(32, 5, pdf_utf8_decode("Cobro General"), 0, 0, 'L');
            $pdf->Cell(14, 5, number_format($monto_libre, 2), 0, 0, 'R');
            $pdf->Cell(14, 5, number_format($monto_libre, 2), 0, 1, 'R');
        }
        
        // 2. Mostrar cada servicio registrado
        foreach ($detalles_svc as $dsv) {
            $pdf->Cell(10, 5, $dsv['cantidad'], 0, 0, 'C');
            $nombre_svc = strlen($dsv['nombre']) > 18 ? substr($dsv['nombre'], 0, 16) . '..' : $dsv['nombre'];
            $pdf->Cell(32, 5, pdf_utf8_decode($nombre_svc), 0, 0, 'L');
            $pdf->Cell(14, 5, number_format($dsv['precio_unitario'], 2), 0, 0, 'R');
            $pdf->Cell(14, 5, number_format($dsv['subtotal'], 2), 0, 1, 'R');
        }
        
        // 3. Mostrar cada producto vendido
        foreach ($detalles_prod as $det) {
            $pdf->Cell(10, 5, $det['cantidad'], 0, 0, 'C');
            
            // Recortar nombre de producto para evitar desbordes en ticket angosto
            $nombre_prod = strlen($det['nombre']) > 18 ? substr($det['nombre'], 0, 16) . '..' : $det['nombre'];
            
            $pdf->Cell(32, 5, pdf_utf8_decode($nombre_prod), 0, 0, 'L');
            $pdf->Cell(14, 5, number_format($det['precio_unitario'], 2), 0, 0, 'R');
            $pdf->Cell(14, 5, number_format($det['subtotal'], 2), 0, 1, 'R');
        }
        
        $pdf->Ln(2);
        $pdf->Line(0, $pdf->GetY(), 80, $pdf->GetY());
        $pdf->Ln(2);
        
        $pdf->SetFont('Arial', 'B', 13);
        $pdf->Cell(35, 8, "Total Neto", 0, 0, 'L');
        $pdf->Cell(35, 8, "S/ " . number_format($pago['monto'], 2), 0, 1, 'R');
        
        // Monto a pagar en letras alineado a la derecha
        $pdf->Ln(0.5);
        $pdf->SetFont('Arial', 'I', 7.5);
        $montoLetras = $this->formatearMontoLetras($pago['monto']);
        $pdf->MultiCell(70, 3.5, pdf_utf8_decode($montoLetras), 0, 'R');
        
        $pdf->Ln(1);
        $pdf->Line(0, $pdf->GetY(), 80, $pdf->GetY());
        $pdf->Ln(4);
 
        // Mensaje de la empresa
        $empMsg = getEmpresaConfig()['mensaje'] ?? '';
        if (!empty($empMsg)) {
            $pdf->SetFont('Arial', 'I', 7);
            $pdf->MultiCell(70, 3, pdf_utf8_decode($empMsg), 0, 'C');
            $pdf->Ln(2);
        }
        
        $pdf->SetFont('Arial', 'BI', 7);
        $pdf->MultiCell(70, 3, pdf_utf8_decode("SISTEMA DE CLÍNICAS Y CONTROL DENTAL\nDESARROLLADO POR COOBAZ-GDC"), 0, 'C');
        
        $pdf->Ln(3);
        
        // Generación dinámica del QR (URL de verificación pública)
        $qr_url_scan = base_url . "Pagos/verificar/" . $pago['id'];
        $qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($qr_url_scan);
        
        // Colocar el QR en el centro del ticket
        $pdf->Image($qr_url, 25, $pdf->GetY(), 30, 30, "PNG");
        
        $pdf->Ln(32); // Dejar espacio para la imagen del QR
        
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(70, 5, pdf_utf8_decode("Emitido por: " . ($_SESSION['usuario'] ?? 'ADMINISTRADOR')), 0, 1, 'C');
        
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(70, 5, pdf_utf8_decode("¡GRACIAS POR SU COMPRA!"), 0, 1, 'C');
        
        $pdf->Ln(2);
        $pdf->SetFont('Arial', '', 12);
        $pdf->Cell(70, 5, "|| || | ||| | ||| || ||| | ||| ||| | ||", 0, 1, 'C');
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(70, 4, str_pad($pago['id'], 6, '0', STR_PAD_LEFT), 0, 1, 'C');
        
        $pdf->Output('I', 'Ticket_Pago_'.str_pad($pago['id'], 6, '0', STR_PAD_LEFT).'.pdf');
    }

    public function verificar($id) {
        $id = (int)$id;
        $pago = $this->model->editarPago($id);
        
        $data = [];
        if (!empty($pago)) {
            $data['pago'] = $pago;
            $data['servicios'] = $this->model->getServiciosPorPago($id);
            $data['productos'] = $this->model->getProductosPorPago($id);
            $data['valido'] = true;
        } else {
            $data['valido'] = false;
        }
        
        $this->views->getView($this, "verificar", $data);
    }

    public function correlativo($tipo_documento) {
        $reg = $this->model->getUltimoNumDocumento($tipo_documento);
        $prefijos = [
            'Ticket' => 'T001-',
            'Boleta' => 'B001-',
            'Factura' => 'F001-'
        ];
        $prefijo = $prefijos[$tipo_documento] ?? 'T001-';
        
        if (empty($reg) || empty($reg['num_documento'])) {
            $next = $prefijo . '000001';
        } else {
            $num_doc = $reg['num_documento'];
            if (preg_match('/^([A-Za-z0-9]+-)([0-9]+)$/', $num_doc, $matches)) {
                $prefijo = $matches[1];
                $numero = (int)$matches[2] + 1;
                $next = $prefijo . str_pad($numero, 6, '0', STR_PAD_LEFT);
            } else if (is_numeric($num_doc)) {
                $next = str_pad((int)$num_doc + 1, 6, '0', STR_PAD_LEFT);
            } else {
                $next = $prefijo . '000001';
            }
        }
        echo json_encode(['siguiente' => $next], JSON_UNESCAPED_UNICODE);
        die();
    }

    public function reporte()
    {
        $desde = $_GET['desde'] ?? '';
        $hasta = $_GET['hasta'] ?? '';
        
        if (empty($desde) || empty($hasta)) {
            echo "Fechas inválidas.";
            die();
        }
        
        $pagos = $this->model->getPagosRango($desde, $hasta);
        
        require('Libraries/fpdf/fpdf.php');
        require('Libraries/empresa_pdf_helper.php');
        
        $pdf = new FPDF('P', 'mm', 'A4');
        $pdf->AddPage();
        $pdf->SetAutoPageBreak(true, 15);
        $pdf->SetMargins(10, 10, 10);
        
        // --- TWO-COLUMN PREMIUM HEADER ---
        $startY = $pdf->GetY();
        
        // 1. LEFT COLUMN: Report Details
        $pdf->SetXY(10, $startY);
        $pdf->SetTextColor(0, 75, 147); // Azul Presidente
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(105, 6, pdf_utf8_decode("REPORTE DE INGRESOS"), 0, 1, 'L');
        
        $pdf->SetTextColor(80, 80, 80); // Modern slate color
        $pdf->SetFont('Arial', 'B', 8.5);
        $pdf->Cell(105, 4.5, pdf_utf8_decode("RANGO DE FECHAS:"), 0, 1, 'L');
        $pdf->SetFont('Arial', '', 8.5);
        $pdf->Cell(105, 4, pdf_utf8_decode("Desde: " . date('d/m/Y', strtotime($desde)) . "  Hasta: " . date('d/m/Y', strtotime($hasta))), 0, 1, 'L');
        
        $pdf->SetFont('Arial', 'B', 8.5);
        $pdf->Cell(105, 4.5, pdf_utf8_decode("FECHA DE EMISIÓN:"), 0, 1, 'L');
        $pdf->SetFont('Arial', '', 8.5);
        $pdf->Cell(105, 4, pdf_utf8_decode(date('d/m/Y H:i:s')), 0, 1, 'L');
        
        $endLeftY = $pdf->GetY();
        
        // 2. RIGHT COLUMN: Dental Center Details & Logo
        $emp = getEmpresaConfig();
        $nombre   = $emp['nombre']    ?? 'CLÍNICA DENTAL';
        $ruc      = $emp['ruc']       ?? '';
        $dir      = $emp['direccion'] ?? '';
        $tel      = $emp['telefono']  ?? '';
        $logoPath = $emp['logo']      ?? '';
        
        $logoW = 28;
        $logoH = 0;
        $hasLogo = false;
        if (!empty($logoPath)) {
            $absPath = rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/\\') . '/dental/' . ltrim($logoPath, '/');
            if (!file_exists($absPath)) {
                $absPath = realpath(__DIR__ . '/../' . $logoPath);
            }
            if ($absPath && file_exists($absPath)) {
                $ext = strtolower(pathinfo($absPath, PATHINFO_EXTENSION));
                if ($ext === 'svg') $ext = 'PNG';
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'PNG', 'JPG', 'JPEG', 'GIF'])) {
                    $hasLogo = true;
                    $size = @getimagesize($absPath);
                    if ($size && $size[0] > 0) {
                        $logoH = ($logoW * $size[1]) / $size[0];
                    }
                    if ($logoH == 0) $logoH = 15;
                    if ($logoH > 22) $logoH = 22; // limit height
                }
            }
        }
        
        if ($hasLogo) {
            $textX = 115;
            $textW = 55;
            $logoX = 172;
            try {
                $pdf->Image($absPath, $logoX, $startY, $logoW, 0, strtoupper($ext));
            } catch (Throwable $e) {}
        } else {
            $textX = 115;
            $textW = 85;
        }
        
        // Render dental center text
        $pdf->SetXY($textX, $startY);
        $pdf->SetTextColor(0, 75, 147); // Azul Presidente
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell($textW, 5.5, pdf_utf8_decode(strtoupper($nombre)), 0, 1, 'R');
        
        $pdf->SetTextColor(80, 80, 80);
        $pdf->SetFont('Arial', '', 8.5);
        if (!empty($ruc)) {
            $pdf->SetX($textX);
            $pdf->Cell($textW, 4, pdf_utf8_decode('RUC: ' . $ruc), 0, 1, 'R');
        }
        if (!empty($dir)) {
            $pdf->SetX($textX);
            $pdf->MultiCell($textW, 3.8, pdf_utf8_decode($dir), 0, 'R');
        }
        if (!empty($tel)) {
            $pdf->SetX($textX);
            $pdf->Cell($textW, 4, pdf_utf8_decode('Teléfono: ' . $tel), 0, 1, 'R');
        }
        
        $endRightY = $pdf->GetY();
        
        // Align and draw separation line
        $maxY = max($endLeftY, $endRightY, $startY + $logoH);
        $pdf->SetY($maxY + 4);
        
        $pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());
        $pdf->Ln(5);
        
        // Table Headers
        $pdf->SetFillColor(0, 75, 147); // Azul Presidente
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFont('Arial', 'B', 9);
        
        // Column widths: Date (30), Patient (65), Doc Type/Nro (40), Payment Method (25), Amount (30)
        $pdf->Cell(30, 7, "FECHA", 1, 0, 'C', true);
        $pdf->Cell(65, 7, "PACIENTE", 1, 0, 'L', true);
        $pdf->Cell(40, 7, "NRO DOCUMENTO", 1, 0, 'C', true);
        $pdf->Cell(25, 7, "METODO", 1, 0, 'C', true);
        $pdf->Cell(30, 7, "MONTO (S/)", 1, 1, 'R', true);
        
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('Arial', '', 8.5);
        
        $total = 0.00;
        $colorAlterno = false;
        
        foreach ($pagos as $p) {
            // Zebra stripe background
            if ($colorAlterno) {
                $pdf->SetFillColor(245, 248, 252);
            } else {
                $pdf->SetFillColor(255, 255, 255);
            }
            
            $fecha = date('d/m/Y H:i', strtotime($p['fecha_pago']));
            $paciente = pdf_utf8_decode($p['nombres'] . ' ' . $p['apellidos'] . ' (' . $p['dni'] . ')');
            $doc = pdf_utf8_decode(($p['tipo_documento'] ?? 'Ticket') . ': ' . (!empty($p['num_documento']) ? $p['num_documento'] : str_pad($p['id'], 6, '0', STR_PAD_LEFT)));
            $metodo = pdf_utf8_decode($p['metodo_pago']);
            $monto = (float)$p['monto'];
            
            $total += $monto;
            
            // Prevent overflow in patient name cell
            if (strlen($paciente) > 36) {
                $paciente = substr($paciente, 0, 34) . '..';
            }
            
            $pdf->Cell(30, 6, $fecha, 1, 0, 'C', true);
            $pdf->Cell(65, 6, $paciente, 1, 0, 'L', true);
            $pdf->Cell(40, 6, $doc, 1, 0, 'C', true);
            $pdf->Cell(25, 6, $metodo, 1, 0, 'C', true);
            $pdf->Cell(30, 6, number_format($monto, 2), 1, 1, 'R', true);
            
            $colorAlterno = !$colorAlterno;
        }
        
        // Table Footer (Total)
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetFillColor(240, 240, 240);
        $pdf->Cell(160, 8, "TOTAL NETO RECAUDADO", 1, 0, 'R', true);
        $pdf->Cell(30, 8, "S/ " . number_format($total, 2), 1, 1, 'R', true);
        
        // Monto en letras debajo del total
        $pdf->Ln(2);
        $pdf->SetFont('Arial', 'I', 9.5);
        $pdf->SetTextColor(80, 80, 80);
        $montoEnLetras = $this->formatearMontoLetras($total);
        $pdf->Cell(190, 6, pdf_utf8_decode(ucfirst($montoEnLetras)), 0, 1, 'R');
        
        $pdf->Ln(8);
        $pdf->SetFont('Arial', 'I', 8.5);
        $pdf->SetTextColor(80, 80, 80);
        $pdf->Cell(190, 4, pdf_utf8_decode("Total de registros impresos: " . count($pagos)), 0, 1, 'L');
        
        // Generación del QR para el reporte
        $qr_url_scan = base_url . "Pagos/reporte?desde=" . $desde . "&hasta=" . $hasta;
        $qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($qr_url_scan);
        
        $pdf->Ln(10);
        $pdf->SetFont('Arial', 'B', 8.5);
        $pdf->SetTextColor(100, 100, 100);
        $pdf->Cell(190, 4, pdf_utf8_decode("ESCANEÉ EL CÓDIGO QR PARA VERIFICAR EL REPORTE ORIGINAL"), 0, 1, 'C');
        $pdf->Ln(2);
        
        // Centered QR Code
        try {
            $pdf->Image($qr_url, 90, $pdf->GetY(), 30, 30, "PNG");
            $pdf->Ln(32); // Space below image
        } catch (Throwable $e) {}
        
        $pdf->SetFont('Arial', 'I', 7.5);
        $pdf->Cell(190, 4, pdf_utf8_decode("Generado automáticamente por el Sistema de Clínicas COOBAZ-GDC"), 0, 1, 'C');
        
        $pdf->Output('I', 'Reporte_Ingresos_' . $desde . '_a_' . $hasta . '.pdf');
    }

    private function formatearMontoLetras($monto) {
        $enteros = (int)floor($monto);
        $centavos = (int)round(($monto - $enteros) * 100);
        
        $letrasEntero = $this->numeroALetras($enteros);
        $strCentavos = str_pad($centavos, 2, '0', STR_PAD_LEFT);
        
        return "son " . $letrasEntero . " con " . $strCentavos . "/100 soles";
    }

    private function numeroALetras($number) {
        $ones = array(
            0 => '', 1 => 'un', 2 => 'dos', 3 => 'tres', 4 => 'cuatro', 5 => 'cinco', 
            6 => 'seis', 7 => 'siete', 8 => 'ocho', 9 => 'nueve', 10 => 'diez', 
            11 => 'once', 12 => 'doce', 13 => 'trece', 14 => 'catorce', 15 => 'quince', 
            16 => 'dieciséis', 17 => 'diecisiete', 18 => 'dieciocho', 19 => 'diecinueve', 
            20 => 'veinte', 30 => 'treinta', 40 => 'cuarenta', 50 => 'cincuenta', 
            60 => 'sesenta', 70 => 'setenta', 80 => 'ochenta', 90 => 'noventa'
        );
        
        $tens_spec = array(
            21 => 'veintiuno', 22 => 'veintidós', 23 => 'veintitrés', 24 => 'veinticuatro', 
            25 => 'veinticinco', 26 => 'veintiséis', 27 => 'veintisiete', 28 => 'veintiocho', 
            29 => 'veintinueve'
        );

        $hundreds = array(
            100 => 'cien', 200 => 'doscientos', 300 => 'trescientos', 400 => 'cuatrocientos', 
            500 => 'quinientos', 600 => 'seiscientos', 700 => 'setecientos', 800 => 'ochocientos', 
            900 => 'novecientos'
        );

        if ($number == 0) return 'cero';
        
        $num = (int)$number;
        
        if ($num < 0) return 'menos ' . $this->numeroALetras(abs($num));
        
        $letters = '';
        
        // Millones
        if (floor($num / 1000000) > 0) {
            $millones = (int)floor($num / 1000000);
            if ($millones == 1) {
                $letters .= 'un millón ';
            } else {
                $letters .= $this->numeroALetras($millones) . ' millones ';
            }
            $num %= 1000000;
        }
        
        // Miles
        if (floor($num / 1000) > 0) {
            $miles = (int)floor($num / 1000);
            if ($miles == 1) {
                $letters .= 'mil ';
            } else {
                $letters .= $this->numeroALetras($miles) . ' mil ';
            }
            $num %= 1000;
        }
        
        // Centenas
        if (floor($num / 100) > 0) {
            $centenas = (int)floor($num / 100);
            if ($num == 100) {
                $letters .= 'cien ';
            } else if ($centenas == 1) {
                $letters .= 'ciento ';
            } else {
                $letters .= $hundreds[$centenas * 100] . ' ';
            }
            $num %= 100;
        }
        
        // Decenas y Unidades
        if ($num > 0) {
            if ($num <= 20) {
                $letters .= $ones[$num];
            } else if ($num >= 21 && $num <= 29) {
                $letters .= $tens_spec[$num];
            } else {
                $decenas = (int)(floor($num / 10) * 10);
                $unidades = $num % 10;
                $letters .= $ones[$decenas];
                if ($unidades > 0) {
                    $letters .= ' y ' . $ones[$unidades];
                }
            }
        }
        
        return trim($letters);
    }
}
?>
