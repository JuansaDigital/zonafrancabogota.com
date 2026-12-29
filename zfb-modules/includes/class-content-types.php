<?php
/**
 * Motor de Custom Post Types (CPTs), Taxonomías y Campos Personalizados (Metaboxes)
 * integrado en el panel ZFB Modules.
 *
 * @package ZFB_Modules
 */

declare(strict_types=1);

namespace ZFB_Modules;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Content_Types {

	public const OPTION_CPTS    = 'zfb_modules_cpts';
	public const OPTION_GROUPS  = 'zfb_modules_field_groups';
	public const OPTION_GLOBALS = 'zfb_modules_global_options';
	public const MENU_SLUG      = 'zfb-modules-content';
	public const FLUSH_FLAG     = 'zfb_modules_flush_rewrites';

	public function __construct() {
		add_action( 'init', [ $this, 'register_dynamic_post_types' ], 5 );
		add_filter( 'use_block_editor_for_post_type', [ $this, 'disable_gutenberg_for_cpts' ], 10, 2 );
		add_action( 'add_meta_boxes', [ $this, 'register_meta_boxes' ] );
		add_action( 'save_post', [ $this, 'save_meta_boxes' ], 10, 2 );

		if ( is_admin() ) {
			add_action( 'admin_menu', [ $this, 'register_submenu' ], 20 );
			add_action( 'admin_post_zfb_save_cpt', [ $this, 'handle_save_cpt' ] );
			add_action( 'admin_post_zfb_delete_cpt', [ $this, 'handle_delete_cpt' ] );
			add_action( 'admin_post_zfb_save_field_group', [ $this, 'handle_save_field_group' ] );
			add_action( 'admin_post_zfb_delete_field_group', [ $this, 'handle_delete_field_group' ] );
			add_action( 'admin_post_zfb_save_global_options', [ $this, 'handle_save_global_options' ] );
			add_action( 'admin_post_zfb_export_json', [ $this, 'handle_export_json' ] );
			add_action( 'admin_post_zfb_import_json', [ $this, 'handle_import_json' ] );
			add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_assets' ] );
		}
	}

	/**
	 * @return array<string, array<string, string>>
	 */
	public static function get_global_options(): array {
		$opts = get_option( self::OPTION_GLOBALS, [] );
		return is_array( $opts ) ? $opts : [];
	}

	/**
	 * @return array<string, string>
	 */
	public static function get_global_options_select(): array {
		$out = [ '' => __( '— Seleccionar opción global —', 'zfb-modules' ) ];
		foreach ( self::get_global_options() as $key => $item ) {
			$label       = (string) ( $item['label'] ?? $key );
			$out[ $key ] = sprintf( '%s (%s)', $label, $key );
		}
		return $out;
	}

	/**
	 * @return array<string, array<string, mixed>>
	 */
	public static function get_cpts(): array {
		$cpts = get_option( self::OPTION_CPTS, [] );
		return is_array( $cpts ) ? $cpts : [];
	}

	/**
	 * @return array<string, array<string, mixed>>
	 */
	public static function get_field_groups(): array {
		$groups = get_option( self::OPTION_GROUPS, [] );
		return is_array( $groups ) ? $groups : [];
	}

	/**
	 * Devuelve opciones [meta_key => "Grupo: Etiqueta (slug)"] para los Dynamic Tags de Elementor.
	 *
	 * @param array<int, string> $allowed_types Filtrar por tipo de campo (vacío = todos).
	 * @return array<string, string>
	 */
	public static function get_all_fields_options( array $allowed_types = [] ): array {
		$options = [ '' => __( '— Seleccionar campo ZFB —', 'zfb-modules' ) ];
		foreach ( self::get_field_groups() as $group ) {
			$group_title = (string) ( $group['title'] ?? '' );
			$fields      = is_array( $group['fields'] ?? null ) ? $group['fields'] : [];
			foreach ( $fields as $field ) {
				$key   = (string) ( $field['key'] ?? '' );
				$label = (string) ( $field['label'] ?? $key );
				$type  = (string) ( $field['type'] ?? 'text' );
				if ( '' === $key ) {
					continue;
				}
				if ( ! empty( $allowed_types ) && ! in_array( $type, $allowed_types, true ) ) {
					continue;
				}
				$options[ $key ] = sprintf( '%s: %s (%s)', $group_title, $label, $key );
			}
		}
		return $options;
	}

	/**
	 * Devuelve el tipo de campo registrado para una clave meta dada.
	 */
	public static function get_field_type( string $meta_key ): string {
		$meta_key = sanitize_key( $meta_key );
		foreach ( self::get_field_groups() as $group ) {
			foreach ( (array) ( $group['fields'] ?? [] ) as $field ) {
				if ( ( $field['key'] ?? '' ) === $meta_key ) {
					return (string) ( $field['type'] ?? 'text' );
				}
			}
		}
		return 'text';
	}

	public function register_dynamic_post_types(): void {
		$cpts = self::get_cpts();
		foreach ( $cpts as $slug => $cpt ) {
			$slug = sanitize_key( (string) $slug );
			if ( '' === $slug || post_type_exists( $slug ) ) {
				continue;
			}

			$plural   = (string) ( $cpt['label'] ?? ucfirst( $slug ) );
			$singular = (string) ( $cpt['singular'] ?? $plural );
			$icon     = (string) ( $cpt['icon'] ?? 'dashicons-admin-post' );
			$supports = is_array( $cpt['supports'] ?? null ) && ! empty( $cpt['supports'] )
				? array_values( $cpt['supports'] )
				: [ 'title', 'editor', 'thumbnail', 'excerpt' ];

			$is_public   = array_key_exists( 'is_public', $cpt ) ? ! empty( $cpt['is_public'] ) : true;
			$has_archive = $is_public && ! empty( $cpt['has_archive'] );

			register_post_type(
				$slug,
				[
					'labels'             => [
						'name'          => $plural,
						'singular_name' => $singular,
						'add_new'       => __( 'Añadir nuevo', 'zfb-modules' ),
						'add_new_item'  => sprintf( __( 'Añadir %s', 'zfb-modules' ), $singular ),
						'edit_item'     => sprintf( __( 'Editar %s', 'zfb-modules' ), $singular ),
						'new_item'      => sprintf( __( 'Nuevo %s', 'zfb-modules' ), $singular ),
						'view_item'     => sprintf( __( 'Ver %s', 'zfb-modules' ), $singular ),
						'search_items'  => sprintf( __( 'Buscar %s', 'zfb-modules' ), $plural ),
					],
					'public'             => $is_public,
					'publicly_queryable' => $is_public,
					'show_ui'            => true,
					'show_in_menu'       => true,
					'show_in_rest'       => true,
					'has_archive'        => $has_archive,
					'menu_icon'          => $icon,
					'supports'           => $supports,
					'rewrite'            => $is_public ? [ 'slug' => $slug, 'with_front' => false ] : false,
				]
			);

			$tax_slug  = sanitize_key( (string) ( $cpt['taxonomy_slug'] ?? '' ) );
			$tax_label = trim( (string) ( $cpt['taxonomy_label'] ?? '' ) );
			if ( '' !== $tax_slug && '' !== $tax_label && ! taxonomy_exists( $tax_slug ) ) {
				register_taxonomy(
					$tax_slug,
					[ $slug ],
					[
						'label'             => $tax_label,
						'public'            => $is_public,
						'show_ui'           => true,
						'show_admin_column' => true,
						'hierarchical'      => true,
						'show_in_rest'      => true,
						'rewrite'           => $is_public ? [ 'slug' => $tax_slug ] : false,
					]
				);
			}
		}

		if ( get_transient( self::FLUSH_FLAG ) ) {
			delete_transient( self::FLUSH_FLAG );
			flush_rewrite_rules( false );
		}
	}

