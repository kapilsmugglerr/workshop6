<?php
// Add Student Page
// Workshop 6: PHP & MySQL CRUD Application
require_once 'db.php';

$errors = [];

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
    
    // If no errors, insert into database using prepared statement
    if (empty($errors)) {
        try {
            $stmt = $conn->prepare("INSERT INTO students (name, email, course) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $course]);
            header("Location: index.php?msg=added");
            exit();
        } catch(PDOException $e) {
            $errors[] = "Error adding student: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student - CRUD Application</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input { width: 100%; padding: 5px; }
        .btn { padding: 8px 15px; margin-right: 5px; text-decoration: none; color: white; border: none; cursor: pointer; }
        .btn-primary { background-color: #007bff; }
        .btn-secondary { background-color: #6c757d; }
        .error-list { background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 10px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h1>Add New Student</h1>
    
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
                       value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" 
                       placeholder="Enter student name" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" 
                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" 
                       placeholder="Enter email address" required>
            </div>

            <div class="form-group">
                <label for="course">Course *</label>
                <input type="text" id="course" name="course" 
                       value="<?php echo htmlspecialchars($_POST['course'] ?? ''); ?>" 
                       placeholder="Enter course name" required>
            </div>

            <div>
                <button type="submit" class="btn btn-primary">Add Student</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
</body>
</html>
