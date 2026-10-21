-- =====================================================================
-- ACRMS sample TEST data (optional)
--
-- Fictitious customers and service requests used for system testing and
-- for the screenshots in Chapter Five of the project report. Load it only
-- into a test or demonstration database, never into live data.
-- Every sample customer signs in with the password User@123.
-- =====================================================================
USE `acrms`;

INSERT INTO `tblusers` (`fullname`,`email`,`mobile`,`address`,`city`,`password`,`securityans`) VALUES
('Test Customer A','test.a@example.com','+231770000101','Congo Town, Tubman Boulevard','Monrovia',
 '$2y$10$RJfV28JPbBftCW6XGQOtkuDL70yENbh15GgeGqYTsxBOSRsdPX3kO','$2y$10$L908IIT/o9O.pq7cme1BJOCFQFiDo1StCGwFb5leReKhr.QiXQFrS'),
('Test Customer B','test.b@example.com','+231770000102','Red Light Market area','Paynesville',
 '$2y$10$RJfV28JPbBftCW6XGQOtkuDL70yENbh15GgeGqYTsxBOSRsdPX3kO','$2y$10$L908IIT/o9O.pq7cme1BJOCFQFiDo1StCGwFb5leReKhr.QiXQFrS'),
('Test Clinic C','test.c@example.com','+231770000103','Old Road, Sinkor','Monrovia',
 '$2y$10$RJfV28JPbBftCW6XGQOtkuDL70yENbh15GgeGqYTsxBOSRsdPX3kO','$2y$10$L908IIT/o9O.pq7cme1BJOCFQFiDo1StCGwFb5leReKhr.QiXQFrS');

SET @c0 = (SELECT id FROM tblusers WHERE email = 'customer@example.com');
SET @ca = (SELECT id FROM tblusers WHERE email = 'test.a@example.com');
SET @cb = (SELECT id FROM tblusers WHERE email = 'test.b@example.com');
SET @cc = (SELECT id FROM tblusers WHERE email = 'test.c@example.com');
SET @t1 = (SELECT id FROM tbltechnician WHERE email = 'j.kollie@acrms.lr');
SET @t2 = (SELECT id FROM tbltechnician WHERE email = 'm.gbah@acrms.lr');
SET @t3 = (SELECT id FROM tbltechnician WHERE email = 's.toe@acrms.lr');
SET @ad = (SELECT id FROM tbladmin LIMIT 1);

INSERT INTO `tblrequest` (`servicenumber`,`userid`,`brandid`,`servicetypeid`,`acmodel`,`contactperson`,`contactnumber`,`servicelocation`,`city`,`problem`,`preferreddate`,`preferredtime`,`status`,`adminremark`,`requestdate`) VALUES
('TB-2026-100101',@c0,(SELECT id FROM tblbrands WHERE brandname='LG'),(SELECT id FROM tblservicetype WHERE servicetype='Repair - Not Cooling'),'1.5 HP split inverter','Demonstration Customer','+231000000010','Sinkor, 12th Street','Monrovia','The unit runs but blows warm air since last week. Outdoor fan is spinning.',DATE_ADD(CURDATE(), INTERVAL 2 DAY),'Morning (08:00 – 12:00)',0,NULL,DATE_SUB(NOW(), INTERVAL 3 HOUR)),
('TB-2026-100102',@ca,(SELECT id FROM tblbrands WHERE brandname='Samsung'),(SELECT id FROM tblservicetype WHERE servicetype='General Servicing'),'Window unit 1 HP','Test Customer A','+231770000101','Congo Town, Tubman Boulevard','Monrovia','Routine cleaning and inspection for two window units in the office.',DATE_ADD(CURDATE(), INTERVAL 1 DAY),'Afternoon (12:00 – 16:00)',0,NULL,DATE_SUB(NOW(), INTERVAL 1 DAY)),
('TB-2026-100103',@cb,(SELECT id FROM tblbrands WHERE brandname='Midea'),(SELECT id FROM tblservicetype WHERE servicetype='Water Leakage'),'Split 1 HP','Test Customer B','+231770000102','Red Light Market area','Paynesville','Water drips from the indoor unit onto the wall whenever it runs for more than an hour.',CURDATE(),'Morning (08:00 – 12:00)',1,'Technician will call before arrival.',DATE_SUB(NOW(), INTERVAL 2 DAY)),
('TB-2026-100104',@cc,(SELECT id FROM tblbrands WHERE brandname='Daikin'),(SELECT id FROM tblservicetype WHERE servicetype='Gas Refilling / Recharging'),'Cassette 3 HP','Clinic Manager','+231770000103','Old Road, Sinkor','Monrovia','Pharmacy room cassette unit is cooling weakly. Medicines must stay below 25 degrees.',CURDATE(),'Any time',2,'Priority: medicine storage.',DATE_SUB(NOW(), INTERVAL 4 DAY)),
('TB-2026-100105',@c0,(SELECT id FROM tblbrands WHERE brandname='Gree'),(SELECT id FROM tblservicetype WHERE servicetype='Preventive Maintenance'),'Split 2 HP','Demonstration Customer','+231000000010','Sinkor, 12th Street','Monrovia','Quarterly preventive maintenance for the living room unit.',DATE_SUB(CURDATE(), INTERVAL 9 DAY),'Morning (08:00 – 12:00)',3,NULL,DATE_SUB(NOW(), INTERVAL 12 DAY)),
('TB-2026-100106',@ca,(SELECT id FROM tblbrands WHERE brandname='Hisense'),(SELECT id FROM tblservicetype WHERE servicetype='Repair - Not Powering On'),'Split 1.5 HP','Test Customer A','+231770000101','Congo Town, Tubman Boulevard','Monrovia','Unit does not power on after a power surge. Breaker is on.',DATE_SUB(CURDATE(), INTERVAL 6 DAY),'Afternoon (12:00 – 16:00)',3,NULL,DATE_SUB(NOW(), INTERVAL 8 DAY)),
('TB-2026-100107',@cc,(SELECT id FROM tblbrands WHERE brandname='Carrier'),(SELECT id FROM tblservicetype WHERE servicetype='Installation'),'Split 2 HP (new)','Clinic Manager','+231770000103','Old Road, Sinkor','Monrovia','Install a new split unit in the consultation room.',DATE_SUB(CURDATE(), INTERVAL 15 DAY),'Morning (08:00 – 12:00)',3,NULL,DATE_SUB(NOW(), INTERVAL 18 DAY)),
('TB-2026-100108',@cb,(SELECT id FROM tblbrands WHERE brandname='TCL'),(SELECT id FROM tblservicetype WHERE servicetype='Noise / Vibration'),'Window 1 HP','Test Customer B','+231770000102','Red Light Market area','Paynesville','Loud rattling noise from the unit at night.',DATE_SUB(CURDATE(), INTERVAL 3 DAY),'Evening (16:00 – 19:00)',4,'Cancelled by the customer.',DATE_SUB(NOW(), INTERVAL 5 DAY));

