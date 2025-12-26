<?php
include 'includes/db.php';
include 'includes/auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - LAKI VEH</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="nav-logo">LAKI VEH</h1>
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-link active">Dashboard</a>
                <?php if (isSeller() || isAdmin()): ?>
                    <?php
                    if (isSeller() && !isAdmin()) {
                        $seller_id = $_SESSION['user_id'];
                        $stmt = $conn->prepare("SELECT registration_fee_paid FROM users WHERE id = ?");
                        $stmt->bind_param("i", $seller_id);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        $seller_info = $result->fetch_assoc();
                        
                        if ($seller_info['registration_fee_paid'] === 'yes') {
                            echo '<a href="add_vehicle.php" class="nav-link">Add Vehicle</a>';
                            echo '<a href="my_vehicles.php" class="nav-link">My Vehicles</a>';
                        } else {
                            echo '<a href="seller_payment.php" class="nav-link">Pay Registration Fee</a>';
                        }
                    } else {
                        echo '<a href="add_vehicle.php" class="nav-link">Add Vehicle</a>';
                        echo '<a href="my_vehicles.php" class="nav-link">My Vehicles</a>';
                    }
                    ?>
                <?php endif; ?>
                <?php if (isBuyer()): ?>
                    <a href="browse_vehicles.php" class="nav-link">Browse Vehicles</a>
                    <a href="my_purchases.php" class="nav-link">My Purchases</a>
                <?php endif; ?>
                <?php if (isAdmin()): ?>
                    <a href="admin_dashboard.php" class="nav-link">Admin Panel</a>
                <?php endif; ?>
                <a href="logout.php" class="nav-link">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="dashboard-header">
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h2>
            <p>Role: <?php echo ucfirst($_SESSION['role']); ?></p>
        </div>

        <?php if (isSeller() && !isAdmin()): ?>
            <?php
            $seller_id = $_SESSION['user_id'];
            $stmt = $conn->prepare("SELECT registration_fee_paid FROM users WHERE id = ?");
            $stmt->bind_param("i", $seller_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $seller_info = $result->fetch_assoc();
            
            if ($seller_info['registration_fee_paid'] !== 'yes'):
            ?>
                <div class="alert alert-warning" style="margin-bottom: 20px;">
                    <h3>Registration Fee Required</h3>
                    <p>You need to pay the registration fee before you can upload vehicles.</p>
                    <a href="seller_payment.php" class="btn btn-primary">Pay Registration Fee</a>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="dashboard-stats">
            <?php if (isSeller() || isAdmin()): ?>
                <?php
                $seller_id = $_SESSION['user_id'];
                $stmt = $conn->prepare("SELECT COUNT(*) as count FROM vehicles WHERE seller_id = ?");
                $stmt->bind_param("i", $seller_id);
                $stmt->execute();
                $vehicles_count = $stmt->get_result()->fetch_assoc()['count'];
                
                $stmt = $conn->prepare("SELECT COUNT(*) as count FROM sales WHERE seller_id = ?");
                $stmt->bind_param("i", $seller_id);
                $stmt->execute();
                $sales_count = $stmt->get_result()->fetch_assoc()['count'];
                
                $stmt = $conn->prepare("SELECT COUNT(*) as count FROM sales WHERE seller_id = ? AND status = 'pending'");
                $stmt->bind_param("i", $seller_id);
                $stmt->execute();
                $pending_sales = $stmt->get_result()->fetch_assoc()['count'];
                ?>
                <div class="stat-card">
                    <h3><?php echo $vehicles_count; ?></h3>
                    <p>My Vehicles</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $sales_count; ?></h3>
                    <p>Total Sales</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $pending_sales; ?></h3>
                    <p>Pending Sales</p>
                </div>
            <?php endif; ?>

            <?php if (isBuyer()): ?>
                <?php
                $buyer_id = $_SESSION['user_id'];
                $stmt = $conn->prepare("SELECT COUNT(*) as count FROM sales WHERE buyer_id = ?");
                $stmt->bind_param("i", $buyer_id);
                $stmt->execute();
                $purchases_count = $stmt->get_result()->fetch_assoc()['count'];
                
                $stmt = $conn->prepare("SELECT COUNT(*) as count FROM sales WHERE buyer_id = ? AND status = 'pending'");
                $stmt->bind_param("i", $buyer_id);
                $stmt->execute();
                $pending_purchases = $stmt->get_result()->fetch_assoc()['count'];
                ?>
                <div class="stat-card">
                    <h3><?php echo $purchases_count; ?></h3>
                    <p>My Purchases</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $pending_purchases; ?></h3>
                    <p>Pending Purchases</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="dashboard-section">
            <h3>Recent Activity</h3>
            <div class="activity-list">
                <?php
                $user_id = $_SESSION['user_id'];
                $role = $_SESSION['role'];
                
                if ($role === 'seller') {
                    $stmt = $conn->prepare("SELECT s.*, v.make, v.model, v.year, u.name as buyer_name 
                              FROM sales s 
                              JOIN vehicles v ON s.vehicle_id = v.id 
                              JOIN users u ON s.buyer_id = u.id 
                              WHERE s.seller_id = ? 
                              ORDER BY s.created_at DESC LIMIT 5");
                    $stmt->bind_param("i", $user_id);
                } else {
                    $stmt = $conn->prepare("SELECT s.*, v.make, v.model, v.year, u.name as seller_name 
                              FROM sales s 
                              JOIN vehicles v ON s.vehicle_id = v.id 
                              JOIN users u ON s.seller_id = u.id 
                              WHERE s.buyer_id = ? 
                              ORDER BY s.created_at DESC LIMIT 5");
                    $stmt->bind_param("i", $user_id);
                }
                
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<div class="activity-item">';
                        echo '<div class="activity-info">';
                        echo '<strong>' . htmlspecialchars($row['make'] . ' ' . $row['model'] . ' (' . $row['year'] . ')') . '</strong>';
                        if ($role === 'seller') {
                            echo '<p>Buyer: ' . htmlspecialchars($row['buyer_name']) . '</p>';
                        } else {
                            echo '<p>Seller: ' . htmlspecialchars($row['seller_name']) . '</p>';
                        }
                        echo '<p>Price: $' . number_format($row['sale_price'], 2) . '</p>';
                        echo '</div>';
                        echo '<span class="status-badge status-' . $row['status'] . '">' . ucfirst($row['status']) . '</span>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>No recent activity.</p>';
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>

