<?php ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Request Demo | SmartLMS</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- Theme Styles -->
<link rel="stylesheet" href="../assets/css/themes.css">

<style>
/* ================= RESET ================= */
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:'Inter',sans-serif;
}
body{
  background:var(--bg);
  color:var(--text);
  line-height:1.6;
  transition: background 0.5s ease, color 0.5s ease;
}
a{text-decoration:none;color:inherit}

/* ================= VARIABLES ================= */
:root{
  --primary:#2563eb;
  --secondary:#38bdf8;
  --soft:#f1f5f9;
  --card:#ffffff;
  --muted:#64748b;
}

/* ================= NAVBAR ================= */
header{
  position:fixed;
  top:0;left:0;
  width:100%;
  background:rgba(255,255,255,0.85);
  backdrop-filter:blur(12px);
  box-shadow:0 6px 24px rgba(0,0,0,0.08);
  z-index:1000;
}
.nav{
  max-width:1200px;
  margin:auto;
  padding:18px 24px;
  display:flex;
  align-items:center;
  gap:24px;
}
.logo{
  font-size:22px;
  font-weight:700;
  color:var(--primary);
}
.nav ul{
  display:flex;
  gap:26px;
  list-style:none;
  font-size:14px;
  font-weight:500;
  margin-left:auto;
}
.nav ul li a{
  position:relative;
}
.nav ul li a::after{
  content:"";
  position:absolute;
  bottom:-6px;left:0;
  width:0;height:2px;
  background:var(--primary);
  transition:.3s;
}
.nav ul li a:hover::after{width:100%}

/* ================= BUTTONS ================= */
.btn{
  padding:12px 20px;
  border-radius:10px;
  font-weight:600;
  transition:.35s ease;
  display:inline-flex;
  align-items:center;
  gap:8px;
}
.btn-primary{
  background:linear-gradient(135deg,var(--primary),var(--secondary));
  color:#fff;
}
.btn-primary:hover{
  transform:translateY(-3px);
  box-shadow:0 14px 40px rgba(37,99,235,.4);
}
.btn-inquiry{
  background:#ffffff;
  color:var(--primary);
  border:1px solid #c7d2fe;
}
.btn-inquiry:hover{
  background:#eef2ff;
}
.btn-admin{
  border:1px dashed #c7d2fe;
  color:#475569;
}
.btn-admin:hover{
  background:#f1f5f9;
  transform:translateY(-2px);
}

/* ================= ENHANCED HOVERS ================= */
.nav ul li a:hover::after{width:100%}
.nav ul li a:hover{color:var(--primary)}
.btn:hover{
  transform:translateY(-3px);
  box-shadow:0 14px 40px rgba(37,99,235,.4);
}
.btn-inquiry:hover{
  background:#eef2ff;
  transform:translateY(-2px);
}
.btn-admin:hover{
  background:#f1f5f9;
  transform:translateY(-2px);
}

body {
  background: var(--bg);
  color: var(--text);
  min-height: 100vh;
}

/* Global cards */
.pricing-card,
.score-card,
.security-card,
.feature-card {
  background: var(--card-bg);
  backdrop-filter: blur(var(--blur));
  border: 1px solid var(--border);
  border-radius: 16px;
  transition: 0.4s ease;
}

section{
    padding:140px 24px;
}
.container{
    max-width:520px;
    margin:auto;
}
.card{
    background:#fff;
    padding:40px;
    border-radius:16px;
    box-shadow:0 20px 40px rgba(0,0,0,0.08);
}
.card h2{
    text-align:center;
}
.input-group{
    width: 400px;
    position:relative;
    margin-bottom:18px;
}
.input-group i{
    
    position:absolute;
    top:50%;
    left:14px;
    transform:translateY(-50%);
    color:#64748b;
}

input:hover{
    border-color:#2563eb;
    box-shadow:0 0 0 3px rgba(37,99,235,.1);
    transform:translateX(6px);
}
select:hover{
    border-color:#2563eb;
    box-shadow:0 0 0 3px rgba(37,99,235,.1);
}
input,select{
    width:100%;
    padding:12px 12px 12px 42px;
    border:1px solid #ddd;
    border-radius:6px;
    transition:0.3s ease;
}
button{
    width:100%;
    padding:14px;
    background:#2563eb;
    color:#fff;
    border:none;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
    transition:0.4s ease;
    box-shadow:0 4px 15px rgba(37,99,235,.3);
}
button:hover{
    background:#1e40af;
    transform:translateY(-4px);
    box-shadow:0 8px 25px rgba(37,99,235,.4);
}
</style>
</head>

<body>

<!-- ================= NAVBAR ================= -->
<header>
  <div class="nav">
    <div class="logo">SmartLMS</div>

    <ul>
      <li><a href="../index.php">Home</a></li>
      <li><a href="features.php">Features</a></li>
      <li><a href="pricing.php">Pricing</a></li>
      <li><a href="security.php">Security</a></li>
      <li><a href="contact.php">Contact</a></li>
    </ul>

    <a href="request-demo.php" class="btn btn-primary">Request Demo</a>
    <a href="inquiry.php" class="btn btn-inquiry">Inquiry</a>
    <a href="../admin/login.php" class="btn btn-admin">
      <i class="fa-solid fa-lock"></i> Admin Login
    </a>
  </div>
</header>

<section>
<div class="container">
<div class="card">

<h2>Request a Demo</h2>
<p style="text-align:center;color:#64748b;margin-bottom:25px;">
See how SmartLMS works for your organization
</p>

<form>
<div class="input-group">
<i class="fa-solid fa-user"></i>
<input type="text" placeholder="Full Name" required>
</div>

<div class="input-group">
<i class="fa-solid fa-envelope"></i>
<input type="email" placeholder="Work Email" required>
</div>

<div class="input-group">
<i class="fa-solid fa-building"></i>
<input type="text" placeholder="Organization Name">
</div>

<div class="input-group">
<i class="fa-solid fa-users"></i>
<select>
<option>Number of Users</option>
<option>1 – 50</option>
<option>51 – 200</option>
<option>201 – 1000</option>
<option>1000+</option>
</select>
</div>

<button>Request Demo</button>
</form>

</div>
</div>
</section>

<!-- Theme Switcher Script -->
<script src="../assets/js/theme-switcher.js"></script>

</body>
</html>
