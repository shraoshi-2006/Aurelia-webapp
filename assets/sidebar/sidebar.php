<?php
/**
 * Aurelia Hotel & Restaurant Management - Shared Sidebar Navigation
 */
$basePath = isset($basePath) ? (string)$basePath : '';
$activeNav = isset($activeNav) ? (string)$activeNav : 'dashboard';
$isBillingOpen = in_array($activeNav, ['add-bill', 'billing-details'], true);
$hrLeaveItems = ['leave-category', 'leave-assign', 'leave-request'];
$hrPayrollItems = ['salary-grade', 'manage-salary', 'disburse-salary-update', 'pay-slip'];
$hrAllItems = array_merge(
  ['hr-doc-templates', 'hr-employee-list', 'add-employee', 'employee-list', 'holiday-list', 'attendance-list', 'attendance-report'],
  $hrLeaveItems,
  $hrPayrollItems
);
$isHrOpen = in_array($activeNav, $hrAllItems, true);
$isLeaveOpen = in_array($activeNav, $hrLeaveItems, true);
$isPayrollOpen = in_array($activeNav, $hrPayrollItems, true);
$isDeptOpen = in_array($activeNav, ['all-department', 'add-department'], true);
?>
    <aside id="app-sidebar"
      class="fixed lg:sticky top-0 inset-y-0 left-0 z-50 w-64 lg:w-68 flex flex-col justify-between transform -translate-x-full lg:translate-x-0 transition-all duration-300 ease-in-out h-screen overflow-visible">

      <button id="btn-sidebar-collapse" type="button"
        class="text-white flex items-center justify-center cursor-pointer flex-shrink-0" aria-label="Toggle sidebar"
        title="Toggle sidebar">
        <svg class="w-3.5 h-3.5 stroke-current transition-transform duration-300" fill="none" stroke="currentColor"
          viewBox="0 0 24 24" stroke-width="2.5">
          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
        </svg>
      </button>

      <!-- Top Brand Section (Fixed at top) -->
      <div class="p-6 pb-2 sidebar-pad flex-shrink-0">
        <div id="sidebar-brand-wrapper" class="flex items-center justify-between mb-6 relative">
          <div class="flex items-center space-x-3 cursor-pointer group" onclick="window.location.href='<?php echo $basePath; ?>index.php#dashboard'"
            title="Aurelia Hotel &amp; Restaurant">
            <!-- Aurelia Gold Medallion Mark -->
            <div id="sidebar-logo-container"
              class="w-11 h-11 rounded-full flex items-center justify-center flex-shrink-0 transition-transform duration-300 group-hover:scale-105 shadow-md">
              <img id="sidebar-logo-mark" src="<?php echo $basePath; ?>assets/img/aurelia-mark.svg" alt="Aurelia Emblem"
                class="w-11 h-11 rounded-full object-contain">
            </div>
            <div id="sidebar-brand-title" class="flex flex-col min-w-0">
              <h2 class="text-xl font-bold text-[#14213D] tracking-[0.22em] leading-none uppercase"
                style="font-family: 'Cormorant Garamond', Georgia, serif;">AURELIA</h2>
              <div class="w-8 h-[1.5px] bg-[#FCA311] my-1 shadow-xs"></div>
              <span
                class="text-[9px] font-semibold text-[#5C677D] tracking-[0.22em] uppercase leading-tight truncate">Hotel
                &amp; Restaurant</span>
            </div>
          </div>
          <!-- Mobile Close Sidebar Button (lg:hidden) -->
          <button type="button" id="btn-sidebar-close-mobile"
            class="lg:hidden ml-auto w-8 h-8 rounded-xl border border-white/20 bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition-all cursor-pointer shadow-xs"
            aria-label="Close navigation sidebar" title="Close sidebar">
            <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- 1. Dashboard & Quick Add Bill (Pinned Pill Style - Fixed at top) -->
        <nav class="space-y-1.5 mb-1" aria-label="Main navigation">
          <a href="<?php echo ($activeNav === 'dashboard') ? '#dashboard' : $basePath . 'index.php#dashboard'; ?>" data-target="dashboard" class="nav-link Aurelia-nav-item aurelia-pinned-pill<?php echo ($activeNav === 'dashboard') ? ' active' : ''; ?>" title="Dashboard">
            <div class="flex items-center space-x-3.5">
              <svg class="w-5 h-5 stroke-current flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
              </svg>
              <span class="sidebar-label">Dashboard</span>
            </div>
          </a>
          <a href="<?php echo $basePath; ?>billing-management/add-bill.php"
            class="nav-link Aurelia-nav-item aurelia-pinned-pill<?php echo ($activeNav === 'add-bill') ? ' active' : ''; ?>"
            data-target="add-bill" id="btn-dashboard-add-bill" title="Add Bill">
            <div class="flex items-center space-x-3.5">
              <svg class="w-5 h-5 stroke-current flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
              </svg>
              <span class="sidebar-label">Add Bill</span>
            </div>
          </a>
        </nav>

        <!-- Section Label & Underline: Quick Links (Clean Header) -->
        <div class="sidebar-section-header pt-2 pb-0 px-1">
          <div class="sidebar-section-divider w-full h-[1px] bg-white/15 mb-2.5"></div>
          <div class="flex items-center space-x-2">
            <span class="sidebar-label text-[10px] font-bold tracking-[0.2em] uppercase text-[#FCA311]">Quick
              Links</span>
          </div>
          <div class="sidebar-label w-7 h-[1.5px] bg-[#FCA311] mt-1 rounded-full shadow-xs"></div>
        </div>
      </div>

      <!-- =================================================================== -->
      <!-- QUICK LINKS SECTION: DEDICATED SCROLLABLE CONTAINER                 -->
      <!-- =================================================================== -->
      <div id="sidebar-quicklinks-scroll"
        class="flex-1 min-h-0 overflow-y-auto px-6 py-1 sidebar-pad custom-sidebar-scroll space-y-1.5"
        style="scrollbar-width: thin; scrollbar-color: rgba(255, 255, 255, 0.22) transparent;">

        <nav class="space-y-1.5 pb-2 pt-1" aria-label="Quick Links navigation">

          <!-- 2. Billing Management Dropdown Group -->
          <div class="sidebar-dropdown-group">
            <button type="button" id="btn-nav-billing"
              class="w-full Aurelia-nav-item flex items-center justify-between text-left group cursor-pointer transition-all"
              title="Billing Management">
              <div class="flex items-center space-x-3.5">
                <svg class="w-5 h-5 stroke-current flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                  <path stroke-linecap="round" stroke-linejoin="round"
                    d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                </svg>
                <span class="sidebar-label">Billing</span>
              </div>
              <svg id="chevron-nav-billing"
                class="sidebar-label w-4 h-4 stroke-current text-white/60 group-hover:text-[#FCA311] transition-transform duration-200"
                fill="none" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
              </svg>
            </button>

            <!-- Billing Submenu (Collapsible) -->
            <div id="submenu-billing"
              class="sidebar-submenu hidden pl-5 pr-2 py-2 space-y-1 text-[13px] font-medium border-l border-white/15 ml-5 mt-1 transition-all">

              <!-- 1. Add Bill -->
              <a href="<?php echo $basePath; ?>billing-management/add-bill.php"
                class="billing-sub-item flex items-center space-x-2.5 py-1.5 px-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors group cursor-pointer"
                data-action="add-bill" id="btn-add-bill">
                <span
                  class="w-1.5 h-1.5 rounded-full border border-slate-400 group-hover:border-[#FCA311] group-hover:bg-[#FCA311] transition-all flex-shrink-0"></span>
                <span>Add Bill</span>
              </a>

              <!-- 2. Billing Details -->
              <a href="<?php echo $basePath; ?>billing-management/billing-details.php"
                class="billing-sub-item flex items-center space-x-2.5 py-1.5 px-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors group cursor-pointer"
                data-action="billing-details" id="btn-billing-details">
                <span
                  class="w-1.5 h-1.5 rounded-full border border-slate-400 group-hover:border-[#FCA311] group-hover:bg-[#FCA311] transition-all flex-shrink-0"></span>
                <span>Billing Details</span>
              </a>

            </div>
          </div>

          <!-- 3. Wallet (Orders / POS Cash Register) -->
          <a href="<?php echo $basePath; ?>order.php" data-target="orders" class="nav-link Aurelia-nav-item<?php echo ($activeNav === 'orders') ? ' active' : ''; ?>" title="Order Management">
            <div class="flex items-center space-x-3.5">
              <svg class="w-5 h-5 stroke-current flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M21 12a2.25 2.25 0 00-2.25-2.25H15a3 3 0 11-6 0H5.25A2.25 2.25 0 003 12m18 0v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 9m18 0V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v3" />
              </svg>
              <span class="sidebar-label">Order</span>
            </div>
            <span id="badge-pending-orders"
              class="sidebar-badge hidden text-[11px] px-2 py-0.5 rounded-full bg-[#FCA311] text-[#000000] font-bold">0</span>
          </a>

          <!-- 4. Goals (Menu Items & Targets) -->
          <a href="<?php echo $basePath; ?>menu.php" data-target="menu" class="nav-link Aurelia-nav-item<?php echo ($activeNav === 'menu') ? ' active' : ''; ?>" title="Menu Management">
            <div class="flex items-center space-x-3.5">
              <svg class="w-5 h-5 stroke-current flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                <circle cx="12" cy="12" r="9" />
                <circle cx="12" cy="12" r="5" />
                <circle cx="12" cy="12" r="2" />
              </svg>
              <span class="sidebar-label">Menu</span>
            </div>
            <span id="badge-menu-count"
              class="sidebar-badge text-[11px] px-2 py-0.5 rounded-full bg-[#FCA311] text-[#000000] font-bold">28</span>
          </a>

          <!-- 5. Budget (Customers & Budgets) -->
          <a href="<?php echo $basePath; ?>customer.php" data-target="customers" class="nav-link Aurelia-nav-item<?php echo ($activeNav === 'customers') ? ' active' : ''; ?>" title="Customer Management">
            <div class="flex items-center space-x-3.5">
              <svg class="w-5 h-5 stroke-current flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" />
              </svg>
              <span class="sidebar-label">Customer</span>
            </div>
            <span id="badge-customers-count"
              class="sidebar-badge text-[11px] px-2 py-0.5 rounded-full bg-[#FCA311] text-[#000000] font-bold">2</span>
          </a>

          <!-- 6. Human Resource Dropdown Group -->
          <div class="sidebar-dropdown-group">
            <button type="button" id="btn-nav-hr"
              class="w-full Aurelia-nav-item flex items-center justify-between text-left group cursor-pointer transition-all"
              title="Human Resource">
              <div class="flex items-center space-x-3.5">
                <svg class="w-5 h-5 stroke-current flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                  <path stroke-linecap="round" stroke-linejoin="round"
                    d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.999-3.199a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                </svg>
                <span class="sidebar-label">Human Resource</span>
              </div>
              <svg id="chevron-nav-hr"
                class="sidebar-label w-4 h-4 stroke-current text-white/60 group-hover:text-[#FCA311] transition-transform duration-200"
                fill="none" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
              </svg>
            </button>

            <!-- Human Resource Submenu (Collapsible) -->
            <div id="submenu-human-resource"
              class="sidebar-submenu hidden pl-5 pr-2 py-2 space-y-1 text-[13px] font-medium border-l border-white/15 ml-5 mt-1 transition-all">

              <!-- 1. HR Document Templates -->
              <a href="<?php echo $basePath; ?>human-resources/hr-document-template.php"
                class="hr-sub-item flex items-center space-x-2.5 py-1.5 px-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors group cursor-pointer"
                data-action="hr-doc-templates">
                <span
                  class="w-1.5 h-1.5 rounded-full border border-slate-400 group-hover:border-[#FCA311] group-hover:bg-[#FCA311] transition-all flex-shrink-0"></span>
                <span>HR Document Templates</span>
              </a>

              <!-- 2. HR Employee Lists -->
              <a href="<?php echo $basePath; ?>human-resources/hr-employee-list.php"
                class="hr-sub-item flex items-center space-x-2.5 py-1.5 px-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors group cursor-pointer"
                data-action="hr-employee-list">
                <span
                  class="w-1.5 h-1.5 rounded-full border border-slate-400 group-hover:border-[#FCA311] group-hover:bg-[#FCA311] transition-all flex-shrink-0"></span>
                <span>HR List</span>
              </a>

              <!-- 3. Add Employee -->
              <a href="<?php echo $basePath; ?>human-resources/add-employee.php"
                class="hr-sub-item flex items-center space-x-2.5 py-1.5 px-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors group cursor-pointer"
                data-action="add-employee">
                <span
                  class="w-1.5 h-1.5 rounded-full border border-slate-400 group-hover:border-[#FCA311] group-hover:bg-[#FCA311] transition-all flex-shrink-0"></span>
                <span>Add Employee</span>
              </a>

              <!-- 4. Employee List -->
              <a href="<?php echo $basePath; ?>human-resources/employee-list.php"
                class="hr-sub-item flex items-center space-x-2.5 py-1.5 px-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors group cursor-pointer"
                data-action="employee-list">
                <span
                  class="w-1.5 h-1.5 rounded-full border border-slate-400 group-hover:border-[#FCA311] group-hover:bg-[#FCA311] transition-all flex-shrink-0"></span>
                <span>Employee List</span>
              </a>

              <!-- 4. Holiday List -->
              <a href="<?php echo $basePath; ?>human-resources/holiday-list.php"
                class="hr-sub-item flex items-center space-x-2.5 py-1.5 px-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors group cursor-pointer"
                data-action="holiday-list">
                <span
                  class="w-1.5 h-1.5 rounded-full border border-slate-400 group-hover:border-[#FCA311] group-hover:bg-[#FCA311] transition-all flex-shrink-0"></span>
                <span>Holiday List</span>
              </a>

              <!-- 5. Leave Management (Nested Dropdown) -->
              <div class="nested-dropdown-group">
                <button type="button" id="btn-sub-leave-mgmt"
                  class="w-full flex items-center justify-between py-1.5 px-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors group cursor-pointer text-left">
                  <div class="flex items-center space-x-2.5">
                    <span
                      class="w-1.5 h-1.5 rounded-full border border-slate-400 group-hover:border-[#FCA311] group-hover:bg-[#FCA311] transition-all flex-shrink-0"></span>
                    <span>Leave Management</span>
                  </div>
                  <svg id="chevron-sub-leave"
                    class="w-3.5 h-3.5 stroke-current text-white/50 group-hover:text-[#FCA311] transition-transform duration-200"
                    fill="none" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                  </svg>
                </button>
                <!-- Leave Management Sub-items -->
                <div id="nested-leave-mgmt-menu"
                  class="pl-4 pr-1 py-1 space-y-1 text-xs border-l border-white/10 ml-4 mt-0.5">
                  <a href="<?php echo $basePath; ?>human-resources/leave-category.php"
                    class="hr-sub-item flex items-center space-x-2 py-1 px-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors group cursor-pointer"
                    data-action="leave-category">
                    <span
                      class="w-1 h-1 rounded-full border border-slate-400 group-hover:border-[#FCA311] group-hover:bg-[#FCA311] transition-all flex-shrink-0"></span>
                    <span>Leave Category</span>
                  </a>
                  <a href="<?php echo $basePath; ?>human-resources/leave-assign.php"
                    class="hr-sub-item flex items-center space-x-2 py-1 px-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors group cursor-pointer"
                    data-action="leave-assign">
                    <span
                      class="w-1 h-1 rounded-full border border-slate-400 group-hover:border-[#FCA311] group-hover:bg-[#FCA311] transition-all flex-shrink-0"></span>
                    <span>Leave Assign</span>
                  </a>
                  <a href="<?php echo $basePath; ?>human-resources/leave-request.php"
                    class="hr-sub-item flex items-center space-x-2 py-1 px-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors group cursor-pointer"
                    data-action="leave-request">
                    <span
                      class="w-1 h-1 rounded-full border border-slate-400 group-hover:border-[#FCA311] group-hover:bg-[#FCA311] transition-all flex-shrink-0"></span>
                    <span>Leave Request</span>
                  </a>
                </div>
              </div>

              <!-- 6. Attendance List -->
              <a href="<?php echo $basePath; ?>human-resources/attendance-list.php"
                class="hr-sub-item flex items-center space-x-2.5 py-1.5 px-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors group cursor-pointer"
                data-action="attendance-list">
                <span
                  class="w-1.5 h-1.5 rounded-full border border-slate-400 group-hover:border-[#FCA311] group-hover:bg-[#FCA311] transition-all flex-shrink-0"></span>
                <span>Attendance List</span>
              </a>

              <!-- 7. Attendance Report -->
              <a href="<?php echo $basePath; ?>human-resources/attendance-report.php"
                class="hr-sub-item flex items-center space-x-2.5 py-1.5 px-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors group cursor-pointer"
                data-action="attendance-report">
                <span
                  class="w-1.5 h-1.5 rounded-full border border-slate-400 group-hover:border-[#FCA311] group-hover:bg-[#FCA311] transition-all flex-shrink-0"></span>
                <span>Attendance Report</span>
              </a>

              <!-- 8. Payroll (Nested Dropdown) -->
              <div class="nested-dropdown-group">
                <button type="button" id="btn-sub-payroll"
                  class="w-full flex items-center justify-between py-1.5 px-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors group cursor-pointer text-left">
                  <div class="flex items-center space-x-2.5">
                    <span
                      class="w-1.5 h-1.5 rounded-full border border-slate-400 group-hover:border-[#FCA311] group-hover:bg-[#FCA311] transition-all flex-shrink-0"></span>
                    <span>Payroll</span>
                  </div>
                  <svg id="chevron-sub-payroll"
                    class="w-3.5 h-3.5 stroke-current text-white/50 group-hover:text-[#FCA311] transition-transform duration-200"
                    fill="none" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                  </svg>
                </button>
                <!-- Payroll Sub-items -->
                <div id="nested-payroll-menu"
                  class="hidden pl-4 pr-1 py-1 space-y-1 text-xs border-l border-white/10 ml-4 mt-0.5">
                  <a href="<?php echo $basePath; ?>human-resources/salary-grade.php"
                    class="hr-sub-item flex items-center space-x-2 py-1 px-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors group cursor-pointer"
                    data-action="salary-grade">
                    <span
                      class="w-1 h-1 rounded-full border border-slate-400 group-hover:border-[#FCA311] group-hover:bg-[#FCA311] transition-all flex-shrink-0"></span>
                    <span>Salary Grade</span>
                  </a>
                  <a href="<?php echo $basePath; ?>human-resources/manage-salary.php"
                    class="hr-sub-item flex items-center space-x-2 py-1 px-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors group cursor-pointer"
                    data-action="manage-salary">
                    <span
                      class="w-1 h-1 rounded-full border border-slate-400 group-hover:border-[#FCA311] group-hover:bg-[#FCA311] transition-all flex-shrink-0"></span>
                    <span>Manage Salary</span>
                  </a>
                  <a href="<?php echo $basePath; ?>human-resources/disburse-salary-update.php"
                    class="hr-sub-item flex items-center space-x-2 py-1 px-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors group cursor-pointer"
                    data-action="disburse-salary-update">
                    <span
                      class="w-1 h-1 rounded-full border border-slate-400 group-hover:border-[#FCA311] group-hover:bg-[#FCA311] transition-all flex-shrink-0"></span>
                    <span>Disburse Salary Update</span>
                  </a>
                  <a href="<?php echo $basePath; ?>human-resources/pay-slip.php"
                    class="hr-sub-item flex items-center space-x-2 py-1 px-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors group cursor-pointer"
                    data-action="pay-slip">
                    <span
                      class="w-1 h-1 rounded-full border border-slate-400 group-hover:border-[#FCA311] group-hover:bg-[#FCA311] transition-all flex-shrink-0"></span>
                    <span>Pay Slip</span>
                  </a>
                </div>
              </div>

            </div>
          </div>

          <!-- 6b. Department Dropdown Group -->
          <div class="sidebar-dropdown-group">
            <button type="button" id="btn-nav-dept"
              class="w-full Aurelia-nav-item flex items-center justify-between text-left group cursor-pointer transition-all"
              title="Department">
              <div class="flex items-center space-x-3.5">
                <svg class="w-5 h-5 stroke-current flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                  <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                </svg>
                <span class="sidebar-label">Department</span>
              </div>
              <svg id="chevron-nav-dept"
                class="sidebar-label w-4 h-4 stroke-current text-white/60 group-hover:text-[#FCA311] transition-transform duration-200"
                fill="none" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
              </svg>
            </button>

            <!-- Department Submenu (Collapsible) -->
            <div id="submenu-department"
              class="sidebar-submenu hidden pl-5 pr-2 py-2 space-y-1 text-[13px] font-medium border-l border-white/15 ml-5 mt-1 transition-all">

              <!-- 1. All Department -->
              <a href="<?php echo $basePath; ?>department/all_department.php"
                class="dept-sub-item flex items-center space-x-2.5 py-1.5 px-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors group cursor-pointer"
                data-action="all-department" id="btn-all-department">
                <span
                  class="w-1.5 h-1.5 rounded-full border border-slate-400 group-hover:border-[#FCA311] group-hover:bg-[#FCA311] transition-all flex-shrink-0"></span>
                <span>All Department</span>
              </a>

              <!-- 2. Add Department -->
              <a href="<?php echo $basePath; ?>department/add_department.php"
                class="dept-sub-item flex items-center space-x-2.5 py-1.5 px-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors group cursor-pointer"
                data-action="add-department" id="btn-add-department">
                <span
                  class="w-1.5 h-1.5 rounded-full border border-slate-400 group-hover:border-[#FCA311] group-hover:bg-[#FCA311] transition-all flex-shrink-0"></span>
                <span>Add Department</span>
              </a>

            </div>
          </div>

          <!-- 6. Analytics (Revenue Analytics) -->
          <a href="<?php echo $basePath; ?>analytics.php" data-target="analytics" class="nav-link Aurelia-nav-item<?php echo ($activeNav === 'analytics') ? ' active' : ''; ?>" title="Analytics">
            <div class="flex items-center space-x-3.5">
              <svg class="w-5 h-5 stroke-current flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
              </svg>
              <span class="sidebar-label">Analytics</span>
            </div>
          </a>
        </nav>
      </div>

      <!-- Bottom Sidebar Controls (Help, Log out - Fixed at bottom) -->
      <div class="p-6 pt-3 pb-5 sidebar-pad flex-shrink-0 border-t border-white/10" id="sidebar-bottom-controls">
        <div class="flex items-center space-x-2.5 w-full" id="sidebar-bottom-row">

          <!-- Log out Action: Red background icon at Left Bottom -->
          <button type="button" id="btn-sidebar-logout"
            class="flex items-center justify-center w-[42px] h-[42px] rounded-2xl bg-rose-500/20 border border-rose-500/30 text-[#FFA39E] hover:bg-rose-500/35 hover:text-white transition-all cursor-pointer flex-shrink-0"
            title="Log out" aria-label="Log out">
            <svg class="w-5 h-5 stroke-current flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
            </svg>
          </button>

          <!-- Support Action: Beside the Logout Icon -->
          <button type="button" id="btn-sidebar-help"
            class="flex-1 flex items-center space-x-2.5 px-3.5 h-[42px] rounded-2xl text-slate-300 hover:text-white hover:bg-white/10 text-sm font-semibold transition-all text-left"
            title="Support">
            <svg class="w-5 h-5 stroke-current flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M12 18h.008v.008H12V18z" />
              <circle cx="12" cy="12" r="9" />
            </svg>
            <span class="sidebar-label">Support</span>
          </button>

        </div>
      </div>

    </aside>
<?php
if (function_exists('aurelia_render_top_header')) {
  aurelia_render_top_header();
}
?>
