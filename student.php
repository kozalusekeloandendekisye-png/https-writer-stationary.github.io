<?php
// student.php - Student Dashboard with PHP backend
session_start();
include 'connection.php';

// Check if user is logged in and is a student
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'student') {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'] ?? 0;
$user_name = $_SESSION['user_name'] ?? 'Student';

// Get today's attendance status
$today = date('Y-m-d');
$attendance_sql = "SELECT * FROM attendance 
                   WHERE student_id = $student_id 
                   AND DATE(check_in_time) = '$today' 
                   ORDER BY id DESC LIMIT 1";
$attendance_result = mysqli_query($conn, $attendance_sql);
$attendance = mysqli_fetch_assoc($attendance_result);

$is_checked_in = false;
$check_in_time = '--:--';
$check_out_time = '--:--';
$status_text = 'Not checked in';
$status_class = 'badge-danger';

if ($attendance) {
    if ($attendance['check_in_time']) {
        $is_checked_in = true;
        $check_in_time = date('h:i A', strtotime($attendance['check_in_time']));
        $status_text = '✓ Checked In';
        $status_class = 'badge-success';
        
        if ($attendance['check_out_time']) {
            $check_out_time = date('h:i A', strtotime($attendance['check_out_time']));
            $status_text = '✓ Completed';
            $status_class = 'badge-success';
        }
    }
}

// Get attendance history (last 10 records)
$history_sql = "SELECT * FROM attendance 
                WHERE student_id = $student_id 
                ORDER BY created_at DESC LIMIT 10";
$history_result = mysqli_query($conn, $history_sql);
$history = [];
while ($row = mysqli_fetch_assoc($history_result)) {
    $history[] = $row;
}

// Handle Check In
if (isset($_POST['check_in'])) {
    $check_in_time = date('Y-m-d H:i:s');
    $latitude = $_POST['latitude'] ?? 0;
    $longitude = $_POST['longitude'] ?? 0;
    
    $insert_sql = "INSERT INTO attendance (student_id, check_in_time, check_in_latitude, check_in_longitude, status) 
                   VALUES ($student_id, '$check_in_time', $latitude, $longitude, 'present')";
    
    if (mysqli_query($conn, $insert_sql)) {
        $message = "✅ Checked in successfully at " . date('h:i A');
        header("Location: student.php?success=" . urlencode($message));
    } else {
        $error = "❌ Error checking in: " . mysqli_error($conn);
        header("Location: student.php?error=" . urlencode($error));
    }
    exit();
}

// Handle Check Out
if (isset($_POST['check_out'])) {
    $check_out_time = date('Y-m-d H:i:s');
    $latitude = $_POST['latitude'] ?? 0;
    $longitude = $_POST['longitude'] ?? 0;
    $notes = $_POST['notes'] ?? '';
    
    // Get today's attendance record
    $today = date('Y-m-d');
    $update_sql = "UPDATE attendance 
                   SET check_out_time = '$check_out_time',
                       check_out_latitude = $latitude,
                       check_out_longitude = $longitude,
                       check_out_notes = '$notes'
                   WHERE student_id = $student_id 
                   AND DATE(check_in_time) = '$today' 
                   AND check_out_time IS NULL";
    
    if (mysqli_query($conn, $update_sql)) {
        $message = "✅ Checked out successfully at " . date('h:i A');
        header("Location: student.php?success=" . urlencode($message));
    } else {
        $error = "❌ Error checking out: " . mysqli_error($conn);
        header("Location: student.php?error=" . urlencode($error));
    }
    exit();
}

// Handle Daily Log Submit
if (isset($_POST['submit_log'])) {
    $activities = mysqli_real_escape_string($conn, $_POST['activities']);
    $skills = mysqli_real_escape_string($conn, $_POST['skills']);
    $challenges = mysqli_real_escape_string($conn, $_POST['challenges']);
    $solutions = mysqli_real_escape_string($conn, $_POST['solutions']);
    $date = date('Y-m-d');
    
    $insert_sql = "INSERT INTO daily_logs (student_id, date, activities, skills_learned, challenges, solutions) 
                   VALUES ($student_id, '$date', '$activities', '$skills', '$challenges', '$solutions')";
    
    if (mysqli_query($conn, $insert_sql)) {
        $message = "✅ Daily log submitted successfully!";
        header("Location: student.php?success=" . urlencode($message));
    } else {
        $error = "❌ Error submitting log: " . mysqli_error($conn);
        header("Location: student.php?error=" . urlencode($error));
    }
    exit();
}

// Get messages
$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Student Dashboard - Komu College</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f5f5;
            padding-bottom: 80px;
        }

        .header {
            background: linear-gradient(135deg, #294ce7 0%, #1e06a7 100%);
            color: white;
            padding: 20px;
            position: relative;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .header h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 14px;
            opacity: 0.9;
        }

        .logout-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,0.3);
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .card h3 {
            margin-bottom: 15px;
            color: #333;
            font-size: 18px;
        }

        .attendance-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }

        .btn {
            padding: 15px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-checkin {
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: white;
        }

        .btn-checkin:hover:not(:disabled) {
            transform: scale(1.02);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.4);
        }

        .btn-checkout {
            background: linear-gradient(135deg, #080ba8, #1c6de7);
            color: white;
        }

        .btn-checkout:hover:not(:disabled) {
            transform: scale(1.02);
            box-shadow: 0 5px 15px rgba(8, 11, 168, 0.4);
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            width: 100%;
            margin-top: 10px;
        }

        .btn-submit:hover {
            transform: scale(1.02);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .status {
            background: #f0f0f0;
            padding: 12px;
            border-radius: 10px;
            margin-top: 15px;
            font-size: 14px;
        }

        .status-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e0e0e0;
        }

        .status-item:last-child {
            border-bottom: none;
        }

        .status-label {
            font-weight: 600;
            color: #666;
        }

        .status-value {
            color: #333;
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-success {
            background: #d4edda;
            color: #155724;
        }

        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }

        .badge-danger {
            background: #f8d7da;
            color: #721c24;
        }

        .log-form textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
            resize: vertical;
            margin-bottom: 15px;
        }

        .log-form textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        .history-item {
            background: #f9f9f9;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .history-date {
            font-weight: 600;
            color: #667eea;
        }

        .history-time {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }

        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .home-link {
            display: inline-block;
            margin-top: 10px;
            color: #667eea;
            text-decoration: none;
        }

        .home-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .container {
                padding: 15px;
            }
            
            .attendance-buttons {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    
    <div class="header">
        <button class="logout-btn" onclick="window.location.href='logout.php'">
            <i class="fas fa-sign-out-alt"></i> Logout
        </button>
        <h1><i class="fas fa-user-graduate"></i> Student Dashboard</h1>
        <p>Welcome, <?php echo htmlspecialchars($user_name); ?>!</p>
    </div>

    <div class="container">
        <!-- Messages -->
        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <!-- Attendance Section -->
        <div class="card">
            <h3><i class="fas fa-clipboard-check"></i> TODAY'S ATTENDANCE</h3>
            
            <!-- Check In Form -->
            <form method="POST" action="" id="checkinForm">
                <input type="hidden" name="check_in" value="1">
                <input type="hidden" name="latitude" id="latitude" value="0">
                <input type="hidden" name="longitude" id="longitude" value="0">
            </form>

            <!-- Check Out Form -->
            <form method="POST" action="" id="checkoutForm">
                <input type="hidden" name="check_out" value="1">
                <input type="hidden" name="latitude" id="latitude_out" value="0">
                <input type="hidden" name="longitude" id="longitude_out" value="0">
                <input type="hidden" name="notes" id="checkout_notes" value="">
            </form>

            <div class="attendance-buttons">
                <button class="btn btn-checkin" id="checkinBtn" <?php echo $is_checked_in ? 'disabled' : ''; ?> onclick="handleCheckIn()">
                    <i class="fas fa-sign-in-alt"></i> Check In
                </button>
                <button class="btn btn-checkout" id="checkoutBtn" <?php echo !$is_checked_in || $attendance['check_out_time'] ? 'disabled' : ''; ?> onclick="handleCheckOut()">
                    <i class="fas fa-sign-out-alt"></i> Check Out
                </button>
            </div>

            <div class="status" id="statusContainer">
                <div class="status-item">
                    <span class="status-label">Status:</span>
                    <span class="status-value">
                        <span class="badge <?php echo $status_class; ?>">
                            <?php echo $status_text; ?>
                        </span>
                    </span>
                </div>
                <div class="status-item">
                    <span class="status-label">Check-in Time:</span>
                    <span class="status-value" id="checkinTime"><?php echo $check_in_time; ?></span>
                </div>
                <div class="status-item">
                    <span class="status-label">Check-out Time:</span>
                    <span class="status-value" id="checkoutTime"><?php echo $check_out_time; ?></span>
                </div>
            </div>
        </div>

        <!-- Daily Log Section -->
        <div class="card">
            <h3><i class="fas fa-pen"></i> DAILY FIELD LOG</h3>
            <form method="POST" action="" class="log-form">
                <textarea name="activities" rows="3" placeholder="What did you do today? (Activities) *" required></textarea>
                <textarea name="skills" rows="2" placeholder="What skills did you learn? *" required></textarea>
                <textarea name="challenges" rows="2" placeholder="Challenges faced"></textarea>
                <textarea name="solutions" rows="2" placeholder="How did you solve them?"></textarea>
                
                <button type="submit" name="submit_log" class="btn btn-submit">
                    <i class="fas fa-paper-plane"></i> Submit Daily Log
                </button>
            </form>
        </div>

        <!-- Recent History -->
        <div class="card">
            <h3><i class="fas fa-history"></i> Recent Attendance History</h3>
            <div id="historyContainer">
                <?php if (count($history) > 0): ?>
                    <?php foreach ($history as $record): ?>
                        <div class="history-item">
                            <div class="history-date">
                                <i class="far fa-calendar-alt"></i> <?php echo date('d M Y', strtotime($record['check_in_time'])); ?>
                            </div>
                            <div class="history-time">
                                <i class="far fa-clock"></i> In: <?php echo date('h:i A', strtotime($record['check_in_time'])); ?>
                                <?php if ($record['check_out_time']): ?>
                                    | Out: <?php echo date('h:i A', strtotime($record['check_out_time'])); ?>
                                    | Hours: <?php echo number_format($record['hours_worked'] ?? 0, 2); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color: #999; text-align: center;">No attendance records yet</p>
                <?php endif; ?>
            </div>
        </div>

        <div style="text-align: center; padding: 10px;">
            <a href="home.php" class="home-link"><i class="fas fa-home"></i> Back to Home</a>
        </div>
    </div>

    <script>
        function handleCheckIn() {
            // Get location
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        document.getElementById('latitude').value = position.coords.latitude;
                        document.getElementById('longitude').value = position.coords.longitude;
                        document.getElementById('checkinForm').submit();
                    },
                    function(error) {
                        alert('Please enable location access to check in.');
                        console.error('Location error:', error);
                    }
                );
            } else {
                alert('Geolocation is not supported by your browser.');
            }
        }

        function handleCheckOut() {
            if (!confirm('Are you sure you want to check out?')) {
                return;
            }

            // Get location
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        document.getElementById('latitude_out').value = position.coords.latitude;
                        document.getElementById('longitude_out').value = position.coords.longitude;
                        
                        let notes = prompt('Any notes about today\'s work?');
                        document.getElementById('checkout_notes').value = notes || '';
                        document.getElementById('checkoutForm').submit();
                    },
                    function(error) {
                        alert('Please enable location access to check out.');
                        console.error('Location error:', error);
                    }
                );
            } else {
                alert('Geolocation is not supported by your browser.');
            }
        }

        // Disable buttons if already checked in/out
        <?php if ($is_checked_in): ?>
            document.getElementById('checkinBtn').disabled = true;
        <?php endif; ?>
        
        <?php if ($attendance && $attendance['check_out_time']): ?>
            document.getElementById('checkoutBtn').disabled = true;
        <?php endif; ?>
    </script>

</body>
</html>