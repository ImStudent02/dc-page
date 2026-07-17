<?php
// ============================================================
// DC Promotional Page — Front Controller (Router)
// ============================================================

// Secure path to the core folder
define('CORE_PATH', realpath(__DIR__ . '/core'));

if (!file_exists(CORE_PATH . '/config.php')) {
    die("System error: Core missing.");
}
require_once CORE_PATH . '/config.php';

// Get the requested route from the URL (set by .htaccess)
$route = isset($_GET['route']) ? $_GET['route'] : '';

// Fallback for local PHP dev server (which ignores .htaccess)
if (empty($route) && php_sapi_name() === 'cli-server') {
    // If testing locally, block sensitive files manually since .htaccess is ignored
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (strpos($uri, '.env') !== false || strpos($uri, 'core/') !== false) {
        header("HTTP/1.0 404 Not Found");
        require CORE_PATH . '/views/404.php';
        exit;
    }

    // Check if it's an existing static file (css, js, images)
    if (is_file(__DIR__ . $uri) && $uri !== '/index.php') {
        return false; // serve the requested resource as-is
    }

    $route = ltrim($uri, '/');
}

$route = rtrim($route, '/');

// -- Simple MVC Router --
switch ($route) {
    case '':
    case 'home':
        // -- Handle early-access form submission --
        $success_msg = "";
        $error_msg = "";

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"]) && $_POST["action"] === "early_access") {
            $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error_msg = "Please enter a valid email address.";
            } else {
                $db = get_db();
                if (!$db) {
                    $error_msg = "Service temporarily unavailable. Please try again later.";
                } else {
                    $email_hash = hash_email($email);
                    $ip_raw = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
                    $ip_hash = hash_ip($ip_raw);

                    $stmt = $db->prepare("SELECT id FROM early_access_queue WHERE email_hash = :hash LIMIT 1");
                    $stmt->execute(['hash' => $email_hash]);
                    $existing = $stmt->fetch();

                    if ($existing) {
                        $pos = get_queue_position($db, $email_hash);
                        $success_msg = "Your identity is already in the queue. We'll notify you when it's your turn.";
                        //$success_msg = "Your identity is already in the queue at position #{$pos}. We'll notify you when it's your turn.";

                    } else {
                        if (check_rate_limit($db, $ip_hash, 3, 60)) {
                            $error_msg = "Too many requests from your network. Please try again later.";
                        } else {
                            $encrypted = encrypt_email($email);
                            if ($encrypted === false) {
                                $error_msg = "Encryption service error. Please try again.";
                            } else {
                                try {
                                    $stmt = $db->prepare(
                                        "INSERT INTO early_access_queue (email_hash, email_encrypted, ip_hash, requested_at, status) 
                                         VALUES (:hash, :encrypted, :ip, NOW(), 'queued')"
                                    );
                                    $stmt->execute([
                                        'hash' => $email_hash,
                                        'encrypted' => $encrypted,
                                        'ip' => $ip_hash,
                                    ]);

                                    $pos = get_queue_position($db, $email_hash);
                                    $success_msg = "Successfully queued at position #{$pos}. Your email was double-encrypted (AES-256-CBC) and stored securely.";
                                } catch (PDOException $e) {
                                    error_log("DC Insert Error: " . $e->getMessage());
                                    $error_msg = "Could not process your request. Please try again.";
                                }
                            }
                        }
                    }
                }
            }
        }

        // Load the view
        require CORE_PATH . '/views/home.php';
        break;

    case 'cron-digest-weekly':
        // The cron logic was moved to core/cron.php
        require CORE_PATH . '/cron.php';
        break;

    default:
        header("HTTP/1.0 404 Not Found");
        require CORE_PATH . '/views/404.php';
        break;
}
