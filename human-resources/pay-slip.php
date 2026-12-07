<?php
$pageTitle = 'Employee Pay Slip & Salary Advice | Aurelia Luxury Hotel & Restaurant';
$basePath = '../';
$activeNav = 'pay-slip';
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
  <!-- MODAL: FULLSCREEN PAY SLIP DOWNLOAD PREVIEW (MATCHING IMAGE 1 EXACTLY)    -->
  <!-- ========================================================================= -->
  <div id="modal-download-pay-slip"
    class="fixed inset-0 z-[100] bg-[#323639] hidden flex flex-col md:flex-row overflow-hidden font-sans select-none animate-fadeIn">

    <!-- LEFT: Document Canvas Viewport (White sheet on dark background) -->
    <div class="flex-1 h-full overflow-y-auto flex items-start sm:items-center justify-center p-4 sm:p-8 bg-[#323639] relative">
      <!-- White Paper Document Page -->
      <div id="payslip-download-preview-paper"
        class="bg-white text-slate-900 w-full max-w-[780px] shadow-2xl rounded-sm p-8 sm:p-10 font-sans text-xs leading-relaxed space-y-5 border border-black/10 transition-transform my-auto">
        <!-- Populated live with printable-pay-slip HTML -->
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
        <button type="button" onclick="closePaySlipDownloadModal()"
          class="h-9 px-6 rounded-full border border-[#8ab4f8] hover:bg-[#8ab4f8]/10 text-[#8ab4f8] text-xs font-semibold tracking-wide transition-colors cursor-pointer">
          Cancel
        </button>
        <!-- Download button: solid baby-blue pill with dark navy text -->
        <button type="button" id="btn-confirm-payslip-download" onclick="performPaySlipPdfDownload()"
          class="h-9 px-6 rounded-full bg-[#8ab4f8] hover:bg-[#a8c7fa] active:bg-[#7baaf7] text-[#041e49] text-xs font-bold tracking-wide transition-colors shadow-md flex items-center space-x-1.5 cursor-pointer">
          <span>Download</span>
        </button>
      </div>
    </div>
  </div>
