# CHAPTER FIVE

# SYSTEM IMPLEMENTATION, TESTING AND RESULTS

## 5.1 Introduction

Chapter Four presented the design of the Air Conditioner Repair and Maintenance Management System. This chapter shows that design realised. It describes the environment in which the system was built and the way the code is organised, presents the implemented screens, reports the testing carried out, and discusses the results against the objectives, research questions, identified problems and reviewed literature.

Section 5.2 describes the implementation. Section 5.3 presents the interfaces of the working system with screenshots. Section 5.4 reports the testing at four levels and the defects found and corrected, Section 5.5 lists the system test cases, Section 5.6 states the results, Section 5.7 discusses them, and Section 5.8 summarises the chapter. The conclusions and recommendations that follow from this evidence are given in Chapter Six.

A word on the standard of evidence applied here. Testing that a system behaves correctly is a matter of observation and can be reported as fact; this chapter does so, and the figures given are the figures produced by the tests actually executed. Claims about how the system will change the organisation's performance in daily use are a different kind of claim, and cannot be established by testing alone. Where such claims are made they are identified as expected outcomes and are grounded either in the properties of the system that were tested or in the findings of the literature reviewed in Chapter Two. **No user acceptance data, no interview, no questionnaire and no organisational performance measurement has been fabricated.** Section 5.4.4 sets out the user acceptance testing procedure and criteria as a defined, executable protocol whose results must be recorded when the organisation carries it out; the corresponding entries are marked for completion rather than filled with invented findings.

---

## 5.2 System Implementation

### 5.2.1 Development Environment

The tools and technologies used to build and run the system are listed below.

**Table 5.1: Development and Deployment Environment**

| Component | Technology | Version | Role |
|---|---|---|---|
| Operating system | Microsoft Windows | 11 | Development platform |
| Web server | Apache HTTP Server | bundled with XAMPP | Serves the application over HTTP |
| Server language | PHP | 8.2 | Application layer |
| Database | MySQL / MariaDB | bundled with XAMPP | Data layer |
| Database access | PDO with MySQL driver | — | Prepared statements and transactions |
| Development stack | XAMPP | — | Integrated Apache, MySQL and PHP |
| Markup | HTML | 5 | Document structure |
| Styling | CSS | 3 | Presentation |
| UI framework | Bootstrap (self-hosted) | 5.3.3 | Responsive grid and components |
| Iconography | Bootstrap Icons (self-hosted) | 1.11.3 | Interface icons |
| Client scripting | JavaScript, jQuery (self-hosted) | 3.7.1 | Interaction and DOM manipulation |
| Asynchronous requests | AJAX | — | Live search, availability check, counters |
| Scroll animation | AOS (self-hosted) | 2.3.4 | Animate-on-scroll reveal of content |
| Typeface | Plus Jakarta Sans (self-hosted) | variable | Interface typography |
| File inspection | PHP `finfo` extension | bundled | Detection of uploaded files' real content type |
| Test automation | Node.js (built-in `fetch`) | 20+ | End-to-end regression suite (`tests/regression-test.mjs`) |
| Database administration | phpMyAdmin | bundled with XAMPP | Schema inspection and import |
| Code editor | Visual Studio Code | — | Development |
| Browsers | Chrome, Firefox, Edge, Opera | current | Compatibility testing |

**Why this stack.** PHP and MySQL were selected for reasons that follow directly from the case organisation's circumstances rather than from technical preference. Both are free and open source, so the organisation incurs no licensing cost — decisive for an enterprise of this size, and the principal weakness identified in the commercial alternatives reviewed in Section 2.5. Both run on the XAMPP stack, which installs as a single package and requires no server administration expertise. Both are the most widely known web technologies in the region, so local support is obtainable and a future developer can maintain the system. And PHP 8 provides, in its standard library, the specific security primitives the design requires — `password_hash()`, `password_verify()`, `hash_equals()`, `filter_var()` and PDO prepared statements — so that no third-party dependency is needed for any security control.

### 5.2.2 Code Organisation

The application comprises seventy PHP files organised by responsibility. `config/` holds configuration and the database layer. `includes/` holds the shared helper library, the public and panel layouts, the role-driven sidebar, and the two screens shared by all three roles — profile and password change — which are parameterised by role and table so that one implementation serves three modules. `auth/`, `admin/`, `technician/` and `customer/` hold the role modules. `ajax/` holds the three asynchronous endpoints. `documents/` holds the permission-checked download script, `includes/uploads.php` the file validation, storage and access rules shared by the document, media, contract and profile-picture screens, and `includes/site.php` the site settings used by every layout. `uploads/` holds the stored files. `assets/` holds the stylesheet, the script, the self-hosted libraries, the built-in artwork and the default welcome video. `tests/` holds the regression suite. `database/` holds the schema and seed data, and `install.php` at the root creates the database in one step.

Three conventions keep the codebase consistent. Every page includes `includes/functions.php`, which transitively loads configuration and the database layer, so no page manages its own bootstrapping. Every database access goes through one of five helpers — `q()`, `fetchOne()`, `fetchAll()`, `fetchValue()` and `countRows()` — each of which takes bound parameters, which is what makes the guarantee in Section 4.10 verifiable by inspection. And every page sets `$pageTitle` and `$activeMenu` before including the layout, so navigation state is handled in one place.

### 5.2.3 Database Implementation

The seventeen tables designed in Section 4.7 were created through the script `database/acrms.sql`, which the installer executes. Figure 5.1 shows the installed database in phpMyAdmin. All the tables use the InnoDB engine, so the foreign keys of Section 4.6 are enforced by the database itself, and all use the `utf8mb4` character set. The rows present on a new installation are reference data — eleven brands, ten service types, the page content and the placeholder partner entries — together with the initial accounts; the tables that hold requests, assignments and repair records begin empty.

**Figure 5.1: The acrms database after installation, showing its seventeen tables in phpMyAdmin**

![Figure](figures/ui-database.png)

### 5.2.4 Implementation Sequence

The system was built in the order in which its parts depend on one another. The database schema was created first, since every module reads from it. The configuration, database layer and helper library followed, establishing the security primitives before any page could be written in a way that bypassed them. The layouts were built next, then the authentication module, since every subsequent module depends on the session it establishes. The three role modules were then implemented in the order in which data flows through them — customer request submission, administrator assignment, technician recording — so that each could be tested against real data produced by the preceding one. The AJAX endpoints and the installer were completed last.

Every file was checked for syntax errors as it was written. On completion, the whole application was exercised end to end through its HTTP interface by an automated regression suite, kept with the project as `tests/regression-test.mjs` so that it can be re-run after any change. The suite registers a customer, signs in, submits a service request, assigns it as administrator, records and completes it as technician, and verifies that the customer can then see the repair record and charge. It confirms that unauthenticated visitors are redirected, that each role is refused the others' pages, that a forged CSRF token is rejected, that a request cannot be completed before a repair record exists, that the public tracking page does not disclose the customer's e-mail address, and that the AJAX endpoints refuse unauthenticated callers; it uploads documents as customer and technician and checks every access rule, uploads and removes home page media, records and deletes a past contract, sets and removes a profile picture for each role, changes the site settings and logo and restores them, and exercises password change and recovery. It also compares the totals of the reports with the register of completed services. Ninety-seven checks are executed and all pass. The results are reported in full in Sections 5.4 and 5.5.

### 5.2.5 Deployment

