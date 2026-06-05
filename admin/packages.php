<?php
session_start();
require_once '../config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

// Handle package operations
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_package'])) {
        $title = mysqli_real_escape_string($conn, $_POST['title']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);
        $duration = mysqli_real_escape_string($conn, $_POST['duration']);
        $price = mysqli_real_escape_string($conn, $_POST['price']);
        $itinerary = mysqli_real_escape_string($conn, $_POST['itinerary']);
        $status = mysqli_real_escape_string($conn, $_POST['status']);
        
        // Handle image upload
        $image = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $target_dir = "../uploads/";
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            
            $image_file = basename($_FILES["image"]["name"]);
            $target_file = $target_dir . $image_file;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            
            // Check if image file is a actual image
            $check = getimagesize($_FILES["image"]["tmp_name"]);
            if ($check !== false) {
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    $image = $image_file;
                }
            }
        }
        
        $query = "INSERT INTO packages (title, description, duration, price, image, itinerary, status) 
                  VALUES ('$title', '$description', '$duration', '$price', '$image', '$itinerary', '$status')";
        
        if (mysqli_query($conn, $query)) {
            $success_message = "Package added successfully!";
        } else {
            $error_message = "Error adding package: " . mysqli_error($conn);
        }
    }
    
    if (isset($_POST['edit_package'])) {
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        $title = mysqli_real_escape_string($conn, $_POST['title']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);
        $duration = mysqli_real_escape_string($conn, $_POST['duration']);
        $price = mysqli_real_escape_string($conn, $_POST['price']);
        $itinerary = mysqli_real_escape_string($conn, $_POST['itinerary']);
        $status = mysqli_real_escape_string($conn, $_POST['status']);
        
        // Handle image upload
        $image_update = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $target_dir = "../uploads/";
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            
            $image_file = basename($_FILES["image"]["name"]);
            $target_file = $target_dir . $image_file;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            
            $check = getimagesize($_FILES["image"]["tmp_name"]);
            if ($check !== false) {
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    $image_update = ", image = '$image_file'";
                }
            }
        }
        
        $query = "UPDATE packages SET title = '$title', description = '$description', duration = '$duration', 
                  price = '$price', itinerary = '$itinerary', status = '$status' $image_update WHERE id = '$id'";
        
        if (mysqli_query($conn, $query)) {
            $success_message = "Package updated successfully!";
        } else {
            $error_message = "Error updating package: " . mysqli_error($conn);
        }
    }
    
    if (isset($_GET['delete'])) {
        $id = mysqli_real_escape_string($conn, $_GET['delete']);
        
        // Get package image to delete
        $image_query = "SELECT image FROM packages WHERE id = '$id'";
        $image_result = mysqli_query($conn, $image_query);
        $package = mysqli_fetch_assoc($image_result);
        
        if ($package['image'] && file_exists("../uploads/" . $package['image'])) {
            unlink("../uploads/" . $package['image']);
        }
        
        $query = "DELETE FROM packages WHERE id = '$id'";
        
        if (mysqli_query($conn, $query)) {
            $success_message = "Package deleted successfully!";
        } else {
            $error_message = "Error deleting package: " . mysqli_error($conn);
        }
    }
}

// Get package for editing
$edit_package = null;
if (isset($_GET['edit'])) {
    $id = mysqli_real_escape_string($conn, $_GET['edit']);
    $query = "SELECT * FROM packages WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    $edit_package = mysqli_fetch_assoc($result);
}

