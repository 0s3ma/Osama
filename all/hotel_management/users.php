<?php
/**
 * صفحة إدارة المستخدمين (User Management)
 * مخصصة للمدير فقط لإضافة وحذف الموظفين وتحديد صلاحياتهم
 */

// استدعاء ملف الدوال الأساسية
require_once 'includes/functions.php'; 

// التحقق من تسجيل الدخول
checkLogin(); 

// التحقق من أن المستخدم الحالي يمتلك صلاحية مدير (Admin)
if (!isAdmin()) {
    // إذا لم يكن مديراً، يتم إيقاف التنفيذ وعرض رسالة منع
    die("غير مصرح لك بالدخول لهذه الصفحة، هذه الصفحة للمدراء فقط."); 
}

// قراءة قائمة المستخدمين الحالية من ملف JSON
$users = readData('users.json'); 

// متغير لتخزين رسائل النجاح عند تنفيذ العمليات
$message = ""; 

/**
 * معالجة طلب إضافة مستخدم جديد
 * يتم التحقق من إرسال النموذج عبر طريقة POST ووجود حقل add_user
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    
    // تجهيز مصفوفة البيانات للمستخدم الجديد
    $new_user = [
        "id" => time(), // توليد معرف فريد باستخدام الطابع الزمني الحالي
        "username" => $_POST['username'], // استقبال اسم المستخدم من النموذج
        "password" => $_POST['password'], // استقبال كلمة المرور من النموذج
        "role" => $_POST['role'], // استقبال الصلاحية (admin أو staff)
        "full_name" => $_POST['full_name'] // استقبال الاسم الكامل للموظف
    ];
    
    // إضافة المستخدم الجديد إلى مصفوفة المستخدمين الحالية
    $users[] = $new_user; 
    
    // حفظ المصفوفة المحدثة في ملف JSON
    if (saveData('users.json', $users)) {
        $message = "تم إضافة المستخدم بنجاح إلى النظام."; 
    }
}

/**
 * معالجة طلب حذف مستخدم
 * يتم التحقق من وجود المعرف 'delete' في رابط الصفحة (URL) عبر طريقة GET
 */
if (isset($_GET['delete'])) {
    
    // استقبال المعرف المراد حذفه
    $id_to_delete = $_GET['delete']; 
    
    // تصفية مصفوفة المستخدمين لاستبعاد المستخدم الذي يحمل هذا المعرف
    $users = array_filter($users, function($u) use ($id_to_delete) {
        // الشرط: إبقاء المستخدمين الذين لا يساوي معرفهم المعرف المراد حذفه
        return $u['id'] != $id_to_delete; 
    });
    
    // إعادة حفظ البيانات بعد الحذف (مع استخدام array_values لإعادة ترتيب الفهارس)
    saveData('users.json', array_values($users)); 
    
    // إعادة توجيه المستخدم لنفس الصفحة لتحديث القائمة ومنع تكرار العملية عند تحديث المتصفح
    header("Location: users.php"); 
    exit(); 
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة المستخدمين - نظام إدارة الفندق</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- القائمة الجانبية -->
    <div class="sidebar">
        <div class="logo">فندقنا الفاخر</div>
        <nav>
            <ul>
                <li><a href="index.php">الرئيسية</a></li>
                <li><a href="rooms.php">إدارة الغرف</a></li>
                <li><a href="bookings.php">الحجوزات</a></li>
                <li><a href="users.php" class="active">إدارة المستخدمين</a></li>
                <li><a href="logout.php">تسجيل الخروج</a></li>
            </ul>
        </nav>
    </div>

    <div class="main-content">
        <h1>إدارة المستخدمين والصلاحيات</h1>
        
        <!-- عرض رسالة النجاح إذا تمت عملية الإضافة -->
        <?php if ($message): ?>
            <div class="success-msg"><?php echo $message; ?></div>
        <?php endif; ?>

        <!-- نموذج إضافة مستخدم جديد -->
        <div class="form-container">
            <h3>إضافة مستخدم (موظف) جديد</h3>
            <form method="POST">
                <!-- حقل مخفي للتعرف على نوع الطلب عند الإرسال -->
                <input type="hidden" name="add_user" value="1">
                <div class="form-row">
                    <!-- حقول إدخال بيانات المستخدم الجديد -->
                    <input type="text" name="full_name" placeholder="الاسم الكامل للموظف" required>
                    <input type="text" name="username" placeholder="اسم المستخدم للدخول" required>
                    <input type="password" name="password" placeholder="كلمة المرور" required>
                    
                    <!-- قائمة اختيار الصلاحية -->
                    <select name="role">
                        <option value="staff">موظف استقبال</option>
                        <option value="admin">مدير نظام</option>
                    </select>
                    
                    <!-- زر الإضافة -->
                    <button type="submit" class="btn-add">إضافة المستخدم</button>
                </div>
            </form>
        </div>

        <!-- جدول عرض المستخدمين الحاليين -->
        <table class="data-table">
            <thead>
                <tr>
                    <th>الاسم الكامل</th>
                    <th>اسم المستخدم</th>
                    <th>الصلاحية</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <!-- حلقة تكرار لعرض كل مستخدم في صف من الجدول -->
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $user['full_name']; ?></td>
                        <td><?php echo $user['username']; ?></td>
                        <td>
                            <!-- تحويل قيمة الصلاحية من الإنجليزية للعربية للعرض -->
                            <?php echo $user['role'] == 'admin' ? 'مدير' : 'موظف استقبال'; ?>
                        </td>
                        <td>
                            <!-- منع حذف حساب المدير الرئيسي (admin) لضمان عدم قفل النظام -->
                            <?php if ($user['username'] !== 'admin'): ?>
                                <a href="?delete=<?php echo $user['id']; ?>" 
                                   class="btn-delete" 
                                   onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟')">حذف</a>
                            <?php else: ?>
                                <span style="color: #ccc;">لا يمكن الحذف</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
