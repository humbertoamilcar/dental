<?php 
class Roles extends Controller{
	
	public function __construct(){
		session_start();
		if (empty($_SESSION["activo"])) {
			header("location: ".base_url);
		}
		parent::__construct();
	}

	public function index()
	{
		$data['roles'] = $this->model->Listar('rol');
		$this->views->getView($this,"index", $data);
	}

	public function arqueo()
	{
		$this->views->getView($this,"arqueo");
	}

public function listar()
{
    $data = $this->model->Listar('rol');

    for ($i = 0; $i < count($data); $i++) {

        // Mantener valor REAL del estado (1 o 0)
        $estadoReal = $data[$i]['estado'];

        // Estado visual (badge)
        if ((int)$estadoReal === 1) {
            $data[$i]['estado_badge'] = '
                <span class="badge bg-label-success">Rol Activo</span>';
        } else {
            $data[$i]['estado_badge'] = '
                <span class="badge bg-label-danger">Rol Inactivo</span>';
        }

        // Acciones dinámicas
        if ((int)$estadoReal === 1) {

            // --------- ACTIVO ---------
            $data[$i]['acciones'] = '
                <div class="d-flex align-items-center justify-content-center">
                    
                    <div class="dropdown">
                        <a href="javascript:void(0);" 
                           class="btn btn-sm btn-icon dropdown-toggle hide-arrow" 
                           data-bs-toggle="dropdown" data-bs-boundary="viewport" data-bs-flip="false">
                            <i class="ti ti-dots-vertical text-muted"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="javascript:void(0);" onclick="verDetallesRol(' . $data[$i]['id_rol'] . ');">
                                <i class="ti ti-list ti-xs me-1"></i> Detalles
                            </a>
                            <a class="dropdown-item" href="javascript:void(0);" onclick="verDatosRol(' . $data[$i]['id_rol'] . ');">
                                <i class="ti ti-search ti-xs me-1"></i> Ver Datos
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger" href="javascript:void(0);" onclick="btnEliminarRol(' . $data[$i]['id_rol'] . ');">
                                <i class="ti ti-trash ti-xs me-1"></i> Poner en Inactivo
                            </a>
                        </div>
                    </div>

                    <a href="javascript:void(0);" onclick="btnEditarRol(' . $data[$i]['id_rol'] . ');" 
                       class="btn btn-sm btn-icon text-primary">
                        <i class="ti ti-pencil ti-sm"></i>
                    </a>

                </div>';
        } else {

            // --------- INACTIVO ---------
            $data[$i]['acciones'] = '
                <div class="d-flex align-items-center justify-content-center">

                    <div class="dropdown">
                        <a href="javascript:void(0);" 
                           class="btn btn-sm btn-icon dropdown-toggle hide-arrow" 
                           data-bs-toggle="dropdown" data-bs-boundary="viewport" data-bs-flip="false">
                            <i class="ti ti-dots-vertical text-muted"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="javascript:void(0);" onclick="verDetallesRol(' . $data[$i]['id_rol'] . ');">
                                <i class="ti ti-list ti-xs me-1"></i> Detalles
                            </a>
                            <a class="dropdown-item" href="javascript:void(0);" onclick="verDatosRol(' . $data[$i]['id_rol'] . ');">
                                <i class="ti ti-search ti-xs me-1"></i> Ver Datos
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-success" href="javascript:void(0);" onclick="btnReingresarRol(' . $data[$i]['id_rol'] . ');">
                                <i class="ti ti-check ti-xs me-1"></i> Poner en Activo
                            </a>
                        </div>
                    </div>
                    
                    <a href="javascript:void(0);" class="btn btn-sm btn-icon text-muted disabled">
                        <i class="ti ti-pencil ti-sm"></i>
                    </a>

                </div>';
        }
    }

    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    die();
}


	
	
	public function registrar(){
		
		$caja=$_POST['rol'];
		$id=$_POST['id'];
		if (empty($caja)) 
		{
			$msg="El campo es Obligatorio";
		
		}else{
			if ($id=="") {
					$data=$this->model->registrarCaja($caja);
					if ($data=="ok") {
						$msg=array('msg'=>"Rol registrado con éxito",'icono'=>'success');
					}else if($data=="existe"){
						$msg=array('msg'=>"El Rol a registrar: ". $caja ." ya existe",'icono'=>'warning');
					}else{
						$msg=array('msg'=>"Error al registrar al Nuevo Rol",'icono'=>'error');
					}
			}else{
				$data=$this->model->modificarCaja( $caja, $id);
				if ($data=="modificado") {
					$msg=array('msg'=>"Rol modificado con éxito",'icono'=>'success');
				}else{
					$msg=array('msg'=>"Error al modificar el Rol",'icono'=>'error');
				}	
			}
			
		}
		echo json_encode($msg, JSON_UNESCAPED_UNICODE);
		die();
	}

