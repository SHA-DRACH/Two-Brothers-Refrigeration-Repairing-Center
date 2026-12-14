# CHAPTER FIVE

# SYSTEM IMPLEMENTATION, TESTING AND RESULTS

## 5.1 Introduction

Chapter Four presented the design of the Air Conditioner Repair and Maintenance Management System. This chapter shows that design realised. It describes the environment in which the system was built and the way the code is organised, presents the implemented screens, reports the testing carried out, and discusses the results against the objectives, research questions, identified problems and reviewed literature.

Testing that a system behaves correctly is a matter of observation and can be reported as fact; this chapter does so, and the figures given are the figures produced by the tests actually executed. Claims about how the system will change the organisation's performance in daily use are a different kind of claim, and cannot be established by testing alone. Where such claims are made they are identified as expected outcomes and are grounded either in the properties of the system that were tested or in the findings of the literature reviewed in Chapter Two. **No user acceptance data, no interview, no questionnaire and no organisational performance measurement has been fabricated.**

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
| UI framework | Bootstrap (self-hosted) | 5.3.3 | Responsive grid and components |
| Client scripting | JavaScript, jQuery (self-hosted) | 3.7.1 | Interaction and DOM manipulation |
| Test automation | Node.js (built-in `fetch`) | 20+ | End-to-end regression suite (`tests/regression-test.mjs`) |
| Browsers | Chrome, Firefox, Edge, Opera | current | Compatibility testing |

**Why this stack.** PHP and MySQL were selected for reasons that follow directly from the case organisation's circumstances rather than from technical preference. Both are free and open source, so the organisation incurs no licensing cost — decisive for an enterprise of this size, and the principal weakness identified in the commercial alternatives reviewed in Section 2.5. Both run on the XAMPP stack, which installs as a single package and requires no server administration expertise.

### 5.2.2 Code Organisation

The application comprises seventy PHP files organised by responsibility.

Configuration and the database layer are held in `config/`, shared code and layouts in `includes/`, the role modules in `auth/`, `admin/`, `technician/` and `customer/`, the asynchronous endpoints in `ajax/`, uploaded files in `uploads/`, the schema in `database/` and the regression suite in `tests/`.

Every database access goes through one of five helpers — `q()`, `fetchOne()`, `fetchAll()`, `fetchValue()` and `countRows()` — each of which takes bound parameters, which is what makes the guarantee in Section 4.10 verifiable by inspection.

### 5.2.3 Database Implementation

The seventeen tables designed in Section 4.7 were created through the script `database/acrms.sql`, which the installer executes. Figure 5.1 shows the installed database in phpMyAdmin. All the tables use the InnoDB engine, so the foreign keys of Section 4.6 are enforced by the database itself, and all use the `utf8mb4` character set.

**Figure 5.1: The acrms database after installation, showing its seventeen tables in phpMyAdmin**

![Figure](figures/ui-database.png)

### 5.2.4 Implementation Sequence

The system was built in the order in which its parts depend on one another. The database schema was created first, since every module reads from it. The three role modules were then implemented in the order in which data flows through them — customer request submission, administrator assignment, technician recording — so that each could be tested against real data produced by the preceding one.

### 5.2.5 Deployment

Installation requires the project folder to be placed in the web root, Apache and MySQL to be started, and `install.php` to be opened once in a browser. The installer creates the database, builds all seventeen tables, loads the reference data — eleven brands and ten service types — creates the page content, and seeds an administrator, three technician accounts and one demonstration customer. The only configuration a deployer must consider is the database password in `config/config.php`, and the `APP_DEBUG` flag, which must be turned off before the system leaves the development machine.

## 5.3 Implemented System Interfaces

This section presents the screens of the working system, grouped by the people who use them. The screenshots were captured on 13 December 2026 from a test copy of the system. **Every customer, request, document, contract and charge that appears in them is fictitious sample data** supplied for demonstration; none describes a real customer or a real job of the organisation.

### 5.3.1 Public Website

**Public home page.** A full-screen hero section, shown in Figure 5.2, opens the page: the background is a slideshow of the images uploaded by the administrator, cross-fading every six and a half seconds with indicator bars for manual control, beneath a dark gradient that keeps the headline legible over any photograph.

