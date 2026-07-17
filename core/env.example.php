<?php
// ============================================================
// DC Environment Configuration — EXAMPLE TEMPLATE
// Rename this file to `env.php` and fill in your actual credentials.
// ============================================================

// Prevent direct access via browser just in case
if ($_SERVER['SCRIPT_FILENAME'] === __FILE__) {
    header("HTTP/1.0 404 Not Found");
    exit;
}

return [
    // --- MySQL Database Configuration ---
    'DB_HOST' => 'localhost',
    'DB_PORT' => '3306',
    'DB_NAME' => 'your_database_name',
    'DB_USER' => 'your_database_user',
    'DB_PASS' => 'your_database_password',

    // --- Double AES-256-CBC Encryption Keys ---
    // Must be secure random 64-character hex strings (32 bytes)
    'ENCRYPTION_KEY_1' => 'your_first_64_character_hex_encryption_key_here',
    'ENCRYPTION_KEY_2' => 'your_second_64_character_hex_encryption_key_here',

    // --- Contact & Notifications ---
    'CONTACT_EMAIL' => 'admin@example.com',

    // --- Cron Digest Secret Token ---
    // Random token used to authenticate the cron_digest.php endpoint
    // Use in URL: /cron-digest-weekly?token=your_cron_token_here
    'CRON_TOKEN' => 'your_cron_token_here'
];
