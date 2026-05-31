<?php
/**
 * Custom Quotes Controller
 *
 * @package CompanyAnalyticsReports
 */

namespace CompanyAnalyticsReports\API;

use Automattic\WooCommerce\Admin\API\Reports\Orders\Controller as OrdersController;

defined( 'ABSPATH' ) || exit;

/**
 * Custom Quotes Controller class
 */
class CustomQuotesController extends OrdersController {

	/**
	 * Route base
	 *
	 * @var string
	 */
	protected $rest_base = 'reports/custom-quotes';

	/**
	 * Get data from CustomQuotesQuery
	 *
	 * @param array $query_args Query arguments.
	 * @return mixed
	 */
	protected function get_datastore_data( $query_args = array() ) {
		$query = new CustomQuotesQuery( $query_args );
		return $query->get_data();
	}
}
