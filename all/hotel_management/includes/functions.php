<?php
/**
 * ملف الدوال الأساسية للمشروع (Core Functions)
 * هذا الملف يحتوي على المنطق البرمجي للتعامل مع البيانات والتحقق من الصلاحيات
 */

/**
 * دالة لقراءة البيانات من ملف JSON وتحويلها إلى مصفوفة PHP
 * 
 * @param string $filename اسم الملف المراد قراءته (مثال: 'users.json')
 * @return array مصفوفة تحتوي على البيانات المستخرجة من الملف
 */
function readData($filename) {
    // تحديد المسار الكامل للملف بناءً على المجلد الحالي
    $path = __DIR__ . "/../data/" . $filename; 
    
    // التحقق مما إذا كان الملف موجوداً فعلياً في المسار المحدد
    if (!file_exists($path)) {
        // إذا لم يوجد الملف، يتم إرجاع مصفوفة فارغة لتجنب الأخطاء
        return []; 
    }
    
    // قراءة محتوى الملف بالكامل كنص (String)
    $jsonContent = file_get_contents($path); 
    
    // تحويل النص من تنسيق JSON إلى مصفوفة PHP ترابطية (Associative Array)
    $data = json_decode($jsonContent, true); 
    
    // إرجاع البيانات، وفي حال كان الملف فارغاً يتم إرجاع مصفوفة فارغة
    return $data ?: []; 
}

/**
 * دالة لحفظ المصفوفة في ملف JSON بتنسيق منظم
 * 
 * @param string $filename اسم الملف المراد الحفظ فيه
 * @param array $data المصفوفة التي تحتوي على البيانات الجديدة
 * @return bool تعيد true في حال نجاح الحفظ و false في حال الفشل
 */
function saveData($filename, $data) {
    // تحديد المسار الكامل للملف الذي سيتم الحفظ فيه
    $path = __DIR__ . "/../data/" . $filename; 
    
    // تحويل مصفوفة PHP إلى نص بتنسيق JSON
    // JSON_PRETTY_PRINT: لجعل الملف مقروءاً ومنظماً
    // JSON_UNESCAPED_UNICODE: لدعم اللغة العربية بشكل صحيح داخل الملف
    $jsonContent = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); 
    
    // كتابة النص الناتج داخل الملف في المسار المحدد
    $result = file_put_contents($path, $jsonContent); 
    
    // إرجاع نتيجة العملية (نجاح أو فشل)
    return $result !== false; 
}

/**
 * دالة للتحقق من أن المستخدم قد قام بتسجيل الدخول بالفعل
 * تستخدم لحماية الصفحات من الدخول غير المصرح به
 */
function checkLogin() {
    // بدء الجلسة (Session) إذا لم تكن قد بدأت بالفعل
    if (session_status() == PHP_SESSION_NONE) {
        session_start(); 
    }
    
    // التحقق من وجود معرف المستخدم في الجلسة
    if (!isset($_SESSION['user_id'])) {
        // إذا لم يكن مسجلاً، يتم توجيهه فوراً إلى صفحة تسجيل الدخول
        header("Location: login.php"); 
        // إيقاف تنفيذ أي كود إضافي بعد التوجيه
        exit(); 
    }
}

/**
 * دالة للتحقق مما إذا كان المستخدم الحالي يمتلك صلاحيات "مدير"
 * 
 * @return bool تعيد true إذا كان مديراً و false إذا كان موظفاً
 */
function isAdmin() {
    // التحقق من قيمة الدور (role) المخزنة في الجلسة
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        return true; // المستخدم مدير
    }
    return false; // المستخدم ليس مديراً
}
?>
