<?php
$pageTitle = 'HR Document Templates & Agreements | Aurelia Luxury Hotel & Restaurant';
$basePath = '../';
$activeNav = 'hr-doc-templates';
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

/* Universal Frosted Glass Select & Dropdowns */
    select.Aurelia-input,
    #select-money-flow-account,
    #select-trans-account {
      appearance: none !important;
      -webkit-appearance: none !important;
      -moz-appearance: none !important;
      background: rgba(255, 255, 255, 0.92) !important;
      backdrop-filter: none !important;
      -webkit-backdrop-filter: none !important;
      border: 1.5px solid rgba(255, 255, 255, 0.85) !important;
      color: #0F172A !important;
      border-radius: 9999px !important;
      padding: 6px 36px 6px 16px !important;
      box-shadow:
        inset 1px 1px 1.5px rgba(255, 255, 255, 0.95),
        0 2px 6px rgba(15, 23, 42, 0.04) !important;
      cursor: pointer;
    }

@page {
      size: A4 portrait;
      margin: 10mm 12mm;
    }

/* Print invoice area rules */
    @media print {
      body {
        background: #ffffff !important;
        margin: 0 !important;
        padding: 0 !important;
      }

      body > *:not(#print-invoice-area) {
        display: none !important;
      }

      #print-invoice-area {
        display: block !important;
        position: static !important;
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 16px !important;
        background: #ffffff !important;
        color: #0f172a !important;
        visibility: visible !important;
        page-break-after: avoid !important;
        page-break-inside: avoid !important;
        break-inside: avoid !important;
      }

      #print-invoice-area * {
        visibility: visible !important;
      }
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
  <!-- MODAL: PREVIEW HR DOCUMENT TEMPLATE                                       -->
  <!-- ========================================================================= -->
  <div id="modal-preview-hr-doc"
    class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4">
    <div
      class="Aurelia-card max-w-3xl w-full p-6 sm:p-7 space-y-4 shadow-2xl max-h-[92vh] flex flex-col rounded-3xl border border-slate-100 dark:border-slate-800">

      <!-- Modal Header -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3.5 border-b border-slate-100 dark:border-slate-800 flex-shrink-0">
        <div class="flex items-center justify-between sm:justify-start space-x-3 min-w-0 flex-1">
          <div class="flex items-center space-x-3 min-w-0 flex-1">
            <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#14213D] to-[#FCA311] flex items-center justify-center text-white shadow-md flex-shrink-0">
              <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
              </svg>
            </div>
            <div class="min-w-0 flex-1">
              <h3 id="preview-doc-title" class="text-sm sm:text-base font-bold text-slate-900 dark:text-white leading-snug">Document Title</h3>
              <p id="preview-doc-meta" class="text-[11px] sm:text-xs text-slate-400 truncate">Formal Template • Aurelia Hospitality Systems</p>
            </div>
          </div>
          <!-- Mobile Close Button (Top right on mobile, placed exactly at the cursor position) -->
          <button type="button" class="btn-close-modal sm:hidden w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 hover:text-slate-800 dark:text-slate-300 dark:hover:text-white flex items-center justify-center transition-colors text-sm font-semibold flex-shrink-0 cursor-pointer" title="Close">✕</button>
        </div>
        <div class="flex items-center justify-end space-x-2 flex-shrink-0 self-end sm:self-auto">
          <button type="button" id="btn-print-hr-doc" onclick="printHrDocumentDirectly(event)" class="btn-Aurelia-secondary text-xs py-1.5 px-3 flex items-center space-x-1.5 cursor-pointer">
            <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.32 0c.268-.07.534-.144.798-.222A2.25 2.25 0 0020.25 15.6V10.5a2.25 2.25 0 00-2.25-2.25h-12A2.25 2.25 0 003.75 10.5v5.1a2.25 2.25 0 001.792 2.178c.264.078.53.152.798.222" />
            </svg>
            <span>Print</span>
          </button>
          <button type="button" id="btn-download-hr-doc" onclick="openHrDocDownloadModal(event)" class="btn-Aurelia-primary text-xs py-1.5 px-3 flex items-center space-x-1.5 shadow-sm cursor-pointer">
            <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
            </svg>
            <span>Download</span>
          </button>
          <!-- Desktop Close Button (Visible on sm+) -->
          <button type="button" class="btn-close-modal hidden sm:flex w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 hover:text-slate-800 dark:text-slate-300 dark:hover:text-white items-center justify-center transition-colors text-sm font-semibold flex-shrink-0 cursor-pointer" title="Close">✕</button>
        </div>
      </div>

      <!-- Rendered Document Paper View -->
      <div id="printable-hr-doc" class="overflow-y-auto flex-1 p-6 bg-white text-slate-800 rounded-2xl border border-slate-200 shadow-inner font-sans text-xs leading-relaxed space-y-4">
        <!-- Letterhead Header -->
        <div class="border-b-2 border-[#14213D] pb-4 flex items-center justify-between">
          <div>
            <h1 class="text-base font-extrabold tracking-widest text-[#14213D] uppercase">Aurelia Luxury Hotel & Resorts</h1>
            <p class="text-[10px] text-slate-500 font-medium">Department of Human Resources & Corporate Governance</p>
            <p class="text-[9px] text-slate-400">Station Rd, City Center • Reg: HR-2026-HOSP-IND • hr@aureliahotel.com</p>
          </div>
          <div class="text-right">
            <span class="inline-block px-2.5 py-1 rounded bg-[#14213D] text-[#FCA311] text-[10px] font-mono font-bold" id="preview-doc-ref">REF: AUR/HR/2026/01</span>
            <p class="text-[10px] text-slate-400 mt-1">Date: October 31, 2026</p>
          </div>
        </div>

        <div id="preview-doc-body" class="space-y-3.5 text-xs text-slate-700 min-h-[140px]">
          <!-- Filled dynamically by main.js -->
        </div>

        <!-- Signature Block -->
        <div class="pt-8 grid grid-cols-2 gap-8 border-t border-slate-200 text-xs mt-6">
          <div>
            <div class="h-10 border-b border-slate-300 mb-1.5 flex items-end">
              <span class="font-serif italic text-slate-600 text-sm">Shraoshi Basak</span>
            </div>
            <p class="font-bold text-slate-900">Head of Human Resources</p>
            <p class="text-[10px] text-slate-500">Aurelia Hotel & Restaurant Operations</p>
          </div>
          <div>
            <div class="h-10 border-b border-slate-300 mb-1.5 flex items-end">
              <span class="text-[10px] text-slate-400">[Employee / Authorized Signatory]</span>
            </div>
            <p class="font-bold text-slate-900">Employee Signature & Acceptance</p>
            <p class="text-[10px] text-slate-500">Acknowledged & Accepted</p>
          </div>
        </div>
      </div>

      <div class="pt-2 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between flex-shrink-0 text-xs text-slate-400">
        <span>Verified for operational hospitality compliance • Refined Oct 2026</span>
      </div>
    </div>
  </div>

  <!-- ========================================================================= -->
  <!-- MODAL: FULLSCREEN DOCUMENT DOWNLOAD PREVIEW (MATCHING IMAGE 1 EXACTLY)    -->
  <!-- ========================================================================= -->
  <div id="modal-download-hr-doc"
    class="fixed inset-0 z-[100] bg-[#323639] hidden flex flex-col md:flex-row overflow-hidden font-sans select-none animate-fadeIn">

    <!-- LEFT: Document Canvas Viewport (White sheet on dark background) -->
    <div class="flex-1 h-full overflow-y-auto flex items-start sm:items-center justify-center p-4 sm:p-8 bg-[#323639] relative">
      <!-- White Paper Document Page -->
      <div id="download-preview-paper"
        class="bg-white text-slate-900 w-full max-w-[650px] shadow-2xl rounded-sm p-8 sm:p-10 font-sans text-xs leading-relaxed space-y-4 border border-black/10 transition-transform my-auto">
        <!-- Populated live with printable-hr-doc HTML -->
      </div>
    </div>

    <!-- RIGHT: Controls Sidebar (Matching Image 1, without system dialogue & preview links) -->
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

      <!-- Bottom Controls: ONLY Cancel and Download (Image 3 style) -->
      <div class="pt-6 border-t border-[#3c4043] flex items-center justify-end space-x-3">
        <!-- Cancel button: pill with cyan/blue outline -->
        <button type="button" onclick="closeHrDocDownloadModal()"
          class="h-9 px-6 rounded-full border border-[#8ab4f8] hover:bg-[#8ab4f8]/10 text-[#8ab4f8] text-xs font-semibold tracking-wide transition-colors cursor-pointer">
          Cancel
        </button>
        <!-- Download button: solid baby-blue pill with dark navy text -->
        <button type="button" id="btn-confirm-doc-download" onclick="performDirectPdfDownload()"
          class="h-9 px-6 rounded-full bg-[#8ab4f8] hover:bg-[#a8c7fa] active:bg-[#7baaf7] text-[#041e49] text-xs font-bold tracking-wide transition-colors shadow-md flex items-center space-x-1.5 cursor-pointer">
          <span>Download</span>
        </button>
      </div>
    </div>
  </div>
