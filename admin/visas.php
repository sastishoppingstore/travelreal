<?php
$adminPage = 'visas';
$pageTitle = 'Visa Applications';

require_once __DIR__ . '/includes/admin-auth.php';

$visaObj = new Visa();
$status = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';
$pageNum = max(1, intval($_GET['page'] ?? 1));

// Handle status update
if (isset($_GET['action']) && $_GET['action'] == 'update' && isset($_GET['id']) && isset($_GET['app_status'])) {
    $notes = $_GET['notes'] ?? '';
    $visaObj->updateApplicationStatus(intval($_GET['id']), $_GET['app_status'], $notes);
    setFlash('success', 'Visa status updated.');
    redirect('/admin/visas.php');
}

$result = $visaObj->getAllApplications($status, $search, $pageNum);

include __DIR__ . '/includes/admin-header.php';
?>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0 fw-bold">Visa Applications (<?php echo $result['total']; ?>)</h5>
            <form method="GET" class="d-flex gap-2">
                <select name="status" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="submitted" <?php echo $status == 'submitted' ? 'selected' : ''; ?>>Submitted</option>
                    <option value="under_review" <?php echo $status == 'under_review' ? 'selected' : ''; ?>>Under Review</option>
                    <option value="documents_pending" <?php echo $status == 'documents_pending' ? 'selected' : ''; ?>>Docs Pending</option>
                    <option value="approved" <?php echo $status == 'approved' ? 'selected' : ''; ?>>Approved</option>
                    <option value="rejected" <?php echo $status == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                    <option value="dispatched" <?php echo $status == 'dispatched' ? 'selected' : ''; ?>>Dispatched</option>
                </select>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
            </form>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="bg-light"><tr><th>Code</th><th>Applicant</th><th>Country</th><th>Type</th><th>Progress</th><th>Status</th><th>Submitted</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($result['applications'] as $app): ?>
                    <tr>
                        <td><code class="bg-light px-2 py-1 rounded"><?php echo $app['application_code']; ?></code></td>
                        <td><?php echo htmlspecialchars($app['applicant_name']); ?></td>
                        <td><?php echo $app['country_name']; ?></td>
                        <td><span class="badge bg-light text-dark border rounded-pill"><?php echo ucfirst($app['visa_type']); ?></span></td>
                        <td>
                            <div class="progress" style="height: 6px; width: 80px;">
                                <div class="progress-bar bg-<?php echo $app['status'] == 'approved' ? 'success' : ($app['status'] == 'rejected' ? 'danger' : 'primary'); ?>" style="width: <?php echo $app['progress_percentage']; ?>"></div>
                            </div>
                            <small class="text-muted"><?php echo $app['progress_percentage']; ?>%</small>
                        </td>
                        <td><span class="badge bg-<?php echo Visa::getStatusClass($app['status']); ?> rounded-pill"><?php echo ucwords(str_replace('_', ' ', $app['status'])); ?></span></td>
                        <td><?php echo formatDate($app['submitted_at']); ?></td>
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-primary dropdown-toggle rounded-pill" data-bs-toggle="dropdown">Update</button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="?action=update&id=<?php echo $app['id']; ?>&app_status=submitted">Submitted</a></li>
                                    <li><a class="dropdown-item" href="?action=update&id=<?php echo $app['id']; ?>&app_status=under_review">Under Review</a></li>
                                    <li><a class="dropdown-item" href="?action=update&id=<?php echo $app['id']; ?>&app_status=documents_pending">Docs Pending</a></li>
                                    <li><a class="dropdown-item text-success" href="?action=update&id=<?php echo $app['id']; ?>&app_status=approved">Approved</a></li>
                                    <li><a class="dropdown-item text-danger" href="?action=update&id=<?php echo $app['id']; ?>&app_status=rejected">Rejected</a></li>
                                    <li><a class="dropdown-item" href="?action=update&id=<?php echo $app['id']; ?>&app_status=dispatched">Dispatched</a></li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
