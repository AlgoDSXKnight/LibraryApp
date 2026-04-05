<?php
require 'db.php';

$msg = '';
$msgType = '';

// Fetch all students and books for dropdowns
$studentsResult = $conn->query("SELECT student_id, name FROM Students");
$booksResult = $conn->query("SELECT book_id, title, available_copies FROM Books WHERE available_copies > 0");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = intval($_POST['student_id'] ?? 0);
    $book_id = intval($_POST['book_id'] ?? 0);
    $issue_date = date('Y-m-d'); // Today's date
    // Optional parameter for Return Date
    $return_date_input = $_POST['return_date'] ?? '';
    $return_date = !empty($return_date_input) ? $return_date_input : NULL;

    if ($student_id > 0 && $book_id > 0) {
        $conn->begin_transaction();
        try {
            // Check if book has copies available
            $checkStmt = $conn->prepare("SELECT available_copies FROM Books WHERE book_id = ? FOR UPDATE");
            $checkStmt->bind_param("i", $book_id);
            $checkStmt->execute();
            $checkResult = $checkStmt->get_result();
            $book = $checkResult->fetch_assoc();

            if ($book && $book['available_copies'] > 0) {
                // Insert into Issued_Books
                $issueStmt = $conn->prepare("INSERT INTO Issued_Books (student_id, book_id, issue_date, return_date) VALUES (?, ?, ?, ?)");
                $issueStmt->bind_param("iiss", $student_id, $book_id, $issue_date, $return_date);
                $issueStmt->execute();

                // Decrease copies
                $updateStmt = $conn->prepare("UPDATE Books SET available_copies = available_copies - 1 WHERE book_id = ?");
                $updateStmt->bind_param("i", $book_id);
                $updateStmt->execute();

                $conn->commit();
                $msg = "Book issued successfully!";
                $msgType = "success";
                
                // Refresh book list after issuing
                $booksResult = $conn->query("SELECT book_id, title, available_copies FROM Books WHERE available_copies > 0");
            } else {
                $conn->rollback();
                $msg = "Book is out of stock.";
                $msgType = "danger";
            }
        } catch (Exception $e) {
            $conn->rollback();
            $msg = "Error issuing book: " . $e->getMessage();
            $msgType = "danger";
        }
    } else {
        $msg = "Please select both a student and a book.";
        $msgType = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Issue Book - LibraryApp</title>
    <meta name="description" content="Issue a book to a student.">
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
        <div class="form-wrapper">
            <div class="card">
                <h1 class="card-title">Issue A Book</h1>
                
                <?php if ($msg): ?>
                    <div class="alert alert-<?php echo $msgType; ?>"><?php echo htmlspecialchars($msg); ?></div>
                <?php endif; ?>

                <form action="issue_book.php" method="POST">
                    <div class="form-group">
                        <label class="form-label" for="student_id">Select Student</label>
                        <select id="student_id" name="student_id" class="form-control" required>
                            <option value="">-- Choose Student --</option>
                            <?php if ($studentsResult): ?>
                                <?php while($row = $studentsResult->fetch_assoc()): ?>
                                    <option value="<?php echo $row['student_id']; ?>"><?php echo htmlspecialchars($row['name']); ?></option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="book_id">Select Book</label>
                        <select id="book_id" name="book_id" class="form-control" required>
                            <option value="">-- Choose Book --</option>
                            <?php if ($booksResult): ?>
                                <?php while($row = $booksResult->fetch_assoc()): ?>
                                    <option value="<?php echo $row['book_id']; ?>">
                                        <?php echo htmlspecialchars($row['title']); ?> (Copies: <?php echo $row['available_copies']; ?>)
                                    </option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="return_date">Expected Return Date (Optional)</label>
                        <input type="date" id="return_date" name="return_date" class="form-control">
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <ion-icon name="bookmark"></ion-icon> Issue Book
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
