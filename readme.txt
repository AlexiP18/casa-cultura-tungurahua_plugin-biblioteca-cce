=== CCN Tabla Biblioteca ===
Contributors: Casa de la Cultura Nucleo Tungurahua
Tags: biblioteca, libros, catalogo, casa de la cultura
Requires at least: 5.0
Tested up to: 6.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Muestra el catalogo de libros de la biblioteca conectandose a una base de datos externa.

== Descripcion ==

Este plugin permite mostrar una tabla interactiva con el catalogo de libros de la biblioteca de la Casa de la Cultura Ecuatoriana - Nucleo de Tungurahua. 

Caracteristicas:
* Conexion directa a base de datos externa
* Busqueda en tiempo real
* Filtros por autor y disponibilidad
* Ordenamiento por columnas
* Estadisticas de la biblioteca
* Diseno responsive

== Instalacion ==

1. Sube la carpeta `ccn-tabla-biblioteca` al directorio `/wp-content/plugins/`
2. Activa el plugin desde el menu 'Plugins' en WordPress
3. Usa el shortcode `[biblioteca]` en cualquier pagina o entrada

== Uso ==

Shortcode basico:
[biblioteca]

Con limite de resultados:
[biblioteca limite="100"]

Filtrar por autor:
[biblioteca autor="Casa de la Cultura"]

Sin barra de busqueda:
[biblioteca busqueda="false"]

== Configuracion de Base de Datos ==

Edita el archivo principal `ccn-tabla-biblioteca.php` y modifica estas constantes: 

define('CCN_LIB_DB_HOST', 'localhost');
define('CCN_LIB_DB_NAME', 'nombre_base_datos');
define('CCN_LIB_DB_USER', 'usuario');
define('CCN_LIB_DB_PASS', 'contrasena');
define('CCN_LIB_DB_TABLE', 'books');

== Changelog ==

= 1.0.0 =
* Version inicial del plugin