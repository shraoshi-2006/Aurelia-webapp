<!-- PAGE FOOTER -->
      <footer id="app-page-footer"
        class="app-page-footer mt-auto px-6 sm:px-8 pt-2 pb-5 flex items-center justify-center lg:justify-end print:hidden">
        <p
          class="text-[11px] sm:text-xs font-medium text-[#5C677D] dark:text-slate-400 text-center lg:text-right tracking-wide select-none">
          &copy; 2026 AURELIA. All rights reserved by Shraoshi Basak &amp; Piyush Barua.
        </p>
      </footer>
    </main>
  </div>

<?php if (!empty($pageModals)) echo $pageModals . "\n"; ?>
  <!-- =================================================================== -->
  <!-- MODALS & POPUPS (Aurelia Clean Modern Styling) -->
  <!-- =================================================================== -->

  <!-- MODAL: ADD / EDIT MENU ITEM -->
  <div id="modal-menu-item"
    class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="Aurelia-card max-w-md w-full p-6 space-y-4 shadow-2xl">
      <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
        <h3 id="modal-menu-title" class="text-base font-bold text-slate-900 dark:text-white">Add Menu Item</h3>
        <button type="button"
          class="btn-close-modal w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 hover:text-slate-800 dark:text-slate-300 dark:hover:text-white flex items-center justify-center transition-colors text-sm font-semibold"
          title="Close">✕</button>
      </div>
      <form id="form-menu-item" class="space-y-3.5" novalidate>
        <input type="hidden" id="menu-item-edit-id" value="">
        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Item Name *</label>
          <input type="text" id="menu-input-name" class="Aurelia-input w-full text-xs"
            placeholder="e.g. Paneer Butter Masala">
          <p id="err-menu-name" class="text-[11px] text-rose-600 mt-1 hidden font-medium">Item name is required</p>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Category *</label>
            <select id="menu-select-category" class="Aurelia-input w-full text-xs font-medium"></select>
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Price (₹) *</label>
            <input type="text" id="menu-input-price" class="Aurelia-input w-full text-xs font-bold"
              placeholder="e.g. 1250.50" inputmode="decimal" data-numeric-only="amount">
            <p id="err-menu-price" class="text-[11px] text-rose-600 mt-1 hidden font-medium">Valid price required</p>
          </div>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Description
            (Optional)</label>
          <input type="text" id="menu-input-desc" class="Aurelia-input w-full text-xs"
            placeholder="Fresh ingredients...">
        </div>
        <div class="flex items-center space-x-2 pt-1">
          <input type="checkbox" id="menu-check-available" class="rounded accent-[#FCA311]" checked>
          <label for="menu-check-available"
            class="text-xs text-slate-700 dark:text-slate-300 cursor-pointer font-semibold">Available for
            Ordering</label>
        </div>
        <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end space-x-2">
          <button type="button" class="btn-close-modal btn-Aurelia-secondary text-xs py-2 px-4">Cancel</button>
          <button type="submit" class="btn-Aurelia-primary text-xs py-2 px-4">Save Item</button>
        </div>
      </form>
    </div>
  </div>

<?php if (($activeNav ?? '') !== 'leave-category'): ?>
  <!-- MODAL: MANAGE CATEGORIES -->
  <div id="modal-category"
    class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="Aurelia-card max-w-sm w-full p-6 space-y-4 shadow-2xl">
      <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
        <h3 class="text-base font-bold text-slate-900 dark:text-white">Menu Categories</h3>
        <button type="button"
          class="btn-close-modal w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 hover:text-slate-800 dark:text-slate-300 dark:hover:text-white flex items-center justify-center transition-colors text-sm font-semibold"
          title="Close">✕</button>
      </div>
      <form id="form-add-category" class="space-y-3" novalidate>
        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">New Category</label>
          <div class="flex space-x-2">
            <input type="text" id="input-new-category" class="Aurelia-input flex-1 text-xs"
              placeholder="e.g. Soups & Salads">
            <button type="submit" class="btn-Aurelia-primary text-xs py-2 px-3">Add</button>
          </div>
          <p id="err-category-name" class="text-[11px] text-rose-600 mt-1 hidden font-medium">Please enter category name
          </p>
        </div>
      </form>
      <div>
        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-2">Current Active</label>
        <div id="categories-list-tags" class="flex flex-wrap gap-1.5 max-h-40 overflow-y-auto p-1"></div>
      </div>
      <div class="pt-3 border-t border-slate-100 dark:border-slate-800 text-right">
        <button type="button" class="btn-close-modal btn-Aurelia-secondary text-xs py-2 px-4">Done</button>
      </div>
    </div>
  </div>

