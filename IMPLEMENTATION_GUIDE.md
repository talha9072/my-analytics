# Custom Orders & Custom Quotes Analytics - Full Implementation Guide

## Complete WooCommerce Analytics Replication

This plugin replicates the **exact architecture** of WooCommerce Analytics Orders page using official WooCommerce components and patterns.

---

## REACT COMPONENT ARCHITECTURE

### Component Hierarchy

```
CustomOrdersReport (or CustomQuotesReport) - Component Class
    ├── Extends: React.Component
    ├── Methods:
    │   ├── onDateSelect()       - Date range change handler
    │   ├── onFilterSelect()     - Single filter change handler
    │   └── onAdvancedFilterAction() - Advanced filter actions
    │
    └── render() → 
        ├── ReportFilters component (wc.admin.components)
        │   ├── Date range selector
        │   ├── Date comparison selector
        │   ├── Advanced filters UI
        │   └── All filter controls
        │
        ├── ReportSummary component (wc.admin.components)
        │   ├── Orders Count card
        │   ├── Net Revenue card
        │   ├── Avg Order Value card
        │   ├── Avg Items Per Order card
        │   ├── Total Customers card
        │   └── Total Products card (or custom metrics)
        │
        ├── ReportChart component (wc.admin.components)
        │   ├── Line/Bar chart rendering
        │   ├── Date interval grouping
        │   ├── Comparison visualization
        │   ├── Interactive data points
        │   └── Export chart data
        │
        └── ReportTable component (wc.admin.components)
            ├── Sortable columns
            ├── Pagination controls
            ├── Row selection
            ├── Bulk actions
            ├── Column preferences
            └── Export to CSV

```

### Components Reused (No Custom Implementations)

| Component | Source | Purpose |
|-----------|--------|---------|
| `ReportFilters` | `window.wc.admin.components` | Date & filter picker UI |
| `ReportSummary` | `window.wc.admin.components` | Summary cards display |
| `ReportChart` | `window.wc.admin.components` | Chart rendering |
| `ReportTable` | `window.wc.admin.components` | Table display & pagination |
| `compose()` | `wp.data` | HOC composition |
| `withSelect()` | `wp.data` | Data binding |
| `withDispatch()` | `wp.data` | Action dispatching |

---

## DATA FLOW ARCHITECTURE

### React Component Data Binding Pattern

```
CustomOrdersReport
    ↓
compose()  ← Higher-Order Component composition
    ├── withSelect() → Maps store data to props
    │   ├── select( settingsStore )
    │   │   └── Gets: woocommerce_default_date_range
    │   │
    │   ├── select( reportsStore )
    │   │   ├── getReportChartData()
    │   │   │   ├── endpoint: 'custom-orders-stats'
    │   │   │   ├── dataType: 'primary' or 'secondary'
    │   │   │   ├── query: filter + date params
    │   │   │   └── Returns: chartData
    │   │   │
    │   │   ├── getReportTableData()
    │   │   │   ├── endpoint: 'custom-orders'
    │   │   │   ├── tableQuery: pagination + sort
    │   │   │   └── Returns: tableData + pagination
    │   │   │
    │   │   ├── getSummaryNumbers()
    │   │   │   ├── endpoint: 'custom-orders-stats'
    │   │   │   ├── query: date + filters
    │   │   │   └── Returns: summaryData (cards)
    │   │   │
    │   │   └── isResolving()
    │   │       └── Returns: loading state per endpoint
    │   │
    │   └── window.companyAnalyticsFilters
    │       ├── customOrders.filters[]
    │       └── customOrders.advancedFilters{}
    │
    └── withDispatch() → Maps actions to props
        ├── dispatch( 'wc/admin/reports' )
        │   └── updateQueryString()
        │       └── Updates URL query params
        │
        └── dispatch( 'core/notices' )
            └── createNotice()
```

### REST API Call Sequence

```
1. User interacts with ReportFilters
   ↓
2. onDateSelect() / onFilterSelect() / onAdvancedFilterAction() triggered
   ↓
3. Calls onQueryChange( newQuery )
   ↓
4. dispatch( 'wc/admin/reports' ).updateQueryString( newQuery )
   ↓
5. URL query string updated: ?page=wc-admin&path=/analytics/custom-orders&before=...&after=...
   ↓
6. React Router re-renders component
   ↓
7. withSelect() re-evaluates selectors with new query params
   ↓
8. getReportChartData() calls:
   GET /wc-analytics/reports/custom-orders-stats?before=...&after=...&status_is=...
   ↓
9. getReportTableData() calls:
   GET /wc-analytics/reports/custom-orders?before=...&after=...&page=1&per_page=25
   ↓
10. getSummaryNumbers() calls:
   GET /wc-analytics/reports/custom-orders-stats?interval=day
   ↓
11. reportsStore caches responses
    ↓
12. Component re-renders with new data
    ↓
13. ReportChart shows updated visualization
14. ReportTable shows updated rows
15. ReportSummary shows updated numbers
```

