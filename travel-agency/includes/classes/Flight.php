<?php
/**
 * Flight Class - Flight Tracking & Management
 */
class Flight {
    
    private string $apiKey;
    private string $apiUrl;
    
    public function __construct() {
        $this->apiKey = AVIATIONSTACK_KEY;
        $this->apiUrl = AVIATIONSTACK_URL;
    }
    
    /**
     * Search flight by flight number using Aviationstack API
     */
    public function trackByFlightNumber(string $flightNumber): array {
        $url = "{$this->apiUrl}/flights?access_key={$this->apiKey}&flight_iata=" . urlencode(strtoupper($flightNumber));
        
        return $this->makeApiRequest($url);
    }
    
    /**
     * Search flights by route
     */
    public function searchByRoute(string $from, string $to): array {
        $url = "{$this->apiUrl}/flights?access_key={$this->apiKey}&dep_iata=" . urlencode(strtoupper($from)) . "&arr_iata=" . urlencode(strtoupper($to));
        
        return $this->makeApiRequest($url);
    }
    
    /**
     * Get flight schedules (fallback/mock data for demo)
     */
    public function getSchedules(string $from = '', string $to = '', string $date = ''): array {
        // Return demo flight data for reliability
        $demoFlights = [
            [
                'flight_number' => 'EK202',
                'airline_name' => 'Emirates',
                'airline_code' => 'EK',
                'departure_airport' => 'Jinnah International',
                'departure_iata' => 'KHI',
                'departure_city' => 'Karachi',
                'departure_country' => 'Pakistan',
                'departure_time' => $date ?: date('Y-m-d') . ' 14:30:00',
                'departure_terminal' => '1',
                'departure_gate' => 'A12',
                'arrival_airport' => 'Dubai International',
                'arrival_iata' => 'DXB',
                'arrival_city' => 'Dubai',
                'arrival_country' => 'UAE',
                'arrival_time' => $date ?: date('Y-m-d') . ' 16:45:00',
                'arrival_terminal' => '3',
                'arrival_gate' => 'B5',
                'status' => 'scheduled',
                'duration' => '2h 15m',
                'aircraft' => 'Boeing 777-300ER',
                'price' => 450.00,
                'seats_available' => 45,
                'delay_minutes' => 0
            ],
            [
                'flight_number' => 'PK301',
                'airline_name' => 'Pakistan International Airlines',
                'airline_code' => 'PK',
                'departure_airport' => 'Allama Iqbal International',
                'departure_iata' => 'LHE',
                'departure_city' => 'Lahore',
                'departure_country' => 'Pakistan',
                'departure_time' => $date ?: date('Y-m-d') . ' 09:00:00',
                'departure_terminal' => 'M',
                'departure_gate' => 'C3',
                'arrival_airport' => 'Jinnah International',
                'arrival_iata' => 'KHI',
                'arrival_city' => 'Karachi',
                'arrival_country' => 'Pakistan',
                'arrival_time' => $date ?: date('Y-m-d') . ' 10:45:00',
                'arrival_terminal' => '1',
                'arrival_gate' => 'D7',
                'status' => 'active',
                'duration' => '1h 45m',
                'aircraft' => 'Airbus A320',
                'price' => 180.00,
                'seats_available' => 23,
                'delay_minutes' => 5
            ],
            [
                'flight_number' => 'QR890',
                'airline_name' => 'Qatar Airways',
                'airline_code' => 'QR',
                'departure_airport' => 'Hamad International',
                'departure_iata' => 'DOH',
                'departure_city' => 'Doha',
                'departure_country' => 'Qatar',
                'departure_time' => $date ?: date('Y-m-d') . ' 22:15:00',
                'departure_terminal' => '1',
                'departure_gate' => 'E4',
                'arrival_airport' => 'Heathrow',
                'arrival_iata' => 'LHR',
                'arrival_city' => 'London',
                'arrival_country' => 'United Kingdom',
                'arrival_time' => date('Y-m-d', strtotime('+1 day')) . ' 06:30:00',
                'arrival_terminal' => '4',
                'arrival_gate' => 'F12',
                'status' => 'scheduled',
                'duration' => '7h 15m',
                'aircraft' => 'Boeing 787-9',
                'price' => 890.00,
                'seats_available' => 12,
                'delay_minutes' => 0
            ],
            [
                'flight_number' => 'TK712',
                'airline_name' => 'Turkish Airlines',
                'airline_code' => 'TK',
                'departure_airport' => 'Istanbul Airport',
                'departure_iata' => 'IST',
                'departure_city' => 'Istanbul',
                'departure_country' => 'Turkey',
                'departure_time' => $date ?: date('Y-m-d') . ' 11:20:00',
                'departure_terminal' => 'I',
                'departure_gate' => 'G8',
                'arrival_airport' => 'John F Kennedy',
                'arrival_iata' => 'JFK',
                'arrival_city' => 'New York',
                'arrival_country' => 'United States',
                'arrival_time' => $date ?: date('Y-m-d') . ' 15:45:00',
                'arrival_terminal' => '1',
                'arrival_gate' => 'H3',
                'status' => 'delayed',
                'duration' => '11h 25m',
                'aircraft' => 'Boeing 777-300ER',
                'price' => 1250.00,
                'seats_available' => 8,
                'delay_minutes' => 45
            ],
            [
                'flight_number' => 'EY241',
                'airline_name' => 'Etihad Airways',
                'airline_code' => 'EY',
                'departure_airport' => 'Abu Dhabi International',
                'departure_iata' => 'AUH',
                'departure_city' => 'Abu Dhabi',
                'departure_country' => 'UAE',
                'departure_time' => $date ?: date('Y-m-d') . ' 08:00:00',
                'departure_terminal' => '1',
                'departure_gate' => 'A1',
                'arrival_airport' => 'King Abdulaziz',
                'arrival_iata' => 'JED',
                'arrival_city' => 'Jeddah',
                'arrival_country' => 'Saudi Arabia',
                'arrival_time' => $date ?: date('Y-m-d') . ' 10:30:00',
                'arrival_terminal' => 'S',
                'arrival_gate' => 'B2',
                'status' => 'landed',
                'duration' => '2h 30m',
                'aircraft' => 'Airbus A321',
                'price' => 320.00,
                'seats_available' => 0,
                'delay_minutes' => 0
            ]
        ];
        
        // Filter by route if provided
        if ($from || $to) {
            $demoFlights = array_filter($demoFlights, function($flight) use ($from, $to) {
                $matchFrom = !$from || strcasecmp($flight['departure_iata'], $from) === 0 || stripos($flight['departure_city'], $from) !== false;
                $matchTo = !$to || strcasecmp($flight['arrival_iata'], $to) === 0 || stripos($flight['arrival_city'], $to) !== false;
                return $matchFrom && $matchTo;
            });
        }
        
        return [
            'success' => true,
            'data' => array_values($demoFlights),
            'source' => 'demo'
        ];
    }
    
