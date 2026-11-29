<?php
$pageTitle = 'Leave Categories & Policy 2026 | Aurelia Luxury Hotel & Restaurant';
$basePath = '../';
$activeNav = 'leave-category';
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

      #emp-leave-card {
        max-width: 100% !important;
        overflow: hidden !important;
      }

      #emp-leave-card .overflow-x-auto {
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch !important;
        display: block !important;
        width: 100% !important;
        max-width: 100% !important;
      }

      #page-emp-leave-table {
        min-width: 620px !important;
        width: 100% !important;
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

/* Print invoice area rules */
    @media print {
      @page {
        size: A4 portrait;
        margin: 10mm;
      }

      body {
        background: #ffffff !important;
      }

      body * {
        visibility: hidden !important;
      }

      #print-invoice-area,
      #print-invoice-area * {
        visibility: visible !important;
      }

      #print-invoice-area {
        position: absolute !important;
        left: 0 !important;
        top: 0 !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        background: #ffffff !important;
        color: #000000 !important;
        display: block !important;
      }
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

/* Employee Leave Table: White background by default, grey background + grey shadow on hover */
    #emp-leave-card {
      background: #FFFFFF !important;
      border: 1px solid rgba(226, 232, 240, 0.95) !important;
      box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.06), 0 1px 3px rgba(15, 23, 42, 0.04) !important;
      backdrop-filter: none !important;
      -webkit-backdrop-filter: none !important;
    }

#emp-leave-card::before {
      display: none !important;
      content: none !important;
    }

#page-emp-leave-table {
      background-color: #FFFFFF !important;
      border-collapse: separate !important;
      border-spacing: 0 !important;
      width: 100% !important;
    }

#page-emp-leave-tbody {
      background-color: transparent !important;
    }

#page-emp-leave-tbody tr {
      position: relative;
      transition: background-color 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s cubic-bezier(0.16, 1, 0.3, 1), transform 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
    }

#page-emp-leave-tbody tr td {
      transition: background-color 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
    }

/* Alternating Zebra Striping: 1 row light grey, 1 row white */
    #page-emp-leave-tbody tr:nth-child(odd),
    #page-emp-leave-tbody tr:nth-child(odd) td {
      background-color: #F1F5F9 !important;
    }

#page-emp-leave-tbody tr:nth-child(even),
    #page-emp-leave-tbody tr:nth-child(even) td {
      background-color: #FFFFFF !important;
    }

#page-emp-leave-tbody tr:hover {
      box-shadow: 0 8px 24px -4px rgba(15, 23, 42, 0.16), 0 3px 8px -2px rgba(15, 23, 42, 0.08) !important;
      transform: translateY(-1px);
      z-index: 20;
    }

#page-emp-leave-tbody tr:hover td {
      background-color: #E2E8F0 !important;
      border-color: #CBD5E1 !important;
    }

.dark #emp-leave-card {
      background: #0F172A !important;
      border-color: #334155 !important;
    }

.dark #page-emp-leave-table,
    .dark #page-emp-leave-tbody {
      background-color: #0F172A !important;
    }

.dark #page-emp-leave-tbody tr:nth-child(odd),
    .dark #page-emp-leave-tbody tr:nth-child(odd) td {
      background-color: #131E32 !important;
    }

.dark #page-emp-leave-tbody tr:nth-child(even),
    .dark #page-emp-leave-tbody tr:nth-child(even) td {
      background-color: #0F172A !important;
    }

.dark #page-emp-leave-tbody tr:hover td {
      background-color: #1E293B !important;
    }

.dark #page-emp-leave-tbody tr:hover {
      box-shadow: 0 8px 24px -4px rgba(0, 0, 0, 0.6) !important;
    }
