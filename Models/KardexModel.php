<?php
class KardexModel extends Query {
    public function __construct() {
        parent::__construct();
    }
    
    public function getProductos() {
        $sql = "SELECT * FROM productos WHERE estado = 1";
        return $this->selectAll($sql);
    }
    
    public function getProductosTodos() {
        $sql = "SELECT * FROM productos";
        return $this->selectAll($sql);
    }
    
    public function getProducto($id) {
        $sql = "SELECT * FROM productos WHERE id = $id";
        return $this->select($sql);
    }
    
    public function getProductoPorCodigo($codigo) {
        $sql = "SELECT * FROM productos WHERE codigo = ?";
        return $this->select($sql, array($codigo));
    }
    
    public function registrarProducto($codigo, $nombre, $descripcion, $precio_venta, $stock_inicial) {
        $sql = "INSERT INTO productos (codigo, nombre, descripcion, precio_venta, stock_actual) VALUES (?,?,?,?,?)";
        $datos = array($codigo, $nombre, $descripcion, $precio_venta, $stock_inicial);
        $data = $this->save($sql, $datos);
        if ($data == 1) {
            // Obtener el ID del producto insertado
            $prod = $this->getProductoPorCodigo($codigo);
            if ($prod) {
                // Registrar movimiento inicial en Kardex
                $sqlKardex = "INSERT INTO kardex (id_producto, tipo_movimiento, cantidad, precio_unitario, tipo_documento, numero_documento, fecha, stock_anterior, stock_nuevo, descripcion) VALUES (?, 'Entrada', ?, ?, 'Guia', 'Inventario Inicial', NOW(), 0, ?, 'Inventario Inicial')";
                $datosKardex = array($prod['id'], $stock_inicial, $precio_venta, $stock_inicial);
                $this->save($sqlKardex, $datosKardex);
            }
            return "ok";
        }
        return "error";
    }
    
    public function modificarProducto($id, $codigo, $nombre, $descripcion, $precio_venta) {
        $sql = "UPDATE productos SET codigo = ?, nombre = ?, descripcion = ?, precio_venta = ? WHERE id = ?";
        $datos = array($codigo, $nombre, $descripcion, $precio_venta, $id);
        $data = $this->save($sql, $datos);
        if ($data == 1) {
            return "modificado";
        }
        return "error";
    }
    
    public function registrarKardexEntrada($id_producto, $cantidad, $precio_unitario, $tipo_documento, $numero_documento, $descripcion) {
        // Obtener stock actual
        $prod = $this->getProducto($id_producto);
        if (!$prod) return "error";
        
        $stock_anterior = $prod['stock_actual'];
        $stock_nuevo = $stock_anterior + $cantidad;
        
        // 1. Insertar movimiento en Kardex
        $sql = "INSERT INTO kardex (id_producto, tipo_movimiento, cantidad, precio_unitario, tipo_documento, numero_documento, fecha, stock_anterior, stock_nuevo, descripcion) VALUES (?, 'Entrada', ?, ?, ?, ?, NOW(), ?, ?, ?)";
        $datos = array($id_producto, $cantidad, $precio_unitario, $tipo_documento, $numero_documento, $stock_anterior, $stock_nuevo, $descripcion);
        $resKardex = $this->save($sql, $datos);
        
        if ($resKardex == 1) {
            // 2. Actualizar stock actual del producto
            $sqlProd = "UPDATE productos SET stock_actual = ? WHERE id = ?";
            $this->save($sqlProd, array($stock_nuevo, $id_producto));
            return "ok";
        }
        return "error";
    }
    
    public function registrarKardexSalida($id_producto, $cantidad, $precio_unitario, $tipo_documento, $numero_documento, $id_pago, $descripcion) {
        // Obtener stock actual
        $prod = $this->getProducto($id_producto);
        if (!$prod) return "error";
        
        $stock_anterior = $prod['stock_actual'];
        $stock_nuevo = $stock_anterior - $cantidad;
        
        // 1. Insertar movimiento en Kardex
        $sql = "INSERT INTO kardex (id_producto, tipo_movimiento, cantidad, precio_unitario, tipo_documento, numero_documento, id_pago, fecha, stock_anterior, stock_nuevo, descripcion) VALUES (?, 'Salida', ?, ?, ?, ?, ?, NOW(), ?, ?, ?)";
        $datos = array($id_producto, $cantidad, $precio_unitario, $tipo_documento, $numero_documento, $id_pago, $stock_anterior, $stock_nuevo, $descripcion);
        $resKardex = $this->save($sql, $datos);
        
        if ($resKardex == 1) {
            // 2. Actualizar stock actual del producto
            $sqlProd = "UPDATE productos SET stock_actual = ? WHERE id = ?";
            $this->save($sqlProd, array($stock_nuevo, $id_producto));
            return "ok";
        }
        return "error";
    }
    
    public function getKardexMovimientos($id_producto) {
        $sql = "SELECT k.*, p.nombre as producto_nombre, p.codigo as producto_codigo 
                FROM kardex k 
                INNER JOIN productos p ON k.id_producto = p.id 
                WHERE k.id_producto = ? 
                ORDER BY k.fecha DESC";
        return $this->selectAll($sql, array($id_producto));
    }
    
    public function getKardexTodos() {
        $sql = "SELECT k.*, p.nombre as producto_nombre, p.codigo as producto_codigo 
                FROM kardex k 
                INNER JOIN productos p ON k.id_producto = p.id 
                ORDER BY k.fecha DESC";
        return $this->selectAll($sql);
    }
    
    public function accionProducto($estado, $id) {
        $sql = "UPDATE productos SET estado = ? WHERE id = ?";
        return $this->save($sql, array($estado, $id));
    }
}
?>
