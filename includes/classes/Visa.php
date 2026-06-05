<?php
/**
 * Visa Class - Visa Services & Application Management
 */
class Visa {
    
    /**
     * Get all visa services
     */
    public function getServices(string $country = '', string $type = '', int $page = 1, int $perPage = 20): array {
        $where = ["status = 'active'"];
        $params = [];
        
        if ($country) {
            $where[] = 'country_name = :country';
            $params[':country'] = $country;
        }
        if ($type) {
            $where[] = 'visa_type = :type';
            $params[':type'] = $type;
        }
        
        $whereStr = implode(' AND ', $where);
        $offset = ($page - 1) * $perPage;
        
        $services = Database::fetchAll("SELECT * FROM visa_services WHERE {$whereStr} ORDER BY country_name LIMIT {$offset}, {$perPage}", $params);
        
        foreach ($services as &$service) {
            $service['requirements'] = json_decode($service['requirements'] ?? '[]', true);
            $service['documents_required'] = json_decode($service['documents_required'] ?? '[]', true);
        }
        
        $total = Database::count('visa_services', $whereStr, $params);
        
        return [
            'services' => $services,
            'total' => $total,
            'pages' => ceil($total / $perPage),
            'page' => $page
        ];
    }
    
    /**
     * Get visa service by ID
     */
    public function getServiceById(int $id): ?array {
        $service = Database::fetch("SELECT * FROM visa_services WHERE id = ? AND status = 'active'", [$id]);
        if ($service) {
            $service['requirements'] = json_decode($service['requirements'] ?? '[]', true);
            $service['documents_required'] = json_decode($service['documents_required'] ?? '[]', true);
        }
        return $service;
    }
    
    /**
     * Get visa types
     */
    public function getTypes(): array {
        return ['tourist', 'business', 'work', 'student', 'transit', 'medical'];
    }
    
    /**
     * Get all countries with visa services
     */
    public function getCountries(): array {
        $results = Database::fetchAll("SELECT DISTINCT country_name as country, country_code FROM visa_services WHERE status = 'active' ORDER BY country_name");
        return $results;
    }
    
