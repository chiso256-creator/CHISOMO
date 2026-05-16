-- ============================================================
-- OCRS Sample Data
-- Run this AFTER database.sql has been imported
-- ============================================================

USE ocrs_db;

-- ============================================================
-- SAMPLE USERS (passwords all = User@1234)
-- bcrypt hash for "User@1234"
-- ============================================================
INSERT INTO users (full_name, email, phone, password, role, status, created_at) VALUES
('James Banda',       'james.banda@gmail.com',    '+265991001001', '$2y$12$KIXcAHVQkCUFg6NXiqVdwuJ0OIIG5LR5wHCZ3Tz9yvHk.OZNJCc3a', 'user',  'active',   '2024-01-10 08:15:00'),
('Grace Phiri',       'grace.phiri@yahoo.com',    '+265888002002', '$2y$12$KIXcAHVQkCUFg6NXiqVdwuJ0OIIG5LR5wHCZ3Tz9yvHk.OZNJCc3a', 'user',  'active',   '2024-01-22 10:30:00'),
('Chisomo Mwale',     'chisomo.mwale@hotmail.com','+265777003003', '$2y$12$KIXcAHVQkCUFg6NXiqVdwuJ0OIIG5LR5wHCZ3Tz9yvHk.OZNJCc3a', 'user',  'active',   '2024-02-03 14:45:00'),
('Takondwa Chirwa',   'takondwa.c@gmail.com',     '+265991004004', '$2y$12$KIXcAHVQkCUFg6NXiqVdwuJ0OIIG5LR5wHCZ3Tz9yvHk.OZNJCc3a', 'user',  'active',   '2024-02-18 09:00:00'),
('Mercy Tembo',       'mercy.tembo@gmail.com',    '+265888005005', '$2y$12$KIXcAHVQkCUFg6NXiqVdwuJ0OIIG5LR5wHCZ3Tz9yvHk.OZNJCc3a', 'user',  'active',   '2024-03-05 11:20:00'),
('Patrick Gondwe',    'p.gondwe@outlook.com',     '+265777006006', '$2y$12$KIXcAHVQkCUFg6NXiqVdwuJ0OIIG5LR5wHCZ3Tz9yvHk.OZNJCc3a', 'user',  'active',   '2024-03-19 16:10:00'),
('Alinafe Nyirenda',  'alinafe.n@gmail.com',      '+265991007007', '$2y$12$KIXcAHVQkCUFg6NXiqVdwuJ0OIIG5LR5wHCZ3Tz9yvHk.OZNJCc3a', 'user',  'active',   '2024-04-02 13:55:00'),
('Dalitso Kamanga',   'dalitso.k@yahoo.com',      '+265888008008', '$2y$12$KIXcAHVQkCUFg6NXiqVdwuJ0OIIG5LR5wHCZ3Tz9yvHk.OZNJCc3a', 'user',  'inactive', '2024-04-14 08:30:00'),
('Tawonga Mbewe',     'tawonga.mbewe@gmail.com',  '+265777009009', '$2y$12$KIXcAHVQkCUFg6NXiqVdwuJ0OIIG5LR5wHCZ3Tz9yvHk.OZNJCc3a', 'user',  'active',   '2024-05-01 10:00:00'),
('Kondwani Lungu',    'kondwani.l@gmail.com',      '+265991010010', '$2y$12$KIXcAHVQkCUFg6NXiqVdwuJ0OIIG5LR5wHCZ3Tz9yvHk.OZNJCc3a', 'user',  'active',   '2024-05-20 15:25:00'),
('Officer Mkandawire','officer.mk@ocrs.gov',      '+265999000002', '$2y$12$KIXcAHVQkCUFg6NXiqVdwuJ0OIIG5LR5wHCZ3Tz9yvHk.OZNJCc3a', 'admin', 'active',   '2024-01-05 07:00:00'),
('Supervisor Chikaonda','super.chikaonda@ocrs.gov','+265999000003','$2y$12$KIXcAHVQkCUFg6NXiqVdwuJ0OIIG5LR5wHCZ3Tz9yvHk.OZNJCc3a', 'admin', 'active',   '2024-01-05 07:00:00');

