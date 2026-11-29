<?php
$pageTitle = 'Staff Directory & Shift Roster | Aurelia Luxury Hotel & Restaurant';
$basePath = '../';
$activeNav = 'employee-list';
$headerClass = 'px-4 sm:px-8 pt-4 pb-3 sm:pt-7 sm:pb-5';
$extraHeadCss = <<<'CSS'
/* ========================================================================= */
    /* SIDEBAR NAVIGATION IN SOPHISTICATED DEEP SLATE (#494D5F)                  */
    /* ========================================================================= */
    #app-dashboard-wrapper {
      z-index: auto !important;
    }

#mobile-drawer-backdrop {
      z-index: 90 !important;
    }

/* Mobile-only responsive containment and single-line table protection (Active ONLY on <= 767px) */
    @media (max-width: 767px) {
      html, body {
        overflow-x: hidden !important;
        max-width: 100vw !important;
        width: 100% !important;
      }
      #app-dashboard-wrapper, #main-app-content, #section-dashboard, main, section {
        overflow-x: hidden !important;
        max-width: 100% !important;
        min-width: 0 !important;
        width: 100% !important;
      }
      #section-dashboard > div.absolute.rounded-full,
      section > div.absolute.rounded-full.blur-3xl {
        display: none !important;
      }
      .Aurelia-card, .aurelia-card {
        max-width: 100% !important;
      }
      .overflow-x-auto, .overflow-x-scroll, .table-responsive, div:has(> table) {
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch !important;
        max-width: 100% !important;
        display: block !important;
        width: 100% !important;
      }
      .overflow-x-auto > table, .overflow-x-scroll > table, .Aurelia-card table:not(#print-invoice-area table), table.w-full {
        min-width: 560px !important;
      }
      table tbody td, table tfoot td, table td, table th, .Aurelia-table-header td, .Aurelia-table-header th {
        white-space: nowrap !important;
        word-break: normal !important;
        font-size: 11px !important;
        padding-top: 0.5rem !important;
        padding-bottom: 0.5rem !important;
        padding-left: 0.5rem !important;
        padding-right: 0.5rem !important;
      }
      [class*="badge"], .stat-badge-pill, [id*="-badge-"], table td span, .inline-flex.rounded-full {
        white-space: nowrap !important;
        flex-shrink: 0 !important;
        display: inline-flex !important;
      }
      table td .inline-flex.flex-col, table td .flex-col {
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

#app-sidebar {
      z-index: 55 !important;
      background: var(--aurelia-sidebar-bg, #494D5F) !important;
      border-right: 1px solid rgba(255, 255, 255, 0.08) !important;
      box-shadow: 4px 0 24px rgba(15, 23, 42, 0.12) !important;
      transition: width 0.25s cubic-bezier(0.4, 0, 0.2, 1);
      overflow: visible !important;
    }

#app-sidebar.is-collapsed .Aurelia-nav-item > div > svg,
    #app-sidebar.is-collapsed .aurelia-nav-item > div > svg,
    #app-sidebar.is-collapsed .finset-nav-item > div > svg {
      margin: 0 !important;
      display: block !important;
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

/* Employee Roster Table: White background by default, grey background + grey shadow on hover */
    #staff-table-card {
      background: #FFFFFF !important;
      border: 1px solid rgba(226, 232, 240, 0.95) !important;
      box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.06), 0 1px 3px rgba(15, 23, 42, 0.04) !important;
      backdrop-filter: none !important;
      -webkit-backdrop-filter: none !important;
    }

#staff-table-card::before {
      display: none !important;
      content: none !important;
    }

#page-staff-table {
      background-color: #FFFFFF !important;
      border-collapse: separate !important;
      border-spacing: 0 !important;
    }

#page-staff-tbody {
      background-color: transparent !important;
    }

#page-staff-tbody tr {
      position: relative;
      transition: background-color 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s cubic-bezier(0.16, 1, 0.3, 1), transform 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
    }

