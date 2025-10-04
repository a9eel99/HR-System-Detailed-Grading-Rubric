<?php
include '../config/db.php';

if(isset($_POST['name'])){
    $name = $_POST['name'];

    $stmt = $conn->prepare("INSERT INTO departments (name) VALUES (?)");
    $stmt->bind_param("s", $name);

    if($stmt->execute()){
        header("Location: ../views/view_departments.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
