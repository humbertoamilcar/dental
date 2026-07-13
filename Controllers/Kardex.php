<?php
class Kardex extends Controller {
    public function __construct() {
        parent::__construct();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION["activo"])) {
            header("location: " . base_url . "Usuarios/login");
            exit;
        }
        if ($_SESSION['rol'] == 'Paciente') {
            header("location: " . base_url . "Dashboard");
            exit;
        }
    }

    public function index() {
        $this->views->getView($this, "index");
    }

    public function listar() {
        $data = $this->model->getProductosTodos();

        for ($i = 0; $i < count($data); $i++) {
            $data[$i]['id'] = (int)$data[$i]['id'];
            $data[$i]['precio_venta'] = "S/ " . number_format($data[$i]['precio_venta'], 2);

            if ($data[$i]['estado'] == 1) {
                $data[$i]['acciones'] = '
                    <div class="d-inline-block">
                        <a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" data-bs-boundary="viewport" data-bs-flip="false">
                            <i class="text-primary ti ti-dots-vertical"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end m-0">
                            <li><a class="dropdown-item" href="javascript:;" onclick="btnEditarProducto(' . $data[$i]['id'] . ');"><i class="ti ti-pencil me-1 text-primary"></i> Editar</a></li>
                            <li><a class="dropdown-item text-success" href="javascript:;" onclick="btnRegistrarEntrada(' . $data[$i]['id'] . ', \'' . htmlspecialchars($data[$i]['nombre'], ENT_QUOTES) . '\');"><i class="ti ti-circle-plus me-1 text-success"></i> Entrada Stock</a></li>
                            <li><a class="dropdown-item text-info" href="javascript:;" onclick="btnVerKardex(' . $data[$i]['id'] . ', \'' . htmlspecialchars($data[$i]['nombre'], ENT_QUOTES) . '\');"><i class="ti ti-report-analytics me-1 text-info"></i> Ver Kardex</a></li>
                            <li><a class="dropdown-item text-danger" href="javascript:;" onclick="btnEliminarProducto(' . $data[$i]['id'] . ');"><i class="ti ti-power me-1 text-danger"></i> Inactivar</a></li>
                        </ul>
                    </div>';
            } else {
                $data[$i]['acciones'] = '
                    <div class="d-inline-block">
                        <a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" data-bs-boundary="viewport" data-bs-flip="false">
                            <i class="text-primary ti ti-dots-vertical"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end m-0">
                            <li><a class="dropdown-item text-success" href="javascript:;" onclick="btnReingresarProducto(' . $data[$i]['id'] . ');"><i class="ti ti-circle-check me-1 text-success"></i> Activar</a></li>
                        </ul>
                    </div>';
            }
        }

        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function registrar() {
        $id = $_POST['id'] ?? '';
        $codigo = $_POST['codigo'];
        $nombre = $_POST['nombre'];
        $descripcion = $_POST['descripcion'] ?? '';
        $precio_venta = $_POST['precio_venta'];
        $stock_inicial = $_POST['stock_inicial'] ?? 0;

        if (empty($codigo) || empty($nombre) || empty($precio_venta)) {
            $msg = array('msg' => 'El código, nombre y precio de venta son obligatorios', 'icono' => 'warning', 'titulo' => 'ADVERTENCIA');
        } else {
            if (empty($id)) {
                $check = $this->model->getProductoPorCodigo($codigo);
                if ($check) {
                    $msg = array('msg' => 'El código de producto ya existe', 'icono' => 'warning', 'titulo' => 'ADVERTENCIA');
                } else {
                    $data = $this->model->registrarProducto($codigo, $nombre, $descripcion, (float)$precio_venta, (int)$stock_inicial);
                    if ($data == "ok") {
                        $msg = array('msg' => 'Producto registrado con éxito', 'icono' => 'success', 'titulo' => 'ÉXITO');
                    } else {
                        $msg = array('msg' => 'Error al registrar el producto', 'icono' => 'error', 'titulo' => 'ERROR');
                    }
                }
            } else {
                $data = $this->model->modificarProducto((int)$id, $codigo, $nombre, $descripcion, (float)$precio_venta);
                if ($data == "modificado") {
                    $msg = array('msg' => 'Producto modificado correctamente', 'icono' => 'success', 'titulo' => 'ACTUALIZADO');
                } else {
                    $msg = array('msg' => 'Error al modificar el producto', 'icono' => 'error', 'titulo' => 'ERROR');
                }
            }
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function editar($id) {
        $id = (int)$id;
        $data = $this->model->getProducto($id);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function eliminar($id) {
        $id = (int)$id;
        $data = $this->model->accionProducto(0, $id);
        if ($data == 1) {
            $msg = array('msg' => 'Producto dado de baja correctamente', 'icono' => 'success', 'titulo' => 'ÉXITO');
        } else {
            $msg = array('msg' => 'Error al dar de baja el producto', 'icono' => 'error', 'titulo' => 'ERROR');
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function reingresar($id) {
        $id = (int)$id;
        $data = $this->model->accionProducto(1, $id);
        if ($data == 1) {
            $msg = array('msg' => 'Producto activado correctamente', 'icono' => 'success', 'titulo' => 'ÉXITO');
        } else {
            $msg = array('msg' => 'Error al activar el producto', 'icono' => 'error', 'titulo' => 'ERROR');
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }

    // Registra una entrada (compra/abastecimiento con factura o boleta)
    public function registrarEntrada() {
        $id_producto = $_POST['id_producto_entrada'];
        $cantidad = $_POST['cantidad_entrada'];
        $precio_compra = $_POST['precio_compra_entrada'];
        $tipo_documento = $_POST['tipo_documento_entrada'];
        $numero_documento = $_POST['numero_documento_entrada'];
        $descripcion = $_POST['descripcion_entrada'] ?? '';

        if (empty($id_producto) || empty($cantidad) || empty($precio_compra) || empty($tipo_documento) || empty($numero_documento)) {
            $msg = array('msg' => 'Todos los campos son obligatorios', 'icono' => 'warning', 'titulo' => 'ADVERTENCIA');
        } else {
            $res = $this->model->registrarKardexEntrada((int)$id_producto, (int)$cantidad, (float)$precio_compra, $tipo_documento, $numero_documento, $descripcion);
            if ($res == "ok") {
                $msg = array('msg' => 'Entrada de stock registrada correctamente', 'icono' => 'success', 'titulo' => 'ÉXITO');
            } else {
                $msg = array('msg' => 'Error al registrar la entrada de stock', 'icono' => 'error', 'titulo' => 'ERROR');
            }
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }

    // Devuelve los movimientos del Kardex de un producto específico
    public function verKardex($id) {
        $id = (int)$id;
        $data = $this->model->getKardexMovimientos($id);
        for ($i = 0; $i < count($data); $i++) {
            $data[$i]['precio_unitario'] = "S/ " . number_format($data[$i]['precio_unitario'], 2);
            $data[$i]['tipo_movimiento_badge'] = ($data[$i]['tipo_movimiento'] == 'Entrada') ? 
                '<span class="badge bg-label-success">Entrada</span>' : 
                '<span class="badge bg-label-danger">Salida</span>';
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }
}
?>
