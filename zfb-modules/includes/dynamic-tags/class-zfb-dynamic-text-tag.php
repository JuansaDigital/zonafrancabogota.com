<?php
/**
 * Elementor Dynamic Tag: ZFB Campo de Texto / Número / Fecha / Select.
 *
 * @package ZFB_Modules
 */

declare(strict_types=1);

namespace ZFB_Modules\Dynamic_Tags;

use Elementor\Controls_Manager;
use Elementor\Core\DynamicTags\Tag;
use Elementor\Modules\DynamicTags\Module;
use ZFB_Modules\Content_Types;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Text_Tag extends Tag {

	public function get_name(): string {
		return 'zfb-dynamic-text';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Campo de Texto', 'zfb-modules' );
	}

	public function get_group(): string {
		return 'zfb-dynamic-fields';
	}

	public function get_categories(): array {
		return [
			Module::TEXT_CATEGORY,
			Module::NUMBER_CATEGORY,
			Module::POST_META_CATEGORY,
		];
	}

	protected function register_controls(): void {
		$this->add_control(
			'field_key',
			[
				'label'   => esc_html__( 'Campo ZFB', 'zfb-modules' ),
				'type'    => Controls_Manager::SELECT,
				'options' => Content_Types::get_all_fields_options( [ 'text', 'textarea', 'wysiwyg', 'number', 'date', 'select', 'checkbox', 'relation', 'repeater' ] ),
				'default' => '',
			]
		);

		$this->add_control(
			'custom_key',
			[
				'label'       => esc_html__( 'O clave meta manual (opcional)', 'zfb-modules' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => 'zfb_mi_campo',
			]
		);
	}

	public function render(): void {
		$key = trim( (string) $this->get_settings( 'custom_key' ) );
		if ( '' === $key ) {
			$key = trim( (string) $this->get_settings( 'field_key' ) );
		}
		if ( '' === $key ) {
			return;
		}
		$value = get_post_meta( get_the_ID(), sanitize_key( $key ), true );
		$type  = Content_Types::get_field_type( $key );
		if ( is_numeric( $value ) && 'relation' === $type ) {
			echo esc_html( get_the_title( absint( $value ) ) );
			return;
		}
		if ( 'repeater' === $type && is_string( $value ) ) {
			$items = json_decode( $value, true );
			if ( is_array( $items ) && ! empty( $items ) ) {
				echo '<ul class="zfb-repeater-list">';
				foreach ( $items as $it ) {
					$lbl = esc_html( (string) ( $it['label'] ?? '' ) );
					$val = esc_html( (string) ( $it['value'] ?? '' ) );
					echo '<li>' . ( '' !== $lbl && '' !== $val ? '<strong>' . $lbl . ':</strong> ' . $val : $lbl . $val ) . '</li>';
				}
				echo '</ul>';
			}
			return;
		}
		if ( is_scalar( $value ) ) {
			echo wp_kses_post( (string) $value );
		}
	}
}
