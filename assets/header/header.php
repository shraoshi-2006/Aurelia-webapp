<?php

/**
 * Aurelia Hotel & Restaurant Management - Shared Header & Document Shell
 */
require_once dirname(__DIR__, 2) . '/config/db.php';
aurelia_send_security_headers();

$basePath = isset($basePath) ? (string)$basePath : '';
$pageTitle = isset($pageTitle) && $pageTitle !== '' ? (string)$pageTitle : 'Aurelia | Hotel & Restaurant Financial Management';
$headerSubtitle = isset($headerSubtitle) && $headerSubtitle !== '' ? (string)$headerSubtitle : 'It is the best time to manage your finances';
$headerClass = isset($headerClass) && $headerClass !== '' ? (string)$headerClass : 'px-6 sm:px-8 pt-6 pb-4 sm:pt-7 sm:pb-5';
$activeNav = isset($activeNav) ? (string)$activeNav : 'dashboard';
$extraHeadScripts = isset($extraHeadScripts) ? (string)$extraHeadScripts : '';
$extraHeadCss = isset($extraHeadCss) ? (string)$extraHeadCss : '';

if (!function_exists('aurelia_render_top_header')) {
  function aurelia_render_top_header()
  {
    global $headerClass, $headerSubtitle, $activeNav;
?>
    <!-- =================================================================== -->
    <!-- MAIN CONTENT CONTAINER -->
    <!-- =================================================================== -->
    <main id="main-app-content" class="flex-1 min-w-0 flex flex-col min-h-screen">

      <!-- TOP HEADER (Welcome back, Shraoshi / Adaline Lively, Search, Bell, Profile) -->
      <header id="top-desktop-header"
        class="app-sticky-header <?php echo htmlspecialchars($headerClass, ENT_QUOTES, 'UTF-8'); ?> flex flex-row items-start justify-between gap-3 sm:gap-4 md:items-center sticky top-0 z-50 border-b border-transparent transition-all duration-200">
        <div class="min-w-0 pr-2">
          <h1 class="text-xl sm:text-3xl font-extrabold text-[#14213D] tracking-tight" id="topbar-welcome-title">
            Welcome back!
          </h1>
          <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">
            <?php echo htmlspecialchars($headerSubtitle, ENT_QUOTES, 'UTF-8'); ?>
          </p>
        </div>


        <!-- Top Right Controls (Notifications, Profile Capsule) -->
        <div class="flex items-center gap-2 sm:gap-3.5 flex-shrink-0 self-start md:self-auto pt-1 sm:pt-0">

          <!-- Device ID Capsule Pill (Matches FinSet DEV08 Badge) -->
          <div id="topbar-device-id-badge"
            class="flex items-center space-x-1 py-1 px-2.5 sm:py-1.5 sm:px-3.5 rounded-full bg-[#EBF1FD] dark:bg-blue-950/60 border border-[#D7E3FC] dark:border-blue-900/60 text-[#1D4ED8] dark:text-blue-300 font-extrabold text-[11px] sm:text-sm tracking-wide shadow-2xs hover:bg-[#DFEAFA] dark:hover:bg-blue-900/80 transition-all cursor-pointer select-none flex-shrink-0"
            title="Terminal Device ID: DEV08 (Click to copy)">
            <!-- Multi-device / screen icon -->
            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 stroke-current fill-none flex-shrink-0" viewBox="0 0 24 24"
              stroke-width="2">
              <!-- Back tablet / monitor -->
              <rect x="2.5" y="4.5" width="13" height="11" rx="2" stroke-linecap="round" stroke-linejoin="round" />
              <!-- Front mobile device overlapping on bottom-right -->
              <rect x="10.5" y="8" width="9" height="12.5" rx="2" stroke-linecap="round" stroke-linejoin="round"
                class="fill-[#EBF1FD] dark:fill-slate-900" />
            </svg>
            <span id="topbar-device-id-text" class="font-['Inter'] font-extrabold">DEV08</span>
          </div>

          <!-- Desktop-only Top Controls (Hidden on Mobile because they are in the 3-lines menu drawer) -->
          <div class="hidden lg:flex items-center gap-2.5 sm:gap-3.5">
            <!-- Notification Bell Button (Circle with 🔔 and badge "1") -->
            <div class="relative">
              <button type="button" id="btn-top-notifications"
                class="w-10 h-10 rounded-full <?php echo ($activeNav === 'notifications') ? 'border-2 border-[#FCA311] bg-[#FFF8EB]' : 'border border-[#E5E5E5] bg-white hover:border-[#FCA311]'; ?> flex items-center justify-center text-[#14213D] shadow-xs transition-all cursor-pointer relative"
                aria-label="Notifications">
                <svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round"
                    d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                </svg>
                <!-- Dynamic Unread Badge -->
                <span id="topbar-notification-badge"
                  class="hidden absolute top-1 right-1 min-w-[1rem] h-4 px-1 rounded-full bg-rose-500 text-white text-[9px] font-extrabold flex items-center justify-center shadow-xs">
                  0
                </span>
              </button>
            </div>

            <!-- Settings Button (Gear Icon between Notification and Avatar) -->
            <button type="button" id="btn-top-settings" data-target="settings"
              class="nav-link w-10 h-10 flex items-center justify-center text-[#5C677D] hover:text-[#FCA311] transition-all cursor-pointer relative"
              title="Settings" aria-label="Settings">
              <svg class="w-7 h-7 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
            </button>

            <!-- User Profile Avatar Button (Click to open User Profile Modal) -->
            <button type="button" id="user-profile-capsule"
              class="w-10 h-10 p-0.5 rounded-full flex items-center justify-center cursor-pointer group flex-shrink-0"
              title="My Profile" aria-label="Open User Profile">
              <div id="topbar-user-avatar"
                class="w-full h-full rounded-full bg-[#14213D] text-[#FCA311] font-bold text-xs flex items-center justify-center shadow-xs group-hover:ring-2 group-hover:ring-[#FCA311] transition-all overflow-hidden relative flex-shrink-0">
                <span id="topbar-user-avatar-text">AU</span>
                <img id="topbar-user-avatar-img" src="" alt="Profile Photo" referrerpolicy="no-referrer" class="w-full h-full object-cover hidden">
              </div>
            </button>
          </div>

        </div>
      </header>
  <?php
  }
}
  ?>
  <!DOCTYPE html>
  <html lang="en" class="scroll-smooth light">

  <head>
    <?php if ($extraHeadScripts !== ''): ?>
      <?php echo $extraHeadScripts . "\n"; ?>
    <?php endif; ?>

    <script>
      (function() {
        try {
          var s = localStorage.getItem('aurelia_theme_settings');
          if (s) {
            var t = JSON.parse(s);
            var sb = t.sidebarBg || '#494D5F';
            var cb = t.cardBorder || '#FCA311';
            var isDef = !t.cardBorder || t.cardBorder.includes('rgba');
            var rim = isDef ? 'linear-gradient(135deg, rgba(255, 255, 255, 1) 0%, rgba(255, 255, 255, 0.5) 30%, rgba(255, 255, 255, 0.1) 65%, rgba(255, 255, 255, 0.75) 100%)' : cb;
            var btnBg = isDef ? '#FCA311' : cb;
            var r = 0,
              g = 0,
              b = 0;
            if (btnBg.startsWith('#')) {
              var h = btnBg.replace('#', '');
              if (h.length === 3) h = h.split('').map(function(c) {
                return c + c;
              }).join('');
              r = parseInt(h.substring(0, 2), 16);
              g = parseInt(h.substring(2, 4), 16);
              b = parseInt(h.substring(4, 6), 16);
            }
            var btnText = (0.2126 * r + 0.7152 * g + 0.0722 * b > 165) ? '#000000' : '#FFFFFF';
            var btnBorder = btnText === '#000000' ? 'rgba(0,0,0,0.15)' : 'rgba(255,255,255,0.25)';

            var st = document.createElement('style');
            st.id = 'aurelia-dynamic-theme-override';
            st.textContent = ':root{--aurelia-sidebar-bg:' + sb + ' !important;--aurelia-card-border:' + cb + ' !important;--aurelia-card-border-hover:' + cb + ' !important;--aurelia-card-rim-bg:' + rim + ' !important;--aurelia-btn-primary-bg:' + btnBg + ' !important;--aurelia-btn-primary-text:' + btnText + ' !important;}' +
              '#app-sidebar,#mobile-user-menu-drawer,#mobile-drawer,.mobile-sidebar-drawer,#app-mobile-header,#btn-sidebar-collapse,#app-sidebar.is-collapsed #btn-sidebar-collapse{background:' + sb + ' !important;background-color:' + sb + ' !important;}' + (function() {
                var h = (sb || '').replace('#', '');
                if (h.length === 3) h = h[0] + h[0] + h[1] + h[1] + h[2] + h[2];
                var sr = parseInt(h.substring(0, 2), 16) || 0,
                  sg = parseInt(h.substring(2, 4), 16) || 0,
                  sbl = parseInt(h.substring(4, 6), 16) || 0;
                var isL = ((0.2126 * sr + 0.7152 * sg + 0.0722 * sbl) > 165);
                var isAmb = (sb.toUpperCase() === '#FCA311' || (sr > 200 && sg > 130 && sbl < 80));
                if (isL) {
                  document.documentElement.classList.add('aurelia-sidebar-light');
                } else {
                  document.documentElement.classList.remove('aurelia-sidebar-light');
                }
                if (isAmb) {
                  document.documentElement.classList.add('aurelia-sidebar-amber');
                } else {
                  document.documentElement.classList.remove('aurelia-sidebar-amber');
                }
                var ac = isL ? '#000000' : '#FFFFFF';
                return '#btn-sidebar-collapse,#btn-sidebar-collapse svg,#btn-sidebar-collapse svg path,#btn-sidebar-collapse path,#app-sidebar.is-collapsed #btn-sidebar-collapse,#app-sidebar.is-collapsed #btn-sidebar-collapse svg,#app-sidebar.is-collapsed #btn-sidebar-collapse svg path,#btn-sidebar-collapse:hover svg,#btn-sidebar-collapse:hover svg path,#app-sidebar.is-collapsed #btn-sidebar-collapse:hover svg,#app-sidebar.is-collapsed #btn-sidebar-collapse:hover svg path{color:' + ac + ' !important;stroke:' + ac + ' !important;}';
              })() +
              (isDef ? '.Aurelia-card,.aurelia-card,.finset-card,.spatial-card,#section-dashboard .Aurelia-card,#main-app-content .Aurelia-card,.glass-money-flow{border:0.1px solid rgba(255,255,255,0.82) !important;outline:0px !important;outline-width:0px !important;overflow:hidden !important;border-radius:28px !important;clip-path:inset(0 round 28px) !important;-webkit-clip-path:inset(0 round 28px) !important;backdrop-filter:none !important;-webkit-backdrop-filter:none !important;}.Aurelia-card::before,.aurelia-card::before,.finset-card::before,.spatial-card::before,#section-dashboard .Aurelia-card::before,#main-app-content .Aurelia-card::before,.glass-money-flow::before{background:' + rim + ' !important;border-radius:inherit !important;overflow:hidden !important;}' : '.Aurelia-card,.aurelia-card,.finset-card,.spatial-card,#section-dashboard .Aurelia-card,#main-app-content .Aurelia-card,.glass-money-flow,.Aurelia-card:hover,.aurelia-card:hover,.finset-card:hover,.spatial-card:hover,#section-dashboard .Aurelia-card:hover,#main-app-content .Aurelia-card:hover,.glass-money-flow:hover{border:0.1px solid ' + cb + ' !important;border-color:' + cb + ' !important;outline:0px !important;outline-width:0px !important;overflow:hidden !important;border-radius:28px !important;clip-path:inset(0 round 28px) !important;-webkit-clip-path:inset(0 round 28px) !important;backdrop-filter:none !important;-webkit-backdrop-filter:none !important;}.Aurelia-card::before,.aurelia-card::before,.finset-card::before,.spatial-card::before,#section-dashboard .Aurelia-card::before,#main-app-content .Aurelia-card::before,.glass-money-flow::before{display:none !important;content:none !important;}') +
              '.btn-Aurelia-primary,.btn-aurelia-primary,.btn-finset-primary,.btn-view-order-items,.btn-order-to-bill,.quick-nav-bill,#btn-theme-save,#btn-save-profile,#btn-confirm-reset-action,button.btn-finset-primary,button.btn-Aurelia-primary{background:' + btnBg + ' !important;background-color:' + btnBg + ' !important;color:' + btnText + ' !important;border-color:' + btnBorder + ' !important;box-shadow:none !important;}' +
              '.btn-Aurelia-primary *,.btn-aurelia-primary *,.btn-finset-primary *,.btn-view-order-items *,.btn-order-to-bill *,.quick-nav-bill *{color:' + btnText + ' !important;}' +
              '.btn-Aurelia-primary:hover,.btn-aurelia-primary:hover,.btn-finset-primary:hover,.btn-view-order-items:hover,.btn-order-to-bill:hover,.quick-nav-bill:hover,#btn-theme-save:hover{filter:brightness(0.92) !important;color:' + btnText + ' !important;box-shadow:none !important;}.btn-Aurelia-primary:active,.btn-aurelia-primary:active,.btn-finset-primary:active{box-shadow:none !important;}';
            document.head.appendChild(st);
            // Instant Early Favicon Sync with Saved Brand Name, Card Border Color, and Custom Logo Image
            try {
              var cLogo = localStorage.getItem('aurelia_custom_brand_logo_img');
              var fUrl = '';
              var isSvg = false;
              if (cLogo) {
                fUrl = cLogo;
                isSvg = cLogo.indexOf('image/svg') !== -1;
              } else {
                var bn = localStorage.getItem('aurelia_custom_brand_name');
                var cleanB = (bn && bn.trim()) ? bn.trim().toUpperCase() : 'AURELIA';
                var initChar = cleanB.charAt(0) || 'A';
                var logoBg = cb || '#FCA311';
                var h = logoBg.replace('#', '');
                if (h.length === 3) h = h[0] + h[0] + h[1] + h[1] + h[2] + h[2];
                var lr = parseInt(h.substring(0, 2), 16) || 0,
                  lg = parseInt(h.substring(2, 4), 16) || 0,
                  lb = parseInt(h.substring(4, 6), 16) || 0;
                var isL = ((0.2126 * lr + 0.7152 * lg + 0.0722 * lb) > 165);
                var ac = isL ? '#14213D' : '#FFFFFF';
                var pf = isL ? (logoBg.toUpperCase() === '#FFFFFF' ? '#FCA311' : '#FFFFFF') : '#FCA311';
                var fSvg = '';
                if (cleanB === 'AURELIA') {
                  fSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200"><circle cx="100" cy="100" r="95" fill="' + logoBg + '"/><circle cx="100" cy="100" r="86" fill="none" stroke="' + ac + '" stroke-width="2.2"/><path d="M58 162 L100 46 L142 162" fill="none" stroke="' + ac + '" stroke-width="8" stroke-linecap="round" stroke-linejoin="round"/><line x1="71" y1="126" x2="129" y2="126" stroke="' + ac + '" stroke-width="6" stroke-linecap="round"/><circle cx="100" cy="104" r="8.5" fill="' + pf + '"/></svg>';
                } else {
                  fSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200"><circle cx="100" cy="100" r="95" fill="' + logoBg + '"/><circle cx="100" cy="100" r="86" fill="none" stroke="' + ac + '" stroke-width="2.2"/><text x="100" y="110" text-anchor="middle" dominant-baseline="central" fill="' + ac + '" font-family="Georgia, serif" font-weight="700" font-size="115">' + initChar + '</text></svg>';
                }
                fUrl = 'data:image/svg+xml,' + encodeURIComponent(fSvg);
                isSvg = true;
              }
              var prevIcons = document.querySelectorAll("link[rel*='icon']");
              for (var k = 0; k < prevIcons.length; k++) {
                if (prevIcons[k].parentNode) prevIcons[k].parentNode.removeChild(prevIcons[k]);
              }
              var nLink = document.createElement('link');
              nLink.rel = 'icon';
              if (isSvg) nLink.type = 'image/svg+xml';
              nLink.href = fUrl;
              document.head.appendChild(nLink);
            } catch (e) {}
          }
        } catch (e) {}
      })();
    </script>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="icon" type="image/svg+xml" href="<?php echo $basePath; ?>assets/img/aurelia-mark.svg">
    <link rel="icon" type="image/png" href="<?php echo $basePath; ?>assets/img/logo.png">
    <link rel="apple-touch-icon" href="<?php echo $basePath; ?>assets/img/aurelia-mark.svg">
    <meta name="description"
      content="Aurelia Hotel Financial & Billing System - Modern SaaS Dashboard for Front Desk POS and Revenue Operations">

    <!-- Google Fonts: Cormorant Garamond (Brand Serif), Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
      href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700;800;900&display=swap"
      rel="stylesheet">
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&text=%E2%82%B90123456789.,+-%2F%25%E2%86%91%E2%97%8F&display=swap"
      rel="stylesheet">

    <!-- Google Identity Services (GIS) for Google Sign-In -->
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <!-- Tailwind CSS CDN with Custom Aurelia Palette -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        darkMode: 'class',
        theme: {
          extend: {
            fontSize: {
              'md': '1rem',
            },
            fontFamily: {
              sans: ['"Plus Jakarta Sans"', 'Inter', 'system-ui', '-apple-system', 'sans-serif'],
            },
            colors: {
              brand: {
                white: '#FFFFFF',
                gray: '#E5E5E5',
                amber: '#FCA311',
                navy: '#14213D',
                black: '#000000'
              },
              aurelia: {
                base: '#FFFFFF',
                neutral: '#E5E5E5',
                accent: '#FCA311',
                'accent-hover': '#E5920A',
                navy: '#14213D',
                black: '#000000',
                bg: '#FFFFFF',
                sidebar: '#FFFFFF',
                card: '#FFFFFF',
                border: '#E5E5E5',
                dark: '#14213D',
                muted: '#5C677D',
                sub: '#7D889E',
                purple: '#FCA311',
                'purple-hover': '#E5920A',
                'purple-light': '#FFF5E6',
                'purple-soft': '#FDF9F2',
                lilac: '#14213D',
                lilacLight: '#E8ECF5',
                green: '#12B76A',
                'green-bg': '#ECFDF3',
                red: '#F04438',
                'red-bg': '#FEF3F2'
              },
              Aurelia: {
                base: '#FFFFFF',
                neutral: '#E5E5E5',
                accent: '#FCA311',
                'accent-hover': '#E5920A',
                navy: '#14213D',
                black: '#000000',
                bg: '#FFFFFF',
                sidebar: '#FFFFFF',
                card: '#FFFFFF',
                border: '#E5E5E5',
                dark: '#14213D',
                muted: '#5C677D',
                sub: '#7D889E',
                purple: '#FCA311',
                'purple-hover': '#E5920A',
                'purple-light': '#FFF5E6',
                'purple-soft': '#FDF9F2',
                lilac: '#14213D',
                lilacLight: '#E8ECF5',
                green: '#12B76A',
                'green-bg': '#ECFDF3',
                red: '#F04438',
                'red-bg': '#FEF3F2'
              },
              finset: {
                base: '#FFFFFF',
                neutral: '#E5E5E5',
                accent: '#FCA311',
                'accent-hover': '#E5920A',
                navy: '#14213D',
                black: '#000000',
                bg: '#FFFFFF',
                sidebar: '#FFFFFF',
                card: '#FFFFFF',
                border: '#E5E5E5',
                dark: '#14213D',
                muted: '#5C677D',
                sub: '#7D889E',
                purple: '#FCA311',
                'purple-hover': '#E5920A',
                'purple-light': '#FFF5E6',
                'purple-soft': '#FDF9F2',
                lilac: '#14213D',
                lilacLight: '#E8ECF5',
                green: '#12B76A',
                'green-bg': '#ECFDF3',
                red: '#F04438',
                'red-bg': '#FEF3F2'
              }
            },
            borderRadius: {
              '3xl': '24px',
              '4xl': '32px'
            },
            boxShadow: {
              'card': '0 2px 14px 0 rgba(20, 33, 61, 0.04)',
              'card-hover': '0 8px 30px 0 rgba(20, 33, 61, 0.08)',
              'purple': 'none',
              'amber': 'none',
              'navy': '0 4px 16px -2px rgba(20, 33, 61, 0.35)'
            }
          }
        }
      }
    </script>

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>

    <!-- jsPDF & AutoTable CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
    <!-- html2canvas for Pine Labs high fidelity receipt rendering -->
    <script src="<?php echo $basePath; ?>assets/js/html2canvas.min.js"></script>
    <script>
      if (typeof html2canvas === 'undefined') {
        document.write('<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"><\/script>');
      }
    </script>

    <!-- SweetAlert2 Modal Engine -->
    <script src="<?php echo $basePath; ?>assets/js/sweetalert2.all.min.js"></script>
    <script>
      if (typeof Swal === 'undefined') {
        document.write('<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"><\/script>');
      }
    </script>

    <style>
      :root {
        --aurelia-sidebar-bg: #494D5F;
        --aurelia-card-border: rgba(255, 255, 255, 0.82);
        --aurelia-card-border-hover: rgba(255, 255, 255, 0.98);
        --aurelia-card-rim-bg: linear-gradient(135deg, rgba(255, 255, 255, 1) 0%, rgba(255, 255, 255, 0.5) 30%, rgba(255, 255, 255, 0.1) 65%, rgba(255, 255, 255, 0.75) 100%);
        --app-bg: #F4F5F7;
        --sidebar-bg: #E5E5E5;
        --card-bg: rgba(255, 255, 255, 0.92);
        --card-border: #E5E5E5;
        --primary-accent: #FCA311;
        --primary-accent-hover: #E5920A;
        --primary-accent-light: rgba(252, 163, 17, 0.16);
        --contrast-navy: #14213D;
        --contrast-navy-hover: #0F1A30;
        --contrast-black: #000000;
        --neutral-gray: #E5E5E5;
        --text-main: #14213D;
        --text-muted: #5C677D;
        --card-radius: 26px;

        --primary-purple: #FCA311;
        --primary-purple-hover: #E5920A;
        --primary-purple-light: rgba(252, 163, 17, 0.16);
        --lilac-bar: #14213D;
      }

      body {
        font-family: 'Plus Jakarta Sans', Inter, system-ui, -apple-system, sans-serif;
        background-color: #F4F5F7 !important;
        color: #14213D !important;
        -webkit-font-smoothing: antialiased;
        transition: background-color 0.2s ease, color 0.2s ease;
        min-height: 100vh;
        overflow-x: hidden;
        overflow-x: clip;
      }

      /* Silky Satin Metallic Slate Canvas Background (Matches 3D Glassmorphism Reference Photo) */
      #main-app-content {
        background:
          radial-gradient(ellipse 90% 60% at 15% 10%, rgba(255, 255, 255, 0.6) 0%, transparent 60%),
          radial-gradient(ellipse 70% 50% at 85% 85%, rgba(185, 200, 220, 0.45) 0%, transparent 65%),
          radial-gradient(ellipse 60% 40% at 50% 40%, rgba(255, 255, 255, 0.35) 0%, transparent 70%),
          linear-gradient(135deg, #CFD8E3 0%, #DCE4ED 35%, #D0D9E4 70%, #CAD4E1 100%) !important;
        position: relative;
        min-height: 100vh;
      }

      /* Reset extra top margins on all view sections to keep spacing tight and clean */
      #main-app-content section {
        margin-top: 0 !important;
      }

      /* ========================================================================= */
      /* ULTRA-REALISTIC 3D GLASSMORPHISM CARD ENGINE (Matching Reference Photo)   */
      /* Applied across the whole website dashboard (NOT the sidebar)              */
      /* ========================================================================= */
      .Aurelia-card,
      .aurelia-card,
      .finset-card,
      .spatial-card,
      #section-dashboard .Aurelia-card,
      #main-app-content .Aurelia-card,
      .glass-money-flow {
        position: relative;
        background: linear-gradient(135deg,
            rgba(255, 255, 255, 0.78) 0%,
            rgba(255, 255, 255, 0.48) 45%,
            rgba(235, 243, 252, 0.62) 100%) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border: 0.1px solid var(--aurelia-card-border, rgba(255, 255, 255, 0.82)) !important;
        border-radius: 28px !important;
        clip-path: inset(0 round 28px) !important;
        -webkit-clip-path: inset(0 round 28px) !important;
        box-shadow:
          /* Specular rim highlight on top & left (mimics light source) */
          inset 1.5px 1.5px 2px 0px rgba(255, 255, 255, 0.98),
          /* Subdued bevel refraction rim */
          inset 0.5px 0.5px 1px 0px rgba(255, 255, 255, 0.9),
          /* Soft darker refraction depth on bottom & right */
          inset -1.5px -1.5px 2.5px 0px rgba(15, 23, 42, 0.08),
          /* Volumetric inner diffusion glow */
          inset 0 0 32px 0px rgba(255, 255, 255, 0.35),
          /* Physical floating drop shadow onto satin slate backdrop */
          0 24px 48px -12px rgba(15, 23, 42, 0.14),
          0 8px 18px -4px rgba(15, 23, 42, 0.07),
          /* Crisp outer rim outline */
          0 0 0 1px rgba(255, 255, 255, 0.4) !important;
        transition:
          transform 0.28s cubic-bezier(0.16, 1, 0.3, 1),
          box-shadow 0.28s cubic-bezier(0.16, 1, 0.3, 1),
          border-color 0.28s ease !important;
        overflow: hidden !important;
        z-index: 10;
      }

      /* Double-beveled 3D Rim Specular Light Pseudo-Element */
      .Aurelia-card::before,
      .aurelia-card::before,
      .finset-card::before,
      .spatial-card::before,
      #section-dashboard .Aurelia-card::before,
      #main-app-content .Aurelia-card::before,
      .glass-money-flow::before {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: inherit !important;
        overflow: hidden !important;
        padding: 1.5px;
        background: var(--aurelia-card-rim-bg, linear-gradient(135deg, rgba(255, 255, 255, 1) 0%, rgba(255, 255, 255, 0.5) 30%, rgba(255, 255, 255, 0.1) 65%, rgba(255, 255, 255, 0.75) 100%));
        mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        pointer-events: none;
        z-index: 2;
        transition: background 0.3s ease, opacity 0.3s ease;
      }

      /* Card Elevation on Hover */
      .Aurelia-card:hover,
      .aurelia-card:hover,
      .finset-card:hover,
      .spatial-card:hover,
      #section-dashboard .Aurelia-card:hover,
      #main-app-content .Aurelia-card:hover,
      .glass-money-flow:hover {
        transform: translateY(-3px) !important;
        border-color: var(--aurelia-card-border-hover, var(--aurelia-card-border, rgba(255, 255, 255, 0.98))) !important;
        box-shadow:
          inset 1.5px 1.5px 2px 0px rgba(255, 255, 255, 1),
          inset 0.5px 0.5px 1px 0px rgba(255, 255, 255, 0.95),
          inset -1.5px -1.5px 2.5px 0px rgba(15, 23, 42, 0.09),
          inset 0 0 36px 0px rgba(255, 255, 255, 0.45),
          0 30px 60px -12px rgba(15, 23, 42, 0.18),
          0 12px 24px -4px rgba(15, 23, 42, 0.09),
          0 0 0 1px rgba(255, 255, 255, 0.5) !important;
      }

      .Aurelia-card:hover::before,
      .aurelia-card:hover::before,
      .finset-card:hover::before,
      .spatial-card:hover::before,
      #section-dashboard .Aurelia-card:hover::before,
      #main-app-content .Aurelia-card:hover::before,
      .glass-money-flow:hover::before {
        background: linear-gradient(135deg,
            rgba(255, 255, 255, 1) 0%,
            rgba(255, 255, 255, 0.8) 40%,
            rgba(252, 163, 17, 0.4) 70%,
            rgba(255, 255, 255, 1) 100%);
      }

      /* Circular ↗ Frosted Glass Action Button */
      .btn-circle-arrow,
      #section-dashboard .btn-circle-arrow {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.85) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border: 1px solid rgba(255, 255, 255, 0.9) !important;
        box-shadow:
          inset 1px 1px 1.5px rgba(255, 255, 255, 0.95),
          0 2px 6px rgba(15, 23, 42, 0.06) !important;
        color: #14213D !important;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.22s cubic-bezier(0.34, 1.56, 0.64, 1);
        cursor: pointer;
      }

      .Aurelia-card:hover .btn-circle-arrow {
        border-color: rgba(255, 255, 255, 1) !important;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.1) !important;
        transform: translate(1px, -1px);
      }

      .btn-circle-arrow:hover,
      #section-dashboard .btn-circle-arrow:hover {
        background: #FCA311 !important;
        color: #000000 !important;
        border-color: #FCA311 !important;
        box-shadow: none !important;
        transform: translate(2px, -2px) rotate(12deg) scale(1.08) !important;
      }

      /* ========================================================================= */
      /* SIDEBAR NAVIGATION IN SOPHISTICATED DEEP SLATE (#494D5F)                  */
      /* ========================================================================= */
      #mobile-drawer-backdrop {
        z-index: 90 !important;
      }

      @media (max-width: 1023px) {

        body.sidebar-open #topbar-device-id-badge,
        body.sidebar-open [id*="device-id-badge"] {
          display: none !important;
          opacity: 0 !important;
          visibility: hidden !important;
          pointer-events: none !important;
        }
      }

      #mobile-user-menu-backdrop {
        z-index: 9998 !important;
      }

      #mobile-user-menu-drawer {
        z-index: 9999 !important;
        background: var(--aurelia-sidebar-bg, #494D5F) !important;
      }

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
        section>div.flex,
        section>div>div.flex {
          flex-wrap: wrap !important;
          max-width: 100% !important;
        }

        /* Protect typography from blowing out containers on 320px - 430px screens */
        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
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
        input,
        select,
        textarea,
        .Aurelia-input {
          max-width: 100% !important;
          font-size: 12px !important;
        }

        /* Equalize and protect metric grids */
        .grid.grid-cols-2 {
          gap: 0.5rem !important;
        }

        /* Universal modal dialog containment on small screens */
        .fixed>.Aurelia-card,
        .fixed>div[class*="Aurelia-card"],
        div[id^="modal-"]>.Aurelia-card,
        div[id^="modal-"]>div {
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

      #app-sidebar {
        background: var(--aurelia-sidebar-bg, #494D5F) !important;
        border-right: 1px solid rgba(255, 255, 255, 0.08) !important;
        box-shadow: 4px 0 24px rgba(15, 23, 42, 0.12) !important;
        transition: width 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: visible !important;
      }

      #app-sidebar #sidebar-brand-wrapper {
        background: transparent !important;
        background-image: none !important;
        border: none !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        padding: 0 !important;
      }

      #sidebar-brand-title h2 {
        color: #FFFFFF !important;
      }

      #sidebar-brand-title span {
        color: #CBD5E1 !important;
      }

      #sidebar-logo-mark {
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
        width: 42px !important;
        height: 42px !important;
        object-fit: contain;
      }

      .Aurelia-nav-item,
      .aurelia-nav-item,
      .finset-nav-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        border-radius: 18px;
        font-size: 14px;
        font-weight: 600;
        color: #E2E8F0 !important;
        transition: all 0.18s ease;
        cursor: pointer;
      }

      .Aurelia-nav-item svg,
      .aurelia-nav-item svg,
      .finset-nav-item svg {
        stroke: rgba(255, 255, 255, 0.75) !important;
        transition: stroke 0.18s ease;
      }

      .Aurelia-nav-item:hover,
      .aurelia-nav-item:hover,
      .finset-nav-item:hover {
        color: #FFFFFF !important;
        background: rgba(255, 255, 255, 0.12) !important;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1) !important;
      }

      .Aurelia-nav-item:hover svg,
      .aurelia-nav-item:hover svg,
      .finset-nav-item:hover svg {
        stroke: #FCA311 !important;
      }

      .Aurelia-nav-item.active,
      .aurelia-nav-item.active,
      .finset-nav-item.active,
      .Aurelia-nav-item.aurelia-pinned-pill,
      .Aurelia-nav-item.aurelia-pinned-pill:hover {
        background: #1E212D !important;
        color: #FFFFFF !important;
        font-weight: 700 !important;
        box-shadow: none !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
      }

      .Aurelia-nav-item.active svg,
      .aurelia-nav-item.active svg,
      .finset-nav-item.active svg,
      .Aurelia-nav-item.aurelia-pinned-pill svg,
      .Aurelia-nav-item.aurelia-pinned-pill:hover svg {
        stroke: #FCA311 !important;
      }

      /* Sidebar Badge Pills against #494D5F (Uniform amber style matching the "0" order badge) */
      #app-sidebar .sidebar-badge,
      #app-sidebar #badge-pending-orders,
      #app-sidebar #badge-menu-count,
      #app-sidebar #badge-customers-count {
        background: #FCA311 !important;
        border: 1px solid #FCA311 !important;
        color: #000000 !important;
        font-weight: 700 !important;
        font-size: 11px !important;
        line-height: 1 !important;
        padding: 2px 7px !important;
        border-radius: 9999px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
      }

      /* Primary Filled Amber Pill Button */
      .btn-Aurelia-primary,
      .btn-aurelia-primary,
      .btn-finset-primary {
        background: var(--aurelia-btn-primary-bg, #FCA311) !important;
        color: var(--aurelia-btn-primary-text, #000000) !important;
        border-radius: 9999px;
        padding: 9px 18px;
        font-size: 13px;
        font-weight: 700;
        box-shadow: none !important;
        transition: all 0.18s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        cursor: pointer;
        border: 1px solid rgba(0, 0, 0, 0.08) !important;
      }

      .btn-Aurelia-primary:hover,
      .btn-aurelia-primary:hover,
      .btn-finset-primary:hover {
        background: #E5920A !important;
        color: #000000 !important;
        box-shadow: none !important;
        transform: translateY(-1px);
      }

      .btn-Aurelia-primary:active,
      .btn-aurelia-primary:active,
      .btn-finset-primary:active {
        transform: translateY(1px);
      }

      /* Secondary Clean Pill Button */
      .btn-Aurelia-secondary,
      .btn-aurelia-secondary,
      .btn-finset-secondary {
        background: #FFFFFF !important;
        color: #14213D !important;
        border: 1px solid #E5E5E5 !important;
        border-radius: 9999px;
        padding: 9px 18px;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.18s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        cursor: pointer;
        box-shadow: 0 1px 3px rgba(20, 33, 61, 0.05) !important;
      }

      .btn-Aurelia-secondary:hover,
      .btn-aurelia-secondary:hover,
      .btn-finset-secondary:hover {
        border-color: #FCA311 !important;
        color: #14213D !important;
        background: #FDF9F2 !important;
        box-shadow: none !important;
      }

      /* Danger Pill Button */
      .btn-Aurelia-danger,
      .btn-aurelia-danger,
      .btn-finset-danger {
        background: #FEF3F2 !important;
        color: #F04438 !important;
        border: 1px solid #FECDCA !important;
        border-radius: 9999px;
        padding: 8px 16px;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.18s ease;
        cursor: pointer;
      }

      .btn-Aurelia-danger:hover,
      .btn-aurelia-danger:hover,
      .btn-finset-danger:hover {
        background: #F04438 !important;
        color: #FFFFFF !important;
        border-color: #F04438 !important;
      }

      /* Frosted Glass Inputs */
      .Aurelia-input,
      .aurelia-input,
      .finset-input {
        background: rgba(255, 255, 255, 0.88) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border: 1.5px solid rgba(255, 255, 255, 0.85) !important;
        border-radius: 14px;
        padding: 10px 14px;
        font-size: 13px;
        color: #0F172A !important;
        box-shadow:
          inset 1px 1px 1.5px rgba(255, 255, 255, 0.95),
          0 1px 3px rgba(15, 23, 42, 0.04) !important;
        transition: all 0.2s ease;
      }

      .Aurelia-input::placeholder,
      .aurelia-input::placeholder,
      .finset-input::placeholder {
        color: #94A3B8 !important;
      }

      .Aurelia-input:focus,
      .aurelia-input:focus,
      .finset-input:focus {
        outline: none;
        border-color: rgba(255, 255, 255, 1) !important;
        background: rgba(255, 255, 255, 0.96) !important;
        box-shadow:
          inset 1px 1px 1.5px rgba(255, 255, 255, 1),
          0 0 0 3px rgba(252, 163, 17, 0.25),
          0 4px 12px rgba(15, 23, 42, 0.06) !important;
      }

      /* Capsule Pill Header for Tables (Frosted Glass) */
      .Aurelia-table-header,
      .aurelia-table-header,
      .finset-table-header {
        background: rgba(255, 255, 255, 0.75) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border: 1px solid rgba(255, 255, 255, 0.75) !important;
        border-radius: 0;
        color: #475569 !important;
      }

      /* Collapsed Sidebar Mode Styling */
      #app-sidebar.is-collapsed {
        width: 5rem !important;
        overflow: visible !important;
      }

      #app-sidebar.is-collapsed .sidebar-label,
      #app-sidebar.is-collapsed #sidebar-brand-title,
      #app-sidebar.is-collapsed .sidebar-submenu,
      #app-sidebar.is-collapsed #chevron-nav-hr,
      #app-sidebar.is-collapsed #chevron-nav-dept,
      #app-sidebar.is-collapsed .Aurelia-nav-item svg.sidebar-label,
      #app-sidebar.is-collapsed .aurelia-nav-item svg.sidebar-label,
      #app-sidebar.is-collapsed .finset-nav-item svg.sidebar-label,
      #app-sidebar.is-collapsed svg.sidebar-label {
        display: none !important;
      }

      /* Collapsed Sidebar: Notification Badge Dot on Icon (Number hidden, yellow dot shown) */
      #app-sidebar.is-collapsed .sidebar-badge,
      #app-sidebar.is-collapsed #badge-pending-orders,
      #app-sidebar.is-collapsed #badge-menu-count,
      #app-sidebar.is-collapsed #badge-customers-count {
        display: block !important;
        position: absolute !important;
        top: 8px !important;
        right: 8px !important;
        width: 8px !important;
        height: 8px !important;
        min-width: 8px !important;
        max-width: 8px !important;
        padding: 0 !important;
        margin: 0 !important;
        border-radius: 9999px !important;
        background: #FCA311 !important;
        box-shadow: 0 0 0 1.5px #3F4354 !important;
        border: none !important;
        color: transparent !important;
        font-size: 0 !important;
        line-height: 0 !important;
        overflow: hidden !important;
        pointer-events: none !important;
        z-index: 20 !important;
        transform: none !important;
      }

      #app-sidebar .sidebar-badge.hidden,
      #app-sidebar #badge-pending-orders.hidden,
      #app-sidebar.is-collapsed .sidebar-badge.hidden,
      #app-sidebar.is-collapsed #badge-pending-orders.hidden {
        display: none !important;
      }

      #app-sidebar.is-collapsed .Aurelia-nav-item.active .sidebar-badge,
      #app-sidebar.is-collapsed .aurelia-nav-item.active .sidebar-badge,
      #app-sidebar.is-collapsed .finset-nav-item.active .sidebar-badge {
        box-shadow: 0 0 0 1.5px #1E212D !important;
      }

      #app-sidebar.is-collapsed .sidebar-pad {
        padding-left: 0.75rem !important;
        padding-right: 0.75rem !important;
      }

      #app-sidebar.is-collapsed .sidebar-section-header {
        padding: 6px 0 !important;
        display: flex;
        justify-content: center;
      }

      #app-sidebar.is-collapsed .sidebar-section-divider {
        width: 24px !important;
        margin: 4px auto !important;
      }

      #app-sidebar.is-collapsed #sidebar-brand-wrapper {
        position: static !important;
        justify-content: center !important;
        margin-bottom: 2rem !important;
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
        position: relative !important;
      }

      #app-sidebar.is-collapsed .Aurelia-nav-item.active,
      #app-sidebar.is-collapsed .aurelia-nav-item.active,
      #app-sidebar.is-collapsed .finset-nav-item.active,
      #app-sidebar.is-collapsed .Aurelia-nav-item.aurelia-pinned-pill,
      #app-sidebar.is-collapsed .Aurelia-nav-item.aurelia-pinned-pill:hover {
        background: #1E212D !important;
        color: #FFFFFF !important;
        box-shadow: none !important;
        border: 1px solid rgba(255, 255, 255, 0.15) !important;
      }

      #app-sidebar.is-collapsed .Aurelia-nav-item.active svg,
      #app-sidebar.is-collapsed .aurelia-nav-item.active svg,
      #app-sidebar.is-collapsed .finset-nav-item.active svg,
      #app-sidebar.is-collapsed .Aurelia-nav-item.aurelia-pinned-pill svg,
      #app-sidebar.is-collapsed .Aurelia-nav-item.aurelia-pinned-pill:hover svg {
        stroke: #FCA311 !important;
      }

      #app-sidebar.is-collapsed .Aurelia-nav-item>div,
      #app-sidebar.is-collapsed .aurelia-nav-item>div,
      #app-sidebar.is-collapsed .finset-nav-item>div {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        margin: 0 !important;
        padding: 0 !important;
        gap: 0 !important;
        width: 100% !important;
        height: 100% !important;
      }

      #app-sidebar.is-collapsed .Aurelia-nav-item>div>svg,
      #app-sidebar.is-collapsed .aurelia-nav-item>div>svg,
      #app-sidebar.is-collapsed .finset-nav-item>div>svg {
        margin: 0 !important;
        display: block !important;
      }

      #btn-sidebar-collapse {
        position: absolute;
        right: -20px;
        top: 50% !important;
        transform: translateY(-50%) !important;
        z-index: 60;
        width: 20px;
        height: 72px;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding-left: 3px !important;
        background: var(--aurelia-sidebar-bg, #494D5F) !important;
        border: none !important;
        color: #FFFFFF !important;
        box-shadow: none !important;
        cursor: pointer;
        -webkit-mask-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 72'%3E%3Cpath d='M 0,0 C 0,10 6,17 14,20 C 18,22 20,28 20,36 C 20,44 18,50 14,52 C 6,55 0,62 0,72 Z' fill='%23000000'/%3E%3C/svg%3E");
        mask-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 72'%3E%3Cpath d='M 0,0 C 0,10 6,17 14,20 C 18,22 20,28 20,36 C 20,44 18,50 14,52 C 6,55 0,62 0,72 Z' fill='%23000000'/%3E%3C/svg%3E");
        -webkit-mask-size: 100% 100%;
        mask-size: 100% 100%;
        -webkit-mask-repeat: no-repeat;
        mask-repeat: no-repeat;
        clip-path: path('M 0,0 C 0,10 6,17 14,20 C 18,22 20,28 20,36 C 20,44 18,50 14,52 C 6,55 0,62 0,72 Z');
        -webkit-clip-path: path('M 0,0 C 0,10 6,17 14,20 C 18,22 20,28 20,36 C 20,44 18,50 14,52 C 6,55 0,62 0,72 Z');
        transition: background 0.2s cubic-bezier(0.4, 0, 0.2, 1), color 0.2s cubic-bezier(0.4, 0, 0.2, 1);
      }

      #btn-sidebar-collapse,
      #btn-sidebar-collapse svg,
      #btn-sidebar-collapse svg path,
      #btn-sidebar-collapse path,
      #app-sidebar.is-collapsed #btn-sidebar-collapse,
      #app-sidebar.is-collapsed #btn-sidebar-collapse svg,
      #app-sidebar.is-collapsed #btn-sidebar-collapse svg path,
      #btn-sidebar-collapse:hover svg,
      #btn-sidebar-collapse:hover svg path,
      #btn-sidebar-collapse:hover path,
      #app-sidebar.is-collapsed #btn-sidebar-collapse:hover svg,
      #app-sidebar.is-collapsed #btn-sidebar-collapse:hover svg path {
        color: #FFFFFF !important;
        stroke: #FFFFFF !important;
      }

      #app-sidebar.sidebar-light-mode #btn-sidebar-collapse,
      #app-sidebar.sidebar-light-mode #btn-sidebar-collapse svg,
      #app-sidebar.sidebar-light-mode #btn-sidebar-collapse svg path,
      #app-sidebar.sidebar-light-mode #btn-sidebar-collapse path,
      .sidebar-light-mode #btn-sidebar-collapse,
      .sidebar-light-mode #btn-sidebar-collapse svg,
      .sidebar-light-mode #btn-sidebar-collapse svg path,
      .sidebar-light-mode #btn-sidebar-collapse path,
      #app-sidebar.sidebar-light-mode #btn-sidebar-collapse:hover svg,
      #app-sidebar.sidebar-light-mode #btn-sidebar-collapse:hover svg path,
      .sidebar-light-mode #btn-sidebar-collapse:hover svg,
      .sidebar-light-mode #btn-sidebar-collapse:hover svg path {
        color: #000000 !important;
        stroke: #000000 !important;
      }

      #btn-sidebar-collapse::before,
      #btn-sidebar-collapse::after {
        display: none !important;
        content: none !important;
      }

      #btn-sidebar-collapse:hover,

      #app-sidebar.is-collapsed #btn-sidebar-collapse {
        position: absolute;
        right: -20px;
        top: 50% !important;
        transform: translateY(-50%) !important;
        z-index: 60;
        width: 20px;
        height: 72px;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding-left: 3px !important;
        background: var(--aurelia-sidebar-bg, #494D5F) !important;
        box-shadow: none !important;
        border: none !important;
        -webkit-mask-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 72'%3E%3Cpath d='M 0,0 C 0,10 6,17 14,20 C 18,22 20,28 20,36 C 20,44 18,50 14,52 C 6,55 0,62 0,72 Z' fill='%23000000'/%3E%3C/svg%3E");
        mask-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 72'%3E%3Cpath d='M 0,0 C 0,10 6,17 14,20 C 18,22 20,28 20,36 C 20,44 18,50 14,52 C 6,55 0,62 0,72 Z' fill='%23000000'/%3E%3C/svg%3E");
        -webkit-mask-size: 100% 100%;
        mask-size: 100% 100%;
        -webkit-mask-repeat: no-repeat;
        mask-repeat: no-repeat;
        clip-path: path('M 0,0 C 0,10 6,17 14,20 C 18,22 20,28 20,36 C 20,44 18,50 14,52 C 6,55 0,62 0,72 Z') !important;
        -webkit-clip-path: path('M 0,0 C 0,10 6,17 14,20 C 18,22 20,28 20,36 C 20,44 18,50 14,52 C 6,55 0,62 0,72 Z') !important;
        color: #FFFFFF !important;
        cursor: pointer;
      }

      @media (max-width: 1023.98px) {
        #app-sidebar {
          overflow: visible !important;
        }
        #btn-sidebar-collapse {
          display: flex !important;
          visibility: visible !important;
          opacity: 1 !important;
          pointer-events: auto !important;
          z-index: 105 !important;
        }
        #app-sidebar.-translate-x-full #btn-sidebar-collapse svg {
          transform: rotate(180deg) !important;
        }
        #app-sidebar:not(.-translate-x-full) #btn-sidebar-collapse svg {
          transform: rotate(0deg) !important;
        }
      }

      #app-sidebar.is-collapsed #btn-sidebar-help,
      #app-sidebar.is-collapsed #btn-sidebar-logout {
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

      #btn-sidebar-help {
        display: inline-flex !important;
        align-items: center !important;
        height: 42px !important;
        border-radius: 14px !important;
        color: #E2E8F0 !important;
        transition: all 0.2s ease !important;
      }

      #btn-sidebar-help svg {
        stroke: rgba(255, 255, 255, 0.75) !important;
        transition: stroke 0.18s ease;
      }

      #btn-sidebar-help:hover {
        color: #FFFFFF !important;
        background: rgba(255, 255, 255, 0.12) !important;
      }

      #btn-sidebar-help:hover svg {
        stroke: #FCA311 !important;
      }

      #btn-sidebar-logout {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 42px !important;
        height: 42px !important;
        border-radius: 14px !important;
        background: rgba(244, 63, 94, 0.22) !important;
        border: 1px solid rgba(244, 63, 94, 0.25) !important;
        color: #FFA39E !important;
        transition: all 0.2s ease !important;
      }

      #btn-sidebar-logout svg {
        stroke: #FFA39E !important;
        transition: stroke 0.18s ease, transform 0.18s ease;
      }

      #btn-sidebar-logout:hover {
        background: rgba(244, 63, 94, 0.35) !important;
        border-color: rgba(244, 63, 94, 0.45) !important;
        color: #FFFFFF !important;
      }

      #btn-sidebar-logout:hover svg {
        stroke: #FFFFFF !important;
        transform: scale(1.05);
      }

      #app-sidebar.is-collapsed #sidebar-bottom-row {
        flex-direction: column !important;
        gap: 10px !important;
      }

      /* ========================================================================= */
      /* DEDICATED SCROLLABLE QUICK LINKS SECTION                                  */
      /* ========================================================================= */
      #sidebar-quicklinks-scroll {
        scrollbar-width: thin;
        scrollbar-color: rgba(255, 255, 255, 0.22) transparent;
        overscroll-behavior: contain;
      }

      #sidebar-quicklinks-scroll::-webkit-scrollbar {
        width: 4px;
      }

      #sidebar-quicklinks-scroll::-webkit-scrollbar-track {
        background: transparent;
      }

      #sidebar-quicklinks-scroll::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.22);
        border-radius: 9999px;
        transition: background 0.2s ease;
      }

      #sidebar-quicklinks-scroll::-webkit-scrollbar-thumb:hover {
        background: #FCA311;
      }

      #app-sidebar.is-collapsed #sidebar-quicklinks-scroll {
        padding-left: 0.75rem !important;
        padding-right: 0.75rem !important;
      }

      /* Frosted Glass Metric Badge Pills */
      .stat-badge-pill,
      #section-dashboard .stat-badge-pill {
        background: rgba(255, 255, 255, 0.85) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border: 1px solid rgba(255, 255, 255, 0.85) !important;
        box-shadow:
          inset 1px 1px 1.5px rgba(255, 255, 255, 0.95),
          0 1px 3px rgba(15, 23, 42, 0.04) !important;
      }

      /* Progress Bars */
      .spatial-progress-track,
      #section-dashboard .spatial-progress-track {
        background: rgba(229, 231, 235, 0.75) !important;
        border: 1px solid rgba(255, 255, 255, 0.6) !important;
        box-shadow: inset 0 1px 2px rgba(20, 33, 61, 0.06) !important;
      }

      .spatial-progress-bar,
      #section-dashboard .spatial-progress-bar {
        box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.4), 0 1px 4px rgba(20, 33, 61, 0.12) !important;
      }

      /* Floating Tooltip Bubble for Money Flow Graph */
      .chart-tooltip-badge,
      .chart-glass-badge {
        position: absolute;
        background: #14213D !important;
        color: #FFFFFF !important;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 9999px;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
        box-shadow: 0 8px 20px -2px rgba(20, 33, 61, 0.3) !important;
        pointer-events: none;
        transform: translate(-50%, -120%);
        transition: all 0.25s ease;
        z-index: 20;
      }

      .chart-tooltip-badge::after,
      .chart-glass-badge::after {
        content: '';
        position: absolute;
        top: 100%;
        left: 50%;
        margin-left: -5px;
        border-width: 5px;
        border-style: solid;
        border-color: #14213D transparent transparent transparent;
      }

      /* ========================================================================= */
      /* NUMBER SCROLLER / ODOMETER DIGIT REEL ENGINE (Inter Font & Lining Nums)   */
      /* ========================================================================= */
      .num-scroller-wrap {
        display: inline-flex !important;
        align-items: center !important;
        vertical-align: baseline !important;
        line-height: 1.15 !important;
        font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
        font-variant-numeric: tabular-nums lining-nums !important;
        -moz-font-feature-settings: "tnum" 1, "lnum" 1 !important;
        -webkit-font-feature-settings: "tnum" 1, "lnum" 1 !important;
        font-feature-settings: "tnum" 1, "lnum" 1 !important;
        position: relative;
        user-select: none;
      }

      .num-scroller-col {
        display: inline-flex !important;
        align-items: flex-start !important;
        justify-content: center !important;
        position: relative;
        height: 1.15em !important;
        line-height: 1.15em !important;
        overflow: hidden;
        vertical-align: baseline !important;
        text-align: center;
        min-width: 0.6em;
      }

      .num-scroller-strip {
        display: flex;
        flex-direction: column;
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        will-change: transform;
        transform: translateY(0%);
      }

      .num-scroller-digit {
        height: 1.15em !important;
        line-height: 1.15em !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        text-align: center;
        font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
        font-variant-numeric: tabular-nums lining-nums !important;
      }

      .num-scroller-static {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        height: 1.15em !important;
        line-height: 1.15em !important;
        vertical-align: baseline !important;
        white-space: pre;
        font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
        font-variant-numeric: tabular-nums lining-nums !important;
      }

      .num-scroller-static.num-scroller-suffix {
        align-self: flex-end !important;
        margin-bottom: 0.12em !important;
      }

      /* Rupee Symbol Optical Alignment Engine */
      .num-currency-rupee,
      .rupee-symbol {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        position: relative !important;
        margin-right: 0.08em !important;
        font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
        font-variant-numeric: tabular-nums lining-nums !important;
        vertical-align: baseline !important;
        font-weight: inherit !important;
        line-height: 1 !important;
      }

      /* Primary Number Font Engine: Inter for all numbers across the website */
      .num-font,
      .tabular-nums,
      [class*="tabular-nums"],
      .num-scroller-wrap,
      .num-scroller-col,
      .num-scroller-digit,
      .num-scroller-static,
      .rupee-symbol,
      .num-currency-rupee,
      [id^="stat-"],
      [id*="-val-"],
      [id*="-pct-"],
      [id*="-total"],
      [id*="-badge-"],
      [id*="-count"],
      [id*="-amount"],
      .stat-badge-pill,
      .food-tier-item span,
      #card-dashboard-total-billing div,
      .money-flow-header span,
      #chart-march-tooltip span {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
        font-variant-numeric: tabular-nums lining-nums !important;
        -webkit-font-feature-settings: "tnum" 1, "lnum" 1 !important;
        font-feature-settings: "tnum" 1, "lnum" 1 !important;
      }

      /* Countable Number Roll Down Animation (from top to bottom) */
      @keyframes numberRollDown {
        0% {
          opacity: 0.35;
          transform: translateY(-8px);
        }

        100% {
          opacity: 1;
          transform: translateY(0);
        }
      }

      .number-roll-active {
        display: inline-flex !important;
        align-items: baseline;
        animation: numberRollDown 0.45s cubic-bezier(0.16, 1, 0.3, 1) forwards;
      }

      /* SweetAlert2 Modal Styling & Viewport Priority */
      .swal2-container {
        z-index: 999999 !important;
        font-family: "Plus Jakarta Sans", "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
      }

      .swal2-popup {
        border-radius: 1.25rem !important;
        font-family: inherit !important;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25) !important;
      }

      .swal2-title {
        font-weight: 700 !important;
        color: #1e293b !important;
        font-size: 1.35rem !important;
      }

      .dark .swal2-popup {
        background-color: #1e293b !important;
        color: #f8fafc !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
      }

      .dark .swal2-title {
        color: #f8fafc !important;
      }

      .dark .swal2-html-container {
        color: #cbd5e1 !important;
      }

      /* Date Range Calendar Picker Controls (Frosted Glass Capsule) */
      .date-picker-input {
        font-family: inherit;
        font-weight: 700;
        font-size: 0.75rem;
        color: #14213D !important;
        background-color: transparent;
        border: 0;
        outline: none;
        cursor: pointer;
        padding: 0 1px !important;
        width: 5.15rem !important;
        max-width: 5.15rem !important;
        min-width: 0 !important;
        display: inline-block !important;
      }

      .date-picker-input::-webkit-datetime-edit,
      .date-picker-input::-webkit-datetime-edit-fields-wrapper {
        padding: 0 !important;
      }

      /* Hide 2nd calendar symbol (browser native picker icon) */
      .date-picker-input::-webkit-calendar-picker-indicator,
      input[type="date"]::-webkit-calendar-picker-indicator {
        display: none !important;
        -webkit-appearance: none !important;
        opacity: 0 !important;
        width: 0 !important;
        height: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
        pointer-events: none !important;
      }

      /* Live 1st Calendar Symbol Trigger */
      .calendar-icon-trigger {
        background: transparent;
        border: none;
        outline: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.18s cubic-bezier(0.4, 0, 0.2, 1);
      }

      .calendar-icon-trigger:hover {
        transform: scale(1.15);
      }

      .calendar-icon-trigger:active {
        transform: scale(0.92);
      }

      .calendar-range-capsule {
        background: rgba(255, 255, 255, 0.88) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border: 1.5px solid rgba(255, 255, 255, 0.85) !important;
        box-shadow:
          inset 1px 1px 1.5px 0px rgba(255, 255, 255, 0.95),
          inset -1px -1px 1.5px 0px rgba(15, 23, 42, 0.05),
          0 4px 14px rgba(15, 23, 42, 0.06) !important;
        transition: all 0.18s cubic-bezier(0.4, 0, 0.2, 1);
      }

      .calendar-range-capsule:focus-within {
        border-color: rgba(255, 255, 255, 1) !important;
        background: rgba(255, 255, 255, 0.95) !important;
        box-shadow:
          inset 1px 1px 1.5px 0px rgba(255, 255, 255, 1),
          0 0 0 3px rgba(252, 163, 17, 0.25),
          0 6px 18px rgba(15, 23, 42, 0.08) !important;
      }

      /* Universal Frosted Glass Select & Dropdowns */
      select.Aurelia-input,
      #select-money-flow-account,
      #select-trans-account {
        background: rgba(255, 255, 255, 0.92) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border: 1.5px solid rgba(255, 255, 255, 0.85) !important;
        color: #0F172A !important;
        border-radius: 9999px !important;
        padding: 6px 36px 6px 16px !important;
        box-shadow:
          inset 1px 1px 1.5px rgba(255, 255, 255, 0.95),
          0 2px 6px rgba(15, 23, 42, 0.04) !important;
        cursor: pointer;
      }

      select.Aurelia-input option,
      #select-money-flow-account option,
      #select-trans-account option {
        background: #FFFFFF !important;
        color: #14213D !important;
      }

      /* Top Welcome Titles */
      #topbar-welcome-title {
        color: #14213D !important;
      }

      #topbar-welcome-title+p {
        color: #5C677D !important;
      }

      /* User Profile Capsule & Top Notifications (Frosted Glass) */
      #user-profile-capsule,
      #btn-top-notifications {
        background: rgba(255, 255, 255, 0.88) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border: 1.5px solid rgba(255, 255, 255, 0.85) !important;
        color: #14213D !important;
        box-shadow:
          inset 1px 1px 1.5px 0px rgba(255, 255, 255, 0.95),
          inset -1px -1px 1.5px 0px rgba(15, 23, 42, 0.05),
          0 4px 14px rgba(15, 23, 42, 0.06) !important;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
      }

      #user-profile-capsule:hover,
      #btn-top-notifications:hover {
        border-color: rgba(255, 255, 255, 1) !important;
        background: rgba(255, 255, 255, 0.95) !important;
        box-shadow:
          inset 1px 1px 1.5px 0px rgba(255, 255, 255, 1),
          0 6px 18px rgba(15, 23, 42, 0.1) !important;
        transform: translateY(-1px);
      }

      /* Topbar Settings Icon (Transparent background, compact size) */
      #btn-top-settings {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        color: #5C677D !important;
        transition: color 0.2s ease, transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
      }

      #btn-top-settings:hover {
        color: #FCA311 !important;
        transform: rotate(45deg);
      }

      #btn-top-settings.active {
        color: #FCA311 !important;
      }

      /* Frosted Glass Segmented Tab Controls */
      #main-app-content .inline-flex.rounded-full.border,
      #main-app-content .inline-flex.rounded-lg.border {
        background: rgba(255, 255, 255, 0.82) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border-color: rgba(255, 255, 255, 0.8) !important;
        box-shadow:
          inset 1px 1px 1.5px rgba(255, 255, 255, 0.95),
          0 2px 6px rgba(15, 23, 42, 0.04) !important;
      }

      /* ========================================================================= */
      /* ALL POPUP MODAL DIALOGS & CARDS (Clean, Solid, Luxury Aurelia Styling)   */
      /* ========================================================================= */
      .modal-backdrop-blur,
      div.fixed.z-50:not(#app-sidebar):not(#toast-container) {
        backdrop-filter: blur(14px) !important;
        -webkit-backdrop-filter: blur(14px) !important;
        background: rgba(15, 23, 42, 0.52) !important;
      }

      /* Target the modal dialog card itself (direct child card of fixed overlay) */
      div.fixed.z-50:not(#app-sidebar):not(#toast-container)>.Aurelia-card,
      div.fixed.z-50:not(#app-sidebar):not(#toast-container)>div[class*="Aurelia-card"],
      #modal-logout-confirm>div:not([id*="backdrop"]) {
        position: relative !important;
        background: #FFFFFF !important;
        border: 1px solid rgba(226, 232, 240, 0.95) !important;
        border-radius: 24px !important;
        overflow: hidden !important;
        clip-path: inset(0 round 24px) !important;
        -webkit-clip-path: inset(0 round 24px) !important;
        box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.3), 0 0 0 1px rgba(15, 23, 42, 0.05) !important;
        color: #0F172A !important;
        transform: none !important;
        transition: none !important;
      }

      /* Completely eliminate gloss overlay pseudo-elements and hover shifts on modals */
      div.fixed.z-50:not(#app-sidebar):not(#toast-container)>.Aurelia-card::before,
      div.fixed.z-50:not(#app-sidebar):not(#toast-container)>div::before,
      #modal-reset-data>.Aurelia-card::before,
      #modal-confirm-delete>.Aurelia-card::before,
      #modal-food-sales-budget>.Aurelia-card::before {
        display: none !important;
        content: none !important;
      }

      div.fixed.z-50:not(#app-sidebar):not(#toast-container)>.Aurelia-card:hover,
      div.fixed.z-50:not(#app-sidebar):not(#toast-container)>div[class*="Aurelia-card"]:hover,
      #modal-logout-confirm>div:not([id*="backdrop"]):hover {
        transform: none !important;
        box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.3), 0 0 0 1px rgba(15, 23, 42, 0.05) !important;
      }

      /* Reset inner children of modals so they don't inherit capsule or backdrop styles */
      div.fixed.z-50:not(#app-sidebar):not(#toast-container)>.Aurelia-card>div,
      div.fixed.z-50:not(#app-sidebar):not(#toast-container)>div>div {
        backdrop-filter: none;
        -webkit-backdrop-filter: none;
      }

      /* Dark Mode Popups */
      .dark div.fixed.z-50:not(#app-sidebar):not(#toast-container)>.Aurelia-card,
      .dark div.fixed.z-50:not(#app-sidebar):not(#toast-container)>div[class*="Aurelia-card"],
      .dark #modal-logout-confirm>div:not([id*="backdrop"]) {
        background: #0F172A !important;
        border-color: #334155 !important;
        box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.8), 0 0 0 1px rgba(255, 255, 255, 0.08) !important;
        color: #F8FAFC !important;
      }

      /* ========================================================================= */
      /* SOLID COLOR TOAST NOTIFICATIONS (Red text for errors, Black for rest)     */
      /* ========================================================================= */
      #toast-container {
        background: transparent !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border: none !important;
        box-shadow: none !important;
      }

      .aurelia-toast {
        position: relative !important;
        background: #FFFFFF !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border-radius: 9999px !important;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.12), 0 1px 3px rgba(15, 23, 42, 0.06) !important;
      }

      .aurelia-toast::before {
        display: none !important;
        content: none !important;
      }

      .aurelia-toast.toast-error {
        color: #DC2626 !important;
        border: 1.5px solid #FCA5A5 !important;
      }

      .aurelia-toast.toast-default {
        color: #000000 !important;
        border: 1.5px solid #E2E8F0 !important;
      }

      /* Global Modal Stacking Integrity: stay strictly above sidebar (z-55/100) & collapse toggle (z-60/105) */
      div[id^="modal-"].fixed {
        z-index: 120 !important;
      }

      /* Modal Total Billings Display & Stacking Integrity */
      #modal-total-billings {
        z-index: 120 !important;
      }

      #modal-total-billings.hidden {
        display: none !important;
      }

      #modal-total-billings:not(.hidden) {
        display: flex !important;
      }

      #modal-total-billings>.Aurelia-card {
        background: #FFFFFF !important;
        border: 1px solid rgba(226, 232, 240, 0.95) !important;
        box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.35), 0 0 0 1px rgba(15, 23, 42, 0.05) !important;
        color: #0F172A !important;
        transform: none !important;
      }

      .dark #modal-total-billings>.Aurelia-card {
        background: #0F172A !important;
        border-color: #334155 !important;
        box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.8), 0 0 0 1px rgba(255, 255, 255, 0.08) !important;
        color: #F8FAFC !important;
      }

      #modal-total-billings>.Aurelia-card::before {
        display: none !important;
        content: none !important;
      }

      #modal-view-bill,
      #modal-confirm-delete,
      #modal-category,
      #modal-add-department {
        z-index: 130 !important;
      }

      #card-device-activity {
        display: flex !important;
        flex-direction: column !important;
        justify-content: flex-start !important;
        overflow: hidden !important;
      }

      #device-activity-scroll-wrap {
        flex: 1 1 0% !important;
        min-height: 0 !important;
        scrollbar-width: thin;
        scrollbar-color: rgba(148, 163, 184, 0.65) transparent;
      }

      #device-activity-scroll-wrap::-webkit-scrollbar {
        width: 6px;
        height: 6px;
      }

      #device-activity-scroll-wrap::-webkit-scrollbar-track {
        background: rgba(148, 163, 184, 0.12);
        border-radius: 9999px;
      }

      #device-activity-scroll-wrap::-webkit-scrollbar-thumb {
        background: rgba(148, 163, 184, 0.65);
        border-radius: 9999px;
      }

      #device-activity-scroll-wrap::-webkit-scrollbar-thumb:hover {
        background: #FCA311;
      }

      #device-activity-scroll-wrap thead tr {
        background: transparent !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border: none !important;
      }

      #device-activity-scroll-wrap thead th {
        position: sticky;
        top: 0;
        z-index: 15;
        background: rgba(242, 246, 252, 0.97) !important;
        backdrop-filter: blur(12px) !important;
        -webkit-backdrop-filter: blur(12px) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.85);
      }

      .dark #device-activity-scroll-wrap thead th {
        background: rgba(30, 41, 59, 0.97) !important;
        color: #CBD5E1 !important;
        border-bottom: 1px solid rgba(51, 65, 85, 0.85);
      }

      /* Subtle custom scrollbar */
      ::-webkit-scrollbar {
        width: 6px;
        height: 6px;
      }

      ::-webkit-scrollbar-track {
        background: transparent;
      }

      ::-webkit-scrollbar-thumb {
        background: #D4D4D8;
        border-radius: 9999px;
      }

      ::-webkit-scrollbar-thumb:hover {
        background: #FCA311;
      }

      /* Print invoice area rules */
      @media print {
        body * {
          visibility: hidden !important;
        }

        #print-invoice-area,
        #print-invoice-area * {
          visibility: visible !important;
        }

        #print-invoice-area {
          position: absolute !important;
          left: 0 !important;
          top: 0 !important;
          width: 100% !important;
          max-width: 800px !important;
          margin: 0 auto !important;
          padding: 24px !important;
          background: #ffffff !important;
          color: #000000 !important;
          display: block !important;
        }
      }

      /* ========================================================================= */
      /* LIGHT THEME SPLIT AUTH & MOVEABLE 3D ORBITAL ANIMATION STYLES              */
      /* ========================================================================= */
      #auth-visual-panel {
        perspective: 1200px;
        transform-style: preserve-3d;
      }

      #movable-orb-wrapper {
        transform-style: preserve-3d;
        will-change: transform;
        user-select: none;
        -webkit-user-select: none;
        touch-action: none;
        cursor: grab;
      }

      #movable-orb-wrapper:active,
      #movable-orb-wrapper.is-dragging {
        cursor: grabbing;
      }

      @keyframes ring-glow-spin {
        from {
          transform: rotate(0deg);
        }

        to {
          transform: rotate(360deg);
        }
      }

      @keyframes ring-glow-spin-reverse {
        from {
          transform: rotate(360deg);
        }

        to {
          transform: rotate(0deg);
        }
      }

      .animate-spin-slow {
        animation: ring-glow-spin 25s linear infinite;
      }

      /* ========================================================================= */
      /* LUXURY HOTEL AUTHENTICATION CARD (NAVY BLUE, CHAMPAGNE GOLD & SOFT GREY)  */
      /* ========================================================================= */
      #auth-container {
        position: relative !important;
        background-color: #E3E7EE !important;
        background-position: center center !important;
        background-size: cover !important;
        background-repeat: no-repeat !important;
        background-attachment: fixed !important;
      }

      #auth-card-frame {
        position: relative !important;
        overflow: hidden !important;
        width: 100% !important;
        max-width: 920px !important;
        background-color: #FFFFFF !important;
        border: 1.5px solid rgba(212, 175, 55, 0.52) !important;
        box-shadow:
          0 28px 65px -16px rgba(11, 20, 38, 0.28),
          0 10px 24px -8px rgba(11, 20, 38, 0.12),
          inset 0 1px 0 rgba(255, 255, 255, 0.9) !important;
        border-radius: 24px !important;
        transition: border-color 0.4s ease, box-shadow 0.4s ease, min-height 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      }

      #auth-card-frame:hover {
        border-color: rgba(212, 175, 55, 0.72) !important;
        box-shadow:
          0 32px 72px -16px rgba(11, 20, 38, 0.32),
          0 12px 28px -8px rgba(11, 20, 38, 0.14),
          inset 0 1px 0 rgba(255, 255, 255, 0.95) !important;
      }

      /* Straight Split Panel Shapes (Deep Navy Blue #0B1426 -> #162747 with Champagne Gold Accent) */
      #auth-card-frame .card-curved-shape {
        position: absolute !important;
        right: 0 !important;
        top: 0 !important;
        bottom: 0 !important;
        width: 50% !important;
        height: 100% !important;
        box-sizing: border-box !important;
        background:
          radial-gradient(circle at 24% 22%, rgba(38, 63, 110, 0.45) 0%, rgba(11, 20, 38, 0) 58%),
          radial-gradient(circle at 80% 80%, rgba(212, 175, 55, 0.12) 0%, rgba(11, 20, 38, 0) 52%),
          linear-gradient(155deg, #0D182E 0%, #142442 46%, #091121 100%);
        border-left: 1px solid rgba(229, 201, 123, 0.35);
        box-shadow: inset 12px 0 32px -18px rgba(0, 0, 0, 0.45) !important;
        border-radius: 0 !important;
        overflow: hidden !important;
        transform: rotate(0deg) skewY(0deg) translate3d(0, 0, 0);
        transform-origin: center right;
        transition: transform 1.15s cubic-bezier(0.65, 0, 0.35, 1);
        pointer-events: none;
        z-index: 2;
      }

      #auth-card-frame .card-curved-shape2 {
        position: absolute !important;
        left: 0 !important;
        top: 0 !important;
        bottom: 0 !important;
        width: 50% !important;
        height: 100% !important;
        box-sizing: border-box !important;
        background:
          radial-gradient(circle at 76% 22%, rgba(38, 63, 110, 0.45) 0%, rgba(11, 20, 38, 0) 58%),
          radial-gradient(circle at 20% 80%, rgba(212, 175, 55, 0.12) 0%, rgba(11, 20, 38, 0) 52%),
          linear-gradient(205deg, #0D182E 0%, #142442 46%, #091121 100%);
        border-right: 1px solid rgba(229, 201, 123, 0.35);
        box-shadow: inset -12px 0 32px -18px rgba(0, 0, 0, 0.45) !important;
        border-radius: 0 !important;
        overflow: hidden !important;
        transform: rotate(0deg) skewY(0deg) translate3d(-110%, 0, 0);
        transform-origin: center left;
        transition: transform 1.15s cubic-bezier(0.65, 0, 0.35, 1);
        pointer-events: none;
        z-index: 2;
      }

      /* Dynamic Sweeping Transition when switching to Register View */
      #auth-card-frame.view-register .card-curved-shape {
        transform: rotate(0deg) skewY(0deg) translate3d(110%, 0, 0) !important;
      }

      #auth-card-frame.view-register .card-curved-shape2 {
        transform: rotate(0deg) skewY(0deg) translate3d(0, 0, 0) !important;
      }

      /* In Login / Forgot view, keep panel squarely on the right */
      #auth-card-frame.view-login .card-curved-shape,
      #auth-card-frame.view-forgot .card-curved-shape {
        transform: rotate(0deg) skewY(0deg) translate3d(0, 0, 0) !important;
      }

      #auth-card-frame.view-login .card-curved-shape2,
      #auth-card-frame.view-forgot .card-curved-shape2 {
        transform: rotate(0deg) skewY(0deg) translate3d(-110%, 0, 0) !important;
      }

      /* Brand Header Bar stays on the white form side on desktop */
      .auth-brand-bar {
        transition: transform 0.9s cubic-bezier(0.65, 0, 0.35, 1);
      }

      @media (min-width: 768px) {
        .auth-brand-bar {
          width: 50% !important;
        }
        #auth-card-frame.view-register .auth-brand-bar {
          transform: translateX(100%) !important;
        }
      }

      /* Pill Role Tabs & Pill Controls inside Auth Card */
      #auth-card-frame [role="tablist"] {
        border-radius: 9999px !important;
        background-color: #EEF2F7 !important;
        border: 1px solid #E2E8F0 !important;
        padding: 3px !important;
      }

      #auth-card-frame .role-tab {
        border-radius: 9999px !important;
      }

      /* Hide split panel shapes on small screens to prevent clipping */
      @media (max-width: 767px) {

        .card-curved-shape,
        .card-curved-shape2 {
          display: none !important;
        }
      }

      /* Auth Slider Viewport */
      .auth-slider-viewport {
        position: relative;
        width: 100%;
        overflow: hidden;
        min-height: 410px;
        transition: min-height 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 4;
      }

      #auth-card-frame.view-register .auth-slider-viewport {
        min-height: 445px;
      }

      #auth-card-frame.view-forgot .auth-slider-viewport {
        min-height: 290px;
      }

      /* Slide Views & Transitions */
      .auth-view-slide {
        transition: transform 0.75s cubic-bezier(0.65, 0, 0.35, 1),
          opacity 0.6s cubic-bezier(0.4, 0, 0.2, 1),
          filter 0.6s cubic-bezier(0.4, 0, 0.2, 1),
          visibility 0.75s;
        will-change: transform, opacity, filter;
      }

      /* Desktop 2-Column Split Specifications */
      @media (min-width: 768px) {
        .auth-view-slide {
          width: 50% !important;
        }

        /* VIEW A: LOGIN ACTIVE */
        #auth-card-frame.view-login #auth-card-login {
          position: relative;
          left: 0;
          transform: translateX(0);
          opacity: 1;
          filter: blur(0);
          pointer-events: auto;
          visibility: visible;
          z-index: 5;
        }

        #auth-card-frame.view-login #auth-card-register {
          position: absolute;
          top: 0;
          right: 0;
          transform: translateX(120%);
          opacity: 0;
          filter: blur(10px);
          pointer-events: none;
          visibility: hidden;
          z-index: 1;
        }

        #auth-card-frame.view-login #auth-card-forgot {
          position: absolute;
          top: 0;
          left: 0;
          transform: translateX(120%);
          opacity: 0;
          filter: blur(10px);
          pointer-events: none;
          visibility: hidden;
          z-index: 1;
        }

        /* VIEW B: REGISTER ACTIVE */
        #auth-card-frame.view-register #auth-card-login {
          position: absolute;
          top: 0;
          left: 0;
          transform: translateX(-120%);
          opacity: 0;
          filter: blur(10px);
          pointer-events: none;
          visibility: hidden;
          z-index: 1;
        }

        #auth-card-frame.view-register #auth-card-register {
          position: relative;
          margin-left: 50%;
          transform: translateX(0);
          opacity: 1;
          filter: blur(0);
          pointer-events: auto;
          visibility: visible;
          z-index: 5;
        }

        #auth-card-frame.view-register #auth-card-forgot {
          position: absolute;
          top: 0;
          left: 0;
          transform: translateX(120%);
          opacity: 0;
          filter: blur(10px);
          pointer-events: none;
          visibility: hidden;
          z-index: 1;
        }

        /* VIEW C: FORGOT ACTIVE */
        #auth-card-frame.view-forgot #auth-card-login {
          position: absolute;
          top: 0;
          left: 0;
          transform: translateX(-120%);
          opacity: 0;
          filter: blur(10px);
          pointer-events: none;
          visibility: hidden;
          z-index: 1;
        }

        #auth-card-frame.view-forgot #auth-card-register {
          position: absolute;
          top: 0;
          right: 0;
          transform: translateX(120%);
          opacity: 0;
          filter: blur(10px);
          pointer-events: none;
          visibility: hidden;
          z-index: 1;
        }

        #auth-card-frame.view-forgot #auth-card-forgot {
          position: relative;
          left: 0;
          transform: translateX(0);
          opacity: 1;
          filter: blur(0);
          pointer-events: auto;
          visibility: visible;
          z-index: 5;
        }
      }

      /* Mobile Single-Column Specifications (< 768px) */
      @media (max-width: 767px) {
        .auth-view-slide {
          width: 100% !important;
        }

        #auth-card-frame.view-login #auth-card-login {
          position: relative;
          transform: translateX(0);
          opacity: 1;
          filter: blur(0);
          pointer-events: auto;
          visibility: visible;
          z-index: 5;
        }

        #auth-card-frame.view-login #auth-card-register,
        #auth-card-frame.view-login #auth-card-forgot {
          position: absolute;
          top: 0;
          left: 0;
          transform: translateX(110%);
          opacity: 0;
          filter: blur(8px);
          pointer-events: none;
          visibility: hidden;
          z-index: 1;
        }

        #auth-card-frame.view-register #auth-card-login {
          position: absolute;
          top: 0;
          left: 0;
          transform: translateX(-110%);
          opacity: 0;
          filter: blur(8px);
          pointer-events: none;
          visibility: hidden;
          z-index: 1;
        }

        #auth-card-frame.view-register #auth-card-register {
          position: relative;
          transform: translateX(0);
          opacity: 1;
          filter: blur(0);
          pointer-events: auto;
          visibility: visible;
          z-index: 5;
        }

        #auth-card-frame.view-register #auth-card-forgot {
          position: absolute;
          top: 0;
          left: 0;
          transform: translateX(110%);
          opacity: 0;
          filter: blur(8px);
          pointer-events: none;
          visibility: hidden;
          z-index: 1;
        }

        #auth-card-frame.view-forgot #auth-card-login,
        #auth-card-frame.view-forgot #auth-card-register {
          position: absolute;
          top: 0;
          left: 0;
          transform: translateX(-110%);
          opacity: 0;
          filter: blur(8px);
          pointer-events: none;
          visibility: hidden;
          z-index: 1;
        }

        #auth-card-frame.view-forgot #auth-card-forgot {
          position: relative;
          transform: translateX(0);
          opacity: 1;
          filter: blur(0);
          pointer-events: auto;
          visibility: visible;
          z-index: 5;
        }
      }

      /* Side Welcome Text Panels (Instagram Reel Overlay Text) */
      .side-welcome-panel {
        transition: transform 0.85s cubic-bezier(0.65, 0, 0.35, 1),
          opacity 0.65s ease,
          filter 0.65s ease;
        will-change: transform, opacity, filter;
      }

      #auth-card-frame.view-login #welcome-panel-login {
        transform: translateX(0);
        opacity: 1;
        filter: blur(0);
        pointer-events: auto;
        transition-delay: 0.18s;
      }

      #auth-card-frame.view-register #welcome-panel-login,
      #auth-card-frame.view-forgot #welcome-panel-login {
        transform: translateX(80px);
        opacity: 0;
        filter: blur(10px);
        pointer-events: none;
        transition-delay: 0s;
      }

      #auth-card-frame.view-register #welcome-panel-register {
        transform: translateX(0);
        opacity: 1;
        filter: blur(0);
        pointer-events: auto;
        transition-delay: 0.18s;
      }

      #auth-card-frame.view-login #welcome-panel-register,
      #auth-card-frame.view-forgot #welcome-panel-register {
        transform: translateX(-80px);
        opacity: 0;
        filter: blur(10px);
        pointer-events: none;
        transition-delay: 0s;
      }

      /* Staggered Wave Animations for Form Elements (Reel-style --item-delay cascade) */
      .reel-anim-item {
        transition: transform 0.65s cubic-bezier(0.16, 1, 0.3, 1),
          opacity 0.55s ease,
          filter 0.55s ease;
        will-change: transform, opacity, filter;
      }

      #auth-card-frame.view-login #auth-card-login .reel-anim-item {
        transform: translateX(0);
        opacity: 1;
        filter: blur(0);
        transition-delay: calc(var(--item-delay, 0) * 0.045s + 0.1s);
      }

      #auth-card-frame.view-login #auth-card-register .reel-anim-item {
        transform: translateX(45px);
        opacity: 0;
        filter: blur(6px);
        transition-delay: calc((8 - var(--item-delay, 0)) * 0.03s);
      }

      #auth-card-frame.view-register #auth-card-register .reel-anim-item {
        transform: translateX(0);
        opacity: 1;
        filter: blur(0);
        transition-delay: calc(var(--item-delay, 0) * 0.045s + 0.1s);
      }

      #auth-card-frame.view-register #auth-card-login .reel-anim-item {
        transform: translateX(-45px);
        opacity: 0;
        filter: blur(6px);
        transition-delay: calc((8 - var(--item-delay, 0)) * 0.03s);
      }

      #auth-card-frame.view-forgot #auth-card-forgot .reel-anim-item {
        transform: translateX(0);
        opacity: 1;
        filter: blur(0);
        transition-delay: calc(var(--item-delay, 0) * 0.05s + 0.08s);
      }

      /* Universal Smooth Scrolling */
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

      /* ========================================================================= */
      /* STICKY TOP DESKTOP HEADER (Pinned securely with opaque background)        */
      /* ========================================================================= */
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

      @media (max-width: 1023.98px) {
        .app-sticky-header,
        #top-desktop-header {
          position: relative !important;
          top: auto !important;
          z-index: 10 !important;
        }
      }

      .app-sticky-header.is-scrolled,
      #top-desktop-header.is-scrolled {
        background: #DCE4ED !important;
        background: linear-gradient(135deg, #CFD8E3 0%, #DCE4ED 50%, #D0D9E4 100%) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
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
        background: linear-gradient(135deg, #14213D 0%, #0F172A 100%) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
        box-shadow: 0 4px 16px -2px rgba(0, 0, 0, 0.45) !important;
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

      #app-sidebar.sidebar-light-mode .Aurelia-nav-item:not(.active) .sidebar-label,
      html.aurelia-sidebar-light #app-sidebar .Aurelia-nav-item:not(.active) .sidebar-label,
      #app-sidebar.sidebar-light-mode .aurelia-nav-item:not(.active) .sidebar-label,
      html.aurelia-sidebar-light #app-sidebar .aurelia-nav-item:not(.active) .sidebar-label,
      #app-sidebar.sidebar-light-mode .finset-nav-item:not(.active) .sidebar-label,
      html.aurelia-sidebar-light #app-sidebar .finset-nav-item:not(.active) .sidebar-label,
      #app-sidebar.sidebar-light-mode .sidebar-section-header .sidebar-label,
      html.aurelia-sidebar-light #app-sidebar .sidebar-section-header .sidebar-label,
      #app-sidebar.sidebar-light-mode #btn-sidebar-help .sidebar-label,
      html.aurelia-sidebar-light #app-sidebar #btn-sidebar-help .sidebar-label,
      #app-sidebar.sidebar-light-mode #sidebar-brand-title h2,
      html.aurelia-sidebar-light #app-sidebar #sidebar-brand-title h2,
      #app-sidebar.sidebar-light-mode #sidebar-brand-title span,
      html.aurelia-sidebar-light #app-sidebar #sidebar-brand-title span,
      #app-sidebar.sidebar-light-mode .sidebar-section-header,
      html.aurelia-sidebar-light #app-sidebar .sidebar-section-header,
      #app-sidebar.sidebar-light-mode .Aurelia-nav-item:not(.active),
      html.aurelia-sidebar-light #app-sidebar .Aurelia-nav-item:not(.active),
      #app-sidebar.sidebar-light-mode .aurelia-nav-item:not(.active),
      html.aurelia-sidebar-light #app-sidebar .aurelia-nav-item:not(.active),
      #app-sidebar.sidebar-light-mode .finset-nav-item:not(.active),
      html.aurelia-sidebar-light #app-sidebar .finset-nav-item:not(.active),
      #app-sidebar.sidebar-light-mode .billing-sub-item:not(.active),
      html.aurelia-sidebar-light #app-sidebar .billing-sub-item:not(.active),
      #app-sidebar.sidebar-light-mode .billing-sub-item:not(.active) span,
      html.aurelia-sidebar-light #app-sidebar .billing-sub-item:not(.active) span,
      #app-sidebar.sidebar-light-mode .hr-sub-item:not(.active),
      html.aurelia-sidebar-light #app-sidebar .hr-sub-item:not(.active),
      #app-sidebar.sidebar-light-mode .hr-sub-item:not(.active) span,
      html.aurelia-sidebar-light #app-sidebar .hr-sub-item:not(.active) span,
      #app-sidebar.sidebar-light-mode .dept-sub-item:not(.active),
      html.aurelia-sidebar-light #app-sidebar .dept-sub-item:not(.active),
      #app-sidebar.sidebar-light-mode .dept-sub-item:not(.active) span,
      html.aurelia-sidebar-light #app-sidebar .dept-sub-item:not(.active) span,
      #app-sidebar.sidebar-light-mode #btn-sub-leave-mgmt,
      html.aurelia-sidebar-light #app-sidebar #btn-sub-leave-mgmt,
      #app-sidebar.sidebar-light-mode #btn-sub-payroll,
      html.aurelia-sidebar-light #app-sidebar #btn-sub-payroll,
      #app-sidebar.sidebar-light-mode #btn-sidebar-help,
      html.aurelia-sidebar-light #app-sidebar #btn-sidebar-help {
        color: #1E293B !important;
      }

      /* Keep active pill & pinned pill text bright white inside dark pill even on light/yellow sidebars */
      #app-sidebar.sidebar-light-mode .Aurelia-nav-item.active,
      html.aurelia-sidebar-light #app-sidebar .Aurelia-nav-item.active,
      #app-sidebar.sidebar-light-mode .Aurelia-nav-item.active .sidebar-label,
      html.aurelia-sidebar-light #app-sidebar .Aurelia-nav-item.active .sidebar-label,
      #app-sidebar.sidebar-light-mode .Aurelia-nav-item.aurelia-pinned-pill,
      html.aurelia-sidebar-light #app-sidebar .Aurelia-nav-item.aurelia-pinned-pill,
      #app-sidebar.sidebar-light-mode .Aurelia-nav-item.aurelia-pinned-pill .sidebar-label,
      html.aurelia-sidebar-light #app-sidebar .Aurelia-nav-item.aurelia-pinned-pill .sidebar-label,
      #app-sidebar.sidebar-light-mode .aurelia-nav-item.active,
      html.aurelia-sidebar-light #app-sidebar .aurelia-nav-item.active,
      #app-sidebar.sidebar-light-mode .aurelia-nav-item.active .sidebar-label,
      html.aurelia-sidebar-light #app-sidebar .aurelia-nav-item.active .sidebar-label,
      #app-sidebar.sidebar-light-mode .finset-nav-item.active,
      html.aurelia-sidebar-light #app-sidebar .finset-nav-item.active,
      #app-sidebar.sidebar-light-mode .finset-nav-item.active .sidebar-label,
      html.aurelia-sidebar-light #app-sidebar .finset-nav-item.active .sidebar-label {
        background: #1E212D !important;
        color: #FFFFFF !important;
      }

      /* Light/Yellow Sidebar: Explicit dark stroke & color for all non-active nav icons & chevrons */
      #app-sidebar.sidebar-light-mode .Aurelia-nav-item:not(.active):not(.aurelia-pinned-pill) svg,
      html.aurelia-sidebar-light #app-sidebar .Aurelia-nav-item:not(.active):not(.aurelia-pinned-pill) svg,
      #app-sidebar.sidebar-light-mode .aurelia-nav-item:not(.active) svg,
      html.aurelia-sidebar-light #app-sidebar .aurelia-nav-item:not(.active) svg,
      #app-sidebar.sidebar-light-mode .finset-nav-item:not(.active) svg,
      html.aurelia-sidebar-light #app-sidebar .finset-nav-item:not(.active) svg,
      #app-sidebar.sidebar-light-mode .sidebar-dropdown-group svg:not(.active svg),
      html.aurelia-sidebar-light #app-sidebar .sidebar-dropdown-group svg:not(.active svg),
      #app-sidebar.sidebar-light-mode nav svg:not(.active svg):not(.aurelia-pinned-pill svg),
      html.aurelia-sidebar-light #app-sidebar nav svg:not(.active svg):not(.aurelia-pinned-pill svg),
      #app-sidebar.sidebar-light-mode #btn-sidebar-help svg,
      html.aurelia-sidebar-light #app-sidebar #btn-sidebar-help svg,
      #app-sidebar.sidebar-light-mode #btn-sidebar-close-mobile svg,
      html.aurelia-sidebar-light #app-sidebar #btn-sidebar-close-mobile svg {
        color: #1E293B !important;
        stroke: #1E293B !important;
      }

      /* Hover states in light/yellow sidebar */
      #app-sidebar.sidebar-light-mode .Aurelia-nav-item:not(.active):not(.aurelia-pinned-pill):hover,
      html.aurelia-sidebar-light #app-sidebar .Aurelia-nav-item:not(.active):not(.aurelia-pinned-pill):hover,
      #app-sidebar.sidebar-light-mode .aurelia-nav-item:not(.active):hover,
      html.aurelia-sidebar-light #app-sidebar .aurelia-nav-item:not(.active):hover,
      #app-sidebar.sidebar-light-mode .billing-sub-item:not(.active):hover,
      html.aurelia-sidebar-light #app-sidebar .billing-sub-item:not(.active):hover,
      #app-sidebar.sidebar-light-mode .hr-sub-item:not(.active):hover,
      html.aurelia-sidebar-light #app-sidebar .hr-sub-item:not(.active):hover,
      #app-sidebar.sidebar-light-mode .dept-sub-item:not(.active):hover,
      html.aurelia-sidebar-light #app-sidebar .dept-sub-item:not(.active):hover,
      #app-sidebar.sidebar-light-mode #btn-sub-leave-mgmt:hover,
      html.aurelia-sidebar-light #app-sidebar #btn-sub-leave-mgmt:hover,
      #app-sidebar.sidebar-light-mode #btn-sub-payroll:hover,
      html.aurelia-sidebar-light #app-sidebar #btn-sub-payroll:hover,
      #app-sidebar.sidebar-light-mode #btn-sidebar-help:hover,
      html.aurelia-sidebar-light #app-sidebar #btn-sidebar-help:hover {
        background: rgba(15, 23, 42, 0.08) !important;
        color: #0F172A !important;
        box-shadow: none !important;
      }

      #app-sidebar.sidebar-light-mode .Aurelia-nav-item:not(.active):not(.aurelia-pinned-pill):hover svg,
      html.aurelia-sidebar-light #app-sidebar .Aurelia-nav-item:not(.active):not(.aurelia-pinned-pill):hover svg,
      #app-sidebar.sidebar-light-mode .aurelia-nav-item:not(.active):hover svg,
      html.aurelia-sidebar-light #app-sidebar .aurelia-nav-item:not(.active):hover svg,
      #app-sidebar.sidebar-light-mode #btn-sidebar-help:hover svg,
      html.aurelia-sidebar-light #app-sidebar #btn-sidebar-help:hover svg {
        color: #0F172A !important;
        stroke: #0F172A !important;
      }

      /* Logout button, mobile close button, dividers, and submenu borders in light/yellow sidebar */
      #app-sidebar.sidebar-light-mode #btn-sidebar-logout,
      html.aurelia-sidebar-light #app-sidebar #btn-sidebar-logout {
        background: rgba(225, 29, 72, 0.14) !important;
        border-color: rgba(225, 29, 72, 0.35) !important;
        color: #BE123C !important;
      }

      #app-sidebar.sidebar-light-mode #btn-sidebar-logout svg,
      html.aurelia-sidebar-light #app-sidebar #btn-sidebar-logout svg {
        color: #BE123C !important;
        stroke: #BE123C !important;
      }

      #app-sidebar.sidebar-light-mode #btn-sidebar-close-mobile,
      html.aurelia-sidebar-light #app-sidebar #btn-sidebar-close-mobile {
        color: #0F172A !important;
        background: rgba(15, 23, 42, 0.08) !important;
        border-color: rgba(15, 23, 42, 0.18) !important;
      }

      #app-sidebar.sidebar-light-mode .sidebar-section-divider,
      html.aurelia-sidebar-light #app-sidebar .sidebar-section-divider {
        background-color: rgba(15, 23, 42, 0.14) !important;
        border-color: rgba(15, 23, 42, 0.14) !important;
      }

      #app-sidebar.sidebar-light-mode .sidebar-submenu,
      html.aurelia-sidebar-light #app-sidebar .sidebar-submenu,
      #app-sidebar.sidebar-light-mode #nested-leave-mgmt-menu,
      html.aurelia-sidebar-light #app-sidebar #nested-leave-mgmt-menu,
      #app-sidebar.sidebar-light-mode #nested-payroll-menu,
      html.aurelia-sidebar-light #app-sidebar #nested-payroll-menu,
      #app-sidebar.sidebar-light-mode #sidebar-bottom-controls,
      html.aurelia-sidebar-light #app-sidebar #sidebar-bottom-controls {
        border-color: rgba(15, 23, 42, 0.14) !important;
      }

      #app-sidebar.sidebar-light-mode .billing-sub-item > span.rounded-full,
      html.aurelia-sidebar-light #app-sidebar .billing-sub-item > span.rounded-full,
      #app-sidebar.sidebar-light-mode .hr-sub-item > span.rounded-full,
      html.aurelia-sidebar-light #app-sidebar .hr-sub-item > span.rounded-full,
      #app-sidebar.sidebar-light-mode .dept-sub-item > span.rounded-full,
      html.aurelia-sidebar-light #app-sidebar .dept-sub-item > span.rounded-full {
        border-color: #64748B !important;
      }

      /* Mobile top bar & mobile user drawer in light/yellow sidebar mode */
      #app-mobile-header.sidebar-light-mode,
      html.aurelia-sidebar-light #app-mobile-header {
        border-bottom-color: rgba(15, 23, 42, 0.12) !important;
      }

      #app-mobile-header.sidebar-light-mode span,
      html.aurelia-sidebar-light #app-mobile-header span,
      #mobile-user-menu-drawer.sidebar-light-mode span,
      html.aurelia-sidebar-light #mobile-user-menu-drawer span {
        color: #1E293B !important;
      }

      #app-mobile-header.sidebar-light-mode .btn-sidebar-trigger,
      html.aurelia-sidebar-light #app-mobile-header .btn-sidebar-trigger,
      #app-mobile-header.sidebar-light-mode #btn-mobile-more,
      html.aurelia-sidebar-light #app-mobile-header #btn-mobile-more,
      #mobile-user-menu-drawer.sidebar-light-mode #btn-close-mobile-user-menu,
      html.aurelia-sidebar-light #mobile-user-menu-drawer #btn-close-mobile-user-menu {
        color: #0F172A !important;
        background: rgba(15, 23, 42, 0.08) !important;
        border-color: rgba(15, 23, 42, 0.18) !important;
      }

      #app-mobile-header.sidebar-light-mode button svg,
      html.aurelia-sidebar-light #app-mobile-header button svg,
      #mobile-user-menu-drawer.sidebar-light-mode svg:not(#sidebar-logo-mark):not(#sidebar-logo-mark *),
      html.aurelia-sidebar-light #mobile-user-menu-drawer svg:not(#sidebar-logo-mark):not(#sidebar-logo-mark *) {
        color: #1E293B !important;
        stroke: #1E293B !important;
      }

      #mobile-user-menu-drawer.sidebar-light-mode button,
      html.aurelia-sidebar-light #mobile-user-menu-drawer button {
        background: rgba(15, 23, 42, 0.05) !important;
        border-color: rgba(15, 23, 42, 0.12) !important;
      }

      /* Yellow/Amber Sidebar Mode (#FCA311): High-contrast navy boxes for notification count badges */
      #app-sidebar.sidebar-amber-mode .Aurelia-nav-item:not(.active) .sidebar-badge,
      html.aurelia-sidebar-amber #app-sidebar .Aurelia-nav-item:not(.active) .sidebar-badge,
      #app-sidebar.sidebar-amber-mode .Aurelia-nav-item:not(.active) #badge-pending-orders,
      html.aurelia-sidebar-amber #app-sidebar .Aurelia-nav-item:not(.active) #badge-pending-orders,
      #app-sidebar.sidebar-amber-mode .Aurelia-nav-item:not(.active) #badge-menu-count,
      html.aurelia-sidebar-amber #app-sidebar .Aurelia-nav-item:not(.active) #badge-menu-count,
      #app-sidebar.sidebar-amber-mode .Aurelia-nav-item:not(.active) #badge-customers-count,
      html.aurelia-sidebar-amber #app-sidebar .Aurelia-nav-item:not(.active) #badge-customers-count {
        background: #14213D !important;
        border: 1px solid #14213D !important;
        color: #FFFFFF !important;
        box-shadow: 0 1px 4px rgba(15, 23, 42, 0.25) !important;
      }

      #app-sidebar.sidebar-amber-mode .Aurelia-nav-item.active .sidebar-badge,
      html.aurelia-sidebar-amber #app-sidebar .Aurelia-nav-item.active .sidebar-badge {
        background: #FCA311 !important;
        border: 1px solid #FCA311 !important;
        color: #000000 !important;
      }

      #app-sidebar.is-collapsed.sidebar-amber-mode .Aurelia-nav-item:not(.active) .sidebar-badge,
      html.aurelia-sidebar-amber #app-sidebar.is-collapsed .Aurelia-nav-item:not(.active) .sidebar-badge,
      #app-sidebar.is-collapsed.sidebar-amber-mode .Aurelia-nav-item:not(.active) #badge-pending-orders,
      html.aurelia-sidebar-amber #app-sidebar.is-collapsed .Aurelia-nav-item:not(.active) #badge-pending-orders,
      #app-sidebar.is-collapsed.sidebar-amber-mode .Aurelia-nav-item:not(.active) #badge-menu-count,
      html.aurelia-sidebar-amber #app-sidebar.is-collapsed .Aurelia-nav-item:not(.active) #badge-menu-count,
      #app-sidebar.is-collapsed.sidebar-amber-mode .Aurelia-nav-item:not(.active) #badge-customers-count,
      html.aurelia-sidebar-amber #app-sidebar.is-collapsed .Aurelia-nav-item:not(.active) #badge-customers-count {
        background: #14213D !important;
        border: none !important;
        color: transparent !important;
        box-shadow: 0 0 0 1.5px #FFFFFF !important;
      }

      #app-sidebar.sidebar-amber-mode .sidebar-section-header > div.bg-\[\#FCA311\],
      html.aurelia-sidebar-amber #app-sidebar .sidebar-section-header > div.bg-\[\#FCA311\] {
        background-color: #14213D !important;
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
        background-image: url("data:image/png;base64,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") !important;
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
        background-image: url("data:image/png;base64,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") !important;
        background-repeat: no-repeat !important;
        background-position: 12px center !important;
        background-size: 18px 18px !important;
        padding-left: 38px !important;
      }

      /* Hide legacy wireframe SVG search icons in searchbar wrappers */
      div:has(> input[id*="search" i])>svg,
      div:has(> input[id*="Search"])>svg,
      div:has(> input[placeholder*="search" i])>svg,
      div:has(> input[placeholder*="Search"])>svg,
      div:has(> input[type="search"])>svg,
      .relative:has(> input[id*="search" i])>svg,
      .relative:has(> input[id*="Search"])>svg,
      .relative:has(> input[placeholder*="search" i])>svg,
      .relative:has(> input[placeholder*="Search"])>svg,
      .relative:has(> input[type="search"])>svg,
      span:has(> input[id*="search" i])>svg,
      span:has(> input[placeholder*="search" i])>svg,
      .aurelia-search-wrapper>svg {
        display: none !important;
        opacity: 0 !important;
        visibility: hidden !important;
        pointer-events: none !important;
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

      #mobile-user-menu-drawer {
        z-index: 9999 !important;
        background: #494D5F !important;
      }

      .num-scroller-col {
        display: inline-block;
        position: relative;
        height: 1.18em;
        line-height: 1.18em;
        overflow: hidden;
        vertical-align: baseline;
        text-align: center;
        font-variant-numeric: tabular-nums;
      }

      .num-scroller-digit {
        height: 1.18em;
        line-height: 1.18em;
        display: block;
        text-align: center;
      }

      .num-scroller-static {
        display: inline-block;
        line-height: 1.18em;
        vertical-align: baseline;
        white-space: pre;
      }
    </style>
    <?php if ($extraHeadCss !== ''): ?>
      <style>
        <?php echo $extraHeadCss . "\n"; ?>
      </style>
    <?php endif; ?>
  </head>

  <body
    class="bg-[#F4F5F7] text-[#14213D] min-h-screen flex flex-col antialiased relative selection:bg-[#FCA311] selection:text-black">

    <!-- =================================================================== -->
    <!-- 1. AUTHENTICATION CONTAINER (Luxury Split 2-Column Design)          -->
    <!-- =================================================================== -->
    <div id="auth-container"
      style="background-image: url('<?php echo $basePath; ?>assets/img/auth-lobby-bg.jpg');"
      class="min-h-screen h-[100dvh] bg-[#EAECEF] flex flex-col justify-center items-center p-3 sm:p-6 lg:p-8 hidden relative z-30 overflow-y-auto overflow-x-hidden">

      <!-- Unified Authentication Card (Navy Blue, Champagne Gold & Soft Grey) -->
      <div id="auth-card-frame"
        class="my-auto w-full max-w-[920px] bg-white rounded-3xl flex flex-col justify-between relative z-10 transition-all duration-300 view-login overflow-hidden">

        <!-- Right Navy Panel (Visible in Login & Forgot View) -->
        <div class="card-curved-shape pointer-events-none" aria-hidden="true">
          <!-- Champagne Gold Sweeping Arcs -->
          <svg class="absolute inset-0 w-full h-full" viewBox="0 0 460 580" preserveAspectRatio="none" fill="none">
            <defs>
              <linearGradient id="aureliaGoldArcRight" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#F3DF9E" stop-opacity="0.18" />
                <stop offset="50%" stop-color="#D4AF37" stop-opacity="0.72" />
                <stop offset="100%" stop-color="#F5E3A8" stop-opacity="0.22" />
              </linearGradient>
              <linearGradient id="aureliaGoldArcRight2" x1="100%" y1="0%" x2="0%" y2="100%">
                <stop offset="0%" stop-color="#F5E3A8" stop-opacity="0.85" />
                <stop offset="65%" stop-color="#D4AF37" stop-opacity="0.45" />
                <stop offset="100%" stop-color="#9A7B2C" stop-opacity="0.08" />
              </linearGradient>
            </defs>
            <path d="M-20 140 C 110 25, 290 15, 480 120 L 480 0 L -20 0 Z" fill="rgba(255, 255, 255, 0.025)" />
            <path d="M-20 265 C 85 110, 275 85, 475 185" stroke="url(#aureliaGoldArcRight)" stroke-width="1.3" />
            <path d="M25 65 C 155 15, 325 40, 470 150" stroke="url(#aureliaGoldArcRight)" stroke-width="1" stroke-opacity="0.65" />
            <path d="M-10 585 C 145 455, 315 390, 475 435" stroke="url(#aureliaGoldArcRight2)" stroke-width="1.2" stroke-opacity="0.55" />
            <path d="M60 585 C 210 555, 360 515, 470 470" stroke="url(#aureliaGoldArcRight2)" stroke-width="2" />
          </svg>
          <!-- Delicate Champagne Gold Lotus Ornament (Bottom Right) -->
          <svg class="absolute bottom-5 right-6 w-20 h-14 opacity-75" viewBox="0 0 120 84" fill="none">
            <path d="M60 76 C52 58, 52 28, 60 12 C68 28, 68 58, 60 76 Z" stroke="#E5C97B" stroke-width="1.35" />
            <path d="M60 76 C45 62, 39 36, 44 19 C54 31, 58 54, 60 76 Z" stroke="#E5C97B" stroke-width="1.25" />
            <path d="M60 76 C75 62, 81 36, 76 19 C66 31, 62 54, 60 76 Z" stroke="#E5C97B" stroke-width="1.25" />
            <path d="M60 76 C37 68, 24 47, 26 30 C41 38, 52 55, 60 76 Z" stroke="#D4AF37" stroke-width="1.15" />
            <path d="M60 76 C83 68, 96 47, 94 30 C79 38, 68 55, 60 76 Z" stroke="#D4AF37" stroke-width="1.15" />
            <path d="M60 76 C32 74, 15 61, 12 45 C29 48, 45 60, 60 76 Z" stroke="#D4AF37" stroke-width="1.05" stroke-opacity="0.85" />
            <path d="M60 76 C88 74, 105 61, 108 45 C91 48, 75 60, 60 76 Z" stroke="#D4AF37" stroke-width="1.05" stroke-opacity="0.85" />
          </svg>
        </div>

        <!-- Left Navy Panel (Visible in Register View) -->
        <div class="card-curved-shape2 pointer-events-none" aria-hidden="true">
          <svg class="absolute inset-0 w-full h-full" viewBox="0 0 460 580" preserveAspectRatio="none" fill="none">
            <defs>
              <linearGradient id="aureliaGoldArcLeft" x1="100%" y1="0%" x2="0%" y2="100%">
                <stop offset="0%" stop-color="#F3DF9E" stop-opacity="0.18" />
                <stop offset="50%" stop-color="#D4AF37" stop-opacity="0.72" />
                <stop offset="100%" stop-color="#F5E3A8" stop-opacity="0.22" />
              </linearGradient>
              <linearGradient id="aureliaGoldArcLeft2" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#F5E3A8" stop-opacity="0.85" />
                <stop offset="65%" stop-color="#D4AF37" stop-opacity="0.45" />
                <stop offset="100%" stop-color="#9A7B2C" stop-opacity="0.08" />
              </linearGradient>
            </defs>
            <path d="M480 140 C 350 25, 170 15, -20 120 L -20 0 L 480 0 Z" fill="rgba(255, 255, 255, 0.025)" />
            <path d="M480 265 C 375 110, 185 85, -15 185" stroke="url(#aureliaGoldArcLeft)" stroke-width="1.3" />
            <path d="M435 65 C 305 15, 135 40, -10 150" stroke="url(#aureliaGoldArcLeft)" stroke-width="1" stroke-opacity="0.65" />
            <path d="M470 585 C 315 455, 145 390, -15 435" stroke="url(#aureliaGoldArcLeft2)" stroke-width="1.2" stroke-opacity="0.55" />
            <path d="M400 585 C 250 555, 100 515, -10 470" stroke="url(#aureliaGoldArcLeft2)" stroke-width="2" />
          </svg>
          <svg class="absolute bottom-5 left-6 w-20 h-14 opacity-75" viewBox="0 0 120 84" fill="none">
            <path d="M60 76 C52 58, 52 28, 60 12 C68 28, 68 58, 60 76 Z" stroke="#E5C97B" stroke-width="1.35" />
            <path d="M60 76 C45 62, 39 36, 44 19 C54 31, 58 54, 60 76 Z" stroke="#E5C97B" stroke-width="1.25" />
            <path d="M60 76 C75 62, 81 36, 76 19 C66 31, 62 54, 60 76 Z" stroke="#E5C97B" stroke-width="1.25" />
            <path d="M60 76 C37 68, 24 47, 26 30 C41 38, 52 55, 60 76 Z" stroke="#D4AF37" stroke-width="1.15" />
            <path d="M60 76 C83 68, 96 47, 94 30 C79 38, 68 55, 60 76 Z" stroke="#D4AF37" stroke-width="1.15" />
            <path d="M60 76 C32 74, 15 61, 12 45 C29 48, 45 60, 60 76 Z" stroke="#D4AF37" stroke-width="1.05" stroke-opacity="0.85" />
            <path d="M60 76 C88 74, 105 61, 108 45 C91 48, 75 60, 60 76 Z" stroke="#D4AF37" stroke-width="1.05" stroke-opacity="0.85" />
          </svg>
        </div>

        <!-- Brand Header Top Bar (Inside White Form Column, with Champagne Gold Divider) -->
        <div class="auth-brand-bar flex items-center justify-between px-6 sm:px-8 pt-5 pb-3.5 border-b border-[#E5C97B]/45 mb-2 relative z-20">
          <div class="flex items-center space-x-2.5">
            <div class="w-9 h-9 flex items-center justify-center shrink-0">
              <img src="<?php echo $basePath; ?>assets/img/aurelia-mark.svg" alt="Aurelia Emblem" class="w-full h-full object-contain">
            </div>
            <div>
              <span id="auth-brand-title"
                class="text-sm sm:text-base font-bold text-[#14213D] tracking-[0.22em] uppercase leading-none block transition-colors duration-500"
                style="font-family: 'Cormorant Garamond', Georgia, serif;">AURELIA</span>
              <span class="text-[9px] font-semibold text-slate-500 tracking-[0.18em] uppercase mt-0.5 block">Hotel &amp; Restaurant
                POS</span>
            </div>
          </div>
        </div>

        <!-- Animated Forms Viewport Stage -->
        <div id="auth-stage" class="auth-slider-viewport relative w-full overflow-hidden pb-5 sm:pb-6">

          <!-- Side Panel: "WELCOME BACK!" (Visible in Login view, centered on right navy half) -->
          <div id="welcome-panel-login"
            class="side-welcome-panel hidden md:flex flex-col justify-center items-center text-center px-6 lg:px-10 pt-4 pb-12 absolute right-0 top-0 w-1/2 bottom-0 z-10 pointer-events-auto">
            <span
              class="inline-flex items-center gap-1.5 px-4 py-1 rounded-full text-[10px] font-semibold tracking-[0.18em] uppercase bg-[#0F1B33]/80 text-[#E8C97A] border border-[#E5C97B]/55 mb-4 shadow-xs">
              Aurelia Luxury POS
            </span>
            <h3 class="text-2xl lg:text-3xl font-black text-white tracking-wider uppercase leading-tight"
              style="font-family: 'Outfit', sans-serif;">
              WELCOME<br>BACK!
            </h3>
            <p class="text-xs text-slate-200/85 mt-3 max-w-[270px] leading-relaxed font-normal">
              Enter your credentials to access room service billing, kitchen KOT, and guest invoices.
            </p>
            <button type="button" id="btn-side-register"
              class="mt-6 px-8 py-2 rounded-full border border-[#E5C97B] text-[#F3DF9E] font-bold text-xs uppercase tracking-widest hover:bg-[#E5C97B] hover:text-[#0B1426] transition-all duration-300 shadow-sm cursor-pointer active:scale-95">
              Sign Up
            </button>
          </div>

          <!-- Side Panel: "WELCOME!" (Visible in Register view, centered on left navy half) -->
          <div id="welcome-panel-register"
            class="side-welcome-panel hidden md:flex flex-col justify-center items-center text-center px-6 lg:px-10 pt-4 pb-12 absolute left-0 top-0 w-1/2 bottom-0 z-10 pointer-events-auto">
            <span
              class="inline-flex items-center gap-1.5 px-4 py-1 rounded-full text-[10px] font-semibold tracking-[0.18em] uppercase bg-[#0F1B33]/80 text-[#E8C97A] border border-[#E5C97B]/55 mb-4 shadow-xs">
              Join Aurelia Staff
            </span>
            <h3 class="text-2xl lg:text-3xl font-black text-white tracking-wider uppercase leading-tight"
              style="font-family: 'Outfit', sans-serif;">
              WELCOME!
            </h3>
            <p class="text-xs text-slate-200/85 mt-3 max-w-[270px] leading-relaxed font-normal">
              Create a new staff or manager profile to streamline hotel billing and banquet operations.
            </p>
            <button type="button" id="btn-side-login"
              class="mt-6 px-8 py-2 rounded-full border border-[#E5C97B] text-[#F3DF9E] font-bold text-xs uppercase tracking-widest hover:bg-[#E5C97B] hover:text-[#0B1426] transition-all duration-300 shadow-sm cursor-pointer active:scale-95">
              Sign In
            </button>
          </div>

          <!-- ============================================================= -->
          <!-- VIEW A: SIGN IN (STAFF & ADMIN) - Left Column                  -->
          <!-- ============================================================= -->
          <div id="auth-card-login" class="auth-view-slide flex flex-col justify-between px-6 sm:px-8 pt-2">
            <div>
              <!-- Heading & Subtitle -->
              <div class="mb-3 reel-anim-item" style="--item-delay: 0;">
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#0F172A] tracking-tight">Sign In</h2>
                <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5 font-normal leading-snug">
                  Select your staff role and enter your credentials to access the billing dashboard.
                </p>
              </div>

              <!-- Role Switcher Tabs (Front Desk Staff / Hotel Manager) -->
              <div class="flex p-1 bg-[#EEF2F7] rounded-full border border-[#E2E8F0] mb-3 reel-anim-item"
                style="--item-delay: 1;" role="tablist">
                <button type="button" id="tab-login-staff"
                  class="role-tab flex-1 py-1.5 px-2.5 rounded-full text-xs font-semibold flex items-center justify-center gap-1.5 transition-all bg-[#14213d] text-white shadow-none"
                  data-role="staff">
                  <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                  </svg>
                  <span>Front Desk Staff</span>
                </button>
                <button type="button" id="tab-login-admin"
                  class="role-tab flex-1 py-1.5 px-2.5 rounded-full text-xs font-semibold flex items-center justify-center gap-1.5 transition-all text-slate-600 hover:text-slate-900"
                  data-role="admin">
                  <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                  </svg>
                  <span>Hotel Manager</span>
                </button>
              </div>

              <div id="alert-login" class="hidden"></div>

              <form id="form-login" class="space-y-2.5" novalidate
                onsubmit="if(window.Auth&&window.Auth.login){window.Auth.login(event);}return false;">
                <!-- Email Field -->
                <div class="reel-anim-item" style="--item-delay: 2;">
                  <label for="login-email" class="block text-[11px] sm:text-xs font-semibold text-slate-700 mb-1">Work
                    Email
                    Address</label>
                  <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                      <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                      </svg>
                    </span>
                    <input type="email" id="login-email" name="email" required autocomplete="email"
                      placeholder="you@aureliahotel.com"
                      class="w-full pl-9 pr-4 py-2 bg-[#F9FAFC] border border-[#DCE2EC] rounded-full text-xs text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/25 focus:border-[#14213d] transition-all">
                  </div>
                </div>

                <!-- Password Field -->
                <div class="reel-anim-item" style="--item-delay: 3;">
                  <div class="flex items-center justify-between mb-1">
                    <label for="login-password"
                      class="block text-[11px] sm:text-xs font-semibold text-slate-700">Password</label>
                    <button type="button" id="btn-goto-forgot"
                      class="text-[11px] font-semibold text-[#14213d] hover:text-[#B58E2D] transition-colors cursor-pointer">
                      Forgot password?
                    </button>
                  </div>
                  <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                      <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                      </svg>
                    </span>
                    <input type="password" id="login-password" name="password" required autocomplete="current-password"
                      placeholder="Enter your password"
                      class="w-full pl-9 pr-10 py-2 bg-[#F9FAFC] border border-[#DCE2EC] rounded-full text-xs text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/25 focus:border-[#14213d] transition-all">
                    <button type="button" data-toggle-password="login-password" aria-label="Toggle password visibility"
                      class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition-colors cursor-pointer">
                      <svg class="w-4 h-4 eye-open" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                      </svg>
                      <svg class="w-4 h-4 eye-closed hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                      </svg>
                    </button>
                  </div>
                </div>

                <!-- Remember Me Checkbox -->
                <div class="flex items-center justify-between pt-0.5 reel-anim-item" style="--item-delay: 4;">
                  <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" id="login-remember" checked
                      class="w-3.5 h-3.5 rounded border-[#CBD5E1] text-[#14213d] focus:ring-[#14213d]/25 accent-[#14213d]">
                    <span class="text-xs text-slate-600 font-medium">Keep me signed in</span>
                  </label>
                </div>

                <!-- Primary Submit Button with Arrow -->
                <div class="pt-0.5 reel-anim-item" style="--item-delay: 5;">
                  <button type="submit" id="btn-login-submit"
                    class="w-full py-2.5 px-5 rounded-full bg-gradient-to-r from-[#0F1B33] via-[#17284A] to-[#0F1B33] hover:brightness-110 active:scale-[0.99] text-white text-xs sm:text-sm font-semibold tracking-wide transition-all shadow-sm flex items-center justify-center gap-2 group cursor-pointer border border-[#D4AF37]/30">
                    <span>Sign In to Aurelia</span>
                    <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none"
                      viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                  </button>
                </div>
              </form>

              <!-- Social / Quick Login Options -->
              <div class="mt-3 reel-anim-item" style="--item-delay: 6;">
                <div class="relative flex py-0.5 items-center">
                  <div class="flex-grow border-t border-slate-200"></div>
                  <span class="flex-shrink mx-2.5 text-[10px] font-medium text-slate-400 uppercase tracking-wider">Or sign
                    in with</span>
                  <div class="flex-grow border-t border-slate-200"></div>
                </div>

                <div class="mt-2">
                  <button type="button" id="btn-social-google"
                    class="w-full py-2 px-4 bg-white border border-[#DCE2EC] hover:bg-[#F8FAFC] hover:border-[#D4AF37]/50 rounded-full text-xs font-semibold text-slate-700 flex items-center justify-center gap-2 transition-colors shadow-none cursor-pointer">
                    <svg class="w-4 h-4" viewBox="0 0 24 24">
                      <path fill="#4285F4"
                        d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                      <path fill="#34A853"
                        d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                      <path fill="#FBBC05"
                        d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" />
                      <path fill="#EA4335"
                        d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" />
                    </svg>
                    <span>Sign in with Google</span>
                  </button>
                </div>
              </div>
            </div>

            <!-- Bottom Footer Navigation & Disclaimer -->
            <div class="mt-3 pt-2.5 border-t border-[#F1F5F9] text-center reel-anim-item"
              style="--item-delay: 7;">
              <p class="text-xs text-slate-500 font-medium">
                Don't have an account?
                <a href="#" id="btn-goto-register"
                  class="font-bold text-[#14213d] hover:text-[#B58E2D] ml-1 transition-colors">
                  Create Account
                </a>
              </p>
              <p class="text-[9px] text-slate-400 mt-1 leading-relaxed">
                By clicking Sign In or Google, you agree to Aurelia Hotel Management
                <span class="underline">Terms &amp; Conditions</span> and <span class="underline">Privacy Policy</span>.
              </p>
            </div>
          </div>

          <!-- ============================================================= -->
          <!-- VIEW B: CREATE ACCOUNT - Right Column                          -->
          <!-- ============================================================= -->
          <div id="auth-card-register" class="auth-view-slide flex flex-col justify-between px-6 sm:px-8 pt-2">
            <div>
              <!-- Heading & Subtitle -->
              <div class="mb-2.5 sm:mb-3 reel-anim-item" style="--item-delay: 0;">
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#0F172A] tracking-tight">Create Account</h2>
                <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5 font-normal leading-snug">
                  Register a new profile for Aurelia Hotel &amp; Restaurant operations.
                </p>
              </div>

              <!-- Role Switcher Tabs (Candidate / Employer) -->
              <div class="flex p-1 bg-[#EEF2F7] rounded-full border border-[#E2E8F0] mb-2.5 sm:mb-3 reel-anim-item"
                style="--item-delay: 1;" role="tablist">
                <button type="button" id="tab-reg-staff"
                  class="role-tab flex-1 py-1.5 px-2.5 rounded-full text-xs font-semibold flex items-center justify-center gap-1.5 transition-all bg-[#14213d] text-white shadow-none"
                  data-role="Candidate">
                  <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                  </svg>
                  <span>Candidate</span>
                </button>
                <button type="button" id="tab-reg-admin"
                  class="role-tab flex-1 py-1.5 px-2.5 rounded-full text-xs font-semibold flex items-center justify-center gap-1.5 transition-all text-slate-600 hover:text-slate-900"
                  data-role="Employer">
                  <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                  </svg>
                  <span>Employer</span>
                </button>
              </div>

              <div id="alert-register" class="hidden"></div>

              <form id="form-register" class="space-y-2 sm:space-y-2.5" novalidate
                onsubmit="if(window.Auth&&window.Auth.register){window.Auth.register(event);}return false;">
                <!-- 2-Column Row: Name & Username -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 reel-anim-item" style="--item-delay: 2;">
                  <div>
                    <label for="reg-name"
                      class="block text-[11px] sm:text-xs font-semibold text-slate-700 mb-0.5">Name</label>
                    <input type="text" id="reg-name" name="name" required autocomplete="name" placeholder="Full name"
                      class="w-full px-3.5 py-1.5 sm:py-2 bg-[#F9FAFC] border border-[#DCE2EC] rounded-full text-xs text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/25 focus:border-[#14213d] transition-all">
                  </div>
                  <div>
                    <label for="reg-username"
                      class="block text-[11px] sm:text-xs font-semibold text-slate-700 mb-0.5">Username</label>
                    <input type="text" id="reg-username" name="username" autocomplete="username" placeholder="Username"
                      class="w-full px-3.5 py-1.5 sm:py-2 bg-[#F9FAFC] border border-[#DCE2EC] rounded-full text-xs text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/25 focus:border-[#14213d] transition-all">
                  </div>
                </div>

                <!-- Email Address -->
                <div class="reel-anim-item" style="--item-delay: 3;">
                  <label for="reg-email" class="block text-[11px] sm:text-xs font-semibold text-slate-700 mb-0.5">Email
                    address</label>
                  <input type="email" id="reg-email" name="email" required autocomplete="email"
                    placeholder="Email address"
                    class="w-full px-3.5 py-1.5 sm:py-2 bg-[#F9FAFC] border border-[#DCE2EC] rounded-full text-xs text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/25 focus:border-[#14213d] transition-all">
                </div>

                <!-- 2-Column Row: Password & Confirm Password -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 reel-anim-item" style="--item-delay: 4;">
                  <div>
                    <label for="reg-password"
                      class="block text-[11px] sm:text-xs font-semibold text-slate-700 mb-0.5">Password</label>
                    <div class="relative">
                      <input type="password" id="reg-password" name="password" required autocomplete="new-password"
                        placeholder="Enter password"
                        class="w-full pl-3.5 pr-8 py-1.5 sm:py-2 bg-[#F9FAFC] border border-[#DCE2EC] rounded-full text-xs text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/25 focus:border-[#14213d] transition-all">
                      <button type="button" data-toggle-password="reg-password" aria-label="Toggle password visibility"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 transition-colors cursor-pointer">
                        <svg class="w-3.5 h-3.5 eye-open" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg class="w-3.5 h-3.5 eye-closed hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                        </svg>
                      </button>
                    </div>
                  </div>
                  <div>
                    <label for="reg-confirm-password"
                      class="block text-[11px] sm:text-xs font-semibold text-slate-700 mb-0.5">Confirm
                      Password</label>
                    <div class="relative">
                      <input type="password" id="reg-confirm-password" name="confirmPassword" required
                        autocomplete="new-password" placeholder="Enter password again"
                        class="w-full pl-3.5 pr-8 py-1.5 sm:py-2 bg-[#F9FAFC] border border-[#DCE2EC] rounded-full text-xs text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/25 focus:border-[#14213d] transition-all">
                      <button type="button" data-toggle-password="reg-confirm-password"
                        aria-label="Toggle password visibility"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 transition-colors cursor-pointer">
                        <svg class="w-3.5 h-3.5 eye-open" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg class="w-3.5 h-3.5 eye-closed hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                        </svg>
                      </button>
                    </div>
                  </div>
                </div>

                <!-- Terms Checkbox -->
                <div class="pt-0.5 reel-anim-item" style="--item-delay: 5;">
                  <label class="flex items-start space-x-2 cursor-pointer">
                    <input type="checkbox" id="reg-terms" required
                      class="w-3.5 h-3.5 mt-0.5 rounded border-[#CBD5E1] text-[#14213d] focus:ring-[#14213d]/25 accent-[#14213d]">
                    <span class="text-[11px] sm:text-xs text-slate-600 leading-snug">
                      I agree to the Aurelia Terms of Service &amp; privacy confidentiality policy.
                    </span>
                  </label>
                </div>

                <!-- Primary Submit Button -->
                <div class="reel-anim-item" style="--item-delay: 6;">
                  <button type="submit" id="btn-register-submit"
                    class="w-full py-2.5 px-5 rounded-full bg-gradient-to-r from-[#0F1B33] via-[#17284A] to-[#0F1B33] hover:brightness-110 active:scale-[0.99] text-white text-xs sm:text-sm font-semibold tracking-wide transition-all shadow-sm flex items-center justify-center gap-2 group cursor-pointer border border-[#D4AF37]/30">
                    <span>Create Account</span>
                    <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none"
                      viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                  </button>
                </div>
              </form>

              <!-- Social Options -->
              <div class="mt-2.5 reel-anim-item" style="--item-delay: 7;">
                <div class="relative flex py-0.5 items-center">
                  <div class="flex-grow border-t border-slate-200"></div>
                  <span class="flex-shrink mx-2.5 text-[10px] font-medium text-slate-400 uppercase tracking-wider">Or sign
                    up with</span>
                  <div class="flex-grow border-t border-slate-200"></div>
                </div>

                <div class="mt-1.5">
                  <button type="button" id="btn-reg-social-google"
                    class="w-full py-2 px-4 bg-white border border-[#DCE2EC] hover:bg-[#F8FAFC] hover:border-[#D4AF37]/50 rounded-full text-xs font-semibold text-slate-700 flex items-center justify-center gap-2 transition-colors shadow-none cursor-pointer">
                    <svg class="w-4 h-4" viewBox="0 0 24 24">
                      <path fill="#4285F4"
                        d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                      <path fill="#34A853"
                        d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                      <path fill="#FBBC05"
                        d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" />
                      <path fill="#EA4335"
                        d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" />
                    </svg>
                    <span>Sign up with Google</span>
                  </button>
                </div>
              </div>
            </div>

            <!-- Bottom Footer Navigation & Disclaimer -->
            <div class="mt-2.5 pt-2 border-t border-[#F1F5F9] text-center reel-anim-item"
              style="--item-delay: 8;">
              <p class="text-xs text-slate-500 font-medium">
                Already have an account?
                <a href="#" id="btn-goto-login"
                  class="font-bold text-[#14213d] hover:text-[#B58E2D] ml-1 transition-colors">
                  Log In
                </a>
              </p>
              <p class="text-[9px] text-slate-400 mt-1 leading-relaxed">
                By clicking Create Account or Google above, you acknowledge that you have read and understand, and
                agree to Aurelia Terms &amp; Conditions and Privacy Policy.
              </p>
            </div>
          </div>

          <!-- ============================================================= -->
          <!-- VIEW C: FORGOT PASSWORD                                       -->
          <!-- ============================================================= -->
          <div id="auth-card-forgot" class="auth-view-slide flex flex-col justify-between px-6 sm:px-8 pt-2">
            <div>
              <div class="mb-3 reel-anim-item" style="--item-delay: 0;">
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#0F172A] tracking-tight">Reset Password</h2>
                <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5 font-normal">
                  Enter your registered staff email address to receive recovery instructions.
                </p>
              </div>

              <div id="alert-forgot" class="hidden"></div>

              <form id="form-forgot" class="space-y-3" novalidate
                onsubmit="if(window.Auth&&window.Auth.forgotPassword){window.Auth.forgotPassword(event);}return false;">
                <div class="reel-anim-item" style="--item-delay: 1;">
                  <label for="forgot-email"
                    class="block text-[11px] sm:text-xs font-semibold text-slate-700 mb-1">Registered Work
                    Email</label>
                  <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                      <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                      </svg>
                    </span>
                    <input type="email" id="forgot-email" name="email" required autocomplete="email"
                      placeholder="adalinea@gmail.com"
                      class="w-full pl-9 pr-4 py-2 bg-[#F9FAFC] border border-[#DCE2EC] rounded-full text-xs text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#D4AF37]/25 focus:border-[#14213d] transition-all">
                  </div>
                </div>

                <div class="reel-anim-item" style="--item-delay: 2;">
                  <button type="submit" id="btn-forgot-submit"
                    class="w-full py-2.5 px-5 rounded-full bg-gradient-to-r from-[#0F1B33] via-[#17284A] to-[#0F1B33] hover:brightness-110 active:scale-[0.99] text-white text-xs sm:text-sm font-semibold tracking-wide transition-all shadow-sm flex items-center justify-center gap-2 group cursor-pointer border border-[#D4AF37]/30">
                    <span>Send Reset Instructions</span>
                    <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none"
                      viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                  </button>
                </div>
              </form>
            </div>

            <div class="mt-4 pt-3 border-t border-[#F1F5F9] text-center reel-anim-item"
              style="--item-delay: 3;">
              <a href="#" id="btn-forgot-back-login"
                class="text-xs font-semibold text-[#14213d] hover:text-[#B58E2D] inline-flex items-center gap-1.5 transition-colors cursor-pointer">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Back to Sign In</span>
              </a>
            </div>
          </div>

        </div> <!-- /#auth-stage -->
      </div>
    </div>

    <!-- Mobile Top Bar (< lg) -->
    <header id="app-mobile-header"
      class="lg:hidden bg-[#494D5F] border-b border-white/10 px-3 py-2.5 flex items-center justify-between sticky top-0 z-40 shadow-sm hidden">
      <!-- Left: Navigation Sidebar Trigger (Hamburger) + Brand Mark -->
      <div class="flex items-center space-x-2.5">
        <button type="button" class="btn-sidebar-trigger w-9 h-9 rounded-xl border border-white/15 bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition-all cursor-pointer shadow-xs flex-shrink-0"
          aria-label="Open navigation sidebar" title="Open navigation">
          <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
          </svg>
        </button>

        <div class="flex items-center space-x-2 cursor-pointer" onclick="window.location.href='<?php echo $basePath; ?>index.php#dashboard'">
          <img src="<?php echo $basePath; ?>assets/img/aurelia-mark.svg" alt="Aurelia Emblem" class="w-8 h-8 rounded-full shadow-xs object-contain">
          <div class="flex flex-col">
            <span class="text-sm font-bold text-white tracking-[0.2em] uppercase leading-none"
              style="font-family: 'Cormorant Garamond', Georgia, serif;">AURELIA</span>
            <span class="text-[8px] font-semibold text-slate-300 tracking-[0.2em] uppercase leading-tight">Hotel &amp;
              Restaurant</span>
          </div>
        </div>
      </div>

      <!-- Right Controls Mobile (User Menu Drawer: Profile, Settings, Notifications) -->
      <div class="flex items-center space-x-2 mr-1">
        <button id="btn-mobile-more" type="button"
          class="w-9 h-9 rounded-xl border border-white/15 bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition-all cursor-pointer shadow-xs flex-shrink-0"
          aria-label="Open user menu" title="Open user menu">
          <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
          </svg>
        </button>
      </div>
    </header>

    <!-- Mobile User Menu Backdrop -->
    <div id="mobile-user-menu-backdrop"
      class="fixed inset-0 bg-[#14213D]/70 backdrop-blur-sm hidden transition-opacity duration-300"
      style="z-index: 9998 !important;"></div>

    <!-- Mobile User Menu Drawer (Pure Path / Aurelia Style) -->
    <aside id="mobile-user-menu-drawer"
      class="fixed inset-y-0 right-0 w-80 max-w-[85vw] text-white transform translate-x-full transition-transform duration-300 ease-in-out shadow-2xl flex flex-col border-l border-white/10 lg:hidden"
      style="z-index: 9999 !important;" aria-label="User Mobile Menu">

      <!-- Top Header (Logo + [X] Close Button) -->
      <div class="px-5 py-4 border-b border-white/10 flex items-center justify-between">
        <div class="flex items-center space-x-3">
          <img src="<?php echo $basePath; ?>assets/img/aurelia-mark.svg" alt="Aurelia Emblem" class="w-9 h-9 rounded-full shadow-xs object-contain">
          <div class="flex flex-col">
            <span class="text-base font-bold text-white tracking-[0.2em] uppercase leading-none"
              style="font-family: 'Cormorant Garamond', Georgia, serif;">AURELIA</span>
            <span class="text-[9px] font-semibold text-slate-300 tracking-[0.2em] uppercase leading-tight">Hotel &amp;
              Restaurant</span>
          </div>
        </div>
        <!-- [X] Close Button (Styled like Image 1) -->
        <button type="button" id="btn-close-mobile-user-menu"
          class="w-10 h-10 rounded-xl border border-white/20 bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition-all cursor-pointer shadow-xs"
          aria-label="Close menu">
          <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- Menu Items: ONLY Notification, Settings, User Profile and Account -->
      <div class="flex-1 overflow-y-auto p-4 space-y-3">

        <!-- 1. Notification Row -->
        <button type="button" id="menu-item-notifications"
          class="w-full flex items-center justify-between p-3.5 rounded-2xl bg-white/5 hover:bg-white/15 border border-white/10 transition-all text-left cursor-pointer group">
          <div class="flex items-center space-x-3.5">
            <div
              class="relative w-11 h-11 rounded-full bg-white/10 group-hover:bg-[#FCA311] group-hover:text-black flex items-center justify-center text-white transition-all flex-shrink-0">
              <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
              </svg>
              <span id="mobile-notification-badge"
                class="hidden absolute -top-0.5 -right-0.5 min-w-[1rem] h-4 px-1 rounded-full bg-rose-500 text-white text-[9px] font-extrabold flex items-center justify-center shadow-xs">
                0
              </span>
            </div>
            <div class="flex flex-col">
              <span class="text-sm font-bold text-white group-hover:text-[#FCA311] transition-colors">Notifications</span>
              <span id="mobile-notification-subtitle" class="text-xs text-slate-300">No unread alerts</span>
            </div>
          </div>
          <div class="flex items-center space-x-2">
            <span id="mobile-notification-pill"
              class="hidden px-2 py-0.5 rounded-full bg-rose-500/20 text-rose-300 border border-rose-500/30 text-[10px] font-bold">0 New</span>
            <svg class="w-4 h-4 text-slate-400 group-hover:text-white group-hover:translate-x-0.5 transition-all"
              fill="none" viewBox="0 0 24 24" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
            </svg>
          </div>
        </button>

        <!-- 2. Settings Row -->
        <button type="button" id="menu-item-settings"
          class="w-full flex items-center justify-between p-3.5 rounded-2xl bg-white/5 hover:bg-white/15 border border-white/10 transition-all text-left cursor-pointer group">
          <div class="flex items-center space-x-3.5">
            <div
              class="w-11 h-11 rounded-full bg-white/10 group-hover:bg-[#FCA311] group-hover:text-black flex items-center justify-center text-white transition-all flex-shrink-0">
              <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
            </div>
            <div class="flex flex-col">
              <span class="text-sm font-bold text-white group-hover:text-[#FCA311] transition-colors">Settings</span>
              <span class="text-xs text-slate-300">Preferences &amp; System</span>
            </div>
          </div>
          <svg class="w-4 h-4 text-slate-400 group-hover:text-white group-hover:translate-x-0.5 transition-all"
            fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
          </svg>
        </button>

        <!-- 3. User Profile and Account Row -->
        <button type="button" id="menu-item-profile"
          class="w-full flex items-center justify-between p-3.5 rounded-2xl bg-white/5 hover:bg-white/15 border border-white/10 transition-all text-left cursor-pointer group">
          <div class="flex items-center space-x-3.5 min-w-0">
            <div id="mobile-drawer-user-avatar"
              class="w-11 h-11 rounded-full bg-[#14213D] border-2 border-[#FCA311] text-[#FCA311] font-extrabold text-sm flex items-center justify-center shadow-xs overflow-hidden relative flex-shrink-0">
              <span id="mobile-drawer-user-avatar-text">AU</span>
              <img id="mobile-drawer-user-avatar-img" src="" alt="Profile Photo" referrerpolicy="no-referrer" class="w-full h-full object-cover hidden">
            </div>
            <div class="flex flex-col min-w-0 truncate">
              <span id="mobile-drawer-user-name" class="text-sm font-bold text-white group-hover:text-[#FCA311] transition-colors truncate">Aurelia Staff</span>
              <span id="mobile-drawer-user-role" class="text-xs text-slate-300 truncate">Staff &bull; Profile &amp; Account</span>
            </div>
          </div>
          <svg
            class="w-4 h-4 text-slate-400 group-hover:text-white group-hover:translate-x-0.5 transition-all flex-shrink-0 ml-2"
            fill="none" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
          </svg>
        </button>

      </div>
    </aside>

    <!-- Mobile Drawer Backdrop -->
    <div id="mobile-drawer-backdrop"
      class="fixed inset-0 bg-[#14213D]/40 backdrop-blur-sm z-40 hidden transition-opacity duration-300"></div>

    <!-- App Wrapper (Sidebar + Main) -->
    <div id="app-dashboard-wrapper" class="flex flex-1 min-h-screen bg-[#F4F5F7] relative hidden">

      <!-- =================================================================== -->
      <!-- SIDEBAR NAVIGATION (Matches Aurelia layout) -->
      <!-- =================================================================== -->