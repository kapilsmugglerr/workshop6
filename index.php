<?php
// Main page - Display all students
// Workshop 6: PHP & MySQL CRUD Application
require_once 'db.php';

// Fetch all students from database
try {
    $stmt = $conn->prepare("SELECT * FROM students ORDER BY id DESC");
    $stmt->execute();
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Error fetching students: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List - CRUD Application</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; text-align: left; border: 1px solid #ddd; }
        th { background-color: #f2f2f2; }
        .btn { padding: 5px 10px; margin: 2px; text-decoration: none; color: white; }
        .btn-primary { background-color: #007bff; }
        .btn-success { background-color: #28a745; }
        .btn-danger { background-color: #dc3545; }
        .message { padding: 10px; margin-bottom: 10px; }
        .success { background-color: #d4edda; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <h1>Student List Management</h1>
    
    <?php
    // Display success/error messages
    if (isset($_GET['msg'])) {
            if ($_GET['msg'] == 'added') {
                echo '<div class="message success">✓ Student added successfully!</div>';
            } elseif ($_GET['msg'] == 'updated') {
                echo '<div class="message success">✓ Student updated successfully!</div>';
            } elseif ($_GET['msg'] == 'deleted') {
                echo '<div class="message success">✓ Student deleted successfully!</div>';
            } elseif ($_GET['msg'] == 'error') {
                echo '<div class="message error">✗ An error occurred. Please try again.</div>';
            }
        }
    ?>

    <div>
        <a href="add_student.php" class="btn btn-primary">Add New Student</a>
    </div>
    <br>

    <?php if (count($students) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $student): ?>
                <tr>
                    <td><?php echo htmlspecialchars($student['id']); ?></td>
                    <td><?php echo htmlspecialchars($student['name']); ?></td>
                    <td><?php echo htmlspecialchars($student['email']); ?></td>
                    <td><?php echo htmlspecialchars($student['course']); ?></td>
                    <td>
                        <a href="edit_student.php?id=<?php echo $student['id']; ?>" class="btn btn-success">Edit</a>
                        <a href="delete_student.php?id=<?php echo $student['id']; ?>" 
                           class="btn btn-danger" 
                           onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
    <div>
        <p>No students found. Click "Add New Student" to add your first student.</p>
    </div>
    <?php endif; ?>
</body>
</html>
