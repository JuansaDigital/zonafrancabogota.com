<?php
/**
 * Widget Elementor: ZFB Acompañamiento.
 *
 * Sección editorial de 2 columnas (título + descripción + fotografía redondeada)
 * con inversión izquierda/derecha, eyebrow y botón CTA opcionales, etiquetas dinámicas
 * y pestaña Estilo completa con tarjeta de referencia por resolución.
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

final class ZFB_Accompaniment_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_accompaniment';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Acompañamiento', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-image-box';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'acompanamiento', 'acompañamiento', 'consultoria', 'texto', 'imagen', 'editorial' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-accompaniment' ];
	}

	protected function register_controls(): void {
		/* =====================================================================
		   CONTENIDO 1: TEXTOS Y DISPOSICIÓN
		   ===================================================================== */
		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Contenido y disposición', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'image_position',
			[
				'label'   => esc_html__( 'Posición de la imagen (Escritorio)', 'zfb-modules' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'right',
				'options' => [
					'right' => esc_html__( 'Derecha (Diseño original)', 'zfb-modules' ),
					'left'  => esc_html__( 'Izquierda (Alternado)', 'zfb-modules' ),
				],
			]
		);

		$this->add_control(
			'show_eyebrow',
			[
				'label'        => esc_html__( 'Mostrar eyebrow', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'eyebrow',
			[
				'label'       => esc_html__( 'Texto del eyebrow', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'CONSULTORÍA INTEGRAL',
				'label_block' => true,
				'condition'   => [ 'show_eyebrow' => 'yes' ],
			]
		);

		$this->add_control(
			'heading',
			[
				'label'       => esc_html__( 'Título (soporta <strong>)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => 'Acompañamiento integral para su empresa',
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
			'body',
			[
				'label'   => esc_html__( 'Descripción', 'zfb-modules' ),
				'type'    => Controls_Manager::WYSIWYG,
				'dynamic' => [ 'active' => true ],
				'default' => '<p>Evaluamos la viabilidad estratégica, técnica, financiera y jurídica de iniciativas empresariales, proyectos de inversión y oportunidades de negocio, integrando conocimiento legal, regulatorio y de comercio exterior para orientar decisiones sólidas y competitivas.</p>',
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 2: IMAGEN
		   ===================================================================== */
		$this->start_controls_section(
			'media_section',
			[
				'label' => esc_html__( 'Imagen', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'image',
			[
				'label'   => esc_html__( 'Fotografía', 'zfb-modules' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'default' => Plugin::get_default_media( 'acompanamiento-empresarial.webp' ),
			]
		);

		$this->add_control(
			'image_alt',
			[
				'label'       => esc_html__( 'Texto alternativo (SEO alt)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Equipo de consultoría realizando acompañamiento integral empresarial',
				'label_block' => true,
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 3: BOTÓN CTA OPCIONAL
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
		   ESTILO 1: SECCIÓN Y COLUMNAS
		   ===================================================================== */
		$this->start_controls_section(
			'style_section',
			[
				'label' => esc_html__( 'Sección, márgenes y columnas', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'zfb_res_reference',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Título (400, #006937):</b> Móvil <code>1.75rem</code> (28px) · Tablet <code>2.125rem</code> (34px) · Desktop <code>2.5rem</code> (40px) · ≥1920px <code>2.625–4rem</code><br>• <b>Descripción (400, #67686A):</b> Móvil <code>1rem</code> (16px) · Desktop <code>1.0625rem</code> (17px) · ≥1920px <code>1.125–1.625rem</code><br>• <b>Imagen:</b> Proporción <code>4 / 3</code> · Radio <code>1.5rem</code> (móvil) · <code>2.5rem</code> (desktop) · <code>2.75–4rem</code> (≥1920px)</div>',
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
					'{{WRAPPER}} .zfb-acc-wrap' => 'padding-inline: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-acc' => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'section_bg',
			[
				'label'     => esc_html__( 'Color de fondo de la sección', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-acc' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'columns_gap',
			[
				'label'      => esc_html__( 'Separación entre texto e imagen', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 1, 'max' => 10, 'step' => 0.25 ],
					'px'  => [ 'min' => 16, 'max' => 160, 'step' => 4 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-acc-grid' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'vertical_align',
			[
				'label'     => esc_html__( 'Alineación vertical (Escritorio)', 'zfb-modules' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'start',
				'options'   => [
					'start'  => esc_html__( 'Arriba (Diseño original)', 'zfb-modules' ),
					'center' => esc_html__( 'Centrado', 'zfb-modules' ),
					'end'    => esc_html__( 'Abajo', 'zfb-modules' ),
				],
				'selectors' => [
					'{{WRAPPER}} .zfb-acc-grid' => 'align-items: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 2: TIPOGRAFÍA Y COLORES
		   ===================================================================== */
		$this->start_controls_section(
			'style_text_section',
			[
				'label' => esc_html__( 'Tipografía y colores', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'eyebrow_typography',
				'label'     => esc_html__( 'Tipografía del eyebrow', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-acc-eyebrow',
				'condition' => [ 'show_eyebrow' => 'yes' ],
			]
		);

		$this->add_control(
			'eyebrow_color',
			[
				'label'     => esc_html__( 'Color del eyebrow', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'condition' => [ 'show_eyebrow' => 'yes' ],
				'selectors' => [
					'{{WRAPPER}} .zfb-acc-eyebrow' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'eyebrow_dot_color',
			[
				'label'     => esc_html__( 'Color del punto del eyebrow', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'condition' => [ 'show_eyebrow' => 'yes' ],
				'selectors' => [
					'{{WRAPPER}} .zfb-acc-dot' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'heading_typography',
				'label'    => esc_html__( 'Tipografía del título', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-acc-heading',
			]
		);

		$this->add_responsive_control(
			'heading_color',
			[
				'label'     => esc_html__( 'Color del título', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-acc-heading' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'heading_max_width',
			[
				'label'      => esc_html__( 'Ancho máximo del título', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ch', 'rem', 'px', '%' ],
				'range'      => [
					'ch'  => [ 'min' => 10, 'max' => 50 ],
					'rem' => [ 'min' => 14, 'max' => 60 ],
					'px'  => [ 'min' => 220, 'max' => 900, 'step' => 10 ],
					'%'   => [ 'min' => 40, 'max' => 100 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-acc-heading' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'body_typography',
				'label'     => esc_html__( 'Tipografía de la descripción', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-acc-body',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'body_color',
			[
				'label'     => esc_html__( 'Color de la descripción', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-acc-body' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'body_max_width',
			[
				'label'      => esc_html__( 'Ancho máximo de la descripción', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ch', 'rem', 'px', '%' ],
				'range'      => [
					'ch'  => [ 'min' => 24, 'max' => 80 ],
					'rem' => [ 'min' => 16, 'max' => 65 ],
					'px'  => [ 'min' => 260, 'max' => 960, 'step' => 10 ],
					'%'   => [ 'min' => 40, 'max' => 100 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-acc-body' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 3: IMAGEN
		   ===================================================================== */
		$this->start_controls_section(
			'style_image_section',
			[
				'label' => esc_html__( 'Imagen', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'image_ratio',
			[
				'label'     => esc_html__( 'Proporción de la imagen', 'zfb-modules' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '4 / 3',
				'options'   => [
					'4 / 3'   => '4 : 3 (Diseño original)',
					'16 / 10' => '16 : 10 (Panorámica)',
					'3 / 2'   => '3 : 2 (Editorial)',
					'1 / 1'   => '1 : 1 (Cuadrada)',
					'auto'    => esc_html__( 'Original de la foto', 'zfb-modules' ),
				],
				'selectors' => [
					'{{WRAPPER}} .zfb-acc-media' => 'aspect-ratio: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'image_position_focal',
			[
				'label'     => esc_html__( 'Encuadre de la foto', 'zfb-modules' ),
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
					'{{WRAPPER}} .zfb-acc-media > img.zfb-acc-img' => 'object-position: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'image_radius',
			[
				'label'      => esc_html__( 'Radio de esquinas', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0, 'max' => 4, 'step' => 0.125 ],
					'px'  => [ 'min' => 0, 'max' => 64 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-acc-media' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 4: BOTÓN CTA OPCIONAL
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
				'selector' => '{{WRAPPER}} .zfb-acc a.zfb-acc-btn',
			]
		);

		$this->add_control(
			'btn_bg_color',
			[
				'label'     => esc_html__( 'Fondo del botón', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-acc a.zfb-acc-btn' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_text_color',
			[
				'label'     => esc_html__( 'Color de texto del botón', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-acc a.zfb-acc-btn' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_icon_bg',
			[
				'label'     => esc_html__( 'Fondo del círculo de flecha', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-acc-btn-icon' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_icon_color',
			[
				'label'     => esc_html__( 'Color de la flecha', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-acc-btn-icon' => 'color: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-acc a.zfb-acc-btn' => '--zfb-btn-roll-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings       = $this->get_settings_for_display();
		$img_pos        = 'left' === ( $settings['image_position'] ?? 'right' ) ? 'left' : 'right';
		$show_eyebrow   = 'yes' === ( $settings['show_eyebrow'] ?? '' );
		$eyebrow        = (string) ( $settings['eyebrow'] ?? '' );
		$heading        = (string) ( $settings['heading'] ?? '' );
		$heading_tag    = in_array( (string) ( $settings['heading_tag'] ?? 'h2' ), [ 'h1', 'h2', 'h3' ], true ) ? (string) $settings['heading_tag'] : 'h2';
		$body           = (string) ( $settings['body'] ?? '' );
		$img_url        = is_array( $settings['image'] ?? null ) ? (string) ( $settings['image']['url'] ?? '' ) : '';
		$img_alt        = (string) ( $settings['image_alt'] ?? '' );
		$show_cta       = 'yes' === ( $settings['show_cta'] ?? '' );
		$cta_text       = (string) ( $settings['cta_text'] ?? 'Conoce más' );
		$cta_url        = (string) ( $settings['cta_url']['url'] ?? '#' );
		$cta_external   = ! empty( $settings['cta_url']['is_external'] );
		$cta_nofollow   = ! empty( $settings['cta_url']['nofollow'] );
		$enable_roll    = 'yes' === ( $settings['enable_btn_roll'] ?? 'yes' );
		$enable_roll_mb = 'yes' === ( $settings['enable_btn_roll_mobile'] ?? '' );

		$allowed_heading = [
			'strong' => [],
			'b'      => [],
			'br'     => [],
			'span'   => [ 'class' => [] ],
		];

		$root_classes = 'zfb-module zfb-acc';
		if ( 'left' === $img_pos ) {
			$root_classes .= ' is-img-left';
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
			<div class="zfb-acc-wrap">
				<div class="zfb-acc-grid">
					<div class="zfb-acc-content">
						<?php if ( $show_eyebrow && '' !== trim( $eyebrow ) ) : ?>
							<div class="zfb-acc-eyebrow">
								<span class="zfb-acc-dot" aria-hidden="true"></span>
								<span><?php echo esc_html( $eyebrow ); ?></span>
							</div>
						<?php endif; ?>

						<?php if ( '' !== trim( $heading ) ) : ?>
							<<?php echo esc_html( $heading_tag ); ?> class="zfb-acc-heading"><?php echo wp_kses( nl2br( $heading ), $allowed_heading ); ?></<?php echo esc_html( $heading_tag ); ?>>
						<?php endif; ?>

						<?php if ( '' !== trim( $body ) ) : ?>
							<div class="zfb-acc-body"><?php echo wp_kses_post( $body ); ?></div>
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
								class="zfb-acc-btn"
								href="<?php echo esc_url( $cta_url ); ?>"
								<?php echo $cta_external ? 'target="_blank"' : ''; ?>
								<?php echo ! empty( $rel_parts ) ? 'rel="' . esc_attr( implode( ' ', $rel_parts ) ) . '"' : ''; ?>
							>
								<span class="zfb-acc-btn-roll" data-text="<?php echo esc_attr( $cta_text ); ?>">
									<span class="zfb-acc-btn-roll-inner"><?php echo esc_html( $cta_text ); ?></span>
								</span>
								<span class="zfb-acc-btn-icon" aria-hidden="true"><?php echo $arrow_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							</a>
						<?php endif; ?>
					</div>

					<?php if ( '' !== $img_url ) : ?>
						<div class="zfb-acc-media">
							<img
								class="zfb-acc-img"
								src="<?php echo esc_url( $img_url ); ?>"
								alt="<?php echo esc_attr( $img_alt ); ?>"
								loading="lazy"
								decoding="async"
							/>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php
	}
}
