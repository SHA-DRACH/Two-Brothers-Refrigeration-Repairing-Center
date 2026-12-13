# CHAPTER ONE

# INTRODUCTION

## 1.1 Background of the Study

Information and Communication Technology (ICT) has become the principal instrument through which modern organisations organise work, store information and serve customers. What was once a specialised concern of large corporations is now embedded in the daily operations of enterprises of every size, because computing devices, internet access and open-source software have become progressively cheaper and easier to obtain. Within this movement, the computerised management system has emerged as one of the most widely adopted forms of business technology. A computerised management system captures the routine transactions of an organisation, stores them in a structured database, and returns them to management in the form of ordered information that supports supervision and decision-making (Laudon & Laudon, 2022). Where an organisation previously depended on registers, notebooks, receipts and personal recollection, a computerised system substitutes a single, searchable and durable record.

Air conditioning has become an essential service rather than a luxury in tropical and sub-tropical regions. Offices, banks, hotels, clinics, shops, government buildings and increasingly private residences depend on air conditioning units for thermal comfort, for the preservation of equipment, and in health facilities for the safe storage of medicines and the operation of sensitive instruments. Air conditioners, however, are mechanical and electrical assemblies whose performance deteriorates measurably with use. Empirical monitoring of residential cooling systems has shown that unattended units lose efficiency year after year, and that the rate of loss is governed by the age of the equipment, the operating environment and, decisively, the maintenance regime applied to it (Fenaughty, 2018). A unit that is cleaned, recharged and inspected on schedule consumes less energy, cools more effectively and survives considerably longer than one that is repaired only when it fails. Repair and maintenance service providers therefore occupy an important economic position: they protect a substantial capital investment held by households, businesses and public institutions.

The efficiency with which such a provider manages its own work determines whether that protective role is fulfilled. Maintenance is not simply a technical activity; it is an information-intensive one. To serve customers well, a repair centre must know who requested service and when, what equipment is involved, what fault was reported, which technician was assigned, what work was performed, what parts were used, what was charged, and whether the customer was satisfied. When this information is dispersed across paper records and individual memory, the organisation cannot answer basic questions about its own operations. The maintenance management literature has long argued that effective maintenance without computer-based support is, in practice, extremely difficult to sustain (Wienker et al., 2016). This is precisely the reasoning behind the Computerised Maintenance Management System (CMMS), which consolidates work requests, work orders, technician assignments, asset histories and maintenance reports into a single application.

In Liberia, the environment for such systems has improved appreciably. Mobile connectivity is widespread, with cellular connections equivalent to 87.1 per cent of the population at the beginning of 2024, while internet users stood at approximately 1.65 million, or 30.1 per cent of the population (Kemp, 2024). This means that a substantial and growing proportion of the customers served by an urban repair business can reach a web application from a mobile handset. At the same time, research on small and medium enterprises in sub-Saharan Africa indicates that digital technology adoption among such firms remains comparatively low and is shaped by economic, market and socio-technical constraints rather than by the unavailability of technology as such (Achieng & Malatji, 2022). Small service enterprises consequently continue to operate manual systems even where affordable alternatives exist.

Two Brothers Refrigeration Repairing Center is a Liberian enterprise engaged in the repair and maintenance of air conditioning and refrigeration equipment. Like many enterprises of comparable size, it administers its service operations through manual and verbal procedures: customers make contact in person or by telephone, requests are written down, technicians are assigned informally, and records of completed work are kept on paper. As demand grows, these procedures become progressively less adequate. Requests are mislaid, past service histories cannot be retrieved quickly, technician workload is not visible to management, and reports must be assembled by hand from scattered records. The present study responds to this situation by designing and implementing a web-based Air Conditioner Repair and Maintenance Management System for the organisation — a system that allows customers to submit and track requests online, allows administrators to assign and monitor work, allows technicians to record and complete jobs, and maintains a centralised database from which accurate reports can be produced.

> **Note on organisational information.** Statements made in this study concerning the internal operations of Two Brothers Refrigeration Repairing Center are based on the system study conducted for this project. Any specific detail of the organisation's history, ownership, staffing or address that is not presented here as verified should be confirmed with the organisation's management before final submission. This position is maintained consistently throughout the report, particularly in Chapter Three.

