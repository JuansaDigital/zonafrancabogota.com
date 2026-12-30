<?php
/**
 * Widget Elementor: ZFB Oferta Mantenimiento
 * Contenedor verde profundo (#002E23) con píldoras animadas (#016C58) y grilla de 3 tarjetas fotográficas.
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

class ZFB_Maintenance_Offer_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_maintenance_offer';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Oferta Mantenimiento', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-gallery-grid';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'oferta', 'mantenimiento', 'preventivo', 'correctivo', 'adecuacion', 'zona franca' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-maintenance-offer' ];
	}

	public function get_script_depends(): array {
		return [ 'zfb-maintenance-offer' ];
	}

	protected function register_controls(): void {
		/* =====================================================================
		   CONTENIDO: ENCABEZADO Y TARJETAS
		   ===================================================================== */
		$this->start_controls_section(
			'section_content',
			[
				'label' => esc_html__( 'Contenido y servicios', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'heading',
			[
				'label'       => esc_html__( 'Título (soporta <strong> y saltos de línea)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => "Cuidado y sostenimiento\nde sus activos inmobiliarios",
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
				'default'     => "Evite coordinar con múltiples empresas su mantenimiento.\nEl Grupo ZFB lo hace todo por usted.",
				'label_block' => true,
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'image',
			[
				'label'   => esc_html__( 'Fotografía', 'zfb-modules' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'default' => Plugin::get_default_media( 'mantenimiento-preventivo.webp' ),
			]
		);

		$repeater->add_control(
			'title',
			[
				'label'       => esc_html__( 'Título del servicio', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Mantenimiento preventivo',
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'desc',
			[
				'label'       => esc_html__( 'Descripción', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 3,
				'default'     => 'Planes personalizados para anticipar fallas, prolongar la vida útil de los inmuebles y reducir intervenciones correctivas imprevistas.',
				'label_block' => true,
			]
		);

		$this->add_control(
			'cards',
			[
				'label'       => esc_html__( 'Servicios de mantenimiento', 'zfb-modules' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ title }}}',
				'separator'   => 'before',
				'default'     => [
					[
						'image' => Plugin::get_default_media( 'mantenimiento-preventivo.webp' ),
						'title' => 'Mantenimiento preventivo',
						'desc'  => 'Planes personalizados para anticipar fallas, prolongar la vida útil de los inmuebles y reducir intervenciones correctivas imprevistas.',
					],
					[
						'image' => Plugin::get_default_media( 'mantenimiento-correctivo.webp' ),
						'title' => 'Mantenimiento correctivo',
						'desc'  => 'Atención especializada de daños y fallas en los sistemas del inmueble para restablecer su funcionamiento y favorecer la continuidad operativa.',
					],
					[
						'image' => Plugin::get_default_media( 'mantenimiento-adecuacion.webp' ),
						'title' => 'Adecuación de inmuebles',
						'desc'  => 'Optimice sus espacios conforme a sus necesidades de la mano de un experto.',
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
					'{{WRAPPER}} .zfb-mo' => '--zfb-mo-cols-desktop: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'show_shapes',
			[
				'label'        => esc_html__( 'Mostrar píldoras decorativas animadas', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Sí', 'zfb-modules' ),
				'label_off'    => esc_html__( 'No', 'zfb-modules' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'anim_duration',
			[
				'label'      => esc_html__( 'Velocidad animación píldoras (ms)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [ 'ms' => [ 'min' => 200, 'max' => 1400, 'step' => 50 ] ],
				'default'    => [ 'unit' => 'ms', 'size' => 700 ],
				'condition'  => [ 'show_shapes' => 'yes' ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-mo' => '--zfb-mo-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 1: CONTENEDOR Y PÍLDORAS
		   ===================================================================== */
		$this->start_controls_section(
			'style_section',
			[
				'label' => esc_html__( 'Contenedor y píldoras', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'zfb_res_reference',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Fondo caja:</b> <code>#002E23</code> · <b>Píldoras:</b> <code>#016C58</code> (<code>700ms</code>)<br>• <b>Tarjetas:</b> 1 / 2 / 3 columnas · Foto <code>4:3</code><br>• <b>Título tarjeta:</b> <code>1.375rem</code> · ≥1920px <code>1.5–2.15rem</code></div>',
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
					'{{WRAPPER}} .zfb-mo-wrap' => 'padding-inline: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-mo' => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'box_bg',
			[
				'label'     => esc_html__( 'Color de fondo de la caja', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-mo' => '--zfb-mo-bg: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'pill_color',
			[
				'label'     => esc_html__( 'Color de píldoras decorativas', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-mo' => '--zfb-mo-pill: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'box_radius',
			[
				'label'      => esc_html__( 'Radio de esquinas de la caja', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0, 'max' => 4, 'step' => 0.125 ],
					'px'  => [ 'min' => 0, 'max' => 64 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-mo-box' => 'border-radius: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .zfb-mo-heading' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'heading_typography',
				'label'    => esc_html__( 'Tipografía del título principal', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-mo-heading',
			]
		);

		$this->add_responsive_control(
			'header_max_width',
			[
				'label'      => esc_html__( 'Ancho máximo del encabezado', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px', '%' ],
				'range'      => [
					'rem' => [ 'min' => 20, 'max' => 100 ],
					'px'  => [ 'min' => 300, 'max' => 1600, 'step' => 20 ],
					'%'   => [ 'min' => 30, 'max' => 100 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-mo-header' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'desc_color',
			[
				'label'     => esc_html__( 'Color de la descripción', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-mo-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'desc_typography',
				'label'    => esc_html__( 'Tipografía de la descripción', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-mo-desc',
			]
		);

		$this->add_control(
			'card_title_color',
			[
				'label'     => esc_html__( 'Color título de tarjeta', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-mo-card-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'card_title_typography',
				'label'    => esc_html__( 'Tipografía título de tarjeta', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-mo-card-title',
			]
		);

		$this->add_control(
			'card_desc_color',
			[
				'label'     => esc_html__( 'Color descripción de tarjeta', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-mo-card-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'card_desc_typography',
				'label'    => esc_html__( 'Tipografía descripción de tarjeta', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-mo-card-desc',
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 3: TARJETAS E IMÁGENES
		   ===================================================================== */
		$this->start_controls_section(
			'style_cards_section',
			[
				'label' => esc_html__( 'Tarjetas e imágenes', 'zfb-modules' ),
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
					'rem' => [ 'min' => 0.75, 'max' => 4, 'step' => 0.125 ],
					'px'  => [ 'min' => 12, 'max' => 64 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-mo-grid' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'media_radius',
			[
				'label'      => esc_html__( 'Radio de esquinas de fotografías', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0, 'max' => 3, 'step' => 0.125 ],
					'px'  => [ 'min' => 0, 'max' => 48 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-mo-media' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings    = $this->get_settings_for_display();
		$heading     = trim( (string) ( $settings['heading'] ?? '' ) );
		$heading_tag = in_array( (string) ( $settings['heading_tag'] ?? 'h2' ), [ 'h1', 'h2', 'h3' ], true ) ? (string) $settings['heading_tag'] : 'h2';
		$description = trim( (string) ( $settings['description'] ?? '' ) );
		$cards       = is_array( $settings['cards'] ?? null ) ? $settings['cards'] : [];
		$show_shapes = 'yes' === ( $settings['show_shapes'] ?? 'yes' );
		$is_editor   = \Elementor\Plugin::$instance->editor->is_edit_mode();

		$allowed_html = [
			'strong' => [],
			'b'      => [],
			'br'     => [],
			'span'   => [ 'class' => [] ],
		];
		?>
		<section class="zfb-module zfb-mo">
			<div class="zfb-mo-wrap">
				<div class="zfb-mo-box<?php echo $is_editor ? ' is-visible' : ''; ?>" data-zfb-mo-reveal>
					<?php if ( $show_shapes ) : ?>
						<div class="zfb-mo-shapes" aria-hidden="true">
							<span class="zfb-mo-shape zfb-mo-shape-1"></span>
							<span class="zfb-mo-shape zfb-mo-shape-2"></span>
							<span class="zfb-mo-shape zfb-mo-shape-3"></span>
						</div>
					<?php endif; ?>

					<header class="zfb-mo-header">
						<?php if ( '' !== $heading ) : ?>
							<<?php echo esc_html( $heading_tag ); ?> class="zfb-mo-heading">
								<?php echo wp_kses( nl2br( $heading ), $allowed_html ); ?>
							</<?php echo esc_html( $heading_tag ); ?>>
						<?php endif; ?>

						<?php if ( '' !== $description ) : ?>
							<p class="zfb-mo-desc"><?php echo wp_kses( nl2br( $description ), $allowed_html ); ?></p>
						<?php endif; ?>
					</header>

					<?php if ( ! empty( $cards ) ) : ?>
						<div class="zfb-mo-grid">
							<?php foreach ( $cards as $card ) : ?>
								<?php
								$img_url = ! empty( $card['image']['url'] ) ? (string) $card['image']['url'] : '';
								$title   = trim( (string) ( $card['title'] ?? '' ) );
								$desc    = trim( (string) ( $card['desc'] ?? '' ) );
								?>
								<article class="zfb-mo-card">
									<div class="zfb-mo-media">
										<?php if ( '' !== $img_url ) : ?>
											<img
												class="zfb-mo-img"
												src="<?php echo esc_url( $img_url ); ?>"
												alt="<?php echo esc_attr( '' !== $title ? $title : 'Mantenimiento ZFB' ); ?>"
												loading="lazy"
												decoding="async"
											/>
										<?php endif; ?>
									</div>

									<?php if ( '' !== $title ) : ?>
										<h3 class="zfb-mo-card-title"><?php echo esc_html( $title ); ?></h3>
									<?php endif; ?>

									<?php if ( '' !== $desc ) : ?>
										<p class="zfb-mo-card-desc"><?php echo wp_kses( nl2br( $desc ), $allowed_html ); ?></p>
									<?php endif; ?>
								</article>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php
	}
}
