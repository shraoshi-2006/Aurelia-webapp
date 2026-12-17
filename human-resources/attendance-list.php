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
      box-shadow: none !important;
      border-radius: 24px !important;
      transition: border-color 0.4s ease, min-height 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

#auth-card-frame:hover {
      border-color: #1f3660 !important;
      box-shadow: none !important;
    }

/* Iconic Sweeping Curved Shapes from the Instagram Reel */
    .card-curved-shape {
      position: absolute;
      right: 0;
      top: 0;
      width: 50%;
      height: 100%;
      background: linear-gradient(135deg, #14213d 0%, #1f3660 48%, #0b1324 100%);
      border-left: 3px solid rgba(255, 255, 255, 0.42);
      box-shadow: none !important;
      border-radius: 0;
      transform: rotate(0deg) skewY(0deg);
      transform-origin: bottom right;
      transition: transform 1.25s cubic-bezier(0.65, 0, 0.35, 1);
      pointer-events: none;
      z-index: 2;
    }

.card-curved-shape2 {
      position: absolute;
      left: 0;
      bottom: 0;
      width: 50%;
      height: 100%;
      background: linear-gradient(315deg, #14213d 0%, #1f3660 48%, #0b1324 100%);
      border-right: 3px solid rgba(255, 255, 255, 0.42);
      box-shadow: none !important;
      border-radius: 0;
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
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Employee / HR Member *</label>
          <select id="att-emp-id" name="emp_id" required class="Aurelia-input w-full text-xs font-medium">
            <option value="">Loading staff &amp; HR...</option>
          </select>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Attendance Date *</label>
            <input type="date" id="att-date" name="att_date" required class="Aurelia-input w-full text-xs font-mono">
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Status</label>
            <select id="att-status" name="status" class="Aurelia-input w-full text-xs font-semibold">
              <option value="Present">Present</option>
              <option value="Late">Late</option>
              <option value="Half Day">Half Day</option>
              <option value="On Leave">On Leave</option>
              <option value="Absent">Absent</option>
            </select>
          </div>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div><label class="block text-xs font-bold text-slate-700 mb-1">Clock-In Time</label><input type="time" id="att-check-in" name="check_in" class="Aurelia-input w-full text-xs font-mono" value="09:00"></div>
          <div><label class="block text-xs font-bold text-slate-700 mb-1">Clock-Out Time</label><input type="time" id="att-check-out" name="check_out" min="09:01" class="Aurelia-input w-full text-xs font-mono" value=""></div>
        </div>
        <p id="att-time-error" class="hidden text-[11px] font-semibold text-rose-600 -mt-2"></p>
        <div><label class="block text-xs font-bold text-slate-700 mb-1">Adjustment Reason / Notes</label><textarea id="att-notes" name="notes" class="Aurelia-input w-full text-xs" rows="2" placeholder="Biometric scan failure / duty outside..."></textarea></div>
        <div class="flex items-center justify-end space-x-2.5 pt-3 border-t border-slate-100">
          <button type="button" class="btn-Aurelia-secondary text-xs py-2 px-4 btn-close-modal">Cancel</button>
          <button type="submit" id="btn-submit-manual-punch" class="btn-Aurelia-primary text-xs py-2 px-4">Log Punch</button>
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
      let attendanceRecords = [];
      let totalStaffCount = 0;

      function escHtml(val) {
        return String(val ?? '')
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;');
      }

      function formatTime12(timeStr) {
        if (!timeStr) return 'In Progress';
        const parts = String(timeStr).split(':');
        const h = parseInt(parts[0], 10);
        const m = parseInt(parts[1] || '0', 10);
        if (isNaN(h) || isNaN(m)) return escHtml(timeStr);
        const ampm = h >= 12 ? 'PM' : 'AM';
        const h12 = h % 12 || 12;
        return `${String(h12).padStart(2, '0')}:${String(m).padStart(2, '0')} ${ampm}`;
      }

      function calcHoursHtml(inTime, outTime) {
        if (!inTime || !outTime) {
          return '<span class="text-xs text-slate-400 font-medium">—</span>';
        }
        const [ih, im] = inTime.split(':').map(n => parseInt(n, 10));
        const [oh, om] = outTime.split(':').map(n => parseInt(n, 10));
        let diffMins = (oh * 60 + om) - (ih * 60 + im);
        if (diffMins < 0) diffMins += 24 * 60;
        const hrs = Math.floor(diffMins / 60);
        const mins = diffMins % 60;
        return `
          <span class="inline-flex items-center">
            <span>${hrs}h</span>
            <sup class="ml-1 -top-1 inline-flex items-center justify-center px-1.5 py-0.5 rounded-full text-[10px] font-extrabold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 leading-none shadow-2xs select-none">${mins}<span class="text-[8.5px] font-bold ml-0.5 opacity-80">m</span></sup>
          </span>
        `;
      }

      function getShiftBucket(shiftStr) {
        const s = String(shiftStr || '').toLowerCase();
        if (s.includes('night')) return 'night';
        if (s.includes('evening')) return 'evening';
        return 'morning';
      }

      function validateAttendanceTimes(checkIn, checkOut) {
        const inStr = String(checkIn || '').trim();
        const outStr = String(checkOut || '').trim();
        if (!outStr) return '';
        if (!inStr) return 'Clock-In time is required when Clock-Out time is set.';

        const [ih, im] = inStr.split(':').map(n => parseInt(n, 10));
        const [oh, om] = outStr.split(':').map(n => parseInt(n, 10));
        if (Number.isNaN(ih) || Number.isNaN(im) || Number.isNaN(oh) || Number.isNaN(om)) {
          return 'Please enter valid Clock-In and Clock-Out times.';
        }

        const inMins = ih * 60 + im;
        const outMins = oh * 60 + om;
        if (outMins === inMins) {
          return 'Clock-Out time cannot be the same as Clock-In time.';
        }
        if (outMins < inMins) {
          const overnightMins = (24 * 60 - inMins) + outMins;
          // Allow overnight shift only if check-in is 6:00 PM or later and shift <= 14 hours
          if (inMins < 18 * 60 || overnightMins > 14 * 60) {
            return 'Clock-Out time cannot be earlier than Clock-In time (did you mean PM instead of AM?).';
          }
        }
        return '';
      }

      function syncAttendanceTimeHints() {
        const inStr = String($('#att-check-in').val() || '').trim();
        const outStr = String($('#att-check-out').val() || '').trim();
        if (inStr) {
          const [ih, im] = inStr.split(':').map(n => parseInt(n, 10));
          const inMins = (!Number.isNaN(ih) && !Number.isNaN(im)) ? (ih * 60 + im) : 0;
          if (inMins < 18 * 60) {
            $('#att-check-out').attr('min', inStr);
          } else {
            $('#att-check-out').removeAttr('min');
          }
        } else {
          $('#att-check-out').removeAttr('min');
        }

        const errMsg = validateAttendanceTimes(inStr, outStr);
        const $err = $('#att-time-error');
        if (errMsg) {
          $err.text(errMsg).removeClass('hidden');
          $('#att-check-out').addClass('border-rose-500');
        } else {
          $err.addClass('hidden').text('');
          $('#att-check-out').removeClass('border-rose-500');
        }
        return errMsg;
      }

      function getStatusBadge(status) {
        if (status === 'Late') return '<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 whitespace-nowrap inline-flex items-center">Late</span>';
        if (status === 'On Leave') return '<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-sky-100 text-sky-800 whitespace-nowrap inline-flex items-center">On Leave</span>';
        if (status === 'Absent') return '<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800 whitespace-nowrap inline-flex items-center">Absent</span>';
        if (status === 'Half Day') return '<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-purple-100 text-purple-800 whitespace-nowrap inline-flex items-center">Half Day</span>';
        return '<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 whitespace-nowrap inline-flex items-center">Present</span>';
      }

      function filterAttendanceTable() {
        const sh = $('#select-al-shift').val();
        const tp = $('#select-al-type').val() || 'all';
        const q = ($('#input-al-search').val() || '').toLowerCase().trim();
        let visibleCount = 0;
        $('#page-al-tbody tr').each(function() {
          const rowShift = $(this).attr('data-shift');
          const rowType = $(this).attr('data-type') || 'emp';
          const matchesShift = (sh === 'all' || rowShift === sh);
          const matchesType = (tp === 'all' || rowType === tp);
          const matchesSearch = !q || $(this).text().toLowerCase().includes(q);
          const show = matchesShift && matchesType && matchesSearch;
          $(this).toggle(show);
          if (show) visibleCount++;
        });
        $('#al-showing-count').text(`Showing ${visibleCount} of ${attendanceRecords.length} Punch Records`);
      }

      function renderAttendanceRows() {
        const $tbody = $('#page-al-tbody');
        $tbody.empty();

        const presentCount = attendanceRecords.filter(r => r.status === 'Present' || r.status === 'Late' || r.status === 'Half Day').length;
        const lateCount = attendanceRecords.filter(r => r.status === 'Late').length;
        const punctualCount = attendanceRecords.filter(r => r.status === 'Present').length;
        const leaveCount = attendanceRecords.filter(r => r.status === 'On Leave' || r.status === 'Absent').length;
        const denom = Math.max(totalStaffCount, attendanceRecords.length, 1);
        const rate = attendanceRecords.length > 0 ? ((presentCount / denom) * 100).toFixed(1) : '0.0';

        $('#al-stat-present').text(`${presentCount} / ${totalStaffCount || attendanceRecords.length} Staff`);
        $('#al-stat-rate').text(`${rate}% Attendance Rate`);
        $('#al-stat-punctual').text(`${punctualCount} Staff`);
        $('#al-stat-late').text(`${lateCount} Staff`);
        $('#al-stat-leave').text(`${leaveCount} Staff`);

        if (attendanceRecords.length === 0) {
          $('#page-al-empty').removeClass('hidden');
          $('#al-showing-count').text('Showing 0 of 0 Punch Records');
          return;
        }
        $('#page-al-empty').addClass('hidden');

        attendanceRecords.forEach(r => {
          const bucket = getShiftBucket(r.shift);
          const isFemale = /shraoshi|tanvi|priya|ananya|neha|adaline|elena|sophia/i.test(r.emp_name || '');
          const avatarFile = isFemale ? 'avatar-female.png' : 'avatar-male.png';
          const outDisplay = r.check_out ? formatTime12(r.check_out) : 'In Progress';
          const outClass = r.check_out ? 'text-slate-900 font-bold' : 'text-slate-500';
          const isHrRow = r.roster_type === 'hr' || /^HR-/i.test(String(r.emp_code || ''));
          const codeBadgeCls = isHrRow ? 'bg-[#14213D] text-[#FCA311]' : 'bg-[#FCA311] text-black';

          $tbody.append(`
            <tr class="hover:bg-slate-50" data-id="${escHtml(r.id)}" data-shift="${bucket}" data-type="${isHrRow ? 'hr' : 'emp'}">
              <td class="py-3.5 px-2.5 lg:px-3 whitespace-nowrap"><span class="px-2.5 py-1 rounded text-xs font-mono font-bold ${codeBadgeCls} inline-block shadow-2xs whitespace-nowrap">${escHtml(r.emp_code || r.emp_id)}</span></td>
              <td class="py-3.5 px-2.5 lg:px-3 whitespace-nowrap text-left">
                <div class="flex items-center space-x-2.5">
                  <img src="../assets/img/${avatarFile}" alt="${escHtml(r.emp_name)}" class="w-8 h-8 md:w-9 md:h-9 rounded-xl object-cover shadow-xs border border-white/60 dark:border-slate-700 flex-shrink-0">
                  <div class="whitespace-nowrap">
                    <div class="font-bold text-slate-900 whitespace-nowrap">${escHtml(r.emp_name)}</div>
                    <div class="text-[11px] text-slate-400 whitespace-nowrap">${escHtml(r.role)} • ${escHtml(r.att_date)}</div>
                  </div>
                </div>
              </td>
              <td class="py-3.5 px-2.5 lg:px-3 whitespace-nowrap"><span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 whitespace-nowrap inline-flex items-center">${escHtml(r.department)}</span></td>
              <td class="py-3.5 px-2.5 lg:px-3 font-medium text-slate-600 whitespace-nowrap">${escHtml(r.shift || 'Morning')}</td>
              <td class="py-3.5 px-2.5 lg:px-3 font-mono font-bold text-emerald-600 whitespace-nowrap">${r.check_in ? formatTime12(r.check_in) : '—'}</td>
              <td class="py-3.5 px-2.5 lg:px-3 font-mono ${outClass} whitespace-nowrap">${outDisplay}</td>
              <td class="py-3.5 px-2.5 lg:px-3 font-bold text-slate-900 whitespace-nowrap">${calcHoursHtml(r.check_in, r.check_out)}</td>
              <td class="py-3.5 px-2.5 lg:px-3 text-center whitespace-nowrap">${getStatusBadge(r.status)}</td>
              <td class="py-3.5 px-2.5 lg:px-3 text-center whitespace-nowrap">
                <button type="button" class="text-slate-400 hover:text-[#FCA311] p-1 btn-edit-punch" data-id="${escHtml(r.id)}" title="Adjust Punch">
                  <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                  </svg>
                </button>
                <button type="button" class="text-rose-400 hover:text-rose-600 p-1 btn-delete-punch" data-id="${escHtml(r.id)}" title="Delete Record">
                  <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                  </svg>
                </button>
              </td>
            </tr>
          `);
        });

        filterAttendanceTable();
      }

      function loadStaffDropdown() {
        $.ajax({
          url: '../assets/api/attendance.php?mode=roster',
          method: 'GET',
          dataType: 'json',
          success: function(res) {
            if (res && res.success && Array.isArray(res.data)) {
              totalStaffCount = res.data.length;
              const $sel = $('#att-emp-id');
              $sel.empty();
              if (res.data.length === 0) {
                $sel.append('<option value="">No staff or HR in DB</option>');
              } else {
                const emps = res.data.filter(s => s.roster_type !== 'hr');
                const hrs = res.data.filter(s => s.roster_type === 'hr');
                if (emps.length) {
                  const $ogEmp = $('<optgroup label="Employees"></optgroup>');
                  emps.forEach(s => {
                    const val = s.person_key || ('emp:' + s.id);
                    $ogEmp.append(`<option value="${escHtml(val)}">${escHtml(s.name)} (${escHtml(s.emp_code || s.id)})</option>`);
                  });
                  $sel.append($ogEmp);
                }
                if (hrs.length) {
                  const $ogHr = $('<optgroup label="HR Team"></optgroup>');
                  hrs.forEach(h => {
                    const val = h.person_key || ('hr:' + h.id);
                    $ogHr.append(`<option value="${escHtml(val)}">${escHtml(h.name)} (${escHtml(h.emp_code || h.id)})</option>`);
                  });
                  $sel.append($ogHr);
                }
              }
              if (attendanceRecords.length > 0) {
                renderAttendanceRows();
              }
            }
          }
        });
      }

      function loadAttendanceFromApi() {
        $.ajax({
          url: '../assets/api/attendance.php',
          method: 'GET',
          dataType: 'json',
          success: function(res) {
            if (res && res.success && Array.isArray(res.data)) {
              attendanceRecords = res.data;
              renderAttendanceRows();
            }
          }
        });
      }
      window.loadAttendanceFromApi = loadAttendanceFromApi;

      loadStaffDropdown();
      loadAttendanceFromApi();

      $('#select-al-shift, #select-al-type').on('change', filterAttendanceTable);
      $('#input-al-search').on('input', filterAttendanceTable);

      $('#btn-manual-punch').on('click', function() {
        $('#att-date').val(new Date().toISOString().slice(0, 10));
        $('#att-status').val('Present');
        $('#att-check-in').val('09:00');
        $('#att-check-out').val('');
        $('#att-notes').val('');
        syncAttendanceTimeHints();
        $('#modal-manual-punch').removeClass('hidden');
      });

      $(document).on('click', '.btn-edit-punch', function() {
        const id = parseInt($(this).data('id'), 10);
        const rec = attendanceRecords.find(r => parseInt(r.id, 10) === id);
        if (rec) {
          $('#att-emp-id').val(String(rec.person_key || ('emp:' + rec.emp_id)));
          $('#att-date').val(rec.att_date || new Date().toISOString().slice(0, 10));
          $('#att-status').val(rec.status || 'Present');
          $('#att-check-in').val(rec.check_in ? String(rec.check_in).slice(0, 5) : '');
          $('#att-check-out').val(rec.check_out ? String(rec.check_out).slice(0, 5) : '');
          $('#att-notes').val(rec.notes || '');
        }
        syncAttendanceTimeHints();
        $('#modal-manual-punch').removeClass('hidden');
      });

      $('#att-check-in, #att-check-out').on('input change', syncAttendanceTimeHints);

      $(document).on('click', '.btn-delete-punch', function() {
        const id = parseInt($(this).data('id'), 10) || 0;
        if (!id || !confirm('Delete this attendance record from MySQL?')) return;
        $.ajax({
          url: '../assets/api/attendance.php',
          method: 'POST',
          dataType: 'json',
          data: { action: 'delete', id: id },
          success: function(res) {
            if (res && res.success) {
              if (typeof showToast === 'function') showToast('Attendance record deleted.', 'success');
              loadAttendanceFromApi();
            }
          }
        });
      });

      $('.btn-close-modal').on('click', function() { $('#modal-manual-punch').addClass('hidden'); });

      $('#form-manual-punch').on('submit', function(e) {
        e.preventDefault();
        const timeError = syncAttendanceTimeHints();
        if (timeError) {
          if (typeof showToast === 'function') showToast(timeError, 'error');
          return;
        }
        const $form = $(this);
        const $btn = $('#btn-submit-manual-punch');
        $btn.prop('disabled', true).text('Saving...');

        $.ajax({
          url: '../assets/api/attendance.php',
          method: 'POST',
          data: $form.serialize(),
          dataType: 'json',
          success: function(res) {
            if (res && res.success) {
              $('#modal-manual-punch').addClass('hidden');
              if (typeof window.AureliaNotifications !== 'undefined') {
                const punchStaff = $('#att-emp-id option:selected').text() || 'Staff Member';
                window.AureliaNotifications.push({
                  title: 'Attendance Punch Updated',
                  description: `Attendance punch saved to MySQL (${punchStaff}).`,
                  category: 'System',
                  module: 'Attendance Management',
                  recordId: 'ATT-PUNCH',
                  actionLabel: 'View Attendance',
                  actionUrl: 'human-resources/attendance-list.php',
                  important: false,
                  dedupeKey: `att-punch-${Date.now()}`
                });
              }
              if (typeof showToast === 'function') showToast('Attendance punch saved to MySQL!', 'success');
              loadAttendanceFromApi();
            } else if (typeof showToast === 'function') {
              showToast((res && res.message) || 'Failed to save attendance.', 'error');
            }
          },
          error: function(xhr) {
            const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Server error while saving attendance.';
            if (typeof showToast === 'function') showToast(msg, 'error');
          },
          complete: function() {
            $btn.prop('disabled', false).text('Log Punch');
          }
        });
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

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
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
      <div class="flex flex-wrap items-center gap-2.5">
        <!-- Shift Filter Dropdown -->
        <div class="relative w-full sm:w-56">
          <select id="select-al-shift"
            style="-webkit-appearance: none !important; -moz-appearance: none !important; appearance: none !important;"
            class="Aurelia-input w-full text-xs py-2 pl-3.5 pr-10 font-semibold cursor-pointer bg-white dark:bg-slate-800 text-slate-800 dark:text-white rounded-full border border-[#E5E5E5] dark:border-slate-700 shadow-xs focus:outline-none">
            <option value="all" selected>All Shifts</option>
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
        <!-- Roster Type Filter Dropdown (Employees & HR) -->
        <div class="relative w-full sm:w-56">
          <select id="select-al-type"
            style="-webkit-appearance: none !important; -moz-appearance: none !important; appearance: none !important;"
            class="Aurelia-input w-full text-xs py-2 pl-3.5 pr-10 font-semibold cursor-pointer bg-white dark:bg-slate-800 text-slate-800 dark:text-white rounded-full border border-[#E5E5E5] dark:border-slate-700 shadow-xs focus:outline-none">
            <option value="all" selected>All (Employees &amp; HR)</option>
            <option value="emp">Employees Only (EMP)</option>
            <option value="hr">HR Team Only (HR)</option>
          </select>
          <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-slate-500 dark:text-slate-400">
            <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
            </svg>
          </div>
        </div>
      </div>
      <div class="relative w-full">
        <input type="text" id="input-al-search" class="Aurelia-input w-full text-xs pl-9 font-medium" placeholder="Search by name, HR-2026-01, EMP-2026-01, or role...">
        <svg style="display:none !important;" class="w-4 h-4 stroke-current text-slate-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
        </svg>
      </div>
    </div>

    <div class="Aurelia-card p-0 overflow-hidden">
      <div class="overflow-x-auto overflow-y-auto" style="max-height: 305px;">
        <table class="w-full text-xs text-center">
          <thead class="bg-slate-50 dark:bg-slate-800 text-slate-500 font-semibold text-[11px] border-b border-slate-200 dark:border-slate-700 sticky top-0 z-10">
            <tr>
              <th class="py-3 px-2.5 lg:px-3 whitespace-nowrap">Staff / HR ID</th>
              <th class="py-3 px-2.5 lg:px-3 whitespace-nowrap text-left">Name &amp; Role</th>
              <th class="py-3 px-2.5 lg:px-3 whitespace-nowrap">Department</th>
              <th class="py-3 px-2.5 lg:px-3 whitespace-nowrap">Assigned Shift</th>
              <th class="py-3 px-2.5 lg:px-3 whitespace-nowrap">Punch In</th>
              <th class="py-3 px-2.5 lg:px-3 whitespace-nowrap">Punch Out</th>
              <th class="py-3 px-2.5 lg:px-3 whitespace-nowrap">Hours Logged</th>
              <th class="py-3 px-2.5 lg:px-3 text-center whitespace-nowrap">Status</th>
              <th class="py-3 px-2.5 lg:px-3 text-center whitespace-nowrap">Actions</th>
            </tr>
          </thead>
          <tbody id="page-al-tbody" class="divide-y divide-slate-100">
            <!-- Rendered dynamically from MySQL via ../assets/api/attendance.php -->
          </tbody>
        </table>
      </div>
      <div id="page-al-empty" class="p-8 text-center text-xs text-slate-400 hidden">
        No attendance punches recorded yet. Click "Manual Clock-In" to log a punch.
      </div>
      <div class="px-2.5 py-2 sm:p-3.5 border-t border-slate-100 flex items-center justify-between gap-1.5 sm:gap-2 text-[8.5px] sm:text-xs text-slate-400">
        <span id="al-showing-count" class="whitespace-nowrap flex-shrink-0">Showing 0 of 0 Punch Records</span>
        <span class="whitespace-nowrap flex-shrink-0 text-right">Aurelia Hospitality Labor Standards 2026</span>
      </div>
    </div>

  </section>
</div>

<?php require_once dirname(__DIR__) . '/assets/footer/footer.php'; ?>