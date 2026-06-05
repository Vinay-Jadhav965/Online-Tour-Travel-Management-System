-- Database: `tour_travel_db`
-- Created for Online Tour & Travel Management System

CREATE DATABASE IF NOT EXISTS `tour_travel_db`;
USE `tour_travel_db`;

-- Table structure for table `admin`
CREATE TABLE `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert data for table `admin`
INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin');

-- Table structure for table `packages`
CREATE TABLE `packages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `duration` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  `itinerary` text NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample data for table `packages`
INSERT INTO `packages` (`id`, `title`, `description`, `duration`, `price`, `image`, `itinerary`) VALUES
(1, 'Kerala Tour Package', 'Experience the beauty of God''s own country with backwaters, beaches, and hill stations.', '5 Days / 4 Nights', 15000.00, 'kerala.jpg', 'Day 1: Arrival in Cochin - Check-in hotel - Evening at Marine Drive\nDay 2: Munnar hill station - Tea gardens - Mattupetty dam\nDay 3: Thekkady wildlife sanctuary - Spice plantation tour\nDay 4: Alleppey backwaters - Houseboat stay\nDay 5: Kumarakom - Departure from Cochin'),
(2, 'Himachal Adventure Trip', 'Explore the majestic mountains and valleys of Himachal Pradesh with adventure activities.', '7 Days / 6 Nights', 25000.00, 'himachal.jpg', 'Day 1: Delhi to Shimla - Check-in hotel - Mall Road\nDay 2: Kufri - Naldehra - Evening leisure\nDay 3: Shimla to Manali - Scenic drive\nDay 4: Rohtang Pass - Solang Valley\nDay 5: Manali local sightseeing - Hadimba Temple\nDay 6: Manali to Dharamshala - McLeod Ganj\nDay 7: Dharamshala to Delhi - Departure'),
(3, 'Spiti Valley Winter Expedition', 'A challenging winter expedition to the cold desert mountain valley of Spiti.', '10 Days / 9 Nights', 35000.00, 'spiti.jpg', 'Day 1: Delhi to Shimla - Acclimatization\nDay 2: Shimla to Kalpa - Sangla Valley\nDay 3: Kalpa to Kaza - Tabo Monastery\nDay 4: Kaza local - Ki Monastery - Kibber Village\nDay 5: Kaza to Chandratal Lake - Camping\nDay 6: Chandratal to Manali - Rohtang Pass\nDay 7: Manali rest day - Local sightseeing\nDay 8: Manali to Dharamshola\nDay 9: Dharamshola to Amritsar\nDay 10: Amritsar to Delhi - Departure');

-- Table structure for table `bookings`
CREATE TABLE `bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `package_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `persons` int(11) NOT NULL,
  `travel_date` date NOT NULL,
  `message` text DEFAULT NULL,
  `status` enum('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`package_id`) REFERENCES `packages`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create uploads directory for package images
-- Note: This needs to be created manually in the file system

-- Add sample booking data
INSERT INTO `bookings` (`package_id`, `name`, `email`, `phone`, `address`, `persons`, `travel_date`, `message`) VALUES
(1, 'Rahul Sharma', 'rahul.sharma@email.com', '9876543210', '123 Main St, Delhi, India', 2, '2024-12-15', 'Looking forward to this trip!'),
(2, 'Priya Patel', 'priya.patel@email.com', '9876543211', '456 Park Ave, Mumbai, India', 4, '2024-12-20', 'Family vacation with kids'),
(3, 'Amit Kumar', 'amit.kumar@email.com', '9876543212', '789 Sector 15, Chandigarh, India', 1, '2025-01-10', 'Solo adventure trip');
