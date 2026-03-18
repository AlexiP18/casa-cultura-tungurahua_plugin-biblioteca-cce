<?php
/**
 * Shortcode principal para mostrar la tabla de biblioteca
 * Uso: [biblioteca] o [biblioteca limite="100" autor="Casa de la Cultura"]
 */

if (!defined('ABSPATH')) {
    exit;
}

function ccn_shortcode_biblioteca($atts) {
    
    // Atributos por defecto
    $atts = shortcode_atts(array(
        'limite'   => 500,
        'autor'    => '',
        'busqueda' => 'true',
    ), $atts, 'biblioteca');
    
    // Conexion a BD externa
    $db = new wpdb(CCN_LIB_DB_USER, CCN_LIB_DB_PASS, CCN_LIB_DB_NAME, CCN_LIB_DB_HOST);
    
    // Verificar conexion
    if (!empty($db->last_error)) {
        return ccn_mostrar_error('No se pudo conectar a la base de datos de la biblioteca. Por favor contacte al administrador.');
    }
    
    // Configurar charset
    if ( method_exists($db, 'set_charset') ) {
        $db->set_charset($db->dbh, 'utf8mb4');
    }
    
    // Construir query
    $sql = "SELECT 
                id,
                titulo,
                autor,
                ejemplares,
                prestados,
                (ejemplares - prestados) AS disponibles
            FROM " . CCN_LIB_DB_TABLE . " 
            WHERE 1=1";
    
    // Filtro por autor si se especifica
    if (!empty($atts['autor'])) {
        $sql .= $db->prepare(" AND autor LIKE %s", '%' . $atts['autor'] . '%');
    }
    
    $sql .= " ORDER BY titulo ASC";
    $sql .= $db->prepare(" LIMIT %d", intval($atts['limite']));
    
    // Ejecutar query
    $libros = $db->get_results($sql);
    
    // Verificar si hay resultados
    if (empty($libros)) {
        return ccn_mostrar_aviso('No se encontraron libros en la biblioteca.');
    }
    
    // Obtener autores para el filtro
    $autores = $db->get_col("SELECT DISTINCT autor FROM " . CCN_LIB_DB_TABLE . " WHERE autor IS NOT NULL AND autor != '' ORDER BY autor");
    
    // Obtener estadisticas
    $stats = $db->get_row("SELECT 
        COUNT(*) as total_titulos,
        SUM(ejemplares) as total_ejemplares,
        SUM(prestados) as total_prestados,
        SUM(ejemplares - prestados) as total_disponibles
    FROM " . CCN_LIB_DB_TABLE);
    
    // ID unico para la tabla
    $tabla_id = 'ccn-biblioteca-' . wp_rand(1000, 9999);
    
    // Obtener logo personalizado desde el admin
    $logo_personalizado = get_option('ccn_biblioteca_logo_url', '');
    $logo_url = !empty($logo_personalizado) ? $logo_personalizado : plugin_dir_url(dirname(__FILE__)) . 'icons/Logo CCE Rojo.svg';
    
    // Construir HTML
    ob_start();
    ?>

    <div class="ccn-biblioteca-container" id="<?php echo esc_attr($tabla_id); ?>-container">
        <!-- HEADER MODERNO -->
        <div class="ccn-biblioteca-header">
            <div class="ccn-header-content">
                <div class="ccn-logo-titulo-wrapper">
                    <span class="ccn-logo-cce">
                        <a href="https://culturatungurahua.com" rel="noopener" target="_blank">
                            <img src="<?php echo esc_url($logo_url); ?>" 
                                 alt="Logo Casa de la Cultura Ecuatoriana" 
                                 class="svg-logo-hover"
                                 width="115" 
                                 height="62">
                        </a>
                    </span>
                    <div class="ccn-titulo-subtitulo">
                        <h2 class="ccn-biblioteca-titulo">Catálogo de la Biblioteca</h2>
                        <p class="ccn-biblioteca-subtitulo">Casa de la Cultura Ecuatoriana - Núcleo de Tungurahua</p>
                    </div>
                </div>
            </div>
            <div class="ccn-stats-container">
                <div class="ccn-stat-item">
                    <span class="ccn-stat-numero"><?php echo number_format($stats->total_titulos); ?></span>
                    <span class="ccn-stat-label">Títulos</span>
                </div>
                <div class="ccn-stat-item">
                    <span class="ccn-stat-numero"><?php echo number_format($stats->total_ejemplares); ?></span>
                    <span class="ccn-stat-label">Ejemplares</span>
                </div>
                <div class="ccn-stat-item ccn-stat-disponible">
                    <span class="ccn-stat-numero"><?php echo number_format($stats->total_disponibles); ?></span>
                    <span class="ccn-stat-label">Disponibles</span>
                </div>
                <div class="ccn-stat-item ccn-stat-prestado">
                    <span class="ccn-stat-numero"><?php echo number_format($stats->total_prestados); ?></span>
                    <span class="ccn-stat-label">Prestados</span>
                </div>
            </div>
        </div>

        <!-- TABLA MODERNA -->
        <div class="ccn-tabla-wrapper">
            <table class="ccn-tabla-libros" id="<?php echo esc_attr($tabla_id); ?>">
                <thead>
                    <tr>
                        <th colspan="6" class="ccn-th-busqueda-filtros">
                            <div class="ccn-busqueda-filtros-header">
                                <!-- BÚSQUEDA ARRIBA -->
                                <div class="ccn-busqueda-row">
                                    <div class="ccn-busqueda">
                                        <span class="ccn-busqueda-icon">🔍</span>
                                        <input type="text" id="<?php echo esc_attr($tabla_id); ?>-buscar" class="ccn-input-buscar" placeholder="Buscar por título, autor, código...">
                                    </div>
                                </div>
                                <!-- FILTROS ABAJO -->
                                <div class="ccn-filtros-row">
                                    <div class="ccn-filtros-grupo">
                                        <?php if (!empty($autores)): ?>
                                        <div class="ccn-filtro">
                                            <label for="<?php echo esc_attr($tabla_id); ?>-autor">Autor:</label>
                                            <select id="<?php echo esc_attr($tabla_id); ?>-autor" class="ccn-select-filtro">
                                                <option value="">Todos los autores</option>
                                                <?php foreach ($autores as $aut): ?>
                                                    <option value="<?php echo esc_attr($aut); ?>"><?php echo esc_html($aut); ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <?php endif; ?>
                                        <div class="ccn-filtro">
                                            <label for="<?php echo esc_attr($tabla_id); ?>-disponibilidad">Disponibilidad:</label>
                                            <select id="<?php echo esc_attr($tabla_id); ?>-disponibilidad" class="ccn-select-filtro">
                                                <option value="">Todos</option>
                                                <option value="disponible">Disponibles</option>
                                                <option value="agotado">Sin ejemplares</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="ccn-info-resultados">
                                        <span class="ccn-contador-badge">
                                            <span id="<?php echo esc_attr($tabla_id); ?>-contador"><?php echo count($libros); ?></span> títulos
                                        </span>
                                        <button type="button" id="<?php echo esc_attr($tabla_id); ?>-limpiar" class="ccn-btn-limpiar">Limpiar filtros</button>
                                    </div>
                                </div>
                            </div>
                        </th>
                    </tr>
                    <tr>
                        <th class="ccn-th-codigo" data-sort="codigo">Código</th>
                        <th class="ccn-th-titulo" data-sort="titulo">Título</th>
                        <th class="ccn-th-autor" data-sort="autor">Autor</th>
                        <th class="ccn-th-ejemplares">Ejemplares</th>
                        <th class="ccn-th-estado">Estado</th>
                        <th class="ccn-th-acciones">Copiar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($libros as $libro):
                        $disponibles = intval($libro->disponibles);
                        $total = intval($libro->ejemplares);
                        $prestados = intval($libro->prestados);
                        $hay_disponibles = $disponibles > 0;
                        $info_libro = "Código: " . $libro->id . " | Título: " . $libro->titulo . " | Autor: " . $libro->autor . " | Ejemplares: " . $total . " | Disponibles: " . $disponibles;
                    ?>
                    <tr data-autor="<?php echo esc_attr($libro->autor); ?>" data-disponibilidad="<?php echo $hay_disponibles ? 'disponible' : 'agotado'; ?>" data-codigo="<?php echo intval($libro->id); ?>">
                        <td class="ccn-td-codigo" data-value="<?php echo intval($libro->id); ?>"><?php echo esc_html($libro->id); ?></td>
                        <td class="ccn-td-titulo"><?php echo esc_html($libro->titulo); ?></td>
                        <td class="ccn-td-autor"><?php echo esc_html($libro->autor); ?></td>
                        <td class="ccn-td-ejemplares">
                            <span class="ccn-ejemplares-total"><?php echo $total; ?></span>
                            <?php if ($prestados > 0): ?>
                            <span class="ccn-ejemplares-prestados">(<?php echo $prestados; ?> prest.)</span>
                            <?php endif; ?>
                        </td>
                        <td class="ccn-td-estado">
                            <?php if ($hay_disponibles): ?>
                                <span class="ccn-estado ccn-disponible"><?php echo $disponibles; ?> disp.</span>
                            <?php else: ?>
                                <span class="ccn-estado ccn-no-disponible">No disp.</span>
                            <?php endif; ?>
                        </td>
                        <td class="ccn-td-acciones">
                            <button type="button" class="ccn-btn-copiar" data-info="<?php echo esc_attr($info_libro); ?>" title="Copiar información">
                                📋
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6">
                            <div class="ccn-tabla-paginacion-footer" id="<?php echo esc_attr($tabla_id); ?>-paginacion">
                                <!-- Aquí irán los controles de paginación generados por JS -->
                            </div>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- FOOTER MODERNO -->
        <div class="ccn-biblioteca-footer">
            <div class="ccn-footer-info">Datos actualizados en tiempo real</div>
            <div class="ccn-footer-contacto"><strong>¿Necesitas un libro?</strong> Visítanos en la Casa de la Cultura Ecuatoriana - Núcleo de Tungurahua</div>
        </div>
    </div>
    
    <?php
    return ob_get_clean();
}
add_shortcode('biblioteca', 'ccn_shortcode_biblioteca');

/**
 * Mostrar mensaje de error
 */
function ccn_mostrar_error($mensaje) {
    return '<div class="ccn-error">
        <span class="ccn-error-icon">⚠️</span>
        <strong>Error de conexion</strong><br>
        ' . esc_html($mensaje) . '
    </div>';
}

/**
 * Mostrar mensaje de aviso
 */
function ccn_mostrar_aviso($mensaje) {
    return '<div class="ccn-aviso">
        <span class="ccn-aviso-icon">📚</span>
        ' . esc_html($mensaje) . '
    </div>';
}