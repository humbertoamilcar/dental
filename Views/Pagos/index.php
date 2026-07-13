<?php include "Views/Templates/header.php"; ?>

<style>
/* Modern premium styling for DataTables */
#tblPagos_wrapper {
    padding: 0;
}
#tblPagos_wrapper .row:first-child {
    padding: 18px 24px;
    background: linear-gradient(135deg, rgba(0, 75, 147, 0.01) 0%, rgba(70, 130, 180, 0.01) 100%);
    border-bottom: 1px solid rgba(0, 75, 147, 0.06);
    margin: 0;
}
#tblPagos_wrapper .row:last-child {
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
#tblPagos th {
    font-size: 11px !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.8px !important;
    color: #ffffff !important;
    background: linear-gradient(135deg, #004b93 0%, #174276 100%) !important;
    border-bottom: 2px solid rgba(0, 75, 147, 0.15) !important;
    padding: 14px 16px !important;
}
#tblPagos td {
    padding: 14px 16px !important;
    border-bottom: 1px solid rgba(0, 75, 147, 0.04) !important;
}
#tblPagos tbody tr {
    transition: all 0.2s ease !important;
}
#tblPagos tbody tr:nth-child(even) {
    background-color: #f0f5fa !important;
}
#tblPagos tbody tr:nth-child(odd) {
    background-color: #ffffff !important;
}
#tblPagos tbody tr:hover {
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

