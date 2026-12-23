<?php
/**
 * Widget Elementor: ZFB Timeline (Línea de tiempo histórica con stepper progresivo).
 *
 * @package ZFB_Modules
 */

declare(strict_types=1);

namespace ZFB_Modules\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ZFB_Timeline_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_timeline';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Timeline', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-time-line';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'timeline', 'historia', 'linea de tiempo', 'hitos', 'zona franca' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-timeline' ];
	}

	public function get_script_depends(): array {
		return [ 'zfb-timeline' ];
	}

	protected function register_controls(): void {
		/* =====================================================================
		   CONTENIDO 1: ENCABEZADO
		   ===================================================================== */
		$this->start_controls_section(
			'section_header',
			[
				'label' => esc_html__( 'Encabezado', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'heading',
			[
				'label'       => esc_html__( 'Título (soporta <strong> para negrita)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => 'Más de tres décadas <strong>impulsando</strong> el desarrollo',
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
				'rows'        => 4,
				'default'     => 'Una historia que comenzó hace más de 30 años con el propósito de contribuir al desarrollo económico y social del país. Hoy, Grupo ZFB continúa consolidándose como un habilitador de empleo, inversión y crecimiento empresarial, transformando el futuro.',
				'label_block' => true,
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 2: ETAPAS (REPEATER)
		   ===================================================================== */
		$this->start_controls_section(
			'section_eras',
			[
				'label' => esc_html__( 'Etapas de la línea de tiempo', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'era_range',
			[
				'label'   => esc_html__( 'Rango de años', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default' => '1993-2000',
			]
		);

		$repeater->add_control(
			'era_title',
			[
				'label'       => esc_html__( 'Título de la etapa', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Nuestros orígenes',
				'label_block' => true,
			]
		);

		for ( $n = 1; $n <= 3; $n++ ) {
			$repeater->add_control(
				'm' . $n . '_heading',
				[
					/* translators: %d: milestone number */
					'label'     => sprintf( esc_html__( 'Hito %d', 'zfb-modules' ), $n ),
					'type'      => Controls_Manager::HEADING,
					'separator' => 'before',
				]
			);

			$repeater->add_control(
				'm' . $n . '_year',
				[
					'label' => esc_html__( 'Año', 'zfb-modules' ),
					'type'  => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				]
			);

			$repeater->add_control(
				'm' . $n . '_title',
				[
					'label'       => esc_html__( 'Título del hito', 'zfb-modules' ),
					'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
					'label_block' => true,
				]
			);

			$repeater->add_control(
				'm' . $n . '_desc',
				[
					'label'       => esc_html__( 'Descripción', 'zfb-modules' ),
					'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
					'rows'        => 3,
					'label_block' => true,
				]
			);

			$repeater->add_control(
				'm' . $n . '_image',
				[
					'label'   => esc_html__( 'Imagen (opcional)', 'zfb-modules' ),
					'type'    => Controls_Manager::MEDIA,
				'dynamic'     => [ 'active' => true ],
					'default' => [ 'url' => '' ],
				]
			);
		}

		$this->add_control(
			'eras',
			[
				'label'       => esc_html__( 'Etapas', 'zfb-modules' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ era_range }}} — {{{ era_title }}}',
				'default'     => [
					[
						'era_range' => '1993-2000',
						'era_title' => 'Nuestros orígenes',
						'm1_year'   => '1993',
						'm1_image'  => \ZFB_Modules\Plugin::get_default_media( 'timeline-1993.webp' ),
						'm1_title'  => 'Nacimiento de Zona Franca de Bogotá',
						'm1_desc'   => 'Constitución de Zona Franca de Bogotá S.A. como Usuario Operador y adquisición y adecuación de 100 hectáreas.',
						'm2_year'   => '1994',
						'm2_image'  => \ZFB_Modules\Plugin::get_default_media( 'timeline-1994.webp' ),
						'm2_title'  => 'Primera piedra',
						'm2_desc'   => 'Inicio de preventas en enero, equilibrio económico en marzo y colocación de la primera piedra en agosto.',
						'm3_year'   => '1997',
						'm3_image'  => \ZFB_Modules\Plugin::get_default_media( 'timeline-1997.webp' ),
						'm3_title'  => 'Inauguración del parque empresarial',
						'm3_desc'   => 'FEPCO y COMTEC inician operaciones. Finalización del edificio administrativo e inauguración del puente grúa, primer puerto seco de contenedores de Bogotá.',
					],
					[
						'era_range' => '2001-2010',
						'era_title' => 'Diversificación empresarial',
						'm1_year'   => '2001',
						'm1_title'  => 'Desarrollo PICIZ',
						'm1_desc'   => 'Desarrollo de software propio PICIZ. Inicio de la automatización tecnológica en Zona Franca Bogotá.',
						'm2_year'   => '2006',
						'm2_title'  => 'Nacimiento de Desarrolladora de Zonas Francas',
						'm2_desc'   => 'Constitución en mayo. Primer proyecto: planta de Fogel Andina en la Zona Franca del Pacífico, Palmira.',
						'm3_year'   => '2010',
						'm3_title'  => 'Nacimiento de Construcciones en Zonas Francas',
						'm3_desc'   => 'Constitución en julio de la empresa especializada en construcción de infraestructura.',
					],
					[
						'era_range' => '2011-2016',
						'era_title' => 'Expansión e innovación',
						'm1_year'   => '2012',
						'm1_title'  => 'Fundación Zona Franca de Bogotá',
						'm1_desc'   => 'Creación en diciembre, orientada a sostenibilidad comunitaria y empresarial.',
						'm2_year'   => '2013',
						'm2_title'  => 'Alianza UNIFRANCA',
						'm2_desc'   => 'Alianza con universidades y centros formativos para trabajadores y empresas usuarias.',
						'm3_year'   => '2016',
						'm3_title'  => 'Certificación LEED Gold',
						'm3_desc'   => 'ZF Towers 135A recibe la certificación ambiental del US Green Building Council en marzo.',
					],
					[
						'era_range' => '2017-2023',
						'era_title' => 'Consolidación del Grupo',
						'm1_year'   => '2022',
						'm1_title'  => 'Certificación internacional de Data Center',
						'm1_desc'   => 'Reconocimiento Management & Operations del Uptime Institute para DCL 36.',
						'm2_year'   => '2022',
						'm2_title'  => '25 años de operación',
						'm2_desc'   => 'Conmemoración de la trayectoria del parque empresarial desde su inauguración en 1997.',
					],
					[
						'era_range' => '2024-2026',
						'era_title' => 'Transformación y futuro',
						'm1_year'   => '2024',
						'm1_title'  => 'Nacimiento de ZFB Consulting',
						'm1_desc'   => 'En noviembre, incorporación de la unidad especializada en consultoría empresarial.',
						'm2_year'   => '2025',
						'm2_title'  => 'Primera piedra de ECOFLEX Cartagena',
						'm2_desc'   => 'El 13 de marzo, inicio del proyecto de infraestructura industrial y logística de 12.000 m².',
						'm3_year'   => '2026',
						'm3_title'  => 'Hyperscale Hub ZF Bogotá',
						'm3_desc'   => 'Desarrollo del proyecto de zona franca especializada en centros de datos Hiperescala.',
					],
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 3: TEMPORIZADOR AUTOMÁTICO
		   ===================================================================== */
		$this->start_controls_section(
			'section_timer',
			[
				'label' => esc_html__( 'Temporizador automático', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'autoplay',
			[
				'label'        => esc_html__( 'Cambio automático (Escritorio)', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'autoplay_mobile',
			[
				'label'        => esc_html__( 'Cambio automático en móvil', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => [ 'autoplay' => 'yes' ],
			]
		);

		$this->add_control(
			'autoplay_duration',
			[
				'label'      => esc_html__( 'Duración del temporizador (segundos)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 's' ],
				'range'      => [
					's' => [ 'min' => 2, 'max' => 20, 'step' => 0.5 ],
				],
				'default'    => [ 'unit' => 's', 'size' => 6 ],
				'condition'  => [ 'autoplay' => 'yes' ],
			]
		);

		$this->add_control(
			'pause_on_hover',
			[
				'label'        => esc_html__( 'Pausar al pasar el mouse', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [ 'autoplay' => 'yes' ],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 1: CONTENEDOR Y TRANSICIÓN
		   ===================================================================== */
		$this->start_controls_section(
			'style_container',
			[
				'label' => esc_html__( 'Contenedor y animación', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'zfb_res_reference',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Título:</b> Móvil <code>1.75rem</code> (28px) · Tablet <code>2.125rem</code> · Desktop <code>2.5rem</code> · ≥1920px <code>2.625–4rem</code><br>• <b>Etapa:</b> Móvil <code>1.625rem</code> (26px) · Desktop <code>2rem</code> (32px) · ≥1920px <code>2.25–3.25rem</code><br>• <b>Hito título:</b> <code>1.125rem</code> (18px) · ≥1920px <code>1.25–1.85rem</code></div>',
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
					'{{WRAPPER}} .zfb-tl-wrap' => 'padding-inline: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-tl-wrap' => 'padding-inline: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .zfb-tl' => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'transition_duration',
			[
				'label'      => esc_html__( 'Velocidad de transición (ms)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [
					'ms' => [ 'min' => 250, 'max' => 1500, 'step' => 50 ],
				],
				'default'    => [ 'unit' => 'ms', 'size' => 700 ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-tl' => '--zfb-tl-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->add_control(
			'accent_color',
			[
				'label'     => esc_html__( 'Color principal (Stepper y títulos)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-tl' => '--zfb-tl-accent: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 2: TIPOGRAFÍAS
		   ===================================================================== */
		$this->start_controls_section(
			'style_typography',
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
				'selector' => '{{WRAPPER}} .zfb-tl-heading',
			]
		);
		$this->add_control(
			'section_bg',
			[
				'label'     => esc_html__( 'Color de fondo de la sección', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-tl' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'heading_color',
			[
				'label'     => esc_html__( 'Color del título principal', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-tl-heading' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'desc_typography',
				'label'    => esc_html__( 'Tipografía de la descripción', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-tl-desc',
			]
		);

		$this->add_responsive_control(
			'desc_color',
			[
				'label'     => esc_html__( 'Color de la descripción', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-tl-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'era_title_color',
			[
				'label'     => esc_html__( 'Color título de etapa', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-tl-era-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'step_range_typography',
				'label'    => esc_html__( 'Tipografía años del stepper', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-tl-step-range',
			]
		);

		$this->add_control(
			'milestone_year_color',
			[
				'label'     => esc_html__( 'Color del año del hito', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-tl-item-year' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'milestone_title_color',
			[
				'label'     => esc_html__( 'Color del título del hito', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-tl-item-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'milestone_desc_color',
			[
				'label'     => esc_html__( 'Color de descripción del hito', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-tl-item-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'era_title_typography',
				'label'    => esc_html__( 'Tipografía título de etapa', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-tl-era-title',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'milestone_title_typography',
				'label'    => esc_html__( 'Tipografía título de hito', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-tl-item-title',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'milestone_desc_typography',
				'label'    => esc_html__( 'Tipografía descripción de hito', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-tl-item-desc',
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();
		$eras     = is_array( $settings['eras'] ?? null ) ? $settings['eras'] : [];
		if ( empty( $eras ) ) {
			return;
		}

		$heading       = (string) ( $settings['heading'] ?? '' );
		$heading_tag   = in_array( (string) ( $settings['heading_tag'] ?? 'h2' ), [ 'h1', 'h2', 'h3' ], true ) ? (string) $settings['heading_tag'] : 'h2';
		$description   = (string) ( $settings['description'] ?? '' );
		$autoplay      = 'yes' === ( $settings['autoplay'] ?? 'yes' );
		$autoplay_mob  = 'yes' === ( $settings['autoplay_mobile'] ?? '' );
		$duration_sec  = isset( $settings['autoplay_duration']['size'] ) ? max( 2, (float) $settings['autoplay_duration']['size'] ) : 6;
		$duration_ms   = (int) round( $duration_sec * 1000 );
		$pause_hover   = 'yes' === ( $settings['pause_on_hover'] ?? 'yes' );

		$default_era1_imgs = [
			1 => ZFB_MODULES_URL . 'assets/img/timeline-1993.webp',
			2 => ZFB_MODULES_URL . 'assets/img/timeline-1994.webp',
			3 => ZFB_MODULES_URL . 'assets/img/timeline-1997.webp',
		];

		$allowed_html = [
			'strong' => [],
			'b'      => [],
			'br'     => [],
			'span'   => [ 'class' => [] ],
		];
		?>
		<section
			class="zfb-module zfb-tl"
			data-zfb-timeline
			data-autoplay="<?php echo $autoplay ? '1' : '0'; ?>"
			data-autoplay-mobile="<?php echo $autoplay_mob ? '1' : '0'; ?>"
			data-duration="<?php echo esc_attr( (string) $duration_ms ); ?>"
			data-pause-hover="<?php echo $pause_hover ? '1' : '0'; ?>"
		>
			<div class="zfb-tl-wrap">
				<header class="zfb-tl-header">
					<div class="zfb-tl-header-text">
						<?php if ( '' !== $heading ) : ?>
							<<?php echo esc_html( $heading_tag ); ?> class="zfb-tl-heading">
								<?php echo wp_kses( $heading, $allowed_html ); ?>
							</<?php echo esc_html( $heading_tag ); ?>>
						<?php endif; ?>
						<?php if ( '' !== $description ) : ?>
							<p class="zfb-tl-desc"><?php echo esc_html( $description ); ?></p>
						<?php endif; ?>
					</div>

					<div class="zfb-tl-arrows zfb-tl-arrows--desktop" aria-label="<?php esc_attr_e( 'Navegar etapas', 'zfb-modules' ); ?>">
						<button type="button" class="zfb-tl-arrow" data-tl-prev aria-label="<?php esc_attr_e( 'Etapa anterior', 'zfb-modules' ); ?>">
							<svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true">
								<path d="M14.25 9H3.75M3.75 9L8.25 4.5M3.75 9L8.25 13.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
						</button>
						<button type="button" class="zfb-tl-arrow" data-tl-next aria-label="<?php esc_attr_e( 'Siguiente etapa', 'zfb-modules' ); ?>">
							<svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true">
								<path d="M3.75 9H14.25M14.25 9L9.75 4.5M14.25 9L9.75 13.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
						</button>
					</div>
				</header>

				<div class="zfb-tl-body">
					<!-- Stepper lateral (Desktop) / inferior (Móvil) -->
					<aside class="zfb-tl-stepper" aria-label="<?php esc_attr_e( 'Etapas históricas', 'zfb-modules' ); ?>">
						<div class="zfb-tl-track" aria-hidden="true">
							<span class="zfb-tl-track-fill" data-tl-fill style="--zfb-tl-progress: 0%;"></span>
						</div>
						<ol class="zfb-tl-steps">
							<?php foreach ( $eras as $idx => $era ) : ?>
								<?php $is_first = ( 0 === $idx ); ?>
								<li class="zfb-tl-step<?php echo $is_first ? ' is-active is-completed' : ''; ?>" data-tl-step="<?php echo esc_attr( (string) $idx ); ?>">
									<button
										type="button"
										class="zfb-tl-step-btn"
										aria-current="<?php echo $is_first ? 'step' : 'false'; ?>"
									>
										<span class="zfb-tl-step-num"><?php echo esc_html( (string) ( $idx + 1 ) ); ?></span>
										<span class="zfb-tl-step-range"><?php echo esc_html( (string) ( $era['era_range'] ?? '' ) ); ?></span>
									</button>
								</li>
							<?php endforeach; ?>
						</ol>

						<!-- Pie de navegación móvil (Rango activo + flechas) -->
						<div class="zfb-tl-mobile-bar">
							<span class="zfb-tl-mobile-range" data-tl-mobile-range><?php echo esc_html( (string) ( $eras[0]['era_range'] ?? '' ) ); ?></span>
							<div class="zfb-tl-arrows">
								<button type="button" class="zfb-tl-arrow" data-tl-prev aria-label="<?php esc_attr_e( 'Etapa anterior', 'zfb-modules' ); ?>">
									<svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true">
										<path d="M14.25 9H3.75M3.75 9L8.25 4.5M3.75 9L8.25 13.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
									</svg>
								</button>
								<button type="button" class="zfb-tl-arrow" data-tl-next aria-label="<?php esc_attr_e( 'Siguiente etapa', 'zfb-modules' ); ?>">
									<svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true">
										<path d="M3.75 9H14.25M14.25 9L9.75 4.5M14.25 9L9.75 13.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
									</svg>
								</button>
							</div>
						</div>
					</aside>

					<!-- Paneles de etapas (Carrusel horizontal continuo) -->
					<div class="zfb-tl-panels">
						<div class="zfb-tl-panels-track" data-tl-track>
						<?php foreach ( $eras as $idx => $era ) : ?>
							<?php
							$is_first   = ( 0 === $idx );
							$milestones = [];
							for ( $n = 1; $n <= 3; $n++ ) {
								$y = trim( (string) ( $era[ 'm' . $n . '_year' ] ?? '' ) );
								$t = trim( (string) ( $era[ 'm' . $n . '_title' ] ?? '' ) );
								$d = trim( (string) ( $era[ 'm' . $n . '_desc' ] ?? '' ) );
								$u = ! empty( $era[ 'm' . $n . '_image' ]['url'] ) ? (string) $era[ 'm' . $n . '_image' ]['url'] : ( 0 === $idx && isset( $default_era1_imgs[ $n ] ) ? $default_era1_imgs[ $n ] : '' );
								if ( '' !== $y || '' !== $t || '' !== $d ) {
									$milestones[] = [
										'year'  => $y,
										'title' => $t,
										'desc'  => $d,
										'image' => $u,
									];
								}
							}
							$lead_img = ! empty( $milestones[0]['image'] ) ? $milestones[0]['image'] : '';
							?>
							<div
								class="zfb-tl-panel<?php echo $is_first ? ' is-active' : ''; ?>"
								data-tl-panel="<?php echo esc_attr( (string) $idx ); ?>"
								data-era-range="<?php echo esc_attr( (string) ( $era['era_range'] ?? '' ) ); ?>"
								aria-hidden="<?php echo $is_first ? 'false' : 'true'; ?>"
							>
								<?php if ( ! empty( $era['era_title'] ) ) : ?>
									<h3 class="zfb-tl-era-title"><?php echo esc_html( (string) $era['era_title'] ); ?></h3>
								<?php endif; ?>

								<!-- Imagen destacada única en móvil -->
								<div class="zfb-tl-mobile-media">
									<?php if ( '' !== $lead_img ) : ?>
										<img src="<?php echo esc_url( $lead_img ); ?>" alt="<?php echo esc_attr( (string) ( $era['era_title'] ?? '' ) ); ?>" loading="lazy" decoding="async" />
									<?php else : ?>
										<div class="zfb-tl-placeholder" aria-hidden="true"></div>
									<?php endif; ?>
								</div>

								<div class="zfb-tl-grid zfb-tl-grid--cols-<?php echo esc_attr( (string) max( 1, count( $milestones ) ) ); ?>">
									<?php foreach ( $milestones as $m ) : ?>
										<article class="zfb-tl-item">
											<div class="zfb-tl-item-media">
												<?php if ( '' !== $m['image'] ) : ?>
													<img src="<?php echo esc_url( $m['image'] ); ?>" alt="<?php echo esc_attr( $m['title'] ); ?>" loading="lazy" decoding="async" />
												<?php else : ?>
													<div class="zfb-tl-placeholder" aria-hidden="true"></div>
												<?php endif; ?>
											</div>
											<?php if ( '' !== $m['year'] ) : ?>
												<span class="zfb-tl-item-year"><?php echo esc_html( $m['year'] ); ?></span>
											<?php endif; ?>
											<?php if ( '' !== $m['title'] ) : ?>
												<h4 class="zfb-tl-item-title"><?php echo esc_html( $m['title'] ); ?></h4>
											<?php endif; ?>
											<?php if ( '' !== $m['desc'] ) : ?>
												<p class="zfb-tl-item-desc"><?php echo esc_html( $m['desc'] ); ?></p>
											<?php endif; ?>
										</article>
									<?php endforeach; ?>
								</div>
							</div>
						<?php endforeach; ?>
						</div>
					</div>
				</div>
			</div>
		</section>
		<?php
	}
}
