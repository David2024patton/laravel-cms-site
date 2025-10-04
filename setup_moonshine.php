<?php

/**
 * MoonShine Setup Script
 * This script will create the necessary database tables and admin user
 * when PHP extensions are not available for normal Laravel migrations.
 */

// Database configuration
$host = 'srv768.hostgr.io';
$port = 3306;
$database = 'u269861438_PPC';
$username = 'u269861438_admins';
$password = 'Wildcats@4113';

try {
    // Connect to MySQL using MySQLi since PDO_MySQL might not be available
    $mysqli = new mysqli($host, $username, $password, $database, $port);
    
    if ($mysqli->connect_error) {
        die('Connection failed: ' . $mysqli->connect_error);
    }
    
    echo "Connected to MySQL database successfully!\n";
    
    // Create migrations table
    $migrations_sql = "
    CREATE TABLE IF NOT EXISTS `migrations` (
        `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
        `migration` varchar(255) NOT NULL,
        `batch` int(11) NOT NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    
    if ($mysqli->query($migrations_sql)) {
        echo "Migrations table created successfully!\n";
    }
    
    // Create users table (for MoonShine admin)
    $users_sql = "
    CREATE TABLE IF NOT EXISTS `users` (
        `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        `name` varchar(255) NOT NULL,
        `email` varchar(255) NOT NULL,
        `email_verified_at` timestamp NULL DEFAULT NULL,
        `password` varchar(255) NOT NULL,
        `remember_token` varchar(100) DEFAULT NULL,
        `created_at` timestamp NULL DEFAULT NULL,
        `updated_at` timestamp NULL DEFAULT NULL,
        `is_admin` tinyint(1) NOT NULL DEFAULT '0',
        PRIMARY KEY (`id`),
        UNIQUE KEY `users_email_unique` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    
    if ($mysqli->query($users_sql)) {
        echo "Users table created successfully!\n";
    }
    
    // Create blogs table
    $blogs_sql = "
    CREATE TABLE IF NOT EXISTS `blogs` (
        `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        `title` varchar(255) NOT NULL,
        `slug` varchar(255) NOT NULL,
        `excerpt` text DEFAULT NULL,
        `content` longtext NOT NULL,
        `featured_image` varchar(255) DEFAULT NULL,
        `category` varchar(255) DEFAULT NULL,
        `tags` json DEFAULT NULL,
        `is_published` tinyint(1) NOT NULL DEFAULT '0',
        `published_at` timestamp NULL DEFAULT NULL,
        `meta_title` varchar(255) DEFAULT NULL,
        `meta_description` text DEFAULT NULL,
        `created_at` timestamp NULL DEFAULT NULL,
        `updated_at` timestamp NULL DEFAULT NULL,
        PRIMARY KEY (`id`),
        UNIQUE KEY `blogs_slug_unique` (`slug`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    
    if ($mysqli->query($blogs_sql)) {
        echo "Blogs table created successfully!\n";
    }
    
    // Create pages table
    $pages_sql = "
    CREATE TABLE IF NOT EXISTS `pages` (
        `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        `title` varchar(255) NOT NULL,
        `slug` varchar(255) NOT NULL,
        `content` longtext NOT NULL,
        `template` varchar(255) NOT NULL DEFAULT 'default',
        `is_active` tinyint(1) NOT NULL DEFAULT '1',
        `meta_title` varchar(255) DEFAULT NULL,
        `meta_description` text DEFAULT NULL,
        `custom_fields` json DEFAULT NULL,
        `created_at` timestamp NULL DEFAULT NULL,
        `updated_at` timestamp NULL DEFAULT NULL,
        PRIMARY KEY (`id`),
        UNIQUE KEY `pages_slug_unique` (`slug`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    
    if ($mysqli->query($pages_sql)) {
        echo "Pages table created successfully!\n";
    }
    
    // Create cache table
    $cache_sql = "
    CREATE TABLE IF NOT EXISTS `cache` (
        `key` varchar(255) NOT NULL,
        `value` mediumtext NOT NULL,
        `expiration` int(11) NOT NULL,
        PRIMARY KEY (`key`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    
    if ($mysqli->query($cache_sql)) {
        echo "Cache table created successfully!\n";
    }
    
    // Create cache_locks table
    $cache_locks_sql = "
    CREATE TABLE IF NOT EXISTS `cache_locks` (
        `key` varchar(255) NOT NULL,
        `owner` varchar(255) NOT NULL,
        `expiration` int(11) NOT NULL,
        PRIMARY KEY (`key`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    
    if ($mysqli->query($cache_locks_sql)) {
        echo "Cache locks table created successfully!\n";
    }
    
    // Create jobs table
    $jobs_sql = "
    CREATE TABLE IF NOT EXISTS `jobs` (
        `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        `queue` varchar(255) NOT NULL,
        `payload` longtext NOT NULL,
        `attempts` tinyint(3) unsigned NOT NULL,
        `reserved_at` int(10) unsigned DEFAULT NULL,
        `available_at` int(10) unsigned NOT NULL,
        `created_at` int(10) unsigned NOT NULL,
        PRIMARY KEY (`id`),
        KEY `jobs_queue_index` (`queue`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    
    if ($mysqli->query($jobs_sql)) {
        echo "Jobs table created successfully!\n";
    }
    
    // Create admin user
    $admin_email = 'admin@patriotpestcontrol.com';
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $admin_name = 'Admin User';
    
    // Check if admin user already exists
    $check_user = $mysqli->prepare("SELECT id FROM users WHERE email = ?");
    $check_user->bind_param("s", $admin_email);
    $check_user->execute();
    $result = $check_user->get_result();
    
    if ($result->num_rows == 0) {
        // Create admin user
        $insert_user = $mysqli->prepare("INSERT INTO users (name, email, password, is_admin, created_at, updated_at) VALUES (?, ?, ?, 1, NOW(), NOW())");
        $insert_user->bind_param("sss", $admin_name, $admin_email, $admin_password);
        
        if ($insert_user->execute()) {
            echo "Admin user created successfully!\n";
            echo "Email: $admin_email\n";
            echo "Password: admin123\n";
        } else {
            echo "Error creating admin user: " . $insert_user->error . "\n";
        }
    } else {
        echo "Admin user already exists!\n";
    }
    
    // Insert migration records
    $migrations = [
        '0001_01_01_000000_create_users_table',
        '0001_01_01_000001_create_cache_table', 
        '0001_01_01_000002_create_jobs_table',
        '2023_09_29_000000_add_is_admin_to_users_table',
        '2025_09_29_171740_create_blogs_table',
        '2025_09_29_172112_create_pages_table'
    ];
    
    foreach ($migrations as $migration) {
        $check_migration = $mysqli->prepare("SELECT id FROM migrations WHERE migration = ?");
        $check_migration->bind_param("s", $migration);
        $check_migration->execute();
        $result = $check_migration->get_result();
        
        if ($result->num_rows == 0) {
            $insert_migration = $mysqli->prepare("INSERT INTO migrations (migration, batch) VALUES (?, 1)");
            $insert_migration->bind_param("s", $migration);
            $insert_migration->execute();
        }
    }
    
    echo "Migration records inserted successfully!\n";
    echo "\n=== SETUP COMPLETE ===\n";
    echo "You can now access the MoonShine admin panel at: http://localhost:8181/admin\n";
    echo "Login with: admin@patriotpestcontrol.com / admin123\n";
    
    $mysqli->close();
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
