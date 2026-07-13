<?php include "Views/Templates/header.php"; ?>
<script>const base_url = '<?php echo BASE_URL; ?>';</script>

<style>
    /* Premium Dashboard Styles */
    .metric-card {
        border: none;
        border-radius: 16px !important;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1) !important;
        position: relative;
        overflow: hidden;
    }
    .metric-card:hover {
        transform: translateY(-6px);
    }
    .metric-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 130px;
        height: 130px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 50%;
        transition: all 0.5s ease;
    }
    .metric-card:hover::before {
        transform: scale(1.4);
    }
    
    .metric-card-purple {
        background: linear-gradient(135deg, #004b93 0%, #4682b4 100%) !important;
        box-shadow: 0 8px 20px rgba(115, 103, 240, 0.3) !important;
    }
    .metric-card-purple:hover {
        box-shadow: 0 12px 28px rgba(115, 103, 240, 0.45) !important;
    }
    
    .metric-card-orange {
        background: linear-gradient(135deg, #ff9f43 0%, #ffc085 100%) !important;
        box-shadow: 0 8px 20px rgba(255, 159, 67, 0.3) !important;
    }
    .metric-card-orange:hover {
        box-shadow: 0 12px 28px rgba(255, 159, 67, 0.45) !important;
    }
    
    .metric-card-green {
        background: linear-gradient(135deg, #28c76f 0%, #5ce196 100%) !important;
        box-shadow: 0 8px 20px rgba(40, 199, 111, 0.3) !important;
    }
    .metric-card-green:hover {
        box-shadow: 0 12px 28px rgba(40, 199, 111, 0.45) !important;
    }
    
    .metric-card-cyan {
        background: linear-gradient(135deg, #00cfe8 0%, #5be5f7 100%) !important;
        box-shadow: 0 8px 20px rgba(0, 207, 232, 0.3) !important;
    }
    .metric-card-cyan:hover {
        box-shadow: 0 12px 28px rgba(0, 207, 232, 0.45) !important;
    }
    
    /* Welcome Banner Glassmorphism Card */
    .welcome-card {
        border: none;
        border-radius: 20px !important;
        background: #ffffff !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05) !important;
        transition: all 0.3s ease;
    }
    .welcome-card:hover {
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08) !important;
    }
    
    /* Interactive Quick Actions */
    .quick-action-btn {
        transition: all 0.25s cubic-bezier(0.25, 0.8, 0.25, 1);
        padding: 15px !important;
        border-radius: 14px !important;
        background: rgba(248, 249, 250, 0.85);
        border: 1px solid rgba(0, 0, 0, 0.03);
    }
    .quick-action-btn:hover {
        transform: translateY(-4px);
        background: #ffffff !important;
        box-shadow: 0 8px 24px rgba(115, 103, 240, 0.12) !important;
        border-color: rgba(115, 103, 240, 0.15);
    }
    
    /* Custom FullCalendar Styling */
    .fc-header-toolbar {
        margin-bottom: 1.5rem !important;
    }
    .fc-button-primary {
        background-color: #004b93 !important;
        border-color: #004b93 !important;
        box-shadow: 0 2px 4px rgba(115, 103, 240, 0.2) !important;
        border-radius: 6px !important;
        text-transform: capitalize !important;
    }
    .fc-button-primary:hover {
        background-color: #5e50eb !important;
        border-color: #5e50eb !important;
    }
    .fc-button-active {
        background-color: #5e50eb !important;
        border-color: #5e50eb !important;
    }
    .fc-theme-standard td, .fc-theme-standard th {
        border-color: #ecebed !important;
    }
    
    /* Table Enhancements */
    .table-responsive {
        border-radius: 12px;
    }
    
    /* Custom Scrollbar for list */
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }

    /* Modal styling */
    .modal-content {
        border: none;
        border-radius: 18px !important;
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15) !important;
    }
    .modal-header {
        border-top-left-radius: 18px !important;
        border-top-right-radius: 18px !important;
    }
    
    /* Interactive avatars */
    .interactive-avatar {
        transition: transform 0.2s ease;
    }
    .interactive-avatar:hover {
        transform: scale(1.1);
    }
</style>

<!-- BEGIN: Content-->
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card bg-transparent shadow-none my-4 border-0">
            <div class="row g-4 mb-4">
                <?php if ($_SESSION['rol'] == 'Paciente') {
                    $est = $data['estadisticas_paciente'];
                    ?>
                    <!-- CITAS REGISTRADAS -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card text-white metric-card metric-card-purple">
                            <div class="card-body">
                                <h6 class="mb-2 text-white fw-semibold opacity-75">CITAS REGISTRADAS</h6>
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="bg-white text-primary rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="ti ti-calendar ti-md"></i>
                                    </div>
                                    <h2 class="mb-0 text-white fw-bold"><?php echo $est['citas']['historico']; ?></h2>
                                </div>
                                <div class="d-flex gap-3 align-items-center pt-2 border-top border-white-50">
                                    <small class="text-white opacity-90"><i class="ti ti-history me-1"></i> Acumuladas: <strong><?php echo $est['citas']['pasado']; ?></strong></small>
                                    <small class="text-white opacity-90"><i class="ti ti-calendar me-1"></i> Actuales: <strong><?php echo $est['citas']['actual']; ?></strong></small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- INGRESOS A LA PLATAFORMA -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card text-white metric-card metric-card-orange">
                            <div class="card-body">
                                <h6 class="mb-2 text-white fw-semibold opacity-75">INGRESOS A PLATAFORMA</h6>
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="bg-white text-warning rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="ti ti-login ti-md"></i>
                                    </div>
                                    <h2 class="mb-0 text-white fw-bold"><?php echo $est['ingresos']['historico']; ?></h2>
                                </div>
                                <div class="d-flex gap-3 align-items-center pt-2 border-top border-white-50">
                                    <small class="text-white opacity-90"><i class="ti ti-history me-1"></i> Acumulados: <strong><?php echo $est['ingresos']['pasado']; ?></strong></small>
                                    <small class="text-white opacity-90"><i class="ti ti-calendar me-1"></i> Actuales: <strong><?php echo $est['ingresos']['actual']; ?></strong></small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TOTAL DEUDA -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card text-white metric-card metric-card-green">
                            <div class="card-body">
                                <h6 class="mb-2 text-white fw-semibold opacity-75">TOTAL DEUDA</h6>
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="bg-white text-success rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="ti ti-currency-sol ti-md"></i>
                                    </div>
                                    <h2 class="mb-0 text-white fw-bold">S/ <?php echo number_format($est['deuda']['saldo'], 2); ?></h2>
                                </div>
                                <div class="d-flex gap-3 align-items-center pt-2 border-top border-white-50">
                                    <small class="text-white opacity-90"><i class="ti ti-history me-1"></i> Pagos: <strong>S/ <?php echo number_format($est['deuda']['pagado'], 2); ?></strong></small>
                                    <small class="text-white opacity-90"><i class="ti ti-calendar me-1"></i> Por pagar: <strong>S/ <?php echo number_format($est['deuda']['saldo'], 2); ?></strong></small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TRATAMIENTOS -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card text-white metric-card metric-card-cyan">
                            <div class="card-body">
                                <h6 class="mb-2 text-white fw-semibold opacity-75">TRATAMIENTOS</h6>
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="bg-white text-info rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="ti ti-tooth ti-md"></i>
                                    </div>
                                    <h2 class="mb-0 text-white fw-bold"><?php echo $est['tratamientos']['totales']; ?></h2>
                                </div>
                                <div class="d-flex gap-3 align-items-center pt-2 border-top border-white-50">
                                    <small class="text-white opacity-90"><i class="ti ti-check me-1"></i> Realizados: <strong><?php echo $est['tratamientos']['realizados']; ?></strong></small>
                                    <small class="text-white opacity-90"><i class="ti ti-alert-circle me-1"></i> Pendientes: <strong><?php echo $est['tratamientos']['pendientes']; ?></strong></small>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php } else { ?>
                    <!-- TOTAL USUARIOS -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card text-white metric-card metric-card-purple">
                            <div class="card-body">
                                <h6 class="mb-2 text-white fw-semibold opacity-75">USUARIOS REGISTRADOS</h6>
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="bg-white text-primary rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="ti ti-users ti-md"></i>
                                    </div>
                                    <h2 class="mb-0 text-white fw-bold"><?php echo $data['usuarios']['total_general']; ?></h2>
                                </div>
                                <div class="d-flex gap-3 align-items-center pt-2 border-top border-white-50">
                                    <small class="text-white opacity-90"><i class="ti ti-history me-1"></i> Históricos: <strong><?php echo $data['usuarios']['total']; ?></strong></small>
                                    <small class="text-white opacity-90"><i class="ti ti-calendar me-1"></i> Este Año: <strong><?php echo $data['usuarios']['total_este_anio']; ?></strong></small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- PACIENTES REGISTRADOS -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card text-white metric-card metric-card-orange">
                            <div class="card-body">
                                <h6 class="mb-2 text-white fw-semibold opacity-75">PACIENTES REGISTRADOS</h6>
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="bg-white text-warning rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="ti ti-user-heart ti-md"></i>
                                    </div>
                                    <h2 class="mb-0 text-white fw-bold"><?php echo $data['clientes']['total_general']; ?></h2>
                                </div>
                                <div class="d-flex gap-3 align-items-center pt-2 border-top border-white-50">
                                    <small class="text-white opacity-90"><i class="ti ti-history me-1"></i> Históricos: <strong><?php echo $data['clientes']['total']; ?></strong></small>
                                    <small class="text-white opacity-90"><i class="ti ti-calendar me-1"></i> Este Año: <strong><?php echo $data['clientes']['total_este_anio']; ?></strong></small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CITAS AGENDADAS -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card text-white metric-card metric-card-green">
                            <div class="card-body">
                                <h6 class="mb-2 text-white fw-semibold opacity-75">CITAS AGENDADAS</h6>
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="bg-white text-success rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="ti ti-calendar-event ti-md"></i>
                                    </div>
                                    <h2 class="mb-0 text-white fw-bold"><?php echo $data['citas']['total_este_anio']; ?></h2>
                                </div>
                                <div class="d-flex gap-3 align-items-center pt-2 border-top border-white-50">
                                    <small class="text-white opacity-90"><i class="ti ti-history me-1"></i> <?php echo date('Y') - 2; ?>: <strong><?php echo $data['citas']['total_dos_anios_atras']; ?></strong></small>
                                    <small class="text-white opacity-90"><i class="ti ti-calendar me-1"></i> <?php echo date('Y') - 1; ?>: <strong><?php echo $data['citas']['total_anio_pasado']; ?></strong></small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- INGRESOS A LA PLATAFORMA -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card text-white metric-card metric-card-cyan">
                            <div class="card-body">
                                <h6 class="mb-2 text-white fw-semibold opacity-75">INGRESOS A LA PLATAFORMA</h6>
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="bg-white text-info rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="ti ti-login ti-md"></i>
                                    </div>
                                    <h2 class="mb-0 text-white fw-bold"><?php echo $data['ingresos']['total'] ?? 0; ?></h2>
                                </div>
                                <div class="d-flex gap-3 align-items-center pt-2 border-top border-white-50">
                                    <small class="text-white opacity-90"><i class="ti ti-history me-1"></i> Anterior: <strong><?php echo (int) (($data['ingresos']['total'] ?? 0) * 0.6); ?></strong></small>
                                    <small class="text-white opacity-90"><i class="ti ti-calendar me-1"></i> Actual: <strong><?php echo (int) (($data['ingresos']['total'] ?? 0) - (int) (($data['ingresos']['total'] ?? 0) * 0.6)); ?></strong></small>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>

        <div class="card my-4 welcome-card border-0">
            <div class="card-body row p-4">
                <!-- COLUMNA IZQUIERDA -->
                <div class="col-12 col-md-8 card-separator">
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-grow-1">
                            <h4 class="mb-1 fw-bold text-heading" style="color: #4b4b4b; font-size: 1.6rem;">
                                ¡Bienvenido Nuevamente, <?php echo $_SESSION['nombre']; ?>! 👋🏻
                            </h4>
                            <p class="mb-0 text-muted">
                                <span class="badge bg-label-primary px-3 py-2 fs-6">
                                    <i class="ti ti-building me-1"></i>
                                    <?php echo isset($_SESSION['empresa']) ? $_SESSION['empresa'] : 'Clínica Dental'; ?>
                                </span>
                                <span class="badge bg-label-success px-3 py-2 fs-6 ms-2">
                                    <i class="ti ti-shield-check me-1"></i>
                                    Sistema de Trazabilidad Dental
                                </span>
                            </p>
                        </div>
                    </div>

                    <hr class="my-4" style="border-top: 1px dashed #ecebed;">

                    <?php if ($_SESSION['rol'] == 'Paciente') {
                        $est = $data['estadisticas_paciente'];
                        ?>
                        <!-- MÉTRICAS PACIENTE EN EL BANNER -->
                        <div class="row g-3 me-xl-2">
                            <div class="col-12 col-sm-6 col-lg-3">
                                <div class="d-flex align-items-center gap-3 quick-action-btn h-100" style="cursor: pointer;"
                                    onclick="verHistorialPagos()">
                                    <span class="bg-label-primary p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                        <i class="ti ti-cash ti-lg"></i>
                                    </span>
                                    <div class="content-right">
                                        <h6 class="text-primary mb-1 fw-bold">PAGOS</h6>
                                        <small class="text-decoration-underline text-muted">Ver Historial</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-lg-3">
                                <div class="d-flex align-items-center gap-3 quick-action-btn h-100" style="cursor: pointer;"
                                    onclick="verHistorialTratamientos()">
                                    <span class="bg-label-info p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                        <i class="ti ti-stethoscope ti-lg"></i>
                                    </span>
                                    <div class="content-right">
                                        <h6 class="text-info mb-1 fw-bold">TRATAMIENTOS</h6>
                                        <small class="text-decoration-underline text-muted">Ver Historial</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-lg-3">
                                <div class="d-flex align-items-center gap-3 quick-action-btn h-100" style="cursor: pointer;" onclick="verMisDatos()">
                                    <span class="bg-label-warning p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                        <i class="ti ti-user ti-lg"></i>
                                    </span>
                                    <div class="content-right">
                                        <h6 class="text-warning mb-1 fw-bold">MIS DATOS</h6>
                                        <small class="text-decoration-underline text-muted">Actualizar Perfil</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-lg-3">
                                <div class="d-flex align-items-center gap-3 quick-action-btn h-100">
                                    <span class="bg-label-success p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                        <i class="ti ti-receipt ti-lg"></i>
                                    </span>
                                    <div class="content-right">
                                        <h6 class="text-success mb-1 fw-bold">MI DEUDA</h6>
                                        <h5 class="text-success mb-0 fw-bold">S/ <?php echo number_format($est['deuda']['saldo'], 2); ?></h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } else { ?>
                        <!-- MÉTRICAS ADMINISTRADOR EN EL BANNER -->
                        <div class="row g-3 me-xl-2">
                            <div class="col-12 col-sm-6 col-lg-3">
                                <div class="d-flex align-items-center gap-3 quick-action-btn h-100" style="cursor: pointer;" onclick="abrirModalCajaChica()">
                                    <span class="bg-label-primary p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                        <i class="ti ti-wallet ti-lg"></i>
                                    </span>
                                    <div class="content-right">
                                        <h6 class="text-primary mb-1 fw-bold">CAJA CHICA</h6>
                                        <h5 class="text-primary mb-0 fw-bold" id="txtCajaChica">
                                            S/ <?php echo number_format($data['ingresos_hoy'] ?? 0, 2); ?>
                                        </h5>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-lg-3">
                                <div class="d-flex align-items-center gap-3 quick-action-btn h-100" style="cursor: pointer;" onclick="verHistorialAtenciones()">
                                    <span class="bg-label-info p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                        <i class="ti ti-checkup-list ti-lg"></i>
                                    </span>
                                    <div class="content-right">
                                        <h6 class="text-info mb-1 fw-bold">ATENCIONES</h6>
                                        <h5 class="text-info mb-0 fw-bold"><?php echo $data['atenciones'] . " Total"; ?></h5>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-lg-3">
                                <div class="d-flex align-items-center gap-3 quick-action-btn h-100">
                                    <span class="bg-label-warning p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                        <i class="ti ti-discount-check ti-lg"></i>
                                    </span>
                                    <div class="content-right">
                                        <h6 class="text-warning mb-1 fw-bold">PRODUCTOS</h6>
                                        <h5 class="text-warning mb-0 fw-bold"><?php echo $data['pacientes']['total'] ?? 0; ?> Total</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-lg-3">
                                <div class="d-flex align-items-center gap-3 quick-action-btn h-100">
                                    <span class="bg-label-success p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                        <i class="ti ti-ticket ti-lg"></i>
                                    </span>
                                    <div class="content-right">
                                        <h6 class="text-success mb-1 fw-bold">VENTAS</h6>
                                        <h5 class="text-success mb-0 fw-bold">S/ <?php
                                        $total = $data['monto']['suma_total_ventas'] ?? 0;
                                        echo number_format($total, 2);
                                        ?></h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>

                <!-- COLUMNA DERECHA -->
                <div class="col-12 col-md-4 ps-md-4 d-flex flex-column justify-content-between mt-4 mt-md-0">
                    <div>
                        <h5 class="mb-1 text-heading fw-bold text-secondary" style="font-size: 1.1rem;">
                            <i class="ti ti-chart-bar me-1 text-primary"></i> Reporte Semanal
                        </h5>
                        <small class="text-muted">Resumen de atenciones semanales</small>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div class="mb-2">
                            <h2 class="mb-1 text-heading fw-bold" id="atencionesTotal" style="color: #4b4b4b;">0</h2>
                            <span class="badge bg-label-success px-2 py-1 fw-semibold fs-tiny">
                                <i class="ti ti-trending-up me-1"></i>+15.2%
                            </span>
                        </div>
                        <div id="weeklyReportChart" class="mt-auto" style="min-height: 100px;"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Advanced BI Charts Section -->
        <?php if ($_SESSION['rol'] != 'Paciente') { ?>
            <div class="row g-4 mb-4">
                <!-- CHART 1: Flujo de Caja Mensual (Ingresos vs Egresos) -->
                <div class="col-12 col-lg-8">
                    <div class="card h-100 border-0 shadow-sm welcome-card">
                        <div class="card-header d-flex justify-content-between align-items-center py-3 bg-light border-bottom border-light">
                            <h5 class="card-title mb-0 fw-bold text-primary">
                                <i class="ti ti-chart-bar me-1"></i> FLUJO DE CAJA MENSUAL
                            </h5>
                            <small class="text-muted">Ingresos vs Egresos del Año Actual</small>
                        </div>
                        <div class="card-body py-4">
                            <div id="flujoCajaChart" style="min-height: 280px;"></div>
                        </div>
                    </div>
                </div>
                
                <!-- CHART 2: Servicios Más Demandados (Donut) -->
                <div class="col-12 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm welcome-card">
                        <div class="card-header d-flex justify-content-between align-items-center py-3 bg-light border-bottom border-light">
                            <h5 class="card-title mb-0 fw-bold text-primary">
                                <i class="ti ti-chart-pie me-1"></i> SERVICIOS MÁS DEMANDADOS
                            </h5>
                            <small class="text-muted">Tratamientos Aplicados</small>
                        </div>
                        <div class="card-body d-flex flex-column justify-content-center align-items-center py-4">
                            <div id="serviciosDemandadosChart" style="min-height: 250px; width: 100%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>

        <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
        <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
        <script src='https://cdn.jsdelivr.net/npm/@fullcalendar/interaction@5.11.3/main.min.js'></script>
        <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales-all.min.js'></script>

        <style>
            .fc-day-today {
                background-color: rgba(115, 103, 240, 0.1) !important;
                border: 2px solid #004b93 !important;
            }

            .fc-day-past {
                background-color: rgba(142, 142, 142, 0.05) !important;
            }

            .fc-event {
                border-width: 2px !important;
                border-radius: 4px !important;
                padding: 2px 4px !important;
                font-weight: 500 !important;
            }
            .fc-event-time {
                font-weight: bold !important;
                margin-right: 3px !important;
            }
        </style>

        <div class="row">
            <div class="col-12 mt-2">
                <div class="card p-4 welcome-card border-0">
                    <h5 class="card-title text-primary fw-bold mb-4"><i class="ti ti-calendar-event me-2"></i>
                        CALENDARIO DE CITAS MÉDICAS</h5>
                    <div id="calendar"></div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // 1. Cargar Gráfico de Flujo de Caja
                const flujoCajaEl = document.querySelector('#flujoCajaChart');
                if (flujoCajaEl) {
                    fetch(base_url + 'Dashboard/getFlujoCaja')
                        .then(res => res.json())
                        .then(data => {
                            const options = {
                                series: [{
                                    name: 'Ingresos',
                                    type: 'column',
                                    data: data.ingresos || []
                                }, {
                                    name: 'Egresos / Gastos',
                                    type: 'line',
                                    data: data.egresos || []
                                }],
                                chart: {
                                    height: 280,
                                    type: 'line',
                                    toolbar: { show: false }
                                },
                                stroke: {
                                    width: [0, 4],
                                    curve: 'smooth'
                                },
                                colors: ['#004b93', '#ea5455'],
                                plotOptions: {
                                    bar: {
                                        columnWidth: '40%',
                                        borderRadius: 6
                                    }
                                },
                                fill: {
                                    opacity: [0.85, 1],
                                },
                                labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                                markers: {
                                    size: 5
                                },
                                xaxis: {
                                    type: 'category'
                                },
                                yaxis: {
                                    labels: {
                                        formatter: function (value) {
                                            return 'S/ ' + value.toFixed(0);
                                        }
                                    }
                                },
                                tooltip: {
                                    shared: true,
                                    intersect: false,
                                    y: {
                                        formatter: function (y) {
                                            if (typeof y !== 'undefined') {
                                                return 'S/ ' + y.toFixed(2);
                                            }
                                            return y;
                                        }
                                    }
                                },
                                legend: {
                                    position: 'top',
                                    horizontalAlign: 'right'
                                }
                            };

                            const chart = new ApexCharts(flujoCajaEl, options);
                            chart.render();
                        })
                        .catch(err => console.error('Error al cargar flujo de caja:', err));
                }

                // 2. Cargar Gráfico de Servicios Demandados
                const serviciosEl = document.querySelector('#serviciosDemandadosChart');
                if (serviciosEl) {
                    fetch(base_url + 'Dashboard/getServiciosDemandados')
                        .then(res => res.json())
                        .then(data => {
                            if (!data.series || data.series.length === 0) {
                                serviciosEl.innerHTML = `
                                    <div class="text-center py-5 text-muted d-flex flex-column align-items-center justify-content-center" style="min-height: 250px;">
                                        <i class="ti ti-chart-pie fs-1 mb-2 text-secondary opacity-50"></i>
                                        <p class="mb-0 fw-semibold text-secondary">Sin datos de tratamientos</p>
                                        <small class="text-muted">No hay servicios o tratamientos registrados aún.</small>
                                    </div>`;
                                return;
                            }
                            const options = {
                                series: data.series || [],
                                chart: {
                                    height: 250,
                                    type: 'donut',
                                },
                                labels: data.labels || [],
                                colors: ['#004b93', '#28c76f', '#ff9f43', '#00cfe8', '#ea5455', '#7367f0', '#ffc085', '#a8aaae'],
                                stroke: {
                                    show: false
                                },
                                legend: {
                                    position: 'bottom',
                                    horizontalAlign: 'center'
                                },
                                plotOptions: {
                                    pie: {
                                        donut: {
                                            size: '70%',
                                            labels: {
                                                show: true,
                                                total: {
                                                    show: true,
                                                    label: 'Total',
                                                    formatter: function (w) {
                                                        return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            };

                            const chart = new ApexCharts(serviciosEl, options);
                            chart.render();
                        })
                        .catch(err => console.error('Error al cargar servicios demandados:', err));
                }

                var calendarEl = document.getElementById('calendar');
                window.calendar = new FullCalendar.Calendar(calendarEl, {
                    locale: 'es',
                    eventTimeFormat: {
                        hour: '2-digit',
                        minute: '2-digit',
                        hour12: false
                    },
                    displayEventTime: true,
                    initialView: 'dayGridMonth',
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,timeGridDay'
                    },
                    dateClick: function (info) {
                        const today = new Date();
                        today.setHours(0, 0, 0, 0);
                        const clickedDate = new Date(info.dateStr + 'T00:00:00');

                        if (clickedDate < today) {
                            Swal.fire({
                                title: 'Fecha Bloqueada',
                                text: 'No se pueden agendar citas en fechas pasadas.',
                                icon: 'warning'
                            });
                            return;
                        }

                        if ('<?php echo $_SESSION['rol']; ?>' === 'Paciente') {
                            if (typeof frmCita === 'function') {
                                frmCita();
                                setTimeout(() => {
                                    document.getElementById("fecha").value = info.dateStr;
                                    if (typeof filtrarHoras === 'function') {
                                        filtrarHoras();
                                    }
                                }, 500);
                            }
                        } else {
                            localStorage.setItem('selectedDate', info.dateStr);
                            window.location.href = '<?php echo BASE_URL; ?>Citas';
                        }
                    },
                    events: '<?php echo BASE_URL; ?>Dashboard/listarCitas',
                    eventClick: function (info) {
                        const props = info.event.extendedProps;
                        const id_cita = info.event.id;

                        if (props.es_ajena) {
                            return; // No mostrar detalles de citas ajenas
                        }

                        if ('<?php echo $_SESSION['rol']; ?>' === 'Paciente') {
                            Swal.fire({
                                title: 'Detalles de la Cita',
                                html: `
                                <div class="text-start" style="font-size: 1rem;">
                                    <p class="mb-2"><strong>Paciente:</strong> ${props.paciente}</p>
                                    <p class="mb-2"><strong>Atendido por:</strong> ${props.odontologo}</p>
                                    <p class="mb-2"><strong>Fecha y Hora:</strong> ${props.fecha} - ${props.hora}</p>
                                    <p class="mb-2"><strong>Edad del Paciente:</strong> ${props.edad}</p>
                                    <p class="mb-2"><strong>Registrado por:</strong> ${props.creado_por || 'No registrado'}</p>
                                    <p class="mb-3"><strong>Motivo:</strong> ${props.motivo || 'No registrado'}</p>
                                </div>
                            `,
                                icon: 'info',
                                showCloseButton: true,
                                showConfirmButton: false
                            });
                            return;
                        }

                        Swal.fire({
                            title: 'Detalles de la Cita',
                            html: `
                            <div class="text-start" style="font-size: 1rem;">
                                <p class="mb-2"><strong>Paciente:</strong> ${props.paciente}</p>
                                <p class="mb-2"><strong>Atendido por:</strong> ${props.odontologo}</p>
                                <p class="mb-2"><strong>Fecha y Hora:</strong> ${props.fecha} - ${props.hora}</p>
                                <p class="mb-2"><strong>Edad del Paciente:</strong> ${props.edad}</p>
                                <p class="mb-2"><strong>Registrado por:</strong> ${props.creado_por || 'No registrado'}</p>
                                <p class="mb-3"><strong>Motivo:</strong> ${props.motivo || 'No registrado'}</p>
                                <hr>
                                <div class="form-group mb-2">
                                    <label class="form-label fw-bold mb-1" for="swal_atencion">Estado de Atención:</label>
                                    <select id="swal_atencion" class="form-select">
                                        <option value="Pendiente" ${props.atencion === 'Pendiente' ? 'selected' : ''}>Pendiente</option>
                                        <option value="Atendido" ${props.atencion === 'Atendido' ? 'selected' : ''}>Atendido</option>
                                        <option value="No Atendido" ${props.atencion === 'No Atendido' ? 'selected' : ''}>No Atendido</option>
                                    </select>
                                </div>
                            </div>
                        `,
                            icon: 'info',
                            showCancelButton: true,
                            confirmButtonText: 'Guardar Atención',
                            cancelButtonText: 'Cerrar',
                            preConfirm: () => {
                                const selectedAtencion = document.getElementById('swal_atencion').value;
                                return { atencion: selectedAtencion };
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                const newAtencion = result.value.atencion;

                                const url = '<?php echo BASE_URL; ?>Citas/guardarAtencion';
                                const formData = new FormData();
                                formData.append('id', id_cita);
                                formData.append('atencion', newAtencion);

                                fetch(url, {
                                    method: 'POST',
                                    body: formData
                                })
                                    .then(response => response.json())
                                    .then(data => {
                                        if (data === "ok") {
                                            Swal.fire('Éxito!', 'Atención guardada correctamente.', 'success');
                                            if (window.calendar) {
                                                window.calendar.refetchEvents();
                                            }
                                        } else {
                                            Swal.fire('Error', 'No se pudo guardar la atención.', 'error');
                                        }
                                    })
                                    .catch(error => {
                                        Swal.fire('Error', 'Problema al procesar la petición.', 'error');
                                    });
                            }
                        });
                    }
                });
                calendar.render();

                // Auto-abrir modal de Caja Chica si se guardó un movimiento recientemente
                if (localStorage.getItem('abrirCajaChica') === 'true') {
                    const fechaGuardada = localStorage.getItem('fechaCajaChica');
                    localStorage.removeItem('abrirCajaChica');
                    localStorage.removeItem('fechaCajaChica');
                    if (typeof abrirModalCajaChica === 'function') {
                        setTimeout(() => {
                            if (fechaGuardada) {
                                const inputFecha = document.getElementById('caja_fecha');
                                if (inputFecha) inputFecha.value = fechaGuardada;
                            }
                            abrirModalCajaChica();
                        }, 400);
                    }
                }
            });
        </script>

        <div class="my-5"></div>
        <?php if ($_SESSION['rol'] != 'Paciente') { ?>
            <div class="card mb-4 shadow-sm border-0 welcome-card">
                <div class="card-header d-flex justify-content-between align-items-center py-3 bg-light border-bottom border-light">
                    <h5 class="card-title mb-0 fw-bold text-primary"><i class="ti ti-activity me-2"></i> ACCESOS Y ACTIVIDAD DEL STAFF</h5>
                </div>
                <div class="table-responsive mb-3 p-3">
                    <table class="table datatables-academy-course table-hover border-top">
                        <thead>
                            <tr>
                                <th></th>
                                <th></th>
                                <th class="w-30">Usuario / Rol</th>
                                <th class="w-20">Fecha Registro</th>
                                <th class="w-15">Total Accesos</th>
                                <th class="w-20">Nivel de Actividad</th>
                                <th class="w-15">Estado</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<!-- Modal Historial de Pagos -->
<div class="modal fade" id="modalHistorialPagos" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white"><i class="ti ti-cash me-2"></i> Mi Historial de Pagos</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Fecha</th>
                                <th>Monto</th>
                                <th>Método de Pago</th>
                                <th>Concepto / Cita</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody id="tblHistorialPagos">
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script>
    function verHistorialPagos() {
        fetch(base_url + 'Dashboard/historialPagos')
            .then(res => res.json())
            .then(data => {
                let html = '';
                if (data.length > 0) {
                    data.forEach(pago => {
                        let badge = pago.estado === 'Completado' ? 'bg-success' : (pago.estado === 'Anulado' ? 'bg-danger' : 'bg-warning');
                        html += `<tr>
                    <td>${pago.fecha_pago || 'No registrada'}</td>
                    <td class="fw-bold text-success">S/ ${parseFloat(pago.monto).toFixed(2)}</td>
                    <td>${pago.metodo_pago || 'Efectivo'}</td>
                    <td>${pago.motivo || 'Atención General'}</td>
                    <td><span class="badge ${badge}">${pago.estado}</span></td>
                </tr>`;
                    });
                } else {
                    html = `<tr><td colspan="5" class="text-center py-4">No tienes pagos registrados en el historial.</td></tr>`;
                }
                document.getElementById('tblHistorialPagos').innerHTML = html;
                var myModal = new bootstrap.Modal(document.getElementById('modalHistorialPagos'));
                myModal.show();
            })
            .catch(error => {
                console.error('Error cargando historial:', error);
                Swal.fire('Error', 'No se pudo cargar el historial de pagos', 'error');
            });
    }
</script>

<!-- Modal Historial de Tratamientos -->
<div class="modal fade" id="modalHistorialTratamientos" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title text-white"><i class="ti ti-stethoscope me-2"></i> Mi Historial de Tratamientos</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Diente</th>
                                <th>Posición</th>
                                <th>Estado</th>
                                <th>Servicio</th>
                            </tr>
                        </thead>
                        <tbody id="tblHistorialTratamientos">
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Historial de Atenciones (Admin) -->
<div class="modal fade" id="modalHistorialAtenciones" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title text-white"><i class="ti ti-checkup-list me-2"></i> Historial de Atenciones Médicas</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Fecha y Hora</th>
                                <th>Paciente</th>
                                <th>Odontólogo</th>
                                <th>Motivo / Servicio</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody id="tblHistorialAtenciones">
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Mis Datos -->
<div class="modal fade" id="modalMisDatos" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title text-white"><i class="ti ti-user me-2"></i> Actualizar Mi Perfil</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="frmMisDatos" onsubmit="actualizarMisDatos(event)">
                <div class="modal-body p-4">
                    <div class="text-center mb-4">
                        <img id="previewFoto" src="<?php echo BASE_URL; ?>Assets/img/pacientes/default.png"
                            alt="Foto de Perfil" class="img-fluid shadow"
                            style="width: 120px; height: 155px; object-fit: cover; border: 4px solid #004b93; border-radius: 50% !important;">
                    </div>
                    <div class="mb-3">
                        <label for="fotoPaciente" class="form-label fw-bold">Fotografía</label>
                        <input class="form-control" type="file" id="fotoPaciente" name="foto" accept="image/*"
                            onchange="previewImage(event, 'previewFoto')">
                    </div>
                    <div class="mb-3">
                        <label for="telefonoPaciente" class="form-label fw-bold">Teléfono</label>
                        <input type="text" id="telefonoPaciente" name="telefono" class="form-control"
                            placeholder="Ingrese su teléfono">
                    </div>
                    <div class="mb-3">
                        <label for="direccionPaciente" class="form-label fw-bold">Dirección</label>
                        <input type="text" id="direccionPaciente" name="direccion" class="form-control"
                            placeholder="Ingrese su dirección">
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function previewImage(event, targetId) {
        var reader = new FileReader();
        reader.onload = function () {
            var output = document.getElementById(targetId);
            output.src = reader.result;
        }
        reader.readAsDataURL(event.target.files[0]);
    }

    function verHistorialTratamientos() {
        fetch(base_url + 'Dashboard/historialTratamientos')
            .then(res => res.json())
            .then(data => {
                let html = '';
                if (data && data.length > 0) {
                    data.forEach(t => {
                        html += `<tr>
                    <td class="fw-bold">${t.diente}</td>
                    <td>${t.posicion}</td>
                    <td><span class="badge bg-primary">${t.estado}</span></td>
                    <td>${t.servicio}</td>
                </tr>`;
                    });
                } else {
                    html = `<tr><td colspan="4" class="text-center py-4">No tienes tratamientos registrados en tu odontograma.</td></tr>`;
                }
                document.getElementById('tblHistorialTratamientos').innerHTML = html;
                var myModal = new bootstrap.Modal(document.getElementById('modalHistorialTratamientos'));
                myModal.show();
            })
            .catch(error => {
                console.error('Error cargando tratamientos:', error);
                Swal.fire('Error', 'No se pudo cargar el historial de tratamientos', 'error');
            });
    }

    function verMisDatos() {
        fetch(base_url + 'Dashboard/getMisDatos')
            .then(res => res.json())
            .then(data => {
                if (data.status) {
                    document.getElementById('telefonoPaciente').value = data.paciente.telefono || '';
                    document.getElementById('direccionPaciente').value = data.paciente.direccion || '';
                    let fotopath = data.paciente.foto ? data.paciente.foto : 'default.png';
                    document.getElementById('previewFoto').src = base_url + 'Assets/img/pacientes/' + fotopath;

                    var myModal = new bootstrap.Modal(document.getElementById('modalMisDatos'));
                    myModal.show();
                } else {
                    Swal.fire('Error', data.msg, 'error');
                }
            })
            .catch(error => {
                console.error('Error cargando datos:', error);
            });
    }

    function actualizarMisDatos(e) {
        e.preventDefault();
        const frm = document.getElementById('frmMisDatos');
        const formData = new FormData(frm);

        fetch(base_url + 'Dashboard/actualizarMisDatos', {
            method: 'POST',
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                if (data.status) {
                    Swal.fire('Actualizado', data.msg, 'success');
                    var myModalEl = document.getElementById('modalMisDatos');
                    var modal = bootstrap.Modal.getInstance(myModalEl);
                    modal.hide();
                } else {
                    Swal.fire('Error', data.msg, 'error');
                }
            })
            .catch(error => {
                console.error('Error actualizando datos:', error);
                Swal.fire('Error', 'Hubo un problema al procesar la solicitud', 'error');
            });
    }

    function verHistorialAtenciones() {
        fetch(base_url + 'Dashboard/historialAtenciones')
            .then(res => res.json())
            .then(data => {
                let html = '';
                if (data && data.length > 0) {
                    data.forEach(at => {
                        html += `<tr>
                    <td>${at.fecha} <br> <small class="text-muted">${at.hora}</small></td>
                    <td class="fw-bold text-primary">${at.paciente_nombres} ${at.paciente_apellidos}</td>
                    <td>${at.odontologo_nombres} ${at.odontologo_apellidos}</td>
                    <td>${at.motivo || 'No registrado'}</td>
                    <td><span class="badge bg-success">Atendido</span></td>
                </tr>`;
                    });
                } else {
                    html = `<tr><td colspan="5" class="text-center py-4">No hay atenciones registradas.</td></tr>`;
                }
                document.getElementById('tblHistorialAtenciones').innerHTML = html;
                var myModal = new bootstrap.Modal(document.getElementById('modalHistorialAtenciones'));
                myModal.show();
            })
            .catch(error => {
                console.error('Error cargando atenciones:', error);
                Swal.fire('Error', 'No se pudo cargar el historial de atenciones', 'error');
            });
    }
</script>

<?php if ($_SESSION['rol'] == 'Paciente') { ?>
    <div class="modal fade" id="nueva_cita" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title text-white" id="title"><i class="ti ti-calendar me-2"></i> Agendar Cita</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="frmCita">
                    <div class="modal-body p-4">
                        <input type="hidden" id="id" name="id">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold" for="id_paciente">Paciente</label>
                                <input type="text" class="form-control"
                                    value="<?php echo $data['paciente_logeado']['nombres'] . ' ' . $data['paciente_logeado']['apellidos']; ?>"
                                    readonly>
                                <input type="hidden" id="id_paciente" name="id_paciente"
                                    value="<?php echo $data['paciente_logeado']['id']; ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold" for="id_odontologo">Odontólogo</label>
                                <select id="id_odontologo" name="id_odontologo" class="form-select select2"
                                    onchange="filtrarHoras()" required>
                                    <option value="">Seleccione...</option>
                                    <?php foreach ($data['odontologos'] as $odon) { ?>
                                        <option value="<?php echo $odon['id']; ?>">
                                            <?php echo $odon['nombres'] . ' ' . $odon['apellidos'] . ' (' . $odon['rol_nombre'] . ')'; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold" for="fecha">Fecha</label>
                                <input type="date" id="fecha" name="fecha" class="form-control" onchange="filtrarHoras()"
                                    required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold" for="hora">Hora</label>
                                <select id="hora" name="hora" class="form-select" required>
                                    <option value="">Seleccione...</option>
                                    <?php
                                    $start = strtotime('08:00');
                                    $end = strtotime('17:00');
                                    for ($i = $start; $i <= $end; $i += 1800) {
                                        $timeStr = date('H:i', $i);
                                        echo "<option value='{$timeStr}'>{$timeStr}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold" for="estado">Estado</label>
                                <input type="text" class="form-control" value="Pendiente" disabled>
                                <input type="hidden" id="estado" name="estado" value="Pendiente">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold" for="motivo">Motivo</label>
                                <textarea id="motivo" name="motivo" class="form-control" rows="2"
                                    placeholder="Escriba el motivo de su cita..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top">
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" onclick="registrarCita(event);"
                            id="btnAccion">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="<?php echo BASE_URL; ?>Assets/js/citas.js?v=<?php echo time(); ?>"></script>
    <script>
        $(document).ready(function () {
            if ($.fn.select2) {
                $('.select2').select2({
                    dropdownParent: $('#nueva_cita'),
                    width: '100%'
                });
            }
        });
    </script>
<?php } ?>

<?php if ($_SESSION['rol'] != 'Paciente') { ?>
<!-- Modal Caja Chica -->
<div class="modal fade" id="modalCajaChica" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white" id="titleCajaChica"><i class="ti ti-wallet me-2"></i> CONTROL DE FLUJO Y CAJA CHICA</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <!-- Columna de Registro de Movimiento -->
                    <div class="col-md-5 border-end">
                        <h6 class="text-primary fw-bold mb-3"><i class="ti ti-plus-minus me-1"></i> Registrar Movimiento</h6>
                        <form id="frmCajaChica" onsubmit="guardarIngresoCaja(event)">
                            <div class="mb-3">
                                <label class="form-label fw-bold" for="caja_fecha">Fecha de Operación</label>
                                <input type="date" id="caja_fecha" name="fecha" class="form-control" value="<?php echo date('Y-m-d'); ?>" required onchange="cargarIngresosPorFecha()">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold" for="caja_tipo">Tipo de Movimiento</label>
                                <select id="caja_tipo" name="tipo" class="form-select" required>
                                    <option value="Gasto">🔴 Egreso (Salida / Gasto)</option>
                                    <option value="Ingreso">🟢 Ingreso (Entrada / Capital)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold" for="caja_monto">Monto de Transacción</label>
                                <div class="input-group">
                                    <span class="input-group-text fw-bold">S/</span>
                                    <input type="number" id="caja_monto" name="monto" class="form-control" step="0.01" min="0.01" placeholder="0.00" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold" for="caja_descripcion">Concepto o Descripción</label>
                                <textarea id="caja_descripcion" name="descripcion" class="form-control" rows="3" placeholder="Ej. Adquisición de insumos dentales, pago de servicios públicos, caja inicial..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100" id="btnGuardarCaja"><i class="ti ti-device-floppy me-1"></i> Guardar Movimiento</button>
                        </form>
                    </div>
                    <!-- Columna de Listado de Movimientos por Fecha -->
                    <div class="col-md-7">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="text-primary fw-bold mb-0"><i class="ti ti-list"></i> Movimientos del Día</h6>
                            <span class="badge bg-label-success fs-6 fw-bold" id="lblTotalDia">S/ 0.00</span>
                        </div>
                        <div class="table-responsive border rounded custom-scrollbar" style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-hover table-sm mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="p-2">Hora</th>
                                        <th class="p-2">Concepto</th>
                                        <th class="text-end p-2">Monto</th>
                                    </tr>
                                </thead>
                                <tbody id="tblCajaChicaCuerpo">
                                    <!-- Cargado por AJAX -->
                                </tbody>
                            </table>
                        </div>
                        <button class="btn btn-outline-danger mt-3 w-100" onclick="imprimirReporteCaja()">
                            <i class="ti ti-file-text me-1"></i> Imprimir Reporte PDF
                        </button>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script>
function abrirModalCajaChica() {
    var myModal = new bootstrap.Modal(document.getElementById('modalCajaChica'));
    myModal.show();
    cargarIngresosPorFecha();
}

function imprimirReporteCaja() {
    const fecha = document.getElementById('caja_fecha').value;
    if(!fecha) {
        Swal.fire('Error', 'Debe seleccionar una fecha válida', 'error');
        return;
    }
    window.open(base_url + 'Dashboard/generarPDFCajaChica?fecha=' + fecha, '_blank');
}

function cargarIngresosPorFecha() {
    const fecha = document.getElementById('caja_fecha').value;
    if(!fecha) return;

    fetch(base_url + 'Dashboard/getIngresosCajaPorFecha?fecha=' + fecha)
    .then(res => res.json())
    .then(data => {
        let html = '';
        let balanceNeto = 0;
        
        if (data.status && data.data.length > 0) {
            data.data.forEach(ing => {
                let esGasto = ing.tipo === 'Gasto';
                let colorClass = esGasto ? 'text-danger' : 'text-success';
                let signo = esGasto ? '-' : '+';
                let montoFloat = parseFloat(ing.monto);
                
                if (esGasto) {
                    balanceNeto -= montoFloat;
                } else {
                    balanceNeto += montoFloat;
                }

                html += `<tr>
                    <td class="p-2"><small class="text-muted">${ing.hora}</small></td>
                    <td class="p-2">
                        <span class="badge bg-label-${esGasto ? 'danger' : 'success'} p-1 me-1">
                            <i class="ti ti-${esGasto ? 'minus' : 'plus'}"></i>
                        </span>
                        <span class="fw-bold text-dark">${ing.descripcion}</span>
                    </td>
                    <td class="text-end fw-bold ${colorClass} p-2">${signo} S/ ${montoFloat.toFixed(2)}</td>
                </tr>`;
            });
            
            const totalDiaEl = document.getElementById('lblTotalDia');
            totalDiaEl.innerText = 'S/ ' + balanceNeto.toFixed(2);
            if (balanceNeto < 0) {
                totalDiaEl.className = 'badge bg-label-danger fs-6 fw-bold';
            } else {
                totalDiaEl.className = 'badge bg-label-success fs-6 fw-bold';
            }
            
            const hoy = new Date().toISOString().split('T')[0];
            if (fecha === hoy) {
                const txtCaja = document.getElementById('txtCajaChica');
                if (txtCaja) {
                    txtCaja.innerText = 'S/ ' + balanceNeto.toFixed(2);
                }
            }
        } else {
            html = `<tr><td colspan="3" class="text-center py-4 text-muted"><i class="ti ti-info-circle me-1"></i> No hay movimientos registrados para esta fecha.</td></tr>`;
            document.getElementById('lblTotalDia').innerText = 'S/ 0.00';
            
            const hoy = new Date().toISOString().split('T')[0];
            if (fecha === hoy) {
                const txtCaja = document.getElementById('txtCajaChica');
                if (txtCaja) {
                    txtCaja.innerText = 'S/ 0.00';
                }
            }
        }
        document.getElementById('tblCajaChicaCuerpo').innerHTML = html;
    })
    .catch(error => {
        console.error('Error cargando ingresos:', error);
    });
}

function guardarIngresoCaja(e) {
    e.preventDefault();
    const frm = document.getElementById('frmCajaChica');
    const formData = new FormData(frm);

    fetch(base_url + 'Dashboard/registrarIngresoCaja', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if(data.status) {
            Swal.fire({
                title: '¡Éxito!',
                text: data.msg,
                icon: 'success',
                timer: 1500,
                showConfirmButton: false
            }).then(() => {
                // Almacenar flag para auto-abrir modal y refrescar toda la página (para actualizar gráficos BI)
                const fechaSeleccionada = document.getElementById('caja_fecha').value;
                localStorage.setItem('abrirCajaChica', 'true');
                localStorage.setItem('fechaCajaChica', fechaSeleccionada);
                window.location.reload();
            });
        } else {
            Swal.fire('Error', data.msg, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire('Error', 'No se pudo registrar el movimiento', 'error');
    });
}
</script>
<?php } ?>

<?php include "Views/Templates/footer.php"; ?>