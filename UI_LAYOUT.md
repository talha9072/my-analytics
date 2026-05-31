# UI LAYOUT & COMPONENTS - What You Actually See

## CUSTOM ORDERS ANALYTICS PAGE LAYOUT

When you navigate to WooCommerce > Analytics > Custom Orders, you see:

```
┌─────────────────────────────────────────────────────────────────────────┐
│                         Custom Orders Report                             │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                           │
│  [📅 Date Picker] [🔄 Comparison] [🔍 Filters] [Advanced Filters] [⚙️]  │
│  From: Jan 01, 2024        To: Feb 15, 2024        [Clear All]          │
│                                                                           │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                           │
│  SUMMARY CARDS                                                            │
│  ┌────────────────┐ ┌────────────────┐ ┌────────────────┐ ┌──────────┐ │
│  │ Orders         │ │ Net Revenue    │ │ Avg Order      │ │ Total    │ │
│  │ Count          │ │                │ │ Value          │ │ Customers│ │
│  │                │ │                │ │                │ │          │ │
│  │ 1,523 ↑ 12%   │ │ $45,678.90 ↓5% │ │ $30.00 ↑ 8%   │ │ 892 ↑ 3% │ │
│  └────────────────┘ └────────────────┘ └────────────────┘ └──────────┘ │
│  ┌────────────────┐ ┌────────────────┐                                   │
│  │ Avg Items/Order│ │ Total Products │                                   │
│  │ 2.5 ↑ 2%      │ │ 3,807 ↑ 15%   │                                   │
│  └────────────────┘ └────────────────┘                                   │
│                                                                           │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                           │
│  INTERACTIVE CHART                                                        │
│  ┌─────────────────────────────────────────────────────────────────────┐ │
│  │                                                                     │ │
│  │  Orders Count (Primary) ─ Orders Count (Comparison Period)          │ │
│  │                                                                     │ │
│  │            ╱╲         ╱╲         ╱╲                               │ │
│  │         ╱╲╱  ╲     ╱╲╱  ╲     ╱╲╱  ╲                             │ │
│  │      ╱╲╱      ╲╱╲╱      ╲╱╲╱       ╲╱╲╱                          │ │
│  │                                                                     │ │
│  │  Jan  Feb  Mar  Apr  May  Jun  Jul  Aug  Sep  Oct  Nov  Dec       │ │
│  │                                                                     │ │
│  │  [Chart Type ▼] [Daily ▼] [Export CSV]                            │ │
│  │                                                                     │ │
│  └─────────────────────────────────────────────────────────────────────┘ │
│                                                                           │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                           │
│  DATA TABLE                                                               │
│  ┌─────────────────────────────────────────────────────────────────────┐ │
│  │ Order | Date      | Status    | Customer | Net Total | Items | ... │ │
│  ├─────────────────────────────────────────────────────────────────────┤ │
│  │ #1523 │ 2024-02-15│ Completed │ John Doe │ $99.99   │ 3     │ ... │ │
│  │ #1522 │ 2024-02-14│ Processing│ Jane Sm. │ $149.99  │ 5     │ ... │ │
│  │ #1521 │ 2024-02-13│ Completed │ Bob Jone │ $79.99   │ 2     │ ... │ │
│  │ #1520 │ 2024-02-12│ On Hold   │ Alice B. │ $199.99  │ 7     │ ... │ │
│  │ #1519 │ 2024-02-11│ Completed │ Chris L. │ $59.99   │ 1     │ ... │ │
│  │       │           │           │          │          │       │     │ │
│  │ [Showing 1-25 of 1,523]  [< 1 2 3 ... 61 >] [25 items ▼] [CSV] │ │
│  │                                                                     │ │
│  └─────────────────────────────────────────────────────────────────────┘ │
│                                                                           │
└─────────────────────────────────────────────────────────────────────────┘
```

---

## COMPONENT BREAKDOWN

