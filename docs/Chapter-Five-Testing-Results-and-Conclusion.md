# CHAPTER FIVE

# SYSTEM TESTING, RESULTS, CONCLUSION AND RECOMMENDATIONS

## 5.1 Introduction

Chapter Four presented the design and implementation of the Air Conditioner Repair and Maintenance Management System. This chapter establishes whether the system actually works, whether it does what the study set out to make it do, and what should follow from the work.

The chapter reports the testing carried out on the implemented system, presents the results obtained, discusses those results against the objectives, research questions, identified problems and reviewed literature, states the conclusions of the study, and offers recommendations to the case organisation and to those who will use, administer or extend the system.

A word on the standard of evidence applied here. Testing that a system behaves correctly is a matter of observation and can be reported as fact; this chapter does so, and the figures given are the figures produced by the tests actually executed. Claims about how the system will change the organisation's performance in daily use are a different kind of claim, and cannot be established by testing alone. Where such claims are made they are identified as expected outcomes and are grounded either in the properties of the system that were tested or in the findings of the literature reviewed in Chapter Two. **No user acceptance data, no interview, no questionnaire and no organisational performance measurement has been fabricated.** Section 5.2.4 sets out the user acceptance testing procedure and criteria as a defined, executable protocol whose results must be recorded when the organisation carries it out; the corresponding entries are marked for completion rather than filled with invented findings.

---

## 5.2 System Testing

Testing was conducted at four levels, progressing from the smallest units of behaviour to the system as a whole. The approach followed the standard verification and validation sequence: unit testing to confirm that individual functions behave as specified, integration testing to confirm that modules work together, system testing to confirm that the complete application satisfies its requirements, and user acceptance testing to confirm that it satisfies its intended users.

Two testing strategies were combined. **White-box testing** was applied where the internal logic mattered — validation routines, guard conditions on the request life cycle, authorisation checks — and test cases were selected to exercise each branch. **Black-box testing** was applied to the system as a whole, driving it through its HTTP interface exactly as a user's browser would, with no reference to internal structure. The system-level results reported in Section 5.3 were produced by black-box testing of this kind.

### 5.2.1 Unit Testing

Unit testing examined individual functions and single-page behaviours in isolation, with particular attention to boundary values and invalid input.

**Table 5.1: Unit Test Summary**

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
| Syntax check, all source files | 53 PHP files | 53 of 53 parsed without error |

### 5.2.2 Integration Testing

Integration testing examined the interfaces between modules — the points at which one module's output becomes another's input, and where the manual system's handovers used to fail.

**Table 5.2: Integration Test Summary**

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

### 5.2.3 System Testing

System testing exercised the complete application through its HTTP interface, driving it as a browser does — issuing GET and POST requests, carrying session cookies, extracting and returning CSRF tokens, and following redirects. Seventy-two checks were executed across nine areas: public pages, access guards, registration, authentication, CSRF protection, the full service workflow, cross-role authorisation, the AJAX endpoints, reporting, and password management.

The complete workflow was exercised end to end in a single continuous run: a customer registered, signed in, and submitted a service request; the request was tracked publicly by its service number; the administrator signed in, found the request in the pending list, and assigned it to a technician; the technician signed in, opened the job, saved a repair record with a service charge, and completed the service; and the customer then viewed the completed repair record and the charge.

**Result: 72 checks executed, 72 passed, 0 failed.** The detailed cases are presented in Section 5.3.

### 5.2.4 User Acceptance Testing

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
| UAT-15 | All | Overall usability | Participant rates the system usable for daily work | *[to be recorded]* |

**Acceptance threshold.** The system should be regarded as accepted when at least thirteen of the fifteen criteria are met without assistance, and when no participant reports being unable to complete a task belonging to their own role.

---

## 5.3 Test Cases

The table below documents the system-level test cases executed against the running application. Every case was run through the HTTP interface. "Actual result" records what the system did when the case was executed.

**Table 5.3: System Test Cases**

