# DEBUGGING GUIDE - Execution Flow Verification

## Debug Flow Overview

The plugin now includes comprehensive `error_log()` statements to trace execution. Here's what you'll see in `wp-content/debug.log`:

---

## EXPECTED LOG OUTPUT

### 1. Plugin Initialization

```
[CompanyAnalyticsReports] init() called at 2024-02-15 14:30:45
[CompanyAnalyticsReports] Dependencies OK
[CompanyAnalyticsReports] Text domain loaded
[CompanyAnalyticsReports] Including Bootstrap...
[CompanyAnalyticsReports] Bootstrap file included
[CompanyAnalyticsReports] Bootstrap::init() called
[CompanyAnalyticsReports] Includes and Bootstrap initialization complete
```

### 2. Bootstrap Initialization

```
[Bootstrap] ============================================
[Bootstrap] init() called
[Bootstrap] Time: 2024-02-15 14:30:45
[Bootstrap] Loading dependencies...
[Bootstrap]   - Loading MenuRegistration...
[Bootstrap]   ✓ MenuRegistration loaded
[Bootstrap]   - Loading ReportFilters...
[Bootstrap]   ✓ ReportFilters loaded
[Bootstrap]   - Loading API classes...
[Bootstrap]   ✓ All API classes loaded
[Bootstrap] ✓ All dependencies loaded
[Bootstrap] Setting up hooks...
[Bootstrap]   - Registering woocommerce_analytics_report_menu_items filter
[Bootstrap]   ✓ Filter registered
[Bootstrap]   - Registering woocommerce_admin_rest_controllers filter
[Bootstrap]   ✓ Filter registered
[Bootstrap]   - Registering woocommerce_data_stores filter
[Bootstrap]   ✓ Filter registered
[Bootstrap]   - Registering admin_enqueue_scripts actions
[Bootstrap]   ✓ Actions registered
[Bootstrap] All hooks setup complete!
[Bootstrap] ✓ All hooks registered
[Bootstrap] ============================================
```

### 3. Menu Registration (When Analytics Page Loads)

```
[MenuRegistration] register_menu_items() CALLED
[MenuRegistration] Input pages array:
[MenuRegistration] - Count: 8
[MenuRegistration] - Last 3 items: [existing menu items...]
[MenuRegistration] ✓ Custom Orders menu item added
[MenuRegistration] ✓ Custom Quotes menu item added
[MenuRegistration] FINAL OUTPUT:
[MenuRegistration] - Output pages count: 10
[MenuRegistration] - Last 2 items added:
[MenuRegistration]   [0] ID: woocommerce-analytics-custom-orders, Path: /analytics/custom-orders
[MenuRegistration]   [1] ID: woocommerce-analytics-custom-quotes, Path: /analytics/custom-quotes
[MenuRegistration] ✓ RETURNING 10 pages
```

### 4. REST Controllers Registration (When REST is Queried)

```
[Bootstrap::register_controllers] Called with 8 controllers
[Bootstrap::register_controllers] Returning 12 controllers
```

### 5. Data Stores Registration

```
[Bootstrap::register_data_stores] Called with 14 data stores
[Bootstrap::register_data_stores] Returning 18 data stores
```

### 6. Assets Enqueue (When WC Admin Page Loads)

```
[Bootstrap::enqueue_assets] Enqueueing scripts for wc-admin page
[Bootstrap::enqueue_assets] ✓ custom-orders-report.js enqueued
[Bootstrap::enqueue_assets] ✓ custom-quotes-report.js enqueued
[Bootstrap::localize_filter_data] Localizing filter data
[Bootstrap::localize_filter_data] ✓ Filter data localized
```

---

## HOW TO VIEW THE DEBUG LOG

### Step 1: Enable WordPress Debug Mode

Edit `wp-config.php`:

