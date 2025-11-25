<?php
session_start();
include 'config.php';

/* ===================== SESSION & ROLE CHECK ===================== */
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

$user   = $_SESSION["user"];
$role   = $_SESSION["role"];
$circle = $_SESSION["circle"] ?? null;

// Main admin can see all circles, circle admin must have circle assigned
if ($role !== "main_admin" && empty($circle)) {
    die("Error: No circle assigned.");
}

/* ===================== ADD COMPLAINT ===================== */
if (isset($_POST["add_complaint"])) {
    $stmt = $conn->prepare("
        INSERT INTO complaints (circle, sn, allegation, status, approx_time, date_of_receiving, reason, disposal)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "ssssssss",
        $circle,
        $_POST["sno"],
        $_POST["allegation"],
        $_POST["status"],
        $_POST["time"],
        $_POST["date"],
        $_POST["reason"],
        $_POST["disposal"]
    );
    $stmt->execute();
    $_SESSION['message'] = "Complaint added successfully!";
    header("Location: dashboard.php");
    exit;
}

/* ===================== UPDATE STATUS ===================== */
if (isset($_POST["update_id"])) {
    $stmt = $conn->prepare("UPDATE complaints SET status=? WHERE id=?");
    $stmt->bind_param("si", $_POST["update_status"], $_POST["update_id"]);
    $stmt->execute();
    $_SESSION['message'] = "Status updated successfully!";
    header("Location: dashboard.php");
    exit;
}

/* ===================== IMPORT CSV ===================== */
if (isset($_POST["circle_import_submit"]) && !empty($_FILES["circle_import_file"]["name"])) {

    if (empty($circle)) {
        $_SESSION['message'] = "Circle not set. Cannot import CSV.";
        header("Location: dashboard.php");
        exit;
    }

    $file = $_FILES["circle_import_file"]["tmp_name"];
    $ext = strtolower(pathinfo($_FILES["circle_import_file"]["name"], PATHINFO_EXTENSION));

    if ($ext !== "csv") {
        $_SESSION['message'] = "Only CSV files allowed!";
        header("Location: dashboard.php");
        exit;
    }

    $handle = fopen($file, "r");
    $row_count = 0;
    $imported_count = 0;

    while (($row = fgetcsv($handle, 3000, ",")) !== FALSE) {
        $row_count++;
        if ($row_count == 1) continue; // Skip header
        if (count($row) < 3) continue;

        $sn          = trim($row[0] ?? "");
        $allegation  = trim($row[1] ?? "");
        $status      = trim($row[2] ?? "");
        $approx_time = trim($row[3] ?? "");

        $raw_date = trim($row[4] ?? "");
        $date_received = (!empty($raw_date) && strtotime($raw_date)) ?
            date('Y-m-d', strtotime($raw_date)) :
            date("Y-m-d");

        $reason   = trim($row[5] ?? "");
        $disposal = trim($row[6] ?? "");

        $stmt = $conn->prepare("
            INSERT INTO complaints (circle, sn, allegation, status, approx_time, date_of_receiving, reason, disposal)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            "ssssssss",
            $circle, $sn, $allegation, $status, $approx_time, $date_received, $reason, $disposal
        );
        $stmt->execute();
        $imported_count++;
    }

    fclose($handle);

    $_SESSION['message'] = "$imported_count records imported successfully!";
    header("Location: dashboard.php");
    exit;
}

/* ===================== FETCH COMPLAINTS ===================== */
$stmt = $conn->prepare("SELECT * FROM complaints WHERE circle=? ORDER BY created_at DESC");
$stmt->bind_param("s", $circle);
$stmt->execute();
$result = $stmt->get_result();

