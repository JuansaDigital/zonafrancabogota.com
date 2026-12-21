<?php
/**
 * Bootstrap principal del plugin ZFB Modules.
 *
 * @package ZFB_Modules
 */

declare(strict_types=1);

namespace ZFB_Modules;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Plugin {

	private static ?self $instance = null;

	public static function instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		require_once ZFB_MODULES_PATH . 'includes/class-admin-panel.php';
		if ( is_admin() ) {
			new Admin_Panel();
		}

		if ( ! $this->is_compatible() ) {
			return;
		}

		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_typekit_font' ] );
		add_action( 'elementor/editor/before_enqueue_styles', [ $this, 'enqueue_typekit_font' ] );
		add_action( 'elementor/preview/enqueue_styles', [ $this, 'enqueue_typekit_font' ] );
		add_filter( 'elementor/fonts/groups', [ $this, 'register_font_group' ] );
		add_filter( 'elementor/fonts/additional_fonts', [ $this, 'register_additional_fonts' ] );

		add_action( 'elementor/elements/categories_registered', [ $this, 'register_category' ] );
		add_action( 'elementor/frontend/after_register_styles', [ $this, 'register_styles' ] );
		add_action( 'elementor/frontend/after_register_scripts', [ $this, 'register_scripts' ] );
		add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
	}

	public function enqueue_typekit_font(): void {
		$settings = Admin_Panel::get_settings();
		$url      = ! empty( $settings['typekit_url'] ) ? (string) $settings['typekit_url'] : 'https://use.typekit.net/fpv5jbq.css';

		wp_enqueue_style(
			'zfb-typekit-urbana',
			$url,
			[],
			null
		);
	}

	/**
	 * Agrega el grupo de fuentes ZFB al inicio del selector de Elementor.
	 *
	 * @param array<string, string> $font_groups
	 * @return array<string, string>
	 */
	public function register_font_group( array $font_groups ): array {
		return array_merge(
			[ 'zfb-fonts' => esc_html__( 'Zona Franca de Bogotá', 'zfb-modules' ) ],
			$font_groups
		);
	}

	/**
	 * Registra la fuente "urbana" (Adobe Fonts) en el selector de tipografía de Elementor.
	 *
	 * @param array<string, string> $additional_fonts
	 * @return array<string, string>
	 */
	public function register_additional_fonts( array $additional_fonts ): array {
		$additional_fonts['urbana'] = 'zfb-fonts';
		return $additional_fonts;
	}

	private function is_compatible(): bool {
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_missing_elementor' ] );
			return false;
		}

		if ( defined( 'ELEMENTOR_VERSION' ) && ! version_compare( ELEMENTOR_VERSION, ZFB_MODULES_MIN_ELEMENTOR_VERSION, '>=' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_elementor_version' ] );
			return false;
		}

		if ( version_compare( PHP_VERSION, ZFB_MODULES_MIN_PHP_VERSION, '<' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_php_version' ] );
			return false;
		}

		return true;
	}

	public function register_category( \Elementor\Elements_Manager $elements_manager ): void {
		$elements_manager->add_category(
			'zfb-modules',
			[
				'title' => esc_html__( 'Zona Franca de Bogotá', 'zfb-modules' ),
				'icon'  => 'fa fa-plug',
			]
		);
	}

	public function register_styles(): void {
		wp_register_style(
			'zfb-typekit-urbana',
			'https://use.typekit.net/fpv5jbq.css',
			[],
			null
		);

		wp_register_style(
			'zfb-tokens',
			ZFB_MODULES_URL . 'assets/css/zfb-tokens.css',
			[ 'zfb-typekit-urbana' ],
			ZFB_MODULES_VERSION
		);
	}

	public function register_scripts(): void {
		// Scripts condicionales por widget se registran aquí.
	}

	public function register_widgets( \Elementor\Widgets_Manager $widgets_manager ): void {
		// Los widgets se cargan y registran aquí a medida que se construyen.
		// Ejemplo:
		// require_once ZFB_MODULES_PATH . 'widgets/class-zfb-cta-widget.php';
		// $widgets_manager->register( new \ZFB_Modules\Widgets\CTA_Widget() );
	}

	public function admin_notice_missing_elementor(): void {
		printf(
			'<div class="notice notice-warning is-dismissible"><p>%s</p></div>',
			esc_html__( 'ZFB Modules requiere que Elementor esté instalado y activo.', 'zfb-modules' )
		);
	}

	public function admin_notice_minimum_elementor_version(): void {
		printf(
			'<div class="notice notice-warning is-dismissible"><p>%s</p></div>',
			sprintf(
				/* translators: %s: Minimum Elementor version */
				esc_html__( 'ZFB Modules requiere Elementor versión %s o superior.', 'zfb-modules' ),
				esc_html( ZFB_MODULES_MIN_ELEMENTOR_VERSION )
			)
		);
	}

	public function admin_notice_minimum_php_version(): void {
		printf(
			'<div class="notice notice-warning is-dismissible"><p>%s</p></div>',
			sprintf(
				/* translators: %s: Minimum PHP version */
				esc_html__( 'ZFB Modules requiere PHP versión %s o superior.', 'zfb-modules' ),
				esc_html( ZFB_MODULES_MIN_PHP_VERSION )
			)
		);
	}
}
