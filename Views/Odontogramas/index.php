<?php include "Views/Templates/header.php"; ?>
<script>
    // Variables dinámicas de precios de servicios desde la Base de Datos
    window.preciosTratamiento = {};
    <?php foreach ($data['servicios'] as $srv) { ?>
        window.preciosTratamiento[<?php echo $srv['id']; ?>] = {
            nombre: '<?php echo addslashes($srv['servicio']); ?>',
            precio: <?php echo $srv['monto']; ?>
        };
    <?php } ?>
</script>

<style>
    /* ===== RAYOS X (OBSIDIAN DIAGNOSTICS) ===== */
    .rayosx-card {
        border: none !important;
        border-radius: 16px !important;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.04) !important;
    }

    .rayosx-drop-area {
        border: 2px dashed rgba(0, 75, 147, 0.2) !important;
        border-radius: 14px !important;
        padding: 40px 30px !important;
        text-align: center;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        background: rgba(0, 75, 147, 0.01);
    }

    .rayosx-drop-area:hover, .rayosx-drop-area.dragover {
        border-color: #004b93 !important;
        background: rgba(0, 75, 147, 0.04) !important;
        box-shadow: inset 0 0 10px rgba(0, 75, 147, 0.01);
    }

    .rayosx-gallery {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-top: 24px;
        justify-content: center;
        align-items: flex-start;
    }

    .rayosx-item {
        position: relative;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        background: #0f172a;
        width: 200px;
        height: 200px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border: 2px solid #ffffff;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .rayosx-item:hover {
        transform: translateY(-4px) scale(1.02);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        border-color: #004b93;
    }

    .rayosx-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.4s;
        opacity: 0.9;
    }

    .rayosx-item:hover img {
        transform: scale(1.08);
        opacity: 1;
    }

    .rayosx-item .btn-del-rx {
        position: absolute;
        top: 8px;
        right: 8px;
        background: rgba(239, 68, 68, 0.95);
        border: none;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        color: #fff;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        opacity: 0;
        transform: scale(0.8);
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 10px rgba(239, 68, 68, 0.3);
        z-index: 5;
    }

    .rayosx-item:hover .btn-del-rx {
        opacity: 1;
        transform: scale(1);
    }

    .rayosx-item .btn-del-rx:hover {
        background: #ef4444;
        transform: scale(1.1);
    }

    .rayosx-item .rx-fecha {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(15, 23, 42, 0.95) 0%, rgba(15, 23, 42, 0) 100%);
        color: #fff;
        font-size: 11px;
        padding: 14px 8px 6px 8px;
        font-weight: 500;
        text-align: center;
    }

    /* ===== ODONTOGRAMA SVG (CLINICAL GLOW) ===== */
    .desabilitado {
        fill: #f8fafc !important;
        stroke: #e2e8f0 !important;
        stroke-width: 1px !important;
        opacity: 0.45;
        pointer-events: none;
    }

    /* Corona - Sapphire Blue Outline */
    .marcadoAzul {
        fill: none !important;
        stroke: #004b93 !important;
        stroke-width: 4px !important;
        opacity: 1 !important;
    }

    /* Sellante - Emerald Green */
    .marcadoVerde {
        fill: rgba(40, 199, 111, 0.18) !important;
        stroke: #28c76f !important;
        stroke-width: 1.5px !important;
    }

    /* Implante - Purple */
    .marcadoMorado {
        fill: rgba(155, 93, 229, 0.18) !important;
        stroke: #9b5de5 !important;
        stroke-width: 1.5px !important;
        opacity: 1 !important;
    }

    /* Resina - warm copper bronze */
    .marcadoMarron {
        fill: rgba(167, 90, 40, 0.18) !important;
        stroke: #a75a28 !important;
        stroke-width: 1.5px !important;
    }

    /* Caries - Amber Gold */
    .marcadoAmarillo {
        fill: rgba(255, 193, 7, 0.25) !important;
        stroke: #ffb300 !important;
        stroke-width: 1.5px !important;
    }

    /* Amalgama - Crimson Red */
    .marcadoRojo {
        fill: rgba(234, 84, 85, 0.2) !important;
        stroke: #ea5455 !important;
        stroke-width: 1.5px !important;
    }

    /* Endodoncia - Coral Orange */
    .marcadoNaranja {
        fill: rgba(253, 126, 20, 0.18) !important;
        stroke: #fd7e14 !important;
        stroke-width: 1.5px !important;
        opacity: 1 !important;
    }

    /* Ausente - Tomato Crimson Cross */
    .marcadoTomate {
        fill: #ea5455 !important;
        stroke: none !important;
        opacity: 1 !important;
    }

    /* Hide standard white tooth faces when a special full-tooth treatment is loaded/active */
    svg:has(.marcadoAzul) .diente,
    svg:has(.marcadoTomate) .diente,
    svg:has(.marcadoMorado) .diente,
    svg:has(.marcadoNaranja) .diente {
        fill-opacity: 0 !important;
    }

    .diente {
        fill: #ffffff !important;
        fill-opacity: 1 !important;
        stroke: #cbd5e1 !important;
        stroke-width: 1.2px !important;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .diente:hover {
        fill: #e0f2fe !important;
        stroke: #0284c7 !important;
    }

    .ausente {
        fill: none;
        opacity: 0;
    }

    .corona {
        fill: none;
        opacity: 0;
    }

    .endodoncia {
        fill: none;
        opacity: 0;
    }

    .implante {
        fill: none;
        opacity: 0;
    }

    /* Layout del Odontograma (Continuous Arch Layout) */
    .odontograma-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 2px !important; /* Extremely compressed vertical gap */
        overflow-x: auto;
        padding: 2px !important;
    }

    .odontograma-row {
        display: flex;
        justify-content: center;
        gap: 0 !important; /* Zero gaps between tooth containers */
    }

    .tooth-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        font-size: 11px;
        font-weight: 700;
        background: #ffffff;
        margin: 0 !important;
        padding: 3px 1px !important; /* Extremely compressed padding */
        border: 1px solid #e2e8f0 !important;
        border-right: none !important; /* Avoid double borders between teeth */
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Add border-right only to the last tooth in each row */
    .odontograma-row .tooth-container:last-child {
        border-right: 1px solid #e2e8f0 !important;
        border-top-right-radius: 8px !important;
        border-bottom-right-radius: 8px !important;
    }

    /* Add border-left radius to the first tooth in each row */
    .odontograma-row .tooth-container:first-child {
        border-top-left-radius: 8px !important;
        border-bottom-left-radius: 8px !important;
    }

    .tooth-container:hover {
        background-color: #f8fafc !important;
        border-color: #004b93 !important;
        z-index: 2; /* Make sure borders overlap beautifully */
        box-shadow: 0 0 10px rgba(0, 75, 147, 0.12) !important;
    }

    /* Custom Select2 Premium Overrides */
    .select2-container--default .select2-selection--single {
        height: 42px !important;
        border: 1px solid rgba(0, 75, 147, 0.2) !important;
        border-radius: 8px !important;
        padding-top: 6px !important;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1) !important;
        background-color: #ffffff !important;
        box-shadow: inset 0 1px 2px rgba(0,0,0,0.02) !important;
    }
    
    .select2-container--default .select2-selection--single:hover {
        border-color: #004b93 !important;
        box-shadow: 0 4px 10px rgba(0, 75, 147, 0.05) !important;
    }
    
    .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #004b93 !important;
        box-shadow: 0 0 0 3px rgba(0, 75, 147, 0.12) !important;
    }
    
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
        right: 8px !important;
    }
    
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding-left: 12px !important;
        line-height: 28px !important;
    }
    
    .select2-dropdown {
        border: 1px solid #004b93 !important;
        border-radius: 8px !important;
        box-shadow: 0 8px 24px rgba(0, 75, 147, 0.12) !important;
        overflow: hidden !important;
        margin-top: 4px !important;
        z-index: 9999 !important;
    }
    
    .select2-search--dropdown .select2-search__field {
        border: 1px solid rgba(0, 75, 147, 0.15) !important;
        border-radius: 6px !important;
        padding: 6px 10px !important;
    }
    
    .select2-search--dropdown .select2-search__field:focus {
        border-color: #004b93 !important;
        box-shadow: 0 0 0 3px rgba(0, 75, 147, 0.08) !important;
        outline: none !important;
    }
    
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: rgba(0, 75, 147, 0.05) !important;
        color: #004b93 !important;
    }
    
    .select2-results__option {
        padding: 8px 12px !important;
        transition: background-color 0.15s ease !important;
    }

    /* ===== ESTILOS DE PALETA DE TRATAMIENTO PREMIUM ===== */
    .treatment-card {
        border-color: #e2e8f0 !important;
        border-radius: 12px !important;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        background-color: #ffffff;
        min-width: 140px;
    }
    
    .treatment-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.05) !important;
    }
    
    /* Specific soft gradient overlays and shadows for active treatment cards */
    .treatment-card.active[value="1"] {
        background-color: rgba(234, 84, 85, 0.06) !important;
        border-color: #ea5455 !important;
        box-shadow: 0 4px 12px rgba(234, 84, 85, 0.15) !important;
        transform: translateY(-2px);
    }
    .treatment-card.active[value="2"] {
        background-color: rgba(255, 193, 7, 0.06) !important;
        border-color: #ffc107 !important;
        box-shadow: 0 4px 12px rgba(255, 193, 7, 0.15) !important;
        transform: translateY(-2px);
    }
    .treatment-card.active[value="3"] {
        background-color: rgba(253, 126, 20, 0.06) !important;
        border-color: #fd7e14 !important;
        box-shadow: 0 4px 12px rgba(253, 126, 20, 0.15) !important;
        transform: translateY(-2px);
    }
    .treatment-card.active[value="4"] {
        background-color: rgba(240, 98, 146, 0.06) !important;
        border-color: #f06292 !important;
        box-shadow: 0 4px 12px rgba(240, 98, 146, 0.15) !important;
        transform: translateY(-2px);
    }
    .treatment-card.active[value="5"] {
        background-color: rgba(167, 90, 40, 0.06) !important;
        border-color: #a75a28 !important;
        box-shadow: 0 4px 12px rgba(167, 90, 40, 0.15) !important;
        transform: translateY(-2px);
    }
    .treatment-card.active[value="6"] {
        background-color: rgba(155, 93, 229, 0.06) !important;
        border-color: #9b5de5 !important;
        box-shadow: 0 4px 12px rgba(155, 93, 229, 0.15) !important;
        transform: translateY(-2px);
    }
    .treatment-card.active[value="7"] {
        background-color: rgba(40, 199, 111, 0.06) !important;
        border-color: #28c76f !important;
        box-shadow: 0 4px 12px rgba(40, 199, 111, 0.15) !important;
        transform: translateY(-2px);
    }
    .treatment-card.active[value="8"] {
        background-color: rgba(0, 75, 147, 0.06) !important;
        border-color: #004b93 !important;
        box-shadow: 0 4px 12px rgba(0, 75, 147, 0.15) !important;
        transform: translateY(-2px);
    }
    .treatment-card.active[value="9"] {
        background-color: rgba(75, 85, 99, 0.06) !important;
        border-color: #4b5563 !important;
        box-shadow: 0 4px 12px rgba(75, 85, 99, 0.15) !important;
        transform: translateY(-2px);
    }

    .color-palette {
        cursor: pointer;
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">SISTEMA DENTAL /</span> Odontograma Avanzado</h4>

    <!-- 4 Cajas Métricas con Colores Tenues -->
    <div class="row g-3 mb-4">
        <!-- Caja 1: Paciente -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm" style="border-radius: 16px; border-left: 5px solid #004b93 !important; background: linear-gradient(135deg, rgba(0, 75, 147, 0.03) 0%, rgba(70, 130, 180, 0.03) 100%);">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div style="min-width: 0; flex: 1;">
                        <span class="d-block text-muted mb-1" style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Paciente Activo</span>
                        <h6 class="mb-0 fw-bold text-dark" id="stat_paciente_nombre" style="font-size: 14px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Ninguno seleccionado</h6>
                        <small class="text-muted" id="stat_paciente_dni" style="font-size: 11px;">DNI: —</small>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center ms-2" style="width: 44px; height: 44px; background: rgba(0, 75, 147, 0.1); color: #004b93; flex-shrink: 0;">
                        <i class="ti ti-user fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- Caja 2: Dentición -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm" style="border-radius: 16px; border-left: 5px solid #ff9f43 !important; background: linear-gradient(135deg, rgba(255, 159, 67, 0.03) 0%, rgba(255, 192, 133, 0.03) 100%);">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="d-block text-muted mb-1" style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Dentición</span>
                        <h6 class="mb-0 fw-bold text-dark" id="stat_denticion_tipo" style="font-size: 14px;">Permanente</h6>
                        <small class="text-muted" id="stat_denticion_detalles" style="font-size: 11px;">32 dientes activos</small>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: rgba(255, 159, 67, 0.1); color: #ff9f43; flex-shrink: 0;">
                        <i class="ti ti-activity fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- Caja 3: Presupuesto -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm" style="border-radius: 16px; border-left: 5px solid #28c76f !important; background: linear-gradient(135deg, rgba(40, 199, 111, 0.03) 0%, rgba(92, 225, 150, 0.03) 100%);">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="d-block text-muted mb-1" style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Presupuesto Total</span>
                        <h6 class="mb-0 fw-bold text-dark" id="stat_presupuesto_total" style="font-size: 14px;">S/ 0.00</h6>
                        <small class="text-muted" id="stat_presupuesto_fecha" style="font-size: 11px;">Proforma inicial</small>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: rgba(40, 199, 111, 0.1); color: #28c76f; flex-shrink: 0;">
                        <i class="ti ti-file-analytics fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- Caja 4: Saldo Pendiente -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm" style="border-radius: 16px; border-left: 5px solid #ea5455 !important; background: linear-gradient(135deg, rgba(234, 84, 85, 0.03) 0%, rgba(234, 132, 132, 0.03) 100%);">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="d-block text-muted mb-1" style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Saldo Pendiente</span>
                        <h6 class="mb-0 fw-bold text-danger" id="stat_saldo_pendiente" style="font-size: 14px;">S/ 0.00</h6>
                        <small class="text-muted" id="stat_pagado_total" style="font-size: 11px;">Total Pagado: S/ 0.00</small>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: rgba(234, 84, 85, 0.1); color: #ea5455; flex-shrink: 0;">
                        <i class="ti ti-wallet fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Panel Superior: Control del Odontograma -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
                <div class="card-header d-flex justify-content-between align-items-center bg-light border-bottom border-light py-3">
                    <h5 class="m-0 text-primary fw-bold"><i class="ti ti-settings me-1"></i> Control del Odontograma</h5>
                </div>
                <div class="card-body">
                    <div class="row g-4 align-items-stretch">
                        <!-- Columna Izquierda: Paciente -->
                        <div class="col-md-7 d-flex flex-column gap-3">
                            <div>
                                <label for="id_paciente" class="form-label fw-bold"><i class="ti ti-user-check me-1"></i> 1. Seleccionar Paciente</label>
                                <select id="id_paciente" class="form-select select2">
                                    <option value="">Seleccione...</option>
                                    <?php foreach ($data['pacientes'] as $pac) {
                                        $edad = 'No registrada';
                                        if (!empty($pac['fecha_nacimiento']) && $pac['fecha_nacimiento'] !== '0000-00-00') {
                                            $fn  = new DateTime($pac['fecha_nacimiento']);
                                            $hoy = new DateTime();
                                            $diff = $hoy->diff($fn);
                                            $edad = $diff->y . ' años';
                                        }
                                    ?>
                                        <option value="<?php echo $pac['id']; ?>" 
                                                data-dni="<?php echo $pac['dni']; ?>" 
                                                data-nombre="<?php echo htmlspecialchars($pac['nombres'] . ' ' . $pac['apellidos'], ENT_QUOTES, 'UTF-8'); ?>" 
                                                data-edad="<?php echo $edad; ?>">
                                            <?php echo $pac['dni'] . ' - ' . $pac['nombres'] . ' ' . $pac['apellidos'] . ' (' . $edad . ')'; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <!-- Info del Paciente (oculta hasta seleccionar) -->
                            <div id="infoPacientePanel" style="display:none">
                                <div class="p-2.5 rounded border shadow-sm"
                                    style="background:linear-gradient(135deg, rgba(0, 75, 147, 0.04) 0%, rgba(70, 130, 180, 0.04) 100%); border-color:#004b93!important">
                                    <div class="d-flex align-items-center gap-3">
                                        <div style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,#004b93,#4682b4);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                            <i class="ti ti-user" style="font-size:1.1rem;color:#fff"></i>
                                        </div>
                                        <div style="min-width: 0; flex: 1;">
                                            <p class="mb-0 text-muted" style="font-size:9.5px;text-transform:uppercase;letter-spacing:.5px">Paciente Seleccionado</p>
                                            <h6 class="mb-0 fw-bold text-dark" id="ip_nombre" style="font-size:14px; line-height: 1.3; margin: 1px 0;">—</h6>
                                            <div class="d-flex align-items-center gap-2 flex-wrap" style="line-height: 1;">
                                                <small class="text-muted" id="ip_dni" style="font-size:11px; font-weight: 500;">DNI: —</small>
                                                <span class="text-muted" style="font-size:10px;">•</span>
                                                <small class="text-muted" style="font-size:11px; font-weight: 500;">Edad: <span class="fw-bold text-primary" id="ip_edad">—</span></small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-2 pt-2 border-top" style="border-top: 1px dashed rgba(0, 75, 147, 0.15) !important;">
                                        <p class="mb-1 text-muted" style="font-size:10px; font-weight:600; text-transform:uppercase;"><i class="ti ti-notes-medical me-1 text-primary"></i>Observaciones / Historial</p>
                                        <div class="p-2 bg-white rounded border" id="ip_historial" style="font-size:11.5px; max-height:45px; overflow-y:auto; border-color: rgba(0, 75, 147, 0.1) !important;">—</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Columna Derecha: Dentición y Botones -->
                        <div class="col-md-5 d-flex flex-column gap-4 justify-content-between">
                            <!-- Tipo de Dentición (Segmented Buttons Control) -->
                            <div>
                                <label class="form-label fw-bold mb-2"><i class="ti ti-activity me-1"></i> 2. Tipo de Dentición</label>
                                <div class="btn-group w-100" role="group" aria-label="Tipo de Dentición">
                                    <input type="radio" class="btn-check" name="tipo_denticion" id="Permanente" value="1" checked>
                                    <label class="btn btn-outline-primary" for="Permanente" style="border-radius: 8px 0 0 8px; border-color: rgba(0, 75, 147, 0.2);"><i class="ti ti-crown me-1"></i> Permanente</label>

                                    <input type="radio" class="btn-check" name="tipo_denticion" id="Decidua" value="2">
                                    <label class="btn btn-outline-primary" for="Decidua" style="border-color: rgba(0, 75, 147, 0.2);"><i class="ti ti-mood-smile me-1"></i> Decidua</label>

                                    <input type="radio" class="btn-check" name="tipo_denticion" id="Mixta" value="3">
                                    <label class="btn btn-outline-primary" for="Mixta" style="border-radius: 0 8px 8px 0; border-color: rgba(0, 75, 147, 0.2);"><i class="ti ti-arrows-left-right me-1"></i> Mixta</label>
                                </div>
                            </div>

                            <!-- Botones de Acción -->
                            <div class="mt-auto pt-3">
                                <label class="form-label fw-bold mb-2"><i class="ti ti-adjustments-horizontal me-1"></i> 3. Acciones Clínicas</label>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <button class="btn btn-primary w-100 py-2 shadow-sm" id="btnGuardar"
                                            onclick="guardarOdontograma()" disabled style="background-color: #004b93; border-color: #004b93; border-radius: 8px;">
                                            <i class="ti ti-device-floppy me-1"></i> Guardar
                                        </button>
                                    </div>
                                    <div class="col-6">
                                        <button class="btn btn-warning w-100 py-2 shadow-sm text-dark" id="btnProforma" onclick="analizarProforma()"
                                            disabled style="border-radius: 8px;">
                                            <i class="ti ti-report-medical me-1"></i> Proforma
                                        </button>
                                    </div>
                                    <div class="col-6">
                                        <button class="btn btn-success w-100 py-2 shadow-sm" id="btnPagos" onclick="abrirModalPago()"
                                            disabled style="border-radius: 8px; background-color: #28c76f; border-color: #28c76f;">
                                            <i class="ti ti-cash me-1"></i> Pagos
                                        </button>
                                    </div>
                                    <div class="col-6">
                                        <button class="btn btn-outline-secondary w-100 py-2" id="btnLimpiar"
                                            onclick="limpiarOdontograma()" style="border-radius: 8px;">
                                            <i class="ti ti-refresh me-1"></i> Limpiar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Paleta de Tratamientos (Rediseñada a Cards Modernos) -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <label class="form-label fw-bold mb-3"><i class="ti ti-palette me-1"></i> 3. Selecciona el tratamiento para pintar:</label>
                            <div class="d-flex flex-wrap gap-3 justify-content-center">
                                <!-- Card: Amalgama -->
                                <div class="treatment-card color-palette active d-flex align-items-center gap-2 p-2 border rounded shadow-sm bg-white" value="1" style="transition: all 0.2s; min-width: 130px;">
                                    <div class="rounded-circle" style="background-color:red; width:20px; height:20px; border: 1px solid rgba(0,0,0,0.15);"></div>
                                    <span class="fw-bold text-dark" style="font-size: 13px;">Amalgama</span>
                                </div>
                                <!-- Card: Caries -->
                                <div class="treatment-card color-palette d-flex align-items-center gap-2 p-2 border rounded shadow-sm bg-white" value="2" style="transition: all 0.2s; min-width: 130px;">
                                    <div class="rounded-circle" style="background-color:yellow; width:20px; height:20px; border: 1px solid rgba(0,0,0,0.15);"></div>
                                    <span class="fw-bold text-dark" style="font-size: 13px;">Caries</span>
                                </div>
                                <!-- Card: Endodoncia -->
                                <div class="treatment-card color-palette d-flex align-items-center gap-2 p-2 border rounded shadow-sm bg-white" value="3" style="transition: all 0.2s; min-width: 130px;">
                                    <div class="rounded-circle" style="background-color:orange; width:20px; height:20px; border: 1px solid rgba(0,0,0,0.15);"></div>
                                    <span class="fw-bold text-dark" style="font-size: 13px;">Endodoncia</span>
                                </div>
                                <!-- Card: Ausente -->
                                <div class="treatment-card color-palette d-flex align-items-center gap-2 p-2 border rounded shadow-sm bg-white" value="4" style="transition: all 0.2s; min-width: 130px;">
                                    <div class="rounded-circle" style="background-color:tomato; width:20px; height:20px; border: 1px solid rgba(0,0,0,0.15);"></div>
                                    <span class="fw-bold text-dark" style="font-size: 13px;">Ausente</span>
                                </div>
                                <!-- Card: Resina -->
                                <div class="treatment-card color-palette d-flex align-items-center gap-2 p-2 border rounded shadow-sm bg-white" value="5" style="transition: all 0.2s; min-width: 130px;">
                                    <div class="rounded-circle" style="background-color:#CC6600; width:20px; height:20px; border: 1px solid rgba(0,0,0,0.15);"></div>
                                    <span class="fw-bold text-dark" style="font-size: 13px;">Resina</span>
                                </div>
                                <!-- Card: Implante -->
                                <div class="treatment-card color-palette d-flex align-items-center gap-2 p-2 border rounded shadow-sm bg-white" value="6" style="transition: all 0.2s; min-width: 130px;">
                                    <div class="rounded-circle" style="background-color:#CC66CC; width:20px; height:20px; border: 1px solid rgba(0,0,0,0.15);"></div>
                                    <span class="fw-bold text-dark" style="font-size: 13px;">Implante</span>
                                </div>
                                <!-- Card: Sellante -->
                                <div class="treatment-card color-palette d-flex align-items-center gap-2 p-2 border rounded shadow-sm bg-white" value="7" style="transition: all 0.2s; min-width: 130px;">
                                    <div class="rounded-circle" style="background-color:green; width:20px; height:20px; border: 1px solid rgba(0,0,0,0.15);"></div>
                                    <span class="fw-bold text-dark" style="font-size: 13px;">Sellante</span>
                                </div>
                                <!-- Card: Corona -->
                                <div class="treatment-card color-palette d-flex align-items-center gap-2 p-2 border rounded shadow-sm bg-white" value="8" style="transition: all 0.2s; min-width: 130px;">
                                    <div class="rounded-circle" style="background-color:blue; width:20px; height:20px; border: 1px solid rgba(0,0,0,0.15);"></div>
                                    <span class="fw-bold text-dark" style="font-size: 13px;">Corona</span>
                                </div>
                                <!-- Card: Normal -->
                                <div class="treatment-card color-palette d-flex align-items-center gap-2 p-2 border rounded shadow-sm bg-white" value="9" style="transition: all 0.2s; min-width: 130px;">
                                    <div class="rounded-circle" style="background-color:black; width:20px; height:20px; border: 1px solid rgba(0,0,0,0.15);"></div>
                                    <span class="fw-bold text-dark" style="font-size: 13px;">Normal</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Panel Inferior: Esquema Dental SVG -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
                <div class="card-header bg-light border-bottom border-light py-3">
                    <h5 class="m-0 text-primary fw-bold"><i class="ti ti-layout-grid me-1"></i> Esquema Dental</h5>
                </div>
                <!-- Permitimos interactividad libre al cargar la vista -->
                <div class="card-body bg-light" id="odontograma-container-wrapper">

                    <div class="odontograma-container py-1">
                        <?php
                        $fdi_map = [
                            1 => 18,
                            2 => 17,
                            3 => 16,
                            4 => 15,
                            5 => 14,
                            6 => 13,
                            7 => 12,
                            8 => 11,
                            9 => 21,
                            10 => 22,
                            11 => 23,
                            12 => 24,
                            13 => 25,
                            14 => 26,
                            15 => 27,
                            16 => 28,
                            17 => 48,
                            18 => 47,
                            19 => 46,
                            20 => 45,
                            21 => 44,
                            22 => 43,
                            23 => 42,
                            24 => 41,
                            25 => 31,
                            26 => 32,
                            27 => 33,
                            28 => 34,
                            29 => 35,
                            30 => 36,
                            31 => 37,
                            32 => 38,
                            33 => 55,
                            34 => 54,
                            35 => 53,
                            36 => 52,
                            37 => 51,
                            38 => 61,
                            39 => 62,
                            40 => 63,
                            41 => 64,
                            42 => 65,
                            43 => 85,
                            44 => 84,
                            45 => 83,
                            46 => 82,
                            47 => 81,
                            48 => 71,
                            49 => 72,
                            50 => 73,
                            51 => 74,
                            52 => 75
                        ];

                        function renderTeeth($start, $end, $fdi_map)
                        {
                            for ($id = $start; $id <= $end; $id++) {
                                $fdi = $fdi_map[$id];
                                $tipo = 'decidua';
                                if ($id > 3 && $id < 14) {
                                    $tipo = 'decidua mixta';
                                }
                                if ($id > 19 && $id < 30) {
                                    $tipo = 'decidua mixta';
                                }
                                if ($id >= 33 && $id <= 52) {
                                    $tipo = 'nino';
                                }
                                ?>
                                <div class="tooth-container">
                                    <span class="badge bg-light text-primary mb-2" style="font-size: 10px; border-radius: 4px; padding: 4px 6px; border: 1px solid rgba(0, 75, 147, 0.1);"><?php echo $fdi; ?></span>
                                    <svg height="40" class="<?php echo $tipo; ?>" width="40" viewBox="10 10 40 40" id="<?php echo $id; ?>">
                                        <polygon points="10,15 15,10 50,45 45,50" estado="4" value="6" class="ausente" />
                                        <polygon points="45,10 50,15 15,50 10,45" estado="4" value="7" class="ausente" />
                                        <circle cx="30" cy="30" r="16" estado="8" value="8" class="corona" />
                                        <circle cx="30" cy="30" r="20" estado="3" value="9" class="endodoncia" />
                                        <polygon points="50,10 40,10 10,26 10,32 46,32 10,50 20,50 50,36 50,28 14,28" estado="6"
                                            value="10" class="implante" />
                                        <polygon points="10,10 50,10 40,20 20,20" estado="0" value="1" class="diente" />
                                        <polygon points="50,10 50,50 40,40 40,20" estado="0" value="2" class="diente" />
                                        <polygon points="50,50 10,50 20,40 40,40" estado="0" value="3" class="diente" />
                                        <polygon points="10,50 20,40 20,20 10,10" estado="0" value="4" class="diente" />
                                        <polygon points="20,20 40,20 40,40 20,40" estado="0" value="5" class="diente" />
                                    </svg>
                                </div>
                                <?php
                            }
                        }
                        ?>

                        <!-- Maxilar Superior Adulto -->
                        <div class="w-100 text-center" style="margin: 2px 0 !important; line-height: 1;">
                            <span class="badge bg-label-primary px-3 py-1 fw-bold text-uppercase fs-tiny" style="letter-spacing: 0.6px; font-size: 10px; padding: 2px 8px !important;">Maxilar Superior (Permanente)</span>
                        </div>
                        <div class="odontograma-row">
                            <?php renderTeeth(1, 16, $fdi_map); ?>
                        </div>

                        <!-- Maxilar Superior Niño -->
                        <div class="w-100 text-center" style="margin: 2px 0 !important; line-height: 1;">
                            <span class="badge bg-label-primary px-3 py-1 fw-bold text-uppercase fs-tiny" style="letter-spacing: 0.6px; font-size: 10px; padding: 2px 8px !important;">Maxilar Superior (Decidua)</span>
                        </div>
                        <div class="odontograma-row">
                            <?php renderTeeth(33, 42, $fdi_map); ?>
                        </div>

                        <!-- Maxilar Inferior Niño -->
                        <div class="w-100 text-center" style="margin: 2px 0 !important; line-height: 1;">
                            <span class="badge bg-label-primary px-3 py-1 fw-bold text-uppercase fs-tiny" style="letter-spacing: 0.6px; font-size: 10px; padding: 2px 8px !important;">Maxilar Inferior (Decidua)</span>
                        </div>
                        <div class="odontograma-row">
                            <?php renderTeeth(43, 52, $fdi_map); ?>
                        </div>

                        <!-- Maxilar Inferior Adulto -->
                        <div class="w-100 text-center" style="margin: 2px 0 !important; line-height: 1;">
                            <span class="badge bg-label-primary px-3 py-1 fw-bold text-uppercase fs-tiny" style="letter-spacing: 0.6px; font-size: 10px; padding: 2px 8px !important;">Maxilar Inferior (Permanente)</span>
                        </div>
                        <div class="odontograma-row">
                            <?php renderTeeth(17, 32, $fdi_map); ?>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- ===== SECCIÓN RAYOS X ===== -->
    <div class="row mt-4" id="seccion-rayosx" style="display:none!important">
        <div class="col-12">
            <div class="card rayosx-card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
                <div class="card-header d-flex justify-content-between align-items-center"
                    style="background:linear-gradient(90deg,#004b93,#4682b4);color:#fff;border-bottom:none;">
                    <h5 class="m-0"><i class="ti ti-x-ray me-2"></i>Radiografías / Rayos X del Paciente</h5>
                    <button class="btn btn-light btn-sm" id="btnAbrirSubirRx"
                        onclick="document.getElementById('inputRayosX').click()" disabled>
                        <i class="ti ti-upload me-1"></i>Subir Imagen
                    </button>
                </div>
                <div class="card-body">
                    <!-- Drop Area -->
                    <div class="rayosx-drop-area" id="rxDropArea"
                        onclick="document.getElementById('inputRayosX').click()">
                        <i class="ti ti-photo-x" style="font-size:3rem;color:#7367f0;opacity:.5"></i>
                        <p class="mt-2 mb-0 text-muted">Arrastra y suelta imágenes aquí o haz clic para seleccionar</p>
                        <small class="text-muted">PNG, JPG, JPEG, WEBP — máx. 10MB por imagen</small>
                    </div>
                    <input type="file" id="inputRayosX" accept="image/*" multiple style="display:none">

                    <!-- Galería -->
                    <div class="rayosx-gallery" id="rxGaleria">
                        <!-- JS carga las imágenes aquí -->
                    </div>
                    <div id="rxSinImagenes" class="text-center text-muted py-3" style="display:none">
                        <i class="ti ti-mood-empty" style="font-size:2rem"></i>
                        <p class="mb-0 mt-1">No hay radiografías registradas para este paciente.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Lightbox Rayos X -->
<div class="modal fade" id="modalLightboxRx" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen modal-dialog-centered">
        <div class="modal-content bg-dark">
            <div class="modal-header border-0 px-4 py-2">
                <span class="text-white fs-6" id="rxLightboxFecha"></span>
                <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body d-flex align-items-center justify-content-center p-3">
                <img id="rxLightboxImg" src=""
                    style="max-width:95%;max-height:90vh;object-fit:contain;border-radius:8px;box-shadow:0 0 40px rgba(255,255,255,0.08)"
                    alt="Rayos X">
            </div>
        </div>
    </div>
</div>

<!-- Modal Pago desde Odontograma -->
<div class="modal fade" id="modalPagosOdonto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px;">
            <div class="modal-header text-white p-4" style="background: linear-gradient(135deg, #28c76f 0%, #5ce196 100%) !important; border-top-left-radius: 18px; border-top-right-radius: 18px; border-bottom: none;">
                <h5 class="modal-title text-white fw-bold"><i class="ti ti-currency-sol me-1"></i> Registrar Cobro</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="top: 24px; right: 24px; position: absolute;"></button>
            </div>
            <form id="frmPagoOdonto">
                <div class="modal-body p-4">
                    <input type="hidden" id="pago_id_paciente" name="id_paciente">
                    <input type="hidden" id="odonto_productos_seleccionados" name="productos_seleccionados" value="[]">
                    <input type="hidden" id="odonto_servicios_seleccionados" name="servicios_seleccionados" value="[]">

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
                                        <div class="input-group input-group-merge">
                                            <span class="input-group-text bg-light text-muted border-0"><i class="ti ti-user" style="font-size: 13px;"></i></span>
                                            <input type="text" id="pago_paciente_nombre" class="form-control bg-light border-0 fw-bold text-dark" readonly style="font-size: 12.5px;">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold text-dark mb-1" style="font-size: 11.5px;">Tipo Documento</label>
                                        <select id="pago_tipo_documento" name="tipo_documento" class="form-select border-light shadow-none" style="font-size: 12.5px;">
                                            <option value="Ticket">Ticket de Cobro</option>
                                            <option value="Boleta">Boleta de Venta</option>
                                            <option value="Factura">Factura</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold text-dark mb-1" style="font-size: 11.5px;">Nro. Documento</label>
                                        <input type="text" id="pago_num_documento" name="num_documento" class="form-control border-light shadow-none" placeholder="Ej: B001-00234" style="font-size: 12.5px;">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold text-dark mb-1" style="font-size: 11.5px;">Método de Pago</label>
                                        <select id="pago_metodo" name="metodo_pago" class="form-select border-light shadow-none" style="font-size: 12.5px;">
                                            <option value="Efectivo">Efectivo</option>
                                            <option value="Tarjeta">Tarjeta</option>
                                            <option value="Transferencia">Transferencia</option>
                                            <option value="Otro">Otro</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold text-dark mb-1" style="font-size: 11.5px;">Fecha de Pago</label>
                                        <input type="datetime-local" id="pago_fecha" name="fecha_pago" class="form-control border-light shadow-none" required style="font-size: 12.5px;">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold text-dark mb-1" style="font-size: 11.5px;">Estado del Pago</label>
                                        <select id="pago_estado" name="estado" class="form-select border-light shadow-none" style="font-size: 12.5px;">
                                            <option value="Completado">Completado</option>
                                            <option value="Pendiente">Pendiente</option>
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
                                    <label class="form-label fw-semibold text-dark mb-1" style="font-size: 11.5px;" for="pago_monto_libre">Monto Adicional Libre (S/)</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border-light text-muted" style="font-size: 12px; font-weight: bold;">S/</span>
                                        <input type="number" step="0.01" id="pago_monto_libre" name="monto_servicio" class="form-control border-light shadow-none fw-bold" value="0.00" oninput="oDontoCalcularTotal();" style="font-size: 13px;">
                                    </div>
                                </div>
                                <div class="col-12 text-center py-3 px-3 rounded shadow-sm" style="background: linear-gradient(135deg, #004b93 0%, #1a73e8 100%); border: 1px solid rgba(0, 75, 147, 0.15);">
                                    <label class="d-block text-white-50 text-uppercase fw-bold mb-1" style="font-size: 10px; letter-spacing: 0.8px;">Total General a Cobrar</label>
                                    <div class="d-flex align-items-center justify-content-center text-white">
                                        <span class="fs-4 fw-bold me-1" style="opacity: 0.95;">S/</span>
                                        <input type="number" step="0.01" id="pago_monto" name="monto" class="form-control border-0 p-0 text-center fw-bold text-white fs-2 shadow-none" readonly value="0.00" style="background: transparent; max-width: 170px; height: auto;">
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
                                            <label class="form-label text-dark fw-semibold" style="font-size: 11px;" for="odonto_select_servicio">Seleccionar Servicio</label>
                                            <select id="odonto_select_servicio" class="form-select border-0 shadow-none" onchange="oDontoActualizarPrecioServicio();" style="font-size: 12px; background-color: #fff;">
                                                <option value="">Seleccione un servicio...</option>
                                                <?php foreach ($data['servicios_activos'] as $svc) { ?>
                                                    <option value="<?php echo $svc['id']; ?>" data-precio="<?php echo $svc['monto']; ?>">
                                                        <?php echo $svc['servicio'] . ' (S/ ' . number_format($svc['monto'], 2) . ')'; ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        <div class="col-md-1.5 col-sm-4">
                                            <label class="form-label text-dark fw-semibold" style="font-size: 11px;" for="odonto_cant_servicio">Cant.</label>
                                            <input type="number" id="odonto_cant_servicio" class="form-control border-0 text-center fw-bold shadow-none" min="1" value="1" style="font-size: 12px; background-color: #fff;">
                                        </div>
                                        <div class="col-md-2 col-sm-4">
                                            <label class="form-label text-dark fw-semibold" style="font-size: 11px;">Precio</label>
                                            <input type="text" id="odonto_precio_servicio_disp" class="form-control border-0 text-center fw-bold text-primary bg-white shadow-none" readonly value="0.00" style="font-size: 12px;">
                                        </div>
                                        <div class="col-md-1.5 col-sm-4">
                                            <button type="button" class="btn btn-primary w-100 p-2 shadow-sm d-flex align-items-center justify-content-center gap-1" onclick="oDontoAgregarServicio();" style="font-size: 12px; background-color: #004b93; border-color: #004b93; border-radius: 6px;">
                                                <i class="ti ti-plus" style="font-size: 13px;"></i> <span class="d-md-none d-lg-inline">Añadir</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="table-responsive border rounded" style="border-color: rgba(0, 75, 147, 0.08) !important;">
                                    <table class="table table-hover align-middle mb-0" id="tblOdontoServicios" style="font-size: 12px;">
                                        <thead class="bg-light text-primary" style="border-bottom: 2px solid rgba(0, 75, 147, 0.1);">
                                            <tr>
                                                <th class="py-2.5 ps-3">Servicio</th>
                                                <th class="py-2.5 text-center" style="width: 80px;">Cant.</th>
                                                <th class="py-2.5 text-end" style="width: 100px;">P. Unit.</th>
                                                <th class="py-2.5 text-end fw-bold text-primary" style="width: 110px;">Subtotal</th>
                                                <th class="py-2.5 text-center" style="width: 70px;">Quitar</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbodyOdontoServicios" class="bg-white">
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
                                            <label class="form-label text-dark fw-semibold" style="font-size: 11px;" for="odonto_select_producto">Anexar Producto</label>
                                            <select id="odonto_select_producto" class="form-select border-0 shadow-none" onchange="oDontoActualizarPrecioProducto();" style="font-size: 12px; background-color: #fff;">
                                                <option value="">Seleccione un producto...</option>
                                                <?php foreach ($data['productos'] as $prod) { ?>
                                                    <option value="<?php echo $prod['id']; ?>"
                                                        data-codigo="<?php echo $prod['codigo']; ?>"
                                                        data-precio="<?php echo $prod['precio_venta']; ?>"
                                                        data-stock="<?php echo $prod['stock_actual']; ?>">
                                                        <?php echo $prod['nombre'] . ' (Stock: ' . $prod['stock_actual'] . ')'; ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        <div class="col-md-1.5 col-sm-4">
                                            <label class="form-label text-dark fw-semibold" style="font-size: 11px;" for="odonto_cant_producto">Cant. (<span id="odonto_lbl_stock" class="fw-bold text-success">0</span>)</label>
                                            <input type="number" id="odonto_cant_producto" class="form-control border-0 text-center fw-bold shadow-none" min="1" value="1" style="font-size: 12px; background-color: #fff;">
                                        </div>
                                        <div class="col-md-2 col-sm-4">
                                            <label class="form-label text-dark fw-semibold" style="font-size: 11px;">Precio Unit.</label>
                                            <input type="text" id="odonto_precio_producto_disp" class="form-control border-0 text-center fw-bold text-success bg-white shadow-none" readonly value="0.00" style="font-size: 12px;">
                                        </div>
                                        <div class="col-md-1.5 col-sm-4">
                                            <button type="button" class="btn btn-success w-100 p-2 shadow-sm d-flex align-items-center justify-content-center gap-1" onclick="oDontoAgregarProducto();" style="font-size: 12px; background-color: #28c76f; border-color: #28c76f; border-radius: 6px;">
                                                <i class="ti ti-plus" style="font-size: 13px;"></i> <span class="d-md-none d-lg-inline">Añadir</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="table-responsive border rounded" style="border-color: rgba(40, 199, 111, 0.08) !important;">
                                    <table class="table table-hover align-middle mb-0" id="tblOdontoProductos" style="font-size: 12px;">
                                        <thead class="bg-light text-success" style="border-bottom: 2px solid rgba(40, 199, 111, 0.1);">
                                            <tr>
                                                <th class="py-2.5 ps-3" style="width: 100px;">Código</th>
                                                <th class="py-2.5">Producto</th>
                                                <th class="py-2.5 text-center" style="width: 80px;">Cant.</th>
                                                <th class="py-2.5 text-end" style="width: 100px;">P. Unit.</th>
                                                <th class="py-2.5 text-end fw-bold text-success" style="width: 110px;">Subtotal</th>
                                                <th class="py-2.5 text-center" style="width: 70px;">Quitar</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbodyOdontoProductos" class="bg-white">
                                            <tr><td colspan="6" class="text-center text-muted py-3">Ningún producto añadido</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3 border-top-0 bg-light" style="border-bottom-left-radius: 18px; border-bottom-right-radius: 18px;">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal" style="border-radius: 8px;">Cerrar</button>
                    <button type="button" class="btn btn-success px-4 shadow-sm" onclick="guardarPagoOdonto();" style="border-radius: 8px; background-color: #28c76f; border-color: #28c76f;"><i class="ti ti-device-floppy me-1"></i> Guardar y Generar Ticket</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Proforma -->
<div class="modal fade" id="modalProforma" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px;">
            <div class="modal-header text-white p-4" style="background: linear-gradient(135deg, #ff9f43 0%, #ffc085 100%) !important; border-top-left-radius: 18px; border-top-right-radius: 18px; border-bottom: none;">
                <h5 class="modal-title text-white fw-bold" id="titleProforma"><i class="ti ti-report-medical me-2"></i> Proforma de Tratamientos</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="top: 24px; right: 24px; position: absolute;"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 id="prof_paciente" class="fw-bold m-0 text-primary" style="font-size:1.1rem">Paciente: --</h6>
                    <div class="d-flex gap-2">
                        <button class="btn btn-warning btn-sm" id="btnEditarProforma" onclick="activarEdicionProforma()"
                            style="display:none">
                            <i class="ti ti-edit me-1"></i> Editar
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="imprimirProforma()">
                            <i class="ti ti-file-pdf me-1"></i> Imprimir PDF
                        </button>
                    </div>
                </div>

                <!-- Panel de edición inline (oculto por defecto) -->
                <div id="panelEditarProforma" class="alert alert-warning d-none mb-3">
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <label class="fw-bold mb-0"><i class="ti ti-currency-sol me-1"></i>Nuevo Monto Total
                            (S/):</label>
                        <input type="number" id="inputNuevoMonto" step="0.01" min="0"
                            class="form-control form-control-sm" style="max-width:160px" placeholder="0.00">
                        <button class="btn btn-success btn-sm" onclick="guardarEdicionProforma()">
                            <i class="ti ti-device-floppy me-1"></i> Guardar Cambios
                        </button>
                        <button class="btn btn-label-secondary btn-sm" onclick="cancelarEdicionProforma()">
                            Cancelar
                        </button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm text-center">
                        <thead class="table-light">
                            <tr>
                                <th>Tratamiento</th>
                                <th>Cant.</th>
                                <th>Precio Unit.</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody id="prof_detalle">
                            <!-- JS inserta aquí el detalle -->
                        </tbody>
                    </table>
                </div>

                <div class="mt-3 p-3 bg-light rounded">
                    <div class="d-flex justify-content-between mb-1">
                        <strong>Presupuesto Total:</strong>
                        <span id="prof_total" class="fw-bold text-primary">S/ 0.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <strong>Pagos Realizados:</strong>
                        <span id="prof_pagado" class="fw-bold text-success">S/ 0.00</span>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between">
                        <h5 class="m-0">Saldo Pendiente:</h5>
                        <h5 class="m-0 fw-bold text-danger" id="prof_saldo">S/ 0.00</h5>
                    </div>
                </div>
            </div>
            <div class="modal-footer px-4 py-3 border-top-0 bg-light" style="border-bottom-left-radius: 18px; border-bottom-right-radius: 18px;">
                <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal" style="border-radius: 8px;">Cerrar</button>
                <button type="button" id="btnGuardarProformaFooter" class="btn btn-primary px-4 shadow-sm" style="border-radius: 8px; background-color: #004b93; border-color: #004b93;"
                    onclick="guardarProforma();"><i class="ti ti-device-floppy me-1"></i> Guardar Proforma</button>
            </div>
        </div>
    </div>
</div>

<?php include "Views/Templates/footer.php"; ?>
<script src="<?php echo base_url; ?>Assets/js/odontogramas.js?v=<?php echo time(); ?>"></script>