<?php
include '../config/db.php';

if(!isset($_GET['id'])) exit("No ID specified");

$id = $_GET['id'];
$stmt = $conn->prepare("DELETE FROM employees WHERE id=?");
$stmt->bind_param("i", $id);
if($stmt->execute()){
    header("Location: ../views/view_employees.php");
    exit();
} else {
    echo "Error: " . $stmt->error;
}
?>
