<?php
/**
 * Bootstrap principal del plugin ZFB Modules.
 *
 * @package ZFB_Modules
 */

declare(strict_types=1);

namespace ZFB_Modules;

if (!defined('ABSPATH')) {
	exit;
}

final class Plugin
{

	private static ?self $instance = null;

	public static function instance(): self
	{
		if (null === self::$instance) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Devuelve ['id' => ID, 'url' => URL] desde la Biblioteca de Medios si la imagen fue importada,
	 * o la URL local del plugin como respaldo.
	 *
	 * @return array{id: int, url: string}
	 */
	public static function get_default_media(string $filename): array
	{
		static $map = null;
		if (null === $map) {
			$saved = get_option('zfb_modules_media_ids', []);
			$map   = is_array($saved) ? $saved : [];
		}

		if (!empty($map[$filename])) {
			$att_id = (int) $map[$filename];
			$url    = wp_get_attachment_url($att_id);
			if ($url) {
				return [
					'id'  => $att_id,
					'url' => (string) $url,
				];
			}
		}

		return [
			'id'  => 0,
			'url' => ZFB_MODULES_URL . 'assets/img/' . ltrim($filename, '/'),
		];
	}

	private function __construct()
	{
		require_once ZFB_MODULES_PATH . 'includes/class-admin-panel.php';
		require_once ZFB_MODULES_PATH . 'includes/class-content-types.php';
		require_once ZFB_MODULES_PATH . 'includes/class-form-handler.php';
		if (is_admin()) {
			new Admin_Panel();
		}
		new Content_Types();
		new Form_Handler();

		if (!$this->is_compatible()) {
			return;
		}

		add_action('wp_enqueue_scripts', [$this, 'enqueue_brand_fonts']);
		add_action('elementor/editor/before_enqueue_styles', [$this, 'enqueue_brand_fonts']);
		add_action('elementor/preview/enqueue_styles', [$this, 'enqueue_brand_fonts']);

		add_action('elementor/elements/categories_registered', [$this, 'register_category']);
		add_action('elementor/frontend/after_register_styles', [$this, 'register_styles']);
		add_action('elementor/frontend/after_register_scripts', [$this, 'register_scripts']);
		add_action('elementor/widgets/register', [$this, 'register_widgets']);
		add_action('elementor/dynamic_tags/register', [$this, 'register_dynamic_tags']);
	}

	public function enqueue_brand_fonts(): void
	{
		wp_enqueue_style(
			'zfb-font-montserrat',
			'https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap',
			[],
			null
		);
	}

	private function is_compatible(): bool
	{
		if (!did_action('elementor/loaded')) {
			add_action('admin_notices', [$this, 'admin_notice_missing_elementor']);
			return false;
		}

		if (defined('ELEMENTOR_VERSION') && !version_compare(ELEMENTOR_VERSION, ZFB_MODULES_MIN_ELEMENTOR_VERSION, '>=')) {
			add_action('admin_notices', [$this, 'admin_notice_minimum_elementor_version']);
			return false;
		}

		if (version_compare(PHP_VERSION, ZFB_MODULES_MIN_PHP_VERSION, '<')) {
			add_action('admin_notices', [$this, 'admin_notice_minimum_php_version']);
			return false;
		}

		return true;
	}

	public function register_category(\Elementor\Elements_Manager $elements_manager): void
	{
		$elements_manager->add_category(
			'zfb-modules',
			[
				'title' => esc_html__('Zona Franca de Bogotá', 'zfb-modules'),
				'icon' => 'fa fa-plug',
			]
		);
	}

	public function register_styles(): void
	{
		$tokens_path = ZFB_MODULES_PATH . 'assets/css/zfb-tokens.css';
		$tokens_ver  = file_exists($tokens_path) ? (string) filemtime($tokens_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-font-montserrat',
			'https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap',
			[],
			null
		);

		wp_register_style(
			'zfb-tokens',
			ZFB_MODULES_URL . 'assets/css/zfb-tokens.css',
			['zfb-font-montserrat'],
			$tokens_ver
		);

		$nav_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-navigation.css';
		$nav_css_ver  = file_exists($nav_css_path) ? (string) filemtime($nav_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-navigation',
			ZFB_MODULES_URL . 'assets/css/zfb-navigation.css',
			['zfb-tokens'],
			$nav_css_ver
		);

		$footer_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-footer.css';
		$footer_css_ver  = file_exists($footer_css_path) ? (string) filemtime($footer_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-footer',
			ZFB_MODULES_URL . 'assets/css/zfb-footer.css',
			['zfb-tokens'],
			$footer_css_ver
		);

		$cta_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-cta.css';
		$cta_css_ver  = file_exists($cta_css_path) ? (string) filemtime($cta_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-cta',
			ZFB_MODULES_URL . 'assets/css/zfb-cta.css',
			['zfb-tokens'],
			$cta_css_ver
		);

		$hero_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-hero.css';
		$hero_css_ver  = file_exists($hero_css_path) ? (string) filemtime($hero_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-hero',
			ZFB_MODULES_URL . 'assets/css/zfb-hero.css',
			['zfb-tokens'],
			$hero_css_ver
		);

		$eco_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-ecosystem.css';
		$eco_css_ver  = file_exists($eco_css_path) ? (string) filemtime($eco_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-ecosystem',
			ZFB_MODULES_URL . 'assets/css/zfb-ecosystem.css',
			['zfb-tokens'],
			$eco_css_ver
		);

		$stats_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-stats.css';
		$stats_css_ver  = file_exists($stats_css_path) ? (string) filemtime($stats_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-stats',
			ZFB_MODULES_URL . 'assets/css/zfb-stats.css',
			['zfb-tokens'],
			$stats_css_ver
		);

		$found_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-foundation.css';
		$found_css_ver  = file_exists($found_css_path) ? (string) filemtime($found_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-foundation',
			ZFB_MODULES_URL . 'assets/css/zfb-foundation.css',
			['zfb-tokens'],
			$found_css_ver
		);

		$tl_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-timeline.css';
		$tl_css_ver  = file_exists($tl_css_path) ? (string) filemtime($tl_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-timeline',
			ZFB_MODULES_URL . 'assets/css/zfb-timeline.css',
			['zfb-tokens'],
			$tl_css_ver
		);

		wp_register_style(
			'zfb-leaflet',
			'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css',
			[],
			'1.9.4'
		);

		$intl_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-international.css';
		$intl_css_ver  = file_exists($intl_css_path) ? (string) filemtime($intl_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-international',
			ZFB_MODULES_URL . 'assets/css/zfb-international.css',
			['zfb-tokens', 'zfb-leaflet'],
			$intl_css_ver
		);

		$certs_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-certifications.css';
		$certs_css_ver  = file_exists($certs_css_path) ? (string) filemtime($certs_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-certifications',
			ZFB_MODULES_URL . 'assets/css/zfb-certifications.css',
			['zfb-tokens'],
			$certs_css_ver
		);

		$gov_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-governance.css';
		$gov_css_ver  = file_exists($gov_css_path) ? (string) filemtime($gov_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-governance',
			ZFB_MODULES_URL . 'assets/css/zfb-governance.css',
			['zfb-tokens'],
			$gov_css_ver
		);

		$hc_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-hero-compact.css';
		$hc_css_ver  = file_exists($hc_css_path) ? (string) filemtime($hc_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-hero-compact',
			ZFB_MODULES_URL . 'assets/css/zfb-hero-compact.css',
			['zfb-tokens'],
			$hc_css_ver
		);

		$acc_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-accompaniment.css';
		$acc_css_ver  = file_exists($acc_css_path) ? (string) filemtime($acc_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-accompaniment',
			ZFB_MODULES_URL . 'assets/css/zfb-accompaniment.css',
			['zfb-tokens'],
			$acc_css_ver
		);

		$pa_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-practice-areas.css';
		$pa_css_ver  = file_exists($pa_css_path) ? (string) filemtime($pa_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-practice-areas',
			ZFB_MODULES_URL . 'assets/css/zfb-practice-areas.css',
			['zfb-tokens'],
			$pa_css_ver
		);

		$cf_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-contact-form.css';
		$cf_css_ver  = file_exists($cf_css_path) ? (string) filemtime($cf_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-contact-form',
			ZFB_MODULES_URL . 'assets/css/zfb-contact-form.css',
			['zfb-tokens'],
			$cf_css_ver
		);

		$steps_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-steps.css';
		$steps_css_ver  = file_exists($steps_css_path) ? (string) filemtime($steps_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-steps',
			ZFB_MODULES_URL . 'assets/css/zfb-steps.css',
			['zfb-tokens'],
			$steps_css_ver
		);

		$piciz_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-piciz.css';
		$piciz_css_ver  = file_exists($piciz_css_path) ? (string) filemtime($piciz_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-piciz',
			ZFB_MODULES_URL . 'assets/css/zfb-piciz.css',
			['zfb-tokens'],
			$piciz_css_ver
		);

		$cards_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-cards.css';
		$cards_css_ver  = file_exists($cards_css_path) ? (string) filemtime($cards_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-cards',
			ZFB_MODULES_URL . 'assets/css/zfb-cards.css',
			['zfb-tokens'],
			$cards_css_ver
		);

		$tech_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-technology.css';
		$tech_css_ver  = file_exists($tech_css_path) ? (string) filemtime($tech_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-technology',
			ZFB_MODULES_URL . 'assets/css/zfb-technology.css',
			['zfb-tokens'],
			$tech_css_ver
		);

		$frank_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-frank.css';
		$frank_css_ver  = file_exists($frank_css_path) ? (string) filemtime($frank_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-frank',
			ZFB_MODULES_URL . 'assets/css/zfb-frank.css',
			['zfb-tokens'],
			$frank_css_ver
		);

		$offer_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-offer.css';
		$offer_css_ver  = file_exists($offer_css_path) ? (string) filemtime($offer_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-offer',
			ZFB_MODULES_URL . 'assets/css/zfb-offer.css',
			['zfb-tokens'],
			$offer_css_ver
		);

		$port_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-portfolio.css';
		$port_css_ver  = file_exists($port_css_path) ? (string) filemtime($port_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-portfolio',
			ZFB_MODULES_URL . 'assets/css/zfb-portfolio.css',
			['zfb-tokens', 'zfb-leaflet'],
			$port_css_ver
		);

		$wo_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-warehouse-offer.css';
		$wo_css_ver  = file_exists($wo_css_path) ? (string) filemtime($wo_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-warehouse-offer',
			ZFB_MODULES_URL . 'assets/css/zfb-warehouse-offer.css',
			['zfb-tokens'],
			$wo_css_ver
		);

		$allies_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-allies.css';
		$allies_css_ver  = file_exists($allies_css_path) ? (string) filemtime($allies_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-allies',
			ZFB_MODULES_URL . 'assets/css/zfb-allies.css',
			['zfb-tokens'],
			$allies_css_ver
		);

		$oo_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-office-offer.css';
		$oo_css_ver  = file_exists($oo_css_path) ? (string) filemtime($oo_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-office-offer',
			ZFB_MODULES_URL . 'assets/css/zfb-office-offer.css',
			['zfb-tokens'],
			$oo_css_ver
		);

		$prod_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-products.css';
		$prod_css_ver  = file_exists($prod_css_path) ? (string) filemtime($prod_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-products',
			ZFB_MODULES_URL . 'assets/css/zfb-products.css',
			['zfb-tokens'],
			$prod_css_ver
		);

		$sc_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-success-cases.css';
		$sc_css_ver  = file_exists($sc_css_path) ? (string) filemtime($sc_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-success-cases',
			ZFB_MODULES_URL . 'assets/css/zfb-success-cases.css',
			['zfb-tokens'],
			$sc_css_ver
		);

		$hs_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-hyperscale.css';
		$hs_css_ver  = file_exists($hs_css_path) ? (string) filemtime($hs_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-hyperscale',
			ZFB_MODULES_URL . 'assets/css/zfb-hyperscale.css',
			['zfb-tokens'],
			$hs_css_ver
		);

		$mo_css_path = ZFB_MODULES_PATH . 'assets/css/zfb-maintenance-offer.css';
		$mo_css_ver  = file_exists($mo_css_path) ? (string) filemtime($mo_css_path) : ZFB_MODULES_VERSION;

		wp_register_style(
			'zfb-maintenance-offer',
			ZFB_MODULES_URL . 'assets/css/zfb-maintenance-offer.css',
			['zfb-tokens'],
			$mo_css_ver
		);
	}

	public function register_scripts(): void
	{
		$nav_js_path = ZFB_MODULES_PATH . 'assets/js/zfb-navigation.js';
		$nav_js_ver  = file_exists($nav_js_path) ? (string) filemtime($nav_js_path) : ZFB_MODULES_VERSION;

		wp_register_script(
			'zfb-navigation',
			ZFB_MODULES_URL . 'assets/js/zfb-navigation.js',
			[],
			$nav_js_ver,
			true
		);

		$footer_js_path = ZFB_MODULES_PATH . 'assets/js/zfb-footer.js';
		$footer_js_ver  = file_exists($footer_js_path) ? (string) filemtime($footer_js_path) : ZFB_MODULES_VERSION;

		wp_register_script(
			'zfb-footer',
			ZFB_MODULES_URL . 'assets/js/zfb-footer.js',
			[],
			$footer_js_ver,
			true
		);

		$cta_js_path = ZFB_MODULES_PATH . 'assets/js/zfb-cta.js';
		$cta_js_ver  = file_exists($cta_js_path) ? (string) filemtime($cta_js_path) : ZFB_MODULES_VERSION;

		wp_register_script(
			'zfb-cta',
			ZFB_MODULES_URL . 'assets/js/zfb-cta.js',
			[],
			$cta_js_ver,
			true
		);

		$hero_js_path = ZFB_MODULES_PATH . 'assets/js/zfb-hero.js';
		$hero_js_ver  = file_exists($hero_js_path) ? (string) filemtime($hero_js_path) : ZFB_MODULES_VERSION;

		wp_register_script(
			'zfb-hero',
			ZFB_MODULES_URL . 'assets/js/zfb-hero.js',
			[],
			$hero_js_ver,
			true
		);

		$eco_js_path = ZFB_MODULES_PATH . 'assets/js/zfb-ecosystem.js';
		$eco_js_ver  = file_exists($eco_js_path) ? (string) filemtime($eco_js_path) : ZFB_MODULES_VERSION;

		wp_register_script(
			'zfb-ecosystem',
			ZFB_MODULES_URL . 'assets/js/zfb-ecosystem.js',
			[],
			$eco_js_ver,
			true
		);

		$stats_js_path = ZFB_MODULES_PATH . 'assets/js/zfb-stats.js';
		$stats_js_ver  = file_exists($stats_js_path) ? (string) filemtime($stats_js_path) : ZFB_MODULES_VERSION;

		wp_register_script(
			'zfb-stats',
			ZFB_MODULES_URL . 'assets/js/zfb-stats.js',
			[],
			$stats_js_ver,
			true
		);

		$tl_js_path = ZFB_MODULES_PATH . 'assets/js/zfb-timeline.js';
		$tl_js_ver  = file_exists($tl_js_path) ? (string) filemtime($tl_js_path) : ZFB_MODULES_VERSION;

		wp_register_script(
			'zfb-timeline',
			ZFB_MODULES_URL . 'assets/js/zfb-timeline.js',
			[],
			$tl_js_ver,
			true
		);

		wp_register_script(
			'zfb-leaflet',
			'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
			[],
			'1.9.4',
			true
		);

		$intl_js_path = ZFB_MODULES_PATH . 'assets/js/zfb-international.js';
		$intl_js_ver  = file_exists($intl_js_path) ? (string) filemtime($intl_js_path) : ZFB_MODULES_VERSION;

		wp_register_script(
			'zfb-international',
			ZFB_MODULES_URL . 'assets/js/zfb-international.js',
			['zfb-leaflet'],
			$intl_js_ver,
			true
		);

		$gov_js_path = ZFB_MODULES_PATH . 'assets/js/zfb-governance.js';
		$gov_js_ver  = file_exists($gov_js_path) ? (string) filemtime($gov_js_path) : ZFB_MODULES_VERSION;

		wp_register_script(
			'zfb-governance',
			ZFB_MODULES_URL . 'assets/js/zfb-governance.js',
			[],
			$gov_js_ver,
			true
		);

		$cf_js_path = ZFB_MODULES_PATH . 'assets/js/zfb-contact-form.js';
		$cf_js_ver  = file_exists($cf_js_path) ? (string) filemtime($cf_js_path) : ZFB_MODULES_VERSION;

		wp_register_script(
			'zfb-contact-form',
			ZFB_MODULES_URL . 'assets/js/zfb-contact-form.js',
			[],
			$cf_js_ver,
			true
		);

		$steps_js_path = ZFB_MODULES_PATH . 'assets/js/zfb-steps.js';
		$steps_js_ver  = file_exists($steps_js_path) ? (string) filemtime($steps_js_path) : ZFB_MODULES_VERSION;

		wp_register_script(
			'zfb-steps',
			ZFB_MODULES_URL . 'assets/js/zfb-steps.js',
			[],
			$steps_js_ver,
			true
		);

		$piciz_js_path = ZFB_MODULES_PATH . 'assets/js/zfb-piciz.js';
		$piciz_js_ver  = file_exists($piciz_js_path) ? (string) filemtime($piciz_js_path) : ZFB_MODULES_VERSION;

		wp_register_script(
			'zfb-piciz',
			ZFB_MODULES_URL . 'assets/js/zfb-piciz.js',
			[],
			$piciz_js_ver,
			true
		);

		$tech_js_path = ZFB_MODULES_PATH . 'assets/js/zfb-technology.js';
		$tech_js_ver  = file_exists($tech_js_path) ? (string) filemtime($tech_js_path) : ZFB_MODULES_VERSION;

		wp_register_script(
			'zfb-technology',
			ZFB_MODULES_URL . 'assets/js/zfb-technology.js',
			[],
			$tech_js_ver,
			true
		);

		$port_js_path = ZFB_MODULES_PATH . 'assets/js/zfb-portfolio.js';
		$port_js_ver  = file_exists($port_js_path) ? (string) filemtime($port_js_path) : ZFB_MODULES_VERSION;

		wp_register_script(
			'zfb-portfolio',
			ZFB_MODULES_URL . 'assets/js/zfb-portfolio.js',
			['zfb-leaflet'],
			$port_js_ver,
			true
		);

		$allies_js_path = ZFB_MODULES_PATH . 'assets/js/zfb-allies.js';
		$allies_js_ver  = file_exists($allies_js_path) ? (string) filemtime($allies_js_path) : ZFB_MODULES_VERSION;

		wp_register_script(
			'zfb-allies',
			ZFB_MODULES_URL . 'assets/js/zfb-allies.js',
			[],
			$allies_js_ver,
			true
		);

		$prod_js_path = ZFB_MODULES_PATH . 'assets/js/zfb-products.js';
		$prod_js_ver  = file_exists($prod_js_path) ? (string) filemtime($prod_js_path) : ZFB_MODULES_VERSION;

		wp_register_script(
			'zfb-products',
			ZFB_MODULES_URL . 'assets/js/zfb-products.js',
			[],
			$prod_js_ver,
			true
		);

		$sc_js_path = ZFB_MODULES_PATH . 'assets/js/zfb-success-cases.js';
		$sc_js_ver  = file_exists($sc_js_path) ? (string) filemtime($sc_js_path) : ZFB_MODULES_VERSION;

		wp_register_script(
			'zfb-success-cases',
			ZFB_MODULES_URL . 'assets/js/zfb-success-cases.js',
			[],
			$sc_js_ver,
			true
		);

		$mo_js_path = ZFB_MODULES_PATH . 'assets/js/zfb-maintenance-offer.js';
		$mo_js_ver  = file_exists($mo_js_path) ? (string) filemtime($mo_js_path) : ZFB_MODULES_VERSION;

		wp_register_script(
			'zfb-maintenance-offer',
			ZFB_MODULES_URL . 'assets/js/zfb-maintenance-offer.js',
			[],
			$mo_js_ver,
			true
		);
	}

	public function register_widgets(\Elementor\Widgets_Manager $widgets_manager): void
	{
		if (Admin_Panel::is_module_enabled('navigation')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-navigation-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\Navigation_Widget());
		}

		if (Admin_Panel::is_module_enabled('hero')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-hero-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\Hero_Widget());
		}

