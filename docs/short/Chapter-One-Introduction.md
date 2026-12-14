# CHAPTER ONE

# INTRODUCTION

## 1.1 Background of the Study

Information and Communication Technology (ICT) has become the principal instrument through which modern organisations organise work, store information and serve customers. A computerised management system captures the routine transactions of an organisation, stores them in a structured database, and returns them to management in the form of ordered information that supports supervision and decision-making (Laudon & Laudon, 2022). Where an organisation previously depended on registers, notebooks, receipts and personal recollection, a computerised system substitutes a single, searchable and durable record.

Air conditioning has become an essential service rather than a luxury in tropical and sub-tropical regions. Air conditioners, however, are mechanical and electrical assemblies whose performance deteriorates measurably with use. Empirical monitoring of residential cooling systems has shown that unattended units lose efficiency year after year, and that the rate of loss is governed by the age of the equipment, the operating environment and, decisively, the maintenance regime applied to it (Fenaughty, 2018).

Maintenance is not simply a technical activity; it is an information-intensive one. To serve customers well, a repair centre must know who requested service and when, what equipment is involved, what fault was reported, which technician was assigned, what work was performed, what parts were used, what was charged, and whether the customer was satisfied. The maintenance management literature has long argued that effective maintenance without computer-based support is, in practice, extremely difficult to sustain (Wienker et al., 2016). This is precisely the reasoning behind the Computerised Maintenance Management System (CMMS), which consolidates work requests, work orders, technician assignments, asset histories and maintenance reports into a single application.

Mobile connectivity is widespread, with cellular connections equivalent to 87.1 per cent of the population at the beginning of 2024, while internet users stood at approximately 1.65 million, or 30.1 per cent of the population (Kemp, 2024). At the same time, research on small and medium enterprises in sub-Saharan Africa indicates that digital technology adoption among such firms remains comparatively low and is shaped by economic, market and socio-technical constraints rather than by the unavailability of technology as such (Achieng & Malatji, 2022).

Two Brothers Refrigeration Repairing Center is a Liberian enterprise engaged in the repair and maintenance of air conditioning and refrigeration equipment. Like many enterprises of comparable size, it administers its service operations through manual and verbal procedures: customers make contact in person or by telephone, requests are written down, technicians are assigned informally, and records of completed work are kept on paper. As demand grows, these procedures become progressively less adequate. Requests are mislaid, past service histories cannot be retrieved quickly, technician workload is not visible to management, and reports must be assembled by hand from scattered records. The present study responds to this situation by designing and implementing a web-based Air Conditioner Repair and Maintenance Management System for the organisation — a system that allows customers to submit and track requests online, allows administrators to assign and monitor work, allows technicians to record and complete jobs, and maintains a centralised database from which accurate reports can be produced.

> **Note on organisational information.** Statements made in this study concerning the internal operations of Two Brothers Refrigeration Repairing Center are based on the system study conducted for this project. Any specific detail of the organisation's history, ownership, staffing or address that is not presented here as verified should be confirmed with the organisation's management before final submission.

## 1.2 Problem Statement

Two Brothers Refrigeration Repairing Center currently administers its repair and maintenance operations through a manual, paper-based and largely verbal system. Every stage of the service cycle — from the moment a customer reports a fault to the moment the completed job is filed — depends on handwritten entries, physical documents and the personal recollection of the staff involved. This way of working ceases to be workable as customer numbers grow, as the number of technicians increases, and as management begins to require evidence about performance rather than impressions.

**Manual record keeping.** All customer particulars, reported faults, assignment decisions and completed repairs are recorded by hand in registers, jobbooks and loose receipts.

**Difficulty in retrieving customer and service records.** Paper records are stored in the sequence in which they were created, not in a form that can be searched. To answer a question as simple as "when was this customer's unit last serviced, and what was done to it?", a staff member must locate the correct register and read through it.

**Loss, damage and duplication of records.** When a record cannot be found, the information it contained is lost permanently, because no second copy exists. The opposite failure occurs just as often: because there is no single authoritative register, the same customer may be entered afresh on each visit, producing multiple partial records for one person.

