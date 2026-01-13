<?php ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Security & Compliance</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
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
  transition: background 0.5s ease, color 0.5s ease;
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
  border:1px dashed #c7d2fe;
  color:#475569;
}
.btn-admin:hover{
  background:#f1f5f9;
  transform:translateY(-2px);
}

/* ================= SECTION ================= */
section{
  padding:120px 24px;
}
.container{
  max-width:1200px;
  margin:auto;
}

h1{
  font-size:42px;
  text-align:center;
  margin-bottom:16px;
}
.subtitle{
  text-align:center;
  color:#64748b;
  font-size:18px;
  margin-bottom:70px;
}

/* ================= GRID ================= */
.security-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
  gap:36px;
}

/* ================= CARD ================= */
.security-card{
  background:var(--card-bg);
  backdrop-filter:blur(10px);
  padding:48px 36px;
  border-radius:22px;
  text-align:center;
  box-shadow:0 20px 50px var(--shadow);
  transition:.45s ease;
  position:relative;
  overflow:hidden;
  border:1px solid var(--border);
}

/* Gradient glow */
.security-card::before{
  content:"";
  position:absolute;
  inset:0;
  background:linear-gradient(135deg,rgba(37,99,235,.15),rgba(56,189,248,.15));
  opacity:0;
  transition:.45s;
}

.security-card:hover{
  transform:translateY(-14px);
  box-shadow:0 40px 90px rgba(37,99,235,.25);
}
.security-card:hover::before{opacity:1}

.security-card *{
  position:relative;
  z-index:2;
}

/* ================= ICON ================= */
.security-icon{
  width:70px;
  height:70px;
  border-radius:50%;
  background:linear-gradient(135deg,var(--primary),var(--secondary));
  color:#ffffff;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:28px;
  margin:0 auto 22px;
  animation:pulse 3s infinite;
}

/* ================= TEXT ================= */
.security-card h4{
  font-size:20px;
  margin-bottom:10px;
}
.security-card p{
  font-size:14px;
  color:#64748b;
}

/* ================= ANIMATIONS ================= */
@keyframes pulse{
  0%{box-shadow:0 0 0 0 rgba(37,99,235,.35)}
  70%{box-shadow:0 0 0 18px rgba(37,99,235,0)}
  100%{box-shadow:0 0 0 0 rgba(37,99,235,0)}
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
    <h1>Security & Compliance</h1>
    <p class="subtitle">
      Built with enterprise-grade security, privacy, and compliance standards
    </p>

    <div class="security-grid">

      <div class="security-card">
        <div class="security-icon">
          <i class="fa-solid fa-lock"></i>
        </div>
        <h4>Data Encryption</h4>
        <p>AES-256 encryption for data at rest and in transit</p>
      </div>

      <div class="security-card">
        <div class="security-icon">
          <i class="fa-solid fa-shield-check"></i>
        </div>
        <h4>GDPR Compliant</h4>
        <p>Fully compliant with global privacy regulations</p>
      </div>

      <div class="security-card">
        <div class="security-icon">
          <i class="fa-solid fa-cloud"></i>
        </div>
        <h4>Cloud Security</h4>
        <p>Hosted on AWS & Azure with advanced security controls</p>
      </div>

    </div>
  </div>
</section>

<!-- Theme Switcher Script -->
<script src="../assets/js/theme-switcher.js"></script>

</body>
</html>
