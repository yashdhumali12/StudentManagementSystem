<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About Us - Student Management System</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<style>
body {
  margin:0;
  font-family: 'Segoe UI', sans-serif;
  background: #f9fafc;
  color:#333;
}
header {
  background: linear-gradient(90deg, #5e3ea0, #764ba2);
  color:white;
  padding:30px;
  text-align:center;
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
nav {
  display:flex;
  justify-content:center;
  flex-wrap:wrap;
  background: #5e3ea0;
  box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}
nav a {
  color:white;
  padding:15px 22px;
  text-decoration:none;
  font-weight:600;
  transition:0.3s;
}
nav a:hover { 
  background: rgba(255,255,255,0.1); 
  transform: scale(1.05);
  border-radius:6px;
}
section {
  max-width:1200px;
  margin:40px auto;
  padding:40px;
  background:white;
  border-radius:12px;
  box-shadow:0 6px 16px rgba(0,0,0,0.1);
}
h2,h3{text-align:center;color:#5e3ea0;}
p{text-align:center;font-size:1.1rem;margin-bottom:30px; line-height:1.6;}
.about-images img {
  width:100%;
  max-width:1200px;
  display:block;
  margin:40px auto;
  border-radius:12px;
  box-shadow:0 4px 12px rgba(0,0,0,0.2);
}
.counters {
  display:flex;
  justify-content:center;
  flex-wrap:wrap;
  gap:40px;
  margin:40px 0;
}
.counter {
  background:#5e3ea0;
  color:white;
  padding:20px 30px;
  border-radius:15px;
  text-align:center;
  width:200px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
.counter h3 { font-size:2.5rem; margin-bottom:10px;}
.timeline {
  position:relative;
  max-width:1000px;
  margin:50px auto;
}
.timeline::after {
  content:'';
  position:absolute;
  width:6px;
  background:#764ba2;
  top:0;
  bottom:0;
  left:50%;
  margin-left:-3px;
}
.timeline-item {
  padding:20px 40px;
  position:relative;
  background:white;
  border-radius:10px;
  width:50%;
  box-shadow:0 4px 12px rgba(0,0,0,0.1);
}
.timeline-item.left { left:0;}
.timeline-item.right { left:50%;}
.timeline-item::after {
  content:'';
  position:absolute;
  width:20px;
  height:20px;
  background:#764ba2;
  border-radius:50%;
  top:20px;
  right:-10px;
}
.timeline-item.right::after { left:-10px;}
footer {
  background:#5e3ea0;
  color:white;
  text-align:center;
  padding:15px;
  margin-top:40px;
  box-shadow: 0 -2px 6px rgba(0,0,0,0.15);
}
@media screen and (max-width:768px){
  .about-img-group { flex-direction:column; align-items:center;}
  .counters { flex-direction:column; align-items:center;}
  .timeline-item, .timeline-item.right, .timeline-item.left { width:100%; left:0; margin-bottom:20px;}
  .timeline::after { left:20px;}
  .timeline-item::after, .timeline-item.right::after { left:-10px; right:auto;}
}
</style>
</head>
<body>

<header>
  <h1>Student Management System</h1>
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

<section>
<h2>About Our Portal</h2>
<p>We are committed to bringing digital transformation in education through our Smart School Portal.</p>

<div class="about-images">
  <img src="../images/a4.jpg" alt="Digital Classroom">
  <img src="../images/a2.jpg" alt="Books & Resources">
  <img src="../images/about-extra3.jpg" alt="Skill Development">
</div>

<div class="counters">
  <div class="counter">
    <h3>1500+</h3>
    <p>Students Enrolled</p>
  </div>
  <div class="counter">
    <h3>200+</h3>
    <p>Classes Conducted</p>
  </div>
  <div class="counter">
    <h3>5000+</h3>
    <p>Assignments Completed</p>
  </div>
</div>

<h3>Our Journey</h3>
<div class="timeline">
  <div class="timeline-item left">
    <h4>2022</h4>
    <p>Portal Conceptualized</p>
  </div>
  <div class="timeline-item right">
    <h4>2023</h4>
    <p>First Version Launched</p>
  </div>
  <div class="timeline-item left">
    <h4>2024</h4>
    <p>Added Attendance & Homework Features</p>
  </div>
  <div class="timeline-item right">
    <h4>2025</h4>
    <p>Portal Enhanced with Interactive Dashboards</p>
  </div>
</div>
</section>

<footer>
  <p>© Student Management Portal. All rights reserved.</p>
</footer>

</body>
</html>
