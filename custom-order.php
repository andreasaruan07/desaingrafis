<?php
require_once 'config/database.php';
require_once 'config/session.php';

requireUser();

$conn = getDBConnection();
$error = '';
$success = '';

// Get categories
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories_result = $conn->query($categories_query);

// Get portfolio if portfolio_id is provided
$portfolio_id = $_GET['portfolio_id'] ?? null;
$portfolio = null;
if ($portfolio_id) {
    $stmt = $conn->prepare("SELECT * FROM portfolios WHERE id = ?");
    $stmt->bind_param("i", $portfolio_id);
    $stmt->execute();
    $portfolio = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $user_notes = trim($_POST['user_notes'] ?? '');
    $category_id = $_POST['category_id'] ?? null;
    $budget = $_POST['budget'] ?? null;
    $deadline = $_POST['deadline'] ?? '';
    
    if (empty($title) || empty($description)) {
        $error = 'Judul dan deskripsi wajib diisi!';
    } else {
        $user_id = getCurrentUserId();
        
        // Insert order
        $stmt = $conn->prepare("INSERT INTO custom_orders (user_id, title, description, user_notes, category_id, budget, deadline) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $category_id = !empty($category_id) ? $category_id : null;
        $budget = !empty($budget) ? $budget : null;
        $deadline = !empty($deadline) ? $deadline : null;
        
        $stmt->bind_param("isssdss", $user_id, $title, $description, $user_notes, $category_id, $budget, $deadline);
        
        if ($stmt->execute()) {
            $order_id = $conn->insert_id;
            
            // Handle file uploads
            if (!empty($_FILES['files']['name'][0])) {
                $upload_dir = __DIR__ . '/uploads/orders/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                foreach ($_FILES['files']['name'] as $key => $filename) {
                    if ($_FILES['files']['error'][$key] === UPLOAD_ERR_OK) {
                        $tmp_name = $_FILES['files']['tmp_name'][$key];
                        $file_ext = pathinfo($filename, PATHINFO_EXTENSION);
                        $new_filename = uniqid() . '_' . time() . '.' . $file_ext;
                        $file_path = $upload_dir . $new_filename;
                        
                        if (move_uploaded_file($tmp_name, $file_path)) {
                            $file_stmt = $conn->prepare("INSERT INTO order_files (order_id, file_name, file_path, file_type, uploaded_by) VALUES (?, ?, ?, ?, 'user')");
                            $relative_path = 'orders/' . $new_filename;
                            $file_type = $_FILES['files']['type'][$key];
                            $file_stmt->bind_param("isss", $order_id, $filename, $relative_path, $file_type);
                            $file_stmt->execute();
                            $file_stmt->close();
                        }
                    }
                }
            }
            
            require_once 'config/config.php';
            $success = 'Pesanan custom berhasil dibuat!';
            header('refresh:2;url=' . base_url('user/orders.php'));
        } else {
            $error = 'Terjadi kesalahan saat membuat pesanan!';
        }
        
        $stmt->close();
    }
}

require_once 'config/config.php';
$pageTitle = 'Custom Order';
include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-body p-4">
                <h2 class="card-title mb-4">
                    <i class="bi bi-cart-plus"></i> Custom Order
                </h2>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                
                <?php if ($portfolio): ?>
                    <div class="alert alert-info">
                        <strong>Referensi Portfolio:</strong> <?php echo htmlspecialchars($portfolio['title']); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="title" class="form-label">Judul Pesanan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" 
                               value="<?php echo htmlspecialchars($portfolio['title'] ?? ''); ?>" 
                               <?php echo $portfolio ? 'readonly' : ''; ?> required>
                        <?php if ($portfolio): ?>
                            <small class="text-muted">
                                <i class="bi bi-info-circle"></i> Judul diambil dari referensi portfolio. Gunakan "Catatan Tambahan" untuk modifikasi.
                            </small>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Kategori</label>
                        <select class="form-select" id="category_id" name="category_id" <?php echo $portfolio ? 'disabled' : ''; ?>>
                            <option value="">Pilih Kategori</option>
                            <?php while ($category = $categories_result->fetch_assoc()): ?>
                                <option value="<?php echo $category['id']; ?>" 
                                        <?php echo ($portfolio && $portfolio['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <?php if ($portfolio): ?>
                            <!-- Hidden input to send category_id when select is disabled -->
                            <input type="hidden" name="category_id" value="<?php echo $portfolio['category_id']; ?>">
                            <small class="text-muted">
                                <i class="bi bi-info-circle"></i> Kategori diambil dari referensi portfolio.
                            </small>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi Detail <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="description" name="description" rows="4" required 
                                  <?php echo $portfolio ? 'readonly' : ''; ?>
                                  placeholder="Jelaskan detail kebutuhan desain Anda..."><?php echo htmlspecialchars($portfolio['description'] ?? ''); ?></textarea>
                        <?php if ($portfolio): ?>
                            <small class="text-muted">
                                <i class="bi bi-info-circle"></i> Deskripsi diambil dari referensi portfolio. Gunakan "Catatan Tambahan" untuk instruksi khusus.
                            </small>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="user_notes" class="form-label">
                            Catatan Tambahan <?php echo $portfolio ? '<span class="text-danger">*</span>' : ''; ?>
                        </label>
                        <textarea class="form-control" id="user_notes" name="user_notes" rows="4" 
                                  <?php echo $portfolio ? 'required' : ''; ?>
                                  placeholder="Contoh: Saya ingin logo seperti referensi tapi diganti dengan nama 'Toko Saya', warna biru, dan tambahkan tagline..."></textarea>
                        <small class="text-muted">
                            <?php if ($portfolio): ?>
                                <strong>Wajib diisi!</strong> Jelaskan modifikasi atau instruksi khusus yang Anda inginkan dari referensi portfolio di atas.
                            <?php else: ?>
                                Tambahkan instruksi khusus atau permintaan modifikasi
                            <?php endif; ?>
                        </small>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="budget" class="form-label">Budget (Rp)</label>
                            <input type="number" class="form-control" id="budget" name="budget" min="0" step="1000"
                                   value="<?php echo $portfolio['price'] ?? ''; ?>">
                            <?php if ($portfolio && $portfolio['price']): ?>
                                <small class="text-muted">
                                    <i class="bi bi-info-circle"></i> Harga referensi: Rp <?php echo number_format($portfolio['price'], 0, ',', '.'); ?>
                                </small>
                            <?php endif; ?>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="deadline" class="form-label">Deadline</label>
                            <input type="date" class="form-control" id="deadline" name="deadline" 
                                   min="<?php echo date('Y-m-d'); ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">File Referensi (Opsional)</label>
                        <div class="file-upload-area">
                            <i class="bi bi-cloud-upload" style="font-size: 3rem; color: #6c757d;"></i>
                            <p class="mt-2">Drag & drop file di sini atau klik untuk memilih</p>
                            <input type="file" class="form-control mt-3" name="files[]" multiple 
                                   accept="image/*,.pdf,.doc,.docx,.psd,.ai">
                            <div class="file-list mt-3"></div>
                        </div>
                        <small class="text-muted">Format: JPG, PNG, PDF, DOC, PSD, AI (Max 5MB per file)</small>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?php echo base_url('portfolio.php'); ?>" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary btn-custom">
                            <i class="bi bi-check-circle"></i> Submit Order
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$conn->close();
include 'includes/footer.php';
?>

