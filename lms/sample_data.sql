-- ============================================================
-- LearnHub — Comprehensive Sample Data for System Testing
-- ============================================================
-- Run AFTER database.sql (schema must already exist)
-- phpMyAdmin → select online_lms → SQL tab → paste → Go
-- All passwords: password123
-- ============================================================

USE online_lms;

-- ─────────────────────────────────────────────────────────────
-- 0. RESET & CATEGORIES
-- ─────────────────────────────────────────────────────────────
SET FOREIGN_KEY_CHECKS = 0;
DELETE FROM quiz_results      WHERE 1=1;
DELETE FROM lesson_completions WHERE 1=1;
DELETE FROM enrollments       WHERE 1=1;
DELETE FROM quiz_results      WHERE 1=1;
DELETE FROM quizzes           WHERE 1=1;
DELETE FROM lessons           WHERE 1=1;
DELETE FROM courses           WHERE 1=1;
DELETE FROM users             WHERE id > 1;
DELETE FROM categories        WHERE 1=1;
ALTER TABLE quiz_results       AUTO_INCREMENT = 1;
ALTER TABLE lesson_completions AUTO_INCREMENT = 1;
ALTER TABLE enrollments        AUTO_INCREMENT = 1;
ALTER TABLE quizzes            AUTO_INCREMENT = 1;
ALTER TABLE lessons            AUTO_INCREMENT = 1;
ALTER TABLE courses            AUTO_INCREMENT = 1;
ALTER TABLE users              AUTO_INCREMENT = 2;
ALTER TABLE categories         AUTO_INCREMENT = 1;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO categories (id, name, slug) VALUES
(1, 'Basic Computer Skills', 'computer-skills'),
(2, 'Business Fundamentals',  'business'),
(3, 'Personal Development',   'personal-development'),
(4, 'Technology',             'technology'),
(5, 'Design',                 'design');


-- ─────────────────────────────────────────────────────────────
-- 1. USERS  (admin already in schema as id=1)
--    Instructors: id 2,3,4  |  Students: id 5,6,7,8,9,10
-- ─────────────────────────────────────────────────────────────
INSERT INTO users (full_name, email, password, role, bio, created_at) VALUES
('Chisomo Banda','chisomo@lms.com','$2y$10$TKh8H1.PFQxPFR2S5TkziuU9IFCqpXp9M3NwH.JHBezLSMgbXBO5i','instructor','Senior IT trainer with 8 years experience. Specialises in computer literacy and Microsoft Office.','2026-01-10 08:00:00'),
('Thandiwe Mwale','thandiwe@lms.com','$2y$10$TKh8H1.PFQxPFR2S5TkziuU9IFCqpXp9M3NwH.JHBezLSMgbXBO5i','instructor','Business development consultant and entrepreneur. Founder of two SMEs. Passionate about financial literacy.','2026-01-12 09:30:00'),
('Patrick Kamwendo','patrick@lms.com','$2y$10$TKh8H1.PFQxPFR2S5TkziuU9IFCqpXp9M3NwH.JHBezLSMgbXBO5i','instructor','Software developer. BSc Computer Science graduate. Teaches web development and databases.','2026-01-15 10:00:00'),
('Grace Phiri','grace@lms.com','$2y$10$TKh8H1.PFQxPFR2S5TkziuU9IFCqpXp9M3NwH.JHBezLSMgbXBO5i','student','Third-year nursing student. Improving computer skills for hospital record systems.','2026-02-01 07:00:00'),
('Joseph Lungu','joseph@lms.com','$2y$10$TKh8H1.PFQxPFR2S5TkziuU9IFCqpXp9M3NwH.JHBezLSMgbXBO5i','student','Small business owner in Lilongwe. Learning business fundamentals to grow his shop.','2026-02-03 08:15:00'),
('Mercy Chirwa','mercy@lms.com','$2y$10$TKh8H1.PFQxPFR2S5TkziuU9IFCqpXp9M3NwH.JHBezLSMgbXBO5i','student','Recent school leaver. Interested in technology and web development.','2026-02-05 09:00:00'),
('Daniel Tembo','daniel@lms.com','$2y$10$TKh8H1.PFQxPFR2S5TkziuU9IFCqpXp9M3NwH.JHBezLSMgbXBO5i','student','Government clerk looking to upskill in computer applications for office work.','2026-02-08 10:00:00'),
('Fatima Ngoma','fatima@lms.com','$2y$10$TKh8H1.PFQxPFR2S5TkziuU9IFCqpXp9M3NwH.JHBezLSMgbXBO5i','student','University student studying economics. Focused on personal development.','2026-02-10 11:00:00'),
('Herbert Nkosi','herbert@lms.com','$2y$10$TKh8H1.PFQxPFR2S5TkziuU9IFCqpXp9M3NwH.JHBezLSMgbXBO5i','student','BSC Computer Science student. Testing the platform for mini project submission.','2026-02-12 12:00:00');


-- ─────────────────────────────────────────────────────────────
-- 2. COURSES  (10 courses, 9 published across 5 categories)
-- ─────────────────────────────────────────────────────────────
INSERT INTO courses (instructor_id, category_id, title, slug, description, price, status, created_at) VALUES
(2,1,'Introduction to Computers and the Internet','intro-computers-internet-a1b2c','A beginner-friendly course covering computer basics, internet browsing, email, and online safety. Perfect for first-time computer users.',0.00,'published','2026-01-20 08:00:00'),
(2,1,'Microsoft Office Essentials: Word, Excel and PowerPoint','microsoft-office-essentials-d3e4f','Learn to create documents in Word, build spreadsheets in Excel, and design presentations in PowerPoint.',5000.00,'published','2026-01-22 09:00:00'),
(3,2,'Starting and Running a Small Business in Malawi','small-business-malawi-g5h6i','A practical course for entrepreneurs. Business planning, registration, finance, and marketing with real Malawian examples.',8000.00,'published','2026-01-25 10:00:00'),
(3,2,'Basic Bookkeeping and Financial Management','bookkeeping-financial-management-j7k8l','Record income and expenses, read a profit and loss statement, and manage cash flow without being an accountant.',6000.00,'published','2026-01-28 11:00:00'),
(3,2,'Marketing for Small Businesses','marketing-small-business-m9n0o','Attract and keep customers using low-cost marketing strategies including social media and word-of-mouth.',4000.00,'draft','2026-02-01 09:00:00'),
(3,3,'Communication Skills for the Workplace','communication-skills-workplace-p1q2r','Build confidence in professional speaking, writing, and listening. Handle difficult conversations and write effective emails.',3000.00,'published','2026-02-02 08:00:00'),
(2,3,'Time Management and Productivity','time-management-productivity-s3t4u','Stop feeling overwhelmed. Learn prioritisation, goal setting, and the Pomodoro method to get more done.',0.00,'published','2026-02-05 10:00:00'),
(4,4,'Introduction to Web Development: HTML and CSS','intro-web-development-html-css-v5w6x','Build your first website from scratch using HTML and CSS. No prior coding experience required.',7000.00,'published','2026-01-18 09:00:00'),
(4,4,'Introduction to Databases and SQL','intro-databases-sql-y7z8a','Learn how databases work and how to query them with SQL — creating tables, inserting data, and writing SELECT queries.',7000.00,'published','2026-01-30 10:00:00'),
(4,5,'Graphic Design Basics with Canva','graphic-design-canva-b9c0d','Learn visual design fundamentals and use Canva to create flyers, social posts, and presentations.',2500.00,'published','2026-02-08 11:00:00');


