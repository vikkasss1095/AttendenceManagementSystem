<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SCSIT AMS</title>
	<!-- BOOTSTRAP STYLES-->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
        <link href="assets/css/style.css" rel="stylesheet" />
     <!-- FONTAWESOME STYLES-->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
     <!-- MORRIS CHART STYLES-->
   
        <!-- CUSTOM STYLES-->
    <link href="assets/css/custom.css" rel="stylesheet" />
     <!-- GOOGLE FONTS-->
   <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
     <!-- TABLE STYLES-->
    <link href="assets/js/dataTables/dataTables.bootstrap.css" rel="stylesheet" />
    <style>
    body
    {
            background-image:url("img/image5.jpg");
    } 
</style>
<?php
        include './Database/Controler.php';
?>

    <!-- <center><br>
	<br>
        <img src="img/ks_logo.jpg"  width="10%" height="15%"><br><br>
	<br>
	
    <font phase="Times New Roman"color="white" size="5%">
    <div style="background-color: lightseagreen; height:8%; width:20%; margin-top:0%; margin-right:-10; align:left;padding: 1%;">  
    <b>Sign in</b>
	
    </font><br>  </center> -->

    <!-- <div style="background-color: white; height:30%; width:20%; margin-top:0%; margin-right:-10;  align:left; 
         padding: 1%">   -->
       <!-- <form method="post" role="form"  enctype="multipart/form-data" >
        
       <br> <input type="text"  id="unm" name="unm" placeholder="Enter Username" class="form-control" required autofocus><br>
       <input type="password"  id="pwd" name="pwd" placeholder="Enter password" class="form-control" required><br>
       <button type="submit" id="login" name="login" value="submit" class="btn btn-primary" style="width:50%">LogIn
       </button>
       </div>
    </div>  
    </form> -->



<!-- 
<div class="login-container" style="text-align:center;">
  <h2> Login</h2>
  <form method="post" role="form"  enctype="multipart/form-data" >
    <div class="input-group">
      <input type="text"  id="unm" name="unm" placeholder="Enter Username" class="form-control" required autofocus>
     
    </div>
    <div class="input-group">
      <input type="password"  id="pwd" name="pwd" placeholder="Enter password" class="form-control" required>
      
    </div>
     <button type="submit" id="login" name="login" value="submit" class="btn btn-primary" style="width:50%">LogIn</button>
  </form>
</div> -->

</head>
<body>
    <b><center>
    <font phase="Times New Roman"color="white" size="20%">
   SCSIT AMS</b><br>
    </font>
