# Company Analytics Reports - Architecture Documentation

## Overview

Company Analytics Reports extends WooCommerce Analytics by adding two new reports:
1. **Custom Orders** - Analytics for orders marked with `_is_custom_order` meta
2. **Custom Quotes** - Analytics for orders marked with `_is_quote` meta

Both reports use the exact same UI, features, and architecture as WooCommerce's native Orders Analytics.

## Plugin Architecture

### Initialization Flow

```
company-analytics-reports.php (Main Plugin)
    ↓
CompanyAnalyticsReports class
    ↓
plugins_loaded hook
    ↓
Bootstrap::init()
    ↓
    ├── Load all class files
    ├── Register hooks:
    │   ├── woocommerce_analytics_report_menu_items filter
    │   ├── woocommerce_admin_rest_controllers filter
    │   ├── woocommerce_data_stores filter
    │   └── admin_enqueue_scripts action
    └── Initialize Analytics components
```

### Data Flow for Custom Orders

```
User clicks "Custom Orders" menu
    ↓
Browser navigates to: /wp-admin/admin.php?page=wc-admin&path=/analytics/custom-orders
    ↓
React component loads (custom-orders-report.js)
    ↓
Component fetches: GET /wp-json/wc-analytics/reports/custom-orders
    ↓
REST routing
    ↓
CustomOrdersController::get_items()
    ↓
prepare_reports_query() - Maps query parameters
    ↓
get_datastore_data() - Instantiates CustomOrdersQuery
    ↓
CustomOrdersQuery::get_data()
    ↓
Loads 'report-custom-orders' data store
    ↓
CustomOrdersDataStore::get_data()
    ├── Calls parent DataStore::get_data()
    ├── Adds SQL filtering via add_sql_query_params()
    ├── Filters to only include orders with _is_custom_order = 'yes'
    └── Returns filtered results
    ↓
apply_filters( 'woocommerce_analytics_custom_orders_select_query' )
    ↓
Controller::prepare_item_for_response() - Formats each item
    ↓
apply_filters( 'woocommerce_rest_prepare_report_custom_orders' )
    ↓
REST response sent to frontend
    ↓
React component renders table, cards, chart
```

## Core Components

### 1. Menu Registration

**File**: `src/Analytics/MenuRegistration.php`

```php
class MenuRegistration {
    public static function register_menu_items( $pages ) {
        // Adds Custom Orders and Custom Quotes to analytics menu
    }
}
```

**Hooked via**: `woocommerce_analytics_report_menu_items` filter

**Output**: 
- Menu item: Analytics > Custom Orders → `/analytics/custom-orders`
- Menu item: Analytics > Custom Quotes → `/analytics/custom-quotes`

### 2. Query Classes

**Custom Orders**:
- `src/API/CustomOrdersQuery.php` - Extends `GenericQuery`, sets `$name = 'custom-orders'`
- `src/API/CustomOrdersStatsQuery.php` - Extends `GenericQuery`, sets `$name = 'custom-orders-stats'`

**Custom Quotes**:
- `src/API/CustomQuotesQuery.php` - Extends `GenericQuery`, sets `$name = 'custom-quotes'`
- `src/API/CustomQuotesStatsQuery.php` - Extends `GenericQuery`, sets `$name = 'custom-quotes-stats'`

Purpose: Map the query name to the correct data store. WooCommerce loads the data store as `'report-' . $name`.

### 3. REST Controllers

**Custom Orders**:
- `src/API/CustomOrdersController.php` - Extends `Orders\Controller`
  - REST base: `reports/custom-orders`
  - Endpoint: `GET /wp-json/wc-analytics/reports/custom-orders`

- `src/API/CustomOrdersStatsController.php` - Extends `Orders\Stats\Controller`
  - REST base: `reports/custom-orders/stats`
  - Endpoint: `GET /wp-json/wc-analytics/reports/custom-orders/stats`

**Custom Quotes**:
- `src/API/CustomQuotesController.php` - Extends `Orders\Controller`
  - REST base: `reports/custom-quotes`
  - Endpoint: `GET /wp-json/wc-analytics/reports/custom-quotes`

- `src/API/CustomQuotesStatsController.php` - Extends `Orders\Stats\Controller`
  - REST base: `reports/custom-quotes/stats`
  - Endpoint: `GET /wp-json/wc-analytics/reports/custom-quotes/stats`

Purpose: Handle REST requests, validate parameters, format responses.

### 4. Data Stores

**Custom Orders**:
- `src/API/CustomOrdersDataStore.php` - Extends `Orders\DataStore`
- `src/API/CustomOrdersStatsDataStore.php` - Extends `Orders\Stats\DataStore`

**Custom Quotes**:
- `src/API/CustomQuotesDataStore.php` - Extends `Orders\DataStore`
- `src/API/CustomQuotesStatsDataStore.php` - Extends `Orders\Stats\DataStore`

Purpose: Execute database queries with custom filtering.