-- ── 4. LESSONS ────────────────────────────────────────────────
INSERT INTO lessons (id, course_id, title, content, lesson_order, created_at) VALUES

-- COURSE 1: Intro to Computers (5 lessons)
(1,  1, 'What is a Computer and How Does it Work?',
'A computer is an electronic device that processes data according to instructions called programs.

MAIN PARTS:
1. CPU (Central Processing Unit) — the brain of the computer, executes instructions.
2. RAM (Random Access Memory) — short-term memory. When you open a program it loads into RAM.
3. Storage (Hard Drive/SSD) — permanent memory where files are saved.
4. Input/Output Devices — keyboard, mouse (input); monitor, speakers (output).

HOW IT WORKS:
You provide input → CPU processes → stored in RAM → output shown on screen or saved.

SOFTWARE vs HARDWARE:
Hardware = physical parts you can touch. Software = programs you run.
The Operating System (Windows, macOS, Linux) manages all hardware and runs programs.',
1, '2026-01-08 09:30:00'),

(2,  1, 'Using Windows: Desktop, Files and Folders',
'Windows is the most widely used operating system. Key elements:

THE DESKTOP:
- Icons: Shortcuts to programs or files. Double-click to open.
- Taskbar: Shows open programs.
- Start Button: Access all programs, settings, search.

FILE EXPLORER (Windows Key + E):
- FILE: A single document or piece of data.
- FOLDER: A container holding files and sub-folders.

KEY OPERATIONS:
- Create folder: Right-click → New → Folder
- Copy: Ctrl+C then Ctrl+V
- Cut/Move: Ctrl+X then Ctrl+V
- Delete: Delete key (goes to Recycle Bin)
- Undo: Ctrl+Z

USEFUL SHORTCUTS: Ctrl+C (Copy), Ctrl+V (Paste), Ctrl+Z (Undo), Ctrl+S (Save), Alt+F4 (Close window)',
2, '2026-01-08 10:00:00'),

(3,  1, 'Browsing the Internet Safely',
'The internet is a global network. A browser is the program used to access websites.

URL STRUCTURE: https://www.google.com
- https:// — Secure encrypted connection (look for padlock)
- www — World Wide Web
- google.com — domain name

SEARCH TIPS:
- Be specific: "weather Lilongwe today" not just "weather"
- Use quotes for exact phrases: "small business registration Malawi"

INTERNET SAFETY:
1. HTTPS: Only enter personal info on secure sites (padlock icon)
2. Phishing: Fake sites/emails stealing passwords. Signs: strange addresses, spelling errors, urgent demands.
3. Strong Passwords: 8+ characters, mix of letters, numbers, symbols.
4. Public Wi-Fi: Avoid banking/email on public networks.
5. Downloads: Only from trusted websites.
6. Personal Info: Never share ID number or bank details online unless certain the site is legitimate.',
3, '2026-01-08 11:00:00'),

(4,  1, 'Email: Sending, Receiving and Organising Messages',
'Email is the most important professional communication tool.

PARTS OF AN EMAIL:
- To: Recipient address
- CC: Carbon Copy (others receive a copy)
- BCC: Blind Carbon Copy (hidden recipients)
- Subject: Clear summary of the email
- Body: Main message
- Attachment: Attached file (paperclip icon)

PROFESSIONAL EMAIL STRUCTURE:
1. Clear subject line
2. Greeting (Dear Mr. Phiri,)
3. First line states purpose
4. Short, clear body
5. Call to action (Please respond by Friday.)
6. Sign-off (Kind regards, Your Name)

RULES:
- Always write a subject line
- Reply within 24 hours professionally
- Proofread before sending
- Organise inbox with folders

SAFETY: Never click links in unexpected emails. Do not open attachments from unknown senders.',
4, '2026-01-08 12:00:00'),

(5,  1, 'Typing Skills and Computer Maintenance',
'TYPING TECHNIQUE:
- Home row: Left hand on A,S,D,F — Right hand on J,K,L,;
- Index fingers rest on F and J (feel the bumps)
- Thumbs on spacebar
- Start slow, focus on accuracy — speed follows
- Practice 15 minutes daily on typing.com or keybr.com
- Target: 30+ words per minute for office work

COMPUTER MAINTENANCE:
1. Restart weekly — clears RAM and applies updates
2. Keep Windows updated — Settings → Windows Update
3. Use antivirus software — Windows Defender is good
4. Disk Cleanup — search Start Menu, select C: drive
5. Proper shutdown — Start → Shut Down (never just cut power)
6. Physical care — keep liquids away, use a bag for laptops, clean dust from vents

BACKUP YOUR FILES (3-2-1 Rule):
- 3 copies of data
- 2 different storage types (hard drive + cloud)
- 1 copy offsite (Google Drive or different location)',
5, '2026-01-08 13:00:00'),

-- COURSE 2: MS Office (5 lessons)
(6,  2, 'Microsoft Word: Creating Professional Documents',
'INTERFACE:
- Ribbon: Tabs at top with all tools (Home, Insert, Layout, Review)
- Document Area: White page where you type
- Status Bar: Page number and word count at bottom

FORMATTING SHORTCUTS:
- Bold: Ctrl+B    Italic: Ctrl+I    Underline: Ctrl+U
- Alignment: Left (Ctrl+L), Centre (Ctrl+E), Right (Ctrl+R), Justified (Ctrl+J)

PROFESSIONAL DOCUMENT TIPS:
- Font: Calibri or Times New Roman, size 12
- Line spacing: 1.5 for readability
- Margins: Layout → Normal (2.54cm)

USEFUL FEATURES:
- Tables: Insert → Table
- Page Numbers: Insert → Page Number
- Find & Replace: Ctrl+H

SAVING:
- Word document: Ctrl+S → .docx
- PDF: File → Save As → PDF
- Save frequently with Ctrl+S',
1, '2026-01-09 09:00:00'),

(7,  2, 'Microsoft Excel: Spreadsheets and Formulas',
'INTERFACE:
- Workbook: The file (like a book)
- Worksheet: Pages within (tabs at bottom)
- Cells: Boxes identified by column+row (A1, B3)

BASIC FORMULAS (all start with =):
- SUM: =SUM(B2:B10) — adds all values
- AVERAGE: =AVERAGE(B2:B10)
- MAX/MIN: =MAX(B2:B10) / =MIN(B2:B10)
- COUNT: =COUNT(B2:B10) — counts numbers
- IF: =IF(B2>=50,"Pass","Fail")

FORMATTING:
- Currency: Ctrl+1 → Number → Currency
- Bold headers: Ctrl+B + background colour

CHARTS:
1. Select data including headers
2. Insert → Charts → choose type (Bar, Column, Pie, Line)
3. Chart appears on sheet — drag to reposition

ABSOLUTE REFERENCES:
Use $ to lock a cell: =B2*$D$1 — D1 stays fixed when formula is copied',
2, '2026-01-09 10:30:00'),

(8,  2, 'Microsoft PowerPoint: Creating Presentations',
'INTERFACE:
- Slide Panel (left): Thumbnail view
- Main Area: Current slide
- Notes Panel: Speaker notes

ADDING SLIDES:
- New: Home → New Slide or right-click panel
- Delete: Right-click → Delete Slide
- Rearrange: Drag in panel

GOOD DESIGN RULES:
1. ONE idea per slide
2. Maximum 6 bullet points
3. Font size: minimum 24pt body, 36-44pt titles
4. Consistent fonts and colours throughout
5. High contrast — text must be readable
6. Images over walls of text

PRESENTING:
- F5: Start from beginning
- Space/Right Arrow: Next slide
- Escape: End presentation

SAVING:
- PowerPoint: Ctrl+S → .pptx
- PDF: File → Export → Create PDF',
3, '2026-01-09 11:30:00'),