The **services** section of Figure 5.3 lists the service types maintained by the administrator, each leading to the booking form.

The **welcome video** section, shown in Figure 5.4, offers a sixty-second introduction to the centre, its services, the four-step request process and online tracking. It plays only when the visitor chooses to play it, so that no data is consumed unasked.

<!-- pair -->

**Figure 5.2: Home page with the request-tracking card**

![Figure](figures/ui-home-hero.png)

**Figure 5.3: Services section of the home page**

![Figure](figures/ui-home-services.png)

**Past contracts.** Completed contracts published by the administrator appear on the page shown in Figure 5.5, filterable by sector. Selecting a contract opens its photographs in a viewer.

<!-- pair -->

**Figure 5.4: Welcome video section of the home page**

![Figure](figures/ui-home-video.png)

**Figure 5.5: Public Past Contracts page with a sample entry**

![Figure](figures/ui-contracts-public.png)

**Request tracking.** A customer who has a service number may follow a request without signing in. The page in Figure 5.6 shows the progress of the request as a four-step indicator above a timeline. The customer's name, e-mail address and telephone number are withheld, because a service number may be seen by other people.

**Contact.** The Contact Us page of Figure 5.7 carries the centre's contact details beside an enquiry form. The details shown are the placeholders supplied with the system, to be replaced by the organisation before the site is made public.

<!-- pair -->

**Figure 5.6: Public request tracking page**

![Figure](figures/ui-track.png)

**Figure 5.7: Contact Us page with the enquiry form**

![Figure](figures/ui-contact.png)

### 5.3.2 Sign-in, Registration and Password Recovery

A single sign-in page, shown in Figure 5.8, serves all three roles, with a pill selector for Customer, Technician and Administrator. Failure produces one message — that the e-mail address or password is incorrect — regardless of whether the account exists, so the form cannot be used to discover accounts.

**Registration page.** The registration page of Figure 5.9 is open to customers only. The e-mail field checks availability by AJAX as it is typed and reports the result inline; the confirmation field reports whether the passwords match as they are typed.

<!-- pair -->

**Figure 5.8: Sign-in page with the role switch**

![Figure](figures/ui-login.png)

**Figure 5.9: Customer registration page**

![Figure](figures/ui-register.png)

**Password recovery.** A user who has forgotten a password selects the account type, gives the registered e-mail address and the answer to the security question, and chooses a new password on the page shown in Figure 5.10. The answer is compared with a stored hash, so neither the old password nor the answer can be read by anyone.

**Figure 5.10: Password recovery page**

![Figure](figures/ui-forgot.png)

### 5.3.3 Customer Module

**Customer dashboard.** The customer dashboard of Figure 5.11 presents a welcome banner with the two actions customers most often need — *New service request* and *Upload a document* — six statistic cards, the total charged, the five most recent requests with status and assigned technician, the customer's documents, and a legend explaining what each status means — included because the status vocabulary is the system's principal communication with the customer and cannot be assumed to be self-evident.

**Figure 5.11: Customer dashboard**

![Figure](figures/ui-customer-dashboard.png)

**Service request form.** The form in Figure 5.12 is grouped into four labelled sections — equipment, service location and contact, the problem, and preferred appointment — so that a long form reads as four short ones. Fields are pre-filled from the customer's profile.

**My Requests.** Figure 5.13 shows the customer's complete history, which may be filtered by status and date.

<!-- pair -->

**Figure 5.12: Service request form**

![Figure](figures/ui-new-request.png)

**Figure 5.13: My Requests screen with the customer’s request history**

![Figure](figures/ui-customer-requests.png)

**Request detail.** Figure 5.14 shows a completed request. The progress panel records each stage, and the customer can read the work performed, the parts used, the charge, the technician's recommendation and the technician's contact details.

**Profile management.** One shared screen, shown for a customer in Figure 5.15, serves all three roles, rendering the fields appropriate to each, with a *Profile picture* card above the account summary.

<!-- pair -->

**Figure 5.14: A completed request as seen by the customer**

![Figure](figures/ui-customer-request.png)

**Figure 5.15: My Profile screen with a sample profile picture**

![Figure](figures/ui-profile.png)

### 5.3.4 Administrator Module

