# CHAPTER FOUR

# SYSTEM DESIGN AND IMPLEMENTATION

## 4.1 Introduction

Chapter Three established what the existing manual system at Two Brothers Refrigeration Repairing Center does, where it fails, and what a replacement must therefore provide. This chapter converts that analysis into a working system. It presents the requirements of the proposed Air Conditioner Repair and Maintenance Management System, its logical and physical design, and the implementation actually produced.

The chapter follows the conventional sequence of the software development life cycle. Section 4.2 states the functional and non-functional requirements, each traceable to a problem identified in Section 3.6. Section 4.3 describes the design at the level of modules. Sections 4.4 to 4.6 present the three standard analysis models — data flow diagrams, the use case model and the entity relationship diagram — each accompanied by an explanation of what it shows. Section 4.7 gives the physical database design table by table. Section 4.8 explains the three-layer architecture and the flow of information through it. Section 4.9 describes the user interfaces, Section 4.10 the security measures, and Section 4.11 the implementation environment and the manner in which the system was built.

The development followed an iterative variant of the waterfall model: requirements were derived from the Chapter Three analysis, the design models below were produced, the system was implemented module by module, and each module was tested as it was completed, with defects returned to design where necessary. The testing itself is reported in Chapter Five.

Throughout the chapter, the description refers to the system as actually implemented. No feature is described that has not been built, and the exclusions stated in Section 1.6.2 — no payment processing, no native mobile application, no notifications, no inventory control, no preventive maintenance scheduling — hold without qualification. In addition to the core service-management functions, the implemented system includes a document module, through which all three roles upload and share the files belonging to a job, a set of website-content functions through which the administrator manages the home page's images, its one-minute welcome video, a showcase of past contracts and the site's identity and appearance, and a profile picture for every user.

---

## 4.2 System Requirements

### 4.2.1 Functional Requirements

Functional requirements state what the system must do. They are presented by module, with each requirement referenced to the problem in Section 3.6 that it exists to address.

**Table 4.1: Administrator Functional Requirements**

| ID | Requirement | Addresses |
|---|---|---|
| FR-A01 | The system shall authenticate the administrator by e-mail address or username together with a password. | P12 |
| FR-A02 | The system shall present a dashboard showing the total number of technicians, registered customers, total service requests, and the number of requests that are new, assigned, in progress, completed and cancelled. | P11 |
| FR-A03 | The system shall display the total service charges recorded against completed services. | P9, P11 |
| FR-A04 | The system shall display each technician together with the number of jobs currently open and completed. | P6, P13 |
| FR-A05 | The system shall allow the administrator to add, view, edit and delete air conditioner brands, and shall prevent deletion of a brand referenced by any service request. | P1, P2 |
| FR-A06 | The system shall allow the administrator to add, view, edit and delete service types, and shall prevent deletion of a service type referenced by any service request. | P1 |
| FR-A07 | The system shall allow the administrator to create technician accounts, capturing name, e-mail address, telephone number, specialisation, address, password and security answer. | P6 |
| FR-A08 | The system shall allow the administrator to update technician information and to reset a technician's password. | P6 |
| FR-A09 | The system shall allow the administrator to enable or disable a technician account, and shall prevent deletion of a technician holding service assignments. | P2, P6 |
| FR-A10 | The system shall list all service requests, filterable by status, date range and keyword, with pagination. | P3, P7 |
| FR-A11 | The system shall display the full detail of a service request, including customer, equipment, location, reported fault, assignment and repair record. | P3, P8 |
| FR-A12 | The system shall allow the administrator to assign a service request to a technician, recording the technician, the assigning administrator, the date and a written instruction. | P6, P8 |
| FR-A13 | The system shall allow reassignment of a request that is not yet completed. | P6 |
| FR-A14 | The system shall allow the administrator to change the status of a request and to record a remark visible to the customer. | P7, P8 |
| FR-A15 | The system shall prevent a request from being marked completed before a repair record exists for it. | P1, P7 |
| FR-A16 | The system shall prevent a request from being set to Assigned or In Progress before a technician has been assigned. | P7 |
| FR-A17 | The system shall list completed services with the technician, customer, work performed, parts used and charge, filterable by date range and technician. | P9, P13 |
| FR-A18 | The system shall list registered customers with their contact details and request counts, and shall allow searching of that list. | P3, P4 |
| FR-A19 | The system shall display an individual customer record together with that customer's complete service history and total charges. | P3, P4 |
| FR-A20 | The system shall allow the administrator to disable a customer account, and shall prevent deletion of a customer holding service history. | P2, P12 |
| FR-A21 | The system shall provide a search over all service requests by service number, customer name, e-mail address, telephone number, service location or on-site contact number, returning results without a page reload. | P3 |
| FR-A22 | The system shall generate a service request report for a chosen date range, with counts by status. | P9, P11 |
| FR-A23 | The system shall generate a completed services report for a chosen date range, including turnaround time and total charges. | P9, P11 |
| FR-A24 | The system shall generate a technician activity report for a chosen date range, showing jobs assigned, jobs completed, charges recorded and average turnaround per technician. | P9, P13 |
| FR-A25 | The system shall generate a service charges report for a chosen date range, summarised by day with total, lowest, highest and average charge. | P9 |
| FR-A26 | The system shall allow all reports and list views to be printed. | P9 |
| FR-A27 | The system shall allow the administrator to edit the title, content and contact details of the About Us and Contact Us pages. | — |
| FR-A28 | The system shall display enquiries submitted through the Contact Us page and allow them to be marked as read or deleted. | P8 |
| FR-A28b | The system shall allow the administrator to maintain a directory of partner and supplier stores, to control the order in which they appear, to hide an entry from the public site, and to mark a partnership as confirmed only once it has been agreed with the store. | — |
| FR-A29 | The system shall allow the administrator to view and update their own profile. | — |
| FR-A30 | The system shall allow the administrator to change their password after confirming the current one. | P12 |
| FR-A31 | The system shall allow the administrator to recover a forgotten password by answering the recorded security question. | P12 |
| FR-A32 | The system shall allow the administrator to sign out, destroying the session. | P12 |
| FR-A33 | The system shall allow the administrator to upload documents (invoices, quotations, agreements, policies, reports), either attached to a service request or as general files optionally shared with one named customer or technician. | P1, P2, P8 |
| FR-A34 | The system shall allow the administrator to view, filter, search, download and delete every document in the system, and to mark a document as staff-only so that it is hidden from the customer. | P3, P12 |
| FR-A35 | The system shall allow the administrator to upload, caption, order, hide and delete the images of the home page's hero slideshow and photo gallery, and to replace the home page's welcome video and its cover image. | — |
| FR-A36 | The system shall allow the administrator to record past contracts — title, client, sector, location, completion date and description — with any number of photographs, and to show, hide, edit or delete each contract. | — |
| FR-A37 | The system shall allow the administrator to change the site logo, browser icon, site name, tagline and brand colour, the home page headline, highlighted words and introduction, the footer description and the social-media links, and shall apply them to every page without any change to the code. | — |
| FR-A38 | The system shall allow the administrator to upload, change and remove a profile picture shown in the panel's sidebar and top bar. | — |

**Table 4.2: Technician Functional Requirements**

| ID | Requirement | Addresses |
|---|---|---|
| FR-T01 | The system shall authenticate the technician by e-mail address and password, and shall refuse access to a disabled account. | P12 |
| FR-T02 | The system shall present a dashboard showing the number of new assignments, jobs in progress, completed jobs and total jobs assigned to that technician. | P7, P13 |
| FR-T03 | The system shall display the total service charges recorded by that technician. | P13 |
| FR-T04 | The system shall list the service requests assigned to that technician, filterable by status and assignment date range. | P7 |
| FR-T05 | The system shall display for each assigned request the customer's name, the on-site contact person and number, the service location, the brand, model and service type, the reported fault, the preferred date and time, and the administrator's instruction. | P1, P8 |
| FR-T06 | The system shall permit a technician to open only requests assigned to that technician. | P12 |
| FR-T07 | The system shall allow the technician to mark an assigned job as started, moving it to In Progress. | P7 |
| FR-T08 | The system shall allow the technician to record the work performed, the parts and materials used, the service charge and a remark or recommendation. | P1, P8, P13 |
| FR-T09 | The system shall allow the technician to save a repair record without closing the job, so that work in progress is not lost. | P7 |
| FR-T10 | The system shall allow the technician to complete a service, recording the completion date and moving the request to Completed. | P7 |
| FR-T11 | The system shall prevent further editing of a repair record once the service is completed or the request cancelled. | P12 |
| FR-T12 | The system shall list the services completed by that technician, filterable by completion date range, with turnaround and charges. | P9, P13 |
| FR-T13 | The system shall generate a personal activity report for a chosen date range, with a breakdown by service type. | P9, P13 |
| FR-T14 | The system shall provide a search restricted to that technician's own assignments. | P3 |
| FR-T15 | The system shall allow the technician to view and update their own profile, including specialisation. | P6 |
| FR-T16 | The system shall allow the technician to change their password and to recover a forgotten password by security question. | P12 |
| FR-T17 | The system shall allow the technician to sign out, destroying the session. | P12 |
| FR-T18 | The system shall allow the technician to upload service reports, photographs of work, parts receipts and inspection checklists to a request assigned to that technician, optionally marked staff-only. | P1, P8, P13 |
| FR-T19 | The system shall show the technician every document attached to the requests assigned to that technician, including photographs supplied by the customer, and no others. | P8, P12 |
| FR-T20 | The system shall allow the technician to upload, change and remove a profile picture, which is also shown to the administrator on the dashboard and to customers whose requests the technician is assigned. | — |

