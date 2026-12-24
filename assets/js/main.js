// =========================================================================
// ZERO-FOUC THEME INITIALIZER (Runs immediately before DOM ready)
// =========================================================================
(function () {
  try {
    const raw = localStorage.getItem('aurelia_theme_settings');
    if (raw) {
      const theme = JSON.parse(raw);
      const ALLOWED_THEME_COLORS = ['#0284C7', '#FFFFFF', '#130481', '#494D5F', '#FCA311'];
      const sidebarBg = (theme.sidebarBg && ALLOWED_THEME_COLORS.includes(theme.sidebarBg.toUpperCase())) ? theme.sidebarBg.toUpperCase() : '#494D5F';
      const cardBorder = (theme.cardBorder && ALLOWED_THEME_COLORS.includes(theme.cardBorder.toUpperCase())) ? theme.cardBorder.toUpperCase() : '#FCA311';
      const isDefaultBorder = !theme.cardBorder || theme.cardBorder.includes('rgba');
      const rimBgValue = isDefaultBorder
        ? 'linear-gradient(135deg, rgba(255, 255, 255, 1) 0%, rgba(255, 255, 255, 0.5) 30%, rgba(255, 255, 255, 0.1) 65%, rgba(255, 255, 255, 0.75) 100%)'
        : cardBorder;
      const btnBg = isDefaultBorder ? '#FCA311' : cardBorder;
      let r = 252, g = 163, b = 17;
      if (btnBg.startsWith('#') && btnBg.length === 7) {
        r = parseInt(btnBg.slice(1, 3), 16) || 0;
        g = parseInt(btnBg.slice(3, 5), 16) || 0;
        b = parseInt(btnBg.slice(5, 7), 16) || 0;
      }
      const isLight = ((0.2126 * r + 0.7152 * g + 0.0722 * b) > 165);
      const btnText = isLight ? '#000000' : '#FFFFFF';
      const btnBorder = isLight ? 'rgba(0, 0, 0, 0.15)' : 'rgba(255, 255, 255, 0.25)';

      let sr = 73, sg = 77, sb_b = 95;
      if (sidebarBg.startsWith('#') && sidebarBg.length === 7) {
        sr = parseInt(sidebarBg.slice(1, 3), 16) || 0;
        sg = parseInt(sidebarBg.slice(3, 5), 16) || 0;
        sb_b = parseInt(sidebarBg.slice(5, 7), 16) || 0;
      }
      const sbIsLight = ((0.2126 * sr + 0.7152 * sg + 0.0722 * sb_b) > 165);
      const sbIsAmber = (sidebarBg === '#FCA311' || (sr > 200 && sg > 130 && sb_b < 80));
      document.documentElement.classList.toggle('aurelia-sidebar-light', sbIsLight);
      document.documentElement.classList.toggle('aurelia-sidebar-amber', sbIsAmber);

      let $style = $('#aurelia-dynamic-theme-override');
      if (!$style.length) {
        $style = $('<style>', { id: 'aurelia-dynamic-theme-override' }).appendTo('head');
      }
      const style = $style[0];
      style.textContent = `
        :root {
          --aurelia-sidebar-bg: ${sidebarBg} !important;
          --aurelia-card-border: ${cardBorder} !important;
          --aurelia-card-border-hover: ${cardBorder} !important;
          --aurelia-card-rim-bg: ${rimBgValue} !important;
          --aurelia-btn-primary-bg: ${btnBg} !important;
          --aurelia-btn-primary-text: ${btnText} !important;
        }
        #app-sidebar,
        #mobile-user-menu-drawer,
        #mobile-drawer,
        .mobile-sidebar-drawer,
        #app-mobile-header,
        #btn-sidebar-collapse,
        #app-sidebar.is-collapsed #btn-sidebar-collapse {
          background: ${sidebarBg} !important;
          background-color: ${sidebarBg} !important;
        }
        #btn-sidebar-collapse,
        #btn-sidebar-collapse svg,
        #app-sidebar.is-collapsed #btn-sidebar-collapse,
        #app-sidebar.is-collapsed #btn-sidebar-collapse svg {
          color: ${sbIsLight ? '#000000' : '#FFFFFF'} !important;
          stroke: ${sbIsLight ? '#000000' : '#FFFFFF'} !important;
        }
        #btn-sidebar-collapse:hover svg,
        #btn-sidebar-collapse:hover svg path,
        #app-sidebar.is-collapsed #btn-sidebar-collapse:hover svg,
        #app-sidebar.is-collapsed #btn-sidebar-collapse:hover svg path {
          color: ${sbIsLight ? '#000000' : '#FFFFFF'} !important;
          stroke: ${sbIsLight ? '#000000' : '#FFFFFF'} !important;
        }
        #btn-sidebar-collapse:hover,
        #app-sidebar.is-collapsed #btn-sidebar-collapse:hover {
          filter: brightness(1.15);
        }
        ${isDefaultBorder ? `
        .Aurelia-card,
        .aurelia-card,
        .finset-card,
        .spatial-card,
        #section-dashboard .Aurelia-card,
        #main-app-content .Aurelia-card,
        .glass-money-flow {
          border: 0.1px solid rgba(255, 255, 255, 0.82) !important;
          outline: 0px !important;
          outline-width: 0px !important;
          overflow: hidden !important;
          border-radius: 28px !important;
          clip-path: inset(0 round 28px) !important;
          -webkit-clip-path: inset(0 round 28px) !important;
          backdrop-filter: none !important;
          -webkit-backdrop-filter: none !important;
        }
        .Aurelia-card::before,
        .aurelia-card::before,
        .finset-card::before,
        .spatial-card::before,
        #section-dashboard .Aurelia-card::before,
        #main-app-content .Aurelia-card::before,
        .glass-money-flow::before {
          background: ${rimBgValue} !important;
          border-radius: inherit !important;
          overflow: hidden !important;
        }
        ` : `
        .Aurelia-card,
        .aurelia-card,
        .finset-card,
        .spatial-card,
        #section-dashboard .Aurelia-card,
        #main-app-content .Aurelia-card,
        .glass-money-flow {
          border: 0.1px solid ${cardBorder} !important;
          border-color: ${cardBorder} !important;
          outline: 0px !important;
          outline-width: 0px !important;
          outline-color: transparent !important;
          overflow: hidden !important;
          border-radius: 28px !important;
          clip-path: inset(0 round 28px) !important;
          -webkit-clip-path: inset(0 round 28px) !important;
          backdrop-filter: none !important;
          -webkit-backdrop-filter: none !important;
        }
        .Aurelia-card:hover,
        .aurelia-card:hover,
        .finset-card:hover,
        .spatial-card:hover,
        #section-dashboard .Aurelia-card:hover,
        #main-app-content .Aurelia-card:hover,
        .glass-money-flow:hover {
          border: 0.1px solid ${cardBorder} !important;
          border-color: ${cardBorder} !important;
          outline: 0px !important;
          outline-width: 0px !important;
          outline-color: transparent !important;
          overflow: hidden !important;
          border-radius: 28px !important;
          clip-path: inset(0 round 28px) !important;
          -webkit-clip-path: inset(0 round 28px) !important;
          backdrop-filter: none !important;
          -webkit-backdrop-filter: none !important;
        }
        .Aurelia-card::before,
        .aurelia-card::before,
        .finset-card::before,
        .spatial-card::before,
        #section-dashboard .Aurelia-card::before,
        #main-app-content .Aurelia-card::before,
        .glass-money-flow::before {
          display: none !important;
          content: none !important;
        }
        `}
        .btn-Aurelia-primary,
        .btn-aurelia-primary,
        .btn-finset-primary,
        .btn-view-order-items,
        .btn-order-to-bill,
        .quick-nav-bill,
        #btn-theme-save,
        #btn-save-profile,
        #btn-confirm-reset-action,
        button.btn-finset-primary,
        button.btn-Aurelia-primary {
          background: ${btnBg} !important;
          background-color: ${btnBg} !important;
          color: ${btnText} !important;
          border-color: ${btnBorder} !important;
          box-shadow: none !important;
        }
        .btn-Aurelia-primary *,
        .btn-aurelia-primary *,
        .btn-finset-primary *,
        .btn-view-order-items *,
        .btn-order-to-bill *,
        .quick-nav-bill * {
          color: ${btnText} !important;
        }
        .btn-Aurelia-primary:hover,
        .btn-aurelia-primary:hover,
        .btn-finset-primary:hover,
        .btn-view-order-items:hover,
        .btn-order-to-bill:hover,
        .quick-nav-bill:hover,
        #btn-theme-save:hover {
          filter: brightness(0.92) !important;
          color: ${btnText} !important;
          box-shadow: none !important;
        }
        .btn-Aurelia-primary:active,
        .btn-aurelia-primary:active,
        .quick-nav-bill:active {
          box-shadow: none !important;
        }
      `;
    }
  } catch (e) { }
})();

// =========================================================================
// CENTRALIZED NOTIFICATION ENGINE (Dynamic Real-Time Event Bus & Store)
// =========================================================================
(function (global) {
  const NOTIF_STORAGE_KEY = 'aurelia_notifications_v1';
  const MAX_NOTIFICATIONS = 200;
  const VALID_CATEGORIES = ['Orders', 'Leave Requests', 'Billing & Payments', 'Customers', 'Menu', 'System'];

  const DEFAULT_INITIAL_NOTIFICATIONS = [
    {
      id: 'notif-init-1',
      title: 'New Table Order Placed',
      description: 'Table 2 placed Order #ORD-0089 with 2x Paneer Tikka Angara, Garlic Naan & Fresh Lime Soda.',
      category: 'Orders',
      module: 'Order Queue',
      recordId: 'ORD-0089',
      actionLabel: 'View Order',
      actionUrl: 'order.php',
      timestamp: new Date(Date.now() - 15 * 60 * 1000).toISOString(),
      read: false,
      important: true,
      dedupeKey: 'init-order-ord-0089'
    },
    {
      id: 'notif-init-2',
      title: 'Invoice Payment Received',
      description: 'Invoice #INV-2026-0141 paid ₹1,428.00 via UPI by Piyush Barua for Suite 402.',
      category: 'Billing & Payments',
      module: 'Billing & POS',
      recordId: 'INV-2026-0141',
      actionLabel: 'View Bill',
      actionUrl: 'billing-management/billing-details.php?bill=INV-2026-0141',
      timestamp: new Date(Date.now() - 48 * 60 * 1000).toISOString(),
      read: false,
      important: false,
      dedupeKey: 'init-bill-inv-2026-0141'
    },
    {
      id: 'notif-init-3',
      title: 'Diwali Leave Request',
      description: 'Ananya Sen (Front Desk Supervisor) requested 3 days Casual Leave for Diwali week.',
      category: 'Leave Requests',
      module: 'Leave Management',
      recordId: 'EMP-2026-01',
      actionLabel: 'Review Request',
      actionUrl: 'human-resources/leave-request.php',
      timestamp: new Date(Date.now() - 26 * 3600 * 1000).toISOString(),
      read: false,
      important: true,
      dedupeKey: 'init-leave-emp-2026-01'
    },
    {
      id: 'notif-init-4',
      title: 'VIP Guest Checked-In',
      description: 'Guest Piyush Barua registered in Luxury Suite 402. Loyalty Tier: Platinum Member.',
      category: 'Customers',
      module: 'Customer Registry',
      recordId: 'CUST-002',
      actionLabel: 'View Profile',
      actionUrl: 'customer.php',
      timestamp: new Date(Date.now() - 3 * 24 * 3600 * 1000).toISOString(),
      read: true,
      important: false,
      dedupeKey: 'init-cust-cust-002'
    },
    {
      id: 'notif-init-5',
      title: 'Bar Stock Alert',
      description: 'Fresh Lime Soda & Masala Chai inventory is below 10-unit minimum at Bar counter.',
      category: 'Menu',
      module: 'Menu Catalog',
      recordId: 'ITEM-25',
      actionLabel: 'Manage Menu',
      actionUrl: 'menu.php',
      timestamp: new Date(Date.now() - 5 * 24 * 3600 * 1000).toISOString(),
      read: true,
      important: false,
      dedupeKey: 'init-menu-item-25'
    },
    {
      id: 'notif-init-6',
      title: 'October 2026 Salary Disbursed',
      description: 'Staff payroll statements & statutory EPF allowances finalized for Front Office audit.',
      category: 'System',
      module: 'Human Resources',
      recordId: 'PAY-2026-10',
      actionLabel: 'View Payslips',
      actionUrl: 'human-resources/pay-slip.php',
      timestamp: new Date(Date.now() - 14 * 24 * 3600 * 1000).toISOString(),
      read: true,
      important: false,
      dedupeKey: 'init-system-payroll'
    }
  ];

  function escapeNotifHtml(str) {
    return String(str == null ? '' : str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function getCategoryStyle(category) {
    const map = {
      'Orders': {
        badgeCls: 'bg-sky-100 text-sky-800 dark:bg-sky-900/50 dark:text-sky-300',
        iconBg: 'bg-sky-500/15 text-sky-600 dark:text-sky-400 border-sky-500/25',
        svg: '<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z" />'
      },
      'Leave Requests': {
        badgeCls: 'bg-purple-100 text-purple-800 dark:bg-purple-900/50 dark:text-purple-300',
        iconBg: 'bg-purple-500/15 text-purple-600 dark:text-purple-400 border-purple-500/25',
        svg: '<path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />'
      },
      'Billing & Payments': {
        badgeCls: 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300',
        iconBg: 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border-emerald-500/25',
        svg: '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />'
      },
      'Customers': {
        badgeCls: 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300',
        iconBg: 'bg-amber-500/15 text-amber-600 dark:text-amber-400 border-amber-500/25',
        svg: '<path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />'
      },
      'Menu': {
        badgeCls: 'bg-orange-100 text-orange-800 dark:bg-orange-900/50 dark:text-orange-300',
        iconBg: 'bg-orange-500/15 text-orange-600 dark:text-orange-400 border-orange-500/25',
        svg: '<path stroke-linecap="round" stroke-linejoin="round" d="M12 8.25v-1.5m0 1.5c-1.355 0-2.697.056-4.024.166C6.845 8.51 6 9.473 6 10.608v2.513m6-4.87c1.355 0 2.697.055 4.024.165C17.155 8.51 18 9.473 18 10.608v2.513m-3-4.87v-1.5m-6 1.5v-1.5m12 9.75l-1.5.75a3.354 3.354 0 01-3 0 3.354 3.354 0 00-3 0 3.354 3.354 0 01-3 0 3.354 3.354 0 00-3 0 3.354 3.354 0 01-3 0L3 16.5m15-3.38a48.474 48.474 0 00-6-.37c-2.032 0-4.034.125-6 .37m12 0c.39.049.777.102 1.163.16 1.07.16 1.837 1.094 1.837 2.175v5.17c0 .62-.504 1.124-1.125 1.124H4.125A1.125 1.125 0 013 20.625v-5.17c0-1.08.768-2.014 1.837-2.174A47.78 47.78 0 016 13.12M12.265 3.11a.375.375 0 11-.53 0L12 2.845l.265.265zm-3 0a.375.375 0 11-.53 0L9 2.845l.265.265zm6 0a.375.375 0 11-.53 0L15 2.845l.265.265z" />'
      },
      'System': {
        badgeCls: 'bg-slate-200 text-slate-800 dark:bg-slate-700 dark:text-slate-200',
        iconBg: 'bg-slate-500/15 text-[#14213D] dark:text-slate-300 border-slate-500/25',
        svg: '<path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />'
      }
    };
    return map[category] || map['System'];
  }

  function formatNotifTime(iso) {
    const d = new Date(iso);
    if (isNaN(d.getTime())) return { rel: 'Just now', full: '-' };
    const diffSec = Math.max(0, Math.floor((Date.now() - d.getTime()) / 1000));
    let rel = 'Just now';
    if (diffSec >= 86400) rel = `${Math.floor(diffSec / 86400)}d ago`;
    else if (diffSec >= 3600) rel = `${Math.floor(diffSec / 3600)}h ago`;
    else if (diffSec >= 60) rel = `${Math.floor(diffSec / 60)}m ago`;
    const full = d.toLocaleString('en-IN', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit', hour12: true });
    return { rel, full };
  }

  function resolveAppUrl(rootRelPath) {
    if (!rootRelPath) return '#';
    if (/^https?:\/\//i.test(rootRelPath)) return rootRelPath;
    const clean = String(rootRelPath).replace(/^\/+/, '');
    const p = (global.location && global.location.pathname) ? global.location.pathname : '';
    const isSub = p.includes('/department') || p.includes('/human-resources') || p.includes('/billing-management');
    return isSub ? '../' + clean : clean;
  }

  function readStore() {
    try {
      const raw = global.localStorage.getItem(NOTIF_STORAGE_KEY);
      if (!raw || global.localStorage.getItem('aurelia_notif_seed_v4') !== 'true') {
        const currentItems = raw ? JSON.parse(raw) : [];
        if (!Array.isArray(currentItems) || currentItems.length === 0 || global.localStorage.getItem('aurelia_notif_seed_v4') !== 'true') {
          if (global.localStorage.getItem('aurelia_notif_cleared_by_user') !== 'true') {
            global.localStorage.setItem(NOTIF_STORAGE_KEY, JSON.stringify(DEFAULT_INITIAL_NOTIFICATIONS));
            global.localStorage.setItem('aurelia_notif_seed_v4', 'true');
            return { items: DEFAULT_INITIAL_NOTIFICATIONS.slice(), error: null };
          }
        }
      }
      const parsed = JSON.parse(raw);
      if (!Array.isArray(parsed)) return { items: [], error: 'Corrupted notification store format.' };
      const clean = parsed.filter(n => n && typeof n === 'object' && n.id && n.title);
      return { items: clean, error: null };
    } catch (err) {
      return { items: [], error: err && err.message ? err.message : 'Unable to read notifications from storage.' };
    }
  }

  function writeStore(items) {
    try {
      const safe = Array.isArray(items) ? items.slice(0, MAX_NOTIFICATIONS) : [];
      global.localStorage.setItem(NOTIF_STORAGE_KEY, JSON.stringify(safe));
      syncBadges();
      try {
        global.dispatchEvent(new CustomEvent('aurelia:notifications-updated', { detail: { count: safe.length } }));
      } catch (evErr) { }
      return true;
    } catch (err) {
      console.error('[AureliaNotifications] Failed saving notifications:', err);
      return false;
    }
  }

  function getUnreadCount() {
    const { items } = readStore();
    return items.filter(n => !n.read).length;
  }

  function syncBadges() {
    const $ = global.jQuery;
    if (!$) return;
    const unread = getUnreadCount();
    const label = unread > 99 ? '99+' : String(unread);
    const $desktopBtn = $('#btn-top-notifications');
    if ($desktopBtn.length) {
      const $badge = $desktopBtn.find('.bg-rose-500, #topbar-notification-badge').first();
      if ($badge.length) {
        $badge.attr('id', 'topbar-notification-badge')
          .text(label)
          .toggleClass('hidden', unread === 0)
          .css('display', unread === 0 ? 'none' : 'flex');
      }
      const p = (global.location && global.location.pathname) ? global.location.pathname.toLowerCase() : '';
      if (p.includes('notification')) {
        $desktopBtn.addClass('ring-2 ring-[#FCA311]');
      }
    }
    const $mobileBtn = $('#menu-item-notifications');
    if ($mobileBtn.length) {
      const $mBadge = $mobileBtn.find('#mobile-notification-badge, .bg-rose-500').first();
      if ($mBadge.length) {
        $mBadge.attr('id', 'mobile-notification-badge')
          .text(label)
          .toggleClass('hidden', unread === 0)
          .css('display', unread === 0 ? 'none' : 'flex');
      }
      $mobileBtn.find('#mobile-notification-subtitle')
        .text(unread === 0 ? 'No unread alerts' : `${unread} unread alert${unread === 1 ? '' : 's'}`);
      $mobileBtn.find('#mobile-notification-pill')
        .text(`${label} New`)
        .toggleClass('hidden', unread === 0)
        .css('display', unread === 0 ? 'none' : 'inline-flex');
    }
    const $dropdownPill = $('#dropdown-notif-badge-pill');
    if ($dropdownPill.length) {
      $dropdownPill
        .text(`${label} New`)
        .toggleClass('hidden', unread === 0)
        .css('display', unread === 0 ? 'none' : 'inline-flex');
    }
  }

  function getNotificationsApiUrl() {
    return resolveAppUrl('assets/api/notifications.php');
  }

  function syncNotificationApi(payload) {
    if (!global.jQuery || !payload) return;
    global.jQuery.ajax({
      url: getNotificationsApiUrl(),
      method: 'POST',
      dataType: 'json',
      data: payload
    }).fail(function (xhr) {
      console.warn('[AureliaNotifications] API sync failed:', xhr && xhr.status);
    });
  }

  function mapApiNotificationRow(row) {
    let tsIso = new Date().toISOString();
    if (row && row.created_at) {
      const parsedDate = new Date(String(row.created_at).replace(' ', 'T'));
      if (!Number.isNaN(parsedDate.getTime())) {
        tsIso = parsedDate.toISOString();
      }
    }
    const category = VALID_CATEGORIES.includes(row.category) ? row.category : 'System';
    return {
      id: String(row.notif_code || ('notif-' + row.id)),
      title: String(row.title || '').trim(),
      description: String(row.description || '').trim(),
      category,
      module: String(row.module || category).trim(),
      recordId: row.record_id ? String(row.record_id) : '',
      actionLabel: String(row.action_label || 'View Details').trim(),
      actionUrl: String(row.action_url || 'index.php#dashboard').replace(/^\.\.\//, ''),
      timestamp: tsIso,
      read: Number(row.is_read) === 1 || row.is_read === true,
      important: Number(row.is_important) === 1 || row.is_important === true,
      critical: false,
      dedupeKey: row.dedupe_key ? String(row.dedupe_key) : ''
    };
  }

  function loadNotificationsFromApi() {
    if (!global.jQuery) return;
    global.jQuery.ajax({
      url: getNotificationsApiUrl(),
      method: 'GET',
      dataType: 'json'
    }).done(function (res) {
      if (!res || !res.success || !Array.isArray(res.data)) return;
      const mapped = res.data
        .map(mapApiNotificationRow)
        .filter(n => n && n.id && n.title);
      try {
        global.localStorage.setItem('aurelia_notif_seed_v4', 'true');
        global.localStorage.setItem('aurelia_notif_cleared_by_user', mapped.length === 0 ? 'true' : 'false');
      } catch (e) { }
      writeStore(mapped);
    }).fail(function (xhr) {
      if (xhr && xhr.status === 401) return;
      console.warn('[AureliaNotifications] Failed to load from API:', xhr && xhr.status);
    });
  }

  function push(payload) {
    if (!payload || !payload.title || !payload.description) return null;
    const { items } = readStore();
    const now = Date.now();
    const category = VALID_CATEGORIES.includes(payload.category) ? payload.category : 'System';
    const recordId = payload.recordId ? String(payload.recordId) : '';
    const dedupeKey = payload.dedupeKey ? String(payload.dedupeKey) : `${category}::${payload.title}::${recordId}::${payload.description}`;

    // Prevent duplicate entries for the same rapid event
    const duplicate = items.find(n => {
      const ts = n.timestamp ? new Date(n.timestamp).getTime() : 0;
      return n.dedupeKey === dedupeKey && (now - ts) < 4000;
    });
    if (duplicate) return duplicate;

    const entry = {
      id: 'notif-' + now + '-' + Math.random().toString(36).slice(2, 6),
      title: String(payload.title).trim(),
      description: String(payload.description).trim(),
      category,
      module: String(payload.module || category).trim(),
      recordId,
      actionLabel: String(payload.actionLabel || 'View Details').trim(),
      actionUrl: String(payload.actionUrl || 'index.php#dashboard').replace(/^\.\.\//, ''),
      timestamp: new Date(now).toISOString(),
      read: false,
      important: Boolean(payload.important),
      critical: Boolean(payload.critical),
      dedupeKey
    };

    items.unshift(entry);
    try {
      global.localStorage.setItem('aurelia_notif_seed_v4', 'true');
      global.localStorage.setItem('aurelia_notif_cleared_by_user', 'false');
    } catch (e) { }
    writeStore(items);
    syncNotificationApi({
      action: 'create',
      notif_code: entry.id,
      title: entry.title,
      description: entry.description,
      category: entry.category,
      module: entry.module,
      record_id: entry.recordId,
      action_label: entry.actionLabel,
      action_url: entry.actionUrl,
      is_important: entry.important ? 1 : 0,
      is_read: entry.read ? 1 : 0,
      dedupe_key: entry.dedupeKey
    });
    return entry;
  }

  function markRead(id, isRead = true) {
    const { items } = readStore();
    const target = items.find(n => n.id === id);
    if (!target) return false;
    target.read = Boolean(isRead);
    const saved = writeStore(items);
    syncNotificationApi({
      action: 'mark_read',
      notif_code: id,
      is_read: target.read ? 1 : 0
    });
    return saved;
  }

  function toggleImportant(id, forceVal) {
    const { items } = readStore();
    const target = items.find(n => n.id === id);
    if (!target) return false;
    target.important = (typeof forceVal === 'boolean') ? forceVal : !target.important;
    if (!target.important) target.critical = false;
    const saved = writeStore(items);
    syncNotificationApi({
      action: 'toggle_important',
      notif_code: id,
      is_important: target.important ? 1 : 0
    });
    return saved;
  }

  function remove(id) {
    const { items } = readStore();
    const filtered = items.filter(n => n.id !== id);
    const saved = writeStore(filtered);
    syncNotificationApi({
      action: 'delete',
      notif_code: id
    });
    return saved;
  }

  function markAllRead() {
    const { items } = readStore();
    if (!items.length) return true;
    items.forEach(n => { n.read = true; });
    const saved = writeStore(items);
    syncNotificationApi({ action: 'mark_all_read' });
    return saved;
  }

  function clearAll() {
    try {
      global.localStorage.setItem('aurelia_notif_seed_v4', 'true');
      global.localStorage.setItem('aurelia_notif_cleared_by_user', 'true');
    } catch (e) { }
    const saved = writeStore([]);
    syncNotificationApi({ action: 'clear_all' });
    return saved;
  }

  function redirectToCenter() {
    toggleDropdown();
  }

  // =========================================================================
  // YOUTUBE-STYLE TOPBAR FLOATING DROPDOWN FLYOUT CONTROLLER
  // =========================================================================
  function ensureDropdownStyles() {
    const $ = global.jQuery;
    if (!$ || $('#aurelia-notif-flyout-styles').length) return;
    $('<style>', { id: 'aurelia-notif-flyout-styles' }).text(`
      #topbar-notifications-dropdown {
        z-index: 99999 !important;
        box-shadow: 0 20px 45px -10px rgba(15, 23, 42, 0.3), 0 0 0 1px rgba(0, 0, 0, 0.08) !important;
        animation: notifFlyoutIn 0.16s cubic-bezier(0.16, 1, 0.3, 1) forwards;
      }
      @keyframes notifFlyoutIn {
        from {
          opacity: 0;
          transform: translateY(-6px) scale(0.98);
        }
        to {
          opacity: 1;
          transform: translateY(0) scale(1);
        }
      }
            #topbar-notifications-backdrop {
        z-index: 99998 !important;
      }
      .dark #topbar-notifications-dropdown {
        background: #1e2029 !important;
        border-color: rgba(255, 255, 255, 0.14) !important;
        box-shadow: 0 25px 55px -12px rgba(0, 0, 0, 0.8), 0 0 0 1px rgba(255, 255, 255, 0.08) !important;
      }
      .dropdown-notif-scroll {
        scrollbar-width: thin;
        scrollbar-color: rgba(148, 163, 184, 0.45) transparent;
      }
      .dropdown-notif-scroll::-webkit-scrollbar {
        width: 5px;
      }
      .dropdown-notif-scroll::-webkit-scrollbar-track {
        background: transparent;
      }
      .dropdown-notif-scroll::-webkit-scrollbar-thumb {
        background: rgba(148, 163, 184, 0.45);
        border-radius: 9999px;
      }
      .dark .dropdown-notif-scroll {
        scrollbar-color: rgba(255, 255, 255, 0.22) transparent;
      }
      .dark .dropdown-notif-scroll::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.22);
      }
      .dropdown-notif-item {
        transition: background-color 0.15s ease;
      }
      .dropdown-notif-item:hover {
        background-color: rgba(241, 245, 249, 0.85);
      }
      .dark .dropdown-notif-item:hover {
        background-color: rgba(39, 43, 54, 0.8);
      }
    `).appendTo('head');
  }

  function ensureMobileBackdrop() {
    const $ = global.jQuery;
    if (!$) return null;
    let $backdrop = $('#topbar-notifications-backdrop');
    if (!$backdrop.length) {
      $backdrop = $('<div>', {
        id: 'topbar-notifications-backdrop',
        'class': 'hidden fixed inset-0 bg-[#14213D]/60 dark:bg-black/70 backdrop-blur-xs transition-opacity'
      }).css('zIndex', '99998').appendTo('body').on('click', function () {
        closeDropdown();
      });
    }
    return $backdrop[0];
  }

  function updateDropdownPosition() {
    const $ = global.jQuery;
    if (!$) return;
    const $dropdown = $('#topbar-notifications-dropdown');
    if (!$dropdown.length || $dropdown.hasClass('hidden')) return;

    const isMobile = window.innerWidth < 1024;
    const $btn = $('#btn-top-notifications');
    const isDesktopBtnVisible = $btn.length > 0 && $btn[0].offsetParent !== null && !isMobile;

    if (isDesktopBtnVisible) {
      const rect = $btn[0].getBoundingClientRect();
      $dropdown.css({
        position: 'fixed',
        top: `${Math.round(rect.bottom + 8)}px`,
        right: `${Math.max(12, Math.round(window.innerWidth - rect.right))}px`,
        left: 'auto',
        margin: '0',
        width: '420px',
        maxWidth: 'calc(100vw - 24px)',
        maxHeight: `calc(100vh - ${Math.round(rect.bottom + 24)}px)`
      });
    } else {
      $dropdown.css({
        position: 'fixed',
        top: '68px',
        left: '12px',
        right: '12px',
        margin: '0 auto',
        width: 'auto',
        maxWidth: '420px',
        maxHeight: 'calc(100vh - 84px)'
      });
    }
  }

  function ensureNotificationDropdown() {
    ensureDropdownStyles();
    const $ = global.jQuery;
    if (!$) return null;
    let $dropdown = $('#topbar-notifications-dropdown');
    if ($dropdown.length) return $dropdown[0];

    const $wrapper = $('<div>', {
      id: 'topbar-notifications-dropdown',
      'class': 'hidden fixed bg-white dark:bg-[#1a1c23] border border-slate-200/90 dark:border-white/10 rounded-2xl shadow-2xl overflow-hidden select-none text-left'
    }).css('zIndex', '99999').html(`
      <!-- Header with Time Filter Dropdown & Close Button -->
      <div class="px-4 py-3 border-b border-slate-100 dark:border-zinc-800/80 flex items-center justify-between bg-slate-50/70 dark:bg-zinc-800/40">
        <div class="flex items-center gap-2">
          <h3 class="text-[15px] sm:text-base font-bold text-[#14213D] dark:text-zinc-100 tracking-tight">Notifications</h3>
          <span id="dropdown-notif-badge-pill" class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-[#14213D] text-[#FCA311] dark:bg-[#FCA311] dark:text-black hidden">0 New</span>
        </div>
        <div class="flex items-center gap-2">
          <!-- Time Filter Dropdown (All / Today / Yesterday / This Week / This Month) -->
          <div class="relative">
            <select id="dropdown-notif-time-filter" class="text-xs font-semibold py-1.5 pl-2.5 pr-7 rounded-lg border border-slate-200 dark:border-zinc-700 bg-white dark:bg-[#252833] text-slate-700 dark:text-zinc-200 focus:outline-none focus:ring-1 focus:ring-[#FCA311] cursor-pointer appearance-none shadow-2xs">
              <option value="all">All</option>
              <option value="today">Today</option>
              <option value="yesterday">Yesterday</option>
              <option value="week">This Week</option>
              <option value="month">This Month</option>
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-1.5 text-slate-400 dark:text-zinc-400">
              <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
            </div>
          </div>
          <!-- Close button -->
          <button type="button" id="btn-dropdown-close" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 dark:text-zinc-400 dark:hover:text-white hover:bg-slate-200/50 dark:hover:bg-zinc-700/50 transition-colors cursor-pointer" aria-label="Close notifications" title="Close">
            <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
      </div>

      <!-- Scrollable List Container -->
      <div id="dropdown-notif-scroll-area" class="dropdown-notif-scroll max-h-[420px] overflow-y-auto divide-y divide-slate-100 dark:divide-zinc-800/70 overscroll-contain">
      </div>

      <!-- Footer -->
      <div class="px-4 py-2 border-t border-slate-100 dark:border-zinc-800/80 bg-slate-50/80 dark:bg-zinc-800/50 flex items-center justify-end text-xs">
        <button type="button" id="btn-dropdown-clear-all" class="text-slate-400 hover:text-rose-500 dark:text-zinc-400 dark:hover:text-rose-400 transition-colors font-medium cursor-pointer">
          Clear all
        </button>
      </div>
    `).appendTo('body');

    ensureMobileBackdrop();
    return $wrapper[0];
  }

  const expandedDropdownNotifIds = new Set();

  function toggleExpand(id) {
    const key = String(id || '');
    if (!key) return false;
    if (expandedDropdownNotifIds.has(key)) {
      expandedDropdownNotifIds.delete(key);
      return false;
    }
    expandedDropdownNotifIds.add(key);
    return true;
  }

  function renderDropdownItem(n) {
    const isUnread = !n.read;
    const isImp = !!n.important;
    const isExpanded = expandedDropdownNotifIds.has(String(n.id));
    const t = formatNotifTime(n.timestamp);
    const st = getCategoryStyle(n.category);
    const targetUrl = n.actionUrl ? resolveAppUrl(n.actionUrl) : '';

    return `
      <div class="dropdown-notif-item group relative flex items-start gap-3 p-3.5 hover:bg-slate-50/90 dark:hover:bg-zinc-800/60 transition-colors cursor-pointer ${isUnread ? 'bg-sky-50/30 dark:bg-sky-950/20' : ''}" data-id="${escapeNotifHtml(n.id)}" data-url="${escapeNotifHtml(targetUrl)}">
        <!-- Top-Left Expand / Collapse Message Button -->
        <button type="button" class="btn-notif-expand absolute top-1.5 left-1.5 w-5 h-5 rounded-full flex items-center justify-center text-slate-500 hover:text-[#14213D] dark:text-zinc-400 dark:hover:text-white hover:bg-slate-200/70 dark:hover:bg-zinc-700/60 transition-colors z-10 cursor-pointer" data-id="${escapeNotifHtml(n.id)}" title="${isExpanded ? 'Collapse message' : 'Expand full message'}" aria-label="${isExpanded ? 'Collapse message' : 'Expand full message'}" aria-expanded="${isExpanded ? 'true' : 'false'}">
          <svg class="notif-expand-icon w-3.5 h-3.5 stroke-current transition-transform duration-200 ${isExpanded ? 'rotate-180' : ''}" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 9l6 6 6-6"/>
          </svg>
        </button>

        <!-- Unread Blue Dot Indicator (YouTube Style) -->
        <div class="shrink-0 pt-5">
          <span class="block w-2 h-2 rounded-full ${isUnread ? 'bg-sky-500 shadow-xs' : 'invisible'}"></span>
        </div>

        <!-- Left Avatar / Category Icon -->
        <div class="w-10 h-10 rounded-full shrink-0 flex items-center justify-center border ${st.iconBg} shadow-2xs">
          <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">${st.svg}</svg>
        </div>

        <!-- Main Text Content (Title & Description) -->
        <div class="flex-1 min-w-0 pr-1">
          <p class="notif-msg-text text-[13px] leading-snug text-slate-800 dark:text-zinc-100 break-words ${isExpanded ? '' : 'line-clamp-2'}">
            <span class="font-bold text-[#14213D] dark:text-white">${escapeNotifHtml(n.title)}:</span>
            <span> ${escapeNotifHtml(n.description)}</span>
          </p>
          <div class="flex items-center gap-2 mt-1 text-[11px] text-slate-500 dark:text-zinc-400">
            <span class="font-medium">${escapeNotifHtml(t.rel)}</span>
            <span>&bull;</span>
            <span class="px-1.5 py-0.2 rounded text-[10px] font-semibold ${st.badgeCls}">${escapeNotifHtml(n.category)}</span>
            ${isImp ? '<span class="text-amber-500 font-bold text-[10px] flex items-center gap-0.5">★ Priority</span>' : ''}
          </div>
        </div>

        <!-- Right 3-dots Kebab Button & Popover -->
        <div class="shrink-0 relative notif-kebab-container">
          <button type="button" class="btn-dropdown-kebab p-1.5 rounded-full text-slate-400 hover:text-slate-700 dark:text-zinc-400 dark:hover:text-white hover:bg-slate-200/50 dark:hover:bg-zinc-700/50 transition-colors" data-id="${escapeNotifHtml(n.id)}" title="More options" aria-label="More options">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
              <path d="M12 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/>
            </svg>
          </button>
          <div class="dropdown-kebab-menu hidden absolute right-0 top-full mt-1 w-40 bg-white dark:bg-[#252833] border border-slate-200 dark:border-zinc-700 rounded-xl shadow-xl z-30 py-1 text-xs">
            <button type="button" class="btn-kebab-toggle-read w-full px-3 py-2 text-left hover:bg-slate-50 dark:hover:bg-zinc-700/60 flex items-center gap-2 text-slate-700 dark:text-zinc-200 font-medium cursor-pointer" data-id="${escapeNotifHtml(n.id)}">
              <span>${isUnread ? 'Mark as read' : 'Mark as unread'}</span>
            </button>
            <button type="button" class="btn-kebab-delete w-full px-3 py-2 text-left hover:bg-rose-50 dark:hover:bg-rose-950/40 flex items-center gap-2 text-rose-600 dark:text-rose-400 font-medium cursor-pointer" data-id="${escapeNotifHtml(n.id)}">
              <span>Delete notification</span>
            </button>
          </div>
        </div>
      </div>
    `;
  }

  function getDateGroup(timestamp) {
    const d = new Date(timestamp);
    if (isNaN(d.getTime())) return 'Earlier';

    const now = new Date();
    const startOfToday = new Date(now.getFullYear(), now.getMonth(), now.getDate()).getTime();
    const startOfYesterday = startOfToday - (24 * 60 * 60 * 1000);
    const dayOfWeek = now.getDay() === 0 ? 6 : now.getDay() - 1;
    const startOfThisWeek = startOfToday - (dayOfWeek * 24 * 60 * 60 * 1000);
    const startOfThisMonth = new Date(now.getFullYear(), now.getMonth(), 1).getTime();

    const t = d.getTime();

    if (t >= startOfToday) {
      return 'Today';
    } else if (t >= startOfYesterday) {
      return 'Yesterday';
    } else if (t >= Math.min(startOfThisWeek, startOfToday - 6 * 24 * 60 * 60 * 1000)) {
      return 'This week';
    } else if (t >= Math.min(startOfThisMonth, startOfToday - 30 * 24 * 60 * 60 * 1000)) {
      return 'This month';
    } else {
      return 'Earlier';
    }
  }

  let currentDropdownFilter = 'all';

  function renderDropdownList() {
    ensureNotificationDropdown();
    const $ = global.jQuery;
    if (!$) return;
    const $scrollArea = $('#dropdown-notif-scroll-area');
    if (!$scrollArea.length) return;

    const $filterSelect = $('#dropdown-notif-time-filter');
    if ($filterSelect.length && $filterSelect.val()) {
      currentDropdownFilter = $filterSelect.val();
    }

    const { items } = readStore();
    syncBadges();

    if (!items.length) {
      $scrollArea.html(`
        <div class="py-12 px-6 text-center text-slate-400 dark:text-zinc-500">
          <div class="w-12 h-12 mx-auto rounded-full bg-slate-100 dark:bg-zinc-800 flex items-center justify-center mb-3 text-slate-400 dark:text-zinc-400">
            <svg class="w-6 h-6 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
              <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
            </svg>
          </div>
          <p class="font-bold text-sm text-slate-700 dark:text-zinc-200">No notifications right now</p>
          <p class="text-xs text-slate-400 dark:text-zinc-400 mt-1">You're all caught up with hotel activities!</p>
        </div>
      `);
      return;
    }

    // Filter items based on selected time filter (today / yesterday / week / month / all)
    const filteredItems = items.filter(n => {
      const g = getDateGroup(n.timestamp);
      if (currentDropdownFilter === 'today') {
        return g === 'Today';
      } else if (currentDropdownFilter === 'yesterday') {
        return g === 'Yesterday';
      } else if (currentDropdownFilter === 'week') {
        return g === 'This week' || g === 'Today' || g === 'Yesterday';
      } else if (currentDropdownFilter === 'month') {
        return g === 'This month' || g === 'This week' || g === 'Today' || g === 'Yesterday';
      }
      return true; // 'all'
    });

    if (!filteredItems.length) {
      const labelMap = {
        today: 'Today',
        yesterday: 'Yesterday',
        week: 'This Week',
        month: 'This Month'
      };
      const label = labelMap[currentDropdownFilter] || 'selected period';
      $scrollArea.html(`
        <div class="py-12 px-6 text-center text-slate-400 dark:text-zinc-500">
          <div class="w-10 h-10 mx-auto rounded-full bg-slate-100 dark:bg-zinc-800 flex items-center justify-center mb-2.5 text-slate-400 dark:text-zinc-400">
            <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <p class="font-bold text-sm text-slate-700 dark:text-zinc-200">No notifications for ${label}</p>
          <p class="text-xs text-slate-400 dark:text-zinc-400 mt-1">Switch filter to "All" to view all notifications.</p>
        </div>
      `);
      if ($filterSelect.length) $filterSelect.val(currentDropdownFilter);
      return;
    }

    const getNotifTimeMs = (n) => {
      const ms = n && n.timestamp ? new Date(n.timestamp).getTime() : 0;
      return Number.isNaN(ms) ? 0 : ms;
    };

    const priorityItems = filteredItems
      .filter(n => Boolean(n && n.important))
      .sort((a, b) => getNotifTimeMs(b) - getNotifTimeMs(a));

    const remainingItems = filteredItems
      .filter(n => !(n && n.important))
      .sort((a, b) => getNotifTimeMs(b) - getNotifTimeMs(a));

    const ORDERED_GROUPS = ['Today', 'Yesterday', 'This week', 'This month', 'Earlier'];
    const buckets = {};
    ORDERED_GROUPS.forEach(g => { buckets[g] = []; });

    remainingItems.forEach(n => {
      const g = getDateGroup(n.timestamp);
      if (!buckets[g]) buckets[g] = [];
      buckets[g].push(n);
    });

    let html = '';
    if (priorityItems.length > 0) {
      html += `
        <div class="dropdown-notif-group">
          <div class="px-4 pt-3.5 pb-1.5 text-sm font-bold text-amber-600 dark:text-amber-400 flex items-center gap-1.5 sticky top-0 bg-white dark:bg-[#1a1c23] z-20 select-none border-b border-slate-100/80 dark:border-zinc-800/70">
            <span>★</span>
            <span>Priority</span>
          </div>
          <div class="divide-y divide-slate-100 dark:divide-zinc-800/70">
            ${priorityItems.map(renderDropdownItem).join('')}
          </div>
        </div>
      `;
    }

    ORDERED_GROUPS.forEach(groupName => {
      const groupItems = buckets[groupName];
      if (groupItems && groupItems.length > 0) {
        html += `
          <div class="dropdown-notif-group">
            <div class="px-4 pt-3.5 pb-1 text-sm font-bold text-slate-900 dark:text-white sticky top-0 bg-white dark:bg-[#1a1c23] z-20 select-none border-b border-slate-100/60 dark:border-zinc-800/50">
              ${groupName}
            </div>
            <div class="divide-y divide-slate-100 dark:divide-zinc-800/70">
              ${groupItems.map(renderDropdownItem).join('')}
            </div>
          </div>
        `;
      }
    });

    $scrollArea.html(html);
    if ($filterSelect.length) $filterSelect.val(currentDropdownFilter);
  }

  function openDropdown() {
    const $ = global.jQuery;
    if (!$) return;
    const dropdown = ensureNotificationDropdown();
    if (!dropdown) return;
    renderDropdownList();
    $(dropdown).removeClass('hidden');
    updateDropdownPosition();

    if (window.innerWidth < 1024) {
      const backdrop = ensureMobileBackdrop();
      if (backdrop) $(backdrop).removeClass('hidden');
    }

    $('#btn-top-notifications').addClass('ring-2 ring-[#FCA311] border-[#FCA311]');
  }

  function closeDropdown() {
    const $ = global.jQuery;
    if (!$) return;
    const $dropdown = $('#topbar-notifications-dropdown');
    if ($dropdown.length) {
      $dropdown.addClass('hidden');
      $dropdown.find('.dropdown-kebab-menu').addClass('hidden');
    }
    $('#topbar-notifications-backdrop').addClass('hidden');
    const $btn = $('#btn-top-notifications');
    if ($btn.length) {
      const p = (global.location && global.location.pathname) ? global.location.pathname.toLowerCase() : '';
      if (!p.includes('notification')) {
        $btn.removeClass('ring-2 ring-[#FCA311] border-[#FCA311]');
      }
    }
  }

  if (global.jQuery) {
    const $ = global.jQuery;
    $(global).on('resize scroll', updateDropdownPosition);
    $(function () {
      $('#main-app-content, .overflow-y-auto').on('scroll', updateDropdownPosition);
      syncBadges();
      loadNotificationsFromApi();
    });
    $(global).on('aurelia:authenticated', function () {
      loadNotificationsFromApi();
    });
    $(global).on('storage', function (e) {
      const ev = e.originalEvent || e;
      if (ev.key === NOTIF_STORAGE_KEY) {
        syncBadges();
        try {
          global.dispatchEvent(new CustomEvent('aurelia:notifications-updated'));
        } catch (err) { }
      }
    });
  }

  function toggleDropdown() {
    const $ = global.jQuery;
    if (!$) return;
    const $dropdown = $('#topbar-notifications-dropdown');
    if ($dropdown.length && !$dropdown.hasClass('hidden')) {
      closeDropdown();
    } else {
      openDropdown();
    }
  }

  global.AureliaNotifications = {
    STORAGE_KEY: NOTIF_STORAGE_KEY,
    CATEGORIES: VALID_CATEGORIES,
    getAll: readStore,
    refreshFromApi: loadNotificationsFromApi,
    getUnreadCount,
    push,
    markRead,
    toggleImportant,
    remove,
    markAllRead,
    clearAll,
    syncBadges,
    resolveUrl: resolveAppUrl,
    redirectToCenter,
    escapeHtml: escapeNotifHtml,
    getCategoryStyle,
    formatTime: formatNotifTime,
    ensureDropdown: ensureNotificationDropdown,
    renderDropdownList,
    toggleExpand,
    openDropdown,
    closeDropdown,
    toggleDropdown
  };
})(window);

/**
 * FinSet Hotel Financial & Billing Management System
 * Front Desk POS & Operational Financials Engine
 * Designed for Hotel Aurelia - Audit Session 27th October 2026
 *
 * MODULES:
 * 1. LOCAL STORAGE & REALISTIC OCTOBER 2026 SAMPLE DATA
 * 2. CURRENCY & LOCALE FORMATTING (USD / INR SUPPORT)
 * 3. NAVIGATION, SIDEBAR COLLAPSE & THEME CONTROLLER
 * 4. DASHBOARD ENGINE (MONEY FLOW CHART, BUDGET DOUGHNUT, KPIS, RECENT TRANSACTIONS)
 * 5. BILLING & POS MODULE (LIVE GST 5%, DISCOUNTS, PRINT & JSPDF EXPORT)
 * 6. PRODUCT & MENU CATALOG (CATEGORIES, AVAILABILITY TOGGLES)
 * 7. ORDER & KITCHEN TICKET QUEUE (CONVERT TO BILL, STATUS LIFECYCLE)
 * 8. CUSTOMER REGISTRY & LOYALTY PROFILES
 * 9. GLOBAL SEARCH, NOTIFICATIONS & REPORT SUMMARIES
 */

$(document).ready(function () {
  // Payment Method Pill Switcher (Add Bill)
  $(document).on('click', '.btn-pay-pill', function () {
    const val = $(this).data('val');
    $('#select-payment-method').val(val).trigger('change');
  });

  $(document).on('change', '#select-payment-method', function () {
    const val = $(this).val();
    $('.btn-pay-pill').each(function () {
      const pVal = $(this).data('val');
      if (pVal === val) {
        if (pVal === 'UPI') {
          $(this).removeClass('border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300').addClass('border-purple-400 bg-purple-50 text-purple-700 dark:bg-purple-950/40 dark:text-purple-300 shadow-2xs');
        } else if (pVal === 'Card') {
          $(this).removeClass('border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300').addClass('border-blue-400 bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300 shadow-2xs');
        } else if (pVal === 'Cash') {
          $(this).removeClass('border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300').addClass('border-emerald-400 bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 shadow-2xs');
        }
      } else {
        $(this).removeClass('border-purple-400 bg-purple-50 text-purple-700 dark:bg-purple-950/40 dark:text-purple-300 border-blue-400 bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300 border-emerald-400 bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 shadow-2xs').addClass('border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300');
      }
    });
  });

  'use strict';

  // Global Table Alignment Enforcer (Headings: Center, Details/Data: Left)
  if (!$('#style-global-table-alignment').length) {
    $('#style-global-table-center').remove();
    $('head').append(`
      <style id="style-global-table-alignment">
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

  /* Mobile-only responsive containment and single-line table protection (Active ONLY on <= 767px) */
  @media (max-width: 767px) {
    html, body {
      overflow-x: hidden !important;
      max-width: 100vw !important;
      width: 100% !important;
    }

    #app-dashboard-wrapper,
    #main-app-content,
    main,
    section,
    .app-main-content {
      overflow-x: hidden !important;
      max-width: 100% !important;
      width: 100% !important;
      min-width: 0 !important;
    }

    /* Ambient blur glow circles: hide on mobile to prevent canvas horizontal expansion */
    #section-dashboard > div.absolute.rounded-full,
    section > div.absolute.rounded-full.blur-3xl {
      display: none !important;
    }

    /* Cards fit full mobile width cleanly with zero horizontal slide & crisp rounded clipping */
    .Aurelia-card,
    .aurelia-card,
    .finset-card,
    .spatial-card,
    #section-dashboard .Aurelia-card,
    #main-app-content .Aurelia-card,
    .glass-money-flow,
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

    /* Table scroll container: allows smooth horizontal scroll INSIDE the card */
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

    /* Minimum table width on mobile so columns never get squished into vertical letters */
    .overflow-x-auto > table,
    .overflow-x-scroll > table,
    .Aurelia-card table:not(#print-invoice-area table),
    table.w-full {
      min-width: 560px !important;
    }

    #emp-leave-card {
      max-width: 100% !important;
      overflow: hidden !important;
    }
    #emp-leave-card .overflow-x-auto {
      overflow-x: auto !important;
      -webkit-overflow-scrolling: touch !important;
      display: block !important;
      width: 100% !important;
      max-width: 100% !important;
    }
    #page-emp-leave-table {
      min-width: 620px !important;
      width: 100% !important;
    }

    /* Table cells: compact font, clean padding, single-line data (never wrap letter by letter) */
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

    /* Badges, pills, numbers must NEVER wrap letters into vertical stacks */
    [class*="badge"],
    .stat-badge-pill,
    [id*="-badge-"],
    table td span,
    .inline-flex.rounded-full {
      white-space: nowrap !important;
      flex-shrink: 0 !important;
      display: inline-flex !important;
    }

    /* Multi-line cells (like customer name + phone) */
    table td .inline-flex.flex-col,
    table td .flex-col {
      white-space: nowrap !important;
      min-width: 120px !important;
    }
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
  table td [class*="rounded-2xl"][class*="w-"]:not(.inside-message-box),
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
  table td [class*="rounded-2xl"][class*="w-"]:not(.inside-message-box) *,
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
  /* UNIVERSAL TABLE ROW CHECKBOXES (AURELIA REFINED STYLE)                    */
  /* ========================================================================= */
  .btn-bulk-toggle {
    display: none !important;
  }
  th.bulk-cb-cell,
  td.bulk-cb-cell {
    width: 44px !important;
    min-width: 44px !important;
    max-width: 48px !important;
    text-align: center !important;
    vertical-align: middle !important;
    padding-left: 8px !important;
    padding-right: 8px !important;
  }
  .bulk-row-cb,
  .bulk-master-cb,
  th.bulk-cb-cell input[type="checkbox"],
  td.bulk-cb-cell input[type="checkbox"] {
    -webkit-appearance: none !important;
    -moz-appearance: none !important;
    appearance: none !important;
    width: 17px !important;
    height: 17px !important;
    min-width: 17px !important;
    min-height: 17px !important;
    border: 1.8px solid #1E293B !important;
    border-radius: 4px !important;
    background-color: #FFFFFF !important;
    cursor: pointer !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    vertical-align: middle !important;
    position: relative !important;
    transition: all 0.15s ease-in-out !important;
    outline: none !important;
    box-sizing: border-box !important;
    margin: 0 auto !important;
  }
  .dark .bulk-row-cb,
  .dark .bulk-master-cb,
  .dark th.bulk-cb-cell input[type="checkbox"],
  .dark td.bulk-cb-cell input[type="checkbox"] {
    border-color: #94A3B8 !important;
    background-color: #1E293B !important;
  }
  .bulk-row-cb:hover,
  .bulk-master-cb:hover,
  th.bulk-cb-cell input[type="checkbox"]:hover,
  td.bulk-cb-cell input[type="checkbox"]:hover {
    border-color: #0F172A !important;
    box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.08) !important;
  }
  .dark .bulk-row-cb:hover,
  .dark .bulk-master-cb:hover,
  .dark th.bulk-cb-cell input[type="checkbox"]:hover,
  .dark td.bulk-cb-cell input[type="checkbox"]:hover {
    border-color: #FCA311 !important;
    box-shadow: 0 0 0 3px rgba(252, 163, 17, 0.15) !important;
  }
  .bulk-row-cb:checked,
  .bulk-master-cb:checked,
  th.bulk-cb-cell input[type="checkbox"]:checked,
  td.bulk-cb-cell input[type="checkbox"]:checked {
    background-color: #14213D !important;
    border-color: #14213D !important;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 16 16' fill='none' stroke='white' stroke-width='2.6' stroke-linecap='round' stroke-linejoin='round' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M3.5 8.5L6.5 11.5L12.5 4.5'/%3E%3C/svg%3E") !important;
    background-size: 11px 11px !important;
    background-position: center !important;
    background-repeat: no-repeat !important;
  }
  .dark .bulk-row-cb:checked,
  .dark .bulk-master-cb:checked,
  .dark th.bulk-cb-cell input[type="checkbox"]:checked,
  .dark td.bulk-cb-cell input[type="checkbox"]:checked {
    background-color: #FCA311 !important;
    border-color: #FCA311 !important;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 16 16' fill='none' stroke='%2314213D' stroke-width='2.6' stroke-linecap='round' stroke-linejoin='round' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M3.5 8.5L6.5 11.5L12.5 4.5'/%3E%3C/svg%3E") !important;
  }
  .bulk-master-cb:indeterminate,
  th.bulk-cb-cell input[type="checkbox"]:indeterminate {
    background-color: #14213D !important;
    border-color: #14213D !important;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 16 16' fill='none' stroke='white' stroke-width='2.6' stroke-linecap='round' xmlns='http://www.w3.org/2000/svg'%3E%3Cline x1='4' y1='8' x2='12' y2='8'/%3E%3C/svg%3E") !important;
    background-size: 11px 11px !important;
    background-position: center !important;
    background-repeat: no-repeat !important;
  }
  .dark .bulk-master-cb:indeterminate,
  .dark th.bulk-cb-cell input[type="checkbox"]:indeterminate {
    background-color: #FCA311 !important;
    border-color: #FCA311 !important;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 16 16' fill='none' stroke='%2314213D' stroke-width='2.6' stroke-linecap='round' xmlns='http://www.w3.org/2000/svg'%3E%3Cline x1='4' y1='8' x2='12' y2='8'/%3E%3C/svg%3E") !important;
  }
  table tbody tr.is-row-selected {
    background-color: rgba(252, 163, 17, 0.10) !important;
  }
  .dark table tbody tr.is-row-selected {
    background-color: rgba(252, 163, 17, 0.15) !important;
  }

  /* ========================================================================= */
  /* GLOBAL LIST TABLE ENGINE: Matches 3D Glassmorphism Card Styling           */
  /* ========================================================================= */
  #main-app-content .Aurelia-card:has(table),
  #main-app-content .aurelia-card:has(table),
  #main-app-content .finset-card:has(table),
  section .Aurelia-card:has(table),
  section .aurelia-card:has(table),
  section .finset-card:has(table) {
    background: linear-gradient(135deg,
      rgba(255, 255, 255, 0.78) 0%,
      rgba(255, 255, 255, 0.48) 45%,
      rgba(235, 243, 252, 0.62) 100%) !important;
    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
    border: 0.1px solid var(--aurelia-card-border, rgba(255, 255, 255, 0.82)) !important;
    border-radius: 28px !important;
    overflow: hidden !important;
    clip-path: inset(0 round 28px) !important;
    -webkit-clip-path: inset(0 round 28px) !important;
    box-shadow:
      inset 1.5px 1.5px 2px 0px rgba(255, 255, 255, 0.98),
      inset 0.5px 0.5px 1px 0px rgba(255, 255, 255, 0.9),
      inset -1.5px -1.5px 2.5px 0px rgba(15, 23, 42, 0.08),
      inset 0 0 32px 0px rgba(255, 255, 255, 0.35),
      0 24px 48px -12px rgba(15, 23, 42, 0.14),
      0 8px 18px -4px rgba(15, 23, 42, 0.07),
      0 0 0 1px rgba(255, 255, 255, 0.4) !important;
  }

  /* Keep non-card inner table wrappers transparent so glassmorphism shines through */
  #main-app-content div:has(> .overflow-x-auto > table):not(.Aurelia-card):not(.aurelia-card):not(.finset-card),
  #main-app-content div:has(> table):not(.Aurelia-card):not(.aurelia-card):not(.finset-card),
  section div:has(> .overflow-x-auto > table):not(.Aurelia-card):not(.aurelia-card):not(.finset-card),
  section div:has(> table):not(.Aurelia-card):not(.aurelia-card):not(.finset-card) {
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
  }

  /* Modals: Ensure inner content and wrappers never inherit table-card borders, backgrounds or shadows */
  div.fixed.z-50:not(#app-sidebar):not(#toast-container) .space-y-3.5,
  div.fixed.z-50:not(#app-sidebar):not(#toast-container) .space-y-4,
  div[id*="modal"] .space-y-3.5,
  div[id*="modal"] .space-y-4,
  div.fixed.z-50:not(#app-sidebar):not(#toast-container) div:has(> .overflow-x-auto > table):not(.Aurelia-card):not(.aurelia-card),
  div.fixed.z-50:not(#app-sidebar):not(#toast-container) div:has(> table):not(.Aurelia-card):not(.aurelia-card):not(.overflow-x-auto),
  div[id*="modal"] div:has(> .overflow-x-auto > table):not(.Aurelia-card):not(.aurelia-card),
  div[id*="modal"] div:has(> table):not(.Aurelia-card):not(.aurelia-card):not(.overflow-x-auto) {
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    padding: 0 !important;
  }

  /* Table container inside modals */
  div.fixed.z-50:not(#app-sidebar):not(#toast-container) .overflow-x-auto,
  div[id*="modal"] .overflow-x-auto {
    border: 1px solid rgba(226, 232, 240, 0.95) !important;
    border-radius: 0.75rem !important;
    overflow-x: auto !important;
    overflow-y: auto !important;
    -webkit-overflow-scrolling: touch !important;
    touch-action: pan-x pan-y !important;
    margin-top: 0.5rem !important;
    margin-bottom: 0.5rem !important;
  }
  .dark div.fixed.z-50:not(#app-sidebar):not(#toast-container) .overflow-x-auto,
  .dark div[id*="modal"] .overflow-x-auto {
    border-color: #334155 !important;
  }

  #modal-view-order table th,
  #modal-view-order table td,
  #modal-order-items-list table th,
  #modal-order-items-list table td {
    padding-top: 0.625rem !important;
    padding-bottom: 0.625rem !important;
    padding-left: 0.875rem !important;
    padding-right: 0.875rem !important;
  }

  #main-app-content div:has(> .overflow-x-auto > table):not(.Aurelia-card):not(.aurelia-card):not(.finset-card)::before,
  #main-app-content div:has(> table):not(.Aurelia-card):not(.aurelia-card):not(.finset-card)::before,
  section div:has(> .overflow-x-auto > table):not(.Aurelia-card):not(.aurelia-card):not(.finset-card)::before,
  section div:has(> table):not(.Aurelia-card):not(.aurelia-card):not(.finset-card)::before {
    display: none !important;
    content: none !important;
  }

  table:not(#print-invoice-area table) {
    background-color: transparent !important;
    border-collapse: separate !important;
    border-spacing: 0 !important;
  }

  table:not(#print-invoice-area table) thead tr {
    background-color: rgba(255, 255, 255, 0.52) !important;
  }

  table:not(#print-invoice-area table) tbody {
    background-color: transparent !important;
  }

  table:not(#print-invoice-area table) tbody tr {
    position: relative;
    transition: background-color 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s cubic-bezier(0.16, 1, 0.3, 1), transform 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
  }

  table:not(#print-invoice-area table) tbody tr td {
    transition: background-color 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
  }

  /* Alternating Translucent Striping inside Glassmorphism Cards */
  table:not(#print-invoice-area table) tbody tr:nth-child(odd),
  table:not(#print-invoice-area table) tbody tr:nth-child(odd) td {
    background-color: rgba(241, 245, 249, 0.45) !important;
  }

  table:not(#print-invoice-area table) tbody tr:nth-child(even),
  table:not(#print-invoice-area table) tbody tr:nth-child(even) td {
    background-color: rgba(255, 255, 255, 0.32) !important;
  }

  table:not(#print-invoice-area table) tbody tr:hover {
    box-shadow: 0 8px 24px -4px rgba(15, 23, 42, 0.14), 0 3px 8px -2px rgba(15, 23, 42, 0.06) !important;
    transform: translateY(-1px);
    z-index: 20;
  }

  table:not(#print-invoice-area table) tbody tr:hover td {
    background-color: rgba(226, 232, 240, 0.65) !important;
    border-color: #CBD5E1 !important;
  }

  /* Retain selection highlight for selected rows */
  table:not(#print-invoice-area table) tbody tr.is-row-selected,
  table:not(#print-invoice-area table) tbody tr.is-row-selected td {
    background-color: rgba(252, 163, 17, 0.14) !important;
  }
  table:not(#print-invoice-area table) tbody tr.is-row-selected:hover,
  table:not(#print-invoice-area table) tbody tr.is-row-selected:hover td {
    background-color: rgba(252, 163, 17, 0.22) !important;
  }

  /* Dark mode overrides for all tables inside glassmorphism cards */
  .dark #main-app-content .Aurelia-card:has(table),
  .dark #main-app-content .aurelia-card:has(table),
  .dark #main-app-content .finset-card:has(table),
  .dark section .Aurelia-card:has(table),
  .dark section .aurelia-card:has(table),
  .dark section .finset-card:has(table) {
    background: linear-gradient(135deg, rgba(15, 23, 42, 0.78) 0%, rgba(15, 23, 42, 0.62) 100%) !important;
    border-color: #334155 !important;
  }
  .dark #main-app-content div:has(> .overflow-x-auto > table):not(.Aurelia-card):not(.aurelia-card):not(.finset-card),
  .dark #main-app-content div:has(> table):not(.Aurelia-card):not(.aurelia-card):not(.finset-card),
  .dark section div:has(> .overflow-x-auto > table):not(.Aurelia-card):not(.aurelia-card):not(.finset-card),
  .dark section div:has(> table):not(.Aurelia-card):not(.aurelia-card):not(.finset-card) {
    background: transparent !important;
    border: none !important;
  }

  .dark table:not(#print-invoice-area table) {
    background-color: transparent !important;
  }

  .dark table:not(#print-invoice-area table) thead tr {
    background-color: rgba(30, 41, 59, 0.68) !important;
  }

  .dark table:not(#print-invoice-area table) tbody {
    background-color: transparent !important;
  }

  .dark table:not(#print-invoice-area table) tbody tr:nth-child(odd),
  .dark table:not(#print-invoice-area table) tbody tr:nth-child(odd) td {
    background-color: rgba(19, 30, 50, 0.55) !important;
  }

  .dark table:not(#print-invoice-area table) tbody tr:nth-child(even),
  .dark table:not(#print-invoice-area table) tbody tr:nth-child(even) td {
    background-color: rgba(15, 23, 42, 0.42) !important;
  }

  .dark table:not(#print-invoice-area table) tbody tr:hover td {
    background-color: #1E293B !important;
  }
  .dark table:not(#print-invoice-area table) tbody tr:hover {
    box-shadow: 0 8px 24px -4px rgba(0, 0, 0, 0.6) !important;
  }

  .dark table:not(#print-invoice-area table) tbody tr.is-row-selected,
  .dark table:not(#print-invoice-area table) tbody tr.is-row-selected td {
    background-color: rgba(252, 163, 17, 0.18) !important;
  }
  .dark table:not(#print-invoice-area table) tbody tr.is-row-selected:hover,
  .dark table:not(#print-invoice-area table) tbody tr.is-row-selected:hover td {
    background-color: rgba(252, 163, 17, 0.25) !important;
  }

  @media print {
    table:not(#print-invoice-area table),
    table:not(#print-invoice-area table) tbody,
    table:not(#print-invoice-area table) tbody tr,
    table:not(#print-invoice-area table) tbody tr td {
      background-color: transparent !important;
      box-shadow: none !important;
      transform: none !important;
    }
  }
  @media print {
    .table-bulk-action-bar,
    th.bulk-cb-cell,
    td.bulk-cb-cell {
      display: none !important;
    }
  }

  /* Prevent browser scroll-anchoring from shifting sidebar when toggling submenus */
  #sidebar-quicklinks-scroll {
    overflow-anchor: none !important;
  }

  /* Remove rounded corners from every table heading row */
  table thead tr,
  table thead th,
  .Aurelia-table-header,
  .aurelia-table-header,
  .finset-table-header,
  .Aurelia-table-header th,
  .aurelia-table-header th,
  .finset-table-header th,
  th.bulk-cb-cell {
    border-radius: 0 !important;
  }

  /* Universal Table Bulk Action Bar Layout & Spacing */
  .table-bulk-action-bar {
    display: flex !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 0.625rem 0.75rem !important;
    box-sizing: border-box !important;
    width: 100% !important;
  }
  .table-bulk-action-bar.hidden {
    display: none !important;
  }
  .table-bulk-action-bar .bulk-count-wrap,
  .table-bulk-action-bar .bulk-count-text,
  .table-bulk-action-bar .btn-bulk-cancel {
    display: none !important;
  }

  /* CRITICAL: Mobile drawer stacking context fix.
     Ensures the backdrop sits strictly above the sticky header (z-50) and below the mobile sidebar drawer (z-100),
     blurring everything behind it. When mobile drawer is open, DEV08 badge is hidden completely. */
  #app-dashboard-wrapper {
    z-index: auto !important;
  }
  #mobile-drawer-backdrop {
    z-index: 90 !important;
  }
  @media (max-width: 1023px) {
    #app-sidebar {
      z-index: 100 !important;
      background-color: var(--aurelia-sidebar-bg, #494D5F) !important;
    }
    #btn-sidebar-collapse {
      z-index: 105 !important;
    }
    body.sidebar-open #topbar-device-id-badge,
    body.sidebar-open [id*="device-id-badge"] {
      display: none !important;
      opacity: 0 !important;
      visibility: hidden !important;
      pointer-events: none !important;
    }
  }
  @media (min-width: 1024px) {
    #app-sidebar {
      z-index: 55 !important;
      background-color: var(--aurelia-sidebar-bg, #494D5F) !important;
    }
    #btn-sidebar-collapse {
      z-index: 60 !important;
    }
  }

  /* Mobile-only font scaling & single-line containment for 2-column Stat/Metric Cards (Active ONLY on <= 639px) */
  @media (max-width: 639px) {
    .grid.grid-cols-2 .Aurelia-card,
    .grid.grid-cols-2 > div.Aurelia-card,
    .grid.grid-cols-2 > .Aurelia-card,
    .grid.grid-cols-2 .finset-card {
      padding: 0.625rem 0.625rem !important;
      border-radius: 28px !important;
      overflow: hidden !important;
      clip-path: inset(0 round 28px) !important;
      -webkit-clip-path: inset(0 round 28px) !important;
    }
    .grid.grid-cols-2 .Aurelia-card > div.text-2xl,
    .grid.grid-cols-2 .Aurelia-card > div.text-xl,
    .grid.grid-cols-2 .Aurelia-card div[class*="text-2xl"],
    .grid.grid-cols-2 .Aurelia-card div[class*="text-xl"],
    .grid.grid-cols-2 .finset-card > div.text-2xl,
    .grid.grid-cols-2 .finset-card > div.text-xl {
      font-size: 0.875rem !important;
      line-height: 1.15rem !important;
      font-weight: 800 !important;
      white-space: nowrap !important;
      overflow: hidden !important;
      text-overflow: ellipsis !important;
    }
    .grid.grid-cols-2 .Aurelia-card > span:first-child,
    .grid.grid-cols-2 .Aurelia-card span[class*="text-[10px]"],
    .grid.grid-cols-2 .Aurelia-card span[class*="text-\\[10px\\]"] {
      font-size: 0.5625rem !important;
      line-height: 0.75rem !important;
      letter-spacing: 0.05em !important;
      white-space: nowrap !important;
      overflow: hidden !important;
      text-overflow: ellipsis !important;
    }
    .grid.grid-cols-2 .Aurelia-card > span:last-child,
    .grid.grid-cols-2 .Aurelia-card span[class*="text-[11px]"],
    .grid.grid-cols-2 .Aurelia-card span[class*="text-\\[11px\\]"] {
      font-size: 0.625rem !important;
      line-height: 0.85rem !important;
      white-space: nowrap !important;
      overflow: hidden !important;
      text-overflow: ellipsis !important;
    }

    /* Mobile-only font scaling & single-line containment for Table Card Footers (e.g. Showing X of Y, Standards 2026) */
    .Aurelia-card > div.border-t,
    .aurelia-card > div.border-t,
    div[class*="border-t"][class*="justify-between"] {
      padding: 0.5rem 0.625rem !important;
      font-size: 0.53125rem !important;
      line-height: 0.85rem !important;
      gap: 0.25rem !important;
    }
    .Aurelia-card > div.border-t > span,
    .aurelia-card > div.border-t > span,
    div[class*="border-t"][class*="justify-between"] > span {
      white-space: nowrap !important;
      font-size: 0.53125rem !important;
      line-height: 0.85rem !important;
      flex-shrink: 0 !important;
    }
  }

  /* Ensure all header and modal icon badges are perfect circles and never squished */
  .bg-gradient-to-tr.from-\[\#14213D\].to-\[\#FCA311\],
  div[class*="bg-gradient-to-tr"][class*="from-[#14213D]"] {
    border-radius: 9999px !important;
    aspect-ratio: 1 / 1 !important;
    flex-shrink: 0 !important;
  }
  #btn-sidebar-close-mobile {
    display: none !important;
  }

  /* Protection: Top action buttons (e.g. + New Order, Authorize Batch Payout) strictly stay on a single line */
  #btn-quick-new-order,
  #btn-disburse-batch,
  #btn-download-neft,
  .btn-Aurelia-primary,
  .btn-Aurelia-secondary {
    white-space: nowrap !important;
  }
  #btn-quick-new-order,
  #btn-disburse-batch,
  #btn-download-neft {
    flex-shrink: 0 !important;
  }
  #btn-quick-new-order *,
  #btn-disburse-batch *,
  #btn-download-neft * {
    white-space: nowrap !important;
  }

  /* Spacing for mobile topbar right button (+ New Bill) */
  #app-mobile-header {
    padding-left: 1rem !important;
    padding-right: 1.25rem !important;
  }
  #app-mobile-header .quick-nav-bill,
  #app-mobile-header button:last-child {
    margin-right: 6px !important;
  }

  /* ========================================================================= */
  /* UNIVERSAL 3D MAGNIFYING GLASS SEARCH ICON ACROSS ALL SEARCHBARS           */
  /* ========================================================================= */
  input[id*="search" i],
  input[id*="Search"],
  input[placeholder*="search" i],
  input[placeholder*="Search"],
  input[type="search"],
  .aurelia-search-input,
  .Aurelia-search-input.is-searchbar,
  #filter-history-search,
  #filter-customers-search,
  #food-budget-search-input,
  #modal-billings-search,
  #modal-staff-search,
  #modal-dept-search,
  #modal-devices-search,
  #input-al-search,
  #input-ar-search,
  #input-ds-search,
  #input-page-staff-search,
  #input-holiday-search,
  #input-la-search,
  #input-emp-leave-search,
  #input-ms-search {
    background-image: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAGAAAABgCAYAAADimHc4AAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAAJcEhZcwAADsMAAA7DAcdvqGQAACQ+SURBVHhe7ZwHfFTVtv9z9e/1evWhXERRFERFQcGGiFgABQQBC1WQ3lsoCSEkkN57IY2E9B7SK+mV9EBCAslMpqSTMslkJlNPm/X/7DOZMBxAr/e+927iy+/zWZ9JPZm9vnuvtfZe50RHZ1KTmtSk/m9o6tSpz+/fv/89IyOjVebm5tutra0P29raHrWwsDhoYmKy3cDAYNWePXvenzVr1lTm707qX9Ds2bNfsLKyWufj4+MUEhJSHBkZeS8qKopMTEyE1NRUSEtLpV+Tk5MhPj4eoqOjISgoiPL39+/18vIqc3JycjMyMvpx8eLF05jXntRvyNzcfEVgYGBgbGxsd0ZGBuTm5gJ6TUiIh8jICAgODoKrVwPgyhU/8PPzBV9fH/Dz84ErV3whIMAfQkKCITo6CuLi4iAiIgJ8fHz6HB0dI/T09Nbq6Oj8hfn3JjUqBweHLZGRkWXp6elQUFAAKSkpEBERTjvVy8sb3N09CVfXyxJXV99Bd3e/e25u/l1ubv6dyFxcfHscHS8L7O3dR+ztnXBHR0dwcXEGDw93+vcjIyMhMDAQXFxcag0NDffq6Og8yfz7/2dlbGy8PDIyshjN9Ly8PIiNjYHAwKvg6XlZ5e7uK/byCuoMDIxriY7OaExKKridlVXWmJtbeaewsOZuUVFNM3rNy6tqysy80ZCUVHgzPDyzztc3psHZ2Z9jY+MitLKyUdnZ2YKrqwsNAZmDg0Pt8ePH1zPfy/81/Ze/v/9lNOMLCwtpx6PZ6uHhhXl7B3eHhiY3p6YWNhUW1rTU1jbxGhtbO1tb23va2+/1dncP9N27N9jf1zco6OsbHOrtFQi7u/tE7e1dIjabN9TQ0NxTWnqTlZxcXBsQkFjt6OjHsbS0VVhaWoCDgz34+/uDt7c3mJiYhL799tvTmW/sT6/jx48viomJaSgtLaWTaFBQIHI87uMT2hEbe52e4dXVjZy7d3ltHR0D/IEBCW94GONJJCRfKiXbFQqqQ6GgupRKVbdSqbqnVFJ9GKbqVyopgVyOC0dGZCODg0J5R0e3vKmpZaCwsKYxIuJ6mZOTf7OZmaXSzMwUHB0dICAgAGxsbHjbt2//lvke/7QyNzfflpycPFJUVARRUZHg6+sLly8H9EVGZjTk5FQ21tTcYbPZXezeXnHL8DDeMjJCsaRSii2VUhyZjOJKpWoIMhnVIZeTXQoF2aNUUmMQcFwlwHHVEEGohBhGimUyhWxgQICz2VxxUVFNY0hIerGNjUebsfFFQCA8PT1RSCKOHDlyjPle/3Sys7M7kZmZCdnZ2RAaGgKent64n190S2pqcW15+e07zc2dd3t7pY3Dw2SjWEw1iUTkXbGYbB4ZIVkSCcmWSEiORELw7kMgOxEEpZLq1kBQKqkBDBuDMEwQKjFBUBKFQqkYGBBQd++yh9LTy8o9PMKqjI1NFUZGFxAAlKDh2LFjpsz3/KeRra3tSZRoMzMzIDgYhRxfSVBQUm12dmVNXR27qaNDWD84SNwSCsn64WGyYXiYaBSJiCaxmLyDIEgkZIsGglRKPrQSEASFguxVrwQEgRrEMEqI45QIQSBJlYQkVTKZTEZ0dXVRN27cavb3TykwMbEeNDA4B1ZWVuDs7AyHDh2yZL73CS8zM7Md169fp+t5dYXjNxwSkl6Wm1td3djYUd/bK68ZGiJrhoaIuqEh4qZQSNwaHiYaRCLitliMVgOCQIxBkErJVm0I6pxwPxxh2H0IOK6GgOPUCEGopBSlkuE4oRQKhVBff6cnLOx6rqmpfc/Zs2fB3NwM7O3tYe/evWeZY5iwOnHixJLk5GQlAoCSraen73BwcEZRdnZNRXNzT21/P1YhEJCVAgFWPThIIAi1QiFRhyCIRES9SEQiEGg1oJVwF0GQSkmWBoJMRvLlcqrtfmKmepRKtBLIfgwjBRhGDeG4SkgQgFaCBoKcJCmlRDICd++2DEVH5+ZcumTbffr0KTAzM6Nt8+bNG5hjmXBauHDh1MjISB7aWIWGBoOHh48kODi1ODOzqqilpbeyr48oGxggbggERPnAAIYgVA0NEdVCIQ0CQUCrYQzCyAjZJJEgCMQYBJmM5MrlFE8DQanUQKB6MYzqxzBKgOMIAjWM4xSdDwiCkiEIFKVSymRSaG5mD0VG5lw3NDTr19U9Cebm5mBgYDC4dOnS2cwxTSh5e3tHoFITHSF4eFzGAwISKxITy3IaG7vL+vqI4v5+oqS/HysdGCDKBAI1CIGAqBwaIhCIGqGQqBWJyDqRiF4NDSMj5G2xmGiSSIiHIGhWglJ5HwKGqSHguBoCQVDDBIEgqPMBRakUFKXCEITbt5v7AgNTs8+cMZCcPHkCLC2t4MiRI7nMMU0YGRoarkfVTkJCAr3p8faObIqNLcqqquLn37uHFfb14YV9fVhRXx82CoIoFQgQCAxBqBAKiUqhkKgeHiZrRCKChiAWk/ViMcoLRJNUSt6RSsnm34KAYWMQHsgHBIHyASUlCIpeBRRF4SgcVVc3tLq5hRcdOXJMhcKRiYkJbNmy5RBzbBNBT4eGhjajqgcdnKGzm4iIvOy8vKbM9nZZTm8vnt/XhxX09eEFfX0IBlbU308UCwREiUCAlQ0OEjeEQqIcQRgeJqtQSEIQxGLyplhM0BBGRshGDQSZjGTJZJpwRPIVCrJdqSQ7UWWEYfeTMo6rIRCEGgJJqqQkqZKrVColSZKEQDAAubmVFRcv2t89ePAAnD9/Ho4fP943b968iXWiamNjcwzFfbTRcnX1wK5eTSlNSanKun1bkNTWhsfz+YrE9nZFWnc3lo1A9PfjhcgGBrAigQArEQiI0sFBAoFAENBqqBoeJquHh4lasZigIYyMkA1S6cMQ5HJtCBQTwlg+UIciSkKSlIwkVQqVSoUplUoVh8OVR0RkZR87dlp86NBBMDIygh07dlgzxzie9bewsDBuVlYWfVzs4RHEjosrySwv56XyeMo4LlcRy+EootlsRRSHo4ji8xXxPT1YRn8/VjAwgBeNQigeHCRKBgexMqGQXg0Vw8NoNRDVYrEawsgIeUsieRiCXH4fglJJjUIgezCMfEQ+0OwP6FBEQ0D5oKbmNtvKyqt8z549cOrUKZQLhibMmRHqTqHYjxKvs7O7PCgotTAr62ZGc7M4nsdTIufHIADI+RyOIpLLVYS1tsrC+HxldE8PljYwgBWoAeBFg4NE8dAQUTo8TJQNDxPl9yGQNSMjZB0TgkymgUC1KpUUV6mkRiGQXRiGIFC9OK6GQBBop/xwKMJxguzs7CQTEwvyDh3SHdy7dzfo6enBzz//rM8c67iUv79/bk5ODt0wcXe/womLK8qsrGxPfozzI7hcRTiCwOHIg9lseRCfr4hAIAYHscLBQaxkaIiGgF5pCCIRWSESkVViMfEQBJlMDUEuvw9BLifblEpyLCnjuDopo3xAECgfgIgk0f5AHYo0VVFdXVOriYlL1Y4dOwBVRbt27Woc932ETZs2vRkTE6O8du0auLi4kleuxJWlp9ek370rusbjKR9yPo+HHK8IVZs8hMORB7W2yq9yOHL/9nZlWG8vnjo0hBcOD6NVQJaoX4kbIhFRIRIRVSMjCAJRJ5GoIchkaghyOdUskxFsuZzkyOUkT6kk2zCM6sAwGsI9HKf6cJwaIAgVSsoPlKYqlUqB4zjR1tauDA9Pz9u5c49sz57dcPDgQfjqq6+WMMc8rmRra3schR/UNnRych+IiMjNKi5uSWHOfB5PM+vHHB+MnM/lygO5XPlVLlcewOHI/TgcuW97uzK4txdPGhzECpDzR1cBDWFkhKy8D4F4YCXI5fRKoCEolQgCKk/JTgyjunEcJWVyNBSp8wFJ0od2dChCpenwsBBKSmrrjh3TY2/dugUd1MFPP/00vpOxr69vIjpy8PHxBje3gOb4+NK0urpeFPv/qPP9ORz5FQShtVXuzWJJvdra5Fe6uxXRAgGWKRIRJaPOR6ugamSErB5dCTc1K0EuV6+E+xAotBLaMYzqxHG6MqLzAUGoEAS6NEWhCOUDlJBlMhl15w6rx8LC/cbGjRvhwIEDsHXr1hvMMY8n/S04OLgN3bXg4uKq8vWNLk9Lq069c2c4lstVasf8xzp/1PFjzkcrgMuV+3C5cm8uV36ZzZa7s9lyDwTj3j1ljFCIZ4+MkBUSCYmcT5tMRt2UyRAECq2Eu3I52SKXU2ylkkIrgY9hFA1Bkw9QKFLnA3ReRIlJkpKgAzsMw7H29nZFUFBi0caNW5Q7dmyHbdu2iefMmfMyc+DjQr/88sv8iIgIElU/Tk6ussDA1Lzc3NvJLJY0msv9Xec/MOsZjvcatcscjtyTw5F7sNlyNxZL4dzaqnDt7MT8+vrwOKEQz5dIqBqZjLyNTC6nGuRyCq2EuwoF1aJQ0BC4GEZXRg/kA4KgIYyFInVVRMl7e3tVWVllFVu37urbuPFntB9AeWA5c+zjQiYmJhuSkpIgKOgqODp6CMLDszNLSzkJWs4PZzqfz3845DzC+WOO53AU7si4XIXbqLlyOAonNlvmgF47OzHfgQH8mlhMFstkCACdB9Aq0EAYLU/HkjKdDwiCTsqafECHIopSSYeGhqjKyvrGvXuPsdevXwc7d+6Eb7755jBz7ONCNjY2J9LS0ujNl5PT5c6YmMLUysqOa3y+UrvU/KMz/wHna5w+ai6j5oxMDUJhz2IpbDgchUNnp/LK4CCZIpVS1QoFxULO17yipIxhFIJA54PRUISSMl2akiSIKEolEYtH8Nu3m3knTpxvWLt2Db0CVq9ebcsc+7iQo6OjFQLg7e0Frq5XWq9dK0mure2J5fGU2kn3N53P5z/e8Xz+A46nHT5qjlqGVgIy+9ZWhU1Li8IK/UxvLx4mFhMlKCGjEIRhKB9QCEI7jmvygYrOB6g0RaGIolRiiUSqaG5u7TE0tKxdtWoVygGwatWqQObYx4VcXV090K2Cnp4e4Orqfzc+vjTp1q17MTyeUjvuM6sd5sx/pPN/w/G0w7lchT1yusa4XIWdxlpbFbZstsKSxVJYo1UhEpEFKCGPhiA6KeM41YVC0ej+gA5FFKUalsnkUhaLO2Bq6lj9zTffwKZNm2DlypVxzLGPC7m5ufmiW0zc3d3A1TWgKSHhRmJ9fX8Uj6cci/t/1Pl8PubK598PNdqOZ7PVM13L2ba/ZwgEm62w6OrC/CQS8sZoCEIgxvKBpjQlSZVQKpVLOByewNLSpXrZsmVoH4AAJDPHPi7k4uLihZKwm5sruLhcuZOQUIoARPN4+OOS7u84/6FZ/0CIYTjdBhmHo7B+nGl+hs9X2CAICEZ/Px6FqiMcp0vSDk0+IAhVP0mqBqVSubi1lScwN3eq+fLLL2HDhg2wfPnyRObYx4UcHBycUPMFAXB29m2JiyuOb2rqT2lrQyFIHXp4vAfi/gM1PiPsPM75Y45HjmQ4HcV72ths+tUS2ejHGhuDgXIEiyU37exUuMvl1M3RRIxWBILRR5KqAYlENsxmc/uMjW3qPv/8c/j+++9RGRrJHPu4kIWFxQV0BoRCkJOTFy8qqjDuzp3erO5uPJHFkgc8JvRoJ13tmP+A8xnhhp7xDKfTzuZwFBa/Y9pAaBAsltwcXVMqJStHcwCdD9AqEIlGhpubW7tPnTJsWLx4MaxZswaWLl16mTn2caELFy7sQvfoozuS7ezcesLDs+Nv3mxLR0fKyPGa0NPa+sDs/13njyZZOz7/IcePOZ3LRU4cM7PHGP19bRgaECgkcTiYtVxO1Y7uCboJQtU7OCgU3r7dwtu581Dzp58uQhUQLFq0yJA59nGho0ePfhkUFESXodbWDqLg4Izk4uK7CWIxWdvTg11js+W+mtnPDD3oeEGr2nnI+Y+Y9UzHIwebapmJlml/fQwGEwJaCTyewlmhINkEobqH46qee/f6hFVV9c1r1/7QhgAsX74c3n///U3MsY8LLViw4GUvLy+xv/8VsLS0Jvz8ruVkZtZFCwRK1NctH439CMLjZj8d9x8R83/L+RrH087mcOSXHmcMIGZ8/kMgrFtapCZ9fXgoAqBUkt3t7V1DmZkF9Z99tnRw8eJPYcmSJdTrr7/+PnPs40YuLi5VoaGhYG1tDW5uwVWxsSURbW3CArlc1dTXh6WxWPLLzNmvtdHShB5mwh1zPqpckNNGncd0/MVRM2Yamz32PWQaGJoV8cBqYLGkZjIZVS6VKvo5HH6/t3dQ3bx58/ElS5bAJ598wkM3HDDHPW5kZmbmig7j7O3twNbWgxcRkRtVX9+eIpORTah7hZosra1yT/Xslz529qOkqwk9TOdrz3otx9OO5vHkRshaW+VGXK78AjLN15CN/txvQbBClVFvL3FFIBDea25ubT9y5NSdd96Zi2Y/LFiwIJo55nGlgwcPrkb33KOnUczMrKRXr6akZGXVRgmFWK1MRjWhhgqXS4chD+3Zr5V4HxX3tcPOI52PnKtxOJcrN3yM0TC0VsbFR0PA6L/V2treWFFRx1q6dFnP/Pnz4NNPP4W33nprN3PM403PODo6tvv5+dH3V7q5BVdERxeGcDiCXLmcQjfWNgwN4bko6aKz/UfN/keEHu2YP+Z8FFaQQ/l8+QU+f8zJ55FxOHIDjWm+NmpMEA9A4HBkFm1thEVdXZ95ZWVjtr9/aPMbb8zBFi5ciJKv+Nlnnx2fvQBtGRsbOwcHB4O1tRWYmdn1hoRkRefnN0aPjBCN6HxeJiPrBwbwNBZLhma95oBNU/k8FHoYCXfM+ciBWjNe2+nn2Oz7hj4fNQ0MJoSxcMTnK83Q38vObnBKSysP3LRpe9vs2bPggw8+gLlz50YxxzoutWHDhnmurq44CkPGxhdVly+HF0ZFFQbxeIIcdBQskZD1qIne348nsdkKR63jZPTx42Y/HXq0w84jnI+crN/aKtNjGvq6BsZvQWhvx01v3eq1SUgodbex8Yl6++252Ntvvw3z5s2DGTNmLGOOddzq4sWLMSgXoEeATE1tekNCMqKuX78ZKhIp60dDEWqg1wkEeNKo81HVowk/D8R+5uzXivkPOJ/FkuhzubKzalOeuW/qr2lAMCFoQhGPp7zU2io1y8ysdY6NLfJYs+bHlpkzX4V3330X5syZU8Ic47jWTz/9tNDJyYl0cnIEQ0NDcHEJqIiIyA28dastAd2vow5FFFoJFe3tSj/kfBZLZqcB8Ijwo4n9dNwfnf1jzkfO1XL86UcYDUILwlg4UldISmMEoKyMaxMfX+Ry4YJd8qxZs1Qo/Lz55pvw0ksvrWSOcdzLwMDAw9cXJWNTMDS8KLty5VpKVFReAJfbn4thKnQXc31PDx4yPExmC4VkFtqFstkyKy0Ajwo/zNlPhx1t53M4ilMcjkL3QcNPMSBocgK9CtralEbV1V0WMTF5Lv7+8f4ffbRo8OWXX0IzH1599dV45tgmhJYvX/6clZUV39XVDS5cMISLF616AwNTouLji692d4tKBQIqHjkfJWWJhEQ33+Z2dWFebLaMrseZ4YfNVgPQxH7kQBTXtWa/xvknW1sVJzSGPmdC0F4FfL7SsL5+wCQursgxMjLHfc2aH9nTpv0DXnvtNeR84bRp015ljm3C6MSJEyudnJzoB+D09fXB3NyZFRSUFhoXV+LT2SlKx3EVXyaj80GVREKWj4yQRegoAJ1YtrbSYQftesfCjxYATfgZm/2amY+czuUqjmtMCwICcFoLwDk+X2lw+/bAxfj4YvuoqDzn3buPlk+fPh2FHOR8mDZt2k7mmCac9PX1Ld3c3ODSpYtw5swZsLJyqw8OTg9MTa0I7u0V3cAwFRudx0skZKVEQpYiCENDZGJHh8IFzXoeT12hPCb+MwHQs5/LVRzjchVH+XzFUQRBswo0AHg8mR6Pp9RvaOg3SkgosY2KynU8fvx87owZrwCa/VOmTFE99dRT4/PY+V+RoaFhAnoOFz3woKt7Ciwt3W8GBqZfvXat2I/PH8hVKKhmhUJ1SyqlyiUSsnhkhMwXicjM/n48sK0Ns2Sx1OXifwcAPl95hsdT6lVXdxnFxRXYREVdd0DOf+WVmdQLLzwPTz31FKxYsQLHMGwBeu+vvTM/ZOpLM44yxzShNHv27L8ZGRkVoQei9fX14MSJk2Bq6ngnICA1OCIix+vmTf41sVhZp1Co0B1tKBQVisVkjkhEZgmF+LV79zB0foTygKZ8fBwA7RCEIIyFIB4P1+Xz8dMsllgvP7/pUmTkdZvQ0EynPXuOl6KZP2XKFPjLX/6CDtygq6sLWpqa7i797vsk04gk2KpnDE8++dfxeQz9z+qzzz6bYmhoWGprawvomdyjR4+CgYFph7d3bGxgYKZnRkZNQHv74HWJhKhVKFRVUimFIFwXifA0oRBPEgjwsK4uhXNbG123a3a59MYLzerHJWEeD0emy2bLTldVdZ5PSCg1DwvLtPbxifVat25z04svvgjPP692Pjpy6O7uBkFfLxhcvAQ+Gfngk1cB9in5sOHIaUJHR2cNc1wTSh988MGz+vr6aZaWlqCndxYOHz4Ex4+fHrGx8SoMCEi5Eh6e415UdDuoo2MwQyTCSmUyqkQioXLEYipFJCKvDQ0RUQIBHtDdjTnweHLj0Z2u9ubrNHI2Wgk8Ho5m/Uk2W3aqurr7XFpatUl4eKZlSEiG7fnzNvGLFi0ZmDr1BXjhhRfgiSeeoA/bGhsboZ3HhVPnL0BobjFcb2RDUH45uKUXgF1KPqzdd1Suo6PzNXNcE066urquxsbGcO7cOUDPYe3bdwBOnzZuc3YOSg4ISPEKDc12vX691repqSOqp0eUOjioyBSJyDSRCJWuRNTQEBEyOEj43LtH2Hd0KNEuVh+tgvZ2nN54tbRIztTXD+gVF7MMk5LKTcLDs81DQtKtbWy8Azds2Nw4a9YbgJyPZj8CgHq9ZWVlUFpUCDsOHwe7uHRIqrsDmTebIKmqXg0hrQBsk3Nh1c79Ih0dnUXMMU047d+/f9vZs2d70U756NEjsHv3Lti9ex955oxRq52dX5qvb4Lf1aupztHR+c5ZWVWe5eXNfg0NHVdbWvoCebxBfz5/yJfLHbrMYg24NDX1W9XUdFwsKWEZZWffvJScXGYaGZmNQo2Fv3+Cg4mJS/jPP2+vnzfvfQyVmC+9NB1eeeUV+Pvf/z7w3XffJaFb6iNDQ2HdLzvhtG8YuKYXgW92CcTeqIOsW3cgsaoeAvNvgGtaAdgk5sCKbbsEOjo647cz9s9q/fr1M48dOxaGHoQ7ffo07Nu3F7Zv/wW2b98B+/cf6zMwMK+ysfFOvHw50t/fP9E1KCjNISQkyy4yMsc2OjrPNjo6xzYmJtc6IiLbOiwsyzokJNM6MDDZ7vLlSHdzc/fQ/ft1C1euXNsxf/77qtdem0nX9rNmzYKZM2fC9OnTU55++um30PuwMLnks2rTNthh7gT6VyLhUlg8OCTlwJWcUogrV0NIqLwFV/NugEtaAVjFX4evfv6lS0dH503mmCakdu7cueLw4cM56CkUZGg1bNmyGdCDERs3blZt375reN++Y7wTJwxr9fUtCoyN7dNNTJyTTE2d4i9dckwwNLRO0dU1ztm370TFxo3bWd98s1rw8ceLKPVB2hv0eQ461URHC6+99lr5yy+//IPWn393+vwPa9ecugA7zBzggJ0nnPEOAZPwRHCkIZTBtYqbNIT4ipsQkIsg5INFXCYsWf8zR0dHZ6bWtSa2tm3b9s3evXuj9+zZM4KeSEHPZm3ZsgV++OEH+P77tbBmzXewevV3sGrVavj221WwYsW3sGzZcvjiiy/hs88+g48//hgWLlwA77//Hmqg0FUNep07d65izpw5qTNnznzU/4lb+ubS5fDt8XPw/akL8MslWzjocBnO+oTSEJyScyEgtwziK2/REBAM/9wycE4tALPoNFj03bomHR2dF5kXndBau3bta1u3bj2ybdu2lC1btvRu3bqVvjN58+bN8OOPP9J3qH33HYLwLdo0wddff43uWIMvvviC7t0uWrQIOV8wf/7863Pnzj39+uuv06Hm8Xpyw1tfr1R9c0wf1p++AL+Y2MEhRy/Q8w0Ds4gkcE7Jg4C8G3QYQhBQWELhyTk1H0wik+HDb1bX6OjoTGFe9U8htH/44YcfPl+/fv3hdevWuaxZsyZ+9erVxatWrapZsWJF/ddff127dOnS0s8//zxx8eLFHh999NHxhQsXfv3ee+/9g3mt39ITTz+9b96qDfAtgnDGGLbTELxBH0GITAaX1DwIzC+nqyIEASVov+xScErNB+PQBHj/yxWoZ/A35nUn9Qf01+eeN1ywfjMNYcMZY9hhag9HnH1A/0o4mEelgGtqPg0huboBsm7egZiyWrpaQhAMg2Lg3cVfZI37Z4nHu575x4suH/28Qw3h7EX41cyBhnDuSgQNwS0tH4IKKiClugEyb96B6NJa8LmOIBTQP/PWx59OzP7BeNJzL88M/WTrHlh5VA9+1L8Ev5o7wlEXXzDwjwTL6FR6UxZcWAEpNbfpzVpUaQ14ZxWDY2o+nPEOhtkLPgxjXnNSf0x/ef71NzIX7zg4CsEEdtIQ/MAgIBIsY9LAPb0QQgorIbXmNmTcbILIkmrwoiEUwEl3f5j57nwf5kUn9cf0zLQ336lasusIDeGnc6awy8IZjrtdgfNXo8AqNh08MgohtKgS0mobIb2uCSKKq+FyZhEN4aiTN8yY85Yj86KT+mOa/tK7C9hL9xyHVTQEM9htqYZgeDWahuCZUQThxVWQXocgNNIfe2YWgUNqARy0doUXX51lxrzopP6Y3nxl4ce9X+w7CauO6cHG82aw28oFTrj7w4XAGLC5lknP+ojiKsioa6JXQ1hRJXhmFIJDSgHsMbOH51+acY550Un9MX3y2iefj3y5XxdW0xDMYY+VK5xwD4ALQWoIKP6jPIDyAcoLoYWV4JFeSPcSdhhZwjNTpv75/zXy/7BWzV6yjPzqgC6sPn4ONhlawF5rN9D1vApGwbFgG59FV0KoIkKVEaqQQgorwD29gIawRc8Ynnr22Ynf5P+P6okndry1bDV8deAUfIcgXLCEvTZqCMbBcWCXkEXvCaLLEIQ79IYtuKCCLlvtkvPgpxN6qieffHIj87KT+gP6f888e+qdVRvUEE6cgy1GVrDP1h1OXQ4C49BrYJ9wnd4do10y2i0nV6sbOq5p+WCbnAfrD+lO/Nbmf1pPPz/V+r3vN8HXB3RhzcnzNIT9th5wyisILobGg31iNn1O9GBDp5w+yrBJyoHv9h75c7Q2/5N6ZtrL/gt+/IWGsPbkedhqbA0H7FEvIRguhSU8vqGTmg/WCdnw7a/7/hytzf+k/mvG60kfbtoFyw7owve6hrDtos0ohBAwCUt4REPnFt3QcU7NA8v467Bsy6/9Ojo685nXndQ/r78+P+vNko+37qUhrEO9BO2GToS6oYMaOMj5DzR0UvLAIi4Dvvhp65+ntfkf0gv/eGte46LtB0YhGNEQDjl4wVnfUEA3dj26oVMGTil5YBaTBp+to1ubE/cm4HGg16e/u7Dz018PwfIDumMNncNO3qDvN9rQScmjcwCzoeOYkgcmkSnwyep16P+STqz/UT3OtGDGgkXDi3cehuUHdWHDWWPYbmo/CgE1dJLpKgiVpMyGDoJgHJYIHyxfVY1SC/PCk/rntezVTz7HPtt1BFYcPAU/6F16oKFjEZ1K7wdQQwdBUDd0aujNG4JwITgO3vtiefFka/Pf0pMbZy1ZBkt2H4UVh06PQUANnXP+agh0Qwd11bQbOtdLwCE5DwwCouDdxUsnW5v/jp54+ukjc75eTUP49tDp0YaOExxz9YPzAVGjDZ0C+sAutfbBhg6CgJL33E8Wo9bm5Er4V/XX56ZcenvlevgcQTh8hm7o7LS4D8EqNm20oVP1UEPHISUfTnkGwj9mvDrZS/h39Lep0zzfXfszfL77CKw8chZ+NtA0dPzpho51XAbdvAkrut/QQb2E4Bv1sMvQjHhmypRPmdec1B/U36fPiJ6/YasawlG9UQjqho5hYAwNQd3QqYb02kbIb+GDR0I6vPLGW6eY15rUv6Ynn3t1Vu77P+2ApbuPwOpj+uqGjrUrnPQIAKOg2LGuWnxNI6TWNMAXK74NYl5kUv+ennt+9tt1CzftgqW7j9IQUENHDeEqXAiKBee0QvDLvQHL1v+YjvI48wKT+vc1Y+pb87gfbNlDrwTUS9iMGjrWbqDvHwnGIdfg05VrM1D+Zv7ipP779M6L8xYOfLh1L3xBQzCAXy1dYMclG5j7yZLwydr/f0dLpi/4RPbx9oOw/PAZWPzjNnLqy69cYP7QpP5nte7lhYuUM977sBwBYX5zUv87+p1nFiY1qUlNalzr/wNUWrxUk5bSWwAAAABJRU5ErkJggg==") !important;
    background-repeat: no-repeat !important;
    background-position: 12px center !important;
    background-size: 18px 18px !important;
    padding-left: 38px !important;
  }

  input[id*="search" i]:focus,
  input[id*="Search"]:focus,
  input[placeholder*="search" i]:focus,
  input[placeholder*="Search"]:focus,
  input[type="search"]:focus,
  .aurelia-search-input:focus,
  .Aurelia-search-input.is-searchbar:focus,
  #filter-history-search:focus,
  #filter-customers-search:focus,
  #food-budget-search-input:focus,
  #modal-billings-search:focus,
  #modal-staff-search:focus,
  #modal-dept-search:focus,
  #modal-devices-search:focus,
  #input-al-search:focus,
  #input-ar-search:focus,
  #input-ds-search:focus,
  #input-page-staff-search:focus,
  #input-holiday-search:focus,
  #input-la-search:focus,
  #input-emp-leave-search:focus,
  #input-ms-search:focus {
    background-image: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAGAAAABgCAYAAADimHc4AAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAAJcEhZcwAADsMAAA7DAcdvqGQAACQ+SURBVHhe7ZwHfFTVtv9z9e/1evWhXERRFERFQcGGiFgABQQBC1WQ3lsoCSEkkN57IY2E9B7SK+mV9EBCAslMpqSTMslkJlNPm/X/7DOZMBxAr/e+927iy+/zWZ9JPZm9vnuvtfZe50RHZ1KTmtSk/m9o6tSpz+/fv/89IyOjVebm5tutra0P29raHrWwsDhoYmKy3cDAYNWePXvenzVr1lTm707qX9Ds2bNfsLKyWufj4+MUEhJSHBkZeS8qKopMTEyE1NRUSEtLpV+Tk5MhPj4eoqOjISgoiPL39+/18vIqc3JycjMyMvpx8eLF05jXntRvyNzcfEVgYGBgbGxsd0ZGBuTm5gJ6TUiIh8jICAgODoKrVwPgyhU/8PPzBV9fH/Dz84ErV3whIMAfQkKCITo6CuLi4iAiIgJ8fHz6HB0dI/T09Nbq6Oj8hfn3JjUqBweHLZGRkWXp6elQUFAAKSkpEBERTjvVy8sb3N09CVfXyxJXV99Bd3e/e25u/l1ubv6dyFxcfHscHS8L7O3dR+ztnXBHR0dwcXEGDw93+vcjIyMhMDAQXFxcag0NDffq6Og8yfz7/2dlbGy8PDIyshjN9Ly8PIiNjYHAwKvg6XlZ5e7uK/byCuoMDIxriY7OaExKKridlVXWmJtbeaewsOZuUVFNM3rNy6tqysy80ZCUVHgzPDyzztc3psHZ2Z9jY+MitLKyUdnZ2YKrqwsNAZmDg0Pt8ePH1zPfy/81/Ze/v/9lNOMLCwtpx6PZ6uHhhXl7B3eHhiY3p6YWNhUW1rTU1jbxGhtbO1tb23va2+/1dncP9N27N9jf1zco6OsbHOrtFQi7u/tE7e1dIjabN9TQ0NxTWnqTlZxcXBsQkFjt6OjHsbS0VVhaWoCDgz34+/uDt7c3mJiYhL799tvTmW/sT6/jx48viomJaSgtLaWTaFBQIHI87uMT2hEbe52e4dXVjZy7d3ltHR0D/IEBCW94GONJJCRfKiXbFQqqQ6GgupRKVbdSqbqnVFJ9GKbqVyopgVyOC0dGZCODg0J5R0e3vKmpZaCwsKYxIuJ6mZOTf7OZmaXSzMwUHB0dICAgAGxsbHjbt2//lvke/7QyNzfflpycPFJUVARRUZHg6+sLly8H9EVGZjTk5FQ21tTcYbPZXezeXnHL8DDeMjJCsaRSii2VUhyZjOJKpWoIMhnVIZeTXQoF2aNUUmMQcFwlwHHVEEGohBhGimUyhWxgQICz2VxxUVFNY0hIerGNjUebsfFFQCA8PT1RSCKOHDlyjPle/3Sys7M7kZmZCdnZ2RAaGgKent64n190S2pqcW15+e07zc2dd3t7pY3Dw2SjWEw1iUTkXbGYbB4ZIVkSCcmWSEiORELw7kMgOxEEpZLq1kBQKqkBDBuDMEwQKjFBUBKFQqkYGBBQd++yh9LTy8o9PMKqjI1NFUZGFxAAlKDh2LFjpsz3/KeRra3tSZRoMzMzIDgYhRxfSVBQUm12dmVNXR27qaNDWD84SNwSCsn64WGyYXiYaBSJiCaxmLyDIEgkZIsGglRKPrQSEASFguxVrwQEgRrEMEqI45QIQSBJlYQkVTKZTEZ0dXVRN27cavb3TykwMbEeNDA4B1ZWVuDs7AyHDh2yZL73CS8zM7Md169fp+t5dYXjNxwSkl6Wm1td3djYUd/bK68ZGiJrhoaIuqEh4qZQSNwaHiYaRCLitliMVgOCQIxBkErJVm0I6pxwPxxh2H0IOK6GgOPUCEGopBSlkuE4oRQKhVBff6cnLOx6rqmpfc/Zs2fB3NwM7O3tYe/evWeZY5iwOnHixJLk5GQlAoCSraen73BwcEZRdnZNRXNzT21/P1YhEJCVAgFWPThIIAi1QiFRhyCIRES9SEQiEGg1oJVwF0GQSkmWBoJMRvLlcqrtfmKmepRKtBLIfgwjBRhGDeG4SkgQgFaCBoKcJCmlRDICd++2DEVH5+ZcumTbffr0KTAzM6Nt8+bNG5hjmXBauHDh1MjISB7aWIWGBoOHh48kODi1ODOzqqilpbeyr48oGxggbggERPnAAIYgVA0NEdVCIQ0CQUCrYQzCyAjZJJEgCMQYBJmM5MrlFE8DQanUQKB6MYzqxzBKgOMIAjWM4xSdDwiCkiEIFKVSymRSaG5mD0VG5lw3NDTr19U9Cebm5mBgYDC4dOnS2cwxTSh5e3tHoFITHSF4eFzGAwISKxITy3IaG7vL+vqI4v5+oqS/HysdGCDKBAI1CIGAqBwaIhCIGqGQqBWJyDqRiF4NDSMj5G2xmGiSSIiHIGhWglJ5HwKGqSHguBoCQVDDBIEgqPMBRakUFKXCEITbt5v7AgNTs8+cMZCcPHkCLC2t4MiRI7nMMU0YGRoarkfVTkJCAr3p8faObIqNLcqqquLn37uHFfb14YV9fVhRXx82CoIoFQgQCAxBqBAKiUqhkKgeHiZrRCKChiAWk/ViMcoLRJNUSt6RSsnm34KAYWMQHsgHBIHyASUlCIpeBRRF4SgcVVc3tLq5hRcdOXJMhcKRiYkJbNmy5RBzbBNBT4eGhjajqgcdnKGzm4iIvOy8vKbM9nZZTm8vnt/XhxX09eEFfX0IBlbU308UCwREiUCAlQ0OEjeEQqIcQRgeJqtQSEIQxGLyplhM0BBGRshGDQSZjGTJZJpwRPIVCrJdqSQ7UWWEYfeTMo6rIRCEGgJJqqQkqZKrVColSZKEQDAAubmVFRcv2t89ePAAnD9/Ho4fP943b968iXWiamNjcwzFfbTRcnX1wK5eTSlNSanKun1bkNTWhsfz+YrE9nZFWnc3lo1A9PfjhcgGBrAigQArEQiI0sFBAoFAENBqqBoeJquHh4lasZigIYyMkA1S6cMQ5HJtCBQTwlg+UIciSkKSlIwkVQqVSoUplUoVh8OVR0RkZR87dlp86NBBMDIygh07dlgzxzie9bewsDBuVlYWfVzs4RHEjosrySwv56XyeMo4LlcRy+EootlsRRSHo4ji8xXxPT1YRn8/VjAwgBeNQigeHCRKBgexMqGQXg0Vw8NoNRDVYrEawsgIeUsieRiCXH4fglJJjUIgezCMfEQ+0OwP6FBEQ0D5oKbmNtvKyqt8z549cOrUKZQLhibMmRHqTqHYjxKvs7O7PCgotTAr62ZGc7M4nsdTIufHIADI+RyOIpLLVYS1tsrC+HxldE8PljYwgBWoAeBFg4NE8dAQUTo8TJQNDxPl9yGQNSMjZB0TgkymgUC1KpUUV6mkRiGQXRiGIFC9OK6GQBBop/xwKMJxguzs7CQTEwvyDh3SHdy7dzfo6enBzz//rM8c67iUv79/bk5ODt0wcXe/womLK8qsrGxPfozzI7hcRTiCwOHIg9lseRCfr4hAIAYHscLBQaxkaIiGgF5pCCIRWSESkVViMfEQBJlMDUEuvw9BLifblEpyLCnjuDopo3xAECgfgIgk0f5AHYo0VVFdXVOriYlL1Y4dOwBVRbt27Woc932ETZs2vRkTE6O8du0auLi4kleuxJWlp9ek370rusbjKR9yPo+HHK8IVZs8hMORB7W2yq9yOHL/9nZlWG8vnjo0hBcOD6NVQJaoX4kbIhFRIRIRVSMjCAJRJ5GoIchkaghyOdUskxFsuZzkyOUkT6kk2zCM6sAwGsI9HKf6cJwaIAgVSsoPlKYqlUqB4zjR1tauDA9Pz9u5c49sz57dcPDgQfjqq6+WMMc8rmRra3schR/UNnRych+IiMjNKi5uSWHOfB5PM+vHHB+MnM/lygO5XPlVLlcewOHI/TgcuW97uzK4txdPGhzECpDzR1cBDWFkhKy8D4F4YCXI5fRKoCEolQgCKk/JTgyjunEcJWVyNBSp8wFJ0od2dChCpenwsBBKSmrrjh3TY2/dugUd1MFPP/00vpOxr69vIjpy8PHxBje3gOb4+NK0urpeFPv/qPP9ORz5FQShtVXuzWJJvdra5Fe6uxXRAgGWKRIRJaPOR6ugamSErB5dCTc1K0EuV6+E+xAotBLaMYzqxHG6MqLzAUGoEAS6NEWhCOUDlJBlMhl15w6rx8LC/cbGjRvhwIEDsHXr1hvMMY8n/S04OLgN3bXg4uKq8vWNLk9Lq069c2c4lstVasf8xzp/1PFjzkcrgMuV+3C5cm8uV36ZzZa7s9lyDwTj3j1ljFCIZ4+MkBUSCYmcT5tMRt2UyRAECq2Eu3I52SKXU2ylkkIrgY9hFA1Bkw9QKFLnA3ReRIlJkpKgAzsMw7H29nZFUFBi0caNW5Q7dmyHbdu2iefMmfMyc+DjQr/88sv8iIgIElU/Tk6ussDA1Lzc3NvJLJY0msv9Xec/MOsZjvcatcscjtyTw5F7sNlyNxZL4dzaqnDt7MT8+vrwOKEQz5dIqBqZjLyNTC6nGuRyCq2EuwoF1aJQ0BC4GEZXRg/kA4KgIYyFInVVRMl7e3tVWVllFVu37urbuPFntB9AeWA5c+zjQiYmJhuSkpIgKOgqODp6CMLDszNLSzkJWs4PZzqfz3845DzC+WOO53AU7si4XIXbqLlyOAonNlvmgF47OzHfgQH8mlhMFstkCACdB9Aq0EAYLU/HkjKdDwiCTsqafECHIopSSYeGhqjKyvrGvXuPsdevXwc7d+6Eb7755jBz7ONCNjY2J9LS0ujNl5PT5c6YmMLUysqOa3y+UrvU/KMz/wHna5w+ai6j5oxMDUJhz2IpbDgchUNnp/LK4CCZIpVS1QoFxULO17yipIxhFIJA54PRUISSMl2akiSIKEolEYtH8Nu3m3knTpxvWLt2Db0CVq9ebcsc+7iQo6OjFQLg7e0Frq5XWq9dK0mure2J5fGU2kn3N53P5z/e8Xz+A46nHT5qjlqGVgIy+9ZWhU1Li8IK/UxvLx4mFhMlKCGjEIRhKB9QCEI7jmvygYrOB6g0RaGIolRiiUSqaG5u7TE0tKxdtWoVygGwatWqQObYx4VcXV090K2Cnp4e4Orqfzc+vjTp1q17MTyeUjvuM6sd5sx/pPN/w/G0w7lchT1yusa4XIWdxlpbFbZstsKSxVJYo1UhEpEFKCGPhiA6KeM41YVC0ej+gA5FFKUalsnkUhaLO2Bq6lj9zTffwKZNm2DlypVxzLGPC7m5ufmiW0zc3d3A1TWgKSHhRmJ9fX8Uj6cci/t/1Pl8PubK598PNdqOZ7PVM13L2ba/ZwgEm62w6OrC/CQS8sZoCEIgxvKBpjQlSZVQKpVLOByewNLSpXrZsmVoH4AAJDPHPi7k4uLihZKwm5sruLhcuZOQUIoARPN4+OOS7u84/6FZ/0CIYTjdBhmHo7B+nGl+hs9X2CAICEZ/Px6FqiMcp0vSDk0+IAhVP0mqBqVSubi1lScwN3eq+fLLL2HDhg2wfPnyRObYx4UcHBycUPMFAXB29m2JiyuOb2rqT2lrQyFIHXp4vAfi/gM1PiPsPM75Y45HjmQ4HcV72ths+tUS2ejHGhuDgXIEiyU37exUuMvl1M3RRIxWBILRR5KqAYlENsxmc/uMjW3qPv/8c/j+++9RGRrJHPu4kIWFxQV0BoRCkJOTFy8qqjDuzp3erO5uPJHFkgc8JvRoJ13tmP+A8xnhhp7xDKfTzuZwFBa/Y9pAaBAsltwcXVMqJStHcwCdD9AqEIlGhpubW7tPnTJsWLx4MaxZswaWLl16mTn2caELFy7sQvfoozuS7ezcesLDs+Nv3mxLR0fKyPGa0NPa+sDs/13njyZZOz7/IcePOZ3LRU4cM7PHGP19bRgaECgkcTiYtVxO1Y7uCboJQtU7OCgU3r7dwtu581Dzp58uQhUQLFq0yJA59nGho0ePfhkUFESXodbWDqLg4Izk4uK7CWIxWdvTg11js+W+mtnPDD3oeEGr2nnI+Y+Y9UzHIwebapmJlml/fQwGEwJaCTyewlmhINkEobqH46qee/f6hFVV9c1r1/7QhgAsX74c3n///U3MsY8LLViw4GUvLy+xv/8VsLS0Jvz8ruVkZtZFCwRK1NctH439CMLjZj8d9x8R83/L+RrH087mcOSXHmcMIGZ8/kMgrFtapCZ9fXgoAqBUkt3t7V1DmZkF9Z99tnRw8eJPYcmSJdTrr7/+PnPs40YuLi5VoaGhYG1tDW5uwVWxsSURbW3CArlc1dTXh6WxWPLLzNmvtdHShB5mwh1zPqpckNNGncd0/MVRM2Yamz32PWQaGJoV8cBqYLGkZjIZVS6VKvo5HH6/t3dQ3bx58/ElS5bAJ598wkM3HDDHPW5kZmbmig7j7O3twNbWgxcRkRtVX9+eIpORTah7hZosra1yT/Xslz529qOkqwk9TOdrz3otx9OO5vHkRshaW+VGXK78AjLN15CN/txvQbBClVFvL3FFIBDea25ubT9y5NSdd96Zi2Y/LFiwIJo55nGlgwcPrkb33KOnUczMrKRXr6akZGXVRgmFWK1MRjWhhgqXS4chD+3Zr5V4HxX3tcPOI52PnKtxOJcrN3yM0TC0VsbFR0PA6L/V2treWFFRx1q6dFnP/Pnz4NNPP4W33nprN3PM403PODo6tvv5+dH3V7q5BVdERxeGcDiCXLmcQjfWNgwN4bko6aKz/UfN/keEHu2YP+Z8FFaQQ/l8+QU+f8zJ55FxOHIDjWm+NmpMEA9A4HBkFm1thEVdXZ95ZWVjtr9/aPMbb8zBFi5ciJKv+Nlnnx2fvQBtGRsbOwcHB4O1tRWYmdn1hoRkRefnN0aPjBCN6HxeJiPrBwbwNBZLhma95oBNU/k8FHoYCXfM+ciBWjNe2+nn2Oz7hj4fNQ0MJoSxcMTnK83Q38vObnBKSysP3LRpe9vs2bPggw8+gLlz50YxxzoutWHDhnmurq44CkPGxhdVly+HF0ZFFQbxeIIcdBQskZD1qIne348nsdkKR63jZPTx42Y/HXq0w84jnI+crN/aKtNjGvq6BsZvQWhvx01v3eq1SUgodbex8Yl6++252Ntvvw3z5s2DGTNmLGOOddzq4sWLMSgXoEeATE1tekNCMqKuX78ZKhIp60dDEWqg1wkEeNKo81HVowk/D8R+5uzXivkPOJ/FkuhzubKzalOeuW/qr2lAMCFoQhGPp7zU2io1y8ysdY6NLfJYs+bHlpkzX4V3330X5syZU8Ic47jWTz/9tNDJyYl0cnIEQ0NDcHEJqIiIyA28dastAd2vow5FFFoJFe3tSj/kfBZLZqcB8Ijwo4n9dNwfnf1jzkfO1XL86UcYDUILwlg4UldISmMEoKyMaxMfX+Ry4YJd8qxZs1Qo/Lz55pvw0ksvrWSOcdzLwMDAw9cXJWNTMDS8KLty5VpKVFReAJfbn4thKnQXc31PDx4yPExmC4VkFtqFstkyKy0Ajwo/zNlPhx1t53M4ilMcjkL3QcNPMSBocgK9CtralEbV1V0WMTF5Lv7+8f4ffbRo8OWXX0IzH1599dV45tgmhJYvX/6clZUV39XVDS5cMISLF616AwNTouLji692d4tKBQIqHjkfJWWJhEQ33+Z2dWFebLaMrseZ4YfNVgPQxH7kQBTXtWa/xvknW1sVJzSGPmdC0F4FfL7SsL5+wCQursgxMjLHfc2aH9nTpv0DXnvtNeR84bRp015ljm3C6MSJEyudnJzoB+D09fXB3NyZFRSUFhoXV+LT2SlKx3EVXyaj80GVREKWj4yQRegoAJ1YtrbSYQftesfCjxYATfgZm/2amY+czuUqjmtMCwICcFoLwDk+X2lw+/bAxfj4YvuoqDzn3buPlk+fPh2FHOR8mDZt2k7mmCac9PX1Ld3c3ODSpYtw5swZsLJyqw8OTg9MTa0I7u0V3cAwFRudx0skZKVEQpYiCENDZGJHh8IFzXoeT12hPCb+MwHQs5/LVRzjchVH+XzFUQRBswo0AHg8mR6Pp9RvaOg3SkgosY2KynU8fvx87owZrwCa/VOmTFE99dRT4/PY+V+RoaFhAnoOFz3woKt7Ciwt3W8GBqZfvXat2I/PH8hVKKhmhUJ1SyqlyiUSsnhkhMwXicjM/n48sK0Ns2Sx1OXifwcAPl95hsdT6lVXdxnFxRXYREVdd0DOf+WVmdQLLzwPTz31FKxYsQLHMGwBeu+vvTM/ZOpLM44yxzShNHv27L8ZGRkVoQei9fX14MSJk2Bq6ngnICA1OCIix+vmTf41sVhZp1Co0B1tKBQVisVkjkhEZgmF+LV79zB0foTygKZ8fBwA7RCEIIyFIB4P1+Xz8dMsllgvP7/pUmTkdZvQ0EynPXuOl6KZP2XKFPjLX/6CDtygq6sLWpqa7i797vsk04gk2KpnDE8++dfxeQz9z+qzzz6bYmhoWGprawvomdyjR4+CgYFph7d3bGxgYKZnRkZNQHv74HWJhKhVKFRVUimFIFwXifA0oRBPEgjwsK4uhXNbG123a3a59MYLzerHJWEeD0emy2bLTldVdZ5PSCg1DwvLtPbxifVat25z04svvgjPP692Pjpy6O7uBkFfLxhcvAQ+Gfngk1cB9in5sOHIaUJHR2cNc1wTSh988MGz+vr6aZaWlqCndxYOHz4Ex4+fHrGx8SoMCEi5Eh6e415UdDuoo2MwQyTCSmUyqkQioXLEYipFJCKvDQ0RUQIBHtDdjTnweHLj0Z2u9ubrNHI2Wgk8Ho5m/Uk2W3aqurr7XFpatUl4eKZlSEiG7fnzNvGLFi0ZmDr1BXjhhRfgiSeeoA/bGhsboZ3HhVPnL0BobjFcb2RDUH45uKUXgF1KPqzdd1Suo6PzNXNcE066urquxsbGcO7cOUDPYe3bdwBOnzZuc3YOSg4ISPEKDc12vX691repqSOqp0eUOjioyBSJyDSRCJWuRNTQEBEyOEj43LtH2Hd0KNEuVh+tgvZ2nN54tbRIztTXD+gVF7MMk5LKTcLDs81DQtKtbWy8Azds2Nw4a9YbgJyPZj8CgHq9ZWVlUFpUCDsOHwe7uHRIqrsDmTebIKmqXg0hrQBsk3Nh1c79Ih0dnUXMMU047d+/f9vZs2d70U756NEjsHv3Lti9ex955oxRq52dX5qvb4Lf1aupztHR+c5ZWVWe5eXNfg0NHVdbWvoCebxBfz5/yJfLHbrMYg24NDX1W9XUdFwsKWEZZWffvJScXGYaGZmNQo2Fv3+Cg4mJS/jPP2+vnzfvfQyVmC+9NB1eeeUV+Pvf/z7w3XffJaFb6iNDQ2HdLzvhtG8YuKYXgW92CcTeqIOsW3cgsaoeAvNvgGtaAdgk5sCKbbsEOjo647cz9s9q/fr1M48dOxaGHoQ7ffo07Nu3F7Zv/wW2b98B+/cf6zMwMK+ysfFOvHw50t/fP9E1KCjNISQkyy4yMsc2OjrPNjo6xzYmJtc6IiLbOiwsyzokJNM6MDDZ7vLlSHdzc/fQ/ft1C1euXNsxf/77qtdem0nX9rNmzYKZM2fC9OnTU55++um30PuwMLnks2rTNthh7gT6VyLhUlg8OCTlwJWcUogrV0NIqLwFV/NugEtaAVjFX4evfv6lS0dH503mmCakdu7cueLw4cM56CkUZGg1bNmyGdCDERs3blZt375reN++Y7wTJwxr9fUtCoyN7dNNTJyTTE2d4i9dckwwNLRO0dU1ztm370TFxo3bWd98s1rw8ceLKPVB2hv0eQ461URHC6+99lr5yy+//IPWn393+vwPa9ecugA7zBzggJ0nnPEOAZPwRHCkIZTBtYqbNIT4ipsQkIsg5INFXCYsWf8zR0dHZ6bWtSa2tm3b9s3evXuj9+zZM4KeSEHPZm3ZsgV++OEH+P77tbBmzXewevV3sGrVavj221WwYsW3sGzZcvjiiy/hs88+g48//hgWLlwA77//Hmqg0FUNep07d65izpw5qTNnznzU/4lb+ubS5fDt8XPw/akL8MslWzjocBnO+oTSEJyScyEgtwziK2/REBAM/9wycE4tALPoNFj03bomHR2dF5kXndBau3bta1u3bj2ybdu2lC1btvRu3bqVvjN58+bN8OOPP9J3qH33HYLwLdo0wddff43uWIMvvviC7t0uWrQIOV8wf/7863Pnzj39+uuv06Hm8Xpyw1tfr1R9c0wf1p++AL+Y2MEhRy/Q8w0Ds4gkcE7Jg4C8G3QYQhBQWELhyTk1H0wik+HDb1bX6OjoTGFe9U8htH/44YcfPl+/fv3hdevWuaxZsyZ+9erVxatWrapZsWJF/ddff127dOnS0s8//zxx8eLFHh999NHxhQsXfv3ee+/9g3mt39ITTz+9b96qDfAtgnDGGLbTELxBH0GITAaX1DwIzC+nqyIEASVov+xScErNB+PQBHj/yxWoZ/A35nUn9Qf01+eeN1ywfjMNYcMZY9hhag9HnH1A/0o4mEelgGtqPg0huboBsm7egZiyWrpaQhAMg2Lg3cVfZI37Z4nHu575x4suH/28Qw3h7EX41cyBhnDuSgQNwS0tH4IKKiClugEyb96B6NJa8LmOIBTQP/PWx59OzP7BeNJzL88M/WTrHlh5VA9+1L8Ev5o7wlEXXzDwjwTL6FR6UxZcWAEpNbfpzVpUaQ14ZxWDY2o+nPEOhtkLPgxjXnNSf0x/ef71NzIX7zg4CsEEdtIQ/MAgIBIsY9LAPb0QQgorIbXmNmTcbILIkmrwoiEUwEl3f5j57nwf5kUn9cf0zLQ336lasusIDeGnc6awy8IZjrtdgfNXo8AqNh08MgohtKgS0mobIb2uCSKKq+FyZhEN4aiTN8yY85Yj86KT+mOa/tK7C9hL9xyHVTQEM9htqYZgeDWahuCZUQThxVWQXocgNNIfe2YWgUNqARy0doUXX51lxrzopP6Y3nxl4ce9X+w7CauO6cHG82aw28oFTrj7w4XAGLC5lknP+ojiKsioa6JXQ1hRJXhmFIJDSgHsMbOH51+acY550Un9MX3y2iefj3y5XxdW0xDMYY+VK5xwD4ALQWoIKP6jPIDyAcoLoYWV4JFeSPcSdhhZwjNTpv75/zXy/7BWzV6yjPzqgC6sPn4ONhlawF5rN9D1vApGwbFgG59FV0KoIkKVEaqQQgorwD29gIawRc8Ynnr22Ynf5P+P6okndry1bDV8deAUfIcgXLCEvTZqCMbBcWCXkEXvCaLLEIQ79IYtuKCCLlvtkvPgpxN6qieffHIj87KT+gP6f888e+qdVRvUEE6cgy1GVrDP1h1OXQ4C49BrYJ9wnd4do10y2i0nV6sbOq5p+WCbnAfrD+lO/Nbmf1pPPz/V+r3vN8HXB3RhzcnzNIT9th5wyisILobGg31iNn1O9GBDp5w+yrBJyoHv9h75c7Q2/5N6ZtrL/gt+/IWGsPbkedhqbA0H7FEvIRguhSU8vqGTmg/WCdnw7a/7/hytzf+k/mvG60kfbtoFyw7owve6hrDtos0ohBAwCUt4REPnFt3QcU7NA8v467Bsy6/9Ojo685nXndQ/r78+P+vNko+37qUhrEO9BO2GToS6oYMaOMj5DzR0UvLAIi4Dvvhp65+ntfkf0gv/eGte46LtB0YhGNEQDjl4wVnfUEA3dj26oVMGTil5YBaTBp+to1ubE/cm4HGg16e/u7Dz018PwfIDumMNncNO3qDvN9rQScmjcwCzoeOYkgcmkSnwyep16P+STqz/UT3OtGDGgkXDi3cehuUHdWHDWWPYbmo/CgE1dJLpKgiVpMyGDoJgHJYIHyxfVY1SC/PCk/rntezVTz7HPtt1BFYcPAU/6F16oKFjEZ1K7wdQQwdBUDd0aujNG4JwITgO3vtiefFka/Pf0pMbZy1ZBkt2H4UVh06PQUANnXP+agh0Qwd11bQbOtdLwCE5DwwCouDdxUsnW5v/jp54+ukjc75eTUP49tDp0YaOExxz9YPzAVGjDZ0C+sAutfbBhg6CgJL33E8Wo9bm5Er4V/XX56ZcenvlevgcQTh8hm7o7LS4D8EqNm20oVP1UEPHISUfTnkGwj9mvDrZS/h39Lep0zzfXfszfL77CKw8chZ+NtA0dPzpho51XAbdvAkrut/QQb2E4Bv1sMvQjHhmypRPmdec1B/U36fPiJ6/YasawlG9UQjqho5hYAwNQd3QqYb02kbIb+GDR0I6vPLGW6eY15rUv6Ynn3t1Vu77P+2ApbuPwOpj+uqGjrUrnPQIAKOg2LGuWnxNI6TWNMAXK74NYl5kUv+ennt+9tt1CzftgqW7j9IQUENHDeEqXAiKBee0QvDLvQHL1v+YjvI48wKT+vc1Y+pb87gfbNlDrwTUS9iMGjrWbqDvHwnGIdfg05VrM1D+Zv7ipP779M6L8xYOfLh1L3xBQzCAXy1dYMclG5j7yZLwydr/f0dLpi/4RPbx9oOw/PAZWPzjNnLqy69cYP7QpP5nte7lhYuUM977sBwBYX5zUv87+p1nFiY1qUlNalzr/wNUWrxUk5bSWwAAAABJRU5ErkJggg==") !important;
    background-repeat: no-repeat !important;
    background-position: 12px center !important;
    background-size: 18px 18px !important;
    padding-left: 38px !important;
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

</style>
    `);
  }

  // Global Chart.js Instances
  let moneyFlowChart = null;
  let budgetDoughnutChart = null;

  // Active Draft State
  let currentBillItems = [];
  let currentOrderItems = [];
  let currentDiscountType = 'percent';
  let activeCurrency = 'INR';
  localStorage.setItem('finset_currency', 'INR');
  let pendingDeleteCallback = null;

  // =========================================================================
  // 1. LOCAL STORAGE HELPERS & SAMPLE DATA SEEDING
  // =========================================================================

  const STORAGE_KEYS = {
    BILLS: 'finset_hotel_bills_v26',
    ORDERS: 'finset_hotel_orders_v26',
    MENU: 'finset_hotel_menu_v26',
    CUSTOMERS: 'finset_hotel_customers_v26',
    CATEGORIES: 'finset_hotel_categories_v26',
    STAFF: 'finset_hotel_staff_v26',
    INITIALIZED: 'finset_hotel_init_v26',
    PENDING_ORDER_BILL: 'finset_pending_order_bill_v26'
  };

  const Storage = {
    get(key, fallback = []) {
      try {
        const data = localStorage.getItem(key);
        return data ? JSON.parse(data) : fallback;
      } catch (e) {
        console.error('Storage Read Error for key:', key, e);
        return fallback;
      }
    },
    set(key, value) {
      try {
        localStorage.setItem(key, JSON.stringify(value));
      } catch (e) {
        console.error('Storage Write Error for key:', key, e);
      }
    },
    remove(key) {
      localStorage.removeItem(key);
    }
  };

  const DEFAULT_CATEGORIES = [
    'Starters',
    'Main Course',
    'Breads',
    'Rice and Biryani',
    'Desserts',
    'Beverages',
    'Room Service'
  ];

  const DEFAULT_MENU_ITEMS = [
    ['item-1', 'Paneer Butter Masala', 'Main Course', 280, true, 'Fresh cottage cheese in rich tomato butter gravy'],
    ['item-2', 'Dal Makhani', 'Main Course', 220, true, 'Slow-cooked black lentils with fresh cream'],
    ['item-3', 'Chicken Tikka Masala', 'Main Course', 320, true, 'Charcoal-grilled chicken chunks in spiced gravy'],
    ['item-4', 'Mutton Rogan Josh', 'Main Course', 380, true, 'Traditional Kashmiri aromatic slow-cooked lamb'],
    ['item-5', 'Kadai Paneer', 'Main Course', 270, true, 'Bell peppers and cottage cheese with crushed spices'],
    ['item-6', 'Butter Chicken Grand Style', 'Main Course', 350, true, 'Signature mild tandoori chicken simmered in makhani sauce'],
    ['item-7', 'Paneer Tikka Angara', 'Starters', 240, true, 'Clay oven roasted spiced cottage cheese skewers'],
    ['item-8', 'Chicken 65 Hyderabadi', 'Starters', 260, true, 'Crispy tempered fried chicken with curry leaves'],
    ['item-9', 'Hara Bhara Kabab', 'Starters', 190, true, 'Spinach and green pea patties shallow fried'],
    ['item-10', 'Crispy Corn Pepper Salt', 'Starters', 200, true, 'Golden fried sweet corn tossed with scallions'],
    ['item-11', 'Tandoori Chicken Half', 'Starters', 320, false, 'Spiced yogurt marinated bone-in chicken'],
    ['item-12', 'Butter Naan', 'Breads', 55, true, 'Tandoori leavened flatbread brushed with butter'],
    ['item-13', 'Garlic Naan', 'Breads', 75, true, 'Leavened bread topped with minced roasted garlic'],
    ['item-14', 'Tandoori Roti', 'Breads', 35, true, 'Whole wheat flatbread baked in clay oven'],
    ['item-15', 'Lachha Paratha', 'Breads', 65, true, 'Multi-layered flaky whole wheat bread'],
    ['item-16', 'Hyderabadi Chicken Dum Biryani', 'Rice and Biryani', 280, true, 'Fragrant basmati rice layered with spiced chicken and saffron'],
    ['item-17', 'Royal Veg Dum Biryani', 'Rice and Biryani', 220, true, 'Assorted vegetables cooked on dum with aromatic herbs'],
    ['item-18', 'Mutton Gosht Biryani', 'Rice and Biryani', 380, true, 'Tender lamb cuts infused with aged long-grain basmati'],
    ['item-19', 'Jeera Basmati Rice', 'Rice and Biryani', 160, true, 'Cumin tempered steamed fragrant basmati rice'],
    ['item-20', 'Gulab Jamun with Rabri', 'Desserts', 140, true, 'Warm milk dumplings soaked in cardamom sugar syrup'],
    ['item-21', 'Kesar Rasmalai (2 Pcs)', 'Desserts', 130, true, 'Spongy cottage cheese patties in saffron clotted milk'],
    ['item-22', 'Shahi Matka Kulfi', 'Desserts', 150, true, 'Traditional condensed milk ice cream with pistachios'],
    ['item-23', 'South Indian Filter Coffee', 'Beverages', 90, true, 'Freshly brewed chicory coffee with frothy hot milk'],
    ['item-24', 'Masala Chai Pot', 'Beverages', 120, true, 'Assam tea simmered with fresh ginger and green cardamom'],
    ['item-25', 'Fresh Lime Soda', 'Beverages', 100, true, 'Chilled sparkling limeade with rock salt'],
    ['item-26', 'Mango Lassi', 'Beverages', 140, true, 'Thick yogurt shake blended with Alphonso pulp'],
    ['item-27', 'Executive Club Sandwich', 'Room Service', 260, true, 'Triple decker toast with grilled chicken, egg and cheese'],
    ['item-28', 'Continental Breakfast Tray', 'Room Service', 380, true, 'Croissant, toast, preserves, fresh juice and coffee']
  ].map(([id, name, category, price, available, description]) => ({ id, name, category, price, available, description }));

  const DEFAULT_CUSTOMERS = [
    ['cust-1', 'CUST-2026-01', 'Shraoshi Basak', '9874563210', 'shraoshibasak.9090@gmail.com', 'Koramangala 4th Block, Bengaluru', 12, 840.00],
    ['cust-2', 'CUST-2026-02', 'Piyush Barua', '7894561230', 'piyushbarua9@gmail.com', 'Indiranagar 100ft Road, Bengaluru', 8, 520.00]
  ].map(([id, customerId, name, phone, email, address, visits, totalSpend]) => ({ id, customerId, name, phone, email, address, visits, totalSpend }));

  function formatCustomerCode(seqNum) {
    return `CUST-2026-${String(seqNum).padStart(2, '0')}`;
  }

  function getNextCustomerId(customersList) {
    let maxNum = 0;
    (customersList || []).forEach(c => {
      const m = String(c && c.customerId || '').match(/(\d+)$/);
      if (m) maxNum = Math.max(maxNum, parseInt(m[1], 10));
    });
    return formatCustomerCode(Math.max(maxNum, (customersList || []).length) + 1);
  }

  function ensureCustomerIds(customersList) {
    let changed = false;
    let maxNum = 0;
    (customersList || []).forEach(c => {
      const m = String(c && c.customerId || '').match(/(\d+)$/);
      if (m) maxNum = Math.max(maxNum, parseInt(m[1], 10));
    });
    const normalized = (customersList || []).map((c, idx) => {
      if (c && c.customerId) return c;
      changed = true;
      const preset = DEFAULT_CUSTOMERS.find(d => d.id === (c && c.id));
      const code = preset ? preset.customerId : formatCustomerCode(++maxNum || (idx + 1));
      return Object.assign({}, c, { customerId: code });
    });
    return { normalized, changed };
  }

  const makeOrder = (id, customerName, customerPhone, tableRoom, status, timestamp, notes, items, billNumber = null) => ({
    id, orderNumber: id, customerName, customerPhone, tableRoom, status, timestamp, notes, billNumber, items
  });

  const DEFAULT_ORDERS = [
    makeOrder('ORD-0089', 'Shraoshi Basak', '9874563210', 'Table 2', 'Pending', '2026-10-27T11:20:00', 'Serve starters first, medium spice level', [
      { id: 'item-7', name: 'Paneer Tikka Angara', price: 240, qty: 2 },
      { id: 'item-13', name: 'Garlic Naan', price: 75, qty: 3 },
      { id: 'item-25', name: 'Fresh Lime Soda', price: 100, qty: 2 }
    ]),
    makeOrder('ORD-0088', 'Piyush Barua', '7894561230', 'Suite 402', 'Completed', '2026-10-27T11:05:00', 'Extra raita on the side for room service', [
      { id: 'item-18', name: 'Mutton Gosht Biryani', price: 380, qty: 1 },
      { id: 'item-9', name: 'Hara Bhara Kabab', price: 190, qty: 1 },
      { id: 'item-24', name: 'Masala Chai Pot', price: 120, qty: 2 }
    ], 'INV-2026-0141')
  ];

  const makeBill = (id, billNumber, date, customerName, customerPhone, customerEmail, customerAddress, tableRoom, paymentMethod, subtotal, taxAmount, grandTotal, items, linkedOrderId = null) => ({
    id, billNumber, date, customerName, customerPhone, customerEmail, customerAddress, tableRoom, paymentMethod,
    status: 'Paid', linkedOrderId, taxRate: 5, discountType: 'flat', discountVal: 0, discountAmount: 0.00,
    subtotal, taxAmount, grandTotal, items
  });

  const DEFAULT_BILLS = [
    makeBill('bill-142', 'INV-2026-0142', '2026-10-27T10:10:00', 'Shraoshi Basak', '9874563210', 'shraoshibasak.9090@gmail.com', 'Koramangala 4th Block, Bengaluru', 'Presidential Suite 501', 'UPI', 34000.00, 1700.00, 35700.00, [
      { name: 'Presidential Suite Luxury Stay (2 Nights)', category: 'Room Service', price: 15000.00, qty: 2, subtotal: 30000.00 },
      { name: 'In-Suite Candlelight Dining Experience', category: 'Main Course', price: 4000.00, qty: 1, subtotal: 4000.00 }
    ]),
    makeBill('bill-141', 'INV-2026-0141', '2026-10-27T09:15:00', 'Piyush Barua', '7894561230', 'piyushbarua9@gmail.com', 'Indiranagar 100ft Road, Bengaluru', 'Deluxe Room 204', 'Card', 27095.24, 1354.76, 28450.00, [
      { name: 'Deluxe Garden View Room (3 Nights)', category: 'Room Service', price: 7500.00, qty: 3, subtotal: 22500.00 },
      { name: 'Aurelia Ayurvedic Spa Therapy & Hydro', category: 'Beverages', price: 4595.24, qty: 1, subtotal: 4595.24 }
    ], 'ORD-0088')
  ];

  const DEFAULT_STAFF = [
    ["Ananya Sen", "Front Desk Supervisor", "Front Office", "Main Reception Desk 01", "Morning (07:00 - 15:30)", "On Duty", null, "ananya.sen@aureliahotel.com", "9874563210"],
    ["Rohan Mehta", "Senior Concierge", "Front Office", "Concierge Lounge", "Morning (08:00 - 16:30)", "On Duty", null, "rohan.mehta@aureliahotel.com", "7894561230"]
  ].map(([name, role, department, station, shift, status, leaveReason, email, phone], i) => ({
    id: `EMP-2026-${String(i + 1).padStart(2, "0")}`,
    name, role, department, station, shift, status, leaveReason,
    phone,
    email
  }));

  const DEFAULT_HR_TEMPLATES = [
    {
      id: 'doc-hr-01',
      empId: 'HR-2026-01',
      empName: 'Shraoshi Basak',
      avatar: 'img/avatar-female.png',
      initials: 'SB',
      department: 'Front Desk',
      deptCode: 'FD',
      format: 'PDF',
      isVerified: true,
      title: 'Executive & HR Administration Agreement',
      body: '<div class="space-y-3"><p class="font-bold text-slate-800 uppercase tracking-wide">1. HR Management</p><p>Permanent HR leadership agreement outlining supervisory terms for Shraoshi Basak.</p></div>'
    },
    {
      id: 'doc-hr-02',
      empId: 'HR-2026-02',
      empName: 'Piyush Barua',
      avatar: 'img/emp-piyush.jpg',
      initials: 'PB',
      department: 'Front Desk',
      deptCode: 'FD',
      format: 'DOCX',
      isVerified: true,
      title: 'HR Contract & Onboarding Form',
      body: '<div class="space-y-3"><p class="font-bold text-slate-800 uppercase tracking-wide">1. HR Operations</p><p>Official HR administration agreement for Piyush Barua.</p></div>'
    }
  ];

  function syncUpdatedMenuCatalogPrices() {
    const byId = {};
    const byName = {};
    DEFAULT_MENU_ITEMS.forEach(item => {
      if (item && item.id) byId[item.id] = Number(item.price);
      if (item && item.name) byName[item.name.trim().toLowerCase()] = Number(item.price);
    });

    const storedMenu = Storage.get(STORAGE_KEYS.MENU, []);
    if (Array.isArray(storedMenu) && storedMenu.length) {
      let menuChanged = false;
      const updatedMenu = storedMenu.map(item => {
        if (!item) return item;
        const mappedPrice = (item.id && byId[item.id] !== undefined)
          ? byId[item.id]
          : (item.name ? byName[String(item.name).trim().toLowerCase()] : undefined);
        if (mappedPrice !== undefined && Number(item.price) !== mappedPrice) {
          menuChanged = true;
          return Object.assign({}, item, { price: mappedPrice });
        }
        return item;
      });
      if (menuChanged) {
        Storage.set(STORAGE_KEYS.MENU, updatedMenu);
      }
    } else {
      Storage.set(STORAGE_KEYS.MENU, DEFAULT_MENU_ITEMS);
    }

    const storedOrders = Storage.get(STORAGE_KEYS.ORDERS, []);
    if (Array.isArray(storedOrders) && storedOrders.length) {
      let ordersChanged = false;
      const updatedOrders = storedOrders.map(ord => {
        if (!ord || ord.billNumber || ord.status === 'Completed' || ord.status === 'Cancelled') {
          return ord;
        }
        let itemChanged = false;
        const nextItems = (ord.items || []).map(it => {
          const mappedPrice = (it && it.id && byId[it.id] !== undefined)
            ? byId[it.id]
            : (it && it.name ? byName[String(it.name).trim().toLowerCase()] : undefined);
          if (mappedPrice !== undefined && Number(it.price) !== mappedPrice) {
            itemChanged = true;
            return Object.assign({}, it, { price: mappedPrice });
          }
          return it;
        });
        if (itemChanged) {
          ordersChanged = true;
          return Object.assign({}, ord, { items: nextItems });
        }
        return ord;
      });
      if (ordersChanged) {
        Storage.set(STORAGE_KEYS.ORDERS, updatedOrders);
      }
    }
  }

  function initializeSampleData(force = false) {
    // Automatic migration to enforce 2-record defaults
    if (localStorage.getItem('aurelia_force_sync_two_records_v3') !== 'true') {
      try {
        localStorage.setItem('aurelia_hr_templates_v10', JSON.stringify(DEFAULT_HR_TEMPLATES));
        localStorage.removeItem('aurelia_hr_templates_v9');
        localStorage.removeItem('aurelia_hr_templates_v8');
      } catch (e) { }
      Storage.set(STORAGE_KEYS.STAFF, DEFAULT_STAFF);
      Storage.set(STORAGE_KEYS.CUSTOMERS, DEFAULT_CUSTOMERS);
      Storage.set(STORAGE_KEYS.ORDERS, DEFAULT_ORDERS);
      Storage.set(STORAGE_KEYS.BILLS, DEFAULT_BILLS);
      localStorage.setItem('aurelia_force_sync_two_records_v3', 'true');
    }

    // Separate HR (Shraoshi/Piyush) from Employees (Ananya Sen / Rohan Mehta) in localStorage cache
    if (localStorage.getItem('aurelia_sync_emp_roster_names_v1') !== 'true') {
      try {
        const cachedStaff = Storage.get(STORAGE_KEYS.STAFF, []);
        if (Array.isArray(cachedStaff) && cachedStaff.length) {
          let staffUpdated = false;
          const nextStaff = cachedStaff.map(emp => {
            if (!emp) return emp;
            const eName = String(emp.name || '').trim().toLowerCase();
            if (emp.id === 'EMP-2026-01' && eName === 'shraoshi basak') {
              staffUpdated = true;
              return Object.assign({}, emp, { name: 'Ananya Sen', email: 'ananya.sen@aureliahotel.com' });
            }
            if (emp.id === 'EMP-2026-02' && eName === 'piyush barua') {
              staffUpdated = true;
              return Object.assign({}, emp, { name: 'Rohan Mehta', email: 'rohan.mehta@aureliahotel.com' });
            }
            return emp;
          });
          if (staffUpdated) Storage.set(STORAGE_KEYS.STAFF, nextStaff);
        }
        localStorage.setItem('aurelia_hr_templates_v10', JSON.stringify(DEFAULT_HR_TEMPLATES));
        localStorage.setItem('aurelia_sync_emp_roster_names_v1', 'true');
      } catch (e) { }
    }

    const needsTwoRecordsMigration = !localStorage.getItem('aurelia_two_records_v1');
    const existingBills = Storage.get(STORAGE_KEYS.BILLS, []);
    const existingTotal = (existingBills || []).reduce((sum, b) => sum + (Number(b.grandTotal) || 0), 0);
    const needsBillsUpgrade = !existingBills.length || existingTotal < 1000;

    if (force || needsTwoRecordsMigration || !localStorage.getItem(STORAGE_KEYS.INITIALIZED)) {
      if (force || !localStorage.getItem(STORAGE_KEYS.INITIALIZED)) {
        Storage.set(STORAGE_KEYS.MENU, DEFAULT_MENU_ITEMS);
        Storage.set(STORAGE_KEYS.CATEGORIES, DEFAULT_CATEGORIES);
      } else {
        if (!Storage.get(STORAGE_KEYS.MENU, []).length) Storage.set(STORAGE_KEYS.MENU, DEFAULT_MENU_ITEMS);
        if (!Storage.get(STORAGE_KEYS.CATEGORIES, []).length) Storage.set(STORAGE_KEYS.CATEGORIES, DEFAULT_CATEGORIES);
      }
      Storage.set(STORAGE_KEYS.CUSTOMERS, DEFAULT_CUSTOMERS);
      Storage.set(STORAGE_KEYS.ORDERS, DEFAULT_ORDERS);
      Storage.set(STORAGE_KEYS.BILLS, DEFAULT_BILLS);
      Storage.set(STORAGE_KEYS.STAFF, DEFAULT_STAFF);
      try { localStorage.removeItem('aurelia_deleted_device_sessions'); } catch (e) { }
      localStorage.setItem(STORAGE_KEYS.INITIALIZED, 'true');
      localStorage.setItem('aurelia_two_records_v1', 'true');
      if (force) {
        localStorage.setItem('aurelia_kolkata_menu_prices_v1', 'true');
      }
    } else {
      if (needsBillsUpgrade) {
        Storage.set(STORAGE_KEYS.BILLS, DEFAULT_BILLS);
      }
      if (!localStorage.getItem(STORAGE_KEYS.STAFF)) {
        Storage.set(STORAGE_KEYS.STAFF, DEFAULT_STAFF);
      }
      if (!Storage.get(STORAGE_KEYS.MENU, []).length) {
        Storage.set(STORAGE_KEYS.MENU, DEFAULT_MENU_ITEMS);
      }
      const storedOrders = Storage.get(STORAGE_KEYS.ORDERS, []);
      if (!storedOrders.length) {
        Storage.set(STORAGE_KEYS.ORDERS, DEFAULT_ORDERS);
      }
      if (!Storage.get(STORAGE_KEYS.CUSTOMERS, []).length) {
        Storage.set(STORAGE_KEYS.CUSTOMERS, DEFAULT_CUSTOMERS);
      }
    }

    if (localStorage.getItem('aurelia_kolkata_menu_prices_v1') !== 'true') {
      syncUpdatedMenuCatalogPrices();
      localStorage.setItem('aurelia_kolkata_menu_prices_v1', 'true');
    }
  }

  initializeSampleData(false);

  // =========================================================================
  // 2. CURRENCY & LOCALE FORMATTING (Default ₹ INR)
  // =========================================================================

  function formatMoney(amount) {
    const val = Number(amount) || 0;
    return '₹' + val.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  }

  // Alias for backward compatibility
  window.formatINR = formatMoney;

  // =========================================================================
  // ANIMATED NUMBER SCROLLER / ODOMETER DIGIT REEL ENGINE
  // =========================================================================

  function animateNumber(selector, targetVal, options = {}) {
    const $els = $(selector);
    if (!$els.length) return;

    const target = Number(targetVal) || 0;
    const duration = options.duration !== undefined ? options.duration : 1150;
    const delay = options.delay || 0;
    const decimals = options.decimals !== undefined ? options.decimals : 0;
    const prefix = options.prefix || '';
    const suffix = options.suffix || '';
    const decimalClass = options.decimalClass || '';
    const suffixClass = options.suffixClass || '';
    const useLocale = options.useLocale !== false;
    const stagger = options.stagger !== undefined ? options.stagger : 35;
    const rollAnim = options.rollAnim !== false;

    $els.each(function () {
      const el = this;

      // Prevent re-triggering rolling odometer animation if value has not changed
      // (stops badges and stats from fluctuating / spinning on every button click)
      if (el._currentCountVal !== undefined && el._currentCountVal === target && el.innerHTML.trim() !== '') {
        return;
      }

      if (el._countAnimRaf) {
        cancelAnimationFrame(el._countAnimRaf);
        el._countAnimRaf = null;
      }
      if (el._countDelayTimer) {
        clearTimeout(el._countDelayTimer);
        el._countDelayTimer = null;
      }

      function startAnimation() {
        if (el.tagName === 'INPUT') {
          el.value = (decimals > 0 ? target.toFixed(decimals) : Math.round(target));
          return;
        }

        const isNegative = target < 0;
        const absVal = Math.abs(target);
        let numStr = decimals > 0 ? absVal.toFixed(decimals) : Math.round(absVal).toString();

        let intStr = '';
        let decStr = '';

        if (decimals > 0) {
          const parts = numStr.split('.');
          const intPart = parseInt(parts[0], 10) || 0;
          intStr = useLocale ? intPart.toLocaleString('en-IN') : intPart.toString();
          decStr = parts[1] || '';
        } else {
          const intPart = parseInt(numStr, 10) || 0;
          intStr = useLocale ? intPart.toLocaleString('en-IN') : intPart.toString();
        }

        const sign = isNegative ? '-' : '';
        const fullLabel = `${sign}${prefix}${intStr}${decStr ? '.' + decStr : ''}${suffix}`;

        if (!rollAnim) {
          el.innerHTML = fullLabel;
          el._currentCountVal = target;
          return;
        }

        // Build rolling digit reel columns
        let html = `<span class="num-scroller-wrap" aria-label="${escapeHtml(fullLabel)}">`;

        if (sign) {
          html += `<span class="num-scroller-static">${sign}</span>`;
        }
        if (prefix) {
          const isRupee = prefix.includes('₹');
          const prefixClass = isRupee ? 'num-scroller-static num-currency-rupee' : 'num-scroller-static';
          html += `<span class="${prefixClass}">${prefix}</span>`;
        }

        // Integer digits & separators
        for (let i = 0; i < intStr.length; i++) {
          const ch = intStr[i];
          if (ch >= '0' && ch <= '9') {
            const d = parseInt(ch, 10);
            html += `<span class="num-scroller-col" data-digit="${d}"><span class="num-scroller-strip">`;
            for (let c = 0; c < 2; c++) {
              for (let n = 0; n <= 9; n++) {
                html += `<span class="num-scroller-digit">${n}</span>`;
              }
            }
            html += `</span></span>`;
          } else {
            html += `<span class="num-scroller-static">${ch}</span>`;
          }
        }

        // Decimal point & decimal digits
        if (decimals > 0 && decStr) {
          html += `<span class="num-scroller-static ${decimalClass}">.</span>`;
          for (let i = 0; i < decStr.length; i++) {
            const ch = decStr[i];
            if (ch >= '0' && ch <= '9') {
              const d = parseInt(ch, 10);
              html += `<span class="num-scroller-col ${decimalClass}" data-digit="${d}"><span class="num-scroller-strip">`;
              for (let c = 0; c < 2; c++) {
                for (let n = 0; n <= 9; n++) {
                  html += `<span class="num-scroller-digit">${n}</span>`;
                }
              }
              html += `</span></span>`;
            } else {
              html += `<span class="num-scroller-static ${decimalClass}">${ch}</span>`;
            }
          }
        }

        if (suffix) {
          html += `<span class="num-scroller-static num-scroller-suffix ${suffixClass}">${suffix}</span>`;
        }

        html += `</span>`;

        $(el).html(html);
        el._currentCountVal = target;

        // Animate digit strips from top to target index in next frame
        const $cols = $(el).find('.num-scroller-col');
        requestAnimationFrame(() => {
          requestAnimationFrame(() => {
            $cols.each((idx, col) => {
              const $col = $(col);
              const digit = parseInt($col.attr('data-digit'), 10) || 0;
              const $strip = $col.find('.num-scroller-strip');
              if ($strip.length) {
                // Second cycle target index is 10 + digit (each digit is 5% of 20-digit strip)
                const targetPct = (10 + digit) * 5;
                const colDelay = idx * stagger;
                $strip.css({
                  transition: `transform ${duration}ms cubic-bezier(0.12, 0.8, 0.2, 1) ${colDelay}ms`,
                  transform: `translateY(-${targetPct}%)`
                });
              }
            });
          });
        });
      }

      if (delay > 0) {
        el._countDelayTimer = setTimeout(startAnimation, delay);
      } else {
        startAnimation();
      }
    });
  }

  // Expose globally so external calls or developer consoles can trigger counters
  window.animateNumber = animateNumber;

  function formatDateTime(dateString) {
    if (!dateString) return '-';
    const date = new Date(dateString);
    if (isNaN(date.getTime())) return dateString;
    return date.toLocaleDateString('en-GB', {
      day: '2-digit',
      month: 'short',
      year: 'numeric',
      hour: '2-digit',
      minute: '2-digit',
      hour12: true
    });
  }

  function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function showToast(message, type = 'info') {
    let iconType = 'info';
    if (type === 'success') iconType = 'success';
    else if (type === 'error' || type === 'danger') iconType = 'error';
    else if (type === 'warning' || type === 'warn') iconType = 'warning';
    else if (type === 'info') iconType = 'info';

    if (typeof Swal !== 'undefined') {
      Swal.fire({
        position: 'center',
        icon: iconType,
        title: message,
        showConfirmButton: false,
        timer: 1500
      });
      return;
    }

    const toastId = 'toast-' + Date.now();
    const isError = type === 'error';
    const typeClass = isError ? 'toast-error text-[#DC2626]' : 'toast-default text-black';

    const toastHtml = `
      <div id="${toastId}" class="aurelia-toast ${typeClass} bg-white text-xs sm:text-sm font-semibold px-5 py-3 border shadow-md flex items-center space-x-2 transition-all duration-200 opacity-0 translate-y-2 pointer-events-auto rounded-full">
        <span>${escapeHtml(message)}</span>
      </div>
    `;

    $('#toast-container').append(toastHtml);
    const $elem = $('#' + toastId);

    setTimeout(() => {
      $elem.removeClass('opacity-0 translate-y-2').addClass('opacity-100 translate-y-0');
    }, 20);

    setTimeout(() => {
      $elem.removeClass('opacity-100 translate-y-0').addClass('opacity-0 translate-y-2');
      setTimeout(() => $elem.remove(), 250);
    }, 3200);
  }
  window.showToast = showToast;

  function getStatusBadge(status) {
    status = status || 'Pending';
    switch (status.toLowerCase()) {
      case 'active':
        return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white text-[#15803d] border border-[#15803d] shadow-2xs whitespace-nowrap">Active</span>`;
      case 'not active':
      case 'not-active':
      case 'inactive':
        return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white text-[#b91c1c] border border-[#b91c1c] shadow-2xs whitespace-nowrap">${escapeHtml(status)}</span>`;
      case 'on duty':
      case 'onduty':
        return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white text-[#15803d] border border-[#15803d] shadow-2xs whitespace-nowrap">On Duty</span>`;
      case 'on leave':
      case 'onleave':
      case 'leave':
        return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white text-[#b91c1c] border border-[#b91c1c] shadow-2xs whitespace-nowrap">On Leave</span>`;
      case 'paid':
      case 'completed':
        return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white text-[#15803d] border border-[#15803d] shadow-2xs whitespace-nowrap">${escapeHtml(status)}</span>`;
      case 'draft':
        return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white text-[#d97706] border border-[#d97706] shadow-2xs whitespace-nowrap">Draft</span>`;
      case 'available':
        return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white text-[#15803d] border border-[#15803d] shadow-2xs whitespace-nowrap">${escapeHtml(status)}</span>`;
      case 'pending':
        return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white text-[#ea580c] border border-[#ea580c] shadow-2xs whitespace-nowrap">${escapeHtml(status)}</span>`;
      case 'preparing':
        return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white text-[#ca8a04] border border-[#ca8a04] shadow-2xs whitespace-nowrap">${escapeHtml(status)}</span>`;
      case 'served':
        return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white text-[#0284c7] border border-[#0284c7] shadow-2xs whitespace-nowrap">${escapeHtml(status)}</span>`;
      case 'cancelled':
      case 'unavailable':
      case 'refunded':
        return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white text-[#b91c1c] border border-[#b91c1c] shadow-2xs whitespace-nowrap">${escapeHtml(status)}</span>`;
      default:
        return `<span class="inline-flex items-center px-2.5 py-0.5 text-xs font-semibold rounded-full bg-white text-slate-700 border border-slate-300 dark:bg-slate-800 dark:text-slate-300 whitespace-nowrap">${escapeHtml(status)}</span>`;
    }
  }

  function getPaymentMethodIconSvg(method) {
    const m = (method || '').toLowerCase().trim();
    if (m === 'cash') {
      return `<svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400 shrink-0 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><rect x="2" y="6" width="20" height="12" rx="2.5" /><circle cx="12" cy="12" r="2.8" /><path stroke-linecap="round" d="M6 12h.01M18 12h.01" stroke-width="2.5" /></svg>`;
    } else if (m === 'card') {
      return `<svg class="w-4 h-4 text-blue-600 dark:text-blue-400 shrink-0 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><rect x="2" y="5" width="20" height="14" rx="2.5" /><line x1="2" y1="10" x2="22" y2="10" stroke-width="1.8" /><path stroke-linecap="round" stroke-linejoin="round" d="M6 15h3" stroke-width="2" /></svg>`;
    } else if (m === 'upi') {
      return `<svg class="w-4 h-4 text-purple-600 dark:text-purple-400 shrink-0 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="5" y="2.5" width="14" height="19" rx="2.5" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01" stroke-width="2.5" /><path stroke-linecap="round" stroke-linejoin="round" d="M10 7h4" /><path stroke-linecap="round" stroke-linejoin="round" d="M9 11.5l3-3 3 3M12 8.5v5.5" stroke-width="1.8" /></svg>`;
    }
    return `<svg class="w-4 h-4 text-slate-400 shrink-0 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l2.5 2.5" /></svg>`;
  }
  window.getPaymentMethodIconSvg = getPaymentMethodIconSvg;

  function getPaymentMethodBadge(method) {
    const raw = method || 'Unpaid';
    const m = raw.toLowerCase().trim();
    const icon = getPaymentMethodIconSvg(m);

    if (m === 'cash') {
      return `<span class="inline-flex items-center gap-1.5 font-medium text-emerald-700 dark:text-emerald-300">${icon}<span>Cash</span></span>`;
    } else if (m === 'card') {
      return `<span class="inline-flex items-center gap-1.5 font-medium text-blue-700 dark:text-blue-300">${icon}<span>Card</span></span>`;
    } else if (m === 'upi') {
      return `<span class="inline-flex items-center gap-1.5 font-medium text-purple-700 dark:text-purple-300">${icon}<span>UPI</span></span>`;
    } else {
      return `<span class="inline-flex items-center gap-1.5 font-medium text-slate-500 dark:text-slate-400">${icon}<span>${escapeHtml(raw)}</span></span>`;
    }
  }
  window.getPaymentMethodBadge = getPaymentMethodBadge;

  // =========================================================================
  // 3. NAVIGATION, SIDEBAR COLLAPSE & THEME CONTROLLER
  // =========================================================================

  const titles = {
    dashboard: 'Welcome back!',
    billing: 'Transactions & POS Billing',
    'add-bill': 'Create Tax Invoice & POS Billing',
    'billing-details': 'Billing Details & History',
    menu: 'Product & Menu Management',
    orders: 'Order Queue & Kitchen Tickets',
    customers: 'Guest Directory & Loyalty',
    analytics: 'Revenue & Sales Analytics',
    notifications: 'Notification Centre',
    settings: 'Station & Terminal Settings',
    'hr-documents': 'HR Document Templates & Agreements',
    'all-departments': 'Hotel Departments',
    'all-department': 'Hotel Departments',
    'add-department': 'Create New Department',
    employees: 'Staff Directory & Shift Roster',
    'add-employee': 'Add New Employee (Staff Onboarding)',
    holidays: 'Hotel Holiday & Observance Calendar 2026',
    'leave-category': 'Hotel Leave Categories & Policy 2026',
    'leave-assign': 'Staff Leave Quota Allocation Matrix',
    'leave-request': 'Staff Leave Requests & Approvals Queue',
    'attendance-list': 'Daily Staff Attendance Roster',
    'attendance-report': 'Monthly Attendance & Overtime Report',
    'salary-grade': 'Salary Grades & Compensation Bands',
    'manage-salary': 'Employee Salary Configurations & Setup',
    'disburse-salary-update': 'Monthly Payroll Disbursement & Bank Batches',
    'pay-slip': 'Official Employee Pay Slip & Salary Advice'
  };

  let pendingThemeDraft = null;
  let isThemeDraftDirty = false;

  function revertUnsavedThemePreview() {
    if (!isThemeDraftDirty) return;
    const saved = getSavedTheme();
    pendingThemeDraft = { ...saved };
    isThemeDraftDirty = false;
    applyThemeColors(saved.sidebarBg, saved.cardBorder);
    updateThemeUI(saved);
    updateSaveButtonState(false);
  }

  function switchSection(target) {
    if (window.Auth && typeof window.Auth.isAuthenticated === 'function' && !window.Auth.isAuthenticated()) {
      window.Auth.showView('login');
      return;
    }

    if (!titles[target]) {
      if (window.location.pathname.includes('add-bill')) target = 'add-bill';
      else if (window.location.pathname.includes('billing-details')) target = 'billing-details';
      else if (window.location.pathname.includes('billing')) target = 'billing';
      else if (window.location.pathname.toLowerCase().includes('notification')) target = 'notifications';
      else target = 'dashboard';
    }

    // Discard any unsaved theme color preview when leaving Settings without clicking Save Changes
    if (target !== 'settings') {
      revertUnsavedThemePreview();
    }

    // Update nav links active styling
    $('.Aurelia-nav-item, .aurelia-nav-item, .finset-nav-item, .nav-link').each(function () {
      $(this).toggleClass('active', $(this).data('target') === target);
    });

    // Auto-sync Human Resource submenu expansion and active pill
    const allHrTargets = [
      'hr-documents', 'employees', 'add-employee', 'holidays',
      'leave-category', 'leave-assign', 'leave-request',
      'attendance-list', 'attendance-report',
      'salary-grade', 'manage-salary', 'disburse-salary-update', 'pay-slip'
    ];
    if (allHrTargets.includes(target)) {
      $('#submenu-human-resource').removeClass('hidden');
      $('#chevron-nav-hr').addClass('rotate-90');

      const hrActionMap = {
        'hr-documents': 'hr-doc-templates',
        'add-employee': 'add-employee',
        'employees': 'employee-list',
        'holidays': 'holiday-list',
        'leave-category': 'leave-category',
        'leave-assign': 'leave-assign',
        'leave-request': 'leave-request',
        'attendance-list': 'attendance-list',
        'attendance-report': 'attendance-report',
        'salary-grade': 'salary-grade',
        'manage-salary': 'manage-salary',
        'disburse-salary-update': 'disburse-salary-update',
        'pay-slip': 'pay-slip'
      };
      let act = hrActionMap[target] || target;
      if (window.location.pathname.includes('hr-employee-list')) {
        act = 'hr-employee-list';
      }

      if (['leave-category', 'leave-assign', 'leave-request'].includes(target)) {
        $('#nested-leave-mgmt-menu').removeClass('hidden');
        $('#chevron-sub-leave').addClass('rotate-90');
      }
      if (['salary-grade', 'manage-salary', 'disburse-salary-update', 'pay-slip'].includes(target)) {
        $('#nested-payroll-menu').removeClass('hidden');
        $('#chevron-sub-payroll').addClass('rotate-90');
      }

      $('.hr-sub-item').removeClass('text-sky-400 font-bold active').addClass('text-slate-300');
      $('.hr-sub-item span.rounded-full').removeClass('border-sky-400 bg-sky-400').addClass('border-slate-400');
      const $activeItem = $(`.hr-sub-item[data-action="${act}"]`);
      $activeItem.addClass('text-sky-400 font-bold active').removeClass('text-slate-300');
      $activeItem.find('span.rounded-full').addClass('border-sky-400 bg-sky-400').removeClass('border-slate-400');
    }

    // Auto-sync Department submenu expansion and active pill
    if (['all-departments', 'all-department', 'add-department'].includes(target)) {
      $('#submenu-department').removeClass('hidden');
      $('#chevron-nav-dept').addClass('rotate-90');
      const deptActionMap = {
        'all-departments': 'all-department',
        'all-department': 'all-department',
        'add-department': 'add-department'
      };
      const act = deptActionMap[target];
      $('.dept-sub-item').removeClass('text-sky-400 font-bold active').addClass('text-slate-300');
      $('.dept-sub-item span.rounded-full').removeClass('border-sky-400 bg-sky-400').addClass('border-slate-400');
      const $activeItem = $(`.dept-sub-item[data-action="${act}"]`);
      $activeItem.addClass('text-sky-400 font-bold active').removeClass('text-slate-300');
      $activeItem.find('span.rounded-full').addClass('border-sky-400 bg-sky-400').removeClass('border-slate-400');
    }

    // Auto-sync Billing submenu expansion and active pill
    if (['billing', 'add-bill', 'billing-details'].includes(target)) {
      $('#submenu-billing').removeClass('hidden');
      $('#chevron-nav-billing').addClass('rotate-90');
      $('#btn-nav-billing').addClass('active');
      const act = target === 'billing-details' ? 'billing-details' : 'add-bill';
      $('.billing-sub-item').removeClass('text-[#FCA311] font-bold active').addClass('text-slate-300');
      $('.billing-sub-item span.rounded-full').removeClass('border-[#FCA311] bg-[#FCA311]').addClass('border-slate-400');
      const $activeItem = $(`.billing-sub-item[data-action="${act}"]`);
      $activeItem.addClass('text-[#FCA311] font-bold active').removeClass('text-slate-300');
      $activeItem.find('span.rounded-full').addClass('border-[#FCA311] bg-[#FCA311]').removeClass('border-slate-400');
    }

    // If target section is not present in the current DOM (e.g. cross-navigating between index.php and standalone HR pages)
    let $targetSec = $('#section-' + target);
    if ($targetSec.length === 0 && (target === 'add-bill' || target === 'billing-details' || target === 'billing') && $('#section-billing').length) {
      $targetSec = $('#section-billing');
    }
    if ($targetSec.length === 0) {
      /** Resolve any root-relative target path cleanly regardless of current folder depth. */
      const mapPage = window.AureliaNotifications ? window.AureliaNotifications.resolveUrl : (p) => p;
      const pageFileMap = {
        'billing': mapPage('billing-management/add-bill.php'),
        'add-bill': mapPage('billing-management/add-bill.php'),
        'billing-details': mapPage('billing-management/billing-details.php'),
        'orders': mapPage('order.php'),
        'menu': mapPage('menu.php'),
        'customers': mapPage('customer.php'),
        'analytics': mapPage('analytics.php'),
        'notifications': mapPage('assets/header/notification.php'),
        'hr-documents': mapPage('human-resources/hr-document-template.php'),
        'hr-employee-list': mapPage('human-resources/hr-employee-list.php'),
        'add-employee': mapPage('human-resources/add-employee.php'),
        'employees': mapPage('human-resources/employee-list.php'),
        'holidays': mapPage('human-resources/holiday-list.php'),
        'leave-category': mapPage('human-resources/leave-category.php'),
        'leave-assign': mapPage('human-resources/leave-assign.php'),
        'leave-request': mapPage('human-resources/leave-request.php'),
        'attendance-list': mapPage('human-resources/attendance-list.php'),
        'attendance-report': mapPage('human-resources/attendance-report.php'),
        'salary-grade': mapPage('human-resources/salary-grade.php'),
        'manage-salary': mapPage('human-resources/manage-salary.php'),
        'disburse-salary-update': mapPage('human-resources/disburse-salary-update.php'),
        'pay-slip': mapPage('human-resources/pay-slip.php'),
        'all-departments': mapPage('department/all_department.php'),
        'all-department': mapPage('department/all_department.php'),
        'add-department': mapPage('department/add_department.php')
      };
      if (pageFileMap[target]) {
        window.location.href = pageFileMap[target];
      } else {
        window.location.href = mapPage('index.php#' + target);
      }
      return;
    }

    // Hide all sections, show target
    $('main section').addClass('hidden').attr('hidden', true);
    $targetSec.removeClass('hidden').removeAttr('hidden');

    // Sync topbar greeting, user name, role, email/username, and avatar dynamically
    updateTopbarAvatarUI();

    closeSidebar();

    const sectionRenderers = {
      dashboard: () => { renderDashboard(); loadBillsFromApi(); },
      settings: renderSettingsSection,
      billing: initBillingSection,
      'add-bill': initBillingSection,
      'billing-details': initBillingSection,
      menu: loadMenuFromApi,
      orders: loadOrdersFromApi,
      customers: loadCustomersFromApi,
      analytics: renderAnalyticsSection,
      notifications: () => { if (typeof window.renderNotificationCentre === 'function') window.renderNotificationCentre(); },
      'hr-documents': loadhrdocumentsFromApi,
      employees: loadStaffFromApi,
      'add-employee': loadStaffFromApi,
      holidays: loadHolidaysFromApi,
      'all-departments': () => loadDepartmentsFromApi(),
      'all-department': () => loadDepartmentsFromApi()
    };
    if (sectionRenderers[target]) sectionRenderers[target]();
    renderSidebarBadges();

    window.scrollTo({ top: 0, behavior: 'smooth' });

    // Auto-stick and keep active sidebar item visible
    keepActiveSidebarItemVisible(false);
    setTimeout(() => keepActiveSidebarItemVisible(false), 50);
    setTimeout(() => keepActiveSidebarItemVisible(false), 150);
  }

  // =========================================================================
  // SIDEBAR SCROLL PERSISTENCE & ACTIVE ITEM AUTO-STICK
  // =========================================================================
  function keepActiveSidebarItemVisible(isSmooth = false) {
    const $scrollContainer = $('#sidebar-quicklinks-scroll');
    if (!$scrollContainer.length) return;

    // Prefer active leaf link over collapsible parent dropdown buttons
    let $active = $('.hr-sub-item.active, .dept-sub-item.active, .billing-sub-item.active').first();
    if (!$active.length) {
      $active = $('.Aurelia-nav-item.active:not([data-target="dashboard"]):not(#btn-nav-hr):not(#btn-nav-dept):not(#btn-nav-billing)').first();
    }
    if (!$active.length) return;

    const container = $scrollContainer[0];
    const elem = $active[0];

    const containerRect = container.getBoundingClientRect();
    const elemRect = elem.getBoundingClientRect();

    // Distance relative to scroll container viewport
    const diffTop = elemRect.top - containerRect.top;
    const elemHeight = elemRect.height;
    const containerHeight = containerRect.height;

    // Check if element is out of visible bounds or too close to edges (< 25px)
    if (diffTop < 25 || (diffTop + elemHeight) > (containerHeight - 25)) {
      const currentScroll = container.scrollTop;
      const targetScroll = currentScroll + diffTop - (containerHeight / 2) + (elemHeight / 2);
      const safeScroll = Math.max(0, targetScroll);

      if (isSmooth) {
        container.scrollTo({ top: safeScroll, behavior: 'smooth' });
      } else {
        container.scrollTop = safeScroll;
      }
      try {
        sessionStorage.setItem('aurelia_sidebar_scroll', safeScroll);
      } catch (e) { }
    }
  }

  function restoreSidebarScroll() {
    const $scrollContainer = $('#sidebar-quicklinks-scroll');
    if (!$scrollContainer.length) return;

    try {
      const savedScroll = sessionStorage.getItem('aurelia_sidebar_scroll');
      if (savedScroll !== null && !isNaN(parseInt(savedScroll, 10))) {
        $scrollContainer[0].scrollTop = parseInt(savedScroll, 10);
      }
    } catch (e) { }

    // Guarantee that active item is visible
    setTimeout(() => keepActiveSidebarItemVisible(false), 60);
    setTimeout(() => keepActiveSidebarItemVisible(false), 200);
  }

  window.keepActiveSidebarItemVisible = keepActiveSidebarItemVisible;
  window.restoreSidebarScroll = restoreSidebarScroll;

  // Preserve scroll position whenever a user clicks any sidebar link or button
  $(document).on('click', '#app-sidebar a, #app-sidebar button, .hr-sub-item, .dept-sub-item, .nav-link', function () {
    const $scrollContainer = $('#sidebar-quicklinks-scroll');
    if ($scrollContainer.length) {
      try {
        sessionStorage.setItem('aurelia_sidebar_scroll', $scrollContainer[0].scrollTop);
      } catch (e) { }
    }
  });

  // Track scroll changes on sidebar
  $(document).on('scroll', '#sidebar-quicklinks-scroll', function () {
    try {
      sessionStorage.setItem('aurelia_sidebar_scroll', this.scrollTop);
    } catch (e) { }
  });

  $(window).on('beforeunload', function () {
    const $sc = $('#sidebar-quicklinks-scroll');
    if ($sc.length) {
      try {
        sessionStorage.setItem('aurelia_sidebar_scroll', $sc[0].scrollTop);
      } catch (e) { }
    }
  });

  // Expose switchSection & syncSectionWithHash for Auth controller
  window.switchSection = switchSection;
  window.syncSectionWithHash = function () {
    const isNotifRoute = $('#section-notifications').length > 0 || window.location.pathname.toLowerCase().includes('notification');
    let hash = window.location.hash.replace('#', '') || (isNotifRoute ? 'notifications' : 'dashboard');
    if (['login', 'register', 'forgot'].includes(hash)) {
      hash = isNotifRoute ? 'notifications' : 'dashboard';
      window.location.hash = '#' + hash;
    }
    switchSection(hash);
  };

  $('.nav-link').on('click', function (e) {
    const target = $(this).data('target');
    if (!target) return;
    e.preventDefault();
    window.location.hash = target;
    switchSection(target);
  });

  // Topbar Settings Icon Button
  $('#btn-top-settings').on('click', function (e) {
    e.preventDefault();
    window.location.hash = 'settings';
    switchSection('settings');
  });

  // =========================================================================
  // HUMAN RESOURCE SIDEBAR DROPDOWN CONTROLLER
  // =========================================================================
  $('#btn-nav-hr').on('click', function (e) {
    e.preventDefault();
    e.stopPropagation();

    // If sidebar is collapsed, auto-expand sidebar first
    if ($('#app-sidebar').hasClass('is-collapsed')) {
      $('#btn-sidebar-collapse').trigger('click');
    }

    const $submenu = $('#submenu-human-resource');
    const $chevron = $('#chevron-nav-hr');
    const isExpanded = !$submenu.hasClass('hidden');

    if (isExpanded) {
      $submenu.addClass('hidden');
      $chevron.removeClass('rotate-90');
      $(this).removeClass('active');
    } else {
      $submenu.removeClass('hidden');
      $chevron.addClass('rotate-90');
      $(this).addClass('active');
    }
  });

  function toggleSidebarNestedDropdown(menuSelector, chevronSelector) {
    const $scrollContainer = $('#sidebar-quicklinks-scroll');
    const prevScroll = $scrollContainer.length ? $scrollContainer[0].scrollTop : null;
    const $nestedMenu = $(menuSelector);
    const $chevron = $(chevronSelector);
    const isExpanded = !$nestedMenu.hasClass('hidden');

    if (isExpanded) {
      $nestedMenu.addClass('hidden');
      $chevron.removeClass('rotate-90');
    } else {
      $nestedMenu.removeClass('hidden');
      $chevron.addClass('rotate-90');
    }

    if (prevScroll !== null) {
      $scrollContainer[0].scrollTop = prevScroll;
    }
  }

  // Nested: Leave Management Dropdown Toggle
  $(document).on('click', '#btn-sub-leave-mgmt', function (e) {
    e.preventDefault();
    e.stopPropagation();
    toggleSidebarNestedDropdown('#nested-leave-mgmt-menu', '#chevron-sub-leave');
  });

  // Nested: Payroll Dropdown Toggle
  $(document).on('click', '#btn-sub-payroll', function (e) {
    e.preventDefault();
    e.stopPropagation();
    toggleSidebarNestedDropdown('#nested-payroll-menu', '#chevron-sub-payroll');
  });

  // Human Resource Sub-Items Actions
  $(document).on('click', '.hr-sub-item', function (e) {
    const href = $(this).attr('href');
    const isRealLink = href && href !== '#' && !href.startsWith('javascript:');

    if (isRealLink) {
      // Allow browser native navigation for clean, reliable routing
      const targetFile = href.split('/').pop().replace(/\.(html|php)$/i, '').split('#')[0];
      const currentFile = window.location.pathname.split('/').pop().replace(/\.(html|php)$/i, '');
      if (targetFile && currentFile && targetFile === currentFile) {
        e.preventDefault();
        return;
      }
      return; // Let browser navigate natively!
    }

    const action = $(this).data('action');
    const resolveUrl = window.AureliaNotifications ? window.AureliaNotifications.resolveUrl : (p) => p;

    const hrPageMap = {
      'hr-doc-templates': resolveUrl('human-resources/hr-document-template.php'),
      'hr-employee-list': resolveUrl('human-resources/hr-employee-list.php'),
      'add-employee': resolveUrl('human-resources/add-employee.php'),
      'employee-list': resolveUrl('human-resources/employee-list.php'),
      'holiday-list': resolveUrl('human-resources/holiday-list.php'),
      'leave-category': resolveUrl('human-resources/leave-category.php'),
      'leave-assign': resolveUrl('human-resources/leave-assign.php'),
      'leave-request': resolveUrl('human-resources/leave-request.php'),
      'attendance-list': resolveUrl('human-resources/attendance-list.php'),
      'attendance-report': resolveUrl('human-resources/attendance-report.php'),
      'salary-grade': resolveUrl('human-resources/salary-grade.php'),
      'manage-salary': resolveUrl('human-resources/manage-salary.php'),
      'disburse-salary-update': resolveUrl('human-resources/disburse-salary-update.php'),
      'pay-slip': resolveUrl('human-resources/pay-slip.php')
    };

    if (hrPageMap[action]) {
      e.preventDefault();
      const targetFile = hrPageMap[action].split('/').pop().replace(/\.(html|php)$/i, '');
      const currentFile = window.location.pathname.split('/').pop().replace(/\.(html|php)$/i, '');

      if (currentFile === targetFile) {
        return; // Already on this page
      }

      window.location.href = hrPageMap[action];
      return;
    }

    e.preventDefault();

    $('.hr-sub-item').removeClass('text-sky-400 font-bold active').addClass('text-slate-300');
    $('.hr-sub-item span.rounded-full').removeClass('border-sky-400 bg-sky-400').addClass('border-slate-400');
    $(this).addClass('text-sky-400 font-bold active').removeClass('text-slate-300');
    $(this).find('span.rounded-full').addClass('border-sky-400 bg-sky-400').removeClass('border-slate-400');

    const hrStaffList = Storage.get(STORAGE_KEYS.STAFF, DEFAULT_STAFF) || DEFAULT_STAFF;
    const hrTotal = hrStaffList.length;
    const hrOnDuty = hrStaffList.filter(s => s.status === 'On Duty').length;
    const hrOnLeave = Math.max(0, hrTotal - hrOnDuty);
    const hrDutyPct = hrTotal > 0 ? ((hrOnDuty / hrTotal) * 100).toFixed(1) : '0.0';

    const hrToastMap = {
      'hr-employee-list': ['Viewing HR List & Document Templates', 'info'],
      'employee-list': [`Viewing Employee Directory (${hrTotal} staff member${hrTotal === 1 ? '' : 's'})`, 'info'],
      'add-employee': ['Human Resource: Add Employee panel ready', 'info'],
      'holiday-list': ['Holiday List: 14 official paid holidays & gazetted calendar for 2026', 'info'],
      'hr-doc-templates': ['HR Document Templates: 12 official hotel agreements, contracts & policies available', 'info'],
      'leave-category': ['Leave Categories: Casual Leave, Sick Leave, Earned Leave, Maternity/Paternity', 'info'],
      'leave-assign': [`Leave Allocation: Annual quotas assigned for ${hrTotal} staff member${hrTotal === 1 ? '' : 's'}`, 'info'],
      'leave-request': [`Leave Requests: ${hrOnLeave} staff member${hrOnLeave === 1 ? '' : 's'} currently on approved leave today`, hrOnLeave > 0 ? 'warning' : 'info'],
      'attendance-list': [`Attendance Ledger: ${hrOnDuty} of ${hrTotal} staff on duty (${hrDutyPct}% attendance rate)`, 'info'],
      'attendance-report': ['Monthly Attendance Report generated for October 2026', 'info'],
      'salary-grade': ['Salary Grades: Executive Grade A to Support Grade E configured', 'info'],
      'manage-salary': ['Salary Management: Base salary, HRA, DA, and shift allowances active', 'info'],
      'disburse-salary-update': [`Disburse Salary: October payroll processed for ${hrTotal} employee${hrTotal === 1 ? '' : 's'}`, 'success'],
      'pay-slip': ['Pay Slips: Digital salary slips with PF and Tax breakdown ready for dispatch', 'info']
    };

    const [msg, type] = hrToastMap[action] || [`Human Resource: ${action}`, 'info'];
    showToast(msg, type);
  });

  // =========================================================================
  // DEPARTMENT SIDEBAR DROPDOWN & MANAGEMENT CONTROLLER
  // =========================================================================
  const defaultDepartments = [
    {
      id: 'DEPT-FO',
      name: 'Front Office & Concierge',
      code: 'DEPT-FO',
      head: 'Shraoshi Basak',
      staffCount: 2,
      location: 'Ground Floor Main Lobby',
      shift: '24/7 Continuous (3 Shifts)',
      desc: 'Guest check-in/out, concierge, VIP arrivals, baggage handling, and reservations.'
    },
    {
      id: 'DEPT-KIT',
      name: 'Culinary & Kitchen',
      code: 'DEPT-KIT',
      head: 'Piyush Barua',
      staffCount: 0,
      location: 'Main Kitchen Level -1',
      shift: 'Morning & Evening (2 Shifts)',
      desc: 'Fine dining preparation, banquets, buffet management, and culinary inventory.'
    },
    {
      id: 'DEPT-FNB',
      name: 'Food & Beverage / Restaurant',
      code: 'DEPT-FNB',
      head: 'Shraoshi Basak',
      staffCount: 0,
      location: 'Ground & Terrace Bar',
      shift: 'Morning & Evening (2 Shifts)',
      desc: 'Table service, Aurelia Bar & Lounge, in-room dining, and banqueting.'
    },
    {
      id: 'DEPT-HK',
      name: 'Housekeeping & Laundry',
      code: 'DEPT-HK',
      head: 'Piyush Barua',
      staffCount: 0,
      location: 'Floors 1-5 & Service Wing',
      shift: 'Morning & Evening (2 Shifts)',
      desc: 'Guest room sanitization, linen management, floor maintenance, and laundry operations.'
    },
    {
      id: 'DEPT-ENG',
      name: 'Engineering & Maintenance',
      code: 'DEPT-ENG',
      head: 'Piyush Barua',
      staffCount: 0,
      location: 'Basements & Tech Core',
      shift: '24/7 Continuous (3 Shifts)',
      desc: 'HVAC systems, electricals, plumbing, elevator maintenance, and safety compliance.'
    },
    {
      id: 'DEPT-SEC',
      name: 'Security & Operations',
      code: 'DEPT-SEC',
      head: 'Shraoshi Basak',
      staffCount: 0,
      location: 'Surveillance Hub & Gates',
      shift: '24/7 Continuous (3 Shifts)',
      desc: 'Perimeter surveillance, CCTV monitoring, access control, and fire safety systems.'
    }
  ];

  let hotelDepartments = window.location.pathname.includes('all_department') ? [] : defaultDepartments;
  try {
    if (!window.location.pathname.includes('all_department')) {
      if (!localStorage.getItem('aurelia_departments_two_v2')) {
        localStorage.setItem('aurelia_departments', JSON.stringify(defaultDepartments));
        localStorage.setItem('aurelia_departments_two_v2', 'true');
      } else {
        hotelDepartments = JSON.parse(localStorage.getItem('aurelia_departments')) || defaultDepartments;
      }
    }
  } catch (e) {
    hotelDepartments = window.location.pathname.includes('all_department') ? [] : defaultDepartments;
  }

  function getDepartmentLiveStaffCount(dept, staffList) {
    const deptMatchMap = {
      'DEPT-FO': ['front office', 'front desk'],
      'DEPT-KIT': ['culinary', 'kitchen'],
      'DEPT-FNB': ['food & beverage', 'restaurant', 'f&b'],
      'DEPT-HK': ['housekeeping', 'laundry'],
      'DEPT-ENG': ['engineering', 'maintenance'],
      'DEPT-SEC': ['security', 'operations']
    };
    const keywords = deptMatchMap[dept.code];
    if (keywords) {
      return staffList.filter(s => {
        const d = (s.department || '').toLowerCase();
        return keywords.some(kw => d.includes(kw));
      }).length;
    }
    const ownName = (dept.name || '').toLowerCase();
    const matched = staffList.filter(s => (s.department || '').toLowerCase() === ownName).length;
    return matched > 0 ? matched : (parseInt(dept.staffCount, 10) || 0);
  }

  function saveDepartments() {
    localStorage.setItem('aurelia_departments', JSON.stringify(hotelDepartments));
  }

  function mapDbDepartment(row) {
    return {
      id: parseInt(row.id, 10) || 0,
      code: row.code || '',
      name: row.name || '',
      head: row.head_name || 'Assigned Supervisor',
      staffCount: parseInt(row.staff_count, 10) || 0,
      location: row.location || 'Main Complex',
      shift: row.shift || 'Morning & Evening (2 Shifts)',
      desc: row.description || 'Operational hotel division.',
      status: row.status || 'Active',
      fromDb: true
    };
  }

  function loadDepartmentsFromApi(filterText = '') {
    const apiUrl = window.AureliaNotifications
      ? window.AureliaNotifications.resolveUrl('assets/api/departments.php')
      : 'assets/api/departments.php';

    $.ajax({
      url: apiUrl,
      method: 'GET',
      dataType: 'json',
      success: function (res) {
        if (res && res.success && Array.isArray(res.data)) {
          hotelDepartments = res.data.map(mapDbDepartment);
          renderDepartmentsGrid(filterText);
        }
      },
      error: function () {
        renderDepartmentsGrid(filterText);
      }
    });
  }

  function renderDepartmentsGrid(filterText = '') {
    const $grid = $('#modal-dept-grid');
    if (!$grid.length) return;

    const liveStaff = Storage.get(STORAGE_KEYS.STAFF, DEFAULT_STAFF) || DEFAULT_STAFF;
    hotelDepartments.forEach(d => {
      if (!d.fromDb && ['DEPT-FO', 'DEPT-KIT', 'DEPT-FNB', 'DEPT-HK', 'DEPT-ENG', 'DEPT-SEC'].includes(d.code)) {
        d.staffCount = getDepartmentLiveStaffCount(d, liveStaff);
      }
    });

    const query = (filterText || '').toLowerCase().trim();
    const filtered = hotelDepartments.filter(d =>
      d.name.toLowerCase().includes(query) ||
      d.code.toLowerCase().includes(query) ||
      d.head.toLowerCase().includes(query) ||
      d.location.toLowerCase().includes(query)
    );

    $('#modal-dept-count-badge').text(`${hotelDepartments.length} Departments`);
    $('#stat-dept-count').text(`${hotelDepartments.length} Wings`);
    const activeDepts = hotelDepartments.filter(d => String(d.status || 'Active').trim().toLowerCase() === 'active');
    const activePct = hotelDepartments.length ? Math.round((activeDepts.length / hotelDepartments.length) * 100) : 0;
    $('#stat-dept-active-pct').text(`${activePct}% Active`);

    const totalStaff = hotelDepartments.reduce((acc, d) => acc + (parseInt(d.staffCount) || 0), 0);
    $('#stat-dept-staff').text(`${totalStaff} Staff`);
    const avgDept = hotelDepartments.length ? (totalStaff / hotelDepartments.length).toFixed(1) : '0.0';
    $('#stat-dept-avg').text(`${avgDept} avg / dept`);

    const coverageDepts = activeDepts.filter(d => {
      const sh = String(d.shift || '').toLowerCase();
      return sh.includes('24/7') || sh.includes('continuous') || sh.includes('3 shift');
    });
    $('#stat-dept-coverage').text(`${coverageDepts.length} Unit${coverageDepts.length === 1 ? '' : 's'}`);
    const coverageNames = coverageDepts.map(d => String(d.name || '').split('&')[0].split('/')[0].trim()).filter(Boolean);
    $('#stat-dept-coverage-desc').text(
      coverageNames.length
        ? coverageNames.slice(0, 3).join(' • ') + (coverageNames.length > 3 ? ` +${coverageNames.length - 3}` : '')
        : 'No 24/7 units active'
    );

    if (hotelDepartments.length === 0) {
      $('#stat-dept-service-status').text('No Wings');
      $('#stat-dept-service-desc').text('No departments loaded');
    } else if (activeDepts.length === hotelDepartments.length) {
      $('#stat-dept-service-status').text('All Normal');
      $('#stat-dept-service-desc').text('● Zero service bottlenecks');
    } else {
      $('#stat-dept-service-status').text(`${activeDepts.length}/${hotelDepartments.length} Active`);
      $('#stat-dept-service-desc').text(`● ${hotelDepartments.length - activeDepts.length} wing(s) inactive`);
    }

    $('#modal-dept-footer-count').text(`Showing ${filtered.length} of ${hotelDepartments.length} departments`);

    if (filtered.length === 0) {
      $grid.empty();
      $('#modal-dept-empty').removeClass('hidden');
      return;
    }

    $('#modal-dept-empty').addClass('hidden');
    let html = '';

    const isTable = $grid.is('tbody') || $grid.closest('table').length > 0;
    const staffListUrl = window.AureliaNotifications ? window.AureliaNotifications.resolveUrl('human-resources/employee-list.php') : 'human-resources/employee-list.php';

    filtered.forEach(dept => {
      if (isTable) {
        html += `
          <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors border-b border-slate-100 dark:border-slate-800/80 last:border-b-0 group" data-code="${escapeHtml(dept.code)}" data-id="${escapeHtml(dept.id)}">
            <td class="py-2.5 sm:py-3 px-3">
              <div class="flex items-center space-x-2.5 min-w-0">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-[#14213D] to-[#FCA311] flex items-center justify-center text-white text-[11px] font-black shadow-2xs flex-shrink-0">
                  ${dept.code.replace('DEPT-', '').slice(0, 2)}
                </div>
                <div class="min-w-0">
                  <div class="font-bold text-slate-900 dark:text-white text-xs group-hover:text-[#FCA311] transition-colors truncate" title="${dept.name}">
                    ${dept.name}
                  </div>
                  <div class="text-[10px] text-slate-400 truncate max-w-[160px] sm:max-w-[190px]" title="${dept.desc || ''}">
                    ${dept.desc || 'Operational hotel division.'}
                  </div>
                </div>
              </div>
            </td>
            <td class="py-2.5 sm:py-3 px-2 whitespace-nowrap">
              <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-[#14213D] text-[#FCA311] inline-block">
                ${dept.code}
              </span>
            </td>
            <td class="py-2.5 sm:py-3 px-2.5 whitespace-nowrap">
              <div class="font-semibold text-slate-800 dark:text-slate-200 text-xs leading-tight">${dept.head}</div>
              <div class="text-[10px] text-slate-400 font-medium">Head of Dept</div>
            </td>
            <td class="py-2.5 sm:py-3 px-2 whitespace-nowrap text-center">
              <div class="inline-flex items-center justify-center space-x-1">
                <span class="font-black text-slate-900 dark:text-white text-xs">${dept.staffCount}</span>
                <span class="text-slate-400 text-[10px]">Staff</span>
              </div>
            </td>
            <td class="py-2.5 sm:py-3 px-2.5 whitespace-nowrap">
              <div class="flex items-center space-x-1 text-slate-600 dark:text-slate-300">
                <svg class="w-3 h-3 text-slate-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                </svg>
                <span class="text-[11px] truncate max-w-[140px]" title="${dept.location}">${dept.location}</span>
              </div>
            </td>
            <td class="py-2.5 sm:py-3 px-2 whitespace-nowrap">
              <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-medium bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 whitespace-nowrap">
                ${dept.shift || 'Standard (2 Shifts)'}
              </span>
            </td>
            <td class="py-2.5 sm:py-3 px-2 whitespace-nowrap text-center">
              ${(dept.status === 'Inactive' || dept.status === 'Not active' || dept.status === 'not-active')
            ? `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#b91c1c] text-white shadow-2xs">
                    Not active
                  </span>`
            : `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#15803d] text-white shadow-2xs">
                    Active
                  </span>`
          }
            </td>
            <td class="py-2.5 sm:py-3 px-3 whitespace-nowrap text-center">
              <div class="inline-flex items-center justify-end space-x-1.5">
                <a href="${staffListUrl}" class="inline-flex items-center space-x-1 px-2 py-1 rounded-md text-[11px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-[#FCA311] hover:text-black transition-all shadow-2xs" title="View staff assigned to this department">
                  <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                  </svg>
                  <span>Staff</span>
                </a>
                <button type="button" class="btn-delete-dept p-1 rounded-md text-red-500 hover:text-red-700 hover:bg-red-50 dark:hover:bg-red-950/40 transition-colors" data-code="${escapeHtml(dept.code)}" data-name="${escapeHtml(dept.name)}" data-id="${escapeHtml(dept.id)}" title="Delete Department">
                  <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                  </svg>
                </button>
              </div>
            </td>
          </tr>
        `;
      } else {
        html += `
          <div class="p-3.5 rounded-2xl bg-white dark:bg-slate-800/80 border border-slate-100 dark:border-slate-700/80 hover:border-[#FCA311] transition-all shadow-xs flex flex-col justify-between space-y-3 group">
            <div>
              <div class="flex items-center justify-between mb-1.5">
                <span class="px-2 py-0.5 rounded-md text-[10px] font-mono font-bold bg-[#14213D] text-[#FCA311]">${dept.code}</span>
                ${(dept.status === 'Inactive' || dept.status === 'Not active' || dept.status === 'not-active')
            ? `<span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#b91c1c] text-white shadow-2xs">
                      Not active
                    </span>`
            : `<span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#15803d] text-white shadow-2xs">
                      Active
                    </span>`
          }
              </div>
              <h4 class="text-xs font-bold text-slate-900 dark:text-white group-hover:text-[#FCA311] transition-colors leading-snug">
                ${dept.name}
              </h4>
              <p class="text-[11px] text-slate-400 mt-1 line-clamp-2 leading-relaxed">
                ${dept.desc || 'No description provided.'}
              </p>
            </div>

            <div class="pt-2 border-t border-slate-100 dark:border-slate-700/60 space-y-1.5 text-[11px]">
              <div class="flex items-center justify-between text-slate-500 dark:text-slate-400">
                <span class="text-[10px] font-medium uppercase tracking-wider">Head of Dept:</span>
                <span class="font-bold text-slate-700 dark:text-slate-200">${dept.head}</span>
              </div>
              <div class="flex items-center justify-between text-slate-500 dark:text-slate-400">
                <span class="text-[10px] font-medium uppercase tracking-wider">Staff Roster:</span>
                <span class="font-bold text-[#14213D] dark:text-amber-400">${dept.staffCount} Members</span>
              </div>
              <div class="flex items-center justify-between text-slate-500 dark:text-slate-400">
                <span class="text-[10px] font-medium uppercase tracking-wider">Station:</span>
                <span class="text-slate-600 dark:text-slate-300 font-medium truncate max-w-[140px] text-right" title="${dept.location}">${dept.location}</span>
              </div>
            </div>
          </div>
        `;
      }
    });

    $grid.html(html);
  }

  // Delete Department Handler
  $(document).on('click', '.btn-delete-dept', function (e) {
    e.preventDefault();
    e.stopPropagation();
    const id = parseInt($(this).data('id'), 10) || 0;
    const code = $(this).data('code');
    const name = $(this).data('name');
    if (!confirm(`Are you sure you want to delete the department "${name}" (${code})?`)) return;

    const apiUrl = window.AureliaNotifications
      ? window.AureliaNotifications.resolveUrl('assets/api/departments.php')
      : 'assets/api/departments.php';

    $.ajax({
      url: apiUrl,
      method: 'POST',
      data: { action: 'delete', id: id },
      dataType: 'json',
      success: function (res) {
        if (res && res.success) {
          if (typeof window.AureliaNotifications !== 'undefined') {
            window.AureliaNotifications.push({
              title: 'Department Removed',
              description: `Department "${name}" (${code}) was removed from operations.`,
              category: 'System',
              module: 'Departments',
              recordId: code,
              actionLabel: 'View Departments',
              actionUrl: 'department/all_department.php',
              important: true,
              dedupeKey: `dept-del-${code}`
            });
          }
          showToast(`Department "${name}" removed.`, 'success');
          loadDepartmentsFromApi($('#modal-dept-search').val());
        } else {
          showToast((res && res.message) || 'Failed to delete department.', 'error');
        }
      },
      error: function (xhr) {
        const msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Server error while deleting.';
        showToast(msg, 'error');
      }
    });
  });

  // Toggle Department Dropdown in Sidebar
  $('#btn-nav-dept').on('click', function (e) {
    e.preventDefault();
    e.stopPropagation();

    // If sidebar is collapsed, auto-expand sidebar first
    if ($('#app-sidebar').hasClass('is-collapsed')) {
      $('#btn-sidebar-collapse').trigger('click');
    }

    const $submenu = $('#submenu-department');
    const $chevron = $('#chevron-nav-dept');
    const isExpanded = !$submenu.hasClass('hidden');

    if (isExpanded) {
      $submenu.addClass('hidden');
      $chevron.removeClass('rotate-90');
      $(this).removeClass('active');
    } else {
      $submenu.removeClass('hidden');
      $chevron.addClass('rotate-90');
      $(this).addClass('active');
    }
  });

  // Department Sub-items Click Handlers
  $('.dept-sub-item').on('click', function (e) {
    const action = $(this).data('action');
    const resolveUrl = window.AureliaNotifications ? window.AureliaNotifications.resolveUrl : (p) => p;

    if (action === 'all-department') {
      if (window.location.pathname.includes('all_department')) {
        e.preventDefault();
        renderDepartmentsGrid();
      } else {
        window.location.href = resolveUrl('department/all_department.php');
      }
    } else if (action === 'add-department') {
      if (window.location.pathname.includes('add_department')) {
        e.preventDefault();
        $('#input-dept-name').focus();
      } else {
        window.location.href = resolveUrl('department/add_department.php');
      }
    }
  });

  // Open Add Department from inside All Department
  $('#btn-open-add-dept-from-list').on('click', function () {
    const resolveUrl = window.AureliaNotifications ? window.AureliaNotifications.resolveUrl : (p) => p;
    window.location.href = resolveUrl('department/add_department.php');
  });

  // Toggle Billing Dropdown in Sidebar
  $(document).on('click', '#btn-nav-billing', function (e) {
    e.preventDefault();
    e.stopPropagation();

    // If sidebar is collapsed, auto-expand sidebar first
    if ($('#app-sidebar').hasClass('is-collapsed')) {
      $('#btn-sidebar-collapse').trigger('click');
    }

    const $submenu = $('#submenu-billing');
    const $chevron = $('#chevron-nav-billing');
    const isExpanded = !$submenu.hasClass('hidden');

    if (isExpanded) {
      $submenu.addClass('hidden');
      $chevron.removeClass('rotate-90');
      $(this).removeClass('active');
    } else {
      $submenu.removeClass('hidden');
      $chevron.addClass('rotate-90');
      $(this).addClass('active');
    }
  });

  // Billing Sub-items Click Handlers
  $(document).on('click', '.billing-sub-item', function (e) {
    const action = $(this).data('action');
    const resolveUrl = window.AureliaNotifications ? window.AureliaNotifications.resolveUrl : (p) => p;
    if (action === 'add-bill') {
      e.preventDefault();
      if (!window.location.pathname.includes('add-bill')) {
        window.location.href = resolveUrl('billing-management/add-bill.php');
      }
    } else if (action === 'billing-details') {
      e.preventDefault();
      if (window.location.pathname.includes('billing-details')) {
        renderBillingHistory();
      } else {
        window.location.href = resolveUrl('billing-management/billing-details.php');
      }
    }
  });

  // Search Departments
  $('#modal-dept-search').on('input', function () {
    renderDepartmentsGrid($(this).val());
  });

  // Handle Form Submit for Adding Department
  $('#form-add-department').on('submit', function (e) {
    e.preventDefault();

    const $form = $(this);
    const $btn = $form.find('button[type="submit"]');
    const name = $('#input-dept-name').val().trim();
    const code = ($('#input-dept-code').val().trim() || ('DEPT-' + name.slice(0, 3).toUpperCase())).toUpperCase();
    const head = $('#input-dept-head').val().trim() || 'Assigned Supervisor';

    if (!name) {
      showToast('Department name is required.', 'error');
      return;
    }

    const apiUrl = window.AureliaNotifications
      ? window.AureliaNotifications.resolveUrl('assets/api/departments.php')
      : 'assets/api/departments.php';

    $btn.prop('disabled', true).text('Saving...');
    $.ajax({
      url: apiUrl,
      method: 'POST',
      data: $form.serialize(),
      dataType: 'json',
      success: function (res) {
        if (res && res.success) {
          if (typeof window.AureliaNotifications !== 'undefined') {
            window.AureliaNotifications.push({
              title: 'Department Created',
              description: `New department "${name}" (${code}) headed by ${head}.`,
              category: 'System',
              module: 'Departments',
              recordId: code,
              actionLabel: 'View Departments',
              actionUrl: 'department/all_department.php',
              important: false,
              dedupeKey: `dept-add-${code}`
            });
          }

          $form[0].reset();
          showToast(`Department "${name}" saved to MySQL!`, 'success');

          const targetUrl = window.AureliaNotifications
            ? window.AureliaNotifications.resolveUrl('department/all_department.php')
            : 'department/all_department.php';
          setTimeout(() => {
            window.location.href = targetUrl;
          }, 500);
        } else {
          showToast((res && res.message) || 'Failed to save department.', 'error');
        }
      },
      error: function (xhr) {
        const msg = (xhr.responseJSON && xhr.responseJSON.message)
          ? xhr.responseJSON.message
          : 'Server error while saving department.';
        showToast(msg, 'error');
      },
      complete: function () {
        $btn.prop('disabled', false).text('Save Department');
      }
    });
  });

  $(window).on('hashchange', function () {
    const isNotifRoute = $('#section-notifications').length > 0 || window.location.pathname.toLowerCase().includes('notification');
    const hash = window.location.hash.replace('#', '') || (isNotifRoute ? 'notifications' : 'dashboard');
    switchSection(hash);
  });

  // Mobile Drawer Toggle
  function openSidebar() {
    $('#mobile-quick-popup').addClass('hidden');
    $('#app-sidebar').removeClass('-translate-x-full is-collapsed');
    $('#mobile-drawer-backdrop').removeClass('hidden');
    $('body').addClass('overflow-hidden lg:overflow-auto sidebar-open');
    if ($(window).width() < 1024) {
      $('#btn-sidebar-collapse').find('svg').css('transform', 'rotate(0deg)');
      $('#btn-sidebar-collapse').attr('title', 'Close sidebar');
      const curTheme = typeof getSavedTheme === 'function' ? getSavedTheme() : { sidebarBg: '#494D5F' };
      const curLight = isColorLight(curTheme.sidebarBg);
      const curCol = curLight ? '#000000' : '#FFFFFF';
      $('#btn-sidebar-collapse').css('color', curCol);
      $('#btn-sidebar-collapse svg, #btn-sidebar-collapse svg path').css({ 'color': curCol, 'stroke': curCol }).attr('stroke', curCol);
    }
  }

  function closeSidebar() {
    $('#app-sidebar').addClass('-translate-x-full');
    $('#mobile-drawer-backdrop').addClass('hidden');
    $('body').removeClass('overflow-hidden lg:overflow-auto sidebar-open');
    if ($(window).width() < 1024) {
      $('#btn-sidebar-collapse').find('svg').css('transform', 'rotate(180deg)');
      $('#btn-sidebar-collapse').attr('title', 'Open sidebar');
    }
  }

  $(document).on('click', '.btn-sidebar-trigger', openSidebar);
  $(document).on('click', '#mobile-drawer-backdrop, #btn-sidebar-close-mobile', closeSidebar);

  // Mobile 3-Lines User Menu Drawer (Pure Path / Image 1 style: Notifications, Settings, Profile ONLY)
  function openMobileUserMenu() {
    $('#mobile-user-menu-backdrop').removeClass('hidden');
    $('#mobile-user-menu-drawer').removeClass('-translate-x-full translate-x-full').addClass('translate-x-0');
    $('body').addClass('overflow-hidden');
  }

  function closeMobileUserMenu() {
    $('#mobile-user-menu-drawer').removeClass('translate-x-0').addClass('translate-x-full');
    $('#mobile-user-menu-backdrop').addClass('hidden');
    $('body').removeClass('overflow-hidden');
  }

  $(document).on('click', '#btn-mobile-more', function (e) {
    e.preventDefault();
    e.stopPropagation();
    openMobileUserMenu();
  });

  $(document).on('click', '#btn-close-mobile-user-menu, #mobile-user-menu-backdrop', function (e) {
    e.preventDefault();
    closeMobileUserMenu();
  });

  $(document).on('click', '#menu-item-notifications', function (e) {
    e.preventDefault();
    e.stopPropagation();
    closeMobileUserMenu();
    setTimeout(() => {
      if (window.AureliaNotifications && typeof window.AureliaNotifications.openDropdown === 'function') {
        window.AureliaNotifications.openDropdown();
      }
    }, 150);
  });

  $(document).on('click', '#menu-item-settings', function (e) {
    e.preventDefault();
    closeMobileUserMenu();
    setTimeout(() => {
      window.location.hash = 'settings';
      if (typeof switchSection === 'function') {
        switchSection('settings');
      } else {
        $('#btn-top-settings').trigger('click');
      }
    }, 150);
  });

  $(document).on('click', '#menu-item-profile', function (e) {
    e.preventDefault();
    closeMobileUserMenu();
    setTimeout(() => {
      if (typeof openUserProfileModal === 'function') {
        openUserProfileModal();
      } else {
        $('#topbar-profile-container button, #user-profile-capsule').first().trigger('click');
      }
    }, 150);
  });

  // Auto-close mobile drawer when tapping any navigation link
  $(document).on('click', '#app-sidebar a, #app-sidebar .nav-link, #app-sidebar .hr-sub-item, #app-sidebar .dept-sub-item', function () {
    if ($(window).width() < 1024 && !$(this).is('#btn-nav-hr, #btn-nav-dept, #btn-nav-billing, #btn-sub-leave-mgmt, #btn-sub-payroll')) {
      closeSidebar();
    }
  });

  // Sidebar Collapse / Mobile Drawer Toggle
  let sidebarCollapsed = false;
  $(document).on('click', '#btn-sidebar-collapse', function (e) {
    e.preventDefault();
    e.stopPropagation();

    // On mobile (< 1024px), toggle slide drawer open / closed
    if ($(window).width() < 1024) {
      if ($('#app-sidebar').hasClass('-translate-x-full')) {
        openSidebar();
      } else {
        closeSidebar();
      }
      return;
    }

    // On Desktop, toggle between full width (lg:w-68) and compact icon width (is-collapsed)
    sidebarCollapsed = !sidebarCollapsed;
    if (sidebarCollapsed) {
      $('#app-sidebar').addClass('is-collapsed').removeClass('lg:w-68');
      $(this).find('svg').css('transform', 'rotate(180deg)');
      $(this).attr('title', 'Expand sidebar');
    } else {
      $('#app-sidebar').removeClass('is-collapsed').addClass('lg:w-68');
      $(this).find('svg').css('transform', 'rotate(0deg)');
      $(this).attr('title', 'Collapse sidebar');
    }
  });

  // Set initial chevron position on mobile
  if ($(window).width() < 1024) {
    $('#btn-sidebar-collapse').find('svg').css('transform', 'rotate(180deg)');
    $('#btn-sidebar-collapse').attr('title', 'Open sidebar');
  }

  $(window).on('resize', function () {
    if ($(window).width() >= 1024) {
      $('#app-sidebar').removeClass('-translate-x-full');
      $('#mobile-drawer-backdrop').addClass('hidden');
      $('body').removeClass('overflow-hidden sidebar-open');
      if (sidebarCollapsed) {
        $('#btn-sidebar-collapse').find('svg').css('transform', 'rotate(180deg)');
      } else {
        $('#btn-sidebar-collapse').find('svg').css('transform', 'rotate(0deg)');
      }
    } else {
      if ($('#app-sidebar').hasClass('-translate-x-full')) {
        $('body').removeClass('sidebar-open');
        $('#btn-sidebar-collapse').find('svg').css('transform', 'rotate(180deg)');
      } else {
        $('body').addClass('sidebar-open');
        $('#btn-sidebar-collapse').find('svg').css('transform', 'rotate(0deg)');
      }
    }
  });

  // Theme Setup (Set to light mode by default)
  $('html').removeClass('dark').addClass('light');
  localStorage.setItem('finset_theme', 'light');

  // Help Modal & Logout
  $('#btn-sidebar-help').on('click', function () {
    showToast('Hotel Aurelia POS Guide: Use Dashboard for overview, Transactions for live billing.', 'info');
  });

  $('#btn-sidebar-logout').on('click', function (e) {
    e.preventDefault();
    if (window.Auth && typeof window.Auth.showLogoutConfirmation === 'function') {
      window.Auth.showLogoutConfirmation();
    }
  });

  // Global Date Range & Presets Handler (Single Date Picker: From Date -> Today)
  function getTodayDateStr() {
    const now = new Date();
    const y = now.getFullYear();
    const m = String(now.getMonth() + 1).padStart(2, '0');
    const d = String(now.getDate()).padStart(2, '0');
    return `${y}-${m}-${d}`;
  }

  function formatOrdinalDate(dateObj, shortMonth = false) {
    const d = dateObj instanceof Date ? dateObj : new Date(dateObj);
    if (isNaN(d.getTime())) return '';
    const day = d.getDate();
    const rem100 = day % 100;
    const suffix = (rem100 >= 11 && rem100 <= 13)
      ? 'th'
      : ({ 1: 'st', 2: 'nd', 3: 'rd' }[day % 10] || 'th');
    const monthNames = shortMonth
      ? ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']
      : ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    return `${day}${suffix} ${monthNames[d.getMonth()]}, ${d.getFullYear()}`;
  }
  window.formatAureliaOrdinalDate = formatOrdinalDate;

  // Ensure global "To" date inputs default to today's actual date instead of stale October sample date
  $('#input-global-date-to, #input-graph-date-to').val(getTodayDateStr());

  function formatPeriodDateLabel(d1, d2) {
    const l1 = d1.toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' });
    const l2 = d2 ? d2.toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' }) : 'Today';
    return `${l1} to ${l2}`;
  }

  let _activeAnalyticsRange = null;

  function applyDateRangeToDashboard(fromStr, toStr) {
    if (!fromStr) return;
    const todayStr = getTodayDateStr();
    if (!toStr) {
      toStr = $('#input-global-date-to').val() || todayStr;
    }
    let d1 = new Date(fromStr);
    let d2 = new Date(toStr);
    if (d1 > d2) {
      const tmp = d1; d1 = d2; d2 = tmp;
      const tmpStr = fromStr; fromStr = toStr; toStr = tmpStr;
    }

    $('#input-global-date-from, #input-graph-date-from').val(fromStr);
    $('#input-global-date-to, #input-graph-date-to').val(toStr);

    const displayLabel = formatPeriodDateLabel(d1, d2);

    renderMoneyFlowChart();
    renderDashboard();
    if (typeof _activeAnalyticsRange !== 'undefined') {
      _activeAnalyticsRange = { from: fromStr, to: toStr };
    }
    if ($('#section-analytics').length && !$('#section-analytics').hasClass('hidden') && typeof updateReportSummary === 'function') {
      updateReportSummary(fromStr, toStr);
    }
    showToast(`Dashboard updated for ${displayLabel}.`, 'success');
  }

  $('#input-global-date-from, #input-graph-date-from, #input-global-date-to, #input-graph-date-to').on('change', function () {
    const fromStr = $('#input-global-date-from').val() || $('#input-graph-date-from').val();
    const toStr = $('#input-global-date-to').val() || $('#input-graph-date-to').val() || getTodayDateStr();
    if (fromStr && toStr) {
      applyDateRangeToDashboard(fromStr, toStr);
    }
  });

  // Live Calendar Symbols & Date Input Click -> Open date picker popup
  $(document).on('click', '.calendar-icon-trigger', function (e) {
    e.preventDefault();
    e.stopPropagation();
    const $capsule = $(this).closest('.calendar-range-capsule');
    const $inputs = $capsule.find('input[type="date"]:not(.hidden)');
    const allTriggers = $capsule.find('.calendar-icon-trigger');
    const triggerIndex = allTriggers.index(this);
    const targetInput = (triggerIndex === 1 && $inputs.length > 1) ? $inputs[1] : $inputs[0];
    if (targetInput) {
      if (typeof targetInput.showPicker === 'function') {
        try {
          targetInput.showPicker();
        } catch (err) {
          targetInput.focus();
        }
      } else {
        targetInput.focus();
      }
    }
  });

  $(document).on('click', '.date-picker-input', function (e) {
    if (typeof this.showPicker === 'function') {
      try {
        this.showPicker();
      } catch (err) { }
    }
  });

  // Quick action navigation
  $(document).on('click', '.quick-nav-bill', function (e) {
    e.preventDefault();
    const isBillingPage = window.location.pathname.includes('add-bill') || window.location.pathname.includes('billing');
    if (isBillingPage && typeof clearBillForm === 'function') {
      clearBillForm();
      switchBillingSubtab('create');
      showToast('New blank bill initialized.', 'info');
      const $form = $('#form-create-bill');
      if ($form.length) {
        $('html, body').animate({ scrollTop: $form.offset().top - 80 }, 250);
      }
    } else {
      window.location.hash = 'billing';
      switchSection('billing');
      switchBillingSubtab('create');
    }
  });

  $('.nav-to-billing-history').on('click', function () {
    window.location.hash = 'billing';
    switchSection('billing');
    switchBillingSubtab('history');
  });

  // Generic Modal Close
  $('.btn-close-modal').on('click', function () {
    $(this).closest('.fixed').addClass('hidden');
  });

  $('.fixed').on('click', function (e) {
    if ($(e.target).is(this)) {
      $(this).addClass('hidden');
    }
  });

  // Reset Sample Data Trigger
  $('#btn-trigger-reset').on('click', function () {
    $('#modal-reset-data').removeClass('hidden');
  });

  $('#btn-confirm-reset-action').on('click', function () {
    initializeSampleData(true);
    $('#modal-reset-data').addClass('hidden');
    if (window.AureliaNotifications) {
      window.AureliaNotifications.push({
        title: 'System Sample Data Reset',
        description: 'All hotel baseline sample records were restored to October 2026 defaults.',
        category: 'System',
        module: 'Data Management',
        recordId: 'SYS-RESET',
        actionLabel: 'View Dashboard',
        actionUrl: 'index.php#dashboard',
        important: true,
        critical: true
      });
    }
    showToast('Sample data reset to baseline.', 'success');
    renderSidebarBadges();
    const currentHash = window.location.hash.replace('#', '') || 'dashboard';
    switchSection(currentHash);
  });

  function openConfirmDeleteModal(message, onConfirm) {
    $('#confirm-delete-message').text(message);
    pendingDeleteCallback = onConfirm;
    $('#modal-confirm-delete').removeClass('hidden');
  }

  $('#btn-confirm-delete-action').on('click', function () {
    if (typeof pendingDeleteCallback === 'function') {
      pendingDeleteCallback();
      pendingDeleteCallback = null;
    }
    $('#modal-confirm-delete').addClass('hidden');
  });

  function renderSidebarBadges() {
    const rawMenu = Storage.get(STORAGE_KEYS.MENU, []);
    const storedOrders = Storage.get(STORAGE_KEYS.ORDERS, null);
    const rawCustomers = Storage.get(STORAGE_KEYS.CUSTOMERS, []);

    const menu = (rawMenu && rawMenu.length) ? rawMenu : DEFAULT_MENU_ITEMS;
    const orders = Array.isArray(storedOrders) ? storedOrders : DEFAULT_ORDERS;
    const customers = (rawCustomers && rawCustomers.length) ? rawCustomers : DEFAULT_CUSTOMERS;

    // Count only active/pending orders and hide badge when all orders are completed or cancelled
    const pendingOrdersCount = orders.filter(o => {
      const st = String((o && o.status) || '').trim().toLowerCase();
      return st !== '' && st !== 'completed' && st !== 'cancelled' && st !== 'canceled';
    }).length;

    const $orderBadge = $('#badge-pending-orders');
    $orderBadge.text(pendingOrdersCount);
    $orderBadge.toggleClass('hidden', pendingOrdersCount === 0);
    $('#badge-menu-count').text(menu.length);
    $('#badge-customers-count').text(customers.length);
  }
  window.renderSidebarBadges = renderSidebarBadges;

  function syncSidebarBadgesFromApi() {
    if (window.Auth && typeof window.Auth.isAuthenticated === 'function' && !window.Auth.isAuthenticated()) {
      return;
    }
    const pathLower = (window.location.pathname || '').toLowerCase();
    const targets = [
      {
        selector: '#badge-pending-orders',
        skip: pathLower.includes('order.php') || pathLower.includes('order.html') || pathLower.endsWith('/order'),
        flag: '__aureliaOrdersBadgeSynced',
        url: getOrdersApiUrl(),
        storageKey: STORAGE_KEYS.ORDERS,
        mapper: mapApiOrder
      },
      {
        selector: '#badge-menu-count',
        skip: pathLower.includes('menu.php') || pathLower.includes('menu.html') || pathLower.endsWith('/menu'),
        flag: '__aureliaMenuBadgeSynced',
        url: getMenuApiUrl(),
        storageKey: STORAGE_KEYS.MENU,
        mapper: mapApiMenuItem
      },
      {
        selector: '#badge-customers-count',
        skip: pathLower.includes('customer.php') || pathLower.includes('customer.html') || pathLower.endsWith('/customer'),
        flag: '__aureliaCustomersBadgeSynced',
        url: getCustomersApiUrl(),
        storageKey: STORAGE_KEYS.CUSTOMERS,
        mapper: mapApiCustomer
      }
    ];
    targets.forEach(cfg => {
      if (!$(cfg.selector).length || cfg.skip || window[cfg.flag]) return;
      window[cfg.flag] = true;
      $.ajax({
        url: cfg.url,
        method: 'GET',
        dataType: 'json',
        success: function (res) {
          if (res && res.success && Array.isArray(res.data)) {
            Storage.set(cfg.storageKey, res.data.map(cfg.mapper));
            renderSidebarBadges();
          }
        }
      });
    });
  }

  // =========================================================================
  // 4. DASHBOARD ENGINE (Matches FinSet Screenshot Exactly)
  // =========================================================================

  function animateBillingMetrics(bills = Storage.get(STORAGE_KEYS.BILLS) || []) {
    syncGstRateLabels();
    const totalBillingVal = bills.reduce((sum, b) => sum + (Number(b.grandTotal) || 0), 0);
    const totalTaxVal = bills.reduce((sum, b) => sum + (Number(b.taxAmount) || 0), 0);
    const invoiceCount = bills.length;
    const avgBillVal = invoiceCount > 0 ? totalBillingVal / invoiceCount : 0;

    animateNumber('#stat-total-billing, #stat-total-balance', totalBillingVal, {
      duration: 1200,
      decimals: 2,
      prefix: '₹',
      decimalClass: 'text-slate-400 font-normal'
    });
    animateNumber('#stat-billing-growth', 12.1, { duration: 900, decimals: 1, prefix: '↑ ', suffix: '%', useLocale: false });
    animateNumber('#stat-billing-count', invoiceCount, { duration: 900, decimals: 0, suffix: ' Settled', useLocale: false });
    animateNumber('#stat-billing-tax', totalTaxVal, {
      duration: 1100,
      decimals: 2,
      prefix: '₹',
      decimalClass: 'text-slate-400 font-normal'
    });
    if ($('#stat-billing-avg').length) {
      $('#stat-billing-avg').text('Avg ' + formatMoney(avgBillVal));
    }
  }

  function animateProfitMetrics() {
    const currentIncome = 85000;
    const currentExpense = 62220;
    const calculatedProfit = currentIncome - currentExpense;
    const profitMargin = ((calculatedProfit / currentIncome) * 100).toFixed(1);

    animateNumber('#stat-calculated-profit', calculatedProfit, {
      duration: 1200,
      decimals: 2,
      prefix: '₹',
      decimalClass: 'text-emerald-600/70 dark:text-emerald-400/70 font-normal'
    });
    animateNumber('#stat-profit-margin', Number(profitMargin), {
      duration: 1000,
      decimals: 1,
      prefix: '+',
      suffix: '% Profit',
      useLocale: false
    });
    animateNumber('#stat-income-display, #stat-income', currentIncome, {
      duration: 1100,
      decimals: 2,
      prefix: '₹',
      decimalClass: 'text-slate-400 font-normal'
    });
    animateNumber('#stat-income-growth', 6.3, { duration: 900, decimals: 1, prefix: '↑ ', suffix: '%', useLocale: false });
    animateNumber('#stat-expense-display, #stat-expense', currentExpense, {
      duration: 1100,
      decimals: 2,
      prefix: '₹',
      decimalClass: 'text-slate-400 font-normal'
    });
    animateNumber('#stat-expense-growth', 2.4, { duration: 900, decimals: 1, prefix: '↑ ', suffix: '%', useLocale: false });
  }

  function animateStaffMetrics() {
    const staffList = Storage.get(STORAGE_KEYS.STAFF, DEFAULT_STAFF) || DEFAULT_STAFF;
    const totalEmployees = staffList.length;
    const onDutyEmployees = staffList.filter(s => s.status === 'On Duty').length;
    const onLeaveEmployees = totalEmployees - onDutyEmployees;
    const attendancePct = totalEmployees > 0 ? (onDutyEmployees / totalEmployees) * 100 : 0;
    const deptCount = new Set(staffList.map(s => s.department).filter(Boolean)).size;

    animateNumber('#stat-total-employee, #stat-total-savings', totalEmployees, {
      duration: 900,
      decimals: 0,
      suffix: 'Staff',
      suffixClass: 'text-slate-400 font-semibold text-lg ml-1.5'
    });
    animateNumber('#stat-employee-onduty', onDutyEmployees, { duration: 900, decimals: 0, prefix: '● ', suffix: ' On Duty' });
    animateNumber('#stat-employee-attendance', attendancePct, { duration: 900, decimals: 1, suffix: '%', useLocale: false });
    animateNumber('#stat-employee-leave', onLeaveEmployees, { duration: 900, decimals: 0, suffix: ' Staff' });
    if ($('#stat-employee-depts').length) {
      $('#stat-employee-depts').text(`${deptCount} ${deptCount === 1 ? 'Dept' : 'Depts'}`);
    }
  }

  function renderDashboard() {
    const bills = Storage.get(STORAGE_KEYS.BILLS) || [];
    const orders = Storage.get(STORAGE_KEYS.ORDERS) || [];

    // Format top 3 cards with smooth count-up animation
    animateBillingMetrics(bills);
    animateProfitMetrics();
    animateStaffMetrics();

    // Render Charts (Row 2: Cascades from top to bottom at 200ms)
    renderMoneyFlowChart();
    renderBudgetDoughnutChart();

    // Render Live Login & Device Sessions from MySQL sessions
    loadDeviceSessionsFromApi(true);

    // Render Saving Goals (Row 3: Cascades at 400ms)
    renderSavingGoals();

    // Keep User Login & Device Activity height synced to Unpaid Salaries
    requestAnimationFrame(syncDeviceActivityCardHeight);

    // Update Badges
    renderSidebarBadges();

    // Initialize/refresh scroll-driven observer for dashboard cards
    initDashboardScrollAnimations();
  }

  // =========================================================================
  // UNPAID SALARY ENGINE (Bottom Right Card in Dashboard)
  // Calculates employee salary who's salary is not paid till now
  // =========================================================================

  function renderSavingGoals() {
    const unpaidRows = [
      { id: 'EMP-2026-01', name: 'Ananya Sen', department: 'Front Office', salary: 35360 },
      { id: 'EMP-2026-02', name: 'Rohan Mehta', department: 'Front Office', salary: 48500 }
    ];
    const storedStaff = Storage.get(STORAGE_KEYS.STAFF, []);
    const staffList = (Array.isArray(storedStaff) && storedStaff.length)
      ? storedStaff
      : unpaidRows;
    const pendingCount = staffList.length;
    const totalUnpaid = staffList.reduce((sum, emp) => {
      const preset = unpaidRows.find(r => r.id === emp.id || r.name === emp.name);
      return sum + (preset ? preset.salary : (Number(emp.salary) || 35000));
    }, 0);

    const bucketMap = {
      culinary: { count: 0, val: 0 },
      frontoffice: { count: 0, val: 0 },
      fnb: { count: 0, val: 0 }
    };
    staffList.forEach(emp => {
      const preset = unpaidRows.find(r => r.id === emp.id || r.name === emp.name);
      const amt = preset ? preset.salary : (Number(emp.salary) || 35000);
      const dept = (emp.department || '').toLowerCase();
      if (dept.includes('culinary') || dept.includes('kitchen')) {
        bucketMap.culinary.count += 1;
        bucketMap.culinary.val += amt;
      } else if (dept.includes('food') || dept.includes('beverage') || dept.includes('f&b')) {
        bucketMap.fnb.count += 1;
        bucketMap.fnb.val += amt;
      } else {
        bucketMap.frontoffice.count += 1;
        bucketMap.frontoffice.val += amt;
      }
    });

    $('#unpaid-pending-subtitle').text(`${pendingCount} Employee${pendingCount === 1 ? '' : 's'} Pending • Oct 2026 Batch`);
    $('#unpaid-pending-badge-text').text(`${pendingCount} Pending`);
    $('#unpaid-pool-summary').text(`100% of ₹${totalUnpaid.toLocaleString('en-IN')} Batch`);
    $('#btn-disburse-all-label').text(`Disburse All Pending Salaries (${pendingCount})`);

    // 1. Animate Total Unpaid Salary KPI
    if ($('#stat-total-unpaid-salary').length) {
      animateNumber('#stat-total-unpaid-salary', totalUnpaid, {
        duration: 900,
        delay: 350,
        prefix: '₹'
      });
    }

    const groups = ['culinary', 'frontoffice', 'fnb'].map(id => {
      const b = bucketMap[id];
      const pct = totalUnpaid > 0 ? Math.round((b.val / totalUnpaid) * 100) : 0;
      return { id, count: b.count, val: b.val, pct, width: pct };
    });

    groups.forEach((g, idx) => {
      $(`#goal-count-${g.id}`).text(`(${g.count} Staff)`);

      // 1. Animate department unpaid amount in top-to-bottom order
      if ($(`#goal-val-${g.id}`).length) {
        animateNumber(`#goal-val-${g.id}`, g.val, {
          duration: 900,
          delay: 400 + (idx * 80),
          prefix: '₹'
        });
      }

      // 2. Animate progress bar width and internal percentage
      const $bar = $(`#goal-bar-${g.id}`);
      if ($bar.length) {
        $bar.css({ width: g.width === 0 ? '28px' : '0%', minWidth: g.width === 0 ? '28px' : '0px', transition: 'none' });
        setTimeout(() => {
          $bar.css({ width: g.width + '%', minWidth: g.width === 0 ? '28px' : '0px', transition: 'width 1s cubic-bezier(0.16, 1, 0.3, 1)' });
          animateNumber($bar, g.pct, {
            duration: 900,
            delay: 0,
            suffix: '%',
            useLocale: false
          });
        }, 400 + (idx * 80));
      }
    });
  }

  // =========================================================================
  // SCROLL-DRIVEN NUMBER SCROLLING ENGINE FOR DASHBOARD
  // (Disabled: Numbers animate strictly on page reload / navigation, NEVER on scroll)
  // =========================================================================

  function initDashboardScrollAnimations() {
    // Intentionally disabled so numbers stay rock-solid and do not fluctuate when scrolling up/down
    if (window.dashboardIntersectionObserver) {
      window.dashboardIntersectionObserver.disconnect();
      window.dashboardIntersectionObserver = null;
    }
  }

  // Range-driven chart generator for Money Flow Area Graph
  function generateChartDataForRange(fromStr, toStr, account) {
    let d1 = new Date(fromStr);
    let d2 = new Date(toStr);
    if (isNaN(d1.getTime())) d1 = new Date('2026-01-01');
    if (isNaN(d2.getTime())) d2 = new Date();
    if (d1 > d2) { const t = d1; d1 = d2; d2 = t; }

    const diffTime = d2.getTime() - d1.getTime();
    const diffDays = Math.round(diffTime / (1000 * 3600 * 24));

    let labels = [];
    let income = [];
    let expense = [];

    if (diffDays <= 1) {
      // Intraday (hourly breakdown)
      labels = ['08:00', '11:00', '14:00', '17:00', '20:00', '23:00'];
      income = [1200, 3400, 5600, 4200, 7800, 3100];
      expense = [900, 2100, 4800, 3800, 6200, 2400];
    } else if (diffDays <= 14) {
      // Day by day
      let cur = new Date(d1);
      while (cur <= d2) {
        labels.push(cur.toLocaleDateString('en-GB', { day: '2-digit', month: 'short' }));
        cur.setDate(cur.getDate() + 1);
      }
      const seedInc = [4200, 6100, 5800, 8900, 7400, 9600, 8200, 7100, 8500, 6400, 9100, 8300, 9700, 8800];
      const seedExp = [3500, 5400, 5100, 7800, 6900, 8200, 7500, 6300, 7900, 5900, 8200, 7400, 8900, 7900];
      income = labels.map((_, i) => seedInc[i % seedInc.length]);
      expense = labels.map((_, i) => seedExp[i % seedExp.length]);
    } else if (diffDays <= 60) {
      // 7-day intervals
      let cur = new Date(d1);
      while (cur <= d2) {
        let next = new Date(cur);
        next.setDate(next.getDate() + 6);
        if (next > d2) next = new Date(d2);
        const l1 = cur.toLocaleDateString('en-GB', { day: 'numeric', month: 'short' });
        const l2 = next.toLocaleDateString('en-GB', { day: 'numeric', month: 'short' });
        labels.push(l1 === l2 ? l1 : l1 + ' - ' + l2);
        cur.setDate(cur.getDate() + 7);
      }
      const seedInc = [12500, 16800, 14200, 19500, 18300, 15900, 17200, 19100];
      const seedExp = [10200, 14500, 13100, 17200, 16400, 14100, 15500, 16900];
      income = labels.map((_, i) => seedInc[i % seedInc.length]);
      expense = labels.map((_, i) => seedExp[i % seedExp.length]);
    } else {
      // Month by month (Jan - Jul defaults to exact screenshot data)
      let cur = new Date(d1.getFullYear(), d1.getMonth(), 1);
      const end = new Date(d2.getFullYear(), d2.getMonth(), 1);
      const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
      const defaultInc = [7500, 11000, 10000, 14500, 14000, 6500, 7200, 9400, 13800, 12600, 15200, 16800];
      const defaultExp = [6500, 12000, 11000, 13500, 14500, 7500, 8500, 7900, 11200, 10800, 13400, 14900];
      while (cur <= end) {
        const mIdx = cur.getMonth();
        labels.push(monthNames[mIdx]);
        income.push(defaultInc[mIdx]);
        expense.push(defaultExp[mIdx]);
        cur.setMonth(cur.getMonth() + 1);
      }
    }

    if (account === 'frontdesk') {
      income = income.map(v => Math.round(v * 0.45));
      expense = expense.map(v => Math.round(v * 0.35));
    } else if (account === 'restaurant') {
      income = income.map(v => Math.round(v * 0.55));
      expense = expense.map(v => Math.round(v * 0.65));
    }

    return { labels, income, expense };
  }

  // Glassmorphic Area Graph for Money Flow (Jan - Jul smooth splines with translucent fills)
  function renderMoneyFlowChart() {
    const $canvas = $('#chart-money-flow');
    if (!$canvas.length || typeof Chart === 'undefined') return;
    const canvas = $canvas[0];

    if (moneyFlowChart) {
      moneyFlowChart.destroy();
    }

    const ctx = canvas.getContext('2d');
    const chartHeight = $canvas.parent().length ? $canvas.parent()[0].clientHeight : 256;

    // Glassmorphic translucent gradients
    const incomeGradient = ctx.createLinearGradient(0, 0, 0, chartHeight);
    incomeGradient.addColorStop(0, 'rgba(20, 33, 61, 0.38)');
    incomeGradient.addColorStop(0.55, 'rgba(20, 33, 61, 0.12)');
    incomeGradient.addColorStop(1, 'rgba(20, 33, 61, 0.00)');

    const expenseGradient = ctx.createLinearGradient(0, 0, 0, chartHeight);
    expenseGradient.addColorStop(0, 'rgba(252, 163, 17, 0.45)');
    expenseGradient.addColorStop(0.55, 'rgba(252, 163, 17, 0.14)');
    expenseGradient.addColorStop(1, 'rgba(252, 163, 17, 0.00)');

    const tickColor = '#94A3B8';
    const gridColor = 'rgba(229, 229, 229, 0.7)';

    const fromDate = $('#input-graph-date-from').val() || $('#input-global-date-from').val() || '2026-01-01';
    const toDate = $('#input-graph-date-to').val() || $('#input-global-date-to').val() || getTodayDateStr();
    $('#input-graph-date-to, #input-global-date-to').val(toDate);
    const account = $('#select-money-flow-account').val() || 'all';

    const chartData = generateChartDataForRange(fromDate, toDate, account);
    const labels = chartData.labels;
    const incomeData = chartData.income;
    const expenseData = chartData.expense;

    const maxInc = Math.max(...incomeData);
    const maxVal = Math.max(maxInc, Math.max(...expenseData));
    const stepSize = Math.max(1000, Math.ceil(maxVal / 4 / 500) * 500);
    const maxY = Math.ceil((maxVal * 1.15) / stepSize) * stepSize;

    // Update Peak Glassmorphic Tooltip Badge dynamically
    const peakIndex = incomeData.indexOf(maxInc);
    const leftPercent = labels.length > 1 ? Math.round(10 + (peakIndex / (labels.length - 1)) * 78) : 50;
    $('#chart-march-tooltip').css('left', `${leftPercent}%`);
    animateNumber('#chart-march-tooltip span:last-child', maxInc, { duration: 900, delay: 200, prefix: '₹' });

    moneyFlowChart = new Chart(canvas, {
      type: 'line',
      data: {
        labels: labels,
        datasets: [
          {
            label: 'Income',
            data: incomeData,
            borderColor: '#14213D',
            borderWidth: 3,
            backgroundColor: incomeGradient,
            fill: true,
            tension: 0.42,
            pointRadius: 4.5,
            pointHoverRadius: 8,
            pointBackgroundColor: '#FFFFFF',
            pointBorderColor: '#14213D',
            pointBorderWidth: 2.5,
            pointHoverBackgroundColor: '#14213D',
            pointHoverBorderColor: '#FFFFFF',
            pointHoverBorderWidth: 3
          },
          {
            label: 'Expense',
            data: expenseData,
            borderColor: '#FCA311',
            borderWidth: 3,
            backgroundColor: expenseGradient,
            fill: true,
            tension: 0.42,
            pointRadius: 4.5,
            pointHoverRadius: 8,
            pointBackgroundColor: '#FFFFFF',
            pointBorderColor: '#FCA311',
            pointBorderWidth: 2.5,
            pointHoverBackgroundColor: '#FCA311',
            pointHoverBorderColor: '#FFFFFF',
            pointHoverBorderWidth: 3
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
          mode: 'index',
          intersect: false
        },
        plugins: {
          legend: { display: false },
          tooltip: {
            enabled: true,
            backgroundColor: 'rgba(20, 33, 61, 0.92)',
            titleColor: '#FFFFFF',
            titleFont: { family: 'Inter', size: 12, weight: 'bold' },
            bodyColor: '#FCA311',
            bodyFont: { family: 'Inter', size: 12, weight: 600 },
            borderColor: 'rgba(252, 163, 17, 0.35)',
            borderWidth: 1,
            padding: { top: 9, bottom: 9, left: 14, right: 14 },
            cornerRadius: 12,
            displayColors: true,
            boxWidth: 8,
            boxHeight: 8,
            usePointStyle: true,
            callbacks: {
              label: function (context) {
                return ' ' + (context.dataset.label || '') + ': ' + formatMoney(context.raw);
              }
            }
          }
        },
        scales: {
          x: {
            grid: { display: false },
            ticks: {
              font: { family: 'Inter', size: 11, weight: 600 },
              color: tickColor
            }
          },
          y: {
            min: 0,
            max: maxY,
            grid: {
              color: gridColor,
              drawBorder: false
            },
            ticks: {
              stepSize: stepSize,
              font: { family: 'Inter', size: 11, weight: 600 },
              color: tickColor,
              callback: function (val) {
                return '₹' + Number(val).toLocaleString('en-IN');
              }
            }
          }
        }
      }
    });
  }

  // Filter interaction for Money Flow account dropdown
  $('#select-money-flow-account').on('change', function () {
    renderMoneyFlowChart();
  });

  // =========================================================================
  // FOOD SALES PERFORMANCE & BUDGET ENGINE (4 Tiers: Best, Moderate, Less, Not)
  // =========================================================================

  function calculateFoodSalesTiers(monthlyBudget = 5950) {
    const menuItems = Storage.get(STORAGE_KEYS.MENU, DEFAULT_MENU_ITEMS);
    const allBills = Storage.get(STORAGE_KEYS.BILLS, DEFAULT_BILLS);

    const itemMap = {};
    menuItems.forEach(item => {
      itemMap[item.name] = {
        id: item.id,
        name: item.name,
        category: item.category,
        price: Number(item.price) || 0,
        description: item.description || '',
        qty: 0,
        rawRevenue: 0
      };
    });

    allBills.forEach(bill => {
      (bill.items || []).forEach(bi => {
        const name = bi.name;
        const qty = Number(bi.qty) || 0;
        const price = Number(bi.price) || (itemMap[name] ? itemMap[name].price : 0);
        if (itemMap[name]) {
          itemMap[name].qty += qty;
          itemMap[name].rawRevenue += qty * price;
        } else {
          itemMap[name] = {
            id: bi.id || ('item-' + name.toLowerCase().replace(/\s+/g, '-')),
            name: name,
            category: bi.category || 'Special',
            price: price,
            description: 'Chef recommendation / custom item',
            qty: qty,
            rawRevenue: qty * price
          };
        }
      });
    });

    const allItems = Object.values(itemMap);
    const sold = allItems.filter(i => i.qty > 0).sort((a, b) => {
      if (b.qty !== a.qty) return b.qty - a.qty;
      return b.rawRevenue - a.rawRevenue;
    });
    const notSelling = allItems.filter(i => i.qty === 0);

    let best = [];
    let moderate = [];
    let less = [];

    if (sold.length <= 1) {
      best = sold;
    } else if (sold.length === 2) {
      best = [sold[0]];
      moderate = [sold[1]];
    } else if (sold.length === 3) {
      best = [sold[0]];
      moderate = [sold[1]];
      less = [sold[2]];
    } else {
      // 4 tiers distribution: top ~30% best selling, next ~40% moderate, remainder less selling
      const topCount = Math.max(1, Math.round(sold.length * 0.30));
      const midCount = Math.max(1, Math.round(sold.length * 0.40));
      best = sold.slice(0, topCount);
      moderate = sold.slice(topCount, topCount + midCount);
      less = sold.slice(topCount + midCount);
    }

    // Annotate tier keys for filtering
    best.forEach(i => i.tier = 'best');
    moderate.forEach(i => i.tier = 'moderate');
    less.forEach(i => i.tier = 'less');
    notSelling.forEach(i => i.tier = 'not');

    const sumRaw = (arr) => arr.reduce((acc, x) => acc + x.rawRevenue, 0);
    const bestRaw = sumRaw(best);
    const modRaw = sumRaw(moderate);
    const lessRaw = sumRaw(less);
    const totalRaw = bestRaw + modRaw + lessRaw;

    // Monthly hotel budget target (₹5,950.00 baseline from dashboard design or dynamic total)
    const targetBudget = Math.max(monthlyBudget, totalRaw);

    const bestPct = totalRaw > 0 ? (bestRaw / totalRaw) : 0;
    const modPct = totalRaw > 0 ? (modRaw / totalRaw) : 0;
    const lessPct = totalRaw > 0 ? (lessRaw / totalRaw) : 0;

    const bestBudget = Math.round(targetBudget * bestPct);
    const modBudget = Math.round(targetBudget * modPct);
    const lessBudget = Math.max(0, targetBudget - bestBudget - modBudget);
    const notBudget = 0;

    return {
      totalBudget: targetBudget,
      totalRawRevenue: totalRaw,
      allItems: allItems,
      tiers: {
        best: {
          key: 'best',
          label: 'Best Selling',
          color: '#14213D',
          budget: bestBudget,
          pct: Math.round(bestPct * 100),
          items: best,
          totalQty: best.reduce((s, i) => s + i.qty, 0),
          rawRevenue: bestRaw
        },
        moderate: {
          key: 'moderate',
          label: 'Moderate Selling',
          color: '#FCA311',
          budget: modBudget,
          pct: Math.round(modPct * 100),
          items: moderate,
          totalQty: moderate.reduce((s, i) => s + i.qty, 0),
          rawRevenue: modRaw
        },
        less: {
          key: 'less',
          label: 'Less Selling',
          color: '#5C677D',
          budget: lessBudget,
          pct: Math.round(lessPct * 100),
          items: less,
          totalQty: less.reduce((s, i) => s + i.qty, 0),
          rawRevenue: lessRaw
        },
        not: {
          key: 'not',
          label: 'Not Selling',
          color: '#CBD5E1',
          budget: notBudget,
          pct: 0,
          items: notSelling,
          totalQty: 0,
          rawRevenue: 0
        }
      }
    };
  }

  // Budget Doughnut Chart with center text and live 4-tier food sales performance
  function renderBudgetDoughnutChart() {
    const $ctx = $('#chart-budget-doughnut');
    if (!$ctx.length || typeof Chart === 'undefined') return;
    const ctx = $ctx[0];

    if (budgetDoughnutChart) {
      budgetDoughnutChart.destroy();
    }

    const analysis = calculateFoodSalesTiers(5950);
    const { tiers, totalBudget } = analysis;

    // Update 4 Tier Sections on the left side of the Budget Card with animated counters (Row 2: delay 200ms)
    ['best', 'moderate', 'less', 'not'].forEach(key => {
      const t = tiers[key];
      const isNot = key === 'not';
      animateNumber(`#budget-val-${key}`, isNot ? 0 : t.budget, { duration: 900, delay: 200, prefix: '₹' });
      $(`#budget-items-${key}`).text(`${t.items.length} foods (${isNot ? 0 : t.totalQty} sold)`);
      animateNumber(`#budget-pct-${key}`, isNot ? 0 : t.pct, { duration: 800, delay: 200, suffix: '%' });
    });

    // Center text: Total for month
    animateNumber('#budget-doughnut-total', totalBudget, { duration: 1100, delay: 200, decimals: 2, prefix: '₹' });

    // Top callout pill badge: Default to Best Selling tier
    animateNumber('#budget-badge-pct', tiers.best.pct, { duration: 800, delay: 200, suffix: '%' });
    animateNumber('#budget-badge-val', tiers.best.budget, { duration: 900, delay: 200, prefix: '₹' });

    // Data for Doughnut chart: [Best, Moderate, Less]
    const data = [tiers.best.budget, tiers.moderate.budget, tiers.less.budget];
    const labels = ['Best Selling', 'Moderate Selling', 'Less Selling'];
    const colors = ['#14213D', '#FCA311', '#5C677D'];

    budgetDoughnutChart = new Chart(ctx, {
      type: 'doughnut',
      data: {
        labels: labels,
        datasets: [{
          data: data,
          backgroundColor: colors,
          borderWidth: 3,
          borderColor: '#FFFFFF',
          hoverOffset: 6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '72%',
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: '#14213D',
            titleFont: { family: 'Inter', size: 11, weight: 'bold' },
            bodyFont: { family: 'Inter', size: 11 },
            padding: 10,
            cornerRadius: 8,
            callbacks: {
              label: function (tooltipItem) {
                const label = tooltipItem.label || '';
                const val = tooltipItem.raw || 0;
                const pct = Math.round((val / totalBudget) * 100);
                return ' ' + label + ': ' + formatMoney(val) + ' (' + pct + '%)';
              }
            }
          }
        },
        onHover: function (event, elements) {
          if (elements && elements.length > 0) {
            const idx = elements[0].index;
            if (idx === 0) {
              $('#budget-badge-pct').text(tiers.best.pct + '%');
              $('#budget-badge-val').text(formatMoney(tiers.best.budget));
            } else if (idx === 1) {
              $('#budget-badge-pct').text(tiers.moderate.pct + '%');
              $('#budget-badge-val').text(formatMoney(tiers.moderate.budget));
            } else if (idx === 2) {
              $('#budget-badge-pct').text(tiers.less.pct + '%');
              $('#budget-badge-val').text(formatMoney(tiers.less.budget));
            }
          } else {
            // Restore default to top performer
            $('#budget-badge-pct').text(tiers.best.pct + '%');
            $('#budget-badge-val').text(formatMoney(tiers.best.budget));
          }
        }
      }
    });
  }

  // Render Food Sales & Budget Modal Breakdown
  let currentFoodModalTab = 'all';
  function renderFoodSalesModal(filterTier = 'all', searchQuery = '') {
    currentFoodModalTab = filterTier;
    const analysis = calculateFoodSalesTiers(5950);
    const { tiers, totalBudget, allItems } = analysis;

    // Update 4 Metric Summary Cards in Modal with animated counters
    [
      ['best', tiers.best],
      ['mod', tiers.moderate],
      ['less', tiers.less]
    ].forEach(([k, t]) => {
      animateNumber(`#modal-metric-${k}-pct`, t.pct, { duration: 800, suffix: '%' });
      animateNumber(`#modal-metric-${k}-budget`, t.budget, { duration: 900, decimals: 2, prefix: '₹' });
      $(`#modal-metric-${k}-items`).text(t.items.length + ' foods');
      $(`#modal-metric-${k}-qty`).text(t.totalQty + ' units sold');
    });
    animateNumber('#modal-metric-not-budget', 0, { duration: 900, decimals: 2, prefix: '₹' });
    $('#modal-metric-not-items').text(tiers.not.items.length + ' foods');

    // Tab counts
    [
      ['all', allItems.length],
      ['best', tiers.best.items.length],
      ['mod', tiers.moderate.items.length],
      ['less', tiers.less.items.length],
      ['not', tiers.not.items.length]
    ].forEach(([k, cnt]) => animateNumber(`#modal-tab-count-${k}`, cnt, { duration: 600, useLocale: false }));
    animateNumber('#modal-footer-total-budget', totalBudget, { duration: 900, decimals: 2, prefix: '₹' });

    // Update Tab Active Style
    $('.food-modal-tab-btn').removeClass('active bg-white dark:bg-slate-700 text-slate-900 dark:text-white shadow-xs')
      .addClass('text-slate-500 hover:text-slate-900 dark:hover:text-white');
    $('.food-modal-tab-btn[data-tab="' + filterTier + '"]').addClass('active bg-white dark:bg-slate-700 text-slate-900 dark:text-white shadow-xs')
      .removeClass('text-slate-500');

    // Filter items
    let list = allItems;
    if (filterTier !== 'all') {
      list = list.filter(i => i.tier === filterTier);
    }
    if (searchQuery) {
      const q = searchQuery.toLowerCase();
      list = list.filter(i => (i.name || '').toLowerCase().includes(q) || (i.category || '').toLowerCase().includes(q));
    }

    // Sort: highest sales quantity first, then revenue
    list.sort((a, b) => {
      if (b.qty !== a.qty) return b.qty - a.qty;
      return b.rawRevenue - a.rawRevenue;
    });

    const $tbody = $('#food-budget-modal-tbody');
    $tbody.empty();

    if (list.length === 0) {
      $tbody.html('<tr><td colspan="6" class="py-10 text-center text-slate-400 font-medium">No matching food items found in this section</td></tr>');
      return;
    }

    const tierBadgeMap = {
      best: '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#14213D] text-amber-300 shadow-xs">🔥 Best Selling</span>',
      moderate: '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-200 border border-amber-200/60">⚡ Moderate</span>',
      less: '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-300 border border-slate-200/60">⚠️ Less Selling</span>',
      not: '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-600 dark:bg-rose-950/40 dark:text-rose-300 border border-rose-200/60">Not Selling</span>'
    };

    list.forEach(item => {
      const tierBadge = tierBadgeMap[item.tier] || tierBadgeMap.not;

      const rowHtml = `
        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
          <td class="py-3 px-4">
            <div class="font-bold text-slate-900 dark:text-slate-100">${escapeHtml(item.name)}</div>
            <div class="text-[10px] text-slate-400 truncate max-w-xs">${escapeHtml(item.description || '')}</div>
          </td>
          <td class="py-3 px-3 text-slate-600 dark:text-slate-300">${escapeHtml(item.category || '-')}</td>
          <td class="py-3 px-3 text-center font-semibold text-slate-700 dark:text-slate-200">${formatMoney(item.price)}</td>
          <td class="py-3 px-3 text-center">
            <span class="inline-block px-2.5 py-0.5 rounded-md text-xs font-bold ${item.qty > 0 ? 'bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-100' : 'text-slate-400'}">
              ${item.qty}
            </span>
          </td>
          <td class="py-3 px-3 text-center font-bold ${item.rawRevenue > 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-400'}">
            ${formatMoney(item.rawRevenue)}
          </td>
          <td class="py-3 px-3 text-center">
            ${tierBadge}
          </td>
        </tr>
      `;
      $tbody.append(rowHtml);
    });
  }

  // Open Food Sales Breakdown Modal
  $('#btn-open-food-sales-modal').on('click', function () {
    $('#modal-food-sales-budget').removeClass('hidden');
    $('#food-budget-search-input').val('');
    renderFoodSalesModal('all');
  });

  // Clicking on any tier row opens modal filtered to that tier
  $(document).on('click', '.food-tier-item', function () {
    const tier = $(this).data('tier') || 'all';
    $('#modal-food-sales-budget').removeClass('hidden');
    $('#food-budget-search-input').val('');
    renderFoodSalesModal(tier);
  });

  // Tab filtering inside Food Sales modal
  $(document).on('click', '.food-modal-tab-btn', function () {
    const tab = $(this).data('tab') || 'all';
    const query = $('#food-budget-search-input').val() || '';
    renderFoodSalesModal(tab, query);
  });

  // Search filter inside Food Sales modal
  $('#food-budget-search-input').on('input', function () {
    const query = $(this).val() || '';
    renderFoodSalesModal(currentFoodModalTab, query);
  });

  // =========================================================================
  // MODAL 1: TOTAL BILLINGS POPUP CONTROLLER
  // =========================================================================

  function openTotalBillingsModal() {
    $('#modal-billings-search').val('');
    $('#modal-billings-filter-payment').val('all');
    $('#modal-billings-sort').val('newest');
    $('#modal-total-billings').removeClass('hidden').css('display', 'flex');
    renderModalBillingsList(true);
    loadBillsFromApi();
  }

  function closeTotalBillingsModal() {
    $('#modal-total-billings').addClass('hidden').css('display', 'none');
  }

  // Export filtered bills to CSV
  function exportBillingsToCSV() {
    const bills = Storage.get(STORAGE_KEYS.BILLS, DEFAULT_BILLS) || [];
    if (!bills.length) {
      showToast('No billing records available to export.', 'warning');
      return;
    }
    const headers = ['Invoice Number', 'Date', 'Customer Name', 'Customer Phone', 'Email', 'Table / Room', 'Payment Method', 'Subtotal (INR)', 'GST 5% (INR)', 'Grand Total (INR)', 'Status'];
    const rows = bills.map(b => [
      `"${b.billNumber || ''}"`,
      `"${b.date || ''}"`,
      `"${(b.customerName || 'Walk-in Guest').replace(/"/g, '""')}"`,
      `"${b.customerPhone || ''}"`,
      `"${b.customerEmail || ''}"`,
      `"${b.tableRoom || ''}"`,
      `"${b.paymentMethod || 'UPI'}"`,
      (Number(b.subtotal) || 0).toFixed(2),
      (Number(b.taxAmount) || 0).toFixed(2),
      (Number(b.grandTotal) || 0).toFixed(2),
      `"${b.status || 'Paid'}"`
    ]);
    const csvContent = 'data:text/csv;charset=utf-8,' + [headers.join(','), ...rows.map(r => r.join(','))].join('\n');
    const encodedUri = encodeURI(csvContent);
    const $link = $('<a>', {
      href: encodedUri,
      download: `Aurelia_Hotel_Billings_Ledger_${new Date().toISOString().substring(0, 10)}.csv`
    }).appendTo('body');
    $link[0].click();
    $link.remove();
    showToast(`Exported ${bills.length} invoices to CSV.`, 'success');
  }

  function renderModalBillingsList(isInitialOpen = false) {
    const bills = Storage.get(STORAGE_KEYS.BILLS, DEFAULT_BILLS) || [];
    const search = $.trim($('#modal-billings-search').val()).toLowerCase();
    const payFilter = $('#modal-billings-filter-payment').val() || 'all';
    const sort = $('#modal-billings-sort').val() || 'newest';

    // Calculate dynamic totals from bills
    const totalBillingVal = bills.reduce((sum, b) => sum + (Number(b.grandTotal) || 0), 0);
    const totalTax = bills.reduce((sum, b) => sum + (Number(b.taxAmount) || 0), 0);
    const avgBill = bills.length ? (totalBillingVal / bills.length) : 0;

    // Top-to-Bottom Cascading Animated Number Counter Sequence
    const baseDelay = isInitialOpen ? 40 : 0;

    animateNumber('#modal-billings-count-badge', bills.length, {
      duration: 650,
      delay: baseDelay,
      suffix: ' Invoices',
      useLocale: false,
      rollAnim: isInitialOpen
    });

    animateNumber('#modal-billings-stat-total', totalBillingVal, {
      duration: 900,
      delay: baseDelay + 40,
      decimals: 2,
      prefix: '₹',
      rollAnim: isInitialOpen
    });

    animateNumber('#modal-billings-stat-count', bills.length, {
      duration: 800,
      delay: baseDelay + 80,
      decimals: 0,
      useLocale: false,
      rollAnim: isInitialOpen
    });

    animateNumber('#modal-billings-stat-avg', avgBill, {
      duration: 900,
      delay: baseDelay + 120,
      decimals: 2,
      prefix: '₹',
      rollAnim: isInitialOpen
    });

    syncGstRateLabels();
    animateNumber('#modal-billings-stat-tax', totalTax, {
      duration: 900,
      delay: baseDelay + 160,
      decimals: 2,
      prefix: '₹',
      rollAnim: isInitialOpen
    });

    // Filter bills
    let filtered = bills.filter(b => {
      const bNum = (b.billNumber || '').toLowerCase();
      const cName = (b.customerName || '').toLowerCase();
      const cPhone = (b.customerPhone || '').toLowerCase();
      const cEmail = (b.customerEmail || '').toLowerCase();
      const tRef = (b.tableRoom || '').toLowerCase();
      const pMethod = b.paymentMethod || 'UPI';
      const itemsStr = (b.items || []).map(it => it.name).join(' ').toLowerCase();

      const matchSearch = !search ||
        bNum.includes(search) ||
        cName.includes(search) ||
        cPhone.includes(search) ||
        cEmail.includes(search) ||
        tRef.includes(search) ||
        itemsStr.includes(search);

      const matchPay = (payFilter === 'all') || (pMethod === payFilter);

      return matchSearch && matchPay;
    });

    // Sort bills
    if (sort === 'oldest') {
      filtered.sort((a, b) => new Date(a.date) - new Date(b.date));
    } else if (sort === 'amount-high') {
      filtered.sort((a, b) => (Number(b.grandTotal) || 0) - (Number(a.grandTotal) || 0));
    } else if (sort === 'amount-low') {
      filtered.sort((a, b) => (Number(a.grandTotal) || 0) - (Number(b.grandTotal) || 0));
    } else {
      filtered.sort((a, b) => new Date(b.date) - new Date(a.date));
    }

    const $tbody = $('#modal-billings-tbody');
    $tbody.empty();

    if (filtered.length === 0) {
      $('#modal-billings-empty').removeClass('hidden');
    } else {
      $('#modal-billings-empty').addClass('hidden');
      filtered.forEach((b, idx) => {
        let payBadge = '';
        if (b.paymentMethod === 'UPI') {
          payBadge = `<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-purple-50 text-purple-700 dark:bg-purple-950/60 dark:text-purple-300 border border-purple-200/70">${getPaymentMethodIconSvg('upi')}UPI</span>`;
        } else if (b.paymentMethod === 'Card') {
          payBadge = `<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300 border border-blue-200/70">${getPaymentMethodIconSvg('card')}Card</span>`;
        } else {
          payBadge = `<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200/70">${getPaymentMethodIconSvg('cash')}Cash</span>`;
        }

        const itemsList = (b.items || []).map(it => `${it.name} (x${it.qty})`).join(', ') || 'General Hotel Billing';
        const itemsCount = (b.items || []).reduce((sum, it) => sum + (Number(it.qty) || 1), 0);
        const itemsPreview = itemsList.length > 26 ? itemsList.substring(0, 23) + '...' : itemsList;
        const rowAmtId = `modal-bill-amt-${b.id || idx}`;

        $tbody.append(`
          <tr class="hover:bg-slate-50/90 dark:hover:bg-slate-800/50 transition-colors border-b border-slate-100 dark:border-slate-800/80" data-id="${escapeHtml(b.id)}" data-db-id="${escapeHtml(b.dbId || '')}">
            <td class="py-3 px-2 font-mono font-bold text-slate-900 dark:text-white whitespace-nowrap">
              <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 text-[#14213D] dark:text-[#FCA311] font-bold text-[11px]">
                ${escapeHtml(b.billNumber)}
              </span>
            </td>
            <td class="py-3 px-2 text-slate-500 dark:text-slate-400 font-medium whitespace-nowrap text-[11px]">
              ${formatDateTime(b.date)}
            </td>
            <td class="py-2.5 px-2 whitespace-nowrap">
              <div class="font-bold text-slate-900 dark:text-white whitespace-nowrap">${escapeHtml(b.customerName || 'Walk-in Guest')}</div>
              <div class="text-[10px] text-slate-400 font-mono whitespace-nowrap">${escapeHtml(b.customerPhone || 'Counter Settlement')}</div>
              ${b.customerEmail ? `<div class="text-[10px] text-amber-600 dark:text-amber-400 font-medium max-w-[165px] truncate mx-auto" title="${escapeHtml(b.customerEmail)}">${escapeHtml(b.customerEmail)}</div>` : ''}
            </td>
            <td class="py-2.5 px-2 font-semibold text-slate-700 dark:text-slate-300 whitespace-nowrap">
              <span class="px-2 py-0.5 rounded-md bg-amber-50 dark:bg-amber-950/40 text-amber-800 dark:text-amber-300 border border-amber-200/50 text-[10px] whitespace-nowrap">
                ${escapeHtml(b.tableRoom || '-')}
              </span>
            </td>
            <td class="py-2.5 px-2 text-center whitespace-nowrap">${payBadge}</td>
            <td class="py-2.5 px-2 text-slate-600 dark:text-slate-300 font-medium whitespace-nowrap" title="${escapeHtml(itemsList)}">
              <div class="inline-flex items-center space-x-1.5 whitespace-nowrap">
                <span class="text-[10px] font-bold px-1.5 py-0.2 rounded bg-slate-100 dark:bg-slate-800 text-slate-500 whitespace-nowrap">${itemsCount}</span>
                <span class="max-w-[155px] truncate text-xs">${escapeHtml(itemsPreview)}</span>
              </div>
            </td>
            <td class="py-2.5 px-2 text-center font-extrabold text-slate-900 dark:text-white whitespace-nowrap text-sm">
              <span id="${rowAmtId}">${formatMoney(b.grandTotal)}</span>
            </td>
            <td class="py-3 px-2 text-center whitespace-nowrap">
              <div class="inline-flex items-center justify-center gap-1">
                <button type="button" class="btn-view-bill px-2.5 py-1 text-[11px] font-bold rounded-lg bg-[#14213D] text-white hover:bg-slate-800 dark:hover:bg-slate-700 transition-colors cursor-pointer shadow-xs" data-id="${b.id}" title="View tax invoice receipt">
                  Receipt
                </button>
                <button type="button" class="btn-print-bill-row p-1 text-[11px] font-bold rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 transition-colors cursor-pointer inline-flex items-center justify-center w-6 h-6" data-id="${b.id}" title="Print Receipt">
                <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                </svg>
              </button>
              </div>
            </td>
          </tr>
        `);

        if (isInitialOpen) {
          animateNumber(`#${rowAmtId}`, Number(b.grandTotal) || 0, {
            duration: 750,
            delay: baseDelay + 200 + Math.min(idx * 25, 450),
            decimals: 2,
            prefix: '₹',
            rollAnim: true
          });
        }
      });
    }

    const filteredSum = filtered.reduce((sum, b) => sum + (Number(b.grandTotal) || 0), 0);
    $('#modal-billings-footer-count').html(`Showing <strong>${filtered.length}</strong> of <strong>${bills.length}</strong> bills &bull; Total: <strong>${formatMoney(filteredSum)}</strong>`);
  }

  // Trigger Total Billings Modal (from arrow button or card)
  $(document).on('click', '#btn-dashboard-total-billings, #card-dashboard-total-billing, [data-action="open-total-billings"]', function (e) {
    e.preventDefault();
    openTotalBillingsModal();
  });

  // Modal Close Handlers
  $('#modal-total-billings').on('click', '.btn-close-modal', function (e) {
    e.preventDefault();
    closeTotalBillingsModal();
  });

  $('#modal-total-billings').on('click', function (e) {
    if ($(e.target).is('#modal-total-billings')) {
      closeTotalBillingsModal();
    }
  });

  // Export CSV handler
  $('#btn-modal-billings-export').on('click', function (e) {
    e.preventDefault();
    exportBillingsToCSV();
  });

  // Search & Filter event bindings
  $('#modal-billings-search').on('input keyup', function () { renderModalBillingsList(false); });
  $('#modal-billings-filter-payment, #modal-billings-sort').on('change', function () { renderModalBillingsList(true); });

  $('#btn-modal-billings-create').on('click', function () {
    closeTotalBillingsModal();
    switchSection('billing');
    switchBillingSubtab('create');
  });

  // Expose global methods
  window.openTotalBillingsModal = openTotalBillingsModal;
  window.closeTotalBillingsModal = closeTotalBillingsModal;

  // =========================================================================
  // MODAL 2: TOTAL STAFF DIRECTORY POPUP CONTROLLER
  // =========================================================================

  let currentStaffFilterStatus = 'all';

  function updateStaffStatusTabButtons() {
    $('.tab-staff-status').each(function () {
      const st = $(this).data('status');
      if (st === currentStaffFilterStatus) {
        $(this).addClass('bg-[#14213D] text-white').removeClass('text-slate-600 dark:text-slate-300');
      } else {
        $(this).removeClass('bg-[#14213D] text-white').addClass('text-slate-600 dark:text-slate-300');
      }
    });
  }

  function renderModalStaffList(isInitialOpen = false) {
    const staffList = Storage.get(STORAGE_KEYS.STAFF, DEFAULT_STAFF) || DEFAULT_STAFF;
    const search = $.trim($('#modal-staff-search').val()).toLowerCase();
    const deptFilter = $('#modal-staff-filter-dept').val() || 'all';

    const totalCount = staffList.length;
    const onDutyCount = staffList.filter(s => s.status === 'On Duty').length;
    const onLeaveCount = staffList.filter(s => s.status === 'On Leave').length;
    const activeDepts = new Set(staffList.map(s => s.department).filter(Boolean)).size;
    const dutyPct = totalCount > 0 ? ((onDutyCount / totalCount) * 100).toFixed(1) : '0.0';
    const leavePct = totalCount > 0 ? ((onLeaveCount / totalCount) * 100).toFixed(1) : '0.0';

    const baseDelay = isInitialOpen ? 40 : 0;
    animateNumber('#modal-staff-count-badge', totalCount, { duration: 600, delay: baseDelay, suffix: ' Total Staff', useLocale: false, rollAnim: isInitialOpen });
    animateNumber('#modal-staff-stat-total', totalCount, { duration: 800, delay: baseDelay + 40, suffix: ' Staff', useLocale: false, rollAnim: isInitialOpen });
    animateNumber('#modal-staff-stat-onduty', onDutyCount, { duration: 800, delay: baseDelay + 80, suffix: ' Staff', useLocale: false, rollAnim: isInitialOpen });
    animateNumber('#modal-staff-stat-leave', onLeaveCount, { duration: 800, delay: baseDelay + 120, suffix: ' Staff', useLocale: false, rollAnim: isInitialOpen });

    $('#modal-staff-stat-depts').text(`${activeDepts} ${activeDepts === 1 ? 'Department' : 'Departments'}`);
    $('#modal-staff-pct-onduty').text(`● ${dutyPct}% Present`);
    $('#modal-staff-pct-leave').text(`● ${leavePct}% On Leave`);

    animateNumber('#modal-staff-badge-all', totalCount, { duration: 500, useLocale: false });
    animateNumber('#modal-staff-badge-onduty', onDutyCount, { duration: 500, useLocale: false });
    animateNumber('#modal-staff-badge-leave', onLeaveCount, { duration: 500, useLocale: false });

    $('#modal-staff-filter-dept option').each(function () {
      const val = $(this).val();
      if (val === 'all') {
        const deptOpts = $('#modal-staff-filter-dept option[value!="all"]').length;
        $(this).text(`All Departments (${activeDepts || deptOpts})`);
      } else {
        const cnt = staffList.filter(s => s.department === val).length;
        $(this).text(`${val} (${cnt})`);
      }
    });

    let filtered = staffList.filter(s => {
      const matchStatus = (currentStaffFilterStatus === 'all') ||
        (currentStaffFilterStatus === 'onduty' && s.status === 'On Duty') ||
        (currentStaffFilterStatus === 'leave' && s.status === 'On Leave');

      const matchDept = (deptFilter === 'all') || (s.department === deptFilter);

      const sName = (s.name || '').toLowerCase();
      const sRole = (s.role || '').toLowerCase();
      const sDept = (s.department || '').toLowerCase();
      const sId = (s.id || '').toLowerCase();
      const sStation = (s.station || '').toLowerCase();

      const matchSearch = !search || sName.includes(search) || sRole.includes(search) || sDept.includes(search) || sId.includes(search) || sStation.includes(search);

      return matchStatus && matchDept && matchSearch;
    });

    const $tbody = $('#modal-staff-tbody');
    $tbody.empty();

    if (filtered.length === 0) {
      $('#modal-staff-empty').removeClass('hidden');
    } else {
      $('#modal-staff-empty').addClass('hidden');
      filtered.forEach(s => {
        const isSubdir = window.location.pathname.includes('/human-resources/') ||
          window.location.pathname.includes('/department/') ||
          window.location.pathname.includes('/billing-management/');
        const pfx = isSubdir ? '../assets/img/' : 'assets/img/';
        const femaleNames = [
          'tanvi', 'priya', 'priyanka', 'ananya', 'neha', 'sunita', 'meenakshi',
          'aarti', 'pooja', 'deepa', 'simran', 'shanti', 'lakshmi', 'rekha',
          'geeta', 'mary', 'savita', 'kavita', 'shreya', 'trisha', 'adaline', 'elena', 'sophia', 'shraoshi'
        ];
        const isFemale = femaleNames.some(fn => (s.name || '').toLowerCase().includes(fn));
        const avatarSrc = pfx + (isFemale ? 'avatar-female.png' : 'avatar-male.png');

        const isOnDuty = s.status === 'On Duty';

        const statusPill = isOnDuty
          ? `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#15803d] text-white shadow-2xs">
              On Duty
            </span>`
          : `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#b91c1c] text-white shadow-2xs" title="${escapeHtml(s.leaveReason || 'On Leave')}">
              On Leave
            </span>`;

        const avatarDot = isOnDuty
          ? '<span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 bg-[#15803d] border-2 border-white dark:border-slate-800 rounded-full"></span>'
          : '<span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 bg-[#b91c1c] border-2 border-white dark:border-slate-800 rounded-full"></span>';

        $tbody.append(`
          <tr class="bg-white hover:bg-slate-100/90 dark:bg-slate-900 dark:hover:bg-slate-800 transition-all cursor-pointer relative" data-id="${escapeHtml(s.id)}" data-db-id="${escapeHtml(s.dbId || '')}">
            <td class="py-2.5 px-3">
              <div class="flex items-center space-x-2.5">
                <div class="relative w-8 h-8 rounded-full flex-shrink-0 shadow-xs">
                  <img src="${avatarSrc}" alt="${escapeHtml(s.name)}" class="w-8 h-8 rounded-full object-cover border border-white/60 dark:border-slate-700">
                  ${avatarDot}
                </div>
                <div>
                  <div class="font-bold text-slate-900 dark:text-white">${escapeHtml(s.name)}</div>
                  <div class="text-[10px] text-slate-400 font-mono">${escapeHtml(s.id)}</div>
                </div>
              </div>
            </td>
            <td class="py-2.5 px-3">
              <div class="font-semibold text-slate-800 dark:text-slate-200">${escapeHtml(s.role)}</div>
              <div class="text-[10px] text-slate-400">${escapeHtml(s.department)}</div>
            </td>
            <td class="py-2.5 px-3 font-medium text-slate-600 dark:text-slate-300">
              ${escapeHtml(s.station || 'Main Property')}
            </td>
            <td class="py-2.5 px-3 font-medium text-slate-600 dark:text-slate-300 whitespace-nowrap">
              ${escapeHtml(s.shift || 'Regular')}
            </td>
            <td class="py-2.5 px-3 text-center whitespace-nowrap">
              ${statusPill}
            </td>
            <td class="py-2.5 px-3">
              <div class="text-[11px] text-slate-700 dark:text-slate-300 font-medium whitespace-nowrap">${escapeHtml(s.phone)}</div>
              <div class="text-[10px] text-slate-400 truncate max-w-[150px]">${escapeHtml(s.email)}</div>
            </td>
          </tr>
        `);
      });
    }

    $('#modal-staff-footer-count').text(`Showing ${filtered.length} of ${staffList.length} staff members`);
  }

  // Trigger Total Staff: Direct redirect to Human Resource -> Employee List standalone page
  $('#btn-dashboard-total-staff').on('click', function (e) {
    e.preventDefault();
    $('#modal-total-staff').addClass('hidden').hide();
    window.location.href = 'human-resources/employee-list.php';
  });

  $(document).on('click', '.tab-staff-status', function () {
    currentStaffFilterStatus = $(this).data('status');
    updateStaffStatusTabButtons();
    renderModalStaffList(true);
  });

  $('#modal-staff-search').on('input keyup', function () { renderModalStaffList(false); });
  $('#modal-staff-filter-dept').on('change', function () { renderModalStaffList(true); });

  // Shared Live Device & Login Session Registry (Backed by MySQL sessions via auth.php?action=sessions)
  let liveDeviceSessions = [];
  let _deviceSessionsInFlight = null;
  let _deviceSessionsLoaded = false;

  function getAuthApiUrl() {
    return window.AureliaNotifications
      ? window.AureliaNotifications.resolveUrl('assets/api/auth.php')
      : 'assets/api/auth.php';
  }

  function mapApiSessionRow(r) {
    const sid = parseInt(r && r.session_id, 10) || 0;
    const isCur = !!(r && r.is_current);
    return {
      sessionId: sid,
      terminalId: String((r && r.terminal_id) || ('SES-' + String(sid).padStart(2, '0'))),
      id: String((r && r.emp_code) || ('USR-' + String(sid))),
      name: String((r && r.name) || 'Staff Member'),
      role: String((r && r.role) || 'Staff Member'),
      avatarBg: isCur
        ? 'bg-[#14213D] dark:bg-[#FCA311] text-white dark:text-[#14213D]'
        : 'bg-blue-600 text-white',
      initials: String((r && r.initials) || 'AU'),
      email: String((r && r.email) || ''),
      phone: String((r && r.phone) || 'Authenticated'),
      deviceName: String((r && r.device_name) || 'Web Terminal (Browser)'),
      deviceType: String((r && r.device_type) || 'Desktop'),
      timeSpent: String((r && r.time_spent) || 'Active now'),
      status: String((r && r.status) || (isCur ? 'Current Device' : 'Active Now')),
      isLive: r ? (r.is_live !== false) : true,
      isCurrent: isCur
    };
  }

  function loadDeviceSessionsFromApi(forceRefresh = false) {
    if (_deviceSessionsInFlight && !forceRefresh) return _deviceSessionsInFlight;

    _deviceSessionsInFlight = new Promise((resolve) => {
      $.ajax({
        url: getAuthApiUrl(),
        method: 'GET',
        data: { action: 'sessions' },
        dataType: 'json',
        success: function (res) {
          _deviceSessionsInFlight = null;
          _deviceSessionsLoaded = true;
          if (res && res.success && Array.isArray(res.data)) {
            liveDeviceSessions = res.data.map(mapApiSessionRow);
          }
          renderDashboardRecentTransactions();
          renderAllDevicesModal();
          resolve(liveDeviceSessions);
        },
        error: function () {
          _deviceSessionsInFlight = null;
          _deviceSessionsLoaded = true;
          renderDashboardRecentTransactions();
          renderAllDevicesModal();
          resolve(liveDeviceSessions);
        }
      });
    });

    return _deviceSessionsInFlight;
  }

  function getAllDeviceSessions() {
    return liveDeviceSessions;
  }

  function getDeviceTypeIconSvg(deviceType) {
    const t = (deviceType || '').toLowerCase();
    if (t === 'mobile') {
      return `<svg class="w-4 h-4 text-slate-500 dark:text-slate-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>`;
    } else if (t === 'tablet') {
      return `<svg class="w-4 h-4 text-slate-500 dark:text-slate-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="4" y="2" width="16" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>`;
    }
    return `<svg class="w-4 h-4 text-slate-500 dark:text-slate-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>`;
  }

  // Sync "User Login & Device Activity" card height cleanly to match "Unpaid Salaries"
  function syncDeviceActivityCardHeight() {
    const $deviceCard = $('#card-device-activity');
    const $unpaidCard = $('#card-unpaid-salaries');
    if (!$deviceCard.length || !$unpaidCard.length) return;

    const targetHeight = Math.round($unpaidCard[0].getBoundingClientRect().height);
    if (window.innerWidth >= 1024) {
      if (targetHeight > 200) {
        $deviceCard.css({
          height: targetHeight + 'px',
          minHeight: targetHeight + 'px',
          maxHeight: targetHeight + 'px'
        });
      }
    } else {
      const mobileFixed = targetHeight > 200 ? targetHeight : 480;
      $deviceCard.css({
        height: mobileFixed + 'px',
        minHeight: mobileFixed + 'px',
        maxHeight: mobileFixed + 'px'
      });
    }
  }

  // Observe size changes on Unpaid Salaries & window resize so cards always stay aligned
  (function initDeviceActivityHeightSync() {
    const $unpaidCard = $('#card-unpaid-salaries');
    if ($unpaidCard.length && typeof ResizeObserver !== 'undefined') {
      const ro = new ResizeObserver(() => syncDeviceActivityCardHeight());
      ro.observe($unpaidCard[0]);
    }
    $(window).on('resize', syncDeviceActivityCardHeight);
  })();

  // User Login Sessions & Device Activity in Dashboard (Filtered by Device Type; internal scroll handles overflow)
  function renderDashboardRecentTransactions() {
    const $tbody = $('#dashboard-recent-trans-tbody');
    if (!$tbody.length) return;
    $tbody.empty();

    const selectedFilter = ($('#select-trans-payment-method').val() || 'all').toLowerCase();
    const sessions = getAllDeviceSessions();

    if (!_deviceSessionsLoaded && sessions.length === 0) {
      $tbody.html(`
        <tr>
          <td colspan="4" class="py-8 text-center text-slate-400 font-medium">
            Loading live login sessions from MySQL...
          </td>
        </tr>
      `);
      loadDeviceSessionsFromApi();
      return;
    }

    let filtered = sessions;
    if (selectedFilter !== 'all') {
      filtered = sessions.filter(s => s.deviceType.toLowerCase() === selectedFilter);
    }

    if (filtered.length === 0) {
      $tbody.html(`
        <tr>
          <td colspan="4" class="py-8 text-center text-slate-400 font-medium">
            No active login sessions found for device filter (${escapeHtml(selectedFilter)}).
          </td>
        </tr>
      `);
      requestAnimationFrame(syncDeviceActivityCardHeight);
      return;
    }

    filtered.forEach((row) => {
      const deviceIcon = getDeviceTypeIconSvg(row.deviceType);
      const currentTag = row.isCurrent
        ? '<span class="ml-1.5 px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">Current</span>'
        : '';

      $tbody.append(`
        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition-colors" data-id="${escapeHtml(row.sessionId || row.terminalId || row.id)}" data-db-id="${escapeHtml(row.sessionId || '')}">
          <td class="py-3 px-4 whitespace-nowrap">
            <span class="px-2.5 py-1 rounded text-xs font-mono font-bold bg-[#FCA311] text-black inline-block shadow-2xs whitespace-nowrap">${escapeHtml(row.id)}</span>
          </td>
          <td class="py-2.5 px-3 whitespace-nowrap">
            <div class="flex items-center space-x-2.5 whitespace-nowrap">
              <div class="w-7 h-7 rounded-full ${row.avatarBg} flex items-center justify-center text-[10px] font-bold flex-shrink-0 shadow-xs">${escapeHtml(row.initials)}</div>
              <div class="flex flex-col whitespace-nowrap">
                <span class="font-semibold text-slate-900 dark:text-white leading-tight whitespace-nowrap">${escapeHtml(row.name)}${currentTag}</span>
                <span class="text-[10px] text-slate-500 dark:text-slate-400 whitespace-nowrap">${escapeHtml(row.role)}</span>
              </div>
            </div>
          </td>
          <td class="py-2.5 px-3 whitespace-nowrap">
            <div class="flex flex-col text-xs whitespace-nowrap">
              <span class="text-slate-800 dark:text-slate-200 font-medium whitespace-nowrap">${escapeHtml(row.email)}</span>
              <span class="text-slate-500 dark:text-slate-400 text-[11px] font-mono whitespace-nowrap">${escapeHtml(row.timeSpent)}</span>
            </div>
          </td>
          <td class="py-2.5 px-3 whitespace-nowrap">
            <div class="flex items-center space-x-2 whitespace-nowrap">
              ${deviceIcon}
              <span class="text-slate-700 dark:text-slate-300 font-medium text-xs whitespace-nowrap">${escapeHtml(row.deviceName)}</span>
            </div>
          </td>
        </tr>
      `);
    });

    requestAnimationFrame(syncDeviceActivityCardHeight);
  }

  // Filter login sessions on Device Type change
  $(document).on('change', '#select-trans-payment-method', function () {
    renderDashboardRecentTransactions();
  });

  // =========================================================================
  // ALL CONNECTED DEVICES MODAL CONTROLLER ("See all >" Popup)
  // =========================================================================
  let activeModalDeviceFilter = 'all';

  function renderAllDevicesModal() {
    const $tbody = $('#modal-devices-tbody');
    const $empty = $('#modal-devices-empty');
    if (!$tbody.length) return;

    const allDevices = getAllDeviceSessions();
    const searchQuery = ($('#modal-devices-search').val() || '').trim().toLowerCase();

    // Update top metric strip & tab counts
    const totalCount = allDevices.length;
    const liveCount = allDevices.filter(d => d.isLive).length;
    const desktopCount = allDevices.filter(d => d.deviceType.toLowerCase() === 'desktop').length;
    const tabletCount = allDevices.filter(d => d.deviceType.toLowerCase() === 'tablet').length;
    const mobileCount = allDevices.filter(d => d.deviceType.toLowerCase() === 'mobile').length;

    $('#modal-devices-count-badge').text(`${totalCount} Devices`);
    $('#modal-devices-stat-total').text(`${totalCount} Devices`);
    $('#modal-devices-stat-live').text(`${liveCount} Active`);
    $('#modal-devices-stat-desktop').text(`${desktopCount} Stations`);
    $('#modal-devices-stat-portable').text(`${tabletCount + mobileCount} Devices`);
    $('#modal-devices-badge-all').text(totalCount);
    $('#modal-devices-badge-desktop').text(desktopCount);
    $('#modal-devices-badge-tablet').text(tabletCount);
    $('#modal-devices-badge-mobile').text(mobileCount);

    let filtered = allDevices;
    if (activeModalDeviceFilter !== 'all') {
      filtered = filtered.filter(d => d.deviceType.toLowerCase() === activeModalDeviceFilter);
    }
    if (searchQuery) {
      filtered = filtered.filter(d =>
        d.name.toLowerCase().includes(searchQuery) ||
        d.id.toLowerCase().includes(searchQuery) ||
        d.terminalId.toLowerCase().includes(searchQuery) ||
        d.deviceName.toLowerCase().includes(searchQuery) ||
        d.email.toLowerCase().includes(searchQuery) ||
        d.role.toLowerCase().includes(searchQuery)
      );
    }

    $tbody.empty();
    if (filtered.length === 0) {
      $empty.removeClass('hidden');
      $('#modal-devices-footer-count').text(`Showing 0 of ${totalCount} devices`);
      return;
    }
    $empty.addClass('hidden');
    $('#modal-devices-footer-count').text(`Showing ${filtered.length} of ${totalCount} devices`);

    filtered.forEach((row) => {
      const deviceIcon = getDeviceTypeIconSvg(row.deviceType);
      const statusPill = row.isLive
        ? `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 border border-emerald-200/70 dark:border-emerald-800/50 whitespace-nowrap">${escapeHtml(row.status)}</span>`
        : row.status === 'Signed Out'
          ? `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 border border-rose-200/70 dark:border-rose-800/50 whitespace-nowrap">${escapeHtml(row.status)}</span>`
          : `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-400 border border-amber-200/70 dark:border-amber-800/50 whitespace-nowrap">${escapeHtml(row.status)}</span>`;

      $tbody.append(`
        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition-colors" data-id="${escapeHtml(row.sessionId || row.terminalId)}" data-db-id="${escapeHtml(row.sessionId || '')}">
          <td class="py-2.5 px-3 whitespace-nowrap">
            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-[#EBF1FD] dark:bg-blue-950/60 text-[#1D4ED8] dark:text-blue-300 border border-[#D7E3FC] dark:border-blue-900/60 font-mono whitespace-nowrap">${escapeHtml(row.terminalId)}</span>
          </td>
          <td class="py-2.5 px-3 whitespace-nowrap">
            <span class="px-2.5 py-1 rounded text-xs font-mono font-bold bg-[#FCA311] text-black inline-block shadow-2xs whitespace-nowrap">${escapeHtml(row.id)}</span>
          </td>
          <td class="py-2.5 px-3 whitespace-nowrap">
            <div class="flex items-center space-x-2.5 whitespace-nowrap">
              <div class="w-7 h-7 rounded-full ${row.avatarBg} flex items-center justify-center text-[10px] font-bold flex-shrink-0 shadow-xs">${escapeHtml(row.initials)}</div>
              <div class="flex flex-col whitespace-nowrap">
                <span class="font-semibold text-slate-900 dark:text-white leading-tight whitespace-nowrap">${escapeHtml(row.name)}</span>
                <span class="text-[10px] text-slate-500 dark:text-slate-400 whitespace-nowrap">${escapeHtml(row.role)}</span>
              </div>
            </div>
          </td>
          <td class="py-2.5 px-3 whitespace-nowrap">
            <div class="flex flex-col text-xs whitespace-nowrap">
              <span class="text-slate-800 dark:text-slate-200 font-medium whitespace-nowrap">${escapeHtml(row.email)}</span>
              <span class="text-slate-500 dark:text-slate-400 text-[11px] font-mono whitespace-nowrap">${escapeHtml(row.phone)}</span>
            </div>
          </td>
          <td class="py-2.5 px-3 whitespace-nowrap">
            <div class="flex items-center space-x-2 whitespace-nowrap">
              ${deviceIcon}
              <span class="text-slate-700 dark:text-slate-300 font-medium text-xs whitespace-nowrap">${escapeHtml(row.deviceName)}</span>
            </div>
          </td>
          <td class="py-3 px-3 whitespace-nowrap">
            <span class="font-mono font-bold text-slate-800 dark:text-slate-200 text-xs">${escapeHtml(row.timeSpent)}</span>
          </td>
          <td class="py-3 px-3 text-center whitespace-nowrap">
            ${statusPill}
          </td>
        </tr>
      `);
    });
  }

  $(document).on('click', '.tab-device-filter', function () {
    activeModalDeviceFilter = ($(this).data('type') || 'all').toLowerCase();
    $('.tab-device-filter').removeClass('bg-[#14213D] text-white').addClass('text-slate-600 dark:text-slate-300');
    $(this).addClass('bg-[#14213D] text-white').removeClass('text-slate-600 dark:text-slate-300');
    renderAllDevicesModal();
  });

  $(document).on('input keyup', '#modal-devices-search', function () {
    renderAllDevicesModal();
  });

  // =========================================================================
  // 5. BILLING & POS MANAGEMENT ENGINE
  // =========================================================================

  let _billsApiInFlight = null;

  function getBillingApiUrl() {
    return window.AureliaNotifications
      ? window.AureliaNotifications.resolveUrl('assets/api/billing.php')
      : 'assets/api/billing.php';
  }

  function mapApiBill(r) {
    const dbId = r && r.id !== undefined ? parseInt(r.id, 10) : 0;
    const billNumber = String((r && (r.bill_number || r.billNumber)) || '');
    const billCode = String((r && (r.bill_code || billNumber)) || (dbId > 0 ? ('bill-' + dbId) : ''));
    return {
      dbId: dbId > 0 ? dbId : null,
      id: billCode,
      billNumber: billNumber,
      date: String((r && (r.bill_date || r.date)) || new Date().toISOString()),
      customerName: String((r && (r.customer_name || r.customerName)) || ''),
      customerPhone: String((r && (r.customer_phone || r.customerPhone)) || ''),
      customerEmail: String((r && (r.customer_email || r.customerEmail)) || ''),
      customerAddress: String((r && (r.customer_address || r.customerAddress)) || ''),
      tableRoom: String((r && (r.table_room || r.tableRoom)) || ''),
      paymentMethod: String((r && (r.payment_method || r.paymentMethod)) || 'UPI'),
      status: String((r && r.status) || 'Paid'),
      emailSent: !!(r && (r.email_sent === true || r.email_sent === 1 || r.email_sent === '1' || r.emailSent)),
      linkedOrderId: (r && (r.linked_order_id || r.linkedOrderId)) || null,
      taxRate: Number((r && (r.tax_rate !== undefined ? r.tax_rate : r.taxRate)) ?? 5),
      discountType: String((r && (r.discount_type || r.discountType)) || 'flat'),
      discountVal: Number((r && (r.discount_val !== undefined ? r.discount_val : r.discountVal)) || 0),
      discountAmount: Number((r && (r.discount_amount !== undefined ? r.discount_amount : r.discountAmount)) || 0),
      subtotal: Number((r && r.subtotal) || 0),
      taxAmount: Number((r && (r.tax_amount !== undefined ? r.tax_amount : r.taxAmount)) || 0),
      grandTotal: Number((r && (r.grand_total !== undefined ? r.grand_total : r.grandTotal)) || 0),
      items: Array.isArray(r && r.items) ? r.items : []
    };
  }

  function syncBillingViews() {
    renderBillingHistory();
    if ($('#form-create-bill').length && !$('#form-create-bill').data('draft-id') && (!Array.isArray(currentBillItems) || currentBillItems.length === 0)) {
      const nextBillNum = generateNextBillNumber();
      $('#input-bill-number').val(nextBillNum);
      $('#bill-number-display').text(nextBillNum);
    }
    if ($('#modal-total-billings').length && !$('#modal-total-billings').hasClass('hidden') && typeof renderModalBillingsList === 'function') {
      renderModalBillingsList(false);
    }
    if (typeof renderDashboard === 'function') renderDashboard();
    if (typeof renderAnalyticsSection === 'function' && $('#section-analytics').length && !$('#section-analytics').hasClass('hidden')) {
      renderAnalyticsSection();
    }
    renderSidebarBadges();
  }

  function loadBillsFromApi(forceRefresh = false) {
    renderBillingHistory();
    if (_billsApiInFlight && !forceRefresh) return _billsApiInFlight;

    _billsApiInFlight = new Promise((resolve) => {
      $.ajax({
        url: getBillingApiUrl(),
        method: 'GET',
        dataType: 'json',
        success: function (res) {
          _billsApiInFlight = null;
          if (res && res.success && Array.isArray(res.data)) {
            Storage.set(STORAGE_KEYS.BILLS, res.data.map(mapApiBill));
            syncBillingViews();
          }
          resolve(res);
        },
        error: function () {
          _billsApiInFlight = null;
          resolve(null);
        }
      });
    });

    return _billsApiInFlight;
  }

  function initBillingSection() {
    const todayStr = getTodayDateStr();
    const $historyToInput = $('#filter-history-date-to');
    if ($historyToInput.length && (!$historyToInput.val() || $historyToInput.val() < todayStr)) {
      $historyToInput.val(todayStr);
    }

    initNewBillForm();
    loadMenuFromApi();
    loadCustomersFromApi();
    loadBillsFromApi();
    renderBillingHistory();
    consumePendingOrderForBilling();
    consumeResumeDraftBill();

    const path = window.location.pathname;
    if (path.includes('billing-details')) {
      switchBillingSubtab('history');
    } else if (path.includes('add-bill') || path.includes('billing')) {
      switchBillingSubtab('create');
    }

    try {
      const savedMsg = sessionStorage.getItem('aurelia_billing_saved_msg');
      if (savedMsg) {
        sessionStorage.removeItem('aurelia_billing_saved_msg');
        showToast(savedMsg, 'success');
      }
    } catch (e) { }
  }

  function populateBillingFromOrder(ord) {
    if (!ord) return;
    switchBillingSubtab('create');
    clearBillForm();

    const customers = Storage.get(STORAGE_KEYS.CUSTOMERS) || [];
    const ordPhoneDigits = String(ord.customerPhone || '').replace(/\D/g, '');
    const ordNameNorm = String(ord.customerName || '').trim().toLowerCase();
    const matchedCust = customers.find(c => {
      const cNameNorm = c && c.name ? c.name.trim().toLowerCase() : '';
      if (ordNameNorm && cNameNorm) {
        return cNameNorm === ordNameNorm;
      }
      return Boolean(ordPhoneDigits && c && c.phone && String(c.phone).replace(/\D/g, '') === ordPhoneDigits);
    });

    if (matchedCust && $(`#select-customer-dropdown option[value="${matchedCust.id}"]`).length) {
      $('input[name="customer-type"][value="existing"]').prop('checked', true);
      $('#wrapper-walkin-customer').addClass('hidden');
      $('#wrapper-existing-customer').removeClass('hidden');
      $('#select-customer-dropdown').val(matchedCust.id).trigger('change');
    } else {
      $('input[name="customer-type"][value="walkin"]').prop('checked', true);
      $('#wrapper-existing-customer').addClass('hidden');
      $('#wrapper-walkin-customer').removeClass('hidden');
      $('#input-walkin-name').val(ord.customerName || '');
      $('#input-walkin-phone').val(String(ord.customerPhone || '').replace(/[^0-9]/g, '').slice(0, 10));
      $('#input-walkin-email').val(ord.customerEmail || '');
    }

    $('#input-bill-tableref').val(String(ord.tableRoom || '').replace(/[^0-9]/g, '').slice(0, 3));
    $('#linked-order-banner').removeClass('hidden');
    $('#linked-order-id-label').text(ord.orderNumber || ord.id);
    $('#input-linked-order-id').val(ord.id);

    const menuItems = Storage.get(STORAGE_KEYS.MENU) || [];
    currentBillItems = (ord.items || []).map(it => {
      const menuMatch = menuItems.find(m => m.id === it.id || (m.name && it.name && m.name.toLowerCase() === it.name.toLowerCase()));
      const price = (Number(it.price) > 0)
        ? Number(it.price)
        : ((menuMatch && Number(menuMatch.price) > 0) ? Number(menuMatch.price) : 0);
      const qty = Number(it.qty) || 1;
      return {
        id: it.id || ('item-' + Date.now() + '-' + Math.random().toString(36).slice(2, 6)),
        name: it.name,
        category: (menuMatch && menuMatch.category) || it.category || 'Dining',
        price: price,
        qty: qty,
        subtotal: Math.round(price * qty * 100) / 100
      };
    });

    renderBillDraftItems();
    calculateLiveBillTotals();
    showToast(`Order ${ord.orderNumber || ord.id} loaded into billing draft.`, 'success');
  }

  function consumePendingOrderForBilling() {
    let pendingOrderId = null;
    try {
      pendingOrderId = localStorage.getItem(STORAGE_KEYS.PENDING_ORDER_BILL);
    } catch (e) {
      pendingOrderId = null;
    }
    if (!pendingOrderId || $('#form-create-bill').length === 0) return false;

    try {
      localStorage.removeItem(STORAGE_KEYS.PENDING_ORDER_BILL);
    } catch (e) { /* ignore */ }

    const orders = Storage.get(STORAGE_KEYS.ORDERS) || [];
    const ord = orders.find(o => o.id === pendingOrderId || o.orderNumber === pendingOrderId);
    if (!ord) return false;

    populateBillingFromOrder(ord);
    return true;
  }

  function convertOrderToBilling(orderId) {
    if (!orderId) return;
    const orders = Storage.get(STORAGE_KEYS.ORDERS) || [];
    const ord = orders.find(o => o.id === orderId || o.orderNumber === orderId);
    if (!ord) {
      showToast('Unable to locate order for billing.', 'error');
      return;
    }

    if ($('#form-create-bill').length === 0) {
      try {
        localStorage.setItem(STORAGE_KEYS.PENDING_ORDER_BILL, ord.id);
      } catch (e) { /* ignore */ }
      const targetUrl = window.AureliaNotifications ? window.AureliaNotifications.resolveUrl('billing-management/add-bill.php') : 'billing-management/add-bill.php';
      window.location.href = targetUrl;
      return;
    }

    window.location.hash = 'billing';
    switchSection('billing');
    populateBillingFromOrder(ord);
  }

  function switchBillingSubtab(subtab) {
    if (subtab === 'history') {
      $('#tab-btn-create-bill').removeClass('bg-[#14213D] text-white').addClass('text-[#14213D] hover:text-[#000000]');
      $('#tab-btn-billing-history').addClass('bg-[#14213D] text-white').removeClass('text-[#14213D] hover:text-[#000000]');
      $('#subtab-create-bill').addClass('hidden');
      $('#subtab-billing-history').removeClass('hidden');
      renderBillingHistory();
    } else {
      $('#tab-btn-billing-history').removeClass('bg-[#14213D] text-white').addClass('text-[#14213D] hover:text-[#000000]');
      $('#tab-btn-create-bill').addClass('bg-[#14213D] text-white').removeClass('text-[#14213D] hover:text-[#000000]');
      $('#subtab-billing-history').addClass('hidden');
      $('#subtab-create-bill').removeClass('hidden');
    }
  }

  $('#tab-btn-create-bill').on('click', () => switchBillingSubtab('create'));
  $('#tab-btn-billing-history').on('click', () => switchBillingSubtab('history'));

  function initNewBillForm() {
    const nextBillNum = generateNextBillNumber();
    $('#input-bill-number').val(nextBillNum);
    $('#bill-number-display').text(nextBillNum);

    const now = new Date();
    $('#bill-date-display').text(formatDateTime(now.toISOString()));

    populateCustomerDropdown();
    populateMenuItemPicker();

    calculateLiveBillTotals();
  }

  function generateNextBillNumber() {
    const bills = Storage.get(STORAGE_KEYS.BILLS);
    let maxId = 142;
    bills.forEach(b => {
      const match = (b.billNumber || '').match(/INV-2026-(\d+)/);
      if (match && match[1]) {
        const num = parseInt(match[1], 10);
        if (num > maxId) maxId = num;
      }
    });
    return 'INV-2026-' + String(maxId + 1).padStart(4, '0');
  }

  function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(String(email).trim().toLowerCase());
  }

  function populateCustomerDropdown() {
    const customers = (Storage.get(STORAGE_KEYS.CUSTOMERS) || []).slice();
    const $select = $('#select-customer-dropdown');
    if (!$select.length) return;
    const prevVal = $select.val();
    $select.find('option:not(:first)').remove();
    customers.forEach(c => {
      $select.append(`<option value="${escapeHtml(c.id)}" data-name="${escapeHtml(c.name)}" data-phone="${escapeHtml(c.phone)}" data-email="${escapeHtml(c.email || '')}" data-addr="${escapeHtml(c.address || '')}">${escapeHtml(c.name)} (${escapeHtml(c.phone)})</option>`);
    });
    if (prevVal && $select.find('option').filter((_, el) => el.value === String(prevVal)).length) {
      $select.val(prevVal);
    }
  }

  function populateMenuItemPicker() {
    const menu = Storage.get(STORAGE_KEYS.MENU) || [];
    const $select = $('#select-menu-item-picker');
    if (!$select.length) return;
    const prevVal = $select.val();
    $select.find('option:not(:first)').remove();
    menu.filter(m => m.available).forEach(item => {
      $select.append(`<option value="${escapeHtml(item.id)}" data-name="${escapeHtml(item.name)}" data-price="${item.price}" data-cat="${escapeHtml(item.category)}">${escapeHtml(item.name)} (${formatMoney(item.price)})</option>`);
    });
    if (prevVal && $select.find('option').filter((_, el) => el.value === String(prevVal)).length) {
      $select.val(prevVal);
    }
  }

  // Customer Radio Switch
  $('input[name="customer-type"]').on('change', function () {
    if ($(this).val() === 'walkin') {
      $('#wrapper-existing-customer').addClass('hidden');
      $('#wrapper-walkin-customer').removeClass('hidden');
    } else {
      $('#wrapper-walkin-customer').addClass('hidden');
      $('#wrapper-existing-customer').removeClass('hidden');
    }
  });

  $('#select-customer-dropdown').on('change', function () {
    const $opt = $(this).find('option:selected');
    const rawPhone = String($opt.data('phone') || '');
    const numericPhone = rawPhone.replace(/[^0-9]/g, '').slice(0, 10);
    const email = $opt.data('email') || '';
    $('#input-customer-phone-preview').val(numericPhone || rawPhone.slice(0, 10));
    $('#input-customer-email').val(email || '');
    $('#err-customer-select').addClass('hidden');
    if (email && isValidEmail(email)) {
      $('#err-customer-email').addClass('hidden');
    }
  });

  // Allow typing/editing numeric phone directly in Phone Number box & auto-match customer directory
  $('#input-customer-phone-preview').on('input', function () {
    const typedDigits = String($(this).val() || '').replace(/[^0-9]/g, '').slice(0, 10);
    if (typedDigits.length < 7) return;
    const customers = Storage.get(STORAGE_KEYS.CUSTOMERS) || [];
    const matched = customers.find(c => String(c.phone || '').replace(/[^0-9]/g, '').slice(0, 10) === typedDigits);
    if (matched && $('#select-customer-dropdown').val() !== String(matched.id)) {
      $('#select-customer-dropdown').val(matched.id);
      if (matched.email) $('#input-customer-email').val(matched.email);
      $('#err-customer-select, #err-customer-email').addClass('hidden');
    }
  });

  // Helper to validate and style guest email fields in real-time
  function validateGuestEmailField($input, $err, isRequired = true) {
    let val = $input.val() || '';
    if (/\s/.test(val)) {
      val = val.replace(/\s+/g, '');
      $input.val(val);
    }
    if (val.length > 80) {
      val = val.slice(0, 80);
      $input.val(val);
    }

    if (!val) {
      if (isRequired) {
        $input.addClass('border-rose-500 focus:border-rose-500 ring-1 ring-rose-500');
        $err.text('Valid email address is required (e.g. guest@domain.com)').removeClass('hidden');
        return false;
      } else {
        $input.removeClass('border-rose-500 focus:border-rose-500 ring-1 ring-rose-500');
        $err.addClass('hidden');
        return true;
      }
    }

    // Disallow purely numeric input (e.g. user typed phone number or repeated digits into email)
    if (/^\d+$/.test(val)) {
      $input.addClass('border-rose-500 focus:border-rose-500 ring-1 ring-rose-500');
      $err.text('Email cannot contain only numbers (e.g. guest@domain.com)').removeClass('hidden');
      return false;
    }

    if (isValidEmail(val)) {
      $input.removeClass('border-rose-500 focus:border-rose-500 ring-1 ring-rose-500');
      $err.addClass('hidden');
      return true;
    } else {
      $input.addClass('border-rose-500 focus:border-rose-500 ring-1 ring-rose-500');
      $err.text('Valid email address is required (e.g. guest@domain.com)').removeClass('hidden');
      return false;
    }
  }

  // Prevent spaces from being typed into email inputs
  $(document).on('keydown', '#input-customer-email, #input-walkin-email, #cust-input-email, input[type="email"]', function (e) {
    if (e.key === ' ' || e.keyCode === 32) {
      e.preventDefault();
      return false;
    }
  });

  // Live input & paste filter for Guest Email (Existing Customer)
  $('#input-customer-email').on('input paste', function () {
    let val = $(this).val().replace(/\s+/g, '');
    if (val.length > 80) val = val.slice(0, 80);
    $(this).val(val);

    if (!val) {
      $(this).addClass('border-rose-500 focus:border-rose-500 ring-1 ring-rose-500');
      $('#err-customer-email').text('Valid email address is required (e.g. guest@domain.com)').removeClass('hidden');
      return;
    }

    if (/^\d+$/.test(val)) {
      $(this).addClass('border-rose-500 focus:border-rose-500 ring-1 ring-rose-500');
      $('#err-customer-email').text('Email cannot contain only numbers (e.g. guest@domain.com)').removeClass('hidden');
    } else if (isValidEmail(val)) {
      $(this).removeClass('border-rose-500 focus:border-rose-500 ring-1 ring-rose-500');
      $('#err-customer-email').addClass('hidden');
    } else if (val.includes('@') && val.split('@')[1] && val.split('@')[1].includes('.')) {
      $(this).addClass('border-rose-500 focus:border-rose-500 ring-1 ring-rose-500');
      $('#err-customer-email').text('Valid email address is required (e.g. guest@domain.com)').removeClass('hidden');
    }
  }).on('blur', function () {
    validateGuestEmailField($(this), $('#err-customer-email'), true);
  });

  // Live input & paste filter for Guest Email (Walk-in Guest)
  $('#input-walkin-email').on('input paste', function () {
    let val = $(this).val().replace(/\s+/g, '');
    if (val.length > 80) val = val.slice(0, 80);
    $(this).val(val);

    if (!val) {
      $(this).addClass('border-rose-500 focus:border-rose-500 ring-1 ring-rose-500');
      $('#err-walkin-email').text('Valid email address is required (e.g. guest@domain.com)').removeClass('hidden');
      return;
    }

    if (/^\d+$/.test(val)) {
      $(this).addClass('border-rose-500 focus:border-rose-500 ring-1 ring-rose-500');
      $('#err-walkin-email').text('Email cannot contain only numbers (e.g. guest@domain.com)').removeClass('hidden');
    } else if (isValidEmail(val)) {
      $(this).removeClass('border-rose-500 focus:border-rose-500 ring-1 ring-rose-500');
      $('#err-walkin-email').addClass('hidden');
    } else if (val.includes('@') && val.split('@')[1] && val.split('@')[1].includes('.')) {
      $(this).addClass('border-rose-500 focus:border-rose-500 ring-1 ring-rose-500');
      $('#err-walkin-email').text('Valid email address is required (e.g. guest@domain.com)').removeClass('hidden');
    }
  }).on('blur', function () {
    validateGuestEmailField($(this), $('#err-walkin-email'), true);
  });

  // Live input & paste filter for Customer Modal Email
  $('#cust-input-email').on('input paste', function () {
    let val = $(this).val().replace(/\s+/g, '');
    if (val.length > 80) val = val.slice(0, 80);
    $(this).val(val);

    const $err = $('#err-cust-email');
    if (!val) {
      $(this).removeClass('border-rose-500 focus:border-rose-500 ring-1 ring-rose-500');
      $err.addClass('hidden');
      return;
    }

    if (/^\d+$/.test(val)) {
      $(this).addClass('border-rose-500 focus:border-rose-500 ring-1 ring-rose-500');
      $err.text('Email cannot contain only numbers (e.g. guest@domain.com)').removeClass('hidden');
    } else if (isValidEmail(val)) {
      $(this).removeClass('border-rose-500 focus:border-rose-500 ring-1 ring-rose-500');
      $err.addClass('hidden');
    }
  }).on('blur', function () {
    const val = $.trim($(this).val());
    if (val) {
      validateGuestEmailField($(this), $('#err-cust-email'), false);
    } else {
      $(this).removeClass('border-rose-500 focus:border-rose-500 ring-1 ring-rose-500');
      $('#err-cust-email').addClass('hidden');
    }
  });

  // Discount Type Switcher
  $('#btn-discount-pct').on('click', function () {
    currentDiscountType = 'percent';
    $(this).addClass('bg-[#14213D] text-white').removeClass('text-slate-500');
    $('#btn-discount-flat').removeClass('bg-[#14213D] text-white').addClass('text-slate-500');
    calculateLiveBillTotals();
  });

  $('#btn-discount-flat').on('click', function () {
    currentDiscountType = 'flat';
    $(this).addClass('bg-[#14213D] text-white').removeClass('text-slate-500');
    $('#btn-discount-pct').removeClass('bg-[#14213D] text-white').addClass('text-slate-500');
    calculateLiveBillTotals();
  });

  $('#input-discount-val').on('input change keyup', calculateLiveBillTotals);

  // Add Item to Bill Draft
  $('#btn-add-item-to-bill').on('click', function () {
    const $opt = $('#select-menu-item-picker').find('option:selected');
    const id = $opt.val();
    if (!id) {
      showToast('Please select a menu item first.', 'error');
      return;
    }

    const name = $opt.data('name') || $opt.attr('data-name') || 'Item';
    const category = $opt.data('cat') || $opt.attr('data-cat') || 'General';
    const rawPrice = $opt.data('price') !== undefined ? $opt.data('price') : $opt.attr('data-price');
    const price = Number(rawPrice) || 0;
    const qty = parseInt($('#input-item-qty').val(), 10) || 1;

    const existing = currentBillItems.find(it => it.id === id);
    if (existing) {
      existing.qty += qty;
      existing.subtotal = Math.round(existing.qty * existing.price * 100) / 100;
    } else {
      currentBillItems.push({
        id: id,
        name: name,
        category: category,
        price: price,
        qty: qty,
        subtotal: Math.round(price * qty * 100) / 100
      });
    }

    $('#select-menu-item-picker').val('');
    $('#input-item-qty').val(1);

    renderBillDraftItems();
    calculateLiveBillTotals();
  });

  function renderBillDraftItems() {
    const $tbody = $('#bill-items-tbody');
    $tbody.empty();

    if (currentBillItems.length === 0) {
      $('#bill-items-empty').removeClass('hidden');
    } else {
      $('#bill-items-empty').addClass('hidden');
      currentBillItems.forEach((it, idx) => {
        $tbody.append(`
          <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition-colors" data-index="${idx}">
            <td class="py-2.5 px-3 font-semibold text-slate-900 dark:text-white">${escapeHtml(it.name)}</td>
            <td class="py-2.5 px-3 text-slate-500 font-medium">${escapeHtml(it.category || 'General')}</td>
            <td class="py-2.5 px-2 text-center">
              <input type="number" min="1" max="99" value="${it.qty}" class="bill-item-qty-input Aurelia-input w-16 py-1 px-1.5 text-center text-xs font-bold" data-index="${idx}">
            </td>
            <td class="py-2.5 px-3 text-center text-slate-600 dark:text-slate-300">${formatMoney(it.price)}</td>
            <td class="py-2.5 px-3 text-center font-bold text-slate-900 dark:text-white bill-item-subtotal">${formatMoney(it.subtotal)}</td>
            <td class="py-2.5 px-2 text-center">
              <button type="button" class="btn-remove-bill-item text-rose-500 hover:text-rose-700 font-bold text-base cursor-pointer" data-index="${idx}" title="Remove item">&times;</button>
            </td>
          </tr>
        `);
      });
    }
  }

  // Live quantity change without destroying input element while typing
  function updateBillItemQty($input, isBlur) {
    const idx = parseInt($input.data('index'), 10);
    const rawVal = $input.val();
    if (!isBlur && rawVal === '') return;
    let newQty = Math.min(99, Math.max(1, parseInt(rawVal, 10) || 1));
    if (isBlur) $input.val(newQty);
    if (currentBillItems[idx]) {
      currentBillItems[idx].qty = newQty;
      currentBillItems[idx].subtotal = Math.round(newQty * Number(currentBillItems[idx].price || 0) * 100) / 100;
      $input.closest('tr').find('.bill-item-subtotal').text(formatMoney(currentBillItems[idx].subtotal));
      calculateLiveBillTotals();
    }
  }

  $(document).on('input', '.bill-item-qty-input', function () { updateBillItemQty($(this), false); });
  $(document).on('change blur', '.bill-item-qty-input', function () { updateBillItemQty($(this), true); });

  $(document).on('click', '.btn-remove-bill-item', function () {
    const idx = parseInt($(this).data('index'), 10);
    if (!isNaN(idx) && idx >= 0 && idx < currentBillItems.length) {
      currentBillItems.splice(idx, 1);
      renderBillDraftItems();
      calculateLiveBillTotals();
    }
  });

  function getConfiguredGstRate() {
    try {
      const raw = localStorage.getItem('aurelia_hotel_info');
      if (raw) {
        const parsed = JSON.parse(raw);
        if (parsed && parsed.gstRate !== undefined && parsed.gstRate !== null && parsed.gstRate !== '') {
          const n = parseFloat(parsed.gstRate);
          if (Number.isFinite(n) && n >= 0 && n <= 100) {
            return Math.round(n * 100) / 100;
          }
        }
      }
    } catch (e) { }
    return 5;
  }

  function formatGstRateLabel(rate) {
    const num = Number(rate);
    if (!Number.isFinite(num) || num < 0) return '5';
    return Number.isInteger(num) ? String(num) : String(Number(num.toFixed(2)));
  }

  function calculateLiveBillTotals() {
    const subtotal = currentBillItems.reduce((acc, it) => acc + (Number(it.subtotal) || 0), 0);
    const rawDiscount = parseFloat($('#input-discount-val').val());
    const discountVal = (isNaN(rawDiscount) || rawDiscount < 0) ? 0 : rawDiscount;

    let discountAmount = 0;
    const discType = (typeof currentDiscountType !== 'undefined' && currentDiscountType) ? currentDiscountType : 'percent';
    if (discType === 'percent') {
      discountAmount = (subtotal * Math.min(100, Math.max(0, discountVal))) / 100;
    } else {
      discountAmount = Math.min(subtotal, Math.max(0, discountVal));
    }
    discountAmount = Math.round(discountAmount * 100) / 100;

    const discountedSubtotal = Math.max(0, subtotal - discountAmount);

    // Dynamic GST % from Hotel Information settings (CGST + SGST split equally)
    const taxRate = getConfiguredGstRate();
    const taxRateLabel = formatGstRateLabel(taxRate);
    const taxAmount = Math.round(((discountedSubtotal * taxRate) / 100) * 100) / 100;
    const cgst = Math.round((taxAmount / 2) * 100) / 100;
    const sgst = Math.round((taxAmount - cgst) * 100) / 100;

    const grandTotal = Math.round((discountedSubtotal + taxAmount) * 100) / 100;

    $('#summary-subtotal').text(formatMoney(subtotal));
    $('#summary-discount-amount').text('- ' + formatMoney(discountAmount));
    $('#summary-cgst').text(formatMoney(cgst));
    $('#summary-sgst').text(formatMoney(sgst));
    $('#summary-tax-label').text(`GST (${taxRateLabel}%):`);
    $('#summary-tax-amount').text(formatMoney(taxAmount));
    $('#summary-grand-total').text(formatMoney(grandTotal));

    return {
      subtotal,
      discountAmount,
      taxRate,
      taxAmount,
      cgst,
      sgst,
      grandTotal
    };
  }

  function syncGstRateLabels() {
    const rate = getConfiguredGstRate();
    const rateLabel = formatGstRateLabel(rate);
    const halfLabel = formatGstRateLabel(Math.round((rate / 2) * 100) / 100);
    $('#summary-tax-label').text(`GST (${rateLabel}%):`);
    $('#dashboard-gst-label').text(`GST (${rateLabel}%)`);
    $('#modal-billings-gst-label').text(`GST (${rateLabel}%)`);
    $('#analytics-gst-label').text(`Total Tax (GST ${rateLabel}%)`);
    $('#analytics-gst-split').text(`CGST ${halfLabel}% + SGST ${halfLabel}%`);
  }

  $(window).on('aurelia:settings-loaded aurelia:gst-rate-updated', function () {
    syncGstRateLabels();
    if ($('#form-create-bill').length) {
      calculateLiveBillTotals();
    }
  });

  $(window).on('storage', function (e) {
    const ev = e.originalEvent || e;
    if (ev.key === 'aurelia_hotel_info' && $('#form-create-bill').length) {
      calculateLiveBillTotals();
    }
  });

  function consumeResumeDraftBill() {
    try {
      const raw = sessionStorage.getItem('aurelia_bill_resume_draft');
      if (!raw) return;
      sessionStorage.removeItem('aurelia_bill_resume_draft');
      const bill = JSON.parse(raw);
      if (!bill) return;

      $('#form-create-bill').data('draft-id', bill.id);
      $('#form-create-bill').data('edit-db-id', bill.dbId || 0);
      $('#form-create-bill').data('edit-status', bill.status || '');
      $('#form-create-bill').data('edit-date', bill.date || '');

      currentBillItems = (bill.items || []).map(it => ({
        id: it.id || ('item-' + Date.now() + Math.random()),
        name: it.name,
        category: it.category || 'Special',
        price: Number(it.price) || 0,
        qty: Number(it.qty) || 1,
        subtotal: Number(it.subtotal) || (Number(it.price) * Number(it.qty))
      }));

      $('#input-bill-number').val(bill.billNumber || generateNextBillNumber());
      $('#bill-number-display').text($('#input-bill-number').val());
      if (bill.date) {
        $('#bill-date-display').text(formatDateTime(bill.date));
      }
      $('#input-bill-tableref').val(String(bill.tableRoom || '').replace(/[^0-9]/g, '').slice(0, 3));

      if (bill.paymentMethod && ['UPI', 'Card', 'Cash'].includes(bill.paymentMethod)) {
        $('#select-payment-method').val(bill.paymentMethod).trigger('change');
      }

      if (bill.linkedOrderId) {
        $('#input-linked-order-id').val(bill.linkedOrderId);
        $('#linked-order-id-label').text(bill.linkedOrderId);
        $('#linked-order-banner').removeClass('hidden');
      }

      if (bill.customerName && bill.customerName !== 'Draft Guest') {
        $('input[name="customer-type"][value="walkin"]').prop('checked', true);
        $('#wrapper-existing-customer').addClass('hidden');
        $('#wrapper-walkin-customer').removeClass('hidden');
        $('#input-walkin-name').val(bill.customerName);
        $('#input-walkin-phone').val(bill.customerPhone && bill.customerPhone !== '-' ? String(bill.customerPhone).replace(/[^0-9]/g, '').slice(0, 10) : '');
        $('#input-walkin-email').val(bill.customerEmail || '');
      }

      $('#input-discount-val').val(bill.discountVal || 0);
      if (bill.discountType === 'flat') {
        $('#btn-discount-flat').click();
      } else {
        $('#btn-discount-pct').click();
      }

      renderBillDraftItems();
      calculateLiveBillTotals();
      const isDraftBill = (bill.status || '').toLowerCase() === 'draft';
      showToast(isDraftBill ? `Draft ${bill.billNumber} loaded into editor.` : `Invoice ${bill.billNumber} loaded for editing.`, 'info');
    } catch (e) {
      console.warn('Error loading resume draft:', e);
    }
  }

  function clearBillForm() {
    currentBillItems = [];
    $('#form-create-bill')[0].reset();
    $('#form-create-bill').removeData('draft-id').removeData('edit-db-id').removeData('edit-status').removeData('edit-date');
    $('#select-payment-method').trigger('change');
    $('#input-discount-val').val('0');
    currentDiscountType = 'percent';
    $('#btn-discount-pct').addClass('bg-[#14213D] text-white').removeClass('text-slate-500');
    $('#btn-discount-flat').removeClass('bg-[#14213D] text-white').addClass('text-slate-500');
    $('#linked-order-banner').addClass('hidden');
    $('#input-linked-order-id').val('');
    $('#input-customer-phone-preview').val('');
    $('#input-customer-email').val('');
    $('#input-walkin-email').val('');
    $('#err-customer-email, #err-walkin-email, #err-customer-select, #err-walkin-name, #err-walkin-phone').addClass('hidden');
    $('#input-customer-email, #input-walkin-email, #cust-input-email').removeClass('border-rose-500 focus:border-rose-500 ring-1 ring-rose-500');
    $('#check-send-email-invoice, #check-walkin-send-email').prop('checked', true);
    $('#wrapper-walkin-customer').addClass('hidden');
    $('#wrapper-existing-customer').removeClass('hidden');
    $('input[name="customer-type"][value="existing"]').prop('checked', true);

    initNewBillForm();
    renderBillDraftItems();
    calculateLiveBillTotals();
  }

  $('#btn-clear-bill-draft').on('click', function (e) {
    e.preventDefault();
    if (currentBillItems.length === 0) {
      showToast('Please add at least one item before saving as draft.', 'warning');
      return;
    }

    const customerType = $('input[name="customer-type"]:checked').val();
    let customerName = '';
    let customerPhone = '';
    let customerEmail = '';
    let customerAddress = '';
    let customerId = null;

    if (customerType === 'existing') {
      const $opt = $('#select-customer-dropdown').find('option:selected');
      customerId = $opt.val() || null;
      if (customerId) {
        customerName = $opt.data('name') || '';
        customerPhone = $.trim($('#input-customer-phone-preview').val()).replace(/[^0-9]/g, '') || ($opt.data('phone') || '');
        customerAddress = $opt.data('addr') || '';
      }
      customerEmail = $.trim($('#input-customer-email').val());
    } else {
      customerName = $.trim($('#input-walkin-name').val());
      customerPhone = $.trim($('#input-walkin-phone').val());
      customerEmail = $.trim($('#input-walkin-email').val());
    }

    if (!customerName) {
      customerName = 'Draft Guest';
    }

    const billNumber = $('#input-bill-number').val() || generateNextBillNumber();
    const tableRoom = $.trim($('#input-bill-tableref').val()) || 'Counter 01';
    const paymentMethod = $('#select-payment-method').val() || 'Unpaid';
    const linkedOrderId = $('#input-linked-order-id').val() || null;
    const totals = calculateLiveBillTotals();

    const existingDraftId = $('#form-create-bill').data('draft-id');
    const draftId = existingDraftId || ('bill-draft-' + Date.now());

    const draftBill = {
      id: draftId,
      billNumber: billNumber,
      date: new Date().toISOString(),
      customerName: customerName,
      customerPhone: customerPhone || '-',
      customerEmail: customerEmail || '',
      customerAddress: customerAddress || '',
      tableRoom: tableRoom,
      paymentMethod: paymentMethod,
      status: 'Draft',
      emailSent: false,
      linkedOrderId: linkedOrderId,
      taxRate: totals.taxRate,
      subtotal: totals.subtotal,
      discountType: currentDiscountType,
      discountVal: parseFloat($('#input-discount-val').val()) || 0,
      discountAmount: totals.discountAmount,
      taxAmount: totals.taxAmount,
      grandTotal: totals.grandTotal,
      items: JSON.parse(JSON.stringify(currentBillItems))
    };

    const bills = Storage.get(STORAGE_KEYS.BILLS, []);
    const existingDraftObj = existingDraftId ? bills.find(b => String(b.id) === String(existingDraftId)) : null;
    const editDbId = (existingDraftObj && existingDraftObj.dbId) || $('#form-create-bill').data('edit-db-id') || 0;

    const $draftBtn = $(this);
    $draftBtn.prop('disabled', true);

    $.ajax({
      url: getBillingApiUrl(),
      method: 'POST',
      dataType: 'json',
      data: {
        action: editDbId ? 'update' : 'save_draft',
        db_id: editDbId,
        draft_id: existingDraftId || '',
        bill_code: draftId,
        bill_number: billNumber,
        bill_date: draftBill.date,
        customer_name: customerName,
        customer_phone: draftBill.customerPhone,
        customer_email: customerEmail || '',
        customer_address: draftBill.customerAddress || '',
        table_room: tableRoom,
        payment_method: paymentMethod,
        status: 'Draft',
        email_sent: 0,
        linked_order_id: linkedOrderId || '',
        tax_rate: totals.taxRate,
        discount_type: currentDiscountType,
        discount_val: draftBill.discountVal,
        discount_amount: totals.discountAmount,
        subtotal: totals.subtotal,
        tax_amount: totals.taxAmount,
        grand_total: totals.grandTotal,
        items: JSON.stringify(draftBill.items)
      },
      success: function (res) {
        if (!res || !res.success || !res.data) {
          showToast((res && res.message) || 'Failed to save draft invoice.', 'error');
          return;
        }
        const savedDraft = mapApiBill(res.data);
        const latestBills = Storage.get(STORAGE_KEYS.BILLS, []);
        const idx = latestBills.findIndex(b => (existingDraftId && String(b.id) === String(existingDraftId)) || (savedDraft.dbId && b.dbId === savedDraft.dbId));
        if (idx !== -1) {
          latestBills[idx] = savedDraft;
        } else {
          latestBills.unshift(savedDraft);
        }
        Storage.set(STORAGE_KEYS.BILLS, latestBills);

        if (window.AureliaNotifications) {
          window.AureliaNotifications.push({
            title: 'Payment Pending (Draft Bill)',
            description: `Invoice ${savedDraft.billNumber} (${formatMoney(savedDraft.grandTotal)}) saved as Draft for ${savedDraft.customerName}.`,
            category: 'Billing & Payments',
            module: 'Billing & Payments',
            recordId: savedDraft.billNumber,
            actionLabel: 'View Bill',
            actionUrl: `billing-management/billing-details.php?bill=${encodeURIComponent(savedDraft.id)}`,
            important: true,
            dedupeKey: `bill-draft-${savedDraft.id}`
          });
        }

        clearBillForm();
        syncBillingViews();
        showToast(`Invoice ${savedDraft.billNumber} saved as Draft in MySQL. View anytime in Billing Details.`, 'success');
      },
      error: function (xhr) {
        const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Error saving draft invoice to MySQL.';
        showToast(msg, 'error');
      },
      complete: function () {
        $draftBtn.prop('disabled', false);
      }
    });
  });

  // Unlink Order
  $('#btn-clear-linked-order').on('click', function () {
    $('#input-linked-order-id').val('');
    $('#linked-order-banner').addClass('hidden');
    showToast('Unlinked from kitchen order.', 'success');
  });

  // Save / Complete Bill Process
  function processSaveBill(andPrint = false, andPdf = false) {
    if (currentBillItems.length === 0) {
      showToast('Please add at least one menu item to the invoice.', 'error');
      return null;
    }

    const customerType = $('input[name="customer-type"]:checked').val();
    let customerName = '';
    let customerPhone = '';
    let customerEmail = '';
    let customerAddress = '';
    let customerId = null;
    let isNewWalkinCustomer = false;
    let shouldSendEmail = true;

    if (customerType === 'existing') {
      const $opt = $('#select-customer-dropdown').find('option:selected');
      customerId = $opt.val();
      if (!customerId) {
        $('#err-customer-select').removeClass('hidden');
        showToast('Please select a saved customer or use walk-in guest.', 'error');
        return null;
      }
      customerName = $opt.data('name');
      const typedPreviewPhone = $.trim($('#input-customer-phone-preview').val()).replace(/[^0-9]/g, '').slice(0, 10);
      if (typedPreviewPhone && typedPreviewPhone.length !== 10) {
        $('#input-customer-phone-preview').focus();
        showToast('Customer phone number must be 10 digits.', 'error');
        return null;
      }
      customerPhone = typedPreviewPhone || String($opt.data('phone') || '').replace(/[^0-9]/g, '').slice(0, 10);
      customerAddress = $opt.data('addr');
      customerEmail = $.trim($('#input-customer-email').val());

      if (!customerEmail || !isValidEmail(customerEmail)) {
        $('#err-customer-email').removeClass('hidden');
        $('#input-customer-email').addClass('border-rose-500 focus:border-rose-500 ring-1 ring-rose-500').focus();
        showToast('Valid guest email address is required for digital e-invoice generation.', 'error');
        return null;
      }
      $('#err-customer-email').addClass('hidden');
      $('#input-customer-email').removeClass('border-rose-500 focus:border-rose-500 ring-1 ring-rose-500');
      shouldSendEmail = $('#check-send-email-invoice').is(':checked');
    } else {
      customerName = $.trim($('#input-walkin-name').val());
      customerPhone = $.trim($('#input-walkin-phone').val()).replace(/[^0-9]/g, '').slice(0, 10);
      customerEmail = $.trim($('#input-walkin-email').val());

      if (!customerName) {
        $('#err-walkin-name').removeClass('hidden');
        $('#input-walkin-name').focus();
        return null;
      }
      if (!/^\d{10}$/.test(customerPhone)) {
        $('#err-walkin-phone').removeClass('hidden');
        $('#input-walkin-phone').focus();
        showToast('Walk-in phone number must be exactly 10 digits.', 'error');
        return null;
      }
      if (!customerEmail || !isValidEmail(customerEmail)) {
        $('#err-walkin-email').removeClass('hidden');
        $('#input-walkin-email').addClass('border-rose-500 focus:border-rose-500 ring-1 ring-rose-500').focus();
        showToast('Valid guest email address is required (e.g. guest@domain.com).', 'error');
        return null;
      }
      $('#err-walkin-email').addClass('hidden');
      $('#input-walkin-email').removeClass('border-rose-500 focus:border-rose-500 ring-1 ring-rose-500');
      shouldSendEmail = $('#check-walkin-send-email').is(':checked');

      // Check if walk-in guest should be saved to directory
      if ($('#check-save-walkin').is(':checked')) {
        const customers = ensureCustomerIds(Storage.get(STORAGE_KEYS.CUSTOMERS)).normalized;
        const newCust = {
          id: 'cust-' + Date.now(),
          customerId: getNextCustomerId(customers),
          name: customerName,
          phone: customerPhone,
          email: customerEmail,
          address: 'Walk-in Guest',
          visits: 0,
          totalSpend: 0
        };
        customers.unshift(newCust);
        Storage.set(STORAGE_KEYS.CUSTOMERS, customers);
        customerId = newCust.id;
        isNewWalkinCustomer = true;
        populateCustomerDropdown();
        if (window.AureliaNotifications) {
          window.AureliaNotifications.push({
            title: 'New Customer Added',
            description: `Walk-in guest ${customerName} (${newCust.customerId}) added to Guest Registry.`,
            category: 'Customers',
            module: 'Customer Management',
            recordId: newCust.customerId,
            actionLabel: 'View Customer',
            actionUrl: 'customer.php',
            important: false,
            dedupeKey: `cust-add-${newCust.id}`
          });
        }
      }
    }

    const billNumber = $('#input-bill-number').val() || generateNextBillNumber();
    const tableRoom = $.trim($('#input-bill-tableref').val()) || 'Counter 01';
    const paymentMethod = $('#select-payment-method').val() || 'UPI';
    const linkedOrderId = $('#input-linked-order-id').val() || null;
    const totals = calculateLiveBillTotals();

    const existingDraftId = $('#form-create-bill').data('draft-id');
    const editDbIdFromForm = $('#form-create-bill').data('edit-db-id') || 0;
    const editStatusFromForm = String($('#form-create-bill').data('edit-status') || '').toLowerCase();
    const editDateFromForm = $('#form-create-bill').data('edit-date') || '';
    const bills = Storage.get(STORAGE_KEYS.BILLS) || [];
    const existingDraftObj = existingDraftId ? bills.find(b => String(b.id) === String(existingDraftId)) : null;
    const resolvedEditDbId = (existingDraftObj && existingDraftObj.dbId) || editDbIdFromForm || 0;
    const isEditingPaidBill = Boolean(resolvedEditDbId && editStatusFromForm && editStatusFromForm !== 'draft');
    const resolvedBillDate = isEditingPaidBill && editDateFromForm ? editDateFromForm : new Date().toISOString();

    const newBill = {
      id: existingDraftId || ('bill-' + Date.now()),
      dbId: resolvedEditDbId || undefined,
      billNumber: billNumber,
      date: resolvedBillDate,
      customerName: customerName,
      customerPhone: customerPhone,
      customerEmail: customerEmail,
      customerAddress: customerAddress || '',
      tableRoom: tableRoom,
      paymentMethod: paymentMethod,
      status: 'Paid',
      emailSent: shouldSendEmail,
      linkedOrderId: linkedOrderId,
      taxRate: totals.taxRate,
      subtotal: totals.subtotal,
      discountType: currentDiscountType,
      discountVal: parseFloat($('#input-discount-val').val()) || 0,
      discountAmount: totals.discountAmount,
      taxAmount: totals.taxAmount,
      grandTotal: totals.grandTotal,
      items: JSON.parse(JSON.stringify(currentBillItems))
    };

    if (existingDraftId) {
      const draftIdx = bills.findIndex(b => String(b.id) === String(existingDraftId));
      if (draftIdx !== -1) bills.splice(draftIdx, 1);
    }
    bills.unshift(newBill);
    Storage.set(STORAGE_KEYS.BILLS, bills);

    $.ajax({
      url: getBillingApiUrl(),
      method: 'POST',
      dataType: 'json',
      data: {
        action: resolvedEditDbId ? 'update' : 'create',
        db_id: resolvedEditDbId,
        draft_id: existingDraftId || '',
        bill_code: newBill.id,
        bill_number: billNumber,
        bill_date: newBill.date,
        customer_name: customerName,
        customer_phone: customerPhone,
        customer_email: customerEmail,
        customer_address: customerAddress || '',
        table_room: tableRoom,
        payment_method: paymentMethod,
        status: 'Paid',
        email_sent: shouldSendEmail ? 1 : 0,
        linked_order_id: linkedOrderId || '',
        tax_rate: totals.taxRate,
        discount_type: currentDiscountType,
        discount_val: newBill.discountVal,
        discount_amount: totals.discountAmount,
        subtotal: totals.subtotal,
        tax_amount: totals.taxAmount,
        grand_total: totals.grandTotal,
        items: JSON.stringify(newBill.items)
      },
      success: function (res) {
        if (res && res.success && res.data) {
          const savedBill = mapApiBill(res.data);
          const latestBills = Storage.get(STORAGE_KEYS.BILLS, []);
          const idx = latestBills.findIndex(b => String(b.id) === String(newBill.id) || (existingDraftId && String(b.id) === String(existingDraftId)) || (savedBill.dbId && b.dbId === savedBill.dbId));
          if (idx !== -1) {
            latestBills[idx] = savedBill;
          } else {
            latestBills.unshift(savedBill);
          }
          Storage.set(STORAGE_KEYS.BILLS, latestBills);
          syncBillingViews();
        }
      },
      error: function (xhr) {
        const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Warning: Invoice created locally, but failed to sync to MySQL.';
        showToast(msg, 'error');
      }
    });

    // Update customer spend (skip double-counting when editing an already-paid invoice)
    if (customerId && !isEditingPaidBill) {
      const customers = ensureCustomerIds(Storage.get(STORAGE_KEYS.CUSTOMERS)).normalized;
      const c = customers.find(x => String(x.id) === String(customerId));
      if (c) {
        c.visits = (c.visits || 0) + 1;
        c.totalSpend = (c.totalSpend || 0) + totals.grandTotal;
        Storage.set(STORAGE_KEYS.CUSTOMERS, customers);

        const localMatchId = c.id;
        const apiData = isNewWalkinCustomer
          ? {
            action: 'create',
            name: c.name,
            phone: c.phone,
            email: c.email || '',
            address: c.address || 'Walk-in Guest',
            visits: c.visits,
            total_spend: c.totalSpend
          }
          : {
            action: 'record_visit',
            db_id: c.dbId || 0,
            customer_id: c.customerId || '',
            phone: c.phone || '',
            visits_delta: 1,
            spend_delta: totals.grandTotal
          };

        $.ajax({
          url: getCustomersApiUrl(),
          method: 'POST',
          dataType: 'json',
          data: apiData,
          success: function (res) {
            if (res && res.success && res.data) {
              const savedCust = mapApiCustomer(res.data);
              const latest = Storage.get(STORAGE_KEYS.CUSTOMERS) || [];
              const idx = latest.findIndex(x => String(x.id) === String(localMatchId) || (savedCust.dbId && x.dbId === savedCust.dbId));
              if (idx !== -1) {
                latest[idx] = savedCust;
              } else {
                latest.push(savedCust);
              }
              Storage.set(STORAGE_KEYS.CUSTOMERS, latest);
              syncCustomerViews();
            }
          }
        });
      }
    }

    // Update linked order status to Completed
    if (linkedOrderId) {
      const orders = Storage.get(STORAGE_KEYS.ORDERS);
      const ord = orders.find(o => o.id === linkedOrderId || o.orderNumber === linkedOrderId);
      if (ord) {
        ord.status = 'Completed';
        ord.billNumber = billNumber;
        Storage.set(STORAGE_KEYS.ORDERS, orders);
        $.ajax({
          url: getOrdersApiUrl(),
          method: 'POST',
          dataType: 'json',
          data: {
            action: 'link_bill',
            id: ord.dbId || 0,
            order_number: ord.orderNumber || ord.id,
            bill_number: billNumber,
            status: 'Completed'
          }
        });
        if (window.AureliaNotifications) {
          window.AureliaNotifications.push({
            title: 'Order Completed & Billed',
            description: `Order ${ord.orderNumber || ord.id} completed and settled under invoice ${billNumber}.`,
            category: 'Orders',
            module: 'Order Management',
            recordId: ord.orderNumber || ord.id,
            actionLabel: 'View Order',
            actionUrl: 'order.php',
            important: false,
            dedupeKey: `ord-complete-${ord.id}-${billNumber}`
          });
        }
      }
    }

    if (window.AureliaNotifications) {
      window.AureliaNotifications.push({
        title: 'Payment Received',
        description: `Payment of ${formatMoney(totals.grandTotal)} received via ${paymentMethod} for ${billNumber} (${customerName}).`,
        category: 'Billing & Payments',
        module: 'Billing & Payments',
        recordId: billNumber,
        actionLabel: 'View Bill',
        actionUrl: `billing-management/billing-details.php?bill=${encodeURIComponent(newBill.id)}`,
        important: false,
        dedupeKey: `bill-paid-${newBill.id}`
      });
    }

    if (isEditingPaidBill) {
      showToast(`Invoice ${billNumber} updated successfully.`, 'success');
    } else if (shouldSendEmail) {
      showToast(`Invoice ${billNumber} saved! Digital copy dispatched to ${customerEmail}.`, 'success');
    } else {
      showToast(`Invoice ${billNumber} saved successfully. View anytime in Billing Details.`, 'success');
    }

    // Trigger Print or PDF
    if (andPrint) {
      printInvoiceReceipt(newBill);
    } else if (andPdf) {
      downloadInvoicePDF(newBill);
    }

    clearBillForm();
    renderBillingHistory();
    renderDashboard();
    renderSidebarBadges();

    return newBill;
  }

  // Submit Button Handler (saves to website without downloading or redirecting)
  $('#btn-download-bill').on('click', function (e) {
    e.preventDefault();
    processSaveBill(false, false);
  });

  // Print Button Handler (saves and triggers printer dialog)
  $('#btn-print-bill').on('click', function (e) {
    e.preventDefault();
    processSaveBill(true, false);
  });

  $('#form-create-bill').on('submit', function (e) {
    e.preventDefault();
    processSaveBill(false, false);
  });

  // Billing History Table
  function renderBillingHistory() {
    const bills = Storage.get(STORAGE_KEYS.BILLS);
    const search = $.trim($('#filter-history-search').val()).toLowerCase();
    const payFilter = $('#filter-history-payment').val();
    const fromDate = $('#filter-history-date-from').val();
    let toDate = $('#filter-history-date-to').val();
    if (!toDate && fromDate) {
      toDate = getTodayDateStr();
      $('#filter-history-date-to').val(toDate);
    }

    // Update billing details stat cards if present
    const totalBillingVal = bills.reduce((sum, b) => sum + (Number(b.grandTotal) || 0), 0);
    const totalPaid = bills.filter(b => (b.status || 'Paid').toLowerCase() === 'paid').reduce((sum, b) => sum + (Number(b.grandTotal) || 0), 0);
    const totalTax = bills.reduce((sum, b) => sum + (Number(b.taxAmount) || 0), 0);

    $('#billing-details-stat-total').text(formatMoney(totalBillingVal));
    $('#billing-details-stat-paid').text(formatMoney(totalPaid));
    $('#billing-details-stat-count').text(bills.length);
    $('#billing-details-stat-tax').text(formatMoney(totalTax));

    let filtered = bills.filter(b => {
      const matchSearch = !search ||
        (b.billNumber && b.billNumber.toLowerCase().includes(search)) ||
        (b.customerName && b.customerName.toLowerCase().includes(search)) ||
        (b.customerPhone && b.customerPhone.includes(search)) ||
        (b.status && b.status.toLowerCase().includes(search));

      const matchPay = !payFilter || (b.paymentMethod === payFilter) || (payFilter === 'Draft' && (b.status || '').toLowerCase() === 'draft') || (payFilter === 'Unpaid' && (b.paymentMethod === 'Unpaid' || (b.status || '').toLowerCase() === 'draft'));

      const bDate = (b.date || '').substring(0, 10);
      const matchFrom = !fromDate || (bDate >= fromDate);
      const matchTo = !toDate || (bDate <= toDate);

      return matchSearch && matchPay && matchFrom && matchTo;
    });

    const $tbody = $('#billing-history-tbody');
    $tbody.empty();

    if (filtered.length === 0) {
      $tbody.append(`
        <tr>
          <td colspan="7" class="py-8 text-center text-slate-400">No invoices match your filter criteria.</td>
        </tr>
      `);
    } else {
      filtered.forEach(b => {
        $tbody.append(`
          <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition-colors" data-id="${escapeHtml(b.id)}" data-db-id="${escapeHtml(b.dbId || '')}">
            <td class="py-2.5 px-3 font-mono font-bold text-[#14213D] whitespace-nowrap">${escapeHtml(b.billNumber)}</td>
            <td class="py-2.5 px-3 whitespace-nowrap">
              <div class="inline-flex flex-col text-left whitespace-nowrap">
                <div class="font-bold text-slate-900 dark:text-white whitespace-nowrap">${escapeHtml(b.customerName)}</div>
                <div class="text-[11px] text-slate-400 font-mono whitespace-nowrap">${escapeHtml(b.customerPhone || '-')}</div>
                ${b.customerEmail ? `<div class="text-[10px] text-amber-600 font-medium whitespace-nowrap">${escapeHtml(b.customerEmail)}</div>` : ''}
              </div>
            </td>
            <td class="py-2.5 px-3 text-slate-500 font-medium whitespace-nowrap">${formatDateTime(b.date)}</td>
            <td class="py-2.5 px-3 text-slate-600 dark:text-slate-300 font-medium whitespace-nowrap">${getPaymentMethodBadge(b.paymentMethod)}</td>
            <td class="py-2.5 px-3 text-center font-black text-slate-900 dark:text-white whitespace-nowrap">${formatMoney(b.grandTotal)}</td>
            <td class="py-2.5 px-3 text-center whitespace-nowrap">${getStatusBadge(b.status)}</td>
            <td class="py-2.5 px-3 text-center whitespace-nowrap">
              <div class="flex items-center justify-end space-x-1 whitespace-nowrap">
                <!-- View / Eye -->
                <button type="button" class="btn-view-bill p-2 rounded-lg text-slate-500 hover:text-sky-600 hover:bg-sky-50 dark:hover:bg-slate-800 transition-colors cursor-pointer" title="View Invoice" data-id="${b.id}">
                  <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  </svg>
                </button>
                <!-- Edit / Pencil -->
                <button type="button" class="btn-edit-bill p-2 rounded-lg text-slate-500 hover:text-amber-600 hover:bg-amber-50 dark:hover:bg-slate-800 transition-colors cursor-pointer" title="${(b.status || '').toLowerCase() === 'draft' ? 'Edit / Complete Draft' : 'Edit Invoice'}" data-id="${b.id}">
                  <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" />
                  </svg>
                </button>
                ${(b.status || '').toLowerCase() !== 'draft' ? `
                <!-- Print / Printer -->
                <button type="button" class="btn-print-bill-row p-2 rounded-lg text-slate-500 hover:text-amber-600 hover:bg-amber-50 dark:hover:bg-slate-800 transition-colors cursor-pointer" title="Print Receipt" data-id="${b.id}">
                  <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                  </svg>
                </button>
                ` : ''}
                <!-- Delete / Trash (Red) -->
                <button type="button" class="btn-delete-bill p-2 rounded-lg text-red-500 hover:text-red-700 hover:bg-red-50 dark:hover:bg-red-950/30 transition-colors cursor-pointer" title="Delete Invoice" data-id="${b.id}">
                  <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                  </svg>
                </button>
              </div>
            </td>
          </tr>
        `);
      });
    }
  }

  $('#filter-history-search, #filter-history-payment, #filter-history-date-from, #filter-history-date-to').on('input change', renderBillingHistory);

  $('#btn-clear-history-dates').on('click', function () {
    $('#filter-history-date-from').val('');
    $('#filter-history-date-to').val('');
    renderBillingHistory();
  });

  // View Bill Modal
  function openInvoiceModal(bill) {
    if (!bill) return;
    $('#modal-bill-num-sub').text(bill.billNumber);

    let itemsHtml = (bill.items || []).map(it => `
      <div class="flex justify-between py-1 border-b border-slate-100 dark:border-slate-800 text-xs">
        <span class="text-slate-800 dark:text-slate-200">${it.qty}x ${escapeHtml(it.name)}</span>
        <span class="font-semibold text-slate-900 dark:text-white">${formatMoney(it.subtotal || (it.price * it.qty))}</span>
      </div>
    `).join('');

    const modalLogoSrc = window.AureliaNotifications ? window.AureliaNotifications.resolveUrl('assets/img/aurelia-mark.svg') : 'assets/img/aurelia-mark.svg';
    const html = `
      <div class="p-4 bg-slate-50 dark:bg-slate-800/50 rounded-2xl space-y-3 font-sans">
        <div class="text-center pb-3 border-b border-slate-200 dark:border-slate-700">
          <div class="flex justify-center mb-1.5">
            <img src="${modalLogoSrc}" alt="Aurelia" class="w-10 h-10 rounded-full shadow-xs object-contain">
          </div>
          <h4 class="text-base font-bold text-[#14213D] dark:text-white tracking-[0.22em] uppercase leading-none" style="font-family: 'Cormorant Garamond', Georgia, serif;">AURELIA</h4>
          <div class="w-8 h-[1.5px] bg-[#FCA311] mx-auto my-1"></div>
          <p class="text-[9px] font-semibold text-slate-500 dark:text-slate-400 tracking-[0.2em] uppercase leading-tight">Hotel &amp; Restaurant</p>
          <p class="text-[10px] text-slate-400 mt-1">Residency Road, Bengaluru, KA 560025 | GSTIN: 29AABCU9603R1Z7</p>
        </div>

        <div class="flex justify-between text-[11px] text-slate-600 dark:text-slate-300">
          <div>
            <p><strong>Bill:</strong> ${escapeHtml(bill.billNumber)}</p>
            <p><strong>Guest:</strong> ${escapeHtml(bill.customerName)}</p>
            <p><strong>Email:</strong> ${escapeHtml(bill.customerEmail || '-')}</p>
            <p><strong>Ref:</strong> ${escapeHtml(bill.tableRoom || 'Counter 01')}</p>
          </div>
          <div class="text-right">
            <p><strong>Date:</strong> ${formatDateTime(bill.date)}</p>
            <p><strong>Phone:</strong> ${escapeHtml(bill.customerPhone || '-')}</p>
            <p class="flex items-center gap-1.5"><strong>Mode:</strong> ${getPaymentMethodBadge(bill.paymentMethod)}</p>
            ${bill.customerEmail ? `<p class="text-emerald-600 font-semibold">✓ e-Invoice Dispatched</p>` : ''}
          </div>
        </div>

        <div class="py-2">
          ${itemsHtml}
        </div>

        <div class="space-y-1 text-xs pt-1 border-t border-slate-200 dark:border-slate-700">
          <div class="flex justify-between text-slate-500">
            <span>Subtotal:</span>
            <span>${formatMoney(bill.subtotal)}</span>
          </div>
          ${bill.discountAmount > 0 ? `
            <div class="flex justify-between text-rose-500">
              <span>Discount:</span>
              <span>- ${formatMoney(bill.discountAmount)}</span>
            </div>
          ` : ''}
          <div class="flex justify-between text-slate-500">
            <span>GST (${formatGstRateLabel(bill.taxRate !== undefined ? bill.taxRate : getConfiguredGstRate())}%):</span>
            <span>${formatMoney(bill.taxAmount)}</span>
          </div>
          <div class="flex justify-between font-black text-sm text-[#14213D] pt-1 border-t border-slate-200 dark:border-slate-700">
            <span>Grand Total:</span>
            <span>${formatMoney(bill.grandTotal)}</span>
          </div>
        </div>

        <div class="text-center pt-2 text-[10px] text-slate-400">
          Thank you for choosing Hotel Aurelia! Please visit again.
        </div>
      </div>
    `;

    $('#modal-invoice-content').html(html);

    $('#btn-modal-print-bill').off('click').on('click', () => printInvoiceReceipt(bill));
    $('#btn-modal-pdf-bill').off('click').on('click', () => downloadInvoicePDF(bill));
    $('#btn-modal-email-bill').off('click').on('click', function () {
      const email = bill.customerEmail;
      if (email && isValidEmail(email)) {
        if (typeof window.AureliaNotifications !== 'undefined') {
          window.AureliaNotifications.push({
            title: 'e-Invoice Dispatched',
            description: `Tax invoice ${bill.billNumber} sent to ${email}.`,
            category: 'Billing & Payments',
            module: 'Billing & Payments',
            recordId: bill.billNumber || bill.id,
            actionLabel: 'View Bill',
            actionUrl: 'billing-management/billing-details.php',
            important: false,
            dedupeKey: `bill-email-${bill.billNumber || bill.id}`
          });
        }
        showToast(`Tax invoice ${bill.billNumber} successfully dispatched to ${email}!`, 'success');
      } else {
        if (typeof window.AureliaNotifications !== 'undefined') {
          window.AureliaNotifications.push({
            title: 'Invoice Delivery Issue',
            description: `Unable to email ${bill.billNumber || 'invoice'}: missing or invalid guest email address.`,
            category: 'Billing & Payments',
            module: 'Billing & Payments',
            recordId: bill.billNumber || bill.id,
            actionLabel: 'View Bill',
            actionUrl: 'billing-management/billing-details.php',
            important: true,
            critical: true,
            dedupeKey: `bill-email-fail-${bill.billNumber || bill.id}`
          });
        }
        showToast('No valid email address recorded for this invoice.', 'error');
      }
    });

    $('#modal-view-bill').removeClass('hidden');
  }

  $(document).on('click', '.btn-edit-bill', function () {
    const id = $(this).data('id');
    const bills = Storage.get(STORAGE_KEYS.BILLS, []);
    const bill = bills.find(b => String(b.id) === String(id));
    if (!bill) return;

    try {
      sessionStorage.setItem('aurelia_bill_resume_draft', JSON.stringify(bill));
    } catch (e) { }

    const targetUrl = window.AureliaNotifications ? window.AureliaNotifications.resolveUrl('billing-management/add-bill.php') : 'billing-management/add-bill.php';
    window.location.href = targetUrl;
  });

  $(document).on('click', '.btn-view-bill', function () {
    const id = $(this).data('id');
    const bills = Storage.get(STORAGE_KEYS.BILLS, DEFAULT_BILLS);
    const bill = bills.find(b => b.id === id);
    if (bill) openInvoiceModal(bill);
  });

  $(document).on('click', '.btn-print-bill-row', function () {
    const id = $(this).data('id');
    const bills = Storage.get(STORAGE_KEYS.BILLS, DEFAULT_BILLS);
    const bill = bills.find(b => b.id === id);
    if (bill) printInvoiceReceipt(bill);
  });

  $(document).on('click', '.btn-delete-bill', function () {
    const id = $(this).data('id');
    const bills = Storage.get(STORAGE_KEYS.BILLS) || [];
    const bill = bills.find(b => String(b.id) === String(id));
    if (!bill) return;

    openConfirmDeleteModal(`Permanently delete invoice "${bill.billNumber}"?`, function () {
      $.ajax({
        url: getBillingApiUrl(),
        method: 'POST',
        dataType: 'json',
        data: {
          action: 'delete',
          db_id: bill.dbId || 0,
          bill_code: bill.id,
          bill_number: bill.billNumber || ''
        },
        success: function (res) {
          if (!res || !res.success) {
            showToast((res && res.message) || 'Failed to delete invoice.', 'error');
            return;
          }
          const latest = Storage.get(STORAGE_KEYS.BILLS) || [];
          Storage.set(STORAGE_KEYS.BILLS, latest.filter(b => String(b.id) !== String(id)));
          if (window.AureliaNotifications) {
            window.AureliaNotifications.push({
              title: 'Bill Cancelled / Removed',
              description: `Invoice ${bill.billNumber} (${formatMoney(bill.grandTotal || 0)}) for ${bill.customerName || 'Guest'} was deleted.`,
              category: 'Billing & Payments',
              module: 'Billing & Payments',
              recordId: bill.billNumber,
              actionLabel: 'View Billing',
              actionUrl: 'billing-management/billing-details.php',
              important: true,
              critical: true,
              dedupeKey: `bill-del-${bill.id}`
            });
          }
          showToast(`Invoice ${bill.billNumber} removed from MySQL.`, 'success');
          syncBillingViews();
        },
        error: function (xhr) {
          const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Error deleting invoice from MySQL.';
          showToast(msg, 'error');
        }
      });
    });
  });

  // Print Invoice Receipt
  function printInvoiceReceipt(bill) {
    let itemsRows = (bill.items || []).map(it => `
      <tr>
        <td style="padding: 6px 0; border-bottom: 1px dashed #ddd;">${escapeHtml(it.name)}</td>
        <td style="padding: 6px 0; text-align: center; border-bottom: 1px dashed #ddd;">${it.qty}</td>
        <td style="padding: 6px 0; text-align: right; border-bottom: 1px dashed #ddd;">${formatMoney(it.price)}</td>
        <td style="padding: 6px 0; text-align: right; border-bottom: 1px dashed #ddd;">${formatMoney(it.subtotal || (it.price * it.qty))}</td>
      </tr>
    `).join('');

    const printLogoSrc = window.AureliaNotifications ? window.AureliaNotifications.resolveUrl('assets/img/aurelia-mark.svg') : 'assets/img/aurelia-mark.svg';
    const printHtml = `
      <div style="max-width: 450px; margin: 0 auto; font-family: 'Plus Jakarta Sans', system-ui, sans-serif; color: #111; padding: 20px;">
        <div style="text-align: center; margin-bottom: 16px;">
          <img src="${printLogoSrc}" alt="Aurelia Logo" style="width: 44px; height: 44px; margin: 0 auto 6px auto; display: block;" />
          <h2 style="margin: 0; font-size: 18px; font-weight: 700; letter-spacing: 3px; font-family: 'Cormorant Garamond', Georgia, serif; color: #14213D;">AURELIA</h2>
          <div style="width: 40px; height: 2px; background: #FCA311; margin: 4px auto;"></div>
          <p style="margin: 2px 0 4px 0; font-size: 10px; font-weight: 600; letter-spacing: 2px; color: #555; text-transform: uppercase;">Hotel &amp; Restaurant</p>
          <p style="margin: 2px 0; font-size: 11px; color: #555;">Residency Road, Bengaluru, KA 560025</p>
          <p style="margin: 2px 0; font-size: 10px; color: #555;">GSTIN: 29AABCU9603R1Z7 | Phone: +91 80 4123 4567</p>
          <h3 style="margin: 10px 0 0 0; font-size: 14px; font-weight: 700; border-top: 1px dashed #aaa; border-bottom: 1px dashed #aaa; padding: 6px 0;">TAX INVOICE</h3>
        </div>

        <table style="width: 100%; font-size: 11px; margin-bottom: 12px;">
          <tr>
            <td><strong>Invoice No:</strong> ${escapeHtml(bill.billNumber)}</td>
            <td style="text-align: right;"><strong>Date:</strong> ${formatDateTime(bill.date)}</td>
          </tr>
          <tr>
            <td><strong>Guest:</strong> ${escapeHtml(bill.customerName)}</td>
            <td style="text-align: right;"><strong>Ref:</strong> ${escapeHtml(bill.tableRoom || 'Counter 01')}</td>
          </tr>
          <tr>
            <td><strong>Phone:</strong> ${escapeHtml(bill.customerPhone || '-')}</td>
            <td style="text-align: right;"><strong>Email:</strong> ${escapeHtml(bill.customerEmail || '-')}</td>
          </tr>
          <tr>
            <td><strong>Mode:</strong> ${getPaymentMethodBadge(bill.paymentMethod)}</td>
            <td style="text-align: right;"><strong>Status:</strong> ${escapeHtml(bill.status || 'Paid')}</td>
          </tr>
        </table>

        <table style="width: 100%; font-size: 12px; border-collapse: collapse; margin-bottom: 16px;">
          <thead>
            <tr style="border-top: 1px solid #222; border-bottom: 1px solid #222; text-align: left; font-size: 11px;">
              <th style="padding: 6px 0; text-align: left;">Item</th>
              <th style="padding: 6px 0; text-align: left;">Qty</th>
              <th style="padding: 6px 0; text-align: left;">Price</th>
              <th style="padding: 6px 0; text-align: left;">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            ${itemsRows}
          </tbody>
        </table>

        <div style="font-size: 12px; line-height: 1.6; border-top: 1px solid #222; padding-top: 8px;">
          <div style="display: flex; justify-content: space-between;">
            <span>Subtotal:</span>
            <span>${formatMoney(bill.subtotal)}</span>
          </div>
          ${bill.discountAmount > 0 ? `
            <div style="display: flex; justify-content: space-between; color: #c00;">
              <span>Discount:</span>
              <span>- ${formatMoney(bill.discountAmount)}</span>
            </div>
          ` : ''}
          <div style="display: flex; justify-content: space-between; color: #555;">
            <span>GST (${formatGstRateLabel(bill.taxRate !== undefined ? bill.taxRate : getConfiguredGstRate())}%):</span>
            <span>${formatMoney(bill.taxAmount)}</span>
          </div>
          <div style="display: flex; justify-content: space-between; font-size: 15px; font-weight: 800; border-top: 2px solid #000; padding-top: 6px; margin-top: 4px;">
            <span>GRAND TOTAL:</span>
            <span>${formatMoney(bill.grandTotal)}</span>
          </div>
        </div>

        <div style="text-align: center; margin-top: 24px; font-size: 11px; color: #666; border-top: 1px dashed #aaa; padding-top: 10px;">
          <p style="margin: 0;">Thank you for your visit!</p>
          <p style="margin: 4px 0 0 0;">Hotel Aurelia | FinSet Operational Billing</p>
        </div>
      </div>
    `;

    $('#print-invoice-area').html(printHtml).removeClass('hidden');
    window.print();
    setTimeout(() => {
      $('#print-invoice-area').addClass('hidden').empty();
    }, 1000);
  }

  // =========================================================================
  // PINE LABS POS RECEIPT PDF GENERATOR (High-Fidelity Thermal Format)
  // =========================================================================

  function downloadPineLabsPDF(bill) {
    try {
      const { jsPDF } = window.jspdf || {};
      if (!jsPDF) {
        showToast('PDF library not loaded.', 'error');
        return;
      }

      const d = new Date(bill.date || Date.now());
      const months = ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'];
      const dateFormatted = `${String(d.getDate()).padStart(2, '0')} ${months[d.getMonth()]} ${d.getFullYear()}`;
      let hours = d.getHours();
      const ampm = hours >= 12 ? 'PM' : 'AM';
      hours = hours % 12 || 12;
      const minutes = String(d.getMinutes()).padStart(2, '0');
      const timeFormatted = `${String(hours).padStart(2, '0')}:${minutes} ${ampm}`;

      const invoiceNo = bill.billNumber || 'PL-2026-001';
      const payMode = (bill.paymentMethod || 'UPI').toUpperCase();
      const statusStr = 'SUCCESS';

      const items = (bill.items && bill.items.length > 0) ? bill.items : [{
        name: 'Aurelia Item',
        category: 'Dining',
        id: 'AUR-001',
        qty: 1,
        price: bill.grandTotal || 12500,
        subtotal: bill.grandTotal || 12500
      }];

      const formatNum = (n) => (Number(n) || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
      const subtotalFormatted = '₹ ' + formatNum(bill.subtotal || bill.grandTotal);
      const discountFormatted = '₹ ' + formatNum(bill.discountAmount || 0);
      const taxFormatted = '₹ ' + formatNum(bill.taxAmount || 0);
      const totalFormatted = '₹ ' + formatNum(bill.grandTotal);

      const dividerDouble = '============================================================';
      const dividerSingle = '------------------------------------------------------------';

      const itemsHtml = items.map((it, idx) => `
        <div style="margin-bottom: ${idx === items.length - 1 ? '0' : '10px'};">
          <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
            <span>Product / Service</span>
            <span style="font-weight: 500;">${escapeHtml(it.name || 'Aurelia Item')}</span>
          </div>
          <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
            <span>Product Category</span>
            <span>${escapeHtml(it.category || 'Dining')}</span>
          </div>
          <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
            <span>Product Code</span>
            <span>${escapeHtml(it.code || it.id || ('AUR-' + String(idx + 1).padStart(3, '0')))}</span>
          </div>
          <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
            <span>Serial No.</span>
            <span>SN-2026-${String(idx + 1).padStart(3, '0')}</span>
          </div>
          <div style="display: flex; justify-content: space-between;">
            <span>Quantity</span>
            <span>${it.qty || 1}</span>
          </div>
          ${items.length > 1 ? `
          <div style="display: flex; justify-content: space-between; border-top: 1px dotted #ccc; padding-top: 2px; margin-top: 2px;">
            <span>Line Total</span>
            <span>₹ ${formatNum(it.subtotal || (it.price * it.qty))}</span>
          </div>` : ''}
        </div>
      `).join('');

      const receiptHtml = `
        <div id="pine-labs-pdf-card" style="
          width: 380px;
          background: #ffffff;
          color: #000000;
          font-family: 'Courier New', Courier, 'Lucida Console', monospace;
          font-size: 11px;
          line-height: 1.45;
          padding: 26px 22px;
          box-sizing: border-box;
          letter-spacing: 0.15px;
          text-align: left;
        ">
          <!-- Logo Header -->
          <div style="text-align: center; margin-bottom: 14px;">
            <div style="font-size: 28px; font-weight: normal; margin-bottom: 4px; font-family: 'Segoe UI', Arial, sans-serif; letter-spacing: -0.5px; color: #000;">Aurelia</div>
            <div style="font-size: 13px; font-weight: bold; letter-spacing: 0.8px; margin-bottom: 3px; color: #000;">PAYMENT RECEIPT</div>
            <div style="font-size: 10px; letter-spacing: 0.5px; color: #222;">MERCHANT COPY</div>
          </div>

          <!-- Merchant Info -->
          <div style="margin-bottom: 12px; font-size: 10.5px; line-height: 1.4;">
            <div style="font-size: 9.5px; color: #333;">MERCHANT</div>
            <div style="font-weight: bold; margin-bottom: 8px;">AURELIA</div>

            <div style="font-size: 9.5px; color: #333;">ADDRESS</div>
            <div style="font-weight: bold; margin-bottom: 8px;">KOLKATA, WEST BENGAL</div>

            <div style="font-size: 9.5px; color: #333;">MERCHANT ID</div>
            <div style="font-weight: bold; margin-bottom: 8px;">PL123456789</div>

            <div style="font-size: 9.5px; color: #333;">TERMINAL ID</div>
            <div style="font-weight: bold; margin-bottom: 4px;">TID123456</div>
          </div>

          <!-- Divider -->
          <div style="white-space: pre; overflow: hidden; font-size: 9.5px; letter-spacing: -0.3px; margin: 6px 0; color: #111;">${dividerDouble}</div>

          <!-- SALE section -->
          <div style="text-align: center; font-weight: bold; font-size: 12px; margin: 4px 0 8px 0; letter-spacing: 1px;">SALE</div>

          <div style="margin-bottom: 6px; font-size: 10.5px; line-height: 1.55;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
              <span>DATE</span>
              <span style="font-weight: bold;">${dateFormatted}</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
              <span>TIME</span>
              <span style="font-weight: bold;">${timeFormatted}</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
              <span>INVOICE NO.</span>
              <span style="font-weight: bold;">${escapeHtml(invoiceNo)}</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
              <span>PAYMENT MODE</span>
              <span style="font-weight: bold;">${escapeHtml(payMode)}</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
              <span>STATUS</span>
              <span style="font-weight: bold;">${escapeHtml(statusStr)}</span>
            </div>
          </div>

          <!-- Divider -->
          <div style="white-space: pre; overflow: hidden; font-size: 9.5px; letter-spacing: -0.3px; margin: 6px 0; color: #111;">${dividerDouble}</div>

          <!-- PRODUCT / BILL DETAILS section -->
          <div style="text-align: center; font-weight: bold; font-size: 12px; margin: 4px 0 8px 0; letter-spacing: 0.5px;">PRODUCT / BILL DETAILS</div>

          <div style="margin-bottom: 6px; font-size: 10.5px; line-height: 1.55;">
            ${itemsHtml}
          </div>

          <!-- Divider -->
          <div style="white-space: pre; overflow: hidden; font-size: 9.5px; letter-spacing: -0.3px; margin: 6px 0; color: #111;">${dividerDouble}</div>

          <!-- AMOUNT BREAKUP section -->
          <div style="text-align: center; font-weight: bold; font-size: 12px; margin: 4px 0 8px 0; letter-spacing: 0.5px;">AMOUNT BREAKUP</div>

          <div style="margin-bottom: 6px; font-size: 10.5px; line-height: 1.55;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 3px;">
              <span>Subtotal</span>
              <span>${subtotalFormatted}</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 3px;">
              <span>Discount</span>
              <span>${discountFormatted}</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 3px;">
              <span>Tax / GST</span>
              <span>${taxFormatted}</span>
            </div>
          </div>

          <!-- Divider -->
          <div style="white-space: pre; overflow: hidden; font-size: 9.5px; letter-spacing: -0.3px; margin: 6px 0; color: #111;">${dividerDouble}</div>

          <!-- TOTAL AMOUNT -->
          <div style="display: flex; justify-content: space-between; font-weight: bold; font-size: 12px; margin: 6px 0;">
            <span>TOTAL AMOUNT</span>
            <span>${totalFormatted}</span>
          </div>

          <!-- Dashed Divider -->
          <div style="white-space: pre; overflow: hidden; font-size: 9.5px; letter-spacing: -0.3px; margin: 10px 0 8px 0; color: #111;">${dividerSingle}</div>

          <!-- Footer -->
          <div style="text-align: center; font-size: 10px; line-height: 1.5; margin-top: 8px;">
            <div>Thank you for your purchase!</div>
            <div>Please keep this receipt for your records.</div>
            <div style="margin-top: 10px; font-size: 9px; color: #444;">This is a sample receipt format.</div>
          </div>
        </div>
      `;

      // Mount temporary offscreen container
      const $mount = $('<div>', { id: 'pine-labs-print-mount' }).css({
        position: 'fixed',
        left: '-9999px',
        top: '0',
        zIndex: '-9999'
      }).html(receiptHtml).appendTo('body');
      const mount = $mount[0];

      if (window.html2canvas) {
        window.html2canvas(mount.firstElementChild, {
          scale: 2,
          useCORS: true,
          logging: false,
          backgroundColor: '#ffffff'
        }).then(canvas => {
          const imgData = canvas.toDataURL('image/png');
          const pdfWidth = 80;
          const pdfHeight = (canvas.height * pdfWidth) / canvas.width;
          const doc = new jsPDF({
            orientation: 'p',
            unit: 'mm',
            format: [pdfWidth, pdfHeight]
          });
          doc.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);
          doc.save(`${bill.billNumber || 'Receipt'}_Aurelia.pdf`);
          mount.remove();
          showToast(`Aurelia receipt for ${bill.billNumber} downloaded!`, 'success');
        }).catch(err => {
          console.warn('html2canvas canvas rendering error, using direct PDF fallback:', err);
          mount.remove();
          generateDirectPineLabsPDF(bill);
        });
      } else {
        mount.remove();
        generateDirectPineLabsPDF(bill);
      }
    } catch (err) {
      console.error('Aurelia PDF Generation Error:', err);
      showToast('Error generating PDF document.', 'error');
    }
  }

  function generateDirectPineLabsPDF(bill) {
    try {
      const { jsPDF } = window.jspdf;
      const pdfWidth = 80;
      const items = (bill.items && bill.items.length > 0) ? bill.items : [{
        name: 'Aurelia Item',
        category: 'Dining',
        id: 'AUR-001',
        qty: 1,
        price: bill.grandTotal || 12500,
        subtotal: bill.grandTotal || 12500
      }];
      const pdfHeight = Math.max(180, 150 + (items.length * 26));
      const doc = new jsPDF({
        orientation: 'p',
        unit: 'mm',
        format: [pdfWidth, pdfHeight]
      });

      doc.setFont('courier', 'normal');
      doc.setFontSize(16);
      doc.setTextColor(0, 0, 0);
      doc.text('Aurelia', 40, 12, { align: 'center' });

      doc.setFontSize(9);
      doc.setFont('courier', 'bold');
      doc.text('PAYMENT RECEIPT', 40, 17, { align: 'center' });
      doc.setFont('courier', 'normal');
      doc.setFontSize(7.5);
      doc.text('MERCHANT COPY', 40, 21, { align: 'center' });

      let y = 28;
      const drawDivider = (char = '=') => {
        doc.setFont('courier', 'normal').setFontSize(6.5);
        doc.text(char.repeat(60), 40, y, { align: 'center' });
        y += 5;
      };
      const drawHeader = (title, size = 8.5) => {
        doc.setFontSize(size).setFont('courier', 'bold');
        doc.text(title, 40, y, { align: 'center' });
        y += 5;
      };
      const drawKV = (left, right, isBoldRight = false, gap = 4) => {
        doc.setFontSize(7.5).setFont('courier', 'normal').text(left, 6, y);
        if (isBoldRight) doc.setFont('courier', 'bold');
        doc.text(right, 74, y, { align: 'right' });
        y += gap;
      };

      [
        ['MERCHANT', 'AURELIA'],
        ['ADDRESS', 'KOLKATA, WEST BENGAL'],
        ['MERCHANT ID', 'PL123456789'],
        ['TERMINAL ID', 'TID123456']
      ].forEach(([lbl, val]) => {
        doc.setFontSize(7).setFont('courier', 'normal').text(lbl, 6, y); y += 3.5;
        doc.setFont('courier', 'bold').text(val, 6, y); y += 5;
      });

      drawDivider();
      drawHeader('SALE', 9);

      const d = new Date(bill.date || Date.now());
      const months = ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'];
      const dateFormatted = `${String(d.getDate()).padStart(2, '0')} ${months[d.getMonth()]} ${d.getFullYear()}`;
      let hours = d.getHours();
      const ampm = hours >= 12 ? 'PM' : 'AM';
      hours = hours % 12 || 12;
      const timeFormatted = `${String(hours).padStart(2, '0')}:${String(d.getMinutes()).padStart(2, '0')} ${ampm}`;

      drawKV('DATE', dateFormatted, true);
      drawKV('TIME', timeFormatted, true);
      drawKV('INVOICE NO.', bill.billNumber || 'PL-2026-001', true);
      drawKV('PAYMENT MODE', (bill.paymentMethod || 'UPI').toUpperCase(), true);
      drawKV('STATUS', 'SUCCESS', true, 5);

      drawDivider();
      drawHeader('PRODUCT / BILL DETAILS');

      doc.setFontSize(7.5);
      items.forEach((it, idx) => {
        drawKV('Product / Service', it.name || 'Aurelia Item', false, 3.8);
        drawKV('Product Category', it.category || 'Dining', false, 3.8);
        drawKV('Product Code', it.code || it.id || ('AUR-' + String(idx + 1).padStart(3, '0')), false, 3.8);
        drawKV('Serial No.', 'SN-2026-' + String(idx + 1).padStart(3, '0'), false, 3.8);
        drawKV('Quantity', String(it.qty || 1), false, 5);
      });

      drawDivider();
      drawHeader('AMOUNT BREAKUP');

      const fmt = (num) => 'Rs ' + (Number(num) || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
      drawKV('Subtotal', fmt(bill.subtotal || bill.grandTotal));
      drawKV('Discount', fmt(bill.discountAmount || 0));
      drawKV('Tax / GST', fmt(bill.taxAmount || 0), false, 5);

      drawDivider();
      doc.setFontSize(8).setFont('courier', 'bold');
      doc.text('TOTAL AMOUNT', 6, y);
      doc.text(fmt(bill.grandTotal), 74, y, { align: 'right' });
      y += 5;

      drawDivider('-');
      doc.setFontSize(7).text('Thank you for your purchase!', 40, y, { align: 'center' }); y += 3.5;
      doc.text('Please keep this receipt for your records.', 40, y, { align: 'center' }); y += 5;
      doc.setFontSize(6.5).text('This is a sample receipt format.', 40, y, { align: 'center' });

      doc.save(`${bill.billNumber || 'Receipt'}_Aurelia.pdf`);
      showToast(`Aurelia receipt for ${bill.billNumber} downloaded!`, 'success');
    } catch (err) {
      console.error('Direct PDF fallback error:', err);
      showToast('Error generating PDF receipt.', 'error');
    }
  }

  // Alias downloadInvoicePDF to downloadPineLabsPDF for full compatibility
  function downloadInvoicePDF(bill) {
    return downloadPineLabsPDF(bill);
  }

  // =========================================================================
  // 6. PRODUCT & MENU MANAGEMENT
  // =========================================================================

  let activeMenuCategory = 'all';
  let activeMenuDiet = 'all';

  function syncMenuDietButtons() {
    const $btn = $('#btn-filter-diet-toggle');
    if (!$btn.length) return;

    const isVeg = activeMenuDiet === 'veg';
    const isNonVeg = activeMenuDiet === 'nonveg';
    const $track = $btn.find('[data-switch-track]');
    const $knob = $btn.find('[data-switch-knob]');
    const $label = $btn.find('[data-switch-label]');

    const vegSvg = '<rect x="3" y="3" width="18" height="18" rx="4" stroke="#22a559" stroke-width="2.4" fill="none" /><circle cx="12" cy="12" r="4.5" fill="#22a559" />';
    const nonVegSvg = '<rect x="3" y="3" width="18" height="18" rx="4" stroke="#dc2626" stroke-width="2.4" fill="none" /><polygon points="12,7 17,16 7,16" fill="#dc2626" />';

    $btn.attr('aria-pressed', isVeg ? 'true' : 'false');
    $knob.css('transform', isVeg ? 'translateX(20px)' : 'translateX(0px)');
    $label.removeClass('text-slate-700 dark:text-slate-200 text-[#008000] dark:text-emerald-400 text-[#b91c1c] dark:text-rose-400');

    if (isVeg) {
      $track.css('background-color', '#008000');
      $knob.removeClass('border-rose-500/30').addClass('border-emerald-500/30');
      $knob.find('[data-switch-icon]').html(vegSvg);
      $label.text('Veg').addClass('text-[#008000] dark:text-emerald-400');
    } else if (isNonVeg) {
      $track.css('background-color', '#fca5a5');
      $knob.removeClass('border-emerald-500/30').addClass('border-rose-500/30');
      $knob.find('[data-switch-icon]').html(nonVegSvg);
      $label.text('Non-Veg').addClass('text-[#b91c1c] dark:text-rose-400');
    } else {
      $track.css('background-color', '');
      $knob.removeClass('border-rose-500/30').addClass('border-emerald-500/30');
      $knob.find('[data-switch-icon]').html(vegSvg);
      $label.text('Veg').addClass('text-slate-700 dark:text-slate-200');
    }
  }

  let _menuApiInFlight = null;

  function getMenuApiUrl() {
    return window.AureliaNotifications
      ? window.AureliaNotifications.resolveUrl('assets/api/menu(api).php')
      : 'assets/api/menu(api).php';
  }

  function mapApiMenuItem(r) {
    const dbId = r && r.id !== undefined ? parseInt(r.id, 10) : 0;
    const itemCode = String((r && (r.item_code || r.id)) || '');
    return {
      dbId: dbId > 0 ? dbId : null,
      id: itemCode,
      name: String((r && r.name) || ''),
      category: String((r && r.category) || ''),
      price: Number((r && r.price) || 0),
      available: r && r.available !== undefined
        ? (r.available === true || r.available === 1 || r.available === '1' || r.available === 'true')
        : true,
      description: String((r && r.description) || '')
    };
  }

  function refreshOrderMenuDropdown() {
    const $select = $('#order-select-item');
    if (!$select.length) return;
    const prevVal = $select.val();
    const menu = Storage.get(STORAGE_KEYS.MENU) || [];
    $select.find('option:not(:first)').remove();
    menu.filter(m => m.available).forEach(item => {
      $select.append(`<option value="${escapeHtml(item.id)}" data-name="${escapeHtml(item.name)}" data-price="${item.price}">${escapeHtml(item.name)} (${formatMoney(item.price)})</option>`);
    });
    if (prevVal && $select.find('option').filter((_, el) => el.value === String(prevVal)).length) {
      $select.val(prevVal);
    }
  }

  function syncMenuViews() {
    renderMenuSection();
    if (typeof renderCategoryTags === 'function') renderCategoryTags();
    populateMenuItemPicker();
    refreshOrderMenuDropdown();
    renderSidebarBadges();
  }

  function loadMenuFromApi(forceRefresh = false) {
    renderMenuSection();
    if (_menuApiInFlight && !forceRefresh) return _menuApiInFlight;

    _menuApiInFlight = new Promise((resolve) => {
      $.ajax({
        url: getMenuApiUrl(),
        method: 'GET',
        dataType: 'json',
        success: function (res) {
          _menuApiInFlight = null;
          if (res && res.success) {
            if (Array.isArray(res.data)) {
              Storage.set(STORAGE_KEYS.MENU, res.data.map(mapApiMenuItem));
            }
            if (Array.isArray(res.categories) && res.categories.length > 0) {
              Storage.set(STORAGE_KEYS.CATEGORIES, res.categories);
            }
            syncMenuViews();
          }
          resolve(res);
        },
        error: function () {
          _menuApiInFlight = null;
          resolve(null);
        }
      });
    });

    return _menuApiInFlight;
  }

  function renderMenuSection() {
    renderMenuCategoryPills();
    syncMenuDietButtons();
    renderMenuItemsGrid();
  }

  function renderMenuCategoryPills() {
    const categories = Storage.get(STORAGE_KEYS.CATEGORIES);
    const $select = $('#select-menu-category-filter');
    if (!$select.length) return;

    if (activeMenuCategory !== 'all' && !categories.includes(activeMenuCategory)) {
      activeMenuCategory = 'all';
    }

    $select.empty();
    $select.append('<option value="all">All Items</option>');

    categories.forEach(cat => {
      $select.append(`<option value="${escapeHtml(cat)}">${escapeHtml(cat)}</option>`);
    });

    $select.val(activeMenuCategory);
  }

  $(document).on('change', '#select-menu-category-filter', function () {
    activeMenuCategory = $(this).val() || 'all';
    renderMenuItemsGrid();
  });

  $(document).on('click', '#btn-filter-diet-toggle', function () {
    activeMenuDiet = (activeMenuDiet === 'veg') ? 'nonveg' : 'veg';
    syncMenuDietButtons();
    renderMenuItemsGrid();
  });

  function getMenuDishMeta(item) {
    const rawName = String(item.name || '').toLowerCase();
    const rawDesc = String(item.description || '').toLowerCase();
    const rawCat = String(item.category || '').toLowerCase();
    const combined = `${rawName} ${rawDesc}`;

    const isNonVeg = /\b(chicken|mutton|lamb|gosht|fish|prawn|prawns|shrimp|egg|eggs|meat|keema|bacon|turkey|seafood|crab)\b/.test(combined);

    let emoji = '🍽️';
    if (rawName.includes('biryani')) emoji = '🍲';
    else if (rawName.includes('rice')) emoji = '🍚';
    else if (rawName.includes('naan') || rawName.includes('roti') || rawName.includes('paratha')) emoji = '🫓';
    else if (rawName.includes('coffee')) emoji = '☕';
    else if (rawName.includes('chai') || rawName.includes('tea')) emoji = '🫖';
    else if (rawName.includes('lime') || rawName.includes('lemon')) emoji = '🍋';
    else if (rawName.includes('lassi') || rawName.includes('mango')) emoji = '🥭';
    else if (rawName.includes('sandwich')) emoji = '🥪';
    else if (rawName.includes('breakfast') || rawName.includes('croissant')) emoji = '🥐';
    else if (rawName.includes('kulfi') || rawName.includes('ice cream')) emoji = '🍨';
    else if (rawName.includes('jamun') || rawName.includes('rasmalai') || rawCat.includes('dessert')) emoji = '🍮';
    else if (rawName.includes('chicken') || rawName.includes('tandoori')) emoji = '🍗';
    else if (rawName.includes('mutton') || rawName.includes('lamb') || rawName.includes('gosht')) emoji = '🍖';
    else if (rawName.includes('corn')) emoji = '🌽';
    else if (rawName.includes('tikka') || rawName.includes('kabab') || rawName.includes('kebab')) emoji = '🍢';
    else if (rawCat.includes('main')) emoji = '🍛';
    else if (rawCat.includes('starter')) emoji = '🥟';
    else if (rawCat.includes('bread')) emoji = '🫓';
    else if (rawCat.includes('rice') || rawCat.includes('biryani')) emoji = '🍲';
    else if (rawCat.includes('beverage')) emoji = '🥤';
    else if (rawCat.includes('room')) emoji = '🛎️';

    let tileTheme = 'from-slate-50 to-slate-100 border-slate-200/80 dark:from-slate-800 dark:to-slate-700/70 dark:border-slate-600/50';
    if (rawCat.includes('main')) {
      tileTheme = 'from-amber-50 to-orange-100/90 border-amber-200/80 dark:from-amber-950/60 dark:to-orange-900/40 dark:border-amber-700/40';
    } else if (rawCat.includes('starter')) {
      tileTheme = 'from-rose-50 to-orange-100/80 border-rose-200/80 dark:from-rose-950/60 dark:to-orange-900/40 dark:border-rose-700/40';
    } else if (rawCat.includes('bread')) {
      tileTheme = 'from-yellow-50 to-amber-100/80 border-yellow-200/80 dark:from-yellow-950/60 dark:to-amber-900/40 dark:border-yellow-700/40';
    } else if (rawCat.includes('rice') || rawCat.includes('biryani')) {
      tileTheme = 'from-orange-50 to-amber-100/90 border-orange-200/80 dark:from-orange-950/60 dark:to-amber-900/40 dark:border-orange-700/40';
    } else if (rawCat.includes('dessert')) {
      tileTheme = 'from-pink-50 to-rose-100/80 border-pink-200/80 dark:from-pink-950/60 dark:to-rose-900/40 dark:border-pink-700/40';
    } else if (rawCat.includes('beverage')) {
      tileTheme = 'from-sky-50 to-cyan-100/80 border-sky-200/80 dark:from-sky-950/60 dark:to-cyan-900/40 dark:border-sky-700/40';
    } else if (rawCat.includes('room')) {
      tileTheme = 'from-indigo-50 to-slate-100/90 border-indigo-200/80 dark:from-indigo-950/60 dark:to-slate-800/60 dark:border-indigo-700/40';
    }

    let badge = null;
    if (rawName.includes('grand') || rawName.includes('royal') || rawName.includes('shahi') || rawName.includes('signature')) {
      badge = { label: "Chef's Signature", cls: 'bg-[#FCA311]/15 text-[#b45309] dark:text-[#FCA311] border border-[#FCA311]/30' };
    } else if (['item-1', 'item-2', 'item-12', 'item-16', 'item-20', 'item-26'].includes(item.id)) {
      badge = { label: 'Bestseller', cls: 'bg-[#14213D]/10 text-[#14213D] dark:bg-slate-700 dark:text-amber-300 border border-[#14213D]/15 dark:border-slate-600' };
    } else if (rawName.includes('tandoori') || rawName.includes('angara') || rawName.includes('clay oven') || rawDesc.includes('clay oven')) {
      badge = { label: 'Clay Oven', cls: 'bg-orange-50 text-orange-700 dark:bg-orange-950/50 dark:text-orange-300 border border-orange-200/70 dark:border-orange-800/50' };
    } else if (rawName.includes('dum')) {
      badge = { label: 'Slow Dum', cls: 'bg-amber-50 text-amber-700 dark:bg-amber-950/50 dark:text-amber-300 border border-amber-200/70 dark:border-amber-800/50' };
    } else if (rawCat.includes('room')) {
      badge = { label: 'In-Room 24×7', cls: 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/50 dark:text-indigo-300 border border-indigo-200/70 dark:border-indigo-800/50' };
    }

    const codeNum = String(item.id || '').replace(/^item-?/i, '');
    const code = codeNum && /^\d+$/.test(codeNum) ? `MN-${codeNum.padStart(2, '0')}` : String(item.id || 'DISH').toUpperCase().slice(0, 8);

    return { isNonVeg, emoji, tileTheme, badge, code };
  }

  function renderMenuItemsGrid() {
    syncMenuDietButtons();
    const menu = Storage.get(STORAGE_KEYS.MENU);
    const $tbody = $('#menu-items-tbody');
    $tbody.empty();

    let filtered = menu;
    if (activeMenuCategory !== 'all') {
      filtered = filtered.filter(m => m.category === activeMenuCategory);
    }
    if (activeMenuDiet === 'veg') {
      filtered = filtered.filter(m => !getMenuDishMeta(m).isNonVeg);
    } else if (activeMenuDiet === 'nonveg') {
      filtered = filtered.filter(m => getMenuDishMeta(m).isNonVeg);
    }

    if (filtered.length === 0) {
      $tbody.append(`
        <tr>
          <td colspan="6" class="py-8 text-center text-slate-400">No items match the current category or Veg / Non-Veg filter.</td>
        </tr>
      `);
      return;
    }

    filtered.forEach(item => {
      const isAvail = !!item.available;
      const meta = getMenuDishMeta(item);
      const dietaryMark = meta.isNonVeg
        ? `<span class="inline-flex items-center justify-center w-3.5 h-3.5 rounded-[3px] border border-rose-600 bg-white dark:bg-slate-900 flex-shrink-0" title="Non-Vegetarian" aria-label="Non-Vegetarian"><svg class="w-2 h-2 text-rose-600 fill-current" viewBox="0 0 10 10"><polygon points="5,1.5 9,8.5 1,8.5"/></svg></span>`
        : `<span class="inline-flex items-center justify-center w-3.5 h-3.5 rounded-[3px] border border-emerald-600 bg-white dark:bg-slate-900 flex-shrink-0" title="Vegetarian" aria-label="Vegetarian"><span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span></span>`;

      $tbody.append(`
        <tr class="group hover:bg-slate-50/90 dark:hover:bg-slate-800/40 transition-colors" data-id="${escapeHtml(item.id)}" data-db-id="${escapeHtml(item.dbId || '')}">
          <td class="py-3 px-4 ${!isAvail ? 'opacity-65' : ''}">
            <div class="flex items-center gap-3 min-w-[220px]">
              <div class="relative w-10 h-10 rounded-xl bg-gradient-to-br ${meta.tileTheme} border flex items-center justify-center flex-shrink-0 shadow-sm group-hover:scale-105 group-hover:shadow transition-all duration-200">
                <span class="text-lg leading-none select-none" aria-hidden="true">${meta.emoji}</span>
              </div>
              <div class="min-w-0">
                <div class="flex items-center gap-1.5">
                  ${dietaryMark}
                  <span class="font-bold text-slate-900 dark:text-white group-hover:text-[#14213D] dark:group-hover:text-[#FCA311] transition-colors truncate">
                    ${escapeHtml(item.name)}
                  </span>
                </div>
                <div class="flex items-center gap-1.5 mt-0.5">
                  <span class="text-[10px] font-semibold font-mono tracking-wider text-slate-400 dark:text-slate-500">#${escapeHtml(meta.code)}</span>
                  ${meta.badge ? `<span class="inline-flex items-center px-1.5 py-0 rounded-md text-[10px] font-semibold leading-4 ${meta.badge.cls}">${escapeHtml(meta.badge.label)}</span>` : ''}
                </div>
              </div>
            </div>
          </td>
          <td class="py-3 px-4 whitespace-nowrap ${!isAvail ? 'opacity-65' : ''}">
            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-[#E5E5E5]/60 dark:bg-slate-700 text-[#14213D] dark:text-slate-200 uppercase tracking-wider">
              ${escapeHtml(item.category)}
            </span>
          </td>
          <td class="py-3 px-4 text-slate-500 max-w-sm whitespace-normal break-words ${!isAvail ? 'opacity-65' : ''}" title="${escapeHtml(item.description || '')}">
            ${escapeHtml(item.description || 'Prepared fresh upon order.')}
          </td>
          <td class="py-3 px-4 text-center font-black text-[#14213D] dark:text-white whitespace-nowrap ${!isAvail ? 'opacity-65' : ''}">
            ${formatMoney(item.price)}
          </td>
          <td class="py-2.5 px-3 text-center whitespace-nowrap">
            ${isAvail ? `
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white text-[#15803d] border border-[#15803d] shadow-2xs whitespace-nowrap">
                Available
              </span>
            ` : `
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white text-[#b91c1c] border border-[#b91c1c] shadow-2xs whitespace-nowrap">
                Unavailable
              </span>
            `}
          </td>
          <td class="py-3.5 px-4 text-center whitespace-nowrap">
            <div class="flex items-center justify-end space-x-1">
              <!-- Edit / Pencil -->
              <button type="button" class="btn-edit-menu-item p-2 rounded-lg text-slate-500 hover:text-amber-600 hover:bg-amber-50 dark:hover:bg-slate-800 transition-colors cursor-pointer" data-id="${item.id}" title="Edit item" aria-label="Edit item">
                <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
              </button>
              <!-- Delete / Trash (Red) -->
              <button type="button" class="btn-delete-menu-item p-2 rounded-lg text-red-500 hover:text-red-700 hover:bg-red-50 dark:hover:bg-red-950/30 transition-colors cursor-pointer" data-id="${item.id}" title="Delete item" aria-label="Delete item">
                <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                </svg>
              </button>
            </div>
          </td>
        </tr>
      `);
    });
  }

  // Modal: Add / Edit Item
  function openMenuItemModal(item = null) {
    $('#form-menu-item')[0].reset();
    $('.text-rose-600').addClass('hidden');

    const categories = Storage.get(STORAGE_KEYS.CATEGORIES);
    const $select = $('#menu-select-category');
    $select.empty();
    categories.forEach(c => $select.append(`<option value="${escapeHtml(c)}">${escapeHtml(c)}</option>`));

    if (item) {
      $('#modal-menu-title').text('Edit Menu Item');
      $('#menu-item-edit-id').val(item.id);
      $('#menu-input-name').val(item.name);
      $('#menu-select-category').val(item.category);
      $('#menu-input-price').val(item.price);
      $('#menu-input-desc').val(item.description || '');
      $('#menu-check-available').prop('checked', !!item.available);
    } else {
      $('#modal-menu-title').text('Add Menu Item');
      $('#menu-item-edit-id').val('');
      $('#menu-check-available').prop('checked', true);
    }

    $('#modal-menu-item').removeClass('hidden');
    $('#menu-input-name').focus();
  }

  $('#btn-open-menu-modal').on('click', () => openMenuItemModal(null));

  $(document).on('click', '.btn-edit-menu-item', function () {
    const id = $(this).data('id');
    const menu = Storage.get(STORAGE_KEYS.MENU);
    const item = menu.find(m => m.id === id);
    if (item) openMenuItemModal(item);
  });

  $('#form-menu-item').on('submit', function (e) {
    e.preventDefault();
    const editId = $('#menu-item-edit-id').val();
    const name = $.trim($('#menu-input-name').val());
    const category = $('#menu-select-category').val();
    const rawPriceStr = $.trim($('#menu-input-price').val());
    const price = parseFloat(rawPriceStr);
    const desc = $.trim($('#menu-input-desc').val());
    const isAvail = $('#menu-check-available').is(':checked');

    let hasError = false;
    if (!name) {
      $('#err-menu-name').removeClass('hidden');
      hasError = true;
    }
    if (!/^\d+(\.\d{1,2})?$/.test(rawPriceStr) || isNaN(price) || price <= 0) {
      $('#err-menu-price').removeClass('hidden');
      hasError = true;
    }
    if (hasError) return;

    const $submitBtn = $(this).find('button[type="submit"]');
    $submitBtn.prop('disabled', true);

    const menu = Storage.get(STORAGE_KEYS.MENU) || [];
    const existingItem = editId ? menu.find(m => m.id === editId) : null;
    const wasAvailable = existingItem ? !!existingItem.available : true;

    const payload = editId
      ? {
        action: 'update',
        id: existingItem && existingItem.dbId ? existingItem.dbId : editId,
        item_code: editId,
        name,
        category,
        price,
        available: isAvail ? 1 : 0,
        description: desc
      }
      : {
        action: 'create',
        name,
        category,
        price,
        available: isAvail ? 1 : 0,
        description: desc
      };

    $.ajax({
      url: getMenuApiUrl(),
      method: 'POST',
      dataType: 'json',
      data: payload,
      success: function (res) {
        if (!res || !res.success || !res.data) {
          showToast((res && res.message) || 'Failed to save menu item.', 'error');
          return;
        }

        const savedItem = mapApiMenuItem(res.data);
        const latestMenu = Storage.get(STORAGE_KEYS.MENU) || [];
        if (editId) {
          const idx = latestMenu.findIndex(m => m.id === editId || (savedItem.dbId && m.dbId === savedItem.dbId));
          if (idx !== -1) {
            latestMenu[idx] = savedItem;
          } else {
            latestMenu.push(savedItem);
          }
          if (window.AureliaNotifications) {
            const availChanged = wasAvailable !== savedItem.available;
            window.AureliaNotifications.push({
              title: availChanged ? 'Menu Availability Changed' : 'Menu Item Updated',
              description: availChanged
                ? `"${savedItem.name}" marked as ${savedItem.available ? 'Available' : 'Unavailable'}.`
                : `"${savedItem.name}" (${savedItem.category}, ${formatMoney(savedItem.price)}) updated in menu catalog.`,
              category: 'Menu',
              module: 'Menu Management',
              recordId: savedItem.id,
              actionLabel: 'View Menu',
              actionUrl: 'menu.php',
              important: availChanged && !savedItem.available,
              dedupeKey: `menu-edit-${savedItem.id}-${savedItem.available}-${savedItem.price}`
            });
          }
          showToast(`Item "${savedItem.name}" updated in MySQL.`, 'success');
        } else {
          latestMenu.push(savedItem);
          if (window.AureliaNotifications) {
            window.AureliaNotifications.push({
              title: 'New Menu Item Added',
              description: `"${savedItem.name}" (${savedItem.category}, ${formatMoney(savedItem.price)}) added to hotel menu.`,
              category: 'Menu',
              module: 'Menu Management',
              recordId: savedItem.id,
              actionLabel: 'View Menu',
              actionUrl: 'menu.php',
              important: false,
              dedupeKey: `menu-add-${savedItem.id}`
            });
          }
          showToast(`Item "${savedItem.name}" added to MySQL menu.`, 'success');
        }

        Storage.set(STORAGE_KEYS.MENU, latestMenu);
        if (Array.isArray(res.categories) && res.categories.length > 0) {
          Storage.set(STORAGE_KEYS.CATEGORIES, res.categories);
        }
        $('#modal-menu-item').addClass('hidden');
        syncMenuViews();
      },
      error: function (xhr) {
        const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Error saving menu item to MySQL.';
        showToast(msg, 'error');
      },
      complete: function () {
        $submitBtn.prop('disabled', false);
      }
    });
  });

  $(document).on('click', '.btn-delete-menu-item', function () {
    const id = $(this).data('id');
    const menu = Storage.get(STORAGE_KEYS.MENU) || [];
    const item = menu.find(m => m.id === id);
    if (!item) return;

    openConfirmDeleteModal(`Remove "${item.name}" from hotel menu?`, function () {
      $.ajax({
        url: getMenuApiUrl(),
        method: 'POST',
        dataType: 'json',
        data: {
          action: 'delete',
          id: item.dbId || item.id,
          item_code: item.id
        },
        success: function (res) {
          if (!res || !res.success) {
            showToast((res && res.message) || 'Failed to delete menu item.', 'error');
            return;
          }
          const latestMenu = Storage.get(STORAGE_KEYS.MENU) || [];
          Storage.set(STORAGE_KEYS.MENU, latestMenu.filter(m => m.id !== id));
          if (window.AureliaNotifications) {
            window.AureliaNotifications.push({
              title: 'Menu Item Removed',
              description: `"${item.name}" (${item.category || 'Menu'}) removed from hotel menu.`,
              category: 'Menu',
              module: 'Menu Management',
              recordId: item.id,
              actionLabel: 'View Menu',
              actionUrl: 'menu.php',
              important: false,
              dedupeKey: `menu-del-${item.id}`
            });
          }
          showToast(`Item "${item.name}" deleted from MySQL.`, 'success');
          syncMenuViews();
        },
        error: function (xhr) {
          const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Error deleting menu item from MySQL.';
          showToast(msg, 'error');
        }
      });
    });
  });

  // Category Modal
  $('#btn-open-category-modal').on('click', function () {
    renderCategoryTags();
    $('#modal-category').removeClass('hidden');
  });

  function renderCategoryTags() {
    const categories = Storage.get(STORAGE_KEYS.CATEGORIES);
    const $wrap = $('#categories-list-tags');
    $wrap.empty();
    categories.forEach(c => {
      $wrap.append(`
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300">
          ${escapeHtml(c)}
        </span>
      `);
    });
  }

  $('#form-add-category').on('submit', function (e) {
    e.preventDefault();
    const newCat = $.trim($('#input-new-category').val());
    if (!newCat) {
      $('#err-category-name').removeClass('hidden');
      return;
    }
    const categories = Storage.get(STORAGE_KEYS.CATEGORIES) || [];
    if (categories.some(c => String(c).toLowerCase() === newCat.toLowerCase())) {
      showToast('Category already exists.', 'error');
      return;
    }

    const $submitBtn = $(this).find('button[type="submit"]');
    $submitBtn.prop('disabled', true);

    $.ajax({
      url: getMenuApiUrl(),
      method: 'POST',
      dataType: 'json',
      data: {
        action: 'add_category',
        name: newCat
      },
      success: function (res) {
        if (!res || !res.success) {
          showToast((res && res.message) || 'Failed to create category.', 'error');
          return;
        }
        const updatedCats = Array.isArray(res.categories) && res.categories.length > 0
          ? res.categories
          : [...categories, newCat];
        Storage.set(STORAGE_KEYS.CATEGORIES, updatedCats);
        if (typeof window.AureliaNotifications !== 'undefined') {
          window.AureliaNotifications.push({
            title: 'Menu Category Created',
            description: `New menu category "${newCat}" added to restaurant catalog.`,
            category: 'Menu',
            module: 'Menu Management',
            recordId: newCat,
            actionLabel: 'View Menu',
            actionUrl: 'menu.php',
            important: false,
            dedupeKey: `menu-cat-${newCat.toLowerCase()}`
          });
        }
        $('#input-new-category').val('');
        $('#err-category-name').addClass('hidden');
        syncMenuViews();
        showToast(`Category "${newCat}" created in MySQL.`, 'success');
      },
      error: function (xhr) {
        const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Error creating category in MySQL.';
        showToast(msg, 'error');
      },
      complete: function () {
        $submitBtn.prop('disabled', false);
      }
    });
  });

  function escapeCsvField(val) {
    const str = String(val === null || val === undefined ? '' : val);
    return '"' + str.replace(/"/g, '""') + '"';
  }

  function parseCsvRows(text) {
    const clean = String(text || '').replace(/^\uFEFF/, '');
    const rows = [];
    let currentRow = [];
    let currentVal = '';
    let inQuotes = false;

    for (let i = 0; i < clean.length; i++) {
      const ch = clean[i];
      const next = clean[i + 1];

      if (inQuotes) {
        if (ch === '"' && next === '"') {
          currentVal += '"';
          i++;
        } else if (ch === '"') {
          inQuotes = false;
        } else {
          currentVal += ch;
        }
      } else if (ch === '"') {
        inQuotes = true;
      } else if (ch === ',') {
        currentRow.push(currentVal);
        currentVal = '';
      } else if (ch === '\r' || ch === '\n') {
        if (ch === '\r' && next === '\n') i++;
        currentRow.push(currentVal);
        if (currentRow.some(cell => $.trim(cell) !== '')) {
          rows.push(currentRow);
        }
        currentRow = [];
        currentVal = '';
      } else {
        currentVal += ch;
      }
    }

    if (currentVal !== '' || currentRow.length > 0) {
      currentRow.push(currentVal);
      if (currentRow.some(cell => $.trim(cell) !== '')) {
        rows.push(currentRow);
      }
    }

    return rows;
  }

  function exportMenuToCSV() {
    const menu = Storage.get(STORAGE_KEYS.MENU, []) || [];
    if (!menu.length) {
      showToast('No menu items available to export.', 'warning');
      return;
    }

    const headers = ['Item Code', 'Name', 'Category', 'Price', 'Available', 'Description'];
    const lines = [headers.join(',')];

    menu.forEach(item => {
      lines.push([
        escapeCsvField(item.id || ''),
        escapeCsvField(item.name || ''),
        escapeCsvField(item.category || ''),
        (Number(item.price) || 0).toFixed(2),
        escapeCsvField(item.available ? 'Available' : 'Unavailable'),
        escapeCsvField(item.description || '')
      ].join(','));
    });

    const blob = new Blob(['\uFEFF' + lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const $link = $('<a>', {
      href: url,
      download: `Aurelia_Menu_Items_${new Date().toISOString().substring(0, 10)}.csv`
    }).appendTo('body');
    $link[0].click();
    $link.remove();
    setTimeout(() => URL.revokeObjectURL(url), 1000);
    showToast(`Exported ${menu.length} menu items to CSV.`, 'success');
  }

  $(document).on('click', '#btn-export-menu-csv', exportMenuToCSV);

  $(document).on('click', '#btn-import-menu-csv', function () {
    const $input = $('#input-import-menu-csv');
    $input.val('');
    $input.trigger('click');
  });

  $(document).on('change', '#input-import-menu-csv', function () {
    const file = this.files && this.files[0];
    if (!file) return;

    if (!/\.csv$/i.test(file.name) && file.type && !file.type.includes('csv') && !file.type.includes('text')) {
      showToast('Please select a valid CSV file.', 'error');
      $(this).val('');
      return;
    }

    const reader = new FileReader();
    reader.onload = function (evt) {
      const text = evt && evt.target ? evt.target.result : '';
      const rows = parseCsvRows(text);
      if (rows.length < 2) {
        showToast('CSV file must include a header row and at least one menu item.', 'error');
        return;
      }

      const rawHeaders = rows[0].map(h => $.trim(h).toLowerCase().replace(/[\s_-]+/g, ''));
      const findCol = (aliases) => rawHeaders.findIndex(h => aliases.includes(h));

      const idxCode = findCol(['itemcode', 'code', 'id']);
      const idxName = findCol(['name', 'dishname', 'itemname', 'dish', 'dishitemname']);
      const idxCat = findCol(['category', 'cat', 'group']);
      const idxPrice = findCol(['price', 'priceinr', 'amount', 'rate']);
      const idxAvail = findCol(['available', 'status', 'availability', 'isavailable']);
      const idxDesc = findCol(['description', 'desc', 'details', 'notes']);

      if (idxName === -1 || idxCat === -1 || idxPrice === -1) {
        showToast('CSV must contain Name, Category, and Price columns.', 'error');
        return;
      }

      const items = [];
      for (let i = 1; i < rows.length; i++) {
        const cols = rows[i];
        const name = $.trim(cols[idxName] || '');
        const category = $.trim(cols[idxCat] || '');
        const priceStr = $.trim(cols[idxPrice] || '').replace(/[₹,\s]/g, '');
        const priceNum = parseFloat(priceStr);
        if (!name || !category || isNaN(priceNum) || priceNum < 0) continue;

        items.push({
          item_code: idxCode !== -1 ? $.trim(cols[idxCode] || '') : '',
          name,
          category,
          price: priceNum,
          available: idxAvail !== -1 ? $.trim(cols[idxAvail] || '1') : '1',
          description: idxDesc !== -1 ? $.trim(cols[idxDesc] || '') : ''
        });
      }

      if (!items.length) {
        showToast('No valid menu rows found in the CSV file.', 'error');
        return;
      }

      const $btn = $('#btn-import-menu-csv');
      $btn.prop('disabled', true);

      $.ajax({
        url: getMenuApiUrl(),
        method: 'POST',
        dataType: 'json',
        data: {
          action: 'import_items',
          items: JSON.stringify(items)
        },
        success: function (res) {
          if (!res || !res.success) {
            showToast((res && res.message) || 'Failed to import menu CSV.', 'error');
            return;
          }
          if (Array.isArray(res.data)) {
            Storage.set(STORAGE_KEYS.MENU, res.data.map(mapApiMenuItem));
          }
          if (Array.isArray(res.categories) && res.categories.length > 0) {
            Storage.set(STORAGE_KEYS.CATEGORIES, res.categories);
          }
          syncMenuViews();
          if (window.AureliaNotifications) {
            window.AureliaNotifications.push({
              title: 'Menu CSV Imported',
              description: res.message || `Imported ${items.length} menu items.`,
              category: 'Menu',
              module: 'Menu Management',
              recordId: `csv-import-${Date.now()}`,
              actionLabel: 'View Menu',
              actionUrl: 'menu.php',
              important: false
            });
          }
          const skippedNote = res.skipped_count ? ` (${res.skipped_count} skipped)` : '';
          showToast((res.message || 'Menu CSV imported successfully.') + skippedNote, 'success');
        },
        error: function (xhr) {
          const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Error importing menu CSV to MySQL.';
          showToast(msg, 'error');
        },
        complete: function () {
          $btn.prop('disabled', false);
          $('#input-import-menu-csv').val('');
        }
      });
    };
    reader.readAsText(file);
  });

  // =========================================================================
  // 7. ORDER & KITCHEN TICKET QUEUE
  // =========================================================================

  function getOrdersApiUrl() {
    return window.AureliaNotifications
      ? window.AureliaNotifications.resolveUrl('assets/api/ord.php')
      : 'assets/api/ord.php';
  }

  function mapApiOrder(r) {
    return {
      dbId: parseInt(r.id, 10) || 0,
      id: r.order_number || String(r.id || ''),
      orderNumber: r.order_number || ('ORD-' + String(r.id || '').padStart(4, '0')),
      customerName: r.customer_name || '',
      customerPhone: r.customer_phone || '',
      tableRoom: r.table_room || '',
      status: r.status || 'Pending',
      timestamp: r.order_timestamp || r.created_at || new Date().toISOString(),
      notes: r.notes || '',
      billNumber: r.bill_number || null,
      items: Array.isArray(r.items) ? r.items : []
    };
  }

  function loadOrdersFromApi() {
    renderOrdersSection();
    loadMenuFromApi();
    loadCustomersFromApi();
    loadBillsFromApi();
    loadAnalyticsFromApi('2026-01-01', getTodayDateStr());
    $.ajax({
      url: getOrdersApiUrl(),
      method: 'GET',
      dataType: 'json',
      success: function (res) {
        if (res && res.success && Array.isArray(res.data)) {
          const mapped = res.data.map(mapApiOrder);
          Storage.set(STORAGE_KEYS.ORDERS, mapped);
          renderOrdersSection();
          renderSidebarBadges();
        }
      }
    });
  }

  function renderOrdersSection() {
    const rawOrders = Storage.get(STORAGE_KEYS.ORDERS) || [];
    const orders = [...rawOrders].sort((a, b) => {
      const na = parseInt(String(a.orderNumber || a.id || '').replace(/\D+/g, ''), 10) || 0;
      const nb = parseInt(String(b.orderNumber || b.id || '').replace(/\D+/g, ''), 10) || 0;
      if (nb !== na) return nb - na;
      return new Date(b.timestamp || 0).getTime() - new Date(a.timestamp || 0).getTime();
    });
    const $tbody = $('#orders-tbody');
    $tbody.empty();

    if (orders.length === 0) {
      $tbody.append(`
        <tr>
          <td colspan="7" class="py-8 text-center text-slate-400">No active orders. Click "+ New Order" to create a table ticket.</td>
        </tr>
      `);
      return;
    }

    orders.forEach(ord => {
      const estTotal = (ord.items || []).reduce((acc, it) => acc + (Number(it.price || 0) * Number(it.qty || 1)), 0);
      const isBilled = !!ord.billNumber;

      $tbody.append(`
        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition-colors" data-id="${escapeHtml(ord.id)}" data-db-id="${escapeHtml(ord.dbId || '')}">
          <td class="py-2.5 px-2 sm:px-3 font-mono font-bold text-slate-900 dark:text-white whitespace-nowrap">
            ${escapeHtml(ord.orderNumber)}
          </td>
          <td class="py-2.5 px-2 sm:px-3 text-slate-500 whitespace-nowrap text-xs">
            ${formatDateTime(ord.timestamp)}
          </td>
          <td class="py-2.5 px-2 sm:px-3 whitespace-nowrap">
            <div class="font-bold text-slate-900 dark:text-white whitespace-nowrap">${escapeHtml(ord.customerName)}</div>
            <div class="text-[11px] text-slate-400 font-medium whitespace-nowrap">${escapeHtml(ord.tableRoom)}</div>
          </td>
          <td class="py-2.5 px-2 sm:px-3 text-center whitespace-nowrap">
            <button type="button" class="btn-view-order-items btn-finset-primary text-[11px] py-1 px-2.5 cursor-pointer whitespace-nowrap" data-id="${ord.id}" title="View ordered items list">
              View Items &rarr;
            </button>
          </td>
          <td class="py-2.5 px-2 sm:px-3 text-center font-black text-[#14213D] dark:text-white whitespace-nowrap">
            ${formatMoney(estTotal)}
          </td>
          <td class="py-2.5 px-2 sm:px-3 text-center whitespace-nowrap">
            <select class="order-status-inline-change py-1 px-2 text-xs font-semibold rounded-full cursor-pointer whitespace-nowrap" data-id="${ord.id}" data-db-id="${escapeHtml(ord.dbId || '')}" data-status="${escapeHtml((ord.status || 'Pending').toLowerCase())}">
              <option value="Pending" ${ord.status === 'Pending' ? 'selected' : ''}>Pending</option>
              <option value="Preparing" ${ord.status === 'Preparing' ? 'selected' : ''}>Preparing</option>
              <option value="Served" ${ord.status === 'Served' ? 'selected' : ''}>Served</option>
              <option value="Completed" ${ord.status === 'Completed' ? 'selected' : ''}>Completed</option>
              <option value="Cancelled" ${ord.status === 'Cancelled' ? 'selected' : ''}>Cancelled</option>
            </select>
          </td>
          <td class="py-2.5 px-2 sm:px-3 text-center whitespace-nowrap">
            <div class="inline-flex items-center gap-1.5 whitespace-nowrap">
              <button type="button" class="btn-view-order-details btn-finset-secondary text-[11px] py-1 px-2.5" data-id="${ord.id}">
                Details
              </button>
              ${!isBilled && ord.status !== 'Cancelled' ? `
                <button type="button" class="btn-order-to-bill btn-finset-primary text-[11px] py-1 px-2.5" data-id="${ord.id}">
                  Bill &rarr;
                </button>
              ` : `
                <span class="text-[11px] text-slate-400 font-mono font-bold px-1">${escapeHtml(ord.billNumber || 'Settled')}</span>
              `}
            </div>
          </td>
        </tr>
      `);
    });
  }

  // Inline Status Change
  $(document).on('change', '.order-status-inline-change', function () {
    const $sel = $(this);
    const id = $sel.data('id');
    const newStatus = $sel.val();
    $sel.attr('data-status', String(newStatus || 'Pending').toLowerCase());
    const orders = Storage.get(STORAGE_KEYS.ORDERS);
    const ord = orders.find(o => o.id === id);
    if (ord) {
      const prevStatus = ord.status;
      ord.status = newStatus;
      Storage.set(STORAGE_KEYS.ORDERS, orders);
      $.ajax({
        url: getOrdersApiUrl(),
        method: 'POST',
        dataType: 'json',
        data: {
          action: 'update_status',
          id: ord.dbId || 0,
          order_number: ord.orderNumber || ord.id,
          status: newStatus
        },
        success: function (res) {
          if (!res || !res.success) {
            ord.status = prevStatus;
            Storage.set(STORAGE_KEYS.ORDERS, orders);
            renderOrdersSection();
            showToast((res && res.message) || 'Failed to update order status in MySQL.', 'error');
          }
        },
        error: function (xhr) {
          ord.status = prevStatus;
          Storage.set(STORAGE_KEYS.ORDERS, orders);
          renderOrdersSection();
          const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Error updating order status in MySQL.';
          showToast(msg, 'error');
        }
      });
      if (window.AureliaNotifications) {
        const stLower = String(newStatus || '').toLowerCase();
        const titleMap = {
          pending: 'Order Pending Confirmation',
          confirmed: 'Order Confirmed',
          preparing: 'Order Preparation Started',
          ready: 'Order Ready',
          served: 'Order Ready & Served',
          completed: 'Order Completed',
          cancelled: 'Order Cancelled'
        };
        window.AureliaNotifications.push({
          title: titleMap[stLower] || 'Order Status Updated',
          description: `Order ${ord.orderNumber} (${ord.customerName || 'Guest'} • ${ord.tableRoom || 'POS'}) status changed to ${newStatus}.`,
          category: 'Orders',
          module: 'Order Management',
          recordId: ord.orderNumber || ord.id,
          actionLabel: 'View Order',
          actionUrl: 'order.php',
          important: stLower === 'cancelled',
          critical: stLower === 'cancelled',
          dedupeKey: `ord-status-${ord.id}-${newStatus}`
        });
      }
      renderSidebarBadges();
      renderDashboard();
      showToast(`Order ${ord.orderNumber} status is now ${newStatus}.`, 'success');
    }
  });

  // Convert Order to Bill
  $(document).on('click', '.btn-order-to-bill', function () {
    const id = $(this).data('id');
    convertOrderToBilling(id);
  });

  // Open New Order Modal
  $('#btn-quick-new-order').on('click', function () {
    $('#form-new-order')[0].reset();
    currentOrderItems = [];
    renderNewOrderItemsTable();
    $('.text-rose-600').addClass('hidden');

    refreshOrderMenuDropdown();
    loadMenuFromApi(true);

    $('#modal-order').removeClass('hidden');
  });

  $('#btn-add-order-item-row').on('click', function () {
    const $opt = $('#order-select-item').find('option:selected');
    const id = $opt.val();
    if (!id) {
      showToast('Please select a menu item.', 'error');
      return;
    }

    const name = $opt.data('name');
    const price = Number($opt.data('price')) || 0;
    const qty = parseInt($('#order-item-qty').val(), 10) || 1;

    const existing = currentOrderItems.find(it => it.id === id);
    if (existing) {
      existing.qty += qty;
    } else {
      currentOrderItems.push({ id, name, price, qty });
    }

    $('#order-select-item').val('');
    $('#order-item-qty').val(1);
    $('#err-order-items').addClass('hidden');

    renderNewOrderItemsTable();
  });

  function renderNewOrderItemsTable() {
    const $tbody = $('#order-items-tbody');
    $tbody.empty();

    let total = 0;
    currentOrderItems.forEach((it, idx) => {
      const line = it.price * it.qty;
      total += line;
      $tbody.append(`
        <tr>
          <td class="py-1 px-3 font-semibold text-slate-800 dark:text-white">${escapeHtml(it.name)}</td>
          <td class="py-1 px-2 text-center">${it.qty}</td>
          <td class="py-1 px-3 text-center text-slate-500">${formatMoney(it.price)}</td>
          <td class="py-1 px-3 text-center font-bold text-slate-900 dark:text-white">${formatMoney(line)}</td>
          <td class="py-1 px-2 text-center">
            <button type="button" class="btn-remove-order-item text-rose-500 font-bold" data-index="${idx}">&times;</button>
          </td>
        </tr>
      `);
    });

    $('#order-est-total-text').text(formatMoney(total));
  }

  $(document).on('click', '.btn-remove-order-item', function () {
    const idx = $(this).data('index');
    currentOrderItems.splice(idx, 1);
    renderNewOrderItemsTable();
  });

  $('#form-new-order').on('submit', function (e) {
    e.preventDefault();
    const customer = $.trim($('#order-input-customer').val());
    const tableRoom = $.trim($('#order-input-location').val()).replace(/[^0-9]/g, '').slice(0, 3);
    const phone = $.trim($('#order-input-phone').val()).replace(/[^0-9]/g, '').slice(0, 10);
    const notes = $.trim($('#order-input-notes').val());

    let hasError = false;
    if (!customer) {
      $('#err-order-customer').removeClass('hidden');
      hasError = true;
    }
    if (!/^\d{1,3}$/.test(tableRoom)) {
      $('#err-order-location').removeClass('hidden');
      hasError = true;
    }
    if (phone && !/^\d{10}$/.test(phone)) {
      showToast('Order phone number must be 10 digits.', 'error');
      $('#order-input-phone').focus();
      hasError = true;
    }
    if (currentOrderItems.length === 0) {
      $('#err-order-items').removeClass('hidden');
      hasError = true;
    }
    if (hasError) return;

    const $btn = $('#form-new-order button[type="submit"]');
    const origBtnText = $btn.text() || 'Place Order';
    const orderItemsSnapshot = JSON.parse(JSON.stringify(currentOrderItems));

    $btn.prop('disabled', true).text('Saving...');
    $.ajax({
      url: getOrdersApiUrl(),
      method: 'POST',
      dataType: 'json',
      data: {
        action: 'create',
        customer_name: customer,
        customer_phone: phone,
        table_room: tableRoom,
        status: 'Pending',
        notes: notes,
        items: JSON.stringify(orderItemsSnapshot)
      },
      success: function (res) {
        if (res && res.success && res.data) {
          const savedOrder = mapApiOrder(res.data);
          const orders = Storage.get(STORAGE_KEYS.ORDERS) || [];
          orders.unshift(savedOrder);
          Storage.set(STORAGE_KEYS.ORDERS, orders);

          if (window.AureliaNotifications) {
            window.AureliaNotifications.push({
              title: 'New Order Received',
              description: `Order ${savedOrder.orderNumber} for ${customer} (${tableRoom}) saved & queued for kitchen.`,
              category: 'Orders',
              module: 'Order Management',
              recordId: savedOrder.orderNumber,
              actionLabel: 'View Order',
              actionUrl: 'order.php',
              important: false,
              dedupeKey: `ord-new-${savedOrder.id}`
            });
          }

          $('#modal-order').addClass('hidden');
          showToast(`Order ${savedOrder.orderNumber} saved to MySQL & sent to kitchen queue.`, 'success');
          loadOrdersFromApi();
          renderSidebarBadges();
          renderDashboard();
        } else {
          showToast((res && res.message) || 'Failed to save order.', 'error');
        }
      },
      error: function (xhr) {
        const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Server error while saving order to MySQL.';
        showToast(msg, 'error');
      },
      complete: function () {
        $btn.prop('disabled', false).text(origBtnText);
      }
    });
  });

  // View Ordered Items List Popup ("Click here to see")
  function openOrderItemsListModal(orderId) {
    const orders = Storage.get(STORAGE_KEYS.ORDERS) || [];
    const ord = orders.find(o => o.id === orderId || o.orderNumber === orderId);
    if (!ord) return;

    let $modal = $('#modal-order-items-list');
    if (!$modal.length) {
      $('body').append(`
        <div id="modal-order-items-list" class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm hidden flex items-center justify-center p-4">
          <div class="Aurelia-card max-w-lg sm:max-w-xl w-full p-6 space-y-4 shadow-2xl">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
              <div>
                <h3 id="modal-order-items-title" class="text-base font-bold text-slate-900 dark:text-white">Ordered Items</h3>
                <p id="modal-order-items-subtitle" class="text-[11px] text-slate-400 font-medium"></p>
              </div>
              <button type="button" class="btn-close-modal w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 hover:text-slate-800 dark:text-slate-300 dark:hover:text-white flex items-center justify-center transition-colors text-sm font-semibold cursor-pointer" title="Close">&times;</button>
            </div>
            <div class="overflow-x-auto max-h-72 overflow-y-auto rounded-xl border border-slate-100 dark:border-slate-800">
              <table class="w-full text-xs text-center">
                <thead>
                  <tr class="Aurelia-table-header text-slate-500 font-semibold text-[11px]">
                    <th class="py-2 px-3">#</th>
                    <th class="py-2 px-3">Item</th>
                    <th class="py-2 px-2">Qty</th>
                    <th class="py-2 px-3">Price</th>
                    <th class="py-2 px-3">Subtotal</th>
                  </tr>
                </thead>
                <tbody id="modal-order-items-tbody" class="divide-y divide-slate-100 dark:divide-slate-800"></tbody>
              </table>
            </div>
            <div class="flex items-center justify-between text-xs font-semibold pt-1">
              <span id="modal-order-items-count" class="text-slate-500 dark:text-slate-400"></span>
              <div>
                <span class="text-slate-500 mr-1.5">Total:</span>
                <span id="modal-order-items-total" class="text-base text-[#14213D] dark:text-white font-bold">₹0.00</span>
              </div>
            </div>
          </div>
        </div>
      `);
      $modal = $('#modal-order-items-list');
      $modal.on('click', '.btn-close-modal', function () {
        $modal.addClass('hidden');
      });
      $modal.on('click', function (e) {
        if (e.target === this) $(this).addClass('hidden');
      });
    }

    $('#modal-order-items-title').text(`Ordered Items — ${ord.orderNumber}`);
    $('#modal-order-items-subtitle').text(`${ord.customerName} • ${ord.tableRoom}`);

    const $tbody = $('#modal-order-items-tbody');
    $tbody.empty();
    let total = 0;
    let totalQty = 0;
    (ord.items || []).forEach((it, idx) => {
      const qty = Number(it.qty) || 1;
      const price = Number(it.price) || 0;
      const line = qty * price;
      total += line;
      totalQty += qty;
      $tbody.append(`
        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
          <td class="py-2 px-3 text-slate-400 font-mono">${idx + 1}</td>
          <td class="py-2 px-3 font-semibold text-slate-800 dark:text-white">${escapeHtml(it.name)}</td>
          <td class="py-2 px-2 font-bold text-slate-700 dark:text-slate-200">${qty}</td>
          <td class="py-2 px-3 text-slate-500">${formatMoney(price)}</td>
          <td class="py-2 px-3 font-bold text-slate-900 dark:text-white">${formatMoney(line)}</td>
        </tr>
      `);
    });

    $('#modal-order-items-count').text(`${(ord.items || []).length} dish(es) • ${totalQty} qty`);
    $('#modal-order-items-total').text(formatMoney(total));
    $modal.removeClass('hidden');
  }

  $(document).on('click', '.btn-view-order-items', function () {
    openOrderItemsListModal($(this).data('id'));
  });

  // View Order Details Modal
  $(document).on('click', '.btn-view-order-details', function () {
    const id = $(this).data('id');
    const orders = Storage.get(STORAGE_KEYS.ORDERS);
    const ord = orders.find(o => o.id === id);
    if (!ord) return;

    $('#view-order-title').text('Order Ticket: ' + ord.orderNumber);
    $('#view-order-subtitle').text(ord.orderNumber);
    $('#view-order-cust').text(ord.customerName);
    $('#view-order-phone').text(ord.customerPhone || 'Walk-in Guest');
    $('#view-order-loc').text(ord.tableRoom);
    $('#view-order-time').text(formatDateTime(ord.timestamp));
    $('#view-order-status-badge').replaceWith(getStatusBadge(ord.status));

    const estTotal = (ord.items || []).reduce((acc, it) => acc + (Number(it.price || 0) * Number(it.qty || 1)), 0);
    $('#view-order-est-total').text(formatMoney(estTotal));
    $('#view-order-notes-text').text(ord.notes || 'No special kitchen note.');

    const $tbody = $('#view-order-items-tbody');
    $tbody.empty();
    (ord.items || []).forEach(it => {
      $tbody.append(`
        <tr>
          <td class="py-2 px-3 font-semibold text-slate-800 dark:text-white">${escapeHtml(it.name)}</td>
          <td class="py-2 px-2 text-center">${it.qty}</td>
          <td class="py-2 px-3 text-center text-slate-500">${formatMoney(it.price)}</td>
          <td class="py-2 px-3 text-center font-bold text-slate-900 dark:text-white">${formatMoney(it.price * it.qty)}</td>
        </tr>
      `);
    });

    $('#btn-order-generate-bill').data('id', ord.id);
    if (ord.billNumber || ord.status === 'Cancelled') {
      $('#btn-order-generate-bill').addClass('hidden');
    } else {
      $('#btn-order-generate-bill').removeClass('hidden');
    }

    $('#modal-view-order').removeClass('hidden');
  });

  $('#btn-order-generate-bill').on('click', function () {
    const id = $(this).data('id');
    $('#modal-view-order').addClass('hidden');
    convertOrderToBilling(id);
  });

  // =========================================================================
  // 8. CUSTOMER REGISTRY & LOYALTY
  // =========================================================================

  let _customersApiInFlight = null;

  function getCustomersApiUrl() {
    return window.AureliaNotifications
      ? window.AureliaNotifications.resolveUrl('assets/api/customer(api).php')
      : 'assets/api/customer(api).php';
  }

  function mapApiCustomer(r) {
    const dbId = r && r.id !== undefined ? parseInt(r.id, 10) : 0;
    const customerCode = String((r && (r.customer_id || r.customerId)) || (dbId > 0 ? formatCustomerCode(dbId) : ''));
    return {
      dbId: dbId > 0 ? dbId : null,
      id: customerCode || (dbId > 0 ? ('cust-' + dbId) : ''),
      customerId: customerCode,
      name: String((r && r.name) || ''),
      phone: String((r && r.phone) || ''),
      email: String((r && r.email) || ''),
      address: String((r && r.address) || ''),
      visits: parseInt((r && r.visits) || 0, 10) || 0,
      totalSpend: Number((r && (r.total_spend !== undefined ? r.total_spend : r.totalSpend)) || 0)
    };
  }

  function syncCustomerViews() {
    renderCustomersSection();
    populateCustomerDropdown();
    renderSidebarBadges();
  }

  function loadCustomersFromApi(forceRefresh = false) {
    renderCustomersSection();
    loadBillsFromApi();
    if (_customersApiInFlight && !forceRefresh) return _customersApiInFlight;

    _customersApiInFlight = new Promise((resolve) => {
      $.ajax({
        url: getCustomersApiUrl(),
        method: 'GET',
        dataType: 'json',
        success: function (res) {
          _customersApiInFlight = null;
          if (res && res.success && Array.isArray(res.data)) {
            Storage.set(STORAGE_KEYS.CUSTOMERS, res.data.map(mapApiCustomer));
            syncCustomerViews();
          }
          resolve(res);
        },
        error: function () {
          _customersApiInFlight = null;
          resolve(null);
        }
      });
    });

    return _customersApiInFlight;
  }

  function renderCustomersSection() {
    const rawCustomers = Storage.get(STORAGE_KEYS.CUSTOMERS);
    const { normalized: customers, changed } = ensureCustomerIds(rawCustomers);
    if (changed) {
      Storage.set(STORAGE_KEYS.CUSTOMERS, customers);
    }
    const search = $.trim($('#filter-customers-search').val()).toLowerCase();

    let filtered = customers.filter(c => {
      return !search ||
        (c.customerId && c.customerId.toLowerCase().includes(search)) ||
        (c.name && c.name.toLowerCase().includes(search)) ||
        (c.phone && c.phone.includes(search)) ||
        (c.email && c.email.toLowerCase().includes(search));
    });

    const $tbody = $('#customers-tbody');
    $tbody.empty();

    if (filtered.length === 0) {
      $tbody.append(`
        <tr>
          <td colspan="8" class="py-8 text-center text-slate-400">No guests match your search. Click "+ Add Customer" to create record.</td>
        </tr>
      `);
    } else {
      filtered.forEach(c => {
        $tbody.append(`
          <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition-colors" data-id="${escapeHtml(c.id)}" data-db-id="${escapeHtml(c.dbId || '')}">
            <td class="py-2.5 px-3 font-mono whitespace-nowrap">
              <span class="px-2.5 py-1 rounded text-xs font-mono font-bold bg-[#FCA311] text-black inline-block shadow-2xs">${escapeHtml(c.customerId)}</span>
            </td>
            <td class="py-2.5 px-3 font-bold text-slate-900 dark:text-white whitespace-nowrap">${escapeHtml(c.name)}</td>
            <td class="py-2.5 px-3 font-mono text-slate-500 whitespace-nowrap">${escapeHtml(c.phone)}</td>
            <td class="py-2.5 px-3 text-slate-500 whitespace-nowrap">${escapeHtml(c.email || '-')}</td>
            <td class="py-2.5 px-3 text-slate-500 max-w-xs truncate whitespace-nowrap">${escapeHtml(c.address || '-')}</td>
            <td class="py-2.5 px-3 text-center font-bold text-slate-800 dark:text-white whitespace-nowrap">${c.visits || 0}</td>
            <td class="py-2.5 px-3 text-center font-black text-[#14213D] whitespace-nowrap">${formatMoney(c.totalSpend || 0)}</td>
            <td class="py-2.5 px-3 text-center whitespace-nowrap">
              <div class="flex items-center justify-end space-x-1 whitespace-nowrap">
                <!-- View / Eye -->
                <button type="button" class="btn-view-customer-profile p-2 rounded-lg text-slate-500 hover:text-sky-600 hover:bg-sky-50 dark:hover:bg-slate-800 transition-colors cursor-pointer" data-id="${escapeHtml(c.id)}" title="View profile" aria-label="View profile">
                  <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  </svg>
                </button>
                <!-- Edit / Pencil -->
                <button type="button" class="btn-edit-customer p-2 rounded-lg text-slate-500 hover:text-amber-600 hover:bg-amber-50 dark:hover:bg-slate-800 transition-colors cursor-pointer" data-id="${escapeHtml(c.id)}" title="Edit customer details" aria-label="Edit customer details">
                  <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                  </svg>
                </button>
                <!-- Delete / Trash (Red) -->
                <button type="button" class="btn-delete-customer p-2 rounded-lg text-red-500 hover:text-red-700 hover:bg-red-50 dark:hover:bg-red-950/30 transition-colors cursor-pointer" data-id="${escapeHtml(c.id)}" title="Delete customer" aria-label="Delete customer">
                  <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                  </svg>
                </button>
              </div>
            </td>
          </tr>
        `);
      });
    }
  }

  $('#filter-customers-search').on('input', renderCustomersSection);

  // Add Customer Modal
  $('#btn-add-customer-modal').on('click', function () {
    $('#form-customer')[0].reset();
    $('.text-rose-600').addClass('hidden');
    $('#modal-customer-title').text('Add Customer');
    $('#customer-edit-id').val('');
    $('#modal-customer').removeClass('hidden');
    $('#cust-input-name').focus();
  });

  // Customer Edit Modal Handlers
  function openEditCustomerModal(id) {
    if (!id) return;
    const c = (Storage.get(STORAGE_KEYS.CUSTOMERS) || []).find(x => String(x.id) === String(id));
    if (!c) return;
    $('#modal-view-customer').addClass('hidden');
    $('#form-customer')[0].reset();
    $('.text-rose-600').addClass('hidden');
    $('#modal-customer-title').text('Edit Customer');
    $('#customer-edit-id').val(c.id);
    $('#cust-input-name').val(c.name || '');
    $('#cust-input-phone').val(c.phone || '');
    $('#cust-input-email').val(c.email || '');
    $('#cust-input-address').val(c.address || '');
    $('#modal-customer').removeClass('hidden');
    $('#cust-input-name').focus();
  }

  $(document).on('click', '.btn-edit-customer', function () {
    openEditCustomerModal($(this).data('id'));
  });

  let currentViewingCustomerId = null;
  $('#btn-edit-from-profile').on('click', function () {
    openEditCustomerModal(currentViewingCustomerId);
  });

  $('#form-customer').on('submit', function (e) {
    e.preventDefault();
    const editId = $('#customer-edit-id').val();
    const name = $.trim($('#cust-input-name').val());
    const phone = $.trim($('#cust-input-phone').val()).replace(/[^0-9]/g, '').slice(0, 10);
    const email = $.trim($('#cust-input-email').val());
    const addr = $.trim($('#cust-input-address').val());

    let hasError = false;
    if (!name) {
      $('#err-cust-name').removeClass('hidden');
      hasError = true;
    }
    if (!/^\d{10}$/.test(phone)) {
      $('#err-cust-phone').removeClass('hidden');
      hasError = true;
    }
    if (email && !isValidEmail(email)) {
      $('#err-cust-email').removeClass('hidden');
      $('#cust-input-email').addClass('border-rose-500 focus:border-rose-500 ring-1 ring-rose-500').focus();
      showToast('Please enter a valid email address (e.g. customer@example.com)', 'error');
      hasError = true;
    } else {
      $('#err-cust-email').addClass('hidden');
      $('#cust-input-email').removeClass('border-rose-500 focus:border-rose-500 ring-1 ring-rose-500');
    }
    if (hasError) return;

    const $submitBtn = $(this).find('button[type="submit"]');
    $submitBtn.prop('disabled', true);

    const customers = ensureCustomerIds(Storage.get(STORAGE_KEYS.CUSTOMERS)).normalized;
    const existingCust = editId ? customers.find(x => String(x.id) === String(editId)) : null;

    const payload = editId
      ? {
        action: 'update',
        db_id: existingCust && existingCust.dbId ? existingCust.dbId : 0,
        customer_id: (existingCust && existingCust.customerId) || editId,
        name,
        phone,
        email,
        address: addr
      }
      : {
        action: 'create',
        name,
        phone,
        email,
        address: addr
      };

    $.ajax({
      url: getCustomersApiUrl(),
      method: 'POST',
      dataType: 'json',
      data: payload,
      success: function (res) {
        if (!res || !res.success || !res.data) {
          showToast((res && res.message) || 'Failed to save customer.', 'error');
          return;
        }

        const savedCust = mapApiCustomer(res.data);
        const latest = ensureCustomerIds(Storage.get(STORAGE_KEYS.CUSTOMERS)).normalized;
        if (editId) {
          const idx = latest.findIndex(x => String(x.id) === String(editId) || (savedCust.dbId && x.dbId === savedCust.dbId));
          if (idx !== -1) {
            latest[idx] = savedCust;
          } else {
            latest.push(savedCust);
          }
          if (window.AureliaNotifications) {
            window.AureliaNotifications.push({
              title: 'Customer Information Updated',
              description: `Updated guest profile details for ${savedCust.name} (${savedCust.customerId || editId}).`,
              category: 'Customers',
              module: 'Customer Management',
              recordId: savedCust.customerId || editId,
              actionLabel: 'View Customer',
              actionUrl: 'customer.php',
              important: false,
              dedupeKey: `cust-edit-${editId}-${savedCust.phone}-${savedCust.email}`
            });
          }
          showToast(`Guest "${savedCust.name}" updated in MySQL.`, 'success');
        } else {
          latest.push(savedCust);
          if (window.AureliaNotifications) {
            window.AureliaNotifications.push({
              title: 'New Customer Added',
              description: `${savedCust.name} (${savedCust.customerId}) added to Guest Registry.`,
              category: 'Customers',
              module: 'Customer Management',
              recordId: savedCust.customerId,
              actionLabel: 'View Customer',
              actionUrl: 'customer.php',
              important: false,
              dedupeKey: `cust-add-${savedCust.id}`
            });
          }
          showToast(`Guest "${savedCust.name}" added to MySQL registry.`, 'success');
        }

        Storage.set(STORAGE_KEYS.CUSTOMERS, latest);
        $('#modal-customer').addClass('hidden');
        syncCustomerViews();
      },
      error: function (xhr) {
        const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Error saving customer to MySQL.';
        showToast(msg, 'error');
      },
      complete: function () {
        $submitBtn.prop('disabled', false);
      }
    });
  });

  $(document).on('click', '.btn-delete-customer', function () {
    const id = $(this).data('id');
    const customers = ensureCustomerIds(Storage.get(STORAGE_KEYS.CUSTOMERS)).normalized;
    const c = customers.find(x => String(x.id) === String(id));
    if (!c) return;

    openConfirmDeleteModal(`Remove "${c.name}" from guest directory?`, function () {
      $.ajax({
        url: getCustomersApiUrl(),
        method: 'POST',
        dataType: 'json',
        data: {
          action: 'delete',
          db_id: c.dbId || 0,
          customer_id: c.customerId || c.id
        },
        success: function (res) {
          if (!res || !res.success) {
            showToast((res && res.message) || 'Failed to delete customer record.', 'error');
            return;
          }
          const latest = Storage.get(STORAGE_KEYS.CUSTOMERS) || [];
          Storage.set(STORAGE_KEYS.CUSTOMERS, latest.filter(x => String(x.id) !== String(id)));
          if (window.AureliaNotifications) {
            window.AureliaNotifications.push({
              title: 'Customer Record Removed',
              description: `Guest ${c.name} (${c.customerId || c.id}) removed from Guest Registry.`,
              category: 'Customers',
              module: 'Customer Management',
              recordId: c.customerId || c.id,
              actionLabel: 'View Customers',
              actionUrl: 'customer.php',
              important: true,
              dedupeKey: `cust-del-${c.id}`
            });
          }
          showToast('Guest record removed from MySQL.', 'success');
          syncCustomerViews();
        },
        error: function (xhr) {
          const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Error deleting customer from MySQL.';
          showToast(msg, 'error');
        }
      });
    });
  });

  // Customer View Action -> Open Tax Invoice Receipt Modal Directly
  $(document).on('click', '.btn-view-customer-profile', function () {
    const id = $(this).data('id');
    currentViewingCustomerId = id;
    const customers = ensureCustomerIds(Storage.get(STORAGE_KEYS.CUSTOMERS)).normalized;
    const c = customers.find(x => String(x.id) === String(id));
    if (!c) return;

    const bills = Storage.get(STORAGE_KEYS.BILLS, DEFAULT_BILLS);
    const custBills = bills
      .filter(b =>
        (c.phone && b.customerPhone === c.phone) ||
        (b.customerName && c.name && b.customerName.toLowerCase() === c.name.toLowerCase())
      )
      .sort((a, b) => new Date(b.date) - new Date(a.date));

    if (custBills.length > 0) {
      openInvoiceModal(custBills[0]);
      return;
    }

    const totalSpend = Number(c.totalSpend) || 0;
    const subtotal = totalSpend > 0 ? +(totalSpend / 1.05).toFixed(2) : 0;
    const taxAmount = +(totalSpend - subtotal).toFixed(2);
    openInvoiceModal({
      id: 'inv-guest-' + c.id,
      billNumber: 'No Invoice Yet',
      date: new Date().toISOString(),
      customerName: c.name || 'Guest',
      customerPhone: c.phone || '-',
      customerEmail: c.email || '',
      tableRoom: c.address || 'Front Desk Registry',
      paymentMethod: 'Cash',
      subtotal,
      discountAmount: 0,
      taxAmount,
      grandTotal: totalSpend,
      items: []
    });
  });

  // =========================================================================
  // 9. REVENUE ANALYTICS & GLOBAL SEARCH
  // =========================================================================

  let _analyticsApiSeq = 0;

  function getAnalyticsApiUrl() {
    return window.AureliaNotifications
      ? window.AureliaNotifications.resolveUrl('assets/api/analytics(api).php')
      : 'assets/api/analytics(api).php';
  }

  function mapApiAnalyticsReport(resData) {
    const rawItems = Array.isArray(resData && resData.top_items) ? resData.top_items : [];
    return {
      totalTax: Number((resData && resData.total_tax) || 0),
      totalDiscounts: Number((resData && resData.total_discounts) || 0),
      avgBill: Number((resData && resData.avg_bill) || 0),
      netRevenue: Number((resData && resData.net_revenue) || 0),
      grossTotal: Number((resData && resData.gross_total) || 0),
      billCount: parseInt((resData && resData.bill_count) || 0, 10) || 0,
      topItems: rawItems.map(it => ({
        name: String((it && it.name) || ''),
        category: String((it && it.category) || 'Main Course'),
        qty: parseInt((it && it.qty) || 0, 10) || 0,
        revenue: Number((it && it.revenue) || 0)
      }))
    };
  }

  function computeLocalAnalyticsSummary(fromDate, toDate) {
    const bills = Storage.get(STORAGE_KEYS.BILLS) || [];
    let filteredBills = bills;

    if (fromDate && toDate) {
      filteredBills = bills.filter(b => {
        const d = (b.date || '').substring(0, 10);
        return d >= fromDate && d <= toDate;
      });
    }

    const totalTax = filteredBills.reduce((acc, b) => acc + (Number(b.taxAmount) || 0), 0);
    const totalDiscounts = filteredBills.reduce((acc, b) => acc + (Number(b.discountAmount) || 0), 0);
    const grossTotal = filteredBills.reduce((acc, b) => acc + (Number(b.grandTotal) || 0), 0);
    const avgBill = filteredBills.length > 0 ? (grossTotal / filteredBills.length) : 0;
    const netRevenue = Math.max(0, grossTotal - totalTax);

    const itemMap = {};
    filteredBills.forEach(b => {
      (b.items || []).forEach(item => {
        const key = item.name;
        if (!itemMap[key]) {
          itemMap[key] = {
            name: item.name,
            category: item.category || 'Main Course',
            qty: 0,
            revenue: 0
          };
        }
        itemMap[key].qty += (Number(item.qty) || 1);
        itemMap[key].revenue += (Number(item.subtotal) || (Number(item.price || 0) * Number(item.qty || 1)));
      });
    });

    const topItems = Object.values(itemMap).sort((a, b) => b.qty - a.qty).slice(0, 5);
    return { totalTax, totalDiscounts, avgBill, netRevenue, grossTotal, billCount: filteredBills.length, topItems };
  }

  function renderAnalyticsReportData(summary) {
    if (!summary) return;
    if ($('#report-tax-collected').length) {
      animateNumber('#report-tax-collected', summary.totalTax, { duration: 1000, decimals: 2, prefix: '₹' });
    }
    if ($('#report-discounts-given').length) {
      animateNumber('#report-discounts-given', summary.totalDiscounts, { duration: 1000, decimals: 2, prefix: '₹' });
    }
    if ($('#report-avg-bill').length) {
      animateNumber('#report-avg-bill', summary.avgBill, { duration: 1000, decimals: 2, prefix: '₹' });
    }
    if ($('#report-net-revenue').length) {
      animateNumber('#report-net-revenue', summary.netRevenue, { duration: 1100, decimals: 2, prefix: '₹' });
    }

    const $tbody = $('#top-selling-items-tbody');
    if (!$tbody.length) return;
    $tbody.empty();

    const sortedItems = Array.isArray(summary.topItems) ? summary.topItems : [];
    if (sortedItems.length === 0) {
      $tbody.append(`<tr><td colspan="5" class="py-4 text-center text-slate-400">No sales recorded for this period.</td></tr>`);
    } else {
      sortedItems.forEach((it, idx) => {
        $tbody.append(`
          <tr class="bg-white hover:bg-slate-100/90 dark:bg-slate-900 dark:hover:bg-slate-800 transition-all cursor-pointer relative">
            <td class="py-2.5 px-4 text-center text-slate-400 font-bold">${idx + 1}</td>
            <td class="py-2.5 px-4 text-left font-bold text-slate-900 dark:text-white">${escapeHtml(it.name)}</td>
            <td class="py-2.5 px-4 text-left text-slate-500 font-medium">${escapeHtml(it.category)}</td>
            <td class="py-2.5 px-4 text-center font-semibold text-slate-700 dark:text-slate-300">${it.qty}</td>
            <td class="py-2.5 px-4 text-right font-black text-slate-900 dark:text-white">${formatMoney(it.revenue)}</td>
          </tr>
        `);
      });
    }
  }

  function loadAnalyticsFromApi(fromDate, toDate) {
    const seq = ++_analyticsApiSeq;
    return $.ajax({
      url: getAnalyticsApiUrl(),
      method: 'GET',
      dataType: 'json',
      data: {
        from: fromDate || '',
        to: toDate || ''
      },
      success: function (res) {
        if (seq !== _analyticsApiSeq) return;
        if (res && res.success && res.data) {
          const mapped = mapApiAnalyticsReport(res.data);
          window.__aureliaAnalyticsSummary = mapped;
          if ($('#section-analytics').length && !$('#section-analytics').hasClass('hidden')) {
            renderAnalyticsReportData(mapped);
          }
        }
      }
    });
  }

  function renderAnalyticsSection() {
    syncGstRateLabels();
    const fromDate = (_activeAnalyticsRange && _activeAnalyticsRange.from)
      || $('#analytics-date-from').val()
      || $('#input-global-date-from').val()
      || '2026-10-01';
    const toDate = (_activeAnalyticsRange && _activeAnalyticsRange.to)
      || getTodayDateStr();
    $('#analytics-date-to').val(toDate);
    updateReportSummary(fromDate, toDate);
  }

  function updateReportSummary(fromDate, toDate) {
    const summary = computeLocalAnalyticsSummary(fromDate, toDate);
    renderAnalyticsReportData(summary);
    loadAnalyticsFromApi(fromDate, toDate);
  }

  $('#analytics-date-from').on('change', function () {
    $('.analytics-preset-btn').removeClass('active bg-[#14213D] text-white').addClass('text-slate-600 hover:text-slate-900');
    const fromDate = $('#analytics-date-from').val();
    const toDate = getTodayDateStr();
    $('#analytics-date-to').val(toDate);
    if (fromDate) {
      _activeAnalyticsRange = { from: fromDate, to: toDate };
      updateReportSummary(fromDate, toDate);
    }
  });

  $('.analytics-preset-btn').on('click', function () {
    $('.analytics-preset-btn').removeClass('active bg-[#14213D] text-white').addClass('text-slate-600 hover:text-slate-900');
    $(this).addClass('active bg-[#14213D] text-white').removeClass('text-slate-600 hover:text-slate-900');
    const preset = $(this).data('preset');

    const toStr = getTodayDateStr();
    let fromStr = '2026-10-01';

    if (preset === 'today') {
      fromStr = toStr;
    } else if (preset === 'week') {
      const d = new Date();
      d.setDate(d.getDate() - 7);
      const y = d.getFullYear();
      const m = String(d.getMonth() + 1).padStart(2, '0');
      const day = String(d.getDate()).padStart(2, '0');
      fromStr = `${y}-${m}-${day}`;
    } else if (preset === 'month') {
      const d = new Date();
      d.setDate(1);
      const y = d.getFullYear();
      const m = String(d.getMonth() + 1).padStart(2, '0');
      const day = String(d.getDate()).padStart(2, '0');
      fromStr = `${y}-${m}-${day}`;
    } else if (preset === 'year') {
      const d = new Date();
      const y = d.getFullYear();
      fromStr = `${y}-01-01`;
    } else if (preset === 'all') {
      fromStr = '2026-01-01';
    }

    _activeAnalyticsRange = { from: fromStr, to: toStr };
    $('#analytics-date-from, #input-global-date-from').val(fromStr);
    $('#analytics-date-to, #input-global-date-to').val(toStr);
    updateReportSummary(fromStr, toStr);
  });

  // Keyboard Shortcuts: ESC to close modals and flyout dropdowns
  $(document).on('keydown', function (e) {
    if (e.key === 'Escape') {
      $('.fixed:not(#toast-container)').addClass('hidden');
      if (window.AureliaNotifications && typeof window.AureliaNotifications.closeDropdown === 'function') {
        window.AureliaNotifications.closeDropdown();
      }
    }
  });

  // Notification button action -> Toggle YouTube-style Floating Notification Dropdown
  $(document).on('click', '#btn-top-notifications', function (e) {
    e.preventDefault();
    e.stopPropagation();
    if (window.AureliaNotifications && typeof window.AureliaNotifications.toggleDropdown === 'function') {
      window.AureliaNotifications.toggleDropdown();
    }
  });

  // Dropdown close button
  $(document).on('click', '#btn-dropdown-close', function (e) {
    e.preventDefault();
    e.stopPropagation();
    if (window.AureliaNotifications && typeof window.AureliaNotifications.closeDropdown === 'function') {
      window.AureliaNotifications.closeDropdown();
    }
  });

  // Close notification dropdown when clicking outside
  $(document).on('click', function (e) {
    if (!$(e.target).closest('#btn-top-notifications, #menu-item-notifications, #topbar-notifications-dropdown, #topbar-notifications-backdrop, #mobile-user-menu-drawer, #btn-mobile-more').length) {
      if (window.AureliaNotifications && typeof window.AureliaNotifications.closeDropdown === 'function') {
        window.AureliaNotifications.closeDropdown();
      }
    }
    if (!$(e.target).closest('.notif-kebab-container').length) {
      $('.dropdown-kebab-menu').addClass('hidden');
    }
  });

  // Notification Dropdown Item Click -> Mark as read, close dropdown, navigate to target URL
  $(document).on('click', '.dropdown-notif-item', function (e) {
    if ($(e.target).closest('button, a, .dropdown-kebab-menu').length) return;
    const id = $(this).attr('data-id');
    const url = $(this).attr('data-url');
    if (id && window.AureliaNotifications) {
      window.AureliaNotifications.markRead(id, true);
    }
    if (window.AureliaNotifications && typeof window.AureliaNotifications.closeDropdown === 'function') {
      window.AureliaNotifications.closeDropdown();
    }
    if (url && url !== '#' && url !== 'javascript:void(0)') {
      window.location.href = url;
    }
  });

  // Notification Dropdown Top-Left Expand / Collapse Message Toggle
  $(document).on('click', '.btn-notif-expand', function (e) {
    e.preventDefault();
    e.stopPropagation();
    const $btn = $(this);
    const id = $btn.attr('data-id');
    const $item = $btn.closest('.dropdown-notif-item');
    const $msg = $item.find('.notif-msg-text');
    const $icon = $btn.find('.notif-expand-icon');

    const nowExpanded = (window.AureliaNotifications && typeof window.AureliaNotifications.toggleExpand === 'function')
      ? window.AureliaNotifications.toggleExpand(id)
      : $msg.hasClass('line-clamp-2');

    $msg.toggleClass('line-clamp-2', !nowExpanded);
    $icon.toggleClass('rotate-180', nowExpanded);
    $btn.attr('aria-expanded', nowExpanded ? 'true' : 'false');
    const label = nowExpanded ? 'Collapse message' : 'Expand full message';
    $btn.attr('title', label).attr('aria-label', label);
  });

  // Dropdown Item Kebab Menu Toggle
  $(document).on('click', '.btn-dropdown-kebab', function (e) {
    e.preventDefault();
    e.stopPropagation();
    const $container = $(this).closest('.notif-kebab-container');
    const $menu = $container.find('.dropdown-kebab-menu');
    $('.dropdown-kebab-menu').not($menu).addClass('hidden');
    $menu.toggleClass('hidden');
  });

  // Dropdown Item Kebab: Toggle Read/Unread
  $(document).on('click', '.btn-kebab-toggle-read', function (e) {
    e.preventDefault();
    e.stopPropagation();
    const id = $(this).attr('data-id');
    if (!id || !window.AureliaNotifications) return;
    const { items } = window.AureliaNotifications.getAll();
    const target = items.find(n => n.id === id);
    if (target) {
      window.AureliaNotifications.markRead(id, !target.read);
      window.AureliaNotifications.renderDropdownList();
    }
  });

  // Dropdown Item Kebab: Delete Single Notification
  $(document).on('click', '.btn-kebab-delete', function (e) {
    e.preventDefault();
    e.stopPropagation();
    const id = $(this).attr('data-id');
    if (!id || !window.AureliaNotifications) return;
    window.AureliaNotifications.remove(id);
    window.AureliaNotifications.renderDropdownList();
    if (typeof window.showToast === 'function') {
      window.showToast('Notification removed', 'success');
    }
  });

  // Dropdown Time Filter Change (All / Today / Yesterday / This Week / This Month)
  $(document).on('change', '#dropdown-notif-time-filter', function (e) {
    e.stopPropagation();
    if (window.AureliaNotifications && typeof window.AureliaNotifications.renderDropdownList === 'function') {
      window.AureliaNotifications.renderDropdownList();
    }
  });

  // Dropdown Footer: Mark All as Read
  $(document).on('click', '#btn-dropdown-mark-all-read', function (e) {
    e.preventDefault();
    e.stopPropagation();
    if (window.AureliaNotifications) {
      window.AureliaNotifications.markAllRead();
      window.AureliaNotifications.renderDropdownList();
      if (typeof window.showToast === 'function') {
        window.showToast('All notifications marked as read', 'success');
      }
    }
  });

  // Dropdown Footer: Clear All Notifications
  $(document).on('click', '#btn-dropdown-clear-all', function (e) {
    e.preventDefault();
    e.stopPropagation();
    if (window.AureliaNotifications) {
      window.AureliaNotifications.clearAll();
      try {
        localStorage.setItem('aurelia_notif_cleared_by_user', 'true');
      } catch (err) { }
      window.AureliaNotifications.renderDropdownList();
      if (typeof window.showToast === 'function') {
        window.showToast('All notifications cleared', 'success');
      }
    }
  });

  // Live Auto-Refresh Dropdown when background events push notifications
  $(window).on('aurelia:notifications-updated', function () {
    if (window.AureliaNotifications) {
      window.AureliaNotifications.syncBadges();
      const $dd = $('#topbar-notifications-dropdown');
      if ($dd.length && !$dd.hasClass('hidden') && typeof window.AureliaNotifications.renderDropdownList === 'function') {
        window.AureliaNotifications.renderDropdownList();
      }
    }
  });

  // Device ID Badge (Default DEV08, click to copy)
  const defaultDeviceId = localStorage.getItem('aurelia_device_id') || 'DEV08';
  $('#topbar-device-id-text').text(defaultDeviceId);
  $('#topbar-device-id-badge').on('click', function () {
    const devId = $('#topbar-device-id-text').text().trim() || 'DEV08';
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(devId).catch(() => { });
    }
    showToast(`Device ID: ${devId} copied to clipboard`, 'success');
  });

  // =========================================================================
  // USER PROFILE & PHOTO MANAGEMENT CONTROLLER
  // =========================================================================
  let currentPendingAvatar = null;

  function getActiveUserData() {
    let user = (window.Auth && window.Auth.state && window.Auth.state.currentUser) || null;
    if (!user) {
      try {
        const stored = localStorage.getItem('aurelia_auth_user') || sessionStorage.getItem('aurelia_auth_user');
        if (stored) user = JSON.parse(stored);
      } catch (e) { }
    }
    if (!user) {
      user = {
        id: 'usr-guest',
        name: 'Aurelia Staff',
        username: '',
        email: 'staff@aureliahotel.com',
        phone: '+91 98450 11201',
        role: 'Front Desk Supervisor',
        department: 'Front Office',
        empId: 'EMP-2026-01',
        avatar: null
      };
    }
    return user;
  }

  function updateModalAvatarPreview(avatarDataUrl, nameStr) {
    const $img = $('#modal-profile-avatar-img');
    const $text = $('#modal-profile-avatar-text');
    const $removeBtn = $('#btn-remove-photo');

    const initials = (nameStr || 'Aurelia Staff')
      .split(' ')
      .filter(Boolean)
      .map(p => p[0])
      .slice(0, 2)
      .join('')
      .toUpperCase() || 'AU';

    if (avatarDataUrl) {
      $img.attr('src', avatarDataUrl).removeClass('hidden');
      $text.addClass('hidden');
      $removeBtn.removeClass('opacity-50 cursor-not-allowed').removeAttr('disabled');
    } else {
      $img.attr('src', '').addClass('hidden');
      $text.text(initials).removeClass('hidden');
      $removeBtn.addClass('opacity-50 cursor-not-allowed').attr('disabled', 'disabled');
    }
  }

  function updateTopbarAvatarUI(user) {
    if (!user) user = getActiveUserData();

    const displayName = (user && user.name ? String(user.name).trim() : '') || 'Aurelia Staff';
    const userRole = (user && user.role ? String(user.role).trim() : '') || 'Front Desk Supervisor';
    const userEmail = (user && user.email ? String(user.email).trim() : '');
    const userUsername = (user && user.username ? String(user.username).trim().replace(/^@+/, '') : '');
    const initials = displayName
      .split(' ')
      .filter(Boolean)
      .map(p => p[0])
      .slice(0, 2)
      .join('')
      .toUpperCase() || 'AU';

    const applyAvatarSlot = ($img, $text) => {
      if (user && user.avatar && $img.length) {
        $img
          .off('error.avatarFallback')
          .on('error.avatarFallback', function () {
            $(this).attr('src', '').addClass('hidden');
            $text.text(initials).removeClass('hidden');
          })
          .attr('src', user.avatar)
          .removeClass('hidden');
        $text.addClass('hidden');
      } else {
        $img.off('error.avatarFallback').attr('src', '').addClass('hidden');
        $text.text(initials).removeClass('hidden');
      }
    };

    applyAvatarSlot($('#topbar-user-avatar-img'), $('#topbar-user-avatar-text'));
    applyAvatarSlot($('#mobile-drawer-user-avatar-img'), $('#mobile-drawer-user-avatar-text'));

    $('#mobile-drawer-user-name').text(displayName);
    $('#mobile-drawer-user-role').text(`${userRole} • Profile & Account`);

    const summary = [displayName, userRole, userUsername ? '@' + userUsername : '', userEmail].filter(Boolean).join(' • ');
    $('#user-profile-capsule')
      .attr('data-instant-tooltip', `${summary} (Click for Profile)`)
      .removeAttr('title');

    // Update greeting consistently across all pages
    const firstName = displayName.split(' ')[0] || 'Guest';
    $('#topbar-welcome-title').text(`Welcome back, ${firstName}!`);
  }

  function ensureUserProfileModal() {
    if ($('#modal-user-profile').length > 0) return;
    $('body').append(`
      <div id="modal-user-profile"
        class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4">
        <div
          class="Aurelia-card max-w-lg w-full p-6 sm:p-7 space-y-4 shadow-2xl max-h-[92vh] flex flex-col rounded-3xl border border-slate-100 dark:border-slate-800">
          <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 dark:border-slate-800 flex-shrink-0">
            <div class="flex items-center space-x-3">
              <div class="w-10 h-10 min-w-10 min-h-10 rounded-full flex-shrink-0 aspect-square bg-gradient-to-tr from-[#14213D] to-[#FCA311] flex items-center justify-center text-white shadow-md">
                <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                </svg>
              </div>
              <div>
                <div class="flex items-center space-x-2">
                  <h3 class="text-base font-bold text-slate-900 dark:text-white">User Profile & Account</h3>
                </div>
                <p class="text-xs text-slate-400">View and update your personal credentials, contact info, and profile photo</p>
              </div>
            </div>
            <button type="button" class="btn-close-modal w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 hover:text-slate-800 dark:text-slate-300 dark:hover:text-white flex items-center justify-center transition-colors text-sm font-semibold" title="Close">✕</button>
          </div>
          <div class="p-4 rounded-2xl bg-slate-50/80 dark:bg-slate-800/40 border border-slate-100 dark:border-slate-800/60 flex flex-col sm:flex-row items-center gap-4 flex-shrink-0">
            <div class="relative group flex-shrink-0">
              <div id="modal-profile-avatar-preview" class="w-20 h-20 sm:w-22 sm:h-22 rounded-full bg-[#14213D] text-[#FCA311] font-extrabold text-2xl flex items-center justify-center shadow-md ring-4 ring-[#FCA311]/25 overflow-hidden relative">
                <span id="modal-profile-avatar-text">AU</span>
                <img id="modal-profile-avatar-img" src="" alt="Profile Photo" referrerpolicy="no-referrer" class="w-full h-full object-cover hidden">
              </div>
              <button type="button" id="btn-trigger-avatar-file" class="absolute bottom-0 right-0 w-7 h-7 rounded-full bg-[#FCA311] text-[#14213D] flex items-center justify-center shadow-md hover:scale-110 transition-transform cursor-pointer" title="Upload photo">
                <svg class="w-3.5 h-3.5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z" />
                </svg>
              </button>
            </div>
            <div class="flex-1 text-center sm:text-left space-y-1.5 min-w-0">
              <div>
                <h4 class="text-xs font-bold text-slate-900 dark:text-slate-100">Profile Photo</h4>
                <p class="text-[11px] text-slate-400">Upload your staff photo for receipts, kitchen orders, and staff directory</p>
              </div>
              <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 pt-0.5">
                <input type="file" id="input-profile-avatar-file" accept="image/png, image/jpeg, image/jpg, image/webp" class="hidden">
                <button type="button" id="btn-upload-photo" class="px-3 py-1.5 rounded-xl bg-[#14213D] hover:bg-[#1f325d] text-[#FCA311] text-[11px] font-bold flex items-center space-x-1.5 transition-all shadow-xs cursor-pointer">
                  <span>Upload Photo</span>
                </button>
                <button type="button" id="btn-remove-photo" class="px-3 py-1.5 rounded-xl bg-slate-200/80 hover:bg-rose-100 text-slate-600 hover:text-rose-600 dark:bg-slate-700 dark:text-slate-300 text-[11px] font-semibold flex items-center space-x-1.5 transition-all cursor-pointer">
                  <span>Remove Photo</span>
                </button>
              </div>
            </div>
          </div>
          <form id="form-user-profile" class="space-y-3.5 overflow-y-auto flex-1 pr-1">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
              <div>
                <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Full Name *</label>
                <input type="text" id="input-profile-name" required class="Aurelia-input w-full text-xs font-semibold py-2 px-3">
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Email Address *</label>
                <input type="email" id="input-profile-email" required class="Aurelia-input w-full text-xs py-2 px-3">
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Phone Number</label>
                <input type="tel" id="input-profile-phone" inputmode="numeric" pattern="[0-9]*" data-numeric-only="digits" data-max-digits="10" maxlength="10" placeholder="e.g. 9845011201" class="Aurelia-input w-full text-xs py-2 px-3">
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Employee ID</label>
                <input type="text" id="input-profile-empid" class="Aurelia-input w-full text-xs py-2 px-3 bg-slate-100/70 dark:bg-slate-800/60 text-slate-500 cursor-not-allowed font-mono" value="EMP-2026-01" readonly>
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Role / Designation</label>
                <select id="select-profile-role" class="Aurelia-input w-full text-xs font-medium py-2 px-3">
                  <option value="Front Desk Supervisor">Front Desk Supervisor</option>
                  <option value="Hotel Operations Manager">Hotel Operations Manager</option>
                  <option value="Executive Chef / F&B Manager">Executive Chef / F&B Manager</option>
                  <option value="Night Auditor & Cashier">Night Auditor & Cashier</option>
                  <option value="General Manager">General Manager</option>
                  <option value="Guest Relations Executive">Guest Relations Executive</option>
                </select>
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Department</label>
                <select id="select-profile-dept" class="Aurelia-input w-full text-xs font-medium py-2 px-3">
                  <option value="Front Office">Front Office</option>
                  <option value="Food & Beverage">Food & Beverage</option>
                  <option value="Accounts & Billing">Accounts & Billing</option>
                  <option value="Housekeeping & Operations">Housekeeping & Operations</option>
                  <option value="Executive Administration">Executive Administration</option>
                </select>
              </div>
            </div>
            <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between flex-shrink-0">
              <button type="button" id="btn-profile-signout" class="text-xs text-rose-600 hover:text-rose-700 dark:text-rose-400 font-semibold flex items-center space-x-1.5 px-2.5 py-1.5 rounded-lg hover:bg-rose-50 dark:hover:bg-rose-950/40 transition-colors cursor-pointer">
                <span>Sign Out</span>
              </button>
              <div class="flex items-center space-x-2">
                <button type="button" class="btn-close-modal btn-Aurelia-secondary text-xs py-2 px-4">Cancel</button>
                <button type="submit" id="btn-save-profile" class="btn-Aurelia-primary text-xs py-2 px-5 flex items-center space-x-1.5 shadow-md">
                  <span>Save Changes</span>
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    `);
  }

  function openUserProfileModal() {
    ensureUserProfileModal();
    const $modal = $('#modal-user-profile');
    // Ensure modal is always a direct child of document.body so no parent container can hide or clip it
    if ($modal.length && document.body && $modal[0].parentElement !== document.body) {
      $modal.appendTo('body');
    }
    const user = getActiveUserData();

    $('#input-profile-name').val(user.name || 'Aurelia Staff');
    $('#input-profile-email').val(user.email || '');
    const cleanUserPhone = String(user.phone || '').replace(/[^0-9]/g, '');
    $('#input-profile-phone').val(cleanUserPhone || '9845011201');
    $('#input-profile-empid').val(user.empId || 'EMP-2026-01');

    if (user.role) {
      const $roleSel = $('#select-profile-role');
      if ($roleSel.find(`option[value="${user.role.replace(/"/g, '\\"')}"]`).length === 0) {
        $roleSel.append($('<option>', { value: user.role, text: user.role }));
      }
      $roleSel.val(user.role);
    }
    if (user.department) {
      $('#select-profile-dept').val(user.department);
    }

    currentPendingAvatar = user.avatar || null;
    $('#input-profile-avatar-file').val('');
    updateModalAvatarPreview(currentPendingAvatar, user.name);

    $modal.removeClass('hidden');
  }

  window.updateTopbarAvatarUI = updateTopbarAvatarUI;
  window.openUserProfileModal = openUserProfileModal;
  window.renderDashboard = renderDashboard;

  // Open modal when topbar profile button or avatar is clicked
  $(document).on('click', '#user-profile-capsule, #topbar-user-avatar', function (e) {
    if (this.id === 'topbar-user-avatar' && $(this).closest('#user-profile-capsule').length) {
      return;
    }
    e.preventDefault();
    e.stopPropagation();
    openUserProfileModal();
  });

  // Close injected/existing user profile modal via Close buttons or backdrop
  $(document).on('click', '#modal-user-profile .btn-close-modal', function () {
    $('#modal-user-profile').addClass('hidden');
  });
  $(document).on('click', '#modal-user-profile', function (e) {
    if (e.target && e.target.id === 'modal-user-profile') {
      $('#modal-user-profile').addClass('hidden');
    }
  });

  // Trigger file selection
  $(document).on('click', '#btn-upload-photo, #btn-trigger-avatar-file', function (e) {
    e.preventDefault();
    e.stopPropagation();
    $('#input-profile-avatar-file').trigger('click');
  });

  // Handle image file selection
  $(document).on('change', '#input-profile-avatar-file', function (e) {
    const file = this.files && this.files[0];
    if (!file) return;

    if (!file.type.match(/^image\//i)) {
      showToast('Please select a valid image file (JPG, PNG, or WebP).', 'warning');
      return;
    }

    if (file.size > 4 * 1024 * 1024) {
      showToast('Image file size must be less than 4MB.', 'warning');
      return;
    }

    const reader = new FileReader();
    reader.onload = function (event) {
      currentPendingAvatar = event.target.result;
      updateModalAvatarPreview(currentPendingAvatar, $('#input-profile-name').val());
      showToast('Photo loaded preview! Click "Save Changes" to apply.', 'info');
    };
    reader.onerror = function () {
      showToast('Could not read image file. Please try another image.', 'error');
    };
    reader.readAsDataURL(file);
  });

  // Remove photo
  $(document).on('click', '#btn-remove-photo', function (e) {
    e.preventDefault();
    currentPendingAvatar = null;
    $('#input-profile-avatar-file').val('');
    updateModalAvatarPreview(null, $('#input-profile-name').val());
    showToast('Profile photo removed. User initials will be displayed.', 'success');
  });

  // Update initials live if name changes without custom photo
  $(document).on('input', '#input-profile-name', function () {
    if (!currentPendingAvatar) {
      updateModalAvatarPreview(null, $(this).val());
    }
  });

  // Quick Sign Out directly from profile popup
  $(document).on('click', '#btn-profile-signout', function (e) {
    e.preventDefault();
    $('#modal-user-profile').addClass('hidden');
    if (window.Auth && typeof window.Auth.showLogoutConfirmation === 'function') {
      window.Auth.showLogoutConfirmation();
    }
  });

  // Save Profile Form
  $(document).on('submit', '#form-user-profile', function (e) {
    e.preventDefault();

    const nameVal = $('#input-profile-name').val().trim();
    const emailVal = $('#input-profile-email').val().trim();
    const phoneVal = $('#input-profile-phone').val().replace(/[^0-9]/g, '').slice(0, 10).trim();
    const empIdVal = $('#input-profile-empid').val().trim() || 'EMP-2026-01';
    const roleVal = $('#select-profile-role').val();
    const deptVal = $('#select-profile-dept').val();

    if (!nameVal) {
      showToast('Please enter your full name.', 'warning');
      $('#input-profile-name').focus();
      return;
    }
    if (phoneVal && !/^\d{10}$/.test(phoneVal)) {
      showToast('Phone number must be 10 digits.', 'warning');
      $('#input-profile-phone').focus();
      return;
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(emailVal)) {
      showToast('Please enter a valid email address.', 'warning');
      $('#input-profile-email').focus();
      return;
    }

    const applyProfileChanges = () => {
      const existingUser = getActiveUserData();
      const updatedUser = {
        ...existingUser,
        name: nameVal,
        email: emailVal,
        phone: phoneVal,
        empId: empIdVal,
        role: roleVal,
        department: deptVal,
        avatar: currentPendingAvatar
      };

      // 1. Update session/local storage
      try {
        localStorage.setItem('aurelia_auth_user', JSON.stringify(updatedUser));
        sessionStorage.setItem('aurelia_auth_user', JSON.stringify(updatedUser));
      } catch (err) {
        console.warn('Storage quota error:', err);
      }

      // 2. Update local registered users list
      try {
        const localUsersStr = localStorage.getItem('aurelia_local_users');
        if (localUsersStr) {
          const localUsers = JSON.parse(localUsersStr);
          const idx = localUsers.findIndex(u =>
            (u.email && u.email.toLowerCase() === (existingUser.email || '').toLowerCase()) ||
            u.id === existingUser.id
          );
          if (idx >= 0) {
            localUsers[idx] = { ...localUsers[idx], ...updatedUser };
          } else {
            localUsers.push(updatedUser);
          }
          localStorage.setItem('aurelia_local_users', JSON.stringify(localUsers));
        }
      } catch (e) { }

      // 3. Update staffDirectory roster if present on window
      if (Array.isArray(window.staffDirectory)) {
        const staffIdx = window.staffDirectory.findIndex(s => s.id === empIdVal || s.name === existingUser.name);
        if (staffIdx >= 0) {
          window.staffDirectory[staffIdx].name = nameVal;
          window.staffDirectory[staffIdx].role = roleVal;
          window.staffDirectory[staffIdx].department = deptVal;
          window.staffDirectory[staffIdx].phone = phoneVal;
          window.staffDirectory[staffIdx].email = emailVal;
          if (typeof window.renderStaffDirectoryModal === 'function') {
            window.renderStaffDirectoryModal();
          }
        }
      }

      // 4. Update window.Auth state if active
      if (window.Auth) {
        if (window.Auth.state) {
          window.Auth.state.currentUser = updatedUser;
        }
        if (typeof window.Auth.syncUserProfile === 'function') {
          window.Auth.syncUserProfile(updatedUser);
        }
      }

      // 5. Update topbar avatar & profile capsule display immediately
      updateTopbarAvatarUI(updatedUser);
      if ($('#section-dashboard').length > 0 && typeof renderDashboard === 'function') {
        renderDashboard();
      }

      // 6. Close modal & show SweetAlert Saved!
      if (window.AureliaNotifications) {
        window.AureliaNotifications.push({
          title: 'Profile Information Updated',
          description: `Profile settings updated for ${updatedUser.name || 'Staff Member'} (${updatedUser.role || 'Staff'}).`,
          category: 'System',
          module: 'User Profile',
          recordId: updatedUser.empId || updatedUser.id || 'PROFILE',
          actionLabel: 'View Dashboard',
          actionUrl: 'index.php#dashboard',
          important: false,
          dedupeKey: `profile-save-${updatedUser.name}-${updatedUser.email}`
        });
      }
      $('#modal-user-profile').addClass('hidden');
      if (typeof Swal !== 'undefined') {
        Swal.fire({
          position: "center",
          icon: "success",
          title: "Your work has been saved",
          showConfirmButton: false,
          timer: 1500
        });
      } else {
        showToast('Profile and photo updated successfully!', 'success');
      }
    };

    if (typeof Swal !== 'undefined') {
      Swal.fire({
        title: "Do you want to save the changes?",
        showDenyButton: true,
        showCancelButton: true,
        confirmButtonText: "Save",
        denyButtonText: `Don't save`
      }).then((result) => {
        /* Read more about isConfirmed, isDenied below */
        if (result.isConfirmed) {
          applyProfileChanges();
        } else if (result.isDenied) {
          $('#modal-user-profile').addClass('hidden');
          currentPendingAvatar = null;
          Swal.fire({
            position: "center",
            icon: "info",
            title: "Changes are not saved",
            showConfirmButton: false,
            timer: 1500
          });
        }
      });
    } else {
      applyProfileChanges();
    }
  });

  // =========================================================================
  // 10. HR DOCUMENT TEMPLATES STANDALONE PAGE CONTROLLER
  // =========================================================================
  let HR_TEMPLATES = [];

  function getHrDocsApiUrl() {
    return window.AureliaNotifications
      ? window.AureliaNotifications.resolveUrl('assets/api/hr-document.php')
      : 'assets/api/hr-document.php';
  }

  function normalizeHrDocFormat(fmt) {
    return String(fmt || '').trim().toUpperCase() === 'DOCX' ? 'DOCX' : 'PDF';
  }

  function loadhrdocumentsFromApi() {
    $.ajax({
      url: getHrDocsApiUrl(),
      method: 'GET',
      dataType: 'json',
      success: function (res) {
        if (res && res.success && Array.isArray(res.data)) {
          HR_TEMPLATES = res.data.map(r => ({
            id: Number(r.id),
            docCode: r.doc_code || '',
            empId: r.emp_code || '',
            empName: r.emp_name || '',
            avatar: r.avatar || null,
            initials: r.initials || '',
            department: r.department || '',
            deptCode: r.dept_code || '',
            format: normalizeHrDocFormat(r.format),
            isVerified: r.is_verified,
            title: r.title || 'Official Document',
            body: r.body || '',
            filePath: r.file_path || ''
          }));
        }
        renderHrDocumentsSection();
      },
      error: function () {
        renderHrDocumentsSection();
      }
    });
  }

  let currentHrDocCategory = 'all';

  function renderHrDocumentsSection() {
    const activeStaffList = Storage.get(STORAGE_KEYS.STAFF, DEFAULT_STAFF) || DEFAULT_STAFF;
    $('#hr-active-roster-stat').text(`${activeStaffList.length} Staff`);

    const $tbody = $('#hr-templates-tbody');
    if (!$tbody.length) return;

    if ($('#select-hr-doc-category').length) {
      currentHrDocCategory = $('#select-hr-doc-category').val() || 'all';
    }

    const isHrDocTemplatePage = window.location.pathname.includes('hr-document-template');
    const isHrEmployeeListPage = window.location.pathname.includes('hr-employee-list');
    const isSubdir = window.location.pathname.includes('/human-resources') || window.location.pathname.includes('/department') || window.location.pathname.includes('/billing-management');
    const assetPrefix = isSubdir ? '../assets/' : 'assets/';

    const filtered = HR_TEMPLATES.filter(tpl => {
      if (!currentHrDocCategory || currentHrDocCategory === 'all') return true;
      const dept = (tpl.department || '').trim().toLowerCase();
      const cat = currentHrDocCategory.trim().toLowerCase();
      return dept === cat;
    });

    if (filtered.length === 0) {
      $tbody.empty();
      $('#hr-templates-empty').removeClass('hidden');
      $('#hr-templates-count-label').text(`Showing 0 of ${HR_TEMPLATES.length} records`);
      return;
    }

    $('#hr-templates-empty').addClass('hidden');

    let displayList = filtered;
    if (isHrDocTemplatePage) {
      if (currentHrDocCategory === 'all') {
        displayList = filtered.slice(0, 4);
        $('#hr-templates-count-label').text(`Showing top ${displayList.length} of ${HR_TEMPLATES.length} records`);
        $('#hr-templates-see-more-wrap').removeClass('hidden');
      } else {
        displayList = filtered;
        $('#hr-templates-count-label').text(`Showing ${displayList.length} of ${HR_TEMPLATES.length} records for ${currentHrDocCategory}`);
        $('#hr-templates-see-more-wrap').addClass('hidden');
      }
    } else {
      // On hr-employee-list (extended page) or standalone: show ALL filtered records
      displayList = filtered;
      if (currentHrDocCategory === 'all') {
        $('#hr-templates-count-label').text(`Showing all ${displayList.length} records`);
      } else {
        $('#hr-templates-count-label').text(`Showing ${displayList.length} of ${HR_TEMPLATES.length} records for ${currentHrDocCategory}`);
      }
      $('#hr-templates-see-more-wrap').addClass('hidden');
    }

    let html = '';
    displayList.forEach(tpl => {
      const vStr = String(tpl.isVerified === undefined || tpl.isVerified === null ? '' : tpl.isVerified).toLowerCase().trim();
      let verifyBadge = '';
      if (vStr === '1' || vStr === 'true' || vStr === 'verified') {
        verifyBadge = '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#15803d] text-white shadow-2xs">Verified</span>';
      } else if (vStr === '2' || vStr === 'rejected' || vStr === 'reject') {
        verifyBadge = '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#b91c1c] text-white shadow-2xs">Rejected</span>';
      } else {
        verifyBadge = '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#d97706] text-white shadow-2xs">Pending</span>';
      }

      // Profile Picture
      const femaleNames = [
        'tanvi', 'priya', 'priyanka', 'ananya', 'neha', 'sunita', 'meenakshi',
        'aarti', 'pooja', 'deepa', 'simran', 'shanti', 'lakshmi', 'rekha',
        'geeta', 'mary', 'savita', 'kavita', 'shreya', 'trisha', 'adaline', 'elena', 'sophia', 'shraoshi'
      ];
      const isFemale = femaleNames.some(fn => (tpl.empName || '').toLowerCase().includes(fn));
      const defaultAvatarFile = isFemale ? 'avatar-female.png' : 'avatar-male.png';

      let avatarPath = tpl.avatar;
      if (!avatarPath || (typeof avatarPath === 'string' && avatarPath.includes('badge-fo-sample'))) {
        avatarPath = 'img/' + defaultAvatarFile;
      }
      if (typeof avatarPath === 'string' && avatarPath.startsWith('employees/')) {
        avatarPath = avatarPath.replace('employees/', 'img/');
      }
      if (typeof avatarPath === 'string' && avatarPath.startsWith('images/')) {
        avatarPath = avatarPath.replace(/^images\//, 'img/');
      }
      const imgSrc = (avatarPath.startsWith('data:') || avatarPath.startsWith('http'))
        ? avatarPath
        : (assetPrefix + avatarPath);

      const avatarHtml = `
        <img src="${imgSrc}" alt="${escapeHtml(tpl.empName)}"
          class="w-9 h-9 rounded-xl object-cover object-top shadow-xs border border-white/60 dark:border-slate-700 flex-shrink-0"
          onerror="this.onerror=null; this.src='${assetPrefix}img/${defaultAvatarFile}';">
      `;

      html += `
        <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/50 transition-colors group" data-id="${escapeHtml(tpl.id)}">
          <td class="py-3.5 px-4 whitespace-nowrap">
            <span class="px-2.5 py-1 rounded text-xs font-mono font-bold bg-[#14213D] text-[#FCA311] inline-block shadow-xs tracking-wider">
              ${tpl.empId}
            </span>
          </td>
          <td class="py-3.5 px-4 whitespace-nowrap">
            <div class="flex items-center space-x-3">
              ${avatarHtml}
              <div class="min-w-0">
                <div class="font-bold text-slate-900 dark:text-white text-xs truncate">${escapeHtml(tpl.empName)}</div>
              </div>
            </div>
          </td>
          <td class="py-3.5 px-4 whitespace-nowrap">
            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-sky-50 dark:bg-sky-950/40 text-sky-700 dark:text-sky-300 border border-sky-200/60 dark:border-sky-800/60 inline-block">
              ${escapeHtml(tpl.department)}
            </span>
          </td>
          <td class="py-3.5 px-4 whitespace-nowrap">
            <span class="px-2.5 py-0.5 rounded font-mono font-bold text-[11px] bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700 inline-flex items-center space-x-1">
              <svg class="w-3.5 h-3.5 stroke-current text-[#FCA311]" fill="none" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
              <span>${escapeHtml(normalizeHrDocFormat(tpl.format))}</span>
            </span>
          </td>
          <td class="py-3.5 px-4 whitespace-nowrap">
            ${verifyBadge}
          </td>
          <td class="py-3.5 px-4 text-center whitespace-nowrap">
            <div class="flex items-center justify-end space-x-1">
              <!-- View / Eye -->
              <button type="button" class="btn-preview-hr-doc p-2 rounded-lg text-slate-500 hover:text-sky-600 hover:bg-sky-50 dark:hover:bg-slate-800 transition-colors cursor-pointer" title="View Document" data-id="${tpl.id}">
                <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
              </button>
              <!-- Edit / Pencil -->
              <button type="button" class="btn-edit-hr-doc p-2 rounded-lg text-slate-500 hover:text-amber-600 hover:bg-amber-50 dark:hover:bg-slate-800 transition-colors cursor-pointer" title="Edit Record" data-id="${tpl.id}">
                <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
              </button>
              <!-- Delete / Trash (Red) -->
              <button type="button" class="btn-delete-hr-doc p-2 rounded-lg text-red-500 hover:text-red-700 hover:bg-red-50 dark:hover:bg-red-950/30 transition-colors cursor-pointer" title="Delete Record" data-id="${tpl.id}">
                <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                </svg>
              </button>
            </div>
          </td>
        </tr>
      `;
    });
    $tbody.html(html);
  }

  // Department Dropdown Filter
  $(document).on('change', '#select-hr-doc-category', function () {
    currentHrDocCategory = $(this).val() || 'all';
    renderHrDocumentsSection();
  });

  $(document).on('click', '.hr-doc-filter-btn', function () {
    $('.hr-doc-filter-btn').removeClass('active bg-[#14213D] text-white shadow-xs').addClass('text-slate-600 dark:text-slate-400 hover:text-slate-900');
    $(this).addClass('active bg-[#14213D] text-white shadow-xs').removeClass('text-slate-600 dark:text-slate-400 hover:text-slate-900');
    currentHrDocCategory = $(this).data('category') || 'all';
    if ($('#select-hr-doc-category').length) {
      $('#select-hr-doc-category').val(currentHrDocCategory);
    }
    renderHrDocumentsSection();
  });

  // Action: Preview Document (Eye Icon)
  $(document).on('click', '.btn-preview-hr-doc', function () {
    const id = Number($(this).data('id'));
    const tpl = HR_TEMPLATES.find(t => t.id === id);
    if (!tpl) return;

    window.currentPreviewHrDoc = tpl;
    $('#preview-doc-title').text(`${tpl.empName} - ${tpl.title || 'Official Document'}`);
    const vStr = String(tpl.isVerified === undefined || tpl.isVerified === null ? '' : tpl.isVerified).toLowerCase().trim();
    const statusLabel = (vStr === '1' || vStr === 'true' || vStr === 'verified') ? 'Verified' : ((vStr === '2' || vStr === 'rejected' || vStr === 'reject') ? 'Rejected' : 'Pending');
    $('#preview-doc-meta').text(`${tpl.department} • ID: ${tpl.empId} • Format: ${tpl.format} • ${statusLabel}`);
    $('#preview-doc-ref').text(`REF: AUR/26/${tpl.empId}`);

    if (tpl.filePath) {
      const fileUrl = window.AureliaNotifications
        ? window.AureliaNotifications.resolveUrl(tpl.filePath)
        : ('../' + tpl.filePath);
      if (normalizeHrDocFormat(tpl.format) === 'PDF') {
        $('#preview-doc-body').html(`
          <div class="space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2 bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5">
              <div class="min-w-0">
                <p class="font-bold text-slate-900 truncate">${escapeHtml(tpl.empName)}</p>
                <p class="text-[11px] text-slate-500 truncate">${escapeHtml(tpl.title || 'Uploaded PDF Template')}</p>
              </div>
              <a href="${escapeHtml(fileUrl)}" target="_blank" rel="noopener" class="px-3 py-1 rounded-lg bg-[#14213D] text-[#FCA311] text-[11px] font-bold hover:opacity-90 whitespace-nowrap">
                Open Full PDF ↗
              </a>
            </div>
            <iframe src="${escapeHtml(fileUrl)}" class="w-full h-[420px] rounded-xl border border-slate-200 bg-slate-100" title="${escapeHtml(tpl.empName)}"></iframe>
          </div>
        `);
      } else {
        $('#preview-doc-body').html(`
          <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1 min-w-0">
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 uppercase">DOCX Template</span>
              <p class="text-sm font-bold text-slate-900 truncate">${escapeHtml(tpl.empName)}</p>
              <p class="text-xs text-slate-500 truncate">File: ${escapeHtml(tpl.title || 'template.docx')}</p>
              <p class="text-[11px] text-slate-400">Word (.docx) files cannot be rendered inline by browsers. Click Download to open it in Microsoft Word or Google Docs.</p>
            </div>
            <a href="${escapeHtml(fileUrl)}" download="${escapeHtml(tpl.title || tpl.empName + '.docx')}" class="btn-Aurelia-primary text-xs py-2 px-4 whitespace-nowrap inline-flex items-center space-x-1.5 flex-shrink-0">
              <span>Download DOCX</span>
            </a>
          </div>
        `);
      }
    } else {
      $('#preview-doc-body').html(tpl.body || `<div class="space-y-4"><p class="font-bold text-slate-800">HR Name: ${escapeHtml(tpl.empName)}</p><p>Department: ${escapeHtml(tpl.department)} (HR ID: ${escapeHtml(tpl.empId)})</p><p class="text-xs text-slate-500">Document verified: ${tpl.isVerified ? 'Yes' : 'Pending Review'}</p></div>`);
    }

    $('#modal-preview-hr-doc').removeClass('hidden');
  });

  // Action: Edit HR Record (Pencil Icon)
  $(document).on('click', '.btn-edit-hr-doc', function () {
    const id = Number($(this).data('id'));
    const tpl = HR_TEMPLATES.find(t => t.id === id);
    if (!tpl) return;

    const newName = prompt('Update HR Name:', tpl.empName);
    if (newName === null) return;
    const trimmed = $.trim(newName);
    if (!trimmed) {
      showToast('HR name cannot be empty.', 'error');
      return;
    }

    $.ajax({
      url: getHrDocsApiUrl(),
      method: 'POST',
      dataType: 'json',
      data: { action: 'update', id: id, emp_name: trimmed },
      success: function (res) {
        if (res && res.success) {
          loadhrdocumentsFromApi();
          showToast(`Updated HR record for ${tpl.empId}`, 'success');
        } else {
          showToast((res && res.message) || 'Failed to update HR record.', 'error');
        }
      },
      error: function (xhr) {
        const msg = xhr && xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Error updating HR document.';
        showToast(msg, 'error');
      }
    });
  });

  // Action: Delete HR Record (Trash Icon)
  $(document).on('click', '.btn-delete-hr-doc', function () {
    const id = Number($(this).data('id'));
    const idx = HR_TEMPLATES.findIndex(t => t.id === id);
    if (idx === -1) return;

    const item = HR_TEMPLATES[idx];
    if (confirm(`Are you sure you want to delete HR record ${item.empName} (${item.empId})?`)) {
      $.ajax({
        url: getHrDocsApiUrl(),
        method: 'POST',
        dataType: 'json',
        data: { action: 'delete', id: id },
        success: function (res) {
          if (res && res.success) {
            loadhrdocumentsFromApi();
            showToast(`Record ${item.empId} deleted successfully.`, 'success');
          } else {
            showToast((res && res.message) || 'Failed to delete record.', 'error');
          }
        },
        error: function () {
          showToast('Error deleting HR document.', 'error');
        }
      });
    }
  });

  // Action: Print and Download are handled directly by printHrDocumentDirectly() in template to prevent duplicate triggers

  // Redirect to HR Employee Lists page when clicking 'See More'
  $(document).on('click', '#btn-see-more-hr-docs', function (e) {
    e.preventDefault();
    const targetUrl = window.AureliaNotifications ? window.AureliaNotifications.resolveUrl('human-resources/hr-employee-list.php') : 'human-resources/hr-employee-list.php';
    window.location.href = targetUrl;
  });

  // Handle Profile Picture / Logo Upload in Add Document Form (+ sign container)
  let selectedAvatarDataUrl = null;

  $(document).on('change', '#hr-doc-input-avatar', function (e) {
    const file = e.target.files && e.target.files[0];
    if (!file) return;

    if (!file.type.startsWith('image/')) {
      showToast('Please select a valid image file (PNG, JPG, JPEG).', 'error');
      return;
    }

    const reader = new FileReader();
    reader.onload = function (evt) {
      selectedAvatarDataUrl = evt.target.result;
      $('#hr-avatar-preview-box').html(`
        <img src="${selectedAvatarDataUrl}" alt="Avatar Preview" class="w-5 h-5 object-cover rounded-md shadow-xs border border-amber-300" />
      `);
      showToast('Profile image attached!', 'success');
    };
    reader.readAsDataURL(file);
  });

  function isAllowedHrDocFile(file) {
    if (!file || !file.name) return false;
    return /\.(pdf|docx)$/i.test(String(file.name).trim());
  }

  $(document).on('change', '#hr-doc-input-file', function () {
    const file = this.files && this.files[0];
    if (!file) return;
    if (!isAllowedHrDocFile(file)) {
      showToast('Only PDF and DOCX files are allowed.', 'error');
      $(this).val('');
    }
  });

  // Top-right "+ Upload Template" button: open device file picker and upload PDF/DOCX immediately
  $(document).on('click', '#btn-create-custom-template', function (e) {
    e.preventDefault();
    const $picker = $('#hr-device-template-file-input');
    if (!$picker.length) return;
    $picker.val('');
    $picker[0].click();
  });

  $(document).on('change', '#hr-device-template-file-input', function () {
    const file = this.files && this.files[0];
    const inputEl = this;
    if (!file) return;

    if (!isAllowedHrDocFile(file)) {
      showToast('Only PDF and DOCX template files are allowed.', 'error');
      $(inputEl).val('');
      return;
    }

    const $btn = $('#btn-create-custom-template');
    const origHtml = $btn.html();
    $btn.prop('disabled', true).html(`
      <svg class="w-4 h-4 animate-spin stroke-current" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
      </svg>
      <span>Uploading...</span>
    `);

    const formData = new FormData();
    formData.append('action', 'upload_template');
    formData.append('template_file', file);

    $.ajax({
      url: getHrDocsApiUrl(),
      method: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      dataType: 'json',
      success: function (res) {
        if (res && res.success) {
          currentHrDocCategory = 'all';
          if ($('#select-hr-doc-category').length) {
            $('#select-hr-doc-category').val('all');
          }
          loadhrdocumentsFromApi();
          const uploadedName = (res.data && res.data.emp_name) ? res.data.emp_name : file.name;
          const uploadedCode = (res.data && res.data.emp_code) ? ` (${res.data.emp_code})` : '';
          showToast(`Template "${uploadedName}"${uploadedCode} uploaded successfully!`, 'success');
        } else {
          showToast((res && res.message) || 'Failed to upload template.', 'error');
        }
      },
      error: function (xhr) {
        const msg = xhr && xhr.responseJSON && xhr.responseJSON.message
          ? xhr.responseJSON.message
          : 'Error uploading template from device.';
        showToast(msg, 'error');
      },
      complete: function () {
        $(inputEl).val('');
        $btn.prop('disabled', false).html(origHtml);
      }
    });
  });

  // Form Submit: Upload & Add Employee Record
  $(document).on('submit', '#form-upload-hr-doc', function (e) {
    e.preventDefault();
    const empName = $.trim($('#hr-doc-input-title').val());
    const dept = $('#hr-doc-input-dept').val();
    const deptCode = $('#hr-doc-input-dept option:selected').data('code') || (dept ? dept.substring(0, 2).toUpperCase() : 'FD');
    const isVerifiedVal = $('#hr-doc-input-verify').val() || 'Verified';

    const fileInput = $('#hr-doc-input-file')[0];
    const selectedFile = (fileInput && fileInput.files && fileInput.files[0]) ? fileInput.files[0] : null;
    if (!selectedFile) {
      showToast('Please select a PDF or DOCX document file.', 'error');
      return;
    }
    if (!isAllowedHrDocFile(selectedFile)) {
      showToast('Only PDF and DOCX files are allowed.', 'error');
      $('#hr-doc-input-file').val('');
      return;
    }

    const fileName = selectedFile.name;
    const extMatch = fileName.match(/\.([a-zA-Z0-9]+)$/);
    const fileFormat = extMatch ? extMatch[1].toUpperCase() : 'PDF';

    if (!empName || !dept) {
      showToast('Please enter HR name and select department.', 'error');
      return;
    }

    const formEl = this;
    $.ajax({
      url: getHrDocsApiUrl(),
      method: 'POST',
      dataType: 'json',
      data: {
        action: 'create',
        emp_name: empName,
        department: dept,
        dept_code: deptCode,
        format: fileFormat,
        is_verified: isVerifiedVal,
        title: `${dept} Official Document`,
        body: `<div class="space-y-4"><p class="font-bold text-slate-900">${escapeHtml(empName)}</p><p>Department: ${escapeHtml(dept)}</p><p class="text-xs text-slate-500">Uploaded File: ${escapeHtml(fileName)}</p></div>`,
        avatar: selectedAvatarDataUrl || ''
      },
      success: function (res) {
        if (res && res.success) {
          loadhrdocumentsFromApi();
          const newHrId = (res.data && res.data.emp_code) ? ` (${res.data.emp_code})` : '';
          showToast(`HR ${empName}${newHrId} added successfully!`, 'success');
          formEl.reset();
          selectedAvatarDataUrl = null;
          $('#hr-avatar-preview-box').html(`
            <svg class="w-4 h-4 stroke-current stroke-[2.2] transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
          `);
        } else {
          showToast((res && res.message) || 'Failed to save HR document.', 'error');
        }
      },
      error: function (xhr) {
        const msg = xhr && xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Error saving HR document to server.';
        showToast(msg, 'error');
      }
    });
  });

  // 11. EMPLOYEES STANDALONE PAGE CONTROLLER
  // =========================================================================
  let currentStaffPageFilter = 'all';
  function loadStaffFromApi() {
    const apiUrl = window.AureliaNotifications
      ? window.AureliaNotifications.resolveUrl('assets/api/hr.php')
      : 'assets/api/hr.php';
    $.ajax({
      url: apiUrl,
      method: 'GET',
      dataType: 'json',
      success: function (res) {
        if (res && res.success && Array.isArray(res.data)) {
          const list = res.data.map(r => ({
            dbId: parseInt(r.id, 10) || 0,
            id: r.emp_code || String(r.id || ''),
            name: r.name || '',
            role: r.role || '',
            department: r.department || '',
            station: r.station || '',
            shift: r.shift || '',
            status: r.status || 'On Duty',
            leaveReason: r.leave_reason || null,
            phone: r.phone || '',
            email: r.email || ''
          }));
          Storage.set(STORAGE_KEYS.STAFF, list);
        }
        renderEmployeesSection();
      },
      error: function () {
        renderEmployeesSection();
      }
    });
  }
  function renderEmployeesSection() {
    const staffList = Storage.get(STORAGE_KEYS.STAFF, DEFAULT_STAFF) || DEFAULT_STAFF;
    const totalCount = staffList.length;
    const onDutyCount = staffList.filter(s => s.status === 'On Duty').length;
    const onLeaveCount = staffList.filter(s => s.status === 'On Leave').length;
    const activeDepts = new Set(staffList.map(s => s.department).filter(Boolean)).size;
    const dutyPct = totalCount > 0 ? ((onDutyCount / totalCount) * 100).toFixed(1) : '0.0';
    const leavePct = totalCount > 0 ? ((onLeaveCount / totalCount) * 100).toFixed(1) : '0.0';

    $('#page-staff-stat-total').text(`${totalCount} Staff`);
    $('#page-staff-stat-depts').text(`${activeDepts} ${activeDepts === 1 ? 'Department' : 'Departments'}`);
    $('#page-staff-stat-onduty').text(`${onDutyCount} Staff`);
    $('#page-staff-stat-dutyrate').text(`${dutyPct}% Duty Rate`);
    $('#page-staff-stat-leave').text(`${onLeaveCount} Staff`);
    $('#page-staff-stat-leaverate').text(`${leavePct}% Approved Leave`);
    $('#page-staff-btn-all-count').text('All');

    $('#select-page-staff-dept option').each(function () {
      const val = $(this).val();
      if (val === 'all') {
        $(this).text('All Departments');
      } else {
        $(this).text(String(val || ''));
      }
    });

    const search = $.trim($('#input-page-staff-search').val()).toLowerCase();
    const deptFilter = $('#select-page-staff-dept').val() || 'all';

    const filtered = staffList.filter(s => {
      const matchStatus = (currentStaffPageFilter === 'all') ||
        (currentStaffPageFilter === 'onduty' && s.status === 'On Duty') ||
        (currentStaffPageFilter === 'leave' && s.status === 'On Leave');

      const matchDept = (deptFilter === 'all') || (s.department === deptFilter);

      const sName = (s.name || '').toLowerCase();
      const sRole = (s.role || '').toLowerCase();
      const sDept = (s.department || '').toLowerCase();
      const sId = (s.id || '').toLowerCase();

      const matchSearch = !search || sName.includes(search) || sRole.includes(search) || sDept.includes(search) || sId.includes(search);
      return matchStatus && matchDept && matchSearch;
    });

    const $tbody = $('#page-staff-tbody');
    $tbody.empty();

    if (filtered.length === 0) {
      $('#page-staff-empty').removeClass('hidden');
    } else {
      $('#page-staff-empty').addClass('hidden');
      filtered.forEach((s, idx) => {
        const isSubdir = window.location.pathname.includes('/human-resources/') ||
          window.location.pathname.includes('/department/') ||
          window.location.pathname.includes('/billing-management/');
        const pfx = isSubdir ? '../assets/img/' : 'assets/img/';
        const femaleNames = [
          'tanvi', 'priya', 'priyanka', 'ananya', 'neha', 'sunita', 'meenakshi',
          'aarti', 'pooja', 'deepa', 'simran', 'shanti', 'lakshmi', 'rekha',
          'geeta', 'mary', 'savita', 'kavita', 'shreya', 'trisha', 'adaline', 'elena', 'sophia', 'shraoshi'
        ];
        const isFemale = femaleNames.some(fn => (s.name || '').toLowerCase().includes(fn));
        const avatarSrc = pfx + (isFemale ? 'avatar-female.png' : 'avatar-male.png');

        const avatarHtml = `<img src="${avatarSrc}" alt="${escapeHtml(s.name)}" class="w-8 h-8 md:w-9 md:h-9 rounded-xl object-cover shadow-xs border border-white/60 dark:border-slate-700 flex-shrink-0">`;
        const isOnDuty = s.status === 'On Duty';
        const rowBg = idx % 2 === 0 ? 'bg-white' : 'bg-slate-100/80 dark:bg-slate-800/60';

        $tbody.append(`
          <tr class="${rowBg} hover:bg-slate-100 hover:shadow-md dark:hover:bg-slate-800 transition-all cursor-pointer relative" data-id="${escapeHtml(s.id)}" data-db-id="${escapeHtml(s.dbId || '')}">
            <td class="py-2.5 px-2.5 sm:py-3.5 sm:px-4 whitespace-nowrap">
              <span class="px-2 py-0.5 md:px-2.5 md:py-1 rounded text-xs md:text-sm font-mono font-bold bg-[#FCA311] text-black inline-block shadow-2xs">${escapeHtml(s.id)}</span>
            </td>
            <td class="py-2.5 px-2.5 sm:py-3.5 sm:px-4 whitespace-nowrap">
              <div class="flex items-center space-x-2.5 md:space-x-3">
                ${avatarHtml}
                <div>
                  <div class="font-bold text-slate-900 dark:text-white text-xs md:text-sm">${escapeHtml(s.name)}</div>
                  <div class="text-[10px] md:text-xs text-slate-400">${escapeHtml(s.station || s.role)}</div>
                </div>
              </div>
            </td>
            <td class="py-2.5 px-2.5 sm:py-3.5 sm:px-4 whitespace-nowrap">
              <div class="font-semibold text-slate-800 dark:text-slate-200 text-xs md:text-sm">${escapeHtml(s.role)}</div>
              <div class="text-[10px] md:text-xs text-slate-400">${escapeHtml(s.department)}</div>
            </td>
            <td class="py-2.5 px-2.5 sm:py-3.5 sm:px-4 font-medium text-slate-600 dark:text-slate-300 text-xs md:text-sm whitespace-nowrap">
              ${escapeHtml(s.station)}
            </td>
            <td class="py-2.5 px-2.5 sm:py-3.5 sm:px-4 font-mono text-xs md:text-sm text-slate-500 dark:text-slate-400 whitespace-nowrap">
              ${escapeHtml(s.shift)}
            </td>
            <td class="py-2.5 px-2.5 sm:py-3.5 sm:px-4 text-center whitespace-nowrap">
              <span class="inline-flex items-center px-2 py-0.5 md:px-2.5 md:py-0.5 rounded-full text-[10px] md:text-xs font-semibold ${isOnDuty ? 'bg-[#15803d] text-white' : 'bg-[#b91c1c] text-white'} shadow-2xs">
                ${escapeHtml(s.status)}
              </span>
            </td>
            <td class="py-2.5 px-2.5 sm:py-3.5 sm:px-4 text-slate-500 font-mono text-xs md:text-sm whitespace-nowrap">
              ${escapeHtml(s.phone)}
            </td>
          </tr>
        `);
      });
    }

    $('#page-staff-count-label').text(`Showing ${filtered.length} of ${staffList.length} staff members`);
  }

  // Filter Buttons for Employees page
  $(document).on('click', '.btn-staff-filter', function () {
    $('.btn-staff-filter').removeClass('active bg-[#14213D] text-white').addClass('text-slate-600 dark:text-slate-400 hover:text-slate-900');
    $(this).addClass('active bg-[#14213D] text-white').removeClass('text-slate-600 dark:text-slate-400 hover:text-slate-900');
    currentStaffPageFilter = $(this).data('filter') || 'all';
    renderEmployeesSection();
  });

  $('#select-page-staff-dept').on('change', function () {
    renderEmployeesSection();
  });

  $('#input-page-staff-search').on('input', function () {
    renderEmployeesSection();
  });

  $(document).on('click', '#btn-page-add-employee, .btn-page-add-employee-trigger', function (e) {
    e.preventDefault();
    window.location.hash = 'add-employee';
    switchSection('add-employee');
  });

  // =========================================================================
  // 12. ADD EMPLOYEE STANDALONE PAGE CONTROLLER
  // =========================================================================
  function renderAddEmployeeSection() {
    const staffList = Storage.get(STORAGE_KEYS.STAFF, DEFAULT_STAFF) || DEFAULT_STAFF;
    const nextNum = staffList.length + 1;
    const nextId = 'AUR-EMP-2026-' + String(nextNum).padStart(3, '0');
    $('#add-emp-id').val(nextId);
    $('#preview-emp-id-display').text(nextId);

    function syncEmpPreview() {
      const name = $.trim($('#add-emp-name').val()) || 'Ananya Sen';
      const role = $.trim($('#add-emp-role').val()) || 'Guest Relations Executive';
      const dept = $('#add-emp-dept').val() || 'Front Office';
      const status = $('#add-emp-status').val() || 'On Duty';
      const shift = $('#add-emp-shift').val() || '07:00 - 15:30 (Morning)';

      const initials = name.split(' ').filter(Boolean).map(n => n[0]).join('').substring(0, 2).toUpperCase() || 'AS';
      $('#preview-emp-avatar').text(initials);
      $('#preview-emp-name-display').text(name);
      $('#preview-emp-role-display').text(role);
      $('#preview-emp-dept-display').text(`${dept} • ${status}`);
      $('#preview-emp-shift-display').text(shift.split(' ')[0]);
    }

    $('#add-emp-name, #add-emp-role, #add-emp-dept, #add-emp-status, #add-emp-shift').off('input change').on('input change', syncEmpPreview);
    syncEmpPreview();
  }

  function handleAddEmployeeSubmit() {
    const name = $.trim($('#add-emp-name').val());
    const role = $.trim($('#add-emp-role').val());
    const dept = $('#add-emp-dept').val();
    const station = $.trim($('#add-emp-station').val());
    const shift = $('#add-emp-shift').val();
    const phone = $.trim($('#add-emp-phone').val()).replace(/[^0-9]/g, '').slice(0, 10);
    const emerPhone = $.trim($('#add-emp-emer-phone').val()).replace(/[^0-9]/g, '').slice(0, 10);
    const rawSalary = $.trim($('#add-emp-salary').val());
    const email = $.trim($('#add-emp-email').val());
    const status = $('#add-emp-status').val() || 'On Duty';
    const id = $('#add-emp-id').val() || ('AUR-EMP-2026-' + Date.now().toString().slice(-3));

    if (!name) {
      showToast('Please enter employee legal name', 'warning');
      $('#add-emp-name').focus();
      return;
    }
    if (phone && !/^\d{10}$/.test(phone)) {
      showToast('Employee phone number must be 10 digits.', 'warning');
      $('#add-emp-phone').focus();
      return;
    }
    if (emerPhone && !/^\d{10}$/.test(emerPhone)) {
      showToast('Emergency phone number must be 10 digits.', 'warning');
      $('#add-emp-emer-phone').focus();
      return;
    }
    if (rawSalary && !/^\d+(\.\d{1,2})?$/.test(rawSalary)) {
      showToast('Salary amount must have at most 2 decimal places.', 'warning');
      $('#add-emp-salary').focus();
      return;
    }
    if (!role) {
      showToast('Please enter designation / role', 'warning');
      $('#add-emp-role').focus();
      return;
    }
    if (!station) {
      showToast('Please specify assigned station or duty desk', 'warning');
      $('#add-emp-station').focus();
      return;
    }

    const apiUrl = window.AureliaNotifications
      ? window.AureliaNotifications.resolveUrl('assets/api/hr.php')
      : 'assets/api/hr.php';

    $.ajax({
      url: apiUrl,
      method: 'POST',
      dataType: 'json',
      data: {
        emp_code: id,
        name: name,
        role: role,
        department: dept,
        station: station,
        shift: shift.split(' ')[0] + ' ' + (shift.split(' ')[1] || '-') + ' ' + (shift.split(' ')[2] || ''),
        status: status,
        phone: phone,
        email: email
      },
      success: function (res) {
        if (res && res.success) {
          if (window.AureliaNotifications) {
            window.AureliaNotifications.push({
              title: 'New Staff Member Onboarded',
              description: `${name} (${id}) joined ${dept} as ${role}.`,
              category: 'System',
              module: 'Human Resources',
              recordId: id,
              actionLabel: 'View Staff',
              actionUrl: 'human-resources/employee-list.php',
              important: false,
              dedupeKey: `staff-add-${id}`
            });
          }
          animateStaffMetrics();
          showToast(`Staff member ${name} saved to MySQL!`, 'success');
          if ($('#form-standalone-add-employee').length > 0) {
            $('#form-standalone-add-employee')[0].reset();
          }
          setTimeout(() => { window.location.href = 'employee-list.php'; }, 400);
        } else {
          showToast((res && res.message) || 'Failed to save staff.', 'error');
        }
      },
      error: function (xhr) {
        const msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Server error while saving staff.';
        showToast(msg, 'error');
      }
    });
  }

  $('#btn-submit-add-emp, #btn-submit-add-emp-top, .btn-submit-add-emp-trigger').on('click', function (e) {
    e.preventDefault();
    handleAddEmployeeSubmit();
  });

  $('.btn-back-to-employees').on('click', function (e) {
    e.preventDefault();
    if ($('#section-employees').length > 0) {
      window.location.hash = 'employees';
      switchSection('employees');
    } else {
      window.location.href = 'employee-list.php';
    }
  });

  $(document).on('click', '#btn-page-add-employee, .btn-page-add-employee-trigger', function (e) {
    e.preventDefault();
    if ($('#section-add-employee').length > 0) {
      window.location.hash = 'add-employee';
      switchSection('add-employee');
    } else {
      window.location.href = 'add-employee.php';
    }
  });

  // =========================================================================
  // 13. HOLIDAY LIST STANDALONE PAGE CONTROLLER
  // =========================================================================
  let HOTEL_HOLIDAYS_2026 = [
    { date: '26 Jan 2026', day: 'Monday', name: 'Republic Day', type: 'gazetted', typeLabel: 'Gazetted Holiday', policy: 'Mandatory operational double-time pay or compensatory day off', status: 'Observed' },
    { date: '17 Mar 2026', day: 'Tuesday', name: 'Maha Shivratri', type: 'floating', typeLabel: 'Floating Holiday', policy: 'Departmental roster rotation; floating leave option', status: 'Observed' },
    { date: '25 Mar 2026', day: 'Wednesday', name: 'Holi (Festival of Colors)', type: 'gazetted', typeLabel: 'Gazetted Holiday', policy: 'Banquet & F&B active roster; shift bonus + comp off', status: 'Observed' },
    { date: '03 Apr 2026', day: 'Friday', name: 'Good Friday', type: 'gazetted', typeLabel: 'Gazetted Holiday', policy: 'Normal hospitality shift timings; holiday rate applicable', status: 'Observed' },
    { date: '11 Apr 2026', day: 'Saturday', name: 'Eid-ul-Fitr', type: 'gazetted', typeLabel: 'Gazetted Holiday', policy: 'Kitchen & banquet high coverage; compensatory credit', status: 'Observed' },
    { date: '01 May 2026', day: 'Friday', name: 'International Labor Day', type: 'gazetted', typeLabel: 'Gazetted Holiday', policy: 'Statutory hospitality holiday pay for all active roster staff', status: 'Observed' },
    { date: '17 Jun 2026', day: 'Wednesday', name: 'Bakrid / Eid al-Adha', type: 'floating', typeLabel: 'Floating Holiday', policy: 'Roster coverage swap allowed with 72h manager signoff', status: 'Observed' },
    { date: '15 Aug 2026', day: 'Saturday', name: 'Independence Day', type: 'gazetted', typeLabel: 'Gazetted Holiday', policy: 'Flag hoisting ceremony at 09:00; double daily shift credit', status: 'Observed' },
    { date: '04 Sep 2026', day: 'Friday', name: 'Janmashtami', type: 'floating', typeLabel: 'Floating Holiday', policy: 'Floating leave option upon prior supervisor approval', status: 'Observed' },
    { date: '02 Oct 2026', day: 'Friday', name: 'Mahatma Gandhi Jayanti', type: 'gazetted', typeLabel: 'Gazetted Holiday', policy: 'Dry day observed across hotel bars; room service normal', status: 'Observed' },
    { date: '20 Oct 2026', day: 'Tuesday', name: 'Dussehra (Vijayadashami)', type: 'gazetted', typeLabel: 'Gazetted Holiday', policy: 'High dining volume; full operational staffing bonus', status: 'Observed' },
    { date: '08 Nov 2026', day: 'Sunday', name: 'Diwali (Deepavali)', type: 'gazetted', typeLabel: 'Gazetted Holiday', policy: 'Festive hamper bonus + 2x compensatory shift allowance', status: 'Observed' },
    { date: '24 Nov 2026', day: 'Tuesday', name: 'Guru Nanak Jayanti', type: 'floating', typeLabel: 'Floating Holiday', policy: 'Floating leave selection; minimum desk skeleton crew', status: 'Observed' },
    { date: '25 Dec 2026', day: 'Friday', name: 'Christmas Day', type: 'gazetted', typeLabel: 'Gazetted Holiday', policy: 'Gala Dinner peak operational schedule; festive holiday bonus', status: 'Upcoming' }
  ];

  // Dynamically sync holiday Observed / Upcoming status & countdown against today's date
  function parseHolidayDateLocal(str) {
    const parsed = new Date(str);
    return isNaN(parsed.getTime()) ? null : new Date(parsed.getFullYear(), parsed.getMonth(), parsed.getDate());
  }
  function syncDynamicHolidayDates() {
    const now = new Date();
    const todayStart = new Date(now.getFullYear(), now.getMonth(), now.getDate());
    let nextHoliday = null;
    HOTEL_HOLIDAYS_2026.forEach(h => {
      const hd = parseHolidayDateLocal(h.date);
      if (!hd) return;
      const diffDays = Math.round((hd.getTime() - todayStart.getTime()) / 86400000);
      h.daysRemaining = diffDays;
      h.status = diffDays >= 0 ? 'Upcoming' : 'Observed';
      if (diffDays >= 0 && (!nextHoliday || diffDays < nextHoliday.daysRemaining)) {
        nextHoliday = h;
      }
    });
    if (nextHoliday) {
      const shortParts = nextHoliday.date.split(' ');
      const shortDate = shortParts.length >= 2 ? `${shortParts[0]} ${shortParts[1]}` : nextHoliday.date;
      const shortName = nextHoliday.name.split('(')[0].trim();
      $('#holiday-next-name').text(`${shortName} (${shortDate})`);
      $('#holiday-next-remaining').text(
        nextHoliday.daysRemaining === 0 ? 'Today' : `${nextHoliday.daysRemaining} Day${nextHoliday.daysRemaining === 1 ? '' : 's'} Remaining`
      );
    } else {
      $('#holiday-next-name').text('All 2026 Observed');
      $('#holiday-next-remaining').text('Year Complete');
    }
  }

  // Load persisted deleted holidays if any
  (function syncPersistedHolidays() {
    try {
      const removed = JSON.parse(localStorage.getItem('aurelia_deleted_holidays_2026') || '[]');
      if (Array.isArray(removed) && removed.length) {
        for (let i = HOTEL_HOLIDAYS_2026.length - 1; i >= 0; i--) {
          const key = HOTEL_HOLIDAYS_2026[i].name + '|' + HOTEL_HOLIDAYS_2026[i].date;
          if (removed.includes(HOTEL_HOLIDAYS_2026[i].name) || removed.includes(key)) {
            HOTEL_HOLIDAYS_2026.splice(i, 1);
          }
        }
      }
    } catch (e) { }
  })();

  let currentHolidayFilter = 'all';

  function getFilteredHolidays() {
    const search = $.trim($('#input-holiday-search').val()).toLowerCase();
    return HOTEL_HOLIDAYS_2026.filter(h => {
      const matchType = (currentHolidayFilter === 'all') || (h.type === currentHolidayFilter);
      const matchSearch = !search ||
        h.name.toLowerCase().includes(search) ||
        h.date.toLowerCase().includes(search) ||
        h.day.toLowerCase().includes(search) ||
        h.policy.toLowerCase().includes(search);
      return matchType && matchSearch;
    });
  }
  function loadHolidaysFromApi() {
    const apiUrl = window.AureliaNotifications
      ? window.AureliaNotifications.resolveUrl('assets/api/holidays.php')
      : 'assets/api/holidays.php';

    $.ajax({
      url: apiUrl,
      method: 'GET',
      dataType: 'json',
      success: function (res) {
        if (res && res.success && Array.isArray(res.data)) {
          HOTEL_HOLIDAYS_2026 = res.data.map(row => {
            const d = new Date((row.holiday_date || '') + 'T00:00:00');
            const dateStr = isNaN(d.getTime()) ? (row.holiday_date || '') : d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
            const dayStr = isNaN(d.getTime()) ? '' : d.toLocaleDateString('en-US', { weekday: 'long' });
            const isFloat = String(row.type || '').toLowerCase().includes('float');
            return {
              id: parseInt(row.id, 10) || 0,
              date: dateStr,
              day: dayStr,
              name: row.name || '',
              type: isFloat ? 'floating' : 'gazetted',
              typeLabel: row.type || (isFloat ? 'Floating Holiday' : 'Gazetted Holiday'),
              policy: row.description || '',
              status: 'Upcoming'
            };
          });
        }
        renderHolidaysSection();
      },
      error: function () {
        renderHolidaysSection();
      }
    });
  }

  $(document).on('submit', '#form-add-holiday', function (e) {
    e.preventDefault();
    const $form = $(this);
    const apiUrl = window.AureliaNotifications
      ? window.AureliaNotifications.resolveUrl('assets/api/holidays.php')
      : 'assets/api/holidays.php';

    $.ajax({
      url: apiUrl,
      method: 'POST',
      data: $form.serialize(),
      dataType: 'json',
      success: function (res) {
        if (res && res.success) {
          $form[0].reset();
          showToast('Holiday saved to MySQL!', 'success');
          loadHolidaysFromApi();
        } else {
          showToast((res && res.message) || 'Failed to save holiday.', 'error');
        }
      },
      error: function (xhr) {
        const msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Server error while saving holiday.';
        showToast(msg, 'error');
      }
    });
  });
  function renderHolidaysSection() {
    syncDynamicHolidayDates();
    const filtered = getFilteredHolidays();

    const $tbody = $('#page-holiday-tbody');
    $tbody.empty();

    if (filtered.length === 0) {
      $('#page-holiday-empty').removeClass('hidden');
    } else {
      $('#page-holiday-empty').addClass('hidden');
      filtered.forEach(h => {
        const isGazetted = h.type === 'gazetted';
        const isUpcoming = h.status === 'Upcoming';
        const countdownLabel = h.daysRemaining === 0 ? '● Today' : `● In ${h.daysRemaining} Days`;

        $tbody.append(`
          <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition-colors" data-id="${escapeHtml(h.id || '')}" data-db-id="${escapeHtml(h.id || '')}" data-name="${escapeHtml(h.name)}" data-date="${escapeHtml(h.date)}">
            <td class="py-3 px-4 font-mono font-bold text-slate-800 dark:text-slate-200">
              ${escapeHtml(h.date)}
            </td>
            <td class="py-3 px-4">
              <div class="font-bold text-slate-900 dark:text-white">${escapeHtml(h.name)}</div>
            </td>
            <td class="py-3 px-4 font-medium text-slate-600 dark:text-slate-300">
              ${escapeHtml(h.day)}
            </td>
            <td class="py-3 px-4">
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold ${isGazetted
            ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 border border-emerald-200/50'
            : 'bg-sky-50 dark:bg-sky-950/40 text-sky-700 dark:text-sky-400 border border-sky-200/50'
          }">
                ${escapeHtml(h.typeLabel)}
              </span>
            </td>
            <td class="py-3 px-4 text-slate-600 dark:text-slate-400 text-xs">
              ${escapeHtml(h.policy)}
            </td>
            <td class="py-3 px-4 text-center">
              <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold ${isUpcoming
            ? 'bg-amber-100 text-amber-800 dark:bg-amber-950/50 dark:text-amber-400'
            : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400'
          }">
                ${isUpcoming ? countdownLabel : 'Observed'}
              </span>
            </td>
          </tr>
        `);
      });
    }

    $('#page-holiday-count-label').text(`Showing ${filtered.length} of ${HOTEL_HOLIDAYS_2026.length} holidays`);
  }


  function buildHolidaySchedulePrintHtml() {
    const filtered = getFilteredHolidays();
    const listToPrint = filtered.length > 0 ? filtered : HOTEL_HOLIDAYS_2026;
    const totalHolidays = listToPrint.length;
    const gazettedCount = listToPrint.filter(h => h.type === 'gazetted').length;
    const floatingCount = listToPrint.filter(h => h.type === 'floating').length;
    const searchVal = $.trim($('#input-holiday-search').val());
    const filterLabel = currentHolidayFilter === 'gazetted'
      ? 'Gazetted Holidays'
      : (currentHolidayFilter === 'floating' ? 'Floating / Optional Holidays' : 'All Official Holidays');
    const activeUser = typeof getActiveUserData === 'function' ? getActiveUserData() : null;
    const printedBy = (activeUser && activeUser.name) ? activeUser.name : 'HR Administration';
    const printedOn = new Date().toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });

    const rowsHtml = listToPrint.map((h, idx) => {
      const isGazetted = h.type === 'gazetted';
      const isUpcoming = h.status === 'Upcoming';
      const classBg = isGazetted ? '#ecfdf5' : '#f0f9ff';
      const classColor = isGazetted ? '#047857' : '#0369a1';
      const classBorder = isGazetted ? '#a7f3d0' : '#bae6fd';
      const statusBg = isUpcoming ? '#fef3c7' : '#f1f5f9';
      const statusColor = isUpcoming ? '#92400e' : '#475569';
      const statusBorder = isUpcoming ? '#fcd34d' : '#cbd5e1';
      const rowBg = idx % 2 === 1 ? '#f8fafc' : '#ffffff';

      return `
        <tr style="background:${rowBg};">
          <td style="padding:7px 8px;border:1px solid #cbd5e1;font-family:'Courier New',monospace;font-weight:700;font-size:11px;color:#0f172a;white-space:nowrap;">${escapeHtml(h.date)}</td>
          <td style="padding:7px 8px;border:1px solid #cbd5e1;font-weight:700;font-size:11px;color:#0f172a;">${escapeHtml(h.name)}</td>
          <td style="padding:7px 8px;border:1px solid #cbd5e1;font-size:11px;color:#334155;white-space:nowrap;">${escapeHtml(h.day)}</td>
          <td style="padding:7px 8px;border:1px solid #cbd5e1;white-space:nowrap;">
            <span style="display:inline-block;padding:2px 8px;border-radius:999px;font-size:10px;font-weight:700;background:${classBg};color:${classColor};border:1px solid ${classBorder};">${escapeHtml(h.typeLabel)}</span>
          </td>
          <td style="padding:7px 8px;border:1px solid #cbd5e1;font-size:11px;color:#334155;line-height:1.35;">${escapeHtml(h.policy)}</td>
          <td style="padding:7px 8px;border:1px solid #cbd5e1;text-align:center;white-space:nowrap;">
            <span style="display:inline-block;padding:2px 8px;border-radius:999px;font-size:10px;font-weight:700;background:${statusBg};color:${statusColor};border:1px solid ${statusBorder};">${isUpcoming ? '● In 8 Days' : 'Observed'}</span>
          </td>
        </tr>
      `;
    }).join('');

    return `
      <div id="holiday-print-sheet" style="font-family:'Plus Jakarta Sans','Inter',Arial,sans-serif;color:#0f172a;background:#ffffff;width:100%;box-sizing:border-box;">
        <div style="display:flex;justify-content:space-between;align-items:flex-end;border-bottom:2px solid #14213D;padding-bottom:10px;margin-bottom:12px;">
          <div>
            <div style="font-size:20px;font-weight:900;letter-spacing:4px;color:#14213D;line-height:1;">AURELIA</div>
            <div style="width:44px;height:2.5px;background:#FCA311;margin:5px 0;"></div>
            <div style="font-size:10px;font-weight:700;letter-spacing:1.6px;color:#475569;text-transform:uppercase;">Hotel &amp; Restaurant • Human Resources</div>
          </div>
          <div style="text-align:right;">
            <div style="font-size:15px;font-weight:800;color:#14213D;">Hotel Holiday &amp; Observance Calendar 2026</div>
            <div style="font-size:10px;color:#475569;margin-top:2px;">Official Holiday Schedule &amp; Compensatory Leave Policy</div>
          </div>
        </div>

        <table style="width:100%;border-collapse:collapse;margin-bottom:10px;font-size:10.5px;background:#f8fafc;border:1px solid #cbd5e1;">
          <tr>
            <td style="padding:6px 10px;border-right:1px solid #cbd5e1;"><strong>View:</strong> ${escapeHtml(filterLabel)}${searchVal ? ` (Search: "${escapeHtml(searchVal)}")` : ''}</td>
            <td style="padding:6px 10px;border-right:1px solid #cbd5e1;"><strong>Total:</strong> ${totalHolidays} Days</td>
            <td style="padding:6px 10px;border-right:1px solid #cbd5e1;"><strong>Gazetted:</strong> ${gazettedCount} &nbsp;|&nbsp; <strong>Floating:</strong> ${floatingCount}</td>
            <td style="padding:6px 10px;text-align:right;"><strong>Printed:</strong> ${escapeHtml(printedOn)} (${escapeHtml(printedBy)})</td>
          </tr>
        </table>

        <table style="width:100%;border-collapse:collapse;table-layout:auto;">
          <thead>
            <tr style="background:#14213D;color:#ffffff;text-align:left;">
              <th style="padding:8px;border:1px solid #14213D;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.04em;text-align:left;white-space:nowrap;">Date</th>
              <th style="padding:8px;border:1px solid #14213D;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.04em;text-align:left;">Holiday / Festival</th>
              <th style="padding:8px;border:1px solid #14213D;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.04em;text-align:left;">Day</th>
              <th style="padding:8px;border:1px solid #14213D;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.04em;text-align:left;white-space:nowrap;">Classification</th>
              <th style="padding:8px;border:1px solid #14213D;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.04em;text-align:left;">Staffing Coverage &amp; Compensation Policy</th>
              <th style="padding:8px;border:1px solid #14213D;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.04em;text-align:left;white-space:nowrap;">Status</th>
            </tr>
          </thead>
          <tbody>
            ${rowsHtml}
          </tbody>
        </table>

        <div style="margin-top:12px;padding-top:8px;border-top:1px solid #cbd5e1;display:flex;justify-content:space-between;font-size:10px;color:#64748b;">
          <span>Aurelia Hospitality Labor Standards 2026</span>
          <span>&copy; 2026 AURELIA. All rights reserved by Shraoshi Basak &amp; Piyush Barua.</span>
        </div>
      </div>
    `;
  }

  let holidayPrintGuard = false;
  function prepareHolidayPrintArea() {
    const $area = $('#print-invoice-area');
    if (!$area.length) return false;
    $area.html(buildHolidaySchedulePrintHtml()).removeClass('hidden');
    return true;
  }

  function printHolidaySchedule() {
    if (holidayPrintGuard) return;
    holidayPrintGuard = true;
    try {
      prepareHolidayPrintArea();
      window.print();
    } finally {
      setTimeout(() => {
        holidayPrintGuard = false;
        $('#print-invoice-area').addClass('hidden').empty();
      }, 1000);
    }
  }
  window.printHolidaySchedule = printHolidaySchedule;

  function generateDirectHolidaySchedulePDF(listToPrint, filterLabel, searchVal, printedBy, printedOn, fileName) {
    try {
      const { jsPDF } = window.jspdf || {};
      if (!jsPDF) return false;

      const doc = new jsPDF({
        orientation: 'p',
        unit: 'mm',
        format: 'a4'
      });

      const pageW = doc.internal.pageSize.getWidth();
      const pageH = doc.internal.pageSize.getHeight();
      const margin = 12;
      const contentW = pageW - margin * 2;
      const totalHolidays = listToPrint.length;
      const gazettedCount = listToPrint.filter(h => h.type === 'gazetted').length;
      const floatingCount = listToPrint.filter(h => h.type === 'floating').length;

      // Brand Header
      doc.setFont('helvetica', 'bold');
      doc.setFontSize(17);
      doc.setTextColor(20, 33, 61);
      doc.text('A U R E L I A', margin, 17);

      doc.setFillColor(252, 163, 17);
      doc.rect(margin, 19.2, 14, 0.9, 'F');

      doc.setFont('helvetica', 'bold');
      doc.setFontSize(7.5);
      doc.setTextColor(71, 85, 105);
      doc.text('HOTEL & RESTAURANT  •  HUMAN RESOURCES', margin, 24);

      doc.setFont('helvetica', 'bold');
      doc.setFontSize(12);
      doc.setTextColor(20, 33, 61);
      doc.text('Hotel Holiday & Observance Calendar 2026', pageW - margin, 17.5, { align: 'right' });

      doc.setFont('helvetica', 'normal');
      doc.setFontSize(8);
      doc.setTextColor(71, 85, 105);
      doc.text('Official Holiday Schedule & Compensatory Leave Policy', pageW - margin, 22.8, { align: 'right' });

      doc.setDrawColor(20, 33, 61);
      doc.setLineWidth(0.6);
      doc.line(margin, 27, pageW - margin, 27);

      // Summary Strip
      const summaryY = 30.5;
      const summaryH = 8;
      doc.setFillColor(248, 250, 252);
      doc.setDrawColor(203, 213, 225);
      doc.setLineWidth(0.25);
      doc.rect(margin, summaryY, contentW, summaryH, 'FD');

      doc.setFont('helvetica', 'normal');
      doc.setFontSize(7.8);
      doc.setTextColor(15, 23, 42);
      const viewText = `View: ${filterLabel}${searchVal ? ` (Search: "${searchVal}")` : ''}`;
      doc.text(viewText, margin + 2.5, summaryY + 5.2);
      doc.text(`Total: ${totalHolidays} Days`, margin + 62, summaryY + 5.2);
      doc.text(`Gazetted: ${gazettedCount}  |  Floating: ${floatingCount}`, margin + 94, summaryY + 5.2);
      doc.text(`Printed: ${printedOn} (${printedBy})`, pageW - margin - 2.5, summaryY + 5.2, { align: 'right' });

      if (typeof doc.autoTable === 'function') {
        const bodyRows = listToPrint.map(h => [
          h.date,
          h.name,
          h.day,
          h.typeLabel,
          h.policy,
          h.status === 'Upcoming' ? 'In 8 Days' : 'Observed'
        ]);

        doc.autoTable({
          startY: summaryY + summaryH + 3.5,
          margin: { left: margin, right: margin, bottom: 18 },
          head: [[
            'DATE',
            'HOLIDAY / FESTIVAL',
            'DAY',
            'CLASSIFICATION',
            'STAFFING COVERAGE & COMPENSATION POLICY',
            'STATUS'
          ]],
          body: bodyRows,
          theme: 'grid',
          styles: {
            font: 'helvetica',
            fontSize: 8,
            cellPadding: 2.3,
            textColor: [30, 41, 59],
            lineColor: [203, 213, 225],
            lineWidth: 0.2,
            valign: 'middle'
          },
          headStyles: {
            fillColor: [20, 33, 61],
            textColor: [255, 255, 255],
            fontStyle: 'bold',
            fontSize: 7.5,
            lineColor: [20, 33, 61]
          },
          alternateRowStyles: {
            fillColor: [248, 250, 252]
          },
          columnStyles: {
            0: { font: 'courier', fontStyle: 'bold', cellWidth: 23, textColor: [15, 23, 42] },
            1: { fontStyle: 'bold', cellWidth: 38, textColor: [15, 23, 42] },
            2: { cellWidth: 19 },
            3: { fontStyle: 'bold', cellWidth: 27 },
            4: { cellWidth: 61 },
            5: { fontStyle: 'bold', halign: 'center', cellWidth: 18 }
          },
          didParseCell: function (data) {
            if (data.section === 'body') {
              if (data.column.index === 3) {
                const isGaz = String(data.cell.raw).toLowerCase().includes('gazetted');
                data.cell.styles.textColor = isGaz ? [4, 120, 87] : [3, 105, 161];
              } else if (data.column.index === 5) {
                const isUp = String(data.cell.raw).includes('8 Days');
                data.cell.styles.textColor = isUp ? [146, 64, 14] : [71, 85, 105];
                if (isUp) data.cell.styles.fillColor = [254, 243, 199];
              }
            }
          }
        });

        const finalY = Math.min((doc.lastAutoTable && doc.lastAutoTable.finalY ? doc.lastAutoTable.finalY : summaryY + 25) + 6, pageH - 12);
        doc.setDrawColor(203, 213, 225);
        doc.setLineWidth(0.25);
        doc.line(margin, finalY, pageW - margin, finalY);
        doc.setFont('helvetica', 'normal');
        doc.setFontSize(7.5);
        doc.setTextColor(100, 116, 139);
        doc.text('Aurelia Hospitality Labor Standards 2026', margin, finalY + 4.5);
        doc.text('© 2026 AURELIA. All rights reserved by Shraoshi Basak & Piyush Barua.', pageW - margin, finalY + 4.5, { align: 'right' });
      }

      doc.save(fileName);
      showToast('Holiday schedule PDF downloaded!', 'success');
      return true;
    } catch (err) {
      console.error('Direct Holiday PDF generation error:', err);
      return false;
    }
  }

  let holidayPdfDownloading = false;
  function downloadHolidaySchedulePDF() {
    if (holidayPdfDownloading) return;
    holidayPdfDownloading = true;

    const $btn = $('#btn-download-holiday-schedule');
    const $btnLabel = $btn.find('span').last();
    const originalLabel = $btnLabel.text() || 'Download Schedule';
    $btn.prop('disabled', true).addClass('opacity-75 cursor-wait');
    if ($btnLabel.length) $btnLabel.text('Downloading...');

    const resetBtn = () => {
      holidayPdfDownloading = false;
      $btn.prop('disabled', false).removeClass('opacity-75 cursor-wait');
      if ($btnLabel.length) $btnLabel.text(originalLabel);
    };

    const filtered = getFilteredHolidays();
    const listToPrint = filtered.length > 0 ? filtered : HOTEL_HOLIDAYS_2026;
    const searchVal = $.trim($('#input-holiday-search').val());
    const filterLabel = currentHolidayFilter === 'gazetted'
      ? 'Gazetted Holidays'
      : (currentHolidayFilter === 'floating' ? 'Floating / Optional Holidays' : 'All Official Holidays');
    const activeUser = typeof getActiveUserData === 'function' ? getActiveUserData() : null;
    const printedBy = (activeUser && activeUser.name) ? activeUser.name : 'HR Administration';
    const printedOn = new Date().toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
    const fileSuffix = currentHolidayFilter && currentHolidayFilter !== 'all' ? `_${currentHolidayFilter}` : '';
    const fileName = `Aurelia_Holiday_Schedule_2026${fileSuffix}.pdf`;

    try {
      const { jsPDF } = window.jspdf || {};
      if (!jsPDF) {
        resetBtn();
        showToast('PDF library unavailable. Opening print view to Save as PDF...', 'info');
        printHolidaySchedule();
        return;
      }

      if (window.html2canvas) {
        const $mount = $('<div>', { id: 'holiday-pdf-render-mount' }).css({
          position: 'fixed',
          left: '-9999px',
          top: '0',
          width: '794px',
          background: '#ffffff',
          color: '#0f172a',
          padding: '0',
          zIndex: '-9999'
        }).html(buildHolidaySchedulePrintHtml()).appendTo('body');
        const mount = $mount[0];

        const targetEl = mount.firstElementChild || mount;
        window.html2canvas(targetEl, {
          scale: 2,
          useCORS: true,
          logging: false,
          backgroundColor: '#ffffff',
          windowWidth: 794
        }).then(canvas => {
          try {
            const doc = new jsPDF({
              orientation: 'p',
              unit: 'mm',
              format: 'a4'
            });
            const pageW = doc.internal.pageSize.getWidth();
            const pageH = doc.internal.pageSize.getHeight();
            const margin = 12;
            const imgWidth = pageW - margin * 2;
            const pageContentH = pageH - margin * 2;
            const totalImgHeight = (canvas.height * imgWidth) / canvas.width;

            if (totalImgHeight <= pageContentH) {
              const imgData = canvas.toDataURL('image/png');
              doc.addImage(imgData, 'PNG', margin, margin, imgWidth, totalImgHeight, undefined, 'FAST');
            } else {
              const pagePixelH = Math.floor(canvas.width * (pageContentH / imgWidth));
              let offsetPx = 0;
              let pageIdx = 0;
              while (offsetPx < canvas.height) {
                const sliceH = Math.min(pagePixelH, canvas.height - offsetPx);
                const sliceCanvas = $('<canvas>')[0];
                sliceCanvas.width = canvas.width;
                sliceCanvas.height = sliceH;
                const ctx = sliceCanvas.getContext('2d');
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, sliceCanvas.width, sliceCanvas.height);
                ctx.drawImage(canvas, 0, offsetPx, canvas.width, sliceH, 0, 0, canvas.width, sliceH);
                const sliceMmH = (sliceH * imgWidth) / canvas.width;
                if (pageIdx > 0) doc.addPage();
                doc.addImage(sliceCanvas.toDataURL('image/png'), 'PNG', margin, margin, imgWidth, sliceMmH, undefined, 'FAST');
                offsetPx += sliceH;
                pageIdx++;
              }
            }

            doc.save(fileName);
            showToast('Holiday schedule PDF downloaded!', 'success');
          } catch (pdfErr) {
            console.warn('Holiday PDF assembly error, using direct AutoTable fallback:', pdfErr);
            generateDirectHolidaySchedulePDF(listToPrint, filterLabel, searchVal, printedBy, printedOn, fileName);
          } finally {
            mount.remove();
            resetBtn();
          }
        }).catch(err => {
          console.warn('html2canvas Holiday capture error, using direct AutoTable fallback:', err);
          mount.remove();
          generateDirectHolidaySchedulePDF(listToPrint, filterLabel, searchVal, printedBy, printedOn, fileName);
          resetBtn();
        });
      } else {
        generateDirectHolidaySchedulePDF(listToPrint, filterLabel, searchVal, printedBy, printedOn, fileName);
        resetBtn();
      }
    } catch (err) {
      console.error('Holiday PDF download error:', err);
      showToast('Error generating Holiday Schedule PDF.', 'error');
      resetBtn();
    }
  }
  window.downloadHolidaySchedulePDF = downloadHolidaySchedulePDF;

  // Support Ctrl+P / native browser print directly on Holiday List page
  $(window).on('beforeprint', function () {
    const $holidaySection = $('#section-holidays');
    const $area = $('#print-invoice-area');
    if ($holidaySection.length && !$holidaySection.hasClass('hidden') && $area.length && (!$.trim($area.html()) || $area.find('#holiday-print-sheet').length)) {
      prepareHolidayPrintArea();
    }
  });
  $(window).on('afterprint', function () {
    const $holidaySection = $('#section-holidays');
    if ($holidaySection.length && !$holidaySection.hasClass('hidden')) {
      $('#print-invoice-area').addClass('hidden').empty();
    }
  });

  $(document).on('change', '#select-holiday-filter', function () {
    currentHolidayFilter = $(this).val() || 'all';
    renderHolidaysSection();
  });

  $('#input-holiday-search').on('input', function () {
    renderHolidaysSection();
  });

  // Initial Boot - guarded by authentication
  const currentPath = (window.location.pathname || '').toLowerCase();
  const isHRPage = currentPath.includes('/human-resources') ||
    currentPath.includes('hr-employee-list') ||
    currentPath.includes('employee-list') ||
    currentPath.includes('add-employee') ||
    currentPath.includes('hr-document') ||
    currentPath.includes('holiday') ||
    currentPath.includes('leave-category') ||
    currentPath.includes('leave-assign') ||
    currentPath.includes('leave-request') ||
    currentPath.includes('attendance-list') ||
    currentPath.includes('attendance-report') ||
    currentPath.includes('salary-grade') ||
    currentPath.includes('manage-salary') ||
    currentPath.includes('disburse-salary-update') ||
    currentPath.includes('pay-slip');
  const isAddBillPage = currentPath.includes('add-bill');
  const isBillingDetailsPage = currentPath.includes('billing-details');
  const isBillingPage = currentPath.includes('billing.php') || currentPath.includes('billing.html') || currentPath.endsWith('billing') || isAddBillPage || isBillingDetailsPage;
  const isOrdersPage = currentPath.includes('order.php') || currentPath.includes('order.html') || currentPath.endsWith('order');
  const isMenuPage = currentPath.includes('menu.php') || currentPath.includes('menu.html') || currentPath.endsWith('menu');
  const isCustomerPage = currentPath.includes('customer.php') || currentPath.includes('customer.html') || currentPath.endsWith('customer');
  const isAnalyticsPage = currentPath.includes('analytics.php') || currentPath.includes('analytics.html') || currentPath.endsWith('analytics');
  const isNotificationPage = currentPath.includes('notification.php') || currentPath.includes('notification.html') || currentPath.endsWith('notification');
  const isAllDeptPage = currentPath.includes('all_department');
  const isAddDeptPage = currentPath.includes('add_department');
  const isDeptPage = isAllDeptPage || isAddDeptPage;

  let defaultSection = 'dashboard';
  if (currentPath.includes('hr-employee-list')) defaultSection = 'hr-documents';
  else if (currentPath.includes('employee-list')) defaultSection = 'employees';
  else if (currentPath.includes('add-employee')) defaultSection = 'add-employee';
  else if (currentPath.includes('hr-document')) defaultSection = 'hr-documents';
  else if (currentPath.includes('holiday')) defaultSection = 'holidays';
  else if (currentPath.includes('leave-category')) defaultSection = 'leave-category';
  else if (currentPath.includes('leave-assign')) defaultSection = 'leave-assign';
  else if (currentPath.includes('leave-request')) defaultSection = 'leave-request';
  else if (currentPath.includes('attendance-list')) defaultSection = 'attendance-list';
  else if (currentPath.includes('attendance-report')) defaultSection = 'attendance-report';
  else if (currentPath.includes('salary-grade')) defaultSection = 'salary-grade';
  else if (currentPath.includes('manage-salary')) defaultSection = 'manage-salary';
  else if (currentPath.includes('disburse-salary-update')) defaultSection = 'disburse-salary-update';
  else if (currentPath.includes('pay-slip')) defaultSection = 'pay-slip';
  else if (isAddBillPage) defaultSection = 'add-bill';
  else if (isBillingDetailsPage) defaultSection = 'billing-details';
  else if (isBillingPage) defaultSection = 'billing';
  else if (isOrdersPage) defaultSection = 'orders';
  else if (isMenuPage) defaultSection = 'menu';
  else if (isCustomerPage) defaultSection = 'customers';
  else if (isAnalyticsPage) defaultSection = 'analytics';
  else if (isNotificationPage) defaultSection = 'notifications';
  else if (isAllDeptPage) defaultSection = 'all-departments';
  else if (isAddDeptPage) defaultSection = 'add-department';

  const isStandalonePage = isHRPage || isBillingPage || isOrdersPage || isMenuPage || isCustomerPage || isAnalyticsPage || isNotificationPage || isDeptPage;
  const hashSec = window.location.hash.replace('#', '');
  let initHash = isStandalonePage ? defaultSection : (hashSec || 'dashboard');
  if (isAddBillPage) {
    initHash = 'add-bill';
  } else if (isBillingDetailsPage) {
    initHash = 'billing-details';
  } else if (isBillingPage && (hashSec === 'history' || hashSec === 'create' || hashSec === 'billing')) {
    initHash = 'billing';
  }
  // Immediately render sidebar badges on startup
  // =========================================================================
  // APPEARANCE & THEME CUSTOMIZATION CONTROLLER (Sidebar & Card Border)
  // =========================================================================
  const FIXED_THEME_COLORS = ['#0284C7', '#FFFFFF', '#130481', '#494D5F', '#FCA311'];
  const DEFAULT_THEME = {
    sidebarBg: '#494D5F',
    cardBorder: '#FCA311'
  };

  function getSavedTheme() {
    try {
      const raw = localStorage.getItem('aurelia_theme_settings');
      if (raw) {
        const parsed = JSON.parse(raw);
        const sb = (parsed.sidebarBg || '').toUpperCase();
        const cb = (parsed.cardBorder || '').toUpperCase();
        return {
          sidebarBg: FIXED_THEME_COLORS.includes(sb) ? sb : DEFAULT_THEME.sidebarBg,
          cardBorder: FIXED_THEME_COLORS.includes(cb) ? cb : DEFAULT_THEME.cardBorder
        };
      }
    } catch (e) {
      console.error('Error loading theme preferences:', e);
    }
    return { ...DEFAULT_THEME };
  }

  function getSettingsApiUrl() {
    const p = (window.location && window.location.pathname) ? window.location.pathname : '';
    const isSub = p.includes('/department') || p.includes('/human-resources') || p.includes('/billing-management');
    return (isSub ? '../' : '') + 'assets/api/settings.php';
  }

  function syncSettingToApi(settingKey, settingValue) {
    if (!window.jQuery || !settingKey) return;
    window.jQuery.ajax({
      url: getSettingsApiUrl(),
      method: 'POST',
      dataType: 'json',
      contentType: 'application/json; charset=UTF-8',
      data: JSON.stringify({
        setting_key: String(settingKey),
        setting_value: settingValue == null ? '' : String(settingValue)
      })
    }).fail(function (xhr) {
      console.warn('[AureliaSettingsApi] Sync failed for ' + settingKey + ':', xhr && xhr.status);
    });
  }

  function loadSettingsFromApi() {
    if (!window.jQuery) return;
    window.jQuery.ajax({
      url: getSettingsApiUrl(),
      method: 'GET',
      dataType: 'json'
    }).done(function (res) {
      if (!res || !res.success || !res.map || typeof res.map !== 'object') return;
      const map = res.map;

      if (map.aurelia_theme_settings) {
        try {
          const parsedTheme = typeof map.aurelia_theme_settings === 'string'
            ? JSON.parse(map.aurelia_theme_settings)
            : map.aurelia_theme_settings;
          if (parsedTheme && parsedTheme.sidebarBg && parsedTheme.cardBorder) {
            const cleanTheme = {
              sidebarBg: String(parsedTheme.sidebarBg).toUpperCase(),
              cardBorder: String(parsedTheme.cardBorder).toUpperCase()
            };
            localStorage.setItem('aurelia_theme_settings', JSON.stringify(cleanTheme));
            if (!isThemeDraftDirty) {
              pendingThemeDraft = { ...cleanTheme };
              applyThemeColors(cleanTheme.sidebarBg, cleanTheme.cardBorder);
              updateThemeUI(cleanTheme);
            }
          }
        } catch (e) { }
      }

      try {
        if (typeof map.aurelia_custom_brand_name === 'string') {
          const bName = map.aurelia_custom_brand_name.trim();
          if (bName) {
            localStorage.setItem('aurelia_custom_brand_name', bName);
          } else {
            localStorage.removeItem('aurelia_custom_brand_name');
          }
        }
        if (map.aurelia_hotel_info) {
          const hInfo = typeof map.aurelia_hotel_info === 'string'
            ? map.aurelia_hotel_info
            : JSON.stringify(map.aurelia_hotel_info);
          localStorage.setItem('aurelia_hotel_info', hInfo);
        }
        if (typeof map.aurelia_custom_brand_logo_img === 'string') {
          if (map.aurelia_custom_brand_logo_img.trim()) {
            localStorage.setItem('aurelia_custom_brand_logo_img', map.aurelia_custom_brand_logo_img);
          } else {
            localStorage.removeItem('aurelia_custom_brand_logo_img');
          }
        }
      } catch (e) { }

      try {
        window.dispatchEvent(new CustomEvent('aurelia:settings-loaded', { detail: map }));
      } catch (evErr) { }
    }).fail(function (xhr) {
      if (xhr && xhr.status === 401) return;
      console.warn('[AureliaSettingsApi] Failed to load settings from API:', xhr && xhr.status);
    });
  }

  window.AureliaSettingsApi = {
    sync: syncSettingToApi,
    load: loadSettingsFromApi
  };

  function saveTheme(theme) {
    try {
      const jsonTheme = JSON.stringify(theme);
      localStorage.setItem('aurelia_theme_settings', jsonTheme);
      syncSettingToApi('aurelia_theme_settings', jsonTheme);
    } catch (e) {
      console.error('Error saving theme preferences:', e);
    }
  }

  function isColorLight(color) {
    try {
      let r = 0, g = 0, b = 0;
      if (!color) return false;
      if (color.startsWith('#')) {
        let hex = color.replace('#', '');
        if (hex.length === 3) hex = hex.split('').map(c => c + c).join('');
        r = parseInt(hex.substring(0, 2), 16);
        g = parseInt(hex.substring(2, 4), 16);
        b = parseInt(hex.substring(4, 6), 16);
      } else if (color.startsWith('rgb')) {
        const match = color.match(/\d+/g);
        if (match && match.length >= 3) {
          r = parseInt(match[0]);
          g = parseInt(match[1]);
          b = parseInt(match[2]);
        }
      }
      const luma = 0.2126 * r + 0.7152 * g + 0.0722 * b;
      return luma > 165;
    } catch (e) {
      return false;
    }
  }

  function isAmberSidebarColor(color) {
    try {
      if (!color) return false;
      const upper = color.trim().toUpperCase();
      if (upper === '#FCA311') return true;
      let r = 0, g = 0, b = 0;
      if (color.startsWith('#')) {
        let hex = color.replace('#', '');
        if (hex.length === 3) hex = hex.split('').map(c => c + c).join('');
        r = parseInt(hex.substring(0, 2), 16) || 0;
        g = parseInt(hex.substring(2, 4), 16) || 0;
        b = parseInt(hex.substring(4, 6), 16) || 0;
      } else if (color.startsWith('rgb')) {
        const match = color.match(/\d+/g);
        if (match && match.length >= 3) {
          r = parseInt(match[0]) || 0;
          g = parseInt(match[1]) || 0;
          b = parseInt(match[2]) || 0;
        }
      }
      return r > 200 && g > 130 && b < 80;
    } catch (e) {
      return false;
    }
  }

  function applyThemeColors(sidebarBg, cardBorder) {
    const root = document.documentElement;
    const isDefaultBorder = !cardBorder || cardBorder.includes('rgba');
    const rimBgValue = isDefaultBorder
      ? 'linear-gradient(135deg, rgba(255, 255, 255, 1) 0%, rgba(255, 255, 255, 0.5) 30%, rgba(255, 255, 255, 0.1) 65%, rgba(255, 255, 255, 0.75) 100%)'
      : cardBorder;

    // Match primary button color (e.g. "Click here to see ->", "+ New Bill", "Save") to Card Border Color
    const btnBg = isDefaultBorder ? '#FCA311' : cardBorder;
    const btnIsLight = isColorLight(btnBg);
    const btnText = btnIsLight ? '#000000' : '#FFFFFF';
    const btnBorder = btnIsLight ? 'rgba(0, 0, 0, 0.15)' : 'rgba(255, 255, 255, 0.25)';

    if (sidebarBg) {
      root.style.setProperty('--aurelia-sidebar-bg', sidebarBg);
    }
    if (cardBorder) {
      root.style.setProperty('--aurelia-card-border', cardBorder);
      root.style.setProperty('--aurelia-card-border-hover', cardBorder);
      root.style.setProperty('--aurelia-card-rim-bg', rimBgValue);
      root.style.setProperty('--aurelia-btn-primary-bg', btnBg);
      root.style.setProperty('--aurelia-btn-primary-text', btnText);
    }

    // Dynamic style tag override to guarantee instant application across all elements
    let $dynamicStyle = $('#aurelia-dynamic-theme-override');
    if (!$dynamicStyle.length) {
      $dynamicStyle = $('<style>', { id: 'aurelia-dynamic-theme-override' }).appendTo('head');
    }
    const dynamicStyle = $dynamicStyle[0];

    dynamicStyle.textContent = `
      :root {
        --aurelia-sidebar-bg: ${sidebarBg} !important;
        --aurelia-card-border: ${cardBorder} !important;
        --aurelia-card-border-hover: ${cardBorder} !important;
        --aurelia-card-rim-bg: ${rimBgValue} !important;
        --aurelia-btn-primary-bg: ${btnBg} !important;
        --aurelia-btn-primary-text: ${btnText} !important;
      }
      #app-sidebar,
      #mobile-user-menu-drawer,
      #mobile-drawer,
      .mobile-sidebar-drawer,
      #app-mobile-header,
      #btn-sidebar-collapse,
      #app-sidebar.is-collapsed #btn-sidebar-collapse {
        background: ${sidebarBg} !important;
        background-color: ${sidebarBg} !important;
      }
      #btn-sidebar-collapse,
      #btn-sidebar-collapse svg,
      #app-sidebar.is-collapsed #btn-sidebar-collapse,
      #app-sidebar.is-collapsed #btn-sidebar-collapse svg {
        color: ${isColorLight(sidebarBg) ? '#000000' : '#FFFFFF'} !important;
        stroke: ${isColorLight(sidebarBg) ? '#000000' : '#FFFFFF'} !important;
      }
      #btn-sidebar-collapse:hover svg,
      #btn-sidebar-collapse:hover svg path,
      #app-sidebar.is-collapsed #btn-sidebar-collapse:hover svg,
      #app-sidebar.is-collapsed #btn-sidebar-collapse:hover svg path {
        color: ${isColorLight(sidebarBg) ? '#000000' : '#FFFFFF'} !important;
        stroke: ${isColorLight(sidebarBg) ? '#000000' : '#FFFFFF'} !important;
      }
      #btn-sidebar-collapse:hover,
      #app-sidebar.is-collapsed #btn-sidebar-collapse:hover {
        filter: brightness(1.15);
      }
      ${isDefaultBorder ? `
      .Aurelia-card,
      .aurelia-card,
      .finset-card,
      .spatial-card,
      #section-dashboard .Aurelia-card,
      #main-app-content .Aurelia-card,
      .glass-money-flow {
        border: 0.1px solid rgba(255, 255, 255, 0.82) !important;
        outline: 0px !important;
        outline-width: 0px !important;
        overflow: hidden !important;
        border-radius: 28px !important;
        clip-path: inset(0 round 28px) !important;
        -webkit-clip-path: inset(0 round 28px) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
      }
      .Aurelia-card::before,
      .aurelia-card::before,
      .finset-card::before,
      .spatial-card::before,
      #section-dashboard .Aurelia-card::before,
      #main-app-content .Aurelia-card::before,
      .glass-money-flow::before {
        background: ${rimBgValue} !important;
        border-radius: inherit !important;
        overflow: hidden !important;
      }
      ` : `
      .Aurelia-card,
      .aurelia-card,
      .finset-card,
      .spatial-card,
      #section-dashboard .Aurelia-card,
      #main-app-content .Aurelia-card,
      .glass-money-flow {
        border: 0.1px solid ${cardBorder} !important;
        border-color: ${cardBorder} !important;
        outline: 0px !important;
        outline-width: 0px !important;
        outline-color: transparent !important;
        overflow: hidden !important;
        border-radius: 28px !important;
        clip-path: inset(0 round 28px) !important;
        -webkit-clip-path: inset(0 round 28px) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
      }
      .Aurelia-card:hover,
      .aurelia-card:hover,
      .finset-card:hover,
      .spatial-card:hover,
      #section-dashboard .Aurelia-card:hover,
      #main-app-content .Aurelia-card:hover,
      .glass-money-flow:hover {
        border: 0.1px solid ${cardBorder} !important;
        border-color: ${cardBorder} !important;
        outline: 0px !important;
        outline-width: 0px !important;
        outline-color: transparent !important;
        overflow: hidden !important;
        border-radius: 28px !important;
        clip-path: inset(0 round 28px) !important;
        -webkit-clip-path: inset(0 round 28px) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
      }
      .Aurelia-card::before,
      .aurelia-card::before,
      .finset-card::before,
      .spatial-card::before,
      #section-dashboard .Aurelia-card::before,
      #main-app-content .Aurelia-card::before,
      .glass-money-flow::before {
        display: none !important;
        content: none !important;
      }
      `}
      .btn-Aurelia-primary,
      .btn-aurelia-primary,
      .btn-finset-primary,
      .btn-view-order-items,
      .btn-order-to-bill,
      .quick-nav-bill,
      #btn-theme-save,
      #btn-save-profile,
      #btn-confirm-reset-action,
      button.btn-finset-primary,
      button.btn-Aurelia-primary {
        background: ${btnBg} !important;
        background-color: ${btnBg} !important;
        color: ${btnText} !important;
        border-color: ${btnBorder} !important;
        box-shadow: none !important;
      }
      .btn-Aurelia-primary *,
      .btn-aurelia-primary *,
      .btn-finset-primary *,
      .btn-view-order-items *,
      .btn-order-to-bill *,
      .quick-nav-bill * {
        color: ${btnText} !important;
      }
      .btn-Aurelia-primary:hover,
      .btn-aurelia-primary:hover,
      .btn-finset-primary:hover,
      .btn-view-order-items:hover,
      .btn-order-to-bill:hover,
      .quick-nav-bill:hover,
      #btn-theme-save:hover {
        filter: brightness(0.92) !important;
        color: ${btnText} !important;
        box-shadow: none !important;
      }
      .btn-Aurelia-primary:active,
      .btn-aurelia-primary:active,
      .btn-finset-primary:active {
        box-shadow: none !important;
      }
    `;

    // Apply inline style directly to ensure no specificity clashes
    const $sidebarTargets = $('#app-sidebar, #mobile-user-menu-drawer, #mobile-drawer, #app-mobile-header, #btn-sidebar-collapse');
    $sidebarTargets.each(function () {
      this.style.setProperty('background', sidebarBg, 'important');
      this.style.setProperty('background-color', sidebarBg, 'important');
    });

    const isSbLightMode = isColorLight(sidebarBg);
    const isSbAmberMode = isAmberSidebarColor(sidebarBg);
    const arrowCol = isSbLightMode ? '#000000' : '#FFFFFF';
    $('#btn-sidebar-collapse').css('color', arrowCol);
    $('#btn-sidebar-collapse svg, #btn-sidebar-collapse svg path, #btn-sidebar-collapse path').css({
      'color': arrowCol,
      'stroke': arrowCol
    }).attr('stroke', arrowCol);

    root.classList.toggle('aurelia-sidebar-light', isSbLightMode);
    root.classList.toggle('aurelia-sidebar-amber', isSbAmberMode);

    if (isSbLightMode) {
      $('#app-sidebar, #mobile-user-menu-drawer, #app-mobile-header').addClass('sidebar-light-mode');
    } else {
      $('#app-sidebar, #mobile-user-menu-drawer, #app-mobile-header').removeClass('sidebar-light-mode');
    }

    if (isSbAmberMode) {
      $('#app-sidebar, #mobile-user-menu-drawer, #app-mobile-header').addClass('sidebar-amber-mode');
    } else {
      $('#app-sidebar, #mobile-user-menu-drawer, #app-mobile-header').removeClass('sidebar-amber-mode');
    }

    $('.Aurelia-card, .aurelia-card, .finset-card, .spatial-card, #section-dashboard .Aurelia-card, #main-app-content .Aurelia-card, .glass-money-flow').each(function () {
      this.style.setProperty('border-color', cardBorder, 'important');
      this.style.setProperty('border-width', '0.1px', 'important');
    });

    $('.btn-Aurelia-primary, .btn-aurelia-primary, .btn-finset-primary, .btn-view-order-items, .btn-order-to-bill, .quick-nav-bill, #btn-theme-save').each(function () {
      this.style.setProperty('background', btnBg, 'important');
      this.style.setProperty('background-color', btnBg, 'important');
      this.style.setProperty('color', btnText, 'important');
      this.style.setProperty('box-shadow', 'none', 'important');
    });

    if (typeof window.renderBrandLogo === 'function') {
      window.renderBrandLogo(null, cardBorder);
    }
  }

  function updateThemeUI(theme) {
    const { sidebarBg, cardBorder } = theme;

    // 1. Update Sidebar Theme UI
    const normSidebar = (sidebarBg || DEFAULT_THEME.sidebarBg).toUpperCase();
    $('#preview-sidebar-dot').css('background-color', normSidebar);
    $('#preview-sidebar-hex').text(normSidebar);

    // Update active swatch in sidebar tray
    $('#tray-sidebar-colors .aurelia-theme-swatch').removeClass('active-swatch');
    $('#tray-sidebar-colors .aurelia-theme-swatch').each(function () {
      const c = ($(this).attr('data-color') || $(this).data('color') || '').toString().toUpperCase();
      if (c === normSidebar) {
        $(this).addClass('active-swatch');
      }
    });

    // 2. Update Card Border Theme UI
    const normCard = (cardBorder || DEFAULT_THEME.cardBorder).toUpperCase();
    $('#preview-card-border-dot').css('background-color', normCard);
    $('#preview-card-border-hex').text(normCard);

    // Update active swatch in card border tray
    $('#tray-card-border-colors .aurelia-theme-swatch').removeClass('active-swatch');
    $('#tray-card-border-colors .aurelia-theme-swatch').each(function () {
      const c = ($(this).attr('data-color') || $(this).data('color') || '').toString().toUpperCase();
      if (c === normCard) {
        $(this).addClass('active-swatch');
      }
    });
  }

  function renderSettingsSection() {
    const theme = getSavedTheme();
    pendingThemeDraft = { ...theme };
    isThemeDraftDirty = false;
    applyThemeColors(theme.sidebarBg, theme.cardBorder);
    updateThemeUI(theme);
    updateSaveButtonState(false);
  }

  function updateSaveButtonState(isSaved) {
    const $btn = $('#btn-theme-save');
    if (!$btn.length) return;
    const $span = $btn.find('span');
    if ($span.length) {
      $span.text(isSaved ? 'Saved' : 'Save Changes');
    } else {
      $btn.text(isSaved ? 'Saved' : 'Save Changes');
    }
  }

  function initThemeSettings() {
    const currentTheme = getSavedTheme();
    pendingThemeDraft = { ...currentTheme };
    isThemeDraftDirty = false;
    applyThemeColors(currentTheme.sidebarBg, currentTheme.cardBorder);
    updateThemeUI(currentTheme);
    updateSaveButtonState(false);

    // Click on circular preset swatch (temporary live preview only — does NOT save until Save Changes)
    $(document).on('click', '.aurelia-theme-swatch', function (e) {
      e.preventDefault();
      e.stopPropagation();
      const target = $(this).attr('data-target') || $(this).data('target');
      const color = ($(this).attr('data-color') || $(this).data('color') || '').toString().toUpperCase();
      if (!target || !color || !FIXED_THEME_COLORS.includes(color)) return;

      const draft = pendingThemeDraft ? { ...pendingThemeDraft } : getSavedTheme();
      if (target === 'sidebar') {
        draft.sidebarBg = color;
      } else if (target === 'cardBorder') {
        draft.cardBorder = color;
      }

      pendingThemeDraft = draft;
      const saved = getSavedTheme();
      isThemeDraftDirty = (draft.sidebarBg !== saved.sidebarBg || draft.cardBorder !== saved.cardBorder);

      applyThemeColors(draft.sidebarBg, draft.cardBorder);
      updateThemeUI(draft);
      updateSaveButtonState(false);
    });

    // Save Changes Button (Only place swatch theme changes are persisted)
    $(document).on('click', '#btn-theme-save', function (e) {
      e.preventDefault();
      const theme = pendingThemeDraft ? { ...pendingThemeDraft } : getSavedTheme();
      saveTheme(theme);
      pendingThemeDraft = { ...theme };
      isThemeDraftDirty = false;
      applyThemeColors(theme.sidebarBg, theme.cardBorder);
      updateThemeUI(theme);
      updateSaveButtonState(true);
      if (window.AureliaNotifications) {
        window.AureliaNotifications.push({
          title: 'Appearance Settings Saved',
          description: `Updated sidebar (${theme.sidebarBg}) and card border (${theme.cardBorder}) theme colors.`,
          category: 'System',
          module: 'Appearance & Theme',
          recordId: 'THEME',
          actionLabel: 'View Settings',
          actionUrl: 'index.php#settings',
          important: false,
          dedupeKey: `theme-save-${theme.sidebarBg}-${theme.cardBorder}`
        });
      }
      if (typeof showToast === 'function') {
        showToast('Appearance & theme preferences saved successfully!', 'success');
      }
    });

    // Reset to Default Button
    $(document).on('click', '#btn-theme-reset', function (e) {
      e.preventDefault();
      const theme = { ...DEFAULT_THEME };
      saveTheme(theme);
      pendingThemeDraft = { ...theme };
      isThemeDraftDirty = false;
      applyThemeColors(theme.sidebarBg, theme.cardBorder);
      updateThemeUI(theme);
      updateSaveButtonState(false);
      if (typeof window.AureliaNotifications !== 'undefined') {
        window.AureliaNotifications.push({
          title: 'Theme Reset to Default',
          description: 'Sidebar and accent colors restored to Aurelia baseline defaults.',
          category: 'System',
          module: 'Appearance Settings',
          recordId: 'THEME-RESET',
          actionLabel: 'View Dashboard',
          actionUrl: 'index.php#dashboard',
          important: false,
          dedupeKey: 'theme-reset'
        });
      }
      if (typeof showToast === 'function') {
        showToast('Theme preferences reset to baseline defaults.', 'success');
      }
    });

    // Revert any unsaved live preview on browser back/forward cache restore
    $(window).on('pageshow', function () {
      revertUnsavedThemePreview();
    });
  }

  // Initialize theme on ready & hydrate from MySQL
  initThemeSettings();
  if (window.jQuery) {
    window.jQuery(function () {
      loadSettingsFromApi();
    });
    window.jQuery(window).on('aurelia:authenticated', function () {
      loadSettingsFromApi();
      syncSidebarBadgesFromApi();
      syncGstRateLabels();
    });
  }

  renderSidebarBadges();

  if (!window.Auth || window.Auth.isAuthenticated()) {
    const hasPendingOrderBill = !!localStorage.getItem(STORAGE_KEYS.PENDING_ORDER_BILL);
    switchSection(initHash);
    restoreSidebarScroll();
    if (!isStandalonePage) {
      renderDashboard();
    }
    if (isBillingDetailsPage) {
      switchBillingSubtab('history');
    } else if (isBillingPage && hashSec === 'history' && !hasPendingOrderBill) {
      switchBillingSubtab('history');
    }
    if (isAllDeptPage) {
      loadDepartmentsFromApi();
    }
    if (isNotificationPage && typeof window.renderNotificationCentre === 'function') {
      window.renderNotificationCentre();
    }
    if (typeof window.AureliaNotifications !== 'undefined') {
      window.AureliaNotifications.syncBadges();
    }
    renderSidebarBadges();
    syncSidebarBadgesFromApi();
    syncGstRateLabels();
    updateTopbarAvatarUI();
  }

  // =========================================================================
  // UNIVERSAL BULK TABLE SELECTION & DELETE ENGINE (ALL TABLE PAGES)
  // =========================================================================
  (function initUniversalBulkTableSelection() {
    let tableAutoIdCounter = 1;

    const NON_DELETABLE_TBODY_IDS = new Set([
      'top-selling-items-tbody',
      'page-ar-tbody',
      'page-ms-tbody',
      'page-ds-tbody',
      'page-la-tbody',
      'view-order-items-tbody',
      'view-cust-bills-tbody',
      'food-budget-modal-tbody',
      'order-items-tbody'
    ]);

    function isEligibleTable($table) {
      if (!$table || !$table.length) return false;
      if ($table.attr('data-no-bulk-select') === 'true') return false;
      const tbodyId = $table.find('tbody').attr('id') || '';
      if (tbodyId && NON_DELETABLE_TBODY_IDS.has(tbodyId)) {
        return false;
      }
      // Exclude hidden print/PDF export templates & invoice receipt print blocks
      if ($table.closest('.receipt-wrap, #invoice-receipt, #modal-receipt, .print-section, [id*="print-"], [id*="-print"], [id*="pdf-"], [class*="print-only"]').length) {
        return false;
      }
      const inlineStyle = ($table.attr('style') || '').toLowerCase();
      if (inlineStyle.includes('border-collapse') && !$table.hasClass('w-full')) {
        return false;
      }
      if (!$table.find('tbody').length) return false;
      return true;
    }

    function getTableForToolbar($toolbar) {
      const tableId = $toolbar.attr('data-for-table');
      if (tableId) {
        const $byId = $(`#${tableId}`);
        if ($byId.length) return $byId;
      }
      return $toolbar.nextAll('.overflow-x-auto, #device-activity-scroll-wrap, table').first().find('table').addBack('table').first();
    }

    function getToolbarForTable($table) {
      const tableId = $table.attr('data-bulk-table-id');
      if (tableId) {
        const $tb = $(`.table-bulk-action-bar[data-for-table="${tableId}"]`);
        if ($tb.length) return $tb;
      }
      const $wrap = $table.closest('.overflow-x-auto, #device-activity-scroll-wrap');
      return ($wrap.length ? $wrap : $table).prev('.table-bulk-action-bar');
    }

    function getSelectableRows($table) {
      return $table.find('tbody > tr').filter(function () {
        const $tr = $(this);
        if ($tr.hasClass('hidden') || $tr.css('display') === 'none') return false;
        const $nonCbCells = $tr.children('td:not(.bulk-cb-cell)');
        if ($nonCbCells.length === 1 && $nonCbCells.first().attr('colspan')) return false;
        return $nonCbCells.length > 0;
      });
    }

    function attachBulkSelectToTable($table) {
      if (!isEligibleTable($table)) return;
      if ($table.attr('data-bulk-initialized') === 'true') return;

      let $targetWrap = $table.closest('.overflow-x-auto, #device-activity-scroll-wrap');
      if (!$targetWrap.length) $targetWrap = $table;
      if ($targetWrap.prev('.table-bulk-action-bar').length) {
        $table.attr('data-bulk-initialized', 'true');
        return;
      }

      const bulkId = $table.attr('id') || ('aurelia-bulk-tbl-' + (tableAutoIdCounter++));
      if (!$table.attr('id')) $table.attr('id', bulkId);
      $table.attr('data-bulk-table-id', bulkId);
      $table.attr('data-bulk-initialized', 'true');

      // Choose padding seamlessly based on parent card styling
      const $parent = $targetWrap.parent();
      const isFlushCard = $parent.hasClass('p-0') || ($parent.hasClass('Aurelia-card') && !$parent.hasClass('p-6') && !$parent.hasClass('p-4')) || $parent.hasClass('overflow-hidden');
      const barPadClass = isFlushCard
        ? 'px-4 py-2.5 border-b border-slate-100 dark:border-slate-800/80 bg-slate-50/60 dark:bg-slate-900/40'
        : 'pb-2.5 pt-1 mb-2 border-b border-slate-100/80 dark:border-slate-800/60';

      const toolbarHtml = `
        <div class="table-bulk-action-bar ${barPadClass} flex flex-wrap items-center justify-end gap-3 text-xs transition-all hidden" data-for-table="${bulkId}">
          <div class="flex items-center gap-2 flex-wrap justify-end ml-auto">
            <button type="button" class="btn-bulk-select-all inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold rounded-xl bg-[#14213D] text-white hover:bg-[#1f325d] dark:bg-[#FCA311] dark:text-[#14213D] dark:hover:bg-[#e5940f] shadow-2xs transition-all cursor-pointer" title="Deselect all rows">
              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
              </svg>
              <span class="btn-bulk-select-all-label">Deselect All</span>
            </button>

            <button type="button" class="btn-table-bulk-delete inline-flex items-center justify-center gap-1.5 px-3 py-1.5 text-xs font-bold rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white dark:bg-rose-950/40 dark:text-rose-400 dark:hover:bg-rose-600 dark:hover:text-white border border-rose-200 dark:border-rose-900 shadow-2xs transition-all cursor-pointer opacity-50 cursor-not-allowed" title="Delete selected rows" aria-label="Delete selected rows" disabled>
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
              </svg>
              <span class="btn-bulk-delete-label">Delete</span>
            </button>

          </div>
        </div>
      `;

      $targetWrap.before(toolbarHtml);
    }

    function syncTableCheckboxes($table) {
      if (!isEligibleTable($table)) return;

      // Ensure header checkbox cell exists
      $table.find('thead > tr').each(function () {
        const $tr = $(this);
        if (!$tr.children('th.bulk-cb-cell').length) {
          $tr.children('th').removeClass('rounded-l-xl rounded-r-xl');
          $tr.prepend(`
            <th class="bulk-cb-cell w-11 text-center py-3 px-2">
              <input type="checkbox" class="bulk-master-cb" title="Select all rows" aria-label="Select all rows">
            </th>
          `);
        }
      });

      // Ensure body checkbox cells exist on data rows & adjust empty-state colspan
      $table.find('tbody > tr').each(function () {
        const $tr = $(this);
        const $nonCbCells = $tr.children('td:not(.bulk-cb-cell)');
        if ($nonCbCells.length === 1 && $nonCbCells.first().attr('colspan')) {
          const $emptyTd = $nonCbCells.first();
          if (!$emptyTd.attr('data-orig-colspan')) {
            const orig = parseInt($emptyTd.attr('colspan'), 10) || 1;
            $emptyTd.attr('data-orig-colspan', orig);
            $emptyTd.attr('colspan', orig + 1);
          }
          return;
        }
        if ($nonCbCells.length > 0 && !$tr.children('td.bulk-cb-cell').length) {
          $tr.prepend(`
            <td class="bulk-cb-cell w-11 text-center py-3 px-2">
              <input type="checkbox" class="bulk-row-cb" aria-label="Select row">
            </td>
          `);
        }
      });

      // Ensure tfoot alignment if present
      $table.find('tfoot > tr').each(function () {
        const $tr = $(this);
        if (!$tr.children('td.bulk-cb-cell, th.bulk-cb-cell').length) {
          $tr.prepend('<td class="bulk-cb-cell w-11"></td>');
        }
      });

      const $toolbar = getToolbarForTable($table);
      if ($toolbar.length) updateToolbarCount($toolbar, $table);
    }

    function updateToolbarCount($toolbar, $table) {
      const $rows = getSelectableRows($table);
      const total = $rows.length;
      const checked = $rows.find('td.bulk-cb-cell .bulk-row-cb:checked').length;

      if (checked > 0) {
        $toolbar.removeClass('hidden');
        $toolbar.find('.btn-table-bulk-delete').removeClass('opacity-50 cursor-not-allowed').prop('disabled', false);
        $toolbar.find('.btn-bulk-delete-label').text(`Delete (${checked})`);
      } else {
        $toolbar.addClass('hidden');
        $toolbar.find('.btn-table-bulk-delete').addClass('opacity-50 cursor-not-allowed').prop('disabled', true);
        $toolbar.find('.btn-bulk-delete-label').text('Delete');
      }

      const $selectAllLabel = $toolbar.find('.btn-bulk-select-all-label');
      if (checked === 1) {
        $selectAllLabel.text('Deselect');
        $toolbar.find('.btn-bulk-select-all').attr('title', 'Deselect row');
      } else {
        $selectAllLabel.text('Deselect All');
        $toolbar.find('.btn-bulk-select-all').attr('title', 'Deselect all rows');
      }

      const $masterCb = $table.find('thead .bulk-master-cb');
      if ($masterCb.length) {
        if (checked === 0) {
          $masterCb.prop('checked', false).prop('indeterminate', false);
        } else if (checked === total && total > 0) {
          $masterCb.prop('checked', true).prop('indeterminate', false);
        } else {
          $masterCb.prop('checked', false).prop('indeterminate', true);
        }
      }
    }

    function extractRowId(tr) {
      const $tr = $(tr);
      return $tr.attr('data-id') || $tr.find('[data-id]').first().attr('data-id') || '';
    }

    function executeTableBulkDelete($table, selectedTrs) {
      const tbodyId = $table.find('tbody').attr('id') || '';
      const count = selectedTrs.length;
      if (!count) return;

      // 1. Menu Items
      if (tbodyId === 'menu-items-tbody') {
        const ids = selectedTrs.map(extractRowId).filter(Boolean);
        const dbIds = selectedTrs.map(tr => parseInt($(tr).attr('data-db-id') || '0', 10)).filter(n => n > 0);
        $.ajax({
          url: getMenuApiUrl(),
          method: 'POST',
          dataType: 'json',
          data: {
            action: 'delete',
            ids: JSON.stringify(ids),
            db_ids: JSON.stringify(dbIds)
          },
          success: function (res) {
            if (!res || !res.success) {
              showToast((res && res.message) || 'Failed to delete selected menu items.', 'error');
              return;
            }
            const menu = Storage.get(STORAGE_KEYS.MENU, []);
            Storage.set(STORAGE_KEYS.MENU, menu.filter(m => !ids.includes(String(m.id))));
            if (window.AureliaNotifications) {
              window.AureliaNotifications.push({
                title: 'Menu Items Removed',
                description: `Deleted ${count} menu item${count > 1 ? 's' : ''} from catalog.`,
                category: 'Menu',
                module: 'Menu Management',
                recordId: `${count} items`,
                actionLabel: 'View Menu',
                actionUrl: 'menu.php',
                important: false
              });
            }
            loadMenuFromApi(true);
            syncMenuViews();
            showToast(`Deleted ${count} menu item${count > 1 ? 's' : ''} from MySQL.`, 'success');
          },
          error: function (xhr) {
            const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Error deleting selected menu items.';
            showToast(msg, 'error');
          }
        });
        return;
      }

      // 2. Orders
      if (tbodyId === 'orders-tbody') {
        const ids = selectedTrs.map(extractRowId).filter(Boolean);
        const dbIds = selectedTrs.map(tr => parseInt($(tr).attr('data-db-id') || '0', 10)).filter(n => n > 0);
        $.ajax({
          url: getOrdersApiUrl(),
          method: 'POST',
          dataType: 'json',
          data: {
            action: 'delete',
            ids: JSON.stringify(ids),
            db_ids: JSON.stringify(dbIds)
          },
          success: function (res) {
            if (res && res.success) {
              const orders = Storage.get(STORAGE_KEYS.ORDERS, []);
              Storage.set(STORAGE_KEYS.ORDERS, orders.filter(o => !ids.includes(String(o.id))));
              if (window.AureliaNotifications) {
                window.AureliaNotifications.push({
                  title: 'Orders Cancelled / Removed',
                  description: `Deleted ${count} order${count > 1 ? 's' : ''} from POS queue.`,
                  category: 'Orders',
                  module: 'Order Management',
                  recordId: `${count} orders`,
                  actionLabel: 'View Orders',
                  actionUrl: 'order.php',
                  important: true,
                  critical: true
                });
              }
              loadOrdersFromApi();
              renderSidebarBadges();
              showToast(`Deleted ${count} order${count > 1 ? 's' : ''} from MySQL.`, 'success');
            } else {
              showToast((res && res.message) || 'Failed to delete selected orders.', 'error');
            }
          },
          error: function (xhr) {
            const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Error deleting selected orders.';
            showToast(msg, 'error');
          }
        });
        return;
      }

      // 3. Customers / Guests
      if (tbodyId === 'customers-tbody') {
        const ids = selectedTrs.map(extractRowId).filter(Boolean);
        const dbIds = selectedTrs.map(tr => parseInt($(tr).attr('data-db-id') || '0', 10)).filter(n => n > 0);
        $.ajax({
          url: getCustomersApiUrl(),
          method: 'POST',
          dataType: 'json',
          data: {
            action: 'delete',
            ids: JSON.stringify(ids),
            db_ids: JSON.stringify(dbIds)
          },
          success: function (res) {
            if (!res || !res.success) {
              showToast((res && res.message) || 'Failed to delete selected guest records.', 'error');
              return;
            }
            const customers = Storage.get(STORAGE_KEYS.CUSTOMERS, []);
            Storage.set(STORAGE_KEYS.CUSTOMERS, customers.filter(c => !ids.includes(String(c.id))));
            if (window.AureliaNotifications) {
              window.AureliaNotifications.push({
                title: 'Customer Records Removed',
                description: `Removed ${count} guest record${count > 1 ? 's' : ''} from Customer Registry.`,
                category: 'Customers',
                module: 'Customer Management',
                recordId: `${count} guests`,
                actionLabel: 'View Customers',
                actionUrl: 'customer.php',
                important: true
              });
            }
            loadCustomersFromApi(true);
            syncCustomerViews();
            showToast(`Deleted ${count} guest record${count > 1 ? 's' : ''} from MySQL.`, 'success');
          },
          error: function (xhr) {
            const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Error deleting selected guest records.';
            showToast(msg, 'error');
          }
        });
        return;
      }

      // 4. Billing Details & Billings Modal
      if (tbodyId === 'billing-history-tbody' || tbodyId === 'modal-billings-tbody') {
        const ids = selectedTrs.map(extractRowId).filter(Boolean);
        const dbIds = selectedTrs.map(tr => parseInt($(tr).attr('data-db-id') || '0', 10)).filter(n => n > 0);
        $.ajax({
          url: getBillingApiUrl(),
          method: 'POST',
          dataType: 'json',
          data: {
            action: 'delete',
            ids: JSON.stringify(ids),
            db_ids: JSON.stringify(dbIds)
          },
          success: function (res) {
            if (!res || !res.success) {
              showToast((res && res.message) || 'Failed to delete selected billing records.', 'error');
              return;
            }
            const bills = Storage.get(STORAGE_KEYS.BILLS, []);
            Storage.set(STORAGE_KEYS.BILLS, bills.filter(b => !ids.includes(String(b.id))));
            if (window.AureliaNotifications) {
              window.AureliaNotifications.push({
                title: 'Bills Cancelled / Removed',
                description: `Deleted ${count} billing invoice${count > 1 ? 's' : ''} from ledger.`,
                category: 'Billing & Payments',
                module: 'Billing & Payments',
                recordId: `${count} bills`,
                actionLabel: 'View Billing',
                actionUrl: 'billing-management/billing-details.php',
                important: true,
                critical: true
              });
            }
            loadBillsFromApi(true);
            syncBillingViews();
            if (tbodyId === 'modal-billings-tbody' && typeof renderModalBillingsList === 'function') renderModalBillingsList(false);
            showToast(`Deleted ${count} billing record${count > 1 ? 's' : ''} from MySQL.`, 'success');
          },
          error: function (xhr) {
            const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Error deleting selected billing records.';
            showToast(msg, 'error');
          }
        });
        return;
      }

      // 5. Add Bill Draft Items
      if (tbodyId === 'bill-items-tbody') {
        const indices = new Set(selectedTrs.map(tr => {
          const idx = $(tr).find('[data-index]').first().attr('data-index');
          return typeof idx !== 'undefined' ? parseInt(idx, 10) : $(tr).index();
        }));
        currentBillItems = currentBillItems.filter((_, idx) => !indices.has(idx));
        renderBillDraftItems();
        calculateLiveBillTotals();
        showToast(`Removed ${count} item${count > 1 ? 's' : ''} from bill.`, 'success');
        return;
      }

      function dispatchApiBulkDelete({ apiPath, action = 'delete', ids = [], dbIds = [], extraData = {}, successMsg, errorLabel, onSuccess }) {
        const apiUrl = window.AureliaNotifications
          ? window.AureliaNotifications.resolveUrl(apiPath)
          : apiPath;
        const payload = Object.assign({
          action: action,
          ids: JSON.stringify(ids),
          db_ids: JSON.stringify(dbIds)
        }, extraData);

        $.ajax({
          url: apiUrl,
          method: 'POST',
          dataType: 'json',
          data: payload,
          success: function (res) {
            if (!res || !res.success) {
              showToast((res && res.message) || `Failed to delete selected ${errorLabel}.`, 'error');
              return;
            }
            if (typeof onSuccess === 'function') onSuccess(res);
            showToast(successMsg, 'success');
          },
          error: function (xhr) {
            const msg = (xhr.responseJSON && xhr.responseJSON.message) || `Error deleting selected ${errorLabel}.`;
            showToast(msg, 'error');
          }
        });
      }

      // 6. Staff / Employee Directory
      if (tbodyId === 'page-staff-tbody' || tbodyId === 'modal-staff-tbody') {
        const codes = selectedTrs.map(tr => extractRowId(tr) || $(tr).children('td:not(.bulk-cb-cell)').first().text().trim()).filter(Boolean);
        const dbIds = selectedTrs.map(tr => parseInt($(tr).attr('data-db-id') || '0', 10)).filter(n => n > 0);
        dispatchApiBulkDelete({
          apiPath: 'assets/api/hr.php',
          ids: dbIds,
          dbIds: dbIds,
          extraData: { codes: JSON.stringify(codes) },
          errorLabel: 'employee records',
          successMsg: `Deleted ${count} employee record${count > 1 ? 's' : ''} from MySQL.`,
          onSuccess: function () {
            const staffList = Storage.get(STORAGE_KEYS.STAFF, DEFAULT_STAFF) || DEFAULT_STAFF;
            Storage.set(STORAGE_KEYS.STAFF, staffList.filter(s => !codes.includes(String(s.id)) && !dbIds.includes(Number(s.dbId))));
            loadStaffFromApi();
            if (tbodyId === 'modal-staff-tbody' && typeof renderModalStaffList === 'function') renderModalStaffList(false);
            if (typeof animateStaffMetrics === 'function') animateStaffMetrics();
          }
        });
        return;
      }

      // 7. HR Document Templates & HR Employee List
      if (tbodyId === 'hr-templates-tbody') {
        const dbIds = selectedTrs.map(tr => parseInt(extractRowId(tr) || '0', 10)).filter(n => n > 0);
        dispatchApiBulkDelete({
          apiPath: 'assets/api/hr-document.php',
          ids: dbIds,
          dbIds: dbIds,
          errorLabel: 'HR document records',
          successMsg: `Deleted ${count} HR record${count > 1 ? 's' : ''} from MySQL.`,
          onSuccess: function () {
            if (typeof loadhrdocumentsFromApi === 'function') loadhrdocumentsFromApi();
          }
        });
        return;
      }

      // 8. Departments Table
      if (tbodyId === 'modal-dept-grid') {
        const codes = selectedTrs.map(tr => $(tr).attr('data-code') || $(tr).find('[data-code]').first().attr('data-code') || '').filter(Boolean);
        const dbIds = selectedTrs.map(tr => parseInt($(tr).attr('data-db-id') || extractRowId(tr) || '0', 10)).filter(n => n > 0);
        dispatchApiBulkDelete({
          apiPath: 'assets/api/departments.php',
          ids: dbIds,
          dbIds: dbIds,
          extraData: { codes: JSON.stringify(codes) },
          errorLabel: 'departments',
          successMsg: `Deleted ${count} department${count > 1 ? 's' : ''} from MySQL.`,
          onSuccess: function () {
            hotelDepartments = hotelDepartments.filter(d => !codes.includes(String(d.code)) && !dbIds.includes(Number(d.id)));
            saveDepartments();
            loadDepartmentsFromApi($('#modal-dept-search').val());
          }
        });
        return;
      }

      // 9. Holiday Schedule Table
      if (tbodyId === 'page-holiday-tbody') {
        const dbIds = selectedTrs.map(tr => parseInt($(tr).attr('data-db-id') || extractRowId(tr) || '0', 10)).filter(n => n > 0);
        dispatchApiBulkDelete({
          apiPath: 'assets/api/holidays.php',
          ids: dbIds,
          dbIds: dbIds,
          errorLabel: 'holidays',
          successMsg: `Deleted ${count} holiday${count > 1 ? 's' : ''} from MySQL.`,
          onSuccess: function () {
            loadHolidaysFromApi();
          }
        });
        return;
      }

      // 10. Attendance List Table
      if (tbodyId === 'page-al-tbody') {
        const dbIds = selectedTrs.map(tr => parseInt($(tr).attr('data-db-id') || extractRowId(tr) || '0', 10)).filter(n => n > 0);
        dispatchApiBulkDelete({
          apiPath: 'assets/api/attendance.php',
          ids: dbIds,
          dbIds: dbIds,
          errorLabel: 'attendance records',
          successMsg: `Deleted ${count} attendance record${count > 1 ? 's' : ''} from MySQL.`,
          onSuccess: function () {
            if (typeof window.loadAttendanceFromApi === 'function') window.loadAttendanceFromApi();
          }
        });
        return;
      }

      // 11. Salary Grades Table
      if (tbodyId === 'page-sg-tbody') {
        const dbIds = selectedTrs.map(tr => parseInt($(tr).attr('data-db-id') || extractRowId(tr) || '0', 10)).filter(n => n > 0);
        dispatchApiBulkDelete({
          apiPath: 'assets/api/payroll.php',
          action: 'delete_grade',
          ids: dbIds,
          dbIds: dbIds,
          errorLabel: 'salary grades',
          successMsg: `Deleted ${count} salary grade${count > 1 ? 's' : ''} from MySQL.`,
          onSuccess: function () {
            if (typeof window.loadSalaryGradesFromApi === 'function') window.loadSalaryGradesFromApi();
          }
        });
        return;
      }

      // 12. Leave Records Table
      if (tbodyId === 'page-emp-leave-tbody') {
        const dbIds = selectedTrs.map(tr => parseInt($(tr).attr('data-db-id') || '0', 10)).filter(n => n > 0);
        dispatchApiBulkDelete({
          apiPath: 'assets/api/leave.php',
          action: 'delete_record',
          ids: dbIds,
          dbIds: dbIds,
          errorLabel: 'leave records',
          successMsg: `Deleted ${count} leave record${count > 1 ? 's' : ''} from MySQL.`,
          onSuccess: function () {
            if (typeof window.loadLeaveCategoriesFromApi === 'function') window.loadLeaveCategoriesFromApi();
          }
        });
        return;
      }

      // 13. Leave Requests Table
      if (tbodyId === 'page-lr-tbody') {
        const dbIds = selectedTrs.map(tr => parseInt($(tr).attr('data-db-id') || '0', 10)).filter(n => n > 0);
        dispatchApiBulkDelete({
          apiPath: 'assets/api/leave.php',
          action: 'delete_request',
          ids: dbIds,
          dbIds: dbIds,
          errorLabel: 'leave requests',
          successMsg: `Deleted ${count} leave request${count > 1 ? 's' : ''} from MySQL.`,
          onSuccess: function () {
            if (typeof window.loadLeaveRequestsFromApi === 'function') window.loadLeaveRequestsFromApi();
          }
        });
        return;
      }

      // 14. Dashboard Device Activity & Modal Devices (Revoke live MySQL sessions)
      if (tbodyId === 'dashboard-recent-trans-tbody' || tbodyId === 'modal-devices-tbody') {
        const dbIds = selectedTrs.map(tr => parseInt($(tr).attr('data-db-id') || extractRowId(tr) || '0', 10)).filter(n => n > 0);
        dispatchApiBulkDelete({
          apiPath: 'assets/api/auth.php',
          action: 'revoke_session',
          ids: dbIds,
          dbIds: dbIds,
          errorLabel: 'sessions',
          successMsg: `Revoked ${count} login session${count > 1 ? 's' : ''} from MySQL.`,
          onSuccess: function (res) {
            if (res && res.revoked_current) {
              try {
                localStorage.removeItem('aurelia_session_token');
                localStorage.removeItem('aurelia_user_data');
                sessionStorage.removeItem('aurelia_session_token');
                sessionStorage.removeItem('aurelia_user_data');
              } catch (e) { }
              window.location.hash = 'login';
              window.location.reload();
              return;
            }
            loadDeviceSessionsFromApi(true);
          }
        });
        return;
      }

      showToast('Bulk delete is not enabled for this summary view.', 'warning');
    }

    function scanAndInitializeTables() {
      $('table').each(function () {
        const $tbl = $(this);
        if (!isEligibleTable($tbl)) return;
        attachBulkSelectToTable($tbl);
        syncTableCheckboxes($tbl);
      });
    }

    // Delegated Event Handlers
    $(document).on('click', '.btn-bulk-cancel', function (e) {
      e.preventDefault();
      const $toolbar = $(this).closest('.table-bulk-action-bar');
      const $table = getTableForToolbar($toolbar);
      if ($table.length) {
        const $rows = getSelectableRows($table);
        $rows.find('td.bulk-cb-cell .bulk-row-cb').prop('checked', false);
        $rows.removeClass('is-row-selected');
        updateToolbarCount($toolbar, $table);
      }
    });

    $(document).on('click', '.btn-bulk-select-all', function (e) {
      e.preventDefault();
      const $toolbar = $(this).closest('.table-bulk-action-bar');
      const $table = getTableForToolbar($toolbar);
      if (!$table.length) return;
      const $rows = getSelectableRows($table);
      const $cbs = $rows.find('td.bulk-cb-cell .bulk-row-cb');
      $cbs.prop('checked', false);
      $rows.removeClass('is-row-selected');
      updateToolbarCount($toolbar, $table);
    });

    $(document).on('change', '.bulk-master-cb', function (e) {
      e.stopPropagation();
      const $table = $(this).closest('table');
      const $toolbar = getToolbarForTable($table);
      const isChecked = $(this).is(':checked');
      const $rows = getSelectableRows($table);
      $rows.find('td.bulk-cb-cell .bulk-row-cb').prop('checked', isChecked);
      $rows.toggleClass('is-row-selected', isChecked);
      if ($toolbar.length) updateToolbarCount($toolbar, $table);
    });

    $(document).on('click', '.bulk-cb-cell', function (e) {
      e.stopPropagation();
      if (!$(e.target).is('input[type="checkbox"]')) {
        const $cb = $(this).find('input[type="checkbox"]');
        if ($cb.length) {
          $cb.prop('checked', !$cb.is(':checked')).trigger('change');
        }
      }
    });

    $(document).on('change', '.bulk-row-cb', function (e) {
      e.stopPropagation();
      const $tr = $(this).closest('tr');
      const $table = $tr.closest('table');
      const $toolbar = getToolbarForTable($table);
      $tr.toggleClass('is-row-selected', $(this).is(':checked'));
      if ($toolbar.length) updateToolbarCount($toolbar, $table);
    });

    $(document).on('click', '.btn-table-bulk-delete', function (e) {
      e.preventDefault();
      const $toolbar = $(this).closest('.table-bulk-action-bar');
      const $table = getTableForToolbar($toolbar);
      if (!$table.length) return;

      const selectedTrs = getSelectableRows($table).filter(function () {
        return $(this).find('td.bulk-cb-cell .bulk-row-cb').is(':checked');
      }).get();

      const count = selectedTrs.length;
      if (!count) {
        showToast('Please select at least one row to delete.', 'warning');
        return;
      }

      const label = count === 1 ? 'record' : 'records';
      const msg = `Are you sure you want to permanently delete ${count} selected ${label}? This action cannot be undone.`;

      const performBulkDelete = function () {
        executeTableBulkDelete($table, selectedTrs);
        scanAndInitializeTables();
        const $tb = getToolbarForTable($table);
        if ($tb.length) updateToolbarCount($tb, $table);
      };

      if (typeof openConfirmDeleteModal === 'function' && $('#modal-confirm-delete').length) {
        openConfirmDeleteModal(msg, performBulkDelete);
      } else if (window.confirm(msg)) {
        performBulkDelete();
      }
    });

    // Initial scan + fast MutationObserver so dynamically rendered/filtered tables stay synced
    scanAndInitializeTables();
    setTimeout(scanAndInitializeTables, 100);
    setTimeout(scanAndInitializeTables, 400);

    let observerTimer = null;
    if (typeof MutationObserver !== 'undefined' && document.body) {
      const bulkObserver = new MutationObserver(function () {
        if (observerTimer) clearTimeout(observerTimer);
        observerTimer = setTimeout(scanAndInitializeTables, 30);
      });
      bulkObserver.observe(document.body, { childList: true, subtree: true });
    }
  })();



});

// =========================================================================
// STICKY TOP DESKTOP HEADER (Pinned securely with opaque background)
// =========================================================================
(function initStickyHeader() {
  function applyHeaderStyles() {
    let $style = $('#app-sticky-header-styles');
    if (!$style.length) {
      $style = $('<style>', { id: 'app-sticky-header-styles' }).appendTo('head');
    }
    const style = $style[0];
    style.textContent = `
      html {
        scroll-behavior: smooth !important;
      }
      body,
      #main-app-content,
      .overflow-y-auto,
      .overflow-x-auto,
      .overflow-auto {
        scroll-behavior: smooth;
      }
      .app-sticky-header,
      #top-desktop-header {
        position: sticky !important;
        top: 0 !important;
        z-index: 50 !important;
        background: transparent !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border-bottom: 1px solid transparent !important;
        box-shadow: none !important;
        transition: background 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease, backdrop-filter 0.2s ease !important;
      }
      .app-sticky-header.is-scrolled,
      #top-desktop-header.is-scrolled {
        background: #DCE4ED !important;
        background: linear-gradient(135deg, rgba(207, 216, 227, 0.98) 0%, rgba(220, 228, 237, 0.98) 50%, rgba(208, 217, 228, 0.98) 100%) !important;
        backdrop-filter: blur(12px) !important;
        -webkit-backdrop-filter: blur(12px) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.85) !important;
        box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.08) !important;
      }
      .dark .app-sticky-header,
      .dark #top-desktop-header {
        background: transparent !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border-bottom: 1px solid transparent !important;
        box-shadow: none !important;
      }
      .dark .app-sticky-header.is-scrolled,
      .dark #top-desktop-header.is-scrolled {
        background: #14213D !important;
        background: linear-gradient(135deg, rgba(20, 33, 61, 0.98) 0%, rgba(15, 23, 42, 0.98) 100%) !important;
        backdrop-filter: blur(12px) !important;
        -webkit-backdrop-filter: blur(12px) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
        box-shadow: 0 4px 16px -2px rgba(0, 0, 0, 0.45) !important;
      }
      .dark #topbar-welcome-title {
        color: #FFFFFF !important;
      }
      .dark #topbar-welcome-title + p {
        color: #94A3B8 !important;
      }
      #user-profile-capsule {
        position: relative !important;
        z-index: 20 !important;
        pointer-events: auto !important;
        cursor: pointer !important;
      }
      #user-profile-capsule #topbar-user-avatar,
      #user-profile-capsule #topbar-user-avatar * {
        pointer-events: none !important;
      }
      #modal-user-profile {
        z-index: 90 !important;
      }
      #modal-user-profile.hidden {
        display: none !important;
      }
      #modal-user-profile:not(.hidden) {
        display: flex !important;
      }
      .dark #user-profile-capsule,
      .dark #btn-top-notifications {
        background: rgba(30, 41, 59, 0.88) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
        box-shadow: 0 4px 16px -2px rgba(0, 0, 0, 0.45) !important;
      }
      .dark #topbar-welcome-title {
        color: #FFFFFF !important;
      }
      .dark #topbar-welcome-title + p {
        color: #94A3B8 !important;
      }
      #user-profile-capsule {
        position: relative !important;
        z-index: 20 !important;
        pointer-events: auto !important;
        cursor: pointer !important;
      }
      #user-profile-capsule #topbar-user-avatar,
      #user-profile-capsule #topbar-user-avatar * {
        pointer-events: none !important;
      }
      #modal-user-profile {
        z-index: 90 !important;
      }
      #modal-user-profile.hidden {
        display: none !important;
      }
      #modal-user-profile:not(.hidden) {
        display: flex !important;
      }
      .dark #user-profile-capsule,
      .dark #btn-top-notifications {
        background: rgba(30, 41, 59, 0.88) !important;
        border-color: rgba(255, 255, 255, 0.15) !important;
        color: #F8FAFC !important;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.35) !important;
      }
      .dark #user-profile-capsule:hover,
      .dark #btn-top-notifications:hover {
        background: rgba(51, 65, 85, 0.94) !important;
        border-color: rgba(252, 163, 17, 0.6) !important;
      }
      table th,
      table thead th {
        text-align: left !important;
      }
      select.order-status-inline-change,
      select.order-status-inline-change:focus,
      select.order-status-inline-change:active,
      select.order-status-inline-change[data-status],
      select.order-status-inline-change[data-status]:focus,
      .dark select.order-status-inline-change,
      .dark select.order-status-inline-change:focus,
      .dark select.order-status-inline-change[data-status],
      .dark select.order-status-inline-change[data-status]:focus {
        border-radius: 9999px !important;
        padding-left: 0.85rem !important;
        padding-right: 1.85rem !important;
        padding-top: 0.25rem !important;
        padding-bottom: 0.25rem !important;
        background-color: #FFFFFF !important;
        background-repeat: no-repeat !important;
        background-position: right 0.55rem center !important;
        background-size: 1.1em 1.1em !important;
        font-weight: 700 !important;
        font-size: 11.5px !important;
        border-width: 1.5px !important;
        border-style: solid !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05) !important;
        transition: all 0.15s ease-in-out !important;
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
        appearance: none !important;
        cursor: pointer !important;
        outline: none !important;
      }
      select.order-status-inline-change:hover {
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08) !important;
        transform: translateY(-0.5px);
      }
      select.order-status-inline-change[data-status="completed"],
      select.order-status-inline-change[data-status="completed"]:focus,
      .dark select.order-status-inline-change[data-status="completed"],
      .dark select.order-status-inline-change[data-status="completed"]:focus {
        background-color: #FFFFFF !important;
        border-color: #15803d !important;
        color: #15803d !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%2315803d' stroke-linecap='round' stroke-linejoin='round' stroke-width='2.2' d='M6 8l4 4 4-4'/%3e%3c/svg%3e") !important;
      }
      select.order-status-inline-change[data-status="cancelled"],
      select.order-status-inline-change[data-status="cancelled"]:focus,
      .dark select.order-status-inline-change[data-status="cancelled"],
      .dark select.order-status-inline-change[data-status="cancelled"]:focus {
        background-color: #FFFFFF !important;
        border-color: #b91c1c !important;
        color: #b91c1c !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23b91c1c' stroke-linecap='round' stroke-linejoin='round' stroke-width='2.2' d='M6 8l4 4 4-4'/%3e%3c/svg%3e") !important;
      }
      select.order-status-inline-change[data-status="preparing"],
      select.order-status-inline-change[data-status="preparing"]:focus,
      .dark select.order-status-inline-change[data-status="preparing"],
      .dark select.order-status-inline-change[data-status="preparing"]:focus {
        background-color: #FFFFFF !important;
        border-color: #ca8a04 !important;
        color: #ca8a04 !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23ca8a04' stroke-linecap='round' stroke-linejoin='round' stroke-width='2.2' d='M6 8l4 4 4-4'/%3e%3c/svg%3e") !important;
      }
      select.order-status-inline-change[data-status="pending"],
      select.order-status-inline-change[data-status="pending"]:focus,
      .dark select.order-status-inline-change[data-status="pending"],
      .dark select.order-status-inline-change[data-status="pending"]:focus {
        background-color: #FFFFFF !important;
        border-color: #ea580c !important;
        color: #ea580c !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23ea580c' stroke-linecap='round' stroke-linejoin='round' stroke-width='2.2' d='M6 8l4 4 4-4'/%3e%3c/svg%3e") !important;
      }
      select.order-status-inline-change[data-status="served"],
      select.order-status-inline-change[data-status="served"]:focus,
      .dark select.order-status-inline-change[data-status="served"],
      .dark select.order-status-inline-change[data-status="served"]:focus {
        background-color: #FFFFFF !important;
        border-color: #0284c7 !important;
        color: #0284c7 !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%230284c7' stroke-linecap='round' stroke-linejoin='round' stroke-width='2.2' d='M6 8l4 4 4-4'/%3e%3c/svg%3e") !important;
      }
      select.order-status-inline-change option {
        background-color: #FFFFFF !important;
        color: #1E293B !important;
      }
      .dark select.order-status-inline-change option {
        background-color: #1E293B !important;
        color: #F8FAFC !important;
      }
    `;

    const $hdr = $('#top-desktop-header').length ? $('#top-desktop-header') : $('.app-sticky-header').first();
    if ($hdr.length) {
      $hdr.addClass('app-sticky-header');
    }
    updateHeaderScrollState();
  }

  function updateHeaderScrollState() {
    const $hdr = $('#top-desktop-header').length ? $('#top-desktop-header') : $('.app-sticky-header').first();
    if (!$hdr.length) return;
    const $mainEl = $('#main-app-content');
    const scrollTop = Math.max(
      $(window).scrollTop() || 0,
      document.documentElement ? document.documentElement.scrollTop : 0,
      document.body ? document.body.scrollTop : 0,
      $mainEl.length ? $mainEl[0].scrollTop : 0
    );
    $hdr.toggleClass('is-scrolled', scrollTop > 4);
  }

  if (!window.__aureliaStickyHeaderScrollBound) {
    window.__aureliaStickyHeaderScrollBound = true;
    $(window)
      .on('scroll resize', updateHeaderScrollState)
      .on('hashchange', () => setTimeout(updateHeaderScrollState, 30))
      .on('load', updateHeaderScrollState);
  }

  $(function () {
    applyHeaderStyles();
    const $mainEl = $('#main-app-content');
    if ($mainEl.length && !$mainEl.data('aureliaScrollBound')) {
      $mainEl.data('aureliaScrollBound', true).on('scroll', updateHeaderScrollState);
    }
  });
})();

// =========================================================================
// INSTANT ZERO-DELAY HOVER TOOLTIPS & INSTANT SIDEBAR HOVER HIGHLIGHT
// =========================================================================
(function initInstantTooltips() {
  function setup() {
    if (!document.body) return;

    let $style = $('#aurelia-instant-tooltip-styles');
    if (!$style.length) {
      $style = $('<style>', { id: 'aurelia-instant-tooltip-styles' }).appendTo('head');
    }
    const style = $style[0];
    style.textContent = `
      /* Instant 0ms hover response for sidebar navigation links */
      #app-sidebar .Aurelia-nav-item,
      #app-sidebar .aurelia-nav-item,
      #app-sidebar .finset-nav-item,
      #app-sidebar .Aurelia-nav-item svg,
      #app-sidebar .aurelia-nav-item svg,
      #app-sidebar .finset-nav-item svg,
      #app-sidebar .hr-sub-item,
      #app-sidebar .dept-sub-item,
      #app-sidebar #btn-sidebar-help,
      #app-sidebar #btn-sidebar-help svg,
      #app-sidebar #btn-sidebar-logout,
      #app-sidebar #btn-sidebar-logout svg {
        transition: none !important;
      }

      /* Instant floating tooltip (0ms delay, portal outside overflow containers) */
      #aurelia-instant-tooltip {
        position: fixed;
        top: 0;
        left: 0;
        z-index: 999999;
        pointer-events: none;
        display: none;
        width: max-content;
        max-width: 280px;
        padding: 4px 9px;
        border-radius: 6px;
        background: #1B1E28;
        color: #F8FAFC;
        border: 1px solid rgba(255, 255, 255, 0.28);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.28);
        font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, sans-serif;
        font-size: 11.5px;
        font-weight: 500;
        line-height: 1.35;
        letter-spacing: 0.01em;
        white-space: normal;
        word-break: break-word;
        user-select: none;
        transition: none !important;
      }
    `;

    let $tipEl = $('#aurelia-instant-tooltip');
    if (!$tipEl.length) {
      $tipEl = $('<div>', { id: 'aurelia-instant-tooltip', role: 'tooltip' }).appendTo('body');
    }
    const tipEl = $tipEl[0];

    let activeTrigger = null;

    function migrateTitleAttr(el) {
      if (!el || el.nodeType !== 1) return '';
      const $el = $(el);
      const tag = (el.tagName || '').toUpperCase();
      if (tag === 'IFRAME' || tag === 'TITLE') return '';
      const raw = $el.attr('title');
      if (raw !== undefined) {
        $el.removeAttr('title');
        if (raw && raw.trim()) {
          const clean = raw.trim();
          $el.attr('data-instant-tooltip', clean);
          if (!$el.attr('aria-label') && !$.trim($el.text())) {
            $el.attr('aria-label', clean);
          }
          if (el === activeTrigger && $tipEl.css('display') === 'block') {
            $tipEl.text(clean);
          }
        }
      }
      return $el.attr('data-instant-tooltip') || '';
    }

    function migrateAllTitles(root) {
      const $root = root ? $(root) : $(document);
      $root.find('[title]:not(iframe)').each(function () {
        migrateTitleAttr(this);
      });
    }

    migrateAllTitles(document);

    if (typeof MutationObserver !== 'undefined') {
      const observer = new MutationObserver(function (mutations) {
        for (let i = 0; i < mutations.length; i++) {
          const m = mutations[i];
          if (m.type === 'attributes' && m.attributeName === 'title' && m.target) {
            migrateTitleAttr(m.target);
          } else if (m.addedNodes && m.addedNodes.length) {
            for (let j = 0; j < m.addedNodes.length; j++) {
              const node = m.addedNodes[j];
              if (node.nodeType === 1) {
                if (node.hasAttribute && node.hasAttribute('title')) {
                  migrateTitleAttr(node);
                }
                migrateAllTitles(node);
              }
            }
          }
        }
      });
      observer.observe(document.body, {
        childList: true,
        subtree: true,
        attributes: true,
        attributeFilter: ['title']
      });
    }

    function positionTooltip(clientX, clientY, anchorEl) {
      if (!tipEl || tipEl.style.display === 'none') return;
      const pad = 8;
      const tipW = tipEl.offsetWidth;
      const tipH = tipEl.offsetHeight;
      let left;
      let top;

      if (typeof clientX === 'number' && typeof clientY === 'number' && (clientX !== 0 || clientY !== 0)) {
        left = clientX + 12;
        top = clientY + 18;
      } else if (anchorEl) {
        const rect = anchorEl.getBoundingClientRect();
        left = rect.left + Math.min(rect.width * 0.5, 40);
        top = rect.bottom + 6;
      } else {
        return;
      }

      if (left + tipW > window.innerWidth - pad) {
        left = Math.max(pad, window.innerWidth - tipW - pad);
      }
      if (left < pad) left = pad;

      if (top + tipH > window.innerHeight - pad) {
        const fallbackY = (typeof clientY === 'number' && clientY !== 0)
          ? clientY - tipH - 10
          : (anchorEl ? anchorEl.getBoundingClientRect().top - tipH - 6 : pad);
        top = Math.max(pad, fallbackY);
      }
      if (top < pad) top = pad;

      tipEl.style.transform = `translate3d(${Math.round(left)}px, ${Math.round(top)}px, 0)`;
    }

    function showTooltip(trigger, clientX, clientY) {
      if (!trigger) return;
      const text = migrateTitleAttr(trigger) || trigger.getAttribute('data-instant-tooltip') || '';
      if (!text) {
        hideTooltip();
        return;
      }
      activeTrigger = trigger;
      tipEl.textContent = text;
      tipEl.style.display = 'block';
      positionTooltip(clientX, clientY, trigger);
    }

    function hideTooltip() {
      activeTrigger = null;
      if ($tipEl.length) {
        $tipEl.css('display', 'none');
      }
    }

    $(document)
      .on('mouseover', '[data-instant-tooltip], [title]:not(iframe)', function (e) {
        showTooltip(this, e.clientX, e.clientY);
      })
      .on('mousemove', function (e) {
        if (!activeTrigger) return;
        positionTooltip(e.clientX, e.clientY, activeTrigger);
      })
      .on('mouseout', '[data-instant-tooltip], [title]:not(iframe)', function (e) {
        const $next = e.relatedTarget ? $(e.relatedTarget).closest('[data-instant-tooltip], [title]:not(iframe)') : $();
        const nextTrigger = $next.length ? $next[0] : null;
        if (nextTrigger !== activeTrigger) {
          if (nextTrigger) {
            showTooltip(nextTrigger, e.clientX, e.clientY);
          } else {
            hideTooltip();
          }
        }
      })
      .on('focusin', '[data-instant-tooltip], [title]:not(iframe)', function () {
        if ($(this).is(':focus-visible')) {
          showTooltip(this, 0, 0);
        }
      })
      .on('focusout mousedown', hideTooltip)
      .on('keydown', function (e) {
        if (e.key === 'Escape') hideTooltip();
      });

    $(window).on('blur scroll', hideTooltip);
    $('#main-app-content, .overflow-y-auto').on('scroll', hideTooltip);
  }

  $(setup);
})();

// =========================================================================
// UNIVERSAL 3D MAGNIFYING GLASS SEARCH ICON ENGINE
// =========================================================================
function applyUniversalSearchIcons() {
  try {
    const $searchInputs = $(
      'input[id*="search" i], input[id*="Search"], input[placeholder*="search" i], input[placeholder*="Search"], input[type="search"]'
    );
    $searchInputs.each(function () {
      const $inp = $(this).addClass('aurelia-search-input');
      const $parent = $inp.parent();
      if ($parent.length) {
        $parent.children('svg').add($parent.children('div').children('svg'))
          .css({ display: 'none', opacity: '0', visibility: 'hidden' })
          .attr('aria-hidden', 'true');
      }
    });
  } catch (e) {
    console.warn('applyUniversalSearchIcons error:', e);
  }
}

// Run on ready and observe DOM for search inputs in modals
applyUniversalSearchIcons();
$(document).ready(function () {
  applyUniversalSearchIcons();
  setTimeout(applyUniversalSearchIcons, 100);
  setTimeout(applyUniversalSearchIcons, 500);
});

if (typeof window !== 'undefined' && window.MutationObserver) {
  const aureliaSearchObserver = new MutationObserver(function (mutations) {
    let shouldCheck = false;
    for (let i = 0; i < mutations.length; i++) {
      const added = mutations[i].addedNodes;
      if (added && added.length > 0) {
        for (let j = 0; j < added.length; j++) {
          if (added[j].nodeType === 1) {
            shouldCheck = true;
            break;
          }
        }
      }
      if (shouldCheck) break;
    }
    if (shouldCheck) {
      applyUniversalSearchIcons();
    }
  });
  $(function () {
    if (document.body) {
      aureliaSearchObserver.observe(document.body, { childList: true, subtree: true });
    }
  });
}

// =========================================================================
// UNIVERSAL EDITABLE BRAND NAME & DYNAMIC LOGO ENGINE
// =========================================================================
(function initBrandCustomizationEngine() {
  const BRAND_STORAGE_KEY = 'aurelia_custom_brand_name';
  const LOGO_IMG_STORAGE_KEY = 'aurelia_custom_brand_logo_img';
  const HOTEL_INFO_STORAGE_KEY = 'aurelia_hotel_info';
  const DEFAULT_BRAND_NAME = 'AURELIA';

  function getSavedHotelInfo() {
    try {
      const raw = localStorage.getItem(HOTEL_INFO_STORAGE_KEY);
      if (raw) {
        const parsed = JSON.parse(raw);
        if (parsed && typeof parsed === 'object') {
          const parsedGst = parseFloat(parsed.gstRate);
          return {
            ...parsed,
            gstRate: (Number.isFinite(parsedGst) && parsedGst >= 0 && parsedGst <= 100) ? Math.round(parsedGst * 100) / 100 : 5
          };
        }
      }
    } catch (e) { }
    const currentBrand = getSavedBrandName();
    return {
      hotelName: currentBrand === 'AURELIA' ? 'Hotel Aurelia' : currentBrand,
      gstin: '29AABCU9603R1Z7',
      gstRate: 5,
      posCounter: 'Counter 01 - Executive Front Desk'
    };
  }

  function saveHotelInfo(data) {
    try {
      localStorage.setItem(HOTEL_INFO_STORAGE_KEY, JSON.stringify(data));
    } catch (e) {
      console.error('Error saving hotel info:', e);
    }
  }

  function syncHotelInfoUI() {
    const info = getSavedHotelInfo();
    $('#input-hotel-info-name').each(function () {
      if (!$(this).is(':focus')) $(this).val(info.hotelName || '');
    });
    $('#input-hotel-info-gstin').each(function () {
      if (!$(this).is(':focus')) $(this).val(info.gstin || '');
    });
    $('#input-hotel-info-gst-rate').each(function () {
      if (!$(this).is(':focus')) $(this).val(info.gstRate !== undefined ? info.gstRate : 5);
    });
    $('#input-hotel-info-pos').each(function () {
      if (!$(this).is(':focus')) $(this).val(info.posCounter || '');
    });
  }

  function saveHotelInfoFromCard() {
    const $nameInput = $('#input-hotel-info-name');
    const $gstinInput = $('#input-hotel-info-gstin');
    const $gstRateInput = $('#input-hotel-info-gst-rate');
    const $posInput = $('#input-hotel-info-pos');

    const rawName = $nameInput.length ? ($nameInput.val() || '') : '';
    const cleanHotelName = rawName.trim();
    const gstin = $gstinInput.length ? $.trim($gstinInput.val()) : '';
    const pos = $posInput.length ? $.trim($posInput.val()) : '';

    let gstRate = getSavedHotelInfo().gstRate;
    if ($gstRateInput.length) {
      const rawGst = $.trim($gstRateInput.val());
      const parsedGst = parseFloat(rawGst);
      if (rawGst === '' || isNaN(parsedGst) || parsedGst < 0 || parsedGst > 100) {
        if (typeof window.showToast === 'function') {
          window.showToast('Please enter a valid GST percentage between 0 and 100.', 'error');
        }
        $gstRateInput.focus();
        return;
      }
      gstRate = Math.round(parsedGst * 100) / 100;
      $gstRateInput.val(gstRate);
    }

    const newInfo = {
      hotelName: cleanHotelName || DEFAULT_BRAND_NAME,
      gstin: gstin || '29AABCU9603R1Z7',
      gstRate: gstRate,
      posCounter: pos || 'Counter 01 - Executive Front Desk'
    };
    saveHotelInfo(newInfo);
    if (window.AureliaSettingsApi) {
      window.AureliaSettingsApi.sync(HOTEL_INFO_STORAGE_KEY, JSON.stringify(newInfo));
    }
    try {
      window.dispatchEvent(new CustomEvent('aurelia:gst-rate-updated', { detail: { gstRate } }));
    } catch (evErr) { }

    // Sync hotel name across the branding engine (Card 1, sidebar, mobile header, page title)
    if (cleanHotelName) {
      const finalBrandName = cleanHotelName.toUpperCase();
      try {
        localStorage.setItem(BRAND_STORAGE_KEY, finalBrandName);
      } catch (e) { }
      if (window.AureliaSettingsApi) {
        window.AureliaSettingsApi.sync(BRAND_STORAGE_KEY, finalBrandName);
      }
      applyBrandName(finalBrandName, false);
    }

    if (typeof window.showToast === 'function') {
      window.showToast('Hotel information and branding saved successfully!', 'success');
    }
    if (window.AureliaNotifications) {
      window.AureliaNotifications.push({
        title: 'Hotel Information Updated',
        description: `Updated property details: ${newInfo.hotelName} (GSTIN: ${newInfo.gstin}).`,
        category: 'System',
        module: 'Hotel Settings',
        recordId: newInfo.gstin,
        actionLabel: 'View Settings',
        actionUrl: 'index.php#settings',
        important: true,
        dedupeKey: `hotel-info-${newInfo.hotelName}-${newInfo.gstin}-${newInfo.posCounter}`
      });
    }
  }

  function getCustomLogoImage() {
    try {
      return localStorage.getItem(LOGO_IMG_STORAGE_KEY) || null;
    } catch (e) {
      return null;
    }
  }

  function saveCustomLogoImage(dataUrl) {
    try {
      if (dataUrl) {
        localStorage.setItem(LOGO_IMG_STORAGE_KEY, dataUrl);
      } else {
        localStorage.removeItem(LOGO_IMG_STORAGE_KEY);
      }
      if (window.AureliaSettingsApi) {
        window.AureliaSettingsApi.sync(LOGO_IMG_STORAGE_KEY, dataUrl || '');
      }
    } catch (e) {
      console.error('Error saving custom logo image:', e);
    }
  }

  function getActiveCardBorderColor() {
    try {
      const raw = localStorage.getItem('aurelia_theme_settings');
      if (raw) {
        const parsed = JSON.parse(raw);
        if (parsed.cardBorder) return parsed.cardBorder.toUpperCase();
      }
    } catch (e) { }
    return '#FCA311';
  }

  function isLightColor(color) {
    try {
      let r = 0, g = 0, b = 0;
      if (!color) return false;
      if (color.startsWith('#')) {
        let hex = color.replace('#', '');
        if (hex.length === 3) hex = hex.split('').map(c => c + c).join('');
        r = parseInt(hex.substring(0, 2), 16);
        g = parseInt(hex.substring(2, 4), 16);
        b = parseInt(hex.substring(4, 6), 16);
      }
      return (0.2126 * r + 0.7152 * g + 0.0722 * b) > 165;
    } catch (e) {
      return false;
    }
  }

  function getSavedBrandName() {
    try {
      const saved = localStorage.getItem(BRAND_STORAGE_KEY);
      if (saved && saved.trim()) {
        return saved.trim();
      }
    } catch (e) { }
    return DEFAULT_BRAND_NAME;
  }

  function escapeAttr(str) {
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;');
  }

  function updateFavicon(brandName, cardBorderColor) {
    try {
      const customImg = getCustomLogoImage();
      let faviconUrl = '';
      let isSvg = false;

      if (customImg) {
        faviconUrl = customImg;
        isSvg = customImg.startsWith('data:image/svg');
      } else {
        const cleanName = (brandName || getSavedBrandName()).trim();
        const isDefault = cleanName.toUpperCase() === DEFAULT_BRAND_NAME;
        const initial = (cleanName.charAt(0) || 'A').toUpperCase();
        const logoBg = (cardBorderColor || getActiveCardBorderColor()).toUpperCase();
        const isLight = isLightColor(logoBg);
        const accentColor = isLight ? '#14213D' : '#FFFFFF';
        const pearlFill = isLight ? (logoBg === '#FFFFFF' ? '#FCA311' : '#FFFFFF') : '#FCA311';

        let rawSvg = '';
        if (isDefault) {
          rawSvg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200"><circle cx="100" cy="100" r="95" fill="${logoBg}"/><circle cx="100" cy="100" r="86" fill="none" stroke="${accentColor}" stroke-width="2.2"/><path d="M58 162 L100 46 L142 162" fill="none" stroke="${accentColor}" stroke-width="8" stroke-linecap="round" stroke-linejoin="round"/><line x1="71" y1="126" x2="129" y2="126" stroke="${accentColor}" stroke-width="6" stroke-linecap="round"/><circle cx="100" cy="104" r="8.5" fill="${pearlFill}"/></svg>`;
        } else {
          rawSvg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200"><circle cx="100" cy="100" r="95" fill="${logoBg}"/><circle cx="100" cy="100" r="86" fill="none" stroke="${accentColor}" stroke-width="2.2"/><text x="100" y="110" text-anchor="middle" dominant-baseline="central" fill="${accentColor}" font-family="'Cormorant Garamond', Georgia, serif" font-weight="700" font-size="115">${escapeAttr(initial)}</text></svg>`;
        }

        faviconUrl = 'data:image/svg+xml,' + encodeURIComponent(rawSvg);
        isSvg = true;
      }

      // Remove old icon elements to force instant browser tab repaint
      $("link[rel*='icon']").remove();

      const $iconLink = $('<link>', { rel: 'icon', href: faviconUrl });
      if (isSvg) $iconLink.attr('type', 'image/svg+xml');
      $iconLink.appendTo('head');

      $('<link>', { rel: 'apple-touch-icon', href: faviconUrl }).appendTo('head');
    } catch (err) {
      console.error('Favicon update error:', err);
    }
  }

  function syncAuthBrandingUI(brandName, cardBorderColor, customLogo) {
    const cleanName = (brandName || getSavedBrandName()).trim();
    const logoBg = (cardBorderColor || getActiveCardBorderColor()).toUpperCase();
    const customImg = customLogo !== undefined ? customLogo : getCustomLogoImage();
    const isDefault = cleanName.toUpperCase() === DEFAULT_BRAND_NAME;
    const initial = (cleanName.charAt(0) || 'A').toUpperCase();
    const isLight = isLightColor(logoBg);
    const accentColor = isLight ? '#14213D' : '#FFFFFF';
    const pearlFill = isLight ? (logoBg === '#FFFFFF' ? '#FCA311' : '#FFFFFF') : '#FCA311';

    let svgHtml = '';
    if (isDefault) {
      svgHtml = `
          <svg id="auth-logo-mark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200" class="w-full h-full object-contain" role="img" aria-label="Aurelia Emblem">
            <circle cx="100" cy="100" r="95" fill="${logoBg}"/>
            <circle cx="100" cy="100" r="86" fill="none" stroke="${accentColor}" stroke-width="2.2"/>
            <path d="M58 162 L100 46 L142 162" fill="none" stroke="${accentColor}" stroke-width="8" stroke-linecap="round" stroke-linejoin="round"/>
            <line x1="71" y1="126" x2="129" y2="126" stroke="${accentColor}" stroke-width="6" stroke-linecap="round"/>
            <circle cx="100" cy="104" r="8.5" fill="${pearlFill}"/>
          </svg>
        `;
    } else {
      svgHtml = `
          <svg id="auth-logo-mark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200" class="w-full h-full object-contain" role="img" aria-label="${escapeAttr(cleanName)} Emblem">
            <circle cx="100" cy="100" r="95" fill="${logoBg}"/>
            <circle cx="100" cy="100" r="86" fill="none" stroke="${accentColor}" stroke-width="2.2"/>
            <text x="100" y="110" text-anchor="middle" dominant-baseline="central" fill="${accentColor}" font-family="'Cormorant Garamond', Georgia, serif" font-weight="700" font-size="115">${escapeAttr(initial)}</text>
          </svg>
        `;
    }

    $('#auth-container').each(function () {
      const $authBox = $(this);

      // 1. Auth logo emblem or image
      $authBox.find('img, svg').each(function () {
        const $el = $(this);
        const src = $el.attr('src') || '';
        const aria = $el.attr('aria-label') || '';
        if ((src && (src.includes('aurelia-mark') || src.startsWith('data:image'))) || $el.attr('id') === 'auth-logo-mark' || aria.includes('Emblem')) {
          if (customImg) {
            if ($el.is('img')) {
              $el.attr({ src: customImg, alt: escapeAttr(cleanName) + ' Logo', 'class': 'w-full h-full object-cover rounded-full' });
            } else {
              $el.replaceWith($('<img>', {
                id: 'auth-logo-mark',
                src: customImg,
                alt: escapeAttr(cleanName) + ' Logo',
                'class': 'w-full h-full object-cover rounded-full'
              }));
            }
          } else {
            $el.replaceWith($('<div>', { 'class': 'w-full h-full flex items-center justify-center' }).html(svgHtml));
          }
        }
      });

      // 2. Auth top-bar brand title (e.g. "SURELIA")
      $authBox.find('span').each(function () {
        const $sp = $(this);
        const style = $sp.attr('style') || '';
        const txt = $.trim($sp.text()).toUpperCase();
        if (style.includes('Cormorant Garamond') || $sp.attr('data-auth-brand-name') === 'true') {
          $sp.attr('data-auth-brand-name', 'true').text(cleanName);
        } else if (txt.includes('LUXURY POS') || $sp.attr('data-luxury-badge') === 'true') {
          $sp.attr('data-luxury-badge', 'true').text(`${cleanName} Luxury POS`);
        } else if (txt.includes('STAFF') && (txt.includes('JOIN') || $sp.attr('data-join-badge') === 'true')) {
          $sp.attr('data-join-badge', 'true').text(`Join ${cleanName} Staff`);
        }
      });

      // 3. Login submit button: "Sign In to [cleanName]"
      $authBox.find('#btn-login-submit > span').text(`Sign In to ${cleanName}`);

      // 4. Register subtitle
      const $regSubtitle = $authBox.find('#auth-card-register p');
      if ($regSubtitle.length && $regSubtitle.text().includes('operations')) {
        $regSubtitle.html(`Register a new profile for ${escapeAttr(cleanName)} Hotel &amp; Restaurant operations.`);
      }

      // 5. Terms & Privacy disclaimers
      $authBox.find('p, span').each(function () {
        const $el = $(this);
        if ($el.text().includes('Hotel Management') || $el.attr('data-terms-disclaimer') === 'true') {
          $el.attr('data-terms-disclaimer', 'true').html(`By clicking Sign In or Google, you agree to ${escapeAttr(cleanName)} Hotel Management <span class="underline">Terms &amp; Conditions</span> and <span class="underline">Privacy Policy</span>.`);
        } else if ($el.text().includes('Terms of Service & privacy') || $el.attr('data-reg-terms') === 'true') {
          $el.attr('data-reg-terms', 'true').text(`I agree to the ${cleanName} Terms of Service & privacy confidentiality policy.`);
        }
      });
    });
  }

  window.syncAuthBrandingUI = syncAuthBrandingUI;
  window.getSavedBrandName = getSavedBrandName;

  function renderBrandLogo(brandName, cardBorderColor) {
    const cleanName = (brandName || getSavedBrandName()).trim();
    const isDefault = cleanName.toUpperCase() === DEFAULT_BRAND_NAME;
    const initial = (cleanName.charAt(0) || 'A').toUpperCase();
    const logoBg = (cardBorderColor || getActiveCardBorderColor()).toUpperCase();
    const isLight = isLightColor(logoBg);
    const accentColor = isLight ? '#14213D' : '#FFFFFF';
    const pearlFill = isLight ? (logoBg === '#FFFFFF' ? '#FCA311' : '#FFFFFF') : '#FCA311';

    const customImg = getCustomLogoImage();

    // Toggle remove button on the branding card
    $('#btn-remove-brand-logo').toggleClass('hidden', !customImg);

    if (customImg) {
      // Render custom uploaded image across Desktop Sidebar, Settings Card, Mobile Header and Mobile Drawer
      const sidebarHtml = `<img id="sidebar-logo-mark" src="${customImg}" alt="${escapeAttr(cleanName)} Logo" class="w-11 h-11 rounded-full object-cover shadow-sm">`;
      $('#sidebar-logo-container').html(sidebarHtml);

      const cardHtml = `<img src="${customImg}" alt="${escapeAttr(cleanName)} Logo" class="w-14 h-14 rounded-full object-cover shadow-sm">`;
      $('#branding-card-logo-container').html(cardHtml);

      // Mobile header and mobile drawer
      $('#app-mobile-header img, #mobile-user-menu-drawer img').each(function () {
        const $img = $(this);
        const src = $img.attr('src') || '';
        if ((src && (src.includes('aurelia-mark') || src.startsWith('data:image'))) || $img.attr('id') === 'sidebar-logo-mark') {
          $img.attr({ src: customImg, alt: escapeAttr(cleanName) + ' Logo' })
            .removeClass('object-contain')
            .addClass('object-cover');
        }
      });
      $('#app-mobile-header svg, #mobile-user-menu-drawer svg').each(function () {
        const $svg = $(this);
        const aria = $svg.attr('aria-label') || '';
        if ($svg.attr('id') === 'sidebar-logo-mark' || aria.includes('Emblem')) {
          $svg.replaceWith($('<img>', {
            id: 'sidebar-logo-mark',
            src: customImg,
            alt: escapeAttr(cleanName) + ' Logo',
            'class': 'w-full h-full rounded-full object-cover shadow-xs'
          }));
        }
      });
    } else {
      let svgHtml = '';
      if (isDefault) {
        // Exact Default Aurelia Medallion Emblem with stylized A and white pearl dot
        svgHtml = `
            <svg id="sidebar-logo-mark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200" class="w-11 h-11 rounded-full object-contain" role="img" aria-label="Aurelia Emblem">
              <circle cx="100" cy="100" r="95" fill="${logoBg}"/>
              <circle cx="100" cy="100" r="86" fill="none" stroke="${accentColor}" stroke-width="2.2"/>
              <path d="M58 162 L100 46 L142 162" fill="none" stroke="${accentColor}" stroke-width="8" stroke-linecap="round" stroke-linejoin="round"/>
              <line x1="71" y1="126" x2="129" y2="126" stroke="${accentColor}" stroke-width="6" stroke-linecap="round"/>
              <circle cx="100" cy="104" r="8.5" fill="${pearlFill}"/>
            </svg>
          `;
      } else {
        // Dynamic First Alphabet Emblem retaining exact circular gold/navy medallion and brand serif
        svgHtml = `
            <svg id="sidebar-logo-mark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200" class="w-11 h-11 rounded-full object-contain" role="img" aria-label="${escapeAttr(cleanName)} Emblem">
              <circle cx="100" cy="100" r="95" fill="${logoBg}"/>
              <circle cx="100" cy="100" r="86" fill="none" stroke="${accentColor}" stroke-width="2.2"/>
              <text x="100" y="110" text-anchor="middle" dominant-baseline="central" fill="${accentColor}" font-family="'Cormorant Garamond', Georgia, serif" font-weight="700" font-size="115">${escapeAttr(initial)}</text>
            </svg>
          `;
      }

      $('#sidebar-logo-container').html(svgHtml);
      $('#branding-card-logo-container').html(svgHtml.replace(/w-11 h-11/g, 'w-14 h-14'));

      // Also update mobile header and mobile drawer emblems (Responsive Mobile)
      $('#app-mobile-header img, #mobile-user-menu-drawer img').each(function () {
        const $img = $(this);
        const src = $img.attr('src') || '';
        if ((src && (src.includes('aurelia-mark') || src.startsWith('data:image'))) || $img.attr('id') === 'sidebar-logo-mark') {
          const cleanCls = ($img.attr('class') || '').replace(/object-cover|object-contain/g, '').trim() + ' flex items-center justify-center';
          $img.replaceWith($('<div>', { 'class': cleanCls }).html(svgHtml.replace(/w-11 h-11/g, 'w-full h-full')));
        }
      });
      $('#app-mobile-header svg, #mobile-user-menu-drawer svg').each(function () {
        const $svg = $(this);
        const aria = $svg.attr('aria-label') || '';
        if ($svg.attr('id') === 'sidebar-logo-mark' || aria.includes('Emblem')) {
          $svg.replaceWith(svgHtml.replace(/w-11 h-11/g, 'w-full h-full'));
        }
      });
    }

    // Update mobile header and drawer brand title texts
    $('#app-mobile-header span, #mobile-user-menu-drawer span').each(function () {
      const $sp = $(this);
      const txt = $.trim($sp.text()).toUpperCase();
      if (txt === 'AURELIA' || $sp.attr('data-brand-synced') === 'true') {
        $sp.attr('data-brand-synced', 'true').text(cleanName);
      }
    });

    // Always update browser tab favicon with matching card border color or custom logo
    updateFavicon(cleanName, logoBg);

    // Sync Auth / Login Stage branding (Emblem/Logo + Brand Name + Buttons)
    syncAuthBrandingUI(cleanName, logoBg, customImg);
  }

  window.renderBrandLogo = renderBrandLogo;
  window.updateFavicon = updateFavicon;

  function updateDocumentTitle(brandName) {
    try {
      const cleanName = (brandName || DEFAULT_BRAND_NAME).trim();
      if (!document.title) return;
      if (!document.documentElement.dataset.origTitle) {
        document.documentElement.dataset.origTitle = document.title;
      }
      const baseTitle = document.documentElement.dataset.origTitle;
      if (cleanName.toUpperCase() === DEFAULT_BRAND_NAME) {
        document.title = baseTitle;
      } else {
        document.title = baseTitle.replace(/Aurelia/gi, cleanName);
      }
    } catch (e) { }
  }

  function applyStyles() {
    if ($('#aurelia-brand-customizer-styles').length) return;
    const $style = $('<style>', { id: 'aurelia-brand-customizer-styles' }).appendTo('head');
    const style = $style[0];
    style.textContent = `
        #btn-branding-card-edit {
          opacity: 0.7;
          transition: opacity 0.2s ease, color 0.2s ease, transform 0.2s ease;
        }
        #btn-branding-card-edit:hover {
          opacity: 1;
          color: #FCA311 !important;
          transform: scale(1.1);
        }
        #input-branding-card-name {
          outline: none;
          min-width: 0;
          font-family: 'Cormorant Garamond', Georgia, serif;
          transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        #btn-upload-brand-logo:hover {
          transform: scale(1.12);
        }
        #btn-remove-brand-logo:hover {
          transform: scale(1.15);
        }
      `;
    document.head.appendChild(style);
  }

  function setupBrandingUI() {
    applyStyles();

    const currentName = getSavedBrandName();
    renderBrandLogo(currentName);
    updateDocumentTitle(currentName);

    // Sidebar: pure display, NO editing icons or form controls
    const $brandTitleElements = $('#sidebar-brand-title');
    if ($brandTitleElements.length) {
      $brandTitleElements.html(`
            <h2 id="sidebar-brand-name-text" class="text-xl font-bold tracking-[0.22em] leading-none uppercase truncate" style="font-family: 'Cormorant Garamond', Georgia, serif;">${escapeAttr(currentName)}</h2>
            <div class="w-8 h-[1.5px] bg-[#FCA311] my-1 shadow-xs"></div>
            <span class="text-[9px] font-semibold text-[#5C677D] tracking-[0.22em] uppercase leading-tight truncate">Hotel &amp; Restaurant</span>
          `);
    }

    // Card 1: Website Branding & Identity
    $('#branding-card-name-text').text(currentName);
    $('#input-branding-card-name').each(function () {
      if (!$(this).is(':focus')) $(this).val(currentName);
    });

    // Card 3: Hotel Information
    syncHotelInfoUI();

    // Login / Auth Stage Branding
    syncAuthBrandingUI(currentName);
  }

  function applyBrandName(name, showFeedback = true) {
    const cleanName = (name || DEFAULT_BRAND_NAME).trim();
    const isDefault = cleanName.toUpperCase() === DEFAULT_BRAND_NAME;

    // Update all sidebar & card brand text elements
    $('#sidebar-brand-name-text, #branding-card-name-text').text(cleanName);

    // Update all inputs
    $('#input-branding-card-name, #input-brand-name').val(cleanName);

    // Update Hotel Information input as well
    $('#input-hotel-info-name').each(function () {
      if (!$(this).is(':focus')) {
        $(this).val(cleanName);
      }
    });
    try {
      const currInfo = getSavedHotelInfo();
      currInfo.hotelName = cleanName;
      saveHotelInfo(currInfo);
    } catch (e) { }

    // Update logos
    renderBrandLogo(cleanName);

    // Sync Login / Auth Stage branding
    syncAuthBrandingUI(cleanName);

    // Update document title
    updateDocumentTitle(cleanName);

    if (showFeedback && typeof window.showToast === 'function') {
      if (isDefault) {
        window.showToast('Restored default branding: AURELIA', 'success');
      } else {
        window.showToast(`Website name updated to "${cleanName}"`, 'success');
      }
    }
    if (showFeedback && window.AureliaNotifications) {
      window.AureliaNotifications.push({
        title: isDefault ? 'Branding Restored to Default' : 'Website Branding Updated',
        description: isDefault ? 'Restored website branding to default "AURELIA".' : `Updated website brand name to "${cleanName}".`,
        category: 'System',
        module: 'Website Branding',
        recordId: cleanName,
        actionLabel: 'View Settings',
        actionUrl: 'index.php#settings',
        important: false,
        dedupeKey: `brand-name-${cleanName}`
      });
    }
  }

  function saveBrandNameFromCard() {
    const $input = $('#input-branding-card-name');
    const rawVal = $input.length ? ($input.val() || '') : '';
    const trimmedVal = rawVal.trim();

    if (!trimmedVal) {
      // Validation: Do not allow empty names or names containing only spaces.
      // Default Reset: If the customer clears the saved name, restore default branding "AURELIA" with letter "A" in logo
      try {
        localStorage.removeItem(BRAND_STORAGE_KEY);
      } catch (e) { }
      if (window.AureliaSettingsApi) {
        window.AureliaSettingsApi.sync(BRAND_STORAGE_KEY, DEFAULT_BRAND_NAME);
      }
      applyBrandName(DEFAULT_BRAND_NAME, true);
    } else {
      const finalName = trimmedVal.toUpperCase();
      try {
        localStorage.setItem(BRAND_STORAGE_KEY, finalName);
      } catch (e) { }
      if (window.AureliaSettingsApi) {
        window.AureliaSettingsApi.sync(BRAND_STORAGE_KEY, finalName);
      }
      applyBrandName(finalName, true);
    }

    // Exit card edit mode
    $('#branding-card-edit-mode').addClass('hidden');
    $('#branding-card-display-mode').removeClass('hidden');
  }

  function cancelBrandNameCardEdit() {
    const current = getSavedBrandName();
    $('#input-branding-card-name').val(current);
    $('#branding-card-edit-mode').addClass('hidden');
    $('#branding-card-display-mode').removeClass('hidden');
  }

  // Event delegation for branding controls via jQuery
  $(document)
    .on('click', '#btn-upload-brand-logo', function (e) {
      e.preventDefault();
      e.stopPropagation();
      const $fileInput = $('#input-brand-logo-file');
      if ($fileInput.length) $fileInput[0].click();
    })
    .on('click', '#btn-remove-brand-logo', function (e) {
      e.preventDefault();
      e.stopPropagation();
      saveCustomLogoImage(null);
      $('#input-brand-logo-file').val('');
      renderBrandLogo();
      if (typeof window.AureliaNotifications !== 'undefined') {
        window.AureliaNotifications.push({
          title: 'Custom Brand Logo Removed',
          description: 'Uploaded brand logo was removed and the dynamic Aurelia emblem was restored.',
          category: 'System',
          module: 'System Branding',
          recordId: 'BRAND-LOGO-REMOVED',
          actionLabel: 'View Dashboard',
          actionUrl: 'index.php#dashboard',
          important: false,
          dedupeKey: 'brand-logo-removed'
        });
      }
      if (typeof window.showToast === 'function') {
        window.showToast('Custom logo image removed. Dynamic emblem restored.', 'success');
      }
    })
    .on('click', '#btn-branding-card-edit', function (e) {
      e.preventDefault();
      e.stopPropagation();
      const current = getSavedBrandName();
      $('#input-branding-card-name').val(current);
      $('#branding-card-display-mode').addClass('hidden');
      $('#branding-card-edit-mode').removeClass('hidden');
      const $activeInput = $('#input-branding-card-name').first();
      if ($activeInput.length) {
        setTimeout(function () {
          $activeInput.trigger('focus');
          $activeInput[0].select();
        }, 30);
      }
    })
    .on('click', '#btn-branding-card-save', function (e) {
      e.preventDefault();
      e.stopPropagation();
      saveBrandNameFromCard();
    })
    .on('click', '#btn-branding-card-cancel', function (e) {
      e.preventDefault();
      e.stopPropagation();
      cancelBrandNameCardEdit();
    })
    .on('click', '#btn-branding-card-reset', function (e) {
      e.preventDefault();
      e.stopPropagation();
      try {
        localStorage.removeItem(BRAND_STORAGE_KEY);
      } catch (err) { }
      if (window.AureliaSettingsApi) {
        window.AureliaSettingsApi.sync(BRAND_STORAGE_KEY, DEFAULT_BRAND_NAME);
      }
      saveCustomLogoImage(null);
      $('#input-brand-logo-file').val('');
      applyBrandName(DEFAULT_BRAND_NAME, true);
      cancelBrandNameCardEdit();
    })
    .on('click', '#btn-save-hotel-info', function (e) {
      e.preventDefault();
      e.stopPropagation();
      saveHotelInfoFromCard();
    })
    .on('click', '#input-branding-card-name', function (e) {
      e.stopPropagation();
    })
    .on('change', '#input-brand-logo-file', function () {
      const file = this.files && this.files[0];
      if (!file) return;
      if (!file.type.startsWith('image/')) {
        if (typeof window.showToast === 'function') {
          window.showToast('Please select a valid image file (PNG, JPG, SVG, WebP).', 'error');
        }
        return;
      }

      if (file.size > 5 * 1024 * 1024) {
        if (typeof window.showToast === 'function') {
          window.showToast('Image size should be less than 5MB.', 'warning');
        }
        return;
      }

      const reader = new FileReader();
      reader.onload = function (evt) {
        const rawDataUrl = evt.target.result;
        const emitLogoUpdated = function () {
          if (typeof window.AureliaNotifications !== 'undefined') {
            window.AureliaNotifications.push({
              title: 'Company Logo Updated',
              description: `Custom brand logo "${file.name}" applied across sidebar & invoices.`,
              category: 'System',
              module: 'System Branding',
              recordId: 'BRAND-LOGO-UPDATED',
              actionLabel: 'View Dashboard',
              actionUrl: 'index.php#dashboard',
              important: false,
              dedupeKey: 'brand-logo-updated'
            });
          }
        };
        if (file.type === 'image/svg+xml') {
          saveCustomLogoImage(rawDataUrl);
          renderBrandLogo();
          emitLogoUpdated();
          if (typeof window.showToast === 'function') {
            window.showToast('Company logo updated successfully!', 'success');
          }
          return;
        }

        // Optimize raster images using Canvas (max 300x300) to keep localStorage lightweight and fast
        const img = new Image();
        img.onload = function () {
          try {
            const canvas = $('<canvas>')[0];
            const maxDim = 300;
            let width = img.width;
            let height = img.height;

            if (width > height) {
              if (width > maxDim) {
                height = Math.round((height * maxDim) / width);
                width = maxDim;
              }
            } else {
              if (height > maxDim) {
                width = Math.round((width * maxDim) / height);
                height = maxDim;
              }
            }

            canvas.width = width;
            canvas.height = height;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(img, 0, 0, width, height);
            const optimizedDataUrl = canvas.toDataURL(file.type === 'image/jpeg' ? 'image/jpeg' : 'image/png', 0.9);
            saveCustomLogoImage(optimizedDataUrl);
            renderBrandLogo();
            emitLogoUpdated();
            if (typeof window.showToast === 'function') {
              window.showToast('Company logo updated successfully!', 'success');
            }
          } catch (err) {
            console.error('Canvas processing failed, using raw data URL:', err);
            saveCustomLogoImage(rawDataUrl);
            renderBrandLogo();
            emitLogoUpdated();
            if (typeof window.showToast === 'function') {
              window.showToast('Company logo updated successfully!', 'success');
            }
          }
        };
        img.onerror = function () {
          saveCustomLogoImage(rawDataUrl);
          renderBrandLogo();
        };
        img.src = rawDataUrl;
      };
      reader.readAsDataURL(file);
    });

  $(document)
    .on('keydown', '#input-branding-card-name', function (e) {
      e.stopPropagation();
      if (e.key === 'Enter') {
        e.preventDefault();
        saveBrandNameFromCard();
      } else if (e.key === 'Escape') {
        e.preventDefault();
        cancelBrandNameCardEdit();
      }
    })
    .on('keydown', '#input-hotel-info-name, #input-hotel-info-gstin, #input-hotel-info-gst-rate, #input-hotel-info-pos', function (e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        e.stopPropagation();
        saveHotelInfoFromCard();
      }
    });

  // Cross-tab synchronization via storage event
  $(window).on('storage', function (e) {
    const ev = e.originalEvent || e;
    if (ev.key === BRAND_STORAGE_KEY) {
      applyBrandName(getSavedBrandName(), false);
      syncHotelInfoUI();
    } else if (ev.key === HOTEL_INFO_STORAGE_KEY) {
      syncHotelInfoUI();
    } else if (ev.key === LOGO_IMG_STORAGE_KEY) {
      renderBrandLogo(null);
    } else if (ev.key === 'aurelia_theme_settings') {
      renderBrandLogo(null);
    }
  });

  // Sync UI after API hydration & run initial setup
  $(window).on('aurelia:settings-loaded', function () {
    setupBrandingUI();
  });
  setupBrandingUI();
  $(setupBrandingUI);
})();

// =========================================================================
// NOTIFICATION CENTRE DASHBOARD CONTROLLER (notification.php)
// =========================================================================
(function () {
  const notifFilterState = {
    category: 'All',
    readMode: 'all',      // 'all' | 'unread'
    importantOnly: false,
    date: '',
    sort: 'newest',       // 'newest' | 'oldest'
    search: ''
  };

  let isHydratingNotif = true;

  function escapeNotifHtml(str) {
    return String(str == null ? '' : str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function getCategoryStyle(category) {
    const map = {
      'Orders': {
        badgeCls: 'bg-sky-100 text-sky-800 dark:bg-sky-900/50 dark:text-sky-300',
        iconBg: 'bg-sky-500/15 text-sky-600 dark:text-sky-400 border-sky-500/25',
        svg: '<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z" />'
      },
      'Leave Requests': {
        badgeCls: 'bg-purple-100 text-purple-800 dark:bg-purple-900/50 dark:text-purple-300',
        iconBg: 'bg-purple-500/15 text-purple-600 dark:text-purple-400 border-purple-500/25',
        svg: '<path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />'
      },
      'Billing & Payments': {
        badgeCls: 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300',
        iconBg: 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border-emerald-500/25',
        svg: '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />'
      },
      'Customers': {
        badgeCls: 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300',
        iconBg: 'bg-amber-500/15 text-amber-600 dark:text-amber-400 border-amber-500/25',
        svg: '<path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />'
      },
      'Menu': {
        badgeCls: 'bg-orange-100 text-orange-800 dark:bg-orange-900/50 dark:text-orange-300',
        iconBg: 'bg-orange-500/15 text-orange-600 dark:text-orange-400 border-orange-500/25',
        svg: '<path stroke-linecap="round" stroke-linejoin="round" d="M12 8.25v-1.5m0 1.5c-1.355 0-2.697.056-4.024.166C6.845 8.51 6 9.473 6 10.608v2.513m6-4.87c1.355 0 2.697.055 4.024.165C17.155 8.51 18 9.473 18 10.608v2.513m-3-4.87v-1.5m-6 1.5v-1.5m12 9.75l-1.5.75a3.354 3.354 0 01-3 0 3.354 3.354 0 00-3 0 3.354 3.354 0 01-3 0 3.354 3.354 0 00-3 0 3.354 3.354 0 01-3 0L3 16.5m15-3.38a48.474 48.474 0 00-6-.37c-2.032 0-4.034.125-6 .37m12 0c.39.049.777.102 1.163.16 1.07.16 1.837 1.094 1.837 2.175v5.17c0 .62-.504 1.124-1.125 1.124H4.125A1.125 1.125 0 013 20.625v-5.17c0-1.08.768-2.014 1.837-2.174A47.78 47.78 0 016 13.12M12.265 3.11a.375.375 0 11-.53 0L12 2.845l.265.265zm-3 0a.375.375 0 11-.53 0L9 2.845l.265.265zm6 0a.375.375 0 11-.53 0L15 2.845l.265.265z" />'
      },
      'System': {
        badgeCls: 'bg-slate-200 text-slate-800 dark:bg-slate-700 dark:text-slate-200',
        iconBg: 'bg-slate-500/15 text-[#14213D] dark:text-slate-300 border-slate-500/25',
        svg: '<path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />'
      }
    };
    return map[category] || map['System'];
  }

  function formatNotifTime(iso) {
    const d = new Date(iso);
    if (isNaN(d.getTime())) return { rel: 'Just now', full: '-' };
    const diffSec = Math.max(0, Math.floor((Date.now() - d.getTime()) / 1000));
    let rel = 'Just now';
    if (diffSec >= 86400) rel = `${Math.floor(diffSec / 86400)}d ago`;
    else if (diffSec >= 3600) rel = `${Math.floor(diffSec / 3600)}h ago`;
    else if (diffSec >= 60) rel = `${Math.floor(diffSec / 60)}m ago`;
    const full = d.toLocaleString('en-IN', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit', hour12: true });
    return { rel, full };
  }

  function buildNotifCardHtml(n) {
    const st = getCategoryStyle(n.category);
    const t = formatNotifTime(n.timestamp);
    const isUnread = !n.read;
    const isImp = !!n.important;
    const isCrit = !!n.critical;

    const cardHighlight = isImp
      ? 'border-l-4 border-l-[#FCA311] bg-amber-50/40 dark:bg-amber-950/20 shadow-md'
      : (isUnread ? 'border-l-4 border-l-[#14213D] dark:border-l-[#FCA311]' : 'opacity-90');
    const hasTargetUrl = Boolean(n.actionUrl && n.actionUrl !== '#');

    return `
      <div class="Aurelia-card p-4 sm:p-5 transition-all duration-200 ${hasTargetUrl ? 'cursor-pointer hover:shadow-lg' : ''} ${cardHighlight}" data-notif-id="${escapeNotifHtml(n.id)}" data-url="${escapeNotifHtml(n.actionUrl || '')}">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3.5">
          <div class="flex items-start gap-3.5 min-w-0 flex-1">
            <div class="relative w-10 h-10 sm:w-11 sm:h-11 rounded-2xl border flex items-center justify-center flex-shrink-0 ${st.iconBg}">
              <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="1.9">${st.svg}</svg>
              ${isUnread ? `<span class="absolute -top-1 -right-1 w-3 h-3 rounded-full bg-[#FCA311] border-2 border-white dark:border-slate-900 ${isCrit ? 'animate-pulse' : ''}" title="Unread"></span>` : ''}
            </div>

            <div class="min-w-0 flex-1 space-y-1.5">
              <div class="flex flex-wrap items-center gap-2">
                <h4 class="text-sm sm:text-[15px] font-bold text-[#14213D] dark:text-white leading-snug">
                  ${escapeNotifHtml(n.title)}
                </h4>
                ${isUnread
        ? '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#14213D] text-[#FCA311] uppercase tracking-wide">Unread</span>'
        : '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-200/70 dark:bg-slate-800 text-slate-600 dark:text-slate-400">Read</span>'}
                ${isImp
        ? `<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#FCA311] text-black shadow-2xs ${isCrit && isUnread ? 'animate-pulse' : ''}">
                      <svg class="w-3 h-3 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                      Important
                    </span>`
        : ''}
              </div>

              <p class="text-xs sm:text-[13px] text-slate-600 dark:text-slate-300 leading-relaxed break-words">
                ${escapeNotifHtml(n.description)}
              </p>

              <div class="flex flex-wrap items-center gap-2 pt-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                <span class="px-2 py-0.5 rounded-full font-semibold ${st.badgeCls}">${escapeNotifHtml(n.category)}</span>
                <span class="font-medium">${escapeNotifHtml(n.module || n.category)}</span>
                ${n.recordId ? `<span class="font-mono font-bold px-2 py-0.5 rounded bg-white/70 dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700 text-[#14213D] dark:text-slate-200">${escapeNotifHtml(n.recordId)}</span>` : ''}
                <span title="${escapeNotifHtml(t.full)}">&bull; ${escapeNotifHtml(t.rel)} (${escapeNotifHtml(t.full)})</span>
              </div>
            </div>
          </div>

          <div class="flex flex-wrap items-center gap-1.5 sm:justify-end flex-shrink-0 pt-1 sm:pt-0">
            ${n.actionUrl && n.actionUrl !== '#' ? `
              <button type="button" class="btn-notif-action btn-Aurelia-primary text-[11px] py-1.5 px-3 shadow-2xs" data-id="${escapeNotifHtml(n.id)}" data-url="${escapeNotifHtml(n.actionUrl)}">
                ${escapeNotifHtml(n.actionLabel || 'View Details')} &rarr;
              </button>
            ` : ''}
            <button type="button" class="btn-notif-toggle-read btn-Aurelia-secondary text-[11px] py-1.5 px-2.5" data-id="${escapeNotifHtml(n.id)}" title="${isUnread ? 'Mark as Read' : 'Mark as Unread'}">
              ${isUnread ? 'Mark Read' : 'Mark Unread'}
            </button>
            <button type="button" class="btn-notif-toggle-imp btn-Aurelia-secondary text-[11px] py-1.5 px-2.5 ${isImp ? 'text-amber-600 border-amber-300' : ''}" data-id="${escapeNotifHtml(n.id)}" title="${isImp ? 'Remove Importance' : 'Mark as Important'}">
              ${isImp ? 'Unmark Priority' : 'Important'}
            </button>
            <button type="button" class="btn-notif-delete p-1.5 rounded-xl text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition-colors cursor-pointer" data-id="${escapeNotifHtml(n.id)}" title="Delete notification" aria-label="Delete notification">
              <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
              </svg>
            </button>
          </div>
        </div>
      </div>
    `;
  }

  function renderNotificationCentre() {
    const $section = $('#section-notifications');
    if (!$section.length || !window.AureliaNotifications) return;

    const $loadingEl = $('#notif-loading-state');
    const $errorEl = $('#notif-error-state');
    const $emptyEl = $('#notif-empty-state');
    const $searchEmptyEl = $('#notif-search-empty-state');
    const $impSection = $('#notif-important-section');
    const $impList = $('#notif-important-list');
    const $regSection = $('#notif-regular-section');
    const $regList = $('#notif-main-list');

    if (isHydratingNotif && $loadingEl.length) {
      $loadingEl.removeClass('hidden');
      setTimeout(function () {
        isHydratingNotif = false;
        renderNotificationCentre();
      }, 120);
      return;
    }
    $loadingEl.addClass('hidden');

    const { items, error } = window.AureliaNotifications.getAll();
    if (error) {
      if ($errorEl.length) {
        $errorEl.removeClass('hidden');
        $('#notif-error-message').text(error);
      }
      $emptyEl.addClass('hidden');
      $searchEmptyEl.addClass('hidden');
      $impSection.addClass('hidden');
      $regSection.addClass('hidden');
      return;
    }
    $errorEl.addClass('hidden');

    // Summary stats across ALL stored notifications
    const todayStr = new Date().toISOString().slice(0, 10);
    const totalCount = items.length;
    const unreadCount = items.filter(n => !n.read).length;
    const impCount = items.filter(n => n.important).length;
    const todayCount = items.filter(n => (n.timestamp || '').slice(0, 10) === todayStr).length;

    const setText = (id, val) => { $('#' + id).text(String(val)); };
    setText('notif-header-total', totalCount);
    setText('notif-header-unread', unreadCount);
    setText('notif-header-important', impCount);
    setText('stat-notif-all', totalCount);
    setText('stat-notif-unread', unreadCount);
    setText('stat-notif-important', impCount);
    setText('stat-notif-today', todayCount);

    // Update category pill counts
    $('.notif-cat-btn').each(function () {
      const $btn = $(this);
      const cat = $btn.attr('data-category');
      const count = cat === 'All' ? totalCount : items.filter(n => n.category === cat).length;
      $btn.find('.notif-cat-count').text(String(count));
      const isActive = cat === notifFilterState.category;
      $btn.toggleClass('bg-[#14213D]', isActive)
        .toggleClass('text-white', isActive)
        .toggleClass('shadow-xs', isActive)
        .toggleClass('bg-white/70', !isActive)
        .toggleClass('text-slate-600', !isActive)
        .toggleClass('dark:bg-slate-800/70', !isActive)
        .toggleClass('dark:text-slate-300', !isActive);
    });

    // Apply filters & sorting
    const q = (notifFilterState.search || '').trim().toLowerCase();
    let filtered = items.filter(n => {
      if (notifFilterState.category !== 'All' && n.category !== notifFilterState.category) return false;
      if (notifFilterState.readMode === 'unread' && n.read) return false;
      if (notifFilterState.importantOnly && !n.important) return false;
      if (notifFilterState.date && (n.timestamp || '').slice(0, 10) !== notifFilterState.date) return false;
      if (q) {
        const hay = `${n.title} ${n.description} ${n.category} ${n.module} ${n.recordId}`.toLowerCase();
        if (!hay.includes(q)) return false;
      }
      return true;
    });

    filtered.sort((a, b) => {
      const ta = new Date(a.timestamp || 0).getTime();
      const tb = new Date(b.timestamp || 0).getTime();
      return notifFilterState.sort === 'oldest' ? ta - tb : tb - ta;
    });

    if (totalCount === 0) {
      $emptyEl.removeClass('hidden');
      $searchEmptyEl.addClass('hidden');
      $impSection.addClass('hidden');
      $regSection.addClass('hidden');
      return;
    }
    $emptyEl.addClass('hidden');

    if (filtered.length === 0) {
      $searchEmptyEl.removeClass('hidden');
      $impSection.addClass('hidden');
      $regSection.addClass('hidden');
      return;
    }
    $searchEmptyEl.addClass('hidden');

    const importantItems = filtered.filter(n => n.important);
    const regularItems = filtered.filter(n => !n.important);

    if ($impSection.length && $impList.length) {
      if (importantItems.length > 0) {
        $impSection.removeClass('hidden');
        setText('notif-important-section-count', importantItems.length);
        $impList.html(importantItems.map(buildNotifCardHtml).join(''));
      } else {
        $impSection.addClass('hidden');
        $impList.empty();
      }
    }

    if ($regSection.length && $regList.length) {
      if (regularItems.length > 0) {
        $regSection.removeClass('hidden');
        setText('notif-regular-section-count', regularItems.length);
        $regList.html(regularItems.map(buildNotifCardHtml).join(''));
      } else {
        $regSection.addClass('hidden');
        $regList.empty();
      }
    }
  }

  window.renderNotificationCentre = renderNotificationCentre;

  $(document).ready(function () {
    if ($('#section-notifications').length) {
      renderNotificationCentre();

      $(document).on('click', '.notif-cat-btn', function () {
        notifFilterState.category = $(this).attr('data-category') || 'All';
        renderNotificationCentre();
      });

      $(document).on('click', '.notif-read-toggle', function () {
        notifFilterState.readMode = $(this).attr('data-mode') || 'all';
        $('.notif-read-toggle').removeClass('bg-[#14213D] text-white').addClass('text-slate-600');
        $(this).addClass('bg-[#14213D] text-white').removeClass('text-slate-600');
        renderNotificationCentre();
      });

      $(document).on('click', '#notif-toggle-important', function () {
        notifFilterState.importantOnly = !notifFilterState.importantOnly;
        $(this).toggleClass('bg-[#FCA311] text-black font-bold', notifFilterState.importantOnly);
        renderNotificationCentre();
      });

      $(document).on('change', '#notif-filter-date', function () {
        notifFilterState.date = $(this).val() || '';
        $('#btn-notif-clear-date').toggleClass('hidden', !notifFilterState.date);
        renderNotificationCentre();
      });

      $(document).on('click', '#btn-notif-clear-date', function () {
        notifFilterState.date = '';
        $('#notif-filter-date').val('');
        $(this).addClass('hidden');
        renderNotificationCentre();
      });

      $(document).on('change', '#notif-sort-order', function () {
        notifFilterState.sort = $(this).val() || 'newest';
        renderNotificationCentre();
      });

      $(document).on('input', '#notif-search-input', function () {
        notifFilterState.search = $(this).val() || '';
        renderNotificationCentre();
      });

      $(document).on('click', '#btn-notif-reset-filters', function () {
        notifFilterState.category = 'All';
        notifFilterState.readMode = 'all';
        notifFilterState.importantOnly = false;
        notifFilterState.date = '';
        notifFilterState.sort = 'newest';
        notifFilterState.search = '';
        $('#notif-search-input').val('');
        $('#notif-filter-date').val('');
        $('#btn-notif-clear-date').addClass('hidden');
        $('#notif-sort-order').val('newest');
        $('#notif-toggle-important').removeClass('bg-[#FCA311] text-black font-bold');
        $('.notif-read-toggle').removeClass('bg-[#14213D] text-white').addClass('text-slate-600');
        $('.notif-read-toggle[data-mode="all"]').addClass('bg-[#14213D] text-white').removeClass('text-slate-600');
        renderNotificationCentre();
      });

      $(document).on('click', '#btn-notif-retry', function () {
        isHydratingNotif = true;
        renderNotificationCentre();
      });

      $(document).on('click', '[data-notif-shortcut]', function () {
        const mode = $(this).attr('data-notif-shortcut');
        if (mode === 'all') {
          $('#btn-notif-reset-filters').trigger('click');
        } else if (mode === 'unread') {
          $('.notif-read-toggle[data-mode="unread"]').trigger('click');
        } else if (mode === 'important') {
          notifFilterState.importantOnly = true;
          $('#notif-toggle-important').addClass('bg-[#FCA311] text-black font-bold');
          renderNotificationCentre();
        } else if (mode === 'today') {
          const today = new Date().toISOString().slice(0, 10);
          notifFilterState.date = today;
          $('#notif-filter-date').val(today);
          $('#btn-notif-clear-date').removeClass('hidden');
          renderNotificationCentre();
        }
      });

      function openNotificationTarget(id, url) {
        if (id) window.AureliaNotifications.markRead(id, true);
        if (url && url !== '#') {
          window.location.href = window.AureliaNotifications.resolveUrl(url);
        }
      }

      $(document).on('click', '.btn-notif-action', function (e) {
        e.stopPropagation();
        openNotificationTarget($(this).attr('data-id'), $(this).attr('data-url'));
      });

      $(document).on('click', '.Aurelia-card[data-notif-id]', function (e) {
        if ($(e.target).closest('button, a, input, select').length) return;
        openNotificationTarget($(this).attr('data-notif-id'), $(this).attr('data-url'));
      });

      $(document).on('click', '.btn-notif-toggle-read', function () {
        const id = $(this).attr('data-id');
        const { items } = window.AureliaNotifications.getAll();
        const found = items.find(x => x.id === id);
        if (found) {
          window.AureliaNotifications.markRead(id, !found.read);
          renderNotificationCentre();
        }
      });

      $(document).on('click', '.btn-notif-toggle-imp', function () {
        const id = $(this).attr('data-id');
        window.AureliaNotifications.toggleImportant(id);
        renderNotificationCentre();
      });

      $(document).on('click', '.btn-notif-delete', function () {
        const id = $(this).attr('data-id');
        window.AureliaNotifications.remove(id);
        renderNotificationCentre();
        if (typeof window.showToast === 'function') window.showToast('Notification deleted.', 'success');
      });

      $(document).on('click', '#btn-notif-mark-all-read', function () {
        window.AureliaNotifications.markAllRead();
        renderNotificationCentre();
        if (typeof window.showToast === 'function') window.showToast('All notifications marked as read.', 'success');
      });

      $(document).on('click', '#btn-notif-clear-all', function () {
        const { items } = window.AureliaNotifications.getAll();
        if (!items.length) return;
        const doClear = () => {
          window.AureliaNotifications.clearAll();
          renderNotificationCentre();
          if (typeof window.showToast === 'function') window.showToast('All notifications cleared.', 'success');
        };
        if (typeof Swal !== 'undefined') {
          Swal.fire({
            title: 'Clear all notifications?',
            text: 'This will permanently remove all notifications from your Notification Centre.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, clear all',
            cancelButtonText: 'Cancel'
          }).then(res => { if (res.isConfirmed) doClear(); });
        } else if (confirm('Clear all notifications?')) {
          doClear();
        }
      });
    }

    $(window).on('aurelia:notifications-updated', function () {
      if (window.AureliaNotifications) window.AureliaNotifications.syncBadges();
      if ($('#section-notifications').length) renderNotificationCentre();
    });
  });
})();

// =========================================================================
// UNIVERSAL SIDEBAR DROPDOWN EXPAND ARROW ENGINE (Collapsed: ">", Expanded: "v")
// =========================================================================
function syncExpandChevrons() {
  const chevronConfigs = [
    { id: 'chevron-nav-billing', submenuId: 'submenu-billing' },
    { id: 'chevron-nav-hr', submenuId: 'submenu-human-resource' },
    { id: 'chevron-sub-leave', submenuId: 'nested-leave-mgmt-menu' },
    { id: 'chevron-sub-payroll', submenuId: 'nested-payroll-menu' },
    { id: 'chevron-nav-dept', submenuId: 'submenu-department' }
  ];

  chevronConfigs.forEach(function (cfg) {
    const $chevrons = $('#' + cfg.id);
    const $submenu = $('#' + cfg.submenuId);
    const isExpanded = $submenu.length > 0 && !$submenu.hasClass('hidden');

    $chevrons.each(function () {
      const $svg = $(this);
      // Enforce right-pointing arrow ">"
      const $path = $svg.find('path');
      if ($path.length && $path.attr('d') !== 'M8.25 4.5l7.5 7.5-7.5 7.5') {
        $path.attr('d', 'M8.25 4.5l7.5 7.5-7.5 7.5');
      }
      $svg.removeClass('rotate-180').toggleClass('rotate-90', isExpanded);
    });
  });
}

// Inject styles to guarantee rotate-90 always renders pointing DOWN "v"
(function initChevronStyles() {
  if ($('#aurelia-chevron-expand-styles').length) return;
  const $style = $('<style>', { id: 'aurelia-chevron-expand-styles' }).appendTo('head');
  const style = $style[0];
  style.textContent = `
      #chevron-nav-billing,
      #chevron-nav-hr,
      #chevron-sub-leave,
      #chevron-sub-payroll,
      #chevron-nav-dept {
        transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1) !important;
        transform-origin: center center !important;
      }
      #chevron-nav-billing.rotate-90,
      #chevron-nav-hr.rotate-90,
      #chevron-sub-leave.rotate-90,
      #chevron-sub-payroll.rotate-90,
      #chevron-nav-dept.rotate-90 {
        transform: rotate(90deg) !important;
      }
    `;
  document.head.appendChild(style);
})();

$(document).ready(function () {
  syncExpandChevrons();
  setTimeout(syncExpandChevrons, 100);
  setTimeout(syncExpandChevrons, 400);
});

// =========================================================================
// GLOBAL STRICT NUMERIC FORMATTING ENGINE (Phone, Room, Amount, Quantity)
// =========================================================================
(function initStrictNumericFormatting() {
  const CONTROL_KEYS = new Set([
    'Backspace', 'Delete', 'Tab', 'Escape', 'Enter',
    'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Home', 'End'
  ]);

  const hintTimers = new WeakMap();

  /**
   * Determine numeric enforcement config for an input element.
   */
  function getNumericConfig(el) {
    if (!el || el.tagName !== 'INPUT' || el.readOnly || el.disabled) return null;
    const explicit = (el.getAttribute('data-numeric-only') || '').toLowerCase();
    const rawMax = parseInt(el.getAttribute('data-max-digits') || el.getAttribute('maxlength') || '', 10);
    const maxDigits = !isNaN(rawMax) && rawMax > 0 ? rawMax : null;

    if (explicit === 'amount' || explicit === 'decimal') {
      return { mode: 'amount', maxDigits: null };
    }
    if (explicit === 'digits') {
      return { mode: 'digits', maxDigits };
    }
    const t = (el.type || '').toLowerCase();
    if (t === 'tel') return { mode: 'digits', maxDigits: maxDigits || 10 };
    if (t === 'number') {
      const step = (el.getAttribute('step') || '').toLowerCase();
      if (step === 'any' || step === '0.01') return { mode: 'amount', maxDigits: null };
      return { mode: 'digits', maxDigits };
    }
    const im = (el.getAttribute('inputmode') || '').toLowerCase();
    if (im === 'numeric') return { mode: 'digits', maxDigits };
    if (im === 'decimal') return { mode: 'amount', maxDigits: null };
    return null;
  }

  /**
   * Sanitize input strings cleanly according to digits-only (with optional max digits) or amount (max 2 decimals).
   */
  function sanitizeNumericValue(raw, mode = 'digits', maxDigits = null) {
    const str = String(raw == null ? '' : raw);
    if (mode !== 'amount' && mode !== 'decimal') {
      let digits = str.replace(/[^0-9]/g, '');
      if (maxDigits && maxDigits > 0) {
        digits = digits.slice(0, maxDigits);
      }
      return digits;
    }

    let cleaned = str.replace(/[^0-9.]/g, '');
    const firstDot = cleaned.indexOf('.');
    if (firstDot === -1) return cleaned;

    let intPart = cleaned.slice(0, firstDot);
    if (!intPart) intPart = '0';
    const fracPart = cleaned.slice(firstDot + 1).replace(/\./g, '').slice(0, 2);
    return `${intPart}.${fracPart}`;
  }

  window.sanitizeAureliaNumeric = sanitizeNumericValue;

  /**
   * Show temporary non-intrusive inline validation message beneath an input field.
   */
  function showNumericHint(el, msg) {
    if (!el || typeof $ === 'undefined') return;
    const $host = $(el).parent();
    if (!$host.length) return;
    let $hint = $host.find('.aurelia-numeric-hint').first();
    if (!$hint.length) {
      $hint = $('<p>', {
        'class': 'aurelia-numeric-hint text-[10px] font-semibold text-amber-600 dark:text-amber-400 mt-1'
      }).appendTo($host);
    }
    $hint.text(msg).removeClass('hidden');

    const prevTimer = hintTimers.get(el);
    if (prevTimer) clearTimeout(prevTimer);
    hintTimers.set(el, setTimeout(() => {
      $hint.addClass('hidden');
    }, 2200));
  }

  /**
   * Clear numeric hint immediately once valid input resumes.
   */
  function clearNumericHint(el) {
    if (!el) return;
    $(el).parent().find('.aurelia-numeric-hint').addClass('hidden');
  }

  /**
   * Predict the resulting value when typing/inserting text into an input element.
   */
  function getPredictedValue(el, insertedText) {
    const val = String(el.value || '');
    if ((el.type || '').toLowerCase() !== 'number' && typeof el.selectionStart === 'number') {
      const start = el.selectionStart;
      const end = el.selectionEnd != null ? el.selectionEnd : start;
      return val.slice(0, start) + insertedText + val.slice(end);
    }
    return val + insertedText;
  }

  // 1. Block invalid keys, overflow digits, and >2 decimals at keydown
  $(document).on('keydown', 'input', function (e) {
    const el = this;
    const cfg = getNumericConfig(el);
    if (!cfg) return;
    if (e.ctrlKey || e.metaKey || e.altKey || CONTROL_KEYS.has(e.key)) return;
    if (!e.key || e.key === 'Unidentified' || e.key === 'Process' || e.key.length > 1) return;

    if (cfg.mode === 'amount') {
      if (!/^[0-9.]$/.test(e.key)) {
        e.preventDefault();
        showNumericHint(el, 'Numbers and max 2 decimal places only (e.g. 1250.50).');
        return;
      }
      const next = getPredictedValue(el, e.key);
      if (e.key === '.' && String(el.value || '').includes('.') && next.split('.').length > 2) {
        e.preventDefault();
        return;
      }
      if (!/^\d*(\.\d{0,2})?$/.test(next)) {
        e.preventDefault();
        showNumericHint(el, 'Maximum 2 digits allowed after decimal point.');
        return;
      }
      clearNumericHint(el);
      return;
    }

    // Strict digits-only mode (Phone max 10, Room max 3, Qty/Counts)
    if (!/^[0-9]$/.test(e.key)) {
      e.preventDefault();
      showNumericHint(el, 'Only numeric digits (0-9) are allowed.');
      return;
    }
    const nextDigits = getPredictedValue(el, e.key);
    if (cfg.maxDigits && nextDigits.replace(/[^0-9]/g, '').length > cfg.maxDigits) {
      e.preventDefault();
      showNumericHint(el, `Maximum ${cfg.maxDigits} digits allowed.`);
      return;
    }
    clearNumericHint(el);
  });

  // 2. Catch mobile virtual keyboards / IME text insertion
  $(document).on('beforeinput', 'input', function (e) {
    const el = this;
    const cfg = getNumericConfig(el);
    const orig = e.originalEvent || e;
    const data = e.data !== undefined ? e.data : (orig ? orig.data : '');
    const inputType = e.inputType || (orig ? orig.inputType : '');
    if (!cfg || !data) return;
    if (inputType && String(inputType).startsWith('delete')) return;

    const validChunk = cfg.mode === 'amount' ? /^[0-9.]+$/ : /^[0-9]+$/;
    if (!validChunk.test(data)) {
      e.preventDefault();
      showNumericHint(el, cfg.mode === 'amount' ? 'Numbers and max 2 decimal places only.' : 'Only numeric digits (0-9) are allowed.');
      return;
    }
    const next = getPredictedValue(el, data);
    if (cfg.mode === 'amount') {
      if (!/^\d*(\.\d{0,2})?$/.test(next)) {
        e.preventDefault();
        showNumericHint(el, 'Maximum 2 digits allowed after decimal point.');
      }
    } else if (cfg.maxDigits && next.replace(/[^0-9]/g, '').length > cfg.maxDigits) {
      e.preventDefault();
      showNumericHint(el, `Maximum ${cfg.maxDigits} digits allowed.`);
    }
  });

  // 3. Sanitize pasted text strictly per field rule (max digits / 2 decimals)
  $(document).on('paste', 'input', function (e) {
    const el = this;
    const cfg = getNumericConfig(el);
    const orig = e.originalEvent || e;
    const cb = e.clipboardData || (orig ? orig.clipboardData : null);
    if (!cfg || !cb) return;

    const rawText = cb.getData('text') || '';
    const cleaned = sanitizeNumericValue(rawText, cfg.mode, cfg.maxDigits);
    e.preventDefault();
    if (!cleaned) {
      showNumericHint(el, 'Invalid paste blocked: numbers only.');
      return;
    }

    if ((el.type || '').toLowerCase() !== 'number' && typeof el.selectionStart === 'number') {
      const start = el.selectionStart;
      const end = el.selectionEnd != null ? el.selectionEnd : start;
      const combined = el.value.slice(0, start) + cleaned + el.value.slice(end);
      el.value = sanitizeNumericValue(combined, cfg.mode, cfg.maxDigits);
      const nextCaret = Math.min(el.value.length, start + cleaned.length);
      try { el.setSelectionRange(nextCaret, nextCaret); } catch (err) { }
    } else {
      el.value = cleaned;
    }
    clearNumericHint(el);
    $(el).trigger('input');
  });

  // 4. Final input sanitization pass for autofill / dynamic edits
  $(document).on('input', 'input', function () {
    const el = this;
    const cfg = getNumericConfig(el);
    if (!cfg) return;
    let raw = String(el.value || '');
    if (cfg.mode === 'amount' && raw === '.') raw = '0.';
    const nextVal = sanitizeNumericValue(raw, cfg.mode, cfg.maxDigits);
    if (el.value !== nextVal) {
      el.value = nextVal;
    }
  });
})();

// =========================================================================
// GLOBAL API RATE-LIMIT (429) & SESSION EXPIRY (401) HANDLER
// =========================================================================
(function () {
  if (!window.jQuery) return;
  let lastRateToastAt = 0;
  let sessionRevalidateInFlight = false;

  window.jQuery(document).ajaxError(function (_event, jqXHR, settings) {
    if (!jqXHR) return;
    if (jqXHR.status === 429) {
      const now = Date.now();
      if (now - lastRateToastAt > 3000) {
        lastRateToastAt = now;
        const msg = (jqXHR.responseJSON && (jqXHR.responseJSON.error || jqXHR.responseJSON.message)) ||
          'Too many requests. Please wait a moment before trying again.';
        if (typeof window.showToast === 'function') {
          window.showToast(msg, 'error');
        }
      }
      return;
    }
    if (jqXHR.status === 401 && settings && settings.url && !String(settings.url).includes('auth.php')) {
      if (window.Auth && typeof window.Auth.isAuthenticated === 'function' && window.Auth.isAuthenticated() && !sessionRevalidateInFlight) {
        sessionRevalidateInFlight = true;
        Promise.resolve(window.Auth.checkSession()).finally(function () {
          sessionRevalidateInFlight = false;
        });
      }
    }
  });
})();
