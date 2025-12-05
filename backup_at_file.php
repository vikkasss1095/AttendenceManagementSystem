<?php
    include './Database/Controler.php';
    include 'role.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Backup Data - Modern Glass UI</title>

<!-- Modern Glass Style -->
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

body {
  margin: 0;
  padding: 0;
  font-family: 'Poppins', sans-serif;
  background: radial-gradient(circle at 10% 20%, #0f2027 0%, #203a43 50%, #2c5364 100%);
  color: #e0e0e0;
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
}

/* Animated gradient overlay */
body::before {
  content: "";
  position: absolute;
  width: 200%;
  height: 200%;
  background: conic-gradient(from 180deg at 50% 50%, #00ffff, #007bff, #00e6e6, #00ffff);
  animation: rotateBG 12s linear infinite;
  opacity: 0.1;
}
@keyframes rotateBG {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

/* Floating glowing circles */
.orb {
  position: absolute;
  width: 250px;
  height: 250px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(0,255,255,0.25), transparent 70%);
  animation: float 6s ease-in-out infinite alternate;
  z-index: 1;
}
.orb:nth-child(1) { top: 15%; left: 10%; animation-delay: 0s; }
.orb:nth-child(2) { bottom: 20%; right: 10%; animation-delay: 3s; }

@keyframes float {
  from { transform: translateY(0px); }
  to { transform: translateY(40px); }
}

.form-container {
  position: relative;
  z-index: 2;
  background: rgba(0, 0, 0, 0.45);
  backdrop-filter: blur(20px);
  border-radius: 20px;
  padding: 40px;
  width: 90%;
  max-width: 600px;
  border: 1px solid rgba(0,255,255,0.2);
  box-shadow: 0 0 25px rgba(0,255,255,0.15);
  animation: fadeIn 1.5s ease-in-out;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(25px); }
  to { opacity: 1; transform: translateY(0); }
}

h2 {
  text-align: center;
  color: #00ffff;
  font-weight: 600;
  margin-bottom: 30px;
  text-shadow: 0 0 12px #00ffff;
  letter-spacing: 1px;
}

label {
  display: block;
  margin-bottom: 8px;
  color: #a9f9ff;
  font-weight: 500;
  letter-spacing: 0.5px;
}

input {
  width: 100%;
  padding: 12px;
  border: 1px solid rgba(0,255,255,0.2);
  border-radius: 10px;
  background: rgba(255,255,255,0.08);
  color: #00ffff;
  font-size: 15px;
  outline: none;
  transition: all 0.3s ease;
  backdrop-filter: blur(8px);
}

input::placeholder {
  color: rgba(0,255,255,0.4);
}

input:hover, input:focus {
  background: rgba(0,255,255,0.2);
  box-shadow: 0 0 10px rgba(0,255,255,0.3);
  border-color: #00ffff;
}

button {
  background: linear-gradient(90deg, #00ffff, #007bff);
  border: none;
  border-radius: 12px;
  color: white;
  font-size: 16px;
  padding: 12px 0;
  width: 50%;
  cursor: pointer;
  transition: all 0.3s ease;
  font-weight: 600;
  letter-spacing: 1px;
  margin-top: 20px;
}

button:hover {
  background: linear-gradient(90deg, #007bff, #00ffff);
  box-shadow: 0 0 20px #00ffff;
  transform: scale(1.05);
}

@media(max-width: 600px){
  .form-container {padding: 25px;}
  button {width: 80%;}
}
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="./assets/js/validation.js"></script>
<script>
function validate_form(f1) {
  if(isEmpty(f1.filenm.value,"the File Name..")) {
    alert(errMsg);
    f1.filenm.focus();
    return false;
  }
}
</script>
</head>

<body>
<div class="orb"></div>
<div class="orb"></div>

<div class="form-container">
  <h2>💾 Backup Data</h2>
  <form method="post" onSubmit="return validate_form(this)">
    <div class="form-group">
      <label for="filenm">File Name:</label>
      <input id="filenm" name="filenm" placeholder="Enter File Name..." />
    </div>
    <center>
      <button type="submit" id="backup_at_data" name="backup_at_data">🔹 Backup</button>
    </center>
  </form>
</div>

<?php
    include 'footer.php';
?>
</body>
</html>
