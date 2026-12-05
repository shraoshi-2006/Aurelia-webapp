<?php
$pageTitle = 'Hotel Holiday & Observance Calendar 2026 | Aurelia Luxury Hotel & Restaurant';
$basePath = '../';
$activeNav = 'holiday-list';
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

/* Print invoice / schedule area rules */
    @media print {
      @page {
        size: portrait;
        margin: 12mm;
      }

      html,
      body {
        background: #ffffff !important;
        color: #000000 !important;
        margin: 0 !important;
        padding: 0 !important;
        min-height: 0 !important;
        height: auto !important;
        display: block !important;
        overflow: visible !important;
      }

      body > *:not(#print-invoice-area) {
        display: none !important;
      }

      #print-invoice-area,
      #print-invoice-area * {
        visibility: visible !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
      }

      #print-invoice-area {
        position: static !important;
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 auto !important;
        padding: 0 !important;
        background: #ffffff !important;
        color: #000000 !important;
        display: block !important;
      }

      #print-invoice-area table {
        width: 100% !important;
        border-collapse: collapse !important;
      }

      #print-invoice-area thead {
        display: table-header-group !important;
      }

      #print-invoice-area tr {
        break-inside: avoid !important;
        page-break-inside: avoid !important;
      }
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
$pageModals = <<<'HTML'
<!-- ========================================================================= -->
  <!-- MODAL: FULLSCREEN HOLIDAY SCHEDULE DOWNLOAD PREVIEW (MATCHING IMAGE 2)    -->
  <!-- ========================================================================= -->
  <div id="modal-download-holiday-schedule"
    class="fixed inset-0 z-[100] bg-[#323639] hidden flex flex-col md:flex-row overflow-hidden font-sans select-none animate-fadeIn">

    <!-- LEFT: Document Canvas Viewport (White sheet on dark background) -->
    <div class="flex-1 h-full overflow-y-auto flex items-start sm:items-center justify-center p-4 sm:p-8 bg-[#323639] relative">
      <!-- White Paper Document Page -->
      <div id="holiday-download-preview-paper"
        class="bg-white text-slate-900 w-full max-w-[760px] shadow-2xl rounded-sm p-6 sm:p-8 font-sans text-xs leading-relaxed border border-black/10 transition-transform my-auto">
        <!-- Populated live by openHolidayDownloadModal() -->
      </div>
    </div>

    <!-- RIGHT: Controls Sidebar (Matching Image 2, with Cancel & Download buttons) -->
    <div
      class="w-full md:w-[320px] lg:w-[340px] h-full bg-[#202124] text-[#e8eaed] border-l border-[#3c4043] flex flex-col justify-between p-6 flex-shrink-0 z-20 overflow-y-auto">

      <!-- Top Settings Section -->
      <div class="space-y-5">
        <!-- Sidebar Header: Title + Page count -->
        <div class="flex items-center justify-between pb-3 border-b border-[#3c4043]">
          <h2 class="text-base font-semibold text-white tracking-wide">Download</h2>
          <span class="text-xs text-[#9aa0a6] font-medium">1 page</span>
        </div>

        <!-- Destination Dropdown -->
        <div class="space-y-1.5">
          <label class="block text-xs text-[#9aa0a6]">Destination</label>
          <div
            class="w-full bg-[#292a2d] border border-[#5f6368] rounded-lg px-3 py-2 text-xs text-white flex items-center justify-between shadow-xs">
            <div class="flex items-center space-x-2.5 truncate">
              <svg class="w-4 h-4 text-[#8ab4f8] flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                <path d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/>
              </svg>
              <span class="font-medium truncate">Save as PDF</span>
            </div>
            <svg class="w-4 h-4 text-[#9aa0a6]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
          </div>
        </div>

        <!-- Pages Dropdown -->
        <div class="space-y-1.5">
          <label class="block text-xs text-[#9aa0a6]">Pages</label>
          <div
            class="w-full bg-[#292a2d] border border-[#5f6368] rounded-lg px-3 py-2 text-xs text-white flex items-center justify-between">
            <span>All</span>
            <svg class="w-4 h-4 text-[#9aa0a6]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
          </div>
        </div>

        <!-- Pages per sheet Dropdown -->
        <div class="space-y-1.5">
          <label class="block text-xs text-[#9aa0a6]">Pages per sheet</label>
          <div
            class="w-full bg-[#292a2d] border border-[#5f6368] rounded-lg px-3 py-2 text-xs text-white flex items-center justify-between">
            <span>1</span>
            <svg class="w-4 h-4 text-[#9aa0a6]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
          </div>
        </div>

        <!-- Margins Dropdown -->
        <div class="space-y-1.5">
          <label class="block text-xs text-[#9aa0a6]">Margins</label>
          <div
            class="w-full bg-[#292a2d] border border-[#5f6368] rounded-lg px-3 py-2 text-xs text-white flex items-center justify-between">
            <span>Default</span>
            <svg class="w-4 h-4 text-[#9aa0a6]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
          </div>
        </div>

        <!-- Options Checkboxes -->
        <div class="space-y-2 pt-1">
          <label class="block text-xs text-[#9aa0a6]">Options</label>
          <div class="space-y-2 text-xs text-[#e8eaed]">
            <label class="flex items-center space-x-2.5 cursor-pointer">
              <input type="checkbox" checked class="w-4 h-4 rounded bg-[#292a2d] border-[#5f6368] text-[#8ab4f8] focus:ring-0 focus:ring-offset-0 cursor-pointer">
              <span>Headers and footers</span>
            </label>
            <label class="flex items-center space-x-2.5 cursor-pointer">
              <input type="checkbox" checked class="w-4 h-4 rounded bg-[#292a2d] border-[#5f6368] text-[#8ab4f8] focus:ring-0 focus:ring-offset-0 cursor-pointer">
              <span>Background graphics</span>
            </label>
          </div>
        </div>
      </div>

      <!-- Bottom Controls: ONLY Cancel and Download (Image 2 style) -->
      <div class="pt-6 border-t border-[#3c4043] flex items-center justify-end space-x-3">
        <!-- Cancel button: pill with cyan/blue outline -->
        <button type="button" onclick="closeHolidayDownloadModal()"
          class="h-9 px-6 rounded-full border border-[#8ab4f8] hover:bg-[#8ab4f8]/10 text-[#8ab4f8] text-xs font-semibold tracking-wide transition-colors cursor-pointer">
          Cancel
        </button>
        <!-- Download button: solid baby-blue pill with dark navy text -->
        <button type="button" id="btn-confirm-holiday-download" onclick="performHolidayDownload()"
          class="h-9 px-6 rounded-full bg-[#8ab4f8] hover:bg-[#a8c7fa] active:bg-[#7baaf7] text-[#041e49] text-xs font-bold tracking-wide transition-colors shadow-md flex items-center space-x-1.5 cursor-pointer">
          <span>Download</span>
        </button>
      </div>
    </div>
  </div>
