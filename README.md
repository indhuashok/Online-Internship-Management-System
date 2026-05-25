# 🎓 InternPortal – Internship Management System

A **fully responsive, production-ready** Internship Management System built with
**HTML5, CSS3, JavaScript (ES6+), Bootstrap 5, PHP 8 (PDO), and MySQL**.
Designed as a complete **final-year college project** with modern UI/UX, real backend, and live database integration.

---

## 📁 Project Structure

```
intern pro/
├── index.php                ← Home Page (hero, features, companies, testimonials)
├── login.php                ← Student Login & Registration (split layout)
├── internships.php          ← Internship Listings (search, filter, pagination, apply)
├── student-dashboard.php    ← Student Dashboard (sidebar, charts, profile, resume)
├── admin-login.php          ← Admin Login Page
├── admin-dashboard.php      ← Admin Dashboard (CRUD, analytics, charts)
├── logout.php               ← Session destroy & redirect
├── config.php               ← ⚙️  Central DB configuration (edit this first)
├── database.sql             ← MySQL schema + 12 sample internships + demo accounts
│
├── includes/
│   ├── db.php               ← PDO connection + helper functions (loads config.php)
│   ├── header.php           ← Shared navbar + HTML <head>
│   └── footer.php           ← Shared footer + Bootstrap/Chart.js scripts
│
├── assets/
│   ├── css/
│   │   └── style.css        ← 1,185-line custom stylesheet (blue & white theme)
│   └── js/
│       └── main.js          ← Charts, sidebar, validation, animations, file upload
│
└── uploads/                 ← Resume files stored here (PDF / DOC / DOCX)
    ├── .htaccess            ← Blocks PHP execution inside uploads/ (security)
    └── .gitkeep             ← Keeps folder in version control
```

---

## ⚙️ Setup Instructions

### Prerequisites
| Requirement | Version |
|-------------|---------|
| **XAMPP / WAMP / Laragon** | Latest |
| **PHP** | 7.4 or higher (8.x recommended) |
| **MySQL** | 5.7 or higher |
| **Browser** | Chrome / Firefox / Edge |

---

### Step 1 – Copy Project Files

Copy the **entire `intern pro` folder** into your server's web root:

| Server | Web Root |
|--------|----------|
| XAMPP  | `C:\xampp\htdocs\` |
| WAMP   | `C:\wamp64\www\` |
| Laragon | `C:\laragon\www\` |

> **Tip:** Rename the folder to `internpro` (no space) to avoid URL encoding issues.

---

### Step 2 – Import the Database

1. Start **Apache** and **MySQL** in XAMPP Control Panel
2. Open **phpMyAdmin** → `http://localhost/phpmyadmin`
3. Click **"New"** → create a database named exactly: `internship_db`
4. Select `internship_db` → click **"Import"** tab
5. Choose the file `database.sql` from the project folder
6. Click **"Go"** — all tables and sample data will be created

---

### Step 3 – Configure Database Credentials

Open **`config.php`** in the project root and update if needed:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'internship_db');
define('DB_USER', 'root');
define('DB_PASS', '');   // ← Add your MySQL password here (blank for default XAMPP)
```

---

### Step 4 – Run the Project

Open your browser and navigate to:
```
http://localhost/intern%20pro/
```
Or if you renamed the folder:
```
http://localhost/internpro/
```

---

## 🔑 Demo Login Credentials

### 👨‍🎓 Student Login → `/login.php`

| Name | Email | Password |
|------|-------|----------|
| Arjun Sharma | arjun@student.com | **password** |
| Priya Patel | priya@student.com | **password** |
| Rahul Verma | rahul@student.com | **password** |

### 🛡️ Admin Login → `/admin-login.php`

| Email | Password |
|-------|----------|
| admin@internportal.com | **password** |

> All sample passwords use bcrypt hash of the literal word `password`.
> New accounts registered through the form use your chosen password.

---

## 🌟 Pages & Features

### 🏠 Home Page (`index.php`)
- Animated gradient hero with floating cards & stat counters
- Hero search bar that redirects to internship listings
- Features section (search, resume, tracking, admin)
- Top hiring companies grid (8 cards with gradients)
- How It Works – 4-step process
- Student testimonials carousel (3 cards)
- Call-to-action banner
- Footer with social links, quick links & contact info

### 🔐 Student Login & Registration (`login.php`)
- Split-panel layout (illustration left / form right)
- Tabbed Login / Register with smooth JavaScript toggle
- Auto-switch to Register tab via `#register` URL hash
- Password show/hide toggle on all password fields
- Resume upload (PDF/DOC/DOCX, max 5 MB) with drag-and-drop
- Server-side + client-side Bootstrap 5 form validation
- Secure `password_hash()` + `password_verify()`
- Duplicate email / register number detection

### 💼 Internship Listings (`internships.php`)
- Server-side search (role, company, skill)
- Location & duration dropdown filters
- Pagination (9 cards per page) with ellipsis for large sets
- One-click Apply with duplicate detection (unique constraint)
- "Already Applied" badge + disabled button for applied cards
- Login-to-Apply button for guests
- Flash success/warning messages after applying
- Responsive 3-column → 2-column → 1-column grid