<style>
  /* ==== BASIC RESET ==== */
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
  }

  body {
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: radial-gradient(circle at 30% 30%, #0ef 0%, #111 70%);
    overflow: hidden;
  }

  /* ==== BACKGROUND ANIMATION ==== */
  .circles {
    position: absolute;
    width: 100%;
    height: 100%;
    overflow: hidden;
    z-index: 0;
  }
  .circles span {
    position: absolute;
    display: block;
    width: 25px;
    height: 25px;
    background: rgba(255, 255, 255, 0.15);
    animation: move 20s linear infinite;
    bottom: -150px;
    border-radius: 50%;
  }
  .circles span:nth-child(1) { left: 25%; width: 80px; height: 80px; animation-delay: 0s; }
  .circles span:nth-child(2) { left: 10%; width: 20px; height: 20px; animation-delay: 2s; animation-duration: 10s; }
  .circles span:nth-child(3) { left: 70%; width: 20px; height: 20px; animation-delay: 4s; }
  .circles span:nth-child(4) { left: 40%; width: 60px; height: 60px; animation-delay: 0s; animation-duration: 18s; }
  .circles span:nth-child(5) { left: 65%; width: 20px; height: 20px; animation-delay: 0s; }
  .circles span:nth-child(6) { left: 75%; width: 110px; height: 110px; animation-delay: 3s; }
  .circles span:nth-child(7) { left: 35%; width: 150px; height: 150px; animation-delay: 7s; }
  .circles span:nth-child(8) { left: 50%; width: 25px; height: 25px; animation-delay: 15s; animation-duration: 45s; }
  .circles span:nth-child(9) { left: 20%; width: 15px; height: 15px; animation-delay: 2s; animation-duration: 35s; }
  .circles span:nth-child(10) { left: 85%; width: 150px; height: 150px; animation-delay: 0s; animation-duration: 11s; }

  @keyframes move {
    0% { transform: translateY(0) rotate(0deg); opacity: 1; border-radius: 0; }
    100% { transform: translateY(-1000px) rotate(720deg); opacity: 0; border-radius: 50%; }
  }

  /* ==== LOGIN BOX ==== */
  .login-box {
    position: relative;
    width: 400px;
    padding: 40px;
    background: rgba(0, 0, 0, 0.75);
    box-shadow: 0 0 25px rgba(0, 238, 255, 0.4);
    border-radius: 15px;
    z-index: 1;
    overflow: hidden;
  }

  .login-box::before {
    content: "";
    position: absolute;
    top: -50%;
    left: -50%;
    width: 400px;
    height: 400px;
    background: linear-gradient(0deg, transparent, #0ef, #0ef);
    animation: rotate 6s linear infinite;
  }
  .login-box::after {
    content: "";
    position: absolute;
    top: -50%;
    left: -50%;
    width: 400px;
    height: 400px;
    background: linear-gradient(0deg, transparent, #0ef, #0ef);
    animation: rotate 6s linear infinite;
    animation-delay: -3s;
  }

  @keyframes rotate {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }

  .login-box form {
    position: relative;
    z-index: 2;
    background: rgba(0, 0, 0, 0.8);
    padding: 40px 30px;
    border-radius: 15px;
    backdrop-filter: blur(8px);
  }

  .login-box h2 {
    text-align: center;
    color: #0ef;
    margin-bottom: 25px;
    letter-spacing: 2px;
  }

  /* ==== INPUT BOX ==== */
  .input-box {
    position: relative;
    margin-bottom: 30px;
  }

  .input-box input {
    width: 100%;
    padding: 10px 10px;
    background: transparent;
    border: none;
    border-bottom: 2px solid #555;
    outline: none;
    color: #fff;
    font-size: 16px;
  }

  .input-box label {
    position: absolute;
    top: 0;
    left: 10px;
    padding: 10px 0;
    color: #aaa;
    pointer-events: none;
    transition: 0.5s;
  }

  .input-box input:focus ~ label,
  .input-box input:valid ~ label {
    top: -20px;
    left: 0;
    color: #0ef;
    font-size: 14px;
  }

  /* ==== BUTTON ==== */
  .btn {
    display: block;
    width: 100%;
    padding: 10px;
    border: none;
    background: linear-gradient(90deg, #0ef, #00bcd4);
    color: #000;
    font-weight: 600;
    border-radius: 25px;
    cursor: pointer;
    font-size: 16px;
    transition: 0.3s;
  }

  .btn:hover {
    background: linear-gradient(90deg, #00bcd4, #0ef);
    box-shadow: 0 0 10px #0ef, 0 0 20px #0ef;
  }

  /* ==== FORGOT LINK ==== */
  .forgot {
    text-align: center;
    margin-top: 15px;
  }

  .forgot a {
    color: #0ef;
    text-decoration: none;
    font-size: 14px;
  }

  .forgot a:hover {
    text-decoration: underline;
  }
</style>
</head>
<body>

<div class="circles">
  <span></span><span></span><span></span><span></span><span></span>
  <span></span><span></span><span></span><span></span><span></span>
</div>

<div class="login-box">
  <form>
    <form method="post" role="form"  enctype="multipart/form-data"  autocomplete="off">
    <div class="input-box">
      <input type="text"  id="unm" name="unm"   autocomplete="off" class="form-control" required autofocus>
     
      <label>Username</label>
    </div>
    <div class="input-box">
      <input type="password"  id="pwd" name="pwd" autocomplete="off"  class="form-control" required>
      <label>Password</label>
    </div>
<button type="submit" id="login" name="login" value="submit" class="btn btn-primary" style="width:50%">LogIn</button>
     <div class="forgot">
      <a href="#">Forgot Password?</a>
    </div> 
  </form>
</div>


    
<!-- JQUERY SCRIPTS -->
    <script src="assets/js/jquery-1.10.2.js"></script>
      <!-- BOOTSTRAP SCRIPTS -->
    <script src="assets/js/bootstrap.min.js"></script>
    <!-- METISMENU SCRIPTS -->
    <script src="assets/js/jquery.metisMenu.js"></script>
      <!-- CUSTOM SCRIPTS -->
    <script src="assets/js/custom.js"></script>
    
</body>
</html>