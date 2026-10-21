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
| File validation (`storeUpload`) | Valid PDF; valid PNG and JPEG; PHP script renamed `.pdf`; `.php` file; file over the size limit; no file chosen | Valid files stored under a random name; disguised script rejected because its content does not match its extension; `.php` rejected by the allow-list; oversize and missing files rejected with a message |
| Document access rule (`canAccessDocument`) | Administrator; uploader; owning customer; customer with a staff-only file; assigned technician; unrelated customer and technician | Access granted to the administrator, uploader, owning customer and assigned technician; refused for staff-only files to the customer and to every unrelated account |
| Multiple file input (`uploadedFileList`) | Two images and one rejected file in one submission | Each file validated independently; valid files stored, the invalid one reported by name |
| Colour shading (`shadeHex`) and theme output (`siteThemeStyle`) | Default blue; a custom colour; an invalid value | No style emitted for the default; lighter and darker shades derived for a custom colour; invalid values never written into the page |
| Settings defaults (`site`, `siteSettings`) | Empty settings table; table absent; one value saved | Every key falls back to its default; a saved value overrides only its own key |
| Syntax check, all source files | 70 PHP files | 70 of 70 parsed without error |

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
| Customer upload → Technician and administrator | A photograph attached by the customer to a request appears on the assigned technician's job and in the administrator's documents | Passed |
| Technician upload → Customer view | A service report uploaded by the technician appears on the customer's request; a file marked staff-only does not | Passed |
| Document list → Download | Every listed document downloads for those entitled to it, and the download is refused for anyone else even when the document number is known | Passed |
| Home Page Media → Public site | An image uploaded to the gallery appears on the home page, and disappears when deleted | Passed |
| Past Contracts → Public site | A contract with photographs appears on the public Past Contracts page; deleting it removes it and its image files | Passed |
| Profile picture → Panel header | A picture uploaded on My Profile replaces the initials in the sidebar and top bar for every role, and removing it restores them | Passed |
| Site Settings → Every page | A new name, tagline, colour, headline, social link and logo saved by the administrator appear on the public pages; restoring the values restores the original look | Passed |

### 5.2.3 System Testing

System testing exercised the complete application through its HTTP interface, driving it as a browser does — issuing GET and POST requests, carrying session cookies, extracting and returning CSRF tokens, uploading files as multipart form data, and following redirects. The tests are automated in the regression suite `tests/regression-test.mjs`, which can be re-run at any time with the command `node tests/regression-test.mjs` and writes its results to `tests/last-run.json`. Ninety-three checks were executed across fourteen areas: public pages, authentication pages and access guards, registration and sign-in, CSRF protection, the full service workflow, cross-role authorisation, the AJAX endpoints, reports and screens, document uploads and access control, home page media and past contracts, profile pictures, site settings, and password management.

The complete workflow was exercised end to end in a single continuous run: a customer registered, signed in, and submitted a service request; the request was tracked publicly by its service number; the administrator signed in, found the request in the pending list, and assigned it to a technician; the technician signed in, opened the job, saved a repair record with a service charge, and completed the service; and the customer then viewed the completed repair record and the charge.

**Result: 93 checks executed, 93 passed, 0 failed** (final run of 21 October 2026, against the local XAMPP deployment). The first execution of the suite against the redesigned system exposed one genuine defect: a request carrying a forged CSRF token was refused, but with the non-standard status code 419, which the Apache server converted into a generic 500 error. The status was changed to the standard 403 (Forbidden) and the check passed thereafter. The remaining failures in that first execution were errors in the test script itself — a hard-coded appointment time that did not match the form's options, and an incorrect expected file count — and were corrected in the script, not in the system. The detailed cases are presented in Section 5.3.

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
| UAT-15 | Customer | Upload a photograph of a faulty unit to a request | Completed without assistance | *[to be recorded]* |
| UAT-16 | Technician | Upload a service report to a completed job | Completed without assistance | *[to be recorded]* |
| UAT-17 | Administrator | Replace a home page image and add a past contract with photographs | Completed without assistance | *[to be recorded]* |
| UAT-18 | All | Set and then change a profile picture | Completed without assistance | *[to be recorded]* |
| UAT-19 | Administrator | Upload the centre's logo and change the brand colour | Completed without assistance; result visible on the website | *[to be recorded]* |
| UAT-20 | All | Overall usability | Participant rates the system usable for daily work | *[to be recorded]* |

