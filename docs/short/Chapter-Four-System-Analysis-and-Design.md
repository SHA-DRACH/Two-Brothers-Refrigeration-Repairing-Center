# CHAPTER FOUR

# SYSTEM ANALYSIS AND DESIGN

## 4.1 Introduction

Chapter Three established what the existing manual system at Two Brothers Refrigeration Repairing Center does, where it fails, and what a replacement must therefore provide. This chapter converts that analysis into a design. It presents the requirements of the proposed Air Conditioner Repair and Maintenance Management System and its logical and physical design; the construction, presentation and testing of the system built from that design are the subject of Chapter Five.

The development followed an iterative variant of the waterfall model: requirements were derived from the Chapter Three analysis, the design models below were produced, the system was implemented module by module, and each module was tested as it was completed, with defects returned to design where necessary.

Throughout the chapter, the design is described as it was actually realised. No feature is described that has not been built, and the exclusions stated in Section 1.6.2 — no payment processing, no native mobile application, no notifications, no inventory control, no preventive maintenance scheduling — hold without qualification.

## 4.2 System Requirements

### 4.2.1 Functional Requirements

Functional requirements state what the system must do.

Eighty-eight functional requirements were specified. Table 4.1 presents them in related groups by module; the identifiers show the individual requirements in each group, and the last column gives the problems of Section 3.6 that the group addresses.

**Table 4.1: Functional Requirements**

| ID | The system shall allow or provide | Addresses |
|---|---|---|
| FR-A01, A29–A32, A38 | Administrator sign-in, sign-out, profile and picture, password change and recovery | P12 |
| FR-A02–A04 | Dashboard of technicians, customers and requests by status; total charges; workload of each technician | P6, P9, P11, P13 |
| FR-A05, A06 | Maintenance of brands and service types; deletion refused where a request refers to them | P1, P2 |
| FR-A07–A09 | Creation, update, password reset, enabling and disabling of technician accounts; deletion refused where assignments exist | P2, P6 |
| FR-A10, A11, A21 | Filtered list and full detail of requests; live search on six fields | P3, P7, P8 |
| FR-A12–A14 | Assignment and reassignment of a request with a written instruction; change of status with a remark the customer can see | P6, P7, P8 |
| FR-A15, A16 | Refusal of Completed before a repair record exists, and of Assigned or In Progress before a technician is assigned | P1, P7 |
| FR-A17–A20 | Completed services register; customer list, record and history; disabling of accounts; deletion refused where history exists | P2–P4, P9, P12, P13 |
| FR-A22–A26 | Date-range reports on requests, completed services, technician activity and charges, all printable | P9, P11, P13 |
| FR-A27–A28b | Editing of the About Us and Contact Us pages; enquiries; partner store directory | P8 |
| FR-A33, A34 | Upload, search, download and deletion of documents; staff-only marking; sharing with one customer or technician | P1–P3, P8, P12 |
| FR-A35–A37 | Home page images and welcome video; past contracts; logo, colour, name and website text | — |
| FR-T01, T06, T15–T17, T20 | Technician sign-in, own jobs only, profile and picture, password change and recovery, sign-out | P6, P12 |
| FR-T02–T05, T14 | Dashboard, charges, assigned jobs with customer, site and fault detail; search of own assignments | P1, P3, P7, P8, P13 |
| FR-T07–T11 | Starting a job; recording work, parts, charge and remark; saving without closing; completion; no editing after closure | P1, P7, P8, P12, P13 |
| FR-T12, T13 | List of own completed services; personal activity report | P9, P13 |
| FR-T18, T19 | Upload of service reports and photographs; view of documents on own jobs only | P1, P8, P12, P13 |
| FR-C01–C03, C12, C14–C16, C19 | Customer registration with unique e-mail, sign-in, own requests only, profile and picture, password change and recovery, sign-out | P4, P12 |
| FR-C04, C05, C10, C11 | Dashboard, charges, request history and detail with progress timeline and assigned technician | P7, P10 |
| FR-C06–C09, C13 | Pre-filled and validated request form; unique service number; cancellation before work starts | P1, P3, P5, P7, P8, P14 |
| FR-C17, C18 | Upload of warranty cards, receipts and photographs; view of own and shared documents only | P1, P2, P10, P12 |
| FR-P01–P03, P05–P10 | Public home page, About Us, Contact Us and enquiry form; carousel, partner stores, welcome video, past contracts, gallery and site identity | P8 |
| FR-P04 | Tracking of a request by service number, showing progress only and never personal details | P10, P12 |

### 4.2.2 Non-Functional Requirements

**Table 4.2: Non-Functional Requirements**

| ID | Category | Requirement |
|---|---|---|
| NFR-01, 02 | Usability | Plain language, consistent layout and clear validation messages; status shown in words as well as colour |
| NFR-03, 23 | Responsiveness | Layout adapts from mobile handsets upward, since most Liberian users reach the internet by mobile (Kemp, 2024); wide tables scroll in their own container; the sidebar stays in place |
| NFR-04, 05 | Performance | Ordinary pages in under two seconds locally; live search in about one second and only after two characters |
| NFR-06 | Reliability | Assignment and completion run inside a database transaction |
| NFR-07, 08 | Integrity | Foreign keys enforced; records with dependent history cannot be deleted, only disabled |
| NFR-09–14 | Security | Hashed passwords and security answers; prepared statements; escaped output; CSRF tokens; role checks on every protected page; sign-in errors that do not reveal whether an account exists |
| NFR-15 | Auditability | Sign-ins, failed sign-ins, assignments, status and password changes recorded with actor, action, time and IP address |
| NFR-16 | Maintainability | Shared code in common includes; configuration in one file; commented code |
| NFR-17, 18 | Portability | Runs on XAMPP, WAMP or LAMP with PHP 8.0 and MySQL 5.7 or MariaDB 10.4 or later, under any folder name |
| NFR-19 | Compatibility | Current versions of Chrome, Firefox, Edge and Opera |
| NFR-20 | Availability | No dependence on any external service; all libraries are served by the application |
| NFR-21 | Security | Uploaded files checked for size, extension and actual content, stored under random names; private documents never served directly |
| NFR-22 | Usability | Gentle scroll animation, disabled for users who request reduced motion; content visible without scripting |

## 4.3 System Design

### 4.3.1 System Overview

