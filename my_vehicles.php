<?php
include 'includes/db.php';
include 'includes/auth.php';
requireSeller();

$seller_id = $_SESSION['user_id'];

// Check if seller has paid registration fee
$stmt = $conn->prepare("SELECT registration_fee_paid FROM users WHERE id = ?");
$stmt->bind_param("i", $seller_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user['registration_fee_paid'] !== 'yes') {
    header('Location: seller_payment.php');
    exit();
}
$stmt = $conn->prepare("SELECT * FROM vehicles WHERE seller_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $seller_id);
$stmt->execute();
$vehicles = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Vehicles - LAKI VEH</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="nav-logo">LAKI VEH</h1>
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-link">Dashboard</a>
                <a href="add_vehicle.php" class="nav-link">Add Vehicle</a>
                <a href="my_vehicles.php" class="nav-link active">My Vehicles</a>
                <a href="logout.php" class="nav-link">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h2>My Vehicles</h2>
            <a href="add_vehicle.php" class="btn btn-primary">Add New Vehicle</a>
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
                            <?php if ($vehicle['color']): ?>
                                <p class="vehicle-details">Color: <?php echo htmlspecialchars($vehicle['color']); ?></p>
                            <?php endif; ?>
                            <span class="status-badge status-<?php echo $vehicle['status']; ?>"><?php echo ucfirst($vehicle['status']); ?></span>
                            <?php 
                            $approval_status = $vehicle['approval_status'] ?? 'pending';
                            if ($approval_status === 'pending'): ?>
                                <span class="status-badge status-warning">Pending Approval</span>
                            <?php elseif ($approval_status === 'rejected'): ?>
                                <span class="status-badge status-danger">Rejected</span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No vehicles added yet. <a href="add_vehicle.php">Add your first vehicle</a></p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

