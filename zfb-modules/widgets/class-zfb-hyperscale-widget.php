<?php
/**
 * Widget Elementor: ZFB Hyperscale
 * Panel verde profundo (#002E23) unificado en móvil y 2 bloques sangrados a los bordes en Desktop.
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

class ZFB_Hyperscale_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_hyperscale';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Hyperscale', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-info-box';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'hyperscale', 'data center', 'bogota', 'energia', 'conectividad', 'zona franca' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-hyperscale' ];
	}

	protected function register_controls(): void {
		/* =====================================================================
		   CONTENIDO: IMAGEN, TEXTOS, TARJETAS Y BOTÓN
		   ===================================================================== */
		$this->start_controls_section(
			'section_content',
			[
				'label' => esc_html__( 'Contenido principal', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'panel_style',
			[
				'label'   => esc_html__( 'Estilo del módulo', 'zfb-modules' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'style-1',
				'options' => [
					'style-1' => esc_html__( 'Estilo 1 (Verde oscuro + tarjetas blancas)', 'zfb-modules' ),
					'style-2' => esc_html__( 'Estilo 2 (Panel blanco + filas en 2 columnas)', 'zfb-modules' ),
				],
			]
		);

		$this->add_control(
			'image',
			[
				'label'   => esc_html__( 'Fotografía lateral', 'zfb-modules' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'default' => Plugin::get_default_media( 'hyperscale-hub-bogota.webp' ),
			]
		);

		$this->add_control(
			'heading',
			[
				'label'       => esc_html__( 'Título (soporta <strong>)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => 'Hyperscale Hub Bogotá',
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
				'rows'        => 4,
				'default'     => 'Conectando el futuro de la infraestructura digital por medio de lotes energizados dentro de una nueva zona franca especializada para Data Centers, en una ubicación estratégica con diferentes opciones de conectividad y energía disponible.',
				'label_block' => true,
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'card_title',
			[
				'label'       => esc_html__( 'Título / Cifra', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => '339 MV',
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'card_desc',
			[
				'label'       => esc_html__( 'Descripción', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => 'Disponibilidad por fases iniciando el 2027 con 50 MV, con subestación propia para el proyecto.',
				'label_block' => true,
			]
		);

		$this->add_control(
			'cards',
			[
				'label'       => esc_html__( 'Tarjetas de indicadores', 'zfb-modules' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ card_title }}}',
				'separator'   => 'before',
				'default'     => [
					[
						'card_title' => '339 MV',
						'card_desc'  => 'Disponibilidad por fases iniciando el 2027 con 50 MV, con subestación propia para el proyecto.',
					],
					[
						'card_title' => '+ 79.500 m²',
						'card_desc'  => 'Metros cuadrados útiles con posibilidad de expansión y construcción de hasta 4 pisos para el desarrollo de Data Centers.',
					],
					[
						'card_title' => 'Al menos 4 proveedores de conectividad',
						'card_desc'  => 'Permite escoger entre diferentes aliados estratégicos según su preferencia, para su solución operativa.',
					],
				],
			]
		);

		$this->add_control(
			'btn_label',
			[
				'label'       => esc_html__( 'Texto del botón CTA', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Conozca Hyperscale Hub Bogotá',
				'separator'   => 'before',
				'label_block' => true,
			]
		);

		$this->add_control(
			'btn_link',
			[
				'label'       => esc_html__( 'Enlace del botón CTA', 'zfb-modules' ),
				'type'        => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'placeholder' => 'https://',
				'default'     => [ 'url' => '#' ],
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
					'{{WRAPPER}} .zfb-hs' => '--zfb-hs-btn-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->add_control(
			'invert_desktop',
			[
				'label'        => esc_html__( 'Invertir columnas en Desktop (foto a la derecha)', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Sí', 'zfb-modules' ),
				'label_off'    => esc_html__( 'No', 'zfb-modules' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'separator'    => 'before',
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
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Panel:</b> Verde profundo <code>#002E23</code> · Sangrado a los bordes en Desktop<br>• <b>Foto PC:</b> Altura mín. <code>40rem</code> · ≥1920px <code>44–64rem</code><br>• <b>Botón Glass:</b> Animación <code>700ms</code></div>',
				'content_classes' => 'zfb-res-ref',
			]
		);

		$this->add_control(
			'layout_mode',
			[
				'label'   => esc_html__( 'Margen lateral en Desktop', 'zfb-modules' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'bleed',
				'options' => [
					'bleed'   => esc_html__( 'Sangrado hasta los bordes (0)', 'zfb-modules' ),
					'wide'    => esc_html__( 'Wide (alineado al Hero)', 'zfb-modules' ),
					'default' => esc_html__( 'Default UI Kit', 'zfb-modules' ),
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
					'{{WRAPPER}} .zfb-hs' => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'section_bg',
			[
				'label'     => esc_html__( 'Fondo de la sección', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-hs' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'panel_bg',
			[
				'label'     => esc_html__( 'Color del panel principal', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-hs' => '--zfb-hs-panel-bg: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-hs-heading' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'heading_typography',
				'label'    => esc_html__( 'Tipografía del título', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-hs-heading',
			]
		);

		$this->add_control(
			'desc_color',
			[
				'label'     => esc_html__( 'Color de la descripción', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-hs-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'desc_typography',
				'label'    => esc_html__( 'Tipografía de la descripción', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-hs-desc',
			]
		);

		$this->add_control(
			'card_title_color',
			[
				'label'     => esc_html__( 'Color título de tarjeta blanca', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-hs-card-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'card_title_typography',
				'label'    => esc_html__( 'Tipografía título de tarjeta blanca', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-hs-card-title',
			]
		);

		$this->add_control(
			'card_desc_color',
			[
				'label'     => esc_html__( 'Color descripción de tarjeta blanca', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-hs-card-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'card_desc_typography',
				'label'    => esc_html__( 'Tipografía descripción de tarjeta blanca', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-hs-card-desc',
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 3: TARJETAS BLANCAS E IMAGEN
		   ===================================================================== */
		$this->start_controls_section(
			'style_cards_section',
			[
				'label' => esc_html__( 'Tarjetas blancas e imagen', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'card_bg',
			[
				'label'     => esc_html__( 'Fondo de tarjetas blancas', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-hs-card' => 'background-color: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-hs-card' => 'border-radius: {{SIZE}}{{UNIT}};',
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
					'rem' => [ 'min' => 20, 'max' => 64, 'step' => 1 ],
					'px'  => [ 'min' => 320, 'max' => 1000, 'step' => 10 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-hs-media' => 'min-height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 4: BOTÓN GLASS CTA
		   ===================================================================== */
		$this->start_controls_section(
			'style_btn_section',
			[
				'label' => esc_html__( 'Botón Glass CTA', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'btn_bg',
			[
				'label'     => esc_html__( 'Fondo del botón', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-hs a.zfb-hs-btn' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_color',
			[
				'label'     => esc_html__( 'Color de texto del botón', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-hs a.zfb-hs-btn' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'btn_typography',
				'label'    => esc_html__( 'Tipografía del botón', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-hs a.zfb-hs-btn',
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings        = $this->get_settings_for_display();
		$panel_style     = 'style-2' === (string) ( $settings['panel_style'] ?? 'style-1' ) ? 'style-2' : 'style-1';
		$img_url         = ! empty( $settings['image']['url'] ) ? (string) $settings['image']['url'] : '';
		$heading         = trim( (string) ( $settings['heading'] ?? '' ) );
		$heading_tag     = in_array( (string) ( $settings['heading_tag'] ?? 'h2' ), [ 'h1', 'h2', 'h3' ], true ) ? (string) $settings['heading_tag'] : 'h2';
		$description     = trim( (string) ( $settings['description'] ?? '' ) );
		$cards           = is_array( $settings['cards'] ?? null ) ? $settings['cards'] : [];
		$btn_label       = trim( (string) ( $settings['btn_label'] ?? '' ) );
		$btn_url         = ! empty( $settings['btn_link']['url'] ) ? (string) $settings['btn_link']['url'] : '#';
		$btn_target      = ! empty( $settings['btn_link']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
		$hide_btn_mobile = 'yes' === ( $settings['hide_btn_mobile'] ?? 'no' );
		$invert_desktop  = 'yes' === ( $settings['invert_desktop'] ?? 'no' );
		$layout_mode     = in_array( (string) ( $settings['layout_mode'] ?? 'bleed' ), [ 'bleed', 'wide', 'default' ], true ) ? (string) $settings['layout_mode'] : 'bleed';

		$classes = [ 'zfb-module', 'zfb-hs', 'zfb-hs--' . $panel_style, 'zfb-hs--' . $layout_mode ];
		if ( $invert_desktop ) {
			$classes[] = 'zfb-hs--invert';
		}
		if ( $hide_btn_mobile ) {
			$classes[] = 'is-hide-btn-mobile';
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

		$arrow_svg = '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 8h10"/><path d="M9 4l4 4-4 4"/></svg>';
		?>
		<section class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
			<div class="zfb-hs-wrap"<?php echo $wrap_style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<div class="zfb-hs-grid">
					<div class="zfb-hs-media">
						<?php if ( '' !== $img_url ) : ?>
							<img
								class="zfb-hs-img"
								src="<?php echo esc_url( $img_url ); ?>"
								alt="<?php echo esc_attr( wp_strip_all_tags( '' !== $heading ? $heading : 'Hyperscale Hub Bogotá' ) ); ?>"
								loading="lazy"
								decoding="async"
							/>
						<?php endif; ?>
					</div>

					<div class="zfb-hs-panel">
						<div class="zfb-hs-intro">
							<?php if ( '' !== $heading ) : ?>
								<<?php echo esc_html( $heading_tag ); ?> class="zfb-hs-heading">
									<?php echo wp_kses( nl2br( $heading ), $allowed_html ); ?>
								</<?php echo esc_html( $heading_tag ); ?>>
							<?php endif; ?>

							<?php if ( '' !== $description ) : ?>
								<p class="zfb-hs-desc"><?php echo wp_kses( nl2br( $description ), $allowed_html ); ?></p>
							<?php endif; ?>
						</div>

						<?php if ( ! empty( $cards ) ) : ?>
							<div class="zfb-hs-cards">
								<?php foreach ( $cards as $card ) : ?>
									<?php
									$c_title = trim( (string) ( $card['card_title'] ?? '' ) );
									$c_desc  = trim( (string) ( $card['card_desc'] ?? '' ) );
									?>
									<article class="zfb-hs-card">
										<?php if ( '' !== $c_title ) : ?>
											<h3 class="zfb-hs-card-title"><?php echo esc_html( $c_title ); ?></h3>
										<?php endif; ?>
										<?php if ( '' !== $c_desc ) : ?>
											<?php if ( 'style-2' === $panel_style ) : ?>
												<?php
												$lines = array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $c_desc ) ?: [] ) ) );
												?>
												<ul class="zfb-hs-list">
													<?php foreach ( $lines as $line ) : ?>
														<li><?php echo esc_html( ltrim( $line, "·•- \t" ) ); ?></li>
													<?php endforeach; ?>
												</ul>
											<?php else : ?>
												<p class="zfb-hs-card-desc"><?php echo wp_kses( nl2br( $c_desc ), $allowed_html ); ?></p>
											<?php endif; ?>
										<?php endif; ?>
									</article>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>

						<?php if ( '' !== $btn_label ) : ?>
							<div class="zfb-hs-cta-wrap">
								<a class="zfb-hs-btn" href="<?php echo esc_url( $btn_url ); ?>"<?php echo $btn_target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
									<span class="zfb-hs-btn-roll" data-text="<?php echo esc_attr( $btn_label ); ?>">
										<span class="zfb-hs-btn-roll-inner"><?php echo esc_html( $btn_label ); ?></span>
									</span>
									<span class="zfb-hs-btn-icon" aria-hidden="true"><?php echo $arrow_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								</a>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>
		<?php
	}
}