| ID | Module | Test description | Expected result | Actual result | Status |
|---|---|---|---|---|---|
| TC-01 | Public | Request the home page | Page renders with brands and service types | Rendered; HTTP 200 | Pass |
| TC-02 | Public | Request the About Us page | Administrator-maintained content displayed | Rendered; HTTP 200 | Pass |
| TC-03 | Public | Request the Contact Us page | Content and enquiry form displayed | Rendered; HTTP 200 | Pass |
| TC-04 | Public | Request the tracking page | Tracking form displayed | Rendered; HTTP 200 | Pass |
| TC-05 | Auth | Request the sign-in page | Role selector and form displayed | Rendered; HTTP 200 | Pass |
| TC-06 | Auth | Request the registration page | Registration form displayed | Rendered; HTTP 200 | Pass |
| TC-07 | Auth | Request the password recovery page | Recovery form displayed | Rendered; HTTP 200 | Pass |
| TC-08 | Security | Request `admin/index.php` while not signed in | Redirected to sign-in | Redirected to `auth/login.php` | Pass |
| TC-09 | Security | Request `technician/index.php` while not signed in | Redirected to sign-in | Redirected to `auth/login.php` | Pass |
| TC-10 | Security | Request `customer/index.php` while not signed in | Redirected to sign-in | Redirected to `auth/login.php` | Pass |
| TC-11 | Registration | Register with valid details and an unused e-mail address | Account created; confirmation shown | Account created; "account has been created" | Pass |
| TC-12 | Auth | Sign in as the newly registered customer | Customer dashboard displayed | Redirected to `customer/index.php`; name shown | Pass |
| TC-13 | Auth | Sign in with a correct e-mail address and wrong password | Rejected with a non-specific message | "The e-mail address or password you entered is incorrect" | Pass |
| TC-14 | Security | Submit a form with a forged CSRF token | Request rejected | HTTP 419, "Security check failed" | Pass |
| TC-15 | Request | Open the service request form | Brands and service types populated from the catalogue | Both populated | Pass |
| TC-16 | Request | Submit a complete, valid service request | Request stored; unique service number issued | Stored; service number `TB-2026-644294` issued | Pass |
| TC-17 | Public | Track the request by its service number | Progress displayed | Service number and progress displayed | Pass |
| TC-18 | Security | Confirm the public tracking page does not disclose the customer's e-mail address | Address absent from the response | Absent | Pass |
| TC-19 | Auth | Sign in as administrator | Administrator dashboard displayed | Redirected to `admin/index.php` | Pass |
| TC-20 | Admin | View requests filtered to status New | The new request appears | Appears | Pass |
| TC-21 | Admin | Open the request detail screen | Full detail displayed | Displayed | Pass |
| TC-22 | Admin | Assign the request to a technician | Assignment stored; status becomes Assigned | "has been assigned"; status changed | Pass |
| TC-23 | Admin | Attempt to set status Completed before a repair record exists | Refused with an explanatory message | "cannot be marked completed…" | Pass |
| TC-24 | Auth | Sign in as technician | Technician dashboard displayed | Redirected to `technician/index.php` | Pass |
| TC-25 | Technician | View assigned services | The assigned request appears | Appears | Pass |
| TC-26 | Technician | Open the assigned job | Job detail and repair form displayed | Displayed | Pass |
| TC-27 | Technician | Save a repair record without completing | Record stored; job remains open | "progress on … has been saved" | Pass |
| TC-28 | Technician | Complete the service | Completion date recorded; status Completed | "has been completed" | Pass |
| TC-29 | Security | Request an administrator page while signed in as technician | Redirected to the technician's own area | Redirected to `technician/` | Pass |
| TC-30 | Security | Request an administrator page while signed in as customer | Redirected to the customer's own area | Redirected to `customer/` | Pass |
| TC-31 | Security | Request a technician page while signed in as customer | Redirected to the customer's own area | Redirected to `customer/` | Pass |
| TC-32 | Customer | View the completed request | Work performed and parts used visible | "Run capacitor" visible in the record | Pass |
| TC-33 | Customer | Confirm the service charge is visible | Charge displayed and correctly formatted | Charge displayed as recorded | Pass |
| TC-34 | AJAX | Request administrator dashboard statistics | JSON returned with request counts | `{"ok":true,…}` with counts | Pass |
| TC-35 | AJAX | Request dashboard statistics as customer | Figures scoped to that customer | Role reported as `customer` | Pass |
| TC-36 | AJAX | Search requests by service number as administrator | Matching request returned | Returned | Pass |
| TC-37 | Security | Request the search endpoint while not signed in | Refused | HTTP 401 | Pass |
| TC-38 | AJAX | Check availability of an e-mail address already registered | Reported unavailable | `available: false` | Pass |
| TC-39 | Security | Probe an administrator e-mail address while not signed in | Refused | HTTP 403 | Pass |
| TC-40 | Reports | Generate the service requests report | Report renders with counts by status | Rendered; HTTP 200 | Pass |
| TC-41 | Reports | Generate the completed services report | Report renders with turnaround and totals | Rendered; HTTP 200 | Pass |
| TC-42 | Reports | Generate the technician activity report | Report renders per technician | Rendered; HTTP 200 | Pass |
| TC-43 | Reports | Generate the service charges report | Report renders summarised by day | Rendered; HTTP 200 | Pass |
| TC-44–55 | Admin | Load each of the twelve remaining administrator screens | Each renders without error | All twelve rendered; HTTP 200 | Pass |
| TC-56–62 | Technician | Load each of the seven technician screens | Each renders without error | All seven rendered; HTTP 200 | Pass |
| TC-63–67 | Customer | Load each of the five customer screens | Each renders without error | All five rendered; HTTP 200 | Pass |
| TC-68 | Auth | Change password after supplying the correct current password | Password replaced | "password has been changed" | Pass |
| TC-69 | Auth | Recover a password using the security answer | Password replaced | "password has been reset" | Pass |
| TC-70 | Auth | Sign in with the recovered password | Access granted | Redirected to `customer/index.php` | Pass |
| TC-71 | Auth | Sign out | Returned to the sign-in page | Redirected to `auth/login.php` | Pass |
| TC-72 | Security | Request a protected page after signing out | Redirected to sign-in | Redirected to `auth/login.php` | Pass |

