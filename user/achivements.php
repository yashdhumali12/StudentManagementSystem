<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Achievements - ABC Coaching Classes</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<style>
body { margin:0; font-family:'Segoe UI', sans-serif; background:#f7f9fc; color:#333; }
header { background: linear-gradient(90deg,#1e3c72,#2a5298); color:white; padding:30px; text-align:center; }
nav { display:flex; justify-content:center; flex-wrap:wrap; background:#1e3c72; }
nav a { color:white; padding:16px 22px; text-decoration:none; font-weight:600; transition:0.3s; }
nav a:hover { background: rgba(255,255,255,0.1); transform: scale(1.05); border-radius:5px; }
section { max-width:1200px; margin:40px auto; padding:40px; background:white; border-radius:12px; box-shadow:0 6px 20px rgba(0,0,0,0.1);}
h2 { text-align:center; color:#1e3c72; margin-bottom:50px; font-size:2.5rem;}
.cards-grid { display:flex; flex-wrap:wrap; justify-content:center; gap:30px; }
.badge { background:white; padding:25px; width:220px; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1); text-align:center; transition:0.3s; }
.badge:hover { transform:translateY(-5px); box-shadow:0 12px 25px rgba(0,0,0,0.2); }
.badge i { font-size:50px; margin-bottom:15px; color:#ff6b6b; }
.badge p { font-size:1rem; font-weight:600; }
footer { background:#1e3c72; color:white; text-align:center; padding:20px; margin-top:40px;}
@media screen and (max-width:768px){ .cards-grid { flex-direction:column; align-items:center; } }
</style>
</head>
<body>

<header>
  <h1>ABC Coaching Classes</h1>
  <p>Celebrating Student Excellence</p>
</header>

<nav>
  <a href="../index.php">Home</a>
  <a href="about.php">About Us</a>
  <a href="notices.php">Notices</a>
  <a href="events.php">Events</a>
  <a href="achievements.php">Achievements</a>
  <a href="contact.php">Contact Us</a>
  <a href="../admin/login.php">Admin Login</a>
  <a href="login.php">Student Login</a>
  <a href="../logout.php">Logout</a>
</nav>

<section>
<h2>Student Achievements</h2>
<div class="cards-grid">
  <div class="badge">
    <i class="fas fa-medal"></i>
    <p>Top Scorer – Grade 10</p>
  </div>
  <div class="badge">
    <i class="fas fa-award"></i>
    <p>Perfect Attendance</p>
  </div>
  <div class="badge">
    <i class="fas fa-star"></i>
    <p>Math Olympiad Winner</p>
  </div>
  <div class="badge">
    <i class="fas fa-trophy"></i>
    <p>Science Quiz Champion</p>
  </div>
</div>
</section>

<footer>
  <p>© 2025 ABC Coaching Classes. All Rights Reserved.</p>
</footer>

</body>
</html>
