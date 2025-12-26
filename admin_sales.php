<?php
include 'includes/db.php';
include 'includes/auth.php';
requireAdmin();

$sales = $conn->query("SELECT s.*, v.make, v.model, v.year, 
                       buyer.name as buyer_name, seller.name as seller_name 
                       FROM sales s 
                       JOIN vehicles v ON s.vehicle_id = v.id 
                       JOIN users buyer ON s.buyer_id = buyer.id 
                       JOIN users seller ON s.seller_id = seller.id 
                       ORDER BY s.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Sales - LAKI VEH</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="nav-logo">LAKI VEH - Admin</h1>
            <div class="nav-menu">
                <a href="admin_dashboard.php" class="nav-link">Admin Dashboard</a>
                <a href="admin_users.php" class="nav-link">Manage Users</a>
                <a href="admin_sales.php" class="nav-link active">Manage Sales</a>
                <a href="dashboard.php" class="nav-link">User Dashboard</a>
                <a href="logout.php" class="nav-link">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h2>Manage Sales</h2>
        </div>

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Vehicle</th>
                        <th>Buyer</th>
                        <th>Seller</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($sale = $sales->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $sale['id']; ?></td>
                            <td><?php echo htmlspecialchars($sale['make'] . ' ' . $sale['model'] . ' (' . $sale['year'] . ')'); ?></td>
                            <td><?php echo htmlspecialchars($sale['buyer_name']); ?></td>
                            <td><?php echo htmlspecialchars($sale['seller_name']); ?></td>
                            <td>$<?php echo number_format($sale['sale_price'], 2); ?></td>
                            <td><span class="status-badge status-<?php echo $sale['status']; ?>"><?php echo ucfirst($sale['status']); ?></span></td>
                            <td><?php echo date('M d, Y', strtotime($sale['created_at'])); ?></td>
                            <td>
                                <a href="admin_sale_details.php?id=<?php echo $sale['id']; ?>" class="btn btn-sm btn-primary">View Details</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

