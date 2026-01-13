<?php
// index.php – Enterprise LMS Landing Page (Light, Interactive, All Pages Preserved)
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>SmartLMS | Enterprise Learning Platform</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Fonts & Icons -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- Theme Styles -->
<link rel="stylesheet" href="assets/css/themes.css">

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

/* ================= HERO ================= */
.hero{
  min-height:100vh;
  padding-top:120px;
  display:flex;
  align-items:center;
  background:
    radial-gradient(circle at top right,#dbeafe,transparent 60%),
    radial-gradient(circle at bottom left,#e0f2fe,transparent 55%);
}
.hero-inner{
  max-width:1200px;
  margin:auto;
  padding:0 24px;
  display:grid;
  grid-template-columns:1.2fr 1fr;
  gap:60px;
}
.hero h1{
  font-size:50px;
  line-height:1.15;
  margin-bottom:22px;
}
.hero p{
  font-size:18px;
  color:var(--muted);
  margin-bottom:34px;
}
.hero-actions{
  display:flex;
  gap:16px;
  flex-wrap:wrap;
}
.hero img{
  width:100%;
  border-radius:20px;
  box-shadow:0 35px 90px rgba(0,0,0,0.15);
  animation:float 6s ease-in-out infinite;
}

/* ================= SECTIONS ================= */
section{padding:120px 24px}
.container{max-width:1200px;margin:auto}
.section-title{
  text-align:center;
  margin-bottom:60px;
}
.section-title h2{
  font-size:36px;
  margin-bottom:12px;
}
.section-title p{
  color:var(--muted);
}

/* ================= CARDS ================= */
.grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
  gap:34px;
}
.card{
  background:var(--card);
  padding:46px 38px;
  border-radius:22px;
  box-shadow:0 22px 50px rgba(15,23,42,.08);
  transition:.45s ease;
  position:relative;
  overflow:hidden;
}
.card::before{
  content:"";
  position:absolute;
  inset:0;
  background:linear-gradient(135deg,rgba(37,99,235,.12),rgba(56,189,248,.12));
  opacity:0;
  transition:.45s;
}
.card:hover{
  transform:translateY(-14px);
  box-shadow:0 40px 90px rgba(15,23,42,.18);
}
.card:hover::before{opacity:1}
.card *{position:relative;z-index:2}

.card i{
  font-size:36px;
  color:var(--primary);
  margin-bottom:20px;
}
.card h3{
  font-size:20px;
  margin-bottom:10px;
}
.card p{
  font-size:14px;
  color:var(--muted);
}

/* ================= CTA ================= */
.cta{
  background:
    linear-gradient(135deg,#e0f2fe,#eef2ff);
  text-align:center;
}
.cta h2{
  font-size:42px;
  margin-bottom:18px;
}
.cta p{
  font-size:18px;
  color:#475569;
  margin-bottom:32px;
}

/* ================= FOOTER ================= */
footer{
  background:#020617;
  color:#cbd5f5;
  padding:70px 24px;
}
footer .container{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
  gap:40px;
}
footer h4{
  color:#fff;
  margin-bottom:14px;
}
footer ul{
  list-style:none;
  font-size:14px;
}
footer ul li{
  margin-bottom:8px;
}
footer ul li a:hover{color:#fff}

/* ================= ANIMATIONS ================= */
@keyframes float{
  0%,100%{transform:translateY(0)}
  50%{transform:translateY(-14px)}
}
@keyframes fadeInUp{
  from{opacity:0;transform:translateY(30px)}
  to{opacity:1;transform:translateY(0)}
}
@keyframes fadeIn{
  from{opacity:0}
  to{opacity:1}
}

/* ================= ENHANCED HOVERS ================= */
.card:hover{
  transform:translateY(-14px) scale(1.02);
  box-shadow:0 40px 90px rgba(15,23,42,.18);
}
.card:hover::before{opacity:1}
.card:hover i{
  transform:scale(1.1);
  transition:.3s;
}
.hero img:hover{
  transform:scale(1.05);
  transition:.3s;
}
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

/* ================= FADE-IN ON LOAD ================= */
section, .hero, footer{
  animation:fadeInUp .8s ease-out;
}
.card{
  animation:fadeIn .6s ease-out;
}
</style>
</head>

<body>

<!-- ================= NAVBAR ================= -->
<header>
  <div class="nav">
    <div class="logo">SmartLMS</div>

    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="pages/features.php">Features</a></li>
      <li><a href="pages/pricing.php">Pricing</a></li>
      <li><a href="pages/security.php">Security</a></li>
      <li><a href="pages/contact.php">Contact</a></li>
    </ul>

    <a href="pages/request-demo.php" class="btn btn-primary">Request Demo</a>
    <a href="pages/inquiry.php" class="btn btn-inquiry">Inquiry</a>
    <a href="admin/login.php" class="btn btn-admin">
      <i class="fa-solid fa-lock"></i> Admin Login
    </a>
  </div>
</header>

<!-- ================= HERO ================= -->
<section class="hero">
  <div class="hero-inner">
    <div>
      <h1>Enterprise-Ready Learning Management System</h1>
      <p>Deliver training, certifications, and analytics at scale with a secure, customizable LMS inspired by global leaders.</p>

      <div class="hero-actions">
        <a href="pages/book-demo.php" class="btn btn-primary">Book a Demo</a>
        <a href="pages/pricing.php" class="btn btn-inquiry">View Pricing</a>
      </div>
    </div>

    <img src="assets/hero-dashboard.jpg" alt="LMS Dashboard">
  </div>
</section>

<!-- ================= WHY CHOOSE ================= -->
<section>
  <div class="container">
    <div class="section-title">
      <h2>Why Choose Our LMS</h2>
      <p>Built for scalability, security, and growth</p>
    </div>
    <div class="grid">
      <div class="card"><i class="fa-solid fa-bolt"></i><h3>Rapid Deployment</h3><p>Launch your LMS quickly with minimal setup.</p></div>
      <div class="card"><i class="fa-solid fa-layer-group"></i><h3>Unified Platform</h3><p>Courses, users, analytics—all in one place.</p></div>
      <div class="card"><i class="fa-solid fa-shield-check"></i><h3>Enterprise Security</h3><p>Secure, compliant, and reliable infrastructure.</p></div>
    </div>
  </div>
</section>

<!-- ================= WHO IS IT FOR ================= -->
<section style="background:#f8fafc">
  <div class="container">
    <div class="section-title"><h2>Who Is It For</h2></div>
    <div class="grid">
      <div class="card"><i class="fa-solid fa-school"></i><h3>Schools & Colleges</h3></div>
      <div class="card"><i class="fa-solid fa-chalkboard-user"></i><h3>Coaching Institutes</h3></div>
      <div class="card"><i class="fa-solid fa-building"></i><h3>Enterprises</h3></div>
      <div class="card"><i class="fa-solid fa-user-graduate"></i><h3>Training Providers</h3></div>
    </div>
  </div>
</section>

<!-- ================= USE CASES ================= -->
<section>
  <div class="container">
    <div class="section-title"><h2>Key Use Cases</h2></div>
    <div class="grid">
      <div class="card"><i class="fa-solid fa-briefcase"></i><h3>Corporate Training</h3></div>
      <div class="card"><i class="fa-solid fa-book"></i><h3>Academic Learning</h3></div>
      <div class="card"><i class="fa-solid fa-certificate"></i><h3>Certifications</h3></div>
    </div>
  </div>
</section>

<!-- ================= CTA ================= -->
<section class="cta">
  <div class="container">
    <h2>Ready to Transform Learning?</h2>
    <p>Schedule a personalized demo with our experts today.</p>
    <a href="pages/contact.php" class="btn btn-primary">Request Demo</a>
    <a href="pages/inquiry.php" class="btn btn-inquiry">Inquiry</a>
  </div>
</section>

<!-- ================= FOOTER ================= -->
<footer>
  <div class="container">
    <div>
      <h4>SmartLMS</h4>
      <p>Enterprise learning made simple.</p>
    </div>
    <div>
      <h4>Product</h4>
      <ul>
        <li><a href="pages/features.php">Features</a></li>
        <li><a href="pages/pricing.php">Pricing</a></li>
        <li><a href="pages/security.php">Security</a></li>
      </ul>
    </div>
    <div>
      <h4>Company</h4>
      <ul>
        <li><a href="pages/contact.php">Contact</a></li>
        <li>About</li>
      </ul>
    </div>
  </div>
</footer>

<!-- Theme Switcher Script -->
<script src="assets/js/theme-switcher.js"></script>

</body>
</html>
