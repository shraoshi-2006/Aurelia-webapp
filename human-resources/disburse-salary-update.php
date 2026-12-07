<?php
$pageTitle = 'Salary Disbursement & Payout Batches | Aurelia Luxury Hotel & Restaurant';
$basePath = '../';
$activeNav = 'disburse-salary-update';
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

#app-sidebar.is-collapsed .sidebar-label,
    #app-sidebar.is-collapsed #sidebar-brand-title,
    #app-sidebar.is-collapsed .sidebar-badge,
    #app-sidebar.is-collapsed .sidebar-submenu {
      display: none !important;
    }

#app-sidebar.is-collapsed .Aurelia-nav-item,
    #app-sidebar.is-collapsed .aurelia-nav-item,
    #app-sidebar.is-collapsed .finset-nav-item {
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      padding: 0 !important;
      width: 44px !important;
      height: 44px !important;
      margin-left: auto !important;
      margin-right: auto !important;
      border-radius: 12px !important;
    }

#app-sidebar.is-collapsed .Aurelia-nav-item svg,
    #app-sidebar.is-collapsed .aurelia-nav-item svg,
    #app-sidebar.is-collapsed .finset-nav-item svg {
      margin: 0 !important;
      display: block !important;
    }

#btn-sidebar-help,
    #btn-sidebar-logout {
      color: #E2E8F0 !important;
    }

#btn-sidebar-help svg,
    #btn-sidebar-logout svg {
      stroke: rgba(255, 255, 255, 0.75) !important;
      transition: stroke 0.18s ease;
    }

#btn-sidebar-logout:hover {
      color: #FFA39E !important;
      background: rgba(244, 63, 94, 0.15) !important;
    }

#btn-sidebar-logout:hover svg {
      stroke: #FFA39E !important;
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

/* ========================================================================= */
    /* REEL-INSPIRED SLIDING AUTHENTICATION CARD & CURVED-SHAPE ANIMATION ENGINE */
    /* (Matches https://www.instagram.com/reel/DR8ujFHD0zs/)                    */
    /* Deep Navy (#14213d) Theme with Crisp White Card                          */
    /* ========================================================================= */
    #auth-container {
      background: radial-gradient(circle at 50% 50%, #E2E8F0 0%, #CBD5E1 55%, #94A3B8 100%) !important;
      background-color: #CBD5E1 !important;
    }

#auth-card-frame {
      position: relative !important;
      overflow: hidden !important;
      width: 100% !important;
      max-width: 860px !important;
      background-color: #FFFFFF !important;
      border: 2px solid #14213d !important;
      box-shadow: 0 0 35px rgba(20, 33, 61, 0.35), 0 25px 50px -12px rgba(20, 33, 61, 0.2) !important;
      border-radius: 24px !important;
      transition: border-color 0.4s ease, box-shadow 0.4s ease, min-height 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

#auth-card-frame:hover {
      border-color: #1f3660 !important;
      box-shadow: 0 0 45px rgba(20, 33, 61, 0.48), 0 30px 60px -12px rgba(20, 33, 61, 0.25) !important;
    }

