# The FISHERMAN - Official Student Publication

A comprehensive PHP + MySQL web application for the official student publication of Batangas State University, ARASOF Nasugbu.

## Features

### 🔐 Authentication System
- Separate registration/login for Staff/Adviser and Admin
- JWT session management
- Secure password hashing
- Role-based access control

### 📝 Submission System
- Admin and staff can submit publications
- Support for multiple publication types:
  - Magazines
  - Tabloids
  - Newsletters
  - Literary Pieces
- Cover image upload
- Publication link integration (Heyzine, Google Drive, etc.)

### 👨‍💼 Admin Dashboard
- Review and approve/reject submissions
- Manage featured publications
- View comprehensive statistics
- User management capabilities

### 🏠 Public Interface
- Responsive home page with featured publications
- Browse and filter publications by type
- Search functionality
- Modern UI with Blue, Orange, Silver theme

### 📱 Responsive Design
- Works on desktop, tablet, and mobile
- Bootstrap 5 framework
- Custom CSS with theme colors

## Tech Stack

- **Frontend**: HTML5, Bootstrap 5, CSS, JavaScript
- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Hosting**: Compatible with Hostinger, GoDaddy, or any PHP/MySQL hosting

## Installation

### Prerequisites
- XAMPP/WAMP/MAMP (for local development)
- MySQL database
- PHP 7.4 or higher

### Setup Instructions

1. **Clone/Download the project** to your web server directory (e.g., `htdocs/fisherman`)

2. **Create the database**:
   ```sql
   -- Import the database.sql file into your MySQL database
   -- Or run the SQL commands manually
   ```

3. **Configure database connection**:
   - Edit `config.php` if needed (default settings work with XAMPP)
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'fisherman_db');
   ```

4. **Create uploads directory**:
   - Create an `uploads` folder in the project root
   - Set appropriate permissions (755)

5. **Access the application**:
   - Open your browser and navigate to `http://localhost/fisherman`

## Default Login

- **Username**: `admin`
- **Password**: `admin123`
- **Role**: Administrator

## File Structure

```
fisherman/
├── config.php           # Database and site configuration
├── functions.php        # Helper functions and database operations
├── database.sql         # Database schema and initial data
├── style.css           # Custom styles and theme
├── index.php           # Home page
├── login.php           # User login
├── register.php        # User registration
├── dashboard.php       # User dashboard for submissions
├── admin.php           # Admin panel
├── publications.php    # Browse all publications
├── about.php           # About page
├── logout.php          # Logout handler
├── uploads/            # Directory for uploaded images
├── logo.jpg           # Site logo
├── background.jpg     # Background image
├── ang-lambat.jpg     # Sample publication cover
└── README.md          # This file
```

## Theme Colors

The application uses a Blue, Orange, Silver color scheme:

- **Primary Blue**: `#1e40af`
- **Secondary Orange**: `#ea580c`
- **Accent Silver**: `#94a3b8`

## Usage Guide

### For Staff/Advisers:
1. Register for an account
2. Login to access the dashboard
3. Submit publications with title, description, type, and link
4. Upload cover images (optional)
5. Track submission status

### For Administrators:
1. Login with admin credentials
2. Access the admin panel
3. Review pending submissions
4. Approve or reject publications
5. Feature selected publications
6. View statistics and manage content

### For General Users:
1. Browse the home page for latest publications
2. Filter publications by type
3. Search for specific content
4. Read publications via provided links

## Security Features

- Password hashing with PHP's `password_hash()`
- SQL injection prevention with prepared statements
- XSS protection with `htmlspecialchars()`
- File upload validation
- Session-based authentication

## Customization

### Adding New Publication Types:
1. Update the `type` ENUM in the database schema
2. Modify the type dropdown in submission forms
3. Update filter options in publications page

### Theme Customization:
1. Edit CSS variables in `style.css`
2. Update logo and background images
3. Modify color scheme as needed

### Database Configuration:
1. Update connection details in `config.php`
2. Modify table structure in `database.sql`
3. Adjust queries in `functions.php`

## Deployment

### For Hostinger/GoDaddy:
1. Upload all files to public_html directory
2. Create MySQL database via hosting control panel
3. Import `database.sql`
4. Update `config.php` with hosting database credentials
5. Set proper file permissions for uploads directory

### Important Notes:
- Ensure PHP version 7.4+ is available
- MySQL database should be created
- File uploads directory needs write permissions
- Check hosting PHP settings for file upload limits

## Support

For issues or questions:
- Check error logs in your hosting control panel
- Verify database connection settings
- Ensure proper file permissions
- Test with default admin account

## License

This project is for educational and institutional use by Batangas State University, ARASOF Nasugbu.

---

**The FISHERMAN** - Casting nets of knowledge, catching stories that matter.