		if (Admin_Panel::is_module_enabled('footer')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-footer-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\Footer_Widget());
		}

		if (Admin_Panel::is_module_enabled('cta')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-cta-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\CTA_Widget());
		}

		if (Admin_Panel::is_module_enabled('ecosystem')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-ecosystem-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\ZFB_Ecosystem_Widget());
		}

		if (Admin_Panel::is_module_enabled('stats')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-stats-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\ZFB_Stats_Widget());
		}

		if (Admin_Panel::is_module_enabled('foundation')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-foundation-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\ZFB_Foundation_Widget());
		}

		if (Admin_Panel::is_module_enabled('timeline')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-timeline-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\ZFB_Timeline_Widget());
		}

		if (Admin_Panel::is_module_enabled('international')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-international-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\ZFB_International_Widget());
		}

		if (Admin_Panel::is_module_enabled('certifications')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-certifications-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\ZFB_Certifications_Widget());
		}

		if (Admin_Panel::is_module_enabled('governance')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-governance-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\ZFB_Governance_Widget());
		}

		if (Admin_Panel::is_module_enabled('hero_compact')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-hero-compact-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\ZFB_Hero_Compact_Widget());
		}

		if (Admin_Panel::is_module_enabled('accompaniment')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-accompaniment-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\ZFB_Accompaniment_Widget());
		}

		if (Admin_Panel::is_module_enabled('practice_areas')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-practice-areas-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\ZFB_Practice_Areas_Widget());
		}

		if (Admin_Panel::is_module_enabled('contact_form')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-contact-form-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\ZFB_Contact_Form_Widget());
		}

		if (Admin_Panel::is_module_enabled('steps')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-steps-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\ZFB_Steps_Widget());
		}

		if (Admin_Panel::is_module_enabled('piciz')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-piciz-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\ZFB_Piciz_Widget());
		}

		if (Admin_Panel::is_module_enabled('cards')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-cards-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\ZFB_Cards_Widget());
		}

		if (Admin_Panel::is_module_enabled('technology')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-technology-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\ZFB_Technology_Widget());
		}

		if (Admin_Panel::is_module_enabled('frank')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-frank-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\ZFB_Frank_Widget());
		}

		if (Admin_Panel::is_module_enabled('offer')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-offer-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\ZFB_Offer_Widget());
		}

		if (Admin_Panel::is_module_enabled('portfolio')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-portfolio-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\ZFB_Portfolio_Widget());
		}

		if (Admin_Panel::is_module_enabled('warehouse_offer')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-warehouse-offer-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\ZFB_Warehouse_Offer_Widget());
		}

		if (Admin_Panel::is_module_enabled('allies')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-allies-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\ZFB_Allies_Widget());
		}

		if (Admin_Panel::is_module_enabled('office_offer')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-office-offer-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\ZFB_Office_Offer_Widget());
		}

		if (Admin_Panel::is_module_enabled('products')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-products-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\ZFB_Products_Widget());
		}

		if (Admin_Panel::is_module_enabled('success_cases')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-success-cases-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\ZFB_Success_Cases_Widget());
		}

		if (Admin_Panel::is_module_enabled('hyperscale')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-hyperscale-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\ZFB_Hyperscale_Widget());
		}

		if (Admin_Panel::is_module_enabled('maintenance_offer')) {
			require_once ZFB_MODULES_PATH . 'widgets/class-zfb-maintenance-offer-widget.php';
			$widgets_manager->register(new \ZFB_Modules\Widgets\ZFB_Maintenance_Offer_Widget());
		}
	}

	public function register_dynamic_tags(\Elementor\Core\DynamicTags\Manager $dynamic_tags_manager): void
	{
		$dynamic_tags_manager->register_group(
			'zfb-dynamic-fields',
			[
				'title' => esc_html__('ZFB Campos Dinámicos', 'zfb-modules'),
			]
		);

		require_once ZFB_MODULES_PATH . 'includes/dynamic-tags/class-zfb-dynamic-text-tag.php';
		require_once ZFB_MODULES_PATH . 'includes/dynamic-tags/class-zfb-dynamic-image-tag.php';
		require_once ZFB_MODULES_PATH . 'includes/dynamic-tags/class-zfb-dynamic-url-tag.php';
		require_once ZFB_MODULES_PATH . 'includes/dynamic-tags/class-zfb-dynamic-color-tag.php';
		require_once ZFB_MODULES_PATH . 'includes/dynamic-tags/class-zfb-dynamic-gallery-tag.php';
		require_once ZFB_MODULES_PATH . 'includes/dynamic-tags/class-zfb-dynamic-option-tag.php';

		$dynamic_tags_manager->register(new \ZFB_Modules\Dynamic_Tags\Text_Tag());
		$dynamic_tags_manager->register(new \ZFB_Modules\Dynamic_Tags\Image_Tag());
		$dynamic_tags_manager->register(new \ZFB_Modules\Dynamic_Tags\Url_Tag());
		$dynamic_tags_manager->register(new \ZFB_Modules\Dynamic_Tags\Color_Tag());
		$dynamic_tags_manager->register(new \ZFB_Modules\Dynamic_Tags\Gallery_Tag());
		$dynamic_tags_manager->register(new \ZFB_Modules\Dynamic_Tags\Option_Tag());
	}

	public function admin_notice_missing_elementor(): void
	{
		printf(
			'<div class="notice notice-warning is-dismissible"><p>%s</p></div>',
			esc_html__('ZFB Modules requiere que Elementor esté instalado y activo.', 'zfb-modules')
		);
	}

	public function admin_notice_minimum_elementor_version(): void
	{
		printf(
			'<div class="notice notice-warning is-dismissible"><p>%s</p></div>',
			sprintf(
				/* translators: %s: Minimum Elementor version */
				esc_html__('ZFB Modules requiere Elementor versión %s o superior.', 'zfb-modules'),
				esc_html(ZFB_MODULES_MIN_ELEMENTOR_VERSION)
			)
		);
	}

	public function admin_notice_minimum_php_version(): void
	{
		printf(
			'<div class="notice notice-warning is-dismissible"><p>%s</p></div>',
			sprintf(
				/* translators: %s: Minimum PHP version */
				esc_html__('ZFB Modules requiere PHP versión %s o superior.', 'zfb-modules'),
				esc_html(ZFB_MODULES_MIN_PHP_VERSION)
			)
		);
	}
}
