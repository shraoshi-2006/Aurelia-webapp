<?php
$pageTitle = 'Staff Leave Allocation Matrix | Aurelia Luxury Hotel & Restaurant';
$basePath = '../';
$activeNav = 'leave-assign';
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

.row-highlight-pulse {
      animation: rowPulse 2.8s ease-out;
    }
    @keyframes rowPulse {
      0% {
        background-color: rgba(252, 163, 17, 0.35);
        outline: 2px solid #FCA311;
      }
      50% {
        background-color: rgba(21, 128, 61, 0.18);
        outline: 2px solid #15803d;
      }
      100% {
        background-color: transparent;
        outline: none;
      }
    }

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
CSS;
$pageModals = <<<'HTML'
<div id="modal-adjust-quota" class="fixed inset-0 bg-[#14213D]/40 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
    <div class="Aurelia-card w-full max-w-md p-6 shadow-2xl relative">
      <div class="flex items-center justify-between pb-4 border-b border-slate-100">
        <h3 class="text-base font-bold text-slate-900">Adjust Leave Quota</h3>
        <button type="button" class="text-slate-400 hover:text-slate-600 btn-close-modal cursor-pointer"><svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg></button>
      </div>
      <form id="form-adjust-quota" class="space-y-4 pt-4">
        <div><label class="block text-xs font-bold text-slate-700 mb-1">Employee</label>
          <select id="la-adjust-emp" name="emp_code" class="Aurelia-input w-full text-xs font-bold">
            <option value="EMP-2026-01">Shraoshi Basak (EMP-2026-01)</option>
            <option value="EMP-2026-02">Piyush Barua (EMP-2026-02)</option>
          </select>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div><label class="block text-xs font-bold text-slate-700 mb-1">Casual Leave Quota</label><input id="la-quota-cl" name="cl_quota" type="number" min="0" class="Aurelia-input w-full text-xs" value="12" inputmode="numeric" pattern="[0-9]*" data-numeric-only="digits"></div>
          <div><label class="block text-xs font-bold text-slate-700 mb-1">Sick Leave Quota</label><input id="la-quota-sl" name="sl_quota" type="number" min="0" class="Aurelia-input w-full text-xs" value="8" inputmode="numeric" pattern="[0-9]*" data-numeric-only="digits"></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div><label class="block text-xs font-bold text-slate-700 mb-1">Earned Leave Quota</label><input id="la-quota-el" name="el_quota" type="number" min="0" class="Aurelia-input w-full text-xs" value="15" inputmode="numeric" pattern="[0-9]*" data-numeric-only="digits"></div>
          <div><label class="block text-xs font-bold text-slate-700 mb-1">Comp Off Balance</label><input id="la-quota-co" name="co_days" type="number" min="0" class="Aurelia-input w-full text-xs" value="2" inputmode="numeric" pattern="[0-9]*" data-numeric-only="digits"></div>
        </div>
        <div class="flex items-center justify-end space-x-2.5 pt-3 border-t border-slate-100">
          <button type="button" class="btn-Aurelia-secondary text-xs py-2 px-4 btn-close-modal">Cancel</button>
          <button type="submit" class="btn-Aurelia-primary text-xs py-2 px-4">Update Quota</button>
        </div>
      </form>
    </div>
  </div>