**Delays in processing service requests.** A request must be received by someone physically present or reachable by telephone, written down, brought to the attention of the person who assigns work, and then communicated to a technician. Each of these handovers introduces waiting time, and each depends on the availability of a particular individual.

**Inefficient technician assignment.** Assignment is made informally, on the basis of who is thought to be free and who is remembered as being suitable for the job. Because there is no consolidated view of the work already allocated to each technician, assignment cannot be balanced.

**Poor tracking of service progress.** Once a technician leaves with an assignment, the organisation loses reliable visibility of the job. Management therefore cannot state with confidence how many jobs are outstanding at any moment, nor identify which jobs have been open longest.

**Difficulty in monitoring technician performance.** Because completed work is not recorded in a form that can be aggregated, the organisation has no dependable measure of how many jobs each technician handles, how long each takes, how much revenue each generates, or how often work has to be repeated.

**Difficulty in generating reports.** Reports must be compiled by counting entries in the registers. In practice they are prepared rarely or not at all, which means management operates without the information it needs for planning, pricing and staffing decisions.

**Poor communication between customers, administrators and technicians.** Instructions passed verbally between administrators and technicians are not documented, so disputes arise over what was agreed, what fault was reported, and what charge was quoted.

**Limited customer access to request information.** The customer has no independent means of confirming that a request was registered, of learning which technician was assigned, of following the progress of the repair, or of reviewing what was done and charged on previous occasions.

**Data security concerns.** Paper records cannot be meaningfully protected. Anyone with physical access to the premises can read, copy, alter or remove them, and an alteration leaves no trace.

The evidence of maintenance management research is that these are structural rather than incidental problems, and that they are resolved by consolidating maintenance information into a computerised system rather than by exhorting staff to keep better paper records (Lopes et al., 2016; Wienker et al., 2016). What Two Brothers Refrigeration Repairing Center requires is a single, centralised, access-controlled application in which customers register requests directly, administrators assign and monitor those requests against a visible record of technician workload, technicians record their work and charges as it is completed, and management retrieves accurate reports on demand.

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

## 1.4 Research Questions

The study is guided by the following six research questions, each of which corresponds directly to one of the specific objectives stated in Section 1.3.2.

1. How are air conditioner repair and maintenance management processes currently carried out at Two Brothers Refrigeration Repairing Center, Liberia?
2. What challenges are associated with the current manual system used for managing customer requests, technician assignments, and service records?
3. How can a web-based Air Conditioner Repair and Maintenance Management System be designed and implemented to automate repair and maintenance operations?
4. In what ways can the proposed system enable customers to submit and track repair and maintenance service requests online?
5. How can the proposed system facilitate efficient management of technicians and service assignments by administrators?
6. To what extent can the proposed system generate accurate reports and maintain a centralized database that supports effective decision-making and improved service delivery?

## 1.5 Significance of the Study

The value of this study is best understood by considering what changes for each of the parties affected by it.

**Customers** gain, for the first time, a direct and independent channel to the service provider. Equally important, the customer accumulates a personal service history: a durable record of every unit serviced, every fault reported, every repair performed and every amount charged.

**Technicians** benefit from receiving work in a documented rather than a verbal form. Each assignment carries the customer's contact details, the service location, the brand and type of unit, and the description of the fault, so the technician arrives prepared rather than partially informed.

**Administrators** obtain the operational visibility that the manual system withholds. A dashboard showing total requests, pending requests, assigned requests, completed services and cancellations converts a scattered set of paper entries into an immediate statement of the organisation's position.

**Two Brothers Refrigeration Repairing Center**, as an enterprise, gains a permanent and protected institutional memory. Its customer base becomes countable, its service history becomes searchable, and its revenue from completed services becomes measurable.

**Researchers** are provided with a documented case of information systems implementation in a small service enterprise in Liberia. Studies of computerised maintenance management have concentrated overwhelmingly on large industrial, healthcare and facilities organisations; documented cases drawn from small enterprises in West Africa are comparatively scarce, and this study contributes to closing that gap.

