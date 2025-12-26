<?php
include 'includes/db.php';
include 'includes/auth.php';
requireLogin();

$search = isset($_GET['search']) ? $_GET['search'] : '';
if ($search) {
    $search_term = "%" . $conn->real_escape_string($search) . "%";
    $stmt = $conn->prepare("SELECT v.*, u.name as seller_name, u.phone as seller_phone FROM vehicles v JOIN users u ON v.seller_id = u.id WHERE v.status = 'available' AND (COALESCE(v.approval_status, 'approved') = 'approved') AND (v.make LIKE ? OR v.model LIKE ? OR v.description LIKE ?) ORDER BY v.created_at DESC");
    $stmt->bind_param("sss", $search_term, $search_term, $search_term);
    $stmt->execute();
    $vehicles = $stmt->get_result();
} else {
    $vehicles = $conn->query("SELECT v.*, u.name as seller_name, u.phone as seller_phone FROM vehicles v JOIN users u ON v.seller_id = u.id WHERE v.status = 'available' AND (COALESCE(v.approval_status, 'approved') = 'approved') ORDER BY v.created_at DESC");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Vehicles - LAKI VEH</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="nav-logo">LAKI VEH</h1>
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-link">Dashboard</a>
                <a href="browse_vehicles.php" class="nav-link active">Browse Vehicles</a>
                <a href="my_purchases.php" class="nav-link">My Purchases</a>
                <a href="logout.php" class="nav-link">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h2>Browse Available Vehicles</h2>
            <form method="get" class="search-form">
                <input type="text" name="search" placeholder="Search vehicles..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
        </div>

        <div class="vehicles-grid">
            <?php if ($vehicles->num_rows > 0): ?>
                <?php while ($vehicle = $vehicles->fetch_assoc()): ?>
                    <div class="vehicle-card">
                        <?php if ($vehicle['image_path']): ?>
                            <img src="<?php echo htmlspecialchars($vehicle['image_path']); ?>" alt="Vehicle Image" class="vehicle-image">
                        <?php else: ?>
                            <div class="vehicle-image-placeholder">No Image</div>
                        <?php endif; ?>
                        <div class="vehicle-info">
                            <h3><?php echo htmlspecialchars($vehicle['make'] . ' ' . $vehicle['model']); ?></h3>
                            <p class="vehicle-year"><?php echo $vehicle['year']; ?></p>
                            <p class="vehicle-price">$<?php echo number_format($vehicle['price'], 2); ?></p>
                            <p class="vehicle-details">Mileage: <?php echo number_format($vehicle['mileage']); ?> miles</p>
                            <p class="vehicle-details">Seller: <?php echo htmlspecialchars($vehicle['seller_name']); ?></p>
                            <?php if ($vehicle['description']): ?>
                                <p class="vehicle-description"><?php echo htmlspecialchars(substr($vehicle['description'], 0, 100)); ?>...</p>
                            <?php endif; ?>
                            <div class="vehicle-actions" style="display: flex; flex-direction: column; gap: 10px; margin-top: 10px;">
                                <a href="purchase_vehicle.php?id=<?php echo $vehicle['id']; ?>" class="btn btn-primary btn-block">View Details</a>
                                <div class="seller-contact-buttons" style="display: flex; gap: 10px;">
                                    <?php 
                                    $phone = preg_replace('/[^0-9]/', '', $vehicle['seller_phone']); // Remove non-numeric characters
                                    $whatsapp_phone = $phone; // WhatsApp format (country code + number, no + or spaces)
                                    ?>
                                    <a href="tel:<?php echo htmlspecialchars($vehicle['seller_phone']); ?>" class="btn btn-success" style="flex: 1; display: flex; align-items: center; justify-content: center; gap: 5px;">
                                        <span>📞</span> Call
                                    </a>
                                    <a href="https://wa.me/<?php echo $whatsapp_phone; ?>?text=Hello, I'm interested in your <?php echo urlencode($vehicle['make'] . ' ' . $vehicle['model']); ?> listed on LAKI VEH" target="_blank" class="btn" style="flex: 1; display: flex; align-items: center; justify-content: center; gap: 5px; background-color: #25D366; color: white;">
                                        <span>💬</span> WhatsApp
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No vehicles available at the moment.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

