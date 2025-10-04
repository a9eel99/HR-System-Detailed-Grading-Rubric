<?php
include __DIR__ . '/../auth.php';
include '../config/db.php';

$totalEmployees = $conn->query("SELECT COUNT(*) as total FROM employees")->fetch_assoc()['total'];
$totalDepartments = $conn->query("SELECT COUNT(*) as total FROM departments")->fetch_assoc()['total'];
$pendingLeaves = $conn->query("SELECT COUNT(*) as total FROM leaves WHERE status='pending'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم الموارد البشرية</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            direction: rtl;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            right: 0;
            top: 0;
            height: 100vh;
            width: 260px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px 0;
            transition: all 0.3s ease;
            z-index: 1000;
            box-shadow: -2px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar.collapsed {
            width: 80px;
        }

        .sidebar-header {
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .sidebar-header h2 {
            color: #fff;
            font-size: 1.4em;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar.collapsed .sidebar-header h2 span {
            display: none;
        }

        .toggle-btn {
            background: rgba(255,255,255,0.2);
            border: none;
            color: #fff;
            width: 35px;
            height: 35px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        .toggle-btn:hover {
            background: rgba(255,255,255,0.3);
        }

        .sidebar-menu {
            margin-top: 20px;
            list-style: none;
        }

        .menu-item {
            margin: 5px 10px;
        }

        .menu-item a {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: #fff;
            text-decoration: none;
            border-radius: 10px;
            transition: 0.3s;
            gap: 12px;
        }

        .menu-item a:hover {
            background: rgba(255,255,255,0.15);
            transform: translateX(-5px);
        }

        .menu-item a i {
            font-size: 1.2em;
            width: 25px;
            text-align: center;
        }

        .sidebar.collapsed .menu-item a span {
            display: none;
        }

        .menu-section {
            color: rgba(255,255,255,0.6);
            font-size: 0.8em;
            padding: 15px 25px 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar.collapsed .menu-section {
            display: none;
        }

        /* Main Content */
        .main-content {
            margin-right: 260px;
            transition: all 0.3s ease;
            min-height: 100vh;
        }

        .main-content.expanded {
            margin-right: 80px;
        }

        /* Header */
        .header {
            background: #fff;
            padding: 20px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            color: #2c3e50;
            font-size: 1.8em;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.2em;
        }

        /* Dashboard Cards */
        .dashboard-content {
            padding: 30px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            position: relative;
            overflow: hidden;
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            border-radius: 50%;
            transform: translate(30%, -30%);
        }

        .stat-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .stat-icon {
            width: 55px;
            height: 55px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5em;
            color: #fff;
        }

        .stat-icon.blue {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .stat-icon.green {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }

        .stat-icon.orange {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .stat-number {
            font-size: 2.5em;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #7f8c8d;
            font-size: 1em;
        }

        /* Quick Actions */
        .quick-actions {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .quick-actions h3 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 1.3em;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .action-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 20px;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            border-radius: 10px;
            text-decoration: none;
            color: #2c3e50;
            transition: 0.3s;
            border: 2px solid transparent;
        }

        .action-btn:hover {
            border-color: #667eea;
            transform: scale(1.02);
        }

        .action-btn i {
            font-size: 1.3em;
            color: #667eea;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 80px;
            }

            .main-content {
                margin-right: 80px;
            }

            .sidebar-header h2 span,
            .menu-item a span,
            .menu-section {
                display: none;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2>
                <i class="fas fa-building"></i>
                <span>نظام الموارد البشرية</span>
            </h2>
            <button class="toggle-btn" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <ul class="sidebar-menu">
            <li class="menu-section">القائمة الرئيسية</li>
            <li class="menu-item">
                <a href="dashboard.php">
                    <i class="fas fa-home"></i>
                    <span>لوحة التحكم</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="view_employees.php">
                    <i class="fas fa-users"></i>
                    <span>الموظفين</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="view_departments.php">
                    <i class="fas fa-sitemap"></i>
                    <span>الأقسام</span>
                </a>
            </li>
            
            <li class="menu-section">الإدارة</li>
            <li class="menu-item">
                <a href="view_attendance.php">
                    <i class="fas fa-calendar-check"></i>
                    <span>الحضور</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="view_leave_requests.php">
                    <i class="fas fa-umbrella-beach"></i>
                    <span>طلبات الإجازات</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="view_payslip.php">
                    <i class="fas fa-money-bill-wave"></i>
                    <span>الرواتب</span>
                </a>
            </li>

            <li class="menu-section">التقارير</li>
            <li class="menu-item">
                <a href="monthly_attendance_report.php">
                    <i class="fas fa-chart-line"></i>
                    <span>تقرير الحضور الشهري</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="employees_by_department.php">
                    <i class="fas fa-chart-pie"></i>
                    <span>الموظفين حسب القسم</span>
                </a>
            </li>

            <li class="menu-section">الإعدادات</li>
            <li class="menu-item">
                <a href="../controllers/logout.php">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>تسجيل الخروج</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Header -->
        <div class="header">
            <h1>لوحة التحكم</h1>
            <div class="user-info">
                <div>
                    <strong>مرحباً، Admin</strong>
                    <div style="font-size: 0.9em; color: #7f8c8d;">مدير النظام</div>
                </div>
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
            </div>
        </div>

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-card-header">
                        <div class="stat-icon blue">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                    <div class="stat-number"><?php echo $totalEmployees; ?></div>
                    <div class="stat-label">إجمالي الموظفين</div>
                </div>

                <div class="stat-card">
                    <div class="stat-card-header">
                        <div class="stat-icon green">
                            <i class="fas fa-sitemap"></i>
                        </div>
                    </div>
                    <div class="stat-number"><?php echo $totalDepartments; ?></div>
                    <div class="stat-label">الأقسام</div>
                </div>

                <div class="stat-card">
                    <div class="stat-card-header">
                        <div class="stat-icon orange">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                    <div class="stat-number"><?php echo $pendingLeaves; ?></div>
                    <div class="stat-label">طلبات الإجازات المعلقة</div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <h3><i class="fas fa-bolt"></i> الإجراءات السريعة</h3>
                <div class="actions-grid">
                    <a href="add_employee.php" class="action-btn">
                        <i class="fas fa-user-plus"></i>
                        <span>إضافة موظف</span>
                    </a>
                    <a href="add_department.php" class="action-btn">
                        <i class="fas fa-folder-plus"></i>
                        <span>إضافة قسم</span>
                    </a>
                    <a href="mark_attendance.php" class="action-btn">
                        <i class="fas fa-calendar-check"></i>
                        <span>تسجيل الحضور</span>
                    </a>
                    <a href="request_leave.php" class="action-btn">
                        <i class="fas fa-paper-plane"></i>
                        <span>طلب إجازة</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        }
    </script>

</body>
</html>