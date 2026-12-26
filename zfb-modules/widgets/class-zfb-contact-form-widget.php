<?php
/**
 * Widget Elementor: ZFB Sección Formulario.
 *
 * Tarjeta blanca flotante de contacto sobre fotografía con selector de país de teléfono
 * (banderas SVG), selector configurable "¿Qué desea resolver?", envío AJAX seguro con
 * correo + respaldo en WordPress + Webhook JSON opcional y pestaña Estilo completa.
 *
 * @package ZFB_Modules
 */

declare(strict_types=1);

namespace ZFB_Modules\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;
use ZFB_Modules\Form_Handler;
use ZFB_Modules\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class ZFB_Contact_Form_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_contact_form';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Sección Formulario', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-form-horizontal';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'formulario', 'contacto', 'form', 'solicitud', 'telefono', 'lead' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-contact-form' ];
	}

	public function get_script_depends(): array {
		return [ 'zfb-contact-form' ];
	}

	/**
	 * Lista de países con banderas SVG ligeras inline (sin dependencias externas).
	 *
	 * @return array<int, array<string, string>>
	 */
	private function get_countries(): array {
		return [
			[
				'code' => '+57',
				'name' => 'Colombia',
				'svg'  => '<svg viewBox="0 0 24 16"><rect width="24" height="8" fill="#FCD116"/><rect y="8" width="24" height="4" fill="#003893"/><rect y="12" width="24" height="4" fill="#CE1126"/></svg>',
			],
			[
				'code' => '+1',
				'name' => 'Estados Unidos',
				'svg'  => '<svg viewBox="0 0 24 16"><rect width="24" height="16" fill="#B22234"/><rect y="2" width="24" height="2" fill="#FFF"/><rect y="6" width="24" height="2" fill="#FFF"/><rect y="10" width="24" height="2" fill="#FFF"/><rect y="14" width="24" height="2" fill="#FFF"/><rect width="10" height="9" fill="#3C3B6E"/></svg>',
			],
			[
				'code' => '+52',
				'name' => 'México',
				'svg'  => '<svg viewBox="0 0 24 16"><rect width="8" height="16" fill="#006847"/><rect x="8" width="8" height="16" fill="#FFF"/><rect x="16" width="8" height="16" fill="#CE1126"/><circle cx="12" cy="8" r="2" fill="#8B5A2B"/></svg>',
			],
			[
				'code' => '+507',
				'name' => 'Panamá',
				'svg'  => '<svg viewBox="0 0 24 16"><rect width="12" height="8" fill="#FFF"/><rect x="12" width="12" height="8" fill="#D21034"/><rect y="8" width="12" height="8" fill="#005293"/><rect x="12" y="8" width="12" height="8" fill="#FFF"/></svg>',
			],
			[
				'code' => '+502',
				'name' => 'Guatemala',
				'svg'  => '<svg viewBox="0 0 24 16"><rect width="8" height="16" fill="#4997D0"/><rect x="8" width="8" height="16" fill="#FFF"/><rect x="16" width="8" height="16" fill="#4997D0"/></svg>',
			],
			[
				'code' => '+1876',
				'name' => 'Jamaica',
				'svg'  => '<svg viewBox="0 0 24 16"><rect width="24" height="16" fill="#009B3A"/><polygon points="0,0 10,8 0,16" fill="#000"/><polygon points="24,0 14,8 24,16" fill="#000"/><path d="M0,0 L24,16 M24,0 L0,16" stroke="#FED100" stroke-width="2.2"/></svg>',
			],
			[
				'code' => '+593',
				'name' => 'Ecuador',
				'svg'  => '<svg viewBox="0 0 24 16"><rect width="24" height="8" fill="#FFD100"/><rect y="8" width="24" height="4" fill="#0033A0"/><rect y="12" width="24" height="4" fill="#EF3340"/></svg>',
			],
			[
				'code' => '+51',
				'name' => 'Perú',
				'svg'  => '<svg viewBox="0 0 24 16"><rect width="8" height="16" fill="#D91023"/><rect x="8" width="8" height="16" fill="#FFF"/><rect x="16" width="8" height="16" fill="#D91023"/></svg>',
			],
			[
				'code' => '+56',
				'name' => 'Chile',
				'svg'  => '<svg viewBox="0 0 24 16"><rect width="24" height="8" fill="#FFF"/><rect y="8" width="24" height="8" fill="#D52B1E"/><rect width="8" height="8" fill="#0039A6"/></svg>',
			],
			[
				'code' => '+54',
				'name' => 'Argentina',
				'svg'  => '<svg viewBox="0 0 24 16"><rect width="24" height="5.3" fill="#74ACDF"/><rect y="5.3" width="24" height="5.4" fill="#FFF"/><rect y="10.7" width="24" height="5.3" fill="#74ACDF"/><circle cx="12" cy="8" r="1.7" fill="#F6B40E"/></svg>',
			],
			[
				'code' => '+506',
				'name' => 'Costa Rica',
				'svg'  => '<svg viewBox="0 0 24 16"><rect width="24" height="16" fill="#002B7F"/><rect y="2.6" width="24" height="10.8" fill="#FFF"/><rect y="5.2" width="24" height="5.6" fill="#CE1126"/></svg>',
			],
			[
				'code' => '+34',
				'name' => 'España',
				'svg'  => '<svg viewBox="0 0 24 16"><rect width="24" height="4" fill="#AA151B"/><rect y="4" width="24" height="8" fill="#F1BF00"/><rect y="12" width="24" height="4" fill="#AA151B"/></svg>',
			],
		];
	}

	protected function register_controls(): void {
		/* =====================================================================
		   CONTENIDO 1: COLUMNA IZQUIERDA Y FONDO
		   ===================================================================== */
		$this->start_controls_section(
			'intro_section',
			[
				'label' => esc_html__( 'Fondo y textos (Izquierda)', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'bg_image',
			[
				'label'   => esc_html__( 'Fotografía de fondo', 'zfb-modules' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'default' => Plugin::get_default_media( 'formulario-contacto-bg.webp' ),
			]
		);

		$this->add_control(
			'eyebrow',
			[
				'label'       => esc_html__( 'Eyebrow', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'SIGUIENTE PASO',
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
				'default' => "Consultoría que\nbrinda soluciones que\nbeneficien su negocio",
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
				'label'   => esc_html__( 'Descripción', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXTAREA,
				'dynamic' => [ 'active' => true ],
				'rows'    => 2,
				'default' => 'Déjenos sus datos para que el equipo pueda contactarle.',
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 2: CAMPOS DEL FORMULARIO (TARJETA BLANCA)
		   ===================================================================== */
		$this->start_controls_section(
			'form_fields_section',
			[
				'label' => esc_html__( 'Formulario y campos', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'card_title',
			[
				'label'       => esc_html__( 'Título de la tarjeta (soporta Enter, <br> y <strong>)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => 'Solicite más información',
				'label_block' => true,
			]
		);

		$this->add_control(
			'card_subtitle',
			[
				'label'       => esc_html__( 'Subtítulo de la tarjeta (soporta Enter y <br>)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => 'Un asesor se pondrá en contacto para conocer su solicitud.',
				'label_block' => true,
			]
		);

		$this->add_control(
			'label_name',
			[
				'label'     => esc_html__( 'Etiqueta: Nombre', 'zfb-modules' ),
				'type'      => Controls_Manager::TEXT,
				'dynamic'   => [ 'active' => true ],
				'default'   => 'Nombre',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'ph_name',
			[
				'label'   => esc_html__( 'Placeholder: Nombre', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic' => [ 'active' => true ],
				'default' => 'Tu nombre completo',
			]
		);

		$this->add_control(
			'label_company',
			[
				'label'   => esc_html__( 'Etiqueta: Empresa', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic' => [ 'active' => true ],
				'default' => 'Empresa',
			]
		);

		$this->add_control(
			'ph_company',
			[
				'label'   => esc_html__( 'Placeholder: Empresa', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic' => [ 'active' => true ],
				'default' => 'Nombre de la empresa',
			]
		);

		$this->add_control(
			'label_email',
			[
				'label'   => esc_html__( 'Etiqueta: Correo', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic' => [ 'active' => true ],
				'default' => 'Correo',
			]
		);

		$this->add_control(
			'ph_email',
			[
				'label'   => esc_html__( 'Placeholder: Correo', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic' => [ 'active' => true ],
				'default' => 'ejemplo@correo.com',
			]
		);

		$this->add_control(
			'label_phone',
			[
				'label'   => esc_html__( 'Etiqueta: Teléfono', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic' => [ 'active' => true ],
				'default' => 'Teléfono',
			]
		);

		$this->add_control(
			'ph_phone',
			[
				'label'   => esc_html__( 'Placeholder: Teléfono', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic' => [ 'active' => true ],
				'default' => '000-000-0000',
			]
		);

		$this->add_control(
			'show_topic',
			[
				'label'        => esc_html__( 'Mostrar selector "¿Qué desea resolver?"', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'label_topic',
			[
				'label'     => esc_html__( 'Etiqueta del selector', 'zfb-modules' ),
				'type'      => Controls_Manager::TEXT,
				'dynamic'   => [ 'active' => true ],
				'default'   => '¿Qué desea resolver?',
				'condition' => [ 'show_topic' => 'yes' ],
			]
		);

		$this->add_control(
			'ph_topic',
			[
				'label'     => esc_html__( 'Texto inicial del selector', 'zfb-modules' ),
				'type'      => Controls_Manager::TEXT,
				'dynamic'   => [ 'active' => true ],
				'default'   => 'Seleccione una opción',
				'condition' => [ 'show_topic' => 'yes' ],
			]
		);

		$this->add_control(
			'topic_options',
			[
				'label'       => esc_html__( 'Opciones del selector (una por línea)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 5,
				'default'     => "Legal y compliance\nRégimen de zonas francas\nInternacionalización y expansión\nComercio exterior y aduanas\nTributario y cambiario",
				'description' => esc_html__( 'Escriba una opción por línea. Puede editarlas o agregar nuevas en cualquier momento.', 'zfb-modules' ),
				'condition'   => [ 'show_topic' => 'yes' ],
			]
		);

		$this->add_control(
			'label_message',
			[
				'label'     => esc_html__( 'Etiqueta: Mensaje', 'zfb-modules' ),
				'type'      => Controls_Manager::TEXT,
				'dynamic'   => [ 'active' => true ],
				'default'   => 'Cuéntenos más',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'ph_message',
			[
				'label'       => esc_html__( 'Placeholder: Mensaje', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Describa brevemente lo que necesita.',
				'label_block' => true,
			]
		);

		$this->add_control(
			'btn_label',
			[
				'label'     => esc_html__( 'Texto del botón de envío', 'zfb-modules' ),
				'type'      => Controls_Manager::TEXT,
				'dynamic'   => [ 'active' => true ],
				'default'   => 'Quiero ser contactado',
				'separator' => 'before',
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 3: ENVÍO, CORREO Y WEBHOOK
		   ===================================================================== */
		$this->start_controls_section(
			'delivery_section',
			[
				'label' => esc_html__( 'Envío, correo y Webhook', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'recipient_email',
			[
				'label'       => esc_html__( 'Correo destinatario', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => (string) get_option( 'admin_email' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'email_subject',
			[
				'label'       => esc_html__( 'Asunto del correo', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Nueva solicitud de información — Grupo ZFB',
				'label_block' => true,
			]
		);

		$this->add_control(
			'save_submissions',
			[
				'label'        => esc_html__( 'Guardar respaldo en WordPress (ZFB Modules → Solicitudes)', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'webhook_url',
			[
				'label'       => esc_html__( 'Webhook URL opcional (CRM / Make / Zapier)', 'zfb-modules' ),
				'type'        => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'placeholder' => 'https://hook.make.com/...',
				'default'     => [ 'url' => '' ],
			]
		);

		$this->add_control(
			'success_message',
			[
				'label'       => esc_html__( 'Mensaje de éxito', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'rows'        => 2,
				'default'     => '¡Gracias! Hemos recibido su solicitud y un asesor se pondrá en contacto pronto.',
			]
		);

		$this->add_control(
			'redirect_url',
			[
				'label'       => esc_html__( 'Redirigir tras enviar (opcional)', 'zfb-modules' ),
				'type'        => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'placeholder' => 'https://.../gracias',
				'default'     => [ 'url' => '' ],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 1: MARCO, FOTO Y OVERLAY
		   ===================================================================== */
		$this->start_controls_section(
			'style_frame_section',
			[
				'label' => esc_html__( 'Marco, fotografía y overlay', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'zfb_res_reference',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Título izq.:</b> Móvil <code>1.75rem</code> (28px) · Desktop <code>2.5rem</code> (40px) · ≥1920px <code>2.625–4rem</code><br>• <b>Título tarjeta:</b> Móvil <code>1.625rem</code> (26px) · Desktop <code>2rem</code> (32px) · ≥1920px <code>2.125–3.25rem</code><br>• <b>Inputs:</b> <code>0.9375rem</code> (15px) · ≥1920px <code>1–1.4rem</code> · <b>Botón:</b> <code>0.9375rem</code> / <code>1–1.45rem</code></div>',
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
					'{{WRAPPER}} .zfb-cf-wrap' => 'padding-inline: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-cf' => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'frame_radius',
			[
				'label'      => esc_html__( 'Radio de esquinas del marco', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0, 'max' => 4, 'step' => 0.125 ],
					'px'  => [ 'min' => 0, 'max' => 64 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-cf-frame' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'overlay_color',
			[
				'label'     => esc_html__( 'Color del overlay oscuro (opcional)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cf-overlay' => 'background: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'accent_color',
			[
				'label'     => esc_html__( 'Color principal (Título tarjeta y botón)', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cf' => '--zfb-cf-accent: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 2: TEXTOS IZQUIERDA
		   ===================================================================== */
		$this->start_controls_section(
			'style_intro_section',
			[
				'label' => esc_html__( 'Textos sobre foto (Izquierda)', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'eyebrow_typography',
				'label'    => esc_html__( 'Tipografía del eyebrow', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-cf-eyebrow',
			]
		);

		$this->add_control(
			'eyebrow_color',
			[
				'label'     => esc_html__( 'Color del eyebrow', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cf-eyebrow' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'eyebrow_dot_color',
			[
				'label'     => esc_html__( 'Color del punto del eyebrow', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cf-dot' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'heading_typography',
				'label'     => esc_html__( 'Tipografía del título', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-cf-heading',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'heading_color',
			[
				'label'     => esc_html__( 'Color del título', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cf-heading' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'desc_typography',
				'label'     => esc_html__( 'Tipografía de descripción', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-cf-desc',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'desc_color',
			[
				'label'     => esc_html__( 'Color de descripción', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cf-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 3: TARJETA, INPUTS Y BOTÓN
		   ===================================================================== */
		$this->start_controls_section(
			'style_card_section',
			[
				'label' => esc_html__( 'Tarjeta, campos y botón', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'card_bg',
			[
				'label'     => esc_html__( 'Fondo de la tarjeta', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cf-card' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'card_radius',
			[
				'label'      => esc_html__( 'Radio de esquinas de la tarjeta', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0, 'max' => 3.5, 'step' => 0.125 ],
					'px'  => [ 'min' => 0, 'max' => 56 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-cf-card' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'card_title_typography',
				'label'     => esc_html__( 'Tipografía título de tarjeta', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-cf-card-title',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'card_title_color',
			[
				'label'     => esc_html__( 'Color título de tarjeta', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cf-card-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'card_subtitle_typography',
				'label'    => esc_html__( 'Tipografía subtítulo de tarjeta', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-cf-card-subtitle',
			]
		);

		$this->add_control(
			'card_subtitle_color',
			[
				'label'     => esc_html__( 'Color subtítulo de tarjeta', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cf-card-subtitle' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'btn_typography',
				'label'     => esc_html__( 'Tipografía del botón', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-cf button.zfb-cf-submit',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'btn_bg_color',
			[
				'label'     => esc_html__( 'Color de fondo del botón', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cf button.zfb-cf-submit' => 'background-color: {{VALUE}} !important;',
				],
			]
		);

		$this->add_control(
			'btn_text_color',
			[
				'label'     => esc_html__( 'Color de texto del botón', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cf button.zfb-cf-submit' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_icon_bg',
			[
				'label'     => esc_html__( 'Fondo del círculo de flecha', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cf-btn-icon' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_icon_color',
			[
				'label'     => esc_html__( 'Color de la flecha', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-cf-btn-icon' => 'color: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-cf button.zfb-cf-submit' => '--zfb-btn-roll-duration: {{SIZE}}ms;',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings       = $this->get_settings_for_display();
		$bg_url         = is_array( $settings['bg_image'] ?? null ) ? (string) ( $settings['bg_image']['url'] ?? '' ) : '';
		$eyebrow        = (string) ( $settings['eyebrow'] ?? '' );
		$heading        = (string) ( $settings['heading'] ?? '' );
		$heading_tag    = in_array( (string) ( $settings['heading_tag'] ?? 'h2' ), [ 'h1', 'h2', 'h3' ], true ) ? (string) $settings['heading_tag'] : 'h2';
		$description    = (string) ( $settings['description'] ?? '' );
		$card_title     = (string) ( $settings['card_title'] ?? '' );
		$card_subtitle  = (string) ( $settings['card_subtitle'] ?? '' );
		$show_topic     = 'yes' === ( $settings['show_topic'] ?? 'yes' );
		$topic_raw      = (string) ( $settings['topic_options'] ?? '' );
		$topic_lines    = array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $topic_raw ) ?: [] ) ) );
		$btn_label      = (string) ( $settings['btn_label'] ?? 'Quiero ser contactado' );
		$enable_roll    = 'yes' === ( $settings['enable_btn_roll'] ?? 'yes' );
		$enable_roll_mb = 'yes' === ( $settings['enable_btn_roll_mobile'] ?? '' );
		$countries      = $this->get_countries();
		$first_country  = $countries[0];
		$uid            = 'zfb-cf-' . $this->get_id();
		$post_id        = (int) get_the_ID();

		$allowed_html = [
			'strong' => [],
			'b'      => [],
			'br'     => [],
			'span'   => [ 'class' => [] ],
		];

		$root_classes = 'zfb-module zfb-cf';
		if ( ! $enable_roll ) {
			$root_classes .= ' is-no-roll';
		}
		if ( ! $enable_roll_mb ) {
			$root_classes .= ' is-no-roll-mobile';
		}

		$arrow_svg = '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 8h10"/><path d="M9 4l4 4-4 4"/></svg>';
		$caret_svg = '<svg class="zfb-cf-caret" viewBox="0 0 10 6" fill="currentColor" aria-hidden="true"><path d="M0 0.5L5 5.5L10 0.5H0Z"/></svg>';
		?>
		<section
			class="<?php echo esc_attr( $root_classes ); ?>"
			data-ajax-url="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>"
		>
			<div class="zfb-cf-wrap">
				<div class="zfb-cf-frame">
					<?php if ( '' !== trim( $bg_url ) ) : ?>
						<img
							class="zfb-cf-bg"
							src="<?php echo esc_url( $bg_url ); ?>"
							alt="<?php echo esc_attr( wp_strip_all_tags( $heading ) ); ?>"
							loading="lazy"
							decoding="async"
						/>
					<?php endif; ?>

					<div class="zfb-cf-overlay" aria-hidden="true"></div>

					<div class="zfb-cf-grid">
						<div class="zfb-cf-intro">
							<?php if ( '' !== trim( $eyebrow ) ) : ?>
								<div class="zfb-cf-eyebrow">
									<span class="zfb-cf-dot" aria-hidden="true"></span>
									<span><?php echo esc_html( $eyebrow ); ?></span>
								</div>
							<?php endif; ?>

							<?php if ( '' !== trim( $heading ) ) : ?>
								<<?php echo esc_html( $heading_tag ); ?> class="zfb-cf-heading"><?php echo wp_kses( nl2br( $heading ), $allowed_html ); ?></<?php echo esc_html( $heading_tag ); ?>>
							<?php endif; ?>

							<?php if ( '' !== trim( $description ) ) : ?>
								<p class="zfb-cf-desc"><?php echo nl2br( esc_html( $description ) ); ?></p>
							<?php endif; ?>
						</div>

						<div class="zfb-cf-card">
							<?php if ( '' !== trim( $card_title ) ) : ?>
								<h3 class="zfb-cf-card-title"><?php echo wp_kses( nl2br( $card_title ), $allowed_html ); ?></h3>
							<?php endif; ?>

							<?php if ( '' !== trim( $card_subtitle ) ) : ?>
								<p class="zfb-cf-card-subtitle"><?php echo wp_kses( nl2br( $card_subtitle ), $allowed_html ); ?></p>
							<?php endif; ?>

							<form class="zfb-cf-form" method="post" novalidate>
								<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( Form_Handler::NONCE_NAME ) ); ?>" />
								<input type="hidden" name="form_id" value="<?php echo esc_attr( $this->get_id() ); ?>" />
								<input type="hidden" name="post_id" value="<?php echo esc_attr( (string) $post_id ); ?>" />
								<input type="hidden" name="phone_code" value="<?php echo esc_attr( $first_country['code'] ); ?>" />
								<div class="zfb-cf-hp" aria-hidden="true">
									<input type="text" name="zfb_hp_website" tabindex="-1" autocomplete="off" value="" />
								</div>

								<div class="zfb-cf-row">
									<div class="zfb-cf-field">
										<label class="zfb-cf-label" for="<?php echo esc_attr( $uid ); ?>-name"><?php echo esc_html( (string) ( $settings['label_name'] ?? 'Nombre' ) ); ?></label>
										<input class="zfb-cf-input" id="<?php echo esc_attr( $uid ); ?>-name" type="text" name="name" required placeholder="<?php echo esc_attr( (string) ( $settings['ph_name'] ?? 'Tu nombre completo' ) ); ?>" />
									</div>

									<div class="zfb-cf-field">
										<label class="zfb-cf-label" for="<?php echo esc_attr( $uid ); ?>-company"><?php echo esc_html( (string) ( $settings['label_company'] ?? 'Empresa' ) ); ?></label>
										<input class="zfb-cf-input" id="<?php echo esc_attr( $uid ); ?>-company" type="text" name="company" placeholder="<?php echo esc_attr( (string) ( $settings['ph_company'] ?? 'Nombre de la empresa' ) ); ?>" />
									</div>
								</div>

								<div class="zfb-cf-row">
									<div class="zfb-cf-field">
										<label class="zfb-cf-label" for="<?php echo esc_attr( $uid ); ?>-email"><?php echo esc_html( (string) ( $settings['label_email'] ?? 'Correo' ) ); ?></label>
										<input class="zfb-cf-input" id="<?php echo esc_attr( $uid ); ?>-email" type="email" name="email" required placeholder="<?php echo esc_attr( (string) ( $settings['ph_email'] ?? 'ejemplo@correo.com' ) ); ?>" />
									</div>

									<div class="zfb-cf-field">
										<label class="zfb-cf-label" for="<?php echo esc_attr( $uid ); ?>-phone"><?php echo esc_html( (string) ( $settings['label_phone'] ?? 'Teléfono' ) ); ?></label>
										<div class="zfb-cf-phone-group">
											<div class="zfb-cf-country">
												<button type="button" class="zfb-cf-country-trigger" aria-haspopup="listbox" aria-expanded="false" aria-label="<?php esc_attr_e( 'Seleccionar código de país', 'zfb-modules' ); ?>">
													<span class="zfb-cf-flag"><?php echo $first_country['svg']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
													<span class="zfb-cf-country-code-label"><?php echo esc_html( $first_country['code'] ); ?></span>
													<?php echo $caret_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
												</button>
												<ul class="zfb-cf-country-list" role="listbox">
													<?php foreach ( $countries as $country ) : ?>
														<li>
															<button type="button" class="zfb-cf-country-opt" data-code="<?php echo esc_attr( $country['code'] ); ?>">
																<span class="zfb-cf-flag"><?php echo $country['svg']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
																<span><?php echo esc_html( $country['name'] ); ?></span>
																<span class="zfb-cf-country-opt-code"><?php echo esc_html( $country['code'] ); ?></span>
															</button>
														</li>
													<?php endforeach; ?>
												</ul>
											</div>
											<input class="zfb-cf-input zfb-cf-phone-input" id="<?php echo esc_attr( $uid ); ?>-phone" type="tel" name="phone" placeholder="<?php echo esc_attr( (string) ( $settings['ph_phone'] ?? '000-000-0000' ) ); ?>" />
										</div>
									</div>
								</div>

								<?php if ( $show_topic ) : ?>
									<div class="zfb-cf-field">
										<label class="zfb-cf-label" for="<?php echo esc_attr( $uid ); ?>-topic"><?php echo esc_html( (string) ( $settings['label_topic'] ?? '¿Qué desea resolver?' ) ); ?></label>
										<select class="zfb-cf-select" id="<?php echo esc_attr( $uid ); ?>-topic" name="topic">
											<option value=""><?php echo esc_html( (string) ( $settings['ph_topic'] ?? 'Seleccione una opción' ) ); ?></option>
											<?php foreach ( $topic_lines as $opt ) : ?>
												<option value="<?php echo esc_attr( $opt ); ?>"><?php echo esc_html( $opt ); ?></option>
											<?php endforeach; ?>
										</select>
									</div>
								<?php endif; ?>

								<div class="zfb-cf-field">
									<label class="zfb-cf-label" for="<?php echo esc_attr( $uid ); ?>-message"><?php echo esc_html( (string) ( $settings['label_message'] ?? 'Cuéntenos más' ) ); ?></label>
									<textarea class="zfb-cf-textarea" id="<?php echo esc_attr( $uid ); ?>-message" name="message" rows="2" placeholder="<?php echo esc_attr( (string) ( $settings['ph_message'] ?? 'Describa brevemente lo que necesita.' ) ); ?>"></textarea>
								</div>

								<div class="zfb-cf-actions">
									<button type="submit" class="zfb-cf-submit">
										<span class="zfb-cf-btn-roll" data-text="<?php echo esc_attr( $btn_label ); ?>">
											<span class="zfb-cf-btn-roll-inner"><?php echo esc_html( $btn_label ); ?></span>
										</span>
										<span class="zfb-cf-btn-icon" aria-hidden="true"><?php echo $arrow_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									</button>
								</div>

								<div class="zfb-cf-feedback" role="status" aria-live="polite"></div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</section>
		<?php
	}
}
