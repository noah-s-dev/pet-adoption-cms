<?php
/**
 * Simple XAMPP Setup Script for Pet Adoption CMS
 */

echo "🐕 Pet Adoption CMS - Simple Setup\n";
echo "==================================\n\n";

// Connect to MySQL
try {
    $pdo = new PDO('mysql:host=localhost', 'root', '');
    echo "✅ Connected to MySQL\n";
} catch (PDOException $e) {
    echo "❌ MySQL error: " . $e->getMessage() . "\n";
    exit(1);
}

// Create and use database
try {
    $pdo->exec("CREATE DATABASE IF NOT EXISTS pet_adoption_cms");
    $pdo->exec("USE pet_adoption_cms");
    echo "✅ Database ready\n";
} catch (PDOException $e) {
    echo "❌ Database error: " . $e->getMessage() . "\n";
    exit(1);
}

// Create tables (ignore if they exist)
$tables = [
    "CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password_hash VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )",
    
    "CREATE TABLE IF NOT EXISTS pet_types (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) UNIQUE NOT NULL,
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    "CREATE TABLE IF NOT EXISTS pets (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        type_id INT NOT NULL,
        breed VARCHAR(100),
        age_years INT,
        age_months INT,
        gender ENUM('Male', 'Female', 'Unknown') DEFAULT 'Unknown',
        size ENUM('Small', 'Medium', 'Large', 'Extra Large') DEFAULT 'Medium',
        color VARCHAR(100),
        description TEXT,
        medical_notes TEXT,
        is_adopted BOOLEAN DEFAULT FALSE,
        is_featured BOOLEAN DEFAULT FALSE,
        adoption_fee DECIMAL(10,2) DEFAULT 0.00,
        photo_filename VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (type_id) REFERENCES pet_types(id) ON DELETE RESTRICT
    )"
];

foreach ($tables as $sql) {
    try {
        $pdo->exec($sql);
    } catch (PDOException $e) {
        echo "⚠️  Table creation warning: " . $e->getMessage() . "\n";
    }
}
echo "✅ Tables created\n";

// Insert basic data (ignore duplicates)
$basicData = [
    "INSERT IGNORE INTO pet_types (name, description) VALUES
    ('Dog', 'Domestic dogs of all breeds and sizes'),
    ('Cat', 'Domestic cats of all breeds and sizes'),
    ('Rabbit', 'Domestic rabbits and bunnies'),
    ('Bird', 'Various bird species suitable for adoption'),
    ('Small Animal', 'Guinea pigs, hamsters, ferrets, and other small pets'),
    ('Reptile', 'Snakes, lizards, turtles, and other reptiles'),
    ('Fish', 'Freshwater and saltwater fish'),
    ('Other', 'Other animals available for adoption')",
    
    "INSERT IGNORE INTO admins (username, email, password_hash) VALUES
    ('admin', 'admin@petadoption.com', '\$2y\$10\$HlPyV/SMOS9eKf3Fe/uEA.P3g8M205ErYds5rQ3HKYqtcDvLAXzS2')"
];

foreach ($basicData as $sql) {
    try {
        $pdo->exec($sql);
    } catch (PDOException $e) {
        echo "⚠️  Data insertion warning: " . $e->getMessage() . "\n";
    }
}
echo "✅ Basic data inserted\n";

// Add some demo pets
$demoPets = [
    "INSERT IGNORE INTO pets (name, type_id, breed, age_years, age_months, gender, size, color, description, adoption_fee, is_featured) VALUES
    ('Buddy', 1, 'Golden Retriever', 2, 3, 'Male', 'Large', 'Golden', 'Friendly and energetic dog who loves to play fetch.', 250.00, 1),
    ('Luna', 1, 'Husky', 1, 8, 'Female', 'Large', 'Black and White', 'Beautiful Siberian Husky with striking blue eyes.', 300.00, 1),
    ('Whiskers', 2, 'Domestic Shorthair', 2, 0, 'Male', 'Medium', 'Orange Tabby', 'Friendly orange tabby who loves to sit in laps.', 100.00, 1),
    ('Mittens', 2, 'Persian', 1, 6, 'Female', 'Medium', 'White', 'Beautiful Persian cat with long, fluffy fur.', 150.00, 0),
    ('Hoppy', 3, 'Holland Lop', 1, 3, 'Male', 'Small', 'Brown', 'Adorable Holland Lop bunny with floppy ears.', 75.00, 0),
    ('Polly', 4, 'African Grey Parrot', 5, 0, 'Female', 'Medium', 'Gray', 'Very intelligent parrot who can mimic human speech.', 500.00, 1)"
];

foreach ($demoPets as $sql) {
    try {
        $pdo->exec($sql);
    } catch (PDOException $e) {
        echo "⚠️  Demo pet insertion warning: " . $e->getMessage() . "\n";
    }
}
echo "✅ Demo pets added\n";

// Create uploads directory
$uploadsDir = __DIR__ . '/assets/uploads';
if (!is_dir($uploadsDir)) {
    mkdir($uploadsDir, 0755, true);
    echo "✅ Uploads directory created\n";
} else {
    echo "✅ Uploads directory exists\n";
}

// Check data
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM pets");
    $petCount = $stmt->fetch()['count'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM admins");
    $adminCount = $stmt->fetch()['count'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM pet_types");
    $typeCount = $stmt->fetch()['count'];
    
    echo "\n📊 Database Status:\n";
    echo "   🐕 Pets: $petCount\n";
    echo "   👤 Admins: $adminCount\n";
    echo "   🏷️  Pet Types: $typeCount\n";
} catch (PDOException $e) {
    echo "⚠️  Could not check database status\n";
}

echo "\n🎉 Setup completed!\n\n";
echo "📋 Access URLs:\n";
echo "   🌐 Public Site: http://localhost/pet-adoption-cms/\n";
echo "   🔐 Admin Panel: http://localhost/pet-adoption-cms/admin/login.php\n";
echo "   👤 Login: admin / admin123\n";
echo "   🗄️  phpMyAdmin: http://localhost/phpmyadmin/\n\n";
echo "📝 Make sure XAMPP Apache and MySQL are running!\n"; 