**Administrator dashboard.** On the dashboard shown in Figure 5.16 a greeting banner opens the screen, stating how many requests are waiting for a technician and offering *Assign now*, *Upload document* and *Reports* actions.

**Figure 5.16: Administrator dashboard**

![Figure](figures/ui-admin-dashboard.png)

**Service request management.** The administrator's list, shown in Figure 5.17, carries a filter bar for status, date range and keyword, and a table with the service number, customer, service and brand, location, technician, status badge, charge and date.

The detail screen of Figure 5.18 places the request and repair record on the left and the customer record, assignment panel and status panel on the right. The technician selector shows each technician's open and completed counts inline in the option text, so the workload information is present at the moment of decision rather than a screen away.

<!-- pair -->

**Figure 5.17: Service request list with filters**

![Figure](figures/ui-admin-requests.png)

**Figure 5.18: Service request detail with the assignment and status panels**

![Figure](figures/ui-admin-request.png)

**Technicians.** Figure 5.19 shows the screen on which technician accounts are created and maintained.

**Registered customers.** The list in Figure 5.20 gives every customer's contact details and number of requests, and may be searched by name, e-mail address, telephone number or city.

<!-- pair -->

**Figure 5.19: Technician management screen**

![Figure](figures/ui-admin-technicians.png)

**Figure 5.20: Registered customers**

![Figure](figures/ui-admin-customers.png)

**Brands and service types.** The two catalogues from which customers choose are maintained on the screens of Figures 5.21 and 5.22. Each entry shows how many requests refer to it, and an entry in use cannot be deleted.

<!-- pair -->

**Figure 5.21: Air conditioner brand management**

![Figure](figures/ui-admin-brands.png)

**Figure 5.22: Service type management**

![Figure](figures/ui-admin-service-types.png)

**Completed services.** Figure 5.23 shows the register of finished work — what was done, by whom, with which parts and at what charge — which may be filtered by completion date and technician.

**Search.** The search screen returns matching requests while the administrator is still typing, without reloading the page. In Figure 5.24 the word *Sinkor* has found every request from that community.

<!-- pair -->

**Figure 5.23: Completed services register**

![Figure](figures/ui-admin-completed.png)

**Figure 5.24: Live search by service location**

![Figure](figures/ui-admin-search.png)

**Reports.** A control bar selects the report and the date range; a summary panel of derived figures sits above a detail table; a footer records who generated the report and when. Figure 5.25 shows the service requests report, whose summary counts the requests in each state, and Figure 5.26 the completed services report. The latter agrees with the register of Figure 5.23: both show three completed services, and a job on which the technician has saved a record but not finished is left out of both.

<!-- pair -->

**Figure 5.25: Service requests report for a chosen date range**

![Figure](figures/ui-report-requests.png)

**Figure 5.26: Completed services report for a chosen date range**

![Figure](figures/ui-report-completed.png)

### 5.3.5 Technician Module

**Technician dashboard.** On the dashboard of Figure 5.27 a greeting banner states how many jobs are open and offers *Upload report* and *My jobs* actions.

**Assigned services.** Figure 5.28 lists only the jobs assigned to the technician who is signed in.

<!-- pair -->

**Figure 5.27: Technician dashboard**

![Figure](figures/ui-tech-dashboard.png)

**Figure 5.28: Assigned services**

![Figure](figures/ui-tech-assigned.png)

**Technician service update.** The screen in Figure 5.29 places the job detail on the left and the repair record form on the right. The form offers two distinct submit actions — *Save progress* and *Complete this service* — with a sentence beneath explaining the difference, because the distinction between saving and closing is exactly the kind of consequence that is easy to misjudge.

**My Reports.** The technician may produce a personal report for any period, as in Figure 5.30, showing the jobs assigned, completed and still open, the charges recorded and a breakdown by service type.

<!-- pair -->

**Figure 5.29: Service update screen with the repair record form**

![Figure](figures/ui-tech-update.png)

**Figure 5.30: Technician’s personal activity report**

![Figure](figures/ui-tech-report.png)

### 5.3.6 Document Management

The Documents screen of each role places the upload panel beside the document list. The upload panel is built around a drop zone: a file may be dragged onto it or chosen by clicking, after which the zone shows the file's name and size and proposes a title from the file name.