---

## 1.2 Problem Statement

Two Brothers Refrigeration Repairing Center currently administers its repair and maintenance operations through a manual, paper-based and largely verbal system. Every stage of the service cycle — from the moment a customer reports a fault to the moment the completed job is filed — depends on handwritten entries, physical documents and the personal recollection of the staff involved. A system of this kind is workable while the volume of work is small and the same few individuals handle every transaction. It ceases to be workable as customer numbers grow, as the number of technicians increases, and as management begins to require evidence about performance rather than impressions. The difficulties that follow are not isolated inconveniences; they interact with one another and compound into a general weakening of service delivery.

**Manual record keeping.** All customer particulars, reported faults, assignment decisions and completed repairs are recorded by hand in registers, jobbooks and loose receipts. Handwritten records are slow to create, inconsistent in the level of detail captured, and dependent on the legibility and diligence of whoever writes them. Because there is no enforced structure, one entry may record a customer's telephone number and address while another omits both, so the organisation cannot rely on its own records being complete.

**Difficulty in retrieving customer and service records.** Paper records are stored in the sequence in which they were created, not in a form that can be searched. To answer a question as simple as "when was this customer's unit last serviced, and what was done to it?", a staff member must locate the correct register and read through it. Where a customer has been served several times over a period of years, reconstructing that history may require consulting several different books. Retrieval that should take seconds takes many minutes, and frequently ends without a definite answer.

**Loss, damage and duplication of records.** Paper is physically vulnerable. Documents are misplaced, damaged by moisture or handling, or removed and not returned. When a record cannot be found, the information it contained is lost permanently, because no second copy exists. The opposite failure occurs just as often: because there is no single authoritative register, the same customer may be entered afresh on each visit, producing multiple partial records for one person. Duplication makes the customer base impossible to count accurately and fragments the service history of individual equipment across several unlinked entries.

**Delays in processing service requests.** A request must be received by someone physically present or reachable by telephone, written down, brought to the attention of the person who assigns work, and then communicated to a technician. Each of these handovers introduces waiting time, and each depends on the availability of a particular individual. Requests received when the responsible officer is absent, or during busy periods, may wait considerably longer than necessary before any action is taken. The customer, meanwhile, has no way of knowing whether the request has been acted upon at all.

**Inefficient technician assignment.** Assignment is made informally, on the basis of who is thought to be free and who is remembered as being suitable for the job. Because there is no consolidated view of the work already allocated to each technician, assignment cannot be balanced. Some technicians accumulate more jobs than they can complete promptly while others are underused. The competence profile of technicians is likewise held informally, so a job requiring particular experience may be given to someone less suited to it. The consequence is uneven turnaround times that appear arbitrary to customers.

**Poor tracking of service progress.** Once a technician leaves with an assignment, the organisation loses reliable visibility of the job. Whether work has begun, whether it is awaiting a spare part, whether it has been completed, and what was actually done are all known only to the technician until a report is made. Management therefore cannot state with confidence how many jobs are outstanding at any moment, nor identify which jobs have been open longest. Problems surface only when a customer complains.

**Difficulty in monitoring technician performance.** Because completed work is not recorded in a form that can be aggregated, the organisation has no dependable measure of how many jobs each technician handles, how long each takes, how much revenue each generates, or how often work has to be repeated. Supervision, recognition and corrective action are consequently based on impression rather than evidence, which is unfair to conscientious staff and permits poor performance to persist unnoticed.

**Difficulty in generating reports.** Any report — the number of requests received in a month, the value of services completed in a quarter, the workload of a named technician, the list of jobs still pending — must be compiled by manually counting and transcribing entries from registers. The exercise is slow, tedious and prone to arithmetic and transcription error. In practice, reports of this kind are prepared rarely or not at all, which means management operates without the information it needs for planning, pricing and staffing decisions.

**Poor communication between customers, administrators and technicians.** Communication depends on telephone calls and face-to-face conversation. Customers telephone repeatedly to ask about the status of their requests, occupying staff time in answering questions that a record system could answer automatically. Instructions passed verbally between administrators and technicians are not documented, so disputes arise over what was agreed, what fault was reported, and what charge was quoted. Nothing in the process produces a written trail that all three parties can consult.