// Get all packages
$packages_query = "SELECT * FROM packages ORDER BY created_at DESC";
$packages_result = mysqli_query($conn, $packages_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Package Management - Travel Management System</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <!-- Admin Header -->
    <header class="admin-header">
        <div class="container">
            <div class="admin-nav">
                <a href="index.php" class="logo">🌍 TravelHub Admin</a>
                <ul class="admin-nav-links">
                    <li><a href="index.php">Dashboard</a></li>
                    <li><a href="packages.php" class="active">Packages</a></li>
                    <li><a href="bookings.php">Bookings</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </header>

    <!-- Admin Content -->
    <main class="admin-content">
        <div class="container">
            <h1>Package Management</h1>
            
            <?php if (isset($success_message)): ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error_message)): ?>
                <div class="alert alert-error"><?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <?php if ($edit_package): ?>
                <h2>Edit Package</h2>
            <?php else: ?>
                <h2>Add New Package</h2>
            <?php endif; ?>
            
            <form method="POST" action="packages.php" class="admin-form" enctype="multipart/form-data">
                <?php if ($edit_package): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_package['id']; ?>">
                    <button type="submit" name="edit_package" class="btn btn-primary">Update Package</button>
                <?php else: ?>
                    <button type="submit" name="add_package" class="btn btn-primary">Add Package</button>
                <?php endif; ?>
                
                <a href="packages.php" class="btn btn-secondary" style="margin-left: 10px;">Cancel</a>
                
                <div class="form-group">
                    <label for="title">Package Title *</label>
                    <input type="text" name="title" id="title" class="form-control" required 
                           value="<?php echo $edit_package ? htmlspecialchars($edit_package['title']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea name="description" id="description" class="form-control" rows="4" required><?php echo $edit_package ? htmlspecialchars($edit_package['description']) : ''; ?></textarea>
                </div>
                
                <div class="row">
                    <div class="form-group">
                        <label for="duration">Duration *</label>
                        <input type="text" name="duration" id="duration" class="form-control" required 
                               placeholder="e.g., 5 Days / 4 Nights"
                               value="<?php echo $edit_package ? htmlspecialchars($edit_package['duration']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="price">Price per Person (₹) *</label>
                        <input type="number" name="price" id="price" class="form-control" required 
                               step="0.01" min="0"
                               value="<?php echo $edit_package ? $edit_package['price'] : ''; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="image">Package Image</label>
                    <input type="file" name="image" id="image" class="form-control" accept="image/*">
                    <?php if ($edit_package && $edit_package['image']): ?>
                        <p style="margin-top: 10px; color: #666;">
                            Current image: <?php echo $edit_package['image']; ?>
                            <?php if (file_exists("../uploads/" . $edit_package['image'])): ?>
                                <br><img src="../uploads/<?php echo $edit_package['image']; ?>" alt="Current image" style="max-width: 200px; margin-top: 5px;">
                            <?php endif; ?>
                        </p>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="itinerary">Itinerary *</label>
                    <textarea name="itinerary" id="itinerary" class="form-control" rows="10" required 
                              placeholder="Enter day-by-day itinerary..."><?php echo $edit_package ? htmlspecialchars($edit_package['itinerary']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="status">Status *</label>
                    <select name="status" id="status" class="form-control" required>
                        <option value="active" <?php echo ($edit_package && $edit_package['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo ($edit_package && $edit_package['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
            </form>
            
            <h2 style="margin-top: 3rem;">All Packages</h2>
            <div class="admin-table">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Duration</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($package = mysqli_fetch_assoc($packages_result)): ?>
                            <tr>
                                <td>#<?php echo $package['id']; ?></td>
                                <td><?php echo htmlspecialchars($package['title']); ?></td>
                                <td><?php echo htmlspecialchars($package['duration']); ?></td>
                                <td>₹<?php echo number_format($package['price'], 2); ?></td>
                                <td>
                                    <span style="padding: 4px 8px; border-radius: 4px; font-size: 0.85rem; background: <?php 
                                        echo $package['status'] == 'active' ? '#d4edda' : '#f8d7da'; ?>; 
                                        color: <?php 
                                        echo $package['status'] == 'active' ? '#155724' : '#721c24'; ?>;">
                                        <?php echo ucfirst($package['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d M Y', strtotime($package['created_at'])); ?></td>
                                <td>
                                    <a href="packages.php?edit=<?php echo $package['id']; ?>" class="btn btn-secondary" style="padding: 5px 10px; font-size: 0.85rem;">Edit</a>
                                    <a href="packages.php?delete=<?php echo $package['id']; ?>" class="btn btn-danger" style="padding: 5px 10px; font-size: 0.85rem;" 
                                       onclick="return confirm('Are you sure you want to delete this package?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if (mysqli_num_rows($packages_result) == 0): ?>
                <p style="text-align: center; color: #666; margin-top: 2rem;">No packages found. Add your first package above!</p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
