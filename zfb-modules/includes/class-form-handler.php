<?php
/**
 * Manejador AJAX seguro para el módulo ZFB Sección Formulario.
 * Procesa envíos con nonce + honeypot, envía correo vía wp_mail,
 * guarda respaldo en WordPress (CPT zfb_submission) y soporta Webhook JSON opcional.
 *
 * @package ZFB_Modules
 */

declare(strict_types=1);

namespace ZFB_Modules;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Form_Handler {

	public const AJAX_ACTION = 'zfb_submit_form';
	public const NONCE_NAME  = 'zfb_contact_form_nonce';
	public const POST_TYPE   = 'zfb_submission';

	public function __construct() {
		add_action( 'init', [ $this, 'register_submission_cpt' ] );
		add_action( 'wp_ajax_' . self::AJAX_ACTION, [ $this, 'handle_submit' ] );
		add_action( 'wp_ajax_nopriv_' . self::AJAX_ACTION, [ $this, 'handle_submit' ] );
	}

	public function register_submission_cpt(): void {
		register_post_type(
			self::POST_TYPE,
			[
				'labels'       => [
					'name'          => __( 'Solicitudes ZFB', 'zfb-modules' ),
					'singular_name' => __( 'Solicitud ZFB', 'zfb-modules' ),
				],
				'public'       => false,
				'show_ui'      => true,
				'show_in_menu' => Admin_Panel::MENU_SLUG,
				'supports'     => [ 'title', 'editor' ],
				'capabilities' => [
					'create_posts' => 'do_not_allow',
				],
				'map_meta_cap' => true,
			]
		);
	}

