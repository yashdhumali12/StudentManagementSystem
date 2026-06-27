<?php
// real-time-notices.php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Real-Time Notices</title>
  <style>
    body { margin:0; font-family:'Segoe UI', sans-serif; background:#f4f6f9; }
    header {
      background:#2c3e50; color:white; padding:20px; text-align:center;
      font-size:2rem; letter-spacing:1px; box-shadow:0 2px 8px rgba(0,0,0,0.3);
    }
    .notice-gallery {
      display:grid; grid-template-columns: repeat(auto-fit,minmax(350px,1fr));
      gap:25px; padding:30px; max-width:1400px; margin:auto;
    }
    .notice-card {
      background:white; border-radius:16px; overflow:hidden;
      box-shadow:0 4px 15px rgba(0,0,0,0.1);
      transition:transform 0.3s ease, box-shadow 0.3s ease;
    }
    .notice-card img { width:100%; height:250px; object-fit:cover; }
    .notice-card:hover { transform:scale(1.03); box-shadow:0 6px 20px rgba(0,0,0,0.2); }
    .caption { padding:15px; text-align:center; font-weight:bold; font-size:1.2rem; }
    .related-section {
      margin:40px auto; max-width:1200px; background:#fff; padding:20px;
      border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.1);
    }
    .related-section h2 { text-align:center; margin-bottom:15px; color:#2c3e50; }
    .links { display:flex; flex-wrap:wrap; justify-content:center; gap:15px; }
    .links a {
      background:#3498db; color:white; padding:10px 20px; border-radius:8px;
      text-decoration:none; transition:background 0.3s ease;
    }
    .links a:hover { background:#217dbb; }
  </style>
</head>
<body>
  <header>📢 Latest Real-Time Notices</header>

  <div class="notice-gallery">
    <div class="notice-card">
      <img src="uploads/notice1.jpg" alt="Notice 1">
      <div class="caption">Holiday Announcement</div>
    </div>
    <div class="notice-card">
      <img src="uploads/notice2.jpg" alt="Notice 2">
      <div class="caption">Exam Timetable Released</div>
    </div>
    <div class="notice-card">
      <img src="uploads/notice3.jpg" alt="Notice 3">
      <div class="caption">Sports Day Registration</div>
    </div>
    <div class="notice-card">
      <img src="uploads/notice4.jpg" alt="Notice 4">
      <div class="caption">PTA Meeting on 25th</div>
    </div>
  </div>

  <div class="related-section">
    <h2>📌 Related Quick Links</h2>
    <div class="links">
      <a href="homework-updates.php">Homework Updates</a>
      <a href="secure-login.php">Secure Login</a>
      <a href="contact.php">Contact School</a>
      <a href="events.php">Upcoming Events</a>
    </div>
  </div>
</body>
</html>