Figure 5.31 shows the customer's own documents. Figure 5.32 shows the documents attached to one request, where the inspection note marked *Staff only* is hidden from the customer. Figure 5.33 shows the administrator's view of every document in the system.

<!-- pair -->

**Figure 5.31: Customer’s My Documents screen with the upload drop zone**

![Figure](figures/ui-customer-documents.png)

**Figure 5.32: Documents panel on a service request, showing a staff-only file**

![Figure](figures/ui-request-documents.png)

**Figure 5.33: Administrator’s Documents screen**

![Figure](figures/ui-admin-documents.png)

### 5.3.7 Website Content and Settings

**Pages and enquiries.** The text and contact details of the About Us and Contact Us pages are edited on the screen of Figure 5.34. Messages sent through the contact form arrive in the list of Figure 5.35, where the administrator marks them as read or deletes them.

<!-- pair -->

**Figure 5.34: Manage Pages screen**

![Figure](figures/ui-admin-pages.png)

**Figure 5.35: Enquiries received through the contact form**

![Figure](figures/ui-admin-enquiries.png)

**Home page media and past contracts.** Hero images, gallery photographs and the welcome video are managed on three tabs of the Home Page Media screen, of which Figure 5.36 shows the last. The Past Contracts screen of Figure 5.37 records each contract together with its photographs.

<!-- pair -->

**Figure 5.36: Home Page Media screen, Welcome video tab**

![Figure](figures/ui-admin-media.png)

**Figure 5.37: Past Contracts management screen**

![Figure](figures/ui-admin-contracts.png)

**Site Settings.** The settings screen of Figure 5.38 holds the logo, browser icon, site name, tagline, brand colour, home page text and social-media links.

**Figure 5.38: Site Settings screen**

![Figure](figures/ui-admin-settings.png)

### 5.3.8 Use on a Mobile Phone

Because most Liberian users reach the internet by mobile (Kemp, 2024), every screen was built to work at phone width. Figure 5.39 shows the home page at 390 pixels wide, where the columns stack and the menu collapses to a button. Figure 5.40 shows the administrator panel with its sidebar opened over the page.

<!-- pair -->

**Figure 5.39: Home page at phone width (390 pixels)**

![Figure](figures/ui-home-mobile.png)

**Figure 5.40: Administrator panel on a phone, with the sidebar opened**

![Figure](figures/ui-panel-mobile.png)

## 5.4 System Testing

Testing was designed at four levels, progressing from the smallest units of behaviour to the system as a whole. The approach followed the standard verification and validation sequence: unit testing to confirm that individual functions behave as specified, integration testing to confirm that modules work together, system testing to confirm that the complete application satisfies its requirements, and user acceptance testing to confirm that it satisfies its intended users.

### 5.4.1 Unit Testing

Unit testing examined individual functions and single-page behaviours in isolation, with particular attention to boundary values and invalid input.

Table 5.2 lists the principal units tested; every case gave the result shown.

**Table 5.2: Unit Test Summary**

| Unit under test | Cases exercised | Result |
|---|---|---|
| E-mail validation (`isValidEmail`) | Well-formed address; missing `@`; missing domain; empty string | Valid accepted; all invalid forms rejected |
| Date validation (`isValidDate`) | Real date; 31 February; malformed string; empty | Only calendar-valid dates accepted |
| Password policy (`passwordProblem`) | Seven characters; eight letters only; eight digits only; eight mixed | Only the mixed eight-character password accepted |
| Output escaping (`e`) | String containing `<script>`, quotation marks and ampersand | All rendered as text; no markup interpreted |
| CSRF token generation and comparison | Matching token; altered token; absent token | Only the matching token accepted; comparison timing-safe |
| Password hashing and verification | Hash then verify correct password; verify wrong password | Correct verified; incorrect rejected; hash differs on each generation |
| File validation (`storeUpload`) | Valid PDF; valid PNG and JPEG; PHP script renamed `.pdf`; `.php` file; file over the size limit; no file chosen | Valid files stored under a random name; disguised script rejected because its content does not match its extension; `.php` rejected by the allow-list; oversize and missing files rejected with a message |
| Document access rule (`canAccessDocument`) | Administrator; uploader; owning customer; customer with a staff-only file; assigned technician; unrelated customer and technician | Access granted to the administrator, uploader, owning customer and assigned technician; refused for staff-only files to the customer and to every unrelated account |

