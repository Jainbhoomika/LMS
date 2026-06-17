# 📚 Library Management System (LMS)

A simple web-based Library Management System developed using **PHP, MySQL, HTML, and CSS**. The application helps librarians manage books, members, and borrowing records through an easy-to-use interface.

---

## 🚀 Features

### 🔐 Authentication

* Admin Login
* Session-based Authentication
* Protected Routes
* Logout Functionality

### 📖 Books Management

* Add New Books
* View All Books
* Delete Books
* ISBN Duplicate Validation
* Automatic Available Copies Tracking

### 📊 Dashboard

* Total Books Count
* Total Members Count
* Total Active Borrow Records

### 🗄️ Database Management

* Relational Database Design
* Foreign Key Constraints
* Seed Data Support
* Migration-Based Setup

---

## 🛠️ Tech Stack

| Layer    | Technology     |
| -------- | -------------- |
| Frontend | HTML, CSS      |
| Backend  | PHP            |
| Database | MySQL          |
| Server   | Apache (XAMPP) |

---

## 📂 Project Structure

```text
LMS/
│
├── auth/
├── books/
├── config/
├── services/
├── migrations/
├── assets/
│   └── css/
├── dashboard/
└── README.md
```

---

## 🗃️ Database Tables

### Users

Stores administrator login credentials and roles.

### Books

Stores book information including title, author, ISBN, publisher, publication year, and available copies.

### Members

Stores member details such as name, gender, and contact information.

### Borrow Records

Tracks issued books, due dates, return dates, and borrowing status.

---

## ⚙️ Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
```

### 2. Move Project

Copy the project folder into:

```text
xampp/htdocs/
```

### 3. Start Services

Open XAMPP and start:

* Apache
* MySQL

### 4. Create Database

```sql
CREATE DATABASE lms;
```

### 5. Run Migrations

Execute all SQL migration files located in the `migrations` folder.

### 6. Configure Database

Update the database credentials inside:

```text
config/database.php
```

### 7. Launch Application

Open your browser and visit:

```text
http://localhost/LMS
```

---

## ✅ Validations Implemented

* Required Field Validation
* ISBN Duplicate Check
* Publication Year Validation
* Minimum Copies Validation
* Session Authentication Checks

---

## 📸 Screenshots

* Login Page
![Login page image](../screenshots/image.png)
* Dashboard
![Dashboard image](../screenshots/image-1.png)
* Books List
![Books list image](../screenshots/image-2.png)
* Add Book Page
![Add book page](../screenshots/image-3.png)
---

## 🔮 Future Enhancements

* Edit Book Feature
* Member Management Module
* Borrow & Return Module
* Search and Filters
* Pagination
* Password Hashing
* Role-Based Access Control
* REST API Support

---

## 👩‍💻 Author

**Bhoomika Jain**

Built as part of an internship assignment to demonstrate full-stack development concepts including database design, backend development, authentication, CRUD operations, and project structuring.