**Table 4.3: Customer Functional Requirements**

| ID | Requirement | Addresses |
|---|---|---|
| FR-C01 | The system shall allow a customer to register, capturing name, e-mail address, telephone number, address, city, password and security answer. | P4 |
| FR-C02 | The system shall reject a registration whose e-mail address is already in use, and shall indicate availability without a page reload while the address is being typed. | P4 |
| FR-C03 | The system shall authenticate the customer by e-mail address and password. | P12 |
| FR-C04 | The system shall present a dashboard showing the customer's total requests and the number pending, assigned, in progress, completed and cancelled. | P10 |
| FR-C05 | The system shall display the total charges recorded against that customer's completed services. | P10 |
| FR-C06 | The system shall provide a service request form capturing service type, brand, model or capacity, on-site contact person and number, service location, city, description of the problem, preferred date and preferred time. | P1, P5 |
| FR-C07 | The system shall pre-fill the request form from the customer's stored profile. | P1, P14 |
| FR-C08 | The system shall issue a unique service number for every accepted request. | P3, P8 |
| FR-C09 | The system shall reject a request with a preferred date in the past or with any mandatory field missing or too short. | P1 |
| FR-C10 | The system shall list all of that customer's requests, filterable by status and date range, with total charges. | P10 |
| FR-C11 | The system shall display the full detail of one of the customer's own requests, including a progress timeline, the assigned technician's name and contact details, the work performed and the charge. | P7, P10 |
| FR-C12 | The system shall permit a customer to open only their own requests. | P12 |
| FR-C13 | The system shall allow a customer to cancel a request that has not yet been started. | P7 |
| FR-C14 | The system shall allow a customer to view and update their own profile. | P4 |
| FR-C15 | The system shall allow the customer to change their password and to recover a forgotten password by security question. | P12 |
| FR-C16 | The system shall allow the customer to sign out, destroying the session. | P12 |
| FR-C17 | The system shall allow the customer to upload warranty cards, purchase receipts, photographs of the unit or fault and previous service records, either to their account or attached to one of their own requests. | P1, P2, P10 |
| FR-C18 | The system shall show the customer their own documents, documents shared with them by the centre, and the non-staff-only documents attached to their requests, and shall refuse access to any other document. | P10, P12 |
| FR-C19 | The system shall allow the customer to upload, change and remove a profile picture. | — |

**Public (unauthenticated) requirements**

| ID | Requirement | Addresses |
|---|---|---|
| FR-P01 | The system shall present a public home page describing the service and the brands and service types available. | — |
| FR-P02 | The system shall present About Us and Contact Us pages whose content is maintained by the administrator. | — |
| FR-P03 | The system shall accept enquiries through a validated contact form. | P8 |
| FR-P04 | The system shall allow a service request to be tracked by service number without signing in, disclosing progress only and never the customer's personal details. | P10, P12 |
| FR-P05 | The system shall present an illustrated home page carrying an image banner and an automatically advancing image carousel that can also be advanced manually. | — |
| FR-P06 | The system shall display the directory of partner and supplier stores, labelling any entry whose partnership has not been confirmed. | — |
| FR-P07 | The system shall present on the home page a one-minute welcome video introducing the centre, its services and the request process. | — |
| FR-P08 | The system shall present a Past Contracts page, and a section of the home page, showing completed contracts with a photo viewer for each. | — |
| FR-P09 | The system shall present a photo gallery drawn from images uploaded by the administrator, viewable enlarged. | — |
| FR-P10 | The system shall present the public site with the logo, browser icon, name, tagline, colour and text set by the administrator, falling back to the built-in identity where none is set. | — |

### 4.2.2 Non-Functional Requirements

**Table 4.4: Non-Functional Requirements**

| ID | Category | Requirement |
|---|---|---|
| NFR-01 | Usability | The interface shall use plain language, consistent layout and clearly labelled controls, so that staff and customers of varying computer literacy can operate it after brief orientation. Mandatory fields shall be marked and validation messages shall state what to correct. |
| NFR-02 | Usability | The status of every request shall be expressed in words as well as colour, so that meaning does not depend on colour perception. |
| NFR-03 | Responsiveness | The interface shall adapt to screen widths from mobile handsets upward, since most Liberian users reach the internet by mobile (Kemp, 2024). Wide tables shall scroll within their own container rather than forcing the page to scroll horizontally. |
| NFR-04 | Performance | Ordinary pages shall render in under two seconds on a typical local deployment. Frequently filtered columns shall be indexed, and list views shall be paginated. |
| NFR-05 | Performance | Live search shall return results within approximately one second, and shall not issue a request until at least two characters have been typed. |
| NFR-06 | Reliability | Multi-table operations — assignment and service completion — shall execute within a database transaction, so that a failure cannot leave the data inconsistent. |
| NFR-07 | Integrity | Referential integrity shall be enforced by foreign key constraints; a request cannot reference a non-existent customer, and an assignment cannot reference a non-existent request or technician. |
| NFR-08 | Integrity | A record with dependent history shall not be deletable; disabling shall be offered instead. |
| NFR-09 | Security | Passwords and security answers shall be stored only as one-way hashes and shall never be displayed or transmitted in readable form. |
| NFR-10 | Security | All database access shall use prepared statements with bound parameters. |
| NFR-11 | Security | All output derived from user input shall be escaped before display. |
| NFR-12 | Security | Every state-changing request shall carry a CSRF token verified with a timing-safe comparison. |
| NFR-13 | Security | Access to every protected page shall be checked against the role held in the session. |
| NFR-14 | Security | Authentication failure messages shall not reveal whether an account exists. |
| NFR-15 | Auditability | Sign-ins, failed sign-ins, assignments, status changes, and password changes shall be recorded with actor, action, time and IP address. |
| NFR-16 | Maintainability | Shared behaviour shall be factored into common includes; configuration shall be held in one file; code shall be commented. |
| NFR-17 | Portability | The system shall run on any XAMPP, WAMP or LAMP installation providing PHP 8.0 or later and MySQL 5.7 or MariaDB 10.4 or later, without modification other than database credentials. |
| NFR-18 | Portability | The application URL shall be derived at runtime, so that the system works irrespective of the folder name under which it is installed. |
| NFR-19 | Compatibility | The system shall operate in current versions of Google Chrome, Mozilla Firefox, Microsoft Edge and Opera. |
| NFR-21 | Security | Every uploaded file shall be checked for size, extension and actual content type before it is kept; it shall be stored under a random name; and private documents shall never be served directly by the web server. |
| NFR-22 | Usability | Content shall be revealed with gentle scroll animation (AOS), which shall be disabled automatically for users whose system requests reduced motion, and content shall remain visible if scripting is unavailable. |
| NFR-23 | Usability | On screens of every size the panel sidebar shall remain fixed in place while the page content scrolls; long menus shall scroll within the sidebar itself. |
| NFR-20 | Availability | The system shall depend on no external service whatsoever. Bootstrap, Bootstrap Icons, jQuery, AOS, the typeface and the default welcome video are served from the application's own `assets` folder, so the interface renders identically whether or not the host has internet access. |

---

## 4.3 System Design

### 4.3.1 System Overview

The system is a three-role web application over a single shared database. Its central abstraction is the **service request**, which is created by a customer, allocated by an administrator, executed and recorded by a technician, and observed throughout by all three. Every other entity in the system exists to support that object: brands and service types classify it, assignments allocate it, service records document its outcome, and users act upon it in their respective roles.

The request passes through five states. The permitted transitions are shown in Figure 4.9 and are enforced in the application layer: a request cannot be marked completed until a repair record exists (FR-A15), and cannot be set to Assigned or In Progress before a technician has been allocated (FR-A16).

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

**Figure 4.9: Service Request Life Cycle (State Transition)**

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

The administrator module is the control centre of the system. It comprises fourteen screens.

The **dashboard** presents eight counters — technicians, registered customers, total requests, and requests that are new, assigned, in progress, completed and cancelled — each linking to the corresponding filtered list. Below them it shows total charges recorded against completed services, the eight most recent requests, and a technician workload panel listing each technician with open and completed job counts. A prominent banner appears whenever requests are awaiting assignment. The counters refresh automatically by AJAX without the page being reloaded.

**Brand management** and **service type management** provide the reference data that classifies requests. Each screen combines a create/edit form with a list showing how many requests reference each entry; deletion is refused where that count is greater than zero, which protects the integrity of historical records.

**Technician management** allows accounts to be created with name, e-mail, telephone, specialisation, address, password and security answer, and subsequently edited. The list shows each technician's open and completed workload and account state. An account may be disabled — which prevents sign-in and removes the technician from the assignment list — or, where no assignments exist, deleted. The refusal to delete a technician with service history is deliberate: it prevents the accidental destruction of the record that Section 3.6.2 identified as a principal weakness of the paper system.

**Service request management** consists of a filterable, paginated list and a detail screen. The list filters by status, date range and keyword and paginates at fifteen rows. The detail screen displays the request in full — equipment, location, on-site contact, preferred appointment, reported fault — together with the customer's contact record, the assignment if one exists, and the repair record if one exists. Two action panels sit alongside it. The **assignment panel** lists every technician annotated with open and completed job counts, so the allocation decision is made against visible workload rather than recollection; it accepts a written instruction to the technician and records who assigned the job and when. The **status panel** changes the request state and accepts a remark that the customer will see, subject to the two guard conditions FR-A15 and FR-A16.

**Completed services** lists every closed job with its technician, customer, work performed, parts used and charge, filterable by completion date range and by technician, with a total.

**Registered users** lists customers with contact details and request counts and offers a search; the individual customer screen shows the full record, a summary of totals, and the complete service history. Accounts may be disabled; deletion is refused where service history exists.

