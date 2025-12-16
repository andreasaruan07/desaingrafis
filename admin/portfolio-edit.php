<?php
require_once '../config/database.php';
require_once '../config/session.php';
require_once '../config/config.php';

requireAdmin();

$conn = getDBConnection();
$error = '';
$success = '';
$portfolio_id = $_GET['id'] ?? 0;

// Get portfolio data
$stmt = $conn->prepare("SELECT * FROM portfolios WHERE id = ?");
$stmt->bind_param("i", $portfolio_id);
$stmt->execute();
$portfolio = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$portfolio) {
    header('Location: ' . base_url('admin/portfolios.php'));
    exit();
}

// Get categories
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories_result = $conn->query($categories_query);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category_id = $_POST['category_id'] ?? null;
    $price = $_POST['price'] ?? null;
    $status = $_POST['status'] ?? 'active';
    
    if (empty($title)) {
        $error = 'Judul portfolio wajib diisi!';
    } else {
        $category_id = !empty($category_id) ? $category_id : null;
        $price = !empty($price) ? $price : null;
        
        $image_name = $portfolio['image']; // Keep existing image
        
        // Handle image upload if new image is provided
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = __DIR__ . '/../uploads/';
            
            $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (in_array($file_ext, $allowed_exts)) {
                // Delete old image
                if ($portfolio['image'] && file_exists($upload_dir . $portfolio['image'])) {
                    unlink($upload_dir . $portfolio['image']);
                }
                
                $image_name = uniqid() . '_' . time() . '.' . $file_ext;
                $upload_path = $upload_dir . $image_name;
                
                if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    $error = 'Gagal mengupload gambar!';
                    $image_name = $portfolio['image']; // Revert to old image
                }
            } else {
                $error = 'Format gambar tidak didukung!';
            }
        }
        
        if (empty($error)) {
            // Update portfolio
            $stmt = $conn->prepare("UPDATE portfolios SET title = ?, description = ?, category_id = ?, image = ?, price = ?, status = ? WHERE id = ?");
            $stmt->bind_param("ssisdsi", $title, $description, $category_id, $image_name, $price, $status, $portfolio_id);
            
            if ($stmt->execute()) {
                $success = 'Portfolio berhasil diupdate!';
                header('refresh:2;url=' . base_url('admin/portfolios.php'));
            } else {
                $error = 'Terjadi kesalahan saat mengupdate portfolio!';
            }
            
            $stmt->close();
        }
    }
    
    // Refresh portfolio data
    $stmt = $conn->prepare("SELECT * FROM portfolios WHERE id = ?");
    $stmt->bind_param("i", $portfolio_id);
    $stmt->execute();
    $portfolio = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

$pageTitle = 'Edit Portfolio';
include '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-pencil"></i> Edit Portfolio</h5>
                <a href="<?php echo base_url('admin/portfolios.php'); ?>" class="btn btn-sm btn-secondary">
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
                
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="title" class="form-label">Judul <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" 
                               value="<?php echo htmlspecialchars($portfolio['title']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="description" name="description" rows="4"><?php echo htmlspecialchars($portfolio['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Kategori</label>
                        <select class="form-select" id="category_id" name="category_id">
                            <option value="">Pilih Kategori</option>
                            <?php 
                            $categories_result->data_seek(0);
                            while ($category = $categories_result->fetch_assoc()): ?>
                                <option value="<?php echo $category['id']; ?>" 
                                        <?php echo ($portfolio['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label">Harga (Rp)</label>
                            <input type="number" class="form-control" id="price" name="price" 
                                   value="<?php echo $portfolio['price'] ?? ''; ?>" min="0" step="1000">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="active" <?php echo $portfolio['status'] === 'active' ? 'selected' : ''; ?>>Aktif</option>
                                <option value="inactive" <?php echo $portfolio['status'] === 'inactive' ? 'selected' : ''; ?>>Tidak Aktif</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Gambar</label>
                        <?php if ($portfolio['image']): ?>
                            <div class="mb-2">
                                <img src="<?php echo upload_url(htmlspecialchars($portfolio['image'])); ?>" 
                                     alt="Current image" 
                                     style="max-width: 200px; max-height: 200px; border-radius: 4px;">
                            </div>
                        <?php endif; ?>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar</small>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?php echo base_url('admin/portfolios.php'); ?>" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$conn->close();
include '../includes/footer.php';
?>


