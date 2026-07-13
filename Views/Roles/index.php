<?php include "Views/Templates/header.php"; ?>

<style>
/* =====================================================================
   MÓDULO ROLES — Tema Premium "Azul Presidente"
   ===================================================================== */

/* --- KPI Cards --- */
.kpi-roles {
    border: none;
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 2px 12px rgba(0,75,147,0.06);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    overflow: hidden;
}
.kpi-roles:hover {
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
.kpi-value { font-size: 26px; font-weight: 800; color: #174276; line-height: 1; }
.kpi-label { font-size: 12px; color: #6b7280; font-weight: 500; letter-spacing: 0.3px; margin-top: 2px; }

/* --- Tabla Premium --- */
#tblRoles thead th {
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
#tblRoles thead th::before,
#tblRoles thead th::after {
    color: rgba(255,255,255,0.55) !important;
    opacity: 1 !important;
}
#tblRoles tbody tr {
    border-bottom: 1px solid rgba(0,75,147,0.06);
    transition: background 0.15s ease;
}
#tblRoles tbody tr:hover {
    background-color: rgba(0,75,147,0.04) !important;
}
#tblRoles tbody td {
    padding: 13px 14px;
    vertical-align: middle;
    border-top: none;
    font-size: 13.5px;
    color: #334155;
}
#tblRoles tbody tr:nth-of-type(even) { background: rgba(0,75,147,0.015); }
#tblRoles tbody tr:nth-of-type(odd)  { background: #fff; }

