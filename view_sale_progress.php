<?php
include 'includes/db.php';
include 'includes/auth.php';
requireLogin();

$sale_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Get sale details
$stmt = $conn->prepare("SELECT s.*, v.make, v.model, v.year, v.image_path, 
                      buyer.name as buyer_name, buyer.phone as buyer_phone, 
                      seller.name as seller_name, seller.phone as seller_phone 
                      FROM sales s 
                      JOIN vehicles v ON s.vehicle_id = v.id 
                      JOIN users buyer ON s.buyer_id = buyer.id 
                      JOIN users seller ON s.seller_id = seller.id 
                      WHERE s.id = ? 
                      AND (s.buyer_id = ? OR s.seller_id = ? OR ? = 'admin')");
$stmt->bind_param("iiis", $sale_id, $user_id, $user_id, $role);
$stmt->execute();
$result = $stmt->get_result();
$sale = $result->fetch_assoc();

if (!$sale) {
    header('Location: dashboard.php');
    exit();
}

// Get progress history
$progress_stmt = $conn->prepare("SELECT * FROM sales_progress WHERE sale_id = ? ORDER BY created_at ASC");
$progress_stmt->bind_param("i", $sale_id);
$progress_stmt->execute();
$progress = $progress_stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sale Progress - LAKI VEH</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="nav-logo">LAKI VEH</h1>
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-link">Dashboard</a>
                <?php if (isBuyer()): ?>
                    <a href="my_purchases.php" class="nav-link">My Purchases</a>
                <?php endif; ?>
                <a href="logout.php" class="nav-link">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="progress-card">
            <h2>Sale Progress</h2>
            
            <div class="sale-details">
                <h3><?php echo htmlspecialchars($sale['make'] . ' ' . $sale['model'] . ' (' . $sale['year'] . ')'); ?></h3>
                <p><strong>Buyer:</strong> <?php echo htmlspecialchars($sale['buyer_name']); ?></p>
                <p><strong>Seller:</strong> <?php echo htmlspecialchars($sale['seller_name']); ?></p>
                <p><strong>Price:</strong> $<?php echo number_format($sale['sale_price'], 2); ?></p>
                <p><strong>Status:</strong> <span class="status-badge status-<?php echo $sale['status']; ?>"><?php echo ucfirst($sale['status']); ?></span></p>
                
                <?php if ($role === 'buyer'): ?>
                    <div class="contact-section" style="margin-top: 15px; padding: 15px; background: #f5f5f5; border-radius: 5px;">
                        <h4 style="margin-bottom: 10px;">Contact Seller</h4>
                        <p style="margin: 5px 0;"><strong>Phone:</strong> <?php echo htmlspecialchars($sale['seller_phone']); ?></p>
                        <div class="contact-buttons" style="display: flex; gap: 10px; margin-top: 10px;">
                            <?php 
                            $phone = preg_replace('/[^0-9]/', '', $sale['seller_phone']);
                            $whatsapp_phone = $phone;
                            ?>
                            <a href="tel:<?php echo htmlspecialchars($sale['seller_phone']); ?>" class="btn btn-success" style="flex: 1; display: flex; align-items: center; justify-content: center; gap: 5px;">
                                <span>📞</span> Call Seller
                            </a>
                            <a href="https://wa.me/<?php echo $whatsapp_phone; ?>?text=Hello, regarding my purchase of <?php echo urlencode($sale['make'] . ' ' . $sale['model'] . ' (' . $sale['year'] . ')'); ?> on LAKI VEH" target="_blank" class="btn" style="flex: 1; display: flex; align-items: center; justify-content: center; gap: 5px; background-color: #25D366; color: white;">
                                <span>💬</span> WhatsApp
                            </a>
                        </div>
                    </div>
                <?php elseif ($role === 'seller'): ?>
                    <div class="contact-section" style="margin-top: 15px; padding: 15px; background: #f5f5f5; border-radius: 5px;">
                        <h4 style="margin-bottom: 10px;">Contact Buyer</h4>
                        <p style="margin: 5px 0;"><strong>Phone:</strong> <?php echo htmlspecialchars($sale['buyer_phone']); ?></p>
                        <div class="contact-buttons" style="display: flex; gap: 10px; margin-top: 10px;">
                            <?php 
                            $phone = preg_replace('/[^0-9]/', '', $sale['buyer_phone']);
                            $whatsapp_phone = $phone;
                            ?>
                            <a href="tel:<?php echo htmlspecialchars($sale['buyer_phone']); ?>" class="btn btn-success" style="flex: 1; display: flex; align-items: center; justify-content: center; gap: 5px;">
                                <span>📞</span> Call Buyer
                            </a>
                            <a href="https://wa.me/<?php echo $whatsapp_phone; ?>?text=Hello, regarding the sale of <?php echo urlencode($sale['make'] . ' ' . $sale['model'] . ' (' . $sale['year'] . ')'); ?> on LAKI VEH" target="_blank" class="btn" style="flex: 1; display: flex; align-items: center; justify-content: center; gap: 5px; background-color: #25D366; color: white;">
                                <span>💬</span> WhatsApp
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="progress-timeline">
                <h3>Progress Timeline</h3>
                <?php if ($progress->num_rows > 0): ?>
                    <?php while ($step = $progress->fetch_assoc()): ?>
                        <div class="timeline-item">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h4><?php echo htmlspecialchars($step['status']); ?></h4>
                                <p><?php echo htmlspecialchars($step['notes']); ?></p>
                                <small><?php echo date('M d, Y H:i', strtotime($step['created_at'])); ?></small>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>No progress updates yet.</p>
                <?php endif; ?>
            </div>
            
            <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>

