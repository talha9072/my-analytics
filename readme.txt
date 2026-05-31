=== Company Analytics Reports ===
Contributors: company
Tags: woocommerce, analytics, reports, custom-reports
Requires at least: 6.0
Requires PHP: 7.4
Tested up to: 6.5
License: GPL-2.0+
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Custom Analytics reports that extend WooCommerce Analytics with Custom Orders and Custom Quotes reports.

== Description ==

Company Analytics Reports extends WooCommerce Analytics by adding two powerful new analytics reports:

- **Custom Orders**: A specialized analytics report for orders marked as custom orders, with all the power of WooCommerce Analytics
- **Custom Quotes**: A specialized analytics report for quotes, using the same rich features as WooCommerce Analytics

Both reports include:
- Summary cards with key metrics (Orders count, Net sales, Average order value, Average items per order)
- Interactive charts with date range comparisons
- Filterable data tables with sorting and pagination
- Export functionality to CSV
- Advanced filtering capabilities
- All WooCommerce Analytics features and styling

The plugin is built on WooCommerce's native analytics architecture and does not modify any core WooCommerce files.

== Key Features ==

✓ **Reuses WooCommerce Analytics Architecture**: No custom UI or simplified interfaces
✓ **Full Feature Parity**: Charts, filters, pagination, export, comparison, date selection
✓ **REST API**: RESTful endpoints for integration with custom dashboards
✓ **Update Safe**: Works with any WooCommerce version (uses only hooks and filters)
✓ **Production Ready**: Enterprise-grade code quality
✓ **Extensible**: Custom hooks for developers to extend functionality

== Installation ==

1. Upload the `company-analytics-reports` folder to `/wp-content/plugins/`
2. Activate the plugin in the Plugins menu
3. Go to WooCommerce > Analytics to see the new Custom Orders and Custom Quotes reports

== Usage ==

After activation, two new analytics reports will appear under WooCommerce Analytics:

- **Analytics > Custom Orders**: View analytics for orders with `_is_custom_order` meta set to 'yes'
- **Analytics > Custom Quotes**: View analytics for quotes with `_is_quote` meta set to 'yes'

To mark an order as a custom order, add order meta:
`update_post_meta( $order_id, '_is_custom_order', 'yes' );`

To mark an order as a quote, add order meta:
`update_post_meta( $order_id, '_is_quote', 'yes' );`

== Development ==

All REST endpoints are available for custom development:

- `GET /wp-json/wc-analytics/reports/custom-orders`
- `GET /wp-json/wc-analytics/reports/custom-orders/stats`
- `GET /wp-json/wc-analytics/reports/custom-quotes`
- `GET /wp-json/wc-analytics/reports/custom-quotes/stats`

All endpoints support the same parameters as WooCommerce's Orders analytics:
- `before`, `after` - Date range filtering
- `page`, `per_page` - Pagination
- `orderby`, `order` - Sorting
- `status_is`, `status_is_not` - Order status filtering
- `product_includes`, `product_excludes` - Product filtering
- And many more (same as Orders endpoint)

== Architecture ==

This plugin extends WooCommerce Analytics using only official extension points:

- `woocommerce_analytics_report_menu_items` filter - Register menu items
- `woocommerce_admin_rest_controllers` filter - Register REST controllers
- `woocommerce_data_stores` filter - Register data stores
- `admin_enqueue_scripts` action - Enqueue React components

No core WooCommerce files are modified, ensuring compatibility with all WooCommerce versions.

== File Structure ==

```
company-analytics-reports/
├── company-analytics-reports.php       Main plugin file
├── src/
│   ├── Bootstrap.php                   Plugin initialization
│   ├── Analytics/
│   │   └── MenuRegistration.php        Menu item registration
│   └── API/
│       ├── CustomOrdersQuery.php
│       ├── CustomOrdersStatsQuery.php
│       ├── CustomOrdersController.php
│       ├── CustomOrdersStatsController.php
│       ├── CustomOrdersDataStore.php
│       ├── CustomOrdersStatsDataStore.php
│       ├── CustomQuotesQuery.php
│       ├── CustomQuotesStatsQuery.php
│       ├── CustomQuotesController.php
│       ├── CustomQuotesStatsController.php
│       ├── CustomQuotesDataStore.php
│       └── CustomQuotesStatsDataStore.php
├── assets/
│   └── js/
│       ├── custom-orders-report.js
│       └── custom-quotes-report.js
└── readme.txt
```

== Requirements ==

- WordPress 6.0+
- WooCommerce 6.0+
- PHP 7.4+

== Frequently Asked Questions ==

= Will this work with future WooCommerce versions? =

Yes! This plugin uses only official extension points and hooks. It does not modify any core WooCommerce files, so it will continue to work with future versions.

= Can I customize the filtering behavior? =

Yes! You can extend the DataStore classes to implement custom filtering logic. All data retrieval goes through the DataStore classes, which are registered via the `woocommerce_data_stores` filter.

= Can I add custom columns to the reports? =

Yes! You can extend the Controllers to add custom response fields and modify the output format.

= Are the API endpoints documented? =

All endpoints use the same parameters and response format as WooCommerce's Orders analytics endpoints. Refer to the WooCommerce REST API documentation for parameter details.

== Changelog ==

= 1.0.0 =
- Initial release
- Custom Orders report
- Custom Quotes report
- Full WooCommerce Analytics feature parity

== Support ==

For support, please visit: https://example.com/support

== License ==

This plugin is licensed under the GPL-2.0+ license. See the license.txt file for details.
