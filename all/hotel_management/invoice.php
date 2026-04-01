<?php
/**
 * صفحة فاتورة النزيل (Guest Invoice)
 * تقوم بتوليد فاتورة مفصلة لنزيل معين بناءً على معرف الحجز
 * مصممة لتكون قابلة للطباعة بشكل احترافي
 */

// استدعاء ملف الدوال الأساسية
require_once 'includes/functions.php'; 

// التحقق من تسجيل الدخول لحماية بيانات النزلاء
checkLogin(); 

/**
 * التحقق من وجود معرف الحجز (ID) في الرابط
 * إذا لم يوجد، يتم إيقاف الصفحة
 */
if (!isset($_GET['id'])) {
    die("خطأ: معرف الحجز غير محدد."); 
}

// تخزين معرف الحجز من الرابط
$booking_id = $_GET['id']; 

// قراءة البيانات اللازمة من ملفات JSON
$bookings = readData('bookings.json'); // قائمة الحجوزات
$rooms = readData('rooms.json'); // قائمة الغرف

/**
 * البحث عن بيانات الحجز المطلوب داخل مصفوفة الحجوزات
 */
$booking = null; 
foreach ($bookings as $b) {
    if ($b['id'] == $booking_id) {
        $booking = $b; // تم العثور على الحجز
        break;
    }
}

// إذا لم يتم العثور على الحجز في الملف، يتم إيقاف الصفحة
if (!$booking) {
    die("خطأ: لم يتم العثور على بيانات لهذا الحجز."); 
}

/**
 * البحث عن تفاصيل الغرفة المرتبطة بهذا الحجز (لمعرفة النوع والسعر)
 */
$room_info = null; 
foreach ($rooms as $r) {
    if ($r['id'] == $booking['room_id']) {
        $room_info = $r; // تم العثور على بيانات الغرفة
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>فاتورة نزيل - <?php echo $booking['guest_name']; ?></title>
    <style>
        /* تنسيقات خاصة بالفاتورة لتظهر بشكل رسمي عند الطباعة */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f4f4; padding: 20px; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0, 0, 0, 0.15); background: #fff; }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #333; padding-bottom: 20px; margin-bottom: 20px; }
        .header h1 { margin: 0; color: #2c3e50; }
        .info-section { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .info-box h3 { border-bottom: 1px solid #ddd; padding-bottom: 5px; margin-bottom: 10px; color: #34495e; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table th, table td { padding: 12px; border: 1px solid #ddd; text-align: right; }
        table th { background: #f8f9fa; color: #2c3e50; }
        .total { text-align: left; font-size: 1.4em; font-weight: bold; margin-top: 20px; color: #27ae60; border-top: 2px solid #eee; padding-top: 10px; }
        .footer { text-align: center; margin-top: 50px; color: #777; font-size: 0.9em; border-top: 1px dashed #ccc; padding-top: 20px; }
        .print-btn { background: #27ae60; color: white; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; margin-bottom: 20px; font-size: 16px; font-weight: bold; }
        
        /* إخفاء زر الطباعة عند البدء بعملية الطباعة الفعلية */
        @media print {
            .print-btn { display: none; }
            body { background: white; padding: 0; }
            .invoice-box { box-shadow: none; border: none; width: 100%; max-width: 100%; }
        }
    </style>
</head>
<body>
    <!-- زر لتشغيل أمر الطباعة في المتصفح -->
    <div style="text-align: center;">
        <button onclick="window.print()" class="print-btn">إصدار وطباعة الفاتورة</button>
    </div>

    <!-- حاوية الفاتورة الرئيسية -->
    <div class="invoice-box">
        <!-- ترويسة الفاتورة -->
        <div class="header">
            <div>
                <h1>فندقنا الفاخر</h1>
                <p>العنوان: شارع السياحة، المدينة الرقمية</p>
                <p>الهاتف: 0123456789</p>
                <p>البريد: info@luxuryhotel.com</p>
            </div>
            <div style="text-align: left;">
                <h2>فاتورة ضريبة</h2>
                <p><strong>رقم الفاتورة:</strong> #INV-<?php echo $booking['id']; ?></p>
                <p><strong>تاريخ الإصدار:</strong> <?php echo date('Y-m-d H:i'); ?></p>
            </div>
        </div>

        <!-- معلومات النزيل والإقامة -->
        <div class="info-section">
            <div class="info-box" style="width: 48%;">
                <h3>بيانات النزيل</h3>
                <p><strong>الاسم الكامل:</strong> <?php echo $booking['guest_name']; ?></p>
                <p><strong>رقم الهوية/البطاقة:</strong> <?php echo $booking['id_card']; ?></p>
            </div>
            <div class="info-box" style="width: 48%;">
                <h3>تفاصيل الإقامة</h3>
                <p><strong>رقم الغرفة:</strong> <?php echo $booking['room_id']; ?></p>
                <p><strong>نوع الغرفة:</strong> <?php echo $room_info['type']; ?></p>
                <p><strong>تاريخ تسجيل الدخول:</strong> <?php echo $booking['check_in']; ?></p>
            </div>
        </div>

        <!-- جدول تفاصيل الرسوم -->
        <table>
            <thead>
                <tr>
                    <th>الوصف والخدمة</th>
                    <th>سعر الليلة</th>
                    <th>عدد الليالي</th>
                    <th>الإجمالي الفرعي</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>إقامة فندقية - غرفة رقم (<?php echo $booking['room_id']; ?>)</td>
                    <td><?php echo $room_info['price']; ?>$</td>
                    <td><?php echo $booking['days']; ?></td>
                    <td><?php echo $booking['total_price']; ?>$</td>
                </tr>
            </tbody>
        </table>

        <!-- المبلغ الإجمالي النهائي -->
        <div class="total">
            الإجمالي المطلوب دفعه: <?php echo $booking['total_price']; ?> دولار أمريكي
        </div>

        <!-- تذييل الفاتورة -->
        <div class="footer">
            <p>شكراً لثقتكم واختياركم فندقنا الفاخر لإقامتكم.</p>
            <p>هذه الفاتورة صدرت إلكترونياً ولا تحتاج لختم رسمي.</p>
        </div>
    </div>
</body>
</html>
