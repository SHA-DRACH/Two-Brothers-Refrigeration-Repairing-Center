-- =====================================================================
-- Air Conditioner Repair and Maintenance Management System (ACRMS)
-- Case Study: Two Brothers Refrigeration Repairing Center, Liberia
--
-- Database schema and seed data
-- RDBMS : MySQL / MariaDB (XAMPP)
-- Engine: InnoDB (required for foreign key referential integrity)
-- =====================================================================

CREATE DATABASE IF NOT EXISTS `acrms`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `acrms`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `tblsettings`;
DROP TABLE IF EXISTS `tblcontractimages`;
DROP TABLE IF EXISTS `tblcontracts`;
DROP TABLE IF EXISTS `tbldocuments`;
DROP TABLE IF EXISTS `tblmedia`;
DROP TABLE IF EXISTS `tblservicerecord`;
DROP TABLE IF EXISTS `tblassignment`;
DROP TABLE IF EXISTS `tblrequest`;
DROP TABLE IF EXISTS `tblservicetype`;
DROP TABLE IF EXISTS `tblbrands`;
DROP TABLE IF EXISTS `tbltechnician`;
DROP TABLE IF EXISTS `tblusers`;
DROP TABLE IF EXISTS `tbladmin`;
DROP TABLE IF EXISTS `tblpages`;
DROP TABLE IF EXISTS `tblenquiry`;
DROP TABLE IF EXISTS `tblpasswordreset`;
DROP TABLE IF EXISTS `tblactivitylog`;
DROP TABLE IF EXISTS `tblpartners`;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------
-- Table: tbladmin  -- system administrators (superusers)
-- ---------------------------------------------------------------------
CREATE TABLE `tbladmin` (
  `id`            INT(11)      NOT NULL AUTO_INCREMENT,
  `adminname`     VARCHAR(100) NOT NULL,
  `username`      VARCHAR(50)  NOT NULL,
  `email`         VARCHAR(120) NOT NULL,
  `mobile`        VARCHAR(20)           DEFAULT NULL,
  `profilepic`    VARCHAR(80)           DEFAULT NULL,
  `password`      VARCHAR(255) NOT NULL,
  `securityans`   VARCHAR(255)          DEFAULT NULL,
  `creationdate`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updationdate`  TIMESTAMP    NULL     DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admin_username` (`username`),
  UNIQUE KEY `uq_admin_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table: tbltechnician  -- repair technicians
-- status: 1 = active, 0 = disabled
-- ---------------------------------------------------------------------
CREATE TABLE `tbltechnician` (
  `id`             INT(11)      NOT NULL AUTO_INCREMENT,
  `techname`       VARCHAR(100) NOT NULL,
  `email`          VARCHAR(120) NOT NULL,
  `mobile`         VARCHAR(20)  NOT NULL,
  `specialization` VARCHAR(150)          DEFAULT NULL,
  `address`        VARCHAR(255)          DEFAULT NULL,
  `profilepic`     VARCHAR(80)           DEFAULT NULL,
  `password`       VARCHAR(255) NOT NULL,
  `securityans`    VARCHAR(255)          DEFAULT NULL,
  `status`         TINYINT(1)   NOT NULL DEFAULT 1,
  `regdate`        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updationdate`   TIMESTAMP    NULL     DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_tech_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table: tblusers  -- registered customers
-- ---------------------------------------------------------------------
CREATE TABLE `tblusers` (
  `id`           INT(11)      NOT NULL AUTO_INCREMENT,
  `fullname`     VARCHAR(100) NOT NULL,
  `email`        VARCHAR(120) NOT NULL,
  `mobile`       VARCHAR(20)  NOT NULL,
  `address`      VARCHAR(255)          DEFAULT NULL,
  `city`         VARCHAR(80)           DEFAULT NULL,
  `profilepic`   VARCHAR(80)           DEFAULT NULL,
  `password`     VARCHAR(255) NOT NULL,
  `securityans`  VARCHAR(255)          DEFAULT NULL,
  `status`       TINYINT(1)   NOT NULL DEFAULT 1,
  `regdate`      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updationdate` TIMESTAMP    NULL     DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table: tblbrands  -- air conditioner brands
-- ---------------------------------------------------------------------
CREATE TABLE `tblbrands` (
  `id`           INT(11)      NOT NULL AUTO_INCREMENT,
  `brandname`    VARCHAR(100) NOT NULL,
  `description`  VARCHAR(255)          DEFAULT NULL,
  `creationdate` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updationdate` TIMESTAMP    NULL     DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_brandname` (`brandname`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table: tblservicetype  -- categories of service offered
-- ---------------------------------------------------------------------
CREATE TABLE `tblservicetype` (
  `id`           INT(11)      NOT NULL AUTO_INCREMENT,
  `servicetype`  VARCHAR(100) NOT NULL,
  `description`  VARCHAR(255)          DEFAULT NULL,
  `creationdate` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_servicetype` (`servicetype`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table: tblrequest  -- customer service requests
-- status: 0 = New/Pending, 1 = Assigned, 2 = In Progress,
--         3 = Completed,   4 = Cancelled
-- ---------------------------------------------------------------------
CREATE TABLE `tblrequest` (
  `id`               INT(11)      NOT NULL AUTO_INCREMENT,
  `servicenumber`    VARCHAR(20)  NOT NULL,
  `userid`           INT(11)      NOT NULL,
  `brandid`          INT(11)               DEFAULT NULL,
  `servicetypeid`    INT(11)               DEFAULT NULL,
  `acmodel`          VARCHAR(100)          DEFAULT NULL,
  `contactperson`    VARCHAR(100) NOT NULL,
  `contactnumber`    VARCHAR(20)  NOT NULL,
  `servicelocation`  VARCHAR(255) NOT NULL,
  `city`             VARCHAR(80)           DEFAULT NULL,
  `problem`          TEXT         NOT NULL,
  `preferreddate`    DATE                  DEFAULT NULL,
  `preferredtime`    VARCHAR(30)           DEFAULT NULL,
  `status`           TINYINT(1)   NOT NULL DEFAULT 0,
  `adminremark`      VARCHAR(255)          DEFAULT NULL,
  `requestdate`      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updationdate`     TIMESTAMP    NULL     DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_servicenumber` (`servicenumber`),
  KEY `fk_request_user` (`userid`),
  KEY `fk_request_brand` (`brandid`),
  KEY `fk_request_servicetype` (`servicetypeid`),
  KEY `ix_request_status` (`status`),
  CONSTRAINT `fk_request_user`
    FOREIGN KEY (`userid`) REFERENCES `tblusers` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_request_brand`
    FOREIGN KEY (`brandid`) REFERENCES `tblbrands` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_request_servicetype`
    FOREIGN KEY (`servicetypeid`) REFERENCES `tblservicetype` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table: tblassignment  -- allocation of a request to a technician
-- ---------------------------------------------------------------------
CREATE TABLE `tblassignment` (
  `id`           INT(11)   NOT NULL AUTO_INCREMENT,
  `requestid`    INT(11)   NOT NULL,
  `technicianid` INT(11)   NOT NULL,
  `adminid`      INT(11)            DEFAULT NULL,
  `assignremark` VARCHAR(255)       DEFAULT NULL,
  `assigndate`   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_assignment_request` (`requestid`),
  KEY `fk_assign_tech` (`technicianid`),
  KEY `fk_assign_admin` (`adminid`),
  CONSTRAINT `fk_assign_request`
    FOREIGN KEY (`requestid`) REFERENCES `tblrequest` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_assign_tech`
    FOREIGN KEY (`technicianid`) REFERENCES `tbltechnician` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_assign_admin`
    FOREIGN KEY (`adminid`) REFERENCES `tbladmin` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table: tblservicerecord  -- record of the repair actually performed
-- ---------------------------------------------------------------------
CREATE TABLE `tblservicerecord` (
  `id`             INT(11)       NOT NULL AUTO_INCREMENT,
  `requestid`      INT(11)       NOT NULL,
  `technicianid`   INT(11)       NOT NULL,
  `workdone`       TEXT          NOT NULL,
  `partsused`      VARCHAR(255)           DEFAULT NULL,
  `servicecharge`  DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `techremark`     VARCHAR(255)           DEFAULT NULL,
  `completiondate` TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_servicerecord_request` (`requestid`),
  KEY `fk_record_tech` (`technicianid`),
  CONSTRAINT `fk_record_request`
    FOREIGN KEY (`requestid`) REFERENCES `tblrequest` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_record_tech`
    FOREIGN KEY (`technicianid`) REFERENCES `tbltechnician` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table: tblpages  -- editable content pages (About Us / Contact Us)
-- ---------------------------------------------------------------------
CREATE TABLE `tblpages` (
  `id`           INT(11)     NOT NULL AUTO_INCREMENT,
  `pagetype`     VARCHAR(30) NOT NULL,
  `pagetitle`    VARCHAR(150)         DEFAULT NULL,
  `pagedescription` TEXT              DEFAULT NULL,
  `email`        VARCHAR(120)         DEFAULT NULL,
  `mobile`       VARCHAR(60)          DEFAULT NULL,
  `address`      VARCHAR(255)         DEFAULT NULL,
  `updationdate` TIMESTAMP   NULL     DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_pagetype` (`pagetype`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table: tblenquiry  -- messages submitted through the Contact Us form
-- ---------------------------------------------------------------------
CREATE TABLE `tblenquiry` (
  `id`          INT(11)      NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(100) NOT NULL,
  `email`       VARCHAR(120) NOT NULL,
  `mobile`      VARCHAR(20)           DEFAULT NULL,
  `message`     TEXT         NOT NULL,
  `isread`      TINYINT(1)   NOT NULL DEFAULT 0,
  `postingdate` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table: tblactivitylog  -- audit trail of significant system events
-- ---------------------------------------------------------------------
CREATE TABLE `tblactivitylog` (
  `id`        INT(11)      NOT NULL AUTO_INCREMENT,
  `actorrole` VARCHAR(20)  NOT NULL,
  `actorid`   INT(11)               DEFAULT NULL,
  `action`    VARCHAR(80)  NOT NULL,
  `details`   VARCHAR(255)          DEFAULT NULL,
  `ipaddress` VARCHAR(45)           DEFAULT NULL,
  `logdate`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ix_log_role` (`actorrole`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table: tblpartners  -- partner and supplier stores displayed publicly
--
-- IMPORTANT: the rows seeded below are PLACEHOLDERS. They do not name any
-- real business. A partnership must be agreed with the store concerned
-- before its name is published on the public site. Replace these entries
-- through Administrator > Partner Stores.
-- ---------------------------------------------------------------------
CREATE TABLE `tblpartners` (
  `id`           INT(11)      NOT NULL AUTO_INCREMENT,
  `partnername`  VARCHAR(120) NOT NULL,
  `category`     VARCHAR(80)           DEFAULT NULL,
  `location`     VARCHAR(150)          DEFAULT NULL,
  `description`  VARCHAR(255)          DEFAULT NULL,
  `website`      VARCHAR(180)          DEFAULT NULL,
  `isverified`   TINYINT(1)   NOT NULL DEFAULT 0,
  `sortorder`    INT(11)      NOT NULL DEFAULT 0,
  `status`       TINYINT(1)   NOT NULL DEFAULT 1,
  `creationdate` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updationdate` TIMESTAMP    NULL     DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ix_partner_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table: tbldocuments  -- files uploaded by administrators, technicians
-- and customers (warranty cards, receipts, fault photos, service reports)
--
-- requestid  : the service request the file belongs to (NULL = general)
-- sharedrole / sharedid : for a general file, the one account it is shared
--              with ('customer' or 'technician'); NULL = uploader only,
--              or every administrator for administrator uploads
-- internal   : 1 = staff only (administrators and the assigned technician);
--              never shown to the customer
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbldocuments` (
  `id`            INT(11)      NOT NULL AUTO_INCREMENT,
  `title`         VARCHAR(150) NOT NULL,
  `category`      VARCHAR(60)  NOT NULL DEFAULT 'Other',
  `description`   VARCHAR(255)          DEFAULT NULL,
  `originalname`  VARCHAR(255) NOT NULL,
  `storedname`    VARCHAR(80)  NOT NULL,
  `mimetype`      VARCHAR(100) NOT NULL,
  `filesize`      INT(11)      NOT NULL DEFAULT 0,
  `requestid`     INT(11)               DEFAULT NULL,
  `uploaderrole`  VARCHAR(20)  NOT NULL,
  `uploaderid`    INT(11)      NOT NULL,
  `sharedrole`    VARCHAR(20)           DEFAULT NULL,
  `sharedid`      INT(11)               DEFAULT NULL,
  `internal`      TINYINT(1)   NOT NULL DEFAULT 0,
  `uploaddate`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_doc_stored` (`storedname`),
  KEY `fk_doc_request` (`requestid`),
  KEY `ix_doc_uploader` (`uploaderrole`, `uploaderid`),
  KEY `ix_doc_shared` (`sharedrole`, `sharedid`),
  CONSTRAINT `fk_doc_request`
    FOREIGN KEY (`requestid`) REFERENCES `tblrequest` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table: tblmedia  -- images and video shown on the public home page
-- kind: 'hero' = hero background slideshow, 'gallery' = photo gallery,
--       'video' = welcome video (posterstored holds its cover image)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tblmedia` (
  `id`            INT(11)      NOT NULL AUTO_INCREMENT,
  `kind`          VARCHAR(20)  NOT NULL,
  `title`         VARCHAR(150) NOT NULL,
  `caption`       VARCHAR(255)          DEFAULT NULL,
  `storedname`    VARCHAR(80)  NOT NULL,
  `posterstored`  VARCHAR(80)           DEFAULT NULL,
  `mimetype`      VARCHAR(100) NOT NULL,
  `filesize`      INT(11)      NOT NULL DEFAULT 0,
  `sortorder`     INT(11)      NOT NULL DEFAULT 0,
  `status`        TINYINT(1)   NOT NULL DEFAULT 1,
  `uploadedby`    INT(11)               DEFAULT NULL,
  `uploaddate`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ix_media_kind` (`kind`, `status`, `sortorder`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table: tblcontracts  -- completed contracts shown on the public site
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tblcontracts` (
  `id`             INT(11)      NOT NULL AUTO_INCREMENT,
  `title`          VARCHAR(150) NOT NULL,
  `client`         VARCHAR(150)          DEFAULT NULL,
  `sector`         VARCHAR(60)           DEFAULT NULL,
  `location`       VARCHAR(150)          DEFAULT NULL,
  `completiondate` DATE                  DEFAULT NULL,
  `description`    TEXT                  DEFAULT NULL,
  `sortorder`      INT(11)      NOT NULL DEFAULT 0,
  `status`         TINYINT(1)   NOT NULL DEFAULT 1,
  `creationdate`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ix_contract_status` (`status`, `sortorder`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table: tblcontractimages  -- photographs belonging to one contract
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tblcontractimages` (
  `id`          INT(11)      NOT NULL AUTO_INCREMENT,
  `contractid`  INT(11)      NOT NULL,
  `storedname`  VARCHAR(80)  NOT NULL,
  `caption`     VARCHAR(255)          DEFAULT NULL,
  `filesize`    INT(11)      NOT NULL DEFAULT 0,
  `sortorder`   INT(11)      NOT NULL DEFAULT 0,
  `uploaddate`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_cimg_contract` (`contractid`),
  CONSTRAINT `fk_cimg_contract`
    FOREIGN KEY (`contractid`) REFERENCES `tblcontracts` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table: tblsettings  -- site identity and appearance edited by the
-- administrator (logo, favicon, name, tagline, hero text, social links)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tblsettings` (
  `settingkey`   VARCHAR(60)  NOT NULL,
  `settingvalue` TEXT                  DEFAULT NULL,
  `updationdate` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`settingkey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- SEED DATA
-- Default credentials (change immediately after first login):
--   Administrator : admin@acrms.lr        / Admin@123
--   Technician    : j.kollie@acrms.lr     / Tech@123
--   Customer      : customer@example.com  / User@123
-- =====================================================================

INSERT INTO `tbladmin` (`adminname`,`username`,`email`,`mobile`,`password`,`securityans`) VALUES
('System Administrator','admin','admin@acrms.lr','+231000000000',
 '$2y$10$zW2Z5EWetoDaJ0G0nfhf0e0XvwCi6APOwepawOShG3PD8.HcssbRy',
 '$2y$10$L908IIT/o9O.pq7cme1BJOCFQFiDo1StCGwFb5leReKhr.QiXQFrS');

INSERT INTO `tblbrands` (`brandname`,`description`) VALUES
('LG','Split, window and inverter air conditioning units'),
('Samsung','Split and inverter air conditioning units'),
('Daikin','Split, cassette and ducted systems'),
('Midea','Split and window units'),
('Hisense','Split and window units'),
('Gree','Split and floor standing units'),
('TCL','Split and inverter units'),
('Carrier','Split, cassette and packaged units'),
('Panasonic','Split and inverter units'),
('Nasco','Split and window units'),
('Other','Brand not listed above');

INSERT INTO `tblservicetype` (`servicetype`,`description`) VALUES
('General Servicing','Routine cleaning, inspection and performance check'),
('Repair - Not Cooling','Diagnosis and correction of loss of cooling'),
('Repair - Not Powering On','Electrical fault diagnosis and correction'),
('Gas Refilling / Recharging','Refrigerant leak test and recharge'),
('Compressor Repair / Replacement','Compressor diagnosis, repair or replacement'),
('Installation','Installation and commissioning of a unit'),
('Uninstallation / Relocation','Removal and re-installation of a unit'),
('Water Leakage','Drainage and condensate fault correction'),
('Noise / Vibration','Fan, bearing and mounting fault correction'),
('Preventive Maintenance','Scheduled preventive maintenance visit');

INSERT INTO `tblpages` (`pagetype`,`pagetitle`,`pagedescription`,`email`,`mobile`,`address`) VALUES
('aboutus','About Us',
 'Two Brothers Refrigeration Repairing Center is a Liberian enterprise engaged in the repair and maintenance of air conditioning and refrigeration equipment for residential, commercial and institutional customers. The centre provides general servicing, fault diagnosis and repair, refrigerant recharging, installation and preventive maintenance, carried out by experienced technicians.\n\nThis Air Conditioner Repair and Maintenance Management System allows customers to submit service requests online, follow the progress of each request, and review the history of services rendered, while enabling management to assign work to technicians, monitor service delivery and produce accurate operational reports.\n\n[The organisational details presented on this page should be reviewed and confirmed by the management of Two Brothers Refrigeration Repairing Center before public deployment.]',
 'info@twobrothersrefrigeration.lr','+231 000 000 000','Monrovia, Liberia'),
('contactus','Contact Us',
 'Please use the form below to send an enquiry to Two Brothers Refrigeration Repairing Center. Registered customers who wish to request a repair or maintenance service should log in and submit a service request so that the request can be tracked.\n\n[Contact details shown here are placeholders and must be replaced with the organisation''s verified contact information.]',
 'info@twobrothersrefrigeration.lr','+231 000 000 000','Monrovia, Liberia');

INSERT INTO `tbltechnician` (`techname`,`email`,`mobile`,`specialization`,`address`,`password`,`securityans`,`status`) VALUES
('James Kollie','j.kollie@acrms.lr','+231000000001','Split and inverter units; compressor repair','Monrovia, Liberia',
 '$2y$10$7T9Jo8MhoWjVf1gBaeowIe1X3gelrJBfKcekuaRI370H9yye9.mme',
 '$2y$10$L908IIT/o9O.pq7cme1BJOCFQFiDo1StCGwFb5leReKhr.QiXQFrS',1),
('Moses Gbah','m.gbah@acrms.lr','+231000000002','Electrical fault diagnosis; installation','Paynesville, Liberia',
 '$2y$10$7T9Jo8MhoWjVf1gBaeowIe1X3gelrJBfKcekuaRI370H9yye9.mme',
 '$2y$10$L908IIT/o9O.pq7cme1BJOCFQFiDo1StCGwFb5leReKhr.QiXQFrS',1),
('Sarah Toe','s.toe@acrms.lr','+231000000003','Refrigerant handling; preventive maintenance','Monrovia, Liberia',
 '$2y$10$7T9Jo8MhoWjVf1gBaeowIe1X3gelrJBfKcekuaRI370H9yye9.mme',
 '$2y$10$L908IIT/o9O.pq7cme1BJOCFQFiDo1StCGwFb5leReKhr.QiXQFrS',1);

-- Placeholder partner entries. `isverified` = 0 marks an entry as NOT yet
-- confirmed with the store; unverified entries are labelled as such on the
-- public site so that no unagreed partnership is ever asserted.
INSERT INTO `tblpartners` (`partnername`,`category`,`location`,`description`,`isverified`,`sortorder`) VALUES
('[Partner store name — to be confirmed]','Air conditioner retailer','Monrovia, Liberia',
 'Placeholder entry. Replace with a store that has agreed to partner with the centre.',0,1),
('[Partner store name — to be confirmed]','Refrigeration spare parts','Monrovia, Liberia',
 'Placeholder entry. Replace with a supplier that has agreed to partner with the centre.',0,2),
('[Partner store name — to be confirmed]','Electrical components','Paynesville, Liberia',
 'Placeholder entry. Replace with a supplier that has agreed to partner with the centre.',0,3),
('[Partner store name — to be confirmed]','Refrigerant and consumables','Monrovia, Liberia',
 'Placeholder entry. Replace with a supplier that has agreed to partner with the centre.',0,4);

INSERT INTO `tblusers` (`fullname`,`email`,`mobile`,`address`,`city`,`password`,`securityans`) VALUES
('Demonstration Customer','customer@example.com','+231000000010','Sinkor, 12th Street','Monrovia',
 '$2y$10$RJfV28JPbBftCW6XGQOtkuDL70yENbh15GgeGqYTsxBOSRsdPX3kO',
 '$2y$10$L908IIT/o9O.pq7cme1BJOCFQFiDo1StCGwFb5leReKhr.QiXQFrS');

-- End of schema
