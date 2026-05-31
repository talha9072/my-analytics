/**
 * Custom Orders Analytics Report
 * 
 * Reuses exact WooCommerce Analytics Orders architecture and components
 * 
 * @package CompanyAnalyticsReports
 */

(function() {
	const { createElement: h, Component } = wp.element;
	const { compose, withSelect, withDispatch } = wp.data;
	const { applyFilters, recordEvent } = wp.hooks;
	const { __, _n, sprintf } = wp.i18n;

	if ( ! window.wc || ! window.wc.admin ) {
		return;
	}

	const wc = window.wc;
	const wcAdminData = wc.admin.data;
	const {
		getReportChartData,
		getReportTableData,
		getReportTableQuery,
		getSummaryNumbers,
		reportsStore,
		settingsStore,
		CurrencyContext,
	} = wcAdminData;

	const { ReportFilters, ReportSummary, ReportTable, ReportChart } = wc.admin.components;
	const { getDateParamsFromQuery, getCurrentDates, isoDateFormat } = wcAdminData;

	/**
	 * Custom Orders Report Component
	 * Extends Component to replicate exact Orders Analytics architecture
	 */
	class CustomOrdersReport extends Component {
		constructor( props ) {
			super( props );

			this.onDateSelect = this.onDateSelect.bind( this );
			this.onFilterSelect = this.onFilterSelect.bind( this );
			this.onAdvancedFilterAction = this.onAdvancedFilterAction.bind( this );
		}

		onDateSelect( newDateQuery ) {
			const { onQueryChange, path, query } = this.props;
			onQueryChange( {
				...newDateQuery,
				paged: 1,
			} );
			recordEvent( 'analytics_date_picker_update', {
				report: 'custom-orders',
				...newDateQuery,
			} );
		}

		onFilterSelect( filterType, filterKey ) {
			const { onQueryChange, query } = this.props;

			if ( query[ filterType ] ) {
				const filters = query[ filterType ].split( ',' );
				const index = filters.indexOf( filterKey );
				if ( index > -1 ) {
					filters.splice( index, 1 );
					onQueryChange( {
						[ filterType ]: filters.length > 0 ? filters.join( ',' ) : undefined,
						paged: 1,
					} );
					recordEvent( 'analytics_filters_remove', {
						report: 'custom-orders',
						filter: filterType,
						value: filterKey,
					} );
				}
			} else {
				onQueryChange( {
					[ filterType ]: filterKey,
					paged: 1,
				} );
				recordEvent( 'analytics_filters_add', {
					report: 'custom-orders',
					filter: filterType,
					value: filterKey,
				} );
			}
		}

		onAdvancedFilterAction( filterAction ) {
			const { onQueryChange, query } = this.props;
			const { type, payload } = filterAction;

			switch ( type ) {
				case 'add':
					onQueryChange( {
						[ payload.key ]: payload.value,
						paged: 1,
					} );
					recordEvent( 'analytics_filters_add', {
						report: 'custom-orders',
						filter: payload.key,
						value: payload.value,
					} );
					break;
				case 'remove':
					onQueryChange( {
						[ payload.key ]: undefined,
						paged: 1,
					} );
					recordEvent( 'analytics_filters_remove', {
						report: 'custom-orders',
						filter: payload.key,
						value: payload.value,
					} );
					break;
				case 'clear_all':
					recordEvent( 'analytics_filters_clear_all', { report: 'custom-orders' } );
					break;
				case 'match':
					recordEvent( 'analytics_filters_all_any', {
						report: 'custom-orders',
						value: filterAction.match,
					} );
					break;
			}
		}

		render() {
			const {
				advancedFilters,
				filters,
				path,
				query,
				chartData,
				summaryData,
				tableData,
				tableQuery,
				isLoadingChart,
				isLoadingTable,
				isLoadingSummary,
				defaultDateRange,
			} = this.props;

			const { period, compare, before, after } = getDateParamsFromQuery( query, defaultDateRange );
			const { primary, secondary } = getCurrentDates( query, defaultDateRange );

			const dateQuery = {
				period,
				compare,
				before,
				after,
				primaryDate: primary,
				secondaryDate: secondary,
			};

			return h(
				'div',
				{ className: 'woocommerce-report-page' },
				h( 'div', { className: 'woocommerce-analytics-report__header' },
					h( 'h1', null, __( 'Custom Orders', 'company-analytics-reports' ) ),
					h( ReportFilters, {
						query,
						siteLocale: wcAdminData.siteLocale,
						path,
						filters: filters || [],
						advancedFilters: advancedFilters || {},
						showDatePicker: true,
						onDateSelect: this.onDateSelect,
						onFilterSelect: this.onFilterSelect,
						onAdvancedFilterAction: this.onAdvancedFilterAction,
						dateQuery,
						isoDateFormat,
					} )
				),
				summaryData && h( ReportSummary, {
					data: summaryData,
					isLoading: isLoadingSummary,
				} ),
				chartData && h( ReportChart, {
					data: chartData,
					isLoading: isLoadingChart,
					query,
					selectedChart: 'orders_count',
					path,
				} ),
				tableData && h( ReportTable, {
					data: tableData,
					isLoading: isLoadingTable,
					query,
					tableQuery,
					endpoint: 'custom-orders',
					title: __( 'Custom Orders', 'company-analytics-reports' ),
					columnPrefsKey: 'custom_orders_report_columns',
					compareBy: query.compare || null,
					defaultSort: query.orderby || 'date',
				} )
			);
		}
	}

	CustomOrdersReport.contextType = CurrencyContext;

	/**
	 * Wrap component with data selectors (matching Orders Analytics pattern)
	 */
	const WrappedCustomOrdersReport = compose(
		withSelect( ( select ) => {
			const { query } = this.props || {};
			const {
				woocommerce_default_date_range: defaultDateRange,
			} = select( settingsStore ).getSetting( 'wc_admin', 'wcAdminSettings' );

			// Get filters from localized data
			const filters = window.companyAnalyticsFilters?.customOrders?.filters || [];
			const advancedFilters = window.companyAnalyticsFilters?.customOrders?.advancedFilters || {};

			if ( ! query ) {
				return {
					defaultDateRange,
					filters,
					advancedFilters,
				};
			}

			const reportsSelector = select( reportsStore );

			// Chart data
			const chartData = getReportChartData( {
				endpoint: 'custom-orders-stats',
				dataType: 'primary',
				query,
				selector: reportsSelector,
				defaultDateRange,
			} );

			// Summary data
			const summaryData = getSummaryNumbers( {
				endpoint: 'custom-orders-stats',
				query,
				selector: reportsSelector,
				defaultDateRange,
			} );

			// Table query
			const tableQuery = getReportTableQuery( {
				endpoint: 'custom-orders',
				query,
				defaultDateRange,
			} );

			// Table data
			const tableData = getReportTableData( {
				endpoint: 'custom-orders',
				query,
				selector: reportsSelector,
				tableQuery,
				defaultDateRange,
			} );

			return {
				chartData,
				summaryData,
				tableData,
				tableQuery,
				defaultDateRange,
				filters,
				advancedFilters,
				isLoadingChart: reportsSelector.isResolving( 'getReportStats', [
					'custom-orders-stats',
					tableQuery,
				] ),
				isLoadingTable: reportsSelector.isResolving( 'getReportStats', [
					'custom-orders',
					tableQuery,
				] ),
				isLoadingSummary: reportsSelector.isResolving( 'getReportStats', [
					'custom-orders-stats',
					tableQuery,
				] ),
			};
		} ),
		withDispatch( ( dispatch ) => ( {
			onQueryChange: ( newQuery ) => {
				dispatch( 'wc/admin/reports' ).updateQueryString( newQuery );
			},
		} ) )
	)( CustomOrdersReport );

	/**
	 * Register Custom Orders report in WooCommerce Admin
	 */
	wp.hooks.addFilter(
		'woocommerce_admin_pages_list',
		'company-analytics-reports/custom-orders',
		function( pages ) {
			pages.push( {
				container: 'woocommerce-page-custom-orders',
				component: WrappedCustomOrdersReport,
			} );
			return pages;
		}
	);
})();
