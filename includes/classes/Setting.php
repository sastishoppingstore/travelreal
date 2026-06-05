<?php
/**
 * Setting Class - Site Settings Management
 */
class Setting {
    
    /**
     * Get settings
     */
    public function get(): ?array {
        $settings = Database::fetch("SELECT * FROM settings WHERE id = 1");
        if ($settings && $settings['social_links']) {
            $settings['social_links'] = json_decode($settings['social_links'], true);
        }
        return $settings;
    }
    
    /**
     * Update settings
     */
    public function update(array $data): bool {
        if (isset($data['social_links']) && is_array($data['social_links'])) {
            $data['social_links'] = json_encode($data['social_links']);
        }
        return Database::update('settings', $data, 'id = 1') > 0;
    }
    
    /**
     * Check if installed
     */
    public function isInstalled(): bool {
        try {
            $settings = Database::fetch("SELECT is_installed FROM settings WHERE id = 1");
            return $settings && $settings['is_installed'] == 1;
        } catch (PDOException $e) {
            return false;
        }
    }
    
    /**
     * Get setting value by key
     */
    public function getValue(string $key, $default = null) {
        $settings = $this->get();
        return $settings[$key] ?? $default;
    }
}