**Search** provides live retrieval across all requests, querying six fields and returning results by AJAX as the administrator types.

**Reports** produces the four date-range reports described in FR-A22 to FR-A25, each with a summary panel and a detail table, and each printable.

**Pages** edits the About Us and Contact Us content and contact details. **Enquiries** lists messages from the contact form, unread first. **Profile** and **Change password** complete the module.

### 4.3.3 Technician Module

The technician module is deliberately narrow: it shows the technician what to do and captures what was done.

The **dashboard** shows four counters — new assignments, jobs in progress, completed jobs and total assigned — followed by a list of jobs requiring attention, ordered by preferred date so that the most urgent appear first. Each entry carries the customer, the on-site contact number, the location, the preferred date and the administrator's instruction, so that the technician can plan the day without opening each job.

**Assigned services** lists the technician's jobs, defaulting to those still open, filterable by status and assignment date. Each entry shows the reported fault in full together with the customer's contact details and the service location.

The **service update** screen is the heart of the module. It shows the job detail on one side and the repair record on the other. A technician whose job is still in the Assigned state is offered a *Start work* action that moves it to In Progress. The record form captures the work performed, the parts and materials used, the service charge and a remark or recommendation. Two submit actions are offered: *Save progress*, which stores the record and leaves the job open, and *Complete this service*, which stores the record, sets the completion date and closes the job. Once closed, the record becomes read-only. Authorisation is enforced on entry: a technician who requests a job assigned to someone else is refused and the attempt is logged.

**Completed services** lists the technician's own closed jobs with turnaround days and charges. **Reports** produces a personal activity report over a chosen date range with a breakdown by service type. **Search** is restricted server-side to the technician's own assignments. **Profile** and **Change password** complete the module.

### 4.3.4 Customer Module

The customer module exists to remove the opacity identified in Section 3.6.10.

The **dashboard** shows six counters — total, pending, assigned, in progress, completed and cancelled — the total charged across completed services, the five most recent requests with their current status and assigned technician, and a legend explaining what each status means.

The **service request form** captures the service type and brand from the administrator-maintained catalogues, the model or capacity, the on-site contact person and number, the service location and city, a description of the problem, and a preferred date and time. The form is pre-filled from the customer's profile, which reduces effort and improves accuracy. Validation is enforced on the server as well as in the browser: mandatory fields must be present, the problem description must be substantive, the preferred date may not be in the past, and the selected brand and service type must still exist. On acceptance the system issues a unique service number and takes the customer directly to the request detail screen.

**My requests** lists the customer's complete history, filterable by status and date range, with a total of charges. **Request detail** shows the full record together with a four-stage progress timeline — received, assigned, in progress, completed — the assigned technician's name and contact details, and, once the job is closed, the work performed, the parts used, the charge and the technician's recommendation. A request that has not yet been started may be cancelled from this screen; once work has begun, cancellation is refused and the customer is directed to contact the centre.

**Profile** and **Change password** complete the module.

### 4.3.5 Document, Media and Website Module

Section 3.5 found that the paper system kept no copy of anything a customer brought or a technician produced — warranty cards, receipts, photographs of a fault, written reports — and that what was kept lived in scattered folders. The document module closes that gap by keeping each file with the record it belongs to.

**Documents dashboards.** Each role has a Documents screen (*Documents* for the administrator, *Job Documents* for the technician, *My Documents* for the customer). Each shows four counters — documents available, documents uploaded by the user, documents linked to a request, and storage used — a searchable, filterable list, and an upload panel. Uploading takes a file, a title, a category from a list appropriate to the role, an optional note, and optionally the service request the file belongs to; the choice of request is limited to requests the user is entitled to touch. Technicians and administrators may mark a file *staff only*, hiding it from the customer. An administrator may also upload a general file and share it with one named customer or technician.

**Documents on the request.** Every request detail screen — the administrator's request view, the technician's service update screen and the customer's request view — carries a *Documents for this request* panel listing the files attached to that job and offering an upload form, so that a customer can attach a photograph of the fault when booking and the technician can attach the service report on completion without leaving the job.

**Who sees what.** The administrator sees every document. The uploader always sees their own files. A file attached to a request is seen by the customer who owns the request (unless it is staff-only) and by the technician assigned to it. A general file is seen only by the account it was shared with. These rules are enforced on the server for listing and again for every download, so that knowing a document's number confers no access.

**Home page media.** The *Home Page Media* screen has three tabs. *Hero images* supplies the full-screen background slideshow at the top of the home page; *Gallery* supplies the captioned photo gallery; *Welcome video* holds the one-minute introduction video and its cover image. Each item can be retitled, re-ordered, hidden or deleted, and the public page uses the built-in illustrations and the built-in welcome video until the administrator uploads replacements.

**Site settings.** The *Site Settings* screen gathers the site's identity and appearance in one place. The administrator uploads a logo — shown in the navigation bar, the footer, the sign-in screens and the panel sidebar in place of the standard snowflake mark — and a browser icon; edits the site name and tagline; chooses a brand colour, from which the interface derives the lighter and darker shades used by buttons, links and highlights, so that the whole site is re-coloured from one value; and edits the home page headline (with the words to be highlighted), its introduction, the footer description and the Facebook, WhatsApp and Instagram links shown as icons in the footer. Every value has a default reproducing the delivered design, so nothing changes until the administrator saves, and removing the logo restores the standard mark.

**Profile pictures.** The *My Profile* screen of every role carries a *Profile picture* card with a preview, an upload or change control and a remove button. The picture replaces the user's initials in the sidebar and the top bar; a technician's picture is also shown beside their name in the administrator's workload list and on the *Assigned technician* card of the customer's request, so customers can recognise the person who will arrive.

**Past contracts.** The *Past Contracts* screen records completed contracts with their client, sector, location, completion date and description, and accepts several photographs at once; the first photograph is the cover and any other may be promoted to cover. Visible contracts appear on a public Past Contracts page, filterable by sector, and the three most recent appear on the home page. Each opens a photo viewer with a carousel and thumbnails.

---

## 4.4 Data Flow Diagrams

A data flow diagram models a system as processes that transform data, data stores that hold it, external entities that supply and receive it, and flows that connect them. Three levels are presented: a context diagram establishing the system boundary, a level-one diagram decomposing the system into its major processes, and two level-two diagrams expanding the processes whose internal logic most requires explanation.

**Table 4.5: Data Stores Used in the Data Flow Diagrams**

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

The context diagram treats the whole system as a single process and shows only what crosses its boundary. Its purpose is to establish the scope: who interacts with the system and what passes between them.

**Figure 4.2: Context-Level Data Flow Diagram**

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

**Explanation.** Four external entities interact with the system. The **customer** supplies registration details, service requests, profile updates and cancellations, and receives a service number, the status of each request, the assigned technician's details, and the repair record and charge on completion. The **administrator** supplies reference data, technician records and assignment and status decisions, and receives dashboard totals, request lists, technician workload figures and management reports. The **technician** supplies sign-in credentials, the fact that work has started, and the record of work performed, parts used and charge; and receives the list of assigned jobs with full customer, site and fault detail, together with a personal activity report. The **public visitor**, who has no account, supplies an enquiry or a service number and receives page content or the progress of a request — never the customer's personal details. The diagram shows that all information flows converge on one system; there are no side channels and no separately maintained records, which is precisely the property the manual system lacked.

### 4.4.2 Level-One Data Flow Diagram

The level-one diagram decomposes the single process of Figure 4.2 into the seven major processes of the system and shows the data stores they read and write.

**Figure 4.3: Level-One Data Flow Diagram**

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

**Explanation of each process.**

**Process 1.0 — Manage user accounts and authentication.** Accepts registration details from customers and credentials from all three roles. It writes new customer accounts to D1, reads D1 or D2 or the administrator table to verify credentials, establishes the session that authorises every subsequent process, and records sign-ins, failed sign-ins and password events in D8. Every other process depends on it; no process except public page display and request tracking operates without it.

**Process 2.0 — Submit and validate service request.** Accepts a request from an authenticated customer. It reads D6 to present the available brands and service types and to confirm that the chosen values still exist, validates every field, generates a unique service number, and writes the request to D3 in the New state.

**Process 3.0 — Maintain reference data and technicians.** Accepts brand, service type and technician maintenance from the administrator. It writes to D6 and D2, and reads D3 and D4 to determine whether a deletion would orphan existing records — refusing the deletion if it would.

**Process 4.0 — Assign request to technician.** Accepts an assignment decision from the administrator. It reads D2 joined with D4 and D3 to compute each technician's current workload, which it presents as part of the decision; on submission it writes the assignment to D4, updates the request status in D3, and logs the event in D8. Both writes occur inside one transaction.

**Process 5.0 — Perform and record repair.** Presents the assigned job to the technician, reading D3, D1, D4 and D6. It accepts the record of work performed, parts used and charge, writes it to D5, and updates the request status in D3 — to In Progress on the first save, or to Completed when the technician closes the job. Authorisation is checked against D4 before anything is displayed.

**Process 6.0 — Track status and retrieve records.** Reads D3, D4, D5 and D1 to answer the question "what is the state of this request?" for whichever party is asking. It is the process that serves the customer's dashboard, request history and progress timeline, the administrator's request lists and search, and the public tracking page — the last of which is restricted to progress information only.

**Process 7.0 — Generate reports.** Reads D2, D3, D4 and D5 and writes nothing. It aggregates transactional data over a chosen date range into the four administrative reports and the technician's personal report.

### 4.4.3 Level-Two Data Flow Diagrams

