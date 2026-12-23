<?php
/**
 * Widget Elementor: ZFB Internacionalización (Mapa interactivo con zoom y panel Glassmorphism).
 *
 * @package ZFB_Modules
 */

declare(strict_types=1);

namespace ZFB_Modules\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ZFB_International_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_international';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Internacionalización', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-google-maps';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'mapa', 'internacionalizacion', 'paises', 'presencia', 'zona franca' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-international' ];
	}

	public function get_script_depends(): array {
		return [ 'zfb-international' ];
	}

	protected function register_controls(): void {
		/* =====================================================================
		   CONTENIDO 1: ENCABEZADO Y MAPA
		   ===================================================================== */
		$this->start_controls_section(
			'section_header',
			[
				'label' => esc_html__( 'Encabezado y mapa', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'heading',
			[
				'label'       => esc_html__( 'Título', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => "Una visión empresarial\nde alcance internacional",
				'label_block' => true,
			]
		);

		$this->add_control(
			'heading_tag',
			[
				'label'   => esc_html__( 'Etiqueta HTML del título', 'zfb-modules' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => [
					'h1' => 'H1',
					'h2' => 'H2',
					'h3' => 'H3',
				],
			]
		);

		$this->add_control(
			'description',
			[
				'label'       => esc_html__( 'Descripción', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 4,
				'default'     => 'Grupo ZFB amplía su presencia más allá de las fronteras colombianas, llevando experiencia y conocimiento en soluciones inmobiliarias y de comercio exterior a nuevos mercados, consolidando su proyección internacional.',
				'label_block' => true,
			]
		);

		$this->add_control(
			'custom_map',
			[
				'label'       => esc_html__( 'Mapa personalizado (SVG o imagen opcional)', 'zfb-modules' ),
				'description' => esc_html__( 'Si se deja vacío, usa el mapa vectorial SVG nativo de Grupo ZFB.', 'zfb-modules' ),
				'type'        => Controls_Manager::MEDIA,
				'dynamic'     => [ 'active' => true ],
				'default'     => [ 'url' => '' ],
			]
		);

		$this->add_control(
			'back_label',
			[
				'label'   => esc_html__( 'Texto del botón Volver', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default' => 'Volver',
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 2: PAÍSES (REPEATER)
		   ===================================================================== */
		$this->start_controls_section(
			'section_countries',
			[
				'label' => esc_html__( 'Países en el mapa', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'name',
			[
				'label'       => esc_html__( 'Nombre del país', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Colombia',
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'description',
			[
				'label'       => esc_html__( 'Descripción', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 4,
				'default'     => '',
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'image',
			[
				'label'   => esc_html__( 'Imagen de la tarjeta (opcional)', 'zfb-modules' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic'     => [ 'active' => true ],
				'default' => [ 'url' => '' ],
			]
		);

		$repeater->add_control(
			'lat',
			[
				'label'       => esc_html__( 'Latitud', 'zfb-modules' ),
				'type'        => Controls_Manager::NUMBER,
				'step'        => 0.01,
				'default'     => '',
				'placeholder' => '4.71',
			]
		);

		$repeater->add_control(
			'lng',
			[
				'label'       => esc_html__( 'Longitud', 'zfb-modules' ),
				'type'        => Controls_Manager::NUMBER,
				'step'        => 0.01,
				'default'     => '',
				'placeholder' => '-74.07',
			]
		);

		$repeater->add_control(
			'zoom',
			[
				'label'   => esc_html__( 'Nivel de zoom al seleccionar', 'zfb-modules' ),
				'type'    => Controls_Manager::SLIDER,
				'range'   => [ 'px' => [ 'min' => 3, 'max' => 9, 'step' => 1 ] ],
				'default' => [ 'size' => 6 ],
			]
		);

		$this->add_control(
			'countries',
			[
				'label'       => esc_html__( 'Países', 'zfb-modules' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ name }}}',
				'default'     => [
					[
						'name'        => 'Estados Unidos',
						'description' => 'Diversificación del portafolio internacional a través de vehículos de inversión inmobiliaria, de la mano de aliados estratégicos especializados, accediendo a nuevas oportunidades de negocio y generación de valor en uno de los mercados más consolidados del mundo.',
						'lat'         => 38.5,
						'lng'         => -97.0,
						'zoom'        => [ 'size' => 5 ],
					],
					[
						'name'        => 'México',
						'description' => 'Promueve la internacionalización y la expansión de negocios en uno de los mercados más estratégicos de América Latina.',
						'lat'         => 23.6,
						'lng'         => -102.5,
						'zoom'        => [ 'size' => 5 ],
					],
					[
						'name'        => 'Guatemala',
						'description' => 'Ofrece consultoría especializada en gerencia de proyectos de construcción, aportando experiencia técnica y estratégica para garantizar una gestión eficiente de las inversiones.',
						'lat'         => 15.6,
						'lng'         => -90.3,
						'zoom'        => [ 'size' => 7 ],
					],
					[
						'name'        => 'Jamaica',
						'description' => 'Aporta su experiencia en consultoría para la ejecución de proyectos constructivos, consolidando su presencia en el Caribe.',
						'lat'         => 18.1,
						'lng'         => -77.3,
						'zoom'        => [ 'size' => 7 ],
					],
					[
						'name'        => 'Panamá',
						'description' => 'Desarrolla la gerencia de proyectos y soluciones especializadas dentro y fuera de zonas francas, aprovechando su conectividad global.',
						'lat'         => 8.6,
						'lng'         => -80.1,
						'zoom'        => [ 'size' => 7 ],
					],
					[
						'name'        => 'Colombia',
						'description' => 'Líder en el desarrollo y operación de zonas francas, con soluciones integrales en consultoría empresarial, gestión inmobiliaria, gerencia de proyectos y construcción.',
						'lat'         => 4.7,
						'lng'         => -74.1,
						'zoom'        => [ 'size' => 6 ],
					],
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 1: CONTENEDOR Y MAPA
		   ===================================================================== */
		$this->start_controls_section(
			'style_container',
			[
				'label' => esc_html__( 'Contenedor y mapa', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'zfb_res_reference',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Título:</b> Móvil <code>1.75rem</code> (28px) · Tablet <code>2.125rem</code> · Desktop <code>2.5rem</code> · ≥1920px <code>2.625–4rem</code><br>• <b>Descripción:</b> Móvil <code>1rem</code> (16px) · Desktop <code>1.0625rem</code> · ≥1920px <code>1.125–1.6rem</code><br>• <b>Alto del mapa:</b> Móvil <code>26rem</code> · Desktop <code>36rem</code> · ≥1920px <code>42–62rem</code></div>',
				'content_classes' => 'zfb-res-ref',
			]
		);

		$this->add_control(
			'content_margin_mode',
			[
				'label'                => esc_html__( 'Margen lateral del bloque', 'zfb-modules' ),
				'type'                 => Controls_Manager::SELECT,
				'default'              => 'wide',
				'options'              => [
					'default' => esc_html__( 'Default UI Kit', 'zfb-modules' ),
					'wide'    => esc_html__( 'Wide (alineado al Hero)', 'zfb-modules' ),
					'flush'   => esc_html__( 'Hasta el borde (0)', 'zfb-modules' ),
				],
				'selectors_dictionary' => [
					'default' => 'var(--zfb-margin-x)',
					'wide'    => 'var(--zfb-margin-x-wide)',
					'flush'   => '0px',
				],
				'selectors'            => [
					'{{WRAPPER}} .zfb-intl-wrap' => 'padding-inline: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'content_margin_custom',
			[
				'label'      => esc_html__( 'Margen horizontal manual (opcional)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px', 'vw' ],
				'range'      => [
					'rem' => [ 'min' => 0, 'max' => 10, 'step' => 0.25 ],
					'px'  => [ 'min' => 0, 'max' => 160 ],
					'vw'  => [ 'min' => 0, 'max' => 12, 'step' => 0.5 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-intl-wrap' => 'padding-inline: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'section_padding',
			[
				'label'              => esc_html__( 'Espaciado exterior (arriba / abajo)', 'zfb-modules' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'allowed_dimensions' => [ 'top', 'bottom' ],
				'size_units'         => [ 'rem', 'px' ],
				'selectors'          => [
					'{{WRAPPER}} .zfb-intl' => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'transition_duration',
			[
				'label'      => esc_html__( 'Velocidad de zoom y panel (ms)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [
					'ms' => [ 'min' => 250, 'max' => 1500, 'step' => 50 ],
				],
				'default'    => [ 'unit' => 'ms', 'size' => 700 ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-intl' => '--zfb-intl-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->add_control(
			'pin_color',
			[
				'label'     => esc_html__( 'Color de los pines', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-intl' => '--zfb-intl-pin-bg: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'enable_pin_hover',
			[
				'label'        => esc_html__( 'Efecto hover en pines', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 2: TIPOGRAFÍA
		   ===================================================================== */
		$this->start_controls_section(
			'style_typography',
			[
				'label' => esc_html__( 'Tipografía y colores', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'heading_typography',
				'label'    => esc_html__( 'Tipografía del título', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-intl-heading',
			]
		);

		$this->add_responsive_control(
			'heading_color',
			[
				'label'     => esc_html__( 'Color del título', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-intl-heading' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'desc_typography',
				'label'    => esc_html__( 'Tipografía de descripción', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-intl-desc',
			]
		);
		$this->add_responsive_control(
			'desc_color',
			[
				'label'     => esc_html__( 'Color de descripción', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-intl-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'section_bg',
			[
				'label'     => esc_html__( 'Color de fondo de la sección', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-intl' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'map_height',
			[
				'label'      => esc_html__( 'Altura del mapa', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px', 'vh' ],
				'range'      => [
					'rem' => [ 'min' => 18, 'max' => 65 ],
					'px'  => [ 'min' => 280, 'max' => 1000, 'step' => 10 ],
					'vh'  => [ 'min' => 30, 'max' => 95 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-intl-stage' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'card_bg',
			[
				'label'     => esc_html__( 'Fondo de tarjeta país (Glass)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-intl-card-glass' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'card_title_typography',
				'label'    => esc_html__( 'Tipografía título de país', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-intl-card-title',
			]
		);

		$this->add_control(
			'card_title_color',
			[
				'label'     => esc_html__( 'Color título de país', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-intl-card-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'card_desc_typography',
				'label'    => esc_html__( 'Tipografía descripción de país', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-intl-card-desc',
			]
		);

		$this->add_control(
			'card_desc_color',
			[
				'label'     => esc_html__( 'Color descripción de país', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-intl-card-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'back_btn_color',
			[
				'label'     => esc_html__( 'Color texto botón Volver', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-intl button.zfb-intl-back' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'back_btn_icon_bg',
			[
				'label'     => esc_html__( 'Fondo círculo botón Volver', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-intl-back-icon' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'back_btn_icon_color',
			[
				'label'     => esc_html__( 'Color flecha botón Volver', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-intl-back-icon' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings    = $this->get_settings_for_display();
		$countries   = is_array( $settings['countries'] ?? null ) ? $settings['countries'] : [];
		$heading     = (string) ( $settings['heading'] ?? '' );
		$heading_tag = in_array( (string) ( $settings['heading_tag'] ?? 'h2' ), [ 'h1', 'h2', 'h3' ], true ) ? (string) $settings['heading_tag'] : 'h2';
		$description = (string) ( $settings['description'] ?? '' );
		$back_label  = (string) ( $settings['back_label'] ?? 'Volver' );
		$map_url     = ! empty( $settings['custom_map']['url'] )
			? (string) $settings['custom_map']['url']
			: ZFB_MODULES_URL . 'assets/img/map-americas.svg';
		$fallback_coords = [
			[ 'lat' => 38.5, 'lng' => -97.0, 'zoom' => 5 ],
			[ 'lat' => 23.6, 'lng' => -102.5, 'zoom' => 5 ],
			[ 'lat' => 15.6, 'lng' => -90.3, 'zoom' => 7 ],
			[ 'lat' => 18.1, 'lng' => -77.3, 'zoom' => 7 ],
			[ 'lat' => 8.6, 'lng' => -80.1, 'zoom' => 7 ],
			[ 'lat' => 4.7, 'lng' => -74.1, 'zoom' => 6 ],
		];

		$payload = [];
		foreach ( $countries as $idx => $country ) {
			$fb        = $fallback_coords[ $idx ] ?? [ 'lat' => 4.7, 'lng' => -74.1, 'zoom' => 6 ];
			$has_lat   = isset( $country['lat'] ) && '' !== (string) $country['lat'];
			$has_lng   = isset( $country['lng'] ) && '' !== (string) $country['lng'];
			$lat_val   = $has_lat ? (float) $country['lat'] : (float) $fb['lat'];
			$lng_val   = $has_lng ? (float) $country['lng'] : (float) $fb['lng'];
			if ( 5 !== $idx && abs( $lat_val - 4.71 ) < 0.02 && abs( $lng_val + 74.07 ) < 0.02 ) {
				$lat_val = (float) $fb['lat'];
				$lng_val = (float) $fb['lng'];
			}
			$payload[] = [
				'name' => (string) ( $country['name'] ?? '' ),
				'desc' => (string) ( $country['description'] ?? '' ),
				'img'  => ! empty( $country['image']['url'] ) ? (string) $country['image']['url'] : '',
				'lat'  => $lat_val,
				'lng'  => $lng_val,
				'zoom' => isset( $country['zoom']['size'] ) && (int) $country['zoom']['size'] >= 3 ? (int) $country['zoom']['size'] : (int) $fb['zoom'],
			];
		}
		$enable_pin_hover = 'yes' === ( $settings['enable_pin_hover'] ?? '' );
		?>
		<section class="zfb-module zfb-intl<?php echo $enable_pin_hover ? ' is-pin-hover' : ''; ?>" data-zfb-international data-countries="<?php echo esc_attr( wp_json_encode( $payload ) ); ?>" data-geojson="<?php echo esc_url( ZFB_MODULES_URL . 'assets/data/americas.geojson' ); ?>">
			<div class="zfb-intl-wrap">
				<?php if ( '' !== $heading || '' !== $description ) : ?>
					<header class="zfb-intl-header">
						<?php if ( '' !== $heading ) : ?>
							<<?php echo esc_html( $heading_tag ); ?> class="zfb-intl-heading">
								<?php echo nl2br( esc_html( $heading ) ); ?>
							</<?php echo esc_html( $heading_tag ); ?>>
						<?php endif; ?>
						<?php if ( '' !== $description ) : ?>
							<p class="zfb-intl-desc"><?php echo esc_html( $description ); ?></p>
						<?php endif; ?>
					</header>
				<?php endif; ?>

				<div class="zfb-intl-shell">
					<div class="zfb-intl-stage" data-intl-stage>
						<div class="zfb-intl-map" data-intl-map aria-label="<?php esc_attr_e( 'Mapa de presencia internacional Grupo ZFB', 'zfb-modules' ); ?>"></div>

						<!-- Tarjeta flotante de país (Glassmorphism) -->
						<aside class="zfb-intl-card" data-intl-card aria-hidden="true">
							<div class="zfb-intl-card-media" data-intl-media>
								<img src="" alt="" class="zfb-intl-card-img" data-intl-img style="display:none;" />
								<div class="zfb-intl-card-placeholder" data-intl-placeholder aria-hidden="true"></div>
							</div>
							<div class="zfb-intl-card-glass">
								<h3 class="zfb-intl-card-title" data-intl-title></h3>
								<p class="zfb-intl-card-desc" data-intl-desc></p>
								<button type="button" class="zfb-intl-back" data-intl-back>
									<span class="zfb-intl-back-icon" aria-hidden="true">
										<svg width="14" height="14" viewBox="0 0 14 14" fill="none">
											<path d="M3 3L11 11M11 3L3 11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
										</svg>
									</span>
									<span class="zfb-intl-back-roll" data-text="<?php echo esc_attr( $back_label ); ?>">
										<span class="zfb-intl-back-roll-inner"><?php echo esc_html( $back_label ); ?></span>
									</span>
								</button>
							</div>
						</aside>
					</div>
				</div>
			</div>
		</section>
		<?php
	}
}