	/**
	 * Desactiva Gutenberg en las Entradas (`post`) y en los CPTs creados desde ZFB Modules
	 * para mostrar una vista clásica limpia enfocada en contenido, imagen destacada y metaboxes.
	 */
	public function disable_gutenberg_for_cpts( bool $use_block_editor, string $post_type ): bool {
		if ( 'post' === $post_type ) {
			return false;
		}
		$cpts = self::get_cpts();
		if ( isset( $cpts[ $post_type ] ) ) {
			return false;
		}
		return $use_block_editor;
	}

	public function register_meta_boxes(): void {
		foreach ( self::get_field_groups() as $group_id => $group ) {
			$post_types = is_array( $group['post_types'] ?? null ) ? $group['post_types'] : [];
			$fields     = is_array( $group['fields'] ?? null ) ? $group['fields'] : [];
			if ( empty( $post_types ) || empty( $fields ) ) {
				continue;
			}

			foreach ( $post_types as $pt ) {
				add_meta_box(
					'zfb_fg_' . sanitize_key( (string) $group_id ),
					esc_html( (string) ( $group['title'] ?? __( 'Campos ZFB', 'zfb-modules' ) ) ),
					[ $this, 'render_meta_box' ],
					(string) $pt,
					'normal',
					'high',
					[ 'group' => $group, 'group_id' => $group_id ]
				);
			}
		}
	}

	/**
	 * @param \WP_Post             $post
	 * @param array<string, mixed> $box
	 */
	public function render_meta_box( \WP_Post $post, array $box ): void {
		$group    = is_array( $box['args']['group'] ?? null ) ? $box['args']['group'] : [];
		$group_id = (string) ( $box['args']['group_id'] ?? '' );
		$fields   = is_array( $group['fields'] ?? null ) ? $group['fields'] : [];

		wp_nonce_field( 'zfb_metabox_save_' . $group_id, 'zfb_metabox_nonce_' . $group_id );
		echo '<div class="zfb-metabox-grid" style="display:grid;gap:14px;padding:6px 0;">';

		foreach ( $fields as $field ) {
			$key   = sanitize_key( (string) ( $field['key'] ?? '' ) );
			$label = (string) ( $field['label'] ?? $key );
			$type  = (string) ( $field['type'] ?? 'text' );
			$opts  = (string) ( $field['options'] ?? '' );
			if ( '' === $key ) {
				continue;
			}
			$value = get_post_meta( $post->ID, $key, true );
			$name  = 'zfb_meta[' . esc_attr( $key ) . ']';

			echo '<div class="zfb-metabox-field" style="display:flex;flex-direction:column;gap:6px;">';
			printf(
				'<label for="zfb_f_%1$s" style="font-weight:600;color:#1d2327;">%2$s <code style="font-weight:400;font-size:11px;color:#646970;">%1$s</code></label>',
				esc_attr( $key ),
				esc_html( $label )
			);

			switch ( $type ) {
				case 'textarea':
					printf(
						'<textarea id="zfb_f_%1$s" name="%2$s" rows="4" class="large-text">%3$s</textarea>',
						esc_attr( $key ),
						$name,
						esc_textarea( (string) $value )
					);
					break;

				case 'number':
					printf(
						'<input type="number" step="any" id="zfb_f_%1$s" name="%2$s" value="%3$s" class="regular-text" />',
						esc_attr( $key ),
						$name,
						esc_attr( (string) $value )
					);
					break;

				case 'url':
					printf(
						'<input type="url" id="zfb_f_%1$s" name="%2$s" value="%3$s" class="large-text" placeholder="https://" />',
						esc_attr( $key ),
						$name,
						esc_url( (string) $value )
					);
					break;

				case 'date':
					printf(
						'<input type="date" id="zfb_f_%1$s" name="%2$s" value="%3$s" />',
						esc_attr( $key ),
						$name,
						esc_attr( (string) $value )
					);
					break;

				case 'color':
					printf(
						'<input type="color" id="zfb_f_%1$s" name="%2$s" value="%3$s" style="width:64px;height:36px;padding:2px;" />',
						esc_attr( $key ),
						$name,
						esc_attr( '' !== (string) $value ? (string) $value : '#006937' )
					);
					break;

				case 'checkbox':
					printf(
						'<label><input type="checkbox" id="zfb_f_%1$s" name="%2$s" value="1" %3$s /> %4$s</label>',
						esc_attr( $key ),
						$name,
						checked( '1', (string) $value, false ),
						esc_html__( 'Activado', 'zfb-modules' )
					);
					break;

				case 'select':
					$lines = array_filter( array_map( 'trim', explode( "\n", $opts ) ) );
					printf( '<select id="zfb_f_%1$s" name="%2$s" class="regular-text">', esc_attr( $key ), $name );
					echo '<option value="">—</option>';
					foreach ( $lines as $opt_line ) {
						printf(
							'<option value="%1$s" %2$s>%3$s</option>',
							esc_attr( $opt_line ),
							selected( (string) $value, $opt_line, false ),
							esc_html( $opt_line )
						);
					}
					echo '</select>';
					break;

				case 'image':
					$img_id  = absint( $value );
					$img_url = $img_id ? (string) wp_get_attachment_image_url( $img_id, 'medium' ) : '';
					echo '<div class="zfb-media-field" style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">';
					printf( '<input type="hidden" id="zfb_f_%1$s" name="%2$s" value="%3$d" class="zfb-media-id" />', esc_attr( $key ), $name, $img_id );
					printf(
						'<img src="%1$s" class="zfb-media-preview" style="max-height:72px;border-radius:8px;border:1px solid #dcdcde;%2$s" alt="" />',
						esc_url( $img_url ),
						'' === $img_url ? 'display:none;' : ''
					);
					echo '<button type="button" class="button zfb-media-select">' . esc_html__( 'Elegir imagen', 'zfb-modules' ) . '</button>';
					echo '<button type="button" class="button zfb-media-clear"' . ( '' === $img_url ? ' style="display:none;"' : '' ) . '>' . esc_html__( 'Quitar', 'zfb-modules' ) . '</button>';
					echo '</div>';
					break;

				case 'file':
					$file_id   = absint( $value );
					$file_url  = $file_id ? (string) wp_get_attachment_url( $file_id ) : '';
					$file_name = $file_id ? basename( (string) get_attached_file( $file_id ) ) : '';
					echo '<div class="zfb-file-field" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">';
					printf( '<input type="hidden" id="zfb_f_%1$s" name="%2$s" value="%3$d" class="zfb-file-id" />', esc_attr( $key ), $name, $file_id );
					printf(
						'<a href="%1$s" target="_blank" rel="noopener noreferrer" class="zfb-file-name" style="%2$s">%3$s</a>',
						esc_url( $file_url ),
						'' === $file_url ? 'display:none;' : '',
						esc_html( $file_name )
					);
					echo '<button type="button" class="button zfb-file-select">' . esc_html__( 'Elegir archivo / PDF', 'zfb-modules' ) . '</button>';
					echo '<button type="button" class="button zfb-file-clear"' . ( '' === $file_url ? ' style="display:none;"' : '' ) . '>' . esc_html__( 'Quitar', 'zfb-modules' ) . '</button>';
					echo '</div>';
					break;

				case 'gallery':
					$ids = array_filter( array_map( 'absint', explode( ',', (string) $value ) ) );
					echo '<div class="zfb-gallery-field" style="display:flex;flex-direction:column;gap:8px;">';
					printf( '<input type="hidden" id="zfb_f_%1$s" name="%2$s" value="%3$s" class="zfb-gallery-ids" />', esc_attr( $key ), $name, esc_attr( implode( ',', $ids ) ) );
					echo '<div class="zfb-gallery-thumbs" style="display:flex;gap:8px;flex-wrap:wrap;">';
					foreach ( $ids as $gid_item ) {
						$thumb = (string) wp_get_attachment_image_url( $gid_item, 'thumbnail' );
						if ( '' !== $thumb ) {
							printf( '<img src="%s" style="width:64px;height:64px;object-fit:cover;border-radius:6px;border:1px solid #dcdcde;" alt="" />', esc_url( $thumb ) );
						}
					}
					echo '</div><div>';
					echo '<button type="button" class="button zfb-gallery-select" style="margin-right:6px;">' . esc_html__( 'Elegir imágenes', 'zfb-modules' ) . '</button>';
					echo '<button type="button" class="button zfb-gallery-clear"' . ( empty( $ids ) ? ' style="display:none;"' : '' ) . '>' . esc_html__( 'Limpiar galería', 'zfb-modules' ) . '</button>';
					echo '</div></div>';
					break;

				case 'wysiwyg':
					wp_editor(
						(string) $value,
						'zfb_ed_' . $key,
						[
							'textarea_name' => $name,
							'textarea_rows' => 6,
							'media_buttons' => false,
						]
					);
					break;

				case 'relation':
					$target_pt = sanitize_key( trim( $opts ) );
					if ( '' === $target_pt || ! post_type_exists( $target_pt ) ) {
						$target_pt = 'post';
					}
					$rel_posts = get_posts(
						[
							'post_type'      => $target_pt,
							'posts_per_page' => 100,
							'post_status'    => 'publish',
							'orderby'        => 'title',
							'order'          => 'ASC',
						]
					);
					printf( '<select id="zfb_f_%1$s" name="%2$s" class="regular-text">', esc_attr( $key ), $name );
					echo '<option value="">— Seleccionar —</option>';
					foreach ( $rel_posts as $rp ) {
						printf(
							'<option value="%1$d" %2$s>%3$s</option>',
							(int) $rp->ID,
							selected( absint( $value ), (int) $rp->ID, false ),
							esc_html( $rp->post_title )
						);
					}
					echo '</select>';
					break;

				case 'repeater':
					$rep_items = is_string( $value ) && '' !== $value ? json_decode( $value, true ) : [];
					if ( ! is_array( $rep_items ) || empty( $rep_items ) ) {
						$rep_items = [ [ 'label' => '', 'value' => '' ] ];
					}
					echo '<div class="zfb-rep-field" data-key="' . esc_attr( $key ) . '" style="display:grid;gap:8px;">';
					echo '<div class="zfb-rep-rows" style="display:grid;gap:6px;">';
					foreach ( $rep_items as $ri ) {
						echo '<div class="zfb-rep-row" style="display:grid;grid-template-columns:1fr 1.5fr auto;gap:6px;">';
						printf( '<input type="text" name="zfb_meta_rep[%1$s][label][]" value="%2$s" placeholder="Etiqueta" />', esc_attr( $key ), esc_attr( (string) ( $ri['label'] ?? '' ) ) );
						printf( '<input type="text" name="zfb_meta_rep[%1$s][value][]" value="%2$s" placeholder="Valor" />', esc_attr( $key ), esc_attr( (string) ( $ri['value'] ?? '' ) ) );
						echo '<button type="button" class="button zfb-rep-del">×</button>';
						echo '</div>';
					}
					echo '</div>';
					echo '<div><button type="button" class="button zfb-rep-add">+ ' . esc_html__( 'Añadir fila', 'zfb-modules' ) . '</button></div>';
					echo '</div>';
					break;

				default:
					printf(
						'<input type="text" id="zfb_f_%1$s" name="%2$s" value="%3$s" class="large-text" />',
						esc_attr( $key ),
						$name,
						esc_attr( (string) $value )
					);
					break;
			}

			echo '</div>';
		}

		echo '</div>';
	}