-- ============================================================
-- SAMPLE REPORTS (realistic cybercrime scenarios)
-- ============================================================
INSERT INTO reports (report_number, user_id, full_name, email, phone, crime_type, incident_date, incident_time, location, description, suspect_info, status, priority, assigned_to, admin_notes, created_at, updated_at) VALUES

-- Resolved cases
('OCRS-2024-00001', 2, 'Grace Phiri', 'grace.phiri@yahoo.com', '+265888002002',
 'Phishing', '2024-01-20', '14:30:00', 'Email / Fake FNB Bank Website',
 'I received an email claiming to be from FNB Bank asking me to verify my account details. The email contained a link to a website that looked exactly like the real FNB website. I entered my login credentials and later discovered MK 85,000 had been withdrawn from my account. I have screenshots of the email and the fake website.',
 'Email address: security-alert@fnb-malawi-verify.com. The website URL was https://fnb-malawi-secure.com (not the real FNB site).',
 'resolved', 'high', 12,
 'Investigation confirmed phishing attack. The fraudulent domain was reported to the registrar and taken down. Victim was advised to contact FNB fraud department. Case closed after bank confirmed refund was processed.',
 '2024-01-21 09:10:00', '2024-02-15 14:30:00'),

('OCRS-2024-00002', 3, 'Chisomo Mwale', 'chisomo.mwale@hotmail.com', '+265777003003',
 'Online Fraud', '2024-02-01', '10:00:00', 'Facebook Marketplace',
 'I found a seller on Facebook Marketplace advertising a second-hand laptop for MK 150,000. I sent MK 75,000 as a deposit via mobile money to the number provided. After payment the seller stopped responding and deleted their Facebook profile. The laptop was never delivered.',
 'Facebook profile: "Cheap Electronics Malawi" (now deleted). Mobile money number used: +265 99X XXX XXX. The profile picture appeared to be stolen from another account.',
 'resolved', 'medium', 11,
 'Mobile money transaction traced. Suspect account identified and frozen in cooperation with Airtel Money. Report forwarded to financial crimes unit. Victim partially refunded through mobile money dispute process.',
 '2024-02-02 08:45:00', '2024-03-10 11:00:00'),

-- Investigating cases
('OCRS-2024-00003', 4, 'Takondwa Chirwa', 'takondwa.c@gmail.com', '+265991004004',
 'Identity Theft', '2024-02-15', '00:00:00', 'Unknown - Discovered via credit check',
 'I discovered that someone has been using my personal information including my NRC number and date of birth to apply for loans from multiple microfinance companies. I have received demand letters for loans I never took. I believe my personal data was leaked from a government database or a hospital I visited. Total fraudulent loans discovered so far: MK 450,000.',
 'Loan applications were submitted from an IP address traced to Blantyre. The signature on the loan documents does not match mine. I have attached copies of the demand letters.',
 'investigating', 'critical', 12,
 'Digital forensics team has retrieved loan application metadata. Working with microfinance institutions to compile full list of fraudulent accounts. NRC verification requested from immigration department.',
 '2024-02-16 10:30:00', '2024-04-01 09:15:00'),

