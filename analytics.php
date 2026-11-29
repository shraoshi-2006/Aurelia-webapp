<?php
$pageTitle = 'Revenue & Sales Analytics | Aurelia Hotel';
$basePath = '';
$activeNav = 'analytics';
$extraHeadCss = <<<'CSS'
/* ========================================================================= */
    /* SIDEBAR NAVIGATION IN SOPHISTICATED DEEP SLATE (#494D5F)                  */
    /* ========================================================================= */
    /* Mobile-only responsive containment and single-line table protection (Active ONLY on <= 767px) */
    @media (max-width: 767px) {

      html,
      body {
        overflow-x: hidden !important;
        max-width: 100vw !important;
        width: 100% !important;
      }

      #app-dashboard-wrapper,
      #main-app-content,
      #section-dashboard,
      main,
      section {
        overflow-x: hidden !important;
        max-width: 100% !important;
        min-width: 0 !important;
        width: 100% !important;
      }

      #section-dashboard>div.absolute.rounded-full,
      section>div.absolute.rounded-full.blur-3xl {
        display: none !important;
      }

      .Aurelia-card,
      .aurelia-card {
        max-width: 100% !important;
      }

      .overflow-x-auto,
      .overflow-x-scroll,
      .table-responsive,
      div:has(> table) {
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch !important;
        max-width: 100% !important;
        display: block !important;
        width: 100% !important;
      }

      .overflow-x-auto>table,
      .overflow-x-scroll>table,
      .Aurelia-card table:not(#print-invoice-area table),
      table.w-full {
        min-width: 560px !important;
      }

      table tbody td,
      table tfoot td,
      table td,
      table th,
      .Aurelia-table-header td,
      .Aurelia-table-header th {
        white-space: nowrap !important;
        word-break: normal !important;
        font-size: 11px !important;
        padding-top: 0.5rem !important;
        padding-bottom: 0.5rem !important;
        padding-left: 0.5rem !important;
        padding-right: 0.5rem !important;
      }

      [class*="badge"],
      .stat-badge-pill,
      [id*="-badge-"],
      table td span,
      .inline-flex.rounded-full {
        white-space: nowrap !important;
        flex-shrink: 0 !important;
        display: inline-flex !important;
      }

      table td .inline-flex.flex-col,
      table td .flex-col {
        white-space: nowrap !important;
        min-width: 120px !important;
      }

      #device-activity-scroll-wrap table {
        min-width: 520px !important;
      }

      .calendar-range-capsule {
        max-width: 100% !important;
        overflow-x: auto !important;
      }

      .calendar-range-capsule input[type="date"] {
        max-width: 95px !important;
      }

      /* Universal Mobile-First Fluid Containment & Anti-Scramble Engine */
      * {
        box-sizing: border-box !important;
      }

      /* Force all section headers, subbars, and button strips to flex-wrap cleanly */
      header,
      .app-sticky-header,
      #top-desktop-header,
      section > div.flex,
      section > div > div.flex {
        flex-wrap: wrap !important;
        max-width: 100% !important;
      }

      /* Protect typography from blowing out containers on 320px - 430px screens */
      h1, h2, h3, h4, h5, h6 {
        word-break: break-word !important;
        overflow-wrap: break-word !important;
        max-width: 100% !important;
      }

      h1 {
        font-size: clamp(1rem, 4vw, 1.35rem) !important;
        line-height: 1.25 !important;
      }

      h2 {
        font-size: clamp(0.95rem, 3.8vw, 1.25rem) !important;
        line-height: 1.25 !important;
      }

      h3 {
        font-size: clamp(0.85rem, 3.2vw, 1.1rem) !important;
        line-height: 1.25 !important;
      }

      /* Prevent buttons, action pills and tags from colliding or squishing */
      .btn-Aurelia-primary,
      .btn-aurelia-primary,
      .btn-Aurelia-secondary,
      .btn-aurelia-secondary,
      .quick-nav-bill,
      button,
      a[class*="rounded-full"],
      a[class*="btn-"] {
        flex-shrink: 0 !important;
      }

      /* Fluid form inputs and selects */
      input, select, textarea, .Aurelia-input {
        max-width: 100% !important;
        font-size: 12px !important;
      }

      /* Equalize and protect metric grids */
      .grid.grid-cols-2 {
        gap: 0.5rem !important;
      }

      /* Universal modal dialog containment on small screens */
      .fixed > .Aurelia-card,
      .fixed > div[class*="Aurelia-card"],
      div[id^="modal-"] > .Aurelia-card,
      div[id^="modal-"] > div {
        max-width: calc(100vw - 1rem) !important;
        width: 100% !important;
        max-height: 94vh !important;
        overflow-y: auto !important;
        margin: auto !important;
      }

      /* Mobile Sidebar & Controls Viewport Containment */
      #app-sidebar {
        height: 100vh !important;
        height: 100dvh !important;
        max-height: 100% !important;
        max-height: 100dvh !important;
        top: 0 !important;
        bottom: 0 !important;
        display: flex !important;
        flex-direction: column !important;
        justify-content: space-between !important;
        overflow: hidden !important;
      }

      #sidebar-quicklinks-scroll {
        flex: 1 1 0% !important;
        min-height: 0 !important;
        overflow-y: auto !important;
        -webkit-overflow-scrolling: touch !important;
      }

      #sidebar-bottom-controls {
        flex-shrink: 0 !important;
        padding-top: 10px !important;
        padding-bottom: max(16px, env(safe-area-inset-bottom, 16px)) !important;
        background: var(--aurelia-sidebar-bg, #494D5F) !important;
        border-top: 1px solid rgba(255, 255, 255, 0.1) !important;
        z-index: 10 !important;
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
      }

      #sidebar-bottom-row {
        display: flex !important;
        align-items: center !important;
        visibility: visible !important;
        opacity: 1 !important;
      }

      #btn-sidebar-logout,
      #btn-sidebar-help {
        display: flex !important;
        visibility: visible !important;
        opacity: 1 !important;
      }

    }
