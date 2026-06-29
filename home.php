<?php
require_once 'includes/session.php';
require_once 'includes/functions.php';

$page_title = "Home";

// Get real stats from database
include 'connection.php';

// Get total students
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM students WHERE status = 'active'");
$total_students = mysqli_fetch_assoc($result)['total'] ?? 0;

// Get total placement sites
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM placement_sites WHERE status = 'active'");
$total_sites = mysqli_fetch_assoc($result)['total'] ?? 0;

// Get today's attendance
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM attendance WHERE DATE(check_in_time) = CURDATE()");
$today_attendance = mysqli_fetch_assoc($result)['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Komu College - Field Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #ffffff 0%, #f8f8f8 100%); min-height: 100vh; }
        
        .header {
            background-color: #eecb08;
            color: #333;
            padding: 20px 40px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .header h1 { font-size: 28px; letter-spacing: 1px; }
        .header p { font-size: 14px; opacity: 0.8; margin-top: 5px; }
        
        nav {
            background-color: #163de7;
            padding: 15px 40px;
            position: sticky;
            top: 0;
            z-index: 100;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin-right: 30px;
            font-weight: bold;
            padding: 8px 15px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        nav a:hover { background-color: #2ecc71; color: #0a0c2e; }
        
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        
        .hero {
            background: linear-gradient(135deg, #163de7, #764ba2);
            border-radius: 20px;
            padding: 80px 40px;
            text-align: center;
            color: white;
            margin-bottom: 40px;
        }
        .hero h2 { font-size: 42px; margin-bottom: 20px; }
        .hero p { font-size: 18px; max-width: 600px; margin: 0 auto 30px; }
        
        .btn {
            background-color: #f0cc05;
            color: #333;
            padding: 12px 30px;
            border: none;
            border-radius: 30px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            font-weight: 600;
        }
        .btn:hover { background-color: #27ae60; color: white; transform: scale(1.05); }
        
        .stats {
            display: flex;
            gap: 20px;
            justify-content: space-between;
            margin-bottom: 50px;
            flex-wrap: wrap;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            flex: 1;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            min-width: 150px;
        }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-card h3 { font-size: 36px; color: #1a5f4b; }
        .stat-card p { color: #666; margin-top: 10px; }
        
        .features { margin-bottom: 50px; }
        .features h3 { text-align: center; color: #333; font-size: 32px; margin-bottom: 30px; }
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }
        .feature-card {
            background: white;
            padding: 30px 20px;
            border-radius: 15px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .feature-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        .feature-icon { font-size: 50px; margin-bottom: 15px; }
        .feature-card h4 { color: #1a5f4b; font-size: 20px; margin-bottom: 10px; }
        .feature-card p { color: #666; font-size: 14px; }
        
        .footer {
            background-color: #0a2e24;
            color: white;
            text-align: center;
            padding: 30px;
            margin-top: 40px;
        }
        .footer p { margin: 5px 0; opacity: 0.8; }
        
        @media (max-width: 768px) {
            .hero h2 { font-size: 28px; }
            nav a { display: inline-block; margin: 5px; }
            .stats { flex-direction: column; }
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>🌾 Komu College Field Management System</h1>
        <p>Managing Student Internships with Excellence</p>
    </div>

    <nav>
        <a href="home.php"><i class="fas fa-home"></i> Home</a>
        <?php if (isLoggedIn()): ?>
            <?php if (hasRole('student')): ?>
                <a href="student_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <?php elseif (hasRole('lecturer')): ?>
                <a href="lecturer_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <?php elseif (hasRole('admin')): ?>
                <a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Admin Panel</a>
            <?php endif; ?>
            <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        <?php else: ?>
            <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
            <a href="register.php"><i class="fas fa-user-plus"></i> Register</a>
        <?php endif; ?>
        <a href="index.php"><i class="fas fa-users"></i> Students</a>
        <a href="#"><i class="fas fa-envelope"></i> Contact</a>
    </nav>

    <div class="container">
        <div class="hero">
            <h2>Smart Field Management for Komu College</h2>
            <p>Komu College provides quality education with modern technology and field placement tracking.</p>
            <?php if (!isLoggedIn()): ?>
                <a href="register.php" class="btn">🚀 Get Started</a>
            <?php else: ?>
                <a href="<?php echo hasRole('student') ? 'student_dashboard.php' : 'lecturer_dashboard.php'; ?>" class="btn">📊 Go to Dashboard</a>
            <?php endif; ?>
        </div>

        <div class="stats">
            <div class="stat-card">
                <h3><?php echo $total_students; ?>+</h3>
                <p>Active Students</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $total_sites; ?>+</h3>
                <p>Placement Sites</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $today_attendance; ?></h3>
                <p>Today's Attendance</p>
            </div>
            <div class="stat-card">
                <h3>24/7</h3>
                <p>Support Available</p>
            </div>
        </div>

        <div class="features">
            <h3>📌 System Features</h3>
            <div class="feature-grid">
                <div class="feature-card">
                    <div class="feature-icon">📍</div>
                    <h4>GPS Check-in/out</h4>
                    <p>Students check in with location verification and selfie photos.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h4>Real-time Reports</h4>
                    <p>Generate instant attendance reports and track student performance.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">👨‍🎓</div>
                    <h4>Student Management</h4>
                    <p>Manage student profiles, placements, and attendance records.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📝</div>
                    <h4>Daily Logs</h4>
                    <p>Submit daily activity logs with photos and progress updates.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>© <?php echo date('Y'); ?> Komu College Field Management System | All Rights Reserved</p>
        <p>📍 P.O. Box 123, Mbeya, Tanzania | 📞 +255 123 456 789 | ✉️ info@komucollege.ac.tz</p>
    </div>

</body>
</html>