### 👨‍🎓 Student Dashboard (`student-dashboard.php`)

| Sidebar Tab | What You See |
|-------------|-------------|
| **Overview** | 4 stat cards, doughnut chart, recent 4 applications |
| **My Profile** | Edit name, phone, CGPA, skills, department |
| **Applications** | Full table with status filter tabs (Applied / Under Review / Selected / Rejected) |
| **Resume** | Drag-and-drop upload, preview current resume |
| **Notifications** | Timeline of all application updates with icons |

- Protected route — redirects to login if not authenticated
- Profile updates saved to database instantly
- Resume file replaced on re-upload (old file deleted)

### 🛡️ Admin Dashboard (`admin-dashboard.php`)

| Sidebar Tab | What You See |
|-------------|-------------|
| **Overview** | 4 KPI cards, Bar chart (apps/company), Donut chart (status), Recent students & applications |
| **Students** | Full table with search, view resume, delete student |
| **Internships** | Add form (collapsible), full table, Edit modal, Delete |
| **Applications** | Full table with search, status filter, inline status updater |
| **Analytics** | Conversion rate, avg apps/student, bar & donut charts, dept distribution |

- Protected route — redirects to admin login if not authenticated
- Full CRUD for internships (add, edit in modal, delete)
- Inline application status update (select + submit)
- Live search filters for students and applications tables

---

## 🗄️ Database Schema

| Table | Columns |
|-------|---------|
| `students` | id, name, register_no, department, email, password, skills, resume_path, phone, college, cgpa, created_at |
| `internships` | id, company_name, company_logo, role, duration, stipend, skills_required, description, location, openings, created_at |
| `applications` | id, student_id, internship_id, status (Applied/Under Review/Selected/Rejected), resume_path, cover_letter, applied_at |
| `admin` | id, username, email, password, created_at |

**Relationships:**
- `applications.student_id` → `students.id` (CASCADE DELETE)
- `applications.internship_id` → `internships.id` (CASCADE DELETE)
- Unique constraint on `(student_id, internship_id)` prevents duplicate applications

---

## 🎨 Design System

| Property | Value |
|----------|-------|
| **Primary Color** | `#1a56db` (Professional Blue) |
| **Secondary** | `#0ea5e9` (Sky Blue) |
| **Accent** | `#6366f1` (Indigo) |
| **Font** | Inter (Google Fonts) |
| **Border Radius** | 8px / 12px / 20px / 28px |
| **Shadows** | 3-level shadow system (sm / md / lg) |
| **Animations** | fadeInUp, fadeInRight, blobFloat, floatY, pulse |

---

## 🛠️ Technology Stack

| Layer | Technology |
|-------|-----------|
| Markup | HTML5 (semantic) |
| Styling | CSS3 + Bootstrap 5.3 |
| Interactivity | JavaScript ES6+ |
| Charts | Chart.js 4.4 |
| Icons | Font Awesome 6.5 |
| Fonts | Google Fonts – Inter |
| Backend | PHP 8.x with PDO |
| Database | MySQL 8.x |
| Local Server | XAMPP / WAMP / Laragon |

---

## 🔒 Security Features

- **Prepared statements** (PDO) — no SQL injection possible
- **`password_hash()` / `password_verify()`** — bcrypt hashed passwords
- **`htmlspecialchars()`** via `h()` helper — XSS prevention on all output
- **Session-based authentication** — protected routes for student & admin
- **File upload validation** — extension whitelist + size limit (5 MB)
- **uploads/.htaccess** — blocks PHP execution inside the uploads folder
- **Unique constraints** — prevents duplicate applications

---

## 📝 Presentation Checklist

- [x] Import `database.sql` — 12 sample internships, 3 students, 1 admin, 6 applications
- [x] All 5 pages complete and linked
- [x] Login, register, apply, edit, delete — all CRUD operations working
- [x] Charts display real database data
- [x] Fully responsive — mobile, tablet, desktop
- [x] Professional blue & white theme
- [x] Smooth animations and hover effects
- [x] Sidebar navigation on both dashboards
- [x] Application status tracking (Applied → Under Review → Selected/Rejected)
- [x] Resume file upload with drag-and-drop

---

## ❓ Troubleshooting

| Problem | Solution |
|---------|----------|
| **Database connection failed** | Make sure MySQL is running in XAMPP. Check password in `config.php` |
| **Page not found (404)** | Make sure Apache is running. Check the folder is inside `htdocs/` |
| **Cannot login with demo credentials** | Make sure `database.sql` was imported. Password is `password` |
| **Resume upload fails** | Check that `uploads/` folder exists and Apache has write permission |
| **Charts not showing** | Make sure internet is available (Chart.js loads from CDN) |
| **Styles not loading** | Confirm `assets/css/style.css` path is accessible |

---

*Built for Final Year College Project – Internship Management System*
*Tech Stack: HTML · CSS · JavaScript · Bootstrap 5 · PHP 8 · MySQL*
