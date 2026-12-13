# CHAPTER SIX

# SUMMARY, CONCLUSION AND RECOMMENDATIONS

## 6.1 Introduction

This chapter brings the study to a close. Section 6.2 summarises the work in the order in which it was done. Section 6.3 states the conclusions drawn from the evidence of Chapter Five, Section 6.4 the contribution of the study, and Section 6.5 the limitations within which the conclusions hold. Section 6.6 makes recommendations to the case organisation and to those who will use, administer or extend the system, and Section 6.7 suggests how the system may be developed further.

---

## 6.2 Summary of the Study

This study set out to implement an Air Conditioner Repair and Maintenance Management System for Two Brothers Refrigeration Repairing Center, Liberia, in order to improve service delivery, enhance operational efficiency and facilitate effective management of repair and maintenance activities.

The study began from the observation that the organisation manages its repair operations through manual, paper-based and verbal procedures. Examination of those procedures — covering the receipt of customer requests, the recording of customer information, the processing of service requests, technician assignment, the repair process, the setting of charges, the recording of completion, reporting, record retrieval and communication — established that the system is workable at small scale but degrades as the business grows. Fourteen specific weaknesses were identified and analysed: manual record keeping, loss and damage of records, difficulty of retrieval, data duplication, delayed processing, inefficient assignment, limited tracking, poor communication, difficult reporting, limited customer access to status, limited management information, data security exposure, difficulty monitoring technician performance, and rising administrative workload. The analysis established that these are information problems rather than technical or personnel problems, and that they therefore call for an information system.

The literature reviewed supported this diagnosis and shaped the response. Management Information Systems theory supplied the framework: operational transactions captured in a single authoritative repository and returned to management as ordered information. Empirical studies of computerised maintenance management established that such systems produce large improvements in responsiveness, including in low-resource African settings, and that requirements should be derived from analysis of existing practice. Analysis of existing commercial systems established that none fits a small Liberian repair enterprise, principally on cost, functional breadth and the general absence of any customer-facing facility — the research gap that this study addresses.

A web-based system was then designed and implemented. Its design was expressed in the standard analysis models: data flow diagrams at context, first and second levels; a use case model covering three authenticated actors and the public visitor; and an entity relationship diagram over seventeen entities with primary keys, foreign keys, cardinalities and referential actions specified. The physical database was designed table by table in third normal form. A three-layer architecture separated presentation, application logic and data. The system was implemented in PHP 8 over MySQL, with HTML, CSS, JavaScript, AJAX, jQuery, Bootstrap and the AOS animation library in a responsive presentation layer, on the XAMPP stack.

The implemented system provides an administrator module supporting dashboard monitoring, brand and service type management, technician management, request assignment against visible workload, status control, completed-service review, customer management, page content management, search, four management reports, document management, management of the home page's images, one-minute welcome video and past-contracts showcase, and site settings for the logo, colours and website text; a technician module supporting the viewing of assigned work, the recording of repair activity and charges, the uploading of service reports and photographs, status progression, completion, personal reporting and search; and a customer module supporting self-registration, online request submission, the uploading of warranty cards, receipts and photographs, status tracking, request history and access to completed repair records and charges. Every user may set a profile picture. Access to every module is controlled by authenticated sessions, hashed credentials, role and ownership checks, server-side validation, prepared statements, CSRF tokens and an audit trail.

Testing was designed at four levels, of which three have been carried out. Unit testing verified the validation, escaping, hashing, token and formatting routines against valid, invalid and boundary input. Integration testing verified twenty-three interfaces between modules. System testing exercised the complete application through its HTTP interface across ninety-seven automated checks covering public pages, access guards, registration, authentication, CSRF protection, the full service workflow from submission through assignment and repair to completion, cross-role authorisation, the AJAX endpoints, reporting and the accuracy of report totals, document uploads and their access rules, website media, past contracts, profile pictures, site settings and password management. The original ninety-three passed, and passed again when the system was installed on a second computer. Comparison of the screens with sample data then revealed three defects in the calculation of reports and the display of a completion date. These were corrected, four checks were added to detect them, and all ninety-seven checks passed (Section 5.4.5). A user acceptance protocol of twenty criteria has been defined and is ready for execution with the organisation's staff and customers; it has not yet been carried out, and no acceptance findings are claimed.

