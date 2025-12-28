<?php
// Edit Student Page
// Workshop 6: PHP & MySQL CRUD Application
require_once 'db.php';

$errors = [];
$student = null;

// Get student ID from URL
$id = $_GET['id'] ?? 0;

if (empty($id)) {
    header("Location: index.php");
    exit();
}

// Fetch student data
try {
    $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$id]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$student) {
        header("Location: index.php?msg=error");
        exit();
    }
} catch(PDOException $e) {
    die("Error fetching student: " . $e->getMessage());
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get and sanitize input
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $course = trim($_POST['course'] ?? '');
    
    // Validation
    if (empty($name)) {
        $errors[] = "Name is required";
    }
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    if (empty($course)) {
        $errors[] = "Course is required";
    }
    
    // If no errors, update database using prepared statement
    if (empty($errors)) {
        try {
            $stmt = $conn->prepare("UPDATE students SET name = ?, email = ?, course = ? WHERE id = ?");
            $stmt->execute([$name, $email, $course, $id]);
            header("Location: index.php?msg=updated");
            exit();
        } catch(PDOException $e) {
            $errors[] = "Error updating student: " . $e->getMessage();
        }
    } else {
        // Update student array with posted values for display
        $student['name'] = $name;
        $student['email'] = $email;
        $student['course'] = $course;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student - CRUD Application</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input { width: 100%; padding: 5px; }
        .btn { padding: 8px 15px; margin-right: 5px; text-decoration: none; color: white; border: none; cursor: pointer; }
        .btn-success { background-color: #28a745; }
        .btn-secondary { background-color: #6c757d; }
        .error-list { background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 10px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h1>Edit Student</h1>
    
    <?php if (!empty($errors)): ?>
        <div class="error-list">
            <strong>Please fix the following errors:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="name">Student Name *</label>
                <input type="text" id="name" name="name" 
                       value="<?php echo htmlspecialchars($student['name']); ?>" 
                       placeholder="Enter student name" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" 
                       value="<?php echo htmlspecialchars($student['email']); ?>" 
                       placeholder="Enter email address" required>
            </div>

            <div class="form-group">
                <label for="course">Course *</label>
                <input type="text" id="course" name="course" 
                       value="<?php echo htmlspecialchars($student['course']); ?>" 
                       placeholder="Enter course name" required>
            </div>

            <div>
                <button type="submit" class="btn btn-success">Update Student</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
</body>
</html>