**Acceptance threshold.** The system should be regarded as accepted when at least eighteen of the twenty criteria are met without assistance, and when no participant reports being unable to complete a task belonging to their own role.

---

## 5.3 Test Cases

The table below documents the system-level test cases executed against the running application by the regression suite. Every case was run through the HTTP interface, and each test states its own expected behaviour; "Actual result" records whether the system behaved accordingly when the case was executed. The table is generated from the suite's results file rather than typed by hand.

**Table 5.3: System Test Cases**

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
| TC-48 | Reports and administrator screens | Report "technicians" renders | Behaved as expected | Pass |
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

**Summary: 93 cases executed, 93 passed, 0 failed.**

---

## 5.4 System Results

The system was implemented in full and performed as specified in every test executed. The results are summarised below in terms of what was delivered and what was demonstrated.

**What was delivered.** A complete, installable web application comprising seventy PHP source files, a design-system stylesheet, a client script, a seventeen-table MySQL database with enforced referential integrity, a one-step installer with upgrade scripts for earlier installations, a one-minute welcome video, and an automated regression suite. The three role modules were delivered in full: twenty administrator screens, nine technician screens and seven customer screens, together with five public pages, three authentication screens, a permission-checked document download script and three AJAX endpoints. Every functional requirement stated in Section 4.2.1 — thirty-nine administrator, twenty technician, nineteen customer and ten public requirements — is implemented.

**Functional results demonstrated by testing.**

*The service request life cycle operates end to end.* A request submitted by a customer was assigned by an administrator, executed and recorded by a technician, completed, and then seen by the customer with its full repair record and charge — in a single continuous run with no manual intervention in the data. This is the central claim of the system and it was demonstrated rather than asserted.

*Records are centralised and retrievable.* Every request carries a unique service number, and search by service number, customer name, e-mail address, telephone number, service location or on-site contact number returned the correct record. Retrieval that Section 3.5.9 described as requiring sequential reading of paper registers was reduced to a query returning in under a second.

*Technician workload is visible at the point of assignment.* The assignment screen presented each technician annotated with open and completed job counts, and those counts updated correctly as the tested job moved through its life cycle. The information whose absence caused problem 6 of Section 3.6 is now present at the moment the decision is made.

*The life cycle cannot be short-circuited.* An attempt to mark a request completed before any repair record existed was refused with an explanatory message, as was an attempt to set a status requiring an assignment where none existed. The integrity of the record is enforced by the system rather than by staff discipline.

*Reports are produced on demand.* All four administrative reports and the technician's personal report were generated over a date range, each with derived measures — status counts, turnaround days, per-technician totals, daily charge minima, maxima and averages — and each printable. The report preparation that Section 3.5.8 described as not, in practice, being performed is now a matter of selecting two dates.

*Access is controlled by role and by ownership.* Every cross-role access attempt was refused: technician to administrator pages, customer to administrator pages, customer to technician pages. A technician requesting a job belonging to another technician was refused and the attempt logged. Unauthenticated requests to protected pages and to the AJAX endpoints were refused.

*Credentials are protected.* Passwords and security answers are stored only as bcrypt hashes. Sign-in with a wrong password was refused with a message identical to that given for an unknown account. Password change required the current password; password recovery required the security answer; and the recovered password worked on the next sign-in.

*Forged and unauthenticated requests are rejected.* A submission carrying a forged CSRF token was rejected with HTTP 403. The public tracking page returned progress information while withholding the customer's e-mail address.