('OCRS-2024-00004', 5, 'Mercy Tembo', 'mercy.tembo@gmail.com', '+265888005005',
 'Cyberbullying', '2024-03-01', '20:15:00', 'WhatsApp Group / Instagram',
 'My 15-year-old daughter has been the target of severe cyberbullying by a group of classmates. They created a WhatsApp group to share embarrassing photos of her without consent and have been sending threatening messages. The harassment has escalated to Instagram where fake accounts have been created impersonating her. My daughter is experiencing significant psychological distress and has refused to go to school.',
 'WhatsApp group name: "Against Mercy Junior". Instagram fake accounts: @mercy_tembo_fake1, @mercy_tembo_real2. Several suspects are known classmates at Lilongwe Girls Secondary School.',
 'investigating', 'high', 11,
 'Contacted school administration. Working with Meta to obtain account information for fake profiles. Counseling services referred. Case being treated as priority due to minor victim.',
 '2024-03-02 07:20:00', '2024-04-05 13:00:00'),

('OCRS-2024-00005', 6, 'Patrick Gondwe', 'p.gondwe@outlook.com', '+265777006006',
 'Hacking', '2024-03-10', '02:30:00', 'Business Email / Company Server',
 'My small business email account and company website were hacked overnight. The attacker changed all passwords, sent fraudulent invoices to our clients from our email address, and defaced our website with offensive content. We lost approximately MK 200,000 in fraudulent invoice payments before clients alerted us. We have server access logs showing the intrusion.',
 'Server logs show intrusion from IP address 197.XXX.XXX.XXX. The attacker used a brute-force attack on our cPanel login. A ransom note was left in the website files demanding 0.05 Bitcoin for restoration of access.',
 'investigating', 'critical', 12,
 'Server logs secured and under forensic analysis. ISP contacted to trace IP address. Bitcoin wallet address flagged with international cybercrime database. Clients notified to reverse fraudulent payments.',
 '2024-03-11 06:00:00', '2024-04-10 16:45:00'),

-- Under Review cases
('OCRS-2024-00006', 7, 'Alinafe Nyirenda', 'alinafe.n@gmail.com', '+265991007007',
 'Ransomware', '2024-04-01', '08:00:00', 'Office Computer Network',
 'Upon arriving at work, all computers at our NGO office displayed a ransom message stating our files had been encrypted. We cannot access any of our project data, donor reports, or financial records. The message demands payment of $500 USD in Bitcoin within 72 hours or all files will be permanently deleted. We have approximately 3 years of critical project data at risk.',
 'Ransom note reads: "Your files have been encrypted by RansomX v2.1. Pay 0.015 BTC to wallet: 1A2B3C... within 72 hours." The infection appears to have entered through a phishing email attachment opened by a staff member.',
 'under_review', 'critical', NULL,
 'Report received and escalated to cybersecurity unit. Advised organization not to pay ransom. Forensic response team being deployed.',
 '2024-04-01 09:30:00', '2024-04-02 10:00:00'),

('OCRS-2024-00007', 9, 'Tawonga Mbewe', 'tawonga.mbewe@gmail.com', '+265777009009',
 'Online Fraud', '2024-04-10', '16:45:00', 'Telegram / Mobile Money',
 'I was approached on Telegram by someone claiming to be a recruiter for a well-known company offering remote work. They asked me to pay a registration fee of MK 25,000 to secure the job position and receive my work equipment. After I paid, they sent me a fake employment letter and asked for another MK 50,000 for "work permit processing". I paid again. Then they disappeared.',
 'Telegram username: @RemoteJobsMalawi2024. Mobile money numbers used: +265 88X XXX XXX and +265 99X XXX XXX. The fake company website used was: www.global-remote-jobs-mw.com',
 'under_review', 'medium', NULL, NULL,
 '2024-04-11 11:15:00', '2024-04-11 11:15:00'),

('OCRS-2024-00008', 10, 'Kondwani Lungu', 'kondwani.l@gmail.com', '+265991010010',
 'Data Breach', '2024-05-01', '00:00:00', 'Online Shopping Platform',
 'I received an email notification that my personal data including name, address, phone number, and partial credit card details may have been exposed in a data breach of an online shopping platform I use. Shortly after, I started receiving targeted phishing calls and SMS messages using my correct personal details. I am concerned my financial information may be used for fraud.',
 'The phishing calls come from different numbers each time. One caller mentioned my exact home address which I had only provided to the shopping platform. I have records of all suspicious calls and messages.',
 'under_review', 'high', NULL, NULL,
 '2024-05-02 08:00:00', '2024-05-02 08:00:00'),