### 5.4.2 Integration Testing

Integration testing examined the interfaces between modules — the points at which one module's output becomes another's input, and where the manual system's handovers used to fail.

Twenty-three interfaces were verified and all passed. The principal ones are listed in Table 5.3.

**Table 5.3: Integration Test Summary**

| Integration point | What was verified |
| --- | --- |
| Registration → Authentication | An account created through the registration form can immediately be used to sign in |
| Authentication → Role modules | A session established for a role admits the holder to that role's pages and to no other |
| Customer request → Administrator list | A request submitted by a customer appears in the administrator's pending list without further action |
| Administrator assignment → Technician list | A request assigned to a technician appears in that technician's assigned jobs |
| Assignment → Request status | Assigning a technician moves the request from New to Assigned in the same transaction |
| Completion → Customer view | Completing a service makes the work performed and the charge visible to the customer who owns the request |
| Technician upload → Customer view | A service report uploaded by the technician appears on the customer's request; a file marked staff-only does not |
| Document list → Download | Every listed document downloads for those entitled to it, and the download is refused for anyone else even when the document number is known |

### 5.4.3 System Testing

System testing exercised the complete application through its HTTP interface, driving it as a browser does — issuing GET and POST requests, carrying session cookies, extracting and returning CSRF tokens, uploading files as multipart form data, and following redirects. The tests are automated in the regression suite `tests/regression-test.mjs`, which can be re-run at any time with the command `node tests/regression-test.mjs` and writes its results to `tests/last-run.json`.

**Result: 93 checks executed, 93 passed, 0 failed** (final run of 21 October 2026, against the local XAMPP deployment).

### 5.4.4 User Acceptance Testing

**The acceptance procedure is defined below and is ready to be executed. It has not yet been carried out with the staff and customers of Two Brothers Refrigeration Repairing Center, and no acceptance results are therefore reported.**

The system is installed on the organisation's computer with a working internet connection. Each participant is given a short orientation — no more than fifteen minutes — and then asked to perform the tasks belonging to their role without assistance. An observer records whether each task was completed, whether help was required, how long it took, and any comment the participant offers. Participants comprise the administrator or proprietor, each technician, and a small number of willing customers.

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

The regression suite, then of ninety-three checks, was run again on 13 December 2026 against a fresh installation on a second computer, under Windows 10 with Apache 2.4.71, PHP 8.3.37 and MariaDB 10.11.19. All ninety-three checks passed, and all seventy PHP files again parsed without error.

The sample data was then loaded, and the figures shown on the screens were compared with figures calculated directly from the database. This comparison found three defects that the suite had not detected, because its report checks (TC-46 to TC-49) confirmed that each report was displayed and not that its totals were correct.

**Table 5.5: Defects Found by Comparing the Screens with the Sample Data**

| ID | Where | What was observed | Cause | Correction made |
|---|---|---|---|---|
| D1 | Administrator reports: completed services, technician activity, service charges | Four services reported as completed where three were; the fourth was still in progress | A technician's saved but unfinished record already carries a date in the completion field, and the report queries did not check the status of the request | The three reports include only requests whose status is Completed |
| D2 | Technician activity report | Charges of LRD 28,600 shown for a technician whose two jobs total LRD 14,300, and LRD 5,000 for one whose charges total LRD 2,500 | Assignments and repair records were joined in one query, so each charge was counted once for every assignment the technician held | Assignments and charges are totalled separately before being joined |
| D3 | Public tracking page; request detail screens of the customer and the administrator | A completion date shown for a job still in progress | The same early date as in D1 | The date is shown only when the status is Completed; otherwise the screen reads *Not yet completed* |

The defects affected what was calculated for display and not what was stored: the underlying requests, assignments and charges were correct throughout.

**All three defects were corrected, and the correction was tested.** Four checks, TC-94 to TC-97, were added to the suite. They create a second job for the same technician, save a charge against it without completing it, and compare the totals of the three reports with the register of completed services. The four checks were first run against the uncorrected system, where all four failed, which confirms that they detect the defects; after the correction all four passed.

**Result: 97 checks executed, 97 passed, 0 failed** (13 December 2026), both on a fresh installation and on an installation loaded with the sample data.

