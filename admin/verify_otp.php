
<?php
// verify_otp.php
error_reporting(0);
ini_set('display_errors', 0);
session_start();
header('Content-Type: application/json');

$otp = $_POST['otp'] ?? '';
$fullname = $_POST['fullname'] ?? '';
$regname = $_POST['regname'] ?? '';
$course = $_POST['course'] ?? '';
$year_level = $_POST['year_level'] ?? '';
$phone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (!$otp || !$fullname || !$regname || !$course || !$year_level || !$phone || !$email || !$password) {
    echo json_encode(['status' => 'error', 'msg' => 'All fields are required.']);
    exit;
}

if (!isset($_SESSION['register_otp']) || !isset($_SESSION['register_phone'])) {
    echo json_encode(['status' => 'error', 'msg' => 'Session expired. Please register again.']);
    exit;
}

if ($otp != $_SESSION['register_otp'] || $phone != $_SESSION['register_phone']) {
    echo json_encode(['status' => 'error', 'msg' => 'Invalid OTP or phone number.']);
    exit;
}

require_once '../config.php';
// Split fullname into firstname and lastname
$names = explode(' ', trim($fullname));
$firstname = $names[0];
$lastname = isset($names[1]) ? $names[1] : '';
$middlename = NULL;
$avatar = NULL;
$last_login = NULL;
$date_updated = NULL;
// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$role = 3; // 3 = Student
// Insert user into database with all columns, handle NULLs and correct types
$stmt = $conn->prepare("INSERT INTO users (firstname, middlename, lastname, username, password, phone, email, course, year_level, avatar, last_login, date_added, date_updated, role) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?, ?)");
if ($stmt === false) {
    echo json_encode(['status' => 'error', 'msg' => 'Prepare failed: ' . $conn->error]);
    exit;
}
$stmt->bind_param(
    'sssssssssssssi',
    $firstname,
    $middlename,
    $lastname,
    $regname,
    $hashed_password,
    $phone,
    $email,
    $course,
    $year_level,
    $avatar,
    $last_login,
    $date_updated,
    $role
);
if ($stmt->execute()) {
    unset($_SESSION['register_otp'], $_SESSION['register_phone']);
    echo json_encode(['status' => 'success', 'msg' => 'Registration successful! You may now log in.']);
    exit;
} else {
    $errorMsg = $stmt->error ? $stmt->error : $conn->error;
    echo json_encode(['status' => 'error', 'msg' => 'Registration failed: ' . $errorMsg]);
    exit;
}
