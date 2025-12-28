<?php
require_once "db.php";

if(isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch student info
    $stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
    $stmt->close();
}

// Update student info
if(isset($_POST['update'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course']);

    $stmt = $conn->prepare("UPDATE students SET name=?, email=?, course=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $email, $course, $id);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    header("Location: displayStudent.php");
    exit;
}
?>

<h2>Edit Student</h2>
<body>
    <link rel="stylesheet" href="style.css">
</body>
<form method="post" action="">
    <label>Name:</label><br>
    <input type="text" name="name" value="<?= $student['name'] ?>" required><br>
    <label>Email:</label><br>
    <input type="email" name="email" value="<?= $student['email'] ?>" required><br>
    <label>Course:</label><br>
    <input type="text" name="course" value="<?= $student['course'] ?>" required><br>
    <input type="submit" name="update" value="Update Student">
</form>

<a href="displayStudent.php">Back to Students List</a>
