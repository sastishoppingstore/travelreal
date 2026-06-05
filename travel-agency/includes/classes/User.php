<?php
/**
 * User Class - Authentication & User Management
 */
class User {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Register a new user
     */
    public function register(array $data): array {
        // Check if email exists
        if (Database::exists('users', 'email = :email', [':email' => $data['email']])) {
            return ['success' => false, 'message' => 'Email already registered.'];
        }
        
        // Hash password
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        $data['role'] = 'customer';
        $data['status'] = 'active';
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        // Remove confirm_password
        unset($data['confirm_password']);
        
        $id = Database::insert('users', $data);
        
        if ($id) {
            $this->loginUser($id);
            return ['success' => true, 'message' => 'Registration successful!', 'user_id' => $id];
        }
        
        return ['success' => false, 'message' => 'Registration failed.'];
    }
    
    /**
     * Login user
     */
    public function login(string $email, string $password): array {
        $user = Database::fetch("SELECT * FROM users WHERE email = :email AND status = 'active'", [':email' => $email]);
        
        if (!$user || !password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => 'Invalid email or password.'];
        }
        
        $this->loginUser($user['id']);
        return ['success' => true, 'message' => 'Login successful!', 'user' => $this->sanitizeUser($user)];
    }
    
    /**
     * Login user by ID (session restore)
     */
    private function loginUser(int $userId): void {
        $user = Database::fetch("SELECT * FROM users WHERE id = ?", [$userId]);
        if ($user) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_avatar'] = $user['avatar'];
            $_SESSION['last_activity'] = time();
        }
    }
    
    /**
     * Logout user
     */
    public function logout(): void {
        $_SESSION = [];
        session_destroy();
    }
    
    /**
     * Get user by ID
     */
    public function getById(int $id): ?array {
        return Database::fetch("SELECT id, role, full_name, email, phone, avatar, country, city, address, status, created_at FROM users WHERE id = ?", [$id]);
    }
    
    /**
     * Update user profile
     */
    public function update(int $id, array $data): array {
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        // Prevent role/status modification through update
        unset($data['role'], $data['status'], $data['password']);
        
        $rows = Database::update('users', $data, 'id = :id', [':id' => $id]);
        
        return ['success' => $rows > 0, 'message' => $rows > 0 ? 'Profile updated!' : 'No changes made.'];
    }
    
    /**
     * Change password
     */
    public function changePassword(int $id, string $currentPassword, string $newPassword): array {
        $user = Database::fetch("SELECT password FROM users WHERE id = ?", [$id]);
        
        if (!$user || !password_verify($currentPassword, $user['password'])) {
            return ['success' => false, 'message' => 'Current password is incorrect.'];
        }
        
        $hashed = password_hash($newPassword, PASSWORD_BCRYPT);
        Database::update('users', ['password' => $hashed, 'updated_at' => date('Y-m-d H:i:s')], 'id = :id', [':id' => $id]);
        
        return ['success' => true, 'message' => 'Password changed successfully!'];
    }
    
    /**
     * Get all users (admin)
     */
    public function getAll(string $role = '', string $status = '', string $search = '', int $page = 1, int $perPage = 20): array {
        $where = ['1=1'];
        $params = [];
        
        if ($role) {
            $where[] = 'role = :role';
            $params[':role'] = $role;
        }
        if ($status) {
            $where[] = 'status = :status';
            $params[':status'] = $status;
        }
        if ($search) {
            $where[] = '(full_name LIKE :search OR email LIKE :search OR phone LIKE :search)';
            $params[':search'] = "%{$search}%";
        }
        
        $whereStr = implode(' AND ', $where);
        $offset = ($page - 1) * $perPage;
        
        $users = Database::fetchAll("SELECT id, role, full_name, email, phone, avatar, country, city, status, created_at FROM users WHERE {$whereStr} ORDER BY created_at DESC LIMIT {$offset}, {$perPage}", $params);
        
        $total = Database::count('users', $whereStr, $params);
        
        return [
            'users' => $users,
            'total' => $total,
            'pages' => ceil($total / $perPage),
            'page' => $page
        ];
    }
    
    /**
     * Update user status (admin)
     */
    public function updateStatus(int $id, string $status): array {
        $rows = Database::update('users', ['status' => $status, 'updated_at' => date('Y-m-d H:i:s')], 'id = :id', [':id' => $id]);
        return ['success' => $rows > 0, 'message' => 'Status updated!'];
    }
    
    /**
     * Get user statistics
     */
    public function getStats(): array {
        return [
            'total' => Database::count('users'),
            'customers' => Database::count('users', "role = 'customer'"),
            'admins' => Database::count('users', "role = 'admin'"),
            'agents' => Database::count('users', "role = 'agent'"),
            'active' => Database::count('users', "status = 'active'"),
            'new_this_month' => Database::count('users', "created_at >= DATE_SUB(NOW(), INTERVAL 1 MONTH)")
        ];
    }
    
    /**
     * Check session timeout
     */
    public function checkSession(): bool {
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
            $this->logout();
            return false;
        }
        $_SESSION['last_activity'] = time();
        return true;
    }
    
    /**
     * Remove sensitive fields
     */
    private function sanitizeUser(array $user): array {
        unset($user['password']);
        return $user;
    }
}
