<?php
/**
 * Custom Orders Query
 *
 * @package CompanyAnalyticsReports
 */

namespace CompanyAnalyticsReports\API;

use Automattic\WooCommerce\Admin\API\Reports\GenericQuery;

defined( 'ABSPATH' ) || exit;

/**
 * Custom Orders Query class
 */
class CustomOrdersQuery extends GenericQuery {

	/**
	 * Specific query name
	 *
	 * @var string
	 */
	protected $name = 'custom-orders';

	/**
	 * Get the default allowed query vars
	 *
	 * @return array
	 */
	protected function get_default_query_vars() {
		return \WC_Object_Query::get_default_query_vars();
	}
}
