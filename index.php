<?php
require_once 'config.php';

// Get all packages from database
$packages_query = "SELECT * FROM packages WHERE status = 'active' ORDER BY created_at DESC";
$packages_result = mysqli_query($conn, $packages_query);

// Handle booking submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_booking'])) {
    $package_id = mysqli_real_escape_string($conn, $_POST['package_id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $persons = mysqli_real_escape_string($conn, $_POST['persons']);
    $travel_date = mysqli_real_escape_string($conn, $_POST['travel_date']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    
    $booking_query = "INSERT INTO bookings (package_id, name, email, phone, address, persons, travel_date, message) 
                      VALUES ('$package_id', '$name', '$email', '$phone', '$address', '$persons', '$travel_date', '$message')";
    
    if (mysqli_query($conn, $booking_query)) {
        $success_message = "Your booking request has been submitted successfully! We will contact you soon.";
    } else {
        $error_message = "Error submitting booking. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Tour & Travel Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <a href="index.php" class="logo">🌍 TravelHub</a>
            <nav>
                <ul class="nav-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#packages">Packages</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#contact">Contact</a></li>
                    <li><a href="admin/">Admin</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <h1>Discover Your Next Adventure</h1>
            <p>Explore amazing tour packages and create unforgettable memories</p>
            <a href="#packages" class="btn">Explore Packages</a>
        </div>
    </section>

    <!-- Packages Section -->
    <section id="packages" class="packages">
        <div class="container">
            <h2 class="section-title">Our Tour Packages</h2>
            <p class="section-subtitle">Choose from our carefully curated travel experiences</p>
            
            <?php if (isset($success_message)): ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error_message)): ?>
                <div class="alert alert-error"><?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <div class="packages-grid">
                <?php while ($package = mysqli_fetch_assoc($packages_result)): ?>
                    <div class="package-card">
                        <div class="package-image">
                            <?php 
                            $image_path = "uploads/" . $package['image'];
                            if (file_exists($image_path)) {
                                echo '<img src="' . $image_path . '" alt="' . $package['title'] . '" style="width:100%; height:100%; object-fit:cover;">';
                            } else {
                                echo '📷 Package Image';
                            }
                            ?>
                        </div>
                        <div class="package-content">
                            <h3 class="package-title"><?php echo htmlspecialchars($package['title']); ?></h3>
                            <p class="package-duration">📅 <?php echo htmlspecialchars($package['duration']); ?></p>
                            <p class="package-description"><?php echo htmlspecialchars(substr($package['description'], 0, 150)) . '...'; ?></p>
                            <div class="package-price">₹<?php echo number_format($package['price'], 2); ?></div>
                            <div class="package-actions">
                                <a href="#" class="btn btn-secondary" onclick="showPackageDetails(<?php echo $package['id']; ?>)">View Details</a>
                                <a href="#" class="btn" onclick="showBookingForm(<?php echo $package['id']; ?>)">Book Now</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- Package Details Modal -->
    <div id="packageModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <div id="modalContent"></div>
        </div>
    </div>

    <!-- Booking Modal -->
    <div id="bookingModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeBookingModal()">&times;</span>
            <div id="bookingContent"></div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 Online Tour & Travel Management System. All rights reserved.</p>
            <p>Developed for travel agencies and tour operators</p>
        </div>
    </footer>

    <script>
        // Package details data
        const packages = <?php 
            $packages_data = [];
            mysqli_data_seek($packages_result, 0);
            while ($package = mysqli_fetch_assoc($packages_result)) {
                $packages_data[] = $package;
            }
            echo json_encode($packages_data);
        ?>;

        function showPackageDetails(packageId) {
            const package = packages.find(p => p.id == packageId);
            if (package) {
                const modalContent = `
                    <h2>${package.title}</h2>
                    <div class="package-image" style="height: 300px; margin-bottom: 20px;">
                        ${package.image ? `<img src="uploads/${package.image}" alt="${package.title}" style="width:100%; height:100%; object-fit:cover;">` : '📷 Package Image'}
                    </div>
                    <p><strong>Duration:</strong> ${package.duration}</p>
                    <p><strong>Price:</strong> ₹${parseFloat(package.price).toFixed(2)}</p>
                    <p><strong>Description:</strong></p>
                    <p>${package.description}</p>
                    <p><strong>Itinerary:</strong></p>
                    <pre style="white-space: pre-wrap; background: #f8f9fa; padding: 15px; border-radius: 8px;">${package.itinerary}</pre>
                    <div style="margin-top: 20px;">
                        <button class="btn" onclick="showBookingForm(${package.id})">Book This Package</button>
                    </div>
                `;
                document.getElementById('modalContent').innerHTML = modalContent;
                document.getElementById('packageModal').style.display = 'block';
            }
        }

        function showBookingForm(packageId) {
            const package = packages.find(p => p.id == packageId);
            if (package) {
                closeBookingModal();
                const bookingContent = `
                    <h2>Book ${package.title}</h2>
                    <form method="POST" action="index.php" class="booking-form">
                        <input type="hidden" name="package_id" value="${package.id}">
                        
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        
                        <div class="row">
                            <div class="form-group">
                                <label for="email">Email *</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="phone">Phone *</label>
                                <input type="tel" name="phone" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="address">Address *</label>
                            <textarea name="address" class="form-control" required></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="form-group">
                                <label for="persons">Number of Persons *</label>
                                <input type="number" name="persons" class="form-control" min="1" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="travel_date">Travel Date *</label>
                                <input type="date" name="travel_date" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Additional Message</label>
                            <textarea name="message" class="form-control" rows="4"></textarea>
                        </div>
                        
                        <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                            <p><strong>Package Details:</strong></p>
                            <p>Package: ${package.title}</p>
                            <p>Duration: ${package.duration}</p>
                            <p>Price per person: ₹${parseFloat(package.price).toFixed(2)}</p>
                        </div>
                        
                        <button type="submit" name="submit_booking" class="btn">Submit Booking Request</button>
                    </form>
                `;
                document.getElementById('bookingContent').innerHTML = bookingContent;
                document.getElementById('bookingModal').style.display = 'block';
            }
        }

        function closeModal() {
            document.getElementById('packageModal').style.display = 'none';
        }

        function closeBookingModal() {
            document.getElementById('bookingModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const packageModal = document.getElementById('packageModal');
            const bookingModal = document.getElementById('bookingModal');
            
            if (event.target == packageModal) {
                packageModal.style.display = 'none';
            }
            if (event.target == bookingModal) {
                bookingModal.style.display = 'none';
            }
        }

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>
