# IIITDMJ Campus Portal

## Project Overview
A comprehensive one-stop campus solution built with PHP, MySQL, and CSS that provides all essential campus services in one place.

## Features

### 🔐 User Authentication
- College email-based registration (@iiitdmj.ac.in)
- Secure login/logout system
- Session management

### 📢 Campus Announcements
- Post announcements with photos
- Club-specific announcements
- View all campus updates

### 🔍 Lost & Found
- Report lost items with descriptions and photos
- Report found items
- Contact reporters directly

### 🎭 Event Management
- Create campus events with RSVP
- Event details with venue and time
- RSVP tracking and capacity management

### 🔄 Lend & Borrow
- Post items available for lending
- Request items to borrow
- Direct contact between users

### 👤 User Profiles
- Personal activity dashboard
- Statistics tracking
- Quick action buttons

## Technical Stack
- **Backend**: PHP 7.4+
- **Database**: MySQL (via phpMyAdmin)
- **Frontend**: HTML5, CSS3, JavaScript
- **Server**: XAMPP/Apache

## Database Schema
Based on the provided ER diagram with the following main tables:
- Users (authentication and profiles)
- Announcements (campus updates)
- LostFoundItems (lost & found system)
- Events (event management)
- EventRSVPs (RSVP tracking)
- LendBorrowItems (lending system)
- Platforms (club/organization management)
- UserPlatformProfiles (user-club relationships)
- AggregatedStats (activity tracking)

## Installation & Setup

### Prerequisites
- XAMPP installed and running
- PHP 7.4+ enabled
- MySQL database access via phpMyAdmin

### Step 1: Database Setup
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Import the `database_schema.sql` file or run the SQL commands manually
3. This will create the `campus_portal` database with all required tables

### Step 2: File Setup
1. Place all project files in `C:\xampp\htdocs\DBMS PROJECT\DBMS PROJECT\`
2. Ensure the `uploads` directory has write permissions
3. Update database credentials in `config.php` if needed

### Step 3: Access the Portal
1. Start XAMPP (Apache and MySQL)
2. Navigate to: `http://localhost/DBMS%20PROJECT/DBMS%20PROJECT/`
3. You'll be redirected to the login page
4. Register with a college email (@iiitdmj.ac.in)

## File Structure
```
DBMS PROJECT/
├── config.php              # Database configuration
├── database_schema.sql     # Database setup script
├── login.php              # User login
├── register.php           # User registration
├── index.php             # Main dashboard
├── add_announcement.php   # Post announcements
├── add_lostfound.php     # Report lost/found items
├── add_event.php         # Create events
├── add_lendborrow.php    # Post lend/borrow items
├── rsvp_event.php        # Event RSVP page
├── profile.php           # User profile
├── logout.php            # User logout
└── uploads/              # Photo upload directory
```

## Key Features Implementation

### Authentication System
- Password hashing with PHP's `password_hash()`
- Session-based user management
- Email validation for college domain

### Photo Upload
- Support for JPG, PNG, GIF formats
- 5MB file size limit
- Automatic file renaming for security
- Preview functionality

### Database Integration
- PDO for secure database operations
- Prepared statements to prevent SQL injection
- Error handling and validation

### Responsive Design
- Mobile-friendly CSS
- Grid-based layouts
- Clean, modern interface

## Security Features
- Input validation and sanitization
- HTML entity encoding
- SQL injection prevention
- File upload security
- Session management

## Usage Instructions

### For Students:
1. Register with your college email
2. Explore different sections (Announcements, Lost & Found, Events, etc.)
3. Post items, create events, or make announcements
4. RSVP to events you're interested in
5. Use the lend/borrow system for sharing resources

### For Administrators:
- Monitor campus activities through the portal
- All content is user-generated with proper attribution
- Database can be managed through phpMyAdmin

## Future Enhancements
- Email notifications for RSVPs and item matches
- Advanced search and filtering
- Chat system for direct communication
- Mobile app development
- Integration with college systems

## Support
For technical issues:
- Check XAMPP is running properly
- Verify database connection in config.php
- Ensure uploads directory permissions
- Check PHP error logs

## License
This project is created for educational purposes as part of DBMS coursework at IIITDM Jabalpur.