<?php
/**
 * Widget Elementor: ZFB Productos
 * Tarjeta blanca con fotografía a la izquierda y acordeón interactivo de productos a la derecha (700ms).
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

class ZFB_Products_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_products';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Productos', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-accordion';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'productos', 'destacados', 'easy office', 'contingencia', 'aeroespacial', 'zona franca' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-products' ];
	}

	public function get_script_depends(): array {
		return [ 'zfb-products' ];
	}

	protected function register_controls(): void {
		/* =====================================================================
		   CONTENIDO: ENCABEZADO Y PRODUCTOS
		   ===================================================================== */
		$this->start_controls_section(
			'section_content',
			[
				'label' => esc_html__( 'Contenido y productos', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'heading',
			[
				'label'       => esc_html__( 'Título (soporta <strong>)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Productos destacados',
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

		$repeater = new Repeater();

		$repeater->add_control(
			'image',
			[
				'label'   => esc_html__( 'Fotografía del producto', 'zfb-modules' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'default' => Plugin::get_default_media( 'productos-easy-office.webp' ),
			]
		);

		$repeater->add_control(
			'badge',
			[
				'label'   => esc_html__( 'Etiqueta / Categoría (píldora y subtítulo)', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic' => [ 'active' => true ],
				'default' => 'Easy Office',
			]
		);

		$repeater->add_control(
			'short_title',
			[
				'label'       => esc_html__( 'Título corto (cuando está colapsado)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Oficinas plug & play',
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'full_title',
			[
				'label'       => esc_html__( 'Título completo (cuando está expandido)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => 'Oficinas plug & play para empezar a operar',
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'description',
			[
				'label'       => esc_html__( 'Descripción', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 3,
				'default'     => 'Espacios de trabajo equipados y flexibles, con opciones desde un puesto, sin asumir CAPEX y listos para operar.',
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'btn_label',
			[
				'label'       => esc_html__( 'Texto del botón CTA (opcional)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => '',
				'placeholder' => 'Ej: Conozca Hyperscale Hub Bogotá',
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'btn_link',
			[
				'label'       => esc_html__( 'Enlace del botón CTA', 'zfb-modules' ),
				'type'        => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'placeholder' => 'https://',
				'default'     => [ 'url' => '#' ],
			]
		);

		$default_img = Plugin::get_default_media( 'productos-easy-office.webp' );

		$this->add_control(
			'items',
			[
				'label'       => esc_html__( 'Productos', 'zfb-modules' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ short_title }}} — {{{ badge }}}',
				'default'     => [
					[
						'image'       => $default_img,
						'badge'       => 'Easy Office',
						'short_title' => 'Oficinas plug & play',
						'full_title'  => 'Oficinas plug & play para empezar a operar',
						'description' => 'Espacios de trabajo equipados y flexibles, con opciones desde un puesto, sin asumir CAPEX y listos para operar.',
					],
					[
						'image'       => $default_img,
						'badge'       => 'Contingencia',
						'short_title' => 'Continuidad operativa',
						'full_title'  => 'Espacios que garantizan continuidad operativa',
						'description' => 'Oficinas equipadas y listas para operar, diseñadas para responder ante imprevistos y minimizar interrupciones.',
					],
					[
						'image'       => $default_img,
						'badge'       => 'Sector Aeroespacial',
						'short_title' => 'Infraestructura estratégica',
						'full_title'  => 'Infraestructura estratégica para impulsar la industria aeroespacial',
						'description' => 'Espacios para operaciones logísticas, mantenimiento, reparación, almacenamiento y distribución, potenciando competitividad y conectividad internacional.',
					],
				],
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
				'default'      => 'yes',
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
			'show_progress_bar',
			[
				'label'        => esc_html__( 'Animar progreso en la barra', 'zfb-modules' ),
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
					'{{WRAPPER}} .zfb-prod' => '--zfb-prod-duration: {{SIZE}}ms;',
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
				'selectors'  => [
					'{{WRAPPER}} .zfb-prod' => '--zfb-prod-btn-duration: {{SIZE}}ms;',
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
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Título:</b> Móvil <code>1.75rem</code> · Desktop <code>2.5rem</code> · ≥1920px <code>2.625–4rem</code><br>• <b>Título producto:</b> Móvil <code>1.5rem</code> · Desktop <code>1.75rem</code> · ≥1920px <code>1.875–2.75rem</code><br>• <b>Foto PC:</b> Altura mín. <code>28rem</code> · ≥1920px <code>32–46rem</code> · Animación <code>700ms</code></div>',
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
					'{{WRAPPER}} .zfb-prod-wrap' => 'padding-inline: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-prod-wrap' => 'max-width: {{SIZE}}{{UNIT}}; margin-inline: auto;',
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
					'{{WRAPPER}} .zfb-prod' => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'section_bg',
			[
				'label'     => esc_html__( 'Fondo de la sección', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-prod' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'accent_color',
			[
				'label'     => esc_html__( 'Color principal (acento global)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-prod' => '--zfb-prod-accent: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-prod-heading' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'heading_typography',
				'label'    => esc_html__( 'Tipografía del título principal', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-prod-heading',
			]
		);

		$this->add_control(
			'pill_bg',
			[
				'label'     => esc_html__( 'Fondo de la píldora (badge)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-prod-pill' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'pill_color',
			[
				'label'     => esc_html__( 'Color de texto de la píldora', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-prod-pill' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'pill_typography',
				'label'    => esc_html__( 'Tipografía de la píldora', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-prod-pill',
			]
		);

		$this->add_control(
			'item_title_color',
			[
				'label'     => esc_html__( 'Color título del producto (expandido)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-prod-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'item_title_typography',
				'label'    => esc_html__( 'Tipografía título de producto', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-prod-title',
			]
		);

		$this->add_control(
			'item_desc_color',
			[
				'label'     => esc_html__( 'Color de la descripción', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-prod-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'item_desc_typography',
				'label'    => esc_html__( 'Tipografía de la descripción', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-prod-desc',
			]
		);

		$this->add_control(
			'row_title_color',
			[
				'label'     => esc_html__( 'Color título colapsado', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-prod-row-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'row_title_typography',
				'label'    => esc_html__( 'Tipografía título colapsado', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-prod-row-title',
			]
		);

		$this->add_control(
			'row_sub_color',
			[
				'label'     => esc_html__( 'Color subtítulo colapsado', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-prod-row-sub' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'row_sub_typography',
				'label'    => esc_html__( 'Tipografía subtítulo colapsado', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-prod-row-sub',
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 3: TARJETA E IMAGEN
		   ===================================================================== */
		$this->start_controls_section(
			'style_card_section',
			[
				'label' => esc_html__( 'Tarjeta e imagen', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'card_bg',
			[
				'label'     => esc_html__( 'Fondo de la tarjeta', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-prod-card' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'card_padding',
			[
				'label'      => esc_html__( 'Relleno interno de la tarjeta', 'zfb-modules' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'rem', 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-prod-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .zfb-prod-card' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'media_min_height',
			[
				'label'      => esc_html__( 'Altura mínima de la fotografía', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 14, 'max' => 50, 'step' => 0.5 ],
					'px'  => [ 'min' => 220, 'max' => 800, 'step' => 10 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-prod-media' => 'min-height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'media_radius',
			[
				'label'      => esc_html__( 'Radio de esquinas de la fotografía', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0, 'max' => 3, 'step' => 0.125 ],
					'px'  => [ 'min' => 0, 'max' => 48 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-prod-media' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'divider_color',
			[
				'label'     => esc_html__( 'Color de líneas divisoras', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-prod-item' => 'border-bottom-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 4: FLECHAS, CONTADOR Y BARRA DE PROGRESO
		   ===================================================================== */
		$this->start_controls_section(
			'style_nav_section',
			[
				'label' => esc_html__( 'Flechas y barra de progreso', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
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
				'selectors'  => [
					'{{WRAPPER}} .zfb-prod button.zfb-prod-arrow' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'arrow_color',
			[
				'label'     => esc_html__( 'Color de flechas y borde', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-prod button.zfb-prod-arrow' => 'color: {{VALUE}} !important; border-color: {{VALUE}} !important;',
					'{{WRAPPER}} .zfb-prod-row-icon'              => 'color: {{VALUE}}; border-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'counter_color',
			[
				'label'     => esc_html__( 'Color del contador (01 / 03)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-prod-counter' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'counter_typography',
				'label'    => esc_html__( 'Tipografía del contador', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-prod-counter',
			]
		);

		$this->add_control(
			'bar_track_color',
			[
				'label'     => esc_html__( 'Color de barra inactiva', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-prod-seg' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'bar_active_color',
			[
				'label'     => esc_html__( 'Color de barra activa', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-prod.has-autoplay .zfb-prod-seg::after' => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .zfb-prod:not(.has-autoplay) .zfb-prod-seg.is-active' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_bg',
			[
				'label'     => esc_html__( 'Fondo del botón CTA', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-prod a.zfb-prod-btn' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_color',
			[
				'label'     => esc_html__( 'Color de texto del botón CTA', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-prod a.zfb-prod-btn' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'btn_typography',
				'label'    => esc_html__( 'Tipografía del botón CTA', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-prod a.zfb-prod-btn',
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings    = $this->get_settings_for_display();
		$heading     = trim( (string) ( $settings['heading'] ?? '' ) );
		$heading_tag = in_array( (string) ( $settings['heading_tag'] ?? 'h2' ), [ 'h1', 'h2', 'h3' ], true ) ? (string) $settings['heading_tag'] : 'h2';
		$items       = is_array( $settings['items'] ?? null ) ? $settings['items'] : [];
		$total       = count( $items );

		if ( 0 === $total ) {
			return;
		}

		$allowed_html = [
			'strong' => [],
			'b'      => [],
			'br'     => [],
			'span'   => [ 'class' => [] ],
		];

		$prev_svg = '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 8H3"/><path d="M7 4L3 8l4 4"/></svg>';
		$next_svg = '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 8h10"/><path d="M9 4l4 4-4 4"/></svg>';
		$diag_svg = '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 11.5L11.5 4.5"/><path d="M6 4.5h5.5V10"/></svg>';
		$autoplay       = ( 'yes' === ( $settings['autoplay'] ?? 'yes' ) ) && $total > 1;
		$pause_hover    = $autoplay && ( 'yes' === ( $settings['pause_on_hover'] ?? 'yes' ) );
		$show_progress  = $autoplay && ( 'yes' === ( $settings['show_progress_bar'] ?? 'yes' ) );
		$effect         = in_array( (string) ( $settings['transition_effect'] ?? 'fade' ), [ 'fade', 'zoom', 'slide' ], true ) ? (string) $settings['transition_effect'] : 'fade';
		$autoplay_sec   = max( 2, min( 30, (int) ( $settings['autoplay_delay'] ?? 6 ) ) );
		$autoplay_ms    = $autoplay_sec * 1000;
		$section_class  = 'zfb-module zfb-prod zfb-prod--fx-' . $effect . ( $show_progress ? ' has-autoplay' : '' );
		?>
		<section
			class="<?php echo esc_attr( $section_class ); ?>"
			data-autoplay="<?php echo $autoplay ? '1' : '0'; ?>"
			data-pause-hover="<?php echo $pause_hover ? '1' : '0'; ?>"
			data-autoplay-delay="<?php echo esc_attr( (string) $autoplay_ms ); ?>"
			style="--zfb-prod-autoplay: <?php echo esc_attr( (string) $autoplay_ms ); ?>ms;"
		>
			<div class="zfb-prod-wrap">
				<header class="zfb-prod-header">
					<?php if ( '' !== $heading ) : ?>
						<<?php echo esc_html( $heading_tag ); ?> class="zfb-prod-heading">
							<?php echo wp_kses( $heading, $allowed_html ); ?>
						</<?php echo esc_html( $heading_tag ); ?>>
					<?php endif; ?>

					<?php if ( $total > 1 ) : ?>
						<div class="zfb-prod-nav-desktop">
							<button type="button" class="zfb-prod-arrow" data-prod-prev aria-label="<?php esc_attr_e( 'Anterior', 'zfb-modules' ); ?>"><?php echo $prev_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
							<button type="button" class="zfb-prod-arrow" data-prod-next aria-label="<?php esc_attr_e( 'Siguiente', 'zfb-modules' ); ?>"><?php echo $next_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
						</div>
					<?php endif; ?>
				</header>

				<div class="zfb-prod-card">
					<div class="zfb-prod-media">
						<?php foreach ( $items as $idx => $item ) : ?>
							<?php
							$img_url = ! empty( $item['image']['url'] ) ? (string) $item['image']['url'] : '';
							$alt     = trim( (string) ( $item['full_title'] ?? $item['short_title'] ?? 'Producto ZFB' ) );
							?>
							<?php if ( '' !== $img_url ) : ?>
								<img
									class="zfb-prod-img<?php echo 0 === $idx ? ' is-active' : ''; ?>"
									src="<?php echo esc_url( $img_url ); ?>"
									alt="<?php echo esc_attr( wp_strip_all_tags( $alt ) ); ?>"
									loading="lazy"
									decoding="async"
								/>
							<?php endif; ?>
						<?php endforeach; ?>
					</div>

					<div class="zfb-prod-list">
						<?php foreach ( $items as $idx => $item ) : ?>
							<?php
							$badge       = trim( (string) ( $item['badge'] ?? '' ) );
							$short_title = trim( (string) ( $item['short_title'] ?? '' ) );
							$full_title  = trim( (string) ( $item['full_title'] ?? '' ) );
							$desc        = trim( (string) ( $item['description'] ?? '' ) );
							$is_first    = 0 === $idx;
							?>
							<div class="zfb-prod-item<?php echo $is_first ? ' is-active' : ''; ?>">
								<button type="button" class="zfb-prod-row" aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>">
									<span class="zfb-prod-row-text">
										<span class="zfb-prod-row-title"><?php echo esc_html( '' !== $short_title ? $short_title : $full_title ); ?></span>
										<?php if ( '' !== $badge ) : ?>
											<span class="zfb-prod-row-sub"><?php echo esc_html( $badge ); ?></span>
										<?php endif; ?>
									</span>
									<span class="zfb-prod-row-icon" aria-hidden="true"><?php echo $diag_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								</button>

								<div class="zfb-prod-expanded-wrap">
									<div class="zfb-prod-expanded-inner">
										<div class="zfb-prod-expanded">
											<?php if ( '' !== $badge ) : ?>
												<span class="zfb-prod-pill">
													<span class="zfb-prod-pill-dot" aria-hidden="true"></span>
													<span><?php echo esc_html( $badge ); ?></span>
												</span>
											<?php endif; ?>

											<?php if ( '' !== $full_title ) : ?>
												<h3 class="zfb-prod-title"><?php echo wp_kses( nl2br( $full_title ), $allowed_html ); ?></h3>
											<?php endif; ?>

											<?php if ( '' !== $desc ) : ?>
												<p class="zfb-prod-desc"><?php echo wp_kses( nl2br( $desc ), $allowed_html ); ?></p>
											<?php endif; ?>

											<?php
											$btn_label  = trim( (string) ( $item['btn_label'] ?? '' ) );
											$btn_url    = ! empty( $item['btn_link']['url'] ) ? (string) $item['btn_link']['url'] : '#';
											$btn_target = ! empty( $item['btn_link']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
											?>
											<?php if ( '' !== $btn_label ) : ?>
												<div class="zfb-prod-cta-wrap">
													<a class="zfb-prod-btn" href="<?php echo esc_url( $btn_url ); ?>"<?php echo $btn_target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
														<span class="zfb-prod-btn-roll" data-text="<?php echo esc_attr( $btn_label ); ?>">
															<span class="zfb-prod-btn-roll-inner"><?php echo esc_html( $btn_label ); ?></span>
														</span>
														<span class="zfb-prod-btn-icon" aria-hidden="true"><?php echo $next_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
													</a>
												</div>
											<?php endif; ?>
										</div>
									</div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>

				<?php if ( $total > 1 ) : ?>
					<div class="zfb-prod-footer">
						<div class="zfb-prod-segs" role="tablist" aria-label="<?php esc_attr_e( 'Navegación de productos', 'zfb-modules' ); ?>">
							<?php for ( $i = 0; $i < $total; $i++ ) : ?>
								<span class="zfb-prod-seg<?php echo 0 === $i ? ' is-active' : ''; ?>"></span>
							<?php endfor; ?>
						</div>

						<div class="zfb-prod-mobile-bar">
							<span class="zfb-prod-counter"><?php echo esc_html( sprintf( '01 / %02d', $total ) ); ?></span>
							<div class="zfb-prod-nav-mobile">
								<button type="button" class="zfb-prod-arrow" data-prod-prev aria-label="<?php esc_attr_e( 'Anterior', 'zfb-modules' ); ?>"><?php echo $prev_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
								<button type="button" class="zfb-prod-arrow" data-prod-next aria-label="<?php esc_attr_e( 'Siguiente', 'zfb-modules' ); ?>"><?php echo $next_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
							</div>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