---

## 6.3 Conclusion

The study set itself six specific objectives. The conclusions below are stated against them.

**The manual process was examined and its weaknesses established (objectives 1 and 2).** The existing system works while the business is small and degrades as it grows. Its fourteen weaknesses share one root: information is captured inconsistently, kept in a form that cannot be searched or totalled, and visible only to whoever holds the paper.

**A web-based system was designed and implemented (objective 3).** The system runs, was installed on a second computer without alteration, and passes every automated check. Free and widely known tools proved sufficient for the purpose, which matters to an enterprise of this size.

**Customers can submit and follow requests online (objective 4).** A request receives a unique number on submission, and the customer can see its progress, the assigned technician and, on completion, the work performed and the charge.

**Administrators can assign work on the basis of evidence (objective 5).** The workload of each technician is visible at the moment of assignment, and every assignment is recorded with its date, its author and any instruction given.

**A central database is maintained and reports are produced from it (objective 6).** All operational data is held in one database with its relationships enforced, and five reports can be produced for any period. Errors found in three of the reports during testing were corrected, and the report totals now agree with the stored records (Section 5.4.5).

Taken together, these findings support the general conclusion that a purpose-built web-based system can replace the paper records of Two Brothers Refrigeration Repairing Center and address the information problems that arise from them. Whether it will improve service delivery in daily use is a question that only deployment can answer, and the study does not claim to have answered it.

---

## 6.4 Contribution of the Study

The study's contribution is twofold. For Two Brothers Refrigeration Repairing Center it provides a working system, at no licensing cost and under the organisation's own control, that replaces fragmented paper records with a single searchable database, gives customers continuous visibility of their requests, gives management an evidence base for allocating work and for assessing performance, and reduces report preparation from a manual exercise to the selection of a date range. For the wider field it provides a documented case of information systems implementation in a small customer-facing repair enterprise in Liberia — a class of organisation that the computerised maintenance management literature has largely overlooked — together with a transferable design that applies, with modest modification, to generator servicing, plumbing, electrical contracting, appliance repair and equipment maintenance generally.

---

## 6.5 Limitations of the Study

Three limitations bound these conclusions. The system depends on internet connectivity, which reaches roughly thirty per cent of Liberia's population. Its effect on the organisation's actual performance has not been measured, because it has not yet been deployed in daily operation. And its acceptance by the people who must use it has not been tested. The first is inherent in the chosen architecture and was accepted at the outset; the second and third are the natural next stage of the work, and Section 6.6 sets out how to undertake it.

---

## 6.6 Recommendations

### 6.6.1 To Two Brothers Refrigeration Repairing Center

**Replace the placeholder content before going live.** The About Us and Contact Us pages ship with placeholder contact details, and the partner directory with placeholder entries; these must be replaced through the page and partner management screens before the system is made publicly available. Upload the centre's own logo and set its brand colour under Site Settings, ask each technician to add a recognisable profile picture, upload real photographs of the workshop, the team and completed jobs through Home Page Media, record a short welcome video of the centre to replace the built-in one, and add genuine past contracts with their photographs — naming a client only with that client's permission.

**Deploy on a hosted server rather than a single office computer.** The system's principal benefit to customers — the ability to submit and track requests from their own devices — requires that it be reachable from outside the premises. A modest shared hosting account providing PHP 8 and MySQL is sufficient. Obtain a TLS certificate so that traffic is encrypted; the session cookie is already configured to set its secure flag automatically when HTTPS is present.

**Run the system alongside the paper records for a transition period.** For the first four to eight weeks, record each request in both systems. This protects against loss during the change and gives staff confidence in the new records before the old ones are set aside. Set a definite date at which the paper register is retired, and hold to it — an indefinite parallel run doubles the workload permanently and is the most common way such transitions fail.

**Make use of the system a condition of the work, not an option.** Wienker et al. (2016) found that implementation failure in computerised maintenance management stems from weak change management rather than from technical defect. If some requests are recorded in the system and others are handled verbally, the database becomes partial and the reports become misleading — at which point staff reasonably stop trusting them. Every request must enter the system, and every completed job must be recorded before it is regarded as closed.

