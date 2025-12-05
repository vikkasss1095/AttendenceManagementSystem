<?php
include './Database/Controler.php';
include 'header_admin.php';
?>

<!-- /. ROW  -->
<script language="javascript" src="./assets/js/validation.js"></script>
<!-- jQuery (Select2 ke liye) -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script language="javascript">
function validate_form(f1)
{
    if(isEmpty(f1.fid.value,"the Faculty Id..")) { alert(errMsg); f1.fid.focus(); return false; }
    if(isEmpty(f1.facnm.value,"the Faculty Name..")) { alert(errMsg); f1.facnm.focus(); return false; }
    if(isEmpty(f1.cr.value,"the Course Name..")) { alert(errMsg); f1.cr.focus(); return false; }
    if(isEmpty(f1.email.value,"the Email Id..")) { alert(errMsg); f1.email.focus(); return false; }
    if(isEmpty(f1.pwd.value,"the Password..")) { alert(errMsg); f1.pwd.focus(); return false; }
    if(isEmpty(f1.role.value,"the Role..")) { alert(errMsg); f1.role.focus(); return false; }
}

function validateEmail(email)
{
    var reg = /^([A-Za-z0-9_\-\.])+@([A-Za-z0-9_\-\.]+)\.([A-Za-z]{2,4})$/;
    if (!reg.test(email)) { alert('Invalid Email Address'); return false; }
    return true;
}

$(document).ready(function() {
    $('#cr').select2({
        placeholder: "Select Course",
        minimumResultsForSearch: Infinity,
        dropdownCssClass: "custom-select-dropdown"
    });
    $('#role').select2({
        placeholder: "Select Role",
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
}
.panel-body {
    color: #e5e7eb;
}
.form-control {
    background: #1f2937;
    color: #e5e7eb;
    border: 1px solid #374151;
    border-radius: 8px;
}
.form-control:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 8px rgba(59,130,246,0.5);
}
label {
    color: #fbbf24;
    font-weight: 500;
}
.btn-primary {
    background: linear-gradient(90deg, #6366f1, #3b82f6);
    border: none;
    border-radius: 10px;
    padding: 10px 30px;
    transition: 0.3s;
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
</style>

<?php
if($_SESSION["role"]==1)
{
?>
<h2 style="color:#f97316;">Faculty Registration</h2>

<div class="row">
<div class="col-md-12">
<div class="panel panel-default">
<div class="panel-body">
<div class="row">
<div class="col-md-12">

<form method="post" role="form" enctype="multipart/form-data" onSubmit="return validate_form(this)">

    <div class="form-group">
        <label>Faculty Id:</label>
        <input class="form-control" id="fid" name="fid" placeholder="Enter Faculty ID"/>
    </div>

    <div class="form-group">
        <label>Faculty Name:</label>
        <input class="form-control" id="facnm" name="facnm" placeholder="Enter Faculty Name" />
    </div>

    <div class="form-group">
        <label>Course:</label>
        <select class="form-control" id="cr" name="cr">
            <option></option>
            <option value="1">MBA</option>
            <option value="0">MSC</option>
            <option value="2">MBA & MSC</option>
        </select>
    </div>

    <div class="form-group">
        <label>Email:</label>
        <input type="text" class="form-control" id="email" name="email" onblur="validateEmail(this.value);" placeholder="Enter Email"/>
   </div>

   <div class="form-group">
        <label>Password:</label>
        <input type="password" class="form-control" id="pwd" name="pwd" placeholder="Enter Password"/>
   </div>

   <div class="form-group">
        <label>Role:</label>
        <select class="form-control" id="role" name="role">
            <option></option>
            <option value="1">Admin</option>
            <option value="2">Faculty</option>
        </select>
   </div>

   <center>
       <button type="submit" id="submit" name="fac_submit" value="Register" class="btn btn-primary">Register</button>
   </center>
</form>

</div>
</div>
</div>
</div>
</div>
</div>

<?php
}
else
{
?>
<div class="row">
<div class="col-md-12"></div>
<img src="img/ad.jpg">
<?php
}
include 'footer.php';
?>
