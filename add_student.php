<?php
// add_student.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/Database/Controler.php'; // Controler will handle POST
require_once 'role.php'; // keep your role check logic
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Add Student</title>
<script>
function num_check(event) {
    var code = event.keyCode || event.which;
    if(!(code>=48 && code<=57)) {
        alert("Please Enter Only Numbers");
        event.preventDefault();
    }
}
function validate_form(f) {
    const required = ['firstname','lastname','s_rn','semr','email','contact','c_idr','division'];
    for (let k of required) {
        if (!f[k].value || f[k].value.trim() === '') {
            alert('Please fill ' + k);
            f[k].focus();
            return false;
        }
    }
    return true;
}
</script>
<style>
/* minimal styling */
body{ background:#0f172a; color:#e5e7eb; font-family: Arial, sans-serif; padding:20px;}
.panel{ background: linear-gradient(145deg,#111827,#1f2937); padding:18px; border-radius:12px; max-width:800px; margin:0 auto;}
.form-control{ width:100%; padding:8px; margin:8px 0; border-radius:6px; border:1px solid #374151; background:#1f2937; color:#e5e7eb;}
.btn{ background:#3b82f6; color:#fff; padding:10px 18px; border:none; border-radius:8px; cursor:pointer;}
</style>
</head>
<body>
<?php if (isset($_SESSION['role']) && $_SESSION['role']==1): ?>
<div class="panel">
    <h2 style="color:#f97316;text-align:center;">Student Registration</h2>
    <form method="post" onsubmit="return validate_form(this);">
        <label>First Name</label>
        <input class="form-control" name="firstname" type="text" />

        <label>Last Name</label>
        <input class="form-control" name="lastname" type="text" />

        <label>Roll No.</label>
        <input class="form-control" name="s_rn" type="text" onkeypress="num_check(event)" />

        <label>Gender</label>
        <div>
            <label><input type="radio" name="s_gen" value="Male" checked /> Male</label>
            <label style="margin-left:12px;"><input type="radio" name="s_gen" value="Female" /> Female</label>
        </div>

        <label>Email</label>
        <input class="form-control" name="email" type="email" />

        <label>Contact</label>
        <input class="form-control" name="contact" type="text" maxlength="10" onkeypress="num_check(event)" />

        <label>Stream</label>
        <select class="form-control" name="c_idr">
            <option value="">Select Stream</option>
            <?php if (!empty($crs)): foreach ($crs as $c): ?>
                <option value="<?php echo htmlspecialchars($c->c_id); ?>"><?php echo htmlspecialchars($c->cname); ?></option>
            <?php endforeach; endif; ?>
        </select>

        <label>Semester</label>
        <select class="form-control" name="semr">
            <option value="">Select Semester</option>
            <?php for ($i=1;$i<=10;$i++): ?>
                <option value="<?php echo $i; ?>">Sem <?php echo $i; ?></option>
            <?php endfor; ?>
        </select>

        <label>Division</label>
        <select class="form-control" name="division">
            <option value="">Select Division</option>
            <option value="A">Div A</option>
            <option value="B">Div B</option>
            <option value="C">Div C</option>
        </select>

        <div style="text-align:center; margin-top:12px;">
            <button class="btn" type="submit" name="R_submit">Register</button>
        </div>
    </form>
</div>
<?php else: ?>
    <div style="text-align:center;">
        <img src="img/ad.jpg" alt="ad">
    </div>
<?php endif; ?>
</body>
</html>
