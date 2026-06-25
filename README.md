# 📚 Library Management System (LMS)

A web-based Library Management System developed using PHP and MySQL to simplify library operations such as managing books, issuing books to members, and tracking inventory.

---

## 🚀 Features

### Authentication

* Secure login system
* Session-based authentication
* Protected routes and pages

### Book Management

* Add new books
* View all books
* Delete books
* ISBN uniqueness validation
* Automatic available copies management

### Borrow Cart

* Add books to borrow cart
* Remove books from cart
* Clear cart
* Prevent duplicate book additions
* Out-of-stock validation

### Book Issuance

* Select member for borrowing
* Generate borrow records
* Automatic due date calculation
* Update available copies upon issuance

### Receipt Generation

* Display member details
* Display issued books
* Borrow date and due date
* Printable receipt

---

## 🛠️ Tech Stack

* PHP
* MySQL
* HTML5
* CSS3
* JavaScript
* XAMPP

---

## 📂 Project Structure

```text
LMS/
│
├── auth/
├── books/
├── borrow/
├── config/
├── dashboard/
├── members/
├── services/
├── views/
├── assets/
│   ├── css/
│   └── js/
└── README.md
```

---

## 🏗️ Architecture

The project follows a service-oriented structure:

* BookServices.php
* MemberServices.php
* BorrowServices.php
* CartServices.php

Business logic is separated from presentation logic to improve maintainability and code reusability.

---

## 🔄 Borrow Workflow

```text
View Books
    ↓
Add To Cart
    ↓
Borrow Cart
    ↓
Select Member
    ↓
Issue Books
    ↓
Create Borrow Records
    ↓
Update Inventory
    ↓
Generate Receipt
```

---

## 📊 Database Tables

* users
* books
* members
* borrow_records

---

## ▶️ Setup Instructions

1. Clone or download the project.
2. Place the project inside the XAMPP `htdocs` folder.
3. Start Apache and MySQL from XAMPP.
4. Import the database into phpMyAdmin.
5. Update database credentials in:

```php
config/database.php
```

6. Open the application:

```text
http://localhost/LMS
```

---

## 📸 Screenshots
* Login Page
![Login Page](screenshots/login-page.png)
* Dashboard
![Dashboard](screenshots/dashboard.png)
* Books List
![Books List](screenshots/books-list.png)
* Add Book Form
![Add Book](screenshots/add-book.png)
* Borrow Cart
![Borrow Cart](screenshots/borrow-cart.png)
* Issue Books Workflow
![Issue Books](screenshots/member-selection.png)
* Borrow Receipt
![Borrow Receipt](screenshots/borrow-receipt.png)

---

## 🔮 Future Enhancements

* Book return functionality
* Fine calculation
* Search and filtering
* Role-based access control
* Email notifications
* Analytics dashboard
* REST API integration
* Barcode/QR code support

---

## 👩‍💻 Author

Bhoomika Jain

Library Management System developed as a learning project to gain hands-on experience in PHP, MySQL, web development, and software architecture.