**Train every user, and appoint one person as system owner.** Half a day of structured training for the administrator, and an hour for each technician, is sufficient for the functions provided. One person — most naturally the proprietor or senior administrator — should hold responsibility for the administrator account, for adding and disabling technician accounts, and for keeping the brand and service type catalogues current.

**Establish a backup routine before the system carries real data.** Export the `acrms` database daily through phpMyAdmin or `mysqldump`, copy the `uploads` folder with it — the documents and photographs live there, not in the database — and keep at least one copy off the premises. The centralised database removes the risk of losing one register; it introduces the risk of losing everything at once if it is never backed up. Test a restore at least once, so that the procedure is known to work.

**Use the reports.** The technician activity report and the completed services report exist to be read, not merely to be available. Reviewing them monthly will show which service types dominate demand, how turnaround is trending, how work is distributed among technicians, and what is being charged — none of which the organisation could previously see. Treat average turnaround as the headline measure of whether the system is delivering its intended benefit.

**Measure the change.** Before deployment, record for one month how long it takes to retrieve a past service record, how long report preparation takes, and how long the average job takes from report to completion. Repeat the measurement three months after deployment. This converts the expected outcomes discussed in Section 5.7 into observed ones, and gives the organisation evidence of its own improvement.

### 6.6.2 To system administrators

Change the seeded administrator password immediately on first sign-in, and require each technician to change theirs. Set `APP_DEBUG` to `false` in `config/config.php` before the system leaves the development machine; leaving it true displays internal error detail and prints the demonstration credentials on the sign-in page. Delete `install.php` once installation is complete, since it can rebuild the database and destroy all data. Disable rather than delete accounts when staff leave, so that service history is preserved. Keep the brand and service type catalogues current, since they determine what customers can select. Review the enquiry list regularly, as the contact form sends no notification. Review the activity log periodically for repeated failed sign-ins against any account and for refused document downloads. Mark internal notes and cost documents *staff only* before uploading them to a request, since every other file on a request is visible to its customer. Keep the hosting account's upload limit at or above 40 MB so that welcome videos can be replaced. Re-run the regression suite against a test copy of the database after any change to the code, and never against live data, since it creates test records.

### 6.6.3 To technicians

Record the work at the time it is done, not from memory at the end of the week; the value of the record depends on its accuracy. Describe the diagnosis as well as the repair, since the next technician to attend that unit will read it. Record parts used, so that recurring component failures become visible. Enter the charge accurately, since it is what the customer sees and what the reports total. Use *Save progress* when a job is interrupted — for a part, for instance — rather than leaving it unrecorded, so that the organisation can see why the job is open. Mark work as started when arriving on site, since this is what tells the customer and the administrator that the job is under way. Keep the specialisation field on the profile current, as the administrator uses it when assigning work. Upload the service report and photographs of the finished work to the job before closing it, so the customer and the office have the same record.

### 6.6.4 To customers

Register once and use the same account for every request, so that a service history accumulates against your equipment. Describe the fault as fully as possible — when it began, what the unit does or fails to do, any unusual sound, smell or leak — since the technician plans the visit from that description. Give a service location detailed enough to be found without a telephone call, and a contact number that will be answered on the day. Retain the service number issued on submission; it is the fastest way to identify a request in any enquiry. Check the status online before telephoning. Cancel a request that is no longer needed while it is still unstarted, so that the technician's time is not wasted. Attach a photograph of the unit's rating plate and of the fault when booking, and keep warranty cards and receipts in My Documents so they are at hand when needed.

### 6.6.5 To future developers and researchers

Read Chapter Three before changing anything: each feature exists in response to an identified problem, and Table 3.2 records which. Preserve the security conventions — every query through the bound-parameter helpers, every output through the escaping helper, every state-changing form carrying a CSRF token, every protected page beginning with a role guard — since these are effective only if applied uniformly. Extend the audit log rather than removing it. Researchers wishing to build on this work should conduct the user acceptance protocol of Section 5.4.4, undertake the before-and-after measurement recommended above, and consider a comparative study across several small repair enterprises, which would establish whether the design transfers as expected.

---

## 6.7 Suggestions for Future Development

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
