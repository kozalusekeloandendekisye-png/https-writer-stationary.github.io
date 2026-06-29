<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lecturer Dashboard - Field Management</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .header h1 {
            font-size: 24px;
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
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .stat-card h3 {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .stat-card .number {
            font-size: 32px;
            font-weight: bold;
            color: #667eea;
        }

        /* Filters */
        .filters {
            background: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .filters input, .filters select, .filters button {
            padding: 10px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
        }

        .filters button {
            background: #667eea;
            color: white;
            border: none;
            cursor: pointer;
        }

        /* Table */
        .table-container {
            background: white;
            border-radius: 15px;
            overflow-x: auto;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-present {
            background: #d4edda;
            color: #155724;
        }

        .status-absent {
            background: #f8d7da;
            color: #721c24;
        }

        .btn-view {
            background: #667eea;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
        }

        /* Report Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 15px;
            padding: 30px;
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
        }

        .modal-content h3 {
            margin-bottom: 20px;
        }

        .modal-content button {
            margin-top: 20px;
            padding: 10px 20px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            th, td {
                padding: 10px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <button class="logout-btn" onclick="logout()">Logout</button>
        <h1>👨‍🏫 Lecturer Dashboard</h1>
        <p>Field Attendance Management</p>
    </div>

    <div class="container">
        <!-- Stats Cards -->
        <div class="stats-grid" id="statsGrid">
            <div class="stat-card">
                <h3>Total Students</h3>
                <div class="number" id="totalStudents">-</div>
            </div>
            <div class="stat-card">
                <h3>Present Today</h3>
                <div class="number" id="presentToday">-</div>
            </div>
            <div class="stat-card">
                <h3>Absent Today</h3>
                <div class="number" id="absentToday">-</div>
            </div>
            <div class="stat-card">
                <h3>Attendance Rate</h3>
                <div class="number" id="attendanceRate">-</div>
            </div>
        </div>

        <!-- Filters -->
        <div class="filters">
            <input type="date" id="filterDate" value="">
            <select id="filterStatus">
                <option value="all">All Students</option>
                <option value="present">Present Only</option>
                <option value="absent">Absent Only</option>
            </select>
            <button onclick="loadDashboard()">Refresh</button>
            <button onclick="exportReport()">📊 Export PDF</button>
        </div>

        <!-- Student Table -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Student ID</th>
                        <th>Course</th>
                        <th>Placement</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="studentsTable">
                    <tr>
                        <td colspan="8" style="text-align: center;">Loading...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Report Modal -->
    <div class="modal" id="reportModal">
        <div class="modal-content">
            <h3>Generate Attendance Report</h3>
            <label>Start Date:</label>
            <input type="date" id="reportStartDate" style="width: 100%; margin-bottom: 15px; padding: 10px;">
            <label>End Date:</label>
            <input type="date" id="reportEndDate" style="width: 100%; margin-bottom: 15px; padding: 10px;">
            <button onclick="downloadReport()">Download Excel</button>
            <button onclick="downloadPDF()" style="background: #dc3545;">Download PDF</button>
            <button onclick="closeModal()" style="background: #6c757d;">Cancel</button>
        </div>
    </div>

    <script>
        let token =getItem('token');
        let currentData = [];

        // Set default date to today
        document.getElementById('filterDate').value = new Date().toISOString().split('T')[0];

        async function loadDashboard() {
            try {
                const date = document.getElementById('filterDate').value;
                const status = document.getElementById('filterStatus').value;
                
                const response = await fetch(`/api/lecturer/dashboard?date=${date}`, {
                    headers: { 'Authorization': `Bearer ${token}` }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    currentData = data.students;
                    
                    // Update stats
                    document.getElementById('totalStudents').textContent = data.summary.total_students;
                    document.getElementById('presentToday').textContent = data.summary.present_today;
                    document.getElementById('absentToday').textContent = data.summary.absent_today;
                    document.getElementById('attendanceRate').textContent = data.summary.attendance_percentage + '%';
                    
                    // Filter students
                    let filteredStudents = data.students;
                    if (status === 'present') {
                        filteredStudents = data.students.filter(s => s.status === 'present');
                    } else if (status === 'absent') {
                        filteredStudents = data.students.filter(s => s.status === 'absent');
                    }
                    
                    // Render table
                    renderTable(filteredStudents);
                } else {
                    showError('Failed to load dashboard');
                }
            } catch (error) {
                console.error('Dashboard error:', error);
                showError('Network error');
            }
        }

        function renderTable(students) {
            const tbody = document.getElementById('studentsTable');
            
            if (students.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8" style="text-align: center;">No students found</td></tr>';
                return;
            }
            
            tbody.innerHTML = students.map(student => `
                <tr>
                    <td>${student.student_name}</td>
                    <td>${student.student_number || '-'}</td>
                    <td>${student.course || '-'}</td>
                    <td>${student.placement_location || 'Not assigned'}</td>
                    <td>${student.check_in_time ? new Date(student.check_in_time).toLocaleTimeString() : '--:--'}</td>
                    <td>${student.check_out_time ? new Date(student.check_out_time).toLocaleTimeString() : '--:--'}</td>
                    <td>
                        <span class="status-badge ${student.status === 'present' ? 'status-present' : 'status-absent'}">
                            ${student.status === 'present' ? '✓ Present' : '✗ Absent'}
                        </span>
                    </td>
                    <td>
                        <button class="btn-view" onclick="viewStudent(${student.student_id})">View Details</button>
                    </td>
                </tr>
            `).join('');
        }

        function viewStudent(studentId) {
            const student = currentData.find(s => s.student_id === studentId);
            if (student) {
                alert(`
Student: ${student.student_name}
Student ID: ${student.student_number}
Course: ${student.course}
Placement: ${student.placement_location}
Status: ${student.status}
Check In: ${student.check_in_time ? new Date(student.check_in_time).toLocaleString() : 'N/A'}
Check Out: ${student.check_out_time ? new Date(student.check_out_time).toLocaleString() : 'N/A'}
Weekly Days Present: ${student.weekly_days_present || 0}
                `);
            }
        }

        function exportReport() {
            document.getElementById('reportModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('reportModal').classList.remove('active');
        }

        async function downloadReport() {
            const startDate = document.getElementById('reportStartDate').value;
            const endDate = document.getElementById('reportEndDate').value;
            
            if (!startDate || !endDate) {
                alert('Please select start and end dates');
                return;
            }
            
            window.location.href = `/api/reports/export/excel?start_date=${startDate}&end_date=${endDate}&token=${token}`;
            closeModal();
        }

        async function downloadPDF() {
            const startDate = document.getElementById('reportStartDate').value;
            const endDate = document.getElementById('reportEndDate').value;
            
            if (!startDate || !endDate) {
                alert('Please select start and end dates');
                return;
            }
            
            window.location.href = `/api/reports/export/pdf?start_date=${startDate}&end_date=${endDate}&token=${token}`;
            closeModal();
        }

        function showError(message) {
            const tbody = document.getElementById('studentsTable');
            tbody.innerHTML = `<tr><td colspan="8" style="text-align: center; color: red;">${message}</td></tr>`;
        }

        function logout() {
            localStorage.removeItem('token');
            localStorage.removeItem('user');
            window.location.href = '/';
        }

        // Check authentication
        if (!token) {
            window.location.href = '/';
        }

        // Load dashboard
        loadDashboard();
        
        // Auto refresh every 30 seconds
        setInterval(loadDashboard, 30000);
    </script>
</body>
</html>