#page-staff-tbody tr td {
      transition: background-color 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
    }

/* Alternating Zebra Striping: 1 row light grey, 1 row white */
    #page-staff-tbody tr:nth-child(odd),
    #page-staff-tbody tr:nth-child(odd) td {
      background-color: #F1F5F9 !important;
    }

#page-staff-tbody tr:nth-child(even),
    #page-staff-tbody tr:nth-child(even) td {
      background-color: #FFFFFF !important;
    }

#page-staff-tbody tr:hover {
      box-shadow: 0 8px 24px -4px rgba(15, 23, 42, 0.16), 0 3px 8px -2px rgba(15, 23, 42, 0.08) !important;
      transform: translateY(-1px);
      z-index: 20;
    }

#page-staff-tbody tr:hover td {
      background-color: #E2E8F0 !important;
      border-color: #CBD5E1 !important;
    }

.dark #staff-table-card {
      background: #0F172A !important;
      border-color: #334155 !important;
    }

.dark #page-staff-table,
    .dark #page-staff-tbody {
      background-color: #0F172A !important;
    }

.dark #page-staff-tbody tr:nth-child(odd),
    .dark #page-staff-tbody tr:nth-child(odd) td {
      background-color: #131E32 !important;
    }

.dark #page-staff-tbody tr:nth-child(even),
    .dark #page-staff-tbody tr:nth-child(even) td {
      background-color: #0F172A !important;
    }

.dark #page-staff-tbody tr:hover td {
      background-color: #1E293B !important;
    }

.dark #page-staff-tbody tr:hover {
      box-shadow: 0 8px 24px -4px rgba(0, 0, 0, 0.6) !important;
    }

/* Primary layout flex containers in cells align to the start/left */
  table th > .flex,
  table th > .inline-flex,
  table td > .flex,
  table td > .inline-flex,
  table th .flex:not([class*="justify-center"]):not([class*="justify-end"]):not([class*="rounded"]):not([class*="w-"]),
  table th .inline-flex:not([class*="justify-center"]):not([class*="justify-end"]):not([class*="rounded"]):not([class*="w-"]),
  table td .flex:not([class*="justify-center"]):not([class*="justify-end"]):not([class*="rounded"]):not([class*="w-"]),
  table td .inline-flex:not([class*="justify-center"]):not([class*="justify-end"]):not([class*="rounded"]):not([class*="w-"]) {
    display: flex !important;
    justify-content: flex-start !important;
    text-align: left !important;
  }

table th .flex-col > *,
  table td .flex-col > * {
    text-align: left !important;
  }

/* Food Tile emoji specifically */
  table td [class*="rounded-xl"][class*="w-"] > span,
  table td [class*="rounded-2xl"][class*="w-"] > span {
    display: inline-block !important;
    text-align: center !important;
    line-height: 1 !important;
  }

