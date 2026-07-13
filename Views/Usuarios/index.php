<?php include "Views/Templates/header.php"; ?>

<style>
/* =====================================================================
   MÓDULO USUARIOS — Tema Premium "Azul Presidente"
   ===================================================================== */

/* --- KPI Cards --- */
.kpi-usuarios {
    border: none;
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 2px 12px rgba(0,75,147,0.06);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    overflow: hidden;
}
.kpi-usuarios:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 28px rgba(0,75,147,0.13);
}
.kpi-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
}
.kpi-icon.primary   { background: linear-gradient(135deg, #004b93, #1a6bc4); color: #fff; }
.kpi-icon.success   { background: linear-gradient(135deg, #0d9f6e, #34d399); color: #fff; }
.kpi-icon.danger    { background: linear-gradient(135deg, #dc2626, #f87171); color: #fff; }
.kpi-icon.info      { background: linear-gradient(135deg, #0891b2, #22d3ee); color: #fff; }
.kpi-value { font-size: 26px; font-weight: 800; color: #174276; line-height: 1; }
.kpi-label { font-size: 12px; color: #6b7280; font-weight: 500; letter-spacing: 0.3px; margin-top: 2px; }

/* --- Tabla Premium --- */
#tblUsuarios thead th {
    background: linear-gradient(135deg, #004b93 0%, #174276 100%) !important;
    color: #ffffff !important;
    font-weight: 600;
    font-size: 11.5px;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    border: none !important;
    padding: 15px 14px;
    white-space: nowrap;
}
#tblUsuarios thead th::before,
#tblUsuarios thead th::after {
    color: rgba(255,255,255,0.55) !important;
    opacity: 1 !important;
}
#tblUsuarios tbody tr {
    border-bottom: 1px solid rgba(0,75,147,0.06);
    transition: background 0.15s ease;
}
#tblUsuarios tbody tr:hover {
    background-color: rgba(0,75,147,0.04) !important;
}
#tblUsuarios tbody td {
    padding: 13px 14px;
    vertical-align: middle;
    border-top: none;
    font-size: 13.5px;
    color: #334155;
}
#tblUsuarios tbody tr:nth-of-type(even) { background: rgba(0,75,147,0.015); }
#tblUsuarios tbody tr:nth-of-type(odd)  { background: #fff; }

/* DataTable wrapper controls */
#tblUsuarios_wrapper .row:first-child {
    padding: 18px 24px;
    background: linear-gradient(135deg, rgba(0,75,147,0.01) 0%, rgba(70,130,180,0.01) 100%);
    border-bottom: 1px solid rgba(0,75,147,0.06);
    margin: 0;
}
#tblUsuarios_wrapper .row:last-child {
    padding: 16px 24px;
    background: #fff;
    border-top: 1px solid rgba(0,75,147,0.06);
    margin: 0;
}
.dataTables_length label,
.dataTables_filter label { font-size: 12.5px; color: #495057; font-weight: 500; }
.dataTables_length select {
    padding: 6px 36px 6px 12px !important;
    border-radius: 6px !important;
    border: 1px solid rgba(0,75,147,0.12) !important;
    font-size: 12.5px !important;
    transition: all 0.2s ease !important;
    margin: 0 4px !important;
}
.dataTables_length select:focus {
    border-color: #004b93;
    box-shadow: 0 0 0 3px rgba(0,75,147,0.1);
}
.dataTables_filter input {
    padding: 6px 14px;
    border-radius: 30px;
    border: 1px solid rgba(0,75,147,0.12);
    font-size: 12.5px;
    color: #495057;
    transition: all 0.25s ease;
    width: 220px;
}
.dataTables_filter input:focus {
    border-color: #004b93;
    box-shadow: 0 0 0 3px rgba(0,75,147,0.08);
    outline: none;
}
.dataTables_info { font-size: 12.5px; color: #6b7280; }
.dataTables_paginate .paginate_button {
    border-radius: 8px !important;
    margin: 0 2px !important;
    font-size: 12.5px !important;
    padding: 4px 11px !important;
    border: 1px solid rgba(0,75,147,0.08) !important;
    transition: all 0.2s !important;
}
.dataTables_paginate .paginate_button.current {
    background: linear-gradient(135deg, #004b93, #1a6bc4) !important;
    color: #fff !important;
    border-color: transparent !important;
    box-shadow: 0 2px 8px rgba(0,75,147,0.3) !important;
}
.dataTables_paginate .paginate_button:hover:not(.current) {
    background: rgba(0,75,147,0.06) !important;
    color: #004b93 !important;
    border-color: rgba(0,75,147,0.15) !important;
}

/* Dropdown acciones */
#tblUsuarios .dropdown-menu {
    min-width: 200px;
    border-radius: 10px;
    box-shadow: 0 8px 32px rgba(0,75,147,0.15);
    border: 1px solid rgba(0,75,147,0.08);
    padding: 8px 0;
    animation: dropdownFadeIn 0.2s ease;
}
@keyframes dropdownFadeIn {
    from { opacity: 0; transform: translateY(-6px); }
    to   { opacity: 1; transform: translateY(0); }
}
#tblUsuarios .dropdown-item {
    padding: 9px 18px;
    font-size: 13px;
    font-weight: 500;
    transition: all 0.15s;
    border-radius: 0;
}
#tblUsuarios .dropdown-item:hover { background: rgba(0,75,147,0.05); }
#tblUsuarios .dropdown-item i { width: 18px; text-align: center; }

/* Dropdown visible overflow */
.card-datatable { overflow: visible !important; }
.table-responsive { overflow: visible !important; }
div.dataTables_wrapper { overflow: visible !important; }

/* Badge dot-status */
.badge-dot-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.3px;
}
.badge-dot-status .dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    display: inline-block;
    flex-shrink: 0;
}
.badge-dot-status.activo  { background: #ecfdf5; color: #059669; }
.badge-dot-status.activo .dot  { background: #059669; box-shadow: 0 0 0 3px rgba(5,150,105,0.2); }
.badge-dot-status.inactivo { background: #fef2f2; color: #dc2626; }
.badge-dot-status.inactivo .dot { background: #dc2626; box-shadow: 0 0 0 3px rgba(220,38,38,0.2); }

/* --- Breadcrumb Header --- */
.page-header-usuarios {
    background: linear-gradient(135deg, #004b93 0%, #174276 60%, #0f2d52 100%);
    border-radius: 16px;
    padding: 28px 32px;
    margin-bottom: 24px;
    position: relative;
    overflow: hidden;
}
.page-header-usuarios::before {
    content: '';
    position: absolute;
    top: -40%;
    right: -5%;
    width: 220px;
    height: 220px;
    background: rgba(255,255,255,0.04);
    border-radius: 50%;
}
.page-header-usuarios::after {
    content: '';
    position: absolute;
    bottom: -30%;
    left: 15%;
    width: 150px;
    height: 150px;
    background: rgba(255,255,255,0.03);
    border-radius: 50%;
}
.page-header-usuarios h4 { color: #fff; font-weight: 700; margin: 0; font-size: 20px; position: relative; z-index: 1; }
.page-header-usuarios p  { color: rgba(255,255,255,0.7); font-size: 13px; margin: 4px 0 0; position: relative; z-index: 1; }

/* --- Card Table wrapper --- */
.card-tabla-usuarios {
    border: none;
    border-radius: 16px;
    box-shadow: 0 2px 16px rgba(0,75,147,0.07);
    overflow: visible;
}
.card-tabla-usuarios .card-header {
    background: #fff;
    border-bottom: 1px solid rgba(0,75,147,0.06);
    padding: 20px 24px;
    border-radius: 16px 16px 0 0;
}

/* --- Modal Premium --- */
.modal-header-azul {
    background: linear-gradient(135deg, #004b93 0%, #174276 100%);
    border-radius: 12px 12px 0 0;
    padding: 20px 28px;
    border-bottom: none;
}
.modal-header-azul .modal-title { color: #fff; font-weight: 700; font-size: 16px; }
.modal-header-azul .btn-close { filter: brightness(0) invert(1); opacity: 0.8; }
.modal-header-azul .btn-close:hover { opacity: 1; }
.section-divider {
    border-left: 3px solid #004b93;
    padding-left: 10px;
    margin-bottom: 16px;
}
.section-divider span {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: #6b7280;
}
.btn-azul-presidente {
    background: linear-gradient(135deg, #004b93, #1a6bc4);
    border: none;
    color: #fff;
    font-weight: 600;
    border-radius: 8px;
    padding: 10px 24px;
    transition: all 0.2s ease;
    box-shadow: 0 4px 14px rgba(0,75,147,0.25);
}
.btn-azul-presidente:hover {
    background: linear-gradient(135deg, #003a75, #155da8);
    box-shadow: 0 6px 20px rgba(0,75,147,0.35);
    transform: translateY(-1px);
    color: #fff;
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
    background: rgba(0,75,147,0.06);
    color: #003a75;
}

/* Photo upload area */
.user-photo-card { border: 1px solid rgba(0,75,147,0.1); border-radius: 10px; background: #ffffff; }
.user-photo-drop-area { border: 2px dashed rgba(0,75,147,0.2); border-radius: 10px; padding: 25px; text-align: center; transition: all 0.3s; cursor: pointer; background: #f8fafc; }
.user-photo-drop-area:hover { border-color: #004b93; background: rgba(0,75,147,0.03); }
.user-photo-drop-area.dragover { border-color: #004b93; background: rgba(0,75,147,0.05); }
.user-photo-preview { margin-top: 15px; text-align: center; position: relative; display: none; }
.user-photo-preview.active { display: block; }
.user-photo-preview img { border-radius: 10px; box-shadow: 0 4px 16px rgba(0,75,147,0.1); object-fit: cover; border: 1px solid rgba(0,75,147,0.08); }


/* Responsive fine-tuning */

@media (max-width: 768px) {
    .page-header-usuarios { padding: 20px; border-radius: 12px; }
    .kpi-icon { width: 44px; height: 44px; font-size: 18px; }
    .kpi-value { font-size: 22px; }
}
</style>

<!-- BEGIN: Content -->
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        <!-- Breadcrumb Header Premium -->
        <div class="page-header-usuarios">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <h4><i class="ti ti-users me-2" style="font-size: 24px;"></i>Gestión de Usuarios</h4>
                    <p class="mb-0">Administra el personal del sistema, roles y permisos de acceso</p>
                </div>
                <button class="btn btn-light px-4 py-2 fw-semibold shadow-sm" style="border-radius: 10px; font-size: 13px;" onclick="frmUsuario();">
                    <i class="ti ti-user-plus me-2"></i>Nuevo Usuario
                </button>
            </div>
        </div>

        <!-- KPI Cards -->
        <?php
        $total_usuarios = count($data['usuarios'] ?? []);
        $activos = count(array_filter($data['usuarios'] ?? [], function($u) { return isset($u['estado']) && $u['estado'] == 1; }));
        $inactivos = $total_usuarios - $activos;
        $total_roles = count($data['rol'] ?? []);
        ?>
        <div class="row g-4 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="card kpi-usuarios">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="kpi-icon primary">
                                <i class="ti ti-users"></i>
                            </div>
                            <div>
                                <div class="kpi-value"><?php echo $total_usuarios; ?></div>
                                <div class="kpi-label">Total Usuarios</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card kpi-usuarios">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="kpi-icon success">
                                <i class="ti ti-user-check"></i>
                            </div>
                            <div>
                                <div class="kpi-value"><?php echo $activos; ?></div>
                                <div class="kpi-label">Usuarios Activos</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card kpi-usuarios">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="kpi-icon danger">
                                <i class="ti ti-user-x"></i>
                            </div>
                            <div>
                                <div class="kpi-value"><?php echo $inactivos; ?></div>
                                <div class="kpi-label">Usuarios Inactivos</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card kpi-usuarios">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="kpi-icon info">
                                <i class="ti ti-shield-lock"></i>
                            </div>
                            <div>
                                <div class="kpi-value"><?php echo $total_roles; ?></div>
                                <div class="kpi-label">Roles del Sistema</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de Usuarios Premium -->
        <div class="card card-tabla-usuarios">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:40px;height:40px;border-radius:10px;background:linear-gradient(135deg,#004b93,#1a6bc4);display:flex;align-items:center;justify-content:center;">
                        <i class="ti ti-list text-white" style="font-size:18px;"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold" style="color:#174276; font-size:15px;">Directorio de Personal</h5>
                        <small class="text-muted" style="font-size:11.5px;">Listado completo de usuarios registrados en el sistema</small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <small class="text-muted d-none d-md-inline" style="font-size:11px;">
                        <i class="ti ti-clock me-1"></i>Actualizado:
                        <?php
                        $meses = array("Ene","Feb","Mar","Abr","May","Jun","Jul","Ago","Sep","Oct","Nov","Dic");
                        echo date('d') . " " . $meses[date('n')-1] . " " . date('Y') . " · " . date('H:i');
                        ?>
                    </small>
                </div>
            </div>
            <div class="card-datatable table-responsive pt-0">
                <table class="datatables-basic table" id="tblUsuarios">
                    <thead>
                        <tr>
                            <th></th>
                            <th>USUARIO</th>
                            <th>CONTACTO</th>
                            <th>DOCUMENTO</th>
                            <th>REGISTRO</th>
                            <th>ESTADO</th>
                            <th>ACCIONES</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>

        <!-- Modal de Registro/Edición de Usuario -->
        <div id="nuevo_usuario" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0" style="border-radius: 14px; box-shadow: 0 20px 60px rgba(0,75,147,0.15);">
                    <!-- Header Premium -->
                    <div class="modal-header modal-header-azul">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:40px;height:40px;border-radius:10px;background:rgba(255,255,255,0.15);display:flex;align-items:center;justify-content:center;">
                                <i class="ti ti-user-plus text-white" style="font-size:20px;"></i>
                            </div>
                            <div>
                                <h5 class="modal-title mb-0" id="title">Registrar Nuevo Usuario</h5>
                                <small style="color:rgba(255,255,255,0.65); font-size:12px;">Complete los campos del formulario</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <form method="POST" id="frmUsuario" onsubmit="registrarUser(event);" enctype="multipart/form-data">
                        <div class="modal-body px-4 py-4">
                            <input type="hidden" id="id_usuario" name="id_usuario">

                            <!-- SECCIÓN 1: DATOS PERSONALES -->
                            <div class="section-divider">
                                <span><i class="ti ti-id-badge me-1"></i>Datos Personales y Contacto</span>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-sm-6">
                                    <label class="form-label text-secondary fw-semibold mb-1" for="documento">Documento de Identidad (DNI) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input id="documento" class="form-control" type="text" name="documento" placeholder="Ingrese el DNI" required style="border-radius: 8px 0 0 8px; border: 1px solid rgba(0,75,147,0.15); padding: 10px 14px;">
                                        <button class="btn" type="button" id="btnBuscarDNIUsuario" onclick="consultarDniReniecUsuario()" style="border-radius: 0 8px 8px 0; border: 1px solid rgba(0,75,147,0.15); border-left: none; background: linear-gradient(135deg, #004b93, #1a6bc4); color: #fff;">
                                            <i class="ti ti-search" id="iconBuscarDniUsuario"></i> Buscar
                                        </button>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label text-secondary fw-semibold mb-1" for="celular">Número de Celular <span class="text-danger">*</span></label>
                                    <input id="celular" class="form-control" type="text" name="celular" placeholder="Ej: 987654321" required style="border-radius: 8px; border: 1px solid rgba(0,75,147,0.15); padding: 10px 14px;">
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label text-secondary fw-semibold mb-1" for="nombres">Nombres <span class="text-danger">*</span></label>
                                    <input id="nombres" class="form-control" type="text" name="nombres" placeholder="Ingrese los nombres" required style="border-radius: 8px; border: 1px solid rgba(0,75,147,0.15); padding: 10px 14px;">
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label text-secondary fw-semibold mb-1" for="apellidos">Apellidos <span class="text-danger">*</span></label>
                                    <input id="apellidos" class="form-control" type="text" name="apellidos" placeholder="Ingrese los apellidos" required style="border-radius: 8px; border: 1px solid rgba(0,75,147,0.15); padding: 10px 14px;">
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label text-secondary fw-semibold mb-1" for="correo">Correo Electrónico <span class="text-danger">*</span></label>
                                    <input id="correo" class="form-control" type="email" name="correo" placeholder="correo@ejemplo.com" required style="border-radius: 8px; border: 1px solid rgba(0,75,147,0.15); padding: 10px 14px;">
                                </div>
                            </div>

                            <!-- SECCIÓN 2: ASIGNACIÓN DE ROL -->
                            <div class="section-divider" style="border-left-color: #0891b2;">
                                <span><i class="ti ti-shield-check me-1"></i>Asignación de Rol</span>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-sm-12">
                                    <label class="form-label text-secondary fw-semibold mb-1" for="rol">Rol de Usuario <span class="text-danger">*</span></label>
                                    <select class="form-select" id="rol" name="rol" required style="border-radius: 8px; border: 1px solid rgba(0,75,147,0.15); padding: 10px 14px;">
                                        <option value="" selected>---- Seleccione un Rol ----</option>
                                        <?php foreach ($data['rol'] as $row) { ?>
                                            <option value="<?php echo $row['id_rol']; ?>"><?php echo $row['descripcion']; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Campos ocultos de credenciales automáticas -->
                            <div class="row g-3 mb-4 d-none" id="passwords">
                                <div class="col-sm-6">
                                    <input id="password" type="password" name="password" placeholder="••••••••">
                                </div>
                                <div class="col-sm-6">
                                    <input id="confirmar" type="password" name="confirmar" placeholder="••••••••">
                                </div>
                            </div>

                            <!-- SECCIÓN 3: FOTOGRAFÍA -->
                            <div class="section-divider" style="border-left-color: #059669;">
                                <span><i class="ti ti-camera me-1"></i>Fotografía de Perfil</span>
                            </div>

                            <div class="col-sm-12 mb-2">
                                <div class="card user-photo-card mb-0 shadow-none">
                                    <div class="card-header d-flex justify-content-between align-items-center py-2 px-3" style="background: rgba(0,75,147,0.03); border-bottom: 1px solid rgba(0,75,147,0.06); border-radius: 10px 10px 0 0;">
                                        <h6 class="m-0 fw-semibold text-secondary" style="font-size: 13px;"><i class="ti ti-photo me-1"></i> Imagen del usuario</h6>
                                        <button type="button" class="btn btn-sm py-1 px-3" onclick="document.getElementById('fotousuario').click()" style="font-size: 11px; border-radius: 6px; background: linear-gradient(135deg, #004b93, #1a6bc4); color: #fff;">
                                            <i class="ti ti-upload me-1"></i>Subir
                                        </button>
                                    </div>
                                    <div class="card-body p-3">
                                        <!-- Drop Area -->
                                        <div class="user-photo-drop-area" id="photoDropArea" onclick="document.getElementById('fotousuario').click()">
                                            <i class="ti ti-camera" style="font-size:2.2rem;color:#004b93;opacity:0.4;"></i>
                                            <p class="mt-2 mb-0 text-muted fw-medium" style="font-size: 12px;">Arrastra y suelta aquí o haz clic para seleccionar</p>
                                            <small class="text-muted" style="font-size: 11px;">PNG, JPG o WEBP (máx. 10MB)</small>
                                        </div>

                                        <input id="fotousuario" class="d-none" type="file" name="fotousuario" accept="image/*">
                                        <input type="hidden" id="foto_actual" name="foto_actual">

                                        <!-- Preview Area -->
                                        <div class="user-photo-preview" id="photoPreviewContainer">
                                            <div class="d-flex flex-column align-items-center justify-content-center w-100">
                                                <img class="img-thumbnail" id="img-preview" width="200" height="200" src="">
                                                <button type="button" class="btn btn-outline-danger btn-sm mt-3 px-3 py-1" onclick="deleteUserPhotoPreview()" style="border-radius: 6px; font-size: 12px;">
                                                    <i class="ti ti-trash me-1"></i> Eliminar Imagen
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <script>
                                document.addEventListener("DOMContentLoaded", function() {
                                    const dropArea = document.getElementById("photoDropArea");
                                    const fileInput = document.getElementById("fotousuario");
                                    const previewContainer = document.getElementById("photoPreviewContainer");
                                    const imgPreview = document.getElementById("img-preview");

                                    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                                        dropArea.addEventListener(eventName, preventDefaults, false);
                                    });

                                    function preventDefaults(e) {
                                        e.preventDefault();
                                        e.stopPropagation();
                                    }

                                    ['dragenter', 'dragover'].forEach(eventName => {
                                        dropArea.addEventListener(eventName, () => dropArea.classList.add('dragover'), false);
                                    });

                                    ['dragleave', 'drop'].forEach(eventName => {
                                        dropArea.addEventListener(eventName, () => dropArea.classList.remove('dragover'), false);
                                    });

                                    dropArea.addEventListener('drop', handleDrop, false);

                                    function handleDrop(e) {
                                        let dt = e.dataTransfer;
                                        let files = dt.files;
                                        if (files.length > 0) {
                                            fileInput.files = files;
                                            updatePreview(files[0]);
                                        }
                                    }

                                    fileInput.addEventListener('change', function() {
                                        if (this.files && this.files.length > 0) {
                                            updatePreview(this.files[0]);
                                        }
                                    });

                                    function updatePreview(file) {
                                        if (file) {
                                            const reader = new FileReader();
                                            reader.onload = function(e) {
                                                imgPreview.src = e.target.result;
                                                previewContainer.classList.add("active");
                                                dropArea.style.display = "none";
                                            }
                                            reader.readAsDataURL(file);
                                        }
                                    }

                                    window.deleteUserPhotoPreview = function() {
                                        fileInput.value = "";
                                        document.getElementById("foto_actual").value = "";
                                        imgPreview.src = "";
                                        previewContainer.classList.remove("active");
                                        dropArea.style.display = "block";
                                    };

                                    // Hook into existing edit logic via a MutationObserver on img-preview to handle edit cases
                                    const observer = new MutationObserver(function(mutations) {
                                        mutations.forEach(function(mutation) {
                                            if (mutation.attributeName === "src") {
                                                const src = imgPreview.getAttribute("src");
                                                if (src && src.trim() !== "" && src.indexOf("default.png") === -1) {
                                                    previewContainer.classList.add("active");
                                                    dropArea.style.display = "none";
                                                } else {
                                                    previewContainer.classList.remove("active");
                                                    dropArea.style.display = "block";
                                                }
                                            }
                                        });
                                    });
                                    observer.observe(imgPreview, { attributes: true });

                                    // Auto-completar password y confirmar con el DNI
                                    const docInput = document.getElementById("documento");
                                    docInput.addEventListener("input", function() {
                                        const dni = this.value.trim();
                                        const idUser = document.getElementById("id_usuario").value;
                                        if (!idUser) {
                                            document.getElementById("password").value = dni;
                                            document.getElementById("confirmar").value = dni;
                                        }
                                    });
                                });
                            </script>
                        </div>
                        <div class="modal-footer px-4 py-3" style="border-top: 1px solid rgba(0,75,147,0.06); background: rgba(0,75,147,0.015); border-radius: 0 0 14px 14px;">
                            <button type="button" class="btn btn-outline-azul" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-azul-presidente"><i class="ti ti-device-floppy me-1"></i>Guardar Usuario</button>
                        </div>
                    </form>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

    </div><!-- /.content-wrapper -->
</div><!-- /.content -->

<?php include "Views/Templates/footer.php"; ?>
