<?php
include 'includes/db.php';
include 'includes/auth.php';
requireSeller();

// Check if seller has paid registration fee
$seller_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT registration_fee_paid FROM users WHERE id = ?");
$stmt->bind_param("i", $seller_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user['registration_fee_paid'] !== 'yes') {
    header('Location: seller_payment.php');
    exit();
}

$error = '';
$success = '';

if (isset($_POST['add_vehicle'])) {
    $make = $_POST['make'];
    $model = $_POST['model'];
    $year = $_POST['year'];
    $price = $_POST['price'];
    $mileage = $_POST['mileage'];
    $color = $_POST['color'];
    $description = $_POST['description'];
    $seller_id = $_SESSION['user_id'];
    
    // Handle image upload
    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload_dir = 'uploads/vehicles/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array(strtolower($file_extension), $allowed_extensions)) {
            $new_filename = uniqid() . '.' . $file_extension;
            $target_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                $image_path = $target_path;
            }
        }
    }
    
    $stmt = $conn->prepare("INSERT INTO vehicles (seller_id, make, model, year, price, mileage, color, description, image_path, approval_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->bind_param("issidiss", $seller_id, $make, $model, $year, $price, $mileage, $color, $description, $image_path);
    
    if ($stmt->execute()) {
        $success = "Vehicle added successfully! Waiting for admin approval.";
        $_POST = array(); // Clear form
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Vehicle - LAKI VEH</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="nav-logo">LAKI VEH</h1>
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-link">Dashboard</a>
                <a href="add_vehicle.php" class="nav-link active">Add Vehicle</a>
                <a href="my_vehicles.php" class="nav-link">My Vehicles</a>
                <a href="logout.php" class="nav-link">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="form-card">
            <h2>Add New Vehicle</h2>
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="post" enctype="multipart/form-data" class="vehicle-form">
                <div class="form-row">
                    <div class="form-group">
                        <label>Make *</label>
                        <input type="text" name="make" required>
                    </div>
                    <div class="form-group">
                        <label>Model *</label>
                        <input type="text" name="model" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Year *</label>
                        <input type="number" name="year" min="1900" max="<?php echo date('Y') + 1; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Price ($) *</label>
                        <input type="number" name="price" step="0.01" min="0" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Mileage *</label>
                        <input type="number" name="mileage" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Color</label>
                        <input type="text" name="color">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="5"></textarea>
                </div>
                
                <div class="form-group">
                    <label>Vehicle Image</label>
                    <input type="file" name="image" accept="image/*">
                </div>
                
                <button type="submit" name="add_vehicle" class="btn btn-primary">Add Vehicle</button>
            </form>
        </div>
    </div>
</body>
</html>