HTML;
$pageScripts = <<<'HTML'
<script>
let isHolidayPrinting = false;
    function printHolidayScheduleDirectly(e) {
      if (e) {
        if (typeof e.preventDefault === 'function') e.preventDefault();
        if (typeof e.stopImmediatePropagation === 'function') e.stopImmediatePropagation();
        if (typeof e.stopPropagation === 'function') e.stopPropagation();
      }
      if (isHolidayPrinting) return false;
      isHolidayPrinting = true;

      try {
        let $printArea = $('#print-invoice-area');
        if (!$printArea.length) {
          $printArea = $('<div>', { id: 'print-invoice-area', class: 'hidden' }).appendTo('body');
        }

        let rowsHtml = '';
        const $rows = $('#page-holiday-tbody tr:visible').length > 0 ? $('#page-holiday-tbody tr:visible') : $('#page-holiday-tbody tr');

        $rows.each(function () {
          const $tr = $(this);
          const name = $tr.find('td:nth-child(1)').text().trim();
          const date = $tr.find('td:nth-child(2)').text().trim();
          const day = $tr.find('td:nth-child(3)').text().trim();
          const type = $tr.find('td:nth-child(4)').text().trim();
          const policy = $tr.find('td:nth-child(5)').text().trim();
          const status = $tr.find('td:nth-child(6)').text().trim();

          rowsHtml += `
            <tr style="border-bottom: 1px solid #e2e8f0; font-size: 11px;">
              <td style="padding: 6px 8px; font-weight: bold; color: #0f172a;">${name}</td>
              <td style="padding: 6px 8px; font-family: monospace; white-space: nowrap;">${date}</td>
              <td style="padding: 6px 8px; color: #475569;">${day}</td>
              <td style="padding: 6px 8px; color: #0f172a;">${type}</td>
              <td style="padding: 6px 8px; color: #475569;">${policy}</td>
              <td style="padding: 6px 8px; text-align: center; font-weight: bold;">${status}</td>
            </tr>
          `;
        });

        const reportContent = `
          <div style="background: #ffffff; color: #0f172a; padding: 24px 32px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
            <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 2px solid #0f172a; padding-bottom: 16px; margin-bottom: 20px;">
              <div style="display: flex; align-items: center; gap: 14px;">
                <img src="../assets/img/aurelia-mark.svg" alt="Aurelia Emblem" style="width: 48px; height: 48px; border-radius: 50%; object-fit: contain;">
                <div>
                  <h1 style="margin: 0; font-size: 18px; font-weight: 900; letter-spacing: 0.15em; text-transform: uppercase; color: #14213D; font-family: 'Cormorant Garamond', Georgia, serif;">AURELIA LUXURY HOTEL & RESTAURANT</h1>
                  <p style="margin: 2px 0 0 0; font-size: 10px; color: #64748b; font-weight: 500;">5-Star Heritage Wing, Financial District, New Delhi - 110001 | Official Holiday Calendar 2026</p>
                </div>
              </div>
              <div style="text-align: right;">
                <span style="display: inline-block; background: #14213D; color: #FCA311; padding: 4px 10px; border-radius: 9999px; font-size: 10px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.05em;">Approved Calendar</span>
                <div style="font-size: 10px; color: #64748b; margin-top: 4px; font-weight: bold;">Cycle: Calendar Year 2026</div>
              </div>
            </div>

            <table style="width: 100%; border-collapse: collapse; text-align: left; margin-bottom: 24px;">
              <thead>
                <tr style="background: #f1f5f9; border-bottom: 2px solid #cbd5e1; font-size: 10px; text-transform: uppercase; color: #475569;">
                  <th style="padding: 8px;">Holiday Observance</th>
                  <th style="padding: 8px;">Date</th>
                  <th style="padding: 8px;">Day</th>
                  <th style="padding: 8px;">Category</th>
                  <th style="padding: 8px;">Staffing & Comp Off Policy</th>
                  <th style="padding: 8px; text-align: center;">Status</th>
                </tr>
              </thead>
              <tbody>
                ${rowsHtml}
              </tbody>
            </table>

            <div style="display: flex; justify-content: space-between; align-items: flex-end; padding-top: 24px; border-top: 1px solid #e2e8f0; font-size: 10px;">
              <div style="width: 220px;">
                <div style="height: 28px; border-bottom: 1px solid #94a3b8; margin-bottom: 4px; display: flex; align-items: flex-end;">
                  <span style="font-family: serif; font-style: italic; color: #475569;">Shraoshi Basak</span>
                </div>
                <strong style="color: #0f172a; font-size: 11px;">Head of Human Resources</strong>
              </div>
              <div style="width: 220px; text-align: right;">
                <div style="height: 28px; border-bottom: 1px solid #94a3b8; margin-bottom: 4px; display: flex; align-items: flex-end; justify-content: flex-end;">
                  <span style="font-family: serif; font-style: italic; color: #475569;">Piyush Barua</span>
                </div>
                <strong style="color: #0f172a; font-size: 11px;">General Manager</strong>
              </div>
            </div>
          </div>
        `;

        $printArea.html(reportContent);
        $printArea.removeClass('hidden');

        window.print();

        setTimeout(function () {
          $printArea.addClass('hidden');
          $printArea.html('');
          isHolidayPrinting = false;
        }, 1000);
      } catch (err) {
        console.error('Print Error:', err);
        isHolidayPrinting = false;
      }
    }
    window.printHolidayScheduleDirectly = printHolidayScheduleDirectly;

    // Fullscreen Holiday Schedule Download Preview Modal Controller (Matching Image 2 Exactly)
    function openHolidayDownloadModal(e) {
      if (e && typeof e.preventDefault === 'function') e.preventDefault();
      const $modal = $('#modal-download-holiday-schedule');
      const modal = $modal[0];
      const $paper = $('#holiday-download-preview-paper');
      const paper = $paper[0];

      let rowsHtml = '';
      const fallbackHolidays = [
        { date: '26 Jan 2026', day: 'Monday', name: 'Republic Day', type: 'gazetted', typeLabel: 'Gazetted Holiday', policy: 'Mandatory operational double-time pay or compensatory day off', status: 'Observed' },
        { date: '17 Mar 2026', day: 'Tuesday', name: 'Maha Shivratri', type: 'floating', typeLabel: 'Floating Holiday', policy: 'Departmental roster rotation; floating leave option', status: 'Observed' },
        { date: '25 Mar 2026', day: 'Wednesday', name: 'Holi (Festival of Colors)', type: 'gazetted', typeLabel: 'Gazetted Holiday', policy: 'Banquet & F&B active roster; shift bonus + comp off', status: 'Observed' },
        { date: '03 Apr 2026', day: 'Friday', name: 'Good Friday', type: 'gazetted', typeLabel: 'Gazetted Holiday', policy: 'Normal hospitality shift timings; holiday rate applicable', status: 'Observed' },
        { date: '11 Apr 2026', day: 'Saturday', name: 'Eid-ul-Fitr', type: 'gazetted', typeLabel: 'Gazetted Holiday', policy: 'Kitchen & banquet high coverage; compensatory credit', status: 'Observed' },
        { date: '01 May 2026', day: 'Friday', name: 'International Labor Day', type: 'gazetted', typeLabel: 'Gazetted Holiday', policy: 'Statutory hospitality holiday pay for all active roster staff', status: 'Observed' },
        { date: '17 Jun 2026', day: 'Wednesday', name: 'Bakrid / Eid al-Adha', type: 'floating', typeLabel: 'Floating Holiday', policy: 'Roster coverage swap allowed with 72h manager signoff', status: 'Observed' },
        { date: '15 Aug 2026', day: 'Saturday', name: 'Independence Day', type: 'gazetted', typeLabel: 'Gazetted Holiday', policy: 'Flag hoisting ceremony at 09:00; double daily shift credit', status: 'Observed' },
        { date: '04 Sep 2026', day: 'Friday', name: 'Janmashtami', type: 'floating', typeLabel: 'Floating Holiday', policy: 'Floating leave option upon prior supervisor approval', status: 'Observed' },
        { date: '02 Oct 2026', day: 'Friday', name: 'Mahatma Gandhi Jayanti', type: 'gazetted', typeLabel: 'Gazetted Holiday', policy: 'Dry day observed across hotel bars; room service normal', status: 'Observed' },
        { date: '20 Oct 2026', day: 'Tuesday', name: 'Dussehra (Vijayadashami)', type: 'gazetted', typeLabel: 'Gazetted Holiday', policy: 'High dining volume; full operational staffing bonus', status: 'Observed' },
        { date: '08 Nov 2026', day: 'Sunday', name: 'Diwali (Deepavali)', type: 'gazetted', typeLabel: 'Gazetted Holiday', policy: 'Festive hamper bonus + 2x compensatory shift allowance', status: 'Observed' },
        { date: '24 Nov 2026', day: 'Tuesday', name: 'Guru Nanak Jayanti', type: 'floating', typeLabel: 'Floating Holiday', policy: 'Floating leave selection; minimum desk skeleton crew', status: 'Observed' },
        { date: '25 Dec 2026', day: 'Friday', name: 'Christmas Day', type: 'gazetted', typeLabel: 'Gazetted Holiday', policy: 'Gala Dinner peak operational schedule; festive holiday bonus', status: 'Upcoming' }
      ];

      const $tableRows = $('#page-holiday-tbody tr:visible').length > 0 ? $('#page-holiday-tbody tr:visible') : $('#page-holiday-tbody tr');

      let listToPrint = [];
      if ($tableRows.length > 0) {
        $tableRows.each(function () {
          const $tr = $(this);
          const date = $tr.find('td:nth-child(1)').text().trim();
          const name = $tr.find('td:nth-child(2)').text().trim();
          const day = $tr.find('td:nth-child(3)').text().trim();
          const typeLabel = $tr.find('td:nth-child(4)').text().trim();
          const policy = $tr.find('td:nth-child(5)').text().trim();
          const status = $tr.find('td:nth-child(6)').text().trim();
          if (name) {
            listToPrint.push({
              date,
              name,
              day,
              type: typeLabel.toLowerCase().includes('gazetted') ? 'gazetted' : 'floating',
              typeLabel,
              policy,
              status
            });
          }
        });
      }

      if (listToPrint.length === 0) {
        listToPrint = fallbackHolidays;
      }

      listToPrint.forEach(function (h, idx) {
        const isGazetted = h.type === 'gazetted';
        const isUpcoming = h.status === 'Upcoming';
        const rowBg = idx % 2 === 1 ? '#f8fafc' : '#ffffff';

        rowsHtml += `
          <tr style="background: ${rowBg}; border-bottom: 1px solid #e2e8f0; font-size: 11px;">
            <td style="padding: 7px 9px; font-family: monospace; font-weight: bold; color: #0f172a; white-space: nowrap;">${h.date}</td>
            <td style="padding: 7px 9px; font-weight: 700; color: #0f172a;">${h.name}</td>
            <td style="padding: 7px 9px; color: #475569; white-space: nowrap;">${h.day}</td>
            <td style="padding: 7px 9px; white-space: nowrap;">
              <span style="display: inline-block; padding: 2px 8px; border-radius: 9999px; font-size: 9.5px; font-weight: 700; background: ${isGazetted ? '#ecfdf5' : '#f0f9ff'}; color: ${isGazetted ? '#047857' : '#0369a1'}; border: 1px solid ${isGazetted ? '#a7f3d0' : '#bae6fd'};">${h.typeLabel}</span>
            </td>
            <td style="padding: 7px 9px; color: #334155; font-size: 10.5px; line-height: 1.35;">${h.policy}</td>
            <td style="padding: 7px 9px; text-align: center; white-space: nowrap;">
              <span style="display: inline-block; padding: 2px 8px; border-radius: 9999px; font-size: 9.5px; font-weight: 700; background: ${isUpcoming ? '#fef3c7' : '#f1f5f9'}; color: ${isUpcoming ? '#92400e' : '#475569'}; border: 1px solid ${isUpcoming ? '#fcd34d' : '#cbd5e1'};">${isUpcoming ? '● In 8 Days' : 'Observed'}</span>
            </td>
          </tr>
        `;
      });

      if (paper) {
        paper.innerHTML = `
          <!-- Full Page Styled Document Container (No Giant Bottom Gap) -->
          <div id="holiday-report-sheet" style="font-family: 'Plus Jakarta Sans', Inter, -apple-system, sans-serif; color: #0f172a; background: #ffffff; display: flex; flex-direction: column; justify-content: space-between; box-sizing: border-box; min-height: 980px;">
            <div>
              <!-- Header -->
              <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 2px solid #14213D; padding-bottom: 12px; margin-bottom: 14px;">
                <div style="display: flex; align-items: center; gap: 12px;">
                  <!-- Vector Gold Emblem Logo -->
                  <svg viewBox="0 0 200 200" style="width: 44px; height: 44px; border-radius: 50%; shrink: 0;" role="img" aria-label="Aurelia Emblem">
                    <circle cx="100" cy="100" r="95" fill="#FCA311"/>
                    <circle cx="100" cy="100" r="86" fill="none" stroke="#14213D" stroke-width="2.2"/>
                    <path d="M58 162 L100 46 L142 162" fill="none" stroke="#14213D" stroke-width="8" stroke-linecap="round" stroke-linejoin="round"/>
                    <line x1="71" y1="126" x2="129" y2="126" stroke="#14213D" stroke-width="6" stroke-linecap="round"/>
                    <circle cx="100" cy="104" r="8.5" fill="#FFFFFF"/>
                  </svg>
                  <div>
                    <h1 style="margin: 0; font-size: 17px; font-weight: 900; letter-spacing: 0.08em; text-transform: uppercase; color: #14213D;">AURELIA LUXURY HOTEL &amp; RESTAURANT</h1>
                    <p style="margin: 2px 0 0 0; font-size: 10px; color: #64748b; font-weight: 500;">5-Star Heritage Wing, Financial District, New Delhi - 110001 | Official Holiday Calendar 2026</p>
                  </div>
                </div>
                <div style="text-align: right; flex-shrink: 0;">
                  <div style="display: inline-block; background: #14213D; color: #FCA311; padding-top: 3.5px; padding-bottom: 5.5px; padding-left: 12px; padding-right: 12px; border-radius: 9999px; font-size: 9.5px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.06em; line-height: 1;">
                    <span style="display: inline-block; margin-top: -1px;">Approved Calendar</span>
                  </div>
                  <div style="font-size: 9.5px; color: #64748b; margin-top: 3px; font-weight: bold;">Cycle: Calendar Year 2026</div>
                </div>
              </div>

              <!-- Metrics Strip -->
              <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; padding: 8px 12px; margin-bottom: 14px; font-size: 10.5px;">
                <div><span style="color: #64748b; font-size: 9px; text-transform: uppercase; font-weight: bold;">Total Holidays</span><div style="font-weight: 900; color: #0f172a; font-size: 13px; margin-top: 2px;">14 Days</div></div>
                <div><span style="color: #047857; font-size: 9px; text-transform: uppercase; font-weight: bold;">Mandatory Gazetted</span><div style="font-weight: 900; color: #047857; font-size: 13px; margin-top: 2px;">10 Days</div></div>
                <div><span style="color: #0369a1; font-size: 9px; text-transform: uppercase; font-weight: bold;">Floating / Optional</span><div style="font-weight: 900; color: #0369a1; font-size: 13px; margin-top: 2px;">4 Days</div></div>
                <div><span style="color: #b45309; font-size: 9px; text-transform: uppercase; font-weight: bold;">Next Upcoming</span><div style="font-weight: 900; color: #b45309; font-size: 13px; margin-top: 2px;">Christmas Day (25 Dec)</div></div>
              </div>

              <!-- Holiday Table -->
              <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                  <tr style="background: #14213D; color: #ffffff; font-size: 9.5px; text-transform: uppercase; letter-spacing: 0.04em;">
                    <th style="padding: 7px 9px; border: 1px solid #14213D; white-space: nowrap;">Date</th>
                    <th style="padding: 7px 9px; border: 1px solid #14213D;">Holiday / Festival</th>
                    <th style="padding: 7px 9px; border: 1px solid #14213D; white-space: nowrap;">Day</th>
                    <th style="padding: 7px 9px; border: 1px solid #14213D; white-space: nowrap;">Classification</th>
                    <th style="padding: 7px 9px; border: 1px solid #14213D;">Staffing Coverage &amp; Policy</th>
                    <th style="padding: 7px 9px; border: 1px solid #14213D; text-align: center; white-space: nowrap;">Status</th>
                  </tr>
                </thead>
                <tbody>
                  ${rowsHtml}
                </tbody>
              </table>
            </div>

            <!-- Signatures & Footer to fill the bottom properly -->
            <div style="margin-top: 20px; padding-top: 14px; border-top: 1.5px solid #cbd5e1;">
              <div style="display: flex; justify-content: space-between; align-items: flex-end; font-size: 10px; margin-bottom: 12px;">
                <div style="width: 220px;">
                  <div style="height: 24px; border-bottom: 1px solid #94a3b8; margin-bottom: 4px; display: flex; align-items: flex-end;">
                    <span style="font-family: serif; font-style: italic; color: #475569; font-size: 13px;">Shraoshi Basak</span>
                  </div>
                  <strong style="color: #0f172a; font-size: 10.5px;">Head of Human Resources</strong>
                  <div style="color: #64748b; font-size: 9px;">Aurelia Hospitality Management</div>
                </div>
                <div style="width: 220px; text-align: right;">
                  <div style="height: 24px; border-bottom: 1px solid #94a3b8; margin-bottom: 4px; display: flex; align-items: flex-end; justify-content: flex-end;">
                    <span style="font-family: serif; font-style: italic; color: #475569; font-size: 13px;">Piyush Barua</span>
                  </div>
                  <strong style="color: #0f172a; font-size: 10.5px;">General Manager</strong>
                  <div style="color: #64748b; font-size: 9px;">Executive Committee Approval</div>
                </div>
              </div>
              <div style="display: flex; justify-content: space-between; font-size: 9px; color: #94a3b8; padding-top: 6px; border-top: 1px dashed #e2e8f0;">
                <span>Aurelia Hospitality Labor Standards 2026</span>
                <span>&copy; 2026 AURELIA. All rights reserved by Shraoshi Basak &amp; Piyush Barua.</span>
              </div>
            </div>
          </div>
        `;
      }

      if (modal) {
        $modal.removeClass('hidden').addClass('flex');
      }
    }
    window.openHolidayDownloadModal = openHolidayDownloadModal;
    window.downloadHolidaySchedulePDF = openHolidayDownloadModal;

    function closeHolidayDownloadModal() {
      const $modal = $('#modal-download-holiday-schedule');
      const modal = $modal[0];
      if (modal) {
        $modal.addClass('hidden').removeClass('flex');
      }
    }
    window.closeHolidayDownloadModal = closeHolidayDownloadModal;

    async function performHolidayDownload() {
      const $btn = $('#btn-confirm-holiday-download');
      const btn = $btn[0];
      let originalBtnHtml = '';
      if (btn) {
        originalBtnHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = `<svg class="w-4 h-4 animate-spin stroke-current mr-1.5 inline" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg><span>Downloading...</span>`;
      }

      try {
        const $paper = $('#holiday-download-preview-paper');
        const paper = $paper[0];
        const filename = 'Aurelia_Holiday_Schedule_2026.pdf';

        const JsPDFClass = (window.jspdf && window.jspdf.jsPDF) ? window.jspdf.jsPDF : window.jsPDF;

        if (window.html2canvas && JsPDFClass && paper) {
          if (document.fonts && document.fonts.ready) {
            try { await document.fonts.ready; } catch (e) {}
          }

          const canvas = await html2canvas(paper, {
            scale: 2.5,
            useCORS: true,
            allowTaint: true,
            logging: false,
            backgroundColor: '#ffffff'
          });

          const pdf = new JsPDFClass('p', 'mm', 'a4');
          const pageWidth = pdf.internal.pageSize.getWidth();
          const pageHeight = pdf.internal.pageSize.getHeight();

          const renderWidth = 194;
          const renderHeight = (canvas.height * renderWidth) / canvas.width;

          // Fill page cleanly without large bottom void
          const leftMargin = (pageWidth - renderWidth) / 2;
          const topMargin = Math.max(8, (pageHeight - renderHeight) / 2);

          const imgData = canvas.toDataURL('image/png', 1.0);
          pdf.addImage(imgData, 'PNG', leftMargin, topMargin, renderWidth, Math.min(renderHeight, pageHeight - (topMargin * 2)));
          pdf.save(filename);

          closeHolidayDownloadModal();
          if (typeof showToast === 'function') {
            showToast('Holiday Schedule downloaded successfully!', 'success');
          }
        }
      } catch (err) {
        console.error('Error downloading holiday schedule:', err);
        if (typeof showToast === 'function') {
          showToast('Error generating PDF. Please try again.', 'error');
        }
      } finally {
        if (btn) {
          btn.disabled = false;
          btn.innerHTML = originalBtnHtml;
        }
      }
    }
    window.performHolidayDownload = performHolidayDownload;
  </script>