The system is a three-role web application over a single shared database. Its central abstraction is the **service request**, which is created by a customer, allocated by an administrator, executed and recorded by a technician, and observed throughout by all three. Every other entity in the system exists to support that object: brands and service types classify it, assignments allocate it, service records document its outcome, and users act upon it in their respective roles.

The request passes through five states. The permitted transitions are shown in Figure 4.2 and are enforced in the application layer: a request cannot be marked completed until a repair record exists (FR-A15), and cannot be set to Assigned or In Progress before a technician has been allocated (FR-A16).

**Figure 4.1: System Overview of the Proposed System**

```
                         ┌───────────────────────────────────┐
                         │        PUBLIC WEB INTERFACE       │
                         │  Home · About · Contact · Track   │
                         └─────────────────┬─────────────────┘
                                           │
        ┌──────────────────────────────────┼──────────────────────────────────┐
        │                                  │                                  │
┌───────▼────────┐               ┌─────────▼────────┐               ┌─────────▼────────┐
│ CUSTOMER       │               │ ADMINISTRATOR    │               │ TECHNICIAN       │
│ MODULE         │               │ MODULE           │               │ MODULE           │
├────────────────┤               ├──────────────────┤               ├──────────────────┤
│ register       │               │ dashboard        │               │ dashboard        │
│ sign in        │               │ brands           │               │ assigned jobs    │
│ dashboard      │               │ service types    │               │ start work       │
│ submit request │──creates────▶ │ technicians      │               │ record work      │
│ track status   │◀──status──────│ requests         │──assigns────▶ │ enter charge     │
│ request history│               │ assign technician│               │ complete service │
│ view charges   │◀──charge──────│ change status    │◀──record──────│ completed list   │
│ cancel request │               │ completed        │               │ my reports       │
│ profile        │               │ customers        │               │ search           │
│ password       │               │ search · reports │               │ profile          │
│ documents      │               │ pages · enquiries│               │ password         │
│                │               │ documents · media│               │ job documents    │
│                │               │ past contracts   │               │                  │
└───────┬────────┘               └─────────┬────────┘               └─────────┬────────┘
        │                                  │                                  │
        └──────────────────────────────────┼──────────────────────────────────┘
                                           │
                         ┌─────────────────▼─────────────────┐
                         │      CENTRALISED MySQL DATABASE   │
                         │  users · technicians · admins     │
                         │  requests · assignments · records │
                         │  brands · service types · pages   │
                         │  enquiries · activity log         │
                         │  documents · media · contracts    │
                         └───────────────────────────────────┘
```

**Figure 4.2: Service Request Life Cycle (State Transition)**

```
                    customer submits request
                              │
                              ▼
                    ┌──────────────────┐
                    │  0  NEW/PENDING  │
                    └────┬────────┬────┘
       admin assigns     │        │   customer or admin cancels
       technician        │        └──────────────────────────┐
                         ▼                                   │
                    ┌──────────────────┐                     │
                    │  1  ASSIGNED     │─── cancel ──────────┤
                    └────┬─────────────┘                     │
       technician        │                                   │
       starts work       ▼                                   │
                    ┌──────────────────┐                     │
                    │  2  IN PROGRESS  │─── admin cancels ───┤
                    └────┬─────────────┘                     │
       technician        │                                   ▼
       completes         │                          ┌──────────────────┐
       (repair record    ▼                          │  4  CANCELLED    │
        required)   ┌──────────────────┐            └──────────────────┘
                    │  3  COMPLETED    │  (terminal — record locked)
                    └──────────────────┘
```

### 4.3.2 Administrator Module

The administrator module is the control centre of the system. It comprises twenty screens, the principal ones of which are described below.

The **dashboard** presents eight counters — technicians, registered customers, total requests, and requests that are new, assigned, in progress, completed and cancelled — each linking to the corresponding filtered list. Below them it shows total charges recorded against completed services, the eight most recent requests, and a technician workload panel listing each technician with open and completed job counts.

**Brand management** and **service type management** provide the reference data that classifies requests. Each screen combines a create/edit form with a list showing how many requests reference each entry; deletion is refused where that count is greater than zero, which protects the integrity of historical records.

**Service request management** consists of a filterable, paginated list and a detail screen. The **assignment panel** lists every technician annotated with open and completed job counts, so the allocation decision is made against visible workload rather than recollection; it accepts a written instruction to the technician and records who assigned the job and when. The **status panel** changes the request state and accepts a remark that the customer will see, subject to the two guard conditions FR-A15 and FR-A16.

**Reports** produces the four date-range reports described in FR-A22 to FR-A25, each with a summary panel and a detail table, and each printable.

### 4.3.3 Technician Module

The technician module is deliberately narrow: it shows the technician what to do and captures what was done.

The **dashboard** shows four counters — new assignments, jobs in progress, completed jobs and total assigned — followed by a list of jobs requiring attention, ordered by preferred date so that the most urgent appear first.

The **service update** screen is the heart of the module. The record form captures the work performed, the parts and materials used, the service charge and a remark or recommendation. Two submit actions are offered: *Save progress*, which stores the record and leaves the job open, and *Complete this service*, which stores the record, sets the completion date and closes the job. Once closed, the record becomes read-only. Authorisation is enforced on entry: a technician who requests a job assigned to someone else is refused and the attempt is logged.

### 4.3.4 Customer Module

The **dashboard** shows six counters — total, pending, assigned, in progress, completed and cancelled — the total charged across completed services, the five most recent requests with their current status and assigned technician, and a legend explaining what each status means.

The **service request form** captures the service type and brand from the administrator-maintained catalogues, the model or capacity, the on-site contact person and number, the service location and city, a description of the problem, and a preferred date and time. Validation is enforced on the server as well as in the browser: mandatory fields must be present, the problem description must be substantive, the preferred date may not be in the past, and the selected brand and service type must still exist. On acceptance the system issues a unique service number and takes the customer directly to the request detail screen.

**My requests** lists the customer's complete history, filterable by status and date range, with a total of charges. **Request detail** shows the full record together with a four-stage progress timeline — received, assigned, in progress, completed — the assigned technician's name and contact details, and, once the job is closed, the work performed, the parts used, the charge and the technician's recommendation. A request that has not yet been started may be cancelled from this screen; once work has begun, cancellation is refused and the customer is directed to contact the centre.

### 4.3.5 Document, Media and Website Module

Section 3.5 found that the paper system kept no copy of anything a customer brought or a technician produced — warranty cards, receipts, photographs of a fault, written reports — and that what was kept lived in scattered folders. The document module closes that gap by keeping each file with the record it belongs to.

