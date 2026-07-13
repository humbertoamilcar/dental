<?php include "Views/Templates/header.php"; ?>

<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">

    <!-- Page Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
      <div>
        <h4 class="mb-1 fw-bold"><i class="ti ti-building-hospital me-2 text-primary"></i>Datos de la Empresa</h4>
        <p class="text-muted mb-0" style="font-size:0.85rem">SISTEMA DENTAL / <span class="text-primary fw-semibold">Configuración Institucional</span></p>
      </div>
    </div>

    <form id="frmEmpresa" enctype="multipart/form-data">
      <input type="hidden" id="id" name="id" value="<?php echo $data['id'] ?? ''; ?>">

      <div class="row g-4">

        <!-- LEFT: Logo + Info visual -->
        <div class="col-lg-4">
          <div class="card h-100 border-0 shadow-sm" style="border-radius:16px; overflow:hidden;">
            <div style="background: linear-gradient(135deg, #7367f0 0%, #9e95f5 100%); padding: 2rem; text-align:center;">
              <!-- Logo Preview -->
              <div id="logoWrapper" style="width:120px;height:120px;border-radius:50%;background:rgba(255,255,255,0.15);border:3px solid rgba(255,255,255,0.4);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;overflow:hidden;cursor:pointer;" onclick="document.getElementById('inputLogo').click()">
                <?php if (!empty($data['logo'])): ?>
                  <img id="logoPreview" src="<?php echo base_url . htmlspecialchars($data['logo']); ?>" alt="Logo" style="width:100%;height:100%;object-fit:cover;">
                <?php else: ?>
                  <img id="logoPreview" src="" alt="" style="width:100%;height:100%;object-fit:cover;display:none;">
                  <i class="ti ti-building-hospital" id="logoIconDefault" style="font-size:3rem;color:#fff;opacity:.8;"></i>
                <?php endif; ?>
              </div>
              <h5 class="text-white fw-bold mb-1" id="previewNombre"><?php echo htmlspecialchars($data['nombre'] ?? 'Nombre de la Clínica'); ?></h5>
              <p class="text-white mb-0" style="opacity:.75;font-size:0.82rem">
                <i class="ti ti-map-pin me-1"></i><span id="previewDir"><?php echo htmlspecialchars($data['direccion'] ?? '—'); ?></span>
              </p>
            </div>
            <div class="card-body text-center">
              <p class="text-muted mb-3" style="font-size:0.83rem">Haz clic en el logo para cambiarlo</p>
              <input type="file" id="inputLogo" name="logo" accept="image/*" class="d-none" onchange="previewLogo(this)">
              <button type="button" class="btn btn-outline-primary btn-sm w-100 mb-2" onclick="document.getElementById('inputLogo').click()">
                <i class="ti ti-upload me-1"></i> Subir Logo
              </button>
              <button type="button" class="btn btn-outline-danger btn-sm w-100" id="btnQuitarLogo" onclick="quitarLogo()" style="<?php echo empty($data['logo']) ? 'display:none' : ''; ?>">
                <i class="ti ti-trash me-1"></i> Quitar Logo
              </button>
              <p class="text-muted mt-2 mb-0" style="font-size:0.75rem">PNG, JPG, WEBP, SVG — máx. 5MB</p>
            </div>
          </div>
        </div>

        <!-- RIGHT: Form fields -->
        <div class="col-lg-8">
          <div class="card border-0 shadow-sm h-100" style="border-radius:16px;">
            <div class="card-header border-0 pb-0" style="background:transparent;">
              <h6 class="fw-bold mb-0"><i class="ti ti-forms me-2 text-primary"></i>Información Institucional</h6>
              <p class="text-muted mb-0" style="font-size:0.82rem">Completa o actualiza los datos de la clínica</p>
            </div>
            <div class="card-body">
              <div class="row g-3">

                <!-- Nombre -->
                <div class="col-12">
                  <label class="form-label fw-semibold" for="nombre">
                    <i class="ti ti-id-badge me-1 text-primary"></i>Nombre de la Empresa / Clínica
                  </label>
                  <input id="nombre" name="nombre" type="text" class="form-control form-control-lg"
                    value="<?php echo htmlspecialchars($data['nombre'] ?? ''); ?>"
                    placeholder="Ej. Clínica Dental Sonrisa Perfecta"
                    oninput="document.getElementById('previewNombre').innerText = this.value || 'Nombre de la Clínica'">
                </div>

                <!-- Teléfono + Año Fiscal -->
                <div class="col-md-7">
                  <label class="form-label fw-semibold" for="telefono">
                    <i class="ti ti-phone me-1 text-success"></i>Teléfono / Contacto
                  </label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="ti ti-phone"></i></span>
                    <input id="telefono" name="telefono" type="text" class="form-control"
                      value="<?php echo htmlspecialchars($data['telefono'] ?? ''); ?>"
                      placeholder="Ej. 987 654 321">
                  </div>
                </div>

                <div class="col-md-5">
                  <label class="form-label fw-semibold" for="anio_fiscal">
                    <i class="ti ti-calendar me-1 text-warning"></i>Año Fiscal
                  </label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="ti ti-calendar-stats"></i></span>
                    <input id="anio_fiscal" name="anio_fiscal" type="number" class="form-control"
                      value="<?php echo htmlspecialchars($data['anio_fiscal'] ?? date('Y')); ?>"
                      min="2000" max="2100" placeholder="<?php echo date('Y'); ?>">
                  </div>
                </div>

                <!-- RUC -->
                <div class="col-md-6">
                  <label class="form-label fw-semibold" for="ruc">
                    <i class="ti ti-file-certificate me-1 text-secondary"></i>RUC
                  </label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="ti ti-id-badge-2"></i></span>
                    <input id="ruc" name="ruc" type="text" class="form-control"
                      value="<?php echo htmlspecialchars($data['ruc'] ?? ''); ?>"
                      maxlength="11" placeholder="Ej. 20123456789"
                      oninput="this.value=this.value.replace(/\D/g,'').slice(0,11)">
                  </div>
                  <div class="form-text">11 dígitos — solo números</div>
                </div>

                <!-- Dirección -->
                <div class="col-12">
                  <label class="form-label fw-semibold" for="direccion">
                    <i class="ti ti-map-pin me-1 text-danger"></i>Dirección
                  </label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="ti ti-map"></i></span>
                    <input id="direccion" name="direccion" type="text" class="form-control"
                      value="<?php echo htmlspecialchars($data['direccion'] ?? ''); ?>"
                      placeholder="Ej. Av. Los Álamos 123, Lima"
                      oninput="document.getElementById('previewDir').innerText = this.value || '—'">
                  </div>
                </div>

                <!-- Mensaje / Eslogan -->
                <div class="col-12">
                  <label class="form-label fw-semibold" for="mensaje">
                    <i class="ti ti-message me-1 text-info"></i>Mensaje / Eslogan de la Clínica
                  </label>
                  <textarea id="mensaje" name="mensaje" class="form-control" rows="3"
                    placeholder="Ej. Tu sonrisa es nuestra prioridad..."><?php echo htmlspecialchars($data['mensaje'] ?? ''); ?></textarea>
                  <div class="form-text">Aparece en tickets, reportes PDF y documentos generados.</div>
                </div>

              </div><!-- /row -->
            </div><!-- /card-body -->

            <div class="card-footer border-0 pt-0" style="background:transparent;">
              <div class="d-flex gap-2 justify-content-end">
                <button type="button" class="btn btn-outline-secondary" onclick="window.location.reload()">
                  <i class="ti ti-refresh me-1"></i> Cancelar
                </button>
                <button type="button" class="btn btn-primary px-4" onclick="modificarEmpresa()">
                  <i class="ti ti-device-floppy me-1"></i> Guardar Cambios
                </button>
              </div>
            </div>
          </div>
        </div>

      </div><!-- /row -->
    </form>

  </div>
</div>

<script>
function previewLogo(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.getElementById('logoPreview');
            img.src = e.target.result;
            img.style.display = 'block';
            const icon = document.getElementById('logoIconDefault');
            if (icon) icon.style.display = 'none';
            document.getElementById('btnQuitarLogo').style.display = '';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function quitarLogo() {
    document.getElementById('inputLogo').value = '';
    const img = document.getElementById('logoPreview');
    img.src = '';
    img.style.display = 'none';
    const icon = document.getElementById('logoIconDefault');
    if (icon) icon.style.display = '';
    document.getElementById('btnQuitarLogo').style.display = 'none';
}
</script>

<?php include "Views/Templates/footer.php"; ?>
