<?php
session_start();

// ===== PROTECT ADMIN PAGE =====
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// ===== TEMP PRICING DATA =====
$pricing = [
    "starter" => "₹999 / month",
    "pro" => "₹2499 / month",
    "enterprise" => "Custom Pricing"
];

// ===== HANDLE FORM SUBMISSION =====
if (isset($_POST['update'])) {
    $pricing['starter'] = $_POST['starter'];
    $pricing['pro'] = $_POST['pro'];
    $pricing['enterprise'] = $_POST['enterprise'];
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">

<!-- Theme Styles -->
<link rel="stylesheet" href="../assets/css/themes.css">
<style>
body{
    font-family:Inter;
    background:#f8fafc;
    margin:0;padding:0;
}
header{
    background:#0f172a;
    color:#fff;padding:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
header a{
    color:#fff;
    text-decoration:none;
    font-weight:600;
}
section{
    padding:40px;
}
.card{
    background:#fff;
    padding:30px;
    border-radius:14px;
    max-width:600px;
    margin:auto;
}
input{
    width:100%;
    padding:10px;
    margin-bottom:10px;
    border-radius:6px;
    border:1px solid #ccc;
}
button{
    background:#2563eb;
    color:#fff;
    padding:10px;
    border:none;
    width:100%;
    border-radius:6px;
    cursor:pointer;
    font-weight:600;
}
button:hover{
    background:#1e40af;
    }
</style>
</head>
<body>

<header>
<h2>Admin Dashboard</h2>
<a href="logout.php">Logout</a>
</header>

<section>
<div class="card">
<h3>Edit Pricing Plans</h3>
<form method="post">
<label>Starter</label>
<input type="text" name="starter" value="<?= $pricing['starter'] ?>">

<label>Professional</label>
<input type="text" name="pro" value="<?= $pricing['pro'] ?>">

<label>Enterprise</label>
<input type="text" name="enterprise" value="<?= $pricing['enterprise'] ?>">

<button name="update" type="submit">Save Changes</button>
</form>
</div>
</section>

</body>
</html>
