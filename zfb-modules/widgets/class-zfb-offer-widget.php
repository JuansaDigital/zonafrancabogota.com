<?php
/**
 * Widget Elementor: ZFB Oferta
 * Grilla de 3 columnas con intro en Celda 1 y 5 tarjetas fotográficas editables con enlace "Conozca más aquí".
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

class ZFB_Offer_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_offer';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Oferta', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-gallery-grid';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'oferta', 'inmobiliario', 'bodegas', 'oficinas', 'data center', 'bts', 'mantenimiento', 'zona franca' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-offer' ];
	}

	protected function register_controls(): void {
		/* =====================================================================
		   CONTENIDO 1: ENCABEZADO (CELDA 1)
		   ===================================================================== */
		$this->start_controls_section(
			'section_header',
			[
				'label' => esc_html__( 'Encabezado (Celda 1)', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'eyebrow',
			[
				'label'       => esc_html__( 'Eyebrow (opcional)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'SOLUCIONES INMOBILIARIAS',
				'label_block' => true,
			]
		);

		$this->add_control(
			'heading',
			[
				'label'       => esc_html__( 'Título (soporta <strong> y <br>)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 3,
				'default'     => "<strong>Encuentre</strong> el espacio\nque su operación\nnecesita",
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
				'default'     => 'Explore las alternativas para instalar, desarrollar, mantener y potencializar su operación.',
				'label_block' => true,
			]
		);

		$this->add_control(
			'default_cta_label',
			[
				'label'       => esc_html__( 'Texto por defecto del enlace', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Conozca más aquí',
				'separator'   => 'before',
				'label_block' => true,
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 2: TARJETAS DE OFERTA
		   ===================================================================== */
		$this->start_controls_section(
			'section_cards',
			[
				'label' => esc_html__( 'Tarjetas de oferta', 'zfb-modules' ),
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
			'title',
			[
				'label'       => esc_html__( 'Título', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Solución inmobiliaria',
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
				'default'     => 'Descripción breve de la solución inmobiliaria.',
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'cta_label',
			[
				'label'       => esc_html__( 'Texto del enlace (vacío usa el global)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => '',
				'placeholder' => 'Conozca más aquí',
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'link',
			[
				'label'   => esc_html__( 'Enlace (URL)', 'zfb-modules' ),
				'type'    => Controls_Manager::URL,
				'dynamic' => [ 'active' => true ],
				'default' => [ 'url' => '#' ],
			]
		);

		$this->add_control(
			'cards',
			[
				'label'       => esc_html__( 'Tarjetas', 'zfb-modules' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => [
					[
						'image'       => Plugin::get_default_media( 'oferta-01-bodegas.webp' ),
						'title'       => 'Bodegas',
						'description' => 'Bodegas industriales y logísticas de altas especificaciones, con alternativas para arriendo o venta.',
						'cta_label'   => '',
						'link'        => [ 'url' => '#' ],
					],
					[
						'image'       => Plugin::get_default_media( 'oferta-02-oficinas.webp' ),
						'title'       => 'Oficinas',
						'description' => 'Oficinas corporativas y espacios flexibles para impulsar la productividad y continuidad de su negocio.',
						'cta_label'   => '',
						'link'        => [ 'url' => '#' ],
					],
					[
						'image'       => Plugin::get_default_media( 'oferta-03-datacenter.webp' ),
						'title'       => 'Infraestructura digital y Data centers',
						'description' => 'Infraestructura especializada para operaciones digitales, conectividad y crecimiento.',
						'cta_label'   => '',
						'link'        => [ 'url' => '#' ],
					],
					[
						'image'       => Plugin::get_default_media( 'oferta-04-bts-sts.webp' ),
						'title'       => 'Proyectos BTS y STS',
						'description' => 'Desarrollos a la medida o adaptables a cada operación, para optimizar la inversión en infraestructura.',
						'cta_label'   => '',
						'link'        => [ 'url' => '#' ],
					],
					[
						'image'       => Plugin::get_default_media( 'oferta-05-mantenimiento.webp' ),
						'title'       => 'Mantenimiento',
						'description' => 'Mantenimiento preventivo, correctivo y adecuación de inmuebles.',
						'cta_label'   => '',
						'link'        => [ 'url' => '#' ],
					],
				],
			]
		);

		$this->add_control(
			'columns_desktop',
			[
				'label'     => esc_html__( 'Columnas en Desktop', 'zfb-modules' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '3',
				'options'   => [
					'2' => '2 columnas',
					'3' => '3 columnas',
					'4' => '4 columnas',
				],
				'selectors' => [
					'{{WRAPPER}} .zfb-offer' => '--zfb-offer-cols-desktop: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'enable_text_roll',
			[
				'label'        => esc_html__( 'Animación text-roll en enlaces', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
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
					'{{WRAPPER}} .zfb-offer' => '--zfb-btn-roll-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 1: LAYOUT Y ENCABEZADO
		   ===================================================================== */
		$this->start_controls_section(
			'style_layout_section',
			[
				'label' => esc_html__( 'Layout y encabezado', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'zfb_res_reference',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Título:</b> Móvil <code>1.75rem</code> (28px) · Desktop <code>2.5rem</code> (40px) · ≥1920px <code>2.625–4rem</code><br>• <b>Título tarjeta:</b> Móvil <code>1.375rem</code> · Desktop <code>1.4375rem</code> · ≥1920px <code>1.55–2.25rem</code><br>• <b>Foto:</b> Proporción <code>4:3</code> · Radio <code>var(--zfb-radius-m)</code> · <b>Acento:</b> <code>#006937</code></div>',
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
					'{{WRAPPER}} .zfb-offer-wrap' => 'padding-inline: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-offer' => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'section_bg',
			[
				'label'     => esc_html__( 'Color de fondo de la sección', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-offer' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'accent_color',
			[
				'label'     => esc_html__( 'Color principal (Títulos y enlaces)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-offer' => '--zfb-offer-accent: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'eyebrow_color',
			[
				'label'     => esc_html__( 'Color del eyebrow', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-offer-eyebrow' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'eyebrow_dot_color',
			[
				'label'     => esc_html__( 'Color del punto del eyebrow', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-offer' => '--zfb-offer-dot: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'heading_typography',
				'label'     => esc_html__( 'Tipografía del título', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-offer-heading',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'heading_color',
			[
				'label'     => esc_html__( 'Color del título', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-offer-heading' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'desc_typography',
				'label'     => esc_html__( 'Tipografía de descripción', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-offer-desc',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'desc_color',
			[
				'label'     => esc_html__( 'Color de descripción', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-offer-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 2: TARJETAS, FOTOS Y ENLACES
		   ===================================================================== */
		$this->start_controls_section(
			'style_cards_section',
			[
				'label' => esc_html__( 'Tarjetas, fotografías y enlaces', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'grid_gap',
			[
				'label'      => esc_html__( 'Separación entre columnas', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0.75, 'max' => 5, 'step' => 0.125 ],
					'px'  => [ 'min' => 12, 'max' => 80 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-offer' => '--zfb-offer-col-gap: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .zfb-offer-grid' => 'column-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'grid_row_gap',
			[
				'label'      => esc_html__( 'Separación entre filas', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 1, 'max' => 6, 'step' => 0.125 ],
					'px'  => [ 'min' => 16, 'max' => 96 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-offer' => '--zfb-offer-row-gap: {{SIZE}}{{UNIT}};',
					'(tablet){{WRAPPER}} .zfb-offer-grid' => 'row-gap: {{SIZE}}{{UNIT}};',
					'(mobile){{WRAPPER}} .zfb-offer-grid' => 'row-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'photo_radius',
			[
				'label'      => esc_html__( 'Radio de esquinas de la fotografía', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0, 'max' => 3, 'step' => 0.125 ],
					'px'  => [ 'min' => 0, 'max' => 48 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-offer-media' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'card_title_typography',
				'label'     => esc_html__( 'Tipografía título de tarjeta', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-offer-card-title',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'card_title_color',
			[
				'label'     => esc_html__( 'Color título de tarjeta', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-offer-card-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'card_desc_typography',
				'label'    => esc_html__( 'Tipografía descripción de tarjeta', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-offer-card-desc',
			]
		);

		$this->add_control(
			'card_desc_color',
			[
				'label'     => esc_html__( 'Color descripción de tarjeta', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-offer-card-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'cta_typography',
				'label'     => esc_html__( 'Tipografía del enlace', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-offer-cta',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'cta_color',
			[
				'label'     => esc_html__( 'Color del enlace y círculo', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-offer' => '--zfb-offer-cta-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();

		$eyebrow           = trim( (string) ( $settings['eyebrow'] ?? '' ) );
		$heading           = trim( (string) ( $settings['heading'] ?? '' ) );
		$heading_tag       = in_array( (string) ( $settings['heading_tag'] ?? 'h2' ), [ 'h1', 'h2', 'h3' ], true ) ? (string) $settings['heading_tag'] : 'h2';
		$description       = trim( (string) ( $settings['description'] ?? '' ) );
		$default_cta_label = trim( (string) ( $settings['default_cta_label'] ?? 'Conozca más aquí' ) );
		$cards             = is_array( $settings['cards'] ?? null ) ? $settings['cards'] : [];
		$enable_roll       = 'yes' === ( $settings['enable_text_roll'] ?? 'yes' );
		$enable_roll_mob   = 'yes' === ( $settings['enable_text_roll_mobile'] ?? 'no' );

		$classes = [ 'zfb-module', 'zfb-offer' ];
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

		$arrow_svg = '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 8h10"/><path d="M9 4l4 4-4 4"/></svg>';
		?>
		<section class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
			<div class="zfb-offer-wrap">
				<div class="zfb-offer-grid">
					<header class="zfb-offer-intro">
						<?php if ( '' !== $eyebrow ) : ?>
							<p class="zfb-offer-eyebrow">
								<span class="zfb-offer-eyebrow-dot" aria-hidden="true"></span>
								<span><?php echo esc_html( $eyebrow ); ?></span>
							</p>
						<?php endif; ?>

						<?php if ( '' !== $heading ) : ?>
							<<?php echo esc_html( $heading_tag ); ?> class="zfb-offer-heading">
								<?php echo wp_kses( nl2br( $heading ), $allowed_html ); ?>
							</<?php echo esc_html( $heading_tag ); ?>>
						<?php endif; ?>

						<?php if ( '' !== $description ) : ?>
							<p class="zfb-offer-desc"><?php echo wp_kses( nl2br( $description ), $allowed_html ); ?></p>
						<?php endif; ?>
					</header>

					<?php foreach ( $cards as $card ) : ?>
						<?php
						$img_url   = ! empty( $card['image']['url'] ) ? (string) $card['image']['url'] : '';
						$title     = trim( (string) ( $card['title'] ?? '' ) );
						$desc      = trim( (string) ( $card['description'] ?? '' ) );
						$cta_label = trim( (string) ( $card['cta_label'] ?? '' ) );
						if ( '' === $cta_label ) {
							$cta_label = $default_cta_label;
						}
						$url    = ! empty( $card['link']['url'] ) ? (string) $card['link']['url'] : '';
						$target = ! empty( $card['link']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
						?>
						<article class="zfb-offer-card">
							<div class="zfb-offer-media">
								<?php if ( '' !== $img_url ) : ?>
									<?php if ( '' !== $url ) : ?>
										<a class="zfb-offer-media-link" href="<?php echo esc_url( $url ); ?>"<?php echo $target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-label="<?php echo esc_attr( $title ); ?>">
											<img class="zfb-offer-img" src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" decoding="async" />
										</a>
									<?php else : ?>
										<img class="zfb-offer-img" src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" decoding="async" />
									<?php endif; ?>
								<?php endif; ?>
							</div>

							<?php if ( '' !== $title ) : ?>
								<h3 class="zfb-offer-card-title"><?php echo esc_html( $title ); ?></h3>
							<?php endif; ?>

							<?php if ( '' !== $desc ) : ?>
								<p class="zfb-offer-card-desc"><?php echo wp_kses( nl2br( $desc ), $allowed_html ); ?></p>
							<?php endif; ?>

							<?php if ( '' !== $cta_label && '' !== $url ) : ?>
								<a class="zfb-offer-cta" href="<?php echo esc_url( $url ); ?>"<?php echo $target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
									<span class="zfb-offer-cta-circle" aria-hidden="true"><?php echo $arrow_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									<span class="zfb-offer-cta-roll" data-text="<?php echo esc_attr( $cta_label ); ?>">
										<span class="zfb-offer-cta-roll-inner"><?php echo esc_html( $cta_label ); ?></span>
									</span>
								</a>
							<?php endif; ?>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	}
}