Two processes warrant further decomposition: request processing, because it carries the guard conditions that enforce the life cycle, and report generation, because it is the process that most directly answers the management information problem.

**Figure 4.4: Level-Two Data Flow Diagram for Service Request Processing (Processes 2.0, 4.0 and 5.0 expanded)**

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

**Explanation.** The diagram makes explicit three properties that the manual system could not provide. First, **validation precedes storage** at every point: an incomplete request, an assignment to a disabled technician, or a repair record without a numeric charge is refused rather than stored, which is the structural answer to problem 1 of Section 3.6. Second, **multi-table changes are transactional**: assignment writes to three stores and completion to three, and in each case either all writes succeed or none does, so the data can never record an assignment without a corresponding status change. Third, **authorisation is checked before display, not merely before action**: process 5.1 refuses to show a technician a job belonging to a colleague, and logs the attempt.

**Figure 4.5: Level-Two Data Flow Diagram for Report Generation (Process 7.0 expanded)**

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

**Explanation.** The reporting process reads and never writes, so a report can be produced at any time without risk to the operational data. Each report is a single aggregation over stores that already hold the transactional detail — which is the essential difference from the manual system, where the detail existed only as unaggregatable handwriting. Two derived measures deserve note. **Turnaround** is computed as the difference between the completion date and the request date, and is the measure by which the responsiveness improvement reported by Beniacoub et al. (2021) would be observed in this organisation. **Average turnaround per technician** in report 7.4 supplies the evidential basis for the performance monitoring whose absence was problem 13.

---

## 4.5 Use Case Diagram

The use case model shows what each actor can do with the system. Three actors are authenticated — Administrator, Technician and Customer — and one, the Public Visitor, is not.

**Figure 4.6: Use Case Diagram of the Proposed System**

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

**Table 4.6: Use Case Descriptions**

| Use case | Actor | Precondition | Main flow | Postcondition |
|---|---|---|---|---|
| Register account | Customer | Not signed in; e-mail not already registered | Customer supplies name, e-mail, telephone, address, city, password and security answer; system validates and checks e-mail uniqueness; account created with hashed credentials | Customer account exists in D1 |
| Sign in | All authenticated actors | Account exists and is enabled | Actor supplies identifier and password; system verifies against the stored hash; session established with role; session id regenerated | Authenticated session exists |
| Submit service request | Customer | Signed in | Customer selects service type and brand, enters model, contact person and number, location, city, problem description and preferred date and time; system validates, generates a service number and stores the request | Request stored with status New; service number issued |
| Track request status | Customer | Signed in; request belongs to the customer | System displays current status, progress timeline, assigned technician and, when closed, the repair record and charge | Customer informed |
| Cancel unstarted request | Customer | Request status is New or Assigned | Customer confirms cancellation; system sets status Cancelled and records the reason | Request status Cancelled |
| Manage AC brands | Administrator | Signed in as administrator | Administrator adds, edits or deletes a brand; deletion refused where the brand is referenced by any request | Brand catalogue updated |
| Manage technicians | Administrator | Signed in as administrator | Administrator creates or edits a technician record with credentials and specialisation, or enables/disables the account; deletion refused where assignments exist | Technician record updated |
| Assign request to technician | Administrator | Signed in; request exists and is not completed | System lists technicians with open and completed workload; administrator selects a technician and enters an instruction; system writes the assignment, sets status Assigned and logs the event within one transaction | Assignment stored; request status Assigned |
| Change request status | Administrator | Signed in; request exists | Administrator selects the new status and an optional remark; system refuses completion without a repair record, and refuses Assigned or In Progress without an assignment | Request status updated |
| View assigned services | Technician | Signed in as technician | System lists only the requests assigned to that technician, with full customer, site and fault detail | Technician informed |
| Start work on a job | Technician | Job assigned to this technician and status is Assigned | Technician confirms; system sets status In Progress | Request status In Progress |
| Record work performed & charge | Technician | Job assigned to this technician; status not Completed or Cancelled | Technician enters work performed, parts used, charge and remark; system validates and stores the record | Service record stored; status In Progress |
| Complete service | Technician | As above; repair record valid | Technician confirms completion; system stores the record, sets the completion date, sets status Completed and logs the event within one transaction | Request Completed; record read-only |
| Search service requests | Administrator, Technician, Customer | Signed in | Actor types at least two characters; system queries six fields, scoped by role, and returns results without a page reload | Matching requests displayed |
| Generate reports | Administrator | Signed in as administrator | Administrator selects a report type and date range; system aggregates the transactional data and renders a summary and detail table | Report displayed; printable |
| Generate personal report | Technician | Signed in as technician | Technician selects a date range; system reports jobs assigned, completed, charges and breakdown by service type for that technician only | Report displayed |
| Track by service number | Public Visitor | Service number known | Visitor enters the service number; system displays progress only, never the customer's personal details | Progress displayed |
| Submit enquiry | Public Visitor | — | Visitor enters name, e-mail, telephone and message; system validates and stores the enquiry | Enquiry stored for administrator review |
| Recover password | All authenticated actors | Account exists; security answer known | Actor supplies role, e-mail, security answer and new password; system verifies the answer against its hash and replaces the password hash | Password replaced |

---

## 4.6 Entity Relationship Diagram

The entity relationship diagram models the data the system stores and the associations between the entities. Seventeen entities are implemented. The ten that participate in foreign-key relationships are shown below; `tblpages`, `tblenquiry`, `tblactivitylog`, `tblpartners`, `tblmedia`, `tblsettings` and — logically rather than by foreign key — the uploader and sharing columns of `tbldocuments` stand independently.

**Figure 4.7: Entity Relationship Diagram**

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

**Relationships and cardinality**

**Table 4.7: Entities, Keys and Relationships**

| Relationship | Cardinality | Description | Referential action |
|---|---|---|---|
| `tblusers` → `tblrequest` | 1 : M | One customer may submit many service requests; each request belongs to exactly one customer. | `ON DELETE CASCADE` — deleting a customer removes their requests. The application refuses such a deletion where history exists. |
| `tblbrands` → `tblrequest` | 1 : M | One brand may appear on many requests; each request names at most one brand. | `ON DELETE SET NULL` — history survives the removal of a brand. Application refuses deletion where referenced. |
| `tblservicetype` → `tblrequest` | 1 : M | One service type may appear on many requests; each request names at most one. | `ON DELETE SET NULL`; application refuses deletion where referenced. |
| `tblrequest` → `tblassignment` | 1 : 1 | A request has at most one current assignment, enforced by a unique constraint on `requestid`; reassignment updates the existing row rather than adding another. | `ON DELETE CASCADE` |
| `tbltechnician` → `tblassignment` | 1 : M | One technician may hold many assignments; each assignment names exactly one technician. | `ON DELETE CASCADE`; application refuses deletion of a technician holding assignments. |
| `tbladmin` → `tblassignment` | 1 : M | One administrator may make many assignments; each assignment records at most one assigning administrator. | `ON DELETE SET NULL` — the assignment record survives the removal of an administrator account. |
| `tblrequest` → `tblservicerecord` | 1 : 1 | A request has at most one repair record, enforced by a unique constraint on `requestid`. | `ON DELETE CASCADE` |
| `tbltechnician` → `tblservicerecord` | 1 : M | One technician may produce many repair records; each record names exactly one technician. | `ON DELETE CASCADE` |
| `tblrequest` → `tbldocuments` | 1 : M | One request may carry many documents; a document belongs to at most one request (none for a general file). | `ON DELETE CASCADE` — a request's documents go with it. |
| `tblcontracts` → `tblcontractimages` | 1 : M | One past contract may have many photographs; each photograph belongs to exactly one contract. | `ON DELETE CASCADE`; the application also deletes the image files from disk. |

**Primary keys.** Every table uses a surrogate integer primary key `id` with `AUTO_INCREMENT`. Surrogate keys were preferred to natural keys because the natural candidates — e-mail address, brand name, service number — are all subject to change, and a changing primary key propagates through every foreign key that references it.

**Unique constraints beyond the primary key.** `tbladmin.username`, `tbladmin.email`, `tbltechnician.email` and `tblusers.email` are unique because each is a sign-in identifier. `tblbrands.brandname` and `tblservicetype.servicetype` are unique to prevent duplicate reference entries. `tblrequest.servicenumber` is unique because it is the reference quoted by the customer. `tblassignment.requestid` and `tblservicerecord.requestid` are unique because they express the one-to-one relationships described above.

**Normalisation.** The design satisfies third normal form. All attributes are atomic, so the schema is in first normal form. Every table has a single-column primary key on which all non-key attributes fully depend, satisfying second normal form. No non-key attribute depends on another non-key attribute: brand and service type descriptions are held in their own tables rather than repeated on each request; customer contact details are held once in `tblusers` rather than repeated on each request; and the service charge is held in `tblservicerecord` rather than duplicated on the request. This is the structural elimination of the data duplication identified as problem 4 in Section 3.6.

The one deliberate departure is `tblrequest.contactperson`, `contactnumber`, `servicelocation` and `city`. These duplicate the customer's profile at first sight, but they are not functionally dependent on the customer: the request may concern a different address and a different person on site, and the record must preserve where the work was actually required at the time it was required, even if the customer's profile changes later.

---

## 4.7 Database Design

The physical database is named `acrms` and comprises seventeen InnoDB tables using the `utf8mb4` character set. InnoDB was chosen because it is the only widely available MySQL engine that enforces foreign key constraints, and referential integrity is central to the design.

**Table 4.8: `tbladmin` — system administrators**

