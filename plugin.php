<?php
/**
 * Plugin Name: Light/Dark Mode
 * Plugin URI:
 * Description: Plugin con la función de dar a la página un Light Mode o un Dark Mode
 * Version: 1.0
 * Author: Claudia dos Santos
 * Author URI:
 * License: GPL2
 */

/*  Copyright 2026 CLAUDIA_SANTOS  (email : aclaudia.santosd@gmail.com)

    This program is free software; you can redistribute it and/or modify
    it under the terms of the GNU General Public License, version 2, as 
    published by the Free Software Foundation.

    This program is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with this program; if not, write to the Free Software
    Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA  02110-1301  USA
*/


/*Esto evita el acceso directo*/
if (!defined('ABSPATH')) exit;


/*Dark-Mode*/
function dark_mode() {
    wp_enqueue_style('plugin-css', plugins_url('style.css', __FILE__));
    wp_enqueue_script('plugin-js', plugins_url('darkMode.js', __FILE__), array(), time(), true);//usamos time() para obligar al navegador a descargar el archivo JS real y no el de la memoria
}
add_action('wp_enqueue_scripts', 'dark_mode');


/*Registro CPT*/ 
function productos_cpt() {
    $args = array(
        'label'               => 'Productos',
        'public'              => true,
        'show_in_rest'        => true, //para que aparezca en la API ¡¡importante, sino no me aparece en el Wordpress!!
        'menu_icon'           => 'dashicons-portfolio',
        'supports'            => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'rest_base'           => 'productos'
    );
    register_post_type('producto', $args);
}
add_action('init', 'productos_cpt'); //para que ejecute la funcion al iniciar wp


// Los campos de ACF, para que aparezcan en el JSON
add_action('rest_api_init', function() {
    register_rest_field('producto', 'acf_fields', array(
        'get_callback' => function($post_array) {
            return get_fields($post_array['id']);
        }
    ));
});

//Shortcode
function shortcode_codenode() {
    ob_start(); //almacenamiento en búfer
?>

    <div id="lista-productos">
        <p>Cargando todos los productos...</p>
    </div>

<?php
    return ob_get_clean();
}
add_shortcode('mis_productos', 'shortcode_codenode');
?>