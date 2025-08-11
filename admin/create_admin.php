<?php
require_once '../includes/db.php';

$name = 'Admin';
$email = 'admin@example.com';
$password = password_hash('admin123', PASSWORD_DEFAULT);
$role = 'admin';

$stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
if (!$stmt) {
    die("SQL error: " . $conn->error);
}
$stmt->bind_param("ssss", $name, $email, $password, $role);

if ($stmt->execute()) {
    echo "✅ Admin created: $email / admin123";
} else {
    echo "❌ Error: " . $stmt->error;
}