| Field | Data type | Key | Description |
|---|---|---|---|
| id | INT(11) AUTO_INCREMENT | PK | Unique administrator identifier |
| adminname | VARCHAR(100) NOT NULL | | Administrator's full name |
| username | VARCHAR(50) NOT NULL | UQ | Alternative sign-in identifier |
| email | VARCHAR(120) NOT NULL | UQ | Sign-in identifier and recovery address |
| mobile | VARCHAR(20) | | Contact telephone number |
| profilepic | VARCHAR(80) | | Random stored name of the profile picture |
| password | VARCHAR(255) NOT NULL | | Bcrypt hash of the password |
| securityans | VARCHAR(255) | | Bcrypt hash of the security answer |
| creationdate | TIMESTAMP DEFAULT CURRENT_TIMESTAMP | | When the account was created |
| updationdate | TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | | When the record was last changed |

**Table 4.9: `tbltechnician` — repair technicians**

| Field | Data type | Key | Description |
|---|---|---|---|
| id | INT(11) AUTO_INCREMENT | PK | Unique technician identifier |
| techname | VARCHAR(100) NOT NULL | | Technician's full name |
| email | VARCHAR(120) NOT NULL | UQ | Sign-in identifier |
| mobile | VARCHAR(20) NOT NULL | | Contact telephone number |
| specialization | VARCHAR(150) | | Types of work the technician is qualified for |
| address | VARCHAR(255) | | Technician's address |
| profilepic | VARCHAR(80) | | Random stored name of the profile picture |
| password | VARCHAR(255) NOT NULL | | Bcrypt hash of the password |
| securityans | VARCHAR(255) | | Bcrypt hash of the security answer |
| status | TINYINT(1) NOT NULL DEFAULT 1 | | 1 = active, 0 = disabled |
| regdate | TIMESTAMP DEFAULT CURRENT_TIMESTAMP | | When the account was created |
| updationdate | TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | | When the record was last changed |

**Table 4.10: `tblusers` — registered customers**

| Field | Data type | Key | Description |
|---|---|---|---|
| id | INT(11) AUTO_INCREMENT | PK | Unique customer identifier |
| fullname | VARCHAR(100) NOT NULL | | Customer's full name |
| email | VARCHAR(120) NOT NULL | UQ | Sign-in identifier |
| mobile | VARCHAR(20) NOT NULL | | Contact telephone number |
| address | VARCHAR(255) | | Customer's address; pre-fills the request form |
| city | VARCHAR(80) | | City or town |
| profilepic | VARCHAR(80) | | Random stored name of the profile picture |
| password | VARCHAR(255) NOT NULL | | Bcrypt hash of the password |
| securityans | VARCHAR(255) | | Bcrypt hash of the security answer |
| status | TINYINT(1) NOT NULL DEFAULT 1 | | 1 = active, 0 = disabled |
| regdate | TIMESTAMP DEFAULT CURRENT_TIMESTAMP | | When the account was created |
| updationdate | TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | | When the record was last changed |

**Table 4.11: `tblbrands` — air conditioner brands**

| Field | Data type | Key | Description |
|---|---|---|---|
| id | INT(11) AUTO_INCREMENT | PK | Unique brand identifier |
| brandname | VARCHAR(100) NOT NULL | UQ | Name of the brand |
| description | VARCHAR(255) | | Note on the equipment types covered |
| creationdate | TIMESTAMP DEFAULT CURRENT_TIMESTAMP | | When the brand was added |
| updationdate | TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | | When the record was last changed |

**Table 4.12: `tblservicetype` — categories of service offered**

| Field | Data type | Key | Description |
|---|---|---|---|
| id | INT(11) AUTO_INCREMENT | PK | Unique service type identifier |
| servicetype | VARCHAR(100) NOT NULL | UQ | Name of the service type |
| description | VARCHAR(255) | | What the service comprises |
| creationdate | TIMESTAMP DEFAULT CURRENT_TIMESTAMP | | When the service type was added |

**Table 4.13: `tblrequest` — customer service requests**

| Field | Data type | Key | Description |
|---|---|---|---|
| id | INT(11) AUTO_INCREMENT | PK | Unique request identifier |
| servicenumber | VARCHAR(20) NOT NULL | UQ | Reference quoted by the customer, `TB-YYYY-NNNNNN` |
| userid | INT(11) NOT NULL | FK → tblusers.id | Customer who submitted the request |
| brandid | INT(11) | FK → tblbrands.id | Brand of the air conditioner |
| servicetypeid | INT(11) | FK → tblservicetype.id | Type of service required |
| acmodel | VARCHAR(100) | | Model or capacity of the unit |
| contactperson | VARCHAR(100) NOT NULL | | Person to be met at the service location |
| contactnumber | VARCHAR(20) NOT NULL | | Telephone number at the service location |
| servicelocation | VARCHAR(255) NOT NULL | | Where the work is required |
| city | VARCHAR(80) | | City or town of the service location |
| problem | TEXT NOT NULL | | Fault as described by the customer |
| preferreddate | DATE | | Date the customer would prefer |
| preferredtime | VARCHAR(30) | | Time slot the customer would prefer |
| status | TINYINT(1) NOT NULL DEFAULT 0 | IX | 0 New, 1 Assigned, 2 In Progress, 3 Completed, 4 Cancelled |
| adminremark | VARCHAR(255) | | Administrator's note, visible to the customer |
| requestdate | TIMESTAMP DEFAULT CURRENT_TIMESTAMP | | When the request was submitted |
| updationdate | TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | | When the record was last changed |

**Table 4.14: `tblassignment` — allocation of a request to a technician**

| Field | Data type | Key | Description |
|---|---|---|---|
| id | INT(11) AUTO_INCREMENT | PK | Unique assignment identifier |
| requestid | INT(11) NOT NULL | UQ, FK → tblrequest.id | The request being allocated |
| technicianid | INT(11) NOT NULL | FK → tbltechnician.id | Technician allocated |
| adminid | INT(11) | FK → tbladmin.id | Administrator who made the allocation |
| assignremark | VARCHAR(255) | | Written instruction to the technician |
| assigndate | TIMESTAMP DEFAULT CURRENT_TIMESTAMP | | When the allocation was made |

**Table 4.15: `tblservicerecord` — record of the repair actually performed**

| Field | Data type | Key | Description |
|---|---|---|---|
| id | INT(11) AUTO_INCREMENT | PK | Unique record identifier |
| requestid | INT(11) NOT NULL | UQ, FK → tblrequest.id | The request the work relates to |
| technicianid | INT(11) NOT NULL | FK → tbltechnician.id | Technician who performed the work |
| workdone | TEXT NOT NULL | | Diagnosis and work carried out |
| partsused | VARCHAR(255) | | Parts and materials consumed |
| servicecharge | DECIMAL(10,2) NOT NULL DEFAULT 0.00 | | Amount charged for the service |
| techremark | VARCHAR(255) | | Recommendation or observation |
| completiondate | TIMESTAMP DEFAULT CURRENT_TIMESTAMP | | When the service was completed |

`DECIMAL(10,2)` is used for the charge rather than a floating-point type, because binary floating point cannot represent decimal currency amounts exactly and would accumulate error when charges are summed in reports.

**Table 4.16: `tblpages` — editable page content**

| Field | Data type | Key | Description |
|---|---|---|---|
| id | INT(11) AUTO_INCREMENT | PK | Unique page identifier |
| pagetype | VARCHAR(30) NOT NULL | UQ | `aboutus` or `contactus` |
| pagetitle | VARCHAR(150) | | Heading displayed on the page |
| pagedescription | TEXT | | Body text |
| email | VARCHAR(120) | | Contact e-mail shown on the page |
| mobile | VARCHAR(60) | | Contact telephone shown on the page |
| address | VARCHAR(255) | | Address shown on the page |
| updationdate | TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | | When the content was last edited |

**Table 4.17: `tblenquiry` — messages from the Contact Us form**

| Field | Data type | Key | Description |
|---|---|---|---|
| id | INT(11) AUTO_INCREMENT | PK | Unique enquiry identifier |
| name | VARCHAR(100) NOT NULL | | Name of the enquirer |
| email | VARCHAR(120) NOT NULL | | E-mail address of the enquirer |
| mobile | VARCHAR(20) | | Telephone number of the enquirer |
| message | TEXT NOT NULL | | Body of the enquiry |
| isread | TINYINT(1) NOT NULL DEFAULT 0 | | 0 = unread, 1 = read |
| postingdate | TIMESTAMP DEFAULT CURRENT_TIMESTAMP | | When the enquiry was submitted |

**`tblpartners` — partner and supplier stores displayed on the public site**

| Field | Data type | Key | Description |
|---|---|---|---|
| id | INT(11) AUTO_INCREMENT | PK | Unique partner identifier |
| partnername | VARCHAR(120) NOT NULL | | Name of the partner store or supplier |
| category | VARCHAR(80) | | What the store supplies, e.g. spare parts |
| location | VARCHAR(150) | | City or community, e.g. Monrovia, Liberia |
| description | VARCHAR(255) | | Short description shown on the public card |
| website | VARCHAR(180) | | Optional link to the store |
| isverified | TINYINT(1) NOT NULL DEFAULT 0 | | 1 = partnership confirmed with the store; 0 = pending |
| sortorder | INT(11) NOT NULL DEFAULT 0 | | Display order, lowest first |
| status | TINYINT(1) NOT NULL DEFAULT 1 | IX | 1 = shown publicly, 0 = hidden |
| creationdate | TIMESTAMP DEFAULT CURRENT_TIMESTAMP | | When the entry was added |
| updationdate | TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | | When the entry was last changed |

