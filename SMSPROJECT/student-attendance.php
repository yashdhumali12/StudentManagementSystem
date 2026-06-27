 <?php
// student-attendance.php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Attendance</title>
  <style>
    body { margin:0; font-family:'Segoe UI', sans-serif; background:#f8f9fa; }
    header {
      background:#6c63ff; color:white; padding:20px;
      text-align:center; font-size:2rem; font-weight:bold;
      box-shadow:0 3px 10px rgba(0,0,0,0.3);
    }
    .container {
      max-width:1200px; margin:30px auto; background:white; padding:20px;
      border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.1);
    }
    h2 {
      text-align:center; margin-bottom:20px; color:#6c63ff;
    }
    .filter-section {
      text-align:center; margin:15px 0 25px;
    }
    select {
      padding:8px 12px; border-radius:6px; border:1px solid #ccc;
      font-size:1rem; outline:none;
    }
    table {
      width:100%; border-collapse:collapse; font-size:1.1rem;
    }
    th, td {
      border:1px solid #ddd; padding:12px; text-align:center;
    }
    th {
      background:#6c63ff; color:white;
    }
    tr:nth-child(even) { background:#f9f9f9; }
    .status-present { color:green; font-weight:bold; }
    .status-absent { color:red; font-weight:bold; }
    .profile-img {
      width:45px; height:45px; border-radius:50%; object-fit:cover;
      box-shadow:0 2px 6px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>
  <header>📊 Student Attendance</header>

  <div class="container">
    <h2>Real-Time Attendance Record</h2>

    <div class="filter-section">
      <label for="classFilter"><b>Filter by Class:</b></label>
      <select id="classFilter" onchange="filterTable()">
        <option value="all">All</option>
        <option value="10th">10th</option>
        <option value="9th">9th</option>
      </select>
    </div>

    <table id="attendanceTable">
      <tr>
        <th>Photo</th>
        <th>Student Name</th>
        <th>Class</th>
        <th>Date</th>
        <th>Status</th>
      </tr>
      <tr data-class="10th">
        <td><img src="uploads/student1.jpg" class="profile-img" alt="Student"></td>
        <td>Ravi Sharma</td>
        <td>10th</td>
        <td>21 Sept 2025</td>
        <td class="status-present">✅ Present</td>
      </tr>
      <tr data-class="10th">
        <td><img src="uploads/student2.jpg" class="profile-img" alt="Student"></td>
        <td>Neha Patel</td>
        <td>10th</td>
        <td>21 Sept 2025</td>
        <td class="status-absent">❌ Absent</td>
      </tr>
      <tr data-class="9th">
        <td><img src="uploads/student3.jpg" class="profile-img" alt="Student"></td>
        <td>Aryan Desai</td>
        <td>9th</td>
        <td>21 Sept 2025</td>
        <td class="status-present">✅ Present</td>
      </tr>
    </table>
  </div>

  <script>
    function filterTable() {
      let filter = document.getElementById("classFilter").value;
      let rows = document.querySelectorAll("#attendanceTable tr[data-class]");
      rows.forEach(row => {
        row.style.display = (filter === "all" || row.dataset.class === filter) ? "" : "none";
      });
    }
  </script>
</body>
</html>