    /**
     * Submit visa application
     */
    public function submitApplication(array $data): array {
        $data['application_code'] = generateCode('VSA');
        $data['status'] = 'submitted';
        $data['progress_percentage'] = 10;
        $data['submitted_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        // Handle document uploads
        $documents = [];
        if (isset($data['uploaded_files']) && is_array($data['uploaded_files'])) {
            foreach ($data['uploaded_files'] as $key => $file) {
                $result = uploadFile($file, 'documents', ['jpg', 'jpeg', 'png', 'pdf'], 10485760);
                if ($result['success']) {
                    $documents[$key] = $result['path'];
                }
            }
        }
        $data['documents'] = json_encode($documents);
        unset($data['uploaded_files']);
        
        $id = Database::insert('visa_applications', $data);
        
        if ($id) {
            createNotification($data['user_id'], 'visa', 'Visa Application Submitted', 
                'Your visa application ' . $data['application_code'] . ' has been submitted successfully.');
            
            return ['success' => true, 'application_id' => $id, 'application_code' => $data['application_code']];
        }
        
        return ['success' => false, 'message' => 'Application submission failed.'];
    }
    
    /**
     * Get user's visa applications
     */
    public function getUserApplications(int $userId): array {
        $applications = Database::fetchAll("SELECT va.*, vs.country_name, vs.country_code, vs.visa_type, vs.price as visa_price, vs.processing_time 
            FROM visa_applications va 
            JOIN visa_services vs ON va.visa_service_id = vs.id 
            WHERE va.user_id = ? ORDER BY va.submitted_at DESC", [$userId]);
        
        foreach ($applications as &$app) {
            $app['documents'] = json_decode($app['documents'] ?? '[]', true);
            $app['status_class'] = $this->getStatusClass($app['status']);
        }
        
        return $applications;
    }
    
    /**
     * Get application by code
     */
    public function getApplicationByCode(string $code): ?array {
        $app = Database::fetch("SELECT va.*, vs.country_name, vs.country_code, vs.visa_type, vs.price as visa_price, vs.processing_time, vs.requirements as visa_requirements 
            FROM visa_applications va 
            JOIN visa_services vs ON va.visa_service_id = vs.id 
            WHERE va.application_code = ?", [$code]);
        
        if ($app) {
            $app['documents'] = json_decode($app['documents'] ?? '[]', true);
            $app['visa_requirements'] = json_decode($app['visa_requirements'] ?? '[]', true);
            $app['status_class'] = $this->getStatusClass($app['status']);
        }
        
        return $app;
    }
    
    /**
     * Get all applications (admin)
     */
    public function getAllApplications(string $status = '', string $search = '', int $page = 1, int $perPage = 20): array {
        $where = ['1=1'];
        $params = [];
        
        if ($status) {
            $where[] = 'va.status = :status';
            $params[':status'] = $status;
        }
        if ($search) {
            $where[] = '(va.application_code LIKE :search OR va.applicant_name LIKE :search OR vs.country_name LIKE :search)';
            $params[':search'] = "%{$search}%";
        }
        
        $whereStr = implode(' AND ', $where);
        $offset = ($page - 1) * $perPage;
        
        $applications = Database::fetchAll("SELECT va.*, vs.country_name, vs.country_code, vs.visa_type, u.full_name as user_name, u.email as user_email 
            FROM visa_applications va 
            JOIN visa_services vs ON va.visa_service_id = vs.id 
            JOIN users u ON va.user_id = u.id 
            WHERE {$whereStr} ORDER BY va.submitted_at DESC LIMIT {$offset}, {$perPage}", $params);
        
        $total = Database::count('visa_applications va JOIN visa_services vs ON va.visa_service_id = vs.id JOIN users u ON va.user_id = u.id', $whereStr, $params);
        
        return [
            'applications' => $applications,
            'total' => $total,
            'pages' => ceil($total / $perPage),
            'page' => $page
        ];
    }
    
    /**
     * Update application status (admin)
     */
    public function updateApplicationStatus(int $id, string $status, string $notes = ''): array {
        $progressMap = [
            'submitted' => 10,
            'under_review' => 35,
            'documents_pending' => 50,
            'approved' => 100,
            'rejected' => 100,
            'dispatched' => 90
        ];
        
        $data = [
            'status' => $status,
            'progress_percentage' => $progressMap[$status] ?? 0,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        if ($notes) {
            $data['admin_notes'] = $notes;
        }
        
        $rows = Database::update('visa_applications', $data, 'id = :id', [':id' => $id]);
        
        if ($rows > 0) {
            $app = Database::fetch("SELECT user_id, application_code FROM visa_applications WHERE id = ?", [$id]);
            if ($app) {
                createNotification($app['user_id'], 'visa', 'Visa Status Updated', 
                    'Your visa application ' . $app['application_code'] . ' is now: ' . ucwords(str_replace('_', ' ', $status)));
            }
            return ['success' => true, 'message' => 'Status updated!'];
        }
        
        return ['success' => false, 'message' => 'Update failed.'];
    }
    
    /**
     * Create visa service (admin)
     */
    public function createService(array $data): int {
        $data['requirements'] = json_encode($data['requirements'] ?? []);
        $data['documents_required'] = json_encode($data['documents_required'] ?? []);
        $data['created_at'] = date('Y-m-d H:i:s');
        
        return Database::insert('visa_services', $data);
    }
    
    /**
     * Update visa service (admin)
     */
    public function updateService(int $id, array $data): bool {
        if (isset($data['requirements'])) {
            $data['requirements'] = json_encode($data['requirements']);
        }
        if (isset($data['documents_required'])) {
            $data['documents_required'] = json_encode($data['documents_required']);
        }
        
        return Database::update('visa_services', $data, 'id = :id', [':id' => $id]) > 0;
    }
    
    /**
     * Delete visa service (admin)
     */
    public function deleteService(int $id): bool {
        return Database::delete('visa_services', 'id = ?', [$id]) > 0;
    }
    
    /**
     * Get status badge class
     */
    public static function getStatusClass(string $status): string {
        $map = ['submitted' => 'warning', 'under_review' => 'info', 'documents_pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger', 'dispatched' => 'primary'];
        return isset($map[$status]) ? $map[$status] : 'secondary';
    }
    
    /**
     * Get visa stats
     */
    public function getStats(): array {
        return [
            'total_services' => Database::count('visa_services'),
            'total_applications' => Database::count('visa_applications'),
            'pending' => Database::count('visa_applications', "status IN ('submitted', 'under_review', 'documents_pending')"),
            'approved' => Database::count('visa_applications', "status = 'approved'"),
            'rejected' => Database::count('visa_applications', "status = 'rejected'"),
            'this_month' => Database::count('visa_applications', "submitted_at >= DATE_SUB(NOW(), INTERVAL 1 MONTH)")
        ];
    }
}
