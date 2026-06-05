<?php
session_start();
require_once '../config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

// Handle booking status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $booking_id = mysqli_real_escape_string($conn, $_POST['booking_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $query = "UPDATE bookings SET status = '$status' WHERE id = '$booking_id'";
    
    if (mysqli_query($conn, $query)) {
        $success_message = "Booking status updated successfully!";
    } else {
        $error_message = "Error updating booking status: " . mysqli_error($conn);
    }
}

// Handle booking deletion
if (isset($_GET['delete'])) {
    $booking_id = mysqli_real_escape_string($conn, $_GET['delete']);
    
    $query = "DELETE FROM bookings WHERE id = '$booking_id'";
    
    if (mysqli_query($conn, $query)) {
        $success_message = "Booking deleted successfully!";
    } else {
        $error_message = "Error deleting booking: " . mysqli_error($conn);
    }
}

// Get filter parameters
$status_filter = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Build query
$query = "SELECT b.*, p.title as package_title FROM bookings b 
          JOIN packages p ON b.package_id = p.id 
          WHERE 1=1";

if ($status_filter) {
    $query .= " AND b.status = '$status_filter'";
}

if ($search) {
    $query .= " AND (b.name LIKE '%$search%' OR b.email LIKE '%$search%' OR p.title LIKE '%$search%')";
}

$query .= " ORDER BY b.created_at DESC";

$bookings_result = mysqli_query($conn, $query);

// Get statistics
$total_query = "SELECT COUNT(*) as count FROM bookings";
$total_result = mysqli_query($conn, $total_query);
$total_bookings = mysqli_fetch_assoc($total_result)['count'];

$pending_query = "SELECT COUNT(*) as count FROM bookings WHERE status = 'pending'";
$pending_result = mysqli_query($conn, $pending_query);
$pending_bookings = mysqli_fetch_assoc($pending_result)['count'];

$confirmed_query = "SELECT COUNT(*) as count FROM bookings WHERE status = 'confirmed'";
$confirmed_result = mysqli_query($conn, $confirmed_query);
$confirmed_bookings = mysqli_fetch_assoc($confirmed_result)['count'];