**Limited customer access to request information.** The customer has no independent means of confirming that a request was registered, of learning which technician was assigned, of following the progress of the repair, or of reviewing what was done and charged on previous occasions. This absence of transparency erodes confidence, generates avoidable enquiries, and makes it difficult for the organisation to demonstrate that it has served a customer well over time.

**Data security concerns.** Paper records cannot be meaningfully protected. Anyone with physical access to the premises can read, copy, alter or remove them, and an alteration leaves no trace. Customer names, addresses, telephone numbers and details of the equipment installed at their premises are commercially and personally sensitive, yet no access control, audit trail or backup exists. A fire, flood or theft would destroy the organisation's entire operational history at once.

**Increased administrative workload.** Taken together, the preceding difficulties impose a heavy clerical burden. Staff spend a substantial part of the working day writing, searching, telephoning and reconciling records rather than serving customers or supervising technical work. The cost of this effort rises with every additional customer, so the manual system actively limits how far the business can grow.

**Cumulative effect on service quality and customer satisfaction.** The individual weaknesses converge on a single outcome. Customers wait longer than necessary, are uncertain whether their requests are progressing, receive inconsistent quotations, and cannot obtain a record of past work. Management cannot measure the problem, and therefore cannot systematically correct it. In a competitive service market, this translates directly into lost repeat business and diminished reputation.

The evidence of maintenance management research is that these are structural rather than incidental problems, and that they are resolved by consolidating maintenance information into a computerised system rather than by exhorting staff to keep better paper records (Lopes et al., 2016; Wienker et al., 2016). What Two Brothers Refrigeration Repairing Center requires is a single, centralised, access-controlled application in which customers register requests directly, administrators assign and monitor those requests against a visible record of technician workload, technicians record their work and charges as it is completed, and management retrieves accurate reports on demand. The design and implementation of such a system is the problem that this study addresses.

---

## 1.3 Objectives of the Study

### 1.3.1 General Objective

To implement an Air Conditioner Repair and Maintenance Management System for Two Brothers Refrigeration Repairing Center, Liberia, in order to improve service delivery, enhance operational efficiency, and facilitate effective management of repair and maintenance activities.

### 1.3.2 Specific Objectives

1. To examine the existing air conditioner repair and maintenance management processes at Two Brothers Refrigeration Repairing Center, Liberia.
2. To identify the challenges associated with the current manual system used for managing customer requests, technician assignments, and service records.
3. To design and implement a web-based Air Conditioner Repair and Maintenance Management System for automating repair and maintenance operations.
4. To provide a platform that enables customers to submit and track repair and maintenance service requests online.
5. To facilitate efficient management of technicians and service assignments by administrators.
6. To generate accurate reports and maintain a centralized database for effective decision-making and improved service delivery.

---

## 1.4 Research Questions

The study is guided by the following six research questions, each of which corresponds directly to one of the specific objectives stated in Section 1.3.2.

1. How are air conditioner repair and maintenance management processes currently carried out at Two Brothers Refrigeration Repairing Center, Liberia?
2. What challenges are associated with the current manual system used for managing customer requests, technician assignments, and service records?
3. How can a web-based Air Conditioner Repair and Maintenance Management System be designed and implemented to automate repair and maintenance operations?
4. In what ways can the proposed system enable customers to submit and track repair and maintenance service requests online?
5. How can the proposed system facilitate efficient management of technicians and service assignments by administrators?
6. To what extent can the proposed system generate accurate reports and maintain a centralized database that supports effective decision-making and improved service delivery?

**Table 1.1: Mapping of Specific Objectives to Research Questions**

| No. | Specific Objective | Corresponding Research Question | Addressed Principally In |
|---|---|---|---|
| 1 | Examine existing processes | RQ1 — How are processes currently carried out? | Chapter Three, Section 3.5 |
| 2 | Identify challenges of the manual system | RQ2 — What challenges arise from the manual system? | Chapter Three, Section 3.6 |
| 3 | Design and implement the web-based system | RQ3 — How can the system be designed and implemented? | Chapters Four and Five |
| 4 | Enable online customer requests and tracking | RQ4 — How does the system enable submission and tracking? | Chapter Four, Section 4.3.4; Chapter Five, Section 5.3.3 |
| 5 | Facilitate technician and assignment management | RQ5 — How does the system support assignment management? | Chapter Four, Sections 4.3.2 and 4.3.3; Chapter Five, Sections 5.3.4 and 5.3.5 |
| 6 | Generate reports and maintain a central database | RQ6 — To what extent are reports and central data achieved? | Chapter Four, Sections 4.6–4.7; Chapter Five |

