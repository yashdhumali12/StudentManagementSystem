<?php
include_once('includes/dbconnection.php');

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $roll = $_POST['roll_no'];
    $class_selected = $_POST['class']; 
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $dbh->prepare("SELECT id FROM classes WHERE class_id = :cname");
    $stmt->bindParam(':cname', $class_selected);
    $stmt->execute();
    $class_id = $stmt->fetchColumn();

    if (!$class_id) {
        echo "<script>alert('❌ Invalid class selected!');</script>";
    } else {
        $sql = "INSERT INTO tblstudents (name, roll_no, class_id, username, password)
                VALUES (:name, :roll, :class_id, :username, :password)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':name', $name);
        $query->bindParam(':roll', $roll);
        $query->bindParam(':class_id', $class_id);
        $query->bindParam(':username', $username);
        $query->bindParam(':password', $password);

        if ($query->execute()) {
            echo "<script>alert('✅ Student added successfully!');</script>";
        } else {
            echo "<script>alert('❌ Error adding student.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Student</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
@import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap');

* { margin:0; padding:0; box-sizing:border-box; font-family:'Montserrat', sans-serif; }

body {
  height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  background: linear-gradient(-45deg, #667eea, #764ba2, #ff758c, #ff7eb3);
  background-size: 400% 400%;
  animation: gradientBG 15s ease infinite;
}

@keyframes gradientBG {
  0%{background-position:0% 50%}
  50%{background-position:100% 50%}
  100%{background-position:0% 50%}
}

.card {
  background: rgba(255,255,255,0.95);
  padding: 50px 40px;
  border-radius: 20px;
  width: 400px;
  max-width: 90%;
  box-shadow: 0 20px 40px rgba(0,0,0,0.25);
  text-align:center;
  position:relative;
  overflow:hidden;
  border-top: 6px solid #764ba2;
}

.card h2 {
  margin-bottom: 30px;
  color: #764ba2;
  font-size: 30px;
  letter-spacing:1px;
}

.input-group {
  position: relative;
  margin-bottom: 25px;
}

.input-group input, .input-group select {
  width:100%;
  padding: 15px 15px;
  border-radius: 10px;
  border: 1px solid #ccc;
  outline:none;
  font-size:16px;
  transition: all 0.3s ease;
  background: #fff;
}

.input-group input:focus, .input-group select:focus {
  border-color:#764ba2;
  box-shadow:0 0 10px rgba(118,75,162,0.4);
}

.input-group label {
  position:absolute;
  left:15px;
  top:15px;
  color:#aaa;
  pointer-events:none;
  transition:0.3s;
}

.input-group input:focus + label,
.input-group input:not(:placeholder-shown) + label,
.input-group select:focus + label,
.input-group select:not([value=""]) + label {
  top:-10px;
  left:10px;
  font-size:13px;
  background:#fff;
  padding:0 5px;
  color:#764ba2;
}

button {
  width:100%;
  padding:16px;
  background:#764ba2;
  border:none;
  color:white;
  font-size:18px;
  border-radius:12px;
  cursor:pointer;
  transition: all 0.3s;
}

button:hover {
  background:#5e3ea0;
  transform: translateY(-3px);
  box-shadow:0 6px 20px rgba(118,75,162,0.5);
}

.error-msg {
  color:red;
  margin-top:15px;
  font-size:14px;
}
</style>
</head>
<body>

<div class="card">
  <h2>Add Student</h2>
  <form method="POST">
    <div class="input-group">
      <input type="text" name="name" required placeholder=" ">
      <label>Student Name</label>
    </div>

    <div class="input-group">
      <input type="text" name="roll_no" required placeholder=" ">
      <label>Roll Number</label>
    </div>

    <div class="input-group">
      <select name="class" required>
        <option value="" disabled selected>Select Class</option>
        <?php
        $stmt = $dbh->query("SELECT class_id FROM classes ORDER BY id ASC");
        $classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($classes as $c) {
            echo '<option value="'.$c['class_id'].'">'.$c['class_id'].'</option>';
        }
        ?>
      </select>
      <label>Class</label>
    </div>

    <div class="input-group">
      <input type="text" name="username" required placeholder=" ">
      <label>Username</label>
    </div>

    <div class="input-group">
      <input type="password" name="password" required placeholder=" ">
      <label>Password</label>
    </div>

    <button type="submit" name="submit">Add Student</button>
  </form>
</div>

</body>
</html>