**The wider service industry** in Liberia and comparable settings stands to benefit indirectly. The operational pattern addressed here — a customer reports a fault, an administrator assigns a field worker, the field worker performs and records the work, and management requires reports — is common to generator servicing, plumbing, electrical contracting, appliance repair, vehicle servicing and equipment maintenance generally.

## 1.6 Scope and Limitations of the Study

### 1.6.1 Scope

The study covers the analysis of the existing repair and maintenance management processes at Two Brothers Refrigeration Repairing Center, Liberia, and the design, implementation and testing of a web-based system to replace those processes.

The implemented system covers customer registration and profiles; the submission and tracking of service requests; technician records and the assignment of work; the recording of repairs and service charges; date-range reports and dashboards; documents and photographs attached to a request; role-separated sign-in and password recovery; and the public website, whose images, welcome video, past contracts, logo, colours and text the administrator can change. All of this data is held in one centralised MySQL database with referential integrity enforced between related tables.

Technologically, the scope is limited to a web application implemented in PHP with a MySQL database, using HTML, CSS, JavaScript, AJAX, jQuery, Bootstrap and the AOS (Animate On Scroll) library in a responsive presentation layer, developed and deployed on the XAMPP stack and tested in the Google Chrome, Mozilla Firefox, Microsoft Edge and Opera browsers.

### 1.6.2 Limitations

*Internet dependence.* The system is web-based and requires network connectivity to function. In the Liberian context this is a material constraint: although mobile connections are widespread, internet penetration stood at approximately 30 per cent of the population in early 2024 (Kemp, 2024), and connectivity outside the main urban centres is uneven.

*Availability of computer resources.* Effective operation assumes that the organisation maintains at least one functioning computer with browser access for administrative use, and that technicians have access to an internet-capable device.

*User technical knowledge.* The system assumes basic computer and web literacy on the part of administrators, technicians and customers.

*Case-study limitation.* The study is confined to Two Brothers Refrigeration Repairing Center.

*Security considerations.* The system implements authentication, hashed passwords, session control, server-side validation, prepared statements and role-based access control. These are appropriate for the intended deployment, but the study does not extend to penetration testing, formal security certification, intrusion detection, or the administration of transport-layer certificates on a production host, all of which remain the responsibility of whoever deploys the system.

*Excluded functions.* The system records service charges but does not process payments. It has no native mobile application, does not track spare parts as inventory, does not send SMS or electronic mail messages, and does not schedule preventive maintenance visits automatically.

These excluded capabilities are revisited in Chapter Six as recommendations for future development.

## 1.7 Definition of Terms

**Air Conditioner.** A mechanical and electrical appliance that regulates the temperature, humidity and circulation of air within an enclosed space by transferring heat from the interior to the exterior by means of a refrigeration cycle.

**Repair.** The corrective work carried out on equipment that has failed or is performing below its required standard, with the purpose of restoring it to a serviceable condition.

**Maintenance.** The combination of technical and administrative actions undertaken to retain equipment in, or restore it to, a state in which it can perform its intended function. Maintenance is corrective when performed after failure and preventive when performed at planned intervals to reduce the likelihood of failure.

**Air Conditioner Repair and Maintenance Management System.** In this study, a web-based management information system that records customer service requests for air conditioning equipment, assigns those requests to technicians, tracks the progress and completion of repair and maintenance work, records service charges, stores all related data in a centralised database, and produces management reports.

**Database.** An organised and persistent collection of logically related data, structured so that it may be stored, retrieved, updated and managed efficiently by multiple users and applications through a database management system.

**Web-Based System.** An application whose logic and data reside on a server and which is accessed by users through a web browser over a network, requiring no software installation on the user's device beyond the browser itself.

**Service Request.** A formal record created by a customer within the system describing a required repair or maintenance intervention, containing the customer's contact details, the service location, the brand and type of equipment, the service type required, and a description of the reported problem.

**Service Assignment.** The administrative act of allocating a service request to a named technician for execution, together with the record created by that act, which links the request, the technician and the date of allocation.