**Who sees what.** The administrator sees every document. The uploader always sees their own files. A file attached to a request is seen by the customer who owns the request (unless it is staff-only) and by the technician assigned to it. A general file is seen only by the account it was shared with. These rules are enforced on the server for listing and again for every download, so that knowing a document's number confers no access.

**Website content.** The *Home Page Media* screen manages the hero images, the photo gallery and the one-minute welcome video; the *Past Contracts* screen records completed contracts with their photographs; and the *Site Settings* screen changes the logo, browser icon, name, tagline, brand colour, home page text and social-media links. Built-in defaults are used until the administrator saves something else. Every user may also upload a profile picture.

## 4.4 Data Flow Diagrams

A data flow diagram models a system as processes that transform data, data stores that hold it, external entities that supply and receive it, and flows that connect them.

**Table 4.3: Data Stores Used in the Data Flow Diagrams**

| Store | Name | Contents |
|---|---|---|
| D1 | Customers | Registered customer accounts and contact details |
| D2 | Technicians | Technician records, specialisations and account state |
| D3 | Service Requests | Requests with equipment, location, fault and status |
| D4 | Assignments | Allocation of a request to a technician |
| D5 | Service Records | Work performed, parts used and charges |
| D6 | Brands & Service Types | Reference data classifying requests |
| D7 | Pages & Enquiries | Editable page content and contact-form messages |
| D8 | Activity Log | Audit trail of significant events |
| D9 | Documents & Media | Uploaded documents, home page images and video, past contracts and their photographs |

### 4.4.1 Context-Level Data Flow Diagram

The context diagram treats the whole system as a single process and shows only what crosses its boundary.

**Explanation of Figure 4.3.** Four external entities interact with the system. The **customer** supplies registration details, service requests, profile updates and cancellations, and receives a service number, the status of each request, the assigned technician's details, and the repair record and charge on completion. The **administrator** supplies reference data, technician records and assignment and status decisions, and receives dashboard totals, request lists, technician workload figures and management reports. The **technician** supplies sign-in credentials, the fact that work has started, and the record of work performed, parts used and charge; and receives the list of assigned jobs with full customer, site and fault detail, together with a personal activity report. The **public visitor**, who has no account, supplies an enquiry or a service number and receives page content or the progress of a request — never the customer's personal details.

**Figure 4.3: Context-Level Data Flow Diagram**

```
                          registration details,
                          service request,
                          profile update,
                          cancellation
        ┌──────────┐  ──────────────────────────▶  ┌───────────────────────────┐
        │ CUSTOMER │                               │                           │
        └──────────┘  ◀──────────────────────────  │                           │
                          service number,          │                           │
                          request status,          │                           │
                          technician details,      │                           │
                          repair record, charge    │                           │
                                                   │                           │
                          brand & service type,    │           0               │
                          technician details,      │                           │
        ┌───────────┐     assignment decision,     │  AIR CONDITIONER REPAIR   │
        │ ADMINI-   │  ──────────────────────────▶ │  AND MAINTENANCE          │
        │ STRATOR   │                              │  MANAGEMENT SYSTEM        │
        └───────────┘  ◀───────────────────────────│                           │
                          dashboard totals,        │                           │
                          request lists,           │                           │
                          workload figures,        │                           │
                          management reports       │                           │
                                                   │                           │
                          sign-in, work started,   │                           │
        ┌────────────┐    work performed,          │                           │
        │ TECHNICIAN │    parts used, charge,      │                           │
        │            │  ─────────────────────────▶ │                           │
        └────────────┘                             │                           │
                       ◀───────────────────────────│                           │
                          assigned jobs,           │                           │
                          customer & site details, │                           │
                          fault description,       │                           │
                          personal report          │                           │
                                                   │                           │
        ┌────────────┐    enquiry, service number  │                           │
        │  PUBLIC    │  ─────────────────────────▶ │                           │
        │  VISITOR   │  ◀───────────────────────── │                           │
        └────────────┘    page content,            └───────────────────────────┘
                          request progress
```

### 4.4.2 Level-One Data Flow Diagram

The level-one diagram decomposes the single process of Figure 4.3 into the seven major processes of the system and shows the data stores they read and write.

**Process 1.0 — Manage user accounts and authentication.** Accepts registration details from customers and credentials from all three roles.

**Process 2.0 — Submit and validate service request.** Accepts a request from an authenticated customer.

**Process 3.0 — Maintain reference data and technicians.** Accepts brand, service type and technician maintenance from the administrator.

**Process 4.0 — Assign request to technician.** It reads D2 joined with D4 and D3 to compute each technician's current workload, which it presents as part of the decision; on submission it writes the assignment to D4, updates the request status in D3, and logs the event in D8.

**Process 5.0 — Perform and record repair.** It accepts the record of work performed, parts used and charge, writes it to D5, and updates the request status in D3 — to In Progress on the first save, or to Completed when the technician closes the job.

**Process 6.0 — Track status and retrieve records.** Reads D3, D4, D5 and D1 to answer the question "what is the state of this request?" for whichever party is asking.

**Process 7.0 — Generate reports.** It aggregates transactional data over a chosen date range into the four administrative reports and the technician's personal report.

**Figure 4.4: Level-One Data Flow Diagram**

