<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Management System</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:'Montserrat', sans-serif; }
body { background:#f9f9ff; color:#333; }

/* HERO HEADER */
header {
  background: linear-gradient(90deg,#5e3ea0,#764ba2);
  height: 85vh;
  display:flex;
  flex-direction:column;
  justify-content:center;
  align-items:center;
  text-align:center;
  color:white;
  position:relative;
  overflow:hidden;
  box-shadow:0 4px 12px rgba(0,0,0,0.2);
}
header h1 {
  font-size:3.5rem;
  margin-bottom:20px;
  letter-spacing:1px;
  animation:fadeDown 1.2s ease;
}
header p {
  font-size:1.3rem;
  margin-bottom:30px;
  animation:fadeUp 1.3s ease;
}
.hero-buttons a {
  text-decoration:none;
  color:white;
  background: #3b2b6e;
  padding:15px 35px;
  margin:10px;
  font-weight:600;
  border-radius:50px;
  transition:0.3s;
  display:inline-block;
  box-shadow:0 5px 15px rgba(0,0,0,0.3);
}
.hero-buttons a:hover { transform:scale(1.08); background:#291f52; }

/* NAVBAR */
nav {
  display:flex;
  justify-content:center;
  flex-wrap:wrap;
  background:#5e3ea0;
  box-shadow:0 3px 10px rgba(0,0,0,0.2);
}
nav a {
  color:white;
  padding:16px 25px;
  text-decoration:none;
  font-weight:600;
  font-size:17px;
  transition:0.3s;
}
nav a:hover {
  background:rgba(255,255,255,0.15);
  border-radius:6px;
}

/* SECTIONS */
section { padding:70px 20px; position:relative; }
h2 { font-size:2.6rem; color:#5e3ea0; margin-bottom:50px; text-align:center; }

/* FEATURE CARDS */
.features, .classroom-cards, .dashboard-cards, .badges, .testimonial-cards, .events-cards, .spotlight-cards, .leaderboard-cards {
  display:flex; justify-content:center; flex-wrap:wrap; gap:30px; max-width:1200px; margin:auto;
}
.feature-card, .classroom-cards .card, .dashboard-cards .card, .badges .badge, .testimonial-cards .card, .events-cards .card, .spotlight-cards .card, .leaderboard-cards .card {
  background:white;
  padding:20px;
  width:280px;
  border-radius:20px;
  text-align:center;
  box-shadow:0 8px 20px rgba(0,0,0,0.1);
  transition:0.3s;
  display:block;
  text-decoration:none;
  color:inherit;
}
.feature-card:hover, .classroom-cards .card:hover, .dashboard-cards .card:hover, .badges .badge:hover, .testimonial-cards .card:hover, .events-cards .card:hover, .spotlight-cards .card:hover, .leaderboard-cards .card:hover {
  transform:translateY(-10px);
  box-shadow:0 15px 30px rgba(0,0,0,0.2);
}
.feature-card i { font-size:50px; margin-bottom:15px; color:#764ba2; }

/* UNIQUE NOTICES (COACHING CLASSES) */
.notices-board {
  display:flex;
  flex-direction:column;
  gap:20px;
  max-width:900px;
  margin:auto;
}
.notice-card {
  background:linear-gradient(135deg,#5e3ea0,#764ba2);
  color:white;
  padding:20px;
  border-radius:15px;
  box-shadow:0 6px 18px rgba(0,0,0,0.2);
  transition:0.3s;
}
.notice-card:hover { transform:scale(1.02); }
.notice-card h3 { margin-bottom:8px; font-size:1.3rem; }
.notice-card p { font-size:1rem; opacity:0.9; }

/* CONTACT CARDS */
.contact-cards { display:flex; justify-content:center; flex-wrap:wrap; gap:30px; max-width:1000px; margin:auto; }
.contact-card {
  background:#5e3ea0; color:white; padding:30px 20px; border-radius:20px; text-align:center;
  box-shadow:0 8px 20px rgba(0,0,0,0.15); transition:0.3s; width:250px;
}
.contact-card i { font-size:40px; margin-bottom:15px; }
.contact-card:hover { transform:translateY(-10px); box-shadow:0 15px 30px rgba(0,0,0,0.3); }

/* FOOTER */
footer { background:#5e3ea0; color:white; text-align:center; padding:20px 10px; margin-top:40px; font-size:1rem; }

/* ANIMATIONS */
@keyframes fadeDown { from{opacity:0; transform:translateY(-40px);} to{opacity:1; transform:translateY(0);} }
@keyframes fadeUp { from{opacity:0; transform:translateY(40px);} to{opacity:1; transform:translateY(0);} }

@media screen and (max-width:768px) {
  .features, .classroom-cards, .dashboard-cards, .badges, .testimonial-cards, .events-cards, .spotlight-cards, .leaderboard-cards, .contact-cards { flex-direction:column; align-items:center; }
  .feature-card, .classroom-cards .card, .dashboard-cards .card, .badges .badge, .testimonial-cards .card, .events-cards .card, .spotlight-cards .card, .leaderboard-cards .card, .contact-card { width:90%; }
}
</style>
</head>
<body>

<header>
  <h1>Student Management System</h1>
  <p>Smart & Easy Way to Manage Students</p>
  <div class="hero-buttons">
    <a href="admin/login.php">Admin Login</a>
    <a href="user/login.php">Student Login</a>
  </div>
</header>

<nav>
  <a href="../index.php">Home</a>
  <a href="about.php">About Us</a>
  <a href="notices.php">Notices</a>
  <a href="events.php">Events</a>
  <a href="achivements.php">Achievements</a>
  <a href="contact.php">Contact Us</a>
  <a href="../admin/login.php">Admin Login</a>
  <a href="login.php">Student Login</a>
  <a href="../logout.php">Logout</a>
</nav>

<!-- UNIQUE NOTICES BOARD -->
<section>
<h2>Latest Coaching Class Notices</h2>
<div class="notices-board">
  <div class="notice-card">
    <h3>🔔 New Batch for SSC Students</h3>
    <p>Evening batch starting 3rd October. Enroll before 1st October to get 10% discount.</p>
  </div>
  <div class="notice-card">
    <h3>📢 Special Doubt Solving Session</h3>
    <p>Join our weekend doubt-solving sessions with top faculty for free!</p>
  </div>
  <div class="notice-card">
    <h3>📝 Test Series Announced</h3>
    <p>Weekly mock tests will be held every Saturday 5 PM – Results published on dashboard.</p>
  </div>
</div>
</section>

<!-- FEATURES -->
<section class="features">
  <a href="student-attendance.php" class="feature-card"><i class="fas fa-user-graduate"></i><h3>Student Attendance</h3><p>Track attendance digitally and view reports.</p></a>
  <a href="real-time-notices.php" class="feature-card"><i class="fas fa-bullhorn"></i><h3>Real-time Notices</h3><p>Instant alerts about classes & tests.</p></a>
  <a href="homework-updates.php" class="feature-card"><i class="fas fa-book"></i><h3>Homework Updates</h3><p>Stay ahead with timely updates.</p></a>
  <a href="secure-login.php" class="feature-card"><i class="fas fa-lock"></i><h3>Secure Login</h3><p>Separate login portals for admin & students.</p></a>
</section>

<!-- CONTACT -->
<section>
<h2>Contact Us</h2>
<div class="contact-cards">
  <div class="contact-card">
    <i class="fas fa-map-marker-alt"></i>
    <h3>Address</h3>
    <p>Mumbai, India</p>
  </div>
  <div class="contact-card">
    <i class="fas fa-phone"></i>
    <h3>Phone</h3>
    <p>+91 9876543210</p>
  </div>
  <div class="contact-card">
    <i class="fas fa-envelope"></i>
    <h3>Email</h3>
    <p>support@studentms.com</p>
  </div>
</div>
</section>

<footer>
&copy; 2025 Student Management System. All Rights Reserved.
</footer>

</body>
</html>