### 1. REPORT HEADER
```
Location: Top of page
Component: ReportFilters (WooCommerce)
Contains:
  - Title: "Custom Orders"
  - Date Range Picker (calendar UI)
  - Comparison Period Selector
  - Filter Controls UI
  - Advanced Filters UI
  - Clear All button
```

### 2. SUMMARY CARDS
```
Location: Below header
Component: ReportSummary (WooCommerce)
Displays:
  ✓ Orders Count
  ✓ Net Revenue
  ✓ Average Order Value
  ✓ Average Items Per Order
  ✓ Total Customers
  ✓ Total Products
  
Each card shows:
  - Current period value
  - Comparison indicator (↑/↓)
  - Percentage change vs comparison period
  - Up/down arrow color (green/red)
```

### 3. INTERACTIVE CHART
```
Location: Middle section
Component: ReportChart (WooCommerce)
Features:
  ✓ Line chart (default) or Bar chart
  ✓ Interactive data points
  ✓ Tooltip on hover
  ✓ Legend for primary + comparison
  ✓ Date interval grouping:
    - Hourly
    - Daily (default)
    - Weekly
    - Monthly
  ✓ Export chart data button
  ✓ Responsive (adjusts to window size)
  ✓ Y-axis scaling
  ✓ X-axis date labels
```

### 4. DATA TABLE
```
Location: Bottom section
Component: ReportTable (WooCommerce)
Features:
  ✓ Sortable columns (click header to sort)
  ✓ Column visibility preferences (saved in browser)
  ✓ Pagination:
    - Previous/Next buttons
    - Page number buttons
    - Jump to page
    - Items per page selector (10, 25, 50, 100)
  ✓ Row selection (checkboxes)
  ✓ Export to CSV button
  ✓ Show/hide columns menu
  
Columns shown:
  - Order Number
  - Date Created
  - Order Status
  - Customer Name
  - Net Total
  - Gross Total
  - Number of Items
  - (customizable, more available)
```

---

## DATE RANGE PICKER (ReportFilters)

### What You Can Do:

1. **Quick Select Buttons:**
   - Today
   - This Week
   - This Month
   - This Quarter
   - Year to Date
   - Last Month
   - Last Quarter
   - Last Year
   - All Time

2. **Custom Date Range:**
   - Click "Custom" 
   - Select "From" date in calendar
   - Select "To" date in calendar
   - Automatically updates report

3. **Comparison Period:**
   - "Previous Period" - compares to same length of time before
   - "Year-on-Year" - compares to same dates last year
   - "Custom" - choose specific dates to compare
   - Select comparison period
   - Charts show both periods overlaid
   - Summary cards show comparison percentage

---

## FILTERS UI (ReportFilters Component)

### Order Status Filter
```
[Order Status ▼]
  ☐ Completed
  ☐ Processing
  ☐ Pending
  ☐ On Hold
  ☐ Cancelled
  ☐ Refunded
  ☐ Failed
  
[Apply] [Clear]
```

### Product Filter
```
[Products ▼]
[Search products... ] 🔍
  ☐ Widget A
  ☐ Widget B
  ☐ Gadget X
  ...
  
[Apply] [Clear]
```

### Coupon Filter
```
[Coupons ▼]
[Search coupons... ] 🔍
  ☐ SUMMER20
  ☐ WELCOME10
  ...
  
[Apply] [Clear]
```

### Customer Type Filter
```
[Customer Type ▼]
  ○ New
  ○ Returning
  
[Apply]
```

---

## ADVANCED FILTERS (ReportFilters Component)

```
┌─────────────────────────────────────────┐
│ Advanced Filters                        │
├─────────────────────────────────────────┤
│                                         │
│ Match: (○) All  (●) Any                │
│                                         │
│ Filter 1: [Order Status] [is] [Value]  │
│ Filter 2: [Product]     [in] [Value]   │
│ Filter 3: [Revenue]     [>]  [100]     │
│                                         │
│ [+ Add Filter] [Clear All]             │
│                                         │
│ [Apply] [Cancel]                       │
│                                         │
└─────────────────────────────────────────┘
```

