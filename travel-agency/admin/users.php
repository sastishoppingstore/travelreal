<?php
$adminPage = 'users';
$pageTitle = 'Manage Users';

require_once __DIR__ . '/includes/admin-auth.php';

$userObj = new User();

if (isset($_GET['action']) && $_GET['action'] == 'status' && isset($_GET['id'])) {
    $userObj->updateStatus(intval($_GET['id']), $_GET['status'] ?? 'active');
    setFlash('success', 'User status updated.');
    redirect('/admin/users.php');
}

$role = $_GET['role'] ?? '';
$search = $_GET['search'] ?? '';
$pageNum = max(1, intval($_GET['page'] ?? 1));

$result = $userObj->getAll($role, '', $search, $pageNum);

include __DIR__ . '/includes/admin-header.php';
?>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0 fw-bold">Users (<?php echo $result['total']; ?>)</h5>
            <form method="GET" class="d-flex gap-2">
                <select name="role" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                    <option value="">All Roles</option>
                    <option value="customer" <?php echo $role == 'customer' ? 'selected' : ''; ?>>Customer</option>
                    <option value="admin" <?php echo $role == 'admin' ? 'selected' : ''; ?>>Admin</option>
                    <option value="agent" <?php echo $role == 'agent' ? 'selected' : ''; ?>>Agent</option>
                </select>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
            </form>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="bg-light"><tr><th>User</th><th>Email</th><th>Phone</th><th>Role</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($result['users'] as $u): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:36px;height:36px;border-radius:50%;background:var(--gradient-primary);display:flex;align-items:center;justify-content:center;color:white;font-weight:600;font-size:0.85rem;"><?php echo strtoupper(substr($u['full_name'], 0, 1)); ?></div>
                                <span class="fw-semibold"><?php echo htmlspecialchars($u['full_name']); ?></span>
                            </div>
                        </td>
                        <td><?php echo $u['email']; ?></td>
                        <td><?php echo $u['phone'] ?? '-'; ?></td>
                        <td><span class="badge bg-<?php echo $u['role'] == 'admin' ? 'danger' : ($u['role'] == 'agent' ? 'warning' : 'primary'); ?> rounded-pill"><?php echo ucfirst($u['role']); ?></span></td>
                        <td><span class="badge bg-<?php echo $u['status'] == 'active' ? 'success' : ($u['status'] == 'banned' ? 'danger' : 'secondary'); ?> rounded-pill"><?php echo ucfirst($u['status']); ?></span></td>
                        <td><?php echo formatDate($u['created_at']); ?></td>
                        <td>
                            <a href="?action=status&id=<?php echo $u['id']; ?>&status=<?php echo $u['status'] == 'active' ? 'banned' : 'active'; ?>" class="btn btn-sm btn-outline-<?php echo $u['status'] == 'active' ? 'danger' : 'success'; ?> rounded-pill">
                                <?php echo $u['status'] == 'active' ? 'Ban' : 'Activate'; ?>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <?php if ($result['pages'] > 1): ?>
        <nav class="mt-3">
            <ul class="pagination justify-content-center mb-0">
                <?php for ($i = 1; $i <= $result['pages']; $i++): ?>
                <li class="page-item <?php echo $i == $pageNum ? 'active' : ''; ?>"><a class="page-link rounded-pill mx-1" href="?page=<?php echo $i; ?>&role=<?php echo $role; ?>"><?php echo $i; ?></a></li>
                <?php endfor; ?>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
