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

/* Form Input Fields */
.form-control {
    background: rgba(30,41,59,0.6);
    border: 1px solid #374151;
    border-radius: 8px;
    padding: 8px 15px;
    color: #e5e7eb;
    width: 100%;
    font-size: 15px;
    margin-bottom: 15px;
    transition: all 0.3s ease;
}
.form-control:focus {
    background: rgba(55,65,81,0.8);
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 8px rgba(59,130,246,0.6);
}

/* Labels */
label {
    font-weight: 600;
    color: #f59e0b;
    margin-bottom: 5px;
    display: inline-block;
}

/* Submit Button */
#stu_update {
    background: #10b981;
    border: none;
    color: white;
    font-weight: 600;
    padding: 12px 40px;
    border-radius: 10px;
    transition: 0.3s ease;
    margin-top: 10px;
}
#stu_update:hover {
    background: #059669;
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.5);
}

/* Dropdown */
select.form-control {
    appearance: none;
    cursor: pointer;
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

<h2>Student Update</h2>

<div class="row">
<div class="col-md-12">
<div class="panel panel-default">
<div class="panel-body">
<div class="row">
<div class="col-md-12">

<form method="post" role="form" enctype="multipart/form-data">
    <input type="hidden" class="form-control" id="s_enrl" name="s_enrl" 
        value="<?php foreach ($data as $d) { echo $d->s_enrl; } ?>" />
    <input type="hidden" class="form-control" id="c_id" name="c_id" 
        value="<?php foreach ($data as $d) { echo $d->c_id; } ?>" />
    <input type="hidden" class="form-control" id="osem" name="osem" 
        value="<?php foreach ($data as $d) { echo $d->sem; } ?>" />
    <input type="hidden" class="form-control" id="div" name="div" 
        value="<?php foreach ($data as $d) { echo $d->division; } ?>" />

    <div class="form-group">
        <label>Name:</label>
        <input class="form-control" id="firstname" name="firstname" 
            value="<?php foreach ($data as $d) { echo $d->fnm; } ?>">
    </div>

    <div class="form-group">
        <label>Roll No.:</label>
        <input class="form-control" id="s_rn" name="s_rn" 
            value="<?php foreach ($data as $d) { echo $d->s_rn; } ?>">
    </div>

    <div class="form-group">
        <label>Email Id:</label>
        <input class="form-control" id="email" name="email" 
            value="<?php foreach ($data as $d) { echo $d->email; } ?>">
    </div>

    <div class="form-group">
        <label>Contact Number:</label>
        <input class="form-control" id="cn" name="cn" 
            value="<?php foreach ($data as $d) { echo $d->contact; } ?>">
    </div>

    <div class="form-group">
        <label>Select Semester:</label>
        <select class="form-control" id="sem" name="sem">
            <?php 
            $semesters = range(1, 10);
            foreach ($semesters as $sem) {
                foreach ($data as $d) {
                    $selected = ($d->sem == $sem) ? "selected" : "";
                    echo "<option value='$sem' $selected>Sem $sem</option>";
                }
            }
            ?>
        </select>
    </div>

    <div class="form-group">
        <label>Select Division:</label>
        <select class="form-control" id="division" name="division">
            <?php 
            $divisions = ['a', 'b', 'c'];
            foreach ($divisions as $div) {
                foreach ($data as $d) {
                    $selected = ($d->division == $div) ? "selected" : "";
                    echo "<option value='$div' $selected>Div " . strtoupper($div) . "</option>";
                }
            }
            ?>
        </select>
    </div>

    <center>
        <button type="submit" id="stu_update" name="stu_update" value="Update">Update</button>
    </center>
</form>

<?php include 'footer.php'; ?>
