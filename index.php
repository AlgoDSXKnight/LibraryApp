<?php
// index.php
require 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System</title>
    <meta name="description" content="A simple Library Management System for managing students and book issues.">
    <link rel="stylesheet" href="style.css">
    <!-- Ionicons -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="logo">
            <ion-icon name="library"></ion-icon> LibraryApp
        </a>
        <div class="nav-links">
            <a href="index.php">Dashboard</a>
            <a href="view.php">Records</a>
        </div>
    </nav>

    <div class="container">
        <div class="card">
            <h1 class="card-title" style="font-size: 2rem;">Welcome to the Library Management System</h1>
            <p style="color: var(--text-secondary); margin-bottom: 2rem; font-size: 1.1rem;">Manage your students, books, and book issues smoothly and efficiently.</p>
            
            <div class="dashboard-grid">
                <a href="add_student.php" class="dashboard-card" id="card-add-student">
                    <ion-icon name="person-add"></ion-icon>
                    <h3>Add Student</h3>
                </a>
                
                <a href="add_book.php" class="dashboard-card" id="card-add-book">
                    <ion-icon name="book"></ion-icon>
                    <h3>Add Book</h3>
                </a>
                
                <a href="issue_book.php" class="dashboard-card" id="card-issue-book">
                    <ion-icon name="bookmark"></ion-icon>
                    <h3>Issue Book</h3>
                </a>
                
                <a href="view.php" class="dashboard-card" id="card-view-records">
                    <ion-icon name="list"></ion-icon>
                    <h3>View Records</h3>
                </a>
            </div>
        </div>
    </div>

</body>
</html>
