<?php
include './Database/Controler.php';
include 'header_admin.php'; 
?>  

<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
<script>
function getfac(div) {
    var crs = document.getElementById("c_id").value;
    if(div) {
        $.ajax({
            type:"GET",
            url:"dropdown.php",
            data:"crs_spec="+crs+" "+div,
            success:function(result) {
                $("#DataTables_Table_0").html(result);
            }
        });
    }
}
</script>

<style>
/* 🌟 Modern Dark Theme */
.panel {
    background: linear-gradient(135deg, #111827, #1f2937);
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.7);
    padding: 20px;
    transition: all 0.3s ease;
    color: #e5e7eb;
}
.panel:hover { box-shadow: 0 15px 35px rgba(0,0,0,0.8); }

h2 { color: #f97316; text-align: center; margin-bottom: 25px; }

.table {
    background: transparent;
    color: #e5e7eb;
    border-collapse: separate;
    margin-bottom: 0;
}
.table th, .table td {
    border: 1px solid #374151;
    padding: 12px;
    text-align: center;
}
.table-striped tbody tr:nth-of-type(odd){ background-color: #1f2937; }
.table-hover tbody tr:hover { background-color: #374151; }

select.form-control {
    background-color: #1f2937;
    color: #e5e7eb;
    border: 1px solid #4b5563;
    border-radius: 8px;
    padding: 6px 12px;
    transition: all 0.3s ease;
}
select.form-control option {
    background-color: #1f2937;
    color: #e5e7eb;
}

button.btn-primary {
    background-color: #3b82f6;
    border: none;
    border-radius: 8px;
    padding: 8px 20px;
    color: #fff;
    font-weight: 600;
    transition: all 0.3s ease;
}
button.btn-primary:hover {
    background-color: #2563eb;
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.5);
}
</style>

<?php
if($_SESSION["role"]==1) {
?>

<h2>Assign Special Subjects to Student</h2>   
<div class="row">
<div class="col-md-12">
<div class="panel panel-default">
    <div class="panel-body">
        <div class="table-responsive">
        <form method="post">
            <table class="table table-striped table-bordered table-hover">
                <tr>
                    <td>
                        <b>Select Stream :
                        <select class="form-control" id="c_id" name="c_id">
                            <option value="">Select Stream</option>
                            <?php if(isset($crs)){$cnt=0; foreach($crs as $c){ $cnt++; ?>
                            <option value="<?php echo $c->c_id; ?>"><?php echo $c->cname; ?></option>
                            <?php if($cnt=='2'){break;}}} ?>
                        </select>
                        </b>
                    </td>
                    <td>
                        <b>Select Division :
                        <select class="form-control" id="division" name="division" onChange="return getfac(this.value)">
                            <option value="">Select Division</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                        </select>
                        </b>
                    </td>
                </tr>
            </table>

            <table class="table table-bordered table-striped table-hover js-basic-example dataTable" id="DataTables_Table_0" role="grid">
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
