<?php
/**
 * Script de instalación - Crea la base de datos y tablas necesarias
 * Ejecutar una sola vez para configurar el sistema
 */

$host = 'localhost';
$user = 'root';
$pass = '';

try {
    // Crear conexión sin especificar base de datos
    $conn = new PDO("mysql:host=$host", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Crear base de datos
    $conn->exec("CREATE DATABASE IF NOT EXISTS inventario_kpi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $conn->exec("USE inventario_kpi");
    
    // Tabla de categorías
    $conn->exec("CREATE TABLE IF NOT EXISTS categorias (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(100) NOT NULL,
        descripcion TEXT,
        fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        activo BOOLEAN DEFAULT TRUE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    
    // Tabla de proveedores
    $conn->exec("CREATE TABLE IF NOT EXISTS proveedores (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(150) NOT NULL,
        contacto VARCHAR(100),
        telefono VARCHAR(20),
        email VARCHAR(100),
        direccion TEXT,
        fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        activo BOOLEAN DEFAULT TRUE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    
    // Tabla de productos
    $conn->exec("CREATE TABLE IF NOT EXISTS productos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        codigo VARCHAR(50) UNIQUE NOT NULL,
        nombre VARCHAR(200) NOT NULL,
        descripcion TEXT,
        categoria_id INT,
        proveedor_id INT,
        precio_compra DECIMAL(10,2) NOT NULL,
        precio_venta DECIMAL(10,2) NOT NULL,
        stock_actual INT DEFAULT 0,
        stock_minimo INT DEFAULT 10,
        stock_maximo INT DEFAULT 1000,
        unidad_medida VARCHAR(20) DEFAULT 'unidad',
        fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        ultima_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        activo BOOLEAN DEFAULT TRUE,
        FOREIGN KEY (categoria_id) REFERENCES categorias(id),
        FOREIGN KEY (proveedor_id) REFERENCES proveedores(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    
    // Tabla de movimientos de inventario
    $conn->exec("CREATE TABLE IF NOT EXISTS movimientos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        producto_id INT NOT NULL,
        tipo_movimiento ENUM('entrada', 'salida', 'ajuste') NOT NULL,
        cantidad INT NOT NULL,
        precio_unitario DECIMAL(10,2),
        costo_total DECIMAL(10,2),
        motivo VARCHAR(200),
        usuario VARCHAR(100),
        fecha_movimiento TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        stock_anterior INT,
        stock_nuevo INT,
        FOREIGN KEY (producto_id) REFERENCES productos(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    
    // Tabla de ventas
    $conn->exec("CREATE TABLE IF NOT EXISTS ventas (
        id INT AUTO_INCREMENT PRIMARY KEY,
        producto_id INT NOT NULL,
        cantidad INT NOT NULL,
        precio_unitario DECIMAL(10,2) NOT NULL,
        total DECIMAL(10,2) NOT NULL,
        cliente VARCHAR(150),
        fecha_venta TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (producto_id) REFERENCES productos(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    
    // Insertar datos de ejemplo
    $conn->exec("INSERT INTO categorias (nombre, descripcion) VALUES
        ('Electrónicos', 'Dispositivos y componentes electrónicos'),
        ('Alimentos', 'Productos alimenticios y bebidas'),
        ('Ropa', 'Prendas de vestir y accesorios'),
        ('Herramientas', 'Herramientas y equipos'),
        ('Oficina', 'Material de oficina y papelería')
    ");
    
    $conn->exec("INSERT INTO proveedores (nombre, contacto, telefono, email) VALUES
        ('TechSupply SA', 'Juan Pérez', '555-0101', 'contacto@techsupply.com'),
        ('Alimentos del Sur', 'María García', '555-0202', 'ventas@alimentosdelsur.com'),
        ('Textiles Modernos', 'Carlos López', '555-0303', 'info@textilesmodernos.com'),
        ('Herramientas Pro', 'Ana Martínez', '555-0404', 'ventas@herramientaspro.com'),
        ('OficinaTotal', 'Roberto Sánchez', '555-0505', 'pedidos@oficinatotal.com')
    ");
    
    $conn->exec("INSERT INTO productos (codigo, nombre, categoria_id, proveedor_id, precio_compra, precio_venta, stock_actual, stock_minimo) VALUES
        ('ELEC001', 'Laptop Dell Inspiron 15', 1, 1, 8500.00, 12000.00, 15, 5),
        ('ELEC002', 'Mouse Logitech MX Master', 1, 1, 450.00, 680.00, 35, 10),
        ('ALIM001', 'Café Premium 500g', 2, 2, 85.00, 135.00, 120, 30),
        ('ALIM002', 'Galletas Integrales Pack 6', 2, 2, 45.00, 72.00, 200, 50),
        ('ROPA001', 'Camisa Polo Hombre', 3, 3, 180.00, 320.00, 50, 20),
        ('ROPA002', 'Pantalón Mezclilla', 3, 3, 280.00, 480.00, 40, 15),
        ('HERR001', 'Taladro Eléctrico Bosch', 4, 4, 1200.00, 1850.00, 12, 5),
        ('HERR002', 'Juego Destornilladores 12 Pzas', 4, 4, 180.00, 290.00, 25, 10),
        ('OFIC001', 'Papel Bond Carta 500 Hojas', 5, 5, 65.00, 95.00, 150, 40),
        ('OFIC002', 'Plumas BIC Negro Caja 12', 5, 5, 28.00, 45.00, 300, 100)
    ");
    
    // Insertar movimientos de ejemplo
    $conn->exec("INSERT INTO movimientos (producto_id, tipo_movimiento, cantidad, precio_unitario, costo_total, motivo, stock_anterior, stock_nuevo) VALUES
        (1, 'entrada', 20, 8500.00, 170000.00, 'Compra inicial', 0, 20),
        (1, 'salida', 5, 12000.00, 60000.00, 'Venta', 20, 15),
        (3, 'entrada', 150, 85.00, 12750.00, 'Reabastecimiento', 0, 150),
        (3, 'salida', 30, 135.00, 4050.00, 'Venta', 150, 120),
        (9, 'entrada', 200, 65.00, 13000.00, 'Compra inicial', 0, 200),
        (9, 'salida', 50, 95.00, 4750.00, 'Venta', 200, 150)
    ");
    
    // Insertar ventas de ejemplo
    $conn->exec("INSERT INTO ventas (producto_id, cantidad, precio_unitario, total, cliente, fecha_venta) VALUES
        (1, 2, 12000.00, 24000.00, 'Empresa Tech Solutions', DATE_SUB(NOW(), INTERVAL 5 DAY)),
        (2, 10, 680.00, 6800.00, 'Oficinas Modernas SA', DATE_SUB(NOW(), INTERVAL 4 DAY)),
        (3, 25, 135.00, 3375.00, 'Café La Esquina', DATE_SUB(NOW(), INTERVAL 3 DAY)),
        (5, 15, 320.00, 4800.00, 'Boutique El Estilo', DATE_SUB(NOW(), INTERVAL 2 DAY)),
        (7, 3, 1850.00, 5550.00, 'Constructora del Norte', DATE_SUB(NOW(), INTERVAL 1 DAY)),
        (9, 30, 95.00, 2850.00, 'Papelería Central', NOW())
    ");
    
    echo "✅ Base de datos y tablas creadas exitosamente\n";
    echo "✅ Datos de ejemplo insertados\n";
    echo "✅ Sistema listo para usar\n\n";
    echo "Accede al dashboard en: index.php\n";
    
} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>