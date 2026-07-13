<?php
class Usuarios extends Controller
{

    public function __construct()
    {
        parent::__construct();

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Tiempo de inactividad permitido (5 minutos = 300 seg)
        $timeout = 300000;

        if (isset($_SESSION['LAST_ACTIVITY'])) {
            $inactivo = time() - $_SESSION['LAST_ACTIVITY'];
            if ($inactivo > $timeout) {
                session_unset();
                session_destroy();
                header("location: " . base_url . "Usuarios/login");
                exit;
            }
        }

        $_SESSION['LAST_ACTIVITY'] = time();
    }

    // Vista login
    public function login()
    {
        $this->views->getView($this, "login");
    }

    // Dashboard
    public function index()
    {
        if (empty($_SESSION["activo"])) {
            header("location: " . base_url . "Usuarios/login");
        }
        $data['usuarios'] = $this->model->getUsuarios();
        $data['rol'] = $this->model->getRol();
        $this->views->getView($this, "index", $data);
    }

    // Validación de acceso
    public function validar()
    {
        if (empty($_POST['correo']) || empty($_POST['password'])) {
            $msg = "Los campos no pueden estar vacíos";
        }
        else {
            $correo = $_POST['correo'];
            $password = $_POST['password'];
            $hash = hash("sha256", $password);

            // Primero buscamos en la tabla de usuarios (Administradores, Secretarias, etc)
            $data = $this->model->getUsuario($correo, $hash);
            if ($data) {
                $_SESSION['id_usuario'] = $data['id_usuario'];
                $_SESSION['nombre'] = $data['nombres'];
                $_SESSION['apellidos'] = $data['apellidos'];
                $_SESSION['correo'] = $data['correo'];
                $_SESSION['rol'] = $data['rol'];
                $_SESSION['fotousuario'] = $data['foto'];
                $_SESSION['activo'] = true;

                $this->model->actualizarIngresos($correo, $hash);
                $msg = "ok";
            }
            else {
                // Si no es usuario, buscamos en la tabla de pacientes
                $dataPaciente = $this->model->getPacienteLogin($correo, $hash);
                if ($dataPaciente) {
                    $_SESSION['id_usuario'] = $dataPaciente['id_usuario'];
                    $_SESSION['nombre'] = $dataPaciente['nombres'];
                    $_SESSION['apellidos'] = $dataPaciente['apellidos'];
                    $_SESSION['correo'] = $dataPaciente['correo'];
                    $_SESSION['rol'] = $dataPaciente['rol'];
                    $_SESSION['fotousuario'] = $dataPaciente['foto'];
                    $_SESSION['activo'] = true;
                    
                    $this->model->registrarAccesoPaciente($dataPaciente['id_usuario']);
                    $msg = "ok";
                } else {
                    $msg = "El usuario o la contraseña es incorrecto";
                }
            }
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }

    // Listar usuarios    
    public function listar()
    {
        $data = $this->model->getUsuarios();

        for ($i = 0; $i < count($data); $i++) {
            // Forzar id a entero (evita error en JS/PHP strict typing)
            $data[$i]['id'] = (int)$data[$i]['id'];

            if ($data[$i]['estado'] == 1) {
                // --------- PERSONAL ACTIVO ---------
                $data[$i]['acciones'] = '
                <div class="d-flex align-items-center justify-content-center">
                    <div class="dropdown">
                        <a href="javascript:void(0);" 
                           class="btn btn-sm btn-icon dropdown-toggle hide-arrow" 
                           data-bs-toggle="dropdown" data-bs-boundary="viewport" data-bs-flip="false">
                            <i class="ti ti-dots-vertical" style="color:#004b93;"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="javascript:void(0);" onclick="btnEditarUser(' . $data[$i]['id'] . ');">
                                <i class="ti ti-pencil ti-xs me-2" style="color:#004b93;"></i> Editar Usuario
                            </a>
                            <a class="dropdown-item" href="javascript:void(0);" onclick="btnCambiarPass(' . $data[$i]['id'] . ');">
                                <i class="ti ti-key ti-xs me-2" style="color:#f59e0b;"></i> Cambiar Contraseña
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger" href="javascript:void(0);" onclick="btnEliminarUser(' . $data[$i]['id'] . ');">
                                <i class="ti ti-user-minus ti-xs me-2"></i> Desactivar Usuario
                            </a>
                        </div>
                    </div>
                </div>';
            } else {
                // --------- PERSONAL INACTIVO ---------
                $data[$i]['acciones'] = '
                <div class="d-flex align-items-center justify-content-center">
                    <div class="dropdown">
                        <a href="javascript:void(0);" 
                           class="btn btn-sm btn-icon dropdown-toggle hide-arrow" 
                           data-bs-toggle="dropdown" data-bs-boundary="viewport" data-bs-flip="false">
                            <i class="ti ti-dots-vertical text-muted"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item text-success" href="javascript:void(0);" onclick="btnReingresarUser(' . $data[$i]['id'] . ');">
                                <i class="ti ti-user-check ti-xs me-2"></i> Reactivar Usuario
                            </a>
                        </div>
                    </div>
                </div>';
            }
        }

        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }



    // Registrar o modificar
    public function registrar()
    {
        $id_usuario = $_POST['id_usuario'];
        $nombres = $_POST['nombres'];
        $apellidos = $_POST['apellidos'];
        $documento = $_POST['documento'];
        $celular = $_POST['celular'];
        $correo = $_POST['correo'];
        $rol = $_POST['rol'];
        $foto_actual = $_POST['foto_actual'] ?? '';
        $foto = $foto_actual;

        if (isset($_FILES['fotousuario']) && $_FILES['fotousuario']['error'] === UPLOAD_ERR_OK) {
            $tmp_name = $_FILES['fotousuario']['tmp_name'];
            $name = time() . '-' . basename($_FILES['fotousuario']['name']);
            $destino = 'Assets/img/avatars/' . $name;
            
            if (!is_dir('Assets/img/avatars')) {
                mkdir('Assets/img/avatars', 0777, true);
            }

            if (move_uploaded_file($tmp_name, $destino)) {
                $foto = $name;
                if (!empty($foto_actual) && $foto_actual !== 'default.png' && file_exists('Assets/img/avatars/' . $foto_actual)) {
                    @unlink('Assets/img/avatars/' . $foto_actual);
                }
            }
        }

        $password = $_POST['password'];
        $confirmar = $_POST['confirmar'];

        if (empty($nombres) || empty($apellidos) || empty($correo)) {
            $msg = array('msg' => 'Todos los campos obligatorios', 'icono' => 'warning', 'titulo' => 'ADVERTENCIA');
        }
        else {
            if ($id_usuario == "") {
                if ($password != $confirmar) {
                    $msg = array('msg' => 'Las contraseñas no coinciden', 'icono' => 'warning', 'titulo' => 'ADVERTENCIA');
                }
                else {
                    $hash = hash("SHA256", $password);
                    $data = $this->model->registrarUsuario($nombres, $apellidos, $documento, $foto, $celular, $correo, $hash, $rol);
                    if ($data == "ok") {
                        $msg = array('msg' => 'Usuario registrado con éxito', 'icono' => 'success', 'titulo' => 'ÉXITO');
                    }
                    elseif ($data == "existe") {
                        $msg = array('msg' => 'El correo o documento ya existe', 'icono' => 'warning', 'titulo' => 'DUPLICADO');
                    }
                    else {
                        $msg = array('msg' => 'Error al registrar usuario', 'icono' => 'error', 'titulo' => 'ERROR');
                    }
                }
            }
            else {
                $data = $this->model->modificarUsuario($id_usuario, $nombres, $apellidos, $documento, $celular, $correo, $rol, $foto);
                if ($data == "modificado") {
                    $msg = array('msg' => 'Usuario modificado correctamente', 'icono' => 'success', 'titulo' => 'ACTUALIZADO');
                }
                else {
                    $msg = array('msg' => 'Error al modificar usuario', 'icono' => 'error', 'titulo' => 'ERROR');
                }
            }
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }
    public function editar($id)
    {
        $id = (int)$id; // aseguramos que sea número
        $data = $this->model->getUsuarioPorId($id);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }

    public function eliminar($id)
    {
        $id = (int)$id;
        $data = $this->model->accionUsuario(0, $id);
        if ($data == 1) {
            $msg = array('msg' => 'Usuario dado de Baja', 'icono' => 'success', 'titulo' => 'ADVETENCIA ESTADO ACTUALIZADO !!!!');
        }
        else {
            $msg = array('msg' => 'Error no se puede activar', 'icono' => 'error', 'titulo' => 'ERROR !!!!');
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }


    public function reingresar($id)
    {
        $id = (int)$id; // forzamos a entero
        $data = $this->model->accionUsuario(1, $id);

        if ($data == 1) {
            $msg = array('msg' => 'Usuario activado', 'icono' => 'success', 'titulo' => 'USUARIO REINGRESADO !!!!');
        }
        else {
            $msg = array('msg' => 'Error no se puede activar', 'icono' => 'error', 'titulo' => 'ERROR !!!!');
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }


    public function cambiarPass()
    {
        $actual = $_POST['clave_actual'];
        $nueva = $_POST['clave_nueva'];
        $confirmar = $_POST['confirmar_clave'];

        if (empty($actual) || empty($nueva) || empty($confirmar)) {
            $mensaje = array('msg' => 'Todos los campos son obligatorios', 'icono' => 'warning', 'titulo' => 'ADVERTENCIA');
        }
        elseif ($nueva != $confirmar) {
            $mensaje = array('msg' => 'Las contraseñas no coinciden', 'icono' => 'warning', 'titulo' => 'ADVERTENCIA');
        }
        else {
            $id = $_SESSION['id_usuario'];
            $hash = hash("SHA256", $actual);
            $data = $this->model->getPass($hash, $id);

            if (!empty($data)) {
                $verificar = $this->model->modificarPass(hash("SHA256", $nueva), $id);
                if ($verificar == 1) {
                    $mensaje = array('msg' => 'Contraseña modificada con éxito', 'icono' => 'success', 'titulo' => 'ÉXITO');
                }
                else {
                    $mensaje = array('msg' => 'Error al modificar contraseña', 'icono' => 'error', 'titulo' => 'ERROR');
                }
            }
            else {
                $mensaje = array('msg' => 'La contraseña actual es incorrecta', 'icono' => 'warning', 'titulo' => 'ADVERTENCIA');
            }
        }
        echo json_encode($mensaje, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function salir()
    {
        session_destroy();
        header("location: " . base_url);
    }

    public function cambiarClaveAdmin()
    {
        if (empty($_SESSION['activo']) || ($_SESSION['rol'] !== 'ADMINISTRADOR' && $_SESSION['rol'] !== 'OPERADOR')) {
            echo json_encode("No autorizado", JSON_UNESCAPED_UNICODE);
            die();
        }

        $id = $_POST['id'] ?? '';
        $clave = $_POST['clave'] ?? '';

        if (empty($id) || empty($clave)) {
            echo json_encode("ID y contraseña son requeridos", JSON_UNESCAPED_UNICODE);
            die();
        }

        $hash = hash("SHA256", $clave);
        $res = $this->model->modificarPass($hash, (int)$id);

        if ($res == 1) {
            echo json_encode("ok", JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode("Error al cambiar contraseña", JSON_UNESCAPED_UNICODE);
        }
        die();
    }
}
