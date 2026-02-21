<?php
$order_code = isset($_GET['code']) ? htmlspecialchars($_GET['code']) : 'XXXX';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Confirmed</title>
  <style>
    body {
      background-color: #EAEBD0;
      font-family: Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .confirmation-box {
      background-color: #2b2b2b;
      color: white;
      padding: 40px;
      border-radius: 15px;
      text-align: center;
      box-shadow: 0 0 20px rgba(174, 200, 164, 0.4);
      width: 90%;
      max-width: 500px;
    }

    .confirmation-box h1 {
      color: #AEC8A4;
      font-size: 32px;
      margin-bottom: 20px;
    }

    .order-code {
      background-color: #901E3E;
      padding: 10px 20px;
      display: inline-block;
      border-radius: 10px;
      margin-top: 15px;
      font-size: 22px;
      letter-spacing: 2px;
    }

    .quote {
      margin-top: 25px;
      font-style: italic;
      color: #f4f4f4;
    }

    .back-link {
      display: inline-block;
      margin-top: 30px;
      background-color: #AF8260;
      color: white;
      text-decoration: none;
      padding: 10px 20px;
      border-radius: 30px;
      font-weight: bold;
      transition: 0.3s ease;
    }

    .back-link:hover {
      background-color: #803D3B;
    }
  </style>
</head>
<body>

  <div class="confirmation-box">
    <h1>🎉 Order Confirmed!</h1>
    <p>Your food is being prepared. Please wait patiently...</p>

    <div class="order-code">Order Code: #<?php echo $order_code; ?></div>

    <p class="quote">"Good food takes time – thank you for waiting just 5 minutes!" 🍽️</p>

    <a href="menu.php" class="back-link">Back to Menu</a>
  </div>

</body>
</html>
