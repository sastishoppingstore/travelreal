<?php
/**
 * WorldLink Travel & Recruitment - Installation Script
 * One-click installer with full database setup
 */

// Check if already installed
try {
    $dsn = "mysql:host=sdb-71.hosting.stackcp.net;dbname=travelagent-353035391968;charset=utf8mb4";
    $pdo = new PDO($dsn, 'travelagent-353035391968', 'Wafa@1122');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $check = $pdo->query("SHOW TABLES LIKE 'settings'");
    if ($check->rowCount() > 0) {
        $installed = $pdo->query("SELECT is_installed FROM settings WHERE id = 1");
        if ($installed && $installed->fetchColumn() == 1) {
            die("<div style='text-align:center;padding:50px;font-family:Arial;'>
                <h2>Already Installed</h2>
                <p>WorldLink Travel & Recruitment is already installed.</p>
                <a href='../index.php' style='color:#0D6EFD;'>Go to Homepage</a>
            </div>");
        }
    }
} catch (PDOException $e) {
    // Database not ready yet, continue
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $siteName = trim($_POST['site_name'] ?? '');
    $adminEmail = trim($_POST['admin_email'] ?? '');
    $adminPassword = $_POST['admin_password'] ?? '';
    $adminName = trim($_POST['admin_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $whatsapp = trim($_POST['whatsapp'] ?? '');
    
    if (empty($siteName) || empty($adminEmail) || empty($adminPassword) || empty($adminName)) {
        $error = 'Please fill in all required fields.';
    } elseif (strlen($adminPassword) < 8) {
        $error = 'Password must be at least 8 characters.';
    } elseif (!filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } else {
        try {
            // Create full schema
            $schema = getSchema();
            
            foreach ($schema as $sql) {
                $pdo->exec($sql);
            }
            
            // Seed airports
            seedAirports($pdo);
            
            // Seed visa services
            seedVisaServices($pdo);
            
            // Seed packages
            seedPackages($pdo);
            
            // Seed jobs
            seedJobs($pdo);
            
            // Create admin user
            $hashedPassword = password_hash($adminPassword, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO users (role, full_name, email, phone, password, country, status, created_at) 
                VALUES ('admin', ?, ?, ?, ?, 'Pakistan', 'active', NOW())");
            $stmt->execute([$adminName, $adminEmail, $phone, $hashedPassword]);
            
            // Insert settings
            $social = json_encode([
                'facebook' => '',
                'twitter' => '',
                'instagram' => '',
                'linkedin' => '',
                'youtube' => ''
            ]);
            
            $stmt = $pdo->prepare("INSERT INTO settings (site_name, contact_email, contact_phone, whatsapp_number, currency, social_links, meta_title, meta_description, theme_color, installation_date, is_installed) 
                VALUES (?, ?, ?, ?, 'USD', ?, ?, ?, '#0D6EFD', NOW(), 1)");
            $stmt->execute([$siteName, $adminEmail, $phone, $whatsapp, $social, $siteName . ' - Your Gateway to the World', 'WorldLink Travel & Recruitment - Your Gateway to the World']);
            
            $success = 'Installation completed successfully! Redirecting...';
            
            // Self-destruct
            rename(__FILE__, __FILE__ . '.bak');
            
            header("Refresh: 3; URL=../index.php");
            
        } catch (PDOException $e) {
            $error = 'Installation failed: ' . $e->getMessage();
        }
    }
}

function getSchema(): array {
    return [
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            role ENUM('admin','customer','agent') DEFAULT 'customer',
            full_name VARCHAR(100) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            phone VARCHAR(20),
            password VARCHAR(255) NOT NULL,
            avatar VARCHAR(255) DEFAULT NULL,
            country VARCHAR(100) DEFAULT NULL,
            city VARCHAR(100) DEFAULT NULL,
            address TEXT DEFAULT NULL,
            status ENUM('active','inactive','banned') DEFAULT 'active',
            last_login DATETIME DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_email (email),
            INDEX idx_role (role),
            INDEX idx_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS settings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            site_name VARCHAR(255) DEFAULT 'WorldLink Travel',
            site_logo VARCHAR(255) DEFAULT NULL,
            site_favicon VARCHAR(255) DEFAULT NULL,
            contact_email VARCHAR(100) DEFAULT NULL,
            contact_phone VARCHAR(20) DEFAULT NULL,
            whatsapp_number VARCHAR(20) DEFAULT NULL,
            address TEXT DEFAULT NULL,
            currency VARCHAR(10) DEFAULT 'USD',
            social_links JSON DEFAULT NULL,
            meta_title VARCHAR(255) DEFAULT NULL,
            meta_description TEXT DEFAULT NULL,
            theme_color VARCHAR(20) DEFAULT '#0D6EFD',
            installation_date TIMESTAMP NULL,
            is_installed BOOLEAN DEFAULT 0
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS packages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            slug VARCHAR(255) UNIQUE NOT NULL,
            description TEXT DEFAULT NULL,
            destination_country VARCHAR(100) DEFAULT NULL,
            destination_city VARCHAR(100) DEFAULT NULL,
            duration_days INT DEFAULT 0,
            price DECIMAL(10,2) DEFAULT 0.00,
            discount_price DECIMAL(10,2) DEFAULT NULL,
            images JSON DEFAULT NULL,
            itinerary LONGTEXT DEFAULT NULL,
            inclusions TEXT DEFAULT NULL,
            exclusions TEXT DEFAULT NULL,
            category ENUM('domestic','international','honeymoon','adventure','religious') DEFAULT 'international',
            rating DECIMAL(2,1) DEFAULT 0.0,
            reviews_count INT DEFAULT 0,
            is_featured BOOLEAN DEFAULT 0,
            status ENUM('active','inactive') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_category (category),
            INDEX idx_country (destination_country),
            INDEX idx_featured (is_featured),
            INDEX idx_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS bookings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            booking_code VARCHAR(20) UNIQUE NOT NULL,
            user_id INT NOT NULL,
            package_id INT DEFAULT NULL,
            booking_type ENUM('flight','package','visa','hotel') DEFAULT 'package',
            from_airport VARCHAR(10) DEFAULT NULL,
            to_airport VARCHAR(10) DEFAULT NULL,
            departure_date DATE DEFAULT NULL,
            return_date DATE DEFAULT NULL,
            passengers INT DEFAULT 1,
            class_type ENUM('economy','business','first') DEFAULT 'economy',
            total_amount DECIMAL(10,2) DEFAULT 0.00,
            payment_status ENUM('pending','paid','refunded') DEFAULT 'pending',
            booking_status ENUM('pending','confirmed','cancelled','completed') DEFAULT 'pending',
            special_requests TEXT DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            INDEX idx_user (user_id),
            INDEX idx_code (booking_code),
            INDEX idx_status (booking_status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS airports (
            id INT AUTO_INCREMENT PRIMARY KEY,
            iata_code VARCHAR(10) UNIQUE NOT NULL,
            icao_code VARCHAR(10) DEFAULT NULL,
            name VARCHAR(255) NOT NULL,
            city VARCHAR(100) DEFAULT NULL,
            country VARCHAR(100) DEFAULT NULL,
            country_code VARCHAR(5) DEFAULT NULL,
            latitude DECIMAL(10,8) DEFAULT NULL,
            longitude DECIMAL(11,8) DEFAULT NULL,
            timezone VARCHAR(50) DEFAULT NULL,
            is_international BOOLEAN DEFAULT 1,
            is_active BOOLEAN DEFAULT 1,
            INDEX idx_iata (iata_code),
            INDEX idx_city (city),
            INDEX idx_country (country)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS flights (
            id INT AUTO_INCREMENT PRIMARY KEY,
            flight_number VARCHAR(20) NOT NULL,
            airline_code VARCHAR(5) DEFAULT NULL,
            airline_name VARCHAR(100) DEFAULT NULL,
            from_airport VARCHAR(10) DEFAULT NULL,
            to_airport VARCHAR(10) DEFAULT NULL,
            departure_time DATETIME DEFAULT NULL,
            arrival_time DATETIME DEFAULT NULL,
            status ENUM('scheduled','active','landed','delayed','cancelled') DEFAULT 'scheduled',
            delay_minutes INT DEFAULT 0,
            gate VARCHAR(10) DEFAULT NULL,
            terminal VARCHAR(10) DEFAULT NULL,
            aircraft_type VARCHAR(50) DEFAULT NULL,
            price DECIMAL(10,2) DEFAULT 0.00,
            seats_available INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_flight (flight_number),
            INDEX idx_route (from_airport, to_airport),
            INDEX idx_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS user_flights (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            flight_id INT NOT NULL,
            notes TEXT DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (flight_id) REFERENCES flights(id) ON DELETE CASCADE,
            UNIQUE KEY unique_user_flight (user_id, flight_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS visa_services (
            id INT AUTO_INCREMENT PRIMARY KEY,
            country_code VARCHAR(5) DEFAULT NULL,
            country_name VARCHAR(100) NOT NULL,
            visa_type ENUM('tourist','business','work','student','transit','medical') DEFAULT 'tourist',
            processing_time VARCHAR(50) DEFAULT NULL,
            validity VARCHAR(50) DEFAULT NULL,
            price DECIMAL(10,2) DEFAULT 0.00,
            requirements LONGTEXT DEFAULT NULL,
            documents_required LONGTEXT DEFAULT NULL,
            description TEXT DEFAULT NULL,
            status ENUM('active','inactive') DEFAULT 'active',
            flag_image VARCHAR(255) DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_country (country_name),
            INDEX idx_type (visa_type),
            INDEX idx_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS visa_applications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            application_code VARCHAR(20) UNIQUE NOT NULL,
            user_id INT NOT NULL,
            visa_service_id INT NOT NULL,
            applicant_name VARCHAR(100) NOT NULL,
            passport_number VARCHAR(50) NOT NULL,
            passport_expiry DATE DEFAULT NULL,
            nationality VARCHAR(100) DEFAULT NULL,
            travel_date DATE DEFAULT NULL,
            return_date DATE DEFAULT NULL,
            purpose TEXT DEFAULT NULL,
            documents JSON DEFAULT NULL,
            status ENUM('submitted','under_review','documents_pending','approved','rejected','dispatched') DEFAULT 'submitted',
            progress_percentage INT DEFAULT 0,
            admin_notes TEXT DEFAULT NULL,
            submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (visa_service_id) REFERENCES visa_services(id) ON DELETE CASCADE,
            INDEX idx_user (user_id),
            INDEX idx_code (application_code),
            INDEX idx_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS jobs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            company_name VARCHAR(255) DEFAULT NULL,
            company_logo VARCHAR(255) DEFAULT NULL,
            location VARCHAR(255) DEFAULT NULL,
            country VARCHAR(100) DEFAULT NULL,
            job_type ENUM('full-time','part-time','contract','remote') DEFAULT 'full-time',
            category VARCHAR(100) DEFAULT NULL,
            salary_min DECIMAL(10,2) DEFAULT NULL,
            salary_max DECIMAL(10,2) DEFAULT NULL,
            currency VARCHAR(10) DEFAULT 'USD',
            description LONGTEXT DEFAULT NULL,
            requirements LONGTEXT DEFAULT NULL,
            benefits LONGTEXT DEFAULT NULL,
            deadline DATE DEFAULT NULL,
            is_featured BOOLEAN DEFAULT 0,
            status ENUM('active','closed','filled') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_type (job_type),
            INDEX idx_category (category),
            INDEX idx_featured (is_featured),
            INDEX idx_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS job_applications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            job_id INT NOT NULL,
            user_id INT NOT NULL,
            full_name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            phone VARCHAR(20) DEFAULT NULL,
            cv_file VARCHAR(255) DEFAULT NULL,
            cover_letter TEXT DEFAULT NULL,
            experience_years INT DEFAULT 0,
            current_salary DECIMAL(10,2) DEFAULT NULL,
            expected_salary DECIMAL(10,2) DEFAULT NULL,
            status ENUM('pending','reviewed','shortlisted','interview','hired','rejected') DEFAULT 'pending',
            applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            INDEX idx_job (job_id),
            INDEX idx_user (user_id),
            INDEX idx_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS notifications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT DEFAULT 0,
            type ENUM('booking','visa','job','flight','system') DEFAULT 'system',
            title VARCHAR(255) NOT NULL,
            message TEXT NOT NULL,
            is_read BOOLEAN DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_user (user_id),
            INDEX idx_read (is_read)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS activity_log (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT DEFAULT 0,
            action VARCHAR(100) NOT NULL,
            details TEXT DEFAULT NULL,
            ip_address VARCHAR(45) DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_user (user_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    ];
}

function seedAirports(PDO $pdo): void {
    $airports = [
        ['KHI','OPKC','Jinnah International Airport','Karachi','Pakistan','PK',24.9008,67.1681,'Asia/Karachi',1,1],
        ['LHE','OPLA','Allama Iqbal International Airport','Lahore','Pakistan','PK',31.5216,74.4036,'Asia/Karachi',1,1],
        ['ISB','OPIS','Islamabad International Airport','Islamabad','Pakistan','PK',33.6161,73.0992,'Asia/Karachi',1,1],
        ['DXB','OMDB','Dubai International Airport','Dubai','United Arab Emirates','AE',25.2532,55.3657,'Asia/Dubai',1,1],
        ['AUH','OMAA','Abu Dhabi International Airport','Abu Dhabi','United Arab Emirates','AE',24.4330,54.6511,'Asia/Dubai',1,1],
        ['JED','OEJN','King Abdulaziz International Airport','Jeddah','Saudi Arabia','SA',21.6796,39.1565,'Asia/Riyadh',1,1],
        ['RUH','OERK','King Khalid International Airport','Riyadh','Saudi Arabia','SA',24.9576,46.6989,'Asia/Riyadh',1,1],
        ['DOH','OTHH','Hamad International Airport','Doha','Qatar','QA',25.2731,51.6081,'Asia/Qatar',1,1],
        ['IST','LTFM','Istanbul Airport','Istanbul','Turkey','TR',41.2753,28.7519,'Europe/Istanbul',1,1],
        ['LHR','EGLL','Heathrow Airport','London','United Kingdom','GB',51.4700,-0.4543,'Europe/London',1,1],
        ['CDG','LFPG','Charles de Gaulle Airport','Paris','France','FR',49.0097,2.5479,'Europe/Paris',1,1],
        ['JFK','KJFK','John F Kennedy International Airport','New York','United States','US',40.6413,-73.7781,'America/New_York',1,1],
        ['LAX','KLAX','Los Angeles International Airport','Los Angeles','United States','US',33.9425,-118.4081,'America/Los_Angeles',1,1],
        ['SIN','WSSS','Singapore Changi Airport','Singapore','Singapore','SG',1.3644,103.9915,'Asia/Singapore',1,1],
        ['BKK','VTBS','Suvarnabhumi Airport','Bangkok','Thailand','TH',13.6900,100.7501,'Asia/Bangkok',1,1],
        ['KUL','WMKK','Kuala Lumpur International Airport','Kuala Lumpur','Malaysia','MY',2.7456,101.7072,'Asia/Kuala_Lumpur',1,1],
        ['HKG','VHHH','Hong Kong International Airport','Hong Kong','Hong Kong','HK',22.3080,113.9185,'Asia/Hong_Kong',1,1],
        ['NRT','RJAA','Narita International Airport','Tokyo','Japan','JP',35.7647,140.3864,'Asia/Tokyo',1,1],
        ['SYD','YSSY','Sydney Kingsford Smith Airport','Sydney','Australia','AU',-33.9399,151.1753,'Australia/Sydney',1,1],
        ['CAI','HECA','Cairo International Airport','Cairo','Egypt','EG',30.1219,31.4056,'Africa/Cairo',1,1],
        ['MCT','OOMS','Muscat International Airport','Muscat','Oman','OM',23.5933,58.2844,'Asia/Muscat',1,1],
        ['BAH','OBBI','Bahrain International Airport','Manama','Bahrain','BH',26.2708,50.6336,'Asia/Bahrain',1,1],
        ['KWI','OKBK','Kuwait International Airport','Kuwait City','Kuwait','KW',29.2266,47.9689,'Asia/Kuwait',1,1],
        ['AMM','OJAI','Queen Alia International Airport','Amman','Jordan','JO',31.7226,35.9932,'Asia/Amman',1,1],
        ['BEY','OLBA','Beirut-Rafic Hariri International Airport','Beirut','Lebanon','LB',33.8209,35.4884,'Asia/Beirut',1,1],
        ['SFO','KSFO','San Francisco International Airport','San Francisco','United States','US',37.6213,-122.3790,'America/Los_Angeles',1,1],
        ['ORD','KORD','OHare International Airport','Chicago','United States','US',41.9742,-87.9073,'America/Chicago',1,1],
        ['YYZ','CYYZ','Toronto Pearson International Airport','Toronto','Canada','CA',43.6777,-79.6248,'America/Toronto',1,1],
        ['YVR','CYVR','Vancouver International Airport','Vancouver','Canada','CA',49.1967,-123.1815,'America/Vancouver',1,1],
        ['FRA','EDDF','Frankfurt Airport','Frankfurt','Germany','DE',50.0379,8.5622,'Europe/Berlin',1,1],
        ['AMS','EHAM','Amsterdam Airport Schiphol','Amsterdam','Netherlands','NL',52.3105,4.7683,'Europe/Amsterdam',1,1],
        ['MAD','LEMD','Adolfo Suarez Madrid-Barajas Airport','Madrid','Spain','ES',40.4983,-3.5676,'Europe/Madrid',1,1],
        ['FCO','LIRF','Leonardo da Vinci International Airport','Rome','Italy','IT',41.8003,12.2389,'Europe/Rome',1,1],
        ['MUC','EDDM','Munich Airport','Munich','Germany','DE',48.3538,11.7861,'Europe/Berlin',1,1],
        ['ZRH','LSZH','Zurich Airport','Zurich','Switzerland','CH',47.4647,8.5492,'Europe/Zurich',1,1],
        ['VIE','LOWW','Vienna International Airport','Vienna','Austria','AT',48.1103,16.5697,'Europe/Vienna',1,1],
        ['MUM','VABB','Chhatrapati Shivaji Maharaj International Airport','Mumbai','India','IN',19.0896,72.8656,'Asia/Kolkata',1,1],
        ['DEL','VIDP','Indira Gandhi International Airport','Delhi','India','IN',28.5562,77.1000,'Asia/Kolkata',1,1],
        ['MAA','VOMM','Chennai International Airport','Chennai','India','IN',12.9941,80.1709,'Asia/Kolkata',1,1],
        ['BLR','VOBL','Kempegowda International Airport','Bangalore','India','IN',13.1986,77.7066,'Asia/Kolkata',1,1],
        ['CGK','WIII','Soekarno-Hatta International Airport','Jakarta','Indonesia','ID',-6.1256,106.6559,'Asia/Jakarta',1,1],
        ['MNL','RPLL','Ninoy Aquino International Airport','Manila','Philippines','PH',14.5086,121.0198,'Asia/Manila',1,1],
        ['ICN','RKSI','Incheon International Airport','Seoul','South Korea','KR',37.4602,126.4407,'Asia/Seoul',1,1],
        ['PEK','ZBAA','Beijing Capital International Airport','Beijing','China','CN',40.0799,116.6031,'Asia/Shanghai',1,1],
        ['PVG','ZSPD','Shanghai Pudong International Airport','Shanghai','China','CN',31.1443,121.8083,'Asia/Shanghai',1,1],
        ['GRU','SBGR','Sao Paulo/Guarulhos International Airport','Sao Paulo','Brazil','BR',-23.4356,-46.4731,'America/Sao_Paulo',1,1],
        ['JNB','FAOR','OR Tambo International Airport','Johannesburg','South Africa','ZA',-26.1392,28.2460,'Africa/Johannesburg',1,1],
        ['LOS','DNMM','Murtala Muhammed International Airport','Lagos','Nigeria','NG',6.5774,3.3212,'Africa/Lagos',1,1],
        ['NBO','HKJK','Jomo Kenyatta International Airport','Nairobi','Kenya','KE',-1.3192,36.9278,'Africa/Nairobi',1,1],
        ['DPS','WADD','Ngurah Rai International Airport','Bali','Indonesia','ID',-8.7482,115.1672,'Asia/Makassar',1,1],
        ['MLE','VRMM','Velana International Airport','Male','Maldives','MV',4.1918,73.5291,'Indian/Maldives',1,1],
        ['CMB','VCBI','Bandaranaike International Airport','Colombo','Sri Lanka','LK',7.1808,79.8841,'Asia/Colombo',1,1],
        ['KTM','VNKT','Tribhuvan International Airport','Kathmandu','Nepal','NP',27.6966,85.3591,'Asia/Kathmandu',1,1],
        ['DAC','VGHS','Hazrat Shahjalal International Airport','Dhaka','Bangladesh','BD',23.8434,90.3978,'Asia/Dhaka',1,1],
        ['RGN','VYYY','Yangon International Airport','Yangon','Myanmar','MM',16.9073,96.1332,'Asia/Yangon',1,1],
        ['HAN','VVNB','Noi Bai International Airport','Hanoi','Vietnam','VN',21.2212,105.8072,'Asia/Ho_Chi_Minh',1,1],
        ['SGN','VVTS','Tan Son Nhat International Airport','Ho Chi Minh City','Vietnam','VN',10.8188,106.6520,'Asia/Ho_Chi_Minh',1,1],
        ['ALA','UAAA','Almaty International Airport','Almaty','Kazakhstan','KZ',43.3521,77.0408,'Asia/Almaty',1,1],
        ['TAS','UTTT','Tashkent International Airport','Tashkent','Uzbekistan','UZ',41.2574,69.2812,'Asia/Tashkent',1,1],
        ['TBS','UGTB','Tbilisi International Airport','Tbilisi','Georgia','GE',41.6692,44.9547,'Asia/Tbilisi',1,1],
        ['BAK','UBBB','Heydar Aliyev International Airport','Baku','Azerbaijan','AZ',40.4674,50.0467,'Asia/Baku',1,1],
        ['DMM','OEDF','King Fahd International Airport','Dammam','Saudi Arabia','SA',26.4712,49.7979,'Asia/Riyadh',1,1],
        ['MED','OEMA','Prince Mohammad bin Abdulaziz Airport','Medina','Saudi Arabia','SA',24.5534,39.7051,'Asia/Riyadh',1,1],
        ['SHJ','OMSJ','Sharjah International Airport','Sharjah','United Arab Emirates','AE',25.3286,55.5173,'Asia/Dubai',1,1],
        ['FJR','OMFJ','Fujairah International Airport','Fujairah','United Arab Emirates','AE',25.1122,56.3240,'Asia/Dubai',1,1],
        ['RYK','OPRK','Shaikh Zayed International Airport','Rahim Yar Khan','Pakistan','PK',28.3839,70.2796,'Asia/Karachi',1,1],
        ['PEW','OPPS','Bacha Khan International Airport','Peshawar','Pakistan','PK',33.9939,71.5146,'Asia/Karachi',1,1],
        ['SKT','OPST','Sialkot International Airport','Sialkot','Pakistan','PK',32.5356,74.3639,'Asia/Karachi',1,1],
        ['MUX','OPMT','Multan International Airport','Multan','Pakistan','PK',30.2032,71.4191,'Asia/Karachi',1,1],
        ['LYP','OPFA','Faisalabad International Airport','Faisalabad','Pakistan','PK',31.3650,72.9948,'Asia/Karachi',1,1],
        ['QSA','LELL','Sabadell Airport','Barcelona','Spain','ES',41.5208,2.1051,'Europe/Madrid',1,1],
        ['ATL','KATL','Hartsfield-Jackson Atlanta International Airport','Atlanta','United States','US',33.6407,-84.4277,'America/New_York',1,1],
        ['MIA','KMIA','Miami International Airport','Miami','United States','US',25.7959,-80.2870,'America/New_York',1,1],
        ['LAS','KLAS','Harry Reid International Airport','Las Vegas','United States','US',36.0840,-115.1537,'America/Los_Angeles',1,1],
        ['SEA','KSEA','Seattle-Tacoma International Airport','Seattle','United States','US',47.4502,-122.3088,'America/Los_Angeles',1,1],
        ['YUL','CYUL','Montreal-Pierre Elliott Trudeau International Airport','Montreal','Canada','CA',45.4678,-73.7419,'America/Toronto',1,1],
        ['MEX','MMMX','Mexico City International Airport','Mexico City','Mexico','MX',19.4363,-99.0721,'America/Mexico_City',1,1],
        ['GIG','SBGL','Rio de Janeiro/Galeao International Airport','Rio de Janeiro','Brazil','BR',-22.8090,-43.2507,'America/Sao_Paulo',1,1],
        ['EZE','SAEZ','Ministro Pistarini International Airport','Buenos Aires','Argentina','AR',-34.8222,-58.5358,'America/Argentina/Buenos_Aires',1,1],
        ['SCL','SCEL','Arturo Merino Benitez International Airport','Santiago','Chile','CL',-33.3930,-70.7858,'America/Santiago',1,1],
        ['LIM','SPJC','Jorge Chavez International Airport','Lima','Peru','PE',-12.0219,-77.1143,'America/Lima',1,1],
        ['BOG','SKBO','El Dorado International Airport','Bogota','Colombia','CO',4.7016,-74.1469,'America/Bogota',1,1],
        ['Moscow','UUEE','Sheremetyevo International Airport','Moscow','Russia','RU',55.9726,37.4146,'Europe/Moscow',1,1],
        ['SVO','UUDD','Domodedovo International Airport','Moscow','Russia','RU',55.4088,37.9063,'Europe/Moscow',1,1],
        ['LED','ULLI','Pulkovo Airport','Saint Petersburg','Russia','RU',59.8003,30.2625,'Europe/Moscow',1,1],
        ['ATH','LGAV','Athens International Airport','Athens','Greece','GR',37.9364,23.9445,'Europe/Athens',1,1],
        ['LIS','LPPT','Humberto Delgado Airport','Lisbon','Portugal','PT',38.7742,-9.1342,'Europe/Lisbon',1,1],
        ['DUB','EIDW','Dublin Airport','Dublin','Ireland','IE',53.4264,-6.2499,'Europe/Dublin',1,1],
        ['OSL','ENGM','Oslo Airport','Oslo','Norway','NO',60.1976,11.1004,'Europe/Oslo',1,1],
        ['ARN','ESSA','Stockholm Arlanda Airport','Stockholm','Sweden','SE',59.6518,17.9186,'Europe/Stockholm',1,1],
        ['CPH','EKCH','Copenhagen Airport','Copenhagen','Denmark','DK',55.6180,12.6561,'Europe/Copenhagen',1,1],
        ['HEL','EFHK','Helsinki Airport','Helsinki','Finland','FI',60.3172,24.9633,'Europe/Helsinki',1,1],
        ['PRG','LKPR','Vaclav Havel Airport Prague','Prague','Czech Republic','CZ',50.1008,14.2630,'Europe/Prague',1,1],
        ['WAW','EPWA','Warsaw Chopin Airport','Warsaw','Poland','PL',52.1657,20.9671,'Europe/Warsaw',1,1],
        ['BUD','LHBP','Budapest Ferenc Liszt International Airport','Budapest','Hungary','HU',47.4298,19.2611,'Europe/Budapest',1,1],
        ['BTS','LZIB','Bratislava Airport','Bratislava','Slovakia','SK',48.1702,17.2127,'Europe/Bratislava',1,1],
        ['OTP','LROP','Henri Coanda International Airport','Bucharest','Romania','RO',44.5711,26.0842,'Europe/Bucharest',1,1],
        ['SOF','LBSF','Sofia Airport','Sofia','Bulgaria','BG',42.6952,23.4061,'Europe/Sofia',1,1],
        ['ZAG','LDZA','Franjo Tudman Airport','Zagreb','Croatia','HR',45.7429,16.0688,'Europe/Zagreb',1,1],
        ['BEG','LYBE','Belgrade Nikola Tesla Airport','Belgrade','Serbia','RS',44.8184,20.3091,'Europe/Belgrade',1,1],
        ['TGD','LYPG','Podgorica Airport','Podgorica','Montenegro','ME',42.3594,19.2519,'Europe/Podgorica',1,1],
        ['SJJ','LQSA','Sarajevo International Airport','Sarajevo','Bosnia and Herzegovina','BA',43.8246,18.3315,'Europe/Sarajevo',1,1],
        ['SKP','LWSK','Skopje International Airport','Skopje','North Macedonia','MK',41.9616,21.6214,'Europe/Skopje',1,1],
        ['TIA','LATI','Tirana International Airport','Tirana','Albania','AL',41.4147,19.7206,'Europe/Tirane',1,1],
        ['KBP','UKBB','Boryspil International Airport','Kyiv','Ukraine','UA',50.3450,30.8947,'Europe/Kyiv',1,1],
        ['MSQ','UMMS','Minsk National Airport','Minsk','Belarus','BY',53.8825,28.0309,'Europe/Minsk',1,1],
        ['TLL','EETN','Lennart Meri Airport','Tallinn','Estonia','EE',59.4133,24.8328,'Europe/Tallinn',1,1],
        ['RIX','EVRA','Riga International Airport','Riga','Latvia','LV',56.9236,23.9711,'Europe/Riga',1,1],
        ['VNO','EYVI','Vilnius Airport','Vilnius','Lithuania','LT',54.6347,25.2858,'Europe/Vilnius',1,1],
        ['KIX','RJBB','Kansai International Airport','Osaka','Japan','JP',34.4273,135.2440,'Asia/Tokyo',1,1],
        ['CTS','RJCC','New Chitose Airport','Sapporo','Japan','JP',42.7752,141.6923,'Asia/Tokyo',1,1],
        ['FUK','RJFF','Fukuoka Airport','Fukuoka','Japan','JP',33.5859,130.4507,'Asia/Tokyo',1,1],
        ['HKT','VTSP','Phuket International Airport','Phuket','Thailand','TH',8.1132,98.3169,'Asia/Bangkok',1,1],
        ['CNX','VTCC','Chiang Mai International Airport','Chiang Mai','Thailand','TH',18.7668,98.9627,'Asia/Bangkok',1,1],
        ['USM','VTSM','Samui Airport','Koh Samui','Thailand','TH',9.5470,100.0617,'Asia/Bangkok',1,1],
        ['REP','VDSR','Siem Reap International Airport','Siem Reap','Cambodia','KH',13.4105,103.8130,'Asia/Phnom_Penh',1,1],
        ['VTE','VLVT','Wattay International Airport','Vientiane','Laos','LA',17.9883,102.5633,'Asia/Vientiane',1,1],
        ['PBH','VQPR','Paro International Airport','Paro','Bhutan','BT',27.4032,89.4246,'Asia/Thimphu',1,1],
        ['TRV','VOTV','Trivandrum International Airport','Thiruvananthapuram','India','IN',8.4821,76.9201,'Asia/Kolkata',1,1],
        ['COK','VOCI','Cochin International Airport','Kochi','India','IN',10.1520,76.4019,'Asia/Kolkata',1,1],
        ['GOI','VOGO','Goa International Airport','Goa','India','IN',15.3808,73.8314,'Asia/Kolkata',1,1],
        ['HYD','VOHS','Rajiv Gandhi International Airport','Hyderabad','India','IN',17.2403,78.4294,'Asia/Kolkata',1,1],
        ['CCU','VECC','Netaji Subhas Chandra Bose International Airport','Kolkata','India','IN',22.6547,88.4467,'Asia/Kolkata',1,1],
        ['AMD','VAAH','Sardar Vallabhbhai Patel International Airport','Ahmedabad','India','IN',23.0738,72.6347,'Asia/Kolkata',1,1],
        ['PUNE','VAPO','Pune Airport','Pune','India','IN',18.5823,73.9197,'Asia/Kolkata',1,1],
        ['COK','VOCI','Cochin International Airport','Kochi','India','IN',10.1520,76.4019,'Asia/Kolkata',1,1],
        ['XMN','ZSAM','Xiamen Gaoqi International Airport','Xiamen','China','CN',24.5440,118.1277,'Asia/Shanghai',1,1],
        ['CAN','ZGGG','Guangzhou Baiyun International Airport','Guangzhou','China','CN',23.3959,113.2971,'Asia/Shanghai',1,1],
        ['SZX','ZGSZ','Shenzhen Baoan International Airport','Shenzhen','China','CN',22.6393,113.8107,'Asia/Shanghai',1,1],
        ['CTU','ZUUU','Chengdu Shuangliu International Airport','Chengdu','China','CN',30.5785,103.9471,'Asia/Shanghai',1,1],
        ['XIY','ZLXY','Xian Xianyang International Airport','Xian','China','CN',34.4471,108.7516,'Asia/Shanghai',1,1],
        ['KMG','ZPPP','Kunming Changshui International Airport','Kunming','China','CN',25.1019,102.9292,'Asia/Shanghai',1,1],
        ['HGH','ZSHC','Hangzhou Xiaoshan International Airport','Hangzhou','China','CN',30.2295,120.4344,'Asia/Shanghai',1,1],
        ['NKG','ZSNJ','Nanjing Lukou International Airport','Nanjing','China','CN',31.7420,118.8621,'Asia/Shanghai',1,1],
        ['TAO','ZSQD','Qingdao Jiaodong International Airport','Qingdao','China','CN',36.3619,120.0883,'Asia/Shanghai',1,1],
        ['DLC','ZYTL','Dalian Zhoushuizi International Airport','Dalian','China','CN',38.9657,121.5386,'Asia/Shanghai',1,1],
        ['MFM','VMMC','Macau International Airport','Macau','Macau','MO',22.1496,113.5913,'Asia/Macau',1,1],
        ['TPE','RCTP','Taiwan Taoyuan International Airport','Taipei','Taiwan','TW',25.0777,121.2328,'Asia/Taipei',1,1],
        ['AKL','NZAA','Auckland Airport','Auckland','New Zealand','NZ',-37.0082,174.7917,'Pacific/Auckland',1,1],
        ['CHC','NZCH','Christchurch Airport','Christchurch','New Zealand','NZ',-43.4894,172.5322,'Pacific/Auckland',1,1],
        ['PPT','NTAA','Faa a International Airport','Papeete','French Polynesia','PF',-17.5567,-149.6114,'Pacific/Tahiti',1,1],
        ['NAN','NFFN','Nadi International Airport','Nadi','Fiji','FJ',-17.7554,177.4434,'Pacific/Fiji',1,1],
        ['APW','NSFA','Faleolo International Airport','Apia','Samoa','WS',-13.8300,-172.0078,'Pacific/Apia',1,1],
        ['POM','AYPY','Port Moresby Jacksons International Airport','Port Moresby','Papua New Guinea','PG',-9.4434,147.2201,'Pacific/Port_Moresby',1,1],
        ['HNL','PHNL','Daniel K Inouye International Airport','Honolulu','United States','US',21.3245,-157.9251,'Pacific/Honolulu',1,1],
        ['OGG','PHOG','Kahului Airport','Maui','United States','US',20.8986,-156.4305,'Pacific/Honolulu',1,1],
        ['CPT','FACT','Cape Town International Airport','Cape Town','South Africa','ZA',-33.9649,18.6017,'Africa/Johannesburg',1,1],
        ['DUR','FALE','King Shaka International Airport','Durban','South Africa','ZA',-29.6144,31.1197,'Africa/Johannesburg',1,1],
        ['Cairo','HEBA','Borg El Arab Airport','Alexandria','Egypt','EG',30.9177,29.6964,'Africa/Cairo',1,1],
        ['HRG','HEGN','Hurghada International Airport','Hurghada','Egypt','EG',27.1783,33.7994,'Africa/Cairo',1,1],
        ['SSH','HESH','Sharm El Sheikh International Airport','Sharm El Sheikh','Egypt','EG',27.9773,34.3950,'Africa/Cairo',1,1],
        ['Luxor','HELX','Luxor International Airport','Luxor','Egypt','EG',25.6710,32.7066,'Africa/Cairo',1,1],
        ['ADD','HAAB','Addis Ababa Bole International Airport','Addis Ababa','Ethiopia','ET',8.9779,38.7993,'Africa/Addis_Ababa',1,1],
        ['NBO','HKJK','Jomo Kenyatta International Airport','Nairobi','Kenya','KE',-1.3192,36.9278,'Africa/Nairobi',1,1],
        ['DAR','HTDA','Julius Nyerere International Airport','Dar es Salaam','Tanzania','TZ',-6.8781,39.2026,'Africa/Dar_es_Salaam',1,1],
        ['KGL','HRYR','Kigali International Airport','Kigali','Rwanda','RW',-1.9686,30.1395,'Africa/Kigali',1,1],
        ['EBB','HUEN','Entebbe International Airport','Entebbe','Uganda','UG',0.0424,32.4435,'Africa/Kampala',1,1],
        ['LUN','FLLS','Kenneth Kaunda International Airport','Lusaka','Zambia','ZM',-15.3308,28.4520,'Africa/Lusaka',1,1],
        ['LAD','FNLU','Quatro de Fevereiro Airport','Luanda','Angola','AO',-8.8584,13.2312,'Africa/Luanda',1,1],
        ['ACC','DGAA','Kotoka International Airport','Accra','Ghana','GH',5.6052,-0.1668,'Africa/Accra',1,1],
        ['DKR','GOOY','Blaise Diagne International Airport','Dakar','Senegal','SN',14.6711,-17.0669,'Africa/Dakar',1,1],
        ['CMN','GMMN','Mohammed V International Airport','Casablanca','Morocco','MA',33.3675,-7.5899,'Africa/Casablanca',1,1],
        ['TUN','DTTA','Tunis-Carthage International Airport','Tunis','Tunisia','TN',36.8510,10.2272,'Africa/Tunis',1,1],
        ['ALG','DAAG','Houari Boumediene Airport','Algiers','Algeria','DZ',36.6910,3.2154,'Africa/Algiers',1,1],
        ['TNR','FMMI','Ivato International Airport','Antananarivo','Madagascar','MG',-18.7969,47.4788,'Indian/Antananarivo',1,1],
        ['MRU','FIMP','Sir Seewoosagur Ramgoolam International Airport','Mauritius','Mauritius','MU',-20.4302,57.6836,'Indian/Mauritius',1,1],
        ['SEZ','FSIA','Seychelles International Airport','Mahe','Seychelles','SC',-4.6744,55.5218,'Indian/Mahe',1,1],
        ['WDH','FYWH','Hosea Kutako International Airport','Windhoek','Namibia','NA',-22.4869,17.4625,'Africa/Windhoek',1,1],
        ['GBE','FBSK','Sir Seretse Khama International Airport','Gaborone','Botswana','BW',-24.5553,25.9182,'Africa/Gaborone',1,1],
        ['MPM','FQMA','Maputo International Airport','Maputo','Mozambique','MZ',-25.9208,32.5726,'Africa/Maputo',1,1],
        ['FIH','FZAA','Ndjili International Airport','Kinshasa','DR Congo','CD',-4.3857,15.4446,'Africa/Kinshasa',1,1],
        ['BKO','GABS','Modibo Keita International Airport','Bamako','Mali','ML',12.5335,-7.9499,'Africa/Bamako',1,1],
        ['OUA','DFFD','Thomas Sankara International Airport','Ouagadougou','Burkina Faso','BF',12.3532,-1.5124,'Africa/Ouagadougou',1,1],
        ['ABJ','DIAP','Felix Houphouet-Boigny International Airport','Abidjan','Ivory Coast','CI',5.2614,-3.9263,'Africa/Abidjan',1,1],
        ['COO','DBBB','Cadjehoun Airport','Cotonou','Benin','BJ',6.3572,2.3844,'Africa/Porto-Novo',1,1],
        ['CKY','GUCY','Ahmed Sekou Toure International Airport','Conakry','Guinea','GN',9.5769,-13.6120,'Africa/Conakry',1,1],
        ['MSU','FXMM','Moshoeshoe I International Airport','Maseru','Lesotho','LS',-29.4623,27.5525,'Africa/Maseru',1,1],
        ['MTS','FDMS','Matsapha Airport','Manzini','Eswatini','SZ',-26.5290,31.3075,'Africa/Mbabane',1,1],
        ['ZNZ','HTZA','Abeid Amani Karume International Airport','Zanzibar','Tanzania','TZ',-6.2220,39.2249,'Africa/Dar_es_Salaam',1,1],
        ['HGA','HCMH','Hargeisa Airport','Hargeisa','Somaliland','SO',9.5182,44.0888,'Africa/Mogadishu',1,1],
        ['BWN','WBSB','Brunei International Airport','Bandar Seri Begawan','Brunei','BN',4.9442,114.9284,'Asia/Brunei',1,1],
        ['MDV','VRMV','Velana International Airport','Male','Maldives','MV',4.1918,73.5291,'Indian/Maldives',1,1],
        ['KTM','VNKT','Tribhuvan International Airport','Kathmandu','Nepal','NP',27.6966,85.3591,'Asia/Kathmandu',1,1],
        ['PBH','VQPR','Paro International Airport','Paro','Bhutan','BT',27.4032,89.4246,'Asia/Thimphu',1,1],
        ['CCU','VECC','Netaji Subhas Chandra Bose International Airport','Kolkata','India','IN',22.6547,88.4467,'Asia/Kolkata',1,1],
        ['SXR','VISR','Sheikh ul-Alam International Airport','Srinagar','India','IN',33.9867,74.7739,'Asia/Kolkata',1,1],
        ['IXC','VICG','Chandigarh Airport','Chandigarh','India','IN',30.6735,76.7885,'Asia/Kolkata',1,1],
        ['JAI','VIJP','Jaipur International Airport','Jaipur','India','IN',26.8242,75.8122,'Asia/Kolkata',1,1],
        ['IXE','VOML','Mangalore International Airport','Mangalore','India','IN',12.9613,74.8901,'Asia/Kolkata',1,1],
        ['TRZ','VOTR','Tiruchirappalli International Airport','Tiruchirappalli','India','IN',10.7654,78.7097,'Asia/Kolkata',1,1],
        ['IXM','VOMD','Madurai Airport','Madurai','India','IN',9.8345,78.0934,'Asia/Kolkata',1,1],
        ['VGA','VOBZ','Vijayawada International Airport','Vijayawada','India','IN',16.5304,80.7968,'Asia/Kolkata',1,1],
        ['IXR','VERC','Birsa Munda Airport','Ranchi','India','IN',23.3143,85.3217,'Asia/Kolkata',1,1],
        ['BBI','VEBS','Biju Patnaik International Airport','Bhubaneswar','India','IN',20.2444,85.8178,'Asia/Kolkata',1,1],
        ['GAU','VEGT','Lokpriya Gopinath Bordoloi International Airport','Guwahati','India','IN',26.1061,91.5859,'Asia/Kolkata',1,1],
        ['IMF','VEIM','Imphal International Airport','Imphal','India','IN',24.7600,93.8967,'Asia/Kolkata',1,1],
        ['AJL','VEAZ','Lengpui Airport','Aizawl','India','IN',23.7466,92.8028,'Asia/Kolkata',1,1],
        ['SHL','VEBI','Shillong Airport','Shillong','India','IN',25.7036,91.9787,'Asia/Kolkata',1,1],
        ['RPR','VARP','Swami Vivekananda Airport','Raipur','India','IN',21.1804,81.7384,'Asia/Kolkata',1,1],
        ['VTZ','VEVZ','Visakhapatnam Airport','Visakhapatnam','India','IN',17.7214,83.2245,'Asia/Kolkata',1,1],
        ['STV','VASU','Surat Airport','Surat','India','IN',21.1141,72.7418,'Asia/Kolkata',1,1],
        ['IDR','VAID','Devi Ahilya Bai Holkar Airport','Indore','India','IN',22.7218,75.8011,'Asia/Kolkata',1,1],
        ['NAG','VANP','Dr Babasaheb Ambedkar International Airport','Nagpur','India','IN',21.0922,79.0472,'Asia/Kolkata',1,1],
        ['LKO','VILK','Chaudhary Charan Singh International Airport','Lucknow','India','IN',26.7606,80.8894,'Asia/Kolkata',1,1],
        ['CJB','VOCB','Coimbatore International Airport','Coimbatore','India','IN',11.0304,77.0434,'Asia/Kolkata',1,1],
        ['TIR','VOTP','Tirupati Airport','Tirupati','India','IN',13.6325,79.5432,'Asia/Kolkata',1,1],
        ['IXZ','VOPB','Veer Savarkar International Airport','Port Blair','India','IN',11.6415,92.7297,'Asia/Kolkata',1,1],
        ['DIB','VEMN','Dibrugarh Airport','Dibrugarh','India','IN',27.4839,95.0169,'Asia/Kolkata',1,1],
        ['KQH','VIKG','Kishangarh Airport','Kishangarh','India','IN',26.5871,74.8139,'Asia/Kolkata',1,1],
        ['UDR','VAUD','Maharana Pratap Airport','Udaipur','India','IN',24.6177,73.8961,'Asia/Kolkata',1,1],
        ['BDQ','VABO','Vadodara Airport','Vadodara','India','IN',22.3362,73.2263,'Asia/Kolkata',1,1],
        ['BHO','VABP','Raja Bhoj Airport','Bhopal','India','IN',23.2875,77.3374,'Asia/Kolkata',1,1],
        ['IXL','VILH','Kushok Bakula Rimpochee Airport','Leh','India','IN',34.1357,77.5465,'Asia/Kolkata',1,1],
        ['PAT','VEPT','Jay Prakash Narayan Airport','Patna','India','IN',25.5913,85.0880,'Asia/Kolkata',1,1],
        ['GOP','VEGK','Gorakhpur Airport','Gorakhpur','India','IN',26.7397,83.4497,'Asia/Kolkata',1,1],
        ['JRH','VEJT','Jorhat Airport','Jorhat','India','IN',26.7285,94.1756,'Asia/Kolkata',1,1],
        ['TEZ','VETZ','Tezpur Airport','Tezpur','India','IN',26.7091,92.7847,'Asia/Kolkata',1,1],
        ['IXS','VEKU','Silchar Airport','Silchar','India','IN',24.9129,92.9787,'Asia/Kolkata',1,1],
        ['IXB','VEBD','Bagdogra Airport','Siliguri','India','IN',26.6812,88.3286,'Asia/Kolkata',1,1],
        ['RDP','VEDG','Kazi Nazrul Islam Airport','Durgapur','India','IN',23.6224,87.2425,'Asia/Kolkata',1,1],
        ['JGB','VEJR','Jagdalpur Airport','Jagdalpur','India','IN',19.0743,82.0368,'Asia/Kolkata',1,1],
        ['DHM','VIGG','Gaggal Airport','Kangra','India','IN',32.1651,76.2634,'Asia/Kolkata',1,1],
        ['SLV','VISM','Shimla Airport','Shimla','India','IN',31.0818,77.0680,'Asia/Kolkata',1,1],
        ['KUU','VIBR','Kullu-Manali Airport','Kullu','India','IN',31.8767,77.1544,'Asia/Kolkata',1,1],
        ['LUH','VILD','Ludhiana Airport','Ludhiana','India','IN',30.8547,75.9526,'Asia/Kolkata',1,1],
        ['IXC','VICG','Chandigarh Airport','Chandigarh','India','IN',30.6735,76.7885,'Asia/Kolkata',1,1],
        ['BHU','VABV','Bhavnagar Airport','Bhavnagar','India','IN',21.7522,72.1852,'Asia/Kolkata',1,1],
        ['RAJ','VARK','Rajkot Airport','Rajkot','India','IN',22.3092,70.7795,'Asia/Kolkata',1,1],
        ['IXU','VAAU','Aurangabad Airport','Aurangabad','India','IN',19.8627,75.3981,'Asia/Kolkata',1,1],
        ['NDC','VAND','Nanded Airport','Nanded','India','IN',19.1833,77.3182,'Asia/Kolkata',1,1],
        ['JLR','VAJB','Jabalpur Airport','Jabalpur','India','IN',23.1778,80.0520,'Asia/Kolkata',1,1],
        ['REW','VBRD','Rewa Airport','Rewa','India','IN',24.7615,81.2119,'Asia/Kolkata',1,1],
        ['TNI','VATK','Satna Airport','Satna','India','IN',24.5623,80.8349,'Asia/Kolkata',1,1],
        ['MYQ','VOMY','Mysore Airport','Mysore','India','IN',12.3072,76.6497,'Asia/Kolkata',1,1],
        ['HBX','VAHB','Hubli Airport','Hubli','India','IN',15.3617,75.0849,'Asia/Kolkata',1,1],
        ['VDY','VOJV','Vidyanagar Airport','Toranagallu','India','IN',15.1534,76.6320,'Asia/Kolkata',1,1],
        ['SAG','VASL','Shirdi Airport','Shirdi','India','IN',19.6885,74.3775,'Asia/Kolkata',1,1],
        ['JRG','VEJH','Jharsuguda Airport','Jharsuguda','India','IN',21.9135,84.0502,'Asia/Kolkata',1,1],
        ['PYG','VEPY','Pakyong Airport','Gangtok','India','IN',27.2264,88.5857,'Asia/Kolkata',1,1],
        ['LUH','VILD','Ludhiana Airport','Ludhiana','India','IN',30.8547,75.9526,'Asia/Kolkata',1,1],
        ['AIP','VIAX','Adampur Airport','Adampur','India','IN',31.4338,75.7588,'Asia/Kolkata',1,1],
        ['BUP','VIBT','Bathinda Airport','Bathinda','India','IN',30.2701,74.7558,'Asia/Kolkata',1,1],
        ['ATQ','VIAR','Sri Guru Ram Dass Jee International Airport','Amritsar','India','IN',31.7096,74.7973,'Asia/Kolkata',1,1],
        ['IXP','VIPK','Pathankot Airport','Pathankot','India','IN',32.2338,75.6356,'Asia/Kolkata',1,1],
        ['KUU','VIBR','Bhuntar Airport','Kullu','India','IN',31.8767,77.1544,'Asia/Kolkata',1,1],
        ['SLV','VISM','Shimla Airport','Shimla','India','IN',31.0818,77.0680,'Asia/Kolkata',1,1],
        ['DED','VIDN','Dehradun Airport','Dehradun','India','IN',30.1897,78.1803,'Asia/Kolkata',1,1],
        ['PGH','VIPT','Pantnagar Airport','Pantnagar','India','IN',29.0332,79.4737,'Asia/Kolkata',1,1],
        ['AGR','VIAG','Agra Airport','Agra','India','IN',27.1558,77.9609,'Asia/Kolkata',1,1],
        ['GWL','VIGR','Gwalior Airport','Gwalior','India','IN',26.2933,78.2276,'Asia/Kolkata',1,1],
        ['JHS','VIJN','Jhansi Airport','Jhansi','India','IN',25.4908,78.5588,'Asia/Kolkata',1,1],
        ['TCR','VOTK','Tuticorin Airport','Tuticorin','India','IN',8.7242,78.0258,'Asia/Kolkata',1,1],
        ['SXR','VISR','Sheikh ul-Alam International Airport','Srinagar','India','IN',33.9867,74.7739,'Asia/Kolkata',1,1],
        ['BHG','VEBG','Baghdogra Airport','Cooch Behar','India','IN',26.3306,89.4672,'Asia/Kolkata',1,1],
        ['RDP','VEDG','Kazi Nazrul Islam Airport','Durgapur','India','IN',23.6224,87.2425,'Asia/Kolkata',1,1],
        ['GAY','VEGY','Gaya Airport','Gaya','India','IN',24.7443,84.9512,'Asia/Kolkata',1,1],
        ['IXW','VEJS','Sonari Airport','Jamshedpur','India','IN',22.8132,86.1688,'Asia/Kolkata',1,1],
        ['RRK','VERK','Rourkela Airport','Rourkela','India','IN',22.2566,84.8145,'Asia/Kolkata',1,1],
        ['JRG','VEJH','Jharsuguda Airport','Jharsuguda','India','IN',21.9135,84.0502,'Asia/Kolkata',1,1],
        ['PYG','VEPY','Pakyong Airport','Gangtok','India','IN',27.2264,88.5857,'Asia/Kolkata',1,1],
        ['CQH','VA1W','Kochi Airport','Kochi','India','IN',10.1520,76.4019,'Asia/Kolkata',1,1],
        ['COK','VOCI','Cochin International Airport','Kochi','India','IN',10.1520,76.4019,'Asia/Kolkata',1,1],
        ['QLA','EGHL','Lasham Airfield','Lasham','United Kingdom','GB',51.1873,-1.0335,'Europe/London',1,1],
        ['ACI','EGJA','Alderney Airport','Alderney','United Kingdom','GB',49.7061,-2.2147,'Europe/Guernsey',1,1],
        ['GCI','EGJB','Guernsey Airport','Guernsey','United Kingdom','GB',49.4349,-2.6020,'Europe/Guernsey',1,1],
        ['JER','EGJJ','Jersey Airport','Jersey','United Kingdom','GB',49.2079,-2.1955,'Europe/Jersey',1,1],
        ['SOU','EGHI','Southampton Airport','Southampton','United Kingdom','GB',50.9503,-1.3568,'Europe/London',1,1],
        ['BOH','EGHH','Bournemouth Airport','Bournemouth','United Kingdom','GB',50.7800,-1.8425,'Europe/London',1,1],
        ['BRS','EGGD','Bristol Airport','Bristol','United Kingdom','GB',51.3827,-2.7191,'Europe/London',1,1],
        ['CWL','EGFF','Cardiff Airport','Cardiff','United Kingdom','GB',51.3967,-3.3433,'Europe/London',1,1],
        ['DSA','EGCN','Doncaster Sheffield Airport','Doncaster','United Kingdom','GB',53.4806,-1.0106,'Europe/London',1,1],
        ['EMA','EGNX','East Midlands Airport','East Midlands','United Kingdom','GB',52.8311,-1.3281,'Europe/London',1,1],
        ['EXT','EGTE','Exeter Airport','Exeter','United Kingdom','GB',50.7344,-3.4139,'Europe/London',1,1],
        ['GLA','EGPF','Glasgow Airport','Glasgow','United Kingdom','GB',55.8719,-4.4331,'Europe/London',1,1],
        ['INV','EGPE','Inverness Airport','Inverness','United Kingdom','GB',57.5425,-4.0475,'Europe/London',1,1],
        ['LBA','EGNM','Leeds Bradford Airport','Leeds','United Kingdom','GB',53.8659,-1.6606,'Europe/London',1,1],
        ['LPL','EGGP','Liverpool John Lennon Airport','Liverpool','United Kingdom','GB',53.3336,-2.8497,'Europe/London',1,1],
        ['LTN','EGGW','London Luton Airport','London','United Kingdom','GB',51.8747,-0.3683,'Europe/London',1,1],
        ['MAN','EGCC','Manchester Airport','Manchester','United Kingdom','GB',53.3537,-2.2749,'Europe/London',1,1],
        ['NCL','EGNT','Newcastle Airport','Newcastle','United Kingdom','GB',55.0375,-1.6917,'Europe/London',1,1],
        ['NWI','EGSH','Norwich Airport','Norwich','United Kingdom','GB',52.6758,1.2828,'Europe/London',1,1],
        ['PLH','EGHD','Plymouth City Airport','Plymouth','United Kingdom','GB',50.4228,-4.1058,'Europe/London',1,1],
        ['ABZ','EGPD','Aberdeen Airport','Aberdeen','United Kingdom','GB',57.2019,-2.1978,'Europe/London',1,1],
        ['BHD','EGAC','George Best Belfast City Airport','Belfast','United Kingdom','GB',54.6181,-5.8725,'Europe/London',1,1],
        ['BFS','EGAA','Belfast International Airport','Belfast','United Kingdom','GB',54.6575,-6.2158,'Europe/London',1,1],
        ['EDI','EGPH','Edinburgh Airport','Edinburgh','United Kingdom','GB',55.9500,-3.3725,'Europe/London',1,1],
        ['STN','EGSS','London Stansted Airport','London','United Kingdom','GB',51.8850,0.2350,'Europe/London',1,1],
        ['LGW','EGKK','London Gatwick Airport','London','United Kingdom','GB',51.1481,-0.1903,'Europe/London',1,1],
        ['ORY','LFPO','Paris Orly Airport','Paris','France','FR',48.7233,2.3794,'Europe/Paris',1,1],
        ['NCE','LFMN','Nice Cote d Azur Airport','Nice','France','FR',43.6584,7.2158,'Europe/Paris',1,1],
        ['LYS','LFLL','Lyon-Saint-Exupery Airport','Lyon','France','FR',45.7256,5.0811,'Europe/Paris',1,1],
        ['MRS','LFML','Marseille Provence Airport','Marseille','France','FR',43.4367,5.2150,'Europe/Paris',1,1],
        ['TLS','LFBO','Toulouse-Blagnac Airport','Toulouse','France','FR',43.6291,1.3638,'Europe/Paris',1,1],
        ['BSL','LFSB','EuroAirport Basel Mulhouse Freiburg','Basel','France','FR',47.5896,7.5299,'Europe/Paris',1,1],
        ['BOD','LFBD','Bordeaux-Merignac Airport','Bordeaux','France','FR',44.8283,-0.7156,'Europe/Paris',1,1],
        ['NTE','LFRS','Nantes Atlantique Airport','Nantes','France','FR',47.1532,-1.6107,'Europe/Paris',1,1],
        ['STR','EDDS','Stuttgart Airport','Stuttgart','Germany','DE',48.6899,9.2219,'Europe/Berlin',1,1],
        ['HAM','EDDH','Hamburg Airport','Hamburg','Germany','DE',53.6304,9.9882,'Europe/Berlin',1,1],
        ['TXL','EDDT','Berlin Tegel Airport','Berlin','Germany','DE',52.5597,13.2877,'Europe/Berlin',1,1],
        ['BER','EDDB','Berlin Brandenburg Airport','Berlin','Germany','DE',52.3667,13.5033,'Europe/Berlin',1,1],
        ['DUS','EDDL','Dusseldorf Airport','Dusseldorf','Germany','DE',51.2895,6.7668,'Europe/Berlin',1,1],
        ['CGN','EDDK','Cologne Bonn Airport','Cologne','Germany','DE',50.8659,7.1427,'Europe/Berlin',1,1],
        ['LEJ','EDDP','Leipzig/Halle Airport','Leipzig','Germany','DE',51.4239,12.2364,'Europe/Berlin',1,1],
        ['NUE','EDDN','Nuremberg Airport','Nuremberg','Germany','DE',49.4987,11.0781,'Europe/Berlin',1,1],
        ['HAJ','EDDV','Hannover Airport','Hannover','Germany','DE',52.4611,9.6856,'Europe/Berlin',1,1],
        ['BRE','EDDW','Bremen Airport','Bremen','Germany','DE',53.0475,8.7867,'Europe/Berlin',1,1],
        ['DRS','EDDC','Dresden Airport','Dresden','Germany','DE',51.1328,13.7672,'Europe/Berlin',1,1],
        ['BLQ','LIPE','Bologna Guglielmo Marconi Airport','Bologna','Italy','IT',44.5354,11.2887,'Europe/Rome',1,1],
        ['MXP','LIMC','Milan Malpensa Airport','Milan','Italy','IT',45.6301,8.7231,'Europe/Rome',1,1],
        ['VCE','LIPZ','Venice Marco Polo Airport','Venice','Italy','IT',45.5053,12.3519,'Europe/Rome',1,1],
        ['NAP','LIRN','Naples International Airport','Naples','Italy','IT',40.8860,14.2908,'Europe/Rome',1,1],
        ['CTA','LICC','Catania Fontanarossa Airport','Catania','Italy','IT',37.4668,15.0664,'Europe/Rome',1,1],
        ['PMO','LICJ','Falcone Borsellino Airport','Palermo','Italy','IT',38.1819,13.0994,'Europe/Rome',1,1],
        ['CAG','LIEE','Cagliari Elmas Airport','Cagliari','Italy','IT',39.2515,9.0543,'Europe/Rome',1,1],
        ['FLR','LIRQ','Florence Airport','Florence','Italy','IT',43.8100,11.2051,'Europe/Rome',1,1],
        ['TRN','LIMF','Turin Airport','Turin','Italy','IT',45.2008,7.6496,'Europe/Rome',1,1],
        ['VIE','LOWW','Vienna International Airport','Vienna','Austria','AT',48.1103,16.5697,'Europe/Vienna',1,1],
        ['GVA','LSGG','Geneva Airport','Geneva','Switzerland','CH',46.2381,6.1089,'Europe/Zurich',1,1],
        ['BSL','LFSB','EuroAirport Basel','Basel','Switzerland','CH',47.5896,7.5299,'Europe/Zurich',1,1],
        ['LUG','LSZA','Lugano Airport','Lugano','Switzerland','CH',46.0043,8.9106,'Europe/Zurich',1,1],
        ['BRU','EBBR','Brussels Airport','Brussels','Belgium','BE',50.9014,4.4844,'Europe/Brussels',1,1],
        ['CRL','EBCI','Brussels South Charleroi Airport','Charleroi','Belgium','BE',50.4592,4.4538,'Europe/Brussels',1,1],
        ['LUX','ELLX','Luxembourg Airport','Luxembourg','Luxembourg','LU',49.6264,6.2115,'Europe/Luxembourg',1,1],
        ['AMS','EHAM','Amsterdam Airport Schiphol','Amsterdam','Netherlands','NL',52.3105,4.7683,'Europe/Amsterdam',1,1],
        ['RTM','EHRD','Rotterdam The Hague Airport','Rotterdam','Netherlands','NL',51.9561,4.4372,'Europe/Amsterdam',1,1],
        ['EIN','EHEH','Eindhoven Airport','Eindhoven','Netherlands','NL',51.4501,5.3745,'Europe/Amsterdam',1,1],
        ['OSL','ENGM','Oslo Airport','Oslo','Norway','NO',60.1976,11.1004,'Europe/Oslo',1,1],
        ['BGO','ENBR','Bergen Airport','Bergen','Norway','NO',60.2934,5.2181,'Europe/Oslo',1,1],
        ['TRD','ENVA','Trondheim Airport','Trondheim','Norway','NO',63.4576,10.9240,'Europe/Oslo',1,1],
        ['SVG','ENZV','Stavanger Airport','Stavanger','Norway','NO',58.8768,5.6378,'Europe/Oslo',1,1],
        ['ARN','ESSA','Stockholm Arlanda Airport','Stockholm','Sweden','SE',59.6518,17.9186,'Europe/Stockholm',1,1],
        ['GOT','ESGG','Gothenburg Landvetter Airport','Gothenburg','Sweden','SE',57.6598,12.2791,'Europe/Stockholm',1,1],
        ['CPH','EKCH','Copenhagen Airport','Copenhagen','Denmark','DK',55.6180,12.6561,'Europe/Copenhagen',1,1],
        ['BLL','EKBI','Billund Airport','Billund','Denmark','DK',55.7403,9.1518,'Europe/Copenhagen',1,1],
        ['HEL','EFHK','Helsinki Airport','Helsinki','Finland','FI',60.3172,24.9633,'Europe/Helsinki',1,1],
        ['RAO','LICJ','Falcone Borsellino Airport','Palermo','Italy','IT',38.1819,13.0994,'Europe/Rome',1,1],
        ['PRG','LKPR','Vaclav Havel Airport Prague','Prague','Czech Republic','CZ',50.1008,14.2630,'Europe/Prague',1,1],
        ['WAW','EPWA','Warsaw Chopin Airport','Warsaw','Poland','PL',52.1657,20.9671,'Europe/Warsaw',1,1],
        ['KRK','EPKK','John Paul II International Airport Krakow-Balice','Krakow','Poland','PL',50.0777,19.7848,'Europe/Warsaw',1,1],
        ['BUD','LHBP','Budapest Ferenc Liszt International Airport','Budapest','Hungary','HU',47.4298,19.2611,'Europe/Budapest',1,1],
        ['OTP','LROP','Henri Coanda International Airport','Bucharest','Romania','RO',44.5711,26.0842,'Europe/Bucharest',1,1],
        ['SOF','LBSF','Sofia Airport','Sofia','Bulgaria','BG',42.6952,23.4061,'Europe/Sofia',1,1],
        ['ZAG','LDZA','Franjo Tudman Airport','Zagreb','Croatia','HR',45.7429,16.0688,'Europe/Zagreb',1,1],
        ['SPU','LDSP','Split Airport','Split','Croatia','HR',43.5389,16.2980,'Europe/Zagreb',1,1],
        ['DBV','LDDU','Dubrovnik Airport','Dubrovnik','Croatia','HR',42.5614,18.2683,'Europe/Zagreb',1,1],
        ['BEG','LYBE','Belgrade Nikola Tesla Airport','Belgrade','Serbia','RS',44.8184,20.3091,'Europe/Belgrade',1,1],
        ['TGD','LYPG','Podgorica Airport','Podgorica','Montenegro','ME',42.3594,19.2519,'Europe/Podgorica',1,1],
        ['SJJ','LQSA','Sarajevo International Airport','Sarajevo','Bosnia and Herzegovina','BA',43.8246,18.3315,'Europe/Sarajevo',1,1],
        ['SKP','LWSK','Skopje International Airport','Skopje','North Macedonia','MK',41.9616,21.6214,'Europe/Skopje',1,1],
        ['TIA','LATI','Tirana International Airport','Tirana','Albania','AL',41.4147,19.7206,'Europe/Tirane',1,1],
        ['TBS','UGTB','Tbilisi International Airport','Tbilisi','Georgia','GE',41.6692,44.9547,'Asia/Tbilisi',1,1],
        ['EVN','UDYZ','Zvartnots International Airport','Yerevan','Armenia','AM',40.1473,44.3959,'Asia/Yerevan',1,1],
        ['GYD','UBBB','Heydar Aliyev International Airport','Baku','Azerbaijan','AZ',40.4674,50.0467,'Asia/Baku',1,1],
        ['KBP','UKBB','Boryspil International Airport','Kyiv','Ukraine','UA',50.3450,30.8947,'Europe/Kyiv',1,1],
        ['MSQ','UMMS','Minsk National Airport','Minsk','Belarus','BY',53.8825,28.0309,'Europe/Minsk',1,1],
        ['TLL','EETN','Lennart Meri Airport','Tallinn','Estonia','EE',59.4133,24.8328,'Europe/Tallinn',1,1],
        ['RIX','EVRA','Riga International Airport','Riga','Latvia','LV',56.9236,23.9711,'Europe/Riga',1,1],
        ['VNO','EYVI','Vilnius Airport','Vilnius','Lithuania','LT',54.6347,25.2858,'Europe/Vilnius',1,1],
        ['ATH','LGAV','Athens International Airport','Athens','Greece','GR',37.9364,23.9445,'Europe/Athens',1,1],
        ['SKG','LGTS','Thessaloniki Airport','Thessaloniki','Greece','GR',40.5197,22.9709,'Europe/Athens',1,1],
        ['HER','LGIR','Heraklion International Airport','Heraklion','Greece','GR',35.3397,25.1803,'Europe/Athens',1,1],
        ['LIS','LPPT','Humberto Delgado Airport','Lisbon','Portugal','PT',38.7742,-9.1342,'Europe/Lisbon',1,1],
        ['OPO','LPPR','Porto Airport','Porto','Portugal','PT',41.2481,-8.6814,'Europe/Lisbon',1,1],
        ['FAO','LPFR','Faro Airport','Faro','Portugal','PT',37.0144,-7.9659,'Europe/Lisbon',1,1],
        ['DUB','EIDW','Dublin Airport','Dublin','Ireland','IE',53.4264,-6.2499,'Europe/Dublin',1,1],
        ['SNN','EINN','Shannon Airport','Shannon','Ireland','IE',52.7020,-8.9248,'Europe/Dublin',1,1],
        ['ORK','EICK','Cork Airport','Cork','Ireland','IE',51.8414,-8.4911,'Europe/Dublin',1,1],
        ['REK','BIRK','Reykjavik Airport','Reykjavik','Iceland','IS',64.1297,-21.9406,'Atlantic/Reykjavik',1,1],
        ['KEF','BIKF','Keflavik International Airport','Keflavik','Iceland','IS',63.9853,-22.6056,'Atlantic/Reykjavik',1,1],
        ['GOT','ESGG','Gothenburg Landvetter Airport','Gothenburg','Sweden','SE',57.6598,12.2791,'Europe/Stockholm',1,1],
        ['ARN','ESSA','Stockholm Arlanda Airport','Stockholm','Sweden','SE',59.6518,17.9186,'Europe/Stockholm',1,1],
        ['BLL','EKBI','Billund Airport','Billund','Denmark','DK',55.7403,9.1518,'Europe/Copenhagen',1,1],
        ['CPH','EKCH','Copenhagen Airport','Copenhagen','Denmark','DK',55.6180,12.6561,'Europe/Copenhagen',1,1],
        ['HEL','EFHK','Helsinki Airport','Helsinki','Finland','FI',60.3172,24.9633,'Europe/Helsinki',1,1],
        ['TRD','ENVA','Trondheim Airport','Trondheim','Norway','NO',63.4576,10.9240,'Europe/Oslo',1,1],
        ['BGO','ENBR','Bergen Airport','Bergen','Norway','NO',60.2934,5.2181,'Europe/Oslo',1,1],
        ['SVG','ENZV','Stavanger Airport','Stavanger','Norway','NO',58.8768,5.6378,'Europe/Oslo',1,1],
        ['RAK','GMMX','Marrakesh Menara Airport','Marrakesh','Morocco','MA',31.6069,-8.0363,'Africa/Casablanca',1,1],
        ['FEZ','GMFF','Fes-Saiss Airport','Fes','Morocco','MA',33.9273,-4.9779,'Africa/Casablanca',1,1],
        ['AGA','GMAD','Agadir-Al Massira Airport','Agadir','Morocco','MA',30.3250,-9.4131,'Africa/Casablanca',1,1],
        ['TNG','GMTT','Tangier Ibn Battouta Airport','Tangier','Morocco','MA',35.7269,-5.9169,'Africa/Casablanca',1,1],
        ['SXF','EDDB','Berlin Brandenburg Airport','Berlin','Germany','DE',52.3667,13.5033,'Europe/Berlin',1,1],
        ['BER','EDDB','Berlin Brandenburg Airport','Berlin','Germany','DE',52.3667,13.5033,'Europe/Berlin',1,1],
        ['CGN','EDDK','Cologne Bonn Airport','Cologne','Germany','DE',50.8659,7.1427,'Europe/Berlin',1,1],
        ['HAJ','EDDV','Hannover Airport','Hannover','Germany','DE',52.4611,9.6856,'Europe/Berlin',1,1],
        ['NUE','EDDN','Nuremberg Airport','Nuremberg','Germany','DE',49.4987,11.0781,'Europe/Berlin',1,1],
        ['STR','EDDS','Stuttgart Airport','Stuttgart','Germany','DE',48.6899,9.2219,'Europe/Berlin',1,1],
        ['DUS','EDDL','Dusseldorf Airport','Dusseldorf','Germany','DE',51.2895,6.7668,'Europe/Berlin',1,1],
        ['HAM','EDDH','Hamburg Airport','Hamburg','Germany','DE',53.6304,9.9882,'Europe/Berlin',1,1],
        ['DTM','EDLW','Dortmund Airport','Dortmund','Germany','DE',51.5183,7.6122,'Europe/Berlin',1,1],
        ['FKB','EDSB','Karlsruhe/Baden-Baden Airport','Karlsruhe','Germany','DE',48.7794,8.0805,'Europe/Berlin',1,1],
        ['FDH','EDNY','Friedrichshafen Airport','Friedrichshafen','Germany','DE',47.6713,9.5115,'Europe/Berlin',1,1],
        ['FMM','EDJA','Memmingen Airport','Memmingen','Germany','DE',47.9888,10.2395,'Europe/Berlin',1,1],
        ['BRE','EDDW','Bremen Airport','Bremen','Germany','DE',53.0475,8.7867,'Europe/Berlin',1,1],
        ['DRS','EDDC','Dresden Airport','Dresden','Germany','DE',51.1328,13.7672,'Europe/Berlin',1,1],
        ['LEJ','EDDP','Leipzig/Halle Airport','Leipzig','Germany','DE',51.4239,12.2364,'Europe/Berlin',1,1],
        ['PAD','EDLP','Paderborn Lippstadt Airport','Paderborn','Germany','DE',51.6141,8.6163,'Europe/Berlin',1,1],
        ['SCN','EDDR','Saarbrucken Airport','Saarbrucken','Germany','DE',49.2146,7.1095,'Europe/Berlin',1,1],
        ['BGY','LIME','Milan Bergamo Airport','Bergamo','Italy','IT',45.6739,9.7042,'Europe/Rome',1,1],
        ['TSF','LIPH','Treviso Airport','Treviso','Italy','IT',45.6484,12.1944,'Europe/Rome',1,1],
        ['VRN','LIPX','Verona Villafranca Airport','Verona','Italy','IT',45.3957,10.8885,'Europe/Rome',1,1],
        ['PSA','LIRP','Pisa International Airport','Pisa','Italy','IT',43.6839,10.3927,'Europe/Rome',1,1],
        ['GOA','LIMJ','Genoa Cristoforo Colombo Airport','Genoa','Italy','IT',44.4133,8.8375,'Europe/Rome',1,1],
        ['BRI','LIBD','Bari Karol Wojtyla Airport','Bari','Italy','IT',41.1389,16.7606,'Europe/Rome',1,1],
        ['CAG','LIEE','Cagliari Elmas Airport','Cagliari','Italy','IT',39.2515,9.0543,'Europe/Rome',1,1],
        ['OLB','LIEO','Olbia Costa Smeralda Airport','Olbia','Italy','IT',40.8987,9.5176,'Europe/Rome',1,1],
        ['LIN','LIML','Milan Linate Airport','Milan','Italy','IT',45.4451,9.2767,'Europe/Rome',1,1],
        ['MXP','LIMC','Milan Malpensa Airport','Milan','Italy','IT',45.6301,8.7231,'Europe/Rome',1,1],
        ['VCE','LIPZ','Venice Marco Polo Airport','Venice','Italy','IT',45.5053,12.3519,'Europe/Rome',1,1],
        ['NAP','LIRN','Naples International Airport','Naples','Italy','IT',40.8860,14.2908,'Europe/Rome',1,1],
        ['CTA','LICC','Catania Fontanarossa Airport','Catania','Italy','IT',37.4668,15.0664,'Europe/Rome',1,1],
        ['PMO','LICJ','Falcone Borsellino Airport','Palermo','Italy','IT',38.1819,13.0994,'Europe/Rome',1,1],
        ['BLQ','LIPE','Bologna Guglielmo Marconi Airport','Bologna','Italy','IT',44.5354,11.2887,'Europe/Rome',1,1],
        ['TRS','LIPQ','Trieste Airport','Trieste','Italy','IT',45.8273,13.4722,'Europe/Rome',1,1],
        ['FLR','LIRQ','Florence Airport','Florence','Italy','IT',43.8100,11.2051,'Europe/Rome',1,1]
    ];
    
    $stmt = $pdo->prepare("INSERT IGNORE INTO airports (iata_code, icao_code, name, city, country, country_code, latitude, longitude, timezone, is_international, is_active) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
    foreach ($airports as $airport) {
        $stmt->execute($airport);
    }
}

function seedVisaServices(PDO $pdo): void {
    $visas = [
        ['US', 'United States', 'tourist', '5-10 Days', '10 Years', 160.00, json_encode(['Valid passport with 6 months validity', 'Recent passport-size photograph (5x5 cm)', 'DS-160 confirmation page', 'Visa fee payment receipt', 'Interview appointment confirmation', 'Proof of financial means', 'Travel itinerary', 'Ties to home country proof']), json_encode(['Passport (original + copy)', 'Photo (5x5 cm, white background)', 'Bank statements (last 6 months)', 'Employment letter', 'Income tax returns']), 'The B-2 tourist visa allows you to visit the United States for tourism, vacation, or visiting family and friends.', 'active', 'us.png'],
        ['US', 'United States', 'business', '5-10 Days', '10 Years', 160.00, json_encode(['Valid passport', 'Recent photograph', 'DS-160 confirmation', 'Business invitation letter', 'Company registration documents', 'Proof of business activities']), json_encode(['Passport', 'Photo', 'Business invitation', 'Company letter', 'Financial documents']), 'The B-1 business visa is for business-related travel to the United States including meetings, conferences, and negotiations.', 'active', 'us.png'],
        ['GB', 'United Kingdom', 'tourist', '15-30 Days', '6 Months', 115.00, json_encode(['Valid passport', 'Proof of accommodation', 'Travel itinerary', 'Financial proof', 'Ties to home country']), json_encode(['Passport', 'Bank statements', 'Employment letter', 'Accommodation booking']), 'Standard Visitor Visa for tourism, visiting friends/family, or business activities in the UK.', 'active', 'gb.png'],
        ['GB', 'United Kingdom', 'work', '3-8 Weeks', 'Up to 5 Years', 610.00, json_encode(['Certificate of Sponsorship', 'Proof of English proficiency', 'Financial maintenance proof', 'Tuberculosis test results', 'Criminal record certificate']), json_encode(['Passport', 'CoS reference number', 'Bank statements', 'English test certificate', 'TB test certificate']), 'Skilled Worker Visa allows you to work in the UK for an approved employer.', 'active', 'gb.png'],
        ['CA', 'Canada', 'tourist', '14-30 Days', 'Up to 10 Years', 100.00, json_encode(['Valid passport', 'Proof of funds', 'Travel itinerary', 'Ties to home country', 'Letter of invitation (if visiting family)']), json_encode(['Passport', 'Bank statements', 'Employment letter', 'Travel plans']), 'Visitor visa (TRV) for tourism, visiting family, or business in Canada.', 'active', 'ca.png'],
        ['CA', 'Canada', 'work', '8-12 Weeks', '1-4 Years', 155.00, json_encode(['Labour Market Impact Assessment (LMIA) or LMIA-exempt offer', 'Proof of qualifications', 'Language test results', 'Medical exam', 'Police certificate']), json_encode(['Passport', 'Job offer letter', 'LMIA', 'Educational credentials', 'Language test']), 'Work permit for temporary employment in Canada.', 'active', 'ca.png'],
        ['AU', 'Australia', 'tourist', '20-30 Days', '1 Year', 145.00, json_encode(['Valid passport', 'Genuine temporary entrant proof', 'Financial capacity proof', 'Health insurance', 'Character requirements']), json_encode(['Passport', 'Bank statements', 'Travel itinerary', 'Health insurance']), 'Visitor Visa (subclass 600) for tourism or business visitor activities.', 'active', 'au.png'],
        ['AU', 'Australia', 'work', '3-6 Months', '4 Years', 315.00, json_encode(['Skills assessment', 'English language proficiency', 'Occupation on skilled list', 'Points test (65 minimum)', 'Health and character requirements']), json_encode(['Passport', 'Skills assessment', 'English test', 'Employment references', 'Educational documents']), 'Temporary Skill Shortage (TSS) Visa for skilled workers.', 'active', 'au.png'],
        ['DE', 'Germany', 'tourist', '10-15 Days', '90 Days', 80.00, json_encode(['Valid passport', 'Travel medical insurance', 'Proof of accommodation', 'Flight reservations', 'Financial means proof', 'Cover letter']), json_encode(['Passport', 'Insurance', 'Hotel booking', 'Bank statements', 'Flight booking']), 'Schengen Visa for short stays up to 90 days in Germany and Schengen area.', 'active', 'de.png'],
        ['DE', 'Germany', 'work', '4-12 Weeks', '4 Years', 75.00, json_encode(['Job offer or contract', 'Recognized qualifications', 'German language skills (if required)', 'Health insurance', 'Blocked account or employment contract']), json_encode(['Passport', 'Job contract', 'Degree certificates', 'Language certificate', 'Health insurance']), 'Work Visa for qualified professionals wishing to work in Germany.', 'active', 'de.png'],
        ['FR', 'France', 'tourist', '10-15 Days', '90 Days', 80.00, json_encode(['Valid passport', 'Travel insurance', 'Accommodation proof', 'Financial means', 'Return flight booking']), json_encode(['Passport', 'Insurance', 'Hotel reservation', 'Bank statements', 'Flight tickets']), 'Short-stay Schengen visa for tourism, business, or family visits to France.', 'active', 'fr.png'],
        ['IT', 'Italy', 'tourist', '10-15 Days', '90 Days', 80.00, json_encode(['Valid passport', 'Travel insurance', 'Proof of accommodation', 'Financial proof', 'Return ticket']), json_encode(['Passport', 'Insurance', 'Hotel booking', 'Bank statements']), 'Schengen Visa for short stays in Italy and other Schengen countries.', 'active', 'it.png'],
        ['ES', 'Spain', 'tourist', '10-15 Days', '90 Days', 80.00, json_encode(['Valid passport', 'Travel insurance', 'Accommodation booking', 'Financial means proof', 'Return flight']), json_encode(['Passport', 'Insurance', 'Hotel booking', 'Bank statements']), 'Schengen Visa for tourism and short stays in Spain.', 'active', 'es.png'],
        ['AE', 'United Arab Emirates', 'tourist', '3-5 Days', '30-90 Days', 90.00, json_encode(['Valid passport (6 months)', 'Confirmed flight booking', 'Hotel reservation or host address', 'Financial proof']), json_encode(['Passport', 'Flight booking', 'Hotel reservation', 'Bank statements']), 'Tourist visa for visiting Dubai, Abu Dhabi, and other UAE emirates.', 'active', 'ae.png'],
        ['AE', 'United Arab Emirates', 'work', '5-10 Days', '2-3 Years', 300.00, json_encode(['Employment contract', 'Educational certificates (attested)', 'Medical fitness test', 'Security clearance']), json_encode(['Passport', 'Employment contract', 'Attested degrees', 'Medical report']), 'Employment Visa sponsored by UAE employer.', 'active', 'ae.png'],
        ['SA', 'Saudi Arabia', 'tourist', '3-7 Days', '1 Year', 125.00, json_encode(['Valid passport', 'Recent photograph', 'Return ticket', 'Accommodation proof', 'Travel insurance']), json_encode(['Passport', 'Photo', 'Flight booking', 'Hotel reservation']), 'eVisa for tourism, Umrah (outside Hajj season), and business visits.', 'active', 'sa.png'],
        ['SA', 'Saudi Arabia', 'work', '2-4 Weeks', '1-2 Years', 200.00, json_encode(['Work permit (from employer)', 'Medical examination', 'Police clearance', 'Attested educational certificates']), json_encode(['Passport', 'Work permit', 'Medical report', 'Police clearance', 'Degrees']), 'Work Visa sponsored by Saudi employer.', 'active', 'sa.png'],
        ['TR', 'Turkey', 'tourist', '1-3 Days', '180 Days', 60.00, json_encode(['Valid passport (6 months)', 'Return ticket', 'Hotel reservation', 'Financial proof']), json_encode(['Passport', 'Flight booking', 'Hotel booking', 'Bank statements']), 'eVisa for tourism and business visits to Turkey.', 'active', 'tr.png'],
        ['IN', 'India', 'tourist', '3-5 Days', '1 Year', 80.00, json_encode(['Valid passport', 'Recent photograph', 'Travel itinerary', 'Proof of financial means']), json_encode(['Passport', 'Photo', 'Travel plans', 'Bank statements']), 'eTourist Visa for visiting India for tourism, recreation, and casual visits.', 'active', 'in.png'],
        ['CN', 'China', 'tourist', '4-7 Days', '3-12 Months', 140.00, json_encode(['Valid passport (6+ months)', 'Completed application form', 'Recent photograph', 'Flight and hotel bookings', 'Invitation letter (if applicable)']), json_encode(['Passport', 'Application form', 'Photo', 'Flight booking', 'Hotel reservation']), 'L Visa for tourism and family visits to China.', 'active', 'cn.png'],
        ['JP', 'Japan', 'tourist', '5-7 Days', '3 Months', 28.00, json_encode(['Valid passport', 'Visa application form', 'Recent photograph', 'Travel schedule', 'Financial proof', 'Guarantor letter (if required)']), json_encode(['Passport', 'Application form', 'Photo', 'Travel itinerary', 'Bank statements']), 'Temporary Visitor Visa for tourism, business, and visiting friends/relatives.', 'active', 'jp.png'],
        ['KR', 'South Korea', 'tourist', '5-7 Days', '90 Days', 40.00, json_encode(['Valid passport', 'Application form', 'Photo', 'Financial proof', 'Travel itinerary']), json_encode(['Passport', 'Application form', 'Photo', 'Bank statements', 'Flight booking']), 'C-3 Visa for short-term visits including tourism and business.', 'active', 'kr.png'],
        ['SG', 'Singapore', 'tourist', '3-5 Days', '30-90 Days', 30.00, json_encode(['Valid passport (6+ months)', 'Return/onward ticket', 'Sufficient funds', 'Visa application form', 'Photo']), json_encode(['Passport', 'Application form', 'Photo', 'Flight booking', 'Bank statements']), 'Tourist visa for visiting Singapore.', 'active', 'sg.png'],
        ['TH', 'Thailand', 'tourist', '2-5 Days', '60 Days', 40.00, json_encode(['Valid passport (6+ months)', 'Recent photograph', 'Proof of onward travel', 'Proof of accommodation', 'Financial proof (20,000 THB equivalent)']), json_encode(['Passport', 'Photo', 'Flight booking', 'Hotel booking', 'Bank statements']), 'Tourist Visa (TR) for tourism purposes in Thailand.', 'active', 'th.png'],
        ['MY', 'Malaysia', 'tourist', '2-5 Days', '3 Months', 35.00, json_encode(['Valid passport (6+ months)', 'Return flight ticket', 'Proof of accommodation', 'Sufficient funds', 'Travel itinerary']), json_encode(['Passport', 'Flight booking', 'Hotel reservation', 'Bank statements']), 'Tourist visa for visiting Malaysia.', 'active', 'my.png'],
        ['ID', 'Indonesia', 'tourist', '3-5 Days', '30-60 Days', 35.00, json_encode(['Valid passport (6+ months)', 'Return/onward ticket', 'Proof of funds', 'Passport-size photo']), json_encode(['Passport', 'Photo', 'Flight booking', 'Bank statements']), 'Visit Visa for tourism and social visits to Indonesia.', 'active', 'id.png'],
        ['EG', 'Egypt', 'tourist', '5-10 Days', '3 Months', 25.00, json_encode(['Valid passport (6+ months)', 'Travel itinerary', 'Hotel reservation', 'Return ticket']), json_encode(['Passport', 'Flight booking', 'Hotel reservation']), 'Tourist visa for visiting Egypt and its historical sites.', 'active', 'eg.png'],
        ['ZA', 'South Africa', 'tourist', '10-15 Days', '90 Days', 40.00, json_encode(['Valid passport (30+ days beyond stay)', 'Yellow fever certificate (if applicable)', 'Proof of funds', 'Return/onward ticket', 'Proof of accommodation']), json_encode(['Passport', 'Flight booking', 'Hotel booking', 'Bank statements', 'Yellow fever certificate']), 'Visitor Visa for tourism and visiting family/friends.', 'active', 'za.png'],
        ['BR', 'Brazil', 'tourist', '10-20 Days', '90 Days', 80.00, json_encode(['Valid passport (6+ months)', 'Recent photograph', 'Flight itinerary', 'Proof of funds', 'Hotel reservation or invitation letter']), json_encode(['Passport', 'Photo', 'Flight booking', 'Bank statements', 'Hotel booking']), 'Tourist visa for visiting Brazil.', 'active', 'br.png'],
        ['MX', 'Mexico', 'tourist', '2-10 Days', '180 Days', 36.00, json_encode(['Valid passport', 'Migration Form (FMM)', 'Purpose of visit documentation', 'Financial proof', 'Return ticket']), json_encode(['Passport', 'FMM form', 'Flight booking', 'Bank statements']), 'Visitor Visa (FMM) for tourism and business visits.', 'active', 'mx.png'],
        ['PK', 'Pakistan', 'tourist', '7-10 Days', '3 Months', 60.00, json_encode(['Valid passport', 'Visa application form', 'Recent photographs', 'Hotel booking or host address', 'Invitation letter (if visiting family)']), json_encode(['Passport', 'Application form', 'Photos', 'Hotel booking', 'Invitation letter']), 'Tourist Visa for visiting Pakistan.', 'active', 'pk.png'],
        ['PK', 'Pakistan', 'business', '7-10 Days', '1 Year', 120.00, json_encode(['Valid passport', 'Company invitation letter', 'Company registration', 'Business letter from employer']), json_encode(['Passport', 'Invitation letter', 'Company documents', 'Employer letter']), 'Business Visa for commercial and business activities in Pakistan.', 'active', 'pk.png'],
        ['NG', 'Nigeria', 'tourist', '3-5 Days', '90 Days', 160.00, json_encode(['Valid passport (6+ months)', 'Recent photograph', 'Return ticket', 'Proof of accommodation', 'Evidence of sufficient funds']), json_encode(['Passport', 'Photo', 'Flight booking', 'Hotel reservation', 'Bank statements']), 'Tourist visa for visiting Nigeria.', 'active', 'ng.png'],
        ['KE', 'Kenya', 'tourist', '2-3 Days', '90 Days', 51.00, json_encode(['Valid passport (6+ months)', 'Recent photograph', 'Travel itinerary', 'Return ticket', 'Yellow fever certificate']), json_encode(['Passport', 'Photo', 'Flight booking', 'Yellow fever certificate']), 'eVisa for tourism and business visits to Kenya.', 'active', 'ke.png'],
        ['GH', 'Ghana', 'tourist', '10-15 Days', '60 Days', 60.00, json_encode(['Valid passport (6+ months)', 'Completed application form', 'Recent photographs', 'Return ticket', 'Proof of accommodation', 'Yellow fever certificate']), json_encode(['Passport', 'Application form', 'Photos', 'Flight booking', 'Hotel booking', 'Yellow fever certificate']), 'Tourist visa for visiting Ghana.', 'active', 'gh.png'],
        ['TZ', 'Tanzania', 'tourist', '10-15 Days', '90 Days', 50.00, json_encode(['Valid passport (6+ months)', 'Recent photograph', 'Return/onward ticket', 'Yellow fever certificate', 'Proof of funds']), json_encode(['Passport', 'Photo', 'Flight booking', 'Yellow fever certificate']), 'Visitor visa for tourism including safaris and Zanzibar visits.', 'active', 'tz.png'],
        ['MA', 'Morocco', 'tourist', '5-10 Days', '90 Days', 27.00, json_encode(['Valid passport (3+ months beyond stay)', 'Return/onward ticket', 'Proof of accommodation', 'Sufficient funds']), json_encode(['Passport', 'Flight booking', 'Hotel reservation', 'Bank statements']), 'Tourist visa for visiting Morocco.', 'active', 'ma.png'],
        ['TN', 'Tunisia', 'tourist', '5-10 Days', '30-90 Days', 0.00, json_encode(['Valid passport', 'Return ticket', 'Hotel reservation', 'Sufficient funds']), json_encode(['Passport', 'Flight booking', 'Hotel booking', 'Bank statements']), 'Tourist visa (visa-free for many nationalities for up to 90 days).', 'active', 'tn.png'],
        ['GR', 'Greece', 'tourist', '10-15 Days', '90 Days', 80.00, json_encode(['Valid passport (3+ months beyond stay)', 'Travel insurance', 'Proof of accommodation', 'Return ticket', 'Financial proof']), json_encode(['Passport', 'Insurance', 'Hotel booking', 'Flight booking', 'Bank statements']), 'Schengen Visa for tourism in Greece and other Schengen countries.', 'active', 'gr.png'],
        ['NL', 'Netherlands', 'tourist', '10-15 Days', '90 Days', 80.00, json_encode(['Valid passport', 'Travel insurance', 'Proof of accommodation', 'Return ticket', 'Financial means']), json_encode(['Passport', 'Insurance', 'Hotel booking', 'Flight booking', 'Bank statements']), 'Schengen Visa for short stays in the Netherlands.', 'active', 'nl.png'],
        ['CH', 'Switzerland', 'tourist', '10-15 Days', '90 Days', 80.00, json_encode(['Valid passport', 'Travel insurance', 'Accommodation proof', 'Return ticket', 'Financial proof']), json_encode(['Passport', 'Insurance', 'Hotel booking', 'Flight booking', 'Bank statements']), 'Schengen Visa for visiting Switzerland.', 'active', 'ch.png'],
        ['AT', 'Austria', 'tourist', '10-15 Days', '90 Days', 80.00, json_encode(['Valid passport', 'Travel insurance', 'Accommodation proof', 'Return ticket', 'Financial proof']), json_encode(['Passport', 'Insurance', 'Hotel booking', 'Flight booking', 'Bank statements']), 'Schengen Visa for tourism in Austria.', 'active', 'at.png'],
        ['BE', 'Belgium', 'tourist', '10-15 Days', '90 Days', 80.00, json_encode(['Valid passport', 'Travel insurance', 'Accommodation proof', 'Return ticket', 'Financial proof']), json_encode(['Passport', 'Insurance', 'Hotel booking', 'Flight booking', 'Bank statements']), 'Schengen Visa for visiting Belgium.', 'active', 'be.png'],
        ['SE', 'Sweden', 'tourist', '10-15 Days', '90 Days', 80.00, json_encode(['Valid passport', 'Travel insurance', 'Accommodation proof', 'Return ticket', 'Financial proof']), json_encode(['Passport', 'Insurance', 'Hotel booking', 'Flight booking', 'Bank statements']), 'Schengen Visa for tourism in Sweden.', 'active', 'se.png'],
        ['NO', 'Norway', 'tourist', '10-15 Days', '90 Days', 80.00, json_encode(['Valid passport', 'Travel insurance', 'Accommodation proof', 'Return ticket', 'Financial proof']), json_encode(['Passport', 'Insurance', 'Hotel booking', 'Flight booking', 'Bank statements']), 'Schengen Visa for visiting Norway.', 'active', 'no.png'],
        ['DK', 'Denmark', 'tourist', '10-15 Days', '90 Days', 80.00, json_encode(['Valid passport', 'Travel insurance', 'Accommodation proof', 'Return ticket', 'Financial proof']), json_encode(['Passport', 'Insurance', 'Hotel booking', 'Flight booking', 'Bank statements']), 'Schengen Visa for tourism in Denmark.', 'active', 'dk.png'],
        ['FI', 'Finland', 'tourist', '10-15 Days', '90 Days', 80.00, json_encode(['Valid passport', 'Travel insurance', 'Accommodation proof', 'Return ticket', 'Financial proof']), json_encode(['Passport', 'Insurance', 'Hotel booking', 'Flight booking', 'Bank statements']), 'Schengen Visa for visiting Finland.', 'active', 'fi.png'],
        ['PL', 'Poland', 'tourist', '10-15 Days', '90 Days', 80.00, json_encode(['Valid passport', 'Travel insurance', 'Accommodation proof', 'Return ticket', 'Financial proof']), json_encode(['Passport', 'Insurance', 'Hotel booking', 'Flight booking', 'Bank statements']), 'Schengen Visa for tourism in Poland.', 'active', 'pl.png'],
        ['CZ', 'Czech Republic', 'tourist', '10-15 Days', '90 Days', 80.00, json_encode(['Valid passport', 'Travel insurance', 'Accommodation proof', 'Return ticket', 'Financial proof']), json_encode(['Passport', 'Insurance', 'Hotel booking', 'Flight booking', 'Bank statements']), 'Schengen Visa for visiting Czech Republic.', 'active', 'cz.png'],
        ['HU', 'Hungary', 'tourist', '10-15 Days', '90 Days', 80.00, json_encode(['Valid passport', 'Travel insurance', 'Accommodation proof', 'Return ticket', 'Financial proof']), json_encode(['Passport', 'Insurance', 'Hotel booking', 'Flight booking', 'Bank statements']), 'Schengen Visa for tourism in Hungary.', 'active', 'hu.png'],
        ['PT', 'Portugal', 'tourist', '10-15 Days', '90 Days', 80.00, json_encode(['Valid passport', 'Travel insurance', 'Accommodation proof', 'Return ticket', 'Financial proof']), json_encode(['Passport', 'Insurance', 'Hotel booking', 'Flight booking', 'Bank statements']), 'Schengen Visa for visiting Portugal.', 'active', 'pt.png'],
        ['IE', 'Ireland', 'tourist', '10-15 Days', '90 Days', 60.00, json_encode(['Valid passport', 'Return/onward ticket', 'Proof of accommodation', 'Financial proof', 'Travel insurance']), json_encode(['Passport', 'Flight booking', 'Hotel booking', 'Bank statements', 'Insurance']), 'Short Stay Visa for tourism in Ireland.', 'active', 'ie.png'],
        ['NZ', 'New Zealand', 'tourist', '20-30 Days', '9 Months', 150.00, json_encode(['Valid passport (3+ months beyond stay)', 'Return/onward ticket', 'Sufficient funds (NZD 1000/month)', 'Travel insurance', 'Health and character requirements']), json_encode(['Passport', 'Flight booking', 'Bank statements', 'Insurance']), 'Visitor Visa for tourism and visiting family/friends.', 'active', 'nz.png'],
        ['PH', 'Philippines', 'tourist', '5-10 Days', '30-59 Days', 30.00, json_encode(['Valid passport (6+ months)', 'Return/onward ticket', 'Proof of accommodation', 'Sufficient funds']), json_encode(['Passport', 'Flight booking', 'Hotel reservation', 'Bank statements']), 'Tourist visa for visiting the Philippines.', 'active', 'ph.png'],
        ['VN', 'Vietnam', 'tourist', '3-5 Days', '30 Days', 25.00, json_encode(['Valid passport (6+ months)', 'Recent photograph', 'Entry/exit dates', 'Temporary residence address']), json_encode(['Passport', 'Photo', 'Travel dates', 'Hotel address']), 'eVisa for tourism in Vietnam.', 'active', 'vn.png'],
        ['KH', 'Cambodia', 'tourist', '3-5 Days', '30 Days', 30.00, json_encode(['Valid passport (6+ months)', 'Recent photograph', 'Return/onward ticket', 'Proof of funds']), json_encode(['Passport', 'Photo', 'Flight booking', 'Bank statements']), 'Tourist visa (eVisa or visa on arrival) for Cambodia.', 'active', 'kh.png'],
        ['MM', 'Myanmar', 'tourist', '3-5 Days', '28-70 Days', 50.00, json_encode(['Valid passport (6+ months)', 'Recent photograph', 'Travel itinerary', 'Return ticket']), json_encode(['Passport', 'Photo', 'Travel plans', 'Flight booking']), 'eVisa for tourism in Myanmar.', 'active', 'mm.png'],
        ['LK', 'Sri Lanka', 'tourist', '1-2 Days', '30 Days', 35.00, json_encode(['Valid passport (6+ months)', 'Return/onward ticket', 'Sufficient funds', 'Confirmed hotel booking']), json_encode(['Passport', 'Flight booking', 'Hotel booking', 'Bank statements']), 'ETA (Electronic Travel Authorization) for short visits.', 'active', 'lk.png'],
        ['NP', 'Nepal', 'tourist', '1-2 Days', '15-150 Days', 30.00, json_encode(['Valid passport', 'Recent photographs', 'Return/onward ticket', 'Proof of funds']), json_encode(['Passport', 'Photos', 'Flight booking', 'Bank statements']), 'Tourist visa available on arrival or in advance.', 'active', 'np.png'],
        ['BD', 'Bangladesh', 'tourist', '5-10 Days', '30-90 Days', 51.00, json_encode(['Valid passport (6+ months)', 'Recent photographs', 'Return ticket', 'Hotel reservation or invitation letter', 'Financial proof']), json_encode(['Passport', 'Photos', 'Flight booking', 'Hotel booking/invitation']), 'Tourist visa for visiting Bangladesh.', 'active', 'bd.png'],
        ['QA', 'Qatar', 'tourist', '3-5 Days', '30 Days', 28.00, json_encode(['Valid passport (6+ months)', 'Return/onward ticket', 'Hotel booking', 'Sufficient funds']), json_encode(['Passport', 'Flight booking', 'Hotel reservation', 'Bank statements']), 'Tourist visa (visa-free for many nationalities or eVisa).', 'active', 'qa.png'],
        ['KW', 'Kuwait', 'tourist', '3-7 Days', '90 Days', 20.00, json_encode(['Valid passport (6+ months)', 'Return ticket', 'Hotel reservation', 'Bank statements']), json_encode(['Passport', 'Flight booking', 'Hotel booking', 'Bank statements']), 'eVisa or visa on arrival for eligible nationalities.', 'active', 'kw.png'],
        ['BH', 'Bahrain', 'tourist', '3-5 Days', '14-90 Days', 25.00, json_encode(['Valid passport (6+ months)', 'Return/onward ticket', 'Hotel booking', 'Sufficient funds']), json_encode(['Passport', 'Flight booking', 'Hotel booking', 'Bank statements']), 'eVisa or visa on arrival for tourism.', 'active', 'bh.png'],
        ['OM', 'Oman', 'tourist', '2-5 Days', '10-30 Days', 13.00, json_encode(['Valid passport (6+ months)', 'Return/onward ticket', 'Hotel booking', 'Health insurance']), json_encode(['Passport', 'Flight booking', 'Hotel booking', 'Insurance']), 'eVisa for tourism in Oman.', 'active', 'om.png'],
        ['JO', 'Jordan', 'tourist', '3-5 Days', '30 Days', 56.00, json_encode(['Valid passport (6+ months)', 'Return/onward ticket', 'Hotel booking', 'Sufficient funds']), json_encode(['Passport', 'Flight booking', 'Hotel booking', 'Bank statements']), 'Visa on arrival or eVisa for tourism.', 'active', 'jo.png'],
        ['LB', 'Lebanon', 'tourist', '2-5 Days', '1-3 Months', 0.00, json_encode(['Valid passport (6+ months)', 'Return/onward ticket', 'Hotel reservation', 'Sufficient funds', 'No Israeli stamps']), json_encode(['Passport', 'Flight booking', 'Hotel booking', 'Bank statements']), 'Visa on arrival for many nationalities (free).', 'active', 'lb.png']
    ];
    
    $stmt = $pdo->prepare("INSERT INTO visa_services (country_code, country_name, visa_type, processing_time, validity, price, requirements, documents_required, description, status, flag_image) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
    foreach ($visas as $visa) {
        $stmt->execute($visa);
    }
}

function seedPackages(PDO $pdo): void {
    $packages = [
        ['Luxury Dubai Getaway', 'luxury-dubai-getaway', 'Experience the glamour of Dubai with this 7-day luxury package. Visit Burj Khalifa, Dubai Mall, Palm Jumeirah, and enjoy a desert safari with BBQ dinner. Includes 5-star hotel stay, daily breakfast, airport transfers, and guided city tours.', 'United Arab Emirates', 'Dubai', 7, 1299.00, 999.00, json_encode(['dubai1.jpg','dubai2.jpg','dubai3.jpg']), json_encode([['day'=>1,'title'=>'Arrival in Dubai','desc'=>'Airport pickup, check-in at 5-star hotel, welcome dinner'],['day'=>2,'title'=>'City Tour','desc'=>'Visit Burj Khalifa, Dubai Mall, and Dubai Fountain show'],['day'=>3,'title'=>'Desert Safari','desc'=>'Exciting desert safari with dune bashing, camel ride, and BBQ dinner'],['day'=>4,'title'=>'Palm Jumeirah','desc'=>'Tour of Palm Jumeirah, Atlantis Aquaventure, and beach relaxation'],['day'=>5,'title'=>'Old Dubai','desc'=>'Explore Gold Souk, Spice Souk, and Dubai Creek cruise'],['day'=>6,'title'=>'Abu Dhabi Day Trip','desc'=>'Visit Sheikh Zayed Grand Mosque and Ferrari World'],['day'=>7,'title'=>'Departure','desc'=>'Free time for shopping, airport transfer']]), '5-star hotel accommodation, Daily breakfast, Airport transfers, Desert safari, City tour, Dubai Creek cruise, Professional guide', 'International flights, Personal expenses, Travel insurance, Visa fees', 'international', 4.8, 124, 1, 'active'],
        ['Romantic Paris Honeymoon', 'romantic-paris-honeymoon', 'Celebrate your love in the City of Light. This 10-day romantic package includes Eiffel Tower dinner cruise, Louvre Museum, Versailles Palace, and a day trip to Champagne region. Stay in boutique hotels and create unforgettable memories.', 'France', 'Paris', 10, 2499.00, 2199.00, json_encode(['paris1.jpg','paris2.jpg','paris3.jpg']), json_encode([['day'=>1,'title'=>'Welcome to Paris','desc'=>'Airport pickup, check-in at boutique hotel, evening Seine river cruise'],['day'=>2,'title'=>'Paris Landmarks','desc'=>'Eiffel Tower visit, Champs-Elysees, and Arc de Triomphe'],['day'=>3,'title'=>'Art & Culture','desc'=>'Louvre Museum, Notre-Dame area, and Latin Quarter exploration'],['day'=>4,'title'=>'Versailles','desc'=>'Full-day trip to Palace of Versailles and gardens'],['day'=>5,'title'=>'Montmartre','desc'=>'Sacred Heart Basilica, artists square, and romantic dinner'],['day'=>6,'title'=>'Champagne Region','desc'=>'Day trip to Reims with champagne tasting at famous houses'],['day'=>7,'title'=>'Shopping & Leisure','desc'=>'Galeries Lafayette, Opera Garnier, and free time'],['day'=>8,'title'=>'Loire Valley','desc'=>'Day trip to stunning Loire Valley chateaux'],['day'=>9,'title'=>'Farewell Dinner','desc'=>'Special farewell dinner at Michelin-starred restaurant'],['day'=>10,'title'=>'Departure','desc'=>'Airport transfer']]), 'Boutique hotel accommodation, Daily breakfast, Seine river cruise, Eiffel Tower visit, Versailles trip, Champagne day trip, Loire Valley excursion, Airport transfers', 'International flights, Personal expenses, Travel insurance, Meals not mentioned, Visa fees', 'honeymoon', 4.9, 89, 1, 'active'],
        ['Bali Adventure & Relaxation', 'bali-adventure-relaxation', 'Discover the Island of Gods with this perfect blend of adventure and relaxation. Visit ancient temples, trek rice terraces, snorkel in crystal waters, and unwind with traditional spa treatments. Includes private villa stay and local guide.', 'Indonesia', 'Bali', 8, 899.00, 749.00, json_encode(['bali1.jpg','bali2.jpg','bali3.jpg']), json_encode([['day'=>1,'title'=>'Arrival in Bali','desc'=>'Airport pickup, transfer to private villa in Ubud'],['day'=>2,'title'=>'Ubud Exploration','desc'=>'Tegalalang Rice Terrace, Monkey Forest, and Ubud Palace'],['day'=>3,'title'=>'Temple Tour','desc'=>'Tanah Lot, Uluwatu Temple, and Kecak fire dance'],['day'=>4,'title'=>'Adventure Day','desc'=>'White water rafting and ATV jungle adventure'],['day'=>5,'title'=>'Beach Day','desc'=>'Transfer to beach resort, snorkeling at Blue Lagoon'],['day'=>6,'title'=>'Island Hop','desc'=>'Nusa Penida day trip - Kelingking Beach, Angel Billabong'],['day'=>7,'title'=>'Spa & Wellness','desc'=>'Traditional Balinese spa, yoga session, cooking class'],['day'=>8,'title'=>'Departure','desc'=>'Souvenir shopping, airport transfer']]), 'Private villa accommodation, Daily breakfast, Airport transfers, All entrance fees, Snorkeling trip, Nusa Penida excursion, Spa treatment, Cooking class', 'International flights, Personal expenses, Travel insurance, Visa on arrival, Additional spa treatments', 'adventure', 4.7, 156, 1, 'active'],
        ['Umrah Spiritual Journey', 'umrah-spiritual-journey', 'Embark on a blessed Umrah journey with our comprehensive package. Includes flights, visa processing, accommodation in Makkah and Madinah near Haram, daily meals, guided Umrah performance, and Ziyarat tours to historical Islamic sites.', 'Saudi Arabia', 'Makkah & Madinah', 15, 1599.00, 1399.00, json_encode(['umrah1.jpg','umrah2.jpg','umrah3.jpg']), json_encode([['day'=>1,'title'=>'Departure','desc'=>'Fly to Jeddah from your home city'],['day'=>2,'title'=>'Arrival in Jeddah','desc'=>'Arrive, transfer to Makkah hotel, rest and preparation'],['day'=>3,'title'=>'First Umrah','desc'=>'Perform Umrah with guided assistance from scholars'],['day'=>4,'title'=>'Makkah Ziyarat','desc'=>'Visit Jabal al-Noor, Jabal Thawr, and Mina'],['day'=>5,'title'=>'Makkah Days','desc'=>'Prayers at Haram, Tawaf, and personal worship time'],['day'=>6,'title'=>'Makkah to Madinah','desc'=>'Travel to Madinah, check-in at hotel near Masjid Nabawi'],['day'=>7,'title'=>'Madinah Days','desc'=>'Prayers at Masjid Nabawi, Riyadh ul-Jannah visit'],['day'=>8,'title'=>'Madinah Ziyarat','desc'=>'Visit Quba Mosque, Uhud Mountain, Baqi Cemetery'],['day'=>9,'title'=>'Worship Days','desc'=>'Extended time for prayers and reflection in Madinah'],['day'=>10,'title'=>'Madinah to Makkah','desc'=>'Return to Makkah for additional worship'],['day'=>11-14,'title'=>'Final Days','desc'=>'Tawaf al-Wida, final prayers, shopping for souvenirs'],['day'=>15,'title'=>'Departure','desc'=>'Transfer to Jeddah airport for return flight']]), 'Return flights, Umrah visa, Makkah hotel (near Haram), Madinah hotel (near Nabawi), Daily meals (breakfast, dinner), Guided Umrah, Ziyarat tours, Ground transport', 'Personal expenses, Lunch meals, Travel insurance, Additional baggage', 'religious', 4.9, 312, 1, 'active'],
        ['Northern Pakistan Explorer', 'northern-pakistan-explorer', 'Experience the breathtaking beauty of Northern Pakistan. From Islamabad to the mighty mountains of Hunza, Skardu, and Fairy Meadows. Visit ancient forts, pristine lakes, and the worlds highest peaks including K2 and Nanga Parbat.', 'Pakistan', 'Gilgit-Baltistan', 12, 699.00, 599.00, json_encode(['pakistan1.jpg','pakistan2.jpg','pakistan3.jpg']), json_encode([['day'=>1,'title'=>'Islamabad','desc'=>'Arrive in Islamabad, city tour of Faisal Mosque and Daman-e-Koh'],['day'=>2,'title'=>'Naran Valley','desc'=>'Scenic drive to Naran via Kaghan Valley, Saif-ul-Mulook Lake'],['day'=>3,'title'=>'Chilas','desc'=>'Drive through Babusar Pass to Chilas, view Nanga Parbat'],['day'=>4,'title'=>'Fairy Meadows','desc'=>'Trek to Fairy Meadows with stunning Nanga Parbat views'],['day'=>5,'title'=>'Raikot to Hunza','desc'=>'Descend and drive to Karimabad, Hunza Valley'],['day'=>6,'title'=>'Hunza Exploration','desc'=>'Baltit Fort, Altit Fort, Eagle Nest viewpoint'],['day'=>7,'title'=>'Passu & Khunjerab','desc'=>'Attabad Lake, Passu Cones, Khunjerab Pass (China border)'],['day'=>8,'title'=>'Skardu','desc'=>'Drive to Skardu via Deosai Plains (seasonal)'],['day'=>9,'title'=>'Shigar & Shangrila','desc'=>'Shigar Fort, Shangrila Resort, Upper Kachura Lake'],['day'=>10,'title'=>'Skardu to Chilas','desc'=>'Return journey with stops at scenic viewpoints'],['day'=>11,'title'=>'Chilas to Islamabad','desc'=>'Drive back via Karakoram Highway'],['day'=>12,'title'=>'Departure','desc'=>'Airport transfer from Islamabad']]), 'Hotel accommodation, Daily breakfast & dinner, 4WD transport, Professional guide, All entrance fees, Trekking permits', 'Flights to Islamabad, Personal expenses, Travel insurance, Lunch meals, Tips for guides', 'adventure', 4.8, 203, 1, 'active']
    ];
    
    $stmt = $pdo->prepare("INSERT INTO packages (title, slug, description, destination_country, destination_city, duration_days, price, discount_price, images, itinerary, inclusions, exclusions, category, rating, reviews_count, is_featured, status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    foreach ($packages as $pkg) {
        $stmt->execute($pkg);
    }
}

function seedJobs(PDO $pdo): void {
    $jobs = [
        ['Senior Software Engineer', 'TechCorp Global', 'techcorp.png', 'Dubai, UAE', 'United Arab Emirates', 'full-time', 'IT & Technology', 8000.00, 12000.00, 'USD', 'We are seeking a Senior Software Engineer to join our growing team in Dubai. You will be responsible for designing, developing, and maintaining high-performance web applications using modern technologies.', 'Bachelor degree in Computer Science or related field, 5+ years of software development experience, Proficiency in JavaScript, Python, or Java, Experience with cloud platforms (AWS/Azure), Strong problem-solving skills, Excellent communication in English', 'Competitive tax-free salary, Health insurance for family, Annual flight tickets, 30 days paid leave, Performance bonuses, Professional development budget', '2025-06-30', 1, 'active'],
        ['Hotel General Manager', 'Luxury Resorts International', 'luxury.png', 'Maldives', 'Maldives', 'full-time', 'Hospitality', 10000.00, 15000.00, 'USD', 'Lead our award-winning luxury resort in the Maldives. Oversee all hotel operations, ensure exceptional guest experiences, and manage a diverse team of hospitality professionals.', 'Bachelor degree in Hotel Management, 10+ years in luxury hospitality, 5+ years in management role, P&L management experience, Multi-language skills preferred, Strong leadership abilities', 'Luxury accommodation provided, All meals included, Flights for family, Comprehensive insurance, End of service benefits, Performance bonuses', '2025-05-15', 1, 'active'],
        ['Registered Nurse', 'Royal Healthcare Group', 'royal.png', 'London, UK', 'United Kingdom', 'full-time', 'Healthcare', 3500.00, 4500.00, 'GBP', 'Join our prestigious healthcare group in London. Provide high-quality patient care in a state-of-the-art facility. We sponsor work visas for qualified international candidates.', 'Valid nursing license, 3+ years clinical experience, IELTS score 7.0 or equivalent, NMC registration (or eligibility), BLS/ACLS certification, Compassionate and professional demeanor', 'NHS pension scheme, Relocation assistance, Visa sponsorship, Continuous training, Career progression path, Subsidized accommodation', '2025-07-01', 1, 'active'],
        ['Marketing Manager', 'Global Brands Inc', 'global.png', 'Singapore', 'Singapore', 'full-time', 'Marketing', 6000.00, 9000.00, 'SGD', 'Drive marketing strategies for our portfolio of global brands in the APAC region. Lead digital campaigns, brand partnerships, and market expansion initiatives.', 'Bachelor degree in Marketing or Business, 7+ years marketing experience, Digital marketing expertise, Data analytics skills, APAC market knowledge, Creative and strategic thinking', 'EP visa sponsorship, Performance bonuses, Stock options, Health and dental coverage, Flexible working, Professional development', '2025-06-15', 0, 'active'],
        ['Civil Engineer', 'Gulf Construction Co', 'gulf.png', 'Riyadh, Saudi Arabia', 'Saudi Arabia', 'full-time', 'Engineering', 7000.00, 10000.00, 'USD', 'Join major infrastructure projects in Saudi Arabia including NEOM and Red Sea Project. Work on cutting-edge sustainable construction projects.', 'Bachelor degree in Civil Engineering, 6+ years experience, PMP certification preferred, AutoCAD and BIM proficiency, Experience with large-scale projects, Arabic language skills a plus', 'Tax-free salary, Family accommodation, Annual leave tickets, Medical insurance, End of service benefits, Training opportunities', '2025-08-01', 1, 'active'],
        ['English Teacher', 'International Schools Network', 'isn.png', 'Tokyo, Japan', 'Japan', 'full-time', 'Education', 3500.00, 5000.00, 'USD', 'Teach English at our international school in Tokyo. Create engaging lesson plans for students aged 6-18 in a multicultural learning environment.', 'Bachelor degree in Education or English, TEFL/TESOL certification, 2+ years teaching experience, Native or near-native English, Experience with international curricula, Cultural adaptability', 'Housing allowance, Flight reimbursement, Health insurance, Summer and winter vacations, Professional development, Pension plan', '2025-05-30', 0, 'active'],
        ['Data Scientist', 'AI Solutions Ltd', 'ai.png', 'Toronto, Canada', 'Canada', 'full-time', 'IT & Technology', 90000.00, 130000.00, 'CAD', 'Build machine learning models and AI solutions for enterprise clients. Work with cutting-edge technologies in NLP, computer vision, and predictive analytics.', 'Masters in Data Science, CS, or Statistics, 4+ years ML/AI experience, Python, TensorFlow/PyTorch, SQL and big data tools, Published research preferred, Strong communication', 'PR sponsorship eligible, Stock options, Flexible remote work, Health benefits, Conference budget, Latest hardware', '2025-07-15', 1, 'active'],
        ['Chef de Cuisine', 'Fine Dining Group', 'fdg.png', 'Paris, France', 'France', 'full-time', 'Hospitality', 4500.00, 6500.00, 'EUR', 'Lead the kitchen of our Michelin-starred restaurant in Paris. Create innovative dishes, manage kitchen team, and maintain the highest culinary standards.', 'Culinary arts degree or equivalent, 10+ years fine dining experience, Michelin-star restaurant background, Creative menu development skills, Team leadership, French cuisine expertise', 'Meals provided, Profit sharing, Accommodation assistance, Visa sponsorship, Wine education, International exposure', '2025-06-01', 1, 'active'],
        ['Sales Director', 'PharmaCare International', 'pharma.png', 'Sydney, Australia', 'Australia', 'full-time', 'Sales', 120000.00, 180000.00, 'AUD', 'Lead the sales organization across Australia and New Zealand. Develop strategies to expand market share for our pharmaceutical and healthcare products.', 'Bachelor degree in Business or Science, 10+ years pharma sales experience, 5+ years in leadership, Strong network in healthcare, Strategic planning expertise, Regulatory knowledge', 'Relocation package, Performance bonuses, Car allowance, Share options, Health coverage, Flexible work arrangements', '2025-08-15', 0, 'active'],
        ['Project Manager', 'Mega Events LLC', 'mega.png', 'Doha, Qatar', 'Qatar', 'contract', 'Events', 8000.00, 12000.00, 'USD', 'Manage large-scale international events and exhibitions in Qatar. Coordinate with international stakeholders, oversee logistics, and ensure flawless execution.', 'Bachelor degree, PMP certification required, 8+ years event management, Experience with mega events, Budget management over $5M, Multi-cultural team management', 'Tax-free salary, Accommodation provided, Transport allowance, Annual leave, Medical insurance, End of contract bonus', '2025-05-01', 1, 'active']
    ];
    
    $stmt = $pdo->prepare("INSERT INTO jobs (title, company_name, company_logo, location, country, job_type, category, salary_min, salary_max, currency, description, requirements, benefits, deadline, is_featured, status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    foreach ($jobs as $job) {
        $stmt->execute($job);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Install - WorldLink Travel & Recruitment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #0D6EFD 0%, #6610f2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .install-card { background: white; border-radius: 20px; box-shadow: 0 25px 50px rgba(0,0,0,0.15); padding: 40px; max-width: 600px; width: 100%; }
        .logo { font-size: 28px; font-weight: 700; color: #0D6EFD; text-align: center; margin-bottom: 5px; }
        .tagline { text-align: center; color: #6C757D; margin-bottom: 30px; }
        .form-control { border-radius: 10px; padding: 12px 15px; border: 1px solid #dee2e6; }
        .form-control:focus { border-color: #0D6EFD; box-shadow: 0 0 0 0.2rem rgba(13,110,253,0.15); }
        .btn-install { background: linear-gradient(135deg, #0D6EFD, #6610f2); color: white; border: none; border-radius: 10px; padding: 14px; font-weight: 600; width: 100%; }
        .btn-install:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(13,110,253,0.3); }
        .progress-steps { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .step { text-align: center; flex: 1; }
        .step-circle { width: 35px; height: 35px; border-radius: 50%; background: #e9ecef; color: #6C757D; display: flex; align-items: center; justify-content: center; margin: 0 auto 8px; font-weight: 600; }
        .step.active .step-circle { background: #0D6EFD; color: white; }
        .step-label { font-size: 12px; color: #6C757D; }
        .step.active .step-label { color: #0D6EFD; font-weight: 600; }
    </style>
</head>
<body>
    <div class="install-card">
        <div class="logo"><i class="fas fa-globe"></i> WorldLink</div>
        <div class="tagline">Your Gateway to the World - Installation</div>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <div class="text-center mt-3">
                <div class="spinner-border text-primary" role="status"></div>
                <p class="mt-2">Redirecting to homepage...</p>
            </div>
        <?php else: ?>
            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Website Name *</label>
                        <input type="text" name="site_name" class="form-control" value="WorldLink Travel & Recruitment" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Admin Full Name *</label>
                        <input type="text" name="admin_name" class="form-control" placeholder="John Doe" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Admin Email *</label>
                    <input type="email" name="admin_email" class="form-control" placeholder="admin@worldlink.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Admin Password * (min 8 characters)</label>
                    <input type="password" name="admin_password" class="form-control" placeholder="Secure password" required minlength="8">
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Contact Phone</label>
                        <input type="text" name="phone" class="form-control" placeholder="+971 50 123 4567">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">WhatsApp Number</label>
                        <input type="text" name="whatsapp" class="form-control" placeholder="+971 50 123 4567">
                    </div>
                </div>
                <button type="submit" class="btn btn-install">
                    <i class="fas fa-rocket me-2"></i>Install WorldLink
                </button>
            </form>
            
            <div class="mt-4 text-center">
                <small class="text-muted">Database: sdb-71.hosting.stackcp.net | Auto-detected</small><br>
                <small class="text-muted">This will create all tables, seed data, and admin account.</small>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
