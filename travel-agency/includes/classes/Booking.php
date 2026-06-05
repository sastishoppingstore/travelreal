<?php
/**
 * Booking Class - Flight & Package Booking Management
 */
class Booking {
    
    /**
     * Create a new booking
     */
    public function create(array $data): array {
        $data['booking_code'] = generateCode('BKG');
        $data['booking_status'] = 'pending';
        $data['payment_status'] = 'pending';
        $data['created_at'] = date('Y-m-d H:i:s');
        
        $id = Database::insert('bookings', $data);
        
        if ($id) {
            // Create notification
            createNotification($data['user_id'], 'booking', 'New Booking', 'Your booking ' . $data['booking_code'] . ' has been received.');
            
            return ['success' => true, 'booking_id' => $id, 'booking_code' => $data['booking_code']];
        }
        
        return ['success' => false, 'message' => 'Booking failed.'];
    }
    
    /**
     * Get booking by ID
     */
    public function getById(int $id): ?array {
        return Database::fetch("SELECT b.*, p.title as package_title, p.images as package_images FROM bookings b LEFT JOIN packages p ON b.package_id = p.id WHERE b.id = ?", [$id]);
    }
    
    /**
     * Get booking by code
     */
    public function getByCode(string $code): ?array {
        return Database::fetch("SELECT b.*, p.title as package_title FROM bookings b LEFT JOIN packages p ON b.package_id = p.id WHERE b.booking_code = ?", [$code]);
    }
    
    /**
     * Get user's bookings
     */
    public function getByUser(int $userId, int $page = 1, int $perPage = 10): array {
        $offset = ($page - 1) * $perPage;
        
        $bookings = Database::fetchAll("SELECT b.*, p.title as package_title, p.images as package_images FROM bookings b LEFT JOIN packages p ON b.package_id = p.id WHERE b.user_id = ? ORDER BY b.created_at DESC LIMIT {$offset}, {$perPage}", [$userId]);
        
        $total = Database::count('bookings', 'user_id = ?', [$userId]);
        
        return [
            'bookings' => $bookings,
            'total' => $total,
            'pages' => ceil($total / $perPage),
            'page' => $page
        ];
    }
    
    /**
     * Get all bookings (admin)
     */
    public function getAll(string $status = '', string $type = '', string $search = '', int $page = 1, int $perPage = 20): array {
        $where = ['1=1'];
        $params = [];
        
        if ($status) {
            $where[] = 'b.booking_status = :status';
            $params[':status'] = $status;
        }
        if ($type) {
            $where[] = 'b.booking_type = :type';
            $params[':type'] = $type;
        }
        if ($search) {
            $where[] = '(b.booking_code LIKE :search OR u.full_name LIKE :search OR u.email LIKE :search)';
            $params[':search'] = "%{$search}%";
        }
        
        $whereStr = implode(' AND ', $where);
        $offset = ($page - 1) * $perPage;
        
        $bookings = Database::fetchAll("SELECT b.*, u.full_name as user_name, u.email as user_email, p.title as package_title 
            FROM bookings b 
            LEFT JOIN users u ON b.user_id = u.id 
            LEFT JOIN packages p ON b.package_id = p.id 
            WHERE {$whereStr} ORDER BY b.created_at DESC LIMIT {$offset}, {$perPage}", $params);
        
        $total = Database::count('bookings b LEFT JOIN users u ON b.user_id = u.id LEFT JOIN packages p ON b.package_id = p.id', $whereStr, $params);
        
        return [
            'bookings' => $bookings,
            'total' => $total,
            'pages' => ceil($total / $perPage),
            'page' => $page
        ];
    }
    
    /**
     * Update booking status (admin)
     */
    public function updateStatus(int $id, string $status): array {
        $rows = Database::update('bookings', ['booking_status' => $status], 'id = :id', [':id' => $id]);
        
        if ($rows > 0) {
            $booking = $this->getById($id);
            if ($booking) {
                createNotification($booking['user_id'], 'booking', 'Booking Updated', 'Your booking ' . $booking['booking_code'] . ' is now ' . $status);
            }
            return ['success' => true, 'message' => 'Status updated!'];
        }
        
        return ['success' => false, 'message' => 'Update failed.'];
    }
    
    /**
     * Update payment status
     */
    public function updatePayment(int $id, string $status): bool {
        return Database::update('bookings', ['payment_status' => $status], 'id = :id', [':id' => $id]) > 0;
    }
    
    /**
     * Cancel booking
     */
    public function cancel(int $id): array {
        return $this->updateStatus($id, 'cancelled');
    }
    
    /**
     * Get booking statistics
     */
    public function getStats(): array {
        return [
            'total' => Database::count('bookings'),
            'pending' => Database::count('bookings', "booking_status = 'pending'"),
            'confirmed' => Database::count('bookings', "booking_status = 'confirmed'"),
            'completed' => Database::count('bookings', "booking_status = 'completed'"),
            'cancelled' => Database::count('bookings', "booking_status = 'cancelled'"),
            'revenue' => Database::fetch("SELECT COALESCE(SUM(total_amount), 0) as total FROM bookings WHERE payment_status = 'paid'")['total'] ?? 0,
            'this_month' => Database::count('bookings', "created_at >= DATE_SUB(NOW(), INTERVAL 1 MONTH)")
        ];
    }
    
    /**
     * Get recent bookings
     */
    public function getRecent(int $limit = 10): array {
        return Database::fetchAll("SELECT b.*, u.full_name as user_name FROM bookings b LEFT JOIN users u ON b.user_id = u.id ORDER BY b.created_at DESC LIMIT {$limit}");
    }
}