(9,  2, 'Google Drive and Cloud Storage',
'Cloud storage saves files online accessible from any device.

GOOGLE DRIVE (drive.google.com):
- 15GB free with any Gmail account
- My Drive: Personal storage
- Shared with me: Files others shared
- Starred: Bookmarked important files

UPLOADING:
- Click "+ New" → Upload File, OR
- Drag and drop from File Explorer into browser

GOOGLE APPS (browser-based, no install needed):
- Google Docs = Microsoft Word
- Google Sheets = Microsoft Excel
- Google Slides = Microsoft PowerPoint
Changes save automatically.

SHARING:
Right-click file → Share → enter email → choose permission:
- Viewer: Read only
- Commenter: Can add comments
- Editor: Can make changes

SHARING A LINK:
Share → "Anyone with the link" → Viewer → Copy Link',
4, '2026-01-09 12:30:00'),

(10, 2, 'Cybersecurity and Protecting Your Digital Life',
'COMMON THREATS:
1. Viruses/Malware: Malicious programs that steal data or demand payment.
2. Phishing: Fake emails/sites stealing passwords. Signs: urgent language, misspelled addresses.
3. Ransomware: Encrypts files and demands payment.
4. Weak passwords: Simple passwords are like unlocked doors.

STRONG PASSWORDS:
- At least 12 characters
- Mix uppercase, lowercase, numbers, symbols: P@ssw0rd!2026
- Different password for each account
- Use a password manager (Bitwarden — free)

TWO-FACTOR AUTHENTICATION (2FA):
Requires a second proof (phone code) even if someone has your password.
Enable on Gmail, Facebook, banking apps.
Settings → Security → 2-Step Verification

SAFE HABITS:
- Check HTTPS padlock before entering personal data
- Log out on shared computers
- Do not click pop-up ads claiming your computer has a virus
- Back up data: 3 copies, 2 types, 1 offsite',
5, '2026-01-09 13:30:00'),

-- COURSE 3: Small Business (5 lessons)
(11, 3, 'Finding and Validating Your Business Idea',
'SOURCES OF BUSINESS IDEAS:
1. Problems — What do people complain about?
2. Skills — What are you good at that others will pay for?
3. Passions — What do you enjoy doing?
4. Trends — What new needs are emerging?

COMMON MALAWI BUSINESS IDEAS:
Food/catering, salon, tailoring, hardware, mobile money agent, farming, computer repair, tutoring, transport

VALIDATING YOUR IDEA (before spending money):
STEP 1 — Customer Research: Talk to 20+ potential customers:
- Do you have this problem?
- How do you solve it today?
- Would you pay for a better solution? How much?

STEP 2 — Check Competition: Who else sells this? How will yours be better, cheaper, or different?

STEP 3 — The Simple Test: Try to get your first customer without building anything yet.

LEAN CANVAS (one-page business plan):
- Problem | Customer | Solution | Revenue | Costs | Advantage',
1, '2026-01-10 09:00:00'),

(12, 3, 'Writing a Simple Business Plan',
'A business plan describes your idea, customers, competition, finances, and goals.

WHY WRITE ONE:
- Forces clear thinking
- Required for bank loans and grants
- Roadmap to track progress

7 SECTIONS:
1. Executive Summary (write last) — 1-page overview
2. Business Description — name, location, structure, mission, vision
3. Products & Services — what you sell, pricing, differentiation
4. Market Analysis — industry trends, target customers, competitors
5. Marketing Plan — how customers will find you (social media, flyers, referrals)
6. Operations Plan — location, equipment, staff, daily workflow
7. Financial Plan (most important):
   - Start-up costs
   - Monthly running costs
   - Revenue forecast: units × price = revenue
   - Break-even: monthly costs ÷ profit per unit = units needed

EXAMPLE: Juice Bar
Start-up: MWK 150,000 | Monthly costs: MWK 40,000
Revenue: 200 cups × MWK 500 = MWK 100,000 | Profit: MWK 60,000',
2, '2026-01-10 10:00:00'),

(13, 3, 'Business Registration and Legal Requirements in Malawi',
'WHY REGISTER:
- Legal protection for your business name
- Required for business bank account
- TPIN for tax purposes
- Required for tenders and contracts
- Builds credibility

BUSINESS STRUCTURES:
1. Sole Trader — One owner, personally liable for debts. Simplest and cheapest.
2. Partnership — Two or more owners, share profits and debts.
3. Private Limited Company — Separate legal entity, owners not personally liable.

REGISTRATION STEPS (Malawi):
1. Choose/reserve your name: obrs.gov.mw
2. Complete registration forms (Form 1 for sole trader)
3. Pay fees (approx MWK 3,000-5,000)
4. Receive Certificate of Registration
5. Get TPIN from MRA — bring Certificate + National ID
6. Trading Licence from local council if required

LICENCES NEEDED:
- Trading Licence: local council
- Health Certificate: food businesses
- Professional Licence: lawyers, doctors, engineers',
3, '2026-01-10 11:00:00'),

(14, 3, 'Marketing Your Business on a Small Budget',
'MARKETING = everything done to find customers, tell them about your business, and persuade them to buy.

THE 4 Ps:
1. Product — what you sell (quality, appearance)
2. Price — what you charge
3. Place — where customers find you
4. Promotion — how you tell people

LOW-COST STRATEGIES:
1. WORD OF MOUTH — satisfied customers tell others. Ask for referrals.
2. WHATSAPP BUSINESS — free account, product catalogue, broadcasts, community groups.
3. FACEBOOK PAGE — post regularly, join buy-and-sell groups, use Marketplace.
4. FLYERS/POSTERS — design clearly with name, offer, contact. Distribute at markets, churches.
5. SIGNAGE — visible sign increases walk-in customers significantly.
6. PARTNERSHIPS — partner with complementary businesses (tailor + fabric seller).
7. COMMUNITY EVENTS — sponsor or participate in local events.

TRACKING: Always ask new customers "How did you hear about us?" — put effort into what works.',
4, '2026-01-10 12:00:00'),

(15, 3, 'Managing Business Finances and Cash Flow',
'MOST IMPORTANT RULE: Separate personal and business money — open a dedicated business bank account.

KEY TERMS:
- Revenue: Total money from sales
- Expenses: Money going out
- Profit: Revenue minus Expenses
- Cash Flow: Movement of money in and out over time

DAILY RECORD KEEPING (cashbook):
Date | Description | Money In | Money Out | Balance
Record EVERY transaction every day.

MONTHLY P&L:
Revenue:              MWK 120,000
Cost of goods sold:   MWK  45,000
Gross Profit:         MWK  75,000
Operating expenses:   MWK  35,000
Net Profit:           MWK  40,000

CASH FLOW TIPS:
- Collect payment immediately when possible
- Keep 3 months expenses as emergency reserve
- Send invoices promptly and follow up

PRICING FORMULA:
Selling Price = Production cost + Operating cost share + Desired profit

TAXES: VAT (16.5%), Income Tax, PAYE for employees. Keep receipts for 7 years.',
5, '2026-01-10 13:00:00'),

