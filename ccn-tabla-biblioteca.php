<?php
/**
 * Plugin Name: CCN Tabla Biblioteca
 * Plugin URI: https://casacultura.gob.ec
 * Description: Muestra el catalogo de libros de la biblioteca de la Casa de la Cultura Ecuatoriana - Nucleo de Tungurahua, conectandose directamente a la base de datos externa.
 * Version: 1.0.0
 * Author: Casa de la Cultura Nucleo Tungurahua
 * Author URI: https://casacultura.gob.ec
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ccn-tabla-biblioteca
 */

// Evitar acceso directo
if (!defined('ABSPATH')) {
    exit;
}

// Definir constantes del plugin
define('CCN_BIBLIOTECA_VERSION', '1.0.0');
define('CCN_BIBLIOTECA_PATH', plugin_dir_path(__FILE__));
define('CCN_BIBLIOTECA_URL', plugin_dir_url(__FILE__));

// Configuracion de Base de Datos Externa
define('CCN_LIB_DB_HOST', 'localhost');
define('CCN_LIB_DB_NAME', 'cultura1_biblioteca_ccn');
define('CCN_LIB_DB_USER', 'cultura1_biblioteca_user');
define('CCN_LIB_DB_PASS', 'cce_biblioteca_2025');
define('CCN_LIB_DB_TABLE', 'books');

// Cargar archivos del plugin
require_once CCN_BIBLIOTECA_PATH . 'includes/shortcode.php';
require_once CCN_BIBLIOTECA_PATH . 'includes/styles.php';
require_once CCN_BIBLIOTECA_PATH . 'includes/scripts.php';
require_once CCN_BIBLIOTECA_PATH . 'includes/admin.php';

// Activacion del plugin
function ccn_biblioteca_activar() {
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'ccn_biblioteca_activar');

// Desactivacion del plugin
function ccn_biblioteca_desactivar() {
    flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'ccn_biblioteca_desactivar');