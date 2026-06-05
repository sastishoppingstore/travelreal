<?php
require_once __DIR__ . '/includes/config.php';
requireLogin();

$page = 'jobs';
$pageTitle = 'Apply for Job - WorldLink';

$jobObj = new Job();
$job = null;

if (isset($_GET['id'])) {
    $job = $jobObj->getById(intval($_GET['id']));
}

if (!$job) {
    setFlash('error', 'Job not found.');
    redirect('/jobs.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
    $cvFile = $_FILES['cv_file'] ?? null;
    
    $result = $jobObj->apply([
        'job_id' => $job['id'],
        'user_id' => $_SESSION['user_id'],
        'full_name' => $_POST['full_name'],
        'email' => $_POST['email'],
        'phone' => $_POST['phone'],
        'cv_file' => $cvFile,
        'cover_letter' => $_POST['cover_letter'],
        'experience_years' => intval($_POST['experience_years']),
        'current_salary' => floatval($_POST['current_salary']),
        'expected_salary' => floatval($_POST['expected_salary'])
    ]);
    
    if ($result['success']) {
        setFlash('success', 'Application submitted successfully!');
        redirect('/customer/dashboard.php');
    } else {
        $error = $result['message'];
    }
}

include __DIR__ . '/includes/header.php';
?>

<section class="py-5" style="background: linear-gradient(135deg, #0D6EFD 0%, #6610f2 100%);">
    <div class="container text-center text-white py-4">
        <h1 class="fw-bold mb-2">Apply for Job</h1>
        <p class="mb-0 text-white-75"><?php echo htmlspecialchars($job['title']); ?> at <?php echo htmlspecialchars($job['company_name']); ?></p>
    </div>
</section>

<section class="section-padding" style="background: #f8f9fa;">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg rounded-4" data-aos="fade-up">
                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="company-logo" style="width: 60px; height: 60px;">
                                <i class="fas fa-building"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0"><?php echo htmlspecialchars($job['title']); ?></h5>
                                <p class="text-muted mb-0"><?php echo htmlspecialchars($job['company_name']); ?> · <?php echo $job['location']; ?></p>
                            </div>
                        </div>
                        
                        <?php if ($error): ?>
                        <div class="alert alert-danger rounded-4"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" enctype="multipart/form-data" data-validate>
                            <?php echo csrfField(); ?>
                            
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" name="full_name" class="form-control form-control-lg" value="<?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email *</label>
                                    <input type="email" name="email" class="form-control form-control-lg" value="<?php echo htmlspecialchars($_SESSION['user_email'] ?? ''); ?>" required>
                                </div>
                            </div>
                            
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Phone</label>
                                    <input type="tel" name="phone" class="form-control form-control-lg">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Years of Experience *</label>
                                    <input type="number" name="experience_years" class="form-control form-control-lg" min="0" required>
                                </div>
                            </div>
                            
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Current Salary</label>
                                    <input type="number" name="current_salary" class="form-control form-control-lg" placeholder="USD">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Expected Salary *</label>
                                    <input type="number" name="expected_salary" class="form-control form-control-lg" placeholder="USD" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Cover Letter</label>
                                <textarea name="cover_letter" class="form-control form-control-lg" rows="4" placeholder="Tell us why you're a great fit for this role..."></textarea>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label">CV/Resume *</label>
                                <input type="file" name="cv_file" class="form-control form-control-lg" accept=".pdf,.doc,.docx" required>
                                <div class="form-text">PDF, DOC, or DOCX (max 10MB)</div>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg rounded-pill py-3">
                                    <i class="fas fa-paper-plane me-2"></i>Submit Application
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
