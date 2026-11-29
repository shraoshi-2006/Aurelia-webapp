<?php
$pageTitle = 'Add Bill | Aurelia Hotel & Restaurant Management';
$basePath = '../';
$activeNav = 'add-bill';
$extraHeadCss = <<<'CSS'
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

#app-sidebar.is-collapsed .Aurelia-nav-item > div > svg,
    #app-sidebar.is-collapsed .aurelia-nav-item > div > svg,
    #app-sidebar.is-collapsed .finset-nav-item > div > svg {
      margin: 0 !important;
      display: block !important;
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


      <!-- SUB-ACTION BAR: Date Filter Pill -->
      <div
        class="px-6 sm:px-8 pt-3 sm:pt-4 pb-2 sm:pb-3 flex items-center justify-between gap-3 relative z-10">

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

          <!-- POS Engine Subtitle with Billing Details Link -->
          <div class="flex items-center justify-between pb-1">
            <div>
              <h1 class="text-base sm:text-lg font-bold text-[#14213D] dark:text-white">Add New Bill</h1>
              <span class="text-xs text-slate-400 font-medium">Hotel Aurelia POS &amp; Live GST Billing Engine</span>
            </div>
            <a href="billing-details.php"
              class="inline-flex items-center space-x-2 px-3 sm:px-4 py-1.5 rounded-full border border-[#E5E5E5] bg-white text-xs font-bold text-[#14213D] hover:border-[#FCA311] hover:text-[#FCA311] transition-all shadow-xs cursor-pointer flex-shrink-0">
              <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-6-6l6 6-6 6" />
              </svg>
              <span>Billing Details</span>
            </a>
          </div>

          <!-- SUBTAB 1: CREATE BILL FORM -->
          <div id="subtab-create-bill" class="space-y-6">
            <form id="form-create-bill" class="grid grid-cols-1 lg:grid-cols-12 gap-6" novalidate>

              <!-- Left Column: Customer & Items (8 Cols) -->
              <div class="lg:col-span-8 space-y-6">

                <!-- Invoice Meta & Guest -->
                <div class="Aurelia-card p-6 space-y-4">
                  <div
                    class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-3 border-b border-slate-100 dark:border-slate-800 gap-2">
                    <div class="flex items-center space-x-2">
                      <span class="text-xs text-slate-500 font-semibold">Invoice No:</span>
                      <span id="bill-number-display"
                        class="font-mono text-sm font-bold text-[#14213D] bg-[#FFF5E6] border border-[#FCA311]/40 px-2.5 py-0.5 rounded-full">INV-2026-0001</span>
                      <input type="hidden" id="input-bill-number" value="">
                    </div>
                    <div class="flex items-center justify-between sm:justify-end space-x-3">
                      <div class="text-xs text-slate-400 font-medium">
                        <span>Date: </span>
                        <span id="bill-date-display" class="font-semibold text-slate-700 dark:text-slate-200">27 Oct 2026,
                          10:15 AM</span>
                      </div>
                      <button type="button" class="quick-nav-bill btn-Aurelia-primary py-1 px-2.5 text-[11px] font-bold rounded-full shadow-xs flex items-center space-x-1" title="Initialize a new blank invoice">
                        <svg class="w-3 h-3 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.5">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span>New Bill</span>
                      </button>
                    </div>
                  </div>

                  <!-- Linked Order Alert -->
                  <div id="linked-order-banner"
                    class="hidden bg-[#FFF5E6] border border-[#FCA311]/40 text-[#14213D] p-3 rounded-xl text-xs flex items-center justify-between">
                    <span>Pre-filled from Order <strong id="linked-order-id-label"
                        class="font-mono font-bold">ORD-0001</strong>.</span>
                    <input type="hidden" id="input-linked-order-id" value="">
                    <button type="button" id="btn-clear-linked-order"
                      class="text-[#14213D] hover:text-[#FCA311] hover:underline font-bold ml-2">Unlink</button>
                  </div>

                  <!-- Customer Mode Selection -->
                  <div>
                    <label class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-2">Guest / Customer
                      Details</label>
                    <div class="flex items-center space-x-6 text-xs text-slate-700 dark:text-slate-300 mb-3">
                      <label class="inline-flex items-center cursor-pointer">
                        <input type="radio" name="customer-type" value="existing" class="accent-[#FCA311]" checked>
                        <span class="ml-2 font-medium">Saved Customer</span>
                      </label>
                      <label class="inline-flex items-center cursor-pointer">
                        <input type="radio" name="customer-type" value="walkin" class="accent-[#FCA311]">
                        <span class="ml-2 font-medium">Walk-in Guest</span>
                      </label>
                    </div>

                    <!-- Existing Customer Dropdown, Phone & Email in ONE line -->
                    <div id="wrapper-existing-customer" class="space-y-3">
                      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                        <div>
                          <label class="block text-[11px] text-slate-500 mb-1 font-semibold">Select Customer <span
                              class="text-rose-600">*</span></label>
                          <select id="select-customer-dropdown" class="Aurelia-input w-full text-xs font-medium">
                            <option value="">-- Choose from Directory --</option>
                          </select>
                          <p id="err-customer-select" class="text-[11px] text-rose-600 mt-1 hidden font-medium">Please
                            select customer</p>
                        </div>
                        <div>
                          <label class="block text-[11px] text-slate-500 mb-1 font-semibold">Phone Number</label>
                          <input type="tel" id="input-customer-phone-preview"
                            class="Aurelia-input w-full text-xs font-medium" placeholder="Phone Number" inputmode="numeric" pattern="[0-9]*" maxlength="10" data-numeric-only="digits" data-max-digits="10">
                        </div>
                        <div>
                          <label class="block text-[11px] text-slate-500 mb-1 font-semibold">
                            <span>Guest Email Address <span class="text-rose-600">*</span></span>
                          </label>
                          <div class="relative">
                            <div
                              class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                              <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                              </svg>
                            </div>
                            <input type="email" id="input-customer-email"
                              class="Aurelia-input w-full text-xs pl-9 font-medium transition-all"
                              placeholder="e.g. guest@example.com" maxlength="80" autocomplete="email" spellcheck="false">
                          </div>
                          <p id="err-customer-email" class="text-[11px] text-rose-600 mt-1 hidden font-medium">Valid
                            email address is required (e.g. guest@domain.com)</p>
                        </div>
                      </div>
                      <input type="checkbox" id="check-send-email-invoice" class="hidden" checked>
                    </div>

                    <!-- Walk-in Guest Fields -->
                    <div id="wrapper-walkin-customer" class="space-y-3 hidden">
                      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                        <div>
                          <label class="block text-[11px] text-slate-500 mb-1 font-semibold">Guest Name <span
                              class="text-rose-600">*</span></label>
                          <input type="text" id="input-walkin-name" class="Aurelia-input w-full text-xs"
                            placeholder="e.g. Rahul Verma">
                          <p id="err-walkin-name" class="text-[11px] text-rose-600 mt-1 hidden font-medium">Guest name
                            is required</p>
                        </div>
                        <div>
                          <label class="block text-[11px] text-slate-500 mb-1 font-semibold">Guest Phone <span
                              class="text-rose-600">*</span></label>
                          <input type="tel" id="input-walkin-phone" class="Aurelia-input w-full text-xs"
                            placeholder="e.g. 9845012345" inputmode="numeric" pattern="[0-9]*" maxlength="10" data-numeric-only="digits" data-max-digits="10">
                          <p id="err-walkin-phone" class="text-[11px] text-rose-600 mt-1 hidden font-medium">Enter valid
                            10-digit mobile number</p>
                        </div>
                        <div>
                          <label
                            class="block text-[11px] text-slate-500 mb-1 font-semibold flex items-center justify-between">
                            <span>Guest Email <span class="text-rose-600">*</span></span>
                            <span class="text-[10px] text-amber-600 font-bold uppercase tracking-wider">Required</span>
                          </label>
                          <div class="relative">
                            <div
                              class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                              <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                              </svg>
                            </div>
                            <input type="email" id="input-walkin-email"
                              class="Aurelia-input w-full text-xs pl-9 font-medium transition-all"
                              placeholder="e.g. rahul.verma@example.com" maxlength="80" autocomplete="email" spellcheck="false">
                          </div>
                          <p id="err-walkin-email" class="text-[11px] text-rose-600 mt-1 hidden font-medium">Valid email
                            address is required (e.g. guest@domain.com)</p>
                        </div>
                      </div>
                      <div
                        class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pt-1 border-t border-slate-100 dark:border-slate-800">
                        <div class="flex items-center space-x-2">
                          <input type="checkbox" id="check-save-walkin" class="rounded accent-[#FCA311]">
                          <label for="check-save-walkin"
                            class="text-xs text-slate-600 dark:text-slate-300 cursor-pointer font-medium">Save to guest
                            directory</label>
                        </div>
                        <div class="flex items-center space-x-2">
                          <input type="checkbox" id="check-walkin-send-email" class="rounded accent-[#FCA311]" checked>
                          <label for="check-walkin-send-email"
                            class="text-xs text-slate-600 dark:text-slate-300 cursor-pointer font-medium">Send digital
                            invoice to guest email</label>
                        </div>
                      </div>
                    </div>

                    <!-- Table / Room & Payment Method -->
                    <div
                      class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 pt-3 mt-3 border-t border-slate-100 dark:border-slate-800">
                      <div>
                        <label class="block text-[11px] text-slate-500 mb-1 font-semibold">Room Number</label>
                        <input type="text" id="input-bill-tableref" class="Aurelia-input w-full text-xs"
                          placeholder="e.g. 204" inputmode="numeric" pattern="[0-9]*" maxlength="3" data-numeric-only="digits" data-max-digits="3">
                      </div>
                      <div>
                        <label class="block text-[11px] text-slate-500 mb-1 font-semibold">Payment Method *</label>
                        <select id="select-payment-method" class="Aurelia-input w-full text-xs font-semibold">
                          <option value="UPI" selected>📱 UPI (GooglePay / PhonePe / Paytm)</option>
                          <option value="Card">💳 Credit / Debit Card</option>
                          <option value="Cash">💵 Cash Counter</option>
                        </select>
                        <div class="flex items-center gap-2 mt-2" id="payment-method-pills">
                          <button type="button" class="btn-pay-pill flex-1 py-1.5 px-2 rounded-xl border text-xs font-bold flex items-center justify-center gap-1.5 transition-all cursor-pointer border-purple-400 bg-purple-50 text-purple-700 dark:bg-purple-950/40 dark:text-purple-300 shadow-2xs" data-val="UPI">
                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="5" y="2.5" width="14" height="19" rx="2.5" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01" stroke-width="2.5" /><path stroke-linecap="round" stroke-linejoin="round" d="M10 7h4" /><path stroke-linecap="round" stroke-linejoin="round" d="M9 11.5l3-3 3 3M12 8.5v5.5" stroke-width="1.8" /></svg>
                            UPI
                          </button>
                          <button type="button" class="btn-pay-pill flex-1 py-1.5 px-2 rounded-xl border text-xs font-bold flex items-center justify-center gap-1.5 transition-all cursor-pointer border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:border-blue-300 hover:text-blue-600" data-val="Card">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><rect x="2" y="5" width="20" height="14" rx="2.5" /><line x1="2" y1="10" x2="22" y2="10" stroke-width="1.8" /><path stroke-linecap="round" stroke-linejoin="round" d="M6 15h3" stroke-width="2" /></svg>
                            Card
                          </button>
                          <button type="button" class="btn-pay-pill flex-1 py-1.5 px-2 rounded-xl border text-xs font-bold flex items-center justify-center gap-1.5 transition-all cursor-pointer border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:border-emerald-300 hover:text-emerald-600" data-val="Cash">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><rect x="2" y="6" width="20" height="12" rx="2.5" /><circle cx="12" cy="12" r="2.8" /><path stroke-linecap="round" d="M6 12h.01M18 12h.01" stroke-width="2.5" /></svg>
                            Cash
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Card: Add Items to Bill -->
                <div class="Aurelia-card p-6 space-y-4">
                  <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Add Menu Items</h3>
                    <span class="text-xs text-slate-400">Available catalog items</span>
                  </div>

                  <!-- Picker Row -->
                  <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                    <div class="sm:col-span-8">
                      <label class="block text-[11px] text-slate-500 mb-1 font-semibold">Select Item</label>
                      <select id="select-menu-item-picker" class="Aurelia-input w-full text-xs font-medium">
                        <option value="">-- Choose Item from Menu --</option>
                      </select>
                    </div>
                    <div class="sm:col-span-2">
                      <label class="block text-[11px] text-slate-500 mb-1 font-semibold">Qty</label>
                      <input type="number" id="input-item-qty" min="1" max="99" value="1"
                        class="Aurelia-input w-full text-xs text-center font-bold" inputmode="numeric" pattern="[0-9]*" data-numeric-only="digits">
                    </div>
                    <div class="sm:col-span-2">
                      <button type="button" id="btn-add-item-to-bill" class="btn-Aurelia-primary w-full text-xs py-2.5">
                        Add
                      </button>
                    </div>
                  </div>

                  <!-- Items Table -->
                  <div class="overflow-x-auto mt-3">
                    <table class="w-full text-xs text-center">
                      <thead>
                        <tr class="Aurelia-table-header text-slate-500 dark:text-slate-400 font-semibold text-[11px]">
                          <th class="py-2 px-3">Item</th>
                          <th class="py-2 px-3">Category</th>
                          <th class="py-2 px-2 text-center w-20">Qty</th>
                          <th class="py-2 px-3 text-center">Price</th>
                          <th class="py-2 px-3 text-center">Subtotal</th>
                          <th class="py-2 px-2 text-center w-10"></th>
                        </tr>
                      </thead>
                      <tbody id="bill-items-tbody" class="divide-y divide-slate-100 dark:divide-slate-800">
                        <!-- Dynamically added -->
                      </tbody>
                    </table>
                  </div>
                  <div id="bill-items-empty" class="p-6 text-center text-xs text-slate-400">
                    No items added yet. Select menu items above to begin drafting the invoice.
                  </div>
                </div>

              </div>

              <!-- Right Column: Summary & GST (4 Cols) -->
              <div class="lg:col-span-4 space-y-6">

                <div class="Aurelia-card p-6 space-y-4">
                  <h3
                    class="text-base font-bold text-slate-900 dark:text-white pb-2 border-b border-slate-100 dark:border-slate-800">
                    Invoice Summary
                  </h3>

                  <!-- Subtotal -->
                  <div class="flex justify-between items-center text-xs text-slate-600 dark:text-slate-300">
                    <span>Subtotal:</span>
                    <span id="summary-subtotal" class="font-bold text-slate-900 dark:text-white">₹0.00</span>
                  </div>

                  <!-- Discount Configuration -->
                  <div class="p-3 bg-slate-50 dark:bg-slate-800/60 rounded-xl space-y-2">
                    <div class="flex items-center justify-between text-xs">
                      <span class="font-semibold text-slate-700 dark:text-slate-300">Discount:</span>
                      <div
                        class="inline-flex rounded-lg border border-slate-200 dark:border-slate-700 text-[10px] font-bold p-0.5 bg-white dark:bg-slate-800">
                        <button type="button" id="btn-discount-pct"
                          class="px-2 py-0.5 rounded bg-[#14213D] text-white font-medium">Percent %</button>
                        <button type="button" id="btn-discount-flat"
                          class="px-2 py-0.5 rounded text-slate-500 font-medium">Flat
                          ₹</button>
                      </div>
                    </div>
                    <div class="flex items-center space-x-2">
                      <input type="text" id="input-discount-val" value="0"
                        class="Aurelia-input flex-1 py-1 px-2.5 text-xs text-right font-bold" placeholder="0.00" inputmode="decimal" data-numeric-only="amount">
                      <span id="summary-discount-amount" class="text-xs font-semibold text-rose-500">- ₹0.00</span>
                    </div>
                  </div>

                  <!-- Tax (GST 5%) -->
                  <div class="pt-2 border-t border-slate-100 dark:border-slate-800 text-xs">
                    <div class="flex justify-between font-semibold text-slate-700 dark:text-slate-300">
                      <span>GST (5%):</span>
                      <span id="summary-tax-amount">₹0.00</span>
                    </div>
                  </div>

                  <!-- Grand Total -->
                  <div class="pt-3 border-t border-slate-200 dark:border-slate-700 flex justify-between items-center">
                    <span class="text-sm font-bold text-slate-900 dark:text-white">Grand Total:</span>
                    <span id="summary-grand-total" class="text-2xl font-black text-[#14213D]">₹0.00</span>
                  </div>

                  <!-- Action Buttons -->
                  <div class="pt-3 space-y-2">
                    <div class="grid grid-cols-2 gap-2">
                      <button type="button" id="btn-download-bill"
                        class="btn-Aurelia-primary w-full text-xs sm:text-sm py-3 font-bold flex items-center justify-center gap-1.5 shadow-md"
                        title="Submit & Save to Billing Details">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                            d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>Submit</span>
                      </button>
                      <button type="button" id="btn-print-bill"
                        class="btn-Aurelia-primary w-full text-xs sm:text-sm py-3 font-bold !bg-[#14213D] !text-white !border-[#14213D] hover:!bg-[#0F1A30] hover:!text-white flex items-center justify-center gap-1.5 !shadow-none hover:!shadow-lg"
                        title="Print Tax Invoice">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                          </path>
                        </svg>
                        <span>Print</span>
                      </button>
                    </div>
                    <button type="button" id="btn-clear-bill-draft" class="btn-Aurelia-secondary w-full text-xs py-2"
                      title="Save as Draft">
                      Draft
                    </button>
                  </div>
                </div>

              </div>

            </form>
          </div>

          <!-- SUBTAB 2: HIDDEN (Dedicated on billing-details.php) -->
          <div id="subtab-billing-history" class="hidden"></div>
        </section>

      </div>
      
<?php require_once dirname(__DIR__) . '/footer.php'; ?>
