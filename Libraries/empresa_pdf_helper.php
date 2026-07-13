<?php
/**
 * Helper para encabezado de empresa en PDFs (FPDF)
 * Carga los datos de la tabla `configuracion` y renderiza
 * logo + datos institucionales en cualquier ticket/PDF.
 */

/**
 * Decodifica una cadena UTF-8 a ISO-8859-1 para compatibilidad con FPDF.
 * Reemplaza la función obsoleta utf8_decode().
 */
if (!function_exists('pdf_utf8_decode')) {
    function pdf_utf8_decode(?string $string): string {
        if ($string === null) {
            return '';
        }
        if (function_exists('mb_convert_encoding')) {
            return mb_convert_encoding($string, 'ISO-8859-1', 'UTF-8');
        }
        if (function_exists('iconv')) {
            $converted = @iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $string);
            if ($converted !== false) {
                return $converted;
            }
        }
        // Fallback silencioso usando el antiguo utf8_decode si nada más funciona
        return @utf8_decode($string);
    }
}

function getEmpresaConfig(): array {
    try {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        $stmt = $pdo->query("SELECT * FROM configuracion LIMIT 1");
        $row  = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: [];
    } catch (Throwable $e) {
        return [];
    }
}

/**
 * Renderiza el encabezado de empresa en un PDF FPDF.
 *
 * @param FPDF   $pdf         Instancia del PDF
 * @param float  $anchoUtil   Ancho útil en mm (ancho total - márgenes)
 * @param bool   $esTicket    true = formato ticket 80mm | false = A4
 */
function renderEncabezadoEmpresa(FPDF $pdf, float $anchoUtil, bool $esTicket = true): void {
    $emp = getEmpresaConfig();

    $nombre   = $emp['nombre']    ?? 'CLÍNICA DENTAL';
    $ruc      = $emp['ruc']       ?? '';
    $dir      = $emp['direccion'] ?? '';
    $tel      = $emp['telefono']  ?? '';
    $logoPath = $emp['logo']      ?? '';

    // --- Logo ---
    if (!empty($logoPath)) {
        $absPath = rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/\\') . '/dental/' . ltrim($logoPath, '/');
        if (!file_exists($absPath)) {
            // Intentar ruta relativa desde el controlador (htdocs/dental/)
            $absPath = realpath(__DIR__ . '/../' . $logoPath);
        }
        if ($absPath && file_exists($absPath)) {
            $ext = strtolower(pathinfo($absPath, PATHINFO_EXTENSION));
            if ($ext === 'svg') $ext = 'PNG'; // FPDF no soporta SVG; fallback a texto
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'PNG', 'JPG', 'JPEG', 'GIF'])) {
                if ($esTicket) {
                    $logoW = 22;
                    $logoX = ($anchoUtil - $logoW) / 2 + 5; // centrado en ticket
                } else {
                    $logoW = 35;
                    $logoX = ($anchoUtil - $logoW) / 2 + 15; // centrado en A4
                }
                try {
                    // Calcular el alto dinámico según la proporción real de la imagen
                    $logoH = 0;
                    if (file_exists($absPath)) {
                        $size = @getimagesize($absPath);
                        if ($size && $size[0] > 0) {
                            $logoH = ($logoW * $size[1]) / $size[0];
                        }
                    }
                    if ($logoH == 0) {
                        $logoH = $esTicket ? 18 : 24; // fallback si no se puede leer la imagen
                    }
                    
                    // Si el logo es exageradamente alto, lo limitamos para no empujar todo el reporte
                    if ($logoH > ($esTicket ? 25 : 35)) {
                        $logoH = $esTicket ? 25 : 35;
                        // Forzar alto en la renderización para que mantenga límites
                        $pdf->Image($absPath, $logoX, $pdf->GetY(), $logoW, $logoH, strtoupper($ext));
                    } else {
                        $pdf->Image($absPath, $logoX, $pdf->GetY(), $logoW, 0, strtoupper($ext));
                    }
                    
                    $pdf->Ln($logoH + 3); // Espacio dinámico + 3mm de separación
                } catch (Throwable $e) {
                    // Si falla la imagen, continuar sin logo
                }
            }
        }
    }

    // --- Nombre de la empresa (tamaño dinámico, negrita, centrado) ---
    $tituloSize = $esTicket ? 11 : 16;
    $pdf->SetFont('Arial', 'B', $tituloSize);
    
    if ($esTicket) {
        $pdf->MultiCell($anchoUtil, 5, pdf_utf8_decode(strtoupper($nombre)), 0, 'C');
    } else {
        $pdf->Cell($anchoUtil, 8, pdf_utf8_decode(strtoupper($nombre)), 0, 1, 'C');
    }

    // --- RUC, Dirección, Teléfono (centrados, tamaño uniforme) ---
    $fSize = $esTicket ? 7 : 10;
    $lh    = $esTicket ? 4 : 5;  // line height
    $pdf->SetFont('Arial', '', $fSize);

    if (!empty($ruc)) {
        $pdf->Cell($anchoUtil, $lh, 'RUC: ' . $ruc, 0, 1, 'C');
    }
    if (!empty($dir)) {
        $pdf->Cell($anchoUtil, $lh, pdf_utf8_decode('Dirección: ' . $dir), 0, 1, 'C');
    }
    if (!empty($tel)) {
        $pdf->Cell($anchoUtil, $lh, pdf_utf8_decode('Teléfono: ' . $tel), 0, 1, 'C');
    }
}
