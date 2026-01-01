<?php
/**
 * Database Configuration
 *
 * INSTRUCTIONS FOR DREAMHOST:
 * 1. Create a MySQL database in the Dreamhost panel
 * 2. Note the database name, username, password, and hostname
 * 3. Copy this file to config.php
 * 4. Update the values below with your Dreamhost credentials
 */

// Dreamhost MySQL configuration
define('DB_HOST', 'mysql.yourdomain.com');  // Replace with your Dreamhost MySQL hostname
define('DB_NAME', 'your_database_name');    // Replace with your database name
define('DB_USER', 'your_db_username');      // Replace with your database username
define('DB_PASS', 'your_db_password');      // Replace with your database password
define('DB_CHARSET', 'utf8mb4');

// Application settings
define('APP_NAME', 'Qwirkle Score Tracker');
define('APP_VERSION', '1.0.0');

// Timezone
date_default_timezone_set('America/Chicago');

// Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
