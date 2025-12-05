<?php
include './Database/Controler.php';
include 'header_fac.php';
?>

<!-- jQuery (Select2 ke liye) -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    $('select').select2({
        placeholder: "Select Option",
        minimumResultsForSearch: Infinity,
        dropdownCssClass: "custom-select-dropdown"
    });
});
</script>

<style>
/* Modern card & form styling */
.panel {
    background: linear-gradient(135deg, #1f2937, #111827);
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.6);
    padding: 30px;
}
.panel-body {
    color: #e5e7eb;
}
.form-control {
    background: #1f2937;
    color: #e5e7eb;
    border: 1px solid #374151;
    border-radius: 8px;
    padding: 8px;
    width: 100%;
}
.form-control:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 8px rgba(59,130,246,0.5);
}
label {
    color: #fbbf24;
    font-weight: 500;
    margin-bottom: 5px;
}
.btn-primary {
    background: linear-gradient(90deg, #6366f1, #3b82f6);
    border: none;
    border-radius: 10px;
    padding: 12px 40px;
    transition: 0.3s;
    font-weight: 600;
}
.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.5);
}
/* Select2 dropdown customization */
.custom-select-dropdown .select2-results__option {
    background: #1f2937 !important;
    color: #e5e7eb !important;
}
.custom-select-dropdown .select2-results__option--highlighted {
    background: #3b82f6 !important;
    color: #fff !important;
}
/* Row layout for 2 fields */
.form-row {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
}
.form-row .form-group {
    flex: 1;
}
</style>

<div class="container">
<h2 style="color:#f97316;">Faculty:  Attendance</h2>
<div class="panel panel-default">
    <div class="panel-body">
        <form method="post" action="table.php">
            <div class="form-row">
                <div class="form-group">
                    <label>Subject:</label>
                    <select class="form-control" name="subject" required>
                        <option value="" disabled selected>Select Subject</option>
                        <option value="C">C</option>
                        <option value="C++">C++</option>
                        <option value="Java">Java</option>
                        <option value="Cloud Computing">Cloud Computing</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Year:</label>
                    <select class="form-control" name="year" required>
                        <option value="" disabled selected>Select Year</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Semester:</label>
                    <select class="form-control" name="semester" required>
                        <option value="" disabled selected>Select Semester</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Section:</label>
                    <select class="form-control" name="section" required>
                        <option value="" disabled selected>Select Section</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Date:</label>
                    <input type="date" class="form-control" name="date" required>
                </div>
            </div>

            <center>
                <button class="btn btn-primary" type="submit" name="load_attendance">Load Attendance</button>
            </center>
        </form>
    </div>
</div>
</div>

<?php include 'footer.php'; ?>