**Summary: 72 cases executed, 72 passed, 0 failed.**

---

## 5.4 System Results

The system was implemented in full and performed as specified in every test executed. The results are summarised below in terms of what was delivered and what was demonstrated.

**What was delivered.** A complete, installable web application comprising fifty-three PHP source files, a stylesheet, a client script, a twelve-table MySQL database with enforced referential integrity, and a one-step installer. The three role modules were delivered in full: sixteen administrator screens, seven technician screens and six customer screens, together with four public pages, four authentication screens and three AJAX endpoints. Every functional requirement stated in Section 4.2.1 — thirty-three administrator, seventeen technician, sixteen customer and four public requirements — is implemented.

**Functional results demonstrated by testing.**

*The service request life cycle operates end to end.* A request submitted by a customer was assigned by an administrator, executed and recorded by a technician, completed, and then seen by the customer with its full repair record and charge — in a single continuous run with no manual intervention in the data. This is the central claim of the system and it was demonstrated rather than asserted.

*Records are centralised and retrievable.* Every request carries a unique service number, and search by service number, customer name, e-mail address, telephone number, service location or on-site contact number returned the correct record. Retrieval that Section 3.5.9 described as requiring sequential reading of paper registers was reduced to a query returning in under a second.

*Technician workload is visible at the point of assignment.* The assignment screen presented each technician annotated with open and completed job counts, and those counts updated correctly as the tested job moved through its life cycle. The information whose absence caused problem 6 of Section 3.6 is now present at the moment the decision is made.

*The life cycle cannot be short-circuited.* An attempt to mark a request completed before any repair record existed was refused with an explanatory message, as was an attempt to set a status requiring an assignment where none existed. The integrity of the record is enforced by the system rather than by staff discipline.

*Reports are produced on demand.* All four administrative reports and the technician's personal report were generated over a date range, each with derived measures — status counts, turnaround days, per-technician totals, daily charge minima, maxima and averages — and each printable. The report preparation that Section 3.5.8 described as not, in practice, being performed is now a matter of selecting two dates.

*Access is controlled by role and by ownership.* Every cross-role access attempt was refused: technician to administrator pages, customer to administrator pages, customer to technician pages. A technician requesting a job belonging to another technician was refused and the attempt logged. Unauthenticated requests to protected pages and to the AJAX endpoints were refused.

*Credentials are protected.* Passwords and security answers are stored only as bcrypt hashes. Sign-in with a wrong password was refused with a message identical to that given for an unknown account. Password change required the current password; password recovery required the security answer; and the recovered password worked on the next sign-in.

