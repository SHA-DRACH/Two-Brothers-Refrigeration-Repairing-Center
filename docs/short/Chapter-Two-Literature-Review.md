# CHAPTER TWO

# LITERATURE REVIEW

## 2.1 Introduction

This chapter reviews the body of knowledge relevant to the design and implementation of an Air Conditioner Repair and Maintenance Management System.

Section 2.2 presents the theoretical review, Section 2.3 the conceptual review, and Section 2.4 a review of related empirical studies. Section 2.5 analyses systems that already exist in the market, Section 2.6 states the research gap that emerges from the preceding sections, and Section 2.7 summarises the chapter.

## 2.2 Theoretical Review

The theoretical foundation adopted for this study is **Management Information Systems (MIS) Theory**. MIS theory is concerned with how organisations use computer-based systems to convert raw operational data into information that supports management activity. It emerged from the recognition, formalised in the classical information systems literature, that the information requirements of an organisation are not uniform but stratified: routine operational activity generates high-volume, detailed, structured data, whereas management control and strategic planning require summarised, aggregated and comparative information derived from that same data (Gorry & Scott Morton, 1971).

The theory rests on several principles that bear directly on the present project. The first is the **input–process–output–feedback principle**. An information system accepts data as input, subjects it to defined processing, produces information as output, and feeds the result back into the organisation so that subsequent behaviour is modified.

The second principle is that of the **single authoritative data repository**. MIS theory holds that information becomes reliable only when it is drawn from one consistent source. The centralised database is therefore not an implementation convenience but a theoretical requirement of the MIS model, and it is the direct remedy for the record duplication and fragmentation identified in Chapter One.

The third principle concerns the **support of decision-making at different organisational levels**. Anthony's (1965) classical stratification of managerial activity into operational control, management control and strategic planning underpins the design of most management information systems, and it maps cleanly onto the three modules of the proposed system. The technician operates at the level of operational control, executing and recording individual work items. The administrator operates at the level of management control, allocating work, monitoring progress and reviewing performance.

The fourth principle is that MIS contributes to **operational efficiency** by removing the clerical labour associated with recording, searching, counting and summarising. When these operations are executed by software, the time required falls by orders of magnitude and the error rate associated with manual transcription is largely eliminated.

MIS theory is complemented in this study by two closely related models. The **Technology Acceptance Model** holds that a user's willingness to adopt a system is determined principally by its perceived usefulness and its perceived ease of use (Davis, 1989). This model has direct design consequences: because the intended users include customers with varying levels of computer literacy and technicians whose expertise is mechanical rather than digital, the interface has been kept deliberately simple, and each function has been justified by an identified operational need rather than by technical possibility. The **Information Systems Success Model** of DeLone and McLean (2003) identifies system quality, information quality and service quality as the antecedents of use and user satisfaction, which in turn produce net organisational benefits.

Taken together, these theoretical positions justify the fundamental proposition of the study: that the difficulties experienced by Two Brothers Refrigeration Repairing Center are information problems rather than technical or personnel problems, and that they are therefore properly addressed by an information system that captures operational transactions in a centralised repository and returns them to management as ordered, timely information.

## 2.3 Conceptual Review

**Information systems.** An information system is a set of interrelated components that collect, process, store and distribute information to support decision-making, coordination, control, analysis and visualisation in an organisation (Laudon & Laudon, 2022).

**Maintenance management.** Maintenance management is the coordination of the technical and administrative activities required to keep equipment in a serviceable state. The activity of Two Brothers Refrigeration Repairing Center, as analysed in Chapter Three, is predominantly corrective: customers make contact when a unit has ceased to function properly.

**Computerised maintenance management.** A Computerised Maintenance Management System is software that centralises maintenance information and supports the processes that consume it: the receipt of work requests, the generation and assignment of work orders, the recording of labour and materials, the maintenance of asset histories and the production of maintenance reports. The proposed system is, in substance, a CMMS scaled and simplified for a small service enterprise, and this framing determines its core entities: requests, assignments, technicians, equipment brands and service records.

