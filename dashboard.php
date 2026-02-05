<?php 

session_start(); 

 

// If user is not logged in, redirect to login page 

if (!isset($_SESSION['user_id'])) { 

  header("Location: index.php"); 

  exit(); 

} 

 

// Example data (in a real-world application, this would come from a database) 

require_once 'config/db.php'; 

$userId = $_SESSION['user_id']; 

$query = "SELECT name FROM users WHERE id = ?"; 

$stmt = $conn->prepare($query); 

$stmt->bind_param("i", $userId); 

$stmt->execute(); 

$result = $stmt->get_result(); 

$user = $result->fetch_assoc(); 

 

// Make sure this file contains your DB connection 

if (isset($_POST['logout'])) { 

  session_destroy(); 

  header("Location: index.php"); 

  exit(); 

} 

 

$today = date('Y-m-d'); 

 

// Fetch all medications (for list and count) 

$allQuery = "SELECT * FROM medications WHERE user_id = ?"; 

$allStmt = $conn->prepare($allQuery); 

$allStmt->bind_param("i", $_SESSION['user_id']); 

$allStmt->execute(); 

$allResult = $allStmt->get_result(); 

$medications = $allResult->fetch_all(MYSQLI_ASSOC); 

 

// Filter today's medications 


 
$today = date('Y-m-d');

$todayQuery = "
    SELECT m.*, 
           COALESCE(ml.status, 'not marked') AS today_status
    FROM medications m
    LEFT JOIN medication_log ml 
        ON m.id = ml.medication_id 
        AND ml.user_id = ? 
        AND ml.log_date = ?
    WHERE m.user_id = ?
      AND m.start_date <= ?
      AND m.end_date >= ?
";

$todayStmt = $conn->prepare($todayQuery);
$todayStmt->bind_param("isiss", $_SESSION['user_id'], $today, $_SESSION['user_id'], $today, $today);
$todayStmt->execute();
$todayResult = $todayStmt->get_result();
$todayMedications = $todayResult->fetch_all(MYSQLI_ASSOC);

$totalMedications = count($medications); 
?> 

 

<!DOCTYPE html> 

<html lang="en"> 

