<?php
$pageTitle = 'Staff Leave Requests & Approvals | Aurelia Luxury Hotel & Restaurant';
$basePath = '../';
$activeNav = 'leave-request';
$extraHeadCss = <<<'CSS'

/* ========================================================================= */
    /* SIDEBAR NAVIGATION IN SOPHISTICATED DEEP SLATE (#494D5F)                  */
    /* ========================================================================= */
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

@keyframes slideInNotif {
      0% {
        opacity: 0;
        transform: translateX(120%) scale(0.95);
      }

      70% {
        opacity: 1;
        transform: translateX(-8px) scale(1.02);
      }

      100% {
        opacity: 1;
        transform: translateX(0) scale(1);
      }
    }

    @keyframes slideOutNotif {
      0% {
        opacity: 1;
        transform: translateX(0);
      }

      100% {
        opacity: 0;
        transform: translateX(120%);
      }
    }

    .animate-slide-in-notif {
      animation: slideInNotif 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    .animate-slide-out-notif {
      animation: slideOutNotif 0.4s ease-in forwards;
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
    table th>.flex,
    table th>.inline-flex,
    table td>.flex,
    table td>.inline-flex,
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

    table th .flex-col>*,
    table td .flex-col>* {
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
    table td [class*="rounded-xl"][class*="w-"]>span,
    table td [class*="rounded-2xl"][class*="w-"]>span {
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

    /* Expanded Inside Employee Message Box Alignment Fix */
    #table-leave-requests tbody tr[id^="detail-"] > td {
      white-space: normal !important;
      text-align: left !important;
    }

    #table-leave-requests tbody tr td .inside-message-box,
    #table-leave-requests tbody tr td div.inside-message-box[class*="rounded-2xl"] {
      display: block !important;
      width: 100% !important;
      text-align: left !important;
      white-space: normal !important;
    }

    #table-leave-requests tbody tr td .inside-message-box *,
    #table-leave-requests tbody tr td div.inside-message-box[class*="rounded-2xl"] * {
      text-align: left !important;
    }

    #table-leave-requests tbody tr td .inside-message-box .lr-msg-header,
    #table-leave-requests tbody tr td .inside-message-box .lr-msg-footer {
      display: flex !important;
      flex-wrap: wrap !important;
      align-items: center !important;
      justify-content: space-between !important;
      width: 100% !important;
      gap: 0.5rem 1rem !important;
    }

    #table-leave-requests tbody tr td .inside-message-box .lr-msg-badge {
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      text-align: center !important;
      white-space: nowrap !important;
      flex-shrink: 0 !important;
    }

    /* Fixed & Non-Scrollable Table Layout (Zero Horizontal Scroll) */
    #wrap-table-leave-requests {
      overflow-x: hidden !important;
      overflow-y: visible !important;
      width: 100% !important;
      max-width: 100% !important;
    }

    #table-leave-requests {
      width: 100% !important;
      max-width: 100% !important;
      table-layout: fixed !important;
      min-width: 0 !important;
      border-collapse: collapse !important;
    }

    #table-leave-requests th,
    #table-leave-requests td {
      box-sizing: border-box !important;
    }

    #table-leave-requests thead {
      position: sticky !important;
      top: 0 !important;
      z-index: 10 !important;
    }
