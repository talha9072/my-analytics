<?php
/**
 * Menu Registration
 *
 * @package CompanyAnalyticsReports
 */

namespace CompanyAnalyticsReports\Analytics;

defined( 'ABSPATH' ) || exit;

/**
 * Menu registration class
 */
class MenuRegistration {

	/**
	 * Register analytics menu items
	 *
	 * @param array $pages Pages to register.
	 * @return array
	 */
	public static function register_menu_items( $pages ) {
		error_log( '[MenuRegistration] register_menu_items() CALLED' );
		error_log( '[MenuRegistration] Input pages array:' );
		error_log( '[MenuRegistration] - Count: ' . count( $pages ) );

		if ( ! empty( $pages ) ) {
			error_log( '[MenuRegistration] - Last 3 items: ' . print_r( array_slice( $pages, -3 ), true ) );
		}

		$pages[] = array(
			'id'     => 'company-analytics-custom-orders',
			'title'  => __( 'Custom Orders', 'company-analytics-reports' ),
			'parent' => 'woocommerce',
			'path'   => '/custom-orders',
		);

		error_log( '[MenuRegistration] ✓ Custom Orders menu item added' );

		$pages[] = array(
			'id'     => 'company-analytics-custom-quotes',
			'title'  => __( 'Custom Quotes', 'company-analytics-reports' ),
			'parent' => 'woocommerce',
			'path'   => '/custom-quotes',
		);

		error_log( '[MenuRegistration] ✓ Custom Quotes menu item added' );
		error_log( '[MenuRegistration] FINAL OUTPUT:' );
		error_log( '[MenuRegistration] - Output pages count: ' . count( $pages ) );
		error_log( '[MenuRegistration] - Last 2 items added:' );
		$last_two = array_slice( $pages, -2 );
		foreach ( $last_two as $key => $page ) {
			error_log( '[MenuRegistration]   [' . $key . '] ID: ' . $page['id'] . ', Path: ' . $page['path'] );
		}

		error_log( '[MenuRegistration] ✓ RETURNING ' . count( $pages ) . ' pages' );

		return $pages;
	}
}