The `isverified` column exists for an ethical rather than a technical reason. Naming a real business as a
partner asserts a commercial relationship, and asserting one that has not been agreed would misrepresent
both parties. The system therefore ships with placeholder entries that name no real business, publishes an
entry as a confirmed partner only when the flag is set, labels every unconfirmed entry as *pending
confirmation* on the public page, and refuses to let a placeholder entry — one whose name still contains a
bracketed instruction — be marked confirmed at all. This applies to the partner directory the same
discipline that Section 3.2 applies to the organisation's own history.

**`tblactivitylog` — audit trail**

| Field | Data type | Key | Description |
|---|---|---|---|
| id | INT(11) AUTO_INCREMENT | PK | Unique log entry identifier |
| actorrole | VARCHAR(20) NOT NULL | IX | `admin`, `technician` or `customer` |
| actorid | INT(11) | | Identifier of the acting user, where known |
| action | VARCHAR(80) NOT NULL | | Event, e.g. `login`, `assign_request`, `status_change` |
| details | VARCHAR(255) | | Contextual detail, e.g. the service number affected |
| ipaddress | VARCHAR(45) | | Network address of the request (IPv4 or IPv6) |
| logdate | TIMESTAMP DEFAULT CURRENT_TIMESTAMP | | When the event occurred |

**Table 4.17c: `tbldocuments` — uploaded documents**

| Field | Data type | Key | Description |
|---|---|---|---|
| id | INT(11) AUTO_INCREMENT | PK | Unique document identifier |
| title | VARCHAR(150) NOT NULL | | Title shown in document lists |
| category | VARCHAR(60) NOT NULL | | e.g. Warranty card, Service report, Invoice |
| description | VARCHAR(255) | | Optional note from the uploader |
| originalname | VARCHAR(255) NOT NULL | | File name as uploaded; restored on download |
| storedname | VARCHAR(80) NOT NULL | UQ | Random name of the file on disk |
| mimetype | VARCHAR(100) NOT NULL | | Content type detected from the file itself |
| filesize | INT(11) NOT NULL | | Size in bytes |
| requestid | INT(11) | FK → tblrequest.id | Request the file belongs to; NULL for a general file |
| uploaderrole | VARCHAR(20) NOT NULL | IX | `admin`, `technician` or `customer` |
| uploaderid | INT(11) NOT NULL | IX | Account that uploaded the file |
| sharedrole | VARCHAR(20) | IX | For a general administrator file: role of the account it is shared with |
| sharedid | INT(11) | IX | For a general administrator file: the account it is shared with |
| internal | TINYINT(1) NOT NULL DEFAULT 0 | | 1 = staff only, never shown to the customer |
| uploaddate | TIMESTAMP DEFAULT CURRENT_TIMESTAMP | | When the file was uploaded |

**Table 4.17d: `tblmedia` — home page images and welcome video**

| Field | Data type | Key | Description |
|---|---|---|---|
| id | INT(11) AUTO_INCREMENT | PK | Unique media identifier |
| kind | VARCHAR(20) NOT NULL | IX | `hero`, `gallery` or `video` |
| title | VARCHAR(150) NOT NULL | | Title of the item |
| caption | VARCHAR(255) | | Caption shown in the gallery |
| storedname | VARCHAR(80) NOT NULL | | Random name of the file on disk |
| posterstored | VARCHAR(80) | | Cover image of a video |
| mimetype | VARCHAR(100) NOT NULL | | Detected content type |
| filesize | INT(11) NOT NULL | | Size in bytes |
| sortorder | INT(11) NOT NULL DEFAULT 0 | IX | Display order, lowest first |
| status | TINYINT(1) NOT NULL DEFAULT 1 | IX | 1 = shown, 0 = hidden |
| uploadedby | INT(11) | | Administrator who uploaded it |
| uploaddate | TIMESTAMP DEFAULT CURRENT_TIMESTAMP | | When it was uploaded |

**Table 4.17e: `tblcontracts` — past contracts showcase**

| Field | Data type | Key | Description |
|---|---|---|---|
| id | INT(11) AUTO_INCREMENT | PK | Unique contract identifier |
| title | VARCHAR(150) NOT NULL | | Short description of the contract |
| client | VARCHAR(150) | | Client, named only with permission |
| sector | VARCHAR(60) | | Residential, Commercial, Healthcare, Education, … |
| location | VARCHAR(150) | | Where the work was carried out |
| completiondate | DATE | | When the contract was completed |
| description | TEXT | | Scope of the work |
| sortorder | INT(11) NOT NULL DEFAULT 0 | IX | Display order |
| status | TINYINT(1) NOT NULL DEFAULT 1 | IX | 1 = shown on the website, 0 = hidden |
| creationdate | TIMESTAMP DEFAULT CURRENT_TIMESTAMP | | When the entry was created |

**Table 4.17f: `tblcontractimages` — photographs of a past contract**

| Field | Data type | Key | Description |
|---|---|---|---|
| id | INT(11) AUTO_INCREMENT | PK | Unique image identifier |
| contractid | INT(11) NOT NULL | FK → tblcontracts.id | Contract the photograph belongs to |
| storedname | VARCHAR(80) NOT NULL | | Random name of the file on disk |
| caption | VARCHAR(255) | | Caption shown in the photo viewer |
| filesize | INT(11) NOT NULL | | Size in bytes |
| sortorder | INT(11) NOT NULL DEFAULT 0 | | Order; the first photograph is the cover |
| uploaddate | TIMESTAMP DEFAULT CURRENT_TIMESTAMP | | When it was uploaded |

**Table 4.17g: `tblsettings` — site identity and appearance**

| Field | Data type | Key | Description |
|---|---|---|---|
| settingkey | VARCHAR(60) NOT NULL | PK | Name of the setting, e.g. `site_name`, `logo`, `brand_color`, `hero_title` |
| settingvalue | TEXT | | The value; for the logo and browser icon, the random stored file name |
| updationdate | TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | | When the setting was last changed |

A key–value table was chosen for the settings because they are few, are read together on every page and are added to over time; a new setting needs a default in the code but no change to the database structure.

Files themselves are kept on disk rather than in the database: private documents in `uploads/documents`, which the web server is configured to refuse outright, public images, video, the logo and the browser icon in `uploads/media`, and profile pictures in `uploads/avatars`; script execution is disabled in both public folders. The tables hold only the metadata and the random stored name. This keeps the database small enough to back up easily and lets the web server stream large video files efficiently.

**Table 4.18: Service Request Status Codes**

| Code | Label | Set by | Meaning |
|---|---|---|---|
| 0 | New / Pending | System, on submission | Received; no technician allocated |
| 1 | Assigned | Administrator | A named technician has been allocated |
| 2 | In Progress | Technician, or system on first record save | Work has commenced |
| 3 | Completed | Technician | Work finished; repair record and completion date exist |
| 4 | Cancelled | Customer (if unstarted) or Administrator | Request withdrawn; terminal |

**Indexing.** In addition to the primary and unique keys, an index is defined on `tblrequest.status`, because every dashboard counter, every status filter and every report groups or filters on that column; and on `tblactivitylog.actorrole`. Foreign key columns are indexed automatically by InnoDB.

---

## 4.8 System Architecture

The system implements the classical **three-layer architecture**, in which presentation, application logic and data storage are separated so that each may be changed with minimal effect on the others.

**Figure 4.8: Three-Layer System Architecture**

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

**How information flows between the layers.** Consider the assignment of a service request, which exercises all three layers.

The administrator opens the request detail page. The browser issues an **HTTP GET** carrying the session cookie. The **application layer** receives it, verifies from the session that the user holds the administrator role, and refuses the request otherwise. It then calls the **data layer** with a prepared `SELECT` that joins the request to the customer, brand, service type, assignment, technician and service record tables, and a second prepared query that computes each technician's open and completed workload. The data layer returns result sets as associative arrays. The application layer escapes every value and composes an HTML document, which the **presentation layer** renders — Bootstrap supplying the responsive layout, the custom stylesheet the visual identity.

The administrator selects a technician and submits. The browser performs client-side validation and issues an **HTTP POST** carrying the form fields and the CSRF token. The application layer verifies the token with a timing-safe comparison, re-validates every field on the server — because client-side validation can be bypassed and is therefore treated as a convenience rather than a control — and checks the business rules: the technician must exist and be enabled, and the request must not already be completed. It then opens a **database transaction**, writes the assignment, updates the request status, writes the audit entry, and commits; on any failure it rolls back, so the data can never record a partial assignment. Finally it stores a confirmation message in the session and issues a redirect, so that a browser refresh cannot resubmit the assignment.

The AJAX flows are shorter but follow the same discipline. The live search sends a GET to `ajax/search-requests.php`, which determines the search scope **from the session rather than from the request** — so a technician cannot widen the search to a colleague's jobs by altering a parameter — queries the data layer with bound parameters, and returns an HTML fragment that jQuery inserts into the page. The dashboard poller sends a GET to `ajax/dashboard-stats.php`, which returns JSON scoped to the signed-in role.

**Why this architecture.** Three considerations. Separation of concerns means the interface can be restyled without touching business rules and the database can be tuned without touching either. Centralised enforcement means that because every page routes through the same guards and every query through the same helpers, a security control implemented once applies everywhere. And thin-client deployment means the organisation installs and updates the application in one place, and users need nothing but a browser — which matters where technicians work in the field on mobile handsets.

---

## 4.9 User Interface Design

The interface follows three principles derived from Section 4.2.2 and from the Technology Acceptance Model (Davis, 1989): consistency, so that a control learned in one screen behaves identically in another; economy, so that each screen presents what is needed for one task and no more; and explicitness, so that state and consequence are stated in words rather than implied.

