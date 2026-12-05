# Your Travel Guide

A full-stack travel discovery web application where travellers explore
destinations across Pakistan, filter places by city, type and activity, plan
tours, and read travel experiences. It includes a complete admin panel for
managing destinations and generating PDF reports.

Built as my **Bachelor of Science in Computer Science (BSCS) Final Year
Project** at the University of the Punjab, Gujranwala Campus.

## ✨ Features
**Users:** account sign-up / login (hashed passwords), explore & discover
destinations, filter by city/type/activity, detailed place view (rating,
ticket, time to explore, accessibility), tour planner, travel blog, profile,
password reset, premium subscription.

**Admins:** secure admin login, add / edit / delete destinations, manage
other admins, dashboard with quick statistics, one-click **PDF report**
(Dompdf).

## 🛠️ Tech Stack
| Layer    | Technology |
|----------|------------|
| Frontend | HTML5, CSS3 (Sass), JavaScript, Bootstrap |
| Backend  | PHP (object-oriented, prepared statements) |
| Database | MySQL / MariaDB |
| Library  | Dompdf (PDF generation) |
| Server   | Apache (XAMPP / LAMP) |

## 🚀 Getting Started (Local Setup)
1. Install **XAMPP** (Apache + PHP + MySQL) and start Apache + MySQL.
2. Copy this project into your web root (e.g. `htdocs/your-travel-guide`).
3. In **phpMyAdmin → Import**, import the included **`database.sql`**.
   This creates the `travel_guide` database with all tables and the real
   destination data.
4. Set your database credentials:
   ```bash
   cp config.sample.php config.php
   ```
   Edit `config.php` and enter your MySQL username/password.
   `config.php` is git-ignored, so your credentials are never uploaded.
5. Open `http://localhost/your-travel-guide/` in your browser.

> **Admin access:** the super-admin page (`manage-admins.php`) is restricted
> to the first admin account (admin_id = 1). Use the admin account from your
> database to log in.

## 🔒 Security Notes
- Passwords are hashed with `password_hash()` / verified with `password_verify()`.
- All database queries use **prepared statements** to prevent SQL injection.
- Database credentials are kept out of the codebase in `config.php` (git-ignored).

## 📂 Main Structure
```
classes/            Core PHP classes (Database, Auth, Session, AddPlace)
assets/             CSS, Sass, JS, images, fonts
Dompdf/             PDF generation library
database.sql        Import this to create the database + data
config.sample.php   Copy to config.php and add DB credentials
index.php           Home page
login.php signup.php auth.php              Authentication
explore.php discover.php detail-view.php   Browsing
add-place.php edit-place.php delete-place.php view-places.php   Admin place mgmt
admin-dashboard.php manage-admins.php quick-stats.php generate-report.php
tour-planner.php tour-filters.php          Tour features
```

## 👩‍💻 Author
**Final Year Project** — Team of 3:
- Shafaan Amir
- Kanza Iftikhar
- Areeba Nawaz
  BSCS, University of the Punjab (Gujranwala Campus)

## 📄 Note
The visual UI is based on a third-party HTML template ("Tourm"); all backend
application code — authentication, database layer, admin panel, PDF reporting,
filtering and tour planning — was developed by the author.