Installation requires the project folder to be placed in the web root, Apache and MySQL to be started, and `install.php` to be opened once in a browser. The installer creates the database, builds all seventeen tables, loads the reference data — eleven brands and ten service types — creates the page content, and seeds an administrator, three technician accounts and one demonstration customer. Alternatively `database/acrms.sql` may be imported through phpMyAdmin, with identical results. The application derives its own base URL at runtime, so it functions correctly regardless of the folder name it is installed under, including names containing spaces. An existing installation of the earlier version is brought up to date by importing `database/upgrade-v2.sql` to `database/upgrade-v5.sql` in order, which add the document, media, contract and settings tables and the profile-picture columns without touching existing data. The optional `database/sample-test-data.sql` loads clearly-labelled fictitious requests for demonstration and testing. The only configuration a deployer must consider is the database password in `config/config.php`, and the `APP_DEBUG` flag, which must be turned off before the system leaves the development machine.

---

## 5.3 Implemented System Interfaces

This section presents the screens of the working system, grouped by the people who use them. The screenshots were captured on 13 December 2026 from a test copy of the system. **Every customer, request, document, contract and charge that appears in them is fictitious sample data** supplied for demonstration; none describes a real customer or a real job of the organisation.

### 5.3.1 Public Website

**Public home page.** The public site carries the organisation's presentation to customers who have not yet registered, and its design was treated accordingly. A full-screen hero section, shown in Figure 5.2, opens the page: the background is a slideshow of the images uploaded by the administrator, cross-fading every six and a half seconds with indicator bars for manual control, beneath a dark gradient that keeps the headline legible over any photograph. Over it sit the headline, the primary calls to action — *Book a Service* and *Watch Welcome Video* — and a card with an inline request-tracking form and live figures for services, brands and technicians, so that a returning customer with a service number need go no further. The navigation bar is transparent over the hero and turns solid as the page scrolls.

**Figure 5.2: Home page with the request-tracking card**

![Figure](figures/ui-home-hero.png)

Below the hero, a strip of live figures counts up as it scrolls into view. The **services** section of Figure 5.3 lists the service types maintained by the administrator, each leading to the booking form.

**Figure 5.3: Services section of the home page**

![Figure](figures/ui-home-services.png)

The **welcome video** section, shown in Figure 5.4, offers a sixty-second introduction to the centre, its services, the four-step request process and online tracking. It plays only when the visitor chooses to play it, so that no data is consumed unasked. The remaining sections present the four-step workflow, the system's capabilities, a photo gallery whose images open enlarged in a viewer, the past contracts showcase, a scrolling band of the brands serviced, the partner store directory and a closing call to action.

**Figure 5.4: Welcome video section of the home page**

![Figure](figures/ui-home-video.png)

**Past contracts.** Completed contracts published by the administrator appear on the page shown in Figure 5.5, filterable by sector. Selecting a contract opens its photographs in a viewer.

**Figure 5.5: Public Past Contracts page with a sample entry**

![Figure](figures/ui-contracts-public.png)

**Request tracking.** A customer who has a service number may follow a request without signing in. The page in Figure 5.6 shows the progress of the request as a four-step indicator above a timeline. The customer's name, e-mail address and telephone number are withheld, because a service number may be seen by other people.

**Figure 5.6: Public request tracking page**

![Figure](figures/ui-track.png)

**Contact.** The Contact Us page of Figure 5.7 carries the centre's contact details beside an enquiry form. The details shown are the placeholders supplied with the system, to be replaced by the organisation before the site is made public.

**Figure 5.7: Contact Us page with the enquiry form**

![Figure](figures/ui-contact.png)

### 5.3.2 Sign-in, Registration and Password Recovery

The authentication screens use a split layout: a branded panel with a background image and a statement of how the user's data is protected on the left, and the form on the right. The role selector on the sign-in page is a three-way switch — Customer, Technician, Admin — and the fields carry icons. On a phone the branded panel is omitted and the form fills the screen.

A single sign-in page, shown in Figure 5.8, serves all three roles, with a pill selector for Customer, Technician and Administrator. The form takes an identifier and a password, with a reveal control on the password field. Failure produces one message — that the e-mail address or password is incorrect — regardless of whether the account exists, so the form cannot be used to discover accounts. Links to password recovery and to registration sit below.

**Figure 5.8: Sign-in page with the role switch**

![Figure](figures/ui-login.png)

**Registration page.** The registration page of Figure 5.9 is open to customers only. It captures name, e-mail, telephone, city, address, password, password confirmation and the security answer, in a two-column layout. The e-mail field checks availability by AJAX as it is typed and reports the result inline; the confirmation field reports whether the passwords match as they are typed. Field requirements are stated beneath the fields rather than only in error messages.

**Figure 5.9: Customer registration page**

![Figure](figures/ui-register.png)

**Password recovery.** A user who has forgotten a password selects the account type, gives the registered e-mail address and the answer to the security question, and chooses a new password on the page shown in Figure 5.10. The answer is compared with a stored hash, so neither the old password nor the answer can be read by anyone.

**Figure 5.10: Password recovery page**

![Figure](figures/ui-forgot.png)

### 5.3.3 Customer Module

**Customer dashboard.** The customer dashboard of Figure 5.11 presents a welcome banner with the two actions customers most often need — *New service request* and *Upload a document* — six statistic cards, the total charged, the five most recent requests with status and assigned technician, the customer's documents, and a legend explaining what each status means — included because the status vocabulary is the system's principal communication with the customer and cannot be assumed to be self-evident.

**Figure 5.11: Customer dashboard**

![Figure](figures/ui-customer-dashboard.png)

**Service request form.** The form in Figure 5.12 is grouped into four labelled sections — equipment, service location and contact, the problem, and preferred appointment — so that a long form reads as four short ones. Fields are pre-filled from the customer's profile. The preferred date control will not accept a date before today. A side column shows the customer's details on file and the catalogue of services offered. An explicit note states that the preferred date is a request and not a confirmed appointment, which manages expectation at the point where it is formed.

**Figure 5.12: Service request form**

![Figure](figures/ui-new-request.png)

**My Requests.** Figure 5.13 shows the customer's complete history, which may be filtered by status and date. Each row carries the service number, the service, the technician, the status and the charge, and the total charged appears beneath the list.

**Figure 5.13: My Requests screen with the customer’s request history**

![Figure](figures/ui-customer-requests.png)

**Request detail.** Figure 5.14 shows a completed request. The progress panel records each stage, and the customer can read the work performed, the parts used, the charge, the technician's recommendation and the technician's contact details. A note states that payment is settled directly with the centre. This is the information that Section 3.6.10 found customers had only limited means of obtaining.

**Figure 5.14: A completed request as seen by the customer**

![Figure](figures/ui-customer-request.png)

**Profile management.** One shared screen, shown for a customer in Figure 5.15, serves all three roles, rendering the fields appropriate to each, with a *Profile picture* card above the account summary. Choosing a file shows it immediately in the circular preview before it is uploaded. Alongside it sit the account summary and a note explaining that passwords are stored only as hashes and cannot be read by anyone, including the administrator — stated because users reasonably want to know what becomes of the credential they supply.

**Figure 5.15: My Profile screen with a sample profile picture**

![Figure](figures/ui-profile.png)

### 5.3.4 Administrator Module

**Administrator dashboard.** On the dashboard shown in Figure 5.16 a greeting banner opens the screen, stating how many requests are waiting for a technician and offering *Assign now*, *Upload document* and *Reports* actions. Below it, eight statistic cards — each showing an icon, a figure and a label and linking to the corresponding filtered list — and a status-mix bar showing the share of requests in each state. A wide panel lists recent requests; a side column carries total recorded charges, the latest documents with an upload button, the technician workload list, and the state of the home page media. The counters refresh by AJAX every thirty seconds.

**Figure 5.16: Administrator dashboard**

![Figure](figures/ui-admin-dashboard.png)

**Service request management.** The administrator's list, shown in Figure 5.17, carries a filter bar for status, date range and keyword, and a table with the service number, customer, service and brand, location, technician, status badge, charge and date.

