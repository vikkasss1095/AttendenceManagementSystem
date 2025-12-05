<?php
include './Database/Controler.php';
include 'role.php';

// Agar form se nahi aaya, attendance_form.php par redirect
if(!isset($_POST['load_attendance'])){
    header("Location: attendance_form.php");
    exit;
}

// Dummy student data
$students = [
    ['roll'=>'101','name'=>'Student 1'],
    ['roll'=>'102','name'=>'Student 2'],
    ['roll'=>'103','name'=>'Student 3'],
    ['roll'=>'104','name'=>'Student 4'],
    ['roll'=>'105','name'=>'Student 5'],
    ['roll'=>'106','name'=>'Student 6'],
    ['roll'=>'107','name'=>'Student 7'],
    ['roll'=>'108','name'=>'Student 8'],
    ['roll'=>'109','name'=>'Student 9'],
    ['roll'=>'110','name'=>'Student 10'],
];

// Form se values
$faculty = $_POST['faculty'];
$stream = $_POST['stream'];
$year = $_POST['year'];
$semester = $_POST['semester'];
$section = $_POST['section'];
$subject = $_POST['subject'];
$date = $_POST['date'];
$day = date('l', strtotime($date));

// Dummy attendance (random)
$attendance_demo = [];
foreach($students as $s){
    $attendance_demo[$s['roll']] = rand(0,1) ? "Present":"Absent";
}
?>

<div class="container">
<h2>Attendance Sheet: <?= htmlspecialchars($faculty) ?> | <?= $stream ?> Year <?= $year ?> Sem <?= $semester ?> Section <?= $section ?> | <?= $date ?> (<?= $day ?>)</h2>

<form method="post">
<table class="table" style="background:#ffffff; color:#111827; border-collapse:collapse;">
    <thead>
        <tr>
            <th>Roll No</th>
            <th>Name</th>
            <th>Subject</th>
            <th>Date</th>
            <th>Day</th>
            <th>Present</th>
            <th>Absent</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach($students as $s):
        $status = $attendance_demo[$s['roll']];
    ?>
        <tr style="background:#ffffff;">
            <td><?= $s['roll'] ?></td>
            <td><?= $s['name'] ?></td>
            <td><?= $subject ?></td>
            <td><?= $date ?></td>
            <td><?= $day ?></td>
            <td><input type="radio" name="status[<?= $s['roll'] ?>]" value="Present" <?= $status=="Present"?"checked":"" ?>></td>
            <td><input type="radio" name="status[<?= $s['roll'] ?>]" value="Absent" <?= $status=="Absent"?"checked":"" ?>></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>


</form>
</div>
