<?php
/**
 * صفحة إدارة الغرف (Room Management)
 * تتيح عرض جميع الغرف وحالاتها، وتسمح للمدير فقط بإضافة غرف جديدة للنظام
 */

// استدعاء ملف الدوال الأساسية للتعامل مع البيانات والتحقق من الصلاحيات
require_once 'includes/functions.php'; 

// التحقق من أن المستخدم مسجل دخول بالفعل
checkLogin(); 

// قراءة قائمة الغرف الحالية من ملف JSON
$rooms = readData('rooms.json'); 

// متغير لتخزين رسائل النجاح أو التنبيه للمستخدم
$message = ""; 

/**
 * معالجة طلب إضافة غرفة جديدة
 * يتم التحقق من:
 * 1. إرسال النموذج عبر طريقة POST
 * 2. وجود حقل add_room في الطلب
 * 3. أن المستخدم الحالي يمتلك صلاحية مدير (Admin)
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_room']) && isAdmin()) {
    
    // تجهيز مصفوفة بيانات الغرفة الجديدة
    $new_room = [
        "id" => $_POST['room_number'], // رقم الغرفة (يتم إدخاله يدوياً)
        "type" => $_POST['type'], // نوع الغرفة (فردية، زوجية، جناح)
        "price" => $_POST['price'], // سعر الليلة الواحدة
        "status" => "available" // الحالة الافتراضية عند الإضافة هي "متاحة"
    ];
    
    // إضافة الغرفة الجديدة إلى مصفوفة الغرف الحالية
    $rooms[] = $new_room; 
    
    // حفظ المصفوفة المحدثة في ملف JSON
    if (saveData('rooms.json', $rooms)) {
        $message = "تم إضافة الغرفة رقم " . $_POST['room_number'] . " بنجاح."; 
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة الغرف - نظام إدارة الفندق</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- القائمة الجانبية للتنقل -->
    <div class="sidebar">
        <div class="logo">فندقنا الفاخر</div>
        <nav>
            <ul>
                <li><a href="index.php">الرئيسية</a></li>
                <li><a href="rooms.php" class="active">إدارة الغرف</a></li>
                <li><a href="bookings.php">الحجوزات</a></li>
                <!-- إظهار رابط إدارة المستخدمين للمدير فقط -->
                <?php if (isAdmin()): ?>
                    <li><a href="users.php">إدارة المستخدمين</a></li>
                <?php endif; ?>
                <li><a href="logout.php">تسجيل الخروج</a></li>
            </ul>
        </nav>
    </div>

    <!-- المحتوى الرئيسي -->
    <div class="main-content">
        <h1>إدارة غرف الفندق</h1>

        <!-- عرض رسالة النجاح إذا تمت عملية الإضافة -->
        <?php if ($message): ?>
            <div class="success-msg"><?php echo $message; ?></div>
        <?php endif; ?>

        <!-- قسم إضافة غرفة جديدة - يظهر للمدير فقط -->
        <?php if (isAdmin()): ?>
        <div class="form-container">
            <h3>إضافة غرفة جديدة للنظام</h3>
            <form method="POST">
                <!-- حقل مخفي للتعرف على نوع الطلب -->
                <input type="hidden" name="add_room" value="1">
                <div class="form-row">
                    <!-- حقل إدخال رقم الغرفة -->
                    <input type="number" name="room_number" placeholder="رقم الغرفة" required>
                    
                    <!-- قائمة اختيار نوع الغرفة -->
                    <select name="type">
                        <option value="Single">غرفة فردية</option>
                        <option value="Double">غرفة زوجية</option>
                        <option value="Suite">جناح ملكي</option>
                    </select>
                    
                    <!-- حقل إدخال السعر -->
                    <input type="number" name="price" placeholder="السعر لليلة ($)" required>
                    
                    <!-- زر الإرسال -->
                    <button type="submit" class="btn-add">إضافة الغرفة</button>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <!-- جدول عرض الغرف الحالية وحالاتها -->
        <table class="data-table">
            <thead>
                <tr>
                    <th>رقم الغرفة</th>
                    <th>نوع الغرفة</th>
                    <th>السعر لليلة</th>
                    <th>الحالة الحالية</th>
                </tr>
            </thead>
            <tbody>
                <!-- حلقة تكرار للمرور على كل غرفة وعرض بياناتها -->
                <?php foreach ($rooms as $room): ?>
                    <tr>
                        <td><strong><?php echo $room['id']; ?></strong></td>
                        <td>
                            <!-- تحويل نوع الغرفة للعربية للعرض -->
                            <?php 
                                switch($room['type']) {
                                    case 'Single': echo 'فردية'; break;
                                    case 'Double': echo 'زوجية'; break;
                                    case 'Suite': echo 'جناح'; break;
                                    default: echo $room['type'];
                                }
                            ?>
                        </td>
                        <td><?php echo $room['price']; ?>$</td>
                        <td>
                            <!-- عرض شارة ملونة بناءً على حالة الغرفة -->
                            <span class="status-badge <?php echo $room['status']; ?>">
                                <?php echo $room['status'] == 'available' ? 'متاحة الآن' : 'محجوزة حالياً'; ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
