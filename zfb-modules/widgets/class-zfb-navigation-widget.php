<?php
/**
 * Widget de Elementor: ZFB Navegación (Header, Top Bar, Mega Menú y Drawer Móvil Multinivel).
 *
 * @package ZFB_Modules
 */

declare(strict_types=1);

namespace ZFB_Modules\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Navigation_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_navigation';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Navegación', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-nav-menu';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'header', 'menu', 'navegacion', 'mega menu', 'navbar' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-navigation' ];
	}

	public function get_script_depends(): array {
		return [ 'zfb-navigation' ];
	}

	protected function register_controls(): void {
		/* =====================================================================
		   1. FRANJA SUPERIOR (TOP BAR)
		   ===================================================================== */
		$this->start_controls_section(
			'section_topbar',
			[
				'label' => esc_html__( 'Franja superior', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'show_topbar',
			[
				'label'        => esc_html__( 'Mostrar franja superior', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'topbar_text',
			[
				'label'     => esc_html__( 'Texto informativo', 'zfb-modules' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Grupo Zona Franca de Bogotá · Impulsamos empresas en Colombia desde hace 35 años', 'zfb-modules' ),
				'condition' => [ 'show_topbar' => 'yes' ],
			]
		);

		$this->add_control(
			'careers_label',
			[
				'label'     => esc_html__( 'Texto enlace empleo', 'zfb-modules' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Trabaje con nosotros', 'zfb-modules' ),
				'condition' => [ 'show_topbar' => 'yes' ],
			]
		);

		$this->add_control(
			'careers_url',
			[
				'label'     => esc_html__( 'Enlace empleo', 'zfb-modules' ),
				'type'      => Controls_Manager::URL,
				'default'   => [ 'url' => '#' ],
				'condition' => [ 'show_topbar' => 'yes' ],
			]
		);

		$this->add_control(
			'show_lang_switcher',
			[
				'label'        => esc_html__( 'Mostrar selector ES / EN', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [ 'show_topbar' => 'yes' ],
			]
		);

		$this->add_control(
			'lang_es_url',
			[
				'label'     => esc_html__( 'URL Español (ES)', 'zfb-modules' ),
				'type'      => Controls_Manager::URL,
				'default'   => [ 'url' => '#' ],
				'condition' => [ 'show_topbar' => 'yes', 'show_lang_switcher' => 'yes' ],
			]
		);

		$this->add_control(
			'lang_en_url',
			[
				'label'     => esc_html__( 'URL Inglés (EN)', 'zfb-modules' ),
				'type'      => Controls_Manager::URL,
				'default'   => [ 'url' => '#' ],
				'condition' => [ 'show_topbar' => 'yes', 'show_lang_switcher' => 'yes' ],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   2. MARCA Y BOTÓN CONTACTO
		   ===================================================================== */
		$this->start_controls_section(
			'section_brand',
			[
				'label' => esc_html__( 'Marca y botón principal', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'logo',
			[
				'label'   => esc_html__( 'Logo (opcional, usa logo ZFB por defecto)', 'zfb-modules' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [ 'url' => '' ],
			]
		);

		$this->add_control(
			'logo_url',
			[
				'label'   => esc_html__( 'Enlace del logo', 'zfb-modules' ),
				'type'    => Controls_Manager::URL,
				'default' => [ 'url' => home_url( '/' ) ],
			]
		);

		$this->add_control(
			'cta_label',
			[
				'label'   => esc_html__( 'Texto botón principal', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Contacto', 'zfb-modules' ),
			]
		);

		$this->add_control(
			'cta_url',
			[
				'label'   => esc_html__( 'Enlace botón principal', 'zfb-modules' ),
				'type'    => Controls_Manager::URL,
				'default' => [ 'url' => '#contacto' ],
			]
		);

		$this->add_control(
			'sticky_header',
			[
				'label'        => esc_html__( 'Fijar al hacer scroll (Sticky)', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   3. ENLACES PRINCIPALES
		   ===================================================================== */
		$this->start_controls_section(
			'section_nav_items',
			[
				'label' => esc_html__( 'Enlaces principales', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$nav_repeater = new Repeater();

		$nav_repeater->add_control(
			'label',
			[
				'label'   => esc_html__( 'Etiqueta', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Enlace', 'zfb-modules' ),
			]
		);

		$nav_repeater->add_control(
			'url',
			[
				'label'   => esc_html__( 'Enlace', 'zfb-modules' ),
				'type'    => Controls_Manager::URL,
				'default' => [ 'url' => '#' ],
			]
		);

		$nav_repeater->add_control(
			'is_megamenu',
			[
				'label'        => esc_html__( 'Abrir Mega Menú', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'nav_items',
			[
				'label'       => esc_html__( 'Elementos del menú', 'zfb-modules' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $nav_repeater->get_controls(),
				'title_field' => '{{{ label }}}',
				'default'     => [
					[ 'label' => 'Nosotros', 'url' => [ 'url' => '#' ], 'is_megamenu' => '' ],
					[ 'label' => 'Unidades de negocio', 'url' => [ 'url' => '#' ], 'is_megamenu' => 'yes' ],
					[ 'label' => 'Sostenibilidad', 'url' => [ 'url' => '#' ], 'is_megamenu' => '' ],
					[ 'label' => 'Cultura ZFB', 'url' => [ 'url' => '#' ], 'is_megamenu' => '' ],
					[ 'label' => 'Blog', 'url' => [ 'url' => '#' ], 'is_megamenu' => '' ],
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   4. MEGA MENÚ (UNIDADES DE NEGOCIO)
		   ===================================================================== */
		$this->start_controls_section(
			'section_megamenu',
			[
				'label' => esc_html__( 'Mega Menú (Unidades de negocio)', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$mega_repeater = new Repeater();

		$mega_repeater->add_control(
			'unit_title',
			[
				'label'   => esc_html__( 'Título de la unidad', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Unidad de negocio', 'zfb-modules' ),
			]
		);

		$mega_repeater->add_control(
			'unit_url',
			[
				'label'   => esc_html__( 'Enlace principal', 'zfb-modules' ),
				'type'    => Controls_Manager::URL,
				'default' => [ 'url' => '#' ],
			]
		);

		$mega_repeater->add_control(
			'unit_desc',
			[
				'label'   => esc_html__( 'Descripción', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => '',
			]
		);

		$mega_repeater->add_control(
			'unit_sublinks',
			[
				'label'       => esc_html__( 'Subenlaces (uno por línea: Texto | URL)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 4,
				'placeholder' => "Bodegas | /bodegas\nOficinas | /oficinas",
				'default'     => '',
			]
		);

		$this->add_control(
			'megamenu_units',
			[
				'label'       => esc_html__( 'Columnas del Mega Menú', 'zfb-modules' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $mega_repeater->get_controls(),
				'title_field' => '{{{ unit_title }}}',
				'default'     => [
					[
						'unit_title'    => 'Consultoría',
						'unit_url'      => [ 'url' => '#' ],
						'unit_desc'     => 'Consultoría especializada en legal y compliance, comercio exterior, zona franca, tributario y cambiario e internacionalización, facilitando la competitividad empresarial.',
						'unit_sublinks' => '',
					],
					[
						'unit_title'    => 'Operación de Zonas Francas',
						'unit_url'      => [ 'url' => '#' ],
						'unit_desc'     => 'Administra y opera zonas francas, garantizando cumplimiento normativo y contribuyendo al crecimiento operacional.',
						'unit_sublinks' => 'PICIZ | #',
					],
					[
						'unit_title'    => 'Gestor Inmobiliario',
						'unit_url'      => [ 'url' => '#' ],
						'unit_desc'     => 'Soluciones inmobiliarias industriales, logísticas y tecnológicas, adaptadas a las necesidades de expansión, inversión y operación del negocio.',
						'unit_sublinks' => "Bodegas | #\nOficinas | #\nInfraestructura digital y Data centers | #\nBuild to suit | #\nMantenimiento | #",
					],
					[
						'unit_title'    => 'Gerencia de Proyectos y Construcción',
						'unit_url'      => [ 'url' => '#' ],
						'unit_desc'     => 'Gestión integral de proyectos desde su planeación y estructuración hasta su construcción y entrega, bajo estándares de calidad, eficiencia y sostenibilidad.',
						'unit_sublinks' => '',
					],
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Parsea líneas "Texto | URL" a un arreglo limpio.
	 *
	 * @return array<int, array{label: string, url: string}>
	 */
	private function parse_sublinks( string $raw ): array {
		$lines  = preg_split( '/\r\n|\r|\n/', trim( $raw ) );
		$result = [];

		if ( ! is_array( $lines ) ) {
			return $result;
		}

		foreach ( $lines as $line ) {
			$line = trim( $line );
			if ( '' === $line ) {
				continue;
			}

			$parts = explode( '|', $line, 2 );
			$label = trim( $parts[0] );
			$url   = isset( $parts[1] ) ? trim( $parts[1] ) : '#';

			if ( '' !== $label ) {
				$result[] = [
					'label' => $label,
					'url'   => '' !== $url ? $url : '#',
				];
			}
		}

		return $result;
	}

	protected function render(): void {
		$settings    = $this->get_settings_for_display();
		$widget_id   = 'zfb-nav-' . $this->get_id();
		$is_sticky   = 'yes' === ( $settings['sticky_header'] ?? 'yes' );
		$show_topbar = 'yes' === ( $settings['show_topbar'] ?? 'yes' );
		$logo_url    = ! empty( $settings['logo']['url'] ) ? (string) $settings['logo']['url'] : ZFB_MODULES_URL . 'assets/img/logo-zfb.svg';
		$home_href   = ! empty( $settings['logo_url']['url'] ) ? (string) $settings['logo_url']['url'] : home_url( '/' );
		$nav_items   = is_array( $settings['nav_items'] ?? null ) ? $settings['nav_items'] : [];
		$mega_units  = is_array( $settings['megamenu_units'] ?? null ) ? $settings['megamenu_units'] : [];
		$cta_label   = (string) ( $settings['cta_label'] ?? 'Contacto' );
		$cta_href    = ! empty( $settings['cta_url']['url'] ) ? (string) $settings['cta_url']['url'] : '#';
		$mega_title  = 'Unidades de negocio';

		foreach ( $nav_items as $item ) {
			if ( 'yes' === ( $item['is_megamenu'] ?? '' ) && ! empty( $item['label'] ) ) {
				$mega_title = (string) $item['label'];
				break;
			}
		}
		?>
		<header class="zfb-module zfb-nav <?php echo $is_sticky ? 'is-sticky' : ''; ?>" id="<?php echo esc_attr( $widget_id ); ?>" data-zfb-nav>
			<?php if ( $show_topbar ) : ?>
				<div class="zfb-nav-topbar">
					<div class="zfb-nav-inner">
						<p class="zfb-nav-topbar-text"><?php echo esc_html( (string) ( $settings['topbar_text'] ?? '' ) ); ?></p>
						<div class="zfb-nav-topbar-actions">
							<?php if ( ! empty( $settings['careers_label'] ) ) : ?>
								<a class="zfb-nav-topbar-link" href="<?php echo esc_url( (string) ( $settings['careers_url']['url'] ?? '#' ) ); ?>">
									<?php echo esc_html( (string) $settings['careers_label'] ); ?>
								</a>
							<?php endif; ?>
							<?php if ( 'yes' === ( $settings['show_lang_switcher'] ?? 'yes' ) ) : ?>
								<div class="zfb-nav-lang" aria-label="<?php esc_attr_e( 'Selector de idioma', 'zfb-modules' ); ?>">
									<a href="<?php echo esc_url( (string) ( $settings['lang_es_url']['url'] ?? '#' ) ); ?>" class="is-active">ES</a>
									<span aria-hidden="true">/</span>
									<a href="<?php echo esc_url( (string) ( $settings['lang_en_url']['url'] ?? '#' ) ); ?>">EN</a>
								</div>
							<?php endif; ?>
						</div>
					</div>
				</div>
			<?php endif; ?>

			<div class="zfb-nav-bar">
				<div class="zfb-nav-inner zfb-nav-bar-inner">
					<a class="zfb-nav-logo" href="<?php echo esc_url( $home_href ); ?>" aria-label="<?php esc_attr_e( 'Ir al inicio', 'zfb-modules' ); ?>">
						<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php esc_attr_e( 'Grupo Zona Franca de Bogotá', 'zfb-modules' ); ?>" width="96" height="53" />
					</a>

					<nav class="zfb-nav-desktop" aria-label="<?php esc_attr_e( 'Navegación principal', 'zfb-modules' ); ?>">
						<ul class="zfb-nav-list">
							<?php foreach ( $nav_items as $item ) : ?>
								<?php
								$label   = (string) ( $item['label'] ?? '' );
								$href    = ! empty( $item['url']['url'] ) ? (string) $item['url']['url'] : '#';
								$is_mega = 'yes' === ( $item['is_megamenu'] ?? '' );
								?>
								<li class="zfb-nav-item <?php echo $is_mega ? 'has-megamenu' : ''; ?>">
									<?php if ( $is_mega ) : ?>
										<button
											type="button"
											class="zfb-nav-link zfb-nav-mega-trigger"
											aria-expanded="false"
											aria-controls="<?php echo esc_attr( $widget_id . '-mega' ); ?>"
											data-zfb-mega-trigger
										>
											<span><?php echo esc_html( $label ); ?></span>
											<svg class="zfb-nav-chevron" width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
												<path d="M4 6L8 10L12 6" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
											</svg>
										</button>
									<?php else : ?>
										<a class="zfb-nav-link" href="<?php echo esc_url( $href ); ?>"><?php echo esc_html( $label ); ?></a>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
					</nav>

					<div class="zfb-nav-actions">
						<?php if ( '' !== $cta_label ) : ?>
							<a class="zfb-nav-cta" href="<?php echo esc_url( $cta_href ); ?>">
								<?php echo esc_html( $cta_label ); ?>
							</a>
						<?php endif; ?>

						<button
							type="button"
							class="zfb-nav-burger"
							aria-expanded="false"
							aria-controls="<?php echo esc_attr( $widget_id . '-drawer' ); ?>"
							aria-label="<?php esc_attr_e( 'Abrir menú', 'zfb-modules' ); ?>"
							data-zfb-drawer-toggle
						>
							<span class="zfb-nav-burger-line"></span>
							<span class="zfb-nav-burger-line"></span>
							<span class="zfb-nav-burger-line"></span>
						</button>
					</div>
				</div>

				<!-- Mega Menú Desktop -->
				<?php if ( ! empty( $mega_units ) ) : ?>
					<div class="zfb-nav-mega" id="<?php echo esc_attr( $widget_id . '-mega' ); ?>" hidden data-zfb-mega-panel>
						<div class="zfb-nav-inner">
							<div class="zfb-nav-mega-card">
								<div class="zfb-nav-mega-grid">
									<?php foreach ( $mega_units as $unit ) : ?>
										<?php
										$u_title    = (string) ( $unit['unit_title'] ?? '' );
										$u_href     = ! empty( $unit['unit_url']['url'] ) ? (string) $unit['unit_url']['url'] : '#';
										$u_desc     = (string) ( $unit['unit_desc'] ?? '' );
										$u_sublinks = $this->parse_sublinks( (string) ( $unit['unit_sublinks'] ?? '' ) );
										?>
										<div class="zfb-nav-mega-col">
											<a class="zfb-nav-mega-title" href="<?php echo esc_url( $u_href ); ?>">
												<?php echo esc_html( $u_title ); ?>
											</a>
											<?php if ( '' !== $u_desc ) : ?>
												<p class="zfb-nav-mega-desc"><?php echo esc_html( $u_desc ); ?></p>
											<?php endif; ?>
											<?php if ( ! empty( $u_sublinks ) ) : ?>
												<ul class="zfb-nav-mega-sublist">
													<?php foreach ( $u_sublinks as $sub ) : ?>
														<li>
															<a href="<?php echo esc_url( $sub['url'] ); ?>"><?php echo esc_html( $sub['label'] ); ?></a>
														</li>
													<?php endforeach; ?>
												</ul>
											<?php endif; ?>
										</div>
									<?php endforeach; ?>
								</div>
							</div>
						</div>
					</div>
				<?php endif; ?>
			</div>

			<!-- Drawer Móvil / Tablet Multinivel (Drill-down 3 niveles) -->
			<div class="zfb-nav-drawer" id="<?php echo esc_attr( $widget_id . '-drawer' ); ?>" hidden data-zfb-drawer>
				<div class="zfb-nav-drawer-body">
					<!-- Nivel 1 -->
					<div class="zfb-nav-panel is-active" data-zfb-panel="root">
						<ul class="zfb-nav-mobile-list">
							<?php foreach ( $nav_items as $item ) : ?>
								<?php
								$label   = (string) ( $item['label'] ?? '' );
								$href    = ! empty( $item['url']['url'] ) ? (string) $item['url']['url'] : '#';
								$is_mega = 'yes' === ( $item['is_megamenu'] ?? '' );
								?>
								<li>
									<?php if ( $is_mega && ! empty( $mega_units ) ) : ?>
										<button type="button" class="zfb-nav-mobile-link" data-zfb-goto="units">
											<span><?php echo esc_html( $label ); ?></span>
											<svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
												<path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
											</svg>
										</button>
									<?php else : ?>
										<a class="zfb-nav-mobile-link" href="<?php echo esc_url( $href ); ?>"><?php echo esc_html( $label ); ?></a>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>

						<?php if ( '' !== $cta_label ) : ?>
							<a class="zfb-nav-mobile-cta" href="<?php echo esc_url( $cta_href ); ?>">
								<span><?php echo esc_html( $cta_label ); ?></span>
								<span class="zfb-nav-mobile-cta-icon" aria-hidden="true">
									<svg width="14" height="14" viewBox="0 0 16 16" fill="none">
										<path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
									</svg>
								</span>
							</a>
						<?php endif; ?>
					</div>

					<!-- Nivel 2: Unidades de negocio -->
					<?php if ( ! empty( $mega_units ) ) : ?>
						<div class="zfb-nav-panel" data-zfb-panel="units" hidden>
							<button type="button" class="zfb-nav-back" data-zfb-goto="root">
								<svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
									<path d="M10 4L6 8L10 12" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
								<span><?php esc_html_e( 'Volver', 'zfb-modules' ); ?></span>
							</button>

							<h2 class="zfb-nav-mobile-heading"><?php echo esc_html( $mega_title ); ?></h2>

							<div class="zfb-nav-mobile-units">
								<?php foreach ( $mega_units as $index => $unit ) : ?>
									<?php
									$u_title    = (string) ( $unit['unit_title'] ?? '' );
									$u_href     = ! empty( $unit['unit_url']['url'] ) ? (string) $unit['unit_url']['url'] : '#';
									$u_desc     = (string) ( $unit['unit_desc'] ?? '' );
									$u_sublinks = $this->parse_sublinks( (string) ( $unit['unit_sublinks'] ?? '' ) );
									?>
									<?php if ( ! empty( $u_sublinks ) ) : ?>
										<button type="button" class="zfb-nav-mobile-unit-item" data-zfb-goto="<?php echo esc_attr( 'unit-' . $index ); ?>">
											<div class="zfb-nav-mobile-unit-head">
												<strong><?php echo esc_html( $u_title ); ?></strong>
												<svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
													<path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
												</svg>
											</div>
											<?php if ( '' !== $u_desc ) : ?>
												<p><?php echo esc_html( $u_desc ); ?></p>
											<?php endif; ?>
										</button>
									<?php else : ?>
										<a class="zfb-nav-mobile-unit-item" href="<?php echo esc_url( $u_href ); ?>">
											<div class="zfb-nav-mobile-unit-head">
												<strong><?php echo esc_html( $u_title ); ?></strong>
											</div>
											<?php if ( '' !== $u_desc ) : ?>
												<p><?php echo esc_html( $u_desc ); ?></p>
											<?php endif; ?>
										</a>
									<?php endif; ?>
								<?php endforeach; ?>
							</div>
						</div>

						<!-- Nivel 3: Subpáginas de cada unidad con hijos -->
						<?php foreach ( $mega_units as $index => $unit ) : ?>
							<?php
							$u_sublinks = $this->parse_sublinks( (string) ( $unit['unit_sublinks'] ?? '' ) );
							if ( empty( $u_sublinks ) ) {
								continue;
							}
							$u_title = (string) ( $unit['unit_title'] ?? '' );
							$u_href  = ! empty( $unit['unit_url']['url'] ) ? (string) $unit['unit_url']['url'] : '#';
							$u_desc  = (string) ( $unit['unit_desc'] ?? '' );
							?>
							<div class="zfb-nav-panel" data-zfb-panel="<?php echo esc_attr( 'unit-' . $index ); ?>" hidden>
								<button type="button" class="zfb-nav-back" data-zfb-goto="units">
									<svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
										<path d="M10 4L6 8L10 12" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
									</svg>
									<span><?php esc_html_e( 'Volver', 'zfb-modules' ); ?></span>
								</button>

								<h2 class="zfb-nav-mobile-heading"><?php echo esc_html( $u_title ); ?></h2>
								<?php if ( '' !== $u_desc ) : ?>
									<p class="zfb-nav-mobile-unit-desc"><?php echo esc_html( $u_desc ); ?></p>
								<?php endif; ?>

								<a class="zfb-nav-mobile-more" href="<?php echo esc_url( $u_href ); ?>">
									<?php esc_html_e( 'Conozca más', 'zfb-modules' ); ?>
								</a>

								<ul class="zfb-nav-mobile-sublist">
									<?php foreach ( $u_sublinks as $sub ) : ?>
										<li>
											<a href="<?php echo esc_url( $sub['url'] ); ?>"><?php echo esc_html( $sub['label'] ); ?></a>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
			</div>
		</header>
		<?php
	}
}
