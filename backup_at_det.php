<?php
    include './Database/Controler.php';
    include 'role.php';
    if($_SESSION["role"]==1)
    {
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Select Details - Modern UI</title>

<!-- Modern Style -->
<style>
body {
  margin: 0;
  padding: 0;
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
  color: #e0e0e0;
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
}

.form-container {
  background: rgba(0, 0, 0, 0.4);
  backdrop-filter: blur(15px);
  border-radius: 20px;
  padding: 40px;
  width: 90%;
  max-width: 750px;
  box-shadow: 0 0 20px rgba(0,255,255,0.2);
  border: 1px solid rgba(255,255,255,0.1);
  animation: fadeIn 1.5s ease-in-out;
}

@keyframes fadeIn {
  from {opacity: 0; transform: translateY(20px);}
  to {opacity: 1; transform: translateY(0);}
}

h2 {
  text-align: center;
  color: #00e6e6;
  margin-bottom: 30px;
  letter-spacing: 1px;
  text-shadow: 0 0 8px #00ffff;
}

.table {
  width: 100%;
  border-collapse: collapse;
}

td {
  padding: 15px;
  vertical-align: middle;
}

select, input {
  width: 100%;
  padding: 10px 12px;
  border: none;
  outline: none;
  border-radius: 10px;
  background: rgba(255, 255, 255, 0.1);
  color: #00e6e6;
  font-size: 15px;
  transition: all 0.3s ease;
  backdrop-filter: blur(10px);
}

select:hover, input:hover, select:focus {
  background: rgba(0, 255, 255, 0.15);
  box-shadow: 0 0 8px rgba(0,255,255,0.3);
}

option {
  background: #14213d;
  color: #00e6e6;
}

button {
  background: linear-gradient(90deg, #00e6e6, #007bff);
  border: none;
  border-radius: 10px;
  color: white;
  font-size: 16px;
  padding: 12px 0;
  width: 50%;
  cursor: pointer;
  transition: all 0.3s ease;
  margin-top: 15px;
}

button:hover {
  background: linear-gradient(90deg, #007bff, #00e6e6);
  box-shadow: 0 0 15px #00ffff;
  transform: scale(1.05);
}

@media(max-width: 600px){
  .form-container {padding: 25px;}
  button {width: 80%;}
}
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function getYear(crs){
  if(crs){
    $.ajax({
      type:"GET",
      url:"dropdown.php",
      data:"crs="+crs,
      success:function(result){ $("#year").html(result); }
    });
  }
}
function getSemester(yr){
  if(yr){
    $.ajax({
      type:"GET",
      url:"dropdown.php",
      data:"yr="+yr,
      success:function(result){ $("#semester").html(result); }
    });
    $.ajax({
      type:"GET",
      url:"dropdown.php",
      data:"year="+yr,
      success:function(result){ $("#division").html(result); }
    });
  }
}
</script>

<script src="./assets/js/validation.js"></script>
<script>
function validate_form(f1){
  if(isEmpty(f1.c_id.value,"the Stream")){alert(errMsg);f1.c_id.focus();return false;}
  if(isEmpty(f1.year.value,"the Year")){alert(errMsg);f1.year.focus();return false;}
  if(isEmpty(f1.semester.value,"the Semester")){alert(errMsg);f1.semester.focus();return false;}
}
</script>
</head>

<body>
<div class="form-container">
  <h2>📚 Select Details</h2>
  <form method="post" onSubmit="return validate_form(this)">
    <table class="table">
      <tr>
        <td>
          <b>Select Stream:</b>
          <select id="c_id" name="c_id" onChange="return getYear(this.value)">
            <option value="">Select Stream</option>
            <?php if(isset($crs)){foreach($crs as $c){ ?>
            <option value="<?php echo $c->c_id; ?>"><?php echo $c->cname; ?></option>
            <?php }}?>
          </select>
        </td>
        <td>
          <b>Select Year:</b>
          <select id="year" name="year" onChange="return getSemester(this.value)">
          </select>
        </td>
      </tr>
      <tr>
        <td colspan="2">
          <b>Select Semester:</b>
          <select id="semester" name="semester" onChange="return getSubject(this.value)">
          </select>
        </td>
      </tr>
      <tr>
        <td colspan="2" align="center">
          <button type="submit" id="backup_at_det" name="backup_at_det">💾 Take Backup</button>
        </td>
      </tr>
    </table>
  </form>
</div>

<?php
}
else {
?>
<div class="row">
  <div class="col-md-12"></div>
  <img src="img/ad.jpg">
</div>
<?php   
}
include 'footer.php';
?>
</body>
</html>
