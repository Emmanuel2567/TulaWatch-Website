<?php
session_start();
require 'inc/config.php';
include 'inc/meta_defaults.php';

$title = "TulaWatch - Subscribe";
$custom_desc = $org_desc;
$custom_prev = $org_prev;
include 'inc/head.php';

// Ensure logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    $redirect_url = urlencode($_SERVER['REQUEST_URI']);
    header("Location: login.php?redirect=$redirect_url");
    exit;
}

// Get user info
$user_id = $_SESSION['id'];
$user_query = $link->query("SELECT * FROM users WHERE id='$user_id'");
$user = $user_query->fetch_assoc();
$user_phone = $user['account_phone'] ?? '';

// Subscription plans
$plans = [
    "TulaWatchPay1" => ["A DAY", 2000, "Per Day", "#003366", "#ff6600"],
    "TulaWatchPay2" => ["A WEEK", 8000, "Per Week", "#003366", "#ff6600"],
    "TulaWatchPay3" => ["A MONTH", 25000, "Per Month", "#003366", "#ff6600"],
    "TulaWatchPay4" => ["3 MONTHS", 70000, "Per 3 Months", "#003366", "#ff6600"],
    "TulaWatchPay5" => ["6 MONTHS", 125000, "Per 6 Months & 1 Month Free", "#003366", "#ff6600"],
    "TulaWatchPay6" => ["A YEAR", 225000, "Per 1 Year & 2 Months Free", "#003366", "#ff6600"]
];

// Handle POST Payment
$success_msg = $error_msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['phone'], $_POST['amount'], $_POST['plan'])) {
    require_once "./quickpost/MobileMoney.php";

    $phone = $_POST['phone'];
    $amount = $_POST['amount'];
    $plan = $_POST['plan'];
    $transaction_ref = $user_id . "_" . $plan;

    $mm = new Mmpayment();
    $pay = $mm->make_payment($transaction_ref, $phone, $amount, $link);

    if ($pay) $success_msg = $mm->Success;
    else $error_msg = $mm->Error;
}
?>

<style>
body { margin:0; font-family: Arial, sans-serif; background:#0f0f10; color:#fff; }
.subscription-section { margin:20px 0; padding-bottom:30px; }
.plan { color:white; border-radius:10px; padding:15px; text-align:center; box-shadow:0 4px 8px rgba(0,0,0,0.3); display:flex; flex-direction:column; justify-content:space-between; transition: transform 0.2s; }
.plan:hover { transform:scale(1.03); }
.plan__title { font-size:1.4rem; margin-bottom:10px; font-weight:700; }
.plan__list { list-style:none; padding:0; margin:0 0 10px 0; text-align:left; }
.plan__list li { color:white; margin:4px 0; font-size:0.95rem; }
.plan__price { font-size:1.2rem; font-weight:bold; margin:10px 0; display:block; }
.plan-action-btn { border:none; padding:12px 20px; font-size:14px; font-weight:bold; border-radius:6px; cursor:pointer; width:100%; margin-top:8px; background:#ff6600; color:#fff; text-transform:uppercase; }
.sign__input { width:100%; padding:10px; border-radius:6px; border:none; font-size:14px; margin-bottom:8px; }

/* Plans container fills full width */
.plans-container { display:flex; flex-wrap:wrap; gap:10px; justify-content:flex-start; }

/* Header spacing fix for fixed header */
.subscription-section .container { padding-top:60px; }

/* Responsive */
@media (min-width:1600px){ .plan{flex:1 1 calc(16.66% - 10px); } } /* 6 plans per row */
@media (min-width:1200px) and (max-width:1599px){ .plan{flex:1 1 calc(20% - 10px); } } /* 5 plans */
@media (min-width:992px) and (max-width:1199px){ .plan{flex:1 1 calc(25% - 10px); } } /* 4 plans */
@media (min-width:768px) and (max-width:991px){ .plan{flex:1 1 calc(33.33% - 10px); } } /* 3 plans */
@media (max-width:767px){ .plan{flex:1 1 100%; max-width:100%; padding:12px;} }
@media (max-width:480px){ 
    .plan__title{font-size:1.2rem;} 
    .plan__price{font-size:1.1rem;} 
    .plan-action-btn{font-size:13px; padding:10px;} 
    .sign__input{font-size:13px; padding:8px;} 
}
</style>

<body>
<header class="header header--static">
    <?php include 'inc/header_nav.php'; ?>
</header>

<section class="subscription-section">
<div class="container" style="max-width:1200px; margin:0 auto;">
    <div style="text-align:center; margin-bottom:20px;">
        <h2 style="margin-top:0;">Choose Your TulaWatch Subscription Plan</h2>
        <p style="max-width:700px;margin:0 auto;font-size:1rem;opacity:0.8;">
            Select from flexible subscription plans designed to suit your entertainment needs.
        </p>
    </div>

    <?php if ($success_msg) echo "<p style='color:green; text-align:center;'>$success_msg</p>"; ?>
    <?php if ($error_msg) echo "<p style='color:red; text-align:center;'>$error_msg</p>"; ?>

    <div class="plans-container">
        <?php foreach($plans as $key => $plan): ?>
            <div class="plan" style="background:<?= $plan[3] ?>;">
                <h3 class="plan__title"><?= $plan[0] ?></h3>
                <ul class="plan__list">
                    <li>Stream 65+ Live TV Channels</li>
                    <li>TulaWatch Originals</li>
                    <li>Movies & Series</li>
                </ul>

                <!-- Show plan amount above mobile number input -->
                <div class="plan__price">UGX <?= number_format($plan[1]) ?></div>

                <form method="post" action="">
                    <input type="hidden" name="amount" value="<?= $plan[1] ?>">
                    <input type="hidden" name="plan" value="<?= $key ?>">
                    <input type="text" name="phone" class="sign__input" placeholder="Enter your mobile money number" value="<?= htmlspecialchars($user_phone) ?>" required>
                    <button type="submit" class="plan-action-btn">Subscribe / Pay Now</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</section>

<?php include 'inc/footer.php'; ?>
</body>
