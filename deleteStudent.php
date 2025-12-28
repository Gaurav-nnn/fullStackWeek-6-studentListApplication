<?php
require_once "db.php"; // include your database connection

if(isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepared statement to delete
    $stmt = $conn->prepare("DELETE FROM students WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $stmt->close();
    $conn->close();

    // Redirect back to student list
    header("Location: displayStudent.php");
    exit;
}
?>
