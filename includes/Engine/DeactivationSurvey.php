<?php
namespace RetailersManagement\Engine;

use RetailersManagement\Utils\SingletonTrait;

defined( 'ABSPATH' ) || exit;

/**
 * Wires the reusable Deactivation Intelligence client SDK into the plugin.
 *
 * The SDK is a thin, best-effort feedback client that runs only on the Plugins
 * screen. When the user deactivates the plugin it shows a short optional survey
 * asking why, sends the result to the central platform, then lets the
 * deactivation proceed. It never blocks or delays deactivation.
 *
 * The bundled SDK lives outside the autoloaded namespace, so it is required
 * explicitly rather than through the class autoloader.
 */
final class DeactivationSurvey {

	use SingletonTrait;

	/** Central platform base URL (no trailing slash). */
	private const API_URL = 'https://product-intelligence.flexacommerce.com';

	protected function __construct() {
		// Let a site turn the survey off entirely (e.g. privacy-conscious hosts).
		if ( ! apply_filters( 'retailers-management-for-woocommerce/deactivation_survey/enabled', true ) ) {
			return;
		}

		$sdk = FLEXA_TECH_RETAILERS_MANAGEMENT_PLUGIN_DIR . 'libraries/deactivation-intelligence/src/class-deactivation-intelligence.php';
		if ( ! is_readable( $sdk ) ) {
			return;
		}
		require_once $sdk;

		if ( ! class_exists( \Deactivation_Intelligence::class ) ) {
			return;
		}

		\Deactivation_Intelligence::init(
			apply_filters(
				'retailers-management-for-woocommerce/deactivation_survey/config',
				array(
					'product'     => 'retailers-management-for-woocommerce',
					'tier'        => 'free',
					'version'     => FLEXA_TECH_RETAILERS_MANAGEMENT_VERSION,
					'plugin_file' => FLEXA_TECH_RETAILERS_MANAGEMENT_BASE_NAME,
					'api_url'     => self::API_URL,
				)
			)
		);
	}
}
