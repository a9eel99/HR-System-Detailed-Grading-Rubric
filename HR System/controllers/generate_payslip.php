<?php
include '../config/db.php';

$month = date('m');
$year = date('Y');

$employees = $conn->query("SELECT id, salary FROM employees");

while($emp = $employees->fetch_assoc()){
    $emp_id = $emp['id'];
    $salary = $emp['salary'];

    $check = $conn->prepare("SELECT id FROM payslips WHERE employee_id=? AND month=? AND year=?");
    $check->bind_param("iii", $emp_id, $month, $year);
    $check->execute();
    $check->store_result();

    if($check->num_rows == 0){
        $stmt = $conn->prepare("INSERT INTO payslips (employee_id, month, year, basic_salary) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiid", $emp_id, $month, $year, $salary);
        $stmt->execute();
        $stmt->close();
    }
    $check->close();
}

header("Location: ../views/view_payslip.php");
exit();
?>
