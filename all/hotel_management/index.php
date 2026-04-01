<?php
/**
 * الصفحة الرئيسية (Dashboard)
 * تعرض إحصائيات عامة وحالة الغرف الحالية
 */

// استدعاء ملف الدوال الأساسية
require_once 'includes/functions.php'; 

// التحقق من أن المستخدم مسجل دخول، وإلا سيتم تحويله لصفحة الدخول
checkLogin(); 

// قراءة البيانات من ملفات JSON لعرضها في لوحة التحكم
$rooms = readData('rooms.json'); // جلب بيانات الغرف
$bookings = readData('bookings.json'); // جلب بيانات الحجوزات
$users = readData('users.json'); // جلب بيانات المستخدمين

// حساب الإحصائيات لعرضها في البطاقات العلوية
$total_rooms = count($rooms); // إجمالي عدد الغرف المضافة

// تصفية الغرف للحصول على المتاحة فقط وحساب عددها
$available_rooms = count(array_filter($rooms, function($r) { 
    return $r['status'] === 'available'; // شرط أن تكون الحالة 'available'
})); 

// حساب عدد الحجوزات النشطة حالياً
$active_bookings = count($bookings); 
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم - نظام إدارة الفندق</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- القائمة الجانبية للتنقل -->
    <div class="sidebar">
        <div class="logo">فندقنا الفاخر</div>
        <nav>
            <ul>
                <!-- روابط التنقل بين صفحات النظام -->
                <li><a href="index.php" class="active">الرئيسية</a></li>
                <li><a href="rooms.php">إدارة الغرف</a></li>
                <li><a href="bookings.php">الحجوزات</a></li>
                
                <!-- إظهار رابط إدارة المستخدمين فقط إذا كان المستخدم مديراً -->
                <?php if (isAdmin()): ?>
                    <li><a href="users.php">إدارة المستخدمين</a></li>
                <?php endif; ?>
                
                <li><a href="logout.php">تسجيل الخروج</a></li>
            </ul>
        </nav>
    </div>

    <!-- المحتوى الرئيسي للصفحة -->
    <div class="main-content">
        <header>
            <div class="user-info">
                <!-- عرض اسم المستخدم ودوره الوظيفي من الجلسة -->
                مرحباً، <?php echo $_SESSION['full_name']; ?> 
                (<?php echo $_SESSION['role'] == 'admin' ? 'مدير' : 'موظف استقبال'; ?>)
            </div>
        </header>

        <!-- قسم عرض الإحصائيات السريعة -->
        <div class="dashboard-stats">
            <div class="stat-card">
                <h3>إجمالي الغرف</h3>
                <p><?php echo $total_rooms; ?></p>
            </div>
            <div class="stat-card">
                <h3>الغرف المتاحة</h3>
                <p><?php echo $available_rooms; ?></p>
            </div>
            <div class="stat-card">
                <h3>الحجوزات الحالية</h3>
                <p><?php echo $active_bookings; ?></p>
            </div>
        </div>

        <!-- قسم عرض حالة الغرف بشكل مرئي (Grid) -->
        <div class="room-status-grid">
            <h2>حالة الغرف الحالية</h2>
            <div class="rooms-container">
                <?php foreach ($rooms as $room): ?>
                    <!-- تغيير لون الغرفة بناءً على حالتها (متاحة أو محجوزة) عبر CSS -->
                    <div class="room-box <?php echo $room['status']; ?>">
                        <h4>غرفة <?php echo $room['id']; ?></h4>
                        <p><?php echo $room['type']; ?></p>
                        <!-- عرض نص الحالة باللغة العربية -->
                        <span class="status-badge">
                            <?php echo $room['status'] == 'available' ? 'متاحة' : 'محجوزة'; ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</body>
</html>