CSS;
$pageModals = <<<'HTML'
<div id="modal-apply-behalf"
    class="fixed inset-0 bg-[#14213D]/40 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
    <div class="Aurelia-card w-full max-w-md p-6 shadow-2xl relative">
      <div class="flex items-center justify-between pb-4 border-b border-slate-100">
        <h3 class="text-base font-bold text-slate-900">Apply Leave On Behalf</h3>
        <button type="button" class="text-slate-400 hover:text-slate-600 btn-close-modal cursor-pointer"><svg
            class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg></button>
      </div>
      <form id="form-apply-behalf" class="space-y-4 pt-4">
        <div><label class="block text-xs font-bold text-slate-700 mb-1">Select Employee</label>
          <select class="Aurelia-input w-full text-xs font-medium" id="select-apply-emp">
            <option value="EMP-2026-01">Shraoshi Basak (EMP-2026-01)</option>
            <option value="EMP-2026-02">Piyush Barua (EMP-2026-02)</option>
          </select>
        </div>
        <div><label class="block text-xs font-bold text-slate-700 mb-1">Leave Category</label>
          <select id="select-apply-type" class="Aurelia-input w-full text-xs font-medium">
            <option>Casual Leave (CL)</option>
            <option>Sick / Medical Leave (SL)</option>
            <option>Earned / Privilege Leave (EL)</option>
            <option>Compensatory Off (CO)</option>
          </select>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div><label class="block text-xs font-bold text-slate-700 mb-1">Start Date</label><input id="input-apply-start" type="date"
              class="Aurelia-input w-full text-xs" value="<?php echo date('Y-m-d'); ?>"></div>
          <div><label class="block text-xs font-bold text-slate-700 mb-1">End Date</label><input id="input-apply-end" type="date"
              class="Aurelia-input w-full text-xs" value="<?php echo date('Y-m-d', strtotime('+2 days')); ?>"></div>
        </div>
        <div><label class="block text-xs font-bold text-slate-700 mb-1">Reason / Notes</label><textarea
            id="input-apply-reason" class="Aurelia-input w-full text-xs" rows="2"
            placeholder="Describe reason..."></textarea></div>
        <div class="flex items-center justify-end space-x-2.5 pt-3 border-t border-slate-100">
          <button type="button" class="btn-Aurelia-secondary text-xs py-2 px-4 btn-close-modal">Cancel</button>
          <button type="submit" class="btn-Aurelia-primary text-xs py-2 px-4">Submit Application</button>
        </div>
      </form>
    </div>
  </div>

  <!-- ========================================================================= -->
  <!-- FLOATING LIVE LEAVE REQUEST NOTIFICATION DOCK (Hidden / Disabled)           -->
  <!-- ========================================================================= -->
  <div id="leave-notif-dock" class="hidden"></div>

  <!-- ========================================================================= -->
  <!-- CENTERED POPUP NOTIFICATION MODAL (Rich Red Ambient Blur matching Avatar) -->
  <!-- ========================================================================= -->
  <div id="modal-center-leave-notif"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm hidden">
    <div
      class="Aurelia-card max-w-xl w-full p-6 sm:p-8 relative rounded-3xl border border-rose-200/90 dark:border-rose-900/60 shadow-2xl bg-gradient-to-br from-rose-50/90 via-white/95 to-rose-100/80 dark:from-slate-900/95 dark:via-slate-900/90 dark:to-rose-950/40 backdrop-blur-2xl space-y-4 overflow-hidden"
      style="box-shadow: 0 25px 50px -12px rgba(190, 18, 60, 0.18), 0 0 0 1px rgba(225, 29, 72, 0.12);">

      <!-- Ambient Blurry Red Glow from Employee Profile Picture (Higher Opacity) -->
      <div
        class="absolute -top-16 -left-16 w-72 h-72 rounded-full opacity-45 dark:opacity-40 filter blur-3xl pointer-events-none"
        style="background: radial-gradient(circle, #be123c 0%, #e11d48 70%, transparent 100%);"></div>
      <div
        class="absolute -bottom-16 -right-16 w-72 h-72 rounded-full opacity-40 dark:opacity-35 filter blur-3xl pointer-events-none"
        style="background: radial-gradient(circle, #9f1239 0%, #be123c 65%, transparent 100%);"></div>
      <div class="absolute inset-0 -z-10 opacity-25 dark:opacity-30 filter blur-2xl pointer-events-none"
        style="background: linear-gradient(135deg, rgba(190,18,60,0.3) 0%, rgba(225,29,72,0.15) 50%, rgba(251,113,133,0.2) 100%);">
      </div>

      <!-- Close Button with Red Box (Matching Property Reference Photo) -->
      <button type="button"
        class="btn-close-center-notif absolute top-4 right-4 w-7 h-7 rounded-md border border-rose-300 text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-950/30 flex items-center justify-center text-xs font-black shadow-xs transition-colors cursor-pointer z-10"
        title="Close Notification">
        ✕
      </button>

      <!-- Employee Profile Header -->
      <div class="flex items-center space-x-3.5 pr-8 relative z-10">
        <div
          class="w-12 h-12 rounded-2xl flex items-center justify-center font-black text-sm text-white shadow-md border border-white/30 flex-shrink-0"
          style="background: linear-gradient(135deg, #14213D 0%, #be123c 60%, #FCA311 100%);" id="center-notif-avatar">
          TA
        </div>
        <div>
          <div class="flex items-center space-x-2">
            <span class="font-mono text-xs text-slate-500 dark:text-slate-400 font-semibold"
              id="center-notif-emp-id">EMP-2026-01</span>
          </div>
          <h3 class="text-base font-bold text-slate-900 dark:text-white" id="center-notif-emp-name">Shraoshi Basak</h3>
          <p class="text-[11px] text-slate-500 dark:text-slate-400" id="center-notif-station">Front Desk Supervisor &bull;
            Front Office (Reception Desk 01)</p>
        </div>
      </div>

      <!-- Application Details Body -->
      <div
        class="p-4 rounded-2xl bg-white/85 dark:bg-slate-900/85 backdrop-blur-md border border-white/90 dark:border-slate-800 space-y-2.5 text-xs relative z-10 shadow-xs">
        <div class="grid grid-cols-2 gap-3 pt-1">
          <div>
            <span class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider">Leave Category</span>
            <div class="font-bold text-slate-900 dark:text-white mt-0.5" id="center-notif-type">Casual Leave (CL)</div>
          </div>
          <div>
            <span class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider">Duration</span>
            <div class="font-bold text-slate-900 dark:text-white mt-0.5" id="center-notif-duration">3 Days (08 Nov - 10
              Nov)</div>
          </div>
        </div>
        <div class="pt-1.5 border-t border-slate-200/60 dark:border-slate-700/60">
          <span class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider">Employee Message /
            Reason</span>
          <p class="text-slate-700 dark:text-slate-300 italic mt-0.5" id="center-notif-reason-container">
            <span id="center-notif-reason-short">"Family function; shift coverage handed..."</span>
            <span id="center-notif-reason-full" class="hidden">"Family function; shift coverage handed over to Piyush Barua.
              Handover logged with Front Desk."</span>
            <button type="button" id="btn-toggle-reason-see-more"
              class="text-blue-600 dark:text-blue-400 hover:underline font-bold not-italic ml-1 text-[11px] cursor-pointer inline-block">See
              More</button>
          </p>
        </div>
        <div class="pt-1 flex items-center justify-between text-[11px] text-slate-500">
          <span>Employee Mailbox:</span>
          <span class="font-mono font-medium text-slate-700 dark:text-slate-300"
            id="center-notif-email">shraoshibasak.9090@gmail.com</span>
        </div>
      </div>

      <!-- Action Footer (Full Container Width, Clean White Button with "Locate Row") -->
      <div class="pt-2 relative z-10">
        <button type="button" id="btn-center-locate-row"
          class="w-full py-2.5 px-6 rounded-2xl bg-white dark:bg-slate-800 text-slate-800 dark:text-white border border-slate-300 dark:border-slate-700 font-bold text-xs shadow-sm hover:bg-slate-50 dark:hover:bg-slate-750 hover:border-slate-400 transition-all flex items-center justify-center space-x-2 cursor-pointer">
          <span>Locate Row</span>
          <span class="text-sm font-bold">&rarr;</span>
        </button>
      </div>

    </div>
  </div>

  <!-- ========================================================================= -->
  <!-- MODAL: EMAIL VERIFICATION & LEAVE APPROVAL DISPATCH                       -->
  <!-- ========================================================================= -->
  <div id="modal-email-approval"
    class="fixed inset-0 bg-[#14213D]/60 backdrop-blur-md z-50 flex items-center justify-center p-4 hidden">
    <div
      class="Aurelia-card w-full max-w-lg p-6 dark:bg-slate-900 shadow-2xl relative rounded-3xl border border-slate-200 dark:border-slate-800">

      <!-- Modal Header -->
      <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-800">
        <div class="flex items-center space-x-2.5">
          <div
            class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-600 flex items-center justify-center font-bold">
            <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.2">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <div>
            <h3 class="text-sm font-bold text-slate-900 dark:text-white">Leave Approval & Email Verification</h3>
            <p class="text-[11px] text-slate-400">Official PMS notification dispatch to employee</p>
          </div>
        </div>
        <button type="button" class="text-slate-400 hover:text-slate-600 btn-close-modal p-1 cursor-pointer">✕</button>
      </div>

      <!-- Verification Check Card -->
      <div
        class="my-4 p-3.5 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700/80 space-y-2 text-xs">
        <div class="flex items-center justify-between text-slate-600 dark:text-slate-300">
          <span class="flex items-center space-x-1.5"><svg class="w-4 h-4 text-emerald-600 stroke-current" fill="none"
              viewBox="0 0 24 24" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
            </svg><span>Labor Policy Check:</span></span>
          <span class="font-bold text-emerald-600">PASSED (Eligible Leave)</span>
        </div>
        <div class="flex items-center justify-between text-slate-600 dark:text-slate-300">
          <span class="flex items-center space-x-1.5"><svg class="w-4 h-4 text-emerald-600 stroke-current" fill="none"
              viewBox="0 0 24 24" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
            </svg><span>Leave Assign Sync:</span></span>
          <span class="font-bold text-sky-600" id="modal-sync-info">Casual Leave: 4 &rarr; 7 used (12 remaining)</span>
        </div>
        <div class="flex items-center justify-between text-slate-600 dark:text-slate-300">
          <span class="flex items-center space-x-1.5"><svg class="w-4 h-4 text-emerald-600 stroke-current" fill="none"
              viewBox="0 0 24 24" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
            </svg><span>Employee Mailbox:</span></span>
          <span class="font-bold text-emerald-600 font-mono text-[11px]" id="modal-emp-email-status">Verified
            Active</span>
        </div>
      </div>

      <!-- Simulated Email Preview Card -->
      <div
        class="p-4 rounded-2xl bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 shadow-inner space-y-2.5 font-sans text-xs">
        <div class="border-b border-slate-100 dark:border-slate-800 pb-2 space-y-1">
          <div class="flex items-center text-slate-500">
            <span class="w-16 font-semibold text-slate-400">To:</span>
            <span class="font-mono font-medium text-slate-800 dark:text-slate-200"
              id="mail-to-email">shraoshibasak.9090@gmail.com</span>
          </div>
          <div class="flex items-center text-slate-500">
            <span class="w-16 font-semibold text-slate-400">Subject:</span>
            <span class="font-bold text-slate-800 dark:text-white" id="mail-subject">[APPROVED] Casual Leave Authorized
              (LR-2026-089)</span>
          </div>
        </div>

        <div class="text-slate-700 dark:text-slate-300 space-y-2 py-1 leading-relaxed text-[11px]">
          <p>Dear <strong id="mail-emp-name">Shraoshi Basak</strong> (<span id="mail-emp-id"
              class="font-mono font-medium text-slate-600 dark:text-slate-400">EMP-2026-01</span>),</p>
          <p>Your application for <strong id="mail-leave-type">Casual Leave (CL)</strong> for <strong
              id="mail-duration">3 Days</strong> (<span id="mail-dates">08 Nov - 10 Nov 2026</span>) has been officially
            <strong>APPROVED</strong> by General Management.</p>
          <p
            class="text-slate-500 text-[10px] bg-slate-50 dark:bg-slate-900 p-2 rounded-lg border border-slate-100 dark:border-slate-800">
            &bull; Shift handover confirmed with Front Office Back-Desk.<br>
            &bull; <span id="mail-days-deducted">3</span> Days deducted from your annual allowance and synchronized with
            <strong>Leave Assign</strong>.
          </p>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="flex items-center justify-between pt-4 border-t border-slate-100 dark:border-slate-800 mt-4">
        <span class="text-[10px] text-slate-400 flex items-center space-x-1">
          <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd"
              d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
              clip-rule="evenodd" />
          </svg>
          <span>Auto-syncs to Leave Assign upon confirmation</span>
        </span>
        <div class="flex items-center space-x-2">
          <button type="button" class="btn-Aurelia-secondary text-xs py-2 px-3 btn-close-modal">Cancel</button>
          <button type="button" id="btn-confirm-dispatch-email"
            class="btn-Aurelia-primary text-xs py-2 px-4 font-bold shadow-md flex items-center space-x-1.5 cursor-pointer">
            <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
            </svg>
            <span id="btn-dispatch-text">Confirm & Dispatch Email</span>
          </button>
        </div>
      </div>

    </div>
  </div>

  <!-- ========================================================================= -->
  <!-- MODAL: COMPOSE & SEND EMAIL TO LOGGED-IN EMPLOYEE                         -->
  <!-- ========================================================================= -->
  <div id="modal-send-mail"
    class="fixed inset-0 bg-[#14213D]/60 backdrop-blur-md z-50 flex items-center justify-center p-4 hidden">
    <form id="form-send-mail"
      class="Aurelia-card w-full max-w-lg p-6 dark:bg-slate-900 shadow-2xl relative rounded-3xl border border-slate-200 dark:border-slate-800"
      novalidate>

      <!-- Modal Header -->
      <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-800">
        <div class="flex items-center space-x-2.5">
          <div
            class="w-10 h-10 rounded-xl bg-sky-500/10 text-sky-600 flex items-center justify-center font-bold">
            <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
            </svg>
          </div>
          <div>
            <h3 class="text-sm font-bold text-slate-900 dark:text-white">Compose &amp; Send Mail</h3>
            <p class="text-[11px] text-slate-400">Official HR email dispatch to employee</p>
          </div>
        </div>
        <button type="button" class="text-slate-400 hover:text-slate-600 btn-close-modal p-1 cursor-pointer">✕</button>
      </div>

      <!-- Email Compose Card -->
      <div
        class="my-4 p-4 rounded-2xl bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 shadow-inner space-y-3 font-sans text-xs">

        <div class="flex items-center border-b border-slate-100 dark:border-slate-800 pb-2">
          <label for="send-mail-from" class="w-16 font-semibold text-slate-400 flex-shrink-0">From:</label>
          <input type="email" id="send-mail-from" value="companymail@gmail.com" readonly
            class="w-full bg-transparent font-mono font-medium text-slate-700 dark:text-slate-300 focus:outline-none cursor-default">
        </div>

        <div class="flex items-center border-b border-slate-100 dark:border-slate-800 pb-2">
          <label for="send-mail-to" class="w-16 font-semibold text-slate-400 flex-shrink-0">To:</label>
          <input type="email" id="send-mail-to" value="" required
            class="w-full bg-transparent font-mono font-semibold text-slate-900 dark:text-white focus:outline-none"
            placeholder="Employee email address">
        </div>

        <div class="flex items-center border-b border-slate-100 dark:border-slate-800 pb-2">
          <label for="send-mail-subject" class="w-16 font-semibold text-slate-400 flex-shrink-0">Subject:</label>
          <input type="text" id="send-mail-subject" required
            class="w-full bg-transparent font-semibold text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none"
            placeholder="Enter email subject...">
        </div>

        <div class="pt-1">
          <label for="send-mail-body" class="block text-[11px] font-semibold text-slate-400 mb-1.5">Message Body:</label>
          <textarea id="send-mail-body" rows="6" required
            class="w-full rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-3 text-xs text-slate-800 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#FCA311] resize-y"
            placeholder="Write your message here..."></textarea>
        </div>

      </div>

      <!-- Modal Footer -->
      <div class="flex items-center justify-between pt-4 border-t border-slate-100 dark:border-slate-800">
        <span class="text-[10px] text-slate-400" id="send-mail-context-label">Ready to compose</span>
        <div class="flex items-center space-x-2">
          <button type="button" class="btn-Aurelia-secondary text-xs py-2 px-3 btn-close-modal cursor-pointer">Cancel</button>
          <button type="submit" id="btn-submit-send-mail"
            class="btn-Aurelia-primary text-xs py-2 px-4 font-bold shadow-md flex items-center space-x-1.5 cursor-pointer">
            <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
            </svg>
            <span>Send Mail</span>
          </button>
        </div>
      </div>

    </form>
  </div>
