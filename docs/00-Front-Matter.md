# IMPLEMENTATION OF AN AIR CONDITIONER REPAIR AND MAINTENANCE MANAGEMENT SYSTEM: A CASE STUDY OF TWO BROTHERS REFRIGERATION REPAIRING CENTER, LIBERIA

---

## TITLE PAGE

**IMPLEMENTATION OF AN AIR CONDITIONER REPAIR AND MAINTENANCE MANAGEMENT SYSTEM: A CASE STUDY OF TWO BROTHERS REFRIGERATION REPAIRING CENTER, LIBERIA**

BY

**[STUDENT FULL NAME]**

**[MATRICULATION / STUDENT ID NUMBER]**

A PROJECT SUBMITTED TO THE DEPARTMENT OF SOFTWARE ENGINEERING,
FACULTY / COLLEGE OF [FACULTY NAME],
[NAME OF UNIVERSITY]

IN PARTIAL FULFILMENT OF THE REQUIREMENTS FOR THE AWARD OF THE DEGREE OF
BACHELOR OF SCIENCE (B.Sc.) IN SOFTWARE ENGINEERING

SUPERVISOR: **[SUPERVISOR'S NAME AND TITLE]**

**[MONTH, YEAR]**

> **Note to the researcher:** All items in square brackets on this page must be completed with your institution's official details before submission.

---

## DECLARATION

I hereby declare that this project, titled *"Implementation of an Air Conditioner Repair and Maintenance Management System: A Case Study of Two Brothers Refrigeration Repairing Center, Liberia"*, is the result of my own original research work carried out under the supervision of [Supervisor's Name]. All sources of information consulted in the course of this work have been duly acknowledged by means of complete references. This work has not been submitted, either in whole or in part, for the award of any degree or diploma in this or any other institution.

________________________          ________________________
[Student Name]                     Date

---

## CERTIFICATION

This is to certify that this project was carried out by [Student Name] with matriculation number [ID Number] of the Department of Software Engineering, [Name of University], and has been read and approved as meeting the requirements for the award of the degree of Bachelor of Science (B.Sc.) in Software Engineering.

________________________          ________________________
[Supervisor's Name]                Date
Project Supervisor

________________________          ________________________
[Head of Department]               Date
Head of Department

________________________          ________________________
[External Examiner]                Date
External Examiner

---

## DEDICATION

*[To be completed by the researcher.]*

---

## ACKNOWLEDGEMENTS

*[To be completed by the researcher. Acknowledgement should be made to the management and staff of Two Brothers Refrigeration Repairing Center for granting access for the purpose of the system study, and to the project supervisor and department.]*

---

## ABSTRACT

The efficient management of air conditioner repair and maintenance activities is essential to the survival and growth of small service enterprises, particularly in tropical climates where cooling equipment is in constant demand. This project addresses the operational difficulties experienced by Two Brothers Refrigeration Repairing Center, Liberia, an air conditioning repair and maintenance service provider whose service operations are administered primarily through manual, paper-based and verbal procedures. The study examined the organisation's existing service management processes, identified the weaknesses inherent in those processes, and implemented a web-based Air Conditioner Repair and Maintenance Management System to address them.

The existing system was analysed through a structured system study of the organisation's service workflow, covering the receipt of customer requests, the recording of customer and equipment details, the assignment of technicians, the tracking of repair progress, the recording of service charges, and the compilation of management reports. The analysis established that dependence on manual records produces record loss and duplication, slow retrieval of past service information, delayed and sometimes arbitrary technician assignment, weak visibility of work in progress, laborious report preparation, limited customer access to the status of their own requests, and inadequate protection of business records.

In response, a three-tier web-based management information system was designed and implemented using PHP for application logic, MySQL for persistent storage, and HTML, CSS, JavaScript, AJAX, jQuery and Bootstrap for the presentation layer, deployed on the XAMPP development stack. The system provides three interoperating modules. The administrator module supports dashboard monitoring, brand management, technician management, service request assignment and status control, completed-service review, page content management, customer record management, search, and date-based report generation. The technician module supports the viewing of assigned work, the recording of repair activity and service charges, status updates, completion of services, search and reporting. The customer module supports self-registration, online submission of service requests, tracking of request status, and access to a complete personal request history. Access to every module is controlled by authenticated sessions, hashed password storage, server-side input validation and prepared database statements.

The system was verified through unit, integration, system and user acceptance testing using a documented set of test cases covering authentication, registration, request submission, technician assignment, status update, search, reporting and password management. The tested functions performed in accordance with their specified expected results. The implemented system replaces fragmented manual records with a single centralised database, shortens the time required to retrieve service information and produce management reports, provides customers with continuous visibility of their requests, and gives management an evidence base for monitoring technician workload and service performance. The study concludes that the six specific objectives were achieved, and recommends organisational measures for deployment together with future enhancements including a mobile application, online payment, SMS and email notification, inventory control and automated preventive maintenance reminders.

**Keywords:** air conditioner repair, maintenance management, management information system, web-based system, service request management, technician assignment, PHP, MySQL, Liberia.

---

## TABLE OF CONTENTS

| Section | Title |
|---|---|
| | Title Page |
| | Declaration |
| | Certification |
| | Dedication |
| | Acknowledgements |
| | Abstract |
| | Table of Contents |
| | List of Tables |
| | List of Figures |
| | List of Abbreviations |
| **CHAPTER ONE** | **INTRODUCTION** |
| 1.1 | Background of the Study |
| 1.2 | Problem Statement |
| 1.3 | Objectives of the Study |
| 1.3.1 | General Objective |
| 1.3.2 | Specific Objectives |
| 1.4 | Research Questions |
| 1.5 | Significance of the Study |
| 1.6 | Scope and Limitations of the Study |
| 1.7 | Definition of Terms |
| **CHAPTER TWO** | **LITERATURE REVIEW** |
| 2.1 | Introduction |
| 2.2 | Theoretical Review |
| 2.3 | Conceptual Review |
| 2.4 | Related Studies |
| 2.5 | Existing Systems Analysis |
| 2.6 | Research Gap |
| 2.7 | Chapter Summary |
| **CHAPTER THREE** | **EXISTING SYSTEM ANALYSIS** |
| 3.1 | Introduction |
| 3.2 | Historical Background |
| 3.3 | Geographical Location |
| 3.4 | Mission, Vision and Values |
| 3.5 | Description of the Existing System |
| 3.6 | Problem Analysis |
| 3.7 | Proposed Solutions |
| **CHAPTER FOUR** | **SYSTEM DESIGN AND IMPLEMENTATION** |
| 4.1 | Introduction |
| 4.2 | System Requirements |
| 4.3 | System Design |
| 4.4 | Data Flow Diagrams |
| 4.5 | Use Case Diagram |
| 4.6 | Entity Relationship Diagram |
| 4.7 | Database Design |
| 4.8 | System Architecture |
| 4.9 | User Interface Design |
| 4.10 | System Security |
| 4.11 | System Implementation |
| **CHAPTER FIVE** | **SYSTEM TESTING, RESULTS, CONCLUSION AND RECOMMENDATIONS** |
| 5.1 | Introduction |
| 5.2 | System Testing |
| 5.3 | Test Cases |
| 5.4 | System Results |
| 5.5 | Discussion of Results |
| 5.6 | Conclusion |
| 5.7 | Recommendations |
| 5.8 | Suggestions for Future Development |
| | References |
| | Appendices |

---

## LIST OF TABLES

| Table | Title |
|---|---|
| Table 1.1 | Mapping of Specific Objectives to Research Questions |
| Table 2.1 | Summary of Related Studies Reviewed |
| Table 2.2 | Comparison of Existing Systems with the Proposed System |
| Table 3.1 | Summary of Problems in the Existing System and Their Effects |
| Table 3.2 | Mapping of Identified Problems to Proposed System Solutions |
| Table 4.1 | Administrator Functional Requirements |
| Table 4.2 | Technician Functional Requirements |
| Table 4.3 | Customer Functional Requirements |
| Table 4.4 | Non-Functional Requirements |
| Table 4.5 | Data Stores Used in the Data Flow Diagrams |
| Table 4.6 | Use Case Descriptions |
| Table 4.7 | Entities, Keys and Relationships |
| Table 4.8 | `tbladmin` Table Structure |
| Table 4.9 | `tbltechnician` Table Structure |
| Table 4.10 | `tblusers` Table Structure |
| Table 4.11 | `tblbrands` Table Structure |
| Table 4.12 | `tblservicetype` Table Structure |
| Table 4.13 | `tblrequest` Table Structure |
| Table 4.14 | `tblassignment` Table Structure |
| Table 4.15 | `tblservicerecord` Table Structure |
| Table 4.16 | `tblpages` Table Structure |
| Table 4.17 | `tblenquiry` Table Structure |
| Table 4.17b | `tblpartners` Table Structure |
| Table 4.18 | Service Request Status Codes |
| Table 4.19 | Development and Deployment Environment |
| Table 5.1 | Unit Test Summary |
| Table 5.2 | Integration Test Summary |
| Table 5.3 | System Test Cases |
| Table 5.4 | User Acceptance Test Criteria |
| Table 5.5 | Achievement of Specific Objectives |

---

## LIST OF FIGURES

| Figure | Title |
|---|---|
| Figure 3.1 | Workflow of the Existing Manual Service Process |
| Figure 4.1 | System Overview of the Proposed System |
| Figure 4.2 | Context-Level Data Flow Diagram |
| Figure 4.3 | Level-One Data Flow Diagram |
| Figure 4.4 | Level-Two Data Flow Diagram for Service Request Processing |
| Figure 4.5 | Level-Two Data Flow Diagram for Report Generation |
| Figure 4.6 | Use Case Diagram of the Proposed System |
| Figure 4.7 | Entity Relationship Diagram |
| Figure 4.8 | Three-Layer System Architecture |
| Figure 4.9 | Service Request Life Cycle (State Transition) |

---

## LIST OF ABBREVIATIONS

| Abbreviation | Meaning |
|---|---|
| AC | Air Conditioner / Air Conditioning |
| AJAX | Asynchronous JavaScript and XML |
| APA | American Psychological Association |
| CMMS | Computerised Maintenance Management System |
| CRUD | Create, Read, Update, Delete |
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
| MIS | Management Information System |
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