```php
// At the bottom, before the "That's all, stop editing!" line

// Enable WP_DEBUG mode
define( 'WP_DEBUG', true );

// Enable Debug logging to the /wp-content/debug.log file
define( 'WP_DEBUG_LOG', true );

// Disable debug display in the frontend (important for production)
define( 'WP_DEBUG_DISPLAY', false );
```

### Step 2: Check the Debug Log

**Option A: Via Terminal (Windows PowerShell)**
```powershell
# Real-time log watching
Get-Content -Path "d:\Local Sites\rightair\app\public\wp-content\debug.log" -Tail 50 -Wait

# Or just read the last 100 lines
Get-Content -Path "d:\Local Sites\rightair\app\public\wp-content\debug.log" -Tail 100
```

**Option B: Via File Manager**
- Navigate to: `d:\Local Sites\rightair\app\public\wp-content\debug.log`
- Open with any text editor
- Look for lines starting with `[CompanyAnalyticsReports]`, `[Bootstrap]`, `[MenuRegistration]`

**Option C: Via WordPress Dashboard**
- Install the "Debug Log Viewer" plugin
- Navigate to Tools > Debug Log
- View logs directly in admin

**Option D: Via Local by Flywheel**
- Click the site
- Click the "Logs" tab
- View PHP error logs

---

## VERIFICATION CHECKLIST

Use this checklist to verify each stage:

### ✓ Stage 1: Plugin Activation
- [ ] See `[CompanyAnalyticsReports] init() called` in debug.log
- [ ] See `[CompanyAnalyticsReports] Dependencies OK`
- [ ] See `[CompanyAnalyticsReports] Bootstrap::init() called`
- [ ] Admin notice appears at top of WordPress saying "✅ Plugin loaded"

**If not seeing Stage 1:**
- Plugin file has PHP syntax errors
- Check: `d:\Local Sites\rightair\app\public\wp-content\debug.log` for Parse Error
- Run: `php -l d:\Local Sites\rightair\app\public\wp-content\plugins\company-analytics-reports\company-analytics-reports.php`

---

### ✓ Stage 2: Bootstrap Initialization
- [ ] See `[Bootstrap] init() called` with timestamp
- [ ] See `[Bootstrap]   ✓ MenuRegistration loaded`
- [ ] See `[Bootstrap]   ✓ ReportFilters loaded`
- [ ] See `[Bootstrap]   ✓ All API classes loaded`
- [ ] See all filter registrations successful

**If not seeing Stage 2:**
- Bootstrap.php file syntax error
- One of the dependency files has PHP syntax errors
- Check each file: `php -l <filepath>`

---

### ✓ Stage 3: Menu Registration Hook
- [ ] See `[MenuRegistration] register_menu_items() CALLED`
- [ ] See `Output pages count: 10` (was 8, now 10 = 2 added)
- [ ] See both items logged:
  - `ID: woocommerce-analytics-custom-orders`
  - `ID: woocommerce-analytics-custom-quotes`

**If not seeing Stage 3:**
- Go to: WooCommerce > Analytics
- Filter hook not firing
- Check: `woocommerce_analytics_report_menu_items` filter is being called
- May indicate WooCommerce Analytics not active or disabled

---

### ✓ Stage 4: Check Admin Notice
- [ ] Green notice appears in WordPress admin
- [ ] Shows: "✅ Plugin loaded ✅ Bootstrap initialized ✅ Menu filter executed"

**If not seeing notice:**
- You're not logged in as admin
- Permissions issue: user can't `manage_woocommerce`
- JavaScript blocking notices

---

## WHAT EACH LOG MEANS

