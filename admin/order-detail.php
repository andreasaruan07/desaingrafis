<?php
require_once '../config/database.php';
require_once '../config/session.php';
require_once '../config/config.php';

requireAdmin();

$conn = getDBConnection();
$error = '';
$success = '';
$order_id = $_GET['id'] ?? 0;

// Get order details
$order_query = "SELECT o.*, u.full_name as user_name, u.email as user_email, c.name as category_name 
                FROM custom_orders o 
                LEFT JOIN users u ON o.user_id = u.id 
                LEFT JOIN categories c ON o.category_id = c.id 
                WHERE o.id = ?";
$stmt = $conn->prepare($order_query);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$order) {
    header('Location: ' . base_url('admin/orders.php'));
    exit();
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $new_status = $_POST['status'] ?? '';
    $admin_notes = trim($_POST['admin_notes'] ?? '');
    
    $stmt = $conn->prepare("UPDATE custom_orders SET status = ?, admin_notes = ? WHERE id = ?");
    $stmt->bind_param("ssi", $new_status, $admin_notes, $order_id);
    
    if ($stmt->execute()) {
        $success = 'Status pesanan berhasil diupdate!';
        $stmt->close();
        
        // Refresh order data
        $stmt = $conn->prepare($order_query);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $order = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    } else {
        $error = 'Gagal mengupdate status!';
        $stmt->close();
    }
}

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_file'])) {
    if (!empty($_FILES['file']['name']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = __DIR__ . '/../uploads/orders/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $filename = $_FILES['file']['name'];
        $file_ext = pathinfo($filename, PATHINFO_EXTENSION);
        $new_filename = uniqid() . '_' . time() . '.' . $file_ext;
        $file_path = $upload_dir . $new_filename;
        
        if (move_uploaded_file($_FILES['file']['tmp_name'], $file_path)) {
            $file_stmt = $conn->prepare("INSERT INTO order_files (order_id, file_name, file_path, file_type, uploaded_by) VALUES (?, ?, ?, ?, 'admin')");
            $relative_path = 'orders/' . $new_filename;
            $file_type = $_FILES['file']['type'];
            $file_stmt->bind_param("isss", $order_id, $filename, $relative_path, $file_type);
            $file_stmt->execute();
            $file_stmt->close();
            
            $success = 'File berhasil diupload!';
        } else {
            $error = 'Gagal mengupload file!';
        }
    }
}

// Get order files
$files_query = "SELECT * FROM order_files WHERE order_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($files_query);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$files_result = $stmt->get_result();
$stmt->close();

$pageTitle = 'Detail Pesanan';
include '../includes/header.php';
?>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-file-text"></i> Detail Pesanan #<?php echo $order['id']; ?></h5>
                <a href="<?php echo base_url('admin/orders.php'); ?>" class="btn btn-sm btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6>Informasi Pesanan</h6>
                        <table class="table table-bordered">
                            <tr>
                                <th width="40%">User</th>
                                <td><?php echo htmlspecialchars($order['user_name']); ?> (<?php echo htmlspecialchars($order['user_email']); ?>)</td>
                            </tr>
                            <tr>
                                <th>Judul</th>
                                <td><?php echo htmlspecialchars($order['title']); ?></td>
                            </tr>
                            <tr>
                                <th>Kategori</th>
                                <td><?php echo htmlspecialchars($order['category_name'] ?? '-'); ?></td>
                            </tr>
                            <tr>
                                <th>Budget</th>
                                <td><?php echo $order['budget'] ? 'Rp ' . number_format($order['budget'], 0, ',', '.') : '-'; ?></td>
                            </tr>
                            <tr>
                                <th>Deadline</th>
                                <td><?php echo $order['deadline'] ? date('d/m/Y', strtotime($order['deadline'])) : '-'; ?></td>
                            </tr>
                            <tr>
                                <th>Status</th>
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
                            </tr>
                            <tr>
                                <th>Tanggal Dibuat</th>
                                <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>Deskripsi</h6>
                        <div class="border p-3 rounded mb-3">
                            <p><?php echo nl2br(htmlspecialchars($order['description'])); ?></p>
                        </div>
                        
                        <?php if (!empty($order['user_notes'])): ?>
                            <h6>Catatan User</h6>
                            <div class="border p-3 rounded" style="background-color: #fff3cd;">
                                <p class="mb-0"><i class="bi bi-sticky"></i> <?php echo nl2br(htmlspecialchars($order['user_notes'])); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Update Status Form -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0"><i class="bi bi-gear"></i> Update Status</h6>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <input type="hidden" name="update_status" value="1">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="in_progress" <?php echo $order['status'] === 'in_progress' ? 'selected' : ''; ?>>Dalam Proses</option>
                                        <option value="completed" <?php echo $order['status'] === 'completed' ? 'selected' : ''; ?>>Selesai</option>
                                        <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Dibatalkan</option>
                                    </select>
                                </div>
                                <div class="col-md-8 mb-3">
                                    <label for="admin_notes" class="form-label">Catatan Admin</label>
                                    <textarea class="form-control" id="admin_notes" name="admin_notes" rows="2"><?php echo htmlspecialchars($order['admin_notes'] ?? ''); ?></textarea>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Update Status
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Upload File Form -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0"><i class="bi bi-cloud-upload"></i> Upload File</h6>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="" enctype="multipart/form-data">
                            <input type="hidden" name="upload_file" value="1">
                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <input type="file" class="form-control" name="file" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="bi bi-upload"></i> Upload
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Files List -->
                <div class="row">
                    <div class="col-md-12">
                        <h6>File</h6>
                        <?php if ($files_result->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Nama File</th>
                                            <th>Diupload Oleh</th>
                                            <th>Tanggal</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($file = $files_result->fetch_assoc()): ?>
                                            <tr>
                                                <td>
                                                    <i class="bi bi-file-earmark"></i> 
                                                    <?php echo htmlspecialchars($file['file_name']); ?>
                                                </td>
                                                <td><?php echo $file['uploaded_by'] === 'admin' ? 'Admin' : 'User'; ?></td>
                                                <td><?php echo date('d/m/Y H:i', strtotime($file['created_at'])); ?></td>
                                                <td>
                                                    <a href="<?php echo upload_url(htmlspecialchars($file['file_path'])); ?>" 
                                                       target="_blank" class="btn btn-sm btn-primary">
                                                        <i class="bi bi-download"></i> Download
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">Belum ada file yang diupload.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$conn->close();
include '../includes/footer.php';
?>


