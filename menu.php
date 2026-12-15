<?php
$pageTitle = 'Product & Menu Catalog | Aurelia Hotel';
$basePath = '';
$activeNav = 'menu';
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
CSS;
require_once __DIR__ . '/assets/header/header.php';
require_once __DIR__ . '/assets/sidebar/sidebar.php';
?>


<!-- MAIN SCROLLABLE DASHBOARD VIEW CONTAINER -->
<div class="px-6 sm:px-8 pt-4 sm:pt-5 pb-5 flex-1">

  <!-- ============================================================= -->
  <!-- 4. GOALS / MENU ITEMS SECTION -->
  <!-- ============================================================= -->
  <section id="section-menu" class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-3 gap-3">
      <div>
        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Product & Menu Catalog</h2>
        <p class="text-xs text-slate-400">Manage hotel dining catalog, availability, and pricing</p>
      </div>
      <div class="flex flex-wrap items-center gap-2.5">
        <button type="button" id="btn-export-menu-csv"
          class="btn-Aurelia-secondary inline-flex items-center space-x-1.5 text-xs py-2 px-3 cursor-pointer"
          title="Export menu items to CSV">
          <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
          </svg>
          <span>Export</span>
        </button>
        <button type="button" id="btn-import-menu-csv"
          class="btn-Aurelia-secondary inline-flex items-center space-x-1.5 text-xs py-2 px-3 cursor-pointer"
          title="Import menu items from CSV">
          <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
          </svg>
          <span>Import</span>
        </button>
        <input type="file" id="input-import-menu-csv" accept=".csv,text/csv" class="hidden">
        <button type="button" id="btn-open-category-modal" class="btn-Aurelia-secondary text-xs py-2 px-3">
          + Add Categories
        </button>
        <button type="button" id="btn-open-menu-modal" class="btn-Aurelia-primary text-xs py-2 px-4">
          + Add Item
        </button>
      </div>
    </div>

    <!-- Category & Dietary Filter Bar -->
    <div id="menu-category-filter-pills"
      class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
      <div class="relative w-full sm:w-64">
        <select id="select-menu-category-filter" aria-label="Filter menu items by category"
          style="-webkit-appearance: none !important; -moz-appearance: none !important; appearance: none !important;"
          class="Aurelia-input w-full text-xs py-2 pl-3.5 pr-10 font-semibold cursor-pointer bg-white dark:bg-slate-800 text-slate-800 dark:text-white rounded-full border border-[#E5E5E5] dark:border-slate-700 shadow-xs focus:outline-none">
          <option value="all">All Items</option>
        </select>
        <div
          class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-slate-500 dark:text-slate-400">
          <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
          </svg>
        </div>
      </div>

      <!-- Veg / Non-Veg Toggle Switches -->
      <div
        class="flex items-center gap-3 self-end sm:self-auto bg-white dark:bg-slate-800/90 px-3.5 py-1.5 rounded-full border border-[#E5E5E5] dark:border-slate-700 shadow-xs">
        <button type="button" id="btn-filter-diet-veg" data-diet="veg" aria-pressed="false"
          class="group inline-flex items-center gap-2.5 cursor-pointer focus:outline-none"
          title="Toggle Veg items only">
          <span
            class="relative inline-flex items-center w-11 h-5 rounded-full bg-slate-200 dark:bg-slate-700 transition-colors duration-200"
            data-switch-track>
            <span
              class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-[#fff5f5] dark:bg-slate-900 border border-emerald-500/30 shadow-sm transform translate-x-0 transition-transform duration-200"
              data-switch-knob>
              <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none">
                <rect x="3" y="3" width="18" height="18" rx="4" stroke="#22a559" stroke-width="2.4" fill="none" />
                <circle cx="12" cy="12" r="4.5" fill="#22a559" />
              </svg>
            </span>
          </span>
          <span class="text-xs font-bold text-slate-700 dark:text-slate-200 select-none"
            data-switch-label>Veg</span>
        </button>

        <span class="w-px h-4 bg-slate-200 dark:bg-slate-700" aria-hidden="true"></span>

        <button type="button" id="btn-filter-diet-nonveg" data-diet="nonveg" aria-pressed="false"
          class="group inline-flex items-center gap-2.5 cursor-pointer focus:outline-none"
          title="Toggle Non-Veg items only">
          <span
            class="relative inline-flex items-center w-11 h-5 rounded-full bg-slate-200 dark:bg-slate-700 transition-colors duration-200"
            data-switch-track>
            <span
              class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-[#fff5f5] dark:bg-slate-900 border border-rose-500/30 shadow-sm transform translate-x-0 transition-transform duration-200"
              data-switch-knob>
              <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none">
                <rect x="3" y="3" width="18" height="18" rx="4" stroke="#dc2626" stroke-width="2.4" fill="none" />
                <polygon points="12,7 17,16 7,16" fill="#dc2626" />
              </svg>
            </span>
          </span>
          <span class="text-xs font-bold text-slate-700 dark:text-slate-200 select-none"
            data-switch-label>Non-Veg</span>
        </button>
      </div>
    </div>

    <!-- Menu Items Table Container -->
    <div class="Aurelia-card overflow-hidden">
      <div class="overflow-x-auto p-4">
        <table class="w-full text-xs text-center">
          <thead>
            <tr class="Aurelia-table-header text-slate-500 dark:text-slate-400 font-semibold text-[11px]">
              <th class="py-2.5 px-4">Dish / Item Name</th>
              <th class="py-2.5 px-4">Category</th>
              <th class="py-2.5 px-4">Description</th>
              <th class="py-2.5 px-4 text-center">Price</th>
              <th class="py-2.5 px-4 text-center">Status</th>
              <th class="py-2.5 px-4 text-center">Actions</th>
            </tr>
          </thead>
          <tbody id="menu-items-tbody" class="divide-y divide-slate-100 dark:divide-slate-800">
            <!-- Dynamically populated table rows -->
          </tbody>
        </table>
      </div>
    </div>
  </section>

</div>

<?php require_once __DIR__ . '/assets/footer/footer.php'; ?>