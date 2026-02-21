<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'klever_db';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "DB connection failed"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (
    !isset($data['name']) ||
    !isset($data['email']) ||
    !isset($data['payment']) ||
    !isset($data['items']) ||
    !isset($data['total'])
) {
    echo json_encode(["success" => false, "message" => "Invalid request"]);
    exit;
}

$name = $conn->real_escape_string($data['name']);
$email = $conn->real_escape_string($data['email']);
$payment = $conn->real_escape_string($data['payment']);
$order_details = $conn->real_escape_string(json_encode($data['items']));
$total = floatval($data['total']);
$order_code = 'KLE-' . rand(1000, 9999);

// Insert order
$sql = "INSERT INTO orders (order_code, name, email, payment_method, order_details, total)
        VALUES ('$order_code', '$name', '$email', '$payment', '$order_details', $total)";

if ($conn->query($sql)) {
    // 📧 Send Email using PHPMailer
    require 'PHPMailer/PHPMailer.php';
    require 'PHPMailer/SMTP.php';
    require 'PHPMailer/Exception.php';

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'yourgmail@gmail.com'; // ✅ Replace with your Gmail
        $mail->Password   = 'your_app_password';   // ✅ Replace with Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('yourgmail@gmail.com', 'KLEver Canteen');
        $mail->addAddress($email, $name);

        $mail->isHTML(true);
        $mail->Subject = "✅ Your Order is Confirmed - $order_code";

        $body = "<h3>Hi $name,</h3>";
        $body .= "<p>🎉 Your order has been placed successfully!</p>";
        $body .= "<p><strong>Order Code:</strong> <span style='color:blue;'>$order_code</span></p>";
        $body .= "<p><strong>Payment:</strong> $payment</p>";
        $body .= "<p><strong>Items Ordered:</strong></p><ul>";
        foreach ($data['items'] as $item) {
            $body .= "<li>{$item['name']} x {$item['quantity']} = ₹{$item['cost']}</li>";
        }
        $body .= "</ul>";
        $body .= "<p><strong>Total:</strong> ₹$total</p>";
        $body .= "<p>Please show your order code at the canteen counter.</p>";
        $body .= "<br><p>Thanks,<br><strong>KLEver Smart Canteen</strong></p>";

        $mail->Body = $body;

        $mail->send(); // ✅ Email sent successfully

    } catch (Exception $e) {
        error_log("Email error: " . $mail->ErrorInfo);
    }

    echo json_encode(["success" => true, "order_code" => $order_code]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to save order"]);
}

$conn->close();
?>
