<?php
/**
 * Widget Elementor: ZFB Portafolio
 * Catálogo dinámico conectado al CPT `bodegas` con mapa interactivo de Colombia (Leaflet) y filtros sincronizados.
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

class ZFB_Portfolio_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_portfolio';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Portafolio', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-posts-grid';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'portafolio', 'bodegas', 'inmuebles', 'mapa', 'colombia', 'filtros', 'zona franca' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-leaflet', 'zfb-portfolio' ];
	}

	public function get_script_depends(): array {
		return [ 'zfb-leaflet', 'zfb-portfolio' ];
	}

	protected function register_controls(): void {
		/* =====================================================================
		   CONTENIDO 1: ENCABEZADO Y CONSULTA
		   ===================================================================== */
		$this->start_controls_section(
			'section_header',
			[
				'label' => esc_html__( 'Encabezado y consulta', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'portfolio_source',
			[
				'label'   => esc_html__( 'Origen del portafolio (Post Type)', 'zfb-modules' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'bodegas',
				'options' => [
					'bodegas'  => esc_html__( 'Bodegas', 'zfb-modules' ),
					'oficinas' => esc_html__( 'Oficinas', 'zfb-modules' ),
				],
			]
		);

		$this->add_control(
			'heading',
			[
				'label'       => esc_html__( 'Título (soporta <strong>)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Portafolio inmobiliario',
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
			'intro',
			[
				'label'       => esc_html__( 'Descripción derecha', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => 'Explore y consulte características, ubicación y condiciones comerciales.',
				'label_block' => true,
			]
		);

		$this->add_control(
			'cta_label',
			[
				'label'       => esc_html__( 'Texto del botón en cada tarjeta', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Consultar este inmueble',
				'separator'   => 'before',
				'label_block' => true,
			]
		);

		$this->add_control(
			'modal_cta_label',
			[
				'label'       => esc_html__( 'Texto del botón dentro del modal', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Me interesa este inmueble',
				'label_block' => true,
			]
		);

		$this->add_control(
			'default_fallback_url',
			[
				'label'       => esc_html__( 'Enlace por defecto (si la bodega no tiene interna ni enlace propio)', 'zfb-modules' ),
				'type'        => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'default'     => [ 'url' => '#formulario' ],
				'placeholder' => '#formulario o https://...',
			]
		);

		$this->add_control(
			'columns_desktop',
			[
				'label'     => esc_html__( 'Columnas en Desktop', 'zfb-modules' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '3',
				'options'   => [
					'2' => '2 columnas',
					'3' => '3 columnas',
					'4' => '4 columnas',
				],
				'selectors' => [
					'{{WRAPPER}} .zfb-port' => '--zfb-port-cols-desktop: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'enable_text_roll',
			[
				'label'        => esc_html__( 'Animación text-roll en botones', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'enable_text_roll_mobile',
			[
				'label'        => esc_html__( 'Mantener text-roll en móvil', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'no',
				'condition'    => [ 'enable_text_roll' => 'yes' ],
			]
		);

		$this->add_control(
			'btn_roll_speed',
			[
				'label'      => esc_html__( 'Velocidad text-roll (ms)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [ 'ms' => [ 'min' => 200, 'max' => 1400, 'step' => 50 ] ],
				'default'    => [ 'unit' => 'ms', 'size' => 700 ],
				'condition'  => [ 'enable_text_roll' => 'yes' ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-port' => '--zfb-btn-roll-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 2: MAPA Y FILTROS
		   ===================================================================== */
		$this->start_controls_section(
			'section_map_filters',
			[
				'label' => esc_html__( 'Mapa de Colombia y filtros', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'show_map',
			[
				'label'        => esc_html__( 'Mostrar mapa interactivo', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'map_note',
			[
				'label'       => esc_html__( 'Nota inferior del mapa', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'Datos cartográficos ilustrativos',
				'condition'   => [ 'show_map' => 'yes' ],
				'label_block' => true,
			]
		);

		$this->add_control(
			'show_filters',
			[
				'label'        => esc_html__( 'Mostrar barra de filtros', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'filter_heading',
			[
				'label'     => esc_html__( 'Título de filtros', 'zfb-modules' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => 'Filtrar por',
				'condition' => [ 'show_filters' => 'yes' ],
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'location_name',
			[
				'label'       => esc_html__( 'Nombre exacto en Ciudades / Sedes', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'Zona Franca Bogotá',
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'lat',
			[
				'label'   => esc_html__( 'Latitud', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '4.6768',
			]
		);

		$repeater->add_control(
			'lng',
			[
				'label'   => esc_html__( 'Longitud', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '-74.1476',
			]
		);

		$this->add_control(
			'location_coords',
			[
				'label'       => esc_html__( 'Coordenadas de sedes en el mapa', 'zfb-modules' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ location_name }}}',
				'condition'   => [ 'show_map' => 'yes' ],
				'separator'   => 'before',
				'default'     => [
					[
						'location_name' => 'Zona Franca Bogotá',
						'lat'           => '4.6768',
						'lng'           => '-74.1476',
					],
					[
						'location_name' => 'Zona Franca La Candelaria Cartagena',
						'lat'           => '10.3095',
						'lng'           => '-75.4956',
					],
					[
						'location_name' => 'Zona Franca Pacífico Valle del Cauca',
						'lat'           => '3.5416',
						'lng'           => '-76.3822',
					],
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 1: CONTENEDOR Y SECCIÓN
		   ===================================================================== */
		$this->start_controls_section(
			'style_section',
			[
				'label' => esc_html__( 'Contenedor y sección', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'zfb_res_reference',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Título:</b> Móvil <code>1.75rem</code> · Desktop <code>2.5rem</code> · ≥1920px <code>2.625–4rem</code><br>• <b>Mapa:</b> Móvil <code>22rem</code> · Tablet <code>26rem</code> · Desktop <code>28rem</code> · ≥1920px <code>32–44rem</code><br>• <b>Tarjetas:</b> 1 / 2 / 3 columnas · <b>Acento:</b> <code>#006937</code> · Hover CTA <code>700ms</code></div>',
				'content_classes' => 'zfb-res-ref',
			]
		);

		$this->add_control(
			'content_margin_mode',
			[
				'label'                => esc_html__( 'Margen lateral', 'zfb-modules' ),
				'type'                 => Controls_Manager::SELECT,
				'default'              => 'wide',
				'options'              => [
					'wide'    => esc_html__( 'Wide (alineado al Hero)', 'zfb-modules' ),
					'default' => esc_html__( 'Default UI Kit', 'zfb-modules' ),
					'flush'   => esc_html__( 'Hasta el borde (0)', 'zfb-modules' ),
				],
				'selectors_dictionary' => [
					'wide'    => 'var(--zfb-margin-x-wide)',
					'default' => 'var(--zfb-margin-x)',
					'flush'   => '0px',
				],
				'selectors'            => [
					'{{WRAPPER}} .zfb-port-wrap' => 'padding-inline: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'container_max_width',
			[
				'label'      => esc_html__( 'Ancho máximo del contenedor', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'rem', '%' ],
				'range'      => [
					'px'  => [ 'min' => 600, 'max' => 2400, 'step' => 20 ],
					'rem' => [ 'min' => 40, 'max' => 150, 'step' => 1 ],
					'%'   => [ 'min' => 50, 'max' => 100 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-port-wrap' => 'max-width: {{SIZE}}{{UNIT}}; margin-inline: auto;',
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
					'{{WRAPPER}} .zfb-port' => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'section_bg',
			[
				'label'     => esc_html__( 'Fondo de la sección', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-port' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'accent_color',
			[
				'label'     => esc_html__( 'Color principal (Títulos, pines y CTA)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-port' => '--zfb-port-accent: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 2: TEXTOS Y TIPOGRAFÍA
		   ===================================================================== */
		$this->start_controls_section(
			'style_typography_section',
			[
				'label' => esc_html__( 'Textos y tipografía', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'heading_color',
			[
				'label'     => esc_html__( 'Color del título', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-port-heading' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'heading_typography',
				'label'    => esc_html__( 'Tipografía del título', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-port-heading',
			]
		);

		$this->add_control(
			'intro_color',
			[
				'label'     => esc_html__( 'Color de la introducción', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-port-intro' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'intro_typography',
				'label'    => esc_html__( 'Tipografía de la introducción', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-port-intro',
			]
		);

		$this->add_control(
			'card_title_color',
			[
				'label'     => esc_html__( 'Color título de tarjeta', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-port-card-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'card_title_typography',
				'label'    => esc_html__( 'Tipografía título de tarjeta', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-port-card-title',
			]
		);

		$this->add_control(
			'card_list_color',
			[
				'label'     => esc_html__( 'Color lista de características', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-port-card-list li' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'card_list_typography',
				'label'    => esc_html__( 'Tipografía lista de características', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-port-card-list li',
			]
		);

		$this->add_control(
			'card_cta_color',
			[
				'label'     => esc_html__( 'Color botón / CTA de tarjeta', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-port-cta' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'card_cta_typography',
				'label'    => esc_html__( 'Tipografía botón / CTA de tarjeta', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-port-cta',
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 3: MAPA Y TARJETAS
		   ===================================================================== */
		$this->start_controls_section(
			'style_map_cards_section',
			[
				'label' => esc_html__( 'Mapa y tarjetas', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'map_height',
			[
				'label'      => esc_html__( 'Altura del mapa', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 14, 'max' => 48, 'step' => 1 ],
					'px'  => [ 'min' => 220, 'max' => 760, 'step' => 10 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-port-map-box' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'map_radius',
			[
				'label'      => esc_html__( 'Radio de esquinas del mapa', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0, 'max' => 3, 'step' => 0.125 ],
					'px'  => [ 'min' => 0, 'max' => 48 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-port-map-box' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'card_bg',
			[
				'label'     => esc_html__( 'Fondo de tarjetas', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-port' => '--zfb-port-card-bg: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'card_radius',
			[
				'label'      => esc_html__( 'Radio de esquinas de tarjetas', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0, 'max' => 3, 'step' => 0.125 ],
					'px'  => [ 'min' => 0, 'max' => 48 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-port-card' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'grid_gap',
			[
				'label'      => esc_html__( 'Espacio entre tarjetas', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0.5, 'max' => 4, 'step' => 0.125 ],
					'px'  => [ 'min' => 8, 'max' => 64 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-port-grid' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings        = $this->get_settings_for_display();
		$source          = 'oficinas' === (string) ( $settings['portfolio_source'] ?? 'bodegas' ) ? 'oficinas' : 'bodegas';
		$is_oficinas     = 'oficinas' === $source;
		$meta_prefix     = $is_oficinas ? 'oficina_' : 'bodega_';
		$tax_slug        = $is_oficinas ? 'ubicacion_oficina' : 'ubicacion_bodega';
		$type_label      = $is_oficinas ? __( 'Oficina', 'zfb-modules' ) : __( 'Bodega', 'zfb-modules' );
		$heading         = trim( (string) ( $settings['heading'] ?? '' ) );
		$heading_tag     = in_array( (string) ( $settings['heading_tag'] ?? 'h2' ), [ 'h1', 'h2', 'h3' ], true ) ? (string) $settings['heading_tag'] : 'h2';
		$intro           = trim( (string) ( $settings['intro'] ?? '' ) );
		$cta_label       = trim( (string) ( $settings['cta_label'] ?? 'Consultar este inmueble' ) );
		$modal_cta_label = trim( (string) ( $settings['modal_cta_label'] ?? 'Me interesa este inmueble' ) );
		$fallback_url    = ! empty( $settings['default_fallback_url']['url'] ) ? trim( (string) $settings['default_fallback_url']['url'] ) : '#formulario';
		$fallback_ext    = ! empty( $settings['default_fallback_url']['is_external'] );
		$show_map        = 'yes' === ( $settings['show_map'] ?? 'yes' );
		$map_note        = trim( (string) ( $settings['map_note'] ?? 'Datos cartográficos ilustrativos' ) );
		$show_filters    = 'yes' === ( $settings['show_filters'] ?? 'yes' );
		$filter_heading  = trim( (string) ( $settings['filter_heading'] ?? 'Filtrar por' ) );
		$enable_roll     = 'yes' === ( $settings['enable_text_roll'] ?? 'yes' );
		$enable_roll_mob = 'yes' === ( $settings['enable_text_roll_mobile'] ?? 'no' );

		$classes = [ 'zfb-module', 'zfb-port' ];
		if ( ! $enable_roll ) {
			$classes[] = 'is-no-roll';
		}
		if ( ! $enable_roll_mob ) {
			$classes[] = 'is-no-roll-mobile';
		}

		// Coordenadas de sedes.
		$coords_map = [];
		if ( is_array( $settings['location_coords'] ?? null ) ) {
			foreach ( $settings['location_coords'] as $row ) {
				$loc = trim( (string) ( $row['location_name'] ?? '' ) );
				if ( '' !== $loc && isset( $row['lat'], $row['lng'] ) ) {
					$coords_map[ $loc ] = [
						'lat' => (float) $row['lat'],
						'lng' => (float) $row['lng'],
					];
				}
			}
		}

		// Consultar Bodegas u Oficinas desde el backend (WP_Query).
		$query = new \WP_Query(
			[
				'post_type'      => $source,
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'orderby'        => [
					'menu_order' => 'ASC',
					'date'       => 'ASC',
				],
			]
		);

		$items      = [];
		$cities     = [];
		$modalities = [];
		$areas      = [];
		$capacities = [];

		if ( $query->have_posts() ) {
			while ( $query->have_posts() ) {
				$query->the_post();
				$pid             = get_the_ID();
				$estado          = trim( (string) get_post_meta( $pid, $meta_prefix . 'estado', true ) );
				$modalidad       = trim( (string) get_post_meta( $pid, $meta_prefix . 'modalidad', true ) );
				$caract          = trim( (string) get_post_meta( $pid, $meta_prefix . 'caracteristicas', true ) );
				$area            = trim( (string) get_post_meta( $pid, $meta_prefix . 'area', true ) );
				$capacidad       = $is_oficinas ? trim( (string) get_post_meta( $pid, 'oficina_capacidad', true ) ) : '';
				$coords          = trim( (string) get_post_meta( $pid, $meta_prefix . 'coordenadas', true ) );
				$mostrar_interna = trim( (string) get_post_meta( $pid, $meta_prefix . 'mostrar_interna', true ) );
				$enlace_externo  = trim( (string) get_post_meta( $pid, $meta_prefix . 'enlace_externo', true ) );
				$galeria_raw     = trim( (string) get_post_meta( $pid, $meta_prefix . 'galeria', true ) );
				$terms           = get_the_terms( $pid, $tax_slug );
				$ubicacion       = ( is_array( $terms ) && ! empty( $terms ) ) ? (string) $terms[0]->name : '';
				$thumb_url       = (string) get_the_post_thumbnail_url( $pid, 'large' );

				$gallery_urls = [];
				if ( '' !== $thumb_url ) {
					$gallery_urls[] = $thumb_url;
				}
				if ( '' !== $galeria_raw ) {
					$gal_ids = array_filter( array_map( 'absint', explode( ',', $galeria_raw ) ) );
					foreach ( $gal_ids as $gid ) {
						$gurl = (string) wp_get_attachment_image_url( $gid, 'large' );
						if ( '' !== $gurl && ! in_array( $gurl, $gallery_urls, true ) ) {
							$gallery_urls[] = $gurl;
						}
					}
				}

				$use_internal = ( 0 === stripos( $mostrar_interna, 'Sí' ) || 0 === stripos( $mostrar_interna, 'Si' ) );
				$interest_url = '' !== $enlace_externo ? $enlace_externo : $fallback_url;
				$interest_ext = ( 0 === strpos( $interest_url, 'http' ) && false === strpos( $interest_url, (string) home_url() ) ) || ( '' === $enlace_externo && $fallback_ext );

				if ( $use_internal ) {
					$target_url = (string) get_permalink();
					$is_ext     = false;
				} else {
					$target_url = $interest_url;
					$is_ext     = $interest_ext;
				}

				if ( '' !== $ubicacion ) {
					$cities[ $ubicacion ] = $ubicacion;
				}
				if ( '' !== $modalidad ) {
					$modalities[ $modalidad ] = $modalidad;
				}
				if ( $is_oficinas && '' !== $area ) {
					$areas[ $area ] = $area;
				}
				if ( $is_oficinas && '' !== $capacidad ) {
					$capacities[ $capacidad ] = $capacidad;
				}

				$features = array_values(
					array_filter(
						array_map( 'trim', preg_split( '/\r\n|\r|\n/', $caract ) ?: [] )
					)
				);

				$items[] = [
					'id'           => $pid,
					'title'        => get_the_title(),
					'permalink'    => $target_url,
					'is_ext'       => $is_ext,
					'use_internal' => $use_internal,
					'interest_url' => $interest_url,
					'interest_ext' => $interest_ext,
					'gallery'      => $gallery_urls,
					'thumb'        => $thumb_url,
					'estado'       => '' !== $estado ? $estado : 'Disponible',
					'modalidad'    => $modalidad,
					'features'     => $features,
					'area'         => $area,
					'capacidad'    => $capacidad,
					'coords'       => $coords,
					'ubicacion'    => $ubicacion,
				];
			}
			wp_reset_postdata();
		}

		$allowed_html = [
			'strong' => [],
			'b'      => [],
			'br'     => [],
			'span'   => [ 'class' => [] ],
		];

		$area_svg  = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>';
		$chair_svg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 11V6a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v5"/><path d="M5 11h14v4H5z"/><path d="M12 15v5"/><path d="M8 20h8"/></svg>';
		$pin_svg   = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>';
		$arrow_svg = '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 8h10"/><path d="M9 4l4 4-4 4"/></svg>';
		$caret_svg = '<svg class="zfb-port-filter-caret" viewBox="0 0 10 6" fill="currentColor" aria-hidden="true"><path d="M0 0.5L5 5.5L10 0.5H0Z"/></svg>';
		$uid       = 'zfb-port-' . $this->get_id();
		?>
		<section
			class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"
			data-coords="<?php echo esc_attr( wp_json_encode( $coords_map ) ?: '{}' ); ?>"
			data-geojson="<?php echo esc_url( ZFB_MODULES_URL . 'assets/data/americas.geojson' ); ?>"
			data-geojson-col="<?php echo esc_url( ZFB_MODULES_URL . 'assets/data/colombia-departamentos.geojson' ); ?>"
			data-geojson-mun="<?php echo esc_url( ZFB_MODULES_URL . 'assets/data/colombia-municipios.geojson' ); ?>"
		>
			<div class="zfb-port-wrap">
				<?php if ( '' !== $heading || '' !== $intro ) : ?>
					<header class="zfb-port-header">
						<?php if ( '' !== $heading ) : ?>
							<<?php echo esc_html( $heading_tag ); ?> class="zfb-port-heading">
								<?php echo wp_kses( $heading, $allowed_html ); ?>
							</<?php echo esc_html( $heading_tag ); ?>>
						<?php endif; ?>

						<?php if ( '' !== $intro ) : ?>
							<p class="zfb-port-intro"><?php echo wp_kses( nl2br( $intro ), $allowed_html ); ?></p>
						<?php endif; ?>
					</header>
				<?php endif; ?>

				<?php if ( $show_map ) : ?>
					<div class="zfb-port-map-box">
						<div class="zfb-port-map" aria-label="<?php esc_attr_e( 'Mapa de ubicaciones de bodegas en Colombia', 'zfb-modules' ); ?>"></div>
						<button type="button" class="zfb-port-map-reset" data-map-reset aria-label="<?php esc_attr_e( 'Ver todo Colombia', 'zfb-modules' ); ?>">
							← <?php esc_html_e( 'Ver todo Colombia', 'zfb-modules' ); ?>
						</button>
						<div class="zfb-port-map-zoom">
							<button type="button" data-zoom="in" aria-label="<?php esc_attr_e( 'Acercar mapa', 'zfb-modules' ); ?>">+</button>
							<button type="button" data-zoom="out" aria-label="<?php esc_attr_e( 'Alejar mapa', 'zfb-modules' ); ?>">−</button>
						</div>
						<div class="zfb-port-map-caption" aria-hidden="true">
							<span class="zfb-port-map-scale">100 km</span>
							<?php if ( '' !== $map_note ) : ?>
								<span class="zfb-port-map-note"><?php echo esc_html( $map_note ); ?></span>
							<?php endif; ?>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( $show_filters ) : ?>
					<div class="zfb-port-filters">
						<button type="button" class="zfb-port-filter-toggle" aria-expanded="false">
							<span><?php echo esc_html( $filter_heading ); ?></span>
							<?php echo $caret_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</button>

						<div class="zfb-port-filter-controls<?php echo $is_oficinas ? ' zfb-port-filter-controls--4' : ''; ?>">
							<div class="zfb-port-field">
								<label for="<?php echo esc_attr( $uid ); ?>-city"><?php esc_html_e( 'Ciudad', 'zfb-modules' ); ?></label>
								<select id="<?php echo esc_attr( $uid ); ?>-city" class="zfb-port-select" data-filter="city">
									<option value=""><?php esc_html_e( 'Seleccione una opción', 'zfb-modules' ); ?></option>
									<?php foreach ( $cities as $city ) : ?>
										<option value="<?php echo esc_attr( $city ); ?>"><?php echo esc_html( $city ); ?></option>
									<?php endforeach; ?>
								</select>
							</div>

							<div class="zfb-port-field">
								<label for="<?php echo esc_attr( $uid ); ?>-mod"><?php esc_html_e( 'Tipo de operación', 'zfb-modules' ); ?></label>
								<select id="<?php echo esc_attr( $uid ); ?>-mod" class="zfb-port-select" data-filter="modality">
									<option value=""><?php esc_html_e( 'Seleccione una opción', 'zfb-modules' ); ?></option>
									<?php foreach ( $modalities as $mod ) : ?>
										<option value="<?php echo esc_attr( $mod ); ?>"><?php echo esc_html( $mod ); ?></option>
									<?php endforeach; ?>
								</select>
							</div>

							<?php if ( $is_oficinas ) : ?>
								<div class="zfb-port-field">
									<label for="<?php echo esc_attr( $uid ); ?>-area"><?php esc_html_e( 'Metraje', 'zfb-modules' ); ?></label>
									<select id="<?php echo esc_attr( $uid ); ?>-area" class="zfb-port-select" data-filter="area">
										<option value=""><?php esc_html_e( 'Seleccione', 'zfb-modules' ); ?></option>
										<?php foreach ( $areas as $ar ) : ?>
											<option value="<?php echo esc_attr( $ar ); ?>"><?php echo esc_html( $ar ); ?></option>
										<?php endforeach; ?>
									</select>
								</div>

								<div class="zfb-port-field">
									<label for="<?php echo esc_attr( $uid ); ?>-cap"><?php esc_html_e( 'Puestos de trabajo', 'zfb-modules' ); ?></label>
									<select id="<?php echo esc_attr( $uid ); ?>-cap" class="zfb-port-select" data-filter="capacity">
										<option value=""><?php esc_html_e( 'Seleccione', 'zfb-modules' ); ?></option>
										<?php foreach ( $capacities as $cp ) : ?>
											<option value="<?php echo esc_attr( $cp ); ?>"><?php echo esc_html( $cp ); ?></option>
										<?php endforeach; ?>
									</select>
								</div>
							<?php endif; ?>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $items ) ) : ?>
					<div class="zfb-port-grid">
						<?php foreach ( $items as $item ) : ?>
							<?php
							$status_slug = sanitize_title( $item['estado'] );
							$card_dom_id = $uid . '-card-' . $item['id'];
							$link_attr   = ! empty( $item['is_ext'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
							$trigger_cls = empty( $item['use_internal'] ) ? ' zfb-port-modal-trigger' : '';
							$modal_data  = wp_json_encode(
								[
									'title'        => $item['title'],
									'estado'       => $item['estado'],
									'statusSlug'   => $status_slug,
									'modalidad'    => $item['modalidad'],
									'features'     => $item['features'],
									'area'         => $item['area'],
									'capacidad'    => $item['capacidad'],
									'ubicacion'    => $item['ubicacion'],
									'gallery'      => $item['gallery'],
									'interestUrl'  => $item['interest_url'],
									'interestExt'  => ! empty( $item['interest_ext'] ),
								],
								JSON_UNESCAPED_UNICODE
							);
							?>
							<article
								id="<?php echo esc_attr( $card_dom_id ); ?>"
								class="zfb-port-card"
								data-card-id="<?php echo esc_attr( $card_dom_id ); ?>"
								data-city="<?php echo esc_attr( $item['ubicacion'] ); ?>"
								data-modality="<?php echo esc_attr( $item['modalidad'] ); ?>"
								data-area="<?php echo esc_attr( $item['area'] ); ?>"
								data-capacity="<?php echo esc_attr( $item['capacidad'] ); ?>"
								data-title="<?php echo esc_attr( $item['title'] ); ?>"
								data-url="<?php echo esc_url( $item['permalink'] ); ?>"
								data-latlng="<?php echo esc_attr( $item['coords'] ); ?>"
								data-modal-item="<?php echo esc_attr( $modal_data ?: '{}' ); ?>"
							>
								<div class="zfb-port-media">
									<a class="<?php echo esc_attr( trim( $trigger_cls ) ); ?>" href="<?php echo esc_url( $item['permalink'] ); ?>"<?php echo $link_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-label="<?php echo esc_attr( $item['title'] ); ?>">
										<?php if ( '' !== $item['thumb'] ) : ?>
											<img
												class="zfb-port-img"
												src="<?php echo esc_url( $item['thumb'] ); ?>"
												alt="<?php echo esc_attr( $item['title'] . ( '' !== $item['ubicacion'] ? ' — ' . $item['ubicacion'] : '' ) ); ?>"
												loading="lazy"
												decoding="async"
											/>
										<?php endif; ?>
									</a>
								</div>

								<div class="zfb-port-meta-top">
									<span class="zfb-port-status zfb-port-status--<?php echo esc_attr( $status_slug ); ?>">
										<span class="zfb-port-status-dot" aria-hidden="true"></span>
										<span><?php echo esc_html( $item['estado'] ); ?></span>
									</span>

									<?php if ( '' !== $item['modalidad'] ) : ?>
										<span class="zfb-port-modality"><?php echo esc_html( $item['modalidad'] ); ?></span>
									<?php endif; ?>
								</div>

								<h3 class="zfb-port-card-title">
									<a class="<?php echo esc_attr( trim( $trigger_cls ) ); ?>" href="<?php echo esc_url( $item['permalink'] ); ?>"<?php echo $link_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $item['title'] ); ?></a>
								</h3>

								<?php if ( ! empty( $item['features'] ) ) : ?>
									<ul class="zfb-port-features">
										<?php foreach ( $item['features'] as $feat ) : ?>
											<li><?php echo esc_html( $feat ); ?></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>

								<div class="zfb-port-specs">
									<?php if ( '' !== $item['area'] ) : ?>
										<div class="zfb-port-spec">
											<?php echo $area_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<span><?php echo esc_html( $item['area'] ); ?></span>
										</div>
									<?php endif; ?>

									<?php if ( '' !== $item['capacidad'] ) : ?>
										<div class="zfb-port-spec">
											<?php echo $chair_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<span><?php echo esc_html( $item['capacidad'] ); ?></span>
										</div>
									<?php endif; ?>

									<?php if ( '' !== $item['ubicacion'] ) : ?>
										<div class="zfb-port-spec">
											<?php echo $pin_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<span><?php echo esc_html( $item['ubicacion'] ); ?></span>
										</div>
									<?php endif; ?>
								</div>

								<a class="zfb-port-cta<?php echo esc_attr( $trigger_cls ); ?>" href="<?php echo esc_url( $item['permalink'] ); ?>"<?php echo $link_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
									<span class="zfb-port-cta-circle" aria-hidden="true"><?php echo $arrow_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									<span class="zfb-port-cta-roll" data-text="<?php echo esc_attr( $cta_label ); ?>">
										<span class="zfb-port-cta-roll-inner"><?php echo esc_html( $cta_label ); ?></span>
									</span>
								</a>
							</article>
						<?php endforeach; ?>
					</div>

					<p class="zfb-port-empty"><?php esc_html_e( 'No se encontraron bodegas con los filtros seleccionados.', 'zfb-modules' ); ?></p>
				<?php else : ?>
					<p class="zfb-port-empty is-visible"><?php esc_html_e( 'Aún no hay bodegas publicadas en el portafolio.', 'zfb-modules' ); ?></p>
				<?php endif; ?>
			</div>

			<div class="zfb-port-modal" aria-hidden="true" role="dialog" aria-modal="true">
				<div class="zfb-port-modal-backdrop" data-modal-close></div>
				<div class="zfb-port-modal-panel">
					<div class="zfb-port-modal-top">
						<span class="zfb-port-status" data-m-status>
							<span class="zfb-port-status-dot" aria-hidden="true"></span>
							<span data-m-status-text>Disponible</span>
						</span>
						<button type="button" class="zfb-port-modal-close" data-modal-close aria-label="<?php esc_attr_e( 'Cerrar', 'zfb-modules' ); ?>">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6L6 18"/><path d="M6 6l12 12"/></svg>
						</button>
					</div>

					<div class="zfb-port-modal-head">
						<div class="zfb-port-modal-head-info">
							<h3 class="zfb-port-modal-title" data-m-title></h3>
							<ul class="zfb-port-features zfb-port-modal-features" data-m-features></ul>
						</div>
						<div class="zfb-port-modal-nav" data-m-nav>
							<button type="button" class="zfb-port-modal-arrow" data-m-prev aria-label="<?php esc_attr_e( 'Foto anterior', 'zfb-modules' ); ?>">
								<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M13 8H3"/><path d="M7 4L3 8l4 4"/></svg>
							</button>
							<button type="button" class="zfb-port-modal-arrow" data-m-next aria-label="<?php esc_attr_e( 'Siguiente foto', 'zfb-modules' ); ?>">
								<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8h10"/><path d="M9 4l4 4-4 4"/></svg>
							</button>
						</div>
					</div>

					<div class="zfb-port-modal-gallery">
						<div class="zfb-port-modal-media">
							<img class="zfb-port-modal-img" data-m-img src="" alt="" />
						</div>
						<div class="zfb-port-modal-progress" data-m-progress>
							<span class="zfb-port-modal-counter" data-m-counter>01 / 01</span>
							<div class="zfb-port-modal-segs" data-m-segs></div>
						</div>
					</div>

					<div class="zfb-port-modal-specs">
						<div class="zfb-port-spec">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21V9l9-6 9 6v12"/><path d="M9 21v-6h6v6"/></svg>
							<span><?php echo esc_html( $type_label ); ?></span>
						</div>
						<div class="zfb-port-spec" data-m-mod-wrap>
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="13" y2="17"/></svg>
							<span data-m-modality></span>
						</div>
						<div class="zfb-port-spec" data-m-area-wrap>
							<?php echo $area_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span data-m-area></span>
						</div>
						<div class="zfb-port-spec" data-m-cap-wrap>
							<?php echo $chair_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span data-m-cap></span>
						</div>
						<div class="zfb-port-spec" data-m-city-wrap>
							<?php echo $pin_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span data-m-city></span>
						</div>
					</div>

					<div class="zfb-port-modal-actions">
						<a class="zfb-port-modal-btn" data-m-btn href="#">
							<span class="zfb-port-modal-btn-roll" data-text="<?php echo esc_attr( $modal_cta_label ); ?>">
								<span class="zfb-port-modal-btn-roll-inner"><?php echo esc_html( $modal_cta_label ); ?></span>
							</span>
							<span class="zfb-port-modal-btn-icon" aria-hidden="true"><?php echo $arrow_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						</a>
					</div>
				</div>
			</div>
		</section>
		<?php
	}
}
