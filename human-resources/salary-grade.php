<?php
$pageTitle = 'Salary Grades & Pay Bands | Aurelia Luxury Hotel & Restaurant';
$basePath = '../';
$activeNav = 'salary-grade';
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
<div id="modal-add-grade" class="fixed inset-0 bg-[#14213D]/40 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
    <div class="Aurelia-card w-full max-w-md p-6 shadow-2xl relative">
      <div class="flex items-center justify-between pb-4 border-b border-slate-100">
        <h3 id="modal-add-grade-title" class="text-base font-bold text-slate-900">Add Salary Grade</h3>
        <button type="button" class="text-slate-400 hover:text-slate-600 btn-close-modal cursor-pointer"><svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg></button>
      </div>
      <form id="form-add-grade" class="space-y-4 pt-4">
        <input type="hidden" id="sg-edit-id" value="">
        <div><label class="block text-xs font-bold text-slate-700 mb-1">Grade Code</label><input id="sg-grade-code" name="grade_code" type="text" class="Aurelia-input w-full text-xs font-mono" placeholder="e.g. GRD-SPL-G" required></div>
        <div><label class="block text-xs font-bold text-slate-700 mb-1">Band Title</label><input id="sg-band-title" name="title" type="text" class="Aurelia-input w-full text-xs" placeholder="e.g. Specialist / Sommelier" required></div>
        <div><label class="block text-xs font-bold text-slate-700 mb-1">Role Scope</label><input id="sg-scope" name="scope" type="text" class="Aurelia-input w-full text-xs" placeholder="e.g. Executive Chefs, Managers"></div>
        <div class="grid grid-cols-2 gap-3">
          <div><label class="block text-xs font-bold text-slate-700 mb-1">Min Basic (₹)</label><input id="sg-min-basic" name="min_basic" type="text" class="Aurelia-input w-full text-xs" placeholder="50000" required inputmode="decimal" data-numeric-only="amount"></div>
          <div><label class="block text-xs font-bold text-slate-700 mb-1">Max Basic (₹)</label><input id="sg-max-basic" name="max_basic" type="text" class="Aurelia-input w-full text-xs" placeholder="70000" required inputmode="decimal" data-numeric-only="amount"></div>
        </div>
        <div class="flex items-center justify-end space-x-2.5 pt-3 border-t border-slate-100">
          <button type="button" class="btn-Aurelia-secondary text-xs py-2 px-4 btn-close-modal">Cancel</button>
          <button type="submit" id="btn-sg-submit" class="btn-Aurelia-primary text-xs py-2 px-4">Create Grade</button>
        </div>
      </form>
    </div>
  </div>
