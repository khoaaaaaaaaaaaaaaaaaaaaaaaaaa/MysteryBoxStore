<?php
require 'includes/db.php';

$fullname = 'Admin';
$email = 'admin@example.com';
$password = 'admin123';
$role = 'admin';

// Băm mật khẩu
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Kiểm tra tồn tại
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {
    echo "⚠️ Admin already exists.";
} else {
    $stmt = $conn->prepare("INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $fullname, $email, $hashed, $role);
    if ($stmt->execute()) {
        echo "✅ Admin created successfully.<br>";
        echo "Login with email: <strong>$email</strong> and password: <strong>$password</strong>";
    } else {
        echo "❌ Error: " . $stmt->error;
    }
}
?>
