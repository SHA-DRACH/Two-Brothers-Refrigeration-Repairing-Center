-- =====================================================================
-- ACRMS upgrade v4: administrator profile picture
-- Run once against an existing `acrms` database. Safe to run again.
-- =====================================================================
USE `acrms`;

ALTER TABLE `tbladmin`
  ADD COLUMN IF NOT EXISTS `profilepic` VARCHAR(80) DEFAULT NULL AFTER `mobile`;
