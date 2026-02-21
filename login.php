<?php
session_start();
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = mysqli_connect("localhost", "root", "", "canteen_delivery_system");
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $username = mysqli_real_escape_string($conn, $_POST["userName"]);
    $password = mysqli_real_escape_string($conn, $_POST["password"]);

    $result = mysqli_query($conn, "SELECT * FROM user WHERE username='$username' AND password='$password'");
    $adminCheck = mysqli_query($conn, "SELECT * FROM user WHERE username='$username' AND password='$password' AND type='1'");

    if (mysqli_num_rows($result) == 1) {
        $_SESSION["userid"] = $username;

        if (mysqli_num_rows($adminCheck) == 1) {
            header("Location: /dbms/admin.html");
        } else {
            header("Location: /dbms/user.html");
        }
        exit();
    } else {
        $message = "❌ Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Canteen Login</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    /* 🔴 Background Color Updated */
    body {
      margin: 0;
      padding: 0;
      background-color: #EAEBD0; 
    }

    /* 🔴 Header Colors Updated */
    .header {
      background-color: #2b2b2b; 
      color: #EAEBD0;            
      height: 80px;
      display: flex;
      align-items: center;
      padding: 0 30px;
    }

    .header img {
      height: 60px;
      width: 60px;
      object-fit: contain;
    }

    .header-title {
      font-size: 24px;
      font-weight: bold;
      margin-left: 15px;
    }

    /* 🔴 Login Box Colors Updated */
    .main {
      width: 350px;
      margin: 100px auto;
      padding: 40px;
      background-color: #2b2b2b;
      border-radius: 15px;
      box-shadow: 0 0 20px rgba(174, 200, 164, 0.4); 
      color: white;
    }

    .main h1 {
      text-align: center;
      margin-bottom: 25px;
    }

    .main input[type="text"],
    .main input[type="password"] {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: none;
      border-bottom: 2px solid #AEC8A4; 
      background: transparent;
      color: white;
      font-size: 16px;
      outline: none;
    }

    /* 🔴 Submit Button Updated */
    .main input[type="submit"] {
      width: 100%;
      padding: 12px;
      background-color: #901E3E; 
      border: none;
      border-radius: 30px;
      color: white;
      font-size: 18px;
      cursor: pointer;
      margin-top: 20px;
      transition: 0.3s ease-in-out;
    }

    .main input[type="submit"]:hover {
      background-color: #AEC8A4; 
      color: #3B3B1A;            
    }

    .main .show-password,
    .main .remember-me {
      display: flex;
      align-items: center;
      font-size: 14px;
      color: #cccccc;
      margin-top: 5px;
    }

    .main label {
      margin-left: 5px;
    }

    .main a {
      color: #AEC8A4;  
      text-decoration: none;
      margin-top: 15px;
      display: inline-block;
      text-align: center;
      width: 100%;
    }

    .main a:hover {
      color: #901E3E; 
    }

    .error-message {
      color: #ff2e63;
      font-weight: bold;
      text-align: center;
      margin-bottom: 15px;
    }

    @media (max-width: 480px) {
      .main {
        width: 90%;
        margin: 60px auto;
      }

      .header-title {
        font-size: 20px;
      }
    }
  </style>
</head>
<body>

  <!-- Header Section -->
  <div class="header">
    <img src="cas.png" alt="Logo">
    <div class="header-title">Canteen Automation System</div>
  </div>

  <!-- Login Form -->
  <div class="main">
    <form method="post" action="">
      <h1>Login</h1>

      <?php if (!empty($message)): ?>
        <div class="error-message"><?php echo $message; ?></div>
      <?php endif; ?>

      <input type="text" name="userName" placeholder="Enter Username" required>
      <input type="password" name="password" id="password" placeholder="Enter Password" required>

      <div class="show-password">
        <input type="checkbox" id="togglePassword">
        <label for="togglePassword">Show Password</label>
      </div>

      <div class="remember-me">
        <input type="checkbox" id="remember">
        <label for="remember">Remember Me</label>
      </div>

      <input type="submit" name="submit" value="Sign In">

      <a href="#">Forgot Password?</a>
    </form>
  </div>

  <script>
    // Toggle password visibility
    document.getElementById("togglePassword").addEventListener("change", function () {
      const passwordField = document.getElementById("password");
      passwordField.type = this.checked ? "text" : "password";
    });
  </script>
</body>
</html>