/* Hide legacy wireframe SVG search icons in searchbar wrappers */
  div:has(> input[id*="search" i]) > svg,
  div:has(> input[id*="Search"]) > svg,
  div:has(> input[placeholder*="search" i]) > svg,
  div:has(> input[placeholder*="Search"]) > svg,
  div:has(> input[type="search"]) > svg,
  .relative:has(> input[id*="search" i]) > svg,
  .relative:has(> input[id*="Search"]) > svg,
  .relative:has(> input[placeholder*="search" i]) > svg,
  .relative:has(> input[placeholder*="Search"]) > svg,
  .relative:has(> input[type="search"]) > svg,
  span:has(> input[id*="search" i]) > svg,
  span:has(> input[placeholder*="search" i]) > svg,
  .aurelia-search-wrapper > svg {
    display: none !important;
    opacity: 0 !important;
    visibility: hidden !important;
    pointer-events: none !important;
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
      <div class="px-4 sm:px-8 pb-5 flex-1">

        <!-- ============================================================= -->
        <!-- 9. EMPLOYEES & STAFF DIRECTORY (STANDALONE PAGE)             -->
        <!-- ============================================================= -->
        <section id="section-employees" class="space-y-6">
          <!-- Page Header -->
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-3 gap-2 sm:gap-3 border-b border-slate-200 dark:border-slate-800">
            <div class="min-w-0 flex-1">
              <h2 class="text-base sm:text-lg md:text-xl font-bold text-slate-900 dark:text-white leading-tight break-words">Staff & Employee Directory</h2>
              <p class="text-[11px] sm:text-xs md:text-sm text-slate-400 mt-0.5 leading-snug break-words">Hotel staffing roster, shift assignments, and live departmental attendance</p>
            </div>
            <div class="hidden sm:flex items-center space-x-2.5 shrink-0">
              <button type="button" class="btn-page-add-employee-trigger btn-Aurelia-primary text-xs md:text-sm py-2 px-4 flex items-center space-x-1.5 shadow-sm">
                <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Add Employee</span>
              </button>
            </div>
          </div>

          <!-- Staff Status Metrics Strip (4 equal-sized cards) -->
          <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-4 items-stretch">
            <div class="Aurelia-card p-3 sm:p-4 flex flex-col justify-between h-full min-h-[92px] sm:min-h-[110px]">
              <span class="text-[9px] sm:text-[10px] md:text-xs font-bold uppercase tracking-wider text-slate-400 whitespace-nowrap truncate">Total Headcount</span>
              <div class="text-sm sm:text-2xl font-black text-slate-900 dark:text-white my-1 whitespace-nowrap truncate">48 Staff</div>
              <span class="text-[10px] md:text-xs text-slate-400 font-medium whitespace-nowrap truncate flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-slate-400 flex-shrink-0"></span>
                <span>6 Departments</span>
              </span>
            </div>
            <div class="Aurelia-card p-3 sm:p-4 flex flex-col justify-between h-full min-h-[92px] sm:min-h-[110px]">
              <span class="text-[9px] sm:text-[10px] md:text-xs font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400 whitespace-nowrap truncate">Active On Duty</span>
              <div class="text-sm sm:text-2xl font-black text-emerald-600 dark:text-emerald-400 my-1 whitespace-nowrap truncate">42 Staff</div>
              <span class="text-[10px] md:text-xs text-slate-400 font-medium flex items-center gap-1.5 whitespace-nowrap truncate">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 flex-shrink-0"></span>
                <span>87.5% Duty Rate</span>
              </span>
            </div>
            <div class="Aurelia-card p-3 sm:p-4 flex flex-col justify-between h-full min-h-[92px] sm:min-h-[110px]">
              <span class="text-[9px] sm:text-[10px] md:text-xs font-bold uppercase tracking-wider text-amber-700 dark:text-amber-400 whitespace-nowrap truncate">On Leave Today</span>
              <div class="text-sm sm:text-2xl font-black text-amber-600 dark:text-amber-400 my-1 whitespace-nowrap truncate">6 Staff</div>
              <span class="text-[10px] md:text-xs text-slate-400 font-medium flex items-center gap-1.5 whitespace-nowrap truncate">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 flex-shrink-0"></span>
                <span>12.5% Approved Leave</span>
              </span>
            </div>
            <div class="Aurelia-card p-3 sm:p-4 flex flex-col justify-between h-full min-h-[92px] sm:min-h-[110px]">
              <span class="text-[9px] sm:text-[10px] md:text-xs font-bold uppercase tracking-wider text-slate-400 whitespace-nowrap truncate">Active Shifts</span>
              <div class="text-sm sm:text-2xl font-black text-[#14213D] dark:text-white my-1 whitespace-nowrap truncate">3 Rotations</div>
              <span class="text-[10px] md:text-xs text-slate-400 font-medium whitespace-nowrap truncate flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-blue-500 flex-shrink-0"></span>
                <span>Morning • Day • Night</span>
              </span>
            </div>
          </div>

          <!-- Filter Controls & Add Employee Action Row -->
          <div class="flex flex-col gap-3">
            <div class="flex flex-wrap items-center justify-between gap-2.5">
              <div class="flex items-center justify-between sm:justify-start gap-2.5">
                <button type="button" class="btn-staff-filter active py-1.5 px-3.5 rounded-full text-xs md:text-sm font-semibold bg-[#14213D] text-white shadow-xs cursor-pointer flex-shrink-0" data-filter="all">
                  All (48)
                </button>
                <!-- Responsive Add Employee Button (shown beside filter on mobile, hidden on desktop where it is in header) -->
                <button type="button" id="btn-page-add-employee" class="btn-page-add-employee-trigger btn-Aurelia-primary text-xs py-1.5 px-3 sm:hidden flex items-center space-x-1.5 shadow-sm rounded-full flex-shrink-0 font-bold">
                  <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                  </svg>
                  <span>+ Add Employee</span>
                </button>
              </div>

              <select id="select-page-staff-dept" class="Aurelia-input text-xs md:text-sm py-2 pl-3 pr-8 sm:pl-4 sm:pr-10 font-semibold cursor-pointer w-full sm:w-auto">
                <option value="all">All Departments (6)</option>
                <option value="Front Office">Front Office (8)</option>
                <option value="Culinary & Kitchen">Culinary & Kitchen (12)</option>
                <option value="Food & Beverage">Food & Beverage (12)</option>
                <option value="Housekeeping">Housekeeping (10)</option>
                <option value="Engineering & Maintenance">Engineering & Maintenance (4)</option>
                <option value="Security & Operations">Security & Operations (2)</option>
              </select>
            </div>

            <div class="relative w-full">
              <input type="text" id="input-page-staff-search" class="Aurelia-input w-full text-xs md:text-sm pl-9 font-medium"
                placeholder="Search staff by name, role...">
              <svg style="display:none !important;" class="w-4 h-4 stroke-current text-slate-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
              </svg>
            </div>
          </div>

          <!-- Staff Table -->
          <div id="staff-table-card" class="Aurelia-card p-0 overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
              <table id="page-staff-table" class="w-full text-xs md:text-sm text-center">
                <thead class="bg-slate-50/70 dark:bg-slate-800 text-slate-500 font-semibold text-[10px] md:text-xs border-b border-slate-200 dark:border-slate-700">
                  <tr>
                    <th class="py-2.5 px-2.5 sm:py-3.5 sm:px-4 whitespace-nowrap">Employee ID</th>
                    <th class="py-2.5 px-2.5 sm:py-3.5 sm:px-4">Employee Name</th>
                    <th class="py-2.5 px-2.5 sm:py-3.5 sm:px-4">Role & Department</th>
                    <th class="py-2.5 px-2.5 sm:py-3.5 sm:px-4">Assigned Station</th>
                    <th class="py-2.5 px-2.5 sm:py-3.5 sm:px-4">Shift Timing</th>
                    <th class="py-2.5 px-2.5 sm:py-3.5 sm:px-4 text-center">Status</th>
                    <th class="py-2.5 px-2.5 sm:py-3.5 sm:px-4">Contact</th>
                  </tr>
                </thead>
                <tbody id="page-staff-tbody" class="divide-y divide-slate-100 dark:divide-slate-800">
                  <!-- Rendered dynamically by main.js -->
                </tbody>
              </table>
            </div>
            <div id="page-staff-empty" class="p-8 text-center text-xs md:text-sm text-slate-400 hidden">
              No staff members found matching your search.
            </div>
            <div class="px-2.5 py-2 sm:p-3.5 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-1.5 sm:gap-2 text-[8.5px] sm:text-xs md:text-sm text-slate-400">
              <span id="page-staff-count-label" class="whitespace-nowrap flex-shrink-0">Showing 48 of 48 staff members</span>
              <span class="whitespace-nowrap flex-shrink-0 text-right">Active Hotel Operations</span>
            </div>
          </div>
        </section>

      </div>
      
<?php require_once dirname(__DIR__) . '/footer.php'; ?>