HTML;
$pageScripts = <<<'HTML'
<script>
$(document).ready(function () {
      // 1. STATUS FILTER DROPDOWN & SEARCH
      function filterLeaveRequests() {
        const st = $('#select-lr-status').val() || 'all';
        const q = ($('#input-lr-search').val() || '').toLowerCase().trim();

        $('#page-lr-tbody > tr[id^="row-"]:not(.is-deleted)').each(function () {
          const rowStatus = $(this).attr('data-status') || $(this).data('status');
          const matchesStatus = (st === 'all' || rowStatus === st);
          const matchesSearch = !q || $(this).text().toLowerCase().includes(q);
          const showRow = matchesStatus && matchesSearch;

          $(this).toggle(showRow);

          const rowId = $(this).attr('id');
          if (!showRow && rowId) {
            $('#detail-' + rowId.replace('row-', '')).addClass('hidden');
          }
        });

        // Update footer summary count
        const visibleCount = $('#page-lr-tbody > tr[id^="row-"]:not(.is-deleted):visible').length;
        const totalRows = $('#page-lr-tbody > tr[id^="row-"]:not(.is-deleted)').length;
        $('#lr-table-summary').text(`Showing ${visibleCount} of ${totalRows} Leave Requests`);
      }

      $('#select-lr-status').on('change', filterLeaveRequests);
      $('#input-lr-search').on('input', filterLeaveRequests);

      // 3. APPLY ON BEHALF MODAL
      $('#btn-apply-behalf').on('click', function () { $('#modal-apply-behalf').removeClass('hidden'); });
      $('.btn-close-modal').on('click', function () {
        $('#modal-apply-behalf').addClass('hidden');
        $('#modal-email-approval').addClass('hidden');
        $('#modal-send-mail').addClass('hidden');
      });

      function resolveEmployeeEmail(empCode, rowEmail) {
        const direct = String(rowEmail || '').trim();
        if (direct) return direct;
        const fromStaff = currentEmployeesEmailMap[String(empCode || '').toUpperCase()];
        if (fromStaff) return fromStaff;
        try {
          if (window.Auth && window.Auth.state && window.Auth.state.currentUser && window.Auth.state.currentUser.email) {
            return String(window.Auth.state.currentUser.email).trim();
          }
        } catch (e) { }
        try {
          const raw = localStorage.getItem('aurelia_auth_user') || sessionStorage.getItem('aurelia_auth_user');
          if (raw) {
            const parsed = JSON.parse(raw);
            if (parsed && parsed.email) return String(parsed.email).trim();
          }
        } catch (e) { }
        return 'staff@aureliahotel.com';
      }

      $(document).on('click', '.btn-open-send-mail', function (e) {
        e.preventDefault();
        e.stopPropagation();
        const $btn = $(this);
        const $row = $btn.closest('tr');
        const empCode = $btn.attr('data-emp') || $row.attr('data-emp') || '';
        const empName = $btn.attr('data-name') || $row.attr('data-name') || '';
        const rowEmail = $btn.attr('data-email') || $row.attr('data-email') || '';
        const toEmail = resolveEmployeeEmail(empCode, rowEmail);

        $('#send-mail-from').val('companymail@gmail.com');
        $('#send-mail-to').val(toEmail);
        $('#send-mail-subject').val('');
        $('#send-mail-body').val('');
        $('#send-mail-context-label').text(empName ? `${empName} (${empCode})` : 'Ready to compose');
        $('#modal-send-mail').removeClass('hidden');
        $('#send-mail-subject').focus();
      });

      $('#form-send-mail').on('submit', function (e) {
        e.preventDefault();
        const fromEmail = $.trim($('#send-mail-from').val()) || 'companymail@gmail.com';
        const toEmail = $.trim($('#send-mail-to').val());
        const subject = $.trim($('#send-mail-subject').val());
        const body = $.trim($('#send-mail-body').val());

        if (!toEmail || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(toEmail)) {
          if (typeof showToast === 'function') showToast('Please enter a valid employee email address.', 'error');
          $('#send-mail-to').focus();
          return;
        }
        if (!subject) {
          if (typeof showToast === 'function') showToast('Please enter a mail subject.', 'error');
          $('#send-mail-subject').focus();
          return;
        }
        if (!body) {
          if (typeof showToast === 'function') showToast('Please enter the mail message body.', 'error');
          $('#send-mail-body').focus();
          return;
        }

        if (typeof window.AureliaNotifications !== 'undefined') {
          window.AureliaNotifications.push({
            title: 'Email Sent',
            description: `Sent "${subject}" from ${fromEmail} to ${toEmail}.`,
            category: 'Leave Requests',
            module: 'Leave Management',
            recordId: toEmail,
            actionLabel: 'View Leave Requests',
            actionUrl: 'human-resources/leave-request.php',
            important: false
          });
        }

        $('#modal-send-mail').addClass('hidden');
        $('#form-send-mail')[0].reset();
        $('#send-mail-from').val('companymail@gmail.com');
        if (typeof showToast === 'function') {
          showToast(`Mail sent successfully to ${toEmail}!`, 'success');
        }
      });

      // 4. FLOATING NOTIFICATION GENERATOR
      function triggerLeaveNotification(notifData) {
        const notifId = 'notif-' + Date.now();
        const html = `
          <div id="${notifId}" class="animate-slide-in-notif bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl border-2 border-[#FCA311] rounded-2xl p-4 shadow-2xl relative overflow-hidden transition-all">
            <div class="flex items-start justify-between space-x-3">
              <div class="w-10 h-10 rounded-xl bg-[#14213D] text-[#FCA311] flex items-center justify-center flex-shrink-0 shadow-sm relative">
                <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                </svg>
                <span class="absolute -top-1 -right-1 flex h-3 w-3">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                </span>
              </div>
              <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between">
                  <span class="text-[11px] font-bold text-slate-800 dark:text-slate-200">Leave Application</span>
                  <span class="text-[10px] text-slate-400">Just now</span>
                </div>
                <div class="mt-1.5 flex items-baseline space-x-2">
                  <h4 class="font-bold text-slate-900 dark:text-white text-xs truncate">${notifData.name}</h4>
                  <span class="font-mono text-slate-600 dark:text-slate-400 text-[11px] font-medium">${notifData.emp}</span>
                </div>
                <p class="text-[11px] text-slate-600 dark:text-slate-300 mt-1 leading-snug">
                  Applied for <strong>${notifData.type} (${notifData.days} Days)</strong> &bull; ${notifData.dates}
                </p>
                <p class="text-[10px] text-slate-400 italic mt-0.5 truncate">
                  "${notifData.reason}"
                </p>
                <div class="mt-3 flex items-center space-x-2">
                  <button type="button" class="btn-Aurelia-primary text-[11px] py-1 px-3 font-bold shadow-sm btn-quick-approve-notif"
                    data-id="${notifData.id}" data-emp="${notifData.emp}" data-name="${notifData.name}" data-email="${notifData.email}" data-type="${notifData.type}" data-days="${notifData.days}" data-dates="${notifData.dates}">
                    Review & Approve
                  </button>
                  <button type="button" class="btn-Aurelia-secondary text-[11px] py-1 px-2.5 text-slate-600 btn-view-row-notif" data-row="${notifData.id}">
                    Locate Row
                  </button>
                </div>
              </div>
              <button type="button" class="text-slate-400 hover:text-slate-600 p-1 btn-dismiss-notif" data-target="${notifId}">✕</button>
            </div>
          </div>
        `;
        $('#leave-notif-dock').append(html);
      }

      // Helper to mark a leave request popup as seen so it will NOT pop up again on refresh
      function markLeaveNotifSeen(reqId) {
        if (!reqId) reqId = 'LR-2026-089';
        localStorage.setItem('aurelia_leave_notif_seen_' + reqId, 'true');
      }

      // Close Center Notification Modal & mark as seen
      $('.btn-close-center-notif').on('click', function () {
        $('#modal-center-leave-notif').addClass('hidden');
        markLeaveNotifSeen('LR-2026-089');
      });

      // Locate Row directly from Center Modal
      $(document).on('click', '#btn-center-locate-row', function () {
        const rowId = $(this).attr('data-row') || 'LR-2026-089';
        markLeaveNotifSeen(rowId);
        $('#modal-center-leave-notif').addClass('hidden');
        const $row = $('#row-' + rowId);
        if ($row.length) {
          $('html, body').animate({ scrollTop: $row.offset().top - 140 }, 450);
          $row.addClass('row-highlight-pulse');
          setTimeout(() => $row.removeClass('row-highlight-pulse'), 3500);
        }
      });

      // "See More" directly redirects to the inside message inside the row & marks as seen
      $(document).on('click', '#btn-toggle-reason-see-more', function (e) {
        e.preventDefault();
        const rowId = $(this).attr('data-row') || 'LR-2026-089';
        markLeaveNotifSeen(rowId);

        // 1. Close popup modal
        $('#modal-center-leave-notif').addClass('hidden');

        // 2. Expand inside message drawer in the row
        const $detail = $('#detail-' + rowId);
        const $row = $('#row-' + rowId);
        if ($detail.length) $detail.removeClass('hidden');

        // 3. Smooth scroll directly to the row message
        if ($row.length) {
          $('html, body').animate({ scrollTop: $row.offset().top - 120 }, 450);
          $row.addClass('row-highlight-pulse');
          if ($detail.length) {
            $detail.find('.inside-message-box').addClass('ring-2 ring-[#FCA311] ring-offset-2');
            setTimeout(() => {
              $detail.find('.inside-message-box').removeClass('ring-2 ring-[#FCA311] ring-offset-2');
            }, 3500);
          }
          setTimeout(() => $row.removeClass('row-highlight-pulse'), 3500);
        }
      });

      // Collapse Inside Message Drawer
      $(document).on('click', '.btn-collapse-inside-msg', function () {
        const target = $(this).data('target');
        $('#' + target).addClass('hidden');
      });

      // Clicking any leave request row toggles its inside message drawer & marks as seen
      $(document).on('click', '#page-lr-tbody > tr[id^="row-"] td', function (e) {
        if ($(e.target).closest('button, a, input').length) return;
        const reqCode = $(this).closest('tr').attr('data-id') || 'LR-2026-089';
        markLeaveNotifSeen(reqCode);
        $('#detail-' + reqCode).toggleClass('hidden');
      });

      function getLeaveApiUrl() {
        return window.AureliaNotifications
          ? window.AureliaNotifications.resolveUrl('assets/api/leave.php')
          : '../assets/api/leave.php';
      }

      function escapeHtmlLr(str) {
        return String(str == null ? '' : str)
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;')
          .replace(/'/g, '&#39;');
      }

      let currentAllocationsMap = {};
      let currentEmployeesEmailMap = {};
      let currentApprovalContext = null;
      let hasCheckedInitialPopup = false;

      function renderLeaveRequestsData(res) {
        if (!res || !res.success) return;
        const requests = Array.isArray(res.requests) ? res.requests : (Array.isArray(res.data) ? res.data : []);
        const summary = res.request_summary || {};
        const employees = Array.isArray(res.employees) ? res.employees : [];
        const categories = Array.isArray(res.categories) ? res.categories : [];
        const allocations = Array.isArray(res.allocations) ? res.allocations : [];

        currentAllocationsMap = {};
        allocations.forEach(al => {
          currentAllocationsMap[String(al.emp_code || '').toUpperCase()] = al;
        });

        currentEmployeesEmailMap = {};
        employees.forEach(emp => {
          const codeKey = String(emp.emp_code || '').toUpperCase();
          if (codeKey && emp.email) {
            currentEmployeesEmailMap[codeKey] = String(emp.email).trim();
          }
        });

        if (summary.all !== undefined) {
          $('#select-lr-status option[value="all"]').text('All Requests');
          $('#select-lr-status option[value="pending"]').text('Pending Review');
          $('#select-lr-status option[value="approved"]').text('Approved');
          $('#select-lr-status option[value="rejected"]').text('Rejected');
        }

        const $empSelect = $('#select-apply-emp');
        if ($empSelect.length && employees.length > 0) {
          const prevEmp = $empSelect.val();
          $empSelect.empty();
          employees.forEach(emp => {
            $empSelect.append(`<option value="${escapeHtmlLr(emp.emp_code)}">${escapeHtmlLr(emp.name)} (${escapeHtmlLr(emp.emp_code)})</option>`);
          });
          if (prevEmp && employees.some(e => e.emp_code === prevEmp)) {
            $empSelect.val(prevEmp);
          }
        }

        const $typeSelect = $('#select-apply-type');
        if ($typeSelect.length && categories.length > 0) {
          const prevType = $typeSelect.val();
          $typeSelect.empty();
          categories.forEach(cat => {
            $typeSelect.append(`<option value="${escapeHtmlLr(cat.name)}">${escapeHtmlLr(cat.name)}</option>`);
          });
          if (prevType && categories.some(c => c.name === prevType)) {
            $typeSelect.val(prevType);
          }
        }

        const $tbody = $('#page-lr-tbody');
        $tbody.empty();

        if (requests.length === 0) {
          $tbody.append(`<tr><td colspan="5" class="py-8 text-center text-slate-400">No leave requests found.</td></tr>`);
        } else {
          requests.forEach(req => {
            const code = String(req.req_code || '');
            const st = String(req.status || 'pending').toLowerCase();
            const isPending = st === 'pending';
            const isApproved = st === 'approved';
            const isRejected = st === 'rejected';
            const starIcon = isPending ? '<span class="text-[#FCA311] text-xs">★</span>' : '<span class="text-slate-300 text-xs">☆</span>';
            const avatar = escapeHtmlLr(req.avatar || '../assets/img/avatar-male.png');
            const days = Number(req.duration_days) || 1;
            const daysText = `${days} ${days === 1 ? 'Day' : 'Days'}`;
            const shortDates = escapeHtmlLr(String(req.date_range || '').replace(/\s+\d{4}$/, ''));
            const empHash = 'row-' + String(req.emp_code || '').toLowerCase();

            let statusBadge = '<span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Pending</span>';
            let actionCell = `
              <div class="flex items-center justify-end space-x-1.5">
                <span class="text-xs font-mono text-slate-500 dark:text-slate-400 mr-1 whitespace-nowrap">${shortDates}</span>
                <button class="btn-Aurelia-primary text-[10px] py-1 px-2.5 font-bold btn-approve-lr cursor-pointer" data-target="${escapeHtmlLr(code)}" data-db-id="${escapeHtmlLr(req.id)}">Approve</button>
                <button class="btn-Aurelia-secondary text-[10px] py-1 px-2 text-rose-600 btn-reject-lr cursor-pointer" data-target="${escapeHtmlLr(code)}" data-db-id="${escapeHtmlLr(req.id)}">Reject</button>
              </div>
            `;

            if (isApproved) {
              statusBadge = '<span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#15803d] text-white shadow-2xs">Approved</span>';
              actionCell = `
                <div class="flex items-center justify-end space-x-1.5">
                  <span class="inline-flex items-center space-x-1 text-emerald-600 font-semibold text-[11px]">
                    <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    <span>Email Dispatched</span>
                  </span>
                  <button type="button" class="btn-open-send-mail text-[10px] text-sky-600 hover:underline font-bold ml-1 cursor-pointer" data-req="${escapeHtmlLr(code)}" data-emp="${escapeHtmlLr(req.emp_code)}" data-name="${escapeHtmlLr(req.emp_name)}" data-email="${escapeHtmlLr(req.email || '')}">Send Mail &rarr;</button>
                </div>
              `;
            } else if (isRejected) {
              statusBadge = '<span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">Rejected</span>';
              actionCell = '<span class="text-rose-600 font-semibold text-[11px]">Declined</span>';
            }

            $tbody.append(`
              <tr
                class="hover:bg-amber-50/40 dark:hover:bg-slate-800/60 transition-all border-b border-slate-100 dark:border-slate-800/80 group cursor-pointer"
                data-status="${escapeHtmlLr(st)}" id="row-${escapeHtmlLr(code)}" data-id="${escapeHtmlLr(code)}" data-db-id="${escapeHtmlLr(req.id)}"
                data-emp="${escapeHtmlLr(req.emp_code)}" data-name="${escapeHtmlLr(req.emp_name)}" data-role="${escapeHtmlLr(req.role || '')}"
                data-email="${escapeHtmlLr(req.email || '')}" data-type="${escapeHtmlLr(req.leave_type)}" data-days="${escapeHtmlLr(days)}"
                data-dates="${escapeHtmlLr(req.date_range || '')}" data-reason="${escapeHtmlLr(req.reason || '')}">
                <td class="py-3 px-3 whitespace-nowrap text-left">
                  <div class="flex items-center space-x-2">
                    ${starIcon}
                    <span class="px-2 py-0.5 rounded text-xs font-mono font-bold bg-[#FCA311] text-black inline-block shadow-2xs">${escapeHtmlLr(req.emp_code)}</span>
                  </div>
                </td>
                <td class="py-3 px-3 whitespace-nowrap text-left">
                  <div class="flex items-center space-x-2.5 min-w-0">
                    <img src="${avatar}" alt="${escapeHtmlLr(req.emp_name)}" class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl object-cover shadow-xs border border-white/60 dark:border-slate-700 flex-shrink-0">
                    <div class="font-bold text-slate-900 dark:text-white text-xs truncate">${escapeHtmlLr(req.emp_name)}</div>
                  </div>
                </td>
                <td class="py-3 px-3 text-left">
                  <div class="flex items-center space-x-1.5 text-xs w-full min-w-0 overflow-hidden">
                    <span class="font-bold text-slate-900 dark:text-white flex-shrink-0 whitespace-nowrap">${escapeHtmlLr(req.leave_type)} &bull; ${escapeHtmlLr(daysText)}</span>
                    <span class="text-slate-400 dark:text-slate-500 flex-shrink-0">&mdash;</span>
                    <span class="text-slate-500 dark:text-slate-400 truncate min-w-0">${escapeHtmlLr(req.reason || '')}${req.station ? ' &bull; ' + escapeHtmlLr(req.station) : ''}</span>
                  </div>
                </td>
                <td class="py-3 px-2 text-center status-col whitespace-nowrap">${statusBadge}</td>
                <td class="py-3 px-3 text-center whitespace-nowrap action-col">${actionCell}</td>
              </tr>
              <tr id="detail-${escapeHtmlLr(code)}"
                class="hidden bg-gradient-to-r from-amber-50/70 via-white/90 to-amber-50/50 dark:from-slate-800/80 dark:via-slate-900/90 dark:to-slate-800/80 border-b border-amber-200/70 dark:border-slate-700/80 transition-all">
                <td colspan="5" class="py-3 px-4 sm:px-6">
                  <div class="inside-message-box rounded-2xl p-4 sm:p-5 bg-white/95 dark:bg-slate-800/95 border border-amber-200/90 dark:border-slate-700 shadow-md space-y-3 transition-all text-left w-full block">
                    <div class="lr-msg-header flex flex-wrap items-center justify-between border-b border-slate-100 dark:border-slate-700/80 pb-2.5 gap-2">
                      <div class="flex items-center flex-wrap gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#FCA311] shadow-xs flex-shrink-0"></span>
                        <span class="font-bold text-slate-900 dark:text-white text-xs tracking-wide">Inside Employee Message &amp; Duty Handover</span>
                        <span class="lr-msg-badge px-2.5 py-1 rounded text-xs font-mono font-bold bg-[#FCA311] text-black inline-flex shadow-2xs whitespace-nowrap flex-shrink-0">${escapeHtmlLr(req.emp_code)}</span>
                      </div>
                      <div class="flex items-center flex-wrap gap-x-2 gap-y-1 text-[11px] text-slate-400">
                        <span class="whitespace-nowrap">Dates: ${escapeHtmlLr(req.date_range || '')}</span>
                        <span>&bull;</span>
                        <span class="font-mono text-slate-600 dark:text-slate-300 whitespace-nowrap">${escapeHtmlLr(req.email || '')}</span>
                      </div>
                    </div>
                    <div class="p-3.5 rounded-xl bg-amber-50/40 dark:bg-slate-900/60 border border-amber-100 dark:border-slate-800 text-xs text-slate-800 dark:text-slate-200 leading-relaxed italic text-left">
                      <span class="font-semibold text-[#14213D] dark:text-[#FCA311] not-italic block mb-1">Employee Note:</span>
                      "${escapeHtmlLr(req.handover_note || req.reason || '')}"
                    </div>
                    <div class="lr-msg-footer flex flex-wrap items-center justify-between pt-1 gap-2 text-xs">
                      <div class="flex items-center flex-wrap gap-x-4 gap-y-1 text-[11px] text-slate-500 dark:text-slate-400">
                        <div><span class="font-semibold text-slate-700 dark:text-slate-300">Leave Type:</span> ${escapeHtmlLr(req.leave_type)} &bull; ${escapeHtmlLr(daysText)}</div>
                        <div><span class="font-semibold text-slate-700 dark:text-slate-300">Department:</span> ${escapeHtmlLr(req.department || 'Front Office')}</div>
                      </div>
                      <div class="flex items-center space-x-2 flex-shrink-0">
                        ${isPending ? `<button class="btn-Aurelia-primary text-xs py-1.5 px-3.5 font-bold btn-approve-lr cursor-pointer" data-target="${escapeHtmlLr(code)}" data-db-id="${escapeHtmlLr(req.id)}">Approve &amp; Dispatch Email</button><button class="btn-Aurelia-secondary text-xs py-1.5 px-3 text-rose-600 btn-reject-lr cursor-pointer" data-target="${escapeHtmlLr(code)}" data-db-id="${escapeHtmlLr(req.id)}">Reject</button>` : ''}
                        <button type="button" class="text-xs text-slate-400 hover:text-slate-600 px-2 py-1 btn-collapse-inside-msg cursor-pointer whitespace-nowrap" data-target="detail-${escapeHtmlLr(code)}">Close Message ▲</button>
                      </div>
                    </div>
                  </div>
                </td>
              </tr>
            `);
          });
        }

        filterLeaveRequests();

        if (!hasCheckedInitialPopup) {
          hasCheckedInitialPopup = true;
          const featuredPending = requests.find(r => r.req_code === 'LR-2026-089' && r.status === 'pending');
          const isSeen = featuredPending && localStorage.getItem('aurelia_leave_notif_seen_' + featuredPending.req_code) === 'true';
          if (featuredPending && !isSeen) {
            setTimeout(() => $('#modal-center-leave-notif').removeClass('hidden'), 900);
          }
        }
      }

      function loadLeaveRequestsFromApi() {
        return $.ajax({
          url: getLeaveApiUrl(),
          method: 'GET',
          dataType: 'json',
          data: { mode: 'request' },
          success: function (res) {
            renderLeaveRequestsData(res);
          }
        });
      }
      window.loadLeaveRequestsFromApi = loadLeaveRequestsFromApi;

      // 5. CURRENT APPROVAL CONTEXT
      function openEmailApprovalModal(ctx) {
        currentApprovalContext = ctx;
        $('#mail-to-email').text(ctx.email);
        $('#mail-subject').text(`[APPROVED] ${ctx.type} Authorized (${ctx.id})`);
        $('#mail-emp-name').text(ctx.name);
        $('#mail-emp-id').text(ctx.emp);
        $('#mail-leave-type').text(ctx.type);
        $('#mail-duration').text(`${ctx.days} Days`);
        $('#mail-dates').text(ctx.dates);
        $('#mail-days-deducted').text(ctx.days);

        const alloc = currentAllocationsMap[String(ctx.emp || '').toUpperCase()];
        if (alloc) {
          const tLower = String(ctx.type || '').toLowerCase();
          const d = Number(ctx.days) || 0;
          if (tLower.includes('comp')) {
            $('#modal-sync-info').text(`Comp Off: ${alloc.co_days} \u2192 ${Math.max(0, alloc.co_days - d)} remaining in Leave Assign`);
          } else {
            let oldU = alloc.cl_used, q = alloc.cl_quota;
            if (tLower.includes('sick') || tLower.includes('(sl)')) { oldU = alloc.sl_used; q = alloc.sl_quota; }
            else if (tLower.includes('earned') || tLower.includes('(el)')) { oldU = alloc.el_used; q = alloc.el_quota; }
            const newU = oldU + d;
            $('#modal-sync-info').text(`${ctx.type}: ${oldU} \u2192 ${newU} used (${Math.max(0, q - newU)} remaining in Leave Assign)`);
          }
        } else {
          $('#modal-sync-info').text(`${ctx.type}: balance deduction scheduled in Leave Assign`);
        }

        $('#modal-email-approval').removeClass('hidden');
      }

      // Click Approve on Row or Notification
      $(document).on('click', '.btn-approve-lr, .btn-quick-approve-notif', function (e) {
        e.preventDefault();
        e.stopPropagation();
        const $btn = $(this);
        let ctx = {
          id: $btn.data('id') || $btn.data('target') || 'LR-2026-089',
          dbId: parseInt($btn.data('db-id') || '0', 10) || 0,
          emp: $btn.data('emp') || 'EMP-2026-01',
          name: $btn.data('name') || 'Shraoshi Basak',
          email: $btn.data('email') || 'shraoshibasak.9090@gmail.com',
          type: $btn.data('type') || 'Casual Leave (CL)',
          days: $btn.data('days') || 3,
          dates: $btn.data('dates') || '08 Nov - 10 Nov 2026'
        };

        const $row = $('#row-' + ctx.id);
        if ($row.length && !$btn.data('email')) {
          ctx.id = $row.data('id');
          ctx.dbId = parseInt($row.attr('data-db-id') || '0', 10) || ctx.dbId;
          ctx.emp = $row.data('emp');
          ctx.name = $row.data('name');
          ctx.email = $row.data('email');
          ctx.type = $row.data('type');
          ctx.days = $row.data('days');
          ctx.dates = $row.data('dates');
        }

        openEmailApprovalModal(ctx);
      });

      // Confirm & Dispatch Email Button in Modal -> Persist Approval & Sync Balance to MySQL
      $('#btn-confirm-dispatch-email').on('click', function () {
        if (!currentApprovalContext) return;
        const ctx = currentApprovalContext;
        const $btn = $(this);
        $btn.prop('disabled', true);
        $('#btn-dispatch-text').text('Saving Approval & Syncing MySQL...');

        $.ajax({
          url: getLeaveApiUrl(),
          method: 'POST',
          dataType: 'json',
          data: {
            action: 'approve_request',
            id: ctx.dbId || 0,
            req_code: ctx.id
          },
          success: function (res) {
            if (!res || !res.success) {
              if (typeof showToast === 'function') showToast((res && res.message) || 'Failed to approve leave request.', 'error');
              return;
            }
            markLeaveNotifSeen(ctx.id);
            renderLeaveRequestsData(res);
            $('.btn-quick-approve-notif[data-id="' + ctx.id + '"]').closest('.animate-slide-in-notif').remove();
            $('#modal-email-approval').addClass('hidden');

            if (typeof window.AureliaNotifications !== 'undefined') {
              window.AureliaNotifications.push({
                title: 'Leave Request Approved',
                description: `${ctx.type} for ${ctx.name} (${ctx.emp}) approved & synced with Leave Assign.`,
                category: 'Leave Requests',
                module: 'Leave Management',
                recordId: ctx.id,
                actionLabel: 'View Request',
                actionUrl: `human-resources/leave-request.php?highlight=${encodeURIComponent(ctx.id)}`,
                important: false,
                dedupeKey: `lr-approved-${ctx.id}`
              });
            }

            if (typeof showToast === 'function') {
              showToast(`\u2713 Approved ${ctx.id} in MySQL & synchronized with Leave Assign!`, 'success');
            }
          },
          error: function (xhr) {
            const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Error approving request in MySQL.';
            if (typeof showToast === 'function') showToast(msg, 'error');
          },
          complete: function () {
            $btn.prop('disabled', false);
            $('#btn-dispatch-text').text('Confirm & Dispatch Email');
          }
        });
      });

      // Reject Handler -> Persist Rejected Status to MySQL
      $(document).on('click', '.btn-reject-lr', function (e) {
        e.stopPropagation();
        const id = $(this).data('target');
        const dbId = parseInt($(this).attr('data-db-id') || '0', 10) || 0;
        const $row = $('#row-' + id);
        const empName = $row.data('name') || 'Staff Member';

        $.ajax({
          url: getLeaveApiUrl(),
          method: 'POST',
          dataType: 'json',
          data: {
            action: 'reject_request',
            id: dbId,
            req_code: id
          },
          success: function (res) {
            if (!res || !res.success) {
              if (typeof showToast === 'function') showToast((res && res.message) || 'Failed to reject leave request.', 'error');
              return;
            }
            markLeaveNotifSeen(id);
            renderLeaveRequestsData(res);
            if (typeof window.AureliaNotifications !== 'undefined') {
              window.AureliaNotifications.push({
                title: 'Leave Request Rejected',
                description: `Leave application ${id} for ${empName} was declined.`,
                category: 'Leave Requests',
                module: 'Leave Management',
                recordId: id,
                actionLabel: 'View Request',
                actionUrl: `human-resources/leave-request.php?highlight=${encodeURIComponent(id)}`,
                important: true,
                dedupeKey: `lr-rejected-${id}`
              });
            }
            if (typeof showToast === 'function') showToast('Leave request declined and updated in MySQL.', 'success');
          },
          error: function (xhr) {
            const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Error updating leave request in MySQL.';
            if (typeof showToast === 'function') showToast(msg, 'error');
          }
        });
      });

      // Submit Application On Behalf -> Persist to MySQL and display new request
      $('#form-apply-behalf').on('submit', function (e) {
        e.preventDefault();
        const empCode = $('#select-apply-emp').val() || 'EMP-2026-01';
        const leaveType = $('#select-apply-type').val() || 'Casual Leave (CL)';
        const startDate = $('#input-apply-start').val() || '';
        const endDate = $('#input-apply-end').val() || startDate;
        const reason = ($('#input-apply-reason').val() || '').trim() || 'Operational conference attendance & personal leave.';

        const $btn = $(this).find('button[type="submit"]');
        $btn.prop('disabled', true);

        $.ajax({
          url: getLeaveApiUrl(),
          method: 'POST',
          dataType: 'json',
          data: {
            action: 'apply_leave',
            emp_code: empCode,
            leave_type: leaveType,
            start_date: startDate,
            end_date: endDate,
            reason: reason
          },
          success: function (res) {
            if (!res || !res.success || !res.data) {
              if (typeof showToast === 'function') showToast((res && res.message) || 'Failed to submit leave request.', 'error');
              return;
            }
            const created = res.data;
            $('#modal-apply-behalf').addClass('hidden');
            $('#form-apply-behalf')[0].reset();
            renderLeaveRequestsData(res);
            if (typeof showToast === 'function') showToast(`Leave application ${created.req_code} submitted to MySQL!`, 'success');

            if (typeof window.AureliaNotifications !== 'undefined') {
              window.AureliaNotifications.push({
                title: 'New Leave Request',
                description: `${created.emp_name} (${created.emp_code}) submitted a new ${created.leave_type} request.`,
                category: 'Leave Requests',
                module: 'Leave Management',
                recordId: created.req_code,
                actionLabel: 'View Request',
                actionUrl: `human-resources/leave-request.php?highlight=${encodeURIComponent(created.req_code)}`,
                important: true,
                critical: true,
                dedupeKey: `lr-submit-${created.req_code}`
              });
            }

            const initials = String(created.emp_name || 'S').split(/\s+/).filter(Boolean).slice(0, 2).map(w => w[0].toUpperCase()).join('');
            $('#center-notif-avatar').text(initials || 'ST').css('background', 'linear-gradient(135deg, #14213D 0%, #0284c7 60%, #FCA311 100%)');
            $('#center-notif-emp-id').text(created.emp_code);
            $('#center-notif-emp-name').text(created.emp_name);
            $('#center-notif-station').text(`${created.role || 'Staff'} • ${created.department || 'Front Office'}`);
            $('#center-notif-type').text(created.leave_type);
            $('#center-notif-duration').text(`${created.duration_days} Days (${created.date_range})`);
            $('#center-notif-reason-short').text(`"${String(created.reason || '').substring(0, 48)}"`);
            $('#center-notif-email').text(created.email || 'staff@aureliahotel.com');
            $('#btn-center-locate-row').attr('data-row', created.req_code);
            $('#btn-toggle-reason-see-more').attr('data-row', created.req_code);
            $('#modal-center-leave-notif').removeClass('hidden');
          },
          error: function (xhr) {
            const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Error submitting leave request to MySQL.';
            if (typeof showToast === 'function') showToast(msg, 'error');
          },
          complete: function () {
            $btn.prop('disabled', false);
          }
        });
      });

      loadLeaveRequestsFromApi().done(function () {
        try {
          const highlightParam = new URLSearchParams(window.location.search).get('highlight');
          if (highlightParam) {
            const $targetRow = $('#row-' + highlightParam);
            const $targetDetail = $('#detail-' + highlightParam);
            if ($targetDetail.length) $targetDetail.removeClass('hidden');
            if ($targetRow.length) {
              setTimeout(() => {
                $('html, body').animate({ scrollTop: $targetRow.offset().top - 120 }, 450);
                $targetRow.addClass('row-highlight-pulse');
                setTimeout(() => $targetRow.removeClass('row-highlight-pulse'), 3500);
              }, 200);
            }
          }
        } catch (e) { }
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
  <section id="section-leave-request" class="space-y-6">

    <div
      class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
      <div>
        <h2 class="text-lg font-bold text-slate-900">Leave Requests & Approvals Queue</h2>
        <p class="text-xs text-slate-400">Review time-off applications, evaluate duty coverage, and authorize
          approvals</p>
      </div>
      <div class="flex items-center space-x-2.5">
        <button type="button" id="btn-apply-behalf"
          class="btn-Aurelia-primary text-xs py-2 px-3.5 flex items-center space-x-1.5 cursor-pointer">
          <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
          </svg>
          <span>Apply On Behalf</span>
        </button>
      </div>
    </div>

    <!-- Filter Controls -->
    <div class="flex flex-col gap-3">
      <div class="flex items-center space-x-3 w-full md:w-auto">
        <select id="select-lr-status"
          class="Aurelia-input text-xs md:text-sm py-2 pl-4 pr-10 font-semibold cursor-pointer">
          <option value="all" selected>All Requests</option>
          <option value="pending">Pending Review</option>
          <option value="approved">Approved</option>
          <option value="rejected">Rejected</option>
        </select>
      </div>

      <div class="relative w-full">
        <input type="text" id="input-lr-search"
          class="Aurelia-input w-full text-xs md:text-sm pl-9 pr-4 font-medium"
          placeholder="Search leave requests...">
        <svg class="w-4 h-4 stroke-current text-slate-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24"
          stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round"
            d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
        </svg>
      </div>
    </div>

    <div class="Aurelia-card p-0 overflow-hidden">
      <!-- Leave Stream Table (Non-scrollable, table-fixed) -->
      <div id="wrap-table-leave-requests" class="w-full overflow-hidden">
        <table id="table-leave-requests" class="w-full table-fixed text-xs text-center">
          <thead
            class="sticky top-0 z-10 bg-slate-50/95 dark:bg-slate-800/95 backdrop-blur-md text-slate-400 font-semibold text-[11px] border-b border-slate-200/80 dark:border-slate-700/80">
            <tr>
              <th class="py-2.5 px-3 text-left w-32">Employee ID</th>
              <th class="py-2.5 px-3 text-left w-40">Employee</th>
              <th class="py-2.5 px-3 text-left">Leave Application & Reason Snippet</th>
              <th class="py-2.5 px-2 text-center w-24">Status</th>
              <th class="py-2.5 px-3 text-center w-56">Dates & Actions</th>
            </tr>
          </thead>
          <tbody id="page-lr-tbody" class="divide-y divide-slate-100 dark:divide-slate-800/80">

            <!-- 1. Shraoshi Basak -->
            <tr
              class="hover:bg-amber-50/40 dark:hover:bg-slate-800/60 transition-all border-b border-slate-100 dark:border-slate-800/80 group cursor-pointer"
              data-status="pending" id="row-LR-2026-089" data-id="LR-2026-089" data-emp="EMP-2026-01"
              data-name="Shraoshi Basak" data-role="Front Desk Supervisor" data-email="shraoshibasak.9090@gmail.com"
              data-type="Casual Leave (CL)" data-days="3" data-dates="08 Nov - 10 Nov 2026"
              data-reason="Family function; handover to Piyush Barua.">
              <td class="py-3 px-3 whitespace-nowrap text-left">
                <div class="flex items-center space-x-2">
                  <span class="text-[#FCA311] text-xs">★</span>
                  <span
                    class="px-2 py-0.5 rounded text-xs font-mono font-bold bg-[#FCA311] text-black inline-block shadow-2xs">EMP-2026-01</span>
                </div>
              </td>
              <td class="py-3 px-3 whitespace-nowrap text-left">
                <div class="flex items-center space-x-2.5 min-w-0">
                  <img src="../assets/img/avatar-female.png" alt="Shraoshi Basak"
                    class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl object-cover shadow-xs border border-white/60 dark:border-slate-700 flex-shrink-0">
                  <div class="font-bold text-slate-900 dark:text-white text-xs truncate">Shraoshi Basak</div>
                </div>
              </td>
              <td class="py-3 px-3 text-left">
                <div class="flex items-center space-x-1.5 text-xs w-full min-w-0 overflow-hidden">
                  <span class="font-bold text-slate-900 dark:text-white flex-shrink-0 whitespace-nowrap">Casual
                    Leave (CL) &bull; 3 Days</span>
                  <span class="text-slate-400 dark:text-slate-500 flex-shrink-0">—</span>
                  <span class="text-slate-500 dark:text-slate-400 truncate min-w-0">Family function; handover to
                    Piyush Barua &bull; Reception Desk 01</span>
                </div>
              </td>
              <td class="py-3 px-2 text-center status-col whitespace-nowrap">
                <span
                  class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Pending</span>
              </td>
              <td class="py-3 px-3 text-center whitespace-nowrap action-col">
                <div class="flex items-center justify-end space-x-1.5">
                  <span class="text-xs font-mono text-slate-500 dark:text-slate-400 mr-1 whitespace-nowrap">08 Nov
                    - 10 Nov</span>
                  <button
                    class="btn-Aurelia-primary text-[10px] py-1 px-2.5 font-bold btn-approve-lr cursor-pointer"
                    data-target="LR-2026-089">Approve</button>
                  <button
                    class="btn-Aurelia-secondary text-[10px] py-1 px-2 text-rose-600 btn-reject-lr cursor-pointer"
                    data-target="LR-2026-089">Reject</button>
                </div>
              </td>
            </tr>

            <!-- Inside Message Drawer for Shraoshi Basak (Opened via "See More" from popup) -->
            <tr id="detail-LR-2026-089"
              class="hidden bg-gradient-to-r from-amber-50/70 via-white/90 to-amber-50/50 dark:from-slate-800/80 dark:via-slate-900/90 dark:to-slate-800/80 border-b border-amber-200/70 dark:border-slate-700/80 transition-all">
              <td colspan="6" class="py-3 px-4 sm:px-6">
                <div
                  class="inside-message-box rounded-2xl p-4 sm:p-5 bg-white/95 dark:bg-slate-800/95 border border-amber-200/90 dark:border-slate-700 shadow-md space-y-3 transition-all text-left w-full block">
                  <div
                    class="lr-msg-header flex flex-wrap items-center justify-between border-b border-slate-100 dark:border-slate-700/80 pb-2.5 gap-2">
                    <div class="flex items-center flex-wrap gap-2">
                      <span class="w-2.5 h-2.5 rounded-full bg-[#FCA311] shadow-xs flex-shrink-0"></span>
                      <span class="font-bold text-slate-900 dark:text-white text-xs tracking-wide">Inside Employee
                        Message & Duty Handover</span>
                      <span
                        class="lr-msg-badge px-2.5 py-1 rounded text-xs font-mono font-bold bg-[#FCA311] text-black inline-flex shadow-2xs whitespace-nowrap flex-shrink-0">EMP-2026-01</span>
                    </div>
                    <div class="flex items-center flex-wrap gap-x-2 gap-y-1 text-[11px] text-slate-400">
                      <span class="whitespace-nowrap">Applied: Today (<?php echo date('jS F, Y'); ?>)</span>
                      <span>&bull;</span>
                      <span class="font-mono text-slate-600 dark:text-slate-300 whitespace-nowrap">shraoshibasak.9090@gmail.com</span>
                    </div>
                  </div>

                  <div
                    class="p-3.5 rounded-xl bg-amber-50/40 dark:bg-slate-900/60 border border-amber-100 dark:border-slate-800 text-xs text-slate-800 dark:text-slate-200 leading-relaxed italic text-left">
                    <span class="font-semibold text-[#14213D] dark:text-[#FCA311] not-italic block mb-1">Employee
                      Note:</span>
                    "Family function; shift coverage handed over to Piyush Barua. Reception Desk 01 handover completed
                    with front office supervisor. All pending guest registration cards and cash floating balance
                    audited and signed over."
                  </div>

                  <div class="lr-msg-footer flex flex-wrap items-center justify-between pt-1 gap-2 text-xs">
                    <div class="flex items-center flex-wrap gap-x-4 gap-y-1 text-[11px] text-slate-500 dark:text-slate-400">
                      <div><span class="font-semibold text-slate-700 dark:text-slate-300">Leave Type:</span>
                        Casual Leave (CL) &bull; 3 Days</div>
                      <div><span class="font-semibold text-slate-700 dark:text-slate-300">Coverage:</span> Piyush
                        Barua (Front Office)</div>
                    </div>
                    <div class="flex items-center space-x-2 flex-shrink-0">
                      <button
                        class="btn-Aurelia-primary text-xs py-1.5 px-3.5 font-bold btn-approve-lr cursor-pointer flex items-center space-x-1"
                        data-target="LR-2026-089">
                        <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                        <span>Approve & Dispatch Email</span>
                      </button>
                      <button
                        class="btn-Aurelia-secondary text-xs py-1.5 px-3 text-rose-600 btn-reject-lr cursor-pointer"
                        data-target="LR-2026-089">Reject</button>
                      <button type="button"
                        class="text-xs text-slate-400 hover:text-slate-600 px-2 py-1 btn-collapse-inside-msg cursor-pointer whitespace-nowrap"
                        data-target="detail-LR-2026-089">Close Message ▲</button>
                    </div>
                  </div>
                </div>
              </td>
            </tr>

            <!-- 2. Piyush Barua -->
            <tr id="row-LR-2026-088"
              class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-all border-b border-slate-100 dark:border-slate-800/80 group cursor-pointer"
              data-status="approved" data-id="LR-2026-088" data-emp="EMP-2026-02"
              data-name="Piyush Barua" data-role="Senior Concierge" data-email="piyushbarua9@gmail.com"
              data-type="Earned Leave (EL)" data-days="5" data-dates="20 Nov - 24 Nov 2026"
              data-reason="Planned family vacation; duty delegated to Shraoshi Basak">
              <td class="py-3 px-3 whitespace-nowrap text-left">
                <div class="flex items-center space-x-2">
                  <span class="text-slate-300 text-xs">☆</span>
                  <span
                    class="px-2 py-0.5 rounded text-xs font-mono font-bold bg-[#FCA311] text-black inline-block shadow-2xs">EMP-2026-02</span>
                </div>
              </td>
              <td class="py-3 px-4 whitespace-nowrap">
                <div class="flex items-center space-x-3">
                  <img src="../assets/img/avatar-male.png" alt="Piyush Barua"
                    class="w-8 h-8 md:w-9 md:h-9 rounded-xl object-cover shadow-xs border border-white/60 dark:border-slate-700 flex-shrink-0">
                  <div class="font-bold text-slate-900 dark:text-white text-xs">Piyush Barua</div>
                </div>
              </td>
              <td class="py-3 px-3 text-left">
                <div class="flex items-center space-x-1.5 text-xs w-full min-w-0 overflow-hidden">
                  <span class="font-bold text-slate-900 dark:text-white flex-shrink-0 whitespace-nowrap">Earned
                    Leave (EL) &bull; 5 Days</span>
                  <span class="text-slate-400 dark:text-slate-500 flex-shrink-0">—</span>
                  <span class="text-slate-500 dark:text-slate-400 truncate min-w-0">Planned family vacation; duty
                    delegated to Shraoshi Basak</span>
                </div>
              </td>
              <td class="py-3 px-2 text-center status-col whitespace-nowrap">
                <span
                  class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#15803d] text-white shadow-2xs">Approved</span>
              </td>
              <td class="py-3 px-3 text-center whitespace-nowrap text-slate-400 text-xs font-mono action-col">
                <div class="flex items-center justify-end">
                  <span class="text-xs font-mono text-slate-500 dark:text-slate-400 whitespace-nowrap">20 Nov - 24
                    Nov</span>
                </div>
              </td>
            </tr>

          </tbody>
        </table>
      </div>
      <div
        class="px-3 sm:px-4 py-2.5 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-2 text-xs text-slate-400">
        <span id="lr-table-summary" class="whitespace-nowrap flex-shrink-0">Showing 2 of 2 Leave Requests</span>
        <span class="whitespace-nowrap flex-shrink-0 text-right">Aurelia Hospitality Labor Standards 2026</span>
      </div>
    </div>

  </section>
</div>

<?php require_once dirname(__DIR__) . '/assets/footer/footer.php'; ?>