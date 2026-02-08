<?php
// manage_vehicles.php

session_start();
include('db_connect.php'); 

// 0. ADMIN SECURITY CHECK
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

$message = "";
$action = $_GET['action'] ?? 'view'; // Default action is view
$edit_vehicle = null;

// --- CRUD LOGIC ---

// 1. CREATE (Add Vehicle)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_vehicle'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $make = $conn->real_escape_string($_POST['make']);
    $model = $conn->real_escape_string($_POST['model']);
    $year = (int)$_POST['year'];
    $type = $conn->real_escape_string($_POST['type']);
    $description = $conn->real_escape_string($_POST['description']);
    $price_per_day = (float)$_POST['price_per_day'];
    $image_url = $conn->real_escape_string($_POST['image_url']);
    $is_available = isset($_POST['is_available']) ? 1 : 0;

    $sql = "INSERT INTO vehicles (name, make, model, year, type, description, price_per_day, image_url, is_available) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    // ssssssdsi: 5 strings, 1 double, 1 string, 1 int
    $stmt->bind_param("ssssisdsi", $name, $make, $model, $year, $type, $description, $price_per_day, $image_url, $is_available);
    
    if ($stmt->execute()) {
        $message = '<p class="status-success">Vehicle added successfully!</p>';
        header("Location: manage_vehicles.php"); // Redirect to clear POST data
        exit();
    } else {
        $message = '<p class="error-message">Error adding vehicle: ' . $stmt->error . '</p>';
    }
    $stmt->close();
}

// 2. UPDATE (Edit Vehicle)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_vehicle'])) {
    $vehicle_id = (int)$_POST['vehicle_id'];
    $name = $conn->real_escape_string($_POST['name']);
    $make = $conn->real_escape_string($_POST['make']);
    $model = $conn->real_escape_string($_POST['model']);
    $year = (int)$_POST['year'];
    $type = $conn->real_escape_string($_POST['type']);
    $description = $conn->real_escape_string($_POST['description']);
    $price_per_day = (float)$_POST['price_per_day'];
    $image_url = $conn->real_escape_string($_POST['image_url']);
    $is_available = isset($_POST['is_available']) ? 1 : 0;

    $sql = "UPDATE vehicles SET name=?, make=?, model=?, year=?, type=?, description=?, price_per_day=?, image_url=?, is_available=? WHERE vehicle_id=?";
    
    $stmt = $conn->prepare($sql);
    // sssssdsii: 5 strings, 1 double, 1 string, 2 ints
    $stmt->bind_param("ssssisdsii", $name, $make, $model, $year, $type, $description, $price_per_day, $image_url, $is_available, $vehicle_id);

    if ($stmt->execute()) {
        $message = '<p class="status-success">Vehicle updated successfully!</p>';
        header("Location: manage_vehicles.php"); // Redirect to clear POST data
        exit();
    } else {
        $message = '<p class="error-message">Error updating vehicle: ' . $stmt->error . '</p>';
    }
    $stmt->close();
}

// 3. READ FOR EDIT (Populate form for editing)
if ($action == 'edit' && isset($_GET['id'])) {
    $vehicle_id = (int)$_GET['id'];
    $sql = "SELECT * FROM vehicles WHERE vehicle_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $vehicle_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 1) {
        $edit_vehicle = $result->fetch_assoc();
    } else {
        $message = '<p class="error-message">Vehicle not found for editing.</p>';
        $action = 'view';
    }
    $stmt->close();
}

// 4. DELETE
if ($action == 'delete' && isset($_GET['id'])) {
    $vehicle_id = (int)$_GET['id'];
    $sql = "DELETE FROM vehicles WHERE vehicle_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $vehicle_id);

    if ($stmt->execute()) {
        $message = '<p class="status-success">Vehicle deleted successfully!</p>';
    } else {
        $message = '<p class="error-message">Error deleting vehicle: ' . $stmt->error . '</p>';
    }
    $stmt->close();
    header("Location: manage_vehicles.php"); // Redirect to view page after action
    exit();
}

