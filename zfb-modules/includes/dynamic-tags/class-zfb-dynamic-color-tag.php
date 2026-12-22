<?php
/**
 * Elementor Dynamic Tag: ZFB Campo de Color.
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

class Color_Tag extends Tag {

	public function get_name(): string {
		return 'zfb-dynamic-color';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Campo de Color', 'zfb-modules' );
	}

	public function get_group(): string {
		return 'zfb-dynamic-fields';
	}

	public function get_categories(): array {
		return [ Module::COLOR_CATEGORY ];
	}

	protected function register_controls(): void {
		$this->add_control(
			'field_key',
			[
				'label'   => esc_html__( 'Campo de Color ZFB', 'zfb-modules' ),
				'type'    => Controls_Manager::SELECT,
				'options' => Content_Types::get_all_fields_options( [ 'color', 'text' ] ),
				'default' => '',
			]
		);
	}

	public function render(): void {
		$key = trim( (string) $this->get_settings( 'field_key' ) );
		if ( '' === $key ) {
			return;
		}
		$value = get_post_meta( get_the_ID(), sanitize_key( $key ), true );
		if ( is_string( $value ) && '' !== $value ) {
			echo esc_attr( $value );
		}
	}
}
