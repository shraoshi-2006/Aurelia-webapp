<?php
$pageTitle = 'Daily Staff Attendance Roster | Aurelia Luxury Hotel & Restaurant';
$basePath = '../';
$activeNav = 'attendance-list';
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
<div id="modal-manual-punch" class="fixed inset-0 bg-[#14213D]/40 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
    <div class="Aurelia-card w-full max-w-md p-6 shadow-2xl relative">
      <div class="flex items-center justify-between pb-4 border-b border-slate-100">
        <h3 class="text-base font-bold text-slate-900">Manual Punch Entry</h3>
        <button type="button" class="text-slate-400 hover:text-slate-600 btn-close-modal cursor-pointer"><svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg></button>
      </div>
      <form id="form-manual-punch" class="space-y-4 pt-4">
        <div><label class="block text-xs font-bold text-slate-700 mb-1">Employee</label>
          <select class="Aurelia-input w-full text-xs font-medium">
            <option>Shraoshi Basak (EMP-2026-01)</option>
            <option>Piyush Barua (EMP-2026-02)</option>
          </select>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div><label class="block text-xs font-bold text-slate-700 mb-1">Clock-In Time</label><input type="time" class="Aurelia-input w-full text-xs font-mono" value="06:00"></div>
          <div><label class="block text-xs font-bold text-slate-700 mb-1">Clock-Out Time</label><input type="time" class="Aurelia-input w-full text-xs font-mono" value="14:00"></div>
        </div>
        <div><label class="block text-xs font-bold text-slate-700 mb-1">Adjustment Reason</label><textarea class="Aurelia-input w-full text-xs" rows="2" placeholder="Biometric scan failure / duty outside..."></textarea></div>
        <div class="flex items-center justify-end space-x-2.5 pt-3 border-t border-slate-100">
          <button type="button" class="btn-Aurelia-secondary text-xs py-2 px-4 btn-close-modal">Cancel</button>
          <button type="submit" class="btn-Aurelia-primary text-xs py-2 px-4">Log Punch</button>
        </div>
      </form>
    </div>
  </div>
