<?php
/**
 * Widget Elementor: ZFB Áreas de práctica.
 *
 * Grid editorial de 3 columnas en PC (2 en tablet, 1 en móvil) donde el bloque
 * introductorio ocupa la primera celda y las áreas de práctica se gestionan vía Repeater
 * con espacio de fotografía (placeholder redondeado hasta subir foto), enlace opcional,
 * etiquetas dinámicas y pestaña Estilo completa.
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

final class ZFB_Practice_Areas_Widget extends Widget_Base {

	public function get_name(): string {
		return 'zfb_practice_areas';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Áreas de práctica', 'zfb-modules' );
	}

	public function get_icon(): string {
		return 'eicon-gallery-grid';
	}

	public function get_categories(): array {
		return [ 'zfb-modules' ];
	}

	public function get_keywords(): array {
		return [ 'zfb', 'areas', 'practica', 'consultoria', 'servicios', 'grid', 'tarjetas' ];
	}

	public function get_style_depends(): array {
		return [ 'zfb-tokens', 'zfb-practice-areas' ];
	}

	protected function register_controls(): void {
		/* =====================================================================
		   CONTENIDO 1: BLOQUE INTRODUCTORIO (CELDA 1)
		   ===================================================================== */
		$this->start_controls_section(
			'intro_section',
			[
				'label' => esc_html__( 'Encabezado introductorio', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'eyebrow',
			[
				'label'       => esc_html__( 'Eyebrow', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'EXPERIENCIA APLICADA AL NEGOCIO',
				'label_block' => true,
			]
		);

		$this->add_control(
			'heading',
			[
				'label'   => esc_html__( 'Título (soporta <strong>)', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXTAREA,
				'dynamic' => [ 'active' => true ],
				'rows'    => 2,
				'default' => "Conozca las\náreas de práctica",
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
			'intro_desc',
			[
				'label'   => esc_html__( 'Descripción introductoria', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXTAREA,
				'dynamic' => [ 'active' => true ],
				'rows'    => 5,
				'default' => 'Equipo especializado que acompaña a empresas, integrando experiencia empresarial, conocimiento jurídico y regulatorio, comercio exterior y gestión operativa. Articula conocimientos para identificar oportunidades, anticipar riesgos, asegurar cumplimiento normativo y convertir las estrategias en soluciones concretas y viables.',
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   CONTENIDO 2: ÁREAS DE PRÁCTICA (REPEATER)
		   ===================================================================== */
		$this->start_controls_section(
			'areas_section',
			[
				'label' => esc_html__( 'Áreas de práctica', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'image',
			[
				'label'       => esc_html__( 'Fotografía (pendiente / opcional)', 'zfb-modules' ),
				'type'        => Controls_Manager::MEDIA,
				'dynamic'     => [ 'active' => true ],
				'default'     => [ 'url' => '' ],
				'description' => esc_html__( 'Si queda vacía, muestra el recuadro gris redondeado del diseño.', 'zfb-modules' ),
			]
		);

		$repeater->add_control(
			'title',
			[
				'label'       => esc_html__( 'Título del área', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'default'     => 'Legal y compliance',
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'description',
			[
				'label'   => esc_html__( 'Descripción', 'zfb-modules' ),
				'type'    => Controls_Manager::TEXTAREA,
				'dynamic' => [ 'active' => true ],
				'rows'    => 4,
				'default' => '',
			]
		);

		$repeater->add_control(
			'link',
			[
				'label'       => esc_html__( 'Enlace (opcional)', 'zfb-modules' ),
				'type'        => Controls_Manager::URL,
				'dynamic'     => [ 'active' => true ],
				'default'     => [ 'url' => '' ],
				'placeholder' => 'https://...',
			]
		);

		$this->add_control(
			'items',
			[
				'label'       => esc_html__( 'Tarjetas de áreas', 'zfb-modules' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => [
					[
						'title'       => 'Legal y compliance',
						'description' => 'Asesoría en gestión jurídica y regulatoria. Acompañamiento en asuntos comerciales, societarios, contractuales y de cumplimiento normativo e identificación y gestión de riesgos legales.',
					],
					[
						'title'       => 'Régimen de zonas francas',
						'description' => 'Acompañamiento integral en el desarrollo de proyectos de zonas francas, desde su estructuración, declaratoria e instalación. Soporte en la implementación de procesos de comercio exterior, gestión aduanera, cumplimiento de obligaciones y optimización del régimen, garantizando todo el ciclo de operación.',
					],
					[
						'title'       => 'Internacionalización y expansión',
						'description' => 'Identificación de oportunidades en expansión internacional (análisis de mercados, acuerdos comerciales, preferencias arancelarias y condiciones de acceso). Definición de estrategias de entrada, aliados y estructuración de negocios para impulsar crecimiento internacional.',
					],
					[
						'title'       => 'Comercio exterior y aduanas',
						'description' => 'Optimización de operaciones mediante asesoría especializada en legislación aduanera, operaciones de importación y exportación, instrumentos de promoción y facilitación, procedimientos, valoración, clasificación arancelaria y gestión de riesgos asociados a las operaciones internacionales.',
					],
					[
						'title'       => 'Tributario y cambiario',
						'description' => 'Asesoría especializada en materia tributaria y cambiaria, con énfasis en el régimen fiscal de zonas francas, planeación tributaria, análisis de beneficios e incentivos fiscales, cumplimiento de obligaciones tributarias y regulación cambiaria aplicable a las operaciones de comercio exterior.',
					],
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 1: SECCIÓN Y GRID
		   ===================================================================== */
		$this->start_controls_section(
			'style_section',
			[
				'label' => esc_html__( 'Sección, márgenes y grid', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'zfb_res_reference',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div style="font-size:11px;line-height:1.5;background:#f4f7f5;border-left:3px solid #006937;padding:8px 10px;border-radius:4px;color:#1f2937;"><strong>Medidas por defecto (referencia):</strong><br>• <b>Grid:</b> Móvil <code>1 col</code> · Tablet <code>2 cols</code> · Desktop y ≥1920px <code>3 cols</code><br>• <b>Título intro:</b> Móvil <code>1.75rem</code> (28px) · Tablet <code>2.125rem</code> (34px) · Desktop <code>2.5rem</code> (40px) · ≥1920px <code>2.625–4rem</code><br>• <b>Título tarjeta:</b> Móvil <code>1.5rem</code> (24px) · Desktop <code>1.375rem</code> (22px) · ≥1920px <code>1.5–2.25rem</code><br>• <b>Desc. tarjeta:</b> <code>0.9375rem</code> (15px) · ≥1920px <code>1–1.4rem</code> · <b>Foto:</b> <code>4 / 3</code></div>',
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
					'{{WRAPPER}} .zfb-pa-wrap' => 'padding-inline: {{VALUE}};',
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
					'{{WRAPPER}} .zfb-pa' => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'section_bg',
			[
				'label'     => esc_html__( 'Color de fondo de la sección', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-pa' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'grid_col_gap',
			[
				'label'      => esc_html__( 'Espacio horizontal entre columnas', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0.75, 'max' => 6, 'step' => 0.25 ],
					'px'  => [ 'min' => 12, 'max' => 96, 'step' => 4 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-pa-grid' => 'column-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'grid_row_gap',
			[
				'label'      => esc_html__( 'Espacio vertical entre filas', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 1, 'max' => 8, 'step' => 0.25 ],
					'px'  => [ 'min' => 16, 'max' => 128, 'step' => 4 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-pa-grid' => 'row-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 2: ENCABEZADO INTRODUCTORIO
		   ===================================================================== */
		$this->start_controls_section(
			'style_intro_section',
			[
				'label' => esc_html__( 'Encabezado introductorio', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'eyebrow_typography',
				'label'    => esc_html__( 'Tipografía del eyebrow', 'zfb-modules' ),
				'selector' => '{{WRAPPER}} .zfb-pa-eyebrow',
			]
		);

		$this->add_control(
			'eyebrow_color',
			[
				'label'     => esc_html__( 'Color del eyebrow', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-pa-eyebrow' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'eyebrow_dot_color',
			[
				'label'     => esc_html__( 'Color del punto del eyebrow', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-pa-dot' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'heading_typography',
				'label'     => esc_html__( 'Tipografía del título principal', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-pa-heading',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'heading_color',
			[
				'label'     => esc_html__( 'Color del título principal', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-pa-heading' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'intro_desc_typography',
				'label'     => esc_html__( 'Tipografía de descripción intro', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-pa-intro-desc',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'intro_desc_color',
			[
				'label'     => esc_html__( 'Color de descripción intro', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-pa-intro-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================================
		   ESTILO 3: TARJETAS E IMÁGENES
		   ===================================================================== */
		$this->start_controls_section(
			'style_cards_section',
			[
				'label' => esc_html__( 'Tarjetas e imágenes', 'zfb-modules' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'image_ratio',
			[
				'label'     => esc_html__( 'Proporción de las fotos', 'zfb-modules' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '4 / 3',
				'options'   => [
					'4 / 3'   => '4 : 3 (Diseño original)',
					'16 / 10' => '16 : 10 (Panorámica)',
					'3 / 2'   => '3 : 2 (Editorial)',
					'1 / 1'   => '1 : 1 (Cuadrada)',
				],
				'selectors' => [
					'{{WRAPPER}} .zfb-pa-media' => 'aspect-ratio: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'image_radius',
			[
				'label'      => esc_html__( 'Radio de esquinas de fotos', 'zfb-modules' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'rem', 'px' ],
				'range'      => [
					'rem' => [ 'min' => 0, 'max' => 3.5, 'step' => 0.125 ],
					'px'  => [ 'min' => 0, 'max' => 56 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zfb-pa-media' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'placeholder_color',
			[
				'label'     => esc_html__( 'Color del recuadro sin foto', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-pa-media' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'enable_img_hover',
			[
				'label'        => esc_html__( 'Activar zoom suave al pasar el mouse', 'zfb-modules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'card_title_typography',
				'label'     => esc_html__( 'Tipografía título de tarjeta', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-pa-card-title',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'card_title_color',
			[
				'label'     => esc_html__( 'Color título de tarjeta', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-pa-card-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'card_desc_typography',
				'label'     => esc_html__( 'Tipografía descripción de tarjeta', 'zfb-modules' ),
				'selector'  => '{{WRAPPER}} .zfb-pa-card-desc',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'card_desc_color',
			[
				'label'     => esc_html__( 'Color descripción de tarjeta', 'zfb-modules' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zfb-pa-card-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings    = $this->get_settings_for_display();
		$eyebrow     = (string) ( $settings['eyebrow'] ?? '' );
		$heading     = (string) ( $settings['heading'] ?? '' );
		$heading_tag = in_array( (string) ( $settings['heading_tag'] ?? 'h2' ), [ 'h1', 'h2', 'h3' ], true ) ? (string) $settings['heading_tag'] : 'h2';
		$intro_desc  = (string) ( $settings['intro_desc'] ?? '' );
		$items       = is_array( $settings['items'] ?? null ) ? $settings['items'] : [];
		$img_hover   = 'yes' === ( $settings['enable_img_hover'] ?? '' );

		$allowed_html = [
			'strong' => [],
			'b'      => [],
			'br'     => [],
			'span'   => [ 'class' => [] ],
		];

		$root_classes = 'zfb-module zfb-pa';
		if ( $img_hover ) {
			$root_classes .= ' has-img-hover';
		}
		?>
		<section class="<?php echo esc_attr( $root_classes ); ?>">
			<div class="zfb-pa-wrap">
				<div class="zfb-pa-grid">
					<div class="zfb-pa-intro">
						<?php if ( '' !== trim( $eyebrow ) ) : ?>
							<div class="zfb-pa-eyebrow">
								<span class="zfb-pa-dot" aria-hidden="true"></span>
								<span><?php echo esc_html( $eyebrow ); ?></span>
							</div>
						<?php endif; ?>

						<?php if ( '' !== trim( $heading ) ) : ?>
							<<?php echo esc_html( $heading_tag ); ?> class="zfb-pa-heading"><?php echo wp_kses( nl2br( $heading ), $allowed_html ); ?></<?php echo esc_html( $heading_tag ); ?>>
						<?php endif; ?>

						<?php if ( '' !== trim( $intro_desc ) ) : ?>
							<p class="zfb-pa-intro-desc"><?php echo nl2br( esc_html( $intro_desc ) ); ?></p>
						<?php endif; ?>
					</div>

					<?php foreach ( $items as $item ) : ?>
						<?php
						$img_url     = is_array( $item['image'] ?? null ) ? (string) ( $item['image']['url'] ?? '' ) : '';
						$card_title  = (string) ( $item['title'] ?? '' );
						$card_desc   = (string) ( $item['description'] ?? '' );
						$link_url    = is_array( $item['link'] ?? null ) ? (string) ( $item['link']['url'] ?? '' ) : '';
						$is_external = ! empty( $item['link']['is_external'] );
						$nofollow    = ! empty( $item['link']['nofollow'] );
						$has_link    = '' !== trim( $link_url );

						$rel_parts = [];
						if ( $is_external ) {
							$rel_parts[] = 'noopener';
							$rel_parts[] = 'noreferrer';
						}
						if ( $nofollow ) {
							$rel_parts[] = 'nofollow';
						}
						?>
						<article class="zfb-pa-card">
							<?php if ( $has_link ) : ?>
								<a
									class="zfb-pa-card-link"
									href="<?php echo esc_url( $link_url ); ?>"
									<?php echo $is_external ? 'target="_blank"' : ''; ?>
									<?php echo ! empty( $rel_parts ) ? 'rel="' . esc_attr( implode( ' ', $rel_parts ) ) . '"' : ''; ?>
								>
							<?php endif; ?>

							<div class="zfb-pa-media">
								<?php if ( '' !== trim( $img_url ) ) : ?>
									<img
										class="zfb-pa-img"
										src="<?php echo esc_url( $img_url ); ?>"
										alt="<?php echo esc_attr( $card_title ); ?>"
										loading="lazy"
										decoding="async"
									/>
								<?php endif; ?>
							</div>

							<?php if ( '' !== trim( $card_title ) ) : ?>
								<h3 class="zfb-pa-card-title"><?php echo esc_html( $card_title ); ?></h3>
							<?php endif; ?>

							<?php if ( '' !== trim( $card_desc ) ) : ?>
								<p class="zfb-pa-card-desc"><?php echo nl2br( esc_html( $card_desc ) ); ?></p>
							<?php endif; ?>

							<?php if ( $has_link ) : ?>
								</a>
							<?php endif; ?>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	}
}
