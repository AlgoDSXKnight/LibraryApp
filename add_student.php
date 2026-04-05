<?php
require 'db.php';

$msg = '';
$msgType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $department = trim($_POST['department'] ?? '');

    if (!empty($name) && !empty($department)) {
        $stmt = $conn->prepare("INSERT INTO Students (name, department) VALUES (?, ?)");
        if ($stmt) {
            $stmt->bind_param("ss", $name, $department);
            if ($stmt->execute()) {
                $msg = "Student '{$name}' added successfully!";
                $msgType = "success";
            } else {
                $msg = "Error adding student: " . $stmt->error;
                $msgType = "danger";
            }
            $stmt->close();
        } else {
            $msg = "Database prepare error: " . $conn->error;
            $msgType = "danger";
        }
    } else {
        $msg = "All fields are required.";
        $msgType = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student - LibraryApp</title>
    <meta name="description" content="Add a new student to the Library Management System.">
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
                <h1 class="card-title">Add New Student</h1>
                
                <?php if ($msg): ?>
                    <div class="alert alert-<?php echo $msgType; ?>" id="status-alert"><?php echo htmlspecialchars($msg); ?></div>
                <?php endif; ?>

                <form action="add_student.php" method="POST" id="add-student-form">
                    <div class="form-group">
                        <label class="form-label" for="student_name">Full Name</label>
                        <input type="text" id="student_name" name="name" class="form-control" required placeholder="Enter student name">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="department">Department</label>
                        <input type="text" id="department" name="department" class="form-control" required placeholder="e.g., Computer Science">
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <ion-icon name="add-circle-outline"></ion-icon> Add Student
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