HTML;
$pageScripts = <<<'HTML'
<script>
let isRosterPrinting = false;
    function printDutyRosterDirectly(e) {
      if (e) {
        if (typeof e.preventDefault === 'function') e.preventDefault();
        if (typeof e.stopImmediatePropagation === 'function') e.stopImmediatePropagation();
        if (typeof e.stopPropagation === 'function') e.stopPropagation();
      }
      if (isRosterPrinting) return false;
      isRosterPrinting = true;
      try {
        let $printArea = $('#print-invoice-area');
        if (!$printArea.length) {
          $printArea = $('<div>', { id: 'print-invoice-area', class: 'hidden' }).appendTo('body');
        }

        // Build roster rows from visible or all rows
        let rowsHtml = '';
        $('#page-al-tbody tr').each(function() {
          const empId = $(this).find('td:nth-child(1)').text().trim();
          const name = $(this).find('td:nth-child(2) .font-bold').text().trim();
          const role = $(this).find('td:nth-child(2) .text-\\[11px\\]').text().trim();
          const dept = $(this).find('td:nth-child(3)').text().trim();
          const shift = $(this).find('td:nth-child(4)').text().trim();
          const punchIn = $(this).find('td:nth-child(5)').text().trim();
          const punchOut = $(this).find('td:nth-child(6)').text().trim();
          const hours = $(this).find('td:nth-child(7)').text().trim();
          const status = $(this).find('td:nth-child(8)').text().trim();

          rowsHtml += `
            <tr style="border-bottom: 1px solid #e2e8f0;">
              <td style="padding: 6px 8px; font-family: monospace; font-weight: bold; font-size: 11px;">${empId}</td>
              <td style="padding: 6px 8px;">
                <div style="font-weight: bold; font-size: 11px; color: #0f172a;">${name}</div>
                <div style="font-size: 10px; color: #64748b;">${role}</div>
              </td>
              <td style="padding: 6px 8px; font-size: 11px; color: #334155;">${dept}</td>
              <td style="padding: 6px 8px; font-size: 10px; color: #334155;">${shift}</td>
              <td style="padding: 6px 8px; font-family: monospace; font-size: 10px; font-weight: bold; color: #047857;">${punchIn}</td>
              <td style="padding: 6px 8px; font-family: monospace; font-size: 10px; color: #334155;">${punchOut}</td>
              <td style="padding: 6px 8px; font-weight: bold; font-size: 11px; text-align: center;">${hours}</td>
              <td style="padding: 6px 8px; text-align: center; font-size: 10px; font-weight: bold;">${status}</td>
            </tr>
          `;
        });

        const rosterContent = `
          <div style="background: #ffffff; color: #0f172a; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: 11px; line-height: 1.4;">
            <!-- Header -->
            <div style="border-bottom: 2px solid #14213D; padding-bottom: 10px; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: flex-start;">
              <div>
                <h1 style="font-size: 16px; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; color: #14213D; margin: 0 0 2px 0;">Aurelia Luxury Hotel & Resorts</h1>
                <p style="font-size: 10px; color: #475569; margin: 0; font-weight: 600;">Department of Human Resources & Operations Management</p>
                <p style="font-size: 9px; color: #64748b; margin: 0;">Station Rd, City Center • Reg: HR-2026-HOSP-IND • hr@aureliahotel.com</p>
              </div>
              <div style="text-align: right;">
                <div style="display: inline-block; background: #14213D; color: #FCA311; font-size: 10px; font-family: monospace; font-weight: bold; padding: 2px 8px; border-radius: 4px;">REF: AUR/ROSTER/2026-11</div>
                <p style="font-size: 10px; color: #64748b; margin: 4px 0 0 0;">Date: <?php echo date('l, jS F, Y'); ?></p>
              </div>
            </div>

            <!-- Title & Operational Metrics -->
            <div style="margin-bottom: 12px; text-align: center;">
              <h2 style="font-size: 13px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; color: #0f172a; margin: 0 0 4px 0;">Daily Duty & Biometric Shift Attendance Roster</h2>
              <div style="display: flex; justify-content: space-between; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 6px 12px; font-size: 10px; font-weight: 600;">
                <span>Total Headcount: <strong style="color: #14213D;">2 Staff</strong></span>
                <span>Present on Duty: <strong style="color: #15803d;">2 Staff (100.0%)</strong></span>
                <span>Punctual: <strong style="color: #0284c7;">2 Staff</strong></span>
                <span>Late Arrival: <strong style="color: #b45309;">0 Staff</strong></span>
                <span>Approved Leave: <strong style="color: #475569;">0 Staff</strong></span>
              </div>
            </div>

            <!-- Shift Breakdown Bar -->
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 8px; margin-bottom: 12px; font-size: 10px;">
              <div style="border: 1px solid #e2e8f0; border-left: 3px solid #0284c7; padding: 6px 8px; border-radius: 4px; background: #f8fafc;">
                <strong style="color: #0284c7;">Morning Shift</strong> (06:00 - 14:00)<br>
                <span style="color: #475569;">2 Staff Scheduled • Active</span>
              </div>
              <div style="border: 1px solid #e2e8f0; border-left: 3px solid #7c3aed; padding: 6px 8px; border-radius: 4px; background: #f8fafc;">
                <strong style="color: #7c3aed;">Evening Shift</strong> (14:00 - 22:00)<br>
                <span style="color: #475569;">0 Staff Scheduled • Handover</span>
              </div>
              <div style="border: 1px solid #e2e8f0; border-left: 3px solid #334155; padding: 6px 8px; border-radius: 4px; background: #f8fafc;">
                <strong style="color: #334155;">Night Audit</strong> (22:00 - 06:00)<br>
                <span style="color: #475569;">0 Staff Scheduled • Upcoming</span>
              </div>
            </div>

            <!-- Table -->
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 14px; text-align: left; font-size: 10px;">
              <thead>
                <tr style="background: #f1f5f9; border-bottom: 2px solid #cbd5e1; color: #475569; font-size: 10px; text-transform: uppercase;">
                  <th style="padding: 6px 8px;">Emp ID</th>
                  <th style="padding: 6px 8px;">Employee & Role</th>
                  <th style="padding: 6px 8px;">Department</th>
                  <th style="padding: 6px 8px;">Assigned Shift</th>
                  <th style="padding: 6px 8px;">Clock In</th>
                  <th style="padding: 6px 8px;">Clock Out</th>
                  <th style="padding: 6px 8px; text-align: center;">Hours</th>
                  <th style="padding: 6px 8px; text-align: center;">Status</th>
                </tr>
              </thead>
              <tbody>
                ${rowsHtml}
              </tbody>
            </table>

            <!-- Signatures -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 32px; padding-top: 12px; border-top: 1px solid #e2e8f0; font-size: 10px;">
              <div>
                <div style="height: 28px; border-bottom: 1px solid #94a3b8; margin-bottom: 4px; display: flex; align-items: flex-end;">
                  <span style="font-family: serif; font-style: italic; color: #475569;">Shraoshi Basak</span>
                </div>
                <strong style="color: #0f172a; font-size: 11px;">Duty Manager / Shift Supervisor</strong><br>
                <span style="color: #64748b;">Prepared & Handed Over</span>
              </div>
              <div>
                <div style="height: 28px; border-bottom: 1px solid #94a3b8; margin-bottom: 4px; display: flex; align-items: flex-end;">
                  <span style="font-family: serif; font-style: italic; color: #475569;">Piyush Barua</span>
                </div>
                <strong style="color: #0f172a; font-size: 11px;">General Manager / Operations Head</strong><br>
                <span style="color: #64748b;">Verified & Approved for Compliance</span>
              </div>
            </div>
          </div>
        `;

        $printArea.html(rosterContent);
        $printArea.removeClass('hidden');

        window.print();

        setTimeout(function() {
          $printArea.addClass('hidden');
          $printArea.html('');
          isRosterPrinting = false;
        }, 1000);
      } catch (err) {
        isRosterPrinting = false;
      }
    }
    window.printDutyRosterDirectly = printDutyRosterDirectly;

    $(document).ready(function() {
      function filterAttendanceTable() {
        const sh = $('#select-al-shift').val();
        const q = ($('#input-al-search').val() || '').toLowerCase().trim();
        $('#page-al-tbody tr').each(function() {
          const rowShift = $(this).attr('data-shift');
          const matchesShift = (sh === 'all' || rowShift === sh);
          const matchesSearch = !q || $(this).text().toLowerCase().includes(q);
          $(this).toggle(matchesShift && matchesSearch);
        });
      }

      $('#select-al-shift').on('change', filterAttendanceTable);
      $('#input-al-search').on('input', filterAttendanceTable);
      $('#btn-manual-punch, .btn-edit-punch').on('click', function() { $('#modal-manual-punch').removeClass('hidden'); });
      $('.btn-close-modal').on('click', function() { $('#modal-manual-punch').addClass('hidden'); });
      $('#form-manual-punch').on('submit', function(e) {
        e.preventDefault();
        $('#modal-manual-punch').addClass('hidden');
        if (typeof window.AureliaNotifications !== 'undefined') {
          const punchStaff = $('#form-manual-punch select, #form-manual-punch input').first().val() || 'Staff Member';
          window.AureliaNotifications.push({
            title: 'Attendance Punch Updated',
            description: `Manual biometric attendance punch recorded (${punchStaff}).`,
            category: 'System',
            module: 'Attendance Management',
            recordId: 'ATT-PUNCH',
            actionLabel: 'View Attendance',
            actionUrl: 'human-resources/attendance-list.php',
            important: false,
            dedupeKey: `att-punch-${Date.now()}`
          });
        }
        if (typeof showToast === 'function') showToast('Biometric attendance punch updated successfully!', 'success');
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
  <section id="section-attendance-list" class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-3 gap-3 border-b border-slate-200">
      <div>
        <h2 class="text-lg font-bold text-slate-900">Daily Attendance & Biometric Roster</h2>
        <p class="text-xs text-slate-400">Live check-in feeds, shift assignments, and punch logs for hotel operations</p>
      </div>
      <div class="flex items-center space-x-2.5">
        <button type="button" id="btn-manual-punch" class="btn-Aurelia-primary text-xs py-2 px-3.5 flex items-center space-x-1.5 cursor-pointer">
          <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
          </svg>
          <span>Manual Clock-In</span>
        </button>
        <button type="button" id="btn-print-roster" class="btn-Aurelia-secondary text-xs py-2 px-3.5 flex items-center space-x-1.5 cursor-pointer" onclick="printDutyRosterDirectly(event)">
          <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.32 0c.268-.07.534-.144.798-.222A2.25 2.25 0 0020.25 15.6V10.5a2.25 2.25 0 00-2.25-2.25h-12A2.25 2.25 0 003.75 10.5v5.1a2.25 2.25 0 001.792 2.178c.264.078.53.152.798.222" />
          </svg>
          <span>Print Roster</span>
        </button>
      </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-4">
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-emerald-700 whitespace-nowrap truncate">Present on Duty</span>
        <div id="al-stat-present" class="text-sm sm:text-2xl font-black text-emerald-600 mt-1 whitespace-nowrap truncate">2 / 2 Staff</div>
        <span id="al-stat-rate" class="text-[10px] sm:text-[11px] text-emerald-600 font-semibold mt-1 whitespace-nowrap truncate">100.0% Attendance Rate</span>
      </div>
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-sky-700 whitespace-nowrap truncate">Punctual Check-ins</span>
        <div id="al-stat-punctual" class="text-sm sm:text-2xl font-black text-sky-600 mt-1 whitespace-nowrap truncate">2 Staff</div>
        <span class="text-[10px] sm:text-[11px] text-sky-600 font-semibold mt-1 whitespace-nowrap truncate">Within 10m Grace</span>
      </div>
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-amber-700 whitespace-nowrap truncate">Late Arrivals</span>
        <div id="al-stat-late" class="text-sm sm:text-2xl font-black text-amber-600 mt-1 whitespace-nowrap truncate">0 Staff</div>
        <span class="text-[10px] sm:text-[11px] text-amber-600 font-semibold mt-1 whitespace-nowrap truncate">15 min Threshold</span>
      </div>
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-slate-400 whitespace-nowrap truncate">Scheduled Off / Leave</span>
        <div id="al-stat-leave" class="text-sm sm:text-2xl font-black text-slate-900 mt-1 whitespace-nowrap truncate">0 Staff</div>
        <span class="text-[10px] sm:text-[11px] text-slate-400 font-medium mt-1 whitespace-nowrap truncate">Authorized Absences</span>
      </div>
    </div>

    <div class="flex flex-col gap-3">
      <!-- Shift Filter Dropdown -->
      <div class="relative w-full sm:w-64">
        <select id="select-al-shift"
          style="-webkit-appearance: none !important; -moz-appearance: none !important; appearance: none !important;"
          class="Aurelia-input w-full text-xs py-2 pl-3.5 pr-10 font-semibold cursor-pointer bg-white dark:bg-slate-800 text-slate-800 dark:text-white rounded-full border border-[#E5E5E5] dark:border-slate-700 shadow-xs focus:outline-none">
          <option value="all" selected>All Shifts (2)</option>
          <option value="morning">Morning (06:00 - 14:00)</option>
          <option value="evening">Evening (14:00 - 22:00)</option>
          <option value="night">Night Audit (22:00 - 06:00)</option>
        </select>
        <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-slate-500 dark:text-slate-400">
          <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
          </svg>
        </div>
      </div>
      <div class="relative w-full">
        <input type="text" id="input-al-search" class="Aurelia-input w-full text-xs pl-9 font-medium" placeholder="Search staff punch...">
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
              <th class="py-3 px-4 whitespace-nowrap">Employee ID</th>
              <th class="py-3 px-4">Employee</th>
              <th class="py-3 px-4">Department</th>
              <th class="py-3 px-4">Assigned Shift</th>
              <th class="py-3 px-4">Punch In</th>
              <th class="py-3 px-4">Punch Out</th>
              <th class="py-3 px-4">Hours Logged</th>
              <th class="py-3 px-4 text-center">Status</th>
              <th class="py-3 px-4 text-center">Actions</th>
            </tr>
          </thead>
          <tbody id="page-al-tbody" class="divide-y divide-slate-100">
            <tr class="hover:bg-slate-50" data-shift="morning">
              <td class="py-3.5 px-4 whitespace-nowrap"><span class="px-2.5 py-1 rounded text-xs font-mono font-bold bg-[#FCA311] text-black inline-block shadow-2xs">EMP-2026-01</span></td>
              <td class="py-3.5 px-4">
                <div class="flex items-center space-x-3">
                  <img src="../assets/img/avatar-female.png" alt="Shraoshi Basak" class="w-8 h-8 md:w-9 md:h-9 rounded-xl object-cover shadow-xs border border-white/60 dark:border-slate-700 flex-shrink-0">
                  <div>
                    <div class="font-bold text-slate-900">Shraoshi Basak</div>
                    <div class="text-[11px] text-slate-400">Front Desk Supervisor</div>
                  </div>
                </div>
              </td>
              <td class="py-3.5 px-4 whitespace-nowrap"><span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 whitespace-nowrap inline-flex items-center">Front Office</span></td>
              <td class="py-3.5 px-4 font-medium text-slate-600">Morning (07:00 - 15:30)</td>
              <td class="py-3.5 px-4 font-mono font-bold text-emerald-600">06:54 AM</td>
              <td class="py-3.5 px-4 font-mono text-slate-500">In Progress</td>
              <td class="py-3.5 px-4 font-bold text-slate-900 whitespace-nowrap">
                <span class="inline-flex items-center">
                  <span>7h</span>
                  <sup class="ml-1 -top-1 inline-flex items-center justify-center px-1.5 py-0.5 rounded-full text-[10px] font-extrabold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 leading-none shadow-2xs select-none">15<span class="text-[8.5px] font-bold ml-0.5 opacity-80">m</span></sup>
                </span>
              </td>
              <td class="py-3.5 px-4 text-center"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Present</span></td>
              <td class="py-3.5 px-4 text-center"><button class="text-slate-400 hover:text-[#FCA311] p-1 btn-edit-punch" title="Adjust Punch"><svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                  </svg></button></td>
            </tr>
            <tr class="hover:bg-slate-50" data-shift="morning">
              <td class="py-3.5 px-4 whitespace-nowrap"><span class="px-2.5 py-1 rounded text-xs font-mono font-bold bg-[#FCA311] text-black inline-block shadow-2xs">EMP-2026-02</span></td>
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
              <td class="py-3.5 px-4 font-medium text-slate-600">Morning (08:00 - 16:30)</td>
              <td class="py-3.5 px-4 font-mono font-bold text-emerald-600">07:54 AM</td>
              <td class="py-3.5 px-4 font-mono text-slate-900 font-bold">04:10 PM</td>
              <td class="py-3.5 px-4 font-bold text-slate-900 whitespace-nowrap">
                <span class="inline-flex items-center">
                  <span>8h</span>
                  <sup class="ml-1 -top-1 inline-flex items-center justify-center px-1.5 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-500 text-white leading-none shadow-xs select-none" title="Extra 16m overtime (Standard shift: 8h)">16<span class="text-[8.5px] font-bold ml-0.5 opacity-90">m</span></sup>
                </span>
              </td>
              <td class="py-3.5 px-4 text-center"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Present</span></td>
              <td class="py-3.5 px-4 text-center"><button class="text-slate-400 hover:text-[#FCA311] p-1 btn-edit-punch" title="Adjust Punch"><svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                  </svg></button></td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="px-2.5 py-2 sm:p-3.5 border-t border-slate-100 flex items-center justify-between gap-1.5 sm:gap-2 text-[8.5px] sm:text-xs text-slate-400">
        <span class="whitespace-nowrap flex-shrink-0">Showing 2 of 2 Punch Records</span>
        <span class="whitespace-nowrap flex-shrink-0 text-right">Aurelia Hospitality Labor Standards 2026</span>
      </div>
    </div>

  </section>
</div>

<?php require_once dirname(__DIR__) . '/assets/footer/footer.php'; ?>