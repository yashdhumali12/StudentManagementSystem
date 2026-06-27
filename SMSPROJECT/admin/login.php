<?php
session_start();
include_once('includes/dbconnection.php');

// Check if login form is submitted
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']); // Only use md5 if stored that way

    $sql = "SELECT ID FROM tbladmin WHERE UserName = :username AND Password = :password";
    $query = $dbh->prepare($sql);
    $query->bindParam(':username', $username, PDO::PARAM_STR);
    $query->bindParam(':password', $password, PDO::PARAM_STR);
    $query->execute();

    if ($query->rowCount() > 0) {
        $_SESSION['adminid'] = $query->fetch(PDO::FETCH_ASSOC)['ID'];
        header("Location: dashboard.php");
        exit();
    } else {
        $msg = "Invalid Details";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
@import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap');

* { margin:0; padding:0; box-sizing:border-box; font-family:'Montserrat', sans-serif; }

body {
  height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  background: linear-gradient(-45deg, #667eea, #764ba2, #764ba2, #667eea);
  background-size: 400% 400%;
  animation: gradientBG 15s ease infinite;
}

@keyframes gradientBG {
  0%{background-position:0% 50%}
  50%{background-position:100% 50%}
  100%{background-position:0% 50%}
}

.login-card {
  background: rgba(255,255,255,0.95);
  padding: 60px 50px;
  border-radius: 20px;
  width: 450px;
  max-width: 90%;
  box-shadow: 0 20px 40px rgba(0,0,0,0.25);
  text-align:center;
  position:relative;
  overflow:hidden;
  border-top: 6px solid #764ba2;
}

.login-card h2 {
  margin-bottom: 40px;
  color: #764ba2;
  font-size: 34px;
  letter-spacing:1px;
}

.input-group {
  position: relative;
  margin-bottom: 30px;
}

.input-group input {
  width:100%;
  padding: 16px 15px;
  border-radius: 10px;
  border: 1px solid #ccc;
  outline:none;
  font-size:17px;
  transition: all 0.3s ease;
}

.input-group input:focus {
  border-color:#764ba2;
  box-shadow:0 0 10px rgba(118,75,162,0.4);
}

.input-group label {
  position:absolute;
  left:15px;
  top:16px;
  color:#aaa;
  pointer-events:none;
  transition:0.3s;
}

.input-group input:focus + label,
.input-group input:not(:placeholder-shown) + label {
  top:-12px;
  left:10px;
  font-size:14px;
  background:#fff;
  padding:0 6px;
  color:#764ba2;
}

.login-card button {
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

.login-card button:hover {
  background:#5e3ea0;
  transform: translateY(-3px);
  box-shadow:0 6px 20px rgba(118,75,162,0.5);
}

.error-msg {
  color:red;
  margin-top:20px;
  font-size:15px;
}
</style>
</head>
<body>

<div class="login-card">
  <h2>Admin Login</h2>
  <form method="post" action="">
    <div class="input-group">
      <input type="text" name="username" required placeholder=" ">
      <label>Username</label>
    </div>
    <div class="input-group">
      <input type="password" name="password" required placeholder=" ">
      <label>Password</label>
    </div>
    <button type="submit" name="login">Login</button>
    <?php if(!empty($msg)) echo "<p class='error-msg'>$msg</p>"; ?>
  </form>
</div>

</body>
</html>
