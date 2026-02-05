<?php
session_start();
include('config/db.php');

if (!isset($_SESSION['user_id'])) {
  echo "Unauthorized"; exit;
}

$user_id = $_SESSION['user_id'];
$id = $_POST['id'];
$name = $_POST['name'];
$dosage = $_POST['dosage'];
$frequency = $_POST['frequency'];
$reminder_time = $_POST['reminder_time'];
$start_date = $_POST['start_date'];
$end_date = $_POST['end_date'];

$sql = "UPDATE medications SET name=?, dosage=?, frequency=?, reminder_time=?, start_date=?, end_date=? 
        WHERE id=? AND user_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssii", $name, $dosage, $frequency, $reminder_time, $start_date, $end_date, $id, $user_id);

if ($stmt->execute()) {
  echo "success";
} else {
  echo "error: " . $conn->error;
}
?>
