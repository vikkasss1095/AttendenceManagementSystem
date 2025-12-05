<?php
include './Database/Controler.php';
include 'role.php';
?>

<script>
function like(rn){
    var elem = document.getElementById(rn);
    $.ajax({
        type: "GET",
        url:"at_clr.php",
        data:"lid="+elem.style.color,
        success:function(result){
            var valInput = document.getElementById("ch"+rn);
            if(elem.style.color=="green"){
                valInput.value = result;
                elem.style.color="red";
            } else{
                valInput.value='1';
                elem.style.color="green";
            }
        }
    });
}
</script>

<style>
/* 🌟 Modern Dark Theme */
.panel {
    background: linear-gradient(135deg,#111827,#1f2937);
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.7);
    padding: 20px;
    color: #e5e7eb;
    margin-bottom: 20px;
}
.panel h2 {
    color: #f97316;
    text-align: center;
    margin-bottom: 20px;
}
.fa-user {
    cursor: pointer;
    margin: 10px;
    transition: transform 0.3s, color 0.3s;
}
.fa-user:hover {
    transform: scale(1.2);
    color: #10b981 !important;
}
.btn-success, .btn-danger, .btn-primary {
    border-radius: 8px;
    padding: 8px 20px;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-success:hover {background-color:#059669;}
.btn-danger:hover {background-color:#b91c1c;}
.btn-primary:hover {background-color:#2563eb;}
h6 {
    color: #e5e7eb;
    margin-top: 5px;
}
</style>

<h2>Attendance Sheet</h2>

<div class="row">
<div class="col-md-12">
<div class="panel panel-default">
    <div class="panel-body">
        <div class="d-flex justify-content-between mb-3 flex-wrap">
            <div>
                <b>Faculty Name:</b> <?php $my_fac = $_SESSION["my_fac"] ?? null;
if (!$my_fac) {
    echo "<h3 style='color:red'>⚠ Faculty not logged in properly.</h3>";
    exit;
}?>
                &emsp;<b>Subject:</b>
                <?php foreach($_SESSION["sn"] as $sn){ echo $sn->sub_name; } ?>
                &emsp;<b>Date:</b> <?php echo $_SESSION["att"]["dt"]; ?>
                &emsp;<b>Division:</b> <?php echo $_SESSION["att"]["div"]; ?>
            </div>
            <?php if($_SESSION["q1"]){ ?>
            <div class="mb-2">
                <form method="post" class="d-inline">
                    <button type="submit" id="all_pr" name="all_pr" class="btn btn-success">All Present</button>
                    <button type="submit" id="all_ab" name="all_ab" class="btn btn-danger">All Absent</button>
                </form>
            </div>
            <?php } ?>
        </div>

        <?php if($_SESSION["q1"]){ ?>
        <form method="post" role="form" enctype="multipart/form-data">
        <div class="text-center">
            <?php 
            $_SESSION["atotal"] = sizeof($_SESSION["q1"]);
            foreach ($_SESSION["q1"] as $v){
                $color = (isset($_REQUEST["all_pr"])) ? "green" : ((isset($_REQUEST["all_ab"])) ? "red" : "green");
            ?>
                <a href="#">
                    <i class="fa fa-user fa-2x" id="<?php echo $v->s_enrl;?>" 
                        onClick="like(<?php echo $v->s_enrl;?>);" 
                        style="color:<?php echo $color; ?>;">
                        <br><h6><?php echo $v->s_rn;?></h6>
                    </i>
                </a>
                <input type="hidden" value="<?php echo $v->s_enrl; ?>" id="r<?php echo $v->s_enrl; ?>" name="r<?php echo $v->s_enrl; ?>">
                <input type="hidden" name="ch<?php echo $v->s_enrl; ?>" id="ch<?php echo $v->s_enrl; ?>" 
                    value="<?php echo ($color=="green") ? '1':'0'; ?>">
            <?php } ?>
        </div>
        <center><br>
            <button type="submit" id="att_submit" name="att_submit" value="submit" class="btn btn-primary" style="width: 30%;">Submit</button>
        </center>
        </form>
        <?php } else { ?>
            <br><center><b><h3>No Student Available...<br>Please Add Students First...</h3></b></center><br>
            <a href='bulk_stu_det.php'><center><b>Add Multiple Students From Here</b></center></a><br>
        <?php } ?>
    </div>
</div>
</div>
</div>