*Forged and unauthenticated requests are rejected.* A submission carrying a forged CSRF token was rejected with HTTP 419. The public tracking page returned progress information while withholding the customer's e-mail address.

**Non-functional results.** All fifty-three source files parse without error. Pages rendered within the two-second target on the local deployment. The interface adapts from mobile width upward, with the sidebar collapsing to a slide-over panel and wide tables scrolling within their own containers. The application derives its own base URL at runtime and functions correctly from a folder whose name contains a space. No external dependency is required other than the content delivery network supplying Bootstrap and jQuery.

**What was not demonstrated.** Three things, stated plainly. First, no user acceptance testing has been conducted with the organisation's staff or customers, so no claim is made about how readily they will adopt the system. Second, no measurement of the organisation's operational performance before and after deployment has been made, so the improvements in turnaround and administrative effort discussed in Section 5.5 are expected outcomes rather than observed ones. Third, the system has been tested on a local XAMPP deployment and not under sustained multi-user load on a production host.

---

## 5.5 Discussion of Results

### 5.5.1 Results against the objectives

**Table 5.5: Achievement of Specific Objectives**

| Objective | How it was pursued | Evidence | Status |
|---|---|---|---|
| 1. Examine the existing processes | System study of the service cycle from first contact to filing, documented in Section 3.5 across ten operational areas | Chapter Three, Section 3.5; Figure 3.1 | Achieved |
| 2. Identify the challenges of the manual system | Fourteen problems analysed by nature, cause, organisational effect and customer effect | Chapter Three, Section 3.6; Table 3.1 | Achieved |
| 3. Design and implement a web-based system | Requirements derived from the identified problems; DFDs, use case model, ERD and database design produced; system implemented in PHP and MySQL and verified | Chapter Four; 72 of 72 system tests passed | Achieved |
| 4. Enable customers to submit and track requests online | Customer module with self-registration, structured request form, unique service number, status timeline, request history and public tracking | Sections 4.3.4, 4.9; TC-11 to TC-18, TC-32, TC-33 | Achieved |
| 5. Facilitate technician and assignment management by administrators | Technician records with specialisation and account control; assignment against visible workload; status control with guard conditions | Sections 4.3.2, 4.3.3; TC-19 to TC-23 | Achieved |
| 6. Generate reports and maintain a centralised database | Twelve-table normalised database with enforced referential integrity; four administrative reports and one technician report over any date range | Sections 4.6, 4.7; TC-40 to TC-43 | Achieved |

All six specific objectives were achieved. The general objective — to implement a system that improves service delivery, enhances operational efficiency and facilitates effective management of repair and maintenance activities — was achieved to the extent that a working system delivering those capabilities now exists and has been verified. Whether the organisation realises the improvement in practice depends on deployment and adoption, which Section 5.7 addresses.

### 5.5.2 Results against the research questions

**RQ1 — How are repair and maintenance processes currently carried out?** Answered in Section 3.5. The processes are manual: requests arrive verbally by telephone or personal visit and are written into chronologically ordered registers without a standard form or reference number; assignment is verbal and made from recollection; work is performed without any record created at the time; charges are set informally and communicated verbally; completion is reported verbally and sometimes annotated; and retrieval requires sequential reading of registers.

**RQ2 — What challenges are associated with the manual system?** Answered in Section 3.6. Fourteen problems were identified, and their common root is that operational information is captured inconsistently, stored in a form that cannot be searched or aggregated, and visible only to whoever holds the paper.

**RQ3 — How can a web-based system be designed and implemented to automate these operations?** Answered by Chapter Four and demonstrated by the implementation. A three-layer architecture with PHP in the application layer and MySQL in the data layer, structured around a five-state service request life cycle, with role-separated modules over a single normalised database. Seventy-two system tests confirm that the design was realised.

**RQ4 — In what ways can the system enable customers to submit and track requests online?** Through self-registration establishing an authenticated identity; a structured, validated request form; a unique service number issued on acceptance; a dashboard of totals by status; a filterable request history; a four-stage progress timeline showing the assigned technician; visibility of the repair record and charge on completion; the ability to cancel a request not yet started; and a public tracking page usable without signing in. Test cases TC-11 to TC-18 and TC-32 to TC-33 confirm these in operation.

