# LearnHub — Online Learning Platform
## BSC Computer Science Mini Project | PHP + MySQL | XAMPP

---

## ⚙️ Setup (3 Steps)

### Step 1 — Copy Files
Place the `lms` folder inside:
```
C:\xampp\htdocs\lms\
```

### Step 2 — Create the Database
1. Start **Apache** and **MySQL** in XAMPP Control Panel
2. Open `http://localhost/phpmyadmin`
3. Click **New** → type `online_lms` → **Create**
4. Click the `online_lms` database → go to **SQL** tab
5. Paste the full contents of `database.sql` → click **Go**
6. Then paste the full contents of `sample_data.sql` → click **Go**

### Step 3 — Open the Site
```
http://localhost/lms/
```

---

## 🔑 Login Accounts

| Role       | Email               | Password     |
|------------|---------------------|--------------|
| **Admin**  | admin@lms.com       | admin123     |
| Instructor | chisomo@lms.com     | password123  |
| Instructor | thandiwe@lms.com    | password123  |
| Instructor | patrick@lms.com     | password123  |
| Student    | grace@lms.com       | password123  |
| Student    | joseph@lms.com      | password123  |
| Student    | mercy@lms.com       | password123  |
| Student    | daniel@lms.com      | password123  |
| Student    | fatima@lms.com      | password123  |
| Student    | herbert@lms.com     | password123  |

---

## 📁 File Structure

```
lms/
├── index.php                       ← Homepage with featured courses
├── 404.php                         ← Custom error page
├── database.sql                    ← Schema (run first)
├── sample_data.sql                 ← Test data (run second)
├── .htaccess                       ← Security + error routing
├── README.md
│
├── config/
│   └── db.php                      ← Database connection (PDO)
│
├── includes/
│   ├── helpers.php                 ← Auth, flash, progress, slug helpers
│   ├── header.php                  ← Shared navbar (role-aware)
│   └── footer.php                  ← Shared footer
│
├── assets/
│   ├── css/style.css               ← Full design system
│   └── js/main.js                  ← UI interactions
│
└── pages/
    ├── auth/
    │   ├── login.php               ← Login with role-based redirect
    │   ├── register.php            ← Register as student or instructor
    │   └── logout.php              ← Session destroy + redirect
    │
    ├── courses/
    │   ├── browse.php              ← Search + category filter
    │   └── view.php                ← Course detail + enroll button
    │
    ├── student/
    │   ├── dashboard.php           ← Enrolled courses + progress bars
    │   ├── lesson.php              ← Study lesson + mark complete
    │   ├── quiz.php                ← Take quiz + auto-grade + results
    │   ├── quiz_history.php        ← All past quiz scores
    │   ├── certificate.php         ← Printable completion certificate
    │   └── profile.php             ← Edit name, bio, password
    │
    ├── instructor/
    │   ├── dashboard.php           ← Course list + stats
    │   ├── course_create.php       ← New course form
    │   ├── course_edit.php         ← Edit + delete course
    │   ├── course_publish.php      ← Toggle publish/draft
    │   ├── lessons.php             ← Manage all lessons in a course
    │   ├── lesson_add.php          ← Add lesson with full content
    │   ├── lesson_edit.php         ← Edit lesson content
    │   ├── quiz_add.php            ← Add MCQ questions per lesson
    │   ├── quiz_delete.php         ← Delete a quiz question
    │   ├── quiz_stats.php          ← Student quiz analytics
    │   ├── students.php            ← See enrolled students
    │   └── profile.php             ← Edit instructor bio + password
    │
    └── admin/
        └── dashboard.php           ← Platform stats, manage users & courses
```

---

## 🗃️ Database Tables

| Table                | Description                                     |
|----------------------|-------------------------------------------------|
| `users`              | Students, instructors, admins                   |
| `categories`         | 5 course categories (pre-seeded)                |
| `courses`            | Course info, pricing, status (draft/published)  |
| `lessons`            | Lesson content per course (ordered)             |
| `enrollments`        | Student ↔ course links                          |
| `lesson_completions` | Tracks which lessons each student completed     |
| `quizzes`            | MCQ questions (4 options) per lesson            |
| `quiz_results`       | Student scores and dates per lesson quiz        |

---

## 🧪 System Testing Checklist

### Public (Not Logged In)
- [ ] Homepage loads with featured courses
- [ ] Browse courses with search and category filter
- [ ] View course detail page
- [ ] Register as new student
- [ ] Register as new instructor
- [ ] Login with wrong password → error shown
- [ ] Login with correct password → redirect to correct dashboard

### Student Flow
- [ ] Student dashboard shows enrolled courses with progress bars
- [ ] Browse and enroll in a new course
- [ ] Start first lesson → content loads correctly
- [ ] Mark lesson as complete → progress bar updates
- [ ] Next lesson button navigates correctly
- [ ] Quiz appears after lesson → 4 MCQ options shown
- [ ] Submit quiz → auto-graded → score displayed with correct/wrong highlights
- [ ] Retaking a quiz shows previous score (no second attempt)
- [ ] Quiz history page shows all past results with pass/fail badge
- [ ] Progress reaches 100% → Course Complete badge shows
- [ ] Certificate page loads with correct name, course, instructor, date
- [ ] Print certificate opens browser print dialog
- [ ] Profile page → change name and bio → saved
- [ ] Profile page → change password → new password works on next login

### Instructor Flow
- [ ] Instructor dashboard shows all courses with student counts
- [ ] Create new course → redirects to lessons page
- [ ] Add lesson → content saved → redirected to add quiz
- [ ] Add 3+ MCQ questions → questions listed with correct answer badge
- [ ] Delete a quiz question → removed from list
- [ ] Edit lesson → content updates correctly
- [ ] Publish course → status badge changes to Published (green)
- [ ] Unpublish course → back to Draft
- [ ] Course visible on Browse page when Published
- [ ] Course NOT visible when Draft
- [ ] My Students page shows enrolled students with course names
- [ ] Quiz Stats page shows all student attempts with scores and pass/fail
- [ ] Delete course → all lessons and quizzes removed

### Admin Flow
- [ ] Admin dashboard shows platform stats (users, courses, enrollments)
- [ ] Recent users table shows correct roles and join dates
- [ ] Toggle course publish/unpublish from admin panel
- [ ] Delete a non-admin user → removed from table

### Edge Cases
- [ ] Student cannot access instructor pages
- [ ] Instructor cannot access student lesson pages
- [ ] Unenrolled student cannot access course lessons
- [ ] Student cannot enroll twice in same course (duplicate prevented)
- [ ] Instructor can only edit/delete their own courses
- [ ] Admin cannot delete their own account

---

## ✅ Features Implemented

- [x] User registration and login with role-based access control
- [x] Student enrollment with duplicate prevention
- [x] Lesson progress tracking (per lesson, per student)
- [x] Auto-graded MCQ quiz engine with detailed results display
- [x] Retake prevention — one attempt per lesson per student
- [x] Student dashboard with live progress bars
- [x] Instructor dashboard with course and student management
- [x] Course creation, editing, publishing, and deletion
- [x] Lesson creation, editing, and deletion
- [x] Quiz question management (add / delete)
- [x] Quiz analytics for instructors
- [x] Course browsing with keyword search and category filter
- [x] Printable completion certificate
- [x] Admin panel for user and course management
- [x] Flash message notifications (auto-dismiss)
- [x] Responsive design (works on mobile and desktop)
- [x] Password hashing with password_hash() / password_verify()
- [x] SQL injection prevention with PDO prepared statements
- [x] Custom 404 error page
- [x] Security headers via .htaccess