## 5.5 Test Cases

The suite now contains ninety-seven cases, each run through the HTTP interface. Table 5.6 groups them by area. The individual cases are held in `tests/regression-test.mjs`, and each run writes the result of every case to `tests/last-run.json`.

**Table 5.6: System Test Cases by Area**

| Area | Cases | What was tested | Passed |
|---|---|---|---|
| Public pages | TC-01 to TC-07 | Every public page and the home page media load | 7 of 7 |
| Authentication pages and access guards | TC-08 to TC-14 | Sign-in pages load; visitors cannot open protected pages | 7 of 7 |
| Registration and sign-in | TC-15 to TC-18 | Registration, wrong password refused, customer sign-in | 4 of 4 |
| CSRF protection | TC-19 | A forged token is refused | 1 of 1 |
| Service request workflow | TC-20 to TC-36 | A request from submission to assignment, repair, completion and customer view | 17 of 17 |
| Cross-role authorisation | TC-37 to TC-40 | Each role is refused the pages and records of the others | 4 of 4 |
| AJAX endpoints | TC-41 to TC-45 | Counters, live search and e-mail check, limited by role | 5 of 5 |
| Reports and administrator screens | TC-46 to TC-52 | All reports and remaining screens load without error | 7 of 7 |
| Document uploads | TC-53 to TC-66 | Upload, access rules, staff-only files and refusal of disguised files | 14 of 14 |
| Home page media and past contracts | TC-67 to TC-72 | Images and contracts appear on, and are removed from, the public site | 6 of 6 |
| Password management and sign-out | TC-73 to TC-77 | Password change, recovery and sign-out | 5 of 5 |
| Administrator profile picture | TC-78 to TC-84 | Profile pictures for each role are uploaded, shown and removed | 7 of 7 |
| Site settings | TC-85 to TC-93 | Name, colour, text and logo are changed and restored; unsafe values refused | 9 of 9 |
| Report accuracy | TC-94 to TC-97 | Report totals agree with the register of completed services | 4 of 4 |

**Summary: 97 cases executed, 97 passed, 0 failed.**

## 5.6 System Results

The system was implemented in full, and all ninety-seven checks of the regression suite pass. Three defects in the reports and in the display of completion dates were found by comparison with known sample data; they were corrected and retested, as described in Section 5.4.5.

*The service request life cycle operates end to end.* A request submitted by a customer was assigned by an administrator, executed and recorded by a technician, completed, and then seen by the customer with its full repair record and charge — in a single continuous run with no manual intervention in the data.

*The life cycle cannot be short-circuited.* An attempt to mark a request completed before any repair record existed was refused with an explanatory message, as was an attempt to set a status requiring an assignment where none existed.

*Reports are produced on demand.* The service requests report agreed with the sample data in every figure. The completed services, technician activity and service charges reports did so after the corrections described in Section 5.4.5, and their totals are now checked by the regression suite (TC-94 to TC-96).

*Documents stay with the job, and only the right people see them.* A customer uploaded a warranty card and attached a photograph of the fault to a request; the assigned technician uploaded a service report and a staff-only inspection note. The customer saw the report but not the staff-only note, and a download of the note by the customer was refused; a different customer could download none of the files; the administrator saw all of them.

**What was not demonstrated.** Three things, stated plainly. First, no user acceptance testing has been conducted with the organisation's staff or customers, so no claim is made about how readily they will adopt the system. Second, no measurement of the organisation's operational performance before and after deployment has been made, so the improvements in turnaround and administrative effort discussed in Section 5.7 are expected outcomes rather than observed ones. Third, the system has been tested on a local XAMPP deployment and not under sustained multi-user load on a production host.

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

All six specific objectives were achieved. The sixth was achieved only after the calculation errors described in Section 5.4.5 had been found and corrected. Whether the organisation realises the improvement in practice depends on deployment and adoption, which Section 6.6 addresses.

### 5.7.2 Results against the research questions

**RQ1 — How are repair and maintenance processes currently carried out?** Answered in Section 3.5. The processes are manual: requests, assignment, charges and completion are handled verbally or written into chronological registers, without a standard form or a reference number.

