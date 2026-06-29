<?php
include 'connection.php';

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);
    $student_number = mysqli_real_escape_string($conn, $_POST['student_number']);
    $role = 'student';
    $status = 'active';
    
    // Start transaction
    mysqli_begin_transaction($conn);
    
    try {
        // 1. Insert into users table
        $sql_user = "INSERT INTO users (full_name, email, password, phone, role, status) 
                     VALUES ('$full_name', '$email', '$password', '$phone', '$role', '$status')";
        
        if (!mysqli_query($conn, $sql_user)) {
            throw new Exception("Error adding user: " . mysqli_error($conn));
        }
        
        $user_id = mysqli_insert_id($conn);
        
        // 2. Insert into students table
        $sql_student = "INSERT INTO students (user_id, student_number, course, status) 
                        VALUES ('$user_id', '$student_number', '$course', '$status')";
        
        if (!mysqli_query($conn, $sql_student)) {
            throw new Exception("Error adding student: " . mysqli_error($conn));
        }
        
        mysqli_commit($conn);
        $message = "✅ Student added successfully!";
        
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $error = "❌ Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student - Komu College</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f0f2f5; min-height: 100vh; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: center;
        }
        .header h1 { font-size: 28px; }
        .header p { opacity: 0.9; margin-top: 5px; }
        
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 500; color: #333; }
        input, select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s;
            font-family: 'Poppins', sans-serif;
        }
        input:focus, select:focus { outline: none; border-color: #667eea; }
        
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102,126,234,0.4); }
        
        .btn-back {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.3s;
        }
        .btn-back:hover { background: #5a6268; }
        
        .message {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .message.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .message.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        
        .required { color: red; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1><i class="fas fa-user-plus"></i> Add New Student</h1>
        <p>Register a new student in the system</p>
    </div>

    <div class="form-container">
        <?php if ($message): ?>
            <div class="message success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Full Name <span class="required">*</span></label>
                <input type="text" name="full_name" required placeholder="Enter full name">
            </div>

            <div class="form-group">
                <label>Student Number <span class="required">*</span></label>
                <input type="text" name="student_number" required placeholder="e.g., KOMU/2024/001">
            </div>

            <div class="form-group">
                <label>Email <span class="required">*</span></label>
                <input type="email" name="email" required placeholder="Enter email address">
            </div>

            <div class="form-group">
                <label>Password <span class="required">*</span></label>
                <input type="password" name="password" required placeholder="Enter password (min 6 characters)">
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" name="phone" placeholder="e.g., 0712345678">
            </div>

            <div class="form-group">
                <label>Course <span class="required">*</span></label>
                <select name="course" required>
                    <option value="">Select Course</option>
                    <option value="Computer Science">Computer Science</option>
                    <option value="Business Administration">Business Administration</option>
                    <option value="Information Technology">Information Technology</option>
                    <option value="Accounting">Accounting</option>
                    <option value="Human Resources">Human Resources</option>
                    <option value="Marketing">Marketing</option>
                    <option value="Education">Education</option>
                    <option value="Engineering">Engineering</option>
                </select>
            </div>

            <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Register Student</button>
        </form>

        <a href="index.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Students List</a>
    </div>
</div>

</body>
</html>