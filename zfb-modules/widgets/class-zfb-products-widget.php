<?php
/**
 * Widget Elementor: ZFB Productos
 * Tarjeta blanca con fotografía a la izquierda y acordeón interactivo de productos a la derecha (700ms).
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

class ZFB_Products_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_products';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Productos', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-accordion';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'productos', 'destacados', 'easy office', 'contingencia', 'aeroespacial', 'zona franca' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-products' ];
	}

	public function get_script_depends(): array {
		return [ 'zfb-products' ];
	}

	protected function register_controls(): void {
		/* =====================================================================
		   CONTENIDO: ENCABEZADO Y PRODUCTOS
		   ===================================================================== */
		$this->start_controls_section(
			'section_content',
			[
				'label' => esc_html__( 'Contenido y productos', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'heading',
			[
				'label'       => esc_html__( 'Título (soporta <strong>)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Productos destacados',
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

		$repeater = new Repeater();

		$repeater->add_control(
			'image',
			[
				'label'   => esc_html__( 'Fotografía del producto', 'zfb-modules' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'default' => Plugin::get_default_media( 'productos-easy-office.webp' ),
			]
		);

		$repeater->add_control(
			'badge',
			[
				'label'   => esc_html__( 'Etiqueta / Categoría (píldora y subtítulo)', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic' => [ 'active' => true ],
				'default' => 'Easy Office',
			]
		);

		$repeater->add_control(
			'short_title',
			[
				'label'       => esc_html__( 'Título corto (cuando está colapsado)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Oficinas plug & play',
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'full_title',
			[
				'label'       => esc_html__( 'Título completo (cuando está expandido)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => 'Oficinas plug & play para empezar a operar',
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
				'default'     => 'Espacios de trabajo equipados y flexibles, con opciones desde un puesto, sin asumir CAPEX y listos para operar.',
				'label_block' => true,
			]
		);

		$default_img = Plugin::get_default_media( 'productos-easy-office.webp' );

		$this->add_control(
			'items',
			[
				'label'       => esc_html__( 'Productos', 'zfb-modules' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ short_title }}} — {{{ badge }}}',
				'default'     => [
					[
						'image'       => $default_img,
						'badge'       => 'Easy Office',
						'short_title' => 'Oficinas plug & play',
						'full_title'  => 'Oficinas plug & play para empezar a operar',
						'description' => 'Espacios de trabajo equipados y flexibles, con opciones desde un puesto, sin asumir CAPEX y listos para operar.',
					],
					[
						'image'       => $default_img,
						'badge'       => 'Contingencia',
						'short_title' => 'Continuidad operativa',
						'full_title'  => 'Espacios que garantizan continuidad operativa',
						'description' => 'Oficinas equipadas y listas para operar, diseñadas para responder ante imprevistos y minimizar interrupciones.',
					],
					[
						'image'       => $default_img,
						'badge'       => 'Sector Aeroespacial',
						'short_title' => 'Infraestructura estratégica',
						'full_title'  => 'Infraestructura estratégica para impulsar la industria aeroespacial',
						'description' => 'Espacios para operaciones logísticas, mantenimiento, reparación, almacenamiento y distribución, potenciando competitividad y conectividad internacional.',
					],
				],
			]
		);

		$this->add_control(
			'autoplay',
			[
				'label'        => esc_html__( 'Cambio automático', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Sí', 'zfb-modules' ),
				'label_off'    => esc_html__( 'No', 'zfb-modules' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'autoplay_delay',
			[
				'label'     => esc_html__( 'Tiempo por diapositiva (segundos)', 'zfb-modules' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 2,
				'max'       => 30,
				'step'      => 1,
				'default'   => 6,
				'condition' => [
					'autoplay' => 'yes',
				],
			]
		);

		$this->add_control(
			'anim_duration',
			[
				'label'      => esc_html__( 'Velocidad de transición (ms)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [ 'ms' => [ 'min' => 200, 'max' => 1400, 'step' => 50 ] ],
				'default'    => [ 'unit' => 'ms', 'size' => 700 ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-prod' => '--zfb-prod-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO: LAYOUT, COLORES Y TIPOGRAFÍA
		   ===================================================================== */
		$this->start_controls_section(
			'style_section',
			[
				'label' => esc_html__( 'Estilos, colores y medidas', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'zfb_res_reference',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Título:</b> Móvil <code>1.75rem</code> · Desktop <code>2.5rem</code> · ≥1920px <code>2.625–4rem</code><br>• <b>Título producto:</b> Móvil <code>1.5rem</code> · Desktop <code>1.75rem</code> · ≥1920px <code>1.875–2.75rem</code><br>• <b>Foto PC:</b> Altura mín. <code>28rem</code> · ≥1920px <code>32–46rem</code> · Animación <code>700ms</code></div>',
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
					'{{WRAPPER}} .zfb-prod-wrap' => 'padding-inline: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-prod' => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'section_bg',
			[
				'label'     => esc_html__( 'Fondo de la sección', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-prod' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'accent_color',
			[
				'label'     => esc_html__( 'Color principal (Títulos, flechas y barra)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-prod' => '--zfb-prod-accent: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'heading_typography',
				'label'     => esc_html__( 'Tipografía del título', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-prod-heading',
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'item_title_typography',
				'label'    => esc_html__( 'Tipografía título de producto', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-prod-title',
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings    = $this->get_settings_for_display();
		$heading     = trim( (string) ( $settings['heading'] ?? '' ) );
		$heading_tag = in_array( (string) ( $settings['heading_tag'] ?? 'h2' ), [ 'h1', 'h2', 'h3' ], true ) ? (string) $settings['heading_tag'] : 'h2';
		$items       = is_array( $settings['items'] ?? null ) ? $settings['items'] : [];
		$total       = count( $items );

		if ( 0 === $total ) {
			return;
		}

		$allowed_html = [
			'strong' => [],
			'b'      => [],
			'br'     => [],
			'span'   => [ 'class' => [] ],
		];

		$prev_svg = '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 8H3"/><path d="M7 4L3 8l4 4"/></svg>';
		$next_svg = '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 8h10"/><path d="M9 4l4 4-4 4"/></svg>';
		$diag_svg = '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 11.5L11.5 4.5"/><path d="M6 4.5h5.5V10"/></svg>';
		$autoplay       = ( 'yes' === ( $settings['autoplay'] ?? 'yes' ) ) && $total > 1;
		$autoplay_sec   = max( 2, min( 30, (int) ( $settings['autoplay_delay'] ?? 6 ) ) );
		$autoplay_ms    = $autoplay_sec * 1000;
		$section_class  = 'zfb-module zfb-prod' . ( $autoplay ? ' has-autoplay' : '' );
		?>
		<section
			class="<?php echo esc_attr( $section_class ); ?>"
			data-autoplay="<?php echo $autoplay ? '1' : '0'; ?>"
			data-autoplay-delay="<?php echo esc_attr( (string) $autoplay_ms ); ?>"
			style="--zfb-prod-autoplay: <?php echo esc_attr( (string) $autoplay_ms ); ?>ms;"
		>
			<div class="zfb-prod-wrap">
				<header class="zfb-prod-header">
					<?php if ( '' !== $heading ) : ?>
						<<?php echo esc_html( $heading_tag ); ?> class="zfb-prod-heading">
							<?php echo wp_kses( $heading, $allowed_html ); ?>
						</<?php echo esc_html( $heading_tag ); ?>>
					<?php endif; ?>

					<?php if ( $total > 1 ) : ?>
						<div class="zfb-prod-nav-desktop">
							<button type="button" class="zfb-prod-arrow" data-prod-prev aria-label="<?php esc_attr_e( 'Anterior', 'zfb-modules' ); ?>"><?php echo $prev_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
							<button type="button" class="zfb-prod-arrow" data-prod-next aria-label="<?php esc_attr_e( 'Siguiente', 'zfb-modules' ); ?>"><?php echo $next_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
						</div>
					<?php endif; ?>
				</header>

				<div class="zfb-prod-card">
					<div class="zfb-prod-media">
						<?php foreach ( $items as $idx => $item ) : ?>
							<?php
							$img_url = ! empty( $item['image']['url'] ) ? (string) $item['image']['url'] : '';
							$alt     = trim( (string) ( $item['full_title'] ?? $item['short_title'] ?? 'Producto ZFB' ) );
							?>
							<?php if ( '' !== $img_url ) : ?>
								<img
									class="zfb-prod-img<?php echo 0 === $idx ? ' is-active' : ''; ?>"
									src="<?php echo esc_url( $img_url ); ?>"
									alt="<?php echo esc_attr( wp_strip_all_tags( $alt ) ); ?>"
									loading="lazy"
									decoding="async"
								/>
							<?php endif; ?>
						<?php endforeach; ?>
					</div>

					<div class="zfb-prod-list">
						<?php foreach ( $items as $idx => $item ) : ?>
							<?php
							$badge       = trim( (string) ( $item['badge'] ?? '' ) );
							$short_title = trim( (string) ( $item['short_title'] ?? '' ) );
							$full_title  = trim( (string) ( $item['full_title'] ?? '' ) );
							$desc        = trim( (string) ( $item['description'] ?? '' ) );
							$is_first    = 0 === $idx;
							?>
							<div class="zfb-prod-item<?php echo $is_first ? ' is-active' : ''; ?>">
								<button type="button" class="zfb-prod-row" aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>">
									<span class="zfb-prod-row-text">
										<span class="zfb-prod-row-title"><?php echo esc_html( '' !== $short_title ? $short_title : $full_title ); ?></span>
										<?php if ( '' !== $badge ) : ?>
											<span class="zfb-prod-row-sub"><?php echo esc_html( $badge ); ?></span>
										<?php endif; ?>
									</span>
									<span class="zfb-prod-row-icon" aria-hidden="true"><?php echo $diag_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								</button>

								<div class="zfb-prod-expanded-wrap">
									<div class="zfb-prod-expanded-inner">
										<div class="zfb-prod-expanded">
											<?php if ( '' !== $badge ) : ?>
												<span class="zfb-prod-pill">
													<span class="zfb-prod-pill-dot" aria-hidden="true"></span>
													<span><?php echo esc_html( $badge ); ?></span>
												</span>
											<?php endif; ?>

											<?php if ( '' !== $full_title ) : ?>
												<h3 class="zfb-prod-title"><?php echo wp_kses( nl2br( $full_title ), $allowed_html ); ?></h3>
											<?php endif; ?>

											<?php if ( '' !== $desc ) : ?>
												<p class="zfb-prod-desc"><?php echo wp_kses( nl2br( $desc ), $allowed_html ); ?></p>
											<?php endif; ?>
										</div>
									</div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>

				<?php if ( $total > 1 ) : ?>
					<div class="zfb-prod-footer">
						<div class="zfb-prod-segs" role="tablist" aria-label="<?php esc_attr_e( 'Navegación de productos', 'zfb-modules' ); ?>">
							<?php for ( $i = 0; $i < $total; $i++ ) : ?>
								<span class="zfb-prod-seg<?php echo 0 === $i ? ' is-active' : ''; ?>"></span>
							<?php endfor; ?>
						</div>

						<div class="zfb-prod-mobile-bar">
							<span class="zfb-prod-counter"><?php echo esc_html( sprintf( '01 / %02d', $total ) ); ?></span>
							<div class="zfb-prod-nav-mobile">
								<button type="button" class="zfb-prod-arrow" data-prod-prev aria-label="<?php esc_attr_e( 'Anterior', 'zfb-modules' ); ?>"><?php echo $prev_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
								<button type="button" class="zfb-prod-arrow" data-prod-next aria-label="<?php esc_attr_e( 'Siguiente', 'zfb-modules' ); ?>"><?php echo $next_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
							</div>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
