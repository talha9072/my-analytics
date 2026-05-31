<?php
/**
 * Report Filters Configuration
 *
 * @package CompanyAnalyticsReports
 */

namespace CompanyAnalyticsReports\Analytics;

defined( 'ABSPATH' ) || exit;

/**
 * ReportFilters class - defines filters for analytics reports
 */
class ReportFilters {

	/**
	 * Get filters for Custom Orders report
	 *
	 * @return array
	 */
	public static function get_custom_orders_filters() {
		return array(
			array(
				'label'  => __( 'Order Status', 'company-analytics-reports' ),
				'param'  => 'status_is',
				'type'   => 'search',
				'rules'  => array(
					array(
						'value'  => 'completed',
						'label'  => __( 'Completed', 'company-analytics-reports' ),
					),
					array(
						'value'  => 'processing',
						'label'  => __( 'Processing', 'company-analytics-reports' ),
					),
					array(
						'value'  => 'pending',
						'label'  => __( 'Pending', 'company-analytics-reports' ),
					),
					array(
						'value'  => 'on-hold',
						'label'  => __( 'On Hold', 'company-analytics-reports' ),
					),
					array(
						'value'  => 'cancelled',
						'label'  => __( 'Cancelled', 'company-analytics-reports' ),
					),
					array(
						'value'  => 'refunded',
						'label'  => __( 'Refunded', 'company-analytics-reports' ),
					),
					array(
						'value'  => 'failed',
						'label'  => __( 'Failed', 'company-analytics-reports' ),
					),
				),
			),
			array(
				'label'  => __( 'Product', 'company-analytics-reports' ),
				'param'  => 'product_includes',
				'type'   => 'search',
				'rules'  => array(),
			),
			array(
				'label'  => __( 'Coupon', 'company-analytics-reports' ),
				'param'  => 'coupon_includes',
				'type'   => 'search',
				'rules'  => array(),
			),
			array(
				'label'  => __( 'Customer Type', 'company-analytics-reports' ),
				'param'  => 'customer_type',
				'type'   => 'select',
				'rules'  => array(
					array(
						'value'  => 'new',
						'label'  => __( 'New', 'company-analytics-reports' ),
					),
					array(
						'value'  => 'returning',
						'label'  => __( 'Returning', 'company-analytics-reports' ),
					),
				),
			),
		);
	}

	/**
	 * Get advanced filters for Custom Orders report
	 *
	 * @return array
	 */
	public static function get_custom_orders_advanced_filters() {
		return array(
			'match'    => array(
				'labels' => array(
					'all'  => __( 'Match all', 'company-analytics-reports' ),
					'any'  => __( 'Match any', 'company-analytics-reports' ),
				),
				'rules'  => array(),
			),
			'filters'  => array(),
		);
	}

	/**
	 * Get filters for Custom Quotes report
	 *
	 * @return array
	 */
	public static function get_custom_quotes_filters() {
		return array(
			array(
				'label'  => __( 'Order Status', 'company-analytics-reports' ),
				'param'  => 'status_is',
				'type'   => 'search',
				'rules'  => array(
					array(
						'value'  => 'completed',
						'label'  => __( 'Completed', 'company-analytics-reports' ),
					),
					array(
						'value'  => 'processing',
						'label'  => __( 'Processing', 'company-analytics-reports' ),
					),
					array(
						'value'  => 'pending',
						'label'  => __( 'Pending', 'company-analytics-reports' ),
					),
					array(
						'value'  => 'on-hold',
						'label'  => __( 'On Hold', 'company-analytics-reports' ),
					),
					array(
						'value'  => 'cancelled',
						'label'  => __( 'Cancelled', 'company-analytics-reports' ),
					),
					array(
						'value'  => 'refunded',
						'label'  => __( 'Refunded', 'company-analytics-reports' ),
					),
					array(
						'value'  => 'failed',
						'label'  => __( 'Failed', 'company-analytics-reports' ),
					),
				),
			),
			array(
				'label'  => __( 'Product', 'company-analytics-reports' ),
				'param'  => 'product_includes',
				'type'   => 'search',
				'rules'  => array(),
			),
			array(
				'label'  => __( 'Customer Type', 'company-analytics-reports' ),
				'param'  => 'customer_type',
				'type'   => 'select',
				'rules'  => array(
					array(
						'value'  => 'new',
						'label'  => __( 'New', 'company-analytics-reports' ),
					),
					array(
						'value'  => 'returning',
						'label'  => __( 'Returning', 'company-analytics-reports' ),
					),
				),
			),
		);
	}

	/**
	 * Get advanced filters for Custom Quotes report
	 *
	 * @return array
	 */
	public static function get_custom_quotes_advanced_filters() {
		return array(
			'match'    => array(
				'labels' => array(
					'all'  => __( 'Match all', 'company-analytics-reports' ),
					'any'  => __( 'Match any', 'company-analytics-reports' ),
				),
				'rules'  => array(),
			),
			'filters'  => array(),
		);
	}
}
