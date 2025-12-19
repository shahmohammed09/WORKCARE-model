<?php
include '../includes/db.php';

$phone = isset($_POST['phone']) ? $_POST['phone'] : '';
$phone = preg_replace('/\D/', '', $phone);

if (strlen($phone) !== 10) {
    die("Invalid phone number");
}

/* Remove old OTPs */
mysqli_query($conn, "DELETE FROM otps WHERE phone='$phone'");

/* Generate OTP */
$otp = (string) rand(1000, 9999);
$expiry = date("Y-m-d H:i:s", strtotime("+5 minutes"));

/* Insert OTP */
mysqli_query(
    $conn,
    "INSERT INTO otps (phone, otp, expires_at)
     VALUES ('$phone', '$otp', '$expiry')"
);

/* Redirect (TEST MODE) */
header("Location: verify.php?phone=$phone&otp=$otp");
exit;
