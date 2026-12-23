<?php
/**
 * Widget de Elementor: ZFB Footer (Desktop 3 columnas + Acordeón Móvil).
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

final class Footer_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_footer';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Footer', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-footer';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'footer', 'pie de pagina', 'contacto', 'redes' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-footer' ];
	}

	public function get_script_depends(): array {
		return [ 'zfb-footer' ];
	}

	protected function register_controls(): void {
		/* =====================================================================
		   CONTENIDO 1: MARCA Y REDES SOCIALES
		   ===================================================================== */
		$this->start_controls_section(
			'section_brand',
			[
				'label' => esc_html__( 'Marca y redes sociales', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'logo',
			[
				'label'   => esc_html__( 'Logo (opcional, usa logo ZFB blanco por defecto)', 'zfb-modules' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic'     => [ 'active' => true ],
				'default' => [ 'url' => '' ],
			]
		);

		$this->add_control(
			'logo_url',
			[
				'label'   => esc_html__( 'Enlace del logo', 'zfb-modules' ),
				'type'    => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'default' => [ 'url' => home_url( '/' ) ],
			]
		);

		$this->add_control(
			'facebook_url',
			[
				'label'   => esc_html__( 'Facebook URL', 'zfb-modules' ),
				'type'    => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'default' => [ 'url' => '#' ],
			]
		);

		$this->add_control(
			'x_url',
			[
				'label'   => esc_html__( 'X (Twitter) URL', 'zfb-modules' ),
				'type'    => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'default' => [ 'url' => '#' ],
			]
		);

		$this->add_control(
			'linkedin_url',
			[
				'label'   => esc_html__( 'LinkedIn URL', 'zfb-modules' ),
				'type'    => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'default' => [ 'url' => '#' ],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 2: INFORMACIÓN DE CONTACTO
		   ===================================================================== */
		$this->start_controls_section(
			'section_contact',
			[
				'label' => esc_html__( 'Información de contacto', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'contact_title',
			[
				'label'   => esc_html__( 'Título columna', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default' => esc_html__( 'INFORMACIÓN DE CONTACTO', 'zfb-modules' ),
			]
		);

		$this->add_control(
			'contact_email',
			[
				'label'   => esc_html__( 'Correo electrónico', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default' => 'info@grupozfb.com',
			]
		);

		$this->add_control(
			'contact_phone',
			[
				'label'   => esc_html__( 'Teléfono fijo', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default' => '4046644',
			]
		);

		$this->add_control(
			'contact_whatsapp',
			[
				'label'   => esc_html__( 'Celular / WhatsApp', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default' => '3009140410',
			]
		);

		$this->add_control(
			'contact_address',
			[
				'label'   => esc_html__( 'Dirección', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'    => 3,
				'default' => "Cra. 106 No 15 a 25 Casillero 3 Bogotá (Colombia)\nEntrada visitantes Av. Calle 13 No 108 - 85\nBogotá (Colombia)",
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 3: COLUMNA GRUPO ZFB
		   ===================================================================== */
		$this->start_controls_section(
			'section_col_group',
			[
				'label' => esc_html__( 'Columna Grupo ZFB', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'col_group_title',
			[
				'label'   => esc_html__( 'Título columna', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default' => esc_html__( 'GRUPO ZFB', 'zfb-modules' ),
			]
		);

		$group_repeater = new Repeater();
		$group_repeater->add_control(
			'label',
			[
				'label'   => esc_html__( 'Texto', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default' => esc_html__( 'Enlace', 'zfb-modules' ),
			]
		);
		$group_repeater->add_control(
			'url',
			[
				'label'   => esc_html__( 'URL', 'zfb-modules' ),
				'type'    => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'default' => [ 'url' => '#' ],
			]
		);

		$this->add_control(
			'col_group_links',
			[
				'label'       => esc_html__( 'Enlaces', 'zfb-modules' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $group_repeater->get_controls(),
				'title_field' => '{{{ label }}}',
				'default'     => [
					[ 'label' => 'Nosotros', 'url' => [ 'url' => '#' ] ],
					[ 'label' => 'Sostenibilidad', 'url' => [ 'url' => '#' ] ],
					[ 'label' => 'Cultura ZFB', 'url' => [ 'url' => '#' ] ],
					[ 'label' => 'Blog', 'url' => [ 'url' => '#' ] ],
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 4: COLUMNA UNIDADES DE NEGOCIO
		   ===================================================================== */
		$this->start_controls_section(
			'section_col_units',
			[
				'label' => esc_html__( 'Columna Unidades de negocio', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'col_units_title',
			[
				'label'   => esc_html__( 'Título columna', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default' => esc_html__( 'UNIDADES DE NEGOCIO', 'zfb-modules' ),
			]
		);

		$units_repeater = new Repeater();
		$units_repeater->add_control(
			'label',
			[
				'label'   => esc_html__( 'Texto', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default' => esc_html__( 'Unidad', 'zfb-modules' ),
			]
		);
		$units_repeater->add_control(
			'url',
			[
				'label'   => esc_html__( 'URL', 'zfb-modules' ),
				'type'    => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'default' => [ 'url' => '#' ],
			]
		);

		$this->add_control(
			'col_units_links',
			[
				'label'       => esc_html__( 'Enlaces', 'zfb-modules' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $units_repeater->get_controls(),
				'title_field' => '{{{ label }}}',
				'default'     => [
					[ 'label' => 'Consultoría', 'url' => [ 'url' => '#' ] ],
					[ 'label' => 'Operación de Zonas Francas', 'url' => [ 'url' => '#' ] ],
					[ 'label' => 'Gestor inmobiliario', 'url' => [ 'url' => '#' ] ],
					[ 'label' => 'Gerencia de Proyectos y Construcción', 'url' => [ 'url' => '#' ] ],
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 5: BARRA LEGAL INFERIOR
		   ===================================================================== */
		$this->start_controls_section(
			'section_legal',
			[
				'label' => esc_html__( 'Barra legal y copyright', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'copyright_text',
			[
				'label'   => esc_html__( 'Texto copyright', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default' => '© 2026 Grupo Zona Franca de Bogotá',
			]
		);

		$legal_repeater = new Repeater();
		$legal_repeater->add_control(
			'label',
			[
				'label'   => esc_html__( 'Texto', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default' => esc_html__( 'Enlace legal', 'zfb-modules' ),
			]
		);
		$legal_repeater->add_control(
			'url',
			[
				'label'   => esc_html__( 'URL', 'zfb-modules' ),
				'type'    => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'default' => [ 'url' => '#' ],
			]
		);

		$this->add_control(
			'legal_links',
			[
				'label'       => esc_html__( 'Enlaces legales', 'zfb-modules' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $legal_repeater->get_controls(),
				'title_field' => '{{{ label }}}',
				'default'     => [
					[ 'label' => 'Aviso de privacidad', 'url' => [ 'url' => '#' ] ],
					[ 'label' => 'Términos y condiciones', 'url' => [ 'url' => '#' ] ],
					[ 'label' => 'Gobierno corporativo', 'url' => [ 'url' => '#' ] ],
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 1: CONTENEDOR Y DISPOSICIÓN
		   ===================================================================== */
		$this->start_controls_section(
			'style_container',
			[
				'label' => esc_html__( 'Contenedor y márgenes', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'zfb_res_reference',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Logo:</b> Móvil <code>2.75rem</code> · Desktop <code>3.5rem</code> · ≥1920px <code>4.75–6.5rem</code><br>• <b>Títulos col.:</b> <code>0.9375rem</code> (15px) · ≥1920px <code>1.125–1.6rem</code><br>• <b>Enlaces:</b> <code>0.9375rem</code> (15px) · ≥1920px <code>1.1875–1.65rem</code></div>',
				'content_classes' => 'zfb-res-ref',
			]
		);

		$this->add_control(
			'footer_bg',
			[
				'label'     => esc_html__( 'Color de fondo', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-footer' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'footer_top_radius',
			[
				'label'      => esc_html__( 'Radio esquinas superiores', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0, 'max' => 5, 'step' => 0.25 ],
					'px'  => [ 'min' => 0, 'max' => 80 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-footer' => 'border-top-left-radius: {{SIZE}}{{UNIT}}; border-top-right-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'content_margin_mode',
			[
				'label'                => esc_html__( 'Margen lateral del contenido', 'zfb-modules' ),
				'type'                 => Controls_Manager::SELECT,
				'default'              => 'default',
				'options'              => [
					'default' => esc_html__( 'Default UI Kit', 'zfb-modules' ),
					'wide'    => esc_html__( 'Wide (más pegado al borde)', 'zfb-modules' ),
					'flush'   => esc_html__( 'Hasta el borde (0)', 'zfb-modules' ),
				],
				'selectors_dictionary' => [
					'default' => 'var(--zfb-margin-x)',
					'wide'    => 'var(--zfb-margin-x-wide)',
					'flush'   => '0px',
				],
				'selectors'            => [
					'{{WRAPPER}} .zfb-footer .zfb-footer-inner' => 'padding-inline: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-footer .zfb-footer-inner' => 'padding-inline: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'divider_color',
			[
				'label'     => esc_html__( 'Color líneas divisorias', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-footer-top, {{WRAPPER}} .zfb-footer-bottom' => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 2: LOGO Y REDES SOCIALES
		   ===================================================================== */
		$this->start_controls_section(
			'style_brand',
			[
				'label' => esc_html__( 'Logo y redes sociales', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'logo_height',
			[
				'label'      => esc_html__( 'Altura del logo', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 2, 'max' => 6, 'step' => 0.125 ],
					'px'  => [ 'min' => 32, 'max' => 96 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-footer .zfb-footer-logo img' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'social_size',
			[
				'label'      => esc_html__( 'Tamaño íconos sociales', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'rem' ],
				'range'      => [
					'px'  => [ 'min' => 16, 'max' => 40 ],
					'rem' => [ 'min' => 1, 'max' => 2.5, 'step' => 0.125 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-footer .zfb-footer-social a svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'social_color',
			[
				'label'     => esc_html__( 'Color íconos sociales', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-footer .zfb-footer-social a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'social_hover_color',
			[
				'label'     => esc_html__( 'Color íconos sociales (Hover)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-footer .zfb-footer-social a:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 3: TÍTULOS, ENLACES E ÍCONOS DE CONTACTO
		   ===================================================================== */
		$this->start_controls_section(
			'style_content',
			[
				'label' => esc_html__( 'Títulos, enlaces e íconos', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'headings_typography',
				'label'    => esc_html__( 'Tipografía títulos (Eyebrow)', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-footer .zfb-footer-heading, {{WRAPPER}} .zfb-footer button.zfb-footer-acc-trigger',
			]
		);

		$this->add_control(
			'headings_color',
			[
				'label'     => esc_html__( 'Color títulos (Eyebrow)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-footer .zfb-footer-heading, {{WRAPPER}} .zfb-footer button.zfb-footer-acc-trigger' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'links_typography',
				'label'    => esc_html__( 'Tipografía textos y enlaces', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-footer .zfb-footer-link, {{WRAPPER}} .zfb-footer .zfb-footer-contact-item',
			]
		);

		$this->add_control(
			'links_color',
			[
				'label'     => esc_html__( 'Color textos y enlaces', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-footer a.zfb-footer-link, {{WRAPPER}} .zfb-footer .zfb-footer-contact-item, {{WRAPPER}} .zfb-footer .zfb-footer-contact-item a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'links_hover_color',
			[
				'label'     => esc_html__( 'Color enlaces (Hover)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-footer a.zfb-footer-link:hover, {{WRAPPER}} .zfb-footer .zfb-footer-contact-item a:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'contact_icon_color',
			[
				'label'     => esc_html__( 'Color íconos de contacto', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-footer .zfb-footer-contact-icon' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'accordion_duration',
			[
				'label'      => esc_html__( 'Velocidad acordeón móvil (ms)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [
					'ms' => [ 'min' => 150, 'max' => 1200, 'step' => 25 ],
				],
				'default'    => [ 'unit' => 'ms', 'size' => 700 ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-footer' => '--zfb-footer-acc-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 4: BARRA LEGAL
		   ===================================================================== */
		$this->start_controls_section(
			'style_legal',
			[
				'label' => esc_html__( 'Barra legal y copyright', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'legal_color',
			[
				'label'     => esc_html__( 'Color texto y enlaces legales', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-footer .zfb-footer-copy, {{WRAPPER}} .zfb-footer a.zfb-footer-legal-link' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'legal_hover_color',
			[
				'label'     => esc_html__( 'Color enlaces legales (Hover)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-footer a.zfb-footer-legal-link:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings    = $this->get_settings_for_display();
		$widget_id   = 'zfb-footer-' . $this->get_id();
		$logo_url    = ! empty( $settings['logo']['url'] ) ? (string) $settings['logo']['url'] : ZFB_MODULES_URL . 'assets/img/logo-zfb-white.svg';
		$home_href   = ! empty( $settings['logo_url']['url'] ) ? (string) $settings['logo_url']['url'] : home_url( '/' );
		$group_links = is_array( $settings['col_group_links'] ?? null ) ? $settings['col_group_links'] : [];
		$units_links = is_array( $settings['col_units_links'] ?? null ) ? $settings['col_units_links'] : [];
		$legal_links = is_array( $settings['legal_links'] ?? null ) ? $settings['legal_links'] : [];
		$email       = trim( (string) ( $settings['contact_email'] ?? '' ) );
		$phone       = trim( (string) ( $settings['contact_phone'] ?? '' ) );
		$whatsapp    = trim( (string) ( $settings['contact_whatsapp'] ?? '' ) );
		$address     = trim( (string) ( $settings['contact_address'] ?? '' ) );
		?>
		<footer class="zfb-module zfb-footer" id="<?php echo esc_attr( $widget_id ); ?>" data-zfb-footer>
			<div class="zfb-footer-inner">
				<!-- Fila superior: Logo + Redes -->
				<div class="zfb-footer-top">
					<a class="zfb-footer-logo" href="<?php echo esc_url( $home_href ); ?>" aria-label="<?php esc_attr_e( 'Ir al inicio', 'zfb-modules' ); ?>">
						<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php esc_attr_e( 'Grupo Zona Franca de Bogotá', 'zfb-modules' ); ?>" width="108" height="60" />
					</a>

					<div class="zfb-footer-social" aria-label="<?php esc_attr_e( 'Redes sociales', 'zfb-modules' ); ?>">
						<?php if ( ! empty( $settings['facebook_url']['url'] ) ) : ?>
							<a href="<?php echo esc_url( (string) $settings['facebook_url']['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
								<svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
									<path d="M12 2C6.477 2 2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.879V14.89h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.989C18.343 21.129 22 16.99 22 12c0-5.523-4.477-10-10-10z"/>
								</svg>
							</a>
						<?php endif; ?>

						<?php if ( ! empty( $settings['x_url']['url'] ) ) : ?>
							<a href="<?php echo esc_url( (string) $settings['x_url']['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="X">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
									<path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
								</svg>
							</a>
						<?php endif; ?>

						<?php if ( ! empty( $settings['linkedin_url']['url'] ) ) : ?>
							<a href="<?php echo esc_url( (string) $settings['linkedin_url']['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
								<svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
									<path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/>
								</svg>
							</a>
						<?php endif; ?>
					</div>
				</div>

				<!-- Cuerpo principal: 3 columnas (Acordeón en móvil) -->
				<div class="zfb-footer-grid">
					<!-- Columna 1: Información de contacto -->
					<div class="zfb-footer-col zfb-footer-col-contact">
						<h2 class="zfb-footer-heading"><?php echo esc_html( (string) ( $settings['contact_title'] ?? '' ) ); ?></h2>
						<ul class="zfb-footer-contact-list">
							<?php if ( '' !== $email ) : ?>
								<li class="zfb-footer-contact-item">
									<span class="zfb-footer-contact-icon" aria-hidden="true">
										<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
											<rect x="2" y="4" width="20" height="16" rx="2"/>
											<path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
										</svg>
									</span>
									<a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a>
								</li>
							<?php endif; ?>

							<?php if ( '' !== $phone ) : ?>
								<li class="zfb-footer-contact-item">
									<span class="zfb-footer-contact-icon" aria-hidden="true">
										<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
											<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
										</svg>
									</span>
									<a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
								</li>
							<?php endif; ?>

							<?php if ( '' !== $whatsapp ) : ?>
								<li class="zfb-footer-contact-item">
									<span class="zfb-footer-contact-icon" aria-hidden="true">
										<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
											<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
										</svg>
									</span>
									<a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $whatsapp ) ); ?>"><?php echo esc_html( $whatsapp ); ?></a>
								</li>
							<?php endif; ?>

							<?php if ( '' !== $address ) : ?>
								<li class="zfb-footer-contact-item is-address">
									<span class="zfb-footer-contact-icon" aria-hidden="true">
										<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
											<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
											<circle cx="12" cy="10" r="3"/>
										</svg>
									</span>
									<span><?php echo nl2br( esc_html( $address ) ); ?></span>
								</li>
							<?php endif; ?>
						</ul>
					</div>

					<!-- Columna 2: Grupo ZFB -->
					<div class="zfb-footer-col zfb-footer-acc" data-zfb-acc>
						<h2 class="zfb-footer-heading zfb-footer-heading-desktop"><?php echo esc_html( (string) ( $settings['col_group_title'] ?? '' ) ); ?></h2>
						<button type="button" class="zfb-footer-acc-trigger" aria-expanded="false" data-zfb-acc-trigger>
							<span><?php echo esc_html( (string) ( $settings['col_group_title'] ?? '' ) ); ?></span>
							<svg class="zfb-footer-acc-chevron" width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
								<path d="M4 6L8 10L12 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
						</button>
						<div class="zfb-footer-acc-body" data-zfb-acc-body>
							<ul class="zfb-footer-link-list">
								<?php foreach ( $group_links as $item ) : ?>
									<li>
										<a class="zfb-footer-link" href="<?php echo esc_url( (string) ( $item['url']['url'] ?? '#' ) ); ?>">
											<?php echo esc_html( (string) ( $item['label'] ?? '' ) ); ?>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>

					<!-- Columna 3: Unidades de negocio -->
					<div class="zfb-footer-col zfb-footer-acc" data-zfb-acc>
						<h2 class="zfb-footer-heading zfb-footer-heading-desktop"><?php echo esc_html( (string) ( $settings['col_units_title'] ?? '' ) ); ?></h2>
						<button type="button" class="zfb-footer-acc-trigger" aria-expanded="false" data-zfb-acc-trigger>
							<span><?php echo esc_html( (string) ( $settings['col_units_title'] ?? '' ) ); ?></span>
							<svg class="zfb-footer-acc-chevron" width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
								<path d="M4 6L8 10L12 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
						</button>
						<div class="zfb-footer-acc-body" data-zfb-acc-body>
							<ul class="zfb-footer-link-list">
								<?php foreach ( $units_links as $item ) : ?>
									<li>
										<a class="zfb-footer-link" href="<?php echo esc_url( (string) ( $item['url']['url'] ?? '#' ) ); ?>">
											<?php echo esc_html( (string) ( $item['label'] ?? '' ) ); ?>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>
				</div>

				<!-- Barra legal inferior -->
				<div class="zfb-footer-bottom">
					<p class="zfb-footer-copy"><?php echo esc_html( (string) ( $settings['copyright_text'] ?? '' ) ); ?></p>
					<?php if ( ! empty( $legal_links ) ) : ?>
						<nav class="zfb-footer-legal" aria-label="<?php esc_attr_e( 'Enlaces legales', 'zfb-modules' ); ?>">
							<?php foreach ( $legal_links as $item ) : ?>
								<a class="zfb-footer-legal-link" href="<?php echo esc_url( (string) ( $item['url']['url'] ?? '#' ) ); ?>">
									<?php echo esc_html( (string) ( $item['label'] ?? '' ) ); ?>
								</a>
							<?php endforeach; ?>
						</nav>
					<?php endif; ?>
				</div>
			</div>
		</footer>
		<?php
	}
}