---

## 1.5 Significance of the Study

The value of this study is best understood by considering what changes for each of the parties affected by it.

**Customers** gain, for the first time, a direct and independent channel to the service provider. A customer can register once, submit a request from a computer or mobile handset without travelling to the premises or waiting for a telephone line to be answered, and afterwards see for themselves whether the request is pending, assigned, in progress, completed or cancelled. The uncertainty that presently drives repeated follow-up calls is removed. Equally important, the customer accumulates a personal service history: a durable record of every unit serviced, every fault reported, every repair performed and every amount charged. That record is useful when a fault recurs, when a warranty claim is made, and when deciding whether a unit should be repaired again or replaced.

**Technicians** benefit from receiving work in a documented rather than a verbal form. Each assignment carries the customer's contact details, the service location, the brand and type of unit, and the description of the fault, so the technician arrives prepared rather than partially informed. Recording work performed and charges applied within the system creates a defensible record of what was done, which protects the technician in the event of a dispute and produces an accurate, cumulative account of individual output that can support recognition and advancement.

**Administrators** obtain the operational visibility that the manual system withholds. A dashboard showing total requests, pending requests, assigned requests, completed services and cancellations converts a scattered set of paper entries into an immediate statement of the organisation's position. Assignment decisions can be made against a visible record of each technician's current workload rather than by recollection, and outstanding jobs can be identified before they become complaints. Report generation, which previously consumed hours of clerical effort, is reduced to the selection of a date range.

**Two Brothers Refrigeration Repairing Center**, as an enterprise, gains a permanent and protected institutional memory. Its customer base becomes countable, its service history becomes searchable, and its revenue from completed services becomes measurable. These are the foundations on which a small business plans capacity, prices its services, identifies its most valuable customers and demonstrates its track record to institutional clients who require evidence of reliability before awarding maintenance contracts. The organisation also acquires a platform that can grow — additional technicians, brands and service types can be accommodated without any corresponding increase in clerical labour.

**Software developers** may use the design artefacts produced by this study — the requirements specification, data flow diagrams, use case model, entity relationship diagram and database schema — as a reference architecture when building service management applications for comparable enterprises. The design deliberately uses a widely available and inexpensive technology stack, which makes it straightforward to adapt.

**Researchers** are provided with a documented case of information systems implementation in a small service enterprise in Liberia. Studies of computerised maintenance management have concentrated overwhelmingly on large industrial, healthcare and facilities organisations; documented cases drawn from small enterprises in West Africa are comparatively scarce, and this study contributes to closing that gap.

**Students** of software engineering and information systems are offered a complete worked example that connects a real organisational problem to requirements analysis, system design, implementation, testing and evaluation. The progression from Chapter Three's problem analysis to Chapter Four's design decisions demonstrates the discipline of justifying each feature by reference to an identified deficiency rather than to preference.

**The wider service industry** in Liberia and comparable settings stands to benefit indirectly. The operational pattern addressed here — a customer reports a fault, an administrator assigns a field worker, the field worker performs and records the work, and management requires reports — is common to generator servicing, plumbing, electrical contracting, appliance repair, vehicle servicing and equipment maintenance generally. The system implemented in this study is directly transferable, with modest modification, to any of these trades.

---

## 1.6 Scope and Limitations of the Study

### 1.6.1 Scope

The study covers the analysis of the existing repair and maintenance management processes at Two Brothers Refrigeration Repairing Center, Liberia, and the design, implementation and testing of a web-based system to replace those processes. Functionally, the implemented system covers the following areas.

*Customer management* comprises online self-registration by customers, secure authentication, maintenance of customer profile information including an optional profile picture, password change and password recovery, and the administrator's ability to view and manage registered customer records.