HTML;
require_once dirname(__DIR__) . '/assets/header/header.php';
require_once dirname(__DIR__) . '/assets/sidebar/sidebar.php';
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
  <!-- 11. HOLIDAY LIST SECTION (STANDALONE PAGE)                    -->
  <!-- ============================================================= -->
  <section id="section-holidays" class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-3 gap-3 border-b border-slate-200 dark:border-slate-800">
      <div>
        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Hotel Holiday & Observance Calendar 2026</h2>
        <p class="text-xs text-slate-400">Official hotel holiday schedule, operational public holidays & compensatory leave guidelines</p>
      </div>
      <div class="flex items-center space-x-2.5">
        <button type="button" id="btn-download-holiday-schedule" title="Download Holiday Schedule as PDF" class="btn-Aurelia-secondary text-xs py-2 px-3.5 flex items-center space-x-1.5 cursor-pointer" onclick="openHolidayDownloadModal(event)">
          <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
          </svg>
          <span>Download Schedule</span>
        </button>
      </div>
    </div>

    <!-- Holiday Metrics Strip -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-4">
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-slate-400 whitespace-nowrap truncate">Total Holidays</span>
        <div class="text-sm sm:text-2xl font-black text-slate-900 dark:text-white mt-1 whitespace-nowrap truncate">14 Days</div>
        <span class="text-[10px] sm:text-[11px] text-slate-400 font-medium mt-1 whitespace-nowrap truncate">Calendar Year 2026</span>
      </div>
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400 whitespace-nowrap truncate">Mandatory Gazetted</span>
        <div class="text-sm sm:text-2xl font-black text-emerald-600 dark:text-emerald-400 mt-1 whitespace-nowrap truncate">10 Days</div>
        <span class="text-[10px] sm:text-[11px] text-slate-400 font-medium mt-1 flex items-center gap-1.5 whitespace-nowrap truncate">
          <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 flex-shrink-0"></span>
          <span>100% Compensatory Pay</span>
        </span>
      </div>
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-sky-700 dark:text-sky-400 whitespace-nowrap truncate">Floating / Optional</span>
        <div class="text-sm sm:text-2xl font-black text-sky-600 dark:text-sky-400 mt-1 whitespace-nowrap truncate">4 Days</div>
        <span class="text-[10px] sm:text-[11px] text-sky-600 font-semibold mt-1 whitespace-nowrap truncate">Employee Preference</span>
      </div>
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-amber-700 dark:text-amber-400 whitespace-nowrap truncate">Next Upcoming</span>
        <div id="holiday-next-name" class="text-sm sm:text-2xl font-black text-amber-600 dark:text-amber-400 mt-1 whitespace-nowrap truncate">Christmas Day (25 Dec)</div>
        <span id="holiday-next-remaining" class="text-[10px] sm:text-[11px] text-amber-600 font-semibold mt-1 whitespace-nowrap truncate">23 Days Remaining</span>
      </div>
    </div>
    <!-- Add New Holiday Form (MySQL Connected) -->
    <form id="form-add-holiday" class="Aurelia-card p-4 grid grid-cols-1 sm:grid-cols-5 gap-3 items-end">
      <div>
        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Holiday Name *</label>
        <input type="text" id="input-holiday-name" name="name" required class="Aurelia-input w-full text-xs py-2 px-3" placeholder="e.g. Poila Boishakh">
      </div>
      <div>
        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Date *</label>
        <input type="date" id="input-holiday-date" name="holiday_date" required class="Aurelia-input w-full text-xs py-2 px-3">
      </div>
      <div>
        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Type</label>
        <select id="input-holiday-type" name="type" class="Aurelia-input w-full text-xs py-2 px-3 font-semibold">
          <option value="Gazetted Holiday">Gazetted Holiday</option>
          <option value="Floating Holiday">Floating Holiday</option>
        </select>
      </div>
      <div>
        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Policy / Notes</label>
        <input type="text" id="input-holiday-desc" name="description" class="Aurelia-input w-full text-xs py-2 px-3" placeholder="Compensatory pay policy...">
      </div>
      <div>
        <button type="submit" class="btn-Aurelia-primary w-full text-xs py-2 px-4 font-bold">+ Add Holiday</button>
      </div>
    </form>
    <!-- Filter Dropdown & Search -->
    <div class="flex flex-col gap-3">
      <div class="relative w-full sm:w-64">
        <select id="select-holiday-filter" aria-label="Filter holidays by classification"
          style="-webkit-appearance: none !important; -moz-appearance: none !important; appearance: none !important;"
          class="Aurelia-input w-full text-xs py-2 pl-3.5 pr-10 font-semibold cursor-pointer bg-white dark:bg-slate-800 text-slate-800 dark:text-white rounded-full border border-[#E5E5E5] dark:border-slate-700 shadow-xs focus:outline-none">
          <option value="all" selected>All Holidays (14)</option>
          <option value="gazetted">Gazetted (10)</option>
          <option value="floating">Floating / Optional (4)</option>
        </select>
        <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-slate-500 dark:text-slate-400">
          <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
          </svg>
        </div>
      </div>

      <div class="relative w-full">
        <input type="text" id="input-holiday-search" class="Aurelia-input w-full text-xs pl-9 font-medium"
          placeholder="Search holiday or observance...">
        <svg style="display:none !important;" class="w-4 h-4 stroke-current text-slate-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
        </svg>
      </div>
    </div>

    <!-- Holidays Table Card -->
    <div class="Aurelia-card p-0 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-xs text-center">
          <thead class="bg-slate-50 dark:bg-slate-800 text-slate-500 font-semibold text-[11px] border-b border-slate-200 dark:border-slate-700">
            <tr>
              <th class="py-3 px-4">Date</th>
              <th class="py-3 px-4">Holiday / Festival</th>
              <th class="py-3 px-4">Day</th>
              <th class="py-3 px-4">Classification</th>
              <th class="py-3 px-4">Staffing Coverage & Compensation Policy</th>
              <th class="py-3 px-4 text-center">Status</th>
            </tr>
          </thead>
          <tbody id="page-holiday-tbody" class="divide-y divide-slate-100 dark:divide-slate-800">
            <!-- Rendered dynamically by main.js -->
          </tbody>
        </table>
      </div>
      <div id="page-holiday-empty" class="p-8 text-center text-xs text-slate-400 hidden">
        No holidays found matching your search.
      </div>
      <div class="px-2.5 py-2 sm:p-3.5 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-1.5 sm:gap-2 text-[8.5px] sm:text-xs text-slate-400">
        <span id="page-holiday-count-label" class="whitespace-nowrap flex-shrink-0">Showing 14 of 14 holidays</span>
        <span class="whitespace-nowrap flex-shrink-0 text-right">Aurelia Hospitality Labor Standards 2026</span>
      </div>
    </div>
  </section>

</div>

<?php require_once dirname(__DIR__) . '/assets/footer/footer.php'; ?>