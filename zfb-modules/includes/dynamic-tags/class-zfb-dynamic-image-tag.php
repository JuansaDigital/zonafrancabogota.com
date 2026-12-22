<?php
/**
 * Elementor Dynamic Tag: ZFB Campo de Imagen.
 *
 * @package ZFB_Modules
 */

declare(strict_types=1);

namespace ZFB_Modules\Dynamic_Tags;

use Elementor\Controls_Manager;
use Elementor\Core\DynamicTags\Data_Tag;
use Elementor\Modules\DynamicTags\Module;
use ZFB_Modules\Content_Types;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Image_Tag extends Data_Tag {

	public function get_name(): string {
		return 'zfb-dynamic-image';
	}

	public function get_title(): string {
		return esc_html__( 'ZFB Campo de Imagen', 'zfb-modules' );
	}

	public function get_group(): string {
		return 'zfb-dynamic-fields';
	}

	public function get_categories(): array {
		return [ Module::IMAGE_CATEGORY ];
	}

	protected function register_controls(): void {
		$this->add_control(
			'field_key',
			[
				'label'   => esc_html__( 'Campo de Imagen ZFB', 'zfb-modules' ),
				'type'    => Controls_Manager::SELECT,
				'options' => Content_Types::get_all_fields_options( [ 'image' ] ),
				'default' => '',
			]
		);
	}

	/**
	 * @param array<string, mixed> $options
	 * @return array<string, mixed>
	 */
	public function get_value( array $options = [] ): array {
		$key = trim( (string) $this->get_settings( 'field_key' ) );
		if ( '' === $key ) {
			return [];
		}
		$att_id = absint( get_post_meta( get_the_ID(), sanitize_key( $key ), true ) );
		if ( ! $att_id ) {
			return [];
		}
		$url = wp_get_attachment_image_url( $att_id, 'full' );
		return [
			'id'  => $att_id,
			'url' => $url ? (string) $url : '',
		];
	}
}
