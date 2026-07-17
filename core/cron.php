<?php
// ============================================================
// DC Page — Weekly Digest Cron Script
// Sends admin email with new queue signups since last digest
// 
// USAGE: Call via external cron service (e.g. cron-job.org)
//   URL: https://dreamcommunication.42web.io/cron_digest.php?token=YOUR_CRON_TOKEN
//   Schedule: Once per week (Sunday midnight, etc.)
//
// NOTE: .htaccess blocks direct browser access.
//       Only works when called with correct ?token= parameter.
// ============================================================

// Load config (DB + env + encryption helpers)
require_once __DIR__ . '/config.php';

// -- Auth check: require valid cron token --
$provided_token = isset($_GET['token']) ? $_GET['token'] : '';
$expected_token = env('CRON_TOKEN', '');

if (empty($expected_token) || $provided_token !== $expected_token) {
    http_response_code(403);
    echo "Forbidden";
    exit;
}

// -- Get DB connection --
$db = get_db();
if (!$db) {
    http_response_code(500);
    echo "DB connection failed";
    exit;
}

// -- Fetch all entries not yet included in a digest --
$stmt = $db->prepare(
    "SELECT id, email_encrypted, requested_at, status 
     FROM early_access_queue 
     WHERE digest_notified = 0 
     ORDER BY requested_at ASC"
);
$stmt->execute();
$new_entries = $stmt->fetchAll();

$count = count($new_entries);

// -- If no new entries, skip sending --
if ($count === 0) {
    echo "No new entries since last digest. Nothing to send.";
    exit;
}

// -- Decrypt emails for the CSV attachment --
$csv_rows = [];
$csv_rows[] = ['#', 'Email', 'Requested At', 'Status']; // CSV header

foreach ($new_entries as $i => $entry) {
    $decrypted = decrypt_email($entry['email_encrypted']);
    $email_display = $decrypted ? $decrypted : '[decryption failed]';
    $csv_rows[] = [
        $i + 1,
        $email_display,
        $entry['requested_at'],
        $entry['status']
    ];
}

// -- Build CSV string --
$csv_content = '';
foreach ($csv_rows as $row) {
    $csv_content .= implode(',', array_map(function($field) {
        // Escape fields for CSV (wrap in quotes if contains comma)
        return '"' . str_replace('"', '""', $field) . '"';
    }, $row)) . "\r\n";
}

// -- Build email body (HTML) --
$total_in_queue = 0;
$stmt2 = $db->query("SELECT COUNT(*) as total FROM early_access_queue");
$row2 = $stmt2->fetch();
if ($row2) $total_in_queue = $row2['total'];

$date_range_start = $new_entries[0]['requested_at'];
$date_range_end = $new_entries[$count - 1]['requested_at'];

$html_body = "
<html>
<head><style>
    body { font-family: 'Segoe UI', sans-serif; background: #0a0e17; color: #e0e0e0; padding: 20px; }
    .container { max-width: 600px; margin: 0 auto; background: #111827; border-radius: 12px; padding: 30px; border: 1px solid #1e293b; }
    h1 { color: #00F0FF; font-size: 22px; margin-bottom: 5px; }
    h2 { color: #8A99AD; font-size: 14px; font-weight: 400; margin-bottom: 25px; }
    .stat { display: inline-block; background: rgba(0,240,255,0.08); border: 1px solid rgba(0,240,255,0.2); border-radius: 8px; padding: 15px 25px; margin: 5px; text-align: center; }
    .stat-num { font-size: 32px; font-weight: 700; color: #00F0FF; display: block; }
    .stat-label { font-size: 12px; color: #8A99AD; text-transform: uppercase; letter-spacing: 1px; }
    .footer { margin-top: 25px; font-size: 12px; color: #5C6B7F; text-align: center; }
    .note { background: rgba(57,255,20,0.08); border: 1px solid rgba(57,255,20,0.2); border-radius: 8px; padding: 12px 18px; margin-top: 20px; font-size: 13px; color: #39FF14; }
</style></head>
<body>
<div class='container'>
    <h1>DC Weekly Queue Digest</h1>
    <h2>{$date_range_start} — {$date_range_end}</h2>
    <div>
        <div class='stat'>
            <span class='stat-num'>{$count}</span>
            <span class='stat-label'>New This Week</span>
        </div>
        <div class='stat'>
            <span class='stat-num'>{$total_in_queue}</span>
            <span class='stat-label'>Total In Queue</span>
        </div>
    </div>
    <div class='note'>
        📎 CSV file attached with full email list of new signups.
    </div>
    <div class='footer'>
        Dream Communication Protocol Group — Automated Digest<br>
        This email was triggered by the weekly cron job.
    </div>
</div>
</body>
</html>";

// -- Send email with CSV attachment --
$to = env('CONTACT_EMAIL', 'dcprotocoldevgroup@gmail.com');
$subject = "DC Queue Digest — {$count} New Signups";

// Build multipart MIME email with CSV attachment
$boundary = md5(time());
$filename = "dc_queue_new_signups_" . date('Y-m-d') . ".csv";

$headers = "From: noreply@dreamcommunication.42web.io\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: multipart/mixed; boundary=\"{$boundary}\"\r\n";

// Email body parts
$body = "--{$boundary}\r\n";
$body .= "Content-Type: text/html; charset=UTF-8\r\n";
$body .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
$body .= $html_body . "\r\n\r\n";

// CSV attachment part
$body .= "--{$boundary}\r\n";
$body .= "Content-Type: text/csv; name=\"{$filename}\"\r\n";
$body .= "Content-Disposition: attachment; filename=\"{$filename}\"\r\n";
$body .= "Content-Transfer-Encoding: base64\r\n\r\n";
$body .= chunk_split(base64_encode($csv_content)) . "\r\n";

$body .= "--{$boundary}--";

// Send the email
$sent = mail($to, $subject, $body, $headers);

if ($sent) {
    // Mark all these entries as digest-notified
    $ids = array_column($new_entries, 'id');
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $update = $db->prepare(
        "UPDATE early_access_queue SET digest_notified = 1 WHERE id IN ({$placeholders})"
    );
    $update->execute($ids);

    echo "Digest sent successfully. {$count} new entries reported. IDs marked as notified.";
} else {
    echo "Failed to send digest email. Check server mail configuration.";
}
