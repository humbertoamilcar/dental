<?php
class Administracion extends Controller{
	public function __construct(){
		session_start();
		if (empty($_SESSION["activo"])) {
			header("location: ".base_url);
		}
		parent::__construct();
	}

	public function index(){
		$data = $this->model->getEmpresa();
		$this->views->getView($this, "index", $data);
	}

	public function modificar(){
		$nombre      = $_POST['nombre']      ?? '';
		$tel         = $_POST['telefono']    ?? '';
		$dir         = $_POST['direccion']   ?? '';
		$mensaje     = $_POST['mensaje']     ?? '';
		$anio_fiscal = (int)($_POST['anio_fiscal'] ?? date('Y'));
		$ruc         = $_POST['ruc']         ?? '';
		$id          = (int)($_POST['id']    ?? 0);

		// Manejar subida del logo
		$logo = '';
		if (!empty($_FILES['logo']['name'])) {
			$ext         = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
			$allowed     = ['jpg', 'jpeg', 'png', 'webp', 'svg'];
			if (in_array($ext, $allowed)) {
				$dir_upload = __DIR__ . '/../Assets/img/empresa/';
				if (!is_dir($dir_upload)) mkdir($dir_upload, 0755, true);
				$nombre_logo = 'logo_empresa_' . time() . '.' . $ext;
				if (move_uploaded_file($_FILES['logo']['tmp_name'], $dir_upload . $nombre_logo)) {
					$logo = 'Assets/img/empresa/' . $nombre_logo;
				}
			}
		}

		$data = $this->model->modificar($nombre, $tel, $dir, $mensaje, $anio_fiscal, $ruc, $logo, $id);
		echo json_encode($data);
		die();
	}

}