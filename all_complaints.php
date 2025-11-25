<?php
session_start();
include 'config.php';

// ===== ACCESS CONTROL =====
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "main_admin") {
    header("Location: index.php");
    exit;
}

// ===== UPDATE STATUS =====
if (isset($_POST["update_id"]) && isset($_POST["update_status"])) {
    $stmt = $conn->prepare("UPDATE complaints SET status=? WHERE id=?");
    $stmt->bind_param("si", $_POST["update_status"], $_POST["update_id"]);
    $stmt->execute();
    header("Location: " . $_SERVER['PHP_SELF'] . '?' . $_SERVER['QUERY_STRING']);
    exit;
}

// ===== DELETE COMPLAINT =====
if (isset($_POST["delete_id"])) {
    $delete_stmt = $conn->prepare("DELETE FROM complaints WHERE id=?");
    $delete_stmt->bind_param("i", $_POST["delete_id"]);
    $delete_stmt->execute();
    header("Location: " . $_SERVER['PHP_SELF'] . '?' . $_SERVER['QUERY_STRING']);
    exit;
}

// ===== DOWNLOAD CSV =====
if (isset($_GET['download']) && $_GET['download'] == 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename=complaints.csv');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['S.No', 'Circle', 'Complaint No', 'Allegation', 'Status', 'Date Received']);

    $where = " WHERE 1=1 ";
    $params = [];
    $types = "";

    if (!empty($_GET['search'])) {
        $search = "%" . $_GET['search'] . "%";
        $where .= " AND (circle LIKE ? OR sn LIKE ? OR allegation LIKE ? OR status LIKE ? OR date_of_receiving LIKE ?)";
        $params = array_merge($params, array_fill(0, 5, $search));
        $types .= "sssss";
    }

    if (!empty($_GET['status']) && $_GET['status'] !== "All") {
        $where .= " AND status=?";
        $params[] = $_GET['status'];
        $types .= "s";
    }

    if (!empty($_GET['from_date']) && !empty($_GET['to_date'])) {
        $where .= " AND date_of_receiving BETWEEN ? AND ?";
        $params[] = $_GET['from_date'];
        $params[] = $_GET['to_date'];
        $types .= "ss";
    }

    $sql_csv = "SELECT * FROM complaints $where ORDER BY date_of_receiving DESC";
    $stmt_csv = $conn->prepare($sql_csv);

    if (!empty($params)) {
        $stmt_csv->bind_param($types, ...$params);
    }

    $stmt_csv->execute();
    $result_csv = $stmt_csv->get_result();

    $sno = 1;
    while ($row = $result_csv->fetch_assoc()) {
        fputcsv($output, [
            $sno++,
            $row['circle'],
            $row['sn'],
            $row['allegation'],
            $row['status'],
            $row['date_of_receiving']
        ]);
    }

    fclose($output);
    exit;
}

// ===== FILTERS =====
$search = $_GET['search'] ?? '';
$status_filter = $_GET['status'] ?? '';
$from_date = $_GET['from_date'] ?? '';
$to_date = $_GET['to_date'] ?? '';

$where = " WHERE 1=1 ";
$params = [];
$types = "";

if (!empty($search)) {
    $where .= " AND (circle LIKE ? OR sn LIKE ? OR allegation LIKE ? OR status LIKE ? OR date_of_receiving LIKE ?)";
    $searchValue = "%$search%";
    $params = array_merge($params, array_fill(0, 5, $searchValue));
    $types .= "sssss";
}

if (!empty($status_filter) && $status_filter != "All") {
    $where .= " AND status=?";
    $params[] = $status_filter;
    $types .= "s";
}

if (!empty($from_date) && !empty($to_date)) {
    $where .= " AND date_of_receiving BETWEEN ? AND ?";
    $params[] = $from_date;
    $params[] = $to_date;
    $types .= "ss";
}