INSERT INTO `tblassignment` (`requestid`,`technicianid`,`adminid`,`assignremark`,`assigndate`) VALUES
((SELECT id FROM tblrequest WHERE servicenumber='TB-2026-100103'),@t1,@ad,'Check the drain pipe slope and clean the condensate tray.',DATE_SUB(NOW(), INTERVAL 1 DAY)),
((SELECT id FROM tblrequest WHERE servicenumber='TB-2026-100104'),@t3,@ad,'Leak test first; carry R410A.',DATE_SUB(NOW(), INTERVAL 3 DAY)),
((SELECT id FROM tblrequest WHERE servicenumber='TB-2026-100105'),@t3,@ad,'Standard preventive maintenance checklist.',DATE_SUB(NOW(), INTERVAL 11 DAY)),
((SELECT id FROM tblrequest WHERE servicenumber='TB-2026-100106'),@t2,@ad,'Check the PCB and capacitor.',DATE_SUB(NOW(), INTERVAL 7 DAY)),
((SELECT id FROM tblrequest WHERE servicenumber='TB-2026-100107'),@t2,@ad,'Bring a bracket set and 5 m of copper pipe.',DATE_SUB(NOW(), INTERVAL 17 DAY));

INSERT INTO `tblservicerecord` (`requestid`,`technicianid`,`workdone`,`partsused`,`servicecharge`,`techremark`,`completiondate`) VALUES
((SELECT id FROM tblrequest WHERE servicenumber='TB-2026-100104'),@t3,'Leak traced to the flare nut on the liquid line; nut re-flared. Vacuum test in progress.','Flare nut (quarter inch)',0.00,NULL,NOW()),
((SELECT id FROM tblrequest WHERE servicenumber='TB-2026-100105'),@t3,'Cleaned filters, coils and drain; checked gas pressure and electrical connections. Unit performing normally.','Coil cleaner',2500.00,'Next preventive maintenance due in three months.',DATE_SUB(NOW(), INTERVAL 9 DAY)),
((SELECT id FROM tblrequest WHERE servicenumber='TB-2026-100106'),@t2,'Replaced the blown fuse and the surge-damaged run capacitor on the PCB. Tested for 30 minutes.','Run capacitor 35uF, fuse',4800.00,'Recommend a voltage stabiliser for this unit.',DATE_SUB(NOW(), INTERVAL 6 DAY)),
((SELECT id FROM tblrequest WHERE servicenumber='TB-2026-100107'),@t2,'Installed and commissioned a new 2 HP split unit; vacuumed lines and checked pressures.','Bracket set, 5 m copper pipe, insulation',9500.00,'Clean filters monthly.',DATE_SUB(NOW(), INTERVAL 15 DAY));