	public function save_meta_boxes( int $post_id, \WP_Post $post ): void {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$posted = isset( $_POST['zfb_meta'] ) && is_array( $_POST['zfb_meta'] ) ? wp_unslash( $_POST['zfb_meta'] ) : [];

		foreach ( self::get_field_groups() as $group_id => $group ) {
			$post_types = is_array( $group['post_types'] ?? null ) ? $group['post_types'] : [];
			if ( ! in_array( $post->post_type, $post_types, true ) ) {
				continue;
			}

			$nonce_key = 'zfb_metabox_nonce_' . $group_id;
			if ( empty( $_POST[ $nonce_key ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( (string) $_POST[ $nonce_key ] ) ), 'zfb_metabox_save_' . $group_id ) ) {
				continue;
			}

			$fields = is_array( $group['fields'] ?? null ) ? $group['fields'] : [];
			foreach ( $fields as $field ) {
				$key  = sanitize_key( (string) ( $field['key'] ?? '' ) );
				$type = (string) ( $field['type'] ?? 'text' );
				if ( '' === $key ) {
					continue;
				}

				if ( 'checkbox' === $type ) {
					$val = ! empty( $posted[ $key ] ) ? '1' : '0';
					update_post_meta( $post_id, $key, $val );
					continue;
				}

				if ( 'repeater' === $type ) {
					$rep_post = isset( $_POST['zfb_meta_rep'][ $key ] ) && is_array( $_POST['zfb_meta_rep'][ $key ] ) ? wp_unslash( $_POST['zfb_meta_rep'][ $key ] ) : [];
					$r_labels = is_array( $rep_post['label'] ?? null ) ? $rep_post['label'] : [];
					$r_values = is_array( $rep_post['value'] ?? null ) ? $rep_post['value'] : [];
					$out_rep  = [];
					foreach ( $r_labels as $idx => $rl ) {
						$cl = sanitize_text_field( (string) $rl );
						$cv = sanitize_text_field( (string) ( $r_values[ $idx ] ?? '' ) );
						if ( '' !== $cl || '' !== $cv ) {
							$out_rep[] = [ 'label' => $cl, 'value' => $cv ];
						}
					}
					update_post_meta( $post_id, $key, wp_json_encode( $out_rep, JSON_UNESCAPED_UNICODE ) );
					continue;
				}

				if ( ! array_key_exists( $key, $posted ) ) {
					continue;
				}

				$raw = (string) $posted[ $key ];
				switch ( $type ) {
					case 'textarea':
						$clean = sanitize_textarea_field( $raw );
						break;
					case 'wysiwyg':
						$clean = wp_kses_post( $raw );
						break;
					case 'url':
						$clean = esc_url_raw( $raw );
						break;
					case 'image':
					case 'file':
					case 'relation':
						$clean = (string) absint( $raw );
						break;
					case 'gallery':
						$ids   = array_filter( array_map( 'absint', explode( ',', $raw ) ) );
						$clean = implode( ',', $ids );
						break;
					case 'color':
						$clean = sanitize_hex_color( $raw ) ?: '';
						break;
					default:
						$clean = sanitize_text_field( $raw );
						break;
				}

				update_post_meta( $post_id, $key, $clean );
			}
		}
	}

