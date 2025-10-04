<?php
include __DIR__ . '/../auth.php';
include '../config/db.php';

if(!isset($_GET['id'])) exit("No ID specified");

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM employees WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$employee = $result->fetch_assoc();

if(!$employee) exit("Employee not found");

$success_message = '';
$error_message = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $salary = $_POST['salary'];
    $department_id = $_POST['department_id']; 

    $stmt = $conn->prepare("
        UPDATE employees 
        SET name=?, email=?, phone=?, salary=?, department_id=? 
        WHERE id=?
    ");
    $stmt->bind_param("sssiii", $name, $email, $phone, $salary, $department_id, $id);

    if($stmt->execute()){
        header("Location: view_employees.php");
        exit();
    } else {
        $error_message = "حدث خطأ أثناء تحديث البيانات: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل بيانات الموظف</title>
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
            max-width: 1000px;
            margin: 0 auto;
        }

        /* Form Card */
        .form-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .form-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 25px 30px;
            color: #fff;
        }

        .form-header h2 {
            font-size: 1.5em;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .form-header p {
            margin-top: 8px;
            opacity: 0.9;
            font-size: 0.95em;
        }

        .form-body {
            padding: 35px 30px;
        }

        /* Messages */
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            border: 1px solid #c3e6cb;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            border: 1px solid #f5c6cb;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Form Grid */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 0;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            color: #2c3e50;
            font-size: 0.95em;
            font-weight: 600;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        label i {
            color: #667eea;
            width: 18px;
        }

        .required {
            color: #e74c3c;
            font-size: 1.1em;
        }

        input, select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #f8f9fa;
            font-family: inherit;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #667eea;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        select {
            cursor: pointer;
        }

        /* Button Group */
        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 35px;
            padding-top: 25px;
            border-top: 2px solid #f0f2f5;
        }

        .btn {
            flex: 1;
            padding: 14px 25px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #fff;
            color: #667eea;
            border: 2px solid #667eea;
        }

        .btn-secondary:hover {
            background: #667eea;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
        }

        .btn:active {
            transform: translateY(0);
        }

        /* Info Box */
        .info-box {
            background: #e7f3ff;
            border-right: 4px solid #2196f3;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            display: flex;
            align-items: start;
            gap: 12px;
        }

        .info-box i {
            color: #2196f3;
            font-size: 1.3em;
            margin-top: 2px;
        }

        .info-box-content {
            flex: 1;
        }

        .info-box-title {
            font-weight: 600;
            color: #1976d2;
            margin-bottom: 5px;
        }

        .info-box-text {
            color: #1976d2;
            font-size: 0.9em;
            line-height: 1.5;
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

            .form-grid {
                grid-template-columns: 1fr;
            }

            .button-group {
                flex-direction: column;
            }

            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .content-container {
                padding: 20px;
            }

            .form-body {
                padding: 25px 20px;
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
                    <h1>تعديل بيانات الموظف</h1>
                    <div class="breadcrumb">
                        <a href="dashboard.php">لوحة التحكم</a>
                        <i class="fas fa-chevron-left" style="font-size: 0.7em;"></i>
                        <a href="view_employees.php">الموظفين</a>
                        <i class="fas fa-chevron-left" style="font-size: 0.7em;"></i>
                        <span>تعديل الموظف</span>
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
            <?php if($success_message): ?>
            <div class="success-message">
                <i class="fas fa-check-circle"></i>
                <span><?php echo $success_message; ?></span>
            </div>
            <?php endif; ?>

            <?php if($error_message): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo $error_message; ?></span>
            </div>
            <?php endif; ?>

            <div class="form-card">
                <div class="form-header">
                    <h2>
                        <i class="fas fa-user-edit"></i>
                        تعديل بيانات الموظف
                    </h2>
                    <p>قم بتحديث معلومات الموظف في النموذج أدناه</p>
                </div>

                <div class="form-body">
                    <div class="info-box">
                        <i class="fas fa-info-circle"></i>
                        <div class="info-box-content">
                            <div class="info-box-title">ملاحظة هامة</div>
                            <div class="info-box-text">
                                الحقول المميزة بعلامة (<span class="required">*</span>) إلزامية ويجب تعبئتها
                            </div>
                        </div>
                    </div>

                    <form method="POST">
                        <div class="form-grid">
                            <div class="form-group">
                                <label>
                                    <i class="fas fa-user"></i>
                                    الاسم الكامل
                                    <span class="required">*</span>
                                </label>
                                <input type="text" name="name" value="<?php echo htmlspecialchars($employee['name']); ?>" required placeholder="أدخل الاسم الكامل">
                            </div>

                            <div class="form-group">
                                <label>
                                    <i class="fas fa-envelope"></i>
                                    البريد الإلكتروني
                                    <span class="required">*</span>
                                </label>
                                <input type="email" name="email" value="<?php echo htmlspecialchars($employee['email']); ?>" required placeholder="example@email.com">
                            </div>

                            <div class="form-group">
                                <label>
                                    <i class="fas fa-phone"></i>
                                    رقم الهاتف
                                </label>
                                <input type="text" name="phone" value="<?php echo htmlspecialchars($employee['phone']); ?>" placeholder="07XXXXXXXX">
                            </div>

                            <div class="form-group">
                                <label>
                                    <i class="fas fa-money-bill-wave"></i>
                                    الراتب
                                </label>
                                <input type="number" step="0.01" name="salary" value="<?php echo htmlspecialchars($employee['salary']); ?>" placeholder="0.00">
                            </div>

                            <div class="form-group full-width">
                                <label>
                                    <i class="fas fa-building"></i>
                                    القسم
                                </label>
                                <select name="department_id">
                                    <option value="">-- اختر القسم --</option>
                                    <?php
                                    $depts = $conn->query("SELECT * FROM departments ORDER BY name");
                                    while($d = $depts->fetch_assoc()){
                                        $selected = ($employee['department_id']==$d['id']) ? "selected" : "";
                                        echo "<option value='{$d['id']}' $selected>" . htmlspecialchars($d['name']) . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="button-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i>
                                حفظ التعديلات
                            </button>
                            <a href="view_employees.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i>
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
    </script>

</body>
</html>