<?php
/**
 * Widget Elementor: ZFB Estadísticas (Estilos General y Negocios).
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

class ZFB_Stats_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_stats';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Estadísticas', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-counter';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'estadisticas', 'cifras', 'bento', 'stats', 'zona franca' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-stats' ];
	}

	public function get_script_depends(): array {
		return [ 'zfb-stats' ];
	}

	protected function register_controls(): void {
		/* =====================================================================
		   CONTENIDO 1: ESTILO Y ENCABEZADO
		   ===================================================================== */
		$this->start_controls_section(
			'section_header',
			[
				'label' => esc_html__( 'Estilo y encabezado', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'stats_style',
			[
				'label'   => esc_html__( 'Estilo del módulo', 'zfb-modules' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'general',
				'options' => [
					'general'  => esc_html__( 'General (Verde / Amarillo / Blanco + Glassmorphism)', 'zfb-modules' ),
					'negocios' => esc_html__( 'Negocios (Azul marino / Verde / Naranja + Foto)', 'zfb-modules' ),
				],
			]
		);

		$this->add_control(
			'heading',
			[
				'label'       => esc_html__( 'Título (soporta <strong> para negrita)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 3,
				'default'     => 'Experiencia que <strong>impulsa</strong> el desarrollo industrial, logístico y tecnológico del país',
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
				'label'       => esc_html__( 'Descripción derecha (opcional, usada en Negocios)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 3,
				'default'     => '',
				'placeholder' => 'Operamos 36% del mercado en Colombia y acompañamos empresas en distintos sectores económicos bajo el régimen franco.',
				'label_block' => true,
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 2: TARJETAS DE CIFRAS Y FOTO
		   ===================================================================== */
		$this->start_controls_section(
			'section_cards',
			[
				'label' => esc_html__( 'Tarjetas de estadísticas', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'card1_heading',
			[
				'label' => esc_html__( 'Tarjeta 1 (Principal izquierda)', 'zfb-modules' ),
				'type'  => Controls_Manager::HEADING,
			]
		);

		$this->add_control(
			'stat1_value',
			[
				'label'   => esc_html__( 'Cifra 1', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default' => '40/110',
			]
		);

		$this->add_control(
			'stat1_label',
			[
				'label'       => esc_html__( 'Descripción 1', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => 'Líderes en la operación de zonas francas en Colombia',
				'label_block' => true,
			]
		);

		$this->add_control(
			'show_shapes',
			[
				'label'        => esc_html__( 'Mostrar cápsulas animadas al hacer scroll', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'enable_counter',
			[
				'label'        => esc_html__( 'Animar cifras (contador al hacer scroll)', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'counter_duration',
			[
				'label'      => esc_html__( 'Duración del contador (ms)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [
					'ms' => [ 'min' => 400, 'max' => 3000, 'step' => 100 ],
				],
				'default'    => [ 'unit' => 'ms', 'size' => 1400 ],
				'condition'  => [ 'enable_counter' => 'yes' ],
			]
		);

		$this->add_control(
			'card2_heading',
			[
				'label'     => esc_html__( 'Tarjeta 2 (Centro arriba)', 'zfb-modules' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'stat2_value',
			[
				'label'   => esc_html__( 'Cifra 2', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default' => '+500',
			]
		);

		$this->add_control(
			'stat2_label',
			[
				'label'       => esc_html__( 'Descripción 2', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => 'clientes que han confiado sus negocios e inversiones',
				'label_block' => true,
			]
		);

		$this->add_control(
			'card3_heading',
			[
				'label'     => esc_html__( 'Tarjeta 3 (Centro abajo)', 'zfb-modules' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'stat3_value',
			[
				'label'   => esc_html__( 'Cifra 3', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default' => '6 países',
			]
		);

		$this->add_control(
			'stat3_label',
			[
				'label'       => esc_html__( 'Descripción 3', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => 'con presencia, proyectos e inversiones',
				'label_block' => true,
			]
		);

		$this->add_control(
			'card4_heading',
			[
				'label'     => esc_html__( 'Tarjeta 4 (Foto derecha)', 'zfb-modules' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'media_image',
			[
				'label'   => esc_html__( 'Imagen (opcional, usa imagen por defecto del estilo)', 'zfb-modules' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic'     => [ 'active' => true ],
				'default' => \ZFB_Modules\Plugin::get_default_media( 'stats-general.webp' ),
			]
		);

		$this->add_control(
			'media_alt',
			[
				'label'   => esc_html__( 'Texto alternativo (SEO alt)', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default' => 'Infraestructura Grupo Zona Franca de Bogotá',
			]
		);

		$this->add_control(
			'show_glass_panel',
			[
				'label'        => esc_html__( 'Mostrar panel Glassmorphism con cifra', 'zfb-modules' ),
				'description'  => esc_html__( 'En Estilo General se muestra por defecto; en Estilo Negocios puede desactivarse para dejar solo la foto.', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'stat4_value',
			[
				'label'     => esc_html__( 'Cifra 4 (Glassmorphism)', 'zfb-modules' ),
				'type'      => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'   => '+ 500.000 m²',
				'condition' => [ 'show_glass_panel' => 'yes' ],
			]
		);

		$this->add_control(
			'stat4_label',
			[
				'label'       => esc_html__( 'Descripción 4 (Glassmorphism)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 3,
				'default'     => 'construidos en proyectos industriales, logísticos, tecnológicos y empresariales.',
				'label_block' => true,
				'condition'   => [ 'show_glass_panel' => 'yes' ],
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
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Grid Bento:</b> Desktop <code>30rem</code> · ≥1920px <code>38–54rem</code><br>• <b>Cifra grande:</b> Móvil <code>5rem</code> (80px) · Desktop <code>6.75rem</code> (108px) · ≥1920px <code>7–10.5rem</code><br>• <b>Cifra media:</b> Móvil <code>3.25rem</code> (52px) · Desktop <code>4.5rem</code> (72px) · ≥1920px <code>4.75–7rem</code></div>',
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
					'{{WRAPPER}} .zfb-stats-wrap' => 'padding-inline: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-stats-wrap' => 'padding-inline: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .zfb-stats' => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'card_radius',
			[
				'label'      => esc_html__( 'Radio de borde de tarjetas', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0, 'max' => 4, 'step' => 0.25 ],
					'px'  => [ 'min' => 0, 'max' => 64 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-stats-card' => 'border-radius: {{SIZE}}{{UNIT}};',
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
					'ms' => [ 'min' => 250, 'max' => 1600, 'step' => 50 ],
				],
				'default'    => [ 'unit' => 'ms', 'size' => 700 ],
				'condition'  => [ 'show_shapes' => 'yes' ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-stats-grid' => '--zfb-stats-shapes-duration: {{SIZE}}ms;',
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
				'selector' => '{{WRAPPER}} .zfb-stats-heading',
			]
		);

		$this->add_responsive_control(
			'heading_color',
			[
				'label'     => esc_html__( 'Color del título', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-stats-heading' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'subtitle_typography',
				'label'    => esc_html__( 'Tipografía descripción derecha', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-stats-subtitle',
			]
		);

		$this->add_responsive_control(
			'subtitle_color',
			[
				'label'     => esc_html__( 'Color descripción derecha', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-stats-subtitle' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 3: COLORES Y TIPOGRAFÍAS DE TARJETAS
		   ===================================================================== */
		$this->start_controls_section(
			'style_cards',
			[
				'label' => esc_html__( 'Colores y tipografías de tarjetas', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'card1_bg',
			[
				'label'     => esc_html__( 'Fondo Tarjeta 1', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-stats-card--primary' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'card1_color',
			[
				'label'     => esc_html__( 'Color texto Tarjeta 1', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-stats-card--primary' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'card2_bg',
			[
				'label'     => esc_html__( 'Fondo Tarjeta 2', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-stats-card--secondary' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'card2_color',
			[
				'label'     => esc_html__( 'Color texto Tarjeta 2', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-stats-card--secondary' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'card3_bg',
			[
				'label'     => esc_html__( 'Fondo Tarjeta 3', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-stats-card--tertiary' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'card3_value_color',
			[
				'label'     => esc_html__( 'Color cifra Tarjeta 3', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-stats-card--tertiary .zfb-stats-value' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'card3_label_color',
			[
				'label'     => esc_html__( 'Color descripción Tarjeta 3', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-stats-card--tertiary .zfb-stats-label' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'primary_value_typography',
				'label'     => esc_html__( 'Tipografía cifra principal (Tarjeta 1)', 'zfb-modules' ),
				'separator' => 'before',
				'selector'  => '{{WRAPPER}} .zfb-stats-card--primary .zfb-stats-value',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'secondary_value_typography',
				'label'    => esc_html__( 'Tipografía cifras secundarias (Tarjetas 2 y 3)', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-stats-card--secondary .zfb-stats-value, {{WRAPPER}} .zfb-stats-card--tertiary .zfb-stats-value',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'labels_typography',
				'label'    => esc_html__( 'Tipografía descripciones', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-stats-label',
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings    = $this->get_settings_for_display();
		$style       = 'negocios' === (string) ( $settings['stats_style'] ?? 'general' ) ? 'negocios' : 'general';
		$heading     = (string) ( $settings['heading'] ?? '' );
		$heading_tag = in_array( (string) ( $settings['heading_tag'] ?? 'h2' ), [ 'h1', 'h2', 'h3' ], true ) ? (string) $settings['heading_tag'] : 'h2';
		$subtitle    = (string) ( $settings['subtitle'] ?? '' );
		$show_shapes      = 'yes' === ( $settings['show_shapes'] ?? 'yes' );
		$show_glass       = 'yes' === ( $settings['show_glass_panel'] ?? 'yes' );
		$enable_counter   = 'yes' === ( $settings['enable_counter'] ?? 'yes' );
		$counter_duration = isset( $settings['counter_duration']['size'] ) ? max( 400, (int) $settings['counter_duration']['size'] ) : 1400;
		$is_editor        = \Elementor\Plugin::$instance->editor->is_edit_mode();

		$default_media = 'negocios' === $style
			? ZFB_MODULES_URL . 'assets/img/stats-negocios.webp'
			: ZFB_MODULES_URL . 'assets/img/stats-general.webp';
		$media_url     = ! empty( $settings['media_image']['url'] ) ? (string) $settings['media_image']['url'] : $default_media;
		$media_alt     = (string) ( $settings['media_alt'] ?? 'Grupo Zona Franca de Bogotá' );

		$allowed_html = [
			'strong' => [],
			'b'      => [],
			'br'     => [],
			'span'   => [ 'class' => [] ],
		];

		$grid_classes = 'zfb-stats-grid zfb-stats--' . $style;
		if ( $is_editor ) {
			$grid_classes .= ' is-visible';
		}
		?>
		<section class="zfb-module zfb-stats">
			<div class="zfb-stats-wrap">
				<?php if ( '' !== $heading || '' !== $subtitle ) : ?>
					<header class="zfb-stats-header<?php echo '' !== $subtitle ? ' has-subtitle' : ''; ?>">
						<?php if ( '' !== $heading ) : ?>
							<<?php echo esc_html( $heading_tag ); ?> class="zfb-stats-heading">
								<?php echo wp_kses( $heading, $allowed_html ); ?>
							</<?php echo esc_html( $heading_tag ); ?>>
						<?php endif; ?>

						<?php if ( '' !== $subtitle ) : ?>
							<p class="zfb-stats-subtitle"><?php echo esc_html( $subtitle ); ?></p>
						<?php endif; ?>
					</header>
				<?php endif; ?>

				<div
					class="<?php echo esc_attr( $grid_classes ); ?>"
					data-zfb-stats-reveal
					data-counter="<?php echo $enable_counter ? '1' : '0'; ?>"
					data-counter-duration="<?php echo esc_attr( (string) $counter_duration ); ?>"
				>
					<!-- Columna 1: Tarjeta principal con cápsulas animadas -->
					<article class="zfb-stats-card zfb-stats-card--primary">
						<?php if ( $show_shapes ) : ?>
							<div class="zfb-stats-shapes" aria-hidden="true">
								<span class="zfb-stats-shape zfb-stats-shape-1"></span>
								<span class="zfb-stats-shape zfb-stats-shape-2"></span>
								<span class="zfb-stats-shape zfb-stats-shape-3"></span>
							</div>
						<?php endif; ?>
						<div class="zfb-stats-card-body">
							<?php if ( ! empty( $settings['stat1_value'] ) ) : ?>
								<span class="zfb-stats-value"><?php echo esc_html( (string) $settings['stat1_value'] ); ?></span>
							<?php endif; ?>
							<?php if ( ! empty( $settings['stat1_label'] ) ) : ?>
								<p class="zfb-stats-label"><?php echo esc_html( (string) $settings['stat1_label'] ); ?></p>
							<?php endif; ?>
						</div>
					</article>

					<!-- Columna 2: Dos tarjetas medianas apiladas -->
					<div class="zfb-stats-col-mid">
						<article class="zfb-stats-card zfb-stats-card--secondary">
							<div class="zfb-stats-card-body">
								<?php if ( ! empty( $settings['stat2_value'] ) ) : ?>
									<span class="zfb-stats-value"><?php echo esc_html( (string) $settings['stat2_value'] ); ?></span>
								<?php endif; ?>
								<?php if ( ! empty( $settings['stat2_label'] ) ) : ?>
									<p class="zfb-stats-label"><?php echo esc_html( (string) $settings['stat2_label'] ); ?></p>
								<?php endif; ?>
							</div>
						</article>

						<article class="zfb-stats-card zfb-stats-card--tertiary">
							<div class="zfb-stats-card-body">
								<?php if ( ! empty( $settings['stat3_value'] ) ) : ?>
									<span class="zfb-stats-value"><?php echo esc_html( (string) $settings['stat3_value'] ); ?></span>
								<?php endif; ?>
								<?php if ( ! empty( $settings['stat3_label'] ) ) : ?>
									<p class="zfb-stats-label"><?php echo esc_html( (string) $settings['stat3_label'] ); ?></p>
								<?php endif; ?>
							</div>
						</article>
					</div>

					<!-- Columna 3: Tarjeta vertical de foto + panel Glassmorphism opcional -->
					<article class="zfb-stats-card zfb-stats-card--media">
						<img
							class="zfb-stats-bg"
							src="<?php echo esc_url( $media_url ); ?>"
							alt="<?php echo esc_attr( $media_alt ); ?>"
							loading="lazy"
							decoding="async"
						/>
						<?php if ( $show_glass && ( ! empty( $settings['stat4_value'] ) || ! empty( $settings['stat4_label'] ) ) ) : ?>
							<div class="zfb-stats-glass">
								<?php if ( ! empty( $settings['stat4_value'] ) ) : ?>
									<span class="zfb-stats-value zfb-stats-value--glass"><?php echo esc_html( (string) $settings['stat4_value'] ); ?></span>
								<?php endif; ?>
								<?php if ( ! empty( $settings['stat4_label'] ) ) : ?>
									<p class="zfb-stats-label zfb-stats-label--glass"><?php echo esc_html( (string) $settings['stat4_label'] ); ?></p>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</article>
				</div>
			</div>
		</section>
		<?php
	}
}
