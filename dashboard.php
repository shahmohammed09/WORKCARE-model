<!DOCTYPE html>
<html>
<head>
  <title>Customer Dashboard | WORKCARE</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body style="margin:0;font-family:Arial;background:#f4f6f8">

<!-- HEADER -->
<header style="
  background:#0f172a;
  color:#fff;
  padding:15px 20px;
  display:flex;
  justify-content:space-between;
  align-items:center;
">
  <h2 style="margin:0">WORKCARE</h2>
  <a href="../index.php"
     style="color:#fff;text-decoration:none;font-size:14px">
    Logout
  </a>
</header>

<!-- MAIN -->
<div style="padding:20px">

  <!-- SERVICES -->
  <h3>Select a Service</h3>

  <div style="
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(120px,1fr));
    gap:15px;
    margin-bottom:25px;
  ">

    <div style="background:#fff;padding:15px;border-radius:10px;text-align:center">
      🔌<br>Electrician
    </div>

    <div style="background:#fff;padding:15px;border-radius:10px;text-align:center">
      🚰<br>Plumber
    </div>

    <div style="background:#fff;padding:15px;border-radius:10px;text-align:center">
      🛠️<br>Mechanic
    </div>

    <div style="background:#fff;padding:15px;border-radius:10px;text-align:center">
      ❄️<br>AC Repair
    </div>

  </div>

  <!-- MAP -->
  <h3>Nearby Shops</h3>

  <div style="
    background:#d1d5db;
    height:220px;
    border-radius:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    margin-bottom:20px;
  ">
    <b>Map View (Like Ola/Uber)</b>
  </div>

  <!-- SHOPS LIST -->
  <div style="background:#fff;padding:15px;border-radius:12px;margin-bottom:10px">
    <b>PowerFix Electricals</b><br>
    ⭐ 4.5 • 1.2 km away
  </div>

  <div style="background:#fff;padding:15px;border-radius:12px;margin-bottom:10px">
    <b>QuickPlumb Services</b><br>
    ⭐ 4.2 • 2.0 km away
  </div>

</div>

</body>
</html>
