<?php
session_start();
include 'config.php';

// ✅ Access control for main_admin only
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "main_admin") {
    header("Location: index.php");
    exit;
}

// Fetch all users from database
$result = $conn->query("SELECT * FROM users ORDER BY role, circle");
if (!$result) {
    die("Query failed: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Users - FIA CMS</title>
<style>
/* ====================== GLOBAL ====================== */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background: #001f3f;
    color: #fff;
    overflow-x: hidden;
    padding-top: 110px; /* space for fixed header */
}

/* ====================== FIXED HEADER ====================== */
.fia-admin-header {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    background: linear-gradient(90deg, #004080, #0059b3, #0074d9);
    color: #fff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 25px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.3);
    z-index: 2000;
    flex-wrap: wrap;
}

/* LEFT LOGO */
.fia-admin-left img {
    width: 65px;
    height: 65px;
    border-radius: 10px;
    border: 2px solid #fff;
    object-fit: cover;
}

/* CENTER TITLE */
.fia-admin-center {
    text-align: center;
    flex: 1;
    min-width: 200px;
}

.fia-admin-center h1 {
    margin: 0;
    font-size: 24px;
    font-weight: bold;
}

.fia-admin-center p {
    margin: 2px 0 0 0;
    font-size: 14px;
    font-weight: normal;
}

/* RIGHT BUTTONS */
.fia-admin-right {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.nav-btn, .logout-btn {
    padding: 8px 14px;
    border-radius: 6px;
    font-weight: bold;
    text-decoration: none;
    color: #fff;
    transition: 0.3s;
}

.nav-btn {
    background: #00aaff;
}
.nav-btn:hover { background: #007acc; }

.logout-btn {
    background: #ff4d4d;
}
.logout-btn:hover { background: #e60000; }

/* ====================== DASHBOARD CONTAINER ====================== */
.dash {
    width: 90%;
    margin: auto;
    background: #fff;
    color: #001a33;
    padding: 25px 20px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.25);
}

.dash h2 {
    color: #004080;
    font-size: 22px;
    text-align: center;
    margin-bottom: 15px;
}

/* ====================== TABLE ====================== */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    background: #f5f5f5;
}

th, td {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: left;
    font-size: 14px;
}

th {
    background: #0074d9;
    color: #fff;
    text-transform: uppercase;
}

tr:nth-child(even) { background: #eaf5ff; }
tr:hover { background: #d0e4ff; border-radius: 6px; }

/* ====================== SUPERVISION FOOTER ====================== */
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

/* ====================== RESPONSIVE ====================== */
@media (max-width: 768px) {
    .fia-admin-center h1 { font-size: 20px; }
    .fia-admin-center p { font-size: 12px; }
    .dash h2 { font-size: 18px; }
    th, td { font-size: 12px; padding: 8px; }
    .fia-admin-header { padding: 8px 15px; }
}
@media (max-width: 480px) {
    .fia-admin-center h1 { font-size: 18px; }
    .fia-admin-center p { font-size: 11px; }
    .dash h2 { font-size: 16px; }
    th, td { font-size: 11px; padding: 6px; }
    .fia-admin-header { flex-direction: column; align-items: flex-start; gap: 6px; }
    .fia-admin-right { width: 100%; justify-content: flex-start; gap: 6px; }
}
</style>
</head>
<body>

<!-- ===== ADMIN HEADER ===== -->
<header class="fia-admin-header">
  <div class="fia-admin-left">
    <img src="FIA.jpeg" alt="FIA Logo"> 
  </div>

  <div class="fia-admin-center">
    <h1>Federal Investigation Agency</h1>
    <p><strong>User Management</strong></p>
  </div>

  <div class="fia-admin-right">
    <a href="admin_dashboard.php" class="nav-btn">Back to Dashboard</a>
    <a href="logout.php" class="logout-btn">Logout</a>
  </div>
</header>

<div class="dash">
<h2>👥 Registered Users</h2>

<table>
  <tr>
    <th>ID</th>
    <th>Username</th>
    <th>Role</th>
    <th>Circle</th>
    <th>Created At</th>
  </tr>
  <?php while($r = $result->fetch_assoc()): ?>
  <tr>
    <td><?php echo $r['id'] ?? '-'; ?></td>
    <td><?php echo htmlspecialchars($r['username'] ?? ''); ?></td>
    <td><?php echo htmlspecialchars($r['role'] ?? ''); ?></td>
    <td><?php echo htmlspecialchars($r['circle'] ?? ''); ?></td>
    <td><?php echo $r['created_at'] ?? '-'; ?></td>
  </tr>
  <?php endwhile; ?>
</table>
</div>

<!-- ===== SUPERVISION FOOTER ===== -->
<div class="footer-supervised">
    Supervised by Director FIA Karachi Zone – Muntazir Mehdi (PSP)
</div>

</body>
</html>