CSS;
$pageModals = <<<'HTML'
<div id="modal-add-category"
    class="fixed inset-0 bg-[#14213D]/40 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
    <div class="Aurelia-card w-full max-w-md p-6 shadow-2xl relative">
      <div class="flex items-center justify-between pb-4 border-b border-slate-100">
        <h3 class="text-base font-bold text-slate-900">Add New Leave Category</h3>
        <button type="button" class="text-slate-400 hover:text-slate-600 btn-close-modal cursor-pointer"><svg
            class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg></button>
      </div>
      <form id="form-add-category" class="space-y-4 pt-4">
        <div><label class="block text-xs font-bold text-slate-700 mb-1">Category Code</label><input type="text"
            class="Aurelia-input w-full text-xs font-mono" placeholder="e.g. LV-BER-07" required></div>
        <div><label class="block text-xs font-bold text-slate-700 mb-1">Category Name</label><input type="text"
            class="Aurelia-input w-full text-xs" placeholder="e.g. Bereavement Leave" required></div>
        <div class="grid grid-cols-2 gap-3">
          <div><label class="block text-xs font-bold text-slate-700 mb-1">Annual Quota (Days)</label><input
              type="number" class="Aurelia-input w-full text-xs" placeholder="e.g. 5" required inputmode="numeric" pattern="[0-9]*" data-numeric-only="digits"></div>
          <div><label class="block text-xs font-bold text-slate-700 mb-1">Consecutive Limit</label><input type="number"
              class="Aurelia-input w-full text-xs" placeholder="e.g. 3" required inputmode="numeric" pattern="[0-9]*" data-numeric-only="digits"></div>
        </div>
        <div class="flex items-center justify-end space-x-2.5 pt-3 border-t border-slate-100">
          <button type="button" class="btn-Aurelia-secondary text-xs py-2 px-4 btn-close-modal">Cancel</button>
          <button type="submit" class="btn-Aurelia-primary text-xs py-2 px-4">Save Category</button>
        </div>
      </form>
    </div>
  </div>
