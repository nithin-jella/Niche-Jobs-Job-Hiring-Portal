# Niche Jobs — Job Hiring Portal (DBMS Project)

A full-stack **Job Hiring Portal** built with PHP and MySQL. The platform connects **job seekers (employees)** and **companies (employers)** through job postings, applications, CV/profile management, and PDF certificate generation.

<img width="2760" height="1160" alt="niche_jobs_logo_banner" src="https://github.com/user-attachments/assets/8fa6b878-a453-49fb-922f-6d8e6863123c" />

![License](https://img.shields.io/badge/license-MIT-blue.svg)
![PHP](https://img.shields.io/badge/PHP-7%2B-777bb4)
![MySQL](https://img.shields.io/badge/MySQL-database-4479A1)

---

## Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Database Design](#database-design)
- [Project Structure](#project-structure)
- [Getting Started](#getting-started)
- [Configuration](#configuration)
- [Usage](#usage)
- [License](#license)

---

## Overview

Niche Jobs is a two-sided job portal where:
- **Employees** build a profile/CV (education, experience, certifications, training, languages, references), browse job listings, and apply to jobs.
- **Employers** post and manage job openings and review applicants.

The project was built to demonstrate practical database design and application — normalized schema, relational integrity, and a working PHP/MySQL CRUD application on top of it.

## Features

**For Job Seekers (Employees)**
- Register/login with authentication and password reset
- Build a profile: academic qualifications, professional qualifications, work experience, training, languages, and referees
- Upload attachments and a profile photo
- Generate a CV/certificate as a downloadable PDF (via FPDF)
- Browse and search job listings, view job/company details
- Apply to jobs and track applied jobs

**For Employers (Companies)**
- Register/login and manage a company profile
- Post, edit, and remove job listings
- View and manage applicants for each job

**General**
- Contact form with email notifications (SMTP)
- Document viewer for uploaded attachments/certificates (ViewerJS)
- Responsive UI (Bootstrap)

## Tech Stack

| Layer            | Technology                          |
|-------------------|--------------------------------------|
| Backend           | PHP                                  |
| Database          | MySQL                                |
| Frontend          | HTML, CSS, Bootstrap, JavaScript     |
| PDF generation    | FPDF                                 |
| Document viewing  | ViewerJS                             |
| Mail              | PHPMailer / SMTP (Gmail)             |

## Database Design

The schema is normalized around 14 core tables, including:

`USER`, `JOB`, `JOB_APPLICATION`, `CATEGORY`, `COUNTRY`, `EDUCATION`, `WORK_EXPERIENCE`, `TRAINING`, `PLANGUAGE`, `CERTIFICATION`, `REFERRAL`, `ATTACHMENTS`, `ALERT`, `TOKEN`

Diagrams are in [`docs/`](docs/):

- **ER Diagram** — [`docs/er-diagram.jpeg`](docs/er-diagram.jpeg)
<img width="1374" height="1145" alt="erd diagram" src="https://github.com/user-attachments/assets/0f077b37-8116-4a0a-9727-c6d4c974286c" />

- **Relational Schema Diagram** — [`docs/relational-diagram.png`](docs/relational-diagram.png)

The full SQL dump (schema + sample data) used to set up the database is at [`JobHiring_Portal/Database/job_portal.sql`](JobHiring_Portal/Database/job_portal.sql).

## Project Structure

```
JobHiring_DBMS/
├── docs/
│   ├── er-diagram.jpeg
│   └── relational-diagram.png
├── JobHiring_Portal/
│   ├── app/                  # Shared auth & account actions (login, register, reset)
│   ├── constants/            # DB config, settings, shared helpers
│   ├── employee/             # Employee dashboard, profile, CV builder
│   │   └── app/              # Employee-side CRUD actions
│   ├── employer/             # Employer dashboard, job posting
│   │   └── app/              # Employer-side CRUD actions
│   ├── Database/
│   │   └── job_portal.sql    # Full DB schema + seed data
│   ├── bootstrap/, css/, js/, icons/, images/   # Front-end assets
│   ├── ViewerJS/              # In-browser document viewer
│   ├── index.php, login.php, register.php, job-list.php, ...
│   └── ...
├── .gitignore
├── LICENSE
└── README.md
```

## Getting Started

### Prerequisites

- PHP 7.4+ with a local server (e.g. [XAMPP](https://www.apachefriends.org/), [MAMP](https://www.mamp.info/), or `php -S`)
- MySQL 5.7+ / MariaDB
- A web server (Apache is bundled with XAMPP/MAMP) with the document root pointing at `JobHiring_Portal/`

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/<your-username>/JobHiring_DBMS.git
   cd JobHiring_DBMS
   ```

2. **Set up the database**
   - Create a MySQL database named `job_portal_1` (or a name of your choice).
   - Import the schema:
     ```bash
     mysql -u root -p job_portal_1 < JobHiring_Portal/Database/job_portal.sql
     ```

3. **Configure the app** — see [Configuration](#configuration) below.

4. **Serve the app**
   - Move/symlink the `JobHiring_Portal/` folder into your server's web root (e.g. `htdocs/` for XAMPP), or run PHP's built-in server for quick local testing:
     ```bash
     cd JobHiring_Portal
     php -S localhost:8000
     ```
   - Visit `http://localhost:8000` (or your configured host).

## Configuration

Two files under `JobHiring_Portal/constants/` hold environment-specific settings and currently contain **placeholder values** — fill in your own before running the app:

- **`db_config.php`** — MySQL connection details:
  ```php
  $servername = "127.0.0.1";
  $username   = "root";
  $password   = "your_mysql_password_here";
  $dbname     = "job_portal_1";
  ```

- **`settings.php`** — timezone and SMTP mail settings used for account emails and the contact form:
  ```php
  $default_timezone = 'America/Chicago';
  $smtp_host = 'smtp.gmail.com';
  $smtp_user = 'your_email@gmail.com';
  $smtp_pass = 'your_gmail_app_password_here';
  ```
  For Gmail, use an [App Password](https://support.google.com/accounts/answer/185833) rather than your real account password.

> **Never commit real credentials.** These files are tracked so the app has the right structure out of the box, but the values above are placeholders — keep it that way in version control, and consider moving to environment variables for anything beyond local/coursework use.

## Usage

- Visit `index.php` to browse public job listings.
- **Register** as either an employee or an employer from the registration page.
- **Employees** complete their profile under the employee dashboard, then apply to jobs from `job-list.php` / `explore-job.php`.
- **Employers** post jobs from the employer dashboard (`post-job.php`) and review applicants (`view-applicants.php`).



## License

This project is licensed under the [MIT License](LICENSE).
