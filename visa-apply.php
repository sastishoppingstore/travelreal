<?php
require_once __DIR__ . '/includes/config.php';
requireLogin();

$page = 'visa';
$pageTitle = 'Apply for Visa - WorldLink';

$visaObj = new Visa();
$service = null;

if (isset($_GET['id'])) {
    $service = $visaObj->getServiceById(intval($_GET['id']));
}

if (!$service) {
    setFlash('error', 'Visa service not found.');
    redirect('/visa.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
    $uploadedFiles = [];
    if (!empty($_FILES['documents'])) {
        foreach ($_FILES['documents']['tmp_name'] as $key => $tmpName) {
            if ($_FILES['documents']['error'][$key] === UPLOAD_ERR_OK) {
                $uploadedFiles[$key] = [
                    'name' => $_FILES['documents']['name'][$key],
                    'type' => $_FILES['documents']['type'][$key],
                    'tmp_name' => $tmpName,
                    'error' => $_FILES['documents']['error'][$key],
                    'size' => $_FILES['documents']['size'][$key]
                ];
            }
        }
    }
    
    $result = $visaObj->submitApplication([
        'user_id' => $_SESSION['user_id'],
        'visa_service_id' => $service['id'],
        'applicant_name' => $_POST['applicant_name'],
        'passport_number' => $_POST['passport_number'],
        'passport_expiry' => $_POST['passport_expiry'],
        'nationality' => $_POST['nationality'],
        'travel_date' => $_POST['travel_date'],
        'return_date' => $_POST['return_date'],
        'purpose' => $_POST['purpose'],
        'uploaded_files' => $uploadedFiles
    ]);
    
    if ($result['success']) {
        setFlash('success', 'Visa application submitted successfully! Your application code is: ' . $result['application_code']);
        redirect('/customer/my-visas.php');
    } else {
        $error = $result['message'];
    }
}

include __DIR__ . '/includes/header.php';
?>

<section class="py-5" style="background: linear-gradient(135deg, #0D6EFD 0%, #6610f2 100%);">
    <div class="container text-center text-white py-4">
        <h1 class="fw-bold mb-2">Apply for Visa</h1>
        <p class="mb-0 text-white-75"><?php echo $service['country_name']; ?> - <?php echo ucfirst($service['visa_type']); ?> Visa</p>
    </div>
</section>

<section class="section-padding" style="background: #f8f9fa;">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg rounded-4" data-aos="fade-up">
                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="visa-flag"><?php echo getFlagEmoji($service['country_code']); ?></div>
                            <div>
                                <h4 class="fw-bold mb-0"><?php echo $service['country_name']; ?> Visa Application</h4>
                                <span class="badge bg-primary"><?php echo ucfirst($service['visa_type']); ?></span>
                            </div>
                        </div>
                        
                        <?php if ($error): ?>
                        <div class="alert alert-danger rounded-4"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" enctype="multipart/form-data" data-validate>
                            <?php echo csrfField(); ?>
                            
                            <h6 class="fw-bold mb-3 text-primary">Personal Information</h6>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name (as in Passport) *</label>
                                    <input type="text" name="applicant_name" class="form-control form-control-lg" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Nationality *</label>
                                    <input type="text" name="nationality" class="form-control form-control-lg" required>
                                </div>
                            </div>
                            
                            <h6 class="fw-bold mb-3 text-primary">Passport Details</h6>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Passport Number *</label>
                                    <input type="text" name="passport_number" class="form-control form-control-lg" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Passport Expiry Date *</label>
                                    <input type="date" name="passport_expiry" class="form-control form-control-lg" required>
                                </div>
                            </div>
                            
                            <h6 class="fw-bold mb-3 text-primary">Travel Details</h6>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Travel Date *</label>
                                    <input type="date" name="travel_date" class="form-control form-control-lg" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Return Date *</label>
                                    <input type="date" name="return_date" class="form-control form-control-lg" required>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label">Purpose of Visit *</label>
                                <textarea name="purpose" class="form-control form-control-lg" rows="3" required placeholder="Briefly describe the purpose of your visit..."></textarea>
                            </div>
                            
                            <h6 class="fw-bold mb-3 text-primary">Documents Upload</h6>
                            <div class="mb-4">
                                <label class="form-label">Upload Required Documents</label>
                                <input type="file" name="documents[]" class="form-control" multiple accept=".pdf,.jpg,.jpeg,.png">
                                <div class="form-text">Supported: PDF, JPG, PNG (max 10MB each)</div>
                                <div class="mt-2">
                                    <small class="text-muted">Required: <?php echo implode(', ', array_slice($service['documents_required'], 0, 3)); ?>...</small>
                                </div>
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
