<?php
include '../config/db.php';

if(isset($_POST['id'], $_POST['name'], $_POST['email'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $salary = $_POST['salary'];
    $department_id = $_POST['department_id']; 

    $stmt = $conn->prepare("
        UPDATE employees SET name=?, email=?, phone=?, salary=?, department_id=? WHERE id=?
    ");
    $stmt->bind_param("ssssii", $name, $email, $phone, $salary, $department_id, $id);

    if($stmt->execute()){
        header("Location: ../views/view_employees.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