-- Pending cases
('OCRS-2024-00009', 2, 'Grace Phiri', 'grace.phiri@yahoo.com', '+265888002002',
 'Cyberstalking', '2024-05-10', '19:00:00', 'Multiple Social Media Platforms',
 'An unknown individual has been tracking my online activity and sending me threatening messages across multiple platforms including Facebook, Instagram, and Gmail. They know my daily routine, where I work, and have threatened to harm me. I have blocked them on each platform but they create new accounts. I am in fear for my safety. I have screenshots of all messages.',
 'The messages all have a similar writing style suggesting the same person. One message mentioned my workplace by name and described what I was wearing that day. I believe the person may know me personally.',
 'pending', 'high', NULL, NULL,
 '2024-05-11 07:45:00', '2024-05-11 07:45:00'),

('OCRS-2024-00010', 3, 'Chisomo Mwale', 'chisomo.mwale@hotmail.com', '+265777003003',
 'Phishing', '2024-05-12', '11:30:00', 'SMS / Fake Airtel Website',
 'I received an SMS claiming I had won a prize from Airtel Malawi and needed to click a link to claim it. The link took me to a page that looked like the official Airtel website asking for my mobile money PIN and personal details. I entered my information before realising it was fake. I immediately changed my PIN but I am not sure if my details have been compromised.',
 'The SMS came from number +265 1 XXXXXX. The fake website URL was: http://airtel-mw-reward.com/claim',
 'pending', 'medium', NULL, NULL,
 '2024-05-12 14:00:00', '2024-05-12 14:00:00'),

('OCRS-2024-00011', 5, 'Mercy Tembo', 'mercy.tembo@gmail.com', '+265888005005',
 'Online Fraud', '2024-05-14', '09:00:00', 'Facebook / Mobile Money',
 'Someone created a Facebook account using my photos and name and is using it to scam my friends and family by asking them for mobile money loans, pretending to be me. Several people have already sent money. My cousin sent MK 30,000 and my work colleague sent MK 20,000 before I became aware. The fake account has also been posting inappropriate content under my name.',
 'Fake Facebook profile URL: facebook.com/mercy.tembo.fake (reported to Facebook). The mobile money number used is different from mine: +265 88X XXX XXX.',
 'pending', 'high', NULL, NULL,
 '2024-05-14 10:30:00', '2024-05-14 10:30:00'),

('OCRS-2024-00012', 6, 'Patrick Gondwe', 'p.gondwe@outlook.com', '+265777006006',
 'Hacking', '2024-05-15', '03:00:00', 'Personal Gmail Account',
 'My Gmail account was hacked and the attacker sent emails to all my contacts with malicious links. The attacker also changed my recovery phone number and backup email making it difficult to recover the account. I have lost access to years of important business correspondence and documents stored in Google Drive.',
 'Recovery shows last login from IP address in Nigeria. Google support has been contacted but the process is slow. I have a list of contacts who received the malicious emails.',
 'pending', 'medium', NULL, NULL,
 '2024-05-15 08:20:00', '2024-05-15 08:20:00'),

('OCRS-2024-00013', 7, 'Alinafe Nyirenda', 'alinafe.n@gmail.com', '+265991007007',
 'Identity Theft', '2024-05-16', '00:00:00', 'Mobile Network / SIM Swap',
 'I believe I am a victim of a SIM swap fraud. My phone suddenly lost network signal yesterday afternoon. When I visited the Airtel office, I was told a new SIM had been issued for my number at a different branch. The fraudster used my number to receive OTP codes and accessed my mobile banking, stealing MK 120,000. I have filed a complaint with Airtel but also want to report this as cybercrime.',
 'The SIM swap was performed at Airtel Zomba branch. I was not present. My NRC was apparently presented but I still have my NRC with me, suggesting a fake ID was used.',
 'pending', 'critical', NULL, NULL,
 '2024-05-16 09:00:00', '2024-05-16 09:00:00'),

