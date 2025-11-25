<?php
session_start();
include 'config.php'; // Ensure this defines $conn

// ===== ACCESS CONTROL =====
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "main_admin") {
    header("Location: index.php");
    exit;
}

$user = $_SESSION["user"];

// ===== FETCH SUMMARY DATA =====
$res = $conn->query("SELECT COUNT(*) AS total FROM circle_admins");
$totalCircleAdmins = ($res) ? $res->fetch_assoc()['total'] : 0;

$res2 = $conn->query("SELECT COUNT(*) AS total FROM users");
$totalUsers = ($res2) ? $res2->fetch_assoc()['total'] : 0;

// ===== FETCH CIRCLE DETAILS =====
$circles = $conn->query("
    SELECT 
        ca.circle AS circle_name,
        IFNULL(u.staff_total, 0) AS staff_total
    FROM circle_admins ca
    LEFT JOIN (
        SELECT circle, COUNT(*) AS staff_total
        FROM users
        GROUP BY circle
    ) u ON ca.circle = u.circle
    GROUP BY ca.circle
    ORDER BY ca.circle ASC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Main Admin - FIA CMS</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* General body */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background: #f0f2f5; /* light gray background */
}

/* Header */
.fia-admin-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #003366; /* dark blue */
    color: #fff;
    padding: 15px 30px;
    position: sticky;
    top: 0;
    z-index: 1000;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    flex-wrap: wrap;
}

.fia-admin-left img {
    height: 60px;
    border-radius: 10px;
}

.fia-admin-center {
    text-align: center;
    flex-grow: 1;
}

.fia-admin-center h1 {
    margin: 0;
    font-size: 24px;
}

.fia-admin-center p {
    margin: 2px 0 0 0;
    font-size: 14px;
    font-weight: 500;
    color: #cce0ff;
}

.fia-admin-right {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

/* Buttons */
.btn-primary {
    background:#0d6efd;
    color:#fff;
    padding:8px 18px;
    text-decoration:none;
    border-radius:6px;
    font-size: 14px;
    transition:0.2s;
}
.btn-primary:hover { background:#0056b3; }

.btn-danger {
    background:#dc3545;
    color:#fff;
    padding:8px 18px;
    text-decoration:none;
    border-radius:6px;
    font-size: 14px;
    transition:0.2s;
}
.btn-danger:hover { background:#a71d2a; }

/* Main container */
.dash {
    padding: 30px;
    max-width: 1200px;
    margin: auto;
}

/* Summary Cards */
.summary-cards {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    margin-top: 20px;
}

.card {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    flex: 1 1 200px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transition: 0.3s;
}

.card:hover { box-shadow: 0 6px 18px rgba(0,0,0,0.15); }

.card i {
    font-size: 28px;
    color: #0d6efd;
}

.card span {
    display: flex;
    flex-direction: column;
}

.card span .title {
    font-size: 14px;
    color: #555;
}

.card span .value {
    font-size: 20px;
    font-weight: bold;
    color: #000;
}

/* Circle Table */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 30px;
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

th, td {
    padding: 12px 15px;
    text-align: left;
}

th {
    background: #0d6efd;
    color: #fff;
    font-weight: 600;
}

tr:nth-child(even) {
    background: #f8f9fa;
}

tr:hover {
    background: #e2e6ea;
    transition: 0.2s;
}

/* Responsive */
@media (max-width: 768px) {
    .fia-admin-header { flex-direction: column; align-items: flex-start; }
    .fia-admin-center { text-align: left; margin-top: 10px; }
    .fia-admin-right { justify-content: flex-start; margin-top: 10px; }
    .summary-cards { flex-direction: column; }
}
</style>
</head>
<body>

<header class="fia-admin-header">
  <div class="fia-admin-left">
    <img src="FIA.jpeg" alt="FIA Logo">
  </div>
  <div class="fia-admin-center">
    <h1>Federal Investigation Agency</h1>
    <p>Main Administrator Control Panel</p>
  </div>
  <div class="fia-admin-right">
      <a href="admin_dashboard.php" class="btn-primary">Dashboard</a>
      <a href="users.php" class="btn-primary">Users</a>
      <a href="all_complaints.php" class="btn-primary">All Complaints</a>
      <a href="logout.php" class="btn-danger">Logout</a>
  </div>
</header>

<div class="dash">
  <h2>Welcome, <?= htmlspecialchars(ucfirst($user)) ?></h2>

  <!-- Summary Cards -->
  <div class="summary-cards">
    <div class="card">
      <i class="fas fa-user-tie"></i>
      <span>
        <div class="title">Circle Incharges</div>
        <div class="value"><?= $totalCircleAdmins ?></div>
      </span>
    </div>

    <div class="card">
      <i class="fas fa-users"></i>
      <span>
        <div class="title">Total Users</div>
        <div class="value"><?= $totalUsers ?></div>
      </span>
    </div>
  </div>

  <!-- Circle Table -->
  <table>
    <tr>
      <th>Circle Name</th>
      <th>Total Staff</th>
    </tr>
    <?php if ($circles && $circles->num_rows > 0): 
        while ($row = $circles->fetch_assoc()): ?>
    <tr>
      <td><?= htmlspecialchars($row['circle_name']) ?></td>
      <td><?= $row['staff_total'] ?></td>
    </tr>
    <?php endwhile; else: ?>
    <tr><td colspan="2">No circles found.</td></tr>
    <?php endif; ?>
  </table>
</div>

<?php 
if (file_exists('footer_supervised.php')) {
    include 'footer_supervised.php'; 
}
?>
</body>
</html>
