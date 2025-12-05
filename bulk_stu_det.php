<?php
include './Database/Controler.php';
include 'role.php';
if($_SESSION["role"]==1)
{
?>

<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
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
            type: "GET",
            url:"dropdown.php",
            data:"yr="+yr,
            success:function(result){
                $("#semester").html(result);
            }
        });
        $.ajax({
            type: "GET",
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
    if(isEmpty(f1.c_id.value,"the Stream")){ alert(errMsg); f1.c_id.focus(); return false; }
    if(isEmpty(f1.year.value,"the Year")){ alert(errMsg); f1.year.focus(); return false; }
    if(isEmpty(f1.semester.value,"the Semester")){ alert(errMsg); f1.semester.focus(); return false; }
}
</script>

<style>
/* 🌟 Modern Dark Panel */
.panel {
    background: linear-gradient(145deg, #111827, #1f2937);
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.7);
    color: #e5e7eb;
    padding: 20px;
    transition: all 0.3s ease;
}
.panel:hover { box-shadow: 0 15px 35px rgba(0,0,0,0.8); }

h2 { color: #f97316; text-align: center; margin-bottom: 25px; }

/* Table styling */
.table {
    background: transparent;
    color: #e5e7eb;
    border-collapse: separate;
}
.table th, .table td { border: 1px solid #374151; padding: 12px; }
.table-striped tbody tr:nth-of-type(odd){ background-color: #1f2937; }
.table-hover tbody tr:hover { background-color: #374151; }

/* Form Controls */
.form-control {
    background: #1f2937;
    color: #e5e7eb;
    border: 1px solid #374151;
    border-radius: 8px;
    padding: 8px;
    transition: 0.3s;
}
.form-control:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 8px #3b82f6;
    background: #111827;
    color: #fff;
}
select.form-control option {
    background: #1f2937;
    color: #e5e7eb;
}

/* Button */
.btn-primary {
    background: #3b82f6;
    border: none;
    padding: 10px 25px;
    font-weight: 600;
    border-radius: 8px;
    transition: all 0.3s ease;
}
.btn-primary:hover {
    background: #2563eb;
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.5);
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
                                            <select class="form-control" id="c_id" name="c_id" onChange="return getYear(this.value)">
                                                <option value="">Select Stream</option>
                                                <?php if(isset($crs)){foreach($crs as $c){ ?>
                                                <option value="<?php echo $c->c_id; ?>"><?php echo $c->cname; ?></option>
                                                <?php }} ?>
                                            </select>
                                        </b>
                                    </td>
                                    <td>
                                        <b>Select Year:
                                            <select id="year" class="form-control" name="year" onChange="return getSemester(this.value)">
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
                                        <button type="submit" id="bulk_stu_det" name="bulk_stu_det" class="btn btn-primary" style="width:30%;">Add Student</button>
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