<?php endif; ?>
  <!-- MODAL: NEW ORDER -->
  <div id="modal-order"
    class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="Aurelia-card max-w-lg w-full p-6 space-y-4 max-h-[90vh] overflow-y-auto shadow-2xl">
      <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
        <div>
          <h3 class="text-base font-bold text-slate-900 dark:text-white">Create Table / Room Order</h3>
          <p class="text-xs text-slate-400">Kitchen ticket order queue</p>
        </div>
        <button type="button"
          class="btn-close-modal w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 hover:text-slate-800 dark:text-slate-300 dark:hover:text-white flex items-center justify-center transition-colors text-sm font-semibold"
          title="Close">✕</button>
      </div>
      <form id="form-new-order" class="space-y-3.5" novalidate>
        <div class="grid grid-cols-2 gap-3.5">
          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Guest Name *</label>
            <input type="text" id="order-input-customer" class="Aurelia-input w-full text-xs"
              placeholder="e.g. Vikram Reddy">
            <p id="err-order-customer" class="text-[11px] text-rose-600 mt-1 hidden font-medium">Customer name required
            </p>
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Room Number *</label>
            <input type="text" id="order-input-location" class="Aurelia-input w-full text-xs"
              placeholder="e.g. 304" inputmode="numeric" pattern="[0-9]*" maxlength="3" data-numeric-only="digits" data-max-digits="3">
            <p id="err-order-location" class="text-[11px] text-rose-600 mt-1 hidden font-medium">Enter valid Room Number (max 3 digits)</p>
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Phone Number
            (Optional)</label>
          <input type="tel" id="order-input-phone" class="Aurelia-input w-full text-xs" placeholder="e.g. 9845012345" inputmode="numeric" pattern="[0-9]*" maxlength="10" data-numeric-only="digits" data-max-digits="10">
        </div>

        <div class="p-4 bg-slate-50 dark:bg-slate-800/50 rounded-2xl space-y-3">
          <label class="block text-xs font-bold text-slate-800 dark:text-slate-200">Order Items</label>
          <div class="grid grid-cols-12 gap-2.5 items-center">
            <div class="col-span-8">
              <select id="order-select-item" class="Aurelia-input w-full text-xs font-medium">
                <option value="">-- Choose item --</option>
              </select>
            </div>
            <div class="col-span-2">
              <input type="number" id="order-item-qty" min="1" max="99" value="1"
                class="Aurelia-input w-full text-xs text-center font-bold" inputmode="numeric" pattern="[0-9]*" data-numeric-only="digits">
            </div>
            <div class="col-span-2">
              <button type="button" id="btn-add-order-item-row"
                class="btn-Aurelia-primary w-full px-2 py-2 text-xs">Add</button>
            </div>
          </div>
          <p id="err-order-items" class="text-[11px] text-rose-600 hidden font-medium">Please add at least one item.</p>

          <div class="overflow-x-auto mt-2">
            <table class="w-full text-xs text-center">
              <thead>
                <tr class="Aurelia-table-header text-slate-500 dark:text-slate-400 font-semibold text-[11px]">
                  <th class="py-1.5 px-3">Item</th>
                  <th class="py-1.5 px-2 text-center w-14">Qty</th>
                  <th class="py-1.5 px-3 text-center">Price</th>
                  <th class="py-1.5 px-3 text-center">Subtotal</th>
                  <th class="py-1.5 px-2 text-center w-8"></th>
                </tr>
              </thead>
              <tbody id="order-items-tbody" class="divide-y divide-slate-100 dark:divide-slate-800"></tbody>
            </table>
          </div>
          <div class="flex justify-between items-center text-xs font-semibold text-slate-800 dark:text-slate-200 pt-1">
            <span>Estimated Total:</span>
            <span id="order-est-total-text" class="text-sm font-bold text-[#14213D]">₹0.00</span>
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Kitchen Note
            (Optional)</label>
          <input type="text" id="order-input-notes" class="Aurelia-input w-full text-xs"
            placeholder="e.g. Mild spice, extra napkins">
        </div>

        <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end space-x-2">
          <button type="button" class="btn-close-modal btn-Aurelia-secondary text-xs py-2 px-4">Cancel</button>
          <button type="submit" class="btn-Aurelia-primary text-xs py-2 px-4">Place Order</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL: VIEW ORDER DETAILS -->
  <div id="modal-view-order"
    class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="Aurelia-card max-w-lg w-full p-6 space-y-4 max-h-[90vh] overflow-y-auto shadow-2xl">
      <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
        <div>
          <h3 id="view-order-title" class="text-base font-bold text-slate-900 dark:text-white">Order Details</h3>
          <p id="view-order-subtitle" class="text-xs text-slate-400 font-mono">ORD-0001</p>
        </div>
        <button type="button"
          class="btn-close-modal w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 hover:text-slate-800 dark:text-slate-300 dark:hover:text-white flex items-center justify-center transition-colors text-sm font-semibold"
          title="Close">✕</button>
      </div>

      <div class="space-y-3.5 text-xs">
        <div class="grid grid-cols-2 gap-3 p-3 bg-slate-50 dark:bg-slate-800/50 rounded-2xl">
          <div>
            <span class="text-slate-400 block font-medium">Customer</span>
            <strong id="view-order-cust" class="text-slate-900 dark:text-white font-bold">-</strong>
            <span id="view-order-phone" class="text-slate-400 block font-mono">-</span>
          </div>
          <div>
            <span class="text-slate-400 block font-medium">Table / Room</span>
            <strong id="view-order-loc" class="text-slate-900 dark:text-white font-bold">-</strong>
            <span id="view-order-time" class="text-slate-400 block">-</span>
          </div>
        </div>

        <div class="flex items-center justify-between">
          <div class="flex items-center space-x-2">
            <span class="text-slate-500 font-semibold">Status:</span>
            <span id="view-order-status-badge"
              class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#FFF5E6] text-[#B26A00] border border-[#FCA311]/30">Pending</span>
          </div>
          <div id="view-order-linked-bill-wrap" class="hidden text-xs">
            <span class="text-slate-400">Billed: </span>
            <strong id="view-order-linked-bill-link"
              class="text-[#14213D] font-mono font-bold hover:underline cursor-pointer">INV-2026-0000</strong>
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-center">
            <thead>
              <tr class="Aurelia-table-header text-slate-500 font-semibold text-[11px]">
                <th class="py-2 px-3">Item</th>
                <th class="py-2 px-2 text-center">Qty</th>
                <th class="py-2 px-3 text-center">Price</th>
                <th class="py-2 px-3 text-center">Subtotal</th>
              </tr>
            </thead>
            <tbody id="view-order-items-tbody" class="divide-y divide-slate-100 dark:divide-slate-800"></tbody>
          </table>
        </div>

        <div class="flex justify-between items-center text-xs font-semibold pt-1">
          <span>Estimated Total:</span>
          <span id="view-order-est-total" class="text-base text-[#14213D] font-bold">₹0.00</span>
        </div>

        <div id="view-order-notes-wrap"
          class="p-3 bg-slate-50 dark:bg-slate-800/50 rounded-xl text-slate-600 dark:text-slate-300">
          <strong class="text-slate-800 dark:text-white block mb-0.5">Kitchen Note:</strong>
          <span id="view-order-notes-text">-</span>
        </div>
      </div>

      <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
        <button type="button" class="btn-close-modal btn-Aurelia-secondary text-xs py-2 px-4">Close</button>
        <button type="button" id="btn-order-generate-bill" class="btn-Aurelia-primary text-xs py-2 px-4">
          Generate Bill
        </button>
      </div>
    </div>
  </div>

  <!-- MODAL: ADD / EDIT CUSTOMER -->
  <div id="modal-customer"
    class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="Aurelia-card max-w-md w-full p-6 space-y-4 shadow-2xl">
      <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
        <h3 id="modal-customer-title" class="text-base font-bold text-slate-900 dark:text-white">Add Customer</h3>
        <button type="button"
          class="btn-close-modal w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 hover:text-slate-800 dark:text-slate-300 dark:hover:text-white flex items-center justify-center transition-colors text-sm font-semibold"
          title="Close">✕</button>
      </div>
      <form id="form-customer" class="space-y-3" novalidate>
        <input type="hidden" id="customer-edit-id" value="">
        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Full Name *</label>
          <input type="text" id="cust-input-name" class="Aurelia-input w-full text-xs"
            placeholder="e.g. Sunita Kulkarni">
          <p id="err-cust-name" class="text-[11px] text-rose-600 mt-1 hidden font-medium">Name required</p>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Mobile Phone *</label>
          <input type="tel" id="cust-input-phone" class="Aurelia-input w-full text-xs" placeholder="e.g. 9845012345" inputmode="numeric" pattern="[0-9]*" maxlength="10" data-numeric-only="digits" data-max-digits="10">
          <p id="err-cust-phone" class="text-[11px] text-rose-600 mt-1 hidden font-medium">Enter 10-digit phone</p>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Email Address</label>
          <input type="email" id="cust-input-email" class="Aurelia-input w-full text-xs transition-all"
            placeholder="e.g. sunita@gmail.com" maxlength="80" autocomplete="email" spellcheck="false">
          <p id="err-cust-email" class="text-[11px] text-rose-600 mt-1 hidden font-medium">Valid email address is required (e.g. guest@domain.com)</p>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Address / City</label>
          <input type="text" id="cust-input-address" class="Aurelia-input w-full text-xs" placeholder="e.g. Bengaluru">
        </div>
        <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end space-x-2">
          <button type="button" class="btn-close-modal btn-Aurelia-secondary text-xs py-2 px-4">Cancel</button>
          <button type="submit" class="btn-Aurelia-primary text-xs py-2 px-4">Save Customer</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL: VIEW CUSTOMER PROFILE -->
  <div id="modal-view-customer"
    class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="Aurelia-card max-w-2xl w-full p-6 space-y-4 max-h-[90vh] overflow-y-auto shadow-2xl">
      <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
        <div>
          <h3 id="view-cust-name" class="text-base font-bold text-slate-900 dark:text-white">Customer Profile</h3>
          <p id="view-cust-phone" class="text-xs text-slate-400 font-mono">+91 00000 00000</p>
        </div>
        <div class="flex items-center space-x-2">
          <button type="button" id="btn-edit-from-profile" class="btn-Aurelia-secondary text-xs py-1.5 px-3">Edit
            Details</button>
          <button type="button"
            class="btn-close-modal w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 hover:text-slate-800 dark:text-slate-300 dark:hover:text-white flex items-center justify-center transition-colors text-sm font-semibold"
            title="Close">✕</button>
        </div>
      </div>

      <div class="grid grid-cols-3 gap-3 p-4 bg-slate-50 dark:bg-slate-800/50 rounded-2xl text-xs">
        <div>
          <span class="text-slate-400 block font-medium">Total Spend</span>
          <strong id="view-cust-total-spend" class="text-slate-900 dark:text-white text-sm font-bold">$0.00</strong>
        </div>
        <div>
          <span class="text-slate-400 block font-medium">Visits Recorded</span>
          <strong id="view-cust-visits" class="text-slate-900 dark:text-white text-sm font-bold">0</strong>
        </div>
        <div>
          <span class="text-slate-400 block font-medium">Average Spend</span>
          <strong id="view-cust-avg-spend" class="text-slate-900 dark:text-white text-sm font-bold">$0.00</strong>
        </div>
      </div>

      <div class="text-xs text-slate-600 dark:text-slate-300 space-y-1 p-3 bg-slate-50 dark:bg-slate-800/50 rounded-xl">
        <p><strong class="text-slate-800 dark:text-white">Email:</strong> <span id="view-cust-email">-</span></p>
        <p><strong class="text-slate-800 dark:text-white">Address:</strong> <span id="view-cust-address">-</span></p>
      </div>

      <div>
        <h4 class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-2">Past Invoices
        </h4>
        <div class="overflow-x-auto">
          <table class="w-full text-xs text-center">
            <thead>
              <tr class="Aurelia-table-header text-slate-500 font-semibold text-[11px]">
                <th class="py-2 px-3">Bill No</th>
                <th class="py-2 px-3">Date</th>
                <th class="py-2 px-3">Payment</th>
                <th class="py-2 px-3 text-center">Amount</th>
                <th class="py-2 px-3 text-center">Action</th>
              </tr>
            </thead>
            <tbody id="view-cust-bills-tbody" class="divide-y divide-slate-100 dark:divide-slate-800"></tbody>
          </table>
        </div>
      </div>

      <div class="pt-3 border-t border-slate-100 dark:border-slate-800 text-right">
        <button type="button" class="btn-close-modal btn-Aurelia-secondary text-xs py-2 px-4">Close</button>
      </div>
    </div>
  </div>

  <!-- MODAL: VIEW INVOICE RECEIPT PREVIEW -->
  <div id="modal-view-bill"
    class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="Aurelia-card max-w-lg w-full p-6 space-y-4 max-h-[90vh] overflow-y-auto shadow-2xl">
      <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
        <div>
          <h3 class="text-base font-bold text-slate-900 dark:text-white">Tax Invoice Receipt</h3>
          <p id="modal-bill-num-sub" class="text-xs text-[#14213D] font-mono font-bold">INV-2026-0001</p>
        </div>
        <button type="button"
          class="btn-close-modal w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 hover:text-slate-800 dark:text-slate-300 dark:hover:text-white flex items-center justify-center transition-colors text-sm font-semibold"
          title="Close">✕</button>
      </div>

      <div id="modal-invoice-content" class="text-xs space-y-4">
        <!-- Rendered by main.js -->
      </div>
      <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
        <button type="button" class="btn-close-modal btn-Aurelia-secondary text-xs py-2 px-4">Close</button>
        <div class="flex items-center space-x-2">
          <button type="button" id="btn-modal-email-bill"
            class="btn-Aurelia-secondary text-xs py-2 px-3 flex items-center space-x-1.5"
            title="Send or resend invoice email">
            <svg class="w-4 h-4 stroke-current text-amber-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
            </svg>
            <span>Email</span>
          </button>
          <button type="button" id="btn-modal-print-bill"
            class="btn-Aurelia-secondary text-xs py-2 px-3 flex items-center space-x-1.5">
            <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M6.72 13.829c-.24-1.282.684-2.329 1.98-2.329h6.6c1.296 0 2.22 1.047 1.98 2.329L16.5 19.5H7.5l-.78-5.671zM4.5 9h15v4.5H4.5V9zM6 9V4.5h12V9" />
            </svg>
            <span>Print</span>
          </button>
          <button type="button" id="btn-modal-pdf-bill"
            class="btn-Aurelia-primary text-xs py-2 px-3.5 flex items-center space-x-1.5">
            <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
            </svg>
            <span>Download PDF</span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- REUSABLE CONFIRM DELETE MODAL -->
  <div id="modal-confirm-delete"
    class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="Aurelia-card max-w-sm w-full p-6 space-y-4 shadow-2xl">
      <div class="flex items-center justify-between pb-2 border-b border-slate-100 dark:border-slate-800">
        <h3 class="text-base font-bold text-slate-900 dark:text-white">Confirm Action</h3>
        <button type="button"
          class="btn-close-modal w-7 h-7 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 hover:text-slate-800 dark:text-slate-300 dark:hover:text-white flex items-center justify-center transition-colors text-xs font-semibold"
          title="Close">✕</button>
      </div>
      <p id="confirm-delete-message" class="text-xs text-slate-500">Are you sure you want to remove this record?</p>
      <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end space-x-2">
        <button type="button" class="btn-close-modal btn-Aurelia-secondary text-xs py-2 px-4">Cancel</button>
        <button type="button" id="btn-confirm-delete-action"
          class="btn-Aurelia-danger text-xs py-2 px-4">Delete</button>
      </div>
    </div>
  </div>

  <!-- MODAL: FOOD SALES PERFORMANCE & BUDGET BREAKDOWN -->
  <div id="modal-food-sales-budget"
    class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="Aurelia-card max-w-4xl w-full p-6 space-y-5 shadow-2xl max-h-[90vh] flex flex-col">
      <!-- Modal Header -->
      <div
        class="flex items-center justify-between pb-3.5 border-b border-slate-100 dark:border-slate-800 flex-shrink-0">
        <div class="flex items-center space-x-3">
          <div
            class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#14213D] to-[#FCA311] flex items-center justify-center text-white shadow-md">
            <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5M9 11.25v1.5M12 9v3.75m3-6v6" />
            </svg>
          </div>
          <div>
            <h3 class="text-base font-bold text-slate-900 dark:text-white">Food Sales Performance & Budget</h3>
            <p class="text-xs text-slate-400">Live sales calculation across 4 selling volume sections</p>
          </div>
        </div>
        <button type="button"
          class="btn-close-modal w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 hover:text-slate-800 dark:text-slate-300 dark:hover:text-white flex items-center justify-center transition-colors text-sm font-semibold"
          title="Close">✕</button>
      </div>

      <!-- 4 Section Metric Cards -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3.5 flex-shrink-0">
        <!-- Best Selling Card -->
        <div
          class="p-4 rounded-2xl bg-[#14213D] text-white shadow-sm border border-[#14213D] flex flex-col justify-between">
          <div class="flex items-center justify-between text-xs font-semibold text-slate-300 mb-2">
            <span class="flex items-center space-x-1.5">
              <span class="w-2 h-2 rounded-full bg-[#FCA311]"></span>
              <span class="text-white font-bold">Best Selling</span>
            </span>
            <span
              class="bg-amber-400/20 text-amber-300 border border-amber-400/30 px-2 py-0.5 rounded-full text-[10px] font-bold"
              id="modal-metric-best-pct">54%</span>
          </div>
          <div class="text-2xl font-black tracking-tight text-white mb-2" id="modal-metric-best-budget">₹3,225.00</div>
          <div class="text-[11px] text-slate-300 flex justify-between font-medium">
            <span id="modal-metric-best-items">3 foods</span>
            <span id="modal-metric-best-qty" class="text-slate-400">10 units sold</span>
          </div>
        </div>

        <!-- Moderate Selling Card -->
        <div
          class="p-4 rounded-2xl bg-amber-50/90 dark:bg-amber-950/30 border border-amber-200/80 dark:border-amber-800/40 text-slate-800 dark:text-amber-100 shadow-sm flex flex-col justify-between">
          <div class="flex items-center justify-between text-xs font-semibold text-amber-900 dark:text-amber-300 mb-2">
            <span class="flex items-center space-x-1.5">
              <span class="w-2 h-2 rounded-full bg-[#FCA311]"></span>
              <span class="font-bold">Moderate Selling</span>
            </span>
            <span
              class="bg-amber-200/80 dark:bg-amber-900/50 text-amber-900 dark:text-amber-200 border border-amber-300/60 px-2 py-0.5 rounded-full text-[10px] font-bold"
              id="modal-metric-mod-pct">29%</span>
          </div>
          <div class="text-2xl font-black tracking-tight text-amber-950 dark:text-amber-300 mb-2"
            id="modal-metric-mod-budget">₹1,709.00</div>
          <div class="text-[11px] text-amber-800/80 dark:text-amber-300/80 flex justify-between font-medium">
            <span id="modal-metric-mod-items">4 foods</span>
            <span id="modal-metric-mod-qty" class="text-amber-700/70">5 units sold</span>
          </div>
        </div>

        <!-- Less Selling Card -->
        <div
          class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-100 shadow-sm flex flex-col justify-between">
          <div class="flex items-center justify-between text-xs font-semibold text-slate-700 dark:text-slate-300 mb-2">
            <span class="flex items-center space-x-1.5">
              <span class="w-2 h-2 rounded-full bg-[#5C677D]"></span>
              <span class="font-bold">Less Selling</span>
            </span>
            <span
              class="bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-300 border border-slate-300/60 px-2 py-0.5 rounded-full text-[10px] font-bold"
              id="modal-metric-less-pct">17%</span>
          </div>
          <div class="text-2xl font-black tracking-tight text-slate-900 dark:text-white mb-2"
            id="modal-metric-less-budget">₹1,016.00</div>
          <div class="text-[11px] text-slate-500 dark:text-slate-400 flex justify-between font-medium">
            <span id="modal-metric-less-items">4 foods</span>
            <span id="modal-metric-less-qty">4 units sold</span>
          </div>
        </div>

        <!-- Not Selling Card -->
        <div
          class="p-4 rounded-2xl bg-rose-50/70 dark:bg-rose-950/20 border border-rose-200/80 dark:border-rose-900/40 text-slate-800 dark:text-rose-100 shadow-sm flex flex-col justify-between">
          <div class="flex items-center justify-between text-xs font-semibold text-rose-800 dark:text-rose-300 mb-2">
            <span class="flex items-center space-x-1.5">
              <span class="w-2 h-2 rounded-full bg-rose-500"></span>
              <span class="font-bold">Not Selling</span>
            </span>
            <span
              class="bg-rose-100 dark:bg-rose-900/50 text-rose-700 dark:text-rose-300 border border-rose-200 px-2 py-0.5 rounded-full text-[10px] font-bold">0%</span>
          </div>
          <div class="text-2xl font-black tracking-tight text-slate-900 dark:text-slate-200 mb-2"
            id="modal-metric-not-budget">₹0.00</div>
          <div class="text-[11px] text-rose-700/80 dark:text-rose-400/80 flex justify-between font-medium">
            <span id="modal-metric-not-items">17 foods</span>
            <span class="text-rose-600 font-semibold">Needs Promo</span>
          </div>
        </div>
      </div>

      <!-- Controls: Filter Tabs + Search -->
      <div class="flex flex-col gap-3 flex-shrink-0">
        <div
          class="flex items-center space-x-1 bg-slate-100 dark:bg-slate-800/80 p-1 rounded-xl text-xs font-semibold overflow-x-auto"
          id="food-budget-modal-tabs">
          <button type="button"
            class="food-modal-tab-btn active px-3.5 py-1.5 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white shadow-xs transition-all font-bold"
            data-tab="all">
            All Foods (<span id="modal-tab-count-all">28</span>)
          </button>
          <button type="button"
            class="food-modal-tab-btn px-3.5 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white transition-all font-medium"
            data-tab="best">
            🔥 Best (<span id="modal-tab-count-best">3</span>)
          </button>
          <button type="button"
            class="food-modal-tab-btn px-3.5 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white transition-all font-medium"
            data-tab="moderate">
            ⚡ Moderate (<span id="modal-tab-count-mod">4</span>)
          </button>
          <button type="button"
            class="food-modal-tab-btn px-3.5 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white transition-all font-medium"
            data-tab="less">
            ⚠️ Less (<span id="modal-tab-count-less">4</span>)
          </button>
          <button type="button"
            class="food-modal-tab-btn px-3.5 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white transition-all font-medium"
            data-tab="not">
            Not Selling (<span id="modal-tab-count-not">17</span>)
          </button>
        </div>

        <div class="relative w-full">
          <input type="text" id="food-budget-search-input" placeholder="Search food item..."
            class="w-full text-xs pl-8 pr-3 py-2 bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 rounded-xl text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#FCA311] focus:border-transparent transition-all">
          <svg style="display:none !important;"
            class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none"
            fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
        </div>
      </div>

      <!-- Food Items Table (Scrollable) -->
      <div
        class="overflow-y-auto flex-1 border border-slate-200 dark:border-slate-800 rounded-2xl min-h-[220px] bg-white dark:bg-slate-900">
        <table class="w-full text-center text-xs">
          <thead
            class="sticky top-0 bg-slate-50 dark:bg-slate-800/95 text-[11px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-200 dark:border-slate-700 z-10 backdrop-blur-xs">
            <tr>
              <th class="py-3 px-4">Food Item</th>
              <th class="py-3 px-3">Category</th>
              <th class="py-3 px-3 text-center">Price</th>
              <th class="py-3 px-3 text-center">Units Sold</th>
              <th class="py-3 px-3 text-center">Revenue Generated</th>
              <th class="py-3 px-3 text-center">Performance Section</th>
            </tr>
          </thead>
          <tbody id="food-budget-modal-tbody" class="divide-y divide-slate-100 dark:divide-slate-800 font-medium">
          </tbody>
        </table>
      </div>

      <!-- Modal Footer -->
      <div
        class="pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs flex-shrink-0">
        <div class="text-slate-600 dark:text-slate-400 flex items-center space-x-2">
          <span>Monthly Food Budget Target:</span>
          <span class="font-bold text-base text-slate-900 dark:text-white"
            id="modal-footer-total-budget">₹5,950.00</span>
        </div>
        <button type="button" class="btn-close-modal btn-Aurelia-secondary text-xs py-2 px-6">Close</button>
      </div>
    </div>
  </div>

  <!-- ========================================================================= -->
  <!-- MODAL 1: TOTAL BILLINGS & INVOICES POPUP                                  -->
  <!-- ========================================================================= -->
  <div id="modal-total-billings"
    class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4">
    <div
      class="Aurelia-card max-w-5xl w-full p-5 sm:p-6 space-y-4 shadow-2xl max-h-[92vh] flex flex-col rounded-3xl border border-slate-100 dark:border-slate-800">

      <!-- Modal Header -->
      <div
        class="flex items-center justify-between pb-3.5 border-b border-slate-100 dark:border-slate-800 flex-shrink-0">
        <div class="flex items-center space-x-3">
          <div
            class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#14213D] to-[#FCA311] flex items-center justify-center text-white shadow-md">
            <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
            </svg>
          </div>
          <div>
            <div class="flex items-center space-x-2">
              <h3 class="text-base font-bold text-slate-900 dark:text-white">Total Billings & Invoices</h3>
              <span id="modal-billings-count-badge"
                class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#14213D] text-[#FCA311]">0 Invoices</span>
            </div>
            <p class="text-xs text-slate-400">Complete transaction ledger, guest checkout receipts, and tax records</p>
          </div>
        </div>
        <button type="button"
          class="btn-close-modal w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 hover:text-slate-800 dark:text-slate-300 dark:hover:text-white flex items-center justify-center transition-colors text-sm font-semibold"
          title="Close">✕</button>
      </div>

      <!-- Quick Metrics Strip -->
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 flex-shrink-0">
        <!-- Card 1: Total Billed (Luxury Navy & Gold) -->
        <div
          class="p-4 rounded-2xl bg-[#14213D] text-white shadow-sm border border-[#14213D] flex flex-col justify-between">
          <div class="flex items-center justify-between text-xs font-semibold text-slate-200 mb-1.5">
            <span class="flex items-center space-x-1.5">
              <span class="w-2 h-2 rounded-full bg-[#FCA311]"></span>
              <span class="font-bold">Total Billed</span>
            </span>
            <span
              class="bg-emerald-400/20 text-emerald-300 border border-emerald-400/30 px-2 py-0.5 rounded-full text-[10px] font-bold">
              ● 100% Settled
            </span>
          </div>
          <div id="modal-billings-stat-total" class="text-xl sm:text-2xl font-black tracking-tight text-white mb-1.5">
            ₹0.00</div>
          <div class="text-[11px] text-slate-300 flex justify-between font-medium">
            <span>Gross Revenue</span>
            <span class="text-[#FCA311] font-semibold">Verified Ledger</span>
          </div>
        </div>

        <!-- Card 2: Total Receipts (Warm Amber Theme) -->
        <div
          class="p-4 rounded-2xl bg-amber-50/90 dark:bg-amber-950/30 border border-amber-200/80 dark:border-amber-800/40 text-slate-800 dark:text-amber-100 shadow-sm flex flex-col justify-between">
          <div
            class="flex items-center justify-between text-xs font-semibold text-amber-900 dark:text-amber-300 mb-1.5">
            <span class="flex items-center space-x-1.5">
              <span class="w-2 h-2 rounded-full bg-[#FCA311]"></span>
              <span class="font-bold">Total Receipts</span>
            </span>
            <span
              class="bg-amber-200/80 dark:bg-amber-900/50 text-amber-900 dark:text-amber-200 border border-amber-300/60 px-2 py-0.5 rounded-full text-[10px] font-bold">
              Invoices
            </span>
          </div>
          <div id="modal-billings-stat-count"
            class="text-xl sm:text-2xl font-black tracking-tight text-amber-950 dark:text-amber-300 mb-1.5">0</div>
          <div class="text-[11px] text-amber-800/80 dark:text-amber-300/80 flex justify-between font-medium">
            <span>Recorded Checks</span>
            <span class="text-amber-700/80 font-semibold">Paid Receipts</span>
          </div>
        </div>

        <!-- Card 3: Avg Bill Value (Refined Slate Theme) -->
        <div
          class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-100 shadow-sm flex flex-col justify-between">
          <div
            class="flex items-center justify-between text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
            <span class="flex items-center space-x-1.5">
              <span class="w-2 h-2 rounded-full bg-[#5C677D]"></span>
              <span class="font-bold">Avg Bill Value</span>
            </span>
            <span
              class="bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-300 border border-slate-300/60 px-2 py-0.5 rounded-full text-[10px] font-bold">
              Per Check
            </span>
          </div>
          <div id="modal-billings-stat-avg"
            class="text-xl sm:text-2xl font-black tracking-tight text-slate-900 dark:text-white mb-1.5">₹0.00</div>
          <div class="text-[11px] text-slate-500 dark:text-slate-400 flex justify-between font-medium">
            <span>Per Guest Check</span>
            <span class="text-slate-600 dark:text-slate-300 font-semibold">Average</span>
          </div>
        </div>

        <!-- Card 4: GST (5%) Collected (Aurelia Purple Theme) -->
        <div
          class="p-4 rounded-2xl bg-purple-50/80 dark:bg-purple-950/30 border border-purple-200/80 dark:border-purple-800/40 text-slate-800 dark:text-purple-100 shadow-sm flex flex-col justify-between">
          <div
            class="flex items-center justify-between text-xs font-semibold text-purple-900 dark:text-purple-300 mb-1.5">
            <span class="flex items-center space-x-1.5">
              <span class="w-2 h-2 rounded-full bg-purple-600"></span>
              <span class="font-bold">GST (5%)</span>
            </span>
            <span
              class="bg-purple-100 dark:bg-purple-900/50 text-purple-700 dark:text-purple-300 border border-purple-200 px-2 py-0.5 rounded-full text-[10px] font-bold">
              CGST + SGST
            </span>
          </div>
          <div id="modal-billings-stat-tax"
            class="text-xl sm:text-2xl font-black tracking-tight text-purple-950 dark:text-purple-300 mb-1.5">₹0.00
          </div>
          <div class="text-[11px] text-purple-800/80 dark:text-purple-300/80 flex justify-between font-medium">
            <span>Tax Collected</span>
            <span class="text-purple-600 dark:text-purple-400 font-semibold">100% Taxable</span>
          </div>
        </div>
      </div>

      <!-- Filter & Search Bar -->
      <div class="flex flex-col gap-2.5 flex-shrink-0 pt-1">
        <div class="flex items-center space-x-2">
          <select id="modal-billings-filter-payment" class="Aurelia-input text-xs py-1.5 px-3 font-semibold">
            <option value="all">All Payment Methods</option>
            <option value="UPI">📱 UPI (GooglePay / PhonePe / Paytm)</option>
            <option value="Card">💳 Credit / Debit Card</option>
            <option value="Cash">💵 Cash Counter</option>
          </select>
          <select id="modal-billings-sort" class="Aurelia-input text-xs py-1.5 px-3 font-semibold">
            <option value="newest">Newest First</option>
            <option value="oldest">Oldest First</option>
            <option value="amount-high">Amount (High to Low)</option>
            <option value="amount-low">Amount (Low to High)</option>
          </select>
        </div>
        <div class="relative w-full">
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
            <svg style="display:none !important;" class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24"
              stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
            </svg>
          </div>
          <input type="text" id="modal-billings-search" class="Aurelia-input w-full text-xs pl-9 font-medium"
            placeholder="Search invoice #, guest name, table/room...">
        </div>
      </div>

      <!-- Table Container (Scrollable) -->
      <div class="overflow-y-auto flex-1 rounded-2xl border border-slate-100 dark:border-slate-800 min-h-[220px]">
        <table class="w-full text-xs text-center">
          <thead
            class="sticky top-0 z-10 bg-slate-50 dark:bg-slate-800 text-slate-500 font-semibold text-[11px] border-b border-slate-200 dark:border-slate-700">
            <tr>
              <th class="py-2.5 px-3">Invoice #</th>
              <th class="py-2.5 px-3">Date & Time</th>
              <th class="py-2.5 px-3">Guest / Customer</th>
              <th class="py-2.5 px-3">Table/Room</th>
              <th class="py-2.5 px-3 text-center">Payment</th>
              <th class="py-2.5 px-3">Items Summary</th>
              <th class="py-2.5 px-3 text-center">Grand Total</th>
              <th class="py-2.5 px-3 text-center w-24">Action</th>
            </tr>
          </thead>
          <tbody id="modal-billings-tbody" class="divide-y divide-slate-100 dark:divide-slate-800">
            <!-- Populated by main.js -->
          </tbody>
        </table>
        <div id="modal-billings-empty" class="p-8 text-center text-xs text-slate-400 hidden">
          No bills match your search criteria.
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between flex-shrink-0">
        <span id="modal-billings-footer-count" class="text-xs text-slate-400 font-medium">Showing 0 of 0 bills</span>
        <div class="flex items-center space-x-2">
          <button type="button" id="btn-modal-billings-export"
            class="btn-Aurelia-secondary text-xs py-2 px-3 flex items-center space-x-1.5"
            title="Export filtered billing ledger to CSV">
            <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
            </svg>
            <span>Export CSV</span>
          </button>
          <button type="button" class="btn-close-modal btn-Aurelia-secondary text-xs py-2 px-4">Close</button>
          <button type="button" id="btn-modal-billings-create"
            class="btn-Aurelia-primary text-xs py-2 px-4 flex items-center space-x-1.5">
            <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span>Create New Bill</span>
          </button>
        </div>
      </div>

    </div>
  </div>

  <!-- ========================================================================= -->
  <!-- MODAL 2: TOTAL STAFF DIRECTORY (ON DUTY & ON LEAVE)                       -->
  <!-- ========================================================================= -->
  <div id="modal-total-staff"
    class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4">
    <div
      class="Aurelia-card max-w-5xl w-full p-5 sm:p-6 space-y-4 shadow-2xl max-h-[92vh] flex flex-col rounded-3xl border border-slate-100 dark:border-slate-800">

      <!-- Modal Header -->
      <div
        class="flex items-center justify-between pb-3.5 border-b border-slate-100 dark:border-slate-800 flex-shrink-0">
        <div class="flex items-center space-x-3">
          <div
            class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#14213D] to-[#FCA311] flex items-center justify-center text-white shadow-md">
            <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
            </svg>
          </div>
          <div>
            <div class="flex items-center space-x-2">
              <h3 class="text-base font-bold text-slate-900 dark:text-white">Staff & Employee Directory</h3>
              <span id="modal-staff-count-badge"
                class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#14213D] text-[#FCA311]">48 Total
                Staff</span>
            </div>
            <p class="text-xs text-slate-400">Live hotel staff roster, assigned shift stations, and real-time attendance
            </p>
          </div>
        </div>
        <button type="button"
          class="btn-close-modal w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 hover:text-slate-800 dark:text-slate-300 dark:hover:text-white flex items-center justify-center transition-colors text-sm font-semibold"
          title="Close">✕</button>
      </div>

      <!-- Staff Status Metrics Strip -->
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 flex-shrink-0">
        <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-100 dark:border-slate-800">
          <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-0.5">Total
            Headcount</span>
          <div id="modal-staff-stat-total" class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white">48
            Staff</div>
          <span class="text-[10px] text-slate-500 font-medium">6 Departments</span>
        </div>
        <div
          class="p-3 rounded-2xl bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-200/50 dark:border-emerald-800/40">
          <span
            class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400 block mb-0.5">Active
            On Duty</span>
          <div id="modal-staff-stat-onduty"
            class="text-lg sm:text-xl font-extrabold text-emerald-700 dark:text-emerald-400">42 Staff</div>
          <span class="text-[10px] text-emerald-600 font-semibold">● 87.5% Present</span>
        </div>
        <div
          class="p-3 rounded-2xl bg-amber-50/70 dark:bg-amber-950/30 border border-amber-200/50 dark:border-amber-800/40">
          <span
            class="text-[10px] font-bold uppercase tracking-wider text-amber-700 dark:text-amber-400 block mb-0.5">On
            Leave Today</span>
          <div id="modal-staff-stat-leave" class="text-lg sm:text-xl font-extrabold text-amber-700 dark:text-amber-400">
            6
            Staff</div>
          <span class="text-[10px] text-amber-600 font-semibold">● 12.5% On Leave</span>
        </div>
        <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-100 dark:border-slate-800">
          <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-0.5">Active Shifts</span>
          <div class="text-lg sm:text-xl font-extrabold text-[#14213D] dark:text-white">3 Rotations</div>
          <span class="text-[10px] text-slate-400 font-medium">Morning • Day • Evening</span>
        </div>
      </div>

      <!-- Filter & Search Controls -->
      <div class="flex flex-col gap-2.5 flex-shrink-0 pt-1">
        <div class="flex flex-wrap items-center gap-2">
          <!-- Status Tabs: All, On Duty, On Leave -->
          <div
            class="inline-flex rounded-xl border border-slate-200 dark:border-slate-700 p-0.5 bg-slate-100 dark:bg-slate-800 text-[11px] font-bold">
            <button type="button"
              class="tab-staff-status px-3 py-1 rounded-lg bg-[#14213D] text-white transition-all cursor-pointer"
              data-status="all">
              All (<span id="modal-staff-badge-all">48</span>)
            </button>
            <button type="button"
              class="tab-staff-status px-3 py-1 rounded-lg text-slate-600 dark:text-slate-300 hover:text-slate-900 transition-all cursor-pointer"
              data-status="onduty">
              ● On Duty (<span id="modal-staff-badge-onduty">42</span>)
            </button>
            <button type="button"
              class="tab-staff-status px-3 py-1 rounded-lg text-slate-600 dark:text-slate-300 hover:text-slate-900 transition-all cursor-pointer"
              data-status="leave">
              ● On Leave (<span id="modal-staff-badge-leave">6</span>)
            </button>
          </div>

          <!-- Department Filter -->
          <select id="modal-staff-filter-dept" class="Aurelia-input text-xs py-1.5 px-3 font-semibold">
            <option value="all">All Departments (6)</option>
            <option value="Front Office">Front Office (8)</option>
            <option value="Culinary & Kitchen">Culinary & Kitchen (12)</option>
            <option value="Food & Beverage">Food & Beverage (12)</option>
            <option value="Housekeeping">Housekeeping (10)</option>
            <option value="Engineering & Maintenance">Engineering & Maintenance (4)</option>
            <option value="Security & Operations">Security & Operations (2)</option>
          </select>
        </div>
        <!-- Search Input -->
        <div class="relative w-full">
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
            <svg style="display:none !important;" class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24"
              stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
            </svg>
          </div>
          <input type="text" id="modal-staff-search" class="Aurelia-input w-full text-xs pl-9 font-medium"
            placeholder="Search staff by name, role, department, EMP-ID...">
        </div>
      </div>

      <!-- Table Container (Scrollable) -->
      <div class="overflow-y-auto flex-1 rounded-2xl border border-slate-100 dark:border-slate-800 min-h-[220px]">
        <table class="w-full text-xs text-center">
          <thead
            class="sticky top-0 z-10 bg-slate-50 dark:bg-slate-800 text-slate-500 font-semibold text-[11px] border-b border-slate-200 dark:border-slate-700">
            <tr>
              <th class="py-2.5 px-3">Employee</th>
              <th class="py-2.5 px-3">Role & Department</th>
              <th class="py-2.5 px-3">Assigned Station</th>
              <th class="py-2.5 px-3">Shift Timing</th>
              <th class="py-2.5 px-3 text-center">Status</th>
              <th class="py-2.5 px-3">Contact</th>
            </tr>
          </thead>
          <tbody id="modal-staff-tbody" class="divide-y divide-slate-100 dark:divide-slate-800">
            <!-- Populated by main.js -->
          </tbody>
        </table>
        <div id="modal-staff-empty" class="p-8 text-center text-xs text-slate-400 hidden">
          No staff members found matching your search.
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between flex-shrink-0">
        <span id="modal-staff-footer-count" class="text-xs text-slate-400 font-medium">Showing 48 of 48 staff
          members</span>
        <button type="button" class="btn-close-modal btn-Aurelia-secondary text-xs py-2 px-5">Close</button>
      </div>

    </div>
  </div>

  <!-- ========================================================================= -->
  <!-- MODAL: USER PROFILE & PHOTO MANAGEMENT                                    -->
  <!-- ========================================================================= -->
  <div id="modal-user-profile"
    class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4">
    <div
      class="Aurelia-card max-w-lg w-full p-6 sm:p-7 space-y-4 shadow-2xl max-h-[92vh] flex flex-col rounded-3xl border border-slate-100 dark:border-slate-800">

      <!-- Modal Header -->
      <div
        class="flex items-center justify-between pb-3.5 border-b border-slate-100 dark:border-slate-800 flex-shrink-0">
        <div class="flex items-center space-x-3">
          <div
            class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#14213D] to-[#FCA311] flex items-center justify-center text-white shadow-md">
            <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
            </svg>
          </div>
          <div>
            <div class="flex items-center space-x-2">
              <h3 class="text-base font-bold text-slate-900 dark:text-white">User Profile & Account</h3>

            </div>
            <p class="text-xs text-slate-400">View and update your personal credentials, contact info, and profile photo
            </p>
          </div>
        </div>
        <button type="button"
          class="btn-close-modal w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 hover:text-slate-800 dark:text-slate-300 dark:hover:text-white flex items-center justify-center transition-colors text-sm font-semibold"
          title="Close">✕</button>
      </div>

      <!-- Avatar Photo Section -->
      <div
        class="p-4 rounded-2xl bg-slate-50/80 dark:bg-slate-800/40 border border-slate-100 dark:border-slate-800/60 flex flex-col sm:flex-row items-center gap-4 flex-shrink-0">
        <!-- Circular Avatar Container with Hover Glow -->
        <div class="relative group flex-shrink-0">
          <div id="modal-profile-avatar-preview"
            class="w-20 h-20 sm:w-22 sm:h-22 rounded-full bg-[#14213D] text-[#FCA311] font-extrabold text-2xl flex items-center justify-center shadow-md ring-4 ring-[#FCA311]/25 overflow-hidden relative">
            <span id="modal-profile-avatar-text">AL</span>
            <img id="modal-profile-avatar-img" src="" alt="Profile Photo" class="w-full h-full object-cover hidden">
          </div>
          <!-- Upload Floating Camera Button -->
          <button type="button" id="btn-trigger-avatar-file"
            class="absolute bottom-0 right-0 w-7 h-7 rounded-full bg-[#FCA311] text-[#14213D] flex items-center justify-center shadow-md hover:scale-110 transition-transform cursor-pointer"
            title="Upload photo">
            <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" />
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z" />
            </svg>
          </button>
        </div>

        <div class="flex-1 text-center sm:text-left space-y-1.5 min-w-0">
          <div>
            <h4 class="text-xs font-bold text-slate-900 dark:text-slate-100">Profile Photo</h4>
            <p class="text-[11px] text-slate-400">Upload your staff photo for receipts, kitchen orders, and staff
              directory</p>
          </div>
          <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 pt-0.5">
            <input type="file" id="input-profile-avatar-file" accept="image/png, image/jpeg, image/jpg, image/webp"
              class="hidden">
            <button type="button" id="btn-upload-photo"
              class="px-3 py-1.5 rounded-xl bg-[#14213D] hover:bg-[#1f325d] text-[#FCA311] text-[11px] font-bold flex items-center space-x-1.5 transition-all shadow-xs cursor-pointer">
              <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
              </svg>
              <span>Upload Photo</span>
            </button>
            <button type="button" id="btn-remove-photo"
              class="px-3 py-1.5 rounded-xl bg-slate-200/80 hover:bg-rose-100 text-slate-600 hover:text-rose-600 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-rose-950/40 dark:hover:text-rose-400 text-[11px] font-semibold flex items-center space-x-1.5 transition-all cursor-pointer">
              <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
              </svg>
              <span>Remove Photo</span>
            </button>
          </div>
          <p class="text-[10px] text-slate-400">Supported: JPG, PNG, WEBP (Max 4MB)</p>
        </div>
      </div>

      <!-- User Information Form Fields -->
      <form id="form-user-profile" class="space-y-3.5 overflow-y-auto flex-1 pr-1">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
          <!-- Full Name -->
          <div>
            <label
              class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Full
              Name *</label>
            <input type="text" id="input-profile-name" required
              class="Aurelia-input w-full text-xs font-semibold py-2 px-3" placeholder="e.g. Adaline Lively">
          </div>

          <!-- Email Address -->
          <div>
            <label
              class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Email
              Address *</label>
            <input type="email" id="input-profile-email" required class="Aurelia-input w-full text-xs py-2 px-3"
              placeholder="e.g. adalinea@gmail.com">
          </div>

          <!-- Phone Number -->
          <div>
            <label
              class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Phone
              Number</label>
            <input type="tel" id="input-profile-phone" class="Aurelia-input w-full text-xs py-2 px-3"
              placeholder="e.g. 9845011201" inputmode="numeric" pattern="[0-9]*" maxlength="10" data-numeric-only="digits" data-max-digits="10">
          </div>

          <!-- Employee ID -->
          <div>
            <label
              class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Employee
              ID</label>
            <input type="text" id="input-profile-empid"
              class="Aurelia-input w-full text-xs py-2 px-3 bg-slate-100/70 dark:bg-slate-800/60 text-slate-500 cursor-not-allowed font-mono"
              value="EMP-2026-01" readonly title="Employee ID is managed by hotel HR administration">
          </div>

          <!-- Role / Designation -->
          <div>
            <label
              class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Role
              /
              Designation</label>
            <select id="select-profile-role" class="Aurelia-input w-full text-xs font-medium py-2 px-3">
              <option value="Front Desk Supervisor">Front Desk Supervisor</option>
              <option value="Hotel Operations Manager">Hotel Operations Manager</option>
              <option value="Executive Chef / F&B Manager">Executive Chef / F&B Manager</option>
              <option value="Night Auditor & Cashier">Night Auditor & Cashier</option>
              <option value="General Manager">General Manager</option>
              <option value="Guest Relations Executive">Guest Relations Executive</option>
            </select>
          </div>

          <!-- Department -->
          <div>
            <label
              class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Department</label>
            <select id="select-profile-dept" class="Aurelia-input w-full text-xs font-medium py-2 px-3">
              <option value="Front Office">Front Office</option>
              <option value="Food & Beverage">Food & Beverage</option>
              <option value="Accounts & Billing">Accounts & Billing</option>
              <option value="Housekeeping & Operations">Housekeeping & Operations</option>
              <option value="Executive Administration">Executive Administration</option>
            </select>
          </div>
        </div>

        <!-- Shift & Station Info Strip -->
        <div
          class="p-3 rounded-xl bg-amber-50/70 dark:bg-amber-950/25 border border-amber-200/60 dark:border-amber-800/40 flex items-center justify-between text-xs">
          <div class="flex items-center space-x-2">
            <span class="font-bold text-slate-800 dark:text-slate-200 text-[11px]">Shift: Morning (07:00 - 15:30)</span>
          </div>
          <span class="text-[10px] text-amber-700 dark:text-amber-400 font-semibold">Station: Main Reception Desk
            01</span>
        </div>

        <!-- Modal Actions Footer -->
        <div
          class="pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between flex-shrink-0">
          <button type="button" id="btn-profile-signout"
            class="text-xs text-rose-600 hover:text-rose-700 dark:text-rose-400 dark:hover:text-rose-300 font-semibold flex items-center space-x-1.5 px-2.5 py-1.5 rounded-lg hover:bg-rose-50 dark:hover:bg-rose-950/40 transition-colors cursor-pointer">
            <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
            </svg>
            <span>Sign Out</span>
          </button>

          <div class="flex items-center space-x-2">
            <button type="button" class="btn-close-modal btn-Aurelia-secondary text-xs py-2 px-4">Cancel</button>
            <button type="submit" id="btn-save-profile"
              class="btn-Aurelia-primary text-xs py-2 px-5 flex items-center space-x-1.5 shadow-md">
              <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
              </svg>
              <span>Save Changes</span>
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- ========================================================================= -->
  <?php if (!in_array($activeNav ?? '', ['all-department', 'add-department'], true)): ?>
  <!-- DEPARTMENT OVERVIEW & ADD DEPARTMENT MODALS -->
  <div id="modal-all-departments"
    class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4">
    <div
      class="Aurelia-card max-w-5xl w-full p-5 sm:p-6 space-y-4 shadow-2xl max-h-[92vh] flex flex-col rounded-3xl border border-slate-100 dark:border-slate-800">

      <!-- Modal Header -->
      <div
        class="flex items-center justify-between pb-3.5 border-b border-slate-100 dark:border-slate-800 flex-shrink-0">
        <div class="flex items-center space-x-3">
          <div
            class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#14213D] to-[#FCA311] flex items-center justify-center text-white shadow-md">
            <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
            </svg>
          </div>
          <div>
            <div class="flex items-center space-x-2">
              <h3 class="text-base font-bold text-slate-900 dark:text-white">Hotel Departments</h3>
              <span id="modal-dept-count-badge"
                class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#14213D] text-[#FCA311]">6
                Departments</span>
            </div>
            <p class="text-xs text-slate-400">Operational wings, departmental hierarchy, staff allocations & shift
              management</p>
          </div>
        </div>
        <div class="flex items-center space-x-2">
          <button type="button" id="btn-open-add-dept-from-list"
            class="btn-Aurelia-primary text-xs py-1.5 px-3 flex items-center space-x-1.5 shadow-sm">
            <span>+</span>
            <span>Add Department</span>
          </button>
          <button type="button"
            class="btn-close-modal w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 hover:text-slate-800 dark:text-slate-300 dark:hover:text-white flex items-center justify-center transition-colors text-sm font-semibold"
            title="Close">✕</button>
        </div>
      </div>

      <!-- Department Metrics Strip -->
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 flex-shrink-0">
        <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-100 dark:border-slate-800">
          <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-0.5">Total
            Departments</span>
          <div id="stat-dept-count" class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white">6 Wings
          </div>
          <span class="text-[10px] text-emerald-600 font-semibold">● 100% Active</span>
        </div>
        <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-100 dark:border-slate-800">
          <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-0.5">Total Assigned
            Staff</span>
          <div id="stat-dept-staff" class="text-lg sm:text-xl font-extrabold text-[#14213D] dark:text-white">48 Staff
          </div>
          <span class="text-[10px] text-slate-400 font-medium">8.0 avg / dept</span>
        </div>
        <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-100 dark:border-slate-800">
          <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-0.5">24/7 Coverage</span>
          <div class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white">3 Units</div>
          <span class="text-[10px] text-amber-600 font-medium">Front Desk • Security • Maint</span>
        </div>
        <div
          class="p-3 rounded-2xl bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-200/50 dark:border-emerald-800/40">
          <span
            class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400 block mb-0.5">Service
            Status</span>
          <div class="text-lg sm:text-xl font-extrabold text-emerald-700 dark:text-emerald-400">All Normal</div>
          <span class="text-[10px] text-emerald-600 font-semibold">● Zero service bottlenecks</span>
        </div>
      </div>

      <!-- Search & Filters -->
      <div class="flex items-center justify-between gap-3 flex-shrink-0">
        <div class="relative flex-1">
          <input type="text" id="modal-dept-search" class="Aurelia-input w-full text-xs pl-9 font-medium"
            placeholder="Search department by title, code, head of department or floor...">
          <svg style="display:none !important;" class="w-4 h-4 stroke-current text-slate-400 absolute left-3 top-2.5"
            fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
          </svg>
        </div>
      </div>

      <!-- Department Grid (Scrollable) -->
      <div class="overflow-y-auto flex-1 rounded-2xl border border-slate-100 dark:border-slate-800 min-h-[260px] p-2">
        <div id="modal-dept-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
          <!-- Populated by main.js -->
        </div>
        <div id="modal-dept-empty" class="p-8 text-center text-xs text-slate-400 hidden">
          No departments found matching your search.
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between flex-shrink-0">
        <span id="modal-dept-footer-count" class="text-xs text-slate-400 font-medium">Showing 6 of 6 departments</span>
        <button type="button" class="btn-close-modal btn-Aurelia-secondary text-xs py-2 px-5">Close</button>
      </div>

    </div>
  </div>

  <!-- ========================================================================= -->
  <!-- MODAL: ADD NEW DEPARTMENT                                                 -->
  <!-- ========================================================================= -->
  <div id="modal-add-department"
    class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4">
    <div
      class="Aurelia-card max-w-lg w-full p-6 sm:p-7 space-y-4 shadow-2xl max-h-[92vh] flex flex-col rounded-3xl border border-slate-100 dark:border-slate-800">

      <!-- Modal Header -->
      <div
        class="flex items-center justify-between pb-3.5 border-b border-slate-100 dark:border-slate-800 flex-shrink-0">
        <div class="flex items-center space-x-3">
          <div
            class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#14213D] to-[#FCA311] flex items-center justify-center text-white shadow-md">
            <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
          </div>
          <div>
            <h3 class="text-base font-bold text-slate-900 dark:text-white">Create New Department</h3>
            <p class="text-xs text-slate-400">Configure a hotel division, operational station and leadership</p>
          </div>
        </div>
        <button type="button"
          class="btn-close-modal w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 hover:text-slate-800 dark:text-slate-300 dark:hover:text-white flex items-center justify-center transition-colors text-sm font-semibold"
          title="Close">✕</button>
      </div>

      <!-- Form Body -->
      <form id="form-add-department" class="space-y-3.5 overflow-y-auto flex-1 pr-1">
        <div>
          <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
            Department Name <span class="text-rose-500">*</span>
          </label>
          <input type="text" id="input-dept-name" required class="Aurelia-input w-full text-xs font-semibold py-2 px-3"
            placeholder="e.g. Spa & Wellness Center">
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
              Department Code <span class="text-rose-500">*</span>
            </label>
            <input type="text" id="input-dept-code" required
              class="Aurelia-input w-full text-xs font-semibold py-2 px-3 uppercase" placeholder="e.g. DEPT-SPA">
          </div>
          <div>
            <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
              Floor / Station Location
            </label>
            <input type="text" id="input-dept-location" class="Aurelia-input w-full text-xs font-semibold py-2 px-3"
              placeholder="e.g. 4th Floor Wing B">
          </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
              Head of Department
            </label>
            <input type="text" id="input-dept-head" class="Aurelia-input w-full text-xs font-semibold py-2 px-3"
              placeholder="e.g. Ananya Sen">
          </div>
          <div>
            <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
              Staff Quota
            </label>
            <input type="number" id="input-dept-quota" min="1" max="100" value="6"
              class="Aurelia-input w-full text-xs font-semibold py-2 px-3" inputmode="numeric" pattern="[0-9]*" data-numeric-only="digits">
          </div>
        </div>

        <div>
          <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
            Shift Schedule
          </label>
          <select id="select-dept-shift" class="Aurelia-input w-full text-xs font-semibold py-2 px-3">
            <option value="24/7 Continuous (3 Shifts)">24/7 Continuous (3 Shifts)</option>
            <option value="Morning & Evening (2 Shifts)" selected>Morning & Evening (2 Shifts)</option>
            <option value="General Daytime (9:00 AM - 6:00 PM)">General Daytime (9:00 AM - 6:00 PM)</option>
            <option value="Night Shift (10:00 PM - 6:00 AM)">Night Shift (10:00 PM - 6:00 AM)</option>
          </select>
        </div>

        <div>
          <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
            Department Scope / Description
          </label>
          <textarea id="input-dept-desc" rows="2" class="Aurelia-input w-full text-xs font-medium py-2 px-3 resize-none"
            placeholder="Operational scope, service responsibilities, and hotel workflow integration..."></textarea>
        </div>

        <!-- Form Actions -->
        <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end space-x-2.5">
          <button type="button" class="btn-close-modal btn-Aurelia-secondary text-xs py-2 px-4">Cancel</button>
          <button type="submit" class="btn-Aurelia-primary text-xs py-2 px-5 font-bold shadow-md">
            Save Department
          </button>
        </div>
      </form>

    </div>
  </div>
