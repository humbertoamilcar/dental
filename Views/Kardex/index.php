<?php include "Views/Templates/header.php"; ?>

<style>
/* Modern premium styling for DataTables - Inventario/Kardex Module */
#tblProductosKardex_wrapper, #tblKardexMovimientos_wrapper {
    padding: 0;
}
#tblProductosKardex_wrapper .row:first-child, #tblKardexMovimientos_wrapper .row:first-child {
    padding: 18px 24px;
    background: linear-gradient(135deg, rgba(0, 75, 147, 0.01) 0%, rgba(70, 130, 180, 0.01) 100%);
    border-bottom: 1px solid rgba(0, 75, 147, 0.06);
    margin: 0;
}
#tblProductosKardex_wrapper .row:last-child, #tblKardexMovimientos_wrapper .row:last-child {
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
#tblProductosKardex th, #tblKardexMovimientos th {
    font-size: 11px !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.8px !important;
    color: #ffffff !important;
    background: linear-gradient(135deg, #004b93 0%, #174276 100%) !important;
    border-bottom: 2px solid rgba(0, 75, 147, 0.15) !important;
    padding: 14px 16px !important;
}
#tblProductosKardex td, #tblKardexMovimientos td {
    padding: 14px 16px !important;
    border-bottom: 1px solid rgba(0, 75, 147, 0.04) !important;
}
#tblProductosKardex tbody tr, #tblKardexMovimientos tbody tr {
    transition: all 0.2s ease !important;
}
#tblProductosKardex tbody tr:nth-child(even), #tblKardexMovimientos tbody tr:nth-child(even) {
    background-color: #f0f5fa !important;
}
#tblProductosKardex tbody tr:nth-child(odd), #tblKardexMovimientos tbody tr:nth-child(odd) {
    background-color: #ffffff !important;
}
#tblProductosKardex tbody tr:hover, #tblKardexMovimientos tbody tr:hover {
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
        <h4 class="fw-bold py-3 mb-4 text-primary"><span class="text-muted fw-light">SISTEMA DENTAL /</span> Inventario y Kardex</h4>

        <!-- Lista de Productos -->
        <div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
            <div class="card-header d-flex justify-content-between align-items-center bg-light border-bottom border-light py-3">
                <h5 class="m-0 text-primary fw-bold"><i class="ti ti-package me-1"></i> Control de Inventario y Kardex</h5>
                <button class="btn btn-primary px-3 shadow-sm d-flex align-items-center gap-1" type="button" onclick="frmProducto();" style="background-color: #004b93; border-color: #004b93; border-radius: 8px; height: 38px; font-size: 13.5px;">
                    <i class="ti ti-plus fs-5"></i> Nuevo Producto
                </button>
            </div>
            
            <div class="card-body p-4">
                <!-- Premium Info Bar -->
                <div class="row g-3 align-items-center mb-4 p-3 rounded" style="background: linear-gradient(135deg, rgba(0, 75, 147, 0.03) 0%, rgba(70, 130, 180, 0.02) 100%); border: 1px solid rgba(0, 75, 147, 0.08); margin: 0 1px;">
                    <div class="col-md-8 d-flex align-items-center gap-2">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; flex-shrink: 0; background-color: rgba(0, 75, 147, 0.1); color: #004b93;">
                            <i class="ti ti-package fs-5"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold text-dark" style="font-size: 13px;">Gestión de Insumos y Productos Clínicos</h6>
                            <small class="text-muted" style="font-size: 11px;">Monitoree el stock actual, registre entradas de compras y consulte el historial de movimientos (Kardex)</small>
                        </div>
                    </div>
                    <div class="col-md-4 d-flex justify-content-md-end justify-content-start align-items-center">
                        <span class="badge bg-label-success py-2 px-3 fw-semibold border-0 shadow-xs" style="font-size: 11.5px; border-radius: 6px;">
                            <i class="ti ti-shield-check me-1" style="font-size: 13px;"></i> Control de Stock Activo
                        </span>
                    </div>
                </div>

                <div class="table-responsive border rounded" style="border-color: rgba(0, 75, 147, 0.08) !important;">
                    <table class="table table-hover align-middle mb-0" id="tblProductosKardex" style="font-size: 13px; width: 100%;">
                        <thead>
                            <tr>
                                <th class="py-3 ps-3" style="width: 80px;">ID</th>
                                <th class="py-3">Producto</th>
                                <th class="py-3">Descripción</th>
                                <th class="py-3" style="width: 160px;">Precio y Stock</th>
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

        <!-- Modal de Registro de Producto -->
        <div id="nuevo_producto" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 18px;">
                    <div class="modal-header text-white p-4" style="background: linear-gradient(135deg, #004b93 0%, #174276 100%) !important; border-top-left-radius: 18px; border-top-right-radius: 18px; border-bottom: none;">
                        <h5 class="modal-title text-white fw-bold" id="title"><i class="ti ti-package me-1"></i> Registrar Producto</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="top: 24px; right: 24px; position: absolute;"></button>
                    </div>
                    <form method="POST" id="frmProducto" onsubmit="registrarProducto(event);">
                        <div class="modal-body p-4">
                            <input type="hidden" id="id" name="id">
                            
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-semibold text-dark mb-1" style="font-size: 12px;"><i class="ti ti-barcode me-1 text-primary"></i>Código de Producto</label>
                                    <input id="codigo" class="form-control border-light shadow-none" type="text" name="codigo" placeholder="Ej: P001" required style="font-size: 13px; height: 40px; border-radius: 6px;">
                                </div>
                                
                                <div class="col-12">
                                    <label class="form-label fw-semibold text-dark mb-1" style="font-size: 12px;"><i class="ti ti-package me-1 text-primary"></i>Nombre del Producto</label>
                                    <input id="nombre" class="form-control border-light shadow-none" type="text" name="nombre" placeholder="Ej: Cepillos de Ortodoncia" required style="font-size: 13px; height: 40px; border-radius: 6px;">
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-dark mb-1" style="font-size: 12px;"><i class="ti ti-currency-sol me-1 text-success"></i>Precio Venta (S/)</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border-light text-muted fw-bold" style="font-size: 13px;">S/</span>
                                        <input id="precio_venta" class="form-control border-light shadow-none fw-bold" type="number" step="0.01" name="precio_venta" placeholder="0.00" required style="font-size: 13px; height: 40px;">
                                    </div>
                                </div>

                                <div class="col-md-6" id="divStockInicial">
                                    <label class="form-label fw-semibold text-dark mb-1" style="font-size: 12px;"><i class="ti ti-stack me-1 text-info"></i>Stock Inicial</label>
                                    <input id="stock_inicial" class="form-control border-light shadow-none text-center fw-bold" type="number" name="stock_inicial" value="0" style="font-size: 13px; height: 40px; border-radius: 6px;">
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold text-dark mb-1" style="font-size: 12px;"><i class="ti ti-file-text me-1 text-info"></i>Descripción / Notas</label>
                                    <textarea id="descripcion" class="form-control border-light shadow-none" name="descripcion" placeholder="Indique detalles o uso clínico de este insumo..." style="height: 90px; font-size: 13px; border-radius: 6px;"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer px-4 py-3 border-top-0 bg-light" style="border-bottom-left-radius: 18px; border-bottom-right-radius: 18px;">
                            <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal" style="border-radius: 8px; font-size: 13px; height: 38px;">Cancelar</button>
                            <button type="submit" class="btn btn-primary px-4 shadow-sm" id="btnAccion" style="border-radius: 8px; background-color: #004b93; border-color: #004b93; font-size: 13px; height: 38px;"><i class="ti ti-device-floppy me-1"></i> Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal de Entrada de Stock (Kardex Entrada) -->
        <div id="entrada_stock" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 18px;">
                    <div class="modal-header text-white p-4" style="background: linear-gradient(135deg, #28c76f 0%, #159b50 100%) !important; border-top-left-radius: 18px; border-top-right-radius: 18px; border-bottom: none;">
                        <h5 class="modal-title text-white fw-bold"><i class="ti ti-circle-plus me-1"></i> Registrar Entrada de Stock</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="top: 24px; right: 24px; position: absolute;"></button>
                    </div>
                    <form method="POST" id="frmEntradaStock" onsubmit="guardarEntradaStock(event);">
                        <div class="modal-body p-4">
                            <input type="hidden" id="id_producto_entrada" name="id_producto_entrada">
                            
                            <div class="row g-3">
                                <div class="col-12 mb-1">
                                    <label class="form-label fw-bold text-success" style="font-size: 12.5px;"><i class="ti ti-package me-1"></i>Producto Seleccionado</label>
                                    <input id="nombre_producto_entrada" class="form-control border-light shadow-none fw-bold bg-white text-dark" type="text" readonly style="font-size: 14px; height: 40px; border-radius: 6px; border-color: rgba(40, 199, 111, 0.15) !important;">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-dark mb-1" style="font-size: 12px;"><i class="ti ti-plus me-1 text-success"></i>Cantidad a Ingresar</label>
                                    <input id="cantidad_entrada" class="form-control border-light shadow-none text-center fw-bold" type="number" name="cantidad_entrada" min="1" required style="font-size: 13px; height: 40px; border-radius: 6px;">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-dark mb-1" style="font-size: 12px;"><i class="ti ti-currency-sol me-1 text-success"></i>P. Unitario Compra (S/)</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border-light text-muted fw-bold" style="font-size: 13px;">S/</span>
                                        <input id="precio_compra_entrada" class="form-control border-light shadow-none fw-bold" type="number" step="0.01" name="precio_compra_entrada" required style="font-size: 13px; height: 40px;">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-dark mb-1" style="font-size: 12px;"><i class="ti ti-file-description me-1 text-primary"></i>Tipo de Documento</label>
                                    <select id="tipo_documento_entrada" name="tipo_documento_entrada" class="form-select border-light shadow-none" required style="font-size: 13px; height: 40px; border-radius: 6px;">
                                        <option value="Factura">Factura de Compra</option>
                                        <option value="Boleta">Boleta de Compra</option>
                                        <option value="Guia">Guía de Remisión</option>
                                        <option value="Ajuste">Ajuste de Inventario</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-dark mb-1" style="font-size: 12px;"><i class="ti ti-hash me-1 text-primary"></i>Nro. de Documento</label>
                                    <input id="numero_documento_entrada" class="form-control border-light shadow-none" type="text" name="numero_documento_entrada" placeholder="Ej: F001-00234" required style="font-size: 13px; height: 40px; border-radius: 6px;">
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold text-dark mb-1" style="font-size: 12px;"><i class="ti ti-message me-1 text-info"></i>Observación / Descripción</label>
                                    <textarea id="descripcion_entrada" class="form-control border-light shadow-none" name="descripcion_entrada" placeholder="Ej: Abastecimiento del distribuidor Dental Sac..." style="height: 90px; font-size: 13px; border-radius: 6px;"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer px-4 py-3 border-top-0 bg-light" style="border-bottom-left-radius: 18px; border-bottom-right-radius: 18px;">
                            <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal" style="border-radius: 8px; font-size: 13px; height: 38px;">Cancelar</button>
                            <button type="submit" class="btn btn-success px-4 shadow-sm" style="border-radius: 8px; background-color: #28c76f; border-color: #28c76f; font-size: 13px; height: 38px;"><i class="ti ti-circle-plus me-1"></i> Registrar Entrada</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal de Movimientos del Kardex -->
        <div id="modal_kardex" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 18px;">
                    <div class="modal-header text-white p-4" style="background: linear-gradient(135deg, #004b93 0%, #174276 100%) !important; border-top-left-radius: 18px; border-top-right-radius: 18px; border-bottom: none;">
                        <h5 class="modal-title text-white fw-bold" id="kardex_title"><i class="ti ti-report-analytics me-1"></i> Kardex Histórico de Movimientos</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="top: 24px; right: 24px; position: absolute;"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="p-3 rounded mb-4 d-flex align-items-center gap-3 border border-light" style="background: linear-gradient(135deg, rgba(0, 75, 147, 0.03) 0%, rgba(0, 75, 147, 0.01) 100%); border-color: rgba(0, 75, 147, 0.08) !important;">
                            <div class="rounded-circle d-flex align-items-center justify-content-center text-primary" style="width: 42px; height: 42px; background-color: rgba(0, 75, 147, 0.1);">
                                <i class="ti ti-package fs-4"></i>
                            </div>
                            <div>
                                <small class="d-block text-muted text-uppercase fw-semibold" style="font-size: 10px; letter-spacing: 0.5px;">Detalle del Producto</small>
                                <span class="d-block fw-bold text-dark fs-5" id="kardex_producto_nombre">Cargando producto...</span>
                            </div>
                        </div>
                        
                        <div class="table-responsive border rounded" style="border-color: rgba(0, 75, 147, 0.08) !important;">
                            <table class="table table-hover align-middle mb-0" id="tblKardexMovimientos" style="width: 100%; font-size: 12.5px;">
                                <thead>
                                    <tr>
                                        <th class="py-3 ps-3">Fecha / Hora</th>
                                        <th class="py-3" style="width: 110px;">Movimiento</th>
                                        <th class="py-3 text-center" style="width: 100px;">Cantidad</th>
                                        <th class="py-3 text-end" style="width: 120px;">P. Unitario</th>
                                        <th class="py-3" style="width: 130px;">Documento</th>
                                        <th class="py-3" style="width: 130px;">Nro. Doc</th>
                                        <th class="py-3 text-center" style="width: 110px;">Stock Ant.</th>
                                        <th class="py-3 text-center" style="width: 110px;">Stock Nuevo</th>
                                        <th class="py-3">Observación / Glosa</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white">
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer px-4 py-3 border-top-0 bg-light" style="border-bottom-left-radius: 18px; border-bottom-right-radius: 18px;">
                        <button type="button" class="btn btn-outline-secondary px-4 btn-sm" data-bs-dismiss="modal" style="border-radius: 8px; font-size: 13px; height: 36px;">Cerrar Historial</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include "Views/Templates/footer.php"; ?>
<script src="<?php echo base_url; ?>Assets/js/kardex.js?v=<?php echo time(); ?>"></script>
