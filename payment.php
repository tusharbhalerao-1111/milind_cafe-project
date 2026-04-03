<?php
session_start();
include 'db.php';

$item = $_GET['item'] ?? 'Unknown';
$price = $_GET['price'] ?? 0;
$qty = $_GET['qty'] ?? 1;
$total = $price * $qty;

$upi_id = "9373491929@ybl";
$merchant_name = "Milind Cafe";
$order_id = 'MILIND_' . time() . '_' . rand(1000, 9999);

// Store order in session
$_SESSION['pending_order'] = [
    'order_id' => $order_id,
    'item' => $item,
    'price' => $price,
    'qty' => $qty,
    'total' => $total
];

// ✅ DIRECT UPI DEEP LINKS (WORK IMMEDIATELY - NO 404)
$phonepe_link = "phonepe://pay?pa=" . $upi_id . "&pn=" . urlencode($merchant_name) . "&am=" . $total . "&cu=INR&tn=" . urlencode($order_id);
$gpay_link = "tez://upi/pay?pa=" . $upi_id . "&pn=" . urlencode($merchant_name) . "&am=" . $total . "&cu=INR&tn=" . urlencode($order_id);
$paytm_link = "paytmmp://pay?pa=" . $upi_id . "&pn=" . urlencode($merchant_name) . "&am=" . $total . "&cu=INR&tn=" . urlencode($order_id);
$generic_upi_link = "upi://pay?pa=" . $upi_id . "&pn=" . urlencode($merchant_name) . "&am=" . $total . "&cu=INR&tn=" . urlencode($order_id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Milind Cafe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary: #ff6347; --dark: #2c3e50; }
        body { font-family: 'Segoe UI', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .payment-container { max-width: 600px; margin: 50px auto; }
        .card { background: rgba(255,255,255,0.95); border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        .navbar { background: var(--dark) !important; }
        .navbar-brand { color: var(--primary) !important; }
        
        /* Payment Buttons */
        .pay-btn { 
            height: 70px; border-radius: 15px; 
            font-size: 18px; font-weight: 600;
            border: none; color: white; text-decoration: none;
            display: flex; align-items: center; justify-content: center;
            gap: 12px; transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }
        .pay-btn:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.3); color: white !important; }
        .pay-btn:active { transform: translateY(-2px); }
        
        .phonepe-btn { background: linear-gradient(135deg, #667bff, #764ba2); }
        .gpay-btn { background: linear-gradient(135deg, #4285f4, #34a853); }
        .paytm-btn { background: linear-gradient(135deg, #00b140, #009900); }
        .upi-btn { background: linear-gradient(135deg, #ff6b6b, #ffa500); }
        .cod-btn { background: linear-gradient(135deg, #f093fb, #f5576c); }
        
        .payment-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 15px; margin: 20px 0; }
        .order-id { background: #17a2b8; color: white; padding: 8px 15px; border-radius: 25px; font-size: 14px; display: inline-block; }
        .amount-display { font-size: 2.5em; font-weight: bold; color: #28a745; }
        .modal-icon { font-size: 4em; }
        .payment-status { position: fixed; top: 20px; right: 20px; z-index: 9999; }
    </style>
</head>
<body>
    <!-- Payment Modal -->
    <div class="modal fade" id="paymentModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header border-0">
                    <h4 class="modal-title" id="modalTitle"><i class="fas fa-mobile-alt"></i> Opening Payment App</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center py-5">
                    <div id="modalIcon" class="modal-icon mb-4 text-primary">
                        <i class="fas fa-spinner fa-spin"></i>
                    </div>
                    <h3 id="modalMessage">Launching <span id="appName"></span>...</h3>
                    <p class="text-muted">Please complete payment of ₹<span id="modalAmount"><?php echo $total; ?></span></p>
                    <div class="mt-4">
                        <small>After payment, return here and click "Payment Done"</small>
                    </div>
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-success px-4" id="paymentDoneBtn">
                        <i class="fas fa-check"></i> Payment Done
                    </button>
                    <button type="button" class="btn btn-secondary" id="tryAgainBtn">
                        <i class="fas fa-redo"></i> Try Again
                    </button>
                </div>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fas fa-mug-hot"></i> Milind Cafe
            </a>
        </div>
    </nav>

    <div class="payment-container">
        <div class="card p-5">
            <!-- Order Summary -->
            <div class="text-center mb-4">
                <h2 class="mb-3"><i class="fas fa-credit-card text-primary"></i> Pay Now</h2>
                <div class="order-id mb-3">Order #<?php echo $order_id; ?></div>
                <div class="amount-display mb-2">₹<?php echo $total; ?></div>
                <p class="text-muted"><?php echo $item; ?> (x<?php echo $qty; ?>)</p>
            </div>

            <!-- Payment Methods -->
            <div class="payment-grid">
                <a href="<?php echo $phonepe_link; ?>" class="pay-btn phonepe-btn" target="_blank">
                    <i class="fab fa-phone fa-2x"></i>
                    <div>
                        <div>PhonePe</div>
                        <small>Direct Pay</small>
                    </div>
                </a>
                
                <a href="<?php echo $gpay_link; ?>" class="pay-btn gpay-btn" target="_blank">
                    <i class="fab fa-google-pay fa-2x"></i>
                    <div>
                        <div>Google Pay</div>
                        <small>GPay</small>
                    </div>
                </a>
                
                <a href="<?php echo $paytm_link; ?>" class="pay-btn paytm-btn" target="_blank">
                    <i class="fas fa-wallet fa-2x"></i>
                    <div>
                        <div>Paytm</div>
                        <small>Wallet</small>
                    </div>
                </a>
                
                <a href="<?php echo $generic_upi_link; ?>" class="pay-btn upi-btn" target="_blank">
                    <i class="fas fa-mobile-alt fa-2x"></i>
                    <div>
                        <div>Any UPI</div>
                        <small>Bhim/PhonePe/etc</small>
                    </div>
                </a>
            </div>

            <!-- COD Option -->
            <div class="text-center mt-4">
                <a href="#" class="btn cod-btn w-100" id="codBtn">
                    <i class="fas fa-money-bill-wave fa-2x"></i>
                    <div>Cash on Delivery</div>
                </a>
            </div>

            <!-- QR Code -->
            <div class="text-center mt-5">
                <p class="text-muted mb-3">OR Scan to Pay</p>
                <div style="background: white; padding: 20px; border-radius: 15px; display: inline-block;">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?php echo urlencode($generic_upi_link); ?>" 
                         alt="UPI QR" class="rounded shadow">
                    <p class="mt-2 small text-muted"><?php echo $upi_id; ?></p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const modal = new bootstrap.Modal(document.getElementById('paymentModal'));
        let currentApp = '';

        // Track all payment button clicks
        document.querySelectorAll('.pay-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                currentApp = this.querySelector('div').children[0].textContent;
                
                // Track payment attempt
                fetch('api/track_payment.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({
                        order_id: '<?php echo $order_id; ?>',
                        app: currentApp,
                        amount: <?php echo $total; ?>,
                        status: 'payment_initiated'
                    })
                });
            });
        });

        // COD Button
        document.getElementById('codBtn').addEventListener('click', function(e) {
            e.preventDefault();
            if(confirm('Confirm Cash on Delivery for ₹<?php echo $total; ?>?')) {
                placeOrder('COD');
            }
        });

        // Payment Done Button
        document.getElementById('paymentDoneBtn').addEventListener('click', function() {
            placeOrder(currentApp);
        });

        // Try Again Button
        document.getElementById('tryAgainBtn').addEventListener('click', function() {
            modal.hide();
            window.location.reload();
        });

        function placeOrder(paymentMethod) {
            const formData = {
                order_id: '<?php echo $order_id; ?>',
                payment_method: paymentMethod,
                item: '<?php echo addslashes($item); ?>',
                price: <?php echo $total; ?>,
                qty: <?php echo $qty; ?>
            };

            fetch('api/place_order.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                modal.hide();
                if(data.status === 'success') {
                    alert('🎉 Order confirmed! #' + data.order_id);
                    window.location.href = 'order_success.php?order_id=' + data.order_id;
                } else {
                    alert('❌ ' + data.message);
                }
            })
            .catch(error => {
                alert('❌ Connection error. Please try again.');
                console.error(error);
            });
        }
    </script>
</body>
</html>