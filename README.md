# Sistema de Inventarios y KPIs

Aplicación web para **gestión de inventario y visualización de indicadores operativos**, desarrollada con PHP, MySQL y JavaScript.

El proyecto centraliza productos, movimientos, ventas y alertas de stock en un dashboard con métricas calculadas a partir de la información registrada.

## Tecnologías

- PHP
- MySQL
- JavaScript
- HTML5 / CSS3
- PDO
- API REST en PHP

## Funcionalidades

- Alta y administración de productos
- Categorías y proveedores
- Entradas, salidas y ajustes de inventario
- Registro de ventas
- Historial de movimientos
- Alertas por stock bajo
- Búsqueda y actualización dinámica
- Dashboard con indicadores y gráficos

## KPIs incluidos

- Total de productos
- Valor estimado del inventario
- Productos con stock crítico
- Ventas e ingresos del mes
- Productos más vendidos
- Margen promedio
- Tendencia de ventas

## Arquitectura del proyecto

```text
Inventarios-y-KPIs/
├── index.php      # Dashboard e interfaz principal
├── api.php        # Endpoints y operaciones del sistema
├── config.php     # Configuración de base de datos
├── install.php    # Inicialización de la estructura de datos
└── README.md
```

## Instalación local

Requiere PHP 7.4+ y MySQL 5.7+.

1. Clona el repositorio.
2. Configura las credenciales de MySQL en `config.php`.
3. Ejecuta `install.php` para crear la estructura inicial.
4. Abre `index.php` desde tu servidor local.

## API

El sistema expone operaciones para productos, movimientos, ventas, categorías, proveedores, alertas y KPIs mediante `api.php`.

Ejemplo:

```http
GET api.php?action=productos
GET api.php?action=kpis
GET api.php?action=alertas
```

## Qué demuestra este proyecto

- Desarrollo backend con PHP y MySQL
- Diseño y consumo de endpoints
- Modelado de información de inventarios
- Cálculo de indicadores operativos
- Actualización dinámica de interfaces
- Desarrollo de herramientas orientadas a negocio

## Autor

**Moisés García**  
Ingeniero en Sistemas Computacionales / Desarrollo Web

GitHub: [@Moiseshdz](https://github.com/Moiseshdz)
