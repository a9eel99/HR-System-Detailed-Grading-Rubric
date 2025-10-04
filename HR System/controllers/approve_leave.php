<?php
session_start();
include __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../views/login.php');
    exit();
} 

$leave_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($leave_id <= 0 || !in_array($action, ['approve', 'reject'])) {
    $_SESSION['error'] = 'طلب غير صالح';
    header('Location: ../views/view_leave_requests.php');
    exit();
}

$new_status = ($action == 'approve') ? 'approved' : 'rejected';

$stmt = $conn->prepare("UPDATE leaves SET status = ? WHERE id = ?");
$stmt->bind_param("si", $new_status, $leave_id);

if ($stmt->execute()) {
    if ($action == 'approve') {
        $_SESSION['success'] = 'تم قبول طلب الإجازة بنجاح';
    } else {
        $_SESSION['success'] = 'تم رفض طلب الإجازة';
    }
} else {
    $_SESSION['error'] = 'حدث خطأ أثناء معالجة الطلب';
}

$stmt->close();
$conn->close();

header('Location: ../views/view_leave_requests.php');
exit();
?>