*Documents stay with the job, and only the right people see them.* A customer uploaded a warranty card and attached a photograph of the fault to a request; the assigned technician uploaded a service report and a staff-only inspection note. The customer saw the report but not the staff-only note, and a download of the note by the customer was refused; a different customer could download none of the files; the administrator saw all of them. A PHP script renamed `invoice.pdf` was rejected because its content did not match its extension, a `.php` file was rejected outright, an attempt to attach a file to another customer's request was refused, and a direct request for the private document folder was answered with HTTP 403 by the web server.

*The public website is managed from the panel.* An image uploaded to the gallery appeared on the home page and disappeared when deleted; a past contract recorded with two photographs appeared on the public Past Contracts page with its photo viewer, and deleting it removed both the entry and its image files. The default welcome video was served correctly with a duration of exactly one minute.

*Identity and pictures are managed without programming.* The administrator changed the site name, tagline, brand colour, headline and a social-media link and uploaded a logo; the public pages immediately showed the new name, the highlighted headline, the new colour, the Facebook icon and the logo in place of the standard mark. An invalid colour and a `javascript:` link were rejected, a script disguised as a logo was rejected, a technician was refused the Site Settings screen, and removing the logo and restoring the settings returned the site to its original appearance. Each role uploaded a profile picture, which replaced the initials in the panel and was served as an image; removing it restored the initials and deleted the file.

**Non-functional results.** All seventy source files parse without error. Pages rendered within the two-second target on the local deployment. The interface was inspected at desktop width (1366 pixels) and at phone width (375 pixels): at phone width the document was exactly as wide as the screen, with no sideways scrolling; the sidebar slid in over the page and remained fixed at the top of the screen while the page beneath was scrolled; and wide tables scrolled within their own containers. Scroll animations completed on every element and are disabled for users who request reduced motion. The application derives its own base URL at runtime and functions correctly from a folder whose name contains a space. No external service is required: Bootstrap, Bootstrap Icons, jQuery, AOS, the typeface and the welcome video are all served from the application itself.

**What was not demonstrated.** Three things, stated plainly. First, no user acceptance testing has been conducted with the organisation's staff or customers, so no claim is made about how readily they will adopt the system. Second, no measurement of the organisation's operational performance before and after deployment has been made, so the improvements in turnaround and administrative effort discussed in Section 5.5 are expected outcomes rather than observed ones. Third, the system has been tested on a local XAMPP deployment and not under sustained multi-user load on a production host.

---

## 5.5 Discussion of Results

### 5.5.1 Results against the objectives

**Table 5.5: Achievement of Specific Objectives**

| Objective | How it was pursued | Evidence | Status |
|---|---|---|---|
| 1. Examine the existing processes | System study of the service cycle from first contact to filing, documented in Section 3.5 across ten operational areas | Chapter Three, Section 3.5; Figure 3.1 | Achieved |
| 2. Identify the challenges of the manual system | Fourteen problems analysed by nature, cause, organisational effect and customer effect | Chapter Three, Section 3.6; Table 3.1 | Achieved |
| 3. Design and implement a web-based system | Requirements derived from the identified problems; DFDs, use case model, ERD and database design produced; system implemented in PHP and MySQL and verified | Chapter Four; 93 of 93 system tests passed | Achieved |
| 4. Enable customers to submit and track requests online | Customer module with self-registration, structured request form, unique service number, status timeline, request history and public tracking | Sections 4.3.4, 4.9; TC-15 to TC-24, TC-36, TC-53, TC-54 | Achieved |
| 5. Facilitate technician and assignment management by administrators | Technician records with specialisation and account control; assignment against visible workload; status control with guard conditions | Sections 4.3.2, 4.3.3; TC-25 to TC-35 | Achieved |
| 6. Generate reports and maintain a centralised database | Seventeen-table normalised database with enforced referential integrity, keeping each job's documents with its record; four administrative reports and one technician report over any date range | Sections 4.6, 4.7; TC-46 to TC-49, TC-53 to TC-66 | Achieved |

