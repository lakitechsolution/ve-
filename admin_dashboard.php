<?php
include 'includes/db.php';
include 'includes/auth.php';
requireAdmin();

// Get statistics
$total_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE role != 'admin'")->fetch_assoc()['count'];
$pending_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE status = 'pending'")->fetch_assoc()['count'];
$total_vehicles = $conn->query("SELECT COUNT(*) as count FROM vehicles")->fetch_assoc()['count'];
$pending_vehicles = $conn->query("SELECT COUNT(*) as count FROM vehicles WHERE approval_status = 'pending' OR approval_status IS NULL")->fetch_assoc()['count'];
$pending_sales = $conn->query("SELECT COUNT(*) as count FROM sales WHERE status = 'pending'")->fetch_assoc()['count'];
$total_sales = $conn->query("SELECT COUNT(*) as count FROM sales")->fetch_assoc()['count'];
$revenue = $conn->query("SELECT SUM(sale_price) as total FROM sales WHERE status = 'approved' OR status = 'completed'")->fetch_assoc()['total'] ?: 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - LAKI VEH</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="nav-logo">LAKI VEH - Admin</h1>
            <div class="nav-menu">
                <a href="admin_dashboard.php" class="nav-link active">Admin Dashboard</a>
                <a href="admin_users.php" class="nav-link">Manage Users</a>
                <a href="admin_vehicles.php" class="nav-link">Manage Vehicles</a>
                <a href="admin_sales.php" class="nav-link">Manage Sales</a>
                <a href="dashboard.php" class="nav-link">User Dashboard</a>
                <a href="logout.php" class="nav-link">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="dashboard-header">
            <h2>Admin Dashboard</h2>
            <p>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</p>
        </div>

        <div class="dashboard-stats">
            <div class="stat-card stat-primary">
                <h3><?php echo $total_users; ?></h3>
                <p>Total Users</p>
            </div>
            <div class="stat-card stat-warning">
                <h3><?php echo $pending_users; ?></h3>
                <p>Pending Approvals</p>
            </div>
            <div class="stat-card stat-info">
                <h3><?php echo $total_vehicles; ?></h3>
                <p>Total Vehicles</p>
            </div>
            <div class="stat-card stat-warning">
                <h3><?php echo $pending_vehicles; ?></h3>
                <p>Pending Vehicle Approvals</p>
            </div>
            <div class="stat-card stat-danger">
                <h3><?php echo $pending_sales; ?></h3>
                <p>Pending Sales</p>
            </div>
            <div class="stat-card stat-success">
                <h3><?php echo $total_sales; ?></h3>
                <p>Total Sales</p>
            </div>
            <div class="stat-card stat-primary">
                <h3>$<?php echo number_format($revenue, 2); ?></h3>
                <p>Total Revenue</p>
            </div>
        </div>

        <div class="dashboard-section">
            <h3>Quick Actions</h3>
            <div class="quick-actions">
                <a href="admin_users.php" class="action-card">
                    <h4>Manage Users</h4>
                    <p>Approve, suspend, or manage user accounts</p>
                </a>
                <a href="admin_vehicles.php" class="action-card">
                    <h4>Manage Vehicles</h4>
                    <p>Approve or reject vehicle listings</p>
                </a>
                <a href="admin_sales.php" class="action-card">
                    <h4>Manage Sales</h4>
                    <p>Approve or reject sales transactions</p>
                </a>
            </div>
        </div>

        <div class="dashboard-section">
            <h3>Recent Pending Sales</h3>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Vehicle</th>
                            <th>Buyer</th>
                            <th>Seller</th>
                            <th>Price</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $recent_sales = $conn->query("SELECT s.*, v.make, v.model, v.year, 
                                                       buyer.name as buyer_name, seller.name as seller_name 
                                                       FROM sales s 
                                                       JOIN vehicles v ON s.vehicle_id = v.id 
                                                       JOIN users buyer ON s.buyer_id = buyer.id 
                                                       JOIN users seller ON s.seller_id = seller.id 
                                                       WHERE s.status = 'pending' 
                                                       ORDER BY s.created_at DESC LIMIT 5");
                        if ($recent_sales->num_rows > 0) {
                            while ($sale = $recent_sales->fetch_assoc()) {
                                echo '<tr>';
                                echo '<td>' . htmlspecialchars($sale['make'] . ' ' . $sale['model'] . ' (' . $sale['year'] . ')') . '</td>';
                                echo '<td>' . htmlspecialchars($sale['buyer_name']) . '</td>';
                                echo '<td>' . htmlspecialchars($sale['seller_name']) . '</td>';
                                echo '<td>$' . number_format($sale['sale_price'], 2) . '</td>';
                                echo '<td>' . date('M d, Y', strtotime($sale['created_at'])) . '</td>';
                                echo '<td><a href="admin_sale_details.php?id=' . $sale['id'] . '" class="btn btn-sm btn-primary">Review</a></td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr><td colspan="6">No pending sales</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <a href="admin_sales.php" class="btn btn-primary">View All Sales</a>
        </div>
    </div>
</body>
</html>

