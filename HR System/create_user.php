<?php
include 'config/db.php'; 

$username = 'testuser2';
$hash = '$2y$10$UP6P7/8msPc22t7tmk1RnOvaO2ujE76VLeHAApBof.Z5E6eOpWWOS';
$role = 'admin';

$stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $hash, $role);

if ($stmt->execute()) {
    echo "User created: $username";
} else {
    echo "Error: " . $stmt->error;
}
$stmt->close();
$conn->close();
?>