**RQ5 — How can the system facilitate technician and assignment management?** By maintaining technician records including specialisation and account state; by presenting, at the moment of assignment, each technician's current open and completed job counts, so allocation is made on evidence rather than recollection; by recording who assigned each job, to whom, when and with what instruction; by permitting reassignment while a job remains open; and by refusing to delete a technician holding service history. Test cases TC-19 to TC-23 confirm the assignment path.

**RQ6 — To what extent can the system generate accurate reports and maintain a centralised database?** To a substantial extent. The database holds all operational data in twelve normalised tables with foreign key constraints, and the five reports are computed directly from the transaction records rather than from separately maintained tallies, which is what makes them accurate by construction. Two qualifications apply: the reports cover requests, completed services, technician activity and charges, and do not extend to profitability, since costs are not captured; and accuracy depends on technicians recording their work, which is an organisational discipline rather than a technical guarantee.

### 5.5.3 Results against the identified problems

Each of the fourteen problems of Section 3.6 is addressed by an implemented and tested capability. Structured, validated forms replace unstructured handwriting (P1). A centralised database with deletion guards replaces vulnerable single-copy paper (P2). Indexed search on six fields replaces sequential reading (P3). A master customer register with unique e-mail addresses replaces repeated part-records (P4). Direct online submission at any hour replaces the chain of human handovers (P5). Assignment against visible workload replaces recollection (P6). A five-state life cycle with recorded transitions replaces the invisible "out" state (P7). A shared written record — fault description, assignment instruction, administrator remark, repair record — replaces undocumented conversation (P8). Date-range reports replace manual tallying (P9). Customer dashboards, history and tracking replace the closed record (P10). Dashboard counts and reports replace impression (P11). Hashing, role and ownership checks, prepared statements, CSRF tokens, session control and an audit log replace unprotected paper (P12). The technician activity report replaces assessment by opinion (P13). Automation of recording, routing, counting and searching replaces clerical labour (P14).

Two of these deserve a qualification. The remedy for P5 removes the delay in *processing* a request, not the delay in *performing* the work, which remains bounded by technician availability. The remedy for P13 supplies the data on which performance can be assessed; whether it is used fairly is a management matter, not a system property.

### 5.5.4 Results in relation to the literature

The findings connect to Chapter Two at four points.

**Consistency with the evidence on computerised maintenance management.** Beniacoub et al. (2021) found, in a low-resource African setting, that computerising maintenance records raised monthly interventions from four to three hundred and fifty and reduced average corrective response time from one hundred and six days to twenty-six. The mechanism they identify — visibility of outstanding work, and a record that makes response time measurable — is exactly the mechanism implemented here through the request life cycle and the turnaround measure in the completed services report. Their result cannot be claimed for this study, since no before-and-after measurement has been made at Two Brothers Refrigeration Repairing Center, but it establishes that the improvement sought is realistic and identifies turnaround as the measure by which the organisation should judge it.

**Confirmation of the requirements-derivation approach.** Lopes et al. (2016) argued that requirements for a maintenance system should be derived from documented analysis of current practice rather than from a generic feature list. This study followed that method, and Table 3.2 records the resulting traceability: every requirement in Section 4.2.1 carries a reference to the problem it addresses. The consequence is a system with no unused features, which matters directly for the adoption concern below.

**Confirmation of the fit argument for a purpose-built system.** Meira et al. (2020) demonstrated that fit between product and organisational need is the decisive criterion in selecting a maintenance system, and Section 2.5 found that commercial products fail that test for a small Liberian repair enterprise on cost, functional breadth, training burden, external data hosting and — most consistently — the absence of a customer-facing request and tracking facility. The implemented system inverts that profile: it is narrower than any commercial product, incurs no licensing cost, keeps data under the organisation's control, and places customer visibility at the centre. This is the study's principal contribution against the research gap identified in Section 2.6.

