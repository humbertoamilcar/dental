<?php include "Views/Templates/header.php"; ?>

<style>
/* --- ESTILOS PREMIUM TEMA "AZUL PRESIDENTE" PARA HORARIOS --- */

/* Cabecera del Módulo */
.page-header-horarios {
    background: linear-gradient(135deg, #004b93, #1a6bc4);
    padding: 24px 32px;
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(0, 75, 147, 0.15);
    margin-bottom: 28px;
    color: #ffffff;
}
.page-header-horarios h4 {
    color: #ffffff !important;
    font-weight: 700;
    margin: 0;
    font-size: 22px;
    letter-spacing: -0.5px;
}
.page-header-horarios p {
    color: rgba(255, 255, 255, 0.8) !important;
    font-size: 13.5px;
    margin-top: 4px;
}

/* KPI Cards de Horarios */
.kpi-horarios {
    border: none;
    border-radius: 14px;
    box-shadow: 0 4px 18px rgba(0, 75, 147, 0.04);
    background: #ffffff;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid rgba(0, 75, 147, 0.05);
}
.kpi-horarios:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0, 75, 147, 0.08);
    border-color: rgba(0, 75, 147, 0.12);
}
.kpi-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}
.kpi-icon.primary { background: rgba(0, 75, 147, 0.08); color: #004b93; }
.kpi-icon.success { background: rgba(5, 150, 105, 0.08); color: #059669; }
.kpi-icon.danger { background: rgba(220, 38, 38, 0.08); color: #dc2626; }
.kpi-icon.info { background: rgba(8, 145, 178, 0.08); color: #0891b2; }

.kpi-value {
    font-size: 24px;
    font-weight: 700;
    color: #1e293b;
    line-height: 1.1;
}
.kpi-label {
    font-size: 12.5px;
    color: #64748b;
    font-weight: 550;
    margin-top: 4px;
}

/* Tabla Premium de Horarios */
.card-tabla-horarios {
    border: none;
    border-radius: 16px;
    box-shadow: 0 8px 30px rgba(0, 75, 147, 0.05);
    background: #ffffff;
    border: 1px solid rgba(0, 75, 147, 0.05);
    overflow: hidden;
}
.card-tabla-horarios .card-header {
    background: #ffffff;
    border-bottom: 1px solid rgba(0, 75, 147, 0.06);
    padding: 20px 24px;
}
#tblHorarios {
    width: 100% !important;
    border-collapse: collapse;
}
#tblHorarios thead th {
    background: linear-gradient(135deg, #004b93, #1a6bc4) !important;
    color: #ffffff !important;
    font-weight: 600;
    font-size: 12px;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    border: none !important;
    padding: 15px 16px;
    text-align: center;
}
#tblHorarios tbody tr {
    border-bottom: 1px solid rgba(0, 75, 147, 0.05);
    transition: all 0.2s ease;
}
#tblHorarios tbody tr:hover {
    background-color: rgba(0, 75, 147, 0.03) !important;
}
#tblHorarios tbody td {
    padding: 14px 16px;
    vertical-align: middle;
    color: #334155;
    font-size: 13.5px;
}

