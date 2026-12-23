<?php
/**
 * Widget Elementor: ZFB Ecosistema (Acordeón interactivo con temporizador).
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

class ZFB_Ecosystem_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_ecosystem';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Ecosistema', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-accordion';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'ecosistema', 'unidades', 'acordeon', 'tarjetas', 'zona franca' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-ecosystem' ];
	}

	public function get_script_depends(): array {
		return [ 'zfb-ecosystem' ];
	}

	private function get_unit_palette(): array {
		return [
			'consultoria'  => '#EC6608',
			'operador'     => '#2B3B54',
			'inmobiliario' => '#006937',
			'digital'      => '#007699',
			'proyectos'    => '#8A7B47',
		];
	}

	private function hex_to_rgb_string( string $hex ): string {
		$hex = ltrim( trim( $hex ), '#' );
		if ( 3 === strlen( $hex ) ) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}
		if ( 6 !== strlen( $hex ) || ! ctype_xdigit( $hex ) ) {
			return '0, 105, 55';
		}
		return sprintf(
			'%d, %d, %d',
			hexdec( substr( $hex, 0, 2 ) ),
			hexdec( substr( $hex, 2, 2 ) ),
			hexdec( substr( $hex, 4, 2 ) )
		);
	}

	protected function register_controls(): void {
		/* =====================================================================
		   CONTENIDO 1: ENCABEZADO
		   ===================================================================== */
		$this->start_controls_section(
			'section_header',
			[
				'label' => esc_html__( 'Encabezado', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'heading',
			[
				'label'       => esc_html__( 'Título (soporta <strong> para negrita)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 3,
				'default'     => 'Experiencia de más de 30 años <strong>ofreciendo</strong> servicios integrales para el desarrollo y expansión de su empresa',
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
			'subtitle',
			[
				'label'       => esc_html__( 'Subtítulo', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => 'Seleccione la necesidad de su negocio para conocer más información',
				'label_block' => true,
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 2: TARJETAS DE UNIDADES (REPEATER)
		   ===================================================================== */
		$this->start_controls_section(
			'section_cards',
			[
				'label' => esc_html__( 'Tarjetas de Ecosistema', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'unit_theme',
			[
				'label'   => esc_html__( 'Color de Unidad de Negocio', 'zfb-modules' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'consultoria',
				'options' => [
					'consultoria'  => esc_html__( 'Consultoría (Naranja #EC6608)', 'zfb-modules' ),
					'operador'     => esc_html__( 'Usuario Operador (Azul marino #2B3B54)', 'zfb-modules' ),
					'inmobiliario' => esc_html__( 'Gestor Inmobiliario (Verde ZF #006937)', 'zfb-modules' ),
					'digital'      => esc_html__( 'Infraestructura Digital (Cyan #007699)', 'zfb-modules' ),
					'proyectos'    => esc_html__( 'Gerencia de Proyectos (Oliva #8A7B47)', 'zfb-modules' ),
				],
			]
		);

		$repeater->add_control(
			'custom_color',
			[
				'label'       => esc_html__( 'Color personalizado (opcional)', 'zfb-modules' ),
				'description' => esc_html__( 'Si eliges un color aquí, reemplaza el color y degradado de la unidad.', 'zfb-modules' ),
				'type'        => Controls_Manager::COLOR,
			]
		);

		$repeater->add_control(
			'image',
			[
				'label'   => esc_html__( 'Imagen de fondo', 'zfb-modules' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic'     => [ 'active' => true ],
				'default' => [ 'url' => '' ],
			]
		);

		$repeater->add_control(
			'title',
			[
				'label'       => esc_html__( 'Título de la tarjeta', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => esc_html__( 'Consultoría', 'zfb-modules' ),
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
			'stat_1_value',
			[
				'label' => esc_html__( 'Estadística 1: Cifra', 'zfb-modules' ),
				'type'  => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
			]
		);

		$repeater->add_control(
			'stat_1_label',
			[
				'label' => esc_html__( 'Estadística 1: Etiqueta', 'zfb-modules' ),
				'type'  => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
			]
		);

		$repeater->add_control(
			'stat_2_value',
			[
				'label' => esc_html__( 'Estadística 2: Cifra', 'zfb-modules' ),
				'type'  => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
			]
		);

		$repeater->add_control(
			'stat_2_label',
			[
				'label' => esc_html__( 'Estadística 2: Etiqueta', 'zfb-modules' ),
				'type'  => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
			]
		);

		$repeater->add_control(
			'btn_label',
			[
				'label'   => esc_html__( 'Texto del botón', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default' => esc_html__( 'Conocer más', 'zfb-modules' ),
			]
		);

		$repeater->add_control(
			'btn_url',
			[
				'label'   => esc_html__( 'Enlace del botón', 'zfb-modules' ),
				'type'    => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'default' => [ 'url' => '#' ],
			]
		);

		$this->add_control(
			'cards',
			[
				'label'       => esc_html__( 'Unidades de negocio', 'zfb-modules' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => [
					[
						'unit_theme'   => 'consultoria',
						'image'        => \ZFB_Modules\Plugin::get_default_media( 'eco-consultoria.webp' ),
						'title'        => 'Consultoría',
						'description'  => 'Consultoría especializada en legal y compliance, comercio exterior, zona franca, tributario y cambiario e internacionalización, facilitando la competitividad empresarial.',
						'stat_1_value' => '200',
						'stat_1_label' => 'proyectos ejecutados',
						'stat_2_value' => '30',
						'stat_2_label' => 'años de experiencia',
						'btn_label'    => 'Conocer más',
						'btn_url'      => [ 'url' => '#' ],
					],
					[
						'unit_theme'   => 'operador',
						'image'        => \ZFB_Modules\Plugin::get_default_media( 'eco-operador.webp' ),
						'title'        => 'Usuario Operador',
						'description'  => 'Administra y opera zonas francas, garantizando cumplimiento normativo y contribuyendo al crecimiento operacional.',
						'stat_1_value' => '400',
						'stat_1_label' => 'empresas instaladas',
						'stat_2_value' => '1.000',
						'stat_2_label' => 'camiones ingreso diario',
						'btn_label'    => 'Conocer más',
						'btn_url'      => [ 'url' => '#' ],
					],
					[
						'unit_theme'   => 'inmobiliario',
						'image'        => \ZFB_Modules\Plugin::get_default_media( 'eco-inmobiliario.webp' ),
						'title'        => 'Gestor inmobiliario',
						'description'  => 'Soluciones inmobiliarias industriales, logísticas y tecnológicas, adaptadas a las necesidades de expansión, inversión y operación del negocio.',
						'stat_1_value' => '130.000m²',
						'stat_1_label' => 'en bodegas',
						'stat_2_value' => '30.000m²',
						'stat_2_label' => 'en oficinas',
						'btn_label'    => 'Conocer más',
						'btn_url'      => [ 'url' => '#' ],
					],
					[
						'unit_theme'   => 'digital',
						'image'        => \ZFB_Modules\Plugin::get_default_media( 'eco-digital.webp' ),
						'title'        => 'Infraestructura Digital',
						'description'  => 'Soluciones de infraestructura tecnológica, especializadas en crecimiento digital para almacenamiento y procesamiento de datos tipo borde, nube e incluso cargas de IA.',
						'stat_1_value' => '9.000m²',
						'stat_1_label' => 'en Data Centers',
						'stat_2_value' => '2.000 m²',
						'stat_2_label' => 'área blanca',
						'btn_label'    => 'Conocer más',
						'btn_url'      => [ 'url' => '#' ],
					],
					[
						'unit_theme'   => 'proyectos',
						'image'        => \ZFB_Modules\Plugin::get_default_media( 'eco-proyectos.webp' ),
						'title'        => 'Gerencia de proyectos y construcción',
						'description'  => 'Gestión integral de proyectos desde su planeación y estructuración hasta su construcción y entrega, bajo estándares de calidad, eficiencia y sostenibilidad.',
						'stat_1_value' => '31',
						'stat_1_label' => 'proyectos ejecutados',
						'stat_2_value' => '274.000 m²',
						'stat_2_label' => 'construidos',
						'btn_label'    => 'Conocer más',
						'btn_url'      => [ 'url' => '#' ],
					],
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 3: TEMPORIZADOR Y ANIMACIÓN
		   ===================================================================== */
		$this->start_controls_section(
			'section_timer',
			[
				'label' => esc_html__( 'Temporizador y animación', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'autoplay',
			[
				'label'        => esc_html__( 'Cambio automático (Escritorio)', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'autoplay_mobile',
			[
				'label'        => esc_html__( 'Cambio automático en móvil', 'zfb-modules' ),
				'description'  => esc_html__( 'Desactivado por defecto para mejor lectura táctil. Las tarjetas siempre se abren al tocar.', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => [ 'autoplay' => 'yes' ],
			]
		);

		$this->add_control(
			'autoplay_duration',
			[
				'label'      => esc_html__( 'Duración del temporizador (segundos)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 's' ],
				'range'      => [
					's' => [ 'min' => 2, 'max' => 20, 'step' => 0.5 ],
				],
				'default'    => [ 'unit' => 's', 'size' => 6 ],
				'condition'  => [ 'autoplay' => 'yes' ],
			]
		);

		$this->add_control(
			'pause_on_hover',
			[
				'label'        => esc_html__( 'Pausar al pasar el mouse', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [ 'autoplay' => 'yes' ],
			]
		);

		$this->add_control(
			'transition_speed',
			[
				'label'      => esc_html__( 'Velocidad de transición entre tarjetas (ms)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [
					'ms' => [ 'min' => 250, 'max' => 1500, 'step' => 50 ],
				],
				'default'    => [ 'unit' => 'ms', 'size' => 700 ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-eco-stage' => '--zfb-eco-transition: {{SIZE}}ms;',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 1: CONTENEDOR Y MÁRGENES
		   ===================================================================== */
		$this->start_controls_section(
			'style_container',
			[
				'label' => esc_html__( 'Contenedor y márgenes', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'zfb_res_reference',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Stage:</b> Desktop <code>34rem</code> · ≥1920px <code>42–60rem</code><br>• <b>Título sección:</b> Móvil <code>1.75rem</code> · Desktop <code>2.5rem</code> · ≥1920px <code>2.625–4rem</code><br>• <b>Título panel:</b> Desktop <code>1.75rem</code> · ≥1920px <code>2–2.85rem</code></div>',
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
					'{{WRAPPER}} .zfb-eco-wrap' => 'padding-inline: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-eco-wrap' => 'padding-inline: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .zfb-eco' => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'stage_height',
			[
				'label'      => esc_html__( 'Altura de tarjetas (Escritorio)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px', 'vh' ],
				'range'      => [
					'rem' => [ 'min' => 24, 'max' => 56, 'step' => 0.5 ],
					'px'  => [ 'min' => 380, 'max' => 900 ],
					'vh'  => [ 'min' => 45, 'max' => 90 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-eco-stage' => '--zfb-eco-height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'card_radius',
			[
				'label'      => esc_html__( 'Radio de borde de tarjeta activa', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0, 'max' => 4, 'step' => 0.25 ],
					'px'  => [ 'min' => 0, 'max' => 64 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-eco-card.is-active' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'progress_color',
			[
				'label'     => esc_html__( 'Color de la línea de progreso', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-eco-progress-bar' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 2: ENCABEZADO
		   ===================================================================== */
		$this->start_controls_section(
			'style_header',
			[
				'label' => esc_html__( 'Encabezado', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'heading_typography',
				'label'    => esc_html__( 'Tipografía del título', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-eco-heading',
			]
		);

		$this->add_responsive_control(
			'heading_color',
			[
				'label'     => esc_html__( 'Color del título', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-eco-heading' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'subtitle_typography',
				'label'    => esc_html__( 'Tipografía del subtítulo', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-eco-subtitle',
			]
		);

		$this->add_responsive_control(
			'subtitle_color',
			[
				'label'     => esc_html__( 'Color del subtítulo', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-eco-subtitle' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 3: TARJETAS Y ESTADÍSTICAS
		   ===================================================================== */
		$this->start_controls_section(
			'style_cards',
			[
				'label' => esc_html__( 'Tarjetas y estadísticas', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'card_title_typography',
				'label'    => esc_html__( 'Tipografía título de tarjeta', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-eco-panel-title',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'card_desc_typography',
				'label'    => esc_html__( 'Tipografía descripción', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-eco-panel-desc',
			]
		);

		$this->add_control(
			'card_desc_color',
			[
				'label'     => esc_html__( 'Color de descripción', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-eco-panel-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'stat_value_typography',
				'label'    => esc_html__( 'Tipografía cifra estadística', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-eco-stat-value',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'stat_label_typography',
				'label'    => esc_html__( 'Tipografía etiqueta estadística', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-eco-stat-label',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'pill_title_typography',
				'label'    => esc_html__( 'Tipografía título píldora colapsada', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-eco-pill-title',
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 4: BOTÓN CTA (ESTÁNDAR UNIVERSAL ZFB)
		   ===================================================================== */
		$this->start_controls_section(
			'style_button',
			[
				'label' => esc_html__( 'Botón de tarjeta', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'btn_typography',
				'label'    => esc_html__( 'Tipografía del botón', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-eco a.zfb-eco-btn',
			]
		);

		$this->start_controls_tabs( 'tabs_btn_colors' );

		$this->start_controls_tab(
			'tab_btn_normal',
			[ 'label' => esc_html__( 'Normal', 'zfb-modules' ) ]
		);

		$this->add_control(
			'btn_color',
			[
				'label'     => esc_html__( 'Color del texto', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-eco a.zfb-eco-btn' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_bg',
			[
				'label'     => esc_html__( 'Color de fondo', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-eco a.zfb-eco-btn' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_border_color',
			[
				'label'     => esc_html__( 'Color de borde', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-eco a.zfb-eco-btn' => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_icon_bg',
			[
				'label'     => esc_html__( 'Fondo círculo ícono', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-eco .zfb-eco-btn-icon' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_icon_color',
			[
				'label'     => esc_html__( 'Color de la flecha', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-eco .zfb-eco-btn-icon' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_btn_hover',
			[ 'label' => esc_html__( 'Hover', 'zfb-modules' ) ]
		);

		$this->add_control(
			'btn_color_hover',
			[
				'label'     => esc_html__( 'Color del texto (Hover)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-eco a.zfb-eco-btn:hover' => 'color: {{VALUE}}; --zfb-btn-hover-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_bg_hover',
			[
				'label'     => esc_html__( 'Color de fondo (Hover)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-eco a.zfb-eco-btn:hover' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_border_hover',
			[
				'label'     => esc_html__( 'Color de borde (Hover)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-eco a.zfb-eco-btn:hover' => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_responsive_control(
			'btn_padding',
			[
				'label'      => esc_html__( 'Padding del botón', 'zfb-modules' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'rem', 'px' ],
				'separator'  => 'before',
				'selectors'  => [
					'{{WRAPPER}} .zfb-eco a.zfb-eco-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'btn_radius',
			[
				'label'      => esc_html__( 'Radio de borde del botón', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'rem' ],
				'range'      => [
					'px'  => [ 'min' => 0, 'max' => 999 ],
					'rem' => [ 'min' => 0, 'max' => 10, 'step' => 0.25 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-eco a.zfb-eco-btn' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'enable_btn_roll',
			[
				'label'        => esc_html__( 'Animación text-roll al hacer hover', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'enable_btn_roll_mobile',
			[
				'label'        => esc_html__( 'Animación text-roll en móvil', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => [ 'enable_btn_roll' => 'yes' ],
			]
		);

		$this->add_control(
			'btn_roll_duration',
			[
				'label'      => esc_html__( 'Velocidad text-roll (ms)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [
					'ms' => [ 'min' => 100, 'max' => 800, 'step' => 25 ],
				],
				'default'    => [ 'unit' => 'ms', 'size' => 700 ],
				'condition'  => [ 'enable_btn_roll' => 'yes' ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-eco a.zfb-eco-btn' => '--zfb-btn-roll-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();
		$cards    = is_array( $settings['cards'] ?? null ) ? $settings['cards'] : [];
		if ( empty( $cards ) ) {
			return;
		}

		$heading        = (string) ( $settings['heading'] ?? '' );
		$heading_tag    = in_array( (string) ( $settings['heading_tag'] ?? 'h2' ), [ 'h1', 'h2', 'h3' ], true ) ? (string) $settings['heading_tag'] : 'h2';
		$subtitle       = (string) ( $settings['subtitle'] ?? '' );
		$autoplay       = 'yes' === ( $settings['autoplay'] ?? 'yes' );
		$autoplay_mob   = 'yes' === ( $settings['autoplay_mobile'] ?? '' );
		$duration_sec   = isset( $settings['autoplay_duration']['size'] ) ? max( 2, (float) $settings['autoplay_duration']['size'] ) : 6;
		$duration_ms    = (int) round( $duration_sec * 1000 );
		$pause_hover    = 'yes' === ( $settings['pause_on_hover'] ?? 'yes' );
		$enable_roll    = 'yes' === ( $settings['enable_btn_roll'] ?? 'yes' );
		$enable_roll_mb = 'yes' === ( $settings['enable_btn_roll_mobile'] ?? '' );

		$palette        = $this->get_unit_palette();
		$default_images = [
			'consultoria'  => ZFB_MODULES_URL . 'assets/img/eco-consultoria.webp',
			'operador'     => ZFB_MODULES_URL . 'assets/img/eco-operador.webp',
			'inmobiliario' => ZFB_MODULES_URL . 'assets/img/eco-inmobiliario.webp',
			'digital'      => ZFB_MODULES_URL . 'assets/img/eco-digital.webp',
			'proyectos'    => ZFB_MODULES_URL . 'assets/img/eco-proyectos.webp',
		];

		$stage_classes = 'zfb-eco-stage';
		if ( ! $enable_roll ) {
			$stage_classes .= ' is-no-roll';
		}
		if ( ! $enable_roll_mb ) {
			$stage_classes .= ' is-no-roll-mobile';
		}
		if ( ! $autoplay ) {
			$stage_classes .= ' is-no-autoplay';
		}
		if ( ! $autoplay_mob ) {
			$stage_classes .= ' is-no-autoplay-mobile';
		}

		$allowed_heading_html = [
			'strong' => [],
			'b'      => [],
			'br'     => [],
			'span'   => [ 'class' => [] ],
		];
		?>
		<section class="zfb-module zfb-eco">
			<div class="zfb-eco-wrap">
				<?php if ( '' !== $heading || '' !== $subtitle ) : ?>
					<header class="zfb-eco-header">
						<?php if ( '' !== $heading ) : ?>
							<<?php echo esc_html( $heading_tag ); ?> class="zfb-eco-heading">
								<?php echo wp_kses( $heading, $allowed_heading_html ); ?>
							</<?php echo esc_html( $heading_tag ); ?>>
						<?php endif; ?>

						<?php if ( '' !== $subtitle ) : ?>
							<p class="zfb-eco-subtitle"><?php echo esc_html( $subtitle ); ?></p>
						<?php endif; ?>
					</header>
				<?php endif; ?>

				<div
					class="<?php echo esc_attr( $stage_classes ); ?>"
					data-zfb-ecosystem
					data-autoplay="<?php echo $autoplay ? '1' : '0'; ?>"
					data-autoplay-mobile="<?php echo $autoplay_mob ? '1' : '0'; ?>"
					data-duration="<?php echo esc_attr( (string) $duration_ms ); ?>"
					data-pause-hover="<?php echo $pause_hover ? '1' : '0'; ?>"
					style="--zfb-eco-duration: <?php echo esc_attr( (string) $duration_ms ); ?>ms;"
				>
					<?php
					foreach ( $cards as $index => $card ) :
						$unit       = isset( $card['unit_theme'], $palette[ $card['unit_theme'] ] ) ? (string) $card['unit_theme'] : 'consultoria';
						$accent_hex = ! empty( $card['custom_color'] ) ? (string) $card['custom_color'] : $palette[ $unit ];
						$accent_rgb = $this->hex_to_rgb_string( $accent_hex );
						$img_url    = ! empty( $card['image']['url'] ) ? (string) $card['image']['url'] : ( $default_images[ $unit ] ?? $default_images['consultoria'] );
						$title      = (string) ( $card['title'] ?? '' );
						$desc       = (string) ( $card['description'] ?? '' );
						$s1_val     = (string) ( $card['stat_1_value'] ?? '' );
						$s1_lbl     = (string) ( $card['stat_1_label'] ?? '' );
						$s2_val     = (string) ( $card['stat_2_value'] ?? '' );
						$s2_lbl     = (string) ( $card['stat_2_label'] ?? '' );
						$btn_label  = (string) ( $card['btn_label'] ?? '' );
						$btn_url    = ! empty( $card['btn_url']['url'] ) ? (string) $card['btn_url']['url'] : '#';
						$btn_target = ! empty( $card['btn_url']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
						$is_active  = ( 0 === $index );
						?>
						<article
							class="zfb-eco-card<?php echo $is_active ? ' is-active' : ''; ?>"
							data-eco-index="<?php echo esc_attr( (string) $index ); ?>"
							style="--zfb-eco-accent: <?php echo esc_attr( $accent_hex ); ?>; --zfb-eco-accent-rgb: <?php echo esc_attr( $accent_rgb ); ?>;"
						>
							<img
								class="zfb-eco-bg"
								src="<?php echo esc_url( $img_url ); ?>"
								alt="<?php echo esc_attr( $title ); ?>"
								loading="lazy"
								decoding="async"
							/>
							<div class="zfb-eco-gradient" aria-hidden="true"></div>

							<button
								type="button"
								class="zfb-eco-trigger"
								aria-expanded="<?php echo $is_active ? 'true' : 'false'; ?>"
								aria-label="<?php echo esc_attr( $title ); ?>"
							>
								<span class="zfb-eco-pill-plus" aria-hidden="true">
									<svg width="16" height="16" viewBox="0 0 16 16" fill="none">
										<path d="M8 3.25V12.75M3.25 8H12.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
									</svg>
								</span>
								<span class="zfb-eco-pill-title"><?php echo esc_html( $title ); ?></span>
							</button>

							<div class="zfb-eco-expanded">
								<?php if ( '' !== $s1_val || '' !== $s2_val ) : ?>
									<div class="zfb-eco-stats">
										<?php if ( '' !== $s1_val ) : ?>
											<div class="zfb-eco-stat">
												<span class="zfb-eco-stat-value"><?php echo esc_html( $s1_val ); ?></span>
												<?php if ( '' !== $s1_lbl ) : ?>
													<span class="zfb-eco-stat-label"><?php echo esc_html( $s1_lbl ); ?></span>
												<?php endif; ?>
											</div>
										<?php endif; ?>

										<?php if ( '' !== $s2_val ) : ?>
											<div class="zfb-eco-stat">
												<span class="zfb-eco-stat-value"><?php echo esc_html( $s2_val ); ?></span>
												<?php if ( '' !== $s2_lbl ) : ?>
													<span class="zfb-eco-stat-label"><?php echo esc_html( $s2_lbl ); ?></span>
												<?php endif; ?>
											</div>
										<?php endif; ?>
									</div>
								<?php endif; ?>

								<div class="zfb-eco-panel">
									<?php if ( '' !== $title ) : ?>
										<h3 class="zfb-eco-panel-title"><?php echo esc_html( $title ); ?></h3>
									<?php endif; ?>

									<?php if ( '' !== $desc ) : ?>
										<p class="zfb-eco-panel-desc"><?php echo esc_html( $desc ); ?></p>
									<?php endif; ?>

									<?php if ( '' !== $btn_label ) : ?>
										<a class="zfb-eco-btn" href="<?php echo esc_url( $btn_url ); ?>"<?php echo $btn_target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
											<span class="zfb-eco-btn-roll" data-text="<?php echo esc_attr( $btn_label ); ?>">
												<span class="zfb-eco-btn-roll-inner"><?php echo esc_html( $btn_label ); ?></span>
											</span>
											<span class="zfb-eco-btn-icon" aria-hidden="true">
												<svg width="16" height="16" viewBox="0 0 16 16" fill="none">
													<path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
												</svg>
											</span>
										</a>
									<?php endif; ?>
								</div>

								<div class="zfb-eco-progress" aria-hidden="true">
									<span class="zfb-eco-progress-bar"></span>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	}
}
