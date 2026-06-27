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

/* HEADER / HERO SECTION */
header {
  background: url('images/banner.jpg') no-repeat center center/cover;
  height: 90vh;
  display:flex;
  flex-direction:column;
  justify-content:center;
  align-items:center;
  text-align:center;
  color:white;
  position:relative;
  overflow:hidden;
}
header::after {
  content:"";
  position:absolute;
  top:0; left:0;
  width:100%; height:100%;
  background: rgba(0,0,0,0.6);
}
header h1 {
  position:relative;
  font-size:3.5rem;
  margin-bottom:20px;
  letter-spacing:2px;
  z-index:1;
  animation:fadeDown 1.2s ease;
}
header p {
  position:relative;
  font-size:1.4rem;
  margin-bottom:30px;
  z-index:1;
  animation:fadeUp 1.5s ease;
}
.hero-buttons a {
  position:relative;
  text-decoration:none;
  color:white;
  background: linear-gradient(90deg,#667eea,#764ba2);
  padding:15px 35px;
  margin:10px;
  font-weight:600;
  border-radius:50px;
  transition:all 0.3s;
  z-index:1;
  display:inline-block;
}
.hero-buttons a:hover {
  transform: translateY(-5px) scale(1.05);
  box-shadow:0 10px 20px rgba(0,0,0,0.3);
}

/* NAVBAR BELOW HEADER */
nav {
  display:flex;
  justify-content:center;
  flex-wrap:wrap;
  background:#764ba2;
  box-shadow:0 3px 10px rgba(0,0,0,0.2);
}
nav a {
  text-decoration:none;
  color:white;
  padding:16px 25px;
  font-weight:600;
  font-size:18px;
  transition:0.3s;
}
nav a:hover {
  background:rgba(255,255,255,0.2);
  transform:translateY(-3px);
  border-radius:6px;
}

/* SECTIONS */
section { padding:80px 20px; position:relative; }
h2 { font-size:2.8rem; color:#764ba2; margin-bottom:50px; text-align:center; }

/* FEATURE CARDS */
.features, .classroom-cards, .dashboard-cards, .badges, .testimonial-cards, .events-cards, .spotlight-cards, .leaderboard-cards { 
  display:flex; 
  justify-content:center; 
  flex-wrap:wrap; 
  gap:30px; 
  max-width:1200px; 
  margin:auto; 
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
  transform: translateY(-10px);
  box-shadow:0 15px 30px rgba(0,0,0,0.2);
}
.feature-card i, .dashboard-cards i, .badges i, .leaderboard-cards i { font-size:50px; margin-bottom:15px; color:#764ba2; }

/* FAQ */
.faq-item { background:white; padding:20px 30px; margin-bottom:20px; border-radius:15px; box-shadow:0 8px 20px rgba(0,0,0,0.1); cursor:pointer; transition:0.3s; }
.faq-item:hover { transform:translateY(-5px); box-shadow:0 15px 30px rgba(0,0,0,0.2); }
.faq-item p { display:none; color:#555; margin-top:8px; }

/* CONTACT INFO CARDS */
.contact-cards {
  display:flex;
  justify-content:center;
  flex-wrap:wrap;
  gap:30px;
  max-width:1000px;
  margin:auto;
}
.contact-card {
  background:#764ba2;
  color:white;
  padding:30px 20px;
  border-radius:20px;
  text-align:center;
  box-shadow:0 8px 20px rgba(0,0,0,0.15);
  transition:0.3s;
  width:250px;
}
.contact-card i {
  font-size:40px;
  margin-bottom:15px;
}
.contact-card h3 {
  margin-bottom:10px;
}
.contact-card:hover {
  transform:translateY(-10px);
  box-shadow:0 15px 30px rgba(0,0,0,0.3);
}

/* FOOTER */
footer { background:#764ba2; color:white; text-align:center; padding:20px 10px; font-size:1rem; margin-top:40px; }

/* KEYFRAMES */
@keyframes fadeDown { 0% { transform:translateY(-30px); opacity:0; } 100% { transform:translateY(0); opacity:1; } }
@keyframes fadeUp { 0% { transform:translateY(30px); opacity:0; } 100% { transform:translateY(0); opacity:1; } }

@media screen and (max-width:768px) {
  .features, .classroom-cards, .dashboard-cards, .badges, .testimonial-cards, .events-cards, .spotlight-cards, .leaderboard-cards, .contact-cards { flex-direction:column; align-items:center; }
  .feature-card, .classroom-cards .card, .dashboard-cards .card, .badges .badge, .testimonial-cards .card, .events-cards .card, .spotlight-cards .card, .leaderboard-cards .card, .contact-card { width:90%; }
}
</style>
</head>
<body>

<!-- HERO HEADER -->
<header>
  <h1>Student Management System</h1>
  <p>Smart & Easy Way to Manage Students</p>
  <div class="hero-buttons">
    <a href="admin/login.php">Admin Login</a>
    <a href="user/login.php">Student Login</a>
  </div>
</header>

<!-- NAVBAR BELOW HEADER -->
<nav>
  <a href="index.php">Home</a>
  <a href="user/about.php">About Us</a>
  <a href="user/notices.php">Notices</a>
  <a href="user/events.php">Events</a>
  <a href="user/achivements.php">Achievements</a>
  <a href="user/contact.php">Contact Us</a>
  <a href="admin/login.php">Admin Login</a>
  <a href="user/login.php">Student Login</a>
  <?php if(isset($_SESSION['adminid']) || isset($_SESSION['studentid'])): ?>
    
  <?php endif; ?>
</nav>

<!-- FEATURES -->
<section class="features">
  <a href="student-attendance.php" class="feature-card"><i class="fas fa-user-graduate"></i><h3>Student Attendance</h3><p>Check and manage student attendance easily.</p></a>
  <a href="real-time-notices.php" class="feature-card"><i class="fas fa-bullhorn"></i><h3>Real-time Notices</h3><p>Instant updates for students and teachers.</p></a>
  <a href="homework-updates.php" class="feature-card"><i class="fas fa-book"></i><h3>Homework Updates</h3><p>Track homework assignments effortlessly.</p></a>
  <a href="secure-login.php" class="feature-card"><i class="fas fa-lock"></i><h3>Secure Login</h3><p>Separate secure login for admin and students.</p></a>
</section>

<!-- STUDENT/TEACHER SPOTLIGHT -->
<section>
<h2>Spotlight</h2>
<div class="spotlight-cards">
  <div class="card">
    <i class="fas fa-user-graduate" style="color:#ff6b6b;"></i>
    <h3>Student of the Month</h3>
    <p><strong>Anika Sharma</strong> – 98% Attendance & Top Grades</p>
  </div>
  <div class="card">
    <i class="fas fa-chalkboard-teacher" style="color:#4ecdc4;"></i>
    <h3>Teacher of the Month</h3>
    <p><strong>Mr. Rajesh Patil</strong> – Excellent Student Feedback & Innovative Classes</p>
  </div>
</div>
</section>

<!-- UPCOMING EVENTS -->
<section>
<h2>Upcoming Events</h2>
<div class="events-cards">
  <div class="card">
    <i class="fas fa-calendar-alt" style="color:#ff9f43;"></i>
    <h3>Math Exam</h3>
    <p>Date: 2025-10-05</p>
    <p>Grade 10 – Room 204</p>
  </div>
  <div class="card">
    <i class="fas fa-flask" style="color:#1dd1a1;"></i>
    <h3>Science Quiz</h3>
    <p>Date: 2025-10-08</p>
    <p>Grade 9 – Lab 3</p>
  </div>
  <div class="card">
    <i class="fas fa-futbol" style="color:#54a0ff;"></i>
    <h3>Annual Sports Day</h3>
    <p>Date: 2025-10-15</p>
    <p>Grounds – All Grades</p>
  </div>
</div>
</section>

<!-- STUDENT DASHBOARD -->
<section>
<h2>Student Dashboard</h2>
<div class="dashboard-cards">
  <div class="card">
    <i class="fas fa-user-check" style="color:#ff6b6b;"></i>
    <h3>Attendance</h3>
    <p>95%</p>
  </div>
  <div class="card">
    <i class="fas fa-book-open" style="color:#1dd1a1;"></i>
    <h3>Homework Completed</h3>
    <p>88%</p>
  </div>
  <div class="card">
    <i class="fas fa-trophy" style="color:#feca57;"></i>
    <h3>Performance Score</h3>
    <p>92%</p>
  </div>
</div>
</section>

<!-- GAMIFICATION / BADGES -->
<section>
<h2>Achievements & Badges</h2>
<div class="badges">
  <div class="badge"><i class="fas fa-medal"></i><p>Top Attender</p></div>
  <div class="badge"><i class="fas fa-award"></i><p>Homework Master</p></div>
  <div class="badge"><i class="fas fa-star"></i><p>Excellent Performance</p></div>
</div>
</section>

<!-- TESTIMONIALS -->
<section>
<h2>What Our Students Say</h2>
<div class="testimonial-cards">
  <div class="card"><p>"This system made managing my attendance so much easier!"</p><h4>- Anika Sharma</h4></div>
  <div class="card"><p>"I love tracking my homework and getting instant feedback."</p><h4>- Rahul Mehta</h4></div>
  <div class="card"><p>"Teachers can easily send notices and updates. Very helpful."</p><h4>- Priya Singh</h4></div>
</div>
</section>

<!-- FAQ -->
<section class="faq">
<h2>Frequently Asked Questions</h2>
<div class="faq-item">
  <h3>How can I login as a student?</h3>
  <p>Use the Student Login button in the header or navigation menu with your credentials.</p>
</div>
<div class="faq-item">
  <h3>Can I track homework progress?</h3>
  <p>Yes! All assigned homework and their completion status are visible on your dashboard.</p>
</div>
<div class="faq-item">
  <h3>How secure is the system?</h3>
  <p>Both admin and student data are protected with encrypted login and secure session handling.</p>
</div>
</section>

<!-- CONTACT INFO SNAPSHOT -->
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

<script>
// FAQ toggle
document.querySelectorAll('.faq-item').forEach(item => {
  item.addEventListener('click', () => {
    const p = item.querySelector('p');
    p.style.display = p.style.display==='block' ? 'none' : 'block';
  });
});
</script>
</body>
</html>
