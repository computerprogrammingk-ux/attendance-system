<?php
/**
 * Home Page - Dashboard
 */

require_once '../config/database.php';
require_once '../includes/helpers.php';

requireLogin();

$user = getCurrentUser();
$error = getError();
$success = getSuccess();

// Get statistics
$today = date('Y-m-d');

// Number of employees present today
$stmt = $pdo->prepare('SELECT COUNT(*) as count FROM attendance WHERE date = ? AND status IN ("present", "late")');
$stmt->execute([$today]);
$presentToday = $stmt->fetch()['count'] ?? 0;

// Number of employees absent today
$stmt = $pdo->prepare('SELECT COUNT(*) as count FROM attendance WHERE date = ? AND status = "absent"');
$stmt->execute([$today]);
$absentToday = $stmt->fetch()['count'] ?? 0;

// Number of pending leaves
$stmt = $pdo->prepare('SELECT COUNT(*) as count FROM leaves WHERE status = "pending"');
$stmt->execute([]);
$pendingLeaves = $stmt->fetch()['count'] ?? 0;

// Total employees
$stmt = $pdo->prepare('SELECT COUNT(*) as count FROM employees WHERE status = "active"');
$stmt->execute([]);
$totalEmployees = $stmt->fetch()['count'] ?? 0;

// Current employee's attendance today (if employee)
$myAttendanceToday = null;
if ($user['role'] === 'employee') {
    $stmt = $pdo->prepare('SELECT * FROM attendance WHERE employee_id = ? AND date = ?');
    $stmt->execute([$user['id'], $today]);
    $myAttendanceToday = $stmt->fetch();
}

