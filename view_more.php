<?php
include './Database/Controler.php';
include 'role.php';
$d1 = $_REQUEST["d1"];
$data = unserialize($d1);
?>

<style>
/* 🌙 Modern Dark Theme Styling */
body {
    background: linear-gradient(135deg, #0f172a, #1e293b);
    font-family: 'Poppins', sans-serif;
    color: #e5e7eb;
    margin: 0;
    padding: 20px;
}

/* Back Button */
#back6 {
    background: #3b82f6;
    border: none;
    color: #fff;
    font-weight: 600;
    padding: 10px 25px;
    border-radius: 10px;
    transition: all 0.3s ease;
    margin-bottom: 25px;
}
#back6:hover {
    background: #2563eb;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(37,99,235,0.5);
}

/* Heading */
h2 {
    text-align: center;
    color: #f97316;
    font-size: 28px;
    margin-bottom: 25px;
}

/* Panel Container */
.panel {
    background: linear-gradient(145deg, #111827, #1f2937);
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.7);
    padding: 25px;
    margin-top: 10px;
    transition: 0.3s ease;
}
.panel:hover {
    box-shadow: 0 15px 35px rgba(0,0,0,0.9);
}

/* Table Styling */
.table {
    width: 100%;
    border-collapse: collapse;
    background: transparent;
    color: #e5e7eb;
    border-radius: 10px;
    overflow: hidden;
}
.table td {
    padding: 14px 18px;
    border: 1px solid #374151;
    font-size: 15px;
}
.table td:first-child {
    background: #1e293b;
    color: #f59e0b;
    font-weight: 600;
    width: 30%;
}
.table td:last-child {
    background: rgba(30,41,59,0.6);
}
.table tr:hover td {
    background: rgba(55,65,81,0.6);
    transition: 0.3s ease;
}

/* Footer */
footer {
    text-align: center;
    color: #9ca3af;
    padding: 15px;
    margin-top: 20px;
}
</style>

<form method="post">
    <button type="submit" id="back6" name="back6" class="btn btn-primary">⬅ Back</button>
</form>

<h2>Details of 
    <?php foreach ($data as $d) { echo $d->fnm . " " . $d->lnm; } ?>
</h2>

<div class="row">
<div class="col-md-12">
<div class="panel panel-default">
<div class="panel-body">
<div class="table-responsive">

<table class="table" id="dataTables-example">                
    <tbody>
        <tr>
            <td><b>Enrollment Number</b></td>
            <td><?php foreach ($data as $d) { echo $d->s_enrl; } ?></td>
        </tr>
        <tr>
            <td><b>Roll Number</b></td>
            <td><?php foreach ($data as $d) { echo $d->s_rn; } ?></td>
        </tr>
        <tr>
            <td><b>Gender</b></td>
            <td><?php foreach ($data as $d) { echo ($d->s_gen == 1) ? "Female" : "Male"; } ?></td>
        </tr>
        <tr>
            <td><b>Email</b></td>
            <td><?php foreach ($data as $d) { echo $d->email; } ?></td>
        </tr>
        <tr>
            <td><b>Contact</b></td>
            <td><?php foreach ($data as $d) { echo $d->contact; } ?></td>
        </tr>
        <tr>
            <td><b>Course</b></td>
            <td>
                <?php foreach ($data as $d) { echo ($d->c_id == 0) ? "M.Sc.(CA & IT)" : "MBA"; } ?>
            </td>
        </tr>
        <?php 
        foreach ($data as $d) {
            if (($d->c_id == 0 && $d->sem == 6) || ($d->c_id == 1 && ($d->sem == 9 || $d->sem == 10))) { ?>
                <tr>
                    <td><b>Special Subject</b></td>
                    <td>
                        <?php 
                        $where = array("usub_id" => $d->usub_id);
                        $sr = $md->sel_where($con, "subject", $where);
                        foreach ($sr as $s) { echo $s->sub_name; }
                        ?>
                    </td>
                </tr>
        <?php }}
        ?>
        <tr>
            <td><b>Semester</b></td>
            <td><?php foreach ($data as $d) { echo "Semester " . $d->sem; } ?></td>
        </tr>
        <tr>
            <td><b>Division</b></td>
            <td><?php foreach ($data as $d) { echo strtoupper($d->division); } ?></td>
        </tr>
    </tbody>
</table>

<?php include 'footer.php'; ?>