HTML;
$pageScripts = <<<'HTML'
<script>
let isHrDocPrinting = false;
    function printHrDocumentDirectly(e) {
      if (e) {
        if (typeof e.preventDefault === 'function') e.preventDefault();
        if (typeof e.stopImmediatePropagation === 'function') e.stopImmediatePropagation();
        if (typeof e.stopPropagation === 'function') e.stopPropagation();
      }
      if (isHrDocPrinting) return false;
      const activeDoc = window.currentPreviewHrDoc;
      if (activeDoc && activeDoc.filePath && String(activeDoc.format || '').toUpperCase() === 'PDF') {
        const fileUrl = window.AureliaNotifications
          ? window.AureliaNotifications.resolveUrl(activeDoc.filePath)
          : ('../' + activeDoc.filePath);
        window.open(fileUrl, '_blank', 'noopener');
        return false;
      }
      isHrDocPrinting = true;
      try {
        const $printDoc = $('#printable-hr-doc');
      const printDoc = $printDoc[0];
        if (!printDoc) {
          window.print();
          setTimeout(function() { isHrDocPrinting = false; }, 800);
          return;
        }
        let $printArea = $('#print-invoice-area');
        if (!$printArea.length) {
          $printArea = $('<div>', { id: 'print-invoice-area', class: 'hidden' }).appendTo('body');
        }
        $printArea.html('<div style="background:#ffffff; color:#0f172a; padding: 24px; font-family: -apple-system, BlinkMacSystemFont, sans-serif; font-size: 12px; line-height: 1.6;">' + printDoc.innerHTML + '</div>');
        $printArea.removeClass('hidden');

        window.print();

        setTimeout(function() {
          $printArea.addClass('hidden');
          $printArea.html('');
          isHrDocPrinting = false;
        }, 1000);
      } catch (err) {
        isHrDocPrinting = false;
      }
    }
    window.printHrDocumentDirectly = printHrDocumentDirectly;

    function openHrDocDownloadModal(e) {
      if (e && typeof e.preventDefault === 'function') e.preventDefault();
      const activeDoc = window.currentPreviewHrDoc;
      if (activeDoc && activeDoc.filePath) {
        const fileUrl = window.AureliaNotifications
          ? window.AureliaNotifications.resolveUrl(activeDoc.filePath)
          : ('../' + activeDoc.filePath);
        const ext = String(activeDoc.format || 'PDF').toLowerCase() === 'docx' ? 'docx' : 'pdf';
        const rawName = (activeDoc.title && String(activeDoc.title).trim()) || `${activeDoc.empName || 'Template'}.${ext}`;
        const a = document.createElement('a');
        a.href = fileUrl;
        a.download = rawName;
        document.body.appendChild(a);
        a.click();
        a.remove();
        if (typeof showToast === 'function') {
          showToast('Template downloaded successfully!', 'success');
        }
        return;
      }
      const $modal = $('#modal-download-hr-doc');
      const modal = $modal[0];
      const $printDoc = $('#printable-hr-doc');
      const printDoc = $printDoc[0];
      const $paper = $('#download-preview-paper');
        const paper = $paper[0];
      if (paper && printDoc) {
        paper.innerHTML = printDoc.innerHTML;
      }
      if (modal) {
        $modal.removeClass('hidden').addClass('flex');
      }
    }
    window.openHrDocDownloadModal = openHrDocDownloadModal;

    function closeHrDocDownloadModal() {
      const $modal = $('#modal-download-hr-doc');
      const modal = $modal[0];
      if (modal) {
        $modal.addClass('hidden').removeClass('flex');
      }
    }
    window.closeHrDocDownloadModal = closeHrDocDownloadModal;

    async function performDirectPdfDownload() {
      const $btn = $('#btn-confirm-doc-download');
      const btn = $btn[0];
      let originalBtnHtml = '';
      if (btn) {
        originalBtnHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = `<svg class="w-4 h-4 animate-spin stroke-current mr-1.5 inline" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg><span>Downloading...</span>`;
      }

      try {
        const $printDoc = $('#printable-hr-doc');
      const printDoc = $printDoc[0];
        if (!printDoc) {
          if (typeof showToast === 'function') showToast('No document content found to download', 'error');
          return;
        }

        const titleText = (($.trim($('#preview-doc-title').text()) || 'HR_Document'));
        const safeTitle = titleText.replace(/[^a-zA-Z0-9_-]/g, '_');
        const filename = `Aurelia_${safeTitle || 'Document'}.pdf`;

        if (window.html2canvas && window.jspdf) {
          const $clone = $printDoc.clone();
          const clone = $clone[0];
          clone.style.width = '794px';
          clone.style.maxWidth = '794px';
          clone.style.maxHeight = 'none';
          clone.style.overflow = 'visible';
          clone.style.padding = '32px';
          clone.style.background = '#ffffff';
          clone.style.color = '#0f172a';
          clone.style.position = 'fixed';
          clone.style.top = '-99999px';
          clone.style.left = '-99999px';
          $('body').append($clone);

          const canvas = await html2canvas(clone, {
            scale: 2,
            useCORS: true,
            allowTaint: true,
            logging: false,
            backgroundColor: '#ffffff'
          });
          $clone.remove();

          const { jsPDF } = window.jspdf;
          const pdf = new jsPDF('p', 'mm', 'a4');
          const pageWidth = pdf.internal.pageSize.getWidth();
          const pageHeight = pdf.internal.pageSize.getHeight();

          const margin = 10;
          const renderWidth = pageWidth - (margin * 2);
          const renderHeight = (canvas.height * renderWidth) / canvas.width;

          const imgData = canvas.toDataURL('image/png');
          pdf.addImage(imgData, 'PNG', margin, margin, renderWidth, Math.min(renderHeight, pageHeight - (margin * 2)));
          pdf.save(filename);

          closeHrDocDownloadModal();
          if (typeof showToast === 'function') {
            showToast('Document downloaded successfully!', 'success');
          }
        } else {
          const htmlContent = `<!DOCTYPE html><html><head><meta charset="UTF-8"><title>${titleText}</title><style>body{font-family:-apple-system,BlinkMacSystemFont,sans-serif;padding:32px;color:#0f172a;max-width:800px;margin:0 auto;}
  /* Global Table Left Alignment: All Table Headings, Details and Content Left-aligned */
  table,
  table thead,
  table tbody,
  table tfoot,
  table tr,
  table th,
  table td,
  table thead th,
  table tbody td,
  table tfoot td,
  .Aurelia-table-header th,
  .Aurelia-table-header td {
    text-align: left !important;
  }

  table tbody td:not(.whitespace-nowrap),
  table tfoot td:not(.whitespace-nowrap),
  table td:not(.whitespace-nowrap),
  .Aurelia-table-header td:not(.whitespace-nowrap) {
    white-space: normal;
    word-break: break-word;
  }

  table td.whitespace-nowrap,
  table th.whitespace-nowrap,
  .whitespace-nowrap {
    white-space: nowrap !important;
  }

  /* Default table headers and cell text left-aligned */
  table th,
  table td,
  table th p,
  table td p,
  table th span:not([class*="justify-center"]):not([class*="rounded"]):not([class*="badge"]):not([class*="w-"]),
  table td span:not([class*="justify-center"]):not([class*="rounded"]):not([class*="badge"]):not([class*="w-"]),
  table th div:not([class*="justify-center"]):not([class*="rounded"]):not([class*="w-"]),
  table td div:not([class*="justify-center"]):not([class*="rounded"]):not([class*="w-"]) {
    text-align: left !important;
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

  table th .flex-col,
  table td .flex-col {
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-start !important;
    text-align: left !important;
  }

  table th .flex-col > *,
  table td .flex-col > * {
    text-align: left !important;
  }

  /* CRITICAL FIX: Retain internal centering for Avatars, Food Tiles, Dietary marks, Badges and Buttons */
  table th .justify-center,
  table td .justify-center,
  table th [class*="justify-center"],
  table td [class*="justify-center"],
  table th .items-center.justify-center,
  table td .items-center.justify-center,
  table td [class*="rounded-full"][class*="w-"],
  table td [class*="rounded-xl"][class*="w-"],
  table td [class*="rounded-2xl"][class*="w-"],
  table td [class*="rounded-lg"][class*="w-"],
  table td [class*="rounded-md"][class*="w-"],
  table td [class*="rounded-"][class*="h-"],
  table td [title="Vegetarian"],
  table td [title="Non-Vegetarian"],
  table td [aria-label="Vegetarian"],
  table td [aria-label="Non-Vegetarian"],
  table td button[class*="rounded"],
  table td a[class*="rounded"] {
    display: inline-flex !important;
    justify-content: center !important;
    align-items: center !important;
    text-align: center !important;
  }

  table td [class*="badge"],
  table td span[class*="rounded-full"] {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    text-align: center !important;
  }

  /* Internal text, spans and SVG inside avatars, tiles, dietary badges and action buttons */
  table th .justify-center *,
  table td .justify-center *,
  table th [class*="justify-center"] *,
  table td [class*="justify-center"] *,
  table td [class*="rounded-full"][class*="w-"] *,
  table td [class*="rounded-xl"][class*="w-"] *,
  table td [class*="rounded-2xl"][class*="w-"] *,
  table td [class*="rounded-lg"][class*="w-"] *,
  table td [class*="rounded-md"][class*="w-"] *,
  table td [class*="rounded-"][class*="h-"] *,
  table td [title="Vegetarian"] *,
  table td [title="Non-Vegetarian"] *,
  table td [aria-label="Vegetarian"] *,
  table td [aria-label="Non-Vegetarian"] *,
  table td [class*="badge"] *,
  table td span[class*="rounded-full"] *,
  table td button[class*="rounded"] * {
    text-align: center !important;
  }

  /* Food Tile emoji specifically */
  table td [class*="rounded-xl"][class*="w-"] > span,
  table td [class*="rounded-2xl"][class*="w-"] > span {
    display: inline-block !important;
    text-align: center !important;
    line-height: 1 !important;
  }

  /* Form inputs and select boxes */
  table th select,
  table td select,
  table th input:not([type="checkbox"]):not([type="radio"]):not(.bill-item-qty-input),
  table td input:not([type="checkbox"]):not([type="radio"]):not(.bill-item-qty-input) {
    text-align: left !important;
    text-align-last: left !important;
    margin-left: 0 !important;
    margin-right: auto !important;
  }

  table td .bill-item-qty-input {
    text-align: center !important;
  }

  table th img,
  table th svg,
  table td img,
  table td svg {
    vertical-align: middle !important;
  }

    /* ========================================================================= */
    /* APPEARANCE & THEME DYNAMIC SYSTEM                                         */
    /* ========================================================================= */
    #mobile-drawer,
    .mobile-sidebar-drawer,
    #app-mobile-header {
      background-color: var(--aurelia-sidebar-bg, #494D5F) !important;
    }

    .aurelia-theme-swatch.active-swatch {
      box-shadow: 0 0 0 2.5px #161922, 0 0 0 5px #a855f7 !important;
      transform: scale(1.08) !important;
    }

    .aurelia-theme-swatch:hover {
      transform: scale(1.12);
      transition: transform 0.15s cubic-bezier(0.4, 0, 0.2, 1);
    }

    #app-sidebar.sidebar-light-mode .sidebar-label,
    #app-sidebar.sidebar-light-mode #sidebar-brand-title h2,
    #app-sidebar.sidebar-light-mode .sidebar-section-header,
    #app-sidebar.sidebar-light-mode .Aurelia-nav-item:not(.active),
    #app-sidebar.sidebar-light-mode .aurelia-nav-item:not(.active),
    #app-sidebar.sidebar-light-mode .finset-nav-item:not(.active),
    #app-sidebar.sidebar-light-mode .hr-sub-item:not(.active),
    #app-sidebar.sidebar-light-mode .dept-sub-item:not(.active),
    #app-sidebar.sidebar-light-mode #btn-sidebar-help,
    #app-sidebar.sidebar-light-mode #btn-sidebar-logout {
      color: #1e293b !important;
    }

    #app-sidebar.sidebar-light-mode svg:not(.active svg):not(#btn-sidebar-collapse svg) {
      color: #475569 !important;
    }

    #app-sidebar.sidebar-light-mode .sidebar-section-divider {
      border-color: rgba(0, 0, 0, 0.08) !important;
    }

    </style></head><body>${printDoc.innerHTML}</body></html>`;
          const blob = new Blob([htmlContent], { type: 'text/html;charset=utf-8;' });
          const url = URL.createObjectURL(blob);
          const $a = $('<a>', { href: url, download: `${filename}.html` }).appendTo('body');
          $a[0].click();
          $a.remove();
          URL.revokeObjectURL(url);
          closeHrDocDownloadModal();
          if (typeof showToast === 'function') {
            showToast('Document downloaded successfully!', 'success');
          }
        }
      } catch (err) {
        console.error('Error generating PDF download:', err);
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
    window.performDirectPdfDownload = performDirectPdfDownload;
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
  <!-- 8. HR DOCUMENT TEMPLATES SECTION (STANDALONE PAGE)            -->
  <!-- ============================================================= -->
  <section id="section-hr-documents" class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
      <div>
        <h2 class="text-lg font-bold text-slate-900 dark:text-white">HR Document Templates & Contracts</h2>
        <p class="text-xs text-slate-400">Standardized official hotel agreements, employment contracts, code of conduct & policies</p>
      </div>
      <div class="flex items-center space-x-2.5">
        <input type="file" id="hr-device-template-file-input" class="hidden" accept=".pdf,.docx,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document">
        <button type="button" id="btn-create-custom-template" class="btn-Aurelia-primary text-xs py-2 px-4 flex items-center space-x-1.5 shadow-sm cursor-pointer">
          <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
          </svg>
          <span>Upload Template</span>
        </button>
      </div>
    </div>

    <!-- Upload / Add Document Template Form (Uniform Slate Grey Card) -->
    <div id="card-add-hr-doc-form" class="p-6 relative overflow-hidden rounded-2xl shadow-xl transition-all"
      style="background: linear-gradient(135deg, #959BAE 0%, #888FA3 55%, #787F94 100%) !important; border: 1px solid rgba(255, 255, 255, 0.28) !important; box-shadow: 0 12px 30px -6px rgba(20, 25, 40, 0.2) !important;">

      <!-- Foreground Content Layer -->
      <div class="relative z-10">
        <div class="flex items-center justify-between pb-3.5 mb-4 border-b border-slate-300/60 dark:border-white/20">
          <div class="flex items-start space-x-2.5 min-w-0 flex-1">
            <div class="w-8 h-8 min-w-[32px] min-h-[32px] max-w-[32px] max-h-[32px] rounded-full bg-[#494D5F] text-[#FCA311] flex items-center justify-center font-bold text-xs shadow-xs flex-shrink-0 aspect-square mt-0.5">
              <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
              </svg>
            </div>
            <div class="min-w-0 flex-1">
              <h3 class="text-sm sm:text-base font-bold text-slate-900 tracking-tight leading-tight">Upload Document Template</h3>
              <p class="text-[11px] sm:text-xs text-slate-700 font-medium mt-0.5 leading-snug">Add contract agreements, policies &amp; official hotel notice templates</p>
            </div>
          </div>

          <!-- Top Right Pill Badge (Hidden on mobile so text stretches cleanly, visible on sm+) -->
          <span class="hidden sm:inline-flex px-4 py-1.5 rounded-full text-xs font-bold tracking-widest text-white border border-white/40 items-center space-x-2 shadow-sm transition-all flex-shrink-0"
            style="background: linear-gradient(135deg, rgba(255, 255, 255, 0.32) 0%, #686E82 40%, #565C70 100%); box-shadow: inset 0 1px 1.5px rgba(255, 255, 255, 0.7), 0 3px 8px -2px rgba(60, 65, 80, 0.3);">
            <span class="w-2 h-2 rounded-full bg-[#FCA311] shadow-xs"></span>
            <span>AURELIA HR</span>
          </span>
        </div>

        <form id="form-upload-hr-doc" class="space-y-4">
          <!-- Grid Row 1: HR Name & Department -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="space-y-1.5">
              <label for="hr-doc-input-title" class="block text-xs font-bold text-slate-900">
                HR Name <span class="text-[#FCA311]">*</span>
              </label>
              <!-- Integrated input bar with little + sign at the front (matching reference) -->
              <div class="relative flex items-center w-full rounded-xl bg-white border border-white/60 shadow-sm focus-within:ring-2 focus-within:ring-[#FCA311] focus-within:border-transparent transition-all">
                <!-- Little + sign at the front for adding image -->
                <label for="hr-doc-input-avatar" title="Add Profile Picture / Logo"
                  class="pl-3.5 pr-1.5 py-2.5 flex items-center justify-center cursor-pointer text-slate-400 hover:text-[#FCA311] transition-colors flex-shrink-0 group">
                  <input type="file" id="hr-doc-input-avatar" accept="image/*" class="hidden">
                  <div id="hr-avatar-preview-box" class="flex items-center justify-center w-5 h-5">
                    <svg class="w-4 h-4 stroke-current stroke-[2.2] transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                  </div>
                </label>

                <!-- Name Input Field -->
                <input type="text" id="hr-doc-input-title" required
                  class="w-full text-xs py-2.5 pr-3.5 pl-1.5 font-medium bg-transparent text-slate-900 placeholder:text-slate-400 focus:outline-none border-0"
                  placeholder="e.g. Piyush Barua">
              </div>
            </div>

            <div class="space-y-1.5">
              <label for="hr-doc-input-dept" class="block text-xs font-bold text-slate-900">
                Department <span class="text-[#FCA311]">*</span>
              </label>
              <div class="relative">
                <select id="hr-doc-input-dept" required
                  style="-webkit-appearance: none !important; -moz-appearance: none !important; appearance: none !important;"
                  class="w-full text-xs py-2.5 pl-3.5 pr-10 font-semibold rounded-xl bg-white text-slate-900 border border-white/60 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#FCA311] cursor-pointer">
                  <option value="" disabled selected>Select Department</option>
                  <option value="Front Desk" data-code="FD">Front Desk (FD)</option>
                  <option value="Housekeeping" data-code="HK">Housekeeping (HK)</option>
                  <option value="Food & Beverage" data-code="FB">Food & Beverage (FB)</option>
                  <option value="Human Resources" data-code="HR">Human Resources (HR)</option>
                  <option value="Accounts & Finance" data-code="AC">Accounts & Finance (AC)</option>
                  <option value="Management" data-code="MG">Management (MG)</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-slate-600">
                  <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                  </svg>
                </div>
              </div>
            </div>
          </div>

          <!-- Grid Row 2: File & Verification Status -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="space-y-1.5">
              <label for="hr-doc-input-file" class="block text-xs font-bold text-slate-900">
                Upload Document File (PDF or DOCX) <span class="text-[#FCA311]">*</span>
              </label>
              <input type="file" id="hr-doc-input-file" required accept=".pdf,.docx,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                class="w-full text-xs py-2 px-3 rounded-xl bg-white text-slate-900 border border-white/60 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#FCA311] file:mr-3 file:py-1 file:px-3.5 file:rounded-full file:border-0 file:text-[11px] file:font-bold file:bg-[#14213D] file:text-[#FCA311] file:cursor-pointer cursor-pointer">
            </div>

            <div class="space-y-1.5">
              <label for="hr-doc-input-verify" class="block text-xs font-bold text-slate-900">
                Verification Status <span class="text-[#FCA311]">*</span>
              </label>
              <div class="relative">
                <select id="hr-doc-input-verify" required
                  style="-webkit-appearance: none !important; -moz-appearance: none !important; appearance: none !important;"
                  class="w-full text-xs py-2.5 pl-3.5 pr-10 font-semibold rounded-xl bg-white text-slate-900 border border-white/60 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#FCA311] cursor-pointer">
                  <option value="Verified" selected>Verified</option>
                  <option value="Pending">Pending Verification</option>
                  <option value="Rejected">Rejected</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-slate-600">
                  <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                  </svg>
                </div>
              </div>
            </div>
          </div>

          <!-- Submit Button -->
          <div class="pt-2 flex justify-center">
            <button type="submit" id="btn-submit-hr-doc"
              class="btn-Aurelia-primary text-xs py-2.5 px-10 font-bold flex items-center justify-center space-x-2 shadow-md hover:scale-[1.02] active:scale-[0.98] transition-all cursor-pointer">
              <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
              </svg>
              <span>Submit</span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Filter Dropdown (Search Bar Removed as requested) -->
    <div class="flex items-center justify-between gap-3">
      <!-- Department Filter Dropdown -->
      <div class="relative w-full sm:w-64">
        <select id="select-hr-doc-category"
          style="-webkit-appearance: none !important; -moz-appearance: none !important; appearance: none !important;"
          class="Aurelia-input w-full text-xs py-2 pl-3.5 pr-10 font-semibold cursor-pointer bg-white dark:bg-slate-800 text-slate-800 dark:text-white rounded-full border border-[#E5E5E5] dark:border-slate-700 shadow-xs focus:outline-none">
          <option value="all">All Departments</option>
          <option value="Front Desk">Front Desk</option>
          <option value="Housekeeping">Housekeeping</option>
          <option value="Food & Beverage">Food & Beverage</option>
          <option value="Human Resources">Human Resources</option>
          <option value="Accounts & Finance">Accounts & Finance</option>
          <option value="Management">Management</option>
          <option value="Template">Template</option>
        </select>
        <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-slate-500 dark:text-slate-400">
          <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
          </svg>
        </div>
      </div>
    </div>

    <!-- Document Templates Table Card -->
    <div class="Aurelia-card p-0 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-xs text-center">
          <thead class="bg-slate-50 dark:bg-slate-800 text-slate-500 font-semibold text-[11px] border-b border-slate-200 dark:border-slate-700">
            <tr>
              <th class="py-3.5 px-4 font-bold text-slate-700 dark:text-slate-300">HR ID</th>
              <th class="py-3.5 px-4 font-bold text-slate-700 dark:text-slate-300">HR Name</th>
              <th class="py-3.5 px-4 font-bold text-slate-700 dark:text-slate-300">Department</th>
              <th class="py-3.5 px-4 font-bold text-slate-700 dark:text-slate-300">Format</th>
              <th class="py-3.5 px-4 font-bold text-slate-700 dark:text-slate-300">Verification</th>
              <th class="py-3.5 px-4 font-bold text-slate-700 dark:text-slate-300 text-center">Action</th>
            </tr>
          </thead>
          <tbody id="hr-templates-tbody" class="divide-y divide-slate-100 dark:divide-slate-800">
            <!-- Rendered row-wise by main.js (Top 4 rows) -->
          </tbody>
        </table>
      </div>

      <!-- See More Option at the bottom of the 4 rows (Redirects to HR employee list page) -->
      <div id="hr-templates-see-more-wrap" class="p-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-800/40 flex items-center justify-center">
        <a href="hr-employee-list.php" id="btn-see-more-hr-docs"
          class="btn-Aurelia-primary inline-flex items-center space-x-2 py-2 px-6 text-xs font-bold shadow-md hover:scale-[1.02] active:scale-[0.98] transition-all cursor-pointer">
          <span>See More</span>
          <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
          </svg>
        </a>
      </div>

      <div id="hr-templates-empty" class="p-10 text-center text-xs text-slate-400 hidden">
        No document templates found matching your search.
      </div>

      <div class="px-2.5 py-2 sm:p-3.5 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-1.5 sm:gap-2 text-[8.5px] sm:text-xs text-slate-400">
        <span id="hr-templates-count-label" class="whitespace-nowrap flex-shrink-0">Showing top 4 of 12 templates</span>
      </div>
    </div>
  </section>

</div>

<?php require_once dirname(__DIR__) . '/assets/footer/footer.php'; ?>