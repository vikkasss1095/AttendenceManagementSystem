<?php
// Start session and output buffering
session_start();
ob_start();

// Include required files
include './Database/Controler.php';
include 'header_fac.php';

// Redirect if form not submitted properly
if (!isset($_POST['subject']) || !isset($_POST['year']) || !isset($_POST['semester']) || !isset($_POST['section']) || !isset($_POST['date'])) {
    header("Location: at_f.php");
    exit;
}

// Dummy 10 students (for testing/demo)
$students = [];
for ($i = 1; $i <= 10; $i++) {
    $students[] = [
        'roll' => 100 + $i,
        'name' => "Student $i"
    ];
}

// Handle form submission
if (isset($_POST['submit_attendance'])) {
    // Collect posted data safely
    $faculty = isset($_POST['faculty']) ? $_POST['faculty'] : 'Unknown';
    $subject = $_POST['subject'];
    $year = $_POST['year'];
    $semester = $_POST['semester'];
    $section = $_POST['section'];
    $date = $_POST['date'];
    $status = isset($_POST['status']) ? $_POST['status'] : [];

    // Prepare attendance data
    $attendance_data = [];
    foreach ($students as $s) {
        $roll = $s['roll'];
        $attendance_data[] = [
            'roll' => $roll,
            'name' => $s['name'],
            'subject' => $subject,
            'date' => $date,
            'status' => isset($status[$roll]) ? $status[$roll] : 'Absent'
        ];
    }

    // Save attendance data (simulation)
    file_put_contents('attendance_save.json', json_encode($attendance_data));

    // Redirect with success message
    header("Location: at_f.php?msg=Attendance+Saved");
    exit;
}

// Get posted data for displaying the form
$subject = $_POST['subject'];
$year = $_POST['year'];
$semester = $_POST['semester'];
$section = $_POST['section'];
$date = $_POST['date'];
$day = date('l', strtotime($date));

// Faculty name from session (safe fallback)
$faculty_name = isset($_SESSION['faculty_name']) ? $_SESSION['faculty_name'] : 'Unknown';

ob_end_flush();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
        table { background: #ffffff; color: #111827; border-collapse: collapse; }
        td, th { padding: 8px; text-align: center; }
        .container { margin-top: 20px; }
        button { margin-top: 10px; }
    </style>
</head>
<body>

<div class="container">
    <h2>
        Attendance: <?= htmlspecialchars($subject) ?> | Year <?= $year ?> | Sem <?= $semester ?> | Section <?= $section ?> | <?= $date ?> (<?= $day ?>)
    </h2>

    <form method="post">
        <!-- Hidden inputs to keep posted data -->
        <input type="hidden" name="subject" value="<?= htmlspecialchars($subject) ?>">
        <input type="hidden" name="year" value="<?= $year ?>">
        <input type="hidden" name="semester" value="<?= $semester ?>">
        <input type="hidden" name="section" value="<?= $section ?>">
        <input type="hidden" name="date" value="<?= $date ?>">
        <input type="hidden" name="faculty" value="<?= htmlspecialchars($faculty_name) ?>">

        <table class="table table-striped">
            <thead>
            <tr>
                <th>Roll No</th>
                <th>Name</th>
                <th>Present</th>
                <th>Absent</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($students as $s): ?>
                <tr>
                    <td><?= $s['roll'] ?></td>
                    <td><?= htmlspecialchars($s['name']) ?></td>
                    <td>
                        <input type="radio" name="status[<?= $s['roll'] ?>]" value="Present">
                    </td>
                    <td>
                        <input type="radio" name="status[<?= $s['roll'] ?>]" value="Absent" checked>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <button class="btn btn-success" type="submit" name="submit_attendance">Submit Attendance</button>
    </form>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
