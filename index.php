<?php
include 'connection.php';

// Fetch all students with proper joins
$sql = "SELECT s.student_id, s.student_number, s.course, s.status as student_status,
               u.id as user_id, u.full_name, u.email, u.phone, u.status as user_status
        FROM students s 
        JOIN users u ON s.user_id = u.id 
        ORDER BY s.student_id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Students List - Komu College</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f0f2f5; min-height: 100vh; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        .header h1 { font-size: 28px; }
        .header p { opacity: 0.9; margin-top: 5px; }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
            color: white;
        }
        .btn-add { background: #2ecc71; }
        .btn-add:hover { background: #27ae60; transform: scale(1.05); }
        .btn-home { background: #3498db; }
        .btn-home:hover { background: #2980b9; transform: scale(1.05); }
        
        .table-container {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        table { width: 100%; border-collapse: collapse; }
        th {
            background: #f8f9fa;
            padding: 15px 20px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #e0e0e0;
        }
        td {
            padding: 15px 20px;
            border-bottom: 1px solid #e0e0e0;
            color: #555;
        }
        tr:hover { background: #f8f9fa; }
        
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-active { background: #d4edda; color: #155724; }
        .status-inactive { background: #f8d7da; color: #721c24; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-suspended { background: #f8d7da; color: #721c24; }
        
        .btn-edit {
            background: #667eea;
            color: white;
            padding: 6px 15px;
            border: none;
            border-radius: 20px;
            text-decoration: none;
            font-size: 12px;
            transition: all 0.3s ease;
            display: inline-block;
        }
        .btn-edit:hover { background: #5a6fd6; }
        .btn-delete {
            background: #e74c3c;
            color: white;
            padding: 6px 15px;
            border: none;
            border-radius: 20px;
            text-decoration: none;
            font-size: 12px;
            transition: all 0.3s ease;
            display: inline-block;
        }
        .btn-delete:hover { background: #c0392b; }
        
        .no-data { text-align: center; padding: 40px; color: #999; }
        .footer { text-align: center; padding: 20px; margin-top: 30px; color: #666; }
        
        @media (max-width: 768px) {
            .header { flex-direction: column; text-align: center; gap: 15px; }
            table { font-size: 14px; }
            th, td { padding: 10px 12px; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <div>
            <h1><i class="fas fa-users"></i> Students List</h1>
            <p>Manage all registered students</p>
        </div>
        <div>
            <a href="home.php" class="btn btn-home"><i class="fas fa-home"></i> Home</a>
            <a href="add.php" class="btn btn-add"><i class="fas fa-plus"></i> Add Student</a>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Student ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['student_id'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['student_number'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['full_name'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['email'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['course'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['phone'] ?? ''); ?></td>
                            <td>
                                <?php 
                                $status = $row['student_status'] ?? 'inactive';
                                $class = 'status-' . $status;
                                ?>
                                <span class="status-badge <?php echo $class; ?>">
                                    <?php echo ucfirst($status); ?>
                                </span>
                            </td>
                            <td>
                                <a href="edit_student.php?id=<?php echo $row['student_id']; ?>" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
                                <a href="delete_student.php?id=<?php echo $row['student_id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this student?')"><i class="fas fa-trash"></i> Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="no-data">
                            <i class="fas fa-user-graduate" style="font-size: 40px; display: block; margin-bottom: 10px;"></i>
                            No students found. <a href="add.php">Add your first student</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="footer">
        <p>&copy; <?php echo date('Y'); ?> Komu College - Field Management System</p>
    </div>
</div>

</body>
</html>