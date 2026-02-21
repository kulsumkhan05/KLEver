<?php
// =======================================================
//  1. DATABASE CONNECTION
// =======================================================
$db_host = 'localhost'; // or 127.0.0.1
$db_user = 'root';
$db_pass = ''; // <-- Put your MySQL password here if you have one
$db_name = 'klever_db';

// Create a connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check for connection error
if ($conn->connect_error) {
    die("Database Connection failed: " . $conn->connect_error);
}

// Fetch special items from the database
// This is the NEW line that gives you full control
// Replace it with this new line
$specials_query = "SELECT * FROM menu_items WHERE is_special = 1 AND is_available = 1 
                    ORDER BY 
                        CASE 
                            WHEN name = 'Classic Veg Biryani' THEN 0 
                            WHEN name = 'Spicy Paneer Wrap'   THEN 1 
                            WHEN name = 'Fruit Smoothie'      THEN 2 
                            WHEN name = 'Masala Dosa'         THEN 3 
                            WHEN name = 'Gobi Manchuri'       THEN 4 
                            WHEN name = 'Puri Bhaji'          THEN 5 
                            ELSE 99 
                        END 
                    LIMIT 6";
// THE MISSING LINE THAT RUNS THE QUERY
$specials_result = $conn->query($specials_query);

?>
<!DOCTYPE html>
<!-- The rest of your HTML code continues here... -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF‑8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>KLEver – Smart Canteen Automation</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="style.css"/>
</head>
<body>
  <header>
    <div class="container">
      <h1>KLEver</h1>
      <nav>
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="order.php" class="btn-primary">Order Now</a>
        <a href="login.php">Login</a>
      </nav>
    </div>
  </header>

  <section class="hero">
    <div class="container hero-content">
      <h2>Smart & Easy Food Ordering</h2>
      <p>Pre‑order your favorite meals, pay online, and skip the queue!</p>
      <a href="menu.php" class="btn-secondary">Browse Menu</a>
    </div>
  </section>

  <section class="features-section">
    <div class="feature-box">
      <h3>Digital Menu</h3>
      <p>Clear, up-to-date menu anytime, anywhere.</p>
    </div>
    <div class="feature-box">
      <h3>Online Ordering</h3>
      <p>Order in advance and collect on time.</p>
    </div>
    <div class="feature-box">
      <h3>Secure Payments</h3>
      <p>Fast and safe with UPI, wallet or COD.</p>
    </div>
  </section>

  <section class="specials container">
    <h2>Today's Specials</h2>
    <div class="menu-cards">
      
      <!-- ======================================================= -->
      <!--  2. DYNAMIC SPECIALS SECTION - THIS IS THE ONLY CHANGE -->
      <!-- ======================================================= -->
      <?php
        if ($specials_result && $specials_result->num_rows > 0) {
            // Loop through each special item fetched from the database
            while ($item = $specials_result->fetch_assoc()) {
                // The following lines create the EXACT same HTML structure as your static code
                echo '<div class="card">';
                echo '  <img src="' . htmlspecialchars($item['image_url']) . '" alt="' . htmlspecialchars($item['name']) . '">';
                echo '  <h4>' . htmlspecialchars($item['name']) . '</h4>';
                echo '  <p>Just ₹' . htmlspecialchars(number_format($item['price'], 2)) . '</p>';
                echo '</div>';
            }
        } else {
            // If no specials are found in the database, display a message
            echo '<p>No specials are available today. Check back later!</p>';
        }
      ?>
      <!-- ======================================================= -->
      <!--  END OF DYNAMIC SECTION                                 -->
      <!-- ======================================================= -->

    </div>
  </section>

  <footer class="container">
    <p>© <?php echo date("Y"); ?> KLEver Canteen Automation • Contact: +91‑12345‑67890 • vidyanagar, Hubballi</p>
    <div class="social">
      <a href="#">👍 Facebook</a> • 
      <a href="#">📸 Instagram</a>
    </div>
  </footer>
  <?php $conn->close(); // Close the database connection at the end of the page ?>
</body>
</html>