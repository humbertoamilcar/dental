<?php
// Views/Pagos/verificar.php
?>
<!DOCTYPE html>
<html lang="es" class="light-style" dir="ltr" data-theme="theme-default">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Verificación de Ticket | Sistema Dental</title>
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo BASE_URL; ?>Assets/img/favicon/favicon.ico" />
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />
    <!-- Icons -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>Assets/vendor/fonts/tabler-icons.css" />
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>Assets/vendor/fonts/fontawesome.css" />
    <!-- Core CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>Assets/vendor/css/rtl/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>Assets/vendor/css/rtl/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>Assets/css/demo.css" />
    
    <style>
        body {
            background: linear-gradient(135deg, #f5f7ff 0%, #eef1ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Public Sans', sans-serif;
            padding: 20px;
        }
        .verification-card {
            max-width: 600px;
            width: 100%;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(115, 103, 240, 0.08);
            border: none;
            overflow: hidden;
            background-color: #ffffff;
            animation: slideUp 0.6s ease-out;
        }
        .verification-header {
            padding: 40px 20px 30px 20px;
            text-align: center;
            position: relative;
        }
        .success-header {
            background: linear-gradient(135deg, rgba(40, 199, 111, 0.1) 0%, rgba(40, 199, 111, 0.05) 100%);
            border-bottom: 1px solid rgba(40, 199, 111, 0.15);
        }
        .error-header {
            background: linear-gradient(135deg, rgba(234, 84, 85, 0.1) 0%, rgba(234, 84, 85, 0.05) 100%);
            border-bottom: 1px solid rgba(234, 84, 85, 0.15);
        }
        .icon-circle {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px auto;
            position: relative;
        }
        .success-icon-circle {
            background-color: #28c76f;
            box-shadow: 0 0 20px rgba(40, 199, 111, 0.4);
            animation: pulseSuccess 2s infinite;
        }
        .error-icon-circle {
            background-color: #ea5455;
            box-shadow: 0 0 20px rgba(234, 84, 85, 0.4);
            animation: pulseError 2s infinite;
        }
        .icon-circle i {
            font-size: 40px;
            color: #ffffff;
        }
        .verification-title {
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }
        .success-title {
            color: #28c76f;
        }
        .error-title {
            color: #ea5455;
        }
        .badge-verified {
            background-color: rgba(40, 199, 111, 0.15);
            color: #28c76f;
            font-weight: 600;
            padding: 6px 16px;
            border-radius: 50px;
            display: inline-block;
            font-size: 13px;
            text-transform: uppercase;
        }
        .badge-invalid {
            background-color: rgba(234, 84, 85, 0.15);
            color: #ea5455;
            font-weight: 600;
            padding: 6px 16px;
            border-radius: 50px;
            display: inline-block;
            font-size: 13px;
            text-transform: uppercase;
        }
        .info-label {
            font-size: 12px;
            font-weight: 600;
            color: #a1b0cb;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }
        .info-value {
            font-size: 14px;
            font-weight: 600;
            color: #2f3c54;
        }
        .detail-table thead th {
            background-color: #f8f9fa !important;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: #5d596c !important;
            border-bottom: 1px solid #dbdade !important;
        }
        .detail-table tbody td {
            font-size: 13px;
            color: #5d596c;
            vertical-align: middle;
        }
        .total-box {
            background: linear-gradient(90deg, #7367f0 0%, #9e95f5 100%);
            color: #ffffff;
            border-radius: 10px;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(115, 103, 240, 0.2);
        }
        .footer-logo {
            text-align: center;
            color: #adb5bd;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes pulseSuccess {
            0% {
                box-shadow: 0 0 0 0 rgba(40, 199, 111, 0.4);
            }
            70% {
                box-shadow: 0 0 0 15px rgba(40, 199, 111, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(40, 199, 111, 0);
            }
        }
        @keyframes pulseError {
            0% {
                box-shadow: 0 0 0 0 rgba(234, 84, 85, 0.4);
            }
            70% {
                box-shadow: 0 0 0 15px rgba(234, 84, 85, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(234, 84, 85, 0);
            }
        }
    </style>
</head>
<body>

    <div class="verification-card card">
        <?php if ($data['valido']) { 
            $pago = $data['pago'];
            $documentoLabel = strtoupper($pago['tipo_documento'] ?? 'TICKET');
            $documentoNumero = !empty($pago['num_documento']) ? $pago['num_documento'] : str_pad($pago['id'], 6, '0', STR_PAD_LEFT);
        ?>
            <!-- HEADER VERIFICADO CON ÉXITO -->
            <div class="verification-header success-header">
                <div class="icon-circle success-icon-circle">
                    <i class="ti ti-circle-check"></i>
                </div>
                <h3 class="verification-title success-title">TICKET VERIFICADO</h3>
                <span class="badge-verified"><i class="ti ti-shield-check me-1"></i>Documento Auténtico</span>
            </div>
            
            <div class="card-body p-4">
                <!-- DETALLES DE TRANSACCIÓN -->
                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-4">
                        <div class="info-label">Tipo Documento</div>
                        <div class="info-value"><?php echo $documentoLabel; ?></div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="info-label">Nro. Documento</div>
                        <div class="info-value"><?php echo $documentoNumero; ?></div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="info-label">Fecha de Emisión</div>
                        <div class="info-value"><?php echo $pago['fecha_pago']; ?></div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="info-label">Paciente</div>
                        <div class="info-value"><?php echo $pago['nombres'] . ' ' . $pago['apellidos']; ?></div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="info-label">DNI / RUC</div>
                        <div class="info-value"><?php echo $pago['dni']; ?></div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="info-label">Método de Pago</div>
                        <div class="info-value"><?php echo $pago['metodo_pago']; ?></div>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <!-- DETALLE DE COBRO TABLE -->
                <h6 class="fw-bold mb-3 text-secondary text-uppercase" style="font-size: 12px; letter-spacing: 0.5px;"><i class="ti ti-list-details me-1"></i> Conceptos del Pago</h6>
                <div class="table-responsive border rounded mb-4">
                    <table class="table detail-table m-0">
                        <thead>
                            <tr>
                                <th>Concepto / Detalle</th>
                                <th class="text-center">Cant.</th>
                                <th class="text-end">Precio</th>
                                <th class="text-end">Importe</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $total_svc = 0.00;
                            foreach ($data['servicios'] as $dsv) $total_svc += (float)$dsv['subtotal'];
                            $total_prod = 0.00;
                            foreach ($data['productos'] as $dp) $total_prod += (float)$dp['subtotal'];
                            
                            $monto_libre = (float)$pago['monto'] - $total_svc - $total_prod;
                            
                            if ($monto_libre > 0.005) { ?>
                                <tr>
                                    <td class="fw-semibold">Cobro General (Servicio Clínico Libre)</td>
                                    <td class="text-center">1</td>
                                    <td class="text-end">S/ <?php echo number_format($monto_libre, 2); ?></td>
                                    <td class="text-end fw-semibold">S/ <?php echo number_format($monto_libre, 2); ?></td>
                                </tr>
                            <?php } ?>
                            
                            <?php foreach ($data['servicios'] as $dsv) { ?>
                                <tr>
                                    <td class="fw-semibold"><span class="badge bg-label-info me-1" style="font-size: 10px; padding: 2px 6px;">Servicio</span> <?php echo $dsv['nombre']; ?></td>
                                    <td class="text-center"><?php echo $dsv['cantidad']; ?></td>
                                    <td class="text-end">S/ <?php echo number_format($dsv['precio_unitario'], 2); ?></td>
                                    <td class="text-end fw-semibold">S/ <?php echo number_format($dsv['subtotal'], 2); ?></td>
                                </tr>
                            <?php } ?>
                            
                            <?php foreach ($data['productos'] as $det) { ?>
                                <tr>
                                    <td class="fw-semibold"><span class="badge bg-label-success me-1" style="font-size: 10px; padding: 2px 6px;">Producto</span> <?php echo $det['nombre']; ?></td>
                                    <td class="text-center"><?php echo $det['cantidad']; ?></td>
                                    <td class="text-end">S/ <?php echo number_format($det['precio_unitario'], 2); ?></td>
                                    <td class="text-end fw-semibold">S/ <?php echo number_format($det['subtotal'], 2); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- TOTAL BOX -->
                <div class="total-box mb-4">
                    <span class="fw-bold fs-5 text-uppercase">Monto Total Cancelado</span>
                    <span class="fw-bold fs-4">S/ <?php echo number_format($pago['monto'], 2); ?></span>
                </div>
                
                <div class="footer-logo mt-4">
                    <i class="ti ti-building-hospital me-1"></i> SISTEMA CLÍNICO DENTAL OFICIAL<br>
                    <span class="text-muted" style="font-size: 9px;">VERIFICACIÓN EN TIEMPO REAL &bull; SEGURIDAD GARANTIZADA</span>
                </div>
            </div>
            
        <?php } else { ?>
            <!-- HEADER TICKET NO VÁLIDO -->
            <div class="verification-header error-header">
                <div class="icon-circle error-icon-circle">
                    <i class="ti ti-circle-x"></i>
                </div>
                <h3 class="verification-title error-title">TICKET NO ENCONTRADO</h3>
                <span class="badge-invalid"><i class="ti ti-alert-triangle me-1"></i>Documento No Verificado</span>
            </div>
            
            <div class="card-body p-5 text-center">
                <p class="text-muted fs-6 mb-4">
                    El documento o código escaneado no coincide con ningún registro activo en el sistema oficial de clínicas.
                </p>
                <div class="alert alert-danger d-flex align-items-center justify-content-center p-3 mb-4" role="alert">
                    <i class="ti ti-shield-alert me-2 fs-4"></i>
                    <div>
                        <strong>¡ADVERTENCIA!</strong> Este documento podría ser fraudulento o haber sido eliminado.
                    </div>
                </div>
                
                <hr class="my-4">
                
                <div class="footer-logo">
                    <i class="ti ti-building-hospital me-1"></i> SISTEMA CLÍNICO DENTAL OFICIAL<br>
                    <span class="text-muted" style="font-size: 9px;">VERIFICACIÓN EN TIEMPO REAL &bull; SEGURIDAD GARANTIZADA</span>
                </div>
            </div>
        <?php } ?>
    </div>

</body>
</html>
