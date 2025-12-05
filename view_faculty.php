<?php
include './Database/Controler.php';
include 'role.php'; 
?>  

<script src="https://code.jquery.com/jquery-1.12.4.js"></script>

<script language="javascript" type="text/javascript">
function getfac(v_fac) {
    if(v_fac) {
        $.ajax({
            type:"GET",
            url:"dropdown.php",
            data:"v_fac="+v_fac,
            success:function(result) {
                $("#dataTables-example").html(result);

                // After reload — uniform row color (no hover effect)
                $("#dataTables-example tbody tr").css({
                    "background": "#1f2937",
                    "color": "#e5e7eb"
                });
            }
        });
    }
}
</script>

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #0d1117, #1a1f29);
    color: #e5e7eb;
}

/* Heading style */
h2 {
    color: #f97316;
    font-weight: 600;
    text-shadow: 0 0 8px rgba(249,115,22,0.3);
    margin-bottom: 25px;
}

/* Panel look */
.panel {
    background: #161b22;
    border-radius: 14px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.6);
    color: #e5e7eb;
    padding: 20px;
}
.panel-body {
    color: #e5e7eb;
}

/* Dropdown modern style */
select.form-control {
    background: #1e2530;
    color: #f5f5f5;
    border: 1px solid #374151;
    border-radius: 8px;
    transition: 0.3s;
}
select.form-control:hover, select.form-control:focus {
    border-color: #7b68ee;
    box-shadow: 0 0 10px rgba(106, 90, 205, 0.5);
    outline: none;
}

/* Table uniform dark look (no hover change) */
.table {
    background: #1f2937 !important;
    color: #e5e7eb !important;
    border-radius: 10px;
    border-collapse: collapse;
}

.table tbody tr {
    background-color: #1f2937 !important;
    color: #e5e7eb !important;
    transition: none !important;
}

/* Disable hover effect completely */
.table tbody tr:hover {
    background-color: #1f2937 !important;
    color: #e5e7eb !important;
    transform: none !important;
}

/* Table border + text alignment */
.table th, .table td {
    border: 1px solid #2d3748 !important;
    text-align: center;
    padding: 12px;
}

/* Responsive design */
@media (max-width: 768px) {
    .table th, .table td {
        font-size: 13px;
        padding: 8px;
    }
}
</style>

<?php
if($_SESSION["role"]==1)
{
?>
<h2>Faculty List</h2>   

<div class="row">
<div class="col-md-12">
<div class="panel panel-default">
<div class="panel-body">
<div class="table-responsive">

<form method="post">
    <b>Select Stream:</b>
    <select class="form-control" id="c_id" name="c_id" onChange="return getfac(this.value)">
        <option value="">Select Stream</option>
        <?php if(isset($crs)){foreach($crs as $c){ ?>
        <option value="<?php echo $c->c_id; ?>"><?php echo $c->cname; ?></option>
        <?php }}?>
    </select>
    <br>

    <table class="table table-bordered" id="dataTables-example">
        <tbody id="vfac" name="vfac">
        </tbody>
    </table>
</form>

</div>
</div>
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
    <img src="img/ad.jpg" alt="Access Denied" style="width:100%; height:auto; border-radius:10px;">
<?php
}
include_once 'footer.php';
?>
