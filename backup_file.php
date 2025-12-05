<?php
include './Database/Controler.php';
include 'role.php';
?>
<script language="javascript" src="./assets/js/validation.js"></script>
<script language="javascript">
function validate_form(f1){
    if(isEmpty(f1.filenm.value,"the File Name..")){
        alert(errMsg);
        f1.filenm.focus();
        return false;
    }
}
</script>

<style>
/* 🌟 Modern Dark Theme */
.panel {
    background: linear-gradient(135deg,#1f2937,#111827);
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.5);
    padding: 30px;
    color: #e5e7eb;
    margin-top: 30px;
}
.panel h2 {
    color: #f97316;
    text-align: center;
    margin-bottom: 25px;
}
.form-control {
    border-radius: 10px;
    padding: 10px 15px;
    border: 1px solid #374151;
    background-color: #1f2937;
    color: #f9fafb;
}
.form-control:focus {
    border-color: #f97316;
    box-shadow: 0 0 5px #f97316;
    background-color: #111827;
    color: #f9fafb;
}
.btn-primary {
    background-color: #2563eb;
    border-radius: 10px;
    padding: 10px 25px;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-primary:hover {
    background-color: #1d4ed8;
}
</style>

<h2>Backup Data</h2> 

<div class="row">
<div class="col-md-6 offset-md-3">
<div class="panel panel-default">
    <div class="panel-body">
        <form method="post" onSubmit="return validate_form(this)">
            <div class="form-group">
                <label>File Name:</label>
                <input class="form-control" id="filenm" name="filenm" placeholder="Enter File Name"/>
            </div>
            <center>
                <button type="submit" id="backup_data" name="backup_data" class="btn btn-primary" style="width: 50%;">Backup</button>
            </center>
        </form>
    </div>
</div>
</div>
</div>

<?php
include 'footer.php';
?>
