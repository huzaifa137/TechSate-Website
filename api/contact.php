<?php
declare(strict_types=1);
/**
 * TechSate website contact endpoint (plain PHP 7.4+, no dependencies).
 * Accepts JSON or form-encoded POST: name, email, message (+ optional organisation, project, subject).
 * Protections: same-origin check, honeypot, fill-time check, per-IP rate limit, header-injection safe.
 */
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

function out(int $code, array $data): void { http_response_code($code); echo json_encode($data); exit; }

$cfg = require __DIR__ . '/config.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') out(405, ['ok' => false, 'error' => 'Method not allowed']);

// Same-origin check
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin !== '' && !in_array($origin, $cfg['allowed_origins'], true)) out(403, ['ok' => false, 'error' => 'Origin not allowed']);

// Parse body
$raw = file_get_contents('php://input');
$in = (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== false) ? (json_decode($raw ?: '[]', true) ?: []) : $_POST;

// Honeypot + fill-time
if (!empty($in['website'])) out(200, ['ok' => true]); // pretend success to bots
$ts = (int)($in['ts'] ?? 0);
if ($ts > 0 && (time() - intdiv($ts, 1000)) < (int)$cfg['min_fill_seconds']) out(429, ['ok' => false, 'error' => 'Please take a moment to complete the form.']);

// Clean + validate
$clean = static fn($v, int $max) => mb_substr(trim(preg_replace('/[\r\n\t]+/', ' ', (string)$v)), 0, $max);
$name = $clean($in['name'] ?? '', 120);
$email = $clean($in['email'] ?? '', 160);
$org = $clean($in['organisation'] ?? ($in['org'] ?? ''), 160);
$project = $clean($in['project'] ?? '', 160);
$subject = $clean($in['subject'] ?? 'Website enquiry', 160);
$message = mb_substr(trim((string)($in['message'] ?? '')), 0, 6000);

if ($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) out(422, ['ok' => false, 'error' => 'Please complete the required fields with a valid email.']);

// Rate limit (file based)
$dir = __DIR__ . '/storage';
if (!is_dir($dir)) @mkdir($dir, 0750, true);
$ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
$rl = $dir . '/rl_' . hash('sha256', $ip) . '.json';
$now = time();
$hits = is_file($rl) ? (json_decode((string)file_get_contents($rl), true) ?: []) : [];
$hits = array_values(array_filter($hits, static fn($t) => $t > $now - (int)$cfg['rate_window']));
if (count($hits) >= (int)$cfg['rate_limit']) out(429, ['ok' => false, 'error' => 'Too many enquiries. Please try again later.']);
$hits[] = $now;
@file_put_contents($rl, json_encode($hits), LOCK_EX);

// Compose
$body = "New enquiry from the TechSate website\n\n"
      . "Name: $name\nEmail: $email\nOrganisation: " . ($org ?: '-') . "\nInterest: " . ($project ?: '-') . "\n\n"
      . "Message:\n$message\n\n--\nIP: $ip\nTime: " . date('c') . "\n";
$headers = [
    'From: TechSate Website <' . $cfg['from'] . '>',
    'Reply-To: ' . $name . ' <' . $email . '>',
    'Content-Type: text/plain; charset=UTF-8',
    'X-Mailer: TechSate-Contact',
];
$sent = @mail($cfg['to'], $cfg['subject_prefix'] . ' ' . $subject, $body, implode("\r\n", $headers));

if (!empty($cfg['log_enquiries'])) {
    @file_put_contents($dir . '/enquiries.jsonl', json_encode(['t' => date('c'), 'name' => $name, 'email' => $email, 'org' => $org, 'project' => $project, 'message' => $message, 'mailed' => $sent]) . "\n", FILE_APPEND | LOCK_EX);
}
if (!$sent && empty($cfg['log_enquiries'])) out(500, ['ok' => false, 'error' => 'Unable to send right now.']);
out(200, ['ok' => true]);
