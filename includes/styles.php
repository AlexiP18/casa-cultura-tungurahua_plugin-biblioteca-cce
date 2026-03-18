<?php
/**
 * Estilos CSS del plugin - Colores institucionales Casa de la Cultura Tungurahua
 */

if (!defined('ABSPATH')) {
    exit;
}

function ccn_biblioteca_estilos() {
    // Obtener colores personalizados desde el admin
    $color_primario = get_option('ccn_biblioteca_color_primario', '#8B4513');
    $color_secundario = get_option('ccn_biblioteca_color_secundario', '#5a4a3a');
    $color_acento = get_option('ccn_biblioteca_color_acento', '#f5deb3');
    ?>
    <style>
        /* ===== VARIABLES DE COLORES INSTITUCIONALES ===== */
        /* Casa de la Cultura - Tonos tierra, terracota, dorado */
        :root {
            --ccn-color-primario: <?php echo esc_attr($color_primario); ?>;
            --ccn-color-secundario: <?php echo esc_attr($color_secundario); ?>;
            --ccn-color-acento: <?php echo esc_attr($color_acento); ?>;
        }
        
        /* ===== CONTENEDOR PRINCIPAL ===== */
        .ccn-biblioteca-container {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            max-width: 100%;
            margin: 30px 0;
            background: #ffffff;
            border-radius: 6px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            border: 1px solid #d4c4b0;
        }
        
        .ccn-biblioteca-container * {
            box-sizing: border-box;
        }
        
        /* ===== HEADER ===== */
        .ccn-biblioteca-header {
            background: var(--ccn-color-primario);
            color: white;
            padding: 25px 25px;
        }
        
        .ccn-header-content {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .ccn-logo-titulo-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }
        
        .ccn-logo-cce {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .ccn-logo-cce a {
            display: flex;
            align-items: center;
            text-decoration: none;
        }
        
        .ccn-logo-cce img,
        .ccn-logo-cce svg {
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2)) brightness(0) invert(1);
            transition: transform 0.3s ease, filter 0.3s ease;
        }
        
        .ccn-logo-cce a:hover img,
        .ccn-logo-cce a:hover svg,
        .svg-logo-hover:hover {
            transform: scale(1.05);
            filter: drop-shadow(0 3px 6px rgba(0,0,0,0.3)) brightness(0) invert(1);
        }
        
        .ccn-titulo-subtitulo {
            text-align: left;
        }
        
        .ccn-biblioteca-titulo {
            margin: 0 0 4px 0;
            font-size: 26px;
            font-weight: 700;
        }
        
        .ccn-biblioteca-subtitulo {
            margin: 0;
            font-size: 14px;
            opacity: 0.9;
            font-weight: 400;
        }
        
        /* ===== ESTADISTICAS ===== */
        .ccn-stats-container {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .ccn-stat-item {
            background: rgba(255, 255, 255, 0.15);
            padding: 12px 20px;
            border-radius: 4px;
            text-align: center;
            min-width: 110px;
            border: 1px solid rgba(255,255,255,0.2);
        }
        
        .ccn-stat-item:hover {
            background: rgba(255, 255, 255, 0.22);
        }
        
        .ccn-stat-numero {
            display: block;
            font-size: 26px;
            font-weight: 700;
            line-height: 1.2;
        }
        
        .ccn-stat-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.85;
            margin-top: 2px;
            display: block;
        }
        
        .ccn-stat-disponible {
            background: rgba(76, 175, 80, 0.3);
            border-color: rgba(76, 175, 80, 0.5);
        }
        
        .ccn-stat-prestado {
            background: rgba(255, 152, 0, 0.3);
            border-color: rgba(255, 152, 0, 0.5);
        }
        
        /* ===== TABLA ===== */
        .ccn-tabla-wrapper {
            overflow-x: auto;
        }
        
        .ccn-tabla-libros {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        
        /* ===== HEADER DE BÚSQUEDA Y FILTROS ===== */
        .ccn-th-busqueda-filtros {
            background: #f5f0eb;
            padding: 0 !important;
            border-bottom: 2px solid #d4c4b0;
        }
        
        .ccn-busqueda-filtros-header {
            padding: 15px 20px;
        }
        
        /* Búsqueda arriba - ancho completo */
        .ccn-busqueda-row {
            margin-bottom: 12px;
        }
        
        .ccn-busqueda {
            position: relative;
            width: 100%;
        }
        
        .ccn-busqueda-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 16px;
            opacity: 0.5;
            pointer-events: none;
        }
        
        .ccn-input-buscar {
            width: 100%;
            padding: 10px 15px 10px 40px;
            border: 1px solid #c9b99a;
            border-radius: 4px;
            font-size: 14px;
            background: white;
            color: #333;
        }
        
        .ccn-input-buscar::placeholder {
            color: #999;
        }
        
        .ccn-input-buscar:focus {
            outline: none;
            border-color: var(--ccn-color-primario);
            box-shadow: 0 0 0 2px rgba(139, 69, 19, 0.15);
        }
        
        /* Filtros abajo */
        .ccn-filtros-row {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: center;
            justify-content: space-between;
        }
        
        .ccn-filtros-grupo {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            flex: 1;
        }
        
        .ccn-filtro {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .ccn-filtro label {
            font-size: 12px;
            font-weight: 600;
            color: #5a4a3a;
            white-space: nowrap;
        }
        
        .ccn-select-filtro {
            padding: 6px 10px;
            border: 1px solid #c9b99a;
            border-radius: 4px;
            font-size: 13px;
            background: white;
            cursor: pointer;
            color: #333;
            min-width: 140px;
        }
        
        .ccn-select-filtro:focus {
            outline: none;
            border-color: #8B4513;
        }
        
        .ccn-info-resultados {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .ccn-contador-badge {
            background: var(--ccn-color-primario);
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .ccn-btn-limpiar {
            background: #e8e0d5;
            border: 1px solid #c9b99a;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
            color: #5a4a3a;
            font-weight: 500;
        }
        
        .ccn-btn-limpiar:hover {
            background: #d4c4b0;
        }
        
        /* ===== ENCABEZADOS DE LA TABLA ===== */
        .ccn-tabla-libros thead tr:last-child {
            background: var(--ccn-color-secundario);
        }
        
        .ccn-tabla-libros thead tr:last-child th {
            color: white;
            padding: 10px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
            user-select: none;
            border-right: 1px solid rgba(255,255,255,0.1);
        }
        
        .ccn-tabla-libros thead tr:last-child th:last-child {
            border-right: none;
        }
        
        .ccn-tabla-libros thead tr:last-child th:hover {
            background: rgba(255,255,255,0.1);
        }
        
        .ccn-tabla-libros thead tr:last-child th.ccn-sort-asc::after,
        .ccn-tabla-libros thead tr:last-child th.ccn-sort-desc::after {
            content: '';
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            border: 4px solid transparent;
        }
        
        .ccn-tabla-libros thead tr:last-child th.ccn-sort-asc::after {
            border-bottom-color: white;
            margin-top: -2px;
        }
        
        .ccn-tabla-libros thead tr:last-child th.ccn-sort-desc::after {
            border-top-color: white;
            margin-top: 2px;
        }
        
        /* ===== CUERPO DE LA TABLA - FILAS COMPACTAS ===== */
        .ccn-tabla-libros td {
            padding: 8px 12px;
            border-bottom: 1px solid #e8e0d5;
            vertical-align: middle;
            color: #333;
        }
        
        .ccn-tabla-libros tbody tr {
            transition: background 0.15s ease;
        }
        
        .ccn-tabla-libros tbody tr:hover {
            background-color: #faf6f1;
        }
        
        .ccn-tabla-libros tbody tr:nth-child(even) {
            background-color: #fdfcfa;
        }
        
        .ccn-tabla-libros tbody tr:nth-child(even):hover {
            background-color: #faf6f1;
        }
        
        /* ===== CELDAS ===== */
        .ccn-td-codigo {
            width: 70px;
            font-family: "SF Mono", "Consolas", monospace;
            font-weight: 600;
            color: var(--ccn-color-primario);
        }
        
        .ccn-td-titulo {
            color: #333;
            font-weight: 500;
        }
        
        .ccn-td-autor {
            color: #666;
            max-width: 200px;
        }
        
        .ccn-td-ejemplares {
            white-space: nowrap;
        }
        
        .ccn-ejemplares-total {
            font-weight: 600;
            color: #333;
        }
        
        .ccn-ejemplares-prestados {
            font-size: 11px;
            color: #e67e00;
            margin-left: 4px;
        }
        
        /* ===== ESTADOS ===== */
        .ccn-estado {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }
        
        .ccn-disponible {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #a5d6a7;
        }
        
        .ccn-no-disponible {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ef9a9a;
        }
        
        /* ===== COLUMNA DE ACCIONES ===== */
        .ccn-th-acciones {
            width: 60px;
            text-align: center !important;
        }
        
        .ccn-td-acciones {
            text-align: center;
        }
        
        .ccn-btn-copiar {
            background: #f5f0eb;
            border: 1px solid #d4c4b0;
            border-radius: 3px;
            padding: 4px 8px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.2s ease;
        }
        
        .ccn-btn-copiar:hover {
            background: var(--ccn-color-primario);
            border-color: var(--ccn-color-primario);
        }
        
        .ccn-btn-copiar.copiado {
            background: #4CAF50;
            border-color: #4CAF50;
        }
        
        /* ===== FOOTER DE LA TABLA - PAGINACIÓN ===== */
        .ccn-tabla-libros tfoot td {
            background: #f5f0eb;
            padding: 0;
            border-top: 2px solid #d4c4b0;
        }
        
        .ccn-tabla-paginacion-footer {
            padding: 12px 20px;
        }
        
        .ccn-paginacion-wrapper {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }
        
        .ccn-paginacion-filas {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #5a4a3a;
        }
        
        .ccn-paginacion-filas label {
            font-weight: 500;
        }
        
        .ccn-select-filas-pagina {
            padding: 5px 8px;
            border: 1px solid #c9b99a;
            border-radius: 3px;
            font-size: 13px;
            background: white;
            cursor: pointer;
        }
        
        .ccn-select-filas-pagina:focus {
            outline: none;
            border-color: #8B4513;
        }
        
        .ccn-paginacion-info {
            font-size: 13px;
            color: #5a4a3a;
        }
        
        .ccn-paginacion-info strong {
            color: #333;
            font-weight: 600;
        }
        
        .ccn-paginacion-controles {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .ccn-btn-pag {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #c9b99a;
            border-radius: 3px;
            background: white;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            color: #5a4a3a;
            transition: all 0.2s ease;
        }
        
        .ccn-btn-pag:hover:not(:disabled) {
            background: #8B4513;
            border-color: #8B4513;
            color: white;
        }
        
        .ccn-btn-pag:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }
        
        .ccn-paginacion-pagina {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: #5a4a3a;
            margin: 0 8px;
        }
        
        .ccn-input-pagina {
            width: 50px;
            padding: 5px 6px;
            border: 1px solid #c9b99a;
            border-radius: 3px;
            font-size: 13px;
            text-align: center;
            background: white;
        }
        
        .ccn-input-pagina:focus {
            outline: none;
            border-color: #8B4513;
        }
        
        /* Ocultar flechas del input number */
        .ccn-input-pagina::-webkit-outer-spin-button,
        .ccn-input-pagina::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        
        .ccn-input-pagina[type=number] {
            -moz-appearance: textfield;
        }
        
        /* ===== FOOTER GENERAL ===== */
        .ccn-biblioteca-footer {
            background: var(--ccn-color-primario);
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            color: white;
            font-size: 13px;
        }
        
        .ccn-footer-info {
            opacity: 0.8;
        }
        
        .ccn-footer-contacto strong {
            color: var(--ccn-color-acento);
        }
        
        /* ===== MENSAJES ===== */
        .ccn-error {
            background: #ffebee;
            color: #c62828;
            padding: 25px;
            border-radius: 4px;
            text-align: center;
            margin: 20px;
            border: 1px solid #ef9a9a;
        }
        
        .ccn-error-icon {
            font-size: 40px;
            display: block;
            margin-bottom: 10px;
        }
        
        .ccn-aviso {
            background: #fff8e1;
            color: #f57f17;
            padding: 25px;
            border-radius: 4px;
            text-align: center;
            margin: 20px;
            border: 1px solid #ffe082;
        }
        
        .ccn-aviso-icon {
            font-size: 40px;
            display: block;
            margin-bottom: 10px;
        }
        
        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            .ccn-stats-container {
                gap: 10px;
            }
            
            .ccn-stat-item {
                padding: 10px 15px;
                min-width: 90px;
            }
            
            .ccn-stat-numero {
                font-size: 22px;
            }
            
            .ccn-filtros-row {
                flex-direction: column;
                align-items: stretch;
            }
            
            .ccn-info-resultados {
                justify-content: flex-start;
            }
            
            .ccn-paginacion-wrapper {
                flex-direction: column;
                text-align: center;
            }
        }
        
        @media (max-width: 768px) {
            .ccn-biblioteca-header {
                padding: 20px 15px;
            }
            
            .ccn-biblioteca-titulo {
                font-size: 20px;
                flex-direction: column;
                gap: 8px;
            }
            
            .ccn-stats-container {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }
            
            .ccn-stat-item {
                padding: 10px;
                min-width: auto;
            }
            
            .ccn-stat-numero {
                font-size: 20px;
            }
            
            .ccn-busqueda-filtros-header {
                padding: 12px 15px;
            }
            
            .ccn-filtros-grupo {
                flex-direction: column;
                gap: 8px;
            }
            
            .ccn-filtro {
                width: 100%;
            }
            
            .ccn-select-filtro {
                flex: 1;
            }
            
            .ccn-tabla-libros th,
            .ccn-tabla-libros td {
                padding: 6px 8px;
                font-size: 12px;
            }
            
            .ccn-th-ejemplares,
            .ccn-td-ejemplares {
                display: none;
            }
            
            .ccn-biblioteca-footer {
                flex-direction: column;
                text-align: center;
                padding: 15px;
            }
            
            .ccn-paginacion-controles {
                flex-wrap: wrap;
                justify-content: center;
            }
        }
        
        @media (max-width: 480px) {
            .ccn-th-autor,
            .ccn-td-autor {
                display: none;
            }
            
            .ccn-td-titulo {
                font-size: 12px;
            }
            
            .ccn-estado {
                padding: 3px 6px;
                font-size: 10px;
            }
            
            .ccn-btn-pag {
                width: 28px;
                height: 28px;
                font-size: 12px;
            }
            
            .ccn-input-pagina {
                width: 40px;
            }
        }
    </style>
    <?php
}
add_action('wp_head', 'ccn_biblioteca_estilos');