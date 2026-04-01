<?php
/**
 * صفحة تسجيل الدخول (Login Page)
 * تتيح للمستخدمين الدخول للنظام بناءً على بياناتهم المخزنة في JSON
 */

// استدعاء ملف الدوال الأساسية للوصول لدوال قراءة البيانات
require_once 'includes/functions.php'; 

// بدء الجلسة لتخزين بيانات المستخدم بعد نجاح الدخول
session_start(); 

// متغير لتخزين رسائل الخطأ في حال فشل الدخول
$error = ""; 

// التحقق مما إذا كان المستخدم قد ضغط على زر الدخول (إرسال النموذج عبر POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // استقبال اسم المستخدم من النموذج، واستخدام نص فارغ كقيمة افتراضية
    $username = $_POST['username'] ?? ''; 
    
    // استقبال كلمة المرور من النموذج
    $password = $_POST['password'] ?? ''; 

    // قراءة قائمة المستخدمين من ملف JSON باستخدام الدالة التي عرفناها سابقاً
    $users = readData('users.json'); 
    
    // متغير للتحقق من العثور على المستخدم
    $found = false; 
    
    // المرور على كل مستخدم في المصفوفة للتحقق من بياناته
    foreach ($users as $user) {
        // مقارنة اسم المستخدم وكلمة المرور المدخلة مع المخزنة
        if ($user['username'] === $username && $user['password'] === $password) {
            
            // في حال التطابق، يتم تخزين بيانات المستخدم في الجلسة (Session)
            $_SESSION['user_id'] = $user['id']; // تخزين المعرف الفريد
            $_SESSION['username'] = $user['username']; // تخزين اسم المستخدم
            $_SESSION['role'] = $user['role']; // تخزين الصلاحية (admin أو staff)
            $_SESSION['full_name'] = $user['full_name']; // تخزين الاسم الكامل
            
            // توجيه المستخدم إلى الصفحة الرئيسية بعد نجاح العملية
            header("Location: index.php"); 
            // إنهاء السكريبت لضمان عدم تنفيذ أي كود آخر
            exit(); 
        }
    }
    
    // إذا انتهت الحلقة ولم يتم العثور على المستخدم، تظهر رسالة خطأ
    $error = "اسم المستخدم أو كلمة المرور غير صحيحة"; 
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول - نظام إدارة الفندق</title>
    <!-- ربط ملف التنسيق الخارجي -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <h1>نظام إدارة الفندق</h1>
            <h2>تسجيل الدخول</h2>
            
            <!-- عرض رسالة الخطأ إذا وجدت -->
            <?php if ($error): ?>
                <div class="error-msg"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <!-- نموذج تسجيل الدخول -->
            <form method="POST">
                <div class="form-group">
                    <label>اسم المستخدم:</label>
                    <!-- حقل إدخال اسم المستخدم -->
                    <input type="text" name="username" required>
                </div>
                <div class="form-group">
                    <label>كلمة المرور:</label>
                    <!-- حقل إدخال كلمة المرور -->
                    <input type="password" name="password" required>
                </div>
                <!-- زر إرسال النموذج -->
                <button type="submit" class="btn-login">دخول</button>
            </form>
        </div>
    </div>
</body>
</html>