**Figure 5.17: Service request list with filters**

![Figure](figures/ui-admin-requests.png)

The detail screen of Figure 5.18 places the request and repair record on the left and the customer record, assignment panel and status panel on the right. The technician selector shows each technician's open and completed counts inline in the option text, so the workload information is present at the moment of decision rather than a screen away.

**Figure 5.18: Service request detail with the assignment and status panels**

![Figure](figures/ui-admin-request.png)

**Technicians.** Figure 5.19 shows the screen on which technician accounts are created and maintained. The list shows each technician's specialisation, contact details, open and completed jobs and account state. An account may be disabled at any time; it may be deleted only if the technician holds no assignments.

**Figure 5.19: Technician management screen**

![Figure](figures/ui-admin-technicians.png)

**Registered customers.** The list in Figure 5.20 gives every customer's contact details and number of requests, and may be searched by name, e-mail address, telephone number or city. *View* opens the customer's full record and service history.

**Figure 5.20: Registered customers**

![Figure](figures/ui-admin-customers.png)

**Brands and service types.** The two catalogues from which customers choose are maintained on the screens of Figures 5.21 and 5.22. Each entry shows how many requests refer to it, and an entry in use cannot be deleted.

**Figure 5.21: Air conditioner brand management**

![Figure](figures/ui-admin-brands.png)

**Figure 5.22: Service type management**

![Figure](figures/ui-admin-service-types.png)

**Completed services.** Figure 5.23 shows the register of finished work — what was done, by whom, with which parts and at what charge — which may be filtered by completion date and technician.

**Figure 5.23: Completed services register**

![Figure](figures/ui-admin-completed.png)

**Search.** The search screen returns matching requests while the administrator is still typing, without reloading the page. In Figure 5.24 the word *Sinkor* has found every request from that community.

**Figure 5.24: Live search by service location**

![Figure](figures/ui-admin-search.png)

**Reports.** A control bar selects the report and the date range; a summary panel of derived figures sits above a detail table; a footer records who generated the report and when. Figure 5.25 shows the service requests report, whose summary counts the requests in each state, and Figure 5.26 the completed services report. The latter agrees with the register of Figure 5.23: both show three completed services, and a job on which the technician has saved a record but not finished is left out of both.

**Figure 5.25: Service requests report for a chosen date range**

![Figure](figures/ui-report-requests.png)

**Figure 5.26: Completed services report for a chosen date range**

![Figure](figures/ui-report-completed.png)

### 5.3.5 Technician Module

**Technician dashboard.** On the dashboard of Figure 5.27 a greeting banner states how many jobs are open and offers *Upload report* and *My jobs* actions. Four statistic cards follow, then a list of jobs requiring attention ordered by preferred date, each entry carrying the customer, contact number, location and the administrator's instruction, with a single button to open the job. A side column shows the technician's total recorded charges, recent job documents and quick links. The design assumes the technician is checking the day's work on a handset.

**Figure 5.27: Technician dashboard**

![Figure](figures/ui-tech-dashboard.png)

**Assigned services.** Figure 5.28 lists only the jobs assigned to the technician who is signed in. Each entry gives the fault as reported, the administrator's instruction, and the customer's contact details and location, so that the visit can be planned without opening the job.

**Figure 5.28: Assigned services**

![Figure](figures/ui-tech-assigned.png)

**Technician service update.** The screen in Figure 5.29 places the job detail on the left and the repair record form on the right. A *Start work* prompt appears while the job is unstarted. The form offers two distinct submit actions — *Save progress* and *Complete this service* — with a sentence beneath explaining the difference, because the distinction between saving and closing is exactly the kind of consequence that is easy to misjudge. Completing prompts for confirmation, and once complete the form renders read-only with an explanatory banner.

**Figure 5.29: Service update screen with the repair record form**

![Figure](figures/ui-tech-update.png)

**My Reports.** The technician may produce a personal report for any period, as in Figure 5.30, showing the jobs assigned, completed and still open, the charges recorded and a breakdown by service type.

**Figure 5.30: Technician’s personal activity report**

![Figure](figures/ui-tech-report.png)

### 5.3.6 Document Management

The Documents screen of each role places the upload panel beside the document list. The upload panel is built around a drop zone: a file may be dragged onto it or chosen by clicking, after which the zone shows the file's name and size and proposes a title from the file name. Each document in the list carries an icon coloured by type (PDF, image, Word, spreadsheet), its category, the request it belongs to as a link, its size, its uploader and date, a *Staff only* marker where applicable, and *Open*, *Download* and *Delete* buttons — *Open* for images and PDFs, which display in the browser, and *Delete* only where the user is entitled to delete. The same list and drop zone appear in the *Documents for this request* panel on every request screen.

Figure 5.31 shows the customer's own documents. Figure 5.32 shows the documents attached to one request, where the inspection note marked *Staff only* is hidden from the customer. Figure 5.33 shows the administrator's view of every document in the system.

**Figure 5.31: Customer’s My Documents screen with the upload drop zone**

![Figure](figures/ui-customer-documents.png)

**Figure 5.32: Documents panel on a service request, showing a staff-only file**

![Figure](figures/ui-request-documents.png)

**Figure 5.33: Administrator’s Documents screen**

![Figure](figures/ui-admin-documents.png)

### 5.3.7 Website Content and Settings

**Pages and enquiries.** The text and contact details of the About Us and Contact Us pages are edited on the screen of Figure 5.34. Messages sent through the contact form arrive in the list of Figure 5.35, where the administrator marks them as read or deletes them.

**Figure 5.34: Manage Pages screen**

![Figure](figures/ui-admin-pages.png)

**Figure 5.35: Enquiries received through the contact form**

![Figure](figures/ui-admin-enquiries.png)

**Home page media and past contracts.** Hero images, gallery photographs and the welcome video are managed on three tabs of the Home Page Media screen, of which Figure 5.36 shows the last. The Past Contracts screen of Figure 5.37 records each contract together with its photographs.

**Figure 5.36: Home Page Media screen, Welcome video tab**

![Figure](figures/ui-admin-media.png)

**Figure 5.37: Past Contracts management screen**

![Figure](figures/ui-admin-contracts.png)

**Site Settings.** The settings screen of Figure 5.38 places the logo and browser-icon cards, each with its current image on a chequered background and upload, replace and remove controls, beside a single form grouped into *Identity* (name, tagline and a colour picker with a reset to the original blue), *Home page* (headline, highlighted words and introduction) and *Footer and social media*. A preview shows how the brand will look in the navigation bar, and links at the foot of the form point to the screens where contact details and home-page images are edited, so the administrator is not left wondering where other content lives.

**Figure 5.38: Site Settings screen**

![Figure](figures/ui-admin-settings.png)

The built-in artwork is original scalable vector graphics created for this project and served from the application's own `assets/img` folder, and the built-in welcome video and its cover image were produced for the project as an animated presentation of the centre's services. These defaults are used only until the administrator uploads real photographs and a recorded video through Home Page Media, so the site is complete on the day of installation yet can carry the organisation's own pictures without any change to the code. The typeface, Plus Jakarta Sans, and every library are served from the application itself, so the site renders identically without internet access. Decorative images carry empty alternative text and `aria-hidden`, while gallery and contract photographs carry their captions as alternative text.

### 5.3.8 Use on a Mobile Phone

Because most Liberian users reach the internet by mobile (Kemp, 2024), every screen was built to work at phone width. Figure 5.39 shows the home page at 390 pixels wide, where the columns stack and the menu collapses to a button. Figure 5.40 shows the administrator panel with its sidebar opened over the page.

**Figure 5.39: Home page at phone width (390 pixels)**

![Figure](figures/ui-home-mobile.png)

**Figure 5.40: Administrator panel on a phone, with the sidebar opened**

