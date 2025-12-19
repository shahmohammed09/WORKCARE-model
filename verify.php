<?php
$phone = $_GET['phone'] ?? '';
$testOtp = $_GET['otp'] ?? '';
if (!$phone) die("Invalid access");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Verify OTP | WORKCARE</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="font-family:Arial;background:#0f172a;color:#fff;height:100vh;display:flex;align-items:center;justify-content:center">

<div style="background:#fff;color:#000;padding:30px;border-radius:12px;width:320px;text-align:center">
  <h2>Verify OTP</h2>

  <!-- TEST MODE OTP -->
  <p style="color:green"><b>TEST OTP:</b> <?= $testOtp ?></p>

  <form method="POST" action="verify-otp.php">
    <input type="hidden" name="phone" value="<?= $phone ?>">
    <input
      type="text"
      name="otp"
      maxlength="4"
      placeholder="Enter OTP"
      required
      style="width:100%;padding:12px;margin:15px 0;text-align:center"
    >
    <button style="width:100%;padding:12px;background:#1e40af;color:#fff;border:none">
      Verify
    </button>
  </form>
</div>

</body>
</html>
