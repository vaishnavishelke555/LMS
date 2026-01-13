<?php
session_start();
$isAdmin = isset($_SESSION['admin']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Pricing Plans</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Theme Styles -->
<link rel="stylesheet" href="../assets/css/themes.css">

<style>
/* ================== GLOBAL ================== */
*{box-sizing:border-box}
body{
  font-family:Inter;
  margin:0;
  padding:120px 40px 60px;
  background:var(--bg);
  color:var(--text);
  transition: background 0.5s ease, color 0.5s ease;
}

/* ================== NAVBAR ================== */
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

/* ================== BUTTONS ================== */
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
h1{
  font-size:36px;
  margin-bottom:40px;
  text-align:center;
}

/* ================== SCORE CARDS ================== */
.score-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
  gap:24px;
  margin-bottom:70px;
}

.score-card{
  background:var(--card-bg);
  padding:35px 25px;
  border-radius:18px;
  text-align:center;
  box-shadow:0 15px 40px var(--shadow);
  transition:all 0.4s ease;
  position:relative;
  overflow:hidden;
  border:1px solid var(--border);
}

.score-card::after{
  content:"";
  position:absolute;
  inset:0;
  background:linear-gradient(135deg,var(--primary),var(--secondary));
  opacity:0;
  transition:0.4s;
}

.score-card:hover{
  transform:translateY(-10px);
  color:white;
}

.score-card:hover::after{opacity:1}

.score-card *{
  position:relative;
  z-index:2;
}

.score-card h2{
  font-size:40px;
  margin:0 0 8px;
}

.score-card p{
  margin:0;
  opacity:0.85;
  font-weight:500;
}

/* ================== PRICING ================== */
.pricing-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
  gap:30px;
}

.pricing-card{
  position:relative;
  background:var(--card-bg);
  backdrop-filter:blur(14px);
  border-radius:20px;
  padding:40px 30px;
  text-align:center;
  box-shadow:0 20px 60px rgba(0,0,0,0.12);
  transition:all 0.45s ease;
  overflow:hidden;
  border:1px solid rgba(255,255,255,0.5);
}

/* Gradient overlay */
.pricing-card::before{
  content:"";
  position:absolute;
  inset:0;
  background:linear-gradient(135deg,
    rgba(79,70,229,0.15),
    rgba(14,165,233,0.15)
  );
  opacity:0;
  transition:0.4s;
}

.pricing-card:hover{
  transform:translateY(-14px) scale(1.03);
  box-shadow:0 40px 90px rgba(79,70,229,0.3);
}

.pricing-card:hover::before{opacity:1}

.pricing-card *{
  position:relative;
  z-index:2;
}

.pricing-card h3{
  font-size:22px;
  margin-bottom:10px;
}

.price{
  font-size:30px;
  font-weight:700;
  margin:15px 0 25px;
}

.pricing-card ul{
  list-style:none;
  padding:0;
  margin:0 0 30px;
}

.pricing-card ul li{
  margin:10px 0;
  opacity:0.85;
}

/* ================== POPULAR ================== */
.pricing-card.popular{
  background:linear-gradient(160deg,#4f46e5,#6366f1);
  color:white;
  transform:scale(1.05);
}

.pricing-card.popular::before{display:none}

.badge{
  display:inline-block;
  background:var(--card-bg);
  color:var(--primary);
  padding:6px 14px;
  font-size:12px;
  border-radius:20px;
  font-weight:600;
  margin-bottom:15px;
  border:1px solid var(--border);
}

/* ================== BUTTON ================== */
.btn-primary{
  border:none;
  padding:14px 28px;
  font-size:15px;
  border-radius:30px;
  cursor:pointer;
  font-weight:600;
  background:linear-gradient(135deg,var(--primary),var(--secondary));
  color:white;
  transition:all 0.4s ease;
}

.btn-primary:hover{
  transform:translateY(-3px);
  box-shadow:0 15px 35px rgba(79,70,229,0.45);
}

/* ================== ADMIN LINK ================== */
.admin-link{
  display:inline-block;
  margin-top:60px;
  text-decoration:none;
  font-weight:600;
  color:var(--primary);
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

<h1>Flexible Pricing for Every Team</h1>

<!-- SCORE CARDS -->
<div class="score-grid">
  <div class="score-card">
    <h2>98%</h2>
    <p>Course Completion Rate</p>
  </div>
  <div class="score-card">
    <h2>250K+</h2>
    <p>Active Learners</p>
  </div>
  <div class="score-card">
    <h2>120+</h2>
    <p>Enterprise Clients</p>
  </div>
</div>

<!-- PRICING -->
<div class="pricing-grid">

  <div class="pricing-card">
    <h3>Basic</h3>
    <p class="price">₹999 / month</p>
    <ul>
      <li>Up to 10 Courses</li>
      <li>Email Support</li>
      <li>Basic Reports</li>
    </ul>
    <button class="btn-primary">Choose Plan</button>
  </div>

  <div class="pricing-card popular">
    <span class="badge">Most Popular</span>
    <h3>Pro</h3>
    <p class="price">₹1999 / month</p>
    <ul>
      <li>Unlimited Courses</li>
      <li>Advanced Analytics</li>
      <li>Priority Support</li>
    </ul>
    <button class="btn-primary">Choose Plan</button>
  </div>

  <div class="pricing-card">
    <h3>Enterprise</h3>
    <p class="price">Custom Pricing</p>
    <ul>
      <li>Custom LMS Setup</li>
      <li>Dedicated Manager</li>
      <li>API & Integrations</li>
    </ul>
    <button class="btn-primary">Contact Sales</button>
  </div>

</div>

<?php if($isAdmin): ?>
  <a href="../admin/dashboard.php" class="admin-link">
    → Go to Admin Dashboard
  </a>
<?php endif; ?>

</body>
</html>
