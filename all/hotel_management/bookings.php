<?php
/**
 * صفحة إدارة الحجوزات (Booking Management)
 * تتيح لموظفي الاستقبال والمدراء تسجيل حجوزات جديدة، عرض الحجوزات الحالية، وإنهاء الإقامة
 */

// استدعاء ملف الدوال الأساسية للتعامل مع البيانات والجلسات
require_once 'includes/functions.php'; 

// التحقق من أن المستخدم مسجل دخول
checkLogin(); 

// قراءة البيانات الحالية من ملفات JSON
$rooms = readData('rooms.json'); // جلب قائمة الغرف
$bookings = readData('bookings.json'); // جلب قائمة الحجوزات الحالية
$message = ""; // متغير لعرض رسائل التنبيه للمستخدم

/**
 * معالجة طلب إضافة حجز جديد (Check-in)
 * يتم تنفيذ هذا الكود عند إرسال نموذج الحجز عبر POST
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_booking'])) {
    
    // استقبال رقم الغرفة المختارة من النموذج
    $room_id = $_POST['room_id']; 
    
    // تجهيز مصفوفة بيانات الحجز الجديد
    $new_booking = [
        "id" => time(), // توليد معرف فريد للحجز باستخدام الوقت الحالي
        "guest_name" => $_POST['guest_name'], // اسم النزيل
        "id_card" => $_POST['id_card'], // رقم البطاقة الشخصية (مطلب أساسي)
        "room_id" => $room_id, // رقم الغرفة المحجوزة
        "check_in" => $_POST['check_in'], // تاريخ الدخول
        "days" => $_POST['days'], // عدد أيام الإقامة المتوقعة
        "total_price" => 0 // سيتم حسابه في الخطوة التالية
    ];

    /**
     * تحديث حالة الغرفة في مصفوفة الغرف وحساب السعر الإجمالي
     * نستخدم علامة & قبل المتغير $room لتعديل القيمة الأصلية داخل المصفوفة
     */
    foreach ($rooms as &$room) {
        // البحث عن الغرفة التي اختارها المستخدم
        if ($room['id'] == $room_id) {
            // تغيير حالة الغرفة من 'available' إلى 'booked'
            $room['status'] = 'booked'; 
            
            // حساب السعر الإجمالي: (سعر الغرفة لليلة واحدة × عدد الأيام)
            $new_booking['total_price'] = $room['price'] * $_POST['days']; 
            break; // الخروج من الحلقة بعد العثور على الغرفة المطلوبة
        }
    }

    // إضافة الحجز الجديد إلى مصفوفة الحجوزات
    $bookings[] = $new_booking; 
    
    // حفظ البيانات المحدثة في ملفات JSON
    saveData('bookings.json', $bookings); // حفظ الحجوزات
    saveData('rooms.json', $rooms); // حفظ حالة الغرف الجديدة
    
    $message = "تم تسجيل الحجز بنجاح وتحديث حالة الغرفة."; 
}

/**
 * معالجة طلب إنهاء الحجز (Check-out / مغادرة)
 * يتم تنفيذ هذا الكود عند الضغط على رابط "مغادرة" الذي يرسل معرف الحجز عبر GET
 */
