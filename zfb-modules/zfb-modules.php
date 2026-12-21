<?php
/**
 * Plugin Name: ZFB Modules for Elementor
 * Description: Módulos personalizados y sistema de tokens del UI Kit de Grupo Zona Franca de Bogotá para Elementor. Aislado y seguro ante actualizaciones.
 * Version: 1.0.0
 * Author: Grupo Zona Franca de Bogotá
 * Text Domain: zfb-modules
 * Requires at least: 6.4
 * Requires PHP: 8.1
 * Elementor tested up to: 3.30
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ZFB_MODULES_VERSION', '1.0.1' );
define( 'ZFB_MODULES_FILE', __FILE__ );
define( 'ZFB_MODULES_PATH', plugin_dir_path( __FILE__ ) );
define( 'ZFB_MODULES_URL', plugin_dir_url( __FILE__ ) );
define( 'ZFB_MODULES_MIN_ELEMENTOR_VERSION', '3.18.0' );
define( 'ZFB_MODULES_MIN_PHP_VERSION', '8.1' );

require_once ZFB_MODULES_PATH . 'includes/class-plugin.php';

add_action( 'plugins_loaded', static function (): void {
	\ZFB_Modules\Plugin::instance();
}, 20 );
