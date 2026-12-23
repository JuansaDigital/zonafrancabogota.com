<?php
/**
 * Widget Elementor: ZFB Hero Reducido v1.
 *
 * 4 estilos preconfigurados (Consultoría, Usuario Operador, PICIZ, Gestor Inmobiliario)
 * con soporte de imagen, video local (MP4/WebM) o YouTube, altura ajustable (crecible),
 * colores de texto responsivos (PC vs Móvil) y pestaña Estilo completa.
 *
 * @package ZFB_Modules
 */

declare(strict_types=1);

namespace ZFB_Modules\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;
use ZFB_Modules\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class ZFB_Hero_Compact_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_hero_compact';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Hero Reducido v1', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-banner';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'hero', 'reducido', 'banner', 'portada', 'consultoria', 'piciz', 'inmobiliario', 'operador' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-hero-compact' ];
	}

	/**
	 * Presets por defecto para cada uno de los 4 estilos.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	private function get_style_presets(): array {
		return [
			'style-1' => [
				'eyebrow'      => 'CONSULTORÍA LEGAL Y EMPRESARIAL',
				'title_main'   => 'De las oportunidades',
				'title_accent' => 'a los resultados',
				'break_accent' => 'yes',
				'description'  => 'Consultoría multidisciplinaria con valor agregado para temas legales, comercio exterior, estructuración de proyectos, optimización de operaciones y soluciones empresariales ajustadas a cada empresa.',
				'media_file'   => 'hero-compact-consultoria.webp',
				'alt'          => 'Consultoría Legal y Empresarial Grupo Zona Franca de Bogotá',
			],
			'style-2' => [
				'eyebrow'      => 'USUARIO OPERADOR - ZONA FRANCA',
				'title_main'   => 'Experiencia y tecnología para una operación más competitiva en Zonas Francas',
				'title_accent' => '',
				'break_accent' => '',
				'description'  => 'Zona Franca Bogotá administra y opera zonas francas multiempresariales y permanentes especiales, facilitando las operaciones de comercio exterior bajo el régimen franco.',
				'media_file'   => 'hero-compact-operador.webp',
				'alt'          => 'Usuario Operador Zona Franca de Bogotá',
			],
			'style-3' => [
				'eyebrow'      => '',
				'title_main'   => 'PICIZ: primer software propio para una',
				'title_accent' => 'operación más inteligente',
				'break_accent' => '',
				'description'  => 'Conecta, automatiza y optimiza la gestión integral de zonas francas y parques empresariales mediante una plataforma segura, escalable y automatizada.',
				'media_file'   => 'hero-compact-piciz.webp',
				'alt'          => 'PICIZ software líder en gestión tecnológica de zonas francas',
			],
			'style-4' => [
				'eyebrow'      => 'GESTOR INMOBILIARIO',
				'title_main'   => 'Infraestructura inmobiliaria: industrial, logística y tecnológica para',
				'title_accent' => 'operar, crecer e invertir',
				'break_accent' => '',
				'description'  => 'Estructuración, desarrollo, construcción y comercialización de bodegas, oficinas, Data Centers y proyectos a la medida como BTS y STS, con soluciones para empresas e inversionistas.',
				'media_file'   => 'hero-compact-inmobiliario.webp',
				'alt'          => 'Gestor Inmobiliario infraestructura industrial logística y tecnológica',
			],
		];
	}

	protected function register_controls(): void {
		/* =====================================================================
		   CONTENIDO — 1. ESTILO Y TEXTOS
		   ===================================================================== */
		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Estilo y contenido', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'hero_style',
			[
				'label'   => esc_html__( 'Estilo preconfigurado', 'zfb-modules' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'style-1',
				'options' => [
					'style-1' => esc_html__( 'Estilo 1 — Consultoría Legal y Empresarial', 'zfb-modules' ),
					'style-2' => esc_html__( 'Estilo 2 — Usuario Operador (Zona Franca)', 'zfb-modules' ),
					'style-3' => esc_html__( 'Estilo 3 — PICIZ (Tecnología)', 'zfb-modules' ),
					'style-4' => esc_html__( 'Estilo 4 — Gestor Inmobiliario', 'zfb-modules' ),
				],
			]
		);

		$this->add_control(
			'mini_mode',
			[
				'label'        => esc_html__( 'Modo Mini Reducido (altura tipo banner)', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'description'  => esc_html__( 'Activa una altura más compacta (~32svh en PC) ideal para banners de subpáginas como Bodegas.', 'zfb-modules' ),
			]
		);

		$this->add_control(
			'eyebrow',
			[
				'label'       => esc_html__( 'Eyebrow', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'CONSULTORÍA LEGAL Y EMPRESARIAL',
				'label_block' => true,
			]
		);

		$this->add_control(
			'hide_eyebrow',
			[
				'label'        => esc_html__( 'Ocultar eyebrow', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'title_main',
			[
				'label'   => esc_html__( 'Título — Parte principal (blanco)', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXTAREA,
				'dynamic' => [ 'active' => true ],
				'rows'    => 2,
				'default' => 'De las oportunidades',
			]
		);

		$this->add_control(
			'title_accent',
			[
				'label'   => esc_html__( 'Título — Parte destacada (color acento)', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXTAREA,
				'dynamic' => [ 'active' => true ],
				'rows'    => 2,
				'default' => 'a los resultados',
			]
		);

		$this->add_control(
			'title_suffix',
			[
				'label'       => esc_html__( 'Título — Parte final (blanco, opcional)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => '',
				'description' => esc_html__( 'Útil cuando el color destacado va en medio de la frase (ej: blanco + color + blanco).', 'zfb-modules' ),
			]
		);

		$this->add_control(
			'accent_new_line',
			[
				'label'   => esc_html__( 'Salto de línea antes de la parte destacada', 'zfb-modules' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'auto',
				'options' => [
					'auto' => esc_html__( 'Automático según el estilo', 'zfb-modules' ),
					'yes'  => esc_html__( 'Sí (en línea aparte)', 'zfb-modules' ),
					'no'   => esc_html__( 'No (en la misma línea)', 'zfb-modules' ),
				],
			]
		);

		$this->add_control(
			'title_tag',
			[
				'label'   => esc_html__( 'Etiqueta HTML del título', 'zfb-modules' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h1',
				'options' => [
					'h1' => 'H1 (Principal)',
					'h2' => 'H2',
					'h3' => 'H3',
				],
			]
		);

		$this->add_control(
			'description',
			[
				'label'   => esc_html__( 'Descripción', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXTAREA,
				'dynamic' => [ 'active' => true ],
				'rows'    => 4,
				'default' => 'Consultoría multidisciplinaria con valor agregado para temas legales, comercio exterior, estructuración de proyectos, optimización de operaciones y soluciones empresariales ajustadas a cada empresa.',
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO — 2. FONDO (IMAGEN, VIDEO LOCAL O YOUTUBE)
		   ===================================================================== */
		$this->start_controls_section(
			'media_section',
			[
				'label' => esc_html__( 'Fondo multimedia', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'bg_type',
			[
				'label'   => esc_html__( 'Tipo de fondo', 'zfb-modules' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'image',
				'options' => [
					'image'   => esc_html__( 'Imagen (por defecto del estilo o personalizada)', 'zfb-modules' ),
					'video'   => esc_html__( 'Video local (MP4 / WebM)', 'zfb-modules' ),
					'youtube' => esc_html__( 'Video de YouTube', 'zfb-modules' ),
				],
			]
		);

		$this->add_control(
			'bg_image',
			[
				'label'       => esc_html__( 'Imagen personalizada (opcional)', 'zfb-modules' ),
				'type'        => Controls_Manager::MEDIA,
				'dynamic'     => [ 'active' => true ],
				'default'     => Plugin::get_default_media( 'hero-compact-consultoria.webp' ),
				'description' => esc_html__( 'Si dejas la imagen por defecto o vacía, cada estilo usa su propia imagen de la Biblioteca de Medios.', 'zfb-modules' ),
				'condition'   => [ 'bg_type' => 'image' ],
			]
		);

		$this->add_responsive_control(
			'bg_position',
			[
				'label'     => esc_html__( 'Posición de la imagen', 'zfb-modules' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'center center',
				'options'   => [
					'center center' => esc_html__( 'Centro', 'zfb-modules' ),
					'center top'    => esc_html__( 'Arriba', 'zfb-modules' ),
					'center bottom' => esc_html__( 'Abajo', 'zfb-modules' ),
					'left center'   => esc_html__( 'Izquierda', 'zfb-modules' ),
					'right center'  => esc_html__( 'Derecha', 'zfb-modules' ),
				],
				'condition' => [ 'bg_type' => 'image' ],
				'selectors' => [
					'{{WRAPPER}} .zfb-hc-card > img.zfb-hc-bg' => 'object-position: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'bg_video_url',
			[
				'label'       => esc_html__( 'URL del video local (MP4 / WebM)', 'zfb-modules' ),
				'type'        => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'placeholder' => 'https://tusitio.com/wp-content/uploads/video.mp4',
				'condition'   => [ 'bg_type' => 'video' ],
			]
		);

		$this->add_control(
			'bg_youtube_url',
			[
				'label'       => esc_html__( 'URL de YouTube', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'placeholder' => 'https://www.youtube.com/watch?v=XXXXXXXXXXX',
				'label_block' => true,
				'condition'   => [ 'bg_type' => 'youtube' ],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO — 3. BOTÓN CTA OPCIONAL
		   ===================================================================== */
		$this->start_controls_section(
			'cta_section',
			[
				'label' => esc_html__( 'Botón CTA (opcional)', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'show_cta',
			[
				'label'        => esc_html__( 'Mostrar botón CTA', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'cta_text',
			[
				'label'     => esc_html__( 'Texto del botón', 'zfb-modules' ),
				'type'      => Controls_Manager::TEXT,
				'dynamic'   => [ 'active' => true ],
				'default'   => 'Conoce más',
				'condition' => [ 'show_cta' => 'yes' ],
			]
		);

		$this->add_control(
			'cta_url',
			[
				'label'     => esc_html__( 'Enlace del botón', 'zfb-modules' ),
				'type'      => Controls_Manager::URL,
				'dynamic'   => [ 'active' => true ],
				'default'   => [ 'url' => '#' ],
				'condition' => [ 'show_cta' => 'yes' ],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILOS — 1. ALTURA, MARCO Y OVERLAY
		   ===================================================================== */
		$this->start_controls_section(
			'style_layout_section',
			[
				'label' => esc_html__( 'Altura, marco y overlay', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'zfb_res_reference',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Altura:</b> Móvil <code>68svh</code> · Desktop <code>52svh</code> (Mini: <code>46svh</code> / <code>32svh</code>)<br>• <b>Título (400):</b> Móvil <code>2.25rem</code> (36px) · Tablet <code>2.75rem</code> · Desktop <code>3.375rem</code> · ≥1920px <code>3.5–5.5rem</code><br>• <b>Descripción (400, #FFF):</b> Móvil <code>1rem</code> (16px) · Desktop <code>1.0625rem</code> · ≥1920px <code>1.125–1.625rem</code></div>',
				'content_classes' => 'zfb-res-ref',
			]
		);

		$this->add_responsive_control(
			'hero_min_height',
			[
				'label'      => esc_html__( 'Altura mínima del Hero (crecible)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'svh', 'vh', 'px' ],
				'range'      => [
					'svh' => [ 'min' => 30, 'max' => 100 ],
					'vh'  => [ 'min' => 30, 'max' => 100 ],
					'px'  => [ 'min' => 280, 'max' => 1200, 'step' => 10 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-hc-card' => 'min-height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'frame_margin_mode',
			[
				'label'                => esc_html__( 'Marco exterior (4 lados)', 'zfb-modules' ),
				'type'                 => Controls_Manager::SELECT,
				'default'              => 'wide',
				'options'              => [
					'wide'    => esc_html__( 'Wide (alineado al Hero principal)', 'zfb-modules' ),
					'default' => esc_html__( 'Default UI Kit', 'zfb-modules' ),
					'flush'   => esc_html__( 'Sin marco (0)', 'zfb-modules' ),
				],
				'selectors_dictionary' => [
					'wide'    => 'var(--zfb-margin-x-wide)',
					'default' => 'var(--zfb-margin-x)',
					'flush'   => '0px',
				],
				'selectors'            => [
					'{{WRAPPER}} .zfb-hc' => 'padding: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'card_padding',
			[
				'label'      => esc_html__( 'Padding interior de la tarjeta', 'zfb-modules' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'rem', 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-hc-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'card_radius',
			[
				'label'      => esc_html__( 'Radio de borde', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'rem' ],
				'range'      => [
					'px'  => [ 'min' => 0, 'max' => 64 ],
					'rem' => [ 'min' => 0, 'max' => 4, 'step' => 0.1 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-hc-card' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'content_valign',
			[
				'label'     => esc_html__( 'Alineación vertical del contenido', 'zfb-modules' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [
					''           => esc_html__( 'Por defecto', 'zfb-modules' ),
					'flex-start' => esc_html__( 'Arriba', 'zfb-modules' ),
					'center'     => esc_html__( 'Centro', 'zfb-modules' ),
					'flex-end'   => esc_html__( 'Abajo', 'zfb-modules' ),
				],
				'selectors' => [
					'{{WRAPPER}} .zfb-hc-card' => 'justify-content: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'content_max_width',
			[
				'label'      => esc_html__( 'Ancho máximo del bloque de texto', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px', '%' ],
				'range'      => [
					'rem' => [ 'min' => 20, 'max' => 90 ],
					'px'  => [ 'min' => 300, 'max' => 1400, 'step' => 10 ],
					'%'   => [ 'min' => 30, 'max' => 100 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-hc-content' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'content_gap',
			[
				'label'      => esc_html__( 'Espacio entre textos (gap)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0, 'max' => 4, 'step' => 0.1 ],
					'px'  => [ 'min' => 0, 'max' => 64 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-hc-content' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'overlay_color',
			[
				'label'     => esc_html__( 'Color del overlay oscuro (opcional)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-hc-overlay' => 'background: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'overlay_opacity',
			[
				'label'     => esc_html__( 'Opacidad del overlay', 'zfb-modules' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [ 'px' => [ 'min' => 0, 'max' => 1, 'step' => 0.05 ] ],
				'selectors' => [
					'{{WRAPPER}} .zfb-hc-overlay' => 'opacity: {{SIZE}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILOS — 2. TIPOGRAFÍA Y COLORES (RESPONSIVOS PC / TABLET / MÓVIL)
		   ===================================================================== */
		$this->start_controls_section(
			'style_text_section',
			[
				'label' => esc_html__( 'Tipografía y colores (PC y Móvil)', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'eyebrow_typography',
				'label'    => esc_html__( 'Tipografía del eyebrow', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-hc-eyebrow',
			]
		);

		$this->add_responsive_control(
			'eyebrow_color',
			[
				'label'     => esc_html__( 'Color del eyebrow', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-hc-eyebrow' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'eyebrow_dot_color',
			[
				'label'     => esc_html__( 'Color del punto del eyebrow', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-hc-dot' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'title_typography',
				'label'     => esc_html__( 'Tipografía del título', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-hc-title',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'title_main_color',
			[
				'label'     => esc_html__( 'Color título — Parte principal (responsivo)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-hc-title-main' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'title_accent_color',
			[
				'label'     => esc_html__( 'Color título — Parte destacada (responsivo)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-hc-title-accent' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'title_max_width',
			[
				'label'      => esc_html__( 'Ancho máximo del título', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ch', 'rem', 'px', '%' ],
				'range'      => [
					'ch'  => [ 'min' => 10, 'max' => 60 ],
					'rem' => [ 'min' => 15, 'max' => 80 ],
					'px'  => [ 'min' => 240, 'max' => 1200, 'step' => 10 ],
					'%'   => [ 'min' => 30, 'max' => 100 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-hc-title' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'desc_typography',
				'label'     => esc_html__( 'Tipografía de la descripción', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-hc-desc',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'desc_max_width',
			[
				'label'      => esc_html__( 'Ancho máximo de la descripción', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ch', 'rem', 'px', '%' ],
				'range'      => [
					'ch'  => [ 'min' => 20, 'max' => 80 ],
					'rem' => [ 'min' => 15, 'max' => 70 ],
					'px'  => [ 'min' => 240, 'max' => 1000, 'step' => 10 ],
					'%'   => [ 'min' => 30, 'max' => 100 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-hc-desc' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'desc_color',
			[
				'label'     => esc_html__( 'Color de la descripción (responsivo)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-hc-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILOS — 3. BOTÓN CTA
		   ===================================================================== */
		$this->start_controls_section(
			'style_btn_section',
			[
				'label'     => esc_html__( 'Botón CTA y animación', 'zfb-modules' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_cta' => 'yes' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'btn_typography',
				'label'    => esc_html__( 'Tipografía del botón', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-hc a.zfb-hc-btn',
			]
		);

		$this->add_control(
			'btn_bg_color',
			[
				'label'     => esc_html__( 'Fondo del botón', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-hc a.zfb-hc-btn' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_text_color',
			[
				'label'     => esc_html__( 'Color de texto del botón', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-hc a.zfb-hc-btn' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_icon_bg',
			[
				'label'     => esc_html__( 'Fondo del círculo de flecha', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-hc-btn-icon' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_icon_color',
			[
				'label'     => esc_html__( 'Color de la flecha', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-hc-btn-icon' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'enable_btn_roll',
			[
				'label'        => esc_html__( 'Animación text-roll en botón', 'zfb-modules' ),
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
				'range'      => [ 'ms' => [ 'min' => 100, 'max' => 1200, 'step' => 25 ] ],
				'default'    => [ 'unit' => 'ms', 'size' => 700 ],
				'condition'  => [ 'enable_btn_roll' => 'yes' ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-hc a.zfb-hc-btn' => '--zfb-btn-roll-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->end_controls_section();
	}

	private function extract_youtube_id( string $url ): string {
		if ( preg_match( '/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/', $url, $m ) ) {
			return $m[1];
		}
		return '';
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();
		$presets  = $this->get_style_presets();
		$style    = (string) ( $settings['hero_style'] ?? 'style-1' );
		if ( ! isset( $presets[ $style ] ) ) {
			$style = 'style-1';
		}
		$preset = $presets[ $style ];

		$hide_eyebrow = 'yes' === ( $settings['hide_eyebrow'] ?? '' );
		$eyebrow      = (string) ( $settings['eyebrow'] ?? '' );
		$title_main   = (string) ( $settings['title_main'] ?? '' );
		$title_accent = (string) ( $settings['title_accent'] ?? '' );
		$title_suffix = (string) ( $settings['title_suffix'] ?? '' );
		$description  = (string) ( $settings['description'] ?? '' );

		$title_tag = in_array( (string) ( $settings['title_tag'] ?? 'h1' ), [ 'h1', 'h2', 'h3' ], true )
			? (string) $settings['title_tag']
			: 'h1';

		$break_mode   = (string) ( $settings['accent_new_line'] ?? 'auto' );
		$break_accent = 'auto' === $break_mode ? ( 'yes' === $preset['break_accent'] ) : ( 'yes' === $break_mode );

		$bg_type    = (string) ( $settings['bg_type'] ?? 'image' );
		$custom_img = $settings['bg_image'] ?? [];
		$bg_img_url = is_array( $custom_img ) ? (string) ( $custom_img['url'] ?? '' ) : '';

		$show_cta       = 'yes' === ( $settings['show_cta'] ?? '' );
		$cta_text       = (string) ( $settings['cta_text'] ?? 'Conoce más' );
		$cta_url        = (string) ( $settings['cta_url']['url'] ?? '#' );
		$cta_external   = ! empty( $settings['cta_url']['is_external'] );
		$cta_nofollow   = ! empty( $settings['cta_url']['nofollow'] );
		$enable_roll    = 'yes' === ( $settings['enable_btn_roll'] ?? 'yes' );
		$enable_roll_mb = 'yes' === ( $settings['enable_btn_roll_mobile'] ?? '' );

		$root_classes = 'zfb-module zfb-hc zfb-hc--' . $style;
		if ( 'yes' === ( $settings['mini_mode'] ?? '' ) ) {
			$root_classes .= ' is-mini';
		}
		if ( ! $enable_roll ) {
			$root_classes .= ' is-no-roll';
		}
		if ( ! $enable_roll_mb ) {
			$root_classes .= ' is-no-roll-mobile';
		}

		$arrow_svg = '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 8h10"/><path d="M9 4l4 4-4 4"/></svg>';
		?>
		<section class="<?php echo esc_attr( $root_classes ); ?>">
			<div class="zfb-hc-card">
				<?php if ( 'video' === $bg_type && ! empty( $settings['bg_video_url']['url'] ) ) : ?>
					<div class="zfb-hc-video-wrap" aria-hidden="true">
						<video class="zfb-hc-video" autoplay muted loop playsinline preload="metadata">
							<source src="<?php echo esc_url( (string) $settings['bg_video_url']['url'] ); ?>">
						</video>
					</div>
				<?php elseif ( 'youtube' === $bg_type && ! empty( $settings['bg_youtube_url'] ) ) : ?>
					<?php $yt_id = $this->extract_youtube_id( (string) $settings['bg_youtube_url'] ); ?>
					<?php if ( '' !== $yt_id ) : ?>
						<div class="zfb-hc-video-wrap" aria-hidden="true">
							<iframe
								class="zfb-hc-yt-iframe"
								src="<?php echo esc_url( 'https://www.youtube.com/embed/' . $yt_id . '?autoplay=1&mute=1&loop=1&playlist=' . $yt_id . '&controls=0&showinfo=0&rel=0&playsinline=1&modestbranding=1' ); ?>"
								title="<?php echo esc_attr( (string) $preset['alt'] ); ?>"
								allow="autoplay; encrypted-media"
								tabindex="-1"
							></iframe>
						</div>
					<?php endif; ?>
				<?php elseif ( '' !== $bg_img_url ) : ?>
					<img
						class="zfb-hc-bg"
						src="<?php echo esc_url( $bg_img_url ); ?>"
						alt="<?php echo esc_attr( (string) $preset['alt'] ); ?>"
						fetchpriority="high"
						decoding="async"
					/>
				<?php endif; ?>

				<div class="zfb-hc-overlay" aria-hidden="true"></div>

				<div class="zfb-hc-content">
					<?php if ( ! $hide_eyebrow && '' !== trim( $eyebrow ) ) : ?>
						<div class="zfb-hc-eyebrow">
							<span class="zfb-hc-dot" aria-hidden="true"></span>
							<span><?php echo esc_html( $eyebrow ); ?></span>
						</div>
					<?php endif; ?>

					<?php if ( '' !== trim( $title_main ) || '' !== trim( $title_accent ) || '' !== trim( $title_suffix ) ) : ?>
						<<?php echo esc_html( $title_tag ); ?> class="zfb-hc-title">
							<?php if ( '' !== trim( $title_main ) ) : ?>
								<span class="zfb-hc-title-main"><?php echo nl2br( esc_html( $title_main ) ); ?></span>
							<?php endif; ?>
							<?php if ( '' !== trim( $title_accent ) ) : ?>
								<?php if ( ! $break_accent && '' !== trim( $title_main ) ) : ?>
									<?php echo ' '; ?>
								<?php endif; ?>
								<span class="zfb-hc-title-accent<?php echo $break_accent ? ' zfb-hc-title-break' : ''; ?>"><?php echo nl2br( esc_html( $title_accent ) ); ?></span>
							<?php endif; ?>
							<?php if ( '' !== trim( $title_suffix ) ) : ?>
								<?php if ( '' !== trim( $title_main ) || '' !== trim( $title_accent ) ) : ?>
									<?php echo ' '; ?>
								<?php endif; ?>
								<span class="zfb-hc-title-main"><?php echo nl2br( esc_html( $title_suffix ) ); ?></span>
							<?php endif; ?>
						</<?php echo esc_html( $title_tag ); ?>>
					<?php endif; ?>

					<?php if ( '' !== trim( $description ) ) : ?>
						<p class="zfb-hc-desc"><?php echo nl2br( esc_html( $description ) ); ?></p>
					<?php endif; ?>

					<?php if ( $show_cta && '' !== trim( $cta_text ) ) : ?>
						<?php
						$rel_parts = [];
						if ( $cta_external ) {
							$rel_parts[] = 'noopener';
							$rel_parts[] = 'noreferrer';
						}
						if ( $cta_nofollow ) {
							$rel_parts[] = 'nofollow';
						}
						?>
						<a
							class="zfb-hc-btn"
							href="<?php echo esc_url( $cta_url ); ?>"
							<?php echo $cta_external ? 'target="_blank"' : ''; ?>
							<?php echo ! empty( $rel_parts ) ? 'rel="' . esc_attr( implode( ' ', $rel_parts ) ) . '"' : ''; ?>
						>
							<span class="zfb-hc-btn-roll" data-text="<?php echo esc_attr( $cta_text ); ?>">
								<span class="zfb-hc-btn-roll-inner"><?php echo esc_html( $cta_text ); ?></span>
							</span>
							<span class="zfb-hc-btn-icon" aria-hidden="true"><?php echo $arrow_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						</a>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php
	}
}