All six specific objectives were achieved. The general objective — to implement a system that improves service delivery, enhances operational efficiency and facilitates effective management of repair and maintenance activities — was achieved to the extent that a working system delivering those capabilities now exists and has been verified. Whether the organisation realises the improvement in practice depends on deployment and adoption, which Section 5.7 addresses.

### 5.5.2 Results against the research questions

**RQ1 — How are repair and maintenance processes currently carried out?** Answered in Section 3.5. The processes are manual: requests arrive verbally by telephone or personal visit and are written into chronologically ordered registers without a standard form or reference number; assignment is verbal and made from recollection; work is performed without any record created at the time; charges are set informally and communicated verbally; completion is reported verbally and sometimes annotated; and retrieval requires sequential reading of registers.

**RQ2 — What challenges are associated with the manual system?** Answered in Section 3.6. Fourteen problems were identified, and their common root is that operational information is captured inconsistently, stored in a form that cannot be searched or aggregated, and visible only to whoever holds the paper.

**RQ3 — How can a web-based system be designed and implemented to automate these operations?** Answered by Chapter Four and demonstrated by the implementation. A three-layer architecture with PHP in the application layer and MySQL in the data layer, structured around a five-state service request life cycle, with role-separated modules over a single normalised database. Ninety-three system tests confirm that the design was realised.

**RQ4 — In what ways can the system enable customers to submit and track requests online?** Through self-registration establishing an authenticated identity; a structured, validated request form; a unique service number issued on acceptance; a dashboard of totals by status; a filterable request history; a four-stage progress timeline showing the assigned technician; visibility of the repair record and charge on completion; the ability to cancel a request not yet started; and a public tracking page usable without signing in. Customers can also attach warranty cards, receipts and photographs of the fault to their requests, so the technician sees the problem before arriving. Test cases TC-15 to TC-24, TC-36 and TC-53 to TC-54 confirm these in operation.

**RQ5 — How can the system facilitate technician and assignment management?** By maintaining technician records including specialisation and account state; by presenting, at the moment of assignment, each technician's current open and completed job counts, so allocation is made on evidence rather than recollection; by recording who assigned each job, to whom, when and with what instruction; by permitting reassignment while a job remains open; and by refusing to delete a technician holding service history. Test cases TC-25 to TC-35 confirm the assignment and repair path.

**RQ6 — To what extent can the system generate accurate reports and maintain a centralised database?** To a substantial extent. The database holds all operational data in seventeen normalised tables with foreign key constraints, and the five reports are computed directly from the transaction records rather than from separately maintained tallies, which is what makes them accurate by construction. Two qualifications apply: the reports cover requests, completed services, technician activity and charges, and do not extend to profitability, since costs are not captured; and accuracy depends on technicians recording their work, which is an organisational discipline rather than a technical guarantee.

### 5.5.3 Results against the identified problems

Each of the fourteen problems of Section 3.6 is addressed by an implemented and tested capability. Structured, validated forms replace unstructured handwriting (P1). A centralised database with deletion guards replaces vulnerable single-copy paper (P2). Indexed search on six fields replaces sequential reading (P3). A master customer register with unique e-mail addresses replaces repeated part-records (P4). Direct online submission at any hour replaces the chain of human handovers (P5). Assignment against visible workload replaces recollection (P6). A five-state life cycle with recorded transitions replaces the invisible "out" state (P7). A shared written record — fault description, assignment instruction, administrator remark, repair record and the documents attached to the job — replaces undocumented conversation (P8). Date-range reports replace manual tallying (P9). Customer dashboards, history and tracking replace the closed record (P10). Dashboard counts and reports replace impression (P11). Hashing, role and ownership checks, prepared statements, CSRF tokens, session control and an audit log replace unprotected paper (P12). The technician activity report replaces assessment by opinion (P13). Automation of recording, routing, counting and searching replaces clerical labour (P14).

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

