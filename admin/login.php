<?php
session_start();

// ======= ADMIN CREDENTIALS =======
// In real apps, store in database
$adminEmail = "admin@lms.com";

// Store password hashed for security
$adminPasswordHash = password_hash("Admin@123", PASSWORD_DEFAULT);

$error = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if ($email === $adminEmail && password_verify($password, $adminPasswordHash)) {
        $_SESSION['admin'] = true;  // session created
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid email or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Login</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">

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
body {
    font-family: 'Inter', sans-serif;
    background: #0f172a;
    color: #fff;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}
form {
    background: #fff;
    color: #000;
    padding: 40px;
    border-radius: 14px;
    width: 360px;
}
input {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #ccc;
    transition: 0.3s ease;
}
input:hover {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,.1);
}
button {
    width: 100%;
    padding: 12px;
    background: #2563eb;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.4s ease;
    box-shadow: 0 4px 15px rgba(37,99,235,.3);
}
button:hover {
    background: #1e40af;
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(37,99,235,.4);
}
.error { 
    color: red;
     margin-bottom: 10px; 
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
      <li><a href="../pages/features.php">Features</a></li>
      <li><a href="../pages/pricing.php">Pricing</a></li>
      <li><a href="../pages/security.php">Security</a></li>
      <li><a href="../pages/contact.php">Contact</a></li>
    </ul>

    <a href="../pages/request-demo.php" class="btn btn-primary">Request Demo</a>
    <a href="../pages/inquiry.php" class="btn btn-inquiry">Inquiry</a>
    <a href="login.php" class="btn btn-admin">
      <i class="fa-solid fa-lock"></i> Admin Login
    </a>
  </div>
</header>

<form method="post">
<h2 style="text-align:center">Admin Login</h2>

<?php if ($error): ?>
<p class="error"><?= $error ?></p>
<?php endif; ?>

<input type="email" name="email" placeholder="Admin Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
</form>

</body>
</html>

<!-- Theme Switcher Script -->
<script src="../assets/js/theme-switcher.js"></script>
