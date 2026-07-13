<?php include "Views/Templates/header.php"; ?>

<style>
/* Modern premium styling for DataTables - Servicios Module */
#tblServicios_wrapper {
    padding: 0;
}
#tblServicios_wrapper .row:first-child {
    padding: 18px 24px;
    background: linear-gradient(135deg, rgba(0, 75, 147, 0.01) 0%, rgba(70, 130, 180, 0.01) 100%);
    border-bottom: 1px solid rgba(0, 75, 147, 0.06);
    margin: 0;
}
#tblServicios_wrapper .row:last-child {
    padding: 16px 24px;
    background-color: #fff;
    border-top: 1px solid rgba(0, 75, 147, 0.06);
    margin: 0;
}
.dataTables_length {
    padding: 0;
    margin: 0;
}
.dataTables_length label {
    font-size: 12.5px;
    color: #495057;
    font-weight: 500;
}
.dataTables_length select {
    padding: 6px 36px 6px 12px !important;
    border-radius: 6px !important;
    border: 1px solid rgba(0, 75, 147, 0.12) !important;
    outline: none !important;
    font-size: 12.5px !important;
    color: #495057 !important;
    background-color: #fff !important;
    transition: all 0.2s ease !important;
    margin: 0 4px !important;
    appearance: auto !important;
}
.dataTables_length select:focus {
    border-color: #004b93;
    box-shadow: 0 0 0 3px rgba(0, 75, 147, 0.1);
}
.dataTables_filter {
    padding: 0;
    margin: 0;
}
.dataTables_filter label {
    font-size: 12.5px;
    color: #495057;
    font-weight: 500;
}
.dataTables_filter input {
    padding: 6px 14px;
    border-radius: 30px;
    border: 1px solid rgba(0, 75, 147, 0.12);
    outline: none;
    font-size: 12.5px;
    color: #495057;
    width: 200px;
    transition: all 0.2s ease;
    background-color: #fbfcfe;
    margin-left: 8px;
}
.dataTables_filter input:focus {
    border-color: #004b93;
    background-color: #fff;
    box-shadow: 0 0 0 3px rgba(0, 75, 147, 0.1);
    width: 230px;
}
#tblServicios th {
    font-size: 11px !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.8px !important;
    color: #ffffff !important;
    background: linear-gradient(135deg, #004b93 0%, #174276 100%) !important;
    border-bottom: 2px solid rgba(0, 75, 147, 0.15) !important;
    padding: 14px 16px !important;
}
#tblServicios td {
    padding: 14px 16px !important;
    border-bottom: 1px solid rgba(0, 75, 147, 0.04) !important;
}
#tblServicios tbody tr {
    transition: all 0.2s ease !important;
}
#tblServicios tbody tr:nth-child(even) {
    background-color: #f0f5fa !important;
}
#tblServicios tbody tr:nth-child(odd) {
    background-color: #ffffff !important;
}
#tblServicios tbody tr:hover {
    background-color: #e2ecf5 !important;
    transform: translateY(-0.5px);
}
/* Premium Pagination */
.dataTables_paginate {
    padding: 0;
    margin: 0;
}
.dataTables_paginate .paginate_button {
    border-radius: 6px !important;
    border: 1px solid rgba(0, 75, 147, 0.08) !important;
    margin: 0 3px !important;
    padding: 5px 11px !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    transition: all 0.2s ease !important;
    cursor: pointer !important;
    background: #fff !important;
    color: #495057 !important;
}
.dataTables_paginate .paginate_button.current, 
.dataTables_paginate .paginate_button.current:hover {
    background: #004b93 !important;
    border-color: #004b93 !important;
    color: #fff !important;
}
.dataTables_paginate .paginate_button:hover {
    background: rgba(0, 75, 147, 0.05) !important;
    color: #004b93 !important;
    border-color: rgba(0, 75, 147, 0.15) !important;
}
.dataTables_paginate .paginate_button.disabled, 
.dataTables_paginate .paginate_button.disabled:hover {
    background: #f8f9fa !important;
    color: #ced4da !important;
    border-color: #e9ecef !important;
    cursor: not-allowed !important;
}
.dataTables_info {
    font-size: 12px !important;
    color: #6c757d !important;
    font-weight: 500 !important;
    padding-top: 6px !important;
}
.table-responsive {
    overflow: visible !important;
}
</style>

