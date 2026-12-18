<?php
$pageTitle = 'Aurelia | Hotel & Restaurant Financial Management';
$basePath = '';
$activeNav = 'dashboard';
$headerSubtitle = 'From Front Desk to Ledger — One Unified Hospitality Suite';
require_once __DIR__ . '/assets/header/header.php';
require_once __DIR__ . '/assets/sidebar/sidebar.php';
?>



      <!-- SUB-ACTION BAR: Date Filter Pill & Widgets Action Buttons -->
      <div
        class="px-6 sm:px-8 pt-3 sm:pt-4 pb-2 sm:pb-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 relative z-10">

        <!-- Left: Date Range Calendar ("From" this "To" this) -->
        <div class="flex flex-wrap items-center gap-2.5">
          <!-- Calendar Range Capsule -->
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
                title="Select date">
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

      <!-- MAIN SCROLLABLE DASHBOARD VIEW CONTAINER -->
      <div class="px-6 sm:px-8 pb-5 flex-1">

        <!-- ============================================================= -->
        <!-- 1. DASHBOARD VIEW (Pixel-matched to the screenshot) -->
        <!-- ============================================================= -->
        <section id="section-dashboard" class="space-y-6 relative">

          <!-- Ambient Subtle Warm Light Backdrops (Subtle luxury ambient glow on gray background) -->
          <div
            class="absolute -top-10 left-10 w-[28rem] h-[28rem] rounded-full bg-gradient-to-tr from-[#FCA311]/10 via-amber-200/5 to-transparent blur-3xl pointer-events-none z-0">
          </div>
          <div
            class="absolute top-6 right-8 w-[26rem] h-[26rem] rounded-full bg-gradient-to-bl from-[#14213D]/5 via-slate-300/30 to-transparent blur-3xl pointer-events-none z-0">
          </div>
          <div
            class="absolute top-1/2 left-1/3 w-[28rem] h-[28rem] rounded-full bg-gradient-to-tr from-[#FCA311]/6 via-orange-100/20 to-transparent blur-3xl pointer-events-none z-0">
          </div>

          <!-- ROW 1: 4 KEY METRIC CARDS (Glassmorphic) -->
          <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            <!-- Card 1: Total Billing -->
            <div id="card-dashboard-total-billing"
              class="Aurelia-card glass-card-animate p-6 flex flex-col justify-between relative z-10 min-h-[175px] cursor-pointer group"
              title="Click to view all billing transactions & invoices">
              <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                  <span class="text-sm font-semibold text-slate-500 dark:text-slate-400">Total Billing</span>
                  <span id="stat-billing-growth"
                    class="stat-badge-pill inline-flex items-center text-[10px] font-bold text-[#12B76A] bg-[#ECFDF3]/85 dark:bg-emerald-950/40 px-2 py-0.5 rounded-full border border-emerald-300/40">
                    ↑ 12.1%
                  </span>
                </div>
                <button type="button" id="btn-dashboard-total-billings"
                  class="btn-circle-arrow group-hover:bg-[#FCA311] group-hover:text-black group-hover:rotate-12 transition-all"
                  title="View all bills & invoices">
                  <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" />
                  </svg>
                </button>
              </div>
              <div class="my-2">
                <div>
                  <span class="text-[10px] font-bold tracking-wider uppercase text-slate-400 block mb-0.5">Gross Billed
                    Revenue</span>
                  <div id="stat-total-billing"
                    class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                    <span class="rupee-symbol">₹</span>1,57,121<span class="text-slate-400 font-normal">.82</span>
                  </div>
                </div>
              </div>
              <div class="grid grid-cols-2 gap-3 pt-2 border-t border-slate-100 dark:border-slate-800/80 text-xs">
                <div>
                  <div class="text-[11px] text-slate-400 flex items-center space-x-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#14213D] dark:bg-slate-300"></span>
                    <span class="font-medium">Invoices</span>
                    <span id="stat-billing-avg"
                      class="text-[10px] text-slate-500 dark:text-slate-400 font-semibold ml-auto">vs last mo</span>
                  </div>
                  <div id="stat-billing-count" class="font-bold text-slate-900 dark:text-slate-100 text-sm mt-0.5">
                    8 Settled
                  </div>
                </div>
                <div class="border-l border-slate-100 dark:border-slate-800/80 pl-3">
                  <div class="text-[11px] text-slate-400 flex items-center space-x-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#FCA311]"></span>
                    <span id="dashboard-gst-label" class="font-medium">GST (5%)</span>
                    <span class="text-[10px] text-amber-600 dark:text-amber-400 font-bold ml-auto">Tax</span>
                  </div>
                  <div id="stat-billing-tax" class="font-bold text-slate-900 dark:text-slate-100 text-sm mt-0.5">
                    <span class="rupee-symbol">₹</span>7,481<span class="text-slate-400 font-normal">.99</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Card 2: Merged Income, Expense & Calculated Profit -->
            <div class="Aurelia-card glass-card-animate p-6 flex flex-col justify-between relative z-10 min-h-[175px]">
              <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                  <span class="text-sm font-semibold text-slate-500 dark:text-slate-400">Income & Expense</span>
                  <span id="stat-profit-margin"
                    class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-100/80 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-300/40">
                    +26.8% Profit
                  </span>
                </div>
                <button type="button" class="btn-circle-arrow nav-link" data-target="analytics"
                  title="View financial analytics">
                  <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" />
                  </svg>
                </button>
              </div>

              <!-- Main Calculated Profit -->
              <div class="my-2">
                <div>
                  <span class="text-[10px] font-bold tracking-wider uppercase text-slate-400 block mb-0.5">Calculated
                    Profit</span>
                  <div id="stat-calculated-profit"
                    class="text-2xl sm:text-3xl font-extrabold text-[#12B76A] dark:text-emerald-400 tracking-tight">
                    <span class="rupee-symbol">₹</span>22,780<span
                      class="text-emerald-600/70 dark:text-emerald-400/70 font-normal">.00</span>
                  </div>
                </div>
              </div>

              <!-- Side-by-side Income & Expense breakdown -->
              <div class="grid grid-cols-2 gap-3 pt-2 border-t border-slate-100 dark:border-slate-800/80 text-xs">
                <div>
                  <div class="text-[11px] text-slate-400 flex items-center space-x-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#12B76A]"></span>
                    <span class="font-medium">Income</span>
                    <span id="stat-income-growth"
                      class="text-[10px] text-emerald-600 dark:text-emerald-400 font-bold ml-auto">↑ 6.3%</span>
                  </div>
                  <div id="stat-income-display" class="font-bold text-slate-900 dark:text-slate-100 text-sm mt-0.5">
                    <span class="rupee-symbol">₹</span>85,000<span class="text-slate-400 font-normal">.00</span>
                  </div>
                </div>
                <div class="border-l border-slate-100 dark:border-slate-800/80 pl-3">
                  <div class="text-[11px] text-slate-400 flex items-center space-x-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#F04438]"></span>
                    <span class="font-medium">Expense</span>
                    <span id="stat-expense-growth"
                      class="text-[10px] text-rose-600 dark:text-rose-400 font-bold ml-auto">↑ 2.4%</span>
                  </div>
                  <div id="stat-expense-display" class="font-bold text-slate-900 dark:text-slate-100 text-sm mt-0.5">
                    <span class="rupee-symbol">₹</span>62,220<span class="text-slate-400 font-normal">.00</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Card 3: Total Employee -->
            <div class="Aurelia-card glass-card-animate p-6 flex flex-col justify-between relative z-10 min-h-[175px]">
              <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                  <span class="text-sm font-semibold text-slate-500 dark:text-slate-400">Total Employee</span>
                  <span id="stat-employee-onduty"
                    class="stat-badge-pill inline-flex items-center text-[10px] font-bold text-[#12B76A] bg-[#ECFDF3]/85 dark:bg-emerald-950/40 px-2 py-0.5 rounded-full border border-emerald-300/40">
                    ● 2 On Duty
                  </span>
                </div>
                <button type="button" id="btn-dashboard-total-staff" class="btn-circle-arrow"
                  title="View staff roster & attendance">
                  <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" />
                  </svg>
                </button>
              </div>
              <div class="my-2">
                <div>
                  <span class="text-[10px] font-bold tracking-wider uppercase text-slate-400 block mb-0.5">Active Hotel
                    Roster</span>
                  <div id="stat-total-employee"
                    class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight flex items-baseline">
                    2<span class="text-slate-400 font-semibold text-lg ml-1.5">Staff</span>
                  </div>
                </div>
              </div>
              <div class="grid grid-cols-2 gap-3 pt-2 border-t border-slate-100 dark:border-slate-800/80 text-xs">
                <div>
                  <div class="text-[11px] text-slate-400 flex items-center space-x-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#12B76A]"></span>
                    <span class="font-medium">Attendance</span>
                    <span class="text-[10px] text-emerald-600 dark:text-emerald-400 font-bold ml-auto">Today</span>
                  </div>
                  <div id="stat-employee-attendance"
                    class="font-bold text-slate-900 dark:text-slate-100 text-sm mt-0.5">
                    100.0%
                  </div>
                </div>
                <div class="border-l border-slate-100 dark:border-slate-800/80 pl-3">
                  <div class="text-[11px] text-slate-400 flex items-center space-x-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    <span class="font-medium">On Leave</span>
                    <span id="stat-employee-depts"
                      class="text-[10px] text-slate-500 dark:text-slate-400 font-semibold ml-auto">1 Dept</span>
                  </div>
                  <div id="stat-employee-leave" class="font-bold text-slate-900 dark:text-slate-100 text-sm mt-0.5">
                    0 Staff
                  </div>
                </div>
              </div>
            </div>

          </div>

          <!-- ROW 2: MONEY FLOW (Glassmorphic Area Graph) + BUDGET (Doughnut Chart) -->
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

            <!-- Left Card: "Money flow" (8 Cols with Glassmorphic Graph) -->
            <div
              class="lg:col-span-8 Aurelia-card glass-money-flow glass-card-animate p-6 flex flex-col justify-between h-full relative overflow-hidden z-10">
              <!-- Ambient glass light glows -->
              <div
                class="absolute -top-16 -right-16 w-52 h-52 rounded-full bg-[#FCA311]/10 blur-3xl pointer-events-none">
              </div>
              <div
                class="absolute -bottom-16 -left-16 w-52 h-52 rounded-full bg-[#14213D]/5 blur-3xl pointer-events-none">
              </div>

              <div
                class="money-flow-header w-full pb-2 relative z-10 flex flex-wrap sm:flex-nowrap items-center justify-between gap-3">
                <!-- Left: Title & Legend -->
                <div class="flex items-center space-x-3 sm:space-x-4 flex-shrink-0">
                  <h3 class="text-base font-bold text-slate-900 dark:text-white whitespace-nowrap">Money flow</h3>

                  <!-- Legend: Income & Expense dots with frosted pill styling -->
                  <div
                    class="stat-badge-pill h-8 flex items-center space-x-3 text-xs font-semibold text-[#14213D] dark:text-slate-200 bg-white/80 dark:bg-slate-800/80 backdrop-blur-md px-3 rounded-full border border-[#E5E5E5]/80 dark:border-slate-700/80 shadow-xs flex-shrink-0">
                    <span class="inline-flex items-center">
                      <span class="w-2.5 h-2.5 rounded-full bg-[#14213D] inline-block mr-1.5 shadow-sm"></span>
                      Income
                    </span>
                    <span class="inline-flex items-center">
                      <span class="w-2.5 h-2.5 rounded-full bg-[#FCA311] inline-block mr-1.5 shadow-sm"></span>
                      Expense
                    </span>
                  </div>
                </div>

                <!-- Right Controls: 'All accounts' aligned with Money flow -->
                <div class="money-flow-controls flex items-center gap-2.5 text-xs font-semibold flex-shrink-0">
                  <!-- All accounts dropdown -->
                  <select id="select-money-flow-account"
                    class="Aurelia-input h-8 px-3 text-xs rounded-full font-semibold bg-white/80 dark:bg-slate-800/80 backdrop-blur-md border border-[#E5E5E5]/90 dark:border-slate-700/90 hover:border-[#FCA311] shadow-xs cursor-pointer focus:outline-none flex items-center">
                    <option value="all">All accounts</option>
                    <option value="frontdesk">Front Desk Counter</option>
                    <option value="restaurant">Restaurant Bar</option>
                    <option value="bank">HDFC Hotel Vault</option>
                  </select>
                </div>
              </div>

              <!-- Glassmorphic Area Graph Container -->
              <div class="w-full h-64 flex-1 min-h-[16rem] relative mt-2 z-10">
                <canvas id="chart-money-flow"></canvas>
                <!-- Glassmorphic Tooltip badge on Peak (April ₹14,500) -->
                <div id="chart-march-tooltip" class="chart-glass-badge hidden sm:flex items-center"
                  style="left: 49%; top: 16%;">
                  <span><span class="rupee-symbol">₹</span>14,500</span>
                </div>
              </div>
            </div>

            <!-- Right Card: "Budget" (Food Sales & Budget Performance) (4 Cols) -->
            <div
              class="lg:col-span-4 Aurelia-card glass-card-animate p-6 flex flex-col justify-between h-full relative z-10">
              <div class="flex items-center justify-between mb-2">
                <div>
                  <h3 class="text-base font-bold text-slate-900 dark:text-white">Budget</h3>
                </div>
                <button type="button" id="btn-open-food-sales-modal" class="btn-circle-arrow"
                  title="View food sales performance & budget breakdown">
                  <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" />
                  </svg>
                </button>
              </div>

              <!-- Split Container: 4 Food Sales Sections on left, Doughnut Chart on right -->
              <div class="grid grid-cols-2 gap-2 items-center flex-1 my-1">

                <!-- 4 Sections with Color Dots & Budgets -->
                <div class="space-y-2.5 text-xs font-medium text-[#14213D] dark:text-slate-200"
                  id="food-budget-sections-list">
                  <!-- 1. Best Selling -->
                  <div
                    class="food-tier-item group cursor-pointer p-1.5 rounded-xl hover:bg-slate-100/70 dark:hover:bg-slate-800/60 transition-all"
                    data-tier="best" title="Click to view Best Selling foods">
                    <div class="flex items-center justify-between">
                      <div class="flex items-center space-x-1.5 min-w-0">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#14213D] dark:bg-amber-400 flex-shrink-0"></span>
                        <span class="font-bold text-slate-800 dark:text-slate-100 text-[11px] truncate">Best
                          Selling</span>
                      </div>
                      <span
                        class="text-[11px] font-extrabold text-[#14213D] dark:text-white tabular-nums min-w-[55px] text-right"
                        id="budget-val-best"><span class="rupee-symbol">₹</span>3,225</span>
                    </div>
                    <div class="flex items-center justify-between pl-4 text-[10px] text-slate-400 mt-0.5">
                      <span class="truncate max-w-[85px]" id="budget-items-best">3 foods</span>
                      <span
                        class="font-semibold text-emerald-600 dark:text-emerald-400 tabular-nums min-w-[36px] text-right"
                        id="budget-pct-best">54%</span>
                    </div>
                  </div>

                  <!-- 2. Moderate Selling -->
                  <div
                    class="food-tier-item group cursor-pointer p-1.5 rounded-xl hover:bg-slate-100/70 dark:hover:bg-slate-800/60 transition-all"
                    data-tier="moderate" title="Click to view Moderate Selling foods">
                    <div class="flex items-center justify-between">
                      <div class="flex items-center space-x-1.5 min-w-0">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#FCA311] flex-shrink-0"></span>
                        <span class="font-bold text-slate-800 dark:text-slate-100 text-[11px] truncate">Moderate
                          Selling</span>
                      </div>
                      <span
                        class="text-[11px] font-extrabold text-[#14213D] dark:text-white tabular-nums min-w-[55px] text-right"
                        id="budget-val-moderate"><span class="rupee-symbol">₹</span>1,709</span>
                    </div>
                    <div class="flex items-center justify-between pl-4 text-[10px] text-slate-400 mt-0.5">
                      <span class="truncate max-w-[85px]" id="budget-items-moderate">4 foods</span>
                      <span class="font-semibold text-amber-500 tabular-nums min-w-[36px] text-right"
                        id="budget-pct-moderate">29%</span>
                    </div>
                  </div>

                  <!-- 3. Less Selling -->
                  <div
                    class="food-tier-item group cursor-pointer p-1.5 rounded-xl hover:bg-slate-100/70 dark:hover:bg-slate-800/60 transition-all"
                    data-tier="less" title="Click to view Less Selling foods">
                    <div class="flex items-center justify-between">
                      <div class="flex items-center space-x-1.5 min-w-0">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#5C677D] flex-shrink-0"></span>
                        <span class="font-bold text-slate-800 dark:text-slate-100 text-[11px] truncate">Less
                          Selling</span>
                      </div>
                      <span
                        class="text-[11px] font-extrabold text-[#14213D] dark:text-white tabular-nums min-w-[55px] text-right"
                        id="budget-val-less"><span class="rupee-symbol">₹</span>1,016</span>
                    </div>
                    <div class="flex items-center justify-between pl-4 text-[10px] text-slate-400 mt-0.5">
                      <span class="truncate max-w-[85px]" id="budget-items-less">4 foods</span>
                      <span class="font-semibold text-slate-500 tabular-nums min-w-[36px] text-right"
                        id="budget-pct-less">17%</span>
                    </div>
                  </div>

                  <!-- 4. Not Selling -->
                  <div
                    class="food-tier-item group cursor-pointer p-1.5 rounded-xl hover:bg-slate-100/70 dark:hover:bg-slate-800/60 transition-all"
                    data-tier="not" title="Click to view Not Selling foods">
                    <div class="flex items-center justify-between">
                      <div class="flex items-center space-x-1.5 min-w-0">
                        <span
                          class="w-2.5 h-2.5 rounded-full bg-[#CBD5E1] dark:bg-slate-600 border border-slate-300 dark:border-slate-500 flex-shrink-0"></span>
                        <span class="font-bold text-slate-800 dark:text-slate-100 text-[11px] truncate">Not
                          Selling</span>
                      </div>
                      <span class="text-[11px] font-extrabold text-slate-400 tabular-nums min-w-[55px] text-right"
                        id="budget-val-not"><span class="rupee-symbol">₹</span>0</span>
                    </div>
                    <div class="flex items-center justify-between pl-4 text-[10px] text-slate-400 mt-0.5">
                      <span class="truncate max-w-[85px]" id="budget-items-not">17 foods</span>
                      <span class="font-semibold text-rose-500 tabular-nums min-w-[36px] text-right"
                        id="budget-pct-not">0%</span>
                    </div>
                  </div>
                </div>

                <!-- Doughnut Chart with center text -->
                <div class="relative w-full h-48 flex items-center justify-center">
                  <canvas id="chart-budget-doughnut"></canvas>

                  <!-- Center text: Total for month & ₹5,950.00 -->
                  <div
                    class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none text-center">
                    <span class="text-[10px] text-slate-400 font-medium">Total for month</span>
                    <span class="text-sm font-bold text-slate-900 dark:text-white" id="budget-doughnut-total"><span
                        class="rupee-symbol">₹</span>5,950.00</span>
                  </div>

                  <!-- Callout badge matching screenshot (with dynamic % and budget) -->
                  <div id="budget-doughnut-badge"
                    class="stat-badge-pill absolute -top-1.5 right-4 bg-white/90 dark:bg-slate-800/90 border border-white/80 dark:border-slate-700 shadow-sm px-2 py-0.5 rounded-md text-[10px] font-bold text-slate-700 dark:text-slate-200 flex items-center space-x-1 transition-all">
                    <span class="text-slate-400" id="budget-badge-pct">54%</span>
                    <span id="budget-badge-val"><span class="rupee-symbol">₹</span>3,225</span>
                  </div>
                </div>

              </div>
            </div>

          </div>

          <!-- ROW 3: RECENT TRANSACTIONS + SAVING GOALS -->
          <div id="dashboard-row3-grid" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Left Card: "User Login & Device Activity" (8 Cols - Fixed height matched to Unpaid Salaries) -->
            <div id="card-device-activity"
              class="lg:col-span-8 Aurelia-card glass-card-animate p-6 flex flex-col justify-start relative z-10 min-h-0 overflow-hidden h-[480px] lg:h-[505px]">
              <div class="flex items-center justify-between pb-3 flex-shrink-0">
                <div>
                  <h3 class="text-base font-bold text-slate-900 dark:text-white">User Login &amp; Device Activity</h3>
                  <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Which user login from which device
                    and how much time they spent here in the website</p>
                </div>

                <div class="flex items-center text-xs font-semibold flex-shrink-0">
                  <select id="select-trans-payment-method"
                    class="Aurelia-input py-1 px-3 text-xs rounded-full font-medium cursor-pointer">
                    <option value="all">All Devices</option>
                    <option value="Desktop">Desktop / PC</option>
                    <option value="Tablet">Tablet / iPad</option>
                    <option value="Mobile">Mobile POS</option>
                  </select>
                </div>
              </div>

              <!-- Login & Device Activity Table with Soft Capsule Header & Vertical Scrollbar -->
              <div id="device-activity-scroll-wrap" class="flex-1 min-h-0 overflow-x-auto overflow-y-auto mt-2 pr-1.5"
                style="scrollbar-gutter: stable;">
                <table class="w-full text-xs text-center">
                  <thead class="sticky top-0 z-10">
                    <tr class="Aurelia-table-header text-slate-500 dark:text-slate-400 font-semibold text-[11px]">
                      <th class="py-2.5 px-4 uppercase whitespace-nowrap">EMP ID</th>
                      <th class="py-2.5 px-4 uppercase">EMP NAME</th>
                      <th class="py-2.5 px-4 uppercase">LOGIN DETAILS</th>
                      <th class="py-2.5 px-4 uppercase whitespace-nowrap">DEVICE NAME</th>
                    </tr>
                  </thead>
                  <tbody id="dashboard-recent-trans-tbody" class="divide-y divide-slate-100 dark:divide-slate-800">

                    <!-- Row 1: Shraoshi Basak -->
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition-colors">
                      <td class="py-3 px-4 whitespace-nowrap">
                        <span
                          class="px-2.5 py-1 rounded text-xs font-mono font-bold bg-[#FCA311] text-black inline-block shadow-2xs whitespace-nowrap">EMP-2026-01</span>
                      </td>
                      <td class="py-3 px-4">
                        <div class="flex items-center space-x-2.5">
                          <div
                            class="w-7 h-7 rounded-full bg-[#14213D] dark:bg-[#FCA311] text-white dark:text-[#14213D] flex items-center justify-center text-[10px] font-bold flex-shrink-0 shadow-xs">
                            SB</div>
                          <div class="flex flex-col">
                            <span class="font-semibold text-slate-900 dark:text-white leading-tight">Shraoshi
                              Basak</span>
                            <span class="text-[10px] text-slate-500 dark:text-slate-400">Front Desk Supervisor</span>
                          </div>
                        </div>
                      </td>
                      <td class="py-3 px-4">
                        <div class="flex flex-col text-xs">
                          <span class="text-slate-800 dark:text-slate-200 font-medium">shraoshibasak.9090@gmail.com</span>
                          <span class="text-slate-500 dark:text-slate-400 text-[11px] font-mono">9874563210</span>
                        </div>
                      </td>
                      <td class="py-3 px-4">
                        <div class="flex items-center space-x-2">
                          <svg class="w-4 h-4 text-slate-500 dark:text-slate-400 flex-shrink-0" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                              d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                          </svg>
                          <span class="text-slate-700 dark:text-slate-300 font-medium text-xs">Front Desk PC (Win 11 /
                            Chrome)</span>
                        </div>
                      </td>
                    </tr>

                    <!-- Row 2: Piyush Barua -->
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition-colors">
                      <td class="py-3 px-4 whitespace-nowrap">
                        <span
                          class="px-2.5 py-1 rounded text-xs font-mono font-bold bg-[#FCA311] text-black inline-block shadow-2xs whitespace-nowrap">EMP-2026-02</span>
                      </td>
                      <td class="py-3 px-4">
                        <div class="flex items-center space-x-2.5">
                          <div
                            class="w-7 h-7 rounded-full bg-blue-600 text-white flex items-center justify-center text-[10px] font-bold flex-shrink-0 shadow-xs">
                            PB</div>
                          <div class="flex flex-col">
                            <span class="font-semibold text-slate-900 dark:text-white leading-tight">Piyush
                              Barua</span>
                            <span class="text-[10px] text-slate-500 dark:text-slate-400">Senior Concierge</span>
                          </div>
                        </div>
                      </td>
                      <td class="py-3 px-4">
                        <div class="flex flex-col text-xs">
                          <span
                            class="text-slate-800 dark:text-slate-200 font-medium">piyushbarua9@gmail.com</span>
                          <span class="text-slate-500 dark:text-slate-400 text-[11px] font-mono">7894561230</span>
                        </div>
                      </td>
                      <td class="py-3 px-4">
                        <div class="flex items-center space-x-2">
                          <svg class="w-4 h-4 text-slate-500 dark:text-slate-400 flex-shrink-0" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                              d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                          </svg>
                          <span class="text-slate-700 dark:text-slate-300 font-medium text-xs">Concierge Lounge PC (Win 11 /
                            Chrome)</span>
                        </div>
                      </td>
                    </tr>

                  </tbody>
                </table>
              </div>
            </div>

            <!-- Right Card: "Unpaid Employee Salaries" (4 Cols) -->
            <div id="card-unpaid-salaries"
              class="lg:col-span-4 Aurelia-card glass-card-animate p-6 flex flex-col justify-between relative z-10 space-y-4">
              <!-- Header -->
              <div class="flex items-center justify-between pb-1 border-b border-slate-100 dark:border-slate-800/80">
                <div>
                  <h3 class="text-base font-bold text-slate-900 dark:text-white">Unpaid Salaries</h3>
                  <p id="unpaid-pending-subtitle" class="text-[11px] text-slate-500 dark:text-slate-400">2 Employees Pending • Oct 2026 Batch</p>
                </div>
                <a href="human-resources/disburse-salary-update.php"
                  class="btn-circle-arrow flex items-center justify-center" title="Open Salary Disbursement Batch">
                  <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" />
                  </svg>
                </a>
              </div>

              <!-- Unpaid Salary KPI Summary Banner -->
              <div
                class="p-3.5 rounded-2xl bg-amber-500/10 border border-amber-500/20 dark:bg-amber-500/15 flex items-center justify-between">
                <div>
                  <span class="text-[10px] font-bold uppercase tracking-wider text-amber-800 dark:text-amber-300">Total
                    Unpaid Salary</span>
                  <div class="text-2xl font-black text-amber-600 dark:text-amber-400 mt-0.5 tracking-tight">
                    <span id="stat-total-unpaid-salary">₹83,860</span>
                  </div>
                </div>
                <div class="text-right flex flex-col items-end">
                  <span
                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-500 text-slate-950 shadow-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-slate-950 animate-pulse"></span>
                    <span id="unpaid-pending-badge-text">2 Pending</span>
                  </span>
                  <span id="unpaid-pool-summary" class="text-[10px] text-slate-500 dark:text-slate-400 mt-1 font-semibold">100% of ₹83,860 Batch</span>
                </div>
              </div>

              <!-- Department Unpaid Breakdown Tracks -->
              <div class="space-y-3.5">
                <!-- Group 1: Culinary & Kitchen (0%) -->
                <div>
                  <div class="flex items-center justify-between text-xs mb-1">
                    <span class="font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                      <span>Culinary &amp; Kitchen</span>
                      <span id="goal-count-culinary" class="text-[10px] font-medium text-slate-400">(0 Staff)</span>
                    </span>
                    <span class="font-mono font-bold text-slate-800 dark:text-slate-200"
                      id="goal-val-culinary">₹0</span>
                  </div>
                  <div
                    class="spatial-progress-track w-full h-5 rounded-full p-0.5 relative overflow-hidden bg-slate-100 dark:bg-slate-800/80">
                    <div id="goal-bar-culinary"
                      class="spatial-progress-bar h-full bg-slate-200 dark:bg-slate-700 rounded-full flex items-center justify-center text-[10px] font-bold text-slate-500 dark:text-slate-300 transition-all duration-700 shadow-xs"
                      style="width: 0%; min-width: 28px;">
                      0%
                    </div>
                  </div>
                </div>

                <!-- Group 2: Front Office (100%) -->
                <div>
                  <div class="flex items-center justify-between text-xs mb-1">
                    <span class="font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                      <span>Front Office</span>
                      <span id="goal-count-frontoffice" class="text-[10px] font-medium text-slate-400">(2 Staff)</span>
                    </span>
                    <span class="font-mono font-bold text-slate-800 dark:text-slate-200"
                      id="goal-val-frontoffice">₹83,860</span>
                  </div>
                  <div
                    class="spatial-progress-track w-full h-5 rounded-full p-0.5 relative overflow-hidden bg-slate-100 dark:bg-slate-800/80">
                    <div id="goal-bar-frontoffice"
                      class="spatial-progress-bar h-full bg-[#FCA311] rounded-full flex items-center justify-center text-[10px] font-bold text-slate-950 transition-all duration-700 shadow-xs"
                      style="width: 100%;">
                      100%
                    </div>
                  </div>
                </div>

                <!-- Group 3: Food & Beverage (0%) -->
                <div>
                  <div class="flex items-center justify-between text-xs mb-1">
                    <span class="font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                      <span>Food &amp; Beverage</span>
                      <span id="goal-count-fnb" class="text-[10px] font-medium text-slate-400">(0 Staff)</span>
                    </span>
                    <span class="font-mono font-bold text-slate-800 dark:text-slate-200"
                      id="goal-val-fnb">₹0</span>
                  </div>
                  <div
                    class="spatial-progress-track w-full h-5 rounded-full p-0.5 relative overflow-hidden bg-slate-100 dark:bg-slate-800/80">
                    <div id="goal-bar-fnb"
                      class="spatial-progress-bar h-full bg-slate-200 dark:bg-slate-700 text-slate-500 dark:text-slate-300 rounded-full flex items-center justify-center text-[10px] font-bold transition-all duration-700 shadow-xs"
                      style="width: 0%; min-width: 28px;">
                      0%
                    </div>
                  </div>
                </div>
              </div>

              <!-- Unpaid Employee List Preview -->
              <div class="pt-2 border-t border-slate-100 dark:border-slate-800/80">
                <div
                  class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 mb-2 flex items-center justify-between">
                  <span>Pending Staff Sample</span>
                  <span>Net Unpaid Salary</span>
                </div>
                <div class="space-y-1.5 text-xs">
                  <div class="flex items-center justify-between py-1 px-2 rounded-lg bg-slate-50 dark:bg-slate-800/50">
                    <div class="flex items-center space-x-2">
                      <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                      <span class="font-medium text-slate-900 dark:text-white">Ananya Sen</span>
                      <span class="text-[10px] text-slate-400 font-mono">EMP-2026-01</span>
                    </div>
                    <span class="font-mono font-bold text-amber-600 dark:text-amber-400 text-xs">₹35,360</span>
                  </div>
                  <div class="flex items-center justify-between py-1 px-2 rounded-lg bg-slate-50 dark:bg-slate-800/50">
                    <div class="flex items-center space-x-2">
                      <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                      <span class="font-medium text-slate-900 dark:text-white">Rohan Mehta</span>
                      <span class="text-[10px] text-slate-400 font-mono">EMP-2026-02</span>
                    </div>
                    <span class="font-mono font-bold text-amber-600 dark:text-amber-400 text-xs">₹48,500</span>
                  </div>
                </div>

                <a href="human-resources/disburse-salary-update.php"
                  class="mt-3 w-full py-2 px-3 rounded-xl bg-slate-900 hover:bg-[#FCA311] dark:bg-slate-800 dark:hover:bg-[#FCA311] text-white hover:text-slate-950 text-xs font-bold transition-all duration-200 flex items-center justify-center space-x-1.5 shadow-sm">
                  <span id="btn-disburse-all-label">Disburse All Pending Salaries (2)</span>
                  <span>&rarr;</span>
                </a>
              </div>
            </div>

          </div>

        </section>

        <!-- ============================================================= -->
        <!-- 7. SETTINGS SECTION -->
        <!-- ============================================================= -->
        <section id="section-settings" class="space-y-6 hidden">
          <div class="pb-3 border-b border-slate-200 dark:border-slate-800">
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Station & Terminal Settings</h2>
            <p class="text-xs text-slate-400">Configure front desk counters, tax rates, and hotel preferences</p>
          </div>

          <!-- ============================================================= -->
          <!-- 4-CARD SETTINGS GRID LAYOUT (2-COLUMN)                          -->
          <!-- ============================================================= -->
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">

            <!-- ============================================================= -->
            <!-- CARD 1: WEBSITE BRANDING & IDENTITY (LEFT TOP)                -->
            <!-- ============================================================= -->
            <div class="Aurelia-card p-6 flex flex-col justify-between space-y-5">
              <div class="space-y-4">
                <!-- Card Header -->
                <div class="flex items-center justify-between pb-4 border-b border-slate-200/60 dark:border-slate-800/60">
                  <div class="flex items-center gap-2.5">
                    <div
                      class="w-9 h-9 rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center font-bold shadow-xs">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                          d="M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.876-5.814a1.151 1.151 0 00-1.597-1.597L14.14 6.368a15.996 15.996 0 00-4.649 4.763m3.42 3.42a6.776 6.776 0 00-3.42-3.42" />
                      </svg>
                    </div>
                    <div>
                      <h3 class="text-base font-bold text-slate-900 dark:text-white">Website Branding &amp; Identity</h3>
                    </div>
                  </div>
                </div>
                <p class="text-xs text-slate-500 dark:text-slate-400">
                  Customize hotel website name, logo initial, and brand typography
                </p>

                <!-- Branding Card Preview & Inline Edit Panel -->
                <div
                  class="p-4 rounded-2xl bg-slate-50/80 dark:bg-slate-800/50 border border-slate-200/70 dark:border-slate-700/60 space-y-3">
                  <div class="flex items-center gap-4">
                    <!-- Circular Medallion Logo with + Upload Button -->
                    <div class="relative flex-shrink-0">
                      <div id="branding-card-logo-container"
                        class="w-14 h-14 rounded-full flex items-center justify-center flex-shrink-0 shadow-md overflow-hidden bg-slate-100 dark:bg-slate-800">
                        <!-- Dynamically rendered via SVG or Custom Image -->
                      </div>
                      <!-- [+] Upload Button positioned beneath/bottom-right of the logo -->
                      <button type="button" id="btn-upload-brand-logo"
                        class="absolute -bottom-1 -right-1 w-6 h-6 rounded-full bg-white dark:bg-slate-900 text-[#FCA311] hover:bg-[#FCA311] hover:text-white border-2 border-slate-200 dark:border-slate-700 shadow-md flex items-center justify-center transition-all transform hover:scale-110 cursor-pointer"
                        title="Upload Logo Picture" aria-label="Upload Logo Picture">
                        <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.8">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                      </button>
                      <!-- Remove Custom Logo Button (Shown when custom image is set) -->
                      <button type="button" id="btn-remove-brand-logo"
                        class="hidden absolute -top-1 -right-1 w-5 h-5 rounded-full bg-rose-600 text-white hover:bg-rose-700 border border-white dark:border-slate-800 shadow-md flex items-center justify-center transition-all transform hover:scale-110 cursor-pointer"
                        title="Remove custom logo image" aria-label="Remove custom logo image">
                        <svg class="w-3 h-3 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.5">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                      </button>
                      <input type="file" id="input-brand-logo-file" accept="image/*" class="hidden">
                    </div>

                    <!-- Display Mode (Default) -->
                    <div id="branding-card-display-mode" class="flex-1 min-w-0">
                      <div class="flex items-center gap-2">
                        <h4 id="branding-card-name-text"
                          class="text-2xl font-bold tracking-[0.22em] text-[#14213D] dark:text-white uppercase truncate"
                          style="font-family: 'Cormorant Garamond', Georgia, serif;">AURELIA</h4>
                        <button type="button" id="btn-branding-card-edit"
                          class="p-1 rounded-lg text-slate-400 hover:text-amber-500 hover:bg-amber-500/10 transition-colors cursor-pointer flex-shrink-0"
                          title="Edit Website Name" aria-label="Edit Website Name">
                          <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                              d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" />
                          </svg>
                        </button>
                      </div>
                      <div class="w-8 h-[1.5px] bg-[#FCA311] my-1 shadow-xs"></div>
                      <p class="text-[9px] font-semibold text-[#5C677D] tracking-[0.22em] uppercase">Hotel &amp; Restaurant</p>
                    </div>

                    <!-- Edit Mode (Hidden initially) -->
                    <div id="branding-card-edit-mode" class="hidden flex-1 min-w-0 space-y-2">
                      <input type="text" id="input-branding-card-name" maxlength="24" value="AURELIA"
                        class="Aurelia-input text-xs font-bold tracking-wider uppercase px-2.5 py-1.5 w-full bg-white dark:bg-slate-900 border border-amber-500 rounded-lg shadow-xs focus:outline-none focus:ring-1 focus:ring-amber-500"
                        style="font-family: 'Cormorant Garamond', Georgia, serif;" placeholder="ENTER HOTEL NAME">
                      <div class="flex items-center gap-2">
                        <button type="button" id="btn-branding-card-save"
                          class="px-3 py-1 text-xs font-bold rounded-lg bg-amber-500 hover:bg-amber-600 text-white shadow-xs transition flex items-center gap-1 cursor-pointer">
                          <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                          </svg>
                          <span>Save</span>
                        </button>
                        <button type="button" id="btn-branding-card-cancel"
                          class="px-3 py-1 text-xs font-semibold rounded-lg bg-slate-200 dark:bg-slate-700 hover:bg-slate-300 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 transition flex items-center gap-1 cursor-pointer">
                          <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                          </svg>
                          <span>Cancel</span>
                        </button>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="text-[11px] text-slate-500 dark:text-slate-400 space-y-0.5">
                  <p>• Updates branding across sidebar, browser tabs, and emblem initial.</p>
                  <p>• Emblem letter dynamically tracks the first character of website name.</p>
                </div>
              </div>
            </div>

            <!-- ============================================================= -->
            <!-- CARD 2: APPEARANCE & THEME (RIGHT TOP)                       -->
            <!-- ============================================================= -->
            <div class="Aurelia-card p-6 flex flex-col justify-between space-y-5">
              <div class="space-y-4">
                <!-- Section Header with Title, Description, and Action Buttons -->
                <div
                  class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-slate-200/60 dark:border-slate-800/60 gap-3">
                  <div class="flex items-center gap-2.5">
                    <div
                      class="w-9 h-9 rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center font-bold shadow-xs">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                          d="M7 21a4 4 0 01-4-4 8.001 8.001 0 0113.657-5.657 8.001 8.001 0 01-1.343 9.657H7z" />
                      </svg>
                    </div>
                    <div>
                      <h3 class="text-base font-bold text-slate-900 dark:text-white">Appearance &amp; Theme</h3>
                    </div>
                  </div>

                  <!-- Actions: Reset to Default and Save Changes -->
                  <div class="flex items-center gap-2 self-end sm:self-center">
                    <button type="button" id="btn-theme-reset"
                      class="px-3 py-1.5 text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-700 bg-white/70 dark:bg-slate-800/70 hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 transition shadow-xs flex items-center gap-1 cursor-pointer">
                      <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                          d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                      </svg>
                      <span>Reset</span>
                    </button>
                    <button type="button" id="btn-theme-save"
                      class="px-4 py-1.5 text-xs font-bold rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-white shadow-md hover:shadow-lg transition flex items-center gap-1 cursor-pointer">
                      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                      </svg>
                      <span>Save Changes</span>
                    </button>
                  </div>
                </div>

                <p class="text-xs text-slate-500 dark:text-slate-400">
                  Customize navigation sidebar background and card border styling with live instant preview
                </p>

                <!-- Color Pickers Grid: Sidebar Theme on Left, Card Border on Right -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                  <!-- 1. SIDEBAR THEME COLOR -->
                  <div class="space-y-3">
                    <div class="flex items-center justify-between">
                      <div>
                        <h4 class="text-xs font-bold text-slate-900 dark:text-white">Sidebar Theme Color</h4>
                        <p class="text-[10px] text-slate-500 dark:text-slate-400">Navigation background</p>
                      </div>
                      <div
                        class="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100/80 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 shadow-xs">
                        <span id="preview-sidebar-dot"
                          class="w-3 h-3 rounded-full border border-black/10 shadow-xs transition-colors"
                          style="background-color: #494D5F;"></span>
                        <span id="preview-sidebar-hex"
                          class="text-[11px] font-mono font-semibold text-slate-700 dark:text-slate-300">#494D5F</span>
                      </div>
                    </div>

                    <!-- Color Swatch Tray: 4 Fixed Palette Options -->
                    <div class="p-2.5 sm:p-3 rounded-2xl bg-[#161922] shadow-xl border border-white/10 w-fit">
                      <div class="flex items-center gap-2.5" id="tray-sidebar-colors">
                        <button type="button"
                          class="aurelia-theme-swatch w-8 h-8 rounded-full transition transform hover:scale-110 shadow-sm relative cursor-pointer"
                          data-target="sidebar" data-color="#0284C7" style="background-color: #0284C7;"
                          title="Blue (#0284C7)"></button>
                        <button type="button"
                          class="aurelia-theme-swatch w-8 h-8 rounded-full transition transform hover:scale-110 shadow-sm relative cursor-pointer"
                          data-target="sidebar" data-color="#FFFFFF"
                          style="background-color: #FFFFFF; border: 1px solid rgba(255, 255, 255, 0.4);"
                          title="White (#FFFFFF)"></button>
                        <button type="button"
                          class="aurelia-theme-swatch w-8 h-8 rounded-full transition transform hover:scale-110 shadow-sm relative cursor-pointer"
                          data-target="sidebar" data-color="#130481" style="background-color: #130481;"
                          title="Navy (#130481)"></button>
                        <button type="button"
                          class="aurelia-theme-swatch w-8 h-8 rounded-full transition transform hover:scale-110 shadow-sm relative cursor-pointer"
                          data-target="sidebar" data-color="#FCA311" style="background-color: #FCA311;"
                          title="Marigold Yellow (#FCA311)"></button>
                        <button type="button"
                          class="aurelia-theme-swatch w-8 h-8 rounded-full transition transform hover:scale-110 shadow-sm relative cursor-pointer active-swatch"
                          data-target="sidebar" data-color="#494D5F" style="background-color: #494D5F;"
                          title="Slate Grey (#494D5F)"></button>
                      </div>
                    </div>
                  </div>

                  <!-- 2. CARD BORDER COLOR -->
                  <div class="space-y-3">
                    <div class="flex items-center justify-between">
                      <div>
                        <h4 class="text-xs font-bold text-slate-900 dark:text-white">Card Border Color</h4>
                        <p class="text-[10px] text-slate-500 dark:text-slate-400">Card border accents</p>
                      </div>
                      <div
                        class="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100/80 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 shadow-xs">
                        <span id="preview-card-border-dot"
                          class="w-3 h-3 rounded-full border border-black/10 shadow-xs transition-colors"
                          style="background-color: #FCA311;"></span>
                        <span id="preview-card-border-hex"
                          class="text-[11px] font-mono font-semibold text-slate-700 dark:text-slate-300">#FCA311</span>
                      </div>
                    </div>

                    <!-- Color Swatch Tray: 4 Fixed Palette Options -->
                    <div class="p-2.5 sm:p-3 rounded-2xl bg-[#161922] shadow-xl border border-white/10 w-fit">
                      <div class="flex items-center gap-2.5" id="tray-card-border-colors">
                        <button type="button"
                          class="aurelia-theme-swatch w-8 h-8 rounded-full transition transform hover:scale-110 shadow-sm relative cursor-pointer"
                          data-target="cardBorder" data-color="#0284C7" style="background-color: #0284C7;"
                          title="Blue (#0284C7)"></button>
                        <button type="button"
                          class="aurelia-theme-swatch w-8 h-8 rounded-full transition transform hover:scale-110 shadow-sm relative cursor-pointer"
                          data-target="cardBorder" data-color="#FFFFFF"
                          style="background-color: #FFFFFF; border: 1px solid rgba(255, 255, 255, 0.4);"
                          title="White (#FFFFFF)"></button>
                        <button type="button"
                          class="aurelia-theme-swatch w-8 h-8 rounded-full transition transform hover:scale-110 shadow-sm relative cursor-pointer"
                          data-target="cardBorder" data-color="#130481" style="background-color: #130481;"
                          title="Navy (#130481)"></button>
                        <button type="button"
                          class="aurelia-theme-swatch w-8 h-8 rounded-full transition transform hover:scale-110 shadow-sm relative cursor-pointer active-swatch"
                          data-target="cardBorder" data-color="#FCA311" style="background-color: #FCA311;"
                          title="Marigold Yellow (#FCA311)"></button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="pt-2 border-t border-slate-200/50 dark:border-slate-800/50 flex justify-between items-center text-xs">
                <span class="text-slate-400 text-[11px]">Instant live preview enabled</span>
                <span class="text-slate-400 text-[11px]">Defaults: Slate &amp; Yellow</span>
              </div>
            </div>

            <!-- ============================================================= -->
            <!-- CARD 3: HOTEL INFORMATION (LEFT BOTTOM)                       -->
            <!-- ============================================================= -->
            <div class="Aurelia-card p-6 space-y-4">
              <div class="flex items-center justify-between pb-3 border-b border-slate-200/60 dark:border-slate-800/60">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Hotel Information</h3>
                <button type="button" id="btn-save-hotel-info"
                  class="btn-Aurelia-primary px-3 py-1.5 text-xs font-semibold rounded-lg flex items-center gap-1.5 shadow-sm hover:opacity-90 transition cursor-pointer"
                  title="Save Hotel Information">
                  <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                  </svg>
                  <span>Save</span>
                </button>
              </div>
              <div class="space-y-3 text-xs">
                <div>
                  <label class="block text-slate-500 mb-1 font-semibold">Hotel Name</label>
                  <input type="text" id="input-hotel-info-name" value="Hotel Aurelia" class="Aurelia-input w-full font-semibold" placeholder="Enter Hotel Name">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <div>
                    <label class="block text-slate-500 mb-1 font-semibold">GSTIN / Tax ID</label>
                    <input type="text" id="input-hotel-info-gstin" value="29AABCU9603R1Z7" class="Aurelia-input w-full font-mono" placeholder="Enter GSTIN / Tax ID">
                  </div>
                  <div>
                    <label class="block text-slate-500 mb-1 font-semibold">GST Rate (%)</label>
                    <input type="number" id="input-hotel-info-gst-rate" value="5" min="0" max="100" step="0.01" inputmode="decimal" class="Aurelia-input w-full font-semibold" placeholder="e.g. 5">
                  </div>
                </div>
                <div>
                  <label class="block text-slate-500 mb-1 font-semibold">POS Counter</label>
                  <input type="text" id="input-hotel-info-pos" value="Counter 01 - Executive Front Desk" class="Aurelia-input w-full" placeholder="Enter POS Counter">
                </div>
              </div>
            </div>

            <!-- ============================================================= -->
            <!-- CARD 4: DATA MANAGEMENT (RIGHT BOTTOM)                         -->
            <!-- ============================================================= -->
            <div class="Aurelia-card p-6 space-y-4">
              <h3 class="text-sm font-bold text-slate-900 dark:text-white">Data Management</h3>
              <p class="text-xs text-slate-500">Reset local database to default realistic October 2026 data.</p>
              <div class="pt-4">
                <button type="button" id="btn-trigger-reset" class="btn-Aurelia-danger w-full py-2.5">
                  Reset Sample Data to Baseline
                </button>
              </div>
            </div>

          </div>
        </section>

      </div>
      
<?php require_once __DIR__ . '/assets/footer/footer.php'; ?>