![Figure](figures/ui-panel-mobile.png)

---

## 5.4 System Testing

Testing was designed at four levels, progressing from the smallest units of behaviour to the system as a whole. The approach followed the standard verification and validation sequence: unit testing to confirm that individual functions behave as specified, integration testing to confirm that modules work together, system testing to confirm that the complete application satisfies its requirements, and user acceptance testing to confirm that it satisfies its intended users.

Two testing strategies were combined. **White-box testing** was applied where the internal logic mattered — validation routines, guard conditions on the request life cycle, authorisation checks — and test cases were selected to exercise each branch. **Black-box testing** was applied to the system as a whole, driving it through its HTTP interface exactly as a user's browser would, with no reference to internal structure. The system-level results reported in Section 5.5 were produced by black-box testing of this kind.

### 5.4.1 Unit Testing

Unit testing examined individual functions and single-page behaviours in isolation, with particular attention to boundary values and invalid input.

**Table 5.2: Unit Test Summary**

| Unit under test | Cases exercised | Result |
|---|---|---|
| E-mail validation (`isValidEmail`) | Well-formed address; missing `@`; missing domain; empty string | Valid accepted; all invalid forms rejected |
| Telephone validation (`isValidMobile`) | Local format; international format with `+`; too few digits; letters embedded | Valid accepted; invalid rejected |
| Date validation (`isValidDate`) | Real date; 31 February; malformed string; empty | Only calendar-valid dates accepted |
| Password policy (`passwordProblem`) | Seven characters; eight letters only; eight digits only; eight mixed | Only the mixed eight-character password accepted |
| Output escaping (`e`) | String containing `<script>`, quotation marks and ampersand | All rendered as text; no markup interpreted |
| CSRF token generation and comparison | Matching token; altered token; absent token | Only the matching token accepted; comparison timing-safe |
| Service number generation | Repeated generation; collision against an existing number | Format `TB-YYYY-NNNNNN` produced; uniqueness confirmed against the database before use |
| Status labelling (`statusLabel`, `statusPill`) | Each of the five codes; an out-of-range code | Correct label and badge for 0–4; "Unknown" for out of range |
| Money formatting (`fmtMoney`) | Integer; two-decimal value; zero | Currency prefix and two decimal places in every case |
| Date formatting (`fmtDate`) | Valid timestamp; null; zero date | Formatted output; em dash for null and zero dates |
| Password hashing and verification | Hash then verify correct password; verify wrong password | Correct verified; incorrect rejected; hash differs on each generation |
| File validation (`storeUpload`) | Valid PDF; valid PNG and JPEG; PHP script renamed `.pdf`; `.php` file; file over the size limit; no file chosen | Valid files stored under a random name; disguised script rejected because its content does not match its extension; `.php` rejected by the allow-list; oversize and missing files rejected with a message |
| Document access rule (`canAccessDocument`) | Administrator; uploader; owning customer; customer with a staff-only file; assigned technician; unrelated customer and technician | Access granted to the administrator, uploader, owning customer and assigned technician; refused for staff-only files to the customer and to every unrelated account |
| Multiple file input (`uploadedFileList`) | Two images and one rejected file in one submission | Each file validated independently; valid files stored, the invalid one reported by name |
| Colour shading (`shadeHex`) and theme output (`siteThemeStyle`) | Default blue; a custom colour; an invalid value | No style emitted for the default; lighter and darker shades derived for a custom colour; invalid values never written into the page |
| Settings defaults (`site`, `siteSettings`) | Empty settings table; table absent; one value saved | Every key falls back to its default; a saved value overrides only its own key |
| Syntax check, all source files | 70 PHP files | 70 of 70 parsed without error |

### 5.4.2 Integration Testing

Integration testing examined the interfaces between modules — the points at which one module's output becomes another's input, and where the manual system's handovers used to fail.

**Table 5.3: Integration Test Summary**

| Integration point | What was verified | Result |
|---|---|---|
| Registration → Authentication | An account created through the registration form can immediately be used to sign in | Passed |
| Authentication → Role modules | A session established for a role admits the holder to that role's pages and to no other | Passed |
| Customer request → Administrator list | A request submitted by a customer appears in the administrator's pending list without further action | Passed |
| Administrator assignment → Technician list | A request assigned to a technician appears in that technician's assigned jobs | Passed |
| Assignment → Request status | Assigning a technician moves the request from New to Assigned in the same transaction | Passed |
| Technician record → Request status | Saving a repair record on an assigned job moves it to In Progress | Passed |
| Completion → Customer view | Completing a service makes the work performed and the charge visible to the customer who owns the request | Passed |
| Completion → Administrator reports | A completed service appears in the completed services report and contributes to the charge totals | Passed |
| Completion → Technician workload | Completing a job decrements the technician's open count and increments the completed count on the assignment screen | Passed |
| Reference data → Request form | Brands and service types maintained by the administrator appear in the customer's request form | Passed |
| Reference data deletion guard | A brand or service type referenced by a request cannot be deleted | Passed |
| Technician deletion guard | A technician holding assignments cannot be deleted, only disabled | Passed |
| Customer deletion guard | A customer holding service history cannot be deleted, only disabled | Passed |
| Page management → Public site | Content edited by the administrator appears on the public About Us and Contact Us pages | Passed |
| Contact form → Enquiry list | An enquiry submitted publicly appears in the administrator's enquiry list marked unread | Passed |
| Session → AJAX endpoints | The endpoints derive their scope from the session; an altered request parameter cannot widen it | Passed |
| Customer upload → Technician and administrator | A photograph attached by the customer to a request appears on the assigned technician's job and in the administrator's documents | Passed |
| Technician upload → Customer view | A service report uploaded by the technician appears on the customer's request; a file marked staff-only does not | Passed |
| Document list → Download | Every listed document downloads for those entitled to it, and the download is refused for anyone else even when the document number is known | Passed |
| Home Page Media → Public site | An image uploaded to the gallery appears on the home page, and disappears when deleted | Passed |
| Past Contracts → Public site | A contract with photographs appears on the public Past Contracts page; deleting it removes it and its image files | Passed |
| Profile picture → Panel header | A picture uploaded on My Profile replaces the initials in the sidebar and top bar for every role, and removing it restores them | Passed |
| Site Settings → Every page | A new name, tagline, colour, headline, social link and logo saved by the administrator appear on the public pages; restoring the values restores the original look | Passed |

### 5.4.3 System Testing

System testing exercised the complete application through its HTTP interface, driving it as a browser does — issuing GET and POST requests, carrying session cookies, extracting and returning CSRF tokens, uploading files as multipart form data, and following redirects. The tests are automated in the regression suite `tests/regression-test.mjs`, which can be re-run at any time with the command `node tests/regression-test.mjs` and writes its results to `tests/last-run.json`. In its first form the suite executed ninety-three checks across thirteen areas: public pages, authentication pages and access guards, registration and sign-in, CSRF protection, the full service workflow, cross-role authorisation, the AJAX endpoints, reports and screens, document uploads and access control, home page media and past contracts, profile pictures, site settings, and password management.

The complete workflow was exercised end to end in a single continuous run: a customer registered, signed in, and submitted a service request; the request was tracked publicly by its service number; the administrator signed in, found the request in the pending list, and assigned it to a technician; the technician signed in, opened the job, saved a repair record with a service charge, and completed the service; and the customer then viewed the completed repair record and the charge.

**Result: 93 checks executed, 93 passed, 0 failed** (final run of 21 October 2026, against the local XAMPP deployment). The first execution of the suite against the redesigned system exposed one genuine defect: a request carrying a forged CSRF token was refused, but with the non-standard status code 419, which the Apache server converted into a generic 500 error. The status was changed to the standard 403 (Forbidden) and the check passed thereafter. The remaining failures in that first execution were errors in the test script itself — a hard-coded appointment time that did not match the form's options, and an incorrect expected file count — and were corrected in the script, not in the system. The detailed cases are presented in Section 5.5.