Key Method: `add_sql_query_params($query_args)`
- Called by parent class's `get_data()` method
- Adds additional SQL JOINs and WHERE clauses
- Filters to orders with specific meta values:
  - Custom Orders: `meta_key='_is_custom_order' AND meta_value='yes'`
  - Custom Quotes: `meta_key='_is_quote' AND meta_value='yes'`

### 5. React Components

- `assets/js/custom-orders-report.js` - Custom Orders analytics UI
- `assets/js/custom-quotes-report.js` - Custom Quotes analytics UI

Purpose: Render the analytics page with charts, tables, filters, etc.

These components:
- Fetch data from REST endpoints
- Use WooCommerce's built-in components
- Reuse the styling and layout of Orders Analytics
- Handle loading states and error handling

## Registration and Hooks

### Bootstrap Flow

1. **Menu Registration**
   ```php
   add_filter( 'woocommerce_analytics_report_menu_items', 
       [ Analytics\MenuRegistration::class, 'register_menu_items' ] )
   ```
   Registers new menu items visible in Analytics dropdown

2. **REST Controllers**
   ```php
   add_filter( 'woocommerce_admin_rest_controllers', 
       [ Bootstrap::class, 'register_controllers' ] )
   ```
   Registers 4 REST controllers:
   - CustomOrdersController
   - CustomOrdersStatsController
   - CustomQuotesController
   - CustomQuotesStatsController

3. **Data Stores**
   ```php
   add_filter( 'woocommerce_data_stores', 
       [ Bootstrap::class, 'register_data_stores' ] )
   ```
   Registers 4 data stores:
   - `report-custom-orders` → CustomOrdersDataStore
   - `report-custom-orders-stats` → CustomOrdersStatsDataStore
   - `report-custom-quotes` → CustomQuotesDataStore
   - `report-custom-quotes-stats` → CustomQuotesStatsDataStore

4. **Assets**
   ```php
   add_action( 'admin_enqueue_scripts', 
       [ Bootstrap::class, 'enqueue_assets' ] )
   ```
   Enqueues React components on WooCommerce Admin pages

## How to Mark Orders

### Custom Orders

Mark an order as a custom order:
```php
update_post_meta( $order_id, '_is_custom_order', 'yes' );
```

Unmark:
```php
delete_post_meta( $order_id, '_is_custom_order' );
```

### Custom Quotes

Mark an order as a quote:
```php
update_post_meta( $order_id, '_is_quote', 'yes' );
```

Unmark:
```php
delete_post_meta( $order_id, '_is_quote' );
```

## REST API Endpoints

### Custom Orders Endpoints

#### List Orders
```
GET /wp-json/wc-analytics/reports/custom-orders?after=2024-01-01&before=2024-12-31
```

Parameters (same as Orders endpoint):
- `after` - ISO8601 date (e.g., 2024-01-01T00:00:00)
- `before` - ISO8601 date
- `page` - Page number (default: 1)
- `per_page` - Items per page (default: 10, max: 100)
- `orderby` - Sort column (default: date)
- `order` - Sort direction (asc|desc, default: desc)
- `status_is` - Include statuses (array)
- `status_is_not` - Exclude statuses (array)
- `product_includes` - Filter by products (array)
- `product_excludes` - Exclude products (array)
- `coupon_includes` - Filter by coupons (array)
- `coupon_excludes` - Exclude coupons (array)

Response:
```json
{
  "data": [
    {
      "order_id": 123,
      "order_number": "123",
      "date_created": "2024-01-15T10:30:00",
      "status": "completed",
      "customer_id": 456,
      "net_total": 99.99,
      "num_items_sold": 2,
      "customer_type": "returning",
      "extended_info": {
        "customer": { "name": "John Doe" },
        "products": [ { "id": 1, "name": "Product A", "quantity": 1 } ],
        "coupons": [ { "id": 1, "code": "SAVE10" } ],
        "attribution": { "origin": "direct" }
      }
    }
  ],
  "total": 50,
  "pages": 5,
  "page_no": 1
}
```

#### Get Statistics
```
GET /wp-json/wc-analytics/reports/custom-orders/stats?after=2024-01-01&before=2024-12-31&interval=monthly
```

Additional parameters:
- `interval` - Time grouping (daily|weekly|monthly)
- `fields` - Specific fields to return (array)
- `segmentby` - Segment data by (product|coupon|customer|order_status)

Response:
```json
{
  "totals": {
    "orders_count": 100,
    "net_revenue": 5000.00,
    "avg_order_value": 50.00,
    "avg_items_per_order": 2.5,
    "num_items_sold": 250,
    "gross_sales": 6000.00,
    "coupons": 500.00,
    "refunds": 0,
    "taxes": 750.00,
    "shipping": 100.00,
    "total_customers": 80,
    "products": 15
  },
  "intervals": [
    {
      "interval": "2024-01-01 00:00:00",
      "date_start": "2024-01-01T00:00:00",
      "date_end": "2024-01-31T23:59:59",
      "subtotals": {
        "orders_count": 10,
        "net_revenue": 500.00,
        ...
      }
    }
  ]
}
```

