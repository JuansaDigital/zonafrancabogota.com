<?php
/**
 * Elementor Dynamic Tag: ZFB Opción Global del Sitio.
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

class Option_Tag extends Tag {

	public function get_name(): string {
		return 'zfb-dynamic-option';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Opción Global', 'zfb-modules' );
	}

	public function get_group(): string {
		return 'zfb-dynamic-fields';
	}

	public function get_categories(): array {
		return [
			Module::TEXT_CATEGORY,
			Module::URL_CATEGORY,
			Module::POST_META_CATEGORY,
		];
	}

	protected function register_controls(): void {
		$this->add_control(
			'option_key',
			[
				'label'   => esc_html__( 'Opción Global ZFB', 'zfb-modules' ),
				'type'    => Controls_Manager::SELECT,
				'options' => Content_Types::get_global_options_select(),
				'default' => '',
			]
		);
	}

	public function render(): void {
		$key = trim( (string) $this->get_settings( 'option_key' ) );
		if ( '' === $key ) {
			return;
		}
		$options = Content_Types::get_global_options();
		if ( isset( $options[ $key ]['value'] ) ) {
			echo wp_kses_post( (string) $options[ $key ]['value'] );
		}
	}
}
