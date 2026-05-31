<?php
/**
 * Custom Quotes Query
 *
 * @package CompanyAnalyticsReports
 */

namespace CompanyAnalyticsReports\API;

use Automattic\WooCommerce\Admin\API\Reports\GenericQuery;

defined( 'ABSPATH' ) || exit;

/**
 * Custom Quotes Query class
 */
class CustomQuotesQuery extends GenericQuery {

	/**
	 * Specific query name
	 *
	 * @var string
	 */
	protected $name = 'custom-quotes';

	/**
	 * Get the default allowed query vars
	 *
	 * @return array
	 */
	protected function get_default_query_vars() {
		return \WC_Object_Query::get_default_query_vars();
	}
}
