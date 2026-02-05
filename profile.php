<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

require_once 'config/db.php';

$userId = $_SESSION['user_id'];

// Fetch user data
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Fetch latest medication log per medicine for this user
$summaryQuery = "
    SELECT 
        m.name AS medicine_name,
        l.status
    FROM 
        medication_log l
    JOIN 
        medications m ON m.id = l.medication_id
    INNER JOIN (
        SELECT medication_id, MAX(log_date) AS latest_log
        FROM medication_log
        WHERE user_id = ?
        GROUP BY medication_id
    ) latest ON latest.medication_id = l.medication_id AND latest.latest_log = l.log_date
    WHERE 
        l.user_id = ?
    ORDER BY 
        l.status DESC, m.name
";

$stmt = $conn->prepare($summaryQuery);
$stmt->bind_param("ii", $userId, $userId);
$stmt->execute();
$result = $stmt->get_result();

$medicationSummary = [];
while ($row = $result->fetch_assoc()) {
    $medicationSummary[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Profile</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary: #4361ee;
      --primary-light: #e0e7ff;
      --secondary: #3f37c9;
      --text: #2b2d42;
      --text-light: #8d99ae;
      --background: #f8f9fa;
      --white: #ffffff;
      --success: #4cc9f0;
      --danger: #f72585;
      --border-radius: 12px;
      --shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }
    
    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--background);
      margin: 0;
      padding: 20px;
      color: var(--text);
    }
    
    .profile-card {
      max-width: 700px;
      margin: 30px auto;
      background: var(--white);
      padding: 40px;
      border-radius: var(--border-radius);
      box-shadow: var(--shadow);
      position: relative;
      overflow: hidden;
    }
    
    .profile-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 8px;
      background: linear-gradient(90deg, var(--primary), var(--secondary));
    }
    
    h2 {
      text-align: center;
      color: var(--primary);
      margin-bottom: 30px;
      font-size: 28px;
      font-weight: 600;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }
    
    h3 {
      text-align: center;
      color: var(--secondary);
      margin: 30px 0 20px;
      font-size: 22px;
      font-weight: 500;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }
    
    .info {
      background-color: var(--primary-light);
      padding: 25px;
      border-radius: var(--border-radius);
      margin-bottom: 30px;
    }
    
    .info p {
      font-size: 16px;
      margin: 12px 0;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    
    .info p strong {
      font-weight: 500;
      color: var(--secondary);
      min-width: 120px;
    }
    
    table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      margin-top: 20px;
      background: var(--white);
      border-radius: var(--border-radius);
      overflow: hidden;
      box-shadow: var(--shadow);
    }
    
    th, td {
      padding: 15px;
      text-align: left;
      border-bottom: 1px solid #f0f0f0;
    }
    
    th {
      background-color: var(--primary-light);
      color: var(--secondary);
      font-weight: 500;
      text-transform: uppercase;
      font-size: 14px;
      letter-spacing: 0.5px;
    }
    
    tr:last-child td {
      border-bottom: none;
    }
    
    tr:hover td {
      background-color: rgba(67, 97, 238, 0.05);
    }
    
    .status-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 6px 12px;
      border-radius: 20px;
      font-size: 14px;
      font-weight: 500;
    }
    
    .status-taken {
      background-color: rgba(76, 201, 240, 0.1);
      color: var(--success);
    }
    
    .status-missed {
      background-color: rgba(247, 37, 133, 0.1);
      color: var(--danger);
    }
    
    .back-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      width: fit-content;
      margin: 40px auto 0;
      background-color: var(--primary);
      color: var(--white);
      padding: 12px 24px;
      text-decoration: none;
      border-radius: var(--border-radius);
      font-weight: 500;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(67, 97, 238, 0.2);
    }
    
    .back-btn:hover {
      background-color: var(--secondary);
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(67, 97, 238, 0.3);
    }
    
    .empty-state {
      text-align: center;
      padding: 20px;
      color: var(--text-light);
    }
    
    @media (max-width: 768px) {
      .profile-card {
        padding: 25px;
      }
      
      th, td {
        padding: 12px 10px;
      }
      
      .info p {
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
      }
      
      .info p strong {
        min-width: auto;
      }
    }
  </style>
</head>
<body>

<div class="profile-card">
  <h2><i class="fas fa-user-circle"></i> My Profile</h2>
  
  <div class="info">
    <p><strong><i class="fas fa-user"></i> Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
    <p><strong><i class="fas fa-envelope"></i> Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
    <p><strong><i class="fas fa-phone"></i> Phone Number:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
  </div>

  <h3><i class="fas fa-pills"></i> Latest Medication Status</h3>
  
  <table>
    <thead>
      <tr>
        <th>Status</th>
        <th>Medicine Name</th>
      </tr>
    </thead>
    <tbody>
      <?php if (count($medicationSummary) > 0): ?>
        <?php foreach ($medicationSummary as $row): ?>
          <tr>
            <td>
              <span class="status-badge <?= $row['status'] == 'taken' ? 'status-taken' : 'status-missed' ?>">
                <i class="fas <?= $row['status'] == 'taken' ? 'fa-check-circle' : 'fa-times-circle' ?>"></i>
                <?= $row['status'] == 'taken' ? 'Taken' : 'Missed' ?>
              </span>
            </td>
            <td><?= htmlspecialchars($row['medicine_name']) ?></td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="2" class="empty-state">
            <i class="fas fa-clipboard-list"></i>
            <p>No medication records found</p>
          </td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>

  <a href="dashboard.php" class="back-btn">
    <i class="fas fa-arrow-left"></i> Back to Dashboard
  </a>
</div>

</body>
</html>