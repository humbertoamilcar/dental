<!DOCTYPE html>

<html lang="en" class="light-style layout-wide customizer-hide" dir="ltr" data-theme="theme-default"
  data-assets-path="<?php echo base_url; ?>Assets/" data-template="vertical-menu-template">

<head>
  <meta charset="utf-8" />
  <meta name="viewport"
    content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title>Sistema | Dental Blanco</title>

  <meta name="description" content="" />

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="<?php echo base_url; ?>Assets/img/favicon/favicon.ico" />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&ampdisplay=swap"
    rel="stylesheet" />

  <!-- Icons -->
  <link rel="stylesheet" href="<?php echo base_url; ?>Assets/vendor/fonts/fontawesome.css" />
  <link rel="stylesheet" href="<?php echo base_url; ?>Assets/vendor/fonts/tabler-icons.css" />
  <link rel="stylesheet" href="<?php echo base_url; ?>Assets/vendor/fonts/flag-icons.css" />

  <!-- Core CSS -->
  <link rel="stylesheet" href="<?php echo base_url; ?>Assets/vendor/css/rtl/core.css"
    class="template-customizer-core-css" />
  <link rel="stylesheet" href="<?php echo base_url; ?>Assets/vendor/css/rtl/theme-default.css"
    class="template-customizer-theme-css" />
  <link rel="stylesheet" href="<?php echo base_url; ?>Assets/css/demo.css" />

  <!-- Vendors CSS -->
  <link rel="stylesheet" href="<?php echo base_url; ?>Assets/vendor/libs/node-waves/node-waves.css" />
  <link rel="stylesheet" href="<?php echo base_url; ?>Assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
  <link rel="stylesheet" href="<?php echo base_url; ?>Assets/vendor/libs/typeahead-js/typeahead.css" />
  <!-- Vendor -->
  <link rel="stylesheet" href="<?php echo base_url; ?>Assets/vendor/libs/@form-validation/umd/styles/index.min.css" />

  <!-- Page CSS -->
  <!-- Page -->
  <link rel="stylesheet" href="<?php echo base_url; ?>Assets/vendor/css/pages/page-auth.css" />
  <link rel="stylesheet" href="<?php echo base_url; ?>Assets/vendor/libs/sweetalert2/sweetalert2.css" />

  <!-- Helpers -->
  <script src="<?php echo base_url; ?>Assets/vendor/js/helpers.js"></script>
  <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
  <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
  <script src="<?php echo base_url; ?>Assets/vendor/js/template-customizer.js"></script>
  <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
  <script src="<?php echo base_url; ?>Assets/js/config.js"></script>
</head>

