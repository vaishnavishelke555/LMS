<!DOCTYPE html>
<html>
<head>
<title>Contact Us | SmartLMS</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- Theme Styles -->
<link rel="stylesheet" href="../assets/css/themes.css">

<style>
body {
  background: var(--bg);
  color: var(--text);
  min-height: 100vh;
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
  border:1px solid #c7d2fe;
  color:#475569;
}
.btn-admin:hover{
  background:#f1f5f9;
  transform:translateY(-2px);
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
    max-width:700px;
    margin:auto;
    text-align:center;
}
.card{
background:var(--card-bg);
padding:40px;
border-radius:16px;
box-shadow:0 20px 40px var(--shadow);
margin-bottom:30px;
transition:0.4s ease;
position:relative;
overflow:hidden;
border:1px solid var(--border);
}
.card::before{
content:"";
position:absolute;
inset:0;
background:linear-gradient(135deg,rgba(var(--primary-rgb, 37, 99, 235),.1),rgba(var(--secondary-rgb, 56, 189, 248),.1));
opacity:0;
transition:0.4s;
}
.card:hover{
transform:translateY(-10px) scale(1.02);
box-shadow:0 30px 60px var(--hover-shadow);
}
.card:hover::before{opacity:1}
.card:hover .icon{
transform:scale(1.1);
transition:0.3s;
}
.card *{position:relative;z-index:2}
.icon{
font-size:40px;
color:var(--primary);
margin-bottom:15px;
transition:0.3s;
}
h1{margin-bottom:40px}
.info{
font-size:18px;font-weight:600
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

<h1>Contact Us</h1>

<div class="card">
<div class="icon"><i class="fa-solid fa-envelope"></i></div>
<p class="info">support@smartlms.com</p>
</div>

<div class="card">
<div class="icon"><i class="fa-solid fa-phone"></i></div>
<p class="info">+91 98765 43210</p>
</div>

</div>
</section>

<!-- Theme Switcher Script -->
<script src="../assets/js/theme-switcher.js"></script>

</body>
</html>