<head> 

  <meta charset="UTF-8" /> 

  <title>Dashboard - Medication Reminder</title> 

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet"> 

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> 

  <style> 

    :root { 

      --primary: #2a9df4; 

      --primary-dark: #007acc; 

      --white: #ffffff; 

      --sidebar-bg: #2a3f54; 

      --sidebar-text: #e0e0e0; 

      --sidebar-hover: #1e2a38; 

      --danger: #ff4444; 

      --success: #00c851; 

    } 

 

    * { 

      margin: 0; 

      padding: 0; 

      box-sizing: border-box; 

    } 

 

    body { 

      font-family: 'Poppins', sans-serif; 

      background: #f4f9f9; 

      color: #333; 

      display: flex; 

      min-height: 100vh; 

    } 

 

    /* Sidebar Styles */ 

    .sidebar { 

      width: 220px; 

      background: var(--sidebar-bg); 

      color: var(--sidebar-text); 

      padding: 20px 0; 

      transition: all 0.3s; 

    } 

 

    .sidebar-header { 

      padding: 0 20px 20px; 

      border-bottom: 1px solid rgba(255,255,255,0.1); 

      margin-bottom: 20px; 

    } 

 

    .sidebar-header h2 { 

      font-size: 20px; 

      display: flex; 

      align-items: center; 

    } 

 

    .sidebar-header h2 i { 

      margin-right: 10px; 

      color: var(--primary); 

    } 

 

    .nav-links { 

      padding: 0 15px; 

    } 

 

    .nav-links a { 

      display: flex; 

      align-items: center; 

      color: var(--sidebar-text); 

      text-decoration: none; 

      padding: 12px 15px; 

      margin: 5px 0; 

      border-radius: 4px; 

      transition: all 0.3s; 

    } 

 

    .nav-links a i { 

      margin-right: 10px; 

      width: 20px; 

      text-align: center; 

    } 

 

    .nav-links a:hover, .nav-links a.active { 

      background: var(--sidebar-hover); 

      color: var(--white); 

    } 

 

    .logout-btn { 

      background: transparent; 

      border: none; 

      color: var(--sidebar-text); 

      padding: 12px 15px; 

      margin: 15px 15px 0; 

      border-radius: 4px; 

      cursor: pointer; 

      display: flex; 

      align-items: center; 

      width: calc(100% - 30px); 

      transition: all 0.3s; 

    } 

 

    .logout-btn:hover { 

      background: var(--sidebar-hover); 

      color: var(--white); 

    } 

 

    .logout-btn i { 

      margin-right: 10px; 

    } 

 

    /* Main Content Styles */ 

    .main-content { 

      flex: 1; 

      padding: 20px; 

    } 

 

    .header { 

      display: flex; 

      justify-content: space-between; 

      align-items: center; 

      margin-bottom: 30px; 

      padding-bottom: 15px; 

      border-bottom: 1px solid #eee; 

    } 

 

    .welcome { 

      font-size: 22px; 

      font-weight: 500; 

    } 

 

    .date { 

      color: #666; 

      font-size: 14px; 

    } 

 

    /* Medication Cards */ 

    .medication-cards { 

      display: flex; 

      gap: 20px; 

      margin-bottom: 30px; 

    } 

 

    .card { 

      flex: 1; 

      background: var(--white); 

      border-radius: 8px; 

      padding: 20px; 

      box-shadow: 0 4px 6px rgba(0,0,0,0.05); 

      border-top: 4px solid var(--primary); 

    } 

 

    .card-title { 

      font-size: 16px; 

      color: #666; 

      margin-bottom: 10px; 

    } 

 

    .card-value { 

      font-size: 28px; 

      font-weight: 600; 

      color: var(--primary); 

      margin-bottom: 10px; 

    } 

 

    .medication-list { 

      font-size: 14px; 

      color: #555; 

    } 

 

    .medication-list li { 

      margin-bottom: 5px; 

      display: flex; 

      align-items: center; 

    } 

 

    .medication-list li i { 

      margin-right: 8px; 

      color: var(--primary); 

      font-size: 12px; 

    } 

 

    /* Today's Medications Table */ 

    .medication-section { 

      background: var(--white); 

      border-radius: 8px; 

      padding: 20px; 

      box-shadow: 0 4px 6px rgba(0,0,0,0.05); 

      margin-bottom: 20px; 

    } 

 

    .section-title { 

      font-size: 18px; 

      margin-bottom: 15px; 

      display: flex; 

      align-items: center; 

    } 

 

    .section-title i { 

      margin-right: 10px; 

      color: var(--primary); 

    } 

 

    table { 

      width: 100%; 

      border-collapse: collapse; 

    } 

 

    th, td { 

      padding: 12px 15px; 

      text-align: left; 

      border-bottom: 1px solid #eee; 

    } 

 

    th { 

      background: #f5f5f5; 

      font-weight: 500; 

    } 

 

    tr:hover td { 

      background: #f9f9f9; 

    } 

 

    /* Buttons */ 

    .btn { 

      background: var(--primary); 

      color: white; 

      border: none; 

      padding: 10px 20px; 

      border-radius: 4px; 

      cursor: pointer; 

      font-weight: 500; 

      transition: all 0.3s; 

      display: inline-flex; 

      align-items: center; 

      margin-right: 10px; 

    } 

 

    .btn i { 

      margin-right: 8px; 

    } 

 

    .btn:hover { 

      background: var(--primary-dark); 

      transform: translateY(-2px); 

    } 

 

    .btn-outline { 

      background: transparent; 

      border: 1px solid var(--primary); 

      color: var(--primary); 

    } 

 

    .btn-outline:hover { 

      background: var(--primary); 

      color: var(--white); 

    } 

 

    /* Action Buttons */ 

    .action-btn { 

      background: none; 

      border: none; 

      cursor: pointer; 

      font-size: 16px; 

      margin: 0 5px; 

      transition: all 0.3s; 

      padding: 5px; 

      border-radius: 4px; 

    } 

 

    .action-btn.edit { 

      color: var(--primary); 

    } 

 

    .action-btn.edit:hover { 

      background: rgba(42, 157, 244, 0.1); 

    } 

 

    .action-btn.delete { 

      color: var(--danger); 

    } 

 

    .action-btn.delete:hover { 

      background: rgba(255, 68, 68, 0.1); 

    } 

 

    /* Modal */ 

    .modal { 

      display: none; 

      position: fixed; 

      z-index: 100; 

      left: 0; 

      top: 0; 

      width: 100%; 

      height: 100%; 

      background: rgba(0,0,0,0.5); 

      backdrop-filter: blur(5px); 

      align-items: center; 

      justify-content: center; 

    } 

 

    .modal-content { 

      background: white; 

      border-radius: 8px; 

      padding: 20px; 

      width: 90%; 

      max-width: 800px; 

      max-height: 80vh; 

      overflow-y: auto; 

    } 

 

    .modal-header { 

      display: flex; 

      justify-content: space-between; 

      align-items: center; 

      margin-bottom: 15px; 

      padding-bottom: 10px; 

      border-bottom: 1px solid #eee; 

    } 

 

    .modal-title { 

      font-size: 20px; 

      font-weight: 500; 

      color: var(--primary); 

    } 

 

    .close { 

      font-size: 24px; 

      color: #999; 

      cursor: pointer; 

    } 

 

    .close:hover { 

      color: #666; 

    } 

 

    .form-group { 

      margin-bottom: 15px; 

    } 

 

    .form-group label { 

      display: block; 

      margin-bottom: 5px; 

      font-weight: 500; 

    } 

 

    .form-control { 

      width: 100%; 

      padding: 10px; 

      border: 1px solid #ddd; 

      border-radius: 4px; 

      font-size: 14px; 

    } 

 

    /* Responsive */ 

    @media (max-width: 768px) { 

      .sidebar { 

        width: 70px; 

      } 

       

      .sidebar-header h2 span,  

      .nav-links a span, 

      .logout-btn span { 

        display: none; 

      } 

       

      .nav-links a { 

        justify-content: center; 

        padding: 12px 5px; 

      } 

       

      .nav-links a i { 

        margin-right: 0; 

        font-size: 18px; 

      } 

       

      .medication-cards { 

        flex-direction: column; 

      } 

    } 

  </style> 

