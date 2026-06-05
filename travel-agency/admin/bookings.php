<?php
$adminPage = 'bookings';
$pageTitle = 'Manage Bookings';

require_once __DIR__ . '/includes/admin-auth.php';

$bookingObj = new Booking();
$status = $_GET['status'] ?? '';
$type = $_GET['type'] ?? '';
$search = $_GET['search'] ?? '';
$pageNum = max(1, intval($_GET['page'] ?? 1));

// Handle status update
if (isset($_GET['action']) && $_GET['action'] == 'update' && isset($_GET['id']) && isset($_GET['booking_status'])) {
    $bookingObj->updateStatus(intval($_GET['id']), $_GET['booking_status']);
    setFlash('success', 'Booking status updated.');
    redirect('/admin/bookings.php');
}

$result = $bookingObj->getAll($status, $type, $search, $pageNum);

include __DIR__ . '/includes/admin-header.php';
?>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0 fw-bold">All Bookings (<?php echo $result['total']; ?>)</h5>
            <form method="GET" class="d-flex gap-2">
                <select name="status" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="pending" <?php echo $status == 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="confirmed" <?php echo $status == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                    <option value="completed" <?php echo $status == 'completed' ? 'selected' : ''; ?>>Completed</option>
                    <option value="cancelled" <?php echo $status == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                </select>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
            </form>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="bg-light"><tr><th>Code</th><th>Customer</th><th>Type</th><th>Route</th><th>Amount</th><th>Payment</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($result['bookings'] as $b): ?>
                    <tr>
                        <td><code class="bg-light px-2 py-1 rounded"><?php echo $b['booking_code']; ?></code></td>
                        <td><?php echo htmlspecialchars($b['user_name'] ?? 'N/A'); ?></td>
                        <td><span class="badge bg-light text-dark border rounded-pill"><?php echo ucfirst($b['booking_type']); ?></span></td>
                        <td><?php echo $b['from_airport'] ? $b['from_airport'] . ' → ' . $b['to_airport'] : ($b['package_title'] ?? 'N/A'); ?></td>
                        <td class="fw-bold">$<?php echo number_format($b['total_amount'], 2); ?></td>
                        <td><span class="badge bg-<?php echo $b['payment_status'] == 'paid' ? 'success' : 'warning'; ?> rounded-pill"><?php echo ucfirst($b['payment_status']); ?></span></td>
                        <td><span class="badge bg-<?php echo $b['booking_status'] == 'confirmed' ? 'success' : ($b['booking_status'] == 'pending' ? 'warning' : 'secondary'); ?> rounded-pill"><?php echo ucfirst($b['booking_status']); ?></span></td>
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-primary dropdown-toggle rounded-pill" data-bs-toggle="dropdown">Update</button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="?action=update&id=<?php echo $b['id']; ?>&booking_status=pending">Pending</a></li>
                                    <li><a class="dropdown-item" href="?action=update&id=<?php echo $b['id']; ?>&booking_status=confirmed">Confirmed</a></li>
                                    <li><a class="dropdown-item" href="?action=update&id=<?php echo $b['id']; ?>&booking_status=completed">Completed</a></li>
                                    <li><a class="dropdown-item text-danger" href="?action=update&id=<?php echo $b['id']; ?>&booking_status=cancelled">Cancelled</a></li>
                                </ul>
                            </div>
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
                <li class="page-item <?php echo $i == $pageNum ? 'active' : ''; ?>"><a class="page-link rounded-pill mx-1" href="?page=<?php echo $i; ?>&status=<?php echo $status; ?>"><?php echo $i; ?></a></li>
                <?php endfor; ?>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
