<?php
/**
 * Widget Elementor: ZFB PICIZ.
 *
 * Módulo destacado de plataforma tecnológica: tarjeta oscura unificada en móvil/tablet
 * y 2 paneles lado a lado en escritorio/widescreen (fotografía + panel azul pizarra con
 * tarjetas de estadísticas animadas y botón Glassmorphism text-roll 700ms).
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

final class ZFB_Piciz_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_piciz';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB PICIZ', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-info-box';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'piciz', 'plataforma', 'software', 'estadisticas', 'tecnologia' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-piciz' ];
	}

	public function get_script_depends(): array {
		return [ 'zfb-piciz' ];
	}

	protected function register_controls(): void {
		/* =====================================================================
		   CONTENIDO 1: IMAGEN Y TEXTOS
		   ===================================================================== */
		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Imagen y textos', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'image',
			[
				'label'   => esc_html__( 'Fotografía / Mockup', 'zfb-modules' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'default' => Plugin::get_default_media( 'hero-compact-piciz.webp' ),
			]
		);

		$this->add_control(
			'image_alt',
			[
				'label'       => esc_html__( 'Texto alternativo (SEO alt)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'PICIZ plataforma tecnológica para la gestión de zonas francas',
				'label_block' => true,
			]
		);

		$this->add_control(
			'heading',
			[
				'label'   => esc_html__( 'Título (soporta <strong>)', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXTAREA,
				'dynamic' => [ 'active' => true ],
				'rows'    => 3,
				'default' => 'PICIZ: control, agilidad y trazabilidad para su empresa a nivel nacional e internacional',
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
				'default' => '<p>Plataforma tecnológica especializada que conecta, automatiza y optimiza la gestión de zonas francas, parques empresariales y logística.</p><p>Facilita la gestión de información, el seguimiento de operaciones y los controles requeridos por usuarios y administradores.</p>',
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 2: TARJETAS DE ESTADÍSTICAS
		   ===================================================================== */
		$this->start_controls_section(
			'stats_section',
			[
				'label' => esc_html__( 'Tarjetas de estadísticas', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'value',
			[
				'label'   => esc_html__( 'Cifra', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic' => [ 'active' => true ],
				'default' => '57',
			]
		);

		$repeater->add_control(
			'label',
			[
				'label'   => esc_html__( 'Descripción', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXTAREA,
				'dynamic' => [ 'active' => true ],
				'rows'    => 2,
				'default' => "zonas francas\nque utilizan PICIZ",
			]
		);

		$this->add_control(
			'stats',
			[
				'label'       => esc_html__( 'Cifras', 'zfb-modules' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ value }}} — {{{ label }}}',
				'default'     => [
					[
						'value' => '57',
						'label' => "zonas francas\nque utilizan PICIZ",
					],
					[
						'value' => '623',
						'label' => "empresas conectadas\na la plataforma",
					],
				],
			]
		);

		$this->add_control(
			'enable_countup',
			[
				'label'        => esc_html__( 'Animación contador (count-up) al entrar', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'countup_duration',
			[
				'label'      => esc_html__( 'Duración del contador (ms)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [ 'ms' => [ 'min' => 400, 'max' => 3000, 'step' => 100 ] ],
				'default'    => [ 'unit' => 'ms', 'size' => 1400 ],
				'condition'  => [ 'enable_countup' => 'yes' ],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 3: BOTÓN CTA
		   ===================================================================== */
		$this->start_controls_section(
			'cta_section',
			[
				'label' => esc_html__( 'Botón CTA', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'btn_label',
			[
				'label'   => esc_html__( 'Texto del botón', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic' => [ 'active' => true ],
				'default' => 'Conozca más sobre PICIZ',
			]
		);

		$this->add_control(
			'btn_url',
			[
				'label'   => esc_html__( 'Enlace del botón', 'zfb-modules' ),
				'type'    => Controls_Manager::URL,
				'dynamic' => [ 'active' => true ],
				'default' => [ 'url' => '#' ],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 1: DISPOSICIÓN Y PANELES
		   ===================================================================== */
		$this->start_controls_section(
			'style_layout_section',
			[
				'label' => esc_html__( 'Disposición, márgenes y paneles', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'zfb_res_reference',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Título (#FFF):</b> Móvil <code>1.75rem</code> (28px) · Desktop <code>2.5rem</code> (40px) · ≥1920px <code>2.625–4rem</code><br>• <b>Cifra tarjeta:</b> Móvil <code>2.25rem</code> (36px) · Desktop <code>2.125rem</code> (34px) · ≥1920px <code>2.375–3.5rem</code><br>• <b>Panel oscuro:</b> <code>#233145</code> · <b>Botón Glass:</b> <code>0.9375rem</code> / ≥1920px <code>1–1.45rem</code></div>',
				'content_classes' => 'zfb-res-ref',
			]
		);

		$this->add_control(
			'desktop_layout_mode',
			[
				'label'   => esc_html__( 'Bordes en Escritorio', 'zfb-modules' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'bleed',
				'options' => [
					'bleed' => esc_html__( 'Borde a borde (Diseño original)', 'zfb-modules' ),
					'wide'  => esc_html__( 'Con margen Wide (4 esquinas redondeadas)', 'zfb-modules' ),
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
					'{{WRAPPER}} .zfb-piciz' => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'panel_bg',
			[
				'label'     => esc_html__( 'Color de fondo del panel oscuro', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-piciz' => '--zfb-piciz-panel-bg: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'stat_bg',
			[
				'label'     => esc_html__( 'Fondo de tarjetas de cifras', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-piciz' => '--zfb-piciz-stat-bg: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 2: TIPOGRAFÍA, CIFRAS Y BOTÓN
		   ===================================================================== */
		$this->start_controls_section(
			'style_text_section',
			[
				'label' => esc_html__( 'Tipografía, cifras y botón', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'heading_typography',
				'label'    => esc_html__( 'Tipografía del título', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-piciz-heading',
			]
		);

		$this->add_responsive_control(
			'heading_color',
			[
				'label'     => esc_html__( 'Color del título', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-piciz-heading' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'body_typography',
				'label'     => esc_html__( 'Tipografía de la descripción', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-piciz-body',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'body_color',
			[
				'label'     => esc_html__( 'Color de la descripción', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-piciz-body' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'stat_value_typography',
				'label'     => esc_html__( 'Tipografía de cifras', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-piciz-stat-value',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'stat_value_color',
			[
				'label'     => esc_html__( 'Color de cifras', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-piciz-stat-value' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'stat_label_typography',
				'label'    => esc_html__( 'Tipografía etiqueta de cifras', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-piciz-stat-label',
			]
		);

		$this->add_control(
			'stat_label_color',
			[
				'label'     => esc_html__( 'Color etiqueta de cifras', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-piciz-stat-label' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'btn_typography',
				'label'     => esc_html__( 'Tipografía del botón', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-piciz a.zfb-piciz-btn',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'btn_bg_color',
			[
				'label'     => esc_html__( 'Fondo del botón', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-piciz a.zfb-piciz-btn' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_text_color',
			[
				'label'     => esc_html__( 'Color de texto del botón', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-piciz a.zfb-piciz-btn' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_icon_bg',
			[
				'label'     => esc_html__( 'Fondo círculo de flecha', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-piciz-btn-icon' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_icon_color',
			[
				'label'     => esc_html__( 'Color de la flecha', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-piciz-btn-icon' => 'color: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-piciz a.zfb-piciz-btn' => '--zfb-btn-roll-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings       = $this->get_settings_for_display();
		$img_url        = is_array( $settings['image'] ?? null ) ? (string) ( $settings['image']['url'] ?? '' ) : '';
		$img_alt        = (string) ( $settings['image_alt'] ?? '' );
		$heading        = (string) ( $settings['heading'] ?? '' );
		$heading_tag    = in_array( (string) ( $settings['heading_tag'] ?? 'h2' ), [ 'h1', 'h2', 'h3' ], true ) ? (string) $settings['heading_tag'] : 'h2';
		$body           = (string) ( $settings['body'] ?? '' );
		$stats          = is_array( $settings['stats'] ?? null ) ? $settings['stats'] : [];
		$enable_countup = 'yes' === ( $settings['enable_countup'] ?? 'yes' );
		$countup_ms     = (int) ( $settings['countup_duration']['size'] ?? 1400 );
		$btn_label      = (string) ( $settings['btn_label'] ?? '' );
		$btn_url        = is_array( $settings['btn_url'] ?? null ) ? (string) ( $settings['btn_url']['url'] ?? '#' ) : '#';
		$btn_external   = ! empty( $settings['btn_url']['is_external'] );
		$btn_nofollow   = ! empty( $settings['btn_url']['nofollow'] );
		$layout_mode    = 'wide' === ( $settings['desktop_layout_mode'] ?? 'bleed' ) ? 'wide' : 'bleed';
		$enable_roll    = 'yes' === ( $settings['enable_btn_roll'] ?? 'yes' );
		$enable_roll_mb = 'yes' === ( $settings['enable_btn_roll_mobile'] ?? '' );

		$allowed_html = [
			'strong' => [],
			'b'      => [],
			'br'     => [],
			'span'   => [ 'class' => [] ],
		];

		$root_classes = 'zfb-module zfb-piciz';
		if ( 'bleed' === $layout_mode ) {
			$root_classes .= ' is-bleed';
		}
		if ( ! $enable_roll ) {
			$root_classes .= ' is-no-roll';
		}
		if ( ! $enable_roll_mb ) {
			$root_classes .= ' is-no-roll-mobile';
		}

		$arrow_svg = '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 8h10"/><path d="M9 4l4 4-4 4"/></svg>';
		?>
		<section
			class="<?php echo esc_attr( $root_classes ); ?>"
			data-countup="<?php echo $enable_countup ? 'yes' : 'no'; ?>"
			data-countup-duration="<?php echo esc_attr( (string) $countup_ms ); ?>"
		>
			<div class="zfb-piciz-wrap">
				<div class="zfb-piciz-grid">
					<div class="zfb-piciz-media">
						<?php if ( '' !== trim( $img_url ) ) : ?>
							<img
								class="zfb-piciz-img"
								src="<?php echo esc_url( $img_url ); ?>"
								alt="<?php echo esc_attr( $img_alt ); ?>"
								loading="lazy"
								decoding="async"
							/>
						<?php endif; ?>
					</div>

					<div class="zfb-piciz-panel">
						<?php if ( '' !== trim( $heading ) ) : ?>
							<<?php echo esc_html( $heading_tag ); ?> class="zfb-piciz-heading"><?php echo wp_kses( nl2br( $heading ), $allowed_html ); ?></<?php echo esc_html( $heading_tag ); ?>>
						<?php endif; ?>

						<?php if ( '' !== trim( $body ) ) : ?>
							<div class="zfb-piciz-body"><?php echo wp_kses_post( $body ); ?></div>
						<?php endif; ?>

						<?php if ( ! empty( $stats ) ) : ?>
							<div class="zfb-piciz-stats">
								<?php foreach ( $stats as $stat ) : ?>
									<?php $val = (string) ( $stat['value'] ?? '' ); ?>
									<div class="zfb-piciz-stat">
										<span class="zfb-piciz-stat-value" data-target="<?php echo esc_attr( $val ); ?>"><?php echo esc_html( $val ); ?></span>
										<span class="zfb-piciz-stat-label"><?php echo nl2br( esc_html( (string) ( $stat['label'] ?? '' ) ) ); ?></span>
									</div>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>

						<?php if ( '' !== trim( $btn_label ) ) : ?>
							<?php
							$rel_parts = [];
							if ( $btn_external ) {
								$rel_parts[] = 'noopener';
								$rel_parts[] = 'noreferrer';
							}
							if ( $btn_nofollow ) {
								$rel_parts[] = 'nofollow';
							}
							?>
							<a
								class="zfb-piciz-btn"
								href="<?php echo esc_url( $btn_url ); ?>"
								<?php echo $btn_external ? 'target="_blank"' : ''; ?>
								<?php echo ! empty( $rel_parts ) ? 'rel="' . esc_attr( implode( ' ', $rel_parts ) ) . '"' : ''; ?>
							>
								<span class="zfb-piciz-btn-roll" data-text="<?php echo esc_attr( $btn_label ); ?>">
									<span class="zfb-piciz-btn-roll-inner"><?php echo esc_html( $btn_label ); ?></span>
								</span>
								<span class="zfb-piciz-btn-icon" aria-hidden="true"><?php echo $arrow_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							</a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>
		<?php
	}
}