**The adoption risk identified by the literature remains open.** Wienker et al. (2016) found that computerised maintenance systems fail predominantly through inadequate change management, insufficient training and failure to align procedures with the system — not through technical defect. Nothing in the testing reported here speaks to that risk, and Achieng and Malatji (2022) reinforce the point: digital adoption among sub-Saharan African SMEs is constrained by economic and socio-technical factors rather than by technology availability. The system's technical correctness is therefore necessary but not sufficient, and the recommendations in Section 5.7 treat training, procedural discipline and management commitment as part of the deliverable rather than as optional extras.

---

## 5.6 Conclusion

This study set out to implement an Air Conditioner Repair and Maintenance Management System for Two Brothers Refrigeration Repairing Center, Liberia, in order to improve service delivery, enhance operational efficiency and facilitate effective management of repair and maintenance activities.

The study began from the observation that the organisation manages its repair operations through manual, paper-based and verbal procedures. Examination of those procedures — covering the receipt of customer requests, the recording of customer information, the processing of service requests, technician assignment, the repair process, the setting of charges, the recording of completion, reporting, record retrieval and communication — established that the system is workable at small scale but degrades as the business grows. Fourteen specific weaknesses were identified and analysed: manual record keeping, loss and damage of records, difficulty of retrieval, data duplication, delayed processing, inefficient assignment, limited tracking, poor communication, difficult reporting, limited customer access to status, limited management information, data security exposure, difficulty monitoring technician performance, and rising administrative workload. The analysis established that these are information problems rather than technical or personnel problems, and that they therefore call for an information system.

The literature reviewed supported this diagnosis and shaped the response. Management Information Systems theory supplied the framework: operational transactions captured in a single authoritative repository and returned to management as ordered information. Empirical studies of computerised maintenance management established that such systems produce large improvements in responsiveness, including in low-resource African settings, and that requirements should be derived from analysis of existing practice. Analysis of existing commercial systems established that none fits a small Liberian repair enterprise, principally on cost, functional breadth and the general absence of any customer-facing facility — the research gap that this study addresses.

A web-based system was then designed and implemented. Its design was expressed in the standard analysis models: data flow diagrams at context, first and second levels; a use case model covering three authenticated actors and the public visitor; and an entity relationship diagram over twelve entities with primary keys, foreign keys, cardinalities and referential actions specified. The physical database was designed table by table in third normal form. A three-layer architecture separated presentation, application logic and data. The system was implemented in PHP 8 over MySQL, with HTML, CSS, JavaScript, AJAX, jQuery and Bootstrap in the presentation layer, on the XAMPP stack.

The implemented system provides an administrator module supporting dashboard monitoring, brand and service type management, technician management, request assignment against visible workload, status control, completed-service review, customer management, page content management, search and five report types; a technician module supporting the viewing of assigned work, the recording of repair activity and charges, status progression, completion, personal reporting and search; and a customer module supporting self-registration, online request submission, status tracking, request history and access to completed repair records and charges. Access to every module is controlled by authenticated sessions, hashed credentials, role and ownership checks, server-side validation, prepared statements, CSRF tokens and an audit trail.

Testing was conducted at four levels. Unit testing verified the validation, escaping, hashing, token and formatting routines against valid, invalid and boundary input. Integration testing verified sixteen interfaces between modules. System testing exercised the complete application through its HTTP interface across seventy-two checks covering public pages, access guards, registration, authentication, CSRF protection, the full service workflow from submission through assignment and repair to completion, cross-role authorisation, the AJAX endpoints, reporting and password management. All seventy-two passed. A user acceptance protocol of fifteen criteria has been defined and is ready for execution with the organisation's staff and customers; it has not yet been carried out, and no acceptance findings are claimed.

**The six specific objectives were achieved.** The existing processes were examined and documented; the challenges of the manual system were identified and analysed; a web-based system was designed and implemented; customers can submit and track requests online; administrators can manage technicians and assignments efficiently and on the basis of visible evidence; and accurate reports are generated from a centralised database.

The study's contribution is twofold. For Two Brothers Refrigeration Repairing Center it provides a working system, at no licensing cost and under the organisation's own control, that replaces fragmented paper records with a single searchable database, gives customers continuous visibility of their requests, gives management an evidence base for allocating work and assessing performance, and reduces report preparation from a manual exercise to the selection of a date range. For the wider field it provides a documented case of information systems implementation in a small customer-facing repair enterprise in Liberia — a class of organisation that the computerised maintenance management literature has largely overlooked — together with a transferable design that applies, with modest modification, to generator servicing, plumbing, electrical contracting, appliance repair and equipment maintenance generally.