### 5.4.4 User Acceptance Testing

User acceptance testing determines whether the system satisfies the people who must use it, as distinct from whether it satisfies its specification. It is the level at which the implementation risk identified by Wienker et al. (2016) — that computerised maintenance systems fail through inadequate change management rather than through technical defect — is actually addressed.

**The acceptance procedure is defined below and is ready to be executed. It has not yet been carried out with the staff and customers of Two Brothers Refrigeration Repairing Center, and no acceptance results are therefore reported.** Presenting invented participants or invented satisfaction findings would misrepresent the study. The protocol is stated in full so that the organisation, or the researcher in a subsequent phase, can execute it and record the outcome.

**Procedure.** The system is installed on the organisation's computer with a working internet connection. Each participant is given a short orientation — no more than fifteen minutes — and then asked to perform the tasks belonging to their role without assistance. An observer records whether each task was completed, whether help was required, how long it took, and any comment the participant offers. Participants comprise the administrator or proprietor, each technician, and a small number of willing customers.

**Table 5.4: User Acceptance Test Criteria**

| ID | Role | Task | Acceptance criterion | Result |
|---|---|---|---|---|
| UAT-01 | Customer | Register an account without assistance | Completed in under 5 minutes | *[to be recorded]* |
| UAT-02 | Customer | Submit a service request describing a real fault | Completed without assistance; all required detail supplied | *[to be recorded]* |
| UAT-03 | Customer | Determine the current status of the submitted request | Participant states the correct status unprompted | *[to be recorded]* |
| UAT-04 | Customer | Locate the charge for a completed service | Located without assistance | *[to be recorded]* |
| UAT-05 | Administrator | Add a technician account | Completed without assistance | *[to be recorded]* |
| UAT-06 | Administrator | Identify which requests await assignment | Correct count stated from the dashboard | *[to be recorded]* |
| UAT-07 | Administrator | Assign a request, choosing the least loaded technician | Correct technician chosen using the displayed workload | *[to be recorded]* |
| UAT-08 | Administrator | Generate a completed services report for the current month | Produced and printed without assistance | *[to be recorded]* |
| UAT-09 | Administrator | Find a past request by service number | Found in under 30 seconds | *[to be recorded]* |
| UAT-10 | Technician | Identify the day's assigned jobs | Correct jobs listed from the dashboard | *[to be recorded]* |
| UAT-11 | Technician | Record work performed and a service charge | Completed without assistance | *[to be recorded]* |
| UAT-12 | Technician | Complete a service | Completed; participant understands it cannot then be edited | *[to be recorded]* |
| UAT-13 | All | Change own password | Completed without assistance | *[to be recorded]* |
| UAT-14 | All | Recover a forgotten password | Completed using the security question | *[to be recorded]* |
| UAT-15 | Customer | Upload a photograph of a faulty unit to a request | Completed without assistance | *[to be recorded]* |
| UAT-16 | Technician | Upload a service report to a completed job | Completed without assistance | *[to be recorded]* |
| UAT-17 | Administrator | Replace a home page image and add a past contract with photographs | Completed without assistance | *[to be recorded]* |
| UAT-18 | All | Set and then change a profile picture | Completed without assistance | *[to be recorded]* |
| UAT-19 | Administrator | Upload the centre's logo and change the brand colour | Completed without assistance; result visible on the website | *[to be recorded]* |
| UAT-20 | All | Overall usability | Participant rates the system usable for daily work | *[to be recorded]* |

**Acceptance threshold.** The system should be regarded as accepted when at least eighteen of the twenty criteria are met without assistance, and when no participant reports being unable to complete a task belonging to their own role.

### 5.4.5 Repeat Verification and Defects Corrected

The regression suite, then of ninety-three checks, was run again on 13 December 2026 against a fresh installation on a second computer, under Windows 10 with Apache 2.4.71, PHP 8.3.37 and MariaDB 10.11.19. All ninety-three checks passed, and all seventy PHP files again parsed without error. This shows that the system can be installed from its source on another machine and behaves in the same way on a later version of PHP.

The sample data was then loaded, and the figures shown on the screens were compared with figures calculated directly from the database. This comparison found three defects that the suite had not detected, because its report checks (TC-46 to TC-49) confirmed that each report was displayed and not that its totals were correct.

**Table 5.5: Defects Found by Comparing the Screens with the Sample Data**

| ID | Where | What was observed | Cause | Correction made |
|---|---|---|---|---|
| D1 | Administrator reports: completed services, technician activity, service charges | Four services reported as completed where three were; the fourth was still in progress | A technician's saved but unfinished record already carries a date in the completion field, and the report queries did not check the status of the request | The three reports include only requests whose status is Completed |
| D2 | Technician activity report | Charges of LRD 28,600 shown for a technician whose two jobs total LRD 14,300, and LRD 5,000 for one whose charges total LRD 2,500 | Assignments and repair records were joined in one query, so each charge was counted once for every assignment the technician held | Assignments and charges are totalled separately before being joined |
| D3 | Public tracking page; request detail screens of the customer and the administrator | A completion date shown for a job still in progress | The same early date as in D1 | The date is shown only when the status is Completed; otherwise the screen reads *Not yet completed* |

The defects affected what was calculated for display and not what was stored: the underlying requests, assignments and charges were correct throughout.

**All three defects were corrected, and the correction was tested.** Four checks, TC-94 to TC-97, were added to the suite. They create a second job for the same technician, save a charge against it without completing it, and compare the totals of the three reports with the register of completed services. The four checks were first run against the uncorrected system, where all four failed, which confirms that they detect the defects; after the correction all four passed. One existing check was also repaired: TC-48 had requested the technician activity report under a name the system does not recognise, and had therefore been shown the default report instead. Each report check now also confirms that the intended report is the one displayed.

**Result: 97 checks executed, 97 passed, 0 failed** (13 December 2026), both on a fresh installation and on an installation loaded with the sample data. The lesson is a general one: a test that a page appears is not a test that the page is right.


---

## 5.5 Test Cases

The table below documents the system-level test cases executed against the running application by the regression suite. Every case was run through the HTTP interface, and each test states its own expected behaviour; "Actual result" records whether the system behaved accordingly when the case was executed. The table is generated from the suite's results file rather than typed by hand.

**Table 5.6: System Test Cases**

