<?php
include '../config/db.php';

if(isset($_POST['status'])){
    $statuses = $_POST['status'];
    $today = date('Y-m-d');

    foreach($statuses as $employee_id => $status){
        $check = $conn->prepare("SELECT id FROM attendance WHERE employee_id=? AND attendance_date=?");
        $check->bind_param("is", $employee_id, $today);
        $check->execute();
        $check->store_result();

        if($check->num_rows == 0){
            $stmt = $conn->prepare("INSERT INTO attendance (employee_id, attendance_date, status) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $employee_id, $today, $status);
            $stmt->execute();
            $stmt->close();
        }
        $check->close();
    }

    header("Location: ../views/view_attendance.php");
    exit();
}
?>
