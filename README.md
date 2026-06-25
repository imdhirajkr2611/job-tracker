# Job Application Tracker

A simple web app to track job/internship applications — company, role, status,
source, and notes — with a dashboard showing application funnel stats.

Built with PHP, MySQL, HTML, CSS, and vanilla JavaScript.

## Features
- Add, edit, and delete job applications
- Filter applications by status (Applied / Interview / Offer / Rejected / No Response)
- Dashboard summary cards: total applied, interviews, offers, response rate
- Clickable company names link directly to the job posting

## Tech Stack
- **Frontend:** HTML, CSS
- **Backend:** PHP (mysqli, prepared statements)
- **Database:** MySQL

## Setup Instructions

1. **Install a local PHP/MySQL server** — easiest option is [XAMPP](https://www.apachefriends.org/) or WAMP.
2. **Copy this project folder** into your server's `htdocs` directory
   (e.g. `C:\xampp\htdocs\job-tracker`).
3. **Create the database:**
   - Open phpMyAdmin (`http://localhost/phpmyadmin`)
   - Import `schema.sql`, or run it from the MySQL command line:
     ```
     mysql -u root -p < schema.sql
     ```
4. **Check `db_connect.php`** — update `$DB_USER` / `$DB_PASS` if your MySQL
   setup uses different credentials (XAMPP default is `root` with no password).
5. **Start Apache + MySQL** from the XAMPP control panel.
6. **Open the app:** `http://localhost/job-tracker/index.php`

## Project Structure
```
job-tracker/
├── schema.sql              # Database schema + sample data
├── db_connect.php           # Shared DB connection
├── index.php                 # Dashboard + applications list + filters
├── add_application.php       # Add new application form
├── edit_application.php      # Edit existing application
├── delete_application.php    # Delete handler
├── style.css                 # All styling
└── README.md
```

## Possible Next Features (v2 ideas)
- User authentication (login/signup) so multiple people can use it
- Follow-up reminders table (already scaffolded in schema.sql, not wired up yet)
- Chart.js doughnut chart for status breakdown
- Search bar across company/role names
- Export to CSV
