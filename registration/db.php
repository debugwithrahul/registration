<?php
/**
 * Database connection and automatic schema initialization for XAMPP MySQL.
 */

$db_host = getenv('DB_HOST') ?: 'localhost';
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$db_name = getenv('DB_NAME') ?: 'registration_db';
$db_port = (int) (getenv('DB_PORT') ?: 3307);

/**
 * Returns an active mysqli connection with the database and table initialized.
 *
 * @throws mysqli_sql_exception When connection or schema setup fails.
 */
function get_db_connection(): mysqli {
    global $db_host, $db_user, $db_pass, $db_name, $db_port;

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $conn = new mysqli($db_host, $db_user, $db_pass, '', $db_port);
    $conn->set_charset('utf8mb4');

    // Create DB automatically on local XAMPP; managed cloud DBs usually pre-create it
    try {
        $conn->query("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    } catch (mysqli_sql_exception $e) {
        // Ignore if user lacks CREATE DATABASE privilege on shared/cloud hosting
    }
    $conn->select_db($db_name);

    $create_table_sql = "
        CREATE TABLE IF NOT EXISTS registrations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            ref_id VARCHAR(32) NOT NULL UNIQUE,
            name VARCHAR(100) NOT NULL,
            dob DATE NOT NULL,
            gender VARCHAR(30) NOT NULL,
            blood_group VARCHAR(10) NOT NULL,
            nationality VARCHAR(60) NOT NULL,
            category VARCHAR(30) NOT NULL,
            usn VARCHAR(20) NOT NULL,
            admission_type VARCHAR(30) NOT NULL,
            course VARCHAR(20) NOT NULL,
            semester VARCHAR(20) NOT NULL,
            academic_year VARCHAR(30) NOT NULL,
            prev_percentage DECIMAL(5,2) NOT NULL,
            email VARCHAR(120) NOT NULL,
            mobile VARCHAR(15) NOT NULL,
            state VARCHAR(80) NOT NULL,
            pincode VARCHAR(10) NOT NULL,
            address TEXT NOT NULL,
            guardian_name VARCHAR(100) NOT NULL,
            guardian_relation VARCHAR(40) NOT NULL,
            guardian_mobile VARCHAR(15) NOT NULL,
            guardian_occupation VARCHAR(100) DEFAULT '',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";
    $conn->query($create_table_sql);

    return $conn;
}