A web-based system was then designed and implemented. Its design was expressed in the standard analysis models: data flow diagrams at context, first and second levels; a use case model covering three authenticated actors and the public visitor; and an entity relationship diagram over seventeen entities with primary keys, foreign keys, cardinalities and referential actions specified. The physical database was designed table by table in third normal form. A three-layer architecture separated presentation, application logic and data. The system was implemented in PHP 8 over MySQL, with HTML, CSS, JavaScript, AJAX, jQuery, Bootstrap and the AOS animation library in a responsive presentation layer, on the XAMPP stack.

The implemented system provides an administrator module supporting dashboard monitoring, brand and service type management, technician management, request assignment against visible workload, status control, completed-service review, customer management, page content management, search, five report types, document management, management of the home page's images, one-minute welcome video and past-contracts showcase, and site settings for the logo, colours and website text; a technician module supporting the viewing of assigned work, the recording of repair activity and charges, the uploading of service reports and photographs, status progression, completion, personal reporting and search; and a customer module supporting self-registration, online request submission, the uploading of warranty cards, receipts and photographs, status tracking, request history and access to completed repair records and charges. Every user may set a profile picture. Access to every module is controlled by authenticated sessions, hashed credentials, role and ownership checks, server-side validation, prepared statements, CSRF tokens and an audit trail.

Testing was conducted at four levels. Unit testing verified the validation, escaping, hashing, token and formatting routines against valid, invalid and boundary input. Integration testing verified twenty-three interfaces between modules. System testing exercised the complete application through its HTTP interface across ninety-three automated checks covering public pages, access guards, registration, authentication, CSRF protection, the full service workflow from submission through assignment and repair to completion, cross-role authorisation, the AJAX endpoints, reporting, document uploads and their access rules, website media, past contracts, profile pictures, site settings and password management. All ninety-three passed. A user acceptance protocol of twenty criteria has been defined and is ready for execution with the organisation's staff and customers; it has not yet been carried out, and no acceptance findings are claimed.

**The six specific objectives were achieved.** The existing processes were examined and documented; the challenges of the manual system were identified and analysed; a web-based system was designed and implemented; customers can submit and track requests online; administrators can manage technicians and assignments efficiently and on the basis of visible evidence; and accurate reports are generated from a centralised database.

The study's contribution is twofold. For Two Brothers Refrigeration Repairing Center it provides a working system, at no licensing cost and under the organisation's own control, that replaces fragmented paper records with a single searchable database, gives customers continuous visibility of their requests, gives management an evidence base for allocating work and assessing performance, and reduces report preparation from a manual exercise to the selection of a date range. For the wider field it provides a documented case of information systems implementation in a small customer-facing repair enterprise in Liberia — a class of organisation that the computerised maintenance management literature has largely overlooked — together with a transferable design that applies, with modest modification, to generator servicing, plumbing, electrical contracting, appliance repair and equipment maintenance generally.

Three limitations bound these conclusions. The system depends on internet connectivity, which reaches roughly thirty per cent of Liberia's population. Its effect on the organisation's actual performance has not been measured, because it has not yet been deployed in daily operation. And its acceptance by the people who must use it has not been tested. The first is inherent in the chosen architecture and was accepted at the outset; the second and third are the natural next stage of the work, and Section 5.7 sets out how to undertake it.

---

## 5.7 Recommendations

### 5.7.1 To Two Brothers Refrigeration Repairing Center

**Replace the placeholder content before going live.** The About Us and Contact Us pages ship with placeholder contact details, and the partner directory with placeholder entries; these must be replaced through the page and partner management screens before the system is made publicly available. Upload the centre's own logo and set its brand colour under Site Settings, ask each technician to add a recognisable profile picture, upload real photographs of the workshop, the team and completed jobs through Home Page Media, record a short welcome video of the centre to replace the built-in one, and add genuine past contracts with their photographs — naming a client only with that client's permission.

**Deploy on a hosted server rather than a single office computer.** The system's principal benefit to customers — the ability to submit and track requests from their own devices — requires that it be reachable from outside the premises. A modest shared hosting account providing PHP 8 and MySQL is sufficient. Obtain a TLS certificate so that traffic is encrypted; the session cookie is already configured to set its secure flag automatically when HTTPS is present.

