# IMPLEMENTATION OF AN AIR CONDITIONER REPAIR AND MAINTENANCE MANAGEMENT SYSTEM: A CASE STUDY OF TWO BROTHERS REFRIGERATION REPAIRING CENTER, LIBERIA

---

## TITLE PAGE

**APEX UNIVERSITY OF LIBERIA (AUL)**

College of Engineering and Technology

Department of Computer Science

**IMPLEMENTATION OF AN AIR CONDITIONER REPAIR AND MAINTENANCE MANAGEMENT SYSTEM: A CASE STUDY OF TWO BROTHERS REFRIGERATION REPAIRING CENTER, LIBERIA**

A project submitted to the Department of Computer Science, College of Engineering and Technology, Apex University of Liberia, in partial fulfilment of the requirements for the award of the degree of Bachelor of Science (B.Sc.) in Computer Science

BY

**PAUL Y. YEAWOLEE**

ID No.: 2110294

Supervisor: **Hon. Jerry K. Yogboh, Sr**

**October 2026**

---

## DECLARATION

I, Paul Y. Yeawolee, hereby declare that this project, titled *"Implementation of an Air Conditioner Repair and Maintenance Management System: A Case Study of Two Brothers Refrigeration Repairing Center, Liberia"*, is the result of my own original work carried out under the supervision of Hon. Jerry K. Yogboh, Sr. All sources of information consulted in the course of this work have been duly acknowledged by means of complete references. This work has not been submitted, either in whole or in part, for the award of any degree or diploma in this or any other institution.

Signature: ________________________          Date: ________________________

Paul Y. Yeawolee (ID No. 2110294)

---

## CERTIFICATION

This is to certify that this project was carried out by Paul Y. Yeawolee, ID No. 2110294, of the Department of Computer Science, College of Engineering and Technology, Apex University of Liberia, and has been read and approved as meeting the requirements for the award of the degree of Bachelor of Science (B.Sc.) in Computer Science.

________________________          Date: ________________________

Hon. Jerry K. Yogboh, Sr — Project Supervisor

________________________          Date: ________________________

Head of Department, Department of Computer Science

________________________          Date: ________________________

External Examiner

---

## DEDICATION

This work is dedicated to my family, whose patience, encouragement and sacrifice carried me through my studies, and to every technician in Liberia who keeps our homes, offices, clinics and schools cool through skill and hard work.

---

## ACKNOWLEDGEMENTS

I give thanks to God Almighty for the strength, wisdom and good health that made the completion of this project possible.

I am sincerely grateful to my supervisor, Hon. Jerry K. Yogboh, Sr, for his guidance, constructive criticism and patience at every stage of this work. His direction shaped both the study and the system it describes.

I thank the Head of Department and the lecturers of the Department of Computer Science, College of Engineering and Technology, Apex University of Liberia, for the knowledge and discipline they imparted throughout my programme of study.

My appreciation goes to the management and staff of Two Brothers Refrigeration Repairing Center for allowing their work to serve as the case study for this project and for explaining how their service operations are carried out.

Finally, I thank my family, friends and classmates for their encouragement and support throughout this journey.

---

## ABSTRACT

The efficient management of air conditioner repair and maintenance activities is essential to the survival and growth of small service enterprises, particularly in tropical climates where cooling equipment is in constant demand. This project addresses the operational difficulties experienced by Two Brothers Refrigeration Repairing Center, Liberia, an air conditioning and refrigeration repair and maintenance provider whose service operations are administered through manual, paper-based and verbal procedures. The study examined the organisation's existing service management processes, identified the weaknesses inherent in those processes, and implemented a web-based Air Conditioner Repair and Maintenance Management System to address them.

The existing system was analysed through a structured study of the organisation's service workflow, covering the receipt of customer requests, the recording of customer and equipment details, the assignment of technicians, the tracking of repair progress, the recording of service charges, and the compilation of management reports. The analysis established that dependence on manual records produces record loss and duplication, slow retrieval of past service information, delayed and sometimes arbitrary technician assignment, weak visibility of work in progress, laborious report preparation, limited customer access to the status of their own requests, and inadequate protection of business records.

In response, a three-tier web-based management information system was designed and implemented using PHP for application logic, MySQL for persistent storage, and HTML, CSS, JavaScript, AJAX, jQuery, Bootstrap and the AOS (Animate On Scroll) library for a responsive presentation layer, deployed on the XAMPP stack. The system provides three interoperating modules. The administrator module supports dashboard monitoring, brand and service type management, technician management, service request assignment and status control, completed-service review, customer record management, search, date-range reporting, document management, management of the public website's hero images, photo gallery, one-minute welcome video and past-contracts showcase, and site settings through which the logo, browser icon, name, tagline, brand colour and home-page text are changed without programming. The technician module supports the viewing of assigned work, the recording of repair activity and service charges, the uploading of service reports and photographs, status updates, completion of services, search and reporting. The customer module supports self-registration, online submission of service requests, the uploading of warranty cards, receipts and fault photographs, tracking of request status, and access to a complete personal request history. Every user may set a profile picture. Access to every module is controlled by authenticated sessions, hashed password storage, server-side input validation, prepared database statements and per-document access rules.

The system was verified through unit, integration and system testing. An automated end-to-end regression suite of ninety-seven checks, driving the running application through its HTTP interface, passed in full, after three reporting and display defects identified by comparison with sample data had been corrected; a user acceptance protocol of twenty criteria has been prepared for execution with the organisation's staff and customers. The implemented system replaces fragmented manual records with a single centralised database, keeps the documents of each job with its record, shortens the time required to retrieve service information and produce management reports, provides customers with continuous visibility of their requests, and gives management an evidence base for monitoring technician workload and service performance. The study concludes that all six specific objectives were achieved, and recommends organisational measures for deployment together with future enhancements including SMS and e-mail notification, a mobile application, online payment, inventory control and automated preventive maintenance reminders.

**Keywords:** air conditioner repair, maintenance management, management information system, web-based system, service request management, technician assignment, document management, PHP, MySQL, Liberia.

---

## LIST OF ABBREVIATIONS

| Abbreviation | Meaning |
|---|---|
| AC | Air Conditioner / Air Conditioning |
| AJAX | Asynchronous JavaScript and XML |
| AOS | Animate On Scroll (JavaScript library) |
| APA | American Psychological Association |
| AUL | Apex University of Liberia |
| CMMS | Computerised Maintenance Management System |
| CRUD | Create, Read, Update, Delete |
| CSRF | Cross-Site Request Forgery |
| CSS | Cascading Style Sheets |
| DBMS | Database Management System |
| DFD | Data Flow Diagram |
| ERD | Entity Relationship Diagram |
| HTML | HyperText Markup Language |
| HTTP / HTTPS | HyperText Transfer Protocol / HTTP Secure |
| HVAC | Heating, Ventilation and Air Conditioning |
| ICT | Information and Communication Technology |
| IS | Information System |
| LAMP | Linux, Apache, MySQL, PHP |
| MIME | Multipurpose Internet Mail Extensions (file content type) |
| MIS | Management Information System |
| PDF | Portable Document Format |
| PDO | PHP Data Objects |
| PHP | PHP: Hypertext Preprocessor |
| RDBMS | Relational Database Management System |
| SDLC | Software Development Life Cycle |
| SME | Small and Medium Enterprise |
| SQL | Structured Query Language |
| UAT | User Acceptance Testing |
| UML | Unified Modelling Language |
| WAMP | Windows, Apache, MySQL, PHP |
| XAMPP | Cross-platform, Apache, MySQL, PHP, Perl |
| XSS | Cross-Site Scripting |
