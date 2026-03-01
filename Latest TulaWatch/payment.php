<?php
session_start();

require_once "quickpost/money.php"; // Payment handler class
require_once "inc/config.php";      // Your DB connection ($conn)

// Redirect if no pending user info in session (account not created yet)
if (!isset($_SESSION['pending_user'])) {
    header("Location: register.php");
    exit();
}

$user = $_SESSION['pending_user'];
$plan_code = $user['subscription_plan'] ?? null;

// Define subscription plans and details
$plans = [
    "Basic"   => ["label" => "UGX 500 - Daily",   "amount" => 500,    "days" => 1],
    "Premium" => ["label" => "UGX 8,000 - Weekly", "amount" => 8000,   "days" => 7],
    "VIP"     => ["label" => "UGX 25,000 - Monthly", "amount" => 25000, "days" => 30],
];

// Validate plan code
if (!$plan_code || !isset($plans[$plan_code])) {
    die("Invalid or missing subscription plan.");
}

$amount = $plans[$plan_code]['amount'];
$label = $plans[$plan_code]['label'];
$duration_days = $plans[$plan_code]['days'];
$phone = $user['account_phone'] ?? '';
$ref = "pending_" . $plan_code;

$payment = new Mmpayment();
$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Process payment via Mmpayment class
    $paid = $payment->make_payment($ref, $phone, $amount, $conn);

    if ($paid === true) {
        // Payment succeeded — now create the user account in DB

        $now = date("Y-m-d H:i:s");
        $expires = date("Y-m-d H:i:s", strtotime("+$duration_days days"));

        // Prepare statement to insert new user
        $stmt = $conn->prepare("INSERT INTO users 
            (first_name, last_name, username, email, phone, password, subscription_plan, is_active, created_at, expires_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, 1, ?, ?)");

        if (!$stmt) {
            $error = "Database error: " . $conn->error;
        } else {
            // Bind parameters - passwords should be hashed in real app!
            $stmt->bind_param(
                "sssssssss",
                $user['first_name'],
                $user['last_name'],
                $user['username'],
                $user['email'],
                $phone,
                $user['password'], // Ideally hashed
                $plan_code,
                $now,
                $expires
            );

            if ($stmt->execute()) {
                // Account created successfully
                $_SESSION['user_id'] = $stmt->insert_id;
                unset($_SESSION['pending_user']);
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Payment succeeded, but account creation failed. Please contact support.";
            }
            $stmt->close();
        }
    } else {
        // Payment failed, show error message from Mmpayment
        $error = $payment->Error ?? "Payment failed, please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Payment - TulaWatch</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <style>
        body {
            background: #0A2239;
            color: white;
            font-family: Arial, sans-serif;
            padding: 1rem;
        }
        .payment-container {
            max-width: 500px;
            margin: auto;
            background: #151f30;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }
        h2 {
            text-align: center;
            margin-bottom: 1rem;
        }
        .details p {
            margin: 0.4rem 0;
        }
        .btn-pay {
            background: #ff3c00;
            border: none;
            padding: 1rem;
            width: 100%;
            font-size: 1rem;
            font-weight: bold;
            border-radius: 6px;
            color: white;
            cursor: pointer;
        }
        .btn-pay:hover {
            background: #e03300;
        }
        .whatsapp-btn {
            margin-top: 1rem;
            display: block;
            text-align: center;
            background: #25D366;
            color: white;
            padding: 0.8rem;
            text-decoration: none;
            font-weight: bold;
            border-radius: 6px;
        }
        .error {
            color: #ff6666;
            margin-top: 1rem;
            text-align: center;
        }
        .success {
            color: #00ff99;
            margin-top: 1rem;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="payment-container">
        <h2>Confirm Payment</h2>
        <div class="details">
            <p><strong>Plan:</strong> <?= htmlspecialchars($label) ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($phone) ?></p>
            <p><strong>Amount:</strong> UGX <?= number_format($amount) ?></p>
        </div>

        <form method="post" novalidate>
            <button type="submit" class="btn-pay">Pay To Activate Account</button>
        </form>

        <?php if ($success): ?>
            <div class="success"><?= htmlspecialchars($success) ?></div>
        <?php elseif ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <a class="whatsapp-btn" target="_blank"
           href="https://wa.me/256700204316?text=Hello%20TulaWatch%20Support%2C%20I%20am%20trying%20to%20pay%20for%20my%20plan%20but%20I%20need%20help.">
            💬 Need Help? Chat on WhatsApp
        </a>
    </div>
</body>
</html>
