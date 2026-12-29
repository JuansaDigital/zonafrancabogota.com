<?php
/**
 * Widget Elementor: ZFB Aliados
 * Carrusel dinámico conectado al CPT `aliados` con tarjeta blanca flotante y revelado de biografía (700ms).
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

class ZFB_Allies_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_allies';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Aliados', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-person';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'aliados', 'equipo', 'consultores', 'carrusel', 'zona franca' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-allies' ];
	}

	public function get_script_depends(): array {
		return [ 'zfb-allies' ];
	}

	protected function register_controls(): void {
		/* =====================================================================
		   CONTENIDO: ENCABEZADO Y CONSULTA
		   ===================================================================== */
		$this->start_controls_section(
			'section_content',
			[
				'label' => esc_html__( 'Contenido y carrusel', 'zfb-modules' ),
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
				'default'     => "Aliados estratégicos para\ngrandes desafíos empresariales",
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
			'intro',
			[
				'label'       => esc_html__( 'Descripción', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 3,
				'default'     => 'Red de aliados estratégicos que complementan con su experiencia y capacidades especializadas, fortaleciendo el alcance de soluciones a través de un acompañamiento integral.',
				'label_block' => true,
			]
		);

		$this->add_control(
			'hover_duration',
			[
				'label'      => esc_html__( 'Velocidad de despliegue de descripción (ms)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [ 'ms' => [ 'min' => 200, 'max' => 1400, 'step' => 50 ] ],
				'default'    => [ 'unit' => 'ms', 'size' => 700 ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-allies' => '--zfb-allies-duration: {{SIZE}}ms;',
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
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Título:</b> Móvil <code>1.75rem</code> · Desktop <code>2.5rem</code> · ≥1920px <code>2.625–4rem</code><br>• <b>Tarjetas:</b> Móvil <code>1</code> · Tablet <code>2.15</code> · Desktop <code>3.18</code> · Proporción <code>3:3.75</code><br>• <b>Nombre aliado:</b> <code>1.25rem</code> · ≥1920px <code>1.375–2rem</code> · <b>Acento:</b> <code>#006937</code></div>',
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
					'{{WRAPPER}} .zfb-allies-wrap' => 'padding-inline: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-allies' => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'section_bg',
			[
				'label'     => esc_html__( 'Fondo de la sección', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-allies' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'accent_color',
			[
				'label'     => esc_html__( 'Color principal (acento global)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-allies' => '--zfb-allies-accent: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-allies-heading' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'heading_typography',
				'label'    => esc_html__( 'Tipografía del título', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-allies-heading',
			]
		);

		$this->add_control(
			'intro_color',
			[
				'label'     => esc_html__( 'Color de la introducción', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-allies-intro' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'intro_typography',
				'label'    => esc_html__( 'Tipografía de la introducción', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-allies-intro',
			]
		);

		$this->add_control(
			'name_color',
			[
				'label'     => esc_html__( 'Color nombre de aliado', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-allies-name' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'name_typography',
				'label'    => esc_html__( 'Tipografía nombre de aliado', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-allies-name',
			]
		);

		$this->add_control(
			'desc_color',
			[
				'label'     => esc_html__( 'Color descripción de aliado', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-allies-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'desc_typography',
				'label'    => esc_html__( 'Tipografía descripción de aliado', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-allies-desc',
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 3: TARJETAS Y FLECHAS
		   ===================================================================== */
		$this->start_controls_section(
			'style_cards_nav_section',
			[
				'label' => esc_html__( 'Tarjetas y flechas', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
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
					'{{WRAPPER}} .zfb-allies-card' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'box_bg',
			[
				'label'     => esc_html__( 'Fondo de la caja blanca del nombre', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-allies-box' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'arrow_size',
			[
				'label'      => esc_html__( 'Tamaño de botones flecha', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'rem' ],
				'range'      => [
					'px'  => [ 'min' => 32, 'max' => 72 ],
					'rem' => [ 'min' => 2, 'max' => 4.5, 'step' => 0.125 ],
				],
				'separator'  => 'before',
				'selectors'  => [
					'{{WRAPPER}} .zfb-allies button.zfb-allies-arrow' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'arrow_color',
			[
				'label'     => esc_html__( 'Color de flechas y borde', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-allies button.zfb-allies-arrow' => 'color: {{VALUE}} !important; border-color: {{VALUE}} !important;',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings    = $this->get_settings_for_display();
		$heading     = trim( (string) ( $settings['heading'] ?? '' ) );
		$heading_tag = in_array( (string) ( $settings['heading_tag'] ?? 'h2' ), [ 'h1', 'h2', 'h3' ], true ) ? (string) $settings['heading_tag'] : 'h2';
		$intro       = trim( (string) ( $settings['intro'] ?? '' ) );

		$query = new \WP_Query(
			[
				'post_type'      => 'aliados',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'orderby'        => [
					'menu_order' => 'ASC',
					'date'       => 'ASC',
				],
			]
		);

		$allies = [];
		if ( $query->have_posts() ) {
			while ( $query->have_posts() ) {
				$query->the_post();
				$pid   = get_the_ID();
				$title = get_the_title();
				$desc  = trim( (string) get_post_meta( $pid, 'aliado_descripcion', true ) );
				$thumb = (string) get_the_post_thumbnail_url( $pid, 'large' );

				$words    = preg_split( '/\s+/', trim( $title ) ) ?: [];
				$initials = '';
				foreach ( array_slice( $words, 0, 2 ) as $w ) {
					$initials .= mb_strtoupper( mb_substr( $w, 0, 1 ) );
				}

				$allies[] = [
					'title'    => $title,
					'desc'     => $desc,
					'thumb'    => $thumb,
					'initials' => $initials,
				];
			}
			wp_reset_postdata();
		}

		$allowed_html = [
			'strong' => [],
			'b'      => [],
			'br'     => [],
			'span'   => [ 'class' => [] ],
		];

		$prev_svg = '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 8H3"/><path d="M7 4L3 8l4 4"/></svg>';
		$next_svg = '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 8h10"/><path d="M9 4l4 4-4 4"/></svg>';
		$total    = count( $allies );
		?>
		<section class="zfb-module zfb-allies">
			<div class="zfb-allies-wrap">
				<header class="zfb-allies-header">
					<div class="zfb-allies-header-text">
						<?php if ( '' !== $heading ) : ?>
							<<?php echo esc_html( $heading_tag ); ?> class="zfb-allies-heading">
								<?php echo wp_kses( nl2br( $heading ), $allowed_html ); ?>
							</<?php echo esc_html( $heading_tag ); ?>>
						<?php endif; ?>

						<?php if ( '' !== $intro ) : ?>
							<p class="zfb-allies-intro"><?php echo wp_kses( nl2br( $intro ), $allowed_html ); ?></p>
						<?php endif; ?>
					</div>

					<?php if ( $total > 1 ) : ?>
						<div class="zfb-allies-nav-desktop">
							<button type="button" class="zfb-allies-arrow" data-allies-prev aria-label="<?php esc_attr_e( 'Anterior', 'zfb-modules' ); ?>"><?php echo $prev_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
							<button type="button" class="zfb-allies-arrow" data-allies-next aria-label="<?php esc_attr_e( 'Siguiente', 'zfb-modules' ); ?>"><?php echo $next_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
						</div>
					<?php endif; ?>
				</header>

				<?php if ( $total > 0 ) : ?>
					<div class="zfb-allies-viewport">
						<div class="zfb-allies-track">
							<?php foreach ( $allies as $ally ) : ?>
								<article class="zfb-allies-card" tabindex="0">
									<?php if ( '' !== $ally['thumb'] ) : ?>
										<img
											class="zfb-allies-img"
											src="<?php echo esc_url( $ally['thumb'] ); ?>"
											alt="<?php echo esc_attr( $ally['title'] ); ?>"
											loading="lazy"
											decoding="async"
										/>
									<?php else : ?>
										<div class="zfb-allies-placeholder" aria-hidden="true"><?php echo esc_html( $ally['initials'] ); ?></div>
									<?php endif; ?>

									<div class="zfb-allies-box">
										<h3 class="zfb-allies-name"><?php echo esc_html( $ally['title'] ); ?></h3>
										<?php if ( '' !== $ally['desc'] ) : ?>
											<div class="zfb-allies-desc-wrap">
												<div class="zfb-allies-desc-inner">
													<p class="zfb-allies-desc"><?php echo wp_kses( nl2br( $ally['desc'] ), $allowed_html ); ?></p>
												</div>
											</div>
										<?php endif; ?>
									</div>
								</article>
							<?php endforeach; ?>
						</div>
					</div>

					<?php if ( $total > 1 ) : ?>
						<div class="zfb-allies-mobile-controls">
							<div class="zfb-allies-segments" role="tablist" aria-label="<?php esc_attr_e( 'Navegación de aliados', 'zfb-modules' ); ?>">
								<?php for ( $i = 0; $i < $total; $i++ ) : ?>
									<span class="zfb-allies-seg<?php echo 0 === $i ? ' is-active' : ''; ?>"></span>
								<?php endfor; ?>
							</div>

							<div class="zfb-allies-mobile-bar">
								<span class="zfb-allies-counter"><?php echo esc_html( sprintf( '01 / %02d', $total ) ); ?></span>
								<div class="zfb-allies-nav-mobile">
									<button type="button" class="zfb-allies-arrow" data-allies-prev aria-label="<?php esc_attr_e( 'Anterior', 'zfb-modules' ); ?>"><?php echo $prev_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
									<button type="button" class="zfb-allies-arrow" data-allies-next aria-label="<?php esc_attr_e( 'Siguiente', 'zfb-modules' ); ?>"><?php echo $next_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
								</div>
							</div>
						</div>
					<?php endif; ?>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