<body>
  <!-- Content -->

  <div class="authentication-wrapper authentication-cover authentication-bg">
    <div class="authentication-inner row">
      <!-- /Left Text -->
      <div class="d-none d-lg-flex col-lg-7 p-0">
        <div class="auth-cover-bg auth-cover-bg-color d-flex justify-content-center align-items-center">
          <img src="<?php echo base_url; ?>Assets/img/illustrations/dental.png" alt="auth-login-cover"
            class="img-fluid my-5 auth-illustration" data-app-light-img="illustrations/dental.png"
            data-app-dark-img="illustrations/dental.png" />

          <img src="<?php echo base_url; ?>Assets/img/illustrations/bg-shape-image-light.png" alt="auth-login-cover"
            class="platform-bg" data-app-light-img="illustrations/bg-shape-image-light.png"
            data-app-dark-img="illustrations/bg-shape-image-dark.png" />
        </div>
      </div>
      <!-- /Left Text -->

      <!-- Login -->
      <div class="d-flex col-12 col-lg-5 align-items-center p-sm-5 p-4">
        <div class="w-px-400 mx-auto">
          <!-- Logo -->

          <!-- /Logo -->
          <h3 class="mb-1"> Dental Blanco 🦷</h3>
          <p class="mb-4">Por Favor Ingrese su Usuario y Contraseña</p>

          <form id="frmLogin" class="form mb-3" onsubmit="validarLogin(event);" autocomplete="off">
            <div class="mb-3">
              <label for="email" class="form-label">Usuario</label>
              <input type="text" class="form-control" id="correo" name="correo" placeholder="Ingrese su Usuario"
                autofocus />
            </div>
            <div class="mb-3 form-password-toggle">
              <div class="d-flex justify-content-between">
                <label class="form-label" for="password">Password</label>
                <a href="auth-forgot-password-cover.html">
                  <small>Ingrese su Contraseña?</small>
                </a>
              </div>
              <div class="input-group input-group-merge">
                <input type="password" id="password" class="form-control" name="password"
                  placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                  aria-describedby="password" />
                <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
              </div>
            </div>
            <div class="alert alert-danger text-center fw-bold d-none" role="alert" id="alerta"></div>

            <div class="mb-3">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="remember-me" />
                <label class="form-check-label" for="remember-me"> Recordar mis datos </label>
              </div>
            </div>
            <button class="btn btn-primary d-grid w-100" type="submit"><span class="fas fa-sign-in-alt"> ACCESAR A LA
                PLATAFORMA</span></button>
          </form>

          <p class="text-center">
            <span>¿Es Ud. Nuevo en Nuestra Plataforma?</span>
            <a href="javascript:;" onclick="abrirSolicitudAcceso();">
              <span>Solicitar Acceso de Paciente</span>
            </a>
          </p>

          <div class="divider my-4">
            <div class="divider-text">O</div>
          </div>

          <div class="d-flex justify-content-center">
            <a href="javascript:;" class="btn btn-icon btn-label-facebook me-3">
              <i class="tf-icons fa-brands fa-facebook-f fs-5"></i>
            </a>

            <a href="javascript:;" class="btn btn-icon btn-label-google-plus me-3">
              <i class="tf-icons fa-brands fa-google fs-5"></i>
            </a>

            <a href="javascript:;" class="btn btn-icon btn-label-twitter">
              <i class="tf-icons fa-brands fa-twitter fs-5"></i>
            </a>
          </div>
        </div>
      </div>
      <!-- /Login -->
    </div>
  </div>

  <!-- / Content -->

  <!-- Core JS -->
  <!-- build:js assets/vendor/js/core.js -->

  <script>  const base_url = "<?= BASE_URL ?>"; </script>

  <script src="<?= BASE_URL ?>Assets/js/idle.js"></script>

  <script src="<?php echo base_url; ?>Assets/vendor/libs/jquery/jquery.js"></script>
  <script src="<?php echo base_url; ?>Assets/vendor/libs/popper/popper.js"></script>
  <script src="<?php echo base_url; ?>Assets/vendor/js/bootstrap.js"></script>
  <script src="<?php echo base_url; ?>Assets/vendor/libs/node-waves/node-waves.js"></script>
  <script src="<?php echo base_url; ?>Assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
  <script src="<?php echo base_url; ?>Assets/vendor/libs/hammer/hammer.js"></script>
  <script src="<?php echo base_url; ?>Assets/vendor/libs/i18n/i18n.js"></script>
  <script src="<?php echo base_url; ?>Assets/vendor/libs/typeahead-js/typeahead.js"></script>
  <script src="<?php echo base_url; ?>Assets/vendor/js/menu.js"></script>

  <!-- endbuild -->

  <!-- Vendors JS -->
  <script src="<?php echo base_url; ?>Assets/vendor/libs/@form-validation/umd/bundle/popular.min.js"></script>
  <script src="<?php echo base_url; ?>Assets/vendor/libs/@form-validation/umd/plugin-bootstrap5/index.min.js"></script>
  <script src="<?php echo base_url; ?>Assets/vendor/libs/@form-validation/umd/plugin-auto-focus/index.min.js"></script>

  <!-- Main JS -->
  <script src="<?php echo base_url; ?>Assets/js/main.js"></script>
  <script src="<?php echo base_url; ?>Assets/js/login.js?v=<?php echo time(); ?>"></script>
  <!-- Page JS 
    <script src="<?php echo base_url; ?>Assets/js/pages-auth.js"></script>-->
  <!-- Vendors JS -->
  <script src="<?php echo base_url; ?>Assets/vendor/libs/sweetalert2/sweetalert2.js"></script>

  <!-- Page JS 
    <script src="<?php echo base_url; ?>Assets/js/extended-ui-sweetalert2.js"></script>-->

  <script>window.base_url = "<?= BASE_URL ?>";</script>

  <script>
    function abrirSolicitudAcceso() {
      Swal.fire({
        title: 'Solicitud de Acceso como Paciente',
        html:
          '<div class="text-start">' +
          '  <label class="form-label">DNI</label>' +
          '  <input id="swal-dni" class="form-control mb-2" placeholder="Ingrese su DNI">' +
          '  <label class="form-label">Nombres</label>' +
          '  <input id="swal-nombres" class="form-control mb-2" placeholder="Ingrese sus Nombres">' +
          '  <label class="form-label">Apellidos</label>' +
          '  <input id="swal-apellidos" class="form-control mb-2" placeholder="Ingrese sus Apellidos">' +
          '  <label class="form-label">Teléfono</label>' +
          '  <input id="swal-telefono" class="form-control mb-2" placeholder="Ingrese su Teléfono">' +
          '  <label class="form-label">Correo Electrónico</label>' +
          '  <input id="swal-correo" class="form-control mb-2" type="email" placeholder="Ingrese su Correo">' +
          '</div>',
        focusConfirm: false,
        showCloseButton: true,
        showCancelButton: false,
        showDenyButton: false,
        confirmButtonText: 'Enviar Solicitud',
        buttonsStyling: false,
        customClass: {
          confirmButton: 'btn btn-primary'
        },
        didOpen: () => {
          const cancelBtn = Swal.getCancelButton();
          if (cancelBtn) cancelBtn.style.display = 'none';
          const denyBtn = Swal.getDenyButton();
          if (denyBtn) denyBtn.style.display = 'none';
        },
        preConfirm: () => {
          const dni = document.getElementById('swal-dni').value;
          const nombres = document.getElementById('swal-nombres').value;
          const apellidos = document.getElementById('swal-apellidos').value;
          const telefono = document.getElementById('swal-telefono').value;
          const correo = document.getElementById('swal-correo').value;

          if (!dni || !nombres || !apellidos || !correo) {
            Swal.showValidationMessage('DNI, Nombres, Apellidos y Correo son obligatorios');
            return false;
          }
          return { dni: dni, nombres: nombres, apellidos: apellidos, telefono: telefono, correo: correo };
        }
      }).then((result) => {
        if (result.isConfirmed) {
          const url = base_url + "Citas/guardarSolicitud";
          const http = new XMLHttpRequest();
          const formData = new FormData();
          formData.append('dni', result.value.dni);
          formData.append('nombres', result.value.nombres);
          formData.append('apellidos', result.value.apellidos);
          formData.append('telefono', result.value.telefono);
          formData.append('correo', result.value.correo);

          http.open("POST", url, true);
          http.send(formData);
          http.onreadystatechange = function () {
            if (this.readyState == 4 && this.status == 200) {
              const res = JSON.parse(this.responseText);
              if (res === "ok") {
                Swal.fire('Éxito', 'Su solicitud ha sido enviada. El administrador revisará su acceso.', 'success');
              } else {
                Swal.fire('Error', res, 'error');
              }
            }
          }
        }
      });
    }
  </script>
</body>

</html>