<?php
/**
 * Panel de Administración del Plugin CCN Tabla Biblioteca
 * Permite personalizar colores, logo y ver estadísticas
 */

if (!defined('ABSPATH')) {
    exit;
}

class CCN_Biblioteca_Admin {
    
    /**
     * Constructor - Inicializa hooks del admin
     */
    public function __construct() {
        add_action('admin_menu', array($this, 'agregar_menu_admin'));
        add_action('admin_init', array($this, 'registrar_opciones'));
        add_action('admin_enqueue_scripts', array($this, 'cargar_scripts_admin'));
    }
    
    /**
     * Agregar menú en el sidebar de WordPress
     */
    public function agregar_menu_admin() {
        add_menu_page(
            'Biblioteca CCN',                    // Título de la página
            'Biblioteca CCN',                    // Título del menú
            'manage_options',                    // Capacidad requerida
            'ccn-biblioteca',                    // Slug del menú
            array($this, 'renderizar_pagina_admin'), // Callback
            'dashicons-book-alt',                // Icono
            30                                   // Posición
        );
    }
    
    /**
     * Cargar scripts y estilos del admin
     */
    public function cargar_scripts_admin($hook) {
        // Solo cargar en nuestra página
        if ($hook !== 'toplevel_page_ccn-biblioteca') {
            return;
        }
        
        // Cargar el media uploader de WordPress
        wp_enqueue_media();
        
        // Cargar color picker
        wp_enqueue_style('wp-color-picker');
        wp_enqueue_script('wp-color-picker');
    }
    
    /**
     * Registrar opciones en WordPress
     */
    public function registrar_opciones() {
        // Grupo de opciones
        register_setting('ccn_biblioteca_opciones', 'ccn_biblioteca_color_primario', array(
            'type' => 'string',
            'sanitize_callback' => 'sanitize_hex_color',
            'default' => '#8B4513'
        ));
        
        register_setting('ccn_biblioteca_opciones', 'ccn_biblioteca_color_secundario', array(
            'type' => 'string',
            'sanitize_callback' => 'sanitize_hex_color',
            'default' => '#5a4a3a'
        ));
        
        register_setting('ccn_biblioteca_opciones', 'ccn_biblioteca_color_acento', array(
            'type' => 'string',
            'sanitize_callback' => 'sanitize_hex_color',
            'default' => '#f5deb3'
        ));
        
        register_setting('ccn_biblioteca_opciones', 'ccn_biblioteca_logo_url', array(
            'type' => 'string',
            'sanitize_callback' => 'esc_url_raw',
            'default' => ''
        ));
    }
    
