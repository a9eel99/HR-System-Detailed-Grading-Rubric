<?php
include '../config/db.php';
session_start();

if(isset($_POST['leave_date'], $_POST['reason'])){
    $employee_id = $_SESSION['user_id'];
    $leave_date = $_POST['leave_date'];
    $reason = $_POST['reason'];

    $stmt = $conn->prepare("INSERT INTO leaves (employee_id, leave_date, reason) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $employee_id, $leave_date, $reason);

    if($stmt->execute()){
        header("Location: ../views/view_leave_requests.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>