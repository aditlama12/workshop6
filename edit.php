<?php
include("db.php");
$id = $_GET['id'];
$sql = "SELECT * FROM students WHERE id=:id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id',$id);
$stmt->execute();
$student = $stmt->fetch(PDO::FETCH_ASSOC);
if ($_SERVER["REQUEST_METHOD"]=="POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $sql = "UPDATE students SET name=:name,email=:email,course=:course WHERE id=:id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':name',$name);
    $stmt->bindParam(':email',$email);
    $stmt->bindParam(':course',$course);
    $stmt->bindParam(':id',$id);
    if ($stmt->execute()) {
        echo "Student updated! Redirecting...";
        header("Location: index.php");
        exit;
    } else {
        echo "Error updating student.";
    }
}
?>
<html>
<head>
<title>Edit Student</title>
</head>
<body>
<h2>Edit Student</h2>
<form method="post">
    Name: <input type="text" name="name" value="<?php echo $student['name']; ?>" required><br><br>
    Email: <input type="email" name="email" value="<?php echo $student['email']; ?>" required><br><br>
    Course: <input type="text" name="course" value="<?php echo $student['course']; ?>" required><br><br>
    <button type="submit">Update</button>
</form>
</body>
</html>
