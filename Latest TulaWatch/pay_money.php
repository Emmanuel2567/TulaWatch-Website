<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login");
    exit;
}

include 'inc/meta_defaults.php';
$title = "Subscribe to watch";
$custom_desc = $org_desc;
$custom_prev = $org_prev;
include 'inc/head.php';

$user_id = $_SESSION['id'];
$user_query = $link->query("SELECT * FROM users WHERE id='$user_id'");
$user = $user_query->fetch_assoc();
$user_phone = $user['account_phone'] ?? '';
$sub_days = $user['sub_days'];

// Subscription plans
$plans = [
    "TulaWatchPay1" => ["A DAY", 2000, "Per Day", "#003366", "#ff6600"],
    "TulaWatchPay2" => ["A WEEK", 8000, "Per Week", "#003366", "#ff6600"],
    "TulaWatchPay3" => ["A MONTH", 25000, "Per Month", "#003366", "#ff6600"],
    "TulaWatchPay4" => ["3 MONTHS", 70000, "Per 3 Months", "#003366", "#ff6600"],
    "TulaWatchPay5" => ["6 MONTHS", 125000, "Per 6 Months & 1 Month Free", "#003366", "#ff6600"],
    "TulaWatchPay6" => ["A YEAR", 225000, "Per 1 Year & 2 Months Free", "#003366", "#ff6600"]
];

// ---- Handle AJAX Payment Status Check ----
if (isset($_GET['check_payment']) && isset($_SESSION['pending_ref'])) {
    $ref = $_SESSION['pending_ref'];
    $stmt = $link->prepare("SELECT * FROM tbl_bank WHERE transaction_id = ? OR user_id = ?");
    $stmt->bind_param("si", $ref, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'pending']);
    }
    exit;
}

// ---- Handle Payment Submission ----
$success_msg = $error_msg = "";
$selected_plan_key = $_GET['s'] ?? '';

if ($selected_plan_key && isset($plans[$selected_plan_key])) {
    $plan = $plans[$selected_plan_key];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        require_once "./quickpost/MobileMoney.php";

        $phone = $_POST['phone'];
        $amount = $_POST['amount'];
        $transaction_ref = $user_id . "_" . $selected_plan_key;

        $_SESSION['pending_ref'] = $transaction_ref;

        $mm = new Mmpayment();
        $pay = $mm->make_payment($transaction_ref, $phone, $amount, $link);

        if ($pay) $success_msg = $mm->Success;
        else $error_msg = $mm->Error;
    }
}
?>

<style>
/* Keep your original styling exactly as before */
body { margin:0; font-family: Arial, sans-serif; background:#0f0f10; color:#fff; }
.container { max-width:1200px; margin:0 auto; padding:20px; }
header { padding: 10px 20px; max-height: 70px; display: flex; align-items: center; justify-content: space-between; box-sizing: border-box; }
header .logo img { max-height: 50px; height: auto; width: auto; }
header nav a { padding: 5px 10px; font-size: 1rem; }
@media(min-width:1200px) { header { padding: 10px 40px; } header .logo img { max-height: 60px; } }
.header-text { text-align:center; margin-bottom:25px; font-size:1.2rem; font-weight:500; line-height:1.5; }
.plan-container { display:flex; flex-wrap:wrap; gap:15px; justify-content:center; }
.plan { flex:1 1 300px; background:#003366; border-radius:12px; padding:25px 20px; text-align:center; box-shadow:0 6px 15px rgba(0,0,0,0.3); transition: transform 0.2s; }
.plan:hover { transform:scale(1.03); }
.plan__title { font-size:1.6rem; font-weight:700; margin-bottom:10px; }
.plan__price { font-size:1.8rem; font-weight:bold; margin:15px 0; color:#ffcc00; }
.plan__desc { font-size:0.95rem; opacity:0.9; margin-bottom:20px; }
.plan-action-btn { border:none; padding:14px 0; font-size:15px; font-weight:bold; border-radius:8px; cursor:pointer; width:100%; background:#ff6600; color:#fff; text-transform:uppercase; transition:0.3s; }
.plan-action-btn:hover { background:#e65c00; }
.sign__input { width:100%; padding:12px; border-radius:6px; border:none; font-size:14px; margin-bottom:15px; text-align:center; font-weight:bold; }
@media(max-width:768px) { .plan{flex:1 1 100%;} .header-text{font-size:1rem;} }
</style>

<body>
<?php include 'inc/header.php'; ?>

<section class="container">
    <div class="header-text">Select a subscription plan to continue watching</div>

    <?php if (!$selected_plan_key): ?>
        <div class="plan-container">
            <?php foreach ($plans as $key => $plan): ?>
                <div class="plan" style="background:<?= $plan[3] ?>;">
                    <h3 class="plan__title"><?= $plan[0] ?></h3>
                    <div class="plan__price">UGX <?= number_format($plan[1]) ?></div>
                    <div class="plan__desc"><?= $plan[2] ?></div>
                    <a href="?s=<?= $key ?>" class="plan-action-btn">Select Plan</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="plan-container">
            <div class="plan" style="background:<?= $plan[3] ?>; max-width:500px;">
                <h3 class="plan__title"><?= $plan[0] ?></h3>
                <div class="plan__price">UGX <?= number_format($plan[1]) ?></div>
                <div class="plan__desc"><?= $plan[2] ?></div>

                <?php if ($success_msg) echo "<p style='color:lime; font-weight:bold;'>$success_msg</p>"; ?>
                <?php if ($error_msg) echo "<p style='color:red; font-weight:bold;'>$error_msg</p>"; ?>

                <form method="post" action="">
                    <input type="text" name="phone" class="sign__input" value="<?= htmlspecialchars($user_phone) ?>" placeholder="Enter mobile money number" required>
                    <input type="number" name="amount" class="sign__input" value="<?= $plan[1] ?>" readonly>
                    <button type="submit" class="plan-action-btn">Subscribe / Pay Now</button>
                </form>

                <a href="pay" style="display:block; margin-top:15px; color:#ff6600; text-decoration:underline;">Change Plan</a>

                <div id="payment-status" style="margin-top:10px; font-weight:bold;"></div>
            </div>
        </div>
    <?php endif; ?>
</section>

<script>
<?php if ($success_msg): ?>
function checkPayment() {
    fetch('pay_money.php?check_payment=1')
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            document.getElementById('payment-status').innerText = "Payment received successfully! Redirecting...";
            setTimeout(() => { window.location.href = 'index.php'; }, 2000);
        } else {
            document.getElementById('payment-status').innerText = "Waiting for payment confirmation...";
        }
    })
    .catch(err => console.error(err));
}
setInterval(checkPayment, 5000);
<?php endif; ?>
</script>

<?php include 'inc/footer.php'; ?>
</body>