    /**
     * Obtener estadísticas de la biblioteca
     */
    private function obtener_estadisticas() {
        $db = new wpdb(CCN_LIB_DB_USER, CCN_LIB_DB_PASS, CCN_LIB_DB_NAME, CCN_LIB_DB_HOST);
        
        if (!empty($db->last_error)) {
            return array(
                'error' => true,
                'mensaje' => 'No se pudo conectar a la base de datos'
            );
        }
        
        $stats = $db->get_row("SELECT 
            COUNT(*) as total_titulos,
            COALESCE(SUM(ejemplares), 0) as total_ejemplares,
            COALESCE(SUM(prestados), 0) as total_prestados,
            COALESCE(SUM(ejemplares - prestados), 0) as total_disponibles
        FROM " . CCN_LIB_DB_TABLE);
        
        return array(
            'error' => false,
            'titulos' => intval($stats->total_titulos),
            'ejemplares' => intval($stats->total_ejemplares),
            'disponibles' => intval($stats->total_disponibles),
            'prestados' => intval($stats->total_prestados)
        );
    }
    
    /**
     * Renderizar la página de administración
     */
    public function renderizar_pagina_admin() {
        // Obtener valores actuales
        $color_primario = get_option('ccn_biblioteca_color_primario', '#8B4513');
        $color_secundario = get_option('ccn_biblioteca_color_secundario', '#5a4a3a');
        $color_acento = get_option('ccn_biblioteca_color_acento', '#f5deb3');
        $logo_url = get_option('ccn_biblioteca_logo_url', '');
        $logo_default = CCN_BIBLIOTECA_URL . 'icons/Logo CCE Rojo.svg';
        
        // Obtener estadísticas
        $stats = $this->obtener_estadisticas();
        
        ?>
        <div class="wrap ccn-admin-wrap">
            <h1>
                <span class="dashicons dashicons-book-alt" style="font-size: 30px; margin-right: 10px;"></span>
                Biblioteca CCN - Panel de Administración
            </h1>
            
            <style>
                .ccn-admin-wrap {
                    max-width: 1200px;
                }
                
                .ccn-admin-section {
                    background: #fff;
                    border: 1px solid #ccd0d4;
                    border-radius: 4px;
                    padding: 20px;
                    margin: 20px 0;
                    box-shadow: 0 1px 1px rgba(0,0,0,.04);
                }
                
                .ccn-admin-section h2 {
                    margin-top: 0;
                    padding-bottom: 10px;
                    border-bottom: 1px solid #eee;
                    display: flex;
                    align-items: center;
                    gap: 10px;
                }
                
                .ccn-stats-grid {
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                    gap: 20px;
                    margin-top: 20px;
                }
                
                .ccn-stat-card {
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    color: white;
                    padding: 25px;
                    border-radius: 8px;
                    text-align: center;
                    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
                }
                
                .ccn-stat-card.titulos {
                    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
                }
                
                .ccn-stat-card.ejemplares {
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                }
                
                .ccn-stat-card.disponibles {
                    background: linear-gradient(135deg, #56ab2f 0%, #a8e6cf 100%);
                }
                
                .ccn-stat-card.prestados {
                    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
                }
                
                .ccn-stat-card .numero {
                    font-size: 48px;
                    font-weight: 700;
                    line-height: 1;
                }
                
                .ccn-stat-card .etiqueta {
                    font-size: 14px;
                    text-transform: uppercase;
                    letter-spacing: 1px;
                    margin-top: 10px;
                    opacity: 0.9;
                }
                
                .ccn-color-row {
                    display: flex;
                    align-items: center;
                    gap: 15px;
                    margin: 15px 0;
                    padding: 15px;
                    background: #f9f9f9;
                    border-radius: 4px;
                }
                
                .ccn-color-row label {
                    min-width: 150px;
                    font-weight: 600;
                }
                
                .ccn-color-preview {
                    width: 40px;
                    height: 40px;
                    border-radius: 4px;
                    border: 2px solid #ddd;
                }
                
                .ccn-logo-section {
                    display: flex;
                    align-items: center;
                    gap: 30px;
                    flex-wrap: wrap;
                }
                
                .ccn-logo-preview {
                    width: 150px;
                    height: 100px;
                    border: 2px dashed #ddd;
                    border-radius: 8px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    background: #f9f9f9;
                    padding: 10px;
                }
                
                .ccn-logo-preview img {
                    max-width: 100%;
                    max-height: 100%;
                    object-fit: contain;
                }
                
                .ccn-logo-buttons {
                    display: flex;
                    flex-direction: column;
                    gap: 10px;
                }
                
                .ccn-error-box {
                    background: #fef7f7;
                    border: 1px solid #f5c6cb;
                    color: #721c24;
                    padding: 15px;
                    border-radius: 4px;
                }
                
                .ccn-shortcode-info {
                    background: #e7f3ff;
                    border: 1px solid #b8daff;
                    padding: 15px;
                    border-radius: 4px;
                    margin-top: 15px;
                }
                
                .ccn-shortcode-info code {
                    background: #fff;
                    padding: 5px 10px;
                    border-radius: 3px;
                    font-size: 14px;
                }
            </style>
            
            <!-- SECCIÓN DE ESTADÍSTICAS -->
            <div class="ccn-admin-section">
                <h2>
                    <span class="dashicons dashicons-chart-bar"></span>
                    Estadísticas en Tiempo Real
                </h2>
                
                <?php if ($stats['error']): ?>
                    <div class="ccn-error-box">
                        <span class="dashicons dashicons-warning"></span>
                        <?php echo esc_html($stats['mensaje']); ?>
                    </div>
                <?php else: ?>
                    <div class="ccn-stats-grid">
                        <div class="ccn-stat-card titulos">
                            <div class="numero"><?php echo number_format($stats['titulos']); ?></div>
                            <div class="etiqueta">Títulos</div>
                        </div>
                        <div class="ccn-stat-card ejemplares">
                            <div class="numero"><?php echo number_format($stats['ejemplares']); ?></div>
                            <div class="etiqueta">Ejemplares</div>
                        </div>
                        <div class="ccn-stat-card disponibles">
                            <div class="numero"><?php echo number_format($stats['disponibles']); ?></div>
                            <div class="etiqueta">Disponibles</div>
                        </div>
                        <div class="ccn-stat-card prestados">
                            <div class="numero"><?php echo number_format($stats['prestados']); ?></div>
                            <div class="etiqueta">Prestados</div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- FORMULARIO DE CONFIGURACIÓN -->
            <form method="post" action="options.php">
                <?php settings_fields('ccn_biblioteca_opciones'); ?>
                
                <!-- SECCIÓN DE COLORES -->
                <div class="ccn-admin-section">
                    <h2>
                        <span class="dashicons dashicons-admin-appearance"></span>
                        Personalización de Colores
                    </h2>
                    
                    <div class="ccn-color-row">
                        <label for="ccn_biblioteca_color_primario">Color Primario</label>
                        <input type="text" 
                               name="ccn_biblioteca_color_primario" 
                               id="ccn_biblioteca_color_primario" 
                               value="<?php echo esc_attr($color_primario); ?>" 
                               class="ccn-color-picker"
                               data-default-color="#8B4513">
                        <span class="description">Header y footer del catálogo</span>
                    </div>
                    
                    <div class="ccn-color-row">
                        <label for="ccn_biblioteca_color_secundario">Color Secundario</label>
                        <input type="text" 
                               name="ccn_biblioteca_color_secundario" 
                               id="ccn_biblioteca_color_secundario" 
                               value="<?php echo esc_attr($color_secundario); ?>" 
                               class="ccn-color-picker"
                               data-default-color="#5a4a3a">
                        <span class="description">Encabezados de la tabla</span>
                    </div>
                    
                    <div class="ccn-color-row">
                        <label for="ccn_biblioteca_color_acento">Color de Acento</label>
                        <input type="text" 
                               name="ccn_biblioteca_color_acento" 
                               id="ccn_biblioteca_color_acento" 
                               value="<?php echo esc_attr($color_acento); ?>" 
                               class="ccn-color-picker"
                               data-default-color="#f5deb3">
                        <span class="description">Destacados y elementos de contacto</span>
                    </div>
                </div>
                
                <!-- SECCIÓN DE LOGO -->
                <div class="ccn-admin-section">
                    <h2>
                        <span class="dashicons dashicons-format-image"></span>
                        Logo del Catálogo
                    </h2>
                    
                    <div class="ccn-logo-section">
                        <div class="ccn-logo-preview" id="ccn-logo-preview">
                            <?php 
                            $logo_mostrar = !empty($logo_url) ? $logo_url : $logo_default;
                            ?>
                            <img src="<?php echo esc_url($logo_mostrar); ?>" alt="Logo actual" id="ccn-logo-img">
                        </div>
                        
                        <div class="ccn-logo-buttons">
                            <input type="hidden" 
                                   name="ccn_biblioteca_logo_url" 
                                   id="ccn_biblioteca_logo_url" 
                                   value="<?php echo esc_attr($logo_url); ?>">
                            
                            <button type="button" class="button button-primary" id="ccn-subir-logo">
                                <span class="dashicons dashicons-upload" style="margin-top: 4px;"></span>
                                Cambiar Logo
                            </button>
                            
                            <button type="button" class="button" id="ccn-restaurar-logo">
                                <span class="dashicons dashicons-image-rotate" style="margin-top: 4px;"></span>
                                Restaurar Logo Original
                            </button>
                        </div>
                        
                        <div>
                            <p><strong>Recomendaciones:</strong></p>
                            <ul style="list-style: disc; margin-left: 20px;">
                                <li>Formato: SVG, PNG o JPG</li>
                                <li>Tamaño recomendado: 150x80 px</li>
                                <li>Fondo transparente preferido</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- INFORMACIÓN DEL SHORTCODE -->
                <div class="ccn-admin-section">
                    <h2>
                        <span class="dashicons dashicons-shortcode"></span>
                        Uso del Shortcode
                    </h2>
                    
                    <div class="ccn-shortcode-info">
                        <p><strong>Shortcode básico:</strong> <code>[biblioteca]</code></p>
                        <p><strong>Con límite:</strong> <code>[biblioteca limite="100"]</code></p>
                        <p><strong>Filtrar por autor:</strong> <code>[biblioteca autor="Casa de la Cultura"]</code></p>
                    </div>
                </div>
                
                <?php submit_button('Guardar Cambios', 'primary', 'submit', true, array('id' => 'ccn-guardar-cambios')); ?>
            </form>
            
            <script>
            jQuery(document).ready(function($) {
                // Inicializar color pickers
                $('.ccn-color-picker').wpColorPicker();
                
                // Media uploader para logo
                var mediaUploader;
                
                $('#ccn-subir-logo').on('click', function(e) {
                    e.preventDefault();
                    
                    if (mediaUploader) {
                        mediaUploader.open();
                        return;
                    }
                    
                    mediaUploader = wp.media({
                        title: 'Seleccionar Logo',
                        button: { text: 'Usar este logo' },
                        multiple: false
                    });
                    
                    mediaUploader.on('select', function() {
                        var attachment = mediaUploader.state().get('selection').first().toJSON();
                        $('#ccn_biblioteca_logo_url').val(attachment.url);
                        $('#ccn-logo-img').attr('src', attachment.url);
                    });
                    
                    mediaUploader.open();
                });
                
                // Restaurar logo original
                $('#ccn-restaurar-logo').on('click', function(e) {
                    e.preventDefault();
                    var logoDefault = '<?php echo esc_js($logo_default); ?>';
                    $('#ccn_biblioteca_logo_url').val('');
                    $('#ccn-logo-img').attr('src', logoDefault);
                });
            });
            </script>
        </div>
        <?php
    }
}

// Inicializar el admin solo en el backend
if (is_admin()) {
    new CCN_Biblioteca_Admin();
}