if (isset($_GET['checkout'])) {
    
    // استقبال معرف الحجز المراد إنهاؤه
    $booking_id = $_GET['checkout']; 
    $room_id_to_free = 0; // متغير لتخزين رقم الغرفة التي ستصبح متاحة

    // البحث عن الحجز في المصفوفة لحذفه ومعرفة رقم غرفته
    foreach ($bookings as $key => $booking) {
        if ($booking['id'] == $booking_id) {
            $room_id_to_free = $booking['room_id']; // حفظ رقم الغرفة
            unset($bookings[$key]); // حذف الحجز من المصفوفة
            break;
        }
    }

    // تحديث حالة الغرفة لتصبح متاحة (available) مرة أخرى
    foreach ($rooms as &$room) {
        if ($room['id'] == $room_id_to_free) {
            $room['status'] = 'available'; 
            break;
        }
    }

    // حفظ التغييرات في ملفات JSON
    saveData('bookings.json', array_values($bookings)); // حفظ الحجوزات بعد الحذف
    saveData('rooms.json', $rooms); // حفظ حالة الغرف بعد التحديث
    
    // إعادة توجيه المستخدم لتحديث الصفحة
    header("Location: bookings.php"); 
    exit(); 
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة الحجوزات - نظام إدارة الفندق</title>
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
                <li><a href="bookings.php" class="active">الحجوزات</a></li>
                <?php if (isAdmin()): ?>
                    <li><a href="users.php">إدارة المستخدمين</a></li>
                <?php endif; ?>
                <li><a href="logout.php">تسجيل الخروج</a></li>
            </ul>
        </nav>
    </div>

    <div class="main-content">
        <h1>إدارة عمليات الحجز</h1>

        <!-- عرض رسائل التنبيه -->
        <?php if ($message): ?>
            <div class="success-msg"><?php echo $message; ?></div>
        <?php endif; ?>

        <!-- نموذج إضافة حجز جديد -->
        <div class="form-container">
            <h3>تسجيل حجز جديد (Check-in)</h3>
            <form method="POST">
                <input type="hidden" name="add_booking" value="1">
                <div class="form-grid">
                    <div class="form-group">
                        <label>اسم النزيل الكامل:</label>
                        <input type="text" name="guest_name" required placeholder="أدخل اسم النزيل">
                    </div>
                    <div class="form-group">
                        <label>رقم البطاقة الشخصية / جواز السفر:</label>
                        <input type="text" name="id_card" required placeholder="رقم الهوية">
                    </div>
                    <div class="form-group">
                        <label>اختيار الغرفة المتاحة:</label>
                        <select name="room_id" required>
                            <option value="">-- اختر غرفة --</option>
                            <?php foreach ($rooms as $room): ?>
                                <!-- إظهار الغرف المتاحة فقط في قائمة الاختيار -->
                                <?php if ($room['status'] == 'available'): ?>
                                    <option value="<?php echo $room['id']; ?>">
                                        غرفة <?php echo $room['id']; ?> (<?php echo $room['type']; ?> - <?php echo $room['price']; ?>$ لليلة)
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>تاريخ الدخول:</label>
                        <input type="date" name="check_in" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>عدد أيام الإقامة:</label>
                        <input type="number" name="days" min="1" value="1" required>
                    </div>
                    <div class="form-group" style="display: flex; align-items: flex-end;">
                        <button type="submit" class="btn-add">تأكيد الحجز</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- جدول عرض الحجوزات النشطة -->
        <h2>قائمة النزلاء الحاليين</h2>
        <table class="data-table">
            <thead>
                <tr>
                    <th>النزيل</th>
                    <th>رقم الهوية</th>
                    <th>رقم الغرفة</th>
                    <th>تاريخ الدخول</th>
                    <th>المدة (أيام)</th>
                    <th>الإجمالي</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($bookings)): ?>
                    <tr><td colspan="7" style="text-align: center;">لا توجد حجوزات نشطة حالياً.</td></tr>
                <?php else: ?>
                    <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td><?php echo $booking['guest_name']; ?></td>
                            <td><?php echo $booking['id_card']; ?></td>
                            <td><?php echo $booking['room_id']; ?></td>
                            <td><?php echo $booking['check_in']; ?></td>
                            <td><?php echo $booking['days']; ?></td>
                            <td><strong><?php echo $booking['total_price']; ?>$</strong></td>
                            <td>
                                <!-- رابط لفتح صفحة الفاتورة في نافذة جديدة للطباعة -->
                                <a href="invoice.php?id=<?php echo $booking['id']; ?>" class="btn-print" target="_blank">طباعة الفاتورة</a>
                                <!-- رابط لإنهاء الحجز وتفريغ الغرفة -->
                                <a href="?checkout=<?php echo $booking['id']; ?>" class="btn-delete" onclick="return confirm('هل تريد تسجيل مغادرة النزيل وتفريغ الغرفة؟')">مغادرة</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
