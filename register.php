<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';

$error = "";
$success = "";

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirmPassword'];

    // Check if email exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $error = "This email is already registered.";
    } else {
        if ($password === $confirm) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
if (!$stmt) {
    die("SQL error: " . $conn->error);
}
$stmt->bind_param("sss", $name, $email, $hashed);

            if ($stmt->execute()) {
                $success = "Registration successful! Redirecting to login...";
                echo "<script>
                    document.addEventListener('DOMContentLoaded', () => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Welcome!',
                            text: '$success',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = 'login.php';
                        });
                    });
                </script>";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        } else {
            $error = "Passwords do not match.";
        }
    }
}
?>

<div class="container d-flex align-items-center justify-content-center min-vh-100">
    <div class="col-md-6">
        <div class="card bg-dark text-white shadow-lg border-0 p-4">
            <h2 class="text-center mb-3">Create an Account</h2>
            <p class="text-center text-secondary">Join the Mystery Box Store today</p>

            <form method="POST" id="registerForm">
                <div class="mb-3">
                    <label for="fullname" class="form-label">Full Name</label>
                    <input type="text" class="form-control bg-dark text-white border-secondary" id="fullname" name="fullname" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" class="form-control bg-dark text-white border-secondary" id="email" name="email" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control bg-dark text-white border-secondary" id="password" name="password" required>
                </div>
                <div class="mb-3">
                    <label for="confirmPassword" class="form-label">Confirm Password</label>
                    <input type="password" class="form-control bg-dark text-white border-secondary" id="confirmPassword" name="confirmPassword" required>
                </div>
                <button type="submit" class="btn btn-outline-light w-100">Register</button>
            </form>

            <div class="text-center mt-3">
                <small class="text-secondary">Already have an account?
                    <a href="login.php" class="text-info">Login</a>
                </small>
            </div>
        </div>
    </div>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if (!empty($error)): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    Swal.fire({
        icon: 'error',
        title: 'Registration Failed',
        text: '<?= $error ?>'
    });
});
</script>
<?php endif; ?>

<!-- Client-side password match -->
<script>
document.getElementById('registerForm').addEventListener('submit', function (e) {
    const password = document.getElementById('password').value.trim();
    const confirm = document.getElementById('confirmPassword').value.trim();

    if (password !== confirm) {
        e.preventDefault();
        Swal.fire({
            icon: 'error',
            title: 'Password Mismatch',
            text: 'Make sure both passwords match.'
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>
