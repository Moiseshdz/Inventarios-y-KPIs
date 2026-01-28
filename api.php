<?php
// Habilitar reporte de errores para debugging
error_reporting(E_ALL);
ini_set('display_errors', 0); // No mostrar en pantalla
ini_set('log_errors', 1);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    $conn = getConnection();
    
    switch($action) {
        
        // ==================== PRODUCTOS ====================
        case 'productos':
            if ($method === 'GET') {
                $stmt = $conn->query("
                    SELECT p.*, c.nombre as categoria_nombre, pr.nombre as proveedor_nombre,
                           CASE 
                               WHEN p.stock_actual <= p.stock_minimo THEN 'critico'
                               WHEN p.stock_actual <= (p.stock_minimo * 1.5) THEN 'bajo'
                               ELSE 'normal'
                           END as estado_stock
                    FROM productos p
                    LEFT JOIN categorias c ON p.categoria_id = c.id
                    LEFT JOIN proveedores pr ON p.proveedor_id = pr.id
                    WHERE p.activo = TRUE
                    ORDER BY p.nombre
                ");
                echo json_encode($stmt->fetchAll());
            }
            elseif ($method === 'POST') {
                $data = json_decode(file_get_contents('php://input'), true);
                $stmt = $conn->prepare("
                    INSERT INTO productos (codigo, nombre, descripcion, categoria_id, proveedor_id, 
                                          precio_compra, precio_venta, stock_actual, stock_minimo, stock_maximo, unidad_medida)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $data['codigo'], $data['nombre'], $data['descripcion'] ?? null,
                    $data['categoria_id'], $data['proveedor_id'],
                    $data['precio_compra'], $data['precio_venta'],
                    $data['stock_actual'] ?? 0, $data['stock_minimo'] ?? 10,
                    $data['stock_maximo'] ?? 1000, $data['unidad_medida'] ?? 'unidad'
                ]);
                echo json_encode(['success' => true, 'id' => $conn->lastInsertId()]);
            }
            break;
            
        // ==================== MOVIMIENTOS ====================
        case 'movimientos':
            if ($method === 'GET') {
                $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 50;
                $stmt = $conn->prepare("
                    SELECT m.*, p.nombre as producto_nombre, p.codigo as producto_codigo
                    FROM movimientos m
                    JOIN productos p ON m.producto_id = p.id
                    ORDER BY m.fecha_movimiento DESC
                    LIMIT :limit
                ");
                $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
                $stmt->execute();
                echo json_encode($stmt->fetchAll());
            }
            elseif ($method === 'POST') {
                $data = json_decode(file_get_contents('php://input'), true);
                
                // Obtener stock actual
                $stmt = $conn->prepare("SELECT stock_actual, precio_compra FROM productos WHERE id = ?");
                $stmt->execute([$data['producto_id']]);
                $producto = $stmt->fetch();
                $stock_anterior = $producto['stock_actual'];
                
                // Calcular nuevo stock
                $cantidad = $data['cantidad'];
                if ($data['tipo_movimiento'] === 'salida') {
                    $cantidad = -$cantidad;
                }
                $stock_nuevo = $stock_anterior + $cantidad;
                
                // Validar stock negativo
                if ($stock_nuevo < 0) {
                    echo json_encode(['error' => 'Stock insuficiente']);
                    exit;
                }
                
                // Registrar movimiento
                $precio_unitario = $data['precio_unitario'] ?? $producto['precio_compra'];
                $costo_total = abs($cantidad) * $precio_unitario;
                
                $stmt = $conn->prepare("
                    INSERT INTO movimientos (producto_id, tipo_movimiento, cantidad, precio_unitario, 
                                            costo_total, motivo, usuario, stock_anterior, stock_nuevo)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $data['producto_id'], $data['tipo_movimiento'], abs($cantidad),
                    $precio_unitario, $costo_total,
                    $data['motivo'] ?? '', $data['usuario'] ?? 'Sistema',
                    $stock_anterior, $stock_nuevo
                ]);
                
                // Actualizar stock del producto
                $stmt = $conn->prepare("UPDATE productos SET stock_actual = ? WHERE id = ?");
                $stmt->execute([$stock_nuevo, $data['producto_id']]);
                
                echo json_encode(['success' => true, 'stock_nuevo' => $stock_nuevo]);
            }
            break;
            
        // ==================== VENTAS ====================
        case 'ventas':
            if ($method === 'POST') {
                $data = json_decode(file_get_contents('php://input'), true);
                
                // Verificar stock
                $stmt = $conn->prepare("SELECT stock_actual, precio_venta FROM productos WHERE id = ?");
                $stmt->execute([$data['producto_id']]);
                $producto = $stmt->fetch();
                
                if ($producto['stock_actual'] < $data['cantidad']) {
                    echo json_encode(['error' => 'Stock insuficiente']);
                    exit;
                }
                
                // Registrar venta
                $precio = $data['precio_unitario'] ?? $producto['precio_venta'];
                $total = $data['cantidad'] * $precio;
                
                $stmt = $conn->prepare("
                    INSERT INTO ventas (producto_id, cantidad, precio_unitario, total, cliente)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $data['producto_id'], $data['cantidad'], $precio, $total,
                    $data['cliente'] ?? 'Cliente General'
                ]);
                
                // Actualizar stock (registrar como movimiento de salida)
                $nuevo_stock = $producto['stock_actual'] - $data['cantidad'];
                
                $stmt = $conn->prepare("
                    INSERT INTO movimientos (producto_id, tipo_movimiento, cantidad, precio_unitario, 
                                            costo_total, motivo, stock_anterior, stock_nuevo)
                    VALUES (?, 'salida', ?, ?, ?, 'Venta', ?, ?)
                ");
                $stmt->execute([
                    $data['producto_id'], $data['cantidad'], $precio, $total,
                    $producto['stock_actual'], $nuevo_stock
                ]);
                
                $stmt = $conn->prepare("UPDATE productos SET stock_actual = ? WHERE id = ?");
                $stmt->execute([$nuevo_stock, $data['producto_id']]);
                
                echo json_encode(['success' => true, 'total' => $total]);
            }
            break;
            
        // ==================== KPIs ====================
        case 'kpis':
            $kpis = [];
            
            // Total productos
            $stmt = $conn->query("SELECT COUNT(*) as total FROM productos WHERE activo = TRUE");
            $kpis['total_productos'] = $stmt->fetch()['total'];
            
            // Valor total inventario
            $stmt = $conn->query("
                SELECT SUM(stock_actual * precio_compra) as valor_total
                FROM productos WHERE activo = TRUE
            ");
            $kpis['valor_inventario'] = floatval($stmt->fetch()['valor_total']);
            
            // Productos con stock crítico
            $stmt = $conn->query("
                SELECT COUNT(*) as total
                FROM productos 
                WHERE activo = TRUE AND stock_actual <= stock_minimo
            ");
            $kpis['stock_critico'] = $stmt->fetch()['total'];
            
            // Ventas del mes
            $stmt = $conn->query("
                SELECT COUNT(*) as total_ventas, SUM(total) as ingresos_mes
                FROM ventas
                WHERE MONTH(fecha_venta) = MONTH(CURRENT_DATE())
                AND YEAR(fecha_venta) = YEAR(CURRENT_DATE())
            ");
            $ventasMes = $stmt->fetch();
            $kpis['ventas_mes'] = intval($ventasMes['total_ventas']);
            $kpis['ingresos_mes'] = floatval($ventasMes['ingresos_mes']);
            
            // Rotación de inventario (últimos 30 días)
            $stmt = $conn->query("
                SELECT COUNT(DISTINCT producto_id) as productos_vendidos
                FROM ventas
                WHERE fecha_venta >= DATE_SUB(CURRENT_DATE(), INTERVAL 30 DAY)
            ");
            $kpis['productos_vendidos_30d'] = $stmt->fetch()['productos_vendidos'];
            
            // Productos más vendidos
            $stmt = $conn->query("
                SELECT p.nombre, p.codigo, SUM(v.cantidad) as total_vendido, SUM(v.total) as ingresos
                FROM ventas v
                JOIN productos p ON v.producto_id = p.id
                WHERE v.fecha_venta >= DATE_SUB(CURRENT_DATE(), INTERVAL 30 DAY)
                GROUP BY p.id, p.nombre, p.codigo
                ORDER BY total_vendido DESC
                LIMIT 5
            ");
            $kpis['top_productos'] = $stmt->fetchAll();
            
            // Margen de ganancia promedio
            $stmt = $conn->query("
                SELECT AVG((precio_venta - precio_compra) / precio_compra * 100) as margen_promedio
                FROM productos
                WHERE activo = TRUE
            ");
            $kpis['margen_promedio'] = floatval($stmt->fetch()['margen_promedio']);
            
            // Ventas por día (últimos 7 días)
            $stmt = $conn->query("
                SELECT DATE(fecha_venta) as fecha, COUNT(*) as ventas, SUM(total) as ingresos
                FROM ventas
                WHERE fecha_venta >= DATE_SUB(CURRENT_DATE(), INTERVAL 7 DAY)
                GROUP BY DATE(fecha_venta)
                ORDER BY fecha
            ");
            $kpis['ventas_diarias'] = $stmt->fetchAll();
            
            echo json_encode($kpis);
            break;
            
        // ==================== CATEGORÍAS ====================
        case 'categorias':
            $stmt = $conn->query("SELECT * FROM categorias WHERE activo = TRUE ORDER BY nombre");
            echo json_encode($stmt->fetchAll());
            break;
            
        // ==================== PROVEEDORES ====================
        case 'proveedores':
            $stmt = $conn->query("SELECT * FROM proveedores WHERE activo = TRUE ORDER BY nombre");
            echo json_encode($stmt->fetchAll());
            break;
            
        // ==================== ALERTAS ====================
        case 'alertas':
            $stmt = $conn->query("
                SELECT p.id, p.codigo, p.nombre, p.stock_actual, p.stock_minimo,
                       c.nombre as categoria
                FROM productos p
                LEFT JOIN categorias c ON p.categoria_id = c.id
                WHERE p.activo = TRUE 
                AND p.stock_actual <= (p.stock_minimo * 1.5)
                ORDER BY p.stock_actual ASC
            ");
            echo json_encode($stmt->fetchAll());
            break;
            
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Acción no válida: ' . $action]);
    }
    
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Error de base de datos: ' . $e->getMessage(),
        'code' => $e->getCode(),
        'action' => $action
    ]);
} catch(Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Error del servidor: ' . $e->getMessage(),
        'action' => $action
    ]);
}
?>