// ===== PAGINATION =====
$limit = 10;
$page = max(1, intval($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;

$sql = "SELECT * FROM complaints $where ORDER BY date_of_receiving DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);

$bind_types = $types . "ii";
$params[] = $limit;
$params[] = $offset;

$stmt->bind_param($bind_types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$prev_page = ($page > 1) ? $page - 1 : null;
$next_page = ($result->num_rows == $limit) ? $page + 1 : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Complaints - FIA CMS</title>
<style>
body {
    font-family: Arial, sans-serif;
    background-color: #e8eef4;
    margin: 20px;
}
h1 {
    margin-bottom: 20px;
    color: #003366;
}
.table-container {
    background-color: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 6px 12px rgba(0,0,0,0.1);
}
table {
    border-collapse: collapse;
    width: 100%;
    border-radius: 12px;
    overflow: hidden;
}
th, td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}
th {
    background: linear-gradient(to right, #003366, #0059b3);
    color: #fff;
}
tr:nth-child(even) { background-color: #f4f7fa; }
tr:hover { background-color: #d6e4f0; transition: 0.3s; }

.status-pending { background-color: #f44336; color: #fff; font-weight:bold; text-align:center; border-radius: 5px; padding: 4px 6px; }
.status-inreview { background-color: #ffeb3b; color: #000; font-weight:bold; text-align:center; border-radius: 5px; padding: 4px 6px; }
.status-completed { background-color: #4caf50; color: #fff; font-weight:bold; text-align:center; border-radius: 5px; padding: 4px 6px; }

input[type="text"], select, input[type="date"] {
    padding: 6px;
    margin-right: 5px;
    border: 1px solid #ccc;
    border-radius: 5px;
}
button {
    padding: 6px 12px;
    border-radius: 5px;
    border: none;
    cursor: pointer;
    background-color: #003366;
    color: #fff;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    transition: 0.3s;
}
button:hover { background-color: #0059b3; }
button.delete-btn { background-color: #f44336; }
button.delete-btn:hover { background-color: #d32f2f; }

.back-dashboard, .download-csv {
    display:inline-block;
    padding: 8px 16px;
    margin-bottom: 15px;
    border-radius: 5px;
    color: #fff;
    text-decoration: none;
}
.back-dashboard { background-color: #003366; }
.back-dashboard:hover { background-color: #0059b3; }
.download-csv { background-color: #4caf50; margin-left: 10px; }
.download-csv:hover { background-color: #45a049; }

.pagination {
    margin-top: 20px;
    text-align: center;
}
.pagination a {
    margin: 0 5px;
    padding: 8px 14px;
    background-color: #003366;
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
    transition: 0.3s;
}
.pagination a:hover { background-color: #0059b3; }
</style>
</head>
<body>

<h1>All Complaints</h1>

<a href="admin_dashboard.php" class="back-dashboard">&#8592; Back to Dashboard</a>

<?php
$clean_get = $_GET;
unset($clean_get['page']);
$csv_link = "?download=csv&" . http_build_query($clean_get);
?>
<a href="<?= $csv_link ?>" class="download-csv">&#8681; Download CSV</a>

<form method="get" style="margin-bottom:20px;">
    <input type="text" name="search" placeholder="Search..." value="<?= htmlspecialchars($search) ?>">
    <select name="status">
        <option value="All" <?= $status_filter=='All'?'selected':'' ?>>All Status</option>
        <option value="Pending" <?= $status_filter=='Pending'?'selected':'' ?>>Pending</option>
        <option value="In Review" <?= $status_filter=='In Review'?'selected':'' ?>>In Review</option>
        <option value="Completed" <?= $status_filter=='Completed'?'selected':'' ?>>Completed</option>
    </select>
    <input type="date" name="from_date" value="<?= htmlspecialchars($from_date) ?>">
    <input type="date" name="to_date" value="<?= htmlspecialchars($to_date) ?>">
    <button type="submit">Filter</button>
</form>

<div class="table-container">
<table>
    <tr>
        <th>S.No</th>
        <th>Circle</th>
        <th>Complaint No</th>
        <th>Allegation</th>
        <th>Status</th>
        <th>Date Received</th>
        <th>Action</th>
    </tr>

    <?php if($result->num_rows > 0): ?>
        <?php $sno = ($page - 1) * $limit + 1; ?>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $sno++ ?></td>
            <td><?= htmlspecialchars($row['circle']) ?></td>
            <td><?= htmlspecialchars($row['sn']) ?></td>
            <td><?= htmlspecialchars($row['allegation']) ?></td>

            <td class="<?=
                $row['status']=='Pending' ? 'status-pending' :
                ($row['status']=='In Review' ? 'status-inreview' : 'status-completed')
            ?>">
                <?= htmlspecialchars($row['status']) ?>
            </td>

            <td><?= htmlspecialchars($row['date_of_receiving']) ?></td>

            <td>
                <form method="post" style="display:inline-block;">
                    <input type="hidden" name="update_id" value="<?= $row['id'] ?>">
                    <select name="update_status">
                        <option value="Pending" <?= $row['status']=='Pending'?'selected':'' ?>>Pending</option>
                        <option value="In Review" <?= $row['status']=='In Review'?'selected':'' ?>>In Review</option>
                        <option value="Completed" <?= $row['status']=='Completed'?'selected':'' ?>>Completed</option>
                    </select>
                    <button type="submit">Update</button>
                </form>

                <form method="post" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this complaint?');">
                    <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                    <button type="submit" class="delete-btn">Delete</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="7" style="text-align:center;">No complaints found.</td></tr>
    <?php endif; ?>
</table>
</div>

<div class="pagination">
    <?php if($prev_page): ?>
        <a href="?<?= http_build_query(array_merge($_GET, ['page'=>$prev_page])) ?>">&laquo; Previous</a>
    <?php endif; ?>
    <?php if($next_page): ?>
        <a href="?<?= http_build_query(array_merge($_GET, ['page'=>$next_page])) ?>">Next &raquo;</a>
    <?php endif; ?>
</div>

</body>
</html>
