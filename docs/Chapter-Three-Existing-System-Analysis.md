# CHAPTER THREE

# EXISTING SYSTEM ANALYSIS

## 3.1 Introduction

The preceding chapter established, from the literature, that computerised maintenance management improves organisational responsiveness and that the small customer-facing repair enterprise has been largely overlooked in both research and software provision. This chapter turns from the general to the particular. Its purpose is to examine the organisation that forms the case study of this project, to describe in detail the system by which it presently manages its repair and maintenance work, to analyse the weaknesses of that system, and to state the solution that the remainder of the project implements.

The chapter is deliberately confined to analysis of what exists. It does not present system design; that is the subject of Chapter Four. The reason for maintaining this separation is methodological. As Lopes et al. (2016) demonstrated, the requirements of a maintenance management system should be derived from documented analysis of current practice rather than assembled from a generic feature list. Every requirement stated in Chapter Four is therefore traceable to a deficiency identified in Section 3.6 of this chapter, and the mapping between the two is presented explicitly in Table 3.2.

The chapter proceeds as follows. Sections 3.2 to 3.4 describe the organisation — its background, its location, and its statements of mission, vision and values. Section 3.5 describes the existing system in operational detail, following the service cycle from the first customer contact to the filing of the completed job. Section 3.6 analyses the problems in that system, examining for each its nature, its cause, its effect on the organisation and its effect on customers. Section 3.7 states the proposed solution and shows how it addresses each identified problem.

### A note on the status of organisational information

A caution must be entered at the outset, and it applies to Sections 3.2, 3.3 and 3.4 in particular. The academic integrity of a case study depends on a clear distinction between information obtained from the organisation and information supplied by the researcher. Accordingly:

- Statements presented in this chapter as **descriptions of the existing system** derive from the system study conducted for this project — that is, from observation of the organisation's working procedures and discussion with those who operate them.
- Statements marked **[TO BE VERIFIED]** are items of organisational fact — founding dates, ownership, staff numbers, exact address, official mission statements — that were not available in documented form at the time of writing. These must be confirmed with the management of Two Brothers Refrigeration Repairing Center and completed before final submission.
- Statements marked **[PROPOSED]** are formulations offered by the researcher for academic purposes. They are not the organisation's official statements and must not be presented as such unless the organisation adopts them.

No specific founding date, founder's name, ownership structure, employee count or street address has been invented anywhere in this report. Where such a detail would normally appear, a verification marker appears instead.

---

## 3.2 Historical Background

Two Brothers Refrigeration Repairing Center is a Liberian enterprise engaged in the repair and maintenance of air conditioning and refrigeration equipment. It operates in the category of small service enterprise which, as Achieng and Malatji (2022) observe, constitutes the dominant form of commercial activity across sub-Saharan Africa and which typically grows from the technical skill of its founders rather than from formal capital investment.

**Establishment and background.** The centre was established as a specialist refrigeration and air conditioning repair business serving customers in its locality. **[TO BE VERIFIED: the year of establishment, the name or names of the founder or founders, the circumstances of establishment, and the legal form of the business — sole proprietorship, partnership or registered company.]** The name of the enterprise suggests a business founded or operated by two brothers, but this should be confirmed rather than assumed.

**Main business activities.** The centre's core activity is the diagnosis, repair and servicing of air conditioning units and refrigeration equipment for domestic, commercial and institutional customers. The work observed during the system study falls into recognisable categories: general servicing, in which a functioning unit is cleaned, inspected and its performance checked; corrective repair, in which a unit that has failed or is underperforming is diagnosed and restored; refrigerant recharging, where a leak has been traced and rectified; component replacement, most commonly of capacitors, fan motors, thermostats and compressors; installation of new units; and uninstallation or relocation. These categories correspond to the service types configured in the implemented system.

