<?php
session_start();
include 'config.php';

if (!isset($_SESSION["user"])) {
    header("Location: index.php");
    exit;
}

$user = $_SESSION["user"];
$role = $_SESSION["role"];
$circle = $_SESSION["circle"];

if (!isset($_GET['id'])) {
    die("Invalid ID.");
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM complaints WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    die("Complaint not found.");
}

// Handle status update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_status = $_POST['status'];

    $stmt2 = $conn->prepare("UPDATE complaints SET status=? WHERE id=?");
    $stmt2->bind_param("si", $new_status, $id);
    $stmt2->execute();

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Update Status - FIA CMS</title>
<link rel="stylesheet" href="style.css">

<style>
/* Same dashboard styling */
body {
    font-family: Arial;
    background: #f4f4f4;
    margin: 0;
    padding: 0;
}

.dash-container {
    background: white;
    width: 60%;
    margin: 30px auto;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0px 0px 8px #aaa;
}

.dash-container h2 {
    margin-bottom: 20px;
}

.update-form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.update-form select {
    padding: 10px;
    font-size: 16px;
}

.update-form button {
    padding: 10px 15px;
    background: #0047b3;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.update-form button:hover {
    background: #003380;
}

.back-link {
    display: block;
    margin-top: 20px;
    text-decoration: none;
    color: #0047b3;
}

/* ===== SUPERVISION FOOTER ===== */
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
<body>

<!-- ===== SAME HEADER AS DASHBOARD ===== -->
<header class="fia-header">
  <div class="fia-header-left">
    <img src="FIA.jpeg" alt="FIA Logo" class="fia-logo"> 
  </div>
  <div class="fia-header-center">
    <h1>Federal Investigation Agency</h1>
    <p>Complaint Management System</p>
  </div>
</header>

<!-- ===== UPDATE STATUS BOX ===== -->
<div class="dash-container">
    <h2>Update Complaint Status</h2>

    <form method="post" class="update-form">

        <label><b>Complaint ID:</b> <?= $data['id'] ?></label>
        <label><b>Circle:</b> <?= $data['circle'] ?></label>
        <label><b>Allegation:</b> <?= $data['allegation'] ?></label>

        <label><b>Status:</b></label>
        <select name="status" required>
            <option value="Pending"     <?= $data['status']=="Pending" ? "selected":"" ?>>Pending</option>
            <option value="Completed"   <?= $data['status']=="Completed" ? "selected":"" ?>>Completed</option>
            <option value="Closed"      <?= $data['status']=="Closed" ? "selected":"" ?>>Closed</option>
            <option value="Finalized"   <?= $data['status']=="Finalized" ? "selected":"" ?>>Finalized</option>
            <option value="In Review"   <?= $data['status']=="In Review" ? "selected":"" ?>>In Review</option>
        </select>

        <button type="submit">Update Status</button>
    </form>

    <a class="back-link" href="dashboard.php">⬅ Back to Dashboard</a>
</div>

<!-- ===== SUPERVISION FOOTER ===== -->
<div class="footer-supervised">
    Supervised by Director FIA Karachi Zone – Muntazir Mehdi (PSP)
</div>

</body>
</html>
