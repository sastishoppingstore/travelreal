<?php
require_once __DIR__ . '/includes/config.php';
$page = 'flights';
$pageTitle = 'Flight Booking & Tracking - WorldLink';

$flightObj = new Flight();
$searchResults = null;
$searchType = $_GET['type'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && ($searchType || isset($_GET['flight_number']))) {
    if ($searchType === 'route' && !empty($_GET['from']) && !empty($_GET['to'])) {
        $searchResults = $flightObj->getSchedules($_GET['from'], $_GET['to'], $_GET['date'] ?? '');
    } elseif (!empty($_GET['flight_number'])) {
        $searchResults = $flightObj->trackByFlightNumber($_GET['flight_number']);
    }
}

// Always show demo flights if no search
if (!$searchResults) {
    $searchResults = $flightObj->getSchedules();
}

include __DIR__ . '/includes/header.php';
?>

<section class="py-5" style="background: linear-gradient(135deg, #0D6EFD 0%, #6610f2 100%);">
    <div class="container text-center text-white py-4">
        <h1 class="fw-bold mb-2" data-aos="fade-up"><i class="fas fa-plane me-2"></i>Flights</h1>
        <p class="mb-0 text-white-75" data-aos="fade-up" data-aos-delay="100">Book flights and track real-time status worldwide</p>
    </div>
</section>

