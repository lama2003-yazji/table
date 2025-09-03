<?php
session_start();

if (!isset($_GET['stdNo'])) {
    die("رقم الطالب غير موجود");
}

$stdNo = $_GET['stdNo'];
$students = json_decode(file_get_contents("students.json"), true);

// نبحث عن الطالب
$found = false;
foreach ($students as $index => $student) {
    if ($student['stdNo'] == $stdNo) {
        $found = true;
        $studentIndex = $index;
        break;
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $students[$studentIndex]['stdName'] = $_POST['stdName'];
    $students[$studentIndex]['stdEmail'] = $_POST['stdEmail'];
    $students[$studentIndex]['stdGAP'] = $_POST['stdGAP'];

    file_put_contents("students.json", json_encode($students, JSON_PRETTY_PRINT));
    header("Location: table.php");
    exit;
}

if (!$found) {
    die("الطالب غير موجود");
}

$student = $students[$studentIndex];
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تعديل طالب</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
    <div class="container">
        <h2 class="mb-4"> تعديل بيانات الطالب</h2>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">الاسم</label>
                <input type="text" name="stdName" class="form-control" value="<?= htmlspecialchars($student['stdName']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">البريد الإلكتروني</label>
                <input type="email" name="stdEmail" class="form-control" value="<?= htmlspecialchars($student['stdEmail']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">المعدل (GPA)</label>
                <input type="number" step="0.1" name="stdGAP" class="form-control" value="<?= htmlspecialchars($student['stdGAP']) ?>" required>
            </div>
            <button type="submit" class="btn btn-success">💾 حفظ التعديلات</button>
            <a href="table.php" class="btn btn-secondary">🔙 إلغاء</a>
        </form>
    </div>
</body>
</html>


