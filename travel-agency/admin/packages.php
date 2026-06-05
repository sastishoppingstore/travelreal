<?php
$adminPage = 'packages';
$pageTitle = 'Manage Packages';

require_once __DIR__ . '/includes/admin-auth.php';

$packageObj = new Package();
$action = $_GET['action'] ?? 'list';

// Handle delete
if ($action == 'delete' && isset($_GET['id'])) {
    $packageObj->delete(intval($_GET['id']));
    setFlash('success', 'Package deleted successfully.');
    redirect('/admin/packages.php');
}

// Handle add/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
    $data = [
        'title' => $_POST['title'],
        'description' => $_POST['description'],
        'destination_country' => $_POST['destination_country'],
        'destination_city' => $_POST['destination_city'],
        'duration_days' => intval($_POST['duration_days']),
        'price' => floatval($_POST['price']),
        'discount_price' => floatval($_POST['discount_price']) ?: null,
        'category' => $_POST['category'],
        'inclusions' => $_POST['inclusions'],
        'exclusions' => $_POST['exclusions'],
        'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
        'status' => $_POST['status']
    ];
    
    if ($_POST['id']) {
        $packageObj->update(intval($_POST['id']), $data);
        setFlash('success', 'Package updated successfully.');
    } else {
        $data['images'] = ['default.jpg'];
        $data['itinerary'] = [['day' => 1, 'title' => 'Arrival', 'desc' => 'Welcome and check-in']];
        $packageObj->create($data);
        setFlash('success', 'Package created successfully.');
    }
    redirect('/admin/packages.php');
}

$packages = $packageObj->getAll('', '', 0, 0, '', 1, 50);
$categories = $packageObj->getCategories();

include __DIR__ . '/includes/admin-header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0">All Packages (<?php echo $packages['total']; ?>)</h5>
    <a href="<?php echo SITE_URL; ?>/admin/packages.php?action=add" class="btn btn-primary rounded-pill"><i class="fas fa-plus me-1"></i>Add Package</a>
</div>

<?php if ($action == 'add' || ($action == 'edit' && isset($_GET['id']))): 
    $pkg = $action == 'edit' ? $packageObj->getById(intval($_GET['id'])) : null;
?>
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4"><?php echo $pkg ? 'Edit' : 'Add'; ?> Package</h5>
        <form method="POST">
            <?php echo csrfField(); ?>
            <input type="hidden" name="id" value="<?php echo $pkg['id'] ?? ''; ?>">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Title</label><input type="text" name="title" class="form-control" value="<?php echo $pkg['title'] ?? ''; ?>" required></div>
                <div class="col-md-3"><label class="form-label">Price</label><input type="number" name="price" class="form-control" step="0.01" value="<?php echo $pkg['price'] ?? ''; ?>" required></div>
                <div class="col-md-3"><label class="form-label">Discount Price</label><input type="number" name="discount_price" class="form-control" step="0.01" value="<?php echo $pkg['discount_price'] ?? ''; ?>"></div>
                <div class="col-md-4"><label class="form-label">Country</label><input type="text" name="destination_country" class="form-control" value="<?php echo $pkg['destination_country'] ?? ''; ?>" required></div>
                <div class="col-md-4"><label class="form-label">City</label><input type="text" name="destination_city" class="form-control" value="<?php echo $pkg['destination_city'] ?? ''; ?>" required></div>
                <div class="col-md-2"><label class="form-label">Days</label><input type="number" name="duration_days" class="form-control" value="<?php echo $pkg['duration_days'] ?? ''; ?>" required></div>
                <div class="col-md-2"><label class="form-label">Category</label>
                    <select name="category" class="form-select">
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat; ?>" <?php echo ($pkg['category'] ?? '') == $cat ? 'selected' : ''; ?>><?php echo ucfirst($cat); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3" required><?php echo $pkg['description'] ?? ''; ?></textarea></div>
                <div class="col-md-6"><label class="form-label">Inclusions</label><textarea name="inclusions" class="form-control" rows="2"><?php echo $pkg['inclusions'] ?? ''; ?></textarea></div>
                <div class="col-md-6"><label class="form-label">Exclusions</label><textarea name="exclusions" class="form-control" rows="2"><?php echo $pkg['exclusions'] ?? ''; ?></textarea></div>
                <div class="col-md-6">
                    <div class="form-check"><input type="checkbox" name="is_featured" class="form-check-input" id="featured" <?php echo ($pkg['is_featured'] ?? 0) ? 'checked' : ''; ?>><label class="form-check-label" for="featured">Featured</label></div>
                </div>
                <div class="col-md-6">
                    <select name="status" class="form-select">
                        <option value="active" <?php echo ($pkg['status'] ?? '') == 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo ($pkg['status'] ?? '') == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary rounded-pill"><?php echo $pkg ? 'Update' : 'Create'; ?></button>
                    <a href="<?php echo SITE_URL; ?>/admin/packages.php" class="btn btn-outline-secondary rounded-pill">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
<?php else: ?>
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light"><tr><th>ID</th><th>Title</th><th>Destination</th><th>Price</th><th>Category</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($packages['packages'] as $pkg): ?>
                    <tr>
                        <td><?php echo $pkg['id']; ?></td>
                        <td><?php echo htmlspecialchars($pkg['title']); ?></td>
                        <td><?php echo $pkg['destination_city']; ?>, <?php echo $pkg['destination_country']; ?></td>
                        <td>$<?php echo number_format($pkg['price'], 2); ?></td>
                        <td><span class="badge bg-light text-dark border rounded-pill"><?php echo ucfirst($pkg['category']); ?></span></td>
                        <td><span class="badge bg-<?php echo $pkg['status'] == 'active' ? 'success' : 'secondary'; ?> rounded-pill"><?php echo ucfirst($pkg['status']); ?></span></td>
                        <td>
                            <a href="<?php echo SITE_URL; ?>/admin/packages.php?action=edit&id=<?php echo $pkg['id']; ?>" class="btn btn-sm btn-outline-primary rounded-pill"><i class="fas fa-edit"></i></a>
                            <a href="<?php echo SITE_URL; ?>/admin/packages.php?action=delete&id=<?php echo $pkg['id']; ?>" class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Delete this package?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