| ID | Area | Test case | Actual result | Status |
|---|---|---|---|---|
| TC-01 | Public pages | Public page index.php renders | Behaved as expected | Pass |
| TC-02 | Public pages | Public page about.php renders | Behaved as expected | Pass |
| TC-03 | Public pages | Public page contact.php renders | Behaved as expected | Pass |
| TC-04 | Public pages | Public page track.php renders | Behaved as expected | Pass |
| TC-05 | Public pages | Public page contracts.php renders | Behaved as expected | Pass |
| TC-06 | Public pages | Home page carries the welcome video, AOS and the hero slideshow | Behaved as expected | Pass |
| TC-07 | Public pages | Default welcome video is served as video/webm | Behaved as expected | Pass |
| TC-08 | Authentication pages and access guards | auth/login.php renders | Behaved as expected | Pass |
| TC-09 | Authentication pages and access guards | auth/register.php renders | Behaved as expected | Pass |
| TC-10 | Authentication pages and access guards | auth/forgot-password.php renders | Behaved as expected | Pass |
| TC-11 | Authentication pages and access guards | Unauthenticated admin/index.php redirects to sign-in | Behaved as expected | Pass |
| TC-12 | Authentication pages and access guards | Unauthenticated technician/index.php redirects to sign-in | Behaved as expected | Pass |
| TC-13 | Authentication pages and access guards | Unauthenticated customer/index.php redirects to sign-in | Behaved as expected | Pass |
| TC-14 | Authentication pages and access guards | Unauthenticated admin/documents.php redirects to sign-in | Behaved as expected | Pass |
| TC-15 | Registration and sign-in | Register a new customer account | Behaved as expected | Pass |
| TC-16 | Registration and sign-in | Wrong password rejected with a non-specific message | Behaved as expected | Pass |
| TC-17 | Registration and sign-in | Sign in as the new customer | Behaved as expected | Pass |
| TC-18 | Registration and sign-in | Customer dashboard shows the welcome banner and document upload action | Behaved as expected | Pass |
| TC-19 | CSRF protection | Forged CSRF token rejected | Behaved as expected | Pass |
| TC-20 | Service request workflow | Request form lists brands and service types | Behaved as expected | Pass |
| TC-21 | Service request workflow | Submit a valid service request; unique service number issued | Behaved as expected | Pass |
| TC-22 | Service request workflow | Request with a past date and short description refused | Behaved as expected | Pass |
| TC-23 | Service request workflow | Public tracking shows progress for the service number | Behaved as expected | Pass |
| TC-24 | Service request workflow | Public tracking does not disclose the customer e-mail address | Behaved as expected | Pass |
| TC-25 | Service request workflow | Sign in as administrator | Behaved as expected | Pass |
| TC-26 | Service request workflow | New request appears in the pending list | Behaved as expected | Pass |
| TC-27 | Service request workflow | Request detail shows the assignment panel with technicians | Behaved as expected | Pass |
| TC-28 | Service request workflow | Completion refused before a repair record exists | Behaved as expected | Pass |
| TC-29 | Service request workflow | Assign the request to a technician | Behaved as expected | Pass |
| TC-30 | Service request workflow | Sign in as the assigned technician | Behaved as expected | Pass |
| TC-31 | Service request workflow | Assigned job appears in the technician’s list | Behaved as expected | Pass |
| TC-32 | Service request workflow | Technician marks the job as started | Behaved as expected | Pass |
| TC-33 | Service request workflow | Save a repair record without completing | Behaved as expected | Pass |
| TC-34 | Service request workflow | Complete the service | Behaved as expected | Pass |
| TC-35 | Service request workflow | A completed record can no longer be edited | Behaved as expected | Pass |
| TC-36 | Service request workflow | Customer sees the work performed, parts and charge | Behaved as expected | Pass |
| TC-37 | Cross-role authorisation | technician refused admin/index.php | Behaved as expected | Pass |
| TC-38 | Cross-role authorisation | customer refused admin/index.php | Behaved as expected | Pass |
| TC-39 | Cross-role authorisation | customer refused technician/index.php | Behaved as expected | Pass |
| TC-40 | Cross-role authorisation | Another customer cannot open this request | Behaved as expected | Pass |
| TC-41 | AJAX endpoints | Dashboard statistics returned as JSON for the administrator | Behaved as expected | Pass |
| TC-42 | AJAX endpoints | Statistics are scoped to the customer | Behaved as expected | Pass |
| TC-43 | AJAX endpoints | Live search finds the request by service number | Behaved as expected | Pass |
| TC-44 | AJAX endpoints | Live search refuses unauthenticated callers | Behaved as expected | Pass |
| TC-45 | AJAX endpoints | E-mail availability reports a registered address as taken | Behaved as expected | Pass |
| TC-46 | Reports and administrator screens | Report "requests" renders | Behaved as expected | Pass |
| TC-47 | Reports and administrator screens | Report "completed" renders | Behaved as expected | Pass |
| TC-48 | Reports and administrator screens | Report "technician" renders | Behaved as expected | Pass |
| TC-49 | Reports and administrator screens | Report "charges" renders | Behaved as expected | Pass |
| TC-50 | Reports and administrator screens | All 15 other administrator screens render without error | Behaved as expected | Pass |
| TC-51 | Reports and administrator screens | All 7 other technician screens render without error | Behaved as expected | Pass |
| TC-52 | Reports and administrator screens | All 5 other customer screens render without error | Behaved as expected | Pass |
| TC-53 | Document uploads | Customer uploads a PDF to their documents | Behaved as expected | Pass |
| TC-54 | Document uploads | Customer attaches a photo to their own request | Behaved as expected | Pass |
| TC-55 | Document uploads | Script disguised with a .pdf extension is rejected | Behaved as expected | Pass |
| TC-56 | Document uploads | A .php file is rejected | Behaved as expected | Pass |
| TC-57 | Document uploads | Attaching a file to another customer’s request is refused | Behaved as expected | Pass |
| TC-58 | Document uploads | Technician uploads a staff-only file on their job | Behaved as expected | Pass |
| TC-59 | Document uploads | Technician uploads a service report visible to the customer | Behaved as expected | Pass |
| TC-60 | Document uploads | Customer sees the service report on the request | Behaved as expected | Pass |
| TC-61 | Document uploads | Customer does not see the staff-only file | Behaved as expected | Pass |
| TC-62 | Document uploads | Administrator sees all three files on the request, including staff-only | Behaved as expected | Pass |
| TC-63 | Document uploads | Customer download of the staff-only file is refused | Behaved as expected | Pass |
| TC-64 | Document uploads | A different customer cannot download these files | Behaved as expected | Pass |
| TC-65 | Document uploads | Administrator download succeeds | Behaved as expected | Pass |
| TC-66 | Document uploads | The private document folder cannot be read directly | Behaved as expected | Pass |
| TC-67 | Home page media and past contracts | Administrator uploads a gallery image | Behaved as expected | Pass |
| TC-68 | Home page media and past contracts | Uploaded image appears in the home page gallery | Behaved as expected | Pass |
| TC-69 | Home page media and past contracts | Administrator deletes the gallery image | Behaved as expected | Pass |
| TC-70 | Home page media and past contracts | Administrator records a past contract with two photos | Behaved as expected | Pass |
| TC-71 | Home page media and past contracts | Contract and its photos appear on the public Past Contracts page | Behaved as expected | Pass |
| TC-72 | Home page media and past contracts | Deleting the contract removes it from the public page | Behaved as expected | Pass |
| TC-73 | Password management and sign-out | Change password with the correct current password | Behaved as expected | Pass |
| TC-74 | Password management and sign-out | Recover the password with the security answer | Behaved as expected | Pass |
| TC-75 | Password management and sign-out | Sign in with the recovered password | Behaved as expected | Pass |
| TC-76 | Password management and sign-out | Sign out returns to the sign-in page | Behaved as expected | Pass |
| TC-77 | Password management and sign-out | Protected page refused after sign-out | Behaved as expected | Pass |
| TC-78 | Administrator profile picture | Administrator uploads a profile picture | Behaved as expected | Pass |
| TC-79 | Administrator profile picture | The picture replaces the initials in the sidebar and top bar | Behaved as expected | Pass |
| TC-80 | Administrator profile picture | The stored picture is served as an image | Behaved as expected | Pass |
| TC-81 | Administrator profile picture | A script disguised as a .png picture is rejected | Behaved as expected | Pass |
| TC-82 | Administrator profile picture | Technician uploads and removes a profile picture | Behaved as expected | Pass |
| TC-83 | Administrator profile picture | Removing the picture restores the initials and deletes the file | Behaved as expected | Pass |
| TC-84 | Administrator profile picture | Customer uploads a profile picture shown in the panel | Behaved as expected | Pass |
| TC-85 | Site settings | Site Settings is refused to a technician | Behaved as expected | Pass |
| TC-86 | Site settings | Site Settings shows the current values | Behaved as expected | Pass |
| TC-87 | Site settings | An invalid colour and an unsafe link are rejected | Behaved as expected | Pass |
| TC-88 | Site settings | Administrator saves new site settings | Behaved as expected | Pass |
| TC-89 | Site settings | Home page uses the new name, headline, colour and social link | Behaved as expected | Pass |
| TC-90 | Site settings | Administrator uploads a site logo | Behaved as expected | Pass |
| TC-91 | Site settings | The logo replaces the standard mark on public pages | Behaved as expected | Pass |
| TC-92 | Site settings | A script disguised as a logo is rejected | Behaved as expected | Pass |
| TC-93 | Site settings | Removing the logo and restoring the settings returns the site to its original look | Behaved as expected | Pass |
| TC-94 | Report accuracy | Completed services report leaves out a job that is saved but unfinished | Behaved as expected | Pass |
| TC-95 | Report accuracy | Technician activity report counts each completed charge exactly once | Behaved as expected | Pass |
| TC-96 | Report accuracy | Service charges report agrees with the completed services register | Behaved as expected | Pass |
| TC-97 | Report accuracy | No completion date is shown for a job still in progress | Behaved as expected | Pass |

