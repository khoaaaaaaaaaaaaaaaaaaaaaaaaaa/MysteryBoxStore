<?php
require_once '../includes/db.php';
require_once '../includes/auth.php'; // Chặn nếu không phải admin

// Xóa người dùng
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $userId = $_GET['delete'];

    // Không cho admin tự xóa chính mình
    if ($userId != $_SESSION['admin_id']) {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
    }

    header("Location: users.php");
    exit;
}

// Lấy danh sách người dùng
$result = $conn->query("SELECT id, fullname, email, role, created_at FROM users ORDER BY id DESC");
?>

<?php include 'includes/admin_header.php'; ?>

<div class="container text-white my-5">
    <h2>👥 User Management</h2>
    <table class="table table-dark table-bordered table-hover mt-4">
        <thead class="table-secondary text-dark">
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Joined</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($user = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><?= htmlspecialchars($user['fullname']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td>
                        <?= $user['role'] === 'admin' ? '<span class="badge bg-warning text-dark">Admin</span>' : 'User' ?>
                    </td>
                    <td><?= $user['created_at'] ?></td>
                    <td>
                        <?php if ($user['role'] !== 'admin'): ?>
                            <button onclick="confirmDelete(<?= $user['id'] ?>)" class="btn btn-sm btn-danger">🗑️ Delete</button>
                        <?php else: ?>
                            <span class="text-muted">N/A</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- SweetAlert2 Confirm Delete -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmDelete(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This user will be permanently deleted!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#888',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'users.php?delete=' + id;
        }
    });
}
</script>

<?php include '../includes/footer.php'; ?>
