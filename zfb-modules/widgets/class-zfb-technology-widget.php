<?php
/**
 * Widget Elementor: ZFB Tecnología
 * Encabezado + 2 tarjetas estadísticas con contador animado + 4 tarjetas fotográficas Glassmorphism + pie.
 *
 * @package ZFB_Modules
 */

declare(strict_types=1);

namespace ZFB_Modules\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;
use ZFB_Modules\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ZFB_Technology_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_technology';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Tecnología', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-info-box';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'tecnologia', 'piciz', 'cards', 'estadisticas', 'contador', 'zona franca' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-technology' ];
	}

	public function get_script_depends(): array {
		return [ 'zfb-technology' ];
	}

	protected function register_controls(): void {
		/* =====================================================================
		   CONTENIDO 1: ENCABEZADO Y PIE
		   ===================================================================== */
		$this->start_controls_section(
			'section_header',
			[
				'label' => esc_html__( 'Encabezado y pie', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'eyebrow',
			[
				'label'       => esc_html__( 'Eyebrow (opcional)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'GESTIÓN INTEGRAL Y CONTROL INTELIGENTE',
				'label_block' => true,
			]
		);

		$this->add_control(
			'heading',
			[
				'label'       => esc_html__( 'Título (soporta <strong> para negrita)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => 'Tecnología que <strong>trabaja</strong> para su crecimiento',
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
				'rows'        => 3,
				'default'     => 'PICIZ integra capacidades cloud, seguridad, continuidad operativa y analítica para facilitar la gestión de ecosistemas empresariales.',
				'label_block' => true,
			]
		);

		$this->add_control(
			'footnote',
			[
				'label'       => esc_html__( 'Texto inferior centrado (opcional)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => 'Plataforma segura, con operación continua, procesos certificados, mejora continua y soporte experto.',
				'label_block' => true,
				'separator'   => 'before',
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 2: TARJETAS ESTADÍSTICAS (CONTADORES)
		   ===================================================================== */
		$this->start_controls_section(
			'section_stats',
			[
				'label' => esc_html__( 'Tarjetas estadísticas (Contadores)', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'stat_1_value',
			[
				'label'   => esc_html__( 'Estadística 1 — Valor', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic' => [ 'active' => true ],
				'default' => '99,9%',
			]
		);

		$this->add_control(
			'stat_1_label',
			[
				'label'       => esc_html__( 'Estadística 1 — Descripción', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => 'Disponibilidad operativa',
				'label_block' => true,
			]
		);

		$this->add_control(
			'stat_2_value',
			[
				'label'     => esc_html__( 'Estadística 2 — Valor', 'zfb-modules' ),
				'type'      => Controls_Manager::TEXT,
				'dynamic'   => [ 'active' => true ],
				'default'   => '24/7',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'stat_2_label',
			[
				'label'       => esc_html__( 'Estadística 2 — Descripción', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => 'Soporte especializado para la continuidad operacional.',
				'label_block' => true,
			]
		);

		$this->add_control(
			'enable_countup',
			[
				'label'        => esc_html__( 'Animar cifras (contador al entrar en pantalla)', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'countup_duration',
			[
				'label'      => esc_html__( 'Duración del contador (ms)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [ 'ms' => [ 'min' => 500, 'max' => 3000, 'step' => 100 ] ],
				'default'    => [ 'unit' => 'ms', 'size' => 1400 ],
				'condition'  => [ 'enable_countup' => 'yes' ],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 3: TARJETAS FOTOGRÁFICAS
		   ===================================================================== */
		$this->start_controls_section(
			'section_cards',
			[
				'label' => esc_html__( 'Tarjetas tecnológicas', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'image',
			[
				'label'   => esc_html__( 'Fotografía', 'zfb-modules' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'default' => [ 'url' => '' ],
			]
		);

		$repeater->add_control(
			'title',
			[
				'label'       => esc_html__( 'Título', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => 'Título de capacidad',
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'description',
			[
				'label'       => esc_html__( 'Descripción (visible en hover PC / fija en móvil)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 3,
				'default'     => 'Descripción breve de la capacidad tecnológica.',
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'link',
			[
				'label'   => esc_html__( 'Enlace (opcional)', 'zfb-modules' ),
				'type'    => Controls_Manager::URL,
				'dynamic' => [ 'active' => true ],
				'default' => [ 'url' => '' ],
			]
		);

		$this->add_control(
			'cards',
			[
				'label'       => esc_html__( 'Tarjetas', 'zfb-modules' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => [
					[
						'image'       => Plugin::get_default_media( 'tech-01-cloud.webp' ),
						'title'       => 'Cloud y multiplataforma',
						'description' => 'Acceso desde distintos dispositivos, navegadores y sistemas operativos, en diversos entornos.',
						'link'        => [ 'url' => '' ],
					],
					[
						'image'       => Plugin::get_default_media( 'tech-02-ciberseguridad.webp' ),
						'title'       => 'Ciberseguridad y cumplimiento',
						'description' => 'Controles alineados con ISO 27001:2022, gestión de riesgos bajo ISO 31000 y monitoreo de seguridad SOC 7/24.',
						'link'        => [ 'url' => '' ],
					],
					[
						'image'       => Plugin::get_default_media( 'tech-03-continuidad.webp' ),
						'title'       => 'Continuidad operacional',
						'description' => 'Arquitectura en espejo con dos data centers, esquema de contingencia y recuperación ante desastres (DRP).',
						'link'        => [ 'url' => '' ],
					],
					[
						'image'       => Plugin::get_default_media( 'tech-04-analitica.webp' ),
						'title'       => 'Analítica y control inteligente',
						'description' => 'Dashboards, indicadores en tiempo real, trazabilidad e integraciones para apoyar decisiones y automatizar procesos.',
						'link'        => [ 'url' => '' ],
					],
				],
			]
		);

		$this->add_control(
			'columns_desktop',
			[
				'label'     => esc_html__( 'Columnas en Desktop', 'zfb-modules' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '4',
				'options'   => [
					'2' => '2 columnas',
					'3' => '3 columnas',
					'4' => '4 columnas',
				],
				'selectors' => [
					'{{WRAPPER}} .zfb-tech' => '--zfb-tech-cols-desktop: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'hover_duration',
			[
				'label'      => esc_html__( 'Velocidad de animación hover (ms)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [ 'ms' => [ 'min' => 200, 'max' => 1400, 'step' => 50 ] ],
				'default'    => [ 'unit' => 'ms', 'size' => 700 ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-tech' => '--zfb-tech-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 1: LAYOUT Y ENCABEZADO
		   ===================================================================== */
		$this->start_controls_section(
			'style_header_section',
			[
				'label' => esc_html__( 'Layout y encabezado', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'zfb_res_reference',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Título:</b> Móvil <code>1.75rem</code> (28px) · Desktop <code>2.5rem</code> (40px) · ≥1920px <code>2.625–4rem</code><br>• <b>Cifras estadísticas:</b> Móvil <code>3rem</code> · Desktop <code>3.5rem</code> · ≥1920px <code>4–6.25rem</code><br>• <b>Tarjetas foto:</b> Móvil <code>min 24rem</code> · Desktop <code>min 29rem</code> · ≥1920px <code>33–48rem</code> · Hover <code>700ms</code></div>',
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
					'{{WRAPPER}} .zfb-tech-wrap' => 'padding-inline: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-tech' => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'section_bg',
			[
				'label'     => esc_html__( 'Color de fondo de la sección', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-tech' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'eyebrow_color',
			[
				'label'     => esc_html__( 'Color del eyebrow', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-tech-eyebrow' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'eyebrow_dot_color',
			[
				'label'     => esc_html__( 'Color del punto del eyebrow', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-tech' => '--zfb-tech-dot: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'heading_typography',
				'label'     => esc_html__( 'Tipografía del título', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-tech-heading',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'heading_color',
			[
				'label'     => esc_html__( 'Color del título', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-tech-heading' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'desc_typography',
				'label'     => esc_html__( 'Tipografía de descripción', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-tech-desc',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'desc_color',
			[
				'label'     => esc_html__( 'Color de descripción', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-tech-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'footnote_color',
			[
				'label'     => esc_html__( 'Color del texto inferior', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-tech-footnote' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 2: TARJETAS ESTADÍSTICAS
		   ===================================================================== */
		$this->start_controls_section(
			'style_stats_section',
			[
				'label' => esc_html__( 'Tarjetas estadísticas', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'stat_1_bg',
			[
				'label'     => esc_html__( 'Fondo Estadística 1', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-tech-stat-card--1' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'stat_2_bg',
			[
				'label'     => esc_html__( 'Fondo Estadística 2', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-tech-stat-card--2' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'stat_value_typography',
				'label'     => esc_html__( 'Tipografía de la cifra', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-tech-stat-value',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'stat_value_color',
			[
				'label'     => esc_html__( 'Color de la cifra', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-tech-stat-value' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'stat_label_typography',
				'label'    => esc_html__( 'Tipografía descripción estadística', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-tech-stat-label',
			]
		);

		$this->add_control(
			'stat_label_color',
			[
				'label'     => esc_html__( 'Color descripción estadística', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-tech-stat-label' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'stat_min_height',
			[
				'label'      => esc_html__( 'Altura mínima tarjetas estadísticas', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 8, 'max' => 30, 'step' => 0.5 ],
					'px'  => [ 'min' => 128, 'max' => 480, 'step' => 4 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-tech-stat-card' => 'min-height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 3: TARJETAS FOTOGRÁFICAS Y GLASSMORFISMO
		   ===================================================================== */
		$this->start_controls_section(
			'style_cards_section',
			[
				'label' => esc_html__( 'Tarjetas fotográficas y glassmorfismo', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'card_min_height',
			[
				'label'      => esc_html__( 'Altura mínima de tarjeta', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 16, 'max' => 52, 'step' => 0.5 ],
					'px'  => [ 'min' => 260, 'max' => 840, 'step' => 8 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-tech-card' => 'min-height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'card_radius',
			[
				'label'      => esc_html__( 'Radio de esquinas (todas las tarjetas)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0, 'max' => 3.5, 'step' => 0.125 ],
					'px'  => [ 'min' => 0, 'max' => 56 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-tech-card, {{WRAPPER}} .zfb-tech-stat-card' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'cards_gap',
			[
				'label'      => esc_html__( 'Separación entre tarjetas', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0.5, 'max' => 4, 'step' => 0.125 ],
					'px'  => [ 'min' => 8, 'max' => 64 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-tech-grid, {{WRAPPER}} .zfb-tech-stats' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'panel_bg_color',
			[
				'label'     => esc_html__( 'Color del panel glass (hover / móvil)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-tech-card:hover .zfb-tech-card-panel, {{WRAPPER}} .zfb-tech-card:focus-within .zfb-tech-card-panel' => 'background: {{VALUE}};',
					'(tablet){{WRAPPER}} .zfb-tech-card-panel' => 'background: {{VALUE}};',
					'(mobile){{WRAPPER}} .zfb-tech-card-panel' => 'background: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'card_title_typography',
				'label'     => esc_html__( 'Tipografía título de tarjeta', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-tech-card-title',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'card_title_color',
			[
				'label'     => esc_html__( 'Color título de tarjeta', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-tech-card-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'card_desc_typography',
				'label'    => esc_html__( 'Tipografía descripción de tarjeta', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-tech-card-desc',
			]
		);

		$this->add_control(
			'card_desc_color',
			[
				'label'     => esc_html__( 'Color descripción de tarjeta', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-tech-card-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();

		$eyebrow     = trim( (string) ( $settings['eyebrow'] ?? '' ) );
		$heading     = trim( (string) ( $settings['heading'] ?? '' ) );
		$heading_tag = in_array( (string) ( $settings['heading_tag'] ?? 'h2' ), [ 'h1', 'h2', 'h3' ], true ) ? (string) $settings['heading_tag'] : 'h2';
		$description = trim( (string) ( $settings['description'] ?? '' ) );
		$footnote    = trim( (string) ( $settings['footnote'] ?? '' ) );

		$stat_1_value = trim( (string) ( $settings['stat_1_value'] ?? '' ) );
		$stat_1_label = trim( (string) ( $settings['stat_1_label'] ?? '' ) );
		$stat_2_value = trim( (string) ( $settings['stat_2_value'] ?? '' ) );
		$stat_2_label = trim( (string) ( $settings['stat_2_label'] ?? '' ) );

		$enable_countup   = 'yes' === ( $settings['enable_countup'] ?? 'yes' );
		$countup_duration = isset( $settings['countup_duration']['size'] ) ? (int) $settings['countup_duration']['size'] : 1400;

		$cards = is_array( $settings['cards'] ?? null ) ? $settings['cards'] : [];

		$allowed_html = [
			'strong' => [],
			'b'      => [],
			'br'     => [],
			'span'   => [ 'class' => [] ],
		];
		?>
		<section
			class="zfb-module zfb-tech"
			data-countup="<?php echo $enable_countup ? 'yes' : 'no'; ?>"
			data-countup-duration="<?php echo esc_attr( (string) $countup_duration ); ?>"
		>
			<div class="zfb-tech-wrap">
				<div class="zfb-tech-top">
					<header class="zfb-tech-intro">
						<?php if ( '' !== $eyebrow ) : ?>
							<p class="zfb-tech-eyebrow">
								<span class="zfb-tech-eyebrow-dot" aria-hidden="true"></span>
								<span><?php echo esc_html( $eyebrow ); ?></span>
							</p>
						<?php endif; ?>

						<?php if ( '' !== $heading ) : ?>
							<<?php echo esc_html( $heading_tag ); ?> class="zfb-tech-heading">
								<?php echo wp_kses( $heading, $allowed_html ); ?>
							</<?php echo esc_html( $heading_tag ); ?>>
						<?php endif; ?>

						<?php if ( '' !== $description ) : ?>
							<p class="zfb-tech-desc"><?php echo wp_kses( $description, $allowed_html ); ?></p>
						<?php endif; ?>
					</header>

					<div class="zfb-tech-stats">
						<?php if ( '' !== $stat_1_value || '' !== $stat_1_label ) : ?>
							<div class="zfb-tech-stat-card zfb-tech-stat-card--1">
								<?php if ( '' !== $stat_1_value ) : ?>
									<span class="zfb-tech-stat-value" data-target="<?php echo esc_attr( $stat_1_value ); ?>">
										<?php echo esc_html( $stat_1_value ); ?>
									</span>
								<?php endif; ?>
								<?php if ( '' !== $stat_1_label ) : ?>
									<p class="zfb-tech-stat-label"><?php echo wp_kses( $stat_1_label, $allowed_html ); ?></p>
								<?php endif; ?>
							</div>
						<?php endif; ?>

						<?php if ( '' !== $stat_2_value || '' !== $stat_2_label ) : ?>
							<div class="zfb-tech-stat-card zfb-tech-stat-card--2">
								<?php if ( '' !== $stat_2_value ) : ?>
									<span class="zfb-tech-stat-value" data-target="<?php echo esc_attr( $stat_2_value ); ?>">
										<?php echo esc_html( $stat_2_value ); ?>
									</span>
								<?php endif; ?>
								<?php if ( '' !== $stat_2_label ) : ?>
									<p class="zfb-tech-stat-label"><?php echo wp_kses( $stat_2_label, $allowed_html ); ?></p>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</div>
				</div>

				<?php if ( ! empty( $cards ) ) : ?>
					<div class="zfb-tech-grid">
						<?php foreach ( $cards as $card ) : ?>
							<?php
							$img_url = ! empty( $card['image']['url'] ) ? (string) $card['image']['url'] : '';
							$title   = trim( (string) ( $card['title'] ?? '' ) );
							$desc    = trim( (string) ( $card['description'] ?? '' ) );
							$url     = ! empty( $card['link']['url'] ) ? (string) $card['link']['url'] : '';
							$target  = ! empty( $card['link']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
							?>
							<article class="zfb-tech-card" tabindex="0">
								<?php if ( '' !== $url ) : ?>
									<a class="zfb-tech-card-link" href="<?php echo esc_url( $url ); ?>"<?php echo $target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<?php endif; ?>

								<?php if ( '' !== $img_url ) : ?>
									<img
										class="zfb-tech-card-img"
										src="<?php echo esc_url( $img_url ); ?>"
										alt="<?php echo esc_attr( wp_strip_all_tags( $title ) ); ?>"
										loading="lazy"
										decoding="async"
									/>
								<?php endif; ?>

								<div class="zfb-tech-card-scrim" aria-hidden="true"></div>

								<div class="zfb-tech-card-panel">
									<?php if ( '' !== $title ) : ?>
										<h3 class="zfb-tech-card-title"><?php echo wp_kses( $title, $allowed_html ); ?></h3>
									<?php endif; ?>
									<?php if ( '' !== $desc ) : ?>
										<div class="zfb-tech-card-desc-wrap">
											<div class="zfb-tech-card-desc-inner">
												<p class="zfb-tech-card-desc"><?php echo wp_kses( $desc, $allowed_html ); ?></p>
											</div>
										</div>
									<?php endif; ?>
								</div>

								<?php if ( '' !== $url ) : ?>
									</a>
								<?php endif; ?>
							</article>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ( '' !== $footnote ) : ?>
					<p class="zfb-tech-footnote"><?php echo wp_kses( $footnote, $allowed_html ); ?></p>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
