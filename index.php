<?php
include("db.php");
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $sql = "INSERT INTO students (name,email,course) VALUES (:name,:email,:course)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':name',$name);
    $stmt->bindParam(':email',$email);
    $stmt->bindParam(':course',$course);
    if ($stmt->execute()) {
        echo "Student added!<br>";
    } else {
        echo "Error adding student.<br>";
    }
}
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM students WHERE id=:id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id',$id);
    if ($stmt->execute()) {
        echo "Student deleted.<br>";
    }
}
$sql = "SELECT * FROM students";
$stmt = $conn->query($sql);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<html>
<head>
    <title>Student Manager</title>
    <!-- Link external stylesheet -->
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<div class="container">
    <h2>Add Student</h2>
    <form method="post" class="form">
        <label>Name:</label>
        <input type="text" name="name" required>
        <label>Email:</label>
        <input type="email" name="email" required>
        <label>Course:</label>
        <input type="text" name="course" required>
        <button type="submit" name="add">Add</button>
    </form>

    <h2>Student List</h2>
    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Action</th>
        </tr>
        <?php foreach ($students as $s): ?>
            <tr>
                <td><?php echo $s['id']; ?></td>
                <td><?php echo $s['name']; ?></td>
                <td><?php echo $s['email']; ?></td>
                <td><?php echo $s['course']; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $s['id']; ?>">Edit</a> | 
                    <a href="index.php?delete=<?php echo $s['id']; ?>" onclick="return confirm('Delete?');">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>
