<!DOCTYPE html>
<html>
<head>
  <title>Shop Registration | WORKCARE</title>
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

<!-- Back to home -->
<div style="position:fixed;top:20px;left:20px">
  <a href="../index.php"
     style="background:#1e40af;color:#fff;
            padding:10px 15px;
            text-decoration:none;
            border-radius:8px;">
    Home
  </a>
</div>

<!-- Registration Card -->
<div style="
  background:#ffffff;
  color:#000;
  padding:30px;
  width:360px;
  border-radius:12px;
">

  <h2 style="text-align:center;margin-top:0">
    Register Your Shop
  </h2>

  <form action="dashboard.php">

    <input type="text" placeholder="Shop Name" required
           style="width:100%;padding:12px;margin:10px 0">

    <input type="text" placeholder="Owner Name" required
           style="width:100%;padding:12px;margin:10px 0">

    <input type="text" placeholder="Mobile Number" required
           style="width:100%;padding:12px;margin:10px 0">

    <select required
            style="width:100%;padding:12px;margin:10px 0">
      <option value="">Select Service Type</option>
      <option>Electrician</option>
      <option>Plumber</option>
      <option>Mechanic</option>
    </select>

    <textarea placeholder="Shop Address" required
              style="width:100%;padding:12px;margin:10px 0"></textarea>

    <button type="submit"
            style="
              width:100%;
              padding:12px;
              background:#22c55e;
              border:none;
              font-size:16px;
              border-radius:6px;
              cursor:pointer;">
      Register Shop
    </button>

  </form>
</div>

</body>
</html>