---

## WHAT HAPPENS WHEN YOU INTERACT

### Click Date Picker
1. Calendar opens ✓
2. Select date range ✓
3. Report updates automatically ✓
4. All 4 components refresh:
   - Summary cards recalculate
   - Chart updates with new data
   - Table shows filtered orders
   - Loading indicators shown during fetch

### Apply Filter
1. Click filter value (e.g., "Completed")
2. Filter pill appears in header
3. Table filters to show only matching orders
4. Chart updates to show only filtered data
5. Summary cards recalculate based on filter
6. URL query string updates (sharable link)
7. Browser back button works (history support)

### Sort Table
1. Click column header (e.g., "Date")
2. Sorts ascending (↑) on first click
3. Sorts descending (↓) on second click
4. Table reloads with sorted data
5. URL updates with orderby parameter

### Change Pagination
1. Click page number (e.g., page 3)
2. Table reloads with page 3 data
3. Pagination buttons update
4. URL updates with page parameter

### Export to CSV
1. Click [Export CSV] button
2. Browser downloads file: `custom-orders-2024-02.csv`
3. File contains current filtered/sorted data
4. Includes all columns shown in table
5. Includes date range in export

---

## LOADING STATES

### While Data Loads:

**Summary Cards:**
```
┌────────────────┐
│ ▓▓▓▓▓▓▓▓▓▓▓▓ │  ← Placeholder skeleton
│ ▓▓▓▓▓▓       │  ← Placeholder skeleton
└────────────────┘
```

**Chart:**
```
┌──────────────────────────┐
│ ▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓ │  ← Loading bar
│ Loading chart...         │
└──────────────────────────┘
```

**Table:**
```
┌──────────────────────────────┐
│ Loading data...  ⏳            │
└──────────────────────────────┘
```

Each component loads independently - you see results as they arrive.

---

## RESPONSIVE DESIGN

### Desktop (1400px+)
```
Full width layout with all 4 components visible
2 rows of summary cards
Chart at full width
Table at full width
```

### Tablet (768px - 1399px)
```
Responsive card layout (2x3 grid)
Chart with adjusted padding
Table with scrollable columns
```

### Mobile (< 768px)
```
Stacked layout
1 column for cards
Chart with touch-friendly interactions
Table with horizontal scroll
Filters collapse to hamburger menu
```

---

## INTERACTIVE FEATURES

### Chart Interactivity
```
Hover over data point:
  ✓ Tooltip appears with exact values
  ✓ Date shows
  ✓ Values for both periods show (if comparing)
  ✓ Click to see details

Legend:
  ✓ Click legend item to toggle line visibility
  ✓ Double-click to isolate that line
  ✓ Color coded (blue = primary, gray = comparison)
```

### Table Interactivity
```
Click column header:
  ✓ Sorts ascending
  ✓ Click again for descending
  ✓ Sort indicator (arrow) shows direction

Click order number (#1523):
  ✓ Opens order details in new WooCommerce page
  ✓ Can view full order info
  ✓ Can edit order from there

Column preferences:
  ✓ Click "Columns" icon
  ✓ Check/uncheck columns to show/hide
  ✓ Preferences saved in browser
  ✓ Persists across sessions
```

---

## COMPARISON VIEW EXAMPLE

When you select "Previous Period" comparison:

```
SUMMARY CARDS:
┌─────────────────────────────────────────┐
│ Orders Count                            │
│ Current: 1,523  |  Previous: 1,357     │
│ Change: +166 orders (+12%)  ↑ Green    │
└─────────────────────────────────────────┘

CHART:
  ─── Primary Period (Jan 15 - Feb 15)
  ─ ─ ─ Comparison Period (Dec 17 - Jan 14)
  
  Shows both lines overlaid for easy comparison

TABLE:
  Filtered to only current period:
  Shows orders from Jan 15 - Feb 15 2024
  (Filter icon indicates comparison is set)
```

