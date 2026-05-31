<?php
/**
 * Custom Quotes Stats Query
 *
 * @package CompanyAnalyticsReports
 */

namespace CompanyAnalyticsReports\API;

use Automattic\WooCommerce\Admin\API\Reports\GenericQuery;

defined( 'ABSPATH' ) || exit;

/**
 * Custom Quotes Stats Query class
 */
class CustomQuotesStatsQuery extends GenericQuery {

	/**
	 * Specific query name
	 *
	 * @var string
	 */
	protected $name = 'custom-quotes-stats';

	/**
	 * Get the default allowed query vars
	 *
	 * @return array
	 */
	protected function get_default_query_vars() {
		return array(
			'fields' => array(
				'net_revenue',
				'avg_order_value',
				'orders_count',
				'avg_items_per_order',
				'num_items_sold',
			),
		);
	}
}
