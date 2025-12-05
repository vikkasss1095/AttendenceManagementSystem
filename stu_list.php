<?php
include './Database/Controler.php';
include 'role.php';
?>

<style>
/* 🌑 Dark theme styling */
body {
    background-color: #0f172a;
    font-family: 'Poppins', sans-serif;
    color: #e5e7eb;
    margin: 0;
    padding: 0;
}

h2 {
    color: #f97316;
    text-align: center;
    margin-bottom: 25px;
}

.panel {
    background: linear-gradient(135deg, #111827, #1f2937);
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.7);
    color: #e5e7eb;
    padding: 20px;
}

/* 🎯 Table styling (SAME COLOR FIX) */
.table {
    width: 100%;
    border-collapse: collapse !important;
    background-color: #1f2937 !important;
    color: #e5e7eb !important;
}

.table th,
.table td {
    border: 1px solid #374151 !important;
    padding: 12px;
    text-align: center;
    background-color: #1f2937 !important;
    color: #e5e7eb !important;
}

/* SAME COLOR for every row */
.table tbody tr {
    background-color: #1f2937 !important;
    color: #e5e7eb !important;
}
.table tbody tr:hover {
    background-color: #374151 !important;
    color: #fff !important;
}

/* Force remove DataTables stripe override */
table.dataTable.stripe tbody tr.odd,
table.dataTable.display tbody tr.odd,
table.dataTable.display tbody tr.even,
table.dataTable tbody tr.odd,
table.dataTable tbody tr.even {
    background-color: #1f2937 !important;
    color: #e5e7eb !important;
}

/* Disable all DataTables theme stripes */
.dataTables_wrapper .dataTables_scrollBody table.dataTable tbody tr:nth-child(odd),
.dataTables_wrapper .dataTables_scrollBody table.dataTable tbody tr:nth-child(even) {
    background-color: #1f2937 !important;
}

/* Buttons */
.btn-primary, .btn-success, .btn-danger {
    border-radius: 50%;
    width: 45px;
    height: 45px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    transition: 0.3s ease;
    border: none;
}
.btn-primary { background: #3b82f6; }
.btn-success { background: #10b981; }
.btn-danger { background: #ef4444; }

.btn-primary:hover { background: #2563eb; transform: translateY(-2px); }
.btn-success:hover { background: #059669; transform: translateY(-2px); }
.btn-danger:hover { background: #dc2626; transform: translateY(-2px); }

/* Back Button */
#back7 {
    margin-bottom: 15px;
    border-radius: 8px;
    padding: 10px 25px;
    background: #3b82f6;
    border: none;
    color: white;
    font-weight: 600;
    transition: 0.3s;
}
#back7:hover {
    background: #2563eb;
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.5);
}
</style>

<form method="post">
    <button type="submit" id="back7" name="back7">Back</button>
</form>

<h2>Students List</h2>
<div class="row">
<div class="col-md-12">
<div class="panel">
<div class="panel-body">
<div class="row">
<div class="col-md-12">

<?php 
$dr = $_SESSION["sl"];
?>

<form method="post">
<table class="table table-bordered table-hover" id="dataTables-example">
<thead>
    <tr>
        <th>Sr No.</th>
        <th>Roll Number</th>
        <th>Name</th>
        <th>Update</th>
        <th>View More</th>
        <th>Delete</th>
    </tr>
</thead>
<tbody>
<?php
$cnt = 0;
if (isset($dr)) {
    foreach ($dr as $d) {
        $cnt++;
?>
<tr>
    <td><?php echo $cnt; ?></td>
    <td><?php echo $d->s_rn; ?></td>
    <td><?php echo $d->fnm . " " . $d->lnm; ?></td>
    <td>
        <a href="stu_update.php?s_enrlup=<?php echo $d->s_enrl; ?>">
            <button class="btn btn-primary btn-circle" type="button">
                <i class="fa fa-refresh"></i>
            </button>
        </a>
    </td>
    <td>
        <a href="view_more.php?s_enrlvm=<?php echo $d->s_enrl; ?>">
            <button class="btn btn-success btn-circle" type="button">
                <i class="fa fa-info-circle"></i>
            </button>
        </a>
    </td>
    <td>
        <a href="stu_list.php?s_enrldel=<?php echo $d->s_enrl; ?>">
            <button class="btn btn-danger btn-circle" type="button">
                <i class="fa fa-trash-o"></i>
            </button>
        </a>
    </td>
</tr>
<?php
    }
}
?>
</tbody>
</table>
</form>

</div>
</div>
</div>
</div>
</div>
</div>

<!-- JS -->
<script src="assets/js/jquery-1.10.2.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/jquery.metisMenu.js"></script>
<script src="assets/js/dataTables/jquery.dataTables.js"></script>
<script src="assets/js/dataTables/dataTables.bootstrap.js"></script>

<script>
$(document).ready(function () {
    // Disable DataTables stripes completely
    $('#dataTables-example').DataTable({
        "stripeClasses": [],
        "createdRow": function(row, data, dataIndex){
            $(row).css({
                "background-color": "#1f2937",
                "color": "#e5e7eb"
            });
        }
    });

    // Extra force styling
    $('#dataTables-example tbody tr').css({
        "background-color": "#1f2937",
        "color": "#e5e7eb"
    });
});
</script>

<script src="assets/js/custom.js"></script>
