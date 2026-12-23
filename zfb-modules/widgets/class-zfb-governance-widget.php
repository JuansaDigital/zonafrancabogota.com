<?php
/**
 * Widget Elementor: ZFB Gobierno (Gobierno Corporativo + Documentos y Selector de Informes por año).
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

class ZFB_Governance_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_governance';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Gobierno', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-document-file';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'gobierno', 'corporativo', 'documentos', 'informes', 'pdf', 'zona franca' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-governance' ];
	}

	public function get_script_depends(): array {
		return [ 'zfb-governance' ];
	}

	protected function register_controls(): void {
		/* =====================================================================
		   CONTENIDO 1: COLUMNA IZQUIERDA (ENCABEZADO)
		   ===================================================================== */
		$this->start_controls_section(
			'section_header',
			[
				'label' => esc_html__( 'Encabezado', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'eyebrow',
			[
				'label'       => esc_html__( 'Etiqueta superior (Eyebrow)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'GOBIERNO CORPORATIVO',
				'label_block' => true,
			]
		);

		$this->add_control(
			'heading',
			[
				'label'       => esc_html__( 'Título (soporta <strong> para negrita)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 3,
				'default'     => 'Transparencia y cumplimiento para <strong>construir</strong> relaciones de confianza',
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
				'default'     => 'Grupo ZFB promueve prácticas de gobierno corporativo y facilita el acceso a información institucional y documentos públicos relevantes para sus grupos de interés.',
				'label_block' => true,
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 2: TARJETAS DE DOCUMENTOS (ENLACES DIRECTOS)
		   ===================================================================== */
		$this->start_controls_section(
			'section_docs',
			[
				'label' => esc_html__( 'Tarjetas de documentos (Enlaces)', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$doc_rep = new Repeater();

		$doc_rep->add_control(
			'title',
			[
				'label'       => esc_html__( 'Título', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Relación institucional',
				'label_block' => true,
			]
		);

		$doc_rep->add_control(
			'desc',
			[
				'label'       => esc_html__( 'Descripción (visible en PC)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 3,
				'default'     => '',
				'label_block' => true,
			]
		);

		$doc_rep->add_control(
			'badge',
			[
				'label'   => esc_html__( 'Etiqueta formato', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic' => [ 'active' => true ],
				'default' => 'PDF',
			]
		);

		$doc_rep->add_control(
			'url',
			[
				'label'   => esc_html__( 'Enlace del documento', 'zfb-modules' ),
				'type'    => Controls_Manager::URL,
				'dynamic' => [ 'active' => true ],
				'default' => [ 'url' => '#', 'is_external' => true ],
			]
		);

		$this->add_control(
			'documents',
			[
				'label'       => esc_html__( 'Documentos', 'zfb-modules' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $doc_rep->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => [
					[
						'title' => 'Relación institucional',
						'desc'  => 'Consulte la información institucional disponible sobre el relacionamiento de Grupo ZFB con entidades y actores del entorno empresarial.',
						'badge' => 'PDF',
						'url'   => [ 'url' => '#', 'is_external' => true ],
					],
					[
						'title' => 'Documentos e información pública',
						'desc'  => 'Acceda a los documentos públicos e información corporativa habilitados para consulta.',
						'badge' => 'PDF',
						'url'   => [ 'url' => '#', 'is_external' => true ],
					],
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 3: INFORMES DE GESTIÓN (SELECTOR POR AÑO)
		   ===================================================================== */
		$this->start_controls_section(
			'section_reports',
			[
				'label' => esc_html__( 'Informes de gestión (Selector)', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'show_reports',
			[
				'label'        => esc_html__( 'Mostrar bloque Informes de gestión', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'reports_title',
			[
				'label'       => esc_html__( 'Título del bloque', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Informes de gestión',
				'label_block' => true,
				'condition'   => [ 'show_reports' => 'yes' ],
			]
		);

		$this->add_control(
			'select_label',
			[
				'label'     => esc_html__( 'Etiqueta del selector', 'zfb-modules' ),
				'type'      => Controls_Manager::TEXT,
				'dynamic'   => [ 'active' => true ],
				'default'   => 'Selecciona un año',
				'condition' => [ 'show_reports' => 'yes' ],
			]
		);

		$this->add_control(
			'select_placeholder',
			[
				'label'     => esc_html__( 'Texto inicial del selector', 'zfb-modules' ),
				'type'      => Controls_Manager::TEXT,
				'dynamic'   => [ 'active' => true ],
				'default'   => 'Seleccione una opción',
				'condition' => [ 'show_reports' => 'yes' ],
			]
		);

		$this->add_control(
			'reports_note',
			[
				'label'       => esc_html__( 'Nota inferior', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Informes disponibles hasta 2025.',
				'label_block' => true,
				'condition'   => [ 'show_reports' => 'yes' ],
			]
		);

		$this->add_control(
			'btn_label',
			[
				'label'     => esc_html__( 'Texto del botón', 'zfb-modules' ),
				'type'      => Controls_Manager::TEXT,
				'dynamic'   => [ 'active' => true ],
				'default'   => 'Descargar PDF',
				'condition' => [ 'show_reports' => 'yes' ],
			]
		);

		$rep_years = new Repeater();

		$rep_years->add_control(
			'year_label',
			[
				'label'   => esc_html__( 'Año / Etiqueta', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic' => [ 'active' => true ],
				'default' => '2025',
			]
		);

		$rep_years->add_control(
			'year_url',
			[
				'label'   => esc_html__( 'Enlace del PDF', 'zfb-modules' ),
				'type'    => Controls_Manager::URL,
				'dynamic' => [ 'active' => true ],
				'default' => [ 'url' => '', 'is_external' => true ],
			]
		);

		$this->add_control(
			'reports',
			[
				'label'       => esc_html__( 'Lista de informes por año', 'zfb-modules' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep_years->get_controls(),
				'title_field' => '{{{ year_label }}}',
				'condition'   => [ 'show_reports' => 'yes' ],
				'default'     => [
					[ 'year_label' => '2025', 'year_url' => [ 'url' => '#', 'is_external' => true ] ],
					[ 'year_label' => '2024', 'year_url' => [ 'url' => '#', 'is_external' => true ] ],
					[ 'year_label' => '2023', 'year_url' => [ 'url' => '#', 'is_external' => true ] ],
					[ 'year_label' => '2022', 'year_url' => [ 'url' => '#', 'is_external' => true ] ],
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILOS — 1. SECCIÓN Y MÁRGENES
		   ===================================================================== */
		$this->start_controls_section(
			'style_section',
			[
				'label' => esc_html__( 'Sección y márgenes', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'zfb_res_reference',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Título:</b> Móvil <code>1.75rem</code> (28px) · Tablet <code>2.125rem</code> · Desktop <code>2.5rem</code> · ≥1920px <code>2.625–4rem</code><br>• <b>Informes título:</b> Móvil <code>1.625rem</code> · Desktop <code>2rem</code> · ≥1920px <code>2.125–3.25rem</code><br>• <b>Tarjeta doc.:</b> Título <code>1.125rem</code> (≥1920px <code>1.25–1.75rem</code>) · Desc. <code>0.9375rem</code></div>',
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
					'{{WRAPPER}} .zfb-gov-wrap' => 'padding-inline: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-gov' => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'section_bg_color',
			[
				'label'     => esc_html__( 'Color de fondo de la sección', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-gov' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'heading_color',
			[
				'label'     => esc_html__( 'Color principal (acento global del módulo)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-gov' => '--zfb-gov-accent: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILOS — 2. TEXTOS (COLUMNA IZQUIERDA)
		   ===================================================================== */
		$this->start_controls_section(
			'style_texts_section',
			[
				'label' => esc_html__( 'Textos (Columna izquierda)', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'eyebrow_typography',
				'label'    => esc_html__( 'Tipografía del eyebrow', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-gov-eyebrow',
			]
		);

		$this->add_control(
			'eyebrow_color',
			[
				'label'     => esc_html__( 'Color del eyebrow', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-gov-eyebrow' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'eyebrow_dot_color',
			[
				'label'     => esc_html__( 'Color del punto del eyebrow', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-gov-dot' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'heading_typography',
				'label'     => esc_html__( 'Tipografía del título principal', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-gov-heading',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'title_text_color',
			[
				'label'     => esc_html__( 'Color del título principal', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-gov-heading' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'desc_typography',
				'label'     => esc_html__( 'Tipografía de la descripción', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-gov-desc',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'desc_color',
			[
				'label'     => esc_html__( 'Color de la descripción', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-gov-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILOS — 3. TARJETAS DE DOCUMENTOS
		   ===================================================================== */
		$this->start_controls_section(
			'style_cards_section',
			[
				'label' => esc_html__( 'Tarjetas de documentos', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'enable_card_hover',
			[
				'label'        => esc_html__( 'Activar efecto hover (salto) en tarjetas', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'card_bg_color',
			[
				'label'     => esc_html__( 'Color de fondo de las tarjetas', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-gov a.zfb-gov-doc-card' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'card_border_radius',
			[
				'label'      => esc_html__( 'Radio de borde de tarjetas', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'rem' ],
				'range'      => [
					'px'  => [ 'min' => 0, 'max' => 48 ],
					'rem' => [ 'min' => 0, 'max' => 3, 'step' => 0.1 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-gov a.zfb-gov-doc-card' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'card_title_typography',
				'label'     => esc_html__( 'Tipografía del título de tarjeta', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-gov-doc-title',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'card_title_color',
			[
				'label'     => esc_html__( 'Color del título de tarjeta', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-gov-doc-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'card_desc_typography',
				'label'     => esc_html__( 'Tipografía de descripción de tarjeta', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-gov-doc-desc',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'card_desc_color',
			[
				'label'     => esc_html__( 'Color de descripción de tarjeta', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-gov-doc-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'card_badge_typography',
				'label'     => esc_html__( 'Tipografía de etiqueta (PDF)', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-gov-doc-badge',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'card_badge_color',
			[
				'label'     => esc_html__( 'Color de etiqueta (PDF)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-gov-doc-badge' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'card_icon_bg',
			[
				'label'     => esc_html__( 'Fondo del ícono de descarga', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zfb-gov-doc-icon' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'card_icon_color',
			[
				'label'     => esc_html__( 'Color del ícono de descarga', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-gov-doc-icon' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILOS — 4. INFORMES DE GESTIÓN Y BOTÓN
		   ===================================================================== */
		$this->start_controls_section(
			'style_reports_section',
			[
				'label' => esc_html__( 'Informes de gestión y botón', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'reports_divider_color',
			[
				'label'     => esc_html__( 'Color de línea divisoria', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-gov-reports' => 'border-top-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'reports_title_typography',
				'label'    => esc_html__( 'Tipografía del título de informes', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-gov-reports-title',
			]
		);

		$this->add_control(
			'reports_title_color',
			[
				'label'     => esc_html__( 'Color del título de informes', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-gov-reports-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'select_label_typography',
				'label'     => esc_html__( 'Tipografía de etiqueta y nota', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-gov-select-label, {{WRAPPER}} .zfb-gov-reports-note',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'select_label_color',
			[
				'label'     => esc_html__( 'Color de etiqueta y nota', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-gov-select-label, {{WRAPPER}} .zfb-gov-reports-note' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'select_typography',
				'label'    => esc_html__( 'Tipografía del selector de año', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-gov-select',
			]
		);

		$this->add_control(
			'select_text_color',
			[
				'label'     => esc_html__( 'Color del texto del selector', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-gov-select' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'select_border_color',
			[
				'label'     => esc_html__( 'Color de línea inferior del selector', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-gov-select' => 'border-bottom-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'btn_typography',
				'label'     => esc_html__( 'Tipografía del botón', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-gov a.zfb-gov-btn',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'btn_bg_color',
			[
				'label'     => esc_html__( 'Color de fondo del botón', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-gov a.zfb-gov-btn' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_text_color',
			[
				'label'     => esc_html__( 'Color de texto del botón', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-gov a.zfb-gov-btn' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_arrow_bg',
			[
				'label'     => esc_html__( 'Fondo del círculo de flecha', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-gov-btn-icon' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_arrow_color',
			[
				'label'     => esc_html__( 'Color de la flecha', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-gov-btn-icon' => 'color: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-gov a.zfb-gov-btn' => '--zfb-btn-roll-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings       = $this->get_settings_for_display();
		$eyebrow        = (string) ( $settings['eyebrow'] ?? '' );
		$heading        = (string) ( $settings['heading'] ?? '' );
		$heading_tag    = in_array( (string) ( $settings['heading_tag'] ?? 'h2' ), [ 'h1', 'h2', 'h3' ], true ) ? (string) $settings['heading_tag'] : 'h2';
		$description    = (string) ( $settings['description'] ?? '' );
		$documents      = is_array( $settings['documents'] ?? null ) ? $settings['documents'] : [];
		$show_reports   = 'yes' === ( $settings['show_reports'] ?? 'yes' );
		$reports        = is_array( $settings['reports'] ?? null ) ? $settings['reports'] : [];
		$reports_title  = (string) ( $settings['reports_title'] ?? '' );
		$select_label   = (string) ( $settings['select_label'] ?? '' );
		$select_ph      = (string) ( $settings['select_placeholder'] ?? 'Seleccione una opción' );
		$reports_note   = (string) ( $settings['reports_note'] ?? '' );
		$btn_label      = (string) ( $settings['btn_label'] ?? 'Descargar PDF' );
		$enable_roll    = 'yes' === ( $settings['enable_btn_roll'] ?? 'yes' );
		$enable_roll_mb = 'yes' === ( $settings['enable_btn_roll_mobile'] ?? '' );
		$enable_hover   = 'yes' === ( $settings['enable_card_hover'] ?? '' );

		$allowed_html = [
			'strong' => [],
			'b'      => [],
			'br'     => [],
			'span'   => [ 'class' => [] ],
		];

		$root_classes = 'zfb-module zfb-gov';
		if ( $enable_hover ) {
			$root_classes .= ' has-card-hover';
		}
		if ( ! $enable_roll ) {
			$root_classes .= ' is-no-roll';
		}
		if ( ! $enable_roll_mb ) {
			$root_classes .= ' is-no-roll-mobile';
		}
		?>
		<section class="<?php echo esc_attr( $root_classes ); ?>" data-zfb-governance>
			<div class="zfb-gov-wrap">
				<div class="zfb-gov-grid">
					<!-- Columna izquierda -->
					<div class="zfb-gov-left">
						<?php if ( '' !== $eyebrow ) : ?>
							<div class="zfb-gov-eyebrow">
								<span class="zfb-gov-dot" aria-hidden="true"></span>
								<span><?php echo esc_html( $eyebrow ); ?></span>
							</div>
						<?php endif; ?>

						<?php if ( '' !== $heading ) : ?>
							<<?php echo esc_html( $heading_tag ); ?> class="zfb-gov-heading">
								<?php echo wp_kses( $heading, $allowed_html ); ?>
							</<?php echo esc_html( $heading_tag ); ?>>
						<?php endif; ?>

						<?php if ( '' !== $description ) : ?>
							<p class="zfb-gov-desc"><?php echo esc_html( $description ); ?></p>
						<?php endif; ?>
					</div>

					<!-- Columna derecha -->
					<div class="zfb-gov-right">
						<?php if ( ! empty( $documents ) ) : ?>
							<div class="zfb-gov-docs">
								<?php foreach ( $documents as $doc ) : ?>
									<?php
									$d_title  = (string) ( $doc['title'] ?? '' );
									$d_desc   = (string) ( $doc['desc'] ?? '' );
									$d_badge  = (string) ( $doc['badge'] ?? 'PDF' );
									$d_url    = ! empty( $doc['url']['url'] ) ? (string) $doc['url']['url'] : '#';
									$d_target = ! empty( $doc['url']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
									?>
									<a class="zfb-gov-doc-card" href="<?php echo esc_url( $d_url ); ?>"<?php echo $d_target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
										<div class="zfb-gov-doc-info">
											<h3 class="zfb-gov-doc-title"><?php echo esc_html( $d_title ); ?></h3>
											<?php if ( '' !== $d_desc ) : ?>
												<p class="zfb-gov-doc-desc"><?php echo esc_html( $d_desc ); ?></p>
											<?php endif; ?>
										</div>
										<div class="zfb-gov-doc-action">
											<?php if ( '' !== $d_badge ) : ?>
												<span class="zfb-gov-doc-badge"><?php echo esc_html( $d_badge ); ?></span>
											<?php endif; ?>
											<span class="zfb-gov-doc-icon" aria-hidden="true">
												<svg width="20" height="20" viewBox="0 0 24 24" fill="none">
													<path d="M12 4V15M12 15L7.5 10.5M12 15L16.5 10.5M5 19H19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
												</svg>
											</span>
										</div>
									</a>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>

						<?php if ( $show_reports ) : ?>
							<div class="zfb-gov-reports">
								<?php if ( '' !== $reports_title ) : ?>
									<h3 class="zfb-gov-reports-title"><?php echo esc_html( $reports_title ); ?></h3>
								<?php endif; ?>

								<div class="zfb-gov-reports-row">
									<div class="zfb-gov-select-col">
										<?php if ( '' !== $select_label ) : ?>
											<label class="zfb-gov-select-label"><?php echo esc_html( $select_label ); ?></label>
										<?php endif; ?>
										<div class="zfb-gov-select-wrap">
											<select class="zfb-gov-select" data-gov-select>
												<option value=""><?php echo esc_html( $select_ph ); ?></option>
												<?php foreach ( $reports as $r ) : ?>
													<?php
													$y_lbl = (string) ( $r['year_label'] ?? '' );
													$y_url = ! empty( $r['year_url']['url'] ) ? (string) $r['year_url']['url'] : '';
													if ( '' === $y_lbl ) {
														continue;
													}
													?>
													<option value="<?php echo esc_url( $y_url ); ?>"><?php echo esc_html( $y_lbl ); ?></option>
												<?php endforeach; ?>
											</select>
										</div>
										<?php if ( '' !== $reports_note ) : ?>
											<p class="zfb-gov-reports-note"><?php echo esc_html( $reports_note ); ?></p>
										<?php endif; ?>
									</div>

									<a
										class="zfb-gov-btn is-disabled"
										href="#"
										target="_blank"
										rel="noopener noreferrer"
										aria-disabled="true"
										data-gov-btn
									>
										<span class="zfb-gov-btn-roll" data-text="<?php echo esc_attr( $btn_label ); ?>">
											<span class="zfb-gov-btn-roll-inner"><?php echo esc_html( $btn_label ); ?></span>
										</span>
										<span class="zfb-gov-btn-icon" aria-hidden="true">
											<svg width="16" height="16" viewBox="0 0 16 16" fill="none">
												<path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
											</svg>
										</span>
									</a>
								</div>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>
		<?php
	}
}
