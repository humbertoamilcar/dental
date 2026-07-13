<?php include "Views/Templates/header.php"; ?>

<style>
/* ===== TABLA PACIENTES ===== */
#tblPacientes thead th {
    background-color: #004b93 !important;
    color: #ffffff !important;
    font-weight: 600;
    font-size: 12px;
    letter-spacing: .5px;
    text-transform: uppercase;
    border: none !important;
    padding: 14px 12px;
}
#tblPacientes thead th::before,
#tblPacientes thead th::after {
    color: rgba(255,255,255,0.7) !important;
    opacity: 1 !important;
}
#tblPacientes tbody tr {
    border-bottom: 1px solid #f1f0ff;
    transition: background .15s;
}
#tblPacientes tbody tr:hover {
    background-color: rgba(0, 75, 147, 0.05) !important;
}
#tblPacientes tbody td {
    padding: 12px;
    vertical-align: middle;
    border-top: none;
}
/* Filas alternas suaves */
#tblPacientes tbody tr:nth-of-type(even) { background: rgba(0, 75, 147, 0.03); }
#tblPacientes tbody tr:nth-of-type(odd)  { background: #fff; }

/* Dropdown acciones */
#tblPacientes .dropdown-menu {
    min-width: 180px;
    border-radius: 8px;
    box-shadow: 0 4px 24px rgba(0, 75, 147, 0.15);
    border: 1px solid #ede8ff;
    padding: 6px 0;
}
#tblPacientes .dropdown-item {
    padding: 8px 16px;
    font-size: 14px;
    font-weight: 500;
    transition: background .15s;
}
#tblPacientes .dropdown-item:hover { background: rgba(0, 75, 147, 0.05); }
</style>

