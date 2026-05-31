# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2024-01-15

### Added
- Initial plugin release
- Custom Orders analytics report
  - Displays orders marked with `_is_custom_order` meta
  - Full WooCommerce Analytics feature parity
  - Summary cards with key metrics
  - Interactive charts with date range comparison
  - Filterable data table with sorting and pagination
  - Export functionality to CSV
  - Advanced filtering capabilities

- Custom Quotes analytics report
  - Displays orders marked with `_is_quote` meta
  - Identical features to Custom Orders
  - Same UI, charts, filters, and export

- REST API endpoints
  - `GET /wp-json/wc-analytics/reports/custom-orders`
  - `GET /wp-json/wc-analytics/reports/custom-orders/stats`
  - `GET /wp-json/wc-analytics/reports/custom-quotes`
  - `GET /wp-json/wc-analytics/reports/custom-quotes/stats`

- Integration with WooCommerce Analytics
  - Menu items under Analytics dropdown
  - Full compatibility with WooCommerce 6.0+
  - Uses only official hooks and filters
  - Update-safe architecture

### Technical Details
- No modifications to WooCommerce core
- Uses only official extension points:
  - `woocommerce_analytics_report_menu_items`
  - `woocommerce_admin_rest_controllers`
  - `woocommerce_data_stores`
  - `admin_enqueue_scripts`

- Extends WooCommerce's native architecture:
  - Custom Controllers extend GenericController
  - Custom DataStores extend OrdersDataStore
  - Custom Queries extend GenericQuery
  - React components reuse WooCommerce styling

### Requirements
- WordPress 6.0+
- WooCommerce 6.0+
- PHP 7.4+
- MySQL 5.7+ (or MariaDB 10.3+)

## Future Releases

### Planned for v1.1.0
- [ ] Advanced export options (Excel, PDF)
- [ ] Email report scheduling
- [ ] Custom comparison periods
- [ ] Additional analytics metrics
- [ ] Performance optimizations

### Planned for v2.0.0
- [ ] Multi-language support
- [ ] Custom fields in reports
- [ ] Webhook integration
- [ ] Real-time data updates
- [ ] Custom dashboard widgets
