<?php 
class DashboardModel extends Query{
	public function __construct() {
        parent::__construct();
        try {
            $this->execute("ALTER TABLE pacientes ADD COLUMN foto VARCHAR(255) DEFAULT 'default.png'");
        } catch (Throwable $e) {}
        try {
            $this->execute("CREATE TABLE IF NOT EXISTS caja_chica_ingresos (
                id INT AUTO_INCREMENT PRIMARY KEY,
                monto DECIMAL(10,2) NOT NULL,
                descripcion VARCHAR(255) NOT NULL,
                fecha DATE NOT NULL,
                tipo VARCHAR(20) DEFAULT 'Ingreso',
                creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");
        } catch (Throwable $e) {}
        try {
            $this->execute("ALTER TABLE caja_chica_ingresos ADD COLUMN tipo VARCHAR(20) DEFAULT 'Ingreso'");
        } catch (Throwable $e) {}
    }

	public function getDatos($table, $id_odontologo = null){
        if ($table == 'usuarios') {
            if ($id_odontologo !== null) {
                $sql = "SELECT 
                            (SELECT count(*) FROM usuarios u INNER JOIN rol r ON u.rol = r.id_rol WHERE r.descripcion IN ('ODONTOLOGO', 'OPERADOR')) AS total_general,
                            (SELECT count(*) FROM usuarios u INNER JOIN rol r ON u.rol = r.id_rol WHERE r.descripcion IN ('ODONTOLOGO', 'OPERADOR') AND YEAR(u.creado_en) < YEAR(CURDATE())) AS total, 
                            (SELECT count(*) FROM usuarios u INNER JOIN rol r ON u.rol = r.id_rol WHERE r.descripcion IN ('ODONTOLOGO', 'OPERADOR') AND YEAR(u.creado_en) = YEAR(CURDATE())) AS total_este_anio";
            } else {
                $sql = "SELECT 
                            (SELECT count(*) FROM usuarios) AS total_general,
                            (SELECT count(*) FROM usuarios WHERE YEAR(creado_en) < YEAR(CURDATE())) AS total, 
                            (SELECT count(*) FROM usuarios WHERE YEAR(creado_en) = YEAR(CURDATE())) AS total_este_anio";
            }
        } else if ($table == 'pacientes' || $table == 'clientes') {
            $sql = "SELECT 
                        (SELECT count(*) FROM pacientes) AS total_general,
                        (SELECT count(*) FROM pacientes WHERE YEAR(creado_en) < YEAR(CURDATE())) AS total, 
                        (SELECT count(*) FROM pacientes WHERE YEAR(creado_en) = YEAR(CURDATE())) AS total_este_anio";
        } else if ($table == 'ingresos') {
            if ($id_odontologo !== null) {
                $sql = "SELECT ingresos AS total FROM usuarios WHERE id_usuario = $id_odontologo";
            } else {
                $sql = "SELECT SUM(ingresos) AS total FROM usuarios";
            }
        } else if ($table == 'odontologos') {
            $sql = "SELECT count(*) AS total FROM usuarios u INNER JOIN rol r ON u.rol = r.id_rol WHERE r.descripcion = 'ODONTOLOGO'";
        } else {
            $sql = "SELECT count(*) AS total FROM $table";
        }
        return $this->select($sql);
    }

    public function getMonto($id_odontologo = null){
        if ($id_odontologo !== null) {
            $sql = "SELECT SUM(p.monto) AS suma_total_ventas FROM pagos p INNER JOIN citas c ON p.id_cita = c.id WHERE p.estado != 'Anulado' AND c.id_odontologo = $id_odontologo";
        } else {
            $sql = "SELECT SUM(monto) AS suma_total_ventas FROM pagos WHERE estado != 'Anulado'";
        }
        $data = $this->select($sql);
        if (empty($data['suma_total_ventas'])) {
            $data['suma_total_ventas'] = 0;
        }
        return $data;
    }

    public function getCitas($id_odontologo = null){
        if ($id_odontologo !== null) {
            $sql = "SELECT 
                        (SELECT count(*) FROM citas WHERE YEAR(fecha) = YEAR(CURDATE()) AND id_odontologo = $id_odontologo) AS total_este_anio,
                        (SELECT count(*) FROM citas WHERE YEAR(fecha) = YEAR(CURDATE()) - 1 AND id_odontologo = $id_odontologo) AS total_anio_pasado,
                        (SELECT count(*) FROM citas WHERE YEAR(fecha) = YEAR(CURDATE()) - 2 AND id_odontologo = $id_odontologo) AS total_dos_anios_atras";
        } else {
            $sql = "SELECT 
                        (SELECT count(*) FROM citas WHERE YEAR(fecha) = YEAR(CURDATE())) AS total_este_anio,
                        (SELECT count(*) FROM citas WHERE YEAR(fecha) = YEAR(CURDATE()) - 1) AS total_anio_pasado,
                        (SELECT count(*) FROM citas WHERE YEAR(fecha) = YEAR(CURDATE()) - 2) AS total_dos_anios_atras";
        }
        return $this->select($sql);
    }

    public function getStockVendidos(){
        return [];
    }

    public function getCusuarios(){
        return [];
    }

    public function getLproductos(){
        return [];
    }

    public function getTopUsuario($id_odontologo = null){
        $sql = "SELECT 
                    u.id_usuario AS id, 
                    CONCAT(u.nombres, ' ', u.apellidos) AS nombre, 
                    r.descripcion AS rol, 
                    'Clínica Dental' AS empresa, 
                    u.foto AS fotousuario, 
                    u.ingresos, 
                    u.ingresos AS note, 
                    0 AS anulados,
                    u.creado_en,
                    u.ingresos AS status
                FROM usuarios u 
                INNER JOIN rol r ON u.rol = r.id_rol ";
        if ($id_odontologo !== null) {
            $sql .= " WHERE r.descripcion IN ('ODONTOLOGO', 'OPERADOR') ";
        }
        $sql .= " ORDER BY u.ingresos DESC 
                LIMIT 10";
        return $this->selectAll($sql);
    }

    public function getTopProductos() {
        return [];
    }
    public function getEventosCitas($id_odontologo = null) {
        $sql = "SELECT c.*, p.nombres AS paciente_nombres, p.apellidos AS paciente_apellidos, p.fecha_nacimiento, u.nombres AS odontologo_nombres, u.apellidos AS odontologo_apellidos 
                FROM citas c 
                INNER JOIN pacientes p ON c.id_paciente = p.id
                INNER JOIN usuarios u ON c.id_odontologo = u.id_usuario";
        if ($id_odontologo !== null) {
            $sql .= " WHERE c.id_odontologo = $id_odontologo";
        }
        return $this->selectAll($sql);
    }
    public function getAtencionesSemana($id_odontologo = null) {
        // Obtenemos atenciones de la semana actual (Lunes a Domingo)
        $sql = "SELECT 
                    DAYOFWEEK(fecha) AS dia_semana, 
                    COUNT(*) AS total 
                FROM citas 
                WHERE estado != 'Cancelada' 
                AND YEARWEEK(fecha, 1) = YEARWEEK(CURDATE(), 1)";
        if ($id_odontologo !== null) {
            $sql .= " AND id_odontologo = $id_odontologo";
        }
        $sql .= " GROUP BY dia_semana 
                ORDER BY dia_semana";
        return $this->selectAll($sql);
    }
    public function getRankingIngresos($id_odontologo = null) {
        $sql = "SELECT u.nombres, u.apellidos, r.descripcion AS rol, u.ingresos 
                FROM usuarios u 
                INNER JOIN rol r ON u.rol = r.id_rol ";
        if ($id_odontologo !== null) {
            $sql .= " WHERE r.descripcion IN ('ODONTOLOGO', 'OPERADOR') ";
        }
        $sql .= " ORDER BY u.ingresos DESC LIMIT 5";
        return $this->selectAll($sql);
    }

    public function getEstadisticasPaciente(int $id_paciente) {
        // 1. Citas
        $sql_citas = "SELECT 
            COUNT(*) as total_historico,
            SUM(CASE WHEN YEAR(fecha) < YEAR(CURDATE()) THEN 1 ELSE 0 END) as total_pasado,
            SUM(CASE WHEN YEAR(fecha) = YEAR(CURDATE()) THEN 1 ELSE 0 END) as total_actual
        FROM citas WHERE id_paciente = $id_paciente AND estado != 'Cancelada'";
        $citas = $this->select($sql_citas);

        // 2. Ingresos
        $sql_ingresos = "SELECT 
            COUNT(*) as total_historico,
            SUM(CASE WHEN YEAR(fecha_acceso) < YEAR(CURDATE()) THEN 1 ELSE 0 END) as total_pasado,
            SUM(CASE WHEN YEAR(fecha_acceso) = YEAR(CURDATE()) THEN 1 ELSE 0 END) as total_actual
        FROM accesos_pacientes WHERE id_paciente = $id_paciente";
        $ingresos = $this->select($sql_ingresos);

        // 3. Deuda
        $sql_proforma = "SELECT monto_total FROM proformas WHERE id_paciente = $id_paciente";
        $prof = $this->select($sql_proforma);
        $total_proforma = !empty($prof) ? floatval($prof['monto_total']) : 0;

        $sql_pagos = "SELECT SUM(monto) as total_pagado FROM pagos WHERE id_paciente = $id_paciente AND estado != 'Anulado'";
        $pag = $this->select($sql_pagos);
        $total_pagado = !empty($pag['total_pagado']) ? floatval($pag['total_pagado']) : 0;

        $deuda = [
            'total' => $total_proforma,
            'pagado' => $total_pagado,
            'saldo' => max(0, $total_proforma - $total_pagado)
        ];

        // 4. Tratamientos
        $sql_odonto = "SELECT datos_json FROM odontogramas WHERE id_paciente = $id_paciente ORDER BY id DESC LIMIT 1";
        $odonto = $this->select($sql_odonto);
        
        $total_tratamientos = 0;
        if (!empty($odonto)) {
            $datos = json_decode($odonto['datos_json'], true);
            if (is_array($datos)) {
                $total_tratamientos = count($datos);
            }
        }

        return [
            'citas' => [
                'historico' => $citas['total_historico'] ?? 0,
                'pasado' => $citas['total_pasado'] ?? 0,
                'actual' => $citas['total_actual'] ?? 0
            ],
            'ingresos' => [
                'historico' => $ingresos['total_historico'] ?? 0,
                'pasado' => $ingresos['total_pasado'] ?? 0,
                'actual' => $ingresos['total_actual'] ?? 0
            ],
            'deuda' => $deuda,
            'tratamientos' => [
                'totales' => $total_tratamientos,
                'realizados' => $total_tratamientos, // Acordado con el usuario
                'pendientes' => 0
            ]
        ];
    }

    public function getHistorialPagosPaciente($id_paciente) {
        $sql = "SELECT p.*, c.motivo FROM pagos p LEFT JOIN citas c ON p.id_cita = c.id WHERE p.id_paciente = $id_paciente ORDER BY p.fecha_pago DESC";
        return $this->selectAll($sql);
    }

    public function getDatosPaciente($id_paciente) {
        $sql = "SELECT id, nombres, apellidos, dni, telefono, direccion, correo, foto FROM pacientes WHERE id = $id_paciente";
        return $this->select($sql);
    }

    public function getOdontologos() {
        $sql = "SELECT u.id_usuario AS id, u.nombres, u.apellidos, r.descripcion AS rol_nombre 
                FROM usuarios u 
                INNER JOIN rol r ON u.rol = r.id_rol 
                WHERE r.descripcion IN ('ODONTOLOGO', 'ADMINISTRADOR', 'OPERADOR') 
                AND u.activo = 1";
        return $this->selectAll($sql);
    }

    public function registrarIngresoCaja(float $monto, string $descripcion, string $fecha, string $tipo = 'Ingreso') {
        $sql = "INSERT INTO caja_chica_ingresos (monto, descripcion, fecha, tipo) VALUES (?,?,?,?)";
        return $this->save($sql, [$monto, $descripcion, $fecha, $tipo]);
    }

    public function getIngresosCajaPorFecha(string $fecha) {
        $sql1 = "SELECT monto, descripcion, tipo, DATE_FORMAT(creado_en, '%H:%i') AS hora 
                 FROM caja_chica_ingresos 
                 WHERE fecha = ?";
        $manuales = $this->selectAll($sql1, [$fecha]);

        $sql2 = "SELECT p.monto, CONCAT('Cobro: ', pac.nombres, ' ', pac.apellidos) AS descripcion, 'Ingreso' AS tipo, DATE_FORMAT(p.fecha_pago, '%H:%i') AS hora 
                 FROM pagos p 
                 INNER JOIN pacientes pac ON p.id_paciente = pac.id 
                 WHERE DATE(p.fecha_pago) = ? AND p.estado != 'Anulado'";
        $cobros = $this->selectAll($sql2, [$fecha]);

        $todos = array_merge($manuales, $cobros);

        usort($todos, function($a, $b) {
            return strcmp($a['hora'], $b['hora']);
        });

        return $todos;
    }

    public function getIngresosHoy($id_odontologo = null) {
        if ($id_odontologo !== null) {
            $sql2 = "SELECT SUM(p.monto) AS total FROM pagos p INNER JOIN citas c ON p.id_cita = c.id WHERE DATE(p.fecha_pago) = CURDATE() AND p.estado != 'Anulado' AND c.id_odontologo = $id_odontologo";
            $cobros = $this->select($sql2);
            return !empty($cobros['total']) ? floatval($cobros['total']) : 0;
        }

        $sql1 = "SELECT 
                    SUM(CASE WHEN tipo = 'Ingreso' THEN monto ELSE 0 END) AS total_manual_ingresos,
                    SUM(CASE WHEN tipo = 'Gasto' THEN monto ELSE 0 END) AS total_manual_gastos
                 FROM caja_chica_ingresos WHERE fecha = CURDATE()";
        $manuales = $this->select($sql1);
        $total_manual_ing = !empty($manuales['total_manual_ingresos']) ? floatval($manuales['total_manual_ingresos']) : 0;
        $total_manual_gas = !empty($manuales['total_manual_gastos']) ? floatval($manuales['total_manual_gastos']) : 0;

        $sql2 = "SELECT SUM(monto) AS total FROM pagos WHERE DATE(fecha_pago) = CURDATE() AND estado != 'Anulado'";
        $cobros = $this->select($sql2);
        $total_cobros = !empty($cobros['total']) ? floatval($cobros['total']) : 0;

        return $total_manual_ing + $total_cobros - $total_manual_gas;
    }

    public function getTotalAtenciones($id_odontologo = null) {
        if ($id_odontologo !== null) {
            $sql = "SELECT count(*) as total FROM citas WHERE atencion = 'Atendido' AND id_odontologo = $id_odontologo";
        } else {
            $sql = "SELECT count(*) as total FROM citas WHERE atencion = 'Atendido'";
        }
        $data = $this->select($sql);
        return $data['total'] ?? 0;
    }

    public function getHistorialAtenciones() {
        $sql = "SELECT c.id, c.fecha, c.hora, c.motivo, p.nombres AS paciente_nombres, p.apellidos AS paciente_apellidos, u.nombres AS odontologo_nombres, u.apellidos AS odontologo_apellidos 
                FROM citas c 
                INNER JOIN pacientes p ON c.id_paciente = p.id
                INNER JOIN usuarios u ON c.id_odontologo = u.id_usuario
                WHERE c.atencion = 'Atendido'
                ORDER BY c.fecha DESC, c.hora DESC";
        return $this->selectAll($sql);
    }

    public function getFlujoCajaAnual($id_odontologo = null) {
        $anio = date('Y');
        $ingresos = array_fill(0, 12, 0.0);
        $egresos = array_fill(0, 12, 0.0);

        if ($id_odontologo !== null) {
            // 1. Obtener cobros de pacientes (pagos) vinculados a sus citas agrupados por mes
            $sql1 = "SELECT MONTH(p.fecha_pago) AS mes, SUM(p.monto) AS total 
                     FROM pagos p 
                     INNER JOIN citas c ON p.id_cita = c.id
                     WHERE YEAR(p.fecha_pago) = $anio AND p.estado != 'Anulado' AND c.id_odontologo = $id_odontologo
                     GROUP BY MONTH(p.fecha_pago)";
            $cobros = $this->selectAll($sql1);
            foreach ($cobros as $c) {
                $mesIndex = (int)$c['mes'] - 1;
                $ingresos[$mesIndex] += floatval($c['total']);
            }
        } else {
            // 1. Obtener cobros de pacientes (pagos) agrupados por mes
            $sql1 = "SELECT MONTH(fecha_pago) AS mes, SUM(monto) AS total 
                     FROM pagos 
                     WHERE YEAR(fecha_pago) = $anio AND estado != 'Anulado' 
                     GROUP BY MONTH(fecha_pago)";
            $cobros = $this->selectAll($sql1);
            foreach ($cobros as $c) {
                $mesIndex = (int)$c['mes'] - 1;
                $ingresos[$mesIndex] += floatval($c['total']);
            }

            // 2. Obtener movimientos de caja chica agrupados por mes y tipo
            $sql2 = "SELECT MONTH(fecha) AS mes, tipo, SUM(monto) AS total 
                     FROM caja_chica_ingresos 
                     WHERE YEAR(fecha) = $anio 
                     GROUP BY MONTH(fecha), tipo";
            $movs = $this->selectAll($sql2);
            foreach ($movs as $m) {
                $mesIndex = (int)$m['mes'] - 1;
                if ($m['tipo'] == 'Ingreso') {
                    $ingresos[$mesIndex] += floatval($m['total']);
                } else {
                    $egresos[$mesIndex] += floatval($m['total']);
                }
            }
        }

        return [
            'ingresos' => $ingresos,
            'egresos' => $egresos
        ];
    }

    public function getServiciosDemandados($id_odontologo = null) {
        // Obtener nombres de servicios indexados por su ID
        $sql_serv = "SELECT id, servicio FROM servicios";
        $servs_raw = $this->selectAll($sql_serv);
        $servicios_nombres = [];
        foreach ($servs_raw as $s) {
            $servicios_nombres[(int)$s['id']] = $s['servicio'];
        }

        // Obtener odontogramas correspondientes
        if ($id_odontologo !== null) {
            $sql_odonto = "SELECT o.datos_json 
                           FROM odontogramas o
                           INNER JOIN citas c ON o.id_paciente = c.id_paciente
                           WHERE c.id_odontologo = $id_odontologo";
        } else {
            $sql_odonto = "SELECT datos_json FROM odontogramas";
        }
        $odontos = $this->selectAll($sql_odonto);

        $conteo = [];
        foreach ($odontos as $o) {
            if (empty($o['datos_json'])) continue;
            $datos = json_decode($o['datos_json'], true);
            if (!is_array($datos)) continue;

            foreach ($datos as $d) {
                // El campo "estado" representa el ID del servicio
                if (isset($d['estado'])) {
                    $id_servicio = (int)$d['estado'];
                    if (isset($servicios_nombres[$id_servicio])) {
                        if (!isset($conteo[$id_servicio])) {
                            $conteo[$id_servicio] = 0;
                        }
                        $conteo[$id_servicio]++;
                    }
                }
            }
        }

        // Estructurar la respuesta
        $series = [];
        $labels = [];
        
        // Ordenar conteos descendentemente
        arsort($conteo);
        
        foreach ($conteo as $id_serv => $cant) {
            $series[] = $cant;
            $labels[] = $servicios_nombres[$id_serv];
        }

        // Si está vacío, retornar arrays vacíos
        if (empty($series)) {
            return [
                'series' => [],
                'labels' => []
            ];
        }

        return [
            'series' => $series,
            'labels' => $labels
        ];
    }
}
?>