-- COURSE 4: Financial Literacy (4 lessons)
(16, 4, 'Understanding Your Income and Expenses',
'INCOME TYPES:
1. Active Income — earned through work (salary, business revenue, freelance)
2. Passive Income — earned with little ongoing effort (rent, interest, dividends)
Goal: Build passive income so money works for you.

EXPENSE CATEGORIES:
- Fixed: Same every month (rent, school fees, loan repayments)
- Variable: Changes monthly (groceries, transport, electricity, airtime)
- Irregular: Not monthly but must plan for (school term fees, medical, car repairs)

LIFESTYLE INFLATION DANGER:
When income increases, many people immediately increase spending — preventing saving.
Goal: When income increases, increase SAVINGS first, not spending.

TRACKING EXERCISE:
For 30 days, write down every single expense. Categorise after 30 days and ask:
- What am I spending on that I do not value?
- What could I reduce without affecting quality of life?

THE 50/30/20 RULE:
50% → Needs (rent, food, transport, utilities)
30% → Wants (entertainment, eating out)
20% → Savings and debt repayment',
1, '2026-01-11 09:00:00'),

(17, 4, 'Creating and Sticking to a Budget',
'A budget is a plan for your money. It tells money where to go instead of wondering where it went.

CREATING A MONTHLY BUDGET:
1. Know your take-home income
2. List fixed expenses with exact amounts
3. Set limits for variable expenses
4. Allocate savings BEFORE spending (pay yourself first)
5. Compare total to income — cut variable if over budget

ZERO-BASED BUDGETING:
Income - All Expenses - Savings = Zero. Every kwacha has a job.

DO NOT FORGET IRREGULAR EXPENSES:
School fees MWK 48,000/year ÷ 12 = MWK 4,000/month into savings.

STICKING TO YOUR BUDGET:
1. ENVELOPE METHOD: Withdraw cash, put in labelled envelopes per category.
2. Track in real time — record every expense same day.
3. Adjust monthly — budget is not rigid.
4. Budget meetings with partner/family monthly.
5. Celebrate wins when you stay under budget.',
2, '2026-01-11 10:00:00'),

(18, 4, 'Saving Money and Building an Emergency Fund',
'EMERGENCY FUND — YOUR FIRST SAVINGS GOAL:
Money set aside for unexpected crises (illness, job loss).
TARGET: 3 to 6 months of living expenses.
If monthly expenses = MWK 60,000 → target MWK 180,000 - 360,000.

RULES:
- Keep in a separate account (less accessible)
- Only use for genuine emergencies
- Replenish immediately after using

SAVINGS STRATEGIES:
1. PAY YOURSELF FIRST: Transfer savings immediately on pay day before any spending.
2. SEPARATE ACCOUNT: No debit card, different bank — out of sight, out of mind.
3. VILLAGE BANKING: Join a merry-go-round savings group.
4. VSLAs: Village Savings and Loan Associations.
5. MOBILE MONEY: Airtel Money Save, TNM Mpamba.

WHERE TO SAVE:
- Bank savings account (safe, low interest)
- SACCO (higher interest)
- Fixed Deposit (locked 3-12 months, higher rate)

COMPOUND INTEREST EXAMPLE:
MWK 50,000 at 8% annually:
After 1 year: MWK 54,000
After 5 years: MWK 73,466
After 10 years: MWK 107,946',
3, '2026-01-11 11:00:00'),

(19, 4, 'Understanding Banking and Mobile Money',
'BANK ACCOUNT TYPES:
1. Current/Cheque Account — daily transactions, debit card, ATM access
2. Savings Account — earns interest, fewer transactions
3. Fixed Deposit — locked for 3/6/12 months at higher interest

MALAWI BANKS: National Bank, Standard Bank, First Capital, FDH Bank, NBS Bank

OPENING AN ACCOUNT:
- National ID or passport
- Proof of address
- Initial deposit (MWK 2,000-10,000)

ATM SAFETY:
- Shield keypad when entering PIN
- Never accept help from strangers at ATM
- Report lost/stolen card immediately

MOBILE MONEY (Airtel Money / TNM Mpamba):
Send money | Receive money | Pay bills | Buy airtime | Save and earn interest

REGISTERING: Visit Airtel/TNM agent with National ID → create 4-digit PIN

SAFETY RULES:
- NEVER share PIN with anyone
- Confirm recipient number before sending
- Request receipt SMS for every transaction

COMMON SCAMS:
- "You won a prize — pay MWK 5,000 to claim" = SCAM
- Fake agents — only use official registered agents',
4, '2026-01-11 12:00:00'),

-- COURSE 5: Goal Setting (4 lessons)
(20, 5, 'Introduction to Goal Setting and the SMART Framework',
'WHY GOALS MATTER:
People with written goals are 42% more likely to achieve them (Dr. Gail Matthews, Dominican University).

SMART FRAMEWORK:
S — SPECIFIC: "Save MWK 50,000" not "save money"
M — MEASURABLE: How will you know you achieved it?
A — ACHIEVABLE: Ambitious but realistic
R — RELEVANT: Matters to YOU, aligns with your values
T — TIME-BOUND: Specific deadline ("by December 31, 2026")

EXAMPLES:
POOR: "I want to learn computers"
SMART: "I will complete the Intro to Computers course and pass all quizzes with 70%+ by March 31, 2026"

POOR: "I want to grow my business"
SMART: "I will increase juice business revenue from MWK 80,000 to MWK 120,000 by June 2026 by adding two new products"

GOAL TEMPLATE:
"I will [SPECIFIC ACTION] as measured by [MEASUREMENT] by [DATE] because [REASON]"

PRACTICE: Write goals by hand in a notebook. Read every morning and evening.',
1, '2026-01-12 09:00:00'),

(21, 5, 'Building Productive Daily Habits',
'THE HABIT LOOP:
1. CUE (Trigger) — something signals the behaviour to start
2. ROUTINE (Behaviour) — the habit itself
3. REWARD — the benefit that follows

HABIT STACKING:
Attach new habit to existing one.
"After I [CURRENT HABIT], I will [NEW HABIT]"
Example: "After I make morning tea, I will read for 15 minutes"

THE 2-MINUTE RULE:
Start every new habit doing it for 2 minutes only.
"Read every day" → "Read 2 pages"
The hardest part is starting — once started you usually continue.

HIGH-IMPACT HABITS:
MORNING: Consistent wake time, review goals before phone, glass of water, 10 min movement
WORK: Identify ONE most important task, do it first. Use Pomodoro (50 min work / 10 min break)
EVENING: Plan tomorrow tonight, review the day, consistent sleep time (7-8 hours)

HABIT TRACKING:
Use a calendar. Put X for every day completed. Never break the chain.

REMOVING BAD HABITS:
1. Identify cue and reward
2. Change environment (remove cigarettes, delete the game)
3. Replace with healthier routine with similar reward',
2, '2026-01-12 10:00:00'),

