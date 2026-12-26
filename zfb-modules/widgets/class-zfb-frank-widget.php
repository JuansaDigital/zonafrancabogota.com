<?php
/**
 * Widget Elementor: ZFB Frank
 * Tarjeta unificada oscura en móvil/tablet y 2 paneles separados lado a lado en Desktop/Widescreen.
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

class ZFB_Frank_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_frank';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Frank', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-featured-image';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'frank', 'ia', 'inteligencia artificial', 'bot', 'asistente', 'zona franca' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-frank' ];
	}

	protected function register_controls(): void {
		/* =====================================================================
		   CONTENIDO 1: IMAGEN Y TEXTOS
		   ===================================================================== */
		$this->start_controls_section(
			'section_content',
			[
				'label' => esc_html__( 'Contenido principal', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'image',
			[
				'label'   => esc_html__( 'Imagen de FRANK', 'zfb-modules' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'default' => Plugin::get_default_media( 'frank-ai-assistant.webp' ),
			]
		);

		$this->add_control(
			'image_alt',
			[
				'label'       => esc_html__( 'Texto alternativo (SEO alt)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'FRANK, asistente de inteligencia artificial del Grupo Zona Franca de Bogotá',
				'label_block' => true,
			]
		);

		$this->add_control(
			'eyebrow',
			[
				'label'       => esc_html__( 'Eyebrow (opcional)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => '',
				'label_block' => true,
			]
		);

		$this->add_control(
			'heading',
			[
				'label'       => esc_html__( 'Título (soporta <strong> y <br>)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => 'FRANK: Pioneros en inteligencia artificial',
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
				'label'   => esc_html__( 'Descripción', 'zfb-modules' ),
				'type'    => Controls_Manager::WYSIWYG,
				'dynamic' => [ 'active' => true ],
				'default' => '<p>Primer asistente de inteligencia artificial especializado en zonas francas y comercio exterior.</p>',
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 2: BOTÓN CTA OPCIONAL
		   ===================================================================== */
		$this->start_controls_section(
			'section_cta',
			[
				'label' => esc_html__( 'Botón CTA (opcional)', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'btn_label',
			[
				'label'       => esc_html__( 'Texto del botón (dejar vacío para ocultar)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => '',
				'placeholder' => 'Hablar con FRANK',
				'label_block' => true,
			]
		);

		$this->add_control(
			'btn_link',
			[
				'label'   => esc_html__( 'Enlace del botón', 'zfb-modules' ),
				'type'    => Controls_Manager::URL,
				'dynamic' => [ 'active' => true ],
				'default' => [ 'url' => '#' ],
			]
		);

		$this->add_control(
			'enable_text_roll',
			[
				'label'        => esc_html__( 'Animación text-roll en botón', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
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
					'{{WRAPPER}} .zfb-frank' => '--zfb-btn-roll-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 1: LAYOUT Y PANELES
		   ===================================================================== */
		$this->start_controls_section(
			'style_layout_section',
			[
				'label' => esc_html__( 'Layout y paneles', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'zfb_res_reference',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Título:</b> Móvil <code>1.75rem</code> (28px) · Desktop <code>2.5rem</code> (40px) · ≥1920px <code>2.625–4rem</code><br>• <b>Descripción:</b> Móvil/PC <code>1rem</code> (16px) · ≥1920px <code>1.125–1.55rem</code><br>• <b>Paneles PC:</b> Altura mín. <code>27rem</code> · ≥1920px <code>31–46rem</code> · <b>Fondo:</b> <code>#233145</code></div>',
				'content_classes' => 'zfb-res-ref',
			]
		);

		$this->add_control(
			'desktop_layout_mode',
			[
				'label'   => esc_html__( 'Ancho en Desktop', 'zfb-modules' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'bleed',
				'options' => [
					'bleed'   => esc_html__( 'A los bordes de pantalla (Bleed)', 'zfb-modules' ),
					'wide'    => esc_html__( 'Alineado al Hero (Wide)', 'zfb-modules' ),
					'default' => esc_html__( 'Margen estándar UI Kit', 'zfb-modules' ),
				],
			]
		);

		$this->add_control(
			'invert_desktop',
			[
				'label'        => esc_html__( 'Invertir columnas en Desktop (Imagen derecha)', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'no',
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
					'{{WRAPPER}} .zfb-frank' => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'section_bg',
			[
				'label'     => esc_html__( 'Color de fondo de la sección', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-frank' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'panel_bg',
			[
				'label'     => esc_html__( 'Color del panel oscuro', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-frank' => '--zfb-frank-panel-bg: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'panel_gap',
			[
				'label'      => esc_html__( 'Separación entre imagen y panel', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0.5, 'max' => 5, 'step' => 0.125 ],
					'px'  => [ 'min' => 8, 'max' => 80 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-frank-grid' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'media_min_height',
			[
				'label'      => esc_html__( 'Altura mínima de paneles (Desktop)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 18, 'max' => 52, 'step' => 0.5 ],
					'px'  => [ 'min' => 280, 'max' => 840, 'step' => 8 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-frank-media' => 'min-height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'panel_padding',
			[
				'label'      => esc_html__( 'Padding interior del panel de texto', 'zfb-modules' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'rem', 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-frank-panel' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 2: TIPOGRAFÍA, COLORES Y BOTÓN
		   ===================================================================== */
		$this->start_controls_section(
			'style_typography_section',
			[
				'label' => esc_html__( 'Tipografía, colores y botón', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'eyebrow_color',
			[
				'label'     => esc_html__( 'Color del eyebrow', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-frank-eyebrow' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'eyebrow_dot_color',
			[
				'label'     => esc_html__( 'Color del punto del eyebrow', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-frank' => '--zfb-frank-dot: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'heading_typography',
				'label'     => esc_html__( 'Tipografía del título', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-frank-heading',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'heading_color',
			[
				'label'     => esc_html__( 'Color del título', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-frank-heading' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'body_typography',
				'label'     => esc_html__( 'Tipografía de descripción', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-frank-body',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'body_color',
			[
				'label'     => esc_html__( 'Color de descripción', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-frank-body' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'btn_typography',
				'label'     => esc_html__( 'Tipografía del botón', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-frank a.zfb-frank-btn',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'btn_bg_color',
			[
				'label'     => esc_html__( 'Fondo del botón', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-frank a.zfb-frank-btn' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_border_color',
			[
				'label'     => esc_html__( 'Borde del botón', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-frank a.zfb-frank-btn' => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_text_color',
			[
				'label'     => esc_html__( 'Color de texto del botón', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-frank a.zfb-frank-btn, {{WRAPPER}} .zfb-frank a.zfb-frank-btn:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_arrow_color',
			[
				'label'     => esc_html__( 'Color de la flecha del botón', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-frank' => '--zfb-frank-arrow-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();

		$img_url     = ! empty( $settings['image']['url'] ) ? (string) $settings['image']['url'] : '';
		$img_alt     = trim( (string) ( $settings['image_alt'] ?? '' ) );
		$eyebrow     = trim( (string) ( $settings['eyebrow'] ?? '' ) );
		$heading     = trim( (string) ( $settings['heading'] ?? '' ) );
		$heading_tag = in_array( (string) ( $settings['heading_tag'] ?? 'h2' ), [ 'h1', 'h2', 'h3' ], true ) ? (string) $settings['heading_tag'] : 'h2';
		$description = (string) ( $settings['description'] ?? '' );

		$btn_label  = trim( (string) ( $settings['btn_label'] ?? '' ) );
		$btn_url    = ! empty( $settings['btn_link']['url'] ) ? (string) $settings['btn_link']['url'] : '#';
		$btn_target = ! empty( $settings['btn_link']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';

		$layout_mode     = (string) ( $settings['desktop_layout_mode'] ?? 'bleed' );
		$invert_desktop  = 'yes' === ( $settings['invert_desktop'] ?? 'no' );
		$enable_roll     = 'yes' === ( $settings['enable_text_roll'] ?? 'yes' );
		$enable_roll_mob = 'yes' === ( $settings['enable_text_roll_mobile'] ?? 'no' );

		$classes = [ 'zfb-module', 'zfb-frank' ];
		if ( 'bleed' === $layout_mode ) {
			$classes[] = 'is-bleed';
		}
		if ( $invert_desktop ) {
			$classes[] = 'is-reversed';
		}
		if ( ! $enable_roll ) {
			$classes[] = 'is-no-roll';
		}
		if ( ! $enable_roll_mob ) {
			$classes[] = 'is-no-roll-mobile';
		}

		$wrap_style = '';
		if ( 'default' === $layout_mode ) {
			$wrap_style = ' style="padding-inline: var(--zfb-margin-x);"';
		}

		$allowed_html = [
			'strong' => [],
			'b'      => [],
			'br'     => [],
			'span'   => [ 'class' => [] ],
		];
		?>
		<section class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
			<div class="zfb-frank-wrap"<?php echo $wrap_style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<div class="zfb-frank-grid">
					<div class="zfb-frank-media">
						<?php if ( '' !== $img_url ) : ?>
							<img
								class="zfb-frank-img"
								src="<?php echo esc_url( $img_url ); ?>"
								alt="<?php echo esc_attr( '' !== $img_alt ? $img_alt : wp_strip_all_tags( $heading ) ); ?>"
								loading="lazy"
								decoding="async"
							/>
						<?php endif; ?>
					</div>

					<div class="zfb-frank-panel">
						<?php if ( '' !== $eyebrow ) : ?>
							<p class="zfb-frank-eyebrow">
								<span class="zfb-frank-eyebrow-dot" aria-hidden="true"></span>
								<span><?php echo esc_html( $eyebrow ); ?></span>
							</p>
						<?php endif; ?>

						<?php if ( '' !== $heading ) : ?>
							<<?php echo esc_html( $heading_tag ); ?> class="zfb-frank-heading">
								<?php echo wp_kses( $heading, $allowed_html ); ?>
							</<?php echo esc_html( $heading_tag ); ?>>
						<?php endif; ?>

						<?php if ( '' !== trim( wp_strip_all_tags( $description ) ) ) : ?>
							<div class="zfb-frank-body">
								<?php echo wp_kses_post( $description ); ?>
							</div>
						<?php endif; ?>

						<?php if ( '' !== $btn_label ) : ?>
							<a class="zfb-frank-btn" href="<?php echo esc_url( $btn_url ); ?>"<?php echo $btn_target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<span class="zfb-frank-btn-roll" data-text="<?php echo esc_attr( $btn_label ); ?>">
									<span class="zfb-frank-btn-roll-inner"><?php echo esc_html( $btn_label ); ?></span>
								</span>
								<span class="zfb-frank-btn-icon" aria-hidden="true">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
										<path d="M5 12h14"></path>
										<path d="m13 5 7 7-7 7"></path>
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
