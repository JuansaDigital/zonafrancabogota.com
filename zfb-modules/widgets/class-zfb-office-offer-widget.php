<?php
/**
 * Widget Elementor: ZFB Oferta Oficinas
 * Encabezado centrado + botón CTA verde y grilla 3×3 de tarjetas fotográficas con frosted glass.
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

class ZFB_Office_Offer_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_office_offer';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Oferta Oficinas', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-gallery-grid';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'oferta', 'oficinas', 'servicios', 'beneficios', 'glass', 'zona franca' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-office-offer' ];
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
			'heading',
			[
				'label'       => esc_html__( 'Título (soporta <strong> y <br>)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => "Espacios que se adaptan\nal ritmo de su negocio",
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
				'default'     => 'Oficinas corporativas que combinan infraestructura dentro de un ecosistema de servicios de valor agregado y bienestar.',
				'label_block' => true,
			]
		);

		$this->add_control(
			'btn_label',
			[
				'label'       => esc_html__( 'Texto del botón (vacío para ocultar)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Conocer oficinas disponibles',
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
					'{{WRAPPER}} .zfb-oo' => '--zfb-btn-roll-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 2: TARJETAS DE SERVICIOS Y BENEFICIOS
		   ===================================================================== */
		$this->start_controls_section(
			'section_cards',
			[
				'label' => esc_html__( 'Tarjetas de oficinas (9 por defecto)', 'zfb-modules' ),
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
				'default' => Plugin::get_default_media( 'oferta-02-oficinas.webp' ),
			]
		);

		$repeater->add_control(
			'title',
			[
				'label'       => esc_html__( 'Título de la tarjeta', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => 'Beneficio corporativo',
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'description',
			[
				'label'       => esc_html__( 'Descripción (opcional — despliega en hover PC)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 3,
				'default'     => '',
				'label_block' => true,
			]
		);

		$default_img = Plugin::get_default_media( 'oferta-02-oficinas.webp' );
		$default_titles = [
			'Oficinas desde un puesto de trabajo o 130 m² sin contrato de permanencia',
			'Tarifas de energía competitivas',
			'Salas de juntas',
			'Seguridad 24/7',
			'Centro de bienestar',
			'Hotel, restaurantes y supermercados.',
			'Estacionamientos para colaboradores y visitantes',
			'Transporte interno',
			'Ambulancia 24h, carro de bomberos y brigada dentro del parque',
		];

		$defaults = [];
		foreach ( $default_titles as $t ) {
			$defaults[] = [
				'image' => $default_img,
				'title' => $t,
			];
		}

		$this->add_control(
			'cards',
			[
				'label'       => esc_html__( 'Tarjetas', 'zfb-modules' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => $defaults,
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
					'{{WRAPPER}} .zfb-oo' => '--zfb-oo-cols-desktop: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'hover_duration',
			[
				'label'      => esc_html__( 'Velocidad animación hover (ms)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [ 'ms' => [ 'min' => 200, 'max' => 1400, 'step' => 50 ] ],
				'default'    => [ 'unit' => 'ms', 'size' => 700 ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-oo' => '--zfb-oo-duration: {{SIZE}}ms;',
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
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Título:</b> Móvil <code>1.75rem</code> · Desktop <code>2.5rem</code> · ≥1920px <code>2.625–4rem</code><br>• <b>Tarjetas:</b> 1 / 2 / 3 columnas · Proporción <code>4:3</code> · Glass claro<br>• <b>Título tarjeta:</b> Móvil <code>1.1875rem</code> · Desktop <code>1.25rem</code> · ≥1920px <code>1.375–2rem</code></div>',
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
					'{{WRAPPER}} .zfb-oo-wrap' => 'padding-inline: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-oo-wrap' => 'max-width: {{SIZE}}{{UNIT}}; margin-inline: auto;',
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
					'{{WRAPPER}} .zfb-oo' => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'section_bg',
			[
				'label'     => esc_html__( 'Fondo de la sección', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-oo' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'accent_color',
			[
				'label'     => esc_html__( 'Color principal (acento global)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-oo' => '--zfb-oo-accent: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-oo-heading' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'heading_typography',
				'label'    => esc_html__( 'Tipografía del título', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-oo-heading',
			]
		);

		$this->add_control(
			'desc_color',
			[
				'label'     => esc_html__( 'Color de la descripción', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-oo-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'desc_typography',
				'label'    => esc_html__( 'Tipografía de la descripción', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-oo-desc',
			]
		);

		$this->add_control(
			'card_title_color',
			[
				'label'     => esc_html__( 'Color título de tarjeta', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-oo-card-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'card_title_typography',
				'label'    => esc_html__( 'Tipografía título de tarjeta', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-oo-card-title',
			]
		);

		$this->add_control(
			'card_desc_color',
			[
				'label'     => esc_html__( 'Color descripción de tarjeta', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-oo-card-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'card_desc_typography',
				'label'    => esc_html__( 'Tipografía descripción de tarjeta', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-oo-card-desc',
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 3: TARJETAS Y BOTÓN CTA
		   ===================================================================== */
		$this->start_controls_section(
			'style_cards_btn_section',
			[
				'label' => esc_html__( 'Tarjetas y botón', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'grid_gap',
			[
				'label'      => esc_html__( 'Espacio entre tarjetas', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0.5, 'max' => 4, 'step' => 0.125 ],
					'px'  => [ 'min' => 8, 'max' => 64 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-oo-grid' => 'gap: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .zfb-oo-card' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'btn_bg',
			[
				'label'     => esc_html__( 'Fondo del botón', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-oo-btn' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_color',
			[
				'label'     => esc_html__( 'Color de texto del botón', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-oo-btn' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'btn_typography',
				'label'    => esc_html__( 'Tipografía del botón', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-oo-btn',
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings        = $this->get_settings_for_display();
		$heading         = trim( (string) ( $settings['heading'] ?? '' ) );
		$heading_tag     = in_array( (string) ( $settings['heading_tag'] ?? 'h2' ), [ 'h1', 'h2', 'h3' ], true ) ? (string) $settings['heading_tag'] : 'h2';
		$description     = trim( (string) ( $settings['description'] ?? '' ) );
		$btn_label       = trim( (string) ( $settings['btn_label'] ?? '' ) );
		$btn_url         = ! empty( $settings['btn_link']['url'] ) ? (string) $settings['btn_link']['url'] : '#';
		$btn_target      = ! empty( $settings['btn_link']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
		$enable_roll     = 'yes' === ( $settings['enable_text_roll'] ?? 'yes' );
		$enable_roll_mob = 'yes' === ( $settings['enable_text_roll_mobile'] ?? 'no' );
		$cards           = is_array( $settings['cards'] ?? null ) ? $settings['cards'] : [];

		$classes = [ 'zfb-module', 'zfb-oo' ];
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
			<div class="zfb-oo-wrap">
				<header class="zfb-oo-header">
					<?php if ( '' !== $heading ) : ?>
						<<?php echo esc_html( $heading_tag ); ?> class="zfb-oo-heading">
							<?php echo wp_kses( nl2br( $heading ), $allowed_html ); ?>
						</<?php echo esc_html( $heading_tag ); ?>>
					<?php endif; ?>

					<?php if ( '' !== $description ) : ?>
						<p class="zfb-oo-desc"><?php echo wp_kses( nl2br( $description ), $allowed_html ); ?></p>
					<?php endif; ?>

					<?php if ( '' !== $btn_label ) : ?>
						<div class="zfb-oo-actions">
							<a class="zfb-oo-btn" href="<?php echo esc_url( $btn_url ); ?>"<?php echo $btn_target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<span class="zfb-oo-btn-roll" data-text="<?php echo esc_attr( $btn_label ); ?>">
									<span class="zfb-oo-btn-roll-inner"><?php echo esc_html( $btn_label ); ?></span>
								</span>
								<span class="zfb-oo-btn-icon" aria-hidden="true"><?php echo $arrow_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							</a>
						</div>
					<?php endif; ?>
				</header>

				<?php if ( ! empty( $cards ) ) : ?>
					<div class="zfb-oo-grid">
						<?php foreach ( $cards as $card ) : ?>
							<?php
							$img_url   = ! empty( $card['image']['url'] ) ? (string) $card['image']['url'] : '';
							$title     = trim( (string) ( $card['title'] ?? '' ) );
							$card_desc = trim( (string) ( $card['description'] ?? '' ) );
							$has_desc  = '' !== $card_desc;
							?>
							<article class="zfb-oo-card<?php echo $has_desc ? ' has-desc' : ''; ?>"<?php echo $has_desc ? ' tabindex="0"' : ''; ?>>
								<?php if ( '' !== $img_url ) : ?>
									<img
										class="zfb-oo-img"
										src="<?php echo esc_url( $img_url ); ?>"
										alt="<?php echo esc_attr( wp_strip_all_tags( $title ) ); ?>"
										loading="lazy"
										decoding="async"
									/>
								<?php endif; ?>
								<div class="zfb-oo-scrim" aria-hidden="true"></div>
								<div class="zfb-oo-panel">
									<?php if ( '' !== $title ) : ?>
										<h3 class="zfb-oo-card-title"><?php echo wp_kses( nl2br( $title ), $allowed_html ); ?></h3>
									<?php endif; ?>
									<?php if ( $has_desc ) : ?>
										<div class="zfb-oo-desc-wrap">
											<div class="zfb-oo-desc-inner">
												<p class="zfb-oo-card-desc"><?php echo wp_kses( nl2br( $card_desc ), $allowed_html ); ?></p>
											</div>
										</div>
									<?php endif; ?>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
