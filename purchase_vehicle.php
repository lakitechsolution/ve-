<?php
include 'includes/db.php';
include 'includes/auth.php';
requireLogin();

if (!isBuyer() && !isAdmin()) {
    header('Location: dashboard.php');
    exit();
}

$vehicle_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare("SELECT v.*, u.name as seller_name, u.phone as seller_phone, u.email as seller_email FROM vehicles v JOIN users u ON v.seller_id = u.id WHERE v.id = ? AND v.status = 'available'");
$stmt->bind_param("i", $vehicle_id);
$stmt->execute();
$result = $stmt->get_result();
$vehicle = $result->fetch_assoc();

if (!$vehicle) {
    header('Location: browse_vehicles.php');
    exit();
}

$error = '';
$success = '';

if (isset($_POST['purchase'])) {
    $buyer_id = $_SESSION['user_id'];
    $sale_price = $_POST['sale_price'];
    $seller_id = $vehicle['seller_id'];
    
    // Check if buyer is not the seller
    if ($buyer_id == $seller_id) {
        $error = "You cannot purchase your own vehicle!";
    } else {
        // Start transaction
        $conn->begin_transaction();
        
        try {
            // Create sale record
            $stmt = $conn->prepare("INSERT INTO sales (vehicle_id, buyer_id, seller_id, sale_price) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iiid", $vehicle_id, $buyer_id, $seller_id, $sale_price);
            $stmt->execute();
            $sale_id = $conn->insert_id;
            
            // Update vehicle status
            $update_stmt = $conn->prepare("UPDATE vehicles SET status = 'pending' WHERE id = ?");
            $update_stmt->bind_param("i", $vehicle_id);
            $update_stmt->execute();
            
            // Create initial progress entry
            $progress_stmt = $conn->prepare("INSERT INTO sales_progress (sale_id, status, notes) VALUES (?, 'pending', 'Purchase request submitted')");
            $progress_stmt->bind_param("i", $sale_id);
            $progress_stmt->execute();
            
            $conn->commit();
            $success = "Purchase request submitted successfully! Waiting for admin approval.";
        } catch (Exception $e) {
            $conn->rollback();
            $error = "Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Vehicle Details - LAKI VEH</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="nav-logo">LAKI VEH</h1>
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-link">Dashboard</a>
                <a href="browse_vehicles.php" class="nav-link">Browse Vehicles</a>
                <a href="my_purchases.php" class="nav-link">My Purchases</a>
                <a href="logout.php" class="nav-link">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="form-card">
            <h2>Vehicle Details</h2>
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <div class="vehicle-details-card">
                <h3><?php echo htmlspecialchars($vehicle['make'] . ' ' . $vehicle['model']); ?></h3>
                <p><strong>Year:</strong> <?php echo $vehicle['year']; ?></p>
                <p><strong>Price:</strong> $<?php echo number_format($vehicle['price'], 2); ?></p>
                <p><strong>Mileage:</strong> <?php echo number_format($vehicle['mileage']); ?> miles</p>
                <p><strong>Color:</strong> <?php echo htmlspecialchars($vehicle['color'] ?: 'N/A'); ?></p>
                <p><strong>Seller:</strong> <?php echo htmlspecialchars($vehicle['seller_name']); ?></p>
                <?php if ($vehicle['description']): ?>
                    <p><strong>Description:</strong> <?php echo htmlspecialchars($vehicle['description']); ?></p>
                <?php endif; ?>
                
                <div class="seller-contact-section" style="margin-top: 20px; padding: 15px; background: #f5f5f5; border-radius: 5px;">
                    <h4 style="margin-bottom: 10px;">Contact Seller</h4>
                    <p style="margin: 5px 0;"><strong>Phone:</strong> <?php echo htmlspecialchars($vehicle['seller_phone']); ?></p>
                    <?php if ($vehicle['seller_email']): ?>
                        <p style="margin: 5px 0;"><strong>Email:</strong> <?php echo htmlspecialchars($vehicle['seller_email']); ?></p>
                    <?php endif; ?>
                    <div class="seller-contact-buttons" style="display: flex; gap: 10px; margin-top: 15px;">
                        <?php 
                        $phone = preg_replace('/[^0-9]/', '', $vehicle['seller_phone']); // Remove non-numeric characters
                        $whatsapp_phone = $phone; // WhatsApp format
                        ?>
                        <a href="tel:<?php echo htmlspecialchars($vehicle['seller_phone']); ?>" class="btn btn-success" style="flex: 1; display: flex; align-items: center; justify-content: center; gap: 5px;">
                            <span>📞</span> Call Seller
                        </a>
                        <a href="https://wa.me/<?php echo $whatsapp_phone; ?>?text=Hello, I'm interested in your <?php echo urlencode($vehicle['make'] . ' ' . $vehicle['model'] . ' (' . $vehicle['year'] . ')'); ?> listed on LAKI VEH. Price: $<?php echo number_format($vehicle['price'], 2); ?>" target="_blank" class="btn" style="flex: 1; display: flex; align-items: center; justify-content: center; gap: 5px; background-color: #25D366; color: white;">
                            <span>💬</span> WhatsApp
                        </a>
                    </div>
                </div>
            </div>
            
            <form method="post" class="purchase-form">
                <div class="form-group">
                    <label>Purchase Price ($) *</label>
                    <input type="number" name="sale_price" step="0.01" min="0" value="<?php echo $vehicle['price']; ?>" required>
                    <small>You can negotiate the price</small>
                </div>
                <button type="submit" name="purchase" class="btn btn-primary">Submit Purchase Request</button>
                <a href="browse_vehicles.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>

