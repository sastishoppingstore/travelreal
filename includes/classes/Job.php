<?php
/**
 * Job Class - Recruitment Portal Management
 */
class Job {
    
    /**
     * Get all jobs with filters
     */
    public function getAll(string $type = '', string $category = '', string $country = '', string $search = '', int $page = 1, int $perPage = 12): array {
        $where = ["status = 'active'"];
        $params = [];
        
        if ($type) {
            $where[] = 'job_type = :type';
            $params[':type'] = $type;
        }
        if ($category) {
            $where[] = 'category = :category';
            $params[':category'] = $category;
        }
        if ($country) {
            $where[] = 'country = :country';
            $params[':country'] = $country;
        }
        if ($search) {
            $where[] = '(title LIKE :search OR company_name LIKE :search OR description LIKE :search OR location LIKE :search)';
            $params[':search'] = "%{$search}%";
        }
        
        $whereStr = implode(' AND ', $where);
        $offset = ($page - 1) * $perPage;
        
        $jobs = Database::fetchAll("SELECT * FROM jobs WHERE {$whereStr} ORDER BY is_featured DESC, created_at DESC LIMIT {$offset}, {$perPage}", $params);
        $total = Database::count('jobs', $whereStr, $params);
        
        return [
            'jobs' => $jobs,
            'total' => $total,
            'pages' => ceil($total / $perPage),
            'page' => $page
        ];
    }
    
    /**
     * Get featured jobs
     */
    public function getFeatured(int $limit = 6): array {
        return Database::fetchAll("SELECT * FROM jobs WHERE is_featured = 1 AND status = 'active' AND deadline >= CURDATE() ORDER BY created_at DESC LIMIT {$limit}");
    }
    
    /**
     * Get job by ID
     */
    public function getById(int $id): ?array {
        return Database::fetch("SELECT * FROM jobs WHERE id = ? AND status = 'active'", [$id]);
    }
    
    /**
     * Submit job application
     */
    public function apply(array $data): array {
        // Check if already applied
        if (Database::exists('job_applications', 'job_id = ? AND user_id = ?', [$data['job_id'], $data['user_id']])) {
            return ['success' => false, 'message' => 'You have already applied for this job.'];
        }
        
        $data['status'] = 'pending';
        $data['applied_at'] = date('Y-m-d H:i:s');
        
        // Handle CV upload
        if (isset($data['cv_file']) && is_array($data['cv_file'])) {
            $result = uploadFile($data['cv_file'], 'cv', ['pdf', 'doc', 'docx'], 10485760);
            if ($result['success']) {
                $data['cv_file'] = $result['path'];
            } else {
                return ['success' => false, 'message' => $result['message']];
            }
        }
        
        $id = Database::insert('job_applications', $data);
        
        if ($id) {
            createNotification($data['user_id'], 'job', 'Application Submitted', 'Your job application has been submitted successfully.');
            return ['success' => true, 'application_id' => $id];
        }
        
        return ['success' => false, 'message' => 'Application failed.'];
    }
    
    /**
     * Get user's job applications
     */
    public function getUserApplications(int $userId): array {
        return Database::fetchAll("SELECT ja.*, j.title as job_title, j.company_name, j.company_logo, j.location, j.job_type, j.salary_min, j.salary_max 
            FROM job_applications ja 
            JOIN jobs j ON ja.job_id = j.id 
            WHERE ja.user_id = ? ORDER BY ja.applied_at DESC", [$userId]);
    }
    
    /**
     * Get all applications (admin)
     */
    public function getAllApplications(string $status = '', string $search = '', int $page = 1, int $perPage = 20): array {
        $where = ['1=1'];
        $params = [];
        
        if ($status) {
            $where[] = 'ja.status = :status';
            $params[':status'] = $status;
        }
        if ($search) {
            $where[] = '(j.title LIKE :search OR ja.full_name LIKE :search OR ja.email LIKE :search)';
            $params[':search'] = "%{$search}%";
        }
        
        $whereStr = implode(' AND ', $where);
        $offset = ($page - 1) * $perPage;
        
        $applications = Database::fetchAll("SELECT ja.*, j.title as job_title, j.company_name 
            FROM job_applications ja 
            JOIN jobs j ON ja.job_id = j.id 
            WHERE {$whereStr} ORDER BY ja.applied_at DESC LIMIT {$offset}, {$perPage}", $params);
        
        $total = Database::count('job_applications ja JOIN jobs j ON ja.job_id = j.id', $whereStr, $params);
        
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
    public function updateApplicationStatus(int $id, string $status): array {
        $rows = Database::update('job_applications', ['status' => $status], 'id = :id', [':id' => $id]);
        
        if ($rows > 0) {
            $app = Database::fetch("SELECT user_id FROM job_applications WHERE id = ?", [$id]);
            if ($app) {
                createNotification($app['user_id'], 'job', 'Application Status Updated', 'Your job application status is now: ' . ucwords($status));
            }
            return ['success' => true, 'message' => 'Status updated!'];
        }
        
        return ['success' => false, 'message' => 'Update failed.'];
    }
    
    /**
     * Create job (admin)
     */
    public function create(array $data): int {
        $data['created_at'] = date('Y-m-d H:i:s');
        return Database::insert('jobs', $data);
    }
    
    /**
     * Update job (admin)
     */
    public function update(int $id, array $data): bool {
        return Database::update('jobs', $data, 'id = :id', [':id' => $id]) > 0;
    }
    
    /**
     * Delete job (admin)
     */
    public function delete(int $id): bool {
        return Database::delete('jobs', 'id = ?', [$id]) > 0;
    }
    
    /**
     * Get job categories
     */
    public function getCategories(): array {
        $results = Database::fetchAll("SELECT DISTINCT category FROM jobs WHERE status = 'active' ORDER BY category");
        return array_column($results, 'category');
    }
    
    /**
     * Get job types
     */
    public function getTypes(): array {
        return ['full-time', 'part-time', 'contract', 'remote'];
    }
    
    /**
     * Get job countries
     */
    public function getCountries(): array {
        $results = Database::fetchAll("SELECT DISTINCT country FROM jobs WHERE status = 'active' ORDER BY country");
        return array_column($results, 'country');
    }
    
    /**
     * Get stats
     */
    public function getStats(): array {
        return [
            'total' => Database::count('jobs'),
            'active' => Database::count('jobs', "status = 'active'"),
            'filled' => Database::count('jobs', "status = 'filled'"),
            'applications' => Database::count('job_applications'),
            'featured' => Database::count('jobs', "is_featured = 1")
        ];
    }
    
    /**
     * Get status badge class
     */
    public static function getStatusClass(string $status): string {
        $map = ['pending' => 'warning', 'reviewed' => 'info', 'shortlisted' => 'primary', 'interview' => 'info', 'hired' => 'success', 'rejected' => 'danger'];
        return isset($map[$status]) ? $map[$status] : 'secondary';
    }
}