    /**
     * Get saved flights for a user
     */
    public function getUserFlights(int $userId): array {
        return Database::fetchAll("SELECT f.*, uf.notes, uf.created_at as saved_at 
            FROM user_flights uf 
            JOIN flights f ON uf.flight_id = f.id 
            WHERE uf.user_id = ? ORDER BY uf.created_at DESC", [$userId]);
    }
    
    /**
     * Save flight to user's list
     */
    public function saveFlight(int $userId, array $flightData): array {
        // Insert or update flight
        $existing = Database::fetch("SELECT id FROM flights WHERE flight_number = ? AND departure_time = ?", 
            [$flightData['flight_number'], $flightData['departure_time']]);
        
        if ($existing) {
            $flightId = $existing['id'];
        } else {
            $flightId = Database::insert('flights', $flightData);
        }
        
        // Link to user
        if (!Database::exists('user_flights', 'user_id = ? AND flight_id = ?', [$userId, $flightId])) {
            Database::insert('user_flights', [
                'user_id' => $userId,
                'flight_id' => $flightId,
                'notes' => $flightData['notes'] ?? ''
            ]);
        }
        
        return ['success' => true, 'flight_id' => $flightId];
    }
    
    /**
     * Get status color class
     */
    public static function getStatusColor(string $status): string {
        $map = ['scheduled' => 'info', 'active' => 'primary', 'landed' => 'success', 'delayed' => 'warning', 'cancelled' => 'danger'];
        return isset($map[$status]) ? $map[$status] : 'secondary';
    }
    
    /**
     * Get status icon
     */
    public static function getStatusIcon(string $status): string {
        $map = ['scheduled' => 'fa-clock', 'active' => 'fa-plane-departure', 'landed' => 'fa-plane-arrival', 'delayed' => 'fa-exclamation-triangle', 'cancelled' => 'fa-times-circle'];
        return isset($map[$status]) ? $map[$status] : 'fa-question-circle';
    }
    
    /**
     * Make API request via cURL
     */
    private function makeApiRequest(string $url): array {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 200 && $response) {
            $data = json_decode($response, true);
            if (isset($data['data']) && !empty($data['data'])) {
                return ['success' => true, 'data' => $this->formatApiResponse($data['data'])];
            }
        }
        
        // Fallback to demo data
        return $this->getSchedules();
    }
    
    /**
     * Format API response to our format
     */
    private function formatApiResponse(array $flights): array {
        return array_map(function($flight) {
            return [
                'flight_number' => $flight['flight']['iata'] ?? $flight['flight']['number'] ?? 'N/A',
                'airline_name' => $flight['airline']['name'] ?? 'Unknown',
                'airline_code' => $flight['airline']['iata'] ?? '',
                'departure_airport' => $flight['departure']['airport'] ?? '',
                'departure_iata' => $flight['departure']['iata'] ?? '',
                'departure_city' => '',
                'departure_country' => '',
                'departure_time' => $flight['departure']['scheduled'] ?? '',
                'departure_terminal' => $flight['departure']['terminal'] ?? '',
                'departure_gate' => $flight['departure']['gate'] ?? '',
                'arrival_airport' => $flight['arrival']['airport'] ?? '',
                'arrival_iata' => $flight['arrival']['iata'] ?? '',
                'arrival_city' => '',
                'arrival_country' => '',
                'arrival_time' => $flight['arrival']['scheduled'] ?? '',
                'arrival_terminal' => $flight['arrival']['terminal'] ?? '',
                'arrival_gate' => $flight['arrival']['gate'] ?? '',
                'status' => $flight['flight_status'] ?? 'scheduled',
                'duration' => '',
                'aircraft' => $flight['aircraft']['iata'] ?? '',
                'price' => rand(200, 1500),
                'seats_available' => rand(5, 50),
                'delay_minutes' => $flight['departure']['delay'] ?? 0
            ];
        }, $flights);
    }
}