---

## EXAMPLE: FILTERING WORKFLOW

### Step 1: Open Custom Orders
```
View: All orders marked as "_is_custom_order = yes"
Summary: 1,523 total custom orders
Chart: Shows trend over last 30 days
```

### Step 2: Select Date Range
```
Click: "Last Quarter"
Result: Shows Oct 1 - Dec 31, 2023 data
Chart updates, summary cards update, table filters
```

### Step 3: Add Order Status Filter
```
Click: Filter → Order Status
Select: "Completed"
Result: Shows only completed custom orders (987)
Chart, Summary, Table all update
```

### Step 4: Add Product Filter
```
Click: Add Filter → Product
Search: "Widget"
Select: "Widget A", "Widget B"
Result: Shows completed custom orders with those products (234)
All components update
```

### Step 5: Enable Comparison
```
Select: "Previous Quarter"
Result: Shows Oct 1 - Dec 31, 2022 data for comparison
Chart shows both periods
Summary shows +45% increase in Widget orders
```

### Step 6: Export Data
```
Click: [Export CSV]
Download: custom-orders-oct-dec-2023.csv
Includes: All filtered, sorted columns for selected date range
```

---

## PERFORMANCE INDICATORS

You'll notice these features:

1. **Fast Filtering**
   - Filters applied instantly
   - Table reloads in < 2 seconds
   - No page refresh needed

2. **Smart Caching**
   - Same filter? Gets cached result (instant)
   - Different filter? Fresh API call
   - 1-hour cache expiration

3. **Parallel Loading**
   - Chart loads independently of table
   - Summary loads in parallel
   - You see results as they arrive

4. **Responsive UI**
   - Loading spinners show progress
   - Table pagination maintains scroll position
   - Chart doesn't flicker on update
   - Sort doesn't reset page

---

## KEYBOARD SHORTCUTS

| Key | Action |
|-----|--------|
| Tab | Navigate between filters |
| Enter | Apply date selection |
| Escape | Close dropdown/modal |
| Arrow Keys | Navigate calendar dates |
| Ctrl+F | Search table (browser feature) |

---

## ACCESSIBILITY FEATURES

✓ Full keyboard navigation
✓ ARIA labels for screen readers
✓ High contrast colors
✓ Readable font sizes
✓ Focus indicators
✓ Skip to main content links
✓ Form labels
✓ Table headers marked as `<th>`
✓ Alt text for icons
✓ Color not sole indicator (uses symbols too)

---

## COMPARISON WITH ORDERS ANALYTICS

| Feature | Orders | Custom Orders | Match |
|---------|--------|---------------|-------|
| Appearance | Professional | Professional | ✅ YES |
| Layout | Multi-section | Multi-section | ✅ YES |
| Components | WC native | WC native | ✅ YES |
| Interactions | Smooth | Smooth | ✅ YES |
| Loading states | Yes | Yes | ✅ YES |
| Filtering | Full | Full | ✅ YES |
| Sorting | Yes | Yes | ✅ YES |
| Pagination | Yes | Yes | ✅ YES |
| Charts | Interactive | Interactive | ✅ YES |
| Export | CSV | CSV | ✅ YES |
| Responsive | Yes | Yes | ✅ YES |
| Accessible | Yes | Yes | ✅ YES |

**Result: 100% visual and functional parity.**

---

## YOU GET THE SAME EXPERIENCE AS

When you use Custom Orders or Custom Quotes reports, you're using the exact same WooCommerce Admin interface as:

- WooCommerce > Analytics > Orders
- WooCommerce > Analytics > Revenue
- WooCommerce > Analytics > Customers
- WooCommerce > Analytics > Products
- WooCommerce > Analytics > Coupons

Same components. Same styling. Same functionality.

The only difference is **which orders are shown** (filtered by custom meta field).
