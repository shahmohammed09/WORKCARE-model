<!DOCTYPE html>
<html>
<head>
  <title>Customer Login | WORKCARE</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body style="
  margin:0;
  font-family:Arial, sans-serif;
  background:#0f172a;
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
">

<!-- Shop registration link -->
<div style="position:fixed;top:20px;right:20px">
  <a href="../shop/register.php"
     style="background:#22c55e;color:#000;
            padding:10px 15px;
            text-decoration:none;
            border-radius:8px;
            font-weight:bold;">
    Register Your Shop
  </a>
</div>

<!-- Login Card -->
<div style="
  background:#ffffff;
  color:#000;
  padding:30px;
  width:320px;
  border-radius:12px;
  text-align:center;
">

  <h2 style="margin-top:0">Customer Login</h2>
  <p style="font-size:14px;color:#555">
    Login with your mobile number
  </p>

  <form action="dashboard.php">
    <input
      type="text"
      placeholder="Enter mobile number"
      style="
        width:100%;
        padding:12px;
        margin:15px 0;
        font-size:16px;
      "
      required
    >

    <button
      type="submit"
      style="
        width:100%;
        padding:12px;
        background:#1e40af;
        color:#fff;
        border:none;
        font-size:16px;
        border-radius:6px;
        cursor:pointer;
      ">
      Continue
    </button>
  </form>

</div>

</body>
</html>
