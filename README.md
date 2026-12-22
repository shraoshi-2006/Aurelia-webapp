<div align="center">

<img src="assets/img/aurelia-mark.svg" alt="Aurelia Logo Mark" width="88" height="88" />

# Aurelia — Hotel & Restaurant Billing & Operations System

**Full-stack hospitality POS billing, kitchen order tracking, revenue analytics, dynamic white-label branding, and HR & payroll management backed by PHP, PDO, and MySQL / MariaDB.**

[![Live App](https://img.shields.io/badge/Live%20App-bookaurelia.gt.tc-FCA311?style=for-the-badge)](https://bookaurelia.gt.tc/)
[![GitHub Repo](https://img.shields.io/badge/GitHub-Aurelia--webapp-14213D?style=for-the-badge&logo=github&logoColor=FFFFFF)](https://github.com/shraoshi-2006/Aurelia-webapp)
[![License: ISC](https://img.shields.io/badge/License-ISC-0284C7?style=for-the-badge)](./assets/json/package.json)

<br />

![PHP](https://img.shields.io/badge/PHP_8+-777BB4?style=flat-square&logo=php&logoColor=white)
![MariaDB / MySQL](https://img.shields.io/badge/MySQL_%2F_MariaDB-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=flat-square&logo=tailwind-css&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript_ES6+-F7DF1E?style=flat-square&logo=javascript&logoColor=black)
![jQuery](https://img.shields.io/badge/jQuery_3.7.1-0769AD?style=flat-square&logo=jquery&logoColor=white)
![Chart.js](https://img.shields.io/badge/Chart.js_4.4.4-FF6384?style=flat-square&logo=chartdotjs&logoColor=white)
![jsPDF](https://img.shields.io/badge/jsPDF_%2B_AutoTable-14213D?style=flat-square)
![Google Identity](https://img.shields.io/badge/Google_OAuth_2.0-4285F4?style=flat-square&logo=google&logoColor=white)

</div>

---

## Table of Contents

- [Project Overview](#project-overview)
- [Key Features](#key-features)
- [Technology Stack](#technology-stack)
- [Project Structure](#project-structure)
- [Local Setup & Database Configuration](#local-setup--database-configuration)
- [Deployment](#deployment)
- [Security & Data Handling](#security--data-handling)
- [Planned Roadmap](#planned-roadmap)
- [Authors & License](#authors--license)

---

## Project Overview

**Aurelia** is a responsive PHP + MySQL hospitality management platform built for boutique hotels, resorts, and multi-outlet restaurants. It unifies front-desk folio billing, kitchen POS order management, menu curation, customer records, real-time financial analytics, white-label property branding, and end-to-end HR & payroll workflows in a single cohesive interface.

### Intended Users
- **Front Desk & Cashiers:** Create itemized GST invoices, convert active dining/room orders directly to bills, apply percentage or flat discounts, record UPI/Card/Cash settlements, and print invoices or 80mm thermal PDF receipts.
- **Kitchen & Service Staff:** Track live table and room-service order tickets across statuses and manage dietary-classified menu offerings.
- **HR & Department Managers:** Maintain separate employee (`EMP-2026-XX`) and HR team (`HR-2026-XX`) rosters, issue HR document templates (including direct PDF/DOCX uploads), track attendance, manage leave quotas/approvals, and run salary disbursements & PDF payslips.
- **Administrators & General Managers:** Monitor revenue KPIs, cash flow charts, top-selling menu items, active session devices, and live property branding.

---

## Key Features

### 1. Billing, POS & Thermal Receipts
- **Integrated & Standalone Billing:** Create and edit invoices from both the dashboard (`index.php`) and dedicated views ([add-bill.php](billing-management/add-bill.php), [billing-details.php](billing-management/billing-details.php)) via [billing.php](assets/api/billing.php).
- **Order-to-Bill Conversion:** Convert completed/active POS orders (`ORD-XXXX`) straight into billing drafts while preserving guest details, room/table info, and exact INR item pricing.
- **Dynamic GST & Discount Engine:** Configurable GST rate synced dynamically across Dashboard KPIs, Billing modals, Add Bill summary, and Analytics (with automatic **CGST + SGST** split and flat/percentage discount calculation).
- **Print Invoices & 80mm Thermal PDF Receipts:** Print-ready tax invoice sheets plus downloadable Pine Labs–style 80mm thermal receipts generated via `html2canvas` and `jsPDF` (with direct vector fallback).

### 2. Dashboard & Financial Analytics
- **Executive KPIs & Drill-Down Modals:** Total Billings & Invoices modal (`#modal-total-billings`) with search, payment-method filtering, sorting, CSV export, and responsive mobile table scrolling.
- **Interactive Charts:** Powered by **Chart.js** for income vs. expense cash flow comparisons and category budget/sales breakdowns.
- **Revenue Analytics ([analytics.php](analytics.php) & [analytics(api).php](assets/api/analytics(api).php)):** Quick presets (**Today**, **7 Days**, **This Month**, **This Year**, **All Time**), custom date-range filtering, tax/discount totals, and **Top 5 Popular Menu Items**.

### 3. POS Orders, Menu & Customer Directory
- **Order Queue ([order.php](order.php) & [ord.php](assets/api/ord.php)):** Relational `orders` + `order_items` persistence, inline status updates, order ticket detail modal, and one-click invoice conversion.
- **Menu & Category Management ([menu.php](menu.php) & [menu(api).php](assets/api/menu(api).php)):** Full dish CRUD, category creation/filtering, **Veg / Non-Veg** switches, availability toggles, and badge tagging.
- **Customer Directory ([customer.php](customer.php) & [customer(api).php](assets/api/customer(api).php)):** Searchable guest registry tracking phone, email, address, visit counts, and lifetime spend.
- **Universal Bulk Actions:** Multi-row selection checkboxes, Select All, live selection counters, and bulk deletion wired to backend APIs across list views.

### 4. Authentication, Sessions & Device Tracking
- **Session-Backed Auth ([auth.php](assets/api/auth.php) & [auth.js](assets/js/auth.js)):** Login, registration, forgot-password flow, `#login` route guarding, and sliding auth portal UI.
- **Google OAuth 2.0 Sign-In:** Integrated with **Google Identity Services (GIS)** (`email profile openid`), persisting Google user records and profile avatars into MySQL `users.avatar`.
- **Active Device Sessions:** Tracks user sessions (`sessions` table) with device name/type, IP address, and `last_seen_at` activity timestamps (`DEV08` etc.).
- **Profile Management:** Editable user profile modal supporting custom photo/avatar upload, contact details, role, and synchronized mobile drawer profile card.

### 5. Dynamic White-Label Settings & Notifications
- **White-Label Branding ([settings.php](assets/api/settings.php)):** Inline brand/hotel name editing, dynamic circular SVG mark and browser favicon generation, or custom uploaded logo resizing via HTML5 Canvas.
- **Theme Customization:** Persistent **Sidebar Theme Color** and **Card Border Color** controls with early startup styling to avoid flash of unstyled content.
- **Hotel & Tax Settings:** Configure property name, GSTIN, default GST rate, and POS metadata persisted in `app_settings`.
- **Notifications Engine ([notifications.php](assets/api/notifications.php)):** Live event notifications across orders, billing, HR actions, and system updates.

### 6. Human Resources & Department Operations
- **Departments ([add_department.php](department/add_department.php), [all_department.php](department/all_department.php), [departments.php](assets/api/departments.php)):** Create, list, search, and delete operational hotel wings with staff quotas, shift schedules, and auto-seeded baseline divisions.
- **Staff & HR Team Separation:** Distinct employee records (`EMP-2026-XX` in [employee-list.php](human-resources/employee-list.php) / [add-employee.php](human-resources/add-employee.php)) and dedicated HR roster (`HR-2026-XX` in [hr-employee-list.php](human-resources/hr-employee-list.php)).
- **HR Document Templates ([hr-document-template.php](human-resources/hr-document-template.php) & [hr-document.php](assets/api/hr-document.php)):** Create letter/contract templates and upload PDF/DOCX template files directly.
- **Attendance Tracking ([attendance-list.php](human-resources/attendance-list.php), [attendance-report.php](human-resources/attendance-report.php), [attendance.php](assets/api/attendance.php)):** Combined or filtered views (**Employees Only** / **HR Team Only**) with daily punch logs and monthly attendance reporting.
- **Leave, Holidays & Payroll:** Leave categories ([leave-category.php](human-resources/leave-category.php)), quotas ([leave-assign.php](human-resources/leave-assign.php)), approval queue ([leave-request.php](human-resources/leave-request.php)), holiday calendar with PDF export ([holiday-list.php](human-resources/holiday-list.php)), salary grades ([salary-grade.php](human-resources/salary-grade.php)), salary structures ([manage-salary.php](human-resources/manage-salary.php)), batch disbursement ([disburse-salary-update.php](human-resources/disburse-salary-update.php)), and PDF payslips ([pay-slip.php](human-resources/pay-slip.php)).

---

## Technology Stack

| Layer | Technologies Used | Purpose |
| :--- | :--- | :--- |
| **Backend & APIs** | PHP 8+ (`strict_types`), PDO (`ATTR_EMULATE_PREPARES => false`) | REST JSON endpoints under `assets/api/*.php` and shared templates |
| **Database** | MySQL / MariaDB (`utf8mb4`) | Relational persistence across billing, orders, menu, customers, auth, and HR |
| **UI & Styling** | Tailwind CSS (CDN), Custom CSS Variables, Google Fonts (`Cormorant Garamond`, `Plus Jakarta Sans`, `Inter`) | Responsive glassmorphic layout, dark/navy/amber accents, print styles |
| **Client Engine** | Vanilla JavaScript (ES6+), jQuery `3.7.1` | State sync, API integration, GST billing engine, bulk actions, modal workflows |
| **Charts & Exports** | Chart.js `4.4.4`, jsPDF `2.5.1`, jspdf-autotable `3.8.2`, html2canvas `1.4.1` | Financial charts, 80mm thermal PDF receipts, payslips, and reports |
| **Alerts & Auth** | SweetAlert2 (`assets/js/sweetalert2.all.min.js`), Google Identity Services (OAuth 2.0) | Non-blocking feedback dialogs and Google Sign-In |
| **Hosting & CI/CD** | Apache (`.htaccess`), InfinityFree, GitHub Actions (`SamKirkland/FTP-Deploy-Action@v4.3.5`) | Production security headers, cache revalidation, and automated FTP deploy |

---

## Project Structure

```text
Aurelia-webapp/
├── .github/workflows/deploy.yml        # Automated FTP deploy workflow to InfinityFree htdocs
├── .htaccess                           # Apache hardening, dotfiles/sensitive file block & cache rules
├── .gitignore                          # Excludes config/db.local.php, SQLite artifacts, etc.
├── assets/
│   ├── api/                            # PHP PDO REST endpoints
│   │   ├── analytics(api).php
│   │   ├── attendance.php
│   │   ├── auth.php
│   │   ├── billing.php
│   │   ├── customer(api).php
│   │   ├── departments.php
│   │   ├── holidays.php
│   │   ├── hr-document.php
│   │   ├── hr.php
│   │   ├── leave.php
│   │   ├── menu(api).php
│   │   ├── notifications.php
│   │   ├── ord.php
│   │   ├── payroll.php
│   │   └── settings.php
│   ├── footer/footer.php               # Shared KPI/profile/action modals & cache-busted JS scripts
│   ├── header/
│   │   ├── header.php                  # Shared head, styles, auth screen, topbar & mobile drawer
│   │   └── notification.php
│   ├── img/                            # Brand emblems, auth background, and staff avatars
│   ├── js/
│   │   ├── auth.js                     # Client auth controller, GIS Google Sign-In & session sync
│   │   ├── html2canvas.min.js          # Bundled DOM-to-canvas receipt renderer
│   │   ├── main.js                     # Core POS, GST billing, charts, PDF, modals & UI engine
│   │   ├── server.js                   # Optional local Node.js + node:sqlite auth dev server
│   │   └── sweetalert2.all.min.js      # Bundled SweetAlert2 modal library
│   ├── json/package.json               # Project metadata & Node dev scripts
│   └── sidebar/sidebar.php             # Shared responsive navigation & live module counters
├── billing-management/
│   ├── add-bill.php                    # New bill / Order-to-Bill POS page
│   └── billing-details.php             # Invoice ledger & receipt viewer
├── config/
│   ├── .htaccess                       # Blocks direct HTTP access to config directory
│   ├── db.local.example.php            # Template for private MySQL credentials
│   └── db.php                          # Shared PDO connection, auth/rate-limit helpers & headers
├── database/
│   ├── .htaccess                       # Blocks direct HTTP access to database SQL files
│   └── migrate_to_int_pk.sql           # INT UNSIGNED AUTO_INCREMENT & FK normalization script
├── department/
│   ├── add_department.php              # Department creation form
│   └── all_department.php              # Department directory & summary cards
├── human-resources/
│   ├── add-employee.php                # Staff onboarding form
│   ├── attendance-list.php             # Daily punch logs (Employees & HR Team)
│   ├── attendance-report.php           # Monthly attendance report
│   ├── disburse-salary-update.php      # Salary batch disbursement & PDF export
│   ├── employee-list.php               # Employee roster (`EMP-2026-XX`)
│   ├── holiday-list.php                # Holiday calendar & PDF/print export
│   ├── hr-document-template.php        # HR templates & PDF/DOCX uploads
│   ├── hr-employee-list.php            # HR team directory (`HR-2026-XX`)
│   ├── leave-assign.php                # Leave quota management
│   ├── leave-category.php              # Leave types & categories
│   ├── leave-request.php               # Leave approval queue
│   ├── manage-salary.php               # Employee salary & bank details
│   ├── pay-slip.php                    # Interactive payslip & PDF export
│   └── salary-grade.php                # Compensation grade bands
├── analytics.php                       # Standalone revenue & menu analytics page
├── customer.php                        # Customer directory page
├── index.php                           # Main dashboard, POS quick view & Settings hub
├── menu.php                            # Menu & category management page
├── order.php                           # Active kitchen & POS order queue page
└── README.md                           # Project documentation
```

---

## Local Setup & Database Configuration

### 1. Clone the Repository
```bash
git clone https://github.com/shraoshi-2006/Aurelia-webapp.git
cd Aurelia-webapp
```

### 2. Configure MySQL / MariaDB Credentials
Create your private local config file from the provided template (`config/db.local.php` is gitignored):

```bash
cp config/db.local.example.php config/db.local.php
```

Update `config/db.local.php` with your MySQL host, database name, username, and password (or provide `AURELIA_DB_HOST`, `AURELIA_DB_PORT`, `AURELIA_DB_NAME`, `AURELIA_DB_USER`, and `AURELIA_DB_PASS` environment variables).

### 3. Run Locally with PHP Built-in Server
Ensure PHP 8+ with `pdo_mysql` is installed, then run from the repository root:

```bash
php -S localhost:8000
```

Open `http://localhost:8000` in your browser.

---

## Deployment

### InfinityFree / Apache Hosting
- Designed for Apache + PHP 8+ + MySQL/MariaDB hosting ([bookaurelia.gt.tc](https://bookaurelia.gt.tc/)).
- [.htaccess](.htaccess) blocks direct access to `.sql`, `.db`, `.log`, `.md`, `.env`, `db.local.php`, and dotfiles, sets baseline security headers (`X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`), redirects legacy `.html` paths to `.php`, and prevents stale caching on `.php`/`.js`/`.css` assets.
- When deploying updates manually via web file managers, upload/unzip as a deployment archive (`Upload & Unzip`) rather than overwriting large individual `.js`/`.php` files directly to avoid zero-byte upload truncation, while keeping your server-side `config/db.local.php` intact.

### GitHub Actions FTP Deployment
[.github/workflows/deploy.yml](.github/workflows/deploy.yml) deploys pushes on `main` to InfinityFree `htdocs/` via `SamKirkland/FTP-Deploy-Action@v4.3.5` (excluding `.git*`, `.github*`, `*.md`, `*.zip`, and `.DS_Store`).

---

## Security & Data Handling

- **Credential Isolation:** Database credentials live exclusively in gitignored `config/db.local.php` or environment variables; `.htaccess` blocks direct web access to `config/`, `database/`, `.sql`, and `.db` files.
- **Prepared SQL Statements:** All backend APIs under `assets/api/` use PDO with `ATTR_EMULATE_PREPARES => false` and parameterized queries.
- **Authentication & Rate Limiting:** [config/db.php](config/db.php) and [assets/api/auth.php](assets/api/auth.php) enforce DB-backed login rate limiting (`auth_rate_limits`), per-user salted password hashing, session token expiry, and HTTP security headers.
- **Google Identity Services:** Google Sign-In uses Google OAuth 2.0 (`https://accounts.google.com/gsi/client`); configure authorized JavaScript origins in Google Cloud Console for your domain.

---

## Planned Roadmap

- Complete standalone `database/schema.sql` initialization script covering all core and HR tables with unified `utf8mb4_unicode_ci` collation and audit columns (`created_by`, `updated_by`, `deleted_by`, `deleted_at`).
- Outbound transactional SMTP/email delivery for guest digital invoices, leave notifications, and password resets.
- Automated Playwright end-to-end tests and PHP/ESLint CI checks on pull requests.
- Granular server-side role-based access enforcement (RBAC) across cashier vs. manager/HR endpoints.
- Direct ESC/POS thermal receipt printer streaming alongside 80mm PDF downloads.

---

## Authors & License

- **Developers:** **Shraoshi Basak** ([@shraoshi-2006](https://github.com/shraoshi-2006)) & **Piyush Barua** ([@piyushbaruadebug](https://github.com/piyushbaruadebug))
- **Repository:** [https://github.com/shraoshi-2006/Aurelia-webapp](https://github.com/shraoshi-2006/Aurelia-webapp)
- **Live App:** [https://bookaurelia.gt.tc/](https://bookaurelia.gt.tc/)
- **License:** ISC
