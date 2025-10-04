<?php
include __DIR__ . '/../auth.php';
include '../config/db.php';

$employees = $conn->query("SELECT e.*, d.name as department_name FROM employees e LEFT JOIN departments d ON e.department_id = d.id ORDER BY e.name");
$today = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الحضور</title>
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

        /* Date Card */
        .date-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 25px 30px;
            border-radius: 15px;
            color: #fff;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
        }

        .date-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .date-icon {
            width: 70px;
            height: 70px;
            background: rgba(255,255,255,0.2);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2em;
        }

        .date-details h2 {
            font-size: 1.5em;
            margin-bottom: 5px;
        }

        .date-details p {
            opacity: 0.9;
            font-size: 1.1em;
        }

        .quick-actions {
            display: flex;
            gap: 10px;
        }

        .quick-btn {
            padding: 10px 20px;
            background: rgba(255,255,255,0.2);
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 10px;
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }

        .quick-btn:hover {
            background: rgba(255,255,255,0.3);
        }

        /* Form Card */
        .form-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .form-header {
            padding: 25px 30px;
            border-bottom: 2px solid #f0f2f5;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .form-header h2 {
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.4em;
        }

        .search-box {
            display: flex;
            align-items: center;
            background: #f8f9fa;
            padding: 10px 15px;
            border-radius: 10px;
            width: 300px;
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

        /* Attendance List */
        .attendance-list {
            padding: 20px;
        }

        .employee-card {
            background: #fff;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            transition: 0.3s;
        }

        .employee-card:hover {
            border-color: #667eea;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }

        .employee-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .employee-info-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .employee-avatar {
            width: 55px;
            height: 55px;
            border-radius: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.3em;
            font-weight: bold;
        }

        .employee-details h3 {
            color: #2c3e50;
            font-size: 1.1em;
            margin-bottom: 5px;
        }

        .employee-meta {
            display: flex;
            gap: 15px;
            font-size: 0.9em;
            color: #7f8c8d;
        }

        .employee-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Status Options */
        .status-options {
            display: flex;
            gap: 12px;
        }

        .status-option {
            position: relative;
        }

        .status-option input[type="radio"] {
            display: none;
        }

        .status-label {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 500;
            background: #f8f9fa;
        }

        .status-label i {
            font-size: 1.2em;
        }

        .status-option input[type="radio"]:checked + .status-label {
            border-width: 2px;
        }

        .status-option input[type="radio"]:checked + .status-label.present {
            background: #d4edda;
            border-color: #28a745;
            color: #155724;
        }

        .status-option input[type="radio"]:checked + .status-label.absent {
            background: #f8d7da;
            border-color: #dc3545;
            color: #721c24;
        }

        .status-option input[type="radio"]:checked + .status-label.late {
            background: #fff3cd;
            border-color: #ffc107;
            color: #856404;
        }

        .status-label:hover {
            transform: scale(1.02);
        }

        /* Action Bar */
        .action-bar {
            padding: 20px 30px;
            border-top: 2px solid #f0f2f5;
            background: #f8f9fa;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .selection-count {
            color: #495057;
            font-weight: 500;
        }

        .selection-count span {
            color: #667eea;
            font-weight: 600;
            font-size: 1.1em;
        }

        .action-buttons {
            display: flex;
            gap: 12px;
        }

        .btn {
            padding: 14px 30px;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: 0.3s;
            border: none;
            cursor: pointer;
            font-size: 1em;
            font-weight: 600;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #fff;
            color: #495057;
            border: 2px solid #e0e0e0;
        }

        .btn-secondary:hover {
            background: #f8f9fa;
        }

        /* Bulk Actions */
        .bulk-actions {
            background: #fff;
            padding: 20px 30px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .bulk-actions h3 {
            color: #2c3e50;
            font-size: 1.1em;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .bulk-buttons {
            display: flex;
            gap: 10px;
        }

        .bulk-btn {
            padding: 10px 18px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.95em;
            transition: 0.3s;
        }

        .bulk-btn.present {
            background: #d4edda;
            color: #155724;
        }

        .bulk-btn.absent {
            background: #f8d7da;
            color: #721c24;
        }

        .bulk-btn.late {
            background: #fff3cd;
            color: #856404;
        }

        .bulk-btn:hover {
            transform: scale(1.05);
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

            .date-card {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }

            .search-box {
                width: 100%;
            }

            .status-options {
                flex-direction: column;
            }

            .bulk-actions {
                flex-direction: column;
                gap: 15px;
            }

            .action-bar {
                flex-direction: column;
                gap: 15px;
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
                    <h1>تسجيل الحضور اليومي</h1>
                    <div class="breadcrumb">
                        <a href="dashboard.php">لوحة التحكم</a>
                        <i class="fas fa-chevron-left" style="font-size: 0.7em;"></i>
                        <a href="view_attendance.php">الحضور</a>
                        <i class="fas fa-chevron-left" style="font-size: 0.7em;"></i>
                        <span>تسجيل الحضور</span>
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
            <!-- Date Card -->
            <div class="date-card">
                <div class="date-info">
                    <div class="date-icon">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <div class="date-details">
                        <h2>تسجيل حضور اليوم</h2>
                        <p><?php echo date('l، d F Y', strtotime($today)); ?></p>
                    </div>
                </div>
                <div class="quick-actions">
                    <a href="view_attendance.php" class="quick-btn">
                        <i class="fas fa-list"></i>
                        عرض السجلات
                    </a>
                </div>
            </div>

            <form action="../controllers/mark_attendance.php" method="POST" id="attendanceForm">
                <!-- Bulk Actions -->
                <div class="bulk-actions">
                    <h3>
                        <i class="fas fa-bolt"></i>
                        إجراءات سريعة
                    </h3>
                    <div class="bulk-buttons">
                        <button type="button" class="bulk-btn present" onclick="markAll('present')">
                            <i class="fas fa-check-circle"></i>
                            تحديد الكل حاضر
                        </button>
                        <button type="button" class="bulk-btn absent" onclick="markAll('absent')">
                            <i class="fas fa-times-circle"></i>
                            تحديد الكل غائب
                        </button>
                        <button type="button" class="bulk-btn late" onclick="markAll('late')">
                            <i class="fas fa-clock"></i>
                            تحديد الكل متأخر
                        </button>
                    </div>
                </div>

                <!-- Form Card -->
                <div class="form-card">
                    <div class="form-header">
                        <h2>
                            <i class="fas fa-users"></i>
                            قائمة الموظفين
                            <span class="record-count" style="background: #667eea; color: #fff; padding: 3px 12px; border-radius: 20px; font-size: 0.85em;">
                                <?php echo $employees->num_rows; ?>
                            </span>
                        </h2>
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchInput" placeholder="ابحث عن موظف..." onkeyup="searchEmployees()">
                        </div>
                    </div>

                    <div class="attendance-list" id="employeeList">
                        <?php if($employees->num_rows > 0) { 
                            while($emp = $employees->fetch_assoc()) { 
                                $initials = strtoupper(substr($emp['name'], 0, 1));
                        ?>
                        <div class="employee-card" data-name="<?php echo htmlspecialchars($emp['name']); ?>">
                            <div class="employee-header">
                                <div class="employee-info-section">
                                    <div class="employee-avatar"><?php echo $initials; ?></div>
                                    <div class="employee-details">
                                        <h3><?php echo htmlspecialchars($emp['name']); ?></h3>
                                        <div class="employee-meta">
                                            <span>
                                                <i class="fas fa-envelope"></i>
                                                <?php echo htmlspecialchars($emp['email']); ?>
                                            </span>
                                            <?php if($emp['department_name']) { ?>
                                            <span>
                                                <i class="fas fa-building"></i>
                                                <?php echo htmlspecialchars($emp['department_name']); ?>
                                            </span>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="status-options">
                                    <div class="status-option">
                                        <input type="radio" 
                                               name="status[<?php echo $emp['id']; ?>]" 
                                               value="present" 
                                               id="present_<?php echo $emp['id']; ?>" 
                                               required>
                                        <label for="present_<?php echo $emp['id']; ?>" class="status-label present">
                                            <i class="fas fa-check-circle"></i>
                                            حاضر
                                        </label>
                                    </div>
                                    <div class="status-option">
                                        <input type="radio" 
                                               name="status[<?php echo $emp['id']; ?>]" 
                                               value="absent" 
                                               id="absent_<?php echo $emp['id']; ?>">
                                        <label for="absent_<?php echo $emp['id']; ?>" class="status-label absent">
                                            <i class="fas fa-times-circle"></i>
                                            غائب
                                        </label>
                                    </div>
                                    <div class="status-option">
                                        <input type="radio" 
                                               name="status[<?php echo $emp['id']; ?>]" 
                                               value="late" 
                                               id="late_<?php echo $emp['id']; ?>">
                                        <label for="late_<?php echo $emp['id']; ?>" class="status-label late">
                                            <i class="fas fa-clock"></i>
                                            متأخر
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } 
                        } else { ?>
                        <div class="empty-state">
                            <i class="fas fa-users-slash"></i>
                            <h3>لا يوجد موظفين</h3>
                            <p>لا يمكن تسجيل الحضور بدون موظفين في النظام</p>
                        </div>
                        <?php } ?>
                    </div>

                    <?php if($employees->num_rows > 0) { ?>
                    <div class="action-bar">
                        <div class="selection-count">
                            تم تسجيل <span id="selectedCount">0</span> من <span><?php echo $employees->num_rows; ?></span> موظف
                        </div>
                        <div class="action-buttons">
                            <a href="view_attendance.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i>
                                إلغاء
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i>
                                حفظ الحضور
                            </button>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        }

        function searchEmployees() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toLowerCase();
            const cards = document.querySelectorAll('.employee-card');

            cards.forEach(card => {
                const name = card.getAttribute('data-name').toLowerCase();
                if (name.indexOf(filter) > -1) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        function markAll(status) {
            const radios = document.querySelectorAll(`input[value="${status}"]`);
            radios.forEach(radio => {
                radio.checked = true;
            });
            updateCount();
        }

        function updateCount() {
            const checkedRadios = document.querySelectorAll('input[type="radio"]:checked');
            document.getElementById('selectedCount').textContent = checkedRadios.length;
        }

        // Update count on any radio change
        document.addEventListener('change', function(e) {
            if (e.target.type === 'radio') {
                updateCount();
            }
        });

        // Form validation
        document.getElementById('attendanceForm').addEventListener('submit', function(e) {
            const totalEmployees = <?php echo $employees->num_rows; ?>;
            const selectedCount = document.querySelectorAll('input[type="radio"]:checked').length;
            
            if (selectedCount < totalEmployees) {
                if (!confirm(`لم يتم تسجيل حضور ${totalEmployees - selectedCount} موظف. هل تريد المتابعة؟`)) {
                    e.preventDefault();
                    return false;
                }
            }
        });
    </script>

</body>
</html>