	public function register_submenu(): void {
		add_submenu_page(
			Admin_Panel::MENU_SLUG,
			__( 'Post Types y Campos', 'zfb-modules' ),
			__( 'Post Types y Campos', 'zfb-modules' ),
			'manage_options',
			self::MENU_SLUG,
			[ $this, 'render_admin_page' ]
		);
	}

	public function enqueue_admin_assets( string $hook ): void {
		if ( in_array( $hook, [ 'post.php', 'post-new.php' ], true ) ) {
			wp_enqueue_media();
			wp_add_inline_script(
				'jquery',
				"jQuery(function($){
					$(document).on('click','.zfb-media-select',function(e){
						e.preventDefault();
						var wrap=$(this).closest('.zfb-media-field');
						var frame=wp.media({title:'Seleccionar imagen',button:{text:'Usar imagen'},multiple:false});
						frame.on('select',function(){
							var att=frame.state().get('selection').first().toJSON();
							wrap.find('.zfb-media-id').val(att.id);
							wrap.find('.zfb-media-preview').attr('src',att.url).show();
							wrap.find('.zfb-media-clear').show();
						});
						frame.open();
					});
					$(document).on('click','.zfb-media-clear',function(e){
						e.preventDefault();
						var wrap=$(this).closest('.zfb-media-field');
						wrap.find('.zfb-media-id').val('');
						wrap.find('.zfb-media-preview').hide().attr('src','');
						$(this).hide();
					});
					$(document).on('click','.zfb-file-select',function(e){
						e.preventDefault();
						var wrap=$(this).closest('.zfb-file-field');
						var frame=wp.media({title:'Seleccionar archivo / PDF',button:{text:'Usar archivo'},multiple:false});
						frame.on('select',function(){
							var att=frame.state().get('selection').first().toJSON();
							wrap.find('.zfb-file-id').val(att.id);
							wrap.find('.zfb-file-name').attr('href',att.url).text(att.filename||att.title).show();
							wrap.find('.zfb-file-clear').show();
						});
						frame.open();
					});
					$(document).on('click','.zfb-file-clear',function(e){
						e.preventDefault();
						var wrap=$(this).closest('.zfb-file-field');
						wrap.find('.zfb-file-id').val('');
						wrap.find('.zfb-file-name').hide().text('');
						$(this).hide();
					});
					$(document).on('click','.zfb-gallery-select',function(e){
						e.preventDefault();
						var wrap=$(this).closest('.zfb-gallery-field');
						var frame=wp.media({title:'Seleccionar imágenes de galería',button:{text:'Usar galería'},multiple:true,library:{type:'image'}});
						frame.on('select',function(){
							var ids=[], html='';
							frame.state().get('selection').each(function(att){
								var j=att.toJSON();
								ids.push(j.id);
								var url=(j.sizes&&j.sizes.thumbnail)?j.sizes.thumbnail.url:j.url;
								html+='<img src=\"'+url+'\" style=\"width:64px;height:64px;object-fit:cover;border-radius:6px;border:1px solid #dcdcde;\" alt=\"\" />';
							});
							wrap.find('.zfb-gallery-ids').val(ids.join(','));
							wrap.find('.zfb-gallery-thumbs').html(html);
							wrap.find('.zfb-gallery-clear').show();
						});
						frame.open();
					});
					$(document).on('click','.zfb-gallery-clear',function(e){
						e.preventDefault();
						var wrap=$(this).closest('.zfb-gallery-field');
						wrap.find('.zfb-gallery-ids').val('');
						wrap.find('.zfb-gallery-thumbs').empty();
						$(this).hide();
					});
					$(document).on('click','.zfb-rep-add',function(e){
						e.preventDefault();
						var rows=$(this).closest('.zfb-rep-field').find('.zfb-rep-rows');
						var clone=rows.find('.zfb-rep-row').first().clone();
						clone.find('input').val('');
						rows.append(clone);
					});
					$(document).on('click','.zfb-rep-del',function(e){
						e.preventDefault();
						var rows=$(this).closest('.zfb-rep-rows');
						if(rows.find('.zfb-rep-row').length>1){ $(this).closest('.zfb-rep-row').remove(); }
					});
				});"
			);
		}

		if ( 'zfb-modules_page_' . self::MENU_SLUG === $hook ) {
			$css_path = ZFB_MODULES_PATH . 'assets/css/zfb-admin.css';
			$css_ver  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : ZFB_MODULES_VERSION;
			wp_enqueue_style( 'zfb-modules-admin', ZFB_MODULES_URL . 'assets/css/zfb-admin.css', [], $css_ver );
		}
	}

	public function handle_save_cpt(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Sin permisos.', 'zfb-modules' ) );
		}
		check_admin_referer( 'zfb_save_cpt_action', 'zfb_cpt_nonce' );

		$slug     = sanitize_key( (string) wp_unslash( $_POST['cpt_slug'] ?? '' ) );
		$label    = sanitize_text_field( (string) wp_unslash( $_POST['cpt_label'] ?? '' ) );
		$singular = sanitize_text_field( (string) wp_unslash( $_POST['cpt_singular'] ?? '' ) );
		$icon     = sanitize_text_field( (string) wp_unslash( $_POST['cpt_icon'] ?? 'dashicons-admin-post' ) );
		$tax_lbl  = sanitize_text_field( (string) wp_unslash( $_POST['cpt_tax_label'] ?? '' ) );
		$tax_slug = sanitize_key( (string) wp_unslash( $_POST['cpt_tax_slug'] ?? '' ) );
		$supports = isset( $_POST['cpt_supports'] ) && is_array( $_POST['cpt_supports'] )
			? array_map( 'sanitize_key', wp_unslash( $_POST['cpt_supports'] ) )
			: [ 'title', 'editor', 'thumbnail' ];

		if ( '' !== $slug && '' !== $label ) {
			$cpts          = self::get_cpts();
			$cpts[ $slug ] = [
				'slug'           => $slug,
				'label'          => $label,
				'singular'       => '' !== $singular ? $singular : $label,
				'icon'           => '' !== $icon ? $icon : 'dashicons-admin-post',
				'supports'       => $supports,
				'is_public'      => ! empty( $_POST['cpt_is_public'] ),
				'has_archive'    => ! empty( $_POST['cpt_is_public'] ) && ! empty( $_POST['cpt_has_archive'] ),
				'taxonomy_label' => $tax_lbl,
				'taxonomy_slug'  => $tax_slug,
			];
			update_option( self::OPTION_CPTS, $cpts );
			set_transient( self::FLUSH_FLAG, 1, 60 );
		}

		wp_safe_redirect( admin_url( 'admin.php?page=' . self::MENU_SLUG . '&tab=cpts&saved=1' ) );
		exit;
	}

	public function handle_delete_cpt(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Sin permisos.', 'zfb-modules' ) );
		}
		check_admin_referer( 'zfb_delete_cpt_action' );

		$slug = sanitize_key( (string) wp_unslash( $_GET['slug'] ?? '' ) );
		$cpts = self::get_cpts();
		if ( isset( $cpts[ $slug ] ) ) {
			unset( $cpts[ $slug ] );
			update_option( self::OPTION_CPTS, $cpts );
			set_transient( self::FLUSH_FLAG, 1, 60 );
		}

		wp_safe_redirect( admin_url( 'admin.php?page=' . self::MENU_SLUG . '&tab=cpts&deleted=1' ) );
		exit;
	}

	public function handle_save_field_group(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Sin permisos.', 'zfb-modules' ) );
		}
		check_admin_referer( 'zfb_save_fg_action', 'zfb_fg_nonce' );

		$group_id   = sanitize_key( (string) wp_unslash( $_POST['fg_id'] ?? '' ) );
		$title      = sanitize_text_field( (string) wp_unslash( $_POST['fg_title'] ?? '' ) );
		$post_types = isset( $_POST['fg_post_types'] ) && is_array( $_POST['fg_post_types'] )
			? array_map( 'sanitize_key', wp_unslash( $_POST['fg_post_types'] ) )
			: [];

		$keys    = isset( $_POST['field_key'] ) && is_array( $_POST['field_key'] ) ? wp_unslash( $_POST['field_key'] ) : [];
		$labels  = isset( $_POST['field_label'] ) && is_array( $_POST['field_label'] ) ? wp_unslash( $_POST['field_label'] ) : [];
		$types   = isset( $_POST['field_type'] ) && is_array( $_POST['field_type'] ) ? wp_unslash( $_POST['field_type'] ) : [];
		$options = isset( $_POST['field_options'] ) && is_array( $_POST['field_options'] ) ? wp_unslash( $_POST['field_options'] ) : [];

		$fields = [];
		foreach ( $keys as $i => $raw_key ) {
			$k = sanitize_key( (string) $raw_key );
			$l = sanitize_text_field( (string) ( $labels[ $i ] ?? '' ) );
			if ( '' === $k && '' !== $l ) {
				$k = sanitize_key( 'zfb_' . sanitize_title( $l ) );
			}
			if ( '' === $k ) {
				continue;
			}
			$fields[] = [
				'key'     => $k,
				'label'   => '' !== $l ? $l : $k,
				'type'    => sanitize_key( (string) ( $types[ $i ] ?? 'text' ) ),
				'options' => sanitize_textarea_field( (string) ( $options[ $i ] ?? '' ) ),
			];
		}

		if ( '' !== $title && ! empty( $fields ) ) {
			if ( '' === $group_id ) {
				$group_id = sanitize_key( 'fg_' . sanitize_title( $title ) . '_' . wp_rand( 100, 999 ) );
			}
			$groups              = self::get_field_groups();
			$groups[ $group_id ] = [
				'id'         => $group_id,
				'title'      => $title,
				'post_types' => $post_types,
				'fields'     => $fields,
			];
			update_option( self::OPTION_GROUPS, $groups );
		}

		wp_safe_redirect( admin_url( 'admin.php?page=' . self::MENU_SLUG . '&tab=fields&saved=1' ) );
		exit;
	}

	public function handle_delete_field_group(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Sin permisos.', 'zfb-modules' ) );
		}
		check_admin_referer( 'zfb_delete_fg_action' );

		$group_id = sanitize_key( (string) wp_unslash( $_GET['id'] ?? '' ) );
		$groups   = self::get_field_groups();
		if ( isset( $groups[ $group_id ] ) ) {
			unset( $groups[ $group_id ] );
			update_option( self::OPTION_GROUPS, $groups );
		}

		wp_safe_redirect( admin_url( 'admin.php?page=' . self::MENU_SLUG . '&tab=fields&deleted=1' ) );
		exit;
	}

	public function handle_save_global_options(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Sin permisos.', 'zfb-modules' ) );
		}
		check_admin_referer( 'zfb_save_globals_action', 'zfb_globals_nonce' );

		$keys   = isset( $_POST['g_key'] ) && is_array( $_POST['g_key'] ) ? wp_unslash( $_POST['g_key'] ) : [];
		$labels = isset( $_POST['g_label'] ) && is_array( $_POST['g_label'] ) ? wp_unslash( $_POST['g_label'] ) : [];
		$values = isset( $_POST['g_value'] ) && is_array( $_POST['g_value'] ) ? wp_unslash( $_POST['g_value'] ) : [];

		$out = [];
		foreach ( $labels as $i => $raw_label ) {
			$l = sanitize_text_field( (string) $raw_label );
			$k = sanitize_key( (string) ( $keys[ $i ] ?? '' ) );
			if ( '' === $k && '' !== $l ) {
				$k = sanitize_key( sanitize_title( $l ) );
			}
			if ( '' === $k ) {
				continue;
			}
			$out[ $k ] = [
				'key'   => $k,
				'label' => '' !== $l ? $l : $k,
				'value' => sanitize_text_field( (string) ( $values[ $i ] ?? '' ) ),
			];
		}

		update_option( self::OPTION_GLOBALS, $out );
		wp_safe_redirect( admin_url( 'admin.php?page=' . self::MENU_SLUG . '&tab=globals&saved=1' ) );
		exit;
	}

	public function handle_export_json(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Sin permisos.', 'zfb-modules' ) );
		}
		check_admin_referer( 'zfb_export_json_action' );

		$payload = [
			'version'        => ZFB_MODULES_VERSION,
			'exported_at'    => gmdate( 'c' ),
			'cpts'           => self::get_cpts(),
			'field_groups'   => self::get_field_groups(),
			'global_options' => self::get_global_options(),
		];

		nocache_headers();
		header( 'Content-Type: application/json; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="zfb-content-types-' . gmdate( 'Y-m-d' ) . '.json"' );
		echo wp_json_encode( $payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE );
		exit;
	}

	public function handle_import_json(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Sin permisos.', 'zfb-modules' ) );
		}
		check_admin_referer( 'zfb_import_json_action', 'zfb_import_nonce' );

		$raw = trim( (string) wp_unslash( $_POST['zfb_import_payload'] ?? '' ) );
		$data = json_decode( $raw, true );
		if ( is_array( $data ) ) {
			if ( isset( $data['cpts'] ) && is_array( $data['cpts'] ) ) {
				update_option( self::OPTION_CPTS, $data['cpts'] );
				set_transient( self::FLUSH_FLAG, 1, 60 );
			}
			if ( isset( $data['field_groups'] ) && is_array( $data['field_groups'] ) ) {
				update_option( self::OPTION_GROUPS, $data['field_groups'] );
			}
			if ( isset( $data['global_options'] ) && is_array( $data['global_options'] ) ) {
				update_option( self::OPTION_GLOBALS, $data['global_options'] );
			}
		}

		wp_safe_redirect( admin_url( 'admin.php?page=' . self::MENU_SLUG . '&tab=globals&saved=1' ) );
		exit;
	}

	public function render_admin_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$tab         = isset( $_GET['tab'] ) && in_array( $_GET['tab'], [ 'cpts', 'fields', 'globals' ], true ) ? (string) $_GET['tab'] : 'cpts';
		$cpts        = self::get_cpts();
		$groups      = self::get_field_groups();
		$globals     = self::get_global_options();
		$all_pts     = get_post_types( [ 'public' => true ], 'objects' );
		$field_types = [
			'text'     => __( 'Texto', 'zfb-modules' ),
			'textarea' => __( 'Área de texto', 'zfb-modules' ),
			'wysiwyg'  => __( 'Editor enriquecido (WYSIWYG)', 'zfb-modules' ),
			'number'   => __( 'Número', 'zfb-modules' ),
			'url'      => __( 'URL / Enlace', 'zfb-modules' ),
			'image'    => __( 'Imagen (Media WP)', 'zfb-modules' ),
			'gallery'  => __( 'Galería de imágenes', 'zfb-modules' ),
			'file'     => __( 'Archivo / PDF descargable', 'zfb-modules' ),
			'date'     => __( 'Fecha', 'zfb-modules' ),
			'select'   => __( 'Selector (opciones)', 'zfb-modules' ),
			'relation' => __( 'Relación con Post Type', 'zfb-modules' ),
			'repeater' => __( 'Lista repetible (Repeater)', 'zfb-modules' ),
			'color'    => __( 'Color', 'zfb-modules' ),
			'checkbox' => __( 'Checkbox (Sí/No)', 'zfb-modules' ),
		];
		$edit_cpt_slug = isset( $_GET['edit_cpt'] ) ? sanitize_key( (string) wp_unslash( $_GET['edit_cpt'] ) ) : '';
		$edit_cpt      = ( '' !== $edit_cpt_slug && isset( $cpts[ $edit_cpt_slug ] ) ) ? $cpts[ $edit_cpt_slug ] : null;
		$edit_fg_id    = isset( $_GET['edit_fg'] ) ? sanitize_key( (string) wp_unslash( $_GET['edit_fg'] ) ) : '';
		$edit_fg       = ( '' !== $edit_fg_id && isset( $groups[ $edit_fg_id ] ) ) ? $groups[ $edit_fg_id ] : null;
		?>
		<div class="wrap zfb-admin-wrap">
			<header class="zfb-admin-header">
				<div class="zfb-admin-header-brand">
					<img class="zfb-admin-logo" src="<?php echo esc_url( ZFB_MODULES_URL . 'assets/img/logo-zfb.svg' ); ?>" alt="Grupo Zona Franca de Bogotá" />
					<div>
						<h1><?php esc_html_e( 'Post Types y Campos Personalizados', 'zfb-modules' ); ?></h1>
						<p><?php esc_html_e( 'Crea Custom Post Types, taxonomías y campos personalizados vinculados automáticamente a las Etiquetas Dinámicas de Elementor.', 'zfb-modules' ); ?></p>
					</div>
				</div>
				<div class="zfb-admin-meta">
					<span class="zfb-admin-badge">v<?php echo esc_html( ZFB_MODULES_VERSION ); ?></span>
				</div>
			</header>

			<nav class="nav-tab-wrapper" style="margin-bottom:20px;">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=' . self::MENU_SLUG . '&tab=cpts' ) ); ?>" class="nav-tab <?php echo 'cpts' === $tab ? 'nav-tab-active' : ''; ?>">
					<?php esc_html_e( 'Custom Post Types', 'zfb-modules' ); ?> (<?php echo count( $cpts ); ?>)
				</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=' . self::MENU_SLUG . '&tab=fields' ) ); ?>" class="nav-tab <?php echo 'fields' === $tab ? 'nav-tab-active' : ''; ?>">
					<?php esc_html_e( 'Campos Personalizados', 'zfb-modules' ); ?> (<?php echo count( $groups ); ?>)
				</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=' . self::MENU_SLUG . '&tab=globals' ) ); ?>" class="nav-tab <?php echo 'globals' === $tab ? 'nav-tab-active' : ''; ?>">
					<?php esc_html_e( 'Opciones Globales y JSON', 'zfb-modules' ); ?> (<?php echo count( $globals ); ?>)
				</a>
			</nav>

			<?php if ( ! empty( $_GET['saved'] ) ) : ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Guardado correctamente. Las etiquetas dinámicas ya están disponibles en Elementor.', 'zfb-modules' ); ?></p></div>
			<?php endif; ?>

			<?php if ( 'cpts' === $tab ) : ?>
				<section class="zfb-admin-card" style="margin-bottom:20px;">
					<h2 style="margin-top:0;"><?php echo $edit_cpt ? esc_html__( 'Editar Custom Post Type', 'zfb-modules' ) : esc_html__( 'Crear Custom Post Type', 'zfb-modules' ); ?></h2>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="zfb_save_cpt" />
						<?php wp_nonce_field( 'zfb_save_cpt_action', 'zfb_cpt_nonce' ); ?>
						<?php $cur_sup = $edit_cpt ? (array) ( $edit_cpt['supports'] ?? [] ) : [ 'title', 'editor', 'thumbnail', 'excerpt' ]; ?>
						<table class="form-table">
							<tr>
								<th><label for="cpt_label"><?php esc_html_e( 'Nombre plural', 'zfb-modules' ); ?></label></th>
								<td><input type="text" id="cpt_label" name="cpt_label" class="regular-text" required placeholder="Ej: Proyectos" value="<?php echo esc_attr( (string) ( $edit_cpt['label'] ?? '' ) ); ?>" /></td>
							</tr>
							<tr>
								<th><label for="cpt_singular"><?php esc_html_e( 'Nombre singular', 'zfb-modules' ); ?></label></th>
								<td><input type="text" id="cpt_singular" name="cpt_singular" class="regular-text" placeholder="Ej: Proyecto" value="<?php echo esc_attr( (string) ( $edit_cpt['singular'] ?? '' ) ); ?>" /></td>
							</tr>
							<tr>
								<th><label for="cpt_slug"><?php esc_html_e( 'Slug (URL)', 'zfb-modules' ); ?></label></th>
								<td><input type="text" id="cpt_slug" name="cpt_slug" class="regular-text" required placeholder="Ej: proyectos" value="<?php echo esc_attr( (string) ( $edit_cpt['slug'] ?? '' ) ); ?>" <?php echo $edit_cpt ? 'readonly' : ''; ?> /></td>
							</tr>
							<tr>
								<th><label for="cpt_icon"><?php esc_html_e( 'Ícono Dashicon', 'zfb-modules' ); ?></label></th>
								<td><input type="text" id="cpt_icon" name="cpt_icon" class="regular-text" value="<?php echo esc_attr( (string) ( $edit_cpt['icon'] ?? 'dashicons-building' ) ); ?>" /></td>
							</tr>
							<tr>
								<th><?php esc_html_e( 'Soportes', 'zfb-modules' ); ?></th>
								<td>
									<label style="margin-right:12px;"><input type="checkbox" name="cpt_supports[]" value="title" <?php checked( in_array( 'title', $cur_sup, true ) ); ?> /> Título</label>
									<label style="margin-right:12px;"><input type="checkbox" name="cpt_supports[]" value="editor" <?php checked( in_array( 'editor', $cur_sup, true ) ); ?> /> Editor</label>
									<label style="margin-right:12px;"><input type="checkbox" name="cpt_supports[]" value="thumbnail" <?php checked( in_array( 'thumbnail', $cur_sup, true ) ); ?> /> Imagen destacada</label>
									<label style="margin-right:12px;"><input type="checkbox" name="cpt_supports[]" value="excerpt" <?php checked( in_array( 'excerpt', $cur_sup, true ) ); ?> /> Extracto</label>
									<br style="margin-bottom:6px;" />
									<?php $cur_public = $edit_cpt ? ( array_key_exists( 'is_public', $edit_cpt ) ? ! empty( $edit_cpt['is_public'] ) : true ) : true; ?>
									<label style="margin-right:12px;"><input type="checkbox" name="cpt_is_public" value="1" <?php checked( $cur_public ); ?> /> Página interna (URL pública)</label>
									<label><input type="checkbox" name="cpt_has_archive" value="1" <?php checked( ! $edit_cpt || ! empty( $edit_cpt['has_archive'] ) ); ?> /> Archivo (/slug/)</label>
								</td>
							</tr>
							<tr>
								<th><label for="cpt_tax_label"><?php esc_html_e( 'Taxonomía opcional', 'zfb-modules' ); ?></label></th>
								<td>
									<input type="text" id="cpt_tax_label" name="cpt_tax_label" placeholder="Ej: Categorías de Proyecto" value="<?php echo esc_attr( (string) ( $edit_cpt['taxonomy_label'] ?? '' ) ); ?>" style="margin-right:8px;" />
									<input type="text" name="cpt_tax_slug" placeholder="Slug ej: categoria-proyecto" value="<?php echo esc_attr( (string) ( $edit_cpt['taxonomy_slug'] ?? '' ) ); ?>" />
								</td>
							</tr>
						</table>
						<?php submit_button( $edit_cpt ? __( 'Actualizar Post Type', 'zfb-modules' ) : __( 'Guardar Post Type', 'zfb-modules' ), 'primary zfb-admin-submit', 'submit', false ); ?>
						<?php if ( $edit_cpt ) : ?>
							<a href="<?php echo esc_url( admin_url( 'admin.php?page=' . self::MENU_SLUG . '&tab=cpts' ) ); ?>" class="button" style="margin-left:8px;"><?php esc_html_e( 'Cancelar', 'zfb-modules' ); ?></a>
						<?php endif; ?>
					</form>
				</section>

				<section class="zfb-admin-card">
					<h2 style="margin-top:0;"><?php esc_html_e( 'Post Types creados', 'zfb-modules' ); ?></h2>
					<?php if ( empty( $cpts ) ) : ?>
						<p><?php esc_html_e( 'Aún no has creado ningún Custom Post Type.', 'zfb-modules' ); ?></p>
					<?php else : ?>
						<table class="widefat striped">
							<thead><tr><th>Nombre</th><th>Slug</th><th>Taxonomía</th><th>Acciones</th></tr></thead>
							<tbody>
								<?php foreach ( $cpts as $slug => $cpt ) : ?>
									<tr>
										<td><strong><?php echo esc_html( (string) $cpt['label'] ); ?></strong></td>
										<td><code><?php echo esc_html( (string) $slug ); ?></code></td>
										<td><?php echo ! empty( $cpt['taxonomy_label'] ) ? esc_html( (string) $cpt['taxonomy_label'] ) . ' (<code>' . esc_html( (string) $cpt['taxonomy_slug'] ) . '</code>)' : '—'; ?></td>
										<td>
											<a class="button button-small" style="margin-right:6px;" href="<?php echo esc_url( admin_url( 'admin.php?page=' . self::MENU_SLUG . '&tab=cpts&edit_cpt=' . rawurlencode( (string) $slug ) ) ); ?>">
												<?php esc_html_e( 'Editar', 'zfb-modules' ); ?>
											</a>
											<a class="button button-small" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=zfb_delete_cpt&slug=' . rawurlencode( (string) $slug ) ), 'zfb_delete_cpt_action' ) ); ?>" onclick="return confirm('¿Eliminar este Post Type?');">
												<?php esc_html_e( 'Eliminar', 'zfb-modules' ); ?>
											</a>
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					<?php endif; ?>
				</section>
			<?php elseif ( 'fields' === $tab ) : ?>
				<section class="zfb-admin-card" style="margin-bottom:20px;">
					<h2 style="margin-top:0;"><?php echo $edit_fg ? esc_html__( 'Editar Grupo de Campos', 'zfb-modules' ) : esc_html__( 'Crear Grupo de Campos Personalizados', 'zfb-modules' ); ?></h2>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="zfb_save_field_group" />
						<input type="hidden" name="fg_id" value="<?php echo esc_attr( $edit_fg_id ); ?>" />
						<?php wp_nonce_field( 'zfb_save_fg_action', 'zfb_fg_nonce' ); ?>
						<?php $cur_pts = $edit_fg ? (array) ( $edit_fg['post_types'] ?? [] ) : []; ?>
						<table class="form-table">
							<tr>
								<th><label for="fg_title"><?php esc_html_e( 'Nombre del grupo', 'zfb-modules' ); ?></label></th>
								<td><input type="text" id="fg_title" name="fg_title" class="regular-text" required placeholder="Ej: Datos del Proyecto" value="<?php echo esc_attr( (string) ( $edit_fg['title'] ?? '' ) ); ?>" /></td>
							</tr>
							<tr>
								<th><?php esc_html_e( 'Asignar a Post Types', 'zfb-modules' ); ?></th>
								<td>
									<?php foreach ( $all_pts as $pt_slug => $pt_obj ) : ?>
										<?php if ( 'attachment' === $pt_slug ) { continue; } ?>
										<label style="margin-right:14px;display:inline-block;margin-bottom:6px;">
											<input type="checkbox" name="fg_post_types[]" value="<?php echo esc_attr( $pt_slug ); ?>" <?php checked( in_array( $pt_slug, $cur_pts, true ) ); ?> />
											<?php echo esc_html( $pt_obj->labels->name ); ?> (<code><?php echo esc_html( $pt_slug ); ?></code>)
										</label>
									<?php endforeach; ?>
								</td>
							</tr>
						</table>

						<h3><?php esc_html_e( 'Campos del grupo', 'zfb-modules' ); ?></h3>
						<?php
						$rows = ( $edit_fg && ! empty( $edit_fg['fields'] ) )
							? (array) $edit_fg['fields']
							: [ [ 'label' => '', 'key' => '', 'type' => 'text', 'options' => '' ] ];
						?>
						<div id="zfb-fields-repeater" style="display:grid;gap:10px;margin-bottom:14px;">
							<?php foreach ( $rows as $row ) : ?>
								<div class="zfb-field-row" style="display:grid;grid-template-columns:1.2fr 1fr 1fr 1.2fr auto;gap:8px;align-items:center;">
									<input type="text" name="field_label[]" placeholder="Etiqueta (ej: Área m²)" value="<?php echo esc_attr( (string) ( $row['label'] ?? '' ) ); ?>" required />
									<input type="text" name="field_key[]" placeholder="Slug meta (ej: zfb_area)" value="<?php echo esc_attr( (string) ( $row['key'] ?? '' ) ); ?>" />
									<select name="field_type[]">
										<?php foreach ( $field_types as $t_key => $t_label ) : ?>
											<option value="<?php echo esc_attr( $t_key ); ?>" <?php selected( (string) ( $row['type'] ?? 'text' ), $t_key ); ?>><?php echo esc_html( $t_label ); ?></option>
										<?php endforeach; ?>
									</select>
									<input type="text" name="field_options[]" placeholder="Opciones (Select) o slug Post Type (Relación)" value="<?php echo esc_attr( (string) ( $row['options'] ?? '' ) ); ?>" />
									<button type="button" class="button zfb-remove-row">×</button>
								</div>
							<?php endforeach; ?>
						</div>
						<p><button type="button" class="button" id="zfb-add-field-row">+ <?php esc_html_e( 'Añadir campo', 'zfb-modules' ); ?></button></p>

						<?php submit_button( $edit_fg ? __( 'Actualizar Grupo de Campos', 'zfb-modules' ) : __( 'Guardar Grupo de Campos', 'zfb-modules' ), 'primary zfb-admin-submit', 'submit', false ); ?>
						<?php if ( $edit_fg ) : ?>
							<a href="<?php echo esc_url( admin_url( 'admin.php?page=' . self::MENU_SLUG . '&tab=fields' ) ); ?>" class="button" style="margin-left:8px;"><?php esc_html_e( 'Cancelar', 'zfb-modules' ); ?></a>
						<?php endif; ?>
					</form>
				</section>

				<section class="zfb-admin-card">
					<h2 style="margin-top:0;"><?php esc_html_e( 'Grupos de campos activos', 'zfb-modules' ); ?></h2>
					<?php if ( empty( $groups ) ) : ?>
						<p><?php esc_html_e( 'Aún no has creado grupos de campos.', 'zfb-modules' ); ?></p>
					<?php else : ?>
						<table class="widefat striped">
							<thead><tr><th>Grupo</th><th>Post Types</th><th>Campos (Meta Keys)</th><th>Acciones</th></tr></thead>
							<tbody>
								<?php foreach ( $groups as $gid => $g ) : ?>
									<tr>
										<td><strong><?php echo esc_html( (string) $g['title'] ); ?></strong></td>
										<td><?php echo esc_html( implode( ', ', (array) ( $g['post_types'] ?? [] ) ) ); ?></td>
										<td>
											<?php
											$f_list = [];
											foreach ( (array) ( $g['fields'] ?? [] ) as $f ) {
												$f_list[] = esc_html( (string) $f['label'] ) . ' (<code>' . esc_html( (string) $f['key'] ) . '</code>)';
											}
											echo implode( ' · ', $f_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
											?>
										</td>
										<td>
											<a class="button button-small" style="margin-right:6px;" href="<?php echo esc_url( admin_url( 'admin.php?page=' . self::MENU_SLUG . '&tab=fields&edit_fg=' . rawurlencode( (string) $gid ) ) ); ?>">
												<?php esc_html_e( 'Editar', 'zfb-modules' ); ?>
											</a>
											<a class="button button-small" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=zfb_delete_field_group&id=' . rawurlencode( (string) $gid ) ), 'zfb_delete_fg_action' ) ); ?>" onclick="return confirm('¿Eliminar este grupo de campos?');">
												<?php esc_html_e( 'Eliminar', 'zfb-modules' ); ?>
											</a>
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					<?php endif; ?>
				</section>

				<script>
				(function(){
					var wrap = document.getElementById('zfb-fields-repeater');
					var addBtn = document.getElementById('zfb-add-field-row');
					if (!wrap || !addBtn) return;
					addBtn.addEventListener('click', function(){
						var first = wrap.querySelector('.zfb-field-row');
						if (!first) return;
						var clone = first.cloneNode(true);
						clone.querySelectorAll('input').forEach(function(i){ i.value = ''; });
						wrap.appendChild(clone);
					});
					wrap.addEventListener('click', function(e){
						if (e.target.classList.contains('zfb-remove-row') && wrap.querySelectorAll('.zfb-field-row').length > 1) {
							e.target.closest('.zfb-field-row').remove();
						}
					});
				})();
				</script>
			<?php elseif ( 'globals' === $tab ) : ?>
				<section class="zfb-admin-card" style="margin-bottom:20px;">
					<h2 style="margin-top:0;"><?php esc_html_e( 'Opciones Globales del Sitio (Options Page)', 'zfb-modules' ); ?></h2>
					<p><?php esc_html_e( 'Define datos globales (teléfono, WhatsApp, dirección, enlaces) y úsalos en cualquier página con la Etiqueta Dinámica "ZFB Opción Global".', 'zfb-modules' ); ?></p>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="zfb_save_global_options" />
						<?php wp_nonce_field( 'zfb_save_globals_action', 'zfb_globals_nonce' ); ?>
						<?php $g_rows = ! empty( $globals ) ? array_values( $globals ) : [ [ 'label' => '', 'key' => '', 'value' => '' ] ]; ?>
						<div id="zfb-globals-repeater" style="display:grid;gap:10px;margin-bottom:14px;">
							<?php foreach ( $g_rows as $gr ) : ?>
								<div class="zfb-global-row" style="display:grid;grid-template-columns:1fr 0.8fr 1.6fr auto;gap:8px;align-items:center;">
									<input type="text" name="g_label[]" placeholder="Nombre (ej: Teléfono principal)" value="<?php echo esc_attr( (string) ( $gr['label'] ?? '' ) ); ?>" />
									<input type="text" name="g_key[]" placeholder="Clave (ej: telefono)" value="<?php echo esc_attr( (string) ( $gr['key'] ?? '' ) ); ?>" />
									<input type="text" name="g_value[]" placeholder="Valor (ej: +57 (601) 404 6644)" value="<?php echo esc_attr( (string) ( $gr['value'] ?? '' ) ); ?>" />
									<button type="button" class="button zfb-remove-global">×</button>
								</div>
							<?php endforeach; ?>
						</div>
						<p><button type="button" class="button" id="zfb-add-global-row">+ <?php esc_html_e( 'Añadir opción global', 'zfb-modules' ); ?></button></p>
						<?php submit_button( __( 'Guardar Opciones Globales', 'zfb-modules' ), 'primary zfb-admin-submit' ); ?>
					</form>
				</section>

				<section class="zfb-admin-card">
					<h2 style="margin-top:0;"><?php esc_html_e( 'Exportar / Importar configuración (JSON)', 'zfb-modules' ); ?></h2>
					<p><?php esc_html_e( 'Migra todos tus Post Types, Grupos de Campos y Opciones Globales entre staging y producción en un clic.', 'zfb-modules' ); ?></p>
					<p>
						<a class="button button-secondary" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=zfb_export_json' ), 'zfb_export_json_action' ) ); ?>">
							<?php esc_html_e( 'Descargar JSON de respaldo', 'zfb-modules' ); ?>
						</a>
					</p>
					<hr />
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="zfb_import_json" />
						<?php wp_nonce_field( 'zfb_import_json_action', 'zfb_import_nonce' ); ?>
						<p><label for="zfb_import_payload"><strong><?php esc_html_e( 'Pegar JSON para importar:', 'zfb-modules' ); ?></strong></label></p>
						<textarea id="zfb_import_payload" name="zfb_import_payload" rows="6" class="large-text code" placeholder="{ &quot;cpts&quot;: {}, &quot;field_groups&quot;: {}, &quot;global_options&quot;: {} }"></textarea>
						<?php submit_button( __( 'Importar JSON', 'zfb-modules' ), 'primary zfb-admin-submit' ); ?>
					</form>
				</section>

				<script>
				(function(){
					var wrap = document.getElementById('zfb-globals-repeater');
					var addBtn = document.getElementById('zfb-add-global-row');
					if (!wrap || !addBtn) return;
					addBtn.addEventListener('click', function(){
						var first = wrap.querySelector('.zfb-global-row');
						if (!first) return;
						var clone = first.cloneNode(true);
						clone.querySelectorAll('input').forEach(function(i){ i.value = ''; });
						wrap.appendChild(clone);
					});
					wrap.addEventListener('click', function(e){
						if (e.target.classList.contains('zfb-remove-global') && wrap.querySelectorAll('.zfb-global-row').length > 1) {
							e.target.closest('.zfb-global-row').remove();
						}
					});
				})();
				</script>
			<?php endif; ?>
		</div>
		<?php
	}
}
