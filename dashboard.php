<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// جلب الدورات حسب صلاحية المستخدم
if ($_SESSION['user_role'] == 'instructor') {
    $stmt = $conn->prepare("SELECT * FROM courses WHERE instructor_id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
} else {
    $stmt = $conn->prepare("SELECT courses.*, users.name as instructor_name 
                           FROM courses 
                           JOIN users ON courses.instructor_id = users.id");
}
$stmt->execute();
$courses = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; display: flex; }
        .sidebar { width: 250px; background: #333; color: white; height: 100vh; padding: 20px; }
        .sidebar a { color: white; text-decoration: none; display: block; padding: 10px; margin: 5px 0; }
        .sidebar a:hover { background: #4CAF50; }
        .main-content { flex: 1; padding: 20px; }
        .header { background-color: #4CAF50; color: white; padding: 15px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: right; }
        th { background-color: #f2f2f2; }
        .action-btn { padding: 5px 10px; background: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .action-btn:hover { background: #45a049; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>لوحة التحكم</h2>
        <a href="dashboard.php">الرئيسية</a>
        <?php if ($_SESSION['user_role'] == 'instructor'): ?>
            <a href="create_course.php">إنشاء دورة جديدة</a>
            <a href="manage_courses.php">إدارة الدورات</a>
        <?php endif; ?>
        <?php if ($_SESSION['user_role'] == 'admin'): ?>
            <a href="manage_users.php">إدارة المستخدمين</a>
            <a href="reports.php">التقارير</a>
        <?php endif; ?>
        <a href="settings.php">الإعدادات</a>
        <a href="logout.php">تسجيل الخروج</a>
    </div>
    
    <div class="main-content">
        <div class="header">
            <h1>مرحباً <?php echo $_SESSION['user_name']; ?></h1>
        </div>
        
        <h2>الدورات الحالية</h2>
        <table>
            <thead>
                <tr>
                    <th>اسم الدورة</th>
                    <th>المدرب</th>
                    <th>البريد الإلكتروني</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php while($course = $courses->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $course['title']; ?></td>
                        <td>
                            <?php 
                            if (isset($course['instructor_name'])) {
                                echo $course['instructor_name'];
                            } else {
                                $instructor_stmt = $conn->prepare("SELECT name FROM users WHERE id = ?");
                                $instructor_stmt->bind_param("i", $course['instructor_id']);
                                $instructor_stmt->execute();
                                $instructor = $instructor_stmt->get_result()->fetch_assoc();
                                echo $instructor['name'];
                            }
                            ?>
                        </td>
                        <td>
                            <?php 
                            $email_stmt = $conn->prepare("SELECT email FROM users WHERE id = ?");
                            $email_stmt->bind_param("i", $course['instructor_id']);
                            $email_stmt->execute();
                            $email = $email_stmt->get_result()->fetch_assoc();
                            echo $email['email'];
                            ?>
                        </td>
                        <td>
                            <a href="course.php?id=<?php echo $course['id']; ?>" class="action-btn">عرض</a>
                            <?php if ($_SESSION['user_role'] == 'instructor' || $_SESSION['user_role'] == 'admin'): ?>
                                <a href="edit_course.php?id=<?php echo $course['id']; ?>" class="action-btn">تعديل</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>