<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">SISTEMA DENTAL /</span> Módulo de Pagos</h4>

    <div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
        <div class="card-header d-flex justify-content-between align-items-center bg-light border-bottom border-light py-3">
            <h5 class="m-0 text-primary fw-bold"><i class="ti ti-wallet me-1"></i> Registro de Pagos e Invoices</h5>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-danger px-3 shadow-sm d-flex align-items-center gap-1" type="button" onclick="abrirModalReporte();" style="border-radius: 8px; border-color: rgba(220, 53, 69, 0.2); color: #dc3545; height: 38px; font-size: 13.5px;">
                    <i class="ti ti-file-text fs-5"></i> Imprimir Reporte
                </button>
                <button class="btn btn-primary px-3 shadow-sm d-flex align-items-center gap-1" type="button" onclick="frmPago();" style="background-color: #004b93; border-color: #004b93; border-radius: 8px; height: 38px; font-size: 13.5px;">
                    <i class="ti ti-plus fs-5"></i> Registrar Pago
                </button>
            </div>
        </div>
        
        <div class="card-body p-4">
            <!-- Premium Filter Bar -->
            <div class="row g-3 align-items-center mb-4 p-3 rounded" style="background: linear-gradient(135deg, rgba(0, 75, 147, 0.03) 0%, rgba(70, 130, 180, 0.02) 100%); border: 1px solid rgba(0, 75, 147, 0.08); margin: 0 1px;">
                <div class="col-md-4 d-flex align-items-center gap-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; flex-shrink: 0; background-color: rgba(0, 75, 147, 0.1); color: #004b93;">
                        <i class="ti ti-filter fs-5"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold text-dark" style="font-size: 13px;">Filtrar Transacciones</h6>
                        <small class="text-muted" style="font-size: 11px;">Busque cobros por fechas específicas</small>
                    </div>
                </div>
                <div class="col-md-8 d-flex justify-content-md-end justify-content-start align-items-center gap-2 flex-wrap">
                    <!-- Calendar input -->
                    <div class="d-flex align-items-center gap-2 me-2">
                        <label class="form-label mb-0 fw-semibold text-dark" style="font-size: 12px; white-space: nowrap;"><i class="ti ti-calendar me-1"></i>Fecha:</label>
                        <input type="date" id="filtro_fecha" class="form-control border-light shadow-none" style="max-width: 160px; font-size: 12.5px; height: 38px; border-radius: 6px;" value="<?php echo date('Y-m-d'); ?>" onchange="filtrarPorFecha();">
                    </div>
                    
                    <!-- View today button -->
                    <button class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1" onclick="filtrarHoy();" style="height: 38px; border-radius: 6px; padding: 0 14px; font-size: 12.5px; border-color: rgba(0, 75, 147, 0.2); color: #004b93;">
                        <i class="ti ti-calendar-event fs-5"></i> Hoy
                    </button>
                    
                    <!-- View all button -->
                    <button class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1" id="btn_ver_todos" onclick="filtrarTodos();" style="height: 38px; border-radius: 6px; padding: 0 14px; font-size: 12.5px; border-color: rgba(0, 75, 147, 0.2); color: #004b93;">
                        <i class="ti ti-layout-grid fs-5"></i> Ver Todos
                    </button>
                </div>
            </div>

            <div class="table-responsive border rounded" style="border-color: rgba(0, 75, 147, 0.08) !important;">
                <table class="table table-hover align-middle mb-0" id="tblPagos" style="font-size: 13px;">
                    <thead class="bg-light text-primary" style="border-bottom: 2px solid rgba(0, 75, 147, 0.1);">
                        <tr>
                            <th class="py-3 ps-3">Paciente</th>
                            <th class="py-3">Referencia</th>
                            <th class="py-3">Monto y Método</th>
                            <th class="py-3">Fecha</th>
                            <th class="py-3">Estado</th>
                            <th class="py-3 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white">
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Pago -->
<div class="modal fade" id="nuevo_pago" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px;">
            <div class="modal-header text-white p-4" style="background: linear-gradient(135deg, #28c76f 0%, #159b50 100%) !important; border-top-left-radius: 18px; border-top-right-radius: 18px; border-bottom: none;">
                <h5 class="modal-title text-white fw-bold" id="title"><i class="ti ti-currency-sol me-1"></i> Registrar Pago</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="top: 24px; right: 24px; position: absolute;"></button>
            </div>
            <form id="frmPago">
                <div class="modal-body p-4">
                    <input type="hidden" id="id" name="id">
                    <input type="hidden" id="id_cita" name="id_cita" value="">
                    <input type="hidden" id="productos_seleccionados" name="productos_seleccionados" value="[]">
                    <input type="hidden" id="servicios_seleccionados" name="servicios_seleccionados" value="[]">
                    
                    <div class="row g-4">
                        <!-- PANEL IZQUIERDO (4 columnas): Detalles del Cobro y Totalizadores -->
                        <div class="col-lg-4 border-end pe-lg-4" style="border-right: 1px dashed rgba(40, 199, 111, 0.15) !important;">
                            <div class="p-3 rounded mb-3" style="background: linear-gradient(135deg, rgba(40, 199, 111, 0.04) 0%, rgba(40, 199, 111, 0.01) 100%); border: 1px solid rgba(40, 199, 111, 0.1);">
                                <h6 class="fw-bold text-success mb-3 d-flex align-items-center gap-2">
                                    <i class="ti ti-receipt fs-5"></i> Información del Cobro
                                </h6>
                                <div class="row g-2.5">
                                    <div class="col-12">
                                        <label class="form-label fw-semibold text-dark mb-1" style="font-size: 11.5px;">Paciente</label>
                                        <select id="id_paciente" name="id_paciente" class="form-select select2" required onchange="cargarCitas(this.value)" style="font-size: 12.5px;">
                                            <option value="">Seleccione...</option>
                                            <?php foreach ($data['pacientes'] as $pac) { ?>
                                                <option value="<?php echo $pac['id']; ?>"><?php echo $pac['nombres'] . ' ' . $pac['apellidos']; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label fw-semibold text-dark mb-1" style="font-size: 11.5px;">Tipo Documento</label>
                                        <select id="tipo_documento" name="tipo_documento" class="form-select border-light shadow-none" style="font-size: 12.5px;">
                                            <option value="Ticket">Ticket de Cobro</option>
                                            <option value="Boleta">Boleta de Venta</option>
                                            <option value="Factura">Factura</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold text-dark mb-1" style="font-size: 11.5px;">Nro. Documento</label>
                                        <input type="text" id="num_documento" name="num_documento" class="form-control border-light shadow-none" placeholder="Ej: B001-00234" style="font-size: 12.5px;">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold text-dark mb-1" style="font-size: 11.5px;">Método de Pago</label>
                                        <select id="metodo_pago" name="metodo_pago" class="form-select border-light shadow-none" style="font-size: 12.5px;">
                                            <option value="Efectivo">Efectivo</option>
                                            <option value="Tarjeta">Tarjeta</option>
                                            <option value="Transferencia">Transferencia</option>
                                            <option value="Otro">Otro</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold text-dark mb-1" style="font-size: 11.5px;">Fecha de Pago</label>
                                        <input type="datetime-local" id="fecha_pago" name="fecha_pago" class="form-control border-light shadow-none" required style="font-size: 12.5px;">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold text-dark mb-1" style="font-size: 11.5px;">Estado del Pago</label>
                                        <select id="estado" name="estado" class="form-select border-light shadow-none" style="font-size: 12.5px;">
                                            <option value="Completado">Completado</option>
                                            <option value="Pendiente">Pendiente</option>
                                            <option value="Anulado">Anulado</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Montos e Invoicing box -->
                            <div class="p-3 rounded" style="background: linear-gradient(135deg, rgba(0, 75, 147, 0.05) 0%, rgba(0, 75, 147, 0.01) 100%); border: 1px solid rgba(0, 75, 147, 0.12);">
                                <h6 class="fw-bold text-primary mb-3 d-flex align-items-center gap-2">
                                    <i class="ti ti-wallet fs-5"></i> Resumen de Caja
                                </h6>
                                <div class="col-12 mb-3">
                                    <label class="form-label fw-semibold text-dark mb-1" style="font-size: 11.5px;" for="monto_servicio">Monto Adicional Libre (S/)</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border-light text-muted" style="font-size: 12px; font-weight: bold;">S/</span>
                                        <input type="number" step="0.01" id="monto_servicio" name="monto_servicio" class="form-control border-light shadow-none fw-bold" value="0.00" oninput="calcularTotalCobro();" style="font-size: 13px;">
                                    </div>
                                </div>
                                <div class="col-12 text-center py-3 px-3 rounded shadow-sm" style="background: linear-gradient(135deg, #004b93 0%, #1a73e8 100%); border: 1px solid rgba(0, 75, 147, 0.15);">
                                    <label class="d-block text-white-50 text-uppercase fw-bold mb-1" style="font-size: 10px; letter-spacing: 0.8px;">Total General a Cobrar</label>
                                    <div class="d-flex align-items-center justify-content-center text-white">
                                        <span class="fs-4 fw-bold me-1" style="opacity: 0.95;">S/</span>
                                        <input type="number" step="0.01" id="monto" name="monto" class="form-control border-0 p-0 text-center fw-bold text-white fs-2 shadow-none" readonly value="0.00" style="background: transparent; max-width: 170px; height: auto;">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- PANEL DERECHO (8 columnas): Adición de Servicios y Productos -->
                        <div class="col-lg-8 d-flex flex-column gap-4">
                            <!-- Sección Servicios Clínicos -->
                            <div>
                                <h6 class="fw-bold text-primary mb-2.5 d-flex align-items-center gap-2">
                                    <i class="ti ti-stethoscope fs-5"></i> 1. Servicios Clínicos Realizados
                                </h6>
                                <div class="card border border-light p-2.5 bg-light mb-3 shadow-none" style="border-radius: 8px;">
                                    <div class="row g-2 align-items-end">
                                        <div class="col-md-7">
                                            <label class="form-label text-dark fw-semibold" style="font-size: 11px;" for="select_servicio">Seleccionar Servicio</label>
                                            <select id="select_servicio" class="form-select border-0 shadow-none" onchange="actualizarPrecioServicio();" style="font-size: 12px; background-color: #fff;">
                                                <option value="">Seleccione un servicio...</option>
                                                <?php foreach ($data['servicios'] as $svc) { ?>
                                                    <option value="<?php echo $svc['id']; ?>" data-precio="<?php echo $svc['monto']; ?>">
                                                        <?php echo $svc['servicio'] . ' (S/ ' . number_format($svc['monto'], 2) . ')'; ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        <div class="col-md-1.5 col-sm-4">
                                            <label class="form-label text-dark fw-semibold" style="font-size: 11px;" for="cant_servicio">Cant.</label>
                                            <input type="number" id="cant_servicio" class="form-control border-0 text-center fw-bold shadow-none" min="1" value="1" style="font-size: 12px; background-color: #fff;">
                                        </div>
                                        <div class="col-md-2 col-sm-4">
                                            <label class="form-label text-dark fw-semibold" style="font-size: 11px;">Precio</label>
                                            <input type="text" id="precio_servicio_disp" class="form-control border-0 text-center fw-bold text-primary bg-white shadow-none" readonly value="0.00" style="font-size: 12px;">
                                        </div>
                                        <div class="col-md-1.5 col-sm-4">
                                            <button type="button" class="btn btn-primary w-100 p-2 shadow-sm d-flex align-items-center justify-content-center gap-1" onclick="agregarServicioCobro();" style="font-size: 12px; background-color: #004b93; border-color: #004b93; border-radius: 6px;">
                                                <i class="ti ti-plus" style="font-size: 13px;"></i> <span class="d-md-none d-lg-inline">Añadir</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="table-responsive border rounded" style="border-color: rgba(0, 75, 147, 0.08) !important;">
                                    <table class="table table-hover align-middle mb-0" id="tblServiciosCobro" style="font-size: 12px;">
                                        <thead class="bg-light text-primary" style="border-bottom: 2px solid rgba(0, 75, 147, 0.1);">
                                            <tr>
                                                <th class="py-2.5 ps-3">Servicio</th>
                                                <th class="py-2.5 text-center" style="width: 80px;">Cant.</th>
                                                <th class="py-2.5 text-end" style="width: 100px;">P. Unit.</th>
                                                <th class="py-2.5 text-end fw-bold text-primary" style="width: 110px;">Subtotal</th>
                                                <th class="py-2.5 text-center" style="width: 70px;">Quitar</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbodyServiciosCobro" class="bg-white">
                                            <tr><td colspan="5" class="text-center text-muted py-3">Ningún servicio añadido</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Sección Productos Inventario -->
                            <div>
                                <h6 class="fw-bold text-success mb-2.5 d-flex align-items-center gap-2">
                                    <i class="ti ti-shopping-cart fs-5"></i> 2. Productos e Insumos Entregados
                                </h6>
                                <div class="card border border-light p-2.5 bg-light mb-3 shadow-none" style="border-radius: 8px;">
                                    <div class="row g-2 align-items-end">
                                        <div class="col-md-7">
                                            <label class="form-label text-dark fw-semibold" style="font-size: 11px;" for="select_producto">Anexar Producto</label>
                                            <select id="select_producto" class="form-select border-0 shadow-none" onchange="actualizarPrecioStock();" style="font-size: 12px; background-color: #fff;">
                                                <option value="">Seleccione un producto...</option>
                                                <?php foreach ($data['productos'] as $prod) { ?>
                                                    <option value="<?php echo $prod['id']; ?>" data-codigo="<?php echo $prod['codigo']; ?>" data-precio="<?php echo $prod['precio_venta']; ?>" data-stock="<?php echo $prod['stock_actual']; ?>">
                                                        <?php echo $prod['nombre'] . ' (Stock: ' . $prod['stock_actual'] . ')'; ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        <div class="col-md-1.5 col-sm-4">
                                            <label class="form-label text-dark fw-semibold" style="font-size: 11px;" for="cant_producto">Cant. (<span id="lbl_stock_disp" class="fw-bold text-success">0</span>)</label>
                                            <input type="number" id="cant_producto" class="form-control border-0 text-center fw-bold shadow-none" min="1" value="1" style="font-size: 12px; background-color: #fff;">
                                        </div>
                                        <div class="col-md-2 col-sm-4">
                                            <label class="form-label text-dark fw-semibold" style="font-size: 11px;">Precio Unit.</label>
                                            <input type="text" id="precio_producto_disp" class="form-control border-0 text-center fw-bold text-success bg-white shadow-none" readonly value="0.00" style="font-size: 12px;">
                                        </div>
                                        <div class="col-md-1.5 col-sm-4">
                                            <button type="button" class="btn btn-success w-100 p-2 shadow-sm d-flex align-items-center justify-content-center gap-1" onclick="agregarProductoCobro();" style="font-size: 12px; background-color: #28c76f; border-color: #28c76f; border-radius: 6px;">
                                                <i class="ti ti-plus" style="font-size: 13px;"></i> <span class="d-md-none d-lg-inline">Añadir</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="table-responsive border rounded" style="border-color: rgba(40, 199, 111, 0.08) !important;">
                                    <table class="table table-hover align-middle mb-0" id="tblProductosCobro" style="font-size: 12px;">
                                        <thead class="bg-light text-success" style="border-bottom: 2px solid rgba(40, 199, 111, 0.1);">
                                            <tr>
                                                <th class="py-2.5 ps-3">Producto</th>
                                                <th class="py-2.5 text-center" style="width: 80px;">Cant.</th>
                                                <th class="py-2.5 text-end" style="width: 100px;">P. Unit.</th>
                                                <th class="py-2.5 text-end fw-bold text-success" style="width: 110px;">Subtotal</th>
                                                <th class="py-2.5 text-center" style="width: 70px;">Quitar</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbodyProductosCobro" class="bg-white">
                                            <tr><td colspan="5" class="text-center text-muted py-3">Ningún producto anexado a la venta</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3 border-top-0 bg-light" style="border-bottom-left-radius: 18px; border-bottom-right-radius: 18px;">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal" style="border-radius: 8px;">Cerrar</button>
                    <button type="button" class="btn btn-success px-4 shadow-sm" onclick="registrarPago(event);" id="btnAccion" style="border-radius: 8px; background-color: #28c76f; border-color: #28c76f;"><i class="ti ti-device-floppy me-1"></i> Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const citasDisponibles = <?php echo json_encode($data['citas']); ?>;
function cargarCitas(id_paciente) {
    const selectCita = document.getElementById('id_cita');
    if (!selectCita || selectCita.tagName !== 'SELECT') return;
    selectCita.innerHTML = '<option value="">Pago General</option>';
    if(id_paciente) {
        citasDisponibles.forEach(c => {
            if(c.id_paciente == id_paciente) {
                selectCita.innerHTML += `<option value="${c.id}">${c.fecha} - ${c.motivo}</option>`;
            }
        });
    }
    // Notificar a Select2 del cambio
    if (window.jQuery && $.fn.select2) {
        $(selectCita).trigger('change');
    }
}
</script>

<!-- Modal Reporte por Fechas -->
<div class="modal fade" id="modalReporte" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 420px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header text-white p-4" style="background: linear-gradient(135deg, #e05e5e 0%, #dc3545 100%) !important; border-top-left-radius: 16px; border-top-right-radius: 16px; border-bottom: none;">
                <h5 class="modal-title text-white fw-bold"><i class="ti ti-printer me-1"></i> Reporte de Pagos</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="top: 24px; right: 24px; position: absolute;"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold text-dark mb-1" style="font-size: 12.5px;">Fecha Desde</label>
                        <input type="date" id="reporte_desde" class="form-control border-light shadow-none" value="<?php echo date('Y-m-d'); ?>" style="font-size: 13px; height: 38px; border-radius: 6px;">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold text-dark mb-1" style="font-size: 12.5px;">Fecha Hasta</label>
                        <input type="date" id="reporte_hasta" class="form-control border-light shadow-none" value="<?php echo date('Y-m-d'); ?>" style="font-size: 13px; height: 38px; border-radius: 6px;">
                    </div>
                </div>
            </div>
            <div class="modal-footer px-4 py-3 border-top-0 bg-light" style="border-bottom-left-radius: 16px; border-bottom-right-radius: 16px;">
                <button type="button" class="btn btn-outline-secondary px-4 btn-sm" data-bs-dismiss="modal" style="border-radius: 8px;">Cerrar</button>
                <button type="button" class="btn btn-danger px-4 shadow-sm btn-sm text-white" onclick="generarReportePDF();" style="border-radius: 8px; background-color: #dc3545; border-color: #dc3545;"><i class="ti ti-printer me-1"></i> Generar PDF</button>
            </div>
        </div>
    </div>
</div>

<?php include "Views/Templates/footer.php"; ?>
<script src="<?php echo base_url; ?>Assets/js/pagos.js?v=<?php echo time(); ?>"></script>
