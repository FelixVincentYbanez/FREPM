# BayanWatch - Community Reporting System

A complete PHP-based web application for community reporting and issue tracking. Citizens can report local issues (infrastructure problems, environmental concerns, public safety, etc.), and administrators can manage and update the status of these reports.

## 🌟 Features

### For Citizens
- **User Registration & Login** with secure password hashing
- **Submit Reports** with title, category, location, description, and photo upload
- **Track Report Status** (Pending → In-Progress → Resolved)
- **View & Manage Reports** - Edit or delete pending reports
- **User Dashboard** with personalized statistics

### For Administrators
- **Admin Dashboard** with comprehensive statistics
- **View All Reports** from all users
- **Update Report Status** (Pending, In-Progress, Resolved)
- **Filter Reports** by status and category
- **Delete Reports** with full CRUD capabilities
- **User Management** overview

## 📋 Technical Specifications

### Technologies Used
- **Backend:** PHP (Procedural)
- **Database:** MySQL
- **Frontend:** HTML5, CSS3
- **Security:** 
  - `password_hash()` and `password_verify()` for passwords
  - Prepared statements (mysqli) to prevent SQL injection
  - Input sanitization and validation
  - Session-based authentication

### Security Features
✅ Password hashing with bcrypt  
✅ SQL injection protection via prepared statements  
✅ XSS protection with `htmlspecialchars()`  
✅ CSRF protection via session validation  
✅ File upload validation (type, size, extension)  
✅ User authentication and authorization  

## 📁 Folder Structure

```
FREPM/
│
├── index.php              # Homepage
├── about.php              # About page
├── login.php              # Login page
├── register.php           # Registration page
├── logout.php             # Logout handler
├── dashboard.php          # Citizen dashboard
├── form_submit.php        # Report submission form
├── view_report.php        # View report details
├── edit_report.php        # Edit report (citizens)
├── delete_report.php      # Delete report (citizens)
├── admin_panel.php        # Admin dashboard with all reports
├── update_status.php      # Update report status (admin)
├── admin_delete.php       # Delete report (admin)
├── config.php             # Database connection & helper functions
├── style.css              # Responsive CSS styling
├── database.sql           # Database creation script
├── README.md              # This file
│
└── uploads/               # Directory for uploaded images (auto-created)
```

## 🚀 Installation Instructions (XAMPP)