**Service request management.** Service request management is the discipline of receiving, recording, classifying, prioritising, allocating, tracking and closing requests for service. Its defining characteristic is the request life cycle — the sequence of defined states through which every request passes, from the moment it is raised to the moment it is closed. The proposed system implements a life cycle of five states — new, assigned, in progress, completed and cancelled — and derives both its dashboards and its reports from it.

**Customer management.** Customer management concerns the maintenance of accurate identifying and contact information for those served by the organisation, together with the complete history of transactions conducted with each of them.

**Technician management.** Technician management concerns the records of skilled staff and the allocation of work among them. Assignment made against a visible record of existing workload is the mechanism by which the uneven distribution of work described in Chapter One is corrected.

**Database management.** A database management system provides for the definition, storage, retrieval, updating and protection of structured data, and enforces integrity constraints that prevent the data from entering an inconsistent state. Referential integrity guarantees that an assignment cannot reference a technician who does not exist or a request that has been deleted, which is precisely the class of inconsistency that manual records permit. Normalisation eliminates redundant storage of the same fact, which removes the duplication described in Chapter One at its source.

**Automation.** Automation, in the sense used here, is the delegation to software of procedures previously executed by human effort.

**Reporting.** Reporting is the extraction of summarised or filtered information from stored transactional data for the purpose of management review.

**Web-based systems.** A web-based system places application logic and data on a server and delivers the user interface to a browser over a network. Access is universal: any authorised user with a browser and connectivity may use the system from any location and any device, which matters because customers are dispersed and technicians work in the field. Data is unified: all users act upon one database, so the administrator, the technician and the customer necessarily see the same record of a given request.

## 2.4 Related Studies

**Wienker, Henderson and Volkerts (2016)** examined the role of the Computerised Maintenance Management System as a foundation for high-standard maintenance practice. Their most significant finding for the present study is that the technical adequacy of the software is not the principal determinant of success: implementation failure is common among large organisations and is attributable chiefly to inadequate change management, insufficient training and failure to align organisational procedures with the system.

**Lopes, Senra, Vilarinho, Sá, Teixeira, Lopes, Alves, Oliveira and Figueiredo (2016)** reported a case study concerned with the specification of requirements for a computerised maintenance management system. The methodological contribution of this work is its demonstration that requirements for a maintenance system should be derived from documented analysis of current practice rather than assembled from a generic feature list. The present study adopts precisely this approach: the functional requirements set out in Section 4.2.1 are traced explicitly to the problems identified during the system study reported in Section 3.6, and the mapping between them is presented in Table 3.2.

**Meira, Lopes and Pires (2020)** addressed the problem of selecting a computerised maintenance management system appropriate to an organisation's needs. Their principal finding was that CMMS products differ substantially in the functionality they provide and that the fit between a product's features and an organisation's actual requirements varies widely, so that selection made without structured evaluation frequently produces a poor match. This finding supports the decision to develop a purpose-built system for Two Brothers Refrigeration Repairing Center rather than to adopt a general-purpose commercial product, because the criteria that matter most to a small Liberian repair enterprise — low cost, minimal training requirement, simplicity, and functions restricted to those actually used — are precisely the criteria on which large commercial CMMS products score poorly.

**Beniacoub, Ntwari, Niyonkuru, Nyssen and Van Bastelaere (2021)** evaluated the implementation of a computerised maintenance management system in a low-resource setting. Their action research study, conducted between April 2017 and March 2020, covered six health districts, four hospitals and seventy-three health centres in the Kirundo and Muramvya provinces of Burundi. The results were pronounced: monthly maintenance interventions rose from four to three hundred and fifty, the average response time for corrective maintenance fell from one hundred and six days to twenty-six, and the proportion of assets in functional condition rose from 88 per cent to 91 per cent. The authors concluded that sustainable computerised maintenance management is achievable in low-resource environments provided that adequate infrastructure, administrative cooperation, staff training, connectivity and local technical support are present.

