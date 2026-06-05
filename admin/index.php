<?php
session_start();
require_once '../config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

// Get dashboard statistics
$total_packages_query = "SELECT COUNT(*) as count FROM packages";
$total_packages_result = mysqli_query($conn, $total_packages_query);
$total_packages = mysqli_fetch_assoc($total_packages_result)['count'];

$total_bookings_query = "SELECT COUNT(*) as count FROM bookings";
$total_bookings_result = mysqli_query($conn, $total_bookings_query);
$total_bookings = mysqli_fetch_assoc($total_bookings_result)['count'];

$recent_bookings_query = "SELECT b.*, p.title as package_title FROM bookings b 
                         JOIN packages p ON b.package_id = p.id 
                         ORDER BY b.created_at DESC LIMIT 5";
$recent_bookings_result = mysqli_query($conn, $recent_bookings_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Travel Management System</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <!-- Admin Header -->
    <header class="admin-header">
        <div class="container">
            <div class="admin-nav">
                <a href="index.php" class="logo">🌍 TravelHub Admin</a>
                <ul class="admin-nav-links">
                    <li><a href="index.php" class="active">Dashboard</a></li>
                    <li><a href="packages.php">Packages</a></li>
                    <li><a href="bookings.php">Bookings</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </header>

    <!-- Admin Content -->
    <main class="admin-content">
        <div class="container">
            <h1>Admin Dashboard</h1>
            <p>Welcome back, <?php echo $_SESSION['admin_username']; ?>!</p>

            <!-- Dashboard Statistics -->
            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_packages; ?></div>
                    <div class="stat-label">Total Packages</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_bookings; ?></div>
                    <div class="stat-label">Total Bookings</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">
                        <?php 
                        $pending_bookings_query = "SELECT COUNT(*) as count FROM bookings WHERE status = 'pending'";
                        $pending_result = mysqli_query($conn, $pending_bookings_query);
                        echo mysqli_fetch_assoc($pending_result)['count'];
                        ?>
                    </div>
                    <div class="stat-label">Pending Bookings</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">
                        <?php 
                        $active_packages_query = "SELECT COUNT(*) as count FROM packages WHERE status = 'active'";
                        $active_result = mysqli_query($conn, $active_packages_query);
                        echo mysqli_fetch_assoc($active_result)['count'];
                        ?>
                    </div>
                    <div class="stat-label">Active Packages</div>
                </div>
            </div>

            <!-- Recent Bookings -->
            <h2>Recent Bookings</h2>
            <div class="admin-table">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer Name</th>
                            <th>Package</th>
                            <th>Persons</th>
                            <th>Travel Date</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($booking = mysqli_fetch_assoc($recent_bookings_result)): ?>
                            <tr>
                                <td>#<?php echo $booking['id']; ?></td>
                                <td><?php echo htmlspecialchars($booking['name']); ?></td>
                                <td><?php echo htmlspecialchars($booking['package_title']); ?></td>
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
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <?php if (mysqli_num_rows($recent_bookings_result) == 0): ?>
                <p style="text-align: center; color: #666; margin-top: 2rem;">No bookings found.</p>
            <?php endif; ?>

            <!-- Quick Actions -->
            <h2>Quick Actions</h2>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="packages.php?action=add" class="btn btn-primary">Add New Package</a>
                <a href="bookings.php" class="btn btn-success">View All Bookings</a>
                <a href="packages.php" class="btn btn-secondary">Manage Packages</a>
            </div>
        </div>
    </main>
</body>
</html>
