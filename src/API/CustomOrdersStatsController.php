<?php
/**
 * Custom Orders Stats Controller
 *
 * @package CompanyAnalyticsReports
 */

namespace CompanyAnalyticsReports\API;

use Automattic\WooCommerce\Admin\API\Reports\Orders\Stats\Controller as OrdersStatsController;

defined( 'ABSPATH' ) || exit;

/**
 * Custom Orders Stats Controller class
 */
class CustomOrdersStatsController extends OrdersStatsController {

	/**
	 * Route base
	 *
	 * @var string
	 */
	protected $rest_base = 'reports/custom-orders/stats';

	/**
	 * Get data from CustomOrdersStatsQuery
	 *
	 * @param array $query_args Query arguments.
	 * @return mixed
	 */
	protected function get_datastore_data( $query_args = array() ) {
		$query = new CustomOrdersStatsQuery( $query_args );
		return $query->get_data();
	}
}
