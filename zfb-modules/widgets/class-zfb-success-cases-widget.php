<?php
/**
 * Widget Elementor: ZFB Casos de Éxito
 * Conectado dinámicamente al CPT `casos_exito` y filtrable por categoría (`categoria_caso_exito`).
 *
 * @package ZFB_Modules
 */

declare(strict_types=1);

namespace ZFB_Modules\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ZFB_Success_Cases_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_success_cases';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Casos de Éxito', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-post-slider';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'casos', 'exito', 'proyectos', 'bodegas', 'oficinas', 'zona franca' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-success-cases' ];
	}

	public function get_script_depends(): array {
		return [ 'zfb-success-cases' ];
	}

	/**
	 * Devuelve las categorías disponibles en `categoria_caso_exito`.
	 *
	 * @return array<string, string>
	 */
	private function get_category_options(): array {
		$options = [
			'all' => esc_html__( 'Todas las categorías', 'zfb-modules' ),
		];

		$terms = get_terms(
			[
				'taxonomy'   => 'categoria_caso_exito',
				'hide_empty' => false,
			]
		);

		if ( ! is_wp_error( $terms ) && is_array( $terms ) ) {
			foreach ( $terms as $term ) {
				$options[ $term->slug ] = $term->name;
			}
		}

		return $options;
	}

	/**
	 * Devuelve todos los casos de éxito publicados para selección manual.
	 *
	 * @return array<int|string, string>
	 */
	private function get_cases_options(): array {
		$options = [];
		$posts   = get_posts(
			[
				'post_type'      => 'casos_exito',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'orderby'        => [
					'menu_order' => 'ASC',
					'date'       => 'ASC',
				],
			]
		);

		foreach ( $posts as $p ) {
			$sub = trim( (string) get_post_meta( $p->ID, 'caso_subtitulo', true ) );
			$options[ (string) $p->ID ] = '' !== $sub ? sprintf( '%s — %s', $sub, $p->post_title ) : $p->post_title;
		}

		return $options;
	}

	protected function register_controls(): void {
		/* =====================================================================
		   CONTENIDO: ENCABEZADO, FUENTE DINÁMICA Y AUTOPLAY
		   ===================================================================== */
		$this->start_controls_section(
			'section_content',
			[
				'label' => esc_html__( 'Contenido y fuente dinámica', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'category_filter',
			[
				'label'       => esc_html__( 'Categoría de Casos de Éxito', 'zfb-modules' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'all',
				'options'     => $this->get_category_options(),
				'description' => esc_html__( 'Selecciona Bodegas, Oficinas o Todas para cargar dinámicamente los casos desde WordPress.', 'zfb-modules' ),
			]
		);

		$this->add_control(
			'selected_cases',
			[
				'label'       => esc_html__( 'Selección manual de casos (opcional)', 'zfb-modules' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'options'     => $this->get_cases_options(),
				'description' => esc_html__( 'Si eliges uno o varios casos aquí, se mostrarán únicamente esos (ignorando el filtro de categoría).', 'zfb-modules' ),
			]
		);

		$this->add_control(
			'card_style',
			[
				'label'     => esc_html__( 'Estilo de tarjeta', 'zfb-modules' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'style-1',
				'options'   => [
					'style-1' => esc_html__( 'Estilo 1 (Verde oscuro sin botón)', 'zfb-modules' ),
					'style-2' => esc_html__( 'Estilo 2 (Verde oscuro + botón Glass)', 'zfb-modules' ),
					'style-3' => esc_html__( 'Estilo 3 (Tarjeta clara + botón outline)', 'zfb-modules' ),
					'style-4' => esc_html__( 'Estilo 4 (Azul pizarra + botón Glass)', 'zfb-modules' ),
				],
				'separator' => 'before',
			]
		);

		$this->add_control(
			'style2_subtitle',
			[
				'label'       => esc_html__( 'Subtítulo en Estilo 2', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Casos de éxito',
				'condition'   => [
					'card_style' => 'style-2',
				],
				'label_block' => true,
			]
		);

		$this->add_control(
			'style2_prefix_project',
			[
				'label'        => esc_html__( 'Anteponer nombre del proyecto al título', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Sí', 'zfb-modules' ),
				'label_off'    => esc_html__( 'No', 'zfb-modules' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [
					'card_style' => 'style-2',
				],
			]
		);

		$this->add_control(
			'btn_label',
			[
				'label'       => esc_html__( 'Texto del botón (por defecto)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Conozca el proyecto',
				'condition'   => [
					'card_style' => [ 'style-2', 'style-3', 'style-4' ],
				],
				'label_block' => true,
			]
		);

		$this->add_control(
			'hide_btn_mobile',
			[
				'label'        => esc_html__( 'Ocultar botón en móvil', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Sí', 'zfb-modules' ),
				'label_off'    => esc_html__( 'No', 'zfb-modules' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'condition'    => [
					'card_style' => [ 'style-2', 'style-3', 'style-4' ],
				],
			]
		);

		$this->add_control(
			'btn_roll_duration',
			[
				'label'      => esc_html__( 'Velocidad animación botón (ms)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [ 'ms' => [ 'min' => 200, 'max' => 1400, 'step' => 50 ] ],
				'default'    => [ 'unit' => 'ms', 'size' => 700 ],
				'condition'  => [
					'card_style' => [ 'style-2', 'style-3', 'style-4' ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-sc' => '--zfb-sc-btn-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->add_control(
			'heading',
			[
				'label'       => esc_html__( 'Título (soporta <strong> y saltos de línea)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => "Proyectos que <strong>respaldan</strong>\nnuestra experiencia inmobiliaria",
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
				'label'       => esc_html__( 'Descripción introductoria', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => 'Desarrollos industriales, corporativos y digitales que responden a los desafíos de cada operación.',
				'label_block' => true,
			]
		);

		$this->add_control(
			'autoplay',
			[
				'label'        => esc_html__( 'Cambio automático', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Sí', 'zfb-modules' ),
				'label_off'    => esc_html__( 'No', 'zfb-modules' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'autoplay_delay',
			[
				'label'     => esc_html__( 'Tiempo por diapositiva (segundos)', 'zfb-modules' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 2,
				'max'       => 30,
				'step'      => 1,
				'default'   => 6,
				'condition' => [
					'autoplay' => 'yes',
				],
			]
		);

		$this->add_control(
			'pause_on_hover',
			[
				'label'        => esc_html__( 'Pausar al pasar el mouse', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Sí', 'zfb-modules' ),
				'label_off'    => esc_html__( 'No', 'zfb-modules' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [
					'autoplay' => 'yes',
				],
			]
		);

		$this->add_control(
			'transition_effect',
			[
				'label'   => esc_html__( 'Efecto de transición', 'zfb-modules' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'fade',
				'options' => [
					'fade'  => esc_html__( 'Crossfade limpio', 'zfb-modules' ),
					'zoom'  => esc_html__( 'Zoom editorial + crossfade', 'zfb-modules' ),
					'slide' => esc_html__( 'Deslizamiento horizontal suave', 'zfb-modules' ),
				],
			]
		);

		$this->add_control(
			'anim_duration',
			[
				'label'      => esc_html__( 'Velocidad de transición (ms)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [ 'ms' => [ 'min' => 200, 'max' => 1400, 'step' => 50 ] ],
				'default'    => [ 'unit' => 'ms', 'size' => 700 ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-sc' => '--zfb-sc-duration: {{SIZE}}ms;',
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
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Título:</b> Móvil <code>1.75rem</code> · Desktop <code>2.5rem</code> · ≥1920px <code>2.625–4rem</code><br>• <b>Tarjeta activa:</b> Fondo <code>#002E23</code> · Foto PC mín. <code>26rem</code> · ≥1920px <code>28–42rem</code><br>• <b>Animación:</b> <code>700ms</code></div>',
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
					'{{WRAPPER}} .zfb-sc-wrap' => 'padding-inline: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-sc-wrap' => 'max-width: {{SIZE}}{{UNIT}}; margin-inline: auto;',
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
					'{{WRAPPER}} .zfb-sc' => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'section_bg',
			[
				'label'     => esc_html__( 'Fondo de la sección', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-sc' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'accent_color',
			[
				'label'     => esc_html__( 'Color principal (acento global)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-sc' => '--zfb-sc-accent: {{VALUE}};',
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
				'label'     => esc_html__( 'Color del título principal', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-sc-heading' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'heading_typography',
				'label'    => esc_html__( 'Tipografía del título principal', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-sc-heading',
			]
		);

		$this->add_control(
			'intro_color',
			[
				'label'     => esc_html__( 'Color de la introducción', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-sc-intro' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'intro_typography',
				'label'    => esc_html__( 'Tipografía de la introducción', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-sc-intro',
			]
		);

		$this->add_control(
			'card_title_color',
			[
				'label'     => esc_html__( 'Color título del proyecto (tarjeta)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-sc-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'card_title_typography',
				'label'    => esc_html__( 'Tipografía título del proyecto', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-sc-title',
			]
		);

		$this->add_control(
			'card_sub_color',
			[
				'label'     => esc_html__( 'Color subtítulo / cliente (tarjeta)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-sc-subtitle' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'card_sub_typography',
				'label'    => esc_html__( 'Tipografía subtítulo / cliente', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-sc-subtitle',
			]
		);

		$this->add_control(
			'card_desc_color',
			[
				'label'     => esc_html__( 'Color descripción (tarjeta)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-sc-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'card_desc_typography',
				'label'    => esc_html__( 'Tipografía descripción (tarjeta)', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-sc-desc',
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 3: TARJETA DESTACADA E INDICADORES
		   ===================================================================== */
		$this->start_controls_section(
			'style_card_section',
			[
				'label' => esc_html__( 'Tarjeta destacada e indicadores', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'card_bg',
			[
				'label'     => esc_html__( 'Fondo de la tarjeta destacada', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-sc' => '--zfb-sc-card-bg: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'card_radius',
			[
				'label'      => esc_html__( 'Radio de esquinas de la tarjeta', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0, 'max' => 3, 'step' => 0.125 ],
					'px'  => [ 'min' => 0, 'max' => 48 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-sc-card' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'compact_height',
			[
				'label'        => esc_html__( 'Altura compacta (ajustada al contenido)', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Sí', 'zfb-modules' ),
				'label_off'    => esc_html__( 'No', 'zfb-modules' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'description'  => esc_html__( 'Por defecto todas las tarjetas mantienen la misma altura uniforme en Desktop y Widescreen. Activa esto para una altura más compacta.', 'zfb-modules' ),
			]
		);

		$this->add_responsive_control(
			'media_min_height',
			[
				'label'      => esc_html__( 'Altura mínima de la fotografía', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 14, 'max' => 48, 'step' => 0.5 ],
					'px'  => [ 'min' => 220, 'max' => 760, 'step' => 10 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-sc-media' => 'min-height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'metric_bg',
			[
				'label'     => esc_html__( 'Fondo de cajas de indicadores', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-sc-metric' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'metric_val_color',
			[
				'label'     => esc_html__( 'Color del valor indicador', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-sc-metric-val' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'metric_val_typography',
				'label'    => esc_html__( 'Tipografía del valor indicador', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-sc-metric-val',
			]
		);

		$this->add_control(
			'metric_label_color',
			[
				'label'     => esc_html__( 'Color de etiqueta indicador', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-sc-metric-label' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'metric_label_typography',
				'label'    => esc_html__( 'Tipografía etiqueta indicador', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-sc-metric-label',
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 4: LISTA INFERIOR Y FLECHAS
		   ===================================================================== */
		$this->start_controls_section(
			'style_list_nav_section',
			[
				'label' => esc_html__( 'Lista inferior y flechas', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'row_name_color',
			[
				'label'     => esc_html__( 'Color nombre en lista inferior', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-sc-row-name' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'row_name_typography',
				'label'    => esc_html__( 'Tipografía nombre en lista inferior', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-sc-row-name',
			]
		);

		$this->add_control(
			'row_summary_color',
			[
				'label'     => esc_html__( 'Color resumen en lista inferior', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-sc-row-summary' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'row_summary_typography',
				'label'    => esc_html__( 'Tipografía resumen en lista inferior', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-sc-row-summary',
			]
		);

		$this->add_control(
			'row_divider_color',
			[
				'label'     => esc_html__( 'Color de líneas divisoras', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-sc button.zfb-sc-row' => 'border-bottom-color: {{VALUE}} !important;',
				],
			]
		);

		$this->add_responsive_control(
			'arrow_size',
			[
				'label'      => esc_html__( 'Tamaño de botones flecha', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'rem' ],
				'range'      => [
					'px'  => [ 'min' => 32, 'max' => 72 ],
					'rem' => [ 'min' => 2, 'max' => 4.5, 'step' => 0.125 ],
				],
				'separator'  => 'before',
				'selectors'  => [
					'{{WRAPPER}} .zfb-sc button.zfb-sc-arrow' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .zfb-sc-row-icon'            => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'arrow_color',
			[
				'label'     => esc_html__( 'Color de flechas y borde', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-sc button.zfb-sc-arrow' => 'color: {{VALUE}} !important; border-color: {{VALUE}} !important;',
					'{{WRAPPER}} .zfb-sc-row-icon'            => 'color: {{VALUE}}; border-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_bg',
			[
				'label'     => esc_html__( 'Fondo del botón Glass (Estilo 2)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-sc a.zfb-sc-btn' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_color',
			[
				'label'     => esc_html__( 'Color de texto del botón (Estilo 2)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-sc a.zfb-sc-btn' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'btn_typography',
				'label'    => esc_html__( 'Tipografía del botón (Estilo 2)', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-sc a.zfb-sc-btn',
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings        = $this->get_settings_for_display();
		$cat_filter      = (string) ( $settings['category_filter'] ?? 'all' );
		$selected_raw    = is_array( $settings['selected_cases'] ?? null ) ? array_filter( array_map( 'absint', $settings['selected_cases'] ) ) : [];
		$card_style      = in_array( (string) ( $settings['card_style'] ?? 'style-1' ), [ 'style-1', 'style-2', 'style-3', 'style-4' ], true ) ? (string) $settings['card_style'] : 'style-1';
		$style2_subtitle = trim( (string) ( $settings['style2_subtitle'] ?? 'Casos de éxito' ) );
		$style2_prefix   = 'yes' === ( $settings['style2_prefix_project'] ?? 'yes' );
		$btn_label       = trim( (string) ( $settings['btn_label'] ?? 'Conozca el proyecto' ) );
		$hide_btn_mobile = 'yes' === ( $settings['hide_btn_mobile'] ?? 'no' );
		$heading         = trim( (string) ( $settings['heading'] ?? '' ) );
		$heading_tag     = in_array( (string) ( $settings['heading_tag'] ?? 'h2' ), [ 'h1', 'h2', 'h3' ], true ) ? (string) $settings['heading_tag'] : 'h2';
		$intro           = trim( (string) ( $settings['intro'] ?? '' ) );

		$query_args = [
			'post_type'      => 'casos_exito',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
		];

		if ( ! empty( $selected_raw ) ) {
			$query_args['post__in'] = $selected_raw;
			$query_args['orderby']  = 'post__in';
		} else {
			$query_args['orderby'] = [
				'menu_order' => 'ASC',
				'date'       => 'ASC',
			];
			if ( 'all' !== $cat_filter && '' !== $cat_filter ) {
				$query_args['tax_query'] = [
					[
						'taxonomy' => 'categoria_caso_exito',
						'field'    => 'slug',
						'terms'    => $cat_filter,
					],
				];
			}
		}

		$query = new \WP_Query( $query_args );
		$cases = [];

		if ( $query->have_posts() ) {
			while ( $query->have_posts() ) {
				$query->the_post();
				$pid      = get_the_ID();
				$title    = get_the_title();
				$sub      = trim( (string) get_post_meta( $pid, 'caso_subtitulo', true ) );
				$desc     = trim( (string) get_post_meta( $pid, 'caso_descripcion', true ) );
				$summary  = trim( (string) get_post_meta( $pid, 'caso_resumen_corto', true ) );
				$m1_val   = trim( (string) get_post_meta( $pid, 'caso_metrica_1_valor', true ) );
				$m1_lbl   = trim( (string) get_post_meta( $pid, 'caso_metrica_1_etiqueta', true ) );
				$m2_val   = trim( (string) get_post_meta( $pid, 'caso_metrica_2_valor', true ) );
				$m2_lbl   = trim( (string) get_post_meta( $pid, 'caso_metrica_2_etiqueta', true ) );
				$link_url = trim( (string) get_post_meta( $pid, 'caso_enlace', true ) );
				$btn_txt  = trim( (string) get_post_meta( $pid, 'caso_texto_boton', true ) );
				$thumb    = (string) get_the_post_thumbnail_url( $pid, 'large' );

				$metrics = [];
				if ( '' !== $m1_val || '' !== $m1_lbl ) {
					$metrics[] = [
						'val' => $m1_val,
						'lbl' => $m1_lbl,
					];
				}
				if ( '' !== $m2_val || '' !== $m2_lbl ) {
					$metrics[] = [
						'val' => $m2_val,
						'lbl' => $m2_lbl,
					];
				}

				$cases[] = [
					'title'    => $title,
					'sub'      => '' !== $sub ? $sub : $title,
					'desc'     => $desc,
					'summary'  => '' !== $summary ? $summary : $desc,
					'metrics'  => $metrics,
					'link'     => $link_url,
					'btn_text' => $btn_txt,
					'thumb'    => $thumb,
				];
			}
			wp_reset_postdata();
		}

		$total = count( $cases );
		if ( 0 === $total ) {
			return;
		}

		$autoplay     = ( 'yes' === ( $settings['autoplay'] ?? 'no' ) ) && $total > 1;
		$pause_hover  = $autoplay && ( 'yes' === ( $settings['pause_on_hover'] ?? 'yes' ) );
		$effect       = in_array( (string) ( $settings['transition_effect'] ?? 'fade' ), [ 'fade', 'zoom', 'slide' ], true ) ? (string) $settings['transition_effect'] : 'fade';
		$autoplay_sec = max( 2, min( 30, (int) ( $settings['autoplay_delay'] ?? 6 ) ) );
		$autoplay_ms  = $autoplay_sec * 1000;

		$allowed_html = [
			'strong' => [],
			'b'      => [],
			'br'     => [],
			'span'   => [ 'class' => [] ],
		];

		$prev_svg = '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 8H3"/><path d="M7 4L3 8l4 4"/></svg>';
		$next_svg = '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 8h10"/><path d="M9 4l4 4-4 4"/></svg>';
		$diag_svg = '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 11.5L11.5 4.5"/><path d="M6 4.5h5.5V10"/></svg>';
		$section_classes = [ 'zfb-module', 'zfb-sc', 'zfb-sc--fx-' . $effect, 'zfb-sc--' . $card_style ];
		if ( $hide_btn_mobile ) {
			$section_classes[] = 'is-hide-btn-mobile';
		}
		if ( 'yes' === ( $settings['compact_height'] ?? 'no' ) ) {
			$section_classes[] = 'zfb-sc--compact';
		}
		?>
		<section
			class="<?php echo esc_attr( implode( ' ', $section_classes ) ); ?>"
			data-autoplay="<?php echo $autoplay ? '1' : '0'; ?>"
			data-pause-hover="<?php echo $pause_hover ? '1' : '0'; ?>"
			data-autoplay-delay="<?php echo esc_attr( (string) $autoplay_ms ); ?>"
		>
			<div class="zfb-sc-wrap">
				<header class="zfb-sc-header">
					<div class="zfb-sc-header-text">
						<?php if ( '' !== $heading ) : ?>
							<<?php echo esc_html( $heading_tag ); ?> class="zfb-sc-heading">
								<?php echo wp_kses( nl2br( $heading ), $allowed_html ); ?>
							</<?php echo esc_html( $heading_tag ); ?>>
						<?php endif; ?>

						<?php if ( '' !== $intro ) : ?>
							<p class="zfb-sc-intro"><?php echo wp_kses( nl2br( $intro ), $allowed_html ); ?></p>
						<?php endif; ?>
					</div>

					<?php if ( $total > 1 ) : ?>
						<div class="zfb-sc-nav">
							<button type="button" class="zfb-sc-arrow" data-sc-prev aria-label="<?php esc_attr_e( 'Anterior', 'zfb-modules' ); ?>"><?php echo $prev_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
							<button type="button" class="zfb-sc-arrow" data-sc-next aria-label="<?php esc_attr_e( 'Siguiente', 'zfb-modules' ); ?>"><?php echo $next_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
						</div>
					<?php endif; ?>
				</header>

				<div class="zfb-sc-stage">
					<?php foreach ( $cases as $idx => $case ) : ?>
						<?php $is_first = 0 === $idx; ?>
						<article class="zfb-sc-card<?php echo $is_first ? ' is-active is-visible' : ''; ?>">
							<div class="zfb-sc-media">
								<?php if ( '' !== $case['thumb'] ) : ?>
									<img
										class="zfb-sc-img"
										src="<?php echo esc_url( $case['thumb'] ); ?>"
										alt="<?php echo esc_attr( $case['title'] ); ?>"
										loading="lazy"
										decoding="async"
									/>
								<?php endif; ?>
							</div>

							<div class="zfb-sc-body">
								<div class="zfb-sc-copy">
									<?php
									$display_title = $case['title'];
									$display_sub   = $case['sub'];
									if ( 'style-2' === $card_style ) {
										if ( $style2_prefix && '' !== $case['sub'] && $case['sub'] !== $case['title'] ) {
											$display_title = $case['sub'] . ': ' . $case['title'];
										}
										if ( '' !== $style2_subtitle ) {
											$display_sub = $style2_subtitle;
										}
									}
									?>
									<h3 class="zfb-sc-title"><?php echo esc_html( $display_title ); ?></h3>
									<?php if ( '' !== $display_sub ) : ?>
										<p class="zfb-sc-subtitle"><?php echo esc_html( $display_sub ); ?></p>
									<?php endif; ?>
									<?php if ( '' !== $case['desc'] ) : ?>
										<p class="zfb-sc-desc"><?php echo wp_kses( nl2br( $case['desc'] ), $allowed_html ); ?></p>
									<?php endif; ?>
								</div>

								<?php if ( ! empty( $case['metrics'] ) ) : ?>
									<div class="zfb-sc-metrics<?php echo 1 === count( $case['metrics'] ) ? ' is-single' : ''; ?>">
										<?php foreach ( $case['metrics'] as $m ) : ?>
											<div class="zfb-sc-metric">
												<?php if ( '' !== $m['val'] ) : ?>
													<span class="zfb-sc-metric-val"><?php echo esc_html( $m['val'] ); ?></span>
												<?php endif; ?>
												<?php if ( '' !== $m['lbl'] ) : ?>
													<span class="zfb-sc-metric-label"><?php echo esc_html( $m['lbl'] ); ?></span>
												<?php endif; ?>
											</div>
										<?php endforeach; ?>
									</div>
								<?php endif; ?>

								<?php
								$case_btn_label = '' !== $case['btn_text'] ? $case['btn_text'] : $btn_label;
								?>
								<?php if ( in_array( $card_style, [ 'style-2', 'style-3', 'style-4' ], true ) && '' !== $case_btn_label ) : ?>
									<?php $href = '' !== $case['link'] ? $case['link'] : '#'; ?>
									<div class="zfb-sc-cta-wrap">
										<a class="zfb-sc-btn" href="<?php echo esc_url( $href ); ?>">
											<span class="zfb-sc-btn-roll" data-text="<?php echo esc_attr( $case_btn_label ); ?>">
												<span class="zfb-sc-btn-roll-inner"><?php echo esc_html( $case_btn_label ); ?></span>
											</span>
											<span class="zfb-sc-btn-icon" aria-hidden="true"><?php echo $next_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
										</a>
									</div>
								<?php endif; ?>
							</div>
						</article>
					<?php endforeach; ?>
				</div>

				<?php if ( $total > 1 ) : ?>
					<div class="zfb-sc-list">
						<?php foreach ( $cases as $idx => $case ) : ?>
							<button type="button" class="zfb-sc-row<?php echo 0 === $idx ? ' is-active' : ''; ?>" aria-pressed="<?php echo 0 === $idx ? 'true' : 'false'; ?>">
								<span class="zfb-sc-row-main">
									<span class="zfb-sc-row-name"><?php echo esc_html( $case['sub'] ); ?></span>
									<span class="zfb-sc-row-summary"><?php echo esc_html( $case['summary'] ); ?></span>
								</span>
								<span class="zfb-sc-row-icon" aria-hidden="true"><?php echo $diag_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							</button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