**Development of services.** The pattern of development typical of such enterprises is expansion from a narrow initial competence — often domestic refrigeration or a single class of equipment — toward a broader range of cooling equipment and a wider customer base, as reputation is established and as demand grows. **[TO BE VERIFIED: the sequence in which the centre's services were introduced, and whether the business began with refrigeration, air conditioning or both.]**

**Growth of operations.** Growth in an enterprise of this kind manifests in three ways: an increase in the number of customers served, an increase in the number of technicians employed to serve them, and an increase in the geographical area covered. Each of these directly increases the administrative burden carried by the existing manual system, which is the central concern of this study. **[TO BE VERIFIED: the current number of technicians and administrative staff, the approximate number of service requests handled per month, and the approximate size of the customer base.]** These figures have deliberately not been estimated. Fabricated statistics would compromise the study, and the analysis that follows does not depend upon them: the deficiencies identified in Section 3.6 are structural properties of manual record keeping and hold at any volume above the smallest.

**Air conditioner repair and maintenance services.** Air conditioning work is central to the centre's activity, and its importance follows from the climate. In a tropical setting, air conditioning is relied upon continuously by offices, shops, banks, clinics, hotels, guest houses, government offices and, increasingly, private residences. Continuous operation in a hot and humid environment accelerates the accumulation of dust in filters and coils, the degradation of refrigerant charge, and the wear of compressors and fan motors. The empirical measurement reported by Fenaughty (2018) — cooling performance degrading by around 5 per cent per year, with a range extending to 40 per cent — indicates the scale of the deterioration that maintenance is intended to arrest. The centre's work therefore protects a substantial capital asset held by its customers, and the quality of its record keeping determines whether that protection can be delivered consistently.

**Current operational situation.** The centre currently manages its service operations through manual, paper-based and verbal procedures. Customers make contact in person or by telephone; requests are recorded by hand; technicians are assigned informally; work is reported verbally on the technician's return; and completed jobs are filed on paper. There is no computerised record of customers, requests, assignments or completed services, and consequently no capacity to search, count or report upon them other than by manual inspection of the records. Section 3.5 describes these procedures in detail.

---

## 3.3 Geographical Location

**Liberia.** The Republic of Liberia is situated on the west coast of Africa, bordered by Sierra Leone, Guinea and Côte d'Ivoire, with an Atlantic coastline to the south-west. Its climate is tropical, characterised by high temperature and high humidity throughout the year and a pronounced rainy season. This climate is the fundamental driver of demand for the centre's services: air conditioning is required continuously rather than seasonally, and equipment operating under continuous load in humid conditions requires correspondingly frequent maintenance.

The information and communication environment of the country is directly relevant to the feasibility of the proposed system. At the beginning of 2024, Liberia had a population of approximately 5.48 million, of whom about 1.65 million — some 30.1 per cent — were internet users, while active cellular mobile connections stood at 4.77 million, equivalent to 87.1 per cent of the population (Kemp, 2024). Two implications follow. First, a substantial and growing proportion of the centre's urban customers can reach a web application, most of them through a mobile handset rather than a computer. Second, internet access is by no means universal, which is why the system has been designed so that the manual channels of telephone and personal visit remain available alongside it, and why internet dependence is acknowledged as a genuine limitation in Section 1.6.2.

**City and community.** The centre operates within an urban area of Liberia where demand for air conditioning services is concentrated — that is, where offices, commercial premises, institutions and higher-density residential accommodation are found. **[TO BE VERIFIED: the specific city, town or community in which the centre is located.]** Monrovia, the capital, is the country's principal commercial centre and the location of the greatest concentration of air conditioning equipment; Paynesville and the surrounding areas of Montserrado County form a continuous urban region with it. **[TO BE VERIFIED: whether the centre is located within this region or elsewhere.]**

**Exact address.** **[TO BE VERIFIED: the exact street address and any landmark description of the premises.]** No address has been invented. The placeholder contact details supplied with the implemented system, which appear on the About Us and Contact Us pages, are explicitly marked as requiring replacement, and the administrator can edit them through the page management function once verified details are available.

**Accessibility.** Accessibility matters to a repair business in two directions. Customers must be able to reach the premises to make enquiries, deliver portable equipment and settle accounts; and technicians must be able to reach customers' premises to perform work on installed units. The centre's location therefore needs to be reachable by the main road network and by the commercial transport that most customers use. **[TO BE VERIFIED: the accessibility of the premises by road and public transport, and whether customers commonly visit in person.]**

**Customer coverage and service area.** The centre serves customers within its immediate community and the surrounding areas that can be reached economically by a technician travelling with tools. In an urban Liberian setting this typically means a service radius covering the city and its adjoining suburbs. **[TO BE VERIFIED: the geographical extent of the area served, and whether the centre accepts work outside its immediate locality.]**

The relevance of the service area to this project is practical. The implemented system captures the service location and city on every request, which allows the administrator to consider travel when assigning a technician and permits the organisation, over time, to see where its demand actually originates — information the manual system cannot produce.

---

## 3.4 Mission, Vision and Values

An organisation's mission, vision and values are the statements through which it declares its purpose, its aspiration and the standards of conduct it expects. Their importance is not decorative. The mission gives staff a shared understanding of what the organisation exists to do; the vision provides a direction against which decisions can be tested; and the values establish the conduct expected of everyone who acts in the organisation's name. For a service enterprise whose reputation is its principal asset, these statements bear directly on commercial survival: customers who cannot inspect the technical quality of a repair judge the organisation instead by its reliability, its transparency and the conduct of its staff.

These statements are also relevant to an information systems project. A system that supports the organisation's stated purpose will be adopted; one that cuts across it will be resisted. The design decisions taken in Chapter Four — customer visibility of request status, the permanent retention of service records, evidence-based technician assignment — were taken because they support the commitments expressed below.

### 3.4.1 Mission Statement

**[TO BE VERIFIED: whether Two Brothers Refrigeration Repairing Center has an official mission statement, and if so its exact wording. The statement below is a proposed formulation offered by the researcher and has not been adopted by the organisation.]**

**[PROPOSED]** *To provide reliable, professional and affordable air conditioning and refrigeration repair, servicing and maintenance to residential, commercial and institutional customers in Liberia, through skilled technicians, honest workmanship and prompt, transparent service.*

The proposed statement identifies four elements that the system study found to be central to the centre's work: the range of services offered, the classes of customer served, the dependence on technical skill, and the commitment to promptness and honest dealing. Each of these is supported by a corresponding feature of the implemented system — the service type catalogue, the customer register, the technician records with recorded specialisation, and the request tracking and charge recording that make service transparent to the customer.

### 3.4.2 Vision Statement

**[TO BE VERIFIED: whether the organisation has an official vision statement. The statement below is proposed by the researcher.]**

**[PROPOSED]** *To become the most trusted air conditioning and refrigeration service provider in Liberia, recognised for the quality of its workmanship, the responsiveness of its service and the integrity of its dealings with every customer.*

The vision expresses aspiration rather than present condition. Its relevance to this project is that trust, responsiveness and integrity are not achievable at scale without records. An organisation cannot demonstrate that it responded promptly if it cannot say when a request was received and when it was completed; it cannot demonstrate consistent charging if charges are not recorded; and it cannot build a reputation with institutional customers who require evidence of past performance before awarding a maintenance contract. The centralised database implemented in this project is, in this sense, an instrument of the vision rather than merely an administrative convenience.

### 3.4.3 Value Statement

The following values are appropriate to an organisation of this kind and are consistent with the conduct observed during the system study. **[TO BE VERIFIED: whether the organisation has formally adopted a statement of values, and if so its wording.]**

**Integrity.** Dealing honestly with customers in the diagnosis of faults, the necessity of repairs and the charges applied. In a trade where the customer cannot independently verify the technical judgement offered, integrity is the foundation of the commercial relationship. The system supports it by creating a written record of the fault reported, the work performed and the charge applied, which is visible to the customer and cannot be quietly altered afterwards.

**Professionalism.** Conducting work to a recognised technical standard, arriving prepared, treating customers' premises and property with care, and presenting oneself in a manner that reflects on the organisation. The system supports professionalism by giving the technician the full request detail — brand, model, reported fault, location, contact person and administrator's instruction — before the visit rather than at the door.

**Customer satisfaction.** Treating the customer's experience of the service, and not only the technical outcome, as the measure of success. The system addresses the largest identified source of dissatisfaction, which is not the quality of repairs but the absence of information about their progress.

**Teamwork.** Recognising that a completed service depends on the administrator who receives and allocates the request as much as on the technician who performs the work. The system replaces verbal handovers with a shared record that all parties consult.

**Innovation.** Willingness to adopt improved methods, tools and technologies. The present project is itself an expression of this value; its acceptance depends, as the Technology Acceptance Model predicts (Davis, 1989), on the system being perceived as genuinely useful and genuinely easy to use.

**Accountability.** Accepting responsibility for work performed and for commitments made. The system makes accountability practicable by recording who assigned each job, who performed it, what was done and when — replacing recollection with evidence.

**Quality service.** Performing repairs that last, using appropriate parts and correct procedure, so that the customer does not report the same fault again. The retained service history allows a recurring fault on the same unit to be identified, which is the precondition of addressing its underlying cause.

---

## 3.5 Description of the Existing System

The existing system at Two Brothers Refrigeration Repairing Center is manual. It consists of paper records, verbal communication and the personal knowledge of the staff who operate it. It is not an absence of system: it is a system with defined procedures, understood by those who work within it, which has been adequate at the scale at which the enterprise has historically operated. Describing it accurately is a precondition of replacing it well, because a computerised system that fails to accommodate how the work is actually done will not be used.

The description below follows the service cycle in the order in which its stages occur.

### 3.5.1 Customer Requests

Customers initiate contact through one of two channels. The first is a **telephone call** to the centre or to a member of staff known to the customer. The second is a **personal visit** to the premises, either to report a fault on a fixed installation or to bring in portable equipment. Repeat customers frequently contact a particular technician directly, on a number obtained during a previous visit, which introduces a third informal channel that bypasses the centre's records entirely.

In every case the initial contact is verbal. The customer describes the fault in their own words — that a unit "is not cooling", "is making a noise", "is leaking water" or "will not come on" — and provides a location and a telephone number. Whoever receives the call writes the details down. There is no standard form, so the information captured varies with the diligence and availability of the person receiving it, and with how busy the premises are at that moment. Some entries record the brand and approximate capacity of the unit; many do not.

Requests received when the responsible person is absent are taken by whoever is present, noted on whatever paper is to hand, and passed on later. Requests arriving outside working hours are not captured at all unless the customer calls again.

### 3.5.2 Customer Records

Customer information is recorded in **handwritten registers or jobbooks**, in the sequence in which the requests arrive. Each entry typically contains the customer's name, a telephone number, a location and a short description of the reported fault. Additional papers — receipts, delivery notes, informal quotations — accumulate alongside the register.

The organising principle of this record set is chronological, not by customer. There is no master customer file. When a returning customer makes contact, a new entry is created; the earlier entries relating to that customer remain where they were written, in whichever register was in use at the time. Consequently the same customer may appear many times across several books, sometimes under slightly different spellings of the name or with different telephone numbers, and there is no reliable way to determine how many distinct customers the centre serves.

### 3.5.3 Service Requests

Once a request has been written down, it becomes a job to be allocated. The record consists of the register entry and, where one exists, a separate slip of paper carrying the details for the technician. There is no reference number that both the centre and the customer can quote. A customer telephoning to ask about their job identifies it by name and description — "the unit at the office on Broad Street" — and a staff member must find the corresponding entry by reading through the register.

Requests are not formally prioritised. Urgency is judged in the moment, on the basis of what the customer said, who the customer is, and what the person allocating work remembers about the other jobs outstanding. There is no queue that can be inspected, and therefore no way to see which requests have been waiting longest.

### 3.5.4 Technician Assignment

Assignment is made verbally, in most cases by the proprietor or a senior member of staff. The decision rests on three considerations: which technician is thought to be free, which technician is thought to be competent for the particular fault, and which technician is closest to or most familiar with the location.

All three considerations depend on recollection. There is no written record of what work each technician is currently carrying, so the person assigning cannot see that one technician already has four outstanding jobs while another has none. There is no written record of technicians' competences either; the knowledge that a particular technician is the one to send for a compressor problem exists in the memory of the person allocating the work. When that person is absent, assignment either waits or is made less well.

The assignment itself is communicated by speaking to the technician, in person or by telephone. The technician writes down or memorises the customer's name, location and telephone number and the reported fault. Nothing in this exchange produces a document that all three parties — administrator, technician and customer — can afterwards consult.

### 3.5.5 Repair Process

The technician travels to the customer's premises, or works on equipment brought to the centre. On arrival the technician re-establishes the fault by questioning the customer directly, because the description passed on verbally is often incomplete. The unit is inspected, the fault diagnosed and, where possible, corrected on the spot.

Where a spare part is required that is not carried, the job is suspended while the part is obtained. During this suspension the job exists in no formal state: it is neither complete nor actively in progress, and the centre generally learns of the delay only if the customer telephones to ask why nothing has happened, or when the technician next reports in.

Work performed is not documented at the time it is done. The technician may make a note for their own purposes, but no standard record of diagnosis, work carried out and parts consumed is created. What was actually done to the unit exists thereafter only in the technician's memory and, partially, in the customer's.

### 3.5.6 Service Charges

Charges are determined by the technician, or by the proprietor on the technician's report, using an informal scale based on the type of work, the parts consumed and a judgement of what is reasonable. The figure is communicated to the customer verbally, on site or afterwards.

Because charges are neither derived from a published schedule nor recorded systematically, two consequences follow. Similar work may be charged differently on different occasions, by different technicians, without anyone being in a position to notice. And the organisation cannot state what it has earned from repairs over any period without collecting and adding up receipts by hand.

Where a receipt is issued it is handwritten, and the customer's copy is frequently the only copy that survives.

### 3.5.7 Service Completion

A job is complete when the technician says it is complete. The technician reports back verbally — on returning to the premises, by telephone, or at the end of the day — and the register entry may be annotated to that effect, though this depends on the technician reporting promptly and on someone being available to record it.

There is no formal closure procedure, no completion date recorded against the job, and no confirmation obtained from the customer that the work was satisfactory. Some entries in the register are never annotated at all, so from the record alone it is impossible to tell whether the job was finished, abandoned or forgotten.

### 3.5.8 Reports

Management information is obtained by asking people and by reading registers. There is no report in the sense of a document produced from records on demand.

- **Pending requests.** Established by reading through recent register entries and identifying those with no completion annotation — a procedure that is slow and unreliable, since the absence of an annotation may indicate an incomplete job or merely an unrecorded one.
- **Assigned requests.** Not recorded in writing at all. The information exists only in the recollection of the person who made the assignments.
- **Completed services.** Countable in principle by tallying annotated entries, in practice rarely attempted because of the effort involved.
- **Technician activity.** No record of how many jobs each technician has handled, how long each took, or what revenue each generated. Assessment of performance rests on impression.
- **Customer records.** No count of distinct customers is possible, because of the duplication described in Section 3.5.2.
- **Service charges.** Obtainable only by locating and adding up surviving receipts.

The practical consequence is that reporting is not performed. Management operates on an impressionistic sense of how busy the business is and how it is performing, and decisions about staffing, pricing and capacity are taken without supporting information.

### 3.5.9 Record Retrieval

Retrieving information about a past service requires knowing approximately when it occurred, locating the register in use at that time, and reading through it. For a service performed within the past few weeks this may take several minutes. For one performed a year or more ago it may take considerably longer and frequently fails, either because the register cannot be found, because the entry was never made, or because the entry has become illegible.

The retrieval that matters most is also the hardest: the complete service history of a particular unit. Because the records are organised chronologically rather than by customer or by equipment, assembling such a history means searching every register covering the relevant period. In practice it is not attempted, which means a technician attending a recurring fault does so without knowing what was done on the previous visit.

### 3.5.10 Communication

**Customer to administrator.** Telephone and personal visit. Because the customer has no other way to learn the status of a request, the customer telephones repeatedly. Each call occupies a member of staff who must then search the register, often to give an answer no more definite than that the job is "with the technician".

**Administrator to technician.** Verbal instruction, in person or by telephone. Nothing is documented, so disputes arise about which job was assigned to whom, what fault was reported and what the customer was told.

**Technician to administrator.** Verbal report on return. Delayed when the technician goes directly from one job to the next or works away from the premises for an extended period.

**Technician to customer.** Direct, on site, and generally the most reliable communication in the system — but invisible to the centre. Agreements reached on site about additional work or charges are known only to the two parties present.

**Figure 3.1: Workflow of the Existing Manual Service Process**

```
   ┌──────────┐
   │ CUSTOMER │
   └────┬─────┘
        │ (1) telephones or visits; describes fault verbally
        ▼
   ┌─────────────────────────────────────────┐
   │ STAFF MEMBER RECEIVING THE CALL         │
   │  · writes details in register / on slip │
   │  · no standard form, no reference no.   │
   └────┬────────────────────────────────────┘
        │ (2) passes note to whoever allocates work
        ▼
   ┌─────────────────────────────────────────┐        ┌────────────────────┐
   │ PROPRIETOR / SENIOR STAFF               │───────▶│ PAPER REGISTERS,   │
   │  · decides assignment from recollection │        │ JOBBOOKS, SLIPS,   │
   │  · no view of technician workload       │◀───────│ LOOSE RECEIPTS     │
   └────┬────────────────────────────────────┘        └────────────────────┘
        │ (3) verbal instruction                          ▲ no index, no search,
        ▼                                                 │ no backup, chronological
   ┌─────────────────────────────────────────┐            │ order only
   │ TECHNICIAN                              │            │
   │  · travels to site, re-establishes fault│            │
   │  · performs repair                      │            │
   │  · determines charge informally         │            │
   │  · records nothing at the time          │            │
   └────┬────────────────────────────────────┘            │
        │ (4) verbal report on return (delayed) ──────────┘
        ▼
   ┌─────────────────────────────────────────┐
   │ REGISTER ANNOTATED (sometimes)          │
   │  · no completion date                   │
   │  · no record of work done or parts used │
   └─────────────────────────────────────────┘

   Customer visibility throughout:  NONE — customer must telephone to ask
   Management visibility throughout: NONE — status known only by asking staff
```

---

## 3.6 Problem Analysis

The description above discloses fourteen distinct problems. Each is analysed below in terms of its nature, its cause, its effect on the organisation and its effect on customers. They are not independent: several share causes, and their effects compound.

### 3.6.1 Manual Record Keeping

**The problem.** All operational information is captured by hand in registers, jobbooks and loose papers, with no standard structure and no enforced completeness.

**Cause.** The absence of any structured recording instrument. A blank register imposes no requirement to capture a telephone number, an address, a brand or a fault description, so the content of each entry depends on the person writing it and on how busy they are.

**Effect on the organisation.** Records are inconsistent and cannot be relied upon. Data that management would need — the brand of unit serviced, the type of work performed, the charge applied — is frequently absent. Every subsequent process that depends on these records inherits their incompleteness.

**Effect on customers.** A customer whose details were recorded incompletely may not be contactable when the technician is ready, causing avoidable delay; or the technician may arrive without knowing what equipment to expect.

### 3.6.2 Loss or Damage of Records

**The problem.** Paper records are lost, damaged, removed or destroyed, and when this happens the information is gone permanently.

**Cause.** Paper has no redundancy. There is exactly one copy of each entry, held in one physical place, vulnerable to misfiling, moisture, handling, theft, fire and flood.

**Effect on the organisation.** Loss of institutional memory. A lost register removes the entire service history of the period it covered. The organisation cannot reconstruct what it did, for whom, or for how much.

**Effect on customers.** A customer's history disappears with the record. Warranty claims cannot be substantiated, previous diagnoses cannot be consulted, and the customer must explain the whole background afresh on each occasion.

### 3.6.3 Difficulty Retrieving Records

**The problem.** Locating information about a past service is slow and frequently unsuccessful.

**Cause.** Records are ordered chronologically and are not indexed by customer, by equipment or by reference number. Retrieval therefore requires sequential reading.

**Effect on the organisation.** Staff time is consumed in searching. Because the effort is high, searches are avoided, and decisions are taken without information that the organisation in fact possesses somewhere in its records.

**Effect on customers.** A simple enquiry — what was done last time, what was charged — cannot be answered quickly or confidently, which erodes confidence in the organisation's competence.

### 3.6.4 Data Duplication

**The problem.** The same customer is recorded repeatedly as though a new customer on each occasion, in multiple partial records.

**Cause.** The absence of a master customer register and of any check for an existing record before a new entry is created.

**Effect on the organisation.** The customer base cannot be counted. Individual customers' value to the business cannot be assessed. The service history of a single unit is fragmented across unlinked entries, which defeats any attempt at trend analysis.

**Effect on customers.** Repeat customers are treated as strangers. The recognition and continuity that a long-standing customer expects cannot be delivered, because the organisation genuinely does not know the customer has been served before.

### 3.6.5 Delayed Service Request Processing

**The problem.** An interval, sometimes substantial, elapses between the customer reporting a fault and any action being taken.

**Cause.** The request must pass through a chain of human handovers — receiving, writing, passing on, deciding, instructing — each of which depends on a specific individual being available. Requests arriving when that individual is absent wait.

**Effect on the organisation.** Reduced throughput and avoidable idle time. Jobs accumulate unnecessarily and the organisation appears slower than its technical capacity warrants.

**Effect on customers.** The customer waits without cooling, in a tropical climate, with no indication of when relief will come. For a commercial customer the loss of air conditioning may interrupt trade; for an institutional customer it may affect equipment or stock.

### 3.6.6 Inefficient Technician Assignment

**The problem.** Work is distributed unevenly and not always to the most suitable technician.

**Cause.** The person assigning has no visible record of the workload already held by each technician, and no documented record of technicians' competences. Assignment therefore rests on recollection.

**Effect on the organisation.** Capacity is wasted: some technicians are overloaded while others are underused. Jobs given to less suitable technicians take longer or must be revisited. Management cannot demonstrate that work is allocated fairly.

**Effect on customers.** Turnaround varies unpredictably for no reason the customer can perceive. Two customers reporting similar faults on the same day may wait very different lengths of time.

### 3.6.7 Limited Service Tracking

**The problem.** Once a job leaves with a technician, its state is unknown to the organisation until the technician reports.

**Cause.** There is no defined set of states through which a job passes and no mechanism for recording transitions between them. The job is simply "out".

**Effect on the organisation.** Management cannot say how many jobs are open, which are stalled awaiting parts, or which have been outstanding longest. Problems surface as complaints rather than as observations.

**Effect on customers.** No means of knowing whether work has begun. The only recourse is to telephone, and the answer received is often no more definite than the question.

### 3.6.8 Poor Communication

**The problem.** Communication between customer, administrator and technician is entirely verbal and leaves no record.

**Cause.** Reliance on telephone and face-to-face conversation, with no shared written medium accessible to all three parties.

**Effect on the organisation.** Disputes about what was agreed, what fault was reported and what charge was quoted. Staff time consumed answering enquiries that a record could answer. Instructions misremembered or not passed on.

**Effect on customers.** Frustration at repeated calls, inconsistent answers, and quotations that appear to change. The customer has no document to point to.

### 3.6.9 Difficult Report Generation

**The problem.** Reports must be compiled by hand from scattered records and are consequently not produced.

**Cause.** No structured, aggregatable data store. Producing any figure means counting entries manually across multiple registers.

**Effect on the organisation.** Management operates without measurement. Decisions on staffing, pricing, capacity and marketing are taken on impression. Poor performance and lost revenue go undetected because nothing is counted.

**Effect on customers.** Indirect but real: an organisation that cannot see its own bottlenecks cannot systematically remove them, so the delays that customers experience persist.

### 3.6.10 Limited Customer Access to Service Status

**The problem.** The customer has no independent means of seeing the state of their own request.

**Cause.** The record exists only on the centre's premises, in a form only the centre's staff can read.

**Effect on the organisation.** A continuous stream of status enquiries occupying staff time, and a reputation for opacity.

**Effect on customers.** Uncertainty, repeated calls, and the perception that the organisation is indifferent — usually unfairly, since the work may well be proceeding.

### 3.6.11 Limited Management Information

**The problem.** Management lacks a current picture of the organisation's operating position.

**Cause.** No aggregation of transactional data into summary form. Nothing counts anything.

**Effect on the organisation.** Management by reaction. Capacity problems are recognised only when customers complain; seasonal patterns are never identified; the profitability of different service types is unknown.

**Effect on customers.** Service quality fluctuates with a workload that management cannot anticipate or plan for.

### 3.6.12 Data Security Concerns

**The problem.** Business and customer records are entirely unprotected.

**Cause.** Paper cannot enforce access control. Anyone with physical access can read, copy, alter or remove records, and alteration leaves no trace. There is no backup.

**Effect on the organisation.** Total exposure to loss of the entire operational history through a single event. No means of detecting or proving tampering. No control over who sees commercially sensitive information such as customer lists and charges.

**Effect on customers.** Personal information — names, addresses, telephone numbers, and knowledge of the equipment installed at their premises — is held without safeguard.

### 3.6.13 Difficulty Monitoring Technician Performance

**The problem.** There is no evidential basis for assessing individual technicians.

**Cause.** Completed work is not recorded in a form that can be attributed and aggregated. Neither job counts, nor turnaround times, nor revenue generated, nor repeat-fault rates are captured.

**Effect on the organisation.** Supervision by impression. Diligent technicians go unrecognised; poor performance persists undetected; training needs are invisible; and any disciplinary or promotional decision rests on opinion, which is difficult to defend.

**Effect on customers.** Inconsistent service quality, and no mechanism by which a pattern of poor workmanship is detected and corrected.

### 3.6.14 Increased Administrative Workload

**The problem.** A large share of staff time is spent on clerical work rather than on service delivery.

**Cause.** Every operation — recording, searching, telephoning, chasing, reconciling — is performed by hand, and the effort required grows in proportion to the volume of business.

**Effect on the organisation.** Direct labour cost, diverted attention, and a structural ceiling on growth: the business cannot take on substantially more customers without adding administrative staff, because the manual system does not scale.

**Effect on customers.** Slower responses, since the staff who would answer enquiries and allocate work are occupied with paperwork.

**Table 3.1: Summary of Problems in the Existing System and Their Effects**

| # | Problem | Principal cause | Effect on the organisation | Effect on customers |
|---|---|---|---|---|
| 1 | Manual record keeping | No structured recording instrument | Inconsistent, incomplete records | Missed contact; unprepared technicians |
| 2 | Loss or damage of records | Single paper copy, no backup | Permanent loss of institutional memory | History lost; must re-explain each time |
| 3 | Difficulty retrieving records | Chronological order, no index | Staff time consumed; searches avoided | Simple questions cannot be answered |
| 4 | Data duplication | No master customer register | Customer base uncountable; history fragmented | Repeat customers treated as strangers |
| 5 | Delayed request processing | Chain of human handovers | Reduced throughput; idle capacity | Long waits without cooling or information |
| 6 | Inefficient technician assignment | Workload and skills invisible | Capacity wasted; unfair distribution | Unpredictable turnaround |
| 7 | Limited service tracking | No defined states, no transitions recorded | Cannot see work in progress | No idea whether work has begun |
| 8 | Poor communication | Verbal only; no shared record | Disputes; wasted staff time | Frustration; inconsistent answers |
| 9 | Difficult report generation | No aggregatable data | Management without measurement | Persistent, uncorrected delays |
| 10 | Limited customer access to status | Record held only on premises | Constant status enquiries | Uncertainty; perceived indifference |
| 11 | Limited management information | No summarisation of transactions | Management by reaction | Quality fluctuates with unplanned load |
| 12 | Data security concerns | Paper cannot enforce access control | Total exposure to loss and tampering | Personal data unprotected |
| 13 | Difficulty monitoring performance | Work not attributably recorded | Supervision by impression | Inconsistent quality goes uncorrected |
| 14 | Increased administrative workload | Every operation performed by hand | Labour cost; ceiling on growth | Slower response to enquiries |

---

## 3.7 Proposed Solutions

The problems identified in Section 3.6 are information problems. They do not arise from a shortage of technical skill, from a lack of diligence among staff, or from any deficiency in the repairs the centre performs. They arise because the organisation's operational information is captured inconsistently, stored in a form that cannot be searched or aggregated, and made visible to no one but the person holding the paper. The appropriate remedy is therefore an information system.

The solution proposed and implemented by this project is a **web-based Air Conditioner Repair and Maintenance Management System** for Two Brothers Refrigeration Repairing Center: a three-role application built in PHP over a centralised MySQL database, accessible through any standard web browser, in which customers submit and track requests, administrators assign and monitor work, and technicians record what they do. Each of its components is described below by reference to the problem it addresses.

**Online customer registration.** Customers create their own accounts, supplying name, e-mail address, telephone number, address and city, with the e-mail address enforced as unique. This establishes the master customer register whose absence causes problem 4 (data duplication) and removes the transcription errors of problem 1, because the customer enters their own details. Authentication of the account is also what makes problems 10 and 7 solvable, since the system can then show a customer their own requests and no one else's.

**Online service requests.** A structured form captures the service type, the air conditioner brand, the model or capacity, the service location and city, the contact person and number on site, a description of the reported problem, and the preferred date and time. Every mandatory field must be completed and is validated on the server before the request is accepted. This directly addresses problem 1: the record cannot be incomplete because the system will not accept it incomplete. Each accepted request is issued a unique service number in the form `TB-YYYY-NNNNNN`, which gives customer, administrator and technician a common reference — the absence of which underlies problems 3 and 8. Requests can be submitted at any hour from any location, which removes the handover chain causing problem 5.

**Centralised database.** All administrator, technician, customer, brand, service type, request, assignment and service record data is held in one MySQL database with foreign key constraints enforcing referential integrity. This is the structural answer to problems 2, 3, 4 and 11. There is one authoritative record of each fact; an assignment cannot reference a technician who does not exist; deleting a customer who has service history is prevented; and the data is in a form that can be searched, counted and summarised. Records are no longer vulnerable to physical loss, and the database can be backed up.

**Technician management.** The administrator maintains technician records comprising name, e-mail address, telephone number, specialisation and address, together with an account that can be enabled or disabled. Recording specialisation converts the undocumented knowledge underlying problem 6 into an organisational asset available to whoever is assigning work. A technician with service history cannot be deleted, only disabled, which protects the record against problem 2.

**Technician assignment with visible workload.** When assigning a request, the administrator sees each technician listed with the number of jobs currently open and the number completed. This is the direct remedy for problem 6: the assignment decision is made against evidence rather than recollection, and can be balanced. The assignment records who assigned the job, to whom, when, and with what written instruction — which addresses problem 8 by replacing the verbal handover with a durable record the technician can consult on site.

**Service tracking and repair status.** Every request occupies exactly one of five defined states — New/Pending, Assigned, In Progress, Completed or Cancelled — and transitions are recorded. The administrator sees counts by state on the dashboard and can filter the request list by state; the technician marks work as started and as completed; the customer sees the current state and a progress timeline. This is the answer to problems 7 and 11. The organisation can, for the first time, state how many jobs are open and which have been open longest.

**Service charge recording.** On completing a job the technician records the work performed, the parts and materials used, the service charge and any recommendation. The charge is stored against the request and is visible to the administrator and to the customer concerned. This addresses the inconsistency and invisibility of charging described in Section 3.5.6, contributes the data required for the charges report, and — because the record is written by the person who did the work, at the time it was done — provides the evidence that problem 8 lacks.

**Search functionality.** Administrators can search all requests, and technicians their own, by service number, customer name, e-mail address, telephone number, service location or contact number, with results returned by AJAX as the user types. Retrieval that formerly required reading through registers (problem 3) is reduced to a few keystrokes.

**Automated reports.** Four reports are produced over any chosen date range: service requests received, completed services with turnaround, technician activity with jobs assigned, jobs completed, charges recorded and average turnaround, and service charges summarised by day. Technicians additionally obtain a personal activity report. This addresses problems 9, 11 and 13 together. Report preparation ceases to be a manual exercise, management acquires measurement, and technician performance becomes assessable on evidence rather than impression.

**Customer request history and status visibility.** Each customer sees a dashboard of their own totals by status, a complete filterable history of every request they have submitted, and for each one the assigned technician, the current status, the work performed and the charge applied. This is the direct remedy for problem 10, and it reduces the enquiry traffic that contributes to problem 14. A public tracking page additionally allows a request to be followed by service number without signing in, disclosing progress only and never the customer's personal details.

**User authentication and access control.** Sign-in is separated by role, and every protected page verifies the role held in the session before rendering. A technician can open only requests assigned to that technician; a customer can open only their own; the administrator's pages are unreachable by either. This is the beginning of the answer to problem 12, replacing the open access inherent in paper records with enforced authorisation.

**Password management.** Passwords and security answers are stored only as bcrypt hashes and are never recoverable in readable form. Users may change their own password after confirming the current one, and may recover a forgotten password by answering the security question recorded on the account. This closes the practical gap that would otherwise arise from role-separated authentication, without requiring the electronic mail infrastructure that the organisation does not have.

**Data security.** In addition to hashing and access control: every database query uses prepared statements with bound parameters, so no user-supplied value is ever interpreted as SQL; all output is escaped before display; every state-changing form carries a CSRF token verified with a timing-safe comparison; the session identifier is regenerated on sign-in and the session destroyed on sign-out; and significant events — sign-ins, failed sign-ins, assignments, status changes, password changes — are written to an activity log. Together these address problem 12 and provide the audit trail that paper cannot.

**Improved communication.** The system does not replace conversation; it gives the three parties a shared written record that conversation can refer to. The customer sees the status and the administrator's remark; the technician sees the fault as the customer described it and the administrator's instruction; the administrator sees what the technician recorded. This addresses problem 8 and, by answering routine questions without human involvement, reduces problems 5 and 14.

**Improved decision-making.** The cumulative effect of centralised records, defined states and automated reporting is that management acquires an evidence base. Which service types are most in demand, which brands appear most often, how long jobs actually take, how work is distributed among technicians, and what revenue is being recorded all become observable. This addresses problem 11 and is the practical realisation of the MIS principle set out in Section 2.2, that an information system converts operational transactions into information supporting managerial control.

**Table 3.2: Mapping of Identified Problems to Proposed System Solutions**

| # | Problem (Section 3.6) | Proposed solution | Implemented in |
|---|---|---|---|
| 1 | Manual record keeping | Structured, validated online forms; mandatory fields enforced server-side | §4.2.1, §4.9 |
| 2 | Loss or damage of records | Centralised database; deletion prevented where history exists; backup possible | §4.6, §4.7 |
| 3 | Difficulty retrieving records | Unique service number; indexed tables; AJAX search on six fields | §4.4.3, §4.9 |
| 4 | Data duplication | Master customer register with unique e-mail; self-registration | §4.7, §4.3.4 |
| 5 | Delayed request processing | Direct online submission at any hour; immediate visibility to the administrator | §4.3.4, §4.4.2 |
| 6 | Inefficient technician assignment | Assignment screen showing each technician's open and completed workload; recorded specialisation | §4.3.2, §4.9 |
| 7 | Limited service tracking | Five-state request life cycle with recorded transitions; dashboards by state | §4.3.1, Figure 4.9 |
| 8 | Poor communication | Shared written record: fault description, assignment instruction, admin remark, repair record | §4.3, §4.9 |
| 9 | Difficult report generation | Four date-range reports produced on demand; printable | §4.3.2, §4.9 |
| 10 | Limited customer access to status | Customer dashboard, request history, progress timeline, public tracking by service number | §4.3.4, §4.9 |
| 11 | Limited management information | Dashboard counts by status; technician workload; charge totals; reports | §4.3.2 |
| 12 | Data security concerns | Hashed passwords, role-based access control, prepared statements, CSRF tokens, session control, activity log | §4.10 |
| 13 | Difficulty monitoring performance | Technician activity report: assigned, completed, charges, average turnaround | §4.3.2 |
| 14 | Increased administrative workload | Automation of recording, routing, counting, searching and reporting | §4.2, §4.11 |

Every problem identified in Section 3.6 is therefore addressed by a specific, implemented component of the proposed system, and every component of the proposed system exists in response to an identified problem. Chapter Four sets out how that system was designed and built.
