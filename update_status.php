<?php
session_start();
require 'config/db.php'; // Adjust path if needed

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $medicationId = intval($_POST['medication_id']);
    $status = strtolower(trim($_POST['status'])); // Ensure lowercase (taken/missed)
    $userId = $_SESSION['user_id'];
    $logDate = date('Y-m-d');
    $success = false;

    // First, insert or update medication_log
    $stmt = $conn->prepare("SELECT id FROM medication_log WHERE medication_id = ? AND user_id = ? AND log_date = ?");
    $stmt->bind_param("iis", $medicationId, $userId, $logDate);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Update
        $update = $conn->prepare("UPDATE medication_log SET status = ? WHERE medication_id = ? AND user_id = ? AND log_date = ?");
        $update->bind_param("siis", $status, $medicationId, $userId, $logDate);
        $success = $update->execute();
    } else {
        // Insert
        $insert = $conn->prepare("INSERT INTO medication_log (medication_id, user_id, status, log_date) VALUES (?, ?, ?, ?)");
        $insert->bind_param("iiss", $medicationId, $userId, $status, $logDate);
        $success = $insert->execute();
    }

    // Always update today's status in medications table
    $updateStatus = $conn->prepare("UPDATE medications SET today_status = ? WHERE id = ?");
    $updateStatus->bind_param("si", $status, $medicationId);
    $updateSuccess = $updateStatus->execute();

    if (!$updateSuccess) {
        error_log("❌ Failed to update today_status: " . $updateStatus->error);
    }

    echo json_encode(['success' => $success && $updateSuccess]);
}
?>
