<?php
/**
 * Test Database Connection Script
 */

// Include configuration
require_once 'app/config/config.php';
require_once 'app/core/Database.php';

echo "<h2>Database Connection Test</h2>";

try {
    // Test basic connection
    $db = new Database();
    echo "✅ Database connection successful!<br>";
    
    // Test if kontak table exists
    $db->query("SHOW TABLES LIKE 'kontak'");
    $result = $db->single();
    
    if ($result) {
        echo "✅ Table 'kontak' exists!<br>";
        
        // Test inserting a record
        $testData = [
            'nama' => 'Test User ' . date('Y-m-d H:i:s'),
            'email' => 'test@example.com',
            'telepon' => '1234567890',
            'subjek' => 'Test Subject',
            'pesan' => 'This is a test message to verify database functionality.',
            'ip' => '127.0.0.1'
        ];
        
        $query = "INSERT INTO kontak (nama, email, telepon, subjek, pesan, status, created_at, ip_address) 
                  VALUES (:nama, :email, :telepon, :subjek, :pesan, 'unread', NOW(), :ip)";
        
        $db->query($query);
        $db->bind(':nama', $testData['nama']);
        $db->bind(':email', $testData['email']);
        $db->bind(':telepon', $testData['telepon']);
        $db->bind(':subjek', $testData['subjek']);
        $db->bind(':pesan', $testData['pesan']);
        $db->bind(':ip', $testData['ip']);
        
        $insertResult = $db->execute();
        
        if ($insertResult) {
            echo "✅ Test record inserted successfully!<br>";
            
            // Count total records
            $db->query("SELECT COUNT(*) as total FROM kontak");
            $count = $db->single();
            echo "📊 Total records in kontak table: " . $count['total'] . "<br>";
            
        } else {
            echo "❌ Failed to insert test record!<br>";
        }
        
    } else {
        echo "❌ Table 'kontak' does not exist!<br>";
        echo "🔧 Creating table...<br>";
        
        $createTableQuery = "CREATE TABLE `kontak` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `nama` varchar(100) NOT NULL,
            `email` varchar(100) NOT NULL,
            `telepon` varchar(20) DEFAULT NULL,
            `subjek` varchar(200) NOT NULL,
            `pesan` text NOT NULL,
            `status` enum('unread','read','replied','archived') DEFAULT 'unread',
            `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            `ip_address` varchar(45) DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `idx_status` (`status`),
            KEY `idx_created_at` (`created_at`),
            KEY `idx_email` (`email`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        
        $db->query($createTableQuery);
        $createResult = $db->execute();
        
        if ($createResult) {
            echo "✅ Table 'kontak' created successfully!<br>";
        } else {
            echo "❌ Failed to create table 'kontak'!<br>";
        }
    }
    
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
}

echo "<br><hr><br>";
echo "🔗 <a href='debug_form.html'>Test Contact Form</a><br>";
echo "🔗 <a href='public/kontak'>Go to Contact Page</a><br>";
echo "🔗 <a href='public/admin/kontak'>Go to Admin Panel</a><br>";
?>
