<?php
include __DIR__ . '/../auth.php';
include '../config/db.php';

// Set UTF-8 encoding
mysqli_set_charset($conn, "utf8mb4");

// Get filter parameters with validation
$filterDate = isset($_GET['date']) && !empty($_GET['date']) ? $_GET['date'] : '';
$filterStatus = isset($_GET['status']) && !empty($_GET['status']) ? $_GET['status'] : '';
$filterEmployee = isset($_GET['employee']) && !empty($_GET['employee']) ? intval($_GET['employee']) : 0;

// Build query with prepared statement
$query = "SELECT a.*, e.name, e.id as emp_id 
          FROM attendance a 
          JOIN employees e ON a.employee_id = e.id 
          WHERE 1=1";

$params = [];
$types = '';

if ($filterDate) {
    $query .= " AND a.attendance_date = ?";
    $params[] = $filterDate;
    $types .= 's';
}
if ($filterStatus) {
    $query .= " AND a.status = ?";
    $params[] = $filterStatus;
    $types .= 's';
}
if ($filterEmployee > 0) {
    $query .= " AND a.employee_id = ?";
    $params[] = $filterEmployee;
    $types .= 'i';
}

$query .= " ORDER BY a.attendance_date DESC, e.name";

// Execute query
$stmt = $conn->prepare($query);
if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Get employees for filter
$employees = $conn->query("SELECT id, name FROM employees ORDER BY name");

// Get statistics
$statsQuery = "
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present,
        SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent,
        SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late
    FROM attendance
    WHERE attendance_date = CURDATE()
";
$statsResult = $conn->query($statsQuery);
$stats = $statsResult ? $statsResult->fetch_assoc() : ['total' => 0, 'present' => 0, 'absent' => 0, 'late' => 0];