**RQ2 — What challenges are associated with the manual system?** Answered in Section 3.6. Fourteen problems were identified, and their common root is that operational information is captured inconsistently, stored in a form that cannot be searched or aggregated, and visible only to whoever holds the paper.

**RQ3 — How can a web-based system be designed and implemented to automate these operations?** Answered by Chapters Four and Five and demonstrated by the implementation. Ninety-seven system tests confirm that the design was realised.

**RQ4 — In what ways can the system enable customers to submit and track requests online?** Through self-registration establishing an authenticated identity; a structured, validated request form; a unique service number issued on acceptance; a dashboard of totals by status; a filterable request history; a four-stage progress timeline showing the assigned technician; visibility of the repair record and charge on completion; the ability to cancel a request not yet started; and a public tracking page usable without signing in.

**RQ5 — How can the system facilitate technician and assignment management?** By maintaining technician records including specialisation and account state; by presenting, at the moment of assignment, each technician's current open and completed job counts, so allocation is made on evidence rather than recollection; by recording who assigned each job, to whom, when and with what instruction; by permitting reassignment while a job remains open; and by refusing to delete a technician holding service history.

**RQ6 — To what extent can the system generate accurate reports and maintain a centralised database?** To a substantial extent. The database holds all operational data in seventeen normalised tables with foreign key constraints, and the five reports are computed directly from the transaction records rather than from separately maintained tallies, so there is no second set of figures that can drift out of agreement with the first. The calculation errors found in three of the reports were corrected, and their totals now agree with the stored records (Section 5.4.5). Two qualifications apply: the reports cover requests, completed services, technician activity and charges, and do not extend to profitability, since costs are not captured; and accuracy depends on technicians recording their work, which is an organisational discipline rather than a technical guarantee.

### 5.7.3 Results against the identified problems

Each of the fourteen problems of Section 3.6 is addressed by an implemented and tested capability, as set out in Table 3.2.

The remedy for P5 removes the delay in *processing* a request, not the delay in *performing* the work, which remains bounded by technician availability. The remedy for P13 supplies the data on which performance can be assessed; whether it is used fairly is a management matter, not a system property.

### 5.7.4 Results in relation to the literature

**Consistency with the evidence on computerised maintenance management.** Beniacoub et al. (2021) found, in a low-resource African setting, that computerising maintenance records raised monthly interventions from four to three hundred and fifty and reduced average corrective response time from one hundred and six days to twenty-six. Their result cannot be claimed for this study, since no before-and-after measurement has been made at Two Brothers Refrigeration Repairing Center, but it establishes that the improvement sought is realistic and identifies turnaround as the measure by which the organisation should judge it.

**Confirmation of the requirements-derivation approach.** Lopes et al. (2016) argued that requirements for a maintenance system should be derived from documented analysis of current practice rather than from a generic feature list. This study followed that method, and Table 3.2 records the resulting traceability: every requirement in Section 4.2.1 carries a reference to the problem it addresses.

**Confirmation of the fit argument for a purpose-built system.** Meira et al. (2020) demonstrated that fit between product and organisational need is the decisive criterion in selecting a maintenance system, and Section 2.5 found that commercial products fail that test for a small Liberian repair enterprise on cost, functional breadth, training burden, external data hosting and — most consistently — the absence of a customer-facing request and tracking facility.

**The adoption risk identified by the literature remains open.** Wienker et al. (2016) found that computerised maintenance systems fail predominantly through inadequate change management, insufficient training and failure to align procedures with the system — not through technical defect. Nothing in the testing reported here speaks to that risk, and Achieng and Malatji (2022) reinforce the point: digital adoption among sub-Saharan African SMEs is constrained by economic and socio-technical factors rather than by technology availability.

## 5.8 Chapter Summary

This chapter described how the design of Chapter Four was built with PHP, MySQL and Bootstrap on the XAMPP stack, and presented the working screens of the public website and of the customer, administrator and technician modules. Testing at unit, integration and system level showed that the service request life cycle operates from submission to completion, that each role sees only what it is entitled to see, and that invalid, forged and unauthorised requests are refused; the automated checks passed on two separate installations. Comparison with sample data revealed three calculation and display defects, which were corrected and are now covered by the suite, all ninety-seven checks of which pass. User acceptance testing has been designed but not yet carried out.

