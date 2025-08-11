<?php
require_once '../includes/db.php';

$fullname = 'Admin';
$email = 'admin@example.com';
$password = password_hash('admin123', PASSWORD_DEFAULT);
$role = 'admin';

$stmt = $conn->prepare("INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $fullname, $email, $password, $role);

if ($stmt->execute()) {
    echo "✅ Admin created: $email / admin123";
} else {
    echo "❌ Error: " . $stmt->error;
}