CSS;
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/sidebar.php';
?>


      <!-- SUB-ACTION BAR: Date Filter Pill & Widgets Action Buttons -->
      <div
        class="px-6 sm:px-8 pt-3 sm:pt-4 pb-2 sm:pb-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 relative z-10">

        <!-- Left: Date Range Calendar ("From" this "To" this) -->
        <div class="flex flex-wrap items-center gap-2.5">
          <!-- Calendar Range Capsule -->
          <div
            class="calendar-range-capsule flex items-center bg-white rounded-full px-3 py-1.5 border border-[#E5E5E5] shadow-xs hover:border-[#FCA311] transition-all cursor-pointer">
            <!-- First Calendar Icon (Live, Clickable) -->
            <button type="button" class="calendar-icon-trigger p-1 mr-1.5 text-[#FCA311] cursor-pointer"
              title="Choose start date">
              <svg class="w-4 h-4 stroke-current flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
              </svg>
            </button>
            <div class="flex items-center space-x-1">
              <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">From</span>
              <input type="date" id="input-global-date-from" value="2026-01-01"
                class="date-picker-input text-xs font-bold text-[#14213D] bg-transparent border-0 focus:outline-none cursor-pointer"
                title="Select date">
            </div>
            <!-- Middle Calendar Icon (Live, Clickable) -->
            <button type="button" class="calendar-icon-trigger p-0.5 mx-1 text-[#FCA311] cursor-pointer"
              title="Choose date">
              <svg class="w-4 h-4 stroke-current flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
              </svg>
            </button>
            <!-- To Date Input -->
            <div class="flex items-center space-x-1">
              <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">To</span>
              <input type="date" id="input-global-date-to" value="2026-10-27"
                class="date-picker-input text-xs font-bold text-[#14213D] dark:text-white bg-transparent border-0 focus:outline-none cursor-pointer"
                title="Select end date">
            </div>
          </div>
        </div>

      </div>

      <!-- MAIN SCROLLABLE DASHBOARD VIEW CONTAINER -->
      <div class="px-6 sm:px-8 pb-5 flex-1">

        <!-- ============================================================= -->
        <!-- 6. ANALYTICS & REPORTS SECTION -->
        <!-- ============================================================= -->
        <section id="section-analytics" class="space-y-6">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-3 gap-3">
            <div>
              <h2 class="text-lg font-bold text-slate-900 dark:text-white">Revenue & Sales Analytics</h2>
              <p class="text-xs text-slate-400">Deep financial summaries, tax breakdown, and top dishes</p>
            </div>
            <!-- Calendar Date Range ("From" this "To" this) with Quick Range Presets -->
            <div class="flex flex-wrap items-center gap-2">
              <div
                class="calendar-range-capsule flex items-center bg-white dark:bg-slate-800 rounded-full px-3 py-1.5 border border-[#E5E5E5] dark:border-slate-700 shadow-xs hover:border-[#FCA311] transition-all cursor-pointer">

                <!-- Quick Presets -->
                <div
                  class="inline-flex rounded-full border border-slate-200 dark:border-slate-700 p-0.5 text-xs font-semibold bg-white dark:bg-slate-800">
                  <button type="button"
                    class="analytics-preset-btn px-2.5 py-1 rounded-full text-slate-600 hover:text-slate-900"
                    data-preset="today">Today</button>
                  <button type="button"
                    class="analytics-preset-btn px-2.5 py-1 rounded-full text-slate-600 hover:text-slate-900"
                    data-preset="week">7 Days</button>
                  <button type="button"
                    class="analytics-preset-btn px-2.5 py-1 rounded-full active bg-[#14213D] text-white"
                    data-preset="month">This Month</button>
                  <button type="button"
                    class="analytics-preset-btn px-2.5 py-1 rounded-full text-slate-600 hover:text-slate-900"
                    data-preset="year">This Year</button>
                  <button type="button"
                    class="analytics-preset-btn px-2.5 py-1 rounded-full text-slate-600 hover:text-slate-900"
                    data-preset="all">All Time</button>
                </div>
              </div>
            </div>
          </div>

          <!-- 4 Report KPI Cards -->
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="Aurelia-card p-5">
              <span class="text-xs text-slate-500 font-semibold">Total Tax (GST 5%)</span>
              <div id="report-tax-collected" class="text-xl font-bold text-slate-900 dark:text-white mt-1">₹0.00</div>
              <span class="text-[10px] text-slate-400 mt-0.5 block">CGST 2.5% + SGST 2.5%</span>
            </div>
            <div class="Aurelia-card p-5">
              <span class="text-xs text-slate-500 font-semibold">Total Discounts Given</span>
              <div id="report-discounts-given" class="text-xl font-bold text-slate-900 dark:text-white mt-1">₹0.00</div>
              <span class="text-[10px] text-slate-400 mt-0.5 block">Promotional reductions</span>
            </div>
            <div class="Aurelia-card p-5">
              <span class="text-xs text-slate-500 font-semibold">Average Bill Value</span>
              <div id="report-avg-bill" class="text-xl font-bold text-slate-900 dark:text-white mt-1">₹0.00</div>
              <span class="text-[10px] text-slate-400 mt-0.5 block">Per completed transaction</span>
            </div>
            <div class="Aurelia-card p-5">
              <span class="text-xs text-slate-500 font-semibold">Net Period Revenue</span>
              <div id="report-net-revenue" class="text-xl font-bold text-[#14213D] mt-1">₹0.00</div>
              <span class="text-[10px] text-slate-400 mt-0.5 block">Excluding statutory taxes</span>
            </div>
          </div>

          <!-- Top 5 Selling Items Table -->
          <div class="Aurelia-card p-6">
            <h4 class="text-xs font-bold text-slate-800 dark:text-slate-200 uppercase tracking-wider mb-4">Top 5 Popular
              Menu Items</h4>
            <div class="overflow-x-auto">
              <table class="w-full text-xs">
                <thead>
                  <tr class="Aurelia-table-header text-slate-500 dark:text-slate-400 font-semibold text-[11px]">
                    <th class="py-2.5 px-4 w-12 text-center">#</th>
                    <th class="py-2.5 px-4 text-left">Item Name</th>
                    <th class="py-2.5 px-4 text-left">Category</th>
                    <th class="py-2.5 px-4 text-center">Units Sold</th>
                    <th class="py-2.5 px-4 text-right">Total Revenue</th>
                  </tr>
                </thead>
                <tbody id="top-selling-items-tbody" class="divide-y divide-slate-100 dark:divide-slate-800">
                  <!-- Dynamically populated -->
                </tbody>
              </table>
            </div>
          </div>
        </section>

      </div>
      
<?php require_once __DIR__ . '/footer.php'; ?>
