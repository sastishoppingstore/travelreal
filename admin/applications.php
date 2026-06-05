<?php
$adminPage = 'applications';
$pageTitle = 'Job Applications';

require_once __DIR__ . '/includes/admin-auth.php';

$jobObj = new Job();
$status = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';
$pageNum = max(1, intval($_GET['page'] ?? 1));

if (isset($_GET['action']) && $_GET['action'] == 'update' && isset($_GET['id']) && isset($_GET['app_status'])) {
    $jobObj->updateApplicationStatus(intval($_GET['id']), $_GET['app_status']);
    setFlash('success', 'Application status updated.');
    redirect('/admin/applications.php');
}

$result = $jobObj->getAllApplications($status, $search, $pageNum);

include __DIR__ . '/includes/admin-header.php';
?>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0 fw-bold">Job Applications (<?php echo $result['total']; ?>)</h5>
            <form method="GET" class="d-flex gap-2">
                <select name="status" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="pending" <?php echo $status == 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="reviewed" <?php echo $status == 'reviewed' ? 'selected' : ''; ?>>Reviewed</option>
                    <option value="shortlisted" <?php echo $status == 'shortlisted' ? 'selected' : ''; ?>>Shortlisted</option>
                    <option value="interview" <?php echo $status == 'interview' ? 'selected' : ''; ?>>Interview</option>
                    <option value="hired" <?php echo $status == 'hired' ? 'selected' : ''; ?>>Hired</option>
                    <option value="rejected" <?php echo $status == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                </select>
            </form>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="bg-light"><tr><th>Applicant</th><th>Job</th><th>Company</th><th>Experience</th><th>Status</th><th>Applied</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($result['applications'] as $app): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:32px;height:32px;border-radius:50%;background:var(--gradient-primary);display:flex;align-items:center;justify-content:center;color:white;font-size:0.75rem;font-weight:600;"><?php echo strtoupper(substr($app['full_name'], 0, 1)); ?></div>
                                <div><div class="fw-semibold"><?php echo htmlspecialchars($app['full_name']); ?></div><small class="text-muted"><?php echo $app['email']; ?></small></div>
                            </div>
                        </td>
                        <td><?php echo htmlspecialchars($app['job_title']); ?></td>
                        <td><?php echo htmlspecialchars($app['company_name']); ?></td>
                        <td><?php echo $app['experience_years']; ?> years</td>
                        <td><span class="badge bg-<?php echo Job::getStatusClass($app['status']); ?> rounded-pill"><?php echo ucfirst($app['status']); ?></span></td>
                        <td><?php echo formatDate($app['applied_at']); ?></td>
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-primary dropdown-toggle rounded-pill" data-bs-toggle="dropdown">Update</button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="?action=update&id=<?php echo $app['id']; ?>&app_status=pending">Pending</a></li>
                                    <li><a class="dropdown-item" href="?action=update&id=<?php echo $app['id']; ?>&app_status=reviewed">Reviewed</a></li>
                                    <li><a class="dropdown-item" href="?action=update&id=<?php echo $app['id']; ?>&app_status=shortlisted">Shortlisted</a></li>
                                    <li><a class="dropdown-item" href="?action=update&id=<?php echo $app['id']; ?>&app_status=interview">Interview</a></li>
                                    <li><a class="dropdown-item text-success" href="?action=update&id=<?php echo $app['id']; ?>&app_status=hired">Hired</a></li>
                                    <li><a class="dropdown-item text-danger" href="?action=update&id=<?php echo $app['id']; ?>&app_status=rejected">Rejected</a></li>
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