Three limitations bound these conclusions. The system depends on internet connectivity, which reaches roughly thirty per cent of Liberia's population. Its effect on the organisation's actual performance has not been measured, because it has not yet been deployed in daily operation. And its acceptance by the people who must use it has not been tested. The first is inherent in the chosen architecture and was accepted at the outset; the second and third are the natural next stage of the work, and Section 5.7 sets out how to undertake it.

---

## 5.7 Recommendations

### 5.7.1 To Two Brothers Refrigeration Repairing Center

**Complete the organisational information before deployment.** Chapter Three carries verification markers wherever an organisational fact was unavailable — the year of establishment, the founders, the legal form, staff numbers, the exact address, and whether the organisation has official mission and vision statements. These should be supplied and the report completed. The About Us and Contact Us pages ship with placeholder contact details that must be replaced through the page management screen before the system is made publicly available.

**Deploy on a hosted server rather than a single office computer.** The system's principal benefit to customers — the ability to submit and track requests from their own devices — requires that it be reachable from outside the premises. A modest shared hosting account providing PHP 8 and MySQL is sufficient. Obtain a TLS certificate so that traffic is encrypted; the session cookie is already configured to set its secure flag automatically when HTTPS is present.

**Run the system alongside the paper records for a transition period.** For the first four to eight weeks, record each request in both systems. This protects against loss during the change and gives staff confidence in the new records before the old ones are set aside. Set a definite date at which the paper register is retired, and hold to it — an indefinite parallel run doubles the workload permanently and is the most common way such transitions fail.

**Make use of the system a condition of the work, not an option.** Wienker et al. (2016) found that implementation failure in computerised maintenance management stems from weak change management rather than from technical defect. If some requests are recorded in the system and others are handled verbally, the database becomes partial and the reports become misleading — at which point staff reasonably stop trusting them. Every request must enter the system, and every completed job must be recorded before it is regarded as closed.

**Train every user, and appoint one person as system owner.** Half a day of structured training for the administrator, and an hour for each technician, is sufficient for the functions provided. One person — most naturally the proprietor or senior administrator — should hold responsibility for the administrator account, for adding and disabling technician accounts, and for keeping the brand and service type catalogues current.

**Establish a backup routine before the system carries real data.** Export the `acrms` database daily through phpMyAdmin or `mysqldump`, and keep at least one copy off the premises. The centralised database removes the risk of losing one register; it introduces the risk of losing everything at once if it is never backed up. Test a restore at least once, so that the procedure is known to work.

**Use the reports.** The technician activity report and the completed services report exist to be read, not merely to be available. Reviewing them monthly will show which service types dominate demand, how turnaround is trending, how work is distributed among technicians, and what is being charged — none of which the organisation could previously see. Treat average turnaround as the headline measure of whether the system is delivering its intended benefit.

**Measure the change.** Before deployment, record for one month how long it takes to retrieve a past service record, how long report preparation takes, and how long the average job takes from report to completion. Repeat the measurement three months after deployment. This converts the expected outcomes discussed in Section 5.5 into observed ones, and gives the organisation evidence of its own improvement.

### 5.7.2 To system administrators

Change the seeded administrator password immediately on first sign-in, and require each technician to change theirs. Set `APP_DEBUG` to `false` in `config/config.php` before the system leaves the development machine; leaving it true displays internal error detail and prints the demonstration credentials on the sign-in page. Delete `install.php` once installation is complete, since it can rebuild the database and destroy all data. Disable rather than delete accounts when staff leave, so that service history is preserved. Keep the brand and service type catalogues current, since they determine what customers can select. Review the enquiry list regularly, as the contact form sends no notification. Review the activity log periodically for repeated failed sign-ins against any account.

### 5.7.3 To technicians

Record the work at the time it is done, not from memory at the end of the week; the value of the record depends on its accuracy. Describe the diagnosis as well as the repair, since the next technician to attend that unit will read it. Record parts used, so that recurring component failures become visible. Enter the charge accurately, since it is what the customer sees and what the reports total. Use *Save progress* when a job is interrupted — for a part, for instance — rather than leaving it unrecorded, so that the organisation can see why the job is open. Mark work as started when arriving on site, since this is what tells the customer and the administrator that the job is under way. Keep the specialisation field on the profile current, as the administrator uses it when assigning work.