// Last 5 attendance records
$stmt = $pdo->prepare('
    SELECT a.*, e.name, e.job_id 
    FROM attendance a 
    JOIN employees e ON a.employee_id = e.id 
    ORDER BY a.date DESC, a.id DESC 
    LIMIT 5
');
$stmt->execute([]);
$recentAttendance = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .dashboard-container {
            display: grid;
            grid-template-columns: 250px 1fr;
            min-height: 100vh;
        }
        
        .sidebar {
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            color: white;
            padding: 1.5rem;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }
        
        .sidebar-brand {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .sidebar-menu {
            list-style: none;
        }
        
        .sidebar-menu li {
            margin-bottom: 0.5rem;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            color: #cbd5e1;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }
        
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(37, 99, 235, 0.2);
            color: #60a5fa;
        }
        
        .sidebar-user {
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-user-info {
            margin-bottom: 1rem;
        }
        
        .sidebar-user-name {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        
        .sidebar-user-role {
            font-size: 0.875rem;
            color: #94a3b8;
        }
        
        .main-content {
            padding: 2rem;
            overflow-y: auto;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .header h1 {
            font-size: 2rem;
            color: #1e293b;
        }
        
        .header-actions {
            display: flex;
            gap: 1rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }
        
        .stat-card.primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .stat-card.success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }
        
        .stat-card.danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }
        
        .stat-card.warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0.5rem 0;
        }
        
        .stat-label {
            font-size: 0.875rem;
            opacity: 0.9;
        }
        
        .attendance-section {
            background: white;
            padding: 1.5rem;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }
        
        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: #1e293b;
        }
        
        .attendance-buttons {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .btn {
            flex: 1;
            padding: 1rem;
            border: none;
            border-radius: 0.5rem;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-check-in {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }
        
        .btn-check-in:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
        }
        
        .btn-check-out {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
        }
        
        .btn-check-out:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(245, 158, 11, 0.3);
        }
        
        .attendance-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .info-box {
            background: #f1f5f9;
            padding: 1rem;
            border-radius: 0.5rem;
            border-right: 4px solid #2563eb;
        }
        
        .info-label {
            font-size: 0.875rem;
            color: #64748b;
            margin-bottom: 0.25rem;
        }
        
        .info-value {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1e293b;
        }
        
        .recent-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .recent-table th {
            background: #f1f5f9;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: #1e293b;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .recent-table td {
            padding: 1rem;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .recent-table tbody tr:hover {
            background: #f8fafc;
        }
        
        .badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .badge-success {
            background: rgba(16, 185, 129, 0.2);
            color: #059669;
        }
        
        .badge-danger {
            background: rgba(239, 68, 68, 0.2);
            color: #dc2626;
        }
        
        .badge-warning {
            background: rgba(245, 158, 11, 0.2);
            color: #d97706;
        }
        
        .logout-btn {
            width: 100%;
            padding: 0.75rem;
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.2);
        }
        
        @media (max-width: 768px) {
            .dashboard-container {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                display: none;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .attendance-buttons {
                flex-direction: column;
            }
            
            .attendance-info {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                🎯 Attendance System
            </div>
            
            <nav class="sidebar-menu">
                <li>
                    <a href="index.php" class="active">
                        📊 Dashboard
                    </a>
                </li>
                
                <?php if ($user['role'] === 'employee'): ?>
                    <li>
                        <a href="attendance.php">
                            📋 Attendance Record
                        </a>
                    </li>
                    <li>
                        <a href="leaves.php">
                            🏖️ Leaves
                        </a>
                    </li>
                <?php endif; ?>
                
                <?php if (isManager()): ?>
                    <li>
                        <a href="attendance-records.php">
                            📊 Attendance Records
                        </a>
                    </li>
                    <li>
                        <a href="leaves-management.php">
                            ✅ Leaves Management
                        </a>
                    </li>
                <?php endif; ?>
                
                <?php if (isAdmin()): ?>
                    <li>
                        <a href="employees.php">
                            👥 Employees
                        </a>
                    </li>
                    <li>
                        <a href="departments.php">
                            🏢 Departments
                        </a>
                    </li>
                    <li>
                        <a href="reports.php">
                            📈 Reports
                        </a>
                    </li>
                <?php endif; ?>
                
                <li>
                    <a href="profile.php">
                        👤 Profile
                    </a>
                </li>
            </nav>
            
            <div class="sidebar-user">
                <div class="sidebar-user-info">
                    <div class="sidebar-user-name"><?php echo htmlspecialchars($user['name']); ?></div>
                    <div class="sidebar-user-role"><?php echo ROLES[$user['role']] ?? $user['role']; ?></div>
                </div>
                <form method="POST" action="logout.php">
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <div class="header">
                <div>
                    <h1>Hello, <?php echo htmlspecialchars($user['name']); ?> 👋</h1>
                    <p id="current-date" style="color: #64748b; margin-top: 0.5rem;"></p>
                </div>
                <div id="clock" style="font-size: 1.5rem; font-weight: 600; color: #2563eb;"></div>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-danger" style="margin-bottom: 1.5rem;">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success" style="margin-bottom: 1.5rem;">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <!-- Statistics -->
            <div class="stats-grid">
                <div class="stat-card primary">
                    <div class="stat-label">Total Employees</div>
                    <div class="stat-number"><?php echo $totalEmployees; ?></div>
                </div>
                
                <div class="stat-card success">
                    <div class="stat-label">Present Today</div>
                    <div class="stat-number"><?php echo $presentToday; ?></div>
                </div>
                
                <div class="stat-card danger">
                    <div class="stat-label">Absent Today</div>
                    <div class="stat-number"><?php echo $absentToday; ?></div>
                </div>
                
                <div class="stat-card warning">
                    <div class="stat-label">Pending Leaves</div>
                    <div class="stat-number"><?php echo $pendingLeaves; ?></div>
                </div>
            </div>
            
            <!-- Attendance Section (For employees only) -->
            <?php if ($user['role'] === 'employee'): ?>
                <div class="attendance-section">
                    <h2 class="section-title">Check-in & Check-out</h2>
                    
                    <div class="attendance-buttons">
                        <button class="btn btn-check-in" id="check-in-btn">
                            ✓ Check-in
                        </button>
                        <button class="btn btn-check-out" id="check-out-btn">
                            ✕ Check-out
                        </button>
                    </div>
                    
                    <?php if ($myAttendanceToday): ?>
                        <div class="attendance-info">
                            <div class="info-box">
                                <div class="info-label">Check-in Time</div>
                                <div class="info-value">
                                    <?php echo $myAttendanceToday['check_in_time'] ? formatTime($myAttendanceToday['check_in_time']) : '—'; ?>
                                </div>
                            </div>
                            <div class="info-box">
                                <div class="info-label">Check-out Time</div>
                                <div class="info-value">
                                    <?php echo $myAttendanceToday['check_out_time'] ? formatTime($myAttendanceToday['check_out_time']) : '—'; ?>
                                </div>
                            </div>
                            <div class="info-box">
                                <div class="info-label">Status</div>
                                <div class="info-value">
                                    <span class="badge badge-<?php echo $myAttendanceToday['status'] === 'present' ? 'success' : ($myAttendanceToday['status'] === 'late' ? 'warning' : 'danger'); ?>">
                                        <?php echo getAttendanceStatusLabel($myAttendanceToday['status']); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <!-- Recent Attendance -->
            <div class="attendance-section">
                <h2 class="section-title">Recent Attendance</h2>
                
                <table class="recent-table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Date</th>
                            <th>Check-in Time</th>
                            <th>Check-out Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentAttendance as $attendance): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($attendance['name']); ?></td>
                                <td><?php echo formatDate($attendance['date']); ?></td>
                                <td><?php echo formatTime($attendance['check_in_time']); ?></td>
                                <td><?php echo formatTime($attendance['check_out_time']); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo getAttendanceStatusColor($attendance['status']); ?>">
                                        <?php echo getAttendanceStatusLabel($attendance['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    
    <script src="../assets/js/main.js"></script>
    <script>
        // Update clock and date
        function updateClock() {
            const clockElement = document.getElementById('clock');
            const dateElement = document.getElementById('current-date');
            
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            
            clockElement.textContent = `${hours}:${minutes}:${seconds}`;
            
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const today = new Date().toLocaleDateString('en-US', options);
            dateElement.textContent = today;
        }
        
        updateClock();
        setInterval(updateClock, 1000);
        
        // Button handlers
        const checkInBtn = document.getElementById('check-in-btn');
        const checkOutBtn = document.getElementById('check-out-btn');
        
        if (checkInBtn) {
            checkInBtn.addEventListener('click', function() {
                const now = new Date();
                const time = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');
                
                fetch('../api/attendance/check-in.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ time: time })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Check-in recorded successfully');
                        location.reload();
                    } else {
                        alert(data.message || 'An error occurred');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Connection error');
                });
            });
        }
        
        if (checkOutBtn) {
            checkOutBtn.addEventListener('click', function() {
                const now = new Date();
                const time = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');
                
                fetch('../api/attendance/check-out.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ time: time })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Check-out recorded successfully');
                        location.reload();
                    } else {
                        alert(data.message || 'An error occurred');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Connection error');
                });
            });
        }
    </script>
</body>
</html>