<?php
session_start();

// تأكد أنو رقم الطالب موجود بالرابط
if (!isset($_GET['stdNo'])) {
    header("Location: table.php");
    exit;
}

$stdNo = $_GET['stdNo'];

// تحميل البيانات من الملف
$students = json_decode(file_get_contents("students.json"), true);

// البحث عن الطالب المراد حذفه
$indexToDelete = -1;
foreach ($students as $index => $student) {
    if ($student['stdNo'] == $stdNo) {
        $indexToDelete = $index;
        break;
    }
}

// إذا وجدنا الطالب، نحذفه
if ($indexToDelete !== -1) {
    // تخزين بيانات الطالب المحذوف في السيشن للتراجع
    $_SESSION['deleted_student'] = $students[$indexToDelete];
    $_SESSION['deleted_time'] = time();

    // نحذف الطالب من المصفوفة
    array_splice($students, $indexToDelete, 1);

    // نرجع نحدث ملف الطلاب
    file_put_contents("students.json", json_encode($students, JSON_PRETTY_PRINT));
}

// الرجوع للصفحة الرئيسية
header("Location: table.php");
exit;
?>