# 🐕 Pet Adoption CMS

A modern, responsive pet adoption content management system built with PHP and MySQL. This application helps animal shelters and rescue organizations manage their pet listings, facilitate adoptions, and provide a user-friendly interface for potential adopters.

## 🛠️ Technologies Used

- **Backend**: PHP 8.0+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **Framework**: Bootstrap 5.3
- **Icons**: Bootstrap Icons
- **Server**: Apache (XAMPP)
- **Security**: CSRF Protection, Password Hashing
- **File Upload**: Image handling with validation

## 📋 Project Overview

The Pet Adoption CMS is designed to streamline the pet adoption process by providing:

- **Public-facing website** for browsing available pets
- **Admin panel** for shelter staff to manage pet listings
- **User management** system for multiple administrators
- **Image upload** functionality for pet photos
- **Search and filter** capabilities for finding the perfect pet
- **Responsive design** that works on all devices

## ⭐ Key Features

### Public Website
- **Pet Browsing**: View all available pets with detailed information
- **Search & Filter**: Find pets by type, age, size, and other criteria
- **Featured Pets**: Highlight special pets that need homes
- **Pet Details**: Comprehensive information including medical notes
- **Contact Information**: Easy ways to get in touch about adoption

### Admin Panel
- **Pet Management**: Add, edit, and delete pet listings
- **Photo Upload**: Upload and manage pet photos
- **Status Tracking**: Mark pets as featured, adopted, or available
- **User Management**: Multiple admin accounts with different roles
- **Pet Types**: Manage different categories of animals
- **Statistics**: View adoption statistics and site metrics

### Technical Features
- **Responsive Design**: Works perfectly on desktop, tablet, and mobile
- **Security**: CSRF protection, password hashing, input validation
- **Performance**: Optimized database queries and image handling
- **SEO Friendly**: Clean URLs and meta tags
- **Accessibility**: WCAG compliant design

## 👥 User Roles

### Public Users
- Browse available pets
- Search and filter pet listings
- View detailed pet information
- Contact the shelter about adoption

### Admin Users
- **Full Access**: Manage all pets, users, and settings
- **Pet Management**: Add, edit, delete pet listings
- **Photo Management**: Upload and organize pet photos
- **User Management**: Create and manage admin accounts
- **Statistics**: View adoption and site statistics

## 📁 Project Structure

```
pet-adoption-cms/
├── admin/                    # Admin panel files
│   ├── dashboard.php         # Admin dashboard
│   ├── login.php            # Admin login
│   ├── logout.php           # Admin logout
│   ├── pets/                # Pet management
│   │   ├── index.php        # Pet listing
│   │   ├── add.php          # Add new pet
│   │   └── edit.php         # Edit pet
│   ├── includes/            # Admin includes
│   │   ├── header.php       # Admin header
│   │   └── sidebar.php      # Admin sidebar
│   └── assets/              # Admin assets
├── assets/                   # Public assets
│   ├── css/                 # Stylesheets
│   ├── js/                  # JavaScript files
│   ├── images/              # Static images
│   └── uploads/             # Uploaded pet photos
├── config/                   # Configuration files
│   └── database.php         # Database configuration
├── includes/                 # PHP includes
│   ├── bootstrap.php        # Application bootstrap
│   ├── functions.php        # Utility functions
│   ├── Database.php         # Database class
│   ├── Pet.php              # Pet model
│   ├── PetType.php          # Pet type model
│   ├── Admin.php            # Admin model
│   ├── public-header.php    # Public header
│   └── public-footer.php    # Public footer
├── sql/                      # Database files
│   ├── setup.sql            # Database schema
│   └── demo_data.sql        # Sample data
├── .htaccess                # Apache configuration
├── index.php                # Public homepage
├── pets.php                 # Pet listing page
├── pet.php                  # Individual pet page
├── setup_simple.php         # Setup script
```

## 🚀 Setup Instructions

### Prerequisites
- XAMPP (Apache + MySQL)
- PHP 8.0 or higher
- MySQL 5.7 or higher

### Installation Steps

1. **Start XAMPP Services**
   ```bash
   # Open XAMPP Control Panel
   # Start Apache and MySQL services
   ```

2. **Clone/Download Project**
   ```bash
   # Clone or download the project
   git clone https://github.com/noah-s-dev/pet-adoption-cms.git

   # Place project in C:\xampp\htdocs\pet-adoption-cms\
   ```

3. **Setup Database**
   ```bash
   cd C:\xampp\htdocs\pet-adoption-cms
   php setup_simple.php
   ```

4. **Access Application**
   - **Public Site**: http://localhost/pet-adoption-cms/
   - **Admin Panel**: http://localhost/pet-adoption-cms/admin/login.php
   - **Login**: admin / admin123

### Configuration
- Database settings: `config/database.php`
- URL configuration: `includes/functions.php`
- Apache settings: `.htaccess`

## 📖 Usage

### For Public Users
1. Visit the homepage to see featured pets
2. Browse all pets or filter by type
3. Click on a pet to view detailed information
4. Contact the shelter about adoption

### For Admin Users
1. Login to admin panel
2. Add new pets with photos and details
3. Manage existing pet listings
4. Mark pets as featured or adopted
5. View adoption statistics

### Demo Data
The setup includes sample data:
- 6 demo pets (Dogs, Cats, Rabbits, Birds)
- 8 pet types
- 1 admin user (admin/admin123)

## 🎯 Intended Use

This Pet Adoption CMS is designed for:

### Animal Shelters & Rescue Organizations
- Manage pet listings efficiently
- Streamline the adoption process
- Provide professional online presence
- Track adoption statistics

### Educational Purposes
- Learn PHP and MySQL development
- Understand CMS architecture
- Study responsive web design
- Practice database management

### Personal Projects
- Create a pet adoption website
- Customize for specific needs
- Add additional features
- Deploy for small organizations

### Development & Learning
- Study clean code practices
- Learn security best practices
- Understand MVC-like structure
- Practice frontend development


## 📄 License

**License for RiverTheme**

**RiverTheme** makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).

---

**© 2025 RiverTheme. All rights reserved.**