<?php
include 'includes/db.php';
include 'includes/auth.php';
requireAdmin();

$message = '';

if (isset($_GET['action']) && isset($_GET['id'])) {
    $vehicle_id = intval($_GET['id']);
    $action = $_GET['action'];
    
    if ($action === 'approve') {
        $stmt = $conn->prepare("UPDATE vehicles SET approval_status = 'approved' WHERE id = ?");
        $stmt->bind_param("i", $vehicle_id);
        $stmt->execute();
        $message = "Vehicle approved successfully!";
    } elseif ($action === 'reject') {
        $stmt = $conn->prepare("UPDATE vehicles SET approval_status = 'rejected' WHERE id = ?");
        $stmt->bind_param("i", $vehicle_id);
        $stmt->execute();
        $message = "Vehicle rejected successfully!";
    } elseif ($action === 'pending') {
        $stmt = $conn->prepare("UPDATE vehicles SET approval_status = 'pending' WHERE id = ?");
        $stmt->bind_param("i", $vehicle_id);
        $stmt->execute();
        $message = "Vehicle status reset to pending!";
    }
}

$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

if ($filter === 'pending') {
    $vehicles = $conn->query("SELECT v.*, u.name as seller_name, u.email as seller_email 
                              FROM vehicles v 
                              JOIN users u ON v.seller_id = u.id 
                              WHERE v.approval_status = 'pending' 
                              ORDER BY v.created_at DESC");
} elseif ($filter === 'approved') {
    $vehicles = $conn->query("SELECT v.*, u.name as seller_name, u.email as seller_email 
                              FROM vehicles v 
                              JOIN users u ON v.seller_id = u.id 
                              WHERE v.approval_status = 'approved' 
                              ORDER BY v.created_at DESC");
} elseif ($filter === 'rejected') {
    $vehicles = $conn->query("SELECT v.*, u.name as seller_name, u.email as seller_email 
                              FROM vehicles v 
                              JOIN users u ON v.seller_id = u.id 
                              WHERE v.approval_status = 'rejected' 
                              ORDER BY v.created_at DESC");
} else {
    $vehicles = $conn->query("SELECT v.*, u.name as seller_name, u.email as seller_email 
                              FROM vehicles v 
                              JOIN users u ON v.seller_id = u.id 
                              ORDER BY v.created_at DESC");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Vehicles - LAKI VEH</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="nav-logo">LAKI VEH - Admin</h1>
            <div class="nav-menu">
                <a href="admin_dashboard.php" class="nav-link">Admin Dashboard</a>
                <a href="admin_users.php" class="nav-link">Manage Users</a>
                <a href="admin_vehicles.php" class="nav-link active">Manage Vehicles</a>
                <a href="admin_sales.php" class="nav-link">Manage Sales</a>
                <a href="dashboard.php" class="nav-link">User Dashboard</a>
                <a href="logout.php" class="nav-link">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h2>Manage Vehicles</h2>
            <div class="filter-buttons">
                <a href="?filter=all" class="btn btn-sm <?php echo $filter === 'all' ? 'btn-primary' : 'btn-secondary'; ?>">All</a>
                <a href="?filter=pending" class="btn btn-sm <?php echo $filter === 'pending' ? 'btn-primary' : 'btn-secondary'; ?>">Pending</a>
                <a href="?filter=approved" class="btn btn-sm <?php echo $filter === 'approved' ? 'btn-primary' : 'btn-secondary'; ?>">Approved</a>
                <a href="?filter=rejected" class="btn btn-sm <?php echo $filter === 'rejected' ? 'btn-primary' : 'btn-secondary'; ?>">Rejected</a>
            </div>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Vehicle</th>
                        <th>Year</th>
                        <th>Price</th>
                        <th>Mileage</th>
                        <th>Seller</th>
                        <th>Status</th>
                        <th>Approval</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($vehicles->num_rows > 0): ?>
                        <?php while ($vehicle = $vehicles->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $vehicle['id']; ?></td>
                                <td>
                                    <?php if ($vehicle['image_path']): ?>
                                        <img src="<?php echo htmlspecialchars($vehicle['image_path']); ?>" alt="Vehicle" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                                    <?php else: ?>
                                        <div style="width: 60px; height: 60px; background: #ddd; border-radius: 4px; display: flex; align-items: center; justify-content: center;">No Image</div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($vehicle['make'] . ' ' . $vehicle['model']); ?></strong>
                                    <?php if ($vehicle['color']): ?>
                                        <br><small>Color: <?php echo htmlspecialchars($vehicle['color']); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $vehicle['year']; ?></td>
                                <td>$<?php echo number_format($vehicle['price'], 2); ?></td>
                                <td><?php echo number_format($vehicle['mileage']); ?> miles</td>
                                <td>
                                    <?php echo htmlspecialchars($vehicle['seller_name']); ?>
                                    <br><small><?php echo htmlspecialchars($vehicle['seller_email']); ?></small>
                                </td>
                                <td><span class="status-badge status-<?php echo $vehicle['status']; ?>"><?php echo ucfirst($vehicle['status']); ?></span></td>
                                <td>
                                    <span class="status-badge status-<?php echo $vehicle['approval_status'] ?? 'pending'; ?>">
                                        <?php echo ucfirst($vehicle['approval_status'] ?? 'pending'); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($vehicle['created_at'])); ?></td>
                                <td>
                                    <?php if (($vehicle['approval_status'] ?? 'pending') === 'pending'): ?>
                                        <a href="?action=approve&id=<?php echo $vehicle['id']; ?>&filter=<?php echo $filter; ?>" class="btn btn-sm btn-success">Approve</a>
                                        <a href="?action=reject&id=<?php echo $vehicle['id']; ?>&filter=<?php echo $filter; ?>" class="btn btn-sm btn-danger">Reject</a>
                                    <?php elseif (($vehicle['approval_status'] ?? 'pending') === 'approved'): ?>
                                        <a href="?action=reject&id=<?php echo $vehicle['id']; ?>&filter=<?php echo $filter; ?>" class="btn btn-sm btn-danger">Reject</a>
                                    <?php elseif (($vehicle['approval_status'] ?? 'pending') === 'rejected'): ?>
                                        <a href="?action=approve&id=<?php echo $vehicle['id']; ?>&filter=<?php echo $filter; ?>" class="btn btn-sm btn-success">Approve</a>
                                        <a href="?action=pending&id=<?php echo $vehicle['id']; ?>&filter=<?php echo $filter; ?>" class="btn btn-sm btn-warning">Reset</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="11" class="text-center">No vehicles found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

