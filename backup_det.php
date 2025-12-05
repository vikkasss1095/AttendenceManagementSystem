<?php
include './Database/Controler.php';
include 'role.php';
if($_SESSION["role"]==1)
{
?>

<script language="javascript" type="text/javascript">
function getYear(crs){
    if(crs){
        $.ajax({
            type:"GET",
            url:"dropdown.php",
            data:"crs="+crs,
            success:function(result){
                $("#year").html(result);
            }
        });
    }
}

function getSemester(yr){
    if(yr){
        $.ajax({
            type:"GET",
            url:"dropdown.php",
            data:"yr="+yr,
            success:function(result){
                $("#semester").html(result);
            }
        });
        $.ajax({
            type:"GET",
            url:"dropdown.php",
            data:"year="+yr,
            success:function(result){
                $("#division").html(result);
            }
        });
    }
}
</script>

<script language="javascript" src="./assets/js/validation.js"></script>
<script language="javascript">
function validate_form(f1){
    if(isEmpty(f1.c_id.value,"the Stream")){
        alert(errMsg); f1.c_id.focus(); return false;
    }
    if(isEmpty(f1.year.value,"the Year")){
        alert(errMsg); f1.year.focus(); return false;
    }
    if(isEmpty(f1.semester.value,"the Semester")){
        alert(errMsg); f1.semester.focus(); return false;
    }
}
</script>

<style>
/* 🌟 Modern Dark Theme */
.panel {
    background: linear-gradient(135deg,#1f2937,#111827);
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.6);
    padding: 25px;
    color: #e5e7eb;
    margin-bottom: 20px;
}
.panel h2 {
    color: #f97316;
    text-align: center;
    margin-bottom: 25px;
}
.form-control {
    border-radius: 8px;
    padding: 8px 12px;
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
    padding: 10px 20px;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-primary:hover {
    background-color: #1d4ed8;
}
.table {
    background-color: #111827;
    color: #f9fafb;
    border-radius: 10px;
}
.table th, .table td {
    vertical-align: middle !important;
    border-color: #374151 !important;
}
</style>

<h2>Select Details</h2>

<div class="row">
<div class="col-md-12">
    <div class="panel panel-default">
        <div class="panel-body">
            <div class="table-responsive">
                <form method="post" onSubmit="return validate_form(this)">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <td>
                                    <b>Select Stream:
                                    <select class="form-control" id="c_id" name="c_id" onChange="getYear(this.value)">
                                        <option value="">Select Stream</option>
                                        <?php if(isset($crs)){$cnt=0;foreach($crs as $c){$cnt++; ?>
                                        <option value="<?php echo $c->c_id; ?>"><?php echo $c->cname; ?></option>
                                        <?php if($cnt=='2'){break;}}}?>
                                    </select>
                                    </b>
                                </td>
                                <td>
                                    <b>Select Year:
                                    <select id="year" class="form-control" name="year" onChange="getSemester(this.value)">
                                    </select>
                                    </b>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <b>Select Semester:
                                    <select class="form-control" id="semester" name="semester">
                                    </select>
                                    </b>
                                </td>
                            </tr>
                        </thead>
                        <tr>
                            <td colspan="2">
                                <center>
                                <button type="submit" id="backup_det" name="backup_det" class="btn btn-primary" style="width: 30%;">Take Backup</button>
                                </center>
                            </td>
                        </tr>
                    </table>
                </form>
            </div>
        </div>
    </div>
</div>
</div>

<?php
} else {
?>
<div class="row">
    <div class="col-md-12"></div>
    <img src="img/ad.jpg">
<?php
}
include 'footer.php';
?>