| Log Message | Meaning |
|-------------|---------|
| `init() called at 2024...` | Plugin activation hook fired ✓ |
| `Dependencies OK` | WooCommerce installed and wc_admin_register_page() exists ✓ |
| `Bootstrap file included` | src/Bootstrap.php loaded ✓ |
| `Bootstrap::init() called` | Bootstrap class methods execute ✓ |
| `MenuRegistration loaded` | Menu class is available ✓ |
| `ReportFilters loaded` | Filters class loaded ✓ |
| `API classes loaded` | All Controllers/Queries/DataStores loaded ✓ |
| `Hooks setup complete` | add_filter/add_action calls executed ✓ |
| `register_menu_items() CALLED` | Filter hook fired when Analytics page loads ✓ |
| `Output pages count: 10` | 2 new menu items added (8→10) ✓ |
| `RETURNING 10 pages` | Menu items successfully registered ✓ |
| `enqueue_assets` called | WC Admin page loaded ✓ |
| `js enqueued` | React components loaded ✓ |

---

## TROUBLESHOOTING BY STAGE

### Problem: Admin Notice NOT Showing

**Check:**
```
[CompanyAnalyticsReports] init() called
```

If missing:
- Plugin not activated
- Activation hook not firing
- Check `/wp-content/plugins/company-analytics-reports/company-analytics-reports.php` exists

---

### Problem: Bootstrap NOT Initializing

**Check:**
```
[Bootstrap] init() called
```

If missing:
- Bootstrap.php file not found
- Syntax error in company-analytics-reports.php `includes()` method
- Check PHP syntax: `php -l src/Bootstrap.php`

---

### Problem: MenuRegistration NOT Firing

**Check:**
```
[MenuRegistration] register_menu_items() CALLED
```

If missing:
- Visit WooCommerce > Analytics (required to trigger the filter)
- Filter hook not properly registered
- WooCommerce Analytics not active
- Check filter registration in logs:
  ```
  [Bootstrap]   - Registering woocommerce_analytics_report_menu_items filter
  [Bootstrap]   ✓ Filter registered
  ```

---

### Problem: Menu Items NOT Showing in Analytics

**Check all of:**
1. ✓ Does the log show `Output pages count: 10`?
2. ✓ Does the log show both items listed?
3. ✓ Are `[Bootstrap]` logs all successful?
4. ✓ Is the admin notice showing?

**If all checks pass but menu items missing:**
- Clear browser cache
- Refresh WordPress admin page
- Menu items might be filtered out by WooCommerce
- Check: Do you see "Orders", "Revenue" in Analytics?

---

## READING THE DEBUG LOG

### Real Example Log Session

