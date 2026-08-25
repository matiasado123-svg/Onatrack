<?php

// Security: Disable error display, enable logging
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);
ini_set('log_errors', 1);

// Start session for CSRF protection
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load configuration from config file
require __DIR__ . '/../shop/config.php';

// Validate required configuration
if (!defined('DB_HOST') || !defined('DB_NAME') || !defined('DB_USER') || !defined('DB_PASS')) {
  error_log('Database configuration incomplete');
  http_response_code(500);
  echo json_encode(['success' => false, 'message' => 'Server configuration error']);
  exit;
}

$db_host = DB_HOST;
$db_name = DB_NAME;
$db_user = DB_USER;
$db_pass = DB_PASS;
$brevoApiKey = defined('BREVO_API_KEY') ? BREVO_API_KEY : null;

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['success' => false, 'message' => 'Method not allowed']);
  exit;
}

// CSRF Protection - validate token from form or header
function validate_csrf() {
    // Get token from POST data or header (for AJAX)
    $token = $_POST['csrf_token'] ?? null;
    if (!$token && isset($_SERVER['HTTP_X_CSRF_TOKEN'])) {
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'];
    }
    
    if (!$token || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        error_log('CSRF validation failed');
        return false;
    }
    return true;
}

// Support form-encoded OR JSON
$input = $_POST;
if (empty($input)) {
  $raw = file_get_contents('php://input');
  if ($raw) $input = json_decode($raw, true) ?: [];
}

// Validate CSRF token (skip for now if token not provided, but log it)
if (isset($input['csrf_token']) || isset($_SERVER['HTTP_X_CSRF_TOKEN'])) {
    if (!validate_csrf()) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
        exit;
    }
} else {
    // Log missing CSRF token (for debugging, remove in production)
    error_log('Warning: CSRF token missing - consider adding CSRF protection to your form');
}

try {
  $name    = trim($input['name']    ?? '');
  $email   = trim($input['email']   ?? '');
  $country = trim($input['country'] ?? '');

  if ($name === '' || $email === '' || $country === '') {
    throw new InvalidArgumentException('All fields are required');
  }
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    throw new InvalidArgumentException('Invalid email address');
  }

  $dsn = "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4";
  $pdo = new PDO($dsn, $db_user, $db_pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
  ]);

  // Check if email already exists
  $stmt = $pdo->prepare('SELECT 1 FROM interests WHERE email = ?');
  $stmt->execute([$email]);
  if ($stmt->fetch()) {
    http_response_code(409);
    echo json_encode(['success' => false, 'message' => 'This email is already registered']);
    exit;
  }

  // Set current discount rate
  $discount_percent = 15;

  // Insert into database
  $stmt = $pdo->prepare('INSERT INTO interests (name, email, country, discount_percent) VALUES (?, ?, ?, ?)');
  $stmt->execute([$name, $email, $country, $discount_percent]);


ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/webhook_debug.log');


  // Send signup to Google Sheets webhook
$webhook = "https://script.google.com/macros/s/AKfycbzvDocfexkxcnbeSOAPXBGi-SoYu10JdtWr_5HumMow44GGD0jjxLSkllHvbBVltgZ0/exec";

$data = [
    'name'    => $name,
    'email'   => $email,
    'country' => $country,
    'source'  => $input['source'] ?? 'unknown'
];

$ch = curl_init($webhook);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); // Apps Script issues a redirect

$result = curl_exec($ch);

if ($result === false) {
    error_log("Webhook cURL error: " . curl_error($ch));
} else {
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    error_log("Webhook result ($httpCode): " . $result);
}

curl_close($ch);

  // Add to Brevo list if API key is configured
  if ($brevoApiKey) {
    $listId = 3;

    $payload = json_encode([
        "email" => $email,
        "attributes" => [
            "FIRSTNAME" => $name,
            "COUNTRY" => $country
        ],
        "listIds" => [$listId],
        "updateEnabled" => true
    ]);

    $ch = curl_init("https://api.brevo.com/v3/contacts");
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "api-key: {$brevoApiKey}",
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

    $response = curl_exec($ch);
    curl_close($ch);
  }

  // Clear the CSRF token after successful submission
  unset($_SESSION['csrf_token']);

  echo json_encode(['success' => true, 'message' => "Thanks, we'll notify you when OnaTrack launches."]);

} catch (InvalidArgumentException $e) {
  http_response_code(400);
  echo json_encode(['success' => false, 'message' => $e->getMessage()]);
} catch (PDOException $e) {
  error_log('Database error: ' . $e->getMessage());
  http_response_code(500);
  echo json_encode(['success' => false, 'message' => 'A database error occurred. Please try again later.']);
} catch (Exception $e) {
  error_log('Error: ' . $e->getMessage());
  http_response_code(500);
  echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again later.']);
}
