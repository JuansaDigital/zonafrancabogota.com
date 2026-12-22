<?php
/**
 * Widget Elementor: ZFB FundaciÃ³n (Tarjeta editorial sobre fotografÃ­a).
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

class ZFB_Foundation_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_foundation';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB FundaciÃ³n', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-image-box';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'fundacion', 'sostenibilidad', 'ambiental', 'social', 'zona franca' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-foundation' ];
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
			'bg_image',
			[
				'label'   => esc_html__( 'Imagen de fondo (opcional, usa imagen por defecto)', 'zfb-modules' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic'     => [ 'active' => true ],
				'default' => [ 'url' => '' ],
			]
		);

		$this->add_control(
			'bg_image_alt',
			[
				'label'   => esc_html__( 'Texto alternativo (SEO alt)', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default' => 'FundaciÃ³n ZFB y Sostenibilidad Grupo Zona Franca de BogotÃ¡',
			]
		);

		$this->add_control(
			'card_position',
			[
				'label'   => esc_html__( 'PosiciÃ³n de la tarjeta (Escritorio)', 'zfb-modules' ),
				'type'    => Controls_Manager::CHOOSE,
				'default' => 'left',
				'options' => [
					'left'  => [
						'title' => esc_html__( 'Izquierda', 'zfb-modules' ),
						'icon'  => 'eicon-h-align-left',
					],
					'right' => [
						'title' => esc_html__( 'Derecha', 'zfb-modules' ),
						'icon'  => 'eicon-h-align-right',
					],
				],
			]
		);

		$this->add_control(
			'eyebrow',
			[
				'label'       => esc_html__( 'Etiqueta superior (Eyebrow)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'FUNDACIÃ“N ZFB Y SOSTENIBILIDAD',
				'label_block' => true,
			]
		);

		$this->add_control(
			'show_eyebrow_dot',
			[
				'label'        => esc_html__( 'Mostrar punto amarillo', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'title',
			[
				'label'       => esc_html__( 'TÃ­tulo', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => 'GestiÃ³n ambiental y compromiso social',
				'label_block' => true,
			]
		);

		$this->add_control(
			'title_tag',
			[
				'label'   => esc_html__( 'Etiqueta HTML del tÃ­tulo', 'zfb-modules' ),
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
			'body',
			[
				'label'   => esc_html__( 'DescripciÃ³n', 'zfb-modules' ),
				'type'    => Controls_Manager::WYSIWYG,
				'dynamic'     => [ 'active' => true ],
				'default' => '<p>Integramos criterios ambientales, sociales y de gobierno corporativo en el modelo de negocio.</p><p>GeneraciÃ³n de valor ambiental y social. Desde la estrategia climÃ¡tica y la construcciÃ³n sostenible hasta la inversiÃ³n social, los derechos humanos y la inclusiÃ³n, dentro de la gestiÃ³n transversal.</p>',
			]
		);

		$this->add_control(
			'show_button',
			[
				'label'        => esc_html__( 'Mostrar botÃ³n CTA', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'btn_label',
			[
				'label'       => esc_html__( 'Texto del botÃ³n', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Conozca FundaciÃ³n ZFB y Sostenibilidad',
				'label_block' => true,
				'condition'   => [ 'show_button' => 'yes' ],
			]
		);

		$this->add_control(
			'btn_url',
			[
				'label'     => esc_html__( 'Enlace del botÃ³n', 'zfb-modules' ),
				'type'      => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'default'   => [ 'url' => '#' ],
				'condition' => [ 'show_button' => 'yes' ],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 1: CONTENEDOR Y TARJETA
		   ===================================================================== */
		$this->start_controls_section(
			'style_container',
			[
				'label' => esc_html__( 'Contenedor y tarjeta', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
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
					'{{WRAPPER}} .zfb-found-wrap' => 'padding-inline: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-found-wrap' => 'padding-inline: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .zfb-found' => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};',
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
					'{{WRAPPER}} .zfb-found-frame > img.zfb-found-bg' => 'object-position: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'frame_radius',
			[
				'label'      => esc_html__( 'Radio de borde exterior', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0, 'max' => 4, 'step' => 0.25 ],
					'px'  => [ 'min' => 0, 'max' => 64 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-found-frame' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'card_bg',
			[
				'label'     => esc_html__( 'Fondo de la tarjeta interior', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-found-card' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'card_padding',
			[
				'label'      => esc_html__( 'Padding interno de la tarjeta', 'zfb-modules' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'rem', 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-found-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 2: TIPOGRAFÃA Y COLORES
		   ===================================================================== */
		$this->start_controls_section(
			'style_typography',
			[
				'label' => esc_html__( 'TipografÃ­a y colores', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'dot_color',
			[
				'label'     => esc_html__( 'Color del punto (Eyebrow)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-found-dot' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'eyebrow_color',
			[
				'label'     => esc_html__( 'Color del Eyebrow', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-found-eyebrow' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'label'    => esc_html__( 'TipografÃ­a del tÃ­tulo', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-found-title',
			]
		);

		$this->add_responsive_control(
			'title_color',
			[
				'label'     => esc_html__( 'Color del tÃ­tulo', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-found-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'body_typography',
				'label'    => esc_html__( 'TipografÃ­a de descripciÃ³n', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-found-body',
			]
		);

		$this->add_control(
			'body_color',
			[
				'label'     => esc_html__( 'Color de descripciÃ³n', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-found-body' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 3: BOTÃ“N CTA (ESTÃNDAR UNIVERSAL ZFB)
		   ===================================================================== */
		$this->start_controls_section(
			'style_button',
			[
				'label'     => esc_html__( 'BotÃ³n CTA', 'zfb-modules' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_button' => 'yes' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'btn_typography',
				'label'    => esc_html__( 'TipografÃ­a del botÃ³n', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-found a.zfb-found-btn',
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
					'{{WRAPPER}} .zfb-found a.zfb-found-btn' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_bg',
			[
				'label'     => esc_html__( 'Color de fondo', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-found a.zfb-found-btn' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_icon_bg',
			[
				'label'     => esc_html__( 'Fondo cÃ­rculo Ã­cono', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-found .zfb-found-btn-icon' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_icon_color',
			[
				'label'     => esc_html__( 'Color de la flecha', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-found .zfb-found-btn-icon' => 'color: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-found a.zfb-found-btn:hover' => 'color: {{VALUE}}; --zfb-btn-hover-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_bg_hover',
			[
				'label'     => esc_html__( 'Color de fondo (Hover)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-found a.zfb-found-btn:hover' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_responsive_control(
			'btn_padding',
			[
				'label'      => esc_html__( 'Padding del botÃ³n', 'zfb-modules' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'rem', 'px' ],
				'separator'  => 'before',
				'selectors'  => [
					'{{WRAPPER}} .zfb-found a.zfb-found-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'enable_btn_roll',
			[
				'label'        => esc_html__( 'AnimaciÃ³n text-roll al hacer hover', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'enable_btn_roll_mobile',
			[
				'label'        => esc_html__( 'AnimaciÃ³n text-roll en mÃ³vil', 'zfb-modules' ),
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
					'ms' => [ 'min' => 100, 'max' => 1200, 'step' => 25 ],
				],
				'default'    => [ 'unit' => 'ms', 'size' => 700 ],
				'condition'  => [ 'enable_btn_roll' => 'yes' ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-found a.zfb-found-btn' => '--zfb-btn-roll-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings       = $this->get_settings_for_display();
		$bg_url         = ! empty( $settings['bg_image']['url'] ) ? (string) $settings['bg_image']['url'] : ZFB_MODULES_URL . 'assets/img/fundacion-zfb.webp';
		$bg_alt         = (string) ( $settings['bg_image_alt'] ?? 'FundaciÃ³n ZFB y Sostenibilidad' );
		$card_pos       = 'right' === (string) ( $settings['card_position'] ?? 'left' ) ? 'right' : 'left';
		$eyebrow        = (string) ( $settings['eyebrow'] ?? '' );
		$show_dot       = 'yes' === ( $settings['show_eyebrow_dot'] ?? 'yes' );
		$title          = (string) ( $settings['title'] ?? '' );
		$title_tag      = in_array( (string) ( $settings['title_tag'] ?? 'h2' ), [ 'h1', 'h2', 'h3' ], true ) ? (string) $settings['title_tag'] : 'h2';
		$body           = (string) ( $settings['body'] ?? '' );
		$show_button    = 'yes' === ( $settings['show_button'] ?? 'yes' );
		$btn_label      = (string) ( $settings['btn_label'] ?? '' );
		$btn_url        = ! empty( $settings['btn_url']['url'] ) ? (string) $settings['btn_url']['url'] : '#';
		$btn_target     = ! empty( $settings['btn_url']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
		$enable_roll    = 'yes' === ( $settings['enable_btn_roll'] ?? 'yes' );
		$enable_roll_mb = 'yes' === ( $settings['enable_btn_roll_mobile'] ?? '' );

		$frame_classes = 'zfb-found-frame zfb-found--' . $card_pos;
		if ( ! $enable_roll ) {
			$frame_classes .= ' is-no-roll';
		}
		if ( ! $enable_roll_mb ) {
			$frame_classes .= ' is-no-roll-mobile';
		}
		?>
		<section class="zfb-module zfb-found">
			<div class="zfb-found-wrap">
				<div class="<?php echo esc_attr( $frame_classes ); ?>">
					<img
						class="zfb-found-bg"
						src="<?php echo esc_url( $bg_url ); ?>"
						alt="<?php echo esc_attr( $bg_alt ); ?>"
						loading="lazy"
						decoding="async"
					/>

					<div class="zfb-found-card">
						<?php if ( '' !== $eyebrow ) : ?>
							<div class="zfb-found-eyebrow">
								<?php if ( $show_dot ) : ?>
									<span class="zfb-found-dot" aria-hidden="true"></span>
								<?php endif; ?>
								<span><?php echo esc_html( $eyebrow ); ?></span>
							</div>
						<?php endif; ?>

						<?php if ( '' !== $title ) : ?>
							<<?php echo esc_html( $title_tag ); ?> class="zfb-found-title">
								<?php echo esc_html( $title ); ?>
							</<?php echo esc_html( $title_tag ); ?>>
						<?php endif; ?>

						<?php if ( '' !== $body ) : ?>
							<div class="zfb-found-body">
								<?php echo wp_kses_post( $body ); ?>
							</div>
						<?php endif; ?>

						<?php if ( $show_button && '' !== $btn_label ) : ?>
							<a class="zfb-found-btn" href="<?php echo esc_url( $btn_url ); ?>"<?php echo $btn_target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<span class="zfb-found-btn-roll" data-text="<?php echo esc_attr( $btn_label ); ?>">
									<span class="zfb-found-btn-roll-inner"><?php echo esc_html( $btn_label ); ?></span>
								</span>
								<span class="zfb-found-btn-icon" aria-hidden="true">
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