**Run the system alongside the paper records for a transition period.** For the first four to eight weeks, record each request in both systems. This protects against loss during the change and gives staff confidence in the new records before the old ones are set aside. Set a definite date at which the paper register is retired, and hold to it — an indefinite parallel run doubles the workload permanently and is the most common way such transitions fail.

**Make use of the system a condition of the work, not an option.** Wienker et al. (2016) found that implementation failure in computerised maintenance management stems from weak change management rather than from technical defect. If some requests are recorded in the system and others are handled verbally, the database becomes partial and the reports become misleading — at which point staff reasonably stop trusting them. Every request must enter the system, and every completed job must be recorded before it is regarded as closed.

**Train every user, and appoint one person as system owner.** Half a day of structured training for the administrator, and an hour for each technician, is sufficient for the functions provided. One person — most naturally the proprietor or senior administrator — should hold responsibility for the administrator account, for adding and disabling technician accounts, and for keeping the brand and service type catalogues current.

**Establish a backup routine before the system carries real data.** Export the `acrms` database daily through phpMyAdmin or `mysqldump`, copy the `uploads` folder with it — the documents and photographs live there, not in the database — and keep at least one copy off the premises. The centralised database removes the risk of losing one register; it introduces the risk of losing everything at once if it is never backed up. Test a restore at least once, so that the procedure is known to work.

**Use the reports.** The technician activity report and the completed services report exist to be read, not merely to be available. Reviewing them monthly will show which service types dominate demand, how turnaround is trending, how work is distributed among technicians, and what is being charged — none of which the organisation could previously see. Treat average turnaround as the headline measure of whether the system is delivering its intended benefit.

**Measure the change.** Before deployment, record for one month how long it takes to retrieve a past service record, how long report preparation takes, and how long the average job takes from report to completion. Repeat the measurement three months after deployment. This converts the expected outcomes discussed in Section 5.5 into observed ones, and gives the organisation evidence of its own improvement.

### 5.7.2 To system administrators

Change the seeded administrator password immediately on first sign-in, and require each technician to change theirs. Set `APP_DEBUG` to `false` in `config/config.php` before the system leaves the development machine; leaving it true displays internal error detail and prints the demonstration credentials on the sign-in page. Delete `install.php` once installation is complete, since it can rebuild the database and destroy all data. Disable rather than delete accounts when staff leave, so that service history is preserved. Keep the brand and service type catalogues current, since they determine what customers can select. Review the enquiry list regularly, as the contact form sends no notification. Review the activity log periodically for repeated failed sign-ins against any account and for refused document downloads. Mark internal notes and cost documents *staff only* before uploading them to a request, since every other file on a request is visible to its customer. Keep the hosting account's upload limit at or above 40 MB so that welcome videos can be replaced. Re-run the regression suite against a test copy of the database after any change to the code.

### 5.7.3 To technicians

Record the work at the time it is done, not from memory at the end of the week; the value of the record depends on its accuracy. Describe the diagnosis as well as the repair, since the next technician to attend that unit will read it. Record parts used, so that recurring component failures become visible. Enter the charge accurately, since it is what the customer sees and what the reports total. Use *Save progress* when a job is interrupted — for a part, for instance — rather than leaving it unrecorded, so that the organisation can see why the job is open. Mark work as started when arriving on site, since this is what tells the customer and the administrator that the job is under way. Keep the specialisation field on the profile current, as the administrator uses it when assigning work. Upload the service report and photographs of the finished work to the job before closing it, so the customer and the office have the same record.

### 5.7.4 To customers

Register once and use the same account for every request, so that a service history accumulates against your equipment. Describe the fault as fully as possible — when it began, what the unit does or fails to do, any unusual sound, smell or leak — since the technician plans the visit from that description. Give a service location detailed enough to be found without a telephone call, and a contact number that will be answered on the day. Retain the service number issued on submission; it is the fastest way to identify a request in any enquiry. Check the status online before telephoning. Cancel a request that is no longer needed while it is still unstarted, so that the technician's time is not wasted. Attach a photograph of the unit's rating plate and of the fault when booking, and keep warranty cards and receipts in My Documents so they are at hand when needed.

