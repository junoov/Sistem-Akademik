<?php
// ================================================
// NOTIFICATION.PHP - Komponen Notifikasi
// ================================================

// Ambil notifikasi dari session
$notification_success = isset($_SESSION['success']) ? $_SESSION['success'] : '';
$notification_error = isset($_SESSION['error']) ? $_SESSION['error'] : '';

// Hapus notifikasi setelah ditampilkan
unset($_SESSION['success']);
unset($_SESSION['error']);
?>

<?php if ($notification_success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        ✅
        <?php echo $notification_success; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($notification_error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        ❌
        <?php echo $notification_error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>