<?php
include 'includes/db.php';
include 'includes/auth.php';
requireLogin();

// Only sellers can access this page
if (!isSeller() && !isAdmin()) {
    header('Location: dashboard.php');
    exit();
}

$seller_id = $_SESSION['user_id'];
$registration_fee = 5000; // Registration fee amount (can be configured)

// Check if seller has already paid
$stmt = $conn->prepare("SELECT registration_fee_paid FROM users WHERE id = ?");
$stmt->bind_param("i", $seller_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$error = '';
$success = '';

// Handle payment submission (simulated payment - in production, integrate with payment gateway)
if (isset($_POST['process_payment'])) {
    $payment_method = $_POST['payment_method'];
    $transaction_id = $_POST['transaction_id'] ?? '';
    
    if (empty($transaction_id)) {
        $transaction_id = 'TXN-' . time() . '-' . $seller_id;
    }
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Record payment
        $stmt = $conn->prepare("INSERT INTO seller_payments (seller_id, amount, payment_method, transaction_id, payment_status) VALUES (?, ?, ?, ?, 'completed')");
        $stmt->bind_param("idss", $seller_id, $registration_fee, $payment_method, $transaction_id);
        $stmt->execute();
        
        // Update user payment status
        $stmt = $conn->prepare("UPDATE users SET registration_fee_paid = 'yes' WHERE id = ?");
        $stmt->bind_param("i", $seller_id);
        $stmt->execute();
        
        // Update session
        $_SESSION['registration_fee_paid'] = 'yes';
        
        $conn->commit();
        $success = "Payment successful! You can now upload vehicles.";
        header('Location: seller_payment.php?success=1');
        exit();
    } catch (Exception $e) {
        $conn->rollback();
        $error = "Payment failed: " . $e->getMessage();
    }
}

// Get payment history
$stmt = $conn->prepare("SELECT * FROM seller_payments WHERE seller_id = ? ORDER BY payment_date DESC");
$stmt->bind_param("i", $seller_id);
$stmt->execute();
$payment_history = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Registration Payment - LAKI VEH</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="nav-logo">LAKI VEH</h1>
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-link">Dashboard</a>
                <a href="seller_payment.php" class="nav-link active">Registration Payment</a>
                <?php if ($user['registration_fee_paid'] === 'yes'): ?>
                    <a href="add_vehicle.php" class="nav-link">Add Vehicle</a>
                    <a href="my_vehicles.php" class="nav-link">My Vehicles</a>
                <?php endif; ?>
                <a href="logout.php" class="nav-link">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="form-card">
            <h2>Seller Registration Payment</h2>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">Payment successful! You can now upload vehicles.</div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($user['registration_fee_paid'] === 'yes'): ?>
                <div class="alert alert-success">
                    <h3>✓ Registration Fee Paid</h3>
                    <p>You have successfully paid the registration fee. You can now upload vehicles.</p>
                    <a href="add_vehicle.php" class="btn btn-primary">Add Vehicle</a>
                </div>
            <?php else: ?>
                <div class="payment-info">
                    <div class="alert alert-warning">
                        <h3>Registration Fee Required</h3>
                        <p>To upload vehicles on our platform, you need to pay a one-time registration fee.</p>
                        <p><strong>Registration Fee: Ksh <?php echo number_format($registration_fee, 2); ?></strong></p>
                    </div>
                    
                    <form method="post" class="payment-form">
                        <div class="form-group">
                            <label>Payment Method *</label>
                            <select name="payment_method" required>
                                <option value="">Select Payment Method</option>
                                <option value="M-Pesa">M-Pesa</option>
                                <option value="Bank Transfer">Bank Transfer</option>
                                <option value="Cash">Cash Deposit</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Transaction ID / Reference Number</label>
                            <input type="text" name="transaction_id" placeholder="Enter transaction ID or reference number">
                            <small>Leave blank to auto-generate</small>
                        </div>
                        
                        <div class="payment-instructions">
                            <h4>Payment Instructions:</h4>
                            <ul>
                                <li><strong>M-Pesa:</strong> Send Ksh <?php echo number_format($registration_fee, 2); ?> to Paybill: 123456, Account: Your Username</li>
                                <li><strong>Bank Transfer:</strong> Account: 1234567890, Bank: LAKI VEH Bank, Reference: Your Username</li>
                                <li><strong>Cash Deposit:</strong> Visit our office with your username</li>
                            </ul>
                            <p><strong>Note:</strong> After payment, enter your transaction ID above and submit. Admin will verify and activate your account.</p>
                        </div>
                        
                        <button type="submit" name="process_payment" class="btn btn-primary btn-lg">Submit Payment</button>
                    </form>
                </div>
            <?php endif; ?>
            
            <div class="payment-history" style="margin-top: 30px;">
                <h3>Payment History</h3>
                <?php if ($payment_history->num_rows > 0): ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Transaction ID</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($payment = $payment_history->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo date('M d, Y H:i', strtotime($payment['payment_date'])); ?></td>
                                    <td>Ksh <?php echo number_format($payment['amount'], 2); ?></td>
                                    <td><?php echo htmlspecialchars($payment['payment_method']); ?></td>
                                    <td><?php echo htmlspecialchars($payment['transaction_id']); ?></td>
                                    <td><span class="status-badge status-<?php echo $payment['payment_status']; ?>"><?php echo ucfirst($payment['payment_status']); ?></span></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No payment history found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>

