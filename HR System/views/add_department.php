<?php
include __DIR__ . '/../auth.php';
include '../config/db.php';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة قسم جديد</title>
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
            max-width: 700px;
            margin: 0 auto;
        }

        /* Form Card */
        .form-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .form-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 30px;
            color: #fff;
            text-align: center;
        }

        .form-header-icon {
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5em;
            margin: 0 auto 20px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        .form-header h2 {
            font-size: 1.8em;
            margin-bottom: 8px;
        }

        .form-header p {
            opacity: 0.9;
            font-size: 1em;
        }

        .form-body {
            padding: 40px 35px;
        }

        .info-box {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            border-right: 4px solid #2196f3;
            padding: 18px 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            display: flex;
            align-items: start;
            gap: 15px;
        }

        .info-box i {
            color: #1976d2;
            font-size: 1.5em;
            margin-top: 2px;
        }

        .info-box-content {
            flex: 1;
        }

        .info-box-content h4 {
            color: #1976d2;
            margin-bottom: 8px;
            font-size: 1.1em;
        }

        .info-box-content ul {
            margin: 0;
            padding-right: 20px;
            color: #0d47a1;
        }

        .info-box-content li {
            margin: 5px 0;
            font-size: 0.95em;
        }

        .form-group {
            margin-bottom: 30px;
        }

        .form-group label {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 1.1em;
        }

        .form-group label i {
            color: #667eea;
            font-size: 1.2em;
        }

        .required {
            color: #e74c3c;
            margin-right: 4px;
        }

        .form-control {
            padding: 15px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 1.1em;
            transition: 0.3s;
            background: #f8f9fa;
            width: 100%;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .input-hint {
            font-size: 0.9em;
            color: #7f8c8d;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .input-hint i {
            font-size: 0.9em;
        }

        /* Icon Selection */
        .icon-selection {
            margin-top: 15px;
        }

        .icon-selection-label {
            color: #495057;
            font-size: 0.95em;
            margin-bottom: 12px;
            display: block;
        }

        .icon-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 10px;
        }

        .icon-option {
            width: 100%;
            aspect-ratio: 1;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            background: #f8f9fa;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5em;
            color: #667eea;
        }

        .icon-option:hover {
            border-color: #667eea;
            background: #fff;
            transform: scale(1.05);
        }

        .icon-option.selected {
            border-color: #667eea;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
        }

        /* Buttons */
        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 35px;
            padding-top: 30px;
            border-top: 2px solid #f0f2f5;
        }

        .btn {
            padding: 16px 35px;
            border-radius: 12px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: 0.3s;
            border: none;
            cursor: pointer;
            font-size: 1.05em;
            font-weight: 600;
            justify-content: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            flex: 1;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #f8f9fa;
            color: #495057;
            border: 2px solid #e0e0e0;
        }

        .btn-secondary:hover {
            background: #e9ecef;
            border-color: #dee2e6;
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

            .content-container {
                padding: 20px 15px;
            }

            .form-body {
                padding: 30px 20px;
            }

            .form-actions {
                flex-direction: column;
            }

            .icon-grid {
                grid-template-columns: repeat(4, 1fr);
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
                <a href="view_departments.php" class="active">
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
                    <h1>إضافة قسم جديد</h1>
                    <div class="breadcrumb">
                        <a href="dashboard.php">لوحة التحكم</a>
                        <i class="fas fa-chevron-left" style="font-size: 0.7em;"></i>
                        <a href="view_departments.php">الأقسام</a>
                        <i class="fas fa-chevron-left" style="font-size: 0.7em;"></i>
                        <span>إضافة قسم</span>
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
            <div class="form-card">
                <div class="form-header">
                    <div class="form-header-icon">
                        <i class="fas fa-sitemap"></i>
                    </div>
                    <h2>إنشاء قسم جديد</h2>
                    <p>أضف قسماً جديداً لتنظيم موظفيك بشكل أفضل</p>
                </div>

                <div class="form-body">
                    <div class="info-box">
                        <i class="fas fa-lightbulb"></i>
                        <div class="info-box-content">
                            <h4>نصائح لإنشاء قسم فعال</h4>
                            <ul>
                                <li>اختر اسماً واضحاً يعبر عن وظيفة القسم</li>
                                <li>تأكد من عدم تكرار أسماء الأقسام</li>
                                <li>يمكنك تعيين الموظفين للقسم لاحقاً</li>
                            </ul>
                        </div>
                    </div>

                    <form action="../controllers/add_department.php" method="POST" id="departmentForm">
                        <div class="form-group">
                            <label>
                                <i class="fas fa-building"></i>
                                اسم القسم
                                <span class="required">*</span>
                            </label>
                            <input 
                                type="text" 
                                name="name" 
                                class="form-control" 
                                placeholder="مثال: قسم الموارد البشرية" 
                                required
                                minlength="3"
                            >
                            <span class="input-hint">
                                <i class="fas fa-info-circle"></i>
                                يجب أن يكون الاسم 3 أحرف على الأقل
                            </span>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check-circle"></i>
                                إنشاء القسم
                            </button>
                            <a href="view_departments.php" class="btn btn-secondary">
                                <i class="fas fa-times-circle"></i>
                                إلغاء
                            </a>
                        </div>
                    </form>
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

        // Form validation
        document.getElementById('departmentForm').addEventListener('submit', function(e) {
            const name = this.name.value.trim();
            
            if (name.length < 3) {
                e.preventDefault();
                alert('اسم القسم يجب أن يكون 3 أحرف على الأقل');
                return false;
            }
            
            if (name.length > 100) {
                e.preventDefault();
                alert('اسم القسم طويل جداً');
                return false;
            }
        });

        // Auto-focus on input
        window.addEventListener('load', function() {
            document.querySelector('input[name="name"]').focus();
        });
    </script>

</body>
</html>