(22, 5, 'Time Management and Beating Procrastination',
'PROCRASTINATION CAUSES:
- Fear of failure
- Perfectionism (waiting for perfect conditions)
- Overwhelm (task feels too big)
- Lack of clarity (not sure what to do first)

TIME MANAGEMENT FRAMEWORKS:

1. PRIORITY MATRIX (Eisenhower):
- Urgent + Important: Do immediately
- NOT Urgent + Important: SCHEDULE IT (where success is built)
- Urgent + Not Important: Delegate
- Not Urgent + Not Important: Delete

2. TIME BLOCKING: Plan day in time blocks for specific tasks.
8:00-10:00 Deep work | 10:15-12:00 Meetings | 13:00-15:00 Deep work

3. POMODORO: 25 min work → 5 min break. Repeat 4 times → 30 min break.

BEATING PROCRASTINATION:
1. Break tasks into tiny steps
2. 5-second rule: Count 5-4-3-2-1 and start moving
3. Remove distractions: phone elsewhere, social media logged out
4. Set timer: "I will work on this for 10 minutes"
5. Work before reward: no phone until task is done

SAYING NO:
Every "yes" to unimportant things is a "no" to important ones.',
3, '2026-01-12 11:00:00'),

(23, 5, 'Building Confidence and a Growth Mindset',
'FIXED vs GROWTH MINDSET (Carol Dweck, Stanford):
FIXED MINDSET: Abilities are fixed. Avoiding challenges protects reputation. Failure = not capable.
GROWTH MINDSET: Abilities develop through effort. Challenges are opportunities. Failure = feedback.

The brain forms new connections at any age — skills are built, not born.

DEVELOPING A GROWTH MINDSET:
1. Replace "I cannot do this" with "I cannot do this YET"
2. Value the process, not just outcomes
3. Seek feedback and learn from criticism
4. Be inspired by others success — study what they do
5. Embrace difficulty — hard things grow you more

BUILDING CONFIDENCE:
Confidence = action despite fear (not absence of fear)

1. COMPETENCE: Develop skill → confidence follows. Start before you feel ready.
2. PREPARATION: Confidence in a talk comes from thorough preparation.
3. SMALL WINS: Set and achieve achievable goals — each win builds evidence.
4. BODY LANGUAGE: Stand tall, eye contact, speak clearly.
5. SELF-TALK: Challenge "I will fail" → "What is the evidence? What would I tell a friend?"

FEAR OF FAILURE:
Ask after setbacks: What did I learn? What would I do differently? What is the next step?
A child learning to walk falls hundreds of times and never quits — adopt the same persistence.',
4, '2026-01-12 12:00:00'),

-- COURSE 6: Communication (4 lessons)
(24, 6, 'The Foundations of Effective Communication',
'COMMUNICATION TYPES:
1. Verbal — spoken words (conversations, presentations)
2. Written — emails, reports, messages
3. Non-verbal — body language, eye contact, posture
4. Visual — images, charts, videos

THE PROCESS: Sender → Message → Channel → Receiver → Feedback
NOISE = anything distorting the message (background sound, unclear writing, wrong assumptions)

COMMUNICATION STYLES:
1. PASSIVE — avoids conflict, does not express needs, agrees even when disagreeing
2. AGGRESSIVE — demands, interrupts, dismisses others
3. PASSIVE-AGGRESSIVE — indirect frustration (silent treatment, sarcasm)
4. ASSERTIVE — expresses needs clearly and respectfully. THE GOAL.

ACTIVE LISTENING:
Listening is a skill. Most people listen to reply, not to understand.
- Make eye contact
- Do not interrupt until they finish
- Ask clarifying questions: "Could you explain what you mean by...?"
- Summarise: "So if I understand correctly, you are saying..."
- Put your phone down

BARRIERS:
- Assumptions, emotions, language differences, environment, filtering',
1, '2026-01-13 09:00:00'),

(25, 6, 'Professional Written Communication and Email Etiquette',
'PRINCIPLES OF CLEAR WRITING:
1. Know your purpose before writing
2. Write for your reader — use language they understand
3. Be concise — remove words that add nothing
4. Short sentences and paragraphs
5. Active voice: "Committee approved budget" not "Budget was approved by committee"

EMAIL SUBJECT LINES:
BAD: "Hi" | "Question" | (no subject)
GOOD: "Invoice #2024-003 — Payment Due Friday 15 March"
GOOD: "Training Schedule March 2026 — Your Input Needed by Friday"

GREETINGS:
Formal: "Dear Mr. Mwale," | Semi-formal: "Hello Grace," | Informal: "Hi Takondwa,"

EMAIL STRUCTURE:
1. Opening: State why you are writing in sentence one
2. Body: Context/information. Use bullet points for lists.
3. Call to Action: Exactly what you need ("Please reply by Thursday 20 March")
4. Sign-off: "Kind regards," / "Best regards," / "Yours sincerely,"

MISTAKES TO AVOID:
- Reply-all when only one person needs the reply
- Writing in ALL CAPS (reads as shouting)
- Sending without proofreading
- Unprofessional email address
- Expecting immediate reply to non-urgent emails sent at 11pm',
2, '2026-01-13 10:00:00'),

(26, 6, 'Public Speaking and Presentation Skills',
'TRUTH: Nerves are normal — even experienced speakers feel them. Preparation transforms nerves into energy.

PREPARATION:
1. Know your audience — who are they, what do they know, what do they need?
2. STRUCTURE:
   - Introduction (10%): Hook, relevance, overview
   - Body (80%): 3 main points max. Each: make it, explain, give example, connect back.
   - Conclusion (10%): Summary, call to action, memorable close
3. Practise out loud — at least 3 full rehearsals. Time yourself.

DELIVERY:
EYE CONTACT: Look at individuals across the room — builds trust.
VOICE: Slow down (nerves cause speeding up). Project to the back. Pause before key points.
BODY LANGUAGE: Feet shoulder-width apart. Natural hand gestures. Move with purpose.

HANDLING QUESTIONS:
- Listen to full question before answering
- If unsure: "Great question. I will find that information and follow up with you."

MANAGING NERVES:
- Breathe: In 4 counts → Hold 4 → Out 6 → Repeat 3 times
- Preparation is the best anxiety cure
- Arrive early, test equipment, get comfortable in the space',
3, '2026-01-13 11:00:00'),

(27, 6, 'Handling Difficult Conversations and Conflict Resolution',
'WHY PEOPLE AVOID DIFFICULT CONVERSATIONS:
Fear of damaging relationships, unsure how person will react, wanting to be liked, not knowing how to start.

THE COST OF AVOIDANCE: Resentment builds. Small issues become large. Relationship suffers anyway — just slowly.

KEY PRINCIPLE: Separate the PROBLEM from the PERSON.
Attack the behaviour and its impact, not the persons character.

SBI FEEDBACK MODEL:
S — SITUATION: Describe the specific context ("In yesterday morning staff meeting...")
B — BEHAVIOUR: Observable behaviour, no character judgement ("...when you interrupted me three times...")
I — IMPACT: Effect on you or team ("...I felt undermined, and the team became quiet.")
Then ask: "Can we discuss how to handle it differently?"

RECEIVING CRITICISM WELL:
1. Listen without defending immediately
2. Ask clarifying questions
3. Acknowledge what is valid
4. Respond, do not react — take time if needed

CONFLICT RESOLUTION STEPS:
1. Choose right time and place (private, calm, not immediately after incident)
2. Listen to understand — not to win
3. Find interests behind positions
4. Look for solutions addressing both needs
5. Agree on specific next steps and timeline',
4, '2026-01-13 12:00:00');