</head> 

<body> 

 

  <!-- Sidebar --> 

  <div class="sidebar"> 

    <div class="sidebar-header"> 

      <h2><i class="fas fa-pills"></i> <span>MedTrack</span></h2> 

    </div> 

     

    <div class="nav-links"> 

      <a href="#" class="active"><i class="fas fa-home"></i> <span>Dashboard</span></a> 

      <a href="profile.php"><i class="fas fa-user"></i> <span>Profile</span></a> 

    </div> 

     

    <form method="POST"> 

      <button type="submit" name="logout" class="logout-btn"> 

        <i class="fas fa-sign-out-alt"></i> <span>Logout</span> 

      </button> 

    </form> 

  </div> 

 

  <!-- Main Content --> 

  <div class="main-content"> 

    <div class="header"> 

      <div class="welcome">Welcome, <?php echo htmlspecialchars($user['name']); ?></div> 

      <div class="date"><?php echo date('l, F j, Y'); ?></div> 

    </div> 

 

    <!-- Medication Cards --> 

    <div class="medication-cards"> 

      <div class="card"> 

        <div class="card-title">Total Medications</div> 

        <div class="card-value"><?php echo $totalMedications; ?></div> 

        <ul class="medication-list"> 

          <?php foreach ($medications as $med): ?> 

            <li><i class="fas fa-capsules"></i> <?php echo htmlspecialchars($med['name']); ?></li> 

          <?php endforeach; ?> 

        </ul> 

      </div> 

       

      <div class="card"> 

        <div class="card-title">Today's Medications</div> 

        <div class="card-value"><?php echo count($todayMedications); ?></div> 

        <ul class="medication-list"> 

          <?php foreach ($todayMedications as $med): ?> 

            <li><i class="fas fa-capsules"></i> <?php echo htmlspecialchars($med['name']); ?></li> 

          <?php endforeach; ?> 

        </ul> 

      </div> 

    </div> 

 

    <!-- Action Buttons --> 

    <div style="margin-bottom: 30px;"> 

      <button class="btn" onclick="document.getElementById('addModal').style.display='flex'"> 

        <i class="fas fa-plus"></i> Add Medication 

      </button> 

      <button class="btn" onclick="showMedicationModal()"> 

        <i class="fas fa-list"></i> Show Medications 

      </button> 

    </div> 

 

    <!-- Today's Medications --> 

    <div class="medication-section"> 

      <div class="section-title"> 

        <i class="fas fa-calendar-day"></i> Today's Medication Schedule 

      </div> 

       

      <?php if (empty($todayMedications)): ?> 

        <p>No medications scheduled for today.</p> 

      <?php else: ?> 

        <table> 

          <thead> 

            <tr> 

              <th>Medicine</th> 

              <th>Dosage</th> 

              <th>Time</th> 
              <th>Status</th> 
              <th>Actions</th>

            </tr> 

          </thead> 

          <tbody> 

            <?php foreach ($todayMedications as $med): ?> 

              <tr> 

                <td><?php echo htmlspecialchars($med['name']); ?></td> 

                <td><?php echo htmlspecialchars($med['dosage']); ?></td> 

                <td><?php echo date('h:i A', strtotime($med['reminder_time'])); ?></td> 
 <td><span id="status-<?php echo $med['id']; ?>">
  <?php echo $med['today_status'] ? ucfirst($med['today_status']) : 'Not marked'; ?>
