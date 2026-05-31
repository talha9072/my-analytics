<?php
/**
 * Custom Orders Controller
 *
 * @package CompanyAnalyticsReports
 */

namespace CompanyAnalyticsReports\API;

use Automattic\WooCommerce\Admin\API\Reports\Orders\Controller as OrdersController;

defined( 'ABSPATH' ) || exit;

/**
 * Custom Orders Controller class
 */
class CustomOrdersController extends OrdersController {

	/**
	 * Route base
	 *
	 * @var string
	 */
	protected $rest_base = 'reports/custom-orders';

	/**
	 * Get data from CustomOrdersQuery
	 *
	 * @param array $query_args Query arguments.
	 * @return mixed
	 */
	protected function get_datastore_data( $query_args = array() ) {
		$query = new CustomOrdersQuery( $query_args );
		return $query->get_data();
	}
}
