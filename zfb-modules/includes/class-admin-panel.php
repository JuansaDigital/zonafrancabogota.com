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
		add_action( 'admin_menu', [ $this, 'register_menu' ] );
		add_action( 'admin_init', [ $this, 'register_settings' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_assets' ] );
	}

	/**
	 * Catálogo de módulos definidos en la Biblioteca de Componentes.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public static function get_modules_catalog(): array {
		return [
			'hero' => [
				'title'       => __( 'Hero', 'zfb-modules' ),
				'category'    => __( 'Encabezados', 'zfb-modules' ),
				'description' => __( 'Sección principal con altura vh/dvh, tipografía fluida y soporte por unidad de negocio.', 'zfb-modules' ),
				'status'      => 'planned',
			],
			'cta' => [
				'title'       => __( 'CTA (General y Unidades)', 'zfb-modules' ),
				'category'    => __( 'Conversión', 'zfb-modules' ),
				'description' => __( 'Llamado a la acción tematizable (Verde ZF y 5 unidades de negocio).', 'zfb-modules' ),
				'status'      => 'planned',
			],
			'stats' => [
				'title'       => __( 'Módulo de Estadísticas', 'zfb-modules' ),
				'category'    => __( 'Datos', 'zfb-modules' ),
				'description' => __( 'Bento grid de cifras clave (General y Unidades de negocio).', 'zfb-modules' ),
				'status'      => 'planned',
			],
			'cards' => [
				'title'       => __( 'Tarjetas (General, Blog, Equipo, Testimonial, Ecosistema)', 'zfb-modules' ),
				'category'    => __( 'Contenido', 'zfb-modules' ),
				'description' => __( 'Colección de tarjetas responsivas con aspect-ratio fijo y tokens del UI Kit.', 'zfb-modules' ),
				'status'      => 'planned',
			],
			'navigation' => [
				'title'       => __( 'Navegación (Header, Mega-menú y Footer)', 'zfb-modules' ),
				'category'    => __( 'Estructura', 'zfb-modules' ),
				'description' => __( 'Top bar, mega-menú de Unidades de Negocio, drawer móvil multinivel y footer.', 'zfb-modules' ),
				'status'      => 'planned',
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

		wp_enqueue_style(
			'zfb-admin-panel',
			ZFB_MODULES_URL . 'assets/css/zfb-admin.css',
			[],
			ZFB_MODULES_VERSION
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
		?>
		<div class="wrap zfb-admin-wrap">
			<header class="zfb-admin-header">
				<div>
					<span class="zfb-admin-eyebrow"><?php esc_html_e( 'Grupo Zona Franca de Bogotá', 'zfb-modules' ); ?></span>
					<h1><?php esc_html_e( 'ZFB Modules — Panel de Widgets', 'zfb-modules' ); ?></h1>
					<p><?php esc_html_e( 'Gestiona los módulos personalizados para Elementor, la tipografía corporativa y los tokens del UI Kit sin interferir en las actualizaciones del sitio.', 'zfb-modules' ); ?></p>
				</div>
				<div class="zfb-admin-badge">
					<span>v<?php echo esc_html( ZFB_MODULES_VERSION ); ?></span>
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
					<strong>Urbana (Adobe Fonts)</strong>
				</div>
				<div class="zfb-admin-stat-card">
					<span class="zfb-admin-stat-label"><?php esc_html_e( 'Breakpoints activos', 'zfb-modules' ); ?></span>
					<strong>4 (≤767 · 768 · 1025 · ≥1920)</strong>
				</div>
				<div class="zfb-admin-stat-card">
					<span class="zfb-admin-stat-label"><?php esc_html_e( 'PHP / WordPress', 'zfb-modules' ); ?></span>
					<strong><?php echo esc_html( PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION . ' / ' . get_bloginfo( 'version' ) ); ?></strong>
				</div>
			</div>

			<form method="post" action="options.php" class="zfb-admin-form">
				<?php settings_fields( 'zfb_modules_settings_group' ); ?>

				<section class="zfb-admin-section">
					<h2><?php esc_html_e( 'Módulos / Widgets de Elementor', 'zfb-modules' ); ?></h2>
					<p class="zfb-admin-desc"><?php esc_html_e( 'Activa o desactiva cada módulo. Los módulos desactivados no cargan CSS ni JS en el sitio.', 'zfb-modules' ); ?></p>

					<div class="zfb-admin-grid">
						<?php foreach ( $catalog as $slug => $module ) : ?>
							<?php
							$checked = in_array( $slug, $active_modules, true );
							$is_ready = 'ready' === $module['status'];
							?>
							<label class="zfb-admin-module-card <?php echo $checked ? 'is-active' : ''; ?>">
								<div class="zfb-admin-module-top">
									<span class="zfb-admin-pill"><?php echo esc_html( $module['category'] ); ?></span>
									<span class="zfb-admin-status <?php echo $is_ready ? 'is-ready' : 'is-planned'; ?>">
										<?php echo $is_ready ? esc_html__( 'Disponible', 'zfb-modules' ) : esc_html__( 'Próximamente', 'zfb-modules' ); ?>
									</span>
								</div>
								<h3><?php echo esc_html( $module['title'] ); ?></h3>
								<p><?php echo esc_html( $module['description'] ); ?></p>
								<div class="zfb-admin-module-footer">
									<input
										type="checkbox"
										name="<?php echo esc_attr( self::OPTION_NAME ); ?>[active_modules][]"
										value="<?php echo esc_attr( $slug ); ?>"
										<?php checked( $checked ); ?>
									/>
									<span><?php esc_html_e( 'Habilitado', 'zfb-modules' ); ?></span>
								</div>
							</label>
						<?php endforeach; ?>
					</div>
				</section>

				<section class="zfb-admin-section">
					<h2><?php esc_html_e( 'Tipografía Corporativa (Adobe Fonts)', 'zfb-modules' ); ?></h2>
					<p class="zfb-admin-desc"><?php esc_html_e( 'Esta hoja de estilos se carga automáticamente en el sitio y registra la familia "urbana" en el selector de tipografía de Elementor.', 'zfb-modules' ); ?></p>
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row">
								<label for="zfb-typekit-url"><?php esc_html_e( 'URL de Typekit CSS', 'zfb-modules' ); ?></label>
							</th>
							<td>
								<input
									id="zfb-typekit-url"
									type="url"
									class="regular-text code"
									name="<?php echo esc_attr( self::OPTION_NAME ); ?>[typekit_url]"
									value="<?php echo esc_attr( (string) $settings['typekit_url'] ); ?>"
								/>
							</td>
						</tr>
					</table>
				</section>

				<?php submit_button( __( 'Guardar configuración', 'zfb-modules' ), 'primary zfb-admin-submit' ); ?>
			</form>
		</div>
		<?php
	}
}