// Debug: Check if there's any data at all
$totalRecords = $conn->query("SELECT COUNT(*) as count FROM attendance")->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سجلات الحضور</title>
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

        /* Debug Alert */
        .debug-alert {
            background: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Stats Cards */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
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

        .stat-icon.present {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }

        .stat-icon.absent {
            background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
        }

        .stat-icon.late {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .stat-icon.total {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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

        /* Filter Bar */
        .filter-bar {
            background: #fff;
            padding: 20px 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 25px;
        }

        .filter-title {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .filter-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
        }

        .filter-group label {
            color: #495057;
            font-size: 0.9em;
            margin-bottom: 6px;
            font-weight: 500;
        }

        .filter-control {
            padding: 10px 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 0.95em;
            transition: 0.3s;
            background: #f8f9fa;
        }

        .filter-control:focus {
            outline: none;
            border-color: #667eea;
            background: #fff;
        }

        .filter-actions {
            display: flex;
            gap: 10px;
            align-items: flex-end;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
            border: none;
            cursor: pointer;
            font-size: 0.95em;
            font-weight: 500;
        }

        .btn-filter {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
        }

        .btn-filter:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .btn-reset {
            background: #f8f9fa;
            color: #495057;
            border: 2px solid #e0e0e0;
        }

        .btn-reset:hover {
            background: #e9ecef;
        }

        .btn-mark {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: #fff;
            margin-right: auto;
        }

        .btn-mark:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(17, 153, 142, 0.4);
        }

        /* Table Container */
        .table-container {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .table-header {
            padding: 20px 25px;
            border-bottom: 2px solid #f0f2f5;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-header h2 {
            color: #2c3e50;
            font-size: 1.3em;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .record-count {
            background: #667eea;
            color: #fff;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 0.85em;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #f8f9fa;
        }

        th {
            padding: 15px 20px;
            text-align: right;
            color: #2c3e50;
            font-weight: 600;
            font-size: 0.95em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 18px 20px;
            border-bottom: 1px solid #f0f2f5;
            color: #495057;
        }

        tbody tr {
            transition: 0.2s;
        }

        tbody tr:hover {
            background: #f8f9fa;
        }

        .employee-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .employee-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: bold;
        }

        /* Status Badge */
        .status-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .status-badge.present {
            background: #d4edda;
            color: #155724;
        }

        .status-badge.absent {
            background: #f8d7da;
            color: #721c24;
        }

        .status-badge.late {
            background: #fff3cd;
            color: #856404;
        }

        .status-badge i {
            font-size: 0.9em;
        }

        /* Date Cell */
        .date-cell {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .date-day {
            font-weight: 600;
            color: #2c3e50;
        }

        .date-time {
            font-size: 0.85em;
            color: #7f8c8d;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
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

            .filter-row {
                grid-template-columns: 1fr;
            }

            table {
                font-size: 0.9em;
            }

            th, td {
                padding: 12px 10px;
            }

            .employee-avatar {
                display: none;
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
                <a href="view_attendance.php" class="active">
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
            <div class="header-title">
                <div>
                    <h1>سجلات الحضور</h1>
                    <div class="breadcrumb">
                        <a href="dashboard.php">لوحة التحكم</a>
                        <i class="fas fa-chevron-left" style="font-size: 0.7em;"></i>
                        <span>الحضور</span>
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
            <?php if ($totalRecords == 0): ?>
            <div class="debug-alert">
                <i class="fas fa-exclamation-triangle"></i>
                <div>
                    <strong>تنبيه:</strong> لا توجد أي سجلات حضور في قاعدة البيانات. يرجى إضافة سجلات جديدة.
                </div>
            </div>
            <?php endif; ?>

            <!-- Statistics -->
            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-icon total">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total'] ?? 0; ?></h3>
                        <p>إجمالي اليوم</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon present">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['present'] ?? 0; ?></h3>
                        <p>حاضر</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon absent">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['absent'] ?? 0; ?></h3>
                        <p>غائب</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon late">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['late'] ?? 0; ?></h3>
                        <p>متأخر</p>
                    </div>
                </div>
            </div>

            <!-- Filter Bar -->
            <div class="filter-bar">
                <div class="filter-title">
                    <i class="fas fa-filter"></i>
                    تصفية السجلات
                </div>
                <form method="GET" action="">
                    <div class="filter-row">
                        <div class="filter-group">
                            <label>التاريخ</label>
                            <input type="date" name="date" class="filter-control" value="<?php echo htmlspecialchars($filterDate); ?>">
                        </div>
                        <div class="filter-group">
                            <label>الحالة</label>
                            <select name="status" class="filter-control">
                                <option value="">الكل</option>
                                <option value="present" <?php echo $filterStatus == 'present' ? 'selected' : ''; ?>>حاضر</option>
                                <option value="absent" <?php echo $filterStatus == 'absent' ? 'selected' : ''; ?>>غائب</option>
                                <option value="late" <?php echo $filterStatus == 'late' ? 'selected' : ''; ?>>متأخر</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label>الموظف</label>
                            <select name="employee" class="filter-control">
                                <option value="">الكل</option>
                                <?php 
                                if ($employees && $employees->num_rows > 0) {
                                    while($emp = $employees->fetch_assoc()) { 
                                ?>
                                <option value="<?php echo $emp['id']; ?>" <?php echo $filterEmployee == $emp['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($emp['name']); ?>
                                </option>
                                <?php 
                                    }
                                } 
                                ?>
                            </select>
                        </div>
                        <div class="filter-actions">
                            <a href="mark_attendance.php" class="btn btn-mark">
                                <i class="fas fa-plus-circle"></i>
                                تسجيل حضور
                            </a>
                            <button type="submit" class="btn btn-filter">
                                <i class="fas fa-search"></i>
                                بحث
                            </button>
                            <a href="view_attendance.php" class="btn btn-reset">
                                <i class="fas fa-redo"></i>
                                إعادة تعيين
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Table -->
            <div class="table-container">
                <div class="table-header">
                    <h2>
                        <i class="fas fa-list"></i>
                        جميع السجلات
                        <span class="record-count"><?php echo $result->num_rows; ?></span>
                    </h2>
                </div>

                <?php if($result->num_rows > 0) { ?>
                <table>
                    <thead>
                        <tr>
                            <th>الموظف</th>
                            <th>التاريخ</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()) { 
                            $initials = strtoupper(substr($row['name'], 0, 1));
                            $date = new DateTime($row['attendance_date']);
                        ?>
                        <tr>
                            <td>
                                <div class="employee-cell">
                                    <div class="employee-avatar"><?php echo $initials; ?></div>
                                    <span><?php echo htmlspecialchars($row['name']); ?></span>
                                </div>
                            </td>
                            <td>
                                <div class="date-cell">
                                    <span class="date-day"><?php echo $date->format('Y-m-d'); ?></span>
                                    <span class="date-time"><?php echo $date->format('l'); ?></span>
                                </div>
                            </td>
                            <td>
                                <?php 
                                $status = strtolower($row['status']);
                                $statusClass = $status;
                                $statusIcon = '';
                                $statusText = '';
                                
                                switch($status) {
                                    case 'present':
                                        $statusIcon = 'fa-check-circle';
                                        $statusText = 'حاضر';
                                        break;
                                    case 'absent':
                                        $statusIcon = 'fa-times-circle';
                                        $statusText = 'غائب';
                                        break;
                                    case 'late':
                                        $statusIcon = 'fa-clock';
                                        $statusText = 'متأخر';
                                        break;
                                    default:
                                        $statusIcon = 'fa-question-circle';
                                        $statusText = $row['status'];
                                }
                                ?>
                                <span class="status-badge <?php echo $statusClass; ?>">
                                    <i class="fas <?php echo $statusIcon; ?>"></i>
                                    <?php echo $statusText; ?>
                                </span>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <?php } else { ?>
                <div class="empty-state">
                    <i class="fas fa-calendar-times"></i>
                    <h3>لا توجد سجلات</h3>
                    <p>لم يتم العثور على سجلات حضور بالمعايير المحددة</p>
                    <br>
                    <a href="mark_attendance.php" class="btn btn-mark">
                        <i class="fas fa-plus-circle"></i>
                        تسجيل حضور جديد
                    </a>
                </div>
                <?php } ?>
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