<?php
/**
 * Widget Elementor: ZFB Oferta Bodegas
 * Bloque de 3 columnas: Intro + botón CTA verde a la izquierda y opciones Arriendo / Venta a la derecha.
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

class ZFB_Warehouse_Offer_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_warehouse_offer';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Oferta Bodegas', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-columns';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'oferta', 'bodegas', 'arriendo', 'venta', 'inmobiliario', 'zona franca' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-warehouse-offer' ];
	}

	protected function register_controls(): void {
		/* =====================================================================
		   CONTENIDO 1: ENCABEZADO Y BOTÓN CTA
		   ===================================================================== */
		$this->start_controls_section(
			'section_header',
			[
				'label' => esc_html__( 'Encabezado y botón CTA', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'eyebrow',
			[
				'label'       => esc_html__( 'Eyebrow (opcional)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'BODEGAS',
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
				'default'     => "Espacios para <strong>operar\ny crecer</strong>",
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
				'default'     => 'Bodegas para empresas de industria y/o logística, con espacios desde 1.000 m² y posibilidad de adecuación según las necesidades de cada operación.',
				'label_block' => true,
			]
		);

		$this->add_control(
			'btn_label',
			[
				'label'       => esc_html__( 'Texto del botón (vacío para ocultar)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Ver bodegas disponibles',
				'separator'   => 'before',
				'label_block' => true,
			]
		);

		$this->add_control(
			'btn_link',
			[
				'label'   => esc_html__( 'Enlace del botón', 'zfb-modules' ),
				'type'    => Controls_Manager::URL,
				'dynamic' => [ 'active' => true ],
				'default' => [ 'url' => '#portafolio' ],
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
					'{{WRAPPER}} .zfb-wo' => '--zfb-btn-roll-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 2: OPCIONES (ARRIENDO / VENTA)
		   ===================================================================== */
		$this->start_controls_section(
			'section_cards',
			[
				'label' => esc_html__( 'Opciones (Arriendo / Venta)', 'zfb-modules' ),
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
			'badge',
			[
				'label'   => esc_html__( 'Etiqueta (píldora verde)', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic' => [ 'active' => true ],
				'default' => 'Arriendo',
			]
		);

		$repeater->add_control(
			'title',
			[
				'label'       => esc_html__( 'Título', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Espacios listos para su operación',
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
				'default'     => 'Alternativas diseñadas para su operación logística o industrial.',
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'features',
			[
				'label'       => esc_html__( 'Lista de características (1 por línea)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 4,
				'default'     => "Desde 1.000 m²\nAltas especificaciones técnicas",
				'label_block' => true,
			]
		);

		$this->add_control(
			'cards',
			[
				'label'       => esc_html__( 'Tarjetas', 'zfb-modules' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ badge }}} — {{{ title }}}',
				'default'     => [
					[
						'image'       => Plugin::get_default_media( 'oferta-bodegas-arriendo.webp' ),
						'badge'       => 'Arriendo',
						'title'       => 'Espacios listos para su operación',
						'description' => 'Alternativas de arriendo para empresas que necesitan capacidad logística o industrial, sin destinar recursos a la compra del inmueble.',
						'features'    => "Desde 1.000 m²\nAltas especificaciones técnicas\nPosibilidad de adecuación según el proyecto",
					],
					[
						'image'       => Plugin::get_default_media( 'oferta-bodegas-venta.webp' ),
						'badge'       => 'Venta',
						'title'       => 'Activo propio para crecer su negocio o inversión',
						'description' => 'Opciones de compra para empresas e inversionistas que buscan activos inmobiliarios destinados a operaciones a largo plazo y rentabilidades atractivas.',
						'features'    => "Desde 1.200 m²\nConstrucción bajo altos estándares y especificaciones de clase mundial\nEspacios según necesidades del proyecto",
					],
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
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Título:</b> Móvil <code>1.75rem</code> · Desktop <code>2.5rem</code> · ≥1920px <code>2.625–4rem</code><br>• <b>Título tarjeta:</b> Móvil <code>1.4375rem</code> · Desktop <code>1.5rem</code> · ≥1920px <code>1.6–2.3rem</code><br>• <b>Foto:</b> Proporción <code>4:3</code> · <b>Acento:</b> <code>#006937</code> · Botón <code>700ms</code></div>',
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
					'{{WRAPPER}} .zfb-wo-wrap' => 'padding-inline: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-wo-wrap' => 'max-width: {{SIZE}}{{UNIT}}; margin-inline: auto;',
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
					'{{WRAPPER}} .zfb-wo' => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'section_bg',
			[
				'label'     => esc_html__( 'Color de fondo de la sección', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-wo' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'accent_color',
			[
				'label'     => esc_html__( 'Color principal (acento global)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-wo' => '--zfb-wo-accent: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'eyebrow_dot_color',
			[
				'label'     => esc_html__( 'Color del punto del eyebrow', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-wo' => '--zfb-wo-dot: {{VALUE}};',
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
			'eyebrow_color',
			[
				'label'     => esc_html__( 'Color del eyebrow', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-wo-eyebrow' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'eyebrow_typography',
				'label'    => esc_html__( 'Tipografía del eyebrow', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-wo-eyebrow',
			]
		);

		$this->add_control(
			'heading_color',
			[
				'label'     => esc_html__( 'Color del título principal', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-wo-heading' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'heading_typography',
				'label'    => esc_html__( 'Tipografía del título', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-wo-heading',
			]
		);

		$this->add_control(
			'desc_color',
			[
				'label'     => esc_html__( 'Color de la descripción intro', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-wo-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'desc_typography',
				'label'    => esc_html__( 'Tipografía de la descripción intro', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-wo-desc',
			]
		);

		$this->add_control(
			'card_title_color',
			[
				'label'     => esc_html__( 'Color título de tarjeta', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-wo-card-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'card_title_typography',
				'label'    => esc_html__( 'Tipografía título de tarjeta', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-wo-card-title',
			]
		);

		$this->add_control(
			'card_desc_color',
			[
				'label'     => esc_html__( 'Color descripción de tarjeta', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-wo-card-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'card_desc_typography',
				'label'    => esc_html__( 'Tipografía descripción de tarjeta', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-wo-card-desc',
			]
		);

		$this->add_control(
			'list_color',
			[
				'label'     => esc_html__( 'Color de lista de características', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-wo-list li' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'list_typography',
				'label'    => esc_html__( 'Tipografía lista de características', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-wo-list li',
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 3: TARJETAS, PÍLDORA Y BOTÓN
		   ===================================================================== */
		$this->start_controls_section(
			'style_cards_btn_section',
			[
				'label' => esc_html__( 'Tarjetas, píldora y botón', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'photo_radius',
			[
				'label'      => esc_html__( 'Radio de esquinas de fotografías', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0, 'max' => 3, 'step' => 0.125 ],
					'px'  => [ 'min' => 0, 'max' => 48 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-wo-media' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'badge_bg',
			[
				'label'     => esc_html__( 'Fondo de la píldora', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-wo-badge' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'badge_color',
			[
				'label'     => esc_html__( 'Color de texto de la píldora', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-wo-badge' => 'color: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-wo-btn' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_color',
			[
				'label'     => esc_html__( 'Color de texto del botón CTA', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-wo-btn' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'btn_typography',
				'label'    => esc_html__( 'Tipografía del botón CTA', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-wo-btn',
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings        = $this->get_settings_for_display();
		$eyebrow         = trim( (string) ( $settings['eyebrow'] ?? '' ) );
		$heading         = trim( (string) ( $settings['heading'] ?? '' ) );
		$heading_tag     = in_array( (string) ( $settings['heading_tag'] ?? 'h2' ), [ 'h1', 'h2', 'h3' ], true ) ? (string) $settings['heading_tag'] : 'h2';
		$description     = trim( (string) ( $settings['description'] ?? '' ) );
		$btn_label       = trim( (string) ( $settings['btn_label'] ?? '' ) );
		$btn_url         = ! empty( $settings['btn_link']['url'] ) ? (string) $settings['btn_link']['url'] : '#';
		$btn_target      = ! empty( $settings['btn_link']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
		$enable_roll     = 'yes' === ( $settings['enable_text_roll'] ?? 'yes' );
		$enable_roll_mob = 'yes' === ( $settings['enable_text_roll_mobile'] ?? 'no' );
		$cards           = is_array( $settings['cards'] ?? null ) ? $settings['cards'] : [];

		$classes = [ 'zfb-module', 'zfb-wo' ];
		if ( ! $enable_roll ) {
			$classes[] = 'is-no-roll';
		}
		if ( ! $enable_roll_mob ) {
			$classes[] = 'is-no-roll-mobile';
		}

		$allowed_html = [
			'strong' => [],
			'b'      => [],
			'br'     => [],
			'span'   => [ 'class' => [] ],
		];

		$arrow_svg = '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 8h10"/><path d="M9 4l4 4-4 4"/></svg>';
		?>
		<section class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
			<div class="zfb-wo-wrap">
				<div class="zfb-wo-grid">
					<header class="zfb-wo-intro">
						<?php if ( '' !== $eyebrow ) : ?>
							<p class="zfb-wo-eyebrow">
								<span class="zfb-wo-eyebrow-dot" aria-hidden="true"></span>
								<span><?php echo esc_html( $eyebrow ); ?></span>
							</p>
						<?php endif; ?>

						<?php if ( '' !== $heading ) : ?>
							<<?php echo esc_html( $heading_tag ); ?> class="zfb-wo-heading">
								<?php echo wp_kses( nl2br( $heading ), $allowed_html ); ?>
							</<?php echo esc_html( $heading_tag ); ?>>
						<?php endif; ?>

						<?php if ( '' !== $description ) : ?>
							<p class="zfb-wo-desc"><?php echo wp_kses( nl2br( $description ), $allowed_html ); ?></p>
						<?php endif; ?>

						<?php if ( '' !== $btn_label ) : ?>
							<a class="zfb-wo-btn" href="<?php echo esc_url( $btn_url ); ?>"<?php echo $btn_target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<span class="zfb-wo-btn-roll" data-text="<?php echo esc_attr( $btn_label ); ?>">
									<span class="zfb-wo-btn-roll-inner"><?php echo esc_html( $btn_label ); ?></span>
								</span>
								<span class="zfb-wo-btn-icon" aria-hidden="true"><?php echo $arrow_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							</a>
						<?php endif; ?>
					</header>

					<?php foreach ( $cards as $card ) : ?>
						<?php
						$img_url  = ! empty( $card['image']['url'] ) ? (string) $card['image']['url'] : '';
						$badge    = trim( (string) ( $card['badge'] ?? '' ) );
						$title    = trim( (string) ( $card['title'] ?? '' ) );
						$desc     = trim( (string) ( $card['description'] ?? '' ) );
						$feat_raw = trim( (string) ( $card['features'] ?? '' ) );
						$features = array_values(
							array_filter(
								array_map( 'trim', preg_split( '/\r\n|\r|\n/', $feat_raw ) ?: [] )
							)
						);
						?>
						<article class="zfb-wo-card">
							<div class="zfb-wo-media">
								<?php if ( '' !== $img_url ) : ?>
									<img
										class="zfb-wo-img"
										src="<?php echo esc_url( $img_url ); ?>"
										alt="<?php echo esc_attr( '' !== $title ? $title : $badge ); ?>"
										loading="lazy"
										decoding="async"
									/>
								<?php endif; ?>
							</div>

							<?php if ( '' !== $badge ) : ?>
								<span class="zfb-wo-badge"><?php echo esc_html( $badge ); ?></span>
							<?php endif; ?>

							<?php if ( '' !== $title ) : ?>
								<h3 class="zfb-wo-card-title"><?php echo esc_html( $title ); ?></h3>
							<?php endif; ?>

							<?php if ( '' !== $desc ) : ?>
								<p class="zfb-wo-card-desc"><?php echo wp_kses( nl2br( $desc ), $allowed_html ); ?></p>
							<?php endif; ?>

							<?php if ( ! empty( $features ) ) : ?>
								<ul class="zfb-wo-list">
									<?php foreach ( $features as $feat ) : ?>
										<li><?php echo esc_html( $feat ); ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	}
}