### Step 1: Prerequisites
- Download and install [XAMPP](https://www.apachefriends.org/)
- Make sure Apache and MySQL are installed

### Step 2: Setup Files
1. Copy the entire `FREPM` folder to your XAMPP `htdocs` directory:
   ```
   C:\xampp\htdocs\FREPM\
   ```

### Step 3: Database Setup
1. Start **XAMPP Control Panel**
2. Start **Apache** and **MySQL** services
3. Open your browser and go to: `http://localhost/phpmyadmin`
4. Click on **"New"** in the left sidebar
5. Create a database named: `bayanwatch`
6. Click on the `bayanwatch` database
7. Go to the **"SQL"** tab
8. Open `database.sql` file from the project folder
9. Copy all the SQL code and paste it into the SQL tab
10. Click **"Go"** to execute the script

### Step 4: Configuration (Optional)
If your MySQL uses a different username/password, edit `config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');          // Change if needed
define('DB_PASS', '');              // Add password if needed
define('DB_NAME', 'bayanwatch');
```

### Step 5: Run the Application
1. Open your browser
2. Navigate to: `http://localhost/FREPM`
3. The homepage should load successfully!

## 👤 Default Login Accounts

### Admin Account
- **Username:** `admin`
- **Password:** `admin123`
- **Access:** Full system access, can manage all reports

### Citizen Account (Sample)
- **Username:** `citizen`
- **Password:** `citizen123`
- **Access:** Submit and manage own reports

## 📊 Database Schema

### Users Table
- `id` - Primary key
- `username` - Unique username
- `email` - Unique email
- `password` - Hashed password
- `full_name` - User's full name
- `user_type` - 'citizen' or 'admin'
- `created_at` - Registration timestamp

### Reports Table
- `id` - Primary key
- `user_id` - Foreign key to users
- `title` - Report title
- `category` - Issue category
- `location` - Location description
- `description` - Detailed description
- `photo` - Uploaded image filename
- `status` - Pending, In-Progress, or Resolved
- `created_at` - Submission timestamp
- `updated_at` - Last update timestamp

## 🎯 Usage Guide

### For Citizens

1. **Register an Account**
   - Go to Register page
   - Fill in all required fields
   - Use a valid email format
   - Password must be at least 6 characters

2. **Submit a Report**
   - Login to your account
   - Click "Submit New Report" from dashboard
   - Fill in all required fields:
     - Title (brief description)
     - Category (Infrastructure, Environment, etc.)
     - Location (street, barangay, or landmark)
     - Description (detailed information)
     - Photo (optional, max 5MB)
   - Click "Submit Report"

3. **Track Your Reports**
   - View all your reports in the dashboard
   - Check status: Pending, In-Progress, or Resolved
   - Click "View" to see full details

4. **Edit/Delete Reports**
   - Only pending reports can be edited or deleted
   - Click "Edit" to modify report details
   - Click "Delete" to remove (requires confirmation)

### For Administrators

1. **Access Admin Panel**
   - Login with admin credentials
   - Navigate to "Admin Panel" from menu

2. **View All Reports**
   - See reports from all users
   - View statistics (Total, Pending, In-Progress, Resolved)
   - Filter by status or category

3. **Update Report Status**
   - Click "Update" on any report
   - Change status to:
     - **Pending:** Report received, awaiting review
     - **In-Progress:** Being actively addressed
     - **Resolved:** Issue fixed/completed
   - Save changes

4. **Manage Reports**
   - Click "View" to see full report details
   - Click "Delete" to remove reports (requires confirmation)

## 🎨 Features Highlight

### Report Categories
- **Infrastructure:** Roads, bridges, public facilities
- **Environment:** Waste management, pollution, flooding
- **Public Safety:** Street lighting, traffic hazards
- **Health & Sanitation:** Public health concerns
- **Others:** Any community-related issues

### Status Workflow
```
Pending → In-Progress → Resolved
```

### Image Upload
- Supported formats: JPG, JPEG, PNG, GIF
- Maximum file size: 5MB
- Automatic filename generation for security
- Images stored in `uploads/` directory

## 🔧 Troubleshooting

### "Connection failed" Error
- Ensure MySQL is running in XAMPP
- Check database credentials in `config.php`
- Verify database name is `bayanwatch`

### "Permission denied" on uploads
- Create `uploads/` folder manually in project directory
- Set folder permissions (Windows: no action needed)
- For Linux/Mac: `chmod 777 uploads/`

### Images not displaying
- Check if `uploads/` folder exists
- Verify file was uploaded successfully
- Check file permissions

### Page not loading
- Ensure Apache is running
- Check if project is in correct path: `C:\xampp\htdocs\FREPM\`
- Clear browser cache

## 📱 Responsive Design

The website is fully responsive and works on:
- ✅ Desktop computers (1200px+)
- ✅ Tablets (768px - 1199px)
- ✅ Mobile phones (320px - 767px)

## 🔒 Security Notes

1. **Change default admin password** after first login
2. **Use strong passwords** for all accounts
3. **Keep PHP and MySQL updated**
4. **Regular database backups** recommended
5. **HTTPS recommended** for production environments

## 🤝 Support

For issues or questions:
- Check the troubleshooting section
- Review PHP error logs in `C:\xampp\php\logs\`
- Check Apache error logs in `C:\xampp\apache\logs\`

## 📝 License

This project is open-source and available for educational purposes.

## 🎉 Credits

Created as a complete PHP procedural web application for community issue reporting and management.

---

**BayanWatch** - Empowering communities through technology! 🏛️
