<?php
$pageTitle = 'Order Management & Kitchen POS | Aurelia Hotel';
$basePath = '';
$activeNav = 'orders';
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
      .aurelia-card,
      .finset-card,
      .spatial-card,
      div:has(> table).Aurelia-card,
      div:has(> .overflow-x-auto > table) {
        max-width: 100% !important;
        border-radius: 28px !important;
        overflow: hidden !important;
        clip-path: inset(0 round 28px) !important;
        -webkit-clip-path: inset(0 round 28px) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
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
      section>div.flex,
      section>div>div.flex {
        flex-wrap: wrap !important;
        max-width: 100% !important;
      }

      /* Protect typography from blowing out containers on 320px - 430px screens */
      h1,
      h2,
      h3,
      h4,
      h5,
      h6 {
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
      input,
      select,
      textarea,
      .Aurelia-input {
        max-width: 100% !important;
        font-size: 12px !important;
      }

      /* Equalize and protect metric grids */
      .grid.grid-cols-2 {
        gap: 0.5rem !important;
      }

      /* Universal modal dialog containment on small screens */
      .fixed>.Aurelia-card,
      .fixed>div[class*="Aurelia-card"],
      div[id^="modal-"]>.Aurelia-card,
      div[id^="modal-"]>div {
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
        overflow: visible !important;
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

/* Outlined Capsule Status Dropdowns (White Body, Colored Border & Font) */
    select.order-status-inline-change,
    select.order-status-inline-change:focus,
    select.order-status-inline-change:active,
    select.order-status-inline-change[data-status],
    select.order-status-inline-change[data-status]:focus,
    .dark select.order-status-inline-change,
    .dark select.order-status-inline-change:focus,
    .dark select.order-status-inline-change[data-status],
    .dark select.order-status-inline-change[data-status]:focus {
      border-radius: 9999px !important;
      padding-left: 0.85rem !important;
      padding-right: 1.85rem !important;
      padding-top: 0.25rem !important;
      padding-bottom: 0.25rem !important;
      background-color: #FFFFFF !important;
      background-repeat: no-repeat !important;
      background-position: right 0.55rem center !important;
      background-size: 1.1em 1.1em !important;
      font-weight: 700 !important;
      font-size: 11.5px !important;
      border-width: 1.5px !important;
      border-style: solid !important;
      box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05) !important;
      transition: all 0.15s ease-in-out !important;
      -webkit-appearance: none !important;
      -moz-appearance: none !important;
      appearance: none !important;
      cursor: pointer !important;
    }

select.order-status-inline-change:hover {
      box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08) !important;
      transform: translateY(-0.5px);
    }

select.order-status-inline-change[data-status="completed"],
    select.order-status-inline-change[data-status="completed"]:focus,
    .dark select.order-status-inline-change[data-status="completed"],
    .dark select.order-status-inline-change[data-status="completed"]:focus {
      background-color: #FFFFFF !important;
      border-color: #15803d !important;
      color: #15803d !important;
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%2315803d' stroke-linecap='round' stroke-linejoin='round' stroke-width='2.2' d='M6 8l4 4 4-4'/%3e%3c/svg%3e") !important;
    }

select.order-status-inline-change[data-status="cancelled"],
    select.order-status-inline-change[data-status="cancelled"]:focus,
    .dark select.order-status-inline-change[data-status="cancelled"],
    .dark select.order-status-inline-change[data-status="cancelled"]:focus {
      background-color: #FFFFFF !important;
      border-color: #b91c1c !important;
      color: #b91c1c !important;
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23b91c1c' stroke-linecap='round' stroke-linejoin='round' stroke-width='2.2' d='M6 8l4 4 4-4'/%3e%3c/svg%3e") !important;
    }

select.order-status-inline-change[data-status="preparing"],
    select.order-status-inline-change[data-status="preparing"]:focus,
    .dark select.order-status-inline-change[data-status="preparing"],
    .dark select.order-status-inline-change[data-status="preparing"]:focus {
      background-color: #FFFFFF !important;
      border-color: #ca8a04 !important;
      color: #ca8a04 !important;
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23ca8a04' stroke-linecap='round' stroke-linejoin='round' stroke-width='2.2' d='M6 8l4 4 4-4'/%3e%3c/svg%3e") !important;
    }

select.order-status-inline-change[data-status="pending"],
    select.order-status-inline-change[data-status="pending"]:focus,
    .dark select.order-status-inline-change[data-status="pending"],
    .dark select.order-status-inline-change[data-status="pending"]:focus {
      background-color: #FFFFFF !important;
      border-color: #ea580c !important;
      color: #ea580c !important;
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23ea580c' stroke-linecap='round' stroke-linejoin='round' stroke-width='2.2' d='M6 8l4 4 4-4'/%3e%3c/svg%3e") !important;
    }

select.order-status-inline-change[data-status="served"],
    select.order-status-inline-change[data-status="served"]:focus,
    .dark select.order-status-inline-change[data-status="served"],
    .dark select.order-status-inline-change[data-status="served"]:focus {
      background-color: #FFFFFF !important;
      border-color: #0284c7 !important;
      color: #0284c7 !important;
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%230284c7' stroke-linecap='round' stroke-linejoin='round' stroke-width='2.2' d='M6 8l4 4 4-4'/%3e%3c/svg%3e") !important;
    }

select.order-status-inline-change option {
      background-color: #FFFFFF !important;
      color: #1E293B !important;
    }

.dark select.order-status-inline-change option {
      background-color: #1E293B !important;
      color: #F8FAFC !important;
    }
CSS;
require_once __DIR__ . '/assets/header/header.php';
require_once __DIR__ . '/assets/sidebar/sidebar.php';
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
        <input type="date" id="input-global-date-to" value="<?php echo date('Y-m-d'); ?>"
          class="date-picker-input text-xs font-bold text-[#14213D] dark:text-white bg-transparent border-0 focus:outline-none cursor-pointer"
          title="Select end date">
      </div>
    </div>
  </div>

</div>

<!-- MAIN SCROLLABLE DASHBOARD VIEW CONTAINER -->
<div class="px-6 sm:px-8 pb-5 flex-1">

  <!-- ============================================================= -->
  <!-- 3. WALLET / ORDERS SECTION -->
  <!-- ============================================================= -->
  <section id="section-orders" class="space-y-6">
    <div class="flex items-center justify-between pb-3 gap-3">
      <div class="min-w-0 pr-2">
        <h2 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white truncate">Active Orders & Kitchen
          POS</h2>
        <p class="text-xs text-slate-400 truncate">Track kitchen preparation, room service, and convert to invoice
        </p>
      </div>
      <button type="button" id="btn-quick-new-order"
        class="btn-Aurelia-primary text-xs py-2 px-3 sm:px-4 whitespace-nowrap flex-shrink-0">
        + Add New Order
      </button>
    </div>

    <!-- Orders Table Container -->
    <div class="Aurelia-card overflow-hidden">
      <div class="overflow-x-auto p-2.5 sm:p-4">
        <table class="w-full text-xs text-center">
          <thead>
            <tr class="Aurelia-table-header text-slate-500 dark:text-slate-400 font-semibold text-[11px]">
              <th class="py-2.5 px-2 sm:px-3 whitespace-nowrap">Order #</th>
              <th class="py-2.5 px-2 sm:px-3 whitespace-nowrap">Time</th>
              <th class="py-2.5 px-2 sm:px-3 whitespace-nowrap">Guest / Table</th>
              <th class="py-2.5 px-2 sm:px-3 whitespace-nowrap">Ordered Items</th>
              <th class="py-2.5 px-2 sm:px-3 text-center whitespace-nowrap">Est. Total</th>
              <th class="py-2.5 px-2 sm:px-3 text-center whitespace-nowrap">Status</th>
              <th class="py-2.5 px-2 sm:px-3 text-center whitespace-nowrap">Actions</th>
            </tr>
          </thead>
          <tbody id="orders-tbody" class="divide-y divide-slate-100 dark:divide-slate-800">
            <!-- Dynamically populated table rows -->
          </tbody>
        </table>
      </div>
    </div>
  </section>

</div>

<?php require_once __DIR__ . '/assets/footer/footer.php'; ?>