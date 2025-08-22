
<?php
// Suppress all errors/warnings/notices
error_reporting(0);
ini_set('display_errors', 0);
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once '../config.php';
header('Content-Type: application/json');

$device_id = '6899f40700b86ec985eb9867';
$api_key = '40d0c334-d297-4dfd-bb52-9ac92d76349e';
$textbee_url = "https://api.textbee.dev/api/v1/gateway/devices/$device_id/send-sms";

$phone = $_POST['phone'] ?? '';
if (!$phone) {
    echo json_encode(['status' => 'error', 'msg' => 'Phone number required.']);
    exit;
}
// Validate phone number format (should be E.164, e.g. +639XXXXXXXXX)
if (!preg_match('/^\+\d{10,15}$/', $phone)) {
    echo json_encode(['status' => 'error', 'msg' => 'Invalid phone number format. Use +639XXXXXXXXX.']);
    exit;
}

$otp = rand(100000, 999999);
$_SESSION['register_otp'] = $otp;
$_SESSION['register_phone'] = $phone;

$message = "Your OTP code is: $otp";
$payload = json_encode([
    'recipients' => [$phone],
    'message' => $message
]);

$ch = curl_init($textbee_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'x-api-key: ' . $api_key
]);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_code == 200 && strpos($response, 'PENDING') !== false) {
    echo json_encode(['status' => 'success', 'msg' => 'OTP sent.', 'otp' => $otp]);
    exit;
} else {
    echo json_encode(['status' => 'error', 'msg' => 'Failed to send OTP. Response: ' . $response]);
    exit;
}
