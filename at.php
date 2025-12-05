<?php
include './Database/Controler.php';
include 'role.php';
?>

<style>
/* Body & container */
body {
    background-color: #111827;
    color: #e5e7eb;
    font-family: Arial, sans-serif;
    margin: 0; padding: 0;
}
.container { padding: 25px; }

/* Panel styling */
.panel {
    background: linear-gradient(135deg, #1f2937, #111827);
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.6);
    padding: 20px;
}

/* Heading */
h2 {
    color: #f97316;
    text-align: center;
    margin-bottom: 20px;
    text-shadow: 1px 1px 3px #000;
}

/* Inputs & selects */
input.form-control, select.form-control {
    background: #1f2937;
    color: #e5e7eb;
    border: 1px solid #374151;
    border-radius: 8px;
    padding: 8px 12px;
    transition: 0.3s;
}
input.form-control:focus, select.form-control:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 8px rgba(59,130,246,0.5);
    outline: none;
}

/* Button */
button.btn-primary {
    background: linear-gradient(90deg, #6366f1, #3b82f6);
    color: #fff;
    font-weight: 600;
    padding: 10px 30px;
    border: none;
    border-radius: 10px;
    transition: 0.3s;
}
button.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.5);
    cursor: pointer;
}

/* Table adjustments */
table { width: 100%; border-collapse: collapse; }
td { padding: 10px; vertical-align: middle; }
</style>

<div class="container">
<h2>Admin: Load Faculty Attendance</h2>
<div class="panel panel-default">
    <div class="panel-body">
        <form method="post" action="data.php">
            <table class="table table-borderless text-light">
                <tr>
                    <td>
                        <b>Faculty Name:</b>
                        <input type="text" class="form-control" name="faculty" placeholder="Type faculty name" required>
                    </td>
                    <td>
                        <b>Stream:</b>
                        <select class="form-control" name="stream" required>
                            <option value="" disabled selected>Select Stream</option>
                            <option value="MSC">MSC</option>
                            <option value="MBA">MBA</option>
                        </select>
                    </td>
                    <td>
                        <b>Year:</b>
                        <select class="form-control" name="year" required>
                            <option value="" disabled selected>Select Year</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                        </select>
                    </td>
                    <td>
                        <b>Semester:</b>
                        <select class="form-control" name="semester" required>
                            <option value="" disabled selected>Select Semester</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>
                        <b>Section:</b>
                        <select class="form-control" name="section" required>
                            <option value="" disabled selected>Select Section</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                        </select>
                    </td>
                    <td>
                        <b>Subject:</b>
                        <select class="form-control" name="subject" required>
                            <option value="" disabled selected>Select Subject</option>
                            <option value="C">C</option>
                            <option value="C++">C++</option>
                            <option value="Java">Java</option>
                            <option value="Cloud Computing">Cloud Computing</option>
                        </select>
                    </td>
                    <td>
                        <b>Date:</b>
                        <input type="date" class="form-control" name="date" required>
                    </td>
                    <td style="text-align:center;">
                        <button class="btn btn-primary" type="submit" name="load_attendance">Load Attendance</button>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>
</div>

<?php include 'footer.php'; ?>
