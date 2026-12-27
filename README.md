# ⛪ Church Management System

**Developed by:** Awuah Cacious Atta  
**Course:** ICT243 – Web Programming  
**Institution:** AAMUSTED (Akenten Appiah-Menka University of Skills Training and Entrepreneurial Development)  
**Academic Year:** 2025/2026 – Second Semester

---

## 📋 Overview

A full-stack, web-based Church Management System built with PHP, MySQL, and Bootstrap 5. Designed to modernize church administration through a secure, responsive, and visually premium interface.

---

## 🚀 Installation & Setup

### Requirements
- **XAMPP** (Apache + MySQL + PHP 8+)
- Web browser

### Steps

1. **Copy the project folder** into your XAMPP htdocs directory:
   ```
   C:\xampp\htdocs\Church Management System\
   ```

2. **Start XAMPP** — ensure both **Apache** and **MySQL** are running.

3. **Import the database:**
   - Open your browser and go to: `http://localhost/phpmyadmin`
   - Click **New** → create database: `church_db`
   - Select `church_db` → click **Import**
   - Choose the file: `database/church_db.sql`
   - Click **Go**

4. **Open the application:**
   ```
   http://localhost/Church Management System/
   ```

5. **Login with default credentials:**
   | Field    | Value      |
   |----------|------------|
   | Username | `admin`    |
   | Password | `admin123` |

---

## 🗂️ Modules

| Module         | Features |
|----------------|----------|
| 🔐 **Login**        | Secure PHP session authentication, password hashing |
| 📊 **Dashboard**    | Live stats, Chart.js charts, recent members, upcoming events |
| 👥 **Members**      | Add, View, Edit, Delete, Search, Filter members |
| 🏛️ **Departments**  | Manage ministries, assign leaders, manage member lists |
| 📋 **Attendance**   | Record session attendance, filter by date/service |
| 📅 **Events**       | Schedule events, update status, filter by month/type |
| 💰 **Offerings**    | Record contributions, financial summary, filter by type/method |

---

## 🔒 Security Features

- `password_hash()` / `password_verify()` — bcrypt password hashing
- PDO Prepared Statements — prevents SQL Injection
- PHP Session Authentication — guards all protected pages
- `htmlspecialchars()` — prevents XSS attacks
- Client + server-side input validation

---

## 🎨 Technologies Used

- **HTML5** — Semantic structure
- **CSS3** — Custom dark theme design system
- **Bootstrap 5** — Responsive grid and components
- **JavaScript** — Interactivity, chart helpers, form validation
- **Chart.js** — Dashboard charts
- **PHP 8+** — Backend logic and routing
- **MySQL** — Relational database
- **PDO** — Secure database access

---

## 📁 Project Structure

```
Church Management System/
├── index.php               ← Login page
├── dashboard.php           ← Main dashboard
├── logout.php              ← Logout
├── config/
│   └── database.php        ← DB connection + helpers
├── includes/
│   ├── header.php          ← Sidebar + topbar
│   └── footer.php          ← Scripts footer
├── assets/
│   ├── css/style.css       ← Master stylesheet
│   └── js/app.js           ← App JavaScript
├── modules/
│   ├── members/            ← Member CRUD
│   ├── departments/        ← Department CRUD + member assignment
│   ├── attendance/         ← Attendance recording
│   ├── events/             ← Event management
│   └── offerings/          ← Financial records
└── database/
    └── church_db.sql       ← Full schema + sample data
```

---

## ⚠️ Academic Disclaimer

This system was developed solely for academic purposes as part of the ICT243 Web Programming course at AAMUSTED. Sample data used during development and demonstration is fictional and does not represent real individuals.

---

*© 2026 Awuah Cacious Atta — AAMUSTED*
