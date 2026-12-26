<?php
/**
 * Widget Elementor: ZFB Certificaciones (Carrusel infinito marquee derecha a izquierda).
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

class ZFB_Certifications_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_certifications';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Certificaciones', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-carousel';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'certificaciones', 'logos', 'carrusel', 'marquee', 'zona franca' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-certifications' ];
	}

	protected function register_controls(): void {
		/* =====================================================================
		   CONTENIDO 1: ENCABEZADO Y CARRUSEL
		   ===================================================================== */
		$this->start_controls_section(
			'section_content',
			[
				'label' => esc_html__( 'Contenido', 'zfb-modules' ),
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
				'default'     => 'Certificaciones y reconocimientos que <strong>respaldan</strong> una gestión responsable',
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
			'logo',
			[
				'label'   => esc_html__( 'Logo de certificación', 'zfb-modules' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'default' => [ 'url' => '' ],
			]
		);

		$repeater->add_control(
			'title',
			[
				'label'       => esc_html__( 'Nombre (SEO alt)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Certificación ZFB',
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'link',
			[
				'label'   => esc_html__( 'Enlace (opcional)', 'zfb-modules' ),
				'type'    => Controls_Manager::URL,
				'dynamic' => [ 'active' => true ],
				'default' => [ 'url' => '' ],
			]
		);

		$default_certs = [
			[ 'file' => 'cert-01.webp', 'title' => 'ISO' ],
			[ 'file' => 'cert-02.webp', 'title' => 'LEED Gold USGBC' ],
			[ 'file' => 'cert-03.webp', 'title' => 'EDGE' ],
			[ 'file' => 'cert-04.webp', 'title' => 'TIA-942' ],
			[ 'file' => 'cert-05.webp', 'title' => 'BASC' ],
			[ 'file' => 'cert-06.webp', 'title' => 'ISO 14064-1 + ISO 14068-1 Bureau Veritas' ],
			[ 'file' => 'cert-07.webp', 'title' => 'ISO 14064-1 Bureau Veritas' ],
			[ 'file' => 'cert-08.webp', 'title' => 'ISO 14068-1 Bureau Veritas' ],
			[ 'file' => 'cert-09.webp', 'title' => 'Uptime Institute Tier III Design BT Nimbus' ],
			[ 'file' => 'cert-10.webp', 'title' => 'Uptime Institute Tier III Design Telefónica' ],
			[ 'file' => 'cert-11.webp', 'title' => 'Uptime Institute Tier III Design DC16A' ],
			[ 'file' => 'cert-12.webp', 'title' => 'Uptime Institute Tier III Facility DC16A' ],
			[ 'file' => 'cert-13.webp', 'title' => 'Uptime Institute M&O Approved' ],
		];

		$defaults = [];
		foreach ( $default_certs as $c ) {
			$defaults[] = [
				'logo'  => Plugin::get_default_media( $c['file'] ),
				'title' => $c['title'],
				'link'  => [ 'url' => '' ],
			];
		}

		$this->add_control(
			'items',
			[
				'label'       => esc_html__( 'Certificaciones', 'zfb-modules' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => $defaults,
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 2: ANIMACIÓN DEL CARRUSEL
		   ===================================================================== */
		$this->start_controls_section(
			'section_marquee',
			[
				'label' => esc_html__( 'Animación del carrusel', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'enable_marquee',
			[
				'label'        => esc_html__( 'Activar carrusel infinito', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => esc_html__( 'Si se desactiva, los logos se muestran centrados de forma estática sin duplicarse.', 'zfb-modules' ),
			]
		);

		$this->add_control(
			'speed',
			[
				'label'      => esc_html__( 'Duración del ciclo (segundos)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 's' ],
				'range'      => [ 's' => [ 'min' => 10, 'max' => 80, 'step' => 2 ] ],
				'default'    => [ 'unit' => 's', 'size' => 34 ],
				'condition'  => [ 'enable_marquee' => 'yes' ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-certs-track' => '--zfb-certs-speed: {{SIZE}}s;',
				],
			]
		);

		$this->add_control(
			'direction',
			[
				'label'     => esc_html__( 'Dirección', 'zfb-modules' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'rtl',
				'condition' => [ 'enable_marquee' => 'yes' ],
				'options'   => [
					'rtl' => esc_html__( 'Derecha a izquierda', 'zfb-modules' ),
					'ltr' => esc_html__( 'Izquierda a derecha', 'zfb-modules' ),
				],
			]
		);

		$this->add_control(
			'pause_on_hover',
			[
				'label'        => esc_html__( 'Pausar al pasar el mouse', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [ 'enable_marquee' => 'yes' ],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILOS
		   ===================================================================== */
		$this->start_controls_section(
			'style_section',
			[
				'label' => esc_html__( 'Estilos, medidas y tarjetas', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'zfb_res_reference',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Título:</b> Móvil <code>1.75rem</code> (28px) · Tablet <code>2.125rem</code> (34px) · Desktop <code>2.5rem</code> (40px) · ≥1920px <code>2.625–4rem</code><br>• <b>Tarjeta logo:</b> Móvil <code>11.5×6.75rem</code> · Desktop <code>16.5×10rem</code> · ≥1920px <code>18–26rem × 11–16rem</code><br>• <b>Fondo tarjeta:</b> <code>#FFFFFF</code> · <b>Título:</b> <code>#006937</code></div>',
				'content_classes' => 'zfb-res-ref',
			]
		);

		$this->add_control(
			'content_margin_mode',
			[
				'label'                => esc_html__( 'Margen lateral del carrusel', 'zfb-modules' ),
				'type'                 => Controls_Manager::SELECT,
				'default'              => 'flush',
				'options'              => [
					'flush'   => esc_html__( 'Hasta el borde (0)', 'zfb-modules' ),
					'wide'    => esc_html__( 'Wide (alineado al Hero)', 'zfb-modules' ),
					'default' => esc_html__( 'Default UI Kit', 'zfb-modules' ),
				],
				'selectors_dictionary' => [
					'flush'   => '0px',
					'wide'    => 'var(--zfb-margin-x-wide)',
					'default' => 'var(--zfb-margin-x)',
				],
				'selectors'            => [
					'{{WRAPPER}} .zfb-certs-marquee' => 'padding-inline: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-certs' => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'section_bg',
			[
				'label'     => esc_html__( 'Color de fondo de la sección', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-certs' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'heading_typography',
				'label'     => esc_html__( 'Tipografía del título', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-certs-heading',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'heading_color',
			[
				'label'     => esc_html__( 'Color del título', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-certs-heading' => 'color: {{VALUE}};',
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
					'rem' => [ 'min' => 20, 'max' => 90 ],
					'px'  => [ 'min' => 300, 'max' => 1400, 'step' => 10 ],
					'%'   => [ 'min' => 40, 'max' => 100 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-certs-header' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'card_bg',
			[
				'label'     => esc_html__( 'Fondo de tarjetas', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-certs-card' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'card_width',
			[
				'label'      => esc_html__( 'Ancho de tarjeta', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 8, 'max' => 30, 'step' => 0.5 ],
					'px'  => [ 'min' => 120, 'max' => 480, 'step' => 4 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-certs-card' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'card_height',
			[
				'label'      => esc_html__( 'Alto de tarjeta', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 4, 'max' => 20, 'step' => 0.5 ],
					'px'  => [ 'min' => 64, 'max' => 320, 'step' => 4 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-certs-card' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'card_gap',
			[
				'label'      => esc_html__( 'Separación entre tarjetas', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0.5, 'max' => 4, 'step' => 0.125 ],
					'px'  => [ 'min' => 8, 'max' => 64 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-certs-group' => 'gap: {{SIZE}}{{UNIT}}; padding-right: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'card_padding',
			[
				'label'      => esc_html__( 'Padding interior de tarjeta', 'zfb-modules' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'rem', 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-certs-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'card_radius',
			[
				'label'      => esc_html__( 'Radio de borde de tarjetas', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0, 'max' => 3, 'step' => 0.125 ],
					'px'  => [ 'min' => 0, 'max' => 48 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-certs-card' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings    = $this->get_settings_for_display();
		$items       = is_array( $settings['items'] ?? null ) ? $settings['items'] : [];
		$valid_items = [];

		foreach ( $items as $item ) {
			if ( ! empty( $item['logo']['url'] ) ) {
				$valid_items[] = $item;
			}
		}

		if ( empty( $valid_items ) ) {
			return;
		}

		$heading        = (string) ( $settings['heading'] ?? '' );
		$heading_tag    = in_array( (string) ( $settings['heading_tag'] ?? 'h2' ), [ 'h1', 'h2', 'h3' ], true ) ? (string) $settings['heading_tag'] : 'h2';
		$enable_marquee = 'yes' === ( $settings['enable_marquee'] ?? 'yes' );
		$direction      = 'ltr' === (string) ( $settings['direction'] ?? 'rtl' ) ? 'ltr' : 'rtl';
		$pause_hover    = 'yes' === ( $settings['pause_on_hover'] ?? 'yes' );

		$allowed_html = [
			'strong' => [],
			'b'      => [],
			'br'     => [],
			'span'   => [ 'class' => [] ],
		];

		$render_card = static function ( array $item ): void {
			$img_url = (string) $item['logo']['url'];
			$alt     = (string) ( $item['title'] ?? 'Certificación' );
			$url     = ! empty( $item['link']['url'] ) ? (string) $item['link']['url'] : '';
			$target  = ! empty( $item['link']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';

			if ( '' !== $url ) {
				?>
				<a class="zfb-certs-card" href="<?php echo esc_url( $url ); ?>"<?php echo $target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $alt ); ?>" loading="lazy" decoding="async" />
				</a>
				<?php
			} else {
				?>
				<div class="zfb-certs-card">
					<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $alt ); ?>" loading="lazy" decoding="async" />
				</div>
				<?php
			}
		};

		// Garantizar al menos 12 tarjetas por mitad para cubrir hasta pantallas 2K/4K sin huecos vacíos.
		$count   = count( $valid_items );
		$repeats = $count > 0 ? max( 1, (int) ceil( 12 / $count ) ) : 1;

		$marquee_classes = 'zfb-certs-marquee zfb-certs--' . $direction;
		if ( $pause_hover ) {
			$marquee_classes .= ' is-pause-hover';
		}
		?>
		<section class="zfb-module zfb-certs">
			<?php if ( '' !== $heading ) : ?>
				<header class="zfb-certs-header">
					<<?php echo esc_html( $heading_tag ); ?> class="zfb-certs-heading">
						<?php echo wp_kses( $heading, $allowed_html ); ?>
					</<?php echo esc_html( $heading_tag ); ?>>
				</header>
			<?php endif; ?>

			<?php if ( $enable_marquee ) : ?>
				<div class="<?php echo esc_attr( $marquee_classes ); ?>">
					<div class="zfb-certs-track">
						<?php for ( $loop = 0; $loop < 2; $loop++ ) : ?>
							<div class="zfb-certs-group"<?php echo 1 === $loop ? ' aria-hidden="true"' : ''; ?>>
								<?php for ( $r = 0; $r < $repeats; $r++ ) : ?>
									<?php foreach ( $valid_items as $item ) : ?>
										<?php $render_card( $item ); ?>
									<?php endforeach; ?>
								<?php endfor; ?>
							</div>
						<?php endfor; ?>
					</div>
				</div>
			<?php else : ?>
				<div class="zfb-certs-marquee zfb-certs-marquee--static">
					<div class="zfb-certs-group zfb-certs-group--static">
						<?php foreach ( $valid_items as $item ) : ?>
							<?php $render_card( $item ); ?>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		</section>
		<?php
	}
}
