<?php ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>LMS Features</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- Theme Styles -->
<link rel="stylesheet" href="../assets/css/themes.css">
<style>
body
{font-family:Inter;
    background:var(--bg);
    margin:0;
    color:var(--text);
    transition: background 0.5s ease, color 0.5s ease;
}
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
  border:1px dashed #c7d2fe;
  color:#475569;
}
.btn-admin:hover{
  background:#f1f5f9;
  transform:translateY(-2px);
}
section{
    padding:100px 24px;
}
.container{
    max-width:1200px;
    margin:auto;
}
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:30px;
}
.card{
    background:var(--card-bg);
    padding:40px;
    border-radius:14px;
    box-shadow:0 20px 40px var(--shadow);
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
.card:hover i{
    transform:scale(1.1);
    transition:0.3s;
}
.card *{position:relative;z-index:2}
.card i{
    font-size:28px;
    color:var(--primary);
    margin-bottom:15px;
    transition:0.3s;
}
h1{
    text-align:center;
    font-size:42px;
    margin-bottom:50px;
}
</style>
</head>
<body>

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
<h1>Powerful LMS Features</h1>

<div class="grid">
<div class="card"><i class="fa-solid fa-book"></i><h3>Course Management</h3><p>Create, manage and deliver courses effortlessly.</p></div>
<div class="card"><i class="fa-solid fa-chart-line"></i><h3>Advanced Reporting</h3><p>Track learner progress and performance.</p></div>
<div class="card"><i class="fa-solid fa-users"></i><h3>User Management</h3><p>Role-based access and user grouping.</p></div>
<div class="card"><i class="fa-solid fa-mobile"></i><h3>Mobile Learning</h3><p>Access learning anytime, anywhere.</p></div>
<div class="card"><i class="fa-solid fa-award"></i><h3>Certifications</h3><p>Automated certificates and compliance tracking.</p></div>
<div class="card"><i class="fa-solid fa-plug"></i><h3>Integrations</h3><p>SSO, APIs, and enterprise tools.</p></div>
</div>

</div>
</section>

<!-- Theme Switcher Script -->
<script src="../assets/js/theme-switcher.js"></script>

</body>
</html>
