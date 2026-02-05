<?php
// Set timezone
date_default_timezone_set('Asia/Kolkata');
echo "🕒 Script started...\n";

require_once 'config/db.php';
require_once 'vendor/autoload.php'; // Twilio SDK

use Twilio\Rest\Client;

// Twilio credentials
$sid = "";
$token = "";
$twilio_number = "";

$client = new Client($sid, $token);

// Current time and date
$current_time = date('H:i:00'); // Matches format stored in reminder_time
$current_datetime = date('Y-m-d H:i:s');
$current_date = date('Y-m-d');

echo "⏰ Current time: $current_time\n";
echo "📅 Current date: $current_date\n";

// Fetch due medications
$sql = "SELECT 
            medications.id AS medication_id,
            users.id AS user_id,
            medications.name AS medication_name,
            medications.dosage,
            users.phone,
            medications.reminder_time,
            medications.reminder_sent_time,
            medications.today_status
        FROM 
            medications
        JOIN 
            users ON users.id = medications.user_id
        WHERE 
            ? BETWEEN medications.start_date AND medications.end_date
            AND medications.today_status IS NULL";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $current_date);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $medication_id = $row['medication_id'];
    $phone = $row['phone'];
    $medicine = $row['medication_name'];
    $dosage = $row['dosage'];
    $reminder_time = $row['reminder_time'];
    $reminder_sent_time = $row['reminder_sent_time'];

    $should_send = false;

    if ($reminder_sent_time === null) {
        // First-time send when time matches exactly
        if ($current_time == $reminder_time) {
            $should_send = true;
        }
    } else {
        // Already sent, resend after 5 minutes if still not marked
        $last_sent = strtotime($reminder_sent_time);
        if ((time() - $last_sent) >= 300) { // 5 minutes
            $should_send = true;
        }
    }

    if ($should_send) {
        try {
            $client->messages->create(
                $phone,
                [
                    'from' => $twilio_number,
                    'body' => "🔔 Reminder: It's time to take your medicine: $medicine (Dosage: $dosage). Please update your status."
                ]
            );
            echo "✅ SMS sent to {$phone} for {$medicine}\n";

            // Update reminder_sent_time
            $update_sql = "UPDATE medications SET reminder_sent_time = ? WHERE id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("si", $current_datetime, $medication_id);
            $update_stmt->execute();
            $update_stmt->close();
        } catch (Exception $e) {
            echo "❌ Error sending SMS to {$phone}: " . $e->getMessage() . "\n";
        }
    }
}

$stmt->close();
$conn->close();
echo "✅ Script completed.\n";
?>