```
 ┌──────────┐  credentials / registration
 │ CUSTOMER │───────────────────┐
 └────┬─────┘                   │
      │                    ┌────▼──────────────────┐        ┌──────────────────┐
      │                    │ 1.0                   │◀──────▶│ D1  Customers    │
      │                    │ MANAGE USER ACCOUNTS  │◀──────▶│ D2  Technicians  │
      │                    │ & AUTHENTICATION      │───────▶│ D8  Activity Log │
      │                    └────┬──────────────────┘        └──────────────────┘
      │                         │ authenticated session
      │ request details         ▼
      │                    ┌───────────────────────┐        ┌──────────────────┐
      └───────────────────▶│ 2.0                   │───────▶│ D3 Service       │
                           │ SUBMIT & VALIDATE     │◀───────│    Requests      │
      ┌──────────┐         │ SERVICE REQUEST       │◀───────│ D6 Brands &      │
      │  ADMIN   │         └────┬──────────────────┘        │    Service Types │
      └────┬─────┘              │ new request               └──────────────────┘
           │ reference data     ▼
           │              ┌───────────────────────┐         ┌──────────────────┐
           ├─────────────▶│ 3.0                   │◀───────▶│ D6 Brands &      │
           │              │ MAINTAIN REFERENCE    │         │    Service Types │
           │              │ DATA & TECHNICIANS    │◀───────▶│ D2 Technicians   │
           │              └───────────────────────┘         └──────────────────┘
           │ assignment
           │ decision     ┌───────────────────────┐         ┌──────────────────┐
           ├─────────────▶│ 4.0                   │───────▶ │ D4 Assignments   │
           │              │ ASSIGN REQUEST TO     │◀────────│ D2 Technicians   │
           │              │ TECHNICIAN            │───────▶ │ D3 Requests      │
           │              └────┬──────────────────┘         │ D8 Activity Log  │
           │                   │ assignment                 └──────────────────┘
           │                   ▼
 ┌─────────▼──┐          ┌───────────────────────┐          ┌──────────────────┐
 │ TECHNICIAN │─────────▶│ 5.0                   │────────▶ │ D5 Service       │
 │            │◀─────────│ PERFORM & RECORD      │◀─────────│    Records       │
 └────────────┘  job     │ REPAIR                │────────▶ │ D3 Requests      │
                  detail └────┬──────────────────┘          └──────────────────┘
                              │ completion
                              ▼
                         ┌───────────────────────┐          ┌──────────────────┐
                         │ 6.0                   │◀─────────│ D3 Requests      │
     status, history ◀───│ TRACK STATUS &        │◀─────────│ D4 Assignments   │
     to customer         │ RETRIEVE RECORDS      │◀─────────│ D5 Records       │
                         └───────────────────────┘          │ D1 Customers     │
                                                            └──────────────────┘
                         ┌───────────────────────┐          ┌──────────────────┐
     reports ◀───────────│ 7.0                   │◀─────────│ D3, D4, D5, D2   │
     to administrator    │ GENERATE REPORTS      │          │ (all read-only)  │
                         └───────────────────────┘          └──────────────────┘
```

### 4.4.3 Level-Two Data Flow Diagrams

**Request processing (Figure 4.5).** The diagram makes explicit three properties that the manual system could not provide. First, **validation precedes storage** at every point: an incomplete request, an assignment to a disabled technician, or a repair record without a numeric charge is refused rather than stored, which is the structural answer to problem 1 of Section 3.6. Second, **multi-table changes are transactional**: assignment writes to three stores and completion to three, and in each case either all writes succeed or none does, so the data can never record an assignment without a corresponding status change. Third, **authorisation is checked before display, not merely before action**: process 5.1 refuses to show a technician a job belonging to a colleague, and logs the attempt.

**Report generation (Figure 4.6).** The reporting process reads and never writes, so a report can be produced at any time without risk to the operational data. Two derived measures deserve note. **Turnaround** is computed as the difference between the completion date and the request date, and is the measure by which the responsiveness improvement reported by Beniacoub et al. (2021) would be observed in this organisation.

**Figure 4.5: Level-Two Data Flow Diagram for Service Request Processing (Processes 2.0, 4.0 and 5.0 expanded)**

```
  CUSTOMER
     │ request form data
     ▼
┌─────────────────┐   invalid    ┌──────────────────────────┐
│ 2.1 VALIDATE    │─────────────▶│ error messages returned  │
│     INPUT       │              │ to the customer's form   │
└────────┬────────┘              └──────────────────────────┘
         │ valid                        ▲ reads D6 to confirm brand
         ▼                              │ and service type still exist
┌─────────────────┐
│ 2.2 GENERATE    │  checks uniqueness against D3
│  SERVICE NUMBER │  format TB-YYYY-NNNNNN
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│ 2.3 STORE       │───▶ D3 Service Requests  (status = 0 NEW)
│     REQUEST     │
└────────┬────────┘
         │ service number returned to customer
         ▼
   ═══════════════════ awaiting administrator ═══════════════════
         │
  ADMINISTRATOR
         │ selects request
         ▼
┌─────────────────┐
│ 4.1 COMPUTE     │◀─── D2 Technicians
│  TECHNICIAN     │◀─── D4 Assignments  }  open jobs  = status 1 or 2
│  WORKLOAD       │◀─── D3 Requests     }  done jobs  = status 3
└────────┬────────┘
         │ technician list with workload
         ▼
┌─────────────────┐   technician disabled, or request already completed
│ 4.2 VALIDATE    │──────────────────────────▶ refused, message returned
│  ASSIGNMENT     │
└────────┬────────┘
         │ valid
         ▼
┌─────────────────────────────────┐
│ 4.3 WRITE ASSIGNMENT            │  ── BEGIN TRANSACTION ──
│   · insert or update D4         │───▶ D4 Assignments
│   · set D3 status = 1 ASSIGNED  │───▶ D3 Service Requests
│   · log event                   │───▶ D8 Activity Log
└────────┬────────────────────────┘  ── COMMIT ──
         │
         ▼
   ═══════════════════ awaiting technician ═══════════════════
         │
  TECHNICIAN
         │ opens job
         ▼
┌─────────────────┐   assignment does not belong to this technician
│ 5.1 AUTHORISE   │──────────────────────────▶ refused; logged in D8
│    ACCESS       │◀─── D4 Assignments
└────────┬────────┘
         │ authorised
         ▼
┌─────────────────┐
│ 5.2 START WORK  │───▶ D3 status = 2 IN PROGRESS
└────────┬────────┘
         │
         ▼
┌─────────────────┐   work description too short, or charge not numeric
│ 5.3 VALIDATE    │──────────────────────────▶ error messages returned
│  REPAIR RECORD  │                            (record not written)
└────────┬────────┘
         │ valid
         ├──── action = SAVE ────▶ ┌──────────────────────────────┐
         │                         │ 5.4 STORE RECORD             │───▶ D5
         │                         │  status → 2 if still 1       │───▶ D3
         │                         └──────────────────────────────┘
         │
         └──── action = COMPLETE ▶ ┌──────────────────────────────┐
                                   │ 5.5 CLOSE SERVICE            │
                                   │  ── BEGIN TRANSACTION ──     │
                                   │  · store / update record     │───▶ D5
                                   │  · set completion date       │───▶ D5
                                   │  · set D3 status = 3         │───▶ D3
                                   │  · log event                 │───▶ D8
                                   │  ── COMMIT ──                │
                                   └───────────┬──────────────────┘
                                               │
                                               ▼
                                    record becomes read-only;
                                    visible to customer and administrator
```