/* Slots de Horario Premium Interactivos */
.btn-slot {
    font-size: 12px;
    font-weight: 600;
    border-radius: 8px;
    padding: 8px 12px;
    margin-bottom: 4px;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
    text-align: center;
}
.btn-slot.btn-outline-primary, .btn-slot.btn-outline-info {
    border: 1.5px solid rgba(0, 75, 147, 0.15) !important;
    background: #f8fafc !important;
    color: #475569 !important;
}
.btn-slot.btn-outline-primary:hover {
    border-color: #004b93 !important;
    color: #004b93 !important;
    background: rgba(0, 75, 147, 0.05) !important;
    transform: translateY(-1px);
}
.btn-slot.btn-outline-info:hover {
    border-color: #0284c7 !important;
    color: #0284c7 !important;
    background: rgba(2, 132, 199, 0.05) !important;
    transform: translateY(-1px);
}
.btn-slot.btn-primary, .btn-slot.selected.btn-primary {
    background: linear-gradient(135deg, #004b93, #1a6bc4) !important;
    color: #ffffff !important;
    border: 1.5px solid transparent !important;
    box-shadow: 0 4px 12px rgba(0, 75, 147, 0.22) !important;
    transform: scale(1.02);
}
.btn-slot.btn-info, .btn-slot.selected.btn-info {
    background: linear-gradient(135deg, #0284c7, #38bdf8) !important;
    color: #ffffff !important;
    border: 1.5px solid transparent !important;
    box-shadow: 0 4px 12px rgba(2, 132, 199, 0.22) !important;
    transform: scale(1.02);
}

/* Modales Premium */
.modal-header-azul {
    background: linear-gradient(135deg, #004b93, #1a6bc4);
    color: #ffffff;
    border-bottom: none;
    padding: 20px 28px;
}
.modal-header-azul .modal-title {
    color: #ffffff !important;
    font-weight: 700;
    font-size: 17px;
    letter-spacing: -0.3px;
}
.modal-header-azul .btn-close {
    filter: invert(1) grayscale(1) brightness(2);
    opacity: 0.8;
}
.modal-header-azul .btn-close:hover {
    opacity: 1;
}

/* Inputs Premium */
.form-control:focus, .form-select:focus {
    border-color: #004b93 !important;
    box-shadow: 0 0 0 3px rgba(0, 75, 147, 0.15) !important;
}
.form-label {
    color: #475569;
    font-weight: 600;
    font-size: 12.5px;
    margin-bottom: 6px;
}

/* Estilo dot-status */
.badge-dot-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 12px;
}
.badge-dot-status.activo {
    background: rgba(5, 150, 105, 0.08);
    color: #059669;
    border: 1px solid rgba(5, 150, 105, 0.15);
}
.badge-dot-status.inactivo {
    background: rgba(220, 38, 38, 0.08);
    color: #dc2626;
    border: 1px solid rgba(220, 38, 38, 0.15);
}
.badge-dot-status .dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    display: inline-block;
}
.badge-dot-status.activo .dot { background: #059669; }
.badge-dot-status.inactivo .dot { background: #dc2626; }

/* Turnos Headers */
.turno-header {
    font-size: 13px;
    font-weight: 700;
    padding-bottom: 8px;
    margin-bottom: 12px;
    border-bottom: 1.5px solid rgba(0, 75, 147, 0.08);
}
.turno-header.morning { color: #004b93; }
.turno-header.afternoon { color: #0284c7; }

/* Botones Formulario */
.btn-primary-azul {
    background: linear-gradient(135deg, #004b93, #1a6bc4);
    border: none;
    color: #ffffff;
    font-weight: 600;
    border-radius: 8px;
    padding: 10px 20px;
    transition: all 0.25s ease;
    box-shadow: 0 4px 12px rgba(0, 75, 147, 0.15);
}
.btn-primary-azul:hover {
    background: linear-gradient(135deg, #003e7a, #155aa7);
    box-shadow: 0 6px 16px rgba(0, 75, 147, 0.25);
    color: #ffffff;
}
.btn-outline-azul {
    border: 1.5px solid #004b93;
    color: #004b93;
    font-weight: 600;
    border-radius: 8px;
    padding: 10px 24px;
    background: transparent;
    transition: all 0.2s ease;
}
.btn-outline-azul:hover {
    background: rgba(0, 75, 147, 0.06);
    color: #003a75;
}
</style>

<!-- BEGIN: Content -->
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        <!-- Breadcrumb Header Premium -->
        <div class="page-header-horarios">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <h4><i class="ti ti-calendar-time me-2" style="font-size: 24px;"></i>Gestión de Horarios</h4>
                    <p class="mb-0">Administra los turnos, días y franjas de disponibilidad del personal médico</p>
                </div>
                <button class="btn btn-light px-4 py-2 fw-semibold shadow-sm" style="border-radius: 10px; font-size: 13px;" onclick="frmHorario();">
                    <i class="ti ti-plus me-2"></i>Nuevo Horario
                </button>
            </div>
        </div>

        <!-- KPI Cards -->
        <?php
        $horarios = $data['horarios_totales'] ?? [];
        $total_slots = count($horarios);
        $activos = count(array_filter($horarios, function($h) { return isset($h['estado']) && $h['estado'] == 1; }));
        $inactivos = $total_slots - $activos;
        $medicos_unicos = count(array_unique(array_column($horarios, 'id_usuario')));
        ?>
        <div class="row g-4 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="card kpi-horarios">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="kpi-icon primary">
                                <i class="ti ti-calendar-time"></i>
                            </div>
                            <div>
                                <div class="kpi-value"><?php echo $total_slots; ?></div>
                                <div class="kpi-label">Franjas Totales</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card kpi-horarios">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="kpi-icon success">
                                <i class="ti ti-clock"></i>
                            </div>
                            <div>
                                <div class="kpi-value"><?php echo $activos; ?></div>
                                <div class="kpi-label">Horarios Activos</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card kpi-horarios">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="kpi-icon danger">
                                <i class="ti ti-clock-off"></i>
                            </div>
                            <div>
                                <div class="kpi-value"><?php echo $inactivos; ?></div>
                                <div class="kpi-label">Horarios Inactivos</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card kpi-horarios">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="kpi-icon info">
                                <i class="ti ti-stethoscope"></i>
                            </div>
                            <div>
                                <div class="kpi-value"><?php echo $medicos_unicos; ?></div>
                                <div class="kpi-label">Médicos Asignados</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla Premium de Horarios -->
        <div class="card card-tabla-horarios">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:40px;height:40px;border-radius:10px;background:linear-gradient(135deg,#004b93,#1a6bc4);display:flex;align-items:center;justify-content:center;">
                        <i class="ti ti-list text-white" style="font-size:18px;"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold" style="color:#174276; font-size:15px;">Listado de Horarios</h5>
                        <small class="text-muted" style="font-size:11.5px;">Turnos y franjas registradas para el personal médico</small>
                    </div>
                </div>
                <small class="text-muted d-none d-md-inline" style="font-size:11px;">
                    <i class="ti ti-clock me-1"></i>Actualizado:
                    <?php
                    $meses = array("Ene","Feb","Mar","Abr","May","Jun","Jul","Ago","Sep","Oct","Nov","Dic");
                    echo date('d') . " " . $meses[date('n')-1] . " " . date('Y') . " · " . date('H:i');
                    ?>
                </small>
            </div>
            <div class="card-datatable table-responsive pt-0">
                <table class="datatables-basic table" id="tblHorarios">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>MÉDICO / PERSONAL</th>
                            <th>DÍA DE LA SEMANA</th>
                            <th>HORARIO / JORNADA</th>
                            <th>ESTADO</th>
                            <th>ACCIONES</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>

        <!-- Modal de Registro/Edición de Horario -->
        <div id="nuevo_horario" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0" style="border-radius: 14px; box-shadow: 0 20px 60px rgba(0,75,147,0.15);">
                    
                    <!-- Header Premium -->
                    <div class="modal-header modal-header-azul">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:40px;height:40px;border-radius:10px;background:rgba(255,255,255,0.15);display:flex;align-items:center;justify-content:center;">
                                <i class="ti ti-calendar-plus text-white" style="font-size:20px;"></i>
                            </div>
                            <div>
                                <h5 class="modal-title mb-0" id="title">REGISTRAR NUEVO HORARIO</h5>
                                <small style="color:rgba(255,255,255,0.65); font-size:12px;">Configure la disponibilidad del médico</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body p-4">
                        <!-- Instrucciones sobre cómo poner el horario correctamente -->
                        <div class="alert alert-info d-flex align-items-start mb-4 border-0" style="background:rgba(0,75,147,0.05); border-radius:10px; padding:16px;" role="alert">
                            <span class="alert-icon text-primary me-3 mt-1">
                                <i class="ti ti-info-circle ti-md"></i>
                            </span>
                            <div>
                                <h6 class="alert-heading fw-bold mb-1" style="color:#004b93; font-size:13.5px;">Instrucciones de Programación</h6>
                                <ul class="mb-0 ps-3 text-secondary" style="font-size: 12px; line-height: 1.5;">
                                    <li><strong>Selección de Franjas:</strong> Haz clic sobre las horas que deseas asignar como disponibles.</li>
                                    <li><strong>Multiselección:</strong> Puedes seleccionar múltiples bloques en el mismo día para guardarlos en lote.</li>
                                    <li><strong>Conflictos:</strong> El sistema sobrescribirá y actualizará los horarios de este día para el médico seleccionado.</li>
                                </ul>
                            </div>
                        </div>

                        <form method="POST" id="frmHorario" onsubmit="registrarHorario(event);">
                            <input type="hidden" id="id" name="id">
                            
                            <div class="row g-3">
                                <div class="col-md-4 col-sm-12">
                                    <label class="form-label" for="id_usuario"><i class="ti ti-stethoscope me-1"></i>Personal / Médico</label>
                                    <?php 
                                    // Verificamos si es odontologo
                                    $es_odontologo = (isset($_SESSION['rol_nombre']) && $_SESSION['rol_nombre'] == 'ODONTOLOGO') || (isset($_SESSION['rol']) && strtolower($_SESSION['rol']) == 'odontologo');
                                    
                                    if ($es_odontologo) { 
                                        $id_actual = $_SESSION['id_usuario'];
                                        $nombre_actual = $_SESSION['nombre'];
                                    ?>
                                        <input type="hidden" id="id_usuario" name="id_usuario" value="<?php echo $id_actual; ?>">
                                        <input type="text" class="form-control bg-light fw-semibold" value="<?php echo $nombre_actual; ?>" disabled style="border-radius:8px;">
                                    <?php } else { ?>
                                        <select class="form-select" id="id_usuario" name="id_usuario" required onchange="cargarHorariosDisponibles()" style="border-radius:8px;">
                                            <option value="">Seleccione un médico...</option>
                                            <?php foreach ($data['usuarios'] as $row) { ?>
                                                <option value="<?php echo $row['id']; ?>"><?php echo $row['nombre']; ?></option>
                                            <?php } ?>
                                        </select>
                                    <?php } ?>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <label class="form-label" for="dia"><i class="ti ti-calendar me-1"></i>Día de la semana</label>
                                    <select class="form-select" id="dia" name="dia" required onchange="cargarHorariosDisponibles()" style="border-radius:8px;">
                                        <option value="">Seleccione un día...</option>
                                        <option value="Lunes">Lunes</option>
                                        <option value="Martes">Martes</option>
                                        <option value="Miércoles">Miércoles</option>
                                        <option value="Jueves">Jueves</option>
                                        <option value="Viernes">Viernes</option>
                                        <option value="Sábado">Sábado</option>
                                        <option value="Domingo">Domingo</option>
                                    </select>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <label class="form-label" for="intervalo"><i class="ti ti-hourglass-low me-1"></i>Duración del Turno</label>
                                    <select class="form-select" id="intervalo" name="intervalo" required style="border-radius:8px;">
                                        <option value="30" selected>30 minutos</option>
                                        <option value="15">15 minutos</option>
                                    </select>
                                </div>
                            </div>

                            <!-- MÉDICO PREVIEW CARD CLINICO PREMIUM -->
                            <div id="medico_preview_card" class="mt-3 p-3 border" style="display:none; background:rgba(0,75,147,0.02); border-color:rgba(0,75,147,0.08) !important; border-radius:12px; transition: all 0.3s ease;">
                                <div class="d-flex align-items-center gap-3">
                                    <div id="medico_preview_avatar"></div>
                                    <div class="d-flex flex-column flex-grow-1">
                                        <div class="d-flex align-items-center gap-2 flex-wrap">
                                            <h6 id="medico_preview_nombre" class="fw-bold mb-0" style="font-size:14px; color:#1e293b;">-</h6>
                                            <span id="medico_preview_rol" class="badge" style="font-size:9.5px; font-weight:600; padding:2px 8px; border-radius:6px; background:rgba(5, 150, 105, 0.08); color: #059669; border: 1px solid rgba(5, 150, 105, 0.12);">-</span>
                                        </div>
                                        <small id="medico_preview_dni" class="text-muted mt-1 d-block" style="font-size:11px;"><i class="ti ti-id me-1"></i>DNI: -</small>
                                        <div class="d-flex flex-wrap gap-x-4 gap-y-1 mt-2 text-secondary" style="font-size:11.5px; column-gap: 20px;">
                                            <span id="medico_preview_correo"><i class="ti ti-mail me-1 text-primary" style="opacity:0.75;"></i>-</span>
                                            <span id="medico_preview_celular"><i class="ti ti-phone me-1 text-success" style="opacity:0.75;"></i>-</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mt-4">
                                <div class="col-sm-12">
                                    <label class="form-label mb-3 d-block text-center fw-bold" style="font-size:13px; color:#1e293b; background: rgba(0,75,147,0.04); padding: 8px; border-radius: 8px;">
                                        <i class="ti ti-clock me-1"></i>Haz clic en las franjas horarias disponibles
                                    </label>
                                    
                                    <div class="row mt-2">
                                        <!-- Turno Mañana -->
                                        <div class="col-md-6 mb-4">
                                            <div class="turno-header morning text-center">
                                                <i class="ti ti-sun me-1"></i> Turno Mañana
                                            </div>
                                            <div id="morning_slots_container" class="d-flex flex-wrap gap-2 justify-content-center">
                                                <!-- Cargado dinámicamente por JS -->
                                            </div>
                                        </div>

                                        <!-- Turno Tarde -->
                                        <div class="col-md-6 mb-4">
                                            <div class="turno-header afternoon text-center">
                                                <i class="ti ti-sunset me-1"></i> Turno Tarde
                                            </div>
                                            <div id="afternoon_slots_container" class="d-flex flex-wrap gap-2 justify-content-center">
                                                <!-- Cargado dinámicamente por JS -->
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <input type="hidden" name="horarios_seleccionados" id="horarios_seleccionados">
                                </div>
                            </div>

                            <div class="modal-footer px-0 pb-0 mt-3 border-top pt-3 gap-2">
                                <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal" style="border-radius:8px;">Cancelar</button>
                                <button type="submit" class="btn-primary-azul px-4"><i class="ti ti-device-floppy me-1"></i> Guardar Horarios</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include "Views/Templates/footer.php"; ?>
<script src="<?php echo BASE_URL; ?>Assets/js/funciones_horarios.js"></script>