<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4 text-primary"><span class="text-muted fw-light">SISTEMA DENTAL /</span> Pacientes</h4>

    <!-- 4 Cajas Métricas con Colores Tenues -->
    <div class="row g-4 mb-4">
        <!-- TOTAL PACIENTES -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm" style="border-radius: 16px; background: linear-gradient(135deg, rgba(0, 75, 147, 0.06) 0%, rgba(70, 130, 180, 0.06) 100%); border-left: 5px solid #004b93 !important; transition: all 0.3s ease;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h6 class="mb-0 fw-bold text-dark text-uppercase tracking-wider" style="font-size: 11px; letter-spacing: 0.5px;">Total Pacientes</h6>
                        <span class="rounded-circle p-2 d-flex align-items-center justify-content-center" style="background: rgba(0, 75, 147, 0.12); width: 36px; height: 36px;">
                            <i class="ti ti-users ti-sm" style="color: #004b93;"></i>
                        </span>
                    </div>
                    <div class="d-flex align-items-baseline">
                        <h3 class="mb-0 fw-bold text-dark me-2" style="font-size: 24px;"><?php echo $data['stats']['total']; ?></h3>
                        <small class="text-muted">registrados</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- PACIENTES ACTIVOS -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm" style="border-radius: 16px; background: linear-gradient(135deg, rgba(40, 199, 111, 0.06) 0%, rgba(92, 225, 150, 0.06) 100%); border-left: 5px solid #28c76f !important; transition: all 0.3s ease;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h6 class="mb-0 fw-bold text-dark text-uppercase tracking-wider" style="font-size: 11px; letter-spacing: 0.5px;">Pacientes Activos</h6>
                        <span class="rounded-circle p-2 d-flex align-items-center justify-content-center" style="background: rgba(40, 199, 111, 0.12); width: 36px; height: 36px;">
                            <i class="ti ti-user-check ti-sm" style="color: #28c76f;"></i>
                        </span>
                    </div>
                    <div class="d-flex align-items-baseline">
                        <h3 class="mb-0 fw-bold text-dark me-2" style="font-size: 24px;"><?php echo $data['stats']['activos']; ?></h3>
                        <small class="text-muted">vigentes</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- PACIENTES INACTIVOS -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm" style="border-radius: 16px; background: linear-gradient(135deg, rgba(255, 159, 67, 0.06) 0%, rgba(255, 192, 133, 0.06) 100%); border-left: 5px solid #ff9f43 !important; transition: all 0.3s ease;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h6 class="mb-0 fw-bold text-dark text-uppercase tracking-wider" style="font-size: 11px; letter-spacing: 0.5px;">Pacientes Inactivos</h6>
                        <span class="rounded-circle p-2 d-flex align-items-center justify-content-center" style="background: rgba(255, 159, 67, 0.12); width: 36px; height: 36px;">
                            <i class="ti ti-user-x ti-sm" style="color: #ff9f43;"></i>
                        </span>
                    </div>
                    <div class="d-flex align-items-baseline">
                        <h3 class="mb-0 fw-bold text-dark me-2" style="font-size: 24px;"><?php echo $data['stats']['inactivos']; ?></h3>
                        <small class="text-muted">en pausa</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- SOLICITUDES PENDIENTES -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm" style="border-radius: 16px; background: linear-gradient(135deg, rgba(234, 84, 85, 0.06) 0%, rgba(248, 146, 147, 0.06) 100%); border-left: 5px solid #ea5455 !important; transition: all 0.3s ease;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h6 class="mb-0 fw-bold text-dark text-uppercase tracking-wider" style="font-size: 11px; letter-spacing: 0.5px;">Solicitudes Acceso</h6>
                        <span class="rounded-circle p-2 d-flex align-items-center justify-content-center" style="background: rgba(234, 84, 85, 0.12); width: 36px; height: 36px;">
                            <i class="ti ti-user-plus ti-sm" style="color: #ea5455;"></i>
                        </span>
                    </div>
                    <div class="d-flex align-items-baseline">
                        <h3 class="mb-0 fw-bold text-dark me-2" style="font-size: 24px;"><?php echo $data['stats']['solicitudes']; ?></h3>
                        <small class="text-muted">pendientes</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Basic Bootstrap Table -->
    <div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
        <div class="card-header d-flex justify-content-between align-items-center bg-light border-bottom border-light py-3">
            <h5 class="m-0 text-primary fw-bold"><i class="ti ti-users me-1"></i> Lista de Pacientes</h5>
            <button class="btn btn-primary px-4 shadow-sm" type="button" onclick="frmPaciente();" style="border-radius: 8px; background-color: #004b93; border-color: #004b93;"><i class="ti ti-plus me-1"></i> Nuevo Paciente</button>
        </div>
        
        <div class="card-body px-0 pt-0">
            <div class="card-datatable table-responsive">
                <table class="datatables-basic table mb-0" id="tblPacientes">
                    <thead>
                        <tr>
                            <th style="min-width: 170px;">PACIENTE</th>
                            <th>DNI / EDAD</th>
                            <th>CONTACTO</th>
                            <th style="min-width: 130px;">DIRECCIÓN</th>
                            <th style="min-width: 150px;">HISTORIAL CLÍNICO</th>
                            <th>REGISTRO</th>
                            <th>ESTADO</th>
                            <th>ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <!-- Data populated by DataTables -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Solicitudes de Acceso Card -->
    <div class="card mt-4 border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
        <div class="card-header bg-light border-bottom border-light py-3">
            <h5 class="m-0 text-primary fw-bold"><i class="ti ti-user-plus me-1"></i> Solicitudes de Acceso Pendientes</h5>
        </div>
        <div class="card-body p-4">
            <?php if(empty($data['solicitudes'])) { ?>
                <div class="alert alert-secondary text-center mb-0" style="border-radius: 8px;"><i class="ti ti-info-circle me-1"></i> No hay solicitudes de acceso pendientes</div>
            <?php } else { ?>
                <div class="table-responsive text-nowrap rounded border">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="fw-bold p-3" style="color: #004b93;">DNI</th>
                                <th class="fw-bold p-3" style="color: #004b93;">Nombres y Apellidos</th>
                                <th class="fw-bold p-3" style="color: #004b93;">Teléfono</th>
                                <th class="fw-bold p-3" style="color: #004b93;">Correo</th>
                                <th class="fw-bold p-3 text-center" style="color: #004b93;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data['solicitudes'] as $sol) { ?>
                                <tr>
                                    <td class="p-3 align-middle fw-semibold"><?php echo $sol['dni']; ?></td>
                                    <td class="p-3 align-middle text-dark fw-bold"><?php echo $sol['nombres'] . ' ' . $sol['apellidos']; ?></td>
                                    <td class="p-3 align-middle text-muted"><?php echo $sol['telefono']; ?></td>
                                    <td class="p-3 align-middle text-muted"><?php echo $sol['correo']; ?></td>
                                    <td class="p-3 align-middle text-center">
                                        <button class="btn btn-sm btn-success px-3 me-1 shadow-sm" onclick="aprobarSolicitud(<?php echo $sol['id']; ?>);" style="border-radius: 6px;"><i class="ti ti-check me-1"></i> Aprobar</button>
                                        <button class="btn btn-sm btn-label-danger px-3 shadow-sm" onclick="rechazarSolicitud(<?php echo $sol['id']; ?>);" style="border-radius: 6px;"><i class="ti ti-x me-1"></i> Rechazar</button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
        </div>
    </div>
    <!--/ Basic Bootstrap Table -->

</div>

<!-- Modal Paciente -->
<div class="modal fade" id="nuevo_paciente" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px;">
            <div class="modal-header text-white p-4" style="background: linear-gradient(135deg, #004b93 0%, #4682b4 100%) !important; border-top-left-radius: 18px; border-top-right-radius: 18px; border-bottom: none;">
                <div>
                    <h5 class="modal-title fw-bold text-white mb-1" id="title"><i class="ti ti-user-plus me-2"></i> Registrar Nuevo Paciente</h5>
                    <p class="text-white opacity-75 mb-0" style="font-size: 13px;">Complete los campos detallados a continuación para agregar un paciente.</p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="top: 24px; right: 24px; position: absolute;"></button>
            </div>
            <form id="frmPaciente">
                <div class="modal-body px-4 py-4">
                    <input type="hidden" id="id" name="id">
                    
                    <!-- SECCIÓN 1: DATOS PERSONALES -->
                    <div class="border-start border-3 ps-2 mb-3 mt-1" style="border-left-width: 3px !important; border-left-color: #004b93 !important;">
                        <span class="fw-bold text-uppercase text-muted" style="font-size: 11px; letter-spacing: 0.8px;">Datos Personales</span>
                    </div>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label text-secondary fw-semibold mb-1" for="dni">Documento de Identidad (DNI) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="text" id="dni" name="dni" class="form-control px-3 py-2" placeholder="Ingrese el DNI del paciente" required style="border-radius: 8px 0 0 8px; border: 1px solid #d1d5db;">
                                <button class="btn btn-outline-primary px-3" type="button" id="btnBuscarDNI" onclick="consultarDniReniec()" style="border-radius: 0 8px 8px 0; border: 1px solid #d1d5db; border-left: none; color: #004b93; border-color: #d1d5db;">
                                    <i class="ti ti-search" id="iconBuscarDni"></i> Buscar
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary fw-semibold mb-1" for="fecha_nacimiento">Fecha de Nacimiento</label>
                            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" class="form-control px-3 py-2" style="border-radius: 8px; border: 1px solid #d1d5db;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary fw-semibold mb-1" for="nombres">Nombres <span class="text-danger">*</span></label>
                            <input type="text" id="nombres" name="nombres" class="form-control px-3 py-2" placeholder="Nombres del paciente" required style="border-radius: 8px; border: 1px solid #d1d5db;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary fw-semibold mb-1" for="apellidos">Apellidos <span class="text-danger">*</span></label>
                            <input type="text" id="apellidos" name="apellidos" class="form-control px-3 py-2" placeholder="Apellidos del paciente" required style="border-radius: 8px; border: 1px solid #d1d5db;">
                        </div>
                    </div>
                    
                    <!-- SECCIÓN 2: INFORMACIÓN DE CONTACTO -->
                    <div class="border-start border-3 ps-2 mb-3" style="border-left-width: 3px !important; border-left-color: #00cfe8 !important;">
                        <span class="fw-bold text-uppercase text-muted" style="font-size: 11px; letter-spacing: 0.8px;">Información de Contacto</span>
                    </div>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label text-secondary fw-semibold mb-1" for="telefono">Número Telefónico</label>
                            <input type="text" id="telefono" name="telefono" class="form-control px-3 py-2" placeholder="Ej: 987654321" style="border-radius: 8px; border: 1px solid #d1d5db;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary fw-semibold mb-1" for="correo">Correo Electrónico</label>
                            <input type="email" id="correo" name="correo" class="form-control px-3 py-2" placeholder="paciente@correo.com" style="border-radius: 8px; border: 1px solid #d1d5db;">
                        </div>
                        <div class="col-12">
                            <label class="form-label text-secondary fw-semibold mb-1" for="direccion">Dirección Residencial</label>
                            <input type="text" id="direccion" name="direccion" class="form-control px-3 py-2" placeholder="Calle, Avenida o Jirón con número" style="border-radius: 8px; border: 1px solid #d1d5db;">
                        </div>
                    </div>

                    <!-- SECCIÓN 3: INFORMACIÓN CLÍNICA -->
                    <div class="border-start border-3 ps-2 mb-3" style="border-left-width: 3px !important; border-left-color: #28c76f !important;">
                        <span class="fw-bold text-uppercase text-muted" style="font-size: 11px; letter-spacing: 0.8px;">Historial Clínico</span>
                    </div>
                    
                    <div class="row g-3 mb-2">
                        <div class="col-12">
                            <label class="form-label text-secondary fw-semibold mb-1" for="historial_medico">Antecedentes Médicos / Observaciones</label>
                            <textarea id="historial_medico" name="historial_medico" class="form-control px-3 py-2" rows="3" placeholder="Detalle alergias, medicamentos, antecedentes importantes..." style="border-radius: 8px; border: 1px solid #d1d5db; resize: none;"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3 border-top-0 bg-light" style="border-bottom-left-radius: 18px; border-bottom-right-radius: 18px;">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal" style="border-radius: 8px;">Cerrar</button>
                    <button type="button" class="btn btn-primary px-4 shadow-sm" onclick="registrarPac(event);" id="btnAccion" style="border-radius: 8px; background-color: #004b93; border-color: #004b93;">Guardar Paciente</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "Views/Templates/footer.php"; ?>
<script src="<?php echo base_url; ?>Assets/js/pacientes.js?v=<?php echo time(); ?>"></script>
