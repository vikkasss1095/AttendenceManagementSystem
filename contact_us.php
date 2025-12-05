<?php
include './Database/Controler.php';
include 'role.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Team Contacts</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, #001f3f, #1a1aff, #0099ff, #6a00f4);
  background-size: 400% 400%;
  animation: gradientBG 12s ease infinite;
  min-height: 100vh;
  color: #fff;
  display: flex;
  flex-direction: column;
  align-items: center;
}

@keyframes gradientBG {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}

h2 {
  margin-top: 50px;
  font-size: 2.8rem;
  letter-spacing: 1px;
  text-transform: uppercase;
  text-shadow: 0 0 25px rgba(0,255,255,0.6);
  animation: fadeIn 1.5s ease;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-20px); }
  to { opacity: 1; transform: translateY(0); }
}

/* Container */
.team-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
  gap: 30px;
  width: 90%;
  max-width: 1200px;
  margin: 50px auto;
}

/* Team Card */
.team-card {
  background: rgba(20, 25, 60, 0.8);
  border-radius: 20px;
  backdrop-filter: blur(10px);
  padding: 30px;
  text-align: center;
  transition: all 0.4s ease;
  box-shadow: 0 0 25px rgba(0,0,0,0.4);
  position: relative;
  overflow: hidden;
  color: #fff;
}

.team-card:hover {
  transform: translateY(-10px) scale(1.03);
  box-shadow: 0 0 40px rgba(0,255,255,0.4);
}

/* Animated glow border */
.team-card::before {
  content: "";
  position: absolute;
  top: -50%;
  left: -50%;
  width: 200%;
  height: 200%;
  background: conic-gradient(from 180deg, transparent, rgba(0,255,255,0.2), transparent);
  animation: rotate 4s linear infinite;
}

@keyframes rotate {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

/* Avatar Circle */
.avatar {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  margin: 0 auto 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 32px;
  font-weight: 700;
  color: #fff;
  background: radial-gradient(circle at top left, #00e5ff, #7b2ff7);
  box-shadow: 0 0 20px rgba(0,255,255,0.5);
}

/* Text */
.name {
  font-size: 1.4rem;
  font-weight: 600;
  margin-bottom: 10px;
  color: #fff;
}

.email {
  font-size: 1.1rem;
  color: #9cefff;
  margin-bottom: 8px;
}

.phone {
  font-size: 1.1rem;
  color: #6ef7c8;
}

/* Footer */
footer {
  text-align: center;
  color: #c1f5ff;
  margin: 40px 0 20px;
  font-size: 1rem;
  opacity: 0.8;
}

@media (max-width: 768px) {
  .team-container {
    gap: 20px;
    margin-top: 30px;
  }
  .name { font-size: 1.3rem; }
  .email, .phone { font-size: 1rem; }
}
</style>
</head>

<body>
  <h2>Contact Details</h2>

  <div class="team-container">

    <div class="team-card">
      <div class="avatar">K</div>
      <div class="name">Komal Chouhan</div>
      <div class="email">komal456@gmail.com</div>
      <div class="phone">📞 123456789</div>
    </div>

    <div class="team-card">
      <div class="avatar">A</div>
      <div class="name">Amisha Tomar</div>
      <div class="email">amisha415@gmail.com</div>
      <div class="phone">📞 147258365</div>
    </div>

    <div class="team-card">
      <div class="avatar">P</div>
      <div class="name"> Pragati Sharma</div>
      <div class="email">pragati678@gmail.com</div>
      <div class="phone">📞 1475543210</div>
    </div>

    

    <div class="team-card">
      <div class="avatar">M</div>
      <div class="name">Monika Gurjar</div>
      <div class="email">monika@gmail.com</div>
      <div class="phone">📞 1465432109</div>
    </div>

    <div class="team-card">
      <div class="avatar">S</div>
      <div class="name"> Sumit Badole</div>
      <div class="email">sumit678@gmail.com</div>
      <div class="phone">📞 12876543210</div>
    </div>

    <div class="team-card">
      <div class="avatar">V</div>
      <div class="name">Vikas Thavaliya</div>
      <div class="email">vikas@example.com</div>
      <div class="phone">📞 1987650123</div>
    </div>

  </div>

  <?php include 'footer.php'; ?>
</body>
</html>