/* Iconic Sweeping Curved Shapes from the Instagram Reel */
    .card-curved-shape {
      position: absolute;
      right: 0;
      top: -15%;
      width: 900px;
      height: 130%;
      background: linear-gradient(135deg, #14213d 0%, #1f3660 48%, #0b1324 100%);
      border-left: 3px solid rgba(255, 255, 255, 0.42);
      box-shadow: -10px 0 35px rgba(20, 33, 61, 0.55), inset 0 0 45px rgba(0, 0, 0, 0.25);
      border-radius: 65px;
      transform: rotate(10deg) skewY(38deg);
      transform-origin: bottom right;
      transition: transform 1.25s cubic-bezier(0.65, 0, 0.35, 1);
      pointer-events: none;
      z-index: 2;
    }

.card-curved-shape2 {
      position: absolute;
      left: 0;
      bottom: -15%;
      width: 900px;
      height: 130%;
      background: linear-gradient(315deg, #14213d 0%, #1f3660 48%, #0b1324 100%);
      border-right: 3px solid rgba(255, 255, 255, 0.42);
      box-shadow: 10px 0 35px rgba(20, 33, 61, 0.55), inset 0 0 45px rgba(0, 0, 0, 0.25);
      border-radius: 65px;
      transform: rotate(0deg) skewY(0deg) translate(-120%, 0);
      transform-origin: bottom left;
      transition: transform 1.25s cubic-bezier(0.65, 0, 0.35, 1);
      pointer-events: none;
      z-index: 2;
    }

table td.whitespace-nowrap,
  table th.whitespace-nowrap,
  .whitespace-nowrap,
  #page-ds-tbody td,
  #page-ds-tbody th,
  #page-ds-tbody td * {
    white-space: nowrap !important;
    word-break: normal !important;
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
  <!-- MODAL: FULLSCREEN NEFT FILE DOWNLOAD PREVIEW (MATCHING IMAGE 2 EXACTLY)    -->
  <!-- ========================================================================= -->
  <div id="modal-download-neft"
    class="fixed inset-0 z-[100] bg-[#323639] hidden flex flex-col md:flex-row overflow-hidden font-sans select-none animate-fadeIn">

    <!-- LEFT: Document Canvas Viewport (White sheet on dark background) -->
    <div class="flex-1 h-full overflow-y-auto flex items-start sm:items-center justify-center p-4 sm:p-8 bg-[#323639] relative">
      <!-- White Paper Document Page -->
      <div id="neft-download-preview-paper"
        class="bg-white text-slate-900 w-full max-w-[720px] shadow-2xl rounded-sm p-8 sm:p-10 font-sans text-xs leading-relaxed space-y-4 border border-black/10 transition-transform my-auto">
        <!-- Populated live by openNeftDownloadModal() -->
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
        <button type="button" onclick="closeNeftDownloadModal()"
          class="h-9 px-6 rounded-full border border-[#8ab4f8] hover:bg-[#8ab4f8]/10 text-[#8ab4f8] text-xs font-semibold tracking-wide transition-colors cursor-pointer">
          Cancel
        </button>
        <!-- Download button: solid baby-blue pill with dark navy text -->
        <button type="button" id="btn-confirm-neft-download" onclick="performNeftDownload()"
          class="h-9 px-6 rounded-full bg-[#8ab4f8] hover:bg-[#a8c7fa] active:bg-[#7baaf7] text-[#041e49] text-xs font-bold tracking-wide transition-colors shadow-md flex items-center space-x-1.5 cursor-pointer">
          <span>Download</span>
        </button>
      </div>
    </div>
  </div>
HTML;
$pageScripts = <<<'HTML'
<script>
// Download NEFT Settlement Payout Batch File (CSV)
    function downloadNEFTFile(e) {
      if (e && e.preventDefault) e.preventDefault();

      const headers = [
        'Batch Reference',
        'Employee ID',
        'Beneficiary Name',
        'Department',
        'Beneficiary Bank',
        'Account Number',
        'IFSC Code',
        'Gross Salary (INR)',
        'Deductions (INR)',
        'Net Disbursed (INR)',
        'Transfer Date',
        'Payment Mode',
        'Status'
      ];

      const rows = [headers];

      const $rowsToExport = $('#page-ds-tbody tr:visible').length > 0 ? $('#page-ds-tbody tr:visible') : $('#page-ds-tbody tr');

      $rowsToExport.each(function () {
        const $tr = $(this);
        const batchRef = $tr.find('td:nth-child(1)').text().trim();
        const empName = $tr.find('td:nth-child(2) .font-bold').text().trim();
        const empSub = $tr.find('td:nth-child(2) .text-\\[11px\\]').text().trim();
        let empId = '';
        let dept = '';
        const match = empSub.match(/(EMP-\d{4}-\d{2})\s*\((.*?)\)/);
        if (match) {
          empId = match[1];
          dept = match[2];
        } else {
          empId = empSub;
        }

        const bankAcc = $tr.find('td:nth-child(3)').text().trim();
        const ifsc = $tr.find('td:nth-child(4)').text().trim();
        const gross = $tr.find('.ds-gross-val').text().trim() || $tr.find('td:nth-child(5)').text().trim();
        const deductions = $tr.find('.ds-deduct-val').text().trim() || '';
        const netDisbursed = $tr.find('td:nth-child(6)').text().trim();
        const transferDate = $tr.find('td:nth-child(7)').text().trim();
        const status = $tr.find('td:nth-child(8)').text().trim();

        if (batchRef && empName) {
          rows.push([
            `"${batchRef}"`,
            `"${empId}"`,
            `"${empName.replace(/"/g, '""')}"`,
            `"${dept.replace(/"/g, '""')}"`,
            `"${bankAcc.replace(/"/g, '""')}"`,
            `"${bankAcc.replace(/.*?•+/g, '98218412').replace(/"/g, '""')}"`,
            `"${ifsc.replace(/"/g, '""')}"`,
            `"${gross.replace(/"/g, '""')}"`,
            `"${deductions.replace(/"/g, '""')}"`,
            `"${netDisbursed.replace(/"/g, '""')}"`,
            `"${transferDate.replace(/"/g, '""')}"`,
            `"NEFT"`,
            `"${status.replace(/"/g, '""')}"`
          ]);
        }
      });

      if (rows.length <= 1) {
        if (typeof showToast === 'function') showToast('No disbursement records found to download.', 'error');
        return;
      }

      const csvContent = '\uFEFF' + rows.map(r => r.join(',')).join('\r\n');
      const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
      const url = URL.createObjectURL(blob);
      const dateStr = new Date().toISOString().slice(0, 10);
      const $link = $('<a>', { href: url, download: `Aurelia_NEFT_Salary_Batch_DISB-2610_${dateStr}.csv` }).css('display', 'none').appendTo('body');
      $link[0].click();
      $link.remove();
      URL.revokeObjectURL(url);

      if (typeof showToast === 'function') {
        showToast(`Downloaded NEFT settlement batch file (${rows.length - 1} records)!`, 'success');
      }
    }
    window.downloadNEFTFile = downloadNEFTFile;

    // Fullscreen NEFT Download Preview Modal Controller (Matching Image 2)
    function openNeftDownloadModal(e) {
      if (e && typeof e.preventDefault === 'function') e.preventDefault();
      const $modal = $('#modal-download-neft');
      const modal = $modal[0];
      const $paper = $('#neft-download-preview-paper');
      const paper = $paper[0];

      let rowsHtml = '';
      const $rows = $('#page-ds-tbody tr:visible').length > 0 ? $('#page-ds-tbody tr:visible') : $('#page-ds-tbody tr');

      $rows.each(function () {
        const $tr = $(this);
        const batchRef = $tr.find('td:nth-child(1)').text().trim();
        const empName = $tr.find('td:nth-child(2) .font-bold').text().trim();
        const empSub = $tr.find('td:nth-child(2) .text-\\[11px\\]').text().trim();
        const bankAcc = $tr.find('td:nth-child(3)').text().trim();
        const ifsc = $tr.find('td:nth-child(4)').text().trim();
        const gross = $tr.find('.ds-gross-val').text().trim() || $tr.find('td:nth-child(5)').text().trim();
        const deductions = $tr.find('.ds-deduct-val').text().trim() || '';
        const netDisbursed = $tr.find('td:nth-child(6)').text().trim();
        const transferDate = $tr.find('td:nth-child(7)').text().trim();
        const status = $tr.find('td:nth-child(8)').text().trim();

        rowsHtml += `
          <tr style="border-bottom: 1px solid #e2e8f0; font-size: 10px;">
            <td style="padding: 6px 8px; font-family: monospace; font-weight: bold; color: #1e293b;">${batchRef}</td>
            <td style="padding: 6px 8px;">
              <strong style="color: #0f172a; font-size: 11px;">${empName}</strong>
              <div style="font-size: 9.5px; color: #64748b; font-family: monospace;">${empSub}</div>
            </td>
            <td style="padding: 6px 8px; font-weight: 500;">${bankAcc}</td>
            <td style="padding: 6px 8px; font-family: monospace; color: #475569;">${ifsc}</td>
            <td style="padding: 6px 8px; font-family: monospace; color: #64748b;">${gross}</td>
            <td style="padding: 6px 8px; font-family: monospace; color: #e11d48;">${deductions}</td>
            <td style="padding: 6px 8px; font-family: monospace; font-weight: bold; text-align: right; color: #047857; font-size: 11px;">${netDisbursed}</td>
            <td style="padding: 6px 8px; font-size: 9.5px; text-align: center; color: #475569;">${transferDate}</td>
            <td style="padding: 6px 8px; text-align: center; font-weight: bold; font-size: 9.5px;">${status}</td>
          </tr>
        `;
      });

      if (paper) {
        paper.innerHTML = `
          <!-- Header -->
          <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 2px solid #0f172a; padding-bottom: 14px; margin-bottom: 18px;">
            <div style="display: flex; align-items: center; gap: 14px;">
              <img src="../assets/img/aurelia-mark.svg" alt="Aurelia Emblem" style="width: 48px; height: 48px; border-radius: 50%; object-fit: contain;">
              <div>
                <h1 style="margin: 0; font-size: 17px; font-weight: 900; letter-spacing: 0.15em; text-transform: uppercase; color: #14213D; font-family: 'Cormorant Garamond', Georgia, serif;">AURELIA LUXURY HOTEL & RESTAURANT</h1>
                <p style="margin: 2px 0 0 0; font-size: 10px; color: #64748b; font-weight: 500;">5-Star Heritage Wing, Financial District, New Delhi - 110001 | Corporate Escrow Bank Account</p>
              </div>
            </div>
            <div style="text-align: right;">
              <span style="display: inline-block; background: #14213D; color: #FCA311; padding: 4px 10px; border-radius: 9999px; font-size: 9.5px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.05em;">NEFT Settlement Statement</span>
              <div style="font-size: 10px; color: #64748b; margin-top: 4px; font-weight: bold;">Batch #DISB-2610 &bull; Oct 2026</div>
            </div>
          </div>

          <!-- Summary Metric Strip -->
          <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 18px;">
            <div style="border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px; background: #f8fafc;">
              <div style="font-size: 9px; font-weight: bold; text-transform: uppercase; color: #64748b;">Payout Cycle</div>
              <div style="font-size: 14px; font-weight: 900; color: #0f172a; margin-top: 2px;">October 2026</div>
            </div>
            <div style="border: 1px solid #bae6fd; border-radius: 8px; padding: 10px; background: #f0f9ff;">
              <div style="font-size: 9px; font-weight: bold; text-transform: uppercase; color: #0369a1;">Net Disbursable</div>
              <div style="font-size: 14px; font-weight: 900; color: #0284c7; margin-top: 2px;">₹21,87,328</div>
            </div>
            <div style="border: 1px solid #bbf7d0; border-radius: 8px; padding: 10px; background: #f0fdf4;">
              <div style="font-size: 9px; font-weight: bold; text-transform: uppercase; color: #15803d;">Disbursed</div>
              <div style="font-size: 14px; font-weight: 900; color: #16a34a; margin-top: 2px;">₹18,45,100</div>
            </div>
            <div style="border: 1px solid #fde68a; border-radius: 8px; padding: 10px; background: #fffbeb;">
              <div style="font-size: 9px; font-weight: bold; text-transform: uppercase; color: #b45309;">Pending Queue</div>
              <div style="font-size: 14px; font-weight: 900; color: #d97706; margin-top: 2px;">₹3,42,228</div>
            </div>
          </div>

          <!-- Payout Table -->
          <table style="width: 100%; border-collapse: collapse; text-align: left; margin-bottom: 20px;">
            <thead>
              <tr style="background: #f1f5f9; border-bottom: 2px solid #cbd5e1; font-size: 9.5px; text-transform: uppercase; color: #475569;">
                <th style="padding: 7px;">Batch Ref</th>
                <th style="padding: 7px;">Beneficiary</th>
                <th style="padding: 7px;">Bank & Account</th>
                <th style="padding: 7px;">IFSC Code</th>
                <th style="padding: 7px;">Gross</th>
                <th style="padding: 7px;">Deductions</th>
                <th style="padding: 7px; text-align: right;">Net (₹)</th>
                <th style="padding: 7px; text-align: center;">Date</th>
                <th style="padding: 7px; text-align: center;">Status</th>
              </tr>
            </thead>
            <tbody>
              ${rowsHtml}
            </tbody>
          </table>

          <!-- Signatures -->
          <div style="display: flex; justify-content: space-between; align-items: flex-end; padding-top: 18px; border-top: 1px solid #e2e8f0; font-size: 9.5px;">
            <div style="width: 200px;">
              <div style="height: 26px; border-bottom: 1px solid #94a3b8; margin-bottom: 3px; display: flex; align-items: flex-end;">
                <span style="font-family: serif; font-style: italic; color: #475569;">Shraoshi Basak</span>
              </div>
              <strong style="color: #0f172a; font-size: 10.5px;">Payroll Officer / Head of HR</strong>
            </div>
            <div style="text-align: center; color: #94a3b8; font-size: 9px;">
              <span>Direct Bank NEFT API Transmission &bull; ISO 20022 Verified</span>
            </div>
            <div style="width: 200px; text-align: right;">
              <div style="height: 26px; border-bottom: 1px solid #94a3b8; margin-bottom: 3px; display: flex; align-items: flex-end; justify-content: flex-end;">
                <span style="font-family: serif; font-style: italic; color: #475569;">Piyush Barua</span>
              </div>
              <strong style="color: #0f172a; font-size: 10.5px;">General Manager (Authorized Signatory)</strong>
            </div>
          </div>
        `;
      }

      if (modal) {
        $modal.removeClass('hidden').addClass('flex');
      }
    }
    window.openNeftDownloadModal = openNeftDownloadModal;

    function closeNeftDownloadModal() {
      const $modal = $('#modal-download-neft');
      const modal = $modal[0];
      if (modal) {
        $modal.addClass('hidden').removeClass('flex');
      }
    }
    window.closeNeftDownloadModal = closeNeftDownloadModal;

    async function performNeftDownload() {
      const $btn = $('#btn-confirm-neft-download');
      const btn = $btn[0];
      let originalBtnHtml = '';
      if (btn) {
        originalBtnHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = `<svg class="w-4 h-4 animate-spin stroke-current mr-1.5 inline" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg><span>Generating PDF...</span>`;
      }

      try {
        const $paper = $('#neft-download-preview-paper');
        const paper = $paper[0];
        const dateStr = new Date().toISOString().slice(0, 10);
        const filename = `Aurelia_NEFT_Salary_Payout_Batch_DISB-2610_${dateStr}.pdf`;

        const JsPDFClass = (window.jspdf && window.jspdf.jsPDF) ? window.jspdf.jsPDF : window.jsPDF;
        let pdfGenerated = false;

        // High-fidelity html2canvas capture directly on the visible paper element
        if (window.html2canvas && JsPDFClass && paper) {
          try {
            const canvas = await html2canvas(paper, {
              scale: 2,
              useCORS: true,
              allowTaint: true,
              logging: false,
              backgroundColor: '#ffffff'
            });

            const pdf = new JsPDFClass('p', 'mm', 'a4');
            const pageWidth = pdf.internal.pageSize.getWidth();
            const pageHeight = pdf.internal.pageSize.getHeight();
            const margin = 8;
            const renderWidth = pageWidth - (margin * 2);
            const renderHeight = (canvas.height * renderWidth) / canvas.width;

            const imgData = canvas.toDataURL('image/png', 1.0);

            if (renderHeight <= pageHeight - (margin * 2)) {
              pdf.addImage(imgData, 'PNG', margin, margin, renderWidth, renderHeight);
            } else {
              let heightLeft = renderHeight;
              let position = margin;
              pdf.addImage(imgData, 'PNG', margin, position, renderWidth, renderHeight);
              heightLeft -= (pageHeight - margin * 2);

              while (heightLeft > 0) {
                position = heightLeft - renderHeight + margin;
                pdf.addPage();
                pdf.addImage(imgData, 'PNG', margin, position, renderWidth, renderHeight);
                heightLeft -= (pageHeight - margin * 2);
              }
            }

            pdf.save(filename);
            pdfGenerated = true;
          } catch (canvasErr) {
            console.warn('html2canvas render failed, falling back to jsPDF autoTable:', canvasErr);
          }
        }

        // Direct jsPDF AutoTable generation (100% reliable fallback)
        if (!pdfGenerated && JsPDFClass) {
          const pdf = new JsPDFClass('p', 'mm', 'a4');

          pdf.setFont('helvetica', 'bold');
          pdf.setFontSize(16);
          pdf.setTextColor(20, 33, 61);
          pdf.text('AURELIA LUXURY HOTEL & RESTAURANT', 14, 18);

          pdf.setFont('helvetica', 'normal');
          pdf.setFontSize(8.5);
          pdf.setTextColor(100, 116, 139);
          pdf.text('5-Star Heritage Wing, Financial District, New Delhi - 110001 | Corporate Escrow Account', 14, 24);
          pdf.text('NEFT Salary Settlement Statement & Bank Transfer Schedule', 14, 29);

          pdf.setFont('helvetica', 'bold');
          pdf.setFontSize(9.5);
          pdf.setTextColor(252, 163, 17);
          pdf.text('Batch Ref: #DISB-2610 | October 2026', 135, 18);
          pdf.setTextColor(100, 116, 139);
          pdf.setFontSize(8.5);
          pdf.text(`Generated: ${new Date().toLocaleDateString('en-GB')}`, 135, 24);

          pdf.setDrawColor(20, 33, 61);
          pdf.setLineWidth(0.8);
          pdf.line(14, 33, 196, 33);

          pdf.setFillColor(248, 250, 252);
          pdf.rect(14, 36, 182, 11, 'F');
          pdf.setFontSize(8.5);
          pdf.setTextColor(15, 23, 42);
          pdf.text('Payout Cycle: Oct 2026', 18, 43);
          pdf.text('Net Disbursable: ' + ($('#ds-stat-total-net').text().trim() || 'INR 78,180').replace('₹', 'INR '), 65, 43);
          pdf.text('Disbursed: ' + ($('#ds-stat-disbursed-net').text().trim() || 'INR 43,240').replace('₹', 'INR '), 125, 43);
          pdf.text('Pending: ' + ($('#ds-stat-pending-net').text().trim() || 'INR 34,940').replace('₹', ''), 165, 43);

          const tableHeaders = [['Batch Ref', 'Beneficiary', 'Bank & Account', 'IFSC Code', 'Gross', 'Net Payout (INR)', 'Status']];
          const tableData = [];

          const $rows = $('#page-ds-tbody tr:visible').length > 0 ? $('#page-ds-tbody tr:visible') : $('#page-ds-tbody tr');
          $rows.each(function () {
            const $tr = $(this);
            const batchRef = $tr.find('td:nth-child(1)').text().trim();
            const empName = $tr.find('td:nth-child(2) .font-bold').text().trim();
            const bankAcc = $tr.find('td:nth-child(3)').text().trim();
            const ifsc = $tr.find('td:nth-child(4)').text().trim();
            const gross = $tr.find('td:nth-child(5)').text().trim();
            const netDisbursed = $tr.find('td:nth-child(7)').text().trim();
            const status = $tr.find('td:nth-child(9)').text().trim();

            tableData.push([batchRef, empName, bankAcc, ifsc, gross, netDisbursed, status]);
          });

          if (typeof pdf.autoTable === 'function') {
            pdf.autoTable({
              startY: 50,
              head: tableHeaders,
              body: tableData,
              theme: 'grid',
              headStyles: { fillColor: [20, 33, 61], textColor: [255, 255, 255], fontStyle: 'bold', fontSize: 8 },
              styles: { fontSize: 7.5, cellPadding: 2.2 },
              columnStyles: {
                0: { fontStyle: 'bold' },
                5: { halign: 'right', fontStyle: 'bold', textColor: [4, 120, 87] },
                6: { halign: 'center', fontStyle: 'bold' }
              }
            });
          }

          const finalY = (pdf.lastAutoTable && pdf.lastAutoTable.finalY) ? pdf.lastAutoTable.finalY + 16 : 220;
          pdf.setFontSize(8.5);
          pdf.setTextColor(15, 23, 42);
          pdf.line(14, finalY, 65, finalY);
          pdf.text('Shraoshi Basak (Head of HR)', 14, finalY + 5);
          pdf.line(145, finalY, 196, finalY);
          pdf.text('Piyush Barua (General Manager)', 145, finalY + 5);

          pdf.save(filename);
          pdfGenerated = true;
        }

        closeNeftDownloadModal();
        if (typeof showToast === 'function') {
          showToast('NEFT Payout PDF downloaded successfully!', 'success');
        }
      } catch (err) {
        console.error('Final download error:', err);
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
    window.performNeftDownload = performNeftDownload;

    $(document).ready(function() {
      function getPayrollApiUrl() {
        return window.AureliaNotifications
          ? window.AureliaNotifications.resolveUrl('assets/api/payroll.php')
          : '../assets/api/payroll.php';
      }

      function escapeHtmlDs(str) {
        return String(str == null ? '' : str)
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;')
          .replace(/'/g, '&#39;');
      }

      function formatInrDs(n) {
        return '₹' + Math.round(Number(n) || 0).toLocaleString('en-IN');
      }

      function updateDisburseTableFilter() {
        const st = $('#select-ds-status').val();
        const q = ($('#input-ds-search').val() || '').toLowerCase().trim();
        let visibleCount = 0;
        const totalCount = $('#page-ds-tbody tr[data-status]').length || $('#page-ds-tbody tr').length;

        $('#page-ds-tbody tr').each(function () {
          const $row = $(this);
          const rowStatus = $row.attr('data-status') || $row.data('status');
          const matchesStatus = (!rowStatus && st === 'all') || (st === 'all' || rowStatus === st);
          const matchesSearch = !q || $row.text().toLowerCase().includes(q);

          if (matchesStatus && matchesSearch) {
            $row.show();
            visibleCount++;
          } else {
            $row.hide();
          }
        });

        $('#ds-showing-count').text(`Showing ${visibleCount} of ${totalCount} Disbursement Records`);
      }

      function renderDisburseData(res) {
        if (!res || !res.success) return;
        const salaries = Array.isArray(res.salaries) ? res.salaries : (Array.isArray(res.data) ? res.data : []);
        const summary = res.disburse_summary || {};

        if (summary.cycle_month) $('#ds-stat-cycle').text(summary.cycle_month);
        if (summary.batch_ref) $('#ds-stat-batch-ref').text(`Batch Ref ${summary.batch_ref}`);
        if (summary.total_net !== undefined) $('#ds-stat-total-net').text(formatInrDs(summary.total_net));
        if (summary.disbursed_total !== undefined) $('#ds-stat-disbursed-net').text(formatInrDs(summary.disbursed_total));
        if (summary.pending_total !== undefined) $('#ds-stat-pending-net').text(formatInrDs(summary.pending_total));

        const totalCount = salaries.length;
        const disbursedCount = summary.disbursed_count !== undefined ? summary.disbursed_count : salaries.filter(s => s.disburse_status === 'disbursed').length;
        const pendingCount = summary.pending_count !== undefined ? summary.pending_count : salaries.filter(s => s.disburse_status !== 'disbursed').length;

        $('#ds-stat-total-staff').text(`${totalCount} Total Staff`);
        $('#ds-stat-processed-staff').text(`${disbursedCount} Staff Processed`);
        $('#ds-stat-pending-staff').text(`${pendingCount} Staff in Queue`);
        $('#select-ds-status option[value="all"]').text(`All Records (${totalCount})`);
        $('#select-ds-status option[value="disbursed"]').text(`Disbursed (${disbursedCount})`);
        $('#select-ds-status option[value="pending"]').text(`Pending Queue (${pendingCount})`);

        const $tbody = $('#page-ds-tbody');
        $tbody.empty();

        if (salaries.length === 0) {
          $tbody.append(`<tr><td colspan="9" class="py-8 text-center text-slate-400">No disbursement records found.</td></tr>`);
        } else {
          salaries.forEach(s => {
            const isDisbursed = String(s.disburse_status || '').toLowerCase() === 'disbursed';
            const statusAttr = isDisbursed ? 'disbursed' : 'pending';
            const netClass = isDisbursed ? 'text-emerald-600' : 'text-amber-600';
            const dateClass = isDisbursed ? 'text-slate-600' : 'text-slate-400';
            const statusPill = isDisbursed
              ? '<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Disbursed</span>'
              : '<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Pending Auth</span>';
            const actionHtml = isDisbursed
              ? `<a href="pay-slip.php?emp=${escapeHtmlDs(s.emp_code)}" class="text-[#FCA311] hover:underline font-bold text-[11px]">View Advice</a>`
              : `<button type="button" class="btn-Aurelia-primary text-[10px] py-1 px-2 btn-auth-single cursor-pointer" data-emp-code="${escapeHtmlDs(s.emp_code)}" data-id="${escapeHtmlDs(s.id)}">Authorize</button>`;

            $tbody.append(`
              <tr class="hover:bg-slate-50" data-status="${statusAttr}" data-emp-code="${escapeHtmlDs(s.emp_code)}" data-id="${escapeHtmlDs(s.id)}">
                <td class="py-3.5 px-4 font-mono font-bold text-slate-900">${escapeHtmlDs(s.batch_ref || ('PAY-2610-' + s.id))}</td>
                <td class="py-3.5 px-4">
                  <div class="flex items-center space-x-3">
                    <img src="${escapeHtmlDs(s.avatar || '../assets/img/avatar-male.png')}" alt="${escapeHtmlDs(s.emp_name)}" class="w-8 h-8 md:w-9 md:h-9 rounded-xl object-cover shadow-xs border border-white/60 dark:border-slate-700 flex-shrink-0">
                    <div>
                      <div class="font-bold text-slate-900">${escapeHtmlDs(s.emp_name)}</div>
                      <div class="text-[11px] text-slate-400 font-mono font-semibold">${escapeHtmlDs(s.emp_code)} (${escapeHtmlDs(s.department || 'Front Office')})</div>
                    </div>
                  </div>
                </td>
                <td class="py-3.5 px-4 font-medium text-slate-900">${escapeHtmlDs(s.bank_display || '-')}</td>
                <td class="py-3.5 px-4 font-mono text-slate-500">${escapeHtmlDs(s.ifsc_code || 'HDFC0000240')}</td>
                <td class="py-3.5 px-4 font-mono whitespace-nowrap text-center">
                  <div class="font-bold text-slate-900 ds-gross-val">${formatInrDs(s.gross_pay)}</div>
                  <div class="text-[10.5px] text-rose-500 font-semibold mt-0.5 tracking-tight ds-deduct-val">-${formatInrDs(s.deductions)}</div>
                </td>
                <td class="py-3.5 px-4 font-mono font-bold ${netClass} text-sm">${formatInrDs(s.net_pay)}</td>
                <td class="py-3.5 px-4 ${dateClass} font-mono">${escapeHtmlDs(isDisbursed ? (s.transfer_date || 'Processed') : 'Queued')}</td>
                <td class="py-3.5 px-4 text-center">${statusPill}</td>
                <td class="py-3.5 px-4 text-center">${actionHtml}</td>
              </tr>
            `);
          });
        }

        updateDisburseTableFilter();
      }

      function loadDisburseFromApi() {
        return $.ajax({
          url: getPayrollApiUrl(),
          method: 'GET',
          dataType: 'json',
          data: { mode: 'disburse' },
          success: function (res) {
            renderDisburseData(res);
          }
        });
      }

      $('#select-ds-status').on('change', updateDisburseTableFilter);
      $('#input-ds-search').on('input', updateDisburseTableFilter);

      $('#btn-disburse-batch').on('click', function() {
        const $btn = $(this);
        $btn.prop('disabled', true);
        $.ajax({
          url: getPayrollApiUrl(),
          method: 'POST',
          dataType: 'json',
          data: { action: 'disburse_batch' },
          success: function (res) {
            if (!res || !res.success) {
              if (typeof showToast === 'function') showToast((res && res.message) || 'Failed to authorize payroll batch.', 'error');
              return;
            }
            renderDisburseData(res);
            if (typeof window.AureliaNotifications !== 'undefined') {
              window.AureliaNotifications.push({
                title: 'Payroll Batch Authorized',
                description: 'NEFT salary disbursement batch authorized in MySQL for settlement.',
                category: 'Billing & Payments',
                module: 'Payroll Disbursement',
                recordId: 'DISB-2610',
                actionLabel: 'View Payroll',
                actionUrl: 'human-resources/disburse-salary-update.php',
                important: true
              });
            }
            if (typeof showToast === 'function') showToast(res.message || 'Batch payout authorized in MySQL!', 'success');
          },
          error: function (xhr) {
            const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Error authorizing batch payout.';
            if (typeof showToast === 'function') showToast(msg, 'error');
          },
          complete: function () {
            $btn.prop('disabled', false);
          }
        });
      });

      $(document).on('click', '.btn-auth-single', function() {
        const $btn = $(this);
        const empCode = $btn.attr('data-emp-code') || '';
        const dbId = parseInt($btn.attr('data-id') || '0', 10) || 0;
        $btn.prop('disabled', true);
        $.ajax({
          url: getPayrollApiUrl(),
          method: 'POST',
          dataType: 'json',
          data: {
            action: 'authorize_single',
            emp_code: empCode,
            id: dbId
          },
          success: function (res) {
            if (!res || !res.success) {
              if (typeof showToast === 'function') showToast((res && res.message) || 'Failed to authorize payout.', 'error');
              return;
            }
            renderDisburseData(res);
            if (typeof window.AureliaNotifications !== 'undefined') {
              window.AureliaNotifications.push({
                title: 'Employee Salary Disbursed',
                description: `Salary payout authorized in MySQL for ${empCode}.`,
                category: 'Billing & Payments',
                module: 'Payroll Disbursement',
                recordId: empCode,
                actionLabel: 'View Pay Slip',
                actionUrl: `human-resources/pay-slip.php?emp=${encodeURIComponent(empCode)}`,
                important: false
              });
            }
            if (typeof showToast === 'function') showToast(res.message || 'Payout authorized in MySQL!', 'success');
          },
          error: function (xhr) {
            const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Error authorizing salary payout.';
            if (typeof showToast === 'function') showToast(msg, 'error');
          },
          complete: function () {
            $btn.prop('disabled', false);
          }
        });
      });

      loadDisburseFromApi();
    });
  </script>
HTML;
require_once dirname(__DIR__) . '/assets/header/header.php';
require_once dirname(__DIR__) . '/assets/sidebar/sidebar.php';
?>


<!-- SUB-ACTION BAR -->
<div
  class="px-6 sm:px-8 pt-3 sm:pt-4 pb-2 sm:pb-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 relative z-10">
  <div class="flex flex-wrap items-center gap-2.5">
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
          title="Select start date">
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

<!-- MAIN VIEW CONTAINER -->
<div class="px-6 sm:px-8 pb-5 flex-1">
  <section id="section-disburse-salary-update" class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-3 gap-3 border-b border-slate-200">
      <div>
        <h2 class="text-lg font-bold text-slate-900">Salary Disbursement & Payout Batches</h2>
        <p class="text-xs text-slate-400">Execute monthly salary payouts, track bank transfer batch statuses & authorization</p>
      </div>
      <div class="flex flex-wrap items-center gap-2.5">
        <button type="button" id="btn-disburse-batch" class="btn-Aurelia-primary text-xs py-2 px-3.5 flex items-center space-x-1.5 cursor-pointer whitespace-nowrap flex-shrink-0">
          <svg class="w-4 h-4 stroke-current flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <span class="whitespace-nowrap">Authorize Batch Payout</span>
        </button>
        <button type="button" id="btn-download-neft" class="btn-Aurelia-secondary text-xs py-2 px-3.5 flex items-center space-x-1.5 cursor-pointer whitespace-nowrap flex-shrink-0" onclick="openNeftDownloadModal(event)">
          <svg class="w-4 h-4 stroke-current flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
          </svg>
          <span class="whitespace-nowrap">Download NEFT File</span>
        </button>
      </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-4">
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-slate-400 whitespace-nowrap truncate">Current Payout Cycle</span>
        <div id="ds-stat-cycle" class="text-sm sm:text-2xl font-black text-slate-900 mt-1 whitespace-nowrap truncate">October 2026</div>
        <span id="ds-stat-batch-ref" class="text-[10px] sm:text-[11px] text-slate-400 font-medium mt-1 whitespace-nowrap truncate">Batch Ref #DISB-2610</span>
      </div>
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-sky-700 whitespace-nowrap truncate">Total Net Disbursable</span>
        <div id="ds-stat-total-net" class="text-sm sm:text-2xl font-black text-sky-600 mt-1 whitespace-nowrap truncate">₹78,180</div>
        <span id="ds-stat-total-staff" class="text-[10px] sm:text-[11px] text-sky-600 font-semibold mt-1 whitespace-nowrap truncate">2 Total Staff</span>
      </div>
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-emerald-700 whitespace-nowrap truncate">Disbursed Successfully</span>
        <div id="ds-stat-disbursed-net" class="text-sm sm:text-2xl font-black text-emerald-600 mt-1 whitespace-nowrap truncate">₹43,240</div>
        <span id="ds-stat-processed-staff" class="text-[10px] sm:text-[11px] text-emerald-600 font-semibold mt-1 whitespace-nowrap truncate">1 Staff Processed</span>
      </div>
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-amber-700 whitespace-nowrap truncate">Pending Authorization</span>
        <div id="ds-stat-pending-net" class="text-sm sm:text-2xl font-black text-amber-600 mt-1 whitespace-nowrap truncate">₹34,940</div>
        <span id="ds-stat-pending-staff" class="text-[10px] sm:text-[11px] text-amber-600 font-semibold mt-1 whitespace-nowrap truncate">1 Staff in Queue</span>
      </div>
    </div>

    <div class="flex flex-col gap-3">
      <!-- Payout Status Filter Dropdown -->
      <div class="relative w-full sm:w-64">
        <select id="select-ds-status"
          style="-webkit-appearance: none !important; -moz-appearance: none !important; appearance: none !important;"
          class="Aurelia-input w-full text-xs py-2 pl-3.5 pr-10 font-semibold cursor-pointer bg-white dark:bg-slate-800 text-slate-800 dark:text-white rounded-full border border-[#E5E5E5] dark:border-slate-700 shadow-xs focus:outline-none">
          <option value="all" selected>All Records (2)</option>
          <option value="disbursed">Disbursed (1)</option>
          <option value="pending">Pending Queue (1)</option>
        </select>
        <div class="pointer-events-none absolute inset-y-0 right-3.5 flex items-center text-slate-500 dark:text-slate-400">
          <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
          </svg>
        </div>
      </div>
      <div class="relative w-full">
        <input type="text" id="input-ds-search" class="Aurelia-input w-full text-xs pl-9 font-medium" placeholder="Search batch item...">
        <svg style="display:none !important;" class="w-4 h-4 stroke-current text-slate-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
        </svg>
      </div>
    </div>

    <div class="Aurelia-card p-0 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-xs text-center">
          <thead class="bg-slate-50 text-slate-500 font-semibold text-[11px] border-b border-slate-200">
            <tr>
              <th class="py-3 px-4">Batch Ref</th>
              <th class="py-3 px-4">Employee</th>
              <th class="py-3 px-4">Bank & Account</th>
              <th class="py-3 px-4 whitespace-nowrap text-center">IFSC Code</th>
              <th class="py-3 px-4 font-bold text-slate-900 whitespace-nowrap text-center">Gross (₹)</th>
              <th class="py-3 px-4 font-bold text-emerald-600 whitespace-nowrap text-center">Net Disbursed (₹)</th>
              <th class="py-3 px-4 whitespace-nowrap text-center">Transfer Date</th>
              <th class="py-3 px-4 text-center whitespace-nowrap">Status</th>
              <th class="py-3 px-4 text-center whitespace-nowrap">Receipt</th>
            </tr>
          </thead>
          <tbody id="page-ds-tbody" class="divide-y divide-slate-100">
            <tr class="hover:bg-slate-50" data-status="disbursed">
              <td class="py-3.5 px-4 font-mono font-bold text-slate-900">PAY-2610-01</td>
              <td class="py-3.5 px-4">
                <div class="flex items-center space-x-3">
                  <img src="../assets/img/avatar-female.png" alt="Shraoshi Basak" class="w-8 h-8 md:w-9 md:h-9 rounded-xl object-cover shadow-xs border border-white/60 dark:border-slate-700 flex-shrink-0">
                  <div>
                    <div class="font-bold text-slate-900">Shraoshi Basak</div>
                    <div class="text-[11px] text-slate-400 font-mono font-semibold">EMP-2026-01 (Front Office)</div>
                  </div>
                </div>
              </td>
              <td class="py-3.5 px-4 font-medium text-slate-900">HDFC Bank ••••8814</td>
              <td class="py-3.5 px-4 font-mono text-slate-500">HDFC0000240</td>
              <td class="py-3.5 px-4 font-mono whitespace-nowrap text-center">
                <div class="font-bold text-slate-900 ds-gross-val">₹49,000</div>
                <div class="text-[10.5px] text-rose-500 font-semibold mt-0.5 tracking-tight ds-deduct-val">-₹5,760</div>
              </td>
              <td class="py-3.5 px-4 font-mono font-bold text-emerald-600 text-sm">₹43,240</td>
              <td class="py-3.5 px-4 text-slate-600 font-mono">01 Nov 2026</td>
              <td class="py-3.5 px-4 text-center"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Disbursed</span></td>
              <td class="py-3.5 px-4 text-center"><a href="pay-slip.php?emp=EMP-2026-01" class="text-[#FCA311] hover:underline font-bold text-[11px]">View Advice</a></td>
            </tr>
            <tr class="hover:bg-slate-50" data-status="pending">
              <td class="py-3.5 px-4 font-mono font-bold text-slate-900">PAY-2610-02</td>
              <td class="py-3.5 px-4">
                <div class="flex items-center space-x-3">
                  <img src="../assets/img/avatar-male.png" alt="Piyush Barua" class="w-8 h-8 md:w-9 md:h-9 rounded-xl object-cover shadow-xs border border-white/60 dark:border-slate-700 flex-shrink-0">
                  <div>
                    <div class="font-bold text-slate-900">Piyush Barua</div>
                    <div class="text-[11px] text-slate-400 font-mono font-semibold">EMP-2026-02 (Front Office)</div>
                  </div>
                </div>
              </td>
              <td class="py-3.5 px-4 font-medium text-slate-900">HDFC Bank ••••4812</td>
              <td class="py-3.5 px-4 font-mono text-slate-500">HDFC0000240</td>
              <td class="py-3.5 px-4 font-mono whitespace-nowrap text-center">
                <div class="font-bold text-slate-900 ds-gross-val">₹39,500</div>
                <div class="text-[10.5px] text-rose-500 font-semibold mt-0.5 tracking-tight ds-deduct-val">-₹4,560</div>
              </td>
              <td class="py-3.5 px-4 font-mono font-bold text-amber-600 text-sm">₹34,940</td>
              <td class="py-3.5 px-4 text-slate-400 font-mono">Queued</td>
              <td class="py-3.5 px-4 text-center"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Pending Auth</span></td>
              <td class="py-3.5 px-4 text-center"><button class="btn-Aurelia-primary text-[10px] py-1 px-2 btn-auth-single cursor-pointer">Authorize</button></td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="px-2.5 py-2 sm:p-3.5 border-t border-slate-100 flex items-center justify-between gap-1.5 sm:gap-2 text-[8.5px] sm:text-xs text-slate-400">
        <span id="ds-showing-count" class="whitespace-nowrap flex-shrink-0">Showing 2 of 2 Disbursement Records</span>
        <span class="whitespace-nowrap flex-shrink-0 text-right">Aurelia Hospitality Labor Standards 2026</span>
      </div>
    </div>

  </section>
</div>

<?php require_once dirname(__DIR__) . '/assets/footer/footer.php'; ?>