**Summary: 97 cases executed, 97 passed, 0 failed.**

---

## 5.6 System Results

The system was implemented in full, and all ninety-seven checks of the regression suite pass. Three defects in the reports and in the display of completion dates were found by comparison with known sample data; they were corrected and retested, as described in Section 5.4.5. The results are summarised below in terms of what was delivered and what was demonstrated.

**What was delivered.** A complete, installable web application comprising seventy PHP source files, a design-system stylesheet, a client script, a seventeen-table MySQL database with enforced referential integrity, a one-step installer with upgrade scripts for earlier installations, a one-minute welcome video, and an automated regression suite. The three role modules were delivered in full: twenty administrator screens, nine technician screens and seven customer screens, together with five public pages, three authentication screens, a permission-checked document download script and three AJAX endpoints. Every functional requirement stated in Section 4.2.1 — thirty-nine administrator, twenty technician, nineteen customer and ten public requirements — is implemented.

**Functional results demonstrated by testing.**

*The service request life cycle operates end to end.* A request submitted by a customer was assigned by an administrator, executed and recorded by a technician, completed, and then seen by the customer with its full repair record and charge — in a single continuous run with no manual intervention in the data. This is the central claim of the system and it was demonstrated rather than asserted.

*Records are centralised and retrievable.* Every request carries a unique service number, and search by service number, customer name, e-mail address, telephone number, service location or on-site contact number returned the correct record. Retrieval that Section 3.5.9 described as requiring sequential reading of paper registers was reduced to a query returning in under a second.

*Technician workload is visible at the point of assignment.* The assignment screen presented each technician annotated with open and completed job counts, and those counts updated correctly as the tested job moved through its life cycle. The information whose absence caused problem 6 of Section 3.6 is now present at the moment the decision is made.

*The life cycle cannot be short-circuited.* An attempt to mark a request completed before any repair record existed was refused with an explanatory message, as was an attempt to set a status requiring an assignment where none existed. The integrity of the record is enforced by the system rather than by staff discipline.

*Reports are produced on demand.* All four administrative reports and the technician's personal report were generated over a date range, each with derived measures — status counts, turnaround days, per-technician totals, daily charge minima, maxima and averages — and each printable. The report preparation that Section 3.5.8 described as not, in practice, being performed is now a matter of selecting two dates. The service requests report agreed with the sample data in every figure. The completed services, technician activity and service charges reports did so after the corrections described in Section 5.4.5, and their totals are now checked by the regression suite (TC-94 to TC-96).

*Access is controlled by role and by ownership.* Every cross-role access attempt was refused: technician to administrator pages, customer to administrator pages, customer to technician pages. A technician requesting a job belonging to another technician was refused and the attempt logged. Unauthenticated requests to protected pages and to the AJAX endpoints were refused.

*Credentials are protected.* Passwords and security answers are stored only as bcrypt hashes. Sign-in with a wrong password was refused with a message identical to that given for an unknown account. Password change required the current password; password recovery required the security answer; and the recovered password worked on the next sign-in.

*Forged and unauthenticated requests are rejected.* A submission carrying a forged CSRF token was rejected with HTTP 403. The public tracking page returned progress information while withholding the customer's e-mail address.

*Documents stay with the job, and only the right people see them.* A customer uploaded a warranty card and attached a photograph of the fault to a request; the assigned technician uploaded a service report and a staff-only inspection note. The customer saw the report but not the staff-only note, and a download of the note by the customer was refused; a different customer could download none of the files; the administrator saw all of them. A PHP script renamed `invoice.pdf` was rejected because its content did not match its extension, a `.php` file was rejected outright, an attempt to attach a file to another customer's request was refused, and a direct request for the private document folder was answered with HTTP 403 by the web server.

*The public website is managed from the panel.* An image uploaded to the gallery appeared on the home page and disappeared when deleted; a past contract recorded with two photographs appeared on the public Past Contracts page with its photo viewer, and deleting it removed both the entry and its image files. The default welcome video was served correctly with a duration of exactly one minute.

*Identity and pictures are managed without programming.* The administrator changed the site name, tagline, brand colour, headline and a social-media link and uploaded a logo; the public pages immediately showed the new name, the highlighted headline, the new colour, the Facebook icon and the logo in place of the standard mark. An invalid colour and a `javascript:` link were rejected, a script disguised as a logo was rejected, a technician was refused the Site Settings screen, and removing the logo and restoring the settings returned the site to its original appearance. Each role uploaded a profile picture, which replaced the initials in the panel and was served as an image; removing it restored the initials and deleted the file.

**Non-functional results.** All seventy source files parse without error. Pages rendered within the two-second target on the local deployment. The interface was inspected at desktop width (1366 pixels) and at phone width (375 pixels): at phone width the document was exactly as wide as the screen, with no sideways scrolling; the sidebar slid in over the page and remained fixed at the top of the screen while the page beneath was scrolled; and wide tables scrolled within their own containers. Scroll animations completed on every element and are disabled for users who request reduced motion. The application derives its own base URL at runtime and functions correctly from a folder whose name contains a space. No external service is required: Bootstrap, Bootstrap Icons, jQuery, AOS, the typeface and the welcome video are all served from the application itself.

**What was not demonstrated.** Three things, stated plainly. First, no user acceptance testing has been conducted with the organisation's staff or customers, so no claim is made about how readily they will adopt the system. Second, no measurement of the organisation's operational performance before and after deployment has been made, so the improvements in turnaround and administrative effort discussed in Section 5.7 are expected outcomes rather than observed ones. Third, the system has been tested on a local XAMPP deployment and not under sustained multi-user load on a production host.

---

## 5.7 Discussion of Results

### 5.7.1 Results against the objectives

**Table 5.7: Achievement of Specific Objectives**

| Objective | How it was pursued | Evidence | Status |
|---|---|---|---|
| 1. Examine the existing processes | System study of the service cycle from first contact to filing, documented in Section 3.5 across ten operational areas | Chapter Three, Section 3.5; Figure 3.1 | Achieved |
| 2. Identify the challenges of the manual system | Fourteen problems analysed by nature, cause, organisational effect and customer effect | Chapter Three, Section 3.6; Table 3.1 | Achieved |
| 3. Design and implement a web-based system | Requirements derived from the identified problems; DFDs, use case model, ERD and database design produced; system implemented in PHP and MySQL and verified | Chapters Four and Five; 97 of 97 system tests passed | Achieved |
| 4. Enable customers to submit and track requests online | Customer module with self-registration, structured request form, unique service number, status timeline, request history and public tracking | Sections 4.3.4, 5.3.3; TC-15 to TC-24, TC-36, TC-53, TC-54 | Achieved |
| 5. Facilitate technician and assignment management by administrators | Technician records with specialisation and account control; assignment against visible workload; status control with guard conditions | Sections 4.3.2, 5.3.4, 5.3.5; TC-25 to TC-35 | Achieved |
| 6. Generate reports and maintain a centralised database | Seventeen-table normalised database with enforced referential integrity, keeping each job's documents with its record; four administrative reports and one technician report over any date range | Sections 4.6, 4.7, 5.2.3, 5.3.4; TC-46 to TC-49, TC-53 to TC-66, TC-94 to TC-96 | Achieved |