('OCRS-2024-00014', 9, 'Tawonga Mbewe', 'tawonga.mbewe@gmail.com', '+265777009009',
 'Cyberbullying', '2024-05-17', '21:00:00', 'TikTok / WhatsApp',
 'Someone is posting edited videos of me on TikTok making it appear I am saying offensive things I never said. The videos have gone viral locally and are damaging my reputation. They are also being shared in WhatsApp groups. I have received hundreds of hateful messages from people who believe the videos are real. I do not know who created the videos.',
 'TikTok accounts posting the videos: @malawi_tea_spiller, @mw_drama2024. The videos appear to use deepfake technology to superimpose my face. I have saved copies of the videos as evidence.',
 'pending', 'high', NULL, NULL,
 '2024-05-17 22:15:00', '2024-05-17 22:15:00'),

('OCRS-2024-00015', 10, 'Kondwani Lungu', 'kondwani.l@gmail.com', '+265991010010',
 'Other', '2024-05-18', '13:00:00', 'Email / Unknown',
 'I have been receiving threatening emails demanding I pay MK 500,000 or they will release embarrassing private information about me to my employer and family. The emails claim they have been monitoring my online activity through malware on my computer. I do not know if this is a real threat or a bluff but I am very distressed. I have not paid anything.',
 'The emails are sent from disposable email addresses that change each time. The sender mentions specific websites I have visited which makes me believe my computer may actually be compromised. Subject lines include "Your secret is safe with me - for now".',
 'pending', 'high', NULL, NULL,
 '2024-05-18 14:30:00', '2024-05-18 14:30:00');

-- ============================================================
-- ACTIVITY LOG (login & report filing history)
-- ============================================================
INSERT INTO activity_log (user_id, action, details, ip_address, created_at) VALUES
(1,  'User logged in',  NULL,                   '127.0.0.1',       '2024-01-05 07:05:00'),
(2,  'User logged in',  NULL,                   '196.13.2.100',    '2024-01-21 09:05:00'),
(2,  'Filed report',    'OCRS-2024-00001',       '196.13.2.100',    '2024-01-21 09:10:00'),
(3,  'User logged in',  NULL,                   '41.70.4.55',      '2024-02-02 08:40:00'),
(3,  'Filed report',    'OCRS-2024-00002',       '41.70.4.55',      '2024-02-02 08:45:00'),
(4,  'User logged in',  NULL,                   '196.45.20.11',    '2024-02-16 10:25:00'),
(4,  'Filed report',    'OCRS-2024-00003',       '196.45.20.11',    '2024-02-16 10:30:00'),
(5,  'User logged in',  NULL,                   '41.70.8.220',     '2024-03-02 07:15:00'),
(5,  'Filed report',    'OCRS-2024-00004',       '41.70.8.220',     '2024-03-02 07:20:00'),
(6,  'User logged in',  NULL,                   '197.184.0.32',    '2024-03-11 05:55:00'),
(6,  'Filed report',    'OCRS-2024-00005',       '197.184.0.32',    '2024-03-11 06:00:00'),
(7,  'User logged in',  NULL,                   '196.13.5.88',     '2024-04-01 09:25:00'),
(7,  'Filed report',    'OCRS-2024-00006',       '196.13.5.88',     '2024-04-01 09:30:00'),
(9,  'User logged in',  NULL,                   '41.70.12.4',      '2024-04-11 11:10:00'),
(9,  'Filed report',    'OCRS-2024-00007',       '41.70.12.4',      '2024-04-11 11:15:00'),
(10, 'User logged in',  NULL,                   '196.45.30.77',    '2024-05-02 07:55:00'),
(10, 'Filed report',    'OCRS-2024-00008',       '196.45.30.77',    '2024-05-02 08:00:00'),
(2,  'Filed report',    'OCRS-2024-00009',       '196.13.2.100',    '2024-05-11 07:45:00'),
(3,  'Filed report',    'OCRS-2024-00010',       '41.70.4.55',      '2024-05-12 14:00:00'),
(5,  'Filed report',    'OCRS-2024-00011',       '41.70.8.220',     '2024-05-14 10:30:00'),
(6,  'Filed report',    'OCRS-2024-00012',       '197.184.0.32',    '2024-05-15 08:20:00'),
(7,  'Filed report',    'OCRS-2024-00013',       '196.13.5.88',     '2024-05-16 09:00:00'),
(9,  'Filed report',    'OCRS-2024-00014',       '41.70.12.4',      '2024-05-17 22:15:00'),
(10, 'Filed report',    'OCRS-2024-00015',       '196.45.30.77',    '2024-05-18 14:30:00'),
(12, 'User logged in',  NULL,                   '127.0.0.1',       '2024-05-01 08:00:00'),
(11, 'User logged in',  NULL,                   '127.0.0.1',       '2024-05-01 08:05:00');