</span>
 </td> <td> <button onclick="markStatus(<?php echo $med['id']; ?>, 'Taken')" style="background-color: #007BFF; color: white; border: none; padding: 5px 10px; margin-right: 5px; border-radius: 4px; cursor: pointer;"> Taken </button> <button onclick="markStatus(<?php echo $med['id']; ?>, 'Missed')" style="background-color: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;"> Missed </button> </td>
              </tr> 

            <?php endforeach; ?> 

          </tbody> 

        </table> 

      <?php endif; ?> 

    </div> 

  </div> 

 

  <!-- Add Medication Modal --> 

  <div class="modal" id="addModal"> 

    <div class="modal-content"> 

      <div class="modal-header"> 

        <div class="modal-title">Add New Medication</div> 

        <span class="close" onclick="document.getElementById('addModal').style.display='none'">&times;</span> 

      </div> 

      <form method="POST" action="add_medication.php"> 

        <div class="form-group"> 

          <label>Medicine Name</label> 

          <input type="text" name="name" class="form-control" placeholder="e.g. Ibuprofen" required /> 

        </div> 

         

        <div class="form-group"> 

          <label>Dosage</label> 

          <input type="text" name="dosage" class="form-control" placeholder="e.g. 1 tablet, 10ml" required /> 

        </div> 

         

        <div class="form-group"> 

          <label>Frequency</label> 

          <select name="frequency" class="form-control" required> 

            <option value="" disabled selected>Select Frequency</option> 

            <option>Once a day</option> 

            <option>Twice a day</option> 

            <option>Every 6 hours</option> 

          </select> 

        </div> 

         

        <div class="form-group"> 

          <label>Reminder Time</label> 

          <input type="time" name="reminder_time" class="form-control" required /> 

        </div> 

         

        <div class="form-group"> 

          <label>Start Date</label> 

          <input type="date" name="start_date" class="form-control" required /> 

        </div> 

         

        <div class="form-group"> 

          <label>End Date</label> 

          <input type="date" name="end_date" class="form-control" required /> 

        </div> 

         

        <button type="submit" class="btn"> 

          <i class="fas fa-save"></i> Add Medication 

        </button> 

      </form> 

    </div> 

  </div> 

 

  <!-- Show All Medications Modal --> 

  <div class="modal" id="showModal"> 

    <div class="modal-content"> 

      <div class="modal-header"> 

        <div class="modal-title">All Medications</div> 

        <span class="close" onclick="document.getElementById('showModal').style.display='none'">&times;</span> 

      </div> 

      <div id="medicationTableContainer"> 

        <!-- Table will be loaded here by JavaScript --> 

      </div> 

    </div> 

  </div> 

 

  <!-- Edit Medication Modal --> 

  <div class="modal" id="editModal"> 

    <div class="modal-content"> 

      <div class="modal-header"> 

        <div class="modal-title">Edit Medication</div> 

        <span class="close" onclick="document.getElementById('editModal').style.display='none'">&times;</span> 

      </div> 

      <form id="editForm"> 

        <input type="hidden" name="id" id="edit_id" /> 

         

        <div class="form-group"> 

          <label>Medicine Name</label> 

          <input type="text" name="name" id="edit_name" class="form-control" required /> 

        </div> 

         

        <div class="form-group"> 

          <label>Dosage</label> 

          <input type="text" name="dosage" id="edit_dosage" class="form-control" required /> 

        </div> 

         

        <div class="form-group"> 

          <label>Frequency</label> 

          <input type="text" name="frequency" id="edit_frequency" class="form-control" required /> 

        </div> 

         

        <div class="form-group"> 

          <label>Reminder Time</label> 

          <input type="time" name="reminder_time" id="edit_reminder_time" class="form-control" required /> 

        </div> 

         

        <div class="form-group"> 

          <label>Start Date</label> 

          <input type="date" name="start_date" id="edit_start_date" class="form-control" required /> 

        </div> 

         

        <div class="form-group"> 

          <label>End Date</label> 

          <input type="date" name="end_date" id="edit_end_date" class="form-control" required /> 

        </div> 

         

        <button type="submit" class="btn"> 

          <i class="fas fa-save"></i> Save Changes 

        </button> 

      </form> 

    </div> 

  </div> 

 

  <script> 

    // Close modal when clicking outside 

    window.onclick = function(e) { 

      if (e.target.classList.contains('modal')) { 

        e.target.style.display = 'none'; 

      } 

    } 

 

    function showMedicationModal() { 

      document.getElementById('showModal').style.display = 'flex'; 

      loadMedications(); 

    } 

 

    function loadMedications() { 

      fetch('get_medications.php') 

        .then(response => response.json()) 

        .then(data => { 

          let tableHTML = ` 

            <table> 

              <thead> 

                <tr> 

                  <th>Medicine</th> 

                  <th>Dosage</th> 

                  <th>Frequency</th> 

                  <th>Time</th> 

                  <th>Start Date</th> 

                  <th>End Date</th> 

                  <th>Actions</th> 

                </tr> 

              </thead> 

              <tbody> 

          `; 

 

          data.forEach(med => { 

            tableHTML += ` 

              <tr> 

                <td>${med.name}</td> 

                <td>${med.dosage}</td> 

                <td>${med.frequency}</td> 

                <td>${med.reminder_time}</td> 

                <td>${med.start_date}</td> 

                <td>${med.end_date}</td> 

                <td> 

                  <button class="action-btn edit" onclick="editMedication(${med.id})"> 

                    <i class="fas fa-edit"></i> 

                  </button> 

                  <button class="action-btn delete" onclick="deleteMedication(${med.id})"> 

                    <i class="fas fa-trash"></i> 

                  </button> 

                </td> 

              </tr> 

            `; 

          }); 

 

          tableHTML += ` 

              </tbody> 

            </table> 

          `; 

 

          document.getElementById('medicationTableContainer').innerHTML = tableHTML; 

        }) 

        .catch(error => { 

          document.getElementById('medicationTableContainer').innerHTML = ` 

            <p style="text-align: center; color: #666;">Failed to load medications. Please try again.</p> 

          `; 

          console.error(error); 

        }); 

    } 

 

    function editMedication(id) { 

      fetch('get_medications.php') 

        .then(res => res.json()) 

        .then(data => { 

          const med = data.find(m => m.id == id); 

          if (med) { 

            document.getElementById('edit_id').value = med.id; 

            document.getElementById('edit_name').value = med.name; 

            document.getElementById('edit_dosage').value = med.dosage; 

            document.getElementById('edit_frequency').value = med.frequency; 

            document.getElementById('edit_reminder_time').value = med.reminder_time; 

            document.getElementById('edit_start_date').value = med.start_date; 

            document.getElementById('edit_end_date').value = med.end_date; 

            document.getElementById('editModal').style.display = 'flex'; 

          } 

        }); 

 

      document.getElementById('editForm').addEventListener('submit', function(e) { 

        e.preventDefault(); 

        const formData = new FormData(this); 

         

        fetch('update_medication.php', { 

          method: 'POST', 

          body: formData 

        }) 

        .then(res => res.text()) 

        .then(response => { 

          if (response.trim() === 'success') { 

            alert("Medication updated successfully!"); 

            document.getElementById('editModal').style.display = 'none'; 

            loadMedications(); 

          } else { 

            alert("Update failed: " + response); 

          } 

        }); 

      }); 

    } 

 

    function deleteMedication(id) { 

      if (confirm("Are you sure you want to delete this medication? This action cannot be undone.")) { 

        fetch('delete_medication.php', { 

          method: 'POST', 

          headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, 

          body: 'id=' + id 

        }) 

        .then(res => res.text()) 

        .then(response => { 

          if (response.trim() === 'success') { 

            alert("Medication deleted successfully!"); 

            loadMedications(); 

          } else { 

            alert("Failed to delete medication: " + response); 

          } 

        }); 

      } 

    } 
function markStatus(medicationId, status) {
    fetch('update_status.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `medication_id=${medicationId}&status=${status.toLowerCase()}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('status-' + medicationId).innerText = status;
        } else {
            alert('Failed to update status');
        }
    });
}

  </script> 

</body> 

</html> 