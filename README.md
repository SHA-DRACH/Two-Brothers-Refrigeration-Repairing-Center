# Air Conditioner Repair and Maintenance Management System (ACRMS)

**Case study:** Two Brothers Refrigeration Repairing Center, Liberia
**Type:** Web-based management information system
**Stack:** PHP 8 · MySQL/MariaDB · HTML · CSS · JavaScript · AJAX · jQuery · Bootstrap 5 · AOS · XAMPP

---

## 1. Installation

1. Start **Apache** and **MySQL** from the XAMPP control panel.
2. Place this folder in `C:\xampp\htdocs\` (it is already there if you are reading this from the project directory).
3. Open the installer in a browser:

```bash
start "" "http://localhost/AC%20repairing%20system/install.php"
```

4. Press **Install the database**. The `acrms` database, all seventeen tables and the seed data are created.

   **Upgrading an earlier installation?** Import `database/upgrade-v2.sql` (documents, home-page media), `database/upgrade-v3.sql` (past contracts), `database/upgrade-v4.sql` and `database/upgrade-v5.sql` (profile pictures for every role, site settings) through phpMyAdmin. Existing data is untouched.

   **Demonstration data (optional):** `database/sample-test-data.sql` adds clearly-labelled fictitious customers and requests in every status. Use it only on a test database.
5. **Delete `install.php`** once installation has completed.
6. Open the system:

```bash
start "" "http://localhost/AC%20repairing%20system/"
```

As an alternative to step 3–4 you may import `database/acrms.sql` through phpMyAdmin; the result is identical.

If your MySQL root account has a password, set it in `config/config.php` (`DB_PASS`).

---

## 2. Default accounts

| Role | Sign-in | Password |
|---|---|---|
| Administrator | `admin@acrms.lr` (or username `admin`) | `Admin@123` |
| Technician | `j.kollie@acrms.lr` | `Tech@123` |
| Technician | `m.gbah@acrms.lr` | `Tech@123` |
| Technician | `s.toe@acrms.lr` | `Tech@123` |
| Customer | `customer@example.com` | `User@123` |

The security answer on every seeded account (used for password recovery) is **`monrovia`**.

> Change every password after the first sign-in. These credentials are printed on the sign-in page only while `APP_DEBUG` is `true` in `config/config.php`; set it to `false` before any real deployment.

---

## 3. What each role can do

**Administrator** — dashboard with totals by status; manage AC brands and service types; add, edit, enable/disable and delete technicians; view and filter all service requests; assign requests to technicians against a visible workload count; change request status; review completed services with technician, customer, repair details and charges; manage registered customers; edit the About Us and Contact Us pages; read enquiries; manage partner stores; live search; date-range reports (requests, completed services, technician activity, service charges); profile, password change, password recovery, sign-out.

**Technician** — dashboard with assigned, in-progress and completed counts; view assigned jobs with full customer, location and fault detail; mark work as started; record work performed, parts used, service charge and recommendations; complete a service; view completed services; personal date-range report with breakdown by service type; search own jobs; profile, password change, password recovery, sign-out.

**Customer** — self-registration; dashboard with totals by status; submit a service request (brand, service type, model, location, contact, fault description, preferred date and time); track status through the request life cycle; view the assigned technician; view the repair record and charge once complete; cancel a request that has not yet been started; full request history with filters; profile, password change, password recovery, sign-out.

**Public (no account)** — modern animated home page (AOS) with a full-screen hero slideshow of uploaded images, a one-minute welcome video, services, process, photo gallery with an image viewer, past-contracts showcase, brand band and partner directory; About Us; Contact Us with an enquiry form; Past Contracts page with a photo viewer per contract; and request tracking by service number (progress only; customer details stay private).

**Documents (all roles)** — every role has a Documents dashboard with a drag-and-drop upload panel, and every request screen has a *Documents for this request* panel. Customers upload warranty cards, receipts and fault photos; technicians upload service reports and photos (optionally *staff only*); administrators see every file and can share general files with one customer or technician. Files are checked for size, extension **and real content type**, stored under random names, and private documents are served only through `documents/download.php` after a permission check.

**Website media (administrator)** — *Home Page Media* manages hero images, gallery photos and the welcome video (a built-in 1-minute video ships in `assets/media/`). *Past Contracts* records completed contracts with multiple photos. *Site Settings* changes the logo, browser icon, site name, tagline, brand colour (re-colours every page), home-page headline and introduction, footer text and social-media links.

**Profile pictures (all roles)** — every user can upload, change or remove a profile picture on My Profile; it appears in the sidebar and top bar, technicians' photos also appear on the admin dashboard and on the customer's request.

---

## 4. Service request life cycle

```
  New/Pending ──assign──> Assigned ──start──> In Progress ──complete──> Completed
       │                     │
       └────── cancel ───────┴──> Cancelled