**Figure 4.6: Level-Two Data Flow Diagram for Report Generation (Process 7.0 expanded)**

```
  ADMINISTRATOR
      │ report type + date range (from, to)
      ▼
┌──────────────────────┐   invalid or reversed dates
│ 7.1 VALIDATE AND     │──────────▶ dates defaulted to current month
│  NORMALISE PARAMETERS│            and swapped if reversed
└──────────┬───────────┘
           │
           ├── type = REQUESTS ──────▶ ┌─────────────────────────────────┐
           │                           │ 7.2 SERVICE REQUEST REPORT      │
           │                           │  reads D3 ⋈ D1 ⋈ D6 ⋈ D4 ⋈ D2   │
           │                           │  filter: requestdate in range   │
           │                           │  summary: count per status      │
           │                           └─────────────────────────────────┘
           │
           ├── type = COMPLETED ─────▶ ┌─────────────────────────────────┐
           │                           │ 7.3 COMPLETED SERVICES REPORT   │
           │                           │  reads D5 ⋈ D3 ⋈ D1 ⋈ D2 ⋈ D6   │
           │                           │  filter: completiondate in range│
           │                           │  derives: turnaround = completion│
           │                           │           date − request date   │
           │                           │  summary: count, total charge,  │
           │                           │           average turnaround    │
           │                           └─────────────────────────────────┘
           │
           ├── type = TECHNICIAN ────▶ ┌─────────────────────────────────┐
           │                           │ 7.4 TECHNICIAN ACTIVITY REPORT  │
           │                           │  reads D2 ⟕ D4 ⟕ D5 ⟕ D3        │
           │                           │  grouped by technician          │
           │                           │  derives: jobs assigned,        │
           │                           │   jobs completed, total charges,│
           │                           │   average turnaround            │
           │                           └─────────────────────────────────┘
           │
           └── type = CHARGES ───────▶ ┌─────────────────────────────────┐
                                       │ 7.5 SERVICE CHARGES REPORT      │
                                       │  reads D5 ⋈ D3                  │
                                       │  grouped by completion date     │
                                       │  derives: jobs, total, minimum, │
                                       │   maximum, average per day      │
                                       └─────────────────────────────────┘
                                                     │
                                                     ▼
                                       ┌─────────────────────────────────┐
                                       │ 7.6 RENDER SUMMARY PANEL        │
                                       │     AND DETAIL TABLE            │
                                       │     (printable; no data written)│
                                       └─────────────────────────────────┘
```

## 4.5 Use Case Diagram

The use case model shows what each actor can do with the system. Three actors are authenticated — Administrator, Technician and Customer — and one, the Public Visitor, is not.

**Figure 4.7: Use Case Diagram of the Proposed System**

```
                    AIR CONDITIONER REPAIR AND MAINTENANCE MANAGEMENT SYSTEM
   ┌──────────────────────────────────────────────────────────────────────────────────┐
   │                                                                                  │
   │   ( Register account )                       ( Manage AC brands )                │
   │   ( Sign in )                                ( Manage service types )            │
   │   ( Sign out )                               ( Manage technicians )              │
   │   ( Change password )                        ( Enable/disable technician )       │
   │   ( Recover password )                       ( View all service requests )       │
   │   ( View / update profile )                  ( View request detail )             │
   │                                              ( Assign request to technician )    │
   │   ( Submit service request )                 ( Change request status )           │
   │   ( View request history )                   ( View completed services )         │
   │   ( Track request status )                   ( Manage registered customers )     │
   │   ( View repair record & charge )            ( Search service requests )         │
   │   ( Cancel unstarted request )               ( Generate reports )                │
   │                                              ( Manage About/Contact pages )      │
   │   ( View assigned services )                 ( View enquiries )                  │
   │   ( Start work on a job )                                                        │
   │   ( Record work performed & charge )         ( View public pages )               │
   │   ( Complete service )                       ( Submit enquiry )                  │
   │   ( View own completed services )            ( Track by service number )         │
   │   ( Generate personal report )                                                   │
   │   ( Search own assignments )                                                     │
   │                                                                                  │
   └──────────────────────────────────────────────────────────────────────────────────┘
        ▲                    ▲                       ▲                      ▲
        │                    │                       │                      │
   ┌────┴─────┐      ┌───────┴────┐         ┌────────┴──────┐      ┌────────┴───────┐
   │ CUSTOMER │      │ TECHNICIAN │         │ ADMINISTRATOR │      │ PUBLIC VISITOR │
   └──────────┘      └────────────┘         └───────────────┘      └────────────────┘

   Shared by all three authenticated actors (generalised from an abstract "System User"):
      Sign in · Sign out · Change password · Recover password · View / update profile

   «include» relationships:
      Submit service request        «include»  Sign in
      Assign request to technician  «include»  Sign in, View request detail
      Record work performed         «include»  Sign in, View assigned services
      Complete service              «include»  Record work performed
      Change request status         «include»  View request detail

   «extend» relationships:
      Cancel unstarted request      «extend»   View request history
                                               [only when status is New or Assigned]
      Reassign technician           «extend»   Assign request to technician
                                               [only when the request is not completed]
```

**Table 4.4: Use Case Descriptions**

| Use case | Actor | Postcondition |
| --- | --- | --- |
| Register account | Customer | Customer account exists in D1 |
| Sign in | All authenticated actors | Authenticated session exists |
| Submit service request | Customer | Request stored with status New; service number issued |
| Track request status | Customer | Customer informed |
| Cancel unstarted request | Customer | Request status Cancelled |
| Manage AC brands | Administrator | Brand catalogue updated |
| Manage technicians | Administrator | Technician record updated |
| Assign request to technician | Administrator | Assignment stored; request status Assigned |
| Change request status | Administrator | Request status updated |
| View assigned services | Technician | Technician informed |
| Start work on a job | Technician | Request status In Progress |
| Record work performed & charge | Technician | Service record stored; status In Progress |
| Complete service | Technician | Request Completed; record read-only |
| Search service requests | Administrator, Technician, Customer | Matching requests displayed |
| Generate reports | Administrator | Report displayed; printable |
| Generate personal report | Technician | Report displayed |
| Track by service number | Public Visitor | Progress displayed |
| Submit enquiry | Public Visitor | Enquiry stored for administrator review |
| Recover password | All authenticated actors | Password replaced |

