<?php
require 'db.php';

$msg = '';
$msgType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $copies = intval($_POST['copies'] ?? 0);

    if (!empty($title) && !empty($author) && $copies > 0) {
        $stmt = $conn->prepare("INSERT INTO Books (title, author, available_copies) VALUES (?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("ssi", $title, $author, $copies);
            if ($stmt->execute()) {
                $msg = "Book '{$title}' added successfully!";
                $msgType = "success";
            } else {
                $msg = "Error adding book: " . $stmt->error;
                $msgType = "danger";
            }
            $stmt->close();
        } else {
            $msg = "Database prepare error: " . $conn->error;
            $msgType = "danger";
        }
    } else {
        $msg = "All fields are required and copies must be greater than 0.";
        $msgType = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Book - LibraryApp</title>
    <meta name="description" content="Add a new book to the library catalog.">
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
                <h1 class="card-title">Add New Book</h1>
                
                <?php if ($msg): ?>
                    <div class="alert alert-<?php echo $msgType; ?>"><?php echo htmlspecialchars($msg); ?></div>
                <?php endif; ?>

                <form action="add_book.php" method="POST">
                    <div class="form-group">
                        <label class="form-label" for="title">Book Title</label>
                        <input type="text" id="title" name="title" class="form-control" required placeholder="Enter book title">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="author">Author Name</label>
                        <input type="text" id="author" name="author" class="form-control" required placeholder="Enter book author">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="copies">Available Copies</label>
                        <input type="number" id="copies" name="copies" class="form-control" required min="1" placeholder="e.g., 5">
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <ion-icon name="add-circle-outline"></ion-icon> Add Book
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
