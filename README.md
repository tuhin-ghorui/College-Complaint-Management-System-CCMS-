# 🎓 College Complaint Management System (CCMS)

[![PHP](https://img.shields.io/badge/PHP-7.4%2B%20%7C%208.x-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-5.7%2B%20%7C%208.x-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![JavaScript](https://img.shields.io/badge/JavaScript-ES6%2B-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)](https://developer.mozilla.org/en-US/docs/Web/JavaScript)

An efficient, secure, and user-friendly web platform designed for educational institutions to streamline the submission, tracking, and resolution of student grievances.

---

## 🌟 Key Features

- **👥 Multi-Role Authentication**: Support for **Students**, **Faculty**, and **Administrators** with role-based access control and secure password hashing (`password_hash`).
- **📝 Flexible Complaint Filing**: Students can lodge complaints categorized by Infrastructure, Academic, Billing, or Others, with selectable priority levels.
- **🕵️ Anonymous Mode**: Option for students to submit complaints anonymously to protect identity and confidentiality.
- **⚡ Real-Time Tracking**: Interactive student dashboard powered by AJAX for seamless, asynchronous complaint submission and live status updates.
- **🔒 Password Recovery**: Built-in recovery workflow (`forgot_password.php` and `reset_password.php`) for seamless user access management.

---

## 🛠️ Tech Stack

- **Frontend**: HTML5, CSS3, JavaScript (AJAX & DOM Manipulation)
- **Backend**: Core PHP (Procedural & Prepared Statements)
- **Database**: MySQL / MariaDB (XAMPP / phpMyAdmin)
- **Server**: Apache HTTP Server

---

## 📁 Project Structure

```text
CCMS_PROJECT/
├── config/
│   └── db.php                # Database connection setup
├── css/                      # Application stylesheets
├── js/                       # Client-side scripts & AJAX handling
├── Assets/                   # UI images & icons
├── server.php                # Backend controller & AJAX API endpoints
├── student.php               # Student dashboard portal
├── login.php                 # Multi-role login portal
├── register.php              # Student registration page
├── forgot_password.php       # Password reset request page
├── reset_password.php        # Password update execution page
├── ccms_db (1).sql           # Database schema & tables
└── README.md                 # Project documentation
```

---

## 🚀 Getting Started

Follow these steps to set up and run CCMS locally using XAMPP.

### Prerequisites

- [XAMPP](https://www.apachefriends.org/) (PHP 7.4+, MySQL/MariaDB, Apache)
- Any modern web browser

### Installation & Setup

1. **Setup Project Directory**:
   Place or clone the repository inside your XAMPP `htdocs` directory:
   ```bash
   C:\xampp\htdocs\CCMS_PROJECT
   ```

2. **Start Server**:
   - Open **XAMPP Control Panel** and start both **Apache** and **MySQL** modules.

3. **Database Configuration**:
   - Open your browser and head to `http://localhost/phpmyadmin/`.
   - Create a new database named `ccms_db`.
   - Select `ccms_db`, click on the **Import** tab, choose `ccms_db (1).sql` from the project directory, and click **Import**.

4. **Launch Application**:
   - Open `http://localhost/CCMS_PROJECT/login.php` in your browser.
   - Register a new student account at `http://localhost/CCMS_PROJECT/register.php` and log in to explore!

---

## 🛡️ Security Features

- **SQL Injection Prevention**: Utilizes prepared statements (`prepare` & `bind_param`) for queries.
- **Password Security**: Uses standard PHP password hashing (`PASSWORD_DEFAULT`).
- **Session Management**: Sanitizes input parameters and verifies active user sessions.
