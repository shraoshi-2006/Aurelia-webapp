<?php
$pageTitle = 'Notifications | Aurelia Hotel';
$basePath = '';
$activeNav = 'notifications';
$extraHeadScripts = <<<'HTML'
<script>
    // Full notification page is retired in favor of the YouTube-style floating dropdown flyout
    window.location.replace('index.php#dashboard');
  </script>
HTML;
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
        <!-- 5. BUDGET / CUSTOMERS SECTION -->
        <!-- ============================================================= -->
      <!-- SECTION: NOTIFICATION CENTRE -->
      <section id="section-notifications" class="space-y-6">
        <!-- Header Banner -->
        <div class="Aurelia-card p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
          <div class="space-y-1.5">
            <div class="flex flex-wrap items-center gap-2.5">
              <h1 class="text-2xl sm:text-[28px] font-bold text-[#14213D] dark:text-white tracking-tight">
                Notifications
              </h1>
              <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100/80 dark:bg-amber-900/40 text-amber-800 dark:text-amber-300 border border-amber-300/60 dark:border-amber-700/50">
                <span class="w-1.5 h-1.5 rounded-full bg-[#FCA311]"></span>
                Live Centre
              </span>
            </div>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">
              Stay updated with everything happening at Aurelia.
            </p>
            <div class="flex flex-wrap items-center gap-3 pt-1 text-xs text-slate-600 dark:text-slate-300">
              <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/70 dark:bg-slate-800/70 border border-slate-200/70 dark:border-slate-700">
                Total: <strong id="notif-header-total" class="text-[#14213D] dark:text-white">0</strong>
              </span>
              <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/70 dark:bg-slate-800/70 border border-slate-200/70 dark:border-slate-700">
                Unread: <strong id="notif-header-unread" class="text-rose-600 dark:text-rose-400">0</strong>
              </span>
              <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/70 dark:bg-slate-800/70 border border-slate-200/70 dark:border-slate-700">
                Important: <strong id="notif-header-important" class="text-amber-600 dark:text-amber-400">0</strong>
              </span>
            </div>
          </div>

          <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" id="btn-notif-mark-all-read"
              class="btn-Aurelia-primary text-xs py-2.5 px-4 flex items-center gap-1.5 cursor-pointer">
              <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <span>Mark All as Read</span>
            </button>
            <button type="button" id="btn-notif-clear-all"
              class="btn-Aurelia-secondary text-xs py-2.5 px-4 flex items-center gap-1.5 text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/30 border-rose-200 dark:border-rose-900/50 cursor-pointer">
              <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
              </svg>
              <span>Clear All Notifications</span>
            </button>
          </div>
        </div>

        <!-- Four Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          <button type="button" data-notif-shortcut="all"
            class="Aurelia-card p-5 text-left transition-all hover:scale-[1.01] cursor-pointer">
            <div class="flex items-center justify-between">
              <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">All Notifications</span>
              <span class="w-9 h-9 rounded-xl bg-slate-500/10 text-[#14213D] dark:text-slate-200 flex items-center justify-center">
                <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                </svg>
              </span>
            </div>
            <p id="stat-notif-all" class="mt-2.5 text-2xl sm:text-3xl font-extrabold text-[#14213D] dark:text-white">0</p>
            <p class="mt-1 text-[11px] text-slate-400">Across all Aurelia modules</p>
          </button>

          <button type="button" data-notif-shortcut="unread"
            class="Aurelia-card p-5 text-left transition-all hover:scale-[1.01] cursor-pointer">
            <div class="flex items-center justify-between">
              <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Unread</span>
              <span class="w-9 h-9 rounded-xl bg-rose-500/15 text-rose-600 dark:text-rose-400 flex items-center justify-center">
                <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                </svg>
              </span>
            </div>
            <p id="stat-notif-unread" class="mt-2.5 text-2xl sm:text-3xl font-extrabold text-rose-600 dark:text-rose-400">0</p>
            <p class="mt-1 text-[11px] text-slate-400">Click to filter unread only</p>
          </button>

          <button type="button" data-notif-shortcut="important"
            class="Aurelia-card p-5 text-left transition-all hover:scale-[1.01] cursor-pointer">
            <div class="flex items-center justify-between">
              <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Important</span>
              <span class="w-9 h-9 rounded-xl bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
              </span>
            </div>
            <p id="stat-notif-important" class="mt-2.5 text-2xl sm:text-3xl font-extrabold text-[#FCA311]">0</p>
            <p class="mt-1 text-[11px] text-slate-400">Priority &amp; critical alerts</p>
          </button>

          <button type="button" data-notif-shortcut="today"
            class="Aurelia-card p-5 text-left transition-all hover:scale-[1.01] cursor-pointer">
            <div class="flex items-center justify-between">
              <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Today</span>
              <span class="w-9 h-9 rounded-xl bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                </svg>
              </span>
            </div>
            <p id="stat-notif-today" class="mt-2.5 text-2xl sm:text-3xl font-extrabold text-emerald-600 dark:text-emerald-400">0</p>
            <p class="mt-1 text-[11px] text-slate-400">Activity logged today</p>
          </button>
        </div>

        <!-- Filters, Categories & Search Controls -->
        <div class="Aurelia-card p-4 sm:p-5 space-y-3.5">
          <!-- Row 1: Category Pills -->
          <div class="flex flex-wrap items-center gap-2">
            <button type="button" data-category="All"
              class="notif-cat-btn whitespace-nowrap inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-[#14213D] text-white shadow-xs transition-all cursor-pointer">
              <span>All</span>
              <span class="notif-cat-count px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-white/20">0</span>
            </button>
            <button type="button" data-category="Orders"
              class="notif-cat-btn whitespace-nowrap inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-white/70 text-slate-600 dark:bg-slate-800/70 dark:text-slate-300 border border-slate-200/70 dark:border-slate-700 transition-all cursor-pointer">
              <span>Orders</span>
              <span class="notif-cat-count px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-200/70 dark:bg-slate-700">0</span>
            </button>
            <button type="button" data-category="Leave Requests"
              class="notif-cat-btn whitespace-nowrap inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-white/70 text-slate-600 dark:bg-slate-800/70 dark:text-slate-300 border border-slate-200/70 dark:border-slate-700 transition-all cursor-pointer">
              <span>Leave Requests</span>
              <span class="notif-cat-count px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-200/70 dark:bg-slate-700">0</span>
            </button>
            <button type="button" data-category="Billing &amp; Payments"
              class="notif-cat-btn whitespace-nowrap inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-white/70 text-slate-600 dark:bg-slate-800/70 dark:text-slate-300 border border-slate-200/70 dark:border-slate-700 transition-all cursor-pointer">
              <span>Billing &amp; Payments</span>
              <span class="notif-cat-count px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-200/70 dark:bg-slate-700">0</span>
            </button>
            <button type="button" data-category="Customers"
              class="notif-cat-btn whitespace-nowrap inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-white/70 text-slate-600 dark:bg-slate-800/70 dark:text-slate-300 border border-slate-200/70 dark:border-slate-700 transition-all cursor-pointer">
              <span>Customers</span>
              <span class="notif-cat-count px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-200/70 dark:bg-slate-700">0</span>
            </button>
            <button type="button" data-category="Menu"
              class="notif-cat-btn whitespace-nowrap inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-white/70 text-slate-600 dark:bg-slate-800/70 dark:text-slate-300 border border-slate-200/70 dark:border-slate-700 transition-all cursor-pointer">
              <span>Menu</span>
              <span class="notif-cat-count px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-200/70 dark:bg-slate-700">0</span>
            </button>
            <button type="button" data-category="System"
              class="notif-cat-btn whitespace-nowrap inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-white/70 text-slate-600 dark:bg-slate-800/70 dark:text-slate-300 border border-slate-200/70 dark:border-slate-700 transition-all cursor-pointer">
              <span>System</span>
              <span class="notif-cat-count px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-200/70 dark:bg-slate-700">0</span>
            </button>
          </div>

          <!-- Row 2: Read / Priority / Date / Sort Controls -->
          <div class="flex flex-wrap items-center justify-between gap-2.5 pt-2.5 border-t border-slate-200/50 dark:border-slate-700/50">
            <div class="flex flex-wrap items-center gap-2">
              <div class="inline-flex rounded-full p-0.5 bg-slate-100/80 dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700">
                <button type="button" data-mode="all"
                  class="notif-read-toggle whitespace-nowrap px-3.5 py-1 rounded-full text-xs font-semibold bg-[#14213D] text-white transition-all cursor-pointer">All</button>
                <button type="button" data-mode="unread"
                  class="notif-read-toggle whitespace-nowrap px-3.5 py-1 rounded-full text-xs font-semibold text-slate-600 dark:text-slate-300 transition-all cursor-pointer">Unread</button>
              </div>

              <button type="button" id="notif-toggle-important"
                class="whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white/70 dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700 text-slate-700 dark:text-slate-200 transition-all cursor-pointer inline-flex items-center gap-1">
                <span>&#9733;</span>
                <span>Important Only</span>
              </button>
            </div>

            <div class="flex flex-wrap items-center gap-2">
              <div class="flex items-center gap-1">
                <input type="date" id="notif-filter-date" aria-label="Filter by date"
                  class="Aurelia-input text-xs py-1.5 px-3">
                <button type="button" id="btn-notif-clear-date"
                  class="hidden text-[11px] font-semibold px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 cursor-pointer">Clear</button>
              </div>

              <select id="notif-sort-order" aria-label="Sort notifications"
                class="Aurelia-input text-xs py-1.5 px-3 font-semibold min-w-[130px]">
                <option value="newest">Newest First</option>
                <option value="oldest">Oldest First</option>
              </select>
            </div>
          </div>

          <!-- Full-Width Search Bar -->
          <div class="relative w-full">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
              <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
              </svg>
            </span>
            <input type="text" id="notif-search-input"
              class="Aurelia-input w-full pl-10 pr-4 py-2.5 text-xs sm:text-sm"
              placeholder="Search notifications by title, description, category, module, or record ID...">
          </div>
        </div>

        <!-- Loading State -->
        <div id="notif-loading-state" class="Aurelia-card p-6 sm:p-8 space-y-4">
          <div class="flex items-center gap-3 text-sm font-semibold text-slate-600 dark:text-slate-300">
            <span class="w-5 h-5 rounded-full border-2 border-[#FCA311] border-t-transparent animate-spin"></span>
            <span>Loading live Aurelia notifications...</span>
          </div>
          <div class="space-y-3 animate-pulse">
            <div class="h-16 rounded-2xl bg-slate-200/50 dark:bg-slate-800/50"></div>
            <div class="h-16 rounded-2xl bg-slate-200/50 dark:bg-slate-800/50"></div>
          </div>
        </div>

        <!-- Error State -->
        <div id="notif-error-state" class="Aurelia-card p-8 text-center space-y-3 hidden border-rose-300 dark:border-rose-900">
          <div class="w-12 h-12 mx-auto rounded-2xl bg-rose-500/15 text-rose-600 flex items-center justify-center">
            <svg class="w-6 h-6 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
            </svg>
          </div>
          <h3 class="text-base font-bold text-[#14213D] dark:text-white">Unable to load notifications</h3>
          <p id="notif-error-message" class="text-xs text-rose-600 dark:text-rose-400">An unexpected storage error occurred.</p>
          <div>
            <button type="button" id="btn-notif-retry" class="btn-Aurelia-primary text-xs py-2 px-4 cursor-pointer">
              Retry Loading
            </button>
          </div>
        </div>

        <!-- Empty State (Zero notifications recorded) -->
        <div id="notif-empty-state" class="Aurelia-card p-10 sm:p-12 text-center space-y-3 hidden">
          <div class="w-14 h-14 mx-auto rounded-2xl bg-[#14213D]/10 dark:bg-white/10 text-[#14213D] dark:text-[#FCA311] flex items-center justify-center">
            <svg class="w-7 h-7 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
              <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
            </svg>
          </div>
          <h3 class="text-lg font-bold text-[#14213D] dark:text-white">No notifications yet</h3>
          <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 max-w-md mx-auto">
            You're all caught up! New updates will appear here.
          </p>
        </div>

        <!-- Empty Filter/Search State -->
        <div id="notif-search-empty-state" class="Aurelia-card p-10 text-center space-y-3 hidden">
          <div class="w-12 h-12 mx-auto rounded-2xl bg-slate-500/10 text-slate-500 flex items-center justify-center">
            <svg class="w-6 h-6 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
            </svg>
          </div>
          <h3 class="text-base font-bold text-[#14213D] dark:text-white">No matching notifications found</h3>
          <p class="text-xs text-slate-500 dark:text-slate-400">
            Try clearing your search query or adjusting the category, date, or status filters.
          </p>
          <div>
            <button type="button" id="btn-notif-reset-filters" class="btn-Aurelia-secondary text-xs py-2 px-4 cursor-pointer">
              Reset Filters
            </button>
          </div>
        </div>

        <!-- Important Notifications Section -->
        <div id="notif-important-section" class="space-y-3 hidden">
          <div class="flex items-center justify-between px-1">
            <div class="flex items-center gap-2">
              <span class="w-6 h-6 rounded-lg bg-[#FCA311] text-black flex items-center justify-center shadow-2xs">
                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
              </span>
              <h2 class="text-sm sm:text-base font-bold text-[#14213D] dark:text-white tracking-tight">
                Important Notifications
              </h2>
              <span id="notif-important-section-count"
                class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#FCA311]/20 text-amber-800 dark:text-amber-300">0</span>
            </div>
          </div>
          <div id="notif-important-list" class="space-y-3"></div>
        </div>

        <!-- Activity Feed Section -->
        <div id="notif-regular-section" class="space-y-3 hidden">
          <div class="flex items-center justify-between px-1">
            <div class="flex items-center gap-2">
              <h2 class="text-sm sm:text-base font-bold text-[#14213D] dark:text-white tracking-tight">
                Activity Feed
              </h2>
              <span id="notif-regular-section-count"
                class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-200/80 dark:bg-slate-800 text-slate-700 dark:text-slate-300">0</span>
            </div>
          </div>
          <div id="notif-main-list" class="space-y-3"></div>
        </div>
      </section>

      </div>
      
<?php require_once __DIR__ . '/footer.php'; ?>
