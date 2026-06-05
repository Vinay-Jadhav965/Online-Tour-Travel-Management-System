# Online Tour & Travel Management System

A complete, dynamic, and professional web application developed using Core PHP & MySQL for travel agencies and tour operators.

## 🌐 Project Overview

This system helps digitalize the complete workflow of a travel company:
- Create & manage tour packages
- Upload package images
- Add/edit itineraries
- Receive customer booking requests
- Check inquiries in the admin panel

## 🎯 Features

### User Side Features
- ✅ View all tour packages
- ✅ Package details with images
- ✅ Days/Nights duration
- ✅ Full itinerary display
- ✅ Booking form with validation
- ✅ Responsive & mobile-friendly design

### Admin Side Features
- ✅ Secure Login System
- ✅ Dashboard with statistics
- ✅ Package Management (Add/Edit/Delete)
- ✅ Image upload functionality
- ✅ Booking Management
- ✅ Status updates for bookings
- ✅ Search and filter functionality

## 📋 System Requirements

- PHP 7.0 or higher
- MySQL 5.6 or higher
- XAMPP/WAMP/MAMP (for local development)
- Modern web browser

## 🛠️ Installation Guide

### Step 1 – Extract Project
Place the project folder inside:
```
C:/xampp/htdocs/
```

### Step 2 – Create Database
1. Open http://localhost/phpmyadmin
2. Click "New"
3. Create database name: `tour_travel_db`
4. Click "Import"
5. Select `tour_travel_db.sql`
6. Click "Go"

### Step 3 – Configure Database Connection
Open `config.php` and update database settings:
```php
$host = "localhost";
$username = "root";
$password = "";
$database = "tour_travel_db";
```

### Step 4 – Set Permissions
Ensure the following folders have write permissions:
- `uploads/` (for package images)

### Step 5 – Run the Website
Open in browser:
```
http://localhost/Online Tour & Travel Management System/
```

### Step 6 – Access Admin Panel
```
http://localhost/Online Tour & Travel Management System/admin/
```

## 🔐 Admin Login Details

- **URL**: http://localhost/Online Tour & Travel Management System/admin/
- **Username**: admin
- **Password**: admin

## 📁 Project Structure

```
Online Tour & Travel Management System/
├── admin/                     # Admin panel files
│   ├── index.php             # Admin dashboard
│   ├── login.php             # Admin login
│   ├── logout.php            # Admin logout
│   ├── packages.php          # Package management
│   └── bookings.php          # Booking management
├── uploads/                   # Package images (auto-created)
├── config.php                # Database configuration
├── index.php                 # Main user interface
├── style.css                 # Stylesheets
├── tour_travel_db.sql        # Database file
└── README.md                 # This file
```

## 🧳 Sample Packages

The system comes preloaded with sample packages:
1. **Kerala Tour Package** - 5 Days / 4 Nights - ₹15,000
2. **Himachal Adventure Trip** - 7 Days / 6 Nights - ₹25,000
3. **Spiti Valley Winter Expedition** - 10 Days / 9 Nights - ₹35,000

## 🎨 Design Features

- **Modern UI/UX**: Clean, professional interface
- **Responsive Design**: Works on all devices
- **Interactive Elements**: Smooth animations and transitions
- **Color Scheme**: Purple gradient theme with complementary colors
- **Typography**: Clean, readable fonts
- **Layout**: Grid-based responsive layouts

## 🔧 Technical Features

### Frontend
- **HTML5**: Semantic markup
- **CSS3**: Modern styling with animations
- **JavaScript**: Interactive features
- **Responsive Design**: Mobile-first approach

### Backend
- **PHP**: Server-side logic
- **MySQL**: Database management
- **Session Management**: Secure admin authentication
- **File Upload**: Image handling
- **Form Validation**: Client and server-side

### Security Features
- **SQL Injection Prevention**: Prepared statements
- **XSS Protection**: Input sanitization
- **Session Security**: Proper session handling
- **File Upload Security**: Image validation

## 📊 Database Schema

### Tables:
1. **admin** - Admin user credentials
2. **packages** - Tour package information
3. **bookings** - Customer booking requests

## 🚀 Usage Instructions

### For Users:
1. Browse available packages on homepage
2. Click "View Details" to see full itinerary
3. Click "Book Now" to make a booking request
4. Fill in the booking form with required details
5. Submit booking request

### For Admin:
1. Login to admin panel
2. View dashboard statistics
3. Manage packages (Add/Edit/Delete)
4. Handle booking requests
5. Update booking status
6. Search and filter bookings

## 🔄 Customization

### Adding New Packages:
1. Go to Admin Panel → Packages
2. Click "Add New Package"
3. Fill in package details
4. Upload package image
5. Add detailed itinerary
6. Set status to "Active"

### Modifying Design:
- Edit `style.css` for styling changes
- Modify HTML templates in respective PHP files
- Add custom JavaScript in script sections

## 🐛 Troubleshooting

### Common Issues:

**Database Connection Error:**
- Check MySQL server is running
- Verify database credentials in config.php
- Ensure database exists

**Image Upload Issues:**
- Check uploads folder permissions
- Verify PHP file upload settings
- Ensure image file size is within limits

**404 Errors:**
- Check file paths in URLs
- Verify .htaccess configuration
- Ensure mod_rewrite is enabled

**Session Issues:**
- Check PHP session settings
- Clear browser cookies
- Verify session path permissions

## 📞 Support

For technical support and customization:
- Check error logs in XAMPP
- Verify file permissions
- Test database connectivity

## 📄 License

This project is developed for educational and commercial use. Feel free to modify and distribute according to your needs.

## 🎯 Future Enhancements

Potential features to add:
- Payment gateway integration
- Email notifications
- Customer reviews and ratings
- Multi-language support
- Advanced search filters
- Package categories
- Discount coupon system
- Social media integration

---

**Project Developed for:**
- Travel agencies
- Tour operators
- Educational purposes (BCA, MCA, B.Tech, Diploma projects)
- Real-world travel business applications

**Technology Stack:**
- Frontend: HTML5, CSS3, JavaScript
- Backend: Core PHP
- Database: MySQL
- Server: XAMPP/WAMP/MAMP

**Version: 1.0**  
**Last Updated: March 2024**
