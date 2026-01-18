# 🎓 SI-AKAD KRS (Academic Information System)

**SI-AKAD KRS** is a web-based application designed to manage Student Study Plan Cards (KRS/Kartu Rencana Studi). This system streamlines the process of online course selection, credit (SKS) validation, and academic data management for administrators.


## 🚀 Key Features

### 👨‍💼 Administrator
- **Admin Dashboard**: Overview statistics of students and courses.
- **Student Management**: Create, Read, Update, Delete (CRUD) student data and reset passwords.
- **Course Management**: Manage curriculum, credits (SKS), and semesters.
- **KRS Period Settings**: Open/Close KRS filling access for students.
- **Monitoring**: View list of courses taken by students.

### 👨‍🎓 Student (Mahasiswa)
- **Student Dashboard**: Active semester info and KRS period status.
- **KRS Entry**: Select courses with automated validation:
  - Check Period Status (Open/Closed).
  - Check Max Credit Limit (Default: 24 SKS).
  - Check Course Duplication.
- **Print KRS**: Export approved study plan to PDF.
- **Profile**: Manage personal profile and password.

## 🛠️ Tech Stack

- **Backend**: Native PHP (No Framework).
- **Frontend**: HTML5, CSS3, Bootstrap 5.
- **Database**: MySQL / MariaDB.
- **Server**: Apache (via XAMPP/Laragon).

## 📂 Project Structure

```
Sistem-Akademik/
├── admin/           # Administrator pages
├── mahasiswa/       # Student pages
├── api/             # REST API for AJAX operations
├── includes/        # Template components (Header, Footer, Navbar)
├── config.php       # Basic configuration
├── connection.php   # Database connection
├── auth_check.php   # Authentication middleware
├── login.php        # Login page
└── database_migration.sql # Database SQL script
```

## 👥 Contributors

This project was built by our team. Huge thanks to everyone who contributed!

| Name | Role | GitHub |
|------|------|--------|
| **Rizky Noviansyah** | Lead Developer | [@junoov](https://github.com/junoov) |
| **Sigit Nurrahman**  | Developer | [@sigitnurrahman58](https://github.com/sigitnurrahman58) |
| **Haryansyah Dwi Nugroho**  | Developer | [@Haryansyah15](https://github.com/Haryansyah15) |


## 💻 Installation Guide

Follow these steps to run the project locally:

### 1. Prerequisites
Ensure you have a local web server installed like **XAMPP**, **WAMP**, or **Laragon** containing PHP and MySQL.

### 2. Clone Repository
Clone this repo to your server's root directory (e.g., `C:\xampp\htdocs\`).
```bash
git clone https://github.com/junoov/Sistem-Akademik.git
```

### 3. Database Setup
1. Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
2. Create a new database named `academic`.
3. Import the `database_migration.sql` file located in the project root.

### 4. Configuration
Open `connection.php` and adjust your database credentials if necessary:
```php
$servername = "localhost";
$username = "root";
$password = ""; // Default XAMPP is empty
$dbname = "academic"; // Your DB Name
```

### 5. Run
Open your browser and navigate to:
```
http://localhost/Sistem-Akademik/
```

## 🔑 Demo Accounts

Use these credentials to test the system:

**Administrator**:
- Username: `admin`
- Password: `admin123`

**Student**:
- NIM: *(Create a new student via admin panel)*
- Default Password: `mhs123`

---

## 📝 License
This project is open-source and available under the [MIT License](LICENSE).