<section class="section-padding" style="background: #f8f9fa;">
    <div class="container">
        <!-- Search Tabs -->
        <div class="card border-0 shadow-lg rounded-4 mb-5" data-aos="fade-up">
            <div class="card-body p-4">
                <ul class="nav nav-pills nav-fill mb-4" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link <?php echo $searchType !== 'track' ? 'active' : ''; ?> rounded-pill" data-bs-toggle="pill" data-bs-target="#searchRoute">
                            <i class="fas fa-route me-1"></i>Search Flights
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link <?php echo $searchType === 'track' ? 'active' : ''; ?> rounded-pill" data-bs-toggle="pill" data-bs-target="#trackFlight">
                            <i class="fas fa-satellite-dish me-1"></i>Track by Flight Number
                        </button>
                    </li>
                </ul>
                
                <div class="tab-content">
                    <!-- Search by Route -->
                    <div class="tab-pane fade <?php echo $searchType !== 'track' ? 'show active' : ''; ?>" id="searchRoute">
                        <form method="GET">
                            <input type="hidden" name="type" value="route">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">From</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-plane-departure text-primary"></i></span>
                                        <input type="text" id="fromAirport" name="from" class="form-control form-control-lg" placeholder="City or Airport" value="<?php echo $_GET['from'] ?? ''; ?>">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">To</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-plane-arrival text-success"></i></span>
                                        <input type="text" id="toAirport" name="to" class="form-control form-control-lg" placeholder="City or Airport" value="<?php echo $_GET['to'] ?? ''; ?>">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label fw-semibold">Date</label>
                                    <input type="date" name="date" class="form-control form-control-lg" value="<?php echo $_GET['date'] ?? date('Y-m-d'); ?>">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label fw-semibold">Passengers</label>
                                    <select name="passengers" class="form-select form-select-lg">
                                        <option>1</option><option>2</option><option>3</option><option>4</option><option>5+</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label fw-semibold">&nbsp;</label>
                                    <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill">
                                        <i class="fas fa-search me-1"></i>Search
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Track by Flight Number -->
                    <div class="tab-pane fade <?php echo $searchType === 'track' ? 'show active' : ''; ?>" id="trackFlight">
                        <form method="GET">
                            <input type="hidden" name="type" value="track">
                            <div class="row g-3 justify-content-center">
                                <div class="col-md-6">
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text"><i class="fas fa-hashtag text-primary"></i></span>
                                        <input type="text" name="flight_number" class="form-control" placeholder="Enter flight number (e.g., EK202, PK301)" value="<?php echo $_GET['flight_number'] ?? ''; ?>">
                                        <button type="submit" class="btn btn-primary rounded-end-pill px-4">
                                            <i class="fas fa-satellite-dish me-1"></i>Track
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Flight Results -->
        <h4 class="fw-bold mb-4" data-aos="fade-up">
            <?php if ($searchType): ?>
                <i class="fas fa-search me-2 text-primary"></i>Search Results
            <?php else: ?>
                <i class="fas fa-clock me-2 text-primary"></i>Available Flights
            <?php endif; ?>
        </h4>
        
        <div class="row g-4">
            <?php 
            $flights = $searchResults['data'] ?? [];
            if (empty($flights)): 
            ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-plane-slash fa-3x text-muted mb-3"></i>
                <h4>No flights found</h4>
                <p class="text-muted">Try different search criteria</p>
            </div>
            <?php else: ?>
            <?php foreach ($flights as $i => $flight): 
                $statusColor = Flight::getStatusColor($flight['status']);
                $statusIcon = Flight::getStatusIcon($flight['status']);
            ?>
            <div class="col-12" data-aos="fade-up" data-aos-delay="<?php echo $i * 50; ?>">
                <div class="card-3d">
                    <div class="card-3d-inner card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-body p-4">
                            <div class="row align-items-center">
                                <!-- Airline -->
                                <div class="col-md-2 mb-3 mb-md-0">
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width: 48px; height: 48px; border-radius: 12px; background: linear-gradient(135deg, var(--primary), #6610f2); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 0.8rem;">
                                            <?php echo $flight['airline_code']; ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold" style="font-size: 0.9rem;"><?php echo $flight['airline_name']; ?></div>
                                            <small class="text-muted"><?php echo $flight['flight_number']; ?></small>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Route -->
                                <div class="col-md-4 mb-3 mb-md-0">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="text-center">
                                            <div class="h5 mb-0 fw-bold"><?php echo $flight['departure_iata']; ?></div>
                                            <small class="text-muted"><?php echo $flight['departure_city']; ?></small>
                                            <div class="mt-1 fw-semibold"><?php echo date('H:i', strtotime($flight['departure_time'])); ?></div>
                                        </div>
                                        <div class="text-center px-3 flex-grow-1">
                                            <small class="text-muted"><?php echo $flight['duration'] ?? 'Direct'; ?></small>
                                            <div style="border-top: 2px dashed #dee2e6; position: relative;">
                                                <i class="fas fa-plane text-primary" style="position: absolute; top: -10px; left: 50%; transform: translateX(-50%); background: white; padding: 0 8px;"></i>
                                            </div>
                                        </div>
                                        <div class="text-center">
                                            <div class="h5 mb-0 fw-bold"><?php echo $flight['arrival_iata']; ?></div>
                                            <small class="text-muted"><?php echo $flight['arrival_city']; ?></small>
                                            <div class="mt-1 fw-semibold"><?php echo date('H:i', strtotime($flight['arrival_time'])); ?></div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Details -->
                                <div class="col-md-3 mb-3 mb-md-0">
                                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                                        <span class="badge bg-<?php echo $statusColor; ?> bg-opacity-10 text-<?php echo $statusColor; ?> rounded-pill">
                                            <i class="fas <?php echo $statusIcon; ?> me-1"></i><?php echo ucfirst($flight['status']); ?>
                                        </span>
                                        <?php if ($flight['delay_minutes'] > 0): ?>
                                        <span class="badge bg-warning text-dark rounded-pill">+<?php echo $flight['delay_minutes']; ?>m delay</span>
                                        <?php endif; ?>
                                        <span class="badge bg-light text-dark border rounded-pill"><?php echo $flight['aircraft']; ?></span>
                                    </div>
                                    <?php if ($flight['terminal'] || $flight['gate']): ?>
                                    <div class="text-center mt-2">
                                        <small class="text-muted">Terminal <?php echo $flight['terminal']; ?> · Gate <?php echo $flight['gate']; ?></small>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Price & Action -->
                                <div class="col-md-3 text-md-end">
                                    <div class="h4 mb-1 fw-bold text-primary">$<?php echo number_format($flight['price'], 2); ?></div>
                                    <small class="text-muted"><?php echo $flight['seats_available']; ?> seats left</small>
                                    <div class="mt-2">
                                        <a href="https://wa.me/<?php echo $settings['whatsapp_number'] ?? ''; ?>?text=I want to book flight <?php echo urlencode($flight['flight_number']); ?>" target="_blank" class="btn btn-success btn-sm rounded-pill me-1">
                                            <i class="fab fa-whatsapp"></i> Book
                                        </a>
                                        <button class="btn btn-outline-primary btn-sm rounded-pill" onclick="alert('Flight tracking activated! Auto-refresh every 60 seconds.')">
                                            <i class="fas fa-bell"></i> Alert
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <!-- Auto-refresh indicator -->
        <div class="text-center mt-4">
            <small class="text-muted"><i class="fas fa-sync-alt fa-spin me-1"></i>Data refreshes every 60 seconds</small>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