---

## COMPONENT PROPS STRUCTURE

### CustomOrdersReport Props (from withSelect/withDispatch)

```javascript
{
  // From withSelect()
  chartData: {
    data: [
      {
        date: "2024-01-01",
        orders_count: 42,
        total_sales: 1234.56,
        ...
      }
    ],
    isLoading: false
  },

  summaryData: {
    totals: {
      orders_count: 1523,
      net_revenue: 45678.90,
      avg_order_value: 30.00,
      ...
    },
    intervals: [...]
  },

  tableData: {
    data: [
      {
        order_id: 123,
        order_number: "#123",
        date_created: "2024-01-15T10:30:00",
        status: "completed",
        customer_id: 45,
        net_total: 99.99,
        total_sales: 115.00,
        num_items_sold: 3,
        ...
      }
    ],
    total: 1523,
    pages: 61
  },

  tableQuery: {
    page: 1,
    per_page: 25,
    orderby: "date",
    order: "desc"
  },

  filters: [
    {
      label: "Order Status",
      param: "status_is",
      type: "search",
      rules: [...]
    }
  ],

  advancedFilters: {
    match: {
      labels: { all: "Match all", any: "Match any" },
      rules: []
    },
    filters: []
  },

  defaultDateRange: "last_month",

  // Loading states
  isLoadingChart: false,
  isLoadingTable: false,
  isLoadingSummary: false,

  // From withDispatch()
  onQueryChange: (newQuery) => { ... }
}
```

---

## REST API ENDPOINTS ARCHITECTURE

### Custom Orders Endpoints

#### 1. List Endpoint
```
GET /wp-json/wc-analytics/reports/custom-orders
```

**Handled by:** `CustomOrdersController extends Orders\Controller`
**Uses:** `CustomOrdersQuery` → `CustomOrdersDataStore`

**Query Parameters:**
```
?before=2024-02-15T23:59:59
&after=2024-01-01T00:00:00
&page=1
&per_page=25
&orderby=date
&order=desc
&status_is=completed,processing
&product_includes=123,456
&coupon_includes=abc
&customer_type=returning
&extended_info=true
```

**Response:**
```json
[
  {
    "order_id": 123,
    "order_number": "#123",
    "date_created": "2024-01-15T10:30:00",
    "date_created_gmt": "2024-01-15T16:30:00",
    "status": "completed",
    "customer_id": 45,
    "net_total": 99.99,
    "total_sales": 115.00,
    "num_items_sold": 3,
    "customer_type": "returning",
    "extended_info": { ... }
  }
]
```

**With Pagination Headers:**
```
X-WP-Total: 1523
X-WP-TotalPages: 61
X-WP-PageSize: 25
```

#### 2. Stats Endpoint
```
GET /wp-json/wc-analytics/reports/custom-orders/stats
```

**Handled by:** `CustomOrdersStatsController extends Orders\Stats\Controller`
**Uses:** `CustomOrdersStatsQuery` → `CustomOrdersStatsDataStore`

**Query Parameters:**
```
?before=2024-02-15T23:59:59
&after=2024-01-01T00:00:00
&interval=day
&status_is=completed
&product_includes=123
&fields=orders_count,net_revenue,avg_order_value
```

**Response:**
```json
{
  "totals": {
    "orders_count": 1523,
    "net_revenue": 45678.90,
    "avg_order_value": 30.00,
    "avg_items_per_order": 2.5,
    "num_items_sold": 3807,
    "total_customers": 892,
    "coupons": 123.45,
    "refunds": 234.56,
    "taxes": 4567.89,
    "shipping": 1234.56
  },
  "intervals": [
    {
      "date": "2024-01-01T00:00:00",
      "orders_count": 42,
      "net_revenue": 1234.56,
      ...
    }
  ]
}
```

### Custom Quotes Endpoints (Identical Structure)

```
GET /wp-json/wc-analytics/reports/custom-quotes
GET /wp-json/wc-analytics/reports/custom-quotes/stats
```

---

## DATABASE & DATA STORE LAYER

### Inheritance Chain

```
CustomOrdersDataStore
    ↓ extends
Orders\DataStore (from WooCommerce)
    ├── Builds base SQL query
    ├── Handles pagination
    ├── Handles ordering
    │
    └── add_sql_query_params() [OVERRIDDEN]
        ├── Calls parent::add_sql_query_params()
        ├── Adds INNER JOIN to wp_posts table
        ├── Adds LEFT JOIN to wp_postmeta for _is_custom_order filter
        ├── Adds WHERE clause: meta_value = 'yes'
        └── Supports HPOS via OrderUtil::custom_orders_table_usage_is_enabled()
```

