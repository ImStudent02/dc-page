<?php
// ============================================================
// DC Page — Core Configuration
// Loads env.php, connects MySQL, provides encryption helpers
// ============================================================

// Prevent direct access via browser
if ($_SERVER['SCRIPT_FILENAME'] === __FILE__) {
    header("HTTP/1.0 404 Not Found");
    exit;
}

// -- Helper to grab env values safely --
function env($key, $default = null) {
    static $config = null;
    if ($config === null) {
        $path = __DIR__ . '/env.php';
        if (file_exists($path)) {
            $config = require $path;
        } else {
            $config = [];
        }
    }
    return isset($config[$key]) ? $config[$key] : $default;
}

// -- MySQL PDO Connection --
function get_db() {
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    $host = env('DB_HOST', 'localhost');
    $port = env('DB_PORT', '3306');
    $name = env('DB_NAME', '');
    $user = env('DB_USER', '');
    $pass = env('DB_PASS', '');

    try {
        $dsn = "mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4";
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $e) {
        // Don't leak DB errors to user
        error_log("DC DB Connection Error: " . $e->getMessage());
        return null;
    }

    return $pdo;
}

// -- Auto-create table if not exists --
function ensure_table() {
    $db = get_db();
    if (!$db) return false;

    $sql = "CREATE TABLE IF NOT EXISTS early_access_queue (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email_hash VARCHAR(64) NOT NULL UNIQUE COMMENT 'SHA-256 hash for dedup',
        email_encrypted TEXT NOT NULL COMMENT 'Double AES-256-CBC encrypted email',
        ip_hash VARCHAR(64) DEFAULT NULL COMMENT 'SHA-256 of IP for rate limit',
        requested_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        status ENUM('queued','invited','rejected') DEFAULT 'queued',
        invited_at DATETIME DEFAULT NULL,
        digest_notified TINYINT(1) DEFAULT 0 COMMENT 'Flag: included in weekly digest',
        INDEX idx_status (status),
        INDEX idx_digest (digest_notified),
        INDEX idx_requested (requested_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

    try {
        $db->exec($sql);
        return true;
    } catch (PDOException $e) {
        error_log("DC Table Creation Error: " . $e->getMessage());
        return false;
    }
}

// ============================================================
// Double AES-256-CBC Encryption (2 rounds, 2 keys)
// Round 1: encrypt raw email with KEY_1
// Round 2: encrypt result with KEY_2
// ============================================================

function encrypt_email($plaintext) {
    $key1 = hex2bin(env('ENCRYPTION_KEY_1', ''));
    $key2 = hex2bin(env('ENCRYPTION_KEY_2', ''));
    if (empty($key1) || empty($key2)) return false;

    // Round 1 — encrypt with key 1
    $cipher = 'aes-256-cbc';
    $iv1 = openssl_random_pseudo_bytes(16);
    $encrypted1 = openssl_encrypt($plaintext, $cipher, $key1, OPENSSL_RAW_DATA, $iv1);
    if ($encrypted1 === false) return false;
    // Pack as iv + ciphertext, then base64
    $packed1 = base64_encode($iv1 . $encrypted1);

    // Round 2 — encrypt the base64 string with key 2
    $iv2 = openssl_random_pseudo_bytes(16);
    $encrypted2 = openssl_encrypt($packed1, $cipher, $key2, OPENSSL_RAW_DATA, $iv2);
    if ($encrypted2 === false) return false;
    // Final output: base64(iv2 + ciphertext2)
    return base64_encode($iv2 . $encrypted2);
}

function decrypt_email($ciphertext) {
    $key1 = hex2bin(env('ENCRYPTION_KEY_1', ''));
    $key2 = hex2bin(env('ENCRYPTION_KEY_2', ''));
    if (empty($key1) || empty($key2)) return false;

    $cipher = 'aes-256-cbc';

    // Round 2 reverse — decrypt outer layer with key 2
    $raw2 = base64_decode($ciphertext);
    if ($raw2 === false || strlen($raw2) < 17) return false;
    $iv2 = substr($raw2, 0, 16);
    $enc2 = substr($raw2, 16);
    $packed1 = openssl_decrypt($enc2, $cipher, $key2, OPENSSL_RAW_DATA, $iv2);
    if ($packed1 === false) return false;

    // Round 1 reverse — decrypt inner layer with key 1
    $raw1 = base64_decode($packed1);
    if ($raw1 === false || strlen($raw1) < 17) return false;
    $iv1 = substr($raw1, 0, 16);
    $enc1 = substr($raw1, 16);
    $plaintext = openssl_decrypt($enc1, $cipher, $key1, OPENSSL_RAW_DATA, $iv1);

    return $plaintext;
}

// -- Hash helpers --
function hash_email($email) {
    return hash('sha256', strtolower(trim($email)));
}

function hash_ip($ip) {
    return hash('sha256', $ip . env('ENCRYPTION_KEY_1', ''));
}

// -- Rate limiting: check IP submissions in last hour --
function check_rate_limit($db, $ip_hash, $max = 3, $window_minutes = 60) {
    $stmt = $db->prepare(
        "SELECT COUNT(*) as cnt FROM early_access_queue 
         WHERE ip_hash = :ip AND requested_at > DATE_SUB(NOW(), INTERVAL :window MINUTE)"
    );
    $stmt->execute(['ip' => $ip_hash, 'window' => $window_minutes]);
    $row = $stmt->fetch();
    return ($row && $row['cnt'] >= $max);
}

// -- Get queue position for an email hash --
function get_queue_position($db, $email_hash) {
    $stmt = $db->prepare(
        "SELECT COUNT(*) as pos FROM early_access_queue 
         WHERE id <= (SELECT id FROM early_access_queue WHERE email_hash = :hash LIMIT 1)"
    );
    $stmt->execute(['hash' => $email_hash]);
    $row = $stmt->fetch();
    return $row ? (int)$row['pos'] : 0;
}

// -- Set secure response headers --
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');

// Auto-create table on first load
ensure_table();
