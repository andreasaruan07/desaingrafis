<?php
require_once '../config/database.php';
require_once '../config/session.php';

requireUser();

$conn = getDBConnection();
$user_id = getCurrentUserId();
$success = '';
$error = '';

// Handle order cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_order'])) {
    $order_id = $_POST['order_id'] ?? 0;
    
    // Verify order belongs to user and is still pending
    $check_stmt = $conn->prepare("SELECT status FROM custom_orders WHERE id = ? AND user_id = ?");
    $check_stmt->bind_param("ii", $order_id, $user_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    $order = $result->fetch_assoc();
    $check_stmt->close();
    
    if ($order && $order['status'] === 'pending') {
        $cancel_stmt = $conn->prepare("UPDATE custom_orders SET status = 'cancelled' WHERE id = ? AND user_id = ?");
        $cancel_stmt->bind_param("ii", $order_id, $user_id);
        
        if ($cancel_stmt->execute()) {
            $success = 'Pesanan berhasil dibatalkan!';
        } else {
            $error = 'Gagal membatalkan pesanan!';
        }
        $cancel_stmt->close();
    } else {
        $error = 'Pesanan tidak dapat dibatalkan. Hanya pesanan dengan status "Pending" yang dapat dibatalkan.';
    }
}

// Get all orders (exclude cancelled orders)
$orders_query = "SELECT o.*, c.name as category_name 
                 FROM custom_orders o 
                 LEFT JOIN categories c ON o.category_id = c.id 
                 WHERE o.user_id = ? AND o.status != 'cancelled'
                 ORDER BY o.created_at DESC";
$stmt = $conn->prepare($orders_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders_result = $stmt->get_result();
$stmt->close();

require_once '../config/config.php';
$pageTitle = 'Pesanan Saya';
include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-12">
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($success); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="d-flex justify-content-between align-items-center">
            <h2><i class="bi bi-list-ul"></i> Pesanan Saya</h2>
            <a href="<?php echo base_url('custom-order.php'); ?>" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Buat Pesanan Baru
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <?php if ($orders_result->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Judul</th>
                                    <th>Kategori</th>
                                    <th>Budget</th>
                                    <th>Deadline</th>
                                    <th>Status</th>
                                    <th>Tanggal Dibuat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($order = $orders_result->fetch_assoc()): ?>
                                    <tr>
                                        <td>#<?php echo $order['id']; ?></td>
                                        <td><?php echo htmlspecialchars($order['title']); ?></td>
                                        <td><?php echo htmlspecialchars($order['category_name'] ?? '-'); ?></td>
                                        <td><?php echo $order['budget'] ? 'Rp ' . number_format($order['budget'], 0, ',', '.') : '-'; ?></td>
                                        <td><?php echo $order['deadline'] ? date('d/m/Y', strtotime($order['deadline'])) : '-'; ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $order['status']; ?>">
                                                <?php 
                                                $status_labels = [
                                                    'pending' => 'Pending',
                                                    'in_progress' => 'Dalam Proses',
                                                    'completed' => 'Selesai',
                                                    'cancelled' => 'Dibatalkan'
                                                ];
                                                echo $status_labels[$order['status']] ?? $order['status'];
                                                ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                                        <td>
                                            <a href="<?php echo base_url('user/order-detail.php?id=' . $order['id']); ?>" class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i> Detail
                                            </a>
                                            <?php if ($order['status'] === 'pending'): ?>
                                                <button type="button" class="btn btn-sm btn-danger" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#cancelModal<?php echo $order['id']; ?>">
                                                    <i class="bi bi-x-circle"></i> Batal
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info text-center">
                        <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                        <p class="mt-3">Belum ada pesanan. <a href="<?php echo base_url('custom-order.php'); ?>" class="btn btn-primary btn-sm mt-2">Buat pesanan sekarang</a></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Cancel Modals -->
<?php 
$orders_result->data_seek(0); // Reset pointer to beginning
while ($order = $orders_result->fetch_assoc()): 
    if ($order['status'] === 'pending'):
?>
<div class="modal fade" id="cancelModal<?php echo $order['id']; ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Pembatalan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin membatalkan pesanan ini?</p>
                <p><strong>Judul:</strong> <?php echo htmlspecialchars($order['title']); ?></p>
                <p class="text-muted">Pesanan yang sudah dibatalkan tidak dapat dikembalikan.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tidak</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="cancel_order" value="1">
                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                    <button type="submit" class="btn btn-danger">Ya, Batalkan</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php 
    endif;
endwhile; 
?>

<?php
$conn->close();
include '../includes/footer.php';
?>