## 4.6 Entity Relationship Diagram

The entity relationship diagram models the data the system stores and the associations between the entities. Seventeen entities are implemented. The ten that participate in foreign-key relationships are shown below; `tblpages`, `tblenquiry`, `tblactivitylog`, `tblpartners`, `tblmedia`, `tblsettings` and — logically rather than by foreign key — the uploader and sharing columns of `tbldocuments` stand independently.

**Normalisation.** The design satisfies third normal form. No non-key attribute depends on another non-key attribute: brand and service type descriptions are held in their own tables rather than repeated on each request; customer contact details are held once in `tblusers` rather than repeated on each request; and the service charge is held in `tblservicerecord` rather than duplicated on the request.

The one deliberate departure is `tblrequest.contactperson`, `contactnumber`, `servicelocation` and `city`. These duplicate the customer's profile at first sight, but they are not functionally dependent on the customer: the request may concern a different address and a different person on site, and the record must preserve where the work was actually required at the time it was required, even if the customer's profile changes later.

**Unique constraints beyond the primary key.** `tbladmin.username`, `tbladmin.email`, `tbltechnician.email` and `tblusers.email` are unique because each is a sign-in identifier. `tblassignment.requestid` and `tblservicerecord.requestid` are unique because they express the one-to-one relationships shown in Table 4.5.

**Figure 4.8: Entity Relationship Diagram**

```
  ┌────────────────────────┐                      ┌────────────────────────┐
  │       tbladmin         │                      │      tblbrands         │
  ├────────────────────────┤                      ├────────────────────────┤
  │ PK id                  │                      │ PK id                  │
  │    adminname           │                      │ UQ brandname           │
  │ UQ username            │                      │    description         │
  │ UQ email               │                      │    creationdate        │
  │    mobile              │                      └───────────┬────────────┘
  │    password (hash)     │                                  │ 1
  │    securityans (hash)  │                                  │
  │    creationdate        │                                  │ classifies
  └───────────┬────────────┘                                  │
              │ 1                                             │ M
              │ makes                    ┌────────────────────▼─────────────────────┐
              │                          │              tblrequest                  │
              │ M                        ├──────────────────────────────────────────┤
  ┌───────────▼────────────┐             │ PK id                                    │
  │     tblassignment      │             │ UQ servicenumber      (TB-YYYY-NNNNNN)   │
  ├────────────────────────┤   1      1  │ FK userid        ──▶ tblusers.id         │
  │ PK id                  │◀────────────│ FK brandid       ──▶ tblbrands.id        │
  │ UQ FK requestid        │             │ FK servicetypeid ──▶ tblservicetype.id   │
  │ FK technicianid        │             │    acmodel                               │
  │ FK adminid             │             │    contactperson, contactnumber          │
  │    assignremark        │             │    servicelocation, city                 │
  │    assigndate          │             │    problem                               │
  └───────────┬────────────┘             │    preferreddate, preferredtime          │
              │ M                        │    status  (0..4)                        │
              │                          │    adminremark                           │
              │ receives                 │    requestdate, updationdate             │
              │ 1                        └───────┬──────────────────────┬───────────┘
  ┌───────────▼────────────┐                   1 │                    M │
  │     tbltechnician      │                     │ has                  │ submitted by
  ├────────────────────────┤                     │ 1                    │ 1
  │ PK id                  │             ┌───────▼──────────────┐  ┌────▼───────────────────┐
  │    techname            │             │  tblservicerecord    │  │       tblusers         │
  │ UQ email               │             ├──────────────────────┤  ├────────────────────────┤
  │    mobile              │  1       M  │ PK id                │  │ PK id                  │
  │    specialization      │◀────────────│ UQ FK requestid      │  │    fullname            │
  │    address             │  records    │ FK technicianid      │  │ UQ email               │
  │    password (hash)     │             │    workdone          │  │    mobile              │
  │    securityans (hash)  │             │    partsused         │  │    address, city       │
  │    status (1/0)        │             │    servicecharge     │  │    password (hash)     │
  │    regdate             │             │    techremark        │  │    securityans (hash)  │
  └────────────────────────┘             │    completiondate    │  │    status (1/0)        │
                                         └──────────────────────┘  │    regdate             │
  ┌────────────────────────┐                                       └────────────────────────┘
  │    tblservicetype      │  1                                M
  ├────────────────────────┤────────── classifies ──────────────▶ (tblrequest.servicetypeid)
  │ PK id                  │
  │ UQ servicetype         │       Independent entities (no foreign keys):
  │    description         │         tblpages       (PK id, UQ pagetype, content, contacts)
  │    creationdate        │         tblenquiry     (PK id, name, email, mobile, message, isread)
  └────────────────────────┘         tblactivitylog (PK id, actorrole, actorid, action, details, ip)
                                     tblpartners    (PK id, partnername, category, location, isverified)
                                     tblmedia       (PK id, kind, title, caption, storedname, sortorder)
                                     tblsettings    (PK settingkey, settingvalue, updationdate)

  Profile pictures: tbladmin, tbltechnician and tblusers each carry a profilepic column.

  Document and showcase entities:
    tblrequest 1 ──────────── M tbldocuments      (FK requestid; uploaderrole, uploaderid,
                                                   sharedrole, sharedid, internal)
    tblcontracts 1 ────────── M tblcontractimages (FK contractid; storedname, caption, sortorder)
```

**Table 4.5: Entities, Keys and Relationships**

| Relationship | Cardinality | Referential action |
| --- | --- | --- |
| `tblusers` → `tblrequest` | 1 : M | `ON DELETE CASCADE` — deleting a customer removes their requests. The application refuses such a deletion where history exists. |
| `tblbrands` → `tblrequest` | 1 : M | `ON DELETE SET NULL` — history survives the removal of a brand. Application refuses deletion where referenced. |
| `tblservicetype` → `tblrequest` | 1 : M | `ON DELETE SET NULL`; application refuses deletion where referenced. |
| `tblrequest` → `tblassignment` | 1 : 1 | `ON DELETE CASCADE` |
| `tbltechnician` → `tblassignment` | 1 : M | `ON DELETE CASCADE`; application refuses deletion of a technician holding assignments. |
| `tbladmin` → `tblassignment` | 1 : M | `ON DELETE SET NULL` — the assignment record survives the removal of an administrator account. |
| `tblrequest` → `tblservicerecord` | 1 : 1 | `ON DELETE CASCADE` |
| `tbltechnician` → `tblservicerecord` | 1 : M | `ON DELETE CASCADE` |
| `tblrequest` → `tbldocuments` | 1 : M | `ON DELETE CASCADE` — a request's documents go with it. |
| `tblcontracts` → `tblcontractimages` | 1 : M | `ON DELETE CASCADE`; the application also deletes the image files from disk. |