-- ── 5. QUIZZES (3 MCQ per lesson, 81 questions total) ────────
INSERT INTO quizzes (lesson_id, question, option_a, option_b, option_c, option_d, correct_answer) VALUES
-- Lesson 1
(1,'What does CPU stand for?','Central Processing Unit','Computer Power Unit','Central Program Utility','Core Processing Unit','a'),
(1,'Which component stores your files permanently?','RAM','CPU','Hard Drive / SSD','Monitor','c'),
(1,'What is the difference between hardware and software?','Hardware is digital, software is physical','Hardware is physical components, software is programs','They are the same thing','Hardware is programs, software is components','b'),
-- Lesson 2
(2,'Which keyboard shortcut copies selected text?','Ctrl+V','Ctrl+X','Ctrl+C','Ctrl+Z','c'),
(2,'What is a folder in computing?','A single document','A container that holds files and other folders','A type of program','A part of the CPU','b'),
(2,'What happens when you press Delete on a file?','Permanently deleted','Sent to Recycle Bin','Compressed','Hidden','b'),
-- Lesson 3
(3,'What does HTTPS mean?','HyperText Transfer Protocol Secure — connection is encrypted','HyperText Transfer Protocol Simple — loads faster','High Traffic Processing System','None of the above','a'),
(3,'What is a phishing attack?','A computer virus that damages files','A fake email or website trying to steal your information','A method of speeding up internet','A fishing game online','b'),
(3,'Which is the strongest password?','grace2001','123456','P@ssw0rd!2026','password','c'),
-- Lesson 4
(4,'What does BCC mean in email?','Before Carbon Copy','Blind Carbon Copy','Basic Contact Copy','Batch Contact Copy','b'),
(4,'Which is the best email subject line?','Hi','Question','Meeting Request — Budget Review — Friday 3pm','Please Read','c'),
(4,'How soon should you reply to a professional email?','Within 24 hours','Within one week','Whenever you feel like it','Only if urgent','a'),
-- Lesson 5
(5,'What is the home row in typing?','Top row with numbers','Bottom row with space bar','Middle row where fingers rest','Right side of keyboard','c'),
(5,'Why should you regularly restart your computer?','To make it louder','To clear RAM and apply pending updates','To reset the time','To change desktop background','b'),
(5,'What is the 3-2-1 backup rule?','3 monitors, 2 keyboards, 1 mouse','3 copies of data, 2 different storage types, 1 offsite copy','3 backups per day, 2 per week, 1 per month','3 USBs, 2 hard drives, 1 computer','b'),
-- Lesson 6
(6,'Which shortcut makes text bold in Word?','Ctrl+I','Ctrl+U','Ctrl+B','Ctrl+E','c'),
(6,'What does Ctrl+H do in Word?','Save the document','Find and Replace text','Insert a header','Print the document','b'),
(6,'Which alignment spreads text across both margins evenly?','Left','Right','Centre','Justified','d'),
-- Lesson 7
(7,'Which symbol must every Excel formula start with?','@','#','=','+','c'),
(7,'What formula adds all values from B2 to B10?','=ADD(B2:B10)','=TOTAL(B2:B10)','=SUM(B2:B10)','=COUNT(B2:B10)','c'),
(7,'What does =IF(B2>=50,"Pass","Fail") do?','Always shows Pass','Shows Pass if B2 is 50 or more, otherwise Fail','Shows Fail if B2 is 50 or more, otherwise Pass','Counts cells containing 50','b'),
-- Lesson 8
(8,'Which shortcut starts PowerPoint slideshow from beginning?','F1','F5','Ctrl+S','Ctrl+P','b'),
(8,'What is the recommended minimum font size for body text in a presentation?','10pt','16pt','24pt','36pt','c'),
(8,'Which is good slide design practice?','Put as much information as possible on each slide','Use one idea per slide and keep text minimal','Use many different fonts for variety','Always use red and yellow','b'),
-- Lesson 9
(9,'How much free storage does Google Drive provide?','5GB','10GB','15GB','50GB','c'),
(9,'Google Docs is equivalent to which Microsoft program?','Excel','PowerPoint','Word','Access','c'),
(9,'Which sharing permission allows reading but not editing?','Editor','Commenter','Viewer','Publisher','c'),
-- Lesson 10
(10,'What is two-factor authentication (2FA)?','Using two different passwords','A security method requiring a second proof beyond your password','Having two email accounts','Logging in from two devices','b'),
(10,'You receive an email saying you won a prize — send MWK 5,000 to claim. What do you do?','Send the money quickly','Ignore or mark as spam — it is a scam','Forward to friends so they can win too','Reply with bank details','b'),
(10,'What is malware?','A useful computer program','Malicious software designed to damage or steal from your computer','A brand of antivirus','A backup method','b'),
-- Lesson 11
(11,'What is the best source of a business idea?','Copying exactly what a successful business does','Observing problems in your community not being solved well','Choosing whatever is fashionable','Starting the most expensive business you can think of','b'),
(11,'What does validating your business idea mean?','Registering your business name','Testing whether people actually want and will pay for it before investing','Writing a business plan','Buying equipment and starting immediately','b'),
(11,'What is the Lean Canvas?','A tool for drawing diagrams','A canvas used in art businesses','A one-page template for capturing your business idea','A government form','c'),
-- Lesson 12
(12,'Which business plan section should you write last?','Financial Plan','Market Analysis','Executive Summary','Operations Plan','c'),
(12,'What is a break-even point?','Where business starts making a loss','The level of sales needed to cover all costs exactly','Maximum profit possible','When you need to borrow money','b'),
(12,'Which of these is a fixed expense?','Electricity that varies monthly','Monthly rent for shop space','Ingredient costs that change with orders','Transport costs to market','b'),
-- Lesson 13
(13,'What is a TPIN in Malawi?','PIN for mobile money','Taxpayer Identification Number from MRA','PIN for bank account','Business trading number','b'),
(13,'Which structure makes the owner personally responsible for all business debts?','Private Limited Company','Public Limited Company','Sole Trader / Sole Proprietor','Corporation','c'),
(13,'Why is it important to register your business?','To pay more taxes','For legal protection, credibility, banking and contracts','To automatically grow bigger','Because forced by government','b'),
-- Lesson 14
(14,'In the 4 Ps, what does Price refer to?','Cost of producing the product','What the business charges customers','The profit made','The business location','b'),
(14,'Why is word-of-mouth the most powerful marketing tool for small businesses?','It is the most expensive option','Satisfied customers voluntarily recommend your business to others at no cost','It reaches millions instantly','Required by law','b'),
(14,'What is WhatsApp Business used for?','Playing games','A separate professional business account with catalogue and broadcast features','Sending voice notes only','Connecting to Wi-Fi','b'),
-- Lesson 15
(15,'What is the most important financial rule for a small business owner?','Invest all profits immediately','Keep personal and business money completely separate','Share profits with employees daily','Avoid using a bank account','b'),
(15,'What is cash flow?','Total profit a business makes','Movement of money in and out of a business over time','Cash kept in a safe','Revenue minus expenses','b'),
(15,'Ingredients cost MWK 2,500 per cake, operating share MWK 300, desired profit MWK 700. Minimum selling price?','MWK 2,500','MWK 3,200','MWK 3,500','MWK 4,000','c'),
-- Lesson 16
(16,'What is passive income?','Income from a part-time job','Money earned with little ongoing effort (rent, interest, dividends)','Monthly salary','Money borrowed from bank','b'),
(16,'In the 50/30/20 rule, what percentage should go to savings and debt repayment?','50%','30%','20%','10%','c'),
(16,'What is lifestyle inflation?','A government tax on luxury goods','Increasing spending when income increases, preventing saving','Rising cost of living due to inflation','A business growth strategy','b'),
-- Lesson 17
(17,'What is the purpose of a personal budget?','To restrict all spending','To tell your money where to go rather than wondering where it went','To impress others','Required by government','b'),
(17,'In zero-based budgeting, what does zero refer to?','Aim to spend nothing','Every kwacha is assigned a purpose so Income minus all allocations equals zero','Save zero percent','Bank account reaches zero monthly','b'),
(17,'What is the envelope method of budgeting?','A way to keep receipts organized','Withdrawing cash and placing budgeted amounts in labelled envelopes for each category','Saving money by recycling envelopes','A digital budgeting app','b'),
-- Lesson 18
(18,'What is an emergency fund?','Money for luxury purchases','Money set aside for unexpected crises like illness or job loss','A government savings scheme','Money invested in shares','b'),
(18,'What is the recommended target for an emergency fund?','1 week of expenses','1 month of expenses','3 to 6 months of living expenses','1 year of income','c'),
(18,'What does "pay yourself first" mean?','Pay employees before yourself','Transfer savings immediately when income arrives before spending anything','Always pay cash not credit','Buy what you need before paying bills','b'),
-- Lesson 19
(19,'What is a fixed deposit account?','Account with a fixed monthly fee','Money locked for a set period at a higher interest rate','Account that cannot be closed','Government-controlled account','b'),
(19,'What should you NEVER share with anyone including bank agents?','Your bank name','Your account number','Your PIN or password','Your account balance','c'),
(19,'A stranger calls saying you won a prize and asks for your mobile money PIN. What do you do?','Give the PIN quickly','Refuse — no legitimate organisation ever asks for your PIN','Ask for confirmation SMS first','Transfer a small amount to test','b'),
-- Lesson 20
(20,'What does the M in SMART goals stand for?','Motivated','Measurable','Managed','Meaningful','b'),
(20,'Which of these is a SMART goal?','I want to be successful someday','I will save MWK 50,000 in my emergency fund by December 31, 2026','I want to learn computers','I want to grow my business','b'),
(20,'Research shows people are 42% more likely to achieve goals when they:','Tell many people about them','Think before sleeping','Write them down','Make them very easy','c'),
-- Lesson 21
(21,'What are the three parts of a habit loop?','Plan, Action, Review','Cue, Routine, Reward','Goal, Habit, Achievement','Morning, Afternoon, Evening','b'),
(21,'What is the 2-minute rule for building new habits?','Exercise for exactly 2 minutes daily','Start every new habit doing it for 2 minutes to make beginning easier','Set a 2-minute timer before any task','Read 2 minutes before bed','b'),
(21,'What is habit stacking?','Doing many habits simultaneously','Attaching a new habit to an existing one: After I [habit] I will [new habit]','Writing a list of all habits','Replacing all bad habits at once','b'),
-- Lesson 22
(22,'In the Eisenhower Matrix, which quadrant builds long-term success?','Urgent + Important','Urgent + Not Important','Not Urgent + Important','Not Urgent + Not Important','c'),
(22,'What is the Pomodoro Technique?','Italian cooking class','Work 25 minutes then 5-minute break, repeated in cycles','Check phone every 25 minutes','A morning exercise routine','b'),
(22,'According to the lesson, procrastination is usually caused by:','Laziness and not caring','Fear of failure, perfectionism, overwhelm, or lack of clarity','Having too much time','Being naturally slow','b'),
-- Lesson 23
(23,'What is the difference between fixed and growth mindset?','Fixed is better for science, growth for arts','Fixed believes abilities are set; growth believes they develop through effort','They are the same','Fixed leads to more success','b'),
(23,'Confidence is built through:','Pretending until others believe it','Waiting until you feel ready','Developing competence through practice and achieving small wins','Comparing yourself to others','c'),
(23,'What does "reframing" nervous feelings mean?','Take medication','Change thinking from "I will fail" to "I have something valuable to share"','Avoid the situation','Focus on everything that could go wrong','b'),
-- Lesson 24
(24,'Which communication style is the most effective?','Passive','Aggressive','Passive-aggressive','Assertive','d'),
(24,'What is active listening?','Listening while doing other tasks','Fully engaging with a speaker — eye contact, not interrupting, clarifying questions','Listening to music while working','Responding before speaker finishes','b'),
(24,'What is "noise" in the communication process?','Loud background sound only','Anything that distorts or interferes with the message being received accurately','Volume of speakers voice','A type of aggressive communication','b'),
-- Lesson 25
(25,'Which is the best email subject line?','Please Read This','RE:','Training Schedule March 2026 — Your Input Needed by Friday 7 March','Hello','c'),
(25,'What does "active voice" mean in writing?','Writing with exclamation marks','Subject performs the action: "Committee approved budget" not "Budget was approved"','Using present tense only','Writing in capital letters','b'),
(25,'What should the first sentence of a professional email always do?','Begin with long pleasantries','State clearly why you are writing','Ask how the reader is doing','Thank the reader','b'),
-- Lesson 26
(26,'What is the recommended presentation structure?','Introduction only then improvise','Random order','Tell them what you will tell them → Tell them → Tell them what you told them','Start with questions','c'),
(26,'If asked a question you cannot answer, what should you do?','Make up a confident answer','Pretend you did not hear','Say you do not know and will follow up','End the presentation','b'),
(26,'Which breathing technique helps manage nerves before speaking?','Hold breath for 30 seconds','In 4 counts, hold 4, out for 6 — repeat 3 times','Breathe as fast as possible','One deep breath only','b'),
-- Lesson 27
(27,'What does the S in the SBI feedback model stand for?','Strength','Situation','Statement','Subject','b'),
(27,'What does it mean to separate the problem from the person?','Never discuss problems with people','Focus on observable behaviours and impact rather than attacking character','Avoid all conflict','Let others deal with problems','b'),
(27,'What is the first step in conflict resolution?','Confront the person loudly immediately','Choose right time and place — private, calm, not immediately after the incident','Send a strongly worded email','Involve HR immediately','b');

