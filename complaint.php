<?php
session_start();
include 'config.php';

// Access control: only main_admin
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "main_admin") {
    header("Location: index.php");
    exit;
}

$user = $_SESSION["user"];

// Fetch all complaints ordered by creation date
$result = $conn->query("SELECT * FROM complaints ORDER BY created_at DESC");
if (!$result) {
    die("Query failed: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Complaints - FIA CMS</title>
<link rel="stylesheet" href="style.css">
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
h1 { margin-bottom: 20px; }
table { border-collapse: collapse; width: 100%; }
th, td { border: 1px solid #000; padding: 8px; text-align: left; }
th { background-color: #f2f2f2; }
a { text-decoration: none; color: blue; }
</style>
</head>
<body>

<header>
<h1>All Complaints</h1>
<p>Logged in as: <?= htmlspecialchars($user) ?> (Main Admin)</p>
<a href="main_admin_dashboard.php">Back to Dashboard</a> | 
<a href="logout.php">Logout</a>
</header>

<table>
<tr>
    <th>ID</th>
    <th>Circle</th>
    <th>S.No</th>
    <th>Allegation</th>
    <th>Status</th>
    <th>Approx. Time</th>
    <th>Date_of_receiving</th>
    <th>Reason</th>
    <th>Disposal</th>
    <th>Created At</th>
    <th>Action</th>
</tr>

<?php while ($r = $result->fetch_assoc()): ?>
<tr>
    <td><?= $r['id'] ?? '-' ?></td>
    <td><?= htmlspecialchars($r['circle'] ?? '') ?></td>
    <td><?= htmlspecialchars($r['sn'] ?? '') ?></td>
    <td><?= htmlspecialchars($r['allegation'] ?? '') ?></td>
    <td><?= htmlspecialchars($r['status'] ?? '') ?></td>
    <td><?= htmlspecialchars($r['approx_time'] ?? '') ?></td>
    <td><?= htmlspecialchars($r['date_of_receiving'] ?? '') ?></td>
    <td><?= htmlspecialchars($r['reason'] ?? '') ?></td>
    <td><?= htmlspecialchars($r['disposal'] ?? '') ?></td>
    <td><?= $r['created_at'] ?? '-' ?></td>
    <td><a href="update_status.php?id=<?= $r['id'] ?>">Update</a></td>
</tr>
<?php endwhile; ?>

</table>

<!-- ===== SUPERVISION FOOTER ===== -->
<?php include 'footer_supervised.php'; ?>

</body>
</html>