**Login page.** A single page serves all three roles, with a pill selector for Customer, Technician and Administrator. The form takes an identifier and a password, with a reveal control on the password field. Failure produces one message — that the e-mail address or password is incorrect — regardless of whether the account exists, so the form cannot be used to discover accounts. Links to password recovery and to registration sit below.

**Figure 4.10: Sign-in page with the role switch**

![Figure](figures/ui-login.png)

**Registration page.** Open to customers only. It captures name, e-mail, telephone, city, address, password, password confirmation and the security answer, in a two-column layout. The e-mail field checks availability by AJAX as it is typed and reports the result inline; the confirmation field reports whether the passwords match as they are typed. Field requirements are stated beneath the fields rather than only in error messages.

**Panel layout.** All three panels share one shell: a dark sidebar fixed to the left edge of the screen, grouped into labelled sections (for the administrator: Overview, Service desk, Documents & media, People, Catalogue & website, Account), and a sticky top bar carrying the page trail, a search box, a shortcut to the user's documents and the account menu. The sidebar does not scroll with the page — on a long screen such as a report, the navigation remains in view — and a menu longer than the screen scrolls within the sidebar itself. Badges beside menu entries show what is waiting: requests awaiting assignment and unread enquiries for the administrator, new jobs for the technician. On screens narrower than 992 pixels the sidebar slides in over the page from a menu button and is dismissed by tapping outside it or pressing Escape.

**Figure 4.11: Administrator panel on a phone, with the fixed sidebar opened over the page**

![Figure](figures/ui-panel-mobile.png)

**Administrator dashboard.** A greeting banner opens the screen, stating how many requests are waiting for a technician and offering *Assign now*, *Upload document* and *Reports* actions. Below it, eight statistic cards — each showing an icon, a figure and a label and linking to the corresponding filtered list — and a status-mix bar showing the share of requests in each state. A wide panel lists recent requests; a side column carries total recorded charges, the latest documents with an upload button, the technician workload list, and the state of the home page media. The counters refresh by AJAX every thirty seconds.

**Figure 4.12: Administrator dashboard**

![Figure](figures/ui-admin-dashboard.png)

**Technician dashboard.** A greeting banner states how many jobs are open and offers *Upload report* and *My jobs* actions. Four statistic cards follow, then a list of jobs requiring attention ordered by preferred date, each entry carrying the customer, contact number, location and the administrator's instruction, with a single button to open the job. A side column shows the technician's total recorded charges, recent job documents and quick links. The design assumes the technician is checking the day's work on a handset.

**Figure 4.13: Technician dashboard**

![Figure](figures/ui-tech-dashboard.png)

**Customer dashboard.** A welcome banner with the two actions customers most often need — *New service request* and *Upload a document* — six statistic cards, the total charged, the five most recent requests with status and assigned technician, the customer's documents, and a legend explaining what each status means — included because the status vocabulary is the system's principal communication with the customer and cannot be assumed to be self-evident.

**Figure 4.14: Customer dashboard**

![Figure](figures/ui-customer-dashboard.png)

**Document screens.** The Documents screen of each role places the upload panel beside the document list. The upload panel is built around a drop zone: a file may be dragged onto it or chosen by clicking, after which the zone shows the file's name and size and proposes a title from the file name. Each document in the list carries an icon coloured by type (PDF, image, Word, spreadsheet), its category, the request it belongs to as a link, its size, its uploader and date, a *Staff only* marker where applicable, and *Open*, *Download* and *Delete* buttons — *Open* for images and PDFs, which display in the browser, and *Delete* only where the user is entitled to delete. The same list and drop zone appear in the *Documents for this request* panel on every request screen.

**Figure 4.15: Customer’s My Documents screen with the upload drop zone**

![Figure](figures/ui-customer-documents.png)

**Figure 4.16: Documents panel on a service request, showing a staff-only file**

![Figure](figures/ui-request-documents.png)

**Figure 4.17: Administrator’s Documents screen**

![Figure](figures/ui-admin-documents.png)

**Figure 4.18: Home Page Media screen, Welcome video tab**

![Figure](figures/ui-admin-media.png)

**Figure 4.19: Past Contracts management screen**

![Figure](figures/ui-admin-contracts.png)

**Service request form.** Grouped into four labelled sections — equipment, service location and contact, the problem, and preferred appointment — so that a long form reads as four short ones. Fields are pre-filled from the customer's profile. The preferred date control will not accept a date before today. A side column shows the customer's details on file and the catalogue of services offered. An explicit note states that the preferred date is a request and not a confirmed appointment, which manages expectation at the point where it is formed.

**Figure 4.20: Service request form**

![Figure](figures/ui-new-request.png)

**Service request management.** The administrator's list carries a filter bar for status, date range and keyword, and a table with the service number, customer, service and brand, location, technician, status badge, charge and date. The detail screen places the request and repair record on the left and the customer record, assignment panel and status panel on the right. The technician selector shows each technician's open and completed counts inline in the option text, so the workload information is present at the moment of decision rather than a screen away.

**Figure 4.21: Service request detail with assignment and status panels**

![Figure](figures/ui-admin-request.png)

**Technician service update.** Job detail on the left; the repair record form on the right. A *Start work* prompt appears while the job is unstarted. The form offers two distinct submit actions — *Save progress* and *Complete this service* — with a sentence beneath explaining the difference, because the distinction between saving and closing is exactly the kind of consequence that is easy to misjudge. Completing prompts for confirmation, and once complete the form renders read-only with an explanatory banner.

**Reports.** A control bar selects the report and the date range; a summary panel of derived figures sits above a detail table; a footer records who generated the report and when. A print control is provided on every report, and the print stylesheet suppresses navigation, sidebar and buttons so that the printed output is a clean document suitable for filing or saving as PDF.

**Profile management.** One shared screen serves all three roles, rendering the fields appropriate to each, with a *Profile picture* card above the account summary. Choosing a file shows it immediately in the circular preview before it is uploaded. Alongside it sit the account summary and a note explaining that passwords are stored only as hashes and cannot be read by anyone, including the administrator — stated because users reasonably want to know what becomes of the credential they supply.

**Figure 4.22: Customer’s My Profile screen with a profile picture**

![Figure](figures/ui-profile.png)

**Site Settings.** The settings screen places the logo and browser-icon cards, each with its current image on a chequered background and upload, replace and remove controls, beside a single form grouped into *Identity* (name, tagline and a colour picker with a reset to the original blue), *Home page* (headline, highlighted words and introduction) and *Footer and social media*. A preview shows how the brand will look in the navigation bar, and links at the foot of the form point to the screens where contact details and home-page images are edited, so the administrator is not left wondering where other content lives.

**Figure 4.23: Site Settings screen**

![Figure](figures/ui-admin-settings.png)

**Public home page.** The public site carries the organisation's presentation to customers who have not yet registered, and its design was treated accordingly. A full-screen hero section opens the page: the background is a slideshow of the images uploaded by the administrator, cross-fading every six and a half seconds with indicator bars for manual control, beneath a dark gradient that keeps the headline legible over any photograph. Over it sit the headline, the primary calls to action — *Book a Service* and *Watch Welcome Video* — and a card with an inline request-tracking form and live figures for services, brands and technicians, so that a returning customer with a service number need go no further. The navigation bar is transparent over the hero and turns solid as the page scrolls.

**Figure 4.24: Home page hero with the image slideshow and tracking card**

![Figure](figures/ui-home-hero.png)

Below the hero, a strip of live figures — jobs completed, active technicians, brands serviced and round-the-clock booking — counts up as it scrolls into view. The **welcome video** section follows: a sixty-second video introducing the centre, its services, the four-step request process and online tracking, presented in a frame with a cover image, a play button and its duration, playing only when the visitor chooses to play it so that no data is consumed unasked. The remaining sections present the services offered, the four-step workflow, the system's capabilities, a **photo gallery** whose images open enlarged in a viewer, the **past contracts** showcase, a scrolling band of the brands serviced, the partner store directory and a closing call to action. Inner public pages — About Us, Contact Us, Past Contracts and request tracking — carry a shorter banner with a breadcrumb, so that the site reads as one design; the tracking page shows a request's progress as a four-step indicator above its timeline.

**Figure 4.25: Welcome video section of the home page**

![Figure](figures/ui-home-video.png)

**Figure 4.26: Public request tracking page showing the four-step progress indicator**

![Figure](figures/ui-track.png)

**Animation and responsiveness.** Sections, cards and headings are revealed as they scroll into view using the AOS (Animate On Scroll) library — fading up, sliding in from the side or zooming slightly, with short staggered delays across rows of cards. The effect is applied once per element and kept brief (0.7 seconds) so that it guides the eye without delaying reading. It is disabled automatically when the user's device requests reduced motion, and the page is styled so that all content remains visible if scripting is unavailable. Every layout is built on the Bootstrap grid and was checked from a 375-pixel phone width upward; horizontal overflow is clipped so that sideways scrolling never appears on a phone.

**Figure 4.27: Home page at phone width (390 pixels)**

![Figure](figures/ui-home-mobile.png)

**Sign-in and registration.** The authentication screens use a split layout: a branded panel with a background image and a statement of how the user's data is protected on the left, and the form on the right. The role selector on the sign-in page is a three-way switch — Customer, Technician, Admin — and the fields carry icons. On a phone the branded panel is omitted and the form fills the screen.

The built-in artwork is original scalable vector graphics created for this project and served from the application's own `assets/img` folder, and the built-in welcome video and its cover image were produced for the project as an animated presentation of the centre's services. These defaults are used only until the administrator uploads real photographs and a recorded video through Home Page Media, so the site is complete on the day of installation yet can carry the organisation's own pictures without any change to the code. The typeface, Plus Jakarta Sans, and every library are served from the application itself, so the site renders identically without internet access. Decorative images carry empty alternative text and `aria-hidden`, while gallery and contract photographs carry their captions as alternative text.

