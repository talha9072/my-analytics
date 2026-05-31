<?php
/**
 * Custom Quotes Stats Controller
 *
 * @package CompanyAnalyticsReports
 */

namespace CompanyAnalyticsReports\API;

use Automattic\WooCommerce\Admin\API\Reports\Orders\Stats\Controller as OrdersStatsController;

defined( 'ABSPATH' ) || exit;

/**
 * Custom Quotes Stats Controller class
 */
class CustomQuotesStatsController extends OrdersStatsController {

	/**
	 * Route base
	 *
	 * @var string
	 */
	protected $rest_base = 'reports/custom-quotes/stats';

	/**
	 * Get data from CustomQuotesStatsQuery
	 *
	 * @param array $query_args Query arguments.
	 * @return mixed
	 */
	protected function get_datastore_data( $query_args = array() ) {
		$query = new CustomQuotesStatsQuery( $query_args );
		return $query->get_data();
	}
}
