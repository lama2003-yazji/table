<?php
session_start();
$students=[];
if (file_exists("students.json")) {
    $json = file_get_contents("students.json");
    $students = json_decode($json,true);
}

if (isset($_SESSION['deleted_time']) && time() - $_SESSION['deleted_time'] > 5) {
    unset($_SESSION['deleted_student']);
    unset($_SESSION['deleted_time']);
}
//Githup: https://github.com/lama2003-yazji/table.git 
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Student Table </title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome للآيقونات -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
        <style>
            thead th {
                border-top: 1px solid #cf7373ff;
                border-bottom:2px solid black;
            }
            body {
                background: linear-gradient(135deg, #6872c7ff, #e99e9eff);
                font-family: "Tajawal", sans-serif;
            }
            .custom-table {
                border-radius: 20px;
                overflow: hidden;
                box-shadow: 0 8px 25px rgba(235, 208, 208, 0.1);
                font-size: 1.5rem;
            
            }
            
            }
            .custom-table thead {
                background: linear-gradient(90deg, #e5f2f3ff, #d2d6ddff);
                color: #f7f1f1ff;
                front-size: 1.2rem;
                leter-spacing: .2px;
            }
            .custom-table thead th {
                background: linear-gradient(90deg, #36d1dc, #5b86e5);
                color: #1c48a7ff;

            }
            .custom-table thead th i{
                color:yellow;
                margin-right: 5px;
            }
            .custom-table tbody tr:nth-child(odd) {
                background-color: #a19b9eff !important;
            }
            .custom-table tbody tr:nth-child(even) {
                background-color: #c7d2dbff !important;
            } 
            .custom-table tbody tr {
                --bs-table-bg: transparent !important;
            }
            .custom-table tbody tr:nth-child:hover {
                background-color: rgba(116, 235, 213, 0.5);
                color:#000;
                transform: scale(1.02);
                transition: all 0.3s ease;

            }
            .progress {
                height: 25px;
                border-radius: 10px;
                overflow: hidden;
           }
            .progress-bar {
                font-size: 1rem;
                font-weight: bold;
           }
           .table-title{
            font-weight: bold;
            font-size: 45x;
            
            text-align: center;
            font-family:"Arial"; sans-shrif;
            margin-bottom: 25px;
            background: linear-gradient(to right, #be8f93ff, #c2842dff, #6a11cb, #00c6ff);
            text-transform:uppercase;
            letter-spacing:5px;
            color: transparent;
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color:transparent;

           }
           table{
            border-collapse: collapse;
            width:60%;
            margin:auto;

           }
           td, th{
            font-weight:700;
           }
         

           
        </style>
    </head>
    <body class="d-flex justify-content-center align-items-center min-vh-100">
        <div class="container text-center">
            <?php if (isset($_SESSION['deleted_student'])): ?>
    <div class="alert alert-warning text-center" id="undo-alert">
        ✅ تم حذف الطالب: 
        <strong><?= htmlspecialchars($_SESSION['deleted_student']['stdName']) ?></strong><br>
        ⏳ معك فقط <span id="countdown">5</span> ثواني للتراجع

        <a href="undo_delete.php" class="btn btn-sm btn-outline-dark mx-3">🔄 تراجع الآن</a>
    </div>

    <script>
        let countdown = 5;
        const countdownSpan = document.getElementById("countdown");
        const alertBox = document.getElementById("undo-alert");

        const timer = setInterval(() => {
            countdown--;
            if (countdownSpan) countdownSpan.textContent = countdown;
            if (countdown <= 0) {
                clearInterval(timer);
                if (alertBox) alertBox.style.display = "none";
            }
        }, 1000);
    </script>
<?php endif;?>
            <h2 class="table-title">
                <i class="fa-solid "></i> Student Details
            </h2>
        <div class="container">
            <div class="table-responsive">
                <table class="table custom-table text-center align-middle">
                    <thead>'
                        <tr>
                            <th>#</th>
                            <th><i class="fa-solid fa-card"></i>Student No</th>
                            <th><i class="fa-solid fa-user"></i> Name</th>
                            <th><i class="fa-solid fa-envelope"></i> Email</th>
                            <th><i class="fa-solid fa-star"></i> GPA</th>
                            <th><i class="fa-solid fa-gear"></i> Control</th>
                        </tr>
                    </thead>
                    <tbody id="studentTable">
                    <?php foreach ($students as $index => $student): ?>
                        <tr id="student-<?= $student['stdNo'] ?>">
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($student['stdNo']) ?></td>
                            <td><?= htmlspecialchars($student['stdName']) ?></td>
                            <td><?= htmlspecialchars($student['stdEmail']) ?></td>
                            <td>
                                <div class="progress">
                                    <div class="progress-bar bg-success" style="width: <?= $student['stdGAP'] ?>%;">
                                        <?= $student['stdGAP'] ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="edit.php?stdNo=<?= urlencode($student['stdNo']) ?>" class="btn btn-warning btn-sm">
                                    <i class="fa-solid fa-pen-to-square"></i> تعديل
                                </a>
                                /
                                <button class="btn btn-danger btn-sm delete-btn" data-stdno="<?= $student['stdNo'] ?>">
                                    <i class="fa-solid fa-trash"></i> حذف
                                </button>


                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($students)): ?>
                        <tr><td colspan="6">لا يوجد طلاب</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <div id="deletedMessage" class="deleted-message">
                تم حذف الطالب! <button id="undoBtn" class="undo-btn">تراجع</button>
            </div>
        </div>
    </div>

    <script>
        let lastDeletedRow = null;
        let undoTimeout = null;

         document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function () {
                const stdNo = this.getAttribute('data-stdno');
                const row = document.getElementById('student-' + stdNo);

                // حذف الصف مؤقتاً
                lastDeletedRow = row.cloneNode(true); // حفظ نسخة
                row.remove();

                // عرض رسالة التراجع
                document.getElementById('deletedMessage').style.display = 'block';

                // بدء المهلة
                undoTimeout = setTimeout(() => {
                    lastDeletedRow = null;
                    document.getElementById('deletedMessage').style.display = 'none';
                }, 5000);
            });
        });
        document.getElementById('undoBtn').addEventListener('click', function () {
            if (lastDeletedRow) {
                document.getElementById('studentTable').appendChild(lastDeletedRow);
                lastDeletedRow = null;
                document.getElementById('deletedMessage').style.display = 'none';
                clearTimeout(undoTimeout);
            }
        });
    </script>
</body>
</html>

          






