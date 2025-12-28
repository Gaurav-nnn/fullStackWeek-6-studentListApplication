<?php
require_once "db.php";

if(isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course']);

    $stmt = $conn->prepare("INSERT INTO students (name, email, course) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $course);

    if($stmt->execute()) {
        echo "Student added successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>

<h2>Add Student</h2>
<form method="post" action="">
    <label>Name:</label><br>
    <input type="text" name="name" required><br>
    <label>Email:</label><br>
    <input type="email" name="email" required><br>
    <label>Course:</label><br>
    <input type="text" name="course" required><br>
    <input type="submit" name="submit" value="Add Student">
</form>
<body>
    <link rel="stylesheet" href="style.css">
</body>

<br>
<a href="displayStudent.php">View All Students</a>
<br>
<a href="index.php">Back to Home</a>
