<?php
session_start();
include('config/db.php');

if (!isset($_SESSION['user_id'])) {
  http_response_code(401);
  echo json_encode(["error" => "Unauthorized"]);
  exit();
}

$user_id = $_SESSION['user_id'];
$query = "SELECT m.*, 
                 ms.status AS today_status 
          FROM medications m 
          LEFT JOIN medication_status_log ms 
          ON m.id = ms.medication_id AND ms.user_id = ? AND ms.log_date = CURDATE() 
          WHERE m.user_id = ?";

$sql = "SELECT * FROM medications WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$medications = [];

while ($row = $result->fetch_assoc()) {
  $medications[] = $row;
}

header('Content-Type: application/json');
echo json_encode($medications);
?>