### 5.7.5 To future developers and researchers

Read Chapter Three before changing anything: each feature exists in response to an identified problem, and Table 3.2 records which. Preserve the security conventions — every query through the bound-parameter helpers, every output through the escaping helper, every state-changing form carrying a CSRF token, every protected page beginning with a role guard — since these are effective only if applied uniformly. Extend the audit log rather than removing it. Researchers wishing to build on this work should conduct the user acceptance protocol of Section 5.2.4, undertake the before-and-after measurement recommended above, and consider a comparative study across several small repair enterprises, which would establish whether the design transfers as expected.

---

## 5.8 Suggestions for Future Development

The following capabilities are **not** part of the current implementation and are proposed as future work. They are listed in the order in which they would most benefit the organisation.

**SMS notification.** The single most valuable addition. Liberia has cellular connections equivalent to 87.1 per cent of its population against internet penetration of about 30.1 per cent (Kemp, 2024), so a text message reaches customers the web interface cannot. Notifying the customer when a technician is assigned, when work begins and when a service is completed would remove most remaining status enquiries and would extend the system's benefit to customers who never sign in. Integration with a local mobile network aggregator would be required.

**E-mail notification.** The same events delivered by electronic mail, together with a copy of the completed service record. This would also permit conventional password recovery by e-mail link, replacing the security-question mechanism that the present system uses because no mail infrastructure exists.

**Mobile application.** A native Android application for technicians would allow job details to be carried into the field, work to be recorded where connectivity is intermittent, and records to be synchronised when a connection returns — addressing directly the internet dependence acknowledged in Section 1.6.2. Photographs can already be uploaded from a phone's browser; a native application would add capture and upload while offline.

**Online payment.** The system records charges but does not settle them. Integration with a Liberian mobile money service would allow customers to pay from the request detail screen, with the payment recorded against the service. This would extend the reports from charges recorded to revenue collected, and would surface outstanding balances.

**Spare parts inventory.** Parts used are presently recorded as free text. A stock module holding parts, quantities, reorder levels and supplier details, linked to the repair record so that stock is decremented as parts are consumed, would prevent the delays caused by discovering on site that a component is unavailable, and would make the true cost of each repair calculable.

**Automated preventive maintenance reminders.** The system manages requests initiated by customers. A scheduling module holding each customer's equipment with its service interval, raising a reminder when a service falls due, would convert part of the organisation's work from reactive to planned. Given the measured rate at which unmaintained cooling performance degrades (Fenaughty, 2018), this would deliver a demonstrable benefit to customers and a predictable revenue stream to the organisation.

**GPS technician tracking.** Recording the technician's location while on assignment would allow the administrator to assign the nearest available technician and to give customers a realistic arrival estimate. This carries privacy implications for staff and should be introduced only with their agreement and a clear policy on retention.

**Advanced analytics.** With sufficient accumulated data: demand patterns by month and by area, failure rates by brand and by model, technician performance trends, and profitability by service type once costs are captured. These would support decisions on staffing, pricing and the equipment brands the centre chooses to specialise in.

**Predictive maintenance.** The longest-term possibility. With a sufficient history of faults, service intervals and equipment ages, the likelihood of failure for a given unit could be estimated and maintenance scheduled before it occurs. This depends on data the system is only now beginning to accumulate, and should be regarded as a direction rather than a near-term plan.

**Document versioning and electronic signature.** Documents are currently replaced by uploading a new file. Keeping earlier versions, and allowing a customer to sign a completion note or quotation on screen, would make the document record suitable for formal service agreements.

**Customer feedback and rating.** A short rating and comment captured after each completed service would give management a direct measure of satisfaction to set alongside the operational measures the reports already provide, and would complete the feedback loop that Management Information Systems theory identifies as essential to a functioning information system.
