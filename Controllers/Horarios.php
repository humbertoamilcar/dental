<?php
class Horarios extends Controller {
    public function __construct() {
        session_start();
        if (empty($_SESSION['activo'])) {
            header("location: " . BASE_URL);
        }
        parent::__construct();
    }
    
    public function index() {
        // Obtenemos los usuarios para mostrarlos en el select (preferiblemente los que son personal/médicos)
        $data['usuarios'] = $this->model->getUsuarios();
        $data['horarios_totales'] = $this->model->getHorarios();
        $this->views->getView($this, "index", $data);
    }
    
    public function listar() {
        $data = $this->model->getHorarios();
        for ($i = 0; $i < count($data); $i++) {
            // Forzar id a entero (evita error en JS/PHP strict typing)
            $data[$i]['id'] = (int)$data[$i]['id'];

            if ($data[$i]['estado'] == 1) {
                // --------- HORARIO ACTIVO ---------
                $data[$i]['acciones'] = '
                <div class="d-flex align-items-center justify-content-center">
                    <div class="dropdown">
                        <a href="javascript:void(0);" 
                           class="btn btn-sm btn-icon dropdown-toggle hide-arrow" 
                           data-bs-toggle="dropdown" data-bs-boundary="viewport" data-bs-flip="false">
                            <i class="ti ti-dots-vertical" style="color:#004b93;"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="javascript:void(0);" onclick="btnEditarHorario(' . $data[$i]['id'] . ');">
                                <i class="ti ti-pencil ti-xs me-2" style="color:#004b93;"></i> Editar Horario
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger" href="javascript:void(0);" onclick="btnEliminarHorario(' . $data[$i]['id'] . ');">
                                <i class="ti ti-trash ti-xs me-2"></i> Inactivar Horario
                            </a>
                        </div>
                    </div>
                </div>';
            } else {
                // --------- HORARIO INACTIVO ---------
                $data[$i]['acciones'] = '
                <div class="d-flex align-items-center justify-content-center">
                    <div class="dropdown">
                        <a href="javascript:void(0);" 
                           class="btn btn-sm btn-icon dropdown-toggle hide-arrow" 
                           data-bs-toggle="dropdown" data-bs-boundary="viewport" data-bs-flip="false">
                            <i class="ti ti-dots-vertical text-muted"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item text-success" href="javascript:void(0);" onclick="btnReingresarHorario(' . $data[$i]['id'] . ');">
                                <i class="ti ti-rotate-2 ti-xs me-2"></i> Activar Horario
                            </a>
                        </div>
                    </div>
                </div>';
            }
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }
    
    public function obtenerHorariosDia() {
        $id_usuario = $_GET['id_usuario'];
        $dia = $_GET['dia'];
        $data = $this->model->getHorariosPorDia($id_usuario, $dia);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }
    
    public function registrar() {
        $id_usuario = $_POST['id_usuario'];
        $dia = $_POST['dia'];
        $horarios_json = $_POST['horarios_seleccionados'];
        
        if (empty($id_usuario) || empty($dia)) {
            $msg = array('msg' => 'Debe seleccionar un médico y un día', 'icono' => 'warning');
        } else {
            $slots = json_decode($horarios_json, true);
            
            // Primero eliminamos los horarios existentes de ese usuario en ese día
            $this->model->eliminarHorariosDia($id_usuario, $dia);
            
            $insertados = 0;
            if (!empty($slots)) {
                foreach ($slots as $slot) {
                    $data = $this->model->registrarHorario($id_usuario, $dia, $slot['inicio'], $slot['fin']);
                    if ($data == "ok") {
                        $insertados++;
                    }
                }
            }
            
            $msg = array('msg' => "Horarios de $dia guardados correctamente ($insertados franjas)", 'icono' => 'success');
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }
    
    public function editar($id) {
        $data = $this->model->editarHorario($id);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }
    
    public function eliminar($id) {
        $data = $this->model->accionHorario(0, $id);
        if ($data == 1) {
            $msg = array('msg' => 'Horario inactivado correctamente', 'icono' => 'success');
        } else {
            $msg = array('msg' => 'Error al inactivar', 'icono' => 'error');
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }
    
    public function reingresar($id) {
        $data = $this->model->accionHorario(1, $id);
        if ($data == 1) {
            $msg = array('msg' => 'Horario activado correctamente', 'icono' => 'success');
        } else {
            $msg = array('msg' => 'Error al activar', 'icono' => 'error');
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function obtenerDatosMedico($id) {
        $data = $this->model->getMedicoPorId($id);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }
}
?>
