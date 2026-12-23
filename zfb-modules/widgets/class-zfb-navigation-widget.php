<?php
/**
 * Widget de Elementor: ZFB Navegación conectado a Apariencia -> Menús de WordPress.
 * Soporta 3 niveles (Barra principal, Mega Menú de columnas con descripción y Subenlaces)
 * más botón Contacto configurable desde el widget.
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

final class Navigation_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_navigation';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Navegación', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-nav-menu';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'header', 'menu', 'navegacion', 'mega menu', 'navbar' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-navigation' ];
	}

	public function get_script_depends(): array {
		return [ 'zfb-navigation' ];
	}

	/**
	 * Devuelve los menús registrados en WordPress (Apariencia -> Menús).
	 *
	 * @return array<string, string>
	 */
	private function get_available_menus(): array {
		$menus   = wp_get_nav_menus();
		$options = [ '' => esc_html__( 'Seleccionar menú...', 'zfb-modules' ) ];

		if ( ! is_wp_error( $menus ) && ! empty( $menus ) ) {
			foreach ( $menus as $menu ) {
				$options[ (string) $menu->term_id ] = $menu->name;
			}
		}

		return $options;
	}

	protected function register_controls(): void {
		/* =====================================================================
		   1. MENÚ DE WORDPRESS
		   ===================================================================== */
		$this->start_controls_section(
			'section_menu',
			[
				'label' => esc_html__( 'Menú de WordPress', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$menus        = $this->get_available_menus();
		$default_menu = count( $menus ) > 1 ? (string) array_keys( $menus )[1] : '';

		$this->add_control(
			'wp_menu',
			[
				'label'       => esc_html__( 'Menú (Apariencia → Menús)', 'zfb-modules' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => $menus,
				'default'     => $default_menu,
				'description' => esc_html__( 'Nivel 1: enlaces principales. Nivel 2: columnas del Mega Menú (usa el campo Descripción del ítem en WordPress). Nivel 3: subenlaces.', 'zfb-modules' ),
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   2. MARCA Y BOTÓN CONTACTO
		   ===================================================================== */
		$this->start_controls_section(
			'section_brand',
			[
				'label' => esc_html__( 'Marca y botón Contacto', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'logo',
			[
				'label'   => esc_html__( 'Logo (opcional, usa logo ZFB por defecto)', 'zfb-modules' ),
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
			'cta_label',
			[
				'label'   => esc_html__( 'Texto botón Contacto', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default' => esc_html__( 'Contacto', 'zfb-modules' ),
			]
		);

		$this->add_control(
			'cta_url',
			[
				'label'   => esc_html__( 'Enlace botón Contacto', 'zfb-modules' ),
				'type'    => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'default' => [ 'url' => '#contacto' ],
			]
		);

		$this->add_control(
			'sticky_header',
			[
				'label'        => esc_html__( 'Fijar al hacer scroll (Sticky)', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   3. FRANJA SUPERIOR (TOP BAR)
		   ===================================================================== */
		$this->start_controls_section(
			'section_topbar',
			[
				'label' => esc_html__( 'Franja superior', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'show_topbar',
			[
				'label'        => esc_html__( 'Mostrar franja superior', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'topbar_text',
			[
				'label'     => esc_html__( 'Texto informativo', 'zfb-modules' ),
				'type'      => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'   => esc_html__( 'Grupo Zona Franca de Bogotá · Impulsamos empresas en Colombia desde hace 35 años', 'zfb-modules' ),
				'condition' => [ 'show_topbar' => 'yes' ],
			]
		);

		$this->add_control(
			'careers_label',
			[
				'label'     => esc_html__( 'Texto enlace empleo', 'zfb-modules' ),
				'type'      => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'   => esc_html__( 'Trabaje con nosotros', 'zfb-modules' ),
				'condition' => [ 'show_topbar' => 'yes' ],
			]
		);

		$this->add_control(
			'careers_url',
			[
				'label'     => esc_html__( 'Enlace empleo', 'zfb-modules' ),
				'type'      => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'default'   => [ 'url' => '#' ],
				'condition' => [ 'show_topbar' => 'yes' ],
			]
		);

		$this->add_control(
			'show_lang_switcher',
			[
				'label'        => esc_html__( 'Mostrar selector ES / EN', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [ 'show_topbar' => 'yes' ],
			]
		);

		$this->add_control(
			'lang_es_url',
			[
				'label'     => esc_html__( 'URL Español (ES)', 'zfb-modules' ),
				'type'      => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'default'   => [ 'url' => '#' ],
				'condition' => [ 'show_topbar' => 'yes', 'show_lang_switcher' => 'yes' ],
			]
		);

		$this->add_control(
			'lang_en_url',
			[
				'label'     => esc_html__( 'URL Inglés (EN)', 'zfb-modules' ),
				'type'      => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'default'   => [ 'url' => '#' ],
				'condition' => [ 'show_topbar' => 'yes', 'show_lang_switcher' => 'yes' ],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 1: FRANJA SUPERIOR (TOP BAR)
		   ===================================================================== */
		$this->start_controls_section(
			'style_topbar',
			[
				'label'     => esc_html__( 'Franja superior', 'zfb-modules' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_topbar' => 'yes' ],
			]
		);

		$this->add_control(
			'topbar_bg',
			[
				'label'     => esc_html__( 'Color de fondo', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-nav-topbar' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'topbar_text_color',
			[
				'label'     => esc_html__( 'Color de texto y enlaces', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-nav-topbar, {{WRAPPER}} .zfb-nav-topbar-text, {{WRAPPER}} .zfb-nav-topbar-link' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'topbar_typography',
				'selector' => '{{WRAPPER}} .zfb-nav-topbar',
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 2: BARRA PRINCIPAL Y LOGO
		   ===================================================================== */
		$this->start_controls_section(
			'style_navbar',
			[
				'label' => esc_html__( 'Barra principal y Logo', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'zfb_res_reference',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Navbar:</b> Móvil <code>4rem</code> · Desktop <code>4.75rem</code> · ≥1920px <code>5.5–7.5rem</code><br>• <b>Logo:</b> Móvil <code>2.25rem</code> · Desktop <code>2.75rem</code> · ≥1920px <code>3.25–4.5rem</code><br>• <b>Links:</b> Desktop <code>1rem</code> (16px) · ≥1920px <code>1.125–1.625rem</code></div>',
				'content_classes' => 'zfb-res-ref',
			]
		);

		$this->add_control(
			'navbar_bg',
			[
				'label'     => esc_html__( 'Color de fondo', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-nav-bar' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'navbar_border_color',
			[
				'label'     => esc_html__( 'Color del borde inferior', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-nav-bar' => 'border-bottom-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'navbar_height',
			[
				'label'      => esc_html__( 'Altura mínima de barra', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 3, 'max' => 8, 'step' => 0.125 ],
					'px'  => [ 'min' => 48, 'max' => 128 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-nav-bar-inner' => 'min-height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'logo_height',
			[
				'label'      => esc_html__( 'Altura del logo', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 1.5, 'max' => 5, 'step' => 0.125 ],
					'px'  => [ 'min' => 24, 'max' => 80 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-nav .zfb-nav-logo img' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'content_margin_mode',
			[
				'label'     => esc_html__( 'Margen lateral del contenido', 'zfb-modules' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'default',
				'options'   => [
					'default' => esc_html__( 'Default UI Kit', 'zfb-modules' ),
					'wide'    => esc_html__( 'Wide (más pegado al borde)', 'zfb-modules' ),
					'flush'   => esc_html__( 'Hasta el borde (0)', 'zfb-modules' ),
				],
				'selectors_dictionary' => [
					'default' => 'var(--zfb-margin-x)',
					'wide'    => 'var(--zfb-margin-x-wide)',
					'flush'   => '0px',
				],
				'selectors' => [
					'{{WRAPPER}} .zfb-nav .zfb-nav-inner' => 'padding-inline: {{VALUE}};',
				],
				'separator' => 'before',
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
					'{{WRAPPER}} .zfb-nav .zfb-nav-inner' => 'padding-inline: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 3: ENLACES DEL MENÚ
		   ===================================================================== */
		$this->start_controls_section(
			'style_nav_links',
			[
				'label' => esc_html__( 'Enlaces del menú', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'nav_links_typography',
				'selector' => '{{WRAPPER}} .zfb-nav .zfb-nav-link, {{WRAPPER}} .zfb-nav button.zfb-nav-mega-trigger',
			]
		);

		$this->add_control(
			'nav_link_color',
			[
				'label'     => esc_html__( 'Color normal', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-nav .zfb-nav-link, {{WRAPPER}} .zfb-nav button.zfb-nav-mega-trigger' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'nav_link_hover_color',
			[
				'label'     => esc_html__( 'Color hover / activo', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-nav' => '--zfb-nav-hover-color: {{VALUE}};',
					'{{WRAPPER}} .zfb-nav .zfb-nav-link:hover, {{WRAPPER}} .zfb-nav .zfb-nav-link:focus-visible, {{WRAPPER}} .zfb-nav button.zfb-nav-mega-trigger:hover, {{WRAPPER}} .zfb-nav button.zfb-nav-mega-trigger[aria-expanded="true"]' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'nav_link_hover_bg',
			[
				'label'     => esc_html__( 'Fondo píldora hover / activo', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-nav .zfb-nav-link:hover, {{WRAPPER}} .zfb-nav .zfb-nav-link:focus-visible, {{WRAPPER}} .zfb-nav button.zfb-nav-mega-trigger:hover, {{WRAPPER}} .zfb-nav button.zfb-nav-mega-trigger[aria-expanded="true"]' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'nav_links_gap',
			[
				'label'      => esc_html__( 'Espacio entre enlaces', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0, 'max' => 4, 'step' => 0.125 ],
					'px'  => [ 'min' => 0, 'max' => 64 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-nav .zfb-nav-list' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'nav_link_padding',
			[
				'label'      => esc_html__( 'Padding de cada enlace', 'zfb-modules' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'rem', 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-nav .zfb-nav-link, {{WRAPPER}} .zfb-nav button.zfb-nav-mega-trigger' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'enable_text_roll',
			[
				'label'        => esc_html__( 'Animación text-roll al hacer hover', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'text_roll_duration',
			[
				'label'      => esc_html__( 'Velocidad de animación (ms)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [
					'ms' => [ 'min' => 100, 'max' => 1200, 'step' => 25 ],
				],
				'default'    => [ 'unit' => 'ms', 'size' => 700 ],
				'condition'  => [ 'enable_text_roll' => 'yes' ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-nav' => '--zfb-nav-roll-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 4: BOTÓN CONTACTO
		   ===================================================================== */
		$this->start_controls_section(
			'style_cta',
			[
				'label' => esc_html__( 'Botón Contacto', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'cta_typography',
				'selector' => '{{WRAPPER}} .zfb-nav .zfb-nav-cta, {{WRAPPER}} .zfb-nav a.zfb-nav-mobile-cta',
			]
		);

		$this->add_control(
			'cta_color',
			[
				'label'     => esc_html__( 'Color de texto', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-nav .zfb-nav-cta, {{WRAPPER}} .zfb-nav a.zfb-nav-mobile-cta' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'cta_bg',
			[
				'label'     => esc_html__( 'Color de fondo', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-nav .zfb-nav-cta, {{WRAPPER}} .zfb-nav .zfb-nav-mobile-cta' => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .zfb-nav .zfb-nav-mobile-cta-icon' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'cta_hover_color',
			[
				'label'     => esc_html__( 'Color de texto (Hover)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-nav .zfb-nav-cta' => '--zfb-cta-hover-color: {{VALUE}};',
					'{{WRAPPER}} .zfb-nav .zfb-nav-cta:hover, {{WRAPPER}} .zfb-nav .zfb-nav-mobile-cta:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'cta_hover_bg',
			[
				'label'     => esc_html__( 'Color de fondo (Hover)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-nav .zfb-nav-cta:hover, {{WRAPPER}} .zfb-nav .zfb-nav-mobile-cta:hover' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'cta_padding',
			[
				'label'      => esc_html__( 'Padding', 'zfb-modules' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'rem', 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-nav .zfb-nav-cta, {{WRAPPER}} .zfb-nav a.zfb-nav-mobile-cta' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'cta_radius',
			[
				'label'      => esc_html__( 'Radio de borde', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'rem' ],
				'range'      => [
					'px'  => [ 'min' => 0, 'max' => 100 ],
					'rem' => [ 'min' => 0, 'max' => 6, 'step' => 0.25 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-nav .zfb-nav-cta, {{WRAPPER}} .zfb-nav a.zfb-nav-mobile-cta' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'cta_roll_duration',
			[
				'label'      => esc_html__( 'Velocidad de animación (ms)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [
					'ms' => [ 'min' => 100, 'max' => 1200, 'step' => 25 ],
				],
				'default'    => [ 'unit' => 'ms', 'size' => 700 ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-nav .zfb-nav-cta' => '--zfb-cta-roll-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 5: MEGA MENÚ
		   ===================================================================== */
		$this->start_controls_section(
			'style_megamenu',
			[
				'label' => esc_html__( 'Mega Menú', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'mega_bg',
			[
				'label'     => esc_html__( 'Fondo del panel', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-nav-mega-card' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'mega_menu_duration',
			[
				'label'      => esc_html__( 'Velocidad de apertura (ms)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [
					'ms' => [ 'min' => 200, 'max' => 1500, 'step' => 50 ],
				],
				'default'    => [ 'unit' => 'ms', 'size' => 700 ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-nav-mega' => '--zfb-mega-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->add_responsive_control(
			'mega_padding',
			[
				'label'      => esc_html__( 'Padding interno', 'zfb-modules' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'rem', 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-nav-mega-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'mega_title_color',
			[
				'label'     => esc_html__( 'Color título columna', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-nav .zfb-nav-mega-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'mega_title_typography',
				'label'    => esc_html__( 'Tipografía título columna', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-nav .zfb-nav-mega-title',
			]
		);

		$this->add_control(
			'mega_desc_color',
			[
				'label'     => esc_html__( 'Color descripción', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-nav .zfb-nav-mega-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'mega_desc_typography',
				'label'    => esc_html__( 'Tipografía descripción', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-nav .zfb-nav-mega-desc',
			]
		);

		$this->add_control(
			'mega_sublink_color',
			[
				'label'     => esc_html__( 'Color subenlaces', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-nav .zfb-nav-mega-sublist a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'mega_sublink_hover_color',
			[
				'label'     => esc_html__( 'Color subenlaces (Hover)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-nav .zfb-nav-mega-sublist a:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 6: MENÚ MÓVIL / TABLET
		   ===================================================================== */
		$this->start_controls_section(
			'style_mobile',
			[
				'label' => esc_html__( 'Menú Móvil / Tablet', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'burger_color',
			[
				'label'     => esc_html__( 'Color icono hamburguesa', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-nav button.zfb-nav-burger' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'drawer_bg',
			[
				'label'     => esc_html__( 'Fondo del cajón móvil', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-nav .zfb-nav-drawer' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'mobile_link_color',
			[
				'label'     => esc_html__( 'Color enlaces móviles', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-nav .zfb-nav-mobile-link, {{WRAPPER}} .zfb-nav button.zfb-nav-mobile-link, {{WRAPPER}} .zfb-nav .zfb-nav-mobile-sublist a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'mobile_links_gap',
			[
				'label'      => esc_html__( 'Espacio entre enlaces móviles', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0, 'max' => 3, 'step' => 0.125 ],
					'px'  => [ 'min' => 0, 'max' => 48 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-nav .zfb-nav-mobile-list, {{WRAPPER}} .zfb-nav .zfb-nav-mobile-sublist' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'mobile_drawer_duration',
			[
				'label'      => esc_html__( 'Velocidad de animación móvil (ms)', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'ms' ],
				'range'      => [
					'ms' => [ 'min' => 150, 'max' => 1200, 'step' => 25 ],
				],
				'default'    => [ 'unit' => 'ms', 'size' => 700 ],
				'selectors'  => [
					'{{WRAPPER}} .zfb-nav' => '--zfb-drawer-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->add_control(
			'mobile_cta_icon_box_size',
			[
				'label'      => esc_html__( 'Tamaño círculo icono Contacto', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'rem' ],
				'range'      => [
					'px'  => [ 'min' => 24, 'max' => 56 ],
					'rem' => [ 'min' => 1.5, 'max' => 3.5, 'step' => 0.125 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-nav .zfb-nav-mobile-cta-icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'mobile_cta_icon_svg_size',
			[
				'label'      => esc_html__( 'Tamaño flecha icono Contacto', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'rem' ],
				'range'      => [
					'px'  => [ 'min' => 10, 'max' => 28 ],
					'rem' => [ 'min' => 0.625, 'max' => 1.75, 'step' => 0.0625 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-nav .zfb-nav-mobile-cta-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Construye el árbol de 3 niveles a partir de un menú de WordPress.
	 *
	 * @param int $menu_id
	 * @return array<int, array<string, mixed>>
	 */
	private function build_menu_tree( int $menu_id ): array {
		if ( $menu_id <= 0 ) {
			return [];
		}

		$items = wp_get_nav_menu_items( $menu_id );
		if ( ! is_array( $items ) || empty( $items ) ) {
			return [];
		}

		$by_parent = [];
		foreach ( $items as $item ) {
			$parent_id                 = (int) $item->menu_item_parent;
			$by_parent[ $parent_id ][] = $item;
		}

		$tree = [];
		foreach ( $by_parent[0] ?? [] as $l1 ) {
			$l1_id       = (int) $l1->ID;
			$l2_children = [];

			foreach ( $by_parent[ $l1_id ] ?? [] as $l2 ) {
				$l2_id       = (int) $l2->ID;
				$l3_children = [];

				foreach ( $by_parent[ $l2_id ] ?? [] as $l3 ) {
					$l3_children[] = [
						'id'     => (int) $l3->ID,
						'title'  => (string) $l3->title,
						'url'    => (string) $l3->url,
						'target' => (string) $l3->target,
					];
				}

				$l2_children[] = [
					'id'          => $l2_id,
					'title'       => (string) $l2->title,
					'url'         => (string) $l2->url,
					'target'      => (string) $l2->target,
					'description' => trim( (string) $l2->description ),
					'children'    => $l3_children,
				];
			}

			$tree[] = [
				'id'       => $l1_id,
				'title'    => (string) $l1->title,
				'url'      => (string) $l1->url,
				'target'   => (string) $l1->target,
				'children' => $l2_children,
			];
		}

		return $tree;
	}

	protected function render(): void {
		$settings    = $this->get_settings_for_display();
		$widget_id   = 'zfb-nav-' . $this->get_id();
		$is_sticky        = 'yes' === ( $settings['sticky_header'] ?? 'yes' );
		$enable_text_roll = 'yes' === ( $settings['enable_text_roll'] ?? 'yes' );
		$show_topbar      = 'yes' === ( $settings['show_topbar'] ?? 'yes' );
		$logo_url         = ! empty( $settings['logo']['url'] ) ? (string) $settings['logo']['url'] : ZFB_MODULES_URL . 'assets/img/logo-zfb.svg';
		$home_href        = ! empty( $settings['logo_url']['url'] ) ? (string) $settings['logo_url']['url'] : home_url( '/' );
		$cta_label        = (string) ( $settings['cta_label'] ?? 'Contacto' );
		$cta_href         = ! empty( $settings['cta_url']['url'] ) ? (string) $settings['cta_url']['url'] : '#';
		$menu_id          = (int) ( $settings['wp_menu'] ?? 0 );
		$menu_tree        = $this->build_menu_tree( $menu_id );
		$header_classes   = 'zfb-module zfb-nav';
		if ( $is_sticky ) {
			$header_classes .= ' is-sticky';
		}
		if ( ! $enable_text_roll ) {
			$header_classes .= ' is-no-roll';
		}
		?>
		<header class="<?php echo esc_attr( $header_classes ); ?>" id="<?php echo esc_attr( $widget_id ); ?>" data-zfb-nav>
			<?php if ( $show_topbar ) : ?>
				<div class="zfb-nav-topbar">
					<div class="zfb-nav-inner">
						<p class="zfb-nav-topbar-text"><?php echo esc_html( (string) ( $settings['topbar_text'] ?? '' ) ); ?></p>
						<div class="zfb-nav-topbar-actions">
							<?php if ( ! empty( $settings['careers_label'] ) ) : ?>
								<a class="zfb-nav-topbar-link" href="<?php echo esc_url( (string) ( $settings['careers_url']['url'] ?? '#' ) ); ?>">
									<?php echo esc_html( (string) $settings['careers_label'] ); ?>
								</a>
							<?php endif; ?>
							<?php if ( 'yes' === ( $settings['show_lang_switcher'] ?? 'yes' ) ) : ?>
								<div class="zfb-nav-lang" aria-label="<?php esc_attr_e( 'Selector de idioma', 'zfb-modules' ); ?>">
									<a href="<?php echo esc_url( (string) ( $settings['lang_es_url']['url'] ?? '#' ) ); ?>" class="is-active">ES</a>
									<span aria-hidden="true">/</span>
									<a href="<?php echo esc_url( (string) ( $settings['lang_en_url']['url'] ?? '#' ) ); ?>">EN</a>
								</div>
							<?php endif; ?>
						</div>
					</div>
				</div>
			<?php endif; ?>

			<div class="zfb-nav-bar">
				<div class="zfb-nav-inner zfb-nav-bar-inner">
					<a class="zfb-nav-logo" href="<?php echo esc_url( $home_href ); ?>" aria-label="<?php esc_attr_e( 'Ir al inicio', 'zfb-modules' ); ?>">
						<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php esc_attr_e( 'Grupo Zona Franca de Bogotá', 'zfb-modules' ); ?>" width="96" height="53" />
					</a>

					<nav class="zfb-nav-desktop" aria-label="<?php esc_attr_e( 'Navegación principal', 'zfb-modules' ); ?>">
						<?php if ( ! empty( $menu_tree ) ) : ?>
							<ul class="zfb-nav-list">
								<?php foreach ( $menu_tree as $item ) : ?>
									<?php $has_mega = ! empty( $item['children'] ); ?>
									<li class="zfb-nav-item <?php echo $has_mega ? 'has-megamenu' : ''; ?>">
										<?php if ( $has_mega ) : ?>
											<button
												type="button"
												class="zfb-nav-link zfb-nav-mega-trigger"
												aria-expanded="false"
												aria-controls="<?php echo esc_attr( $widget_id . '-mega-' . $item['id'] ); ?>"
												data-zfb-mega-trigger
											>
												<span class="zfb-nav-roll" data-text="<?php echo esc_attr( $item['title'] ); ?>">
													<span class="zfb-nav-roll-inner"><?php echo esc_html( $item['title'] ); ?></span>
												</span>
												<svg class="zfb-nav-chevron" width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
													<path d="M4 6L8 10L12 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
												</svg>
											</button>
										<?php else : ?>
											<a
												class="zfb-nav-link"
												href="<?php echo esc_url( $item['url'] ); ?>"
												<?php echo '_blank' === $item['target'] ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
											>
												<span class="zfb-nav-roll" data-text="<?php echo esc_attr( $item['title'] ); ?>">
													<span class="zfb-nav-roll-inner"><?php echo esc_html( $item['title'] ); ?></span>
												</span>
											</a>
										<?php endif; ?>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php elseif ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) : ?>
							<span class="zfb-nav-empty-hint"><?php esc_html_e( 'Selecciona un menú de WordPress en la configuración del widget.', 'zfb-modules' ); ?></span>
						<?php endif; ?>
					</nav>

					<div class="zfb-nav-actions">
						<?php if ( '' !== $cta_label ) : ?>
							<a class="zfb-nav-cta" href="<?php echo esc_url( $cta_href ); ?>">
								<span class="zfb-nav-roll" data-text="<?php echo esc_attr( $cta_label ); ?>">
									<span class="zfb-nav-roll-inner"><?php echo esc_html( $cta_label ); ?></span>
								</span>
							</a>
						<?php endif; ?>

						<button
							type="button"
							class="zfb-nav-burger"
							aria-expanded="false"
							aria-controls="<?php echo esc_attr( $widget_id . '-drawer' ); ?>"
							aria-label="<?php esc_attr_e( 'Abrir menú', 'zfb-modules' ); ?>"
							data-zfb-drawer-toggle
						>
							<span class="zfb-nav-burger-line"></span>
							<span class="zfb-nav-burger-line"></span>
							<span class="zfb-nav-burger-line"></span>
						</button>
					</div>
				</div>

				<!-- Mega Menús Desktop (generados por cada ítem Nivel 1 con hijos) -->
				<?php foreach ( $menu_tree as $item ) : ?>
					<?php if ( empty( $item['children'] ) ) : ?>
						<?php continue; ?>
					<?php endif; ?>
					<div class="zfb-nav-mega" id="<?php echo esc_attr( $widget_id . '-mega-' . $item['id'] ); ?>" aria-hidden="true" data-zfb-mega-panel>
						<div class="zfb-nav-inner">
							<div class="zfb-nav-mega-card">
								<div class="zfb-nav-mega-grid">
									<?php foreach ( $item['children'] as $col ) : ?>
										<div class="zfb-nav-mega-col">
											<a
												class="zfb-nav-mega-title"
												href="<?php echo esc_url( $col['url'] ); ?>"
												<?php echo '_blank' === $col['target'] ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
											>
												<?php echo esc_html( $col['title'] ); ?>
											</a>
											<?php if ( '' !== $col['description'] ) : ?>
												<p class="zfb-nav-mega-desc"><?php echo esc_html( $col['description'] ); ?></p>
											<?php endif; ?>
											<?php if ( ! empty( $col['children'] ) ) : ?>
												<ul class="zfb-nav-mega-sublist">
													<?php foreach ( $col['children'] as $sub ) : ?>
														<li>
															<a
																href="<?php echo esc_url( $sub['url'] ); ?>"
																<?php echo '_blank' === $sub['target'] ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
															>
																<?php echo esc_html( $sub['title'] ); ?>
															</a>
														</li>
													<?php endforeach; ?>
												</ul>
											<?php endif; ?>
										</div>
									<?php endforeach; ?>
								</div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<!-- Drawer Móvil / Tablet Multinivel (3 niveles automáticos desde WordPress Menús) -->
			<div class="zfb-nav-drawer" id="<?php echo esc_attr( $widget_id . '-drawer' ); ?>" aria-hidden="true" data-zfb-drawer>
				<div class="zfb-nav-drawer-body">
					<!-- Nivel 1 -->
					<div class="zfb-nav-panel is-active" data-zfb-panel="root" data-zfb-depth="0">
						<ul class="zfb-nav-mobile-list">
							<?php foreach ( $menu_tree as $item ) : ?>
								<li>
									<?php if ( ! empty( $item['children'] ) ) : ?>
										<button type="button" class="zfb-nav-mobile-link" data-zfb-goto="<?php echo esc_attr( 'l2-' . $item['id'] ); ?>">
											<span><?php echo esc_html( $item['title'] ); ?></span>
											<svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
												<path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
											</svg>
										</button>
									<?php else : ?>
										<a class="zfb-nav-mobile-link" href="<?php echo esc_url( $item['url'] ); ?>">
											<?php echo esc_html( $item['title'] ); ?>
										</a>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>

						<?php if ( '' !== $cta_label ) : ?>
							<a class="zfb-nav-mobile-cta" href="<?php echo esc_url( $cta_href ); ?>">
								<span><?php echo esc_html( $cta_label ); ?></span>
								<span class="zfb-nav-mobile-cta-icon" aria-hidden="true">
									<svg width="14" height="14" viewBox="0 0 16 16" fill="none">
										<path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
									</svg>
								</span>
							</a>
						<?php endif; ?>
					</div>

					<!-- Nivel 2 y Nivel 3 -->
					<?php foreach ( $menu_tree as $item ) : ?>
						<?php if ( empty( $item['children'] ) ) : ?>
							<?php continue; ?>
						<?php endif; ?>
						<div class="zfb-nav-panel" data-zfb-panel="<?php echo esc_attr( 'l2-' . $item['id'] ); ?>" data-zfb-depth="1" aria-hidden="true">
							<button type="button" class="zfb-nav-back" data-zfb-goto="root">
								<svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
									<path d="M10 4L6 8L10 12" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
								<span><?php esc_html_e( 'Volver', 'zfb-modules' ); ?></span>
							</button>

							<h2 class="zfb-nav-mobile-heading"><?php echo esc_html( $item['title'] ); ?></h2>

							<div class="zfb-nav-mobile-units">
								<?php foreach ( $item['children'] as $col ) : ?>
									<?php if ( ! empty( $col['children'] ) ) : ?>
										<button type="button" class="zfb-nav-mobile-unit-item" data-zfb-goto="<?php echo esc_attr( 'l3-' . $col['id'] ); ?>">
											<div class="zfb-nav-mobile-unit-head">
												<strong><?php echo esc_html( $col['title'] ); ?></strong>
												<svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
													<path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
												</svg>
											</div>
											<?php if ( '' !== $col['description'] ) : ?>
												<p><?php echo esc_html( $col['description'] ); ?></p>
											<?php endif; ?>
										</button>
									<?php else : ?>
										<a class="zfb-nav-mobile-unit-item" href="<?php echo esc_url( $col['url'] ); ?>">
											<div class="zfb-nav-mobile-unit-head">
												<strong><?php echo esc_html( $col['title'] ); ?></strong>
											</div>
											<?php if ( '' !== $col['description'] ) : ?>
												<p><?php echo esc_html( $col['description'] ); ?></p>
											<?php endif; ?>
										</a>
									<?php endif; ?>
								<?php endforeach; ?>
							</div>
						</div>

						<?php foreach ( $item['children'] as $col ) : ?>
							<?php if ( empty( $col['children'] ) ) : ?>
								<?php continue; ?>
							<?php endif; ?>
							<div class="zfb-nav-panel" data-zfb-panel="<?php echo esc_attr( 'l3-' . $col['id'] ); ?>" data-zfb-depth="2" aria-hidden="true">
								<button type="button" class="zfb-nav-back" data-zfb-goto="<?php echo esc_attr( 'l2-' . $item['id'] ); ?>">
									<svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
										<path d="M10 4L6 8L10 12" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
									</svg>
									<span><?php esc_html_e( 'Volver', 'zfb-modules' ); ?></span>
								</button>

								<h2 class="zfb-nav-mobile-heading"><?php echo esc_html( $col['title'] ); ?></h2>
								<?php if ( '' !== $col['description'] ) : ?>
									<p class="zfb-nav-mobile-unit-desc"><?php echo esc_html( $col['description'] ); ?></p>
								<?php endif; ?>

								<a class="zfb-nav-mobile-more" href="<?php echo esc_url( $col['url'] ); ?>">
									<span><?php esc_html_e( 'Conozca más', 'zfb-modules' ); ?></span>
									<svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
										<path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
									</svg>
								</a>

								<ul class="zfb-nav-mobile-sublist">
									<?php foreach ( $col['children'] as $sub ) : ?>
										<li>
											<a href="<?php echo esc_url( $sub['url'] ); ?>"><?php echo esc_html( $sub['title'] ); ?></a>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php endforeach; ?>
					<?php endforeach; ?>
				</div>
			</div>
		</header>
		<?php
	}
}
