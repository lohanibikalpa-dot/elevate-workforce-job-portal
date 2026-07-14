# Elevate Workforce Solutions — Job Portal
### Unit 22: Application Development | Level 5 | Bhuwan Subedi

Built with **Laravel 11 (PHP)**, **MySQL**, **Bootstrap 5**, and **Blade Templating**.
Strictly follows **OOP** and **MVC** architecture as required by P3, M2, and D1 criteria.

---

## 📂 Project Structure (MVC Explained)

```
job-portal/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/          ← CONTROLLERS (C in MVC)
│   │   │   ├── AuthController.php        (register, login, logout)
│   │   │   ├── JobController.php         (CRUD: create/read/update/delete jobs)
│   │   │   ├── ApplicationController.php (apply for jobs, update status)
│   │   │   └── DashboardController.php   (role-based dashboard routing)
│   │   └── Middleware/
│   │       └── RoleMiddleware.php        (guards routes by user role)
│   │
│   └── Models/                   ← MODELS (M in MVC)
│       ├── User.php              (jobseeker / company / admin)
│       ├── Company.php           (company profile, linked to User)
│       ├── Job.php               (job listing with scopes)
│       └── Application.php      (job application, links User ↔ Job)
│
├── resources/views/              ← VIEWS (V in MVC - Blade Templates)
│   ├── layouts/
│   │   └── app.blade.php         (master layout with navbar + footer)
│   ├── auth/
│   │   ├── login.blade.php
│   │   └── register.blade.php
│   ├── jobs/
│   │   ├── index.blade.php       (paginated job listings + filters)
│   │   ├── show.blade.php        (job detail + application form)
│   │   ├── create.blade.php
│   │   └── edit.blade.php
│   ├── dashboard/
│   │   ├── company.blade.php     (manage jobs + view applicants)
│   │   └── jobseeker.blade.php   (track my applications)
│   └── home.blade.php
│
├── database/
│   ├── migrations/               (define database schema)
│   └── seeders/                  (demo data)
│
├── routes/
│   └── web.php                   (URL → Controller mappings)
│
└── public/css/app.css            (custom styles)
```

---

## 🚀 STEP-BY-STEP INSTALLATION GUIDE

### Prerequisites — What to Install First

---

### STEP 1 — Install PHP 8.2+

**Windows:**
1. Go to https://windows.php.net/download/
2. Download **PHP 8.2** (Thread Safe, x64) — the `.zip` file
3. Extract to `C:\php`
4. Copy `php.ini-development` → rename it to `php.ini`
5. Open `php.ini` and uncomment (remove the `;`) these lines:
   ```
   extension=curl
   extension=fileinfo
   extension=mbstring
   extension=openssl
   extension=pdo_mysql
   extension=zip
   ```
6. Add `C:\php` to your system PATH:
   - Search "Environment Variables" → Edit system environment variables
   - Path → New → `C:\php`
7. Open a new Command Prompt and test:
   ```
   php --version
   ```
   You should see: `PHP 8.2.x`

**Mac (with Homebrew):**
```bash
brew install php
php --version
```

**Ubuntu/Linux:**
```bash
sudo apt update
sudo apt install php8.2 php8.2-cli php8.2-mbstring php8.2-xml php8.2-zip php8.2-mysql php8.2-curl
php --version
```

---

### STEP 2 — Install Composer (PHP Package Manager)

**Windows:**
1. Go to https://getcomposer.org/Composer-Setup.exe
2. Run the installer — it auto-detects PHP
3. Test: open new Command Prompt:
   ```
   composer --version
   ```

**Mac / Linux:**
```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
composer --version
```

---

### STEP 3 — Install MySQL

**Windows:**
1. Download MySQL Installer from https://dev.mysql.com/downloads/installer/
2. Choose "MySQL Community Server"
3. During setup, set root password to: `password` (or anything you prefer)
4. Install MySQL Workbench (optional but helpful for GUI)