## 4.7 Database Design

The physical database is named `acrms` and comprises seventeen InnoDB tables using the `utf8mb4` character set. InnoDB was chosen because it is the only widely available MySQL engine that enforces foreign key constraints, and referential integrity is central to the design.

Table 4.6 describes the purpose and principal fields of each table. The complete definition of every field is in the schema file `database/acrms.sql` supplied with the system.

**Table 4.6: Data Dictionary of the `acrms` Database**

| Table | Purpose | Principal fields besides the primary key `id` |
|---|---|---|
| `tbladmin` | System administrators | adminname, username (unique), email (unique), mobile, password hash, security answer hash |
| `tbltechnician` | Repair technicians | techname, email (unique), mobile, specialization, address, password hash, status |
| `tblusers` | Registered customers | fullname, email (unique), mobile, address, city, password hash, status |
| `tblbrands` | Air conditioner brands | brandname (unique), description |
| `tblservicetype` | Categories of service | servicetype (unique), description |
| `tblrequest` | Customer service requests | servicenumber (unique), userid, brandid, servicetypeid (foreign keys), acmodel, contactperson, contactnumber, servicelocation, city, problem, preferreddate, preferredtime, status, adminremark, requestdate |
| `tblassignment` | Allocation of a request to a technician | requestid (unique), technicianid, adminid (foreign keys), assignremark, assigndate |
| `tblservicerecord` | Repair actually performed | requestid (unique), technicianid (foreign keys), workdone, partsused, servicecharge DECIMAL(10,2), techremark, completiondate |
| `tbldocuments` | Uploaded documents | title, category, stored and original file names, requestid (foreign key), uploader, sharing and staff-only marker |
| `tblpages` | Editable page content | pagetype (unique), title, description and contact details |
| `tblenquiry` | Contact form messages | name, e-mail, telephone, message, read marker |
| `tblactivitylog` | Audit trail | actor, role, action, detail, IP address, time |
| `tblpartners` | Partner and supplier stores | store details, display order, visibility, isverified |
| `tblmedia` | Home page images and welcome video | kind, title, caption, stored file name, order, visibility |
| `tblcontracts` | Past contracts | title, client, sector, location, completiondate, description, visibility |
| `tblcontractimages` | Photographs of a past contract | contractid (foreign key), stored file name, caption, order |
| `tblsettings` | Site identity and appearance | setting name and value |

Files themselves are kept on disk rather than in the database: private documents in `uploads/documents`, which the web server is configured to refuse outright, public images, video, the logo and the browser icon in `uploads/media`, and profile pictures in `uploads/avatars`; script execution is disabled in both public folders. The tables hold only the metadata and the random stored name.

**Table 4.7: Service Request Status Codes**

| Code | Label | Set by | Meaning |
|---|---|---|---|
| 0 | New / Pending | System, on submission | Received; no technician allocated |
| 1 | Assigned | Administrator | A named technician has been allocated |
| 2 | In Progress | Technician, or system on first record save | Work has commenced |
| 3 | Completed | Technician | Work finished; repair record and completion date exist |
| 4 | Cancelled | Customer (if unstarted) or Administrator | Request withdrawn; terminal |

**Indexing.** In addition to the primary and unique keys, an index is defined on `tblrequest.status`, because every dashboard counter, every status filter and every report groups or filters on that column; and on `tblactivitylog.actorrole`.

## 4.8 System Architecture

The system implements the classical **three-layer architecture**, in which presentation, application logic and data storage are separated so that each may be changed with minimal effect on the others.

Figure 4.9 shows the three layers.

**How information flows between the layers.** Consider the assignment of a service request, which exercises all three layers.

The administrator selects a technician and submits. The browser performs client-side validation and issues an **HTTP POST** carrying the form fields and the CSRF token. The application layer verifies the token with a timing-safe comparison, re-validates every field on the server — because client-side validation can be bypassed and is therefore treated as a convenience rather than a control — and checks the business rules: the technician must exist and be enabled, and the request must not already be completed. It then opens a **database transaction**, writes the assignment, updates the request status, writes the audit entry, and commits; on any failure it rolls back, so the data can never record a partial assignment.

**Why this architecture.** Separation of concerns means the interface can be restyled without touching business rules and the database can be tuned without touching either. Centralised enforcement means that because every page routes through the same guards and every query through the same helpers, a security control implemented once applies everywhere.

**Figure 4.9: Three-Layer System Architecture**

