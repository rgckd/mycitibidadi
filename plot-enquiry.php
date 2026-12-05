<?php
/**
 * Sell / Buy plot enquiry handler (the "Contact MCOA" form on every page).
 * Called via fetch() from assets/js/mcoa-promo.js; responds with JSON.
 */

require_once 'includes/security.php';
require_once 'includes/mailer.php';

setSecurityHeaders();
header('Content-Type: application/json');
header('Cache-Control: no-store');

function respond($ok, $error = '') {
    echo json_encode($ok ? ['ok' => true] : ['ok' => false, 'error' => $error]);
    exit;
}

/** Trim, strip control characters (keeping newlines if allowed) and cap length. */
function cleanField($key, $maxLength, $multiline = false) {
    $value = isset($_POST[$key]) ? trim((string) $_POST[$key]) : '';
    $pattern = $multiline ? '/[\x00-\x09\x0B\x0C\x0E-\x1F\x7F]/u' : '/[\x00-\x1F\x7F]/u';
    $value = (string) preg_replace($pattern, '', $value);
    // UTF-8 safe truncation without depending on mbstring
    preg_match('/^.{0,' . (int) $maxLength . '}/su', $value, $m);
    return $m[0] ?? '';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    respond(false, 'Invalid request.');
}

if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
    respond(false, 'Your session expired. Please reload the page and try again.');
}

// Honeypot: real visitors never see or fill this field
if (!empty($_POST['website'])) {
    respond(true);
}

$type     = cleanField('type', 10);
$name     = cleanField('name', 100);
$phone    = sanitizePhone(cleanField('phone', 20));
$phase    = cleanField('phase', 10);
$rate     = cleanField('rate', 10);
$comments = cleanField('comments', 2000, true);

if (!in_array($type, ['sell', 'buy'], true)) {
    respond(false, 'Please choose whether you want to sell or buy.');
}
$validPhases = $type === 'sell' ? ['1', '2'] : ['1', '2', 'any'];
if ($name === '' || !in_array($phase, $validPhases, true)) {
    respond(false, 'Please fill in all required fields.');
}
if (strlen(preg_replace('/\D/', '', $phone)) < 10) {
    respond(false, 'Please enter a valid phone number.');
}
if (!ctype_digit($rate) || (int) $rate < 1 || (int) $rate > 1000000) {
    respond(false, 'Please enter the price per sq ft as a number.');
}

$phaseLabel = $phase === 'any' ? 'Either phase' : 'Phase ' . $phase;
$rateLabel  = 'Rs. ' . number_format((int) $rate) . ' per sq ft';

if ($type === 'sell') {
    $siteNumber = cleanField('site_number', 50);
    if ($siteNumber === '') {
        respond(false, 'Please enter your site number.');
    }
    $subject = "Plot enquiry - SELL - {$phaseLabel}, Site {$siteNumber}";
    $body  = "A site owner wants to SELL their plot.\n\n";
    $body .= "Name (registered): {$name}\n";
    $body .= "Phone: {$phone}\n";
    $body .= "Phase: {$phaseLabel}\n";
    $body .= "Site number: {$siteNumber}\n";
    $body .= "Expected price: {$rateLabel}\n";
} else {
    $location = cleanField('location', 100);
    if ($location === '') {
        respond(false, 'Please enter your location.');
    }
    $subject = "Plot enquiry - BUY - {$phaseLabel}, {$rateLabel}";
    $body  = "Someone wants to BUY a plot.\n\n";
    $body .= "Name: {$name}\n";
    $body .= "Phone: {$phone}\n";
    $body .= "Location: {$location}\n";
    $body .= "Preferred phase: {$phaseLabel}\n";
    $body .= "Budget: {$rateLabel}\n";
}

// Count only valid submissions towards the rate limit
$clientIP = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
if (isRateLimited('plot-enquiry:' . $clientIP, 3, 300)) {
    respond(false, 'Too many submissions. Please wait a few minutes and try again.');
}

$body .= "\nComments:\n" . ($comments !== '' ? $comments : '(none)') . "\n";
$body .= "\n---\nSubmission Details:\n";
$body .= "IP: {$clientIP}\n";
$body .= "Page: " . cleanField('page', 200) . "\n";
$body .= "Date: " . date('Y-m-d H:i:s') . "\n";

if (sendSiteMail($subject, $body)) {
    respond(true);
}
respond(false, 'We could not send your request right now. Please try again later or call +91 9900742192.');