HTML;
$pageScripts = <<<'HTML'
<script>
$(document).ready(function() {
      let currentGrades = [];

      function getPayrollApiUrl() {
        return window.AureliaNotifications
          ? window.AureliaNotifications.resolveUrl('assets/api/payroll.php')
          : '../assets/api/payroll.php';
      }

      function escapeHtmlSg(str) {
        return String(str == null ? '' : str)
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;')
          .replace(/'/g, '&#39;');
      }

      function formatInrWhole(n) {
        return '₹' + Math.round(Number(n) || 0).toLocaleString('en-IN');
      }

      function renderSalaryGradesData(res) {
        if (!res || !res.success) return;
        const grades = Array.isArray(res.grades) ? res.grades : (Array.isArray(res.data) ? res.data : []);
        const summary = res.grade_summary || {};
        currentGrades = grades;

        if (summary.total_grades !== undefined) {
          $('#sg-stat-total-bands').text(`${summary.total_grades} Active Grades`);
        }
        if (summary.highest_max_basic !== undefined) {
          $('#sg-stat-highest-val').text(`${formatInrWhole(summary.highest_max_basic)} / mo`);
        }
        if (summary.highest_label) {
          $('#sg-stat-highest-label').text(summary.highest_label);
        }
        if (summary.entry_gross !== undefined) {
          $('#sg-stat-entry-val').text(`${formatInrWhole(summary.entry_gross)} / mo`);
        }
        if (summary.assigned_count !== undefined && summary.total_staff !== undefined) {
          $('#sg-stat-assigned-val').text(`${summary.assigned_count} / ${summary.total_staff} (${summary.assigned_pct || 0}%)`);
        }

        const $tbody = $('#page-sg-tbody');
        $tbody.empty();

        if (grades.length === 0) {
          $tbody.append(`<tr><td colspan="8" class="py-8 text-center text-slate-400">No salary grades configured yet.</td></tr>`);
        } else {
          grades.forEach(g => {
            const staffCnt = Number(g.staff_count) || 0;
            $tbody.append(`
              <tr class="hover:bg-slate-50" data-id="${escapeHtmlSg(g.id)}" data-code="${escapeHtmlSg(g.grade_code)}">
                <td class="py-3.5 px-4 font-mono font-bold text-slate-900">${escapeHtmlSg(g.grade_code)}</td>
                <td class="py-3.5 px-4">
                  <div class="font-bold text-slate-900">${escapeHtmlSg(g.title)}</div>
                  <div class="text-[11px] text-slate-400">${escapeHtmlSg(g.scope || '-')}</div>
                </td>
                <td class="py-3.5 px-4 font-mono font-bold text-slate-900">${formatInrWhole(g.min_basic)} - ${formatInrWhole(g.max_basic)}</td>
                <td class="py-3.5 px-4 text-slate-600">${Math.round(Number(g.hra_pct) || 0)}% (${formatInrWhole(g.hra_amt)})</td>
                <td class="py-3.5 px-4 text-slate-600">${formatInrWhole(g.special_allowance)}</td>
                <td class="py-3.5 px-4 font-bold text-emerald-600 font-mono">${formatInrWhole(g.gross_min)} - ${formatInrWhole(g.gross_max)}</td>
                <td class="py-3.5 px-4 text-center"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-800">${staffCnt} Staff</span></td>
                <td class="py-3.5 px-4 text-center"><button type="button" class="btn-Aurelia-secondary text-[11px] py-1 px-2.5 btn-edit-grade cursor-pointer" data-id="${escapeHtmlSg(g.id)}">Edit Band</button></td>
              </tr>
            `);
          });
        }

        $('#sg-showing-count').text(`Showing ${grades.length} of ${grades.length} Compensation Bands`);
      }

      function loadSalaryGradesFromApi() {
        return $.ajax({
          url: getPayrollApiUrl(),
          method: 'GET',
          dataType: 'json',
          data: { mode: 'grade' },
          success: function (res) {
            renderSalaryGradesData(res);
          }
        });
      }

      $('#btn-add-grade').on('click', function() {
        $('#form-add-grade')[0].reset();
        $('#sg-edit-id').val('');
        $('#sg-grade-code').prop('readonly', false);
        $('#modal-add-grade-title').text('Add Salary Grade');
        $('#btn-sg-submit').text('Create Grade');
        $('#modal-add-grade').removeClass('hidden');
      });

      $(document).on('click', '.btn-edit-grade', function() {
        const id = parseInt($(this).attr('data-id') || '0', 10);
        const g = currentGrades.find(item => Number(item.id) === id);
        if (!g) return;
        $('#sg-edit-id').val(g.id);
        $('#sg-grade-code').val(g.grade_code);
        $('#sg-band-title').val(g.title);
        $('#sg-scope').val(g.scope || '');
        $('#sg-min-basic').val(Math.round(Number(g.min_basic) || 0));
        $('#sg-max-basic').val(Math.round(Number(g.max_basic) || 0));
        $('#modal-add-grade-title').text('Edit Salary Grade');
        $('#btn-sg-submit').text('Update Grade');
        $('#modal-add-grade').removeClass('hidden');
      });

      $('#modal-add-grade .btn-close-modal').on('click', function() { $('#modal-add-grade').addClass('hidden'); });

      $('#form-add-grade').on('submit', function(e) {
        e.preventDefault();
        const editId = parseInt($('#sg-edit-id').val() || '0', 10) || 0;
        const gradeCode = ($('#sg-grade-code').val() || '').trim().toUpperCase();
        const title = ($('#sg-band-title').val() || '').trim();
        const scope = ($('#sg-scope').val() || '').trim() || 'Hospitality Operations';
        const minBasic = parseFloat(String($('#sg-min-basic').val() || '').replace(/,/g, '')) || 0;
        const maxBasic = parseFloat(String($('#sg-max-basic').val() || '').replace(/,/g, '')) || minBasic;

        if (!gradeCode || !title || maxBasic <= 0) {
          if (typeof showToast === 'function') showToast('Please enter Grade Code, Band Title, and valid Basic Pay.', 'error');
          return;
        }

        const $btn = $('#btn-sg-submit');
        $btn.prop('disabled', true);

        $.ajax({
          url: getPayrollApiUrl(),
          method: 'POST',
          dataType: 'json',
          data: {
            action: editId > 0 ? 'update_grade' : 'add_grade',
            id: editId,
            grade_code: gradeCode,
            title: title,
            scope: scope,
            min_basic: minBasic,
            max_basic: maxBasic
          },
          success: function (res) {
            if (!res || !res.success) {
              if (typeof showToast === 'function') showToast((res && res.message) || 'Failed to save salary grade.', 'error');
              return;
            }
            $('#modal-add-grade').addClass('hidden');
            renderSalaryGradesData(res);
            if (typeof window.AureliaNotifications !== 'undefined') {
              window.AureliaNotifications.push({
                title: editId > 0 ? 'Salary Grade Updated' : 'Salary Grade Created',
                description: `Compensation band "${gradeCode}" saved to MySQL HR payroll grades.`,
                category: 'System',
                module: 'Payroll Management',
                recordId: gradeCode,
                actionLabel: 'View Salary Grades',
                actionUrl: 'human-resources/salary-grade.php',
                important: false,
                dedupeKey: `sal-grade-${gradeCode}-${Date.now()}`
              });
            }
            if (typeof showToast === 'function') showToast(res.message || 'Salary grade saved to MySQL!', 'success');
          },
          error: function (xhr) {
            const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Error saving salary grade to MySQL.';
            if (typeof showToast === 'function') showToast(msg, 'error');
          },
          complete: function () {
            $btn.prop('disabled', false);
          }
        });
      });

      loadSalaryGradesFromApi();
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
  <section id="section-salary-grade" class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-3 gap-3 border-b border-slate-200">
      <div>
        <h2 class="text-lg font-bold text-slate-900">Salary Grades & Compensation Bands</h2>
        <p class="text-xs text-slate-400">Define salary structures, basic pay scales, HRA allowances, and compensation limits</p>
      </div>
      <div class="flex items-center space-x-2.5">
        <button type="button" id="btn-add-grade" class="btn-Aurelia-primary text-xs py-2 px-3.5 flex items-center space-x-1.5 cursor-pointer">
          <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
          </svg>
          <span>Add Salary Grade</span>
        </button>
      </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-4">
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-slate-400 whitespace-nowrap truncate">Total Salary Bands</span>
        <div id="sg-stat-total-bands" class="text-sm sm:text-2xl font-black text-slate-900 mt-1 whitespace-nowrap truncate">6 Active Grades</div>
        <span class="text-[10px] sm:text-[11px] text-slate-400 font-medium mt-1 whitespace-nowrap truncate">Executive to Support</span>
      </div>
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-emerald-700 whitespace-nowrap truncate">Highest Band (A)</span>
        <div id="sg-stat-highest-val" class="text-sm sm:text-2xl font-black text-emerald-600 mt-1 whitespace-nowrap truncate">₹1,40,000 / mo</div>
        <span id="sg-stat-highest-label" class="text-[10px] sm:text-[11px] text-emerald-600 font-semibold mt-1 whitespace-nowrap truncate">Executive Leadership</span>
      </div>
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-sky-700 whitespace-nowrap truncate">Entry Band (F)</span>
        <div id="sg-stat-entry-val" class="text-sm sm:text-2xl font-black text-sky-600 mt-1 whitespace-nowrap truncate">₹27,900 / mo</div>
        <span class="text-[10px] sm:text-[11px] text-sky-600 font-semibold mt-1 whitespace-nowrap truncate">Apprentice & Trainee</span>
      </div>
      <div class="Aurelia-card p-2.5 sm:p-4 flex flex-col justify-between">
        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-purple-700 whitespace-nowrap truncate">Staff Assigned</span>
        <div id="sg-stat-assigned-val" class="text-sm sm:text-2xl font-black text-purple-600 mt-1 whitespace-nowrap truncate">2 / 2 (100%)</div>
        <span class="text-[10px] sm:text-[11px] text-purple-600 font-semibold mt-1 whitespace-nowrap truncate">Fully Structured</span>
      </div>
    </div>

    <div class="Aurelia-card p-0 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-xs text-center">
          <thead class="bg-slate-50 text-slate-500 font-semibold text-[11px] border-b border-slate-200">
            <tr>
              <th class="py-3 px-4">Grade Code</th>
              <th class="py-3 px-4">Band Title & Scope</th>
              <th class="py-3 px-4">Basic Pay Scale</th>
              <th class="py-3 px-4">HRA Allowance</th>
              <th class="py-3 px-4">Special Allowance</th>
              <th class="py-3 px-4">Gross Range (₹/mo)</th>
              <th class="py-3 px-4 text-center">Headcount</th>
              <th class="py-3 px-4 text-center">Actions</th>
            </tr>
          </thead>
          <tbody id="page-sg-tbody" class="divide-y divide-slate-100">
            <tr class="hover:bg-slate-50">
              <td class="py-3.5 px-4 font-mono font-bold text-slate-900">GRD-EXEC-A</td>
              <td class="py-3.5 px-4">
                <div class="font-bold text-slate-900">Grade A - Executive Leadership</div>
                <div class="text-[11px] text-slate-400">General Manager, Operations Director</div>
              </td>
              <td class="py-3.5 px-4 font-mono font-bold text-slate-900">₹95,000 - ₹1,40,000</td>
              <td class="py-3.5 px-4 text-slate-600">40% (₹38,000)</td>
              <td class="py-3.5 px-4 text-slate-600">₹25,000</td>
              <td class="py-3.5 px-4 font-bold text-emerald-600 font-mono">₹1,58,000 - ₹2,03,000</td>
              <td class="py-3.5 px-4 text-center"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-800">0 Staff</span></td>
              <td class="py-3.5 px-4 text-center"><button class="btn-Aurelia-secondary text-[11px] py-1 px-2.5">Edit Band</button></td>
            </tr>
            <tr class="hover:bg-slate-50">
              <td class="py-3.5 px-4 font-mono font-bold text-slate-900">GRD-MGT-B</td>
              <td class="py-3.5 px-4">
                <div class="font-bold text-slate-900">Grade B - Department Heads</div>
                <div class="text-[11px] text-slate-400">Executive Chef, Front Desk Mgr, F&B Mgr</div>
              </td>
              <td class="py-3.5 px-4 font-mono font-bold text-slate-900">₹65,000 - ₹85,000</td>
              <td class="py-3.5 px-4 text-slate-600">40% (₹26,000)</td>
              <td class="py-3.5 px-4 text-slate-600">₹18,000</td>
              <td class="py-3.5 px-4 font-bold text-emerald-600 font-mono">₹1,09,000 - ₹1,29,000</td>
              <td class="py-3.5 px-4 text-center"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-800">0 Staff</span></td>
              <td class="py-3.5 px-4 text-center"><button class="btn-Aurelia-secondary text-[11px] py-1 px-2.5">Edit Band</button></td>
            </tr>
            <tr class="hover:bg-slate-50">
              <td class="py-3.5 px-4 font-mono font-bold text-slate-900">GRD-SUP-C</td>
              <td class="py-3.5 px-4">
                <div class="font-bold text-slate-900">Grade C - Supervisors & Duty Managers</div>
                <div class="text-[11px] text-slate-400">Sous Chefs, Floor Captains, Duty In-charge</div>
              </td>
              <td class="py-3.5 px-4 font-mono font-bold text-slate-900">₹45,000 - ₹60,000</td>
              <td class="py-3.5 px-4 text-slate-600">35% (₹15,750)</td>
              <td class="py-3.5 px-4 text-slate-600">₹12,000</td>
              <td class="py-3.5 px-4 font-bold text-emerald-600 font-mono">₹72,750 - ₹87,750</td>
              <td class="py-3.5 px-4 text-center"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-800">1 Staff</span></td>
              <td class="py-3.5 px-4 text-center"><button class="btn-Aurelia-secondary text-[11px] py-1 px-2.5">Edit Band</button></td>
            </tr>
            <tr class="hover:bg-slate-50">
              <td class="py-3.5 px-4 font-mono font-bold text-slate-900">GRD-OPS-D</td>
              <td class="py-3.5 px-4">
                <div class="font-bold text-slate-900">Grade D - Senior Operations</div>
                <div class="text-[11px] text-slate-400">Head Sommeliers, Line Chefs, Senior Reception</div>
              </td>
              <td class="py-3.5 px-4 font-mono font-bold text-slate-900">₹32,000 - ₹42,000</td>
              <td class="py-3.5 px-4 text-slate-600">35% (₹11,200)</td>
              <td class="py-3.5 px-4 text-slate-600">₹9,500</td>
              <td class="py-3.5 px-4 font-bold text-emerald-600 font-mono">₹52,700 - ₹62,700</td>
              <td class="py-3.5 px-4 text-center"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-800">1 Staff</span></td>
              <td class="py-3.5 px-4 text-center"><button class="btn-Aurelia-secondary text-[11px] py-1 px-2.5">Edit Band</button></td>
            </tr>
            <tr class="hover:bg-slate-50">
              <td class="py-3.5 px-4 font-mono font-bold text-slate-900">GRD-SVC-E</td>
              <td class="py-3.5 px-4">
                <div class="font-bold text-slate-900">Grade E - Guest Service Associates</div>
                <div class="text-[11px] text-slate-400">Front Desk Associates, Waiters & Stewards</div>
              </td>
              <td class="py-3.5 px-4 font-mono font-bold text-slate-900">₹24,000 - ₹30,000</td>
              <td class="py-3.5 px-4 text-slate-600">30% (₹7,200)</td>
              <td class="py-3.5 px-4 text-slate-600">₹6,000</td>
              <td class="py-3.5 px-4 font-bold text-emerald-600 font-mono">₹37,200 - ₹43,200</td>
              <td class="py-3.5 px-4 text-center"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-800">0 Staff</span></td>
              <td class="py-3.5 px-4 text-center"><button class="btn-Aurelia-secondary text-[11px] py-1 px-2.5">Edit Band</button></td>
            </tr>
            <tr class="hover:bg-slate-50">
              <td class="py-3.5 px-4 font-mono font-bold text-slate-900">GRD-ENT-F</td>
              <td class="py-3.5 px-4">
                <div class="font-bold text-slate-900">Grade F - Entry & Apprentices</div>
                <div class="text-[11px] text-slate-400">Kitchen Helpers, Housekeeping Attendants</div>
              </td>
              <td class="py-3.5 px-4 font-mono font-bold text-slate-900">₹18,000 - ₹22,000</td>
              <td class="py-3.5 px-4 text-slate-600">30% (₹5,400)</td>
              <td class="py-3.5 px-4 text-slate-600">₹4,500</td>
              <td class="py-3.5 px-4 font-bold text-emerald-600 font-mono">₹27,900 - ₹31,900</td>
              <td class="py-3.5 px-4 text-center"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-800">0 Staff</span></td>
              <td class="py-3.5 px-4 text-center"><button class="btn-Aurelia-secondary text-[11px] py-1 px-2.5">Edit Band</button></td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="px-2.5 py-2 sm:p-3.5 border-t border-slate-100 flex items-center justify-between gap-1.5 sm:gap-2 text-[8.5px] sm:text-xs text-slate-400">
        <span id="sg-showing-count" class="whitespace-nowrap flex-shrink-0">Showing 6 of 6 Compensation Bands</span>
        <span class="whitespace-nowrap flex-shrink-0 text-right">Aurelia Hospitality Labor Standards 2026</span>
      </div>
    </div>

  </section>
</div>

<?php require_once dirname(__DIR__) . '/assets/footer/footer.php'; ?>