All six specific objectives were achieved. The sixth was achieved only after the calculation errors described in Section 5.4.5 had been found and corrected. The general objective — to implement a system that improves service delivery, enhances operational efficiency and facilitates effective management of repair and maintenance activities — was achieved to the extent that a working system delivering those capabilities now exists and has been verified. Whether the organisation realises the improvement in practice depends on deployment and adoption, which Section 6.6 addresses.

### 5.7.2 Results against the research questions

**RQ1 — How are repair and maintenance processes currently carried out?** Answered in Section 3.5. The processes are manual: requests arrive verbally by telephone or personal visit and are written into chronologically ordered registers without a standard form or reference number; assignment is verbal and made from recollection; work is performed without any record created at the time; charges are set informally and communicated verbally; completion is reported verbally and sometimes annotated; and retrieval requires sequential reading of registers.

**RQ2 — What challenges are associated with the manual system?** Answered in Section 3.6. Fourteen problems were identified, and their common root is that operational information is captured inconsistently, stored in a form that cannot be searched or aggregated, and visible only to whoever holds the paper.

**RQ3 — How can a web-based system be designed and implemented to automate these operations?** Answered by Chapters Four and Five and demonstrated by the implementation. A three-layer architecture with PHP in the application layer and MySQL in the data layer, structured around a five-state service request life cycle, with role-separated modules over a single normalised database. Ninety-seven system tests confirm that the design was realised.

**RQ4 — In what ways can the system enable customers to submit and track requests online?** Through self-registration establishing an authenticated identity; a structured, validated request form; a unique service number issued on acceptance; a dashboard of totals by status; a filterable request history; a four-stage progress timeline showing the assigned technician; visibility of the repair record and charge on completion; the ability to cancel a request not yet started; and a public tracking page usable without signing in. Customers can also attach warranty cards, receipts and photographs of the fault to their requests, so the technician sees the problem before arriving. Test cases TC-15 to TC-24, TC-36 and TC-53 to TC-54 confirm these in operation.

**RQ5 — How can the system facilitate technician and assignment management?** By maintaining technician records including specialisation and account state; by presenting, at the moment of assignment, each technician's current open and completed job counts, so allocation is made on evidence rather than recollection; by recording who assigned each job, to whom, when and with what instruction; by permitting reassignment while a job remains open; and by refusing to delete a technician holding service history. Test cases TC-25 to TC-35 confirm the assignment and repair path.

**RQ6 — To what extent can the system generate accurate reports and maintain a centralised database?** To a substantial extent. The database holds all operational data in seventeen normalised tables with foreign key constraints, and the five reports are computed directly from the transaction records rather than from separately maintained tallies, so there is no second set of figures that can drift out of agreement with the first. The calculation errors found in three of the reports were corrected, and their totals now agree with the stored records (Section 5.4.5). Two qualifications apply: the reports cover requests, completed services, technician activity and charges, and do not extend to profitability, since costs are not captured; and accuracy depends on technicians recording their work, which is an organisational discipline rather than a technical guarantee.

### 5.7.3 Results against the identified problems

Each of the fourteen problems of Section 3.6 is addressed by an implemented and tested capability. Structured, validated forms replace unstructured handwriting (P1). A centralised database with deletion guards replaces vulnerable single-copy paper (P2). Indexed search on six fields replaces sequential reading (P3). A master customer register with unique e-mail addresses replaces repeated part-records (P4). Direct online submission at any hour replaces the chain of human handovers (P5). Assignment against visible workload replaces recollection (P6). A five-state life cycle with recorded transitions replaces the invisible "out" state (P7). A shared written record — fault description, assignment instruction, administrator remark, repair record and the documents attached to the job — replaces undocumented conversation (P8). Date-range reports replace manual tallying (P9). Customer dashboards, history and tracking replace the closed record (P10). Dashboard counts and reports replace impression (P11). Hashing, role and ownership checks, prepared statements, CSRF tokens, session control and an audit log replace unprotected paper (P12). The technician activity report replaces assessment by opinion (P13). Automation of recording, routing, counting and searching replaces clerical labour (P14).

Two of these deserve a qualification. The remedy for P5 removes the delay in *processing* a request, not the delay in *performing* the work, which remains bounded by technician availability. The remedy for P13 supplies the data on which performance can be assessed; whether it is used fairly is a management matter, not a system property.

### 5.7.4 Results in relation to the literature

The findings connect to Chapter Two at four points.

**Consistency with the evidence on computerised maintenance management.** Beniacoub et al. (2021) found, in a low-resource African setting, that computerising maintenance records raised monthly interventions from four to three hundred and fifty and reduced average corrective response time from one hundred and six days to twenty-six. The mechanism they identify — visibility of outstanding work, and a record that makes response time measurable — is exactly the mechanism implemented here through the request life cycle and the turnaround measure in the completed services report. Their result cannot be claimed for this study, since no before-and-after measurement has been made at Two Brothers Refrigeration Repairing Center, but it establishes that the improvement sought is realistic and identifies turnaround as the measure by which the organisation should judge it.

**Confirmation of the requirements-derivation approach.** Lopes et al. (2016) argued that requirements for a maintenance system should be derived from documented analysis of current practice rather than from a generic feature list. This study followed that method, and Table 3.2 records the resulting traceability: every requirement in Section 4.2.1 carries a reference to the problem it addresses. The consequence is a system with no unused features, which matters directly for the adoption concern below.

**Confirmation of the fit argument for a purpose-built system.** Meira et al. (2020) demonstrated that fit between product and organisational need is the decisive criterion in selecting a maintenance system, and Section 2.5 found that commercial products fail that test for a small Liberian repair enterprise on cost, functional breadth, training burden, external data hosting and — most consistently — the absence of a customer-facing request and tracking facility. The implemented system inverts that profile: it is narrower than any commercial product, incurs no licensing cost, keeps data under the organisation's control, and places customer visibility at the centre. This is the study's principal contribution against the research gap identified in Section 2.6.

**The adoption risk identified by the literature remains open.** Wienker et al. (2016) found that computerised maintenance systems fail predominantly through inadequate change management, insufficient training and failure to align procedures with the system — not through technical defect. Nothing in the testing reported here speaks to that risk, and Achieng and Malatji (2022) reinforce the point: digital adoption among sub-Saharan African SMEs is constrained by economic and socio-technical factors rather than by technology availability. The system's technical correctness is therefore necessary but not sufficient, and the recommendations in Section 6.6 treat training, procedural discipline and management commitment as part of the deliverable rather than as optional extras.

---

## 5.8 Chapter Summary

This chapter described how the design of Chapter Four was built with PHP, MySQL and Bootstrap on the XAMPP stack, and presented the working screens of the public website and of the customer, administrator and technician modules. Testing at unit, integration and system level showed that the service request life cycle operates from submission to completion, that each role sees only what it is entitled to see, and that invalid, forged and unauthorised requests are refused; the automated checks passed on two separate installations. Comparison with sample data revealed three calculation and display defects, which were corrected and are now covered by the suite, all ninety-seven checks of which pass. User acceptance testing has been designed but not yet carried out. Chapter Six draws the conclusions of the study and makes recommendations.
