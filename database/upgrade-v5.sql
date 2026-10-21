-- =====================================================================
-- ACRMS upgrade v5: profile pictures for every role, and site settings
-- Run once against an existing `acrms` database. Safe to run again.
-- =====================================================================
USE `acrms`;

ALTER TABLE `tbltechnician`
  ADD COLUMN IF NOT EXISTS `profilepic` VARCHAR(80) DEFAULT NULL AFTER `address`;
ALTER TABLE `tblusers`
  ADD COLUMN IF NOT EXISTS `profilepic` VARCHAR(80) DEFAULT NULL AFTER `city`;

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
