<?php
require 'db.php';

$msg = '';
$msgType = '';
$student_id = intval($_GET['id'] ?? 0);

if ($student_id === 0) {
    header('Location: view.php');
    exit;
}

// Fetch existing details
$stmt = $conn->prepare("SELECT * FROM Students WHERE student_id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

if (!$student) {
    die("Student not found.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $department = trim($_POST['department'] ?? '');

    if (!empty($name) && !empty($department)) {
        $updateStmt = $conn->prepare("UPDATE Students SET name = ?, department = ? WHERE student_id = ?");
        if ($updateStmt) {
            $updateStmt->bind_param("ssi", $name, $department, $student_id);
            if ($updateStmt->execute()) {
                $msg = "Student updated successfully!";
                $msgType = "success";
                // Refresh student data
                $student['name'] = $name;
                $student['department'] = $department;
            } else {
                $msg = "Error updating student.";
                $msgType = "danger";
            }
            $updateStmt->close();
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
    <title>Update Student - LibraryApp</title>
    <meta name="description" content="Update student details in the Library Management System.">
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
                <h1 class="card-title">Update Student Information</h1>
                
                <?php if ($msg): ?>
                    <div class="alert alert-<?php echo $msgType; ?>"><?php echo htmlspecialchars($msg); ?></div>
                <?php endif; ?>

                <form action="update.php?id=<?php echo $student_id; ?>" method="POST">
                    <div class="form-group">
                        <label class="form-label" for="name">Full Name</label>
                        <input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($student['name']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="department">Department</label>
                        <input type="text" id="department" name="department" class="form-control" value="<?php echo htmlspecialchars($student['department']); ?>" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <ion-icon name="save-outline"></ion-icon> Update Student
                    </button>
                    
                    <a href="view.php" class="btn btn-danger" style="width: 100%; margin-top: 1rem; text-align: center; display: block; text-decoration: none;">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
