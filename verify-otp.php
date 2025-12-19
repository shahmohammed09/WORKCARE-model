<?php
include '../includes/db.php';
session_start();

$phone = $_POST['phone'] ?? '';
$otp   = $_POST['otp'] ?? '';

$phone = preg_replace('/\D/', '', $phone);
$otp   = trim($otp);

if ($phone === '' || $otp === '') {
    die("Invalid request");
}

/* Verify OTP */
$result = mysqli_query(
    $conn,
    "SELECT id FROM otps
     WHERE phone='$phone'
       AND otp='$otp'
       AND expires_at >= NOW()
     LIMIT 1"
);

if (mysqli_num_rows($result) === 0) {
    die("Invalid or expired OTP");
}

/* Create or fetch customer */
$userCheck = mysqli_query(
    $conn,
    "SELECT id FROM users WHERE phone='$phone' AND role='customer'"
);

if (mysqli_num_rows($userCheck) === 0) {
    mysqli_query(
        $conn,
        "INSERT INTO users (phone, role, auth_type)
         VALUES ('$phone','customer','otp')"
    );
    $userId = mysqli_insert_id($conn);

    mysqli_query(
        $conn,
        "INSERT INTO wallets (user_id, balance)
         VALUES ($userId, 0)"
    );
} else {
    $u = mysqli_fetch_assoc($userCheck);
    $userId = $u['id'];
}

/* Cleanup OTP */
mysqli_query($conn, "DELETE FROM otps WHERE phone='$phone'");

/* Login */
$_SESSION['user_id'] = $userId;
$_SESSION['role'] = 'customer';

header("Location: dashboard.php");
exit;
