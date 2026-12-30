<?php
/**
 * Widget Elementor: ZFB Cards.
 *
 * Grid de 4 tarjetas fotográficas verticales (configurable 2/3/4 columnas en PC)
 * con animación de revelado Glassmorphism/blur en hover (700ms) en escritorio y
 * franja descriptiva siempre visible en móvil/tablet.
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

final class ZFB_Cards_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_cards';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Cards', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-posts-grid';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'cards', 'tarjetas', 'operacion', 'hover', 'glass', 'blur' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-cards' ];
	}

	protected function register_controls(): void {
		/* =====================================================================
		   CONTENIDO 1: ENCABEZADO
		   ===================================================================== */
		$this->start_controls_section(
			'header_section',
			[
				'label' => esc_html__( 'Encabezado', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'header_style',
			[
				'label'   => esc_html__( 'Estilo de encabezado', 'zfb-modules' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'split',
				'options' => [
					'split'    => esc_html__( 'Estilo 1 (2 columnas: izquierda / derecha)', 'zfb-modules' ),
					'centered' => esc_html__( 'Estilo 2 (Centrado)', 'zfb-modules' ),
				],
			]
		);

		$this->add_control(
			'heading',
			[
				'label'   => esc_html__( 'Título (soporta <strong>)', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXTAREA,
				'dynamic' => [ 'active' => true ],
				'rows'    => 2,
				'default' => 'Administración y operación',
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
			'intro',
			[
				'label'   => esc_html__( 'Descripción derecha', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXTAREA,
				'dynamic' => [ 'active' => true ],
				'rows'    => 3,
				'default' => 'Respaldo operativo, normativo y tecnológico del usuario operador con más experiencia multisectorial del país.',
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 2: TARJETAS (REPEATER)
		   ===================================================================== */
		$this->start_controls_section(
			'cards_section',
			[
				'label' => esc_html__( 'Tarjetas', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'title',
			[
				'label'       => esc_html__( 'Título de la tarjeta', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Certificación Carbono Neutro Iso (numero)',
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'description',
			[
				'label'   => esc_html__( 'Descripción (visible en hover PC y fija en móvil)', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXTAREA,
				'dynamic' => [ 'active' => true ],
				'rows'    => 3,
				'default' => '',
			]
		);

		$repeater->add_control(
			'image',
			[
				'label'   => esc_html__( 'Fotografía', 'zfb-modules' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'default' => Plugin::get_default_media( 'cards-01-carbono-neutro.webp' ),
			]
		);

		$repeater->add_control(
			'link',
			[
				'label'       => esc_html__( 'Enlace (opcional)', 'zfb-modules' ),
				'type'        => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'default'     => [ 'url' => '' ],
				'placeholder' => 'https://...',
			]
		);

		$this->add_control(
			'cards',
			[
				'label'       => esc_html__( 'Lista de tarjetas', 'zfb-modules' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => [
					[
						'title'       => 'Certificación Carbono Neutro Iso (numero)',
						'description' => 'Permite a clientes vincular sus operaciones con una infraestructura comprometida con la sostenibilidad y el cuidado del medio ambiente.',
						'image'       => Plugin::get_default_media( 'cards-01-carbono-neutro.webp' ),
					],
					[
						'title'       => 'Acompañamiento operativo 24/7',
						'description' => 'Soporte para facilitar la continuidad y la gestión de empresas usuarias.',
						'image'       => Plugin::get_default_media( 'cards-02-acompanamiento-24-7.webp' ),
					],
					[
						'title'       => 'Tableros inteligentes',
						'description' => 'Seguimiento de las operaciones y sus registros que apoyan la excelencia en la ejecución.',
						'image'       => Plugin::get_default_media( 'cards-03-tableros-inteligentes.webp' ),
					],
					[
						'title'       => 'Aprendizaje a través de IA y Bot de atención',
						'description' => 'Acompañamiento operativo, aduanero, jurídico y tecnológico, a través de software propio PICIZ, herramientas de IA y Frank bot de atención.',
						'image'       => Plugin::get_default_media( 'cards-04-ia-frank-bot.webp' ),
					],
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 1: SECCIÓN, GRID Y ANIMACIÓN
		   ===================================================================== */
		$this->start_controls_section(
			'style_section',
			[
				'label' => esc_html__( 'Sección, grid y animación', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'zfb_res_reference',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Columnas:</b> Móvil <code>1</code> · Tablet <code>2</code> · Desktop y ≥1920px <code>4</code><br>• <b>Título sección:</b> Móvil <code>1.75rem</code> (28px) · Desktop <code>2.5rem</code> (40px) · ≥1920px <code>2.625–4rem</code><br>• <b>Título tarjeta:</b> Móvil <code>1.375rem</code> · Desktop <code>1.3125rem</code> (21px) · ≥1920px <code>1.45–2.1rem</code><br>• <b>Altura tarjeta:</b> Desktop <code>29rem</code> · ≥1920px <code>33–48rem</code> · <b>Hover:</b> <code>700ms</code></div>',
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
					'{{WRAPPER}} .zfb-cards-wrap' => 'padding-inline: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'desktop_columns',
			[
				'label'     => esc_html__( 'Columnas en Escritorio', 'zfb-modules' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '4',
				'options'   => [
					'2' => '2 columnas',
					'3' => '3 columnas',
					'4' => '4 columnas (Diseño original)',
				],
				'selectors' => [
					'{{WRAPPER}} .zfb-cards' => '--zfb-cards-cols-desktop: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-cards' => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'section_bg',
			[
				'label'     => esc_html__( 'Color de fondo de la sección', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cards' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'card_min_height',
			[
				'label'      => esc_html__( 'Altura de tarjetas', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 14, 'max' => 50 ],
					'px'  => [ 'min' => 220, 'max' => 800, 'step' => 10 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-cards-item' => 'aspect-ratio: auto; height: {{SIZE}}{{UNIT}}; min-height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'card_radius',
			[
				'label'      => esc_html__( 'Radio de esquinas', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0, 'max' => 4, 'step' => 0.125 ],
					'px'  => [ 'min' => 0, 'max' => 64 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-cards-item' => 'border-radius: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .zfb-cards' => '--zfb-cards-duration: {{SIZE}}ms;',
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
				'name'     => 'heading_typography',
				'label'    => esc_html__( 'Tipografía del título principal', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-cards-heading',
			]
		);

		$this->add_responsive_control(
			'heading_color',
			[
				'label'     => esc_html__( 'Color del título principal', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cards-heading' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'header_max_width',
			[
				'label'      => esc_html__( 'Ancho máximo del encabezado', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px', '%' ],
				'range'      => [
					'rem' => [ 'min' => 20, 'max' => 120 ],
					'px'  => [ 'min' => 300, 'max' => 1800, 'step' => 20 ],
					'%'   => [ 'min' => 30, 'max' => 100 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-cards-header' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'intro_typography',
				'label'     => esc_html__( 'Tipografía de descripción', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-cards-intro',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'intro_color',
			[
				'label'     => esc_html__( 'Color de descripción', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cards-intro' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'intro_max_width',
			[
				'label'      => esc_html__( 'Ancho máximo de la descripción', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ch', 'rem', 'px', '%' ],
				'range'      => [
					'ch'  => [ 'min' => 20, 'max' => 120 ],
					'rem' => [ 'min' => 20, 'max' => 100 ],
					'px'  => [ 'min' => 300, 'max' => 1600, 'step' => 20 ],
					'%'   => [ 'min' => 30, 'max' => 100 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-cards-intro' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'card_title_typography',
				'label'     => esc_html__( 'Tipografía título de tarjeta', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-cards-title',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'card_title_color',
			[
				'label'     => esc_html__( 'Color título de tarjeta', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cards-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'card_desc_typography',
				'label'     => esc_html__( 'Tipografía descripción de tarjeta', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-cards-desc',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'card_desc_color',
			[
				'label'     => esc_html__( 'Color descripción de tarjeta', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cards-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings    = $this->get_settings_for_display();
		$heading     = (string) ( $settings['heading'] ?? '' );
		$heading_tag = in_array( (string) ( $settings['heading_tag'] ?? 'h2' ), [ 'h1', 'h2', 'h3' ], true ) ? (string) $settings['heading_tag'] : 'h2';
		$intro       = (string) ( $settings['intro'] ?? '' );
		$cards       = is_array( $settings['cards'] ?? null ) ? $settings['cards'] : [];
		if ( empty( $cards ) ) {
			return;
		}

		$allowed_html = [
			'strong' => [],
			'b'      => [],
			'br'     => [],
			'span'   => [ 'class' => [] ],
		];
		$header_style = 'centered' === (string) ( $settings['header_style'] ?? 'split' ) ? 'centered' : 'split';
		$cols_desktop = in_array( (string) ( $settings['desktop_columns'] ?? '4' ), [ '2', '3', '4' ], true ) ? (string) $settings['desktop_columns'] : '4';
		?>
		<section class="zfb-module zfb-cards zfb-cards--<?php echo esc_attr( $header_style ); ?> zfb-cards--cols-<?php echo esc_attr( $cols_desktop ); ?>">
			<div class="zfb-cards-wrap">
				<div class="zfb-cards-header">
					<?php if ( '' !== trim( $heading ) ) : ?>
						<<?php echo esc_html( $heading_tag ); ?> class="zfb-cards-heading"><?php echo wp_kses( nl2br( $heading ), $allowed_html ); ?></<?php echo esc_html( $heading_tag ); ?>>
					<?php endif; ?>

					<?php if ( '' !== trim( $intro ) ) : ?>
						<p class="zfb-cards-intro"><?php echo nl2br( esc_html( $intro ) ); ?></p>
					<?php endif; ?>
				</div>

				<div class="zfb-cards-grid">
					<?php foreach ( $cards as $card ) : ?>
						<?php
						$card_title  = (string) ( $card['title'] ?? '' );
						$card_desc   = (string) ( $card['description'] ?? '' );
						$img_url     = is_array( $card['image'] ?? null ) ? (string) ( $card['image']['url'] ?? '' ) : '';
						$link_url    = is_array( $card['link'] ?? null ) ? (string) ( $card['link']['url'] ?? '' ) : '';
						$is_external = ! empty( $card['link']['is_external'] );
						$nofollow    = ! empty( $card['link']['nofollow'] );
						$has_link    = '' !== trim( $link_url );

						$rel_parts = [];
						if ( $is_external ) {
							$rel_parts[] = 'noopener';
							$rel_parts[] = 'noreferrer';
						}
						if ( $nofollow ) {
							$rel_parts[] = 'nofollow';
						}
						?>
						<article class="zfb-cards-item" tabindex="<?php echo $has_link ? '-1' : '0'; ?>">
							<?php if ( $has_link ) : ?>
								<a
									class="zfb-cards-link"
									href="<?php echo esc_url( $link_url ); ?>"
									<?php echo $is_external ? 'target="_blank"' : ''; ?>
									<?php echo ! empty( $rel_parts ) ? 'rel="' . esc_attr( implode( ' ', $rel_parts ) ) . '"' : ''; ?>
								>
							<?php endif; ?>

							<?php if ( '' !== trim( $img_url ) ) : ?>
								<img
									class="zfb-cards-img"
									src="<?php echo esc_url( $img_url ); ?>"
									alt="<?php echo esc_attr( $card_title ); ?>"
									loading="lazy"
									decoding="async"
								/>
							<?php endif; ?>

							<div class="zfb-cards-scrim" aria-hidden="true"></div>

							<div class="zfb-cards-panel">
								<?php if ( '' !== trim( $card_title ) ) : ?>
									<h3 class="zfb-cards-title"><?php echo esc_html( $card_title ); ?></h3>
								<?php endif; ?>

								<?php if ( '' !== trim( $card_desc ) ) : ?>
									<div class="zfb-cards-desc-wrap">
										<div class="zfb-cards-desc-inner">
											<p class="zfb-cards-desc"><?php echo nl2br( esc_html( $card_desc ) ); ?></p>
										</div>
									</div>
								<?php endif; ?>
							</div>

							<?php if ( $has_link ) : ?>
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
