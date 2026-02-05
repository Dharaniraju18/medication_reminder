<?php
include 'config/db.php'; // Changed path to match profile.php
session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    die(json_encode(['error' => 'Unauthorized']));
}

header('Content-Type: application/json');

try {
    $userId = $_SESSION['user_id'];
    $filter = $_GET['status'] ?? 'all';

    $query = "SELECT m.name, m.dosage, l.status, l.log_date 
              FROM medication_status_log l 
              JOIN medications m ON m.id = l.medication_id 
              WHERE l.user_id = ?";
    $params = [$userId];

    if ($filter === 'taken') {
        $query .= " AND l.status = 1";
    } elseif ($filter === 'missed') {
        $query .= " AND l.status = 0";
    }

    $stmt = $conn->prepare($query);
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("i", $userId);
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }

    $result = $stmt->get_result();
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode($data);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>