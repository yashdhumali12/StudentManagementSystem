<?php
// homework-updates.php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Homework Updates</title>
  <style>
    body { margin:0; font-family:'Segoe UI', sans-serif; background:#f4f6f9; }
    header { background:#34495e; color:white; padding:20px; text-align:center; font-size:2rem; }
    table {
      width:90%; margin:30px auto; border-collapse:collapse; background:white;
      box-shadow:0 4px 15px rgba(0,0,0,0.1);
    }
    th, td { padding:15px; border:1px solid #ddd; text-align:center; font-size:1.1rem; }
    th { background:#2c3e50; color:white; }
    tr:nth-child(even) { background:#f9f9f9; }
    img.screenshot { width:140px; border-radius:8px; }
    .filter-section {
      text-align:center; margin:20px 0;
    }
    select {
      padding:8px 15px; font-size:1rem; border-radius:6px; border:1px solid #ccc;
    }
  </style>
</head>
<body>
  <header>📘 Homework Updates</header>

  <div class="filter-section">
    <label for="subject">Filter by Subject:</label>
    <select id="subject" onchange="filterTable()">
      <option value="all">All</option>
      <option value="Math">Math</option>
      <option value="Science">Science</option>
    </select>
  </div>

  <table id="homeworkTable">
    <tr>
      <th>Subject</th>
      <th>Homework</th>
      <th>Due Date</th>
      <th>Screenshot</th>
    </tr>
    <tr data-subject="Math">
      <td>Math</td>
      <td>Complete Chapter 5 - Exercise 2</td>
      <td>22 Sept 2025</td>
      <td><img src="uploads/homework1.png" class="screenshot"></td>
    </tr>
    <tr data-subject="Science">
      <td>Science</td>
      <td>Draw and label human heart</td>
      <td>24 Sept 2025</td>
      <td><img src="uploads/homework2.png" class="screenshot"></td>
    </tr>
  </table>

  <script>
    function filterTable() {
      let filter = document.getElementById("subject").value;
      let rows = document.querySelectorAll("#homeworkTable tr[data-subject]");
      rows.forEach(row => {
        row.style.display = (filter === "all" || row.dataset.subject === filter) ? "" : "none";
      });
    }
  </script>
</body>
</html>