<!-- BEGIN: Content-->
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4 text-primary"><span class="text-muted fw-light">SISTEMA DENTAL /</span> Servicios</h4>

        <div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
            <div class="card-header d-flex justify-content-between align-items-center bg-light border-bottom border-light py-3">
                <h5 class="m-0 text-primary fw-bold"><i class="ti ti-stethoscope me-1"></i> Catálogo de Servicios Clínicos</h5>
                <button class="btn btn-primary px-3 shadow-sm d-flex align-items-center gap-1" type="button" onclick="frmServicio();" style="background-color: #004b93; border-color: #004b93; border-radius: 8px; height: 38px; font-size: 13.5px;">
                    <i class="ti ti-plus fs-5"></i> Nuevo Servicio
                </button>
            </div>
            
            <div class="card-body p-4">
                <!-- Premium Info Bar -->
                <div class="row g-3 align-items-center mb-4 p-3 rounded" style="background: linear-gradient(135deg, rgba(0, 75, 147, 0.03) 0%, rgba(70, 130, 180, 0.02) 100%); border: 1px solid rgba(0, 75, 147, 0.08); margin: 0 1px;">
                    <div class="col-md-8 d-flex align-items-center gap-2">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; flex-shrink: 0; background-color: rgba(0, 75, 147, 0.1); color: #004b93;">
                            <i class="ti ti-stethoscope fs-5"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold text-dark" style="font-size: 13px;">Gestión de Tratamientos y Tarifas</h6>
                            <small class="text-muted" style="font-size: 11px;">Configure los servicios odontológicos, especialidades y costos de la clínica</small>
                        </div>
                    </div>
                    <div class="col-md-4 d-flex justify-content-md-end justify-content-start align-items-center">
                        <span class="badge bg-label-info py-2 px-3 fw-semibold border-0" style="font-size: 11.5px; border-radius: 6px;">
                            <i class="ti ti-info-circle me-1" style="font-size: 13px;"></i> Tarifario Clínico Actualizado
                        </span>
                    </div>
                </div>

                <div class="table-responsive border rounded" style="border-color: rgba(0, 75, 147, 0.08) !important;">
                    <table class="table table-hover align-middle mb-0" id="tblServicios" style="font-size: 13px; width: 100%;">
                        <thead>
                            <tr>
                                <th class="py-3 ps-3" style="width: 80px;">ID</th>
                                <th class="py-3">Servicio</th>
                                <th class="py-3" style="width: 140px;">Monto</th>
                                <th class="py-3">Descripción</th>
                                <th class="py-3" style="width: 120px;">Estado</th>
                                <th class="py-3 text-center" style="width: 100px;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Modal de Registro de Servicio -->
        <div id="nuevo_servicio" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 18px;">
                    <div class="modal-header text-white p-4" style="background: linear-gradient(135deg, #004b93 0%, #174276 100%) !important; border-top-left-radius: 18px; border-top-right-radius: 18px; border-bottom: none;">
                        <h5 class="modal-title text-white fw-bold" id="title"><i class="ti ti-stethoscope me-1"></i> Registrar Servicio</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="top: 24px; right: 24px; position: absolute;"></button>
                    </div>
                    <form method="POST" id="frmServicio" onsubmit="registrarServicio(event);">
                        <div class="modal-body p-4">
                            <input type="hidden" id="id" name="id">
                            
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-semibold text-dark mb-1" style="font-size: 12px;"><i class="ti ti-edit me-1 text-primary"></i>Nombre del Servicio</label>
                                    <input id="servicio" class="form-control border-light shadow-none" type="text" name="servicio" placeholder="Ej: Profilaxis Dental Completa" required style="font-size: 13px; height: 40px; border-radius: 6px;">
                                </div>
                                
                                <div class="col-12">
                                    <label class="form-label fw-semibold text-dark mb-1" style="font-size: 12px;"><i class="ti ti-currency-sol me-1 text-success"></i>Monto de Tarifa (S/)</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border-light text-muted fw-bold" style="font-size: 13px;">S/</span>
                                        <input id="monto" class="form-control border-light shadow-none fw-bold" type="number" step="0.01" name="monto" placeholder="0.00" required style="font-size: 13px; height: 40px;">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold text-dark mb-1" style="font-size: 12px;"><i class="ti ti-file-text me-1 text-info"></i>Descripción del Tratamiento</label>
                                    <textarea id="descripcion" class="form-control border-light shadow-none" name="descripcion" placeholder="Indique detalles o alcance del servicio..." style="height: 100px; font-size: 13px; border-radius: 6px;"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer px-4 py-3 border-top-0 bg-light" style="border-bottom-left-radius: 18px; border-bottom-right-radius: 18px;">
                            <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal" style="border-radius: 8px; font-size: 13px; height: 38px;">Cancelar</button>
                            <button type="submit" class="btn btn-primary px-4 shadow-sm" style="border-radius: 8px; background-color: #004b93; border-color: #004b93; font-size: 13px; height: 38px;"><i class="ti ti-device-floppy me-1"></i> Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include "Views/Templates/footer.php"; ?>
<script src="<?php echo base_url; ?>Assets/js/servicios.js?v=<?php echo time(); ?>"></script>