	public function handle_submit(): void {
		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, self::NONCE_NAME ) ) {
			wp_send_json_error(
				[ 'message' => __( 'Sesión expirada. Por favor recargue la página e intente de nuevo.', 'zfb-modules' ) ],
				403
			);
		}

		// Honeypot anti-spam invisible.
		$honeypot = isset( $_POST['zfb_hp_website'] ) ? trim( (string) wp_unslash( $_POST['zfb_hp_website'] ) ) : '';
		if ( '' !== $honeypot ) {
			wp_send_json_success( [ 'message' => __( 'Gracias, hemos recibido su solicitud.', 'zfb-modules' ) ] );
		}

		$name        = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
		$company     = isset( $_POST['company'] ) ? sanitize_text_field( wp_unslash( $_POST['company'] ) ) : '';
		$email       = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
		$phone_code  = isset( $_POST['phone_code'] ) ? sanitize_text_field( wp_unslash( $_POST['phone_code'] ) ) : '+57';
		$phone       = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
		$topic       = isset( $_POST['topic'] ) ? sanitize_text_field( wp_unslash( $_POST['topic'] ) ) : '';
		$message     = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
		$page_url    = isset( $_POST['page_url'] ) ? esc_url_raw( wp_unslash( $_POST['page_url'] ) ) : '';
		$form_id     = isset( $_POST['form_id'] ) ? sanitize_text_field( wp_unslash( $_POST['form_id'] ) ) : '';
		$post_id     = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;

		if ( '' === $name || ! is_email( $email ) ) {
			wp_send_json_error(
				[ 'message' => __( 'Por favor complete su nombre y un correo electrónico válido.', 'zfb-modules' ) ],
				400
			);
		}

		// Leer configuración guardada del widget (si existe) para destinatario, asunto y webhook (nunca confiar en emails enviados desde el cliente).
		$config       = $this->get_widget_config( $post_id, $form_id );
		$to_email     = ! empty( $config['recipient_email'] ) && is_email( $config['recipient_email'] )
			? $config['recipient_email']
			: (string) get_option( 'admin_email' );
		$subject      = ! empty( $config['email_subject'] )
			? $config['email_subject']
			: __( 'Nueva solicitud de información — Grupo ZFB', 'zfb-modules' );
		$webhook_url  = ! empty( $config['webhook_url'] ) ? esc_url_raw( $config['webhook_url'] ) : '';
		$save_in_wp   = isset( $config['save_submissions'] ) ? ( 'yes' === $config['save_submissions'] ) : true;
		$success_msg  = ! empty( $config['success_message'] )
			? $config['success_message']
			: __( '¡Gracias! Hemos recibido su solicitud y un asesor se pondrá en contacto pronto.', 'zfb-modules' );
		$redirect_url = ! empty( $config['redirect_url'] ) ? esc_url_raw( $config['redirect_url'] ) : '';

		$full_phone = trim( $phone_code . ' ' . $phone );

		$lines = [
			'Nombre: ' . $name,
			'Empresa: ' . ( '' !== $company ? $company : 'N/A' ),
			'Correo: ' . $email,
			'Teléfono: ' . ( '' !== $phone ? $full_phone : 'N/A' ),
		];
		if ( '' !== $topic ) {
			$lines[] = '¿Qué desea resolver?: ' . $topic;
		}
		if ( '' !== $message ) {
			$lines[] = "Mensaje:\n" . $message;
		}
		if ( '' !== $page_url ) {
			$lines[] = 'Página de origen: ' . $page_url;
		}
		$body = implode( "\n", $lines );

		// 1. Guardar respaldo en WordPress.
		if ( $save_in_wp ) {
			wp_insert_post(
				[
					'post_type'    => self::POST_TYPE,
					'post_status'  => 'publish',
					'post_title'   => sprintf( '%s — %s', $name, '' !== $company ? $company : $email ),
					'post_content' => $body,
				]
			);
		}

		// 2. Enviar correo electrónico.
		$headers = [
			'Content-Type: text/plain; charset=UTF-8',
			'Reply-To: ' . $name . ' <' . $email . '>',
		];
		wp_mail( $to_email, $subject, $body, $headers );

		// 3. Enviar a Webhook JSON (CRM / Make / Zapier) si está configurado.
		if ( '' !== $webhook_url ) {
			wp_remote_post(
				$webhook_url,
				[
					'timeout'  => 8,
					'blocking' => false,
					'headers'  => [ 'Content-Type' => 'application/json; charset=utf-8' ],
					'body'     => wp_json_encode(
						[
							'name'       => $name,
							'company'    => $company,
							'email'      => $email,
							'phone_code' => $phone_code,
							'phone'      => $phone,
							'full_phone' => $full_phone,
							'topic'      => $topic,
							'message'    => $message,
							'page_url'   => $page_url,
							'submitted'  => gmdate( 'c' ),
						]
					),
				]
			);
		}

		wp_send_json_success(
			[
				'message'  => $success_msg,
				'redirect' => $redirect_url,
			]
		);
	}

	/**
	 * Busca la configuración del widget zfb_contact_form dentro de _elementor_data del post.
	 *
	 * @return array<string, mixed>
	 */
	private function get_widget_config( int $post_id, string $widget_id ): array {
		if ( $post_id <= 0 || '' === $widget_id ) {
			return [];
		}

		$raw = get_post_meta( $post_id, '_elementor_data', true );
		if ( ! is_string( $raw ) || '' === $raw ) {
			return [];
		}

		$elements = json_decode( $raw, true );
		if ( ! is_array( $elements ) ) {
			return [];
		}

		return $this->find_widget_settings( $elements, $widget_id );
	}

	/**
	 * @param array<int, mixed> $elements
	 * @return array<string, mixed>
	 */
	private function find_widget_settings( array $elements, string $widget_id ): array {
		foreach ( $elements as $el ) {
			if ( ! is_array( $el ) ) {
				continue;
			}
			if ( ( $el['id'] ?? '' ) === $widget_id && isset( $el['settings'] ) && is_array( $el['settings'] ) ) {
				$s = $el['settings'];
				return [
					'recipient_email'  => (string) ( $s['recipient_email'] ?? '' ),
					'email_subject'    => (string) ( $s['email_subject'] ?? '' ),
					'webhook_url'      => is_array( $s['webhook_url'] ?? null ) ? (string) ( $s['webhook_url']['url'] ?? '' ) : (string) ( $s['webhook_url'] ?? '' ),
					'save_submissions' => (string) ( $s['save_submissions'] ?? 'yes' ),
					'success_message'  => (string) ( $s['success_message'] ?? '' ),
					'redirect_url'     => is_array( $s['redirect_url'] ?? null ) ? (string) ( $s['redirect_url']['url'] ?? '' ) : '',
				];
			}
			if ( ! empty( $el['elements'] ) && is_array( $el['elements'] ) ) {
				$found = $this->find_widget_settings( $el['elements'], $widget_id );
				if ( ! empty( $found ) ) {
					return $found;
				}
			}
		}
		return [];
	}
}
