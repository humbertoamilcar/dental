<?php
class Servicios extends Controller {
    public function __construct() {
        parent::__construct();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION["activo"])) {
            header("location: " . base_url . "Usuarios/login");
            exit;
        }
    }

    public function index() {
        $this->views->getView($this, "index");
    }

    public function listar() {
        $data = $this->model->getServicios();

        for ($i = 0; $i < count($data); $i++) {
            $data[$i]['id'] = (int)$data[$i]['id'];
            $data[$i]['monto_crudo'] = (float)$data[$i]['monto']; // Mantener monto para lógica de DataTable
            $data[$i]['monto'] = "S/ " . number_format($data[$i]['monto'], 2);

            if ($data[$i]['estado'] == 1) {
                $data[$i]['acciones'] = '
                    <div class="d-inline-block">
                        <a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" data-bs-boundary="viewport" data-bs-flip="false">
                            <i class="text-primary ti ti-dots-vertical"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end m-0">
                            <li><a class="dropdown-item" href="javascript:;" onclick="btnEditarServicio(' . $data[$i]['id'] . ');"><i class="ti ti-pencil me-1 text-primary"></i> Editar</a></li>
                            <li><a class="dropdown-item text-danger" href="javascript:;" onclick="btnEliminarServicio(' . $data[$i]['id'] . ');"><i class="ti ti-power text-danger me-1"></i> Inactivar</a></li>
                        </ul>
                    </div>';
            } else {
                $data[$i]['acciones'] = '
                    <div class="d-inline-block">
                        <a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" data-bs-boundary="viewport" data-bs-flip="false">
                            <i class="text-primary ti ti-dots-vertical"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end m-0">
                            <li><a class="dropdown-item text-success" href="javascript:;" onclick="btnReingresarServicio(' . $data[$i]['id'] . ');"><i class="ti ti-check text-success me-1"></i> Activar</a></li>
                        </ul>
                    </div>';
            }
        }

        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function registrar() {
        $id = $_POST['id'] ?? '';
        $servicio = $_POST['servicio'];
        $monto = $_POST['monto'];
        $descripcion = $_POST['descripcion'] ?? '';

        if (empty($servicio) || empty($monto)) {
            $msg = array('msg' => 'El servicio y monto son obligatorios', 'icono' => 'warning', 'titulo' => 'ADVERTENCIA');
        } else {
            if (empty($id)) {
                $data = $this->model->registrarServicio($servicio, (float)$monto, $descripcion);
                if ($data == "ok") {
                    $msg = array('msg' => 'Servicio registrado con éxito', 'icono' => 'success', 'titulo' => 'ÉXITO');
                } else {
                    $msg = array('msg' => 'Error al registrar servicio', 'icono' => 'error', 'titulo' => 'ERROR');
                }
            } else {
                $data = $this->model->modificarServicio((int)$id, $servicio, (float)$monto, $descripcion);
                if ($data == "modificado") {
                    $msg = array('msg' => 'Servicio modificado correctamente', 'icono' => 'success', 'titulo' => 'ACTUALIZADO');
                } else {
                    $msg = array('msg' => 'Error al modificar servicio', 'icono' => 'error', 'titulo' => 'ERROR');
                }
            }
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function editar($id) {
        $id = (int)$id;
        $data = $this->model->getServicio($id);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function eliminar($id) {
        $id = (int)$id;
        $data = $this->model->eliminarServicio($id);
        if ($data == 1) {
            $msg = array('msg' => 'Servicio dado de baja correctamente', 'icono' => 'success', 'titulo' => 'ÉXITO');
        } else {
            $msg = array('msg' => 'Error al dar de baja el servicio', 'icono' => 'error', 'titulo' => 'ERROR');
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function reingresar($id) {
        $id = (int)$id;
        $data = $this->model->accionServicio(1, $id);
        if ($data == 1) {
            $msg = array('msg' => 'Servicio reingresado correctamente', 'icono' => 'success', 'titulo' => 'ÉXITO');
        } else {
            $msg = array('msg' => 'Error al reingresar el servicio', 'icono' => 'error', 'titulo' => 'ERROR');
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }
}
?>