*Service request management* comprises the submission of service requests by registered customers through an online form capturing contact details, service location, air conditioner brand, service type, description of the reported problem and preferred service information; the administrator's review of submitted requests; and the progression of each request through defined status values from new through assigned and in progress to completed or cancelled.

*Technician management* comprises the creation of technician accounts by the administrator, the updating of technician information, the viewing of technician records, and the administration of technician account access.

*Technician assignment* comprises the allocation of a service request to a named technician by the administrator, the recording of the assignment date, and the presentation of assigned work in the technician's own dashboard.

*Service tracking and repair status* comprises the updating of request status by administrators and technicians, the visibility of current status to the customer who owns the request, and the maintenance of the request life cycle from submission to closure.

*Service charges* comprises the entry of repair and service charges by the technician upon completion of work, and the display of those charges to the administrator and to the customer concerned.

*Reporting* comprises the generation of reports by date range covering service requests, completed services, technician activity and recorded service charges, together with dashboard summaries of totals by status.

*Database management* comprises a centralised MySQL relational database holding all administrator, technician, customer, brand, service type, request, assignment and service record data, with referential integrity enforced between related tables.

*User authentication* comprises role-separated login for administrators, technicians and customers, hashed password storage, session-based access control, controlled logout, and password recovery.

*Document management* comprises the uploading, viewing, downloading and deletion of documents by all three roles — warranty cards, purchase receipts and photographs of faults by customers; service reports, photographs of work and parts receipts by technicians; and invoices, quotations, agreements and policies by administrators — with each document optionally attached to a service request and visible only to the people entitled to see it.

*Public website content* comprises the editable About Us and Contact Us pages, a home page whose hero slideshow and photo gallery are drawn from images uploaded by the administrator, a one-minute welcome video that the administrator may replace, a showcase of past contracts with their photographs, and site settings through which the administrator changes the logo, browser icon, site name, tagline, brand colour, home-page headline, footer text and social-media links.

Technologically, the scope is limited to a web application implemented in PHP with a MySQL database, using HTML, CSS, JavaScript, AJAX, jQuery, Bootstrap and the AOS (Animate On Scroll) library in a responsive presentation layer, developed and deployed on the XAMPP stack and tested in the Google Chrome, Mozilla Firefox, Microsoft Edge and Opera browsers.

### 1.6.2 Limitations

Several limitations qualify the study and its outcome, and they are stated plainly so that no capability is claimed that the system does not possess.

*Internet dependence.* The system is web-based and requires network connectivity to function. Where a customer or technician has no data connection, or where electricity supply to the premises is interrupted, the system cannot be accessed. In the Liberian context this is a material constraint: although mobile connections are widespread, internet penetration stood at approximately 30 per cent of the population in early 2024 (Kemp, 2024), and connectivity outside the main urban centres is uneven.

*Availability of computer resources.* Effective operation assumes that the organisation maintains at least one functioning computer with browser access for administrative use, and that technicians have access to an internet-capable device. Where such resources are unavailable, the benefits of the system will be realised only partially.

*User technical knowledge.* The system assumes basic computer and web literacy on the part of administrators, technicians and customers. Users unfamiliar with web forms will require orientation, and some customers may continue to prefer telephone contact. The interface has been kept deliberately simple to reduce this barrier, but it cannot be eliminated by design alone.

*Case-study limitation.* The study is confined to Two Brothers Refrigeration Repairing Center. Its findings describe the processes and problems of this organisation, and while the design is transferable in principle, the conclusions drawn should not be generalised to all repair enterprises without further study.

*Security considerations.* The system implements authentication, hashed passwords, session control, server-side validation, prepared statements and role-based access control. These are appropriate for the intended deployment, but the study does not extend to penetration testing, formal security certification, intrusion detection, or the administration of transport-layer certificates on a production host, all of which remain the responsibility of whoever deploys the system.

*No online payment.* The system records service charges for reference and reporting; it does not process payments. There is no integration with mobile money, card processing or any other payment channel. Settlement of charges continues to take place outside the system.

*No mobile application.* The system is delivered as a responsive web application that can be used through a mobile browser. No native application for Android or iOS has been developed, and consequently no push notification, offline operation or device-level integration is available.

