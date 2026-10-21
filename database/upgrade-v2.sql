-- =====================================================================
-- ACRMS upgrade v2: document uploads and home-page media
--
-- Run once against an existing `acrms` database (phpMyAdmin > Import, or
-- the installer). New installations get these tables from acrms.sql.
-- Safe to run more than once.
-- =====================================================================

USE `acrms`;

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