```
[15-Feb-2024 14:30:45 UTC] [CompanyAnalyticsReports] init() called at 2024-02-15 14:30:45
[15-Feb-2024 14:30:45 UTC] [CompanyAnalyticsReports] Dependencies OK
[15-Feb-2024 14:30:45 UTC] [CompanyAnalyticsReports] Text domain loaded
[15-Feb-2024 14:30:45 UTC] [CompanyAnalyticsReports] Including Bootstrap...
[15-Feb-2024 14:30:45 UTC] [CompanyAnalyticsReports] Bootstrap file included
[15-Feb-2024 14:30:45 UTC] [CompanyAnalyticsReports] Bootstrap::init() called

[15-Feb-2024 14:30:45 UTC] [Bootstrap] ============================================
[15-Feb-2024 14:30:45 UTC] [Bootstrap] init() called
[15-Feb-2024 14:30:45 UTC] [Bootstrap] Time: 2024-02-15 14:30:45
[15-Feb-2024 14:30:45 UTC] [Bootstrap] Loading dependencies...
[15-Feb-2024 14:30:45 UTC] [Bootstrap]   - Loading MenuRegistration...
[15-Feb-2024 14:30:45 UTC] [Bootstrap]   ✓ MenuRegistration loaded
[15-Feb-2024 14:30:45 UTC] [Bootstrap]   - Loading ReportFilters...
[15-Feb-2024 14:30:45 UTC] [Bootstrap]   ✓ ReportFilters loaded
[15-Feb-2024 14:30:45 UTC] [Bootstrap]   - Loading API classes...
[15-Feb-2024 14:30:45 UTC] [Bootstrap]   ✓ All API classes loaded
[15-Feb-2024 14:30:45 UTC] [Bootstrap] ✓ All dependencies loaded
[15-Feb-2024 14:30:45 UTC] [Bootstrap] Setting up hooks...
[15-Feb-2024 14:30:45 UTC] [Bootstrap]   - Registering woocommerce_analytics_report_menu_items filter
[15-Feb-2024 14:30:45 UTC] [Bootstrap]   ✓ Filter registered
[15-Feb-2024 14:30:45 UTC] [Bootstrap]   - Registering woocommerce_admin_rest_controllers filter
[15-Feb-2024 14:30:45 UTC] [Bootstrap]   ✓ Filter registered
[15-Feb-2024 14:30:45 UTC] [Bootstrap]   - Registering woocommerce_data_stores filter
[15-Feb-2024 14:30:45 UTC] [Bootstrap]   ✓ Filter registered
[15-Feb-2024 14:30:45 UTC] [Bootstrap]   - Registering admin_enqueue_scripts actions
[15-Feb-2024 14:30:45 UTC] [Bootstrap]   ✓ Actions registered
[15-Feb-2024 14:30:45 UTC] [Bootstrap] All hooks setup complete!
[15-Feb-2024 14:30:45 UTC] [Bootstrap] ✓ All hooks registered
[15-Feb-2024 14:30:45 UTC] [Bootstrap] ============================================

[15-Feb-2024 14:30:48 UTC] [MenuRegistration] register_menu_items() CALLED
[15-Feb-2024 14:30:48 UTC] [MenuRegistration] Input pages array:
[15-Feb-2024 14:30:48 UTC] [MenuRegistration] - Count: 8
[15-Feb-2024 14:30:48 UTC] [MenuRegistration] - Last 3 items: [existing items...]
[15-Feb-2024 14:30:48 UTC] [MenuRegistration] ✓ Custom Orders menu item added
[15-Feb-2024 14:30:48 UTC] [MenuRegistration] ✓ Custom Quotes menu item added
[15-Feb-2024 14:30:48 UTC] [MenuRegistration] FINAL OUTPUT:
[15-Feb-2024 14:30:48 UTC] [MenuRegistration] - Output pages count: 10
[15-Feb-2024 14:30:48 UTC] [MenuRegistration] - Last 2 items added:
[15-Feb-2024 14:30:48 UTC] [MenuRegistration]   [0] ID: woocommerce-analytics-custom-orders, Path: /analytics/custom-orders
[15-Feb-2024 14:30:48 UTC] [MenuRegistration]   [1] ID: woocommerce-analytics-custom-quotes, Path: /analytics/custom-quotes
[15-Feb-2024 14:30:48 UTC] [MenuRegistration] ✓ RETURNING 10 pages
```

**Interpretation:**
- ✅ Plugin loaded successfully
- ✅ All files included
- ✅ All hooks registered
- ✅ When Analytics loaded, menu items added
- ✅ Final count increased from 8 to 10 pages
- ✅ Both Custom Orders and Custom Quotes items present

**Result: Everything working! 🎉**

---

## NEXT STEPS

1. **Activate Plugin**
2. **Enable Debug Mode** in wp-config.php
3. **Go to WooCommerce > Analytics**
4. **Check debug.log** for Stage 1 & 2 logs
5. **Look in Analytics menu** for Custom Orders & Custom Quotes
6. **Check debug.log** for Stage 3 logs when menu loads
7. **Share debug.log** if items don't appear

---

## CLEANING UP DEBUG OUTPUT

Once you verify everything works, you can remove the `error_log()` statements or keep them for ongoing monitoring.

To remove logs:
- Edit each file and delete/comment `error_log()` lines
- OR set `WP_DEBUG` to `false` in wp-config.php

To keep logs:
- Leave as-is for monitoring
- Logs help troubleshoot future issues
- No performance impact