HTML;
$pageScripts = <<<'HTML'
<script>
function exportLeaveAssignCSV(e) {
      if (e && typeof e.preventDefault === 'function') e.preventDefault();

      const rows = [];
      rows.push(['Employee ID', 'Employee Name', 'Role', 'Department', 'Casual Leave (CL)', 'Sick Leave (SL)', 'Earned Leave (EL)', 'Comp Off (CO)', 'Total Balance']);

      // Export all visible rows in the list (or all if all are displayed)
      const $targetRows = $('#page-la-tbody tr:visible').length ? $('#page-la-tbody tr:visible') : $('#page-la-tbody tr');

      $targetRows.each(function () {
        const $tr = $(this);
        const empId = $tr.find('td:nth-child(1)').text().trim();
        const nameEl = $tr.find('td:nth-child(2) .font-bold');
        const roleEl = $tr.find('td:nth-child(2) .text-\\[11px\\]');
        const empName = nameEl.length ? nameEl.text().trim() : '';
        const empRole = roleEl.length ? roleEl.text().trim() : '';
        const dept = $tr.find('td:nth-child(3)').text().trim();
        const cl = $tr.find('td:nth-child(4)').text().replace(/\s+/g, ' ').trim();
        const sl = $tr.find('td:nth-child(5)').text().replace(/\s+/g, ' ').trim();
        const el = $tr.find('td:nth-child(6)').text().replace(/\s+/g, ' ').trim();
        const co = $tr.find('td:nth-child(7)').text().trim();
        const totalBal = $tr.find('td:nth-child(8)').text().trim();

        if (empId && empName) {
          rows.push([
            `"${empId}"`,
            `"${empName.replace(/"/g, '""')}"`,
            `"${empRole.replace(/"/g, '""')}"`,
            `"${dept.replace(/"/g, '""')}"`,
            `"${cl.replace(/"/g, '""')}"`,
            `"${sl.replace(/"/g, '""')}"`,
            `"${el.replace(/"/g, '""')}"`,
            `"${co.replace(/"/g, '""')}"`,
            `"${totalBal.replace(/"/g, '""')}"`
          ]);
        }
      });

      if (rows.length <= 1) {
        if (typeof showToast === 'function') showToast('No employee records found to export.', 'error');
        return;
      }

      const csvContent = '\uFEFF' + rows.map(r => r.join(',')).join('\r\n');
      const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
      const url = URL.createObjectURL(blob);
      const dateStr = new Date().toISOString().slice(0, 10);
      const $link = $('<a>', { href: url, download: `Aurelia_Staff_Leave_Allocation_${dateStr}.csv` }).css('display', 'none').appendTo('body');
      $link[0].click();
      $link.remove();
      URL.revokeObjectURL(url);

      if (typeof showToast === 'function') {
        showToast(`Exported ${rows.length - 1} employee leave records to CSV!`, 'success');
      }
    }
    window.exportLeaveAssignCSV = exportLeaveAssignCSV;

    $(document).ready(function() {
      let currentAllocations = [];

      function getLeaveApiUrl() {
        return window.AureliaNotifications
          ? window.AureliaNotifications.resolveUrl('assets/api/leave.php')
          : '../assets/api/leave.php';
      }

      function escapeHtmlLa(str) {
        return String(str == null ? '' : str)
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;')
          .replace(/'/g, '&#39;');
      }

      function syncQuotaModalInputs(empCode) {
        const match = currentAllocations.find(a => String(a.emp_code).toUpperCase() === String(empCode || '').toUpperCase()) || currentAllocations[0];
        if (!match) return;
        $('#la-adjust-emp').val(match.emp_code);
        $('#la-quota-cl').val(match.cl_quota);
        $('#la-quota-sl').val(match.sl_quota);
        $('#la-quota-el').val(match.el_quota);
        $('#la-quota-co').val(match.co_days);
      }

      function updateLeaveTableFilter() {
        const dept = $('#select-la-dept').val();
        const q = ($('#input-la-search').val() || '').toLowerCase().trim();
        let visibleCount = 0;
        const totalCount = $('#page-la-tbody tr[data-emp-code]').length || $('#page-la-tbody tr').length;

        $('#page-la-tbody tr').each(function () {
          const $row = $(this);
          const rowDept = $row.data('dept');
          const matchesDept = (!rowDept && dept === 'all') || (dept === 'all' || rowDept === dept);
          const matchesSearch = !q || $row.text().toLowerCase().includes(q);

          if (matchesDept && matchesSearch) {
            $row.show();
            visibleCount++;
          } else {
            $row.hide();
          }
        });

        $('#la-showing-count').text(`Showing ${visibleCount} of ${totalCount} Staff Records`);
      }

      function renderLeaveAssignData(res) {
        if (!res || !res.success) return;
        const allocations = Array.isArray(res.allocations) ? res.allocations : (Array.isArray(res.data) ? res.data : []);
        const summary = res.assign_summary || {};
        currentAllocations = allocations;

        if (summary.total_allocated !== undefined) {
          $('#la-stat-total-allocated').text(Number(summary.total_allocated).toLocaleString('en-IN') + ' Days');
        }
        if (summary.staff_count !== undefined) {
          $('#la-stat-staff-scope').text(`Across ${summary.staff_count} Hotel Staff`);
        }
        if (summary.total_utilized !== undefined) {
          $('#la-stat-utilized').text(Number(summary.total_utilized).toLocaleString('en-IN') + ' Days');
        }
        if (summary.utilization_pct !== undefined) {
          $('#la-stat-util-pct').text(summary.utilization_pct + '% Utilization YTD');
        }
        if (summary.total_balance !== undefined) {
          $('#la-stat-balance').text(Number(summary.total_balance).toLocaleString('en-IN') + ' Days');
        }
        if (summary.on_leave_count !== undefined) {
          $('#la-stat-on-leave').text(`${summary.on_leave_count} Staff`);
        }
        if (typeof window.formatAureliaOrdinalDate === 'function') {
          $('#la-stat-today-date').text(`Today (${window.formatAureliaOrdinalDate(new Date())})`);
        }

        const deptCounts = summary.dept_counts || {};
        if (deptCounts.all !== undefined) {
          $('#select-la-dept option[value="all"]').text(`All Staff (${deptCounts.all})`);
          $('#select-la-dept option[value="front"]').text(`Front Office (${deptCounts.front || 0})`);
          $('#select-la-dept option[value="culinary"]').text(`Culinary (${deptCounts.culinary || 0})`);
          $('#select-la-dept option[value="fnb"]').text(`F&B Dining (${deptCounts.fnb || 0})`);
          $('#select-la-dept option[value="hk"]').text(`Housekeeping (${deptCounts.hk || 0})`);
        }

        const $empSelect = $('#la-adjust-emp');
        if ($empSelect.length && allocations.length > 0) {
          const prevEmp = $empSelect.val();
          $empSelect.empty();
          allocations.forEach(al => {
            $empSelect.append(`<option value="${escapeHtmlLa(al.emp_code)}">${escapeHtmlLa(al.emp_name)} (${escapeHtmlLa(al.emp_code)})</option>`);
          });
          if (prevEmp && allocations.some(a => a.emp_code === prevEmp)) {
            $empSelect.val(prevEmp);
          }
          syncQuotaModalInputs($empSelect.val());
        }

        const $tbody = $('#page-la-tbody');
        $tbody.empty();

        if (allocations.length === 0) {
          $tbody.append(`<tr><td colspan="8" class="py-8 text-center text-slate-400">No leave allocation records found.</td></tr>`);
        } else {
          allocations.forEach((al, idx) => {
            const empCode = String(al.emp_code || '');
            const rowId = 'row-' + empCode.toLowerCase();
            const isFirst = idx === 0;
            const syncBadge = al.synced_note
              ? ` <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-emerald-100 text-emerald-800 ml-1 shadow-2xs">${escapeHtmlLa(al.synced_note)}</span>`
              : '';
            const approvedTag = al.synced_note
              ? `<div class="inline-flex items-center space-x-1 text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200 mt-1"><svg class="w-3 h-3 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg><span>Request Approved & Synced</span></div>`
              : '';

            $tbody.append(`
              <tr class="hover:bg-slate-50 transition-colors cursor-pointer" data-dept="${escapeHtmlLa(al.dept_key || 'front')}" data-emp-code="${escapeHtmlLa(empCode)}" id="${escapeHtmlLa(rowId)}">
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <span class="px-2.5 py-1 rounded text-xs font-mono font-bold bg-[#FCA311] text-black inline-block shadow-2xs">${escapeHtmlLa(empCode)}</span>
                </td>
                <td class="py-3.5 px-4"${isFirst ? ' id="name-cell-emp-01"' : ''}>
                  <div class="flex items-center space-x-3">
                    <img src="${escapeHtmlLa(al.avatar || '../assets/img/avatar-male.png')}" alt="${escapeHtmlLa(al.emp_name)}" class="w-8 h-8 md:w-9 md:h-9 rounded-xl object-cover shadow-xs border border-white/60 dark:border-slate-700 flex-shrink-0">
                    <div${isFirst ? ' id="name-text-emp-01"' : ''}>
                      <div class="font-bold text-slate-900">${escapeHtmlLa(al.emp_name)}</div>
                      <div class="text-[11px] text-slate-400">${escapeHtmlLa(al.role || '-')}</div>
                      ${approvedTag}
                    </div>
                  </div>
                </td>
                <td class="py-3.5 px-4 whitespace-nowrap"><span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 whitespace-nowrap inline-flex items-center">${escapeHtmlLa(al.department || 'Front Office')}</span></td>
                <td class="py-3.5 px-4"${isFirst ? ' id="cl-cell-emp-01"' : ''}><span class="font-bold text-emerald-600">${Number(al.cl_used) || 0}</span> / ${Number(al.cl_quota) || 0} used${syncBadge}</td>
                <td class="py-3.5 px-4"><span class="font-bold text-emerald-600">${Number(al.sl_used) || 0}</span> / ${Number(al.sl_quota) || 0} used</td>
                <td class="py-3.5 px-4"><span class="font-bold text-emerald-600">${Number(al.el_used) || 0}</span> / ${Number(al.el_quota) || 0} used</td>
                <td class="py-3.5 px-4">${Number(al.co_days) || 0} Days</td>
                <td class="py-3.5 px-4 font-bold text-sky-600 text-sm"${isFirst ? ' id="bal-cell-emp-01"' : ''}>${Number(al.total_balance) || 0} Days</td>
              </tr>
            `);
          });
        }

        updateLeaveTableFilter();
      }

      function loadLeaveAssignFromApi() {
        return $.ajax({
          url: getLeaveApiUrl(),
          method: 'GET',
          dataType: 'json',
          data: { mode: 'assign' },
          success: function (res) {
            renderLeaveAssignData(res);
          }
        });
      }

      $('#select-la-dept').on('change', updateLeaveTableFilter);
      $('#input-la-search').on('input', updateLeaveTableFilter);
      $('#la-adjust-emp').on('change', function () {
        syncQuotaModalInputs($(this).val());
      });

      $(document).on('click', '#page-la-tbody tr[data-emp-code]', function (e) {
        if ($(e.target).closest('button, a, input, select').length) return;
        syncQuotaModalInputs($(this).attr('data-emp-code'));
        $('#modal-adjust-quota').removeClass('hidden');
      });

      $('.btn-adjust-quota, #btn-assign-quota').on('click', function() {
        syncQuotaModalInputs($('#la-adjust-emp').val());
        $('#modal-adjust-quota').removeClass('hidden');
      });
      $('#modal-adjust-quota .btn-close-modal').on('click', function() { $('#modal-adjust-quota').addClass('hidden'); });
      $('#form-adjust-quota').on('submit', function(e) {
        e.preventDefault();
        const empCode = $('#la-adjust-emp').val();
        const clQuota = parseInt($('#la-quota-cl').val() || '0', 10) || 0;
        const slQuota = parseInt($('#la-quota-sl').val() || '0', 10) || 0;
        const elQuota = parseInt($('#la-quota-el').val() || '0', 10) || 0;
        const coDays = parseInt($('#la-quota-co').val() || '0', 10) || 0;

        if (!empCode) {
          if (typeof showToast === 'function') showToast('Please select an employee.', 'error');
          return;
        }

        const $btn = $(this).find('button[type="submit"]');
        $btn.prop('disabled', true);

        $.ajax({
          url: getLeaveApiUrl(),
          method: 'POST',
          dataType: 'json',
          data: {
            action: 'assign_quota',
            emp_code: empCode,
            cl_quota: clQuota,
            sl_quota: slQuota,
            el_quota: elQuota,
            co_days: coDays
          },
          success: function (res) {
            if (!res || !res.success) {
              if (typeof showToast === 'function') showToast((res && res.message) || 'Failed to adjust leave quota.', 'error');
              return;
            }
            $('#modal-adjust-quota').addClass('hidden');
            renderLeaveAssignData(res);
            if (typeof window.AureliaNotifications !== 'undefined') {
              window.AureliaNotifications.push({
                title: 'Leave Quota Updated',
                description: `Annual leave quota updated in MySQL for ${empCode}.`,
                category: 'Leave Requests',
                module: 'Leave Management',
                recordId: empCode,
                actionLabel: 'View Leave Assign',
                actionUrl: 'human-resources/leave-assign.php',
                important: false
              });
            }
            if (typeof showToast === 'function') showToast('Staff leave quota saved to MySQL!', 'success');
          },
          error: function (xhr) {
            const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Error saving leave quota to MySQL.';
            if (typeof showToast === 'function') showToast(msg, 'error');
          },
          complete: function () {
            $btn.prop('disabled', false);
          }
        });
      });

      loadLeaveAssignFromApi();

      // Check if arriving from "View in Leave Assign" or hash
      const urlParams = new URLSearchParams(window.location.search);
      const targetEmp = urlParams.get('emp') || window.location.hash;
      if (targetEmp) {
        setTimeout(function() {
          const cleanId = targetEmp.replace('#', '').toLowerCase();
          const $target = $('#row-' + cleanId).length ? $('#row-' + cleanId) : $('#row-emp-2026-01');
          if ($target.length) {
            $('html, body').animate({ scrollTop: $target.offset().top - 120 }, 400);
            $target.addClass('row-highlight-pulse');
            setTimeout(() => $target.removeClass('row-highlight-pulse'), 3000);
          }
        }, 450);
      }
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
  <section id="section-leave-assign" class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-3 gap-3 border-b border-slate-200">
      <div>
        <h2 class="text-lg font-bold text-slate-900">Staff Leave Quota Allocation Matrix</h2>
        <p class="text-xs text-slate-400">Department-wise quota distribution and individual leave balance tracking</p>
      </div>
      <div class="flex items-center space-x-2.5">
        <button type="button" id="btn-assign-quota" class="btn-Aurelia-primary text-xs py-2 px-3.5 flex items-center space-x-1.5 cursor-pointer">
          <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
          </svg>
          <span>Assign Quota</span>
        </button>
        <button type="button" id="btn-export-la-csv" onclick="exportLeaveAssignCSV(event)" class="btn-Aurelia-secondary text-xs py-2 px-3.5 flex items-center space-x-1.5 cursor-pointer">
          <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
          </svg>
          <span>Export CSV</span>
        </button>
      </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-4">
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-slate-400 whitespace-nowrap truncate">Total Quota Allocated</span>
        <div id="la-stat-total-allocated" class="text-sm sm:text-2xl font-black text-slate-900 mt-1 whitespace-nowrap truncate">74 Days</div>
        <span id="la-stat-staff-scope" class="text-[10px] sm:text-[11px] text-slate-400 font-medium mt-1 whitespace-nowrap truncate">Across 2 Hotel Staff</span>
      </div>
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-emerald-700 whitespace-nowrap truncate">Quota Utilized</span>
        <div id="la-stat-utilized" class="text-sm sm:text-2xl font-black text-emerald-600 mt-1 whitespace-nowrap truncate">15 Days</div>
        <span id="la-stat-util-pct" class="text-[10px] sm:text-[11px] text-emerald-600 font-semibold mt-1 whitespace-nowrap truncate">20.3% Utilization YTD</span>
      </div>
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-sky-700 whitespace-nowrap truncate">Available Balance</span>
        <div id="la-stat-balance" class="text-sm sm:text-2xl font-black text-sky-600 mt-1 whitespace-nowrap truncate">59 Days</div>
        <span class="text-[10px] sm:text-[11px] text-sky-600 font-semibold mt-1 whitespace-nowrap truncate">Ready for Booking</span>
      </div>
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-amber-700 whitespace-nowrap truncate">Staff On Leave</span>
        <div id="la-stat-on-leave" class="text-sm sm:text-2xl font-black text-amber-600 mt-1 whitespace-nowrap truncate">0 Staff</div>
        <span id="la-stat-today-date" class="text-[10px] sm:text-[11px] text-amber-600 font-semibold mt-1 whitespace-nowrap truncate">Today (<?php echo date('jS F, Y'); ?>)</span>
      </div>
    </div>

    <div class="flex flex-col gap-3">
      <!-- Department Filter Dropdown -->
      <div class="relative w-full sm:w-64">
        <select id="select-la-dept"
          style="-webkit-appearance: none !important; -moz-appearance: none !important; appearance: none !important;"
          class="Aurelia-input w-full text-xs py-2 pl-3.5 pr-10 font-semibold cursor-pointer bg-white dark:bg-slate-800 text-slate-800 dark:text-white rounded-full border border-[#E5E5E5] dark:border-slate-700 shadow-xs focus:outline-none">
          <option value="all" selected>All Staff (2)</option>
          <option value="front">Front Office (2)</option>
          <option value="culinary">Culinary (0)</option>
          <option value="fnb">F&B Dining (0)</option>
          <option value="hk">Housekeeping (0)</option>
        </select>
        <div class="pointer-events-none absolute inset-y-0 right-3.5 flex items-center text-slate-500 dark:text-slate-400">
          <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
          </svg>
        </div>
      </div>
      <div class="relative w-full">
        <input type="text" id="input-la-search" class="Aurelia-input w-full text-xs pl-9 font-medium" placeholder="Search employee...">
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
              <th class="py-3 px-4">Employee ID</th>
              <th class="py-3 px-4">Employee & Role</th>
              <th class="py-3 px-4">Department</th>
              <th class="py-3 px-4">Casual Leave (CL)</th>
              <th class="py-3 px-4">Sick Leave (SL)</th>
              <th class="py-3 px-4">Earned Leave (EL)</th>
              <th class="py-3 px-4">Comp Off (CO)</th>
              <th class="py-3 px-4 font-bold text-slate-900">Total Balance</th>
            </tr>
          </thead>
          <tbody id="page-la-tbody" class="divide-y divide-slate-100">
            <tr class="hover:bg-slate-50 transition-colors" data-dept="front" id="row-emp-2026-01">
              <td class="py-3.5 px-4 whitespace-nowrap">
                <span class="px-2.5 py-1 rounded text-xs font-mono font-bold bg-[#FCA311] text-black inline-block shadow-2xs">EMP-2026-01</span>
              </td>
              <td class="py-3.5 px-4" id="name-cell-emp-01">
                <div class="flex items-center space-x-3">
                  <img src="../assets/img/avatar-female.png" alt="Shraoshi Basak" class="w-8 h-8 md:w-9 md:h-9 rounded-xl object-cover shadow-xs border border-white/60 dark:border-slate-700 flex-shrink-0">
                  <div id="name-text-emp-01">
                    <div class="font-bold text-slate-900">Shraoshi Basak</div>
                    <div class="text-[11px] text-slate-400">Front Desk Supervisor</div>
                  </div>
                </div>
              </td>
              <td class="py-3.5 px-4 whitespace-nowrap"><span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 whitespace-nowrap inline-flex items-center">Front Office</span></td>
              <td class="py-3.5 px-4" id="cl-cell-emp-01"><span class="font-bold text-emerald-600">2</span> / 12 used</td>
              <td class="py-3.5 px-4"><span class="font-bold text-emerald-600">0</span> / 8 used</td>
              <td class="py-3.5 px-4"><span class="font-bold text-emerald-600">5</span> / 15 used</td>
              <td class="py-3.5 px-4">2 Days</td>
              <td class="py-3.5 px-4 font-bold text-sky-600 text-sm" id="bal-cell-emp-01">22 Days</td>
            </tr>
            <tr class="hover:bg-slate-50" data-dept="front" id="row-emp-2026-02">
              <td class="py-3.5 px-4 whitespace-nowrap">
                <span class="px-2.5 py-1 rounded text-xs font-mono font-bold bg-[#FCA311] text-black inline-block shadow-2xs">EMP-2026-02</span>
              </td>
              <td class="py-3.5 px-4">
                <div class="flex items-center space-x-3">
                  <img src="../assets/img/avatar-male.png" alt="Piyush Barua" class="w-8 h-8 md:w-9 md:h-9 rounded-xl object-cover shadow-xs border border-white/60 dark:border-slate-700 flex-shrink-0">
                  <div>
                    <div class="font-bold text-slate-900">Piyush Barua</div>
                    <div class="text-[11px] text-slate-400">Senior Concierge</div>
                  </div>
                </div>
              </td>
              <td class="py-3.5 px-4 whitespace-nowrap"><span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 whitespace-nowrap inline-flex items-center">Front Office</span></td>
              <td class="py-3.5 px-4"><span class="font-bold text-emerald-600">3</span> / 12 used</td>
              <td class="py-3.5 px-4"><span class="font-bold text-emerald-600">1</span> / 8 used</td>
              <td class="py-3.5 px-4"><span class="font-bold text-emerald-600">4</span> / 15 used</td>
              <td class="py-3.5 px-4">2 Days</td>
              <td class="py-3.5 px-4 font-bold text-sky-600 text-sm">21 Days</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="px-2.5 py-2 sm:p-3.5 border-t border-slate-100 flex items-center justify-between gap-1.5 sm:gap-2 text-[8.5px] sm:text-xs text-slate-400">
        <span id="la-showing-count" class="whitespace-nowrap flex-shrink-0">Showing 2 of 2 Staff Records</span>
        <span class="whitespace-nowrap flex-shrink-0 text-right">Aurelia Hospitality Labor Standards 2026</span>
      </div>
    </div>

  </section>
</div>

<?php require_once dirname(__DIR__) . '/assets/footer/footer.php'; ?>