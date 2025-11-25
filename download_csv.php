<?php
include 'config.php';

$from = $_POST['from'];
$to   = $_POST['to'];

header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=complaints_$from-$to.csv");

$output = fopen("php://output", "w");

fputcsv($output, ["ID", "Circle", "Complaint No", "Allegation", "Status", "Date Received", "Action"]);

$query = $conn->prepare("
    SELECT id, circle, complaint_no, allegation, status, date_received, action
    FROM complaints
    WHERE DATE(date_received) BETWEEN ? AND ?
    ORDER BY date_received DESC
");
$query->bind_param("ss", $from, $to);
$query->execute();
$result = $query->get_result();

while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
exit;
