# 📚 Library Management System (Full-Stack Mini Project)

A beginner-friendly, full-stack **Library Management System** built with **PHP**, **MySQL**, **HTML5**, and **CSS3**. This system allows for basic **CRUD (Create, Read, Update, Delete)** operations and simulates a real-world library workflow.

---

## 🎯 Project Overview

This project was developed as a full-stack mini-project to demonstrate the integration between a web frontend, a PHP backend, and a MySQL database. It features a modern, premium dark-themed UI with responsive design and dynamic animations.

### ✨ Key Features
*   **Student Management**: Add, view, update, and delete student records.
*   **Book Inventory**: Add new books to the library and track available copies.
*   **Book Issuing**: Issue books to registered students; the system automatically decrements the available copies in real-time.
*   **Unified Records**: View all students, book inventory, and issued book history (using SQL JOINs) in one place.
*   **Responsive UI**: A premium dark-mode interface with smooth hover effects and clean typography.

---

## 🛠️ Tech Stack

*   **Frontend**: HTML5, CSS3 (Vanilla CSS)
*   **Backend**: PHP (Core PHP)
*   **Database**: MySQL
*   **Icons**: [Ionicons](https://ionicons.com/)
*   **Server**: XAMPP (Apache + MySQL)

---

## 📁 Project Structure

```text
library_project/
│
├── index.php           # Main Dashboard (navigation + overview)
├── db.php              # Database connection configuration
├── add_student.php     # Form to register new students
├── add_book.php        # Form to add new books to the catalog
├── issue_book.php      # Interface to issue books to students
├── view.php            # Master records view (Students, Books, Issued History)
├── delete.php          # Backend logic for deleting student records
├── update.php          # Interface/Backend for updating student details
├── style.css           # Premium styling and animations
└── database.sql        # SQL script to initialize the database & tables
```

---

## 🚀 Getting Started (Setup Instructions)

Follow these steps to get the project running on your local machine:

### 1. Prerequisites
*   Install [XAMPP](https://www.apachefriends.org/index.html) (or any WAMP/MAMP stack).

### 2. Project Placement
*   Copy the `library_project` folder to your server's root directory (usually `C:\xampp\htdocs\`).

### 3. Database Initialization
1.  Start **Apache** and **MySQL** from your XAMPP Control Panel.
2.  Open your browser and navigate to: [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/).
3.  Click the **Import** tab at the top.
4.  Click **Choose File** and select the `database.sql` file located inside the `library_project` folder.
5.  Click **Import** (or **Go**). This will create the `librarydb` database and all necessary tables.

### 4. Run the Application
*   Open your browser and navigate to: [http://localhost/library_project/index.php](http://localhost/library_project/index.php).

---

## 📊 Database Schema

1.  **Students**: `student_id` (PK), `name`, `department`
2.  **Books**: `book_id` (PK), `title`, `author`, `available_copies`
3.  **Issued_Books**: `issue_id` (PK), `student_id` (FK), `book_id` (FK), `issue_date`, `return_date`

---

## 🧪 Testing Scenarios
*   Add multiple students and books.
*   Issue a book to a student and verify that `available_copies` decreases.
*   View the "Issued Books" list to see the SQL JOIN in action (Student Name + Book Title).
*   Edit student details and delete a student to test full CRUD.

---

## 👨‍💻 Author
**AlgoDSXKnight**

---

> [!NOTE]
> This project is designed for educational purposes to understand the basics of Full-Stack Web Development and Database Management Systems (DBMS).