### SQL Query Construction

**Base Query (from parent Orders\DataStore):**
```sql
SELECT DISTINCT order_id FROM wp_wc_order_stats
WHERE
  date_created BETWEEN ? AND ?
  AND status IN (?, ?, ?)
```

**With Custom Orders Filter (added by CustomOrdersDataStore):**
```sql
SELECT DISTINCT order_id 
FROM wp_wc_order_stats

INNER JOIN wp_posts ON wp_wc_order_stats.order_id = wp_posts.ID

LEFT JOIN wp_postmeta ON
  wp_posts.ID = wp_postmeta.post_id 
  AND wp_postmeta.meta_key = '_is_custom_order'

WHERE
  wp_wc_order_stats.date_created BETWEEN ? AND ?
  AND wp_wc_order_stats.status IN (?, ?, ?)
  AND wp_postmeta.meta_value = 'yes'
  
ORDER BY date_created DESC
LIMIT 25 OFFSET 0
```

### Cache Key Isolation

- Orders: `wc_admin-reports-orders-{cache_key}`
- Custom Orders: `wc_admin-reports-custom_orders-{cache_key}`
- Custom Quotes: `wc_admin-reports-custom_quotes-{cache_key}`

**Cache Timeout:** 3600 seconds (1 hour)

---

## FILTER CONFIGURATION

### Filter Structure (From src/Analytics/ReportFilters.php)

```php
$filters = [
    [
        'label'  => 'Order Status',
        'param'  => 'status_is',
        'type'   => 'search',
        'rules'  => [
            ['value' => 'completed', 'label' => 'Completed'],
            ['value' => 'processing', 'label' => 'Processing'],
            // ... more statuses
        ]
    ],
    [
        'label'  => 'Product',
        'param'  => 'product_includes',
        'type'   => 'search',
        'rules'  => []  // Populated dynamically via AJAX
    ],
    // ... more filters
];

$advancedFilters = [
    'match'   => [
        'labels' => [
            'all' => 'Match all',
            'any' => 'Match any'
        ],
        'rules' => []
    ],
    'filters' => []
];
```

### Filter Localization

**File:** `src/Bootstrap.php` → `localize_filter_data()`

```php
wp_localize_script(
    'company-analytics-custom-orders',
    'companyAnalyticsFilters',
    [
        'customOrders' => [
            'filters' => ReportFilters::get_custom_orders_filters(),
            'advancedFilters' => ReportFilters::get_custom_orders_advanced_filters()
        ],
        'customQuotes' => [
            'filters' => ReportFilters::get_custom_quotes_filters(),
            'advancedFilters' => ReportFilters::get_custom_quotes_advanced_filters()
        ]
    ]
);
```

**Accessed in React:**
```javascript
const filters = window.companyAnalyticsFilters.customOrders.filters;
const advancedFilters = window.companyAnalyticsFilters.customOrders.advancedFilters;
```

---

## EVENT TRACKING & ANALYTICS

### Tracked Events

All events use `wp.hooks.recordEvent()` (WooCommerce analytics):

```javascript
// Date range change
recordEvent( 'analytics_date_picker_update', {
  report: 'custom-orders',
  period: 'last_month',
  compare: 'previous_period',
  ...
});

// Filter added
recordEvent( 'analytics_filters_add', {
  report: 'custom-orders',
  filter: 'status_is',
  value: 'completed'
});

// Filter removed
recordEvent( 'analytics_filters_remove', {
  report: 'custom-orders',
  filter: 'status_is',
  value: 'completed'
});

// All filters cleared
recordEvent( 'analytics_filters_clear_all', {
  report: 'custom-orders'
});

// Filter mode changed (all/any)
recordEvent( 'analytics_filters_all_any', {
  report: 'custom-orders',
  value: 'any'
});
```

---

## COMPARISON: Custom Orders vs. Orders Analytics

| Feature | Orders | Custom Orders | Notes |
|---------|--------|---------------|-------|
| ReportFilters | ✓ | ✓ | Same component |
| ReportSummary | ✓ | ✓ | Same component |
| ReportChart | ✓ | ✓ | Same component |
| ReportTable | ✓ | ✓ | Same component |
| Date Range Selector | ✓ | ✓ | Same UI |
| Date Comparison | ✓ | ✓ | Same UI |
| Advanced Filters | ✓ | ✓ | Customizable |
| Pagination | ✓ | ✓ | Inherited |
| Column Preferences | ✓ | ✓ | Inherited |
| Export CSV | ✓ | ✓ | Inherited |
| REST API | ✓ | ✓ | Same pattern |
| Data Caching | ✓ | ✓ | Cache isolation |
| SQL Filtering | Different | Custom | Meta-based filtering |
| Styling | Same | Same | Full WC styling |
| Loading States | ✓ | ✓ | Same pattern |
| Error Handling | ✓ | ✓ | Inherited |
| i18n Support | ✓ | ✓ | Full translation |