```
 ╔══════════════════════════════════════════════════════════════════════════════╗
 ║  PRESENTATION LAYER                            (executes in the browser)     ║
 ║                                                                              ║
 ║   HTML 5          document structure and semantic markup                     ║
 ║   CSS 3           custom stylesheet layered over Bootstrap 5.3               ║
 ║   Bootstrap 5.3   responsive grid, cards, tables, forms, badges, offcanvas   ║
 ║   Bootstrap Icons iconography                                                ║
 ║   JavaScript      client-side validation, confirmation prompts, print        ║
 ║   jQuery 3.7      DOM manipulation and event handling                        ║
 ║   AJAX            live search, e-mail availability, dashboard refresh        ║
║   AOS 2.3         animate-on-scroll reveal of sections and cards             ║
║   HTML5 video     one-minute welcome video with cover image                  ║
 ╚═══════════════════════════════════╤══════════════════════════════════════════╝
                                     │  HTTP request  (GET / POST, session cookie)
                                     │  ─────────────────────────────────▶
                                     │  ◀─────────────────────────────────
                                     │  HTML page, JSON, or HTML fragment
 ╔═══════════════════════════════════╧══════════════════════════════════════════╗
 ║  APPLICATION LAYER                             (executes on the server)      ║
 ║                                                                              ║
 ║   PHP 8.2         request handling, business rules, session management       ║
 ║                                                                              ║
 ║   config/config.php      settings, constants, status codes, session setup    ║
 ║   config/database.php    PDO connection and query helpers                    ║
 ║   includes/functions.php escaping, validation, CSRF, auth guards, helpers    ║
 ║   includes/*-header.php  layout composition and role-driven navigation       ║
 ║   auth/                  registration, sign-in, recovery, sign-out           ║
 ║   admin/ technician/ customer/   the three role modules                      ║
 ║   ajax/                  JSON and HTML-fragment endpoints                    ║
║   includes/uploads.php   file validation, storage and document access rules  ║
║   includes/site.php      site settings, brand block and colour theme         ║
║   documents/download.php permission-checked delivery of private documents    ║
 ║                                                                              ║
 ║   Business rules enforced here:                                              ║
 ║     · role-based access control on every protected page                      ║
 ║     · request life-cycle guard conditions (FR-A15, FR-A16)                   ║
 ║     · ownership checks (technician's own jobs, customer's own requests)      ║
 ║     · server-side validation of every input                                  ║
 ║     · transactional multi-table updates                                      ║
 ╚═══════════════════════════════════╤══════════════════════════════════════════╝
                                     │  SQL over PDO, prepared statements,
                                     │  parameters bound — never concatenated
                                     │  ─────────────────────────────────▶
                                     │  ◀─────────────────────────────────
                                     │  result sets as associative arrays
 ╔═══════════════════════════════════╧══════════════════════════════════════════╗
 ║  DATA LAYER                                    (executes on the server)      ║
 ║                                                                              ║
 ║   MySQL / MariaDB, database `acrms`, InnoDB, utf8mb4                         ║
 ║                                                                              ║
 ║   17 tables · foreign key constraints · unique constraints ·                 ║
 ║   indexes on filtered columns · ACID transactions                            ║
 ║                                                                              ║
 ║   Integrity enforced here:                                                   ║
 ║     · referential integrity between requests, assignments and records        ║
 ║     · uniqueness of sign-in identifiers and service numbers                  ║
 ║     · cascade and set-null behaviour on deletion                             ║
║                                                                              ║
║   File store: uploads/documents (private) · uploads/media (public, no scripts)║
 ╚══════════════════════════════════════════════════════════════════════════════╝
```

## 4.9 User Interface Design

The screens themselves, as implemented, are presented with screenshots in Section 5.3.

The interface follows three principles derived from Section 4.2.2 and from the Technology Acceptance Model (Davis, 1989): consistency, so that a control learned in one screen behaves identically in another; economy, so that each screen presents what is needed for one task and no more; and explicitness, so that state and consequence are stated in words rather than implied.

**Panel layout.** All three panels share one shell: a dark sidebar fixed to the left edge of the screen, grouped into labelled sections (for the administrator: Overview, Service desk, Documents & media, People, Catalogue & website, Account), and a sticky top bar carrying the page trail, a search box, a shortcut to the user's documents and the account menu.

**Input.** Long forms are divided into short labelled groups, and fields whose values are already known are pre-filled. Requirements are stated beneath the field, and every rule checked in the browser is checked again on the server.

**Output.** Each report places derived figures above the detail from which they are computed, and ends with a line stating who generated it and when.

## 4.10 System Security

Security was treated as a design property rather than an addition. The measures below correspond to NFR-09 to NFR-15 and address problem 12 of Section 3.6.

**Authentication.** Credentials are verified with PHP's `password_verify()` against a bcrypt hash produced by `password_hash()`. No password is stored, transmitted or logged in readable form, and no code path exists by which a stored password could be recovered — a property stated explicitly to users on the profile screen.

**Password protection.** The password policy requires at least eight characters including a letter and a digit, enforced on the server.

**Authorisation.** Every protected page begins with a call to `requireRole()`, which redirects an unauthenticated visitor to the sign-in page — remembering where they were going — and redirects an authenticated user holding a different role to their own dashboard. Authorisation extends beyond the page to the individual record: a technician opening a job verifies that the assignment belongs to them, and a customer opening a request verifies that the request is theirs.

**Session management.** Sessions use a named cookie configured `HttpOnly`, so it cannot be read by script; `SameSite=Lax`, which blocks the cross-site request patterns that carry CSRF; and `Secure` automatically when the connection is HTTPS. The session identifier is regenerated on sign-in, defeating session fixation.

**Input validation.** Every input is validated on the server irrespective of what the browser checked.

**SQL injection prevention.** Every database access in the system uses a PDO prepared statement with bound parameters.

**Cross-site scripting prevention.** All dynamic output passes through an escaping helper applying `htmlspecialchars()` with `ENT_QUOTES` and UTF-8.

**Cross-site request forgery prevention.** A cryptographically random token is generated per session and embedded in every state-changing form. Submissions are verified with `hash_equals()`, a timing-safe comparison, and a request failing verification is rejected with HTTP 403 (Forbidden) and an explanatory message rather than being silently processed.

**File upload security.** Every uploaded file is checked for its size, its extension and its actual content type, detected from the file's bytes, so a script renamed `invoice.pdf` is refused.

Accepted files are stored under a random 32-character name, so a user can neither choose the name on disk nor overwrite another file, and the original name is kept only in the database. Private documents live in a folder the web server refuses to serve at all; they are delivered only by `documents/download.php`, which re-applies the access rules of Section 4.3.5 on every request and sends the file with `X-Content-Type-Options: nosniff`.

**Access control and data protection.** Beyond role separation: the public tracking page returns progress information only and never the customer's name, e-mail address or telephone number; error messages on sign-in do not distinguish an unknown account from a wrong password; deletion of records carrying history is refused in favour of disabling; and the activity log records sign-ins, failed sign-ins, assignments, status changes, profile updates and password events with actor, action, detail, IP address and timestamp — the audit trail that paper records cannot provide.

**Deployment note.** `APP_DEBUG` in `config/config.php` controls error display and the demonstration credentials shown on the sign-in page. It must be set to `false` before any deployment beyond the development machine, and `install.php` must be deleted once installation is complete, since it is capable of rebuilding the database.

## 4.11 Chapter Summary

This chapter derived eighty-eight functional requirements and twenty-three non-functional requirements, the greater part of them from the fourteen problems identified in Chapter Three, and converted them into a design. Data flow diagrams at three levels, a use case model and an entity relationship diagram described what the system does and what it stores; a seventeen-table database in third normal form gave the storage a physical structure; and a three-layer architecture separated presentation, application logic and data. The interface was designed around consistency, economy and explicitness, and security was designed into every layer. Chapter Five describes how this design was implemented, shows the resulting screens, and reports how the system was tested.

