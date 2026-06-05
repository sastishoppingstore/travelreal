<?php
/**
 * Package Class - Tour Package Management
 */
class Package {
    
    /**
     * Get all packages with filters
     */
    public function getAll(string $category = '', string $country = '', float $minPrice = 0, float $maxPrice = 0, string $search = '', int $page = 1, int $perPage = 12): array {
        $where = ["status = 'active'"];
        $params = [];
        
        if ($category) {
            $where[] = 'category = :category';
            $params[':category'] = $category;
        }
        if ($country) {
            $where[] = 'destination_country = :country';
            $params[':country'] = $country;
        }
        if ($minPrice > 0) {
            $where[] = 'price >= :minPrice';
            $params[':minPrice'] = $minPrice;
        }
        if ($maxPrice > 0) {
            $where[] = 'price <= :maxPrice';
            $params[':maxPrice'] = $maxPrice;
        }
        if ($search) {
            $where[] = '(title LIKE :search OR destination_country LIKE :search OR destination_city LIKE :search)';
            $params[':search'] = "%{$search}%";
        }
        
        $whereStr = implode(' AND ', $where);
        $offset = ($page - 1) * $perPage;
        
        $packages = Database::fetchAll("SELECT * FROM packages WHERE {$whereStr} ORDER BY is_featured DESC, created_at DESC LIMIT {$offset}, {$perPage}", $params);
        
        // Decode JSON fields
        foreach ($packages as &$pkg) {
            $pkg['images'] = json_decode($pkg['images'] ?? '[]', true);
            $pkg['itinerary'] = json_decode($pkg['itinerary'] ?? '[]', true);
        }
        
        $total = Database::count('packages', $whereStr, $params);
        
        return [
            'packages' => $packages,
            'total' => $total,
            'pages' => ceil($total / $perPage),
            'page' => $page
        ];
    }
    
    /**
     * Get package by ID or slug
     */
    public function getById(int $id): ?array {
        $pkg = Database::fetch("SELECT * FROM packages WHERE id = ? AND status = 'active'", [$id]);
        if ($pkg) {
            $pkg['images'] = json_decode($pkg['images'] ?? '[]', true);
            $pkg['itinerary'] = json_decode($pkg['itinerary'] ?? '[]', true);
        }
        return $pkg;
    }
    
    public function getBySlug(string $slug): ?array {
        $pkg = Database::fetch("SELECT * FROM packages WHERE slug = ? AND status = 'active'", [$slug]);
        if ($pkg) {
            $pkg['images'] = json_decode($pkg['images'] ?? '[]', true);
            $pkg['itinerary'] = json_decode($pkg['itinerary'] ?? '[]', true);
        }
        return $pkg;
    }
    
    /**
     * Get featured packages
     */
    public function getFeatured(int $limit = 6): array {
        $packages = Database::fetchAll("SELECT * FROM packages WHERE is_featured = 1 AND status = 'active' ORDER BY created_at DESC LIMIT {$limit}");
        foreach ($packages as &$pkg) {
            $pkg['images'] = json_decode($pkg['images'] ?? '[]', true);
        }
        return $packages;
    }
    
    /**
     * Create package (admin)
     */
    public function create(array $data): int {
        $data['slug'] = $this->createSlug($data['title']);
        $data['images'] = json_encode($data['images'] ?? []);
        $data['itinerary'] = json_encode($data['itinerary'] ?? []);
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $data['rating'] = 0;
        $data['reviews_count'] = 0;
        
        return Database::insert('packages', $data);
    }
    
    /**
     * Update package (admin)
     */
    public function update(int $id, array $data): bool {
        if (isset($data['title'])) {
            $data['slug'] = $this->createSlug($data['title']);
        }
        if (isset($data['images'])) {
            $data['images'] = json_encode($data['images']);
        }
        if (isset($data['itinerary'])) {
            $data['itinerary'] = json_encode($data['itinerary']);
        }
        
        return Database::update('packages', $data, 'id = :id', [':id' => $id]) > 0;
    }
    
    /**
     * Delete package (admin)
     */
    public function delete(int $id): bool {
        return Database::delete('packages', 'id = ?', [$id]) > 0;
    }
    
    /**
     * Get categories
     */
    public function getCategories(): array {
        return ['domestic', 'international', 'honeymoon', 'adventure', 'religious'];
    }
    
    /**
     * Get all countries with packages
     */
    public function getCountries(): array {
        $results = Database::fetchAll("SELECT DISTINCT destination_country as country FROM packages WHERE status = 'active' ORDER BY destination_country");
        return array_column($results, 'country');
    }
    
    /**
     * Create URL-friendly slug
     */
    private function createSlug(string $title): string {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
        $existing = Database::fetch("SELECT COUNT(*) as count FROM packages WHERE slug LIKE ?", [$slug . '%']);
        if (($existing['count'] ?? 0) > 0) {
            $slug .= '-' . ($existing['count'] + 1);
        }
        return $slug;
    }
    
    /**
     * Get package stats
     */
    public function getStats(): array {
        return [
            'total' => Database::count('packages'),
            'active' => Database::count('packages', "status = 'active'"),
            'featured' => Database::count('packages', "is_featured = 1"),
            'categories' => $this->getCategories()
        ];
    }
}