HTML;
$pageScripts = <<<'HTML'
<script>
let isLeaveReportPrinting = false;
    function printLeaveCategoryReportDirectly(e) {
      if (e) {
        if (typeof e.preventDefault === 'function') e.preventDefault();
        if (typeof e.stopImmediatePropagation === 'function') e.stopImmediatePropagation();
        if (typeof e.stopPropagation === 'function') e.stopPropagation();
      }
      if (isLeaveReportPrinting) return false;
      isLeaveReportPrinting = true;

      try {
        let $printArea = $('#print-invoice-area');
        if (!$printArea.length) {
          $printArea = $('<div>', { id: 'print-invoice-area', class: 'hidden' }).appendTo('body');
        }

        let rowsHtml = '';
        const $rows = $('#page-emp-leave-tbody tr:visible').length > 0 ? $('#page-emp-leave-tbody tr:visible') : $('#page-emp-leave-tbody tr');

        $rows.each(function () {
          const $tr = $(this);
          const empId = $tr.find('td:nth-child(1)').text().trim();
          const name = $tr.find('td:nth-child(2) .font-bold').text().trim();
          const role = $tr.find('td:nth-child(3) .font-semibold').text().trim();
          const dept = $tr.find('td:nth-child(3) span').text().trim();
          const cat = $tr.find('td:nth-child(4) span:first-child').text().trim() || $tr.find('td:nth-child(4)').text().trim();
          const reason = $tr.find('td:nth-child(4) .leave-reason-text').text().trim();
          const duration = $tr.find('td:nth-child(5)').text().trim();
          const status = $tr.find('td:nth-child(6)').text().trim();

          rowsHtml += `
            <tr style="border-bottom: 1px solid #e2e8f0; font-size: 11px;">
              <td style="padding: 6px 8px; font-family: monospace; font-weight: bold; color: #b45309;">${empId}</td>
              <td style="padding: 6px 8px; font-weight: bold; color: #0f172a;">${name}</td>
              <td style="padding: 6px 8px; color: #334155;">${role} <span style="font-size: 10px; color: #64748b;">(${dept})</span></td>
              <td style="padding: 6px 8px; color: #0f172a;">${cat}</td>
              <td style="padding: 6px 8px; text-align: center; font-weight: bold;">${duration}</td>
              <td style="padding: 6px 8px; color: #475569; max-width: 140px;">${reason}</td>
              <td style="padding: 6px 8px; text-align: center; font-weight: bold;">${status}</td>
            </tr>
          `;
        });

        const reportContent = `
          <div style="background: #ffffff; color: #0f172a; padding: 24px 32px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
            <!-- Hotel Letterhead Header -->
            <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 2px solid #0f172a; padding-bottom: 16px; margin-bottom: 20px;">
              <div style="display: flex; align-items: center; gap: 14px;">
                <img src="../assets/aurelia-mark.svg" alt="Aurelia Emblem" style="width: 48px; height: 48px; border-radius: 50%; object-fit: contain;">
                <div>
                  <h1 style="margin: 0; font-size: 18px; font-weight: 900; letter-spacing: 0.15em; text-transform: uppercase; color: #14213D; font-family: 'Cormorant Garamond', Georgia, serif;">AURELIA LUXURY HOTEL & RESTAURANT</h1>
                  <p style="margin: 2px 0 0 0; font-size: 10px; color: #64748b; font-weight: 500;">5-Star Heritage Wing, Financial District, New Delhi - 110001 | Reg: HR-2026-LEAVE-POLICY</p>
                </div>
              </div>
              <div style="text-align: right;">
                <span style="display: inline-block; background: #14213D; color: #FCA311; padding: 4px 10px; border-radius: 9999px; font-size: 10px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.05em;">Staff Leave Audit Report</span>
                <div style="font-size: 10px; color: #64748b; margin-top: 4px; font-weight: bold;">Generated: ${new Date().toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' })}</div>
              </div>
            </div>

            <!-- Summary Metrics Cards -->
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 20px;">
              <div style="border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px; background: #f8fafc;">
                <div style="font-size: 9px; font-weight: bold; text-transform: uppercase; color: #64748b;">Total Records</div>
                <div style="font-size: 16px; font-weight: 900; color: #0f172a; margin-top: 2px;">12 Active</div>
              </div>
              <div style="border: 1px solid #bbf7d0; border-radius: 10px; padding: 10px; background: #f0fdf4;">
                <div style="font-size: 9px; font-weight: bold; text-transform: uppercase; color: #15803d;">Staff On Duty</div>
                <div style="font-size: 16px; font-weight: 900; color: #16a34a; margin-top: 2px;">42 Staff</div>
              </div>
              <div style="border: 1px solid #fecdd3; border-radius: 10px; padding: 10px; background: #fff1f2;">
                <div style="font-size: 9px; font-weight: bold; text-transform: uppercase; color: #be123c;">Currently On Leave</div>
                <div style="font-size: 16px; font-weight: 900; color: #e11d48; margin-top: 2px;">1 Staff</div>
              </div>
              <div style="border: 1px solid #bae6fd; border-radius: 10px; padding: 10px; background: #f0f9ff;">
                <div style="font-size: 9px; font-weight: bold; text-transform: uppercase; color: #0369a1;">Total Days Taken</div>
                <div style="font-size: 16px; font-weight: 900; color: #0284c7; margin-top: 2px;">31 Days</div>
              </div>
            </div>

            <!-- Report Table -->
            <table style="width: 100%; border-collapse: collapse; text-align: left; margin-bottom: 24px;">
              <thead>
                <tr style="background: #f1f5f9; border-bottom: 2px solid #cbd5e1; font-size: 10px; text-transform: uppercase; color: #475569;">
                  <th style="padding: 8px;">Emp ID</th>
                  <th style="padding: 8px;">Employee</th>
                  <th style="padding: 8px;">Role & Dept</th>
                  <th style="padding: 8px;">Category</th>
                  <th style="padding: 8px; text-align: center;">Duration</th>
                  <th style="padding: 8px;">Reason</th>
                  <th style="padding: 8px; text-align: center;">Status</th>
                </tr>
              </thead>
              <tbody>
                ${rowsHtml}
              </tbody>
            </table>

            <!-- Footer Signatures -->
            <div style="display: flex; justify-content: space-between; align-items: flex-end; padding-top: 24px; border-top: 1px solid #e2e8f0; font-size: 10px;">
              <div style="width: 220px;">
                <div style="height: 28px; border-bottom: 1px solid #94a3b8; margin-bottom: 4px; display: flex; align-items: flex-end;">
                  <span style="font-family: serif; font-style: italic; color: #475569;">Shraoshi Basak</span>
                </div>
                <strong style="color: #0f172a; font-size: 11px;">Head of Human Resources</strong><br>
                <span style="color: #64748b;">Aurelia Luxury Hotel Operations</span>
              </div>
              <div style="text-align: center; color: #94a3b8; font-size: 9px;">
                <span>Verified for operational hospitality compliance &bull; Ref: OCT-NOV 2026</span>
              </div>
              <div style="width: 220px; text-align: right;">
                <div style="height: 28px; border-bottom: 1px solid #94a3b8; margin-bottom: 4px; display: flex; align-items: flex-end; justify-content: flex-end;">
                  <span style="font-family: serif; font-style: italic; color: #475569;">Piyush Barua</span>
                </div>
                <strong style="color: #0f172a; font-size: 11px;">General Manager</strong><br>
                <span style="color: #64748b;">Executive Sanction</span>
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
          isLeaveReportPrinting = false;
        }, 1000);
      } catch (err) {
        console.error('Print Error:', err);
        isLeaveReportPrinting = false;
      }
    }
    window.printLeaveCategoryReportDirectly = printLeaveCategoryReportDirectly;

    $(document).ready(function () {
      $('.btn-lc-filter').on('click', function () {
        $('.btn-lc-filter').removeClass('active bg-[#14213D] text-white').addClass('text-slate-600');
        $(this).addClass('active bg-[#14213D] text-white').removeClass('text-slate-600');
        const filter = $(this).data('type');
        if (filter === 'all') $('#page-lc-tbody tr').show();
        else { $('#page-lc-tbody tr').hide(); $('#page-lc-tbody tr[data-type="' + filter + '"]').show(); }
      });
      $('#input-lc-search').on('input', function () {
        const q = $(this).val().toLowerCase();
        $('#page-lc-tbody tr').each(function () { $(this).toggle($(this).text().toLowerCase().includes(q)); });
      });
      $('#btn-add-leave-category').on('click', function () { $('#modal-add-category').removeClass('hidden'); });
      $('.btn-close-modal').on('click', function () { $('#modal-add-category').addClass('hidden'); });
      $('#form-add-category').on('submit', function (e) {
        e.preventDefault();
        $('#modal-add-category').addClass('hidden');
        if (typeof window.AureliaNotifications !== 'undefined') {
          window.AureliaNotifications.push({
            title: 'Leave Category Created',
            description: 'A new hospitality leave policy category was added.',
            category: 'Leave Requests',
            module: 'Leave Categories',
            recordId: 'LEAVE-CAT',
            actionLabel: 'View Leave Categories',
            actionUrl: 'human-resources/leave-category.php',
            important: false
          });
        }
        if (typeof showToast === 'function') showToast('Leave Category created successfully!', 'success');
      });

      // Employee Leave Records Dropdown Category Filter & Search
      function filterEmpLeaveTable() {
        const catVal = $('#select-emp-leave-category').val() || 'all';
        const query = ($('#input-emp-leave-search').val() || '').toLowerCase().trim();
        let visibleCount = 0;

        $('#page-emp-leave-tbody tr').each(function () {
          const $row = $(this);
          const rowCat = $row.data('category') || '';
          const rowStatus = $row.data('status') || '';
          const rowText = $row.text().toLowerCase();

          let matchCat = false;
          if (catVal === 'all') {
            matchCat = true;
          } else if (catVal === 'onleave') {
            matchCat = (rowStatus === 'onleave');
          } else {
            matchCat = (rowCat === catVal);
          }

          const matchSearch = !query || rowText.includes(query);

          if (matchCat && matchSearch) {
            $row.show();
            visibleCount++;
          } else {
            $row.hide();
          }
        });

        if (catVal === 'onleave') {
          $('#emp-leave-count-label').text('Showing ' + visibleCount + ' employee currently On Leave');
        } else if (catVal === 'all') {
          $('#emp-leave-count-label').text('Showing ' + visibleCount + ' employee leave records across all categories');
        } else {
          $('#emp-leave-count-label').text('Showing ' + visibleCount + ' employee records under ' + catVal);
        }
      }

      $('#select-emp-leave-category').on('change', filterEmpLeaveTable);
      $('#input-emp-leave-search').on('input', filterEmpLeaveTable);

      function csvEscape(val) {
        const str = String(val == null ? '' : val).replace(/\s+/g, ' ').trim();
        return /[",\r\n]/.test(str) ? '"' + str.replace(/"/g, '""') + '"' : str;
      }

      window.downloadLeaveCategoryCSV = function () {
        const headers = [
          'Employee ID',
          'Employee Name',
          'Desk / Location',
          'Role',
          'Department',
          'Leave Category',
          'Duration',
          'Reason',
          'Status'
        ];

        const rows = [];
        $('#page-emp-leave-tbody tr').each(function () {
          if (this.style.display === 'none') return;
          const $cells = $(this).children('td');
          if ($cells.length < 6) return;

          const empId = $cells.eq(0).text().trim();
          const $nameCol = $cells.eq(1);
          const empName = $nameCol.find('.font-bold').last().text().trim();
          const desk = $nameCol.find('.text-slate-400').first().text().trim();
          const $roleCol = $cells.eq(2);
          const role = $roleCol.children('div').first().text().trim();
          const department = $roleCol.children('span').first().text().trim();
          const leaveCategory = $cells.eq(3).find('span').first().text().trim() || $cells.eq(3).text().trim();
          const reason = $cells.eq(3).find('.leave-reason-text').text().trim();
          const duration = $cells.eq(4).text().trim();
          const status = $cells.eq(5).text().trim();

          rows.push([
            empId,
            empName,
            desk,
            role,
            department,
            leaveCategory,
            duration,
            reason,
            status
          ].map(csvEscape).join(','));
        });

        if (rows.length === 0) {
          if (typeof showToast === 'function') showToast('No leave records match the current filter.', 'warning');
          return;
        }

        const catVal = $('#select-emp-leave-category').val() || 'all';
        const suffix = catVal !== 'all'
          ? '_' + String(catVal).toLowerCase().replace(/[^a-z0-9]+/g, '_').replace(/^_|_$/g, '')
          : '';
        const fileName = 'Aurelia_Leave_Category_Report_2026' + suffix + '.csv';
        const csvContent = '\uFEFF' + [headers.map(csvEscape).join(','), ...rows].join('\r\n');

        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const $link = $('<a>', { href: url, download: fileName }).css('display', 'none').appendTo('body');
        $link[0].click();
        $link.remove();
        setTimeout(() => URL.revokeObjectURL(url), 1000);

        if (typeof showToast === 'function') {
          showToast('Exported ' + rows.length + ' leave records to CSV.', 'success');
        }
      };
    });
  </script>
HTML;
require_once dirname(__DIR__) . '/header.php';
require_once dirname(__DIR__) . '/sidebar.php';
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
              <input type="date" id="input-global-date-to" value="2026-10-27"
                class="date-picker-input text-xs font-bold text-[#14213D] dark:text-white bg-transparent border-0 focus:outline-none cursor-pointer"
                title="Select end date">
            </div>
          </div>
        </div>
      </div>

      <!-- MAIN VIEW CONTAINER -->
      <div class="px-6 sm:px-8 pb-5 flex-1">
        <section id="section-leave-category" class="space-y-6">

          <!-- TOP SECTION HEADER -->
          <div
            class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-3 gap-3 border-b border-slate-200 dark:border-slate-800">
            <div>
              <div class="flex flex-wrap items-center gap-2">
                <span
                  class="whitespace-nowrap flex-shrink-0 px-2.5 py-1 rounded-md text-[10px] font-mono font-bold bg-[#14213D] text-[#FCA311] inline-flex items-center select-none">HOTEL
                  STAFF LEAVES</span>
                <h2 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white">Leave Category & Employee Leave
                  Records</h2>
              </div>
              <p class="text-xs md:text-sm text-slate-500 dark:text-slate-400 mt-1">Real-time employee leave tracking
                across all
                categories — showing which staff took leave, scheduled dates, and duration</p>
            </div>
            <div class="flex items-center space-x-2.5">
              <button type="button" id="btn-download-leave-report" title="Download Leave Report as CSV"
                class="btn-Aurelia-secondary text-xs md:text-sm py-2 px-3.5 flex items-center space-x-1.5 cursor-pointer"
                onclick="if(typeof window.downloadLeaveCategoryCSV==='function'){window.downloadLeaveCategoryCSV();}">
                <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                <span>Download Report</span>
              </button>
            </div>
          </div>

          <!-- 4 SUMMARY STAT CARDS -->
          <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-4">
            <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
              <span
                class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-slate-400 whitespace-nowrap truncate">Total
                Leave Records</span>
              <div
                class="text-sm sm:text-2xl font-black text-slate-900 dark:text-white mt-1 whitespace-nowrap truncate">12
                Active</div>
              <span
                class="text-[10px] sm:text-[11px] text-slate-400 font-medium mt-1 whitespace-nowrap truncate">Employee
                Directory 2026</span>
            </div>
            <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
              <span
                class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400 whitespace-nowrap truncate">Staff
                On Duty</span>
              <div
                class="text-sm sm:text-2xl font-black text-emerald-600 dark:text-emerald-400 mt-1 whitespace-nowrap truncate">
                42 Staff</div>
              <span
                class="text-[10px] sm:text-[11px] text-slate-400 font-medium mt-1 flex items-center gap-1.5 whitespace-nowrap truncate"><span
                  class="w-1.5 h-1.5 rounded-full bg-emerald-500 flex-shrink-0"></span><span>Full Shift
                  Coverage</span></span>
            </div>
            <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
              <span
                class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-rose-700 dark:text-rose-400 whitespace-nowrap truncate">Currently
                On
                Leave</span>
              <div
                class="text-sm sm:text-2xl font-black text-rose-600 dark:text-rose-400 mt-1 whitespace-nowrap truncate">
                1 Staff</div>
              <span
                class="text-[10px] sm:text-[11px] text-rose-600 font-semibold mt-1 flex items-center gap-1.5 whitespace-nowrap truncate"><span
                  class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span><span>Shraoshi Basak (Front
                  Desk)</span></span>
            </div>
            <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
              <span
                class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-sky-700 dark:text-sky-400 whitespace-nowrap truncate">Total
                Days
                Taken</span>
              <div
                class="text-sm sm:text-2xl font-black text-sky-600 dark:text-sky-400 mt-1 whitespace-nowrap truncate">6
                Days</div>
              <span class="text-[10px] sm:text-[11px] text-sky-600 font-semibold mt-1 whitespace-nowrap truncate">Across
                2 Leave Categories</span>
            </div>
          </div>

          <!-- FILTER DROPDOWN & SEARCH BAR -->
          <div class="flex flex-col gap-3 pt-2">
            <!-- Category Filter Dropdown -->
            <div class="relative w-full sm:w-64">
              <select id="select-emp-leave-category"
                style="-webkit-appearance: none !important; -moz-appearance: none !important; appearance: none !important;"
                class="Aurelia-input w-full text-xs md:text-sm py-2 pl-3.5 pr-10 font-semibold cursor-pointer bg-white dark:bg-slate-800 text-slate-800 dark:text-white rounded-full border border-[#E5E5E5] dark:border-slate-700 shadow-xs focus:outline-none">
                <option value="all" selected>All Categories (2)</option>
                <option value="Casual Leave (CL)">Casual Leave (1)</option>
                <option value="Sick / Medical Leave (SL)">Sick Leave (1)</option>
                <option value="Earned / Privilege Leave (EL)">Earned Leave (0)</option>
                <option value="Compensatory Off (CO)">Comp Off (0)</option>
                <option value="onleave">On Leave Now (1)</option>
              </select>
              <div
                class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-slate-500 dark:text-slate-400">
                <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                </svg>
              </div>
            </div>
            <div class="relative w-full">
              <input type="text" id="input-emp-leave-search"
                class="Aurelia-input w-full text-xs md:text-sm pl-9 pr-4 font-medium"
                placeholder="Search employee, ID, role, or leave...">
              <svg style="display:none !important;"
                class="w-4 h-4 stroke-current text-slate-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
              </svg>
            </div>
          </div>

          <!-- SINGLE UNIFIED EMPLOYEE LEAVE TABLE (ONLY FOR EMPLOYEES) -->
          <div id="emp-leave-card" class="Aurelia-card p-0 overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
              <table id="page-emp-leave-table" class="w-full text-xs md:text-sm text-center">
                <thead
                  class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 dark:text-slate-400 font-semibold text-[10px] md:text-xs border-b border-slate-200 dark:border-slate-700/60">
                  <tr>
                    <th class="py-2.5 px-2.5 sm:py-3.5 sm:px-4">Employee ID</th>
                    <th class="py-2.5 px-2.5 sm:py-3.5 sm:px-4">Employee Name</th>
                    <th class="py-2.5 px-2.5 sm:py-3.5 sm:px-4">Role &amp; Department</th>
                    <th class="py-2.5 px-2.5 sm:py-3.5 sm:px-4">Leave Category</th>
                    <th class="py-2.5 px-2.5 sm:py-3.5 sm:px-4">Duration</th>
                    <th class="py-2.5 px-2.5 sm:py-3.5 sm:px-4 text-center">Status</th>
                  </tr>
                </thead>
                <tbody id="page-emp-leave-tbody"
                  class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">

                  <!-- 1. Shraoshi Basak -->
                  <tr
                    class="bg-white hover:bg-slate-100/90 dark:bg-slate-900 dark:hover:bg-slate-800 transition-all cursor-pointer relative"
                    data-category="Sick / Medical Leave (SL)" data-status="onleave">
                    <td class="py-2.5 px-2.5 sm:py-3.5 sm:px-4 whitespace-nowrap">
                      <span
                        class="px-2 py-0.5 md:px-2.5 md:py-1 rounded text-xs md:text-sm font-mono font-bold bg-[#FCA311] text-black inline-block shadow-2xs">EMP-2026-01</span>
                    </td>
                    <td class="py-2.5 px-2.5 sm:py-3.5 sm:px-4 whitespace-nowrap">
                      <div class="flex items-center space-x-3">
                        <img src="../assets/images/avatar-female.png" alt="Shraoshi Basak"
                          class="w-8 h-8 md:w-9 md:h-9 rounded-xl object-cover shadow-xs border border-white/60 dark:border-slate-700 flex-shrink-0">
                        <div>
                          <div class="font-bold text-slate-900 dark:text-white text-xs md:text-sm">Shraoshi Basak</div>
                          <div class="text-[10px] md:text-xs text-slate-400">Main Reception Desk 01</div>
                        </div>
                      </div>
                    </td>
                    <td class="py-2.5 px-2.5 sm:py-3.5 sm:px-4 whitespace-nowrap">
                      <div class="font-semibold text-slate-900 dark:text-white text-xs md:text-sm">Front Desk Supervisor
                      </div>
                      <span
                        class="px-2 py-0.5 rounded-full text-[10px] md:text-xs font-semibold bg-sky-50 text-sky-700 border border-sky-200/60 dark:bg-sky-950/40 dark:text-sky-300">Front
                        Office</span>
                    </td>
                    <td class="py-2.5 px-2.5 sm:py-3.5 sm:px-4 whitespace-nowrap">
                      <div class="flex flex-col items-start gap-1">
                        <span
                          class="px-2 py-0.5 md:px-2.5 md:py-1 rounded-md text-xs md:text-sm font-bold bg-rose-100 text-rose-800 dark:bg-rose-950/50 dark:text-rose-300 border border-rose-200/60 inline-flex items-center">
                          <span>Sick / Medical Leave (SL)</span>
                        </span>
                        <span
                          class="leave-reason-text text-[10px] md:text-xs text-slate-500 dark:text-slate-400 font-medium leading-tight">Seasonal
                          viral fever</span>
                      </div>
                    </td>
                    <td class="py-2.5 px-2.5 sm:py-3.5 sm:px-4 whitespace-nowrap">
                      <span
                        class="inline-block px-2 py-0.5 md:px-2.5 md:py-1 rounded-full text-xs md:text-sm font-semibold bg-rose-100 text-rose-800 dark:bg-rose-950/40 dark:text-rose-300 border border-rose-200/60">3
                        Days</span>
                    </td>
                    <td class="py-2.5 px-2.5 sm:py-3.5 sm:px-4 text-center whitespace-nowrap">
                      <span
                        class="px-2 py-0.5 md:px-2.5 md:py-0.5 rounded-full text-[10px] md:text-xs font-bold bg-[#b91c1c] text-white shadow-2xs">On
                        Leave</span>
                    </td>
                  </tr>

                  <!-- 2. Piyush Barua -->
                  <tr
                    class="bg-white hover:bg-slate-100/90 dark:bg-slate-900 dark:hover:bg-slate-800 transition-all cursor-pointer relative"
                    data-category="Casual Leave (CL)">
                    <td class="py-2.5 px-2.5 sm:py-3.5 sm:px-4 whitespace-nowrap">
                      <span
                        class="px-2 py-0.5 md:px-2.5 md:py-1 rounded text-xs md:text-sm font-mono font-bold bg-[#FCA311] text-black inline-block shadow-2xs">EMP-2026-02</span>
                    </td>
                    <td class="py-2.5 px-2.5 sm:py-3.5 sm:px-4 whitespace-nowrap">
                      <div class="flex items-center space-x-3">
                        <img src="../assets/images/avatar-male.png" alt="Piyush Barua"
                          class="w-8 h-8 md:w-9 md:h-9 rounded-xl object-cover shadow-xs border border-white/60 dark:border-slate-700 flex-shrink-0">
                        <div>
                          <div class="font-bold text-slate-900 dark:text-white text-xs md:text-sm">Piyush Barua</div>
                          <div class="text-[10px] md:text-xs text-slate-400">Concierge Lounge</div>
                        </div>
                      </div>
                    </td>
                    <td class="py-2.5 px-2.5 sm:py-3.5 sm:px-4 whitespace-nowrap">
                      <div class="font-semibold text-slate-900 dark:text-white text-xs md:text-sm">Senior Concierge
                      </div>
                      <span
                        class="px-2 py-0.5 rounded-full text-[10px] md:text-xs font-semibold bg-sky-50 text-sky-700 border border-sky-200/60 dark:bg-sky-950/40 dark:text-sky-300">Front
                        Office</span>
                    </td>
                    <td class="py-2.5 px-2.5 sm:py-3.5 sm:px-4 whitespace-nowrap">
                      <div class="flex flex-col items-start gap-1">
                        <span
                          class="px-2 py-0.5 md:px-2.5 md:py-1 rounded-md text-xs md:text-sm font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300 border border-emerald-200/60 inline-flex items-center">
                          <span>Casual Leave (CL)</span>
                        </span>
                        <span
                          class="leave-reason-text text-[10px] md:text-xs text-slate-500 dark:text-slate-400 font-medium leading-tight">Family
                          wedding function</span>
                      </div>
                    </td>
                    <td class="py-2.5 px-2.5 sm:py-3.5 sm:px-4 whitespace-nowrap">
                      <span
                        class="inline-block px-2 py-0.5 md:px-2.5 md:py-1 rounded-full text-xs md:text-sm font-semibold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700">3
                        Days</span>
                    </td>
                    <td class="py-2.5 px-2.5 sm:py-3.5 sm:px-4 text-center whitespace-nowrap">
                      <span
                        class="px-2 py-0.5 md:px-2.5 md:py-0.5 rounded-full text-[10px] md:text-xs font-bold bg-[#15803d] text-white shadow-2xs">Approved</span>
                    </td>
                  </tr>

                </tbody>
              </table>
            </div>
            <div
              class="px-2.5 py-2 sm:p-3.5 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-1.5 sm:gap-2 text-[8.5px] sm:text-xs text-slate-400">
              <span id="emp-leave-count-label"
                class="whitespace-nowrap flex-shrink-0 text-[8.5px] sm:text-xs md:text-sm">Showing 2 employee leave
                records across 2 categories</span>
              <span class="whitespace-nowrap flex-shrink-0 text-right">Aurelia Hospitality Leave Directory 2026</span>
            </div>
          </div>

        </section>
      </div>
      
<?php require_once dirname(__DIR__) . '/footer.php'; ?>
