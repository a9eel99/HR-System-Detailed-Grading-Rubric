<?php
include __DIR__ . '/../auth.php';
include '../config/db.php';

$month = date('m');
$year = date('Y');

if(isset($_GET['month'])){
    $monthYear = $_GET['month']; 
    list($year, $month) = explode('-', $monthYear);
}

// Get overall statistics
$totalStats = $conn->query("
    SELECT 
        COUNT(DISTINCT employee_id) as total_employees,
        SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) as total_present,
        SUM(CASE WHEN status='Absent' THEN 1 ELSE 0 END) as total_absent
    FROM attendance 
    WHERE MONTH(attendance_date)=$month AND YEAR(attendance_date)=$year
");
$stats = $totalStats ? $totalStats->fetch_assoc() : ['total_employees' => 0, 'total_present' => 0, 'total_absent' => 0];

// Calculate attendance rate
$total_records = $stats['total_present'] + $stats['total_absent'];
$attendance_rate = $total_records > 0 ? round(($stats['total_present'] / $total_records) * 100, 1) : 0;
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير الحضور الشهري</title>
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

        .menu-item a:hover,
        .menu-item a.active {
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

        .header-title h1 {
            color: #2c3e50;
            font-size: 1.8em;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #7f8c8d;
            font-size: 0.9em;
            margin-top: 5px;
        }

        .breadcrumb a {
            color: #667eea;
            text-decoration: none;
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

        /* Content Container */
        .content-container {
            padding: 30px;
        }

        /* Month Selector */
        .month-selector {
            background: #fff;
            padding: 20px 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 25px;
        }

        .month-selector-title {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .month-form {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .month-input {
            flex: 1;
            max-width: 250px;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 0.95em;
            background: #f8f9fa;
            transition: 0.3s;
        }

        .month-input:focus {
            outline: none;
            border-color: #667eea;
            background: #fff;
        }

        .btn-submit {
            padding: 12px 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        /* Stats Cards */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 15px;
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .stat-icon {
            width: 55px;
            height: 55px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5em;
            color: #fff;
        }

        .stat-icon.employees {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .stat-icon.present {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }

        .stat-icon.absent {
            background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
        }

        .stat-icon.rate {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .stat-info h3 {
            color: #2c3e50;
            font-size: 1.8em;
            margin-bottom: 3px;
        }

        .stat-info p {
            color: #7f8c8d;
            font-size: 0.9em;
        }

        /* Department Section */
        .department-section {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            overflow: hidden;
            margin-bottom: 25px;
        }

        .department-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px 25px;
            color: #fff;
        }

        .department-header h3 {
            font-size: 1.3em;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table thead {
            background: #f8f9fa;
        }

        .data-table th {
            padding: 15px 20px;
            text-align: right;
            font-weight: 600;
            color: #495057;
            font-size: 0.9em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .data-table tbody tr {
            border-bottom: 1px solid #f0f2f5;
            transition: 0.3s;
        }

        .data-table tbody tr:hover {
            background: #f8f9fa;
        }

        .data-table td {
            padding: 18px 20px;
            color: #2c3e50;
        }

        .employee-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .employee-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: bold;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 600;
            display: inline-block;
        }

        .badge-present {
            background: #d4edda;
            color: #155724;
        }

        .badge-absent {
            background: #f8d7da;
            color: #721c24;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: #fff;
            border-radius: 12px;
        }

        .empty-state i {
            font-size: 4em;
            color: #dee2e6;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            color: #495057;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #7f8c8d;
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

            .stats-row {
                grid-template-columns: 1fr;
            }

            .month-form {
                flex-direction: column;
            }

            .month-input {
                max-width: 100%;
            }

            .data-table {
                font-size: 0.9em;
            }

            .data-table th,
            .data-table td {
                padding: 12px 10px;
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
                <a href="monthly_attendance_report.php" class="active">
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
            <div class="header-title">
                <div>
                    <h1>تقرير الحضور الشهري</h1>
                    <div class="breadcrumb">
                        <a href="dashboard.php">لوحة التحكم</a>
                        <i class="fas fa-chevron-left" style="font-size: 0.7em;"></i>
                        <span>تقرير الحضور الشهري</span>
                    </div>
                </div>
            </div>
            <div class="user-info">
                <div style="text-align: left;">
                    <strong>Admin</strong>
                    <div style="font-size: 0.9em; color: #7f8c8d;">مدير النظام</div>
                </div>
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="content-container">
            <!-- Month Selector -->
            <div class="month-selector">
                <div class="month-selector-title">
                    <i class="fas fa-calendar-alt"></i>
                    اختر الشهر
                </div>
                <form method="GET" class="month-form">
                    <input type="month" name="month" value="<?php echo "$year-$month"; ?>" class="month-input" required>
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-search"></i>
                        عرض التقرير
                    </button>
                </form>
            </div>

            <!-- Statistics -->
            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-icon employees">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_employees']; ?></h3>
                        <p>عدد الموظفين</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon present">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_present']; ?></h3>
                        <p>أيام الحضور</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon absent">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_absent']; ?></h3>
                        <p>أيام الغياب</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon rate">
                        <i class="fas fa-percentage"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $attendance_rate; ?>%</h3>
                        <p>نسبة الحضور</p>
                    </div>
                </div>
            </div>

            <!-- Departments -->
            <?php
            $departments = $conn->query("SELECT * FROM departments ORDER BY name");
            
            if($departments && $departments->num_rows > 0) {
                while($dept = $departments->fetch_assoc()){
            ?>
            <div class="department-section">
                <div class="department-header">
                    <h3>
                        <i class="fas fa-sitemap"></i>
                        قسم: <?php echo htmlspecialchars($dept['name']); ?>
                    </h3>
                </div>

                <?php
                $emps = $conn->query("SELECT * FROM employees WHERE department_id={$dept['id']} ORDER BY name");
                
                if($emps && $emps->num_rows > 0) {
                ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>الموظف</th>
                            <th>أيام الحضور</th>
                            <th>أيام الغياب</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while($emp = $emps->fetch_assoc()){
                            $emp_id = $emp['id'];
                            $initials = strtoupper(substr($emp['name'], 0, 1));

                            $presentResult = $conn->query("SELECT COUNT(*) AS cnt FROM attendance WHERE employee_id=$emp_id AND status='Present' AND MONTH(attendance_date)=$month AND YEAR(attendance_date)=$year");
                            $present = $presentResult ? $presentResult->fetch_assoc()['cnt'] : 0;
                            
                            $absentResult = $conn->query("SELECT COUNT(*) AS cnt FROM attendance WHERE employee_id=$emp_id AND status='Absent' AND MONTH(attendance_date)=$month AND YEAR(attendance_date)=$year");
                            $absent = $absentResult ? $absentResult->fetch_assoc()['cnt'] : 0;
                        ?>
                        <tr>
                            <td>
                                <div class="employee-cell">
                                    <div class="employee-icon"><?php echo $initials; ?></div>
                                    <strong><?php echo htmlspecialchars($emp['name']); ?></strong>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-present">
                                    <i class="fas fa-check"></i> <?php echo $present; ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-absent">
                                    <i class="fas fa-times"></i> <?php echo $absent; ?>
                                </span>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <?php } else { ?>
                <div class="empty-state">
                    <i class="fas fa-user-slash"></i>
                    <h3>لا يوجد موظفين</h3>
                    <p>لا يوجد موظفين في هذا القسم</p>
                </div>
                <?php } ?>
            </div>
            <?php 
                }
            } else {
            ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h3>لا توجد أقسام</h3>
                <p>لم يتم العثور على أي أقسام في النظام</p>
            </div>
            <?php } ?>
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