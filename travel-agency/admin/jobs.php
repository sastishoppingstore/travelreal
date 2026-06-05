<?php
$adminPage = 'jobs';
$pageTitle = 'Manage Jobs';

require_once __DIR__ . '/includes/admin-auth.php';

$jobObj = new Job();

// Handle delete
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $jobObj->delete(intval($_GET['id']));
    setFlash('success', 'Job deleted.');
    redirect('/admin/jobs.php');
}

// Handle add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
    $data = [
        'title' => $_POST['title'],
        'company_name' => $_POST['company_name'],
        'location' => $_POST['location'],
        'country' => $_POST['country'],
        'job_type' => $_POST['job_type'],
        'category' => $_POST['category'],
        'salary_min' => floatval($_POST['salary_min']),
        'salary_max' => floatval($_POST['salary_max']),
        'currency' => $_POST['currency'],
        'description' => $_POST['description'],
        'requirements' => $_POST['requirements'],
        'benefits' => $_POST['benefits'],
        'deadline' => $_POST['deadline'],
        'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
        'status' => $_POST['status']
    ];
    $jobObj->create($data);
    setFlash('success', 'Job posted successfully.');
    redirect('/admin/jobs.php');
}

$result = $jobObj->getAll('', '', '', '', 1, 50);
$types = $jobObj->getTypes();

include __DIR__ . '/includes/admin-header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0">All Jobs (<?php echo $result['total']; ?>)</h5>
    <button class="btn btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#addJobModal"><i class="fas fa-plus me-1"></i>Add Job</button>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light"><tr><th>Title</th><th>Company</th><th>Location</th><th>Type</th><th>Salary</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($result['jobs'] as $job): ?>
                    <tr>
                        <td class="fw-semibold"><?php echo htmlspecialchars($job['title']); ?></td>
                        <td><?php echo htmlspecialchars($job['company_name']); ?></td>
                        <td><?php echo $job['location']; ?></td>
                        <td><span class="badge bg-light text-dark border rounded-pill"><?php echo ucfirst($job['job_type']); ?></span></td>
                        <td><?php echo $job['currency']; ?> <?php echo number_format($job['salary_min']); ?> - <?php echo number_format($job['salary_max']); ?></td>
                        <td><span class="badge bg-<?php echo $job['status'] == 'active' ? 'success' : 'secondary'; ?> rounded-pill"><?php echo ucfirst($job['status']); ?></span></td>
                        <td>
                            <a href="<?php echo SITE_URL; ?>/admin/jobs.php?action=delete&id=<?php echo $job['id']; ?>" class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Delete this job?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Job Modal -->
<div class="modal fade" id="addJobModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Post New Job</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST" id="addJobForm">
                    <?php echo csrfField(); ?>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Job Title</label><input type="text" name="title" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Company Name</label><input type="text" name="company_name" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Location</label><input type="text" name="location" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Country</label><input type="text" name="country" class="form-control" required></div>
                        <div class="col-md-4"><label class="form-label">Type</label><select name="job_type" class="form-select"><?php foreach ($types as $t): ?><option value="<?php echo $t; ?>"><?php echo ucfirst($t); ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-4"><label class="form-label">Category</label><input type="text" name="category" class="form-control" placeholder="e.g. IT & Technology"></div>
                        <div class="col-md-2"><label class="form-label">Salary Min</label><input type="number" name="salary_min" class="form-control"></div>
                        <div class="col-md-2"><label class="form-label">Salary Max</label><input type="number" name="salary_max" class="form-control"></div>
                        <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3" required></textarea></div>
                        <div class="col-md-6"><label class="form-label">Requirements</label><textarea name="requirements" class="form-control" rows="2"></textarea></div>
                        <div class="col-md-6"><label class="form-label">Benefits</label><textarea name="benefits" class="form-control" rows="2"></textarea></div>
                        <div class="col-md-4"><label class="form-label">Deadline</label><input type="date" name="deadline" class="form-control"></div>
                        <div class="col-md-4"><label class="form-label">Currency</label><input type="text" name="currency" class="form-control" value="USD"></div>
                        <div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select"><option value="active">Active</option><option value="closed">Closed</option></select></div>
                        <div class="col-12"><div class="form-check"><input type="checkbox" name="is_featured" class="form-check-input" id="jf"><label class="form-check-label" for="jf">Featured</label></div></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="addJobForm" class="btn btn-primary rounded-pill">Post Job</button>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