$cancelled_query = "SELECT COUNT(*) as count FROM bookings WHERE status = 'cancelled'";
$cancelled_result = mysqli_query($conn, $cancelled_query);
$cancelled_bookings = mysqli_fetch_assoc($cancelled_result)['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Management - Travel Management System</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .booking-details {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-top: 10px;
        }
        
        .filter-form {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .filter-row {
            display: flex;
            gap: 15px;
            align-items: end;
            flex-wrap: wrap;
        }
        
        .filter-group {
            flex: 1;
            min-width: 200px;
        }
        
        .filter-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #333;
        }
        
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .stat-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #666;
        }
        
        .status-pending { color: #856404; }
        .status-confirmed { color: #155724; }
        .status-cancelled { color: #721c24; }
        
        .btn-small {
            padding: 5px 10px;
            font-size: 0.85rem;
            margin: 2px;
        }
    </style>
</head>
<body>
    <!-- Admin Header -->
    <header class="admin-header">
        <div class="container">
            <div class="admin-nav">
                <a href="index.php" class="logo">🌍 TravelHub Admin</a>
                <ul class="admin-nav-links">
                    <li><a href="index.php">Dashboard</a></li>
                    <li><a href="packages.php">Packages</a></li>
                    <li><a href="bookings.php" class="active">Bookings</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </header>

    <!-- Admin Content -->
    <main class="admin-content">
        <div class="container">
            <h1>Booking Management</h1>
            
            <?php if (isset($success_message)): ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error_message)): ?>
                <div class="alert alert-error"><?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <!-- Statistics -->
            <div class="stats-row">
                <div class="stat-box">
                    <div class="stat-number"><?php echo $total_bookings; ?></div>
                    <div class="stat-label">Total Bookings</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number status-pending"><?php echo $pending_bookings; ?></div>
                    <div class="stat-label">Pending</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number status-confirmed"><?php echo $confirmed_bookings; ?></div>
                    <div class="stat-label">Confirmed</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number status-cancelled"><?php echo $cancelled_bookings; ?></div>
                    <div class="stat-label">Cancelled</div>
                </div>
            </div>
            
            <!-- Filters -->
            <div class="filter-form">
                <form method="GET" action="bookings.php">
                    <div class="filter-row">
                        <div class="filter-group">
                            <label for="status">Status Filter</label>
                            <select name="status" id="status" class="form-control">
                                <option value="">All Status</option>
                                <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="confirmed" <?php echo $status_filter == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                <option value="cancelled" <?php echo $status_filter == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                        
                        <div class="filter-group">
                            <label for="search">Search</label>
                            <input type="text" name="search" id="search" class="form-control" 
                                   placeholder="Search by name, email, or package..." 
                                   value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        
                        <div class="filter-group">
                            <button type="submit" class="btn btn-primary">Filter</button>
                            <a href="bookings.php" class="btn btn-secondary">Clear</a>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Bookings Table -->
            <div class="admin-table">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Contact</th>
                            <th>Package</th>
                            <th>Persons</th>
                            <th>Travel Date</th>
                            <th>Status</th>
                            <th>Booked On</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($booking = mysqli_fetch_assoc($bookings_result)): ?>
                            <tr>
                                <td>#<?php echo $booking['id']; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($booking['name']); ?></strong><br>
                                    <small style="color: #666;"><?php echo htmlspecialchars($booking['address']); ?></small>
                                </td>
                                <td>
                                    📧 <?php echo htmlspecialchars($booking['email']); ?><br>
                                    📱 <?php echo htmlspecialchars($booking['phone']); ?>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($booking['package_title']); ?></strong><br>
                                    <small style="color: #666;">₹<?php echo number_format($booking['price'] ?? 0, 2); ?> per person</small>
                                </td>
                                <td><?php echo $booking['persons']; ?></td>
                                <td><?php echo date('d M Y', strtotime($booking['travel_date'])); ?></td>
                                <td>
                                    <span style="padding: 4px 8px; border-radius: 4px; font-size: 0.85rem; background: <?php 
                                        echo $booking['status'] == 'pending' ? '#fff3cd' : 
                                             ($booking['status'] == 'confirmed' ? '#d4edda' : '#f8d7da'); ?>; 
                                        color: <?php 
                                        echo $booking['status'] == 'pending' ? '#856404' : 
                                             ($booking['status'] == 'confirmed' ? '#155724' : '#721c24'); ?>;">
                                        <?php echo ucfirst($booking['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d M Y', strtotime($booking['created_at'])); ?></td>
                                <td>
                                    <button class="btn btn-secondary btn-small" onclick="toggleDetails(<?php echo $booking['id']; ?>)">Details</button>
                                    <button class="btn btn-primary btn-small" onclick="showStatusForm(<?php echo $booking['id']; ?>, '<?php echo $booking['status']; ?>')">Status</button>
                                    <a href="bookings.php?delete=<?php echo $booking['id']; ?>" class="btn btn-danger btn-small" 
                                       onclick="return confirm('Are you sure you want to delete this booking?')">Delete</a>
                                </td>
                            </tr>
                            
                            <!-- Hidden Details Row -->
                            <tr id="details-<?php echo $booking['id']; ?>" style="display: none;">
                                <td colspan="9">
                                    <div class="booking-details">
                                        <h4>Booking Details</h4>
                                        <p><strong>Customer Name:</strong> <?php echo htmlspecialchars($booking['name']); ?></p>
                                        <p><strong>Email:</strong> <?php echo htmlspecialchars($booking['email']); ?></p>
                                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($booking['phone']); ?></p>
                                        <p><strong>Address:</strong> <?php echo htmlspecialchars($booking['address']); ?></p>
                                        <p><strong>Package:</strong> <?php echo htmlspecialchars($booking['package_title']); ?></p>
                                        <p><strong>Number of Persons:</strong> <?php echo $booking['persons']; ?></p>
                                        <p><strong>Travel Date:</strong> <?php echo date('d M Y', strtotime($booking['travel_date'])); ?></p>
                                        <p><strong>Message:</strong></p>
                                        <p><?php echo $booking['message'] ? htmlspecialchars($booking['message']) : 'No additional message'; ?></p>
                                        <p><strong>Booking Date:</strong> <?php echo date('d M Y h:i A', strtotime($booking['created_at'])); ?></p>
                                    </div>
                                </td>
                            </tr>
                            
                            <!-- Hidden Status Update Row -->
                            <tr id="status-<?php echo $booking['id']; ?>" style="display: none;">
                                <td colspan="9">
                                    <div class="booking-details">
                                        <h4>Update Booking Status</h4>
                                        <form method="POST" action="bookings.php" style="display: flex; gap: 10px; align-items: end;">
                                            <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                            <div style="flex: 1;">
                                                <label for="status-<?php echo $booking['id']; ?>-select">New Status:</label>
                                                <select name="status" id="status-<?php echo $booking['id']; ?>-select" class="form-control" required>
                                                    <option value="pending" <?php echo $booking['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                    <option value="confirmed" <?php echo $booking['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                                    <option value="cancelled" <?php echo $booking['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                                </select>
                                            </div>
                                            <button type="submit" name="update_status" class="btn btn-primary">Update</button>
                                            <button type="button" class="btn btn-secondary" onclick="hideStatusForm(<?php echo $booking['id']; ?>)">Cancel</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if (mysqli_num_rows($bookings_result) == 0): ?>
                <p style="text-align: center; color: #666; margin-top: 2rem;">No bookings found.</p>
            <?php endif; ?>
        </div>
    </main>
    
    <script>
        function toggleDetails(bookingId) {
            const detailsRow = document.getElementById('details-' + bookingId);
            const statusRow = document.getElementById('status-' + bookingId);
            
            // Hide status form if it's open
            if (statusRow && statusRow.style.display !== 'none') {
                statusRow.style.display = 'none';
            }
            
            // Toggle details
            if (detailsRow.style.display === 'none') {
                detailsRow.style.display = 'table-row';
            } else {
                detailsRow.style.display = 'none';
            }
        }
        
        function showStatusForm(bookingId, currentStatus) {
            const detailsRow = document.getElementById('details-' + bookingId);
            const statusRow = document.getElementById('status-' + bookingId);
            
            // Hide details if it's open
            if (detailsRow && detailsRow.style.display !== 'none') {
                detailsRow.style.display = 'none';
            }
            
            // Show status form
            statusRow.style.display = 'table-row';
        }
        
        function hideStatusForm(bookingId) {
            const statusRow = document.getElementById('status-' + bookingId);
            statusRow.style.display = 'none';
        }
    </script>
</body>
</html>
