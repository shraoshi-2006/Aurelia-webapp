<?php
$pageTitle = 'Billing Details | Aurelia Hotel & Restaurant Management';
$basePath = '../';
$activeNav = 'billing-details';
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
      main,
      section {
        overflow-x: hidden !important;
        max-width: 100% !important;
        width: 100% !important;
        min-width: 0 !important;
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
require_once dirname(__DIR__) . '/header.php';
require_once dirname(__DIR__) . '/sidebar.php';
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
        <!-- 2. TRANSACTIONS / BILLING SECTION -->
        <!-- ============================================================= -->
        <section id="section-billing" class="space-y-4">

          <!-- Header & Quick Action -->
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-1 gap-2">
            <div>
              <h1 class="text-base sm:text-lg font-bold text-[#14213D] dark:text-white">Billing Details &amp; History
              </h1>
              <span class="text-xs text-slate-400 font-medium">Hotel Aurelia Invoices, Payment History &amp; Revenue
                Ledger</span>
            </div>
            <div class="flex items-center space-x-2">
              <button type="button" id="btn-export-billing-csv" onclick="exportBillingsToCSV()"
                class="inline-flex items-center space-x-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold text-[#14213D] bg-white border border-[#E5E5E5] hover:border-[#FCA311] hover:text-[#FCA311] transition-all shadow-xs cursor-pointer"
                title="Download CSV Ledger">
                <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                <span>Export CSV</span>
              </button>
              <a href="add-bill.php"
                class="inline-flex items-center space-x-1.5 px-4 py-1.5 rounded-full text-xs font-semibold text-white bg-[#14213D] hover:bg-[#FCA311] hover:text-black transition-all shadow-sm">
                <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Add Bill</span>
              </a>
            </div>
          </div>

          <!-- Summary Stat Cards -->
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Card 1: Total Invoiced -->
            <div class="Aurelia-card p-4 space-y-1">
              <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Invoiced</div>
              <div id="billing-details-stat-total" class="text-xl font-extrabold text-[#14213D] dark:text-white">₹0.00
              </div>
              <div class="text-[11px] text-slate-400 font-medium">Cumulative gross revenue</div>
            </div>
            <!-- Card 2: Paid Revenue -->
            <div class="Aurelia-card p-4 space-y-1">
              <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Paid Revenue</div>
              <div id="billing-details-stat-paid" class="text-xl font-extrabold text-[#12B76A]">₹0.00</div>
              <div class="text-[11px] text-slate-400 font-medium">Settled &amp; verified payments</div>
            </div>
            <!-- Card 3: Total Invoices -->
            <div class="Aurelia-card p-4 space-y-1">
              <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Invoices</div>
              <div id="billing-details-stat-count" class="text-xl font-extrabold text-[#FCA311]">0</div>
              <div class="text-[11px] text-slate-400 font-medium">Generated tax invoices</div>
            </div>
            <!-- Card 4: GST Collected -->
            <div class="Aurelia-card p-4 space-y-1">
              <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">GST Collected (5%)</div>
              <div id="billing-details-stat-tax" class="text-xl font-extrabold text-[#14213D] dark:text-white">₹0.00
              </div>
              <div class="text-[11px] text-slate-400 font-medium">CGST + SGST tax ledger</div>
            </div>
          </div>

          <!-- Dummy/Hidden create container so scripts don't fail -->
          <div id="subtab-create-bill" class="hidden"></div>

          <!-- DEDICATED BILLING DETAILS / HISTORY -->
          <div id="subtab-billing-history" class="space-y-4">
            <div class="flex flex-col gap-3">
              <div class="flex flex-wrap items-center gap-2">
                <!-- Calendar Date Range Filter -->

                <select id="filter-history-payment" class="Aurelia-input text-xs py-1.5 px-3 rounded-full">
                  <option value="">All Payment Methods</option>
                  <option value="Cash">💵 Cash</option>
                  <option value="Card">💳 Card</option>
                  <option value="UPI">📱 UPI</option>
                  <option value="Draft">Drafts Only</option>
                </select>
              </div>
              <div class="w-full">
                <input type="text" id="filter-history-search" class="Aurelia-input w-full text-xs"
                  placeholder="Search bill number, customer...">
              </div>
            </div>

            <!-- History Table -->
            <div class="Aurelia-card overflow-hidden">
              <div class="overflow-x-auto p-4">
                <table class="w-full text-xs text-center">
                  <thead>
                    <tr class="Aurelia-table-header text-slate-500 dark:text-slate-400 font-semibold text-[11px]">
                      <th class="py-2.5 px-4">Bill No</th>
                      <th class="py-2.5 px-4">Customer</th>
                      <th class="py-2.5 px-4">Date & Time</th>
                      <th class="py-2.5 px-4">Payment</th>
                      <th class="py-2.5 px-4 text-center">Grand Total</th>
                      <th class="py-2.5 px-4 text-center">Status</th>
                      <th class="py-2.5 px-4 text-center">Actions</th>
                    </tr>
                  </thead>
                  <tbody id="billing-history-tbody" class="divide-y divide-slate-100 dark:divide-slate-800">
                    <!-- Populated dynamically -->
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </section>

      </div>
      
<?php require_once dirname(__DIR__) . '/footer.php'; ?>
