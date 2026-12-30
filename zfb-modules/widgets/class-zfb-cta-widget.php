<?php
/**
 * Widget de Elementor: ZFB CTA (General y Unidades de Negocio) con animación scroll de cápsulas
 * y botón bajo Estándar Universal ZFB (text-roll + controles completos).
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

final class CTA_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_cta';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB CTA', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-call-to-action';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'cta', 'banner', 'contacto', 'llamado a la accion' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-cta' ];
	}

	public function get_script_depends(): array {
		return [ 'zfb-cta' ];
	}

	protected function register_controls(): void {
		/* =====================================================================
		   CONTENIDO 1: CONFIGURACIÓN GENERAL Y TEXTOS
		   ===================================================================== */
		$this->start_controls_section(
			'section_content',
			[
				'label' => esc_html__( 'Contenido', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'business_unit',
			[
				'label'   => esc_html__( 'Unidad de negocio (Tema)', 'zfb-modules' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'general',
				'options' => [
					'general'      => esc_html__( 'General (Verde ZF)', 'zfb-modules' ),
					'consultoria'  => esc_html__( 'Consultoría (Naranja)', 'zfb-modules' ),
					'operador'     => esc_html__( 'Operación de Zonas Francas (Azul pizarra)', 'zfb-modules' ),
					'inmobiliario' => esc_html__( 'Gestor Inmobiliario (Verde petróleo)', 'zfb-modules' ),
					'constructora' => esc_html__( 'Gerencia de Proyectos y Construcción (Rojo naranja)', 'zfb-modules' ),
				],
			]
		);

		$this->add_control(
			'title_line_1',
			[
				'label'   => esc_html__( 'Título (Línea 1)', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default' => esc_html__( 'Hablemos del próximo paso', 'zfb-modules' ),
			]
		);

		$this->add_control(
			'title_line_2',
			[
				'label'   => esc_html__( 'Título destacado (Línea 2)', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default' => esc_html__( 'de su empresa', 'zfb-modules' ),
			]
		);
		$this->add_control(
			'title_line_3',
			[
				'label'       => esc_html__( 'Título — Parte final (blanco, opcional)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => '',
				'description' => esc_html__( 'Para títulos en 3 partes: blanco + destacado + blanco (ej. Consultoría).', 'zfb-modules' ),
			]
		);

		$this->add_control(
			'title_inline',
			[
				'label'   => esc_html__( 'Disposición del título', 'zfb-modules' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'auto',
				'options' => [
					'auto'   => esc_html__( 'Automático (en línea si hay 3 partes)', 'zfb-modules' ),
					'inline' => esc_html__( 'En la misma línea (corrido)', 'zfb-modules' ),
					'block'  => esc_html__( 'En líneas separadas', 'zfb-modules' ),
				],
			]
		);

		$this->add_control(
			'btn_style',
			[
				'label'   => esc_html__( 'Estilo del botón', 'zfb-modules' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'auto',
				'options' => [
					'auto'  => esc_html__( 'Automático (Glass en Consultoría, Sólido en General)', 'zfb-modules' ),
					'glass' => esc_html__( 'Glassmorphism traslúcido (PC y Móvil)', 'zfb-modules' ),
					'solid' => esc_html__( 'Sólido blanco', 'zfb-modules' ),
				],
			]
		);

		$this->add_control(
			'title_tag',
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
				'label'   => esc_html__( 'Subtítulo', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'    => 2,
				'default' => esc_html__( 'Cuéntenos cuál es su necesidad y reciba orientación.', 'zfb-modules' ),
			]
		);

		$this->add_control(
			'btn_label',
			[
				'label'     => esc_html__( 'Texto del botón', 'zfb-modules' ),
				'type'      => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'   => esc_html__( 'Quiero ser contactado', 'zfb-modules' ),
				'separator' => 'before',
			]
		);

		$this->add_control(
			'btn_url',
			[
				'label'   => esc_html__( 'Enlace del botón', 'zfb-modules' ),
				'type'    => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'default' => [ 'url' => '#contacto' ],
			]
		);

		$this->add_control(
			'show_shapes',
			[
				'label'        => esc_html__( 'Mostrar formas animadas de fondo', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 1: CONTENEDOR, MÁRGENES Y ANIMACIÓN DE FONDO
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
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Altura tarjeta:</b> Desktop <code>26rem</code> · ≥1920px <code>32–48rem</code><br>• <b>Título:</b> Móvil <code>1.75rem</code> (28px) · Tablet <code>2.125rem</code> · Desktop <code>2.5rem</code> · ≥1920px <code>2.625–4rem</code><br>• <b>Botón:</b> <code>0.9375rem</code> (15px) · ≥1920px <code>1–1.45rem</code></div>',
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
					'wide'    => esc_html__( 'Wide (más pegado al borde)', 'zfb-modules' ),
					'flush'   => esc_html__( 'Hasta el borde (0)', 'zfb-modules' ),
				],
				'selectors_dictionary' => [
					'default' => 'var(--zfb-margin-x)',
					'wide'    => 'var(--zfb-margin-x-wide)',
					'flush'   => '0px',
				],
				'selectors'            => [
					'{{WRAPPER}} .zfb-cta-wrap' => 'padding-inline: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-cta-wrap' => 'padding-inline: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'card_bg',
			[
				'label'     => esc_html__( 'Color de fondo personalizado', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cta-card' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'card_radius',
			[
				'label'      => esc_html__( 'Radio de borde', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0, 'max' => 5, 'step' => 0.25 ],
					'px'  => [ 'min' => 0, 'max' => 80 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-cta-card' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'card_min_height',
			[
				'label'      => esc_html__( 'Altura mínima', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px', 'vh' ],
				'range'      => [
					'rem' => [ 'min' => 14, 'max' => 45, 'step' => 0.5 ],
					'px'  => [ 'min' => 220, 'max' => 720 ],
					'vh'  => [ 'min' => 20, 'max' => 80 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-cta-card' => 'min-height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'card_padding',
			[
				'label'      => esc_html__( 'Padding interno', 'zfb-modules' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'rem', 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-cta-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'shapes_duration',
			[
				'label'      => esc_html__( 'Velocidad animación formas (ms)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [
					'ms' => [ 'min' => 300, 'max' => 1600, 'step' => 50 ],
				],
				'default'    => [ 'unit' => 'ms', 'size' => 700 ],
				'condition'  => [ 'show_shapes' => 'yes' ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-cta-card' => '--zfb-cta-shapes-duration: {{SIZE}}ms;',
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
				'label' => esc_html__( 'Título y subtítulo', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'label'    => esc_html__( 'Tipografía del título', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-cta-title',
			]
		);

		$this->add_responsive_control(
			'title_color',
			[
				'label'     => esc_html__( 'Color título (Línea 1)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cta-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'title_accent_color',
			[
				'label'     => esc_html__( 'Color título destacado (Línea 2)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cta-title-accent' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'subtitle_typography',
				'label'    => esc_html__( 'Tipografía del subtítulo', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-cta-subtitle',
			]
		);

		$this->add_control(
			'subtitle_color',
			[
				'label'     => esc_html__( 'Color subtítulo', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cta-subtitle' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 3: BOTÓN CTA (ESTÁNDAR UNIVERSAL ZFB)
		   ===================================================================== */
		$this->start_controls_section(
			'style_button',
			[
				'label' => esc_html__( 'Botón CTA', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'btn_typography',
				'selector' => '{{WRAPPER}} .zfb-cta a.zfb-cta-btn',
			]
		);

		$this->add_control(
			'btn_color',
			[
				'label'     => esc_html__( 'Color de texto', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cta a.zfb-cta-btn' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_bg',
			[
				'label'     => esc_html__( 'Color de fondo', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cta a.zfb-cta-btn' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_hover_color',
			[
				'label'     => esc_html__( 'Color de texto (Hover)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cta a.zfb-cta-btn' => '--zfb-btn-hover-color: {{VALUE}};',
					'{{WRAPPER}} .zfb-cta a.zfb-cta-btn:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_hover_bg',
			[
				'label'     => esc_html__( 'Color de fondo (Hover)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cta a.zfb-cta-btn:hover' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_icon_bg',
			[
				'label'     => esc_html__( 'Fondo del círculo ícono', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cta .zfb-cta-btn-icon' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_icon_color',
			[
				'label'     => esc_html__( 'Color de la flecha', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cta .zfb-cta-btn-icon' => 'color: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-cta a.zfb-cta-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .zfb-cta a.zfb-cta-btn' => 'border-radius: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .zfb-cta .zfb-cta-btn-icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .zfb-cta .zfb-cta-btn-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .zfb-cta a.zfb-cta-btn' => '--zfb-btn-roll-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings      = $this->get_settings_for_display();
		$unit          = (string) ( $settings['business_unit'] ?? 'general' );
		$title_1       = (string) ( $settings['title_line_1'] ?? '' );
		$title_2       = (string) ( $settings['title_line_2'] ?? '' );
		$title_3       = (string) ( $settings['title_line_3'] ?? '' );
		$title_inline  = (string) ( $settings['title_inline'] ?? 'auto' );
		$btn_style     = (string) ( $settings['btn_style'] ?? 'auto' );
		$title_tag     = in_array( (string) ( $settings['title_tag'] ?? 'h2' ), [ 'h1', 'h2', 'h3' ], true ) ? (string) $settings['title_tag'] : 'h2';
		$subtitle      = (string) ( $settings['subtitle'] ?? '' );
		$btn_label     = (string) ( $settings['btn_label'] ?? '' );
		$btn_url       = ! empty( $settings['btn_url']['url'] ) ? (string) $settings['btn_url']['url'] : '#';
		$btn_target    = ! empty( $settings['btn_url']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
		$show_shapes        = 'yes' === ( $settings['show_shapes'] ?? 'yes' );
		$enable_roll        = 'yes' === ( $settings['enable_btn_roll'] ?? 'yes' );
		$enable_roll_mobile = 'yes' === ( $settings['enable_btn_roll_mobile'] ?? '' );
		$is_editor          = \Elementor\Plugin::$instance->editor->is_edit_mode();
		$card_classes       = 'zfb-cta-card';
		if ( $is_editor ) {
			$card_classes .= ' is-visible';
		}
		if ( ! $enable_roll ) {
			$card_classes .= ' is-no-roll';
		}
		if ( ! $enable_roll_mobile ) {
			$card_classes .= ' is-no-roll-mobile';
		}
		$use_inline = 'inline' === $title_inline || ( 'auto' === $title_inline && '' !== trim( $title_3 ) );
		if ( $use_inline ) {
			$card_classes .= ' is-title-inline';
		}
		$use_glass = 'glass' === $btn_style || ( 'auto' === $btn_style && in_array( $unit, [ 'consultoria', 'operador', 'inmobiliario' ], true ) );
		if ( $use_glass ) {
			$card_classes .= ' is-btn-glass';
		}
		?>
		<section class="zfb-module zfb-cta" data-zfb-unit="<?php echo esc_attr( $unit ); ?>">
			<div class="zfb-cta-wrap">
				<div class="<?php echo esc_attr( $card_classes ); ?>" data-zfb-cta-reveal>
					<?php if ( $show_shapes ) : ?>
						<div class="zfb-cta-shapes" aria-hidden="true">
							<span class="zfb-cta-shape zfb-cta-shape-1"></span>
							<span class="zfb-cta-shape zfb-cta-shape-2"></span>
							<span class="zfb-cta-shape zfb-cta-shape-3"></span>
							<span class="zfb-cta-shape zfb-cta-shape-4"></span>
						</div>
					<?php endif; ?>

					<div class="zfb-cta-content">
						<?php if ( '' !== $title_1 || '' !== $title_2 || '' !== $title_3 ) : ?>
							<?php $cta_br = [ 'br' => [] ]; ?>
							<<?php echo esc_html( $title_tag ); ?> class="zfb-cta-title">
								<?php if ( '' !== $title_1 ) : ?>
									<span class="zfb-cta-title-main"><?php echo wp_kses( $title_1, $cta_br ); ?></span>
								<?php endif; ?>
								<?php if ( '' !== $title_2 ) : ?>
									<?php if ( $use_inline && '' !== $title_1 ) : echo ' '; endif; ?>
									<span class="zfb-cta-title-accent"><?php echo wp_kses( $title_2, $cta_br ); ?></span>
								<?php endif; ?>
								<?php if ( '' !== $title_3 ) : ?>
									<?php if ( $use_inline && ( '' !== $title_1 || '' !== $title_2 ) ) : echo ' '; endif; ?>
									<span class="zfb-cta-title-main"><?php echo wp_kses( $title_3, $cta_br ); ?></span>
								<?php endif; ?>
							</<?php echo esc_html( $title_tag ); ?>>
						<?php endif; ?>

						<?php if ( '' !== $subtitle ) : ?>
							<p class="zfb-cta-subtitle"><?php echo esc_html( $subtitle ); ?></p>
						<?php endif; ?>

						<?php if ( '' !== $btn_label ) : ?>
							<a class="zfb-cta-btn" href="<?php echo esc_url( $btn_url ); ?>"<?php echo $btn_target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<span class="zfb-cta-btn-roll" data-text="<?php echo esc_attr( $btn_label ); ?>">
									<span class="zfb-cta-btn-roll-inner"><?php echo esc_html( $btn_label ); ?></span>
								</span>
								<span class="zfb-cta-btn-icon" aria-hidden="true">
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
