<?php
$pageTitle = 'Employee Salary Management | Aurelia Luxury Hotel & Restaurant';
$basePath = '../';
$activeNav = 'manage-salary';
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

/* Icon Action Buttons for Data Tables */
    .btn-action-icon {
      width: 28px !important;
      height: 28px !important;
      min-width: 28px !important;
      min-height: 28px !important;
      padding: 0 !important;
      border-radius: 8px !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      flex-shrink: 0 !important;
    }

html.dark .btn-action-icon {
      background: #1E293B !important;
      color: #CBD5E1 !important;
      border-color: #334155 !important;
    }

html.dark .btn-action-icon:hover {
      background: #334155 !important;
      color: #FFFFFF !important;
      border-color: #FCA311 !important;
    }

/* Keep all table values & numbers strictly in one line */
    #page-ms-tbody td,
    #page-ms-tbody th,
    #page-ms-tbody td *,
    table thead th {
      white-space: nowrap !important;
      word-break: normal !important;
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
  #page-ms-tbody td,
  #page-ms-tbody th,
  #page-ms-tbody td * {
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
<div id="modal-config-salary" class="fixed inset-0 bg-[#14213D]/40 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
    <div class="Aurelia-card w-full max-w-md p-6 shadow-2xl relative">
      <div class="flex items-center justify-between pb-4 border-b border-slate-100">
        <h3 class="text-base font-bold text-slate-900">Configure Salary Structure</h3>
        <button type="button" class="text-slate-400 hover:text-slate-600 btn-close-modal cursor-pointer"><svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg></button>
      </div>
      <form id="form-config-salary" class="space-y-4 pt-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div><label class="block text-xs font-bold text-slate-700 mb-1">Employee</label>
            <select id="ms-config-emp" name="emp_code" class="Aurelia-input w-full text-xs font-bold">
              <option value="EMP-2026-01">Shraoshi Basak (EMP-2026-01)</option>
              <option value="EMP-2026-02">Piyush Barua (EMP-2026-02)</option>
            </select>
          </div>
          <div><label class="block text-xs font-bold text-slate-700 mb-1">Salary Grade</label>
            <select id="ms-config-grade" name="grade_code" class="Aurelia-input w-full text-xs font-mono font-bold">
              <option value="GRD-SUP-C">GRD-SUP-C</option>
              <option value="GRD-OPS-D">GRD-OPS-D</option>
            </select>
          </div>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div><label class="block text-xs font-bold text-slate-700 mb-1">Basic Salary (₹)</label><input id="ms-config-basic" name="basic_pay" type="text" class="Aurelia-input w-full text-xs" value="48000" inputmode="decimal" data-numeric-only="amount"></div>
          <div><label class="block text-xs font-bold text-slate-700 mb-1">HRA Allowance (₹)</label><input id="ms-config-hra" name="hra_allowance" type="text" class="Aurelia-input w-full text-xs" value="0" inputmode="decimal" data-numeric-only="amount"></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div><label class="block text-xs font-bold text-slate-700 mb-1">Special Allowance (₹)</label><input id="ms-config-special" name="special_allowance" type="text" class="Aurelia-input w-full text-xs" value="1000" inputmode="decimal" data-numeric-only="amount"></div>
          <div><label class="block text-xs font-bold text-slate-700 mb-1">EPF Deduction (₹)</label><input id="ms-config-deduct" name="deductions" type="text" class="Aurelia-input w-full text-xs" value="5760" inputmode="decimal" data-numeric-only="amount"></div>
        </div>
        <div class="flex items-center justify-end space-x-2.5 pt-3 border-t border-slate-100">
          <button type="button" class="btn-Aurelia-secondary text-xs py-2 px-4 btn-close-modal">Cancel</button>
          <button type="submit" class="btn-Aurelia-primary text-xs py-2 px-4">Save Structure</button>
        </div>
      </form>
    </div>
  </div>
HTML;
$pageScripts = <<<'HTML'
<script>
// Export Salary Configurations to CSV
    function exportManageSalaryCSV(e) {
      if (e && e.preventDefault) e.preventDefault();

      const headers = [
        'Employee ID',
        'Employee Name',
        'Designation',
        'Department',
        'Salary Grade',
        'Basic Pay (INR)',
        'Allowances (INR)',
        'Gross Salary (INR)',
        'Deductions (INR)',
        'Net Pay (INR)',
        'Bank Account'
      ];

      const rows = [headers];

      // Export visible rows if filtered, or all rows if none filtered
      const $rowsToExport = $('#page-ms-tbody tr:visible').length > 0 ? $('#page-ms-tbody tr:visible') : $('#page-ms-tbody tr');

      $rowsToExport.each(function () {
        const $tr = $(this);
        const empId = $tr.find('td:nth-child(1)').text().trim();
        const empName = $tr.find('td:nth-child(2) .font-bold').text().trim();
        const empRole = $tr.find('td:nth-child(2) .text-\\[11px\\]').text().trim();
        const deptCode = $tr.data('dept') || '';
        const deptName = deptCode === 'exec' ? 'Executive' :
                         deptCode === 'culinary' ? 'Culinary' :
                         deptCode === 'front' ? 'Front Office' :
                         deptCode === 'fnb' ? 'F&B Dining' :
                         deptCode === 'hk' ? 'Housekeeping' : 'Operations';
        const grade = $tr.find('td:nth-child(3)').text().trim();
        const basicPay = $tr.find('td:nth-child(4)').text().trim();
        const allowances = $tr.find('td:nth-child(5)').text().trim();
        const gross = $tr.find('.ms-gross-val').text().trim() || $tr.find('td:nth-child(6)').text().trim();
        const deductions = $tr.find('.ms-deduct-val').text().trim() || '';
        const netPay = $tr.find('td:nth-child(7)').text().trim();
        const bank = $tr.find('td:nth-child(8)').text().trim();

        if (empId && empName) {
          rows.push([
            `"${empId}"`,
            `"${empName.replace(/"/g, '""')}"`,
            `"${empRole.replace(/"/g, '""')}"`,
            `"${deptName.replace(/"/g, '""')}"`,
            `"${grade.replace(/"/g, '""')}"`,
            `"${basicPay.replace(/"/g, '""')}"`,
            `"${allowances.replace(/"/g, '""')}"`,
            `"${gross.replace(/"/g, '""')}"`,
            `"${deductions.replace(/"/g, '""')}"`,
            `"${netPay.replace(/"/g, '""')}"`,
            `"${bank.replace(/"/g, '""')}"`
          ]);
        }
      });

      if (rows.length <= 1) {
        if (typeof showToast === 'function') showToast('No employee salary records found to export.', 'error');
        return;
      }

      const csvContent = '\uFEFF' + rows.map(r => r.join(',')).join('\r\n');
      const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
      const url = URL.createObjectURL(blob);
      const dateStr = new Date().toISOString().slice(0, 10);
      const $link = $('<a>', { href: url, download: `Aurelia_Staff_Salary_Ledger_${dateStr}.csv` }).css('display', 'none').appendTo('body');
      $link[0].click();
      $link.remove();
      URL.revokeObjectURL(url);

      if (typeof showToast === 'function') {
        showToast(`Exported ${rows.length - 1} salary records to CSV!`, 'success');
      }
    }
    window.exportManageSalaryCSV = exportManageSalaryCSV;

    $(document).ready(function() {
      let currentSalaries = [];

      function getPayrollApiUrl() {
        return window.AureliaNotifications
          ? window.AureliaNotifications.resolveUrl('assets/api/payroll.php')
          : '../assets/api/payroll.php';
      }

      function escapeHtmlMs(str) {
        return String(str == null ? '' : str)
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;')
          .replace(/'/g, '&#39;');
      }

      function formatInrMs(n) {
        return '₹' + Math.round(Number(n) || 0).toLocaleString('en-IN');
      }

      function syncSalaryModalInputs(empCode) {
        const s = currentSalaries.find(item => String(item.emp_code).toUpperCase() === String(empCode || '').toUpperCase()) || currentSalaries[0];
        if (!s) return;
        $('#ms-config-emp').val(s.emp_code);
        $('#ms-config-grade').val(s.grade_code);
        $('#ms-config-basic').val(Math.round(Number(s.basic_pay) || 0));
        $('#ms-config-hra').val(Math.round(Number(s.hra_allowance) || 0));
        $('#ms-config-special').val(Math.round(Number(s.special_allowance) || 0));
        $('#ms-config-deduct').val(Math.round(Number(s.deductions) || 0));
      }

      function updateSalaryTableFilter() {
        const dept = $('#select-ms-dept').val();
        const q = ($('#input-ms-search').val() || '').toLowerCase().trim();
        let visibleCount = 0;
        const totalCount = $('#page-ms-tbody tr[data-emp-code]').length || $('#page-ms-tbody tr').length;

        $('#page-ms-tbody tr').each(function () {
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

        $('#ms-showing-count').text(`Showing ${visibleCount} of ${totalCount} Payroll Configurations`);
      }

      function renderManageSalaryData(res) {
        if (!res || !res.success) return;
        const salaries = Array.isArray(res.salaries) ? res.salaries : (Array.isArray(res.data) ? res.data : []);
        const grades = Array.isArray(res.grades) ? res.grades : [];
        const summary = res.manage_summary || {};
        currentSalaries = salaries;

        if (summary.total_gross !== undefined) $('#ms-stat-gross').text(formatInrMs(summary.total_gross));
        if (summary.staff_count !== undefined) $('#ms-stat-staff-count').text(`${summary.staff_count} Active Staff`);
        if (summary.total_deductions !== undefined) $('#ms-stat-deductions').text(formatInrMs(summary.total_deductions));
        if (summary.total_net !== undefined) $('#ms-stat-net').text(formatInrMs(summary.total_net));

        const deptCounts = summary.dept_counts || {};
        if (deptCounts.all !== undefined) {
          $('#select-ms-dept option[value="all"]').text(`All Departments (${deptCounts.all})`);
          $('#select-ms-dept option[value="exec"]').text(`Executive (${deptCounts.exec || 0})`);
          $('#select-ms-dept option[value="culinary"]').text(`Culinary (${deptCounts.culinary || 0})`);
          $('#select-ms-dept option[value="front"]').text(`Front Office (${deptCounts.front || 0})`);
          $('#select-ms-dept option[value="fnb"]').text(`F&B Dining (${deptCounts.fnb || 0})`);
          $('#select-ms-dept option[value="hk"]').text(`Housekeeping (${deptCounts.hk || 0})`);
        }

        const $empSelect = $('#ms-config-emp');
        if ($empSelect.length && salaries.length > 0) {
          const prevEmp = $empSelect.val();
          $empSelect.empty();
          salaries.forEach(s => {
            $empSelect.append(`<option value="${escapeHtmlMs(s.emp_code)}">${escapeHtmlMs(s.emp_name)} (${escapeHtmlMs(s.emp_code)})</option>`);
          });
          if (prevEmp && salaries.some(s => s.emp_code === prevEmp)) {
            $empSelect.val(prevEmp);
          }
        }

        const $gradeSelect = $('#ms-config-grade');
        if ($gradeSelect.length && grades.length > 0) {
          const prevGrade = $gradeSelect.val();
          $gradeSelect.empty();
          grades.forEach(g => {
            $gradeSelect.append(`<option value="${escapeHtmlMs(g.grade_code)}">${escapeHtmlMs(g.grade_code)}</option>`);
          });
          if (prevGrade && grades.some(g => g.grade_code === prevGrade)) {
            $gradeSelect.val(prevGrade);
          }
        }
        syncSalaryModalInputs($('#ms-config-emp').val());

        const $tbody = $('#page-ms-tbody');
        $tbody.empty();

        if (salaries.length === 0) {
          $tbody.append(`<tr><td colspan="9" class="py-8 text-center text-slate-400">No staff payroll configurations found.</td></tr>`);
        } else {
          salaries.forEach(s => {
            const isC = String(s.grade_code || '').includes('C') || String(s.grade_code || '').includes('A') || String(s.grade_code || '').includes('B');
            const gradePillClass = isC ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800';
            $tbody.append(`
              <tr class="hover:bg-slate-50" data-dept="${escapeHtmlMs(s.dept_key || 'front')}" data-emp-code="${escapeHtmlMs(s.emp_code)}">
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <span class="px-2.5 py-1 rounded text-xs font-mono font-bold bg-[#FCA311] text-black inline-block shadow-2xs">${escapeHtmlMs(s.emp_code)}</span>
                </td>
                <td class="py-3.5 px-4 whitespace-nowrap text-left">
                  <div class="flex items-center space-x-3">
                    <img src="${escapeHtmlMs(s.avatar || '../assets/img/avatar-male.png')}" alt="${escapeHtmlMs(s.emp_name)}" class="w-8 h-8 md:w-9 md:h-9 rounded-xl object-cover shadow-xs border border-white/60 dark:border-slate-700 flex-shrink-0">
                    <div>
                      <div class="font-bold text-slate-900">${escapeHtmlMs(s.emp_name)}</div>
                      <div class="text-[11px] text-slate-400">${escapeHtmlMs(s.role || '-')}</div>
                    </div>
                  </div>
                </td>
                <td class="py-3.5 px-4 whitespace-nowrap text-center"><span class="px-2.5 py-1 rounded-full text-[10px] font-bold ${gradePillClass} whitespace-nowrap inline-flex items-center">${escapeHtmlMs(s.grade_code)}</span></td>
                <td class="py-3.5 px-4 font-mono font-medium whitespace-nowrap text-center">${formatInrMs(s.basic_pay)}</td>
                <td class="py-3.5 px-4 font-mono text-slate-600 whitespace-nowrap text-center">${formatInrMs(s.allowances)}</td>
                <td class="py-3.5 px-4 font-mono whitespace-nowrap text-center">
                  <div class="font-bold text-slate-900 ms-gross-val">${formatInrMs(s.gross_pay)}</div>
                  <div class="text-[10.5px] text-rose-500 font-semibold mt-0.5 tracking-tight ms-deduct-val">-${formatInrMs(s.deductions)}</div>
                </td>
                <td class="py-3.5 px-4 font-mono font-bold text-emerald-600 text-sm whitespace-nowrap text-center">${formatInrMs(s.net_pay)}</td>
                <td class="py-3.5 px-4 font-mono text-slate-500 whitespace-nowrap text-left">${escapeHtmlMs(s.bank_short || s.bank_display || '-')}</td>
                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                  <div class="inline-flex items-center justify-center gap-1.5">
                    <a href="pay-slip.php?emp=${escapeHtmlMs(s.emp_code)}" class="btn-Aurelia-secondary btn-action-icon text-slate-600 hover:text-[#14213D]" title="View Pay Slip" aria-label="View Pay Slip">
                      <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                      </svg>
                    </a>
                    <button type="button" class="btn-Aurelia-secondary btn-action-icon text-slate-600 hover:text-[#14213D] btn-edit-ms cursor-pointer" data-emp-code="${escapeHtmlMs(s.emp_code)}" title="Edit Salary Configuration" aria-label="Edit Salary Configuration">
                      <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
            `);
          });
        }

        updateSalaryTableFilter();
      }

      function loadManageSalaryFromApi() {
        return $.ajax({
          url: getPayrollApiUrl(),
          method: 'GET',
          dataType: 'json',
          data: { mode: 'manage' },
          success: function (res) {
            renderManageSalaryData(res);
          }
        });
      }

      $('#select-ms-dept').on('change', updateSalaryTableFilter);
      $('#input-ms-search').on('input', updateSalaryTableFilter);
      $('#ms-config-emp').on('change', function () {
        syncSalaryModalInputs($(this).val());
      });

      $('#btn-config-salary').on('click', function() {
        syncSalaryModalInputs($('#ms-config-emp').val());
        $('#modal-config-salary').removeClass('hidden');
      });
      $(document).on('click', '.btn-edit-ms', function() {
        const empCode = $(this).attr('data-emp-code') || $(this).closest('tr').attr('data-emp-code');
        syncSalaryModalInputs(empCode);
        $('#modal-config-salary').removeClass('hidden');
      });
      $('#modal-config-salary .btn-close-modal').on('click', function() { $('#modal-config-salary').addClass('hidden'); });

      $('#form-config-salary').on('submit', function(e) {
        e.preventDefault();
        const empCode = $('#ms-config-emp').val();
        const gradeCode = $('#ms-config-grade').val();
        const basicPay = parseFloat(String($('#ms-config-basic').val() || '0').replace(/,/g, '')) || 0;
        const hraAllowance = parseFloat(String($('#ms-config-hra').val() || '0').replace(/,/g, '')) || 0;
        const specialAllowance = parseFloat(String($('#ms-config-special').val() || '0').replace(/,/g, '')) || 0;
        const deductions = parseFloat(String($('#ms-config-deduct').val() || '0').replace(/,/g, '')) || 0;

        if (!empCode) {
          if (typeof showToast === 'function') showToast('Please select an employee.', 'error');
          return;
        }

        const $btn = $(this).find('button[type="submit"]');
        $btn.prop('disabled', true);

        $.ajax({
          url: getPayrollApiUrl(),
          method: 'POST',
          dataType: 'json',
          data: {
            action: 'configure_salary',
            emp_code: empCode,
            grade_code: gradeCode,
            basic_pay: basicPay,
            hra_allowance: hraAllowance,
            special_allowance: specialAllowance,
            deductions: deductions
          },
          success: function (res) {
            if (!res || !res.success) {
              if (typeof showToast === 'function') showToast((res && res.message) || 'Failed to save salary structure.', 'error');
              return;
            }
            $('#modal-config-salary').addClass('hidden');
            renderManageSalaryData(res);
            if (typeof window.AureliaNotifications !== 'undefined') {
              window.AureliaNotifications.push({
                title: 'Salary Structure Updated',
                description: `Payroll compensation configuration saved in MySQL (${empCode}).`,
                category: 'System',
                module: 'Payroll Management',
                recordId: empCode,
                actionLabel: 'View Salary Setup',
                actionUrl: 'human-resources/manage-salary.php',
                important: false,
                dedupeKey: `sal-cfg-${empCode}-${Date.now()}`
              });
            }
            if (typeof showToast === 'function') showToast(res.message || 'Salary configuration saved to MySQL!', 'success');
          },
          error: function (xhr) {
            const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Error saving salary configuration to MySQL.';
            if (typeof showToast === 'function') showToast(msg, 'error');
          },
          complete: function () {
            $btn.prop('disabled', false);
          }
        });
      });

      loadManageSalaryFromApi();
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
  <section id="section-manage-salary" class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-3 gap-3 border-b border-slate-200">
      <div>
        <h2 class="text-lg font-bold text-slate-900">Staff Salary Configurations & Setup</h2>
        <p class="text-xs text-slate-400">Individual employee salary setups, base pay, statutory deductions (PF, ESI, TDS) and net payouts</p>
      </div>
      <div class="flex items-center space-x-2.5">
        <button type="button" id="btn-config-salary" class="btn-Aurelia-primary text-xs py-2 px-3.5 flex items-center space-x-1.5 cursor-pointer">
          <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
          </svg>
          <span>Configure Salary</span>
        </button>
        <button type="button" id="btn-export-ms-csv" class="btn-Aurelia-secondary text-xs py-2 px-3.5 flex items-center space-x-1.5 cursor-pointer" onclick="exportManageSalaryCSV(event)">
          <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
          </svg>
          <span>Export CSV</span>
        </button>
      </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-4">
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-slate-400 whitespace-nowrap truncate">Total Monthly Payroll</span>
        <div id="ms-stat-gross" class="text-sm sm:text-2xl font-black text-slate-900 mt-1 whitespace-nowrap truncate">₹88,500</div>
        <span class="text-[10px] sm:text-[11px] text-slate-400 font-medium mt-1 whitespace-nowrap truncate">Gross Monthly Liability</span>
      </div>
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-emerald-700 whitespace-nowrap truncate">Staff On Payroll</span>
        <div id="ms-stat-staff-count" class="text-sm sm:text-2xl font-black text-emerald-600 mt-1 whitespace-nowrap truncate">2 Active Staff</div>
        <span class="text-[10px] sm:text-[11px] text-emerald-600 font-semibold mt-1 whitespace-nowrap truncate">100% Verified Records</span>
      </div>
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-rose-700 whitespace-nowrap truncate">Total Deductions</span>
        <div id="ms-stat-deductions" class="text-sm sm:text-2xl font-black text-rose-600 mt-1 whitespace-nowrap truncate">₹10,320</div>
        <span class="text-[10px] sm:text-[11px] text-rose-600 font-semibold mt-1 whitespace-nowrap truncate">EPF + ESIC + Tax Withheld</span>
      </div>
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-sky-700 whitespace-nowrap truncate">Net Monthly Disbursable</span>
        <div id="ms-stat-net" class="text-sm sm:text-2xl font-black text-sky-600 mt-1 whitespace-nowrap truncate">₹78,180</div>
        <span class="text-[10px] sm:text-[11px] text-sky-600 font-semibold mt-1 whitespace-nowrap truncate">Direct Bank Payout</span>
      </div>
    </div>

    <div class="flex flex-col gap-3">
      <!-- Department Filter Dropdown -->
      <div class="relative w-full sm:w-64">
        <select id="select-ms-dept"
          style="-webkit-appearance: none !important; -moz-appearance: none !important; appearance: none !important;"
          class="Aurelia-input w-full text-xs py-2 pl-3.5 pr-10 font-semibold cursor-pointer bg-white dark:bg-slate-800 text-slate-800 dark:text-white rounded-full border border-[#E5E5E5] dark:border-slate-700 shadow-xs focus:outline-none">
          <option value="all" selected>All Departments (2)</option>
          <option value="exec">Executive</option>
          <option value="culinary">Culinary</option>
          <option value="front">Front Office</option>
          <option value="fnb">F&B Dining</option>
          <option value="hk">Housekeeping</option>
        </select>
        <div class="pointer-events-none absolute inset-y-0 right-3.5 flex items-center text-slate-500 dark:text-slate-400">
          <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
          </svg>
        </div>
      </div>
      <div class="relative w-full">
        <input type="text" id="input-ms-search" class="Aurelia-input w-full text-xs pl-9 font-medium" placeholder="Search staff salary...">
        <svg style="display:none !important;" class="w-4 h-4 stroke-current text-slate-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
        </svg>
      </div>
    </div>

    <div class="Aurelia-card p-0 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-xs text-center whitespace-nowrap">
          <thead class="bg-slate-50 text-slate-500 font-semibold text-[11px] border-b border-slate-200">
            <tr>
              <th class="py-3 px-4 whitespace-nowrap">Employee ID</th>
              <th class="py-3 px-4 whitespace-nowrap">Employee</th>
              <th class="py-3 px-4 whitespace-nowrap">Grade</th>
              <th class="py-3 px-4 whitespace-nowrap text-center">Basic Pay (₹)</th>
              <th class="py-3 px-4 whitespace-nowrap text-center">Allowances (₹)</th>
              <th class="py-3 px-4 font-bold text-slate-900 whitespace-nowrap text-center">Gross (₹)</th>
              <th class="py-3 px-4 font-bold text-emerald-600 whitespace-nowrap text-center">Net Pay (₹)</th>
              <th class="py-3 px-4 whitespace-nowrap text-left">Bank Account</th>
              <th class="py-3 px-4 text-center whitespace-nowrap">Actions</th>
            </tr>
          </thead>
          <tbody id="page-ms-tbody" class="divide-y divide-slate-100">
            <tr class="hover:bg-slate-50" data-dept="front">
              <td class="py-3.5 px-4 whitespace-nowrap">
                <span class="px-2.5 py-1 rounded text-xs font-mono font-bold bg-[#FCA311] text-black inline-block shadow-2xs">EMP-2026-01</span>
              </td>
              <td class="py-3.5 px-4 whitespace-nowrap text-left">
                <div class="flex items-center space-x-3">
                  <img src="../assets/img/avatar-female.png" alt="Shraoshi Basak" class="w-8 h-8 md:w-9 md:h-9 rounded-xl object-cover shadow-xs border border-white/60 dark:border-slate-700 flex-shrink-0">
                  <div>
                    <div class="font-bold text-slate-900">Shraoshi Basak</div>
                    <div class="text-[11px] text-slate-400">Front Desk Supervisor</div>
                  </div>
                </div>
              </td>
              <td class="py-3.5 px-4 whitespace-nowrap text-center"><span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 whitespace-nowrap inline-flex items-center">GRD-MGT-C</span></td>
              <td class="py-3.5 px-4 font-mono font-medium whitespace-nowrap text-center">₹48,000</td>
              <td class="py-3.5 px-4 font-mono text-slate-600 whitespace-nowrap text-center">₹1,000</td>
              <td class="py-3.5 px-4 font-mono whitespace-nowrap text-center">
                <div class="font-bold text-slate-900 ms-gross-val">₹49,000</div>
                <div class="text-[10.5px] text-rose-500 font-semibold mt-0.5 tracking-tight ms-deduct-val">-₹5,760</div>
              </td>
              <td class="py-3.5 px-4 font-mono font-bold text-emerald-600 text-sm whitespace-nowrap text-center">₹43,240</td>
              <td class="py-3.5 px-4 font-mono text-slate-500 whitespace-nowrap text-left">HDFC ••••8814</td>
              <td class="py-3.5 px-4 text-center whitespace-nowrap">
                <div class="inline-flex items-center justify-center gap-1.5">
                  <a href="pay-slip.php?emp=EMP-2026-01" class="btn-Aurelia-secondary btn-action-icon text-slate-600 hover:text-[#14213D]" title="View Pay Slip" aria-label="View Pay Slip">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                  </a>
                  <button type="button" class="btn-Aurelia-secondary btn-action-icon text-slate-600 hover:text-[#14213D] btn-edit-ms" title="Edit Salary Configuration" aria-label="Edit Salary Configuration">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                    </svg>
                  </button>
                </div>
              </td>
            </tr>
            <tr class="hover:bg-slate-50" data-dept="front">
              <td class="py-3.5 px-4 whitespace-nowrap">
                <span class="px-2.5 py-1 rounded text-xs font-mono font-bold bg-[#FCA311] text-black inline-block shadow-2xs">EMP-2026-02</span>
              </td>
              <td class="py-3.5 px-4 whitespace-nowrap text-left">
                <div class="flex items-center space-x-3">
                  <img src="../assets/img/avatar-male.png" alt="Piyush Barua" class="w-8 h-8 md:w-9 md:h-9 rounded-xl object-cover shadow-xs border border-white/60 dark:border-slate-700 flex-shrink-0">
                  <div>
                    <div class="font-bold text-slate-900">Piyush Barua</div>
                    <div class="text-[11px] text-slate-400">Senior Concierge</div>
                  </div>
                </div>
              </td>
              <td class="py-3.5 px-4 whitespace-nowrap text-center"><span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-purple-100 text-purple-800 whitespace-nowrap inline-flex items-center">GRD-OPS-D</span></td>
              <td class="py-3.5 px-4 font-mono font-medium whitespace-nowrap text-center">₹38,000</td>
              <td class="py-3.5 px-4 font-mono text-slate-600 whitespace-nowrap text-center">₹1,500</td>
              <td class="py-3.5 px-4 font-mono whitespace-nowrap text-center">
                <div class="font-bold text-slate-900 ms-gross-val">₹39,500</div>
                <div class="text-[10.5px] text-rose-500 font-semibold mt-0.5 tracking-tight ms-deduct-val">-₹4,560</div>
              </td>
              <td class="py-3.5 px-4 font-mono font-bold text-emerald-600 text-sm whitespace-nowrap text-center">₹34,940</td>
              <td class="py-3.5 px-4 font-mono text-slate-500 whitespace-nowrap text-left">HDFC ••••4812</td>
              <td class="py-3.5 px-4 text-center whitespace-nowrap">
                <div class="inline-flex items-center justify-center gap-1.5">
                  <a href="pay-slip.php?emp=EMP-2026-02" class="btn-Aurelia-secondary btn-action-icon text-slate-600 hover:text-[#14213D]" title="View Pay Slip" aria-label="View Pay Slip">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                  </a>
                  <button type="button" class="btn-Aurelia-secondary btn-action-icon text-slate-600 hover:text-[#14213D] btn-edit-ms" title="Edit Salary Configuration" aria-label="Edit Salary Configuration">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                    </svg>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="px-2.5 py-2 sm:p-3.5 border-t border-slate-100 flex items-center justify-between gap-1.5 sm:gap-2 text-[8.5px] sm:text-xs text-slate-400">
        <span id="ms-showing-count" class="whitespace-nowrap flex-shrink-0">Showing 2 of 2 Payroll Configurations</span>
        <span class="whitespace-nowrap flex-shrink-0 text-right">Aurelia Hospitality Labor Standards 2026</span>
      </div>
    </div>

  </section>
</div>

<?php require_once dirname(__DIR__) . '/assets/footer/footer.php'; ?>