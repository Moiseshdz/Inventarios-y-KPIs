<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Inventarios & KPIs</title>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@300;400;600;700;900&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --color-bg: #0a0e14;
            --color-surface: #151b23;
            --color-surface-2: #1a2229;
            --color-accent: #00ff88;
            --color-accent-2: #00d4ff;
            --color-text: #e6edf3;
            --color-text-muted: #8b949e;
            --color-border: #30363d;
            --color-danger: #ff4444;
            --color-warning: #ffaa00;
            --shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
        }
        
        body {
            font-family: 'Archivo', sans-serif;
            background: var(--color-bg);
            color: var(--color-text);
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 20%, rgba(0, 255, 136, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(0, 212, 255, 0.08) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }
        
        .container {
            max-width: 1600px;
            margin: 0 auto;
            padding: 20px;
            position: relative;
            z-index: 1;
        }
        
        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 40px 0;
            margin-bottom: 40px;
            border-bottom: 1px solid var(--color-border);
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .logo-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--color-accent), var(--color-accent-2));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: 900;
            color: var(--color-bg);
            transform: rotate(-5deg);
        }
        
        .logo h1 {
            font-size: 32px;
            font-weight: 900;
            background: linear-gradient(135deg, var(--color-accent), var(--color-accent-2));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -1px;
        }
        
        .header-actions {
            display: flex;
            gap: 12px;
        }
        
        /* Tabs */
        .tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 32px;
            padding: 8px;
            background: var(--color-surface);
            border-radius: 16px;
            overflow-x: auto;
        }
        
        .tab {
            padding: 12px 24px;
            background: transparent;
            border: none;
            color: var(--color-text-muted);
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.3s ease;
            white-space: nowrap;
        }
        
        .tab:hover {
            background: var(--color-surface-2);
            color: var(--color-text);
        }
        
        .tab.active {
            background: linear-gradient(135deg, var(--color-accent), var(--color-accent-2));
            color: var(--color-bg);
            box-shadow: 0 4px 12px rgba(0, 255, 136, 0.3);
        }
        
        /* KPI Grid */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }
        
        .kpi-card {
            background: var(--color-surface);
            border: 1px solid var(--color-border);
            border-radius: 20px;
            padding: 28px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .kpi-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--color-accent), var(--color-accent-2));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }
        
        .kpi-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow);
        }
        
        .kpi-card:hover::before {
            transform: scaleX(1);
        }
        
        .kpi-label {
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--color-text-muted);
            font-weight: 600;
            margin-bottom: 12px;
        }
        
        .kpi-value {
            font-size: 42px;
            font-weight: 900;
            color: var(--color-accent);
            font-family: 'JetBrains Mono', monospace;
            line-height: 1;
            margin-bottom: 8px;
        }
        
        .kpi-subtitle {
            font-size: 14px;
            color: var(--color-text-muted);
        }
        
        /* Charts Section */
        .charts-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }
        
        .chart-card {
            background: var(--color-surface);
            border: 1px solid var(--color-border);
            border-radius: 20px;
            padding: 32px;
        }
        
        .chart-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 24px;
            color: var(--color-text);
        }
        
        /* Table */
        .table-container {
            background: var(--color-surface);
            border: 1px solid var(--color-border);
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 32px;
        }
        
        .table-header {
            padding: 24px 32px;
            border-bottom: 1px solid var(--color-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .table-title {
            font-size: 20px;
            font-weight: 700;
        }
        
        .search-box {
            position: relative;
        }
        
        .search-box input {
            padding: 10px 40px 10px 16px;
            background: var(--color-surface-2);
            border: 1px solid var(--color-border);
            border-radius: 10px;
            color: var(--color-text);
            font-size: 14px;
            width: 280px;
            transition: all 0.3s ease;
        }
        
        .search-box input:focus {
            outline: none;
            border-color: var(--color-accent);
            box-shadow: 0 0 0 3px rgba(0, 255, 136, 0.1);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background: var(--color-surface-2);
        }
        
        th {
            padding: 16px 32px;
            text-align: left;
            font-weight: 700;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--color-text-muted);
        }
        
        td {
            padding: 20px 32px;
            border-top: 1px solid var(--color-border);
            font-size: 14px;
        }
        
        tbody tr {
            transition: background 0.2s ease;
        }
        
        tbody tr:hover {
            background: var(--color-surface-2);
        }
        
        /* Badges */
        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .badge-success {
            background: rgba(0, 255, 136, 0.15);
            color: var(--color-accent);
        }
        
        .badge-warning {
            background: rgba(255, 170, 0, 0.15);
            color: var(--color-warning);
        }
        
        .badge-danger {
            background: rgba(255, 68, 68, 0.15);
            color: var(--color-danger);
        }
        
        /* Buttons */
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--color-accent), var(--color-accent-2));
            color: var(--color-bg);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(0, 255, 136, 0.3);
        }
        
        .btn-secondary {
            background: var(--color-surface-2);
            color: var(--color-text);
            border: 1px solid var(--color-border);
        }
        
        .btn-secondary:hover {
            background: var(--color-surface);
            border-color: var(--color-accent);
        }
        
        /* Loading */
        .loading {
            text-align: center;
            padding: 40px;
            color: var(--color-text-muted);
        }
        
        .spinner {
            display: inline-block;
            width: 40px;
            height: 40px;
            border: 3px solid var(--color-surface-2);
            border-top-color: var(--color-accent);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 20px;
            }
            
            .kpi-grid {
                grid-template-columns: 1fr;
            }
            
            .charts-section {
                grid-template-columns: 1fr;
            }
            
            .tabs {
                overflow-x: auto;
            }
            
            .search-box input {
                width: 100%;
            }
            
            th, td {
                padding: 12px 16px;
            }
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Chart bars */
        .chart-bars {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        
        .chart-bar {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .chart-bar-label {
            min-width: 120px;
            font-size: 13px;
            color: var(--color-text-muted);
        }
        
        .chart-bar-track {
            flex: 1;
            height: 32px;
            background: var(--color-surface-2);
            border-radius: 8px;
            overflow: hidden;
            position: relative;
        }
        
        .chart-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--color-accent), var(--color-accent-2));
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 12px;
            font-size: 12px;
            font-weight: 700;
            color: var(--color-bg);
            transition: width 0.6s ease;
        }
        
        .chart-line {
            margin-top: 24px;
        }
        
        .line-chart-container {
            position: relative;
            height: 200px;
            display: flex;
            align-items: flex-end;
            gap: 8px;
            padding: 20px 0;
        }
        
        .line-chart-bar {
            flex: 1;
            background: linear-gradient(180deg, var(--color-accent-2), var(--color-accent));
            border-radius: 6px 6px 0 0;
            position: relative;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .line-chart-bar:hover {
            opacity: 0.8;
            transform: scaleY(1.05);
        }
        
        .line-chart-label {
            position: absolute;
            bottom: -25px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 11px;
            color: var(--color-text-muted);
            white-space: nowrap;
        }
        
        /* Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(8px);
            z-index: 1000;
            animation: fadeIn 0.3s ease;
        }
        
        .modal-overlay.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .modal {
            background: var(--color-surface);
            border: 1px solid var(--color-border);
            border-radius: 24px;
            padding: 40px;
            max-width: 600px;
            width: 90%;
            max-height: 85vh;
            overflow-y: auto;
            box-shadow: 0 24px 64px rgba(0, 0, 0, 0.5);
            animation: slideUp 0.3s ease;
            position: relative;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--color-border);
        }
        
        .modal-title {
            font-size: 28px;
            font-weight: 900;
            background: linear-gradient(135deg, var(--color-accent), var(--color-accent-2));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .modal-close {
            background: var(--color-surface-2);
            border: 1px solid var(--color-border);
            border-radius: 10px;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 20px;
            color: var(--color-text-muted);
        }
        
        .modal-close:hover {
            background: var(--color-danger);
            color: white;
            transform: rotate(90deg);
        }
        
        .form-group {
            margin-bottom: 24px;
        }
        
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--color-text-muted);
            margin-bottom: 8px;
        }
        
        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 14px 16px;
            background: var(--color-surface-2);
            border: 1px solid var(--color-border);
            border-radius: 12px;
            color: var(--color-text);
            font-size: 15px;
            font-family: 'Archivo', sans-serif;
            transition: all 0.3s ease;
        }
        
        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--color-accent);
            box-shadow: 0 0 0 3px rgba(0, 255, 136, 0.1);
            background: var(--color-surface);
        }
        
        .form-textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        
        .modal-actions {
            display: flex;
            gap: 12px;
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid var(--color-border);
        }
        
        .btn-block {
            flex: 1;
        }
        
        .success-message,
        .error-message {
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-weight: 600;
            display: none;
        }
        
        .success-message {
            background: rgba(0, 255, 136, 0.15);
            color: var(--color-accent);
            border: 1px solid var(--color-accent);
        }
        
        .error-message {
            background: rgba(255, 68, 68, 0.15);
            color: var(--color-danger);
            border: 1px solid var(--color-danger);
        }
        
        .success-message.show,
        .error-message.show {
            display: block;
            animation: slideDown 0.3s ease;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Action buttons in table */
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .btn-icon {
            padding: 8px 12px;
            background: var(--color-surface-2);
            border: 1px solid var(--color-border);
            border-radius: 8px;
            color: var(--color-text);
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
        }
        
        .btn-icon:hover {
            background: var(--color-accent);
            color: var(--color-bg);
            border-color: var(--color-accent);
            transform: translateY(-2px);
        }
        
        .form-required {
            color: var(--color-danger);
            margin-left: 4px;
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="logo">
                <div class="logo-icon">I</div>
                <div>
                    <h1>INVENTARIO PRO</h1>
                </div>
            </div>
            <div class="header-actions">
                <button class="btn btn-secondary" onclick="showMovimientoModal()">
                    📦 Movimiento
                </button>
                <button class="btn btn-secondary" onclick="showVentaModal()">
                    💰 Registrar Venta
                </button>
                <button class="btn btn-primary" onclick="showAddProductModal()">
                    + Nuevo Producto
                </button>
            </div>
        </header>
        
        <div class="tabs">
            <button class="tab active" onclick="showTab('dashboard', event)">Dashboard</button>
            <button class="tab" onclick="showTab('productos', event)">Productos</button>
            <button class="tab" onclick="showTab('movimientos', event)">Movimientos</button>
            <button class="tab" onclick="showTab('alertas', event)">Alertas</button>
        </div>
        
        <!-- Dashboard Tab -->
        <div id="dashboard" class="tab-content active">
            <div class="kpi-grid">
                <div class="kpi-card">
                    <div class="kpi-label">Total Productos</div>
                    <div class="kpi-value" id="kpi-productos">-</div>
                    <div class="kpi-subtitle">En catálogo activo</div>
                </div>
                
                <div class="kpi-card">
                    <div class="kpi-label">Valor Inventario</div>
                    <div class="kpi-value" id="kpi-valor">-</div>
                    <div class="kpi-subtitle">Inversión total</div>
                </div>
                
                <div class="kpi-card">
                    <div class="kpi-label">Stock Crítico</div>
                    <div class="kpi-value" id="kpi-critico" style="color: var(--color-danger)">-</div>
                    <div class="kpi-subtitle">Requieren reabastecimiento</div>
                </div>
                
                <div class="kpi-card">
                    <div class="kpi-label">Ventas del Mes</div>
                    <div class="kpi-value" id="kpi-ventas">-</div>
                    <div class="kpi-subtitle" id="kpi-ingresos">$0</div>
                </div>
            </div>
            
            <div class="charts-section">
                <div class="chart-card">
                    <div class="chart-title">Top 5 Productos Más Vendidos</div>
                    <div class="chart-bars" id="top-productos-chart"></div>
                </div>
                
                <div class="chart-card">
                    <div class="chart-title">Ventas Últimos 7 Días</div>
                    <div class="chart-line">
                        <div class="line-chart-container" id="ventas-diarias-chart"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Productos Tab -->
        <div id="productos" class="tab-content">
            <div class="table-container">
                <div class="table-header">
                    <h2 class="table-title">Inventario de Productos</h2>
                    <div class="search-box">
                        <input type="text" placeholder="Buscar productos..." id="search-productos" onkeyup="filterTable('productos-table', this.value)">
                    </div>
                </div>
                <table id="productos-table">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th>Stock</th>
                            <th>Estado</th>
                            <th>Precio Compra</th>
                            <th>Precio Venta</th>
                            <th>Margen</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="productos-tbody">
                        <tr>
                            <td colspan="9" class="loading">
                                <div class="spinner"></div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Movimientos Tab -->
        <div id="movimientos" class="tab-content">
            <div class="table-container">
                <div class="table-header">
                    <h2 class="table-title">Historial de Movimientos</h2>
                    <div class="search-box">
                        <input type="text" placeholder="Buscar movimientos..." id="search-movimientos" onkeyup="filterTable('movimientos-table', this.value)">
                    </div>
                </div>
                <table id="movimientos-table">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Tipo</th>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Costo</th>
                            <th>Stock Anterior</th>
                            <th>Stock Nuevo</th>
                            <th>Motivo</th>
                        </tr>
                    </thead>
                    <tbody id="movimientos-tbody">
                        <tr>
                            <td colspan="8" class="loading">
                                <div class="spinner"></div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Alertas Tab -->
        <div id="alertas" class="tab-content">
            <div class="table-container">
                <div class="table-header">
                    <h2 class="table-title">Alertas de Stock</h2>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th>Stock Actual</th>
                            <th>Stock Mínimo</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody id="alertas-tbody">
                        <tr>
                            <td colspan="6" class="loading">
                                <div class="spinner"></div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Modal: Agregar Producto -->
    <div id="modal-producto" class="modal-overlay">
        <div class="modal">
            <div class="modal-header">
                <h2 class="modal-title">Nuevo Producto</h2>
                <div class="modal-close" onclick="closeModal('modal-producto')">×</div>
            </div>
            
            <div id="producto-success" class="success-message"></div>
            <div id="producto-error" class="error-message"></div>
            
            <form id="form-producto" onsubmit="submitProducto(event)">
                <div class="form-group">
                    <label class="form-label">Código <span class="form-required">*</span></label>
                    <input type="text" class="form-input" name="codigo" required placeholder="Ej: PROD001">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Nombre del Producto <span class="form-required">*</span></label>
                    <input type="text" class="form-input" name="nombre" required placeholder="Ej: Laptop Dell Inspiron">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Descripción</label>
                    <textarea class="form-textarea" name="descripcion" placeholder="Descripción detallada del producto..."></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Categoría <span class="form-required">*</span></label>
                        <select class="form-select" name="categoria_id" id="select-categoria" required>
                            <option value="">Seleccionar...</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Proveedor <span class="form-required">*</span></label>
                        <select class="form-select" name="proveedor_id" id="select-proveedor" required>
                            <option value="">Seleccionar...</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Precio Compra <span class="form-required">*</span></label>
                        <input type="number" step="0.01" class="form-input" name="precio_compra" required placeholder="0.00">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Precio Venta <span class="form-required">*</span></label>
                        <input type="number" step="0.01" class="form-input" name="precio_venta" required placeholder="0.00">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Stock Inicial</label>
                        <input type="number" class="form-input" name="stock_actual" value="0" placeholder="0">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Stock Mínimo</label>
                        <input type="number" class="form-input" name="stock_minimo" value="10" placeholder="10">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Stock Máximo</label>
                        <input type="number" class="form-input" name="stock_maximo" value="1000" placeholder="1000">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Unidad de Medida</label>
                        <select class="form-select" name="unidad_medida">
                            <option value="unidad">Unidad</option>
                            <option value="caja">Caja</option>
                            <option value="paquete">Paquete</option>
                            <option value="kg">Kilogramo</option>
                            <option value="litro">Litro</option>
                            <option value="metro">Metro</option>
                        </select>
                    </div>
                </div>
                
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary btn-block" onclick="closeModal('modal-producto')">
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary btn-block">
                        💾 Guardar Producto
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Modal: Registrar Movimiento -->
    <div id="modal-movimiento" class="modal-overlay">
        <div class="modal">
            <div class="modal-header">
                <h2 class="modal-title">Registrar Movimiento</h2>
                <div class="modal-close" onclick="closeModal('modal-movimiento')">×</div>
            </div>
            
            <div id="movimiento-success" class="success-message"></div>
            <div id="movimiento-error" class="error-message"></div>
            
            <form id="form-movimiento" onsubmit="submitMovimiento(event)">
                <div class="form-group">
                    <label class="form-label">Producto <span class="form-required">*</span></label>
                    <select class="form-select" name="producto_id" id="select-producto-mov" required onchange="updateStockInfo('mov')">
                        <option value="">Seleccionar producto...</option>
                    </select>
                    <div id="stock-info-mov" style="margin-top: 8px; font-size: 13px; color: var(--color-text-muted);"></div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Tipo de Movimiento <span class="form-required">*</span></label>
                    <select class="form-select" name="tipo_movimiento" required>
                        <option value="entrada">📦 Entrada (Compra/Reabastecimiento)</option>
                        <option value="salida">📤 Salida (Uso/Transferencia)</option>
                        <option value="ajuste">🔧 Ajuste (Corrección)</option>
                    </select>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Cantidad <span class="form-required">*</span></label>
                        <input type="number" class="form-input" name="cantidad" required placeholder="0" min="1">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Precio Unitario</label>
                        <input type="number" step="0.01" class="form-input" name="precio_unitario" placeholder="0.00">
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Motivo</label>
                    <textarea class="form-textarea" name="motivo" placeholder="Describe el motivo del movimiento..."></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Usuario</label>
                    <input type="text" class="form-input" name="usuario" value="Administrador" placeholder="Nombre del usuario">
                </div>
                
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary btn-block" onclick="closeModal('modal-movimiento')">
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary btn-block">
                        ✓ Registrar Movimiento
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Modal: Registrar Venta -->
    <div id="modal-venta" class="modal-overlay">
        <div class="modal">
            <div class="modal-header">
                <h2 class="modal-title">Registrar Venta</h2>
                <div class="modal-close" onclick="closeModal('modal-venta')">×</div>
            </div>
            
            <div id="venta-success" class="success-message"></div>
            <div id="venta-error" class="error-message"></div>
            
            <form id="form-venta" onsubmit="submitVenta(event)">
                <div class="form-group">
                    <label class="form-label">Producto <span class="form-required">*</span></label>
                    <select class="form-select" name="producto_id" id="select-producto-venta" required onchange="updateStockInfo('venta')">
                        <option value="">Seleccionar producto...</option>
                    </select>
                    <div id="stock-info-venta" style="margin-top: 8px; font-size: 13px; color: var(--color-text-muted);"></div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Cliente</label>
                    <input type="text" class="form-input" name="cliente" placeholder="Nombre del cliente">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Cantidad <span class="form-required">*</span></label>
                        <input type="number" class="form-input" name="cantidad" id="venta-cantidad" required placeholder="0" min="1" oninput="calcularTotal()">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Precio Unitario <span class="form-required">*</span></label>
                        <input type="number" step="0.01" class="form-input" name="precio_unitario" id="venta-precio" required placeholder="0.00" oninput="calcularTotal()">
                    </div>
                </div>
                
                <div class="form-group">
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 20px; background: var(--color-surface-2); border-radius: 12px; margin-top: 16px;">
                        <span style="font-size: 16px; font-weight: 600; color: var(--color-text-muted);">Total:</span>
                        <span id="venta-total" style="font-size: 32px; font-weight: 900; color: var(--color-accent); font-family: 'JetBrains Mono', monospace;">$0.00</span>
                    </div>
                </div>
                
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary btn-block" onclick="closeModal('modal-venta')">
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary btn-block">
                        💰 Realizar Venta
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        // Variables globales
        let productosData = [];
        let categoriasData = [];
        let proveedoresData = [];
        
        // Cargar datos al iniciar
        document.addEventListener('DOMContentLoaded', () => {
            loadKPIs();
            loadCategorias();
            loadProveedores();
            loadProductos();
            loadMovimientos();
            loadAlertas();
        });
        
        // ==================== MODALES ====================
        
        function showAddProductModal() {
            document.getElementById('modal-producto').classList.add('active');
            document.getElementById('form-producto').reset();
        }
        
        function showMovimientoModal() {
            document.getElementById('modal-movimiento').classList.add('active');
            document.getElementById('form-movimiento').reset();
            loadProductosSelect('mov');
        }
        
        function showVentaModal() {
            document.getElementById('modal-venta').classList.add('active');
            document.getElementById('form-venta').reset();
            loadProductosSelect('venta');
            document.getElementById('venta-total').textContent = '$0.00';
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
        }
        
        // Cerrar modal al hacer clic fuera
        document.querySelectorAll('.modal-overlay').forEach(overlay => {
            overlay.addEventListener('click', (e) => {
                if (e.target === overlay) {
                    overlay.classList.remove('active');
                }
            });
        });
        
        // ==================== FORMULARIOS ====================
        
        async function submitProducto(event) {
            event.preventDefault();
            const form = event.target;
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());
            
            try {
                const response = await fetch('api.php?action=productos', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showMessage('producto-success', '✓ Producto creado exitosamente');
                    form.reset();
                    setTimeout(() => {
                        closeModal('modal-producto');
                        loadProductos();
                        loadKPIs();
                    }, 1500);
                } else {
                    showMessage('producto-error', '✗ Error: ' + (result.error || 'No se pudo crear el producto'));
                }
            } catch (error) {
                showMessage('producto-error', '✗ Error de conexión: ' + error.message);
            }
        }
        
        async function submitMovimiento(event) {
            event.preventDefault();
            const form = event.target;
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());
            
            try {
                const response = await fetch('api.php?action=movimientos', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showMessage('movimiento-success', `✓ Movimiento registrado. Stock actualizado: ${result.stock_nuevo}`);
                    form.reset();
                    setTimeout(() => {
                        closeModal('modal-movimiento');
                        loadProductos();
                        loadMovimientos();
                        loadKPIs();
                        loadAlertas();
                    }, 1500);
                } else {
                    showMessage('movimiento-error', '✗ Error: ' + (result.error || 'No se pudo registrar el movimiento'));
                }
            } catch (error) {
                showMessage('movimiento-error', '✗ Error de conexión: ' + error.message);
            }
        }
        
        async function submitVenta(event) {
            event.preventDefault();
            const form = event.target;
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());
            
            try {
                const response = await fetch('api.php?action=ventas', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showMessage('venta-success', `✓ Venta registrada exitosamente. Total: $${parseFloat(result.total).toLocaleString('es-MX', {minimumFractionDigits: 2})}`);
                    form.reset();
                    document.getElementById('venta-total').textContent = '$0.00';
                    setTimeout(() => {
                        closeModal('modal-venta');
                        loadProductos();
                        loadMovimientos();
                        loadKPIs();
                        loadAlertas();
                    }, 2000);
                } else {
                    showMessage('venta-error', '✗ Error: ' + (result.error || 'No se pudo registrar la venta'));
                }
            } catch (error) {
                showMessage('venta-error', '✗ Error de conexión: ' + error.message);
            }
        }
        
        function showMessage(elementId, message) {
            const element = document.getElementById(elementId);
            element.textContent = message;
            element.classList.add('show');
            setTimeout(() => {
                element.classList.remove('show');
            }, 5000);
        }
        
        // ==================== CALCULAR TOTAL VENTA ====================
        
        function calcularTotal() {
            const cantidad = parseFloat(document.getElementById('venta-cantidad').value) || 0;
            const precio = parseFloat(document.getElementById('venta-precio').value) || 0;
            const total = cantidad * precio;
            document.getElementById('venta-total').textContent = '$' + total.toLocaleString('es-MX', {minimumFractionDigits: 2});
        }
        
        // ==================== ACTUALIZAR INFO STOCK ====================
        
        function updateStockInfo(tipo) {
            const selectId = tipo === 'venta' ? 'select-producto-venta' : 'select-producto-mov';
            const infoId = tipo === 'venta' ? 'stock-info-venta' : 'stock-info-mov';
            const productoId = document.getElementById(selectId).value;
            
            if (!productoId) {
                document.getElementById(infoId).innerHTML = '';
                if (tipo === 'venta') {
                    document.getElementById('venta-precio').value = '';
                }
                return;
            }
            
            const producto = productosData.find(p => p.id == productoId);
            if (producto) {
                const stockColor = producto.stock_actual <= producto.stock_minimo ? 'var(--color-danger)' : 'var(--color-accent)';
                document.getElementById(infoId).innerHTML = `
                    Stock disponible: <strong style="color: ${stockColor}">${producto.stock_actual}</strong> ${producto.unidad_medida} | 
                    Precio: <strong>$${parseFloat(producto.precio_venta).toLocaleString('es-MX', {minimumFractionDigits: 2})}</strong>
                `;
                
                if (tipo === 'venta') {
                    document.getElementById('venta-precio').value = producto.precio_venta;
                    calcularTotal();
                }
            }
        }
        
        // ==================== CARGAR SELECTS ====================
        
        async function loadCategorias() {
            try {
                const response = await fetch('api.php?action=categorias');
                categoriasData = await response.json();
                
                const select = document.getElementById('select-categoria');
                select.innerHTML = '<option value="">Seleccionar...</option>';
                categoriasData.forEach(cat => {
                    select.innerHTML += `<option value="${cat.id}">${cat.nombre}</option>`;
                });
            } catch (error) {
                console.error('Error cargando categorías:', error);
            }
        }
        
        async function loadProveedores() {
            try {
                const response = await fetch('api.php?action=proveedores');
                proveedoresData = await response.json();
                
                const select = document.getElementById('select-proveedor');
                select.innerHTML = '<option value="">Seleccionar...</option>';
                proveedoresData.forEach(prov => {
                    select.innerHTML += `<option value="${prov.id}">${prov.nombre}</option>`;
                });
            } catch (error) {
                console.error('Error cargando proveedores:', error);
            }
        }
        
        async function loadProductosSelect(tipo) {
            if (productosData.length === 0) {
                const response = await fetch('api.php?action=productos');
                productosData = await response.json();
            }
            
            const selectId = tipo === 'venta' ? 'select-producto-venta' : 'select-producto-mov';
            const select = document.getElementById(selectId);
            select.innerHTML = '<option value="">Seleccionar producto...</option>';
            
            productosData.forEach(prod => {
                select.innerHTML += `<option value="${prod.id}">[${prod.codigo}] ${prod.nombre} (Stock: ${prod.stock_actual})</option>`;
            });
        }
        
        // Función para cambiar de tab
        function showTab(tabName, event) {
            // Ocultar todos los tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Mostrar el tab seleccionado
            document.getElementById(tabName).classList.add('active');
            if (event && event.target) {
                event.target.classList.add('active');
            } else {
                // Encontrar el botón correcto si no hay event
                document.querySelectorAll('.tab').forEach(tab => {
                    if (tab.textContent.toLowerCase().includes(tabName) || 
                        tab.onclick.toString().includes(tabName)) {
                        tab.classList.add('active');
                    }
                });
            }
        }
        
        // Cargar KPIs
        async function loadKPIs() {
            try {
                const response = await fetch('api.php?action=kpis');
                const data = await response.json();
                
                document.getElementById('kpi-productos').textContent = data.total_productos;
                document.getElementById('kpi-valor').textContent = '$' + data.valor_inventario.toLocaleString('es-MX', {minimumFractionDigits: 2});
                document.getElementById('kpi-critico').textContent = data.stock_critico;
                document.getElementById('kpi-ventas').textContent = data.ventas_mes;
                document.getElementById('kpi-ingresos').textContent = 'Ingresos: $' + (data.ingresos_mes || 0).toLocaleString('es-MX', {minimumFractionDigits: 2});
                
                // Top productos
                const topChart = document.getElementById('top-productos-chart');
                const maxVentas = Math.max(...data.top_productos.map(p => p.total_vendido), 1);
                topChart.innerHTML = data.top_productos.map(p => `
                    <div class="chart-bar">
                        <div class="chart-bar-label">${p.codigo}</div>
                        <div class="chart-bar-track">
                            <div class="chart-bar-fill" style="width: ${(p.total_vendido / maxVentas) * 100}%">
                                ${p.total_vendido}
                            </div>
                        </div>
                    </div>
                `).join('');
                
                // Ventas diarias
                const ventasChart = document.getElementById('ventas-diarias-chart');
                if (data.ventas_diarias && data.ventas_diarias.length > 0) {
                    const maxIngresos = Math.max(...data.ventas_diarias.map(v => v.ingresos), 1);
                    ventasChart.innerHTML = data.ventas_diarias.map(v => {
                        const fecha = new Date(v.fecha);
                        const dia = fecha.toLocaleDateString('es-MX', {weekday: 'short'});
                        return `
                            <div class="line-chart-bar" style="height: ${(v.ingresos / maxIngresos) * 100}%" title="$${v.ingresos.toLocaleString('es-MX')}">
                                <div class="line-chart-label">${dia}</div>
                            </div>
                        `;
                    }).join('');
                } else {
                    ventasChart.innerHTML = '<p style="text-align: center; color: var(--color-text-muted);">No hay datos de ventas</p>';
                }
                
            } catch (error) {
                console.error('Error cargando KPIs:', error);
            }
        }
        
        // Cargar productos
        async function loadProductos() {
            try {
                const response = await fetch('api.php?action=productos');
                productosData = await response.json();
                
                const tbody = document.getElementById('productos-tbody');
                tbody.innerHTML = productosData.map(p => {
                    const margen = ((p.precio_venta - p.precio_compra) / p.precio_compra * 100).toFixed(1);
                    let estadoBadge = '';
                    if (p.estado_stock === 'critico') {
                        estadoBadge = '<span class="badge badge-danger">Crítico</span>';
                    } else if (p.estado_stock === 'bajo') {
                        estadoBadge = '<span class="badge badge-warning">Bajo</span>';
                    } else {
                        estadoBadge = '<span class="badge badge-success">Normal</span>';
                    }
                    
                    return `
                        <tr>
                            <td><strong>${p.codigo}</strong></td>
                            <td>${p.nombre}</td>
                            <td>${p.categoria_nombre || '-'}</td>
                            <td><strong>${p.stock_actual}</strong> ${p.unidad_medida}</td>
                            <td>${estadoBadge}</td>
                            <td>$${parseFloat(p.precio_compra).toLocaleString('es-MX', {minimumFractionDigits: 2})}</td>
                            <td>$${parseFloat(p.precio_venta).toLocaleString('es-MX', {minimumFractionDigits: 2})}</td>
                            <td style="color: var(--color-accent)">${margen}%</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-icon" onclick="quickSale(${p.id})" title="Venta rápida">💰</button>
                                    <button class="btn-icon" onclick="quickMovement(${p.id})" title="Movimiento">📦</button>
                                </div>
                            </td>
                        </tr>
                    `;
                }).join('');
                
            } catch (error) {
                console.error('Error cargando productos:', error);
            }
        }
        
        // Cargar movimientos
        async function loadMovimientos() {
            try {
                const response = await fetch('api.php?action=movimientos&limit=100');
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const movimientos = await response.json();
                
                const tbody = document.getElementById('movimientos-tbody');
                
                if (!movimientos || movimientos.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="8" style="text-align: center; padding: 40px; color: var(--color-text-muted);">No hay movimientos registrados</td></tr>';
                    return;
                }
                
                tbody.innerHTML = movimientos.map(m => {
                    const fecha = new Date(m.fecha_movimiento);
                    let tipoBadge = '';
                    if (m.tipo_movimiento === 'entrada') {
                        tipoBadge = '<span class="badge badge-success">Entrada</span>';
                    } else if (m.tipo_movimiento === 'salida') {
                        tipoBadge = '<span class="badge badge-danger">Salida</span>';
                    } else {
                        tipoBadge = '<span class="badge badge-warning">Ajuste</span>';
                    }
                    
                    return `
                        <tr>
                            <td>${fecha.toLocaleDateString('es-MX')} ${fecha.toLocaleTimeString('es-MX', {hour: '2-digit', minute: '2-digit'})}</td>
                            <td>${tipoBadge}</td>
                            <td><strong>${m.producto_codigo}</strong> - ${m.producto_nombre}</td>
                            <td><strong>${m.cantidad}</strong></td>
                            <td>$${parseFloat(m.costo_total).toLocaleString('es-MX', {minimumFractionDigits: 2})}</td>
                            <td>${m.stock_anterior}</td>
                            <td><strong>${m.stock_nuevo}</strong></td>
                            <td>${m.motivo || '-'}</td>
                        </tr>
                    `;
                }).join('');
                
            } catch (error) {
                console.error('Error cargando movimientos:', error);
                const tbody = document.getElementById('movimientos-tbody');
                tbody.innerHTML = '<tr><td colspan="8" style="text-align: center; padding: 40px; color: var(--color-danger);">Error al cargar movimientos: ' + error.message + '</td></tr>';
            }
        }
        
        // Cargar alertas
        async function loadAlertas() {
            try {
                const response = await fetch('api.php?action=alertas');
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const alertas = await response.json();
                
                const tbody = document.getElementById('alertas-tbody');
                
                if (!alertas || alertas.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 40px; color: var(--color-text-muted);">✓ No hay productos con stock bajo</td></tr>';
                    return;
                }
                
                tbody.innerHTML = alertas.map(a => {
                    const porcentaje = (a.stock_actual / a.stock_minimo * 100).toFixed(0);
                    let estadoBadge = '';
                    if (a.stock_actual <= a.stock_minimo) {
                        estadoBadge = '<span class="badge badge-danger">⚠ Crítico</span>';
                    } else {
                        estadoBadge = '<span class="badge badge-warning">⚠ Bajo</span>';
                    }
                    
                    return `
                        <tr>
                            <td><strong>${a.codigo}</strong></td>
                            <td>${a.nombre}</td>
                            <td>${a.categoria || '-'}</td>
                            <td><strong style="color: var(--color-danger)">${a.stock_actual}</strong></td>
                            <td>${a.stock_minimo}</td>
                            <td>${estadoBadge}</td>
                        </tr>
                    `;
                }).join('');
                
            } catch (error) {
                console.error('Error cargando alertas:', error);
                const tbody = document.getElementById('alertas-tbody');
                tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 40px; color: var(--color-danger);">Error al cargar alertas: ' + error.message + '</td></tr>';
            }
        }
        
        // Filtrar tabla
        function filterTable(tableId, searchText) {
            const table = document.getElementById(tableId);
            const rows = table.getElementsByTagName('tr');
            const search = searchText.toLowerCase();
            
            for (let i = 1; i < rows.length; i++) {
                const row = rows[i];
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(search) ? '' : 'none';
            }
        }
        
        // Acciones rápidas
        function quickSale(productId) {
            showVentaModal();
            setTimeout(() => {
                document.getElementById('select-producto-venta').value = productId;
                updateStockInfo('venta');
            }, 100);
        }
        
        function quickMovement(productId) {
            showMovimientoModal();
            setTimeout(() => {
                document.getElementById('select-producto-mov').value = productId;
                updateStockInfo('mov');
            }, 100);
        }
    </script>
</body>
</html>