-- ── 6. ENROLLMENTS ────────────────────────────────────────────
-- Published course IDs: 1,2,3,4,6,7,8,9,10  (course 5 is draft)
-- Student IDs: Grace=5, Joseph=6, Mercy=7, Daniel=8, Fatima=9, Herbert=10
INSERT INTO enrollments (student_id, course_id, enrolled_at) VALUES
-- Grace (5): Computers + Small Business + Communication
(5,1,'2026-01-15 08:00:00'),(5,3,'2026-01-20 09:00:00'),(5,6,'2026-02-01 10:00:00'),
-- Joseph (6): Small Business + Bookkeeping + Time Management
(6,3,'2026-01-16 09:00:00'),(6,4,'2026-01-25 10:00:00'),(6,7,'2026-02-05 08:00:00'),
-- Mercy (7): Computers + Office + HTML/CSS
(7,1,'2026-01-17 10:00:00'),(7,2,'2026-01-22 11:00:00'),(7,8,'2026-02-03 09:00:00'),
-- Daniel (8): Computers + Office + Bookkeeping
(8,1,'2026-01-18 08:30:00'),(8,2,'2026-01-23 09:30:00'),(8,4,'2026-02-02 10:00:00'),
-- Fatima (9): Office + Small Business + Communication
(9,2,'2026-01-19 09:00:00'),(9,3,'2026-01-26 10:00:00'),(9,6,'2026-02-04 08:00:00'),
-- Herbert (10): Computers + Time Management + Communication
(10,1,'2026-01-20 10:00:00'),(10,7,'2026-02-06 09:00:00'),(10,6,'2026-02-08 10:00:00');

