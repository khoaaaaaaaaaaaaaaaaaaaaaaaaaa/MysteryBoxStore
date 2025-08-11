<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';

$errorMessage = "";

// Handle POST login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Chuẩn bị câu lệnh SQL
    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $user = $res->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            echo "<script>
                document.addEventListener('DOMContentLoaded', () => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Welcome back!',
                        text: 'Login successful. Redirecting...',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = 'profile.php';
                    });
                });
            </script>";
        } else {
            $errorMessage = "Incorrect password.";
        }
    } else {
        $errorMessage = "No user found with this email.";
    }
}
?>

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="col-md-6">
        <div class="card bg-dark text-white shadow border-0 p-4">
            <h2 class="text-center mb-3">Login to Your Account</h2>
            <p class="text-center text-secondary mb-4">Access your mystery world!</p>

            <form method="POST" id="loginForm">
                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" class="form-control bg-dark text-white border-secondary" id="email" name="email" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control bg-dark text-white border-secondary" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-outline-light w-100">Login</button>
            </form>

            <div class="text-center mt-3">
                <small class="text-secondary">Don't have an account?
                    <a href="register.php" class="text-info">Sign up</a>
                </small>
            </div>
        </div>
    </div>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (!empty($errorMessage)): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    Swal.fire({
        icon: 'error',
        title: 'Login Failed',
        text: '<?= $errorMessage ?>'
    });
});
</script>
<?php endif; ?>

<script>
// JS form validation
document.getElementById('loginForm').addEventListener('submit', function (e) {
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value.trim();

    if (email === '' || password === '') {
        e.preventDefault();
        Swal.fire({
            icon: 'error',
            title: 'Missing Fields',
            text: 'Please enter both email and password.'
        });
        return;
    }

    if (password.length < 6) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Weak Password',
            text: 'Password must be at least 6 characters.'
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>
