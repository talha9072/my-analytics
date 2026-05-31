<?php
/**
 * Bootstrap
 *
 * @package CompanyAnalyticsReports
 */

namespace CompanyAnalyticsReports;

defined( 'ABSPATH' ) || exit;

/**
 * Bootstrap class
 */
class Bootstrap {

	/**
	 * Initialize plugin components
	 */
	public static function init() {
		error_log( '[Bootstrap] ============================================' );
		error_log( '[Bootstrap] init() called' );
		error_log( '[Bootstrap] Time: ' . current_time( 'mysql' ) );

		self::load_dependencies();
		error_log( '[Bootstrap] ✓ All dependencies loaded' );

		self::setup_hooks();
		error_log( '[Bootstrap] ✓ All hooks registered' );
		error_log( '[Bootstrap] ============================================' );
	}

	/**
	 * Load required files
	 */
	private static function load_dependencies() {
		error_log( '[Bootstrap] Loading dependencies...' );

		error_log( '[Bootstrap]   - Loading MenuRegistration...' );
		require_once self::get_plugin_path() . '/src/Analytics/MenuRegistration.php';
		error_log( '[Bootstrap]   ✓ MenuRegistration loaded' );

		error_log( '[Bootstrap]   - Loading ReportFilters...' );
		require_once self::get_plugin_path() . '/src/Analytics/ReportFilters.php';
		error_log( '[Bootstrap]   ✓ ReportFilters loaded' );

		error_log( '[Bootstrap]   - Loading API classes...' );
		require_once self::get_plugin_path() . '/src/API/CustomOrdersQuery.php';
		require_once self::get_plugin_path() . '/src/API/CustomOrdersStatsQuery.php';
		require_once self::get_plugin_path() . '/src/API/CustomOrdersController.php';
		require_once self::get_plugin_path() . '/src/API/CustomOrdersStatsController.php';
		require_once self::get_plugin_path() . '/src/API/CustomOrdersDataStore.php';
		require_once self::get_plugin_path() . '/src/API/CustomOrdersStatsDataStore.php';
		require_once self::get_plugin_path() . '/src/API/CustomQuotesQuery.php';
		require_once self::get_plugin_path() . '/src/API/CustomQuotesStatsQuery.php';
		require_once self::get_plugin_path() . '/src/API/CustomQuotesController.php';
		require_once self::get_plugin_path() . '/src/API/CustomQuotesStatsController.php';
		require_once self::get_plugin_path() . '/src/API/CustomQuotesDataStore.php';
		require_once self::get_plugin_path() . '/src/API/CustomQuotesStatsDataStore.php';
		error_log( '[Bootstrap]   ✓ All API classes loaded' );
	}

	/**
	 * Setup hooks
	 */
	private static function setup_hooks() {
		error_log( '[Bootstrap] Setting up hooks...' );

		error_log( '[Bootstrap]   - Registering woocommerce_analytics_report_menu_items filter' );
		add_filter( 'woocommerce_analytics_report_menu_items', array( Analytics\MenuRegistration::class, 'register_menu_items' ), 10 );
		error_log( '[Bootstrap]   ✓ Filter registered' );

		error_log( '[Bootstrap]   - Registering woocommerce_admin_rest_controllers filter' );
		add_filter( 'woocommerce_admin_rest_controllers', array( self::class, 'register_controllers' ), 10 );
		error_log( '[Bootstrap]   ✓ Filter registered' );

		error_log( '[Bootstrap]   - Registering woocommerce_data_stores filter' );
		add_filter( 'woocommerce_data_stores', array( self::class, 'register_data_stores' ), 10 );
		error_log( '[Bootstrap]   ✓ Filter registered' );

		error_log( '[Bootstrap]   - Registering admin_enqueue_scripts actions' );
		add_action( 'admin_enqueue_scripts', array( self::class, 'enqueue_assets' ), 10 );
		add_action( 'admin_enqueue_scripts', array( self::class, 'localize_filter_data' ), 11 );
		error_log( '[Bootstrap]   ✓ Actions registered' );

		error_log( '[Bootstrap] All hooks setup complete!' );
	}

