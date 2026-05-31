<?php
/**
 * Custom Orders Stats DataStore
 *
 * @package CompanyAnalyticsReports
 */

namespace CompanyAnalyticsReports\API;

use Automattic\WooCommerce\Admin\API\Reports\Orders\Stats\DataStore as OrdersStatsDataStore;

defined( 'ABSPATH' ) || exit;

/**
 * Custom Orders Stats DataStore class
 */
class CustomOrdersStatsDataStore extends OrdersStatsDataStore {

	/**
	 * Cache identifier
	 *
	 * @var string
	 */
	protected $cache_key = 'custom_orders_stats';

	/**
	 * Updates the database query with custom filters
	 *
	 * @param array $query_args Query arguments supplied by the user.
	 */
	protected function add_sql_query_params( $query_args ) {
		parent::add_sql_query_params( $query_args );

		global $wpdb;

		$order_stats_lookup_table = self::get_db_table_name();
		$order_meta_table         = $wpdb->postmeta;
		$order_table              = $wpdb->posts;

		if ( \Automattic\WooCommerce\Utilities\OrderUtil::custom_orders_table_usage_is_enabled() ) {
			$order_meta_table = $wpdb->prefix . 'wc_orders_meta';
		}

		$this->subquery->add_sql_clause(
			'join',
			"INNER JOIN {$order_table} ON {$order_stats_lookup_table}.order_id = {$order_table}.ID"
		);

		$this->subquery->add_sql_clause(
			'join',
			$wpdb->prepare(
				"LEFT JOIN {$order_meta_table} ON {$order_table}.ID = {$order_meta_table}." . ( \Automattic\WooCommerce\Utilities\OrderUtil::custom_orders_table_usage_is_enabled() ? 'order_id' : 'post_id' ) . " AND {$order_meta_table}.meta_key = %s",
				'_is_custom_order'
			)
		);

		$this->subquery->add_sql_clause(
			'where',
			$wpdb->prepare( "AND {$order_meta_table}.meta_value = %s", 'yes' )
		);
	}
}