*No advanced inventory management.* The system does not maintain stock levels of spare parts, refrigerant or consumables, does not raise purchase orders, and does not perform stock valuation. Parts used in a repair may be described within the technician's record of work performed, but they are not tracked as inventory.

*No automated notification.* The system does not send SMS or electronic mail messages. Status changes are visible when a user logs in; they are not pushed to the user.

*No preventive maintenance scheduling.* The system manages requests initiated by customers. It does not automatically schedule recurring preventive maintenance visits or issue reminders when a service interval falls due.

These excluded capabilities are revisited in Chapter Six as recommendations for future development.

---

## 1.7 Definition of Terms

**Air Conditioner.** A mechanical and electrical appliance that regulates the temperature, humidity and circulation of air within an enclosed space by transferring heat from the interior to the exterior by means of a refrigeration cycle.

**Repair.** The corrective work carried out on equipment that has failed or is performing below its required standard, with the purpose of restoring it to a serviceable condition.

**Maintenance.** The combination of technical and administrative actions undertaken to retain equipment in, or restore it to, a state in which it can perform its intended function. Maintenance is corrective when performed after failure and preventive when performed at planned intervals to reduce the likelihood of failure.

**Management System.** An organised arrangement of people, procedures, data and technology through which an organisation directs, coordinates and controls a defined area of its activity in order to achieve stated objectives.

**Air Conditioner Repair and Maintenance Management System.** In this study, a web-based management information system that records customer service requests for air conditioning equipment, assigns those requests to technicians, tracks the progress and completion of repair and maintenance work, records service charges, stores all related data in a centralised database, and produces management reports.

**Information System.** A set of interrelated components that collect, process, store and distribute information in order to support decision-making, coordination, control, analysis and visualisation within an organisation (Laudon & Laudon, 2022).

**Database.** An organised and persistent collection of logically related data, structured so that it may be stored, retrieved, updated and managed efficiently by multiple users and applications through a database management system.

**Web-Based System.** An application whose logic and data reside on a server and which is accessed by users through a web browser over a network, requiring no software installation on the user's device beyond the browser itself.

**Administrator.** The privileged user of the system who is responsible for its overall management, including the maintenance of brands and technician accounts, the assignment of service requests, the monitoring of service status, the management of customer records and page content, and the generation of reports.

**Technician.** The skilled user of the system who performs repair and maintenance work on air conditioning equipment, and who uses the system to view assigned requests, record repair activities and service charges, update service status and mark services as completed.

**Customer.** The registered user of the system who owns or is responsible for air conditioning equipment, submits service requests, tracks the progress of those requests, and views the history of services rendered.

**Service Request.** A formal record created by a customer within the system describing a required repair or maintenance intervention, containing the customer's contact details, the service location, the brand and type of equipment, the service type required, and a description of the reported problem.

**Service Assignment.** The administrative act of allocating a service request to a named technician for execution, together with the record created by that act, which links the request, the technician and the date of allocation.

**Report Generation.** The automated production of summarised or filtered information from stored data — typically by date range, status, technician or service type — for the purpose of management review and decision-making.

**User Authentication.** The process by which the system verifies the claimed identity of a user, normally through the presentation of a registered identifier and a secret credential, before granting access to functions appropriate to that user's role.

**Operational Efficiency.** The capacity of an organisation to deliver its services using the minimum necessary time, effort and resources while maintaining the required standard of output; in this study it is reflected in reduced processing and retrieval times and in reduced clerical workload.

**Customer Satisfaction.** The degree to which the service received by a customer meets or exceeds that customer's expectations, influenced in this context by responsiveness, transparency of information, consistency of charging and the quality of the repair performed.

**Automation.** The replacement of manual procedures by computer-executed procedures, so that tasks previously performed by human effort — such as recording, calculating, sorting, searching and summarising — are performed by the system.

**Centralised Database.** A single logical repository in which all of an organisation's operational data is stored and from which all authorised users and modules draw, thereby eliminating the duplication, inconsistency and fragmentation associated with separately maintained records.

**System Implementation.** The stage of the software development life cycle at which a completed design is converted into working software, configured in its operating environment, tested, and put into use by its intended users.

---

*The references cited in this chapter appear in the consolidated reference list at the end of the report.*
