<?php
session_start();
include('config/db.php');

 // your database connection file

if (!isset($_SESSION['user_id'])) {
  header("Location: auth/login.php");
  exit();
}

$user_id = $_SESSION['user_id'];
$name = $_POST['name'];
$dosage = $_POST['dosage'];
$frequency = $_POST['frequency'];
$reminder_time = $_POST['reminder_time'];
$start_date = $_POST['start_date'];
$end_date = $_POST['end_date'];


$sql = "INSERT INTO medications (user_id, name, dosage, frequency, reminder_time, start_date, end_date)
        VALUES (?, ?, ?, ?, ?, ?, ?)";


$stmt = $conn->prepare($sql);
$stmt->bind_param("issssss", $user_id, $name, $dosage, $frequency, $reminder_time, $start_date, $end_date);


if ($stmt->execute()) {
  header("Location: dashboard.php");
exit();
} else {
  echo "❌ Error: " . $conn->error;
}

?>