// 5. READ (Fetch all vehicles for the main table view)
$vehicles_result = $conn->query("SELECT * FROM vehicles ORDER BY vehicle_id DESC");
$conn->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Vehicles - Garidekho Admin</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    
    <div class="admin-wrapper">
        
        <div class="admin-sidebar">
            <h2>Garidekho Admin</h2>
            <nav>
                <a href="admin_dashboard.php">📊 Dashboard</a>
                <a href="manage_vehicles.php" class="active">🚗 Manage Vehicles</a>
                <a href="manage_bookings.php">📅 Manage Bookings</a>
                <a href="manage_users.php">👤 Manage Users</a>
                <a href="admin_logout.php" style="color: #dc3545; margin-top: 30px;">➡️ Logout</a>
            </nav>
        </div>

        <div class="admin-content">
            <h1>Manage Vehicle Inventory</h1>
            
            <?php 
                // Display Success or Error Messages
                if (!empty($message)) { 
                    echo '<div class="welcome-banner" style="margin-top: 10px;">' . $message . '</div>'; 
                } 
            ?>

            <a href="manage_vehicles.php?action=<?php echo ($action == 'add' || $action == 'edit') ? 'view' : 'add'; ?>" class="cta-button form-toggle-button">
                <?php echo ($action == 'add' || $action == 'edit') ? 'Cancel & View List' : '➕ Add New Vehicle'; ?>
            </a>

            <?php if ($action == 'add' || $action == 'edit'): ?>
            <div class="crud-form-box">
                <h3><?php echo ($action == 'edit' ? 'Edit Vehicle: ' . htmlspecialchars($edit_vehicle['name']) : 'Add New Vehicle'); ?></h3>
                
                <form action="manage_vehicles.php" method="POST">
                    
                    <?php if ($action == 'edit'): ?>
                        <input type="hidden" name="vehicle_id" value="<?php echo htmlspecialchars($edit_vehicle['vehicle_id']); ?>">
                        <input type="hidden" name="update_vehicle" value="1">
                    <?php else: ?>
                        <input type="hidden" name="add_vehicle" value="1">
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="name">Vehicle Name (e.g., Swift Dzire)</label>
                        <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($edit_vehicle['name'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="make">Make</label>
                        <input type="text" id="make" name="make" required value="<?php echo htmlspecialchars($edit_vehicle['make'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="model">Model</label>
                        <input type="text" id="model" name="model" required value="<?php echo htmlspecialchars($edit_vehicle['model'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="year">Year</label>
                        <input type="number" id="year" name="year" min="1990" max="<?php echo date('Y') + 1; ?>" value="<?php echo htmlspecialchars($edit_vehicle['year'] ?? date('Y')); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="type">Type</label>
                        <select id="type" name="type" required>
                            <?php 
                                $current_type = $edit_vehicle['type'] ?? '';
                                $types = ['Car', 'Bike', 'SUV', 'Truck'];
                                foreach ($types as $t) {
                                    $selected = ($t == $current_type) ? 'selected' : '';
                                    echo '<option value="' . $t . '" ' . $selected . '>' . $t . '</option>';
                                }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="price_per_day">Price Per Day (৳)</label>
                        <input type="number" step="0.01" id="price_per_day" name="price_per_day" required value="<?php echo htmlspecialchars($edit_vehicle['price_per_day'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="image_url">Image URL (e.g., images/swift.jpg)</label>
                        <input type="text" id="image_url" name="image_url" value="<?php echo htmlspecialchars($edit_vehicle['image_url'] ?? 'images/placeholder.jpg'); ?>">
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($edit_vehicle['description'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group" style="text-align: left;">
                        <input type="checkbox" id="is_available" name="is_available" value="1" <?php echo (isset($edit_vehicle['is_available']) && $edit_vehicle['is_available'] == 1) ? 'checked' : 'checked'; ?>>
                        <label for="is_available" style="display: inline; font-weight: normal;">Mark as Available for Rent</label>
                    </div>
                    
                    <button type="submit" class="cta-button" style="background-color: #28a745; margin-top: 15px;">
                        <?php echo ($action == 'edit' ? 'Save Changes' : 'Add Vehicle'); ?>
                    </button>
                    <a href="manage_vehicles.php" class="cta-button" style="background-color: #6c757d;">Cancel</a>
                </form>
            </div>
            <?php endif; ?>

            <h2 style="margin-top: 40px; border-bottom: 1px solid #dee2e6; padding-bottom: 10px;">Current Inventory (<?php echo $vehicles_result->num_rows ?? 0; ?>)</h2>
            
            <?php if ($vehicles_result && $vehicles_result->num_rows > 0): ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name/Model</th>
                        <th>Type</th>
                        <th>Year</th>
                        <th>Price/Day</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($vehicle = $vehicles_result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($vehicle['vehicle_id']); ?></td>
                        <td><img src="<?php echo htmlspecialchars($vehicle['image_url']); ?>" alt="<?php echo htmlspecialchars($vehicle['name']); ?>"></td>
                        <td>**<?php echo htmlspecialchars($vehicle['name']); ?>**<br><small><?php echo htmlspecialchars($vehicle['make'] . ' ' . $vehicle['model']); ?></small></td>
                        <td><?php echo htmlspecialchars($vehicle['type']); ?></td>
                        <td><?php echo htmlspecialchars($vehicle['year']); ?></td>
                        <td>$<?php echo number_format($vehicle['price_per_day'], 2); ?></td>
                        <td class="<?php echo $vehicle['is_available'] == 1 ? 'status-available' : 'status-unavailable'; ?>">
                            <?php echo $vehicle['is_available'] == 1 ? 'Available' : 'Unavailable'; ?>
                        </td>
                        <td class="action-buttons">
                            <a href="manage_vehicles.php?action=edit&id=<?php echo $vehicle['vehicle_id']; ?>" class="btn-edit">Edit</a>
                            <a href="manage_vehicles.php?action=delete&id=<?php echo $vehicle['vehicle_id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this vehicle?');">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
                <p style="text-align: center; margin-top: 50px;">The vehicle inventory is empty. Please add your first vehicle!</p>
            <?php endif; ?>

        </div>
        
    </div>
    
</body>
</html>