```

Status codes are stored as integers `0`–`4` and defined in `config/config.php`.

---

## 5. Project structure

```
AC repairing system/
├── index.php  about.php  contact.php  track.php    Public pages
├── install.php                                     One-step installer (delete after use)
├── config/
│   ├── config.php                                  Settings, constants, session setup
│   └── database.php                                PDO connection + query helpers
├── includes/
│   ├── functions.php                               Escaping, validation, CSRF, auth, helpers
│   ├── public-header.php  public-footer.php        Public layout
│   ├── panel-header.php   panel-footer.php         Authenticated layout + role sidebar
│   ├── _sidebar-menu.php                           Sidebar link list
│   ├── _profile.php       _change-password.php     Screens shared by all three roles
│   ├── page-header.php                             Image banner for public inner pages
├── auth/
│   ├── login.php  register.php  logout.php  forgot-password.php
├── admin/          15 pages    (dashboard, requests, assignment, masters, reports, …)
├── technician/      7 pages    (dashboard, assigned, service update, completed, reports, …)
├── customer/        6 pages    (dashboard, new request, requests, request view, …)
├── ajax/
│   ├── dashboard-stats.php  check-email.php  search-requests.php
├── assets/css/style.css   assets/js/app.js   assets/img/*.svg  (original artwork)
│   └── vendor/            Bootstrap, Bootstrap Icons, jQuery (self-hosted — no internet needed)
├── database/acrms.sql                              Schema + seed data
└── docs/                                           Academic project report
```

---

## 6. Database

Seventeen InnoDB tables with enforced referential integrity:

`tbladmin`, `tbltechnician`, `tblusers`, `tblbrands`, `tblservicetype`, `tblrequest`,
`tblassignment`, `tblservicerecord`, `tblpages`, `tblenquiry`, `tblactivitylog`, `tblpartners`,
`tbldocuments`, `tblmedia`, `tblcontracts`, `tblcontractimages`, `tblsettings`

Full field-by-field documentation is in `docs/Chapter-Four-System-Analysis-and-Design.md`, section 4.7.

---

## 7. Security measures implemented

- Passwords and security answers stored with `password_hash()` (bcrypt); verified with `password_verify()`; rehashed automatically when PHP's default cost changes.
- Every database query uses PDO prepared statements with bound parameters — no user value is ever concatenated into SQL.
- All output escaped with `htmlspecialchars()` via the `e()` helper.
- CSRF token required on every state-changing POST; verified with `hash_equals()`.
- Session id regenerated on sign-in; `HttpOnly` and `SameSite=Lax` cookie flags; complete session destruction on sign-out.
- Role-based access control on every protected page (`requireRole()`); a technician can open only jobs assigned to that technician, and a customer only their own requests.
- Server-side validation on every input, independent of the client-side checks.
- Identical error message for unknown e-mail and wrong password, so the sign-in form cannot be used to enumerate accounts.
- Uploads validated by size, extension and detected MIME type; random stored names; private folder denied by `.htaccess`; no script execution in the public media folder.
- CSRF failures answered with HTTP 403.
- Audit trail of sign-ins, failed sign-ins, assignments, status changes and password events in `tblactivitylog`.

---

## 8. Not included (documented as future work)

Online payment · native mobile application · SMS and e-mail notification · spare-parts inventory · automated preventive-maintenance scheduling · GPS technician tracking · predictive maintenance analytics.

---

## 9. Academic report

The full project report is in `docs/`:

| File | Contents |
|---|---|
| `00-Front-Matter.md` | Title page, declaration, certification, abstract, contents, lists |
| `Chapter-One-Introduction.md` | Background, problem statement, objectives, research questions, significance, scope, definitions |
| `Chapter-Two-Literature-Review.md` | Theoretical and conceptual review, related studies, existing systems, research gap |
| `Chapter-Three-Existing-System-Analysis.md` | Organisation, existing manual system, problem analysis, proposed solutions |
| `Chapter-Four-System-Design-and-Implementation.md` | Requirements, design, DFDs, use case, ERD, database, architecture, UI, security, implementation |
| `Chapter-Five-Testing-Results-and-Conclusion.md` | Testing, test cases, results, discussion, conclusion, recommendations, future work |
| `References.md` | Consolidated APA 7th edition reference list |
| `Paul Y. Yeawolee - Final Thesis (Chapters 1-5).docx` | The complete thesis as a Word document (built from the files above) |
| `figures/`, `build/` | Figures used in the thesis, and the scripts that render them and build the .docx |

---

## 10. Styling looks wrong?

Two causes, both already mitigated:

- **Stale browser cache.** `style.css` and `app.js` are linked with a `?v=<file modification time>` stamp, so editing a file automatically changes its URL and the browser re-fetches it. If you ever still see old styling, hard-reload with **Ctrl+F5**.
- **No internet.** Bootstrap, Bootstrap Icons and jQuery are **self-hosted** in `assets/vendor/`. The site is not dependent on any CDN and renders identically offline.

---

## 11. Automated tests

```bash
node tests/regression-test.mjs
```

Runs 97 end-to-end checks through HTTP (workflow, access control, report accuracy, uploads, media, contracts, profile pictures, site settings, passwords). It creates test records, so run it against a test database. Requires Node.js 20+.

## 12. Browser support

Tested in Google Chrome, Mozilla Firefox, Microsoft Edge and Opera. The interface is responsive and usable on mobile browsers.
