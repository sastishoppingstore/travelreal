<?php
$adminPage = 'settings';
$pageTitle = 'Site Settings';

require_once __DIR__ . '/includes/admin-auth.php';

$settingObj = new Setting();
$settings = $settingObj->get();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
    $social = [];
    foreach (['facebook', 'twitter', 'instagram', 'linkedin', 'youtube'] as $platform) {
        $social[$platform] = $_POST['social_' . $platform] ?? '';
    }
    
    $data = [
        'site_name' => $_POST['site_name'],
        'contact_email' => $_POST['contact_email'],
        'contact_phone' => $_POST['contact_phone'],
        'whatsapp_number' => $_POST['whatsapp_number'],
        'address' => $_POST['address'],
        'currency' => $_POST['currency'],
        'meta_title' => $_POST['meta_title'],
        'meta_description' => $_POST['meta_description'],
        'social_links' => $social
    ];
    
    $settingObj->update($data);
    setFlash('success', 'Settings updated successfully.');
    redirect('/admin/settings.php');
}

$socialLinks = $settings['social_links'] ?? [];
include __DIR__ . '/includes/admin-header.php';
?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">General Settings</h5>
                <form method="POST">
                    <?php echo csrfField(); ?>
                    
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Site Name</label><input type="text" name="site_name" class="form-control" value="<?php echo $settings['site_name'] ?? ''; ?>"></div>
                        <div class="col-md-6"><label class="form-label">Currency</label><input type="text" name="currency" class="form-control" value="<?php echo $settings['currency'] ?? 'USD'; ?>"></div>
                        <div class="col-md-6"><label class="form-label">Contact Email</label><input type="email" name="contact_email" class="form-control" value="<?php echo $settings['contact_email'] ?? ''; ?>"></div>
                        <div class="col-md-6"><label class="form-label">Contact Phone</label><input type="text" name="contact_phone" class="form-control" value="<?php echo $settings['contact_phone'] ?? ''; ?>"></div>
                        <div class="col-md-6"><label class="form-label">WhatsApp Number</label><input type="text" name="whatsapp_number" class="form-control" value="<?php echo $settings['whatsapp_number'] ?? ''; ?>"></div>
                        <div class="col-12"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="2"><?php echo $settings['address'] ?? ''; ?></textarea></div>
                        <div class="col-12"><label class="form-label">Meta Title</label><input type="text" name="meta_title" class="form-control" value="<?php echo $settings['meta_title'] ?? ''; ?>"></div>
                        <div class="col-12"><label class="form-label">Meta Description</label><textarea name="meta_description" class="form-control" rows="2"><?php echo $settings['meta_description'] ?? ''; ?></textarea></div>
                    </div>
                    
                    <h5 class="fw-bold mt-4 mb-3">Social Links</h5>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label"><i class="fab fa-facebook me-1 text-primary"></i>Facebook</label><input type="url" name="social_facebook" class="form-control" value="<?php echo $socialLinks['facebook'] ?? ''; ?>"></div>
                        <div class="col-md-6"><label class="form-label"><i class="fab fa-twitter me-1 text-info"></i>Twitter</label><input type="url" name="social_twitter" class="form-control" value="<?php echo $socialLinks['twitter'] ?? ''; ?>"></div>
                        <div class="col-md-6"><label class="form-label"><i class="fab fa-instagram me-1 text-danger"></i>Instagram</label><input type="url" name="social_instagram" class="form-control" value="<?php echo $socialLinks['instagram'] ?? ''; ?>"></div>
                        <div class="col-md-6"><label class="form-label"><i class="fab fa-linkedin me-1 text-primary"></i>LinkedIn</label><input type="url" name="social_linkedin" class="form-control" value="<?php echo $socialLinks['linkedin'] ?? ''; ?>"></div>
                        <div class="col-md-6"><label class="form-label"><i class="fab fa-youtube me-1 text-danger"></i>YouTube</label><input type="url" name="social_youtube" class="form-control" value="<?php echo $socialLinks['youtube'] ?? ''; ?>"></div>
                    </div>
                    
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Save Settings</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">System Info</h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between px-0"><span>PHP Version</span><strong><?php echo phpversion(); ?></strong></li>
                    <li class="list-group-item d-flex justify-content-between px-0"><span>Server</span><strong><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></strong></li>
                    <li class="list-group-item d-flex justify-content-between px-0"><span>Database</span><strong>MySQL</strong></li>
                    <li class="list-group-item d-flex justify-content-between px-0"><span>Installed</span><strong><?php echo isset($settings['installation_date']) ? formatDate($settings['installation_date']) : 'N/A'; ?></strong></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
