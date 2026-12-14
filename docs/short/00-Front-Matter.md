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

Two Brothers Refrigeration Repairing Center, Liberia, is an air conditioning and refrigeration repair and maintenance provider whose service operations are administered through manual, paper-based and verbal procedures. The study examined the organisation's existing service management processes, identified the weaknesses inherent in those processes, and implemented a web-based Air Conditioner Repair and Maintenance Management System to address them. The analysis established that dependence on manual records produces record loss and duplication, slow retrieval of past service information, delayed and sometimes arbitrary technician assignment, weak visibility of work in progress, laborious report preparation, limited customer access to the status of their own requests, and inadequate protection of business records.

In response, a three-tier web-based management information system was designed and implemented using PHP, MySQL, HTML, CSS, JavaScript, AJAX, jQuery and Bootstrap on the XAMPP stack. It provides an administrator module for assigning and monitoring work, managing records and producing reports; a technician module for recording repairs, charges and documents; and a customer module for submitting and tracking requests online. Access is controlled by authenticated sessions, hashed password storage, server-side validation, prepared database statements and per-document access rules.

The system was verified through unit, integration and system testing. An automated regression suite of ninety-seven checks passed in full, after three reporting and display defects identified by comparison with sample data had been corrected. A user acceptance protocol of twenty criteria has been prepared but has not yet been carried out with the organisation's staff and customers. The study concludes that all six specific objectives were achieved, and recommends organisational measures for deployment together with future enhancements including SMS and e-mail notification, a mobile application, online payment, inventory control and automated preventive maintenance reminders.

**Keywords:** air conditioner repair, maintenance management, management information system, web-based system, service request management, technician assignment, PHP, MySQL, Liberia.

---

## LIST OF ABBREVIATIONS

| Abbreviation | Meaning | Abbreviation | Meaning |
|---|---|---|---|
| AC | Air Conditioner / Air Conditioning | ICT | Information and Communication Technology |
| AJAX | Asynchronous JavaScript and XML | LAMP | Linux, Apache, MySQL, PHP |
| AOS | Animate On Scroll (JavaScript library) | MIS | Management Information System |
| AUL | Apex University of Liberia | PDF | Portable Document Format |
| CMMS | Computerised Maintenance Management System | PDO | PHP Data Objects |
| CSRF | Cross-Site Request Forgery | PHP | PHP: Hypertext Preprocessor |
| CSS | Cascading Style Sheets | SME | Small and Medium Enterprise |
| DFD | Data Flow Diagram | SQL | Structured Query Language |
| ERD | Entity Relationship Diagram | UAT | User Acceptance Testing |
| HTML | HyperText Markup Language | WAMP | Windows, Apache, MySQL, PHP |
| HTTP / HTTPS | HyperText Transfer Protocol / HTTP Secure | XAMPP | Cross-platform, Apache, MySQL, PHP, Perl |