-- ── 7. LESSON COMPLETIONS ─────────────────────────────────────
-- Lesson IDs: Course1=1-5, Course2=6-10, Course3=11-15,
--             Course4=16-19, Course6=24-27
INSERT INTO lesson_completions (student_id, lesson_id, completed_at) VALUES
-- Grace (5): Course 1 all 5 done (100%), Course 3 lessons 11-13 (60%), Course 6 lesson 24 (25%)
(5,1,'2026-01-16 09:00:00'),(5,2,'2026-01-17 10:00:00'),(5,3,'2026-01-18 11:00:00'),
(5,4,'2026-01-19 09:00:00'),(5,5,'2026-01-20 10:00:00'),
(5,11,'2026-01-21 09:00:00'),(5,12,'2026-01-22 10:00:00'),(5,13,'2026-01-23 11:00:00'),
(5,24,'2026-02-02 09:00:00'),
-- Joseph (6): Course 3 all 5 (100%), Course 4 lessons 16-18 (75%), Course 7 not started
(6,11,'2026-01-17 09:00:00'),(6,12,'2026-01-18 10:00:00'),(6,13,'2026-01-19 11:00:00'),
(6,14,'2026-01-20 09:00:00'),(6,15,'2026-01-21 10:00:00'),
(6,16,'2026-01-26 09:00:00'),(6,17,'2026-01-27 10:00:00'),(6,18,'2026-01-28 11:00:00'),
-- Mercy (7): Course 1 lessons 1-3 (60%), Course 2 all 5 (100%), Course 8 not started
(7,1,'2026-01-18 09:00:00'),(7,2,'2026-01-19 10:00:00'),(7,3,'2026-01-20 11:00:00'),
(7,6,'2026-01-23 09:00:00'),(7,7,'2026-01-24 10:00:00'),(7,8,'2026-01-25 11:00:00'),
(7,9,'2026-01-26 09:00:00'),(7,10,'2026-01-27 10:00:00'),
-- Daniel (8): Course 1 all 5 (100%), Course 2 lessons 6-9 (80%), Course 4 lessons 16-17 (50%)
(8,1,'2026-01-19 09:00:00'),(8,2,'2026-01-20 10:00:00'),(8,3,'2026-01-21 11:00:00'),
(8,4,'2026-01-22 09:00:00'),(8,5,'2026-01-23 10:00:00'),
(8,6,'2026-01-24 09:00:00'),(8,7,'2026-01-25 10:00:00'),(8,8,'2026-01-26 11:00:00'),
(8,9,'2026-01-27 09:00:00'),
(8,16,'2026-02-03 09:00:00'),(8,17,'2026-02-04 10:00:00'),
-- Fatima (9): Course 2 all 5 (100%), Course 3 lessons 11-12 (40%), Course 6 lessons 24-25 (50%)
(9,6,'2026-01-20 09:00:00'),(9,7,'2026-01-21 10:00:00'),(9,8,'2026-01-22 11:00:00'),
(9,9,'2026-01-23 09:00:00'),(9,10,'2026-01-24 10:00:00'),
(9,11,'2026-01-27 09:00:00'),(9,12,'2026-01-28 10:00:00'),
(9,24,'2026-02-05 09:00:00'),(9,25,'2026-02-06 10:00:00'),
-- Herbert (10): Course 1 lessons 1-2 (40%), Course 7 not started, Course 6 lesson 24 (25%)
(10,1,'2026-01-21 09:00:00'),(10,2,'2026-01-22 10:00:00'),
(10,24,'2026-02-09 09:00:00');

-- ── 8. QUIZ RESULTS ───────────────────────────────────────────
INSERT INTO quiz_results (student_id, lesson_id, score, total, taken_at) VALUES
-- Grace (5): High achiever
(5,1,3,3,'2026-01-16 10:00:00'),(5,2,2,3,'2026-01-17 11:00:00'),(5,3,3,3,'2026-01-18 12:00:00'),
(5,4,2,3,'2026-01-19 10:00:00'),(5,5,3,3,'2026-01-20 11:00:00'),
(5,11,3,3,'2026-01-21 10:00:00'),(5,12,2,3,'2026-01-22 11:00:00'),(5,13,3,3,'2026-01-23 12:00:00'),
(5,24,3,3,'2026-02-02 10:00:00'),
-- Joseph (6): Business-focused, strong
(6,11,3,3,'2026-01-17 10:00:00'),(6,12,3,3,'2026-01-18 11:00:00'),(6,13,2,3,'2026-01-19 12:00:00'),
(6,14,3,3,'2026-01-20 10:00:00'),(6,15,3,3,'2026-01-21 11:00:00'),
(6,16,2,3,'2026-01-26 10:00:00'),(6,17,3,3,'2026-01-27 11:00:00'),(6,18,3,3,'2026-01-28 12:00:00'),
-- Mercy (7): Tech-focused, excellent
(7,1,2,3,'2026-01-18 10:00:00'),(7,2,3,3,'2026-01-19 11:00:00'),(7,3,2,3,'2026-01-20 12:00:00'),
(7,6,3,3,'2026-01-23 10:00:00'),(7,7,3,3,'2026-01-24 11:00:00'),(7,8,2,3,'2026-01-25 12:00:00'),
(7,9,3,3,'2026-01-26 10:00:00'),(7,10,3,3,'2026-01-27 11:00:00'),
-- Daniel (8): Steady learner
(8,1,3,3,'2026-01-19 10:00:00'),(8,2,2,3,'2026-01-20 11:00:00'),(8,3,3,3,'2026-01-21 12:00:00'),
(8,4,3,3,'2026-01-22 10:00:00'),(8,5,2,3,'2026-01-23 11:00:00'),
(8,6,3,3,'2026-01-24 10:00:00'),(8,7,3,3,'2026-01-25 11:00:00'),(8,8,2,3,'2026-01-26 12:00:00'),
(8,9,3,3,'2026-01-27 10:00:00'),
(8,16,2,3,'2026-02-03 10:00:00'),(8,17,3,3,'2026-02-04 11:00:00'),
-- Fatima (9): Office and business focus
(9,6,3,3,'2026-01-20 10:00:00'),(9,7,3,3,'2026-01-21 11:00:00'),(9,8,3,3,'2026-01-22 12:00:00'),
(9,9,2,3,'2026-01-23 10:00:00'),(9,10,3,3,'2026-01-24 11:00:00'),
(9,11,3,3,'2026-01-27 10:00:00'),(9,12,2,3,'2026-01-28 11:00:00'),
(9,24,3,3,'2026-02-05 10:00:00'),(9,25,3,3,'2026-02-06 11:00:00'),
-- Herbert (10): Testing account, beginner progress
(10,1,2,3,'2026-01-21 10:00:00'),(10,2,1,3,'2026-01-22 11:00:00'),
(10,24,3,3,'2026-02-09 10:00:00');

-- ── SUMMARY ───────────────────────────────────────────────────
SELECT 'Sample data loaded successfully!' AS status;
SELECT COUNT(*) AS total_users        FROM users;
SELECT COUNT(*) AS total_courses      FROM courses;
SELECT COUNT(*) AS total_lessons      FROM lessons;
SELECT COUNT(*) AS total_questions    FROM quizzes;
SELECT COUNT(*) AS total_enrollments  FROM enrollments;
SELECT COUNT(*) AS total_completions  FROM lesson_completions;
SELECT COUNT(*) AS total_quiz_results FROM quiz_results;
