<?php
/**
 * Widget Elementor: ZFB Pasos.
 *
 * Sección interactiva de 5 pasos con scroll sticky en escritorio + clic (PC y móvil),
 * línea de progreso animada y transición slide-up vertical de fotografías (700ms).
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

final class ZFB_Steps_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_steps';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Pasos', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-number-field';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'pasos', 'proceso', 'scroll', 'etapas', 'acompanamiento', 'stepper' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-steps' ];
	}

	public function get_script_depends(): array {
		return [ 'zfb-steps' ];
	}

	protected function register_controls(): void {
		/* =====================================================================
		   CONTENIDO 1: ENCABEZADO
		   ===================================================================== */
		$this->start_controls_section(
			'header_section',
			[
				'label' => esc_html__( 'Encabezado y comportamiento', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'steps_style',
			[
				'label'   => esc_html__( 'Estilo del módulo', 'zfb-modules' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'style-1',
				'options' => [
					'style-1' => esc_html__( 'Estilo 1 (2 columnas / Consultoría)', 'zfb-modules' ),
					'style-2' => esc_html__( 'Estilo 2 (Centrado / Gerencia de Proyectos)', 'zfb-modules' ),
				],
			]
		);

		$this->add_control(
			'heading',
			[
				'label'       => esc_html__( 'Título (soporta <strong>)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => 'Acompañamiento de principio a fin',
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
				'default' => 'Equipo especializado que orienta cada etapa para facilitar la instalación y ejecución operativa.',
			]
		);

		$this->add_control(
			'enable_scroll_pin',
			[
				'label'        => esc_html__( 'Activar cambio automático con scroll (PC)', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => esc_html__( 'Fija la sección mientras haces scroll en escritorio para ir cambiando de paso y subiendo cada foto. También siempre funciona con clic.', 'zfb-modules' ),
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 2: LISTA DE PASOS (REPEATER)
		   ===================================================================== */
		$this->start_controls_section(
			'steps_section',
			[
				'label' => esc_html__( 'Pasos y fotografías', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'title',
			[
				'label'       => esc_html__( 'Título del paso', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Conocimiento de la necesidad',
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'description',
			[
				'label'   => esc_html__( 'Descripción del paso', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXTAREA,
				'dynamic' => [ 'active' => true ],
				'rows'    => 3,
				'default' => '',
			]
		);

		$repeater->add_control(
			'image',
			[
				'label'   => esc_html__( 'Fotografía del paso', 'zfb-modules' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'default' => Plugin::get_default_media( 'pasos-01-conocimiento.webp' ),
			]
		);

		$this->add_control(
			'steps',
			[
				'label'       => esc_html__( 'Pasos', 'zfb-modules' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => [
					[
						'title'       => 'Conocimiento de la necesidad',
						'description' => 'Se identifican la actividad, las prioridades y los objetivos de la empresa.',
						'image'       => Plugin::get_default_media( 'pasos-01-conocimiento.webp' ),
					],
					[
						'title'       => 'Evaluación especializada',
						'description' => 'Se revisan las condiciones operativas y los requisitos del régimen franco aplicables al proyecto.',
						'image'       => Plugin::get_default_media( 'pasos-02-evaluacion.webp' ),
					],
					[
						'title'       => 'Definición del alcance',
						'description' => 'Se establecen los servicios y requerimientos para la operación propuesta.',
						'image'       => Plugin::get_default_media( 'pasos-03-alcance.webp' ),
					],
					[
						'title'       => 'Propuesta de acompañamiento',
						'description' => 'Se presenta una solución ajustada al alcance y las necesidades identificadas.',
						'image'       => Plugin::get_default_media( 'pasos-04-propuesta.webp' ),
					],
					[
						'title'       => 'Puesta en marcha',
						'description' => 'El equipo acompaña la operación con soporte especializado, herramientas de control y seguimiento.',
						'image'       => Plugin::get_default_media( 'pasos-05-puesta-marcha.webp' ),
					],
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 1: SECCIÓN, COLORES Y ANIMACIÓN
		   ===================================================================== */
		$this->start_controls_section(
			'style_section',
			[
				'label' => esc_html__( 'Sección, márgenes y animación', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'zfb_res_reference',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Título:</b> Móvil <code>1.75rem</code> (28px) · Tablet <code>2.125rem</code> (34px) · Desktop <code>2.5rem</code> (40px) · ≥1920px <code>2.625–4rem</code><br>• <b>Título paso:</b> Desktop <code>1.25rem</code> (20px) · ≥1920px <code>1.375–2rem</code><br>• <b>Círculo paso:</b> Desktop <code>2.75rem</code> · ≥1920px <code>3.125–4.5rem</code> · <b>Animación:</b> <code>700ms</code></div>',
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
					'{{WRAPPER}} .zfb-steps-wrap' => 'padding-inline: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'section_bg',
			[
				'label'     => esc_html__( 'Color de fondo de la sección', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-steps' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'transition_duration',
			[
				'label'      => esc_html__( 'Velocidad de transición (ms)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [ 'ms' => [ 'min' => 200, 'max' => 1400, 'step' => 50 ] ],
				'default'    => [ 'unit' => 'ms', 'size' => 700 ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-steps' => '--zfb-steps-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->add_control(
			'accent_color',
			[
				'label'     => esc_html__( 'Color activo del stepper (PC)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-steps' => '--zfb-steps-accent: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'mobile_accent_color',
			[
				'label'     => esc_html__( 'Color activo del stepper (Móvil)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-steps' => '--zfb-steps-mobile-accent: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'image_radius',
			[
				'label'      => esc_html__( 'Radio de esquinas de la foto', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0, 'max' => 4, 'step' => 0.125 ],
					'px'  => [ 'min' => 0, 'max' => 64 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-steps-media' => 'border-radius: {{SIZE}}{{UNIT}};',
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
				'selector' => '{{WRAPPER}} .zfb-steps-heading',
			]
		);

		$this->add_responsive_control(
			'heading_color',
			[
				'label'     => esc_html__( 'Color del título principal', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-steps-heading' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'intro_typography',
				'label'     => esc_html__( 'Tipografía de descripción derecha', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-steps-intro',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'intro_color',
			[
				'label'     => esc_html__( 'Color de descripción derecha', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-steps-intro' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'step_title_typography',
				'label'     => esc_html__( 'Tipografía título de cada paso', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-steps-item-title, {{WRAPPER}} .zfb-steps-mobile-title',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'step_title_color',
			[
				'label'     => esc_html__( 'Color título de cada paso', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-steps-item-title, {{WRAPPER}} .zfb-steps-mobile-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'step_desc_typography',
				'label'     => esc_html__( 'Tipografía descripción de cada paso', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-steps-item-desc, {{WRAPPER}} .zfb-steps-mobile-desc',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'step_desc_color',
			[
				'label'     => esc_html__( 'Color descripción de cada paso', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-steps-item-desc, {{WRAPPER}} .zfb-steps-mobile-desc' => 'color: {{VALUE}};',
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
		$steps       = is_array( $settings['steps'] ?? null ) ? $settings['steps'] : [];
		if ( empty( $steps ) ) {
			return;
		}

		$is_editor  = \Elementor\Plugin::$instance->editor->is_edit_mode();
		$scroll_pin = 'yes' === ( $settings['enable_scroll_pin'] ?? 'yes' ) && ! $is_editor;
		$count      = count( $steps );

		$allowed_html = [
			'strong' => [],
			'b'      => [],
			'br'     => [],
			'span'   => [ 'class' => [] ],
		];

		$steps_style  = 'style-2' === (string) ( $settings['steps_style'] ?? 'style-1' ) ? 'style-2' : 'style-1';
		$root_classes = 'zfb-module zfb-steps zfb-steps--' . $steps_style;
		if ( $scroll_pin ) {
			$root_classes .= ' has-scroll-pin';
		}
		?>
		<section class="<?php echo esc_attr( $root_classes ); ?>" style="--zfb-steps-count: <?php echo esc_attr( (string) $count ); ?>;">
			<?php if ( 'style-2' === $steps_style && ( '' !== trim( $heading ) || '' !== trim( $intro ) ) ) : ?>
				<div class="zfb-steps-wrap">
					<div class="zfb-steps-header">
						<?php if ( '' !== trim( $heading ) ) : ?>
							<<?php echo esc_html( $heading_tag ); ?> class="zfb-steps-heading"><?php echo wp_kses( nl2br( $heading ), $allowed_html ); ?></<?php echo esc_html( $heading_tag ); ?>>
						<?php endif; ?>

						<?php if ( '' !== trim( $intro ) ) : ?>
							<p class="zfb-steps-intro"><?php echo nl2br( esc_html( $intro ) ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>

			<div class="zfb-steps-sticky">
				<div class="zfb-steps-wrap">
					<?php if ( 'style-2' !== $steps_style ) : ?>
						<div class="zfb-steps-header">
							<?php if ( '' !== trim( $heading ) ) : ?>
								<<?php echo esc_html( $heading_tag ); ?> class="zfb-steps-heading"><?php echo wp_kses( nl2br( $heading ), $allowed_html ); ?></<?php echo esc_html( $heading_tag ); ?>>
							<?php endif; ?>

							<?php if ( '' !== trim( $intro ) ) : ?>
								<p class="zfb-steps-intro"><?php echo nl2br( esc_html( $intro ) ); ?></p>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<div class="zfb-steps-body">
						<!-- Bloque de texto activo para Móvil / Tablet -->
						<div class="zfb-steps-mobile-copy">
							<?php foreach ( $steps as $idx => $step ) : ?>
								<div class="zfb-steps-mobile-item<?php echo 0 === $idx ? ' is-active' : ''; ?>">
									<h3 class="zfb-steps-mobile-title"><?php echo esc_html( (string) ( $step['title'] ?? '' ) ); ?></h3>
									<p class="zfb-steps-mobile-desc"><?php echo nl2br( esc_html( (string) ( $step['description'] ?? '' ) ) ); ?></p>
								</div>
							<?php endforeach; ?>
						</div>

						<!-- Lista vertical con stepper progresivo para Desktop -->
						<div class="zfb-steps-list-wrap">
							<div class="zfb-steps-track" aria-hidden="true">
								<div class="zfb-steps-track-fill"></div>
							</div>
							<ol class="zfb-steps-list">
								<?php foreach ( $steps as $idx => $step ) : ?>
									<li class="zfb-steps-row<?php echo 0 === $idx ? ' is-active' : ''; ?>">
										<button type="button" class="zfb-steps-item" aria-current="<?php echo 0 === $idx ? 'step' : 'false'; ?>">
											<span class="zfb-steps-num" aria-hidden="true"><?php echo esc_html( (string) ( $idx + 1 ) ); ?></span>
											<span class="zfb-steps-item-copy">
												<span class="zfb-steps-item-title"><?php echo esc_html( (string) ( $step['title'] ?? '' ) ); ?></span>
												<span class="zfb-steps-item-desc"><?php echo nl2br( esc_html( (string) ( $step['description'] ?? '' ) ) ); ?></span>
											</span>
										</button>
									</li>
								<?php endforeach; ?>
							</ol>
						</div>

						<!-- Visor fotográfico con animación slide-up -->
						<div class="zfb-steps-media">
							<?php foreach ( $steps as $idx => $step ) : ?>
								<?php $img_url = is_array( $step['image'] ?? null ) ? (string) ( $step['image']['url'] ?? '' ) : ''; ?>
								<div class="zfb-steps-slide<?php echo 0 === $idx ? ' is-active' : ' is-future'; ?>">
									<?php if ( '' !== trim( $img_url ) ) : ?>
										<img
											class="zfb-steps-img"
											src="<?php echo esc_url( $img_url ); ?>"
											alt="<?php echo esc_attr( (string) ( $step['title'] ?? '' ) ); ?>"
											loading="<?php echo 0 === $idx ? 'eager' : 'lazy'; ?>"
											decoding="async"
										/>
									<?php endif; ?>
								</div>
							<?php endforeach; ?>
						</div>

						<!-- Stepper horizontal numerado para Móvil / Tablet -->
						<nav class="zfb-steps-mobile-nav" aria-label="<?php esc_attr_e( 'Pasos del proceso', 'zfb-modules' ); ?>">
							<div class="zfb-steps-mobile-track" aria-hidden="true">
								<div class="zfb-steps-mobile-fill"></div>
							</div>
							<?php foreach ( $steps as $idx => $step ) : ?>
								<button
									type="button"
									class="zfb-steps-mobile-dot<?php echo 0 === $idx ? ' is-active' : ''; ?>"
									aria-label="<?php echo esc_attr( sprintf( '%d. %s', $idx + 1, (string) ( $step['title'] ?? '' ) ) ); ?>"
									aria-current="<?php echo 0 === $idx ? 'step' : 'false'; ?>"
								><?php echo esc_html( (string) ( $idx + 1 ) ); ?></button>
							<?php endforeach; ?>
						</nav>
					</div>
				</div>
			</div>
		</section>
		<?php
	}
}
