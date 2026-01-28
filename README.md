# Sistema de Inventarios con KPIs

Sistema completo de gestión de inventarios con dashboard de KPIs en tiempo real, desarrollado con PHP y MySQL.

## 🚀 Características

### Dashboard Interactivo
- **KPIs en Tiempo Real**: Valor total del inventario, productos en stock, alertas críticas, ventas mensuales
- **Gráficos Dinámicos**: Top 5 productos más vendidos, tendencia de ventas diarias
- **Diseño Moderno**: Interfaz oscura profesional con animaciones y efectos visuales

### Gestión de Inventario
- Control completo de productos con códigos únicos
- Categorías y proveedores
- Precios de compra y venta con cálculo automático de márgenes
- Control de stock mínimo y máximo
- Alertas automáticas de reabastecimiento

### Sistema de Movimientos
- Registro de entradas, salidas y ajustes
- Historial completo con trazabilidad
- Actualización automática de stock
- Cálculo de costos por movimiento

### KPIs Incluidos
✓ Total de productos en catálogo
✓ Valor total del inventario
✓ Productos con stock crítico
✓ Ventas del mes actual
✓ Ingresos mensuales
✓ Productos más vendidos (Top 5)
✓ Rotación de inventario
✓ Margen de ganancia promedio
✓ Tendencia de ventas (últimos 7 días)

## 📋 Requisitos

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Servidor web (Apache/Nginx)
- Extensión PDO de PHP habilitada

## 🛠️ Instalación

### 1. Configurar Base de Datos

Edita el archivo `config.php` con tus credenciales de MySQL:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'tu_usuario');
define('DB_PASS', 'tu_contraseña');
define('DB_NAME', 'inventario_kpi');
```

### 2. Ejecutar Instalación

Ejecuta el script de instalación desde tu navegador o línea de comandos:

**Navegador:**
```
http://localhost/install.php
```

**Línea de comandos:**
```bash
php install.php
```

Este script creará automáticamente:
- Base de datos `inventario_kpi`
- Todas las tablas necesarias
- Datos de ejemplo para probar el sistema

### 3. Acceder al Sistema

Abre en tu navegador:
```
http://localhost/index.php
```

## 📁 Estructura del Proyecto

```
inventario-kpi/
│
├── config.php          # Configuración de base de datos
├── install.php         # Script de instalación
├── api.php            # API REST para operaciones
├── index.php          # Dashboard principal
└── README.md          # Este archivo
```

## 🔌 Uso de la API

La API REST permite realizar todas las operaciones del sistema:

### Productos
```php
// Listar todos los productos
GET api.php?action=productos

// Agregar producto
POST api.php?action=productos
Body: {
    "codigo": "PROD001",
    "nombre": "Producto Test",
    "categoria_id": 1,
    "proveedor_id": 1,
    "precio_compra": 100.00,
    "precio_venta": 150.00,
    "stock_actual": 50,
    "stock_minimo": 10
}
```

### Movimientos
```php
// Listar movimientos
GET api.php?action=movimientos&limit=100

// Registrar movimiento
POST api.php?action=movimientos
Body: {
    "producto_id": 1,
    "tipo_movimiento": "entrada", // entrada, salida, ajuste
    "cantidad": 20,
    "precio_unitario": 100.00,
    "motivo": "Reabastecimiento",
    "usuario": "Admin"
}
```

### Ventas
```php
// Registrar venta
POST api.php?action=ventas
Body: {
    "producto_id": 1,
    "cantidad": 5,
    "precio_unitario": 150.00,
    "cliente": "Cliente ABC"
}
```

### KPIs
```php
// Obtener todos los KPIs
GET api.php?action=kpis

Retorna:
- total_productos
- valor_inventario
- stock_critico
- ventas_mes
- ingresos_mes
- productos_vendidos_30d
- top_productos
- margen_promedio
- ventas_diarias
```

### Alertas
```php
// Obtener productos con stock bajo
GET api.php?action=alertas
```

### Categorías y Proveedores
```php
// Listar categorías
GET api.php?action=categorias

// Listar proveedores
GET api.php?action=proveedores
```

## 🎨 Características del Dashboard

### Pestañas Principales

1. **Dashboard**: Vista general con KPIs y gráficos
2. **Productos**: Listado completo del inventario
3. **Movimientos**: Historial de todas las operaciones
4. **Alertas**: Productos que requieren reabastecimiento

### Funcionalidades

- **Búsqueda en tiempo real** en todas las tablas
- **Actualización dinámica** sin recargar página
- **Badges de estado** (Normal, Bajo, Crítico)
- **Gráficos interactivos** con animaciones
- **Diseño responsivo** para móviles y tablets
- **Tema oscuro profesional** con gradientes

## 🔐 Seguridad

Recomendaciones para producción:

1. Cambiar credenciales de base de datos
2. Implementar autenticación de usuarios
3. Agregar validación de sesiones
4. Sanitizar todas las entradas
5. Implementar rate limiting en API
6. Usar HTTPS en producción
7. Restringir acceso a archivos sensibles

## 📊 Base de Datos

### Tablas Principales

**productos**
- Información completa de cada producto
- Precios, stock, límites
- Relaciones con categorías y proveedores

**movimientos**
- Registro de todas las operaciones
- Entrada, salida, ajustes
- Trazabilidad completa

**ventas**
- Registro de ventas realizadas
- Cliente, cantidades, totales
- Base para KPIs comerciales

**categorias**
- Organización de productos

**proveedores**
- Información de proveedores

## 🚀 Próximas Funcionalidades

- [ ] Módulo de usuarios y permisos
- [ ] Reportes PDF exportables
- [ ] Dashboard de análisis predictivo
- [ ] Integración con códigos de barras
- [ ] Módulo de compras y órdenes
- [ ] Notificaciones por email/SMS
- [ ] App móvil nativa
- [ ] Integración con facturación

## 📝 Notas

- Los datos de ejemplo se cargan automáticamente en la instalación
- Puedes eliminar los datos de ejemplo y comenzar con tu inventario real
- El sistema calcula automáticamente los KPIs basándose en los datos reales
- Todos los precios están en formato mexicano (MXN)

## 🤝 Soporte

Para reportar problemas o sugerir mejoras, documenta:
- Versión de PHP y MySQL
- Descripción del problema
- Pasos para reproducir
- Logs de error si están disponibles

## 📄 Licencia

Este proyecto es de código abierto y está disponible para uso comercial y personal.

---

**Desarrollado con PHP + MySQL + Vanilla JavaScript**

¡Sistema listo para usar en producción! 🎉