**Achieng and Malatji (2022)** conducted a scoping review of digital transformation among small and medium enterprises in sub-Saharan Africa, analysing forty-four studies in depth. They found that adoption of digital technologies by SMEs in the region remains low, although it has increased over the past several years, particularly following the disruption caused by the COVID-19 pandemic. The study confirms that the persistence of manual systems in enterprises such as Two Brothers Refrigeration Repairing Center is characteristic of the region rather than exceptional, and it indicates that affordability, simplicity and demonstrable usefulness — rather than technical sophistication — are the attributes most likely to secure adoption.

**Fenaughty (2018)**, reporting work carried out at the Florida Solar Energy Center, provided long-term empirical measurement of performance degradation in residential air conditioning and heat pump systems. The study found that cooling system performance at many sites deteriorated over the monitoring period, typically by about 5 per cent per year, with the observed range extending from ‑8 per cent to 40 per cent, and that some systems suffered sudden severe declines associated with the need for replacement. This justifies the emphasis placed in the proposed system on retaining a complete, retrievable service history for each customer and each unit.

## 2.5 Existing Systems Analysis

A number of computerised systems already address maintenance and field-service management, and it is necessary to establish what they provide before claiming that a new system is warranted. Three categories may be distinguished.

**Enterprise asset management and industrial CMMS products.** Products in this category — of which IBM Maximo is the most established example — are designed for organisations managing large populations of physical assets across multiple sites. Their functional range is extensive: asset registers with hierarchical structures, preventive maintenance scheduling, work order management, spare parts inventory, procurement, labour and cost accounting, condition monitoring and analytical reporting. Licensing and implementation costs are far beyond the reach of a business of the size considered here. Crucially, they are built around an organisation maintaining its own assets and generally provide no customer-facing portal at all, so the transparency requirement identified in Chapter One is simply outside their design intent.

**Cloud-based CMMS products aimed at small and medium organisations.** Products such as Limble CMMS, UpKeep and Fiix occupy an intermediate position. They provide work order creation and assignment, mobile access for technicians, asset histories, preventive maintenance scheduling and dashboard reporting, delivered as a subscription service that removes the need for local infrastructure. They are priced per user per month in foreign currency, which is a recurring and non-trivial obligation for a small Liberian enterprise and requires an international payment method. They are designed principally for internal maintenance departments servicing an organisation's own equipment, so the customer as an external, self-registering actor with a right to track a request is again peripheral.

**Field service and repair shop management products.** These are the closest analogues to the present system, because they are built around the same operational pattern: an external customer requests service, a dispatcher assigns a field worker, the worker performs and records the job, and management requires reports. Their weaknesses for the case organisation are the recurring subscription cost, functional breadth extending into accounting, payroll, marketing and inventory that the organisation does not require, an orientation towards trades other than refrigeration, and — for the international products — pricing and payment arrangements that assume a customer base in North America or Europe.

**Table 2.1: Comparison of Existing Systems with the Proposed System**

| Criterion | Industrial EAM/CMMS | Cloud CMMS for SMEs | Field Service / Workshop Products | Proposed System |
|---|---|---|---|---|
| Primary target user | Industrial maintenance planners | Internal maintenance teams | Field service businesses | Small AC repair enterprise |
| Customer self-registration | Not provided | Rarely provided | Sometimes provided | Provided |
| Customer request tracking | Not provided | Limited | Sometimes provided | Provided |
| Technician assignment | Comprehensive | Provided | Comprehensive | Provided, workload-visible |
| Service charge recording | Comprehensive with costing | Provided | Provided with invoicing | Provided (recording only) |
| Preventive maintenance scheduling | Comprehensive | Provided | Provided | Not in current scope |
| Spare parts inventory | Comprehensive | Provided | Provided | Not in current scope |
| Reporting | Advanced analytics | Dashboard and export | Dashboard and export | Date-range and status reports |
| Job documents and photographs | Attachments for internal staff | Attachments for internal staff | Usually provided | Provided for staff and customers, with per-document access rules |
| Public website managed by the business | Not provided | Not provided | Sometimes a booking page | Provided: images, welcome video, past contracts, logo, colours and text |
| Cost to the organisation | Very high | Recurring subscription in foreign currency | Recurring subscription in foreign currency | One-off development; open-source stack |
| Training requirement | Very high | Moderate | Moderate | Low |
| Data ownership and location | Varies | External servers | External servers | Local, under organisational control |
| Fit to a small Liberian AC repair business | Poor | Limited | Partial | Designed for it |