---

## FILE STRUCTURE

```
company-analytics-reports/
├── company-analytics-reports.php       Main plugin file
├── assets/
│   └── js/
│       ├── custom-orders-report.js     React component (~200 lines)
│       └── custom-quotes-report.js     React component (~200 lines)
├── src/
│   ├── Bootstrap.php                   Initialization & hooks
│   ├── Analytics/
│   │   ├── MenuRegistration.php        Menu items
│   │   └── ReportFilters.php           Filter definitions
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
└── docs/
    ├── readme.txt
    ├── ARCHITECTURE.md
    ├── INSTALLATION.md
    └── CHANGELOG.md
```

---

## COMPLETE FEATURE PARITY CHECKLIST

- ✅ Date range selection (Calendar UI)
- ✅ Comparison period selection (Previous period, Year-on-year, Custom)
- ✅ Summary cards with KPIs
- ✅ Interactive line/bar chart
- ✅ Filterable data table
- ✅ Column sorting
- ✅ Pagination
- ✅ Column preference saver
- ✅ CSV export
- ✅ Order status filter
- ✅ Product filter
- ✅ Coupon filter
- ✅ Customer type filter (new/returning)
- ✅ Date type option (date_paid vs date_created)
- ✅ Advanced filtering
- ✅ Loading states
- ✅ Error handling
- ✅ Responsive design
- ✅ Accessibility (ARIA labels, keyboard navigation)
- ✅ Translation support (i18n)
- ✅ Cache invalidation
- ✅ Performance optimization
- ✅ HPOS support (custom orders table)
- ✅ RESTful API
- ✅ Event tracking/analytics
- ✅ Localization of filters

---

## EXTENDING THE PLUGIN

### Custom Summary Cards

Add fields to stats query in `CustomOrdersStatsQuery.php`:

```php
protected function get_default_query_vars() {
    return array(
        'orders_count',
        'net_revenue',
        'avg_order_value',
        'custom_field',  // ← Add custom field
    );
}
```

Then in `CustomOrdersStatsController.php`, override `prepare_item_for_response()` to format the new field.

### Custom Filters

Edit `src/Analytics/ReportFilters.php`:

```php
public static function get_custom_orders_filters() {
    $filters = [
        // ... existing filters ...
        [
            'label' => 'Custom Attribute',
            'param' => 'custom_attr',
            'type' => 'search',
            'rules' => [ ... ]
        ]
    ];
    return $filters;
}
```

### Custom DataStore Filtering

Extend `CustomOrdersDataStore`:

```php
class MyCustomOrdersDataStore extends CustomOrdersDataStore {
    protected function add_sql_query_params( $query_args ) {
        parent::add_sql_query_params( $query_args );
        
        // Add custom SQL conditions
        $this->subquery->add_sql_clause(
            'where',
            'AND ... your condition'
        );
    }
}
```

---

## PERFORMANCE CONSIDERATIONS

- **Cache Timeout:** 1 hour (configurable per data store)
- **Cache Keys:** Separate for each report to prevent collisions
- **Database Indexes:** Recommend indexing `_is_custom_order` and `_is_quote` meta keys
- **Lazy Loading:** Charts and tables load independently
- **Pagination:** Default 25 items/page, max 100
- **Query Optimization:** Uses subqueries for efficient filtering

---

## COMPLETE PARITY WITH ORDERS ANALYTICS

This plugin is **NOT a simplified version**. It uses:

1. **Same React Components:** ReportFilters, ReportSummary, ReportChart, ReportTable
2. **Same HOC Pattern:** compose() + withSelect() + withDispatch()
3. **Same Data Selectors:** getReportChartData(), getReportTableData(), getSummaryNumbers()
4. **Same API Endpoints:** /wc-analytics/reports/custom-orders & /stats
5. **Same Controller Architecture:** Extends Orders\Controller
6. **Same Query Pattern:** Extends Orders\Query
7. **Same DataStore Pattern:** Extends Orders\DataStore
8. **Same Filtering:** SQL WHERE clauses added via parent method override
9. **Same Caching:** WP Object Cache with transients
10. **Same Styling:** Full WooCommerce admin styling

The **only differences** are:
- SQL filtering logic (by meta field instead of core logic)
- Report names (Custom Orders vs Orders)
- Filter definitions (customizable per report)
- Cache key prefixes (to prevent collisions)

**Everything else is reused directly from WooCommerce.**
