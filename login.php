<?php
session_start();
include 'config.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = strtolower(trim($_POST["username"]));
    $password = trim($_POST["password"]);
    $login_as = $_POST["login_as"];

    if ($login_as === "admin") {
        // ===== MAIN ADMIN LOGIN =====
        $stmt = $conn->prepare("SELECT * FROM main_admins WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if ($password == $row['password']) {
                $_SESSION["user"] = $row['username'];
                $_SESSION["role"] = "main_admin";
                header("Location: admin_dashboard.php");
                exit;
            }
        }
        $error = "Invalid main admin username or password.";

    } elseif ($login_as === "circle_officer") {
        // ===== CIRCLE ADMIN LOGIN =====
        $stmt = $conn->prepare("SELECT * FROM circle_admins WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if ($password == $row['password']) {
                $_SESSION["user"] = $row['username'];
                $_SESSION["role"] = "circle_admin";
                $_SESSION["circle"] = $row['circle'];
                header("Location: dashboard.php");
                exit;
            }
        }
        $error = "Invalid circle incharge username or password.";

    } else {
        $error = "Please select a valid login type.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>FIA Login</title>
<link rel="stylesheet" href="style.css">
<style>
body {
    font-family: Arial, sans-serif;
    background: #001f3f;
    color: #fff;
    margin: 0;
    padding: 0;
    text-align: center;
}
.fia-header {
    position: relative;
    background: linear-gradient(90deg, #0060aa, #1f77b4, #3399cc);
    color: #e6f2ff;
    text-shadow: 1px 1px 2px #002f5f;
    padding: 20px 0 15px;
    margin: 0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.3);
    border-bottom: 3px solid rgba(255,255,255,0.2);
}
.fia-header img {
    display: block;
    margin: 0 auto 8px auto;
    width: 65px;
    height: 65px;
    object-fit: cover;
    border-radius: 8px;
    border: 2px solid rgba(255,255,255,0.8);
    background-color: #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.3);
}
.fia-header h1 { margin: 5px 0 4px 0; font-size: 28px; font-weight: bold; color: #001a33; }
.fia-header p { margin: 0; font-size: 15px; color: #bcd9f5; }

.login-container { display: flex; justify-content: center; align-items: center; height: calc(100vh - 140px); }
.login-box {
    background: rgba(255, 255, 255, 0.15);
    padding: 30px 25px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(8px);
    color: #fff;
    width: 320px;
}
.login-box h2 { margin-bottom: 20px; font-size: 24px; color: #fff; }
.login-box input, .login-box select {
    width: 90%;
    margin: 8px 0;
    padding: 10px;
    border-radius: 6px;
    border: none;
    outline: none;
    font-size: 14px;
}
.login-box button {
    width: 95%;
    padding: 10px;
    margin-top: 12px;
    background-color: #00aaff;
    color: white;
    font-weight: bold;
    font-size: 15px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s ease;
}
.login-box button:hover {
    background-color: #0074d9;
    transform: translateY(-2px);
}
.error { color: #ffcccc; font-weight: bold; margin-top: 10px; }
.footer-supervised {
    position: fixed;
    bottom: 10px;
    left: 10px;
    font-size: 13px;
    color: #fff;
    background: rgba(0,0,0,0.3);
    padding: 5px 10px;
    border-radius: 5px;
    z-index: 1000;
}
</style>
</head>
<body class="login-body">

<header class="fia-header">
  <img src="FIA.jpeg" alt="FIA Logo" class="fia-logo">
  <h1>Federal Investigation Agency</h1>
  <p>Complaint Management System</p>
</header>

<div class="login-container">
  <div class="login-box">
      <h2>Login</h2>
      <form method="post">
          <input type="text" name="username" placeholder="Username" required><br>
          <input type="password" name="password" placeholder="Password" required><br>
          
          <select name="login_as" required>
              <option value="">-- Select Role --</option>
              <option value="admin">Head Office (Main Admin)</option>
              <option value="circle_officer">Incharge / Circle Branch</option>
          </select><br>
          
          <button type="submit">Login</button>
      </form>
      <?php if ($error) echo "<p class='error'>$error</p>"; ?>
  </div>
</div>

<div class="footer-supervised">
    Supervised by Director FIA Karachi Zone – Muntazir Mehdi (PSP)
</div>

</body>
</html>
