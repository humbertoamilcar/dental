<!-- Footer -->
<footer class="content-footer footer bg-footer-theme">
  <div class="container-xxl">
    <div class="footer-container d-flex align-items-center justify-content-between py-2 flex-md-row flex-column">
      <div>
        ©
        <script>
          document.write(new Date().getFullYear());
        </script>
        , Hecho <a href="#" target="_blank" class="fw-medium">a mano</a> Echo con ❤️ - Desarrollado por COOBAZ-GDC.
      </div>
      <div class="d-none d-lg-inline-block">
        <a href="javascript:void(0);" class="footer-link me-4" data-bs-toggle="modal" data-bs-target="#modalLicencia">Licencia</a>
        <a href="javascript:void(0);" class="footer-link me-4" data-bs-toggle="modal" data-bs-target="#modalContacto">Contactenos</a>
        <a href="javascript:void(0);" class="footer-link me-4" data-bs-toggle="modal" data-bs-target="#modalDocumentacion">Documentación</a>
        <a href="javascript:void(0);" class="footer-link d-none d-sm-inline-block" data-bs-toggle="modal" data-bs-target="#modalSoporte">Soporte</a>
      </div>
    </div>
  </div>
</footer>
<!-- / Footer -->

<div class="content-backdrop fade"></div>
</div>
<!-- Content wrapper -->
</div>
<!-- / Layout page -->
</div>

<!-- Overlay -->
<div class="layout-overlay layout-menu-toggle"></div>

<!-- Drag Target Area To SlideIn Menu On Small Screens -->
<div class="drag-target"></div>
</div>
<!-- / Layout wrapper -->

<!-- Core JS -->
<!-- build:js Assets/vendor/js/core.js -->

<div id="cambiarPass" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary">
        <h5 class="modal-title text-white" id="title">MODIFICAR CONTRASEÑA</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> </button>
      </div>
      <form id="frmCambiarPass" onsubmit="frmCambiarPass(event);">
        <div class="modal-body">
          <div class="form-floating mb-3">
            <input id="clave_actual" class="form-control" type="password" name="clave_actual"
              placeholder="Contraseña Actual">
            <label for="dni">Contraseña Actual</label>
          </div>

          <div class="form-floating mb-3">
            <input id="clave_nueva" class="form-control" type="password" name="clave_nueva"
              placeholder="Contraseña Nueva">
            <label for="dni">Contraseña Nueva</label>
          </div>

          <div class="form-floating mb-3">
            <input id="confirmar_clave" class="form-control" type="password" name="confirmar_clave"
              placeholder="Confirmar Contraseña">
            <label for="dni">Confirmar Contraseña</label>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary"><i class="fas fa-users"></i> Cambiar Contraseña</button>
          </div>
      </form>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
</div>

