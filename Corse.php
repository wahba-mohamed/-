<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$course_id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT courses.*, users.name as instructor_name 
                       FROM courses 
                       JOIN users ON courses.instructor_id = users.id 
                       WHERE courses.id = ?");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$course = $stmt->get_result()->fetch_assoc();

// الحصول على التعليقات
$comments_stmt = $conn->prepare("SELECT comments.*, users.name as user_name 
                               FROM comments 
                               JOIN users ON comments.user_id = users.id 
                               WHERE course_id = ? 
                               ORDER BY created_at DESC");
$comments_stmt->bind_param("i", $course_id);
$comments_stmt->execute();
$comments = $comments_stmt->get_result();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $course['title']; ?></title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f5f5f5; margin: 0; }
        .header { background-color: #4CAF50; color: white; padding: 15px; display: flex; justify-content: space-between; }
        .container { max-width: 800px; margin: 20px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .course-info { margin-bottom: 20px; }
        .course-meta { display: flex; justify-content: space-between; margin: 15px 0; }
        .meta-item { background: #f0f0f0; padding: 8px 15px; border-radius: 4px; }
        .comments { margin-top: 30px; }
        .comment { border-bottom: 1px solid #eee; padding: 10px 0; }
        textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; }
        button { padding: 8px 15px; background-color: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #45a049; }
    </style>
</head>
<body>
    <div class="header">
        <span>نظام التعليم الإلكتروني</span>
        <span>لوحة التحكم | <a href="logout.php" style="color: white;">تسجيل الخروج</a></span>
    </div>
    
    <div class="container">
        <h1>التسجيل في الدورات</h1>
        
        <div class="course-info">
            <h2><?php echo $course['title']; ?></h2>
            <p>اسم المدرب: <?php echo $course['instructor_name']; ?></p>
            <p><?php echo $course['description']; ?></p>
            
            <div class="course-meta">
                <span class="meta-item">مدة الدورة: <?php echo $course['duration']; ?> أسابيع</span>
                <span class="meta-item">المستوى: <?php echo $course['level']; ?></span>
                <span class="meta-item">السعر: <?php echo $course['price'] == 0 ? 'مجاني' : $course['price'].' ر.س'; ?></span>
            </div>
            
            <button>التسجيل في الدورة</button>
        </div>
        
        <div class="comments">
            <h3>التعليقات</h3>
            
            <?php while($comment = $comments->fetch_assoc()): ?>
                <div class="comment">
                    <strong><?php echo $comment['user_name']; ?></strong>
                    <p><?php echo $comment['content']; ?></p>
                    <small><?php echo $comment['created_at']; ?></small>
                </div>
            <?php endwhile; ?>
            
            <h4>أضف تعليقات</h4>
            <form method="POST" action="add_comment.php">
                <input type="hidden" name="course_id" value="<?php echo $course_id; ?>">
                <textarea name="comment" placeholder="أضف تعليق..." required></textarea>
                <button type="submit" name="add_comment">إضافة تعليق</button>
            </form>
        </div>
    </div>
</body>
</html>