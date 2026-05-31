# Installation and Setup Guide

## System Requirements

- WordPress 6.0 or higher
- WooCommerce 6.0 or higher
- PHP 7.4 or higher
- MySQL 5.7 or higher (or MariaDB 10.3+)

## Installation

### Method 1: Manual Installation (Recommended for Development)

1. **Download the plugin**
   ```bash
   cd /path/to/wp-content/plugins
   git clone https://github.com/yourcompany/company-analytics-reports.git
   ```

2. **Activate the plugin**
   - Go to WordPress Admin
   - Navigate to Plugins menu
   - Find "Company Analytics Reports"
   - Click "Activate"

3. **Verify activation**
   - Go to WooCommerce > Analytics
   - You should see two new menu items:
     - Custom Orders
     - Custom Quotes

### Method 2: Upload ZIP (Standard WordPress)

1. Download the plugin as ZIP
2. Go to WordPress Admin > Plugins > Add New
3. Click "Upload Plugin"
4. Select the ZIP file
5. Click "Install Now"
6. Click "Activate Plugin"

## Post-Installation Setup

### 1. Verify Plugin is Working

1. Go to **WooCommerce > Analytics > Custom Orders**
   - You should see an empty report (no data yet)

2. Go to **WooCommerce > Analytics > Custom Quotes**
   - You should see an empty report (no data yet)

### 2. Mark Test Orders as Custom Orders

Using WordPress admin or WooCommerce REST API, mark some orders:

**Via WP-CLI:**
```bash
wp post meta add 123 _is_custom_order yes
wp post meta add 124 _is_custom_order yes
wp post meta add 125 _is_custom_order yes
```

**Via PHP in a custom plugin or theme:**
```php
$order_ids = array( 123, 124, 125 );
foreach ( $order_ids as $order_id ) {
    update_post_meta( $order_id, '_is_custom_order', 'yes' );
}
```

