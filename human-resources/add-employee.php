<?php
$pageTitle = 'Add New Employee (Staff Onboarding) | Aurelia Luxury Hotel & Restaurant';
$basePath = '../';
$activeNav = 'add-employee';
$extraHeadCss = <<<'CSS'
/* ========================================================================= */
    /* SIDEBAR NAVIGATION IN SOPHISTICATED DEEP SLATE (#494D5F)                  */
    /* ========================================================================= */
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
      <div class="px-6 sm:px-8 pb-5 flex-1">

        <!-- ============================================================= -->
        <!-- 10. ADD EMPLOYEE SECTION (STANDALONE PAGE)                    -->
        <!-- ============================================================= -->
        <section id="section-add-employee" class="space-y-6">
          <!-- Page Header & Breadcrumb -->
          <div
            class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-3 gap-3 border-b border-slate-200 dark:border-slate-800">
            <div>
              <div class="flex items-center space-x-2 text-xs text-slate-400 mb-1">
                <button type="button"
                  class="btn-back-to-employees hover:text-[#FCA311] transition-colors flex items-center space-x-1 font-semibold">
                  <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                  </svg>
                  <span>Staff Directory</span>
                </button>
                <span>/</span>
                <span class="text-slate-600 dark:text-slate-300 font-bold">New Onboarding</span>
              </div>
              <h2 class="text-lg font-bold text-slate-900 dark:text-white">Add New Employee</h2>
              <p class="text-xs text-slate-400">Register hotel team members, assign operational departments, shifts &
                payroll profiles</p>
            </div>
            <div class="hidden sm:flex items-center space-x-2.5">
              <button type="button" class="btn-back-to-employees btn-Aurelia-secondary text-xs py-2 px-4">
                Cancel
              </button>
              <button type="button" id="btn-submit-add-emp-top"
                class="btn-Aurelia-primary text-xs py-2 px-4 flex items-center space-x-1.5 shadow-sm">
                <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Save & Onboard</span>
              </button>
            </div>
          </div>

          <!-- Add Employee Form Grid -->
          <form id="form-standalone-add-employee" class="grid grid-cols-1 lg:grid-cols-3 gap-6"
            onsubmit="return false;">
            <!-- 1. Personal Details Card (Col Span 2) -->
            <div class="Aurelia-card p-6 space-y-4 lg:col-span-2">
              <div class="flex items-center space-x-3 pb-3 border-b border-slate-100 dark:border-slate-800">
                <div
                  class="w-8 h-8 rounded-lg bg-[#14213D] text-[#FCA311] flex items-center justify-center font-bold text-xs flex-shrink-0">
                  01
                </div>
                <div>
                  <h3 class="text-sm font-bold text-slate-900 dark:text-white">Personal Information</h3>
                  <p class="text-[11px] text-slate-400">Basic identification & legal contact credentials</p>
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                  <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">
                    Full Legal Name <span class="text-rose-500">*</span>
                  </label>
                  <input type="text" id="add-emp-name" required class="Aurelia-input w-full font-medium"
                    placeholder="e.g. Vikramaditya Roy">
                </div>
                <div>
                  <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">
                    Employee ID <span class="text-xs text-slate-400">(Auto Generated)</span>
                  </label>
                  <input type="text" id="add-emp-id" readonly
                    class="Aurelia-input w-full font-mono bg-slate-50 dark:bg-slate-900/50 text-slate-500"
                    value="AUR-EMP-2026-049">
                </div>

                <div>
                  <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">
                    Email Address <span class="text-rose-500">*</span>
                  </label>
                  <input type="email" id="add-emp-email" required class="Aurelia-input w-full font-medium"
                    placeholder="e.g. vikram.roy@aureliahotel.com">
                </div>
                <div>
                  <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">
                    Mobile Phone Number <span class="text-rose-500">*</span>
                  </label>
                  <input type="tel" id="add-emp-phone" required class="Aurelia-input w-full font-medium"
                    placeholder="e.g. 9845011223" inputmode="numeric" pattern="[0-9]*" maxlength="10" data-numeric-only="digits" data-max-digits="10">
                </div>

                <div>
                  <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">
                    Date of Birth
                  </label>
                  <input type="date" id="add-emp-dob" class="Aurelia-input w-full font-medium" value="1995-05-18">
                </div>
                <div>
                  <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">
                    Gender
                  </label>
                  <select id="add-emp-gender" class="Aurelia-input w-full font-semibold">
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Non-Binary">Non-Binary</option>
                    <option value="Prefer not to say">Prefer not to say</option>
                  </select>
                </div>

                <div class="sm:col-span-2">
                  <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">
                    Residential Address
                  </label>
                  <textarea id="add-emp-address" rows="2" class="Aurelia-input w-full font-medium"
                    placeholder="Permanent residential address, city, and pincode"></textarea>
                </div>
              </div>

              <!-- Mobile Responsive Action Bar (At bottom of Personal Information Card) -->
              <div class="flex sm:hidden items-center justify-end space-x-2.5 pt-3 mt-1 border-t border-slate-100 dark:border-slate-800">
                <button type="button" class="btn-back-to-employees btn-Aurelia-secondary text-xs py-2 px-4">
                  Cancel
                </button>
                <button type="button" class="btn-submit-add-emp-trigger btn-Aurelia-primary text-xs py-2 px-4 flex items-center space-x-1.5 shadow-sm">
                  <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                  </svg>
                  <span>Save & Onboard</span>
                </button>
              </div>
            </div>

            <!-- Live Employee Badge Card (Col Span 1) -->
            <div
              class="Aurelia-card p-6 text-center space-y-4 bg-gradient-to-b from-[#14213D]/5 to-transparent dark:from-slate-800/40 lg:col-span-1 flex flex-col justify-between">
              <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Digital Hotel ID Badge</div>
              <div class="relative inline-block mx-auto">
                <div id="preview-emp-avatar"
                  class="w-20 h-20 rounded-full bg-[#14213D] text-[#FCA311] font-black text-2xl flex items-center justify-center border-4 border-white dark:border-slate-800 shadow-md mx-auto">
                  SB
                </div>
                <span
                  class="absolute bottom-0 right-0 w-5 h-5 rounded-full bg-emerald-500 border-2 border-white dark:border-slate-800"
                  title="Active"></span>
              </div>
              <div>
                <h4 id="preview-emp-name-display" class="font-bold text-base text-slate-900 dark:text-white">
                  Shraoshi Basak</h4>
                <p id="preview-emp-role-display" class="text-xs text-[#14213D] dark:text-[#FCA311] font-semibold">
                  Guest Relations Executive</p>
                <p id="preview-emp-dept-display" class="text-[11px] text-slate-400">Front Office • On Duty</p>
              </div>
              <div
                class="p-3 bg-white dark:bg-slate-800/80 rounded-xl border border-slate-200/60 dark:border-slate-700 text-left text-xs space-y-1.5 font-medium">
                <div class="flex justify-between">
                  <span class="text-slate-400">ID Code:</span>
                  <span id="preview-emp-id-display"
                    class="font-mono font-bold text-slate-700 dark:text-slate-300">AUR-EMP-2026-049</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-slate-400">Shift:</span>
                  <span id="preview-emp-shift-display" class="font-mono text-slate-700 dark:text-slate-300">Morning
                    (07:00-15:30)</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-slate-400">Status:</span>
                  <span class="text-emerald-600 font-bold">● Active Roster</span>
                </div>
              </div>
            </div>

            <!-- 2. Operational Department & Shift Assignment Card (Col Span 2, Matching Height) -->
            <div class="Aurelia-card p-6 space-y-4 lg:col-span-2 h-full flex flex-col justify-between">
              <div>
                <div class="flex items-center space-x-3 pb-3 border-b border-slate-100 dark:border-slate-800">
                  <div
                    class="w-8 h-8 rounded-lg bg-[#14213D] text-[#FCA311] flex items-center justify-center font-bold text-xs flex-shrink-0">
                    02
                  </div>
                  <div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Department & Station Assignment</h3>
                    <p class="text-[11px] text-slate-400">Designation, operational duty desk & rotation shift</p>
                  </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs mt-4">
                  <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">
                      Department <span class="text-rose-500">*</span>
                    </label>
                    <select id="add-emp-dept" class="Aurelia-input w-full font-semibold">
                      <option value="Front Office">Front Office</option>
                      <option value="Culinary & Kitchen">Culinary & Kitchen</option>
                      <option value="Food & Beverage">Food & Beverage</option>
                      <option value="Housekeeping">Housekeeping</option>
                      <option value="Engineering & Maintenance">Engineering & Maintenance</option>
                      <option value="Security & Operations">Security & Operations</option>
                      <option value="Human Resources & Admin">Human Resources & Admin</option>
                    </select>
                  </div>
                  <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">
                      Job Designation / Title <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="add-emp-role" required class="Aurelia-input w-full font-medium"
                      placeholder="e.g. Guest Relations Executive, Sous Chef">
                  </div>

                  <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">
                      Assigned Station / Location <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="add-emp-station" required class="Aurelia-input w-full font-medium"
                      placeholder="e.g. Front Desk Station 2, Main Kitchen Prep Bay">
                  </div>
                  <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">
                      Shift Timing <span class="text-rose-500">*</span>
                    </label>
                    <select id="add-emp-shift" class="Aurelia-input w-full font-semibold">
                      <option value="07:00 - 15:30 (Morning)">Morning Shift (07:00 - 15:30)</option>
                      <option value="11:00 - 19:30 (Day)">Day Shift (11:00 - 19:30)</option>
                      <option value="15:30 - 00:00 (Evening)">Evening Shift (15:30 - 00:00)</option>
                      <option value="23:00 - 07:30 (Night)">Night Shift (23:00 - 07:30)</option>
                    </select>
                  </div>

                  <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">
                      Employment Type
                    </label>
                    <select id="add-emp-type" class="Aurelia-input w-full font-semibold">
                      <option value="Full-Time Permanent">Full-Time Permanent</option>
                      <option value="Probationary (6 Months)">Probationary (6 Months)</option>
                      <option value="Fixed-Term Contract">Fixed-Term Contract</option>
                      <option value="Hospitality Trainee">Hospitality Trainee</option>
                    </select>
                  </div>
                  <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">
                      Date of Joining
                    </label>
                    <input type="date" id="add-emp-doj" class="Aurelia-input w-full font-medium" value="2026-10-31">
                  </div>
                </div>
              </div>
            </div>

            <!-- Compensation & Compliance Tier Card / Remuneration & Status (Col Span 1, Matching Height) -->
            <div class="Aurelia-card p-6 space-y-4 lg:col-span-1 h-full flex flex-col justify-between">
              <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Remuneration & Status</h4>

                <div class="space-y-3.5 text-xs">
                  <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">
                      Monthly Base Salary (₹)
                    </label>
                    <div class="relative">
                      <span class="absolute left-3 top-2.5 font-bold text-slate-400">₹</span>
                      <input type="text" id="add-emp-salary"
                        class="Aurelia-input w-full pl-7 font-bold text-slate-900 dark:text-white" value="45000" inputmode="decimal" data-numeric-only="amount">
                    </div>
                  </div>

                  <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">
                      Initial Duty Status
                    </label>
                    <select id="add-emp-status" class="Aurelia-input w-full font-semibold">
                      <option value="On Duty">● On Duty (Immediate Active)</option>
                      <option value="On Leave">● On Leave (Scheduled start)</option>
                    </select>
                  </div>

                  <div class="pt-3 border-t border-slate-100 dark:border-slate-800 space-y-2.5">
                    <label
                      class="flex items-center space-x-2.5 text-xs text-slate-600 dark:text-slate-300 cursor-pointer">
                      <input type="checkbox" id="add-emp-pf" checked
                        class="rounded text-[#14213D] focus:ring-[#FCA311]">
                      <span>Enrolled in Provident Fund (PF)</span>
                    </label>
                    <label
                      class="flex items-center space-x-2.5 text-xs text-slate-600 dark:text-slate-300 cursor-pointer">
                      <input type="checkbox" id="add-emp-ins" checked
                        class="rounded text-[#14213D] focus:ring-[#FCA311]">
                      <span>Group Hospitality Medical Coverage</span>
                    </label>
                    <label
                      class="flex items-center space-x-2.5 text-xs text-slate-600 dark:text-slate-300 cursor-pointer">
                      <input type="checkbox" id="add-emp-bgv" checked
                        class="rounded text-[#14213D] focus:ring-[#FCA311]">
                      <span>Background Verification Cleared</span>
                    </label>
                  </div>
                </div>
              </div>

              <div class="pt-3 mt-auto">
                <button type="submit" id="btn-submit-add-emp"
                  class="w-full btn-Aurelia-primary py-2.5 text-xs font-bold shadow-md flex items-center justify-center space-x-2">
                  <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                  </svg>
                  <span>Onboard & Register Staff</span>
                </button>
              </div>
            </div>

            <!-- 3. Emergency Contacts Card (Full Width: Col Span 3) -->
            <div class="Aurelia-card p-6 space-y-4 col-span-1 lg:col-span-3 w-full">
              <div class="flex items-center space-x-3 pb-3 border-b border-slate-100 dark:border-slate-800">
                <div
                  class="w-8 h-8 rounded-lg bg-[#14213D] text-[#FCA311] flex items-center justify-center font-bold text-xs flex-shrink-0">
                  03
                </div>
                <div>
                  <h3 class="text-sm font-bold text-slate-900 dark:text-white">Emergency Contacts & Verification</h3>
                  <p class="text-[11px] text-slate-400">Next of kin & national ID verification</p>
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                <div>
                  <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">
                    Emergency Contact Name
                  </label>
                  <input type="text" id="add-emp-emer-name" class="Aurelia-input w-full font-medium"
                    placeholder="e.g. Sunita Roy">
                </div>
                <div>
                  <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">
                    Relationship
                  </label>
                  <input type="text" id="add-emp-emer-rel" class="Aurelia-input w-full font-medium"
                    placeholder="e.g. Spouse / Parent">
                </div>
                <div>
                  <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">
                    Emergency Phone
                  </label>
                  <input type="tel" id="add-emp-emer-phone" class="Aurelia-input w-full font-medium"
                    placeholder="e.g. 9845099887" inputmode="numeric" pattern="[0-9]*" maxlength="10" data-numeric-only="digits" data-max-digits="10">
                </div>
              </div>
            </div>

            <!-- Mobile Responsive Bottom Action Bar (End of Form) -->
            <div class="col-span-1 lg:col-span-3 flex sm:hidden items-center justify-end space-x-2.5 pt-2">
              <button type="button" class="btn-back-to-employees btn-Aurelia-secondary text-xs py-2.5 px-5 flex-1 text-center">
                Cancel
              </button>
              <button type="button" class="btn-submit-add-emp-trigger btn-Aurelia-primary text-xs py-2.5 px-5 flex items-center justify-center space-x-1.5 shadow-sm flex-1">
                <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Save & Onboard</span>
              </button>
            </div>
          </form>
        </section>

      </div>
      
<?php require_once dirname(__DIR__) . '/footer.php'; ?>
