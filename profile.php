<?php
session_start();
include 'includes/header.php';

// Redirect nếu chưa đăng nhập
if (!isset($_SESSION['user_id'])) {
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "<script>
        document.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
                icon: 'info',
                title: 'Access Denied',
                text: 'You must be logged in to view your profile.',
                confirmButtonText: 'Login Now'
            }).then(() => {
                window.location.href = 'login.php';
            });
        });
    </script>";
    exit;
}

// Hàm che email
function maskEmail($email) {
    $atPos = strpos($email, '@');
    if ($atPos === false) return $email;

    $namePart = substr($email, 0, $atPos);
    $domain = substr($email, $atPos);

    if (strlen($namePart) <= 2) {
        $masked = str_repeat('*', strlen($namePart));
    } else {
        $masked = substr($namePart, 0, 1)
                . str_repeat('*', strlen($namePart) - 2)
                . substr($namePart, -1);
    }

    return $masked . $domain;
}
?>

<div class="container text-white my-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card bg-dark text-white shadow-lg p-4">
                <div class="card-body text-center">
                    <h2 class="card-title mb-3">Hello, <?= htmlspecialchars($_SESSION['name']) ?> 👋</h2>
                    <p class="lead">Welcome to your profile dashboard.</p>
                    <hr class="bg-secondary">
                    <div class="text-start mt-4">
                        <p><strong>User ID:</strong> <?= $_SESSION['user_id'] ?></p>
                        <p><strong>Full Name:</strong> <?= htmlspecialchars($_SESSION['name']) ?></p>
                        <p><strong>Email:</strong> <?= isset($_SESSION['email']) ? htmlspecialchars(maskEmail($_SESSION['email'])) : 'N/A' ?></p>
                        <p><strong>Status:</strong> Logged in</p>
                    </div>
                    <a href="logout.php" class="btn btn-outline-light mt-4 w-100">Logout</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
