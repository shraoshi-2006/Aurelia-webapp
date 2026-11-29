<?php
$pageTitle = 'Hotel Departments | Aurelia Luxury Hotel';
$basePath = '../';
$activeNav = 'all-department';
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

/* ========================================================================= */
    /* LUXURY NUMBER SCROLLER / ODOMETER DIGIT REEL ENGINE                      */
    /* ========================================================================= */
    .num-scroller-wrap {
      display: inline-flex !important;
      align-items: baseline;
      vertical-align: baseline;
      line-height: 1.18;
      font-variant-numeric: tabular-nums;
      -moz-font-feature-settings: "tnum";
      -webkit-font-feature-settings: "tnum";
      font-feature-settings: "tnum";
      position: relative;
      overflow: hidden;
      user-select: none;
    }

.num-scroller-col {
      display: inline-block;
      position: relative;
      height: 1.18em;
      line-height: 1.18em;
      overflow: hidden;
      vertical-align: baseline;
      text-align: center;
      min-width: 0.58em;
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
        <!-- ============================================================= -->
        <!-- HOTEL DEPARTMENTS DIRECTORY (STANDALONE PAGE)                 -->
        <!-- ============================================================= -->
        <section id="section-all-departments" class="space-y-6">
          <div id="modal-all-departments" class="w-full space-y-6 flex flex-col">

            <!-- Page Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-3 gap-3 flex-shrink-0 border-b border-slate-200/80 dark:border-slate-800">
              <div class="flex items-center space-x-3 min-w-0">
                <div
                  class="w-9 h-9 sm:w-10 sm:h-10 rounded-full flex-shrink-0 aspect-square bg-gradient-to-tr from-[#14213D] to-[#FCA311] flex items-center justify-center text-white shadow-md">
                  <svg class="w-4 h-4 sm:w-5 sm:h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                      d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                  </svg>
                </div>
                <div class="min-w-0 flex-1">
                  <div class="flex flex-wrap items-center gap-2">
                    <h3 class="text-sm sm:text-base md:text-lg font-bold text-slate-900 dark:text-white leading-tight">Hotel Departments</h3>
                    <span id="modal-dept-count-badge"
                      class="px-2 py-0.5 rounded-full text-[9.5px] sm:text-[10px] font-bold bg-[#14213D] text-[#FCA311] whitespace-nowrap">6
                      Departments</span>
                  </div>
                  <p class="text-[11px] sm:text-xs text-slate-400 mt-0.5 leading-tight break-words">Operational wings, departmental hierarchy, staff allocations & shift
                    management</p>
                </div>
              </div>
              <div class="flex items-center space-x-2 self-start sm:self-auto shrink-0">
                <a href="add_department.php" id="btn-open-add-dept-from-list"
                  class="btn-Aurelia-primary text-xs py-1.5 px-3 sm:py-2 sm:px-3.5 flex items-center space-x-1.5 shadow-sm whitespace-nowrap rounded-full">
                  <span>+</span>
                  <span>Add New Department</span>
                </a>
              </div>
            </div>

            <!-- Department Metrics Strip -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 flex-shrink-0">
              <div
                class="Aurelia-card p-3.5">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-0.5">Total
                  Departments</span>
                <div id="stat-dept-count" class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white">6
                  Wings</div>
                <span class="text-[10px] text-emerald-600 font-semibold">100% Active</span>
              </div>
              <div
                class="Aurelia-card p-3.5">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-0.5">Total Assigned
                  Staff</span>
                <div id="stat-dept-staff" class="text-lg sm:text-xl font-extrabold text-[#14213D] dark:text-white">48
                  Staff</div>
                <span class="text-[10px] text-slate-400 font-medium">8.0 avg / dept</span>
              </div>
              <div
                class="Aurelia-card p-3.5">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-0.5">24/7
                  Coverage</span>
                <div class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white">3 Units</div>
                <span class="text-[10px] text-amber-600 font-medium">Front Desk • Security • Maint</span>
              </div>
              <div
                class="Aurelia-card p-3.5">
                <span
                  class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400 block mb-0.5">Service
                  Status</span>
                <div class="text-lg sm:text-xl font-extrabold text-emerald-700 dark:text-emerald-400">All Normal</div>
                <span class="text-[10px] text-emerald-600 font-semibold">● Zero service bottlenecks</span>
              </div>
            </div>

            <!-- Search & Filters -->
            <div class="flex items-center justify-between gap-3 flex-shrink-0">
              <div class="relative flex-1">
                <input type="text" id="modal-dept-search" class="Aurelia-input w-full text-xs pl-9 font-medium"
                  placeholder="Search department by title, code, head of department or floor...">
                <svg style="display:none !important;"
                  class="w-4 h-4 stroke-current text-slate-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24"
                  stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round"
                    d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
              </div>
            </div>

            <!-- Departments Table Container -->
            <div
              class="Aurelia-card p-0 overflow-hidden">
              <div class="overflow-x-auto">
                <table class="w-full text-xs text-center border-collapse">
                  <thead
                    class="bg-slate-50/70 dark:bg-slate-800/90 text-slate-500 dark:text-slate-400 font-semibold text-[10px] sm:text-[11px] border-b border-slate-200 dark:border-slate-700 select-none">
                    <tr>
                      <th class="py-3 px-3 font-bold uppercase tracking-wider">Department</th>
                      <th class="py-3 px-2 font-bold uppercase tracking-wider whitespace-nowrap">Code</th>
                      <th class="py-3 px-2.5 font-bold uppercase tracking-wider whitespace-nowrap">Head of Dept</th>
                      <th class="py-3 px-2 font-bold uppercase tracking-wider whitespace-nowrap text-center">Staff Quota
                      </th>
                      <th class="py-3 px-2.5 font-bold uppercase tracking-wider whitespace-nowrap">Station / Location
                      </th>
                      <th class="py-3 px-2 font-bold uppercase tracking-wider whitespace-nowrap">Shift Schedule</th>
                      <th class="py-3 px-2 font-bold uppercase tracking-wider whitespace-nowrap text-center">Status</th>
                      <th class="py-3 px-3 font-bold uppercase tracking-wider whitespace-nowrap text-center">Actions
                      </th>
                    </tr>
                  </thead>
                  <tbody id="modal-dept-grid"
                    class="divide-y divide-slate-100 dark:divide-slate-800/80">
                    <!-- Populated by main.js -->
                  </tbody>
                </table>
              </div>
              <div id="modal-dept-empty" class="p-8 text-center text-xs text-slate-400 hidden">
                No departments found matching your search.
              </div>
              <div
                class="px-5 py-3.5 bg-white/30 dark:bg-slate-800/80 border-t border-slate-200/80 dark:border-slate-800 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span id="modal-dept-footer-count" class="font-medium">Showing 6 of 6 departments</span>
                <span
                  class="font-semibold text-slate-400 dark:text-slate-500 text-[11px] uppercase tracking-wider">Hotel
                  Operational Divisions</span>
              </div>
            </div>

          </div>
        </section>

      </div>
      
<?php require_once dirname(__DIR__) . '/footer.php'; ?>