/* --- Breadcrumb Header --- */
.page-header-roles {
    background: linear-gradient(135deg, #004b93 0%, #174276 60%, #0f2d52 100%);
    border-radius: 16px;
    padding: 28px 32px;
    margin-bottom: 24px;
    position: relative;
    overflow: hidden;
}
.page-header-roles::before {
    content: '';
    position: absolute;
    top: -40%;
    right: -5%;
    width: 220px;
    height: 220px;
    background: rgba(255,255,255,0.04);
    border-radius: 50%;
}
.page-header-roles h4 { color: #fff; font-weight: 700; margin: 0; font-size: 20px; position: relative; z-index: 1; }
.page-header-roles p  { color: rgba(255,255,255,0.7); font-size: 13px; margin: 4px 0 0; position: relative; z-index: 1; }

/* --- Card Table wrapper --- */
.card-tabla-roles {
    border: none;
    border-radius: 16px;
    box-shadow: 0 2px 16px rgba(0,75,147,0.07);
    overflow: visible;
}
.card-tabla-roles .card-header {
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
</style>

<!-- BEGIN: Content -->
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        <!-- Breadcrumb Header Premium -->
        <div class="page-header-roles">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <h4><i class="ti ti-shield-lock me-2" style="font-size: 24px;"></i>Gestión de Roles</h4>
                    <p class="mb-0">Administra los roles y permisos del personal en la plataforma</p>
                </div>
                <button class="btn btn-light px-4 py-2 fw-semibold shadow-sm" style="border-radius: 10px; font-size: 13px;" onclick="frmRol();">
                    <i class="ti ti-plus me-2"></i>Registrar Nuevo Rol
                </button>
            </div>
        </div>

        <!-- KPI Cards -->
        <?php
        $total_roles = count($data['roles'] ?? []);
        $activos = count(array_filter($data['roles'] ?? [], function($r) { return isset($r['estado']) && $r['estado'] == 1; }));
        $inactivos = $total_roles - $activos;
        ?>
        <div class="row g-4 mb-4">
            <div class="col-sm-4">
                <div class="card kpi-roles">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="kpi-icon primary">
                                <i class="ti ti-shield-check"></i>
                            </div>
                            <div>
                                <div class="kpi-value"><?php echo $total_roles; ?></div>
                                <div class="kpi-label">Total de Roles</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="card kpi-roles">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="kpi-icon success">
                                <i class="ti ti-circle-check"></i>
                            </div>
                            <div>
                                <div class="kpi-value"><?php echo $activos; ?></div>
                                <div class="kpi-label">Roles Activos</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="card kpi-roles">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="kpi-icon danger">
                                <i class="ti ti-circle-x"></i>
                            </div>
                            <div>
                                <div class="kpi-value"><?php echo $inactivos; ?></div>
                                <div class="kpi-label">Roles Inactivos</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de Roles Premium -->
        <div class="card card-tabla-roles">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:40px;height:40px;border-radius:10px;background:linear-gradient(135deg,#004b93,#1a6bc4);display:flex;align-items:center;justify-content:center;">
                        <i class="ti ti-lock text-white" style="font-size:18px;"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold" style="color:#174276; font-size:15px;">Listado de Roles</h5>
                        <small class="text-muted" style="font-size:11.5px;">Permisos globales del sistema</small>
                    </div>
                </div>
                <div>
                    <small class="text-muted" style="font-size:11px;">
                        <i class="ti ti-clock me-1"></i>Actualizado:
                        <?php
                        $meses = array("Ene","Feb","Mar","Abr","May","Jun","Jul","Ago","Sep","Oct","Nov","Dic");
                        echo date('d') . " " . $meses[date('n')-1] . " · " . date('H:i');
                        ?>
                    </small>
                </div>
            </div>
            <div class="card-datatable table-responsive pt-0">
                <table class="table table-hover mb-0" id="tblRoles">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>DESCRIPCIÓN</th>
                            <th>LOGO / AVATAR</th>
                            <th>ESTADO</th>
                            <th class="text-center">ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data populated dynamically by DataTables -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Registrar/Editar Rol -->
        <div id="nuevo_rol" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0" style="border-radius: 14px; box-shadow: 0 20px 60px rgba(0,75,147,0.15);">
                    <!-- Header Premium -->
                    <div class="modal-header modal-header-azul">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:40px;height:40px;border-radius:10px;background:rgba(255,255,255,0.15);display:flex;align-items:center;justify-content:center;">
                                <i class="ti ti-shield text-white" style="font-size:20px;"></i>
                            </div>
                            <div>
                                <h5 class="modal-title mb-0" id="title">Registrar Nuevo Rol</h5>
                                <small style="color:rgba(255,255,255,0.65); font-size:12px;">Complete el nombre del rol</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <form method="POST" id="frmRol" onsubmit="registrarRol(event);">
                        <div class="modal-body p-4">
                            <input type="hidden" id="id" name="id">
                            
                            <div class="mb-3">
                                <label class="form-label text-secondary fw-semibold mb-2" for="rol">Nombre del Rol <span class="text-danger">*</span></label>
                                <input id="rol" class="form-control" type="text" name="rol" placeholder="Ej: ASISTENTE DENTAL" required style="border-radius: 8px; border: 1px solid rgba(0,75,147,0.15); padding: 12px 16px;">
                            </div>
                        </div>
                        <div class="modal-footer px-4 py-3" style="border-top: 1px solid rgba(0,75,147,0.06); background: rgba(0,75,147,0.015); border-radius: 0 0 14px 14px;">
                            <button type="button" class="btn btn-outline-azul" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-azul-presidente" id="btnAccionRol"><i class="ti ti-device-floppy me-1"></i>Guardar Rol</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Detalles Rol -->
        <div id="modalDetallesRol" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0" style="border-radius: 14px; box-shadow: 0 20px 60px rgba(0,75,147,0.15);">
                    <div class="modal-header bg-light py-3 border-bottom-0">
                        <h5 class="modal-title d-flex align-items-center fw-bold" style="color: #174276;">
                            <i class="ti ti-info-circle me-2 fs-4" style="color: #004b93;"></i>Detalles del Rol
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="card shadow-none border bg-transparent mb-0">
                            <div class="card-body p-0 text-center">
                                <div class="avatar avatar-xl mx-auto mb-3" style="width: 72px; height: 72px;">
                                    <div class="avatar-initial rounded-circle bg-label-primary shadow-sm d-flex align-items-center justify-content-center" style="width: 100%; height: 100%; font-size: 32px; background: rgba(0,75,147,0.08); color: #004b93;">
                                        <i class="ti ti-user-shield"></i>
                                    </div>
                                </div>
                                <h4 class="mb-1 fw-bold text-primary" id="detalles_descripcion" style="color: #174276 !important;">--</h4>
                                <p class="mb-3 text-muted">ID de Registro: <span class="badge bg-label-secondary" id="detalles_id" style="font-size: 12px; background: #e2e8f0; color: #4a5568;">0</span></p>
                                
                                <div class="info-container p-3 rounded-3 border border-dashed text-start" style="background: rgba(0,75,147,0.02); border-color: rgba(0,75,147,0.15);">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-secondary small fw-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Estado del Rol</span>
                                        <div id="detalles_estado"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-azul-presidente w-100 py-2" data-bs-dismiss="modal">
                            <i class="ti ti-check me-1"></i>Entendido
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include "Views/Templates/footer.php"; ?>