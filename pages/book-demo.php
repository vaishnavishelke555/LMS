<?php ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book a Demo | SmartLMS</title>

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

body{
  background:var(--bg);
  color:var(--text);
  min-height:100vh;
}

/* ================= LAYOUT ================= */
section{
  padding:140px 24px;
}
.container{
  max-width:680px;
  margin:auto;
}

/* ================= CARD ================= */
.card{
  background:var(--card-bg);
  backdrop-filter:blur(var(--blur));
  border:1px solid var(--border);
  border-radius:22px;
  padding:60px 55px;
  box-shadow:0 30px 80px rgba(0,0,0,.12);
  position:relative;
  overflow:hidden;
}

/* Glow layer */
.card::before{
  content:"";
  position:absolute;
  inset:0;
  background:linear-gradient(135deg,
    rgba(37,99,235,.18),
    rgba(56,189,248,.18));
  opacity:.35;
  z-index:0;
}

.card *{
  position:relative;
  z-index:1;
}

/* ================= HEADER ================= */
h2{
  font-size:32px;
  margin-bottom:12px;
}
.subtitle{
  color:var(--muted);
  font-size:16px;
  margin-bottom:40px;
}

/* ================= STEPS ================= */
.step{
  display:flex;
  gap:18px;
  align-items:flex-start;
  padding:18px 22px;
  border-radius:14px;
  margin-bottom:18px;
  background:rgba(255,255,255,.6);
  border:1px solid var(--border);
  transition:.35s ease;
}

body.dark .step{
  background:rgba(15,23,42,.65);
}

.step i{
  font-size:22px;
  color:var(--primary);
  min-width:26px;
}

.step:hover{
  transform:translateX(10px);
  box-shadow:0 16px 40px rgba(37,99,235,.25);
  background:linear-gradient(135deg,
    rgba(37,99,235,.08),
    rgba(56,189,248,.08));
}

/* ================= BUTTON ================= */
button{
  width:100%;
  margin-top:35px;
  padding:16px;
  border:none;
  border-radius:12px;
  font-size:16px;
  font-weight:600;
  cursor:pointer;
  background:linear-gradient(135deg,var(--primary),var(--secondary));
  color:white;
  transition:.4s ease;
  box-shadow:0 18px 40px rgba(37,99,235,.35);
}

button:hover{
  transform:translateY(-4px);
  box-shadow:0 28px 70px rgba(37,99,235,.55);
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

      <h2>Book a Live Demo</h2>
      <p class="subtitle">
        Schedule a personalized walkthrough with our LMS experts
      </p>

      <div class="step">
        <i class="fa-solid fa-calendar-check"></i>
        <div>Select your preferred date & time</div>
      </div>

      <div class="step">
        <i class="fa-solid fa-video"></i>
        <div>Attend a live product walkthrough</div>
      </div>

      <div class="step">
        <i class="fa-solid fa-chart-line"></i>
        <div>Discuss use cases, scale & integrations</div>
      </div>

      <button>Proceed to Scheduling</button>

    </div>
</div>
</section>

<!-- Theme Switcher Script -->
<script src="../assets/js/theme-switcher.js"></script>

</body>
</html>
