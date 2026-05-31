<?php
/**
 * Plugin Name: Company Analytics Reports
 * Plugin URI: https://example.com/company-analytics-reports
 * Description: Custom Analytics reports (Custom Orders, Custom Quotes) that extend WooCommerce Analytics
 * Version: 1.0.0
 * Author: Company
 * Author URI: https://example.com
 * License: GPL-2.0+
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Domain: company-analytics-reports
 * Text Domain: company-analytics-reports
 * Requires Plugins: woocommerce
 * Requires: 6.0
 * Requires PHP: 7.4
 *
 * @package CompanyAnalyticsReports
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'CompanyAnalyticsReports' ) ) {

	/**
	 * Main plugin class
	 */
	class CompanyAnalyticsReports {

		/**
		 * Plugin version
		 */
		const VERSION = '1.0.0';

		/**
		 * Plugin path
		 */
		const PLUGIN_PATH = __DIR__;

		/**
		 * Plugin URL
		 */
		const PLUGIN_URL = __FILE__;

		/**
		 * Singleton instance
		 *
		 * @var CompanyAnalyticsReports
		 */
		private static $instance = null;

		/**
		 * Get singleton instance
		 *
		 * @return CompanyAnalyticsReports
		 */
		public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}
			return self::$instance;
		}

		/**
		 * Constructor
		 */
		private function __construct() {
			$this->hooks();
		}

		/**
		 * Setup hooks
		 */
		private function hooks() {
			add_action( 'plugins_loaded', array( $this, 'init' ), 10 );
		}

		/**
		 * Initialize plugin
		 */
		public function init() {
		error_log( '[CompanyAnalyticsReports] init() called at ' . current_time( 'mysql' ) );

		if ( ! $this->check_dependencies() ) {
			error_log( '[CompanyAnalyticsReports] Dependencies check failed!' );
			return;
		}

		error_log( '[CompanyAnalyticsReports] Dependencies OK' );

		$this->load_textdomain();
		error_log( '[CompanyAnalyticsReports] Text domain loaded' );

		$this->includes();
		error_log( '[CompanyAnalyticsReports] Includes and Bootstrap initialization complete' );

		// Show admin notice
		add_action( 'admin_notices', array( $this, 'show_debug_notice' ) );
	}

	/**
	 * Check plugin dependencies
	 *
	 * @return bool
	 */
	private function check_dependencies() {
		if ( ! function_exists( 'WC' ) ) {
			error_log( '[CompanyAnalyticsReports] ✗ WC() function not found - WooCommerce may not be active' );
			return false;
		}

		error_log( '[CompanyAnalyticsReports] ✓ WC() function found' );
		error_log( '[CompanyAnalyticsReports] ✓ All dependencies verified' );

		return true;
	}

	/**
	 * Load plugin text domain
	 */
	private function load_textdomain() {
			load_plugin_textdomain(
				'company-analytics-reports',
				false,
				dirname( plugin_basename( __FILE__ ) ) . '/languages'
			);
		}

		/**
		 * Include required files
		 */
		private function includes() {
		error_log( '[CompanyAnalyticsReports] Including Bootstrap...' );
		require_once self::PLUGIN_PATH . '/src/Bootstrap.php';
		error_log( '[CompanyAnalyticsReports] Bootstrap file included' );

		\CompanyAnalyticsReports\Bootstrap::init();
		error_log( '[CompanyAnalyticsReports] Bootstrap::init() called' );
	}

	/**
	 * Show debug notice
	 */
	public function show_debug_notice() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}

		?>
		<div class="notice notice-success is-dismissible">
			<p>
				<strong>✅ Company Analytics Reports - Debug Info:</strong><br/>
				✅ Plugin loaded<br/>
				✅ Dependencies verified<br/>
				✅ Bootstrap initialized<br/>
				✅ Menu filter hook registered<br/>
				<br/>
				<small>Check WordPress debug.log for detailed trace.</small>
			</p>
		</div>
		<?php
	}

	/**
	 * Get plugin path
	 *
	 * @return string
	 */
	public static function get_plugin_path() {
			return self::PLUGIN_PATH;
		}

		/**
		 * Get plugin URL
		 *
		 * @return string
		 */
		public static function get_plugin_url() {
			return plugins_url( '/', self::PLUGIN_URL );
		}

		/**
		 * Get plugin version
		 *
		 * @return string
		 */
		public static function get_version() {
			return self::VERSION;
		}
	}

	CompanyAnalyticsReports::get_instance();
}
