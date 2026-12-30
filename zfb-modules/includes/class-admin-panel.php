<?php
/**
 * Panel de administración de ZFB Modules en WordPress.
 *
 * @package ZFB_Modules
 */

declare(strict_types=1);

namespace ZFB_Modules;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Admin_Panel {

	public const OPTION_NAME = 'zfb_modules_settings';
	public const MENU_SLUG   = 'zfb-modules';

	public function __construct() {
		add_action( 'admin_menu', [ $this, 'register_menu' ], 5 );
		add_action( 'admin_init', [ $this, 'register_settings' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_assets' ] );
	}

	/**
	 * Catálogo de módulos implementados. Se registra cada módulo al construirlo.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public static function get_modules_catalog(): array {
		return [
			'navigation' => [
				'title'       => __( 'ZFB Navegación', 'zfb-modules' ),
				'category'    => __( 'Estructura', 'zfb-modules' ),
				'description' => __( 'Barra superior, navbar con logo, mega menú de 4 columnas para Unidades de negocio y cajón móvil multinivel.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'hero' => [
				'title'       => __( 'ZFB Hero', 'zfb-modules' ),
				'category'    => __( 'Portada', 'zfb-modules' ),
				'description' => __( 'Hero principal con foto optimizada, altura en vh/dvh, cápsulas animadas de entrada y botón Glassmorphism en móvil.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'footer' => [
				'title'       => __( 'ZFB Footer', 'zfb-modules' ),
				'category'    => __( 'Estructura', 'zfb-modules' ),
				'description' => __( 'Pie de página corporativo con logo blanco, redes sociales, contacto, 3 columnas en desktop y acordeón en móvil.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'cta' => [
				'title'       => __( 'ZFB CTA', 'zfb-modules' ),
				'category'    => __( 'Conversión', 'zfb-modules' ),
				'description' => __( 'Banner de llamado a la acción tematizable por unidad de negocio, con cápsulas animadas al hacer scroll y botón text-roll.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'ecosystem' => [
				'title'       => __( 'ZFB Ecosistema', 'zfb-modules' ),
				'category'    => __( 'Unidades de negocio', 'zfb-modules' ),
				'description' => __( 'Acordeón interactivo de 5 unidades de negocio con temporizador configurable, barra de progreso, estadísticas y degradados por unidad.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'stats' => [
				'title'       => __( 'ZFB Estadísticas', 'zfb-modules' ),
				'category'    => __( 'Datos e impacto', 'zfb-modules' ),
				'description' => __( 'Grid Bento de cifras clave en 2 estilos (General y Negocios), con cápsulas animadas al hacer scroll y panel Glassmorphism.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'foundation' => [
				'title'       => __( 'ZFB Fundación', 'zfb-modules' ),
				'category'    => __( 'Sostenibilidad', 'zfb-modules' ),
				'description' => __( 'Tarjeta editorial flotante sobre fotografía en cover con eyebrow, editor de párrafos y botón CTA text-roll.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'timeline' => [
				'title'       => __( 'ZFB Timeline', 'zfb-modules' ),
				'category'    => __( 'Historia', 'zfb-modules' ),
				'description' => __( 'Línea de tiempo interactiva con stepper progresivo vertical en PC, barra horizontal en móvil y etapas editables.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'international' => [
				'title'       => __( 'ZFB Internacionalización', 'zfb-modules' ),
				'category'    => __( 'Presencia global', 'zfb-modules' ),
				'description' => __( 'Mapa vectorial interactivo de América con 6 países editables, zoom suave y panel Glassmorphism.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'certifications' => [
				'title'       => __( 'ZFB Certificaciones', 'zfb-modules' ),
				'category'    => __( 'Confianza', 'zfb-modules' ),
				'description' => __( 'Carrusel infinito (marquee) de logos de certificaciones de derecha a izquierda con velocidad editable y pausa al hover.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'governance' => [
				'title'       => __( 'ZFB Gobierno', 'zfb-modules' ),
				'category'    => __( 'Gobierno Corporativo', 'zfb-modules' ),
				'description' => __( 'Sección de Gobierno Corporativo con tarjetas de documentos por URL externa y selector de Informes de gestión por año.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'hero_compact' => [
				'title'       => __( 'ZFB Hero Reducido v1', 'zfb-modules' ),
				'category'    => __( 'Portada', 'zfb-modules' ),
				'description' => __( 'Hero compacto en 4 estilos (Consultoría, Usuario Operador, PICIZ, Gestor Inmobiliario) con imagen, video o YouTube, altura crecible y colores responsivos.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'accompaniment' => [
				'title'       => __( 'ZFB Acompañamiento', 'zfb-modules' ),
				'category'    => __( 'Consultoría', 'zfb-modules' ),
				'description' => __( 'Bloque editorial de 2 columnas (título, descripción y fotografía redondeada) con inversión izquierda/derecha, eyebrow y botón CTA opcionales.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'practice_areas' => [
				'title'       => __( 'ZFB Áreas de práctica', 'zfb-modules' ),
				'category'    => __( 'Consultoría', 'zfb-modules' ),
				'description' => __( 'Grid de 3 columnas con celda introductoria y tarjetas editables de áreas de práctica con espacio de foto y enlace opcional.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'contact_form' => [
				'title'       => __( 'ZFB Sección Formulario', 'zfb-modules' ),
				'category'    => __( 'Conversión', 'zfb-modules' ),
				'description' => __( 'Tarjeta flotante de contacto sobre fotografía con selector de país de teléfono (+57), selector editable, envío AJAX, respaldo en WordPress y Webhook.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'steps' => [
				'title'       => __( 'ZFB Pasos', 'zfb-modules' ),
				'category'    => __( 'Proceso', 'zfb-modules' ),
				'description' => __( 'Sección interactiva de pasos con scroll sticky + clic en PC, stepper horizontal en móvil y animación vertical slide-up de fotografías.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'piciz' => [
				'title'       => __( 'ZFB PICIZ', 'zfb-modules' ),
				'category'    => __( 'Tecnología', 'zfb-modules' ),
				'description' => __( 'Módulo destacado de plataforma tecnológica con tarjeta unificada oscura en móvil, 2 paneles lado a lado en PC, cifras animadas y botón Glassmorphism.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'cards' => [
				'title'       => __( 'ZFB Cards', 'zfb-modules' ),
				'category'    => __( 'Operación', 'zfb-modules' ),
				'description' => __( 'Grid de tarjetas fotográficas verticales con revelado Glassmorphism/blur al hover (700ms) en PC y banda descriptiva siempre visible en móvil.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'technology' => [
				'title'       => __( 'ZFB Tecnología', 'zfb-modules' ),
				'category'    => __( 'Tecnología', 'zfb-modules' ),
				'description' => __( 'Encabezado con 2 tarjetas estadísticas con contador animado (99,9%, 24/7), 4 tarjetas fotográficas con Glassmorphism (700ms) y pie de sección.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'frank' => [
				'title'       => __( 'ZFB Frank', 'zfb-modules' ),
				'category'    => __( 'Tecnología', 'zfb-modules' ),
				'description' => __( 'Módulo destacado de FRANK (asistente IA) con tarjeta oscura unificada en móvil y 2 paneles lado a lado en PC con botón CTA opcional.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'offer' => [
				'title'       => __( 'ZFB Oferta', 'zfb-modules' ),
				'category'    => __( 'Inmobiliario', 'zfb-modules' ),
				'description' => __( 'Grilla de 3 columnas con intro en la primera celda y 5 tarjetas fotográficas editables de soluciones inmobiliarias con enlace Conozca más aquí.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'portfolio' => [
				'title'       => __( 'ZFB Portafolio', 'zfb-modules' ),
				'category'    => __( 'Inmobiliario', 'zfb-modules' ),
				'description' => __( 'Catálogo dinámico conectado al CPT Bodegas con mapa interactivo de Colombia (Leaflet), filtros por Ciudad y Tipo de operación, y tarjetas de inmuebles.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'warehouse_offer' => [
				'title'       => __( 'ZFB Oferta Bodegas', 'zfb-modules' ),
				'category'    => __( 'Inmobiliario', 'zfb-modules' ),
				'description' => __( 'Bloque de 3 columnas con intro + botón CTA verde a la izquierda y opciones Arriendo / Venta con fotografías y lista de beneficios con puntos verdes.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'allies' => [
				'title'       => __( 'ZFB Aliados', 'zfb-modules' ),
				'category'    => __( 'Consultoría', 'zfb-modules' ),
				'description' => __( 'Carrusel dinámico conectado al CPT Aliados con tarjetas fotográficas, caja blanca flotante y despliegue de descripción en 700ms.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'office_offer' => [
				'title'       => __( 'ZFB Oferta Oficinas', 'zfb-modules' ),
				'category'    => __( 'Inmobiliario', 'zfb-modules' ),
				'description' => __( 'Encabezado con botón CTA verde y grilla 3×3 de 9 tarjetas fotográficas con frosted glass para beneficios y servicios de oficinas.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'products' => [
				'title'       => __( 'ZFB Productos', 'zfb-modules' ),
				'category'    => __( 'Inmobiliario', 'zfb-modules' ),
				'description' => __( 'Tarjeta blanca interactiva de Productos destacados con fotografía a la izquierda, acordeón sincronizado a la derecha (700ms), flechas y barra segmentada 01/03.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'success_cases' => [
				'title'       => __( 'ZFB Casos de Éxito', 'zfb-modules' ),
				'category'    => __( 'Inmobiliario', 'zfb-modules' ),
				'description' => __( 'Módulo dinámico conectado al CPT Casos de éxito, filtrable por categoría (Bodegas / Oficinas), con tarjeta destacada verde profundo (#002E23), indicadores blancos y lista inferior interactiva.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'hyperscale' => [
				'title'       => __( 'ZFB Hyperscale', 'zfb-modules' ),
				'category'    => __( 'Inmobiliario', 'zfb-modules' ),
				'description' => __( 'Módulo Hyperscale Hub Bogotá con fotografía lateral sangrada, panel verde profundo (#002E23), tarjetas blancas de indicadores y botón Glass CTA.', 'zfb-modules' ),
				'status'      => 'ready',
			],
			'maintenance_offer' => [
				'title'       => __( 'ZFB Oferta Mantenimiento', 'zfb-modules' ),
				'category'    => __( 'Inmobiliario', 'zfb-modules' ),
				'description' => __( 'Contenedor verde profundo (#002E23) con píldoras decorativas animadas (#016C58) y grilla de 3 servicios fotográficos de mantenimiento.', 'zfb-modules' ),
				'status'      => 'ready',
			],
		];
	}

	/**
	 * Devuelve la configuración guardada con valores por defecto.
	 *
	 * @return array<string, mixed>
	 */
	public static function get_settings(): array {
		$defaults = [
			'typekit_url'    => 'https://use.typekit.net/fpv5jbq.css',
			'active_modules' => array_keys( self::get_modules_catalog() ),
		];

		$saved = get_option( self::OPTION_NAME, [] );
		if ( ! is_array( $saved ) ) {
			$saved = [];
		}

		return wp_parse_args( $saved, $defaults );
	}

	public static function is_module_enabled( string $slug ): bool {
		$settings = self::get_settings();
		return in_array( $slug, (array) $settings['active_modules'], true );
	}

	public function register_menu(): void {
		add_menu_page(
			__( 'ZFB Modules', 'zfb-modules' ),
			__( 'ZFB Modules', 'zfb-modules' ),
			'manage_options',
			self::MENU_SLUG,
			[ $this, 'render_page' ],
			'dashicons-layout',
			58
		);

		add_submenu_page(
			self::MENU_SLUG,
			__( 'ZFB Modules', 'zfb-modules' ),
			__( 'Módulos y Widgets', 'zfb-modules' ),
			'manage_options',
			self::MENU_SLUG,
			[ $this, 'render_page' ]
		);
	}

	public function register_settings(): void {
		register_setting(
			'zfb_modules_settings_group',
			self::OPTION_NAME,
			[
				'type'              => 'array',
				'sanitize_callback' => [ $this, 'sanitize_settings' ],
				'default'           => self::get_settings(),
			]
		);
	}

	/**
	 * @param mixed $input
	 * @return array<string, mixed>
	 */
	public function sanitize_settings( $input ): array {
		$input   = is_array( $input ) ? $input : [];
		$catalog = array_keys( self::get_modules_catalog() );

		$typekit_url = isset( $input['typekit_url'] ) ? esc_url_raw( trim( (string) $input['typekit_url'] ) ) : '';
		if ( '' === $typekit_url ) {
			$typekit_url = 'https://use.typekit.net/fpv5jbq.css';
		}

		$raw_modules    = isset( $input['active_modules'] ) && is_array( $input['active_modules'] ) ? $input['active_modules'] : [];
		$active_modules = array_values( array_intersect( $catalog, array_map( 'sanitize_key', $raw_modules ) ) );

		return [
			'typekit_url'    => $typekit_url,
			'active_modules' => $active_modules,
		];
	}

	public function enqueue_assets( string $hook_suffix ): void {
		if ( 'toplevel_page_' . self::MENU_SLUG !== $hook_suffix ) {
			return;
		}

		$settings    = self::get_settings();
		$typekit_url = ! empty( $settings['typekit_url'] ) ? (string) $settings['typekit_url'] : 'https://use.typekit.net/fpv5jbq.css';

		$css_path = ZFB_MODULES_PATH . 'assets/css/zfb-admin.css';
		$css_ver  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : ZFB_MODULES_VERSION;

		wp_enqueue_style(
			'zfb-font-montserrat-admin',
			'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap',
			[],
			null
		);
		wp_enqueue_style(
			'zfb-admin-panel',
			ZFB_MODULES_URL . 'assets/css/zfb-admin.css',
			[ 'zfb-font-montserrat-admin' ],
			$css_ver
		);
	}

	public function render_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$settings          = self::get_settings();
		$catalog           = self::get_modules_catalog();
		$active_modules    = (array) $settings['active_modules'];
		$elementor_version = defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : __( 'No detectado', 'zfb-modules' );
		$logo_zfb_url      = ZFB_MODULES_URL . 'assets/img/logo-zfb.svg';
		?>
		<div class="wrap zfb-admin-wrap">
			<header class="zfb-admin-header">
				<div class="zfb-admin-brand">
					<div class="zfb-admin-logo-box">
						<img src="<?php echo esc_url( $logo_zfb_url ); ?>" alt="<?php esc_attr_e( 'Grupo Zona Franca de Bogotá', 'zfb-modules' ); ?>" width="90" height="50" />
					</div>
					<div class="zfb-admin-heading">
						<div class="zfb-admin-title-row">
							<h1><?php esc_html_e( 'ZFB Modules', 'zfb-modules' ); ?></h1>
							<span class="zfb-admin-version">v<?php echo esc_html( ZFB_MODULES_VERSION ); ?></span>
						</div>
						<p><?php esc_html_e( 'Sistema modular para Elementor con tokens del UI Kit y aislamiento seguro ante actualizaciones.', 'zfb-modules' ); ?></p>
					</div>
				</div>

				<div class="zfb-admin-partner">
					<span class="zfb-admin-partner-label"><?php esc_html_e( 'Proyecto liderado por', 'zfb-modules' ); ?></span>
					<a href="https://www.studiocontra.co/" target="_blank" rel="noopener noreferrer" class="zfb-admin-contra-link" title="Contra Studio">
						<svg xmlns="http://www.w3.org/2000/svg" width="108" height="20" viewBox="0 0 130 24" fill="none" class="zfb-admin-contra-svg" aria-label="Contra Studio">
							<path d="M48.1069 20.7587C43.8464 20.7587 41.1872 17.5498 41.1872 11.9992C41.1872 6.44867 43.8464 3.23976 48.1069 3.23976C50.7661 3.23976 53.4239 4.29815 53.8407 7.41007H57.9089C57.5567 2.46952 53.713 -0.00146484 48.1069 -0.00146484C40.8995 -0.00146484 37.1836 5.0684 37.1836 11.9978C37.1836 18.9273 40.515 23.9971 48.1069 23.9971C53.6485 23.9971 57.5889 21.1101 58.0366 16.2651H53.9684C53.5516 19.4417 50.7647 20.7573 48.1069 20.7573V20.7587Z" fill="currentColor"/>
							<path d="M67.6079 5.90332C62.2585 5.90332 58.9902 9.24013 58.9902 14.8554C58.9902 20.4706 62.2571 23.8397 67.6079 23.8397C72.9587 23.8397 76.161 20.4706 76.161 14.8554C76.161 9.24013 72.925 5.90332 67.6079 5.90332ZM67.6079 21.0483C64.501 21.0483 62.8353 18.6743 62.8353 14.8554C62.8353 11.0364 64.501 8.69477 67.6079 8.69477C70.7148 8.69477 72.3173 11.0364 72.3173 14.8554C72.3173 18.6743 70.7162 21.0483 67.6079 21.0483Z" fill="currentColor"/>
							<path d="M86.9087 5.90326C84.2172 5.90326 82.2638 7.31445 81.527 8.79029H81.4316L81.3362 6.28698H77.5234L77.588 9.01377V23.4517H81.4316V13.7941C81.4316 10.8101 83.0651 8.82121 85.7566 8.82121C87.999 8.82121 89.3125 10.2324 89.3125 12.8004V23.4531H93.1562V12.255C93.1562 8.2126 90.6892 5.90186 86.9101 5.90186L86.9087 5.90326Z" fill="currentColor"/>
							<path d="M100.092 2.11816H96.2811V6.28988H93.4941V9.11365H96.2811V19.5092C96.2811 22.5888 97.6591 23.456 100.509 23.456H103.328V20.6969H101.406C100.445 20.6969 100.092 20.2162 100.092 19.1887V9.11365H103.488V6.28988H100.092V2.11816Z" fill="currentColor"/>
							<path d="M114.617 5.96826H113.688C110.997 5.96826 109.396 7.60434 108.979 9.04785H108.883L108.82 6.28873H104.977L105.041 8.91995V23.4549H108.885V14.5352C108.885 11.1984 110.358 9.30507 113.05 9.30507H114.62V5.96826H114.617Z" fill="currentColor"/>
							<path d="M129.808 19.4122V11.5185C129.808 10.4925 129.615 9.49735 129.263 8.75943C128.334 6.8338 126.219 5.90332 122.568 5.90332C117.763 5.90332 115.072 7.85987 114.976 11.326V11.5256H118.755C118.755 11.3597 118.764 11.1953 118.789 11.0308C119.039 9.38631 120.387 8.46988 122.536 8.46988C124.938 8.46988 126.06 9.59292 126.06 11.5495V12.383L120.741 13.2488C117.282 13.8265 114.335 14.6923 114.335 18.4789C114.335 21.6231 117.026 23.8369 120.646 23.8369C123.497 23.8369 125.226 22.8108 126.124 21.8157H126.219C126.219 22.3611 126.219 22.8418 126.252 23.4518H130C129.84 21.6555 129.808 21.238 129.808 19.4094V19.4122ZM126.156 17.2294C126.156 19.6033 124.202 21.2085 121.639 21.2085C119.684 21.2085 118.243 20.2134 118.243 18.4171C118.243 16.6207 119.717 16.0107 121.542 15.6903L126.155 14.8244V17.2308L126.156 17.2294Z" fill="currentColor"/>
							<path d="M23.9152 13.336L23.0326 10.8707L15.9726 13.4063L18.9644 0.54541H16.2799L12.5752 16.469L24.8667 23.8398V20.7883L16.7388 15.9138L23.9152 13.336Z" fill="currentColor"/>
							<path d="M5.90227 0.54541L8.89409 13.4063L1.83411 10.8707L0.951435 13.336L8.12789 15.9138L0 20.7883V23.8398L12.2915 16.469L8.58677 0.54541H5.90227Z" fill="currentColor"/>
						</svg>
					</a>
				</div>
			</header>

			<?php settings_errors( self::OPTION_NAME ); ?>

			<div class="zfb-admin-stats">
				<div class="zfb-admin-stat-card">
					<span class="zfb-admin-stat-label"><?php esc_html_e( 'Elementor', 'zfb-modules' ); ?></span>
					<strong><?php echo esc_html( $elementor_version ); ?></strong>
				</div>
				<div class="zfb-admin-stat-card">
					<span class="zfb-admin-stat-label"><?php esc_html_e( 'Tipografía UI Kit', 'zfb-modules' ); ?></span>
					<strong>Montserrat (300, 400, 500, 600, 700)</strong>
				</div>
				<div class="zfb-admin-stat-card">
					<span class="zfb-admin-stat-label"><?php esc_html_e( 'Puntos de ruptura', 'zfb-modules' ); ?></span>
					<strong>4 (767, 1024, 1440, 1920)</strong>
				</div>
				<div class="zfb-admin-stat-card">
					<span class="zfb-admin-stat-label"><?php esc_html_e( 'Entorno', 'zfb-modules' ); ?></span>
					<strong>PHP <?php echo esc_html( PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION ); ?> / WP <?php echo esc_html( get_bloginfo( 'version' ) ); ?></strong>
				</div>
			</div>

			<form method="post" action="options.php" class="zfb-admin-form">
				<?php settings_fields( 'zfb_modules_settings_group' ); ?>

				<section class="zfb-admin-section">
					<div class="zfb-admin-section-head">
						<h2><?php esc_html_e( 'Módulos de Elementor', 'zfb-modules' ); ?></h2>
						<p><?php esc_html_e( 'Activa o desactiva cada módulo. Los módulos desactivados no cargan estilos ni scripts en el sitio.', 'zfb-modules' ); ?></p>
					</div>

					<?php if ( empty( $catalog ) ) : ?>
						<div class="zfb-admin-empty">
							<p><?php esc_html_e( 'Aún no hay módulos construidos. Cada widget aparecerá aquí automáticamente al ser desarrollado.', 'zfb-modules' ); ?></p>
						</div>
					<?php else : ?>
						<div class="zfb-admin-grid">
							<?php foreach ( $catalog as $slug => $module ) : ?>
								<?php
								$checked  = in_array( $slug, $active_modules, true );
								$is_ready = 'ready' === $module['status'];
								?>
								<label class="zfb-admin-module-card <?php echo $checked ? 'is-active' : ''; ?>">
									<div>
										<div class="zfb-admin-module-top">
											<span class="zfb-admin-pill"><?php echo esc_html( $module['category'] ); ?></span>
											<span class="zfb-admin-status <?php echo $is_ready ? 'is-ready' : 'is-planned'; ?>">
												<?php echo $is_ready ? esc_html__( 'Disponible', 'zfb-modules' ) : esc_html__( 'Próximamente', 'zfb-modules' ); ?>
											</span>
										</div>
										<h3><?php echo esc_html( $module['title'] ); ?></h3>
										<p><?php echo esc_html( $module['description'] ); ?></p>
									</div>

									<div class="zfb-admin-module-footer">
										<span class="zfb-admin-toggle-label"><?php echo $checked ? esc_html__( 'Activo', 'zfb-modules' ) : esc_html__( 'Inactivo', 'zfb-modules' ); ?></span>
										<span class="zfb-switch">
											<input
												type="checkbox"
												name="<?php echo esc_attr( self::OPTION_NAME ); ?>[active_modules][]"
												value="<?php echo esc_attr( $slug ); ?>"
												<?php checked( $checked ); ?>
											/>
											<span class="zfb-switch-track" aria-hidden="true"></span>
										</span>
									</div>
								</label>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</section>

				<div class="zfb-admin-actions">
					<?php submit_button( __( 'Guardar configuración', 'zfb-modules' ), 'primary zfb-admin-submit', 'submit', false ); ?>
				</div>
			</form>

			<footer class="zfb-admin-footer">
				<div class="zfb-admin-footer-copy">
					<?php esc_html_e( 'Grupo Zona Franca de Bogotá', 'zfb-modules' ); ?> &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
				</div>
				<div class="zfb-admin-footer-dev">
					<span><?php esc_html_e( 'Desarrollado por', 'zfb-modules' ); ?></span>
					<a href="https://juansadigital.com/ia-lab/" target="_blank" rel="noopener noreferrer" class="zfb-jd-link" title="Desarrollado por Juansa Digital by Dijumedia">
						<svg class="zfb-jd-svg" width="16" height="16" viewBox="0 0 293 281" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
							<path fill-rule="evenodd" d="M 9 10 L 102 10 L 102 28 L 45 28 L 45 29 L 41 29 L 42 32 L 44 33 L 46 39 L 48 40 L 49 44 L 51 45 L 51 47 L 53 48 L 54 51 L 58 51 L 58 52 L 102 52 L 102 70 L 44 70 L 44 69 L 42 68 L 42 66 L 41 66 L 39 60 L 36 58 L 36 56 L 35 56 L 33 50 L 32 50 L 31 47 L 29 46 L 27 40 L 25 39 L 25 37 L 23 36 L 22 32 L 21 32 L 20 29 L 18 28 L 18 26 L 17 26 L 15 20 L 13 19 L 12 15 L 10 14 Z M 117 10 L 134 10 L 134 47 L 135 47 L 135 51 L 142 51 L 142 52 L 212 52 L 212 53 L 216 53 L 216 54 L 221 55 L 222 57 L 226 58 L 228 61 L 230 61 L 230 62 L 234 65 L 234 67 L 237 69 L 237 71 L 238 71 L 238 73 L 239 73 L 239 75 L 240 75 L 240 77 L 241 77 L 241 81 L 242 81 L 242 85 L 243 85 L 243 94 L 244 94 L 244 135 L 243 135 L 243 143 L 242 143 L 242 149 L 241 149 L 239 158 L 238 158 L 236 164 L 234 165 L 234 167 L 232 168 L 232 170 L 229 172 L 229 174 L 228 174 L 218 185 L 216 185 L 214 188 L 211 188 L 210 190 L 208 190 L 208 191 L 205 192 L 204 194 L 198 196 L 197 198 L 195 198 L 195 199 L 191 200 L 190 202 L 184 204 L 183 206 L 177 208 L 176 210 L 172 211 L 171 213 L 167 214 L 166 216 L 160 218 L 159 220 L 155 221 L 154 223 L 152 223 L 152 224 L 150 224 L 150 225 L 148 224 L 148 212 L 146 211 L 145 213 L 141 214 L 141 215 L 138 216 L 137 218 L 135 218 L 135 219 L 133 219 L 133 220 L 131 220 L 131 221 L 129 221 L 129 222 L 127 222 L 127 223 L 125 223 L 125 224 L 116 226 L 116 227 L 114 227 L 114 228 L 111 229 L 113 232 L 115 232 L 115 233 L 118 234 L 119 236 L 125 238 L 126 240 L 128 240 L 128 241 L 134 243 L 135 245 L 137 245 L 137 246 L 143 248 L 144 250 L 146 250 L 146 251 L 148 251 L 148 252 L 154 250 L 155 248 L 161 246 L 162 244 L 168 242 L 169 240 L 173 239 L 174 237 L 180 235 L 181 233 L 185 232 L 186 230 L 190 229 L 191 227 L 195 226 L 196 224 L 200 223 L 201 221 L 205 220 L 206 218 L 210 217 L 211 215 L 215 214 L 216 212 L 222 210 L 222 209 L 225 208 L 227 205 L 229 205 L 230 203 L 232 203 L 237 197 L 239 197 L 239 196 L 244 192 L 244 190 L 249 186 L 249 184 L 250 184 L 250 183 L 252 182 L 252 180 L 254 179 L 256 173 L 258 172 L 258 169 L 259 169 L 259 167 L 260 167 L 260 165 L 261 165 L 261 162 L 262 162 L 262 159 L 263 159 L 263 156 L 264 156 L 264 153 L 265 153 L 265 147 L 266 147 L 266 86 L 265 86 L 265 76 L 264 76 L 263 70 L 262 70 L 262 68 L 261 68 L 261 66 L 260 66 L 260 64 L 259 64 L 257 58 L 256 58 L 255 55 L 252 53 L 252 51 L 251 51 L 242 41 L 240 41 L 239 39 L 237 39 L 237 38 L 234 37 L 233 35 L 231 35 L 231 34 L 229 34 L 229 33 L 226 33 L 226 32 L 224 32 L 224 31 L 216 30 L 216 29 L 207 29 L 207 28 L 176 28 L 176 38 L 158 38 L 158 10 L 221 11 L 221 12 L 225 12 L 225 13 L 227 13 L 227 14 L 231 14 L 231 15 L 234 15 L 234 16 L 236 16 L 236 17 L 242 19 L 243 21 L 245 21 L 246 23 L 248 23 L 249 25 L 251 25 L 252 27 L 254 27 L 258 32 L 260 32 L 260 33 L 264 36 L 264 38 L 268 41 L 268 43 L 270 44 L 271 48 L 273 49 L 273 51 L 274 51 L 274 53 L 275 53 L 275 55 L 276 55 L 276 57 L 277 57 L 277 59 L 278 59 L 278 62 L 279 62 L 279 64 L 280 64 L 280 67 L 281 67 L 281 70 L 282 70 L 282 74 L 283 74 L 283 80 L 284 80 L 284 148 L 283 148 L 283 155 L 282 155 L 282 160 L 281 160 L 281 164 L 280 164 L 279 170 L 278 170 L 278 172 L 277 172 L 277 175 L 276 175 L 276 177 L 275 177 L 275 179 L 274 179 L 274 181 L 273 181 L 271 187 L 269 188 L 268 192 L 266 193 L 266 195 L 265 195 L 265 196 L 262 198 L 262 200 L 261 200 L 247 215 L 245 215 L 243 218 L 241 218 L 240 220 L 238 220 L 237 222 L 233 223 L 233 224 L 230 225 L 229 227 L 225 228 L 224 230 L 222 230 L 222 231 L 220 231 L 219 233 L 213 235 L 212 237 L 208 238 L 208 239 L 205 240 L 204 242 L 202 242 L 202 243 L 196 245 L 195 247 L 193 247 L 193 248 L 191 248 L 190 250 L 188 250 L 188 251 L 182 253 L 181 255 L 177 256 L 176 258 L 170 260 L 169 262 L 163 264 L 162 266 L 158 267 L 157 269 L 155 269 L 155 270 L 153 270 L 153 271 L 151 271 L 151 272 L 146 272 L 146 271 L 142 270 L 141 268 L 139 268 L 139 267 L 135 266 L 134 264 L 132 264 L 132 263 L 126 261 L 125 259 L 121 258 L 120 256 L 118 256 L 118 255 L 114 254 L 113 252 L 107 250 L 106 248 L 100 246 L 99 244 L 97 244 L 97 243 L 95 243 L 94 241 L 88 239 L 87 237 L 85 237 L 84 235 L 78 233 L 77 231 L 75 231 L 75 230 L 69 228 L 68 226 L 66 226 L 66 225 L 60 223 L 59 221 L 55 220 L 54 218 L 52 218 L 52 217 L 50 217 L 48 214 L 46 214 L 44 211 L 42 211 L 42 210 L 32 201 L 32 199 L 28 196 L 28 194 L 26 193 L 25 189 L 23 188 L 23 186 L 22 186 L 22 184 L 21 184 L 21 181 L 20 181 L 20 179 L 19 179 L 19 176 L 18 176 L 18 173 L 17 173 L 17 170 L 16 170 L 16 166 L 15 166 L 15 161 L 14 161 L 14 149 L 13 149 L 13 75 L 12 75 L 12 52 L 17 52 L 17 53 L 20 55 L 20 57 L 21 57 L 22 60 L 24 61 L 25 65 L 27 66 L 27 68 L 28 68 L 28 70 L 29 70 L 29 74 L 30 74 L 31 156 L 32 156 L 32 162 L 33 162 L 33 164 L 34 164 L 34 169 L 35 169 L 35 171 L 36 171 L 36 173 L 37 173 L 39 179 L 41 180 L 41 182 L 42 182 L 43 185 L 45 186 L 45 188 L 46 188 L 54 197 L 56 197 L 58 200 L 60 200 L 60 201 L 63 202 L 64 204 L 66 204 L 66 205 L 68 205 L 68 206 L 70 206 L 70 207 L 76 208 L 76 209 L 78 209 L 78 210 L 82 210 L 82 211 L 107 211 L 107 210 L 115 209 L 115 208 L 117 208 L 117 207 L 119 207 L 119 206 L 121 206 L 121 205 L 127 203 L 127 202 L 130 201 L 132 198 L 134 198 L 134 197 L 144 188 L 144 186 L 146 185 L 148 179 L 150 178 L 150 176 L 151 176 L 151 174 L 152 174 L 152 171 L 153 171 L 154 166 L 155 166 L 155 164 L 156 164 L 156 158 L 157 158 L 158 84 L 159 84 L 159 83 L 175 83 L 175 84 L 176 84 L 176 137 L 175 137 L 175 159 L 174 159 L 173 171 L 172 171 L 172 174 L 171 174 L 171 176 L 170 176 L 169 182 L 168 182 L 168 184 L 167 184 L 167 186 L 166 186 L 166 188 L 165 188 L 165 190 L 164 190 L 164 192 L 163 192 L 163 195 L 166 195 L 168 192 L 170 192 L 170 191 L 176 189 L 177 187 L 179 187 L 179 186 L 181 186 L 182 184 L 188 182 L 188 181 L 191 180 L 192 178 L 194 178 L 194 177 L 200 175 L 201 173 L 203 173 L 206 169 L 208 169 L 208 168 L 217 160 L 217 158 L 218 158 L 218 156 L 220 155 L 221 150 L 222 150 L 222 148 L 223 148 L 223 145 L 224 145 L 224 142 L 225 142 L 225 133 L 226 133 L 226 93 L 225 93 L 224 83 L 223 83 L 223 81 L 220 79 L 220 77 L 217 76 L 215 73 L 213 73 L 213 72 L 211 72 L 211 71 L 205 71 L 205 70 L 152 70 L 152 71 L 135 71 L 135 82 L 134 82 L 134 147 L 133 147 L 133 161 L 132 161 L 132 163 L 131 163 L 129 169 L 128 169 L 127 172 L 125 173 L 125 175 L 124 175 L 123 177 L 121 177 L 121 178 L 120 178 L 118 181 L 116 181 L 115 183 L 113 183 L 113 184 L 111 184 L 111 185 L 109 185 L 109 186 L 107 186 L 107 187 L 105 187 L 105 188 L 85 188 L 85 187 L 81 187 L 81 186 L 76 185 L 75 183 L 71 182 L 71 181 L 62 173 L 62 171 L 60 170 L 60 168 L 59 168 L 59 166 L 58 166 L 58 164 L 57 164 L 57 162 L 56 162 L 55 153 L 54 153 L 54 124 L 72 124 L 72 151 L 73 151 L 73 156 L 74 156 L 75 160 L 78 162 L 78 164 L 81 165 L 82 167 L 84 167 L 84 168 L 86 168 L 86 169 L 89 169 L 89 170 L 101 170 L 101 169 L 105 168 L 106 166 L 108 166 L 108 165 L 111 163 L 111 161 L 114 159 L 114 157 L 115 157 L 115 152 L 116 152 L 116 121 L 117 121 Z"/>
						</svg>
						<strong>Juansa Digital by Dijumedia</strong>
					</a>
				</div>
			</footer>
		</div>
		<?php
	}
}