### 5.7.4 To customers

Register once and use the same account for every request, so that a service history accumulates against your equipment. Describe the fault as fully as possible — when it began, what the unit does or fails to do, any unusual sound, smell or leak — since the technician plans the visit from that description. Give a service location detailed enough to be found without a telephone call, and a contact number that will be answered on the day. Retain the service number issued on submission; it is the fastest way to identify a request in any enquiry. Check the status online before telephoning. Cancel a request that is no longer needed while it is still unstarted, so that the technician's time is not wasted.

### 5.7.5 To future developers and researchers

Read Chapter Three before changing anything: each feature exists in response to an identified problem, and Table 3.2 records which. Preserve the security conventions — every query through the bound-parameter helpers, every output through the escaping helper, every state-changing form carrying a CSRF token, every protected page beginning with a role guard — since these are effective only if applied uniformly. Extend the audit log rather than removing it. Researchers wishing to build on this work should conduct the user acceptance protocol of Section 5.2.4, undertake the before-and-after measurement recommended above, and consider a comparative study across several small repair enterprises, which would establish whether the design transfers as expected.

---

## 5.8 Suggestions for Future Development

The following capabilities are **not** part of the current implementation and are proposed as future work. They are listed in the order in which they would most benefit the organisation.

**SMS notification.** The single most valuable addition. Liberia has cellular connections equivalent to 87.1 per cent of its population against internet penetration of about 30.1 per cent (Kemp, 2024), so a text message reaches customers the web interface cannot. Notifying the customer when a technician is assigned, when work begins and when a service is completed would remove most remaining status enquiries and would extend the system's benefit to customers who never sign in. Integration with a local mobile network aggregator would be required.

**E-mail notification.** The same events delivered by electronic mail, together with a copy of the completed service record. This would also permit conventional password recovery by e-mail link, replacing the security-question mechanism that the present system uses because no mail infrastructure exists.

**Mobile application.** A native Android application for technicians would allow job details to be carried into the field, work to be recorded where connectivity is intermittent, and records to be synchronised when a connection returns — addressing directly the internet dependence acknowledged in Section 1.6.2. Photographs of the unit before and after the repair could be attached from the device camera.

**Online payment.** The system records charges but does not settle them. Integration with a Liberian mobile money service would allow customers to pay from the request detail screen, with the payment recorded against the service. This would extend the reports from charges recorded to revenue collected, and would surface outstanding balances.

**Spare parts inventory.** Parts used are presently recorded as free text. A stock module holding parts, quantities, reorder levels and supplier details, linked to the repair record so that stock is decremented as parts are consumed, would prevent the delays caused by discovering on site that a component is unavailable, and would make the true cost of each repair calculable.

**Automated preventive maintenance reminders.** The system manages requests initiated by customers. A scheduling module holding each customer's equipment with its service interval, raising a reminder when a service falls due, would convert part of the organisation's work from reactive to planned. Given the measured rate at which unmaintained cooling performance degrades (Fenaughty, 2018), this would deliver a demonstrable benefit to customers and a predictable revenue stream to the organisation.

**GPS technician tracking.** Recording the technician's location while on assignment would allow the administrator to assign the nearest available technician and to give customers a realistic arrival estimate. This carries privacy implications for staff and should be introduced only with their agreement and a clear policy on retention.

**Advanced analytics.** With sufficient accumulated data: demand patterns by month and by area, failure rates by brand and by model, technician performance trends, and profitability by service type once costs are captured. These would support decisions on staffing, pricing and the equipment brands the centre chooses to specialise in.

**Predictive maintenance.** The longest-term possibility. With a sufficient history of faults, service intervals and equipment ages, the likelihood of failure for a given unit could be estimated and maintenance scheduled before it occurs. This depends on data the system is only now beginning to accumulate, and should be regarded as a direction rather than a near-term plan.

**Customer feedback and rating.** A short rating and comment captured after each completed service would give management a direct measure of satisfaction to set alongside the operational measures the reports already provide, and would complete the feedback loop that Management Information Systems theory identifies as essential to a functioning information system.
