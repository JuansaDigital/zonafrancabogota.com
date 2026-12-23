<?php
/**
 * Widget de Elementor: ZFB Hero Principal.
 * Incluye foto LCP optimizada, 3 cápsulas animadas de entrada, altura en vh/dvh
 * y botón con Glassmorphism en móvil + sólido blanco con text-roll en desktop.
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

final class Hero_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_hero';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Hero', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-banner';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'hero', 'portada', 'banner', 'inicio' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-hero' ];
	}

	public function get_script_depends(): array {
		return [ 'zfb-hero' ];
	}

	protected function register_controls(): void {
		/* =====================================================================
		   CONTENIDO
		   ===================================================================== */
		$this->start_controls_section(
			'section_content',
			[
				'label' => esc_html__( 'Contenido', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'hero_style',
			[
				'label'   => esc_html__( 'Estilo del Hero', 'zfb-modules' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'style-1',
				'options' => [
					'style-1' => esc_html__( 'Estilo 1: Principal', 'zfb-modules' ),
					'style-2' => esc_html__( 'Estilo 2: Nosotros', 'zfb-modules' ),
					'style-3' => esc_html__( 'Estilo 3: Cultura ZFB (con sello)', 'zfb-modules' ),
					'style-4' => esc_html__( 'Estilo 4: Sostenibilidad', 'zfb-modules' ),
				],
			]
		);

		$this->add_control(
			'bg_type',
			[
				'label'   => esc_html__( 'Tipo de fondo', 'zfb-modules' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'image',
				'options' => [
					'image'         => esc_html__( 'Imagen', 'zfb-modules' ),
					'video_local'   => esc_html__( 'Video local (MP4 / WebM)', 'zfb-modules' ),
					'video_youtube' => esc_html__( 'Video de YouTube', 'zfb-modules' ),
				],
			]
		);

		$this->add_control(
			'bg_video_local',
			[
				'label'       => esc_html__( 'Archivo de video (MP4 / WebM)', 'zfb-modules' ),
				'type'        => Controls_Manager::MEDIA,
				'dynamic'     => [ 'active' => true ],
				'media_types' => [ 'video' ],
				'default'     => [ 'url' => '' ],
				'condition'   => [ 'bg_type' => 'video_local' ],
			]
		);

		$this->add_control(
			'bg_video_youtube',
			[
				'label'       => esc_html__( 'Enlace de YouTube', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'placeholder' => 'https://www.youtube.com/watch?v=...',
				'label_block' => true,
				'condition'   => [ 'bg_type' => 'video_youtube' ],
			]
		);

		$this->add_control(
			'bg_image',
			[
				'label'   => esc_html__( 'Imagen de fondo / Respaldo (poster)', 'zfb-modules' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic'     => [ 'active' => true ],
				'default' => \ZFB_Modules\Plugin::get_default_media( 'hero-zfb.webp' ),
			]
		);

		$this->add_control(
			'badge_logo',
			[
				'label'     => esc_html__( 'Sello / Logo sobre el título (opcional, usa Historias que inspiran)', 'zfb-modules' ),
				'type'      => Controls_Manager::MEDIA,
				'dynamic'     => [ 'active' => true ],
				'default'   => \ZFB_Modules\Plugin::get_default_media( 'logo-cultura.png' ),
				'condition' => [ 'hero_style' => 'style-3' ],
			]
		);

		$this->add_control(
			'bg_image_alt',
			[
				'label'   => esc_html__( 'Texto alternativo (SEO alt)', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default' => esc_html__( 'Vista aérea de Zona Franca de Bogotá', 'zfb-modules' ),
			]
		);

		$this->add_control(
			'title_line_1',
			[
				'label'     => esc_html__( 'Título (Línea 1)', 'zfb-modules' ),
				'type'      => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'   => esc_html__( 'Ecosistema empresarial que', 'zfb-modules' ),
				'separator' => 'before',
			]
		);

		$this->add_control(
			'title_line_2',
			[
				'label'   => esc_html__( 'Título destacado (Línea 2)', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default' => esc_html__( 'impulsa el desarrollo del país', 'zfb-modules' ),
			]
		);

		$this->add_control(
			'title_tag',
			[
				'label'   => esc_html__( 'Etiqueta HTML del título', 'zfb-modules' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h1',
				'options' => [
					'h1' => 'H1',
					'h2' => 'H2',
					'h3' => 'H3',
				],
			]
		);

		$this->add_control(
			'title_inline',
			[
				'label'        => esc_html__( 'Título destacado en la misma línea (inline)', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'description',
			[
				'label'   => esc_html__( 'Descripción', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'    => 4,
				'default' => esc_html__( 'Grupo ZFB integra operación de zonas francas, construcción y comercialización de infraestructura inmobiliaria industrial y logística, y consultoría especializada para acompañar a las empresas en todas las etapas de su operación.', 'zfb-modules' ),
			]
		);

		$this->add_control(
			'show_button',
			[
				'label'        => esc_html__( 'Mostrar botón', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'btn_label',
			[
				'label'     => esc_html__( 'Texto del botón', 'zfb-modules' ),
				'type'      => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'   => esc_html__( 'Conozca Grupo ZFB', 'zfb-modules' ),
				'condition' => [ 'show_button' => 'yes' ],
			]
		);

		$this->add_control(
			'btn_url',
			[
				'label'     => esc_html__( 'Enlace del botón', 'zfb-modules' ),
				'type'      => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'default'   => [ 'url' => '#nosotros' ],
				'condition' => [ 'show_button' => 'yes' ],
			]
		);

		$this->add_control(
			'show_shapes',
			[
				'label'        => esc_html__( 'Mostrar cápsulas animadas de entrada', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 1: CONTENEDOR, ALTURA Y MÁRGENES
		   ===================================================================== */
		$this->start_controls_section(
			'style_container',
			[
				'label' => esc_html__( 'Contenedor, altura y márgenes', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'zfb_res_reference',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Altura:</b> Móvil <code>64svh</code> · Desktop <code>78svh</code><br>• <b>Título:</b> Móvil <code>2.125–2.75rem</code> · Desktop <code>2.75–3.375rem</code> · ≥1920px <code>3.5–5.5rem</code><br>• <b>Padding interno:</b> Móvil <code>1.5×1.25rem</code> · Desktop <code>2.75rem</code> · ≥1920px <code>3.25–5rem</code></div>',
				'content_classes' => 'zfb-res-ref',
			]
		);

		$this->add_control(
			'content_margin_mode',
			[
				'label'                => esc_html__( 'Margen lateral del Hero', 'zfb-modules' ),
				'type'                 => Controls_Manager::SELECT,
				'default'              => 'wide',
				'options'              => [
					'default' => esc_html__( 'Default UI Kit', 'zfb-modules' ),
					'wide'    => esc_html__( 'Wide (más pegado al borde)', 'zfb-modules' ),
					'flush'   => esc_html__( 'Hasta el borde (0)', 'zfb-modules' ),
				],
				'selectors_dictionary' => [
					'default' => 'var(--zfb-margin-x)',
					'wide'    => 'var(--zfb-margin-x-wide)',
					'flush'   => '0px',
				],
				'selectors'            => [
					'{{WRAPPER}} .zfb-hero-wrap' => 'padding-inline: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-hero-wrap' => 'padding-inline: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'hero_min_height',
			[
				'label'      => esc_html__( 'Altura mínima (vh / dvh / px)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'vh', 'dvh', 'px' ],
				'range'      => [
					'vh'  => [ 'min' => 45, 'max' => 100 ],
					'dvh' => [ 'min' => 45, 'max' => 100 ],
					'px'  => [ 'min' => 380, 'max' => 1100 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-hero-card' => 'min-height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'hero_radius',
			[
				'label'      => esc_html__( 'Radio de borde', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0, 'max' => 5, 'step' => 0.25 ],
					'px'  => [ 'min' => 0, 'max' => 80 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-hero-card' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'hero_padding',
			[
				'label'      => esc_html__( 'Padding interno', 'zfb-modules' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'rem', 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-hero-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .zfb-hero' => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'bg_position',
			[
				'label'     => esc_html__( 'Enfoque de la imagen de fondo', 'zfb-modules' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'center center',
				'options'   => [
					'center center' => esc_html__( 'Centro', 'zfb-modules' ),
					'center top'    => esc_html__( 'Arriba', 'zfb-modules' ),
					'center bottom' => esc_html__( 'Abajo', 'zfb-modules' ),
					'left center'   => esc_html__( 'Izquierda', 'zfb-modules' ),
					'right center'  => esc_html__( 'Derecha', 'zfb-modules' ),
				],
				'selectors' => [
					'{{WRAPPER}} .zfb-hero-card > img.zfb-hero-bg' => 'object-position: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'overlay_opacity',
			[
				'label'     => esc_html__( 'Oscurecimiento del overlay', 'zfb-modules' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [ 'min' => 0, 'max' => 1, 'step' => 0.05 ],
				],
				'selectors' => [
					'{{WRAPPER}} .zfb-hero-overlay' => 'opacity: {{SIZE}};',
				],
			]
		);

		$this->add_control(
			'shapes_duration',
			[
				'label'      => esc_html__( 'Velocidad animación cápsulas (ms)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [
					'ms' => [ 'min' => 300, 'max' => 1600, 'step' => 50 ],
				],
				'default'    => [ 'unit' => 'ms', 'size' => 700 ],
				'condition'  => [ 'show_shapes' => 'yes' ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-hero-card' => '--zfb-hero-shapes-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->add_responsive_control(
			'badge_logo_size',
			[
				'label'      => esc_html__( 'Tamaño del sello / logo (Estilo 3)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 4, 'max' => 16, 'step' => 0.25 ],
					'px'  => [ 'min' => 64, 'max' => 256 ],
				],
				'condition'  => [ 'hero_style' => 'style-3' ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-hero-badge img' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 2: TIPOGRAFÍA Y COLORES
		   ===================================================================== */
		$this->start_controls_section(
			'style_typography',
			[
				'label' => esc_html__( 'Título y descripción', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'label'    => esc_html__( 'Tipografía del título', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-hero-title',
			]
		);

		$this->add_responsive_control(
			'title_color',
			[
				'label'     => esc_html__( 'Color título (Línea 1)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-hero-card .zfb-hero-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'title_accent_color',
			[
				'label'     => esc_html__( 'Color título destacado (Línea 2)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-hero-card .zfb-hero-title-accent' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'desc_typography',
				'label'    => esc_html__( 'Tipografía descripción', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-hero-desc',
			]
		);

		$this->add_control(
			'desc_color',
			[
				'label'     => esc_html__( 'Color descripción', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-hero-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 3: BOTÓN HERO (ESTÁNDAR UNIVERSAL + GLASSMORPHISM MÓVIL)
		   ===================================================================== */
		$this->start_controls_section(
			'style_button',
			[
				'label' => esc_html__( 'Botón Hero', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'btn_typography',
				'selector' => '{{WRAPPER}} .zfb-hero a.zfb-hero-btn',
			]
		);

		$this->add_control(
			'btn_color',
			[
				'label'     => esc_html__( 'Color de texto', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-hero a.zfb-hero-btn' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_bg',
			[
				'label'     => esc_html__( 'Color de fondo', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-hero a.zfb-hero-btn' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_hover_color',
			[
				'label'     => esc_html__( 'Color de texto (Hover)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-hero a.zfb-hero-btn' => '--zfb-btn-hover-color: {{VALUE}};',
					'{{WRAPPER}} .zfb-hero a.zfb-hero-btn:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_hover_bg',
			[
				'label'     => esc_html__( 'Color de fondo (Hover)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-hero a.zfb-hero-btn:hover' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_border_color',
			[
				'label'     => esc_html__( 'Color de borde del botón', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-hero a.zfb-hero-btn' => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_icon_bg',
			[
				'label'     => esc_html__( 'Fondo del círculo ícono', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-hero .zfb-hero-btn-icon' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_icon_color',
			[
				'label'     => esc_html__( 'Color de la flecha', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-hero .zfb-hero-btn-icon' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'btn_padding',
			[
				'label'      => esc_html__( 'Padding', 'zfb-modules' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'rem', 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-hero a.zfb-hero-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'btn_radius',
			[
				'label'      => esc_html__( 'Radio de borde', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'rem' ],
				'range'      => [
					'px'  => [ 'min' => 0, 'max' => 100 ],
					'rem' => [ 'min' => 0, 'max' => 6, 'step' => 0.25 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-hero a.zfb-hero-btn' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'btn_icon_box_size',
			[
				'label'      => esc_html__( 'Tamaño del círculo ícono', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'rem' ],
				'range'      => [
					'px'  => [ 'min' => 24, 'max' => 60 ],
					'rem' => [ 'min' => 1.5, 'max' => 3.75, 'step' => 0.125 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-hero .zfb-hero-btn-icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'btn_icon_svg_size',
			[
				'label'      => esc_html__( 'Tamaño de la flecha', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'rem' ],
				'range'      => [
					'px'  => [ 'min' => 10, 'max' => 28 ],
					'rem' => [ 'min' => 0.625, 'max' => 1.75, 'step' => 0.0625 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-hero .zfb-hero-btn-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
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
				'label'      => esc_html__( 'Velocidad de animación (ms)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [
					'ms' => [ 'min' => 100, 'max' => 800, 'step' => 25 ],
				],
				'default'    => [ 'unit' => 'ms', 'size' => 700 ],
				'condition'  => [ 'enable_btn_roll' => 'yes' ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-hero a.zfb-hero-btn' => '--zfb-btn-roll-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->end_controls_section();
	}

	private function extract_youtube_id( string $url ): string {
		$url = trim( $url );
		if ( '' === $url ) {
			return '';
		}
		if ( preg_match( '/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/', $url, $m ) ) {
			return $m[1];
		}
		if ( preg_match( '/^[A-Za-z0-9_-]{11}$/', $url ) ) {
			return $url;
		}
		return '';
	}

	protected function render(): void {
		$settings           = $this->get_settings_for_display();
		$hero_style         = in_array( (string) ( $settings['hero_style'] ?? 'style-1' ), [ 'style-1', 'style-2', 'style-3', 'style-4' ], true ) ? (string) $settings['hero_style'] : 'style-1';
		$bg_type            = in_array( (string) ( $settings['bg_type'] ?? 'image' ), [ 'image', 'video_local', 'video_youtube' ], true ) ? (string) $settings['bg_type'] : 'image';
		$video_local_url    = ! empty( $settings['bg_video_local']['url'] ) ? (string) $settings['bg_video_local']['url'] : '';
		$youtube_id         = 'video_youtube' === $bg_type ? $this->extract_youtube_id( (string) ( $settings['bg_video_youtube'] ?? '' ) ) : '';
		$default_images     = [
			'style-1' => ZFB_MODULES_URL . 'assets/img/hero-zfb.webp',
			'style-2' => ZFB_MODULES_URL . 'assets/img/hero-nosotros.webp',
			'style-3' => ZFB_MODULES_URL . 'assets/img/hero-cultura.webp',
			'style-4' => ZFB_MODULES_URL . 'assets/img/hero-sostenibilidad.webp',
		];
		$bg_url             = ! empty( $settings['bg_image']['url'] ) ? (string) $settings['bg_image']['url'] : $default_images[ $hero_style ];
		$bg_alt             = (string) ( $settings['bg_image_alt'] ?? 'Grupo Zona Franca de Bogotá' );
		$badge_url          = ! empty( $settings['badge_logo']['url'] ) ? (string) $settings['badge_logo']['url'] : ZFB_MODULES_URL . 'assets/img/logo-cultura.png';
		$title_1            = (string) ( $settings['title_line_1'] ?? '' );
		$title_2            = (string) ( $settings['title_line_2'] ?? '' );
		$title_inline       = 'yes' === ( $settings['title_inline'] ?? '' );
		$title_tag          = in_array( (string) ( $settings['title_tag'] ?? 'h1' ), [ 'h1', 'h2', 'h3' ], true ) ? (string) $settings['title_tag'] : 'h1';
		$description        = (string) ( $settings['description'] ?? '' );
		$show_button        = 'yes' === ( $settings['show_button'] ?? 'yes' );
		$btn_label          = (string) ( $settings['btn_label'] ?? '' );
		$btn_url            = ! empty( $settings['btn_url']['url'] ) ? (string) $settings['btn_url']['url'] : '#';
		$btn_target         = ! empty( $settings['btn_url']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
		$show_shapes        = 'yes' === ( $settings['show_shapes'] ?? 'yes' );
		$enable_roll        = 'yes' === ( $settings['enable_btn_roll'] ?? 'yes' );
		$enable_roll_mobile = 'yes' === ( $settings['enable_btn_roll_mobile'] ?? '' );
		$is_editor          = \Elementor\Plugin::$instance->editor->is_edit_mode();

		$card_classes = 'zfb-hero-card zfb-hero--' . $hero_style;
		if ( $is_editor ) {
			$card_classes .= ' is-visible';
		}
		if ( ! $enable_roll ) {
			$card_classes .= ' is-no-roll';
		}
		if ( ! $enable_roll_mobile ) {
			$card_classes .= ' is-no-roll-mobile';
		}
		if ( $title_inline ) {
			$card_classes .= ' is-title-inline';
		}
		?>
		<section class="zfb-module zfb-hero">
			<div class="zfb-hero-wrap">
				<div class="<?php echo esc_attr( $card_classes ); ?>" data-zfb-hero-reveal>
					<img
						class="zfb-hero-bg"
						src="<?php echo esc_url( $bg_url ); ?>"
						alt="<?php echo esc_attr( $bg_alt ); ?>"
						fetchpriority="high"
						decoding="async"
					/>
					<?php if ( 'video_local' === $bg_type && '' !== $video_local_url ) : ?>
						<video
							class="zfb-hero-video"
							src="<?php echo esc_url( $video_local_url ); ?>"
							poster="<?php echo esc_url( $bg_url ); ?>"
							autoplay
							muted
							loop
							playsinline
							aria-hidden="true"
						></video>
					<?php elseif ( 'video_youtube' === $bg_type && '' !== $youtube_id ) : ?>
						<div class="zfb-hero-yt-wrap" aria-hidden="true">
							<iframe
								class="zfb-hero-yt"
								src="<?php echo esc_url( 'https://www.youtube-nocookie.com/embed/' . $youtube_id . '?autoplay=1&mute=1&loop=1&playlist=' . $youtube_id . '&controls=0&showinfo=0&rel=0&modestbranding=1&playsinline=1' ); ?>"
								title="<?php echo esc_attr( $bg_alt ); ?>"
								allow="autoplay; encrypted-media"
								tabindex="-1"
							></iframe>
						</div>
					<?php endif; ?>
					<div class="zfb-hero-overlay" aria-hidden="true"></div>

					<?php if ( $show_shapes ) : ?>
						<div class="zfb-hero-shapes" aria-hidden="true">
							<span class="zfb-hero-shape zfb-hero-shape-1"></span>
							<span class="zfb-hero-shape zfb-hero-shape-2"></span>
							<span class="zfb-hero-shape zfb-hero-shape-3"></span>
							<span class="zfb-hero-shape zfb-hero-shape-4"></span>
						</div>
					<?php endif; ?>

					<div class="zfb-hero-content">
						<?php if ( 'style-3' === $hero_style ) : ?>
							<div class="zfb-hero-badge">
								<img src="<?php echo esc_url( $badge_url ); ?>" alt="<?php esc_attr_e( 'Grupo ZFB Historias que inspiran', 'zfb-modules' ); ?>" width="150" height="150" />
							</div>
						<?php endif; ?>

						<div class="zfb-hero-text">
							<?php if ( '' !== $title_1 || '' !== $title_2 ) : ?>
								<<?php echo esc_html( $title_tag ); ?> class="zfb-hero-title">
									<?php if ( '' !== $title_1 ) : ?>
										<span class="zfb-hero-title-main"><?php echo esc_html( $title_1 ); ?></span><?php echo $title_inline ? ' ' : ''; ?>
									<?php endif; ?>
									<?php if ( '' !== $title_2 ) : ?>
										<span class="zfb-hero-title-accent"><?php echo esc_html( $title_2 ); ?></span>
									<?php endif; ?>
								</<?php echo esc_html( $title_tag ); ?>>
							<?php endif; ?>

							<?php if ( '' !== $description ) : ?>
								<p class="zfb-hero-desc"><?php echo esc_html( $description ); ?></p>
							<?php endif; ?>
						</div>

						<?php if ( $show_button && '' !== $btn_label ) : ?>
							<a class="zfb-hero-btn" href="<?php echo esc_url( $btn_url ); ?>"<?php echo $btn_target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<span class="zfb-hero-btn-roll" data-text="<?php echo esc_attr( $btn_label ); ?>">
									<span class="zfb-hero-btn-roll-inner"><?php echo esc_html( $btn_label ); ?></span>
								</span>
								<span class="zfb-hero-btn-icon" aria-hidden="true">
									<svg width="16" height="16" viewBox="0 0 16 16" fill="none">
										<path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
									</svg>
								</span>
							</a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>
		<?php
	}
}