<?php endif; ?>
<!-- MODAL: ALL CONNECTED DEVICES & LOGIN ACTIVITY                             -->
  <!-- ========================================================================= -->
  <div id="modal-all-devices"
    class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4">
    <div
      class="Aurelia-card max-w-5xl w-full p-5 sm:p-6 space-y-4 shadow-2xl max-h-[92vh] flex flex-col rounded-3xl border border-slate-100 dark:border-slate-800">

      <!-- Modal Header -->
      <div
        class="flex items-center justify-between pb-3.5 border-b border-slate-100 dark:border-slate-800 flex-shrink-0">
        <div class="flex items-center space-x-3">
          <div
            class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#14213D] to-[#FCA311] flex items-center justify-center text-white shadow-md flex-shrink-0">
            <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
          </div>
          <div>
            <div class="flex items-center space-x-2">
              <h3 class="text-base font-bold text-slate-900 dark:text-white">All Connected Devices &amp; Login Activity
              </h3>
              <span id="modal-devices-count-badge"
                class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#14213D] text-[#FCA311] whitespace-nowrap">12
                Devices</span>
            </div>
            <p class="text-xs text-slate-400">Complete live registry of active terminals, tablets, mobile POS handhelds,
              and staff time spent</p>
          </div>
        </div>
        <button type="button"
          class="btn-close-modal w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 hover:text-slate-800 dark:text-slate-300 dark:hover:text-white flex items-center justify-center transition-colors text-sm font-semibold cursor-pointer flex-shrink-0"
          title="Close">✕</button>
      </div>

      <!-- Device Metrics Strip -->
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 flex-shrink-0">
        <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-100 dark:border-slate-800">
          <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-0.5">Total
            Terminals</span>
          <div id="modal-devices-stat-total" class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white">12
            Devices</div>
          <span class="text-[10px] text-slate-500 font-medium">Hotel Network</span>
        </div>
        <div
          class="p-3 rounded-2xl bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-200/50 dark:border-emerald-800/40">
          <span
            class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400 block mb-0.5">Live
            Online</span>
          <div id="modal-devices-stat-live"
            class="text-lg sm:text-xl font-extrabold text-emerald-700 dark:text-emerald-400">6 Active</div>
          <span class="text-[10px] text-emerald-600 font-semibold">● Real-time Tracking</span>
        </div>
        <div
          class="p-3 rounded-2xl bg-blue-50/70 dark:bg-blue-950/30 border border-blue-200/50 dark:border-blue-800/40">
          <span
            class="text-[10px] font-bold uppercase tracking-wider text-blue-700 dark:text-blue-400 block mb-0.5">Desktop
            / PC</span>
          <div id="modal-devices-stat-desktop"
            class="text-lg sm:text-xl font-extrabold text-blue-700 dark:text-blue-400">5 Stations</div>
          <span class="text-[10px] text-blue-600 dark:text-blue-400 font-semibold">Front Desk &amp; Office</span>
        </div>
        <div
          class="p-3 rounded-2xl bg-amber-50/70 dark:bg-amber-950/30 border border-amber-200/50 dark:border-amber-800/40">
          <span
            class="text-[10px] font-bold uppercase tracking-wider text-amber-700 dark:text-amber-400 block mb-0.5">Tablets
            &amp; Mobile</span>
          <div id="modal-devices-stat-portable"
            class="text-lg sm:text-xl font-extrabold text-amber-700 dark:text-amber-400">7 Devices</div>
          <span class="text-[10px] text-amber-600 font-semibold">iPads &amp; Handheld POS</span>
        </div>
      </div>

      <!-- Search & Filter Controls -->
      <div class="flex flex-col gap-2.5 flex-shrink-0 pt-1">
        <div class="flex flex-wrap items-center gap-2">
          <div
            class="inline-flex rounded-xl border border-slate-200 dark:border-slate-700 p-0.5 bg-slate-100 dark:bg-slate-800 text-[11px] font-bold">
            <button type="button"
              class="tab-device-filter px-3 py-1 rounded-lg bg-[#14213D] text-white transition-all cursor-pointer"
              data-type="all">
              All (<span id="modal-devices-badge-all">12</span>)
            </button>
            <button type="button"
              class="tab-device-filter px-3 py-1 rounded-lg text-slate-600 dark:text-slate-300 hover:text-slate-900 transition-all cursor-pointer"
              data-type="desktop">
              Desktop (<span id="modal-devices-badge-desktop">5</span>)
            </button>
            <button type="button"
              class="tab-device-filter px-3 py-1 rounded-lg text-slate-600 dark:text-slate-300 hover:text-slate-900 transition-all cursor-pointer"
              data-type="tablet">
              Tablet (<span id="modal-devices-badge-tablet">4</span>)
            </button>
            <button type="button"
              class="tab-device-filter px-3 py-1 rounded-lg text-slate-600 dark:text-slate-300 hover:text-slate-900 transition-all cursor-pointer"
              data-type="mobile">
              Mobile (<span id="modal-devices-badge-mobile">3</span>)
            </button>
          </div>
        </div>
        <div class="relative w-full">
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
            <svg style="display:none !important;" class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24"
              stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
            </svg>
          </div>
          <input type="text" id="modal-devices-search" class="Aurelia-input w-full text-xs pl-9 font-medium"
            placeholder="Search by employee, EMP ID, device name, terminal ID...">
        </div>
      </div>

      <!-- Table Container (Scrollable) -->
      <div class="overflow-y-auto flex-1 rounded-2xl border border-slate-100 dark:border-slate-800 min-h-[240px]">
        <table class="w-full text-xs text-center">
          <thead
            class="sticky top-0 z-10 bg-slate-50 dark:bg-slate-800 text-slate-500 font-semibold text-[11px] border-b border-slate-200 dark:border-slate-700">
            <tr>
              <th class="py-2.5 px-3 uppercase whitespace-nowrap">Terminal</th>
              <th class="py-2.5 px-3 uppercase whitespace-nowrap">EMP ID</th>
              <th class="py-2.5 px-3 uppercase whitespace-nowrap">Employee</th>
              <th class="py-2.5 px-3 uppercase whitespace-nowrap">Login Details</th>
              <th class="py-2.5 px-3 uppercase whitespace-nowrap">Device &amp; OS</th>
              <th class="py-2.5 px-3 uppercase whitespace-nowrap">Time Spent</th>
              <th class="py-2.5 px-3 uppercase text-center whitespace-nowrap">Status</th>
            </tr>
          </thead>
          <tbody id="modal-devices-tbody" class="divide-y divide-slate-100 dark:divide-slate-800">
            <!-- Populated dynamically by main.js -->
          </tbody>
        </table>
        <div id="modal-devices-empty" class="p-8 text-center text-xs text-slate-400 hidden">
          No devices found matching your search or filter.
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between flex-shrink-0">
        <span id="modal-devices-footer-count" class="text-xs text-slate-400 font-medium">Showing 12 of 12 devices</span>
        <button type="button"
          class="btn-close-modal btn-Aurelia-secondary text-xs py-2 px-5 cursor-pointer">Close</button>
      </div>

    </div>
  </div>

  <!-- REUSABLE RESET DATA MODAL -->
  <div id="modal-reset-data"
    class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="Aurelia-card max-w-sm w-full p-6 space-y-4 shadow-2xl">
      <div class="flex items-center justify-between pb-2 border-b border-slate-100 dark:border-slate-800">
        <h3 class="text-base font-bold text-slate-900 dark:text-white">Reset Sample Data</h3>
        <button type="button"
          class="btn-close-modal w-7 h-7 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 hover:text-slate-800 dark:text-slate-300 dark:hover:text-white flex items-center justify-center transition-colors text-xs font-semibold"
          title="Close">✕</button>
      </div>
      <p class="text-xs text-slate-500">This will clear localStorage and repopulate the standard hotel menu, sample
        bills, active orders, and customer records for October 2026. Continue?</p>
      <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end space-x-2">
        <button type="button" class="btn-close-modal btn-Aurelia-secondary text-xs py-2 px-4">Cancel</button>
        <button type="button" id="btn-confirm-reset-action" class="btn-Aurelia-primary text-xs py-2 px-4">Yes, Reset
          Data</button>
      </div>
    </div>
  </div>

  <!-- REUSABLE LOGOUT CONFIRMATION MODAL -->
  <div id="modal-logout-confirm"
    class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div id="modal-logout-backdrop" class="fixed inset-0"></div>
    <div class="relative bg-white rounded-2xl border border-[#E2E8F0] max-w-sm w-full p-6 space-y-4 shadow-xl z-10">
      <div class="flex items-center space-x-3">
        <div
          class="w-10 h-10 rounded-full bg-rose-50 border border-rose-100 flex items-center justify-center text-rose-600 flex-shrink-0">
          <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
          </svg>
        </div>
        <div>
          <h3 class="text-sm font-bold text-slate-900">Sign Out of Aurelia</h3>
          <p class="text-xs text-slate-500">End active POS session</p>
        </div>
      </div>
      <p class="text-xs text-slate-600 leading-relaxed">
        Are you sure you want to log out? Any unsaved edits will be saved locally, and you will need to sign in again to
        access the dashboard.
      </p>
      <div class="pt-3 border-t border-slate-100 flex items-center justify-end space-x-2.5">
        <button type="button" id="btn-cancel-logout"
          class="px-4 py-2 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">
          Cancel
        </button>
        <button type="button" id="btn-confirm-logout"
          class="px-4 py-2 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 rounded-xl transition-colors shadow-sm">
          Yes, Sign Out
        </button>
      </div>
    </div>
  </div>

  <!-- TOAST NOTIFICATIONS -->
  <div id="toast-container" class="fixed bottom-5 right-5 z-50 space-y-2 pointer-events-none"></div>

  <!-- PRINT INVOICE AREA -->
  <div id="print-invoice-area" class="hidden"></div>

    <!-- Authentication Controller -->
  <script src="<?php echo $basePath; ?>auth.js?v=20261128_11"></script>
  <!-- Main JavaScript Logic -->
  <script src="<?php echo $basePath; ?>main.js?v=20261128_28"></script>
<?php if (!empty($pageScripts)) echo $pageScripts . "\n"; ?>
</body>

</html>