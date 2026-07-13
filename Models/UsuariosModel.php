<?php

class UsuariosModel extends Query {
    private $id_usuario, $nombres, $apellidos, $documento, $foto, $celular, $correo, $password, $rol, $activo;

    public function __construct() {
        parent::__construct();
    }

    // Obtener usuario para login (Por correo o DNI)
    public function getUsuario(string $correo, string $password) {
        $sql = "SELECT u.*, r.descripcion AS rol
                FROM usuarios u
                INNER JOIN rol r ON u.rol = r.id_rol
                WHERE (u.correo = ? OR u.documento = ?) AND u.password = ? AND u.activo = 1
                LIMIT 1";
        $datos = array($correo, $correo, $password);
        return $this->select($sql, $datos);
    }

    // Obtener paciente para login (Por correo o DNI)
    public function getPacienteLogin(string $usuario, string $password) {
        // En la tabla pacientes, el estado = 1 significa activo.
        // Simularemos las columnas de sesión que usa el sistema.
        $sql = "SELECT 
                    id AS id_usuario, 
                    nombres, 
                    apellidos, 
                    correo, 
                    'Paciente' AS rol, 
                    '' AS foto 
                FROM pacientes 
                WHERE (correo = ? OR dni = ?) AND password = ? AND estado = 1
                LIMIT 1";
        $datos = array($usuario, $usuario, $password);
        return $this->select($sql, $datos);
    }

    public function actualizarIngresos(string $correo, string $password){
        $sqlSelect = "SELECT ingresos FROM usuarios WHERE correo = ? AND password = ?";
        $usuario = $this->select($sqlSelect, [$correo, $password]);

        if (empty($usuario)) {
            return ['status' => false, 'message' => 'Usuario no encontrado'];
        }

        $nuevosIngresos = intval($usuario['ingresos']) + 1;

        $sqlUpdate = "UPDATE usuarios SET ingresos = ? WHERE correo = ? AND password = ?";
        $params = [$nuevosIngresos, $correo, $password];
        $actualizado = $this->save($sqlUpdate, $params);

        return [
            'status' => $actualizado ? true : false,
            'ingresos' => $nuevosIngresos
        ];
    }

    public function registrarAccesoPaciente(int $id_paciente) {
        $sql = "INSERT INTO accesos_pacientes (id_paciente) VALUES (?)";
        $this->save($sql, [$id_paciente]);
    }

    public function getUsuarioPorId(int $id) {
        $sql = "SELECT u.* 
        FROM usuarios u
        WHERE u.id_usuario = ? AND u.activo = 1
        LIMIT 1";
        $datos = array($id);
        return $this->select($sql, $datos);
    }

    public function getRol(){
        $sql="SELECT * FROM rol";
        $data=$this->selectAll($sql);
        return $data;
    }

    public function getUsuarios() {
        $sql = "SELECT 
                    u.id_usuario AS id, 
                    u.nombres AS nombre, 
                    u.nombres,
                    u.apellidos,
                    u.documento AS dni,
                    u.celular,
                    u.correo,
                    u.rol,
                    r.descripcion AS rol_nombre,
                    u.foto AS fotousuario,
                    u.ingresos,
                    u.creado_en AS fecharegistro, 
                    u.activo AS estado,
                    'personal' AS tipo_registro
                FROM usuarios u
                INNER JOIN rol r ON u.rol = r.id_rol
                WHERE u.rol != 6";
        return $this->selectAll($sql);
    }

    // ✅ Registrar usuario
    public function registrarUsuario(string $nombres, string $apellidos,
                                     string $documento, string $foto, string $celular, string $correo,
                                     string $password, string $rol) 
    {
        $this->nombres=$nombres;
        $this->apellidos=$apellidos;
        $this->documento=$documento;
        $this->foto=$foto;
        $this->celular=$celular;
        $this->correo=$correo;
        $this->password=$password;
        $this->rol=$rol;

        $verificar = "SELECT * FROM usuarios WHERE correo=? OR documento=?";
        $existe = $this->select($verificar, array($correo, $documento));

        if (empty($existe)) {
            $sql = "INSERT INTO usuarios 
                        (nombres, apellidos, documento, celular, correo, password, rol, foto) 
                    VALUES (?,?,?,?,?,?,?,?)";
            $datos = array($nombres, $apellidos, $documento, $celular, $correo, $password, $rol, $foto);
            $data = $this->save($sql, $datos);
            return ($data == 1) ? "ok" : "error";
        } else {
            return "existe";
        }
    }

    // ✅ Editar usuario por ID
    public function editarUsuario(int $id_usuario) {
        $sql = "SELECT * FROM usuarios WHERE id_usuario=?";
        return $this->select($sql, array($id_usuario));
    }

    // ✅ Modificar usuario
    public function modificarUsuario(int $id_usuario, string $nombres, string $apellidos,
                                     string $documento, string $celular, string $correo,
                                     string $rol, string $foto = '') 
    {
        if ($foto !== '') {
            $sql = "UPDATE usuarios 
                    SET nombres=?, apellidos=?, documento=?, celular=?, correo=?, rol=?, foto=? 
                    WHERE id_usuario=?";
            $datos = array($nombres, $apellidos, $documento, $celular, $correo, $rol, $foto, $id_usuario);
        } else {
            $sql = "UPDATE usuarios 
                    SET nombres=?, apellidos=?, documento=?, celular=?, correo=?, rol=? 
                    WHERE id_usuario=?";
            $datos = array($nombres, $apellidos, $documento, $celular, $correo, $rol, $id_usuario);
        }
        $data = $this->save($sql, $datos);
        return ($data == 1) ? "modificado" : "error";
    }

    // ✅ Cambiar estado (activar/desactivar)
    public function accionUsuario(int $activo, int $id_usuario) {
        $sql = "UPDATE usuarios SET activo=? WHERE id_usuario=?";
        $datos = array($activo, $id_usuario);
        
        return $this->save($sql, $datos);
    }

    // ✅ Verificar contraseña
    public function getPass(string $password, int $id_usuario) {
        $sql = "SELECT id_usuario FROM usuarios WHERE password=? AND id_usuario=?";
        return $this->select($sql, array($password, $id_usuario));
    }

    // ✅ Modificar contraseña
    public function modificarPass(string $password, int $id_usuario) {
        $sql = "UPDATE usuarios SET password=? WHERE id_usuario=?";
        return $this->save($sql, array($password, $id_usuario));
    }
}