**Cross-cutting conventions.** Mandatory fields are marked with a red asterisk. Status is always shown as a coloured badge carrying the status word, never colour alone. Destructive actions require confirmation. Every list has an explicit empty state that says what to do next rather than showing a blank table. Confirmation and error messages appear as dismissible banners at the top of the content area and clear themselves after a few seconds. Status is shown as a tinted pill with a coloured dot and the status word. The sidebar is fixed in place on every screen size — beside the content on large screens, sliding over it below 992 pixels — and tables scroll within their own container so the page never scrolls sideways.

---

## 4.10 System Security

Security was treated as a design property rather than an addition. The measures below correspond to NFR-09 to NFR-15 and address problem 12 of Section 3.6.

**Authentication.** Credentials are verified with PHP's `password_verify()` against a bcrypt hash produced by `password_hash()`. No password is stored, transmitted or logged in readable form, and no code path exists by which a stored password could be recovered — a property stated explicitly to users on the profile screen. When PHP's default hashing cost changes, `password_needs_rehash()` causes the stored hash to be upgraded silently on the next successful sign-in. Failed attempts are recorded in the activity log with the address attempted, so repeated failures against an account are visible.

**Password protection.** The password policy requires at least eight characters including a letter and a digit, enforced on the server. Security answers are hashed with the same function and normalised to lower case before hashing, so recovery does not depend on the user reproducing their original capitalisation. A password change requires the current password to be presented and verified first, so that an unattended signed-in session cannot be used to lock the owner out.

**Authorisation.** Every protected page begins with a call to `requireRole()`, which redirects an unauthenticated visitor to the sign-in page — remembering where they were going — and redirects an authenticated user holding a different role to their own dashboard. Authorisation extends beyond the page to the individual record: a technician opening a job verifies that the assignment belongs to them, and a customer opening a request verifies that the request is theirs. Both refusals are logged. The AJAX endpoints derive their scope from the session rather than from a request parameter, which closes the obvious avenue for privilege escalation.

**Session management.** Sessions use a named cookie configured `HttpOnly`, so it cannot be read by script; `SameSite=Lax`, which blocks the cross-site request patterns that carry CSRF; and `Secure` automatically when the connection is HTTPS. The session identifier is regenerated on sign-in, defeating session fixation. Sign-out clears the session array, expires the cookie and destroys the session on the server.

**Input validation.** Every input is validated on the server irrespective of what the browser checked. E-mail addresses are validated with `filter_var()`; telephone numbers against a permitted character set and digit-count range; dates with `checkdate()`, so that a syntactically well-formed but non-existent date is rejected; numeric fields for type and range; and text fields for minimum and maximum length. Identifiers arriving in the URL are cast to integers before use. Client-side validation is provided for convenience and is never relied upon.

**SQL injection prevention.** Every database access in the system uses a PDO prepared statement with bound parameters. No user-supplied value is ever concatenated into SQL text. Emulated prepares are disabled, so statements are prepared by the MySQL server itself and parameters are transmitted separately from the statement. Where a table name must vary — in the shared profile and password screens — it is supplied by the calling page from a fixed literal and never from user input.

**Cross-site scripting prevention.** All dynamic output passes through an escaping helper applying `htmlspecialchars()` with `ENT_QUOTES` and UTF-8. Administrator-edited page content is escaped and rendered with line breaks preserved rather than as HTML, so that the page management function cannot be used to inject script into the public site.

**Cross-site request forgery prevention.** A cryptographically random token is generated per session and embedded in every state-changing form. Submissions are verified with `hash_equals()`, a timing-safe comparison, and a request failing verification is rejected with HTTP 403 (Forbidden) and an explanatory message rather than being silently processed.

**File upload security.** Uploads are the most direct route by which an attacker might place a harmful file on a server, so every file is checked three ways before it is kept: its size against a per-type limit (10 MB for documents, 8 MB for images, 38 MB for video, 3 MB for profile pictures, 2 MB for the logo and browser icon); its extension against an allow-list (PDF, Word, Excel, CSV, text, JPEG, PNG and WebP for documents; images only for the gallery, hero and contracts; MP4 and WebM for video); and its actual content type, detected from the file's bytes by PHP's `finfo`, which must agree with the extension — so a script renamed `invoice.pdf` is refused. Accepted files are stored under a random 32-character name, so a user can neither choose the name on disk nor overwrite another file, and the original name is kept only in the database. Private documents live in a folder the web server refuses to serve at all; they are delivered only by `documents/download.php`, which re-applies the access rules of Section 4.3.5 on every request and sends the file with `X-Content-Type-Options: nosniff`. The public media and profile-picture folders have script execution disabled, so even a file that somehow arrived there could not be run. Vector (SVG) images are deliberately not accepted for the logo or pictures, because an SVG file can carry script. When a profile picture, logo or icon is replaced or removed, the old file is deleted from disk. Links entered in Site Settings must be complete `https://` addresses, which excludes `javascript:` links, and the brand colour must be a six-digit hexadecimal value before it is written into the page's style. Attempts to open a document without permission are recorded in the activity log.

**Access control and data protection.** Beyond role separation: the public tracking page returns progress information only and never the customer's name, e-mail address or telephone number; error messages on sign-in do not distinguish an unknown account from a wrong password; deletion of records carrying history is refused in favour of disabling; and the activity log records sign-ins, failed sign-ins, assignments, status changes, profile updates and password events with actor, action, detail, IP address and timestamp — the audit trail that paper records cannot provide.

**Deployment note.** `APP_DEBUG` in `config/config.php` controls error display and the demonstration credentials shown on the sign-in page. It must be set to `false` before any deployment beyond the development machine, and `install.php` must be deleted once installation is complete, since it is capable of rebuilding the database. Both requirements are stated in the installer itself and in the recommendations of Section 5.7.

---

## 4.11 System Implementation

**Table 4.19: Development and Deployment Environment**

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

**Code organisation.** The application comprises seventy PHP files organised by responsibility. `config/` holds configuration and the database layer. `includes/` holds the shared helper library, the public and panel layouts, the role-driven sidebar, and the two screens shared by all three roles — profile and password change — which are parameterised by role and table so that one implementation serves three modules. `auth/`, `admin/`, `technician/` and `customer/` hold the role modules. `ajax/` holds the three asynchronous endpoints. `documents/` holds the permission-checked download script, `includes/uploads.php` the file validation, storage and access rules shared by the document, media, contract and profile-picture screens, and `includes/site.php` the site settings used by every layout. `uploads/` holds the stored files. `assets/` holds the stylesheet, the script, the self-hosted libraries, the built-in artwork and the default welcome video. `tests/` holds the regression suite. `database/` holds the schema and seed data, and `install.php` at the root creates the database in one step.

Three conventions keep the codebase consistent. Every page includes `includes/functions.php`, which transitively loads configuration and the database layer, so no page manages its own bootstrapping. Every database access goes through one of five helpers — `q()`, `fetchOne()`, `fetchAll()`, `fetchValue()` and `countRows()` — each of which takes bound parameters, which is what makes the guarantee in Section 4.10 verifiable by inspection. And every page sets `$pageTitle` and `$activeMenu` before including the layout, so navigation state is handled in one place.

**Implementation sequence.** The system was built in the order in which its parts depend on one another. The database schema was created first, since every module reads from it. The configuration, database layer and helper library followed, establishing the security primitives before any page could be written in a way that bypassed them. The layouts were built next, then the authentication module, since every subsequent module depends on the session it establishes. The three role modules were then implemented in the order in which data flows through them — customer request submission, administrator assignment, technician recording — so that each could be tested against real data produced by the preceding one. The AJAX endpoints and the installer were completed last.

**Verification during implementation.** Every file was checked for syntax errors as it was written. On completion, the whole application was exercised end to end through its HTTP interface by an automated regression suite, kept with the project as `tests/regression-test.mjs` so that it can be re-run after any change. The suite registers a customer, signs in, submits a service request, assigns it as administrator, records and completes it as technician, and verifies that the customer can then see the repair record and charge. It confirms that unauthenticated visitors are redirected, that each role is refused the others' pages, that a forged CSRF token is rejected, that a request cannot be completed before a repair record exists, that the public tracking page does not disclose the customer's e-mail address, and that the AJAX endpoints refuse unauthenticated callers; it uploads documents as customer and technician and checks every access rule, uploads and removes home page media, records and deletes a past contract, sets and removes a profile picture for each role, changes the site settings and logo and restores them, and exercises password change and recovery. Ninety-three checks are executed and all pass. The results are reported in full in Chapter Five.

**Deployment.** Installation requires the project folder to be placed in the web root, Apache and MySQL to be started, and `install.php` to be opened once in a browser. The installer creates the database, builds all seventeen tables, loads the reference data — eleven brands and ten service types — creates the page content, and seeds an administrator, three technician accounts and one demonstration customer. Alternatively `database/acrms.sql` may be imported through phpMyAdmin, with identical results. The application derives its own base URL at runtime, so it functions correctly regardless of the folder name it is installed under, including names containing spaces. An existing installation of the earlier version is brought up to date by importing `database/upgrade-v2.sql` to `database/upgrade-v5.sql` in order, which add the document, media, contract and settings tables and the profile-picture columns without touching existing data. The optional `database/sample-test-data.sql` loads clearly-labelled fictitious requests for demonstration and testing. The only configuration a deployer must consider is the database password in `config/config.php`, and the `APP_DEBUG` flag, which must be turned off before the system leaves the development machine.