	public function abrirArqueo(){
		
		$monto_inicial=$_POST['monto_inicial'];
		$fecha_apertura=date('Y-m-d');
		$id_usuario=$_SESSION['id_usuario'];
		$id=$_SESSION['id'];
		if (empty($monto_inicial) ) 
		{
			$msg=array('msg'=>'El Campo es obligatorios','icono'=>'warning','mensaje'=>'MENSAJE');
					
		}else{
					
					if ($id == "") {
						$data=$this->model->registrarArqueo($id_usuario,$monto_inicial,$fecha_apertura);
					if ($data=="ok") {
							$msg=array('msg'=>'Caja abierta con exito','icono'=>'success','mensaje'=>'MENSAJE');
					}else if($data=="existe"){
						
							$msg=array('msg'=>'La Caja ya esta abierta, si desea inicializar de nuevo elimine la caja aperturada','icono'=>'warning','mensaje'=>'MENSAJE');
					}else{
							$msg=array('msg'=>'Error al abrir la caja','icono'=>'error','mensaje'=>'MENSAJE');
					}
					}else{
						$data['monto_total']=$this->model->getVentas($id_usuario);
						$data['total_ventas']=$this->model->getTotalVentas($id_usuario);
						$data['inicial']=$this->model->getMontoInicial($id_usuario);
						$data=$this->model->actualizarArqueo($id_usuario,$monto_inicial,$fecha_apertura);
					if ($data=="ok") {
							$msg=array('msg'=>'Caja abierta con exito','icono'=>'success','mensaje'=>'MENSAJE');
					}else if($data=="existe"){
						
							$msg=array('msg'=>'La Caja ya esta abierta, si desea inicializar de nuevo elimine la caja aperturada','icono'=>'warning','mensaje'=>'MENSAJE');
					}else{
							$msg=array('msg'=>'Error al abrir la caja','icono'=>'error','mensaje'=>'MENSAJE');
					}

					}
			
			}
	
		echo json_encode($msg, JSON_UNESCAPED_UNICODE);
		die();
	}

	public function listar_arqueo()
	{
		$data=$this->model->getCajas('cierre_caja');
		

		for ($i=0; $i < count($data); $i++) {
			if ($data[$i]['estado'] == 1) {
			$data[$i]['estado']='<div class="demo-inline-spacing">
					                    <span class="badge rounded-pill bg-primary bg-glow">
					                    <i class="ti ti-sun"></i>
					                    CAJA ABIERTA</span>
					                </div>';

				$data[$i]['acciones']='
                              <div class="btn-group">
					                      <button type="button" class="btn btn-primary dropdown-toggle waves-effect waves-light show"
					                        data-bs-toggle="dropdown" data-bs-boundary="viewport" data-bs-flip="false" aria-expanded="true">
					                        <i class="ti ti-menu-2 ti-xs me-1"> </i>	

					                        Acciones
					                      </button>
					                      <ul class="dropdown-menu">
					                        <li><a class="dropdown-item" href="#" onclick="btnEliminarCaja('.$data[$i]['id'].');"> <i class="fa fa-eraser  font-size-16 text-danger me-1"></i> Eliminar</a></li>
					                        <li><a class="dropdown-item" href="#" onclick="btnEditarCaja('.$data[$i]['id'].');"> <i class="fa fa-pencil text-warning text-success me-1"></i>Editar</a></li>
					                        
					                        <li>
					                          <hr class="dropdown-divider" />
					                        </li>
					                        <li><a class="dropdown-item" href="#" onclick="btnAsignarPass('.$data[$i]['id'].');"><i class="fa fa-key font-size-16 text-danger me-1"></i> Nueva Contraseña</a></li>
					                      </ul>
					                    </div>';
			}else{
				$data[$i]['estado']='<div class="demo-inline-spacing">
					                    <span class="badge rounded-pill bg-warning bg-glow">
					                    <i class="ti ti-folder"></i>
					                    CAJA CERRADA</span>
					                </div>';
				$data[$i]['acciones']='<div class="btn-group">
                       <button type="button" class="btn btn-danger dropdown-toggle waves-effect waves-light show"
					                        data-bs-toggle="dropdown" data-bs-boundary="viewport" data-bs-flip="false" aria-expanded="true">
					                        <i class="ti ti-menu-2 ti-xs me-1"> </i>
                        Acciones
                      </button>
                      <ul class="dropdown-menu">
                        <li>
                          <hr class="dropdown-divider" />
                        </li>
                        <li><a class="dropdown-item" href="#" onclick="btnReingresarCaja('.$data[$i]['id'].');" > <i class="fa fa-check text-warning text-success me-1 " ></i>Activar</a></li>
                      </ul>
                    </div>
				';



			
			}
			
			
		}
		echo json_encode($data, JSON_UNESCAPED_UNICODE);
		die();

	}
	

	public function editar($id)
	{
		$data=$this->model->editarCaja($id);
		echo json_encode($data,JSON_UNESCAPED_UNICODE);
		die();
	}

	public function eliminar($id){
		$data=$this->model->accionCaja(0,$id);
		if ($data==1) {
			$msg=array('msg'=>"Rol dado de baja", 'icono'=>"success");
		}else{
			$msg=array('msg'=>"Error al eliminar el Rol. DATA: " . json_encode($data), 'icono'=>"error");
		}
		echo json_encode($msg, JSON_UNESCAPED_UNICODE);
		die();

	}

	public function reingresar($id){
		$data=$this->model->accionCaja(1,$id);
		if ($data==1) {
			$msg=array('msg'=>"Rol activado exitosamente", 'icono'=>"success");
		}else{
			$msg=array('msg'=>"Error al activar el Rol", 'icono'=>"error");
		}
		echo json_encode($msg, JSON_UNESCAPED_UNICODE);
		die();

	}

	public function getVentas(){
		$id_usuario=$_SESSION['id_usuario'];
		$data['monto_total']=$this->model->getVentas($id_usuario);
		$data['total_ventas']=$this->model->getTotalVentas($id_usuario);
		$data['inicial']=$this->model->getMontoInicial($id_usuario);
		$data['monto_general']=$data['monto_total']['total']+$data['inicial']['monto_inicial'];

		echo json_encode($data,JSON_UNESCAPED_UNICODE);
		die();


	}



}


 ?>