The comparison establishes the position of the proposed system clearly. It is deliberately narrower, providing only the functions the case organisation requires, and it is stronger than most alternatives on the two criteria that matter most in this setting: cost of ownership and the provision of a customer-facing request and tracking facility.

## 2.6 Research Gap

The literature and the survey of existing systems together disclose a consistent set of omissions.

**Research has concentrated on large organisations.** The empirical studies of computerised maintenance management reviewed in Section 2.4 are drawn from industrial manufacturing, healthcare systems and institutional facilities management. The small independent service enterprise — the workshop with a handful of technicians serving external customers on demand — has attracted very little scholarly attention, despite being the dominant form of maintenance provision in most African economies.

**The Liberian and local West African context is largely undocumented.** Achieng and Malatji (2022) establish that SME digital adoption in sub-Saharan Africa is low and shaped by contextual factors, but their review is regional and does not extend to documented implementation cases in small repair enterprises. The present study contributes a documented case from Liberia, in a commercial service enterprise, under the specific infrastructural conditions described in Section 1.1.

**Customer-facing service request management is under-addressed.** The external customer as an authenticated actor who registers independently, submits a request directly, and holds a continuing right to observe its progress is almost absent from the CMMS literature and is provided only patchily by commercial products.

**Technician assignment against visible workload is rarely examined in small-enterprise settings.** The literature treats assignment as a planning problem to be solved with scheduling algorithms in resource-rich environments. In a small enterprise the problem is more elementary and more pressing: the person assigning work simply cannot see what each technician is already carrying.

**Affordable, simple, locally controlled solutions are not addressed.** Meira et al. (2020) demonstrate that fit between product and organisational need is the decisive selection criterion, yet the products available cluster at levels of cost and complexity far above what a small enterprise requires. There is no meaningful body of work on the design of minimal, purpose-built maintenance management systems using freely available technologies for organisations of this scale.

**How this study addresses the gap.** The present study responds to each of these omissions directly. It places customer-facing request submission and continuous status tracking at the centre of the design rather than at its periphery, giving the customer an authenticated account, a request history and visibility of status throughout the life cycle. It provides the administrator with dashboard visibility of each technician's assigned and completed workload at the moment of assignment, addressing the visibility problem rather than the scheduling problem. It builds the system entirely on freely available technologies — PHP, MySQL and the XAMPP stack — so that the organisation incurs no recurring licensing obligation and retains control of its own data.

## 2.7 Chapter Summary

Management Information Systems theory was adopted as the theoretical framework, on the grounds that it explains how operational data is converted into information supporting managerial control, and its principles — the input–process–output–feedback cycle, the single authoritative repository, stratified decision support and efficiency through the elimination of clerical labour — were shown to correspond directly to the design of the proposed system.

Six related studies were reviewed. They established collectively that computerisation of maintenance records produces large and measurable improvements in responsiveness, including in low-resource African settings; that requirements should be derived from documented analysis of existing practice; that fit between system and organisational need is the decisive criterion in system selection; that SME digital adoption in sub-Saharan Africa remains low for contextual rather than technological reasons; and that air conditioning performance degrades measurably, which makes the retention of service history consequential.

The research gap was consequently identified as the absence of documented, affordable, locally controlled, customer-facing service request management systems designed for small repair enterprises, particularly in the Liberian and West African context.