### Custom Quotes Endpoints

Same structure as Custom Orders, but:
- `/wp-json/wc-analytics/reports/custom-quotes`
- `/wp-json/wc-analytics/reports/custom-quotes/stats`

## Extending the Plugin

### Adding Custom Filters

1. Create a new DataStore extending `CustomOrdersDataStore`
2. Override `add_sql_query_params()` to add custom WHERE clauses
3. Register via the `woocommerce_data_stores` filter

Example: Filter by date range only (exclude quotes older than 30 days)
```php
class CustomOrdersFrom30DaysDataStore extends CustomOrdersDataStore {
    protected function add_sql_query_params( $query_args ) {
        parent::add_sql_query_params( $query_args );
        
        global $wpdb;
        $table = self::get_db_table_name();
        
        $this->subquery->add_sql_clause(
            'where',
            $wpdb->prepare(
                "AND {$table}.date_created > DATE_SUB(NOW(), INTERVAL 30 DAY)"
            )
        );
    }
}
```

### Adding Custom Response Fields

1. Extend the Controller class
2. Override `prepare_item_for_response()` to add fields
3. Register via the `woocommerce_admin_rest_controllers` filter

Example: Add custom field to each order
```php
class CustomOrdersControllerWithExtra extends CustomOrdersController {
    public function prepare_item_for_response( $report, $request ) {
        $response = parent::prepare_item_for_response( $report, $request );
        
        $data = $response->get_data();
        $data['custom_field'] = get_post_meta( $report['order_id'], '_custom_field', true );
        $response->set_data( $data );
        
        return $response;
    }
}
```

### Using WooCommerce Filters

Available filters for extending the data:

```php
// Modify query arguments before execution
apply_filters( 'woocommerce_analytics_custom_orders_query_args', $args );

// Modify query results after execution
apply_filters( 'woocommerce_analytics_custom_orders_select_query', $results, $args );

// Modify REST response
apply_filters( 'woocommerce_rest_prepare_report_custom_orders', $response, $report, $request );

// Modify stats REST response
apply_filters( 'woocommerce_rest_prepare_report_custom_orders_stats', $response, $report, $request );
```

## Performance Considerations

1. **Caching**: WooCommerce Analytics automatically caches results using transients. Cache keys:
   - Custom Orders: `woocommerce_report_custom_orders_{hash}`
   - Custom Orders Stats: `woocommerce_report_custom_orders_stats_{hash}`
   - Custom Quotes: `woocommerce_report_custom_quotes_{hash}`
   - Custom Quotes Stats: `woocommerce_report_custom_quotes_stats_{hash}`

2. **Database Indexes**: Ensure these columns have indexes:
   - `wp_postmeta.meta_key` and `wp_postmeta.meta_value` (for custom orders/quotes)
   - `wp_wc_order_stats.date_created` (for date filtering)
   - `wp_wc_order_stats.customer_id` (for customer filtering)

3. **Query Optimization**: The DataStore classes use the SqlQuery builder to construct efficient queries with proper JOINs and WHERE clauses.

## Troubleshooting

### Custom Orders/Quotes not showing data

1. Verify orders are marked with meta:
   ```sql
   SELECT * FROM wp_postmeta WHERE meta_key = '_is_custom_order' AND meta_value = 'yes';
   ```

2. Check that WooCommerce Analytics is enabled:
   - Go to WooCommerce > Settings > Advanced > Analytics
   - Ensure "Enable Analytics" is checked

3. Verify the REST endpoints work:
   ```bash
   curl 'https://yourdomain.com/wp-json/wc-analytics/reports/custom-orders'
   ```

### Menu items not showing

1. Clear all caches
2. Verify WooCommerce Admin is active:
   ```php
   if ( ! function_exists( 'wc_admin_register_page' ) ) {
       echo 'WooCommerce Admin is not loaded';
   }
   ```

### React component not rendering

1. Check browser console for JavaScript errors
2. Verify assets are enqueued on admin page
3. Check that `wp.data` and `wp.element` globals are available

## Update Compatibility

This plugin uses only official WooCommerce hooks and filters:
- `woocommerce_analytics_report_menu_items`
- `woocommerce_admin_rest_controllers`
- `woocommerce_data_stores`
- `admin_enqueue_scripts`

These hooks have been stable since WooCommerce 3.5 and are unlikely to change in future versions. The plugin will continue to work with future WooCommerce updates.

## Security

- All SQL queries are prepared using `$wpdb->prepare()` to prevent SQL injection
- All REST endpoints use WooCommerce's built-in authentication
- All data is validated and sanitized before use
- Plugin requires `manage_woocommerce` capability to access analytics

## Support and Development

For questions, bugs, or feature requests, please contact: support@example.com
