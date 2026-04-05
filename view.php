<?php
require 'db.php';

// Fetch students
$students = $conn->query("SELECT * FROM Students");

// Fetch issued books with JOIN
$issuedBooks = $conn->query("
    SELECT ib.issue_id, s.name as student_name, b.title as book_title, ib.issue_date, ib.return_date
    FROM Issued_Books ib
    JOIN Students s ON ib.student_id = s.student_id
    JOIN Books b ON ib.book_id = b.book_id
");

$books = $conn->query("SELECT * FROM Books");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Records - LibraryApp</title>
    <meta name="description" content="View all records in the Library Management System.">
    <link rel="stylesheet" href="style.css">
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
        
        <!-- Students Section -->
        <h2 class="section-title">Registered Students</h2>
        <div class="card" style="padding: 1rem;">
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($students && $students->num_rows > 0): ?>
                            <?php while($row = $students->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['student_id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['department']); ?></td>
                                    <td class="actions-cell">
                                        <a href="update.php?id=<?php echo $row['student_id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                                        <a href="delete.php?id=<?php echo $row['student_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4">No students found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Books Section -->
        <h2 class="section-title">Available Books</h2>
        <div class="card" style="padding: 1rem;">
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Book ID</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Available Copies</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($books && $books->num_rows > 0): ?>
                            <?php while($row = $books->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['book_id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td><?php echo htmlspecialchars($row['author']); ?></td>
                                    <td><?php echo $row['available_copies']; ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4">No books found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Issued Books Section -->
        <h2 class="section-title">Issued Books</h2>
        <div class="card" style="padding: 1rem;">
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Issue ID</th>
                            <th>Student Name</th>
                            <th>Book Title</th>
                            <th>Issue Date</th>
                            <th>Return Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($issuedBooks && $issuedBooks->num_rows > 0): ?>
                            <?php while($row = $issuedBooks->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['issue_id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['book_title']); ?></td>
                                    <td><?php echo $row['issue_date']; ?></td>
                                    <td><?php echo $row['return_date'] ? $row['return_date'] : 'Not specified'; ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5">No books issued yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</body>
</html>
