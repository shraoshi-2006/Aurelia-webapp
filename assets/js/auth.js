/**
 * Aurelia Hotel & Restaurant Management - Authentication Controller (jQuery Edition)
 * Handles user authentication, session persistence, inline form validation,
 * view transitions, route guarding, and UI state synchronization.
 * Includes offline/local fallback support so login works reliably on InfinityFree & local hosts.
 */

(function ($) {
  'use strict';

  // Auth Backend Detection:
  // - Port 3000 or VS Code Live Server (5500): Node server.js (/api/auth/*)
  // - Pure static hosts (github.io, netlify, file://): localStorage mode
  // - PHP hosts (InfinityFree gt.tc, Apache, PHP built-in server): assets/api/auth.php?action=*
  function detectAuthBackend() {
    try {
      const loc = window.location;
      if (!loc || !loc.href) return { mode: 'node', baseUrl: 'http://localhost:3000' };

      if (loc.port === '3000') {
        return { mode: 'node', baseUrl: loc.origin };
      }

      if (loc.protocol === 'file:') {
        return { mode: 'local', baseUrl: null };
      }

      const host = loc.hostname || '';
      if (host === 'localhost' || host === '127.0.0.1') {
        if (loc.port === '5500' || loc.port === '5501') {
          return { mode: 'node', baseUrl: `http://${host}:3000` };
        }
        return { mode: 'php', baseUrl: null };
      }

      const isPureStaticHost = (
        host.includes('github.io') ||
        host.includes('netlify.app') ||
        host.includes('pages.dev') ||
        host.includes('surge.sh')
      );
      if (isPureStaticHost) {
        return { mode: 'local', baseUrl: null };
      }

      return { mode: 'php', baseUrl: null };
    } catch (e) {
      return { mode: 'local', baseUrl: null };
    }
  }

  const AUTH_BACKEND = detectAuthBackend();
  const API_BASE = AUTH_BACKEND.baseUrl;

  function getAuthEndpoint(action) {
    if (AUTH_BACKEND.mode === 'node' && AUTH_BACKEND.baseUrl) {
      return `${AUTH_BACKEND.baseUrl}/api/auth/${action}`;
    }
    if (AUTH_BACKEND.mode === 'php') {
      const path = (window.location && window.location.pathname) ? window.location.pathname : '';
      const inSubdir = path.includes('/human-resources/') || path.includes('/department/') || path.includes('/billing-management/');
      const prefix = inSubdir ? '../' : '';
      return `${prefix}assets/api/auth.php?action=${encodeURIComponent(action)}`;
    }
    return null;
  }

  const STORAGE_KEY_TOKEN = 'aurelia_auth_token';
  const STORAGE_KEY_USER = 'aurelia_auth_user';
  const STORAGE_KEY_LOCAL_USERS = 'aurelia_local_users';

  /**
   * Perform JSON AJAX requests via jQuery while preserving HTTP status inspection.
   */
  function apiRequest(method, url, payload, extraHeaders = {}, withCredentials = true) {
    return new Promise((resolve, reject) => {
      $.ajax({
        url,
        method,
        contentType: 'application/json',
        dataType: 'json',
        data: payload != null ? JSON.stringify(payload) : undefined,
        headers: extraHeaders,
        xhrFields: { withCredentials: Boolean(withCredentials) }
      })
        .done((data, _statusText, jqXHR) => {
          resolve({ ok: true, status: jqXHR.status || 200, data: data || {} });
        })
        .fail((jqXHR, textStatus, errorThrown) => {
          if (!jqXHR || jqXHR.status === 0) {
            reject(new Error(errorThrown || textStatus || 'Network error'));
            return;
          }
          let parsed = {};
          if (jqXHR.responseJSON) {
            parsed = jqXHR.responseJSON;
          } else if (jqXHR.responseText) {
            try {
              parsed = JSON.parse(jqXHR.responseText);
            } catch (e) { }
          }
          resolve({ ok: false, status: jqXHR.status, data: parsed });
        });
    });
  }

  // Application Auth State
  const AuthState = {
    isAuthenticated: false,
    currentUser: null,
    token: localStorage.getItem(STORAGE_KEY_TOKEN) || sessionStorage.getItem(STORAGE_KEY_TOKEN) || null
  };

  // Seed default admin and manager in local registry if not present
  function getLocalUsers() {
    const defaultList = [
      {
        id: 'usr-adaline',
        name: 'Adaline Lively',
        email: 'adalinea@gmail.com',
        password: 'password123',
        role: 'Front Desk Supervisor'
      },
      {
        id: 'usr-admin',
        name: 'Hotel Manager',
        email: 'admin@aureliahotel.com',
        password: 'admin123',
        role: 'General Manager'
      }
    ];

    try {
      const stored = localStorage.getItem(STORAGE_KEY_LOCAL_USERS);
      if (stored) {
        const list = JSON.parse(stored);
        if (Array.isArray(list)) {
          defaultList.forEach(defUser => {
            if (!list.some(u => u.email && u.email.toLowerCase() === defUser.email.toLowerCase())) {
              list.push(defUser);
            }
          });
          return list;
        }
      }
    } catch (e) { }

    localStorage.setItem(STORAGE_KEY_LOCAL_USERS, JSON.stringify(defaultList));
    return defaultList;
  }

  function saveLocalUser(userObj) {
    if (!userObj || !userObj.email) return;
    const list = getLocalUsers();
    const existingIndex = list.findIndex(u => u.email && u.email.toLowerCase() === userObj.email.toLowerCase());
    if (existingIndex >= 0) {
      list[existingIndex] = { ...list[existingIndex], ...userObj };
    } else {
      list.push(userObj);
    }
    localStorage.setItem(STORAGE_KEY_LOCAL_USERS, JSON.stringify(list));
  }

  /**
   * Merge saved profile fields (username, avatar, phone, dept, empId, role)
   * matching THIS exact user's email or id without cross-user leakage.
   */
  function enrichUserProfile(user) {
    if (!user) return user;
    const cleanEmail = (user.email || '').trim().toLowerCase();
    const list = getLocalUsers();
    const localMatch = list.find(u =>
      (cleanEmail && u.email && u.email.toLowerCase() === cleanEmail) ||
      (user.id && u.id === user.id)
    ) || {};

    let cachedMatch = {};
    try {
      const cachedRaw = localStorage.getItem(STORAGE_KEY_USER) || sessionStorage.getItem(STORAGE_KEY_USER);
      if (cachedRaw) {
        const parsed = JSON.parse(cachedRaw);
        const sameEmail = cleanEmail && parsed.email && parsed.email.toLowerCase() === cleanEmail;
        const sameId = user.id && parsed.id && parsed.id === user.id;
        if (sameEmail || sameId) {
          cachedMatch = parsed;
        }
      }
    } catch (e) { }

    return {
      id: user.id || cachedMatch.id || localMatch.id || ('usr-' + Date.now()),
      name: (user.name || cachedMatch.name || localMatch.name || 'Aurelia Staff').trim(),
      username: (user.username || cachedMatch.username || localMatch.username || '').trim().replace(/^@+/, ''),
      email: (user.email || cachedMatch.email || localMatch.email || '').trim(),
      role: (user.role || cachedMatch.role || localMatch.role || 'Front Desk Supervisor').trim(),
      phone: user.phone || cachedMatch.phone || localMatch.phone || '',
      department: user.department || cachedMatch.department || localMatch.department || 'Front Office',
      empId: user.empId || cachedMatch.empId || localMatch.empId || 'EMP-2026-01',
      avatar: user.avatar !== undefined ? user.avatar : (cachedMatch.avatar !== undefined ? cachedMatch.avatar : (localMatch.avatar || null))
    };
  }

  /**
   * Sync any local offline users from localStorage into SQLite auth.db
   */
  async function syncLocalUsersToDatabase() {
    if (AUTH_BACKEND.mode !== 'node' || !API_BASE) return;
    try {
      const localUsers = getLocalUsers();
      for (const u of localUsers) {
        if (!u.email || !u.password || u.email.toLowerCase() === 'adalinea@gmail.com') continue;
        await apiRequest('POST', `${API_BASE}/api/auth/register`, {
          name: u.name,
          username: u.username || '',
          email: u.email,
          password: u.password,
          role: u.role || 'Front Desk Supervisor'
        }, {}, false).catch(() => { });
      }
    } catch (e) { }
  }

  // Cached jQuery DOM Elements
  const DOM = {
    $sessionLoader: null,
    $authContainer: null,
    $dashboardWrapper: null,
    $mobileHeader: null,
    $loginCard: null,
    $registerCard: null,
    $forgotCard: null,
    $logoutModal: null,
    $loginForm: null,
    $registerForm: null,
    $forgotForm: null,
    $userProfileCapsule: null,
    $userAvatarBadge: null,
    $userNameBadge: null,
    $userRoleBadge: null,
    $userEmailBadge: null
  };

  /**
   * Initialize jQuery DOM references
   */
  function initDOM() {
    DOM.$sessionLoader = $('#app-session-loader');
    DOM.$authContainer = $('#auth-container');
    DOM.$dashboardWrapper = $('#app-dashboard-wrapper');
    DOM.$mobileHeader = $('#app-mobile-header');
    DOM.$loginCard = $('#auth-card-login');
    DOM.$registerCard = $('#auth-card-register');
    DOM.$forgotCard = $('#auth-card-forgot');
    DOM.$logoutModal = $('#modal-logout-confirm');

    DOM.$loginForm = $('#form-login');
    DOM.$registerForm = $('#form-register');
    DOM.$forgotForm = $('#form-forgot');

    DOM.$userProfileCapsule = $('#user-profile-capsule');
    DOM.$userNameBadge = $('#topbar-user-name');
    DOM.$userRoleBadge = $('#topbar-user-role');
    DOM.$userEmailBadge = $('#topbar-user-email');
    DOM.$userAvatarBadge = $('#topbar-user-avatar');
  }

  function escapeHtml(text) {
    return $('<div>').text(text == null ? '' : String(text)).html();
  }

  /**
   * Display or hide error alert in a given form card
   */
  function showAlert(containerId, message, type = 'error') {
    const $alertBox = $('#' + containerId);
    if (!$alertBox.length) return;

    if (!message) {
      $alertBox.addClass('hidden').css('display', 'none').text('');
      return;
    }

    const baseCls = 'p-3.5 mb-5 rounded-lg text-xs leading-relaxed flex items-start gap-2.5 transition-all';
    if (type === 'error') {
      $alertBox
        .attr('class', baseCls + ' bg-rose-50 border border-rose-200 text-rose-800')
        .html(`
          <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
          </svg>
          <span>${escapeHtml(message)}</span>
        `);
    } else if (type === 'success') {
      $alertBox
        .attr('class', baseCls + ' bg-emerald-50 border border-emerald-200 text-emerald-800')
        .html(`
          <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <span>${escapeHtml(message)}</span>
        `);
    } else {
      $alertBox
        .attr('class', baseCls + ' bg-blue-50 border border-blue-200 text-blue-800')
        .html(`
          <svg class="w-4 h-4 text-blue-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <span>${escapeHtml(message)}</span>
        `);
    }
    $alertBox.removeClass('hidden').css('display', 'flex');
  }

  /**
   * Set button loading state
   */
  function setButtonLoading(btnId, isLoading, defaultText = 'Sign In to Aurelia') {
    const $btn = $('#' + btnId);
    if (!$btn.length) return;
    if (isLoading) {
      $btn.prop('disabled', true);
      if (!$btn.attr('data-original-html')) {
        $btn.attr('data-original-html', $btn.html());
      }
      const loadingLabel = btnId === 'btn-register-submit'
        ? 'Creating Account...'
        : (btnId === 'btn-forgot-submit' ? 'Sending...' : 'Signing In...');
      $btn.html(`
        <span class="inline-flex items-center justify-center gap-2">
          <svg class="animate-spin h-4 w-4 text-white" viewBox="0 0 24 24" fill="none">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
          </svg>
          <span>${loadingLabel}</span>
        </span>
      `).addClass('opacity-75 cursor-not-allowed');
    } else {
      $btn
        .prop('disabled', false)
        .html($btn.attr('data-original-html') || defaultText)
        .removeClass('opacity-75 cursor-not-allowed');
    }
  }

  let updateCharacterSpeechForView = null;

  /**
   * View switcher between login, register, and forgot cards
   */
  function showView(view) {
    initDOM();
    if (DOM.$authContainer.length) {
      DOM.$authContainer.removeClass('hidden').css('display', 'flex');
    }

    if (typeof window.syncAuthBrandingUI === 'function') {
      window.syncAuthBrandingUI();
    }

    if (DOM.$dashboardWrapper.length) {
      DOM.$dashboardWrapper.addClass('hidden').css('display', 'none');
    }

    const $cardFrame = $('#auth-card-frame');
    if ($cardFrame.length) {
      $cardFrame
        .removeClass('view-login view-register view-forgot')
        .addClass('view-' + view);
    }

    DOM.$loginCard.removeClass('hidden');
    DOM.$registerCard.removeClass('hidden');
    DOM.$forgotCard.removeClass('hidden');

    if (typeof updateCharacterSpeechForView === 'function') {
      updateCharacterSpeechForView(view);
    }

    showAlert('alert-login', '');
    showAlert('alert-register', '');
    showAlert('alert-forgot', '');
  }

  /**
   * Update Dashboard User Profile Displays
   */
  function syncUserProfile(user) {
    if (!user) return;
    initDOM();

    const displayName = (user.name || '').trim() || 'Aurelia Staff';
    const userRole = (user.role || '').trim() || 'Front Desk Supervisor';
    const userEmail = (user.email || '').trim();
    const userUsername = (user.username || '').trim().replace(/^@+/, '');

    DOM.$userNameBadge.text(displayName);
    DOM.$userRoleBadge.text(userRole);
    DOM.$userEmailBadge.text(
      userUsername && userEmail
        ? `@${userUsername} · ${userEmail}`
        : (userUsername ? `@${userUsername}` : (userEmail || 'Signed in'))
    );

    if (DOM.$userProfileCapsule.length) {
      const summary = [displayName, userRole, userUsername ? '@' + userUsername : '', userEmail].filter(Boolean).join(' • ');
      DOM.$userProfileCapsule
        .attr('data-instant-tooltip', `${summary} (Click for Profile)`)
        .removeAttr('title');
    }

    const $topGreeting = $('#topbar-welcome-title');
    if ($topGreeting.length) {
      const firstName = displayName.split(' ')[0] || 'Guest';
      $topGreeting.text(`Welcome back, ${firstName}!`);
    }

    const $avatarBtn = $('#topbar-user-avatar');
    const $avatarText = $('#topbar-user-avatar-text');
    const $avatarImg = $('#topbar-user-avatar-img');
    const initials = displayName
      .split(' ')
      .filter(Boolean)
      .map(p => p[0])
      .slice(0, 2)
      .join('')
      .toUpperCase() || 'AU';

    if (user.avatar && $avatarImg.length) {
      $avatarImg.attr('src', user.avatar).removeClass('hidden');
      $avatarText.addClass('hidden');
    } else {
      $avatarImg.attr('src', '').addClass('hidden');
      if ($avatarText.length) {
        $avatarText.text(initials).removeClass('hidden');
      } else {
        $avatarBtn.text(initials);
      }
    }
  }

  /**
   * Reset Topbar Profile Placeholders When Logged Out
   */
  function resetUserProfileUI() {
    initDOM();
    DOM.$userNameBadge.text('Aurelia Staff');
    DOM.$userRoleBadge.text('Staff');
    DOM.$userEmailBadge.text('staff@aureliahotel.com');
    $('#topbar-welcome-title').text('Welcome back!');
    DOM.$userProfileCapsule
      .attr('data-instant-tooltip', 'My Profile')
      .removeAttr('title');
    $('#topbar-user-avatar-img').attr('src', '').addClass('hidden');
    $('#topbar-user-avatar-text').text('AU').removeClass('hidden');
  }

  /**
   * Show Dashboard UI & Hide Auth UI
   */
  function renderAuthenticatedState(user) {
    const enrichedUser = enrichUserProfile(user);
    AuthState.isAuthenticated = true;
    AuthState.currentUser = enrichedUser;

    try {
      if (localStorage.getItem(STORAGE_KEY_USER) || !sessionStorage.getItem(STORAGE_KEY_USER)) {
        localStorage.setItem(STORAGE_KEY_USER, JSON.stringify(enrichedUser));
      }
      if (sessionStorage.getItem(STORAGE_KEY_USER)) {
        sessionStorage.setItem(STORAGE_KEY_USER, JSON.stringify(enrichedUser));
      }
    } catch (e) { }

    initDOM();

    DOM.$sessionLoader.addClass('hidden').css('display', 'none');
    DOM.$authContainer.addClass('hidden').css('display', 'none');
    DOM.$dashboardWrapper.removeClass('hidden').css('display', 'flex');
    DOM.$mobileHeader.removeClass('hidden');

    syncUserProfile(enrichedUser);
    if (typeof window.updateTopbarAvatarUI === 'function') {
      window.updateTopbarAvatarUI(enrichedUser);
    }

    const currentPath = (window.location.pathname || '').toLowerCase();
    let pageDefaultSec = null;
    if (currentPath.includes('hr-employee-list')) pageDefaultSec = 'hr-documents';
    else if (currentPath.includes('employee-list')) pageDefaultSec = 'employees';
    else if (currentPath.includes('add-employee')) pageDefaultSec = 'add-employee';
    else if (currentPath.includes('hr-document')) pageDefaultSec = 'hr-documents';
    else if (currentPath.includes('holiday')) pageDefaultSec = 'holidays';
    else if (currentPath.includes('leave-category')) pageDefaultSec = 'leave-category';
    else if (currentPath.includes('leave-assign')) pageDefaultSec = 'leave-assign';
    else if (currentPath.includes('leave-request')) pageDefaultSec = 'leave-request';
    else if (currentPath.includes('attendance-list')) pageDefaultSec = 'attendance-list';
    else if (currentPath.includes('attendance-report')) pageDefaultSec = 'attendance-report';
    else if (currentPath.includes('salary-grade')) pageDefaultSec = 'salary-grade';
    else if (currentPath.includes('manage-salary')) pageDefaultSec = 'manage-salary';
    else if (currentPath.includes('disburse-salary-update')) pageDefaultSec = 'disburse-salary-update';
    else if (currentPath.includes('pay-slip')) pageDefaultSec = 'pay-slip';
    else if (currentPath.includes('add-bill')) pageDefaultSec = 'add-bill';
    else if (currentPath.includes('billing-details')) pageDefaultSec = 'billing-details';
    else if (currentPath.includes('billing.php') || currentPath.includes('billing.html') || currentPath.endsWith('billing')) pageDefaultSec = 'billing';
    else if (currentPath.includes('order.php') || currentPath.includes('order.html') || currentPath.endsWith('order')) pageDefaultSec = 'orders';
    else if (currentPath.includes('menu.php') || currentPath.includes('menu.html') || currentPath.endsWith('menu')) pageDefaultSec = 'menu';
    else if (currentPath.includes('customer.php') || currentPath.includes('customer.html') || currentPath.endsWith('customer')) pageDefaultSec = 'customers';
    else if (currentPath.includes('analytics.php') || currentPath.includes('analytics.html') || currentPath.endsWith('analytics')) pageDefaultSec = 'analytics';
    else if (currentPath.includes('notification')) pageDefaultSec = 'notifications';
    else if (currentPath.includes('all_department')) pageDefaultSec = 'all-departments';
    else if (currentPath.includes('add_department')) pageDefaultSec = 'add-department';

    if (pageDefaultSec) {
      if (!window.location.hash || ['#login', '#register', '#forgot', '#dashboard'].includes(window.location.hash)) {
        window.location.hash = '#' + pageDefaultSec;
      }
    } else {
      if (!window.location.hash || ['#login', '#register', '#forgot'].includes(window.location.hash)) {
        window.location.hash = '#dashboard';
      }
    }

    const targetSection = pageDefaultSec ||
      ((window.location.hash && !['#login', '#register', '#forgot'].includes(window.location.hash))
        ? window.location.hash.replace('#', '')
        : 'dashboard');

    if (typeof window.switchSection === 'function') {
      window.switchSection(targetSection);
    } else if (typeof window.syncSectionWithHash === 'function') {
      window.syncSectionWithHash();
    } else {
      $('#section-dashboard').removeClass('hidden');
    }

    if (typeof window.renderSidebarBadges === 'function') {
      window.renderSidebarBadges();
    }

    if (typeof window.renderDashboard === 'function' && targetSection === 'dashboard') {
      window.renderDashboard();
    }

    syncUserProfile(enrichedUser);
    if (typeof window.updateTopbarAvatarUI === 'function') {
      window.updateTopbarAvatarUI(enrichedUser);
    }

    if (window.location.search && !window.location.search.includes('highlight=') && !window.location.search.includes('bill=')) {
      const cleanUrl = window.location.pathname + (window.location.hash || (pageDefaultSec ? '#' + pageDefaultSec : '#dashboard'));
      window.history.replaceState({}, document.title, cleanUrl);
    }
  }

  /**
   * Show Auth UI & Hide Dashboard UI
   */
  function renderUnauthenticatedState(targetView = 'login') {
    AuthState.isAuthenticated = false;
    AuthState.currentUser = null;

    initDOM();
    resetUserProfileUI();

    DOM.$sessionLoader.addClass('hidden').css('display', 'none');
    DOM.$dashboardWrapper.addClass('hidden').css('display', 'none');
    DOM.$mobileHeader.addClass('hidden');

    showView(targetView);

    if (!['#login', '#register', '#forgot'].includes(window.location.hash)) {
      try {
        window.history.replaceState(null, document.title, window.location.pathname + '#' + targetView);
      } catch (e) {
        window.location.hash = '#' + targetView;
      }
    }

    if (typeof window.syncAuthBrandingUI === 'function') {
      window.syncAuthBrandingUI();
    }
  }

  /**
   * Verify Session via API or Cached State
   */
  async function checkSession() {
    initDOM();
    DOM.$sessionLoader.removeClass('hidden').css('display', 'flex');

    if (window.location.hash === '#login') {
      renderUnauthenticatedState('login');
      return;
    }

    const token = AuthState.token;
    const cachedUserStr = localStorage.getItem(STORAGE_KEY_USER) || sessionStorage.getItem(STORAGE_KEY_USER);

    const meUrl = getAuthEndpoint('me');
    if (meUrl) {
      try {
        const headers = {};
        if (token) {
          headers.Authorization = `Bearer ${token}`;
        }

        const response = await apiRequest('GET', meUrl, null, headers, true);
        if (response.ok && response.data && response.data.authenticated && response.data.user) {
          if (response.data.token) {
            AuthState.token = response.data.token;
            try { localStorage.setItem(STORAGE_KEY_TOKEN, response.data.token); } catch (e) { }
          }
          renderAuthenticatedState(response.data.user);
          return;
        }
        if (AUTH_BACKEND.mode === 'php' && response.status === 401) {
          try {
            localStorage.removeItem(STORAGE_KEY_TOKEN);
            localStorage.removeItem(STORAGE_KEY_USER);
            sessionStorage.removeItem(STORAGE_KEY_TOKEN);
            sessionStorage.removeItem(STORAGE_KEY_USER);
          } catch (e) { }
          AuthState.token = null;
          renderUnauthenticatedState('login');
          return;
        }
      } catch (err) {
        // Server offline or connection error - continue to cached validation
      }
    }

    if (cachedUserStr) {
      try {
        const cachedUser = JSON.parse(cachedUserStr);
        renderAuthenticatedState(cachedUser);
        return;
      } catch (e) { }
    }

    renderUnauthenticatedState('login');
  }

  /**
   * Perform Login
   */
  async function handleLogin(e) {
    if (e) {
      if (typeof e.preventDefault === 'function') e.preventDefault();
      if (typeof e.stopPropagation === 'function') e.stopPropagation();
    }
    initDOM();
    showAlert('alert-login', '');

    const $emailInput = $('#login-email');
    const $passwordInput = $('#login-password');
    const $rememberMeInput = $('#login-remember');

    const email = $.trim($emailInput.val() || '');
    const password = $.trim($passwordInput.val() || '');
    const rememberMe = Boolean($rememberMeInput.prop('checked'));

    if (!email) {
      showAlert('alert-login', 'Please enter your registered email address.');
      $emailInput.trigger('focus');
      return false;
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
      showAlert('alert-login', 'Please enter a valid email address.');
      $emailInput.trigger('focus');
      return false;
    }

    if (!password) {
      showAlert('alert-login', 'Please enter your account password.');
      $passwordInput.trigger('focus');
      return false;
    }

    setButtonLoading('btn-login-submit', true);

    function loginLocally() {
      const localUsers = getLocalUsers();
      const matchedUser = localUsers.find(u =>
        u.email.toLowerCase() === email.toLowerCase() &&
        u.password === password
      );

      if (matchedUser) {
        const token = 'local-token-' + Date.now();
        const safeUser = enrichUserProfile({
          id: matchedUser.id || ('usr-' + Date.now()),
          name: matchedUser.name,
          username: matchedUser.username || '',
          email: matchedUser.email,
          role: matchedUser.role || 'Front Desk Supervisor',
          phone: matchedUser.phone || '',
          department: matchedUser.department || 'Front Office',
          empId: matchedUser.empId || 'EMP-2026-01',
          avatar: matchedUser.avatar || null
        });

        AuthState.token = token;
        if (rememberMe) {
          localStorage.setItem(STORAGE_KEY_TOKEN, token);
          localStorage.setItem(STORAGE_KEY_USER, JSON.stringify(safeUser));
          sessionStorage.removeItem(STORAGE_KEY_TOKEN);
          sessionStorage.removeItem(STORAGE_KEY_USER);
        } else {
          sessionStorage.setItem(STORAGE_KEY_TOKEN, token);
          sessionStorage.setItem(STORAGE_KEY_USER, JSON.stringify(safeUser));
          localStorage.removeItem(STORAGE_KEY_TOKEN);
          localStorage.removeItem(STORAGE_KEY_USER);
        }

        setButtonLoading('btn-login-submit', false);
        renderAuthenticatedState(safeUser);
        return false;
      }

      showAlert('alert-login', 'Invalid email address or password.');
      setButtonLoading('btn-login-submit', false);
      return false;
    }

    const loginUrl = getAuthEndpoint('login');

    // In static mode (e.g. file://, github.io), authenticate using localStorage
    if (!loginUrl) {
      return loginLocally();
    }

    try {
      const res = await apiRequest('POST', loginUrl, { email, password, rememberMe }, {}, true);

      if (res.ok) {
        const data = res.data;
        const token = data.token;
        const user = enrichUserProfile(data.user);
        AuthState.token = token;

        if (rememberMe) {
          localStorage.setItem(STORAGE_KEY_TOKEN, token);
          localStorage.setItem(STORAGE_KEY_USER, JSON.stringify(user));
          sessionStorage.removeItem(STORAGE_KEY_TOKEN);
          sessionStorage.removeItem(STORAGE_KEY_USER);
        } else {
          sessionStorage.setItem(STORAGE_KEY_TOKEN, token);
          sessionStorage.setItem(STORAGE_KEY_USER, JSON.stringify(user));
          localStorage.removeItem(STORAGE_KEY_TOKEN);
          localStorage.removeItem(STORAGE_KEY_USER);
        }

        saveLocalUser({ ...user, password });

        setButtonLoading('btn-login-submit', false);
        renderAuthenticatedState(user);
        return false;
      } else if (res.status === 404 || res.status === 405 || res.status >= 500) {
        // Backend API route not found on this host (e.g. static proxy)
        console.warn(`[Auth API] Server returned ${res.status}. Falling back to local offline credentials.`);
        return loginLocally();
      } else {
        const data = res.data || {};
        if (AUTH_BACKEND.mode !== 'php') {
          const localUsers = getLocalUsers();
          const matched = localUsers.find(u =>
            u.email && u.email.toLowerCase() === email.toLowerCase() &&
            u.password === password
          );
          if (matched) {
            console.warn('[Auth API] Server rejected credentials but valid local credentials found. Logging in locally.');
            return loginLocally();
          }
        }

        showAlert('alert-login', data.error || data.message || 'Invalid email address or password.');
        setButtonLoading('btn-login-submit', false);
        return false;
      }
    } catch (netErr) {
      console.warn('Authentication API unreachable. Using local user registry:', netErr);
      return loginLocally();
    }
  }

  /**
   * Perform Registration & Auto-Sign-In
   */
  async function handleRegister(e) {
    if (e) {
      if (typeof e.preventDefault === 'function') e.preventDefault();
      if (typeof e.stopPropagation === 'function') e.stopPropagation();
    }
    initDOM();
    showAlert('alert-register', '');

    const $nameInput = $('#reg-name');
    const $usernameInput = $('#reg-username');
    const $emailInput = $('#reg-email');
    const $passwordInput = $('#reg-password');
    const $confirmInput = $('#reg-confirm-password');
    const $termsInput = $('#reg-terms');
    const $regAdminBtn = $('#tab-reg-admin');

    const name = $.trim($nameInput.val() || '');
    const username = $.trim($usernameInput.val() || '').replace(/^@+/, '');
    const email = $.trim($emailInput.val() || '');
    const password = $.trim($passwordInput.val() || '');
    const confirmPassword = $.trim($confirmInput.val() || '');
    const termsAccepted = Boolean($termsInput.prop('checked'));
    const selectedRole = $regAdminBtn.hasClass('bg-[#14213d]')
      ? 'General Manager'
      : 'Front Desk Supervisor';

    if (!name) {
      showAlert('alert-register', 'Full Name is required.');
      $nameInput.trigger('focus');
      return false;
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!email || !emailRegex.test(email)) {
      showAlert('alert-register', 'Please enter a valid work email address.');
      $emailInput.trigger('focus');
      return false;
    }

    if (!password || password.length < 6) {
      showAlert('alert-register', 'Password must be at least 6 characters long.');
      $passwordInput.trigger('focus');
      return false;
    }

    if (password !== confirmPassword) {
      showAlert('alert-register', 'Passwords do not match. Please verify your entries.');
      $confirmInput.trigger('focus');
      return false;
    }

    if (!termsAccepted) {
      showAlert('alert-register', 'You must agree to the Aurelia Service Terms & Hospitality Guidelines to continue.');
      return false;
    }

    setButtonLoading('btn-register-submit', true, 'Create Account');

    const newUser = {
      id: 'usr-' + Date.now(),
      name,
      username,
      email,
      password,
      role: selectedRole
    };

    let savedToDatabase = false;

    const registerUrl = getAuthEndpoint('register');
    if (registerUrl) {
      try {
        const res = await apiRequest('POST', registerUrl, {
          name, username, email, password, role: newUser.role
        }, {}, false);

        const data = res.data || {};
        if (res.ok) {
          savedToDatabase = true;
          if (data.user && data.user.id) {
            newUser.id = data.user.id;
          }
        } else if (res.status === 404) {
          console.warn('[Auth Server] Backend route 404 at ' + registerUrl + ', saving to local registry.');
        } else {
          showAlert('alert-register', data.error || data.message || 'Failed to create account.');
          setButtonLoading('btn-register-submit', false, 'Create Account');
          return false;
        }
      } catch (err) {
        console.warn('[Auth Server] Backend API unreachable at ' + registerUrl + ':', err);
      }
    }

    saveLocalUser(newUser);

    let sessionToken = 'local-token-' + Date.now();
    let authenticatedUser = {
      id: newUser.id,
      name: newUser.name,
      username: newUser.username,
      email: newUser.email,
      role: newUser.role,
      department: selectedRole === 'General Manager' ? 'Executive Administration' : 'Front Office',
      empId: 'EMP-2026-' + String(Math.floor(10 + Math.random() * 89)),
      avatar: null
    };

    const autoLoginUrl = getAuthEndpoint('login');
    if (savedToDatabase && autoLoginUrl) {
      try {
        const loginRes = await apiRequest('POST', autoLoginUrl, {
          email, password, rememberMe: true
        }, {}, true);
        if (loginRes.ok && loginRes.data) {
          if (loginRes.data.token) sessionToken = loginRes.data.token;
          if (loginRes.data.user) {
            authenticatedUser = {
              ...authenticatedUser,
              ...loginRes.data.user,
              username: loginRes.data.user.username || newUser.username
            };
          }
        }
      } catch (loginErr) {
        console.warn('[Auth Server] Auto-login request fell back to local token:', loginErr);
      }
    }

    saveLocalUser({ ...newUser, ...authenticatedUser, password });

    AuthState.token = sessionToken;
    try {
      localStorage.setItem(STORAGE_KEY_TOKEN, sessionToken);
      localStorage.setItem(STORAGE_KEY_USER, JSON.stringify(authenticatedUser));
      sessionStorage.setItem(STORAGE_KEY_TOKEN, sessionToken);
      sessionStorage.setItem(STORAGE_KEY_USER, JSON.stringify(authenticatedUser));
    } catch (storageErr) { }

    setButtonLoading('btn-register-submit', false, 'Create Account');
    if (DOM.$registerForm.length && DOM.$registerForm[0]) DOM.$registerForm[0].reset();

    try {
      const evtPayload = {
        title: 'New User Account Created',
        description: `${authenticatedUser.name} (${authenticatedUser.role}) registered a new staff account.`,
        category: 'System',
        module: 'Authentication & Accounts',
        recordId: authenticatedUser.empId || authenticatedUser.id,
        actionLabel: 'View Settings',
        actionUrl: 'index.php#settings',
        important: true,
        dedupeKey: `auth-register-${authenticatedUser.email}`
      };
      if (window.AureliaNotifications && typeof window.AureliaNotifications.push === 'function') {
        window.AureliaNotifications.push(evtPayload);
      } else {
        const key = 'aurelia_notifications_v1';
        const list = JSON.parse(localStorage.getItem(key) || '[]');
        list.unshift({
          id: 'notif-' + Date.now() + '-reg',
          ...evtPayload,
          timestamp: new Date().toISOString(),
          read: false,
          critical: false
        });
        localStorage.setItem(key, JSON.stringify(list.slice(0, 200)));
      }
    } catch (notifErr) { }
    renderAuthenticatedState(authenticatedUser);
    return false;
  }

  /**
   * Handle Password Recovery
   */
  async function handleForgotPassword(e) {
    if (e) {
      if (typeof e.preventDefault === 'function') e.preventDefault();
      if (typeof e.stopPropagation === 'function') e.stopPropagation();
    }
    initDOM();
    showAlert('alert-forgot', '');

    const $emailInput = $('#forgot-email');
    const email = $.trim($emailInput.val() || '');

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!email || !emailRegex.test(email)) {
      showAlert('alert-forgot', 'Please enter a valid email address.');
      $emailInput.trigger('focus');
      return false;
    }

    setButtonLoading('btn-forgot-submit', true, 'Sending Instructions...');

    const forgotUrl = getAuthEndpoint('forgot-password');
    if (forgotUrl) {
      try {
        await apiRequest('POST', forgotUrl, { email }, {}, true);
      } catch (err) { }
    }

    setButtonLoading('btn-forgot-submit', false, 'Send Reset Instructions');
    try {
      if (window.AureliaNotifications && typeof window.AureliaNotifications.push === 'function') {
        window.AureliaNotifications.push({
          title: 'Password Recovery Requested',
          description: `Password reset instructions requested for ${email}.`,
          category: 'System',
          module: 'Authentication & Security',
          recordId: email,
          actionLabel: 'Review Settings',
          actionUrl: 'index.php#settings',
          important: true,
          critical: true,
          dedupeKey: `auth-forgot-${email}`
        });
      }
    } catch (notifErr) { }
    showAlert('alert-forgot', 'If an account exists, recovery instructions have been sent.', 'success');
    $emailInput.val('');
    return false;
  }

  /**
   * Show Logout Confirmation Dialog
   */
  function showLogoutConfirmation() {
    initDOM();
    if (DOM.$logoutModal.length) {
      DOM.$logoutModal.removeClass('hidden').css('display', 'flex');
    } else if (confirm('Are you sure you want to log out of the Aurelia POS System?')) {
      handleLogout();
    }
  }

  /**
   * Hide Logout Confirmation Dialog
   */
  function hideLogoutConfirmation() {
    initDOM();
    DOM.$logoutModal.addClass('hidden').css('display', 'none');
  }

  /**
   * Execute Logout
   */
  async function handleLogout() {
    hideLogoutConfirmation();

    const token = AuthState.token;
    const logoutUrl = getAuthEndpoint('logout');
    if (logoutUrl && token && !token.startsWith('local-token-')) {
      try {
        await apiRequest('POST', logoutUrl, null, {
          Authorization: `Bearer ${token}`
        }, true);
      } catch (e) { }
    }

    localStorage.removeItem(STORAGE_KEY_TOKEN);
    localStorage.removeItem(STORAGE_KEY_USER);
    sessionStorage.removeItem(STORAGE_KEY_TOKEN);
    sessionStorage.removeItem(STORAGE_KEY_USER);
    AuthState.token = null;

    try {
      window.history.replaceState(null, document.title, window.location.pathname + '#login');
    } catch (e) {
      window.location.hash = '#login';
    }

    if (DOM.$loginForm.length && DOM.$loginForm[0]) DOM.$loginForm[0].reset();
    renderUnauthenticatedState('login');
    showAlert('alert-login', 'You have been securely logged out.', 'info');
  }

  /**
   * 3D Concierge Character Animation & Interactive Speech Engine
   */
  function initCharacterInteraction() {
    const $authContainer = $('#auth-container');
    const $charStage = $('#auth-3d-character-stage');
    const $charFigure = $('#character-figure-container');
    const $charSprite = $('#character-sprite-wrapper');
    const $bubble = $('#character-speech-bubble');
    const $bubbleText = $('#speech-bubble-text');
    const $cardFrame = $('#auth-card-frame');

    if (!$authContainer.length || !$charStage.length || !$bubble.length || !$bubbleText.length) return;

    let revertTimer = null;
    let defaultSpeech = 'Here is your form! ✨';

    function setSpeech(text, isTemporary = false, durationMs = 3200) {
      if (revertTimer) {
        clearTimeout(revertTimer);
        revertTimer = null;
      }
      $bubbleText.text(text);
      $bubble.removeClass('speech-bubble-pop-anim');
      if ($bubble[0]) void $bubble[0].offsetWidth;
      $bubble.addClass('speech-bubble-pop-anim');

      if (isTemporary) {
        revertTimer = setTimeout(() => {
          $bubbleText.text(defaultSpeech);
          $bubble.removeClass('speech-bubble-pop-anim');
          if ($bubble[0]) void $bubble[0].offsetWidth;
          $bubble.addClass('speech-bubble-pop-anim');
        }, durationMs);
      }
    }

    updateCharacterSpeechForView = function (view) {
      if (view === 'login') defaultSpeech = 'Here is your form! ✨';
      else if (view === 'register') defaultSpeech = 'Create a new account! 🌟';
      else if (view === 'forgot') defaultSpeech = "Let's recover your password! 🔑";
      setSpeech(defaultSpeech);
    };

    $('#login-email')
      .on('focus', () => setSpeech('Enter your work email ✉️'))
      .on('blur', () => setSpeech(defaultSpeech));

    $('#login-password')
      .on('focus', () => setSpeech('Shh... keep it secure! 🔒'))
      .on('blur', () => setSpeech(defaultSpeech));

    $('#reg-name')
      .on('focus', () => setSpeech('Tell us your full name! 📝'))
      .on('blur', () => setSpeech(defaultSpeech));

    $('#reg-username')
      .on('focus', () => setSpeech('Pick a cool username! ✨'))
      .on('blur', () => setSpeech(defaultSpeech));

    $('#reg-email')
      .on('focus', () => setSpeech('Enter your account email ✉️'))
      .on('blur', () => setSpeech(defaultSpeech));

    $('#tab-login-staff').on('click', () => setSpeech('Front Desk Staff ready! 🛎️', true, 2600));
    $('#tab-login-admin').on('click', () => setSpeech('Welcome Hotel Manager! 👔', true, 2600));
    $('#tab-reg-staff').on('click', () => setSpeech('Staff profile selected! 🛎️', true, 2600));
    $('#tab-reg-admin').on('click', () => setSpeech('Manager profile selected! 👔', true, 2600));
    $('#btn-quick-demo').on('click', () => setSpeech('Demo credentials loaded! ⚡', true, 2600));

    const characterGreetings = [
      'At your service! Ready to sign in? 😊',
      'Here to help you manage Aurelia! 🛎️',
      "Ready for today's hotel shift! ✨",
      'Have a great, productive day! 🌟'
    ];
    let greetingIndex = 0;

    const $charBreathe = $('#character-breathe-container');

    function triggerCharacterGreeting() {
      const greeting = characterGreetings[greetingIndex % characterGreetings.length];
      greetingIndex++;
      setSpeech(greeting, true, 3500);

      const $bounceTarget = $charBreathe.length ? $charBreathe : $charSprite;
      if ($bounceTarget.length) {
        $bounceTarget.removeClass('character-idle-anim').addClass('character-clicked-bounce');
        setTimeout(() => {
          $bounceTarget.removeClass('character-clicked-bounce').addClass('character-idle-anim');
        }, 650);
      }
    }

    $charFigure.on('click', triggerCharacterGreeting);
    $bubble.on('click', triggerCharacterGreeting);

    let targetHeadRotY = 0, targetHeadRotX = 0;
    let currentHeadRotY = 0, currentHeadRotX = 0;
    let targetHeadX = 0, targetHeadY = 0;
    let currentHeadX = 0, currentHeadY = 0;

    let targetCardRotX = 0, targetCardRotY = 0, targetCardX = 0, targetCardY = 0;
    let currentCardRotX = 0, currentCardRotY = 0, currentCardX = 0, currentCardY = 0;

    let isTrackingMouse = false;
    let rafId = null;

    function updateEyesight() {
      currentHeadRotY += (targetHeadRotY - currentHeadRotY) * 0.14;
      currentHeadRotX += (targetHeadRotX - currentHeadRotX) * 0.14;
      currentHeadX += (targetHeadX - currentHeadX) * 0.14;
      currentHeadY += (targetHeadY - currentHeadY) * 0.14;

      currentCardRotX += (targetCardRotX - currentCardRotX) * 0.1;
      currentCardRotY += (targetCardRotY - currentCardRotY) * 0.1;
      currentCardX += (targetCardX - currentCardX) * 0.1;
      currentCardY += (targetCardY - currentCardY) * 0.1;

      if ($charSprite.length) {
        $charSprite.css('transform', `perspective(850px) rotateY(${currentHeadRotY.toFixed(2)}deg) rotateX(${currentHeadRotX.toFixed(2)}deg) translate3d(${currentHeadX.toFixed(2)}px, ${currentHeadY.toFixed(2)}px, 0)`);
      }

      if ($cardFrame.length) {
        $cardFrame.css('transform', `perspective(1000px) rotateX(${currentCardRotX.toFixed(2)}deg) rotateY(${currentCardRotY.toFixed(2)}deg) translate3d(${currentCardX.toFixed(2)}px, ${currentCardY.toFixed(2)}px, 0)`);
      }

      const isStillMoving = Math.abs(targetHeadRotY - currentHeadRotY) > 0.05 ||
        Math.abs(targetHeadRotX - currentHeadRotX) > 0.05 ||
        Math.abs(targetHeadX - currentHeadX) > 0.05;

      if (isTrackingMouse || isStillMoving) {
        rafId = requestAnimationFrame(updateEyesight);
      } else {
        rafId = null;
        if (!isTrackingMouse) {
          $charSprite.css('transform', '');
          $cardFrame.css('transform', '');
        }
      }
    }

    function ensureEyesightLoop() {
      if (!rafId) {
        rafId = requestAnimationFrame(updateEyesight);
      }
    }

    $(window).on('mousemove', (e) => {
      isTrackingMouse = true;
      if (!$charSprite.length || !$charSprite[0]) return;

      const figRect = $charSprite[0].getBoundingClientRect();
      const eyeCenterX = figRect.left + figRect.width * 0.48;
      const eyeCenterY = figRect.top + figRect.height * 0.21;

      const deltaX = e.clientX - eyeCenterX;
      const deltaY = e.clientY - eyeCenterY;

      const halfW = Math.max(300, $(window).width() * 0.5);
      const halfH = Math.max(300, $(window).height() * 0.5);

      const normX = Math.max(-1.15, Math.min(1.15, deltaX / halfW));
      const normY = Math.max(-1.15, Math.min(1.15, deltaY / halfH));

      targetHeadRotY = normX * 24;
      targetHeadRotX = -normY * 16;
      targetHeadX = normX * 8;
      targetHeadY = normY * 5;

      targetCardX = -normX * 5;
      targetCardY = -normY * 4;
      targetCardRotY = normX * 3;
      targetCardRotX = -normY * 2;

      ensureEyesightLoop();
    });

    $(document).on('mouseleave', () => {
      isTrackingMouse = false;
      targetHeadRotY = 0;
      targetHeadRotX = 0;
      targetHeadX = 0;
      targetHeadY = 0;
      targetCardX = 0;
      targetCardY = 0;
      targetCardRotY = 0;
      targetCardRotX = 0;
      ensureEyesightLoop();
    });
  }

  /**
   * Password Show/Hide Toggle
   */
  function setupPasswordToggles() {
    $('[data-toggle-password]').on('click', function (e) {
      e.preventDefault();
      const $btn = $(this);
      const targetId = $btn.attr('data-toggle-password');
      const $targetInput = $('#' + targetId);
      if (!$targetInput.length) return;

      const isPassword = $targetInput.attr('type') === 'password';
      $targetInput.attr('type', isPassword ? 'text' : 'password');

      const $eyeOpen = $btn.find('.eye-open');
      const $eyeClosed = $btn.find('.eye-closed');
      if ($eyeOpen.length && $eyeClosed.length) {
        $eyeOpen.toggleClass('hidden', isPassword);
        $eyeClosed.toggleClass('hidden', !isPassword);
      }
    });
  }

  /**
   * Interactive Moveable Orb Animation
   */
  function initMovableOrb() {
    const $visualPanel = $('#auth-visual-panel');
    const $orbWrapper = $('#movable-orb-wrapper');
    if (!$visualPanel.length || !$orbWrapper.length) return;

    let isDragging = false;
    let startX = 0, startY = 0;
    let currentX = 0, currentY = 0;

    $visualPanel
      .on('mousemove', (e) => {
        if (isDragging) return;
        const rect = $visualPanel[0].getBoundingClientRect();
        const x = e.clientX - rect.left - rect.width / 2;
        const y = e.clientY - rect.top - rect.height / 2;
        $orbWrapper.css('transform', `translate3d(${(x * 0.12).toFixed(1)}px, ${(y * 0.12).toFixed(1)}px, 0)`);
      })
      .on('mouseleave', () => {
        if (isDragging) return;
        $orbWrapper.css('transform', 'translate3d(0, 0, 0)');
      });

    $orbWrapper.on('mousedown', (e) => {
      isDragging = true;
      startX = e.clientX - currentX;
      startY = e.clientY - currentY;
      $orbWrapper.css('transition', 'none');
    });

    $(window)
      .on('mousemove', (e) => {
        if (!isDragging) return;
        currentX = e.clientX - startX;
        currentY = e.clientY - startY;
        $orbWrapper.css('transform', `translate3d(${currentX.toFixed(1)}px, ${currentY.toFixed(1)}px, 0)`);
      })
      .on('mouseup', () => {
        if (!isDragging) return;
        isDragging = false;
        $orbWrapper.css({ transition: 'transform 0.5s ease-out', transform: 'translate3d(0, 0, 0)' });
        currentX = 0;
        currentY = 0;
      });
  }

  /* ==========================================================================
     GOOGLE OAUTH 2.0 INTEGRATION (Google Identity Services - GIS)
     ========================================================================== */

  const GOOGLE_CLIENT_ID = '776665880497-c5n59hlrbdeeaif48u5p3i36qflg5m25.apps.googleusercontent.com';

  let googleTokenClient = null;

  function initGoogleOAuth() {
    if (window.google?.accounts?.oauth2 && !googleTokenClient) {
      try {
        googleTokenClient = window.google.accounts.oauth2.initTokenClient({
          client_id: GOOGLE_CLIENT_ID,
          scope: 'email profile openid',
          callback: async (tokenResponse) => {
            if (tokenResponse && tokenResponse.access_token) {
              try {
                const res = await apiRequest(
                  'GET',
                  'https://www.googleapis.com/oauth2/v3/userinfo',
                  null,
                  { Authorization: `Bearer ${tokenResponse.access_token}` },
                  false
                );
                if (!res.ok) throw new Error('UserInfo response not ok');
                handleGoogleLoginSuccess(res.data, tokenResponse.access_token);
              } catch (err) {
                console.error('[Google OAuth] Error fetching user profile:', err);
                showAlert('alert-login', 'Failed to retrieve Google profile. Please try again.');
              }
            } else if (tokenResponse && tokenResponse.error) {
              console.warn('[Google OAuth] Token error:', tokenResponse.error);
            }
          }
        });
      } catch (err) {
        console.error('[Google OAuth] Failed to initialize token client:', err);
      }
    }
  }

  function handleGoogleLoginSuccess(profile, token) {
    if (!profile || !profile.email) {
      showAlert('alert-login', 'Failed to retrieve Google account info. Please try again.');
      return;
    }

    const cleanEmail = profile.email.trim().toLowerCase();
    const cleanName = (profile.name || cleanEmail.split('@')[0] || 'Google User').trim();
    const avatar = profile.picture || null;

    const $adminRoleBtn = $('#tab-login-admin');
    const isAdminActive = $adminRoleBtn.hasClass('bg-[#14213d]') || $adminRoleBtn.hasClass('active');
    const assignedRole = isAdminActive ? 'General Manager' : 'Front Desk Supervisor';
    const assignedDept = isAdminActive ? 'Hotel Administration' : 'Front Office';

    const localUsers = getLocalUsers();
    const existing = localUsers.find(u => u.email && u.email.toLowerCase() === cleanEmail);

    let userObj;
    if (existing) {
      userObj = {
        ...existing,
        name: existing.name || cleanName,
        avatar: existing.avatar || avatar,
        authProvider: 'google'
      };
    } else {
      userObj = {
        id: 'usr-g-' + Date.now().toString(36),
        name: cleanName,
        email: cleanEmail,
        password: 'google_oauth_session',
        role: assignedRole,
        department: assignedDept,
        empId: 'EMP-G-' + Math.floor(1000 + Math.random() * 9000),
        avatar: avatar,
        authProvider: 'google'
      };
      saveLocalUser(userObj);
    }

    const sessionToken = token || ('g_oauth_' + btoa(cleanEmail) + '_' + Date.now());
    AuthState.token = sessionToken;

    try {
      localStorage.setItem(STORAGE_KEY_TOKEN, sessionToken);
      localStorage.setItem(STORAGE_KEY_USER, JSON.stringify(userObj));
    } catch (e) { }

    if (typeof window.showToast === 'function') {
      window.showToast(`Signed in as ${cleanName} with Google`, 'success');
    }

    renderAuthenticatedState(userObj);
  }

  function triggerGoogleLogin() {
    if (!window.google?.accounts?.oauth2) {
      showAlert('alert-login', 'Connecting to Google Services... Please try again in a moment.');
      return;
    }

    if (!googleTokenClient) {
      initGoogleOAuth();
    }

    if (googleTokenClient) {
      googleTokenClient.requestAccessToken({ prompt: 'select_account' });
    }
  }

  /**
   * Bind event listeners using jQuery
   */
  function bindEvents() {
    initDOM();

    initCharacterInteraction();
    initMovableOrb();

    DOM.$loginForm.on('submit', handleLogin);
    DOM.$registerForm.on('submit', handleRegister);
    DOM.$forgotForm.on('submit', handleForgotPassword);

    $('#btn-login-submit').on('click', (e) => {
      e.preventDefault();
      handleLogin(e);
    });
    $('#btn-register-submit').on('click', (e) => {
      e.preventDefault();
      handleRegister(e);
    });
    $('#btn-forgot-submit').on('click', (e) => {
      e.preventDefault();
      handleForgotPassword(e);
    });

    const $staffRoleBtn = $('#tab-login-staff');
    const $adminRoleBtn = $('#tab-login-admin');
    const $emailField = $('#login-email');
    const $passField = $('#login-password');

    function setActiveRoleTab($activeBtn, $inactiveBtn) {
      if (!$activeBtn.length || !$inactiveBtn.length) return;
      $activeBtn.attr('class', 'role-tab flex-1 py-1.5 px-2.5 rounded-lg text-xs font-semibold flex items-center justify-center gap-1.5 transition-all bg-[#14213d] text-white shadow-sm shadow-[#14213d]/30');
      $inactiveBtn.attr('class', 'role-tab flex-1 py-1.5 px-2.5 rounded-lg text-xs font-semibold flex items-center justify-center gap-1.5 transition-all text-slate-600 hover:text-slate-900');
    }

    $staffRoleBtn.on('click', () => {
      setActiveRoleTab($staffRoleBtn, $adminRoleBtn);
      $emailField.val('adalinea@gmail.com');
      $passField.val('password123');
    });

    $adminRoleBtn.on('click', () => {
      setActiveRoleTab($adminRoleBtn, $staffRoleBtn);
      $emailField.val('admin@aureliahotel.com');
      $passField.val('admin123');
    });

    const $regStaffBtn = $('#tab-reg-staff');
    const $regAdminBtn = $('#tab-reg-admin');
    $regStaffBtn.on('click', () => setActiveRoleTab($regStaffBtn, $regAdminBtn));
    $regAdminBtn.on('click', () => setActiveRoleTab($regAdminBtn, $regStaffBtn));

    $('#btn-quick-demo').on('click', (e) => {
      e.preventDefault();
      $emailField.val('adalinea@gmail.com');
      $passField.val('password123');
      handleLogin(e);
    });

    $('#btn-social-google, #btn-reg-social-google').on('click', (e) => {
      e.preventDefault();
      triggerGoogleLogin();
    });

    $('#btn-goto-register, #btn-side-register').on('click', (e) => {
      e.preventDefault();
      showView('register');
    });
    $('#btn-goto-login, #btn-side-login, #btn-forgot-back-login').on('click', (e) => {
      e.preventDefault();
      showView('login');
    });
    $('#btn-goto-forgot').on('click', (e) => {
      e.preventDefault();
      showView('forgot');
    });

    $('#btn-confirm-logout').on('click', handleLogout);
    $('#btn-cancel-logout, #modal-logout-backdrop').on('click', hideLogoutConfirmation);

    DOM.$userProfileCapsule.on('click', (e) => {
      if (typeof window.openUserProfileModal === 'function') {
        return;
      }
      e.stopPropagation();
      showLogoutConfirmation();
    });

    $('#btn-sidebar-logout, #btn-mobile-logout').on('click', (e) => {
      e.preventDefault();
      showLogoutConfirmation();
    });

    $(window).on('hashchange', () => {
      if (!AuthState.isAuthenticated) {
        if (['#login', '#register', '#forgot'].includes(window.location.hash)) {
          showView(window.location.hash.replace('#', ''));
        } else {
          try {
            window.history.replaceState(null, document.title, window.location.pathname + '#login');
          } catch (e) {
            window.location.hash = '#login';
          }
          renderUnauthenticatedState('login');
        }
      }
    });

    setupPasswordToggles();
  }

  // Export to global window object
  window.Auth = {
    state: AuthState,
    checkSession,
    showView,
    login: handleLogin,
    register: handleRegister,
    forgotPassword: handleForgotPassword,
    logout: handleLogout,
    showLogoutConfirmation,
    hideLogoutConfirmation,
    syncUserProfile,
    triggerGoogleLogin,
    initGoogleOAuth,
    isAuthenticated: () => AuthState.isAuthenticated
  };

  getLocalUsers();
  syncLocalUsersToDatabase();

  $(function () {
    initDOM();
    bindEvents();
    checkSession();
    syncLocalUsersToDatabase();
    initGoogleOAuth();
  });

  $(window).on('load', () => {
    initGoogleOAuth();
  });

})(jQuery);
