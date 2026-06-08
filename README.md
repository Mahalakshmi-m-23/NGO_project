# UnityCare — NGO Management System

A complete, production-style NGO management portal built with **HTML5, CSS3, JavaScript, PHP, and MySQL**, designed to run on **XAMPP**. UnityCare provides a professional public-facing website plus role-based dashboards (Admin, Donor, Volunteer) with full CRUD operations, all backed by a live MySQL database.

## Features

### Public Website
- Professional, government-style responsive design (navy / green / white / gray palette, serif typography)
- Homepage with hero banner, about section, **live impact statistics**, featured campaigns, upcoming events, volunteer CTA, and contact section
- About Us, Campaigns, Events, Volunteer, and Contact pages
- Public contact / feedback form

### Authentication
- Secure session-based login with hashed passwords (`password_hash` / `password_verify`)
- Three roles: **Admin**, **Donor**, **Volunteer**
- Self-registration for Donors and Volunteers
- Role-based access control — users are always routed to their own dashboard

### Admin Dashboard
- Manage Donors (add / edit / delete / search)
- Manage Volunteers (add / edit / delete / search, participation tracking)
- Manage Campaigns (CRUD, goal amount, status, **auto-calculated progress**)
- Manage Donations (record / delete, auto-updates campaign progress)
- Manage Events (CRUD, registration counts)
- Reports & Analytics (live totals, per-campaign donations, event stats, feedback summary)
- Review & delete Feedback
- Editable profile

### Donor Dashboard
- Dynamic profile (view / edit name, email, phone, password)
- Donation history
- Donate to active campaigns (updates campaign progress live)
- Browse campaigns
- Submit feedback

### Volunteer Dashboard
- Dynamic profile (view / edit)
- Browse & register for events
- Track / cancel participation
- Submit feedback

## Tech Stack
| Layer    | Technology              |
|----------|-------------------------|
| Frontend | HTML5, CSS3, JavaScript |
| Backend  | PHP (mysqli, prepared statements) |
| Database | MySQL / MariaDB         |
| Server   | XAMPP (Apache + MySQL)  |

## Database Configuration
| Setting   | Value            |
|-----------|------------------|
| Database  | `ngo_management` |
| Host      | `localhost`      |
| Username  | `root`           |
| Password  | *(blank)*        |

## Installation (XAMPP)

1. **Install XAMPP** and start **Apache** and **MySQL**.
2. **Copy the project** into your XAMPP web root:
   ```
   C:\xampp\htdocs\NGO_manage     (Windows)
   /opt/lampp/htdocs/NGO_manage   (Linux)
   ```
3. **Create the database & tables** — open phpMyAdmin (`http://localhost/phpmyadmin`) and import:
   ```
   database/schema.sql
   ```
4. *(Optional)* **Load sample data** for a realistic demo:
   ```
   database/seed.sql
   ```
5. **Visit the site:**
   ```
   http://localhost/NGO_manage/index.php
   ```

> The database connection settings live in `config/database.php`. They default to the standard XAMPP values (`root` / blank password) and need no changes for a default XAMPP install.

## Default Login Credentials

After importing `schema.sql` (admin) and `seed.sql` (demo donor/volunteer):

| Role      | Username    | Password       |
|-----------|-------------|----------------|
| Admin     | `admin`     | `admin123`     |
| Donor     | `donor`     | `donor123`     |
| Volunteer | `volunteer` | `volunteer123` |

> If you only import `schema.sql`, only the **admin** account exists. Donors and volunteers can self-register from the login page, or be created by the admin.

## Project Structure
```
NGO_manage/
├── config/            # App + database configuration
├── includes/          # Shared header/footer, auth guard, reusable pages
├── public/
│   ├── css/           # style.css, dashboard.css
│   └── js/            # main.js, dashboard.js
├── admin/             # Admin dashboard & CRUD modules
├── donor/             # Donor dashboard & pages
├── volunteer/         # Volunteer dashboard & pages
├── database/          # schema.sql, seed.sql
├── index.php          # Public homepage
├── about.php, campaigns.php, events.php, volunteer.php, contact.php
├── login.php, register.php, logout.php
└── README.md
```

## Security Notes
- All database access uses **prepared statements** (mysqli) to prevent SQL injection.
- Passwords are stored using PHP's `password_hash()` (bcrypt).
- User input is sanitized and output is escaped with `htmlspecialchars()`.
- Session-based authentication with role guards on every dashboard page.

## License
Built for UnityCare NGO. All rights reserved.