**Via SQL (if you know what you're doing):**
```sql
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) 
VALUES 
(123, '_is_custom_order', 'yes'),
(124, '_is_custom_order', 'yes'),
(125, '_is_custom_order', 'yes');
```

### 3. Mark Test Orders as Quotes

**Via WP-CLI:**
```bash
wp post meta add 200 _is_quote yes
wp post meta add 201 _is_quote yes
wp post meta add 202 _is_quote yes
```

**Via PHP:**
```php
$order_ids = array( 200, 201, 202 );
foreach ( $order_ids as $order_id ) {
    update_post_meta( $order_id, '_is_quote', 'yes' );
}
```

### 4. Verify Data is Displaying

1. Go to **WooCommerce > Analytics > Custom Orders**
   - You should see 3 orders listed
   - Summary cards should show the aggregated data
   - Charts should display the data

2. Go to **WooCommerce > Analytics > Custom Quotes**
   - You should see 3 quotes listed
   - Summary cards and charts should display

## Database Optimization

For best performance, add database indexes:

```sql
-- Index for custom orders filtering
CREATE INDEX idx_postmeta_custom_order ON wp_postmeta (meta_key, meta_value(10)) WHERE meta_key = '_is_custom_order';

-- Index for custom quotes filtering
CREATE INDEX idx_postmeta_quote ON wp_postmeta (meta_key, meta_value(10)) WHERE meta_key = '_is_quote';

-- Index for order stats date filtering (should already exist)
CREATE INDEX idx_wc_order_stats_date ON wp_wc_order_stats (date_created);

-- Index for order stats customer filtering (should already exist)
CREATE INDEX idx_wc_order_stats_customer ON wp_wc_order_stats (customer_id);
```

## Troubleshooting Installation

### Plugin doesn't appear after activation

1. **Clear WordPress cache**
   ```bash
   wp cache flush
   ```

2. **Check PHP logs**
   ```bash
   tail -f /var/log/php-errors.log
   ```

3. **Check WooCommerce is active**
   ```php
   if ( ! function_exists( 'WC' ) ) {
       die( 'WooCommerce is not active' );
   }
   ```

4. **Verify PHP version**
   ```php
   echo phpversion(); // Should be 7.4 or higher
   ```

### Blank Analytics page

1. **Check browser console** for JavaScript errors
   - Open Developer Tools (F12)
   - Check Console tab for errors

2. **Verify WooCommerce Admin is loaded**
   ```php
   if ( ! function_exists( 'wc_admin_register_page' ) ) {
       die( 'WooCommerce Admin is not loaded' );
   }
   ```

3. **Check that REST API works**
   ```bash
   curl -H "Authorization: Bearer $TOKEN" \
     'https://yourdomain.com/wp-json/wc-analytics/reports/custom-orders'
   ```

### No orders showing in Custom Orders report

1. **Verify orders are marked**
   ```bash
   wp post meta list --post_id=123 | grep _is_custom_order
   ```

2. **Check order stats table has data**
   ```sql
   SELECT COUNT(*) FROM wp_wc_order_stats;
   ```

3. **Test REST endpoint directly**
   ```bash
   curl 'https://yourdomain.com/wp-json/wc-analytics/reports/custom-orders'
   ```

4. **Enable WooCommerce debug logging**
   Add to `wp-config.php`:
   ```php
   define( 'WC_LOG_DIR', dirname( __FILE__ ) . '/wp-content/logs' );
   define( 'WC_LOG_HANDLER', 'file' );
   ```

## Performance Tuning

### 1. Database Query Optimization

Ensure statistics are being computed regularly:

```sql
-- Check if order stats are populated
SELECT COUNT(*) as total, 
       MIN(date_created) as oldest, 
       MAX(date_created) as newest 
FROM wp_wc_order_stats;
```

### 2. Enable Object Caching

Install a caching plugin like:
- Redis Object Cache
- Memcached Object Cache
- W3 Total Cache

This will significantly speed up repeated queries.

### 3. Optimize Database

Run regular maintenance:
```sql
-- Repair table
REPAIR TABLE wp_wc_order_stats;

-- Optimize table
OPTIMIZE TABLE wp_wc_order_stats;
OPTIMIZE TABLE wp_postmeta;
```

## Staging vs Production

### Staging Environment

For testing before deployment:

1. **Test with sample data**
   ```bash
   wp scaffold plugin company-analytics-reports-dev
   ```

2. **Test all features**
   - Filtering by date range
   - Filtering by status
   - Filtering by product
   - Export functionality
   - Pagination
   - Sorting

3. **Test with high data volume**
   - Import 10,000+ orders
   - Verify response times
   - Check memory usage

### Production Deployment

1. **Backup database**
   ```bash
   wp db export backup-$(date +%Y%m%d).sql
   ```

2. **Deploy plugin**
   ```bash
   git clone https://github.com/yourcompany/company-analytics-reports.git \
     /path/to/wp-content/plugins/
   ```

3. **Verify REST endpoints**
   ```bash
   curl 'https://yourdomain.com/wp-json/wc-analytics/reports/custom-orders'
   ```

4. **Test in browser**
   - Go to Analytics > Custom Orders
   - Verify data displays correctly
   - Test filtering, sorting, export

5. **Monitor performance**
   - Check CPU and memory usage
   - Monitor database query times
   - Check for PHP errors in logs

## Uninstallation

To remove the plugin:

1. **Deactivate in WordPress Admin**
   - Go to Plugins
   - Find "Company Analytics Reports"
   - Click "Deactivate"

2. **Delete files**
   ```bash
   rm -rf /path/to/wp-content/plugins/company-analytics-reports
   ```

3. **Clean up database (optional)**
   ```sql
   -- Remove custom order meta
   DELETE FROM wp_postmeta WHERE meta_key = '_is_custom_order';
   
   -- Remove custom quote meta
   DELETE FROM wp_postmeta WHERE meta_key = '_is_quote';
   ```

Note: The plugin uses WooCommerce's standard analytics tables, so no database cleanup is necessary beyond removing the meta fields if desired.

## Getting Help

### Documentation
- See `ARCHITECTURE.md` for technical details
- See `readme.txt` for feature overview

### Support
- Check WooCommerce error logs: `/wp-content/logs/`
- Enable WordPress debug mode in `wp-config.php`
- Check browser console for JavaScript errors

### Common Issues

**Q: My orders aren't showing in the Custom Orders report**
A: Make sure they're marked with `update_post_meta( $order_id, '_is_custom_order', 'yes' );`

**Q: The analytics page loads but shows no data**
A: Check that WooCommerce Analytics is enabled and your server meets the requirements.

**Q: I'm getting a blank page**
A: Check PHP error logs and ensure PHP 7.4+ is installed.

**Q: The REST API returns an error**
A: Verify your WordPress REST API is working: `curl https://yourdomain.com/wp-json`

## Next Steps

1. **Create orders and mark them**
   - Use order creation workflows to auto-mark orders as Custom Orders or Quotes

2. **Set up filtering rules**
   - Create custom admin pages to help staff mark orders correctly

3. **Create custom extensions**
   - Extend DataStore for custom filtering
   - Extend Controller for custom response fields
   - See ARCHITECTURE.md for examples

4. **Integrate with other systems**
   - Use REST API endpoints to fetch data in custom dashboards
   - Export data to BI tools
   - Create custom reports

## See Also

- [WooCommerce Analytics Documentation](https://woocommerce.com/document/woocommerce-analytics/)
- [WordPress REST API Documentation](https://developer.wordpress.org/rest-api/)
- [WooCommerce Plugin Development](https://developer.woocommerce.com/)