	/**
	 * Register REST controllers
	 *
	 * @param array $controllers Controllers to register.
	 * @return array
	 */
	public static function register_controllers( $controllers ) {
		error_log( '[Bootstrap::register_controllers] Called with ' . count( $controllers ) . ' controllers' );

		$custom_controllers = array(
			API\CustomOrdersController::class,
			API\CustomOrdersStatsController::class,
			API\CustomQuotesController::class,
			API\CustomQuotesStatsController::class,
		);

		$result = array_merge( $controllers, $custom_controllers );
		error_log( '[Bootstrap::register_controllers] Returning ' . count( $result ) . ' controllers' );

		return $result;
	}

	/**
	 * Register data stores
	 *
	 * @param array $data_stores Data stores to register.
	 * @return array
	 */
	public static function register_data_stores( $data_stores ) {
		error_log( '[Bootstrap::register_data_stores] Called with ' . count( $data_stores ) . ' data stores' );

		$result = array_merge(
			$data_stores,
			array(
				'report-custom-orders'       => API\CustomOrdersDataStore::class,
				'report-custom-orders-stats' => API\CustomOrdersStatsDataStore::class,
				'report-custom-quotes'       => API\CustomQuotesDataStore::class,
				'report-custom-quotes-stats' => API\CustomQuotesStatsDataStore::class,
			)
		);

		error_log( '[Bootstrap::register_data_stores] Returning ' . count( $result ) . ' data stores' );

		return $result;
	}

	/**
	 * Enqueue assets
	 */
	public static function enqueue_assets() {
		$screen = get_current_screen();
		if ( ! $screen || 'woocommerce_page_wc-admin' !== $screen->id ) {
			return;
		}

		error_log( '[Bootstrap::enqueue_assets] Enqueueing scripts for wc-admin page' );

		wp_enqueue_script(
			'company-analytics-custom-orders',
			self::get_plugin_url() . '/assets/js/custom-orders-report.js',
			array( 'wp-components', 'wp-data', 'wp-element', 'wp-i18n', 'wp-api-fetch', 'wc-admin-common' ),
			\CompanyAnalyticsReports::get_version(),
			true
		);

		error_log( '[Bootstrap::enqueue_assets] ✓ custom-orders-report.js enqueued' );

		wp_enqueue_script(
			'company-analytics-custom-quotes',
			self::get_plugin_url() . '/assets/js/custom-quotes-report.js',
			array( 'wp-components', 'wp-data', 'wp-element', 'wp-i18n', 'wp-api-fetch', 'wc-admin-common' ),
			\CompanyAnalyticsReports::get_version(),
			true
		);

		error_log( '[Bootstrap::enqueue_assets] ✓ custom-quotes-report.js enqueued' );
	}

	/**
	 * Localize filter data for React components
	 */
	public static function localize_filter_data() {
		$screen = get_current_screen();
		if ( ! $screen || 'woocommerce_page_wc-admin' !== $screen->id ) {
			return;
		}

		error_log( '[Bootstrap::localize_filter_data] Localizing filter data' );

		wp_localize_script(
			'company-analytics-custom-orders',
			'companyAnalyticsFilters',
			array(
				'customOrders' => array(
					'filters'          => Analytics\ReportFilters::get_custom_orders_filters(),
					'advancedFilters'  => Analytics\ReportFilters::get_custom_orders_advanced_filters(),
				),
				'customQuotes'  => array(
					'filters'          => Analytics\ReportFilters::get_custom_quotes_filters(),
					'advancedFilters'  => Analytics\ReportFilters::get_custom_quotes_advanced_filters(),
				),
			)
		);

		error_log( '[Bootstrap::localize_filter_data] ✓ Filter data localized' );
	}

	/**
	 * Get plugin path
	 *
	 * @return string
	 */
	private static function get_plugin_path() {
		return dirname( dirname( __FILE__ ) );
	}

	/**
	 * Get plugin URL
	 *
	 * @return string
	 */
	private static function get_plugin_url() {
		return plugins_url( '/', dirname( dirname( dirname( __FILE__ ) ) ) . '/company-analytics-reports.php' );
	}
}