HTML;
$pageScripts = <<<'HTML'
<script>
const staffSlips = {
      'shraoshi': {
        name: 'Shraoshi Basak',
        id: 'EMP-2026-01',
        role: 'Front Desk Supervisor',
        dept: 'Front Office',
        bank: 'HDFC Bank ••••8814',
        ifsc: 'HDFC0000240',
        uan: '100928419283',
        days: '31 / 31 Days',
        basic: '₹48,000.00',
        medical: '₹1,000.00',
        gross: '₹49,000.00',
        epf: '-₹5,760.00',
        words: 'Rupees Forty-Three Thousand Two Hundred Forty Only',
        net: '₹43,240.00'
      },
      'piyush': {
        name: 'Piyush Barua',
        id: 'EMP-2026-02',
        role: 'Senior Concierge',
        dept: 'Front Office',
        bank: 'HDFC Bank ••••4812',
        ifsc: 'HDFC0000240',
        uan: '100912487192',
        days: '31 / 31 Days',
        basic: '₹38,000.00',
        medical: '₹1,500.00',
        gross: '₹39,500.00',
        epf: '-₹4,560.00',
        words: 'Rupees Thirty-Four Thousand Nine Hundred Forty Only',
        net: '₹34,940.00'
      }
    };

    function getPayrollApiUrl() {
      return window.AureliaNotifications
        ? window.AureliaNotifications.resolveUrl('assets/api/payroll.php')
        : '../assets/api/payroll.php';
    }

    function escapeHtmlPs(str) {
      return String(str == null ? '' : str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
    }

    function formatInrDecPs(n) {
      const val = Number(n) || 0;
      return '₹' + val.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    let staffSlipsList = [];
    function resolveSlipRecord(key) {
      if (!staffSlipsList.length) {
        return staffSlips[key] || staffSlips['shraoshi'];
      }
      const clean = String(key || '').toLowerCase().trim();
      const matched = staffSlipsList.find(s =>
        s.id.toLowerCase() === clean ||
        s.name.toLowerCase().includes(clean)
      );
      return matched || staffSlipsList[0];
    }

    function updatePaySlipUI(key) {
      const data = resolveSlipRecord(key);
      if (!data) return;

      $('#slip-name').text(data.name);
      $('#slip-id').text(data.id);
      $('#slip-role').text(data.role);
      $('#slip-dept').text(data.dept);
      $('#slip-bank').text(data.bank);
      $('#slip-ifsc').text(data.ifsc);
      $('#slip-uan').text(data.uan);
      $('#slip-days').text(data.days);

      $('#slip-basic').text(data.basic);
      $('#slip-medical').text(data.medical);
      $('#slip-epf').text(data.epf);
      $('#slip-gross').text(data.gross);

      $('#slip-words').text('Amount in words: ' + data.words);
      $('#slip-net').text(data.net);
    }

    let isPaySlipPrinting = false;
    function printPaySlipDirectly(e) {
      if (e) {
        if (typeof e.preventDefault === 'function') e.preventDefault();
        if (typeof e.stopImmediatePropagation === 'function') e.stopImmediatePropagation();
        if (typeof e.stopPropagation === 'function') e.stopPropagation();
      }
      if (isPaySlipPrinting) return false;
      isPaySlipPrinting = true;
      try {
        const $printDoc = $('#printable-pay-slip');
      const printDoc = $printDoc[0];
        if (!printDoc) {
          window.print();
          setTimeout(function () { isPaySlipPrinting = false; }, 800);
          return;
        }
        let $printArea = $('#print-invoice-area');
        if (!$printArea.length) {
          $printArea = $('<div>', { id: 'print-invoice-area', class: 'hidden' }).appendTo('body');
        }
        $printArea.html('<div style="background:#ffffff; color:#0f172a; padding: 20px; font-family: -apple-system, BlinkMacSystemFont, sans-serif;">' + printDoc.innerHTML + '</div>');
        $printArea.removeClass('hidden');

        window.print();

        setTimeout(function () {
          $printArea.addClass('hidden');
          $printArea.html('');
          isPaySlipPrinting = false;
        }, 1000);
      } catch (err) {
        isPaySlipPrinting = false;
      }
    }
    window.printPaySlipDirectly = printPaySlipDirectly;

    function openPaySlipDownloadModal(e) {
      if (e && typeof e.preventDefault === 'function') e.preventDefault();
      const $modal = $('#modal-download-pay-slip');
      const modal = $modal[0];
      const $printDoc = $('#printable-pay-slip');
      const printDoc = $printDoc[0];
      const $paper = $('#payslip-download-preview-paper');
        const paper = $paper[0];
      if (paper && printDoc) {
        paper.innerHTML = printDoc.innerHTML;
      }
      if (modal) {
        $modal.removeClass('hidden').addClass('flex');
      }
    }
    window.openPaySlipDownloadModal = openPaySlipDownloadModal;

    function closePaySlipDownloadModal() {
      const $modal = $('#modal-download-pay-slip');
      const modal = $modal[0];
      if (modal) {
        $modal.addClass('hidden').removeClass('flex');
      }
    }
    window.closePaySlipDownloadModal = closePaySlipDownloadModal;

    async function performPaySlipPdfDownload() {
      const $btn = $('#btn-confirm-payslip-download');
      const btn = $btn[0];
      let originalBtnHtml = '';
      if (btn) {
        originalBtnHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = `<svg class="w-4 h-4 animate-spin stroke-current mr-1.5 inline" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg><span>Downloading...</span>`;
      }

      try {
        const $printDoc = $('#printable-pay-slip');
      const printDoc = $printDoc[0];
        if (!printDoc) {
          if (typeof showToast === 'function') showToast('No pay slip found to download', 'error');
          return;
        }

        const empName = ($('#slip-name').text() || 'Employee').trim().replace(/[^a-zA-Z0-9_-]/g, '_');
        const empId = ($('#slip-id').text() || 'AUR').trim().replace(/[^a-zA-Z0-9_-]/g, '_');
        const cycle = ($('#select-slip-cycle').val() || 'October_2026').trim().replace(/[^a-zA-Z0-9_-]/g, '_');
        const filename = `Aurelia_PaySlip_${empId}_${empName}_${cycle}.pdf`;

        if (window.html2canvas && window.jspdf) {
          if (document.fonts && document.fonts.ready) {
            try { await document.fonts.ready; } catch (e) {}
          }

          const $clone = $(printDoc).clone().removeClass('Aurelia-card aurelia-card');
          const clone = $clone[0];
          clone.style.width = '820px';
          clone.style.maxWidth = '820px';
          clone.style.minHeight = '1170px';
          clone.style.height = '1170px';
          clone.style.boxSizing = 'border-box';
          clone.style.display = 'flex';
          clone.style.flexDirection = 'column';
          clone.style.justifyContent = 'space-between';
          clone.style.padding = '40px 36px';
          clone.style.margin = '0';
          clone.style.background = '#ffffff';
          clone.style.backgroundColor = '#ffffff';
          clone.style.color = '#0f172a';
          clone.style.borderRadius = '16px';
          clone.style.border = '1.5px solid #cbd5e1';
          clone.style.boxShadow = 'none';
          clone.style.filter = 'none';
          clone.style.backdropFilter = 'none';
          clone.style.webkitBackdropFilter = 'none';
          clone.style.position = 'fixed';
          clone.style.top = '0';
          clone.style.left = '0';
          clone.style.zIndex = '-9999';

          // Enhance internal row spacing for full-page A4 elegance
          $clone.find('.space-y-2 > div').each(function () {
            const el = this;
            el.style.paddingTop = '7px';
            el.style.paddingBottom = '7px';
          });
          $clone.find('.grid-cols-2.sm\\:grid-cols-4 > div').each(function () {
            const el = this;
            el.style.paddingTop = '3px';
            el.style.paddingBottom = '3px';
          });

          $('body').append($clone);

          const canvas = await html2canvas(clone, {
            scale: 2.5,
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

          const renderWidth = 194;
          const renderHeight = (canvas.height * renderWidth) / canvas.width;

          // Fill the full page with clean, even 8-10mm margins all around (no huge empty top or bottom gap)
          const leftMargin = (pageWidth - renderWidth) / 2;
          const topMargin = Math.max(8, (pageHeight - renderHeight) / 2);

          const imgData = canvas.toDataURL('image/png', 1.0);
          pdf.addImage(imgData, 'PNG', leftMargin, topMargin, renderWidth, renderHeight);
          pdf.save(filename);

          closePaySlipDownloadModal();
          if (typeof showToast === 'function') {
            showToast(`Pay slip for ${$('#slip-name').text()} downloaded successfully!`, 'success');
          }
        } else {
          // Fallback if CDN unavailable
          const htmlContent = `<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Pay Slip - ${empName}</title><style>body{font-family:-apple-system,BlinkMacSystemFont,sans-serif;padding:32px;color:#0f172a;max-width:800px;margin:0 auto;}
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
          closePaySlipDownloadModal();
          if (typeof showToast === 'function') {
            showToast('Pay slip downloaded successfully!', 'success');
          }
        }
      } catch (err) {
        console.error('Error generating Pay Slip PDF:', err);
        if (typeof showToast === 'function') {
          showToast('Error generating Pay Slip PDF. Please try again.', 'error');
        }
      } finally {
        if (btn) {
          btn.disabled = false;
          btn.innerHTML = originalBtnHtml;
        }
      }
    }
    window.performPaySlipPdfDownload = performPaySlipPdfDownload;

    $(document).ready(function() {
      function renderPaySlipsFromApi(res) {
        if (!res || !res.success) return;
        const salaries = Array.isArray(res.salaries) ? res.salaries : (Array.isArray(res.data) ? res.data : []);
        const summary = res.payslip_summary || {};

        if (summary.slips_generated !== undefined && summary.total_staff !== undefined) {
          const pct = summary.total_staff > 0 ? Math.round((summary.slips_generated / summary.total_staff) * 100) : 0;
          $('#ps-stat-generated').text(`${summary.slips_generated} / ${summary.total_staff} (${pct}%)`);
        }
        if (summary.dispatched_count !== undefined) {
          $('#ps-stat-dispatched').text(`${summary.dispatched_count} Dispatched`);
        }

        staffSlipsList = salaries.map(s => ({
          id: s.emp_code,
          name: s.emp_name,
          role: s.role || '-',
          dept: s.department || 'Front Office',
          bank: s.bank_display || '-',
          ifsc: s.ifsc_code || 'HDFC0000240',
          uan: s.uan_no || '-',
          days: `${s.days_worked || 31} / ${s.total_days || 31} Days`,
          basic: formatInrDecPs(s.basic_pay),
          medical: formatInrDecPs(s.allowances),
          gross: formatInrDecPs(s.gross_pay),
          epf: '-' + formatInrDecPs(s.deductions),
          words: s.amount_words || 'Rupees Zero Only',
          net: formatInrDecPs(s.net_pay),
          cycle: s.cycle_month || 'October 2026'
        }));

        const $empSelect = $('#select-slip-employee');
        if ($empSelect.length && staffSlipsList.length > 0) {
          const prevVal = $empSelect.val();
          $empSelect.empty();
          staffSlipsList.forEach(s => {
            $empSelect.append(`<option value="${escapeHtmlPs(s.id)}">${escapeHtmlPs(s.id)} - ${escapeHtmlPs(s.name)} (${escapeHtmlPs(s.role)})</option>`);
          });

          const urlEmp = new URLSearchParams(window.location.search).get('emp');
          const matchedFromUrl = urlEmp ? resolveSlipRecord(urlEmp) : null;
          const matchedPrev = prevVal ? resolveSlipRecord(prevVal) : null;
          const chosen = matchedFromUrl || matchedPrev || staffSlipsList[0];
          if (chosen) {
            $empSelect.val(chosen.id);
            updatePaySlipUI(chosen.id);
          }
        }
      }

      // Event handler for employee dropdown
      $('#select-slip-employee').on('change', function() {
        const key = $(this).val();
        updatePaySlipUI(key);
        const data = resolveSlipRecord(key);
        if (data && typeof showToast === 'function') {
          showToast('Loaded pay slip for ' + data.name, 'info');
        }
      });

      // Compute days remaining to next 25th payroll cutoff dynamically
      (function syncCutoff() {
        const now = new Date();
        const todayStart = new Date(now.getFullYear(), now.getMonth(), now.getDate());
        let cutoff = new Date(now.getFullYear(), now.getMonth(), 25);
        if (todayStart > cutoff) {
          cutoff = new Date(now.getFullYear(), now.getMonth() + 1, 25);
        }
        const diff = Math.round((cutoff.getTime() - todayStart.getTime()) / 86400000);
        const cutoffStr = cutoff.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
        $('#ps-cutoff-date').text(cutoffStr);
        $('#ps-cutoff-remaining').text(diff === 0 ? 'Today (Cutoff)' : `${diff} Day${diff === 1 ? '' : 's'} Remaining`);
      })();

      // Event handler for cycle dropdown
      $('#select-slip-cycle').on('change', function() {
        const cycle = $(this).val();
        $('#slip-month').text('Month: ' + cycle);
      });

      // Render baseline fallback immediately, then hydrate from MySQL payroll.php
      const urlParams = new URLSearchParams(window.location.search);
      const empParam = urlParams.get('emp');
      if (empParam) {
        const cleanParam = empParam.toLowerCase().trim();
        for (const [key, data] of Object.entries(staffSlips)) {
          if (key === cleanParam || data.id.toLowerCase() === cleanParam || data.name.toLowerCase().includes(cleanParam)) {
            updatePaySlipUI(key);
            break;
          }
        }
      } else {
        updatePaySlipUI('shraoshi');
      }

      $.ajax({
        url: getPayrollApiUrl(),
        method: 'GET',
        dataType: 'json',
        data: { mode: 'payslip' },
        success: function (res) {
          renderPaySlipsFromApi(res);
        }
      });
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
  <section id="section-pay-slip" class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-3 gap-3 border-b border-slate-200">
      <div>
        <h2 class="text-lg font-bold text-slate-900">Official Employee Pay Slip & Salary Advice</h2>
        <p class="text-xs text-slate-400">Formal hotel salary statement with itemized earnings, statutory withholdings & verified seal</p>
      </div>
      <div class="flex items-center space-x-2.5">
        <button type="button" id="btn-print-pay-slip" onclick="printPaySlipDirectly(event)" class="btn-Aurelia-primary text-xs py-2 px-3.5 flex items-center space-x-1.5 cursor-pointer shadow-sm">
          <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.32 0c.268-.07.534-.144.798-.222A2.25 2.25 0 0020.25 15.6V10.5a2.25 2.25 0 00-2.25-2.25h-12A2.25 2.25 0 003.75 10.5v5.1a2.25 2.25 0 001.792 2.178c.264.078.53.152.798.222" />
          </svg>
          <span>Print Pay Slip</span>
        </button>
        <button type="button" id="btn-download-pay-slip" onclick="openPaySlipDownloadModal(event)" class="btn-Aurelia-secondary text-xs py-2 px-3.5 flex items-center space-x-1.5 cursor-pointer">
          <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
          </svg>
          <span>Download PDF</span>
        </button>
      </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-4">
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-slate-400 whitespace-nowrap truncate">Slips Generated</span>
        <div id="ps-stat-generated" class="text-sm sm:text-2xl font-black text-slate-900 mt-1 whitespace-nowrap truncate">2 / 2 (100%)</div>
        <span class="text-[10px] sm:text-[11px] text-slate-400 font-medium mt-1 whitespace-nowrap truncate">October 2026 Run</span>
      </div>
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-emerald-700 whitespace-nowrap truncate">Delivered to Staff</span>
        <div id="ps-stat-dispatched" class="text-sm sm:text-2xl font-black text-emerald-600 mt-1 whitespace-nowrap truncate">1 Dispatched</div>
        <span class="text-[10px] sm:text-[11px] text-emerald-600 font-semibold mt-1 whitespace-nowrap truncate">Portal & Official Email</span>
      </div>
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-sky-700 whitespace-nowrap truncate">Open Inquiries</span>
        <div class="text-sm sm:text-2xl font-black text-sky-600 mt-1 whitespace-nowrap truncate">0 Inquiries</div>
        <span class="text-[10px] sm:text-[11px] text-sky-600 font-semibold mt-1 whitespace-nowrap truncate">Zero Payroll Grievances</span>
      </div>
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-amber-700 whitespace-nowrap truncate">Next Cutoff</span>
        <div id="ps-cutoff-date" class="text-sm sm:text-2xl font-black text-amber-600 mt-1 whitespace-nowrap truncate">25 Dec 2026</div>
        <span id="ps-cutoff-remaining" class="text-[10px] sm:text-[11px] text-amber-600 font-semibold mt-1 whitespace-nowrap truncate">23 Days Remaining</span>
      </div>
    </div>

    <!-- Selection Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 rounded-2xl border border-slate-200">
      <div class="flex flex-wrap items-center gap-3">
        <div class="flex items-center space-x-2">
          <span class="text-xs font-bold text-slate-500">Employee:</span>
          <div class="relative inline-block">
            <select id="select-slip-employee" class="Aurelia-input text-xs font-bold py-1.5 pl-3.5 pr-8 font-semibold cursor-pointer bg-white dark:bg-slate-800 text-slate-800 dark:text-white rounded-full border border-[#E5E5E5] dark:border-slate-700 shadow-xs focus:outline-none"
              style="-webkit-appearance: none !important; -moz-appearance: none !important; appearance: none !important;">
              <option value="shraoshi" selected>EMP-2026-01 - Shraoshi Basak (Front Desk Supervisor)</option>
              <option value="piyush">EMP-2026-02 - Piyush Barua (Senior Concierge)</option>
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-slate-500 dark:text-slate-400">
              <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
              </svg>
            </div>
          </div>
        </div>
        <div class="flex items-center space-x-2">
          <span class="text-xs font-bold text-slate-500">Cycle:</span>
          <div class="relative inline-block">
            <select id="select-slip-cycle" class="Aurelia-input text-xs font-bold py-1.5 pl-3.5 pr-8 font-semibold cursor-pointer bg-white dark:bg-slate-800 text-slate-800 dark:text-white rounded-full border border-[#E5E5E5] dark:border-slate-700 shadow-xs focus:outline-none"
              style="-webkit-appearance: none !important; -moz-appearance: none !important; appearance: none !important;">
              <option value="October 2026">October 2026</option>
              <option value="September 2026">September 2026</option>
              <option value="August 2026">August 2026</option>
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-slate-500 dark:text-slate-400">
              <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
              </svg>
            </div>
          </div>
        </div>
      </div>
      <span class="text-xs text-slate-400 font-medium">Official Confidential Document</span>
    </div>

    <!-- PRINTABLE FORMAL PAY SLIP CARD -->
    <div id="printable-pay-slip" class="p-4 sm:p-8 md:p-10 bg-white shadow-xl max-w-4xl mx-auto rounded-2xl border border-slate-200 space-y-5 sm:space-y-6 w-full overflow-hidden" style="background-color: #ffffff !important; backdrop-filter: none !important; -webkit-backdrop-filter: none !important;">
      <!-- Hotel Letterhead Header -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-4 sm:pb-5 border-b-2 border-[#14213D] gap-3">
        <div class="flex items-center space-x-2.5 sm:space-x-3.5 min-w-0 flex-1">
          <!-- Aurelia Vector Gold Emblem Logo (Direct Inline SVG for 100% PDF & Canvas Fidelity) -->
          <svg viewBox="0 0 200 200" class="w-9 h-9 sm:w-12 sm:h-12 rounded-full shrink-0 shadow-md" style="min-width: 36px; min-height: 36px; display: inline-block;" role="img" aria-label="Aurelia Emblem">
            <circle cx="100" cy="100" r="95" fill="#FCA311" />
            <circle cx="100" cy="100" r="86" fill="none" stroke="#14213D" stroke-width="2.2" />
            <path d="M58 162 L100 46 L142 162" fill="none" stroke="#14213D" stroke-width="8" stroke-linecap="round" stroke-linejoin="round" />
            <line x1="71" y1="126" x2="129" y2="126" stroke="#14213D" stroke-width="6" stroke-linecap="round" />
            <circle cx="100" cy="104" r="8.5" fill="#FFFFFF" />
          </svg>
          <div class="min-w-0 flex-1">
            <h1 class="text-xs sm:text-base md:text-lg font-extrabold text-[#14213D] tracking-wide uppercase leading-tight break-words" style="font-family: 'Plus Jakarta Sans', Inter, system-ui, -apple-system, sans-serif; font-weight: 800; color: #14213D !important; letter-spacing: 0.02em; -webkit-font-smoothing: antialiased;">AURELIA LUXURY HOTEL &amp; RESTAURANT</h1>
            <p class="text-[9.5px] sm:text-[11px] text-slate-600 font-medium mt-0.5 leading-snug break-words" style="color: #475569 !important;">5-Star Heritage Wing, Financial District, New Delhi - 110001 | GSTIN: 07AAACA1234F1Z5</p>
          </div>
        </div>
        <div class="flex items-center justify-between sm:flex-col sm:items-end sm:justify-center shrink-0 pt-2 sm:pt-0 border-t border-slate-100 sm:border-t-0">
          <div class="whitespace-nowrap bg-[#14213D] text-[#FCA311] rounded-full text-[10px] sm:text-xs font-black uppercase tracking-wider shadow-xs" style="background-color: #14213D !important; color: #FCA311 !important; display: inline-block; padding: 4px 12px; line-height: 1; border-radius: 9999px;">
            <span style="font-weight: 900; letter-spacing: 0.05em; display: inline-block; line-height: 1;">SALARY STATEMENT</span>
          </div>
          <div id="slip-month" class="text-[10px] sm:text-xs text-slate-600 sm:mt-1.5 font-bold whitespace-nowrap" style="color: #475569 !important;">Month: October 2026</div>
        </div>
      </div>

      <!-- Employee Information Grid -->
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs">
        <div><span class="text-[10px] text-slate-400 font-bold uppercase">Employee Name</span>
          <div id="slip-name" class="font-bold text-slate-900 text-sm mt-0.5">Shraoshi Basak</div>
        </div>
        <div><span class="text-[10px] text-slate-400 font-bold uppercase">Employee ID</span>
          <div id="slip-id" class="font-bold text-slate-900 font-mono mt-0.5">EMP-2026-01</div>
        </div>
        <div><span class="text-[10px] text-slate-400 font-bold uppercase">Designation</span>
          <div id="slip-role" class="font-bold text-slate-900 mt-0.5">Front Desk Supervisor</div>
        </div>
        <div><span class="text-[10px] text-slate-400 font-bold uppercase">Department</span>
          <div id="slip-dept" class="font-bold text-slate-900 mt-0.5">Front Office</div>
        </div>

        <div><span class="text-[10px] text-slate-400 font-bold uppercase">Bank Account</span>
          <div id="slip-bank" class="font-mono text-slate-700 mt-0.5">HDFC Bank ••••4812</div>
        </div>
        <div><span class="text-[10px] text-slate-400 font-bold uppercase">IFSC Code</span>
          <div id="slip-ifsc" class="font-mono text-slate-700 mt-0.5">HDFC0000240</div>
        </div>
        <div><span class="text-[10px] text-slate-400 font-bold uppercase">PF / UAN No.</span>
          <div id="slip-uan" class="font-mono text-slate-700 mt-0.5">100928419283</div>
        </div>
        <div><span class="text-[10px] text-slate-400 font-bold uppercase">Days Worked</span>
          <div id="slip-days" class="font-bold text-emerald-600 mt-0.5">31 / 31 Days</div>
        </div>
      </div>

      <!-- Earnings & EPF Deduction Box -->
      <div class="border border-slate-200 rounded-xl overflow-hidden w-full">
        <div class="bg-emerald-50 px-4 py-2 border-b border-emerald-100 font-bold text-xs text-emerald-900 flex justify-between">
          <span>SALARY &amp; STATUTORY ALLOWANCES</span><span>AMOUNT (₹)</span>
        </div>
        <div class="p-3.5 space-y-2.5 text-xs">
          <div class="flex justify-between py-1 border-b border-slate-100"><span class="text-slate-600">Basic Salary</span><span id="slip-basic" class="font-mono font-bold">₹48,000.00</span></div>
          <div class="flex justify-between py-1 border-b border-slate-100"><span class="text-slate-600">Medical Allowance</span><span id="slip-medical" class="font-mono font-bold">₹1,000.00</span></div>
          <!-- EPF Deduction directly under Medical Allowance -->
          <div class="flex justify-between py-1"><span class="text-slate-600">Employee Provident Fund (EPF 12%)</span><span id="slip-epf" class="font-mono font-bold text-rose-600">-₹5,760.00</span></div>
        </div>
      </div>

      <!-- NET TAKE-HOME PAY BANNER -->
      <div class="p-5 rounded-2xl bg-[#14213D] text-white flex flex-col sm:flex-row items-center justify-between gap-4">
        <div>
          <div class="text-[11px] font-bold tracking-widest uppercase text-[#FCA311]">NET TAKE-HOME PAYABLE</div>
          <div id="slip-words" class="text-xs text-slate-300 italic mt-0.5">Amount in words: Rupees Forty-Three Thousand Two Hundred Forty Only</div>
        </div>
        <div id="slip-net" class="text-3xl font-black text-[#FCA311] font-mono">
          ₹43,240.00
        </div>
      </div>

      <!-- Signatures & Official Stamp -->
      <div class="pt-6 border-t border-slate-200 flex flex-col sm:flex-row justify-between items-start sm:items-end gap-5 text-xs text-slate-500">
        <div class="text-left flex flex-col items-start">
          <div class="h-8 sm:h-10 border-b border-dashed border-slate-400 w-36 sm:w-48 mb-1"></div>
          <span class="text-[11px] sm:text-xs text-slate-600 font-medium">Employee Signature</span>
        </div>
        <div class="text-right flex flex-col items-end self-end sm:self-auto">
          <div class="text-[11px] sm:text-xs text-slate-600 font-semibold">Authorized HR &amp; Accounts Stamp</div>
          <div class="text-[9.5px] sm:text-[10px] text-slate-400">Aurelia Hospitality Management LLP</div>
        </div>
      </div>
    </div>

  </section>
</div>

<?php require_once dirname(__DIR__) . '/assets/footer/footer.php'; ?>