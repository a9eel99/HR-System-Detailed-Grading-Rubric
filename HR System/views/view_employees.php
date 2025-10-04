<?php
include __DIR__ . '/../auth.php';
include '../config/db.php';

$result = $conn->query("SELECT e.*, d.name as department_name FROM employees e LEFT JOIN departments d ON e.department_id = d.id ORDER BY e.id DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة الموظفين</title>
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

        .header-title {
            display: flex;
            align-items: center;
            gap: 15px;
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

        /* Toolbar */
        .toolbar {
            background: #fff;
            padding: 20px 25px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .search-box {
            display: flex;
            align-items: center;
            background: #f8f9fa;
            padding: 10px 15px;
            border-radius: 10px;
            flex: 1;
            max-width: 400px;
        }

        .search-box input {
            border: none;
            background: none;
            outline: none;
            width: 100%;
            padding: 5px;
            font-size: 1em;
        }

        .search-box i {
            color: #7f8c8d;
            margin-left: 10px;
        }

        .btn {
            padding: 12px 25px;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
            border: none;
            cursor: pointer;
            font-size: 1em;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        /* Table Container */
        .table-container {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .table-header {
            padding: 20px 25px;
            border-bottom: 2px solid #f0f2f5;
        }

        .table-header h2 {
            color: #2c3e50;
            font-size: 1.3em;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .employee-count {
            background: #667eea;
            color: #fff;
            padding: 3px 10px;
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

        /* Employee Info */
        .employee-info {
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

        .employee-details {
            display: flex;
            flex-direction: column;
        }

        .employee-name {
            font-weight: 600;
            color: #2c3e50;
        }

        .employee-email {
            font-size: 0.85em;
            color: #7f8c8d;
        }

        /* Badge */
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 500;
        }

        .badge-department {
            background: #e3f2fd;
            color: #1976d2;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-action {
            width: 35px;
            height: 35px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
            border: none;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-edit {
            background: #e3f2fd;
            color: #1976d2;
        }

        .btn-edit:hover {
            background: #1976d2;
            color: #fff;
        }

        .btn-delete {
            background: #ffebee;
            color: #c62828;
        }

        .btn-delete:hover {
            background: #c62828;
            color: #fff;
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

            .toolbar {
                flex-direction: column;
            }

            .search-box {
                max-width: 100%;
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
                <a href="view_employees.php" class="active">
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
            <div class="header-title">
                <div>
                    <h1>قائمة الموظفين</h1>
                    <div class="breadcrumb">
                        <a href="dashboard.php">لوحة التحكم</a>
                        <i class="fas fa-chevron-left" style="font-size: 0.7em;"></i>
                        <span>الموظفين</span>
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
            <!-- Toolbar -->
            <div class="toolbar">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="ابحث عن موظف..." onkeyup="searchTable()">
                </div>
                <a href="add_employee.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    إضافة موظف جديد
                </a>
            </div>

            <!-- Table -->
            <div class="table-container">
                <div class="table-header">
                    <h2>
                        <i class="fas fa-users"></i>
                        جميع الموظفين
                        <span class="employee-count"><?php echo $result->num_rows; ?></span>
                    </h2>
                </div>
                
                <?php if($result->num_rows > 0) { ?>
                <table id="employeesTable">
                    <thead>
                        <tr>
                            <th>الموظف</th>
                            <th>رقم الهاتف</th>
                            <th>القسم</th>
                            <th>الراتب</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()) { 
                            $initials = strtoupper(substr($row['name'], 0, 1));
                        ?>
                        <tr>
                            <td>
                                <div class="employee-info">
                                    <div class="employee-avatar"><?php echo $initials; ?></div>
                                    <div class="employee-details">
                                        <span class="employee-name"><?php echo htmlspecialchars($row['name']); ?></span>
                                        <span class="employee-email"><?php echo htmlspecialchars($row['email']); ?></span>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($row['phone']); ?></td>
                            <td>
                                <span class="badge badge-department">
                                    <?php echo $row['department_name'] ? htmlspecialchars($row['department_name']) : 'غير محدد'; ?>
                                </span>
                            </td>
                            <td><strong><?php echo number_format($row['salary'], 2); ?> JOD</strong></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="edit_employee.php?id=<?php echo $row['id']; ?>" class="btn-action btn-edit" title="تعديل">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="../controllers/delete_employee.php?id=<?php echo $row['id']; ?>" 
                                       class="btn-action btn-delete" 
                                       onclick="return confirm('هل أنت متأكد من حذف هذا الموظف؟')"
                                       title="حذف">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <?php } else { ?>
                <div class="empty-state">
                    <i class="fas fa-users"></i>
                    <h3>لا يوجد موظفين</h3>
                    <p>ابدأ بإضافة موظف جديد</p>
                    <br>
                    <a href="add_employee.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        إضافة موظف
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

        function searchTable() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toLowerCase();
            const table = document.getElementById('employeesTable');
            const tr = table.getElementsByTagName('tr');

            for (let i = 1; i < tr.length; i++) {
                const td = tr[i].getElementsByTagName('td');
                let found = false;
                
                for (let j = 0; j < td.length - 1; j++) {
                    if (td[j]) {
                        const txtValue = td[j].textContent || td[j].innerText;
                        if (txtValue.toLowerCase().indexOf(filter) > -1) {
                            found = true;
                            break;
                        }
                    }
                }
                
                tr[i].style.display = found ? '' : 'none';
            }
        }
    </script>

</body>
</html>