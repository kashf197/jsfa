<?php
session_start();
include 'config.php'; // Make sure config.php defines $conn

// ===== Access Control =====
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "main_admin") {
    die("Unauthorized access");
}

// Initialize variables
$complaints = [];
$start_date = $end_date = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';

    if ($start_date && $end_date) {
        $stmt = $conn->prepare("SELECT * FROM complaints WHERE DATE(created_at) BETWEEN ? AND ? ORDER BY created_at DESC");
        $stmt->bind_param("ss", $start_date, $end_date);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $complaints[] = $row;
            }
        }
        $stmt->close();
    }
}

// Handle CSV download
if (isset($_POST['download_csv'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="complaints_between_dates.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['S.No', 'Allegation', 'Status', 'Time', 'Date', 'Reason', 'Disposal']);

    foreach ($complaints as $row) {
        fputcsv($output, [
            $row['sno'] ?? '',
            $row['allegation'] ?? '',
            $row['status'] ?? '',
            $row['time'] ?? '',
            $row['date'] ?? '',
            $row['reason'] ?? '',
            $row['disposal'] ?? ''
        ]);
    }

    fclose($output);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Search Complaints Between Dates - FIA CMS</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; background: #f8f9fa; }
h1 { color: #007bff; }
form { margin-bottom: 20px; }
input[type="date"], input[type="submit"], button { padding: 8px 12px; margin-right: 10px; border-radius: 4px; border: 1px solid #ccc; }
input[type="submit"] { background-color: #007bff; color: white; border: none; cursor: pointer; }
input[type="submit"]:hover { background-color: #0056b3; }
button { background-color: #28a745; color: white; border: none; cursor: pointer; }
button:hover { background-color: #218838; }
a.back-btn { display: inline-block; margin-bottom: 15px; padding: 8px 12px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 4px; }
a.back-btn:hover { background-color: #5a6268; }
table { border-collapse: collapse; width: 100%; margin-top: 20px; background: #fff; }
th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
th { background-color: #007bff; color: #fff; }
tr:nth-child(even) { background-color: #f2f2f2; }
</style>
</head>
<body>

<h1>Search Complaints Between Dates</h1>

<a href="admin_dashboard.php" class="back-btn">← Back to Admin Dashboard</a>

<form method="POST">
    Start Date: <input type="date" name="start_date" value="<?= htmlspecialchars($start_date) ?>" required>
    End Date: <input type="date" name="end_date" value="<?= htmlspecialchars($end_date) ?>" required>
    <input type="submit" value="Search">
    <?php if (!empty($complaints)): ?>
        <button type="submit" name="download_csv">Download CSV</button>
    <?php endif; ?>
</form>

<?php if (!empty($complaints)): ?>
<table>
    <tr>
        <th>S.No</th>
        <th>Allegation</th>
        <th>Status</th>
        <th>Time</th>
        <th>Date</th>
        <th>Reason</th>
        <th>Disposal</th>
    </tr>
    <?php foreach ($complaints as $row): ?>
    <tr>
        <td><?= htmlspecialchars($row['sno'] ?? '') ?></td>
        <td><?= htmlspecialchars($row['allegation'] ?? '') ?></td>
        <td><?= htmlspecialchars($row['status'] ?? '') ?></td>
        <td><?= htmlspecialchars($row['time'] ?? '') ?></td>
        <td><?= htmlspecialchars($row['date'] ?? '') ?></td>
        <td><?= htmlspecialchars($row['reason'] ?? '') ?></td>
        <td><?= htmlspecialchars($row['disposal'] ?? '') ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
<p>No records found for the selected dates.</p>
<?php endif; ?>

</body>
</html>

<?php $conn->close(); ?>
