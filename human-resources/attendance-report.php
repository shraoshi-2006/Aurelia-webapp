<?php
$pageTitle = 'Monthly Attendance Report | Aurelia Luxury Hotel & Restaurant';
$basePath = '../';
$activeNav = 'attendance-report';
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
$pageScripts = <<<'HTML'
<script>
// 1. Export Monthly Attendance Report to CSV
    function exportAttendanceReportCSV(e) {
      if (e) {
        if (typeof e.preventDefault === 'function') e.preventDefault();
        if (typeof e.stopPropagation === 'function') e.stopPropagation();
      }
      try {
        const headers = [
          "Employee ID",
          "Employee Name",
          "Designation",
          "Department",
          "Work Days",
          "Present Days",
          "Late Days",
          "Paid Leaves",
          "Absences",
          "Overtime",
          "Score %",
          "Compliance"
        ];

        const rows = [];
        $('#page-ar-tbody tr:visible').each(function() {
          const $cells = $(this).children('td:not(.bulk-cb-cell)');
          if ($cells.length < 11) return;
          const empId = $cells.eq(0).text().trim();
          const name = $cells.eq(1).find('.font-bold').text().trim() || $cells.eq(1).text().trim();
          const role = $cells.eq(1).find('.text-\\[11px\\], [class*="text-[11px]"]').text().trim();
          const dept = $cells.eq(2).text().trim();
          const sched = $cells.eq(3).text().trim();
          const present = $cells.eq(4).text().trim();
          const late = $cells.eq(5).text().trim();
          const leaves = $cells.eq(6).text().trim();
          const absent = $cells.eq(7).text().trim();
          const ot = $cells.eq(8).text().trim();
          const rate = $cells.eq(9).text().trim();
          const status = $cells.eq(10).text().trim();

          rows.push([
            `"${empId}"`,
            `"${name.replace(/"/g, '""')}"`,
            `"${role.replace(/"/g, '""')}"`,
            `"${dept.replace(/"/g, '""')}"`,
            `"${sched}"`,
            `"${present}"`,
            `"${late}"`,
            `"${leaves}"`,
            `"${absent}"`,
            `"${ot}"`,
            `"${rate}"`,
            `"${status}"`
          ]);
        });

        if (!rows.length) {
          if (typeof showToast === 'function') showToast('No attendance records found to export.', 'warning');
          return;
        }

        const periodSlug = ($('#select-ar-period option:selected').text() || 'Report').trim().replace(/[^a-zA-Z0-9]+/g, '_');
        const csvContent = 'data:text/csv;charset=utf-8,\uFEFF' + [headers.join(','), ...rows.map(r => r.join(','))].join('\n');
        const encodedUri = encodeURI(csvContent);
        const $link = $('<a>', { href: encodedUri, download: `Aurelia_Attendance_Report_${periodSlug}.csv` }).css('display', 'none').appendTo('body');
      $link[0].click();
      $link.remove();

        if (typeof showToast === 'function') {
          showToast('Monthly attendance CSV report exported successfully!', 'success');
        }
      } catch (err) {
        console.error(err);
        if (typeof showToast === 'function') showToast('Failed to export CSV report.', 'error');
      }
    }
    window.exportAttendanceReportCSV = exportAttendanceReportCSV;

    // 2. Print Formal Monthly Attendance & Overtime Audit Ledger
    let isLedgerPrinting = false;
    function printAttendanceLedgerDirectly(e) {
      if (e) {
        if (typeof e.preventDefault === 'function') e.preventDefault();
        if (typeof e.stopImmediatePropagation === 'function') e.stopImmediatePropagation();
        if (typeof e.stopPropagation === 'function') e.stopPropagation();
      }
      if (isLedgerPrinting) return false;
      isLedgerPrinting = true;
      try {
        let $printArea = $('#print-invoice-area');
        if (!$printArea.length) {
          $printArea = $('<div>', { id: 'print-invoice-area', class: 'hidden' }).appendTo('body');
        }

        let rowsHtml = '';
        let printCount = 0;
        const deptStats = {};
        $('#page-ar-tbody tr:visible').each(function() {
          const $cells = $(this).children('td:not(.bulk-cb-cell)');
          if ($cells.length < 11) return;
          printCount++;
          const empId = $cells.eq(0).text().trim();
          const name = $cells.eq(1).find('.font-bold').text().trim() || $cells.eq(1).text().trim();
          const role = $cells.eq(1).find('.text-\\[11px\\], [class*="text-[11px]"]').text().trim();
          const dept = $cells.eq(2).text().trim() || 'General';
          const sched = $cells.eq(3).text().trim();
          const present = $cells.eq(4).text().trim();
          const late = $cells.eq(5).text().trim();
          const leaves = $cells.eq(6).text().trim();
          const absent = $cells.eq(7).text().trim();
          const ot = $cells.eq(8).text().trim();
          const rate = $cells.eq(9).text().trim();
          const status = $cells.eq(10).text().trim();

          const rateNum = parseFloat(rate) || 0;
          const otNum = parseFloat(ot) || 0;
          if (!deptStats[dept]) deptStats[dept] = { sumRate: 0, count: 0, ot: 0 };
          deptStats[dept].sumRate += rateNum;
          deptStats[dept].count += 1;
          deptStats[dept].ot += otNum;

          rowsHtml += `
            <tr style="border-bottom: 1px solid #e2e8f0;">
              <td style="padding: 6px 8px; font-family: monospace; font-weight: bold; font-size: 11px;">${escapeHtml(empId)}</td>
              <td style="padding: 6px 8px;">
                <div style="font-weight: bold; font-size: 11px; color: #0f172a;">${escapeHtml(name)}</div>
                <div style="font-size: 10px; color: #64748b;">${escapeHtml(role)}</div>
              </td>
              <td style="padding: 6px 8px; font-size: 11px; color: #334155;">${escapeHtml(dept)}</td>
              <td style="padding: 6px 8px; text-align: center; font-weight: bold;">${escapeHtml(sched)}</td>
              <td style="padding: 6px 8px; text-align: center; font-weight: bold; color: #047857;">${escapeHtml(present)}</td>
              <td style="padding: 6px 8px; text-align: center; color: #64748b;">${escapeHtml(absent)} <span style="color:#d97706;">(${escapeHtml(late)}L)</span></td>
              <td style="padding: 6px 8px; text-align: center; color: #0284c7;">${escapeHtml(leaves)}</td>
              <td style="padding: 6px 8px; text-align: center; font-family: monospace; font-size: 10px;">${escapeHtml(ot)}</td>
              <td style="padding: 6px 8px; text-align: center; font-weight: bold; color: #047857;">${escapeHtml(rate)}</td>
              <td style="padding: 6px 8px; text-align: center; font-size: 10px; font-weight: bold;">${escapeHtml(status)}</td>
            </tr>
          `;
        });

        const periodVal = ($('#select-ar-period').val() || 'all').toUpperCase();
        const periodText = $('#select-ar-period option:selected').text().trim() || 'All Records';
        const kpiAvg = $('#ar-stat-avg').text().trim() || '0.0%';
        const kpiHours = $('#ar-stat-hours').text().trim() || '0.0 Hrs';
        const kpiOt = $('#ar-stat-ot').text().trim() || '0.0 Hours';
        const kpiPerfect = $('#ar-stat-perfect').text().trim() || '0 Staff';

        const deptEntries = Object.entries(deptStats).slice(0, 4);
        const deptBorders = ['#0f172a', '#b45309', '#0284c7', '#7c3aed'];
        const deptStripHtml = deptEntries.length
          ? deptEntries.map(([dName, dInfo], idx) => {
              const avgD = dInfo.count ? (dInfo.sumRate / dInfo.count).toFixed(1) : '0.0';
              return `
                <div style="border: 1px solid #e2e8f0; border-left: 3px solid ${deptBorders[idx % deptBorders.length]}; padding: 5px 8px; border-radius: 4px; background: #f8fafc;">
                  <strong>${escapeHtml(dName)}</strong><br>
                  <span style="color: #15803d; font-weight: bold;">${avgD}% Rate</span> • ${dInfo.ot.toFixed(1)} OT
                </div>`;
            }).join('')
          : '<div style="grid-column: 1 / -1; text-align:center; padding: 6px; color: #64748b; border: 1px dashed #cbd5e1; border-radius: 4px;">No departmental summary data for this period.</div>';

        const ledgerContent = `
          <div style="background: #ffffff; color: #0f172a; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: 11px; line-height: 1.4;">
            <!-- Header -->
            <div style="border-bottom: 2px solid #14213D; padding-bottom: 10px; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: flex-start;">
              <div>
                <h1 style="font-size: 16px; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; color: #14213D; margin: 0 0 2px 0;">Aurelia Luxury Hotel & Resorts</h1>
                <p style="font-size: 10px; color: #475569; margin: 0; font-weight: 600;">Department of Human Resources & Labor Governance</p>
                <p style="font-size: 9px; color: #64748b; margin: 0;">Station Rd, City Center • Reg: HR-2026-HOSP-IND • hr@aureliahotel.com</p>
              </div>
              <div style="text-align: right;">
                <div style="display: inline-block; background: #14213D; color: #FCA311; font-size: 10px; font-family: monospace; font-weight: bold; padding: 2px 8px; border-radius: 4px;">REF: AUR/ATTN-LEDGER/${escapeHtml(periodVal)}</div>
                <p style="font-size: 10px; color: #64748b; margin: 4px 0 0 0;">Audit Cycle: ${escapeHtml(periodText)}</p>
              </div>
            </div>

            <!-- Title & Operational Metrics -->
            <div style="margin-bottom: 12px; text-align: center;">
              <h2 style="font-size: 13px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; color: #0f172a; margin: 0 0 4px 0;">Monthly Attendance & Labor Compliance Audit Ledger</h2>
              <div style="display: flex; justify-content: space-between; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 6px 12px; font-size: 10px; font-weight: 600;">
                <span>Average Attendance: <strong style="color: #15803d;">${escapeHtml(kpiAvg)}</strong></span>
                <span>Total Man-Hours: <strong style="color: #0284c7;">${escapeHtml(kpiHours)}</strong></span>
                <span>Overtime Logged: <strong style="color: #b45309;">${escapeHtml(kpiOt)}</strong></span>
                <span>Perfect 100%: <strong style="color: #7c3aed;">${escapeHtml(kpiPerfect)}</strong></span>
                <span>Staff Included: <strong style="color: #475569;">${printCount} Staff</strong></span>
              </div>
            </div>

            <!-- Departmental Summary Strip -->
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; margin-bottom: 12px; font-size: 10px;">
              ${deptStripHtml}
            </div>

            <!-- Table -->
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 14px; text-align: left; font-size: 10px;">
              <thead>
                <tr style="background: #f1f5f9; border-bottom: 2px solid #cbd5e1; color: #475569; font-size: 10px; text-transform: uppercase;">
                  <th style="padding: 6px 8px;">Emp ID</th>
                  <th style="padding: 6px 8px;">Employee & Role</th>
                  <th style="padding: 6px 8px;">Dept</th>
                  <th style="padding: 6px 8px; text-align: center;">Sched</th>
                  <th style="padding: 6px 8px; text-align: center;">Present</th>
                  <th style="padding: 6px 8px; text-align: center;">Absent</th>
                  <th style="padding: 6px 8px; text-align: center;">Leaves</th>
                  <th style="padding: 6px 8px; text-align: center;">OT Hours</th>
                  <th style="padding: 6px 8px; text-align: center;">Rate %</th>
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
                <strong style="color: #0f172a; font-size: 11px;">Head of Human Resources</strong><br>
                <span style="color: #64748b;">Audited & Certified for Payroll Processing</span>
              </div>
              <div>
                <div style="height: 28px; border-bottom: 1px solid #94a3b8; margin-bottom: 4px; display: flex; align-items: flex-end;">
                  <span style="font-family: serif; font-style: italic; color: #475569;">Piyush Barua</span>
                </div>
                <strong style="color: #0f172a; font-size: 11px;">General Manager / Managing Director</strong><br>
                <span style="color: #64748b;">Approved for Operational Clearance</span>
              </div>
            </div>
          </div>
        `;

        $printArea.html(ledgerContent);
        $printArea.removeClass('hidden');

        window.print();

        setTimeout(function() {
          $printArea.addClass('hidden');
          $printArea.html('');
          isLedgerPrinting = false;
        }, 1000);
      } catch (err) {
        isLedgerPrinting = false;
      }
    }
    window.printAttendanceLedgerDirectly = printAttendanceLedgerDirectly;

    let arReportRows = [];

    function escapeHtml(str) {
      return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
    }

    function getDeptBadgeClass(dept) {
      const d = (dept || '').toLowerCase();
      if (d.includes('front')) return 'bg-blue-100 text-blue-800';
      if (d.includes('culinary') || d.includes('f&b') || d.includes('kitchen')) return 'bg-amber-100 text-amber-800';
      if (d.includes('housekeeping')) return 'bg-teal-100 text-teal-800';
      if (d.includes('security')) return 'bg-rose-100 text-rose-800';
      if (d.includes('account') || d.includes('hr') || d.includes('exec')) return 'bg-purple-100 text-purple-800';
      return 'bg-slate-100 text-slate-700';
    }

    function getComplianceBadge(workDays, score, late) {
      if (workDays <= 0) {
        return { label: 'No Logs', cls: 'bg-slate-100 text-slate-500' };
      }
      if (score >= 100 && late === 0) {
        return { label: 'Perfect 100%', cls: 'bg-purple-100 text-purple-800' };
      }
      if (score >= 92) {
        return { label: 'Exemplary', cls: 'bg-emerald-100 text-emerald-800' };
      }
      if (score >= 75) {
        return { label: 'On Track', cls: 'bg-amber-100 text-amber-800' };
      }
      return { label: 'Needs Review', cls: 'bg-rose-100 text-rose-800' };
    }

    function computeRowMetrics(row) {
      const workDays = Number(row.logged_days) || 0;
      const present = Number(row.present_days) || 0;
      const late = Number(row.late_days) || 0;
      const leaves = Number(row.leave_days) || 0;
      const absent = Number(row.absent_days) || 0;
      const totalMinutes = Number(row.total_minutes) || 0;
      const otMinutes = Number(row.overtime_minutes) || 0;

      const score = workDays > 0
        ? Math.min(100, ((present + late * 0.8 + leaves) / workDays) * 100)
        : 0;

      return {
        ...row,
        workDays,
        present,
        late,
        leaves,
        absent,
        totalHours: totalMinutes / 60,
        otHours: otMinutes / 60,
        score,
        compliance: getComplianceBadge(workDays, score, late)
      };
    }

    function updateArKpis(metricsList) {
      const periodLabel = ($('#select-ar-period option:selected').text() || 'Selected Period').trim();
      const totalStaff = metricsList.length;
      const loggedStaff = metricsList.filter(m => m.workDays > 0);
      const avgScore = loggedStaff.length
        ? loggedStaff.reduce((acc, m) => acc + m.score, 0) / loggedStaff.length
        : 0;
      const totalHours = metricsList.reduce((acc, m) => acc + m.totalHours, 0);
      const totalOt = metricsList.reduce((acc, m) => acc + m.otHours, 0);
      const perfectCount = metricsList.filter(m => m.workDays > 0 && m.score >= 100 && m.late === 0).length;

      $('#ar-stat-avg').text(avgScore.toFixed(1) + '%');
      $('#ar-stat-avg-note').text(
        !loggedStaff.length
          ? 'No attendance punches logged'
          : (avgScore >= 92 ? 'Exceeds 92% Benchmark' : 'Below 92% Benchmark')
      );
      $('#ar-stat-hours').text(totalHours.toFixed(1) + ' Hrs');
      $('#ar-stat-period-note').text(periodLabel + ' Run');
      $('#ar-stat-ot').text(totalOt.toFixed(1) + ' Hours');
      $('#ar-stat-perfect').text(perfectCount + ' Staff');
      $('#ar-showing-count').data('total', totalStaff);
    }

    function renderArTable(metricsList) {
      const $tbody = $('#page-ar-tbody');
      if (!metricsList.length) {
        $tbody.html(`
          <tr id="page-ar-empty">
            <td colspan="11" class="py-10 px-4 text-center text-slate-400 font-semibold text-xs">
              No active staff or attendance data found for this period.
            </td>
          </tr>
        `);
        updateShowingCount(0, 0);
        return;
      }

      const html = metricsList.map(m => {
        const name = m.emp_name || 'Unknown Staff';
        const initials = name.split(/\s+/).filter(Boolean).slice(0, 2).map(p => p[0].toUpperCase()).join('') || 'ST';
        const dept = m.department || 'General';
        const scoreCls = m.workDays <= 0
          ? 'text-slate-400'
          : (m.score >= 92 ? 'text-emerald-600' : (m.score >= 75 ? 'text-amber-600' : 'text-rose-600'));

        const isHrRow = m.roster_type === 'hr' || /^HR-/i.test(String(m.emp_code || ''));
        const codeBadgeCls = isHrRow ? 'bg-[#14213D] text-[#FCA311]' : 'bg-[#FCA311] text-black';

        return `
          <tr class="ar-data-row hover:bg-slate-50" data-type="${isHrRow ? 'hr' : 'emp'}" data-search="${escapeHtml((m.emp_code + ' ' + name + ' ' + (m.role || '') + ' ' + dept + ' ' + m.compliance.label).toLowerCase())}">
            <td class="py-3.5 px-4 whitespace-nowrap"><span class="px-2.5 py-1 rounded text-xs font-mono font-bold ${codeBadgeCls} inline-block shadow-2xs">${escapeHtml(m.emp_code || ('EMP-' + m.emp_id))}</span></td>
            <td class="py-3.5 px-4 whitespace-nowrap text-left">
              <div class="flex items-center space-x-3">
                <div class="w-8 h-8 md:w-9 md:h-9 rounded-xl bg-[#14213D] text-[#FCA311] font-bold text-xs flex items-center justify-center flex-shrink-0 shadow-xs">${escapeHtml(initials)}</div>
                <div>
                  <div class="font-bold text-slate-900">${escapeHtml(name)}</div>
                  <div class="text-[11px] text-slate-400">${escapeHtml(m.role || 'Staff Member')}</div>
                </div>
              </div>
            </td>
            <td class="py-3.5 px-4 whitespace-nowrap text-left"><span class="px-2.5 py-1 rounded-full text-[10px] font-bold ${getDeptBadgeClass(dept)} whitespace-nowrap inline-flex items-center">${escapeHtml(dept)}</span></td>
            <td class="py-3.5 px-4 text-center font-bold whitespace-nowrap">${m.workDays}</td>
            <td class="py-3.5 px-4 text-center font-bold text-emerald-600 whitespace-nowrap">${m.present}</td>
            <td class="py-3.5 px-4 text-center ${m.late > 0 ? 'text-amber-600 font-semibold' : 'text-slate-500'} whitespace-nowrap">${m.late}</td>
            <td class="py-3.5 px-4 text-center text-sky-600 font-semibold whitespace-nowrap">${m.leaves}</td>
            <td class="py-3.5 px-4 text-center ${m.absent > 0 ? 'text-rose-600 font-semibold' : 'text-slate-400'} whitespace-nowrap">${m.absent}</td>
            <td class="py-3.5 px-4 text-center font-mono whitespace-nowrap">${m.otHours.toFixed(1)} hrs</td>
            <td class="py-3.5 px-4 text-center font-bold ${scoreCls} whitespace-nowrap">${m.score.toFixed(1)}%</td>
            <td class="py-3.5 px-4 text-center whitespace-nowrap"><span class="px-2.5 py-1 rounded-full text-[10px] font-bold ${m.compliance.cls} whitespace-nowrap inline-flex items-center">${escapeHtml(m.compliance.label)}</span></td>
          </tr>
        `;
      }).join('');

      $tbody.html(html);
      applyArSearchFilter();
    }

    function updateShowingCount(visibleCount, totalCount) {
      $('#ar-showing-count').text(`Showing ${visibleCount} of ${totalCount} Staff Summaries`);
    }

    function applyArSearchFilter() {
      const q = ($('#input-ar-search').val() || '').trim().toLowerCase();
      const tp = $('#select-ar-type').val() || 'all';
      const $rows = $('#page-ar-tbody tr.ar-data-row');
      let visible = 0;
      $rows.each(function() {
        const hay = String($(this).attr('data-search') || $(this).text()).toLowerCase();
        const rowType = $(this).attr('data-type') || 'emp';
        const show = (!q || hay.includes(q)) && (tp === 'all' || rowType === tp);
        $(this).toggle(show);
        if (show) visible++;
      });
      updateShowingCount(visible, $rows.length);
    }

    function loadAttendanceReport(month) {
      const targetMonth = month || $('#select-ar-period').val() || 'all';
      $('#page-ar-tbody').html(`
        <tr>
          <td colspan="11" class="py-8 px-4 text-center text-slate-400 font-semibold text-xs">
            Loading live attendance report...
          </td>
        </tr>
      `);

      $.ajax({
        url: '../assets/api/attendance.php',
        method: 'GET',
        data: { mode: 'report', month: targetMonth },
        dataType: 'json',
        success: function(res) {
          if (!res || !res.success) {
            if (typeof showToast === 'function') showToast((res && res.error) || 'Failed to load attendance report.', 'error');
            renderArTable([]);
            updateArKpis([]);
            return;
          }
          arReportRows = (Array.isArray(res.data) ? res.data : []).map(computeRowMetrics);
          updateArKpis(arReportRows);
          renderArTable(arReportRows);
        },
        error: function(xhr) {
          let msg = 'Error loading attendance report from server.';
          try {
            const parsed = JSON.parse(xhr.responseText);
            if (parsed && parsed.error) msg = parsed.error;
          } catch (e) {}
          if (typeof showToast === 'function') showToast(msg, 'error');
          renderArTable([]);
          updateArKpis([]);
        }
      });
    }

    $(document).ready(function() {
      $('#input-ar-search').on('input', applyArSearchFilter);
      $('#select-ar-period').on('change', function() {
        loadAttendanceReport($(this).val());
      });
      $('#select-ar-type').on('change', applyArSearchFilter);
      loadAttendanceReport($('#select-ar-period').val());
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
  <section id="section-attendance-report" class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
      <div>
        <h2 class="text-lg font-bold text-slate-900">Monthly Attendance & Labor Analytics</h2>
        <p class="text-xs text-slate-400">Aggregated monthly attendance summaries, overtime hours, and compliance logs</p>
      </div>
      <div class="flex items-center space-x-2.5">
        <button type="button" id="btn-export-ar-csv" class="btn-Aurelia-secondary text-xs py-2 px-3.5 flex items-center space-x-1.5 cursor-pointer" onclick="exportAttendanceReportCSV(event)">
          <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
          </svg>
          <span>Export Monthly CSV</span>
        </button>
        <button type="button" id="btn-print-ar-ledger" class="btn-Aurelia-primary text-xs py-2 px-3.5 flex items-center space-x-1.5 cursor-pointer" onclick="printAttendanceLedgerDirectly(event)">
          <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.32 0c.268-.07.534-.144.798-.222A2.25 2.25 0 0020.25 15.6V10.5a2.25 2.25 0 00-2.25-2.25h-12A2.25 2.25 0 003.75 10.5v5.1a2.25 2.25 0 001.792 2.178c.264.078.53.152.798.222" />
          </svg>
          <span>Print Ledger</span>
        </button>
      </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-4">
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-emerald-700 whitespace-nowrap truncate">Average Attendance</span>
        <div id="ar-stat-avg" class="text-sm sm:text-2xl font-black text-emerald-600 mt-1 whitespace-nowrap truncate">0.0%</div>
        <span id="ar-stat-avg-note" class="text-[10px] sm:text-[11px] text-emerald-600 font-semibold mt-1 whitespace-nowrap truncate">Loading report...</span>
      </div>
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-sky-700 whitespace-nowrap truncate">Total Man-Hours</span>
        <div id="ar-stat-hours" class="text-sm sm:text-2xl font-black text-sky-600 mt-1 whitespace-nowrap truncate">0.0 Hrs</div>
        <span id="ar-stat-period-note" class="text-[10px] sm:text-[11px] text-sky-600 font-semibold mt-1 whitespace-nowrap truncate">Selected Period</span>
      </div>
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-amber-700 whitespace-nowrap truncate">Overtime Logged</span>
        <div id="ar-stat-ot" class="text-sm sm:text-2xl font-black text-amber-600 mt-1 whitespace-nowrap truncate">0.0 Hours</div>
        <span class="text-[10px] sm:text-[11px] text-amber-600 font-semibold mt-1 whitespace-nowrap truncate">1.5x Premium Applicable</span>
      </div>
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-purple-700 whitespace-nowrap truncate">Perfect Attendance</span>
        <div id="ar-stat-perfect" class="text-sm sm:text-2xl font-black text-purple-600 mt-1 whitespace-nowrap truncate">0 Staff</div>
        <span class="text-[10px] sm:text-[11px] text-purple-600 font-semibold mt-1 whitespace-nowrap truncate">Eligible for Monthly Bonus</span>
      </div>
    </div>

    <div class="flex flex-col gap-3">
      <div class="flex flex-wrap items-center gap-3">
        <div class="flex items-center space-x-2">
          <span class="text-xs font-bold text-slate-500">Period:</span>
          <div class="relative inline-block">
            <select id="select-ar-period" class="Aurelia-input text-xs font-bold py-1.5 pl-3.5 pr-8 font-semibold cursor-pointer bg-white dark:bg-slate-800 text-slate-800 dark:text-white rounded-full border border-[#E5E5E5] dark:border-slate-700 shadow-xs focus:outline-none"
              style="-webkit-appearance: none !important; -moz-appearance: none !important; appearance: none !important;">
              <option value="<?= htmlspecialchars(date('Y-m')) ?>" selected><?= htmlspecialchars(date('F Y')) ?></option>
              <option value="all">All Records</option>
              <?php for ($i = 1; $i <= 5; $i++): $ts = strtotime("-{$i} months"); ?>
              <option value="<?= htmlspecialchars(date('Y-m', $ts)) ?>"><?= htmlspecialchars(date('F Y', $ts)) ?></option>
              <?php endfor; ?>
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-slate-500 dark:text-slate-400">
              <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
              </svg>
            </div>
          </div>
        </div>
        <div class="relative inline-block">
          <select id="select-ar-type" class="Aurelia-input text-xs font-bold py-1.5 pl-3.5 pr-8 font-semibold cursor-pointer bg-white dark:bg-slate-800 text-slate-800 dark:text-white rounded-full border border-[#E5E5E5] dark:border-slate-700 shadow-xs focus:outline-none"
            style="-webkit-appearance: none !important; -moz-appearance: none !important; appearance: none !important;">
            <option value="all" selected>All (Employees &amp; HR)</option>
            <option value="emp">Employees Only (EMP)</option>
            <option value="hr">HR Team Only (HR)</option>
          </select>
          <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-slate-500 dark:text-slate-400">
            <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
            </svg>
          </div>
        </div>
      </div>
      <div class="relative w-full">
        <input type="text" id="input-ar-search" class="Aurelia-input w-full text-xs pl-9 font-medium" placeholder="Search by name, HR-2026-01, EMP-2026-01, or role...">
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
              <th class="py-3 px-4 whitespace-nowrap">Staff / HR ID</th>
              <th class="py-3 px-4 whitespace-nowrap text-left">Name &amp; Role</th>
              <th class="py-3 px-4 whitespace-nowrap text-left">Department</th>
              <th class="py-3 px-4 text-center whitespace-nowrap">Work Days</th>
              <th class="py-3 px-4 text-center whitespace-nowrap">Present</th>
              <th class="py-3 px-4 text-center whitespace-nowrap">Late</th>
              <th class="py-3 px-4 text-center whitespace-nowrap">Paid Leaves</th>
              <th class="py-3 px-4 text-center whitespace-nowrap">Absences</th>
              <th class="py-3 px-4 text-center whitespace-nowrap">Overtime</th>
              <th class="py-3 px-4 font-bold text-slate-900 text-center whitespace-nowrap">Score %</th>
              <th class="py-3 px-4 text-center whitespace-nowrap">Compliance</th>
            </tr>
          </thead>
          <tbody id="page-ar-tbody" class="divide-y divide-slate-100">
            <tr>
              <td colspan="11" class="py-8 px-4 text-center text-slate-400 font-semibold text-xs">
                Loading live attendance report...
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="px-2.5 py-2 sm:p-3.5 border-t border-slate-100 flex items-center justify-between gap-1.5 sm:gap-2 text-[8.5px] sm:text-xs text-slate-400">
        <span id="ar-showing-count" class="whitespace-nowrap flex-shrink-0">Showing 0 of 0 Staff Summaries</span>
        <span class="whitespace-nowrap flex-shrink-0 text-right">Aurelia Hospitality Labor Standards 2026</span>
      </div>
    </div>

  </section>
</div>

<?php require_once dirname(__DIR__) . '/assets/footer/footer.php'; ?>