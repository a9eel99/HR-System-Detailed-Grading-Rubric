<?php
include '../config/db.php';

if(isset($_POST['name'], $_POST['email'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $salary = $_POST['salary'];
    $department_id = !empty($_POST['department_id']) ? $_POST['department_id'] : NULL;

    $stmt = $conn->prepare("INSERT INTO employees (name, email, phone, salary, department_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssdi", $name, $email, $phone, $salary, $department_id);

    if($stmt->execute()){
        header("Location: ../views/view_employees.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
