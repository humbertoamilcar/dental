<?php 
class AdministracionModel extends Query{
	
	public function __construct(){
		parent::__construct();
		// Agregar columnas si no existen
		try {
			$this->execute("ALTER TABLE configuracion ADD COLUMN IF NOT EXISTS anio_fiscal INT DEFAULT " . date('Y'));
		} catch (Throwable $e) {}
		try {
			$this->execute("ALTER TABLE configuracion ADD COLUMN IF NOT EXISTS logo VARCHAR(255) DEFAULT ''");
		} catch (Throwable $e) {}
		try {
			$this->execute("ALTER TABLE configuracion ADD COLUMN IF NOT EXISTS ruc VARCHAR(20) DEFAULT ''");
		} catch (Throwable $e) {}
	}

	public function getEmpresa(){
		$sql = "SELECT * FROM configuracion";
		$data = $this->select($sql);
		return $data;
	}

	public function modificar(string $nombre, string $tel, string $dir, string $mensaje, int $anio_fiscal, string $ruc, string $logo, int $id){
		if (!empty($logo)) {
			$sql = "UPDATE configuracion SET nombre=?, telefono=?, direccion=?, mensaje=?, anio_fiscal=?, ruc=?, logo=? WHERE id=?";
			$datos = [$nombre, $tel, $dir, $mensaje, $anio_fiscal, $ruc, $logo, $id];
		} else {
			$sql = "UPDATE configuracion SET nombre=?, telefono=?, direccion=?, mensaje=?, anio_fiscal=?, ruc=? WHERE id=?";
			$datos = [$nombre, $tel, $dir, $mensaje, $anio_fiscal, $ruc, $id];
		}
		$data = $this->save($sql, $datos);
		return ($data == 1) ? "ok" : "error";
	}
}
?>