**Mac:**
```bash
brew install mysql
brew services start mysql
mysql_secure_installation
```

**Ubuntu/Linux:**
```bash
sudo apt install mysql-server
sudo systemctl start mysql
sudo mysql_secure_installation
```

---

### STEP 4 — Create the Database

Open MySQL (Command Prompt or Workbench) and run:
```sql
CREATE DATABASE elevate_job_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

---

### STEP 5 — Install Laravel & Set Up This Project

Open Command Prompt / Terminal and navigate to where you want the project:

```bash
cd C:\Users\YourName\Documents
```

Install the Laravel project dependencies:
```bash
cd job-portal
composer install
```

---

### STEP 6 — Configure Environment

Copy the example config file:

**Windows:**
```bash
copy .env.example .env
```

**Mac/Linux:**
```bash
cp .env.example .env
```

Open `.env` in Notepad/VSCode and update the database section:
```
DB_DATABASE=elevate_job_portal
DB_USERNAME=root
DB_PASSWORD=your_mysql_password_here
```

Generate the application security key:
```bash
php artisan key:generate
```

---

### STEP 7 — Run Database Migrations + Seed Demo Data

This creates all tables AND fills them with sample data:
```bash
php artisan migrate --seed
```

You should see output like:
```
Running migrations...
✅ Demo data seeded successfully!
   Admin:     admin@elevate.com / password
   Company 1: hr@technepal.com / password
   Company 2: recruitment@hbl.com / password
   Jobseeker: ram@example.com / password
```

---

### STEP 8 — Start the Development Server

```bash
php artisan serve
```

You will see:
```
INFO  Server running on [http://127.0.0.1:8000].
```

Open your browser and go to: **http://localhost:8000**

---

## ✅ Test Accounts (After Seeding)

| Role      | Email                       | Password | What you can do                          |
|-----------|-----------------------------|----------|------------------------------------------|
| Admin     | admin@elevate.com           | password | Full access                              |
| Company 1 | hr@technepal.com            | password | Post/edit/delete jobs, view applicants   |
| Company 2 | recruitment@hbl.com         | password | Post/edit/delete jobs, view applicants   |
| Jobseeker | ram@example.com             | password | Browse jobs, apply, track applications   |

---

## 🎯 Assignment Requirements Met

| Requirement                     | How It's Implemented                                      |
|----------------------------------|-----------------------------------------------------------|
| Secure Authentication            | `AuthController` with `Hash::make()`, session protection  |
| Login / Register / Logout        | Full flow in `AuthController`                             |
| Display job listings + Pagination| `JobController::index()` with `->paginate(10)`            |
| Add/Update/Delete jobs           | Full CRUD in `JobController` (store/update/destroy)       |
| Company-only access for CRUD     | `RoleMiddleware` + route grouping                         |
| Job application listing (dashboard)| `DashboardController` + company/jobseeker views        |
| OOP — Classes & Objects          | All Models extend `Model`; all Controllers extend base     |
| OOP — Inheritance                | `User extends Authenticatable`, Controllers extend `Controller` |
| OOP — Encapsulation              | Private methods, `$fillable`/`$hidden`, Middleware        |
| OOP — Relationships              | `hasOne`, `hasMany`, `belongsTo` between all models       |
| MVC — Model                      | `User`, `Company`, `Job`, `Application` (Eloquent)        |
| MVC — View                       | Blade templates in `resources/views/`                     |
| MVC — Controller                 | `AuthController`, `JobController`, `ApplicationController` |
| ERD (for M1)                     | 4 tables: users ← companies → jobs ← applications → users |

---

## ERD Summary (for your M1 documentation)

```
users (id, name, email, password, role)
  │
  ├──[1:1]── companies (id, user_id, name, location, industry, ...)
  │              │
  │              └──[1:N]── jobs (id, company_id, title, type, status, ...)
  │                              │
  └──[1:N]── applications (id, user_id, job_id, status, resume_path, ...)
```