<!-- Modal Licencia -->
<div id="modalLicencia" class="modal fade" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header text-white" style="background: linear-gradient(135deg, #004b93, #1a6bc4); border-radius: 6px 6px 0 0;">
        <h5 class="modal-title text-white fw-bold d-flex align-items-center">
          <i class="ti ti-license fs-3 me-2"></i> LICENCIA DE SOFTWARE
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4 text-secondary">
        <p class="mb-3 text-dark fw-bold">Licencia de Uso Propietario Exclusiva</p>
        <p class="mb-3">Este sistema de trazabilidad dental y clínicas ha sido desarrollado en exclusiva para <strong>COOBAZ-GDC</strong>. Todos los derechos reservados &copy; 2026.</p>
        <div class="bg-light p-3 rounded mb-3 border-start border-primary border-3">
          <small class="d-block mb-1"><strong>Términos Generales:</strong></small>
          <small class="d-block text-muted">Queda estrictamente prohibida la copia parcial o total del código fuente, redistribución, explotación comercial o ingeniería inversa sin consentimiento previo y expreso por escrito de los titulares.</small>
        </div>
        <p class="mb-0 text-muted" style="font-size: 11px;">Código de Registro: CBZ-DNT-2026-PRO</p>
      </div>
      <div class="modal-footer border-top">
        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Entendido</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Contactenos -->
<div id="modalContacto" class="modal fade" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header text-white" style="background: linear-gradient(135deg, #004b93, #1a6bc4); border-radius: 6px 6px 0 0;">
        <h5 class="modal-title text-white fw-bold d-flex align-items-center">
          <i class="ti ti-mail fs-3 me-2"></i> CONTÁCTENOS
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4 text-secondary">
        <p class="mb-3 text-dark fw-bold">Centro de Atención a Clínicas y Soporte</p>
        <p class="mb-4">Si requiere asistencia técnica, reportar algún inconveniente o solicitar nuevas funcionalidades para el sistema, comuníquese por los siguientes canales oficiales:</p>
        
        <div class="d-flex align-items-start mb-3">
          <span class="bg-label-primary p-2 rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
            <i class="ti ti-phone fs-4 text-primary"></i>
          </span>
          <div>
            <span class="d-block fw-bold text-dark mb-0">Celular de Asistencia</span>
            <small class="text-muted">906503047</small>
          </div>
        </div>

        <div class="d-flex align-items-start mb-3">
          <span class="bg-label-info p-2 rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
            <i class="ti ti-mail fs-4 text-info"></i>
          </span>
          <div>
            <span class="d-block fw-bold text-dark mb-0">Correo Electrónico Directo</span>
            <small class="text-muted">humbertoamilcar@gmail.com</small>
          </div>
        </div>

        <div class="d-flex align-items-start mb-0">
          <span class="bg-label-success p-2 rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
            <i class="ti ti-clock fs-4 text-success"></i>
          </span>
          <div>
            <span class="d-block fw-bold text-dark mb-0">Horarios de Soporte</span>
            <small class="text-muted">Lunes a Sábado: 08:00 AM - 06:00 PM</small>
          </div>
        </div>
      </div>
      <div class="modal-footer border-top">
        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Documentacion -->
<div id="modalDocumentacion" class="modal fade" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow">
      <div class="modal-header text-white" style="background: linear-gradient(135deg, #004b93, #1a6bc4); border-radius: 6px 6px 0 0;">
        <h5 class="modal-title text-white fw-bold d-flex align-items-center">
          <i class="ti ti-book fs-3 me-2"></i> DOCUMENTACIÓN DE USUARIO
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4 text-secondary">
        <h6 class="text-dark fw-bold mb-3"><i class="ti ti-bookmark me-1 text-primary"></i> Guía del Sistema Clínico Dental</h6>
        <p class="mb-4">Este sistema está estructurado en módulos modulares diseñados para optimizar el flujo operativo del centro odontológico:</p>
        
        <div class="row g-4">
          <div class="col-md-6">
            <div class="p-3 border rounded h-100">
              <span class="d-block fw-bold text-dark mb-2"><i class="ti ti-heart-rate-monitor me-1 text-danger"></i> Módulo Clínica</span>
              <ul class="ps-3 mb-0" style="font-size: 12.5px;">
                <li class="mb-1"><strong>Pacientes:</strong> Registro completo de filiación, contacto e historial médico.</li>
                <li class="mb-1"><strong>Citas Médicas:</strong> Calendario interactivo con asignación de médicos y control de estado de atención.</li>
                <li><strong>Odontograma:</strong> Historial visual de tratamientos aplicados y pendientes por cada pieza dental.</li>
              </ul>
            </div>
          </div>
          <div class="col-md-6">
            <div class="p-3 border rounded h-100">
              <span class="d-block fw-bold text-dark mb-2"><i class="ti ti-receipt me-1 text-primary"></i> Módulo de Finanzas e Insumos</span>
              <ul class="ps-3 mb-0" style="font-size: 12.5px;">
                <li class="mb-1"><strong>Pagos / Caja:</strong> Registro de invoices, métodos de pago y emisión de boletas/tickets en PDF.</li>
                <li class="mb-1"><strong>Servicios / Tarifas:</strong> Administración del tarifario dental oficial con su estatus.</li>
                <li><strong>Kardex / Inventario:</strong> Control de stock, compras de insumos e historial detallado de movimientos.</li>
              </ul>
            </div>
          </div>
        </div>

        <div class="bg-light p-3 rounded mt-4">
          <span class="d-block fw-bold text-dark mb-2" style="font-size: 13px;"><i class="ti ti-settings-automation me-1 text-secondary"></i> Información del Servidor</span>
          <small class="text-muted d-block">Desarrollado sobre arquitectura Modelo-Vista-Controlador (MVC), PHP 8.0, Bootstrap 5, base de datos MariaDB/MySQL y componentes avanzados de JS (ApexCharts, FullCalendar y DataTables).</small>
        </div>
      </div>
      <div class="modal-footer border-top">
        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Soporte -->
<div id="modalSoporte" class="modal fade" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header text-white" style="background: linear-gradient(135deg, #004b93, #1a6bc4); border-radius: 6px 6px 0 0;">
        <h5 class="modal-title text-white fw-bold d-flex align-items-center">
          <i class="ti ti-headset fs-3 me-2"></i> SOPORTE TÉCNICO
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4 text-secondary">
        <p class="mb-3 text-dark fw-bold">Mesa de Ayuda de Sistemas</p>
        <p class="mb-3">El canal de soporte técnico de <strong>COOBAZ-GDC</strong> está disponible para resolver incidencias de hardware, software, red local o base de datos de la clínica dental.</p>
        
        <div class="bg-light p-3 rounded mb-3 border-start border-success border-3">
          <span class="d-block fw-bold text-dark mb-1" style="font-size: 13px;">Respaldo y Seguridad de Datos:</span>
          <small class="text-muted d-block">El sistema realiza copias de seguridad automáticas de la base de datos a la medianoche (12:00 AM) para resguardar toda la información de pacientes, historias clínicas y transacciones.</small>
        </div>

        <p class="mb-0 text-muted" style="font-size: 12px;">Para tickets críticos de prioridad alta, comuníquese con el administrador del sistema dental local o vía WhatsApp al número de soporte directo.</p>
      </div>
      <div class="modal-footer border-top">
        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Entendido</button>
      </div>
    </div>
  </div>
</div>
</div>
<!--<script> const base_url = "<?= BASE_URL ?>";</script>-->
<script>window.base_url = "<?= BASE_URL ?>";</script>

<script src="<?php echo BASE_URL; ?>Assets/vendor/libs/jquery/jquery.js"></script>
<script src="<?php echo BASE_URL; ?>Assets/vendor/libs/popper/popper.js"></script>
<script src="<?php echo BASE_URL; ?>Assets/vendor/js/bootstrap.js"></script>
<script src="<?php echo BASE_URL; ?>Assets/vendor/libs/node-waves/node-waves.js"></script>
<script src="<?php echo BASE_URL; ?>Assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
<script src="<?php echo BASE_URL; ?>Assets/vendor/libs/hammer/hammer.js"></script>
<script src="<?php echo BASE_URL; ?>Assets/vendor/libs/i18n/i18n.js"></script>
<script src="<?php echo BASE_URL; ?>Assets/vendor/libs/typeahead-js/typeahead.js"></script>
<script src="<?php echo BASE_URL; ?>Assets/vendor/js/menu.js"></script>


<!-- endbuild -->

<!-- Vendors JS -->

<!-- Flat Picker -->
<script src="<?php echo BASE_URL; ?>Assets/vendor/libs/moment/moment.js"></script>
<script src="<?php echo BASE_URL; ?>Assets/vendor/libs/flatpickr/flatpickr.js"></script>
<script src="<?php echo BASE_URL; ?>Assets/vendor/libs/select2/select2.js"></script>
<script src="<?php echo BASE_URL; ?>Assets/vendor/libs/cleavejs/cleave.js"></script>
<script src="<?php echo BASE_URL; ?>Assets/vendor/libs/cleavejs/cleave-phone.js"></script>
<script src="<?php echo BASE_URL; ?>Assets/vendor/libs/jquery-repeater/jquery-repeater.js"></script>

<!-- Main JS -->
<script src="<?php echo BASE_URL; ?>Assets/js/main.js"></script>
<script src="<?php echo BASE_URL; ?>Assets/js/funciones.js?v=<?php echo time(); ?>"></script>
<script src="<?php echo BASE_URL; ?>Assets/vendor/libs/apex-charts/apexcharts.js"></script>
<script src="<?php echo BASE_URL; ?>Assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js"></script>


<!-- Main JS -->

<script src="<?php echo BASE_URL; ?>Assets/vendor/libs/sweetalert2/sweetalert2.js"></script>
<script>
  if (typeof Swal !== 'undefined') {
    const originalSwalFire = Swal.fire;
    Swal.fire = function(...args) {
      if (args.length === 1 && typeof args[0] === 'object') {
        args[0].showDenyButton = false;
        args[0].position = 'center';
      }
      return originalSwalFire.apply(this, args);
    };
  }
</script>

<!-- Page JS-->

<script src="<?php echo BASE_URL; ?>Assets/js/app-academy-dashboard.js"></script>
<script src="<?php echo BASE_URL; ?>Assets/js/datatablesusuarios.js?v=<?php echo time(); ?>"></script>
<?php if (isset($data['title']) && $data['title'] == 'Historial'): ?>
  <script src="<?php echo BASE_URL; ?>Assets/vendor/libs/animate-on-scroll/animate-on-scroll.js"></script>
  <script src="<?php echo BASE_URL; ?>Assets/js/extended-ui-timeline.js"></script>
<?php endif; ?>



</body>

</html>