<?php
// ============================================================
//  db.php — Database Connection
//  Edit DB_HOST, DB_NAME, DB_USER, DB_PASS before deploying
// ============================================================

define('DB_HOST', 'sql210.infinityfree.com');
define('DB_NAME', 'if0_41820550_food');
define('DB_USER', 'if0_41820550');
define('DB_PASS', 'wyujWh1tsG5dR6');
define('DB_CHAR', 'utf8mb4');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHAR,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    die(json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]));
}
