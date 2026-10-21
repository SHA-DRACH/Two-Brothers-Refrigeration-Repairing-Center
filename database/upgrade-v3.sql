-- =====================================================================
-- ACRMS upgrade v3: past contracts showcase
--
-- Run once against an existing `acrms` database. New installations get
-- these tables from acrms.sql. Safe to run more than once.
-- =====================================================================

USE `acrms`;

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