/* ===================== STATUS COLORS ===================== */
function getStatusColor($status, $date_of_receiving = null) {
    $s = strtolower(trim($status));

    if ($s === "pending") {
        if ($date_of_receiving) {
            $days = (strtotime(date("Y-m-d")) - strtotime($date_of_receiving)) / 86400;
            return ($days > 15) ? "#b30000" : "#cc6600";
        }
        return "#cc6600";
    }

    if ($s === "in review") return "#b38f00";
    if (in_array($s, ["completed", "closed", "finalized"])) return "#007a33";

    return "#ffffff";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($circle ?? 'Dashboard') ?> Dashboard - FIA CMS</title>
<link rel="stylesheet" href="style.css">
<style>
body { font-family: Arial, sans-serif; margin:0; padding:0; background:#f4f6f8; color:#333; }
.dash { padding: 20px; max-width: 1300px; margin:auto; }
.fia-header { display:flex; align-items:center; background:#002b5c; color:white; padding:15px 30px; border-radius:8px; margin-bottom:20px; }
.fia-logo { height:80px; margin-right:25px; }
.fia-header-center { text-align:center; flex:1; }
.fia-header-center h1 { margin:0; font-size:28px; font-weight:bold; }
.fia-header-center p { margin:0; font-size:16px; font-weight:500; }
.button-container { display:flex; gap:15px; margin-bottom:20px; flex-wrap:wrap; }
.import-btn, .logout-btn { display:inline-block; padding:10px 25px; border-radius:8px; font-size:15px; font-weight:bold; text-decoration:none; cursor:pointer; transition:all 0.3s ease; border:none; color:white; }
.import-btn { background:#0050c8; }
.import-btn:hover { background:#003d99; }
.logout-btn { background:#d9534f; }
.logout-btn:hover { background:#b52b27; }
.add-form-container { background:#f1f1f1; padding:20px; border-radius:12px; margin-bottom:25px; box-shadow:0 2px 6px rgba(0,0,0,0.1); }
.add-form label { display:block; margin-top:10px; font-weight:bold; font-size:14px; }
.add-form input, .add-form select, .add-form textarea, .add-form button { padding:10px; margin-top:5px; border-radius:6px; border:1px solid #ccc; width:100%; font-size:14px; }
.add-form textarea { resize:vertical; height:120px; }
.add-form button { background:#28a745; color:#fff; border:none; cursor:pointer; font-weight:bold; margin-top:15px; }
.add-form button:hover { background:#1e7e34; }
.table-container { overflow-x:auto; }
table { border-collapse:collapse; width:100%; background:white; box-shadow:0 2px 6px rgba(0,0,0,0.1); }
th, td { border:1px solid #000; padding:10px; text-align:left; }
th { background:#004080; color:white; font-size:15px; font-weight:bold; }
th:nth-child(3), td:nth-child(3) { width:500px; }
.update-btn { padding:6px 12px; background:#0050c8; color:white; border:none; border-radius:6px; cursor:pointer; font-weight:bold; transition:all 0.3s ease; }
.update-btn:hover { background:#003d99; }
</style>
</head>
<body>

<header class="fia-header">
    <div><img src="FIA.jpeg" class="fia-logo"></div>
    <div class="fia-header-center">
        <h1>Federal Investigation Agency</h1>
        <p>Complaint Management System</p>
    </div>
</header>

<div class="dash">
    <h2><?= htmlspecialchars($circle ?? 'Dashboard') ?> Dashboard</h2>

    <?php
    if (isset($_SESSION['message'])) {
        echo "<script>alert('" . addslashes($_SESSION['message']) . "');</script>";
        unset($_SESSION['message']);
    }
    ?>

    <div class="button-container">
        <a href="logout.php" class="logout-btn">Logout</a>

        <form method="post" enctype="multipart/form-data">
            <label class="import-btn">
                📥 Import CSV
                <input type="file" name="circle_import_file" style="display:none" onchange="this.form.submit()">
            </label>
            <input type="hidden" name="circle_import_submit" value="1">
        </form>
    </div>

    <div class="add-form-container">
        <h3>Add Complaint</h3>
        <form method="post" class="add-form">
            <input type="hidden" name="add_complaint" value="1">
            <label>KHI / E-office / PMDU / Direct complaint No.</label>
            <input name="sno" required>
            <label>Allegation / Description</label>
            <textarea name="allegation" required></textarea>
            <label>Status</label>
            <select name="status">
                <option>Pending</option>
                <option>In Review</option>
                <option>Completed</option>
                <option>Closed</option>
                <option>Finalized</option>
            </select>
            <label>Approx Time</label>
            <input name="time">
            <label>Date of Receiving</label>
            <input type="date" name="date" required>
            <label>Reason of Pendency</label>
            <input name="reason">
            <label>Disposal Remarks</label>
            <input name="disposal">
            <button type="submit">Submit Complaint</button>
        </form>
    </div>

    <div class="table-container">
        <table>
            <tr>
                <th>Circle</th>
                <th>S.No</th>
                <th>Allegation</th>
                <th>Status</th>
                <th>Approx Time</th>
                <th>Date of Receiving</th>
                <th>Reason</th>
                <th>Disposal</th>
                <th>Actions</th>
            </tr>

            <?php while ($r = $result->fetch_assoc()):
                $color = getStatusColor($r['status'], $r['date_of_receiving']);
            ?>
            <tr style="background-color: <?= $color ?>;">
                <td><?= htmlspecialchars($r['circle']) ?></td>
                <td><?= htmlspecialchars($r['sn']) ?></td>
                <td><?= htmlspecialchars($r['allegation']) ?></td>
                <td><?= htmlspecialchars($r['status']) ?></td>
                <td><?= htmlspecialchars($r['approx_time']) ?></td>
                <td><?= htmlspecialchars($r['date_of_receiving']) ?></td>
                <td><?= htmlspecialchars($r['reason']) ?></td>
                <td><?= htmlspecialchars($r['disposal']) ?></td>
                <td>
                    <form method="post" style="display:inline-block;">
                        <input type="hidden" name="update_id" value="<?= $r['id'] ?>">
                        <select name="update_status">
                            <option <?= $r['status']=="Pending" ? "selected" : "" ?>>Pending</option>
                            <option <?= $r['status']=="In Review" ? "selected" : "" ?>>In Review</option>
                            <option <?= $r['status']=="Completed" ? "selected" : "" ?>>Completed</option>
                            <option <?= $r['status']=="Closed" ? "selected" : "" ?>>Closed</option>
                            <option <?= $r['status']=="Finalized" ? "selected" : "" ?>>Finalized</option>
                        </select>
                        <button type="submit" class="update-btn">Update</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

<?php $conn->close(); ?>
</body>
</html>