-- ============================================================
-- NOTIFICATIONS
-- ============================================================
INSERT INTO notifications (user_id, message, is_read, created_at) VALUES
(2, 'Your report OCRS-2024-00001 has been resolved. Please check the investigator notes for details.', 1, '2024-02-15 14:35:00'),
(3, 'Your report OCRS-2024-00002 status has been updated to Resolved.', 1, '2024-03-10 11:05:00'),
(4, 'Your report OCRS-2024-00003 is now under active investigation. An officer has been assigned.', 0, '2024-04-01 09:20:00'),
(5, 'Your report OCRS-2024-00004 has been assigned to an investigating officer.', 0, '2024-04-05 13:05:00'),
(6, 'Your report OCRS-2024-00005 is being actively investigated. Digital forensics are in progress.', 0, '2024-04-10 16:50:00'),
(7, 'Your report OCRS-2024-00006 has been received and is under review. Do NOT pay the ransom.', 0, '2024-04-02 10:05:00'),
(9, 'Your report OCRS-2024-00007 has been received and is under review by our team.', 0, '2024-04-11 11:20:00'),
(10,'Your report OCRS-2024-00008 is under review. We may contact you for more details.', 0, '2024-05-02 08:10:00'),
(2, 'Your report OCRS-2024-00009 has been received. A case officer will be assigned shortly.', 0, '2024-05-11 08:00:00'),
(5, 'Your report OCRS-2024-00011 has been received and is pending review.', 0, '2024-05-14 10:45:00'),
(7, 'Your report OCRS-2024-00013 has been flagged as CRITICAL priority due to financial loss.', 0, '2024-05-16 09:15:00'),
(10,'Your report OCRS-2024-00015 has been received. Our team will assess and contact you.', 0, '2024-05-18 14:45:00');

-- ============================================================
-- SUMMARY (for reference)
-- ============================================================
-- Total Users:    12 (1 default admin + 2 officer admins + 10 regular users, 1 inactive)
-- Total Reports:  15
--   Pending:       7  (OCRS-2024-00009 to 00015)
--   Under Review:  3  (OCRS-2024-00006, 00007, 00008)
--   Investigating: 3  (OCRS-2024-00003, 00004, 00005)
--   Resolved:      2  (OCRS-2024-00001, 00002)
-- Crime Types:    Phishing x3, Online Fraud x3, Hacking x2, Identity Theft x2,
--                 Cyberbullying x2, Ransomware x1, Data Breach x1, Cyberstalking x1, Other x1
-- Priorities:     Critical x3, High x7, Medium x4, Low x0
-- ============================================================
