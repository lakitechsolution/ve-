<?php
include 'includes/db.php';
include 'includes/auth.php';
requireLogin();

$buyer_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT s.*, v.make, v.model, v.year, v.image_path, u.name as seller_name, u.phone as seller_phone 
                           FROM sales s 
                           JOIN vehicles v ON s.vehicle_id = v.id 
                           JOIN users u ON s.seller_id = u.id 
                           WHERE s.buyer_id = ? 
                           ORDER BY s.created_at DESC");
$stmt->bind_param("i", $buyer_id);
$stmt->execute();
$purchases = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Purchases - LAKI VEH</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="nav-logo">LAKI VEH</h1>
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-link">Dashboard</a>
                <a href="browse_vehicles.php" class="nav-link">Browse Vehicles</a>
                <a href="my_purchases.php" class="nav-link active">My Purchases</a>
                <a href="logout.php" class="nav-link">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h2>My Purchases</h2>
        </div>

        <div class="purchases-list">
            <?php if ($purchases->num_rows > 0): ?>
                <?php while ($purchase = $purchases->fetch_assoc()): ?>
                    <div class="purchase-card">
                        <div class="purchase-image">
                            <?php if ($purchase['image_path']): ?>
                                <img src="<?php echo htmlspecialchars($purchase['image_path']); ?>" alt="Vehicle Image">
                            <?php else: ?>
                                <div class="vehicle-image-placeholder">No Image</div>
                            <?php endif; ?>
                        </div>
                        <div class="purchase-info">
                            <h3><?php echo htmlspecialchars($purchase['make'] . ' ' . $purchase['model'] . ' (' . $purchase['year'] . ')'); ?></h3>
                            <p><strong>Seller:</strong> <?php echo htmlspecialchars($purchase['seller_name']); ?></p>
                            <p><strong>Purchase Price:</strong> $<?php echo number_format($purchase['sale_price'], 2); ?></p>
                            <p><strong>Date:</strong> <?php echo date('M d, Y', strtotime($purchase['created_at'])); ?></p>
                            <span class="status-badge status-<?php echo $purchase['status']; ?>"><?php echo ucfirst($purchase['status']); ?></span>
                            <div style="display: flex; gap: 10px; margin-top: 10px; flex-wrap: wrap;">
                                <a href="view_sale_progress.php?id=<?php echo $purchase['id']; ?>" class="btn btn-primary btn-sm">View Progress</a>
                                <?php 
                                $phone = preg_replace('/[^0-9]/', '', $purchase['seller_phone']); // Remove non-numeric characters
                                $whatsapp_phone = $phone; // WhatsApp format
                                ?>
                                <a href="tel:<?php echo htmlspecialchars($purchase['seller_phone']); ?>" class="btn btn-success btn-sm" style="display: inline-flex; align-items: center; gap: 5px;">
                                    <span>📞</span> Call
                                </a>
                                <a href="https://wa.me/<?php echo $whatsapp_phone; ?>?text=Hello, regarding my purchase of <?php echo urlencode($purchase['make'] . ' ' . $purchase['model'] . ' (' . $purchase['year'] . ')'); ?> on LAKI VEH" target="_blank" class="btn btn-sm" style="display: inline-flex; align-items: center; gap: 5px; background-color: #25D366; color: white;">
                                    <span>💬</span> WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No purchases yet. <a href="browse_vehicles.php">Browse vehicles</a> to make a purchase.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

